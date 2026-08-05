<?php
/*
Template Name: Confidentialité Mikoshi
*/
?>

@extends('layouts.app')

@section('content')
  @php
    $sections = [
      [
        'id' => 'responsable',
        'title' => 'Responsable du traitement',
        'content' => '
          <p>Le responsable du traitement est :</p>
          <ul>
            <li><strong>Nom ou dénomination :</strong> [À COMPLÉTER]</li>
            <li><strong>Adresse :</strong> [À COMPLÉTER]</li>
            <li><strong>Email de contact RGPD :</strong> [À COMPLÉTER]</li>
          </ul>
        ',
      ],
      [
        'id' => 'donnees',
        'title' => 'Données collectées',
        'content' => '
          <p>Selon les services utilisés, MIKOSHI peut traiter :</p>
          <ul>
            <li>identifiants de compte, pseudo Minecraft, UUID et informations de profil ;</li>
            <li>adresse email et informations de support ;</li>
            <li>données de commande, facturation et historique d’achat ;</li>
            <li>votes, rang, progression, sanctions et activité sur le serveur ;</li>
            <li>adresse IP, journaux techniques, appareil, navigateur et sécurité ;</li>
            <li>préférences relatives aux cookies.</li>
          </ul>
          <p>Les données bancaires complètes sont normalement traitées par le prestataire de paiement et non conservées par MIKOSHI.</p>
        ',
      ],
      [
        'id' => 'finalites',
        'title' => 'Finalités et bases légales',
        'content' => '
          <ul>
            <li><strong>Exécution du contrat :</strong> gestion du compte, commandes, livraison numérique et support associé.</li>
            <li><strong>Intérêt légitime :</strong> sécurité, prévention de la fraude, modération, amélioration du service et défense des droits.</li>
            <li><strong>Obligation légale :</strong> facturation, comptabilité et réponse aux autorités habilitées.</li>
            <li><strong>Consentement :</strong> cookies non nécessaires, communication facultative ou services tiers lorsqu’il est requis.</li>
          </ul>
        ',
      ],
      [
        'id' => 'destinataires',
        'title' => 'Destinataires et sous-traitants',
        'content' => '
          <p>Les données sont accessibles aux personnes habilitées de MIKOSHI et, lorsque cela est nécessaire, à ses prestataires : hébergeur, paiement, messagerie, support, sécurité, mesure d’audience et services communautaires.</p>
          <p>Liste à personnaliser : Hostinger, [PRESTATAIRE DE PAIEMENT], [OUTIL EMAIL], [OUTIL ANALYTICS], Discord lorsque l’utilisateur accède à ses services.</p>
        ',
      ],
      [
        'id' => 'transferts',
        'title' => 'Transferts hors Union européenne',
        'content' => '
          <p>Certains prestataires peuvent traiter des données en dehors de l’Espace économique européen. Dans ce cas, le responsable vérifie l’existence d’un mécanisme juridique approprié, tel qu’une décision d’adéquation ou des clauses contractuelles types.</p>
        ',
      ],
      [
        'id' => 'durees',
        'title' => 'Durées de conservation',
        'content' => '
          <ul>
            <li><strong>Compte et progression :</strong> pendant l’activité du compte puis [DURÉE À DÉFINIR].</li>
            <li><strong>Commandes et factures :</strong> durée imposée par les obligations comptables et fiscales.</li>
            <li><strong>Support :</strong> [DURÉE À DÉFINIR] après clôture de la demande.</li>
            <li><strong>Journaux de sécurité :</strong> [DURÉE À DÉFINIR SELON LE BESOIN].</li>
            <li><strong>Choix cookies :</strong> durée indiquée dans la politique de cookies.</li>
          </ul>
          <p>Les durées doivent être finalisées selon les outils réellement utilisés et la politique interne.</p>
        ',
      ],
      [
        'id' => 'droits',
        'title' => 'Droits des personnes',
        'content' => '
          <p>Selon les conditions prévues par le RGPD, tu peux demander l’accès, la rectification, l’effacement, la limitation, l’opposition ou la portabilité de tes données, et retirer ton consentement à tout moment lorsqu’il constitue la base du traitement.</p>
          <p>La demande peut être envoyée à [EMAIL RGPD À COMPLÉTER]. Une preuve d’identité peut être demandée uniquement lorsqu’elle est nécessaire pour vérifier l’identité du demandeur.</p>
          <p>Tu peux également déposer une réclamation auprès de la CNIL.</p>
        ',
      ],
      [
        'id' => 'mineurs',
        'title' => 'Protection des mineurs',
        'content' => '
          <p>MIKOSHI peut être utilisé par des mineurs. Les traitements, achats et mécanismes de consentement doivent donc être configurés avec une information claire et des mesures adaptées à leur âge.</p>
        ',
      ],
      [
        'id' => 'securite',
        'title' => 'Sécurité',
        'content' => '
          <p>Des mesures techniques et organisationnelles sont mises en œuvre pour réduire les risques d’accès non autorisé, de perte ou d’altération : contrôle des accès, mises à jour, sauvegardes, chiffrement des communications et journalisation de sécurité.</p>
        ',
      ],
      [
        'id' => 'modifications',
        'title' => 'Mise à jour de la politique',
        'content' => '
          <p>Cette politique peut évoluer en fonction des services, prestataires ou obligations applicables. La date de mise à jour figure en tête du document.</p>
        ',
      ],
    ];
  @endphp

  <x-legal.page
    code="RGPD"
    eyebrow="PROTECTION DES DONNÉES"
    title="Politique de confidentialité"
    summary="Informations relatives à la collecte, l’utilisation et la protection des données personnelles."
    updated="Août 2026 — informations à compléter"
    :sections="$sections"
  />
@endsection
