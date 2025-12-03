<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function check(Request $request)
    {
        $rules = [
            'name'=> ['required', 'string', 'max:255'],
            'contact'=> ['required', 'array:email,phone'],
            'contact.email'=> [
                'required_without:contact.phone',
                'nullable',
                'email',
            ],
            'contact.phone'=> [
                'required_without:contact.email',
                'nullable',
                'regex:/^\+(\d{1,3})\s?\d{10}$/',
            ],
            'mac_address'=> ['required', 'mac_address'],
            'version'=> ['required', 'regex:/^v?\d+(\.\d+){0,2}$/'],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'All data is valid.',
            'data'    => $validator->validated(),
        ], 200);
    }
}
