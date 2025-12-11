<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 

use Illuminate\Support\Facades\Http;


class SearcheController extends Controller
{
    // rota index para ncm/search.blade.php
    public function index()
    {
        return view('ncm.search');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        /*
        [
        {
        "codigo": "3305.10.00",
        "descricao": "- Xampus",
        "data_inicio": "2022-04-01",
        "data_fim": "9999-12-31",
        "tipo_ato": "Res Camex",
        "numero_ato": "000272",
        "ano_ato": "2021"
        }
        ]
        */

        // https://brasilapi.com.br/api/ncm/v1/{codigo}
        // Realiza a chamada à API BrasilAPI para buscar o NCM
        //https://brasilapi.com.br/api/ncm/v1?search={code}

        $response = Http::get("https://brasilapi.com.br/api/ncm/v1?search={$query}");

        if ($response->successful()) {
            $data = $response->json();

            return view('ncm.search', ['data' => $data, 'query' => $query]);
        } else {
            return view('ncm.search', ['error' => 'NCM não encontrado.', 'query' => $query]);
        }
    }
}


       

