# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU002635 |
| **Nom et prénom** | RAZAKARIMALALA FIfaliana valea  |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1h52  |
| **Dépôt public** | https://github.com/fifaliana-valea/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 4932578 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20:30 | 1 | Création et remplissage de la page liste.html avec les équipements. | Le validateur HTML du W3C était temporairement indisponible à cause d'un incident de sécurité. Le validateur alternatif HTML5 Validator affichait également une erreur 502 Bad Gateway. | Vérification manuelle du code HTML et poursuite de l'exercice en attendant le rétablissement des validateurs. |
| 20:45 | 2 | Complétion du formulaire HTML avec les champs emprunteur, e-mail, équipement, dates et remarques. Tests de validation native et vérification du focus en cliquant sur les labels. | Aucun problème  rencontré. |  |
| 21:09 | 3 | Intégration de Bootstrap 5.3 aux pages HTML, mise en forme de la navigation, du tableau et du formulaire avec les classes Bootstrap. | Difficulté à identifier les classes Bootstrap adaptées à chaque élément. | Consultation de la documentation officielle Bootstrap 5.3 et utilisation des classes prédéfinies sans CSS personnalisé. |
| 21:20 | 4 | Test du responsive des pages liste.html et formulaire.html aux résolutions 360 px, 768 px et 1280 px. Réalisation et classement des captures d’écran dans journal/seance-01/captures/. | Le tableau risquait de dépasser la largeur de l’écran sur mobile. | Ajout de la classe Bootstrap table-responsive autour du tableau afin de permettre le défilement horizontal sur les petits écrans. |
| 21:35 | 5 | Création de detail.html avec les informations de l'équipement, son état et l'historique des prêts. Ajout des liens de navigation vers la liste et le formulaire. | Aucun problème rencontré.	 |  |
| 22:00 | 6 | Personnalisation des couleurs de Bootstrap dans css/style.css avec le bleu ITU (#222E76) et le vert ITU (#76B729). | Certaines couleurs Bootstrap ne changeaient pas automatiquement sur tous les composants. | Modification des variables CSS et personnalisation des classes concernées, puis vérification du rendu dans le navigateur. |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La balise meta viewport permet d'adapter l'affichage d'une page web à la taille de l'écran de l'appareil utilisé (ordinateur, tablette ou smartphone).On sépare thead et tbody pour distinguer les titres des colonnes des données du tableau. Cela rend le code plus structuré, lisible et facile à gérer.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id sert à identifier un élément HTML dans la page, tandis que name définit le nom de la donnée envoyée au serveur

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie lorsque la largeur de l’écran est inférieure à 992 px. À partir de 992 px, les liens s’affichent horizontalement.La classe Bootstrap qui commande ce seuil est navbar-expand-lg.



---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 – Niveau 1 (guidé). 
- **Essai seul avant le prompt** (durée, résultat) :  Environ 5 minutes. J'ai créé et rempli la page liste.html avec les équipements. J'ai ensuite essayé de vérifier mon code HTML avec le validateur du W3C.
- **Prompt envoyé** :  « Le validateur HTML du W3C affiche un problème d'incident de sécurité et le validateur alternatif HTML5 Validator affiche une erreur 502 Bad Gateway. Que puis-je faire pour vérifier mon code HTML ? »
- **Réponse retenue** (résumé) :  Proposition de vérifier manuellement le code HTML en attendant que les validateurs soient de nouveau accessibles.
- **Réponse rejetée ou modifiée**, avec la raison :  Aucune solution alternative de validation automatique n'a été retenue, car les deux validateurs testés étaient indisponibles.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  Vérification manuelle de la structure HTML et ouverture de liste.html dans le navigateur pour contrôler l'affichage des équipements.
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris qu'en cas d'indisponibilité d'un validateur en ligne, je peux effectuer une première vérification manuelle de mon code HTML et contrôler son affichage dans le navigateur.

### Échange n° 2

- **Partie / niveau** :  Partie 3 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** :  J'ai essayé d'intégrer Bootstrap dans mes pages HTML, mais j'avais besoin d'aide pour choisir les classes adaptées à la navigation, au tableau et au formulaire.
- **Prompt envoyé** :  « Comment intégrer Bootstrap 5.3 dans mes pages liste.html et formulaire.html pour rendre la navigation, le tableau et le formulaire responsive ? »
- **Réponse retenue** :   Utilisation des classes Bootstrap comme navbar, navbar-expand-lg, container, table-striped, table-hover, form-control, row et col-md-6.
- **Réponse rejetée ou modifiée** :  J'ai conservé les classes adaptées à la maquette et évité d'ajouter du CSS personnalisé, car la consigne demandait d'utiliser Bootstrap.
- **Vérification effectuée** :  Test des deux pages dans le navigateur et vérification de l'affichage des composants Bootstrap.
- **Apprentissage** : J'ai appris à utiliser les classes prédéfinies de Bootstrap pour mettre en forme une page sans devoir écrire toutes les règles CSS moi-même.

### Échange n° 3

- **Partie / niveau** :  Partie 4 – Niveau 2 (semi-guidé).
- **Essai seul avant le prompt** :  J'ai testé le tableau sur une petite largeur d'écran et j'ai cherché comment éviter qu'il dépasse de la page sur mobile.
- **Prompt envoyé** :  « Que signifie corriger un débordement éventuel du tableau sur mobile et comment le faire avec Bootstrap ? »
- **Réponse retenue** :   Ajouter la classe table-responsive sur un élément div qui englobe le tableau afin de permettre un défilement horizontal lorsque la largeur de l'écran est insuffisante.
- **Réponse rejetée ou modifiée** :  J'ai retenu la solution table-responsive plutôt que de modifier manuellement la largeur des colonnes avec du CSS, car elle est prévue par Bootstrap.
- **Vérification effectuée** :  Test de la page avec les outils de développement du navigateur aux largeurs 360 px, 768 px et 1280 px.
- **Apprentissage** : J'ai appris que table-responsive permet de conserver la structure du tableau tout en facilitant son affichage sur les petits écrans.

### Échange n° 4

- **Partie / niveau** :  Partie 6 – Niveau 3 (défi).
- **Essai seul avant le prompt** :  J'ai essayé de personnaliser les couleurs de Bootstrap dans le fichier css/style.css en utilisant le bleu et le vert de la charte ITU.
- **Prompt envoyé** :  « Comment personnaliser les couleurs de Bootstrap 5.3 pour utiliser le bleu #222E76 et le vert #76B729 de la charte ITU ? »
- **Réponse retenue** :   Modifier les variables CSS de Bootstrap, notamment --bs-primary et --bs-success, puis personnaliser les classes concernées si certaines couleurs ne changent pas automatiquement.
- **Réponse rejetée ou modifiée** :  J'ai retenu la modification des variables CSS plutôt que de remplacer manuellement les couleurs dans chaque élément HTML, car cela permet de centraliser la personnalisation.
- **Vérification effectuée** :  Vérification du rendu des couleurs dans le navigateur sur les pages du projet.
- **Apprentissage** : J'ai appris à personnaliser les couleurs principales de Bootstrap à l'aide des variables CSS et à adapter certaines classes lorsque les variables globales ne suffisent pas.

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Le validateur W3C affiche un incident de sécurité. | Indisponibilité du service de validation. | Effectuer une vérification manuelle du code HTML. | Vérifier régulièrement la disponibilité du validateur. |

---

## 5\. Défi de niveau 3 (si réalisé)

**Pourquoi ces choix ?** J'ai choisi le défi B pour apprendre à personnaliser les couleurs de Bootstrap sans modifier directement son fichier CSS d'origine.

- **Défi choisi** (A, B, C ou D) :  B. Charte ITU
- **Démarche suivie** :  J'ai personnalisé les couleurs de Bootstrap en utilisant les variables CSS dans le fichier css/style.css. J'ai défini le bleu ITU (#222E76) comme couleur primaire et le vert ITU (#76B729) comme couleur secondaire pour les éléments concernés. J'ai ensuite chargé style.css après Bootstrap dans mes pages HTML et vérifié le résultat dans le navigateur.
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** : La modification des variables CSS ne change pas automatiquement tous les composants Bootstrap. Certains éléments nécessitent une personnalisation supplémentaire de leurs classes CSS. De plus, les couleurs personnalisées doivent être vérifiées sur les différents composants pour garantir un affichage cohérent.

Pour le défi B (Charte ITU), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste | Moins de classes, grâce aux composants prédéfinis. | Généralement plus de classes pour définir chaque propriété de style. |
| Lisibilité du HTML | HTML plus simple et plus facile à lire grâce aux classes comme table, btn et container. | HTML parfois plus chargé à cause de nombreuses classes utilitaires. |
| Rapidité pour obtenir un premier résultat | Très rapide grâce aux composants prêts à l'emploi. | Rapide, mais nécessite de choisir plusieurs classes pour chaque élément. |
| Liberté de personnalisation | Bonne, mais certaines personnalisations nécessitent de modifier les variables ou les classes CSS. | Très grande grâce aux classes utilitaires et à la configuration personnalisée. |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
- header : représente l'en-tête de la page.
- nav : contient les liens de navigation.
- main : contient le contenu principal de la page.
- footer : représente le pied de page avec les informations complémentaires

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

Pour relier le texte au champ correspondant. Lorsqu'on clique sur le label, le curseur se place automatiquement dans le champ

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

500 px, les colonnes sont empilées verticalement, car la largeur est inférieure à 768 px. À 900 px, elles sont côte à côte et chacune occupe la moitié de la ligne.

**4\. Différence entre `container` et `container-fluid`**

container possède une largeur maximale qui varie selon la taille de l'écran et centre le contenu. container-fluid occupe toute la largeur disponible de l'écran.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

Si les deux fichiers ont la même priorité CSS et que les sélecteurs ont la même spécificité, c'est la dernière règle chargée qui s'applique. Dans mon projet, style.css est chargé après Bootstrap, donc ses règles prennent généralement la priorité.

**6\. Intérêt et coût d'un framework CSS**

Un framework CSS permet de gagner du temps grâce aux classes et aux composants déjà préparés. Par contre, il faut apprendre ses classes et cela peut rendre le HTML plus chargé. Il peut aussi limiter certaines personnalisations si on ne maîtrise pas bien son fonctionnement.

---

## 7\. Bilan

- **Une notion maintenant claire** :  J'ai appris à structurer une page HTML avec les balises sémantiques, à créer des tableaux et des formulaires, et à utiliser Bootstrap pour rendre les pages responsive.
- **Une notion encore floue** :  La personnalisation des variables CSS de Bootstrap et leur fonctionnement sur les différents composants.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : fichier : css/style.css, ligne : 4, 7.
- **Part du travail assistée par l'IA** (estimation en %) :  45%
- **Question à poser en début de séance 2** : Comment utiliser JavaScript pour afficher automatiquement les informations de l'équipement sélectionné dans une seule page détail ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé
