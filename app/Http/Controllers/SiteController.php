<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function show_index_page(){
        return view('index');
    }

     public function show_register_page(){
        return view('register');
    }

     public function show_login_page(){
        return view('login');
    }

   
}
