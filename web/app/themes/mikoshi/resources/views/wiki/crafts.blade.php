<x-wiki.section-header
  index="06"
  eyebrow="CRAFTS"
  title="Recettes technologiques"
  description="Les puces sont fabriquées à partir des minerais personnalisés et de composants Minecraft classiques."
/>

<section class="mk-craft-list">
  @foreach ($wikiCrafts ?? [] as $craft)
    <x-wiki.craft-grid
      :title="$craft['title']"
      :result="$craft['result']"
      :ingredients="$craft['ingredients']"
      :description="$craft['description']"
    />
  @endforeach
</section>

<section class="mk-wiki-notice">
  <strong>Recettes configurables</strong>
  <p>
    Les recettes présentes ici sont une base de documentation.
    Elles doivent correspondre exactement aux recettes enregistrées dans tes plugins Java.
  </p>
</section>
