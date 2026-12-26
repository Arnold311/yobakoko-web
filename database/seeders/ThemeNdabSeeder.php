<?php

namespace Database\Seeders;

use App\Models\Ndab;
use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeNdabSeeder extends Seeder
{
    /** @var array<string, Ndab> */
    private array $byPrononciation = [];

    /** @var array<string, Ndab> */
    private array $byNomMedumba = [];

    public function run(): void
    {
        $this->buildLookups();

        $themes = Theme::pluck('id', 'nom');

        // Tableau 7 - Particularité humaine (20 Ndab)
        $this->attachTheme($themes['Particularité humaine'], [
            'Tabossa',
            'Ntatchapnzwime',
            "Ta'tcheunkou",
            "Ta'tchou'ndeu",
            'Tatchuankam',
            "Ma'bat ngoub",
            "Ma'cabi ndoh",
            "Ma'cortchou",
            "Ma'jankoa",
            "Ma' kon kam",
            'Mfeu nkeu tcho',
            'Mfeu ntanja',
            'Mfeu nton',
            'Mfeu tcha bouba',
            "Mfeu tcha'ndah",
            "Ngo ba'boune",
            "Ngon Bu'nteune",
            'Ngo tchap nkuanjeu',
            'Ngon Tchok nke tchum',
            'Ngoua tchia',
        ]);

        // Tableau 8 - Le sacré (9 Ndab)
        $this->attachTheme($themes['Le sacré'], [
            "Ma'bat ngoub",
            "Ma'bangoua",
            "Ma'kam Toutchabe",
            "Ma' lenzeu mfeuto",
            'Manyatcheut',
            'Mfeu ngo si',
            'Ngo mbroeu',
            "Ngo' Tchou mbroeu",
            'Nja nya',
        ]);

        // Tableau 9 - La chefferie (25 Ndab)
        $this->attachTheme($themes['La chefferie'], [
            "Kwa'feu",
            "Ma'a baa",
            "Ma'boukam",
            'Makoh kwa',
            "Ma' lenzeu mfeuto",
            "Ma'men mfeunnziba",
            "Ma'nunkame",
            "Manto'fen",
            "ma'tou kam",
            'Mbiak nzeu mbet',
            "Mbeu nzua'nkwen",
            "Mbou'tankouan",
            'Menmamfeu Hountan',
            'Mamfeu Nkomen',
            'Mamfen Nkwenda',
            'Mamfen Nkwingoua',
            'Menkam yomi',
            "Mennko' Mba'chune",
            "Ngo ma'kam",
            'Ngon Menmamfen Tenkeu',
            'Ngo menmamfeu mbodnda',
            'Ngo kwaba',
            "Ngon Nsobla'njeu",
            "Ngo ntou'kam",
            "Tomfen Ntchanda'",
        ]);

        // Tableau 10 - Le mariage et la maternité (16 Ndab)
        $this->attachTheme($themes['Le mariage et la maternité'], [
            'Buo ndah',
            "Ma'ba fognkreuh",
            'Mabwen kamtchoua',
            "Ma'cabi ndoh",
            "Ma'cortchou",
            "Ma'gnabo",
            "Magni ba'tat",
            'Magni bud tchap',
            'Magni nzwi tcho',
            "Ma'kammbet",
            "Ma'mba'foge",
            "Ma'men mfeunnziba",
            "ma'tseungan",
            'Nzwi Kelonde',
            'Nzwi nco',
            "ta'djoua",
        ]);

        // Tableau 11 - Les responsabilités (20 Ndab)
        $this->attachTheme($themes['Les responsabilités'], [
            "Ma'choua'",
            "Ma'jankoa",
            "Ma'lelong",
            "ma'fa",
            'Matutchang',
            "ma'sa'ndeu'",
            'Maveu tan blangui',
            'Menmamfeu Hountan',
            'Ndomvo',
            "nga'ba",
            "Ka'tcho",
            'Nsoub Tochune',
            'Nyambe',
            "Ta'tcheunkou",
            'Tomfen Ntchantchou',
            "Tomfen Ntchanda'",
            "Ta'kwornkeu",
            "Tankweba'",
            "Ta'nounkeu",
            'Tam nteut',
        ]);

        // Tableau 12 - Les qualités (15 Ndab)
        $this->attachTheme($themes['Les qualités'], [
            'Tchabanja',
            'Tcheuachoum',
            'Keko ju',
            "Ma'chuchou",
            "Ma'kwembia",
            "Ma'nyang ngua'swa",
            'Ntchoub ngouket',
            "Ntchuanke'e",
            "Ndondieu'",
            'Ngo lato',
            "Nounga'a",
            'Tandotu',
            "Ta'leundja",
            'Taleunga',
            "Ta'njindom",
        ]);

        // Tableau 13 - Les activités (10 Ndab)
        $this->attachTheme($themes['Les activités'], [
            'Tchapnzeu',
            "Ma'kadkeufa",
            "Ma'kenangwa",
            "Ma' kon kam",
            'Ntcheuplac tseu',
            'Ngolom',
            'Ngo ntsweu magni nsam',
            'Njantcheub ka nyu',
            "ta'chu'chou",
            'Tatumba',
        ]);

        // Tableau 14 - L'agriculture (6 Ndab)
        $this->attachTheme($themes["L'agriculture"], [
            'Bansa',
            "tcho'som",
            'Ngo ngueut belon',
            "Nke ngo'",
            "Ton'tah",
            'Tontone',
        ]);

        // Tableau 15 - La maladie et la médecine (7 Ndab)
        $this->attachTheme($themes['La maladie et la médecine'], [
            "Ma'chu'wa",
            "Megni Keya'",
            'Ngo tawata',
            "Ngo yotchou wa'a",
            'Ngo watone',
            'Tabammfu',
            "Ta'wa'ta",
        ]);

        // Tableau 16 - La flore (11 Ndab)
        $this->attachTheme($themes['La flore'], [
            'Tchangang',
            "Ma'dounga",
            "Ngon Bu'nteune",
            'Ngo bat',
            'Ngoua tchia',
            'Ngo nga migni',
            'Nkongwe',
            'Ngo nga tcha tone',
            'Ngoun nga kena',
            "Ngon nka'nzine",
            "Ngoun Tankeba'",
        ]);

        // Tableau 17 - La faune (12 Ndab)
        $this->attachTheme($themes['La faune'], [
            'Ngo ngan',
            'Ngo nseu nyam',
            'Ngo ntam nseu nlon',
            'Nja kwagnom',
            'Nkan nyom',
            'Nyom swa',
            'Nyom nsiag',
            "Ta'jeunya",
            "Ta'jomvo",
            "Ta'shou'",
            "ta'chu'chou",
            'Teutchou',
        ]);

        // Tableau 18 - La guerre (13 Ndab)
        $this->attachTheme($themes['La guerre'], [
            "Ma'cortchou",
            'Mekatchou',
            'Ngo tchou',
            'Ngo tchou keumi',
            "Ka'tcho",
            'nkam tcho',
            "Ngna'tchou",
            'Tomfeu Ntchantchou',
            "Ta'matchou",
            "Ta'yontchoua te meuko ntcho",
            'Te Mekontchou',
            "To'ntchou",
            'Ya ntcho',
        ]);
    }

    private function buildLookups(): void
    {
        foreach (Ndab::all() as $ndab) {
            if ($ndab->prononciation) {
                $key = $this->normalize($ndab->prononciation);
                if ($key && ! isset($this->byPrononciation[$key])) {
                    $this->byPrononciation[$key] = $ndab;
                }
            }

            $key = $this->normalize($ndab->nom_medumba);
            if ($key && ! isset($this->byNomMedumba[$key])) {
                $this->byNomMedumba[$key] = $ndab;
            }
        }
    }

    /**
     * @param  array<int, string>  $ndabNames
     */
    private function attachTheme(int $themeId, array $ndabNames): void
    {
        foreach ($ndabNames as $name) {
            $ndab = $this->findNdab($name);

            if (! $ndab) {
                $ndab = Ndab::firstOrCreate(
                    ['nom_medumba' => $name, 'source' => 'thematique'],
                    ['type_ndab' => 'catalogue']
                );

                // Add to lookups for subsequent matches
                $key = $this->normalize($name);
                $this->byNomMedumba[$key] = $ndab;
            }

            $ndab->themes()->syncWithoutDetaching([$themeId]);
        }
    }

    private function findNdab(string $name): ?Ndab
    {
        $normalized = $this->normalize($name);

        return $this->byPrononciation[$normalized]
            ?? $this->byNomMedumba[$normalized]
            ?? null;
    }

    private function normalize(string $s): string
    {
        $s = mb_strtolower(trim($s));

        $s = strtr($s, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a',
            'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'é' => 'e',
            'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'í' => 'i',
            'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'ó' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
            'ə' => 'e', 'ɛ' => 'e', 'ɔ' => 'o', 'ŋ' => 'ng',
        ]);

        // Normalize apostrophes and spaces
        $s = str_replace(["\u{2019}", "\u{2018}", "\u{0060}"], "'", $s);
        $s = (string) preg_replace("/'\s+/", "'", $s);
        $s = (string) preg_replace('/\s+/', ' ', $s);

        return $s;
    }
}
