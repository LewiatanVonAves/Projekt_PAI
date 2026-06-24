<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $kategorie = Category::latest()->paginate(10);

        return view('categories.index', compact('kategorie'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nazwa' => 'required|string|max:255',
            'opis' => 'nullable|string',
        ], [
            'nazwa.required' => 'Nazwa kategorii jest wymagana.',
            'nazwa.max' => 'Nazwa kategorii nie może być dłuższa niż 255 znaków.',
            'opis.string' => 'Opis musi być tekstem.',
        ]);

        Category::create([
            'nazwa' => $request->nazwa,
            'opis' => $request->opis,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategoria została dodana.');
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nazwa' => 'required|string|max:255',
            'opis' => 'nullable|string',
        ], [
            'nazwa.required' => 'Nazwa kategorii jest wymagana.',
            'nazwa.max' => 'Nazwa kategorii nie może być dłuższa niż 255 znaków.',
            'opis.string' => 'Opis musi być tekstem.',
        ]);

        $category->update([
            'nazwa' => $request->nazwa,
            'opis' => $request->opis,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategoria została zaktualizowana.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategoria została usunięta.');
    }
}
