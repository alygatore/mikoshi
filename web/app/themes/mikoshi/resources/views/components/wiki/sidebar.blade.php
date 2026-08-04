@php
  $wikiNavigation = $wikiNavigation ?? [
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
@endphp

<div class="mk-wiki-sidebar__brand">
  <span>MIKOSHI NETWORK</span>
  <strong>GUIDE DE L’AGENT</strong>
  <small>BASE DE DONNÉES PUBLIQUE</small>
</div>

<nav class="mk-wiki-sidebar__nav" aria-label="Navigation du wiki">
  @foreach ($wikiNavigation as $item)
    <a
      href="{{ $item['url'] }}"
      class="mk-wiki-sidebar__link {{
        untrailingslashit(url()->current()) === untrailingslashit($item['url'])
          ? 'is-active'
          : ''
      }}"
    >
      <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
      <strong>{{ $item['label'] }}</strong>
    </a>
  @endforeach
</nav>

<div class="mk-wiki-sidebar__footer">
  <span>NODE: WIKI-01</span>
  <span class="mk-wiki-sidebar__online"><i></i> ONLINE</span>
</div>
