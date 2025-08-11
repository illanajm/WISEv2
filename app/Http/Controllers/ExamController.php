<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ExamController extends Controller
{
    public function myExams()
{
    $user = auth()->user();
    $studentId = $user->id;

    // Fetch exams for this student
    $response = Http::get("http://127.0.0.1:5000/api/students/{$studentId}/exams");

    if ($response->failed()) {
        abort(500, 'Failed to load exams');
    }

    $exams = $response->json();

    // For each exam, check if student has answered and get score
    foreach ($exams as &$exam) {
        // Get answers for this exam filtered by student_id
        $answerResponse = Http::get("http://127.0.0.1:5000/api/exams/{$exam['exam_id']}/answers", [
            'student_id' => $studentId
        ]);

        $answers = $answerResponse->successful() ? $answerResponse->json() : [];
        // dd($answers);

        if (!empty($answers)) {
            $answer = $answers[0]; // First (or only) answer

            $exam['answered'] = true;
            $exam['answer_id'] = $answer['id'];

            // Call comparison endpoint
            $compareResponse = Http::get("http://127.0.0.1:5000/api/answers/{$answer['id']}/compare");

            if ($compareResponse->successful()) {
                $compareData = $compareResponse->json();


                // Expecting: { similarity_score: float, diff_image: "filename.png" }
                if (isset($compareData['similarity_score'])) {
                    $exam['comparison_score'] = $compareData['similarity_score'];
                    $exam['diff_image'] = $compareData['diff_image'] ?? null;
                } else {
                    $exam['comparison_score'] = null;
                }
            } else {
                $exam['comparison_score'] = null;
            }
        } else {
            $exam['answered'] = false;
            $exam['answer_id'] = null;
            $exam['comparison_score'] = null;
        }
    }


    return view('student.exams', compact('exams'));
}




    public function showAnswerForm($examId)
    {
        $user = auth()->user();  // Get the logged-in student
        $studentId = $user->id;

        // Get the exam details
        $examResponse = Http::get("http://127.0.0.1:5000/api/exams/{$examId}");
        if ($examResponse->failed()) {
            abort(404, 'Exam not found');
        }
        
        $exam = $examResponse->json();

        // Check if the student has already answered this exam
        $answerResponse = Http::get("http://127.0.0.1:5000/api/exams/{$examId}/answers", [
            'student_id' => $studentId
        ]);
        
        $answer = null;
        if ($answerResponse->successful()) {
            $answer = $answerResponse->json();
        }

        return view('student.answer-form', compact('exam', 'answer'));
    }


    public function storeAnswer(Request $request, $examId)
    {
        $user = auth()->user();
    
        $request->validate([
            'answer_image' => 'required|image|max:2048',
        ]);
    
        $file = $request->file('answer_image');
    
        $response = Http::attach(
            'file',
            fopen($file->getPathname(), 'r'),
            $file->getClientOriginalName()
        )->post("http://127.0.0.1:5000/api/exams/{$examId}/answers", [
            'email' => $user->email,
        ]);   
    
        if ($response->failed()) {
            $error = $response->json()['error'] ?? 'Failed to submit answer';
            return back()->withErrors("Failed to submit answer: {$error}");
        }
    
        return redirect()->route('student.exams')->with('success', 'Your answer has been submitted!');
    }


    public function getStudentsScores($examId)
    {
        // Verify exam exists
        $exam = Exam::find($examId);
        if (!$exam) {
            return response()->json(['message' => 'Exam not found'], 404);
        }

        // Retrieve students and scores
        $scores = StudentExamScore::where('exam_id', $examId)
            ->with('student')  // Assuming StudentExamScore model has relation 'student'
            ->get()
            ->map(function($score) {
                return [
                    'student_id' => $score->student->id,
                    'student_name' => $score->student->name,
                    'score' => $score->score,
                ];
            });

        return response()->json($scores);
    }
    


    


    

}
