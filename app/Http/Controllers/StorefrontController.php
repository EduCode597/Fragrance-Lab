<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\ScentNote;
use App\Support\CatalogData;
use App\Support\PricingRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StorefrontController extends Controller
{
    public function home(): Response
    {
        $bestOrder = array_flip(CatalogData::bestSellerNames());
        $newOrder = array_flip(CatalogData::newArrivalNames());

        $bestSellers = Perfume::active()
            ->where('is_best_seller', true)
            ->with(['scentNotes', 'variants'])
            ->get()
            ->sortBy(fn (Perfume $p) => $bestOrder[$p->name] ?? PHP_INT_MAX)
            ->values()
            ->map(fn (Perfume $p) => self::serializePerfume($p));

        $newArrivals = Perfume::active()
            ->where('is_new_arrival', true)
            ->with(['scentNotes', 'variants'])
            ->get()
            ->sortBy(fn (Perfume $p) => $newOrder[$p->name] ?? PHP_INT_MAX)
            ->values()
            ->map(fn (Perfume $p) => self::serializePerfume($p));

        $scentNotes = ScentNote::withCount(['perfumes as active_perfumes_count' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'image_path']);

        return Inertia::render('Storefront/Home', [
            'slides' => CatalogData::heroSlides(),
            'bestSellers' => $bestSellers,
            'newArrivals' => $newArrivals,
            'scentNotes' => $scentNotes,
            'shippingConfig' => PricingRules::config(),
        ]);
    }

    public function shop(Request $request): Response
    {
        $col = (string) $request->query('col', '');
        $g = (string) $request->query('g', '');
        $note = (string) $request->query('note', '');
        $term = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', '');

        $query = Perfume::active()->with(['scentNotes', 'variants']);

        if ($col === 'best') {
            $query->where('is_best_seller', true);
        } elseif ($col === 'new') {
            $query->where('is_new_arrival', true);
        }

        if (in_array($g, array_keys(Perfume::GENDERS), true)) {
            $query->where('gender', $g);
        }

        if ($note !== '') {
            $query->whereHas('scentNotes', fn ($q) => $q->where('name', $note));
        }

        if ($term !== '') {
            $needle = strtolower($term);
            $matchingGenders = collect(Perfume::GENDERS)
                ->filter(fn (string $label) => str_contains(strtolower($label), $needle))
                ->keys()
                ->all();

            $query->where(function ($q) use ($term, $matchingGenders) {
                $like = '%'.$term.'%';
                $q->where('name', 'like', $like)
                    ->orWhere('inspired_by', 'like', $like)
                    ->orWhereHas('scentNotes', fn ($sq) => $sq->where('name', 'like', $like));

                if ($matchingGenders !== []) {
                    $q->orWhereIn('gender', $matchingGenders);
                }
            });
        }

        $collection = $query->orderBy('id')->get();

        if ($col === 'best') {
            $order = array_flip(CatalogData::bestSellerNames());
            $collection = $collection->sortBy(fn (Perfume $p) => $order[$p->name] ?? PHP_INT_MAX)->values();
        } elseif ($col === 'new') {
            $order = array_flip(CatalogData::newArrivalNames());
            $collection = $collection->sortBy(fn (Perfume $p) => $order[$p->name] ?? PHP_INT_MAX)->values();
        }

        $perfumes = $collection->map(fn (Perfume $p) => self::serializePerfume($p));

        if ($sort === 'low') {
            $perfumes = $perfumes->sortBy('default_price')->values();
        } elseif ($sort === 'high') {
            $perfumes = $perfumes->sortByDesc('default_price')->values();
        }

        return Inertia::render('Storefront/Shop', [
            'perfumes' => $perfumes,
            'filters' => [
                'col' => $col,
                'g' => $g,
                'note' => $note,
                'q' => $term,
                'sort' => $sort,
            ],
            'scentNotes' => ScentNote::orderBy('name')->pluck('name'),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $needle = strtolower($term);
        $matchingGenders = collect(Perfume::GENDERS)
            ->filter(fn (string $label) => str_contains(strtolower($label), $needle))
            ->keys()
            ->all();

        $results = Perfume::active()
            ->with('variants')
            ->where(function ($q) use ($term, $matchingGenders) {
                $like = '%'.$term.'%';
                $q->where('name', 'like', $like)
                    ->orWhere('inspired_by', 'like', $like)
                    ->orWhereHas('scentNotes', fn ($sq) => $sq->where('name', 'like', $like));

                if ($matchingGenders !== []) {
                    $q->orWhereIn('gender', $matchingGenders);
                }
            })
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->map(fn (Perfume $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'min_price' => (float) ($p->variants->min('price') ?? 0),
            ]);

        return response()->json($results);
    }

    public function cart(): Response
    {
        return Inertia::render('Storefront/Cart', [
            'catalogIndex' => self::buildCatalogIndex(),
            'shippingConfig' => PricingRules::config(),
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('Storefront/About');
    }

    public static function buildCatalogIndex(): array
    {
        return Perfume::active()
            ->with(['scentNotes', 'variants'])
            ->orderBy('id')
            ->get()
            ->map(fn (Perfume $p) => self::serializePerfume($p))
            ->all();
    }

    public static function serializePerfume(Perfume $p): array
    {
        $variants = $p->variants->map(fn ($v) => [
            'id' => $v->id,
            'size_label' => $v->size_label,
            'price' => (float) $v->price,
            'stock_qty' => (int) $v->stock_qty,
        ])->values()->all();

        $defaultVariant = collect($variants)->firstWhere('size_label', PricingRules::DEFAULT_SIZE)
            ?? ($variants[0] ?? null);

        return [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'gender' => $p->gender,
            'gender_label' => Perfume::GENDERS[$p->gender] ?? $p->gender,
            'inspired_by' => $p->inspired_by,
            'image_path' => $p->image_path,
            'description' => $p->description,
            'is_best_seller' => (bool) $p->is_best_seller,
            'is_new_arrival' => (bool) $p->is_new_arrival,
            'scent_notes' => $p->scentNotes->pluck('name')->values()->all(),
            'variants' => $variants,
            'default_price' => $defaultVariant ? (float) $defaultVariant['price'] : 0.0,
        ];
    }
}
