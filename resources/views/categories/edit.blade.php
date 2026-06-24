@extends('layouts.app')

@section('title', 'Edytuj kategorię')

@section('content')
    <h1>Edytuj kategorię</h1>

    <p>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Wróć do listy kategorii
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

    <form action="{{ route('categories.update', $category) }}" method="POST" class="card" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nazwa">Nazwa kategorii:</label>
            <input 
                type="text" 
                id="nazwa" 
                name="nazwa" 
                value="{{ old('nazwa', $category->nazwa) }}" 
                autocomplete="off"
            >
        </div>

        <div class="form-group">
            <label for="opis">Opis kategorii:</label>
            <textarea 
                id="opis" 
                name="opis" 
                rows="5" 
                autocomplete="off"
            >{{ old('opis', $category->opis) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Zapisz zmiany
        </button>
    </form>
@endsection