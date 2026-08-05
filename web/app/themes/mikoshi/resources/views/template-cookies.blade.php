<?php
/*
Template Name: Cookies Mikoshi
*/
?>

@extends('layouts.app')

@section('content')
  @php
    $sections = [
      [
        'id' => 'definition',
        'title' => 'Définition',
        'content' => '
          <p>Un cookie est un petit fichier ou traceur enregistré ou lu sur un appareil lors de la consultation d’un service en ligne.</p>
          <p>Certains cookies sont indispensables au fonctionnement du site. D’autres servent à la mesure d’audience, à la personnalisation ou au chargement de services externes.</p>
        ',
      ],
      [
        'id' => 'necessaires',
        'title' => 'Cookies nécessaires',
        'content' => '
          <p>Ces cookies peuvent être utilisés sans consentement lorsqu’ils sont strictement nécessaires au service demandé, par exemple :</p>
          <ul>
            <li>sécurisation et équilibrage de charge ;</li>
            <li>session WordPress ou WooCommerce ;</li>
            <li>panier et processus de commande ;</li>
            <li>mémorisation du choix de consentement ;</li>
            <li>préférences indispensables à l’affichage demandé.</li>
          </ul>
        ',
      ],
      [
        'id' => 'audience',
        'title' => 'Mesure d’audience',
        'content' => '
          <p>Les traceurs de mesure d’audience sont utilisés uniquement selon leur configuration et le régime applicable. Lorsqu’ils ne remplissent pas les conditions d’exemption, ils ne doivent être déposés qu’après consentement.</p>
          <p><strong>Outil réellement utilisé :</strong> [À COMPLÉTER OU INDIQUER « AUCUN »].</p>
        ',
      ],
      [
        'id' => 'externes',
        'title' => 'Services externes',
        'content' => '
          <p>Des services tiers peuvent déposer leurs propres traceurs lorsque leur contenu est chargé : vidéos, widgets, cartes, réseaux sociaux, paiement ou support.</p>
          <p><strong>Services réellement intégrés :</strong> [À COMPLÉTER]. Les liens simples vers Discord ou d’autres sites ne déposent pas nécessairement un cookie sur playmikoshi.fr tant que le service tiers n’est pas intégré directement à la page.</p>
        ',
      ],
      [
        'id' => 'liste',
        'title' => 'Liste des cookies',
        'content' => '
          <div class="mk-legal-table-wrap">
            <table class="mk-legal-table">
              <thead>
                <tr>
                  <th>Nom</th>
                  <th>Fournisseur</th>
                  <th>Finalité</th>
                  <th>Durée</th>
                  <th>Catégorie</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>mikoshi_cookie_consent</td>
                  <td>MIKOSHI</td>
                  <td>Mémoriser les choix de confidentialité</td>
                  <td>6 mois</td>
                  <td>Nécessaire</td>
                </tr>
                <tr>
                  <td>[À AUDITER]</td>
                  <td>[À COMPLÉTER]</td>
                  <td>[À COMPLÉTER]</td>
                  <td>[À COMPLÉTER]</td>
                  <td>[À COMPLÉTER]</td>
                </tr>
              </tbody>
            </table>
          </div>
          <p>Cette liste doit être issue d’un audit réel du site, de WooCommerce et des extensions activées.</p>
        ',
      ],
      [
        'id' => 'choix',
        'title' => 'Gérer ses choix',
        'content' => '
          <p>Le visiteur peut accepter, refuser ou personnaliser les catégories non nécessaires. Le refus doit être aussi accessible que l’acceptation.</p>
          <p>Les choix peuvent être modifiés à tout moment grâce au lien « Gérer mes cookies » présent dans le pied de page.</p>
          <button type="button" class="mk-legal-cookie-button" data-cookie-settings-open>Ouvrir les préférences</button>
        ',
      ],
      [
        'id' => 'duree',
        'title' => 'Durée du choix',
        'content' => '
          <p>Dans cette implémentation, le choix est conservé pendant six mois. À l’expiration, le bandeau est présenté à nouveau.</p>
        ',
      ],
      [
        'id' => 'navigateurs',
        'title' => 'Paramètres du navigateur',
        'content' => '
          <p>Les navigateurs permettent également de supprimer ou bloquer des cookies. Le blocage de cookies indispensables peut cependant empêcher le fonctionnement du panier, de la connexion ou d’autres fonctionnalités demandées.</p>
        ',
      ],
      [
        'id' => 'contact',
        'title' => 'Contact',
        'content' => '
          <p>Pour toute question concernant les cookies ou les données personnelles : <strong>[EMAIL RGPD À COMPLÉTER]</strong>.</p>
        ',
      ],
    ];
  @endphp

  <x-legal.page
    code="CK"
    eyebrow="COOKIES ET TRACEURS"
    title="Politique de cookies"
    summary="Présentation des traceurs utilisés par le site et des moyens permettant de contrôler leur activation."
    updated="Août 2026 — audit des cookies requis"
    :sections="$sections"
  />
@endsection
