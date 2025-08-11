<?php

// app/Http/Controllers/CourseController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourseController extends Controller
{
    protected $apiBase = 'http://localhost:5000/api';

    public function index()
    {
        $courses = Http::get("{$this->apiBase}/courses")->json() ?? [];
        return view('admin.courses.index', compact('courses'));
    }


    public function showCreateCourseForm() {
        return view('instructor.create-course');
    }

    public function createCourse(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'instructor') {
            return redirect()->back()->with('error', 'Only instructors can create courses');
        }

        // Optional debug log
        \Log::info("User role is {$user->role} with ID {$user->id} email {$user->email}");


        $response = Http::post('http://127.0.0.1:5000/api/courses', [
            'title'         => $request->input('title'),
            'description'   => $request->input('description'),
            'image'         => null, // or $request->input('image') if you're using one
            'instructor_email' => $user->email,  // Use email here
        ]);
    
        if ($response->successful()) {
            return redirect()->back()->with('success', 'Course created!');
        }
    
        return redirect()->back()->with('error', $response->json()['error'] ?? 'Failed to create course');
    }

    public function listCourses()
    {
        $response = Http::get('http://127.0.0.1:5000/api/courses');

        if ($response->successful()) {
            $courses = $response->json();
            return view('instructor.courses', compact('courses'));
        }

        abort(500, 'Failed to load courses');
    }

    public function exams($courseId)
    {
        $exams = Http::get("{$this->apiBase}/courses/{$courseId}/exams")->json() ?? [];
        return view('admin.courses.exams', compact('exams', 'courseId'));
    }

    public function answers($examId)
    {
        $answers = Http::get("{$this->apiBase}/exams/{$examId}/answers")->json() ?? [];
        return view('admin.exams.answers', compact('answers', 'examId'));
    }

    public function compareAnswer($answerId)
    {
        $result = Http::get("{$this->apiBase}/answers/{$answerId}/compare")->json();

        if (!$result) {
            return back()->withErrors('Failed to compare images');
        }

        return view('admin.answers.compare', compact('result', 'answerId'));
    }


    /**
     * List of courses for instructors
     */
    public function myCourses()
    {
        $user = auth()->user(); // logged-in instructor

        $response = Http::get("http://localhost:5000/api/instructor/{$user->email}/courses");

        if ($response->successful()) {
            $courses = $response->json();
            return view('instructor.my-courses', compact('courses'));
        }

        return back()->withErrors('Failed to fetch your courses');
    }


    /**
     * Storing Exam
     * 
     */
    public function storeExam(Request $request, $courseId)
    {
        $request->validate([
            'exam_image' => 'required|image|max:2048',
        ]);

        $file = $request->file('exam_image');

        $response = Http::attach(
            'file',
            fopen($file->getPathname(), 'r'),
            $file->getClientOriginalName()
        )->post("http://127.0.0.1:5000/api/courses/{$courseId}/exams");

        if ($response->successful()) {
            return redirect()->route('instructor.courses.get')->with('success', 'Exam uploaded');
        }
        return back()->withErrors('Failed to upload exam');
    }

    /**
     * Show Uploading of exam form
     */
    public function showUploadExamForm($courseId)
    {
        $course = Http::get("http://127.0.0.1:5000/api/courses/{$courseId}")->json();

        if (!$course) {
            abort(404, 'Course not found on backend');
        }

        return view('instructor.upload-exam', compact('course'));
    }

    /**
     * Showing of exams
     */
     public function showExams($courseId)
    {
        $response = Http::get("http://127.0.0.1:5000/api/courses/{$courseId}/exams");
        $exams = $response->successful() ? $response->json() : [];

        return view('instructor.exams.index', compact('exams', 'courseId'));
    }


    //Show Answers
    public function showAnswers($examId)
{
    $response = Http::get("http://127.0.0.1:5000/api/exams/{$examId}/students-scores");

    if ($response->successful()) {
        $studentsScores = $response->json();
    } else {
        $studentsScores = [];
        // optionally, flash error message or abort
    }

    return view('instructor.exams.answers', compact('studentsScores', 'examId'));
}


    /**
     * Store Exam
     */
    public function storeAnswer(Request $request, $examId)
    {
        $request->validate([
            'answer_image' => 'required|image|max:2048',
        ]);

        $file = $request->file('answer_image');

        $response = Http::attach(
            'file',
            fopen($file->getPathname(), 'r'),
            $file->getClientOriginalName()
        )->post("http://127.0.0.1:5000/api/exams/{$examId}/answers", [
            'student_id' => auth()->user()->id,
        ]);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Answer submitted!');
        }

        return back()->withErrors('Failed to submit answer');
    }


    /**
     * Show the list of students
     * 
     */
    public function showStudents($courseId)
    {
        $response = Http::get("http://127.0.0.1:5000/api/courses/{$courseId}/students");

        if ($response->successful()) {
            $studentData = $response->json(); // array of ['id' => ..., 'email' => ...]

            // Extract IDs from the Flask response
            $studentIds = array_column($studentData, 'id');

            // Get user records from Laravel database
            $students = User::whereIn('id', $studentIds)->get();

            return view('instructor.course_students', compact('students', 'courseId', 'studentData'));
        } else {
            return back()->with('error', 'Failed to fetch students.');
        }

    }


}
