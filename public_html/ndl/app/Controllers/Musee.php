<?php

namespace App\Controllers;

use App\Models\OeuvreModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Musee extends BaseController
{
    public function index()
    {
        return view('musee/index', [
            'title'   => 'Le Musée',
            'oeuvres' => (new OeuvreModel())->orderBy('id')->findAll(),
        ]);
    }

    public function show(string $slug)
    {
        $model  = new OeuvreModel();
        $oeuvre = $model->findBySlug($slug)
            ?? throw PageNotFoundException::forPageNotFound("Œuvre introuvable : $slug");

        return view('musee/oeuvre', [
            'title'    => $oeuvre['titre'],
            'o'        => $oeuvre,
            'voisines' => $model->voisines((int) $oeuvre['id']),
        ]);
    }

    public function api()
    {
        return $this->response->setJSON((new OeuvreModel())->findAll());
    }

    public function village()
    {
        $model  = new OeuvreModel();

        return view('village');
    }
} 