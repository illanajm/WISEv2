@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Students and Scores for Exam #{{ $examId }}</h2>

    @if(count($studentsScores) > 0)
    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            @foreach($studentsScores as $student)
            <tr>
                <td>{{ $student['student_id'] }}</td>
                <td>{{ $student['student_name'] }}</td>
                <td>{{ $student['score'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>No students or scores found for this exam.</p>
    @endif

    <a href="{{ route('admin.courses.exams.index', $studentsScores[0]['course_id'] ?? 0) }}">Back to Exams</a>
</div>
@endsection
