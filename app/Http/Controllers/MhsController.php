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
        return redirect()->route('mhs.data');
    }
    public function data()
    {
        // $data = Mhs::all();
        $dt = Mhs::all()->toArray();
        return view('data', compact('dt'));
    }

    public function edit($id)
    {
        $data = Mhs::find($id);
        return view('edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        Mhs::find($id)->update($request->all());
        return redirect()->route('mhs.data');
    }

    public function delete($id)
    {
        Mhs::find($id)->delete();
        return redirect()->route('mhs.data');
    }
}
