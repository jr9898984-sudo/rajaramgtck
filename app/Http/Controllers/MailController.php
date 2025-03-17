<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CalendarEmail;
use App\Mail\PaymentCalendarEmail;
use App\Models\Calendar;
use App\Models\State;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Config;

class MailController extends Controller
{
    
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
                'events' => $items
            ];
        });
    
        // Retrieve token from .env file
        $tokenKey = env('PAYMENT_REMINDER_TOKEN');
    
        // Send email only if there are due payments
        Mail::to(['n.raju@greentickhr.com', 'techsupport@greentickhr.com'])
        ->send(new PaymentCalendarEmail($paymentCalendarData, $tokenKey));
    
        // Redirect with success message
        return redirect()->route('calendar.list')->with('success', 'Payment reminder email sent successfully for today and tomorrow!');
    }
    
}
