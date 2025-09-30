<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;


class AdminController extends Controller
{
    // Middleware para garantir que só admin entra
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }


    // Dashboard do admin
    public function index()
    {
        // Pega todos os usuários que são alunos
         $alunos = User::where('tipo', 'aluno')->get();


        // Aqui você pode futuramente pegar eventos da agenda
        $eventos = []; // Placeholder por enquanto


        // Passa os dados para a view
        return view('admin', compact('alunos', 'eventos'));
    }
}
