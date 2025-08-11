@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h3>👨‍🎓 Students in Course #{{ $courseId }}</h3>

    @if(count($students))
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Name</th>
                    {{-- <th>Exams & Scores</th> --}}
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr>
                        <td>{{ $student['id'] }}</td>
                        <td>{{ $student['email'] }}</td>
                        <td>{{ $student['name'] ?? 'N/A' }}</td>
                        <td>
                            @if(!empty($student['answers']))
                                <ul>
                                    {{-- @foreach($student['answers'] as $answer)
                                        <li>
                                            Exam #{{ $answer['exam_id'] }}:
                                            Score = {{ $answer['score'] ?? 'Not graded' }}
                                        </li>
                                    @endforeach --}}
                                </ul>
                            {{-- @else
                                No exams taken --}}
                            @endif
                        </td>
                    </tr>
                @endforeach
                {{-- <tr>
                    <td>
                         @foreach($studentData as $answer)
                                        <li>
                                            Exam #{{ $answer['exam_id'] }}:
                                            Score = {{ $answer['score'] ?? 'Not graded' }}
                                        </li>
                        @endforeach
                    </td>
                </tr> --}}
            </tbody>
        </table>
    @else
        <p>No students found for this course.</p>
    @endif
</div>
@endsection
