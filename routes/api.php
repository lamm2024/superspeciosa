<?php

use App\Http\Controllers\Api\LeadNoteController;
use Illuminate\Support\Facades\Route;

Route::post('/leads/{lead}/notes', [LeadNoteController::class, 'store']);
