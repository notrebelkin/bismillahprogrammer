<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/fakultas', function() {
    return response()->json( [
        ['kode' => 'FRI', 'nama_fakultas' => 'Fakultas Rekayasa Industri'],
        ['kode' => 'FTE', 'nama_fakultas' => 'Fakultaas Teknik Elektro'],
        ['kode' => 'FIF', 'nama_fakultas' => 'Fakultas Informatika'],
        ['kode' => 'FEB', 'nama_fakultas' => 'Fakultas Ekonomo dan Bisnis'],
        ['kode' => 'FIK', 'nama_fakultas' => 'Fakultaas Industri Kreatif'],
        ['kode' => 'FIT', 'nama_fakultas' => 'Fakultaas Ilmu Terapan'],
    ]);
});
