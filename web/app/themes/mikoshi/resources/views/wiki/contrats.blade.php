<x-wiki.section-header
  index="02"
  eyebrow="CONTRATS"
  title="Missions corporatives"
  description="Les corporations publient des opérations adaptées à leur activité et au niveau de progression des joueurs."
/>

<section class="mk-wiki-card-grid">
  @foreach ($wikiContracts ?? [] as $contract)
    <article
      class="mk-info-card"
      data-wiki-search-item
      data-search="{{ strtolower($contract['tier'] . ' ' . $contract['title'] . ' ' . $contract['description'] . ' ' . implode(' ', $contract['examples'])) }}"
    >
      <x-wiki.badge :label="$contract['tier']" :tone="$loop->even ? 'blue' : 'red'" />
      <h2>{{ $contract['title'] }}</h2>
      <p>{{ $contract['description'] }}</p>

      <h3>Exemples</h3>
      <ul>
        @foreach ($contract['examples'] as $example)
          <li>{{ $example }}</li>
        @endforeach
      </ul>

      <footer>
        <span>Récompense</span>
        <strong>{{ $contract['reward'] }}</strong>
      </footer>
    </article>
  @endforeach
</section>

<section class="mk-wiki-panel">
  <span class="mk-wiki-eyebrow">BOUCLE DE JEU</span>
  <div class="mk-flow-line">
    @foreach (['Choisir une corporation', 'Accepter un contrat', 'Remplir les objectifs', 'Recevoir les récompenses', 'Débloquer un rang'] as $step)
      <span>{{ $step }}</span>
    @endforeach
  </div>
</section>
