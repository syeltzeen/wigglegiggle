<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: bots fill every field; people never see this one.
        if ($request->filled('website')) {
            return redirect()->route('thanks');
        }

        $data = $request->validate([
            'parent_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{9,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'child_name' => ['required', 'string', 'max:100'],
            'child_dob' => ['required', 'date', 'before:today', 'after:'.now()->subYears(8)->toDateString()],
            'programme' => ['required', Rule::in(array_keys(Enquiry::PROGRAMMES))],
            'start_term' => ['nullable', Rule::in(array_keys(Enquiry::START_TERMS))],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'required' => 'Please fill in :attribute.',
            'phone.regex' => 'Please enter a valid phone number, e.g. 012-345 6789.',
            'child_dob.after' => 'We look after children aged 2 to 6.',
        ], [
            'parent_name' => 'your name',
            'phone' => 'your phone number',
            'child_name' => "your child's name",
            'child_dob' => "your child's date of birth",
            'programme' => 'the care you need',
        ]);

        $enquiry = Enquiry::create($data);

        return redirect()->route('thanks')->with('enquiry_name', $enquiry->parent_name);
    }
}
