<?php
/*
Template Name: Attente lancement Mikoshi
*/
?>

@extends('layouts.app')

@section('content')
  @php
    $launchDate = $launchDate ?? null;
    $serverIp = $serverIp ?? 'playmikoshi.fr';
    $discordUrl = $discordUrl ?? '#';
  @endphp

  <main
    class="mk-launch"
    data-launch-page
    @if ($launchDate)
      data-launch-date="{{ esc_attr($launchDate) }}"
    @endif
  >
    <div class="mk-launch__grid" aria-hidden="true"></div>
    <div class="mk-launch__scanlines" aria-hidden="true"></div>

    <section class="mk-launch__shell">
      <header class="mk-launch__header">
        <a href="{{ home_url('/') }}" class="mk-launch__brand" aria-label="Accueil Mikoshi">
          <span class="mk-launch__brand-mark">M</span>

          <span>
            <strong>MIKOSHI</strong>
            <small>SURVIVAL <em>CYBERPUNK</em></small>
          </span>
        </a>

        <div class="mk-launch__status">
          <span class="mk-launch__status-dot"></span>
          SITE EN PRÉPARATION
        </div>
      </header>

      <div class="mk-launch__content">
        <div class="mk-launch__intro">
          <span class="mk-launch__eyebrow">
            <i></i>
            MIKOSHI NETWORK // PRE-LAUNCH
          </span>

          <h1>
            CONNEXION
            <span>IMMINENTE</span>
          </h1>

          <p>
            Le site officiel de MIKOSHI est actuellement en cours de déploiement.
            Le serveur et la communauté Discord restent accessibles pendant cette phase.
          </p>
        </div>

        <div class="mk-launch__access-grid">
          <article class="mk-launch-card mk-launch-card--server">
            <span class="mk-launch-card__index">01</span>

            <div class="mk-launch-card__icon" aria-hidden="true">IP</div>

            <div class="mk-launch-card__body">
              <span class="mk-launch-card__label">ADRESSE DU SERVEUR</span>
              <strong data-server-ip>{{ $serverIp }}</strong>
              <p>Ajoute cette adresse dans Minecraft Java pour rejoindre MIKOSHI.</p>
            </div>

            <button
              type="button"
              class="mk-launch-card__button"
              data-copy-server
              data-server-ip-value="{{ esc_attr($serverIp) }}"
            >
              Copier l’adresse
            </button>
          </article>

          <article class="mk-launch-card mk-launch-card--discord">
            <span class="mk-launch-card__index">02</span>

            <div class="mk-launch-card__icon" aria-hidden="true">D</div>

            <div class="mk-launch-card__body">
              <span class="mk-launch-card__label">COMMUNAUTÉ DISCORD</span>
              <strong>MIKOSHI NETWORK</strong>
              <p>Retrouve les annonces, le support et les informations de lancement.</p>
            </div>

            <a
              href="{{ $discordUrl }}"
              class="mk-launch-card__button"
              target="_blank"
              rel="noopener noreferrer"
            >
              Rejoindre Discord
            </a>
          </article>
        </div>

        <section class="mk-launch-testers" aria-labelledby="mk-launch-testers-title">
          <div class="mk-launch-testers__signal" aria-hidden="true">
            <span>03</span>
            <i></i>
          </div>

          <div class="mk-launch-testers__content">
            <span class="mk-launch-testers__label">APPEL À CANDIDATURES // PHASE DE TEST</span>

            <h2 id="mk-launch-testers-title">
              Recherche de testeurs
              <span>pour le serveur</span>
            </h2>

            <p>
              MIKOSHI entre dans sa phase de test. Nous recherchons des joueurs motivés
              pour explorer le serveur en avant-première et nous aider à affiner l’expérience.
            </p>

            <ul class="mk-launch-testers__missions" aria-label="Missions des testeurs">
              <li>Tester le gameplay</li>
              <li>Signaler les bugs</li>
              <li>Partager ses retours</li>
            </ul>
          </div>

          <a
            href="{{ $discordUrl }}"
            class="mk-launch-testers__button"
            target="_blank"
            rel="noopener noreferrer"
          >
            Devenir testeur
            <span aria-hidden="true">→</span>
          </a>
        </section>

        @if ($launchDate)
          <section class="mk-launch-countdown" aria-label="Compte à rebours avant le lancement">
            <div>
              <span data-countdown-days>00</span>
              <small>JOURS</small>
            </div>

            <i>:</i>

            <div>
              <span data-countdown-hours>00</span>
              <small>HEURES</small>
            </div>

            <i>:</i>

            <div>
              <span data-countdown-minutes>00</span>
              <small>MINUTES</small>
            </div>

            <i>:</i>

            <div>
              <span data-countdown-seconds>00</span>
              <small>SECONDES</small>
            </div>
          </section>
        @endif
      </div>

      <footer class="mk-launch__footer">
        <span>NODE: MIKOSHI-WEB-01</span>
        <span>PROTOCOL: SECURE</span>
        <span>STATUS: DEPLOYMENT</span>
      </footer>
    </section>

    <div class="mk-launch-toast" role="status" aria-live="polite" data-launch-toast hidden>
      <span data-launch-toast-message></span>
    </div>
  </main>
@endsection
