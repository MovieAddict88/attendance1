<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Dashboard extends Model {

    public function getStudentCount() {
        $stmt = self::$pdo->query("SELECT COUNT(*) FROM students");
        return $stmt->fetchColumn();
    }

    public function getTeacherCount() {
        $stmt = self::$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'");
        return $stmt->fetchColumn();
    }

    public function getTodayAttendancePercentage() {
        $today = date('Y-m-d');
        // This is a simplified calculation. It calculates the percentage of 'present' or 'late' students
        // out of all attendance records for today.
        $stmt = self::$pdo->prepare("SELECT
            (SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) * 100.0) / COUNT(*)
            FROM attendance WHERE attendance_date = ?");
        $stmt->execute([$today]);
        $result = $stmt->fetchColumn();
        return $result !== false ? round($result, 2) : 0;
    }

    public function getTodayAbsenteeCount() {
        $today = date('Y-m-d');
        $stmt = self::$pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = ? AND status = 'absent'");
        $stmt->execute([$today]);
        return $stmt->fetchColumn();
    }
}