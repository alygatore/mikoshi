<?php

namespace App\Wiki;

class WikiData
{
    public static function navigation(): array
    {
        return [
            ['label' => 'Accueil', 'slug' => 'accueil', 'url' => home_url('/wiki/')],
            ['label' => 'Progression', 'slug' => 'progression', 'url' => home_url('/wiki/progression/')],
            ['label' => 'Contrats', 'slug' => 'contrats', 'url' => home_url('/wiki/contrats/')],
            ['label' => 'Corporations', 'slug' => 'corpos', 'url' => home_url('/wiki/corpos/')],
            ['label' => 'Économie', 'slug' => 'economie', 'url' => home_url('/wiki/economie/')],
            ['label' => 'Ressources', 'slug' => 'ressources', 'url' => home_url('/wiki/ressources/')],
            ['label' => 'Crafts', 'slug' => 'crafts', 'url' => home_url('/wiki/crafts/')],
            ['label' => 'Puces', 'slug' => 'puces', 'url' => home_url('/wiki/puces/')],
            ['label' => 'Donjons', 'slug' => 'donjons', 'url' => home_url('/wiki/donjons/')],
            ['label' => 'Commandes', 'slug' => 'commandes', 'url' => home_url('/wiki/commandes/')],
            ['label' => 'FAQ', 'slug' => 'faq', 'url' => home_url('/wiki/faq/')],
        ];
    }

    public static function ranks(): array
    {
        return [
            [
                'name' => 'Eveil',
                'type' => 'Initial',
                'requirements' => ['Première connexion'],
                'unlocks' => ['Tutoriel', 'Contrats Standard', 'Récompense de bienvenue'],
            ],
            [
                'name' => 'Néo',
                'type' => 'Certification I',
                'requirements' => ['Terminer 10 contrats', 'Gagner 5 000 crédits', 'Récupérer une Puce commune'],
                'unlocks' => ['Nouvelles permissions', 'Accès à des récompenses supplémentaires'],
            ],
            [
                'name' => 'Rookie',
                'type' => 'Certification II',
                'requirements' => ['Terminer 25 contrats', 'Participer à un événement', 'Effectuer un vote'],
                'unlocks' => ['Contrats Prioritaires', 'Accès à davantage de crafts'],
            ],
            [
                'name' => 'Rôdeur',
                'type' => 'Certification III',
                'requirements' => ['Explorer le Nether', 'Fabriquer une Puce rare', 'Accumuler 15 000 crédits'],
                'unlocks' => ['Zones avancées', 'Objets technologiques supplémentaires'],
            ],
            [
                'name' => 'Runner',
                'type' => 'Certification IV',
                'requirements' => ['Réussir un contrat Critique', 'Participer à un donjon', 'Posséder plusieurs puces'],
                'unlocks' => ['Contrats avancés', 'Progression Corpo renforcée'],
            ],
            [
                'name' => 'Ranger',
                'type' => 'Certification V',
                'requirements' => ['Explorer des zones rares', 'Réussir plusieurs événements', 'Valider les objectifs économiques'],
                'unlocks' => ['Missions spécialisées', 'Accès à des technologies supérieures'],
            ],
            [
                'name' => 'Agent',
                'type' => 'Certification VI',
                'requirements' => ['Finaliser les objectifs de la version initiale', 'Valider le dossier de promotion'],
                'unlocks' => ['Contenu de haut niveau', 'Badge Agent'],
            ],
        ];
    }

    public static function contracts(): array
    {
        return [
            [
                'tier' => 'Standard',
                'title' => 'Opérations courantes',
                'description' => 'Missions simples conçues pour découvrir les mécaniques du serveur.',
                'examples' => ['Extraction de ressources', 'Livraison de composants', 'Élimination de monstres'],
                'reward' => 'Crédits, XP et objets communs',
            ],
            [
                'tier' => 'Prioritaire',
                'title' => 'Opérations renforcées',
                'description' => 'Contrats plus rentables demandant davantage de préparation.',
                'examples' => ['Ravitaillement urgent', 'Sécurisation de zone', 'Objectifs avec délai'],
                'reward' => 'Crédits supérieurs et composants rares',
            ],
            [
                'tier' => 'Critique',
                'title' => 'Missions dangereuses',
                'description' => 'Opérations à fort risque réservées aux joueurs correctement équipés.',
                'examples' => ['Zone hostile PvE', 'Boss ou groupe renforcé', 'Extraction sous menace'],
                'reward' => 'Puces rares, Jetons et butin avancé',
            ],
            [
                'tier' => 'Confidentiel',
                'title' => 'Dossiers classifiés',
                'description' => 'Contrats rares liés aux corporations, aux événements et au lore.',
                'examples' => ['Laboratoire abandonné', 'Terminal à pirater', 'Convoi corporatif'],
                'reward' => 'Technologies et récompenses exceptionnelles',
            ],
            [
                'tier' => 'Légendaire',
                'title' => 'Opérations exceptionnelles',
                'description' => 'Missions finales ou événementielles destinées aux groupes expérimentés.',
                'examples' => ['Donjon majeur', 'Boss mondial', 'Événement serveur'],
                'reward' => 'Butin exclusif et récompenses de prestige',
            ],
        ];
    }

    public static function corporations(): array
    {
        return [
            [
                'name' => 'Nova Mining',
                'speciality' => 'Minage',
                'description' => 'Corporation spécialisée dans l’extraction et la transformation des ressources.',
                'activities' => ['Minerais classiques', 'Rubis, Saphir et Cobalt', 'Événements miniers'],
            ],
            [
                'name' => 'Hydra Logistics',
                'speciality' => 'Pêche et livraison',
                'description' => 'Réseau chargé du ravitaillement, du transport et des ressources aquatiques.',
                'activities' => ['Pêche', 'Livraisons', 'Ravitaillement de contrats'],
            ],
            [
                'name' => 'BioSyn Labs',
                'speciality' => 'Agriculture',
                'description' => 'Corporation orientée production agricole, élevage et biotechnologies.',
                'activities' => ['Fermes', 'Récoltes', 'Composants biologiques'],
            ],
        ];
    }

    public static function currencies(): array
    {
        return [
            [
                'name' => 'Crédits',
                'type' => 'Monnaie courante',
                'description' => 'Monnaie principale utilisée pour les échanges et les dépenses quotidiennes.',
                'sources' => ['Contrats', 'Vente de ressources', 'Commerce entre joueurs'],
                'uses' => ['Boutiques', 'Services', 'Progression et rankup'],
            ],
            [
                'name' => 'Jetons Mikoshi',
                'type' => 'Progression',
                'description' => 'Monnaie rare consacrée aux technologies, cosmétiques et contenus avancés.',
                'sources' => ['Événements', 'Donjons', 'Contrats avancés'],
                'uses' => ['Implants', 'Drones', 'Cosmétiques', 'Téléphones'],
            ],
            [
                'name' => 'Puces de vote',
                'type' => 'Soutien',
                'description' => 'Récompense spéciale obtenue en votant pour le serveur.',
                'sources' => ['Sites de vote partenaires'],
                'uses' => ['Boutique de vote', 'Clés', 'Récompenses spéciales'],
            ],
        ];
    }

    public static function resources(): array
    {
        return [
            [
                'name' => 'Rubis',
                'rarity' => 'Rare',
                'description' => 'Minerai rouge utilisé pour les puces offensives et les circuits énergétiques.',
                'uses' => ['Puce rouge', 'Composants énergétiques', 'Objets technologiques'],
                'level' => 'Néo',
            ],
            [
                'name' => 'Saphir',
                'rarity' => 'Rare',
                'description' => 'Minerai bleu utilisé pour les puces de contrôle et les circuits logiques.',
                'uses' => ['Puce bleue', 'Scanners', 'Technologies réseau'],
                'level' => 'Rookie',
            ],
            [
                'name' => 'Cobalt',
                'rarity' => 'Rare',
                'description' => 'Minerai vert destiné aux puces utilitaires et aux technologies médicales.',
                'uses' => ['Puce verte', 'Objets de soin', 'Technologies agricoles'],
                'level' => 'Rôdeur',
            ],
        ];
    }

    public static function crafts(): array
    {
        return [
            [
                'title' => 'Puce commune',
                'result' => 'Puce commune',
                'ingredients' => [
                    null, 'Redstone', null,
                    'Fer', 'Saphir', 'Fer',
                    null, 'Redstone', null,
                ],
                'description' => 'Recette de base proposée pour les coffres communs. À synchroniser avec le plugin.',
            ],
            [
                'title' => 'Puce rare',
                'result' => 'Puce rare',
                'ingredients' => [
                    'Rubis', 'Saphir', 'Cobalt',
                    'Or', 'Diamant', 'Or',
                    'Rubis', 'Redstone', 'Cobalt',
                ],
                'description' => 'Recette avancée proposée pour les coffres rares. À synchroniser avec le plugin.',
            ],
            [
                'title' => 'Composant cybernétique',
                'result' => 'Circuit cyber',
                'ingredients' => [
                    null, 'Cuivre', null,
                    'Redstone', 'Quartz', 'Redstone',
                    null, 'Fer', null,
                ],
                'description' => 'Composant intermédiaire utilisable dans plusieurs crafts technologiques.',
            ],
        ];
    }

    public static function chips(): array
    {
        return [
            [
                'name' => 'Puce commune',
                'rarity' => 'Commune',
                'description' => 'Puce de décryptage destinée aux coffres de récompenses standards.',
                'access' => ['Coffres communs', 'Récompenses quotidiennes'],
                'source' => 'Craft, contrats ou récompenses de jeu',
            ],
            [
                'name' => 'Puce rare',
                'rarity' => 'Rare',
                'description' => 'Puce avancée permettant d’accéder à des récompenses de meilleure qualité.',
                'access' => ['Coffres rares', 'Laboratoires', 'Récompenses avancées'],
                'source' => 'Craft avancé, concours et événements',
            ],
            [
                'name' => 'Puce de vote',
                'rarity' => 'Spéciale',
                'description' => 'Puce obtenue en soutenant MIKOSHI sur les plateformes de vote.',
                'access' => ['Boutique de vote', 'Récompenses exclusives'],
                'source' => 'Vote validé sur une plateforme partenaire',
            ],
        ];
    }

    public static function commands(): array
    {
        return [
            [
                'category' => 'Objets personnalisés',
                'command' => '/blocs',
                'description' => 'Ouvre ou affiche la liste des blocs et objets personnalisés de MIKOSHI.',
                'permission' => 'Tous les joueurs',
            ],
            [
                'category' => 'Vote',
                'command' => '/vote',
                'description' => 'Affiche les liens ou le menu permettant de voter pour le serveur.',
                'permission' => 'Tous les joueurs',
            ],
            [
                'category' => 'Récompenses',
                'command' => '/livraison',
                'description' => 'Commande associée au plugin Cadeau. Son usage exact dépend de la configuration finale.',
                'permission' => 'À confirmer',
            ],
            [
                'category' => 'Donjons',
                'command' => '/dungeon',
                'description' => 'Commande principale du système de donjon. Les sous-commandes doivent être vérifiées.',
                'permission' => 'À confirmer',
            ],
            [
                'category' => 'Donjons',
                'command' => '/podium',
                'description' => 'Commande liée au podium des donjons. Vérifier si elle est publique ou réservée au staff.',
                'permission' => 'À confirmer',
            ],
        ];
    }

    public static function faq(): array
    {
        return [
            [
                'question' => 'Comment monter de rang ?',
                'answer' => 'Chaque rankup demande plusieurs objectifs : contrats, économie, progression technologique et validation finale.',
            ],
            [
                'question' => 'Comment obtenir une Puce commune ?',
                'answer' => 'Elle peut être fabriquée avec les ressources prévues, gagnée via certains contrats ou donnée en récompense.',
            ],
            [
                'question' => 'À quoi servent les minerais personnalisés ?',
                'answer' => 'Le Rubis, le Saphir et le Cobalt servent principalement aux crafts de puces et de composants technologiques.',
            ],
            [
                'question' => 'Comment rejoindre une corporation ?',
                'answer' => 'Le système exact dépendra de la version finale. Les premières spécialisations prévues sont le minage, la pêche et l’agriculture.',
            ],
            [
                'question' => 'Comment signaler un bug ?',
                'answer' => 'Utilise le support Discord et fournis une description, une capture et les circonstances du problème.',
            ],
        ];
    }
}
