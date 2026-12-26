CREATE TABLE chefferie (
    id_chefferie INTEGER PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL
);

CREATE TABLE famille (
    id_famille             INTEGER PRIMARY KEY,
    nom_mveu               VARCHAR(150) NOT NULL,
    quartier               VARCHAR(100) DEFAULT NULL,
    type_famille           VARCHAR(10)  NOT NULL CHECK (type_famille IN ('interne','integree')),
    id_chefferie_residence INTEGER NOT NULL REFERENCES chefferie(id_chefferie),
    id_chefferie_origine   INTEGER DEFAULT NULL REFERENCES chefferie(id_chefferie)
    -- NULL = chefferie d'origine non encore renseignée sur le terrain
);

CREATE TABLE ndab (
    id_ndab              INTEGER PRIMARY KEY,
    nom                  VARCHAR(200) NOT NULL,
    type_ndab            VARCHAR(20)  NOT NULL CHECK (type_ndab IN ('commun','specifique','mekat_fils','mekat_fille')),
    id_chefferie_origine INTEGER NOT NULL REFERENCES chefferie(id_chefferie)
);

CREATE TABLE famille_ndab (
    id_famille INTEGER NOT NULL REFERENCES famille(id_famille),
    id_ndab    INTEGER NOT NULL REFERENCES ndab(id_ndab),
    PRIMARY KEY (id_famille, id_ndab)
);


-- ------------------------------------------------------------
-- 2. CHEFFERIES
-- ------------------------------------------------------------

INSERT INTO chefferie (id_chefferie, nom) VALUES
    (1, 'BAKONG'),
    (2, 'BANGOULAP'),
    (3, 'BAGNOUN'),
    (4, 'BAHOUOC'),
    (5, 'BAMAHA'),
    (6, 'BANGANGTE'),
    (7, 'BAZOU'),    -- chefferie d'origine de Mveu MBOÜNBA (famille royale)
    (8, 'BALOUA'),   -- chefferie d'origine de Ndjâ BAMEN (2e degré, arrondissement de Tonga)
    (9, 'INCONNUE'); -- chefferie fictive pour origines non encore renseignées


-- 3. FAMILLES


-- == BAKONG – familles internes ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (1, 'Mveu Toû Kôo',    NULL, 'interne', 1, 1),  -- chef supérieur
    (2, 'Mveu Ntandjâ',    NULL, 'interne', 1, 1),
    (3, 'Mveu Ntandjà''a', NULL, 'interne', 1, 1);

-- == BANGOULAP – familles internes ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (4,  'Mveu NZOUAMI',  NULL,       'interne', 2, 2),  -- chef supérieur
    (5,  'Njâ MBAGNIA',   'Mâ nfi',   'interne', 2, 2),
    (6,  'Mveu NGOAHA',   'Lâ''nven', 'interne', 2, 2),
    (7,  'Mveu NTANKOU',  NULL,       'interne', 2, 2),
    (8,  'Mveu HÔ NZI',   'Meneu',    'interne', 2, 2),
    (9,  'Mveu NZÖ NKEU', 'Boukeu',   'interne', 2, 2);

-- == BANGOULAP – familles intégrées ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (10, 'Mveu LOU''NZE', 'Nzuidjong', 'integree', 2, 9),  -- origine non renseignée → INCONNUE
    (11, 'Mveu CHABOU',   'Nzuidjong', 'integree', 2, 9),  -- origine non renseignée → INCONNUE
    (12, 'Ndjâ BAMEN',    'Mvêu ngha', 'integree', 2, 8),  -- origine : BALOUA
    (13, 'Mveu MBOÜNBA',  'Famcwet',   'integree', 2, 7);  -- origine : BAZOU (famille du chef supérieur)

-- == BAHOUOC – familles internes ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (14, 'Mveu Hà''',       NULL, 'interne', 4, 4),  -- chef supérieur
    (15, 'Ndjâtat',         NULL, 'interne', 4, 4),
    (16, 'Mveu Nghâ nva',   NULL, 'interne', 4, 4),
    (17, 'Mveu Nguet''tou', NULL, 'interne', 4, 4),
    (18, 'Mveu Tcheûmchù',  NULL, 'interne', 4, 4);

-- == BAMAHA – famille interne ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (19, 'Mveu Njà''Mak', NULL, 'interne', 5, 5);

-- == BAGNOUN – famille interne ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (20, 'Mveu Ngnoun', NULL, 'interne', 3, 3);

-- == BANGANGTE – familles internes (noyau central 1.6.1 uniquement) ==
INSERT INTO famille (id_famille, nom_mveu, quartier, type_famille, id_chefferie_residence, id_chefferie_origine) VALUES
    (21, 'Mveu Ngâmi',                    NULL, 'interne', 6, 6),  -- chef supérieur
    (22, 'Ndjâ Nzoua',                    NULL, 'interne', 6, 6),
    (23, 'Ndjâ Mbia',                     NULL, 'interne', 6, 6),
    (24, 'Menmanveu Ketcha & Mveun Tchou', NULL, 'interne', 6, 6);

-- 4. NDAB

-- 1.1 BAKONG

-- Ndab COMMUNS – partagés par les 3 familles internes de Bakong
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (1, 'Ngou Kwa''ntum', 'commun', 1),
    (2, 'Ngou bang',      'commun', 1);

-- Ndab SPÉCIFIQUES – Mveu Toû Kôo (famille 1)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (3, 'Ngou mbeu Limgo',    'specifique', 1),
    (4, 'Chadewou Makokwa''a', 'specifique', 1);

-- Ndab MEKAT FILS – Mveu Toû Kôo
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (5, 'Tâ cha''tou',                   'mekat_fils', 1),
    (6, 'Ba'' nveu nsi teu''fi mbenzwui', 'mekat_fils', 1),
    (7, 'Njâ nkwi Kwatchoum',            'mekat_fils', 1),
    (8, 'Menma nveun Nyamba',             'mekat_fils', 1),
    (9, 'Njânkwui Nziki Battchakeu',      'mekat_fils', 1);

-- Ndab MEKAT FILLE – Mveu Toû Kôo
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (10, 'Maboukam',          'mekat_fille', 1),
    (11, 'Nyatou',            'mekat_fille', 1),
    (12, 'Mânguedidka',       'mekat_fille', 1),
    (13, 'Manveun Tchoumkeu', 'mekat_fille', 1),
    (14, 'Tchouta Betmi',     'mekat_fille', 1),
    (15, 'Nzui Njazoua Mbàa', 'mekat_fille', 1),
    (16, 'Mânven Tchounkeu',  'mekat_fille', 1);

-- Ndab SPÉCIFIQUES – Mveu Ntandjâ (famille 2) : NON ENCORE RENSEIGNÉS

-- Ndab MEKAT FILS – Mveu Ntandjâ
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (17, 'Tâkindam',          'mekat_fils', 1),
    (18, 'Tâta''tchong',      'mekat_fils', 1),
    (19, 'Mveun Tandâ',       'mekat_fils', 1),
    (20, 'Ndiang beu tsebeu', 'mekat_fils', 1);

-- Ndab MEKAT FILLE – Mveu Ntandjâ
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (21, 'Njoûngâ',                               'mekat_fille', 1),
    (22, 'Nzwui Nsub Yoba Mâjeu',                 'mekat_fille', 1),
    (23, 'Nzwui Menkam Tchatat Kopking Ngoulabe',  'mekat_fille', 1);

-- Ndab SPÉCIFIQUES – Mveu Ntandjà'a (famille 3)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (24, 'Ngoû mbeu Ya''nkeu',    'specifique', 1),
    (25, 'Ngoû Té Tchayim',       'specifique', 1),
    (26, 'Ngoû Menkam Ghatang',   'specifique', 1),
    (27, 'Ngoû Menkam Ndamen',    'specifique', 1),
    (28, 'Ngoû Nja Nsub Bintchou','specifique', 1);

-- Ndab MEKAT FILS – Mveu Ntandjà'a
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (29, 'Tadjeuniat',                'mekat_fils', 1),
    (30, 'Mbeu Nghakeu',              'mekat_fils', 1),
    (31, 'Nkwui Ngatou',              'mekat_fils', 1),
    (32, 'Nkwui Ngatcha',             'mekat_fils', 1),
    (33, 'Sah'' Nkuinyanveun Majeu',  'mekat_fils', 1),
    (34, 'Menkam Ketchatang Ngulabe', 'mekat_fils', 1),
    (35, 'Menkam Njâmen Ngulabe',     'mekat_fils', 1);

-- Ndab MEKAT FILLE – Mveu Ntandjà'a
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (36, 'Mânkambet',        'mekat_fille', 1),  -- NOUVEAU
    (37, 'Mâ nveun Fontcha', 'mekat_fille', 1),
    (38, 'Njämanveun Ngatat','mekat_fille', 1);


-- 1.2.1 BANGOULAP – familles internes

-- Ndab COMMUNS à Bangoulap : NON ENCORE RENSEIGNÉS

-- ---------- Mveu NZOUAMI (famille 4) ----------

-- Ndab SPÉCIFIQUES (préfixe commun : « Tontane ngoû : »)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (39, 'Lâ ntôo',            'specifique', 2),
    (40, 'Mbeu'' Tchabet',      'specifique', 2),
    (41, 'Maname',              'specifique', 2),
    (42, 'Messikeua',           'specifique', 2),
    (43, 'Doumgou',             'specifique', 2),
    (44, 'Mî Noudjeu',          'specifique', 2),  -- NOUVEAU
    (45, 'Tchouateu Ndânkeu',   'specifique', 2),  -- NOUVEAU
    (46, 'Mbâb tchâ mbwouokeu', 'specifique', 2),  -- NOUVEAU
    (47, 'Tchamba',             'specifique', 2),  -- NOUVEAU
    (48, 'Mveu Ngaha',          'specifique', 2);  -- NOUVEAU

-- Ndab MEKAT FILS – Mveu NZOUAMI
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (49, 'Tâ Mà''tchou',          'mekat_fils', 2),  -- NOUVEAU
    (50, 'Ntô Mâ ntaa',           'mekat_fils', 2),  -- NOUVEAU
    (51, 'Ntô ntâ ndume',         'mekat_fils', 2),  -- NOUVEAU
    (52, 'Tâ feu kôo Nveu Nzoua', 'mekat_fils', 2),  -- NOUVEAU
    (53, 'Njâ mbeu''Tânga',       'mekat_fils', 2);  -- NOUVEAU

-- Ndab MEKAT FILLE – Mveu NZOUAMI
-- (Nteucheun, Ngou sa'ngana, Mâ Njà'mbou : reclassifiées mekat_fille dans DRAFT2)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (54, 'Nteucheun',     'mekat_fille', 2),
    (55, 'Ngou sa''ngana','mekat_fille', 2),
    (56, 'Mâ Njà''mbou',  'mekat_fille', 2),
    (57, 'Mâ Tchâtaa',    'mekat_fille', 2),  -- NOUVEAU
    (58, 'Mâ Ngambeu',    'mekat_fille', 2),  -- NOUVEAU
    (59, 'Magni Ngahane', 'mekat_fille', 2);  -- NOUVEAU

-- ---------- Njâ MBAGNIA (famille 5) ----------

-- Ndab SPÉCIFIQUES
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (60, 'Nziidja njâlà''',     'specifique', 2),
    (61, 'Ngwa tseu',           'specifique', 2),
    (62, 'Njeudâ Ndjâmba',     'specifique', 2),  -- NOUVEAU
    (63, 'Njâ Watsà''a',        'specifique', 2),  -- NOUVEAU
    (64, 'Tabônfù',            'specifique', 2),  -- NOUVEAU
    (65, 'Njâ mbeu Tchoudjuen','specifique', 2),  -- NOUVEAU
    (66, 'Leu Nzo',            'specifique', 2),  -- NOUVEAU
    (67, 'Mbeu Ti nzi',        'specifique', 2),  -- NOUVEAU
    (68, 'Bâ mbale',           'specifique', 2),  -- NOUVEAU
    (69, 'Mbeu'' Ndamen',       'specifique', 2),  -- NOUVEAU
    (70, 'Meki Nzouà''',        'specifique', 2),  -- NOUVEAU
    (71, 'Ti Boukoua',         'specifique', 2);  -- NOUVEAU

-- Ndab MEKAT FILS – Njâ MBAGNIA
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (72, 'Njâ Mba''gnia',      'mekat_fils', 2),
    (73, 'Tiboukoua',         'mekat_fils', 2),  -- NOUVEAU
    (74, 'Tânveu Ndoumi',     'mekat_fils', 2),  -- NOUVEAU
    (75, 'Tânveu Tichou',     'mekat_fils', 2),  -- NOUVEAU
    (76, 'Tânveu Meun Babyou','mekat_fils', 2);  -- NOUVEAU

-- Ndab MEKAT FILLE – Njâ MBAGNIA
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (77, 'Mä Tchadjeu''',   'mekat_fille', 2),
    (78, 'Mangô Nouba''',   'mekat_fille', 2),  -- NOUVEAU
    (79, 'Mekeubtam',      'mekat_fille', 2),  -- NOUVEAU
    (80, 'Metchouangou',   'mekat_fille', 2),  -- NOUVEAU
    (81, 'Ngou Mekinkoua', 'mekat_fille', 2),  -- NOUVEAU
    (82, 'Metchouangou',   'mekat_fille', 2),  -- NOUVEAU (2e occurrence)
    (83, 'Magniadjeu',     'mekat_fille', 2),  -- NOUVEAU
    (84, 'Megni Wat',      'mekat_fille', 2);  -- NOUVEAU

-- ---------- Mveu NGOAHA (famille 6) ----------

-- Ndab SPÉCIFIQUES
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (85, 'Loa',              'specifique', 2),
    (86, 'Nkwâ loa',        'specifique', 2),
    (87, 'Minoundjeu',      'specifique', 2),  -- NOUVEAU
    (88, 'Mveu loa Tounda', 'specifique', 2),  -- NOUVEAU
    (89, 'Ndjâ Tichâ',      'specifique', 2),  -- NOUVEAU
    (90, 'Nkwebou Tounkou', 'specifique', 2),  -- NOUVEAU
    (91, 'Ndjâ Chânwi',     'specifique', 2),  -- NOUVEAU
    (92, 'Ousmane Djeutchou','specifique', 2); -- NOUVEAU

-- Ndab MEKAT FILS – Mveu NGOAHA
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (93,  'Tânkoghoane',      'mekat_fils', 2),
    (94,  'Tchâba''njà''',    'mekat_fils', 2),
    (95,  'Njok Wazi',        'mekat_fils', 2),
    (96,  'Njok Ba''tou',     'mekat_fils', 2),
    (97,  'Missa Yomi',       'mekat_fils', 2),  -- NOUVEAU
    (98,  'Mbeuto Nkouanko',  'mekat_fils', 2),  -- NOUVEAU
    (99,  'Menkam Tchoutang', 'mekat_fils', 2),  -- NOUVEAU
    (100, 'Menkam Betnga',    'mekat_fils', 2),  -- NOUVEAU
    (101, 'Mbeu Bânjâ',       'mekat_fils', 2);  -- NOUVEAU

-- Ndab MEKAT FILLE – Mveu NGOAHA
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (102, 'Chun mbà''',               'mekat_fille', 2),
    (103, 'Milonkwui',               'mekat_fille', 2),
    (104, 'Mânveu Ngotou',           'mekat_fille', 2),  -- NOUVEAU
    (105, 'Manenyatchoum',           'mekat_fille', 2),  -- NOUVEAU
    (106, 'Mâ Sah''Ndoumi',           'mekat_fille', 2),  -- NOUVEAU
    (107, 'Mânveu Ngandou Lâ''nven',  'mekat_fille', 2),  -- NOUVEAU
    (108, 'Njâh Mânven Tchoukoua',   'mekat_fille', 2),  -- NOUVEAU
    (109, 'Mândja Banen nveu Ngah',  'mekat_fille', 2);  -- NOUVEAU

-- ---------- Mveu NTANKOU (famille 7) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (110, 'Lô toc nsi', 'specifique', 2);

-- Ndab MEKAT FILS – Mveu NTANKOU
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (111, 'Té Tchou''nzin', 'mekat_fils',  2),
    (112, 'Njâ kamnfouo',   'mekat_fils',  2);

-- Ndab MEKAT FILLE – Mveu NTANKOU
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (113, 'Mâ choa cha''', 'mekat_fille', 2);

-- ---------- Mveu HÔ NZI (famille 8) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (114, 'Lô', 'specifique', 2);

-- Ndab MEKAT FILS – Mveu HÔ NZI
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (115, 'Mi Ndam nki', 'mekat_fils', 2);

-- Ndab MEKAT FILLE – Mveu HÔ NZI
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (116, 'Mâ mba'' foghe', 'mekat_fille', 2);

-- ---------- Mveu NZÖ NKEU (famille 9) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (117, 'Tontane', 'specifique', 2);

-- Ndab MEKAT FILS – Mveu NZÖ NKEU
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (118, 'Tâ nteunkou', 'mekat_fils', 2);

-- 1.2.2 BANGOULAP – familles intégrées

-- Ndab intégré commun aux familles du quartier Nzuidjong (LOU'NZE & CHABOU)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (119, 'Ngoû teune', 'specifique', 9);  -- NOUVEAU

-- Ndab MEKAT FILS – Mveu LOU'NZE (famille 10)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (120, 'Ngnya''nze', 'mekat_fils',  9);

-- Ndab MEKAT FILLE – Mveu LOU'NZE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (121, 'Njâtcheun', 'mekat_fille', 9);

-- Ndab MEKAT FILS – Mveu CHABOU (famille 11)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (122, 'Takouankeu', 'mekat_fils',  9);

-- Ndab MEKAT FILLE – Mveu CHABOU
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (123, 'Bouôndà''', 'mekat_fille', 9);

-- ---------- Ndjâ BAMEN (famille 12) – ENRICHI dans DRAFT2 ----------
-- Chefferie d'origine : BALOUA (id=8)

-- Ndab SPÉCIFIQUES (intégrés)
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (124, 'Ngû''nkub',          'specifique',  8),  -- NOUVEAU
    (125, 'Ngoû ntoâ ndù''',    'specifique',  8),  -- NOUVEAU
    (126, 'Ngoû mbat''là''',    'specifique',  8),  -- NOUVEAU
    (127, 'Ngub Tânveu Ntankeu','specifique',  8);  -- NOUVEAU

-- Ndab MEKAT FILS – Ndjâ BAMEN
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (128, 'Nka''tchou', 'mekat_fils',  8),  -- NOUVEAU
    (129, 'Djâ sa''ah', 'mekat_fils',  8);  -- NOUVEAU

-- Ndab MEKAT FILLE – Ndjâ BAMEN
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (130, 'Mâbânkam',       'mekat_fille', 8),  -- NOUVEAU
    (131, 'Kebat nounkame', 'mekat_fille', 8);  -- NOUVEAU

-- ---------- Mveu MBOÜNBA (famille 13, origine BAZOU) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (132, 'Tonta ngou gnou', 'specifique', 7);

-- Ndab MEKAT FILS – Mveu MBOÜNBA
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (133, 'Tabankui',   'mekat_fils', 7),
    (134, 'Mveu njeu',  'mekat_fils', 7),
    (135, 'Njâ''ntoù''','mekat_fils', 7);

-- Ndab MEKAT FILLE – Mveu MBOÜNBA
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (136, 'Tccha''ngha', 'mekat_fille', 7),
    (137, 'Mânjûnja',    'mekat_fille', 7);

-- 1.3 BAHOUOC (NOUVEAU)

-- ---------- Mveu Hà' (famille 14, chef supérieur) ----------

-- Ndab COMMUN
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (138, 'Ngoû tchù kemi', 'commun', 4);

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (139, 'Yâlo nguea', 'specifique', 4);

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (140, 'Tânduhà''', 'mekat_fils', 4);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (141, 'Kiinga', 'mekat_fille', 4);

-- ---------- Ndjâtat (famille 15) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (142, 'Ndjâ nkou''bet', 'specifique', 4);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (143, 'Njâ''nya', 'mekat_fille', 4);

-- ---------- Mveu Nghâ nva (famille 16) ----------
-- Ndab spécifique non renseigné

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (144, 'Tâleumdjou', 'mekat_fils', 4);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (145, 'Mâdjeûtchà''', 'mekat_fille', 4);

-- ---------- Mveu Nguet'tou (famille 17) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (146, 'Ngoû loa', 'specifique', 4);

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (147, 'Tawa''taa',        'mekat_fils', 4),
    (148, 'Ndjâ nkou''tchoua','mekat_fils', 4);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (149, 'Wa''nkame', 'mekat_fille', 4);

-- ---------- Mveu Tcheûmchù (famille 18) ----------
-- Ndab spécifique non renseigné

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (150, 'Tânguebet', 'mekat_fils', 4),
    (151, 'Kôngnoa',   'mekat_fils', 4);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (152, 'Mânkambet', 'mekat_fille', 4),
    (153, 'Miteu''nia', 'mekat_fille', 4);


-- 1.4 BAMAHA (NOUVEAU)

-- ---------- Mveu Njà'Mak (famille 19) ----------

-- Ndab SPÉCIFIQUES (Ndab là')
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (154, 'Ngoû teundoù''',                 'specifique', 5),
    (155, 'Ngoû njâlà''',                   'specifique', 5),
    (156, 'Ngoû tangmbà''',                 'specifique', 5),
    (157, 'Ngoû njâwat''nsà''',              'specifique', 5),
    (158, 'Ngoû toulong',                   'specifique', 5),
    (159, 'Ngoû ndjà'' megni wà''',          'specifique', 5),
    (160, 'Ngoû ndjà''netcha',               'specifique', 5),
    (161, 'Ngoû ndjà'' manyandjeu',          'specifique', 5),
    (162, 'Ngoû mbeu Soumibou',             'specifique', 5),
    (163, 'Ngoù ndjà tanveu Tounga nvegha', 'specifique', 5);

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (164, 'Tanounkeu',  'mekat_fils', 5),
    (165, 'Kenâ ngoua', 'mekat_fils', 5);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (166, 'Njdjânou',          'mekat_fille', 5),
    (167, 'Makena ngoua',      'mekat_fille', 5),
    (168, 'Mänkwi mbà''gnia',  'mekat_fille', 5),
    (169, 'Mâ ngoa Bonanjo',   'mekat_fille', 5),
    (170, 'Mângoa Banandalé',  'mekat_fille', 5),
    (171, 'Mâtchou'' Bou''nga', 'mekat_fille', 5),
    (172, 'Mânveu Nya',         'mekat_fille', 5),
    (173, 'Mâmenkam Mbâ''ndu',  'mekat_fille', 5);


-- ============================
-- 1.5 BAGNOUN (NOUVEAU)
-- ============================

-- ---------- Mveu Ngnoun (famille 20) ----------

-- Ndab SPÉCIFIQUE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (174, 'Ndeù''ngnï''', 'specifique', 3);

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (175, 'Ndontchou', 'mekat_fils', 3);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (176, 'Ngueeou', 'mekat_fille', 3);


-- ============================
-- 1.6.1 BANGANGTE – noyau central (NOUVEAU)
-- ============================

-- ---------- Mveu Ngâmi (famille 21, chef supérieur) ----------

-- Ndab COMMUN
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (177, 'Nsog''njoû''', 'commun', 6);

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (178, 'Tâleundja''', 'mekat_fils', 6),
    (179, 'Nyambè',      'mekat_fils', 6),
    (180, 'Menkatchub',  'mekat_fils', 6);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (181, 'Tchânkou',    'mekat_fille', 6),
    (182, 'Mâme ntàa',  'mekat_fille', 6),
    (183, 'Manguemka''', 'mekat_fille', 6);

-- ---------- Ndjâ Nzoua (famille 22) ----------

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (184, 'Tâ mboudam', 'mekat_fils', 6);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (185, 'Nkeuâfeu''', 'mekat_fille', 6);

-- ---------- Ndjâ Mbia (famille 23) ----------

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (186, 'Tanounja', 'mekat_fils', 6);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (187, 'Mayannkeu', 'mekat_fille', 6);

-- ---------- Menmanveu Ketcha & Mveun Tchou (famille 24) ----------

-- Ndab MEKAT FILS
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (188, 'Tâ nzi''', 'mekat_fils', 6);

-- Ndab MEKAT FILLE
INSERT INTO ndab (id_ndab, nom, type_ndab, id_chefferie_origine) VALUES
    (189, 'Mâlilong', 'mekat_fille', 6);


-- ------------------------------------------------------------
-- 5. ASSOCIATIONS FAMILLE – NDAB
-- ------------------------------------------------------------

-- == BAKONG ==

-- Ndab COMMUNS (Ngou Kwa'ntum + Ngou bang) → 3 familles
INSERT INTO famille_ndab VALUES (1, 1);
INSERT INTO famille_ndab VALUES (2, 1);
INSERT INTO famille_ndab VALUES (3, 1);
INSERT INTO famille_ndab VALUES (1, 2);
INSERT INTO famille_ndab VALUES (2, 2);
INSERT INTO famille_ndab VALUES (3, 2);

-- Mveu Toû Kôo (famille 1)
INSERT INTO famille_ndab VALUES (1, 3);
INSERT INTO famille_ndab VALUES (1, 4);
INSERT INTO famille_ndab VALUES (1, 5);
INSERT INTO famille_ndab VALUES (1, 6);
INSERT INTO famille_ndab VALUES (1, 7);
INSERT INTO famille_ndab VALUES (1, 8);
INSERT INTO famille_ndab VALUES (1, 9);
INSERT INTO famille_ndab VALUES (1, 10);
INSERT INTO famille_ndab VALUES (1, 11);
INSERT INTO famille_ndab VALUES (1, 12);
INSERT INTO famille_ndab VALUES (1, 13);
INSERT INTO famille_ndab VALUES (1, 14);
INSERT INTO famille_ndab VALUES (1, 15);
INSERT INTO famille_ndab VALUES (1, 16);

-- Mveu Ntandjâ (famille 2)
INSERT INTO famille_ndab VALUES (2, 17);
INSERT INTO famille_ndab VALUES (2, 18);
INSERT INTO famille_ndab VALUES (2, 19);
INSERT INTO famille_ndab VALUES (2, 20);
INSERT INTO famille_ndab VALUES (2, 21);
INSERT INTO famille_ndab VALUES (2, 22);
INSERT INTO famille_ndab VALUES (2, 23);

-- Mveu Ntandjà'a (famille 3)
INSERT INTO famille_ndab VALUES (3, 24);
INSERT INTO famille_ndab VALUES (3, 25);
INSERT INTO famille_ndab VALUES (3, 26);
INSERT INTO famille_ndab VALUES (3, 27);
INSERT INTO famille_ndab VALUES (3, 28);
INSERT INTO famille_ndab VALUES (3, 29);
INSERT INTO famille_ndab VALUES (3, 30);
INSERT INTO famille_ndab VALUES (3, 31);
INSERT INTO famille_ndab VALUES (3, 32);
INSERT INTO famille_ndab VALUES (3, 33);
INSERT INTO famille_ndab VALUES (3, 34);
INSERT INTO famille_ndab VALUES (3, 35);
INSERT INTO famille_ndab VALUES (3, 36);
INSERT INTO famille_ndab VALUES (3, 37);
INSERT INTO famille_ndab VALUES (3, 38);

-- == BANGOULAP – internes ==

-- Mveu NZOUAMI (famille 4)
INSERT INTO famille_ndab VALUES (4, 39);
INSERT INTO famille_ndab VALUES (4, 40);
INSERT INTO famille_ndab VALUES (4, 41);
INSERT INTO famille_ndab VALUES (4, 42);
INSERT INTO famille_ndab VALUES (4, 43);
INSERT INTO famille_ndab VALUES (4, 44);
INSERT INTO famille_ndab VALUES (4, 45);
INSERT INTO famille_ndab VALUES (4, 46);
INSERT INTO famille_ndab VALUES (4, 47);
INSERT INTO famille_ndab VALUES (4, 48);
INSERT INTO famille_ndab VALUES (4, 49);
INSERT INTO famille_ndab VALUES (4, 50);
INSERT INTO famille_ndab VALUES (4, 51);
INSERT INTO famille_ndab VALUES (4, 52);
INSERT INTO famille_ndab VALUES (4, 53);
INSERT INTO famille_ndab VALUES (4, 54);
INSERT INTO famille_ndab VALUES (4, 55);
INSERT INTO famille_ndab VALUES (4, 56);
INSERT INTO famille_ndab VALUES (4, 57);
INSERT INTO famille_ndab VALUES (4, 58);
INSERT INTO famille_ndab VALUES (4, 59);

-- Njâ MBAGNIA (famille 5)
INSERT INTO famille_ndab VALUES (5, 60);
INSERT INTO famille_ndab VALUES (5, 61);
INSERT INTO famille_ndab VALUES (5, 62);
INSERT INTO famille_ndab VALUES (5, 63);
INSERT INTO famille_ndab VALUES (5, 64);
INSERT INTO famille_ndab VALUES (5, 65);
INSERT INTO famille_ndab VALUES (5, 66);
INSERT INTO famille_ndab VALUES (5, 67);
INSERT INTO famille_ndab VALUES (5, 68);
INSERT INTO famille_ndab VALUES (5, 69);
INSERT INTO famille_ndab VALUES (5, 70);
INSERT INTO famille_ndab VALUES (5, 71);
INSERT INTO famille_ndab VALUES (5, 72);
INSERT INTO famille_ndab VALUES (5, 73);
INSERT INTO famille_ndab VALUES (5, 74);
INSERT INTO famille_ndab VALUES (5, 75);
INSERT INTO famille_ndab VALUES (5, 76);
INSERT INTO famille_ndab VALUES (5, 77);
INSERT INTO famille_ndab VALUES (5, 78);
INSERT INTO famille_ndab VALUES (5, 79);
INSERT INTO famille_ndab VALUES (5, 80);
INSERT INTO famille_ndab VALUES (5, 81);
INSERT INTO famille_ndab VALUES (5, 82);
INSERT INTO famille_ndab VALUES (5, 83);
INSERT INTO famille_ndab VALUES (5, 84);

-- Mveu NGOAHA (famille 6)
INSERT INTO famille_ndab VALUES (6, 85);
INSERT INTO famille_ndab VALUES (6, 86);
INSERT INTO famille_ndab VALUES (6, 87);
INSERT INTO famille_ndab VALUES (6, 88);
INSERT INTO famille_ndab VALUES (6, 89);
INSERT INTO famille_ndab VALUES (6, 90);
INSERT INTO famille_ndab VALUES (6, 91);
INSERT INTO famille_ndab VALUES (6, 92);
INSERT INTO famille_ndab VALUES (6, 93);
INSERT INTO famille_ndab VALUES (6, 94);
INSERT INTO famille_ndab VALUES (6, 95);
INSERT INTO famille_ndab VALUES (6, 96);
INSERT INTO famille_ndab VALUES (6, 97);
INSERT INTO famille_ndab VALUES (6, 98);
INSERT INTO famille_ndab VALUES (6, 99);
INSERT INTO famille_ndab VALUES (6, 100);
INSERT INTO famille_ndab VALUES (6, 101);
INSERT INTO famille_ndab VALUES (6, 102);
INSERT INTO famille_ndab VALUES (6, 103);
INSERT INTO famille_ndab VALUES (6, 104);
INSERT INTO famille_ndab VALUES (6, 105);
INSERT INTO famille_ndab VALUES (6, 106);
INSERT INTO famille_ndab VALUES (6, 107);
INSERT INTO famille_ndab VALUES (6, 108);
INSERT INTO famille_ndab VALUES (6, 109);

-- Mveu NTANKOU (famille 7)
INSERT INTO famille_ndab VALUES (7, 110);
INSERT INTO famille_ndab VALUES (7, 111);
INSERT INTO famille_ndab VALUES (7, 112);
INSERT INTO famille_ndab VALUES (7, 113);

-- Mveu HÔ NZI (famille 8)
INSERT INTO famille_ndab VALUES (8, 114);
INSERT INTO famille_ndab VALUES (8, 115);
INSERT INTO famille_ndab VALUES (8, 116);

-- Mveu NZÖ NKEU (famille 9)
INSERT INTO famille_ndab VALUES (9, 117);
INSERT INTO famille_ndab VALUES (9, 118);

-- == BANGOULAP – intégrées ==

-- Mveu LOU'NZE (famille 10) – partage Ngoû teune (119) avec CHABOU
INSERT INTO famille_ndab VALUES (10, 119);
INSERT INTO famille_ndab VALUES (10, 120);
INSERT INTO famille_ndab VALUES (10, 121);

-- Mveu CHABOU (famille 11)
INSERT INTO famille_ndab VALUES (11, 119);
INSERT INTO famille_ndab VALUES (11, 122);
INSERT INTO famille_ndab VALUES (11, 123);

-- Ndjâ BAMEN (famille 12)
INSERT INTO famille_ndab VALUES (12, 124);
INSERT INTO famille_ndab VALUES (12, 125);
INSERT INTO famille_ndab VALUES (12, 126);
INSERT INTO famille_ndab VALUES (12, 127);
INSERT INTO famille_ndab VALUES (12, 128);
INSERT INTO famille_ndab VALUES (12, 129);
INSERT INTO famille_ndab VALUES (12, 130);
INSERT INTO famille_ndab VALUES (12, 131);

-- Mveu MBOÜNBA (famille 13)
INSERT INTO famille_ndab VALUES (13, 132);
INSERT INTO famille_ndab VALUES (13, 133);
INSERT INTO famille_ndab VALUES (13, 134);
INSERT INTO famille_ndab VALUES (13, 135);
INSERT INTO famille_ndab VALUES (13, 136);
INSERT INTO famille_ndab VALUES (13, 137);

-- == BAHOUOC ==

-- Mveu Hà' (famille 14)
INSERT INTO famille_ndab VALUES (14, 138);
INSERT INTO famille_ndab VALUES (14, 139);
INSERT INTO famille_ndab VALUES (14, 140);
INSERT INTO famille_ndab VALUES (14, 141);

-- Ndjâtat (famille 15)
INSERT INTO famille_ndab VALUES (15, 142);
INSERT INTO famille_ndab VALUES (15, 143);

-- Mveu Nghâ nva (famille 16)
INSERT INTO famille_ndab VALUES (16, 144);
INSERT INTO famille_ndab VALUES (16, 145);

-- Mveu Nguet'tou (famille 17)
INSERT INTO famille_ndab VALUES (17, 146);
INSERT INTO famille_ndab VALUES (17, 147);
INSERT INTO famille_ndab VALUES (17, 148);
INSERT INTO famille_ndab VALUES (17, 149);

-- Mveu Tcheûmchù (famille 18)
INSERT INTO famille_ndab VALUES (18, 150);
INSERT INTO famille_ndab VALUES (18, 151);
INSERT INTO famille_ndab VALUES (18, 152);
INSERT INTO famille_ndab VALUES (18, 153);

-- == BAMAHA ==

-- Mveu Njà'Mak (famille 19)
INSERT INTO famille_ndab VALUES (19, 154);
INSERT INTO famille_ndab VALUES (19, 155);
INSERT INTO famille_ndab VALUES (19, 156);
INSERT INTO famille_ndab VALUES (19, 157);
INSERT INTO famille_ndab VALUES (19, 158);
INSERT INTO famille_ndab VALUES (19, 159);
INSERT INTO famille_ndab VALUES (19, 160);
INSERT INTO famille_ndab VALUES (19, 161);
INSERT INTO famille_ndab VALUES (19, 162);
INSERT INTO famille_ndab VALUES (19, 163);
INSERT INTO famille_ndab VALUES (19, 164);
INSERT INTO famille_ndab VALUES (19, 165);
INSERT INTO famille_ndab VALUES (19, 166);
INSERT INTO famille_ndab VALUES (19, 167);
INSERT INTO famille_ndab VALUES (19, 168);
INSERT INTO famille_ndab VALUES (19, 169);
INSERT INTO famille_ndab VALUES (19, 170);
INSERT INTO famille_ndab VALUES (19, 171);
INSERT INTO famille_ndab VALUES (19, 172);
INSERT INTO famille_ndab VALUES (19, 173);

-- == BAGNOUN ==

-- Mveu Ngnoun (famille 20)
INSERT INTO famille_ndab VALUES (20, 174);
INSERT INTO famille_ndab VALUES (20, 175);
INSERT INTO famille_ndab VALUES (20, 176);

-- == BANGANGTE – noyau central 1.6.1 ==

-- Mveu Ngâmi (famille 21)
INSERT INTO famille_ndab VALUES (21, 177);
INSERT INTO famille_ndab VALUES (21, 178);
INSERT INTO famille_ndab VALUES (21, 179);
INSERT INTO famille_ndab VALUES (21, 180);
INSERT INTO famille_ndab VALUES (21, 181);
INSERT INTO famille_ndab VALUES (21, 182);
INSERT INTO famille_ndab VALUES (21, 183);

-- Ndjâ Nzoua (famille 22)
INSERT INTO famille_ndab VALUES (22, 184);
INSERT INTO famille_ndab VALUES (22, 185);

-- Ndjâ Mbia (famille 23)
INSERT INTO famille_ndab VALUES (23, 186);
INSERT INTO famille_ndab VALUES (23, 187);

-- Menmanveu Ketcha & Mveun Tchou (famille 24)
INSERT INTO famille_ndab VALUES (24, 188);
INSERT INTO famille_ndab VALUES (24, 189);
