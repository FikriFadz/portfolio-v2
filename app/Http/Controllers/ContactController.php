<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:6', 'max:3000'],
        ]);

        Mail::to(config('portfolio.email'))->send(new ContactMessage($data));

        return response()->json(['message' => 'Message sent. I will reply within 24 hours.']);
    }
}
