<x-wiki.section-header
  index="09"
  eyebrow="COMMANDES"
  title="Commandes joueurs"
  description="Cette liste regroupe les commandes connues destinées aux joueurs non opérateurs."
/>

@php
  $commandGroups = collect($wikiCommands ?? [])->groupBy('category');
@endphp

@foreach ($commandGroups as $category => $commands)
  <section class="mk-wiki-panel">
    <span class="mk-wiki-eyebrow">{{ strtoupper($category) }}</span>

    <div class="mk-command-grid">
      @foreach ($commands as $command)
        <x-wiki.command
          :command="$command['command']"
          :description="$command['description']"
          :permission="$command['permission']"
          :category="$command['category']"
        />
      @endforeach
    </div>
  </section>
@endforeach

<section class="mk-wiki-notice">
  <strong>Important</strong>
  <p>
    Certaines commandes dépendent de la configuration finale des plugins et de LuckPerms.
    Les commandes marquées « à confirmer » doivent être vérifiées dans les fichiers plugin.yml.
  </p>
</section>
