@extends('layout')

@section('content')
    <h1>Dodawanie pytań: {{ $quiz->title }}</h1>

    <p>Dodane pytania: {{ $quiz->questions->count() }}</p>
    <ol>
        @foreach ($quiz->questions as $question)
            <li>{{ $question->content }}</li>
        @endforeach
    </ol>

    <h2>Dodaj pytanie</h2>
    <form method="POST" action="{{ route('questions.store', $quiz) }}">
        @csrf
        <p>
            <label>Treść pytania</label><br>
            <input type="text" name="content" value="{{ old('content') }}">
            @error('content') <br><strong>{{ $message }}</strong> @enderror
        </p>
        @for ($i = 0; $i < 3; $i++)
            <p>
                <label>Odpowiedź {{ $i + 1 }}</label><br>
                <input type="text" name="options[{{ $i }}]" value="{{ old("options.$i") }}">
                <label>
                    <input type="radio" name="correct" value="{{ $i }}"
                           @checked(old('correct') !== null && old('correct') == $i)>
                    poprawna
                </label>
                @error("options.$i") <br><strong>{{ $message }}</strong> @enderror
            </p>
        @endfor
        @error('correct') <p><strong>{{ $message }}</strong></p> @enderror
        <button type="submit">Dodaj pytanie</button>
    </form>

    <p><a class="button" href="{{ route('quizzes.show', $quiz) }}">Gotowe, przejdź do quizu</a></p>
@endsection
