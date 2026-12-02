<?php

namespace Database\Seeders;

use App\Models\Perfume;
use App\Models\PerfumeVariant;
use App\Models\ScentNote;
use App\Support\CatalogData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $notesByName = ScentNote::pluck('id', 'name');
        $defaultVariants = CatalogData::defaultVariants();

        foreach (CatalogData::perfumes() as $row) {
            $slug = Str::slug($row['name']);

            $perfume = Perfume::withTrashed()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $row['name'],
                    'gender' => $row['gender'],
                    'inspired_by' => $row['inspired_by'],
                    'image_path' => $row['image_path'],
                    'is_best_seller' => $row['is_best_seller'],
                    'is_new_arrival' => $row['is_new_arrival'],
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );

            $noteIds = collect($row['scent_notes'])
                ->map(fn (string $noteName) => $notesByName[$noteName] ?? null)
                ->filter()
                ->values()
                ->all();

            $perfume->scentNotes()->sync($noteIds);

            foreach ($defaultVariants as $size => $cfg) {
                $sku = strtoupper('FLPH-'.Str::slug($row['name'], '').'-'.$size);
                PerfumeVariant::updateOrCreate(
                    ['perfume_id' => $perfume->id, 'size_label' => $size],
                    [
                        'price' => $cfg['price'],
                        'unit_cost' => $cfg['unit_cost'],
                        'stock_qty' => $cfg['stock_qty'],
                        'sku' => substr($sku, 0, 60),
                    ]
                );
            }
        }
    }
}
