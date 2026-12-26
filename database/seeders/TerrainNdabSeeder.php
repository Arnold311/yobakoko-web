<?php

namespace Database\Seeders;

use App\Models\Chefferie;
use App\Models\Famille;
use App\Models\Ndab;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class TerrainNdabSeeder extends Seeder
{
    public function run(): void
    {
        $chefferies = Chefferie::pluck('id', 'nom');
        $familles = Famille::pluck('id', 'nom_mveu');

        // Helper to get chefferie ID by name
        $c = fn (string $nom) => $chefferies[$nom];

        // ============================================
        // BAKONG
        // ============================================

        // Ndab COMMUNS (partagés par 3 familles internes)
        $this->createNdab("Ngou Kwa'ntum", 'commun', $c('BAKONG'), [
            'Mveu Toû Kôo', 'Mveu Ntandjâ', "Mveu Ntandjà'a",
        ], $familles);

        $this->createNdab('Ngou bang', 'commun', $c('BAKONG'), [
            'Mveu Toû Kôo', 'Mveu Ntandjâ', "Mveu Ntandjà'a",
        ], $familles);

        // Mveu Toû Kôo (famille 1) - SPÉCIFIQUES
        $this->createNdab('Ngou mbeu Limgo', 'specifique', $c('BAKONG'), ['Mveu Toû Kôo'], $familles);
        $this->createNdab("Chadewou Makokwa'a", 'specifique', $c('BAKONG'), ['Mveu Toû Kôo'], $familles);

        // Mveu Toû Kôo - MEKAT FILS
        $mkfils1 = ["Tâ cha'tou", "Ba' nveu nsi teu'fi mbenzwui", 'Njâ nkwi Kwatchoum', 'Menma nveun Nyamba', 'Njânkwui Nziki Battchakeu'];
        foreach ($mkfils1 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BAKONG'), ['Mveu Toû Kôo'], $familles);
        }

        // Mveu Toû Kôo - MEKAT FILLE
        $mkfille1 = ['Maboukam', 'Nyatou', 'Mânguedidka', 'Manveun Tchoumkeu', 'Tchouta Betmi', 'Nzui Njazoua Mbàa', 'Mânven Tchounkeu'];
        foreach ($mkfille1 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BAKONG'), ['Mveu Toû Kôo'], $familles);
        }

        // Mveu Ntandjâ (famille 2) - MEKAT FILS
        $mkfils2 = ['Tâkindam', "Tâta'tchong", 'Mveun Tandâ', 'Ndiang beu tsebeu'];
        foreach ($mkfils2 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BAKONG'), ['Mveu Ntandjâ'], $familles);
        }

        // Mveu Ntandjâ - MEKAT FILLE
        $mkfille2 = ['Njoûngâ', 'Nzwui Nsub Yoba Mâjeu', 'Nzwui Menkam Tchatat Kopking Ngoulabe'];
        foreach ($mkfille2 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BAKONG'), ['Mveu Ntandjâ'], $familles);
        }

        // Mveu Ntandjà'a (famille 3) - SPÉCIFIQUES
        $spec3 = ["Ngoû mbeu Ya'nkeu", 'Ngoû Té Tchayim', 'Ngoû Menkam Ghatang', 'Ngoû Menkam Ndamen', 'Ngoû Nja Nsub Bintchou'];
        foreach ($spec3 as $nom) {
            $this->createNdab($nom, 'specifique', $c('BAKONG'), ["Mveu Ntandjà'a"], $familles);
        }

        // Mveu Ntandjà'a - MEKAT FILS
        $mkfils3 = ['Tadjeuniat', 'Mbeu Nghakeu', 'Nkwui Ngatou', 'Nkwui Ngatcha', "Sah' Nkuinyanveun Majeu", 'Menkam Ketchatang Ngulabe', 'Menkam Njâmen Ngulabe'];
        foreach ($mkfils3 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BAKONG'), ["Mveu Ntandjà'a"], $familles);
        }

        // Mveu Ntandjà'a - MEKAT FILLE
        $mkfille3 = ['Mânkambet', 'Mâ nveun Fontcha', 'Njämanveun Ngatat'];
        foreach ($mkfille3 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BAKONG'), ["Mveu Ntandjà'a"], $familles);
        }

        // ============================================
        // BANGOULAP - familles internes
        // ============================================

        // Mveu NZOUAMI (famille 4) - SPÉCIFIQUES
        $spec4 = ['Lâ ntôo', "Mbeu' Tchabet", 'Maname', 'Messikeua', 'Doumgou', 'Mî Noudjeu', 'Tchouateu Ndânkeu', 'Mbâb tchâ mbwouokeu', 'Tchamba', 'Mveu Ngaha'];
        foreach ($spec4 as $nom) {
            $this->createNdab($nom, 'specifique', $c('BANGOULAP'), ['Mveu NZOUAMI'], $familles);
        }

        // Mveu NZOUAMI - MEKAT FILS
        $mkfils4 = ["Tâ Mà'tchou", 'Ntô Mâ ntaa', 'Ntô ntâ ndume', 'Tâ feu kôo Nveu Nzoua', "Njâ mbeu'Tânga"];
        foreach ($mkfils4 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BANGOULAP'), ['Mveu NZOUAMI'], $familles);
        }

        // Mveu NZOUAMI - MEKAT FILLE
        $mkfille4 = ['Nteucheun', "Ngou sa'ngana", "Mâ Njà'mbou", 'Mâ Tchâtaa', 'Mâ Ngambeu', 'Magni Ngahane'];
        foreach ($mkfille4 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BANGOULAP'), ['Mveu NZOUAMI'], $familles);
        }

        // Njâ MBAGNIA (famille 5) - SPÉCIFIQUES
        $spec5 = ["Nziidja njâlà'", 'Ngwa tseu', 'Njeudâ Ndjâmba', "Njâ Watsà'a", 'Tabônfù', 'Njâ mbeu Tchoudjuen', 'Leu Nzo', 'Mbeu Ti nzi', 'Bâ mbale', "Mbeu' Ndamen", "Meki Nzouà'", 'Ti Boukoua'];
        foreach ($spec5 as $nom) {
            $this->createNdab($nom, 'specifique', $c('BANGOULAP'), ['Njâ MBAGNIA'], $familles);
        }

        // Njâ MBAGNIA - MEKAT FILS
        $mkfils5 = ["Njâ Mba'gnia", 'Tiboukoua', 'Tânveu Ndoumi', 'Tânveu Tichou', 'Tânveu Meun Babyou'];
        foreach ($mkfils5 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BANGOULAP'), ['Njâ MBAGNIA'], $familles);
        }

        // Njâ MBAGNIA - MEKAT FILLE
        $mkfille5 = ["Mä Tchadjeu'", "Mangô Nouba'", 'Mekeubtam', 'Metchouangou', 'Ngou Mekinkoua', 'Magniadjeu', 'Megni Wat'];
        foreach ($mkfille5 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BANGOULAP'), ['Njâ MBAGNIA'], $familles);
        }

        // Mveu NGOAHA (famille 6) - SPÉCIFIQUES
        $spec6 = ['Loa', 'Nkwâ loa', 'Minoundjeu', 'Mveu loa Tounda', 'Ndjâ Tichâ', 'Nkwebou Tounkou', 'Ndjâ Chânwi', 'Ousmane Djeutchou'];
        foreach ($spec6 as $nom) {
            $this->createNdab($nom, 'specifique', $c('BANGOULAP'), ['Mveu NGOAHA'], $familles);
        }

        // Mveu NGOAHA - MEKAT FILS
        $mkfils6 = ['Tânkoghoane', "Tchâba'njà'", 'Njok Wazi', "Njok Ba'tou", 'Missa Yomi', 'Mbeuto Nkouanko', 'Menkam Tchoutang', 'Menkam Betnga', 'Mbeu Bânjâ'];
        foreach ($mkfils6 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BANGOULAP'), ['Mveu NGOAHA'], $familles);
        }

        // Mveu NGOAHA - MEKAT FILLE
        $mkfille6 = ["Chun mbà'", 'Milonkwui', 'Mânveu Ngotou', 'Manenyatchoum', "Mâ Sah'Ndoumi", "Mânveu Ngandou Lâ'nven", 'Njâh Mânven Tchoukoua', 'Mândja Banen nveu Ngah'];
        foreach ($mkfille6 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BANGOULAP'), ['Mveu NGOAHA'], $familles);
        }

        // Mveu NTANKOU (famille 7) - SPÉCIFIQUE
        $this->createNdab('Lô toc nsi', 'specifique', $c('BANGOULAP'), ['Mveu NTANKOU'], $familles);

        // Mveu NTANKOU - MEKAT FILS
        $this->createNdab("Té Tchou'nzin", 'mekat_fils', $c('BANGOULAP'), ['Mveu NTANKOU'], $familles);
        $this->createNdab('Njâ kamnfouo', 'mekat_fils', $c('BANGOULAP'), ['Mveu NTANKOU'], $familles);

        // Mveu NTANKOU - MEKAT FILLE
        $this->createNdab("Mâ choa cha'", 'mekat_fille', $c('BANGOULAP'), ['Mveu NTANKOU'], $familles);

        // Mveu HÔ NZI (famille 8) - SPÉCIFIQUE
        $this->createNdab('Lô', 'specifique', $c('BANGOULAP'), ['Mveu HÔ NZI'], $familles);

        // Mveu HÔ NZI - MEKAT FILS
        $this->createNdab('Mi Ndam nki', 'mekat_fils', $c('BANGOULAP'), ['Mveu HÔ NZI'], $familles);

        // Mveu HÔ NZI - MEKAT FILLE
        $this->createNdab("Mâ mba' foghe", 'mekat_fille', $c('BANGOULAP'), ['Mveu HÔ NZI'], $familles);

        // Mveu NZÖ NKEU (famille 9) - SPÉCIFIQUE
        $this->createNdab('Tontane', 'specifique', $c('BANGOULAP'), ['Mveu NZÖ NKEU'], $familles);

        // Mveu NZÖ NKEU - MEKAT FILS
        $this->createNdab('Tâ nteunkou', 'mekat_fils', $c('BANGOULAP'), ['Mveu NZÖ NKEU'], $familles);

        // ============================================
        // BANGOULAP - familles intégrées
        // ============================================

        // Ngoû teune - commun aux familles du quartier Nzuidjong
        $this->createNdab('Ngoû teune', 'specifique', $c('INCONNUE'), ["Mveu LOU'NZE", 'Mveu CHABOU'], $familles);

        // Mveu LOU'NZE (famille 10)
        $this->createNdab("Ngnya'nze", 'mekat_fils', $c('INCONNUE'), ["Mveu LOU'NZE"], $familles);
        $this->createNdab('Njâtcheun', 'mekat_fille', $c('INCONNUE'), ["Mveu LOU'NZE"], $familles);

        // Mveu CHABOU (famille 11)
        $this->createNdab('Takouankeu', 'mekat_fils', $c('INCONNUE'), ['Mveu CHABOU'], $familles);
        $this->createNdab("Bouôndà'", 'mekat_fille', $c('INCONNUE'), ['Mveu CHABOU'], $familles);

        // Ndjâ BAMEN (famille 12, origine BALOUA)
        $spec12 = ["Ngû'nkub", "Ngoû ntoâ ndù'", "Ngoû mbat'là'", 'Ngub Tânveu Ntankeu'];
        foreach ($spec12 as $nom) {
            $this->createNdab($nom, 'specifique', $c('BALOUA'), ['Ndjâ BAMEN'], $familles);
        }

        $this->createNdab("Nka'tchou", 'mekat_fils', $c('BALOUA'), ['Ndjâ BAMEN'], $familles);
        $this->createNdab("Djâ sa'ah", 'mekat_fils', $c('BALOUA'), ['Ndjâ BAMEN'], $familles);
        $this->createNdab('Mâbânkam', 'mekat_fille', $c('BALOUA'), ['Ndjâ BAMEN'], $familles);
        $this->createNdab('Kebat nounkame', 'mekat_fille', $c('BALOUA'), ['Ndjâ BAMEN'], $familles);

        // Mveu MBOÜNBA (famille 13, origine BAZOU)
        $this->createNdab('Tonta ngou gnou', 'specifique', $c('BAZOU'), ['Mveu MBOÜNBA'], $familles);

        $mkfils13 = ['Tabankui', 'Mveu njeu', "Njâ'ntoù'"];
        foreach ($mkfils13 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BAZOU'), ['Mveu MBOÜNBA'], $familles);
        }

        $this->createNdab("Tccha'ngha", 'mekat_fille', $c('BAZOU'), ['Mveu MBOÜNBA'], $familles);
        $this->createNdab('Mânjûnja', 'mekat_fille', $c('BAZOU'), ['Mveu MBOÜNBA'], $familles);

        // ============================================
        // BAHOUOC
        // ============================================

        // Mveu Hà' (famille 14)
        $this->createNdab('Ngoû tchù kemi', 'commun', $c('BAHOUOC'), ["Mveu Hà'"], $familles);
        $this->createNdab('Yâlo nguea', 'specifique', $c('BAHOUOC'), ["Mveu Hà'"], $familles);
        $this->createNdab("Tânduhà'", 'mekat_fils', $c('BAHOUOC'), ["Mveu Hà'"], $familles);
        $this->createNdab('Kiinga', 'mekat_fille', $c('BAHOUOC'), ["Mveu Hà'"], $familles);

        // Ndjâtat (famille 15)
        $this->createNdab("Ndjâ nkou'bet", 'specifique', $c('BAHOUOC'), ['Ndjâtat'], $familles);
        $this->createNdab("Njâ'nya", 'mekat_fille', $c('BAHOUOC'), ['Ndjâtat'], $familles);

        // Mveu Nghâ nva (famille 16)
        $this->createNdab('Tâleumdjou', 'mekat_fils', $c('BAHOUOC'), ['Mveu Nghâ nva'], $familles);
        $this->createNdab("Mâdjeûtchà'", 'mekat_fille', $c('BAHOUOC'), ['Mveu Nghâ nva'], $familles);

        // Mveu Nguet'tou (famille 17)
        $this->createNdab('Ngoû loa', 'specifique', $c('BAHOUOC'), ["Mveu Nguet'tou"], $familles);
        $this->createNdab("Tawa'taa", 'mekat_fils', $c('BAHOUOC'), ["Mveu Nguet'tou"], $familles);
        $this->createNdab("Ndjâ nkou'tchoua", 'mekat_fils', $c('BAHOUOC'), ["Mveu Nguet'tou"], $familles);
        $this->createNdab("Wa'nkame", 'mekat_fille', $c('BAHOUOC'), ["Mveu Nguet'tou"], $familles);

        // Mveu Tcheûmchù (famille 18)
        $this->createNdab('Tânguebet', 'mekat_fils', $c('BAHOUOC'), ['Mveu Tcheûmchù'], $familles);
        $this->createNdab('Kôngnoa', 'mekat_fils', $c('BAHOUOC'), ['Mveu Tcheûmchù'], $familles);
        $this->createNdab('Mânkambet', 'mekat_fille', $c('BAHOUOC'), ['Mveu Tcheûmchù'], $familles);
        $this->createNdab("Miteu'nia", 'mekat_fille', $c('BAHOUOC'), ['Mveu Tcheûmchù'], $familles);

        // ============================================
        // BAMAHA
        // ============================================

        // Mveu Njà'Mak (famille 19) - SPÉCIFIQUES
        $spec19 = ["Ngoû teundoù'", "Ngoû njâlà'", "Ngoû tangmbà'", "Ngoû njâwat'nsà'", 'Ngoû toulong', "Ngoû ndjà' megni wà'", "Ngoû ndjà'netcha", "Ngoû ndjà' manyandjeu", 'Ngoû mbeu Soumibou', 'Ngoù ndjà tanveu Tounga nvegha'];
        foreach ($spec19 as $nom) {
            $this->createNdab($nom, 'specifique', $c('BAMAHA'), ["Mveu Njà'Mak"], $familles);
        }

        // Mveu Njà'Mak - MEKAT FILS
        $this->createNdab('Tanounkeu', 'mekat_fils', $c('BAMAHA'), ["Mveu Njà'Mak"], $familles);
        $this->createNdab('Kenâ ngoua', 'mekat_fils', $c('BAMAHA'), ["Mveu Njà'Mak"], $familles);

        // Mveu Njà'Mak - MEKAT FILLE
        $mkfille19 = ['Njdjânou', 'Makena ngoua', "Mänkwi mbà'gnia", 'Mâ ngoa Bonanjo', 'Mângoa Banandalé', "Mâtchou' Bou'nga", 'Mânveu Nya', "Mâmenkam Mbâ'ndu"];
        foreach ($mkfille19 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BAMAHA'), ["Mveu Njà'Mak"], $familles);
        }

        // ============================================
        // BAGNOUN
        // ============================================

        // Mveu Ngnoun (famille 20)
        $this->createNdab("Ndeù'ngnï'", 'specifique', $c('BAGNOUN'), ['Mveu Ngnoun'], $familles);
        $this->createNdab('Ndontchou', 'mekat_fils', $c('BAGNOUN'), ['Mveu Ngnoun'], $familles);
        $this->createNdab('Ngueeou', 'mekat_fille', $c('BAGNOUN'), ['Mveu Ngnoun'], $familles);

        // ============================================
        // BANGANGTE
        // ============================================

        // Mveu Ngâmi (famille 21)
        $this->createNdab("Nsog'njoû'", 'commun', $c('BANGANGTE'), ['Mveu Ngâmi'], $familles);
        $mkfils21 = ["Tâleundja'", 'Nyambè', 'Menkatchub'];
        foreach ($mkfils21 as $nom) {
            $this->createNdab($nom, 'mekat_fils', $c('BANGANGTE'), ['Mveu Ngâmi'], $familles);
        }
        $mkfille21 = ['Tchânkou', 'Mâme ntàa', "Manguemka'"];
        foreach ($mkfille21 as $nom) {
            $this->createNdab($nom, 'mekat_fille', $c('BANGANGTE'), ['Mveu Ngâmi'], $familles);
        }

        // Ndjâ Nzoua (famille 22)
        $this->createNdab('Tâ mboudam', 'mekat_fils', $c('BANGANGTE'), ['Ndjâ Nzoua'], $familles);
        $this->createNdab("Nkeuâfeu'", 'mekat_fille', $c('BANGANGTE'), ['Ndjâ Nzoua'], $familles);

        // Ndjâ Mbia (famille 23)
        $this->createNdab('Tanounja', 'mekat_fils', $c('BANGANGTE'), ['Ndjâ Mbia'], $familles);
        $this->createNdab('Mayannkeu', 'mekat_fille', $c('BANGANGTE'), ['Ndjâ Mbia'], $familles);

        // Menmanveu Ketcha & Mveun Tchou (famille 24)
        $this->createNdab("Tâ nzi'", 'mekat_fils', $c('BANGANGTE'), ['Menmanveu Ketcha & Mveun Tchou'], $familles);
        $this->createNdab('Mâlilong', 'mekat_fille', $c('BANGANGTE'), ['Menmanveu Ketcha & Mveun Tchou'], $familles);
    }

    /**
     * @param  array<int, string>  $familleNoms
     * @param  Collection<string, int>  $famillesMap
     */
    private function createNdab(string $nom, string $type, int $chefferieId, array $familleNoms, $famillesMap): void
    {
        $ndab = Ndab::firstOrCreate(
            ['nom_medumba' => $nom, 'source' => 'terrain'],
            [
                'type_ndab' => $type,
                'chefferie_origine_id' => $chefferieId,
                'source' => 'terrain',
            ]
        );

        $familleIds = [];
        foreach ($familleNoms as $familleNom) {
            if (isset($famillesMap[$familleNom])) {
                $familleIds[] = $famillesMap[$familleNom];
            }
        }

        if ($familleIds) {
            $ndab->familles()->syncWithoutDetaching($familleIds);
        }
    }
}
