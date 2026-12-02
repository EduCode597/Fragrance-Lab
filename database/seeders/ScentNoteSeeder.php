<?php

namespace Database\Seeders;

use App\Models\ScentNote;
use App\Support\CatalogData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ScentNoteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (CatalogData::scentNotes() as $name) {
            $slug = Str::slug($name);
            ScentNote::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'image_path' => '/images/notes/'.strtolower($name).'.webp',
                ]
            );
        }
    }
}
