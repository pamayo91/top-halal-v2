# Architectural & Product Decisions

## 2026-12-11 — D061 — Veille éditoriale OpenAI bornée, privée et sans persistance (COMPLET)

Le POC de veille est une primitive de service partagée et une intégration fournisseur externe : il est donc classé **COMPLET**, même sans écriture métier. La commande CLI `editorial:watch` appelle uniquement le contrat interne `EditorialWatchProvider`; l’adaptateur OpenAI Responses API est sélectionné par configuration serveur, de sorte que les futurs fournisseurs ne modifieront pas la logique de rapport/qualification. Aucun secret, header d’autorisation, corps brut contenant des données sensibles ou rapport n’est rendu publiquement.

L’exécution est volontairement sans persistance métier avec ou sans `--dry-run`; seuls les rapports techniques privés `storage/app/editorial-watch/` peuvent être écrits. La recherche web est imposée mais techniquement bornée par `max_tool_calls`, `max_output_tokens`, timeout et une seule tentative HTTP (aucun retry automatique). Le seuil `--max-cost` est préflighté contre le pire coût connu appels/sortie, puis le rapport expose une estimation calculée depuis `usage`; il n’est jamais décrit comme un plafond de facturation garanti.

Les sources exploitées sont exclusivement les annotations de citation et les sources de `web_search_call` retournées par Responses API. Une URL écrite par le modèle seule est écartée. Une proposition n’est retenue que si deux domaines distincts sont effectivement retournés, ce qui bloque indépendamment du score toute proposition insuffisamment corroborée. Aucune actualité non corroborée ne peut être présentée comme prête à rédiger.

## 2026-12-07 — D060 — Normalisation front-controller et gate SEO HTTP réelle (COMPLET)

Une requête publique explicite vers `/index.php` créait une seconde arborescence indexable parce que Symfony utilisait le script demandé comme base d’URL. La correction est volontairement bicouche : Apache identifie seulement la ligne `THE_REQUEST` reçue du client et redirige les GET/HEAD vers l’origine HTTPS connue en une seule étape ; le middleware Laravel placé avant les redirects historiques couvre tout contournement Apache, protège la génération d’URL et refuse les méthodes non sûres par 404 sans rediriger ni rejouer leur payload. Le sous-domaine `www` est ramené vers l’hôte production unique sans construire une Location depuis un Host non fiable. Le rayon global, les réécritures, canonical, sitemap, robots et toutes les familles publiques rendent ce changement COMPLET.

La gate `composer test:seo-structural` est un contrôle HTTP public déployé, complémentaire aux tests Feature/Playwright et à `composer test:regression`. Elle est obligatoire avant chaque promotion production, indépendamment du niveau du changement, puis immédiatement après chaque déploiement production. Les variantes URL encodées, de casse, de slash et de pagination constatées durant l’incident restent P1/P2 explicitement hors de cette correction et sont signalées sans être masquées par une normalisation opportuniste.

## 2026-11-30 — D059 — Une source 512 px pour l’icône du site (FAST)

La gestion BO ne présente qu’une icône de site source : un PNG 512 × 512. Les six artefacts déjà actifs sont d’abord conservés à l’identique dans le stockage persistant; aucun déploiement ne les régénère. Après un nouvel enregistrement seulement, le PNG original est conservé comme 512 px et les tailles 16/32/180/192 ainsi que l’ICO 16/32/48 sont préparés puis activés ensemble. Une URL PNG stable 512 px complète les URLs checksum du head pour la découverte par les moteurs. Cette évolution reste FAST : elle modifie un réglage global et son mécanisme de média, avec tests Feature et recette préproduction ciblée.

## 2026-11-30 — D058 — Favicons persistants avec import compact (FAST)

Les six fichiers actuellement actifs sont copiés une seule fois dans le stockage persistant et associés au réglage favicons; une référence déjà valide n’est jamais remplacée par un déploiement. Le BO remplace six dépôts indépendants et la restauration par une seule action d’import de un à six fichiers, identifiés sur leur contenu et leurs dimensions. Les fichiers non soumis conservent exactement leur référence existante. Le changement est FAST : stockage global, réglage et page Filament, sans changement de contrat public.

## 2026-11-30 — D057 — Pack favicon fourni préservé octet pour octet (FAST)

Le pack de six fichiers remis par le propriétaire remplace les variantes graphiques précédentes sans conversion ni régénération. Les six actifs par défaut sont copiés tels quels; une absence de réglage favicons signifie explicitement ce pack. Les mécanismes existants de remplacement individuel, restauration et synchronisation du fichier ICO restent inchangés. La validation porte sur les dimensions décodées et les SHA-256 réellement téléchargés depuis la préproduction.

## 2026-11-30 — D056 — Icône d’onglet simplifiée par taille (FAST)

Les PNG d’onglet et les trois résolutions ICO utilisent une silhouette dédiée, générée de façon déterministe à la taille finale, au lieu de réduire l’emblème détaillé. Le motif conserve vert foncé, or et ivoire mais supprime les détails non lisibles; une marge transparente d’un pixel est conservée à 16 px. Les icônes Apple et Android ne changent pas. C’est une correction visuelle du shell global de niveau FAST : tests ciblés, vérification réelle navigateur et déploiement préproduction uniquement.

## 2026-11-30 — D055 — Favicons persistants et versionnés (FAST)

Les six icônes de marque sont livrées dans public/images/favicons comme fallback avec le code. Les remplacements BO sont stockés sur le disque public persistant et référencés par le réglage favicons; ils ne passent pas par la médiathèque éditoriale car ce sont des artefacts de shell global. Le head et le manifeste référencent des URLs checksum immuables, tandis que /favicon.ico est routé explicitement avec no-cache afin de toujours refléter l’ICO actif malgré le bypass Apache habituel des fichiers statiques. Le changement touche le shell global, la route publique et les réglages mais reste borné à ces artefacts : niveau FAST, avec tests Feature et recette BO/public préproduction.

## 2026-11-26 — D054 — Idempotence de la proposition publique et identité déposant minimale

La proposition publique est une modification **COMPLET** : elle touche à la persistance, aux médias, aux e-mails transactionnels et au contrôle d'identité. Chaque rendu de formulaire porte un UUID aléatoire, unique en base, conservé lors d'une reprise POST. Une nouvelle soumission est donc distincte ; la répétition exacte du même POST après une réponse perdue renvoie seulement à la confirmation initiale, sans deuxième restaurant ni e-mail. Cet UUID ne constitue jamais une preuve d'identité. Une adresse saisie anonymement reste soumise à la vérification par soumission ; seule une session authentifiée prouve l'identité. Lorsqu'aucun nom personnel n'a été demandé, le BO affiche l'e-mail comme libellé de secours sans écrire de faux nom.

## 2026-11-02 — D053 — Défense anti-spam des vérifications de contribution

Les soumissions anonymes qui demandent une vérification e-mail de contribution sont protégées avant écriture par le honeypot existant, un jeton chiffré émis au GET avec délai minimal, des quotas IP/e-mail à clés HMAC et une empreinte unique de la vérification pending. L’empreinte comprend type, cible, e-mail normalisé et payload utile; la contrainte unique BDD est le rempart concurrent. Un duplicate pending ne crée ni token, ni journal de livraison, ni job, ni e-mail. Les comptes authentifiés ou détenteurs d’une preuve d’identité gardent leur flux direct sans vérification e-mail. Le renvoi explicite d’un lien expiré reste un flux séparé et limité par objet/IP.

## 2026-10-29 — D052 — Défense anti-spam Contact en amont et atomique
## 2026-10-29 — D052 — Défense anti-spam Contact en amont et atomique

La soumission Contact est une modification **COMPLET** (sécurité, persistance, queue et e-mails). Le honeypot existant est conservé et complété par un jeton chiffré de chargement avec délai minimal, trois limites indépendantes (IP courte/longue et e-mail haché) et une empreinte de contenu. Une contrainte unique BDD sur l’empreinte, libérée transactionnellement après une heure, constitue le dernier rempart contre les requêtes identiques concurrentes. Les refus anti-spam silencieux n’atteignent ni `contact_messages`, ni Email Delivery Logs, ni la queue. Les en-têtes `X-Forwarded-For` ne sont pas implicitement dignes de confiance : seule la configuration Laravel explicite des proxies peut modifier l’IP visiteur.

## 2026-10-18 — D051 — Activation GA4 production par settings uniquement

La production utilise la révision GA4 validée en préproduction, promue sans migration ni dépendance. L’activation ne modifie que les deux réglages génériques déjà prévus : l’état activé et l’identifiant de mesure, qui ne sont ni versionnés ni dupliqués dans le code. Aucun événement métier, tag additionnel, GTM, Ads ou mode debug n’est ajouté. Les contrôles navigateur de production confirment le Basic Consent Mode, l’unique page view minimisée et le retrait effectif du consentement.

## 2026-10-17 — D050 — Cookies GA4 explicitement Secure et Mesures améliorées désactivées

La propriété GA4 a été réglée manuellement par son propriétaire pour désactiver les Mesures améliorées ; la validation réseau confirme qu’aucun événement automatique ni URL avec query string n’est désormais émis. Le loader ajoute `cookie_flags: 'SameSite=Lax;Secure'` au `config` du flux unique, option officielle de gtag.js, sans modifier le domaine automatique, le chemin `/` ou l’expiration de 183 jours. Chromium confirme le drapeau `Secure` pour les deux cookies GA4. Ce correctif est FAST : une unique option de configuration d’un tiers global, validée par build, tests ciblés et parcours réels complets en préproduction ; il ne nécessite pas une nouvelle gate COMPLETE.

## 2026-10-17 — D049 — Enhanced Measurement GA4 à décider avant activation production

La validation initiale de la propriété GA4 réelle avait révélé qu’Enhanced Measurement générait automatiquement `view_search_results` avec l’URL complète d’une recherche. Le propriétaire a ensuite désactivé ce réglage dans la propriété ; la validation réseau D050 confirme la disparition de cette collecte. Le `page_view` explicite Top-Halal reste minimisé. Le Measurement ID reste exclusivement en configuration serveur et n’est pas documenté.

## 2026-10-17 — D048 — GA4 direct, Basic Consent Mode et page view minimisée

Le loader public `analytics-loader.js` ne reçoit un ID depuis le rendu SSR que lorsque `AnalyticsSettings::isConfigured()` est vrai. Il relit le consentement first-party existant, attend `load` puis une période idle (fallback court), et ne crée `dataLayer`, `gtag` ni le script `gtag.js` que pour `granted`. Il est idempotent, crée `config` une seule fois avec `send_page_view: false`, puis un unique `page_view` explicite dont `page_location` et `page_referrer` ne contiennent ni query string ni fragment. La configuration GA4 restreint les cookies au chemin `/` et à 183 jours, et désactive Google signals. Après opt-in, Consent Mode v2 reçoit `analytics_storage: granted` et toutes les finalités publicitaires à `denied`; avant opt-in, aucun tag ni ping Google n’existe : il s’agit bien du mode Basic. Un retrait nettoie les seuls cookies `_ga` accessibles, envoie le refus si le tag est présent puis recharge une fois dans un document sans tag. Le changement est COMPLET car il ajoute un tiers, une CSP publique et une primitive globale sur toutes les pages.

## 2026-10-17 — D047 — Consentement Analytics first-party avant tout chargement GA4

Le consentement est une primitive publique minimale et versionnée : `AnalyticsConsent` normalise l’état serveur `unknown`, `granted` ou `denied`, tandis que le module Vite `analytics-consent.js` est l’unique API frontend (`analyticsConsentState`, `setAnalyticsConsent`, événement `top-halal:analytics-consent-changed`). Le cookie first-party `top_halal_analytics_consent_v1` ne contient que le choix, est émis côté navigateur avec `Path=/`, `SameSite=Lax`, `Secure` en HTTPS et 183 jours pour l’acceptation comme le refus. Le bandeau SSR n’est rendu que si `AnalyticsSettings::isConfigured()` et si l’état est inconnu ; le footer ouvre un dialogue natif réversible. Aucune bibliothèque CMP, aucune requête ni identité Google, aucun chargement GA4/gtag/GTM, cookie Google ou adaptation CSP n’est admis dans cette étape. Une étape future pourra écouter l’événement et charger GA4 uniquement après `granted`, de façon différée. Changement classé FAST : primitive frontend publique transversale mais sans tiers, donnée métier ni modification de sécurité/CSP.

## 2026-10-16 — D046 — Configuration GA4 préparée sans activation frontend

Les réglages non secrets `analytics.ga4.enabled` et `analytics.ga4.measurement_id` utilisent la table générique `settings`; aucune table, colonne, clé API ou secret Google n’est nécessaire. `AnalyticsSettings` est l’unique accès applicatif prévu, avec cache et invalidation à chaque modification de ces clés. L’activation BO reste sans effet sur le frontend tant que la future étape distincte de consentement et de chargement différé n’est pas validée : aucun script Google, cookie Analytics, changement CSP ou identifiant dans le HTML public n’est autorisé ici. Ce changement est classé FAST : logique de réglage globale bornée, sans migration ni modification de surface publique.

## 2026-10-14 — D045 — Validation proportionnée selon trois niveaux : MICRO / FAST / COMPLET

La profondeur de validation est choisie après inspection du code existant et avant de définir les tests. Elle dépend du risque réel et du rayon d’impact du changement effectif, jamais du seul nombre de lignes du diff. Toujours retenir le niveau le plus faible qui couvre correctement ce risque, sans surtester parce qu’une gate existe ni sous-tester un petit diff sensible. En cas de doute entre deux niveaux, retenir le niveau supérieur.

Une modification **MICRO** est locale, clairement bornée, à faible risque et sans changement de logique métier : par exemple CSS local, espacement, alignement, responsive limité, typographie, couleur, libellé, icône, markup Blade sans changement de comportement, correction visuelle isolée ou documentation. Elle ne modifie ni schéma ou données métier, migration/import, authentification/session/permissions/Policy/ownership/claims, logique métier, queue, e-mail transactionnel, upload/storage, sécurité critique, dépendance, route métier, SEO structurel, resolver géographique, recherche ou service partagé critique. Sa validation obligatoire est l’inspection du diff, le contrôle syntaxique/build si le type de fichier l’exige et la vérification ciblée de la surface modifiée ; une retouche publique impose un contrôle navigateur réel de la page et du breakpoint pertinents, avec vérification console/réseau. Desktop et mobile sont contrôlés si la retouche est responsive, et une seconde page seulement si le composant partagé est concerné. Snapshot, `composer test:regression`, suite PHP/Playwright globale et nouveau test automatisé ne sont pas requis par défaut.

Une modification **FAST** est fonctionnelle mais limitée et maîtrisable : petite logique PHP ou contrôleur, JavaScript local, composant partagé à périmètre borné, correction de formulaire sans règle métier sensible, petite évolution front, SEO dynamique limité, petite route non structurelle, bug ciblé ou changement de plusieurs fichiers d’un même domaine. Elle exige l’inspection du diff, les tests unitaires/Feature ciblés quand le serveur est touché, le build Vite si les assets changent, un Playwright ou contrôle navigateur ciblé si le parcours utilisateur change, la validation préproduction de ce parcours et le contrôle des erreurs Laravel/navigateur pertinentes. La gate complète n’est pas automatique : elle devient obligatoire seulement si l’inspection révèle un impact transversal, une primitive globale, plusieurs familles de pages, une régression mal bornée par les tests ciblés, un domaine sensible ou tout autre motif de surclassement.

Une modification **COMPLET** est importante, sensible, structurelle ou à large rayon d’impact. Elle s’applique par défaut à toute modification effective du schéma, des migrations, de transformations/suppressions de données ou d’imports ; de l’authentification, des sessions, permissions, Policies, ownership, claims ou comptes ; de la sécurité ; d’un workflow métier critique ou de la persistance/règles métier d’un formulaire ; des e-mails transactionnels, queues/jobs, upload/storage avec mutation métier, dépendances, architecture ou service central partagé ; d’une suppression de fonctionnalité ou de données ; du SEO structurel (canonical, sitemap, robots, redirects), de la résolution géographique ou de toute évolution susceptible d’affecter de nombreuses familles de pages ou de rester invisible avec les seuls tests ciblés. Elle exige l’inspection du diff, les tests ciblés du domaine, PHP/Feature, build frontend et Playwright/E2E adaptés, validation réelle en préproduction, contrôle des erreurs Laravel et des erreurs navigateur/réseau, puis le snapshot pré-déploiement et `composer test:regression` complet avec ce snapshot. Elle ne peut pas être déclarée terminée si cette gate échoue.

Si le périmètre découvert pendant l’implémentation est supérieur à l’estimation, le changement est automatiquement surclassé de MICRO vers FAST puis vers COMPLET. Le surclassement est libre dès qu’un risque apparaît ; le déclassement n’est possible que si l’inspection démontre que le risque supposé n’existe pas. La classification porte toujours sur le changement réellement réalisé : une marge locale peut rester MICRO, mais devient FAST ou COMPLET si sa seule correction modifie une primitive globale.

## 2026-09-29 — D044 — Les horaires de nuit et chevauchants restent littéraux

Les horaires saisis conservent les heures indiquées par le contributeur ou l’administrateur. Une fermeture antérieure à l’ouverture désigne une fermeture après minuit, y compris `00:00`, sans suffixe de présentation ajouté. Les plages qui se chevauchent ne sont pas corrigées ni rejetées ; seule une plage dont les deux heures sont identiques est vide et reste invalide. Cette règle est centralisée dans `RestaurantHours` et s’applique au formulaire public, à l’éditeur déposant et à Filament.

## 2026-09-28 — D043 — Gate de régression par snapshot de déploiement

Les données métier de préproduction sont modifiables depuis le BO et ne sont jamais des fixtures immuables. La gate compare les compteurs post-déploiement au snapshot explicitement pris avant ce déploiement et vérifie des invariants dynamiques (relations orphelines, assets référencés, stockage V2). Les surfaces navigateur sélectionnent un contenu publié pendant le run. Aucune baseline métier permanente ou refresh quotidien n’est requis.

## 2026-09-28

### D042 — Suppression éditoriale réversible et règle SEO liée

Articles et Pages sont supprimables uniquement par soft delete depuis une corbeille dédiée. Une URL publique supprimée reçoit une règle centrale choisie par l’administrateur (301/302 avec destination, ou 404/410 terminal sans destination), liée explicitement au contenu supprimé. La restauration désactive seulement cette règle automatique après contrôles de slug et de conflit ; la suppression définitive conserve la règle afin de préserver le comportement SEO historique. Les brouillons jamais publiés n’en créent pas.

## 2026-09-19

### D041 — Avis : propriété effective et identité publique ne se déduisent pas du droit d’édition ou du nom de compte

L’interdiction d’auto-avis utilise `RestaurantPolicy::mayReviewRestaurant`, négation de la requête centrale des fiches actuellement représentées : claim approuvée, paternité legacy exacte ou soumission encore gérable. Elle ne transforme pas un déposant non-gérant en owner et ne modifie pas `manage` ; elle interdit seulement son conflit d’intérêt sur sa propre fiche. La même règle est vérifiée avant toute création ou envoi d’e-mail.

Le préremplissage d’un avis ne déduit jamais une identité humaine du nom commercial d’une fiche ni d’une comparaison heuristique. Pour un compte lié à un restaurant, seules les valeurs humaines explicites `restaurant_claims.full_name` ou `restaurant_submissions.owner_full_name` sont suggérées ; sans elles, le champ reste vide. Les comptes sans relation restaurant peuvent conserver leur nom de compte choisi.

## 2026-09-18

### D040 — Une session déposant ne vaut pas ownership pour une revendication

La claimability reste déterminée exclusivement par les ownerships approuvés, une relation historique exacte et les claims actives incompatibles ; une `restaurant_submissions.user_id` de déposant non-gérant ne la bloque jamais. Lorsqu’un tel compte est authentifié, son dossier de première revendication reste complet mais est relié au `User` de session, dont l’e-mail est affiché sans pouvoir être modifié. L’approbation réutilise ce compte actif sans créer de compte, token ou activation. Cette distinction ne transforme pas le déposant en restaurateur avant l’approbation.

### D039 — Un éditeur métier commun pour les gestionnaires de fiche

La route compte de modification appelle une seule policy (`RestaurantPolicy::manage`) et un seul orchestrateur transactionnel (`ManagedRestaurantUpdater`) pour les déposants encore habilités, claims approuvés et paternités historiques exactes. Les services existants restent les sources de vérité pour horaires, localisation et médias ; l’interface ne possède pas de logique de persistance divergente selon le profil.

Les rubriques éditables sont les données métier de la fiche. Les champs de gouvernance — statut, slug, SEO, modération, doublons, identifiants, relations et snapshots — restent exclusivement administratifs. `contact_email` est aussi exclu : l’adresse unique du `User`, confirmée depuis le profil, demeure la seule référence active.

### D038 — Une adresse de référence compte/restaurant, synchronisée par droits actuels

Top Halal ne crée pas d’e-mail professionnel indépendant dans les formulaires de fiche. L’adresse du `User` est modifiable seulement depuis « Mon profil et sécurité », après mot de passe courant, lien signé et token aléatoire hashé de 24 heures. Le changement n’est effectif qu’à la confirmation atomique ; l’ancienne adresse reçoit ensuite une alerte de sécurité.

`restaurants.contact_email` est la seule copie active autorisée. À la confirmation, elle est remplacée sur les fiches que le `RestaurantPolicy` reconnaît encore comme représentées par l’utilisateur : claim approuvé, paternité historique exacte ou dépôt toujours gérable. Les e-mails de `restaurant_submissions` et `restaurant_claims` restent des instantanés d’audit : ils ne fondent jamais un droit et ne sont pas réécrits. Un déposant ayant perdu sa gestion après une revendication approuvée ne modifie donc pas la fiche transférée.

## 2026-09-16

### D037 — General Sans auto-hébergée pour le front public

Le front public utilise General Sans comme police principale. Une seule WOFF2 variable officielle (axe 200–700) est conservée sous `resources/fonts/general-sans/`, avec sa licence ITF Free Font License 2.0. Elle est servie par les assets Vite du domaine Top-Halal avec `font-display: swap`; ni API Fontshare, ni Google Fonts, ni autre domaine tiers ne participent au rendu. Le back-office Filament reste indépendant.

## 2026-09-13

### D036 — Les liens expirés restent vérifiables par leur jeton hashé

Les liens publics de vérification et d’activation conservent leur URL temporairement signée lors de l’envoi, mais la page de destination s’appuie aussi sur le jeton aléatoire 64 caractères hashé par objet afin de pouvoir distinguer, après l’expiration de la signature, un lien réellement expiré d’un lien inconnu. Un hash de jeton consommé est conservé avec un état final non utilisable uniquement pour rendre le clic idempotent. Un renvoi remplace ce hash sous contrôle de débit; il invalide donc immédiatement le lien précédent. Aucun état final ou compte désactivé ne redevient éligible par cette voie.

### D035 — L’activation de déposant dépend de la connectabilité réelle

La confirmation d’une proposition retrouve l’unique `User` par e-mail sans tenir compte de la casse. Un lien d’activation n’est créé que pour un compte à l’état `active` qui n’est pas encore normalement connectable : `login_enabled=false` ou `must_change_password=true`. La connectabilité normale exige `login_enabled=true`, `status=active` et `must_change_password=false`; le hachage de mot de passe ne constitue donc jamais un indicateur d’activation. Un compte déjà connectable conserve strictement son mot de passe, ses flags, rôle et droits, et ne reçoit aucun nouveau token. Une identité avis/commentaire reste non connectable après confirmation de la proposition et son e-mail d’activation ; seule la validation du lien et le choix du mot de passe activent ce même `User`, ce qui préserve ses contributions. Un compte administrativement `disabled` n’est jamais réactivé par une proposition publique.

### D034 — Les identités contributrices historiques ne sont pas des comptes connectables

L’ajout de `login_enabled` avait appliqué sa valeur par défaut aux comptes déjà migrés, y compris aux 77 identités n’ayant comme activité V2 fiable qu’un avis ou commentaire. Une migration idempotente désactive seulement ces comptes `user` migrés, non vérifiés et jamais activés, après exclusion stricte des claims, dépôts et relations `legacy_restaurant_authorships`. Le rapprochement contribution/utilisateur utilise exactement l’identifiant WordPress ou l’e-mail déjà employé par le BO. Elle ne modifie ni rôle, ni mot de passe, ni contenu, ni relation restaurant.

### D033 — L’accès technique n’est pas attribuable depuis le BO Utilisateurs

Le formulaire « Utilisateurs » ne rend ni n’accepte le choix du rôle technique. Toute création effectuée depuis ce BO force `user` et toute édition préserve le rôle déjà stocké ; l’interface ne permet donc ni promotion ni rétrogradation `admin`. Les administrateurs existants conservent leurs droits, mais la désignation d’un administrateur relève d’un chemin opérationnel distinct et délibéré. Cette contrainte ne modifie aucun profil métier, claim, soumission ou relation restaurant.

### D032 — Profils utilisateurs calculés, droits restaurant relationnels

Le rôle stocké ne représente que l’accès technique : `admin` ou `user`. Le rôle historique `restaurant_owner` est retiré car il était attribué aux déposants non-gérants sans créer ni ownership ni permission. Le BO calcule son profil primaire à partir des seules relations V2 : `Administrateur` pour `admin`, `Restaurateur` pour un claim approuvé ou une relation exacte `legacy_restaurant_authorships`, `Déposant` pour une soumission liée (avec le détail gérant déclaré), et `Utilisateur` sinon. L’antériorité de dépôt reste visible même quand le droit temporaire est perdu.

Les droits ne dérivent jamais du libellé de profil : `RestaurantPolicy` reste l’unique décision de gestion, fondée sur un claim approuvé, une relation historique exacte, ou une soumission liée sans restaurateur effectif concurrent. Une relation historique donne l’édition et l’accès compte de son exact restaurant, sans créer de claim ni modifier ownership ; elle rend aussi cette fiche non-claimable. La normalisation est idempotente : elle remplace uniquement les valeurs techniques `restaurant_owner` existantes par `user`, sans toucher aux claims, submissions, restaurants ou relations historiques.

## 2026-09-12

### D031 — Identité contributrice sans compte de connexion

Les avis et commentaires partagent un unique workflow d’identité. Une contribution non prouvée est retenue dans `contribution_verifications`, avec e-mail, cible et payload exacts, token aléatoire haché, URL Laravel temporairement signée, expiration de 24 heures et consommation atomique. La confirmation crée ou réutilise un `User` unique, marque l’adresse vérifiée et crée seulement alors l’avis ou commentaire `pending` avec `user_id`. Les identités créées par ce flux ont `login_enabled=false`, un mot de passe aléatoire inconnu, rôle `user`, aucun claim et aucun droit restaurant. Une session authentifiée ou une preuve de session serveur expirante liée à l’ID utilisateur autorise la contribution suivante; connaître une adresse e-mail, même vérifiée historiquement, ne l’autorise jamais.

### D030 — Double validation des propositions de restaurants

Une proposition publique et sa fiche `restaurants` restent deux objets distincts. La fiche est créée `pending`, tandis que la soumission suit `pending_email_verification` puis `pending_admin_review` et enfin `published`. La vérification d’adresse combine une URL Laravel signée de 24 heures et un token aléatoire haché, lié à une seule soumission et consommé à la confirmation. La publication est refusée au niveau du modèle tant qu’une soumission associée n’est pas à l’étape de revue : cette règle couvre l’édition, les actions unitaires et les actions groupées Filament. Les propositions historiques antérieures à ce mécanisme sont explicitement conservées dans leur file de revue ou à l’état publié, sans simuler une vérification ni envoyer de campagne rétroactive.

### D031 — L’identité de session suffit aux dépôts authentifiés

Une soumission faite avec une session authentifiée utilise exclusivement le `user_id` et l’e-mail actuels du compte côté serveur. Le formulaire n’affiche aucun champ e-mail éditable et une valeur forgée est exclue avant validation métier. Cette identité déjà établie mène directement à `pending_admin_review`, sans nouveau compte, activation ni e-mail de vérification. Le déposant non-gérant ne crée jamais de claim ; le flux `new_submission` d’un gérant déclaré reste celui déjà matérialisé à la publication. Les visiteurs conservent l’intégralité de la vérification e-mail à usage unique avant revue.

## 2026-09-10

### D029 — Navigation administrable sans page builder

Les menus sont stockés dans `menus` / `menu_items`; les réglages éditoriaux réduits du header et footer restent dans le système `settings` existant. Les layouts Blade conservent entièrement la structure et le style public. Les destinations de contenus V2 sont des identifiants de modèles et sont résolues avec les routes nommées au rendu, ce qui évite de persister des URLs fragiles.

## 2026-09-06

### D027 — Facettes SEO ville + spécialité explicitement ouvertes

Les landings ville + spécialité sont des configurations éditoriales rares, pas le reflet automatique des combinaisons de filtres. Elles sont donc stockées par paire `city_code` canonique + `category_id`, fermées par défaut, et ne deviennent publiques, indexables, maillées et sitemapables qu'à l'état explicite `open`. Les URLs filtrées existantes conservent leur rôle de découverte `noindex,follow`; une URL imbriquée fermée renvoie 404 afin de ne pas exposer une landing SEO non approuvée. Cette approche ne crée ni associations restaurant/spécialité dupliquées ni matrice pré-calculée.

### D026 — Points de référence locaux pour le maillage des villes proches

Le projet ne disposait d'aucun centre de commune fiable : le référentiel administratif ne contenait que les relations code INSEE/département/région, et les GPS des restaurants ne sont pas un centre communal acceptable. Une table légère `city_reference_points`, cléée par le `city_code` INSEE canonique, conserve donc latitude/longitude et provenance pour les seules pages villes publiées. La commande explicite `city-reference-points:sync` charge le champ officiel `centre` de l'API française `geo.api.gouv.fr/communes` en une récupération de référentiel, puis écrit uniquement les points nécessaires ; le parcours public ne contacte jamais ce fournisseur.

Le maillage « Villes aux alentours » applique la distance haversine entre ces points locaux, indépendamment des départements et régions. Les candidats sont limités aux villes SEO ouvertes, excluent la ville source et les désambiguïsations, et réutilisent le resolver pour produire le slug précis des homonymes. Son cache est versionné et invalidé lorsque la configuration, une ouverture SEO ou une commune publiée change.

### D025 — Code INSEE canonique pour les pages géographiques

Une commune publique est identifiée par son `city_code` INSEE canonique, tandis que `city_name` demeure le libellé affiché. Les arrondissements municipaux de Paris, Lyon et Marseille sont rattachés à leur commune. Les homonymes obtiennent chacun une URL ville précise suffixée du département et leur ancienne URL non qualifiée devient une désambiguïsation `noindex,follow`, sans listing mêlé ni redirection arbitraire. Les overrides `city_seo_pages` sont exclusivement clés par `city_code`.

Les pages département/région sont dérivées d'un petit référentiel administratif local. En collision réelle entre une ville et un département, la ville garde son URL et le département prend automatiquement le suffixe de son code. Seuls les territoires administrativement équivalents, notamment Paris, sont mutualisés ; les collectivités ultramarines région/département équivalentes ne créent pas de doublon.

## 2026-09-07

### D028 — Filament displays and edits dates in Europe/Paris

Laravel continues to store technical instants in UTC, avoiding a rewrite or reinterpretation of existing V2 timestamps. Filament's global timezone manager is explicitly set to `Europe/Paris`, so every standard date-time table column and input is converted for French back-office users, including summer/winter time changes. Components requiring an exceptional timezone must opt out explicitly and be covered by tests.

### D026 — Retire the completed legacy Geography runtime

The former `locations` / `restaurant_location` taxonomy is neither a public-city source nor an administrative reference. After the completed migration, its only columns were legacy term identity, hierarchy, name and slug; current public geography uses `city_name`, canonical `city_code`, the versioned administrative resolver, `city_reference_points` and sparse SEO tables. Historical city-slug redirects are materialized in `redirect_rules`, and restaurant `legacy_wp_id` remains the reconciliation key. The obsolete tables, model, Filament resource, runtime joins and Geography-specific migration support are therefore removed by a forward-only migration; only the already-executed historical create/redirect migrations retain their references.

## 2026-09-02

### D024 — Restaurant media is raster-image only

Restaurant covers and galleries are restricted to JPEG, PNG and WebP. Video assets are not a supported restaurant product feature: public rendering must ignore them defensively, while the V2-only cleanup command removes their restaurant relations, promotes the first remaining raster image and purges an asset/file only when it has no remaining V2 reference.

### D023 — Mandatory selection for restaurant addresses

Restaurant address creation/replacement is provider-authoritative: every public, admin-create and owner-edit address change starts from a Géoplateforme suggestion whose opaque token is resolved server-side. The public form exposes neither manual administrative/GPS fields nor the INSEE code. A marker refinement after selection changes latitude/longitude only; it does not reverse-geocode, change structured address data or mutate geocoding provenance/status. Existing restaurant records are not mass-updated by this feature.

### D023 — Localisation restaurant structurée sans qualification historique

Les nouvelles adresses reposent sur une sélection Géoplateforme complète et des coordonnées GPS valides. La couche temporaire de qualification de migration (confiance, précision, score, provenance, statuts de géocodage et de proximité) est supprimée de `restaurants`. `address` est conservée sans modification comme donnée legacy ; l’affichage public reste strictement construit à partir de `address_line1`, `postal_code` et `city_name`. La proximité filtre directement latitude/longitude non nulles dans les plages mondiales valides. Tout déplacement de marqueur, quelle que soit l’interface, ne modifie que les deux coordonnées.

## 2026-08-31

### D022 — Provider-derived completion for fully missing address structure

When `address_line1`, postcode and city are all missing, Géoplateforme is the authoritative source for their structured replacement and related INSEE/country/provenance fields, provided its result is complete and precise to a street or housenumber. The historical raw address is the query input and remains immutable; existing GPS and geocoding/location statuses are not recomputed by this completion.

### D021 — Strict address-line repair without arbitration

`address` remains the immutable historical/raw value. `address_line1` is only the number and street, while `postal_code` and `city_name` remain separate. A reusable deterministic parser may remove the suffix when the current line duplicates the raw address and a non-empty street remains. The normal mode requires matching structured postcode/city; a separately opted-in cleanup mode, authorized after manual verification, may remove a visibly final historical `CP + ville` despite a mismatch. It never changes the raw address or structured/GPS fields.

### D020 — Double confirmation for restoration and legacy imports

Any database restoration, V2 rebuild/reseed, or import/reimport from the legacy database requires two distinct explicit confirmations from the project owner in the current conversation. Before the first, Codex must state the target, scope, source, expected mutations and rollback/backup plan. The first confirmation permits only preparation; a second confirmation is required immediately before the command or write starts. Previous permission, a broad request or silence cannot be treated as confirmation. Read-only audits are unaffected.

### D019 — Non-regression gate
Le niveau COMPLET (désormais défini par D045) n’est pas DONE avant le passage de la suite complète V2 de non-régression sur préproduction. La baseline est tenue dans la base V2, n’est rafraîchie délibérément qu’après revue d’une évolution légitime de données et n’utilise jamais WordPress comme dépendance runtime. Baisses de compteurs, relations/médias perdus, HTTP 500, échecs navigateur et nouvelles exceptions Laravel bloquent cette validation intégrale.

### D023 — Cron-drained queue on o2switch mutualised hosting

Preproduction processes Laravel's database queue through a one-minute user Cron rather than a permanent worker. A non-blocking `flock` guards the finite `queue:work --stop-when-empty` execution. Worker timeout is 75 seconds while database `retry_after` remains 90 seconds; transactional jobs carry their own four-attempt, `30/120/300` progressive backoff policy. This keeps the synchronous SMTP BO test separate from real queued delivery without requiring Supervisor/systemd.

## 2026-08-24

### D001 — Leave WordPress entirely
WordPress is legacy storage only. Top-Halal V2 is not a WordPress theme/plugin project and must not require WordPress at runtime.

### D002 — Laravel monolith
Use a Laravel 13 monolith with server-rendered Blade for public pages to minimize operational and frontend complexity.

### D003 — Apache + MariaDB + no Docker
Use the existing dedicated-server stack: Apache, PHP 8.4, MariaDB 11.4.x, SSH and Cron. Do not introduce Docker.

### D004 — Application-managed SEO redirects
Migrate content-path redirects from the old `.htaccess` into the application. Keep host/protocol/infrastructure redirects in Apache. Support exact and advanced/pattern redirects with validation and caching.

### D005 — Comment URLs forbidden
New comments cannot contain URLs/links. Enforce server-side and safely render plain text.

### D006 — Restaurant external links obfuscated
External URLs must not be exposed in public HTML/JSON-LD. Use server-side opaque outbound actions from buttons.

### D007 — AI provenance internal, disclosure configurable
Always keep generation provenance internally. Public disclosure may be globally/per-article enabled or hidden.

### D008 — AI vendor abstraction
AI workflows depend on an internal provider interface rather than one vendor SDK/API.

### D009 — CWV is a release gate
Performance must be designed in from the first templates/components and validated on preproduction.

### D010 — Living specification
Codex must update project status/specifications as it develops and tests features.

### D011 — Controlled V2 media pipeline
Media is reconciled through explicit, idempotent attachment pilots. V2 stores originals privately by checksum, generates local responsive WebP variants for supported raster formats, and never renders a legacy upload URL. Missing files and unselected inline media remain auditable debt rather than inferred or silently discarded.

### D012 — SEO URL and removal policy
Canonical public paths are slashless (except `/`) and use the restaurant, location, taxonomy and editorial route contract in `specifications/seo.md`. Deleted legacy URLs default to a 301 toward the best equivalent and, ultimately, `/`; 404/410 require an explicit technical or product justification.
# ADR — Carte de localisation admin : Leaflet et fournisseur de tuiles configurable

La phase 6A emploie Leaflet uniquement dans le panneau Filament et seulement lorsque l’onglet Localisation est rendu. Les tuiles OpenStreetMap sont une valeur par défaut de préproduction, définie dans `config/location.php` et remplaçable par variables d’environnement avant production. La carte ne participe pas à la logique métier : les services de sélection, qualification et provenance restent indépendants de Leaflet et du fournisseur de tuiles.

### D013 — Enrichissement web sous checkpoints et API officielle optionnelle

Les enrichissements restaurant sont journalisés dans une table dédiée, un checkpoint par restaurant, et traités par ordre d’ID réel sans utiliser le nombre de lignes. La source est une abstraction : Google Places API officiel est un adaptateur optionnel, désactivé par défaut, afin de ne dépendre ni de scraping HTML fragile ni d’une API payante non approuvée. Toute fermeture/radiation est une alerte de revue humaine et interdit toute mutation automatique de la fiche.

### D014 — Recherche web interactive par Codex

Le flux normal de l’enrichissement est la recherche/navigation web interactive de Codex, restaurant par restaurant. Laravel ne recherche pas le web : il réserve les checkpoints, reçoit les preuves structurées, applique les validations métier et écrit le rapport. Cette séparation préserve une recherche contextuelle sans API obligatoire et sans scraping massif.

### D015 — Propositions publiques créées directement en attente

Une proposition publique crée une fiche `restaurants` standard en statut `pending`, afin qu’elle utilise le même circuit de modération que les autres fiches, sans jamais devenir visible publiquement. Son unique e-mail requis alimente le contact de la fiche, à vérifier par la modération, et est conservé avec le lien du déposant dans `restaurant_submissions` pour l’audit. Les URLs proposées restent des destinations sortantes inactives, sans exposition HTML/JSON-LD avant validation humaine.

### D016 — Tests refusés hors configuration SQLite

La base de tests doit obligatoirement être SQLite. Le bootstrap `tests/TestCase.php` échoue avant toute migration si l’environnement ou la connexion active ne correspond pas à la configuration de PHPUnit ; un cache de configuration de préproduction ne peut donc plus faire exécuter des tests migratoires sur MariaDB.

### D017 — Compte administrateur humain et migration legacy figés

Le compte administrateur humain désigné par le propriétaire du projet est l’unique compte admin humain. Son mot de passe, son rôle et son statut ne peuvent être modifiés qu’à la demande explicite et ponctuelle du propriétaire. La migration WordPress est finalisée : la base legacy ne doit plus être interrogée, utilisée ni relancée sans une nouvelle autorisation explicite. Les validations de développement utilisent, lorsque nécessaire, un compte admin provisoire distinct.

### D018 — Recherche publique localisation + intention

La recherche publique est un composant Blade à deux champs : localisation et spécialité/restaurant. L’annuaire ne sélectionne aucune ville par défaut, tandis que l’accueil conserve explicitement son raccourci Paris; les villes proviennent de `city_name` sur les restaurants publiés et les URLs ville utilisent `Str::slug(city_name)`. La géolocalisation est strictement déclenchée par le choix volontaire « Autour de moi ». Les requêtes et combinaisons qui ne correspondent pas à une landing page explicitement gérée restent des résultats `noindex,follow` et ne créent pas de facette SEO indexable.

### D019 — Ownership V1

Un nouveau restaurant soumis par son gérant utilise une déclaration simple, sans pièce d’identité, et obtient la relation propriétaire seulement à la publication. Une fiche existante exige déclaration et photo d’identité accompagnée de la feuille manuscrite Top Halal + restaurant + date, puis une validation manuelle. Le bouton de claim dépend de la règle métier centrale et disparaît avec un propriétaire ou une demande active. Cette V1 ne comporte ni historique détaillé, ni Google Business/OAuth, ni contrôle automatisé du document.

### D020 — Vérification restaurateur unique

La première revendication est un dossier sans compte : document privé, confirmation e-mail expirante et revue humaine précèdent une invitation à choisir un mot de passe. Un restaurateur déjà vérifié ne soumet ensuite que sa certification, avec validation manuelle pour chaque fiche. Une correspondance d’e-mail ne rattache jamais seule une nouvelle fiche à un compte existant : le rattachement doit être confirmé avec la session concernée ou par le lien envoyé à cette adresse.

### D031 — Espace limité pour chaque déposant vérifié

Chaque déposant d’une proposition publique qui confirme son e-mail reçoit, quel que soit son rôle déclaré, un lien d’activation de mot de passe dans l’e-mail de confirmation. Son secret est un jeton aléatoire de 64 caractères, haché, expirant et consommé à l’usage ; aucune signature d’URL redondante et fragile n’est requise. L’accès est porté par `restaurant_submissions.user_id`, avec le droit de gérer exclusivement ses propres propositions. Il ne crée pas de `restaurant_claim`, ce qui laisse la fiche revendicable par son véritable gérant.
# Commentaires éditoriaux : pagination de fils crawlable (2026-09-27)

Les commentaires éditoriaux sont paginés en lots de 20 fils racines, du plus récent au plus ancien. Chaque lot SSR contient tous les descendants approuvés de ses racines; le HTML expose un lien vers `?comments_page=N` et reste donc crawlable sans JavaScript. Le JavaScript intercepte seulement ce lien pour ajouter le fragment SSR. Toutes les pages de commentaires conservent la canonical de l’URL éditoriale principale. Les descendants conservent leur `parent_id` réel mais sont limités à deux niveaux visuels.

# 2026-09-28 — Référentiel local de communes pour la recherche publique

La recherche publique utilise un export versionné du référentiel officiel des communes, chargé dans `commune_references` avec un index sur une clé normalisée. Le code INSEE est l’identité de recherche ; les pages SEO conservent leur resolver et leur seuil propres. Ce choix évite une dépendance réseau à chaque frappe, accepte les communes sans restaurant et empêche leur création implicite dans le sitemap ou les pages SEO.

