@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Answers for Exam #{{ $examId }}</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.exams.answers.store', $examId) }}">
        @csrf
        <label>Student ID:</label>
        <input type="number" name="student_id" required>

        <label>Upload Answer Image:</label>
        <input type="file" name="answer_image" required>

        <button type="submit">Submit Answer</button>
    </form>

    <hr>

    <h3>Submitted Answers</h3>
    @if(count($answers) > 0)
    <table>
        <thead>
            <tr><th>ID</th><th>Student ID</th><th>Image</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($answers as $answer)
            <tr>
                <td>{{ $answer['id'] }}</td>
                <td>{{ $answer['student_id'] }}</td>
                <td><img src="{{ url('uploads/answers/' . $answer['filename']) }}" style="max-width:150px;" /></td>
                <td><a href="{{ route('admin.answers.compare', $answer['id']) }}">Compare</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>No answers submitted yet.</p>
    @endif
</div>
@endsection
