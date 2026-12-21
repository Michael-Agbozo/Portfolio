<?php

namespace Tests\Feature;

use App\Http\Controllers\Dashboard\CvController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CvUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_a_new_cv_and_visitors_can_download_it(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.cv.update'), [
                'cv' => UploadedFile::fake()->create('updated-cv.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        // Saved in persistent storage, not public/, so a redeploy keeps it.
        Storage::disk('public')->assertExists(CvController::PATH);

        auth()->logout();
        $this->get('/cv/michael-agbozo-cv.pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_missing_cv_is_not_found(): void
    {
        Storage::fake('public');

        $this->get('/cv/michael-agbozo-cv.pdf')->assertNotFound();
    }
}
