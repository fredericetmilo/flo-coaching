# Coach Flo — Prototype visuel V0.2

Deux sections uniquement : **header + hero**, puis **section éditoriale d’accompagnement**. Base autonome, indépendante de WordPress/Divi. Aucun changement du site en production. Aucune publication réalisée.

## Ouvrir le prototype

1. Extraire entièrement le ZIP.
2. Ouvrir le dossier `Coach_Flo_Prototype_Visuel_V0.2`.
3. Double-cliquer sur `index.html` : photos, styles, navigation et boîte de démonstration utilisent des fichiers locaux. Aucune installation nécessaire.

Une connexion Internet n’est pas nécessaire. Ne pas ouvrir le HTML directement depuis l’archive : extraire le dossier avant de le consulter. Un navigateur récent est recommandé.

Si un serveur local est préféré, lancer depuis le dossier :

```bash
python3 preview-server.py
```

Puis ouvrir `http://localhost:4173/`. Sous Windows, `py preview-server.py` convient si Python est installé. Variante : `python -m http.server 8000`, puis `http://localhost:8000/`. Le serveur est facultatif. Arrêt par `Ctrl+C`.

## Technologie et structure

HTML sémantique, CSS natif et JavaScript classique. **Aucun framework, paquet installé, CDN, police distante, bibliothèque d’animation, cookie ou suivi d’audience.** `package.json` fournit uniquement une commande facultative de prévisualisation ; `npm install` n’est pas nécessaire.

```text
index.html
assets/
  styles.css
  main.js
  images/
  fonts/
captures/
README.md
COMPTE_RENDU.md
VERIFICATIONS.md
preview-server.py
package.json
```

## Choix graphiques

Le visage de Florence porte le premier écran. Le texte reste sur une surface claire, séparé de la photographie. La section suivante utilise une scène d’accompagnement à gauche et un propos structuré à droite. Trois lignes éditoriales organisent l’information ; elles ne sont ni des offres ni les cinq piliers de Florence.

Le marine `#17324D` structure les titres, la navigation et les boutons. Le vert d’eau `#A8D5C8` est un accent discret, le très clair `#EAF5F1` une surface de section. Blanc cassé `#FAFBFA`, texte `#1D292D`, secondaire `#5D676B`. Aucun changement important de la palette du brief.

Typographie finale : **Lato**, une seule famille, fichiers Regular 400 et Bold 700 fournis localement. Les titres restent en Regular ; les textes et contrôles utilisent la même famille. Aucun appel vers Google Fonts au chargement et aucune connexion nécessaire. Source officielle : [Lato sur Google Fonts](https://fonts.google.com/specimen/Lato), fichiers issus de `fonts.gstatic.com`, licence SIL Open Font License incluse dans `assets/fonts/Lato-OFL.txt`. Dépendance : fichiers de police locaux ; si leur chargement échoue, repli sans serif du navigateur. Les graisses intermédiaires CSS utilisent la graisse disponible la plus proche.

## Évolutions V0.2

- **Typographie :** Georgia remplacée par Lato, sans serif aux formes ouvertes et humaines, en graisse 400 pour les grands titres. Approche plus contemporaine et directe, sans lourdeur ni codes fitness. L’interlettrage des H1/H2 passe de −0,045 em à −0,035 em. Tailles et breakpoints de V0.1 conservés.
- **Choix final :** deux variantes comparées réellement dans le Hero et « Un accompagnement qui s’adapte à vous. », avec les mêmes compositions et photos. Lato est retenue pour renforcer la lisibilité et la relation individuelle. Une famille suffit pour l’ensemble du prototype.
- **Header :** hauteur minimale desktop 100 → 84 px ; largeur intermédiaire 86 → 80 px ; mobile 78 → 72 px. Padding vertical du header repliable 16 → 12 px. Logo provisoire et navigation restent confortables.
- **CTA du header :** fond transparent, texte marine et une seule bordure fine vert d’eau grisé. Hauteur minimale 47 → 44 px, padding allégé, aucun effet de double contour permanent. Le focus clavier visible reste conservé. Le CTA plein marine du Hero garde la priorité.
- **Responsive :** aucun changement de grille, de breakpoints, d’ordre texte/photo ou de cadrage. Les ajustements portent uniquement sur les proportions du header et l’interlettrage ; aucun correctif structurel nécessaire après les contrôles.
- Palette, photographies et fichiers optimisés, contenus principaux et JavaScript de démonstration conservés. Aucun nouveau logo ni nouvelle section.

### Comparaison typographique

| Direction testée | Avantages | Limites | Décision |
| --- | --- | --- | --- |
| A — Lato Regular, titres et textes | Formes ouvertes, lecture fluide, présence humaine et contemporaine ; cohérence avec le marine et les photographies ; une famille | Moins de singularité éditoriale qu’une serif ; attention à conserver une graisse légère pour les grands titres | Retenue |
| B — Lora Regular pour les titres + Lato pour les textes | Serif contemporaine plus douce que Georgia, chaleur et élégance ; bon accord avec la palette | Conserve un caractère littéraire / magazine, plus marqué dans le Hero ; moins immédiate pour la direction Sport-Santé | Non retenue |

La piste B utilise [Lora sur Google Fonts](https://fonts.google.com/specimen/Lora), téléchargée depuis `fonts.gstatic.com` pour l’essai. Ses captures sont conservées ; sa police n’est pas chargée ni incluse dans le prototype final. Les captures finales desktop constituent la référence A.

### Captures fournies

Dans `captures/` :

- `desktop-hero.jpg` — Hero et header, mise en page à 1440 px.
- `desktop-section.jpg` — deuxième section, mise en page à 1440 px.
- `mobile-390-hero.jpg` — header et Hero complet, mise en page à 390 px.
- `mobile-390-menu.jpg` — menu ouvert et Hero, mise en page à 390 px.
- `mobile-390-section.jpg` — deuxième section complète, mise en page à 390 px.
- `comparaison-B-Lora-hero.jpg` et `comparaison-B-Lora-section.jpg` — piste serif testée.

Captures Chromium : les compositions sont réduites uniformément pour tenir entièrement dans un canevas de 1363 × 936 px. Les marges vert grisé autour du mobile appartiennent au canevas de capture, pas au prototype. Le rendu est calculé à la largeur indiquée avant réduction ; il ne s’agit pas d’une émulation matérielle de téléphone.

## Photographies

Source : photothèque professionnelle transmise, shooting Jérémie Morel.

| Emplacement | Fichier original | Raison |
| --- | --- | --- |
| Hero | `2026-09-16 - kit media flo coaching.jpg` — sans numéro | Sourire, visage identifiable, chaleur et présence ; aucune scène d’effort intense |
| Accompagnement | `2026-09-16 - kit media flo coaching-12.jpg` | Geste pédagogique, observation et relation entre Florence et une personne accompagnée |

Les photos ont été redimensionnées et encodées en WebP, avec `srcset` et `sizes`. Les versions JPEG de secours sont incluses. Pas d’images stock, pas de retouche du visage, pas d’image générée. Le hero est prioritaire ; l’autre image est chargée de manière différée. Dimensions et proportions sont réservées pour stabiliser l’affichage.

Le cadrage du portrait préserve le visage. La scène d’accompagnement est plus verticale en desktop/tablette, puis retrouve un paysage complet sur mobile. Le participant était déjà partiellement hors champ sur l’original. Les droits de diffusion web, l’accord des personnes représentées et les crédits doivent être confirmés avant publication.

## Responsive et accessibilité

Desktop : navigation visible et composition en deux colonnes. À partir de 899 px et en dessous : menu repliable avec vrai bouton, libellé et `aria-expanded`. Sur mobile inférieur à 700 px : texte puis portrait, CTA pleine largeur ; section éditoriale en une colonne, texte puis photographie. Florence reste visible dans le hero.

Menu : ouverture au clavier et à la souris, fermeture avec Échap, fermeture après choix d’une ancre, focus transféré à la section choisie. Navigation disponible sans JavaScript : les liens restent visibles.

Un lien d’évitement, les titres hiérarchisés, des textes alternatifs, des focus visibles et le zoom navigateur sont prévus. `prefers-reduced-motion` retire le défilement animé et les transitions. La boîte de réservation utilise l’élément natif `dialog`, avec titre, description, bouton de retour et retour du focus au déclencheur.

## Réservation de démonstration

Le bouton **« Réserver mon bilan offert »** ouvre uniquement une boîte expliquant qu’aucun rendez-vous n’est pris. Il n’envoie aucune information, ne crée aucune réservation et ne renvoie vers aucun faux calendrier.

Dans `assets/main.js`, remplacer `bookingUrl: null` par le véritable lien HTTPS après validation. Vérifier ensuite toutes les occurrences du CTA. Actualiser ou retirer la note de prototype avant une publication réelle. Sans JavaScript, le bouton n’ouvre pas la boîte et une note explique le caractère démonstratif.

## Contenus provisoires et éléments à remplacer

- Tous les textes sont proposés pour la démonstration et restent à valider avec Florence ; notamment le positionnement du hero.
- `coach flo` est un repère typographique provisoire, pas un nouveau logo officiel. Le fichier jaune n’a pas été recoloré. Obtenir une version officielle adaptée ou un fichier source avant finalisation.
- Aucun badge, label ou logo By Coréo n’a été inventé : ils sont absents faute de fichiers et de statut documentés.
- Aucun lien KDK/Christophe, aucune nouvelle offre, aucun prix, aucune promesse médicale et aucun pilier définitif n’ont été ajoutés.
- Le calendrier officiel, les informations de bilan, les droits photo, l’identité et les contenus métier restent à confirmer.
- Le document est marqué `noindex, nofollow` car il s’agit d’un prototype, pas d’un site destiné au référencement.

## Étendre cette base

Ajouter les futures sections dans `main`, avec un identifiant unique et un titre explicite. Compléter ensuite la navigation uniquement pour les sections réellement disponibles. Réutiliser les variables CSS et les composants de bouton/lien avant d’introduire de nouveaux styles.

Les deux sections peuvent servir de référence pour Divi ou devenir le début d’un site autonome. Le choix de plateforme reste distinct de cette démonstration. Une évolution vers un outil de build ne serait utile que si les besoins le justifient.

L’intégration d’un vrai calendrier, d’un contact, des mentions légales et de la confidentialité nécessite un travail dédié avant publication. Ces éléments ne font pas partie des deux sections demandées.

## Vérifications et limites

Voir `VERIFICATIONS.md` pour les contrôles réalisés. Les cinq largeurs demandées ont été contrôlées dans Chromium, au moyen d’un document de test à largeur fixe. Ce contrôle n’est pas un essai sur téléphone physique ni une validation multi-navigateurs. Le dispositif de test et les fichiers temporaires sont exclus du ZIP.
