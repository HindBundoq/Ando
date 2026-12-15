<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use Illuminate\View\View;

class OccasionController extends Controller
{
    public function index(): View
    {
        $occasions = Occasion::active()->withCount(['products' => fn ($q) => $q->available()])->get();

        return view('pages.public.occasions', [
            'public' => $occasions->where('is_personal', false)->sortBy(fn (Occasion $o) => $o->nextDate()?->timestamp ?? PHP_INT_MAX),
            'personal' => $occasions->where('is_personal', true),
        ]);
    }
}
