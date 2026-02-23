<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LivroFulano;

class LivroFulanoController extends Controller
{
    public function index(){
        $livrofulanos = LivroFulano::all();
        return view('livro_fulanos.index', [
            'livrofulanos' => $livrofulanos
        ]);
    }

    public function show($isbn){

        $livrofulanos = LivroFulano::where('isbn', $isbn)->first();
        return view('livro_fulanos.show', [
            'livro' => $livrofulanos
        ]);

    }
}
