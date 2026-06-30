<?php

namespace App\Controllers;

use App\Models\Project;

class ProjectController {
    private $projectModel;

    public function __construct() {
        $this->projectModel = new Project();
    }

    public function index() {
        $projects = $this->projectModel->getAll();
        include 'index.php';
    }

    public function show($id) {
        $project = $this->projectModel->find($id);
        if (!$project) {
            header('Location: /projects');
            exit;
        }
        include 'show.php';
    }
}
