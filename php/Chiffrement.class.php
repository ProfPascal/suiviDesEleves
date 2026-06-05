<?php
/**
 * Classe Chiffrement pour gérer le chiffrement et le déchiffrement des données.
 * Utilise AES-256-GCM pour un chiffrement sécurisé conforme au RGPD.
 */
class Chiffrement
{
    /**
     * Récupère la clé de chiffrement depuis le fichier donnees.txt.
     *
     * @return string La clé de chiffrement (32 octets).
     * @throws Exception Si le fichier ou la clé n'existe pas ou est invalide.
     */
    public static function getEncryptionKey()
    {
        $filePath = '../fichiers/donnees.txt';

        // Vérifier si le fichier existe
        if (!file_exists($filePath)) {
            throw new Exception("Le fichier donnees.txt n'existe pas.");
        }

        // Lire le contenu du fichier
        $fileContent = file_get_contents($filePath);
        if ($fileContent === false) {
            throw new Exception("Impossible de lire le fichier donnees.txt.");
        }

        // Parser le fichier pour trouver la clé (format: cleChiff=valeur_de_la_clé)
        $lines = explode("\n", trim($fileContent));
        foreach ($lines as $line) {
            $line = trim($line);
            if (strpos($line, 'cleChiff=') === 0) {
                $key = substr($line, strlen('cleChiff='));
                if (!empty($key)) {
                    // Vérifier que la clé a la bonne longueur (32 octets pour AES-256)
                    if (strlen($key) === 32) {
                        return $key;
                    } else {
                        throw new Exception("La clé de chiffrement dans donnees.txt n'a pas la bonne longueur (32 octets attendus).");
                    }
                }
            }
        }

        throw new Exception("La clé 'cleChiff' n'a pas été trouvée dans le fichier donnees.txt.");
    }

    /**
     * Chiffre une donnée avec AES-256-GCM.
     *
     * @param string $data Donnée à chiffrer.
     * @param string $key  Clé de chiffrement (32 octets pour AES-256).
     * @return string      Donnée chiffrée (IV + ciphertext + tag) en base64.
     * @throws Exception   Si le chiffrement échoue.
     */
    public static function encryptData($data, $key)
    {
        if (empty($data)) {
            return '';
        }

        $iv = openssl_random_pseudo_bytes(12); // 12 octets pour GCM
        $ciphertext = openssl_encrypt(
            $data,
            'AES-256-GCM',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($ciphertext === false) {
            throw new Exception("Échec du chiffrement des données : " . openssl_error_string());
        }

        // Concatenation : IV + ciphertext + tag
        $encrypted = $iv . $ciphertext . $tag;
        return base64_encode($encrypted);
    }

    /**
     * Déchiffre une donnée chiffrée avec AES-256-GCM.
     *
     * @param string $encryptedData Donnée chiffrée (IV + ciphertext + tag) en base64.
     * @param string $key           Clé de chiffrement (32 octets pour AES-256).
     * @return string|false        Donnée déchiffrée ou false en cas d'erreur.
     */
    public static function decryptData($encryptedData, $key)
    {
        if (empty($encryptedData)) {
            return '';
        }

        $decoded = base64_decode($encryptedData);
        if ($decoded === false) {
            return false;
        }

        $ivLength = 12; // Longueur de l'IV pour GCM
        $tagLength = 16; // Longueur du tag pour GCM

        if (strlen($decoded) < $ivLength + $tagLength) {
            return false;
        }

        $iv = substr($decoded, 0, $ivLength);
        $ciphertext = substr($decoded, $ivLength, -$tagLength);
        $tag = substr($decoded, -$tagLength);

        $decrypted = openssl_decrypt(
            $ciphertext,
            'AES-256-GCM',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        return $decrypted !== false ? $decrypted : false;
    }
}
?>