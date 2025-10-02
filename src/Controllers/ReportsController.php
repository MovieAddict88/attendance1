<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Attendance;
use App\Models\Classes;

class ReportsController extends Controller {

    protected $attendanceModel;
    protected $classModel;

    public function __construct() {
        $this->attendanceModel = new Attendance();
        $this->classModel = new Classes();
    }

    /**
     * Display the main reports page with filters and results.
     */
    public function index() {
        $filters = [
            'class_id' => filter_input(INPUT_GET, 'class_id', FILTER_VALIDATE_INT),
            'start_date' => filter_input(INPUT_GET, 'start_date', FILTER_SANITIZE_STRING),
            'end_date' => filter_input(INPUT_GET, 'end_date', FILTER_SANITIZE_STRING),
        ];

        // Set default date range to the current month if not provided
        if (empty($filters['start_date'])) {
            $filters['start_date'] = date('Y-m-01');
        }
        if (empty($filters['end_date'])) {
            $filters['end_date'] = date('Y-m-t');
        }

        $reportData = $this->attendanceModel->getReport($filters);
        $classes = $this->classModel->getAll();

        $this->render('admin/reports/index', [
            'title' => 'Attendance Reports',
            'reportData' => $reportData,
            'classes' => $classes,
            'filters' => $filters,
        ]);
    }
}