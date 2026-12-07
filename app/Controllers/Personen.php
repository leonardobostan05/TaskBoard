<?php

namespace App\Controllers;

use App\Models\PersonenModel;

class Personen extends BaseController
{
    public function getindex()
    {
        $personenModel = new PersonenModel();
        $data['personen'] = $personenModel->getData();
        $data['aktiv'] = 'personen';

        echo view('templates/header');
        echo view('templates/menu', $data);
        echo view('pages/personen', $data);
        echo view('templates/footer');
    }
}
