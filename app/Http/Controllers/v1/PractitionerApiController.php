<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;

use App\Models\Practitioner;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class PractitionerApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : JsonResponse
    {
        $practitioners = Practitioner::limit(5)->get()->toArray();
    
        return response()->json([
            'status' => 'success',
            'data' => $practitioners
        ], 200);}


    public function verify(Request $request) : JsonResponse
    {
        $registration_number = $request->input('registration_number');
    
        if(!$registration_number || !ctype_digit($registration_number)){
            return response()->json([
                'status' => 'error',
                'message' => 'Registration number is required.'
            ], 400);
        }

        // Example: return success if registration number is valid
        return response()->json([
            'status' => 'success',
            'message' => 'Registration number is valid.'
        ], 200);
    }
/**
     * Store a newly created resource in storage.
     */
    public function store()

    {
        //
    }
    /**
     * Display the specified resource.
     */
    public function show (string $id) 
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
