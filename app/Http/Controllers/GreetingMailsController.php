<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GreetingMailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
class GreetingMailsController extends Controller
{
    public function index()
    {
        $data['page'] = "greetingMails.send_greeting_mails";
        $data['savedEmails'] = GreetingMailModel::all(); // Fetch all emails
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        $data['page'] = "greetingMails.send_greeting_mails";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $id = null)
    {
        $validated = $request->validate([
            'mails' => 'required|email',
        ]);

        if ($id) {

            $greetingmails = GreetingMailModel::findOrFail($id);
            $greetingmails->update($validated);
            $message = 'Mails updated successfully!';
        } else {
            GreetingMailModel::create($validated);
            $message = 'Mails created successfully!';
        }

        return redirect()->route('emails.index')->with('success', $message);
    }

   

    public function sendMails(Request $request)
    {
        // Validate the request input (you can add validation if needed)
        $to = "anusha.b@greentickhr.com";
        $msg = "Dummy Mail";
        $subject = "Greentickhr Happy New Year"; // Subject
    
        // Send email using the correct variable
        Mail::to($to)->send(new WelcomeEmail($msg, $subject)); // Correct usage
    }
    
    
    
    

    }


