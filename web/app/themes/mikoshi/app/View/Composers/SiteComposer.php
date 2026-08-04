<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class SiteComposer extends Composer
{
    /**
     * Rend les données disponibles dans toutes les vues Blade.
     */
    public static $views = [
        '*',
    ];

    /**
     * Données globales du site.
     */
    public function with(): array
    {
        error_log('SiteComposer chargé');

        return [
            'navItems' => $this->navItems(),
            'discordUrl' => $this->discordUrl(),
            'serverIp' => $this->serverIp(),
            'serverVersion' => $this->serverVersion(),
            'socialLinks' => $this->socialLinks(),
            'footerLinks' => $this->footerLinks(),
            'shopUrl' => $this->shopUrl(),
        ];
    }

    private function navItems(): array
    {
        return [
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
        ];
    }

    private function discordUrl(): string
    {
        return 'https://discord.gg/hF2XntNcu2';
    }

    private function serverIp(): string
    {
        return 'play.mikoshi.fr';
    }

    private function serverVersion(): string
    {
        return 'Java 26.2';
    }

    private function shopUrl(): string
    {
        return home_url('/boutique/');
    }

    

    private function socialLinks(): array
    {
        return [
            [
                'label' => 'Discord',
                'url' => $this->discordUrl(),
            ],
            [
                'label' => 'TikTok',
                'url' => '#',
            ],
            [
                'label' => 'YouTube',
                'url' => '#',
            ],
        ];
    }

    private function footerLinks(): array
    {
        return [
            [
                'label' => 'Règlement',
                'url' => home_url('/reglement/'),
            ],
            [
                'label' => 'Mentions légales',
                'url' => home_url('/mentions-legales/'),
            ],
            [
                'label' => 'Confidentialité',
                'url' => home_url('/politique-de-confidentialite/'),
            ],
        ];
    }
}