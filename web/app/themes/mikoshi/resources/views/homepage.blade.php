
{{--
  Template Name: Homepage
--}}

@extends('layouts.app')

@section('content')
@php
  $serverIp = 'play.mikoshi.fr';
  $serverVersion = '26.2';
  $discordUrl = 'https://discord.gg/hF2XntNcu2';

  $navItems = [
    ['label' => 'Accueil', 'url' => home_url('/')],
    ['label' => 'Wiki', 'url' => home_url('/wiki/')],
    ['label' => 'Règlement', 'url' => home_url('/reglement/')],
    ['label' => 'Vote', 'url' => home_url('/vote/')],
    ['label' => 'Boutique', 'url' => home_url('/boutique/')],
  ];

  $features = [
    [
      'icon' => '⌖',
      'title' => 'Contrats dynamiques',
      'text' => 'Des missions générées par les corporations, avec des objectifs et des récompenses évolutives.',
      'tone' => 'red',
    ],
    [
      'icon' => '◈',
      'title' => 'Cybernétique',
      'text' => 'Améliore ton personnage grâce aux implants, drones et technologies avancées.',
      'tone' => 'blue',
    ],
    [
      'icon' => '◎',
      'title' => 'Économie vivante',
      'text' => 'Un marché influencé par les corporations, les joueurs et les événements mondiaux.',
      'tone' => 'red',
    ],
    [
      'icon' => '✥',
      'title' => 'Événements épiques',
      'text' => 'Convois, zones hostiles, laboratoires et opérations communautaires.',
      'tone' => 'blue',
    ],
    [
      'icon' => '◉',
      'title' => 'Communauté active',
      'text' => 'Rejoins une communauté engagée et construis ta place dans la cité.',
      'tone' => 'blue',
    ],
  ];

  $steps = [
    ['number' => '01', 'title' => 'Lance Minecraft', 'text' => 'Version Java 26.2.'],
    ['number' => '02', 'title' => 'Ajoute le serveur', 'text' => $serverIp],
    ['number' => '03', 'title' => 'Rejoins le Discord', 'text' => 'Retrouve les annonces et le support.', 'url' => $discordUrl],
    ['number' => '04', 'title' => 'Crée ta légende', 'text' => 'Accepte ton premier contrat et commence ton ascension.'],
  ];
@endphp

<div class="mk-site" data-mikoshi-home>
  <main>
    <section class="mk-hero">
      <div class="mk-hero__grid" aria-hidden="true"></div>
      <div class="mk-hero__glow mk-hero__glow--red" aria-hidden="true"></div>
      <div class="mk-hero__glow mk-hero__glow--blue" aria-hidden="true"></div>

      <div class="mk-container mk-hero__inner">
        <div class="mk-hero__content">
          <p class="mk-eyebrow"><span></span> Protocole d'accès MIKOSHI</p>
          <h1>MIKOSHI</h1>
          <p class="mk-hero__subtitle">Serveur semi-RP cyberpunk</p>
          <p class="mk-hero__text">
            Plonge dans un monde futuriste dominé par les corporations. Accepte des contrats,
            améliore ton corps avec des implants et construis ta légende.
          </p>

          <div class="mk-hero__actions">
            <a class="mk-button" href="#rejoindre">Rejoindre le serveur <span>→</span></a>
            <a class="mk-button mk-button--secondary" href="#univers">Découvrir</a>
          </div>
        </div>

        <div class="mk-core" aria-label="Emblème MIKOSHI">
          <div class="mk-core__ring mk-core__ring--outer"></div>
          <div class="mk-core__ring mk-core__ring--inner"></div>
          <span class="mk-core__light mk-core__light--top"></span>
          <span class="mk-core__light mk-core__light--right"></span>
          <span class="mk-core__light mk-core__light--bottom"></span>
          <span class="mk-core__light mk-core__light--left"></span>
          <strong>M</strong>
        </div>
      </div>

      <div class="mk-container mk-statusbar">
        <button class="mk-statusbar__item mk-statusbar__copy" type="button" data-copy-ip="{{ $serverIp }}">
          <span class="mk-statusbar__label">Adresse du serveur</span>
          <strong>{{ $serverIp }}</strong>
          <span class="mk-copy-icon" aria-hidden="true">⧉</span>
        </button>
        <div class="mk-statusbar__item">
          <span class="mk-statusbar__label">Joueurs en ligne</span>
          <strong
            class="mk-server-population"
            data-server-population
            data-endpoint="{{ esc_url(
                rest_url('mikoshi/v1/server-status')
            ) }}"
            >
            <span class="mk-online-dot"></span>

            <span data-online-players>—</span>
            /
            <span data-max-players>—</span>
            </strong>
        </div>
        <div class="mk-statusbar__item">
          <span class="mk-statusbar__label">Version</span>
          <strong>{{ $serverVersion }}</strong>
        </div>
        <div class="mk-statusbar__item">
          <span class="mk-statusbar__label">Mode de jeu</span>
          <strong>Semi-RP</strong>
        </div>
        <a class="mk-statusbar__item mk-statusbar__discord" href="{{ $discordUrl }}" target="_blank" rel="noopener">
          <span class="mk-statusbar__label">Discord</span>
          <strong>Rejoins la communauté</strong>
        </a>
      </div>
    </section>

    <section class="mk-section" id="univers">
      <div class="mk-container">
        <div class="mk-section__heading">
          <p class="mk-eyebrow"><span></span> Système principal</p>
          <h2>Pourquoi rejoindre Mikoshi ?</h2>
          <p>Une expérience Survival pensée comme un univers complet, avec une progression lisible et une identité forte.</p>
        </div>

        <div class="mk-features">
          @foreach ($features as $feature)
            <article class="mk-feature mk-feature--{{ $feature['tone'] }}">
              <div class="mk-feature__icon" aria-hidden="true">{{ $feature['icon'] }}</div>
              <h3>{{ $feature['title'] }}</h3>
              <p>{{ $feature['text'] }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="mk-section mk-section--join" id="rejoindre">
      <div class="mk-container">
        <div class="mk-section__heading">
          <p class="mk-eyebrow"><span></span> Connexion au réseau</p>
          <h2>Comment rejoindre ?</h2>
        </div>

        <div class="mk-steps">
          @foreach ($steps as $step)
            <article class="mk-step">
                <span class="mk-step__number">{{ $step['number'] }}</span>

                <div>
                    <h3>
                        @if(!empty($step['url']))
                            <a
                                href="{{ $step['url'] }}"
                                target="_blank"
                                rel="noopener"
                                class="mk-step__link"
                            >
                                {{ $step['title'] }}
                            </a>
                        @else
                            {{ $step['title'] }}
                        @endif
                    </h3>

                    <p>{{ $step['text'] }}</p>
                </div>
            </article>
        @endforeach
        </div>

        <div class="mk-join-panel">
          <div>
            <p class="mk-eyebrow"><span></span> Serveur opérationnel</p>
            <h2>Prêt à entrer dans MIKOSHI ?</h2>
            <p>Copie l'adresse du serveur et lance ta première mission.</p>
          </div>
          <button class="mk-button" type="button" data-copy-ip="{{ $serverIp }}">
            Copier {{ $serverIp }}
          </button>
        </div>
      </div>
    </section>
  </main>

  <footer class="mk-footer">
    <div class="mk-container mk-footer__inner">
      <p>© {{ date('Y') }} MIKOSHI — Tous droits réservés.</p>
      <div>
        @foreach ($navItems as $item)
          <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @endforeach
      </div>
    </div>
  </footer>

  <div class="mk-toast" role="status" aria-live="polite" data-toast></div>
</div>
@endsection
