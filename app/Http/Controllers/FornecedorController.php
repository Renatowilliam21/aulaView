<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function index()
{
    // 4 fornecedores de exemplo
    $fornecedores = [
        'Fornecedor A',
        'Fornecedor B',
        'Fornecedor C',
        'Fornecedor D'
    ];

    // passa o array para a view
    return view('app.fornecedor.index', compact('fornecedores'));
}
}
