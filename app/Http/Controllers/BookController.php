<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET /api/books - Retrieve all books
    public function index()
    {
        return Book::all();
    }

    // POST /api/books - Create a new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'published_year' => 'required|integer',
            'genre' => 'required|max:100',
        ]);
        $book = Book::create($validated);
        return response()->json($book, 201);
    }

    // GET /api/books/{id} - Retrieve a specific book by ID
    public function show($id)
    {
        return Book::findOrFail($id);
    }

    // PUT /api/books/{id} - Update a specific book by ID
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|max:255',
            'author' => 'sometimes|required|max:255',
            'published_year' => 'sometimes|required|integer',
            'genre' => 'sometimes|required|max:100',
        ]);
        $book = Book::findOrFail($id);
        $book->update($validated);
        return response()->json($book, 200);
    }

    // DELETE /api/books/{id} - Delete a specific book by ID
    public function destroy($id)
    {
        Book::destroy($id);
        return response()->json(null, 204);
    }
}