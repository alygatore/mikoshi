<?php

namespace App\View\Composers;

use App\Wiki\WikiData;
use Roots\Acorn\View\Composer;

class WikiComposer extends Composer
{
    /**
     * Vues auxquelles les données du wiki seront injectées.
     */
    public static $views = [
        'layouts.wiki',
        'template-wiki',
        'template-wiki-section',
        'wiki.*',
        'components.wiki.*',
    ];

    /**
     * Données disponibles dans les vues Blade du wiki.
     */
    public function with(): array
    {
        return [
            'wikiNavigation' => $this->navigation(),
            'wikiRanks' => $this->ranks(),
            'wikiContracts' => $this->contracts(),
            'wikiCorporations' => $this->corporations(),
            'wikiCurrencies' => $this->currencies(),
            'wikiResources' => $this->resources(),
            'wikiCrafts' => $this->crafts(),
            'wikiChips' => $this->chips(),
            'wikiCommands' => $this->commands(),
            'wikiFaq' => $this->faq(),
        ];
    }

    private function navigation(): array
    {
        return WikiData::navigation();
    }

    private function ranks(): array
    {
        return WikiData::ranks();
    }

    private function contracts(): array
    {
        return WikiData::contracts();
    }

    private function corporations(): array
    {
        return WikiData::corporations();
    }

    private function currencies(): array
    {
        return WikiData::currencies();
    }

    private function resources(): array
    {
        return WikiData::resources();
    }

    private function crafts(): array
    {
        return WikiData::crafts();
    }

    private function chips(): array
    {
        return WikiData::chips();
    }

    private function commands(): array
    {
        return WikiData::commands();
    }

    private function faq(): array
    {
        return WikiData::faq();
    }
}