<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use App\Enums\Plataforma;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();

        return view('productes.index', compact('productes'));
    }
}
