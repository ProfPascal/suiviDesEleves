# 📚 Documentation de la Base de Données - Gestion des Évaluations

**Version** : 1.0  
**Date** : 05/06/2026  
**Auteur** : Pascal BERNARD

---

---

## 🎯 Introduction

Ce document décrit le **schéma relationnel** d'une base de données conçue pour gérer :

- **Les évaluations** (devoirs, TP, etc.) et leurs **questions**.
- **Les compétences (capacités)** évaluées, organisées en **thèmes** et **finalités**.
- **Les séquences et séances** pédagogiques, liées à un **calendrier annuel**.
- **Les utilisateurs** (enseignants, élèves, administrateurs) avec un **environnement isolé** (chaque utilisateur gère ses propres données).
- **Les logs de connexion** et **erreurs applicatives** pour le suivi technique.

---

---

## 📌 Fonctionnalités Principales

---

### 1️⃣ Gestion des Utilisateurs

**Objectif** : Authentifier et gérer les rôles des utilisateurs (enseignants, élèves, administrateurs).

#### **Tables concernées** :

- `Utilisateur` : Stocke les informations des utilisateurs.
- `Utilisateur_Matiere` : Associe un utilisateur aux matières qu’il enseigne.

#### **Champs clés** :


| Table               | Champ                      | Type        | Description                                |
| ------------------- | -------------------------- | ----------- | ------------------------------------------ |
| Utilisateur         | `UTI_ID`                   | INT (PK)    | Identifiant unique.                        |
| Utilisateur         | `UTI_Nom`, `UTI_Prenom`    | VARCHAR     | Nom et prénom.                             |
| Utilisateur         | `UTI_Email`                | VARCHAR     | Email unique pour la connexion.            |
| Utilisateur         | `UTI_MotDePasse`           | VARCHAR     | Mot de passe chiffré.                      |
| Utilisateur         | `UTI_Role`                 | VARCHAR     | Rôle (ex: "Enseignant", "Élève", "Admin"). |
| Utilisateur_Matiere | `UMA_UTI_ID`, `UMA_MAT_ID` | INT (PK,FK) | Lien entre un utilisateur et une matière.  |


#### **Exemple concret** :

**Cas d'usage** : Créer un compte enseignant pour "Jean Dupont" qui enseigne les "Mathématiques" et l'"Informatique".

```sql
-- 1. Créer l'utilisateur
INSERT INTO Utilisateur (UTI_Nom, UTI_Prenom, UTI_Email, UTI_MotDePasse, UTI_Role)
VALUES ('Dupont', 'Jean', 'jean.dupont@ecole.fr', 'motdepasse_chiffré', 'Enseignant');

-- 2. Récupérer l'ID de l'utilisateur (supposons UTI_ID = 1)
-- 3. Créer les matières (si elles n'existent pas)
INSERT INTO Matiere (MAT_Nom, MAT_Description)
VALUES ('Mathématiques', 'Cours de mathématiques pour le lycée'),
       ('Informatique', 'Cours d''algorithme et programmation');

-- 4. Associer l'utilisateur aux matières
INSERT INTO Utilisateur_Matiere (UMA_UTI_ID, UMA_MAT_ID)
VALUES (1, 1), (1, 2); -- 1 = Mathématiques, 2 = Informatique
```

---

### 2️⃣ Gestion des Classes et Élèves

**Objectif** : Organiser les élèves en classes et les lier à une année scolaire.

#### **Tables concernées** :

- `Classe` : Liste des classes (ex: "Terminale A", "1ère B").
- `Eleve` : Liste des élèves, liés à une classe et une année scolaire.
- `Annee_Scolaire` : Calendrier des années scolaires (ex: 2025-2026).

#### **Champs clés** :


| Table          | Champ                                       | Type          | Description                                 |
| -------------- | ------------------------------------------- | ------------- | ------------------------------------------- |
| Classe         | `CLA_ID`                                    | INT (PK)      | Identifiant unique.                         |
| Classe         | `CLA_Nom`, `CLA_Niveau`                     | VARCHAR       | Nom et niveau (ex: "Terminale", "Seconde"). |
| Classe         | `CLA_UTI_ID`                                | INT (FK)      | Enseignant responsable de la classe.        |
| Eleve          | `ELE_ID`                                    | INT (PK)      | Identifiant unique.                         |
| Eleve          | `ELE_Nom`, `ELE_Prenom`                     | VARCHAR       | Nom et prénom de l’élève.                   |
| Eleve          | `ELE_CLA_ID`, `ELE_ANS_ID`                  | INT (FK)      | Classe et année scolaire de l’élève.        |
| Annee_Scolaire | `ANS_ID`                                    | INT (PK)      | Identifiant unique.                         |
| Annee_Scolaire | `ANS_Nom`, `ANS_Date_Debut`, `ANS_Date_Fin` | VARCHAR, DATE | Nom et période de l’année scolaire.         |


#### **Exemple concret** :

**Cas d'usage** : Créer une classe "Terminale A" pour l’année scolaire 2025-2026, gérée par Jean Dupont (UTI_ID = 1), et y ajouter 2 élèves.

```sql
-- 1. Créer l'année scolaire
INSERT INTO Annee_Scolaire (ANS_Nom, ANS_Date_Debut, ANS_Date_Fin)
VALUES ('2025-2026', '2025-09-01', '2026-06-30');

-- 2. Créer la classe
INSERT INTO Classe (CLA_Nom, CLA_Niveau, CLA_UTI_ID)
VALUES ('Terminale A', 'Terminale', 1); -- 1 = Jean Dupont

-- 3. Ajouter des élèves (supposons ANS_ID = 1 et CLA_ID = 1)
INSERT INTO Eleve (ELE_Nom, ELE_Prenom, ELE_CLA_ID, ELE_ANS_ID)
VALUES ('Martin', 'Alice', 1, 1),
       ('Bernard', 'Pascal', 1, 1);
```

---

### 3️⃣ Gestion des Thèmes, Capacités et Finalités

**Objectif** : Définir les **compétences (capacités)** à évaluer, organisées en **thèmes** et associées à des **finalités** pédagogiques.

#### **Tables concernées** :

- `Theme` : Thèmes pédagogiques (ex: "Algorithmes", "Bases de données").
- `Capacite` : Compétences à évaluer (ex: "Comprendre un algorithme", "Écrire une requête SQL").
- `Finalite` : Objectifs pédagogiques (ex: "Analyser", "Créer").
- `Capacite_Theme` : Lien entre une capacité et un thème.
- `Capacite_Finalite` : Lien entre une capacité et une finalité.

#### **Champs clés** :


| Table    | Champ                        | Type          | Description                         |
| -------- | ---------------------------- | ------------- | ----------------------------------- |
| Theme    | `THE_ID`                     | INT (PK)      | Identifiant unique.                 |
| Theme    | `THE_Nom`, `THE_Description` | VARCHAR, TEXT | Nom et description du thème.        |
| Theme    | `THE_UTI_ID`                 | INT (FK)      | Utilisateur qui a créé le thème.    |
| Capacite | `CAP_ID`                     | INT (PK)      | Identifiant unique.                 |
| Capacite | `CAP_Nom`, `CAP_Description` | VARCHAR, TEXT | Nom et description de la capacité.  |
| Capacite | `CAP_UTI_ID`                 | INT (FK)      | Utilisateur qui a créé la capacité. |
| Finalite | `FIN_ID`                     | INT (PK)      | Identifiant unique.                 |
| Finalite | `FIN_Nom`, `FIN_Description` | VARCHAR, TEXT | Nom et description de la finalité.  |
| Finalite | `FIN_UTI_ID`                 | INT (FK)      | Utilisateur qui a créé la finalité. |


#### **Exemple concret** :

**Cas d'usage** : Créer un thème "Algorithmes" avec une capacité "Comprendre un algorithme" liée à la finalité "Analyser".

```sql
-- 1. Créer le thème (UTI_ID = 1 pour Jean Dupont)
INSERT INTO Theme (THE_Nom, THE_Description, THE_UTI_ID)
VALUES ('Algorithmes', 'Étude des algorithmes de base', 1);

-- 2. Créer la finalité
INSERT INTO Finalite (FIN_Nom, FIN_Description, FIN_UTI_ID)
VALUES ('Analyser', 'Capacité à analyser un problème', 1);

-- 3. Créer la capacité
INSERT INTO Capacite (CAP_Nom, CAP_Description, CAP_UTI_ID)
VALUES ('Comprendre un algorithme', 'Savoir expliquer le fonctionnement d''un algorithme', 1);

-- 4. Lier la capacité au thème (supposons THE_ID = 1 et CAP_ID = 1)
INSERT INTO Capacite_Theme (CAT_CAP_ID, CAT_THE_ID)
VALUES (1, 1);

-- 5. Lier la capacité à la finalité (supposons FIN_ID = 1)
INSERT INTO Capacite_Finalite (CAF_CAP_ID, CAF_FIN_ID)
VALUES (1, 1);
```

---

### 4️⃣ Gestion des Séquences et Séances

**Objectif** : Organiser les **séquences pédagogiques** (ex: "Séquence 1 : Introduction aux algorithmes") et leurs **séances** (cours, TD, TP).

#### **Tables concernées** :

- `Sequence` : Séquences pédagogiques, liées à une capacité.
- `Seance` : Séances (cours, TD, TP) liées à une séquence et une année scolaire.

#### **Champs clés** :


| Table    | Champ                            | Type          | Description                               |
| -------- | -------------------------------- | ------------- | ----------------------------------------- |
| Sequence | `SEQ_ID`                         | INT (PK)      | Identifiant unique.                       |
| Sequence | `SEQ_CAP_ID`                     | INT (FK)      | Capacité associée à la séquence.          |
| Sequence | `SEQ_Nom`, `SEQ_Description`     | VARCHAR, TEXT | Nom et description.                       |
| Sequence | `SEQ_Date_Debut`, `SEQ_Date_Fin` | DATE          | Période de la séquence.                   |
| Sequence | `SEQ_UTI_ID`                     | INT (FK)      | Utilisateur qui a créé la séquence.       |
| Seance   | `SEA_ID`                         | INT (PK)      | Identifiant unique.                       |
| Seance   | `SEA_SEQ_ID`                     | INT (FK)      | Séquence à laquelle appartient la séance. |
| Seance   | `SEA_ANS_ID`                     | INT (FK)      | Année scolaire de la séance.              |
| Seance   | `SEA_Nom`, `SEA_Description`     | VARCHAR, TEXT | Nom et description.                       |
| Seance   | `SEA_Date`, `SEA_Duree`          | DATE, INT     | Date et durée (en minutes).               |
| Seance   | `SEA_UTI_ID`                     | INT (FK)      | Utilisateur qui a créé la séance.         |


#### **Exemple concret** :

**Cas d'usage** : Créer une séquence "Introduction aux algorithmes" avec 2 séances pour l’année scolaire 2025-2026.

```sql
-- 1. Créer la séquence (supposons CAP_ID = 1 pour "Comprendre un algorithme")
INSERT INTO Sequence (SEQ_CAP_ID, SEQ_Nom, SEQ_Description, SEQ_Date_Debut, SEQ_Date_Fin, SEQ_UTI_ID)
VALUES (1, 'Introduction aux algorithmes', 'Séquence sur les bases des algorithmes', '2025-09-10', '2025-10-15', 1);

-- 2. Ajouter des séances (supposons SEQ_ID = 1 et ANS_ID = 1)
INSERT INTO Seance (SEA_SEQ_ID, SEA_ANS_ID, SEA_Nom, SEA_Description, SEA_Date, SEA_Duree, SEA_UTI_ID)
VALUES (1, 1, 'Cours 1 : Notions de base', 'Introduction aux concepts fondamentaux', '2025-09-12', 60, 1),
       (1, 1, 'TD 1 : Exercices', 'Exercices sur les algorithmes simples', '2025-09-19', 90, 1);
```

---

### 5️⃣ Gestion des Évaluations et Questions

**Objectif** : Créer des **évaluations** (DS, TP, etc.) avec des **questions** liées à des capacités.

#### **Tables concernées** :

- `Evaluation` : Évaluations (ex: "DS1 - Algorithmes").
- `Question` : Questions de l’évaluation, avec un coefficient et une note maximale.
- `Question_Capacite` : Lien entre une question et une capacité évaluée.

#### **Champs clés** :


| Table             | Champ                             | Type          | Description                                   |
| ----------------- | --------------------------------- | ------------- | --------------------------------------------- |
| Evaluation        | `EVA_ID`                          | INT (PK)      | Identifiant unique.                           |
| Evaluation        | `EVA_Nom`, `EVA_Description`      | VARCHAR, TEXT | Nom et description.                           |
| Evaluation        | `EVA_Date`                        | DATE          | Date de l’évaluation.                         |
| Evaluation        | `EVA_UTI_ID`                      | INT (FK)      | Utilisateur qui a créé l’évaluation.          |
| Question          | `QUE_ID`                          | INT (PK)      | Identifiant unique.                           |
| Question          | `QUE_EVA_ID`                      | INT (FK)      | Évaluation à laquelle appartient la question. |
| Question          | `QUE_Texte`                       | TEXT          | Texte de la question.                         |
| Question          | `QUE_Coefficient`, `QUE_Note_Max` | DECIMAL       | Coefficient et note maximale.                 |
| Question          | `QUE_UTI_ID`                      | INT (FK)      | Utilisateur qui a créé la question.           |
| Question_Capacite | `QUC_QUE_ID`, `QUC_CAP_ID`        | INT (PK,FK)   | Lien entre une question et une capacité.      |
| Question_Capacite | `QUC_Poids`                       | DECIMAL       | Poids de la capacité dans la note (ex: 1.0).  |


#### **Exemple concret** :

**Cas d'usage** : Créer une évaluation "DS1 - Algorithmes" avec 2 questions liées à la capacité "Comprendre un algorithme".

```sql
-- 1. Créer l'évaluation (UTI_ID = 1)
INSERT INTO Evaluation (EVA_Nom, EVA_Date, EVA_Description, EVA_UTI_ID)
VALUES ('DS1 - Algorithmes', '2025-10-20', 'Devoir surveillé sur les algorithmes', 1);

-- 2. Ajouter des questions (supposons EVA_ID = 1)
INSERT INTO Question (QUE_EVA_ID, QUE_Texte, QUE_Coefficient, QUE_Note_Max, QUE_UTI_ID)
VALUES (1, 'Expliquez l''algorithme de tri à bulles.', 2, 20, 1),
       (1, 'Écrivez un algorithme pour calculer la factorielle d''un nombre.', 1, 10, 1);

-- 3. Lier les questions à la capacité (supposons QUE_ID = 1, 2 et CAP_ID = 1)
INSERT INTO Question_Capacite (QUC_QUE_ID, QUC_CAP_ID, QUC_Poids)
VALUES (1, 1, 1.0),
       (2, 1, 1.0);
```

---

### 6️⃣ Gestion des Notes

**Objectif** : Enregistrer les **notes** des élèves pour chaque question d’une évaluation.

#### **Tables concernées** :

- `Note` : Notes attribuées aux élèves pour chaque question.

#### **Champs clés** :


| Table | Champ             | Type        | Description                  |
| ----- | ----------------- | ----------- | ---------------------------- |
| Note  | `NOT_ELE_ID`      | INT (PK,FK) | Élève concerné.              |
| Note  | `NOT_QUE_ID`      | INT (PK,FK) | Question concernée.          |
| Note  | `NOT_Note`        | DECIMAL     | Note obtenue (ex: 15.5).     |
| Note  | `NOT_Commentaire` | TEXT        | Commentaire de l’enseignant. |


#### **Exemple concret** :

**Cas d'usage** : Attribuer des notes à Alice Martin (ELE_ID = 1) et Pascal Bernard (ELE_ID = 2) pour les questions du DS1.

```sql
-- 1. Attribuer des notes (supposons QUE_ID = 1 et 2)
INSERT INTO Note (NOT_ELE_ID, NOT_QUE_ID, NOT_Note, NOT_Commentaire)
VALUES (1, 1, 18.0, 'Très bonne explication'),
       (1, 2, 9.0, 'Algorithme correct mais incomplet'),
       (2, 1, 15.0, 'Bonne compréhension'),
       (2, 2, 8.0, 'Erreur dans la boucle');
```

---

### 7️⃣ Gestion des Fichiers

**Objectif** : Associer des **fichiers** (énoncés, corrections, scripts) aux évaluations.

#### **Tables concernées** :

- `Type_Fichier` : Types de fichiers (ex: "Énoncé", "Correction", "Script Python").
- `Fichier_Evaluation` : Fichiers liés à une évaluation.

#### **Champs clés** :


| Table              | Champ                           | Type          | Description               |
| ------------------ | ------------------------------- | ------------- | ------------------------- |
| Type_Fichier       | `TFI_ID`                        | INT (PK)      | Identifiant unique.       |
| Type_Fichier       | `TFI_Nom`, `TFI_Description`    | VARCHAR, TEXT | Nom et description.       |
| Fichier_Evaluation | `FIE_ID`                        | INT (PK)      | Identifiant unique.       |
| Fichier_Evaluation | `FIE_EVA_ID`                    | INT (FK)      | Évaluation associée.      |
| Fichier_Evaluation | `FIE_TFI_ID`                    | INT (FK)      | Type de fichier.          |
| Fichier_Evaluation | `FIE_Nom_Fichier`, `FIE_Chemin` | VARCHAR       | Nom et chemin du fichier. |
| Fichier_Evaluation | `FIE_Date_Ajout`                | DATE          | Date d’ajout.             |


#### **Exemple concret** :

**Cas d'usage** : Ajouter un énoncé et une correction pour le DS1.

```sql
-- 1. Créer les types de fichiers
INSERT INTO Type_Fichier (TFI_Nom, TFI_Description)
VALUES ('Énoncé', 'Fichier contenant l''énoncé de l''évaluation'),
       ('Correction', 'Fichier contenant la correction de l''évaluation');

-- 2. Ajouter les fichiers (supposons EVA_ID = 1, TFI_ID = 1 pour "Énoncé" et 2 pour "Correction")
INSERT INTO Fichier_Evaluation (FIE_EVA_ID, FIE_TFI_ID, FIE_Nom_Fichier, FIE_Chemin, FIE_Date_Ajout)
VALUES (1, 1, 'DS1_Enonce.pdf', '/evaluations/DS1/DS1_Enonce.pdf', '2025-10-15'),
       (1, 2, 'DS1_Correction.pdf', '/evaluations/DS1/DS1_Correction.pdf', '2025-10-25');
```

---

### 8️⃣ Gestion des Connexions et Erreurs

**Objectif** : Suivre les **connexions** des utilisateurs et enregistrer les **erreurs applicatives**.

#### **Tables concernées** :

- `Log_Connexion` : Historique des connexions/déconnexions.
- `Type_Erreur` : Liste des types d’erreurs prédéfinis.
- `Erreur_Applicative` : Erreurs rencontrées par les utilisateurs.

#### **Champs clés** :


| Table              | Champ                           | Type          | Description                                                 |
| ------------------ | ------------------------------- | ------------- | ----------------------------------------------------------- |
| Log_Connexion      | `LOC_ID`                        | INT (PK)      | Identifiant unique.                                         |
| Log_Connexion      | `LOC_UTI_ID`                    | INT (FK)      | Utilisateur concerné.                                       |
| Log_Connexion      | `LOC_Type`                      | ENUM          | "Connexion" ou "Déconnexion".                               |
| Log_Connexion      | `LOC_Date`                      | DATETIME      | Date et heure de l’événement.                               |
| Log_Connexion      | `LOC_IP_Adresse`                | VARCHAR       | Adresse IP de l’utilisateur.                                |
| Log_Connexion      | `LOC_Statut`                    | ENUM          | Statut (ex: "Succès", "Échec - Mot de passe incorrect").    |
| Type_Erreur        | `TEE_ID`                        | INT (PK)      | Identifiant unique.                                         |
| Type_Erreur        | `TEE_Code`, `TEE_Nom`           | VARCHAR       | Code et nom de l’erreur.                                    |
| Type_Erreur        | `TEE_Description`               | TEXT          | Description de l’erreur.                                    |
| Erreur_Applicative | `ERR_ID`                        | INT (PK)      | Identifiant unique.                                         |
| Erreur_Applicative | `ERR_UTI_ID`                    | INT (FK)      | Utilisateur concerné (peut être NULL).                      |
| Erreur_Applicative | `ERR_TEE_ID`                    | INT (FK)      | Type d’erreur associé.                                      |
| Erreur_Applicative | `ERR_Date`                      | DATETIME      | Date et heure de l’erreur.                                  |
| Erreur_Applicative | `ERR_Message`, `ERR_StackTrace` | VARCHAR, TEXT | Message et détails techniques.                              |
| Erreur_Applicative | `ERR_Niveau`                    | ENUM          | Niveau de gravité ("INFO", "WARNING", "ERROR", "CRITICAL"). |
| Erreur_Applicative | `ERR_Contexte`                  | VARCHAR       | Contexte de l’erreur (ex: "Création d’évaluation").         |


#### **Exemple concret** :

**Cas d'usage** : Enregistrer une connexion réussie et une erreur applicative.

```sql
-- 1. Enregistrer une connexion réussie (UTI_ID = 1)
INSERT INTO Log_Connexion (LOC_UTI_ID, LOC_Type, LOC_IP_Adresse, LOC_Statut)
VALUES (1, 'Connexion', '192.168.1.100', 'Succès');

-- 2. Créer un type d'erreur
INSERT INTO Type_Erreur (TEE_Code, TEE_Nom, TEE_Description)
VALUES ('ERR_001', 'Erreur de création d''évaluation', 'Impossible de créer une évaluation sans capacité associée');

-- 3. Enregistrer une erreur (supposons TEE_ID = 1)
INSERT INTO Erreur_Applicative (ERR_UTI_ID, ERR_TEE_ID, ERR_Message, ERR_StackTrace, ERR_Niveau, ERR_Contexte)
VALUES (1, 1, 'Aucune capacité sélectionnée pour l''évaluation', 'Stack trace...', 'ERROR', 'Création d''évaluation');
```

---

## 🔍 Requêtes Utiles

### 1. Récupérer toutes les évaluations d’un utilisateur

```sql
SELECT EVA_ID, EVA_Nom, EVA_Date, EVA_Description
FROM Evaluation
WHERE EVA_UTI_ID = 1; -- Remplacez 1 par l'ID de l'utilisateur
```

### 2. Récupérer les notes d’un élève pour une évaluation

```sql
SELECT q.QUE_Texte, n.NOT_Note, n.NOT_Commentaire
FROM Note n
JOIN Question q ON n.NOT_QUE_ID = q.QUE_ID
JOIN Evaluation e ON q.QUE_EVA_ID = e.EVA_ID
WHERE n.NOT_ELE_ID = 1 AND e.EVA_ID = 1; -- Remplacez 1 par l'ID de l'élève et de l'évaluation
```

### 3. Récupérer les capacités évaluées dans une évaluation

```sql
SELECT c.CAP_Nom, qc.QUC_Poids
FROM Question_Capacite qc
JOIN Capacite c ON qc.QUC_CAP_ID = c.CAP_ID
JOIN Question q ON qc.QUC_QUE_ID = q.QUE_ID
WHERE q.QUE_EVA_ID = 1; -- Remplacez 1 par l'ID de l'évaluation
```

### 4. Récupérer les séances d’une séquence

```sql
SELECT SEA_Nom, SEA_Date, SEA_Duree
FROM Seance
WHERE SEA_SEQ_ID = 1; -- Remplacez 1 par l'ID de la séquence
```

### 5. Récupérer les erreurs d’un utilisateur

```sql
SELECT e.ERR_Date, te.TEE_Nom, e.ERR_Message, e.ERR_Niveau
FROM Erreur_Applicative e
JOIN Type_Erreur te ON e.ERR_TEE_ID = te.TEE_ID
WHERE e.ERR_UTI_ID = 1; -- Remplacez 1 par l'ID de l'utilisateur
```

---

## 📌 Schéma Relationnel Résumé

Voici un résumé des **relations principales** entre les tables :

- **Utilisateur** → **Classe**, **Theme**, **Capacite**, **Finalite**, **Sequence**, **Seance**, **Evaluation**, **Question**, **Log_Connexion**, **Erreur_Applicative**
- **Classe** → **Eleve**
- **Annee_Scolaire** → **Seance**, **Eleve**
- **Theme** ↔ **Capacite** (via `Capacite_Theme`)
- **Capacite** → **Sequence**, **Question_Capacite**
- **Capacite** ↔ **Finalite** (via `Capacite_Finalite`)
- **Evaluation** → **Question**, **Fichier_Evaluation**
- **Question** ↔ **Capacite** (via `Question_Capacite`)
- **Question** → **Note**
- **Type_Fichier** → **Fichier_Evaluation**
- **Type_Erreur** → **Erreur_Applicative**

---

## 💡 Bonnes Pratiques

1. **Isolation des données** : Toujours filtrer les requêtes par `**[Prefix]_UTI_ID**` pour afficher uniquement les données de l’utilisateur connecté.
  &nbsp;
2. **Gestion des erreurs** : Utiliser `ON DELETE CASCADE` pour supprimer automatiquement les données liées (ex: supprimer une capacité supprimera ses séquences et questions associées).
3. **Sécurité** :
  - Chiffrer les mots de passe (utiliser `bcrypt` ou `SHA-256`).
  - Limiter les permissions des rôles (ex: un élève ne peut pas modifier une évaluation).
4. **Optimisation** :
  - Ajouter des **index** sur les champs fréquemment interrogés (ex: `EVA_UTI_ID`, `QUE_EVA_ID`).
  - Utiliser des **transactions** pour les opérations critiques (ex: création d’une évaluation avec ses questions).

---