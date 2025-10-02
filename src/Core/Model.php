<?php

namespace App\Core;

use PDO;
use PDOException;

abstract class Model {
    protected static $pdo = null;

    public function __construct() {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // In a real app, log this error instead of echoing
                die('Database connection failed: ' . $e->getMessage());
            }
        }
    }
}