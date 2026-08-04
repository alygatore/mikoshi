@props([
  'title',
  'result',
  'ingredients' => [],
  'description' => null,
])

<article
  class="mk-craft-card"
  data-wiki-search-item
  data-search="{{ strtolower($title . ' ' . $result . ' ' . implode(' ', $ingredients)) }}"
>
  <header>
    <span>RECETTE</span>
    <h3>{{ $title }}</h3>
  </header>

  <div class="mk-craft-card__recipe">
    <div class="mk-craft-grid">
      @for ($slot = 0; $slot < 9; $slot++)
        @php($ingredient = $ingredients[$slot] ?? null)

        <div class="mk-craft-slot {{ $ingredient ? 'has-item' : '' }}">
          @if ($ingredient)
            <span>{{ strtoupper(substr($ingredient, 0, 1)) }}</span>
            <small>{{ $ingredient }}</small>
          @endif
        </div>
      @endfor
    </div>

    <span class="mk-craft-card__arrow">→</span>

    <div class="mk-craft-card__result">
      <span>{{ strtoupper(substr($result, 0, 1)) }}</span>
      <strong>{{ $result }}</strong>
    </div>
  </div>

  @if ($description)
    <p>{{ $description }}</p>
  @endif
</article>
