<?php

namespace App\Controllers;

use App\Models\OeuvreModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Casino extends BaseController
{
    public function casino()
    {
        $model  = new OeuvreModel();

        return view('casino');
    }
} 