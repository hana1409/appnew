<?php

namespace App\Http\Controllers;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::all();
        return view('siswa.index', compact('data'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        Siswa::create($request->all());
        return redirect('/siswa');
    }

    public function edit($id)
    {
        $data = Siswa::find($id);
        return view('siswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Siswa::find($id);
        $data->update($request->all());
        return redirect('/siswa');
    }

    public function destroy($id)
    {
        Siswa:: destroy($id);
        return redirect('/siswa');
    }
    
}
