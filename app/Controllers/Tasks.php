<?php

namespace App\Controllers;

use App\Models\TasksModel;

class Tasks extends BaseController
{
    public function getNeu()
    {
        $task = [
            'tasks' => '',
            'taskartenid' => '',
            'personenid' => '',
            'spaltenid' => '',
            'erinnerungsdatum' => '',
            'erinnerung' => 0,
            'notizen' => ''
        ];

        $this->zeigeFormular('neu', $task);
    }

    public function postNeu()
    {
        $task = $this->formularDaten();
        $task['erstelldatum'] = date('Y-m-d');
        $task['sortid'] = 0;
        $task['erledigt'] = 0;
        $task['geloescht'] = 0;

        $tasksModel = new TasksModel();
        $tasksModel->insertTask($task);

        return redirect()->to(site_url('/'));
    }

    public function getBearbeiten($id)
    {
        $tasksModel = new TasksModel();
        $this->zeigeFormular('bearbeiten', $tasksModel->getTask($id));
    }

    public function postBearbeiten($id)
    {
        $tasksModel = new TasksModel();
        $tasksModel->updateTask($id, $this->formularDaten());

        return redirect()->to(site_url('/'));
    }

    public function getLoeschen($id)
    {
        $tasksModel = new TasksModel();
        $this->zeigeFormular('loeschen', $tasksModel->getTask($id));
    }

    public function postLoeschen($id)
    {
        $tasksModel = new TasksModel();
        $tasksModel->deleteTask($id);

        return redirect()->to(site_url('/'));
    }

    public function getKopieren($id)
    {
        $tasksModel = new TasksModel();
        $this->zeigeFormular('kopieren', $tasksModel->getTask($id));
    }

    private function zeigeFormular($modus, $task)
    {
        $data['modus'] = $modus;
        $data['task'] = $task;
        $data['aktiv'] = 'tasks';

        echo view('templates/header');
        echo view('templates/menu', $data);
        echo view('pages/task_formular', $data);
        echo view('templates/footer');
    }

    private function formularDaten()
    {
        $task['tasks'] = $_POST['tasks'];
        $task['taskartenid'] = $_POST['taskartenid'];
        $task['personenid'] = $_POST['personenid'];
        $task['spaltenid'] = $_POST['spaltenid'];
        $task['erinnerungsdatum'] = $_POST['erinnerungsdatum'];
        $task['notizen'] = $_POST['notizen'];

        if (isset($_POST['erinnerung'])) {
            $task['erinnerung'] = 1;
        } else {
            $task['erinnerung'] = 0;
        }

        return $task;
    }
}
