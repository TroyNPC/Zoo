<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animals;
class AnimalsController extends Controller
{
    public function index(){
    $animals = Animals::all();
    return view("animals.index", compact('animals'));
}
    public function store(Request $request){
        Animals::create([
            "name" => $request->name,
            "species" => $request->species,
            "age" => $request->age,
            "habitat" => $request->habitat,
        ]);

        return redirect('/animals');
    }
    public function show($id){
        $animal = Animals::findOrFail($id);
        return view('animals.show', compact('animal'));
    }
    public function edit($id){
        $animal = Animals::findOrFail($id);
        return view('animals.edit', compact('animal'));
    }
    public function update(Request $request, $id){
        $animal = Animals::findOrFail($id);

        $animal->update([
            "name" => $request->name    ,
            "species"     => $request->species,
            "age" => $request->age,
            "habitat" => $request->habitat,
        ]);

        return redirect('/animals');
    }

    public function destroy($id){
        $animal = Animals::findOrFail($id);
        $animal->delete();

        return redirect('/animals');
    }
}
