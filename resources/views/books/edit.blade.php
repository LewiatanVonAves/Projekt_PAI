@extends('layouts.app')

@section('title', 'Edytuj książkę')

@section('content')
    <h1>Edytuj książkę</h1>

    <p>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            Wróć do listy książek
        </a>
    </p>

    @if($errors->any())
        <div class="alert-danger">
            <p>Popraw błędy w formularzu:</p>

            <ul>
                @foreach($errors->all() as $blad)
                    <li>{{ $blad }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book) }}" method="POST" class="card" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="tytul">Tytuł:</label>
            <input type="text" id="tytul" name="tytul" value="{{ old('tytul', $book->tytul) }}">
        </div>

        <div class="form-group">
            <label for="autor">Autor:</label>
            <input type="text" id="autor" name="autor" value="{{ old('autor', $book->autor) }}">
        </div>

        <div class="form-group">
            <label for="category_id">Kategoria:</label>
            <select id="category_id" name="category_id">
                <option value="">-- wybierz kategorię --</option>

                @foreach($kategorie as $kategoria)
                    <option value="{{ $kategoria->id }}"
                        {{ old('category_id', $book->category_id) == $kategoria->id ? 'selected' : '' }}>
                        {{ $kategoria->nazwa }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="rok_wydania">Rok wydania:</label>
            <input type="number" id="rok_wydania" name="rok_wydania" value="{{ old('rok_wydania', $book->rok_wydania) }}">
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="nieprzeczytana" {{ old('status', $book->status) == 'nieprzeczytana' ? 'selected' : '' }}>
                    Nieprzeczytana
                </option>

                <option value="w trakcie" {{ old('status', $book->status) == 'w trakcie' ? 'selected' : '' }}>
                    W trakcie
                </option>

                <option value="przeczytana" {{ old('status', $book->status) == 'przeczytana' ? 'selected' : '' }}>
                    Przeczytana
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="ocena">Ocena 1-10:</label>
            <input type="number" id="ocena" name="ocena" min="1" max="10" value="{{ old('ocena', $book->ocena) }}">
        </div>

        <div class="form-group">
            <label for="opis">Opis:</label>
            <textarea id="opis" name="opis" rows="5">{{ old('opis', $book->opis) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Zapisz zmiany
        </button>
    </form>
@endsection