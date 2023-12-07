<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailModel;

class MailController extends Controller
{
    public function send(Request $request)
    {
        try {
            $mailData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            Mail::to($request->email)->send(new MailModel($mailData));

            return redirect()->route('login')->with('success', 'Email sent successfully');
        } catch (\Exception $e) {
            logger($e->getMessage());
            return redirect()->route('login')->with('error', 'Failed to send email. Please try again.');
        }
    }
}

