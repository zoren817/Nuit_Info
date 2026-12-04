<?php

namespace App\Controllers;

class Accueil extends BaseController
{
    public function index()
    {
        return view('accueil/affichage_accueil', ['title' => 'Accueil']);
    }
}