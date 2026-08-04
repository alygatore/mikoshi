{{-- resources/views/template-reglement.blade.php --}}
{{--
  Template Name: Règlement Mikoshi
--}}

@extends('layouts.app')

@section('content')
  @php
    $rules = [
      [
        'id' => 'respect',
        'number' => '01',
        'title' => 'Respect et comportement',
        'icon' => 'shield',
        'summary' => 'Respect mutuel, langage correct et comportement responsable.',
        'items' => [
          'Tout comportement insultant, discriminatoire, haineux, menaçant ou provocateur est interdit.',
          'Le harcèlement, l’acharnement et la divulgation d’informations personnelles sont strictement interdits.',
          'Les conflits doivent être réglés calmement. En cas de désaccord, contactez un membre du staff.',
          'Les pseudos, skins, constructions et messages doivent rester appropriés.',
        ],
      ],
      [
        'id' => 'chat',
        'number' => '02',
        'title' => 'Chat et communication',
        'icon' => 'message',
        'summary' => 'Conservez un chat lisible, utile et accessible à tous.',
        'items' => [
          'Le spam, le flood, les majuscules excessives et les messages répétés sont interdits.',
          'La publicité pour d’autres serveurs, communautés ou services est interdite sans autorisation.',
          'Les liens malveillants, trompeurs ou inappropriés entraînent une sanction immédiate.',
          'Les discussions sensibles doivent rester modérées et ne pas perturber l’expérience des autres joueurs.',
        ],
      ],
      [
        'id' => 'gameplay',
        'number' => '03',
        'title' => 'Gameplay et triche',
        'icon' => 'crosshair',
        'summary' => 'Jouez équitablement et n’utilisez aucun avantage non autorisé.',
        'items' => [
          'Les logiciels de triche, macros abusives, autoclickers, x-ray et clients modifiés interdits sont prohibés.',
          'L’exploitation volontaire d’un bug, d’une duplication ou d’une faille doit être signalée au staff.',
          'Les mods purement visuels ou d’accessibilité sont tolérés s’ils ne donnent aucun avantage injuste.',
          'Le contournement d’une sanction ou d’une restriction est interdit.',
        ],
      ],
      [
        'id' => 'build',
        'number' => '04',
        'title' => 'Constructions et territoire',
        'icon' => 'cube',
        'summary' => 'Protégez les créations et préservez la qualité visuelle du serveur.',
        'items' => [
          'Le grief, le vol et la destruction volontaire des constructions d’un autre joueur sont interdits.',
          'Les constructions offensantes, obscènes ou volontairement nuisibles à l’environnement sont interdites.',
          'Les fermes provoquant des ralentissements importants peuvent être limitées ou supprimées.',
          'Respectez les limites de territoire, les zones protégées et les décisions du staff concernant l’urbanisme.',
        ],
      ],
      [
        'id' => 'economy',
        'number' => '05',
        'title' => 'Économie et échanges',
        'icon' => 'credits',
        'summary' => 'Les échanges doivent être transparents, volontaires et réalisés de bonne foi.',
        'items' => [
          'Les arnaques, manipulations de prix et abus de confiance sont interdits.',
          'Les échanges contre de l’argent réel sont interdits en dehors des services officiels de MIKOSHI.',
          'Toute exploitation de l’économie ou création artificielle de monnaie doit être signalée.',
          'Le staff n’intervient pas dans un échange équilibré et accepté volontairement par les deux parties.',
        ],
      ],
      [
        'id' => 'sanctions',
        'number' => '06',
        'title' => 'Sanctions et modération',
        'icon' => 'warning',
        'summary' => 'Les sanctions dépendent de la gravité, du contexte et des antécédents.',
        'items' => [
          'Les sanctions peuvent inclure un avertissement, un mute, une exclusion temporaire ou un bannissement définitif.',
          'Le staff peut supprimer tout contenu, objet ou avantage obtenu de manière illégitime.',
          'Toute contestation doit être faite calmement via le support Discord, avec les preuves disponibles.',
          'La mauvaise foi, les faux témoignages ou les tentatives de pression peuvent aggraver la sanction.',
        ],
      ],
    ];

    $lastUpdate = 'Août 2026';
  @endphp

  <main class="mk-rules" data-rules-page>
    <section class="mk-rules-hero">
      <div class="mk-rules-hero__grid" aria-hidden="true"></div>

      <div class="mk-container mk-rules-hero__inner">
        <div class="mk-rules-hero__eyebrow">
          <span class="mk-rules-hero__dot"></span>
          PROTOCOLE COMMUNAUTAIRE
        </div>

        <h1>
          RÈGLEMENT
          <span>MIKOSHI</span>
        </h1>

        <p>
          Ces règles garantissent une expérience équitable, immersive et agréable
          pour l’ensemble de la communauté.
        </p>

        <div class="mk-rules-hero__actions">
          <a href="#reglement" class="mk-button mk-button--primary">
            Consulter le règlement
          </a>

          <a href="{{ $discordUrl ?? '#' }}" class="mk-button mk-button--secondary" target="_blank" rel="noopener">
            Contacter le support
          </a>
        </div>
      </div>
    </section>

    <section class="mk-rules-layout" id="reglement">
      <div class="mk-container mk-rules-layout__inner">
        <aside class="mk-rules-nav" aria-label="Navigation du règlement">
          <div class="mk-rules-nav__panel">
            <span class="mk-rules-nav__label">INDEX SYSTÈME</span>

            <nav>
              @foreach ($rules as $rule)
                <a href="#{{ $rule['id'] }}" data-rule-link>
                  <span>{{ $rule['number'] }}</span>
                  {{ $rule['title'] }}
                </a>
              @endforeach
            </nav>

            <div class="mk-rules-nav__meta">
              <span>Dernière mise à jour</span>
              <strong>{{ $lastUpdate }}</strong>
            </div>
          </div>
        </aside>

        <div class="mk-rules-content">
          <div class="mk-rules-notice">
            <div class="mk-rules-notice__icon">!</div>

            <div>
              <strong>Information importante</strong>
              <p>
                En rejoignant MIKOSHI, chaque joueur accepte automatiquement ce règlement.
                L’ignorance des règles ne peut pas justifier une infraction.
              </p>
            </div>
          </div>

          <div class="mk-rules-search">
            <label for="mk-rules-search">Rechercher dans le règlement</label>

            <div class="mk-rules-search__field">
              <span aria-hidden="true">⌕</span>
              <input
                id="mk-rules-search"
                type="search"
                placeholder="Exemple : grief, triche, publicité..."
                autocomplete="off"
                data-rules-search
              >
            </div>
          </div>

          <div class="mk-rules-list" data-rules-list>
            @foreach ($rules as $rule)
              <article
                class="mk-rule-card"
                id="{{ $rule['id'] }}"
                data-rule-card
                data-search="{{ strtolower($rule['title'] . ' ' . $rule['summary'] . ' ' . implode(' ', $rule['items'])) }}"
              >
                <button
                  class="mk-rule-card__header"
                  type="button"
                  aria-expanded="true"
                  aria-controls="{{ $rule['id'] }}-content"
                  data-rule-toggle
                >
                  <span class="mk-rule-card__number">{{ $rule['number'] }}</span>

                  <span class="mk-rule-card__title">
                    <span class="mk-rule-card__tag">DIRECTIVE</span>
                    <strong>{{ $rule['title'] }}</strong>
                    <small>{{ $rule['summary'] }}</small>
                  </span>

                  <span class="mk-rule-card__toggle" aria-hidden="true"></span>
                </button>

                <div class="mk-rule-card__content" id="{{ $rule['id'] }}-content" data-rule-content>
                  <ol>
                    @foreach ($rule['items'] as $item)
                      <li>
                        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <p>{{ $item }}</p>
                      </li>
                    @endforeach
                  </ol>
                </div>
              </article>
            @endforeach
          </div>

          <div class="mk-rules-empty" data-rules-empty hidden>
            Aucun article ne correspond à votre recherche.
          </div>

          <div class="mk-rules-footer-note">
            <span>MIKOSHI SECURITY PROTOCOL</span>
            <p>
              Le règlement peut évoluer afin de protéger la communauté et l’équilibre du serveur.
            </p>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
