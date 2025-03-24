<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CalendarEmail;
use App\Mail\PaymentCalendarEmail;
use App\Mail\CommonMail;
use App\Models\Calendar;
use App\Models\State;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Config;
use App\Models\MailModel;
use App\Models\CompanyModel;



class MailController extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function index(Request $request)
{
    // Additional modal popup view files
    $data['modelPopFiles'] = [
        'Mail.mail_list_add_pop','Mail.mail_statewise_list_popup'
    ];

    // Fetch Active States
    $data['states'] = State::where('is_active', 1)->get();

    // Fetch active mail data
    $maildata = MailModel::where('is_active', 1)->get();

    // Fetch unique state IDs from mail data
    $stateIds = $maildata->pluck('state_id')->unique()->filter();
    $states = State::whereIn('id', $stateIds)->pluck('state_name', 'id')->toArray();

    // Ensure maildata is a collection before processing
    if ($maildata->isNotEmpty()) {
        $groupedData = $maildata->groupBy('state_id');

        $data['mailData'] = $groupedData->map(function ($stateItems, $stateId) use ($states) {
            return [
                'state_id' => $stateId,
                'state_name' => $stateId == 0 ? 'All' : ($states[$stateId] ?? 'Unknown'),
                'count' => $stateItems->count(), // Total mails for this state
                'mails' => $stateItems->map(function ($item) {
                    return [
                        'mail_id' => $item->mail_id,
                        'state_id' => $item->state_id,
                        'from_address' => $item->from_address,
                        'sending_mail' => $item->sending_mail,
                        'subject' => $item->subject,
                        'body' => $item->body,
                        
                    ];
                })->values(), // Convert associative array to indexed array
            ];
        })->values(); // Convert associative array to indexed array
    } else {
        $data['mailData'] = collect(); // Ensure it's always a collection
    }
    // Define page view
    $data['page'] = "Mail.mail_list";

    return view('admin-main-view', $data);
}


        


      

    public function sendCalendarEmail()
    {
        // Fetch active calendar entries
        $calendarData = Calendar::select('type_of_act', 'stateId', 'activity_type', 'period', 'due_date', 'type')
            ->where('status', 1)
            ->get();
    
        // Send email
        Mail::to(['n.raju@greentickhr.com', 'techsupport@greentickhr.com'])
        ->send(new CalendarEmail($calendarData));
        
        // Redirect properly
        return redirect()->route('calendar.list')->with('success', 'Calendar details  Mail sent successfully!');
    }
    
    public function sendCommonEmail()
    {
        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();
    
        // Fetch calendar data where due_date is today or tomorrow
        $calendarData = DB::table('calendar_data')
            ->whereBetween('due_date', [$today, $tomorrow])
            ->select('calendar_data.*')
            ->get()
            ->groupBy('stateId'); // Group by state ID
    
        // If no matching records, stop execution
        if ($calendarData->isEmpty()) {
            return redirect()->route('calendar.list')->with('info', 'No payments due today or tomorrow.');
        }
    
        // Extract unique state IDs from grouped data
        $stateIds = $calendarData->keys()->filter()->toArray();
    
        // Fetch state names and map them to their IDs
        $states = DB::table('states')->whereIn('id', $stateIds)->pluck('state_name', 'id');
    
        // Fetch mail details for states, including subject, from_address, and body
        $mailDetails = DB::table('mail_details')
            ->whereIn('state_id', $stateIds)
            ->orWhere('state_id', 0) // Fetch general emails also
            ->select('state_id', 'sending_mail', 'subject', 'from_address', 'body')
            ->get();
    
        // Group emails by state_id
        $groupedEmails = $mailDetails->groupBy('state_id')->map(function ($group) {
            return $group->pluck('sending_mail')->unique()->toArray();
        });
    
        // Map subjects, from addresses, and body content by state_id
        $stateMailConfig = $mailDetails->groupBy('state_id')->map(function ($group) {
            return [
                'subject' => $group->pluck('subject')->first() ?? 'Payment & Calendar Notification',
                'from_address' => $group->pluck('from_address')->first() ?? 'no-reply@greentickhr.com',
                'body' => $group->pluck('body')->first() ?? '',
            ];
        });
    
        // Prepare payment calendar data
        $paymentCalendarData = $calendarData->map(function ($items, $stateId) use ($states) {
            return [
                'state_name' => $states[$stateId] ?? 'All States',
                'events' => $items,
            ];
        });
    
        // Retrieve token from .env file
        $tokenKey = env('PAYMENT_REMINDER_TOKEN');
    
        // Send emails state-wise, but only if email recipients exist for that specific state
        foreach ($paymentCalendarData as $stateId => $data) {
            // Get email recipients for this state
            $emailRecipients = $groupedEmails[$stateId] ?? [];
    
            // If no emails exist for this state, skip sending
            if (empty($emailRecipients)) {
                continue;
            }
    
            // Ensure that emails are sent only with the data of their associated state(s)
            $filteredEvents = collect($data['events'])->filter(function ($event) use ($stateId, $emailRecipients, $groupedEmails) {
                return isset($groupedEmails[$stateId]) && !empty(array_intersect($groupedEmails[$stateId], $emailRecipients));
            })->values()->toArray();
    
            // Skip sending if there are no relevant events for this state
            if (empty($filteredEvents)) {
                continue;
            }
    
            // Get subject, from_address, and body for the current state
            $subject = $stateMailConfig[$stateId]['subject'] ?? 'Payment & Calendar Notification';
            $fromAddress = $stateMailConfig[$stateId]['from_address'] ?? 'no-reply@greentickhr.com';
            $body = $stateMailConfig[$stateId]['body'] ?? '';
    
            // Prepare the state-specific email data
            $filteredData = [
                'state_name' => $data['state_name'],
                'events' => $filteredEvents,
                'body' => $body
            ];
    
            // Send email with dynamic from address, subject, and body
            Mail::to($emailRecipients)->send(new CommonMail($filteredData, $tokenKey, $subject, $fromAddress));
        }
    
        return redirect()->route('calendar.list')->with('success', 'Payment reminder emails sent successfully for today and tomorrow!');
    }
    
    public function sendPaymentCalendarEmail()
    {
        // Get today's and tomorrow's dates
        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();
    
        // Fetch calendar data where due_date is today or tomorrow
        $calendarData = DB::table('calendar_data')
            ->whereBetween('due_date', [$today, $tomorrow])
            ->get()
            ->groupBy('stateId'); // Group by state ID
    
        // If no matching records, stop execution
        if ($calendarData->isEmpty()) {
            return redirect()->route('calendar.list')->with('info', 'No payments due today or tomorrow.');
        }
    
        // Extract unique state IDs from grouped data
        $stateIds = $calendarData->keys()->filter()->toArray();
    
        // Fetch state names and map them to their IDs
        $states = DB::table('states')->whereIn('id', $stateIds)->pluck('state_name', 'id');
    
        // Attach state names to calendar data
        $paymentCalendarData = $calendarData->map(function ($items, $stateId) use ($states) {
            return [
                'state_name' => $states[$stateId] ?? 'All States',
                'events' => $items,
            ];
        });
    
        // Retrieve token from .env file
        $tokenKey = env('PAYMENT_REMINDER_TOKEN');
    
        // Extract email addresses and filter out null values
        $emailRecipients = $paymentCalendarData->pluck('sending_mail')->filter()->unique()->toArray();
        // Send email only if there are recipients
        if (!empty($emailRecipients)) {
            Mail::to($emailRecipients)
                ->send(new PaymentCalendarEmail($paymentCalendarData, $tokenKey));
        }
    
        // Redirect with success message
        return redirect()->route('calendar.list')->with('success', 'Payment reminder email sent successfully for today and tomorrow!');
    }
    
    public function storeOrUpdate(Request $request, $mail_id = null)
    {
      
        $request->validate([
            'state_id' => 'required',
            'subject' => 'required|string|max:255', // Subject is required
            'sending_mail' => 'required|string', // Validate emails as JSON
            'from_address' => 'required|string',
            'body' => 'required'
        ]);
        try {
            // Convert JSON string to array
    
            // Store or update in the database
            $mail = MailModel::updateOrCreate(
                ['mail_id' => $mail_id],  // Find existing or create new
                [
                    'state_id' => $request->state_id,
                    'sending_mail' => $request->sending_mail, // Store as JSON
                    'subject' => $request->subject, // Store subject
                    'from_address' => $request->from_address, // Store subject
                    'body' => $request->body,
                ]
            );
    
            // If saving failed, throw an error
            if (!$mail) {
                return back()->with('error', 'Failed to save mail details. Please try again.');
            }
    
            return redirect('mail-list')->with('success', 'Mail details saved successfully!');
    
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function destroy($mailId)
{
    try {
        // Find the mail by ID
        $mail = MailModel::findOrFail($mailId);

        // Check if it's already inactive
        if ($mail->is_active == 0) {
            return redirect()->route('mail-list')->with('message', 'Mail is already inactive.');
        }

        // Mark mail as inactive
        $mail->is_active = 0;
        $mail->save();

        return redirect('mail-list')->with('success', 'Mail details deactivated successfully!');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['error' => 'Mail not found.'], 404);
    } catch (\Exception $e) {
        return response()->json(['error' => 'An unexpected error occurred.'], 500);
    }
}


    

}
