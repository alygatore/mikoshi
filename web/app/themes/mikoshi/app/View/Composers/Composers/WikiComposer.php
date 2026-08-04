<?php

namespace App\View\Composers;

use App\Wiki\WikiData;
use Roots\Acorn\View\Composer;

class WikiComposer extends Composer
{
    public static $views = [
        'layouts.wiki',
        'wiki.*',
        'components.wiki.*',
        'template-wiki',
        'template-wiki-section',
    ];

    public function with(): array
    {
        return [
            'wikiNavigation' => WikiData::navigation(),
            'wikiRanks' => WikiData::ranks(),
            'wikiContracts' => WikiData::contracts(),
            'wikiCorporations' => WikiData::corporations(),
            'wikiCurrencies' => WikiData::currencies(),
            'wikiResources' => WikiData::resources(),
            'wikiCrafts' => WikiData::crafts(),
            'wikiChips' => WikiData::chips(),
            'wikiCommands' => WikiData::commands(),
            'wikiFaq' => WikiData::faq(),
        ];
    }
}
