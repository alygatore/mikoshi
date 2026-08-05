{{-- resources/views/components/legal/cookie-panel.blade.php --}}

<div
  class="mk-cookie-banner"
  role="dialog"
  aria-modal="true"
  aria-labelledby="mk-cookie-title"
  data-cookie-banner
  hidden
>
  <div class="mk-cookie-banner__header">
    <span>MIKOSHI PRIVACY PROTOCOL</span>
    <i></i>
  </div>

  <div class="mk-cookie-banner__content">
    <span class="mk-cookie-banner__index">C-01</span>

    <div>
      <h2 id="mk-cookie-title">Gestion des cookies</h2>

      <p>
        Le site utilise des cookies indispensables à son fonctionnement.
        Les cookies de mesure d’audience ou de services externes ne sont activés
        qu’après ton accord lorsqu’un consentement est requis.
      </p>

      <a href="{{ home_url('/cookies/') }}">Consulter la politique de cookies</a>
    </div>
  </div>

  <div class="mk-cookie-banner__actions">
    <button type="button" data-cookie-reject>Tout refuser</button>
    <button type="button" data-cookie-customize>Personnaliser</button>
    <button type="button" class="is-primary" data-cookie-accept>Tout accepter</button>
  </div>
</div>

<div
  class="mk-cookie-settings"
  role="dialog"
  aria-modal="true"
  aria-labelledby="mk-cookie-settings-title"
  data-cookie-settings
  hidden
>
  <button
    type="button"
    class="mk-cookie-settings__overlay"
    aria-label="Fermer"
    data-cookie-settings-close
  ></button>

  <section class="mk-cookie-settings__panel">
    <header>
      <div>
        <span>PRIVACY CONTROL CENTER</span>
        <h2 id="mk-cookie-settings-title">Préférences de confidentialité</h2>
      </div>

      <button type="button" aria-label="Fermer" data-cookie-settings-close>×</button>
    </header>

    <div class="mk-cookie-settings__body">
      <article>
        <div>
          <strong>Cookies nécessaires</strong>
          <p>
            Requis pour la sécurité, le panier, la session et les préférences
            indispensables du site.
          </p>
        </div>

        <span class="mk-cookie-required">TOUJOURS ACTIFS</span>
      </article>

      <article>
        <div>
          <strong>Mesure d’audience</strong>
          <p>
            Permet de comprendre l’utilisation du site et d’améliorer ses pages.
          </p>
        </div>

        <label class="mk-cookie-switch">
          <input type="checkbox" data-cookie-category="analytics">
          <span></span>
          <small>Autoriser</small>
        </label>
      </article>

      <article>
        <div>
          <strong>Services externes</strong>
          <p>
            Concerne les contenus intégrés ou services tiers, par exemple
            certaines vidéos, cartes ou outils communautaires.
          </p>
        </div>

        <label class="mk-cookie-switch">
          <input type="checkbox" data-cookie-category="external">
          <span></span>
          <small>Autoriser</small>
        </label>
      </article>
    </div>

    <footer>
      <button type="button" data-cookie-reject>Tout refuser</button>
      <button type="button" class="is-primary" data-cookie-save>
        Enregistrer mes choix
      </button>
    </footer>
  </section>
</div>
