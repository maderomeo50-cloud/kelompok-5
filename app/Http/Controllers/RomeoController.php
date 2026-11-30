<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RomeoController extends Controller
{
    public function index()
    {
        return view('romeo');
    }
}
