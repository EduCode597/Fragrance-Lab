<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ScentNote;
use App\Support\CatalogData;
use App\Support\PricingRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StorefrontController extends Controller
{
    public const AUDIENCES = [
        'him' => 'For Him',
        'her' => 'For Her',
        'all' => 'Unisex',
    ];

    public function home(): Response
    {
        $bestNames = CatalogData::bestSellerNames();
        $newNames = CatalogData::newArrivalNames();
        $bestOrder = array_flip($bestNames);
        $newOrder = array_flip($newNames);

        $bestSellers = Product::active()
            ->whereIn('name', $bestNames)
            ->with(['scentNotes', 'variants'])
            ->get()
            ->sortBy(fn (Product $p) => $bestOrder[$p->name] ?? PHP_INT_MAX)
            ->values()
            ->map(fn (Product $p) => self::serializeProduct($p));

        $newArrivals = Product::active()
            ->whereIn('name', $newNames)
            ->with(['scentNotes', 'variants'])
            ->get()
            ->sortBy(fn (Product $p) => $newOrder[$p->name] ?? PHP_INT_MAX)
            ->values()
            ->map(fn (Product $p) => self::serializeProduct($p));

        $scentNotes = ScentNote::withCount(['products as active_perfumes_count' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (ScentNote $n) => [
                'id' => $n->id,
                'name' => $n->name,
                'slug' => Str::slug($n->name),
                'active_perfumes_count' => $n->active_perfumes_count,
            ]);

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

        $query = Product::active()->with(['scentNotes', 'variants']);

        if ($col === 'best') {
            $query->whereIn('name', CatalogData::bestSellerNames());
        } elseif ($col === 'new') {
            $query->whereIn('name', CatalogData::newArrivalNames());
        }

        if (in_array($g, array_keys(self::AUDIENCES), true)) {
            $query->where('audience', $g);
        }

        if ($note !== '') {
            $query->whereHas('scentNotes', fn ($q) => $q->where('name', $note));
        }

        if ($term !== '') {
            $needle = strtolower($term);
            $matchingAudiences = collect(self::AUDIENCES)
                ->filter(fn (string $label) => str_contains(strtolower($label), $needle))
                ->keys()
                ->all();

            $query->where(function ($q) use ($term, $matchingAudiences) {
                $like = '%'.$term.'%';
                $q->where('name', 'like', $like)
                    ->orWhere('inspired_by', 'like', $like)
                    ->orWhereHas('scentNotes', fn ($sq) => $sq->where('name', 'like', $like));

                if ($matchingAudiences !== []) {
                    $q->orWhereIn('audience', $matchingAudiences);
                }
            });
        }

        $collection = $query->orderBy('id')->get();

        if ($col === 'best') {
            $order = array_flip(CatalogData::bestSellerNames());
            $collection = $collection->sortBy(fn (Product $p) => $order[$p->name] ?? PHP_INT_MAX)->values();
        } elseif ($col === 'new') {
            $order = array_flip(CatalogData::newArrivalNames());
            $collection = $collection->sortBy(fn (Product $p) => $order[$p->name] ?? PHP_INT_MAX)->values();
        }

        $perfumes = $collection->map(fn (Product $p) => self::serializeProduct($p));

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
        $matchingAudiences = collect(self::AUDIENCES)
            ->filter(fn (string $label) => str_contains(strtolower($label), $needle))
            ->keys()
            ->all();

        $results = Product::active()
            ->with('variants')
            ->where(function ($q) use ($term, $matchingAudiences) {
                $like = '%'.$term.'%';
                $q->where('name', 'like', $like)
                    ->orWhere('inspired_by', 'like', $like)
                    ->orWhereHas('scentNotes', fn ($sq) => $sq->where('name', 'like', $like));

                if ($matchingAudiences !== []) {
                    $q->orWhereIn('audience', $matchingAudiences);
                }
            })
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => Str::slug($p->name),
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
        return Product::active()
            ->with(['scentNotes', 'variants'])
            ->orderBy('id')
            ->get()
            ->map(fn (Product $p) => self::serializeProduct($p))
            ->all();
    }

    public static function serializeProduct(Product $p): array
    {
        $variants = $p->variants->map(fn ($v) => [
            'id' => $v->id,
            'size_ml' => (int) $v->size_ml,
            'size_label' => $v->size_ml.'ml',
            'price' => (float) $v->price,
            'stock_qty' => (int) ($v->stock_quantity ?? 0),
        ])->values()->all();

        $defaultVariant = collect($variants)->firstWhere('size_label', PricingRules::DEFAULT_SIZE)
            ?? ($variants[0] ?? null);

        return [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => Str::slug($p->name),
            'gender' => $p->audience,
            'gender_label' => self::AUDIENCES[$p->audience] ?? $p->audience,
            'inspired_by' => $p->inspired_by,
            'image_path' => $p->image_url,
            'description' => null,
            'is_best_seller' => in_array($p->name, CatalogData::bestSellerNames(), true),
            'is_new_arrival' => in_array($p->name, CatalogData::newArrivalNames(), true),
            'scent_notes' => $p->scentNotes->pluck('name')->values()->all(),
            'variants' => $variants,
            'default_price' => $defaultVariant ? (float) $defaultVariant['price'] : 0.0,
        ];
    }
}
