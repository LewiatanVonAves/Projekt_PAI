@extends('layouts.app')

@section('title', 'Szczegóły kategorii')

@section('content')
    <h1>Szczegóły kategorii</h1>

    <p>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">
            Wróć do listy kategorii
        </a>

        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">
            Edytuj kategorię
        </a>
    </p>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td>{{ $category->id }}</td>
                </tr>
                <tr>
                    <th>Nazwa</th>
                    <td>{{ $category->nazwa }}</td>
                </tr>
                <tr>
                    <th>Opis</th>
                    <td>{{ $category->opis ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Data dodania</th>
                    <td>{{ $category->created_at }}</td>
                </tr>
                <tr>
                    <th>Data edycji</th>
                    <td>{{ $category->updated_at }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection