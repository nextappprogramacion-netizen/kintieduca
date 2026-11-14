<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Rutas de los colegios - KINTIEDUCA
|--------------------------------------------------------------------------
|
| Estas rutas pertenecen a las instituciones educativas.
| Se mantiene el aislamiento mediante Stancl Tenancy.
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    Route::get('/tenant-demo', function () {
        return 'KINTIEDUCA - Colegio: '.tenant('id');
    })->name('tenant.demo');

});
