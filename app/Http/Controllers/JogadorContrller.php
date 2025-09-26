<?php

namespace App\Http\Controllers;

use App\Models\Jogador;
use Illuminate\Http\Request;

class JogadorContrller extends Controller
{
    public function index(){
        $jogadores = Jogador::all(); //select * from jogadors

        return response()->json($jogadores);
    }

    public function show($id){
        $jogador = Jogador::find($id); //select * from jogadors where id =

        if(!$jogador){
            return response()->json('jogador não encontrado');
        }else{
        return response()->json($jogador);
        }
    }

    public function store(Request $request){
        $jogador = Jogador::create([
        'nome' => $request->nome,
        'data_nascimento' => $request->data,
        'modalidade' => $request->modalidade,
        'nascionalidade' => $request->nascionalidade
        ]);

        return response()->json($jogador);
    }

    public function update(Request $request){
        $jogador = Jogador::find($request->id);

        if(!$jogador){
            return response()->json('jogador não encontrado');
        }
        
        if(isset($request->nome)){
            $jogador->nome = $request->nome;
        }

        if(isset($request->data)){
            $jogador->data_nascimento = $request->data;
        }

        if(isset($request->nascionalidade)){
            $jogador->nascionalidade = $request->nascionalidade;
        }

        if(isset($request->modalidade)){
            $jogador->modalidade = $request->modalidade;
        }

        $jogador->update();

        return response()->json($jogador);
    }

    public function delete($id){
        $jogador = Jogador::find($id);

        if(!$jogador){
            return response()->json('jogador não emcontrado');
        }

        $jogador->delete();

        return response()->json('Jogador deletado com sucesso');
    }
}