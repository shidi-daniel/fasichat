<?php
/**
 * Singleton PDO — connexion unique à la base de données.
 */
class Database
{
    private static ?PDO $instance = null;

    private const HOST = '127.0.0.1';
    private const PORT = 3306;
    private const DBNAME = 'fasichat';
    private const USER = 'root';
    private const PASS = '';

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            if (!extension_loaded('pdo')) {
                throw new RuntimeException('Extension PDO non chargée. Activez le module PDO dans php.ini.');
            }

            $availableDrivers = PDO::getAvailableDrivers();
            if (!in_array('mysql', $availableDrivers, true)) {
                throw new RuntimeException('Pilote PDO MySQL introuvable. Activez extension=pdo_mysql dans php.ini. Pilotes disponibles : ' . implode(', ', $availableDrivers));
            }

            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', self::HOST, self::PORT, self::DBNAME);
            try {
                self::$instance = new PDO($dsn, self::USER, self::PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $exception) {
                throw new RuntimeException('Impossible de se connecter à la base de données : ' . $exception->getMessage(), 0, $exception);
            }
        }
        return self::$instance;
    }
}
