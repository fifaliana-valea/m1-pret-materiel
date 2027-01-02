# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002635 |
| **Nom et prénom** | RAZAKARIMALALA Fifaliana Valea |
| **Date** | 28/12/2026 |
| **Durée réelle** | 2h20 |
| **Dépôt public** | https://github.com/fifaliana-valea/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | e82f0de |
| **Système et version de PHP** | Windows / PHP 8.3.38 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☑ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☑ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
>Comparaison des limites de la séance 3 avec la séance 4

| Limites identifiées à la fin de la séance 3 | Traitement prévu en séance 4 |
| :---- | :---- |
| 1. Mélange du PHP et du HTML dans les mêmes fichiers. | Oui. Les anciens gabarits sont déplacés dans app/Views/ et les contrôleurs sont séparés dans app/Controllers/. |
| 2. Répétition de certaines instructions SQL. | Oui. Les modèles Equipement.php et Pret.php centralisent les opérations liées aux données. |
| 3. Validation des données insuffisamment organisée. | Partiellement. Request.php, les contrôleurs et les helpers permettent de mieux organiser les traitements et les validations. |
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 19:35 - 19:50| 1 | Étude du mot-clé static, du rôle de la propriété statique $pdo et des différences entre self:: et $this->. |  |  |
| 19:50 - 20:10 | 2 | Mise en place du chargement automatique des classes avec spl_autoload_register(), configuration du namespace App et test du modèle Equipement avec un script temporaire. | Compréhension du fonctionnement de l'autoload et difficulté à créer le fichier essai.php à cause d'un conflit de nom. | Compréhension du déclenchement automatique du chargeur et utilisation de test_equipement.php à la place de essai.php. |
| 20:10-20:50 | 3 | Création des classes Request, Router et Controller. Mise en place de la table des routes et séparation du code selon l'architecture MVC. Création des contrôleurs AccueilController, EquipementController et PretController. Implémentation des méthodes de validation, d'enregistrement et de retour des prêts dans le modèle Pret, avec utilisation des transactions SQL. Déplacement des vues dans app/Views/ et suppression des anciens dossiers src/ et templates/. | Difficultés liées au respect des contraintes SQL lors de la modification de l'état d'un équipement, à la correspondance entre les champs du formulaire et les colonnes de la base de données, ainsi qu'à l'appel de la méthode de redirection héritée de la classe Controller. | Identification des différences entre les valeurs et noms utilisés dans le code et ceux définis dans la base de données. Analyse de la classe mère Controller afin de comprendre le fonctionnement de la redirection. |
| 20:50 - 21:10  | 4 | Création du script tests/modeles.php et exécution de 13 tests automatisés. |  |  |
| 21:10-21:20 | 5 | Modification de la règle métier (durée maximale de 14 jours) et audit des dépendances. |  |  |  |
| 21:20-21:45 | 6 | Réalisation du défi B : détection et affichage des prêts en retard. Ajout de la méthode enRetard(), du test automatisé, du contrôleur, de la route et de la vue. | 14 tests réussis, 0 échec. Contrôleur et route validés syntaxiquement. | Première erreur liée à l'exécution du test après la fermeture de la base temporaire. Problème corrigé en replaçant le test dans le bloc try. |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse :- static : permet d'utiliser une méthode ou une propriété directement depuis la classe, sans créer d'objet.
>- Propriété statique $pdo : conserve une connexion PDO unique pour éviter de recréer une connexion à chaque appel.
>- self:: : permet d'accéder aux éléments statiques de la classe.
>- $this-> : permet d'accéder aux propriétés et méthodes d'une instance de la classe.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : 
>1. PHP appelle automatiquement l'autoload lorsqu'une classe non encore chargée est utilisée. Le chargeur recherche le fichier correspondant et l'inclut.
>2. Si le nom du fichier ne correspond pas au nom de la classe, le chargeur ne trouve pas le fichier. Si la classe est ensuite utilisée, PHP déclenche une erreur fatale Class not found.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Elle est publique pour permettre au routeur de l'appeler directement lorsqu'une erreur HTTP se produit, notamment une erreur 404 ou 405, sans devoir passer par un contrôleur spécifique.
> Cela permet de centraliser les règles de validation, d'éviter la duplication du code et de faciliter la maintenance. Les contrôleurs deviennent plus courts et chaque classe respecte mieux son rôle dans l'architecture MVC.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les tests automatisés réalisés vérifient principalement le fonctionnement des modèles et leurs interactions avec la base de données. Ils ne permettent pas de tester complètement les vues, les contrôleurs, le routage, l'affichage HTML, les formulaires et les redirections. Ces éléments nécessitent des tests d'intégration ou des tests fonctionnels effectués à travers des requêtes HTTP.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La règle des 14 jours a nécessité la modification d'un seul fichier : app/Models/Pret.php, dans la méthode valider(). Dans la séance 4, la règle métier est centralisée dans le modèle, ce qui permet de la modifier à un seul endroit. En revanche, dans la séance 2, avec une page par fichier, il aurait fallu rechercher et modifier la logique de validation dans les différents fichiers concernés, ce qui aurait demandé davantage de travail et augmenté le risque d'incohérences.

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies | 13 tests écrits, 13 réussis, 0 échec | oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune occurrence trouvée | oui |
| \`grep \-rnE "echo \<html \<div" app/Models\` |Aucune occurrence trouvée| oui |
| \`grep \-rnE "\$\_GET \$\_POST" app/Models app/Views\` | Aucune occurrence trouvée | oui|
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) | Codes HTTP 200, 404, 405 et 302 vérifiés. Les pages principales fonctionnent, les erreurs sont correctement gérées et les redirections après création d'un prêt et retour d'un équipement fonctionnent. | oui |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  - ajout d'une validation dans app/Models/Pret.php, méthode valider(). Un seul fichier modifié.
- **Même modification dans la séance 2 : fichiers concernés** :  il aurait fallu rechercher les endroits où la validation était effectuée dans les différentes pages et modifier les fichiers concernés.
- **Conclusion sur la séparation des responsabilités** : la centralisation des règles métier dans le modèle permet de limiter les modifications et facilite la maintenance de l'application.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 2 — Chargement automatique des classes.
- **Essai seul avant le prompt (durée, résultat)** :  Tentative de création du fichier essai.php pour tester le modèle Equipement. Difficulté liée à un conflit de nom.
- **Prompt envoyé** :  Comment mettre en place l'autoload avec spl_autoload_register() et tester le chargement automatique des classes ?
- **Réponse retenue (résumé)** :  Mise en place d'un autoloader pour charger automatiquement les classes du namespace App, puis utilisation d'un script test_equipement.php pour vérifier le fonctionnement.
- **Réponse rejetée ou modifiée, avec la raison** :  Le nom essai.php a été remplacé par test_equipement.php pour éviter le conflit rencontré.
- **Vérification effectuée (documentation, test, relecture du code)** :  Exécution du script test_equipement.php et vérification du chargement de la classe Equipement.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que l'autoload permet de charger automatiquement une classe lorsqu'elle est utilisée, sans devoir inclure manuellement chaque fichier.

### Échange n° 2

- **Partie / niveau** :  Partie 3 — Architecture MVC et gestion des prêts.
- **Essai seul avant le prompt (durée, résultat)** : Tentatives de mise en place des contrôleurs, du routage et de la gestion des prêts. Plusieurs erreurs sont apparues concernant les noms des champs, les contraintes SQL et les redirections. 
- **Prompt envoyé** :  Comment organiser les classes Request, Router et Controller, mettre en place les routes et séparer les responsabilités entre modèles, contrôleurs et vues ?
- **Réponse retenue (résumé)** :  Mise en place d'une architecture MVC avec des classes dédiées aux requêtes, au routage et aux contrôleurs. Séparation des traitements métier dans les modèles, de la logique de navigation dans les contrôleurs et de l'affichage dans les vues.
- **Réponse rejetée ou modifiée, avec la raison** :  Adaptation des noms de variables et des champs proposés pour respecter les noms réellement utilisés dans le projet et dans la base SQLite.
- **Vérification effectuée (documentation, test, relecture du code)** :  Tests des routes HTTP, vérification des erreurs 404 et 405, création d'un prêt et enregistrement de son retour.
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que chaque couche de l'architecture MVC doit avoir une responsabilité précise et que les échanges entre contrôleurs, modèles et vues doivent respecter les noms des données transmis.

### Échange n° 2

- **Partie / niveau** :  Partie 6 — Défi de niveau 3, défi B : détection des prêts en retard.
- **Essai seul avant le prompt (durée, résultat)** :  Analyse de la gestion des prêts et identification des conditions nécessaires pour considérer un prêt comme étant en retard.
- **Prompt envoyé** :  Comment ajouter une méthode enRetard() dans le modèle Pret pour récupérer les prêts non rendus dont la date de retour prévue est dépassée, puis afficher ces prêts dans une page dédiée ?
- **Réponse retenue (résumé)** :  Ajout de la méthode enRetard(), d'un test automatisé, d'une action dans PretController, d'une route GET /prets/retards et d'une vue dédiée.
- **Réponse rejetée ou modifiée, avec la raison** :  Le premier test a été modifié, car il était exécuté après la fermeture et la suppression de la base temporaire. Il a été replacé dans le bloc try et adapté pour utiliser la fonction verifier().
- **Vérification effectuée (documentation, test, relecture du code)** :  Exécution de php tests/modeles.php : 14 tests réussis, 0 échec. Vérification syntaxique du contrôleur et du fichier des routes avec php -l.
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à identifier les prêts en retard avec une requête SQL combinant une date dépassée et une date de retour effective NULL, puis à intégrer cette fonctionnalité dans l'architecture MVC.

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Warning: Undefined variable $q dans app/Views/equipements/liste.php | La variable $q utilisée dans la vue n'était pas transmise par le contrôleur, ou les noms ne correspondaient pas. | Faire correspondre les noms des variables transmis par $this->vue() avec ceux utilisés dans la vue. | Vérifier systématiquement les données transmises par le contrôleur à chaque vue. |
|"PHP Parse error: syntax error, unexpected token ""\"", expecting end of file in Command line code"|Les variables PHP étaient précédées de \ dans la commande PowerShell php -r.|	Utiliser un fichier PHP temporaire verifier-tiana.php pour exécuter la requête.|	Éviter les échappements inutiles dans les commandes PowerShell et privilégier un script PHP pour les requêtes complexes.|
|HTTP 405 Method Not Allowed lors de GET /prets/1/retour	| La route de retour accepte uniquement la méthode POST.| Effectuer le retour avec une requête POST.|	Vérifier la méthode HTTP autorisée pour chaque route.

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B — Afficher les prêts en retard.
- **Démarche suivie** :  
  - Ajout de la méthode enRetard() dans app/Models/Pret.php pour récupérer les prêts non rendus dont la date de retour prévue est dépassée.
  - Ajout d'un test automatisé pour vérifier la détection d'un prêt en retard. Résultat : 14 tests réussis, 0 échec.
  - Ajout de l'action retards() dans PretController.php.
  - Déclaration de la route GET /prets/retards.
  - Création de la vue app/Views/prets/retards.php pour afficher les prêts en retard.
- **Résultat** (captures dans `journal/seance-04/captures/`) :  
- **Limites constatées** :
  - La page doit encore être testée dans le navigateur.
  - L'affichage dépend des prêts présents dans la base de données.
  - La fonctionnalité ne prévoit pas encore de notification automatique aux emprunteurs.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**
- Modèle : Il gère les données et les règles métier de l'application, notamment les opérations sur les équipements et les prêts dans la base SQLite.
- Vue : Elle présente les informations à l'utilisateur à l'aide du HTML et de Bootstrap, sans effectuer de traitements métier.
- Contrôleur : Il reçoit les requêtes, fait appel aux modèles, prépare les données et choisit la vue à afficher.

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**
1. La vue ne doit pas accéder directement à la base de données ni appeler les modèles pour effectuer des traitements métier.
2. Le modèle ne doit pas dépendre du contrôleur ou de la vue ; il doit gérer ses propres données et règles métier indépendamment de l'affichage.

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**
Le chargeur automatique (spl_autoload_register()) permet de charger automatiquement le fichier contenant une classe lorsqu'elle est utilisée, sans devoir écrire un require pour chaque classe.

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**
Tester un modèle sans passer par le navigateur permet de vérifier directement ses méthodes, ses requêtes SQL et ses règles métier, indépendamment de l'affichage et des contrôleurs.

Dans notre projet, tests/modeles.php permet notamment de vérifier la validation, l'enregistrement, le retour des prêts et la détection des prêts en retard. Les 14 tests exécutés ont réussi.

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**
- Méthode static : Elle appartient à la classe et peut être appelée sans créer d'objet.
  Exemple dans Database.php : Database::connexion();
- Méthode d'instance : Elle appartient à un objet et nécessite de créer une instance de la classe pour être appelée.
  Exemple dans Pret.php : $pret = new Pret();
$pretsEnRetard = $pret->enRetard();
**6\. Deux limites de ce MVC fait maison**
1. Maintenance et évolution : Le routage, la gestion des erreurs, la sécurité et les autres fonctionnalités doivent être développés et maintenus manuellement, contrairement à un framework qui fournit déjà plusieurs mécanismes.
2. Gestion des fonctionnalités avancées : L'architecture ne propose pas nativement des fonctionnalités comme les middlewares, la gestion avancée des utilisateurs et des permissions ou la validation centralisée des requêtes.

---

## 9\. Bilan

- **Une notion maintenant claire** : Le fonctionnement de l'architecture MVC : le modèle gère les données et les règles métier, le contrôleur traite les requêtes et fait le lien avec le modèle et la vue, tandis que la vue s'occupe de l'affichage.

- **Une notion encore floue** : La gestion des routes et le fonctionnement interne d'un routeur, notamment la correspondance entre une URL, une méthode HTTP et une action du contrôleur.

- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : À identifier après relecture de mon code. Je dois notamment vérifier que je comprends entièrement le fonctionnement de `spl_autoload_register()` dans `app/autoload.php`.

- **Part du travail assistée par l'IA** (estimation en %) : Environ 60 %. L'IA m'a accompagnée dans la compréhension de l'architecture, la rédaction de certaines parties du code, le débogage et les tests. J'ai également écrit, adapté et vérifié du code moi-même.

- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le système de routage des URL et des méthodes HTTP.
  2. Le chargement automatique des classes (autoloader).
  3. La validation des données des formulaires.

- **Question à poser en début de séance 5** : Comment utiliser un framework PHP pour remplacer ou simplifier les fonctionnalités que nous avons développées manuellement dans notre architecture MVC ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☑ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☑ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-04/` du dépôt public  
- [x] Captures dans `journal/seance-04/captures/`  
- [x] Sources placées dans `seance-04/`, commits poussés  
- [x] Tag `seance-04` créé et poussé