<footer class="site-footer">
  <div class="container site-footer__grid">
    <div>
      <a class="brand brand--footer" href="{{ home_url('/') }}">
        <span class="brand__mark" aria-hidden="true"><span class="brand__mark-letter">M</span></span>
        <span class="brand__text"><strong>MIKOSHI</strong><small>SURVIVAL CYBERPUNK</small></span>
      </a>
      <p>Serveur Minecraft semi-RP cyberpunk axé sur les contrats, les implants et l'économie communautaire.</p>
    </div>

    <div>
      <h2 class="site-footer__title">Navigation</h2>
      <a href="{{ home_url('/wiki/') }}">Wiki</a>
      <a href="{{ home_url('/reglement/') }}">Règlement</a>
      <a href="{{ home_url('/vote/') }}">Vote</a>
      <a href="{{ home_url('/boutique/') }}">Boutique</a>
    </div>

    <div>
      <h2 class="site-footer__title">Serveur</h2>
      <button class="copy-inline" type="button" data-copy-value="play.mikoshi.fr">play.mikoshi.fr</button>
      <a href="#">Discord</a>
      <span>Java 1.20.6+</span>
    </div>
  </div>

  <div class="container site-footer__bottom">
    <span>© {{ date('Y') }} MIKOSHI</span>
    <span>Univers indépendant non affilié à Mojang ou Microsoft.</span>
  </div>
</footer>
