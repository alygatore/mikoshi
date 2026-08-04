@php
  $links = [
    ['label' => 'Accueil', 'url' => home_url('/')],
    ['label' => 'Wiki', 'url' => home_url('/wiki/')],
    ['label' => 'Règlement', 'url' => home_url('/reglement/')],
    ['label' => 'Vote', 'url' => home_url('/vote/')],
    ['label' => 'Boutique', 'url' => home_url('/boutique/')],
  ];
@endphp

<header class="site-header" data-site-header>
  <div class="container site-header__inner">
    <a class="brand" href="{{ home_url('/') }}" aria-label="Retour à l'accueil Mikoshi">
      <span class="brand__mark" aria-hidden="true">
        <span class="brand__mark-letter">M</span>
      </span>
      <span class="brand__text">
        <strong>MIKOSHI</strong>
        <small>SURVIVAL CYBERPUNK</small>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-nav-toggle>
      <span></span><span></span><span></span>
      <span class="screen-reader-text">Ouvrir le menu</span>
    </button>

    <nav id="primary-navigation" class="primary-nav" aria-label="Navigation principale" data-primary-nav>
      @foreach ($links as $link)
        <a class="primary-nav__link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
      @endforeach
      <a class="button button--primary primary-nav__cta" href="{{ home_url('/comment-rejoindre/') }}">Jouer maintenant</a>
    </nav>
  </div>
</header>
