<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PerfumeService
{
    public function create(array $data, ?UploadedFile $image = null): Product
    {
        return DB::transaction(function () use ($data, $image) {
            $imageUrl = $image ? '/storage/'.$image->store('perfumes', 'public') : ($data['image_path'] ?? null);

            $product = Product::create([
                'name' => trim($data['name']),
                'inspired_by' => trim($data['inspired_by']),
                'audience' => $data['gender'],
                'image_url' => $imageUrl,
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $product->scentNotes()->sync($data['scent_note_ids']);
            $this->syncVariants($product, $data['variants']);

            return $product->load(['scentNotes', 'variants']);
        });
    }

    public function update(Product $product, array $data, ?UploadedFile $image = null, bool $removeImage = false): Product
    {
        return DB::transaction(function () use ($product, $data, $image, $removeImage) {
            $imageUrl = $product->image_url;

            if ($removeImage) {
                $this->deleteStoredUploadIfOwned($imageUrl);
                $imageUrl = null;
            }

            if ($image) {
                $this->deleteStoredUploadIfOwned($imageUrl);
                $imageUrl = '/storage/'.$image->store('perfumes', 'public');
            }

            $product->update([
                'name' => trim($data['name']),
                'inspired_by' => trim($data['inspired_by']),
                'audience' => $data['gender'],
                'image_url' => $imageUrl,
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $product->scentNotes()->sync($data['scent_note_ids']);
            $this->syncVariants($product, $data['variants']);

            return $product->load(['scentNotes', 'variants']);
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            $product->scentNotes()->detach();
            $product->variants()->delete();
            $product->delete();
        });
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $keptSizes = [];

        foreach ($variants as $v) {
            $sizeMl = (int) preg_replace('/\D+/', '', (string) $v['size_label']);
            $keptSizes[] = $sizeMl;

            ProductVariant::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'size_ml' => $sizeMl,
                ],
                [
                    'price' => (float) $v['price'],
                    'stock_quantity' => (int) $v['stock_qty'],
                ]
            );
        }

        $product->variants()->whereNotIn('size_ml', $keptSizes)->delete();
    }

    private function deleteStoredUploadIfOwned(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/storage/perfumes/')) {
            return;
        }

        $relative = substr($path, strlen('/storage/'));
        Storage::disk('public')->delete($relative);
    }
}
