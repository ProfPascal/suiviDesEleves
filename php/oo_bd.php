<?php
/**
 * Classe Donnees pour gérer la connexion à la base de données.
 * Utilise PDO pour une connexion sécurisée et des requêtes préparées.
 */
class Donnees
{
    // Attributs pour la connexion
    private $host;
    private $dbname;
    private $username;
    private $password;
    private $pdo;
    private $error;

    /**
     * Constructeur de la classe Donnees.
     *
     * @param string $host     Adresse du serveur de base de données.
     * @param string $dbname   Nom de la base de données.
     * @param string $username Nom d'utilisateur pour la base de données.
     * @param string $password Mot de passe pour la base de données.
     */
    public function __construct($host = 'localhost', $dbname = 'fonciere', $username = 'root', $password = '')
    {
        $this->host = $host;
        $this->dbname = $dbname;
        $this->username = $username;
        $this->password = $password;
        $this->error = null;

        // Connexion à la base de données
        $this->connect();
    }

    /**
     * Établit la connexion à la base de données.
     */
    private function connect()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            throw new PDOException("Erreur de connexion à la base de données : " . $this->error);
        }
    }

    /**
     * Vérifie si la connexion à la base de données est active.
     *
     * @return bool True si la connexion est active, false sinon.
     */
    public function isConnected()
    {
        return $this->pdo !== null;
    }

    /**
     * Exécute une requête SQL avec des paramètres (requête préparée).
     *
     * @param string $sql    Requête SQL à exécuter.
     * @param array  $params Paramètres pour la requête préparée.
     * @return PDOStatement|false Retourne le statement PDO ou false en cas d'erreur.
     */
    public function executeQuery($sql, $params = [])
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            error_log("Erreur d'exécution de la requête : " . $this->error);
            return false;
        }
    }

    /**
     * Récupère une seule ligne de résultat.
     *
     * @param string $sql    Requête SQL à exécuter.
     * @param array  $params Paramètres pour la requête préparée.
     * @return array|false Retourne un tableau associatif ou false en cas d'erreur.
     */
    public function fetchOne($sql, $params = [])
    {
        $stmt = $this->executeQuery($sql, $params);
        if ($stmt) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Récupère toutes les lignes de résultat.
     *
     * @param string $sql    Requête SQL à exécuter.
     * @param array  $params Paramètres pour la requête préparée.
     * @return array|false Retourne un tableau de résultats ou false en cas d'erreur.
     */
    public function fetchAll($sql, $params = [])
    {
        $stmt = $this->executeQuery($sql, $params);
        if ($stmt) {
            return $stmt->fetchAll();
        }
        return false;
    }

    /**
     * Insère une nouvelle entrée dans la base de données.
     *
     * @param string $table  Nom de la table.
     * @param array  $data   Données à insérer (clé => valeur).
     * @return int|false Retourne l'ID de l'entrée insérée ou false en cas d'erreur.
     */
    public function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $stmt = $this->executeQuery($sql, $data);

        if ($stmt) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    /**
     * Met à jour une entrée dans la base de données.
     *
     * @param string $table      Nom de la table.
     * @param array  $data      Données à mettre à jour (clé => valeur).
     * @param string $condition Condition pour la clause WHERE (ex: "id = :id").
     * @param array  $params    Paramètres pour la condition WHERE.
     * @return bool True si la mise à jour a réussi, false sinon.
     */
    public function update($table, $data, $condition, $params = [])
    {
        $setParts = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = :$key";
        }
        $setClause = implode(', ', $setParts);

        $sql = "UPDATE $table SET $setClause WHERE $condition";

        // Fusionner les paramètres de données et de condition
        $allParams = array_merge($data, $params);

        $stmt = $this->executeQuery($sql, $allParams);
        return $stmt !== false;
    }

    /**
     * Supprime une entrée de la base de données.
     *
     * @param string $table      Nom de la table.
     * @param string $condition Condition pour la clause WHERE (ex: "id = :id").
     * @param array  $params    Paramètres pour la condition WHERE.
     * @return bool True si la suppression a réussi, false sinon.
     */
    public function delete($table, $condition, $params = [])
    {
        $sql = "DELETE FROM $table WHERE $condition";
        $stmt = $this->executeQuery($sql, $params);
        return $stmt !== false;
    }

    /**
     * Débute une transaction.
     */
    public function beginTransaction()
    {
        $this->pdo->beginTransaction();
    }

    /**
     * Valide une transaction.
     */
    public function commit()
    {
        $this->pdo->commit();
    }

    /**
     * Annule une transaction.
     */
    public function rollback()
    {
        $this->pdo->rollBack();
    }

    /**
     * Récupère la dernière erreur.
     *
     * @return string|null Retourne le message d'erreur ou null s'il n'y a pas d'erreur.
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Récupère l'objet PDO.
     *
     * @return PDO Retourne l'objet PDO.
     */
    public function getPdo()
    {
        return $this->pdo;
    }
}
?>