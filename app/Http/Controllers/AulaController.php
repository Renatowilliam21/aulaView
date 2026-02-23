<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AulaController extends Controller
{
    public function aula(){

    return view('welcome');
    }

    public function aula2() {

    return view('aula');

    }
}
