<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Portofolio extends BaseController
{
/*************  ✨ Windsurf Command ⭐  *************/
/**
 * Displays the index page.
 *
 * @return ResponseInterface
 */
/*******  c3ec2db5-9efc-4702-a70f-d2557d604a14  *******/
    public function index()
    {
        return view('V_portofolio');
    }
}
