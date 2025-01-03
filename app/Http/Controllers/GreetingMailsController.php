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
        // Fetch all saved greeting mails from the database
        $data['page'] = "greetingMails.send_greeting_mails";
        $data['savedEmails'] = GreetingMailModel::all(); // Retrieve saved emails
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        $data['page'] = "greetingMails.send_greeting_mails";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $id = null)
    {
        // Validate email input
        $validated = $request->validate([
            'mails' => 'required|email',
        ]);

        if ($id) {
            // Update existing email record if ID is present
            $greetingmails = GreetingMailModel::findOrFail($id);
            $greetingmails->update($validated);
            $message = 'Mails updated successfully!';
        } else {
            // Create new email record
            GreetingMailModel::create($validated);
            $message = 'Mails created successfully!';
        }

        // Redirect with a success message
        return redirect()->route('emails.index')->with('success', $message);
    }

    public function sendMails(Request $request)
    {
        $selected_emails = $request->selected_emails;
    
        // Validate the selected emails
        if (empty($selected_emails) || !is_array($selected_emails)) {
            return response()->json(['error' => 'No emails selected'], 400);
        }
    
        // Subject and message for the email
        $subject = "Happy New Year from GreenTick HR Solutions!";
        $message = "Wishing you a very Happy New Year! 🎉\n\n
        As we begin this new year, we want to take a moment to thank you for your continued trust and collaboration. It has been a pleasure working with you, and we look forward to strengthening our partnership in the year ahead.\n\n
        We are committed to providing you with the best business support services, ensuring labor law compliance, and offering a wide range of allied activities to help your business thrive.\n\n
        May this year bring you success, prosperity, and new opportunities. Should you need any assistance, we're here to support you every step of the way.\n\n
        Cheers to a fantastic year ahead!\nBest wishes,\nGreenTick HR Solutions";
    
        // Fetch emails from the GreetingMailModel
        $emails = GreetingMailModel::whereIn('mails', $selected_emails)->get();
    
        if ($emails->isEmpty()) {
            return response()->json(['error' => 'No valid emails found'], 404);
        }
    
        // Loop through each email and send the message
        foreach ($emails as $email) {
            Mail::to($email->mails)->send(new WelcomeEmail($message, $subject));
        }

        return redirect()->route('emails.index')
        ->with('success', 'Emails sent successfully!');
    
    }
    
}
