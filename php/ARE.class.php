<?php
/**
 * Classe ARE (Application Error Handler) pour gérer les erreurs de l'application.
 * Cette classe permet de :
 * - Assigner un code d'erreur unique à chaque type d'erreur.
 * - Journaliser les erreurs dans un fichier ou une base de données.
 * - Afficher des messages d'erreur adaptés à l'utilisateur ou au développeur.
 * - Gérer les exceptions de manière centralisée.
 */
class ARE
{
    // Codes d'erreur par catégorie (1xxx: Connexion, 2xxx: Base de données, 3xxx: Validation, etc.)
    const ERR_CONNEXION_DB = 1001;          // Erreur de connexion à la base de données
    const ERR_QUERY_DB = 1002;             // Erreur d'exécution de requête SQL
    const ERR_CHIFREMENT = 2001;           // Erreur de chiffrement/déchiffrement
    const ERR_FICHIER_MANQUANT = 2002;     // Fichier manquant (ex: donnees.txt)
    const ERR_CLE_INVALIDE = 2003;         // Clé de chiffrement invalide
    const ERR_VALIDATION_CHAMP = 3001;     // Champ obligatoire manquant
    const ERR_VALIDATION_EMAIL = 3002;     // Email invalide
    const ERR_VALIDATION_CODE_POSTAL = 3003; // Code postal invalide
    const ERR_INSERTION_DB = 4001;          // Échec de l'insertion en base de données
    const ERR_ACCES_INTERDIT = 5001;        // Accès non autorisé
    const ERR_FONCTIONNALITE_INDISPONIBLE = 5002; // Fonctionnalité temporairement indisponible

    // Niveaux de gravité
    const LEVEL_INFO = 'INFO';
    const LEVEL_WARNING = 'WARNING';
    const LEVEL_ERROR = 'ERROR';
    const LEVEL_CRITICAL = 'CRITICAL';

    // Chemin du fichier de log
    private static $logFile = 'logs/are_errors.log';

    // Tableau des messages d'erreur par code
    private static $errorMessages = [
        self::ERR_CONNEXION_DB => 'Erreur de connexion à la base de données.',
        self::ERR_QUERY_DB => 'Erreur lors de l\'exécution de la requête SQL.',
        self::ERR_CHIFREMENT => 'Erreur de chiffrement ou déchiffrement des données.',
        self::ERR_FICHIER_MANQUANT => 'Fichier de configuration manquant.',
        self::ERR_CLE_INVALIDE => 'Clé de chiffrement invalide ou mal formatée.',
        self::ERR_VALIDATION_CHAMP => 'Un ou plusieurs champs obligatoires sont manquants.',
        self::ERR_VALIDATION_EMAIL => 'L\'adresse email n\'est pas valide.',
        self::ERR_VALIDATION_CODE_POSTAL => 'Le code postal doit contenir 5 chiffres.',
        self::ERR_INSERTION_DB => 'Échec de l\'insertion dans la base de données.',
        self::ERR_ACCES_INTERDIT => 'Accès non autorisé.',
        self::ERR_FONCTIONNALITE_INDISPONIBLE => 'La fonctionnalité demandée est temporairement indisponible.'
    ];

    /**
     * Initialise le fichier de log si nécessaire.
     */
    private static function initLogFile()
    {
        $logDir = dirname(self::$logFile);
        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true);
        }
        if (!file_exists(self::$logFile)) {
            file_put_contents(self::$logFile, '');
        }
    }

    /**
     * Journalise une erreur dans le fichier de log.
     *
     * @param int    $errorCode    Code de l'erreur.
     * @param string $message      Message d'erreur détaillé.
     * @param string $level        Niveau de gravité (INFO, WARNING, ERROR, CRITICAL).
     * @param string $context      Contexte supplémentaire (ex: nom de la fonction, fichier, etc.).
     */
    private static function logError($errorCode, $message, $level = self::LEVEL_ERROR, $context = '')
    {
        self::initLogFile();

        $timestamp = date('Y-m-d H:i:s');
        $logEntry = sprintf(
            "[%s] [%s] [Code: %d] %s %s\n",
            $timestamp,
            $level,
            $errorCode,
            $message,
            !empty($context) ? "(Contexte: $context)" : ''
        );

        file_put_contents(self::$logFile, $logEntry, FILE_APPEND);
    }

    /**
     * Gère une exception et retourne un message d'erreur formaté.
     *
     * @param Exception $e         Exception à gérer.
     * @param int       $errorCode Code d'erreur à associer.
     * @param string    $context   Contexte supplémentaire.
     * @return string               Message d'erreur formaté pour l'utilisateur.
     */
    public static function handleException(Exception $e, $errorCode, $context = '')
    {
        $message = self::$errorMessages[$errorCode] ?? 'Une erreur inconnue est survenue.';
        $level = self::LEVEL_ERROR;

        // Déterminer le niveau de gravité en fonction du code d'erreur
        if ($errorCode >= 5000) {
            $level = self::LEVEL_CRITICAL;
        } elseif ($errorCode >= 4000) {
            $level = self::LEVEL_ERROR;
        } elseif ($errorCode >= 3000) {
            $level = self::LEVEL_WARNING;
        }

        // Journaliser l'erreur
        self::logError($errorCode, $e->getMessage(), $level, $context);

        // Retourner un message adaptée à l'utilisateur
        return $message;
    }

    /**
     * Lance une exception avec un code d'erreur personnalisé.
     *
     * @param int    $errorCode Code d'erreur.
     * @param string $message   Message d'erreur détaillé (optionnel).
     * @param string $context   Contexte supplémentaire (optionnel).
     * @throws Exception        Exception avec le code d'erreur et le message.
     */
    public static function throwException($errorCode, $message = '', $context = '')
    {
        $defaultMessage = self::$errorMessages[$errorCode] ?? 'Erreur inconnue.';
        $fullMessage = !empty($message) ? $message : $defaultMessage;

        // Journaliser l'erreur avant de lancer l'exception
        self::logError($errorCode, $fullMessage, self::LEVEL_ERROR, $context);

        throw new Exception($fullMessage, $errorCode);
    }

    /**
     * Affiche une erreur à l'utilisateur sous forme de page HTML.
     *
     * @param int    $errorCode Code d'erreur.
     * @param string $title     Titre de la page d'erreur.
     * @param string $context   Contexte supplémentaire (optionnel).
     */
    public static function displayError($errorCode, $title = 'Erreur', $context = '')
    {
        $message = self::$errorMessages[$errorCode] ?? 'Une erreur inconnue est survenue.';
        $level = self::LEVEL_ERROR;

        if ($errorCode >= 5000) {
            $level = self::LEVEL_CRITICAL;
        }

        self::logError($errorCode, $message, $level, $context);

        // Afficher une page d'erreur HTML
        echo "<!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <title>$title</title>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #f4f4f9; }
                .error-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); max-width: 600px; margin: 0 auto; }
                h1 { color: #d9534f; }
                p { color: #333; }
                a { color: #337ab7; text-decoration: none; }
                a:hover { text-decoration: underline; }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <h1>$title</h1>
                <p>$message</p>
                <p><a href='javascript:history.back()'>Retour à la page précédente</a></p>
            </div>
        </body>
        </html>";

        exit;
    }

    /**
     * Vérifie si un code d'erreur est valide.
     *
     * @param int $errorCode Code d'erreur à vérifier.
     * @return bool          True si le code est valide, false sinon.
     */
    public static function isValidErrorCode($errorCode)
    {
        return array_key_exists($errorCode, self::$errorMessages);
    }

    /**
     * Ajoute un message d'erreur personnalisé pour un code donné.
     *
     * @param int    $errorCode Code d'erreur.
     * @param string $message   Message d'erreur associé.
     */
    public static function addCustomErrorMessage($errorCode, $message)
    {
        self::$errorMessages[$errorCode] = $message;
    }

    /**
     * Récupère le message d'erreur associé à un code.
     *
     * @param int $errorCode Code d'erreur.
     * @return string        Message d'erreur ou message par défaut.
     */
    public static function getErrorMessage($errorCode)
    {
        return self::$errorMessages[$errorCode] ?? 'Erreur inconnue.';
    }
}
?>