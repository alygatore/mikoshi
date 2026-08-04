@extends('layouts.app')

@section('content')
  <main class="mk-wiki" data-wiki>
    <button
      class="mk-wiki-mobile-toggle"
      type="button"
      aria-expanded="false"
      aria-controls="mk-wiki-sidebar"
      data-wiki-sidebar-toggle
    >
      <span></span>
      <span></span>
      <span></span>
      <strong>Navigation</strong>
    </button>

    <div class="mk-wiki-shell">
      <aside class="mk-wiki-sidebar" id="mk-wiki-sidebar" data-wiki-sidebar>
        @include('components.wiki.sidebar')
      </aside>

      <section class="mk-wiki-main">
        @include('components.wiki.search')

        <div class="mk-wiki-content" data-wiki-content>
          @yield('wiki-content')
        </div>
      </section>
    </div>

    <div class="mk-wiki-overlay" data-wiki-overlay hidden></div>

    <div class="mk-wiki-toast" role="status" aria-live="polite" data-wiki-toast hidden>
      <span data-wiki-toast-message></span>
    </div>
  </main>
@endsection
