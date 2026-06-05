
erDiagram
    Theme ||--o{ Capacite_Theme : contient
    Capacite ||--o{ Capacite_Theme : appartient
    Capacite ||--o{ Capacite_Finalite : associée
    Capacite ||--o{ Sequence : contient
    Sequence ||--o{ Seance : contient
    Finalite ||--o{ Capacite_Finalite : contient
    Evaluation ||--o{ Question : contient
    Evaluation ||--o{ Fichier_Evaluation : contient
    Question ||--o{ Question_Capacite : évalue
    Capacite ||--o{ Question_Capacite : évaluée
    Eleve ||--o{ Note : obtient
    Question ||--o{ Note : a
    Classe ||--o{ Eleve : contient
    Type_Fichier ||--o{ Fichier_Evaluation : définit
    Annee_Scolaire ||--o{ Seance : appartient
    Annee_Scolaire ||--o{ Eleve : appartient
    Utilisateur ||--o{ Classe : gère
    Utilisateur ||--o{ Utilisateur_Matiere : enseigne
    Matiere ||--o{ Utilisateur_Matiere : associée
    Utilisateur ||--o{ Theme : "créé par"
    Utilisateur ||--o{ Capacite : "créé par"
    Utilisateur ||--o{ Finalite : "créé par"
    Utilisateur ||--o{ Sequence : "créé par"
    Utilisateur ||--o{ Seance : "créé par"
    Utilisateur ||--o{ Evaluation : "créé par"
    Utilisateur ||--o{ Question : "créé par"
    Utilisateur ||--o{ Log_Connexion : génère
    Utilisateur ||--o{ Erreur_Applicative : rencontre
    Type_Erreur ||--o{ Erreur_Applicative : classifie

    Theme {
        int THE_ID PK
        string THE_Nom
        string THE_Description
        int THE_UTI_ID FK
    }

    Capacite {
        int CAP_ID PK
        string CAP_Nom
        string CAP_Description
        int CAP_UTI_ID FK
    }

    Sequence {
        int SEQ_ID PK
        int SEQ_CAP_ID FK
        string SEQ_Nom
        string SEQ_Description
        date SEQ_Date_Debut
        date SEQ_Date_Fin
        int SEQ_UTI_ID FK
    }

    Seance {
        int SEA_ID PK
        int SEA_SEQ_ID FK
        int SEA_ANS_ID FK
        string SEA_Nom
        string SEA_Description
        date SEA_Date
        int SEA_Duree
        int SEA_UTI_ID FK
    }

    Finalite {
        int FIN_ID PK
        string FIN_Nom
        string FIN_Description
        int FIN_UTI_ID FK
    }

    Evaluation {
        int EVA_ID PK
        string EVA_Nom
        date EVA_Date
        string EVA_Description
        int EVA_UTI_ID FK
    }

    Question {
        int QUE_ID PK
        int QUE_EVA_ID FK
        string QUE_Texte
        decimal QUE_Coefficient
        decimal QUE_Note_Max
        int QUE_UTI_ID FK
    }

    Question_Capacite {
        int QUC_QUE_ID PK,FK
        int QUC_CAP_ID PK,FK
        decimal QUC_Poids
    }

    Capacite_Theme {
        int CAT_CAP_ID PK,FK
        int CAT_THE_ID PK,FK
    }

    Capacite_Finalite {
        int CAF_CAP_ID PK,FK
        int CAF_FIN_ID PK,FK
    }

    Annee_Scolaire {
        int ANS_ID PK
        string ANS_Nom
        date ANS_Date_Debut
        date ANS_Date_Fin
    }

    Classe {
        int CLA_ID PK
        string CLA_Nom
        string CLA_Niveau
        int CLA_UTI_ID FK
    }

    Eleve {
        int ELE_ID PK
        string ELE_Nom
        string ELE_Prenom
        int ELE_CLA_ID FK
        int ELE_ANS_ID FK
    }

    Note {
        int NOT_ELE_ID PK,FK
        int NOT_QUE_ID PK,FK
        decimal NOT_Note
        string NOT_Commentaire
    }

    Type_Fichier {
        int TFI_ID PK
        string TFI_Nom
        string TFI_Description
    }

    Fichier_Evaluation {
        int FIE_ID PK
        int FIE_EVA_ID FK
        int FIE_TFI_ID FK
        string FIE_Nom_Fichier
        string FIE_Chemin
        date FIE_Date_Ajout
    }

    Utilisateur {
        int UTI_ID PK
        string UTI_Nom
        string UTI_Prenom
        string UTI_Email
        string UTI_MotDePasse
        string UTI_Role
    }

    Matiere {
        int MAT_ID PK
        string MAT_Nom
        string MAT_Description
    }

    Utilisateur_Matiere {
        int UMA_UTI_ID PK,FK
        int UMA_MAT_ID PK,FK
    }

    Log_Connexion {
        int LOC_ID PK
        int LOC_UTI_ID FK
        string LOC_Type
        datetime LOC_Date
        string LOC_IP_Adresse
        string LOC_Statut
    }

    Type_Erreur {
        int TEE_ID PK
        string TEE_Code
        string TEE_Nom
        string TEE_Description
    }

    Erreur_Applicative {
        int ERR_ID PK
        int ERR_UTI_ID FK
        int ERR_TEE_ID FK
        datetime ERR_Date
        string ERR_Message
        text ERR_StackTrace
        string ERR_Niveau
        string ERR_Contexte
    }
