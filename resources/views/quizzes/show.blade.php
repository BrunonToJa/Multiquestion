@extends('layout')

@section('content')
    <h1>{{ $quiz->title }}</h1>
    <p>{{ $quiz->description }}</p>

    @if ($quiz->questions->isEmpty())
        <p>Ten quiz nie ma jeszcze pytań.</p>
    @else
        <div id="quiz-form"
             data-action="{{ route('quizzes.submit', $quiz) }}"
             data-csrf="{{ csrf_token() }}"
             data-questions="{{ $questions->toJson() }}"></div>
    @endif
@endsection