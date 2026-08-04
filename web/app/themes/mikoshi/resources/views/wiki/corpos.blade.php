<x-wiki.section-header
  index="03"
  eyebrow="CORPORATIONS"
  title="Corpos spécialisées"
  description="Les corporations structurent les activités du serveur et proposent des contrats liés à leur spécialité."
/>

<section class="mk-wiki-card-grid">
  @foreach ($wikiCorporations ?? [] as $corpo)
    <article
      class="mk-info-card"
      data-wiki-search-item
      data-search="{{ strtolower($corpo['name'] . ' ' . $corpo['speciality'] . ' ' . $corpo['description'] . ' ' . implode(' ', $corpo['activities'])) }}"
    >
      <x-wiki.badge :label="$corpo['speciality']" :tone="$loop->even ? 'blue' : 'red'" />
      <h2>{{ $corpo['name'] }}</h2>
      <p>{{ $corpo['description'] }}</p>

      <h3>Activités</h3>
      <ul>
        @foreach ($corpo['activities'] as $activity)
          <li>{{ $activity }}</li>
        @endforeach
      </ul>
    </article>
  @endforeach
</section>

<section class="mk-wiki-notice">
  <strong>Version initiale</strong>
  <p>
    Le lancement peut être limité à trois spécialisations principales :
    mineur, pêcheur et fermier. Les autres corporations pourront être ajoutées ensuite.
  </p>
</section>
