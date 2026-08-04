@props([
  'command',
  'description',
  'permission' => 'Tous les joueurs',
  'category' => 'Général',
])

<article
  class="mk-command-card"
  data-wiki-search-item
  data-search="{{ strtolower($command . ' ' . $description . ' ' . $permission . ' ' . $category) }}"
>
  <div class="mk-command-card__meta">
    <span>{{ $category }}</span>
    <span>{{ $permission }}</span>
  </div>

  <div class="mk-command-card__code">
    <code data-command-value>{{ $command }}</code>

    <button type="button" data-command-copy>
      Copier
    </button>
  </div>

  <p>{{ $description }}</p>
</article>
