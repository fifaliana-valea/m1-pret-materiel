# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002635 |
| **Nom et prénom** | RAZAKARIMALALA Fifaliana Valea |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | https://github.com/fifaliana-valea/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | ccec85a |
| **Système et version de PHP** | Windows / PHP 8.3.38  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☑ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21:20 | 1 | Complété les trois fichiers, exécuté php init.php deux fois et vérifié la création de pret.sqlite ainsi que son absence dans git status. | Aucune difficulté particulière. |  |
| 21:35 | 2 | Complété liste.php pour afficher dynamiquement les équipements depuis SQLite, avec les pastilles d'état et le message si la liste est vide. | Aucune difficulté particulière. |  |
| 21:50 | 3 | Rendu formulaire.php dynamique avec PHP et SQLite : chargement des équipements disponibles, validation des champs et enregistrement du prêt avec transaction. | Aucune difficulté particulière |  |
| 22:10 | 4 | Créé detail.php pour afficher les informations d’un équipement et l’historique de ses prêts, avec gestion des erreurs 404 et redirection après emprunt. | Aucune difficulté particulière | Utilisation de requêtes préparées, de http_response_code(404) et d’un affichage conditionnel. |
| 22:30 | 5 | Créé inc/header.php et inc/footer.php, puis remplacé les parties communes dans les trois pages avec include. | Aucune difficulté particulière |  |
| 22:50 | 6 | Réalisé les tests d'injection SQL et XSS, appliqué les corrections avec les requêtes préparées et l'échappement HTML, puis répondu aux questions de sécurité. | Aucune difficulté particulière | Compréhension des risques SQL et XSS et des protections adaptées |
| 23:05 | 7 | Réalisé le défi B en ajoutant une recherche combinée par désignation et par état avec une requête préparée. | Aucune difficulté particulière | Utilisation de LIKE, AND, prepare() et execute() pour sécuriser et combiner les critères de recherche. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La première exécution crée la base et insère les données. La deuxième supprime les anciennes tables et les recrée avec les données initiales.PDO::ERRMODE_EXCEPTION permet de détecter les erreurs en déclenchant des exceptions.Le fichier .sqlite n'est pas versionné car il contient des données locales. On versionne plutôt schema.sql pour pouvoir recréer la base.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
> - `<?= ... ?>` : afficher une valeur rapidement.
> -  `<?php echo ... ?>` : afficher une valeur.
> - `(int)` devant `$eq['id']` : convertir une valeur en entier.



**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, environ 150 lignes étaient identiques entre les pages (en-tête, navigation et pied de page).
> Différence entre include et require : les deux intègrent un fichier PHP. Si le fichier est introuvable, include affiche un avertissement et le script continue généralement, tandis que require provoque une erreur fatale et arrête le script.
> Fragilité du partage des variables : le fichier inclus dépend des variables définies dans le fichier principal. Si une variable est oubliée, mal orthographiée ou renommée, le résultat peut être incorrect.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :Non, une requête préparée ne suffit pas à protéger toute l'application.
> - Requête préparée : protège contre les injections SQL en séparant les données du code SQL.
> - Échappement HTML : protège contre les failles XSS en empêchant le navigateur d'interpréter les données comme du code HTML ou JavaScript.

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Des messages d'erreur signalent les champs obligatoires. | Oui |
| E-mail invalide | Un message indique que l'adresse e-mail est invalide. | oui |
| Retour antérieur à la sortie | Un message signale que les dates sont incorrectes. | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est enregistré et l'état passe à « Prêté ». | oui |
| Actualisation (F5) après enregistrement | La page de détail est affichée sans enregistrer un deuxième prêt. | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur refuse le prêt et affiche une erreur, même si la valeur a été modifiée côté navigateur. | oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  
`$sql = "SELECT * FROM equipements WHERE designation = '$q' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) :  `Vidéoprojecteur → affichage du vidéoprojecteur.`
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  
  `- la requête devient WHERE designation = '' OR '1'='1'. Tous les équipements apparaissent, car la condition '1'='1' est toujours vraie.`
- **Correction appliquée** (copiez la ligne de code) :  
  `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation = :q ORDER BY reference');`
- **Résultat après correction** :
  `la recherche normale fonctionne et l'injection SQL ne permet plus d'afficher tous les équipements.`

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
 `<strong><?= $pret['emprunteur'] ?></strong>`
- **Valeur enregistrée** :  
  `<script>alert('XSS')</script>`
- **Comportement observé dans la page** :  
  `une fenêtre d'alerte affichant « XSS » apparaît.`
- **Explication** : 
  `le navigateur interprète le contenu enregistré comme du code JavaScript et l'exécute.` 
- **Correction appliquée et résultat** :
  `utilisation de e($pret['emprunteur']). Le contenu est affiché comme du texte sans exécuter le script.`

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 3 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** (durée, résultat) : J'ai essayé de rendre le formulaire dynamique, mais j'avais besoin d'aide pour gérer la validation et l'enregistrement des prêts. 
- **Prompt envoyé** :  « Comment rendre formulaire.php dynamique avec PHP et SQLite, valider les champs et enregistrer un prêt ? »
- **Réponse retenue** (résumé) :  Utilisation de PHP pour récupérer les données, valider les champs et enregistrer le prêt avec une transaction SQL.
- **Réponse rejetée ou modifiée**, avec la raison :  Aucune modification importante.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  Tests du formulaire vide, de l'e-mail invalide, des dates et d'un prêt valide.
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à valider les données et à utiliser les transactions pour sécuriser l'enregistrement d'un prêt.

### Échange n° 2

- **Partie / niveau** :  Partie 4 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : J'ai essayé de rendre la page détail dynamique pour afficher les informations de l'équipement et son historique de prêts. 
- **Prompt envoyé** :  « Comment créer detail.php avec une requête préparée, afficher l'historique des prêts et gérer les erreurs 404 ? »
- **Réponse retenue** :  Utilisation de requêtes préparées, affichage échappé et vérification de l'identifiant de l'équipement.
- **Réponse rejetée ou modifiée** :  Aucune modification importante.
- **Vérification effectuée** :  Tests avec un identifiant valide, inexistant et vérification du bouton Emprunter.
- **Apprentissage** : J'ai appris à afficher les détails d'un équipement et à gérer les erreurs 404.

### Échange n° 3
- **Partie / niveau** : Partie 6 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : J'ai essayé de comprendre les risques des injections SQL et des failles XSS.
- **Prompt envoyé** : « Une requête préparée suffit-elle à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ? »
- **Réponse retenue** : Les requêtes préparées protègent contre les injections SQL, tandis que l'échappement HTML protège contre les failles XSS.
- **Réponse rejetée ou modifiée** : Aucune modification.
- **Vérification effectuée** : Tests d'injection SQL et XSS dans l'application locale.
- **Apprentissage** : J'ai compris qu'il faut utiliser les requêtes préparées et l'échappement HTML ensemble, car ils protègent contre des risques différents.
- 
---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B – Recherche complète.
- **Démarche suivie** :  Extension de la recherche avec deux critères combinables, désignation et état, en utilisant une requête préparée.
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** : La recherche dépend des désignations et des états disponibles dans la base de données.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
- GET : transmet les données dans l'URL. Exemple : liste.php?q=ordinateur pour rechercher un équipement.
- POST : transmet les données dans le corps de la requête. Exemple : envoyer le formulaire pour enregistrer un prêt.
  
**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
Une requête préparée sépare les données utilisateur du code SQL. Elle protège contre les injections SQL, contrairement à la concaténation qui peut permettre de modifier la requête.

**3\. Rôle de `htmlspecialchars`, et faille évitée**
htmlspecialchars() transforme les caractères spéciaux en entités HTML pour qu'ils soient affichés comme du texte. Elle protège contre les attaques XSS.

**4\. Pourquoi rediriger après un POST réussi ?**
Pour éviter qu'une actualisation de la page (F5) enregistre plusieurs fois le même prêt.

**5\. Différence entre `include` et `require`**
Les deux permettent d'intégrer un fichier PHP. Si le fichier est introuvable, include affiche un avertissement et le script continue généralement, tandis que require provoque une erreur fatale et arrête le script.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
- Le code HTML et PHP sont mélangés, ce qui rend la maintenance plus difficile.
- Certaines fonctionnalités peuvent être répétées dans plusieurs fichiers, ce qui complique les modifications et augmente les risques d'erreurs.

---

## 9\. Bilan

- **Une notion maintenant claire** :  La différence entre les requêtes préparées et la concaténation SQL, ainsi que leur rôle dans la protection contre les injections SQL.
- **Une notion encore floue** :  La gestion des transactions avec beginTransaction(), commit() et rollBack().
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  if (in_array($etat, $etatsAutorises, true)) — liste.php.
- **Part du travail assistée par l'IA** (estimation en %) :  50%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 
1. Mélange du code PHP et HTML dans les mêmes fichiers.
2. Répétition de certaines instructions SQL.
3. Validation des données qui pourrait être mieux organisée.
   
- **Question à poser en début de séance 3** :
  Comment mieux organiser le code PHP pour séparer les traitements, les données et l'affichage ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé