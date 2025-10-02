<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Classes extends Model {
    protected $table = 'classes';

    public function getAll() {
        // Fetch all classes along with the teacher's email
        $sql = "SELECT c.*, u.email as teacher_email
                FROM {$this->table} c
                LEFT JOIN users u ON c.teacher_id = u.id
                ORDER BY c.name";
        $stmt = self::$pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = self::$pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (name, teacher_id) VALUES (:name, :teacher_id)";
        $stmt = self::$pdo->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':teacher_id' => $data['teacher_id'] ?: null,
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET name = :name, teacher_id = :teacher_id WHERE id = :id";
        $stmt = self::$pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':teacher_id' => $data['teacher_id'] ?: null,
        ]);
    }

    public function delete($id) {
        $stmt = self::$pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Get all students assigned to a specific class.
     */
    public function getStudents($class_id) {
        $stmt = self::$pdo->prepare("SELECT id, student_id, first_name, last_name FROM students WHERE class_id = ? ORDER BY last_name, first_name");
        $stmt->execute([$class_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}