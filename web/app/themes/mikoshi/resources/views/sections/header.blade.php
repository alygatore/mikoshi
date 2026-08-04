<header class="mk-header" data-site-header>
    <div class="mk-container mk-header__inner">
      <a class="mk-brand" href="{{ home_url('/') }}" aria-label="Retour à l'accueil Mikoshi">
        <span class="mk-brand__mark" aria-hidden="true">
          <span class="mk-brand__m">M</span>
        </span>
        <span class="mk-brand__text">
          <strong>MIKOSHI</strong>
          <small>SURVIVAL <span>CYBERPUNK</span></small>
        </span>
      </a>

      <nav class="mk-nav" aria-label="Navigation principale">
        @foreach (($navItems ?? []) as $item)
          <a
            class="mk-nav__link {{ url()->current() === untrailingslashit($item['url']) ? 'is-active' : '' }}"
            href="{{ $item['url'] }}"
          >
            {{ $item['label'] }}
          </a>
        @endforeach
      </nav>

      <a class="mk-button mk-button--compact" href="#rejoindre">
        Jouer maintenant
      </a>

      <button
        class="mk-menu-toggle"
        type="button"
        aria-label="Ouvrir le menu"
        aria-expanded="false"
        aria-controls="mikoshi-mobile-menu"
        data-menu-toggle
      >
        <span></span><span></span><span></span>
      </button>
    </div>

    <div class="mk-mobile-nav" id="mikoshi-mobile-menu" data-mobile-menu hidden>
      <div class="mk-container mk-mobile-nav__inner">
        @foreach ($navItems as $item)
          <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @endforeach
        <a class="mk-button" href="#rejoindre">Jouer maintenant</a>
      </div>
    </div>
</header>
