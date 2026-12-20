<?php

namespace Tests\Feature\Admin;

use App\Models\HomepageSection;
use App\Models\User;
use Database\Seeders\HomepageSectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_homepage_lists_export_dimensions(): void
    {
        $this->seed(HomepageSectionSeeder::class);

        $this->actingAs(User::factory()->admin()->create(), 'admin')
            ->get('/admin/homepage')
            ->assertOk()
            ->assertSee('2880 × 1120 px', false)
            ->assertSee('480 × 960 px', false)
            ->assertSee('Desktop image', false)
            ->assertSee('Tablet image', false)
            ->assertSee('Mobile image', false);
    }

    public function test_admin_can_upload_desktop_tablet_and_mobile_images(): void
    {
        Storage::fake('public');
        $this->seed(HomepageSectionSeeder::class);

        $hero = HomepageSection::query()->where('key', 'hero')->firstOrFail();

        $this->actingAs(User::factory()->admin()->create(), 'admin')
            ->put('/admin/homepage/'.$hero->id, [
                'title' => $hero->title,
                'is_active' => '1',
                'image_desktop' => UploadedFile::fake()->image('hero-desktop.jpg', 2880, 1120),
                'image_tablet' => UploadedFile::fake()->image('hero-tablet.jpg', 1536, 1120),
                'image_mobile' => UploadedFile::fake()->image('hero-mobile.jpg', 780, 640),
            ])
            ->assertRedirect(route('admin.homepage.index'));

        $hero->refresh();

        $this->assertNotNull($hero->image_path);
        $this->assertNotNull($hero->image_path_tablet);
        $this->assertNotNull($hero->image_path_mobile);
        Storage::disk('public')->assertExists($hero->image_path);
        Storage::disk('public')->assertExists($hero->image_path_tablet);
        Storage::disk('public')->assertExists($hero->image_path_mobile);

        $this->get('/')
            ->assertOk()
            ->assertSee('media="(min-width: 1024px)"', false)
            ->assertSee('media="(min-width: 768px)"', false)
            ->assertSee($hero->imageUrl('mobile'), false);
    }
}
