<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proizvod;



class ProizvodController extends Controller
{
    public function index()
    {
        $proizvodi = Proizvod::all();
        return view('admin.proizvodi.index', compact('proizvodi'));
    }

    public function create()
    {
        return view('admin.proizvodi.create');
    }

    public function store(Request $request)
    {
        Proizvod::create($request->all());
        return redirect()->route('proizvodi.index');
    }

    public function edit(Proizvod $proizvod)
    {
        return view('admin.proizvodi.edit', compact('proizvod'));
    }

    public function update(Request $request, Proizvod $proizvod)
    {
        $proizvod->update($request->all());
        return redirect()->route('proizvodi.index');
    }

    public function destroy($id)
    {
        $proizvod = Proizvod::findOrFail($id);
        $proizvod->delete();

        return redirect()->route('proizvodi.index')->with('success', 'Proizvod obrisan!');
    }




}
