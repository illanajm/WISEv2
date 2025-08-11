@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Courses</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th><th>Description</th><th>Instructor ID</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $course['title'] }}</td>
                <td>{{ $course['description'] }}</td>
                <td>{{ $course['instructor_id'] }}</td>
                {{-- <td><a href="{{ route('admin.courses.exams', $course['id']) }}">Manage Exams</a></td> --}}
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

