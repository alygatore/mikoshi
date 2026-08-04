<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Header extends Composer
{
    public static $views = [
        'sections.header',
    ];

    public function with(): array
    {
        return [
            'navItems' => [
                [
                    'label' => 'Accueil',
                    'url' => home_url('/'),
                ],
                [
                    'label' => 'Wiki',
                    'url' => home_url('/wiki/'),
                ],
                [
                    'label' => 'Règlement',
                    'url' => home_url('/reglement/'),
                ],
                [
                    'label' => 'Vote',
                    'url' => home_url('/vote/'),
                ],
                [
                    'label' => 'Boutique',
                    'url' => home_url('/boutique/'),
                ],
            ],

            'discordUrl' => 'https://discord.gg/hF2XntNcu2',
        ];
    }
}