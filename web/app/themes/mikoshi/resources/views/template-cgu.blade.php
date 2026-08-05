<?php
/*
Template Name: CGU Mikoshi
*/
?>

@extends('layouts.app')

@section('content')
  @php
    $sections = [
      [
        'id' => 'objet',
        'title' => 'Objet',
        'content' => '
          <p>Les présentes Conditions générales d’utilisation encadrent l’accès et l’utilisation du site <strong>playmikoshi.fr</strong>, de ses contenus et de ses services publics.</p>
          <p>L’utilisation du serveur Minecraft, du Discord et de la boutique peut également être soumise à des règlements ou conditions spécifiques.</p>
        ',
      ],
      [
        'id' => 'editeur',
        'title' => 'Éditeur du site',
        'content' => '
          <p>Le site est édité par :</p>
          <ul>
            <li><strong>Nom ou dénomination :</strong> [À COMPLÉTER]</li>
            <li><strong>Forme juridique :</strong> [À COMPLÉTER]</li>
            <li><strong>Adresse :</strong> [À COMPLÉTER]</li>
            <li><strong>Email :</strong> [À COMPLÉTER]</li>
            <li><strong>Téléphone :</strong> [À COMPLÉTER]</li>
            <li><strong>SIREN / SIRET / RCS :</strong> [À COMPLÉTER SI APPLICABLE]</li>
            <li><strong>Directeur de la publication :</strong> [À COMPLÉTER]</li>
          </ul>
          <p><strong>Hébergeur :</strong> Hostinger International Ltd., [coordonnées contractuelles exactes à reporter depuis votre espace Hostinger].</p>
        ',
      ],
      [
        'id' => 'acces',
        'title' => 'Accès au site',
        'content' => '
          <p>Le site est normalement accessible à tout moment. Une interruption peut toutefois intervenir pour maintenance, mise à jour, incident technique ou cas de force majeure.</p>
          <p>L’éditeur ne garantit pas une disponibilité permanente et peut modifier, suspendre ou supprimer tout ou partie du site lorsque cela est nécessaire.</p>
        ',
      ],
      [
        'id' => 'comportement',
        'title' => 'Comportement des utilisateurs',
        'content' => '
          <p>L’utilisateur s’engage à utiliser le site de manière licite et à ne pas :</p>
          <ul>
            <li>porter atteinte au fonctionnement ou à la sécurité du site ;</li>
            <li>tenter d’accéder sans autorisation à un compte, une base de données ou un espace protégé ;</li>
            <li>diffuser un contenu illégal, frauduleux, haineux, menaçant ou portant atteinte aux droits d’un tiers ;</li>
            <li>utiliser le site pour promouvoir un service concurrent sans autorisation ;</li>
            <li>extraire massivement les contenus ou données du site par un procédé automatisé non autorisé.</li>
          </ul>
        ',
      ],
      [
        'id' => 'comptes',
        'title' => 'Comptes et identité',
        'content' => '
          <p>Lorsque des fonctionnalités de compte sont proposées, l’utilisateur doit fournir des informations exactes et préserver la confidentialité de ses identifiants.</p>
          <p>Il demeure responsable des actions réalisées depuis son compte, sauf utilisation frauduleuse signalée rapidement au support.</p>
        ',
      ],
      [
        'id' => 'propriete',
        'title' => 'Propriété intellectuelle',
        'content' => '
          <p>Les textes, interfaces, logos, créations graphiques, éléments de lore, bases de données et développements propres à MIKOSHI sont protégés et ne peuvent pas être reproduits ou exploités sans autorisation.</p>
          <p>Minecraft, Mojang et Microsoft sont des marques appartenant à leurs titulaires respectifs. MIKOSHI est un projet indépendant et n’est ni approuvé ni affilié à Mojang ou Microsoft.</p>
        ',
      ],
      [
        'id' => 'responsabilite',
        'title' => 'Responsabilité',
        'content' => '
          <p>L’éditeur s’efforce de fournir des informations exactes mais ne garantit pas l’absence totale d’erreurs, d’omissions ou d’interruptions.</p>
          <p>L’utilisateur doit prendre les précautions nécessaires pour protéger son matériel, ses données et ses accès. Les limitations prévues dans cette section ne s’appliquent pas lorsqu’elles sont interdites par la loi.</p>
        ',
      ],
      [
        'id' => 'liens',
        'title' => 'Liens et services tiers',
        'content' => '
          <p>Le site peut rediriger vers Discord, des plateformes de vote, un prestataire de paiement ou d’autres services tiers. Ces services appliquent leurs propres conditions et politiques de confidentialité.</p>
        ',
      ],
      [
        'id' => 'sanctions',
        'title' => 'Suspension et sanctions',
        'content' => '
          <p>En cas de fraude, atteinte à la sécurité, violation des présentes conditions ou du règlement communautaire, l’accès à certaines fonctionnalités peut être limité ou suspendu, dans le respect des règles applicables.</p>
        ',
      ],
      [
        'id' => 'droit',
        'title' => 'Droit applicable',
        'content' => '
          <p>Les présentes CGU sont soumises au droit français. En cas de différend, les parties rechercheront d’abord une solution amiable avant toute procédure, sans priver le consommateur des règles impératives qui le protègent.</p>
        ',
      ],
    ];
  @endphp

  <x-legal.page
    code="CGU"
    eyebrow="CONDITIONS D’UTILISATION"
    title="Conditions générales d’utilisation"
    summary="Règles encadrant l’accès au site et l’utilisation des services publics de MIKOSHI."
    updated="Août 2026 — version à personnaliser"
    :sections="$sections"
  />
@endsection
