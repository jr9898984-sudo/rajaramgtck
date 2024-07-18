<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    //
    public function index(Request $request)
    {
        $curl=curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://send.api.mailtrap.io/api/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"from":{"email":"mailtrap@greentickhr.com","name":"New Post Your Requirement"},"to":[{"email":"'.env('email','techsupport@greentickhr.com').'"}],"subject":"New Lead ' . date('Y-m-d H:i:s') . '","text":"Name: ' . $request->input('name') . ' <br> Phone: ' . $request->input('phone') . ' <br> Company: ' . $request->input('company'). ' <br> Designation: ' . $request->input('designation'). ' <br> Requirement: ' . $request->input('floatingSelect') . '","category":"Email Send"}',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer 3363dfe1c35c6cc498837c8b653c910f',
                'Content-Type: application/json'
            ),
        )
        );

        $response = curl_exec($curl);

        curl_close($curl);
        return $request->input('name');
    }

}
