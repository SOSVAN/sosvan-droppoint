<?php

namespace App\Http\Controllers;

use App\Mail\BusinessContactForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class BusinessController extends Controller
{
    public function submitContactForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'phone' => 'required|string|max:20|regex:/^[\+]?[0-9\s\-\(\)]{7,20}$/',
        ], [
            'message.required' => 'Žinutė yra privaloma',
            'message.max' => 'Žinutė negali būti ilgesnė nei 1000 simbolių',
            'phone.required' => 'Telefono numeris yra privalomas',
            'phone.regex' => 'Neteisingas telefono numerio formatas',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validacijos klaidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            Mail::to('hello@sosvan.com')
                ->send(new BusinessContactForm(
                    $request->message,
                    $request->phone
                ));

            return response()->json([
                'success' => true,
                'message' => 'Žinutė sėkmingai išsiųsta! Susisieksime su jumis artimiausiu metu.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Business contact form error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Įvyko klaida siunčiant žinutę. Bandykite vėliau arba kreipkitės tiesiogiai: hello@sosvan.com'
            ], 500);
        }
    }
}
