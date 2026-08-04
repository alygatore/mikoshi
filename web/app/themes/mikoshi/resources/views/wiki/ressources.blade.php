<x-wiki.section-header
  index="05"
  eyebrow="RESSOURCES"
  title="Minerais personnalisés"
  description="Les minerais ajoutés par MIKOSHI servent à fabriquer des puces, des composants et des objets technologiques."
/>

<section class="mk-resource-grid">
  @foreach ($wikiResources ?? [] as $resource)
    <x-wiki.resource-card
      :name="$resource['name']"
      :rarity="$resource['rarity']"
      :description="$resource['description']"
      :uses="$resource['uses']"
      :level="$resource['level']"
      :tone="$loop->even ? 'blue' : 'red'"
    />
  @endforeach
</section>

<section class="mk-wiki-notice">
  <strong>Valeurs à confirmer</strong>
  <p>
    Les couches d’apparition, taux de drop et outils requis doivent être ajustés selon
    la configuration finale du plugin de blocs personnalisés.
  </p>
</section>
