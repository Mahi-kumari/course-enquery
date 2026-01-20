@extends('layouts.app')

@section('content')
<div class="text-center py-5">
    <div class="mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="#28a745" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
        </svg>
    </div>
    
    <h1 class="display-4 mb-4">Thank You!</h1>
    <div class="alert alert-success col-md-6 mx-auto">
        <h4 class="alert-heading">Thank you, {{ $name }}, for your enquiry about {{ $course }}.</h4>
        
    </div>
    
    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-primary me-2">
            Go to Home
        </a>
        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">
            Browse More Courses
        </a>
    </div>
</div>
@endsection