# Top-Halal V2 — Status

## 2026-12-11 — POC de veille éditoriale OpenAI déployé en préproduction

Le POC `editorial:watch` est déployé par la révision `624fd24` comme commande Artisan CLI sans mutation métier, via le contrat `EditorialWatchProvider` et l’adaptateur OpenAI Responses API/web search. Il force la recherche, borne appels/tokens/timeout, n’accepte que les sources réellement retournées par l’API, exige deux domaines indépendants pour retenir un sujet et écrit uniquement des rapports JSON/Markdown privés sous `storage/app/editorial-watch/`. Les 9 tests Feature ciblés (24 assertions) et la gate complète préproduction (45 Playwright pass, 1 skip) sont verts avec le snapshot `6deeca1c-89fb-4303-b5b9-ebbb6a41cfaa`.

La clé `OPENAI_API_KEY` est absente de préproduction : la commande échoue donc proprement sans appel sortant. Le seul blocage restant est la saisie de cette clé dans `/home/meyo5199/top-halal-v2/.env` côté serveur (permissions 600), suivie de `php artisan config:cache` et d’une exécution réelle `editorial:watch --dry-run --max-cost=1`. Aucun cron, route publique, UI, génération d’article ou publication n’a été ajouté.

## 2026-12-07 — P0 URLs `/index.php` corrigé et validé en préproduction

La révision préproduction `65fd63a` supprime la seconde racine indexable : Apache normalise les requêtes clientes GET/HEAD explicites vers le front controller avec `THE_REQUEST`, Laravel couvre les contournements avant les redirects historiques et refuse les méthodes non sûres par 404 sans redirection. `www.top-halal.fr` est aussi ramené vers l’hôte production canonique. La gate HTTP réelle a d’abord reproduit le `200` parasite, puis passe après déploiement sur 14 familles et 8 414 URLs de sitemap ; elle signale explicitement, sans les corriger, les variantes P1/P2 encodées, de casse, de slash et de pagination. Les 7 tests Feature ciblés, le scénario Playwright P0 desktop/mobile, le parcours BO en lecture seule avec le compte de test, le crawl comparatif (30 URLs propres de chaque seed) et la gate complète (45 passes, 1 skip) sont verts avec le snapshot `780ca8e2-3915-4207-82fc-f7b2a1efd6d6`.

La production est volontairement inchangée sur `9df5185`. Sa promotion devra partir de ce SHA détaché et cherry-pick uniquement `ae34867` puis `65fd63a`, jamais fusionner `develop` en bloc ; elle requiert une autorisation explicite distincte.

## 2026-11-30 — Icône du site unique validée en préproduction

La section Système > Réglages > Icône du site ne présente que l’aperçu actif et l’action « Changer l’icône ». Pour l’essai préproduction, le head public ne déclare qu’un favicon d’onglet : le PNG 512 px stable `site-icon.png`. Au déploiement, les six fichiers publics existants restent strictement inchangés et leur référence persistante est idempotente. Seul l’enregistrement ultérieur d’un PNG 512 × 512 valide conserve ce fichier source puis génère et active ensemble les PNG 16/32/180/192 et l’ICO 16/32/48. L’accueil déclare également `site-icon.png`, URL stable du PNG 512 px destinée notamment à Google. Les cinq tests Feature ciblés passent (42 assertions); les six SHA-256 HTTP ont été comparés au pack actif et les trois pages publiques de référence déclarent les trois icônes attendues. Aucun import BO n’a été réalisé en préproduction.

## 2026-11-30 — Simplification BO Favicons remplacée

Les six fichiers actifs doivent être initialisés dans le disque persistant par la commande favicons:sync-ico sans modification d’octets, afin qu’un futur déploiement ne rétablisse pas des fichiers du dépôt sur un remplacement BO. La section Système > Réglages > Favicons devient un aperçu compact, un détail replié et une modale d’import multi-fichier identifiée par contenu/dimensions. Les SHA-256 publics avant/après doivent rester identiques pour cette mise en place initiale; la recette BO doit se terminer sans import pour conserver les six actifs.

## 2026-11-30 — Pack favicon original rétabli en préproduction

Les six fichiers fournis par le propriétaire sont de nouveau les fichiers actifs, sans transformation : ICO, PNG 16/32, Apple Touch et Android 192/512. Le réglage persistant favicons était absent, donc aucune surcouche BO n’était active; la synchronisation du fichier ICO public utilise désormais le fichier original. Les scripts de génération et de comparaison de variantes créées pendant la correction précédente ont été retirés. La vérification HTTP compare les SHA-256 des réponses aux fichiers source et le contrôle Firefox profil vierge reste dépendant de l’automatisation de navigateur disponible.

## 2026-11-30 — Correction de netteté favicon livrée en préproduction

Les PNG d’onglet et l’ICO actif utilisent le nouveau motif simplifié. Les URLs versionnées du head référencent les PNG actifs; le manifeste Android reste inchangé. Sur cet hébergement, Apache sert directement l’extension ICO : le réglage favicon synchronise donc aussi le fichier public à chaque sauvegarde ou retour au pack, et la commande favicons:sync-ico est exécutée à chaque déploiement pour préserver un override persistant. Les tests Feature ciblés sont verts (4 tests, 32 assertions). Le contrôle Firefox dans un profil vierge reste à effectuer : l’automatisation de la fenêtre Firefox est actuellement bloquée par la politique d’URL de l’environnement; le test Playwright Filament reste aussi non exécuté faute de runtime Node disponible.

## 2026-11-30 — Favicons : intégration en cours de validation préproduction

La correction de lisibilité des onglets remplace seulement les variantes de base 16/32 px et les entrées 16/32/48 de l’ICO. L’ancien emblème détaillé réduisait ses filets et losanges à des pixels flous; le nouveau motif est construit directement à sa taille finale avec étoile vert foncé, contour or continu et minaret ivoire élargi. Les Apple Touch et Android restent inchangés. La validation préproduction doit confirmer les URLs versionnées et le choix réel de Firefox dans un profil vierge lorsque disponible.

Le pack officiel de six icônes est désormais livré avec l’application. Le shell Blade partagé déclare les deux PNG d’onglet, Apple Touch et le manifeste minimal; le service centralisé sert aussi l’ICO actif à /favicon.ico, y compris après remplacement BO malgré le fichier fallback déployé. La section Système > Réglages > Favicons permet un remplacement indépendant, une prévisualisation, un retour sélectif au pack et contrôle contenu, format, dimensions et poids avant sauvegarde. La validation préproduction doit encore utiliser exclusivement le compte administrateur de test, remettre ensuite les six icônes officielles, et rester hors production.

## 2026-11-26 — Audit public d’ajout restaurant : correction préproduction en cours de validation

L’audit production en lecture seule a retrouvé cinq propositions du même déposant, toutes confirmées puis publiées une fois ; les cinq vérifications sont des liens distincts, chacun rattaché à une proposition, et non des réémissions. Le parcours public ne demande pas de nom : le compte créé après preuve e-mail a donc un nom vide par contrat. La correction préproduction ajoute l’affichage BO de l’e-mail comme libellé de secours et un jeton UUID idempotent par rendu de formulaire afin qu’une reprise identique après réponse perdue ne crée ni deuxième fiche ni e-mail. Les tentatives ultérieures signalées en 504 ne laissent aucune écriture retrouvable dans les données disponibles ; les noms ou heures restent nécessaires pour les identifier historiquement.

## 2026-11-02 — Protection anti-spam des contributions en préproduction

Les avis, commentaires et signalements anonymes partagent maintenant un délai GET/POST signé, le honeypot existant, des limites IP/e-mail à clés HMAC et une empreinte unique atomique de vérification pending. Un POST initial répété ne crée ni nouvelle vérification, ni contribution, ni Delivery Log, ni job, ni e-mail ; le renvoi explicite d’un lien expiré reste distinct. La recette SMTP contrôlée préproduction a créé une seule vérification et un seul e-mail `sent`, effectivement reçu dans la Maildir de recette; queue et `failed_jobs` sont vides. La production reste inchangée en attente d’autorisation distincte.

## 2026-10-29 — Correctif anti-spam Contact validé en préproduction

L’audit production en lecture seule a relevé 92 messages Contact le 29 octobre, sur 15 empreintes IP historiques récentes ; la vague a déjà produit 108 notifications administrateur et 108 confirmations marquées `sent` sur les quatorze derniers jours, sans job en attente au moment du contrôle. Les valeurs répétées sont des messages de quatre caractères, mais aucun contenu ou e-mail n’est reporté. La protection existante ne contrôlait que le honeypot et une limite 5/h sur la paire e-mail/IP, sans jeton GET/POST ni déduplication atomique. Le correctif COMPLET ajoute ces couches avant persistance/queue. La recette finale utilise exclusivement `PREPROD_CONTACT_TEST_EMAIL` : deux soumissions navigateur légitimes ont créé deux messages, deux notifications administrateur et deux confirmations, tous les Delivery Logs sont `sent`, et les deux confirmations sont présentes dans le Maildir de la boîte de recette. Les tests PHP ciblés, le parcours navigateur desktop/mobile et la gate complète avec snapshot sont verts. Les huit jobs de reprise obsolètes des précédents essais, tous rattachés à des confirmations de recette déjà `expired`, ont été retirés après audit ; aucun message Contact ni Delivery Log n’a été supprimé. Aucune donnée spam production n’a été modifiée.

## 2026-10-18 — Activation GA4 en production

La révision GA4 validée en préproduction a été promue sur `main`, puis activée exclusivement via les réglages production existants. Les états unknown et denied n’émettent aucune requête Google, global ou cookie Analytics. Après consentement, le seul `page_view` explicite est transmis par `gtag.js` et `g/collect`, avec un hostname de production et une URL réduite au chemin ; les cookies `_ga` restent `SameSite=Lax`, `Secure`, `/` et 183 jours. Les cinq familles publiques et le retrait de consentement ont été contrôlés. La confirmation Temps réel/DebugView reste à effectuer manuellement depuis une session Google Analytics authentifiée ; aucun mode debug permanent n’a été ajouté.

## 2026-10-17 — Validation finale GA4 préproduction

Après désactivation manuelle des Mesures améliorées par le propriétaire de la propriété, la recette réseau ne reçoit plus que le `page_view` explicite : aucun `view_search_results`, scroll, clic sortant, téléchargement ou formulaire automatique, y compris sur les URLs à query string. `page_location` et `page_referrer` restent réduits à `origin + pathname`. Le paramètre officiel `cookie_flags: 'SameSite=Lax;Secure'` a été ajouté au seul `config` GA4 ; Chromium confirme maintenant `_ga` et `_ga_<suffixe de propriété>` avec `.top-halal.fr`, `/`, `SameSite=Lax`, `Secure` et 183 jours. Les parcours unknown, denied, granted, retrait et ré-acceptation, ainsi que les cinq familles publiques, sont validés ; un seul `page_view` est transmis par document SSR. Le transport répond `200` pour `gtag.js` et `204` pour `g/collect`. La propriété reste désactivée/sans ID en préproduction après la recette. La révision est prête à être promue, mais l’activation production exige toujours une autorisation explicite et la saisie BO de la configuration hors Git.

## 2026-10-17 — Validation préproduction de la propriété GA4

La propriété GA4 réelle a été activée temporairement en préproduction, puis les réglages ont été rendus à l’état initial désactivé/sans ID. Après consentement, `gtag.js` répond 200 et la collecte GA4 répond 204 ; la page d’accueil produit un `page_view` dont `page_location` est réduit à l’origine et au chemin. Aucun appel, global ou cookie Analytics n’est observé en état unknown ou denied. Les cookies GA réels `_ga` et `_ga_<suffixe de propriété>` utilisent le domaine `.top-halal.fr`, le chemin `/`, `SameSite=Lax`, 183 jours ; Chromium les expose sans attribut Secure. Réserve bloquante pour la production : l’Enhanced Measurement de la propriété émet automatiquement `view_search_results` sur une recherche et transmet son URL complète avec query string. Ce réglage de propriété n’a pas été modifié ; aucune activation production ne doit intervenir avant décision explicite sur cette collecte.

## 2026-10-17 — Loader GA4 direct après opt-in

Le loader GA4 public direct est conditionnel à la configuration BO valide et au consentement `granted`. Il attend la fin du chargement puis une période idle, ne crée aucune primitive Google avant cette condition, configure Consent Mode v2 pour Analytics seul, et envoie un unique `page_view` explicite sans query string ni fragment. Les cookies GA4 sont limités à 183 jours ; le retrait nettoie les cookies accessibles et recharge sans tag. La CSP publique autorise uniquement les sources Analytics sans Ads nécessaires à `gtag.js` et à la collecte. Ce changement est COMPLET ; la validation comprend les tests ciblés, build, contrôles navigateur préproduction et gate complète avec snapshot.

## 2026-10-17 — Consentement Analytics first-party

Lorsque les réglages GA4 sont valides et activés, le shell Blade public rend désormais un bandeau SSR compact en bas de viewport et un accès footer « Gérer les cookies ». Le choix versionné `top_halal_analytics_consent_v1` est exclusivement first-party (`granted` ou `denied`), 183 jours, `Path=/`, `SameSite=Lax` et `Secure` en HTTPS ; son état est réversible dans un dialogue natif accessible. Aucun choix ne crée de requête/script/cookie Google, Measurement ID public, `dataLayer`, événement ou modification CSP : le futur chargeur GA4 devra écouter la primitive Vite et ne s’exécuter qu’après `granted`. Le changement est FAST ; la validation couvre les tests PHP ciblés, build Vite et parcours Playwright préproduction desktop/mobile avec restauration des réglages initiaux.

## 2026-10-16 — Préparation BO de Google Analytics 4

La page Filament « Réglages » comporte désormais la configuration non secrète GA4 : activation désactivée par défaut et ID de mesure validé/normalisé. Le service `AnalyticsSettings` centralise une lecture mise en cache et invalidée avec les clés `settings`; aucune migration n’est requise. Cette étape reste strictement sans effet public : ni script ou requête Google, ni cookie Analytics, ni Measurement ID dans le HTML, ni changement Vite ou CSP. Les cinq scénarios PHP ciblés et la recette Playwright préproduction (ID fictif, sauvegarde/relecture/modification/désactivation, puis contrôle public) sont verts ; le test restaure l’état initial. Le consentement et le chargement frontend restent à réaliser séparément.

## 2026-10-15 — Quick : clôture de la résolution géographique

Les neuf derniers Quick ont reçu leur `city_code` après validation humaine dans
le fichier de revue manuel : les 54 rattachements déterministes précédents et
ces 9 décisions traitent désormais les 63/63 fiches initialement non résolues.
Seule `restaurants.city_code` a été mise à jour ; adresse, ville textuelle,
code postal, coordonnées, slug et URL sont inchangés. Le préflight a validé les
9 IDs, noms/slugs et communes INSEE, puis la transaction a contrôlé qu'aucune
autre colonne de restaurant ne différait. `geography:audit-breadcrumbs` est
sans erreur et sans restaurant exclu ; les tests ciblés et la gate COMPLETE
préproduction avec snapshot `4172b552-566f-497e-b208-810e92df6052` sont verts.

## 2026-10-14 — Quick : complétion bornée des codes INSEE

Sur 63 Quick audités, 54 `city_code` ont été complétés transactionnellement
depuis `commune_references`, par nom normalisé et département du code postal.
Neuf fiches restent volontairement sans code : quatre exclusions manuelles et
cinq sans correspondance locale certaine. Seule la colonne `city_code` a été
écrite ; adresse, ville textuelle, coordonnées, slug et URL sont inchangés.
Le faux blocage initial venait de l’opérateur PHP `+`, qui conservait la valeur
`null` proposée ; `array_merge` corrige ce comportement. L’audit géographique
final est sans erreur et la gate COMPLETE est validée.

## 2026-10-14 — Alignement du maillage « Villes aux alentours »

Le bloc SSR de villes proches des pages ville réutilise désormais le conteneur
public et ses gouttières responsive. Le calcul géographique, les liens et le
maillage restent inchangés.

## 2026-10-14 — Validation proportionnée MICRO / FAST / COMPLET

Le projet adopte formellement les niveaux MICRO, FAST et COMPLET. La profondeur de validation dépend désormais du risque et du rayon d’impact du changement effectif, jamais du seul nombre de lignes : MICRO emploie des contrôles ciblés, FAST des tests ciblés avec gate complète conditionnelle, et COMPLET conserve snapshot pré-déploiement et gate complète obligatoires.

## 2026-10-13 — Audit des villes non résolues

L’audit V2 strictement en lecture seule des 63 fiches exclues des breadcrumbs
géographiques conclut à 59 `city_code` absents et 4 libellés manifestement non
municipaux (quartier, adresse postale ou laboratoire). Aucun code invalide,
cas étranger, donnée structurelle incomplète ni bug du resolver n’a été
observé. Les recommandations restent manuelles : aucun code ni champ de fiche
n’a été modifié. Les rapports détaillés Markdown et CSV sont versionnés dans
`docs/generated/`.

## 2026-10-13 — Fil d’Ariane géographique résolu par identité administrative

Les fil d’Ariane publics des fiches, villes, départements, régions et facettes
ouvertes sont maintenant construits par un service unique à partir du code INSEE
de la ville et des codes administratifs région/département. Le HTML et le
`BreadcrumbList` JSON-LD consomment exactement cette même structure. Les
homonymies ville/département/région disposent d’URLs qualifiées stables, sans
altérer le cas territorial partagé de Paris. La commande de lecture seule
`geography:audit-breadcrumbs` couvre toutes les surfaces indexables : sur
préproduction elle ne signale aucune divergence et isole 63 fiches publiées
sans ville résolue, donc sans niveau géographique à afficher.

## 2026-10-13 — Liens de soumission en nofollow

Tous les liens publics vers `/ajouter-un-restaurant`, y compris les liens de
navigation configurables et leur forme absolue canonique, rendent désormais
`rel="nofollow"`. Les liens ouvrant une nouvelle fenêtre conservent aussi
`noopener noreferrer`.

## 2026-10-13 — SEO des collections paginées

Les collections publiques déjà indexables (annuaire, guide, taxonomies géographiques/de spécialité/de service et facettes SEO ouvertes) distinguent désormais chaque page de pagination : page 1 a une canonical propre, les pages suivantes sont `index,follow` et ont une canonical auto-référente limitée à `?page=N`. La règle est centralisée dans `PublicPaginationSeo`; les paramètres de tracking et les filtres/recherches restent exclus des canonicals. Les surfaces délibérément `noindex,follow` ne sont jamais ouvertes par la pagination. Le sitemap n’est pas modifié.

## 2026-10-13 — Préproduction : partage social et exclusions robots

Les boutons de partage éditoriaux communs aux Articles et Pages ajoutent
désormais `nofollow` sans retirer `noopener noreferrer`; X ouvre directement
son endpoint de partage. Le robots de production est couvert par les tests
pour `/login`, `/forgot-password` et tout paramètre `near_me`, tout en
conservant la règle claim et sans réintroduire de directive sitemap. Sur
préproduction, `Disallow: /`, `X-Robots-Tag: noindex, nofollow`, le sitemap,
les tests PHP ciblés et l’E2E desktop/mobile sont validés. Aucune promotion
production n’a été effectuée.

## 2026-10-13 — Robots : claims exclus du crawl, sitemap indépendant

Le rendu applicatif de `robots.txt` de production conserve `Allow: /`, ajoute
`Disallow: */claim` pour les parcours publics de revendication et ne déclare
plus de sitemap. La route `/sitemap.xml` reste publique et indépendante de
cette déclaration. La préproduction conserve son `Disallow: /` et rend aussi
explicitement `X-Robots-Tag: noindex, nofollow` sur tous ses environnements
non-production. La validation préproduction (tests ciblés, robots/sitemap/headers
réels et gate de régression) est validée; aucune promotion vers `main` n’a été
effectuée.

## 2026-10-13 — Production V2 opérationnelle

Le cutover est suivi de l'activation validée du SMTP, du scheduler, du worker
Cron fini et de la purge quotidienne des historiques. Le sous-domaine
`prod-preview.top-halal.fr` redirige en permanence vers le domaine canonique;
`dev.top-halal.fr` reste la préproduction protégée. Un e-mail transactionnel
technique contrôlé a traversé la queue et est conservé comme trace `sent` dans
l'historique, sans création de donnée métier.

## 2026-10-13 — Préparation finale au cutover V2

La release V2 est figée après contrôle du checkout, de la BDD, du storage, des
assets et de la preview production. Une sauvegarde logique BDD vérifiée et une
archive storage privée vérifiée ont été créées hors du webroot. La queue et les
échecs sont vides; SMTP, Cron et worker restent volontairement inactifs. Le
script worker Cron résout désormais le chemin de l'application depuis son
propre emplacement, ce qui le rend sûr pour l'instance production. Le
DocumentRoot final reste une action manuelle du propriétaire; aucun cutover
n'a été effectué.

## 2026-10-13 — Runtime Filament de la preview production réparé

La recette BO de `prod-preview.top-halal.fr` a identifié trois causes
indépendantes : les 37 assets vendor Filament (CSS, JavaScript et polices)
étaient absents du checkout production car `filament:assets` n'avait pas été
exécuté ; la CSP empêchait Alpine d'évaluer les expressions requises par
Filament 5 ; et quatre libellés français manquaient dans la distribution
Filament installée. Le déploiement rend désormais `filament:assets`
obligatoire après Composer. La compatibilité CSP (`unsafe-eval`, avatar
Filament) reste strictement bornée à `/admin`; le front public ne reçoit pas
ces exceptions. Les surcharges de traduction de l'application ne couvrent que
les clés françaises absentes. Login, navigation BO, logout et relogin ont été
validés avec le seul compte de test dédié, sans mutation métier.

## 2026-10-12 — Recette de la preview production

La preview HTTPS `prod-preview.top-halal.fr` a été contrôlée sur le checkout
production `3e59c6b`. Les sentinelles publiques Playwright (45 réussites, une
exclusion attendue), les parcours géographiques, les relations/médias et les
compteurs de la BDD de production sont conformes; `robots.txt` et
`X-Robots-Tag` maintiennent l'instance en `noindex,nofollow`, les e-mails sont
neutralisés et Cron/worker restent désactivés. Les mesures navigateur mobile à
contexte frais donnent un LCP de 472–684 ms et un CLS nul sur les cinq pages
représentatives testées. Réserve à lever avant le cutover : le formulaire
Filament de connexion admin ne déclenche pas de requête Livewire dans le
navigateur automatisé avec le compte dédié; aucun compte ni donnée métier n'a
été modifié pendant ce diagnostic.

## 2026-10-12 — Copie contrôlée de la BDD V2 vers production

Après les deux confirmations explicites du propriétaire, la BDD V2 préproduction a été copiée vers la BDD production vide avec un dump transactionnel sans `--databases`, empêchant toute instruction `USE` vers la source. Les 54 tables, 71 migrations et compteurs métier sont identiques ; la vérification dynamique ne relève aucune relation ou média manquant. Les fichiers client temporaires ont été supprimés, les dumps source et cible-vide restent privés (`600`), et la preview production fonctionne en HTTPS avec e-mails neutralisés, Cron/worker désactivés et `noindex,nofollow`.

## 2026-10-12 — Nettoyage contrôlé des dépôts techniques

Après audit relationnel, 62 soumissions `example.invalid` purement techniques et leurs 62 restaurants `pending` non legacy ont été supprimés de la seule préproduction. La transaction a aussi retiré 434 horaires, 34 relations catégorie, 34 relations service, 62 liens média et 88 journaux e-mail de test. Aucun compte, claim, asset média, avis, demande de retrait, enrichissement ou donnée legacy n'était lié ; l'unique asset partagé reste conservé. Les contrôles post-opération confirment zéro soumission/adresse/journal `example.invalid` et zéro orphelin sur les relations contrôlées.

## 2026-10-12 — Clôture P1 préparation production

Headers de sécurité applicatifs testés, audit OPcache, audit read-only des données de test, mesures navigateur représentatives et audit des fuites `dev.top-halal.fr` sont consignés dans `docs/generated/production-preparation-p1-2026-10-12.md`. Aucun métier n'a été supprimé : 62 soumissions `example.invalid` sont seulement qualifiées candidates. Les deux liens internes absolus de préproduction trouvés dans `quick-hallal` ont été remplacés par des chemins relatifs. OPcache reste à vérifier/activer par l'hébergement pour le SAPI web PHP 8.4 avant une vraie production.

## 2026-10-12 — Traçabilité Git de la préproduction rétablie

Le checkout préproduction validé `b7d4661` contenait 35 commits de plus que
`origin/develop`. L'audit a établi qu'il s'agissait de 31 merges successifs de
la branche distante et de quatre commits Top-Halal (médias éditoriaux et footer),
sans secret, artefact sensible, blob volumineux ni différence d'arbre finale
avec la branche distante. La branche préproduction a été poussée normalement
en fast-forward vers GitHub, puis relue depuis `origin/develop`; les deux refs
pointent désormais le même commit. La gate complète post-synchronisation avec
snapshot est verte. Règle durable : une préproduction candidate à la production
ne doit jamais contenir de commit absent de `origin/develop` ; le flux obligatoire
est commit local, push GitHub, puis pull/déploiement préproduction.

## 2026-10-04 — Piles stables Hero / recherche / restaurants de l’accueil

Le correctif précédent faisait monter le Hero entier via `:focus-within`. Son `isolation:isolate` en faisait alors une pile atomique face à la carte restaurants, ce qui rendait l’affichage dépendant du focus et pouvait laisser une suggestion ou la carte blanche au mauvais niveau. Le Hero et la carte partagent désormais un contexte local unique : le décor/fond reste sous la carte, la carte conserve son léger chevauchement au repos, et le contenu de recherche (dont les deux menus) reste au-dessus sans changement de pile au focus. Les deux menus se ferment aussi mutuellement et à la sortie pointeur ; aucune dimension ni marge n’est modifiée.

## 2026-10-03 — Chevauchement Hero / restaurants de l’accueil

Le Hero avait reçu un `z-index: 1` global au commit `64442ed` pour laisser passer les suggestions de recherche au-dessus de la première section. Comme celle-ci remonte volontairement avec une marge négative, le fond du Hero recouvrait aussi son haut et tronquait « À découvrir ». Cette première correction a été remplacée le 2026-10-04 par une pile locale stable, sans élévation conditionnelle du Hero.

## 2026-10-03 — Demande de suppression après archivage

Une fiche archivée après acceptation d’une demande affiche désormais l’état terminal « Fiche supprimée » dans Mon compte, au lieu de réactiver le lien de demande. Les accès directs GET et POST sont également refusés sans créer de nouvelle demande ; la vérification transactionnelle protège enfin la course entre l’affichage et l’envoi. Les 15 scénarios PHP ciblés (91 assertions) passent dans un worktree préproduction isolé sous PHP 8.4.

## 2026-10-03 — Footer public au bas des viewports courts

Le shell Blade public est une colonne Flexbox avec `100vh` puis `100dvh` : `main` absorbe seulement l’espace libre, et le footer ne rétrécit pas. Les contenus longs conservent leur flux normal, sans hauteur forcée, JavaScript, positionnement fixe/absolu ni modification de `/admin` ou des e-mails. La gate Playwright vérifie la connexion courte sur desktop et les sentinelles fiche restaurant/article sur desktop et mobile.

## 2026-10-03 — Identité des dépôts de restaurant authentifiés

À l’étape 5, une session authentifiée remplace le champ e-mail éditable par l’adresse non modifiable du compte et une brève indication de suivi. Le serveur exclut toute adresse fournie par POST, utilise exclusivement l’e-mail et le `user_id` de session, rattache chaque nouveau dépôt au même compte et ne crée ni utilisateur, ni activation, ni claim pour un simple déposant. La soumission passe directement à `pending_admin_review` et ne déclenche aucun e-mail au déposant déjà authentifié (ni vérification, ni confirmation, ni activation) ; seule l’alerte de revue opérationnelle reste envoyée. Les visiteurs, l’ownership déclaré et le cycle publication/refus existants restent inchangés.

## 2026-10-03 — Icônes du bloc Partager éditorial

Le bloc Partager partagé par les Articles et Pages conserve strictement ses destinations Facebook, X et e-mail, ainsi que l’encodage de l’URL et du titre. Ses boutons SSR de 40 px sont des pastilles pleines homogènes : monogramme Facebook sans cercle interne, X réduit, enveloppe renforcée, micro-translation au survol et contour clavier visible.

## 2026-10-02 — Chevron mobile sans séparateur vertical

Le bouton de sous-menu mobile conserve sa zone tactile, son focus et son comportement, mais n’a plus de bordure gauche : les parents liés comme Restaurants et Blog affichent seulement leur libellé et leur chevron. Les parents sans URL utilisent désormais la même colonne tactile de 44 px afin que leur chevron reste exactement aligné. La sentinelle Playwright contrôle les états normal, survol, focus et ouvert à 320, 390 et 430 px.

## 2026-10-02 — Indicateur générique des sous-menus

Chaque parent dont l’arbre public contient au moins un enfant visible rend maintenant un chevron, sur desktop comme mobile. Le markup ne dépend d’aucun libellé : l’arbre déjà filtré par surface (desktop/mobile) reste l’unique source de vérité. Les parents sans URL, notamment Vie Pratique, affichent l’indicateur dans leur contrôle existant ; les parents liés conservent leur lien et leur déclencheur indépendant. Les tests couvrent le parent visible, le parent sans enfant, les enfants masqués et Vie Pratique.

## 2026-10-02 — Panneau de navigation mobile compact

La navigation mobile garde les entrées administrables et leurs vrais liens SSR : un parent lié conserve sa destination à gauche, tandis qu’un bouton chevron distinct déplie ses enfants. Le panneau blanc est superposé sous un header sticky, protège le contenu avec un backdrop léger, limite sa hauteur au viewport et défile en interne. Hamburger/X, `aria-expanded`, libellés accessibles, focus, Escape, verrouillage du défilement de fond et fermeture après activation d’un lien sont gérés par un JavaScript local sans dépendance ; le desktop reste inchangé. Les sentinelles couvrent l’ouverture, sous-menu, destinations parent/enfant, fermeture exclusive et absence d’erreurs navigateur.

## 2026-10-02 — Autocomplete public au-dessus du hero

Le menu partagé Localisation / Spécialité ou restaurant n’est plus découpé par le hero de l’accueil : le clipping est réservé à une couche décorative, tandis que la recherche utilise un contexte d’empilement local au-dessus de la section suivante. Le composant et les flux de recherche restent inchangés ; la sentinelle Playwright vérifie qu’une suggestion située sous la limite du hero reçoit effectivement le clic.

## 2026-09-30 — Images ajoutées dans l’éditeur éditorial

L’image ajoutée à la Page Quick halal utilisait le stockage public générique de Filament, dont l’URL répondait 403 en préproduction. Les Articles et Pages envoient désormais les JPEG/PNG/WebP (10 Mo) vers le pipeline média V2 : URL versionnée par checksum, original contrôlé et variantes locales. Le BO convertit les `data-id` générés par RichEditor en `src` V2 pour l’aperçu, puis le rendu SSR retire l’identifiant interne et conserve cette URL publique. Chaque média inséré est lié à `content_media` lors de la sauvegarde.

## 2026-09-30 — FAQ éditoriale SSR réutilisable et rythme des H2

Le contenu éditorial commun Articles/Pages distingue désormais les H2 principaux par un espacement vertical ciblé, sans affecter sidebar, cartes, formulaires ni composants. Le token `[faq]` rend une FAQ SSR compacte avec `<details>/<summary>`, support clavier et sans JavaScript ; les réponses restent le contenu éditorial source, passent par le sanitizer et alimentent le seul `FAQPage` JSON-LD. La Page Quick halal emploie ce mécanisme avec ses sept couples question/réponse existants.

## 2026-09-30 — Carte dynamique Quick dans la page éditoriale

Le moteur SSR éditorial reconnaît désormais `[quick_restaurants_map]`. Il réutilise Leaflet, les tuiles et les contrôles de zoom existants, et ne charge son module que sur les contenus qui portent ce token. Les 198 Quick V2 sont sélectionnés par leur namespace persistant issu de la synchronisation, jamais par une recherche sur le nom ; seuls les publiés non supprimés apparaissent. Le marqueur vert provisoire est remplacé par l’asset Quick Halal local, transparent et optimisé, chargé via Vite avec une ancre sur sa pointe. La liste « Principales villes » est SSR, limitée à cinq entrées, agrège les communes via le resolver INSEE existant (arrondissements de Paris/Lyon/Marseille inclus) et mène désormais à l’annuaire existant déjà filtré `q=Quick` + `city_code`; le CTA liste tous les Quick. Les restaurants sans GPS restent comptés sans casser la carte ; sans Quick public, le bloc disparaît.

## 2026-09-29 — Tableau restaurants dynamique dans les articles

Le pipeline SSR éditorial existant résout désormais `[restaurants_table ids="1,2,3"]` sans second moteur de parsing. Les IDs V2 positifs sont dédupliqués en conservant l’ordre, les lignes correspondent seulement aux restaurants publiés non supprimés, et chaque rendu lit les données courantes (nom, ville, adresse structurée et URL interne). Les IDs invalides, inconnus ou non publics disparaissent sans remplacement; un résultat vide ne rend rien. Le desktop utilise un tableau accessible à quatre colonnes et le mobile des cartes compactes sans scroll horizontal.

Les guillemets transformés en entités HTML (`&quot;`) par le RichEditor sont désormais décodés avant validation des IDs : un shortcode enregistré depuis l’éditeur conserve donc son rendu dynamique.

Le tableau de restaurants utilise désormais des cellules de données neutres (sans colonne verte ni coin interne arrondi) comme les tableaux éditoriaux existants. Ses liens de fiches restent sobres et ne se soulignent qu’au survol ou au focus clavier.

## 2026-09-29 — Ordre public des plages horaires

Les plages d’un même jour sont désormais chargées et rendues selon leur numéro de créneau (`slot`), indépendamment de l’ordre de retour de MariaDB. Une régression couvre l’insertion inversée de `13:30–02:00` puis `11:30–12:30` et garantit l’affichage public dans l’ordre attendu.

## 2026-09-29 — Horaires de nuit et chevauchements

Les créneaux `11:30–00:00` et `11:30–02:00` sont désormais valides dans l’ajout public, l’éditeur déposant et le back-office. Les chevauchements sont conservés sans blocage ; seules des heures d’ouverture et de fermeture identiques restent invalides. La règle commune navigateur/Laravel garantit le même résultat sur les trois surfaces.

## 2026-09-29 — Largeur minimale des images restaurant

Les formulaires public et restaurateur acceptent désormais les JPEG, PNG et WebP à partir de 300 px de large. La même limite est appliquée par le sélecteur navigateur partagé et par les validations Laravel de couverture, galerie et éditeur restaurateur.

## 2026-09-29 — Validation explicite de l’étape 3 d’ajout public

Une plage horaire invalide à l’étape 3 du formulaire public n’interrompt plus silencieusement le parcours : le jour et le champ concernés sont signalés, le message français est rendu au plus près et le premier champ invalide reçoit le focus. Une plage cachée par les états `Fermé` ou `Ouvert 24h/24` efface toute invalidité client résiduelle et ne bloque jamais l’étape suivante. La validation Laravel existante reste la source de vérité ; la couverture Playwright desktop/mobile protège le blocage, le focus, la reprise et le passage valide vers l’étape 4.

## 2026-09-29 — Tables éditoriales et fermeture des commentaires

Les tableaux HTML des Articles et Pages sont désormais stylés exclusivement dans `.prose`, avec bordures discrètes, cellules espacées verticalement de 18 px, contenu aligné en haut, en-têtes gras sur vert très pâle dérivé du token `--green`, coins supérieurs arrondis et défilement horizontal contenu sur mobile. Les Articles et Pages disposent du réglage Filament `Autoriser les commentaires`, rétrocompatible et actif par défaut. Une fermeture conserve intégralement les commentaires existants, masque tous les formulaires/CTA de contribution et bloque aussi les POST directs ou différés côté serveur ; sans commentaire publié, le bloc est absent intégralement.

## 2026-09-29 — Liens légaux du footer

Le menu légal existant reste entièrement administrable via Navigation : plusieurs éléments, ordre, activation et destinations sont conservés dans `menus` / `menu_items`. Le bas du footer rend désormais le copyright à gauche et les liens légaux à droite, horizontalement avec retour à la ligne responsive, sans JavaScript ni changement des autres colonnes. Les liens légaux reprennent sa hiérarchie typographique (graisse 400, couleur et taille), sans soulignement hors interaction, tout en gardant hover/focus-visible accessibles.

## 2026-09-29 — CTA mobile final

Le CTA final mobile gagne une respiration verticale supplémentaire et un titre équilibré sur deux lignes, sans modifier le contenu administrable ni les règles desktop.

## 2026-09-29 — Finition mobile Explorer et CTA

Les listes Explorer mobile ne portent plus de séparateur visuel ; les liens conservent seulement un espacement régulier. Le CTA final mobile reçoit un padding et des respirations internes légèrement augmentés, sans changer sa structure éditable ni le desktop.

## 2026-09-29 — Adaptation mobile de l’accueil

L’accueil mobile dispose maintenant de règles propres : rails CSS horizontaux pour les restaurants et le Guide, panneaux Explorer empilés et compacts, bande éditoriale en une colonne, grille de confiance 2 × 2 et bandeaux information/CTA resserrés. Toutes les icônes de l’accueil reçoivent des dimensions explicites ; aucun SVG ne peut occuper une largeur intrinsèque disproportionnée.

## 2026-09-29 — Resserrement desktop de l’accueil

Le rythme vertical desktop est recalibré : hero, explication restaurant, panneaux Explorer, bande éditoriale, Guide, confiance, transparence et CTA conservent leur hiérarchie tout en supprimant les espaces inutiles. Les trois emplacements média en attente sont neutres, sans illustration provisoire ni nouvel asset.

## 2026-09-29 — Finition desktop de l’accueil

La composition desktop adopte des cartes restaurants plus compactes, une zone texte/média préparée pour l’explication, deux panneaux Explorer parallèles avec illustrations CSS locales, une bande éditoriale avant le Guide, quatre cartes de confiance pastel, puis des bandeaux transparence et CTA compacts. Le rendu reste Blade SSR, sans script ou ressource externe ; les règles mobile existantes sont préservées.

## 2026-09-28 — Ordre et proportions de l’accueil

L’accueil suit désormais l’ordre éditorial demandé : explication restaurant avant Explorer, puis introduction Guide avant ses cartes. Le hero, le bloc transparence et le CTA sont compactés, tandis que les icônes Explorer sont alignées en tête de titre. Tests PHP ciblés, Playwright desktop/mobile, contrôle navigateur et gate complète préproduction sont validés.

## 2026-09-28 — Corrections UI ciblées de l’accueil

Le hero et le CTA ont été compactés. Les panneaux Ville/Spécialité affichent jusqu’à dix liens équilibrés et leurs SVG locaux dédiés. Les cartes du Guide sont à nouveau matérialisées, les colonnes éditoriales sont visuellement inversées, et les quatre cartes de confiance ont une hauteur/ligne commune avec pin, cloche, étoile et check circulaire. Tests PHP ciblés, Playwright desktop/mobile, contrôle navigateur et gate complète préproduction sont validés.

## 2026-09-28 — Finition densité de l’accueil

Le bloc « Restaurants récemment ajoutés » expose désormais jusqu’à huit entrées publiées, en quatre colonnes sur desktop, deux sur tablette et une sur mobile. Cartes, chevauchement du hero, panneaux, grilles éditoriales, bande verte, confiance, transparence et CTA ont été recalibrés pour une densité plus raffinée sans toucher aux textes, à l’ordre, aux routes, aux comportements ou au JavaScript. Compilation Vite, test PHP ciblé, Playwright homepage desktop/mobile et gate complète préproduction sont validés.

## 2026-09-28 — Refonte visuelle de l’accueil

La homepage conserve ses contenus, leur ordre, ses routes, son moteur de recherche, ses grilles et son CTA administrable. La présentation Blade/CSS est désormais éditoriale et rythmée : hero vert à relief statique, alternance de fonds, panneaux d’exploration, textes en grille, guide magazine, cartes de confiance et CTA de fin contrasté. Aucun JavaScript, framework ou ressource distante n’est ajouté ; la sentinelle Playwright vérifie l’ordre des zones, le CTA et l’absence de débordement horizontal. Compilation Vite, contrôle visuel navigateur, tests homepage desktop/mobile et gate complète de régression préproduction sont validés.

## 2026-09-28 — Gate de régression à snapshot

Les anciennes sentinelles liées à des Articles, Pages, Restaurants, médias et redirections métier sont retirées : elles empêchaient une suppression BO légitime. La gate vérifie désormais les relations et fichiers V2 de manière dynamique, puis compare les compteurs post-déploiement au snapshot explicitement capturé juste avant le déploiement. L’article `magie-bonus-sans-depot-2026` reste en corbeille ; aucune donnée n’est restaurée.

## 2026-09-28 — Homepage administrable

La homepage reste la route dédiée `/` et son template Blade SSR conserve entièrement sa composition, son moteur de recherche, ses cartes et son CTA. Le nouveau module Filament `Contenu > Page d'accueil` stocke les textes et SEO dans le réglage mis en cache `homepage`, avec invalidation ciblée. La migration retire uniquement la Page V2 legacy `Home` (`legacy_wp_id` 12755, slug `home`) et son association média orpheline ; elle ajoute la 301 applicative `/home` → `/`. La baseline de comptage de régression est ajustée de 90 à 89 Pages uniquement lorsque cette baseline précise est présente : il s’agit de l’unique baisse attendue et auditée.

## 2026-09-28 — Corbeille éditoriale en cours

La structure de la corbeille Articles/Pages et le service partagé de suppression SEO sont implémentés localement : soft delete, restauration, suppression définitive auditée, règles liées `editorial_deletion`, et réponses terminales 404/410. Les tests PHP et la validation préproduction restent à exécuter avec le workflow SSH PHP 8.4 ; aucune donnée legacy ou production n’a été modifiée.

Last updated: 2026-09-28

Latest public specialty-autocomplete correction: selecting a specialty now submits only its V2 category filter, never the visible specialty label as a competing free-text query. Free text remains `q`; editing after a specialty selection invalidates only that automatic category. City/GPS state, sidebar filters, direct restaurant navigation and SEO behaviour are unchanged.

Latest public restaurant-search state correction: location is a persistent, normalised constraint shared by the directory, voluntary GPS proximity and city landings. Filter changes and pagination retain the active GPS coordinates or INSEE city code; an explicit change of location removes the other mode. City landings retain their SEO presentation while exposing the shared SSR search and filters; filtered combinations remain `noindex,follow` directory results.

Latest nearby-search correction: « Autour de moi » is now an actual server-side 30 km radius, bounding-box prefiltered then ordered by exact distance. It never falls back outside the radius. Desktop specialty/service checkboxes apply immediately with minimal progressive JS; the mobile drawer keeps its grouped CTA, and the primary search submits those same checked filters.

Latest homepage guide-media correction: the editorial cards on the homepage now reserve the same responsive image frame, so square, portrait and landscape sources cannot make one guide thumbnail taller than its neighbours.

Latest restaurant-listing media correction: every public restaurant result grid now uses the same fixed, responsive media frame. Directory, geographic, specialty, service and city-facet cards crop their delivered image with `object-fit: cover`, and reserve the exact same space when a restaurant has no image; source image ratios can no longer misalign cards in a row.

Latest public commune-search correction: the homepage and directory share an INSEE-code-backed local official commune autocomplete. Accent/case/separator normalization is deterministic, editing the visible field clears the hidden code, valid empty communes remain a `noindex,follow` directory result, and invalid text cannot fall back to Paris. SEO city pages and their sitemap policy remain independent; deployment loads the versioned reference with `communes:sync-reference`.

Latest restaurant-listing ordering correction: every public restaurant listing except the intentional distance-based « Autour de moi » flow now uses the same deterministic canonical recency order (`legacy_published_at`, then V2 `created_at`, then ID), including geographic and taxonomy/facet pages.

Latest editorial editor enhancement: Articles and Pages share a focused Filament RichEditor extension for link SEO. The link dialog reads and writes combinable `nofollow`, `sponsored` and `ugc` tokens alongside the native `_blank` option, preserving unrelated existing `rel` tokens and leaving untouched links alone. Its toolbar is now an opaque CSS-sticky bar below the measured administration top bar, with responsive wrapping.

Latest editorial source-editor correction: Articles and Pages now share a `Code source` action backed by TipTap `getHTML()`/`setContent()`. The action reads unsaved visual changes, sanitizes edited HTML through the existing editorial sanitizer before immediate reinjection, and provides reliable `Appliquer`/`Annuler` behavior without a second persistence path. The dangerous `javascript:` attribute filter is now quote-safe; targeted PHP and authenticated Playwright coverage passes on preproduction, including the reported historical Article without saving any business-data change.

Latest restaurant-directory UX pass: `/restaurants` no longer applies Paris implicitly; the shared search keeps an explicit Paris shortcut only on the homepage, while its existing voluntary location suggestions remain available. Directory results now use the canonical publication/addition recency order with a deterministic ID tie-breaker. The desktop sidebar contains only compact specialty/service filters, sticky within the viewport; mobile uses an accessible lightweight drawer. Result wording, restaurant-name link states and server pagination have been refined without changing SEO, routes, facets or specialty fallback imagery.

Latest editorial editor correction: the Article RichEditor now accepts legitimate deeply nested list content up to 20 Livewire property-path levels (the prior default of 10 rejected the existing Quick halal article before saving). Existing payload size and request safeguards remain enabled.

Latest restaurant-directory filter correction: specialty and service groups now render their initial eight-item collapsed state in SSR, including a real `hidden` attribute with a scoped display rule that cannot be overridden by the global label layout. An active item after the eighth position expands its group server-side and is immediately visible with `Voir moins`; the browser module only toggles that already-correct state on desktop and in the mobile drawer.

Latest desktop submenu refinement: header dropdowns remain directly attached to their root item and preserve the green active underline on primary navigation, while desktop panels now use a 264 px minimum width, subtle border/shadow, full-width dark semibold links and a pale-green hover/focus state with a small right arrow. There is no submenu chevron and mobile navigation is unchanged.

Latest editorial comments: approved comments now load as 20 complete root threads per SSR page, with every approved descendant retained in its thread and displayed at a maximum of two visual levels. The next batch is a crawlable `comments_page` link (enhanced with a small append-only JS fetch), every paginated URL canonicalizes to its editorial root, and replies reuse the exact contribution identity, verification, moderation and URL-free rules after server-side same-content parent validation.

Latest long-editorial-TOC UX: on desktop only, a genuinely tall article table of contents remains fully SSR and internally scrollable within 68 vh at the top of reading, with no visible control. After the reader progresses it becomes a compact sticky summary identifying the current heading and offering `Afficher le sommaire`; its sticky expanded state uses only a small title-aligned `Réduire ↑` control. Short tables and the mobile layout are unchanged.

Latest redirect back-office correction: each redirect row now exposes a confirmation-protected `Supprimer` action. Deletion immediately invalidates the runtime redirect cache through the model hook and is recorded in the administrative audit log.

Latest editorial URL-stability correction: the Filament title callbacks for Pages and Articles now generate a slug only during creation. A title change cannot alter the public URL; an administrator can deliberately edit the slug, which creates a visible exact 301 from the former editorial URL to the new one. Cross-content duplicates, redirect-source conflicts and loops are rejected before saving. Regression coverage protects automatic stability and the manual Page/Article redirect flow.

Latest navigation submenu drag correction: nested draggable event propagation no longer overwrites the dragged child with its parent. The deployed preproduction regression reorders the real `Autour de moi` child under `Restaurants`, receives the normal Laravel POST redirect and restores the exact original sibling order without a 422.

Latest navigation drag-and-drop correction: all order changes now use the CSRF-protected Laravel POST transport; drag-and-drop no longer invokes the host-filter-sensitive Livewire update endpoint. The transactional orderer locks the menu rows, persists deterministic sibling positions, validates hierarchy safety and invalidates public navigation cache. The deployed preproduction browser regression performs a real drag, observes the 302 POST, reloads, compares the public menu and restores the original order.

Latest navigation-order correction: the Menu editor’s up/down controls now submit a normal CSRF-protected Laravel POST instead of a Livewire update, avoiding both the hosting filter rejection observed on that transport and invalid nested forms inside the Filament edit form. They reorder sibling items transactionally with row locks and a deterministic ID tiebreaker, for both root items and one-level submenus; the editor returns with the persisted order. Stable Livewire row keys still protect tree rendering and focused back-office coverage exercises both directions at both levels.

Latest restaurant proximity-link addition: `/restaurants?near_me=1` is a reusable public entry point for menus and content. It asks the visitor’s browser for location, replaces the one-time flag with rounded coordinates, preserves compatible search filters (including `q`) and removes an incompatible city filter. Refusal or unavailable geolocation leaves the directory usable and clears the flag so it does not prompt again on reload.

Latest header finishing pass: root navigation typography is explicitly restored through one General Sans `nav-item` primitive, and text chevrons are replaced by a small inline SVG that rotates with the submenu state. The SSR active state covers restaurant, cuisine/facet and blog/article universes, propagates from active children to no-link parents, and stays outside the globally cached navigation tree.

Latest header navigation correction: root menu links and no-link submenu triggers now share the `nav-item` visual primitive. A no-link parent with children is visually indistinguishable from a clickable root item, retains a visible keyboard focus and submenu chevron, and remains a semantic button without a phantom URL.

Latest navigation back-office refactor: the Menu editor is now a compact two-level tree with modal item editing, destination summaries, explicit French add-submenu wording, drag-and-drop plus keyboard-safe ordering controls. Existing `menus` / `menu_items`, destination resolution, ordering and visibility fields remain intact. Server validation rejects cross-menu parents and third-level nesting; no-link items keep their accessible public button trigger and no longer retain irrelevant link options.

Latest restaurant detail spacing correction: the gap from `Informations` to the `Avis` title now exactly matches the existing gap from the end of `Avis` to `Une information à corriger ?`; the reference gap and all other restaurant-detail spacing remain unchanged.

Latest blog taxonomy presentation correction: `/blog` now starts directly with its article grid, without its V2-added public editorial-category navigation. Editorial taxonomy records, article relations, direct legacy-compatible category URLs and the small non-clickable article-card label remain intact; the blog’s canonical, indexability and pagination are unchanged.

Latest restaurant report-form presentation: the public `Une information à corriger ?` block now opens the existing report flow inside the same compact, lightly tinted card system as the review form. It keeps its title, toggle, route, validation, identity verification, anti-spam and submission behavior unchanged; the textarea is a matching reasonable height, the desktop action aligns right, and the mobile card stays within the normal page width with a full-width action.

Latest editorial mobile correction: wide tables within article prose now scroll inside their own mobile container rather than widening the whole page. Their content and desktop layout are unchanged; the preproduction mobile article sentinel asserts that the document itself has no horizontal overflow.

Latest public saffron finishing pass: every public form field now replaces browser-blue focus with the same accessible saffron border/ring; custom restaurant-search keeps one outer saffron ring and rating radios keep their visible star-label focus. Buttons and links are unaffected. The footer's existing full-width divider is now a perceptible but attenuated saffron line; the footer surface and links are unchanged.

Latest public saffron second pass: saffron remains limited to its two existing tokens and is now perceptible through short editorial rules on existing home sections and eligible surtitles, a small article-category marker, a sidebar editorial marker, quotation bar and accessible text selection. Contact reuses its existing decorative kicker rule in saffron. Restaurant interactions, submission progression, claims, forms, navigation, links, CTA, focus, statuses and semantic chips remain green or neutral; restaurant detail adds only its small non-functional intro rule beside the existing rating stars. A reusable `badge-accent` style is available solely for a real editorial/positive label, without manufacturing any business badge.

Latest public saffron reinforcement: the shared breadcrumb component now marks only its visual separators in saffron; labels and links are unchanged. Every real editorial-sidebar title receives the same 26 × 2 px saffron rule, and city speciality/service/nearby-city sections share the 36 × 2 px home-section rule. The article quotation bar remains 3 px saffron. No interaction, semantic status or restaurant-service colour changed.

Latest regression-sentinel correction: restaurant sentinels now snapshot only the relations required by their explicit role. Categories, single-media and structured-address sentinels no longer compare live reviews, while the review sentinel protects its selected historical review by ID, restaurant relation, legacy identity and status without treating an additional legitimate V2 contribution as a failure. No restaurant or review data was changed.

Initial public saffron accent: the local design system now exposes only `--color-saffron` (`#D9A441`) and `--color-saffron-soft` (`#F8F0DD`) as a decorative/valuation accent. The first pass used it only on restaurant review stars (summary, published cards and native rating choices); nearby values remain neutral and focus rings, buttons, links, navigation, form controls and success states remain green. No unsupported restaurant/editorial promotion badge was introduced.

Latest public background foundation: `--page-background` remains `#fbfaf7`, while the default public surface is now a non-repeating 24-rem vertical gradient from `--page-background-start` (`#f7f7f1`) to `--page-background-end` (`#fbfaf7`). It is applied at `html`/`body` and finishes on the reference color, preventing a repeat or seam on long pages. Account, owner editor, restaurant submission and 404 use that foundation; intentional component/section fills remain local. Contact and claim keep their own decorations untouched. Desktop/mobile checks passed across public home, directory, geographic, facet, restaurant, editorial, blog, article, submission, login and Contact families; Contact retains its radial-only rendering.

Latest restaurant-review ownership and presentation correction: review eligibility is now the inverse of the central active-representation query, not ownership alone. An approved owner, `new_submission` manager, historical author, or a still-authorized non-manager depositor cannot review that same restaurant; the latter keeps its distinct status, temporary editor right and claim lifecycle unchanged, and can review a restaurant it does not manage. The central policy hides the conflicted form and rejects a direct POST before any opinion, verification, notification or delivery log exists. Review-author prefill uses only explicit human claim/submission identity for restaurant-linked accounts, never their commercial account/listing name; unavailable identity stays blank. Published review cards use the shared saffron rating stars, preserve non-empty historical titles, and the approved-only summary is compact (`5/5 · 1 avis`, up to one useful decimal) without changing AggregateRating. The real preproduction regression relation is a published `customer` submission without an approved claim; targeted PHP passes (20 tests, 111 assertions), review Playwright desktop/mobile passes (4/4), and the complete regression gate passes with no new Laravel-log error.

Latest operational contribution alerts: reviews and editorial comments now queue one central, tracked operational e-mail only when a new contribution actually enters `pending` moderation—after e-mail confirmation where needed, immediately for an authenticated/proven identity. Two administrable templates provide filtered back-office CTAs; the persisted delivery-log reference makes the business alert idempotent across repeat confirmation links, repeated calls and queue retries. URL-free validation, identity proof, token and moderation behavior are unchanged.

Latest review e-mail confirmation UX: review form outcomes now return to the stable `#avis` anchor with a CSS scroll margin, so the important contextual status is visible instead of landing at the top of the restaurant. A valid review-verification page now confirms the e-mail, accurately says the pending review awaits validation, and uses a server-derived `Retourner au restaurant` CTA to the same restaurant’s `#avis`; the return displays the matching post-confirmation message without the old verification prompt. Used review links have a non-misleading idempotent message, while unavailable targets close safely. The shared hashed-token, expiry, single-use, anti-usurpation, session-proof and moderation rules remain unchanged. Preproduction targeted PHP passes (24 tests, 154 assertions), review Playwright desktop/mobile passes, and the complete 80-check regression gate passes with no new integrity error.

Latest restaurant-review micro-polish: 26 px star glyphs are now visually grouped using preserved 44 px overlapping targets, with continuous hover preview and exact temporary labels that restore the selected radio value on mouse leave. The empty-state invitation is one naturally wrapping responsive sentence, with only the restaurant question semibold. Targeted PHP passes (15 tests, 79 assertions), desktop/mobile review Playwright passes, and the complete 80-check regression gate passes with no new Laravel-log error.

Latest restaurant-review finish: star controls now follow the same natural 1→5 order in the DOM, keyboard, submitted value, visual fill and label (`Décevant` through `Excellent`); clipped native radios no longer overlap/capture each other’s clicks. The zero-review state omits redundant `0 avis`, the rating appears before identity, the open disclosure hides its redundant CTA, and star/help/button spacing was tightened without changing the modest tinted form treatment. Targeted preproduction PHP passes (15 tests, 77 assertions), desktop/mobile review Playwright passes, and the complete 80-check regression gate passes with no new Laravel-log error.

Latest restaurant-review UX: the public review area now gives an empty restaurant a compact community invitation, while the disclosure keeps its native no-JS behavior. The new form removes the title field from the validation/payload contract without deleting historical data, uses keyboard-operable native 1–5 star radios with dynamic CSS labels, calls the visible author field `Prénom ou pseudo`, and arranges identity/e-mail as responsive desktop columns. Field-level errors reopen the form and preserve a valid selected note; verified identity, anti-usurpation, manager prohibition, moderation and approved-only aggregate behavior are unchanged. Preproduction targeted PHP coverage passes (14 tests, 73 assertions), review Playwright passes on desktop/mobile with no console error, and the complete 80-check regression gate passes with no new Laravel-log error.

Latest depositor-identity correction: confirmation of a non-manager public proposal no longer uses the restaurant name as the required `users.name` fallback. The authenticated first-claim form rejects that recognizable historical fallback at runtime, leaving the required personal-name field blank and displaying the session e-mail alone; a name explicitly supplied in the dossier is retained on the existing account. The connected-only card is now titled `Vérifiez votre identité`; guest cards remain unchanged.

Latest authenticated first-claim correction: an active non-manager depositor is no longer presented with a login card when claiming a restaurant they submitted. The central claimability rule still treats that submission as non-ownership; the session user sees the full first dossier only, with a read-only session e-mail, and the server ignores forged posted identity fields. The claim enters manual review attached to the same user; approval grants the existing account ownership without creating an account or sending a password activation, while refusal leaves depositor rights untouched. Targeted PHP coverage includes guest, depositor, forged-identity, verified-restaurateur, owner/history/active-claim and approval paths.

Latest restaurant outbound-links revision: restaurant actions now use native CSRF-protected `POST /sortie` forms with an opaque hidden token and local-icon submit buttons. They open the external destination in a new tab via native `target="_blank"` plus `rel="noopener"`. The legacy public `GET /sortie/{token}` route is removed, and neither that tokenized URL nor any destination URL appears in public HTML, JSON-LD or JavaScript. The server preserves aggregate counting and uses HTTP 303 to continue externally in GET.

Latest new-photo-panel visual refinement: the owner editor’s dashed `Nouvelles photos` panel has content-driven height only. Its desktop padding is 20 px (16 px on compact mobile), inherited paragraph margins are reset locally, and the heading, picker, count, two help lines and eventually gallery use the compact 6–16 px rhythm without changing media, upload, preview, validation or file-list behavior. The complete preproduction regression gate passes all 80 browser/sentinel checks with no new Laravel log error.

Latest owner-media initial-state correction: the generic card paragraph `display:flex` rule was overriding the pending-removal notice’s native `hidden` state, even though every `remove_media_ids[]` input was disabled. The card now explicitly honors every hidden control, and the JS initializer resets every existing card to preserved/disabled before it accepts an explicit `Retirer` action. A marked card alone enables its media ID, shows `Suppression prévue`/`Annuler`, and hides its reorder actions; cancel restores the position-appropriate actions. Targeted isolated PHP passes (11 scenarios, 120 assertions), including three initial photos with zero pending removals, a save of another field that preserves all three, and removal of only the selected second photo. The complete preproduction regression gate passes all 80 browser/sentinel checks with no new Laravel log error.

Latest editor taxonomy validation correction: a complete untouched owner edit no longer fails native browser validation when a saved category or service is checked somewhere other than the first checkbox. The shared taxonomy synchronizer now makes only an entirely empty group required, on both the public proposal and account editor; server validation remains unchanged. Isolated PHP coverage passes (8 tests, 97 assertions), including the exact preselected non-first option regression; the complete preproduction regression gate passes all 80 browser/sentinel checks with no new Laravel log error.

Latest restaurant photo-picker UX: `Ajouter un restaurant` and `Modifier la fiche` now use the same Blade photo-picker and browser module. The owner editor separates persisted cover/gallery media from `Nouvelles photos`, provides an immediate local thumbnail, filename, `Nouvelle` badge and `Retirer` action for each pending upload, and preserves every valid file across successive selections until the normal multipart save. The shared picker mirrors the existing server contract (JPEG/PNG/WebP, minimum 800 px wide, maximum 10 MiB, maximum ten gallery/new files), rejects invalid files visibly before they join the list, uses/revokes object URLs correctly and does not upload before the save action. Existing ordering/removal and every policy, media and ownership rule are unchanged. Targeted PHP passes (39 tests, 392 assertions); public photo browser coverage passes on desktop and mobile, and the complete preproduction regression gate passes all 80 browser/sentinel checks with no new Laravel log error. The new managed-editor browser coverage validates accumulation, pre-save removal, invalid dimensions, multipart persistence and removal of the `Nouvelle` state after reload whenever the isolated preproduction fixtures are supplied.

Latest restaurant editor UX refactor: the account editor and public restaurant proposal now consume shared Blade components for halal cards, specialty/service selection and the canonical seven-day multi-slot hours editor. The owner-only `owner-hours-*` markup and behavior are gone; one shared JS module handles closed, all-day, one-or-more ranges, add/remove, copying and overlap validation. The editor uses a 1,120 px responsive shell, two-column contact/social layout, three-column desktop media thumbnails with variant-correct dimensions and a sticky save bar. Business policy, updater services, ownership/claims, address/Géoplateforme, media security and account e-mail rules are unchanged. Targeted PHP coverage passes (38 tests, 378 assertions); Blade cache, Vite build, JS syntax checks and the regression/admin sentinel subset (25 tests, 126 assertions) pass. The isolated full PHP suite has one pre-existing environment-only `LegacyUserMigrationTest` failure because the temporary checkout has no legacy source configuration. The deployed preproduction regression gate then passed all 80 browser/sentinel checks with no new Laravel log error.

Latest account e-mail change: `Mon profil et sécurité` now presents distinct Address e-mail and Password rows. A connected user submits a unique RFC-valid new address and the current password; the three-per-hour per-account/IP limiter queues a 24-hour signed one-use link whose random token is stored only hashed. The account address stays unchanged until confirmation, then the transaction updates the same `User`, marks the new address verified and synchronizes `restaurants.contact_email` only for listings still represented by that user through the central policy. Historical submission/claim e-mail snapshots, user IDs, permissions and transferred former-depositor listings remain untouched. The former address receives a queued security notification; delivery logs retain no token or verification URL.

Latest restaurant account editor: the prior four-field editor has been replaced by one policy-gated business editor for currently authorized depositors, approved claimants and exact historic authors. It reuses the canonical hours, location and media services to edit general data, halal flags, specialities/services, seven-day multi-slot hours, selected address or GPS-only marker refinement, phone, opaque outbound destinations and ordered cover/gallery media. E-mail remains account-only; moderation/status/slug/SEO/legacy and relationship-audit data are excluded. A focused audit is retained in `docs/generated/restaurant-editor-audit-2026-09-18.md`; PHP coverage verifies the three rights paths, actual hour/media/GPS persistence and preservation of unrelated administrative data. Preproduction Playwright passed all eight desktop/mobile flows on isolated depositor, claimant and historic-author fixtures, including a real hours/media save; fixtures were then removed. The complete regression wrapper also passed with no new Laravel log error.

Latest public restaurant-submission address-token correction: the selected opaque address token remains usable for two hours rather than 15 minutes. If it nevertheless expires or is cleared before final validation, the response returns directly to step 2 with the local « Cette suggestion a expiré » guidance, rather than leaving the user on step 5. Feature coverage forces an expired token and verifies this exact recovery.

Latest public restaurant-submission server-validation routing: when the final POST discovers an error from steps 1–4, the server now returns the contributor to the first affected step instead of retaining step 5 and hiding the error. Owner-field errors remain on step 5 directly beneath their relevant field.

Latest public restaurant-submission server-error presentation: the page no longer shows Laravel’s global error list. Owner full name, company, SIRET and certification fallback messages render only below their individual control and now all have explicit French text; technical `validation.*` keys cannot be exposed publicly. Browser coverage also submits a complete owner proposal, proving that the valid owner path reaches the confirmation screen without a server validation error.

Latest public restaurant-submission SIRET validation: an invalid owner SIRET is now caught in the browser before any POST/reload and displays only « Le SIRET doit comporter 14 chiffres valides. » immediately under that input. The server fallback now has the same explicit French rule and field-local rendering, so no `validation.digits` key can reach the public page.

Latest public restaurant-submission owner-field presentation: every required marker now stays on the same line as its Name, Company or SIRET label, rather than becoming a separate grid row. Desktop/mobile browser coverage checks this layout as well as the existing required validation.

Latest public restaurant-submission owner validation: selecting `Oui` at step 5 visibly marks Nom / prénom, Société, SIRET and the certification mandatory and applies native required validation before the request is sent; returning to `Non` removes these client constraints. The existing conditional server validation remains the authoritative fallback.

Latest public restaurant-submission final step: Step 5 is now `Vos informations` while preserving `Étape 5 sur 5`; its proposal recap is no longer rendered by Blade or JavaScript. The accessible role cards are ordered identically in the DOM and visually as `Non`, then `Oui`; the existing conditional owner fields and e-mail help remain unchanged. The post-submit noindex page now clearly separates required e-mail confirmation from later Top Halal review, explicitly says that the e-mail address is never published, and asks visitors to check spam. The existing pending-email-verification → pending-admin-review → human publication workflow and transactional e-mails are unchanged. Desktop/mobile Playwright coverage verifies the final step, both role states, absent recap, successful submission and exact final wording.

Latest public restaurant-submission presentation: the five-step Blade form now gives its explanatory header readable secondary contrast, spans the complete usable header width with the progress track, and renders informative close-name candidates immediately after the restaurant-name field. Step 2 uses plain French with no public provider/administrative-geocoding terminology. Returning from step 3 dispatches a visibility refresh to the already-created Leaflet map; it retains the selected marker and coordinates while correctly recalculating map size. In step 3, the phone remains alone on a desktop row with exactly the width of one Site web/Instagram column, followed by Site web/Instagram and Facebook/TikTok rows. Step 4 now has a concise neutral cover-photo introduction, does not call complementary photos optional, and promises their existing removal/reordering controls before submission; its cover requirement, allowed formats, dimensions, gallery limit and order remain unchanged. Desktop/mobile Playwright coverage includes this return cycle, the mobile close-name placement and step-four cover/gallery preview, add, remove and reorder actions.

Latest public restaurant-submission hours and outbound actions: Step 3 now requires at least one category/type of cuisine and at least one service/characteristic, enforced by the progressive UI and the final server request; halal certification itself remains optional. Its hours use compact day/state rows backed by the unchanged seven-day `closed` / `all_day` / `slots` server contract. A first range appears only for `Horaires`; the second is explicitly added/removed, and state/ranges copy to selected days or survive navigation. Native time inputs are now wide enough to show the complete value and native picker, while two ranges and their remove action share a clear desktop row where space allows; the remove action moves beneath the second range in a deliberately aligned fallback. The day select, label hierarchy and copy block are proportioned more compactly without responsive overflow; the copy action occupies its own grid row, preventing collision with day choices at every breakpoint. Public approved restaurant destinations now use opaque CSRF-protected POST `/sortie` forms for Site web, Facebook, Instagram and TikTok; no external destination or tokenized `/sortie/{token}` link leaks into HTML, attributes, JSON-LD or embedded JavaScript, and the controller records aggregate clicks before a validated 303 redirect.

Latest restaurant-slug safety: new public and Filament-created listings now receive a deterministic readable slug from name, city and postcode, falling back to a stable numeric suffix while reserving slugs held by trashed records. Existing historical slugs were untouched. Filament updates never derive a slug from a renamed restaurant; only an administrator may edit it manually. A voluntary slug change creates an exact application-managed 301 from the old `/resto/{slug}` path, while incompatible existing rules or detected redirect loops block the change without overwriting any rule.

Latest BO restaurant hours: the Filament restaurant editor now has an `Horaires` tab backed exclusively by the existing `restaurant_opening_hours` relation. Its compact fixed seven-day table supports Fermé / Ouvert / 24h/24 with one or more ordered time slots; choosing Ouvert immediately reveals a first blank slot and the add action is reserved for additional slots. Expanded entries use a left-aligned max-content grid: every Ouverture → Fermeture row has the same compact control columns and fixed action column, with 8 px horizontal and 4 px vertical gaps. The add action occupies the first row’s action column; only extra rows expose deletion there. The mandatory first slot remains protected from deletion. It retains legacy row identity during edits and uses the same canonical formatter as the public restaurant-submission flow; public rendering is unchanged.

Latest public typography: General Sans is now the local public frontend typeface. One official 38 KB WOFF2 variable file (200–700) is bundled through Vite with `font-display: swap`, licensed under the retained ITF Free Font License 2.0. Public hierarchy uses 400 text, 500 metadata, 600 navigation/forms/buttons/small headings and 700 H1/major headings; the shared public typography layer replaces the former Georgia rendering on form/editorial headings. Filament remains unchanged and no external font CSS, preconnect or font request is allowed.

Latest 404 page: the public 404 now uses the shared shell, fixed noindex HTTP-404 behavior, responsive illustration/message/CTA layout and four fixed reassurance blocks. On desktop, the left illustration intentionally exceeds the content block’s visible height while remaining centered, uncropped and undistorted; mobile returns to natural single-column image flow. The reassurance area is a light, spacious 1,120 px card with 56 px pastel icons, short subtle dividers and balanced text columns; it becomes 2 × 2 on tablet and a single column on mobile. Settings exposes only V2 media, title and text overrides; empty values fall back to code defaults and the designated V2 fallback illustration.

Latest restaurant-submission refusal: an administrator can now refuse exactly one `pending_admin_review` proposal from the Filament queue, with an optional retained reason. The proposal is atomically marked `rejected`; its restaurant stays stored as non-public `pending` data, is neither published nor deleted, and the depositor loses proposal-derived management/activation access. The existing queued transactional renderer and delivery history send one no-reply notification with the reason when supplied, an explicit “merci de ne pas y répondre” notice, and a “Contester ce refus” CTA to the existing Contact form with an opaque proposal reference.

Latest public account UX: `Mon compte` now uses the shared public shell and form-era visual language: a light personal header, calculated plain-French business profile, responsive restaurant cards, French status badges, existing management/removal actions and a useful empty state. Its existing authorized restaurant query and all Policies, claims, ownership, roles and workflows remain unchanged.

Latest content-report workflow: restaurant, article and page correction reports now share the contributor identity proof. A guest creates only a one-use 24-hour verification payload until clicking the signed link; then one existing-or-new verified `User` receives the `new` report and session proof. An authenticated account or matching valid proof bypasses only that new verification and always retains its own identity. The simple Filament queue provides `new`, `in_progress`, `resolved` and `dismissed`, public-content access and reporter identity state; it never changes editorial or restaurant data. The operational Contact recipient receives the existing queued transactional renderer/history notification after report creation; reporters receive no acknowledgement/result e-mail. Authorized restaurant managers see a primary direct-edit CTA while retaining the report path.

Latest public restaurant duplicate guard: the existing shared detector now powers the final POST as well as the informational browser lookup and BO checks. A live exact structured-address + normalized-name (or phone-confirmed) match rejects before any restaurant, submission, media, user or e-mail write, returning the public listing and claim path where available. Same-address different names, nearby similar names and historic archived/trash matches remain allowed `pending` submissions with persisted, filterable BO duplicate signals; distinct branches of a chain do not block one another.

Latest restaurant-removal completion: every currently authorized listing manager (approved owner claim including `new_submission`, still-authorized depositor, or exact historical authorship) can open only one `pending` removal request with a required reason; direct deletion remains unavailable. The listing stays unchanged during review. The Filament moderation queue archives it non-destructively on approval or records a rejection and optional administrator note without changing the listing. All requester lifecycle e-mails and the optional operational alert use the existing queued transactional renderer and delivery history.

Latest restaurant-submission activation guard: e-mail confirmation resolves one `User` case-insensitively and always attaches the new submission. A new account, a pending account or a contributor-only identity receives an activation only when the active account is not normally connectable (`login_enabled=false` or `must_change_password=true`). A normally active account receives no token or activation link and its password, flags, role and rights are untouched. A review/comment identity retains `login_enabled=false` through confirmation and e-mail delivery; only a valid activation-link password choice enables that same `user_id`, retaining every contribution. An administratively disabled account is never reactivated by this flow.

Latest expiring-link UX: proposal, first-claim, contributor (review/comment/report) verification and eligible account-activation URLs now give a clear noindex final/expired page instead of a generic error. An expired still-eligible object can request one queued transactional replacement link (three requests/object/IP/hour); replacement keeps the recipient/payload, creates no business duplicate and atomically replaces the SHA-256 token hash, invalidating the old URL. Used links give idempotent state, while rejected/closed work and disabled accounts expose no resend; a published proposal can still resend only if its already-linked account still genuinely needs activation. Existing 24-hour verification, seven-day activation and 60-minute password-reset lifetimes are unchanged.

Latest historical contributor access correction: the 77 migrated, unactivated `user` identities whose only reliable V2 activity is a review or comment now have `login_enabled=false`. The idempotent scope excludes every claim, public submission and exact historic restaurant authorship, and changes neither roles nor restaurant/contribution data; the BO now reports their connection as disabled.

Latest restaurant-review ownership guard: the shared `RestaurantPolicy` now exposes the strict validated-manager rule used by restaurant management — approved claims (including `new_submission`) and exact historic authorships, never a simple depositor. A signed-in manager sees an explanatory message instead of the restaurant-review form; the server rejects direct POST attempts and rechecks before a verified e-mail flow can create a review. Editorial comments are unchanged. Preproduction validation passed: 22 targeted PHP tests / 182 assertions and the full 80-check browser, sentinel and Laravel-log regression gate.

Latest BO technical-access hardening: the « Accès technique » field is no longer rendered in either user create or edit forms. A BO-created account is always persisted as technical `user`, and an edit never writes the stored technical role; existing administrators retain their access but cannot promote or demote an account through this interface. PHP and browser coverage enforce the absence of the control.

Latest historical restaurateur management: every exact `legacy_restaurant_authorships` relation is now a first-class management entitlement for that linked restaurant. The historical manager sees and edits the listing from `Mon compte`; `RestaurantPolicy` grants access, and the existing relationship blocks competing first claims. No `restaurant_claim` is created and no historic relation is rewritten. The BO profile remains calculated independently of the technical `user`/`admin` access role. Preproduction scope: 90 active technical `user` accounts and 7,604 exact active links.

Latest depositor-management transfer: a public restaurant depositor may manage the listing only while it has no approved claim. Pending and rejected claims preserve that temporary right; approving a claim grants management to the claimant and removes the listing from the former non-owner depositor's account and edit routes. The historical `restaurant_submissions` row and both users remain intact. A direct edit, update or removal URL now redirects a former depositor to an explanation and Contact CTA rather than returning a raw 403. The Policy, account query and preproduction regression gate are validated.

Latest submitted-owner ownership: a confirmed public depositor who declared themselves manager/owner receives one deferred `new_submission` claim, not ownership. When Top Halal publishes the restaurant, the existing normal claim-approval path approves that claim and makes the depositor the official owner. Non-manager depositors never receive an automatic claim.

Latest contribution identity: public restaurant reviews and editorial comments now share a one-use, 24-hour signed e-mail verification workflow. An unproven submission persists only a private verification payload; successful confirmation atomically creates or reuses one `User`, marks the address verified, records a server-side session proof for that exact user and creates the actual contribution as `pending` with `user_id`. New contributor identities have `login_enabled=false`, a random unusable password, role `user`, no claim and no restaurant-management grant. An authenticated user or a valid proof bypasses only the new verification, never moderation. A known e-mail without a current proof must verify again. The daily scheduler purges only verification rows expired or consumed for more than seven days; it never removes related users, contributions or e-mail history.

Latest restaurant-owner account: « Mon compte » exposes the existing CSRF-protected logout action, which invalidates the authenticated session and returns to the homepage.

Latest restaurant-submission verification: a public proposal creates a pending restaurant plus a `pending_email_verification` submission and a tracked queued e-mail with a 24-hour signed, one-use verification link. Confirmation moves only the submission to `pending_admin_review`, queues its acknowledgement and alerts the configured operational recipient; the central publication guard rejects any earlier restaurant publication. An administrator can then publish the restaurant from the clearly labelled Filament queue, which sets the submission to `published` and queues the public-listing e-mail. Historic proposals remain in their existing moderation/published state and receive no retrospective e-mail.

Latest contributor space: every confirmed public depositor, irrespective of the manager/owner answer, is now linked to a scoped account and receives the seven-day one-use password-activation CTA in the same confirmation e-mail. The account manages submitted listings only until a real manager's claim is approved; it creates no ownership claim, so the actual manager can still claim the restaurant normally.

Latest account-entry cleanup: the generic `/register` page and its user-creation endpoint are removed. Accounts now originate only from validated public proposals or approved first claims. The former restaurant-specific registration hand-off remains only as a compatibility redirect to the selected direct claim form.

Latest email CTA fix: the shared transactional renderer now resolves `restaurant_url`, `activation_url` and `admin_url` in addition to the original action, verification and reset URLs. Restaurant-publication confirmations therefore render their configured public-listing button.

Latest ownership V2: first restaurateur claims create no account or password, require a private document and expiring e-mail confirmation before manual review, then send a password-activation link after approval. A verified restaurateur signs in and submits only certification for each manually reviewed additional restaurant. Claimability remains central and owners can request — never directly perform — non-destructive removal.

Latest claim presentation: the unauthenticated claim page uses compact Contact-aligned cards within a 1,120 px maximum: a 44/56 desktop grid with a 28 px gap, and the four first-claim details in two columns only on large screens. Below 840 px, fields and cards retain a single-column flow. The identity upload instruction and certification checkbox are independent, accessible visual blocks; business logic is unchanged.

Latest submission verification UX: step five now uses accessible full-width manager/owner radio cards with clear selected states. Choosing `Non` leaves only the contributor e-mail, while `Oui` exposes the existing manager fields and truthful follow-up wording; no submission workflow changed.

Latest submission layout: the five-step form uses the full 1,120 px desktop shell, keeping the 280 px progress sidebar compact and giving the main form column the additional space. Below 840 px it remains a single-column flow.

Latest claim UX: a guest clicking a claimable restaurant’s claim CTA sees the direct first-claim form, alongside the existing-restaurateur login form. Claimability is rechecked at form and submit boundaries.

Latest navigation: header and footer navigation are now configured from the dedicated Filament « Navigation » group. Blade retains the public structure and styling; `menus` / `menu_items` only manage labels, order, destinations, visibility and two-level submenus. The initial header is Restaurants, Villes, Cuisines, Guides and Blog, with no search icon; the account secondary CTA and green restaurant-submission CTA remain route-backed. Footer columns, legal links and valid social URLs are configurable, and public navigation is SSR with targeted cache invalidation.

Latest email/contact: SMTP-only runtime settings, encrypted SMTP-secret handling, safe registered transactional templates and a French operational delivery history are implemented with the database queue. Transactional e-mails now share the validated 620px layout: centered V2 logo or name fallback, the existing public Footer presentation as header slogan, common public design tokens, safely escaped plain-text content rendered by the shared renderer as explicit paragraphs/short breaks, a button matching the site, and a single configurable three-line footer. The preview and real mailable use this exact renderer; CTA buttons have 28 px of inline spacing above them and 40 px of inline-cell padding adds robust breathing room before the footer divider. `Emails > Configuration globale` is limited to name, optional logo and footer text; old e-mail-only colour/year/secondary-footer values are ignored and cleaned on update. Old literal `\\n` overrides are forward-normalized to real line breaks. Templates are always deliverable when their application event occurs; the obsolete activation control and database column are removed. The history is linked to the real `jobs`/`failed_jobs` records and provides safe details, filters, counters, contextual retry/cancel/release actions and explicit sent/failed/cancelled/expired states; it does not offer accidental resend of delivered e-mails. A daily controlled retention Cron purges only cancelled/expired entries after 60 days, while sent and failed records remain audit history. On o2switch preproduction, user Cron runs every minute through a non-blocking `flock`-guarded finite worker; it reconciles orphaned pending journal rows first, then uses `retry_after=90`, a 75-second worker timeout and job-level `30/120/300` progressive backoff. The contact end-to-end flow is validated: the public form returns immediately, its job waits in queue, Cron sends it automatically, the delivery history becomes `sent`, no worker persists and `failed_jobs` remains empty. Verification, password reset/change and claim emails share the same queued policy. `Emails > Configuration > Envoyer un e-mail de test` remains synchronous without a queue job, confirms SMTP acceptance in the BO or returns/logs an actionable sanitised error, and never exposes credentials. The transport selector, obsolete primary-administrator address and unused introduction field are absent; the recipient, acknowledgement option and confirmation message are managed only in `Contact > Réglages`.

Email rendering update: delivered CTA buttons use the e-mail-safe table/cell `bgcolor` pattern with 28 px of inline top spacing, plus a VML rounded-button fallback for Outlook’s Word engine; the 620 px transaction block has 12 px rounded top and bottom cells and separated table borders, preserving the rest of the approved layout.

Latest editorial sidebar UI: the existing SSR/Filament sidebar configuration now renders as a differentiated, compact editorial rail. Desktop gives the article a 70/30 layout; related articles and restaurants use responsive V2-media thumbnails, the local-search, correction, proximity, exploration, sharing and contact blocks each have a distinct lightweight treatment, and mobile keeps only the TOC before the article. The proximity CTA requests browser location only after an explicit click and falls back to the existing directory search.

Latest back-office media: restaurant media previews now preserve the whole image rather than crop it or upscale it: their HTML dimensions match the delivered variant (480 × 270 for restaurant 7699), rather than the 2880 × 1620 original. The first ordinary photo is visibly labelled as the cover, while explicit up/down controls persist and audit gallery order changes; specialty fallback thumbnails remain separate and cannot become a cover. An editor may now directly add JPEG/PNG/WebP photos to a restaurant, then promote a photo by ordering or detach it without deleting its V2 media-library asset; an unnecessary specialty fallback can be detached too. The authenticated Playwright flow verifies the reported restaurant (ID 7699) exposes those controls without browser errors.

Latest cleanup: the obsolete legacy Geography runtime has been removed after a preproduction data/dependency audit. `locations` (1,971 legacy-term rows) and `restaurant_location` (7,613 historical links) contained only legacy identifiers, hierarchy and labels; all linked restaurants have structured `city_name`, while the 168 city-slug cutover redirects (including two approved homepage fallbacks) already live independently in `redirect_rules`. Public city, administrative, nearby-city and sparse facet systems remain exclusively structured-data/resolver based. The forward-only migration removes both tables; historical create/cutover migrations remain for migration history only.

Latest Quick audit: completed on preproduction with no restaurant business write detected. Quick's official server-rendered Next.js directory payload yielded 198 restaurants, all explicitly marked halal in the per-restaurant source rows; 2 are exact V2 matches, 7 are update proposals, 3 remain probable, 186 are missing, and no duplicate or scrape error was found. The reusable command retains its raw snapshot privately under `storage/app/audits/quick/`; versioned summaries are `docs/generated/quick-restaurants-audit.csv` and `.md`.

Latest Quick sync: 186 official Quick restaurants were created and 12 reviewed matches (including the three formerly probable matches) were refreshed on preproduction. All 198 are assigned to existing `Fast-food`, with only existing feature mappings; all retain the official ARGML sentence. The immediate second run created and changed zero restaurant rows.

Latest Quick media: the reviewed Quick logo is normalized without cropping to a 1440 px maximum WebP original, with the regular 480/960/1440 WebP derivatives. It is associated as normal first gallery media (not a fallback) to the 198 current official Quick records, so the public cover/card and back-office media management use the standard path.

Latest back-office timezone: Filament explicitly presents and edits date-times in `Europe/Paris`, including daylight-saving transitions. Laravel technical instants remain UTC; no existing V2 data was rewritten.

Latest: city + service SEO facets now reuse the sparse specialty-facet engine and the existing `restaurant_feature` relation. `city_service_seo_pages` stays empty until an administrator configures a combination; only open rows become canonical, indexable, sitemapable SSR landings and city links. The shared Facettes SEO screen switches between Specialty and Service opportunities without rendering a city × term matrix. The V2 category/service slug audit found no collision.

Latest geographic SEO: city identity is now the canonical INSEE `city_code`, with `city_name` retained for display. Homonyms use a precise department-suffixed URL and their former unsuffixed page is a noindex disambiguation page. The local administrative resolver adds region and department pages, direct internal links, canonical visible/JSON-LD breadcrumbs and sitemap eligibility without legacy Geography or extra restaurant columns. The preproduction audit detects 1,899 city pages, 97 departments and 17 regions; at the global threshold of 5, 297 city, 93 department and 16 region pages are indexable. The three real city/department collisions are resolved automatically as `indre-36`, `mayenne-53` and `vienne-86`, while Paris and equivalent DOM territories remain single pages. The two migrated SEO overrides remain sparse, on canonical Marseille (13055) and Paris (75056) codes. City pages now also expose an SSR « Villes aux alentours » block from locally persisted official commune centres, without restaurant-coordinate derivation or runtime remote calls; its global radius and result cap are configurable in Settings and invalidate the cache cleanly. City + specialty facets are now independently sparse and closed by default: only explicit `open` configurations are landing pages, sitemapable and linked from their city; filters remain discovery controls for every other combination.

Restaurant details now reuse those same city and administrative resolvers for their visible breadcrumb and `BreadcrumbList` JSON-LD: `Accueil > Restaurants > région > département > ville > restaurant`, with precise homonym URLs, resolver-decided department collisions and no redundant Paris/DOM level. Restaurant canonicals and geographic routes are unchanged.

Public-launch prerequisite: the first comment or restaurant review from an e-mail address must be confirmed through a signed, expiring link before that contribution can be approved. The current pending/moderation workflow alone does not prove ownership of the submitted e-mail address.

Latest admin validation: the dedicated preproduction test administrator validates authenticated Filament flows on desktop and mobile. The City SEO table search, editor opening and override saving are covered; save audits retain only structured city metadata.

Authenticated BO test access: the local-only `PREPROD_ADMIN_EMAIL` / `PREPROD_ADMIN_PASSWORD` environment variables designate the dedicated preproduction test administrator. They are mandatory for authenticated Playwright coverage and are never stored in Git.

| Area | Status | Notes |
|---|---|---|
| Architecture | DECIDED | Laravel 13 / PHP 8.4 / Apache / MariaDB / no Docker |
| Restaurations/imports legacy | DECIDED | Toute restauration BDD, reconstruction/réensemencement V2 ou import/réimport legacy exige deux confirmations explicites distinctes du propriétaire dans la conversation courante : cadrage puis feu vert immédiat avant écriture. |
| Starter documentation | DONE | Initial Codex handoff created |
| Legacy SQL inventory | BASELINE | Must be reproduced by migration tooling |
| htaccess redirect inventory | IN PROGRESS | Parser included; application importer not built yet |
| Preprod SSH access | PARTIAL | SSH alias `top-halal-preprod` configured locally; still need database credentials/scope |
| Server audit | DONE | Audit saved to `docs/generated/server-audit.txt`; PHP 8.4 is functional via `/opt/alt/php84/usr/bin/php`; default PATH PHP remains 8.1.34 |
| Git repository | DONE | Local Git initialized with `origin` set to `git@github-tophalal-codex:pamayo91/top-halal-v2.git`; `main` and `develop` pushed to GitHub |
| Preprod GitHub deploy key | DONE | Dedicated deploy key works with `git@github-tophalal:pamayo91/top-halal-v2.git`; server-side read access tested |
| Preprod deployment strategy | DECIDED | Deploy via SSH and Git pull from `develop`; app checkout must be outside DocumentRoot and Apache must expose only Laravel `public/` |
| Preprod paths | DECIDED | Application path confirmed: `/home/meyo5199/top-halal-v2`; future DocumentRoot confirmed: `/home/meyo5199/top-halal-v2/public`; DocumentRoot not changed yet |
| Preprod clone | DONE | `develop` cloned to `/home/meyo5199/top-halal-v2`; Composer dependencies installed with explicit PHP 8.4; no `.env` created and DocumentRoot unchanged |
| Laravel bootstrap | DONE | Official Laravel 13 project generated by Composer on preprod with PHP 8.4; neutral homepage, `/health`, PHPUnit tests and Playwright scaffold added |
| App DB connection | DONE | Preprod `.env` configured server-side only; `meyo5199_top_halal_v2` read/write verified with the dedicated app user |
| Legacy DB connection | DONE | Existing `meyo5199_th` database uses dedicated SELECT-only user and WordPress prefix `tp_`; SELECT works and INSERT/UPDATE/DELETE/ALTER/DROP are denied |
| Migration: restaurants | DONE (pilot) | Ten deterministic listings migrated and idempotence verified. Opening-hours audit found no usable legacy schedule; no full import authorized. |
| Migration: taxonomies/geography | RETIRED | Historical pilot Geography terms were removed after audit; active taxonomy relations are categories and features only. |
| Migration: articles/pages | DONE (pilot) | Five posts and five pages migrated idempotently; PHP and Playwright desktop/mobile validations are green. |
| Migration: comments | DONE (pilot) | Aggregate audit completed; ten deterministic approved/pending editorial comments migrated idempotently to migrated articles/pages only. Spam, pingbacks, reviews and all non-pilot comments remain untouched. |
| Migration: reviews | DONE (pilot) | Eight deterministic ListingPro reviews migrated idempotently; three malformed/unrated links reported and skipped. |
| Migration: media | DONE (full migration) | Final idempotence run `ab6713de-164a-4216-b320-4cb143e1b184` created no record. 412 former missing inline sources were recovered from the local `wp-contenu` legacy tree; only three 404 sources remain explicit anomalies. No V2 HTML references legacy uploads. The 2026-08-31 V2-only relationship repair restored 892 `restaurant_media.media_asset_id` links with no conflict; O Sha and the repair idempotence pass are validated on preproduction. Public delivery URLs are checksum-versioned to prevent the host cache from mixing distinct media; the remaining editorial HTML URLs are normalized by a V2-only idempotent command. |
| Redirect manager | DONE | 454 application rules active after import; 3 infrastructure rules remain Apache-owned, one normalized duplicate and two manual-review rules are reported. Preproduction exact/regex/query browser checks and PHP suite are green. |
| Public design system | DONE | Blade SSR mobile-first, design tokens locaux, navigation et gabarits publics validés sur préproduction ; les cadres d’images des listes blog, de l’accueil et de l’annuaire restaurant sont désormais uniformes et recadrés |
| Restaurant frontend | DONE | Accueil, blog, collections, fiches, galerie, avis/commentaires et sortie opaque sont validés. Les fiches n’affichent que JPEG/PNG/WebP ; la passe V2 du 2026-09-03 a retiré 5 relations vidéo et 5 assets/fichiers orphelins sur 2 fiches, promu les images restantes sans laisser de fiche sans photo, puis confirmé l’idempotence. |
| Référentiel spécialités | DONE | `Burger`, `Brunch` et `Grillades` sont ajoutés comme catégories V2 versionnées ; ils apparaissent dans les filtres, l’ajout public et l’administration, et sont suggérés par la recherche avant toute association à une fiche publiée. |
| Illustrations de spécialités | DONE | 24 illustrations WebP 1200×800, au nom normalisé, sont liées aux spécialités et 7 380 miniatures-only sont affectées sans créer de couverture. La source Fast-food a été remplacée et ses 6 700 miniatures concernées mises à jour de manière idempotente. Après contrôle de 0 relation restante, la spécialité Mauricienne a été retirée sur demande du propriétaire ; la gate complète est verte. |
| Search/geolocation | DONE | Recherche V2 SSR à double champ partagée accueil/annuaire : Paris par défaut, villes publiées depuis `city_name`, suggestions spécialités/restaurants, priorité locale et géolocalisation uniquement sur action volontaire ; combinaisons de recherche conservées en `noindex,follow`. |
| Accounts/claims | DONE (pilot) | Auth Laravel, changement obligatoire des comptes legacy, claims et modération technique validés ; aucune migration massive utilisateur autorisée. |
| Admin/moderation | DONE | Filament 5 sur `/admin`, modules opérationnels, audit, réglages et modération validés par PHP et Playwright desktop/mobile sur préproduction. La section Utilisateurs permet désormais à un administrateur actif de créer un compte et de lui attribuer le rôle Administrateur, avec mot de passe initial confirmé et changement obligatoire activé par défaut ; aucun secret n’est audité. Le conteneur est fluide sur écran étroit ; la liste des restaurants affiche la date de publication/ajout et ouvre les fiches les plus récentes. |
| Qualité back-office | IN PROGRESS | Normalisation déterministe de texte plain-text, actions « Voir sur le site » et amélioration ciblée des recherches Filament en cours de validation. Les administrateurs actifs disposent d’un raccourci SSR « Éditer » vers la fiche restaurant, l’article ou la page publique consultée, sans asset ni requête supplémentaire pour les visiteurs. |
| Intégrité données migrées | DONE | Audit legacy/V2 des dates, reprise idempotente de `published_at` et des dates média, 32 payloads géographiques malveillants non associés supprimés de V2 ; rapport dans `docs/generated/data-integrity-audit.md`. |
| Audit adresses / GPS | DONE (read-only) | Les 7 704 restaurants V2 et la source WordPress ont été audités sans modification métier ni géocodage. Le blocage principal est l’absence totale de remplissage des colonnes V2 `city_name`/`postal_code` : 4 234 paires CP/ville sont seulement extractibles de l’adresse brute. Rapport et échantillon dans `docs/generated/address-gps-audit.md` et `address-gps-sample.csv`. |
| Pilote Géoplateforme | DONE (sans écriture métier) | 100 restaurants représentatifs interrogés via l’API publique BAN, avec cache, timeout et rate limit. Les résultats sont dans `docs/generated/geocoding-pilot.md`; aucune donnée restaurant, GPS ou Geography n’a été modifiée. |
| Enrichissement adresses | HISTORIQUE | Les rapports d’enrichissement précédents restent archivés, mais leurs métadonnées de qualification/provenance ont été supprimées du modèle. Les adresses legacy et GPS existants restent préservés. |
| Qualification GPS / proximité | REMPLACÉ | `proximity_status` et la couche de confiance/précision ont été supprimés. « Autour de moi » utilise désormais exclusivement latitude/longitude non nulles et dans les plages valides. |
| Consolidation adresses — correctif de persistance | DONE | Les champs administratifs et `address_line1` manquants sont maintenant persistés sans modifier l’adresse historique ni les GPS. Le compteur Phase 5 de 5 022 était un compteur de réponses worker, pas un total BDD ; contrôle dans `docs/generated/address-consolidation-report.md`. |
| Résolution des exceptions adresses | DONE | Phase 5.1 : 34 des 65 exceptions ont été structurées de façon sûre ; 31 restent explicitement classées (3 inutilisables, 3 ambiguës, 5 hors France, 20 suspectes/tests) dans `docs/generated/address-exceptions-report.md`. |
| Composant adresse intelligent | DONE (Phase 6B) | Sélection Géoplateforme obligatoire et résolue côté serveur pour les créations/remplacements, composant partagé public/propriétaire et Filament, code INSEE masqué du formulaire public, déplacement de marqueur GPS-only sans reverse geocoding ni réécriture de l’adresse. Le modèle ne conserve que l’adresse structurée et les coordonnées utiles ; `address` legacy reste intacte. |
| Simplification définitive de localisation | DONE | La migration `2026_09_02_001100` a retiré les 12 colonnes de qualification/géocodage de migration et leurs index, sans modifier `address` ni les données structurées/GPS existantes. Vérification préproduction : schéma conforme, 7 620 restaurants inchangés ; 39 tests PHP ciblés / 247 assertions et la gate complète (84 sentinelles desktop/mobile) passent. |
| Gate non-régression préproduction | DONE | La baseline stricte conserve `restaurants >= 7 618`, `media_assets >= 1 459`, `restaurant_media >= 880` et, après la suppression définitive auditée de 376 comptes explicitement confirmée le 2026-09-06, `users >= 169`. Les 87 suppressions définitives antérieures expliquent le seuil restaurant ; les deux propositions Playwright `pending` portent le total technique à 7 620. La gate complète (80 Playwright desktop/mobile) est verte après ces mises à jour justifiées. |
| Ajout public de restaurant | DONE | Parcours SSR en cinq étapes : adresse Géoplateforme, doublons informatifs, horaires, photos V2 d’au moins 300 px de large pour la couverture comme la galerie, statut `pending`, URLs sortantes privées et e-mail unique conservé à la fois comme contact de la fiche et contexte déposant. Préproduction validée par tests PHP, Playwright desktop/mobile et contrôle navigateur réel. Déploiement initial : `090c024` (2026-08-31). |
| Préproduction — reprise `address_line1` | DONE | 812 fiches strictement concordantes, puis 180 fiches validées manuellement avec suffixe historique visible, ont été corrigées uniquement sur `address_line1` (992 au total). Quatre lignes sans suffixe CP/ville explicite restent intactes. Tous les dry-runs, écritures et seconds passages (0 correction) ont protégé adresse brute, CP/ville/code INSEE, GPS et statuts. Rapports persistants : `docs/generated/address-line1-*.json` sur préproduction. |
| Préproduction — complétion Géoplateforme des adresses absentes | DONE | Sur 1 160 fiches sans les trois champs structurés, Géoplateforme a fourni 1 087 réponses complètes de précision voie/numéro : seule la structure administrative et la provenance ont été ajoutées. Les 73 restantes (62 imprécises, 5 absentes, 6 erreurs) restent intactes. Adresse brute, GPS et statuts ont été préservés ; second passage à 0 écriture. Rapports : `docs/generated/missing-structured-addresses-*.json`. |
| Cohérence validation GPS manuelle | REMPLACÉ | Les statuts `MANUAL`/`ELIGIBLE`/`REVIEW_REQUIRED` ont été supprimés avec la qualification historique. Un déplacement de marqueur modifie uniquement latitude/longitude. |
| Auto-géocodage GPS manquants | DONE (Phase 6A.2) | Après suppression manuelle des dernières fiches non géocodables, les 7 683 restaurants actifs possèdent tous un GPS. La repasse idempotente n’a ajouté ni modifié aucune coordonnée. Rapport : `docs/generated/missing-gps-autogeocoding-report.md`. |
| Corbeille restaurants | DONE | La suppression admin est un soft delete réversible, avec restauration, suppression définitive et vidage audité de la Corbeille. Les anciennes fiches archivées ont été déplacées dans cette Corbeille. |
| Enrichissement web restaurants | DONE (reprise contrôlée) | Checkpoints persistants, réservation de batch, preuves web privées, rapports CSV et garde-fous fermeture. Le batch réservé des IDs 172–271 est clôturé et consolidé dans `docs/generated/web-enrichment/batch-20260831-075919-consolidated.csv`; les alertes fermeture/conflit restent sans modification automatique. |
| Sidebar éditoriale Articles / Pages | DONE | Moteur Blade SSR commun, configurations globales distinctes, overrides sparse, Filament et validation préproduction desktop/mobile ; Articles ON par défaut, Pages OFF par défaut. |
| Advertising | TODO | Native/sponsored placements |
| Email | DONE (transactional preprod) | Laravel queued notifications, signed verification/reset, claims and technical test command validated; no real-recipient campaign. |
| AI provider abstraction | TODO | OpenAI + alternative providers |
| Automated news workflow | TODO | Disclosure configurable |
| SEO structural / routes | DONE | Canonical routes, slash policy, sitemap, environment-aware robots, 404/410, breadcrumbs, JSON-LD and facet policy validated on preproduction. Les fiches restaurant ont des directives meta robots paramétrables (noindex/none exclues du sitemap) et un titre par défaut nom/ville/première spécialité, surchargeable par `seo_title`. Nine approved technical/duplicate non-restaurant URLs are now redirected and excluded; `/blog` and `/mon-compte` are retained. Final visual design remains out of scope. |
| Géographie publique | DONE | Référentiel local `city_code → département → région`, URLs villes précises par code département pour homonymes, désambiguïsations noindex, pages région/département seuil 5 et breadcrumbs visibles/JSON-LD validés. Les collisions ville/département gardent la ville et suffixent automatiquement le département ; Paris et territoires équivalents sont mutualisés. |
| Playwright E2E | DONE | HTTPS preprod smoke passes on desktop/mobile for homepage, `/health`, 404, noindex, robots, cookies and sensitive paths |
| Non-régression permanente | DONE | 14 sentinelles V2 réelles enregistrées, dont une prévisualisation de proposition `pending` ; 17 tests PHP de conservation/intégrité/back-office et 108 tests Playwright desktop/mobile passent sur préproduction, avec contrôle final des médias, relations, compteurs, 500, console/réseau et logs Laravel. |
| Public exposure checks | DONE | `/`, `/health`, 404 and sensitive paths checked; `.env`, `composer.json`, `artisan`, `storage/`, `vendor/`, `.git/` are not publicly readable |
| Preproduction indexing protection | DONE | `X-Robots-Tag: noindex, nofollow` is active and `robots.txt` disallows all crawling |
| Legacy inventory | DONE | `legacy:inventory` ran against `meyo5199_th` via SELECT-only `legacy_wp`; reports are in `docs/generated/` |
| Migration mapping | IN PROGRESS | Restaurant pilot schema and selected IDs documented; other content mappings remain draft |
| PageSpeed/CWV gates | TODO | Representative templates |
| Production cutover | TODO | Full migration + delta + URL/redirect validation |
