@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h1>{{ $course['title'] }}</h1>
        <div class="badge bg-secondary mb-3">{{ $course['category'] }}</div>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $course['description'] }}</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6>Duration</h6>
                        <p class="h4">{{ $course['duration'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6>Level</h6>
                        <p class="h4">{{ $course['level'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <h5 class="card-title">Interested in this course?</h5>
                <p class="card-text">Submit an enquiry to get more information</p>
                <a href="{{ route('enquiry.create', ['course' => $course['title']]) }}" 
                   class="btn btn-primary btn-lg w-100">
                    Enquire Now
                </a>
                <hr>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
                    ← Back to Courses
                </a>
            </div>
        </div>
    </div>
</div>
@endsection