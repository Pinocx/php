<?php

/**
 * Database
 *
 * It is a generic database connection and handler using PDO.
 * The configuration is loaded from te config file,
 *
 */
class Database
{
    /**
     * Holds the single PDO instance
     *
     * @var PDO|null
     */
    private static ?PDO $instance = null;

    /**
     * Prevent direct instantiation of the class
     */
    private function __construct() {}

    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}

    /**
     * Returns the PDO instance.
     * If it does not exist yet, it will be created using
     * the configuration defined in config/database.php.
     *
     * @return PDO
     * @throws PDOException
     */
    public static function getInstance(): PDO
    {
        // Create the connection only once (Singleton)
        if (self::$instance === null) {

            // Load database configuration
            $config = require __DIR__ . '/../config/database.php';

            // Build the DSN string based on MariaDB/MySQL
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $config['driver'],
                $config['host'],
                $config['database'],
                $config['charset']
            );

            // Create the PDO instance
            self::$instance = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    // Enable exceptions for error handling
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    // Fetch results as associative arrays by default
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }

        return self::$instance;
    }
}
