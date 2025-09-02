<?php

use Illuminate\Support\Facades\Route;

// VERBO MATCH - ACEITA MAIS DE UM VERBO HTTP
// Aceita tanto GET quanto POST
// A função anônima retorna 'Hello Users' quando a rota é acessada por qualquer um dos dois verbos

Route::match(['get', 'post'], 'users', function () {
    return 'Hello Users';
})->name('users'); // Nomeando a rota como 'users'

//Route::permanentRedirect('route-a', 'route-b'); // Redireciona permanentemente de 'route-a' para 'route-b'

Route::get('rota-a', function () {
    // utilizar uma logica com if else para redirecionar
    return redirect()->route('rotab');
});

Route::get('rota-b', function () {
    return 'rota b';
})->name('rotab'); // Nomeando a rota como 'rotab'


Route::get('users', function () {
    return 'Hello Users';
})->name('users'); // Nomeando a rota como 'users'
