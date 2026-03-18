<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LeadNoteController extends Controller
{
    public function store(Request $request, Lead $lead): JsonResponse
    {
        //dd('hola');
        // Validación simple inline
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:5000'],
        ]);

        $user = User::first();

        $note = $lead->notes()->create([
            'user_id' => $user->id,
            'note' => $validated['note'],
        ]);

        return response()->json($note, 201);
    }
}
