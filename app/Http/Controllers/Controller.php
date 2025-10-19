<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function show_index_page(){
        return view('index');
    }
}
