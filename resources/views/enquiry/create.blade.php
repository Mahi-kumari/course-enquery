@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Course Enquiry Form</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('enquiry.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="{{ old('name') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ old('email') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="course" class="form-label">Course Interested In *</label>
                        <input type="text" class="form-control" id="course" name="course" 
                               value="{{ old('course', $prefilledCourse) }}" required>
                        <div class="form-text">Enter the course name you're interested in</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message *</label>
                        <textarea class="form-control" id="message" name="message" 
                                  rows="4" required>{{ old('message') }}</textarea>
                        <div class="form-text">Minimum 10 characters</div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Enquiry</button>
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                            Browse Courses
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection