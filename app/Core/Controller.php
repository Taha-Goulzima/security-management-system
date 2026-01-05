<?php

namespace App\Core;

class Controller {
    public function view($view, $data = []) {
        extract($data);
        $viewFile = "../app/Views/" . $view . ".php";
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View does not exist: " . $viewFile);
        }
    }

    public function redirect($url) {
        header("Location: /emsi-proj/public" . $url);
        exit();
    }
}
