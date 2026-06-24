<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Wyświetlenie listy książek
    public function index(Request $request)
    {
        $szukaj = $request->input('szukaj');

        $ksiazki = Book::with('category')
            ->when($szukaj, function ($query, $szukaj) {
                return $query->where('tytul', 'like', '%' . $szukaj . '%')
                    ->orWhere('autor', 'like', '%' . $szukaj . '%');
            })
            ->latest()
            ->paginate(10);

        return view('books.index', compact('ksiazki', 'szukaj'));
    }

    // Wyświetlenie formularza dodawania książki
    public function create()
    {
        $kategorie = Category::orderBy('nazwa')->get();

        return view('books.create', compact('kategorie'));
    }

    // Zapisanie nowej książki do bazy danych
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'tytul' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'rok_wydania' => 'nullable|integer|min:0|max:2100',
            'status' => 'required|string|in:nieprzeczytana,w trakcie,przeczytana',
            'ocena' => 'nullable|integer|min:1|max:10',
            'opis' => 'nullable|string',
        ], [
            'category_id.required' => 'Kategoria jest wymagana.',
            'category_id.exists' => 'Wybrana kategoria nie istnieje.',

            'tytul.required' => 'Tytuł książki jest wymagany.',
            'tytul.max' => 'Tytuł nie może być dłuższy niż 255 znaków.',

            'autor.required' => 'Autor książki jest wymagany.',
            'autor.max' => 'Autor nie może być dłuższy niż 255 znaków.',

            'rok_wydania.integer' => 'Rok wydania musi być liczbą.',
            'rok_wydania.min' => 'Rok wydania nie może być mniejszy niż 0.',
            'rok_wydania.max' => 'Rok wydania nie może być większy niż 2100.',

            'status.required' => 'Status jest wymagany.',
            'status.in' => 'Wybrany status jest nieprawidłowy.',

            'ocena.integer' => 'Ocena musi być liczbą.',
            'ocena.min' => 'Ocena nie może być mniejsza niż 1.',
            'ocena.max' => 'Ocena nie może być większa niż 10.',

            'opis.string' => 'Opis musi być tekstem.',
        ]);

        Book::create([
            'category_id' => $request->category_id,
            'tytul' => $request->tytul,
            'autor' => $request->autor,
            'rok_wydania' => $request->rok_wydania,
            'status' => $request->status,
            'ocena' => $request->ocena,
            'opis' => $request->opis,
        ]);

        return redirect()
            ->route('books.index')
            ->with('success', 'Książka została dodana.');
    }

    // Wyświetlenie szczegółów jednej książki
    public function show(Book $book)
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }

    // Wyświetlenie formularza edycji książki
    public function edit(Book $book)
    {
        $kategorie = Category::orderBy('nazwa')->get();

        return view('books.edit', compact('book', 'kategorie'));
    }

    // Zapisanie zmian w książce
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'tytul' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'rok_wydania' => 'nullable|integer|min:0|max:2100',
            'status' => 'required|string|in:nieprzeczytana,w trakcie,przeczytana',
            'ocena' => 'nullable|integer|min:1|max:10',
            'opis' => 'nullable|string',
        ], [
            'category_id.required' => 'Kategoria jest wymagana.',
            'category_id.exists' => 'Wybrana kategoria nie istnieje.',

            'tytul.required' => 'Tytuł książki jest wymagany.',
            'tytul.max' => 'Tytuł nie może być dłuższy niż 255 znaków.',

            'autor.required' => 'Autor książki jest wymagany.',
            'autor.max' => 'Autor nie może być dłuższy niż 255 znaków.',

            'rok_wydania.integer' => 'Rok wydania musi być liczbą.',
            'rok_wydania.min' => 'Rok wydania nie może być mniejszy niż 0.',
            'rok_wydania.max' => 'Rok wydania nie może być większy niż 2100.',

            'status.required' => 'Status jest wymagany.',
            'status.in' => 'Wybrany status jest nieprawidłowy.',

            'ocena.integer' => 'Ocena musi być liczbą.',
            'ocena.min' => 'Ocena nie może być mniejsza niż 1.',
            'ocena.max' => 'Ocena nie może być większa niż 10.',

            'opis.string' => 'Opis musi być tekstem.',
        ]);

        $book->update([
            'category_id' => $request->category_id,
            'tytul' => $request->tytul,
            'autor' => $request->autor,
            'rok_wydania' => $request->rok_wydania,
            'status' => $request->status,
            'ocena' => $request->ocena,
            'opis' => $request->opis,
        ]);

        return redirect()
            ->route('books.index')
            ->with('success', 'Książka została zaktualizowana.');
    }

    // Usunięcie książki
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Książka została usunięta.');
    }
}