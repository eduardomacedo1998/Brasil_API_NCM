<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearcheController;

Route::get('/', [SearcheController::class, 'index'])->name('ncm.search');
Route::post('/search', [SearcheController::class, 'search'])->name('ncm.performSearch');

// explicaçao do rota post
// A rota POST /search é definida para lidar com solicitações de pesquisa enviadas pelo formulário
// na página de busca NCM. Quando o formulário é submetido, ele envia os dados para essa rota,
// que é tratada pelo método search do SearcheController. Esse método processa a entrada do usuário,
// faz a chamada à API BrasilAPI para buscar informações sobre o NCM e retorna os resultados para a mesma
// página de busca, onde os resultados são exibidos ao usuário.