<?php

use Illuminate\Support\Facades\Route;

// Send every page except /api, /sanctum and /up to the Vue app
Route::view('/{any?}', 'app')->where('any', '^(?!(api|sanctum|up)(/|$)).*$');
