<?php
declare(strict_types=1);

namespace SpalatorieCovoare\Framework;

use Illuminate\Support\Facades\Route;
use SpalatorieCovoare\Framework\Http\Controllers\ComandaController;

Route::post('/comenzi-covoare', ComandaController::class);
