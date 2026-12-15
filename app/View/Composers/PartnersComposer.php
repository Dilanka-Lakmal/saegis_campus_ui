<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PartnersComposer
{
    public function compose(View $view): void
    {
        try {
            $partners = Cache::remember('partners', 600, function () {
                return Http::timeout(5)
                    ->withHeaders(['apikey' => config('services.supabase.key')])
                    ->get(config('services.supabase.url') . '/rest/v1/partners', [
                        'select'    => '*',
                        'is_active' => 'eq.true',
                        'order'     => 'sort_order.asc',
                    ])
                    ->throw()
                    ->json();
            });
        } catch (\Throwable $e) {
            report($e);
            $partners = [];
        }

        $view->with('partners', $partners);
    }
}