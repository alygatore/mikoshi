<x-wiki.section-header
  index="07"
  eyebrow="PUCES"
  title="Puces de décryptage"
  description="Les puces donnent accès aux coffres et aux récompenses spéciales du serveur."
/>

<section class="mk-wiki-card-grid">
  @foreach ($wikiChips ?? [] as $chip)
    <article
      class="mk-info-card"
      data-wiki-search-item
      data-search="{{ strtolower($chip['name'] . ' ' . $chip['rarity'] . ' ' . $chip['description'] . ' ' . implode(' ', $chip['access'])) }}"
    >
      <x-wiki.badge :label="$chip['rarity']" :tone="$loop->even ? 'blue' : 'red'" />
      <h2>{{ $chip['name'] }}</h2>
      <p>{{ $chip['description'] }}</p>

      <h3>Permet d’ouvrir</h3>
      <ul>
        @foreach ($chip['access'] as $access)
          <li>{{ $access }}</li>
        @endforeach
      </ul>

      <footer>
        <span>Obtention</span>
        <strong>{{ $chip['source'] }}</strong>
      </footer>
    </article>
  @endforeach
</section>
