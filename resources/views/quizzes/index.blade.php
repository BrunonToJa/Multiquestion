@extends('layout')

@section('content')
    <h1>Quizy</h1>
    @forelse ($quizzes as $quiz)
        <div class="card">
            <a class="card-link" href="{{ route('quizzes.show', $quiz) }}">
                <span class="card-title">{{ $quiz->title }}</span>
                <span class="card-meta">Pytań: {{ $quiz->questions_count }}</span>
            </a>
            <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}"
                  onsubmit="return confirm('Usunąć ten quiz?')">
                @csrf
                @method('DELETE')
                <button class="trash" type="submit" title="Usuń quiz">×</button>
            </form>
        </div>
    @empty
        <p>Brak quizów.</p>
    @endforelse
@endsection
