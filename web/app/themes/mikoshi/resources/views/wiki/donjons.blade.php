<x-wiki.section-header
  index="08"
  eyebrow="DONJONS"
  title="Instances et vagues"
  description="Les donjons proposent des vagues de monstres, un classement et des récompenses pour les meilleurs participants."
/>

<section class="mk-wiki-panel">
  <div class="mk-dungeon-flow">
    @foreach ([
      ['01', 'Entrée', 'Rejoins l’instance depuis le menu ou le point d’accès.'],
      ['02', 'Vagues', 'Le nombre et la composition des vagues peuvent varier.'],
      ['03', 'Combat', 'Élimine les monstres et protège ton équipe.'],
      ['04', 'Classement', 'Le podium est calculé selon les règles du donjon.'],
      ['05', 'Récompenses', 'Les meilleurs participants reçoivent du butin.'],
    ] as [$number, $title, $text])
      <article data-wiki-search-item data-search="{{ strtolower($title . ' ' . $text) }}">
        <span>{{ $number }}</span>
        <h3>{{ $title }}</h3>
        <p>{{ $text }}</p>
      </article>
    @endforeach
  </div>
</section>

<section class="mk-wiki-notice">
  <strong>Commandes à vérifier</strong>
  <p>
    Les commandes exactes du plugin de donjon doivent être renseignées dans
    la section Commandes une fois le fichier plugin.yml finalisé.
  </p>
</section>
