{{-- resources/views/template-boutique.blade.php --}}
{{--
  Template Name: Boutique Mikoshi
--}}

@extends('layouts.app')

@section('content')
  @php
    /*
     * Cette page fonctionne avec WooCommerce si celui-ci est actif.
     * Sinon, elle affiche les produits de démonstration définis ci-dessous.
     */

    $shopCategories = [
      ['slug' => 'all', 'label' => 'Tout'],
      ['slug' => 'grades', 'label' => 'Grades'],
      ['slug' => 'jetons', 'label' => 'Jetons'],
      ['slug' => 'cosmetiques', 'label' => 'Cosmétiques'],
      ['slug' => 'packs', 'label' => 'Packs'],
    ];

    $fallbackProducts = [
      [
        'id' => 1,
        'name' => 'Pack Arrivant',
        'slug' => 'pack-arrivant',
        'category' => 'packs',
        'category_label' => 'Pack',
        'price' => '4,99 €',
        'description' => 'Un pack de départ contenant plusieurs avantages cosmétiques et utilitaires.',
        'badge' => 'POPULAIRE',
        'image' => null,
        'url' => '#',
      ],
      [
        'id' => 2,
        'name' => 'Grade Corpo',
        'slug' => 'grade-corpo',
        'category' => 'grades',
        'category_label' => 'Grade',
        'price' => '19,99 €',
        'description' => 'Débloque le grade Corpo ainsi que ses avantages exclusifs sur le serveur.',
        'badge' => 'GRADE',
        'image' => null,
        'url' => '#',
      ],
      [
        'id' => 3,
        'name' => '500 Jetons Mikoshi',
        'slug' => '500-jetons-mikoshi',
        'category' => 'jetons',
        'category_label' => 'Jetons',
        'price' => '9,99 €',
        'description' => 'Recharge ton compte avec 500 Jetons Mikoshi utilisables en jeu.',
        'badge' => 'MONNAIE',
        'image' => null,
        'url' => '#',
      ],
      [
        'id' => 4,
        'name' => 'Aura Cyber Rouge',
        'slug' => 'aura-cyber-rouge',
        'category' => 'cosmetiques',
        'category_label' => 'Cosmétique',
        'price' => '3,99 €',
        'description' => 'Une aura cybernétique rouge visible autour de ton personnage.',
        'badge' => 'COSMÉTIQUE',
        'image' => null,
        'url' => '#',
      ],
      [
        'id' => 5,
        'name' => 'Aura Cyber Bleue',
        'slug' => 'aura-cyber-bleue',
        'category' => 'cosmetiques',
        'category_label' => 'Cosmétique',
        'price' => '3,99 €',
        'description' => 'Une aura cybernétique bleue pour personnaliser ton identité visuelle.',
        'badge' => 'COSMÉTIQUE',
        'image' => null,
        'url' => '#',
      ],
      [
        'id' => 6,
        'name' => 'Pack Mégacorpo',
        'slug' => 'pack-megacorpo',
        'category' => 'packs',
        'category_label' => 'Pack',
        'price' => '29,99 €',
        'description' => 'Le pack premium regroupant grade, cosmétiques et Jetons Mikoshi.',
        'badge' => 'PREMIUM',
        'image' => null,
        'url' => '#',
      ],
    ];

    $products = [];

    if (class_exists('\WooCommerce') && function_exists('wc_get_products')) {
      $wcProducts = wc_get_products([
        'status' => 'publish',
        'limit' => 12,
        'orderby' => 'menu_order',
        'order' => 'ASC',
      ]);

      foreach ($wcProducts as $product) {
        $terms = get_the_terms($product->get_id(), 'product_cat');
        $firstTerm = is_array($terms) && !empty($terms) ? reset($terms) : null;
        $categorySlug = $firstTerm ? $firstTerm->slug : 'packs';
        $categoryLabel = $firstTerm ? $firstTerm->name : 'Produit';

        $products[] = [
          'id' => $product->get_id(),
          'name' => $product->get_name(),
          'slug' => $product->get_slug(),
          'category' => $categorySlug,
          'category_label' => $categoryLabel,
          'price' => $product->get_price_html(),
          'description' => wp_trim_words(
            wp_strip_all_tags($product->get_short_description() ?: $product->get_description()),
            18
          ),
          'badge' => $product->is_on_sale() ? 'PROMOTION' : strtoupper($categoryLabel),
          'image' => wp_get_attachment_image_url($product->get_image_id(), 'large'),
          'url' => get_permalink($product->get_id()),
        ];
      }
    }

    if (empty($products)) {
      $products = $fallbackProducts;
    }
  @endphp

  <main class="mk-shop-page" data-shop-page>
    <section class="mk-shop-hero">
      <div class="mk-shop-hero__grid" aria-hidden="true"></div>

      <div class="mk-container mk-shop-hero__inner">
        <div class="mk-shop-hero__content">
          <span class="mk-shop-kicker">
            <span></span>
            MIKOSHI MARKET NETWORK
          </span>

          <h1>
            BOUTIQUE
            <span>OFFICIELLE</span>
          </h1>

          <p>
            Soutiens le développement de MIKOSHI et débloque des grades,
            des cosmétiques et des avantages exclusifs.
          </p>

          <div class="mk-shop-hero__actions">
            <a href="#catalogue" class="mk-shop-button mk-shop-button--primary">
              Voir le catalogue
            </a>

            <a href="{{ $discordUrl ?? '#' }}" class="mk-shop-button mk-shop-button--secondary" target="_blank" rel="noopener">
              Besoin d’aide ?
            </a>
          </div>
        </div>

        <aside class="mk-shop-terminal">
          <div class="mk-shop-terminal__header">
            <span>SECURE COMMERCE NODE</span>
            <i></i>
          </div>

          <div class="mk-shop-terminal__body">
            <span class="mk-shop-terminal__status">
              <i></i>
              TRANSACTIONS SÉCURISÉES
            </span>

            <strong>MIKOSHI</strong>
            <small>STORE ACCESS GRANTED</small>

            <ul>
              <li>Paiement sécurisé</li>
              <li>Livraison automatique</li>
              <li>Support Discord</li>
            </ul>
          </div>

          <div class="mk-shop-terminal__footer">
            <span>NODE: STORE-01</span>
            <span>STATUS: ONLINE</span>
          </div>
        </aside>
      </div>
    </section>

    <section class="mk-shop-section" id="catalogue">
      <div class="mk-container">
        <header class="mk-shop-section__header">
          <div>
            <span class="mk-shop-section__index">01</span>
            <h2>CATALOGUE</h2>
          </div>

          <p>
            Tous les achats doivent respecter les conditions de vente
            et le règlement du serveur.
          </p>
        </header>

        <div class="mk-shop-toolbar">
          <div class="mk-shop-filters" role="group" aria-label="Filtrer les produits">
            @foreach ($shopCategories as $category)
              <button
                type="button"
                class="mk-shop-filter {{ $category['slug'] === 'all' ? 'is-active' : '' }}"
                data-shop-filter="{{ $category['slug'] }}"
              >
                {{ $category['label'] }}
              </button>
            @endforeach
          </div>

          <label class="mk-shop-search">
            <span>⌕</span>
            <input
              type="search"
              placeholder="Rechercher un produit..."
              autocomplete="off"
              data-shop-search
            >
          </label>
        </div>

        <div class="mk-shop-grid" data-shop-grid>
          @foreach ($products as $product)
            <article
              class="mk-shop-card"
              data-shop-product
              data-category="{{ $product['category'] }}"
              data-search="{{ strtolower($product['name'] . ' ' . $product['description'] . ' ' . $product['category_label']) }}"
            >
              <div class="mk-shop-card__visual">
                @if (!empty($product['image']))
                  <img
                    src="{{ esc_url($product['image']) }}"
                    alt="{{ esc_attr($product['name']) }}"
                    loading="lazy"
                  >
                @else
                  <div class="mk-shop-card__placeholder" aria-hidden="true">
                    <span>{{ strtoupper(substr($product['name'], 0, 1)) }}</span>
                  </div>
                @endif

                <span class="mk-shop-card__badge">{{ $product['badge'] }}</span>
              </div>

              <div class="mk-shop-card__content">
                <span class="mk-shop-card__category">{{ $product['category_label'] }}</span>

                <h3>{{ $product['name'] }}</h3>
                <p>{{ $product['description'] }}</p>

                <div class="mk-shop-card__footer">
                  <strong>{!! $product['price'] !!}</strong>

                  <a href="{{ $product['url'] }}" class="mk-shop-card__button">
                    Voir le produit
                    <span aria-hidden="true">↗</span>
                  </a>
                </div>
              </div>
            </article>
          @endforeach
        </div>

        <div class="mk-shop-empty" data-shop-empty hidden>
          Aucun produit ne correspond à votre recherche.
        </div>
      </div>
    </section>

    <section class="mk-shop-section mk-shop-section--advantages">
      <div class="mk-container">
        <header class="mk-shop-section__header">
          <div>
            <span class="mk-shop-section__index">02</span>
            <h2>ACHAT SÉCURISÉ</h2>
          </div>

          <p>
            Les avantages achetés sont associés à ton compte Minecraft
            et livrés automatiquement après validation.
          </p>
        </header>

        <div class="mk-shop-benefits">
          <article class="mk-shop-benefit">
            <span>01</span>
            <h3>Livraison automatique</h3>
            <p>Les achats sont attribués directement à ton compte en jeu.</p>
          </article>

          <article class="mk-shop-benefit">
            <span>02</span>
            <h3>Paiement protégé</h3>
            <p>Les transactions passent uniquement par les services officiels.</p>
          </article>

          <article class="mk-shop-benefit">
            <span>03</span>
            <h3>Support disponible</h3>
            <p>Un problème de paiement peut être signalé sur Discord.</p>
          </article>

          <article class="mk-shop-benefit">
            <span>04</span>
            <h3>Serveur durable</h3>
            <p>Les revenus financent l’hébergement et le développement.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="mk-shop-section mk-shop-section--notice">
      <div class="mk-container">
        <div class="mk-shop-notice">
          <span class="mk-shop-notice__icon">!</span>

          <div>
            <strong>Information importante</strong>
            <p>
              Les achats en boutique ne garantissent aucun avantage compétitif
              permanent. MIKOSHI privilégie une progression équilibrée et une
              économie non Pay-to-Win.
            </p>
          </div>
        </div>
      </div>
    </section>

    <div class="mk-shop-toast" role="status" aria-live="polite" data-shop-toast hidden>
      <span data-shop-toast-message></span>
    </div>
  </main>
@endsection
