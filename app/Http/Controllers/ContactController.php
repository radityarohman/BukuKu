<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string|max:2000',
        ]);

        Mail::to(config('mail.from.address', 'noreply@example.com'))
            ->send((new ContactFormMail($data))->replyTo($data['email'], $data['nama']));

        return redirect()->route('contact.show')->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
