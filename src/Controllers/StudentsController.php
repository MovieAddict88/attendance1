<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;
use App\Models\Classes;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class StudentsController extends Controller {

    protected $studentModel;
    protected $classModel;

    public function __construct() {
        $this->studentModel = new Student();
        $this->classModel = new Classes();
    }

    /**
     * Display a list of all students.
     */
    public function index() {
        $students = $this->studentModel->getAll();
        $this->render('admin/students/index', [
            'title' => 'Manage Students',
            'students' => $students
        ]);
    }

    /**
     * Show the form for creating a new student.
     */
    public function create() {
        $classes = $this->classModel->getAll();
        $this->render('admin/students/create', [
            'title' => 'Add New Student',
            'classes' => $classes
        ]);
    }

    /**
     * Store a newly created student in the database.
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'first_name' => filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING),
                'last_name' => filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING),
                'class_id' => filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT),
            ];

            if ($this->studentModel->create($data)) {
                // Redirect to the index page with a success message
                header('Location: /admin/students?success=created');
                exit;
            } else {
                // Handle error, maybe render the form again with an error message
                $this->render('admin/students/create', ['error' => 'Failed to create student.']);
            }
        }
    }

    /**
     * Show the form for editing an existing student.
     */
    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /admin/students');
            exit;
        }

        $student = $this->studentModel->find($id);
        $classes = $this->classModel->getAll();

        $this->render('admin/students/edit', [
            'title' => 'Edit Student',
            'student' => $student,
            'classes' => $classes
        ]);
    }

    /**
     * Update an existing student in the database.
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $data = [
                'first_name' => filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING),
                'last_name' => filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING),
                'class_id' => filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT),
            ];

            if ($id && $this->studentModel->update($id, $data)) {
                header('Location: /admin/students?success=updated');
                exit;
            } else {
                // Handle error
                header('Location: /admin/students/edit?id=' . $id . '&error=1');
                exit;
            }
        }
    }

    /**
     * Delete a student from the database.
     */
    public function delete() {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id && $this->studentModel->delete($id)) {
            header('Location: /admin/students?success=deleted');
            exit;
        } else {
            // Handle error
            header('Location: /admin/students?error=delete_failed');
            exit;
        }
    }

    /**
     * Generate and display a QR code for a student's ID.
     */
    public function qrcode() {
        $student_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_STRING);

        if (!$student_id) {
            http_response_code(400);
            echo "Error: Student ID is required.";
            return;
        }

        $qrCode = QrCode::create($student_id)
            ->setSize(300)
            ->setMargin(10);

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // Output the QR code image
        header('Content-Type: ' . $result->getMimeType());
        echo $result->getString();
    }
}