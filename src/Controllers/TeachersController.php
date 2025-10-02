<?php

namespace App\Controllers;

use App\Core\Controller;

class TeachersController extends Controller {
    /**
     * Display a placeholder page for teacher management.
     */
    public function index() {
        $this->render('admin/teachers/index', [
            'title' => 'Manage Teachers'
        ]);
    }
}