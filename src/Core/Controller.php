<?php

namespace App\Core;

class Controller {
    /**
     * Render a view file
     *
     * @param string $view The view file to render
     * @param array $data Data to pass to the view
     */
    protected function render($view, $data = []) {
        extract($data);

        $file = "templates/{$view}.php";

        if (is_readable($file)) {
            require $file;
        } else {
            // Simple error for now
            echo "Error: View '{$view}' not found.";
        }
    }
}