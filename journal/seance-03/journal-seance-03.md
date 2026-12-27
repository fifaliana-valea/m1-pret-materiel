# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002635 |
| **Nom et prénom** | RAZAKARIMALALA Fifaliana Valea |
| **Date** | 27/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | https://github.com/fifaliana-valea/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 0051810 |
| **Système et version de PHP** | Windows / PHP 8.3.38  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☑ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☑ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1-Mélange du code PHP et HTML dans les mêmes fichiers.
2-Répétition de certaines instructions SQL.
3-Validation des données qui pourrait être mieux organisée.
**comparaison** : J'ai repris les trois défauts identifiés à la fin de la séance 2 et examiné leur évolution avec la nouvelle organisation du projet. La séparation entre src/ et templates/ répond au problème du mélange PHP/HTML. La centralisation de la connexion à la base de données et des fonctions communes constitue également une amélioration. Les répétitions SQL et la validation des données restent des points à examiner dans les différentes fonctionnalités.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 19:00 - 19:15 | 1 | J'ai créé config.php pour centraliser les constantes de configuration et déplacé la connexion PDO dans src/db.php. J'ai également modifié la fonction connecter() avec une variable static afin de réutiliser la même connexion pendant toute la requête. | Une erreur liée à l'utilisation de const avec dirname() lors de la déclaration des chemins. | J'ai remplacé const par define() pour déclarer les constantes calculées et corrigé les chemins en tenant compte de l'emplacement des fichiers dans src/. |
| 19:15 - 19:30 | 2 | J'ai complété la table des routes avec des expressions régulières pour identifier les chemins et capturer les identifiants. J'ai implémenté le routeur avec preg_match(), array_map() et l'opérateur ... pour transmettre les paramètres aux actions. J'ai également distingué les erreurs HTTP 404 et 405, puis préparé les actions provisoires pour tester le fonctionnement du routage | La compréhension du mécanisme de capture des paramètres et de leur transmission dynamique aux fonctions nécessitait une attention particulière. | J'ai analysé le fonctionnement de preg_match(), de la décomposition des arguments avec ... et de la conversion des paramètres en entiers avec intval(). |
| 19:30 - 20:05 | 3 | Mise en place de l'architecture MVC : centralisation des routes et des traitements dans index.php, router.php, routes.php et actions.php. Séparation du traitement et de l'affichage dans les fichiers du dossier templates/. Mise à jour de la connexion à la base de données et création des gabarits communs. | Les anciennes pages mélangeaient le traitement PHP, les requêtes SQL et l'affichage HTML. Il fallait également comprendre comment remplacer les anciennes pages par un point d'entrée unique. | Répartition des responsabilités entre les actions, les routes, les fonctions utilitaires et les gabarits. |
| 20:05 - 20:20 | 4 | Réalisation des tests des routes HTTP avec curl -i et le navigateur : accueil, liste, détail, équipement inexistant, méthode non autorisée et retour d'un prêt. |  |  |
| 20:20 - 20:35 | 5 | Test de l'accessibilité des fichiers sensibles (pret.sqlite, src/db.php, templates/layout.php) depuis le navigateur. Déplacement de la base de données hors du dossier public et adaptation de DB_FILE. |  |  |
| 20:35 - 20 : 55 | 6 | Implémentation du défi B : démarrage de la session PHP dans public/index.php, création des fonctions definir_message() et recuperer_message() dans src/helpers.php, affichage du message dans templates/layout.php et ajout des confirmations après l'enregistrement d'un prêt et le retour d'un équipement dans src/actions.php. |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :Avant l'utilisation de rtrim, les deux URL étaient considérées comme différentes, car la présence du / final modifiait la chaîne de caractères comparée par le routeur. Cela pouvait empêcher la correspondance avec la route déclarée.
> Après l'utilisation de rtrim, le slash final est supprimé. Les deux URL deviennent donc identiques (/equipements) et correspondent à la même route.
> Le dossier public/ contient le point d'entrée de l'application (index.php). Il est placé à la racine du serveur pour limiter l'accès HTTP aux seuls fichiers destinés à être publics.

**Éléments qui changent selon l'adresse visitée** :
>- REQUEST_URI : change en fonction de l'URL saisie. Il contient le chemin et éventuellement les paramètres de requête.
>- parse_url(..., PHP_URL_PATH) : change selon le chemin demandé, sans tenir compte des paramètres après ?.
>- QUERY_STRING : change selon les paramètres transmis. Il reste vide lorsqu'aucun paramètre n'est présent et vaut q=cam pour /equipements/3?q=cam.
  
**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : C'est l'opérateur de décomposition. Il permet de transmettre automatiquement les éléments d'un tableau comme arguments d'une fonction.
> Ces deux codes HTTP indiquent des erreurs différentes :
>- 404 – Not Found : le chemin demandé n'existe dans aucune route déclarée. Exemple : /produits-inconnus.
>- 405 – Method Not Allowed : le chemin existe, mais la méthode HTTP utilisée n'est pas autorisée. Exemple : envoyer une requête POST vers /equipements, alors que cette route accepte uniquement GET.
>La conversion avec intval() permet de transformer les paramètres capturés par preg_match() en nombres entiers plutôt qu'en chaînes de caractères.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Dans la nouvelle architecture, un seul fichier PHP est accessible directement depuis le navigateur : public/index.php.
> **Ancienne page	Contenu désormais centralisé :** 
> **index.php :**	Affichage de la page d'accueil, maintenant dans templates/accueil.php.
> **liste.php :**	Récupération et filtrage des équipements, maintenant dans actions.php ; affichage dans templates/liste.php.
> **detail.php :**	Récupération d'un équipement et de ses prêts, maintenant dans actions.php ; affichage dans templates/detail.php.
> **formulaire.php :**	Affichage et traitement du formulaire, maintenant séparés entre actions.php et templates/formulaire.php.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 | oui |
| `GET /equipements/` | 200 (redirection non nécessaire, le / final est supprimé) | oui |
| `GET /equipements/3?q=x` | 200 (fiche de l'équipement 3 ; paramètre q ignoré) | oui |
| `GET /equipements/999` | 404 (Équipement introuvable) |oui  |
| `GET /equipements/abc` | 404 (Page introuvable) | oui |
| `POST /equipements` | 405 (méthode non autorisée) | oui |
| `GET /prets/3/retour` | 405 (Méthode non autorisée pour cette adresse) | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 404 (aucun prêt actif correspondant) | oui |
| `GET /index.php` | 404 (Page introuvable) | oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : 404 Not Found (selon le test effectué). 
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  404 Not Found pour les ressources situées hors du dossier public/.
- **Explication du risque** :   placer la base SQLite dans le dossier public peut permettre à un visiteur de télécharger directement le fichier contenant les données de l'application. Cela peut entraîner une divulgation des informations enregistrées.
- **Règle d'architecture retenue** : conserver la base de données dans le dossier data/, situé en dehors du dossier public/, qui constitue la seule racine accessible directement depuis le navigateur. Adapter la constante DB_FILE dans src/config.php pour pointer vers data/pret.sqlite.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt (durée, résultat)** :  J'ai commencé par examiner les fichiers existants et essayer de séparer la configuration de la connexion à la base de données. J'ai rencontré une difficulté avec la déclaration des chemins.
- **Prompt envoyé** :  « Comment centraliser les constantes de configuration dans config.php et déplacer la connexion PDO dans src/db.php ? Pourquoi utiliser define() au lieu de const pour les chemins calculés avec dirname() ? »
- **Réponse retenue (résumé)** :  J'ai retenu la séparation entre la configuration et la connexion à la base de données, ainsi que l'utilisation de define() pour déclarer les constantes calculées. J'ai également utilisé une variable static dans connecter() pour réutiliser la connexion PDO.
- **Réponse rejetée ou modifiée, avec la raison** :   J'ai corrigé les chemins proposés pour qu'ils correspondent à l'emplacement réel du dossier data/ dans le projet.
- **Vérification effectuée (documentation, test, relecture du code)** :  J'ai relu les chemins dans config.php et vérifié que db.php utilisait correctement la constante DB_FILE.
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à séparer la configuration de la connexion à la base de données et à mieux gérer les chemins relatifs en PHP.

### Échange n° 2

- **Partie / niveau** :  Partie 2 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt (durée, résultat)** :  J'ai essayé de comprendre comment définir les routes avec des expressions régulières et comment transmettre les identifiants aux fonctions correspondantes.
- **Prompt envoyé** :  « Comment créer un routeur PHP avec preg_match() pour reconnaître les routes, récupérer les paramètres comme l'identifiant d'un équipement et transmettre ces paramètres aux fonctions d'action ? »
- **Réponse retenue (résumé)** :  J'ai retenu le principe d'une table de routes contenant la méthode HTTP, le motif régulier et le nom de l'action. Le routeur utilise preg_match() pour reconnaître le chemin, array_map() pour convertir les paramètres en entiers et l'opérateur ... pour les transmettre à la fonction.
- **Réponse rejetée ou modifiée, avec la raison** :  J'ai conservé les expressions régulières adaptées aux routes de mon projet et vérifié les méthodes HTTP autorisées pour éviter de modifier inutilement le fonctionnement attendu.
- **Vérification effectuée (documentation, test, relecture du code)** :  J'ai relu routes.php et router.php, puis vérifié les réponses 404 et 405 selon les chemins et les méthodes utilisés.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris comment un routeur peut identifier une adresse et appeler automatiquement la bonne fonction avec ses paramètres.

### Échange n° 3

- **Partie / niveau** :  Partie 3 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt (durée, résultat)** :  J'ai commencé à examiner les anciennes pages PHP pour identifier les parties qui mélangeaient les requêtes SQL, les traitements et le HTML. J'ai essayé de répartir ces éléments dans les nouveaux fichiers.
- **Prompt envoyé** :   « Comment réorganiser mon projet PHP avec un point d'entrée unique public/index.php, des routes, des actions et des gabarits séparés, tout en conservant les fonctionnalités des anciennes pages ? »
- **Réponse retenue (résumé)** :  J'ai retenu une architecture avec index.php comme point d'entrée unique, routes.php et router.php pour le routage, actions.php pour les traitements, helpers.php pour les fonctions communes et templates/ pour l'affichage HTML. J'ai également créé un layout commun et un gabarit pour les erreurs.
- **Réponse rejetée ou modifiée, avec la raison** :  J'ai adapté les chemins des fichiers et les noms des actions à mon projet. J'ai également vérifié que les gabarits ne contenaient plus de connexion à la base de données ni de lecture directe de $_GET ou $_POST.
- **Vérification effectuée (documentation, test, relecture du code)** :  J'ai relu les fichiers PHP et vérifié la séparation entre les traitements et l'affichage, ainsi que le passage des données aux gabarits avec vue().
- **Apprentissage (une phrase, avec vos mots)** :  J'ai appris qu'une architecture MVC permet de mieux organiser un projet en séparant les responsabilités et en évitant de répéter le même code dans plusieurs pages.


---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Cannot redeclare erreur() | La fonction erreur() était déclarée dans plusieurs fichiers PHP chargés simultanément. | Centraliser la fonction dans helpers.php et utiliser require_once pour les fichiers nécessaires. | Déclarer chaque fonction commune une seule fois et éviter les déclarations en double. |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :   B – Message de confirmation.
- **Démarche suivie** :   Utilisation des sessions PHP avec session_start() pour stocker temporairement un message après l'enregistrement d'un prêt ou le retour d'un équipement. Le message est ensuite récupéré et affiché dans layout.php, puis supprimé de la session afin qu'il ne s'affiche qu'une seule fois.
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** :  Le mécanisme nécessite de démarrer la session avant tout affichage HTML ou envoi de réponse HTTP. Il faut également veiller à supprimer le message après sa première lecture pour éviter qu'il réapparaisse lors du rechargement de la page.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
>Le point d'entrée unique est public/index.php. C'est le seul fichier PHP qui reçoit directement les requêtes du navigateur. Il charge les fichiers nécessaires et transmet les demandes au routeur.
>Il résout le problème de la séance 2 où chaque page PHP (index.php, liste.php, detail.php, etc.) contenait son propre traitement, sa connexion à la base de données et son affichage.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

>Le dossier public/ contient uniquement les fichiers accessibles depuis le navigateur. Cela protège les fichiers internes comme la base de données SQLite, les fichiers de configuration, les actions et les gabarits contre un accès direct.
>Cela réduit les risques de divulgation des données et du code interne de l'application.

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
>$_SERVER['REQUEST_URI'] contient l'URI demandée par le navigateur, avec le chemin et éventuellement les paramètres de la requête.
>On utilise parse_url() avec PHP_URL_PATH pour récupérer uniquement le chemin, sans les paramètres GET.

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
>- 404 Not Found : la route ou la ressource demandée n'existe pas.
>- 405 Method Not Allowed : la route existe, mais la méthode HTTP utilisée n'est pas autorisée.

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
>ob_start() démarre la temporisation de sortie pour capturer le HTML généré par le gabarit au lieu de l'afficher immédiatement.

>ob_get_clean() récupère le contenu capturé dans une variable et vide le tampon.

>Cela permet ensuite d'insérer le contenu de la page dans layout.php, afin de conserver une structure commune à toutes les pages.

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
>1. Les fonctions globales : elles peuvent provoquer des conflits de noms et rendre le code difficile à organiser lorsque le projet devient plus grand.
>2. Le SQL directement dans les actions : cela mélange la logique métier et l'accès aux données. Si les requêtes doivent changer, il faut modifier les actions, ce qui complique la maintenance

---

## 9\. Bilan

- **Une notion maintenant claire** :  Le fonctionnement du point d'entrée unique public/index.php et le rôle du routeur pour reconnaître une URL et appeler la bonne fonction d'action.
- **Une notion encore floue** :   Le fonctionnement de la temporisation de sortie avec ob_start() et ob_get_clean(), notamment la manière dont le contenu d'un gabarit est intégré dans layout.php.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  src/router.php – $action(...$arguments); Je comprends qu'elle transmet les paramètres à la fonction d'action, mais je ne maîtrise pas encore complètement le fonctionnement de l'opérateur ....
- **Part du travail assistée par l'IA** (estimation en %) :  55%
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. 2\. 3\.  
1. Les fonctions sont principalement globales, ce qui peut provoquer des conflits de noms et compliquer l'organisation du projet.
2. Les requêtes SQL sont directement présentes dans les fonctions d'action, ce qui mélange les responsabilités.
3. La gestion des erreurs et des validations pourrait être davantage centralisée et améliorée.
- **Question à poser en début de séance 4** : Comment améliorer l'architecture actuelle en séparant les requêtes SQL des actions et en organisant le code avec des classes ou des modèles ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☑ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☑ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☑ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé