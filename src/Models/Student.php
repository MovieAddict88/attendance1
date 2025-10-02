<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Student extends Model {
    protected $table = 'students';

    public function getAll() {
        $stmt = self::$pdo->query("SELECT s.*, c.name as class_name FROM {$this->table} s LEFT JOIN classes c ON s.class_id = c.id ORDER BY s.last_name, s.first_name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        // Generate a unique student ID
        $data['student_id'] = 'SID' . strtoupper(uniqid());

        $sql = "INSERT INTO {$this->table} (student_id, first_name, last_name, class_id) VALUES (:student_id, :first_name, :last_name, :class_id)";
        $stmt = self::$pdo->prepare($sql);

        return $stmt->execute([
            ':student_id' => $data['student_id'],
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':class_id' => $data['class_id'] ?: null,
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET first_name = :first_name, last_name = :last_name, class_id = :class_id WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':class_id' => $data['class_id'] ?: null,
        ]);
    }

    public function delete($id) {
        $stmt = self::$pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}