<?php

namespace App\Services;

use App\Models\Perfume;
use App\Models\PerfumeVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PerfumeService
{
    public function __construct(
        private readonly DatabaseMirrorService $mirror
    ) {}

    public function create(array $data, ?UploadedFile $image = null): Perfume
    {
        return DB::transaction(function () use ($data, $image) {
            $slug = $this->generateUniqueSlug($data['name']);
            $imagePath = $image ? '/storage/'.$image->store('perfumes', 'public') : ($data['image_path'] ?? null);

            $perfume = Perfume::create([
                'name' => trim($data['name']),
                'slug' => $slug,
                'gender' => $data['gender'],
                'inspired_by' => trim($data['inspired_by']),
                'description' => isset($data['description']) ? trim((string) $data['description']) : null,
                'image_path' => $imagePath,
                'is_best_seller' => (bool) ($data['is_best_seller'] ?? false),
                'is_new_arrival' => (bool) ($data['is_new_arrival'] ?? false),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $perfume->scentNotes()->sync($data['scent_note_ids']);
            $this->syncVariants($perfume, $data['variants']);

            $perfume->load(['scentNotes', 'variants']);
            $this->mirror->syncPerfume($perfume);

            return $perfume;
        });
    }

    public function update(Perfume $perfume, array $data, ?UploadedFile $image = null, bool $removeImage = false): Perfume
    {
        return DB::transaction(function () use ($perfume, $data, $image, $removeImage) {
            $imagePath = $perfume->image_path;

            if ($removeImage) {
                $this->deleteStoredUploadIfOwned($imagePath);
                $imagePath = null;
            }

            if ($image) {
                $this->deleteStoredUploadIfOwned($imagePath);
                $imagePath = '/storage/'.$image->store('perfumes', 'public');
            }

            $slug = $perfume->slug;
            $newName = trim($data['name']);
            if ($newName !== $perfume->name) {
                $slug = $this->generateUniqueSlug($newName, $perfume->id);
            }

            $perfume->update([
                'name' => $newName,
                'slug' => $slug,
                'gender' => $data['gender'],
                'inspired_by' => trim($data['inspired_by']),
                'description' => isset($data['description']) ? trim((string) $data['description']) : null,
                'image_path' => $imagePath,
                'is_best_seller' => (bool) ($data['is_best_seller'] ?? false),
                'is_new_arrival' => (bool) ($data['is_new_arrival'] ?? false),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $perfume->scentNotes()->sync($data['scent_note_ids']);
            $this->syncVariants($perfume, $data['variants']);

            $perfume->load(['scentNotes', 'variants']);
            $this->mirror->syncPerfume($perfume);

            return $perfume;
        });
    }

    public function delete(Perfume $perfume): void
    {
        DB::transaction(function () use ($perfume) {
            $perfume->delete();
            $this->mirror->deletePerfume($perfume);
        });
    }

    private function syncVariants(Perfume $perfume, array $variants): void
    {
        $keptSizes = [];

        foreach ($variants as $v) {
            $size = $v['size_label'];
            $keptSizes[] = $size;
            $sku = strtoupper('FLPH-'.substr($perfume->slug, 0, 38).'-'.$perfume->id.'-'.$size);

            PerfumeVariant::updateOrCreate(
                ['perfume_id' => $perfume->id, 'size_label' => $size],
                [
                    'price' => round((float) $v['price'], 2),
                    'unit_cost' => isset($v['unit_cost']) && $v['unit_cost'] !== '' && $v['unit_cost'] !== null
                        ? round((float) $v['unit_cost'], 2)
                        : null,
                    'stock_qty' => (int) $v['stock_qty'],
                    'sku' => $sku,
                ]
            );
        }

        $perfume->variants()->whereNotIn('size_label', $keptSizes)->delete();
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'perfume';
        }

        $candidate = $base;
        $counter = 2;

        while (
            Perfume::withTrashed()
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }

    private function deleteStoredUploadIfOwned(?string $path): void
    {
        if ($path && str_starts_with($path, '/storage/perfumes/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $path));
        }
    }
}
