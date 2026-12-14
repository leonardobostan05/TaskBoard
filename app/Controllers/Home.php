<?php

namespace App\Controllers;

use App\Models\TasksModel;

class Home extends BaseController
{
    public function index()
    {
        $tasksModel = new TasksModel();
        $data['tasks'] = $tasksModel->getTasks();
        $data['aktiv'] = 'tasks';

        echo view('templates/header');
        echo view('templates/menu', $data);
        echo view('startseite', $data);
        echo view('templates/footer');
    }

    public function spalten()
    {
        echo view('templates/header');
        echo view('templates/menu', ['aktiv' => 'spalten']);
        echo view('spalten');
        echo view('templates/footer');
    }

    public function spaltenErstellen()
    {
        echo view('templates/header');
        echo view('templates/menu', ['aktiv' => 'spalten']);
        echo view('spalten_erstellen');
        echo view('templates/footer');
    }
}
