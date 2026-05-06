<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function form()
    {
        return view('form');
    }

    public function hasil()
    {
        return view('hasil');
    }
}