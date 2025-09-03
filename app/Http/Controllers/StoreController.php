<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::query() // Inicia la consulta
            ->get(); // Trae todos los registros

        return response()->json([
            'status' => 'ok',
            'message' => 'Listado de tiendas',
            'data' => $stores,
        ]);
    }


    
}

