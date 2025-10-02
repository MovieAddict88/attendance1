<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Dashboard;

class DashboardController extends Controller {

    protected $dashboardModel;

    public function __construct() {
        $this->dashboardModel = new Dashboard();
    }

    public function index() {
        $stats = [
            'student_count' => $this->dashboardModel->getStudentCount(),
            'teacher_count' => $this->dashboardModel->getTeacherCount(),
            'attendance_percentage' => $this->dashboardModel->getTodayAttendancePercentage(),
            'absentee_count' => $this->dashboardModel->getTodayAbsenteeCount(),
        ];

        $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats
        ]);
    }
}