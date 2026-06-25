<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GoogleBooksController extends Controller
{
    public function search(Request $request)
    {
        // 1. Validate that a search query exists
        $request->validate([
            'query' => 'required|string'
        ]);

        $query = $request->input('query');
        $apiKey = config('app.google_books_api_key');

        // 2. Make the API call to Google Books
        $response = Http::get('https://www.googleapis.com/books/v1/volumes', [
            'q' => $query,
            'key' => $apiKey
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to fetch data from Google Books API.'], 500);
        }

        // 3. Process and simplify the response
        $booksData = $response->json();
        $simplifiedBooks = [];

        if (isset($booksData['items'])) {
            foreach ($booksData['items'] as $item) {
                $volumeInfo = $item['volumeInfo'];
                $simplifiedBooks[] = [
                    'title' => $volumeInfo['title'] ?? 'N/A',
                    'author' => $volumeInfo['authors'][0] ?? 'N/A',
                    'published_year' => isset($volumeInfo['publishedDate']) ? substr($volumeInfo['publishedDate'], 0, 4) : 'N/A',
                    'genre' => $volumeInfo['categories'][0] ?? 'General'
                ];
            }
        }

        return response()->json($simplifiedBooks);
    }
}