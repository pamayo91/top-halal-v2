# Changelog

## 2026-12-11

- Added the experimental, CLI-only `editorial:watch` POC: a provider-neutral OpenAI Responses/web-search adapter, versioned research prompt/source families, structured private JSON/Markdown reports, citation-only source acceptance, independent-source blocking, usage-based cost estimates and no business-data persistence. It is deployed and regression-validated in preproduction; the live experiment remains blocked only by the absent server-side OpenAI key.

## 2026-12-07

- Corrected structural SEO canonicalisation for explicit `/index.php` requests through Apache `THE_REQUEST` rules and a Laravel defense in depth; unsafe prefixed requests now stop at 404 without payload replay.
- Canonicalized the production `www` alias and added the deployed HTTP structural SEO gate, Feature coverage and desktop/mobile Playwright regression scenario.
- Made the public structural HTTP gate mandatory before every production promotion and immediately after each production deployment; documented the deferred P1/P2 URL variants separately.

## 2026-11-30

- Declared only the stable 512px PNG as the public tab icon for preproduction testing.
- Replaced the multi-file favicon back-office workflow with one validated 512px site-icon source and atomic derived public variants.
- Simplified Filament favicon management to one compact, multi-file import flow and initialized active files in persistent storage.
- Restored the supplied official six-file favicon pack byte-for-byte as the default and active preproduction configuration.
- Added the official six-file Top Halal favicon pack, shared public-head declarations and a minimal versioned web manifest.
- Added persistent, validated per-icon favicon management under Filament settings, including official-pack restoration and cache-safe active delivery.

## 2026-11-26

- Added idempotent public restaurant-submission tokens and a Filament fallback label for anonymous depositors.

## 2026-11-02

- Contributions : protection anti-spam commune des vérifications anonymes (avis, commentaires, signalements) avec délai signé, honeypot, limites HMAC IP/e-mail et déduplication atomique pending ; un rejet ne crée ni vérification, contribution, Delivery Log, job ni e-mail, tandis que le renvoi de lien expiré reste opérationnel.

## 2026-10-29

- Contact : défense serveur multicouche ajoutée avant toute création métier : honeypot conservé, jeton de délai chiffré, limites IP/e-mail à clés HMAC, déduplication de contenu atomique sur une heure et télémétrie privée sans contenu ni e-mail. Les refus anti-spam ne créent ni message, ni Email Delivery Log, ni job SMTP.

## 2026-10-18

- Analytics : la révision GA4 validée a été promue et activée en production via les réglages existants, sans identifiant dans Git ni ajout d’événement métier. Les contrôles réseau confirment le chargement après consentement et le retrait réversible.

## 2026-10-17

- Analytics : après désactivation manuelle des Mesures améliorées dans la propriété, validation réseau sans événement automatique ni query string ; les cookies GA4 demandent désormais explicitement `SameSite=Lax;Secure`, tout en restant limités à 183 jours et `/`.

## 2026-10-17

- Analytics : correction du protocole de file gtag (`arguments` natif), permettant au loader direct de transmettre réellement le `page_view` autorisé. La validation préproduction a aussi identifié une collecte automatique `view_search_results` d’Enhanced Measurement à décider avant toute activation production.

## 2026-10-17

- Analytics : ajout du loader GA4 direct en Basic Consent Mode, différé après opt-in. Il limite les cookies à 183 jours, n’envoie qu’un `page_view` sans query string, nettoie après retrait du consentement et ne couvre aucun événement métier, GTM, Ads ou CMP.

## 2026-10-17

- Frontend : ajout du consentement Analytics first-party versionné, rendu seulement lorsque la configuration GA4 est complète. Le bandeau fixe et la gestion réversible au footer restent SSR/minimal JS, sans layout shift ; aucun chargement, appel, cookie ou global Google n’est ajouté.

## 2026-10-16

- Back-office : ajout de la configuration GA4 non secrète dans « Réglages ». Elle est désactivée par défaut, exige un ID `G-…` valide lorsqu’elle est activée et utilise le cache/invalidation du système `settings`. Aucun tracking, script ou requête Google, cookie Analytics, changement CSP ou rendu public n’est introduit ; le consentement et l’intégration frontend restent séparés.

## 2026-10-15

- Données Quick : les 9 derniers `city_code` ont été complétés après validation
  humaine du fichier de revue, portant le traitement à 63/63 fiches initialement
  non résolues (54 déterministes, 9 manuelles). Seule la colonne
  `restaurants.city_code` a changé ; aucune adresse, ville textuelle, code
  postal, coordonnée, slug ou URL n'a été modifié. L'audit géographique, les
  tests ciblés et la gate COMPLETE préproduction sont passés.

## 2026-10-14

- Données Quick : 54 codes INSEE complétés de façon déterministe depuis le
  référentiel V2 local ; 9 fiches restent sans code par exclusion manuelle ou
  absence de correspondance certaine. Seul `restaurants.city_code` a changé.

- Front : le bloc SSR « Villes aux alentours » des pages ville est désormais
  contenu dans le shell public, avec les mêmes gouttières responsive que le
  listing, sans changement de maillage géographique.

- Développement / validation : formalisation des niveaux MICRO, FAST et COMPLET afin d’adapter les tests au risque réel. Les micro-corrections n’entraînent plus automatiquement snapshot et gate complète ; les changements sensibles conservent la validation intégrale.

## 2026-10-13

- Données/géographie : audit V2 en lecture seule des 63 fiches sans ville
  résolue, avec CSV et rapport détaillé versionnés. Les 59 codes INSEE absents
  et 4 libellés non municipaux sont seulement recommandés pour revue manuelle ;
  aucune donnée, redirection ou règle de breadcrumb n’a été modifiée.

- SEO/géographie : les fil d’Ariane des fiches et pages géographiques sont
  désormais résolus depuis les identifiants administratifs, partagés à
  l’identique avec le JSON-LD, et protégés contre les homonymies de slugs.
  L’audit en lecture seule `geography:audit-breadcrumbs` contrôle l’ensemble
  des surfaces publiques concernées.

- SEO : tous les liens vers `/ajouter-un-restaurant` sont désormais en
  `nofollow`, y compris dans les menus configurables; les liens déjà en nouvelle
  fenêtre conservent `noopener noreferrer`.

- SEO : les collections publiques déjà indexables conservent une canonical propre
  en page 1 et deviennent auto-canoniques/indexables en `?page=N` à partir de la
  page 2. Les recherches et filtres conservent `noindex,follow`; le sitemap ne
  change pas.

- SEO/front : les liens Facebook et X du composant éditorial partagé portent
  `nofollow noopener noreferrer`; X utilise directement `x.com/intent/tweet`.
  Le robots de production exclut aussi `/login`, `/forgot-password` et les
  URLs avec le paramètre `near_me`, sans restaurer `Sitemap:`.

- SEO : le `robots.txt` de production exclut les URLs publiques de
  revendication avec `Disallow: */claim` et ne publie plus de directive
  `Sitemap:`. `/sitemap.xml` demeure servi publiquement; la préproduction
  conserve `Disallow: /` et le header `X-Robots-Tag: noindex, nofollow`.

- Production V2 : SMTP opérationnel, scheduler/worker Cron fini activés et
  vérifiés, avec un test transactionnel contrôlé passé à `sent` dans
  l'historique. La preview production redirige désormais en 301 vers le
  domaine canonique; la préproduction `dev` reste indépendante et noindex.

- Cutover V2 : préparation finale validée avec sauvegarde BDD et archive
  storage privées, vérifiées et hors webroot. Le worker Cron est désormais
  portable entre préproduction et production grâce à la résolution dynamique
  de son chemin applicatif; son activation reste explicitement post-cutover.

- Back-office Filament : la publication obligatoire des assets vendor est
  documentée dans le déploiement après l'incident de preview où CSS, scripts et
  polices n'étaient pas présents. La CSP conserve sa politique publique stricte
  et accorde les compatibilités requises (`unsafe-eval`, avatar par défaut)
  uniquement sous `/admin`. Les rares clés françaises absentes de Filament 5
  sont surchargées par l'application et les parcours login/logout/relogin sont
  désormais couverts par Playwright.

## 2026-10-12

- Preview production : recette publique complète et contrôles d'intégrité de
  la copie V2 validés. La preview reste isolée (`noindex,nofollow`, e-mails
  neutralisés, Cron/worker inactifs). Un diagnostic Filament reste requis pour
  la soumission de connexion BO automatisée, qui ne lance aucune requête
  Livewire dans ce contexte; aucune donnée n'a été créée ou modifiée.

- Préproduction : le commit validé `b7d4661` est désormais publié normalement
  sur `develop` après audit ciblé des 35 commits auparavant seulement présents
  sur le serveur. Le checkout a été relu depuis GitHub et la gate complète à
  snapshot est verte. La procédure interdit désormais de valider pour production
  un commit absent de `origin/develop`.

## 2026-10-04

- Accueil : stabilisation de la pile Hero / recherche / « Restaurants récemment ajoutés ». Le décor du Hero reste sous la carte chevauchante et les deux menus d’autocomplétion restent au-dessus sans `:focus-within` qui élève le Hero entier. Les menus sont exclusifs et se ferment tous les deux au clic extérieur ; dimensions et espacements inchangés.

## 2026-10-03

- Accueil : correction de la superposition Hero / « Restaurants récemment ajoutés ». Le Hero ne passe plus devant la carte blanche au repos ; il remonte uniquement pendant l’interaction avec la recherche afin de conserver les suggestions cliquables. Le chevauchement et les espacements existants sont préservés.

- Restaurants : une fiche archivée après acceptation d’une demande de suppression affiche désormais son état terminal dans Mon compte, sans lien de nouvelle demande. Les URLs directes GET/POST sont refusées côté serveur et la transaction contrôle de nouveau cet état avant toute création.

- Front public : le shell global adopte une colonne Flexbox afin que le footer se place naturellement en bas des viewports dont le contenu est court, tout en restant après les contenus longs. Aucun positionnement superposé, JavaScript, changement de design ou impact sur Filament/e-mails n’est introduit ; la gate Playwright contrôle le flux court et les pages longues sentinelles.

- Restaurants : une soumission faite depuis une session authentifiée masque l’e-mail à l’étape 5, prend l’adresse et le `user_id` du compte côté serveur, ignore toute valeur POST forgée et entre directement en revue Top Halal sans seconde vérification ni activation. Elle n’envoie ni vérification, ni confirmation, ni activation au déposant déjà identifié ; seule l’alerte de revue opérationnelle est conservée. Les visiteurs restent soumis à la vérification e-mail inchangée.

- Navigation mobile : suppression du séparateur vertical parasite à gauche des chevrons de sous-menu et alignement des chevrons intégrés dans la même colonne tactile de 44 px, sans modifier le focus ni le comportement des dropdowns.

- Navigation : tout parent ayant des enfants visibles rend désormais un chevron générique, sur desktop et mobile. Les parents sans destination, dont Vie Pratique, intègrent cet indicateur à leur contrôle existant ; les liens parents gardent leur destination et leur déclencheur de sous-menu séparé.

- Navigation mobile : refonte en panneau superposé compact sous un header sticky, avec hamburger/X, backdrop léger, hauteur bornée au viewport, scroll interne et verrouillage du contenu arrière. Les parents de sous-menus gardent leur lien SSR et un chevron-bouton indépendant, libellé et synchronisé avec `aria-expanded`; les enfants restent des liens SSR. Les sentinelles Playwright couvrent les ouvertures/fermetures, le clavier, les destinations parent/enfant, l’exclusivité des sous-menus et le desktop inchangé.

- Recherche publique : le menu autocomplete partagé peut désormais se superposer aux sections suivant le hero de l’accueil. Le clipping des ornements du hero est conservé dans une couche décorative dédiée ; la recherche reste un overlay visible et cliquable, sans modifier ses requêtes ni ses destinations. Une sentinelle Playwright vérifie un élément de localisation situé sous la limite du hero.

- Éditorial : ajout du shortcode générique `[faq]` / `[question title="…"]` pour un accordéon SSR natif, accessible et compact, avec JSON-LD `FAQPage` généré depuis les mêmes questions/réponses. Les H2 du seul flux `.prose` Articles/Pages disposent désormais d’une respiration verticale renforcée et responsive.

## 2026-09-30

- Carte Quick : remplacement du marqueur provisoire par le PNG Quick Halal local transparent et optimisé, compilé par Vite avec ancrage sur la pointe. Les liens des principales villes et le CTA utilisent désormais l’annuaire public existant filtré sur `q=Quick` (et `city_code` pour une ville), qui reste `noindex,follow`; aucune landing SEO ni donnée métier n’est créée.

## 2026-09-29

- Articles : ajout du shortcode SSR `[restaurants_table ids="1,2,3"]`, résolu par le pipeline éditorial existant avec IDs positifs dédupliqués et ordonnés, données restaurant courantes, exclusion des fiches non publiées/supprimées et rendu accessible desktop/mobile sans JavaScript.
- Articles : le shortcode accepte aussi les guillemets encodés en `&quot;` par le RichEditor.

- Horaires publics : les plages d’une journée sont désormais affichées dans l’ordre de leurs créneaux enregistrés, même si leur insertion ou leur retour SQL est inversé.

- Horaires restaurant : les créneaux qui ferment après minuit, dont `11:30–00:00`, et les chevauchements sont acceptés dans les parcours public, déposant et administrateur ; seules deux heures identiques restent refusées.

- Médias restaurant : la largeur minimale des images envoyées passe de 800 px à 300 px pour la couverture, la galerie et l’éditeur restaurateur ; les validations navigateur et serveur restent cohérentes.

- Ajout public de restaurant : une erreur d’horaires à l’étape 3 est désormais rendue en français près du jour concerné, avec mise en évidence et focus ; les états d’horaires masqués ne peuvent conserver aucune invalidité bloquante. La suite Playwright couvre le parcours étape 3 invalide, la reprise conditionnelle et le passage valide desktop/mobile.

- Added per-Article and per-Page comment availability, preserving historical comments while removing public contribution controls and rejecting direct submissions when closed.
- Styled public editorial HTML tables only, with collapsed token-based borders, padded cells, distinct headers and contained mobile horizontal scrolling.
- Refined editorial tables with rounded upper corners while retaining light internal separators, and hide the entire closed comments block when it has no published thread to render.
- Adjusted editorial table cell vertical padding to 18 px while retaining the existing token-based header tint, bold header text, top alignment and contained mobile scrolling.
- Increased the visible-but-subtle editorial table header contrast with a 14% pale `--green` token mix.

## 2026-09-29

- Footer : le copyright configurable est désormais à gauche de la barre basse ; le menu légal existant reste administrable et s’affiche à droite en liens horizontaux avec retour à la ligne mobile.
- Footer : les liens légaux de la barre basse ont désormais la même hiérarchie typographique que le copyright, avec soulignement réservé au survol et au focus visible.

- Accueil mobile : CTA final légèrement agrandi, avec un titre équilibré sur deux lignes par CSS.
- Accueil mobile : retrait des séparateurs des listes Explorer et CTA final légèrement agrandi pour une lecture plus confortable.
- Accueil : adaptation mobile dédiée, avec rails tactiles CSS sans JavaScript, icônes bornées et sections compactes sans débordement global.
- Accueil : resserrement ciblé des espacements desktop et retrait des illustrations provisoires des trois emplacements média en attente d’assets validés.
- Accueil : finalisation de la direction desktop avec panneaux Explorer, cartes de confiance pastel et bandeaux information/CTA compacts, sans modifier les routes, données ou comportements.
- Accueil : la bande « Le halal au quotidien » précède désormais l’introduction et les cartes du Guide conformément à l’ordre éditorial validé.

## 2026-09-28

- Réorganisation stricte de l’accueil : l’explication restaurant précède Explorer, l’introduction Guide précède ses cartes, et le hero, la transparence et le CTA sont rendus plus compacts sans modifier le contenu ni les comportements.
- Préproduction : 23 tests PHP ciblés (137 assertions), Playwright homepage desktop/mobile et gate de régression à snapshot verts, sans erreur console/réseau ni exception Laravel.

- Corrections UI de l’accueil : hero et CTA plus compacts, dix villes maximum pour une liste équilibrée, SVG locaux de localisation/restauration, cartes Guide matérialisées, inversion visuelle des colonnes éditoriales et cartes de confiance désormais parfaitement alignées avec leurs pictogrammes définis.
- Préproduction : 23 tests PHP ciblés (137 assertions), Playwright homepage desktop/mobile et la gate de régression à snapshot passent sans erreur console/réseau ni exception Laravel.

- Finition visuelle de l’accueil : les restaurants récents affichent jusqu’à huit cartes SSR, en grille 4/2/1 selon le viewport, avec médias et contenu plus compacts. Les superpositions, panneaux, blocs éditoriaux, cartes de confiance, transparence et CTA gagnent en rythme, espace et contraste sans modifier les contenus, routes ou comportements.
- Préproduction : 18 tests PHP ciblés (107 assertions), Playwright homepage desktop/mobile et gate de régression à snapshot passent sans erreur console/réseau ni exception Laravel.

- Refonte visuelle de l’accueil sans changement éditorial ni métier : hero et CTA plus profonds, alternance de plans, panneaux ville/spécialité, mise en page éditoriale à deux colonnes, guide magazine et quatre cartes de confiance. Le rendu reste Blade SSR, sans JavaScript ou dépendance supplémentaire ; la sentinelle Playwright contrôle l’ordre des sections, le CTA et l’absence de débordement.
- Préproduction : Vite, Playwright homepage desktop/mobile et la gate de régression à snapshot passent ; aucun écart d’intégrité, erreur navigateur/réseau ou nouvelle exception Laravel.

- Replaced mutable-business regression sentinels with deployment snapshots, dynamic integrity checks and dynamically selected public browser surfaces.

- Accueil : les cartes du Guide réservent désormais un cadre image responsive uniforme ; les sources carrées, portrait ou paysage restent alignées par recadrage `cover`.

- Added a dedicated, cached Filament homepage-content screen backed by the `homepage` setting; Blade remains responsible for the fixed SSR composition, search and CTA route.
- Added concise configurable homepage SEO, hero, guide, editorial, transparency, four fixed trust-card and restaurant-submission CTA copy, with no page-builder controls.
- Removed the audited V2-only legacy WordPress `Home` page (`legacy_wp_id` 12755) and its obsolete content-media association through a guarded forward migration; `/home` is retained as an application-managed 301 to `/`.
- Recorded that single approved Page-count decrease in the regression baseline without refreshing or weakening unrelated sentinels.

## 2026-09-28

- Added the shared Articles/Pages `Code source` RichEditor action with immediate visual↔HTML synchronization, server-side reuse of the editorial sanitizer, and regression coverage for supported links and dangerous HTML.

- Listings restaurants : le cadre média responsive de l’annuaire est désormais partagé par les pages géographiques, de spécialité, de service et de facette ville. Chaque vignette réserve la même hauteur, y compris sans image ; les ratios sources sont recadrés en `cover` sans déformation ni décalage de carte.

## 2026-09-27

- Éditeur éditorial : Articles et Pages partagent désormais une extension légère du RichEditor Filament. La boîte de dialogue des liens gère `nofollow`, `sponsored`, `ugc` et `_blank`, relit les attributs d’un lien existant et préserve les jetons `rel` non SEO. La barre d’outils est sticky sous le header réellement mesuré, opaque et adaptée aux petites largeurs ; le sanitizer protège explicitement la conservation des attributs SEO et de `target`.

- Corrected the Article RichEditor save failure for deeply nested editorial lists: Livewire now accepts up to 20 property-path levels (instead of 10), while the existing payload-size, call-count and component-count safeguards remain active.

- Modernisation ciblée des sous-menus desktop : panneau plus confortable, liens pleine largeur sans soulignement, états hover/focus verts et aucune modification mobile ou du soulignement actif de la navigation principale.

## 2026-09-25

- Added the confirmation-protected deletion action for individual redirect rules in the back-office, with redirect-cache invalidation and admin audit coverage.

- Fixed editorial URL stability in Filament: Pages and Articles generate their slug only at creation; editing a title preserves the existing slug and public URL. Administrators can deliberately edit an editorial slug, which creates an exact visible 301 from the old URL; duplicates, redirect conflicts and loops are rejected. Added Filament regression coverage for both content types.

- Navigation back-office : les événements de glisser-déposer d’un sous-menu ne remontent plus vers son parent `draggable`. Un déplacement de « Autour de moi » manipule désormais bien cet élément, plutôt que « Restaurants », et ne déclenche plus le rejet hiérarchique 422. La régression navigateur préproduction déplace ce sous-menu, vérifie le POST et restaure l’ordre.

- Navigation back-office : le glisser-déposer emprunte désormais lui aussi un POST Laravel classique CSRF vers le transactionnel `MenuItemOrderer`, et ne sollicite plus Livewire. Le déplacement verrouille le menu, renumérote les frères de façon déterministe, invalide le cache public et refuse les parents externes, les cycles et le troisième niveau. La couverture Playwright préproduction contrôle le POST 302, le rechargement complet, la persistance et le rendu public, puis restaure le menu.

- Navigation back-office : les boutons Monter/Descendre réordonnent désormais leurs frères dans une transaction verrouillée et déterministe, y compris dans les sous-menus. Ils utilisent un POST Laravel classique protégé par CSRF, plutôt qu’une mise à jour Livewire, sans formulaire HTML imbriqué dans le formulaire Filament parent. Les lignes de l’arborescence gardent une clé Livewire stable.

- Recherche restaurants : ajout de l’URL publique réutilisable `/restaurants?near_me=1`. Elle déclenche une demande explicite de géolocalisation puis conserve les filtres compatibles (`q`, spécialités, services) en affichant les résultats proches ; un refus laisse l’annuaire utilisable sans boucle de demande.

- Header : restauration de la typographie racine explicite General Sans (1 rem, 600, line-height 1.5) commune aux liens, boutons et textes ; remplacement des caractères chevron par le même SVG local léger, avec rotation à l’ouverture. Ajout d’un état actif SSR sans JavaScript pour Restaurants, Cuisines, Blog, enfants et parents de sous-menu, sans déplacement de layout.

- Header : les liens et déclencheurs de sous-menu partagent désormais la classe `nav-item`. Un parent racine « Aucun lien » avec enfants a exactement le même style, focus visible et chevron qu’une entrée cliquable, tout en restant un bouton sémantique sans URL fictive.

- Navigation back-office : remplacement du Repeater Filament imbriqué par une arborescence compacte avec édition modale, résumé de destination, états/visibilités, ajout clair d’élément ou de sous-menu, glisser-déposer et commandes monter/descendre. Le modèle `menus`/`menu_items`, les destinations et les relations existantes sont conservés. La validation serveur interdit désormais aussi tout parent externe au menu et tout troisième niveau ; « Aucun lien » neutralise `nofollow` et l’ouverture dans un nouvel onglet.

- Blog : suppression de la seule navigation/filtres publics de catégories au-dessus de la grille de `/blog`. Les taxonomies éditoriales migrées et leurs relations restent conservées en interne, le petit libellé des cartes reste affiché, et canonical, indexabilité, pagination et URLs d’articles restent inchangés.

- Restaurants : l’espace vertical entre `Informations` et le titre `Avis` reprend exactement l’espace de référence existant entre la fin des avis et `Une information à corriger ?`, sans modifier les autres espacements de la fiche.

- Restaurants : le formulaire public `Signaler une erreur` réutilise désormais la carte compacte des avis, avec les mêmes champs, fond, bordure, arrondi, padding et action alignée. Son traitement, sa validation, son anti-spam et ses routes restent inchangés ; une couverture Playwright protège les rendus desktop et mobile ainsi que la validation native.

## 2026-09-20

- Non-régression : les sentinelles restaurant déclarent désormais leurs invariants par rôle. Les sentinelles catégories, média et adresse ne snapshotent plus les avis vivants ; la sentinelle avis protège précisément chaque avis historique sélectionné (rattachement, identité legacy, statut) sans échouer lorsqu'un nouvel avis V2 légitime est ajouté.

- Éditorial mobile : les tables larges des articles défilent désormais dans leur propre conteneur au lieu d’élargir la page. Une sentinelle Playwright protège l’article représentatif contre tout débordement horizontal du document.

## 2026-09-19

- Front public : ajout des tokens locaux `--color-saffron` (`#D9A441`) et `--color-saffron-soft` (`#F8F0DD`) comme accent de valorisation strictement minoritaire. Les étoiles des avis restaurant (fiche, résumé, cartes et sélection du formulaire) deviennent safran ; les textes voisins restent neutres et les focus, CTA, liens, navigation et contrôles restent verts. Aucun badge artificiel ni autre refonte n’est introduit.

- Front public : le fond global standard devient un dégradé vertical non répétitif très doux de `#f7f7f1` vers `#fbfaf7` sur 24 rem, avec `#fbfaf7` conservé comme couleur de repli pour toute page longue. Les fonds propres de Contact et revendication, ainsi que les fonds intentionnels de composants et de sections, restent inchangés.

- Front public : le token global `--page-background` fixe désormais le fond par défaut à `#fbfaf7` sur `html` et `body`. Les shells de compte, d’édition restaurateur et de proposition héritent ce socle au lieu de leur ancien dégradé crème/blanc ; les cartes, champs et sections volontairement colorés restent inchangés. Les décors doux Contact et revendication sont conservés au-dessus de cette même base.

- Avis restaurant : la policy centrale reconnaît aussi le gérant explicitement déclaré d’une proposition publiée, sans confondre ce statut avec le droit temporaire d’un déposant. Son propre formulaire est masqué et toute soumission directe est refusée avant création d’avis, vérification, notification ou Delivery Log. Le préremplissage « Prénom ou pseudo » privilégie désormais les identités humaines explicites de claim/soumission et laisse le champ vide lorsque le seul nom disponible est commercial. Le résumé affiche étoiles, moyenne approuvée à une décimale utile et compteur naturel ; les cartes harmonisent leurs étoiles, tout en conservant les titres historiques non vides.

- Avis restaurant : un déposant non-gérant ayant encore un droit actif de gestion sur sa propre proposition est désormais aussi exclu de l’avis sur cette fiche. La policy d’éligibilité réutilise la requête centrale de représentation sans modifier son statut, son droit d’édition ou les règles de revendication ; le même compte peut noter une fiche qu’il ne gère pas.

- Avis et commentaires éditoriaux : une alerte opérationnelle transactionnelle est désormais mise en queue une seule fois lorsque la contribution entre réellement en modération `pending`, après confirmation e-mail si nécessaire. Les deux templates administrables réutilisent le destinataire central Contact, l’historique de livraison, le Reply-To vérifié et une CTA BO filtrée ; aucune alerte n’est créée à la simple saisie, sur échec/expiration ou sur un lien déjà consommé.

## 2026-09-18

- Avis restaurant : ultime finition visuelle — les étoiles restent des cibles accessibles de 44 px mais sont visuellement regroupées ; le survol prévisualise continûment note et libellé sans changer le radio soumis. L’introduction de l’état vide est une phrase responsive unique, avec le nom du restaurant légèrement mis en avant.

- Avis restaurant : finition du composant — correction de la correspondance radio/étoiles/libellé de 1 « Décevant » à 5 « Excellent », avec ordre clavier naturel et cibles de clic non superposées. À zéro avis, le compteur redondant est absent ; lorsque le formulaire est ouvert, son CTA est masqué. La note passe avant l’identité, les étoiles et leur libellé gagnent en lisibilité, et le formulaire reste compact.

- Avis restaurant : le formulaire public devient plus compact et accessible avec cinq boutons radio natifs stylés en étoiles, libellés de qualité et navigation clavier. Le champ visible devient « Prénom ou pseudo », le titre est retiré des nouveaux payloads sans toucher aux titres historiques, et identité/e-mail s’alignent en deux colonnes puis une sur mobile. L’état vide propose une invitation communautaire, les erreurs locales rouvrent le formulaire en conservant la note, et les règles de preuve d’identité, modération, auto-avis gérant et agrégat approuvé restent inchangées.

- Revendications : le fallback historique qui copiait le nom du restaurant dans le nom d’un nouveau déposant non-gérant est supprimé. Un tel compte reste sans nom personnel tant qu’il n’en fournit pas un ; les fallbacks existants identifiables ne sont plus affichés dans le dossier de claim, dont le bandeau passe à l’adresse e-mail seule. L’envoi d’un premier dossier enregistre le vrai nom explicitement saisi sur ce même compte.

- Revendications : un déposant non-gérant déjà connecté peut désormais revendiquer sa propre fiche encore revendicable via le seul dossier complet de première revendication. Son identité de session est préremplie et l’e-mail est en lecture seule ; le serveur ignore tout e-mail ou `user_id` falsifié, rattache la claim au même compte et n’en crée aucun autre. Après approbation, ce compte devient restaurateur/owner sans activation de mot de passe ; un refus conserve les droits de déposant existants.

- Corrected restaurant outbound-link activation and rendering across public submissions, restaurateur edits and Filament; public destinations remain opaque `/sortie/{token}` routes only. Added PHP/Blade coverage for every supported network, invalid/inactive values, publication and Filament persistence, plus desktop/mobile Playwright validation of the real fixture and its 302 redirects.
- Restaurant outbound actions now submit a CSRF-protected opaque `POST /sortie` form and receive a 303 external redirect. The tokenized GET route and all `/sortie/{token}` HTML links are removed.
- Restaurant outbound forms retain the validated visual controls and open destinations in a new tab with native `_blank`/`noopener` attributes.

- Restaurants : l’encart en pointillés « Nouvelles photos » de l’éditeur est resserré visuellement : hauteur naturelle, padding 20 px (16 px mobile), marges de paragraphes locales supprimées et espacement compact entre titre, sélecteur, compteur, contraintes et galerie. Les miniatures, le contour, les textes, validations, aperçus et l’envoi restent inchangés.
- Restaurants : correction de l’état initial des médias de l’éditeur. La règle de grille qui affichait les paragraphes réaffichait involontairement le statut masqué de suppression. Les cartes démarrent explicitement conservées, avec `remove_media_ids[]` désactivé ; seule une action `Retirer` active l’ID concerné, masque ses actions d’ordre et montre `Suppression prévue` / `Annuler`. La régression couvre trois photos non touchées et une sauvegarde d’un autre champ sans perte de média.
- Restaurants : les photos déjà enregistrées de l’éditeur utilisent désormais un bouton secondaire `Retirer`, qui marque localement la carte, explique que le retrait aura lieu à l’enregistrement et propose `Annuler`. Le champ `remove_media_ids[]` n’est soumis que dans cet état ; aucun média n’est retiré avant la sauvegarde. Les actions `Monter`/`Descendre` indisponibles sont masquées, sans modifier l’ordre, la couverture ou les règles média. L’aide des nouvelles photos est répartie en deux lignes avec les mêmes limites serveur.
- Restaurants : une fiche restaurateur déjà dotée d’une catégorie ou d’un service sélectionné pouvait être bloquée par la validation native de la toute première case non cochée. La contrainte `required` est désormais synchronisée au niveau du groupe partagé : elle n’est active que si aucune option n’est cochée. Les règles métier serveur et les permissions restent inchangées.
- Restaurants : le sélecteur partagé de photos est désormais utilisé par la proposition publique et l’éditeur restaurateur. Les ajouts successifs se cumulent côté navigateur, les nouvelles images s’affichent immédiatement avec badge `Nouvelle`, nom et retrait avant sauvegarde, puis le `FileList` multipart est reconstruit sans upload anticipé. Les contrôles visibles reprennent exactement JPEG/PNG/WebP, 800 px minimum, 10 Mo maximum et dix fichiers de galerie/nouveaux ; les URL d’aperçu sont libérées au retrait ou à la destruction. Les photos déjà enregistrées, leur couverture, leur ordre et leur retrait restent distincts. PHP ciblé : 39 tests / 392 assertions ; Playwright photo public desktop/mobile et gate complet préproduction (80 contrôles) validés.
- Restaurants : l’éditeur « Modifier la fiche » adopte désormais la même UX que « Ajouter un restaurant » pour les cartes halal, les spécialités/services et les horaires. Les horaires utilisent un composant Blade et un module JS partagés avec états Fermé / 24 h/24 / Horaires, plages ajoutées ou retirées, recopie et validation des chevauchements ; le mapping canonique `day/status/slots` est validé par `RestaurantHours` dans les deux parcours. La page propriétaire occupe maintenant 1 120 px, utilise des grilles responsives, une galerie de miniatures avec dimensions de variante réelles et une barre de sauvegarde sticky, sans changement de policy, services métier, adresse, médias ou e-mail. Les tests ciblés passent (38 tests, 378 assertions) ; la suite PHP isolée complète n’a rencontré que la fixture legacy explicitement indisponible dans ce checkout.
- Comptes : « Mon profil et sécurité » distingue désormais l’adresse e-mail et le mot de passe. Le changement d’adresse exige le mot de passe courant, une adresse unique et un lien de confirmation temporaire envoyé à la nouvelle adresse ; l’ancienne reste active jusqu’à cette confirmation et reçoit ensuite une alerte de sécurité.
- Restaurants : `contact_email` est synchronisé uniquement avec les fiches encore représentées par l’utilisateur suivant la policy centrale. Aucun second champ e-mail n’est ajouté à l’éditeur restaurant, et les snapshots d’e-mail de claims/submissions sont préservés pour l’audit.
- Restaurants : l’éditeur « Modifier la fiche » devient le socle unique des déposants encore autorisés, restaurateurs revendiqués et auteurs historiques. Il couvre désormais spécialités, services, halal, horaires multi-plages, GPS/adresse, téléphone, liens opaques et gestion de couverture/galerie, sans rendre éditables les champs administratifs ou techniques.
- Validation préproduction : les parcours ciblés de l’éditeur partagé passent en desktop/mobile (trois profils, persistance réelle horaires/médias), la suite publique ciblée passe après conservation des sélecteurs de recopie et des contrôles visibles, et le gate de non-régression complet passe avec 80 contrôles navigateur/sentinelles et aucune nouvelle erreur Laravel.

## 2026-09-17

- Formulaire public de proposition : le jeton opaque d’adresse sélectionnée reste valide deux heures au lieu de 15 minutes. Une expiration exceptionnelle ramène explicitement à l’étape Adresse avec son message local, au lieu de laisser l’utilisateur bloqué à l’étape 5.
- Formulaire public de proposition : une erreur serveur provenant d’une étape antérieure ramène maintenant explicitement à cette première étape en erreur, plutôt que de laisser le visiteur à l’étape 5 sans indication visible.
- Formulaire public de proposition : les retours serveur des champs gérant sont désormais strictement localisés sous chaque contrôle et tous les messages sont en français explicite ; l’alerte globale Laravel, qui pouvait exposer une clé `validation.required`, est supprimée de ce parcours.
- Formulaire public de proposition : le SIRET gérant invalide est désormais contrôlé sans rechargement et affiche son unique message français directement sous le champ ; le secours serveur emploie le même libellé et ne peut plus exposer `validation.digits`.
- Formulaire public de proposition : les astérisques de Nom / prénom, Société et SIRET sont maintenant solidaires de leur libellé sur une même ligne, y compris sur mobile.
- Formulaire public de proposition : choisir « Oui » à l’étape finale rend désormais visiblement obligatoires Nom / prénom, Société, SIRET et la certification, avec blocage natif avant envoi; le retour à « Non » retire ces contraintes côté navigateur. La validation serveur conditionnelle existante reste inchangée.
- Formulaire public de proposition : l’étape finale devient « Vos informations », sans récapitulatif rendu; les cartes accessibles sont ordonnées `Non`, puis `Oui`, sans modifier les champs conditionnels ni le workflow. L’écran après envoi clarifie que l’adresse e-mail doit être confirmée, qu’elle n’est jamais publiée, puis que l’équipe pourra examiner la proposition.
- Clarified public restaurant-submission step 4 only: the cover-photo introduction is shorter and neutral, complementary-photo wording no longer calls them optional, and the gallery guidance now correctly says removal/reordering is available before submission. Cover, format, dimensions, gallery limit and ordering behavior are unchanged.
- Compacté et clarifié la saisie publique des horaires : contrôles natifs d’heure lisibles, actions de seconde plage raccourcies, deux créneaux alignés puis responsivement repliés, et recopie de jours mieux groupée, sans modifier le contrat enregistré ni sa validation.
- Affiné l’alignement des plages et de leur action de suppression, la hiérarchie des libellés `De` / `à`, les lignes fermées et la répartition du bloc de recopie.
- Stabilisé la grille de recopie publique afin que son bouton occupe toujours une ligne distincte des jours sélectionnables.
- Rendu obligatoires, côté interface et validation serveur, une catégorie/type de cuisine et un service/caractéristique pour chaque proposition publique de restaurant.

## 2026-09-17

- Reworked the public restaurant-submission hours editor into seven compact day rows. The existing server contract, three states and two-range limit remain unchanged; the second range is now intentionally added/removed, copy is compact, and navigation between steps retains all values. The public wording no longer labels the optional description or gives misleading external-link guidance.
- Audited restaurant outbound links: the public restaurant page now renders approved Site web, Facebook, Instagram and TikTok actions exclusively through opaque `/sortie/{token}` URLs. Destination URLs remain absent from HTML, DOM, JSON-LD and embedded JavaScript; the server validates, counts and redirects. Preproduction currently has no active outbound relation on a published restaurant, so the live-data audit found no destination to follow; PHP coverage verifies every supported public button and the opaque redirect contract.
- Corrected a regression-gate finding in dynamic public meta descriptions: apostrophes are now decoded before the one normal Blade escape, preventing double-encoded entities.
- Improved the first two steps of the public restaurant-submission form without changing its submission, address-resolution or duplicate-detection rules: the explanatory header now has stronger secondary contrast, the progress track uses the full available width, and name-similarity results render immediately below the restaurant name.
- Replaced the public technical address introduction and validation wording with plain-language guidance. The address provider and administrative/geocoding details remain internal.
- Fixed Leaflet resizing after returning from step 3 by invalidating the existing map after step 2 becomes visible. The selected marker and coordinates are preserved, and Playwright now covers the forward/back map cycle on desktop and mobile.

## 2026-09-16

- Secured restaurant slug creation and changes: deterministic name/city/postcode candidates, global reservation including the trash, no random public-submission suffix, and automatic guarded 301 redirects for intentional slug changes.

## 2026-09-15

- 404 : enlarged the desktop illustration and restored the airy reassurance-card treatment with pastel 56 px icons, subtle short dividers and responsive tablet/mobile grids.

- Liens expirés : les vérifications de proposition, première revendication, avis, commentaire et signalement, ainsi que les activations déposant/claim, affichent désormais un état SSR explicite au lieu d’une 404 générique. Quand l’objet reste éligible, un renvoi CSRF-protégé, limité à 3/h/objet/IP, génère un nouveau jeton aléatoire hashé et invalide immédiatement l’ancien; états traités, refusés, publiés et comptes désactivés n’offrent aucun renvoi. Les expirations existantes sont inchangées; le reset mot de passe reste inchangé.

- Comptes / propositions restaurant : après confirmation d’e-mail, la soumission retrouve le `User` existant sans tenir compte de la casse. Un token et lien d’activation ne sont créés que si ce compte actif n’est pas encore connectable (`login_enabled=false` ou `must_change_password=true`). Un compte déjà actif conserve intégralement mot de passe, état, droits et rôle. Une identité avis/commentaire est réutilisée mais reste non connectable jusqu’à l’utilisation valide du lien et au choix du mot de passe, sans perdre ses contributions.
- Restaurants : la détection de doublon du formulaire public est désormais exécutée par le même moteur lors du POST final, avant toute écriture. Les doublons certains (adresse structurée identique et nom normalisé/très proche, ou téléphone confirmant cette adresse) sont refusés avec lien de fiche/claim lorsqu’ils sont publics ; les cas ambigus restent `pending` et sont signalés, détaillés et filtrables dans le BO. Les fiches archivées ou en corbeille ne bloquent pas une nouvelle proposition.
- Blocked validated restaurant managers from publishing reviews on their own restaurant. The shared manager rule includes approved regular and `new_submission` claims plus exact historical authorships, excludes non-manager depositors, hides the review form for signed-in managers and remains enforced at server-side creation.

## 2026-09-13

- Restaurants : finalisation des demandes de suppression avec modération non destructive, motif de refus traçable et notifications transactionnelles journalisées.
- Comptes : les 77 identités migrées uniquement contributrices (avis/commentaire) ne sont plus connectables. La correction idempotente exclut strictement claims, dépôts et relations historiques, sans modifier rôle, contenu ni relation restaurant.
- Back-office Utilisateurs : le champ « Accès technique » est retiré des créations et éditions. Une création BO force `user` et une édition conserve le rôle stocké ; aucun compte ne peut donc être promu ou rétrogradé `admin` depuis cette interface.
- Comptes : les profils du BO sont désormais calculés depuis les relations V2. Les 90 comptes migrés ayant une relation historique exacte restaurant/utilisateur apparaissent `Restaurateur` sans recevoir aucun droit supplémentaire. `Déposant`, `Restaurateur`, `Utilisateur` et `Administrateur` sont filtrables et les colonnes distinguent connexion, gestion actuelle et provenance des relations.
- Comptes : le rôle technique obsolète `restaurant_owner` est retiré et normalisé de façon idempotente vers `user`. Les claims approuvés, les soumissions temporaires et les relations historiques exactes déterminent désormais les droits sans dépendre de ce rôle ; aucun claim ni relation n’est créé par cette correction.
- Comptes : une relation `legacy_restaurant_authorships` exacte donne désormais au restaurateur historique la gestion effective de cette fiche, son affichage dans « Mon compte » et le blocage de toute première revendication concurrente, sans créer de claim ni modifier la relation historique.
- Restaurants : un déposant public conserve la gestion de sa fiche pendant une revendication `pending` ou `rejected`, mais la perd dès qu'une revendication est `approved` pour un autre utilisateur. La fiche quitte alors « Mon compte » du déposant, son accès direct d'édition est refusé et l'historique `restaurant_submissions` est conservé.
- Restaurants : après transfert de gestion, les URL directes d’édition, de mise à jour ou de demande de suppression redirigent vers une explication et un bouton Contact, au lieu d’une réponse 403 brute.
- Restaurants : une proposition déclarée gérant/propriétaire prépare désormais un unique claim `new_submission` différé. Il devient ownership officiel uniquement lors de la publication Top Halal ; une proposition non-gérante ne crée jamais de claim automatique.

## 2026-09-12

- Back-office Utilisateurs : le compteur « Restaurants liés » inclut désormais les restaurants issus d’une proposition publique rattachée au `User`.

- Espace restaurateur : ajout d’une déconnexion visible depuis « Mon compte », réutilisant l’invalidation sécurisée de session existante.

- Ajout de la purge quotidienne des vérifications d’identité d’avis/commentaires : seules les lignes expirées ou consommées depuis plus de sept jours sont supprimées, avec simulation, lots et conservation stricte des utilisateurs, contributions et historiques d’e-mails.

- Avis et commentaires : ajout d’une identité `User` contributrice commune, vérification e-mail temporaire à usage unique et preuve de session expirante. Les contributeurs créés ne peuvent pas se connecter, n’obtiennent aucun rôle restaurant et chaque contribution validée reste soumise à la modération existante.

## 2026-09-12

- Comptes : suppression de l’inscription publique générique. Les anciens liens de création de compte depuis une revendication reviennent vers la fiche de revendication concernée, sans créer de compte autonome.
- Comptes : les pages Connexion et Mot de passe oublié utilisent désormais les cartes, hiérarchie éditoriale, champs illustrés et CTA du parcours de revendication et d’ajout de restaurant, sans changement du flux d’authentification.
- Comptes : le changement de mot de passe adopte la même carte sécurisée, sans modifier ses règles de validation ni sa redirection après mise à jour.
- Comptes et espace restaurateur : les pages de réinitialisation, vérification d’e-mail, modification de fiche et demande de suppression reprennent la carte de formulaire commune sans modifier leurs contrôles métier.

## 2026-09-12

- Restaurants : chaque déposant public dont l’e-mail est confirmé reçoit un lien signé d’activation d’espace, valable sept jours et utilisable une seule fois.
- Comptes : l’accès de déposant est limité à ses fiches soumises et reste distinct d’une revendication, afin qu’un véritable gérant puisse encore réclamer la fiche.
- E-mails : la migration active le CTA « Activer mon espace » sur l’ancien modèle de confirmation conservé en base, sans écraser son texte personnalisé.
- E-mails : le lien d’activation de déposant repose désormais seulement sur son jeton one-use expirant, afin que les paramètres de signature d’URL perdus par certains clients e-mail ne provoquent plus de 403.
- Comptes : après le choix du mot de passe, le déposant est connecté et arrive directement dans « Mon compte » au lieu de revenir vers une page publique.
- Comptes : un lien d’activation déjà consommé explique désormais que l’espace est actif et redirige vers la connexion, au lieu d’afficher une 404.

## 2026-09-11

- E-mails : le renderer transactionnel reconnaît désormais les CTA de fiche restaurant, d’activation et d’accès BO ; le bouton « Voir le restaurant » est rendu dans la confirmation de publication.
- Restaurants : le destinataire opérationnel reçoit désormais une alerte mise en file lorsqu’un déposant confirme l’e-mail de sa proposition, avec accès au BO et Reply-To vers le déposant.
- Restaurants : la proposition publique suit désormais les étapes distinctes `pending_email_verification` → `pending_admin_review` → `published` ; les e-mails transactionnels suivis vérifient l’adresse, confirment la validation puis annoncent la publication.
- Contact : suppression du champ BO inutilisé « Texte d’introduction », de son chargement public et de sa clé résiduelle dans `contact_settings`.

## 2026-09-10

- Converted `Emails > Historique` into a French operational delivery history with queue-linked status, safe details, filters, counters, contextual and bulk retry/cancellation actions, and no resend action for delivered mail.
- Added explicit `annulé` and `expiré` states, safe SMTP error redaction, sent timestamp/Message-ID capture and Cron reconciliation of journal entries whose Laravel job no longer exists.
- Added a daily, controlled 60-day retention purge for cancelled and expired delivery logs only, including a no-delete audit mode.

## 2026-09-10

- Ajout de la navigation administrable Filament : menus, header, footer, sous-menus à deux niveaux, règles de visibilité et rendu SSR sécurisé/caché.

## 2026-09-09

- Contact : la zone de respiration entre les trois repères et l’illustration desktop est désormais structurée par une courbe vert pâle et un discret motif géométrique en arrière-plan, sans déplacer l’illustration ni affecter le mobile.
- Contact : l’illustration desktop s’aligne désormais au bas de la carte formulaire ; l’espace entre l’introduction et les trois repères est resserré.
- Contact : suppression du signoff inférieur devenu redondant avec l’illustration fournie.
- Contact : l’illustration basse fournie est intégrée comme PNG transparent avec dimensions réservées ; la hiérarchie des titres et le sticker sont allégés, tandis que les décorations secondaires sont masquées sur mobile.
- Contact : proportions desktop/tablette corrigées — conteneur élargi, H1 sur deux lignes explicites, carte et textarea compactés, et zone illustrative aérée.
- Refonte visuelle SSR de la page Contact : composition éditoriale responsive, décorations CSS/SVG locales, carte formulaire accessible, compteur aligné sur la limite serveur de 5 000 caractères et confirmation intégrée, sans changement du flux de stockage, anti-spam ou e-mail.

## 2026-09-08

- Contact : le champ honeypot anti-spam est de nouveau correctement hors écran pour les visiteurs.
- Emails : le tableau des templates affiche de manière fiable leur nom fonctionnel et leur description.
- Added centralized, administrable transactional email templates, runtime mail configuration and safe delivery history.
- Added the public Contact form and its Filament moderation/settings workflow.
- Fixed central queued mailables so Laravel notifications retain their recipient, and fixed the Filament template-list rendering and Mailable Reply-To property collision discovered during preproduction validation.

## 2026-09-07

- Back-office restaurants : l’onglet Médias affiche désormais les images entières, identifie clairement la couverture et permet de réordonner la galerie avec des commandes explicites et auditées.
- Correctif : les aperçus média utilisent maintenant les dimensions de la variante diffusée, évitant l’agrandissement d’une miniature 480 px selon les dimensions de l’original.

## 2026-09-08

- Refonte visuelle ciblée de la sidebar éditoriale SSR : proportions article/sidebar corrigées, cartes hiérarchisées, miniatures V2 compactes pour contenus liés, CTA de proximité distinct à géolocalisation volontaire, boutons de partage accessibles et états mobile conservant uniquement le sommaire avant l’article.

## 2026-09-07

- Added the reviewed Quick logo through the normal V2 media pipeline: a non-cropped WebP original plus responsive derivatives, linked as editable first gallery media to each current official Quick rather than as a special-case fallback.
- Forced the Filament back-office date-time timezone to `Europe/Paris` for both tables and inputs, while retaining UTC technical storage and leaving existing V2 data untouched.
- Retired the obsolete legacy Geography runtime: removed the `Location` model, restaurant relation/pivot, Filament Geography resource, legacy runtime joins and Geography-specific migration support. A forward-only migration drops `restaurant_location` then `locations` without altering restaurants, structured addresses, administrative resolution, nearby-city data, city SEO pages or facet relations.
- Audited preproduction before the drop: the two tables held 1,971 legacy term rows and 7,613 historical links only; every linked restaurant has `city_name`, and 168 independent city-slug cutover redirects (including two approved homepage fallbacks) were already materialized in `redirect_rules`.

## 2026-09-06

- Added sparse city + service SEO facets, reusing public routing, resolver, listings, sitemap and the shared Facettes SEO back-office screen.

- The `Ouverte` state badge in the SEO facets back-office table now links directly to the public landing page; closed facets have no front link.

- Added sparse, administrator-controlled city + specialty SEO facets. Only explicitly opened pairs publish `/restos/{city}/{specialty}`, with canonical metadata, structured geographic breadcrumbs, sitemap entry, SSR city internal linking and optional sanitized overrides/content. Closed or unconfigured pairs remain absent from the sitemap and internal linking while the existing filters continue to work unchanged.

- Added the SSR « Villes aux alentours » internal-linking block on city pages. It uses local official commune centres keyed by canonical INSEE code, crosses department/region boundaries by distance, links only SEO-open precise city pages, suppresses empty blocks and has no public remote request or JavaScript dependency. Settings now expose the 30 km default radius and 15-result default cap; cache invalidation covers those settings, SEO overrides and published-city changes. Long pagination now wraps on mobile, keeping city pages free of horizontal overflow.
- Restaurant-detail breadcrumbs and their `BreadcrumbList` JSON-LD now reuse the structured city/administrative resolver output. They link the existing region, department and precise city pages, keep the restaurant current/non-clickable, omit mutualized Paris/DOM levels and retain automatic department collision URLs.
- Added code-INSEE-based city identity, precise homonym city URLs and retained noindex disambiguation pages. The lightweight local administrative resolver now serves region and department listings, canonical breadcrumbs/JSON-LD and sitemap eligibility without legacy Geography or new restaurant geography fields. Real city/department collisions retain the city URL and suffix the department code automatically; Paris and equivalent overseas territories remain mutualized.
- Added sortable `Avis` and `Commentaires` counters to the user list. Each counter matches preserved legacy authorship by WordPress user ID or author e-mail, without double-counting a contribution where both identifiers match.
- Refreshed the `users >= 169` regression floor after the owner-confirmed, audited deletion of 376 accounts. The full preproduction gate is green.

## 2026-09-05

- Added the separate `legacy_restaurant_authorships` provenance relationship and imported 7,616 exact legacy listing-author links. The correction retains 49 active exact V2 restaurants even when their current legacy source is pending; 68 records without a V2 match remain excluded. It did not create claims, change roles/permissions or recreate restaurants. The single `Restaurants liés` counter includes these historical links as well as approved claims.

- Refreshed the `users >= 534` regression floor after the owner-approved, audited permanent deletion of 11 accounts. The full preproduction gate is green at the resulting V2 state.
- Added user-origin, restaurant-link and claim-activity columns, plus an explicit filter for accounts with no restaurant link or claim. This is a review signal, never an automatic spam classification.
- Added audited, reversible bulk user deletion. Selected standard and restaurant-owner accounts move to a dedicated trash and retain their claims/history; administrator accounts are protected and cannot be removed.
- Added an irreversible, confirmed bulk permanent-delete action in the user trash. It deletes only non-administrator accounts and their associated claims, with an audit record for each account.
- Fixed the Filament user-list search to match e-mail addresses as well as names; arbitrary e-mail fragments, including domain-only queries, are covered by a Livewire regression test.
- Added a dedicated Filament user-creation screen for active administrators. It supports standard, restaurant-owner and administrator roles, requires a confirmed initial password, defaults to forcing a password change, and records the creation without retaining any password in the audit log.
- Fixed the City SEO editor save flow: its audit entry now records the city as structured metadata, so saving a custom H1 or content no longer produces a Livewire 500.
- The City SEO « Modifier » action now targets the editor anchor, bringing administrators directly to the selected city’s customization form.
- Documented the dedicated preproduction back-office test account contract: authenticated Playwright uses local-only `PREPROD_ADMIN_EMAIL` / `PREPROD_ADMIN_PASSWORD`, never a human administrator account or a repository secret.

## 2026-09-03

- Restaurant covers and galleries now accept only JPEG, PNG and WebP. The V2-only audited cleanup removed five video relations and five orphaned video assets/files across two restaurant records, promoted the remaining images, left no restaurant without a replacement and was idempotent on its second preproduction pass.
- After review of this authorized deletion, the preproduction regression baseline was refreshed to the resulting V2 counts, including `media_assets >= 1,459` and `restaurant_media >= 880`; all other count floors remain unchanged.

## 2026-09-02

- Simplified the restaurant location model: removed the twelve migration-only geocoding/qualification columns, while retaining the untouched legacy `address` field and the structured address/GPS contract. Nearby search now accepts only non-null coordinates within valid global ranges. Mandatory Géoplateforme selection, public structured-address rendering and GPS-only marker moves are covered by PHP tests.
- Refreshed only the two approved preproduction regression floors after a read-only audit of the intentional restaurant cleanup: `restaurants >= 7618` and `restaurant_media >= 885`. The update preserves strict decrease detection; no restaurant or media record was restored, imported, or otherwise changed.
- Reworked restaurant address entry around mandatory server-resolved Géoplateforme selections. The public proposal and owner-edit forms share the address selector/map; Filament creation also requires a selection. Public users no longer enter postcode, city, INSEE code or GPS manually. Marker refinement changes GPS only and does not reverse-geocode or rewrite structured/provider data. Restaurant pages and JSON-LD now prefer the structured address fields over the historical raw address. No existing restaurant was modified.

## 2026-09-01

- Les administrateurs actifs voient désormais un raccourci « Éditer » en haut des fiches restaurant, articles et pages publiques ; il ouvre directement le formulaire Filament correspondant, sans JavaScript ni surcharge des réponses des visiteurs.
- Public restaurant submissions now reject any cover or gallery image narrower than 800 px, with server-side validation and PHP/Playwright coverage.
- The required e-mail in a public restaurant submission now populates the restaurant contact field as well as the private contributor record, so moderators see it in the Contact tab.
- Added a permanent double-confirmation safeguard: no database restoration, V2 rebuild/reseed or legacy import/reimport may start without two distinct explicit owner confirmations in the current conversation, including a final confirmation immediately before writes.
- Refined public restaurant opening hours into a compact, responsive Blade card with semantic day/time rows, a subtle current-day state and no client-side dependency. A tested server-side Paris-time status now handles open services, breaks, closed days, the following day and overnight slots, while incomplete data never produces a guessed status.
- Made the Filament back-office container responsive and compacted the restaurant table on narrow screens. The list now shows a publication/addition date and defaults to the newest restaurant records.

## 2026-08-31
- Public restaurant reviews and editorial comments now display newest first, including front previews.
- Fixed media delivery cache collisions that made distinct article thumbnails render the same file. Public and regression-sentinel media URLs now contain the asset checksum, stale numeric URLs redirect safely, and feature coverage rejects a mismatched checksum.
- Gallery and back-office media rendering now select an available WebP variant and fall back to the original when none exists, so a missing 480 px derivative cannot cause a browser 404.
- Rewrote the remaining V2 editorial media URLs through an idempotent V2-only command, so existing inline images receive the same checksum-versioned cache key.
- Added the permanent V2 non-regression gate: approved database sentinels, media/storage and relation verification, protected minimum counts, dedicated Playwright HTTP/browser regression checks, and Laravel error-log validation for the preproduction run.
- Validated the gate on preproduction: 13 real V2 sentinels, 3 PHP regression tests and 98 desktop/mobile Playwright checks pass; no lost relation/media, HTTP 500, browser failure or new Laravel exception was found.
- Restored the pending-restaurant preview action for V2 proposals without a legacy ID. It now uses a temporary signed `noindex,nofollow` front URL and is included in the regression sentinels.
- Fixed the pending preview rendering and route-cache deployment gap discovered by its new test. Preproduction now clears its route cache on route changes; the validation passes with 17 PHP checks and 108 Playwright checks.

- Correction de la migration d’utilisateurs legacy : les comptes WordPress `administrator` conservent désormais le rôle V2 `admin`, sans abaisser un rôle V2 existant lors d’une reprise.
- Sécurisation du bootstrap PHPUnit : les tests refusent désormais de démarrer hors environnement `testing` avec SQLite, afin qu’un cache de configuration de préproduction ne puisse jamais orienter des migrations de test vers MariaDB.
- Ajout du parcours public non indexable « Ajouter un restaurant » : formulaire Blade SSR en cinq étapes, sans compte, avec progression, panneau desktop et ergonomie mobile. Les propositions créent exclusivement une fiche `pending` et un contexte déposant privé ; elles ne sont jamais publiées automatiquement.
- Réutilisation de la Géoplateforme pour l’adresse structurée, le code INSEE, le GPS, la carte à marqueur déplaçable et la détection informative de doublons. Les liens proposés restent des destinations sortantes inactives et n’apparaissent jamais dans le HTML public.
- Ajout des validations serveur des options halal, horaires, e-mail et fichiers ; une couverture est obligatoire et la galerie est limitée à dix images JPEG/PNG/WebP. Le parcours préproduction complet passe sur desktop et mobile.
- Les titres SEO des restaurants sont maintenant générés par défaut sans suffixe de marque : nom, ville et première spécialité ; un titre SEO renseigné manuellement garde priorité.
- Ajout des directives SEO `meta robots` configurables par fiche restaurant, avec options Google actives, limites d’extraits/aperçus et date d’expiration ; les fiches `noindex` ou `none` sont retirées du sitemap.

## 2026-08-30

- Changed restaurant web enrichment to a Codex-researched workflow: Laravel reserves checkpoints and validates/applies structured evidence, while normal web navigation supplies the sources. No API key is required for normal batches.
- Ran the first 10-restaurant web-research pilot on preproduction. All restaurant writes were safely refused: confirmed/potential closures and conflicting evidence were retained in the review queue, with the complete internal CSV audit.
- Added field-level web-evidence confidence and `--retry-insufficient`, preserving the previous status in the comparative CSV so incomplete records can be revisited under improved search rules without advancing the batch cursor.
- Revisited the 43 insufficient batch records under the field-specific confidence policy: six placeholder descriptions were safely replaced from exact, recently crawled local pages; 37 records remain unchanged with explicit low-confidence reasons.
- Fixed web-enrichment CSV snapshots: persisted description before/after values and the applied flag now agree with the database, with regression coverage for the generated CSV.

- Added resumable restaurant web-enrichment checkpoints, CSV batch reports, conservative source matching and strict write guards for missing hours and placeholder descriptions. Closure/radiation signals are retained only for human review; an optional official Google Places adapter is disabled until credentials and budget are approved.

- Ajout de l’onglet « Médias » sur la fiche restaurant et de l’action « Prévisualiser » pour les restaurants en attente, qui utilise désormais le véritable gabarit front en `noindex,nofollow`, sans changement de statut ni exposition dans les parcours publiés.
- Simplification de l’onglet Localisation Filament : seules l’adresse structurée, la carte et les alertes utiles sont affichées. Les adresses/GPS historiques et les métadonnées techniques restent conservés sans modifier les règles de géocodage, proximité ou audit.
- Repasse après suppression manuelle des restaurants sans GPS : 7 683 restaurants actifs, aucun GPS manquant, aucun nouveau géocodage ni GPS existant modifié, et aucune référence restaurant orpheline détectée.
- Correction de la carte de localisation Filament : son initialisation attend désormais l’onglet visible, sa taille est recalculée à chaque affichage et son canevas est préservé lors des mises à jour Livewire. L’édition d’adresse ne nécessite plus d’enregistrement ni d’actualisation pour voir la carte.
- Clarification de la gestion des restaurants supprimés : onglets distincts « Restaurants » et « Corbeille », actions en masse cohérentes avec l’onglet courant, et restauration disponible uniquement dans la Corbeille.
- Remplacement de l’archivage des restaurants par une Corbeille : « Supprimer » réalise un soft delete réversible, la Corbeille permet la restauration, la suppression définitive individuelle ou en masse et son vidage après confirmation. Toutes ces opérations sont auditées ; les anciennes fiches archivées y sont transférées.
- Phase 6A.2 : géocodage massif idempotent des adresses structurées sans GPS. 13 coordonnées ajoutées automatiquement (10 housenumber, 3 street), `proximity_status=ELIGIBLE` lorsque cohérent, aucun GPS préexistant modifié.
- Phase 6A.1 : un déplacement de marqueur validé par un administrateur reste de précision `MANUAL` mais devient `ELIGIBLE` quand aucune anomalie ne subsiste. Une incompatibilité Geography reste `REVIEW_REQUIRED`. La provenance `admin_map` est maintenant distincte de la future proposition publique `public_map`.

## 2026-08-30

- Standardized public listing thumbnails: article cards, the three homepage restaurant cards and the three-column restaurant directory use fixed, responsive image frames with cropped images, so portrait source media can no longer change card height.
- Restored article-page featured media rendering from the existing V2 featured-media relation. The selected image is now visible above the article body and included in Article structured data; no media record or source file was changed.
- Corrected restaurant-detail hero delivery: it now selects the best available media variant and falls back to the original asset instead of requesting a non-existent 960 px variant.

## 2026-08-29

- Added independent address-confidence, GPS-precision and precise-proximity qualification. The proximity search now uses `proximity_status`; no historical coordinate or raw address was changed.
- Added controlled full address enrichment: structured address provenance, confidence statuses, Filament visibility and precise-radius eligibility. The full preproduction pass processed 7,704 restaurants without replacing historical addresses or existing GPS.
- Added a deterministic plain-text normalizer for HTML entities and recognised UTF-8/Windows-1252 mojibake. Rich editorial HTML remains untouched; the migration paths and an idempotent audit command use the same normalizer.
- Added environment-aware public URL resolution for Filament actions, including published content only and media previews, plus targeted search indexes for administrative lookups.

## 2026-08-26
- Started the public frontend milestone: replaced technical public previews with a shared Blade design system, responsive header/navigation, homepage, blog index, directory search, taxonomy collections, restaurant detail/gallery, editorial comments and public review submission. Search uses only V2 fields and geolocation is initiated only after a visitor action.
- Added an opaque, aggregate-counting restaurant outbound route (`/sortie/{token}`) and private destination table. Public templates never render external restaurant destinations.
- Preproduction migration and full PHP suite pass (43 tests, 205 assertions). Desktop/mobile browser smoke and public directory journeys pass with no console, failed-network or legacy WordPress requests.
- Confirmed the distinct retained-page policy: `/blog` is indexable and listed in the sitemap; `/mon-compte` remains available without redirect but is `noindex,follow` and excluded from the sitemap. Sitemap generation now excludes every editorial record carrying a `noindex` directive.
- Applied the approved non-restaurant sitemap cleanup without deleting migration records: retained `/blog` and `/mon-compte`; marked nine technical/duplicate paths as redirected, excluded them from sitemap eligibility and added exact 301 rules (`/blog-2` → `/blog`, all other approved removals → `/`).
- Validated the structural SEO release on preproduction: migration/import/audits passed (454 application rules, 3 Apache-owned infrastructure rules, no persisted conflicts/loops/chains; 121 articles, 90 pages and 7,633 restaurants mapped with no editorial slug collision). Full PHP suite passes: 40 tests, 186 assertions. Browser checks passed for exact, regex and query redirects, 404, canonical restaurant markup and console errors.
- Added the structural SEO foundation: canonical route contract, trailing-slash normalization, public 404/410 responses, sitemap/robots, visible breadcrumbs and native JSON-LD. Restaurant JSON-LD emits a single approved-review AggregateRating only when visible.
- Added the database-backed redirect engine, deterministic `.htaccess` inventory importer, cache invalidation, exact/regex/query matching, priority/activation/hit metrics and duplicate/conflict/loop/chain audit command. Host, HTTPS and legacy-domain redirects remain Apache-owned.
- Removed all legacy Google AdSense content from migrated articles/pages, including direct `<ins class="adsbygoogle">` slots and the fragmented Base64/URL-encoded legacy payload. The rescan finds zero `adsbygoogle`, `googlesyndication` or `ca-pub-` markers in V2 editorial HTML.
- Completed the full legacy-to-V2 migration: final idempotence run `ab6713de-164a-4216-b320-4cb143e1b184` created no entity. The PHP suite is green (31 tests, 158 assertions), all V2 media originals/variants exist, and no migrated HTML references `wp-content` or `wp-contenu`.
- Reclassified the 415 apparent inline-media losses: 412 were recovered read-only from the additional legacy `wp-contenu/uploads` tree; three URLs return 404 locally and publicly and remain explicit anomalies.
- Fixed the full-migration inline-media regression: the migration had stripped editorial images before its media phase and only considered WordPress-standard relations. It now rescans complete editorial HTML, including root-relative legacy upload paths, copies/reuses readable sources, creates V2 content-media relations and writes safe V2 `src`, `srcset`, dimensions and lazy-loading attributes.
- Reconciled 695 inline references: 280 readable references are represented by 152 idempotent V2 content-media links; 415 unavailable physical sources remain explicit migration anomalies. No migrated article or page retains a public `wp-content` or `wp-contenu` upload reference.
- Investigated legacy post 27: all four expected inline images have neither a surviving attachment row nor a readable legacy file. They are reported as `missing_physical_source`, not rendered through legacy WordPress.
- Added sanitizer coverage for absolute and relative legacy upload images, and replaced hard-coded pilot preview media with generic featured-media rendering.

## 2026-08-25
- Completed the controlled Media pilot: audited 2,239 legacy attachments, copied four reviewed assets into V2 storage, generated eight WebP variants and confirmed idempotence on a second apply.
- Added safe media delivery (exact MIME, immutable cache, `nosniff`, unavailable width = 404), PHP coverage and desktop/mobile preproduction validation. The `wp-content` and `wp-contenu` spellings are both removed from migrated pilot HTML, so previews no longer request legacy uploads.
- Recorded 415 missing physical attachment sources, 135 duplicate checksums and 535 inline-media debt records for later reconciliation; no full media import was inferred from the pilot.
- Added queued Laravel transactional email notifications for verification, reset/password changes and claim status; SMTP/API transport remains environment-configured.
- Added preproduction email test command, database-queue operating guidance and read-only SPF/DKIM/DMARC audit. No legacy-user campaign or real-recipient send occurred.
- Added and validated the controlled Users/Auth/Claims pilot: registration, login/logout, password reset request/reset, CSRF/session protection and email/IP rate limiting.
- Added mandatory password replacement for migrated legacy users; old WordPress hashes are never imported and the server-only temporary secret is never documented or logged.
- Added pending/approve/reject restaurant claims, backend restaurant ownership Policy and minimal technical moderation views. E2E accounts, claims and restaurants were deleted after validation.
- Migrated only ten deterministic legacy user identities and confirmed a second run creates no duplicates or password rewrites.
- Validated the complete flow on HTTPS preproduction with 23 PHP tests / 135 assertions and Playwright desktop/mobile.
- Added and validated the controlled ListingPro restaurant-reviews pilot: audit, V2 table/model, migration command, moderation command, approved-only aggregate and technical restaurant preview.
- Audited 84 legacy reviews; migrated only eight valid deterministic reviews. Three records without a valid listing relation and four without ratings remain reported and skipped.
- Added the controlled WordPress editorial-comments pilot: aggregate read-only audit, V2 `comments` table/model, idempotent `legacy:migrate-comments`, temporary moderation command and protected preview form.
- Audited 20,196 legacy comments and migrated only ten deterministic comments (nine approved, one pending) to the existing article/page pilot. Spam, pingbacks, review comments and all non-pilot records remain untouched.
- Added comments migration reports and inline legacy-media debt reports. The three removed inline legacy images remain traceable; no physical media was copied.
- Verified the comments pilot with 15 PHP tests and 28 desktop/mobile Playwright tests. The browser test data was deleted after validation.
- Added the V2 editorial pilot schema, reader/transformer/sanitizer pipeline, technical preview route and controlled `legacy:migrate-content` command.
- Migrated only five articles and five pages; legacy scripts/non-allowlisted iframes are removed and Visual Composer is converted to clean HTML.
- Restored Playwright by using Codex's bundled Node runtime and validated all ten editorial previews on desktop and mobile.
- Audited all 7,704 ListingPro restaurant option rows for opening hours. No usable legacy schedule exists; no complementary hours migration was run.
- Added `legacy:audit-opening-hours` and a sanitized report with format counts, examples and the hostile time-like email anomaly.
- Added the controlled Restaurant/ListingPro pilot schema, models and read-only `legacy:migrate-restaurants` command.
- Ran the deterministic ten-restaurant dry-run and applied it twice on preproduction; no duplicate restaurant, slug or relationship was created.
- Recorded the sanitized restaurant migration report and the selected legacy IDs. No articles, pages, comments, reviews, users, advertising or AI data was migrated.
- Added automated coverage for complete and incomplete listings, multi-relations, UTF-8, status, idempotence, read-only legacy access and transaction rollback.
- Documented the Git branch strategy and SSH/Git-based preproduction deployment workflow.
- Added French deployment summary in `docs/DEPLOIEMENT.md`.
- Updated project status for partial SSH access and pending private GitHub repository setup.
- Configured local Git `origin` for the private GitHub repository and generated a dedicated preproduction GitHub deploy key.
- Created local `main` and `develop` branches; remote push is pending GitHub SSH authorization for this workstation.
- Ran the real preproduction server audit and saved the consolidated result to `docs/generated/server-audit.txt`.
- Recorded PHP 8.4/Composer extension blockers and the preproduction GitHub SSH alias status.
- Generated a dedicated Codex workstation SSH key and configured the local Git remote through the `github-tophalal-codex` alias.
- Pushed local `main` and `develop` branches to GitHub after write access was enabled.
- Re-ran the PHP 8.4/Composer audit after extension changes and confirmed required Laravel bootstrap extensions are available.
- Generated the Laravel 13 application with the official Composer `create-project` workflow on preproduction using explicit PHP 8.4.
- Added MariaDB and read-only legacy WordPress connection placeholders, `/health`, a neutral Blade homepage, PHPUnit coverage and Playwright smoke-test scaffolding.
- Added `legacy:inventory` for safe aggregate legacy WordPress inventory reports.
- Re-ran the `.htaccess` inventory and confirmed the parser matches all active rule lines in the supplied file.
- Cloned `develop` to the confirmed preproduction application path and installed Composer dependencies with explicit PHP 8.4, without changing DocumentRoot or creating `.env`.
- Updated the legacy database plan to use the existing `meyo5199_th` database through a dedicated SELECT-only user with WordPress prefix `tp_`.
- Configured preproduction `.env` server-side only, generated `APP_KEY`, verified V2 DB read/write, verified legacy SELECT-only enforcement, and ran initial Laravel migrations only on the V2 database.
- Verified preproduction Laravel with `artisan about`, `migrate:status`, `route:list` and PHPUnit under explicit PHP 8.4.
- Expanded Playwright smoke coverage for desktop/mobile, 404 and sensitive public paths.
- Validated the exposed preproduction app over HTTP and recorded the HTTPS certificate blocker.
- Validated the exposed preproduction app over HTTPS after certificate/domain setup.
- Added preproduction noindex protections through `X-Robots-Tag` and `robots.txt`.
- Ran the read-only legacy inventory against `meyo5199_th` and added inventory/analysis reports.
- Drafted the initial WordPress/ListingPro mapping, business schema proposal and limited sample migration plan.

## 2026-08-24
- Created initial Codex handoff/starter documentation.
- Added project-level agent constraints and token-efficiency rules.
- Added server audit utility.
- Added legacy `.htaccess` redirect inventory utility and source file.
- Recorded the preproduction audit and official Composer bootstrap as hard prerequisites before Laravel initialization.
# Changelog

## 2026-09-11

- Added the authenticated-claim introduction screen for guests. It reuses the Contact form card, preserves the selected claim as the intended destination through login/registration, and rechecks claimability before any claim form can be accessed.

## 2026-09-04

- Added the native V2 restaurant specialties Burger, Brunch and Grillades. They are available in directory filters, public submissions and administration; search suggestions no longer hide a specialty solely because it has no published restaurant yet.
- Added the specialty-image pipeline: normalized 1200×800 WebP sources are attached to V2 specialties and may be assigned as card-only fallback thumbnails to restaurants with no raster image.
- Removed the unused Mauricienne specialty after a V2-only relation audit confirmed zero associated restaurants.
- Replaced the Fast-food specialty source with the supplied image, normalized it through the same V2 WebP 1200×800 pipeline, and idempotently updated the 6,700 affected card-only fallback thumbnails.

## 2026-09-05

- Added lightweight city SEO controls: threshold, open/closed overrides and optional SSR editorial/SEO overrides without duplicating the city directory.

- City pages now resolve solely from published `restaurants.city_name` and `Str::slug(city_name)`. Public filters, city links and the restaurant back-office no longer use Geography associations; the address search remains unchanged.
- Preserved legacy-only city slugs through application-managed 301 rules generated at deployment, with an explicit homepage fallback only where no unique structured-city target exists. The `locations` and `restaurant_location` tables remain intact for the later removal lot.

## 2026-09-01

- Repaired only the 812 strictly verified V2 `address_line1` values that duplicated a matching historical `postcode + city` suffix. The raw address, structured postcode/city/code, GPS and geocoding/location status fields were not changed; 184 conflicting records remain untouched. The second execution corrected zero records.
- Centralized deterministic address-line parsing in `AddressLineParser`, used by consolidation, exception resolution and address suggestions. The repair command writes a persistent candidate report, refuses writes unless the expected cohort is found, processes safe ID chunks and verifies protected fields after every update.
- Following manual verification, removed only the explicit historical final postcode/city suffix from 180 additional `address_line1` values whose structured locality differed. Four malformed lines without such a visible suffix remain untouched.
- Completed 1,087 previously fully missing structured addresses from Géoplateforme using the raw historical address as query input. Existing raw addresses, GPS and qualification/status fields were preserved; 73 incomplete or imprecise provider cases remain unmodified.

## 2026-08-30

- Added a dependency-free local SVG icon set for restaurant services. All listed services now have a semantic visual marker on public restaurant cards and detail pages; the three domain-specific icons use the same 24px rounded-stroke language as the Lucide-derived set, and every icon remains paired with accessible text.

## 2026-08-29

- Added the targeted Phase 5.1 exception resolver and Filament “Adresse à traiter” filter. It processes explicit/non-contiguous IDs, preserves historical addresses and existing GPS, and records per-record reasons. Thirty-four of the 65 incomplete records were safely structured; unresolved foreign, ambiguous, empty and suspected-test records remain reviewable.
- Corrected the Phase 5 structured-address persistence path: administrative data is now written for `APPROXIMATE` records when available, `address_line1` is populated safely, and the batch is idempotent and targets only incomplete structured fields. Historical addresses and coordinates remain immutable. Added regression coverage for the O Sha-style forward/reverse street-number disagreement.
- Added the read-only Géoplateforme/BAN geocoding pilot, provider abstraction, bounded cache/rate limit, response parsing and no-write coverage. The representative 100-restaurant preproduction pilot produced no restaurant or geography changes.
- Added `data:audit-addresses`, a deterministic, read-only address/GPS audit with a test proving it does not modify V2 or legacy data. The preproduction run audited all 7,704 restaurants and produced the address/GPS report plus a 100-record sample; no geocoding, address/GPS correction, or geography change was made.

## 2026-08-27

- Audited and repaired migrated-data integrity on preproduction: restored 121 historical article and 90 page publication dates, added legacy attachment dates, retained V2 audit timestamps, and added Filament date displays for content, moderation, users, media and restaurants.
- Classified all 2,003 migrated geographic terms. Removed 32 manifest SQL-injection/fuzzing payloads that had no restaurant relationship; 1,961 valid location relationships were retained. Added idempotent reporting, future-import guards, admin validation and the geography “Sans restaurant” filter. Categories, features and editorial taxonomies had no matching anomaly.

- Completed the Filament 5 `/admin` migration: legacy `/bo` routes, controllers and Blade views are removed; settings, audit log, moderation, media, redirect, taxonomy and user modules are in the panel. Preproduction PHP suite (51 tests, 229 assertions) and Filament desktop/mobile Playwright validation pass.
- Added the secured V2 administration area, audit log and daily operational management screens.
- Added admin feature coverage for authorization, restaurant CRUD, moderation, editorial sanitization and sensitive audit filtering.
# 2026-08-30 — Phase 6A : composant d’adresse administrateur

- Ajout d’un service réutilisable de suggestions et de sélection d’adresse via l’abstraction Géoplateforme, avec cache fournisseur existant, minimum trois caractères et endpoint Laravel protégé/limité.
- Refonte de la localisation Filament : adresse historique consultable, adresse administrative structurée, qualité non éditable, carte Leaflet chargée à la demande et coordonnées protégées de la saisie brute.
- Les corrections manuelles de marqueur, les sélections et les entrées manuelles conservent la provenance, recalculent le statut de proximité et sont tracées dans l’audit existant. Les zones Geography et les doublons ne sont jamais modifiés automatiquement.
## 2026-08-31

- Restored 892 missing V2 `restaurant_media.media_asset_id` links through an idempotent, conflict-aware repair command that reads only V2 tables. No source file or legacy connection was used; O Sha’s six images and the no-op second pass were validated on preproduction.
- Ajout de l’audit de recherche web des enrichissements restaurants : nombre de recherches, requêtes et sources rejetées, exportés dans le CSV interne.
- Ajout de `restaurants:web-enrich --ids=…` pour reprendre exactement des checkpoints non continus sans sélectionner un nouveau batch.
- Reprise préproduction du lot existant de 98 restaurants : écritures limitées aux descriptions éligibles et aux horaires absents; les alertes de fermeture restent en revue humaine.
- Clôture du batch web-enrichment réservé des restaurants 172 à 271 et génération de son rapport CSV consolidé privé.
# 2026-09-02

- Refonte de la recherche publique en composant SSR réutilisable à deux champs : villes issues de `city_name`, autocomplete limité de villes/spécialités/restaurants, priorité de ville, navigation directe vers la fiche et proximité déclenchée uniquement après choix volontaire.
- Les recherches combinées conservent le moteur de filtres et la politique `noindex,follow`; une ville seule mène à la page `/restos/{slug}` correspondante.

## Unreleased

- Added the reusable SSR Quick map/editorial-city panel, backed exclusively by the persisted V2 Quick namespace and canonical INSEE city resolution. Leaflet is loaded only on token-bearing content; the public city list remains available without JavaScript.

- Corrected the restaurant-directory filter visibility regression: extras are now genuinely hidden in the first SSR paint, toggle visibly on desktop/mobile, and a selected item after position eight renders expanded immediately.

- Review e-mail confirmation now returns visitors to the relevant restaurant `#avis` anchor, with an accessible pending-verification or post-confirmation status and anchor-safe scroll positioning. The review-specific confirmation page uses precise e-mail/moderation wording and a server-derived restaurant CTA; consumed and unavailable links are handled without creating a duplicate or misleadingly implying a new confirmation.

- Formulaire public d’ajout de restaurant : à l’étape 3, le téléphone est seul sur sa ligne desktop mais garde exactement la largeur d’une colonne Site web/Instagram ; les liens Site web/Instagram puis Facebook/TikTok s’alignent sur les deux lignes suivantes.

- Le front public adopte General Sans en WOFF2 variable locale (400/500/600/700), téléchargée depuis Fontshare/Indian Type Foundry avec la licence FFL 2.0 conservée dans le dépôt. Les titres, navigation, contrôles et formulaires suivent une hiérarchie de graisses cohérente sans appel de police tiers; Filament n’est pas modifié.

- Refonte visuelle SSR de `Mon compte` : en-tête et profil métier lisibles, cartes de restaurants responsive, statuts français, actions existantes et état vide. La requête d’accès, les Policies, claims, rôles et workflows existants sont inchangés.

- Refined the claim page presentation only: balanced desktop cards, mobile stacking, a compact shared container, styled private-document selection and a separate certification control.
- Rebalanced the claim page desktop presentation only: 42/58 cards, large-screen two-column identity details, shorter explanatory text and preserved single-column tablet/mobile flow.
- Widened the claim page presentation only: 1,120 px maximum, 44/56 desktop cards with a 28 px gap, and an earlier 840 px stacked breakpoint for comfortable tablet sizing.
- Refined public restaurant-submission step five only: accessible owner/customer selection cards, conditionally presented existing manager fields and accurate contributor follow-up wording.
- Widened the public restaurant-submission desktop layout only: the shared 1,120 px shell now gives the existing form column more space while retaining the compact steps sidebar and the responsive stacked flow.

- Reworked restaurant claims: a first claim has no password, uses a private identity document and expiring e-mail confirmation, then an activation link after review; a verified restaurateur submits only certification for later restaurants.

- Finalisation V1 propriétaires : déclaration SIRET pour les nouveaux dépôts, claims existantes avec justificatif privé et validation manuelle, et demandes de suppression soumises à modération.

- Emails : le renderer transactionnel commun convertit désormais le texte simple normalisé en paragraphes HTML sûrs et en retours simples explicites ; l’aperçu Filament et le message envoyé rendent les mêmes sauts de ligne sans dépendre de `white-space`. L’espacement avant le séparateur du footer passe à 40 px supplémentaires, via le `padding` inline de la cellule de contenu.
- Emails : les CTA transactionnels retrouvent 28 px d’espacement vertical inline au-dessus du bouton, sans modifier le design validé du bouton ni l’espace avant le footer.
- Emails : les boutons envoyés utilisent désormais le pattern table/cellule avec `bgcolor`, plus fiable dans les clients de messagerie, et les cellules supérieure et inférieure du bloc principal portent un arrondi de 12 px.
- Emails : les clients Outlook utilisant le moteur Word reçoivent un bouton VML arrondi dédié ; les autres clients gardent le bouton HTML/table. Le conteneur utilise aussi un modèle de bordures séparées pour fiabiliser ses coins arrondis hors Outlook.

- Simplified the global e-mail configuration to display-name fallback, optional V2-media logo and a single three-line footer. Transactional headers now reuse the public Footer presentation text and shared design tokens; obsolete per-e-mail colour, year and secondary-footer values no longer affect rendering.

- Removed transactional-template activation controls and the obsolete `email_templates.is_active` column. Declared templates are always rendered and queued when their application event occurs.

- Added a configurable shared transactional-email layout: global identity, optional V2 media-library logo, primary colour, footer, dynamic year and supporting text are managed in `Emails > Configuration globale` and are reflected in previews and delivered HTML/text e-mails.
- Corrected literal `\\n` output caused by PHP single-quoted default bodies. New defaults use actual LF characters, the renderer safely normalises old stored bodies, and a forward migration repairs existing override rows.

- Separated the back-office SMTP configuration test from transactional delivery: `Emails > Configuration > Envoyer un e-mail de test` now sends immediately through SMTP without creating a Laravel queue job, shows a clear success or sanitised actionable failure, and logs failures without credentials. Transactional site e-mails remain queued.
- Corrected the runtime SSL option mapping to Symfony’s `smtps` SMTP scheme, verified by the back-office configuration test.
- Simplified e-mail configuration to SMTP only: removed the transport selector and obsolete primary-administrator address; the contact recipient remains configured solely in `Contact > Réglages`.
- Added o2switch-safe automatic transactional queue processing: a one-minute Cron invokes a `flock`-guarded finite worker, while queued mailables and notifications carry Laravel 13-compatible progressive retry settings.
- Cleared 26 explicitly audited obsolete preproduction jobs while retaining the active contact job; validated automatic Cron delivery end to end with an empty `failed_jobs` table and no persistent worker.

- Added the read-only `restaurants:audit-quick` command, deterministic Quick/Top-Halal matching, private raw snapshot and CSV/Markdown audit reports. The preproduction run found 198 official Quick restaurants and performed no restaurant business write.
- Added idempotent `restaurants:sync-quick` import for the audited Quick snapshot, including official GPS/hours, existing Fast-food/category features and the ARGML certification sentence.
# 2026-09-07 — Sidebar éditoriale commune

- Ajout du moteur Blade SSR commun aux Articles et Pages, avec configurations globales distinctes, overrides sparse et administration Filament.
- Sidebar activée par défaut sur les Articles et désactivée par défaut sur les Pages.
- Ajout du sommaire à ancres déterministes, des blocs éditoriaux réutilisables et du signalement contextualisé limité.
# 2026-09-13 — Refus des propositions de restaurant

- Ajout de la décision atomique de refus depuis la file Filament, avec motif facultatif, acteur/date et référence de contestation auditables.
- Les restaurants refusés restent conservés, non publics, et les notifications utilisent le renderer transactionnel, la queue et l’historique existants sans `Reply-To`.
- Le CTA de contestation réutilise Contact avec une référence opaque, sans donnée personnelle dans l’URL.
# 2026-09-13 — Workflow de signalement unifié

- Signalements restaurant/article/page reliés à la preuve d’identité des contributions, au renderer transactionnel et à l’historique d’envoi existants.
- Ajout de la file BO minimale et des quatre statuts de traitement, sans assignation ni modification automatique de contenu.
# 2026-09-14

- Remplacé le focus bleu natif des champs publics par une bordure/ring safran accessible, et réchauffé le séparateur horizontal existant du footer sans modifier boutons, liens ou surface.

- Renforcé les accents safran décoratifs partagés : séparateurs de fil d’Ariane, traits sous les titres de sidebar et sections éditoriales de villes, sans modifier les libellés, liens ou états fonctionnels.

- Étendu avec sobriété l’accent safran public aux traits éditoriaux courts, catégories d’articles, citations, sidebar et sélection de texte, sans modifier les états fonctionnels verts ni la logique métier.

- La page 404 publique adopte le shell Top Halal, un layout responsive à deux colonnes, les CTA Accueil/Annuaire et quatre repères de confiance fixes, tout en conservant HTTP 404 et `noindex,follow`.
- Les réglages ajoutent les seules personnalisations autorisées de la page 404 : illustration V2, titre et texte, avec repli vers les valeurs par défaut.
- Improved desktop UX for long editorial tables of contents: full SSR list with a 72 vh internal scroll cap, then a lightweight sticky compact state showing the current section and an accessible expand control. Short contents and mobile presentation remain unchanged.

- Refined the long desktop table-of-contents states: its initial full SSR list is now control-free and capped at 68 vh; the compact sticky state alone shows `Afficher le sommaire`, and its reopened sticky state uses a title-aligned `Réduire ↑` control.
# 2026-09-27 — Commentaires éditoriaux : fils, réponses et pagination SSR

- Pagination des commentaires par 20 fils racines SSR avec descendants complets, compteur des messages approuvés et lien de lot suivant crawlable.
- Enhancement JavaScript léger pour ajouter le lot SSR sans rechargement, sans dépendance supplémentaire.
- Réponses inline, limitées à deux niveaux visuels, avec validation serveur stricte du parent et réemploi intégral de l’identité/vérification/modération existante.
- Canonical des URLs `comments_page` maintenue sur l’URL éditoriale principale.

# 2026-09-27 — Annuaire restaurants : passe UX ciblée

- L’annuaire démarre sans filtre Paris implicite, tout en conservant les suggestions et la géolocalisation volontaire ; l’accueil garde son raccourci Paris explicite.
- Les résultats sont désormais déterministes du plus récemment publié/ajouté au plus ancien ; la sidebar est exclusivement dédiée aux spécialités/services, repliable sur desktop et disponible dans un drawer accessible sur mobile.
- Compteur français, liens de cartes, pagination et états clavier affinés sans toucher aux routes, canonicals, noindex, facettes ou fallbacks média.

# 2026-09-28 — Recherche publique des communes

- L’autocomplete partagé recherche désormais toutes les communes officielles locales par code INSEE, avec tolérance aux accents et séparateurs simples.
- Les communes sans restaurant ouvrent un résultat `noindex,follow` à zéro résultat ; les textes non résolus et les modifications manuelles ne peuvent plus reprendre Paris silencieusement.
- Tous les listings publics hors proximité sont désormais classés par date canonique de publication, y compris les pages géographiques et de taxonomie.

# 2026-09-28 — État de recherche restaurant persistant

- Normalisation commune de l’état : ville INSEE et proximité GPS exclusives, spécialités/services/texte/pagination conservent la localisation active.
- Les filtres SSR retransmettent les coordonnées GPS ; le changement explicite de ville désactive les coordonnées précédentes et « Autour de moi » retire le code ville.
- Les landings ville réutilisent le moteur SSR de recherche/filtres tout en conservant leur SEO ; une combinaison filtrée retourne au répertoire `noindex,follow`.

# 2026-09-28 — Rayon réel et formulaire de recherche unifié

- « Autour de moi » limite désormais réellement les résultats à 30 km côté serveur, après boîte englobante et avant tri exact par distance ; aucun fallback hors rayon n’est appliqué.
- Le moteur principal synchronise les spécialités/services cochés avant soumission. Sur desktop, les cases appliquent immédiatement la recherche SSR ; le drawer mobile conserve une validation groupée accessible.

# 2026-09-28 — Autocomplete de spécialité sans double contrainte

- Une suggestion de spécialité active désormais uniquement `categories[]` : son libellé reste affichable dans le champ, sans devenir simultanément une recherche texte `q`.
- Une saisie libre conserve `q` sans inventer de spécialité ; toute retouche après une sélection annule précisément la spécialité automatique, sans effacer les filtres de sidebar choisis volontairement.

# 2026-09-28

- Added audited Article and Page trash flows with restore, force-delete and SEO-aware 301/302/404/410 behavior.
- Extended terminal redirect handling so 404 and 410 produce real error responses without destinations.
# 2026-10-03 — Icônes de partage de la sidebar éditoriale

- Remplacé les glyphes de partage Facebook, X et e-mail par leurs SVG inline locaux, avec couleurs de marque, état survol/focus inversé et focus clavier visible, sans modifier les destinations ni leur encodage.
- Uniformisé ensuite les trois actions dans des pastilles pleines de 40 px : monogramme Facebook sans cercle interne, X réduit et enveloppe renforcée.

# 2026-10-12 — Préparation production : headers et audits P1

- Ajout d'un middleware de headers de sécurité : CSP adaptée au public/à l'administration, `nosniff`, politique de referrer stricte et permissions navigateur réduites. HSTS est réservé à l'environnement Laravel `production` servi en HTTPS.
- Ajout de la couverture PHP des headers et validation navigateur préproduction sans erreur console/page sur les pages publiques représentatives.
- Remplacement de deux liens internes absolus de préproduction dans la page publiée `quick-hallal` par des chemins relatifs ; audit final des sources applicatives et données éditoriales concernées documenté.
- Ajout du rapport de clôture P1 avec état OPcache, candidats de nettoyage en lecture seule et métriques navigateur mesurées (sans score Lighthouse inventé).

# 2026-10-12 — Nettoyage des données de test préproduction

- Suppression transactionnelle, après audit, de 62 dépôts techniques `example.invalid`, de leurs 62 restaurants V2 non publiés et de leurs dépendances directes strictement techniques. Aucun utilisateur, claim, asset média partagé, donnée legacy ou donnée métier ambiguë n'a été supprimé.

# 2026-10-12 — Initialisation contrôlée de la BDD production V2

- Copie complète et validée de la seule BDD V2 préproduction vers la cible production initialement vide, après double confirmation explicite. Le dump ne contient pas de sélection de base source ; contrôles de schéma, compteurs, relations, médias et preview HTTPS conformes. Les jobs restent vides et le mail/worker/Cron production restent neutralisés avant cutover.
