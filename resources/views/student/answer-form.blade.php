@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Answer Exam: {{ $exam['id'] }}</h1>

        @if ($answer)
            <p>You already answered this exam. Your answer image is:</p>
            <img src="{{ url('uploads/answers/' . $answer['filename']) }}" alt="Answer Image" style="max-width: 200px;">
            <p><strong>Comparison Score:</strong> {{ $answer['comparison_score'] }}%</p>
        @else
            <p>Please upload your answer for this exam:</p>
            <form action="{{ route('student.exams.storeAnswer', $exam['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="answer_image">Answer Image</label>
                    <input type="file" class="form-control" name="answer_image" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit Answer</button>
            </form>
        @endif
    </div>
@endsection
