<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomepageSectionController extends Controller
{
    public function index(): View
    {
        $sections = Schema::hasTable('homepage_sections')
            ? HomepageSection::query()->orderBy('placement')->orderBy('sort_order')->get()
            : collect();

        return view('admin.homepage.index', [
            'sections' => $sections,
        ]);
    }

    public function update(Request $request, HomepageSection $section): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin() === true, 403);

        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'link_label' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('homepage', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);

        $section->update($data);

        return redirect()->route('admin.homepage.index')->with('status', 'Homepage section saved.');
    }
}
