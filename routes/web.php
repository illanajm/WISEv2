<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CourseEnrollmentController;

Route::get('/admin/home', function () {
    return view('home', ['user' => session('user')]); // or your actual admin dashboard view
})->name('home');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth.session');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/upload-question', [InstructorController::class, 'showUploadForm'])->name('upload.question');
Route::post('/upload-question', [InstructorController::class, 'uploadQuestion']);
Route::get('/submit-answer/{question_id}', [StudentController::class, 'showSubmitForm'])->name('submit.answer');
Route::post('/submit-answer/{question_id}', [StudentController::class, 'submitAnswer']);
Route::get('/student/questions', [StudentController::class, 'listQuestions'])->name('student.questions');

Route::view('/student-dashboard', 'student_dashboard');
Route::view('/instructor-dashboard', 'instructor_dashboard');

Route::middleware(['auth'])->group(function () {
    // Route::get('/instructor/courses/create', [CourseController::class, 'create'])->name('instructor.courses.create');
    // Route::post('/instructor/courses', [CourseController::class, 'store'])->name('instructor.courses.store');
    Route::get('/my-courses', [CourseEnrollmentController::class, 'myCourses'])->name('student.courses');
    Route::post('/courses/{id}/register', [CourseEnrollmentController::class, 'register'])->name('course.register');
    Route::get('/available-courses', [CourseEnrollmentController::class, 'availableCourses'])->name('student.available-courses');

    Route::get('/instructor/exams', [InstructorExamController::class, 'index'])->name('instructor.exams.index');
    Route::get('/instructor/exams/create', [InstructorExamController::class, 'create'])->name('instructor.exams.create');
    Route::post('/instructor/exams', [InstructorExamController::class, 'store'])->name('instructor.exams.store');

    Route::get('/student/exams', [StudentExamController::class, 'index'])->name('student.exams.index');
    Route::post('/student/exams/{exam}/submit', [StudentExamController::class, 'submit'])->name('student.exams.submit');

});

Route::middleware(['auth', 'instructor'])->group(function () {
    Route::get('/admin/courses/create', [CourseController::class, 'showCreateCourseForm'])->name('instructor.courses.create');
    Route::post('/admin/courses/create', [CourseController::class, 'createCourse'])->name('create.course');
    // Route::get('/admin/courses', [CourseController::class, 'listCourses'])->name('instructor.courses.get');
    Route::get('/instructor/my-courses', [CourseController::class, 'myCourses'])->name('instructor.courses.get');
    Route::post('/courses/{courseId}/exams', [CourseController::class, 'storeExam'])->name('courses.storeExam');
    Route::get('/courses/{courseId}/exams/upload', [CourseController::class, 'showUploadExamForm'])->name('courses.exams.upload');
    Route::get('/instructor/courses/{courseId}/exams', [CourseController::class, 'showExams'])->name('instructor.courses.exams');
    Route::get('/courses/{id}/students', [CourseController::class, 'showStudents'])->name('courses.students');
    Route::get('/admin/exams/{examId}/answers', [ExamController::class, 'showAnswers'])->name('admin.exams.answers');
    Route::get('/exams/{examId}/students-scores', [ExamController::class, 'getStudentsScores']);
});

Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/exams', [ExamController::class, 'myExams'])->name('student.exams');
    Route::post('/exams/{examId}/answers', [CourseController::class, 'storeAnswer'])->name('exams.answers.store');
    Route::get('/student/exams/{examId}/answer', [ExamController::class, 'showAnswerForm'])->name('student.exams.answerForm');
    Route::post('/student/exams/{examId}/answer', [ExamController::class, 'storeAnswer'])->name('student.exams.storeAnswer');
});

Route::middleware(['auth'])->get('/student/dashboard', function () {
    return view('student.dashboard'); // Create this Blade file
})->name('student.dashboard');




