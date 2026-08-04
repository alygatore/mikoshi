<x-wiki.section-header
  index="10"
  eyebrow="FAQ"
  title="Questions fréquentes"
  description="Les réponses essentielles pour comprendre rapidement les mécaniques de MIKOSHI."
/>

<section class="mk-faq-list">
  @foreach ($wikiFaq ?? [] as $item)
    <article
      class="mk-faq-item"
      data-wiki-search-item
      data-search="{{ strtolower($item['question'] . ' ' . $item['answer']) }}"
    >
      <button type="button" aria-expanded="false" data-faq-toggle>
        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <strong>{{ $item['question'] }}</strong>
        <i></i>
      </button>

      <div data-faq-content hidden>
        <p>{{ $item['answer'] }}</p>
      </div>
    </article>
  @endforeach
</section>
