<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model {
    protected $table = 'users';

    /**
     * Find a user by their email address.
     *
     * @param string $email The user's email.
     * @return mixed The user data if found, otherwise false.
     */
    public function findByEmail($email) {
        $stmt = self::$pdo->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all users with a specific role (e.g., 'teacher').
     *
     * @param string $role The role to filter by.
     * @return array A list of users.
     */
    public function findByRole($role) {
        $stmt = self::$pdo->prepare("SELECT id, email FROM {$this->table} WHERE role = ? ORDER BY email");
        $stmt->execute([$role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}