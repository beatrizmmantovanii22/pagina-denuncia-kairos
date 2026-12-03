<?php

namespace App\Http\Controllers;

use App\Models\Denuncia;
use Illuminate\Http\Request;
use App\Mail\DenunciaMail;
use Illuminate\Support\Facades\Mail;

class DenunciaController extends Controller
{

    public function denuncia()
    {
        return view('denuncia');
    }
    
    public function enviar(Request $request)
    {
        $dados = $request->validate([
            'identity' => 'required|in:anonimo,identificado',

            'nome' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:30',

            'unidade' => 'nullable|string|max:255',
            'perfil' => 'nullable|string|max:255',

            'categoria' => 'required|array|min:1',
            'categoria.*' => 'string',

            'outra_categoria' => 'nullable|string|max:255',

            'descricao' => 'required|string|max:2000',
        ]);


        $denuncia = Denuncia::create([
            'identidade' => $dados['identity'],

            'nome' => $dados['nome'] ?? null,
            'email' => $dados['email'] ?? null,
            'telefone' => $dados['telefone'] ?? null,

            'unidade' => $dados['unidade'] ?? null,
            'perfil' => $dados['perfil'] ?? null,

            'categorias' => json_encode($dados['categoria']),

            'outra_categoria' => $dados['outra_categoria'] ?? null,

            'descricao' => $dados['descricao'],
        ]);

        // envia o email
        Mail::to('tricxx2206@gmail.com')->send(
            new DenunciaMail($denuncia)
        );

        return back()->with('success', 'Denúncia enviada com sucesso.');
    }
}