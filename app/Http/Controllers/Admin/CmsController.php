<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CmsController extends Controller
{
    /**
     * Website content sections. Defaults live in resources/js/data/site-content.js.
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Cms', [
            'content' => SiteContent::stored(),
        ]);
    }

    /**
     * Persist one content section.
     */
    public function update(Request $request, string $section): RedirectResponse
    {
        $rules = match ($section) {
            'hero' => [
                'eyebrow' => ['required', 'string', 'max:60'],
                'line1' => ['required', 'string', 'max:40'],
                'line2' => ['required', 'string', 'max:40'],
                'line3' => ['required', 'string', 'max:40'],
                'description' => ['required', 'string', 'max:400'],
                'image' => ['required', 'string', 'max:2048'],
            ],
            'banner' => [
                'enabled' => ['required', 'boolean'],
                'text' => ['required', 'string', 'max:180'],
                'href' => ['required', 'string', 'max:2048'],
            ],
            'facilities' => [
                'items' => ['required', 'array', 'size:6'],
                'items.*.code' => ['required', 'string', 'max:10'],
                'items.*.name' => ['required', 'string', 'max:80'],
                'items.*.tagline' => ['required', 'string', 'max:120'],
                'items.*.description' => ['required', 'string', 'max:600'],
            ],
            'rules' => [
                'items' => ['required', 'array', 'min:1', 'max:20'],
                'items.*.title' => ['required', 'string', 'max:120'],
                'items.*.tag' => ['required', 'string', 'max:40'],
                'items.*.detail' => ['required', 'string', 'max:800'],
            ],
            'faqs' => [
                'items' => ['required', 'array', 'min:1', 'max:60'],
                'items.*.topic' => ['required', 'string', 'max:60'],
                'items.*.question' => ['required', 'string', 'max:200'],
                'items.*.answer' => ['required', 'string', 'max:1200'],
            ],
            default => abort(404),
        };

        SiteContent::put($section, $request->validate($rules));

        return back()->with('success', 'Konten website diperbarui.');
    }
}
