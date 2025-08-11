<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourseEnrollmentController extends Controller
{
    // Show list of courses the student is enrolled in
    public function myCourses()
    {
        $userId = auth()->id();

        // Call Flask backend to get student's courses
        $response = Http::get("http://localhost:5000/api/student/{$userId}/courses");

        if ($response->successful()) {
            $courses = $response->json();
        } else {
            $courses = [];
        }

        return view('student.my_courses', compact('courses'));
    }

    // Register student in a course
    public function register(Request $request, $courseId)
    {
        $userId = auth()->id();

        $response = Http::post("http://localhost:5000/api/courses/{$courseId}/register", [
            'student_id' => $userId,
        ]);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Registered in course successfully.');
        } else {
            return redirect()->back()->with('error', $response->json()['message'] ?? 'Failed to register.');
        }
    }

    public function availableCourses()
    {
        $studentId = auth()->id();

        // Call Flask API to get courses NOT yet registered
        $response = Http::get('http://localhost:5000/api/courses', [
            'student_id' => $studentId
        ]);

        if ($response->successful()) {
            $courses = $response->json();
        } else {
            $courses = [];
        }

        return view('student.available_courses', compact('courses'));
    }

}
