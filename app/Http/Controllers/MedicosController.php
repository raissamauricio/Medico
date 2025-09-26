<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicosController extends Controller
{
     public function index(){
        $medicos = Medico::all();
        return response()->json($medicos);
     }

     public function show($id){
         $medicos = Medico::all($id);

         if(!$medicos) {
            return response()->json(['medico não encontrado']);
         }
         return response()->json($medicos);
     }

     public function update(Request $request, $id){
        $medicos = Medico::all($id);
        if(!$medicos){
            return response()->json('medico não encontrado');
        }
        

        $medicos->update();
        return response()->json($medicos);

     }

     public function store(Request $request){
        $medicos = Medico::all();
     }
}