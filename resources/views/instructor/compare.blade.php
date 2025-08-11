@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Comparison Result for Answer #{{ $answerId }}</h2>

    @if($result['similar'])
        <p style="color:green;">The images are similar! (MSE: {{ $result['mse'] }})</p>
    @else
        <p style="color:red;">The images differ. (MSE: {{ $result['mse'] }})</p>
    @endif

    <a href="{{ url()->previous() }}">Back</a>
</div>
@endsection
