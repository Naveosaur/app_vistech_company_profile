<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:200',
            'phone'   => 'nullable|string|max:30',
            'service' => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        // Store or mail — for now, store in session as flash
        // Extend: create contact_inquiries table + Mail::send()

        return redirect()->back()
            ->with('success', 'Pesan Anda berhasil terkirim! Kami akan menghubungi Anda segera.')
            ->withInput([]);
    }
}
