# Mikoshi — Sage UI

Maquettes converties en templates Blade, JavaScript et CSS compatibles avec un thème WordPress Roots/Bedrock + Sage.

## Structure

- `resources/views/front-page.blade.php`
- `resources/views/template-wiki.blade.php`
- `resources/views/template-reglement.blade.php`
- `resources/views/template-vote.blade.php`
- `resources/views/template-boutique.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/partials/site-header.blade.php`
- `resources/views/partials/site-footer.blade.php`
- `resources/styles/app.css`
- `resources/scripts/app.js`

## Installation

1. Copier le contenu du dossier dans le thème Sage.
2. Vérifier que les points d’entrée de Bud chargent :
   - `resources/styles/app.css`
   - `resources/scripts/app.js`
3. Lancer :

```bash
npm install
npm run dev
```

Pour la production :

```bash
npm run build
```

4. Dans WordPress, créer les pages avec les slugs :
   - `wiki`
   - `reglement`
   - `vote`
   - `boutique`
   - `comment-rejoindre`
5. Assigner aux pages les modèles correspondants depuis l’éditeur WordPress.
6. Définir une page statique comme page d’accueil afin que `front-page.blade.php` soit utilisé.

## Personnalisation

Les couleurs principales sont définies dans `:root` dans `resources/styles/app.css` :

- rouge : `--red`
- bleu : `--blue`
- cyan : `--cyan`
- fond : `--bg`

Les liens de vote et Discord sont actuellement des `#` à remplacer par les URL définitives.
Les statistiques du serveur sont statiques dans cette version et peuvent ensuite être connectées à une API Minecraft.
