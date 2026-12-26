<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageFeedback;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    /**
     * POST /api/chat
     *
     * Proxy securise vers le backend YOBAKOKO (Railway).
     * Persiste la conversation et les messages en BDD.
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'conversation_id' => 'nullable|uuid',
        ]);

        $message = $request->input('message');
        $conversationId = $request->input('conversation_id');

        // Creer ou recuperer la conversation
        $conversation = $this->resolveConversation($conversationId, $request);

        // Sauvegarder le message utilisateur
        Message::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $message,
            'created_at' => now(),
        ]);

        // Appeler le backend YOBAKOKO via proxy
        $apiUrl = config('services.pndab.url');
        $apiKey = config('services.pndab.key');
        $timeout = config('services.pndab.timeout', 30);

        try {
            $headers = ['Content-Type' => 'application/json'];
            if ($apiKey) {
                $headers['Authorization'] = "Bearer {$apiKey}";
            }

            $response = Http::withHeaders($headers)
                ->timeout($timeout)
                ->post("{$apiUrl}/chat", [
                    'message' => $message,
                    'conversation_id' => $conversation->id,
                    'mode_ndab' => true,
                ]);

            if ($response->failed()) {
                Log::error('YOBAKOKO API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return $this->errorResponse(
                    $conversation,
                    'Le serveur YOBAKOKO est temporairement indisponible.',
                    $request
                );
            }

            $data = $response->json();
            $reponse = $data['response'] ?? $data['answer'] ?? '';
            $intention = $data['intention'] ?? null;
            $mode = $data['mode'] ?? null;
            $sources = $data['sources'] ?? [];
            $confiance = $data['confiance'] ?? null;

            // Sauvegarder la reponse de l'agent
            $assistantMessage = Message::create([
                'conversation_id' => $conversation->id,
                'role' => 'assistant',
                'content' => $reponse,
                'metadata' => array_filter([
                    'intention' => $intention,
                    'mode' => $mode,
                    'sources' => $sources,
                    'confiance' => $confiance,
                ]),
                'created_at' => now(),
            ]);

            // Mettre a jour le titre si c'est le premier message
            if ($conversation->messages()->count() <= 2) {
                $conversation->update([
                    'title' => mb_substr($message, 0, 80),
                ]);
            }

            // Quota restant
            $isGuest = ! $request->user();
            $rateLimitKey = $isGuest ? $request->ip() : $request->user()->id;
            $maxAttempts = $isGuest ? 6 : 55;
            $remaining = RateLimiter::remaining(md5('chat' . $rateLimitKey), $maxAttempts);

            $result = [
                'success' => true,
                'response' => $reponse,
                'conversation_id' => $conversation->id,
                'message_id' => $assistantMessage->id,
                'intention' => $intention,
                'mode' => $mode,
                'sources' => $sources,
                'confiance' => $confiance,
                'quota' => [
                    'remaining' => $remaining,
                    'max' => $maxAttempts,
                    'is_guest' => $isGuest,
                ],
            ];

            return response()->json($result)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        } catch (ConnectionException $e) {
            Log::error('YOBAKOKO connection error', ['error' => $e->getMessage()]);

            return $this->errorResponse(
                $conversation,
                'Impossible de joindre le serveur YOBAKOKO. Verifiez votre connexion.',
                $request
            );
        }
    }

    /**
     * GET /api/conversations
     *
     * Liste les conversations de l'utilisateur connecte.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()?->id;

        if (! $userId) {
            return response()->json(['conversations' => []]);
        }

        $conversations = Conversation::where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get(['id', 'title', 'started_at', 'updated_at']);

        return response()->json(['conversations' => $conversations])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /**
     * GET /api/conversations/{conversation}/messages
     *
     * Recupere les messages d'une conversation.
     */
    public function messages(Conversation $conversation, Request $request): JsonResponse
    {
        $userId = $request->user()?->id;

        // Verifier que la conversation appartient a l'utilisateur (ou est anonyme)
        if ($conversation->user_id && $conversation->user_id !== $userId) {
            return response()->json(['error' => 'Non autorise.'], 403);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at')
            ->get(['id', 'role', 'content', 'metadata', 'created_at'])
            ->map(function (Message $msg) use ($userId) {
                $data = [
                    'id' => $msg->id,
                    'role' => $msg->role,
                    'content' => $msg->content,
                    'metadata' => $msg->metadata,
                    'created_at' => $msg->created_at,
                ];

                if ($msg->role === 'assistant' && $userId) {
                    $feedback = $msg->feedbacks()->where('user_id', $userId)->first();
                    $data['user_rating'] = $feedback?->rating;
                }

                return $data;
            });

        return response()->json([
            'conversation_id' => $conversation->id,
            'title' => $conversation->title,
            'messages' => $messages,
        ]);
    }

    /**
     * PUT /api/chat/conversations/{conversation}
     *
     * Renomme une conversation (utilisateur connecte uniquement).
     */
    public function rename(Conversation $conversation, Request $request): JsonResponse
    {
        $userId = $request->user()?->id;
        if (! $userId || $conversation->user_id !== $userId) {
            return response()->json(['error' => 'Non autorise.'], 403);
        }

        $request->validate(['title' => 'required|string|max:120']);

        $conversation->update(['title' => $request->input('title')]);

        return response()->json(['success' => true, 'title' => $conversation->title]);
    }

    /**
     * DELETE /api/chat/conversations/{conversation}
     *
     * Supprime une conversation et ses messages.
     */
    public function destroy(Conversation $conversation, Request $request): JsonResponse
    {
        $userId = $request->user()?->id;
        if (! $userId || $conversation->user_id !== $userId) {
            return response()->json(['error' => 'Non autorise.'], 403);
        }

        $conversation->messages()->delete();
        $conversation->delete();

        return response()->json(['success' => true]);
    }

    /**
     * GET /api/chat/conversations/{conversation}/share
     *
     * Genere un lien de partage pour une conversation.
     */
    public function share(Conversation $conversation, Request $request): JsonResponse
    {
        $userId = $request->user()?->id;
        if (! $userId || $conversation->user_id !== $userId) {
            return response()->json(['error' => 'Non autorise.'], 403);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at')
            ->get(['role', 'content', 'created_at'])
            ->map(fn (Message $m) => [
                'role' => $m->role,
                'content' => $m->content,
            ]);

        $text = "Conversation : {$conversation->title}\n\n";
        foreach ($messages as $msg) {
            $label = $msg['role'] === 'user' ? 'Moi' : 'Agent Ndab';
            $text .= "{$label} :\n{$msg['content']}\n\n";
        }

        return response()->json([
            'success' => true,
            'title' => $conversation->title,
            'text' => $text,
        ]);
    }

    /**
     * POST /api/chat/messages/{message}/feedback
     *
     * Enregistre ou met a jour l'appreciation d'un message.
     */
    public function feedback(Message $message, Request $request): JsonResponse
    {
        $request->validate([
            'rating' => 'required|integer|between:-1,1',
        ]);

        $userId = $request->user()?->id;
        $rating = $request->input('rating');

        if ($rating === 0) {
            MessageFeedback::where('message_id', $message->id)
                ->where('user_id', $userId)
                ->delete();

            return response()->json(['success' => true, 'deleted' => true]);
        }

        MessageFeedback::updateOrCreate(
            ['message_id' => $message->id, 'user_id' => $userId],
            ['rating' => $rating]
        );

        return response()->json(['success' => true, 'rating' => $rating]);
    }

    /**
     * Cree ou recupere une conversation existante.
     */
    private function resolveConversation(?string $conversationId, Request $request): Conversation
    {
        if ($conversationId) {
            $conversation = Conversation::find($conversationId);
            if ($conversation) {
                $conversation->touch();

                return $conversation;
            }
        }

        return Conversation::create([
            'user_id' => $request->user()?->id,
            'title' => 'Nouvelle conversation',
            'started_at' => now(),
        ]);
    }

    /**
     * Reponse d'erreur avec sauvegarde du message d'erreur en BDD.
     */
    private function errorResponse(Conversation $conversation, string $errorMessage, Request $request): JsonResponse
    {
        Message::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $errorMessage,
            'metadata' => ['error' => true],
            'created_at' => now(),
        ]);

        $isGuest = ! $request->user();
        $rateLimitKey = $isGuest ? $request->ip() : $request->user()->id;
        $maxAttempts = $isGuest ? 6 : 55;
        $remaining = RateLimiter::remaining(md5('chat' . $rateLimitKey), $maxAttempts);

        return response()->json([
            'success' => false,
            'response' => $errorMessage,
            'conversation_id' => $conversation->id,
            'error' => $errorMessage,
            'quota' => [
                'remaining' => $remaining,
                'max' => $maxAttempts,
                'is_guest' => $isGuest,
            ],
        ], 502)->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
