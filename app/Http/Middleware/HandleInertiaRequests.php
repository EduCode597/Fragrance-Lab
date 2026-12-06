<?php

namespace App\Http\Middleware;

use App\Models\ScentNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'is_admin' => (bool) $request->user()->is_admin,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'navScentNotes' => fn () => Schema::hasTable('scent_notes')
                ? ScentNote::orderBy('name')->get(['id', 'name'])->map(fn (ScentNote $n) => [
                    'id' => $n->id,
                    'name' => $n->name,
                    'slug' => \Illuminate\Support\Str::slug($n->name),
                ])
                : [],
        ];
    }
}
