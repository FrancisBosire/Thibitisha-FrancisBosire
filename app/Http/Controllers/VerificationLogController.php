<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Practitioner;

class VerificationLogController extends Controller
{
    public function checkVerification(Request $request)
    {
        $request->validate([
            'registration_number' => 'required|exists:practitioners,registration_number',
        ]);

        $practitioner = Practitioner::where('registration_number', $request->registration_number)->first();

        // Example: Check latest verification log
       
        $isVerified = $practitioner->status && strtoupper($practitioner->status->name) === 'ACTIVE';

        $message = $isVerified ? "Practitioner {$practitioner->full_name} is VERIFIED." : "Practitioner {$practitioner->full_name} is NOT verified.";

        return back()->with('status', $message);
    }
}
