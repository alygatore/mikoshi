<x-wiki.section-header
  index="04"
  eyebrow="ÉCONOMIE"
  title="Monnaies et échanges"
  description="L’économie de MIKOSHI distingue la monnaie courante, les monnaies de progression et les ressources technologiques."
/>

<section class="mk-wiki-card-grid">
  @foreach ($wikiCurrencies ?? [] as $currency)
    <article
      class="mk-info-card"
      data-wiki-search-item
      data-search="{{ strtolower($currency['name'] . ' ' . $currency['description'] . ' ' . implode(' ', $currency['sources']) . ' ' . implode(' ', $currency['uses'])) }}"
    >
      <x-wiki.badge :label="$currency['type']" :tone="$loop->even ? 'blue' : 'red'" />
      <h2>{{ $currency['name'] }}</h2>
      <p>{{ $currency['description'] }}</p>

      <div class="mk-economy-columns">
        <div>
          <h3>Obtention</h3>
          <ul>
            @foreach ($currency['sources'] as $source)
              <li>{{ $source }}</li>
            @endforeach
          </ul>
        </div>

        <div>
          <h3>Utilisation</h3>
          <ul>
            @foreach ($currency['uses'] as $use)
              <li>{{ $use }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </article>
  @endforeach
</section>

<section class="mk-wiki-panel">
  <span class="mk-wiki-eyebrow">COMMERCE ENTRE JOUEURS</span>
  <h2>Échanges sécurisés</h2>
  <p>
    Les joueurs peuvent vendre leurs ressources, composants et objets.
    Les arnaques et les échanges contre de l’argent réel en dehors de la boutique officielle sont interdits.
  </p>
</section>
