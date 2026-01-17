<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'Mail Verify API',
        'status' => 'running',
        'version' => 'v1'
    ]);
});
