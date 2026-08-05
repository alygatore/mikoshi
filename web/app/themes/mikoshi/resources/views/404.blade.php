{{-- resources/views/404.blade.php --}}

@extends('layouts.app')

@section('content')
  @php
    $serverIp = $serverIp ?? 'play.mikoshi.fr';
    $discordUrl = $discordUrl ?? '#';

    $quickLinks = [
      ['label' => 'Accueil', 'description' => 'Retourner au terminal principal.', 'url' => home_url('/'), 'index' => '01'],
      ['label' => 'Wiki', 'description' => 'Consulter le guide de l’Agent.', 'url' => home_url('/wiki/'), 'index' => '02'],
      ['label' => 'Règlement', 'description' => 'Lire les protocoles communautaires.', 'url' => home_url('/reglement/'), 'index' => '03'],
      ['label' => 'Vote', 'description' => 'Soutenir le réseau MIKOSHI.', 'url' => home_url('/vote/'), 'index' => '04'],
    ];
  @endphp

  <main class="mk-error-page" data-error-page>
    <div class="mk-error-page__grid" aria-hidden="true"></div>
    <div class="mk-error-page__scanlines" aria-hidden="true"></div>

    <section class="mk-error-terminal">
      <header class="mk-error-terminal__header">
        <div class="mk-error-terminal__brand">
          <span class="mk-error-terminal__brand-mark">M</span>
          <span>
            <strong>MIKOSHI NETWORK</strong>
            <small>ERROR RECOVERY PROTOCOL</small>
          </span>
        </div>

        <div class="mk-error-terminal__status">
          <span></span>
          CONNEXION INTERROMPUE
        </div>
      </header>

      <div class="mk-error-terminal__body">
        <section class="mk-error-hero">
          <div class="mk-error-hero__code" aria-hidden="true">
            <span>4</span><i>0</i><span>4</span>
          </div>

          <div class="mk-error-hero__content">
            <span class="mk-error-eyebrow"><i></i>ROUTE INTROUVABLE</span>
            <h1>PAGE <span>INACCESSIBLE</span></h1>
            <p>Le terminal demandé n’existe pas, a été déplacé ou n’est plus accessible depuis le réseau public MIKOSHI.</p>

            <div class="mk-error-hero__actions">
              <a href="{{ home_url('/') }}" class="mk-error-button mk-error-button--primary">Retour à l’accueil</a>
              <button type="button" class="mk-error-button mk-error-button--secondary" data-error-back>Page précédente</button>
            </div>
          </div>
        </section>

        <section class="mk-error-diagnostic">
          <div class="mk-error-diagnostic__header">
            <span>DIAGNOSTIC SYSTÈME</span>
            <span>CODE: HTTP_404</span>
          </div>
          <div class="mk-error-diagnostic__lines">
            <p><span>[01]</span>Recherche de la ressource demandée<strong class="is-error">ÉCHEC</strong></p>
            <p><span>[02]</span>Vérification du réseau MIKOSHI<strong class="is-valid">EN LIGNE</strong></p>
            <p><span>[03]</span>Initialisation du protocole de récupération<strong class="is-running">EN COURS</strong></p>
          </div>
        </section>

        <section class="mk-error-links">
          <header class="mk-error-section-title">
            <span>01</span>
            <div><small>ROUTES DISPONIBLES</small><h2>REPRENDRE LA NAVIGATION</h2></div>
          </header>

          <div class="mk-error-links__grid">
            @foreach ($quickLinks as $link)
              <a href="{{ $link['url'] }}" class="mk-error-link-card">
                <span>{{ $link['index'] }}</span>
                <div><strong>{{ $link['label'] }}</strong><small>{{ $link['description'] }}</small></div>
                <i aria-hidden="true">↗</i>
              </a>
            @endforeach
          </div>
        </section>

        <section class="mk-error-access">
          <article class="mk-error-access-card mk-error-access-card--server">
            <span class="mk-error-access-card__label">SERVEUR MINECRAFT</span>
            <strong>{{ $serverIp }}</strong>
            <p>Le serveur reste accessible pendant ta navigation sur le site.</p>
            <button type="button" data-copy-server data-server-ip="{{ esc_attr($serverIp) }}">Copier l’adresse</button>
          </article>

          <article class="mk-error-access-card mk-error-access-card--discord">
            <span class="mk-error-access-card__label">SUPPORT COMMUNAUTAIRE</span>
            <strong>DISCORD MIKOSHI</strong>
            <p>Signale une erreur persistante ou demande de l’aide à l’équipe.</p>
            <a href="{{ $discordUrl }}" target="_blank" rel="noopener noreferrer">Rejoindre Discord</a>
          </article>
        </section>
      </div>

      <footer class="mk-error-terminal__footer">
        <span>NODE: WEB-404</span><span>PROTOCOL: RECOVERY</span><span>STATUS: DEGRADED</span>
      </footer>
    </section>

    <div class="mk-error-toast" role="status" aria-live="polite" data-error-toast hidden>
      <span data-error-toast-message></span>
    </div>
  </main>
@endsection
