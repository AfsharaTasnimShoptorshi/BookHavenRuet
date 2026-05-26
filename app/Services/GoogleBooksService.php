<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleBooksService
{
    public function getGenresByISBN($isbn)
    {
        $url = "https://www.googleapis.com/books/v1/volumes?q=isbn:$isbn";
        $response = Http::get($url);

        if ($response->successful()) {
            $data = $response->json();
            if (!empty($data['items'][0]['volumeInfo']['categories'])) {
                return $data['items'][0]['volumeInfo']['categories'];
            }
        }

        return []; // fallback
    }
}
