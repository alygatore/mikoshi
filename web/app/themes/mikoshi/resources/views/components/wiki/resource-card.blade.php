@props([
  'name',
  'rarity',
  'description',
  'uses' => [],
  'tone' => 'red',
  'level' => null,
])

<article
  class="mk-resource-card mk-resource-card--{{ $tone }}"
  data-wiki-search-item
  data-search="{{ strtolower($name . ' ' . $rarity . ' ' . $description . ' ' . implode(' ', $uses)) }}"
>
  <div class="mk-resource-card__visual">
    <span>{{ strtoupper(substr($name, 0, 1)) }}</span>
  </div>

  <div class="mk-resource-card__body">
    <div class="mk-resource-card__badges">
      <x-wiki.badge :label="$rarity" :tone="$tone" />

      @if ($level)
        <x-wiki.badge :label="'Rang ' . $level" tone="blue" />
      @endif
    </div>

    <h3>{{ $name }}</h3>
    <p>{{ $description }}</p>

    @if (!empty($uses))
      <ul>
        @foreach ($uses as $use)
          <li>{{ $use }}</li>
        @endforeach
      </ul>
    @endif
  </div>
</article>
