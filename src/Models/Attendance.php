<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Attendance extends Model {
    protected $table = 'attendance';

    /**
     * Save a batch of attendance records for a specific class and date.
     * This method uses an INSERT ... ON DUPLICATE KEY UPDATE query
     * to either insert a new record or update an existing one for a given student, class, and date.
     */
    public function saveBatch($class_id, $date, $statuses, $recorded_by) {
        $sql = "INSERT INTO {$this->table} (student_id, class_id, attendance_date, status, recorded_by) VALUES (:student_id, :class_id, :attendance_date, :status, :recorded_by)
                ON DUPLICATE KEY UPDATE status = VALUES(status), recorded_by = VALUES(recorded_by)";

        $stmt = self::$pdo->prepare($sql);

        self::$pdo->beginTransaction();
        try {
            foreach ($statuses as $student_id => $status) {
                $stmt->execute([
                    ':student_id' => $student_id,
                    ':class_id' => $class_id,
                    ':attendance_date' => $date,
                    ':status' => $status,
                    ':recorded_by' => $recorded_by, // Assuming the admin/teacher user ID is 1 for now
                ]);
            }
            self::$pdo->commit();
            return true;
        } catch (\Exception $e) {
            self::$pdo->rollBack();
            // In a real app, log the error
            return false;
        }
    }

    /**
     * Fetch filtered attendance reports.
     */
    public function getReport($filters) {
        $sql = "SELECT
                    a.attendance_date,
                    a.status,
                    s.first_name,
                    s.last_name,
                    s.student_id,
                    c.name as class_name
                FROM {$this->table} a
                JOIN students s ON a.student_id = s.id
                JOIN classes c ON a.class_id = c.id
                WHERE 1";

        $params = [];

        if (!empty($filters['class_id'])) {
            $sql .= " AND a.class_id = :class_id";
            $params[':class_id'] = $filters['class_id'];
        }

        if (!empty($filters['start_date'])) {
            $sql .= " AND a.attendance_date >= :start_date";
            $params[':start_date'] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $sql .= " AND a.attendance_date <= :end_date";
            $params[':end_date'] = $filters['end_date'];
        }

        $sql .= " ORDER BY a.attendance_date DESC, s.last_name ASC";

        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}