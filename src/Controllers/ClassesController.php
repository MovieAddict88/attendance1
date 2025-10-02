<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Classes;
use App\Models\User;

class ClassesController extends Controller {

    protected $classModel;
    protected $userModel;

    public function __construct() {
        $this->classModel = new Classes();
        $this->userModel = new User();
    }

    /**
     * Display a list of all classes.
     */
    public function index() {
        $classes = $this->classModel->getAll();
        $this->render('admin/classes/index', [
            'title' => 'Manage Classes',
            'classes' => $classes
        ]);
    }

    /**
     * Show the form for creating a new class.
     */
    public function create() {
        $teachers = $this->userModel->findByRole('teacher');
        $this->render('admin/classes/create', [
            'title' => 'Add New Class',
            'teachers' => $teachers
        ]);
    }

    /**
     * Store a newly created class in the database.
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING),
                'teacher_id' => filter_input(INPUT_POST, 'teacher_id', FILTER_VALIDATE_INT),
            ];

            if ($this->classModel->create($data)) {
                header('Location: /admin/classes?success=created');
                exit;
            } else {
                $this->render('admin/classes/create', ['error' => 'Failed to create class.']);
            }
        }
    }

    /**
     * Show the form for editing an existing class.
     */
    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: /admin/classes');
            exit;
        }

        $class = $this->classModel->find($id);
        $teachers = $this->userModel->findByRole('teacher');

        $this->render('admin/classes/edit', [
            'title' => 'Edit Class',
            'class' => $class,
            'teachers' => $teachers
        ]);
    }

    /**
     * Update an existing class in the database.
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $data = [
                'name' => filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING),
                'teacher_id' => filter_input(INPUT_POST, 'teacher_id', FILTER_VALIDATE_INT),
            ];

            if ($id && $this->classModel->update($id, $data)) {
                header('Location: /admin/classes?success=updated');
                exit;
            } else {
                // Handle error
                header('Location: /admin/classes/edit?id=' . $id . '&error=1');
                exit;
            }
        }
    }

    /**
     * Delete a class from the database.
     */
    public function delete() {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id && $this->classModel->delete($id)) {
            header('Location: /admin/classes?success=deleted');
            exit;
        } else {
            // Handle error
            header('Location: /admin/classes?error=delete_failed');
            exit;
        }
    }
}