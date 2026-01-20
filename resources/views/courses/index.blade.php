@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Courses</h1>
    
    
    <form method="GET" action="{{ route('courses.index') }}" class="d-flex">
        <select name="category" class="form-select me-2" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <option value="programming" {{ $category == 'programming' ? 'selected' : '' }}>Programming</option>
            <option value="data" {{ $category == 'data' ? 'selected' : '' }}>Data Science</option>
            <option value="business" {{ $category == 'business' ? 'selected' : '' }}>Business</option>
            <option value="design" {{ $category == 'design' ? 'selected' : '' }}>Design</option>
        </select>
    </form>
</div>

@if($category)
    <p class="mb-4">Showing courses in: <strong>{{ ucfirst($category) }}</strong></p>
@endif

<div class="row">
    @forelse($courses as $course)
    <div class="col-md-3 mb-4">
        <div class="card course-card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $course['title'] }}</h5>
                <p class="card-text">
                    <small class="text-muted">{{ $course['category'] }}</small>
                </p>
                <p class="card-text">
                    <strong>Duration:</strong> {{ $course['duration'] }}<br>
                    <strong>Level:</strong> {{ $course['level'] }}
                </p>
                <a href="{{ route('courses.show', $course['slug']) }}" class="btn btn-outline-primary">
                    View Details
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            No courses found in this category.
        </div>
    </div>
    @endforelse
</div>
@endsection