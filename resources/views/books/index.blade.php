@extends('layouts.app')

@section('title', 'Lista książek')

@section('content')
    <div class="top-bar">
        <h1>Lista książek</h1>

        <a href="{{ route('books.create') }}" class="btn btn-primary">
            Dodaj książkę
        </a>
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="card" autocomplete="off">
        <label for="szukaj">Szukaj po tytule lub autorze:</label>

        <div class="search-box">
            <input 
                type="text" 
                id="szukaj" 
                name="szukaj" 
                value="{{ $szukaj }}" 
                autocomplete="off"
            >

            <button type="submit" class="btn btn-dark">
                Szukaj
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-outline">
                Wyczyść
            </a>
        </div>
    </form>

    @if($ksiazki->count() > 0)
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tytuł</th>
                        <th>Autor</th>
                        <th>Kategoria</th>
                        <th>Status</th>
                        <th>Ocena</th>
                        <th>Akcje</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($ksiazki as $ksiazka)
                        <tr>
                            <td>{{ $ksiazka->id }}</td>
                            <td>{{ $ksiazka->tytul }}</td>
                            <td>{{ $ksiazka->autor }}</td>
                            <td>{{ $ksiazka->category->nazwa ?? 'Brak kategorii' }}</td>
                            <td>{{ $ksiazka->status }}</td>
                            <td>{{ $ksiazka->ocena ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('books.show', $ksiazka) }}" class="btn btn-info">
                                        Pokaż
                                    </a>

                                    <a href="{{ route('books.edit', $ksiazka) }}" class="btn btn-warning">
                                        Edytuj
                                    </a>

                                    <form action="{{ route('books.destroy', $ksiazka) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('DELETE')

                                        <button 
                                            type="submit" 
                                            class="btn btn-danger" 
                                            onclick="return confirm('Czy na pewno usunąć książkę?')"
                                        >
                                            Usuń
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $ksiazki->links() }}
            </div>
        </div>
    @else
        <div class="alert-info">
            Brak książek w bazie.
        </div>
    @endif
@endsection