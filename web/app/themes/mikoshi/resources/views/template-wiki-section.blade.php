{{--
  Template Name: Section Wiki Mikoshi
--}}

@extends('layouts.wiki')

@section('wiki-content')
  @php
    $slug = get_post_field('post_name', get_the_ID());

    $allowedSections = [
      'progression',
      'contrats',
      'corpos',
      'economie',
      'ressources',
      'crafts',
      'puces',
      'donjons',
      'commandes',
      'faq',
    ];
  @endphp

  @if (in_array($slug, $allowedSections, true))
    @include("wiki.{$slug}")
  @else
    <section class="mk-wiki-panel">
      <span class="mk-wiki-eyebrow">ERREUR DE ROUTAGE</span>
      <h1>Section introuvable</h1>
      <p>La section demandée n’existe pas dans la base de données MIKOSHI.</p>
    </section>
  @endif
@endsection
