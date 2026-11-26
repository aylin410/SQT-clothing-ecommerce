<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomepageSectionRequest;
use App\Models\HomepageSection;
use App\Support\Storefront\HomepageImageSpec;
use Illuminate\Http\RedirectResponse;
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
            'imageSpecs' => [
                'hero' => HomepageImageSpec::for('hero'),
                'tiles' => HomepageImageSpec::for('tiles'),
                'editorial' => HomepageImageSpec::for('editorial'),
            ],
        ]);
    }

    public function update(UpdateHomepageSectionRequest $request, HomepageSection $section): RedirectResponse
    {
        $data = $request->safe()->except(['image_desktop', 'image_tablet', 'image_mobile']);

        foreach ([
            'image_desktop' => 'image_path',
            'image_tablet' => 'image_path_tablet',
            'image_mobile' => 'image_path_mobile',
        ] as $upload => $column) {
            if ($request->hasFile($upload)) {
                $data[$column] = $request->file($upload)->store('homepage', 'public');
            }
        }

        $data['is_active'] = $request->boolean('is_active');

        $section->update($data);

        return redirect()->route('admin.homepage.index')->with('status', 'Homepage section saved.');
    }
}
