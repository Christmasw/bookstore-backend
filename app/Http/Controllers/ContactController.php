<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request) 
    {
        $request->validate([
            'message' => 'required',
        ]);

        $user = auth()->user();

        Contact::create([
            'user_id' => $user->id,

            'name' => $user->name,

            'email' => $user->email,

            'message' => $request->message,
        ]);

        return response()->json([
            'message' => 'Pesan berhasil dikirim'
        ]);
    }

    public function index()
    {
        return Contact::with(
            'user'
        )
        ->latest()
        ->get();
    }
}