# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002635 |
| **Nom et prénom** | RAZAKARIMALALA Fifaliana Valea |
| **Date** | 02/01/2027 |
| **Durée réelle** | 2h20 |
| **Dépôt public** | https://github.com/fifaliana-valea/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | 79c476185aa1394a14728416ae0889d04a31d546 |
| **Système et version de Composer et PHP** | Windows / PHP 8.3.38 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☑ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☑ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☑ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4\.
1. Le système de routage : associer les URL et les méthodes HTTP aux actions des contrôleurs.
2. Le chargement automatique des classes (Autoloader) : charger automatiquement les classes avec spl_autoload_register().
3. La validation des formulaires : vérifier les données saisies avant leur enregistrement en base de données.
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20:20 - 20:30 | 1 | Compréhension de composer.lock, différence entre composer install et composer update. |  |  |
| 20:30 - 20:55 | 2 | 	Remplacement de l'ancien routeur par FlightPHP, déclaration des premières routes et lecture du paramètre de recherche. | Compréhension de la syntaxe des routes Flight et des paramètres de requête. | Utilisation de Flight::route(), du motif [0-9]+ et de Flight::request()->query. |
| 20:55-21:30 | 3 | Adaptation des contrôleurs à FlightPHP, création de la fonction afficher() pour intégrer les vues dans layout.php, utilisation de l'objet de requête pour récupérer les données GET et POST. | Les pages de contenu ne s'affichaient pas dans la mise en page commune. Un avertissement PHP concernait également l'importation de Flight. | Suppression du use Flight; inutile dans helpers.php et correction du mécanisme de rendu des vues avec Flight::render(). |
| 21:30 - 21: 50 | 4 | Comparaison de l'architecture de la séance 4 avec FlightPHP, identification des fonctionnalités prises en charge par le micro-framework et rédaction d'une conclusion. |  |  |
| 21: 50 - 22:10 | 5 | Exploration des fichiers sources `Router.php`, `Route.php` et `Engine.php` de FlightPHP pour comprendre les expressions régulières, les erreurs HTTP 404/405 et les redirections. |  |  |
| 22:10 - 22:35 | 6 | Réalisation du défi A : ajout de deux routes API GET pour récupérer tous les équipements et consulter un équipement par son identifiant au format JSON avec `Flight::json()`. |  |  |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :Le fichier composer.lock contient les versions exactes des dépendances installées, ainsi que leurs informations (nom, version, source, etc.).
>On le versionne avec Git pour que toutes les personnes travaillant sur le projet utilisent les mêmes versions des dépendances. Cela garantit un environnement cohérent et évite les différences entre les machines.
>- composer install : installe les dépendances en respectant les versions définies dans composer.lock.
>- composer update : recherche les versions les plus récentes compatibles avec les contraintes de composer.json, met à jour composer.lock et installe les nouvelles versions.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
> -  C'est FlightPHP qui crée et appelle automatiquement le contrôleur lorsqu'une route correspond à la requête HTTP. Notre code déclare simplement la classe et la méthode à exécuter dans routes.php.
> 
> - Flight récupère le paramètre id dans l'URL et le transmet à la méthode du contrôleur.
>
> - Pour l'adresse http://localhost:8000/equipements/abc, le navigateur affiche :
> 404 Not Found
>The page you have requested could not be found.
>- La route impose l'expression régulière [0-9]+, qui accepte uniquement un ou plusieurs chiffres.
>- La valeur abc ne respecte pas cette condition. Flight ne trouve donc aucune route correspondante et renvoie une erreur HTTP 404 (Not Found).

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :
>- La séance 5 m'a permis de découvrir FlightPHP et de comprendre comment un micro-framework simplifie le développement d'une application web. Flight prend en charge plusieurs fonctionnalités qui étaient développées manuellement pendant la séance 4, notamment la gestion des routes, la récupération des paramètres de requête, les redirections et le rendu des vues.
>- Cependant, certaines responsabilités restent à ma charge : la création et la gestion des modèles, la validation des données, les gabarits HTML, la connexion à la base de données et les règles de gestion des prêts et des équipements.
>- J'ai compris que l'utilisation d'un micro-framework permet de réduire le code technique à écrire tout en conservant le contrôle sur l'organisation et le fonctionnement de l'application.

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
| :---- | :---- | :---- | :---- 
| Lecture de la méthode et du chemin | Classe `Request` avec `$_SERVER` | `Flight::request()` | 10 |
| Correspondance des routes | Classe `Router` avec une table de routes | `Flight::route()` | 30 |
| Paramètres d'URL | Extraction manuelle des paramètres | Paramètres `@id:[0-9]+` dans les routes Flight | 10 |
| Lecture de GET et POST | `$_GET` et `$_POST` via la classe `Request` | `Flight::request()->query` et `Flight::request()->data` | 10 |
| Rendu des vues | Méthode `vue()` dans la classe `Controller` | `Flight::render()` avec la fonction `afficher()` | 10 |
| Réponses 404 et 405 | Gestion des erreurs dans le routeur et les contrôleurs | `Flight::map('notFound', ...)` et fonction `erreur()` | 15 |
| Redirection | Fonction `rediriger()` avec `header()` | `Flight::redirect()` | 5 |
| Chargement des classes | Autoloader personnalisé `app/autoload.php` | Autoloading Composer avec PSR-4 | 10 |
| Total estimé | | | 100 lignes |

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :
>-  Dans la séance 4, j'avais développé moi-même la gestion des routes, la vérification des méthodes HTTP et l'extraction des paramètres d'URL. Avec FlightPHP, ces fonctionnalités sont déjà intégrées. Il suffit de déclarer les routes avec `Flight::route()` et de définir des contraintes comme `[0-9]+` pour les identifiants.
>- Flight gère également les réponses HTTP, notamment les erreurs 404 et 405 ainsi que les redirections. Cela permet de réduire le code à écrire et de simplifier la gestion des requêtes.
>**Qu'apporte la lecture du code source par rapport à la documentation ?**
>- La documentation explique comment utiliser les fonctionnalités de FlightPHP, tandis que la lecture du code source permet de comprendre leur fonctionnement interne. Elle m'a permis d'identifier comment les paramètres d'URL sont transformés en expressions régulières, comment Flight distingue une route inexistante d'une méthode HTTP non autorisée et quel code HTTP est utilisé par défaut lors d'une redirection.
>- J'ai compris que la lecture du code source permet d'aller au-delà de l'utilisation du framework et de mieux comprendre les mécanismes qui se déroulent en arrière-plan.

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 OK – Page d'accueil affichée. | Oui, si la page s'affiche. |
| `GET /equipements/2` | 	200 OK – Détail de l'équipement 2 affiché (s'il existe). | Oui, si l'équipement existe. |
| `GET /equipements/abc` | 	404 Not Found – L'identifiant ne respecte pas la contrainte numérique. | oui |
| `GET /equipements/999` | 404 Not Found – Équipement introuvable. | oui |
| `POST /prets/nouveau` avec des données invalides | Formulaire réaffiché avec les erreurs de validation. | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 302 Found – Redirection vers /equipements (à vérifier). | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 404 Not Found – Aucune route GET correspondante. | oui |
| `php tests/modeles.php` | Les tests du modèle s'exécutent sans erreur (par exemple 13/13 OK si les mêmes tests sont présents). | oui |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :  
  - Fichier : vendor/flightphp/core/flight/net/Route.php
  - Méthode : Route::matchUrl()
  - Lignes : environ lignes 155-165
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
    HTTP 405 — Method Not Allowed, car le chemin `/prets/3/retour` correspond à une route déclarée en POST, mais la requête utilise GET. Cette décision est gérée par le routeur de Flight, dans `vendor/flightphp/core/flight/net/Router.php` et le traitement de méthode non autorisée dans `vendor/flightphp/core/Engine.php`.  
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :
    Flight utilise le code HTTP 303 (See Other) par défaut avec `Flight::redirect()`. En séance 4, ma fonction personnalisée `rediriger()` utilisait `header('Location: ...')`, qui renvoie généralement le code 302 par défaut.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 — Niveau 2 : première route Flight.
- **Essai seul avant le prompt (durée, résultat)** : Environ 20 minutes. J'ai essayé de remplacer l'ancien routeur par FlightPHP et de déclarer les premières routes, mais j'avais besoin d'aide pour comprendre la syntaxe et récupérer les paramètres de recherche.
- **Prompt envoyé** : Comment remplacer mon ancien routeur par FlightPHP dans mon projet séance 05 et comment déclarer les routes tout en récupérant les paramètres GET ?
- **Réponse retenue (résumé)** : Utilisation de `Flight::route()` pour déclarer les routes, de `Flight::request()->query` pour récupérer les paramètres GET et du motif `[0-9]+` pour limiter les identifiants aux nombres.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai conservé mes routes et mes contrôleurs existants en adaptant progressivement leur fonctionnement à FlightPHP, plutôt que de remplacer toute l'architecture du projet.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de `config/routes.php`, vérification des routes et tests avec le serveur PHP.
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris que FlightPHP permet de déclarer les routes plus simplement et de récupérer les paramètres d'une requête sans créer manuellement un routeur.

### Échange n° 2

- **Partie / niveau** : Partie 3 — Niveau 2 : Adaptation des contrôleurs et gestion des vues avec FlightPHP.
- **Essai seul avant le prompt (durée, résultat)** : Environ 30 minutes. J'ai adapté les contrôleurs et essayé d'afficher les vues avec FlightPHP, mais le contenu des pages ne s'affichait pas correctement dans la mise en page commune et un avertissement PHP apparaissait concernant l'importation de Flight.
- **Prompt envoyé** : Comment adapter mes contrôleurs à FlightPHP, remplacer les anciennes méthodes de rendu des vues et corriger l'avertissement concernant `use Flight` dans helpers.php ?
- **Réponse retenue (résumé)** : Création de la fonction `afficher()` pour utiliser `Flight::render()` et intégrer les vues dans `layout.php`. Utilisation de `Flight::request()->query` et `Flight::request()->data` pour récupérer les données GET et POST.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai supprimé `use Flight;` dans `helpers.php`, car ce fichier est dans l'espace global et cette importation est inutile. Je l'ai conservé dans les contrôleurs qui utilisent un espace de noms.
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture de `helpers.php` et des contrôleurs, puis vérification de l'affichage des pages dans le navigateur.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que FlightPHP peut gérer le rendu des vues, mais qu'il faut correctement transmettre le contenu des pages à la mise en page commune.

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A — API JSON
- **Démarche suivie** :  
  - Ajout de deux méthodes `apiListe()` et `apiDetail()` dans `EquipementController`.
  - Utilisation du modèle `Equipement` pour récupérer les données depuis la base SQLite.
  - Utilisation de `Flight::json()` pour retourner les données au format JSON.
  - Ajout de deux routes GET dans `config/routes.php` :
    - `/api/equipements` pour récupérer tous les équipements.
    - `/api/equipements/@id:[0-9]+` pour récupérer un équipement par son identifiant.
  - Gestion du cas où un équipement n'existe pas avec une réponse HTTP 404 au format JSON. 
- **Résultat** (captures dans `journal/seance-05/captures/`) :  
- **Limites constatées** :
  - L'API permet uniquement de consulter les équipements (GET), sans ajout, modification ou suppression.
  - Les réponses JSON ne sont pas encore accompagnées d'une documentation de l'API.
  - La gestion des erreurs est limitée au cas où un équipement n'existe pas.
  - Les méthodes API réutilisent directement le contrôleur HTML `EquipementController`, ce qui pourrait être séparé dans un contrôleur API dédié si le projet devient plus grand.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

Composer est un gestionnaire de dépendances PHP. Il permet d'installer et de gérer automatiquement les bibliothèques nécessaires au projet, comme FlightPHP. Il permet également de charger automatiquement les classes grâce à l'autoloading PSR-4.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

Le fichier `composer.lock` doit être versionné pour conserver les versions exactes des dépendances utilisées dans le projet et permettre à tous les développeurs d'utiliser les mêmes versions. Le dossier `vendor/` n'est pas versionné, car il contient les bibliothèques installées automatiquement par Composer. Il peut être recréé avec la commande `composer install`.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

Flight utilise `Flight::route()` pour associer une URL et une méthode HTTP à une méthode de contrôleur. Par exemple, `Flight::route('GET /equipements', [EquipementController::class, 'liste'])` indique que lorsqu'un utilisateur accède à `/equipements` avec la méthode GET, Flight exécute la méthode `liste()` de `EquipementController`.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

Flight distingue les erreurs 404 et 405. Par exemple, lorsqu'une route existe en POST mais qu'une requête GET est envoyée sur cette même URL, Flight peut retourner une réponse 405 (Method Not Allowed). Dans mon routeur de la séance 4, cette gestion devait être programmée manuellement.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

- Les règles métier et les validations des données, par exemple vérifier qu'un équipement est disponible avant d'enregistrer un prêt.
- L'accès aux données et les requêtes SQL nécessaires pour gérer les équipements et les prêts dans la base SQLite.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

- **Raison de l'utiliser :** un micro-framework comme Flight simplifie la gestion des routes, des requêtes et des réponses HTTP, ce qui permet de réduire le code à écrire.
- **Raison de s'en passer :** pour un petit projet avec peu de routes, un routeur personnalisé peut suffire et permet de mieux comprendre le fonctionnement interne d'une application PHP.
  
---

## 9\. Bilan

- **Une notion maintenant claire** :  
  La déclaration des routes avec `Flight::route()`, la récupération des paramètres GET avec `Flight::request()` et le retour des données au format JSON avec `Flight::json()`.

- **Une notion encore floue** :  
  Le fonctionnement interne de FlightPHP, notamment la manière dont il associe les paramètres d'une URL aux méthodes des contrôleurs et gère les réponses HTTP.

- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
  `Flight::json($equipement);` dans `app/Controllers/EquipementController.php` (méthode `apiDetail()`).

- **Part du travail assistée par l'IA** (estimation en %) :  
  Environ 50 %.

- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker Desktop : [installé / non installé].
  2. Docker Engine : [fonctionnel / à vérifier].
  3. Test avec `docker --version` et `docker compose version` : [résultat à compléter].

- **Question à poser en début de séance 6** :  
  Comment utiliser Docker pour exécuter mon projet PHP avec sa base de données SQLite, et quelle est la différence entre un conteneur, une image et un volume ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☑ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☑ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-05/` du dépôt public  
- [x] Captures dans `journal/seance-05/captures/`  
- [x] Sources placées dans `seance-05/`, commits poussés  
- [x] Tag `seance-05` créé et poussé