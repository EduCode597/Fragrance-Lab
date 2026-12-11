<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePerfumeRequest;
use App\Http\Requests\Admin\UpdatePerfumeRequest;
use App\Models\Perfume;
use App\Models\ScentNote;
use App\Services\PerfumeService;
use App\Support\CatalogData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PerfumeController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->query('q', ''));
        $gender = (string) $request->query('gender', '');
        $note = (string) $request->query('note', '');
        $flag = (string) $request->query('flag', '');
        $status = (string) $request->query('status', '');

        $query = Perfume::with(['scentNotes', 'variants']);

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('inspired_by', 'like', $like);
            });
        }

        if (in_array($gender, array_keys(Perfume::GENDERS), true)) {
            $query->where('gender', $gender);
        }

        if ($note !== '') {
            $query->whereHas('scentNotes', fn ($q) => $q->where('name', $note));
        }

        if ($flag === 'best') {
            $query->where('is_best_seller', true);
        } elseif ($flag === 'new') {
            $query->where('is_new_arrival', true);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $perfumes = $query->orderByDesc('id')->paginate(15)->withQueryString()->through(fn (Perfume $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'gender' => $p->gender,
            'gender_label' => Perfume::GENDERS[$p->gender] ?? $p->gender,
            'inspired_by' => $p->inspired_by,
            'image_path' => $p->image_path,
            'is_best_seller' => (bool) $p->is_best_seller,
            'is_new_arrival' => (bool) $p->is_new_arrival,
            'is_active' => (bool) $p->is_active,
            'scent_notes' => $p->scentNotes->pluck('name')->values()->all(),
            'variants' => $p->variants->map(fn ($v) => [
                'size_label' => $v->size_label,
                'price' => (float) $v->price,
                'unit_cost' => $v->unit_cost !== null ? (float) $v->unit_cost : null,
                'stock_qty' => (int) $v->stock_qty,
            ])->values()->all(),
            'total_stock' => (int) $p->variants->sum('stock_qty'),
        ]);

        return Inertia::render('Admin/Perfumes/Index', [
            'perfumes' => $perfumes,
            'scentNotes' => ScentNote::orderBy('name')->pluck('name'),
            'genders' => Perfume::GENDERS,
            'filters' => [
                'q' => $search,
                'gender' => $gender,
                'note' => $note,
                'flag' => $flag,
                'status' => $status,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Perfumes/Form', [
            'perfume' => null,
            'scentNotes' => ScentNote::orderBy('name')->get(['id', 'name']),
            'genders' => Perfume::GENDERS,
            'defaultVariants' => collect(CatalogData::defaultVariants())->map(fn ($v, $size) => [
                'size_label' => $size,
                'price' => $v['price'],
                'unit_cost' => $v['unit_cost'],
                'stock_qty' => $v['stock_qty'],
            ])->values()->all(),
        ]);
    }

    public function store(StorePerfumeRequest $request, PerfumeService $service): RedirectResponse
    {
        $perfume = $service->create($request->validated(), $request->file('image'));

        return redirect()
            ->route('admin.perfumes.index')
            ->with('success', "Perfume \"{$perfume->name}\" added to catalog.");
    }

    public function edit(Perfume $perfume): Response
    {
        $perfume->load(['scentNotes', 'variants']);

        return Inertia::render('Admin/Perfumes/Form', [
            'perfume' => [
                'id' => $perfume->id,
                'name' => $perfume->name,
                'gender' => $perfume->gender,
                'inspired_by' => $perfume->inspired_by,
                'description' => $perfume->description ?? '',
                'image_path' => $perfume->image_path,
                'is_best_seller' => (bool) $perfume->is_best_seller,
                'is_new_arrival' => (bool) $perfume->is_new_arrival,
                'is_active' => (bool) $perfume->is_active,
                'scent_note_ids' => $perfume->scentNotes->pluck('id')->values()->all(),
                'variants' => $perfume->variants->map(fn ($v) => [
                    'size_label' => $v->size_label,
                    'price' => (float) $v->price,
                    'unit_cost' => $v->unit_cost !== null ? (float) $v->unit_cost : null,
                    'stock_qty' => (int) $v->stock_qty,
                ])->values()->all(),
            ],
            'scentNotes' => ScentNote::orderBy('name')->get(['id', 'name']),
            'genders' => Perfume::GENDERS,
            'defaultVariants' => collect(CatalogData::defaultVariants())->map(fn ($v, $size) => [
                'size_label' => $size,
                'price' => $v['price'],
                'unit_cost' => $v['unit_cost'],
                'stock_qty' => $v['stock_qty'],
            ])->values()->all(),
        ]);
    }

    public function update(UpdatePerfumeRequest $request, Perfume $perfume, PerfumeService $service): RedirectResponse
    {
        $updated = $service->update(
            $perfume,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return redirect()
            ->route('admin.perfumes.index')
            ->with('success', "Perfume \"{$updated->name}\" updated.");
    }

    public function destroy(Perfume $perfume, PerfumeService $service): RedirectResponse
    {
        $name = $perfume->name;
        $service->delete($perfume);

        return redirect()
            ->route('admin.perfumes.index')
            ->with('success', "Perfume \"{$name}\" removed from storefront.");
    }
}
