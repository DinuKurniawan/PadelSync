<?php

namespace App\Http\Controllers;

use App\Enums\AddOnCategory;
use App\Models\AddOn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class AddOnController extends Controller
{
    /**
     * Store a rental or counter item.
     */
    public function store(Request $request): RedirectResponse
    {
        AddOn::create([
            ...$this->validated($request),
            'is_active' => true,
        ]);

        return back()->with('success', 'Add-on berhasil ditambahkan.');
    }

    /**
     * Update a rental or counter item.
     */
    public function update(Request $request, AddOn $addOn): RedirectResponse
    {
        $addOn->update($this->validated($request));

        return back()->with('success', 'Add-on diperbarui.');
    }

    /**
     * Toggle an add-on's availability.
     */
    public function toggle(AddOn $addOn): RedirectResponse
    {
        $addOn->update(['is_active' => ! $addOn->is_active]);

        return back()->with('success', 'Ketersediaan add-on diperbarui.');
    }

    /**
     * Remove an add-on.
     */
    public function destroy(AddOn $addOn): RedirectResponse
    {
        $addOn->delete();

        return back()->with('success', 'Add-on dihapus.');
    }

    /**
     * Validate an add-on payload.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', new Enum(AddOnCategory::class)],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);
    }
}
