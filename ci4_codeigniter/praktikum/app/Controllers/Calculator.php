<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Calculator extends BaseController
{
    public function index()
    {
        return view('calculator');
    }
}
