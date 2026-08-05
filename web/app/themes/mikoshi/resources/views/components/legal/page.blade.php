{{-- resources/views/components/legal/page.blade.php --}}

@props([
  'code',
  'eyebrow',
  'title',
  'summary',
  'updated' => 'À compléter avant publication',
  'sections' => [],
])

<main class="mk-legal-page" data-legal-page>
  <section class="mk-legal-hero">
    <div class="mk-legal-hero__grid" aria-hidden="true"></div>

    <div class="mk-container mk-legal-hero__inner">
      <span class="mk-legal-hero__eyebrow">
        <i></i>
        {{ $eyebrow }}
      </span>

      <div class="mk-legal-hero__title">
        <span>{{ $code }}</span>
        <h1>{{ $title }}</h1>
      </div>

      <p>{{ $summary }}</p>

      <div class="mk-legal-hero__meta">
        <span>DERNIÈRE MISE À JOUR</span>
        <strong>{{ $updated }}</strong>
      </div>
    </div>
  </section>

  <section class="mk-legal-layout">
    <div class="mk-container mk-legal-layout__inner">
      <aside class="mk-legal-nav" aria-label="Sommaire">
        <div class="mk-legal-nav__panel">
          <span>INDEX DOCUMENTAIRE</span>

          <nav>
            @foreach ($sections as $section)
              <a href="#{{ $section['id'] }}" data-legal-link>
                <small>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</small>
                {{ $section['title'] }}
              </a>
            @endforeach
          </nav>

          <button type="button" data-legal-print>
            Imprimer le document
          </button>
        </div>
      </aside>

      <div class="mk-legal-content">
        <div class="mk-legal-warning">
          <span>!</span>

          <p>
            Les champs signalés entre crochets doivent être remplacés par les
            informations juridiques réelles de l’éditeur avant la mise en ligne.
          </p>
        </div>

        @foreach ($sections as $section)
          <article
            class="mk-legal-section"
            id="{{ $section['id'] }}"
            data-legal-section
          >
            <header>
              <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <h2>{{ $section['title'] }}</h2>
            </header>

            <div class="mk-legal-section__body">
              {!! $section['content'] !!}
            </div>
          </article>
        @endforeach

        <div class="mk-legal-end">
          <span>END OF DOCUMENT</span>
          <strong>MIKOSHI NETWORK // LEGAL DATABASE</strong>
        </div>
      </div>
    </div>
  </section>
</main>
