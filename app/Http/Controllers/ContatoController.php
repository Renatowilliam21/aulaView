<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContatoController extends Controller
{

    public function contato($nome=null, $profissao=null, $telefone=null, $email=null)
{
    //Array associativo
    return view('site.contato', [
        'nome' => $nome ?? 'Não Informado',
        'profissao' => $profissao  ?? 'Não Informado',
        'telefone' => $telefone  ?? 'Não Informado',
        'email' => $email  ?? 'Não Informado'
    ]);
}


}
