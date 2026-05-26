<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenLibraryService
{
    protected $baseUrl = 'https://openlibrary.org';
    protected $coversUrl = 'https://covers.openlibrary.org';

    public function searchByISBN(string $isbn): ?array
    {
        try {
            $response = Http::timeout(10)
                            ->withoutVerifying()
                            ->get("{$this->baseUrl}/isbn/{$isbn}.json");

            if (!$response->ok()) return null;

            $data = $response->json();
            return $this->formatBookData($data, $isbn);

        } catch (\Exception $e) {
            return null;
        }
    }

    public function searchByTitle(string $title): ?array
    {
        try {
            $response = Http::timeout(10)
                            ->withoutVerifying()
                            ->get("{$this->baseUrl}/search.json", [
                                'title' => $title,
                                'limit' => 1,
                            ]);

            if (!$response->ok()) return null;

            $docs = $response->json()['docs'] ?? [];
            if (empty($docs)) return null;

            $doc = $docs[0];

            // Get cover
            $coverUrl = null;
            if (!empty($doc['cover_i'])) {
                $coverUrl = "{$this->coversUrl}/b/id/{$doc['cover_i']}-L.jpg";
            } elseif (!empty($doc['isbn'][0])) {
                $coverUrl = "{$this->coversUrl}/b/isbn/{$doc['isbn'][0]}-L.jpg";
            }

            // Get description if available
            $description = $doc['first_sentence'][0] ?? '';

            return [
                'title'          => $doc['title'] ?? $title,
                'authors'        => isset($doc['author_name'])
                                    ? implode(', ', $doc['author_name'])
                                    : null,
                'cover_url'      => $coverUrl,
                'isbn'           => $doc['isbn'][0] ?? null,
                'num_pages'      => $doc['number_of_pages_median'] ?? 0,
                'published_date' => isset($doc['first_publish_year'])
                                    ? $doc['first_publish_year'] . '-01-01'
                                    : null,
                'average_rating' => $doc['ratings_average'] ?? 0,
                'ratings_count'  => $doc['ratings_count'] ?? 0,
                'description'    => $description,
            ];

        } catch (\Exception $e) {
            return null;
        }
    }

    private function formatBookData(array $data, string $isbn): array
    {
        $coverId  = $data['covers'][0] ?? null;
        $coverUrl = $coverId
            ? "{$this->coversUrl}/b/id/{$coverId}-L.jpg"
            : "{$this->coversUrl}/b/isbn/{$isbn}-L.jpg";

        $authors = [];
        foreach ($data['authors'] ?? [] as $authorRef) {
            $key = $authorRef['key'] ?? null;
            if ($key) {
                try {
                    $authorResp = Http::timeout(5)
                                      ->withoutVerifying()
                                      ->get("{$this->baseUrl}{$key}.json");
                    if ($authorResp->ok()) {
                        $authors[] = $authorResp->json()['name'] ?? '';
                    }
                } catch (\Exception $e) {}
            }
        }

        return [
            'title'     => $data['title'] ?? '',
            'authors'   => implode(', ', array_filter($authors)),
            'cover_url' => $coverUrl,
            'isbn'      => $isbn,
            'description' => $data['description'] ?? '',
            'num_pages' => $data['number_of_pages'] ?? 0,
        ];
    }
}
