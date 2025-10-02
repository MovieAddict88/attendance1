<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Attendance;
use App\Models\Classes;
use App\Models\Student;

class AttendanceController extends Controller {

    protected $classModel;
    protected $studentModel;
    protected $attendanceModel;

    public function __construct() {
        $this->classModel = new Classes();
        $this->studentModel = new Student();
        $this->attendanceModel = new Attendance();
    }

    /**
     * Show the main attendance page, usually a class selection list.
     */
    public function index() {
        $classes = $this->classModel->getAll();
        $this->render('admin/attendance/index', [
            'title' => 'Take Attendance',
            'classes' => $classes
        ]);
    }

    /**
     * Show the attendance sheet for a specific class, including the QR scanner.
     */
    public function take() {
        $class_id = filter_input(INPUT_GET, 'class_id', FILTER_VALIDATE_INT);
        if (!$class_id) {
            header('Location: /admin/attendance');
            exit;
        }

        $class = $this->classModel->find($class_id);
        $students = $this->classModel->getStudents($class_id);

        $this->render('admin/attendance/take', [
            'title' => 'Take Attendance for ' . htmlspecialchars($class['name']),
            'class' => $class,
            'students' => $students
        ]);
    }

    /**
     * API endpoint to save attendance data (both from manual and QR code scans).
     */
    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_id = filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);
            $date = filter_input(INPUT_POST, 'attendance_date', FILTER_SANITIZE_STRING);
            $statuses = $_POST['status'] ?? []; // Array of [student_id => status]

            // For now, assume the logged-in user is ID 1 (admin)
            // In a real app, this would come from the session.
            $recorded_by = 1;

            if ($this->attendanceModel->saveBatch($class_id, $date, $statuses, $recorded_by)) {
                header('Location: /admin/attendance?class_id=' . $class_id . '&success=1');
                exit;
            } else {
                // Handle error
                header('Location: /admin/attendance/take?class_id=' . $class_id . '&error=1');
                exit;
            }
        }
    }
}