<?php

use Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('evolution/webhook/{secret}', [EvolutionSettingsController::class, 'receiveWebhook']);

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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
