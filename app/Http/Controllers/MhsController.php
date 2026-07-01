<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MhsController extends Controller
{
    public function form()
    {
        return view('form');
    }
    public function data()
    {
        return view('data');
    }
}
