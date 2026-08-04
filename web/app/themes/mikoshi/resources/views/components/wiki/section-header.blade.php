@props([
  'index',
  'eyebrow',
  'title',
  'description',
])

<header class="mk-wiki-page-header">
  <div>
    <span class="mk-wiki-page-header__index">{{ $index }}</span>

    <div>
      <span class="mk-wiki-eyebrow">{{ $eyebrow }}</span>
      <h1>{{ $title }}</h1>
    </div>
  </div>

  <p>{{ $description }}</p>
</header>
