<x-wiki.section-header
  index="01"
  eyebrow="PROGRESSION"
  title="Rangs et rankup"
  description="Chaque promotion valide plusieurs objectifs afin de faire découvrir progressivement les systèmes du serveur."
/>

<section class="mk-wiki-panel">
  <span class="mk-wiki-eyebrow">ARBRE DE PROGRESSION</span>

  <div class="mk-rank-tree">
    @foreach ($wikiRanks ?? [] as $rank)
      <article
        class="mk-rank-node"
        data-wiki-search-item
        data-search="{{ strtolower($rank['name'] . ' ' . implode(' ', $rank['requirements']) . ' ' . implode(' ', $rank['unlocks'])) }}"
      >
        <span class="mk-rank-node__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <div>
          <x-wiki.badge :label="$rank['type']" :tone="$loop->even ? 'blue' : 'red'" />
          <h3>{{ $rank['name'] }}</h3>

          <strong>Conditions</strong>
          <ul>
            @foreach ($rank['requirements'] as $requirement)
              <li>{{ $requirement }}</li>
            @endforeach
          </ul>

          <strong>Déblocages</strong>
          <ul>
            @foreach ($rank['unlocks'] as $unlock)
              <li>{{ $unlock }}</li>
            @endforeach
          </ul>
        </div>
      </article>
    @endforeach
  </div>
</section>

<section class="mk-wiki-notice">
  <strong>Principe du rankup</strong>
  <p>
    Chaque rang demande un objectif économique, un objectif de gameplay,
    un objectif technologique et une validation finale auprès du système de certification.
  </p>
</section>
