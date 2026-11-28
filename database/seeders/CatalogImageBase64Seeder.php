<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CatalogImageBase64Seeder extends Seeder
{
    public function run(): void
    {
        $targets = [
            'categories' => [
                'kaos-jaket',
                'mug-botol',
                'aksesoris',
                'home-decor',
                'cetak-foto',
                'casing-hp',
            ],
            'products' => [
                'kaos-redmango',
                'mug-keramik',
                'tote-bag-canvas',
                'hoodie-jumper',
                'tumbler-vacuum',
                'casing-armor',
            ],
        ];

        $encodedByUrl = [];
        $updates = [];

        foreach ($targets as $table => $slugs) {
            foreach ($slugs as $slug) {
                $record = DB::table($table)
                    ->where('slug', $slug)
                    ->first(['id', 'image_url', 'image_base64']);

                if ($record === null) {
                    throw new RuntimeException("Missing image record for {$table}.{$slug}.");
                }

                if (\is_string($record->image_base64) && str_starts_with($record->image_base64, 'data:image/')) {
                    continue;
                }

                if (! \is_string($record->image_url) || $record->image_url === '') {
                    throw new RuntimeException("Missing image URL for {$table}.{$slug}.");
                }

                if (! \array_key_exists($record->image_url, $encodedByUrl)) {
                    $response = Http::accept('image/*')
                        ->timeout(30)
                        ->get($record->image_url)
                        ->throw();
                    $contentType = strtolower(trim(explode(';', $response->header('Content-Type') ?? '')[0]));
                    $imageContents = $response->body();

                    if (! str_starts_with($contentType, 'image/') || $imageContents === '') {
                        throw new RuntimeException("The image URL for {$table}.{$slug} did not return valid image data.");
                    }

                    $encodedByUrl[$record->image_url] = "data:{$contentType};base64,".base64_encode($imageContents);
                }

                $updates[] = [
                    'table' => $table,
                    'id' => $record->id,
                    'image_url' => $record->image_url,
                    'image_base64' => $encodedByUrl[$record->image_url],
                ];
            }
        }

        DB::transaction(function () use ($updates): void {
            foreach ($updates as $update) {
                DB::table($update['table'])
                    ->where('id', $update['id'])
                    ->where('image_url', $update['image_url'])
                    ->update(['image_base64' => $update['image_base64']]);
            }
        });

        $this->command->info('Encoded image data for '.\count($updates).' catalog records.');
    }
}
