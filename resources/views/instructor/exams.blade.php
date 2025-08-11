@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Exams for Course #{{ $courseId }}</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.courses.exams.store', $courseId) }}">
        @csrf
        <label>Upload Exam Image:</label>
        <input type="file" name="exam_image" required>
        <button type="submit">Upload Exam</button>
    </form>

    <hr>

    <h3>Existing Exams</h3>
    @if(count($exams) > 0)
    <table>
        <thead>
            <tr><th>ID</th><th>Image</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($exams as $exam)
            <tr>
                <td>{{ $exam['id'] }}</td>
                <td><img src="{{ url('uploads/exams/' . $exam['filename']) }}" style="max-width:150px;" /></td>
                <td><a href="{{ route('admin.exams.answers', $exam['id']) }}">Manage Answers</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>No exams found.</p>
    @endif
</div>
@endsection
