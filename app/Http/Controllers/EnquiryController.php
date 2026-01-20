<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function create(Request $request)
    {
        $course = $request->query('course');
        
        return view('enquiry.create', [
            'prefilledCourse' => $course
        ]);
    }

    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'course' => 'required|string',
            'message' => 'required|string|min:10'
        ]);

        // For JSON requests
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $validated
            ], 201);
        }

        
        session([
            'enquiry_name' => $validated['name'],
            'enquiry_course' => $validated['course']
        ]);

        
        session()->flash('success', 'Your enquiry was submitted successfully!');

        return redirect()->route('enquiry.thankyou');
    }

    public function thankYou()
    {
        $name = session('enquiry_name');
        $course = session('enquiry_course');

        if (!$name || !$course) {
            $name = 'Guest';
            $course = 'a course';
        }

        return view('enquiry.thankyou', [
            'name' => $name,
            'course' => $course
        ]);
    }
}