{{-- resources/views/template-vote.blade.php --}}
{{--
  Template Name: Vote Mikoshi
--}}

@extends('layouts.app')

@section('content')
  @php
    /*
     * Tu peux déplacer ces liens dans ton SiteComposer.
     * Si $voteLinks existe déjà, le tableau ci-dessous ne sera pas utilisé.
     */
    $voteSites = $voteLinks ?? [
      [
        'id' => 'serveur-minecraft',
        'name' => 'Serveur-Minecraft.com',
        'url' => 'https://serveur-minecraft.com/5853',
        'description' => 'Vote pour MIKOSHI et améliore sa visibilité auprès de nouveaux joueurs.',
        'reward' => '1 Puce de vote',
        'cooldown' => 'Toutes les 3 heures',
        'status' => 'Disponible',
        'accent' => 'red',
      ],
      [
        'id' => 'serveur-prive',
        'name' => 'Serveur-Privé.net',
        'url' => '#',
        'description' => 'Soutiens le serveur sur l’un des principaux classements francophones.',
        'reward' => '1 Puce de vote',
        'cooldown' => 'Selon le site',
        'status' => 'Bientôt disponible',
        'accent' => 'blue',
      ],
      [
        'id' => 'serveurs-minecraft',
        'name' => 'ServeursMinecraft.org',
        'url' => '#',
        'description' => 'Fais progresser MIKOSHI dans le classement et débloque une récompense en jeu.',
        'reward' => '1 Puce de vote',
        'cooldown' => 'Selon le site',
        'status' => 'Bientôt disponible',
        'accent' => 'red',
      ],
    ];

    $voteSteps = [
      [
        'number' => '01',
        'title' => 'Choisis une plateforme',
        'text' => 'Sélectionne l’un des sites de vote disponibles ci-dessous.',
      ],
      [
        'number' => '02',
        'title' => 'Entre ton pseudo',
        'text' => 'Utilise exactement le même pseudo que sur le serveur Minecraft.',
      ],
      [
        'number' => '03',
        'title' => 'Valide ton vote',
        'text' => 'Effectue la vérification demandée par la plateforme.',
      ],
      [
        'number' => '04',
        'title' => 'Récupère ta récompense',
        'text' => 'Connecte-toi à MIKOSHI pour recevoir automatiquement ta Puce de vote.',
      ],
    ];
  @endphp

  <main class="mk-vote-page" data-vote-page>
    <section class="mk-vote-hero">
      <div class="mk-vote-hero__grid" aria-hidden="true"></div>

      <div class="mk-container mk-vote-hero__inner">
        <div class="mk-vote-hero__content">
          <span class="mk-vote-kicker">
            <span></span>
            PROTOCOLE DE SOUTIEN
          </span>

          <h1>
            VOTE POUR
            <span>MIKOSHI</span>
          </h1>

          <p>
            Chaque vote améliore la visibilité du serveur et te permet
            d’obtenir des récompenses exclusives directement en jeu.
          </p>

          <div class="mk-vote-hero__actions">
            <a href="#plateformes" class="mk-vote-button mk-vote-button--primary">
              Accéder aux votes
            </a>

            <button
              type="button"
              class="mk-vote-button mk-vote-button--secondary"
              data-copy-server
              data-server-ip="{{ $serverIp ?? 'play.mikoshi.fr' }}"
            >
              Copier l’IP du serveur
            </button>
          </div>
        </div>

        <aside class="mk-vote-terminal" aria-label="État des récompenses">
          <div class="mk-vote-terminal__header">
            <span>MIKOSHI REWARD NETWORK</span>
            <i></i>
          </div>

          <div class="mk-vote-terminal__body">
            <div class="mk-vote-terminal__status">
              <span class="mk-vote-terminal__pulse"></span>
              SYSTÈME OPÉRATIONNEL
            </div>

            <strong>1 VOTE</strong>
            <span class="mk-vote-terminal__separator"></span>
            <strong>1 PUCE</strong>

            <p>
              Les Puces de vote permettent de récupérer des récompenses
              spéciales sur le serveur.
            </p>
          </div>

          <div class="mk-vote-terminal__footer">
            <span>NODE: VOTE-01</span>
            <span>STATUS: ONLINE</span>
          </div>
        </aside>
      </div>
    </section>

    <section class="mk-vote-section" id="plateformes">
      <div class="mk-container">
        <header class="mk-vote-section__header">
          <div>
            <span class="mk-vote-section__index">01</span>
            <h2>PLATEFORMES DE VOTE</h2>
          </div>

          <p>
            Utilise ton pseudo Minecraft exact afin que la récompense
            puisse être attribuée automatiquement.
          </p>
        </header>

        <div class="mk-vote-grid">
          @foreach ($voteSites as $site)
            @php
              $isAvailable = !empty($site['url']) && $site['url'] !== '#';
              $accent = $site['accent'] ?? ($loop->even ? 'blue' : 'red');
            @endphp

            <article
              class="mk-vote-card mk-vote-card--{{ $accent }} {{ $isAvailable ? 'is-available' : 'is-disabled' }}"
              data-vote-card
            >
              <div class="mk-vote-card__topline">
                <span>PLATEFORME {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="mk-vote-card__status">
                  <i></i>
                  {{ $site['status'] ?? ($isAvailable ? 'Disponible' : 'Indisponible') }}
                </span>
              </div>

              <div class="mk-vote-card__icon" aria-hidden="true">
                {{ strtoupper(substr($site['name'], 0, 1)) }}
              </div>

              <h3>{{ $site['name'] }}</h3>
              <p>{{ $site['description'] }}</p>

              <dl class="mk-vote-card__details">
                <div>
                  <dt>Récompense</dt>
                  <dd>{{ $site['reward'] ?? '1 Puce de vote' }}</dd>
                </div>

                <div>
                  <dt>Disponibilité</dt>
                  <dd>{{ $site['cooldown'] ?? 'Selon la plateforme' }}</dd>
                </div>
              </dl>

              @if ($isAvailable)
                <a
                  href="{{ $site['url'] }}"
                  class="mk-vote-card__button"
                  target="_blank"
                  rel="noopener noreferrer"
                  data-vote-link
                  data-vote-site="{{ $site['name'] }}"
                >
                  Voter maintenant
                  <span aria-hidden="true">↗</span>
                </a>
              @else
                <span class="mk-vote-card__button" aria-disabled="true">
                  Prochainement
                </span>
              @endif
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="mk-vote-section mk-vote-section--steps">
      <div class="mk-container">
        <header class="mk-vote-section__header">
          <div>
            <span class="mk-vote-section__index">02</span>
            <h2>COMMENT VOTER</h2>
          </div>

          <p>
            La procédure prend moins d’une minute et peut être répétée
            dès que le délai de la plateforme est écoulé.
          </p>
        </header>

        <div class="mk-vote-steps">
          @foreach ($voteSteps as $step)
            <article class="mk-vote-step">
              <span class="mk-vote-step__number">{{ $step['number'] }}</span>

              <div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['text'] }}</p>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="mk-vote-section mk-vote-section--reward">
      <div class="mk-container">
        <div class="mk-vote-reward">
          <div class="mk-vote-reward__visual" aria-hidden="true">
            <span class="mk-vote-reward__chip">
              <i></i>
              V
            </span>
          </div>

          <div class="mk-vote-reward__content">
            <span class="mk-vote-reward__eyebrow">RÉCOMPENSE SPÉCIALE</span>
            <h2>PUCE DE VOTE</h2>

            <p>
              Chaque vote validé permet d’obtenir une Puce de vote.
              Cette monnaie spéciale pourra être échangée contre des
              objets, des clés, des cosmétiques ou des avantages temporaires.
            </p>

            <ul>
              <li>Récompense attribuée automatiquement</li>
              <li>Compatible avec les différents sites partenaires</li>
              <li>Historique des votes conservé par le serveur</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <div class="mk-vote-toast" role="status" aria-live="polite" data-vote-toast hidden>
      <span data-vote-toast-message></span>
    </div>
  </main>
@endsection
