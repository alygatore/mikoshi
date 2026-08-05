<?php
/*
Template Name: CGV Mikoshi
*/
?>

@extends('layouts.app')

@section('content')
  @php
    $sections = [
      [
        'id' => 'vendeur',
        'title' => 'Identité du vendeur',
        'content' => '
          <ul>
            <li><strong>Dénomination ou nom :</strong> [À COMPLÉTER]</li>
            <li><strong>Forme juridique et capital :</strong> [À COMPLÉTER SI SOCIÉTÉ]</li>
            <li><strong>Siège ou adresse professionnelle :</strong> [À COMPLÉTER]</li>
            <li><strong>SIREN / SIRET / RCS / RNE :</strong> [À COMPLÉTER]</li>
            <li><strong>TVA intracommunautaire :</strong> [À COMPLÉTER SI APPLICABLE]</li>
            <li><strong>Email et téléphone :</strong> [À COMPLÉTER]</li>
          </ul>
        ',
      ],
      [
        'id' => 'objet',
        'title' => 'Objet et champ d’application',
        'content' => '
          <p>Les présentes CGV s’appliquent aux achats réalisés dans la boutique officielle MIKOSHI par un consommateur.</p>
          <p>Les produits proposés peuvent inclure des grades, avantages, cosmétiques, monnaies virtuelles ou contenus numériques utilisables uniquement sur les services MIKOSHI.</p>
        ',
      ],
      [
        'id' => 'produits',
        'title' => 'Caractéristiques des produits',
        'content' => '
          <p>Les caractéristiques essentielles, le contenu, les éventuelles conditions d’utilisation et la durée des avantages sont présentés sur chaque fiche produit.</p>
          <p>Les éléments numériques n’accordent aucun droit de propriété sur le serveur, son code ou ses contenus. Ils sont liés aux services MIKOSHI et peuvent nécessiter un compte Minecraft valide.</p>
        ',
      ],
      [
        'id' => 'prix',
        'title' => 'Prix',
        'content' => '
          <p>Les prix sont affichés en euros et toutes taxes comprises lorsqu’elles sont applicables. Le prix applicable est celui affiché au moment de la validation de la commande.</p>
          <p>Les éventuels frais supplémentaires doivent être indiqués avant le paiement. L’éditeur peut modifier les prix pour les commandes futures.</p>
        ',
      ],
      [
        'id' => 'commande',
        'title' => 'Commande',
        'content' => '
          <p>Le client vérifie le contenu de son panier, son identifiant Minecraft, le prix total et accepte les présentes CGV avant de confirmer sa commande.</p>
          <p>Une confirmation est envoyée à l’adresse fournie. L’éditeur peut refuser ou annuler une commande en cas de fraude suspectée, erreur manifeste de prix, incident de paiement ou impossibilité technique.</p>
        ',
      ],
      [
        'id' => 'paiement',
        'title' => 'Paiement',
        'content' => '
          <p>Les moyens de paiement disponibles sont indiqués lors de la commande. Le paiement est traité par [PRESTATAIRE DE PAIEMENT À COMPLÉTER].</p>
          <p>MIKOSHI ne conserve pas les données bancaires complètes lorsque le paiement est directement traité par le prestataire.</p>
        ',
      ],
      [
        'id' => 'livraison',
        'title' => 'Livraison numérique',
        'content' => '
          <p>La livraison est normalement automatique sur le compte Minecraft renseigné par le client après confirmation du paiement.</p>
          <p>Le délai indicatif de livraison est de [À COMPLÉTER]. En cas d’absence de livraison, le client doit contacter le support avec sa référence de commande et sans communiquer ses données bancaires.</p>
        ',
      ],
      [
        'id' => 'retractation',
        'title' => 'Droit de rétractation',
        'content' => '
          <p>Le régime du droit de rétractation dépend de la nature exacte du produit numérique et du moment où son exécution commence.</p>
          <p>Lorsque la fourniture d’un contenu numérique commence immédiatement, la perte éventuelle du droit de rétractation nécessite notamment l’accord préalable exprès du consommateur et sa reconnaissance de cette perte, dans les conditions prévues par la loi.</p>
          <p><strong>À configurer dans le tunnel de commande :</strong> case de consentement spécifique, non précochée, et confirmation conservée avec la commande. Faites valider cette clause par un professionnel avant publication.</p>
        ',
      ],
      [
        'id' => 'garanties',
        'title' => 'Garanties légales',
        'content' => '
          <p>Le consommateur bénéficie des garanties légales applicables aux contenus ou services numériques. Aucune clause des présentes CGV ne limite les droits impératifs accordés par le Code de la consommation.</p>
        ',
      ],
      [
        'id' => 'remboursements',
        'title' => 'Réclamations et remboursements',
        'content' => '
          <p>Toute demande doit être adressée à [EMAIL SUPPORT À COMPLÉTER] avec la référence de commande, le pseudo Minecraft et une description du problème.</p>
          <p>Les remboursements sont examinés selon la loi, la nature du produit, son état d’exécution et les preuves disponibles. Une sanction en jeu ne supprime pas automatiquement les droits légaux du consommateur.</p>
        ',
      ],
      [
        'id' => 'mineurs',
        'title' => 'Clients mineurs',
        'content' => '
          <p>Un client mineur doit obtenir l’autorisation de son représentant légal avant tout achat. Le titulaire du moyen de paiement doit également autoriser son utilisation.</p>
        ',
      ],
      [
        'id' => 'mediation',
        'title' => 'Médiation et litiges',
        'content' => '
          <p>Après une réclamation écrite restée sans solution, le consommateur peut recourir gratuitement au médiateur de la consommation compétent :</p>
          <p><strong>[NOM, ADRESSE ET SITE DU MÉDIATEUR À COMPLÉTER APRÈS ADHÉSION]</strong></p>
          <p>Les présentes CGV sont soumises au droit français, sous réserve des dispositions impératives applicables au consommateur.</p>
        ',
      ],
    ];
  @endphp

  <x-legal.page
    code="CGV"
    eyebrow="CONDITIONS DE VENTE"
    title="Conditions générales de vente"
    summary="Conditions applicables aux achats de contenus et avantages numériques proposés par la boutique MIKOSHI."
    updated="Août 2026 — validation juridique requise"
    :sections="$sections"
  />
@endsection
