<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use Illuminate\View\View;

class OccasionController extends Controller
{
    public function index(): View
    {
        $seasons = config('occasions.featured');
        $occasions = Occasion::active()->withCount(['products' => fn ($q) => $q->available()])->get();

        return view('pages.public.occasions', [
            'public' => $occasions->where('is_personal', false)->whereIn('slug', $seasons)->sortBy(fn (Occasion $o) => array_search($o->slug, $seasons, true))->values(),
            'personal' => $occasions->where('is_personal', true),
        ]);
    }
}
