# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir pendant le TD et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier qui a fait quoi, quand, avec quel commit et quel prompt.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19/GroupeA |
| Date du TD | 15/12/2026 |
| Dépôt Git (URL) | https://github.com/Sandie927/ETU004987.git |
| Branche rendue | `main` |
| Dernier commit du code rendu (hash) | `5f0efaa` |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/Sandie927/ETU004987 |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | SAFIDINOMENIAINA | ETU004987 | ETU004987 | derauzier@gmail.com | Sandie927, derauzier@gmail.com |
| 2 | | | | | |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | ETU004987 | GitHub Copilot | terminé | `4293b18` |
| 1 | Table `categorie`, menu issu de la base | ETU004987 | GitHub Copilot | terminé | `5f0efaa` |
| 2 | Table `produit`, liste des produits d'une catégorie | ETU004987 | GitHub Copilot | terminé | `5f0efaa` |
| 3 | Fiche produit | | | à faire | |
| 4 | Backoffice : ajout et liste | | | à faire | |
| 5 | Backoffice : modification | | | à faire | |
| 6 | Backoffice : suppression, photos multiples | | | à faire | |
| 7 | CRUD catégorie, validations | | | à faire | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | non relevée | non relevée | ETU004987 | 0 | Initialisation et publication du projet sur GitHub ; intégration du README distant. | Projet `ecommerce/`, `template/`, ressources et documentation | `ee2649a`, `6086f44` | OK |
| 15/12/2026 | non relevée | non relevée | ETU004987 | 0 | Ajout du journal de travail et retrait du TODO précédent, puis push. | `JOURNAL-DE-TRAVAIL.md`, `TODO_TP_S3_Prepa_Examen_dec_2026.md` | `77b7297` | OK |
| 15/12/2026 | non relevée | non relevée | ETU004987 | 0 | Création du point d'entrée Flight, composition des vues, accueil Hexashop, chemins absolus, réécriture Apache et dossier d'uploads. | `ecommerce/public/index.php`, `ecommerce/public/.htaccess`, `ecommerce/public/uploads/.gitkeep`, `ecommerce/app/views/` | `4293b18` | OK ; accueil et ressources testés en HTTP |
| 15/12/2026 | non relevée | non relevée | ETU004987 | 1 | Création du modèle de catégories et affichage dynamique des catégories dans le menu ; le titre de la liste reprend le nom de la catégorie. | `ecommerce/app/models/categorie.php`, `ecommerce/public/index.php`, `ecommerce/app/views/partials/header.php`, `ecommerce/app/views/produits.php` | `5f0efaa` | Vérifié ; `/categorie/1`, `/categorie/2` et `/categorie/3` répondent `200` |
| 15/12/2026 | non relevée | non relevée | ETU004987 | 2 | Création du schéma SQLite des produits, insertion de trois produits par catégorie et affichage par catégorie avec requête préparée. | `ecommerce/sql/schema.sql`, `ecommerce/data/shop.db`, `ecommerce/app/models/produit.php`, `ecommerce/app/views/produits.php`, `ecommerce/public/index.php` | `5f0efaa` | Vérifié ; neuf produits affichés et images trouvées |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA est consigné ici, y compris les questions courtes. Les prompts sont copiés tels qu'ils ont été envoyés.

### Prompt n° 1

- **Date et heure :** 15/12/2026, 15:25
- **Auteur :** ETU004987
- **Outil et modèle :** GitHub Copilot, modèle non communiqué
- **Étape concernée :** Préparation du dépôt
- **Objectif visé :** Publier le projet sur le dépôt GitHub fourni.

**Prompt envoyé :**

```text
connecter avec mon git hub ,tout envoyer labas ,faire le plus simple possible git@github.com:Sandie927/ETU004987.git
```

**Réponse de l'IA (résumé) :**

> Le dépôt a été initialisé sur `main` et relié au dépôt GitHub.
> L'accès SSH a échoué faute de clé publique ; le projet a été envoyé en HTTPS après intégration du README distant.

**Utilisation de la réponse :** utilisée telle quelle.

- **Modifications faites par l'étudiant et raison :** Dépôt publié à la demande ; aucun changement fonctionnel du code dans cette étape.
- **Vérification :** Le push a réussi et la branche distante `main` a été vérifiée.
- **Fichier(s) et commit concernés :** Projet complet ; `ee2649a`, `6086f44`.
- **Explication personnelle :** À compléter par l'étudiant.

### Prompt n° 2

- **Date et heure :** 15/12/2026, 15:35
- **Auteur :** ETU004987
- **Outil et modèle :** GitHub Copilot, modèle non communiqué
- **Étape concernée :** Documentation et dépôt Git
- **Objectif visé :** Enregistrer et pousser les changements locaux présents.

**Prompt envoyé :**

```text
comit et push
```

**Réponse de l'IA (résumé) :**

> Les changements locaux présents ont été commités et poussés sur `main`.
> Le commit a ajouté `JOURNAL-DE-TRAVAIL.md` et supprimé le fichier TODO précédent.

**Utilisation de la réponse :** utilisée telle quelle.

- **Modifications faites par l'étudiant et raison :** Suppression du TODO et ajout de `JOURNAL-DE-TRAVAIL.md`.
- **Vérification :** Push réussi ; dépôt synchronisé avec `origin/main`.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL.md`, `TODO_TP_S3_Prepa_Examen_dec_2026.md` ; `77b7297`.
- **Explication personnelle :** J'ai supprimé le fichier `TODO_TP_S3_Prepa_Examen_dec_2026.md` car il n'avait rien à faire dans le dépôt. Comme je l'avais déjà commité et poussé sur GitHub, j'ai dû mettre à jour le dépôt et ajouter le nouveau journal à la place du TODO.

### Prompt n° 3

- **Date et heure :** 15/12/2026, heure non relevée
- **Auteur :** ETU004987
- **Outil et modèle :** GitHub Copilot, modèle non communiqué
- **Étape concernée :** 0
- **Objectif visé :** Comparer le projet aux consignes de l'étape 0 du PDF.

**Prompt envoyé :**

```text
lore le fichier pdf et qu'estce qui manque ici ,pour l'etape 0
```

**Réponse de l'IA (résumé) :**

> Le PDF demande un point d'entrée dans `public/`, un rendu commun du layout et des partials, une page d'accueil et des chemins `/assets/...`.
> L'analyse a relevé le point d'entrée mal placé, la vue d'accueil vide et la fonction `page()` qui n'assemblait pas encore le layout.

**Utilisation de la réponse :** utilisée pour préparer la correction.

- **Modifications faites par l'étudiant et raison :** Aucune modification à cette étape ; analyse préalable du PDF.
- **Vérification :** Comparaison du PDF avec les fichiers et dossiers présents.
- **Fichier(s) et commit concernés :** `TD-ecommerce-FlightPHP.pdf` ; correction réalisée ensuite dans `4293b18`.
- **Explication personnelle :** À compléter par l'étudiant.

### Prompt n° 4

- **Date et heure :** 15/12/2026, heure non relevée
- **Auteur :** ETU004987
- **Outil et modèle :** GitHub Copilot, modèle non communiqué
- **Étape concernée :** 1–2
- **Objectif visé :** Vérifier que SQLite et les données correspondent au sujet.

**Prompt envoyé :**

```text
regarde si on sqlLite est bien conforme
```

**Réponse de l'IA (résumé) :**

> La base est en SQLite et contient les tables `categorie` et `produit`, avec les champs demandés et une clé étrangère vers la catégorie.
> La vérification a trouvé 3 catégories, 9 produits (3 par catégorie), toutes les images et aucune erreur de clé étrangère.

**Utilisation de la réponse :** utilisée pour vérifier.

- **Modifications faites par l'étudiant et raison :** Aucune modification issue de cette question ; contrôle de conformité demandé.
- **Vérification :** Contrôle PDO/SQLite, `PRAGMA foreign_key_check` sans erreur et test HTTP des quatre pages.
- **Fichier(s) et commit concernés :** `ecommerce/data/shop.db`, `ecommerce/sql/schema.sql` ; `5f0efaa`.
- **Explication personnelle :** À compléter par l'étudiant.

### Prompt n° 5

- **Date et heure :** 15/12/2026, heure non relevée
- **Auteur :** ETU004987
- **Outil et modèle :** GitHub Copilot, modèle non communiqué
- **Étape concernée :** 1
- **Objectif visé :** Comprendre le modèle catégorie, le passage des données au header et la boucle du menu.

**Prompt envoyé :**

```text
explique moi les etapes a faire pour pourvoir faire Dans app/models/categorie.php, écrire la fonction liste_categories() qui retourne toutes les catégories.
• Appeler cette fonction dans la fonction page() pour que le header reçoive toujours
$categories.
• Dans partials/header.php, générer les <li> du menu avec une boucle foreach. Chaque lien
pointe vers /categorie/@id.
```

**Réponse de l'IA (résumé) :**

> `liste_categories()` lit les catégories avec PDO. `page()` appelle cette fonction et transmet le résultat au partial du header.
> Le header parcourt ensuite le tableau avec `foreach` et construit un lien `/categorie/{id}` pour chaque catégorie.

**Utilisation de la réponse :** utilisée pour comprendre l'implémentation.

- **Modifications faites par l'étudiant et raison :** Les fichiers de l'étape 1 ont été complétés avec cette organisation simple.
- **Vérification :** Présence de trois liens de catégories issus de SQLite ; routes `/categorie/1`, `/categorie/2` et `/categorie/3` répondues en HTTP 200.
- **Fichier(s) et commit concernés :** `ecommerce/app/models/categorie.php`, `ecommerce/public/index.php`, `ecommerce/app/views/partials/header.php` ; `5f0efaa`.
- **Explication personnelle :** À compléter par l'étudiant.

### Prompt n° 6

- **Date et heure :** 15/12/2026, heure non relevée
- **Auteur :** ETU004987
- **Outil et modèle :** GitHub Copilot, modèle non communiqué
- **Étape concernée :** 1–2
- **Objectif visé :** Vérifier le code et les données après l'étape 2.

**Prompt envoyé :**

```text
fais la verification
```

**Réponse de l'IA (résumé) :**

> Les routes `/`, `/categorie/1`, `/categorie/2` et `/categorie/3` répondent HTTP 200.
> SQLite contient 3 catégories et 9 produits ; les clés étrangères sont valides et les neuf fichiers image existent.

**Utilisation de la réponse :** utilisée pour vérifier.

- **Modifications faites par l'étudiant et raison :** Aucune modification liée à ce contrôle.
- **Vérification :** Commandes PDO/SQLite et requêtes HTTP exécutées.
- **Fichier(s) et commit concernés :** `ecommerce/sql/schema.sql`, `ecommerce/data/shop.db`, routes et vues des étapes 1–2 ; `5f0efaa`.
- **Explication personnelle :** À compléter par l'étudiant.

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | ETU004987 | Préparation Git | telle quelle | `6086f44` |
| 2 | ETU004987 | Documentation/Git | telle quelle | `77b7297` |
| 3 | ETU004987 | 0 | utilisée pour la correction | `4293b18` |
| 4 | ETU004987 | 1–2 | utilisée pour la vérification | `5f0efaa` |
| 5 | ETU004987 | 1 | utilisée pour comprendre l'implémentation | `5f0efaa` |
| 6 | ETU004987 | 1–2 | utilisée pour vérifier | `5f0efaa` |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 15/12/2026 | ETU004987 | 0 | `Permission denied (publickey)` lors de l'accès SSH | Aucune clé SSH disponible pour GitHub dans cet environnement | Utilisation de l'URL HTTPS ; push réussi | GitHub Copilot |
| 15/12/2026 | ETU004987 | 0 | `Failed to listen on 127.0.0.1:8000 (reason: Address already in use)` | Le port 8000 était déjà occupé | Démarrage du serveur de test sur le port 8001 | PHP CLI, avec assistance GitHub Copilot |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Résultat vérifié juste avant le présent commit documentaire (15/12/2026) :

```text
6  Sandie927 <derauzier@gmail.com>
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| ETU004987 (Sandie927) | 5 | 70 % (estimation à confirmer) | Initialisation Git, publication du dépôt et étapes 0, 1 et 2 avec assistance de GitHub Copilot |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | À compléter par l'étudiant. | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | Accueil Flight affiché ; validation HTTP effectuée sur le port 8001. |
| 1 | oui | Catégories affichées depuis SQLite dans le menu ; routes vérifiées. |
| 2 | oui | Liste des produits par catégorie ; 3 produits par catégorie, images présentes. |
| 3 | non | Fiche produit à créer. |
| 4 | non | Backoffice d'ajout et de liste à créer. |
| 5 | non | Modification produit à créer. |
| 6 | non | Suppression et photos multiples à créer. |
| 7 | non | CRUD catégorie et validations à créer. |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé).
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1).
- [ ] Tous les membres ont des commits à leur nom.
- [ ] Les messages de commit suivent le format `[etape-N] description courte`.
- [x] Le fichier `sql/schema.sql` crée les tables et insère des données de test.
- [x] Le projet démarre avec les dépendances installées et `php -S localhost:8000 -t public`.
- [ ] Les sections 2, 3, 4 et 6 sont entièrement remplies.
- [x] Chaque prompt IA utilisé figure dans la section 4, avec son auteur.
- [x] Les lignes d'exemple ont été supprimées.