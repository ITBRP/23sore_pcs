<?php

namespace App\Http\Controllers;

use App\Models\Mhs;
use Illuminate\Http\Request;

class MhsController extends Controller
{
    public function form()
    {
        return view('form');
    }
    public function prosesForm(Request $request)
    {
        Mhs::create($request->all());
    }
    public function data()
    {
        // $data = Mhs::all();
        $dt = Mhs::all()->toArray();
        return view('data', compact('dt'));
        return view('data', compact('data'));
    }
}
