<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    private $courses = [
        [
            'title' => 'Web Development',
            'slug' => 'web-development',
            'category' => 'programming',
            'duration' => '12 weeks',
            'level' => 'Beginner',
            'description' => 'Learn HTML, CSS, JavaScript, and modern frameworks.'
        ],
        [
            'title' => 'Data Science',
            'slug' => 'data-science',
            'category' => 'data',
            'duration' => '16 weeks',
            'level' => 'Intermediate',
            'description' => 'Master Python, statistics, and machine learning.'
        ],
        [
            'title' => 'Digital Marketing',
            'slug' => 'digital-marketing',
            'category' => 'business',
            'duration' => '8 weeks',
            'level' => 'Beginner',
            'description' => 'Learn SEO, social media, and content marketing.'
        ],
        [
            'title' => 'Graphic Design',
            'slug' => 'graphic-design',
            'category' => 'design',
            'duration' => '10 weeks',
            'level' => 'Beginner',
            'description' => 'Master Adobe tools and design principles.'
        ]
    ];

    public function index(Request $request)
    {
        $category = $request->query('category');
        
        
        if ($category) {
            $filteredCourses = array_filter($this->courses, function($course) use ($category) {
                return $course['category'] === $category;
            });
            $courses = array_values($filteredCourses);
        } else {
            $courses = $this->courses;
        }

        
        if ($request->wantsJson()) {
            return response()->json([
                'courses' => $courses,
                'category' => $category
            ], 200);
        }

        return view('courses.index', [
            'courses' => $courses,
            'category' => $category
        ]);
    }

    public function show($slug)
    {
        
        foreach ($this->courses as $course) {
            if ($course['slug'] === $slug) {
                return view('courses.show', ['course' => $course]);
            }
        }

        
        abort(404);
    }
}