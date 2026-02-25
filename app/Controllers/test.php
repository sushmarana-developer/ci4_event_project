<?php

namespace App\Controllers;

class test extends BaseController
{
    public function index()
    {
		echo"user";die;
        return view('welcome_message');
    }
}
