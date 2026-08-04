<x-wiki.section-header
  index="00"
  eyebrow="MIKOSHI DATABASE"
  title="Guide de l’Agent"
  description="Retrouve toutes les informations nécessaires pour comprendre la progression, l’économie et les systèmes personnalisés du serveur."
/>

<section class="mk-wiki-hero-panel">
  <div>
    <span class="mk-wiki-eyebrow">ACCÈS AUTORISÉ</span>
    <h2>BIENVENUE DANS LE RÉSEAU</h2>
    <p>
      Ce wiki rassemble les concepts du serveur, les commandes accessibles aux joueurs,
      les ressources personnalisées et les recettes importantes.
    </p>
  </div>

  <div class="mk-wiki-hero-panel__status">
    <span><i></i> SYSTÈME OPÉRATIONNEL</span>
    <strong>{{ $serverIp ?? 'play.mikoshi.fr' }}</strong>
    <small>{{ $serverVersion ?? 'Minecraft Java' }}</small>
  </div>
</section>

<section class="mk-wiki-dashboard">
  @foreach (($wikiNavigation ?? []) as $item)
    @continue(($item['slug'] ?? '') === 'accueil')

    <a
      href="{{ $item['url'] }}"
      class="mk-wiki-dashboard__card"
      data-wiki-search-item
      data-search="{{ strtolower($item['label']) }}"
    >
      <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
      <strong>{{ $item['label'] }}</strong>
      <small>Consulter la base de données</small>
    </a>
  @endforeach
</section>

<section class="mk-wiki-panel">
  <span class="mk-wiki-eyebrow">PARCOURS CONSEILLÉ</span>
  <h2>Premiers pas</h2>

  <div class="mk-wiki-steps">
    @foreach ([
      ['01', 'Rejoins le serveur', 'Ajoute l’adresse du serveur dans Minecraft Java.'],
      ['02', 'Découvre le spawn', 'Consulte les hologrammes et les points d’intérêt.'],
      ['03', 'Accepte un contrat', 'Commence par une mission Standard.'],
      ['04', 'Progresse', 'Remplis les conditions nécessaires au rankup.'],
    ] as [$number, $title, $text])
      <article data-wiki-search-item data-search="{{ strtolower($title . ' ' . $text) }}">
        <span>{{ $number }}</span>
        <h3>{{ $title }}</h3>
        <p>{{ $text }}</p>
      </article>
    @endforeach
  </div>
</section>
