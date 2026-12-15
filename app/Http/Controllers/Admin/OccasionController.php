<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use App\Support\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Admins manage public occasions; the six personal types are fixed for the MVP.
class OccasionController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.occasions.index', [
            'occasions' => Occasion::withCount('products')->orderBy('is_personal')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.occasions.form', ['occasion' => new Occasion(['is_active' => true, 'is_recurring' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Occasion);

        return redirect()->route('admin.occasions.index')->with('success', 'Occasion added.');
    }

    public function edit(Occasion $occasion): View
    {
        abort_if($occasion->is_personal, 403, 'Personal occasion types are fixed.');

        return view('pages.admin.occasions.form', ['occasion' => $occasion]);
    }

    public function update(Request $request, Occasion $occasion): RedirectResponse
    {
        abort_if($occasion->is_personal, 403, 'Personal occasion types are fixed.');

        $this->save($request, $occasion);

        return redirect()->route('admin.occasions.index')->with('success', 'Occasion saved.');
    }

    private function save(Request $request, Occasion $occasion): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('occasions')->ignore($occasion->id)],
            'date' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $occasion->fill([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'date' => $data['date'],
            'is_personal' => false,
            'is_recurring' => $request->boolean('is_recurring'),
            'is_active' => $request->boolean('is_active'),
        ]);
        $occasion->image_path = ImageStore::replace($request->file('image'), $occasion->image_path, 'occasions');
        $occasion->save();
    }
}
