{{-- resources/views/sections/footer.blade.php --}}

@php
  $serverIp = $serverIp ?? 'play.mikoshi.fr';
  $discordUrl = $discordUrl ?? '#';

  $footerNavigation = [
    ['label' => 'Accueil', 'url' => home_url('/')],
    ['label' => 'Wiki', 'url' => home_url('/wiki/')],
    ['label' => 'Règlement', 'url' => home_url('/reglement/')],
    ['label' => 'Vote', 'url' => home_url('/vote/')],
    ['label' => 'Boutique', 'url' => home_url('/boutique/')],
  ];

  $footerLegal = [
    ['label' => 'CGU', 'url' => home_url('/cgu/')],
    ['label' => 'CGV', 'url' => home_url('/cgv/')],
    ['label' => 'Confidentialité', 'url' => home_url('/politique-de-confidentialite/')],
    ['label' => 'Cookies', 'url' => home_url('/cookies/')],
  ];
@endphp

<footer class="mk-footer" data-site-footer>
  <div class="mk-footer__signal" aria-hidden="true"></div>

  <div class="mk-container mk-footer__main">
    <section class="mk-footer__identity">
      <a href="{{ home_url('/') }}" class="mk-footer__brand" aria-label="Accueil MIKOSHI">
        <span class="mk-footer__brand-mark">M</span>

        <span>
          <strong>MIKOSHI</strong>
          <small>SURVIVAL <em>CYBERPUNK</em></small>
        </span>
      </a>

      <p>
        Serveur Minecraft semi-RP cyberpunk mêlant survie, contrats,
        progression, économie et corporations.
      </p>

      <div class="mk-footer__server">
        <span class="mk-footer__server-status">
          <i></i>
          SERVEUR ACCESSIBLE
        </span>

        <strong>{{ $serverIp }}</strong>

        <button
          type="button"
          data-footer-copy-ip
          data-server-ip="{{ esc_attr($serverIp) }}"
        >
          Copier l’adresse
        </button>
      </div>
    </section>

    <section class="mk-footer__column">
      <span class="mk-footer__title">NAVIGATION</span>

      <nav aria-label="Navigation du pied de page">
        @foreach ($footerNavigation as $item)
          <a href="{{ $item['url'] }}">
            <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            {{ $item['label'] }}
          </a>
        @endforeach
      </nav>
    </section>

    <section class="mk-footer__column">
      <span class="mk-footer__title">INFORMATIONS</span>

      <nav aria-label="Informations juridiques">
        @foreach ($footerLegal as $item)
          <a href="{{ $item['url'] }}">
            <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            {{ $item['label'] }}
          </a>
        @endforeach

        <button type="button" data-cookie-settings-open>
          <span>05</span>
          Gérer mes cookies
        </button>
      </nav>
    </section>

    <section class="mk-footer__community">
      <span class="mk-footer__title">COMMUNAUTÉ</span>

      <h2>REJOINS LE RÉSEAU</h2>

      <p>
        Retrouve les annonces, le support, les événements et les informations
        liées au lancement de MIKOSHI.
      </p>

      <a
        href="{{ $discordUrl }}"
        class="mk-footer__discord"
        target="_blank"
        rel="noopener noreferrer"
      >
        Accéder au Discord
        <span aria-hidden="true">↗</span>
      </a>
    </section>
  </div>

  <div class="mk-footer__bottom">
    <div class="mk-container">
      <span>© {{ date('Y') }} MIKOSHI NETWORK</span>
      <span>NODE: WEB-FOOTER-01</span>
      <span>STATUS: ONLINE</span>
    </div>
  </div>

  <div class="mk-footer-toast" role="status" aria-live="polite" data-footer-toast hidden>
    <span data-footer-toast-message></span>
  </div>

  @include('components.legal.cookie-panel')
</footer>
