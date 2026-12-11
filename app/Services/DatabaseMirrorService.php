<?php

namespace App\Services;

use App\Models\Perfume;
use App\Models\PerfumeVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseMirrorService
{
    public function syncPerfume(Perfume $perfume): void
    {
        $perfume->loadMissing(['scentNotes', 'variants']);

        if (Schema::hasTable('products')) {
            DB::table('products')->updateOrInsert(
                ['id' => $perfume->id],
                [
                    'name' => $perfume->name,
                    'inspired_by' => $perfume->inspired_by,
                    'audience' => $perfume->gender,
                    'image_url' => $perfume->image_path,
                    'is_active' => $perfume->is_active ? 1 : 0,
                ]
            );
        }

        if (Schema::hasTable('product_scent_notes')) {
            DB::table('product_scent_notes')
                ->where('product_id', $perfume->id)
                ->delete();

            $noteRows = $perfume->scentNotes
                ->pluck('id')
                ->unique()
                ->map(fn ($noteId) => [
                    'product_id' => $perfume->id,
                    'scent_note_id' => (int) $noteId,
                ])
                ->values()
                ->all();

            if ($noteRows !== []) {
                DB::table('product_scent_notes')->insert($noteRows);
            }
        }

        if (Schema::hasTable('product_variants')) {
            $keptSizes = [];

            foreach ($perfume->variants as $variant) {
                $sizeMl = $this->parseSizeMl($variant->size_label);
                if ($sizeMl <= 0) {
                    continue;
                }

                $keptSizes[] = $sizeMl;

                $existing = DB::table('product_variants')
                    ->where('product_id', $perfume->id)
                    ->where('size_ml', $sizeMl)
                    ->first();

                if ($existing) {
                    DB::table('product_variants')
                        ->where('id', $existing->id)
                        ->update([
                            'price' => round((float) $variant->price, 2),
                            'stock_quantity' => (int) $variant->stock_qty,
                        ]);
                } else {
                    $candidateId = (int) $variant->id;
                    $idTaken = DB::table('product_variants')
                        ->where('id', $candidateId)
                        ->exists();

                    $newId = $idTaken
                        ? ((int) DB::table('product_variants')->lockForUpdate()->max('id')) + 1
                        : $candidateId;

                    DB::table('product_variants')->insert([
                        'id' => $newId,
                        'product_id' => $perfume->id,
                        'size_ml' => $sizeMl,
                        'price' => round((float) $variant->price, 2),
                        'stock_quantity' => (int) $variant->stock_qty,
                    ]);
                }
            }

            $pruneQuery = DB::table('product_variants')->where('product_id', $perfume->id);
            if ($keptSizes !== []) {
                $pruneQuery->whereNotIn('size_ml', $keptSizes);
            }
            $pruneQuery->delete();
        }
    }

    public function deletePerfume(Perfume $perfume): void
    {
        if (Schema::hasTable('product_scent_notes')) {
            DB::table('product_scent_notes')
                ->where('product_id', $perfume->id)
                ->delete();
        }

        if (Schema::hasTable('product_variants')) {
            DB::table('product_variants')
                ->where('product_id', $perfume->id)
                ->delete();
        }

        if (Schema::hasTable('products')) {
            DB::table('products')
                ->where('id', $perfume->id)
                ->delete();
        }
    }

    public function syncVariantStock(PerfumeVariant $variant): void
    {
        if (! Schema::hasTable('product_variants')) {
            return;
        }

        $sizeMl = $this->parseSizeMl($variant->size_label);
        if ($sizeMl <= 0) {
            return;
        }

        DB::table('product_variants')
            ->where('product_id', $variant->perfume_id)
            ->where('size_ml', $sizeMl)
            ->update([
                'stock_quantity' => (int) $variant->stock_qty,
            ]);
    }

    private function parseSizeMl(string $sizeLabel): int
    {
        return (int) preg_replace('/\D+/', '', $sizeLabel);
    }
}
