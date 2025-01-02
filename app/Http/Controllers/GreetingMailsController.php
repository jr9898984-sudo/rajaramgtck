<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GreetingMailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestEmail;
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
        // Validate the request input
        $validated = $request->validate([
            'selected_emails' => 'required|array',  // Ensure selected_emails is an array
            'selected_emails.*' => 'email',        // Ensure each entry is a valid email
        ]);
    
        // Loop through the array of emails to send individually
        foreach ($validated['selected_emails'] as $recipient) {
            // Create and send the mailable
            Mail::to($recipient)->send(new TestEmail());
        }
    
    
    

        // // Send emails logic here
        // // For example, loop through selected emails and send them a greeting

        // $emails = GreetingMailModel::whereIn('id', $validated['selected_emails'])->get();
        // foreach ($emails as $email) {
        //     // Send email logic
        //     Mail::to($email->mails)->send(new GreetingMail());
        // }

        return redirect()->route('emails.index')->with('success', 'Emails sent successfully!');
    }

}
