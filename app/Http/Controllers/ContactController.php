<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:50',
            'message' => 'required|string|max:3000',
        ]);

        Mail::to('ananta.dika.mahardika@gmail.com')
            ->send(new ContactMail(
                senderName:  $data['name'],
                senderEmail: $data['email'],
                topic:       $data['subject'],
                messageBody: $data['message'],
            ));

        return response()->json(['status' => 'ok']);
    }
}
