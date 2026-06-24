@extends('layouts.app')

@section('title', 'Kategorie')

@section('content')
    <div class="top-bar">
        <h1>Lista kategorii</h1>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            Dodaj kategorię
        </a>
    </div>

    @if($kategorie->count() > 0)
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nazwa</th>
                        <th>Opis</th>
                        <th>Akcje</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kategorie as $kategoria)
                        <tr>
                            <td>{{ $kategoria->id }}</td>
                            <td>{{ $kategoria->nazwa }}</td>
                            <td>{{ $kategoria->opis }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('categories.show', $kategoria) }}" class="btn btn-info">
                                        Pokaż
                                    </a>

                                    <a href="{{ route('categories.edit', $kategoria) }}" class="btn btn-warning">
                                        Edytuj
                                    </a>

                                    <form action="{{ route('categories.destroy', $kategoria) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Czy na pewno usunąć kategorię?')">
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
                {{ $kategorie->links() }}
            </div>
        </div>
    @else
        <div class="alert-info">
            Brak kategorii w bazie.
        </div>
    @endif
@endsection