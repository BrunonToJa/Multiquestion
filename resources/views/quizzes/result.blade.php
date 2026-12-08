@extends('layout')

@section('content')
    <div class="result">
        <h1>Wynik: {{ $quiz->title }}</h1>
        <p class="score">{{ $score }} / {{ $total }}</p>
        <p>{{ $total ? round($score / $total * 100) : 0 }}% poprawnych odpowiedzi</p>
        <a class="button" href="{{ route('quizzes.show', $quiz) }}">Spróbuj ponownie</a>
    </div>
@endsection
