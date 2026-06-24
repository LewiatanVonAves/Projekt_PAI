@extends('layouts.app')

@section('title', 'Szczegóły książki')

@section('content')
    <h1>Szczegóły książki</h1>

    <p>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
            Wróć do listy książek
        </a>

        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
            Edytuj książkę
        </a>
    </p>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td>{{ $book->id }}</td>
                </tr>
                <tr>
                    <th>Tytuł</th>
                    <td>{{ $book->tytul }}</td>
                </tr>
                <tr>
                    <th>Autor</th>
                    <td>{{ $book->autor }}</td>
                </tr>
                <tr>
                    <th>Kategoria</th>
                    <td>{{ $book->category->nazwa ?? 'Brak kategorii' }}</td>
                </tr>
                <tr>
                    <th>Rok wydania</th>
                    <td>{{ $book->rok_wydania ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $book->status }}</td>
                </tr>
                <tr>
                    <th>Ocena</th>
                    <td>{{ $book->ocena ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Opis</th>
                    <td>{{ $book->opis ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Data dodania</th>
                    <td>{{ $book->created_at }}</td>
                </tr>
                <tr>
                    <th>Data edycji</th>
                    <td>{{ $book->updated_at }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection