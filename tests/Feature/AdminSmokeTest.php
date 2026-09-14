<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return list<string>
     */
    public static function adminPages(): array
    {
        return [
            'admin', 'admin/home-pages',
            'admin/doctors', 'admin/doctors/create',
            'admin/leadership-members', 'admin/leadership-members/create',
            'admin/testimonials', 'admin/testimonials/create',
            'admin/facilities', 'admin/facilities/create',
            'admin/faqs', 'admin/faqs/create',
            'admin/photos', 'admin/photos/create',
            'admin/videos', 'admin/videos/create',
            'admin/audio-clips', 'admin/audio-clips/create',
            'admin/services', 'admin/services/create',
            'admin/home-pages',
            'admin/about-pages',
            'admin/organization-pages',
            'admin/contact-pages',
            'admin/site-settings',
            'admin/news-posts', 'admin/news-posts/create',
            'admin/events', 'admin/events/create',
            'admin/vacancies', 'admin/vacancies/create',
            'admin/downloads', 'admin/downloads/create',
            'admin/departments', 'admin/departments/create',
            'admin/contact-messages',
            'admin/appointment-requests',
            'admin/job-applications',
        ];
    }

    public function test_admin_pages_load(): void
    {
        // The User model doesn't implement FilamentUser, so Filament's own
        // Authenticate middleware only allows panel access when app.env is
        // 'local' (it is 'testing' under phpunit) — not a bug in the app.
        config(['app.env' => 'local']);

        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (self::adminPages() as $path) {
            $response = $this->get('/'.$path);
            if ($response->getStatusCode() !== 200) {
                fwrite(STDERR, "\n--- {$path} ({$response->getStatusCode()}) ---\n".$response->getContent()."\n");
            }
            $this->assertSame(200, $response->getStatusCode(), "Failed loading /{$path}: got {$response->getStatusCode()}");
        }
    }

    public function test_department_view_and_edit_pages_render_units_relation_manager(): void
    {
        config(['app.env' => 'local']);

        $user = User::factory()->create();
        $this->actingAs($user);

        $department = Department::query()->create([
            'slug' => 'test-dept',
            'name' => 'Test Department',
            'hero_text' => 'Test intro',
            'faqs' => [['question' => 'Q?', 'answer' => 'A.']],
            'order' => 0,
        ]);

        $department->units()->create([
            'slug' => 'test-unit',
            'title' => 'Test Unit',
            'content_text' => 'Overview text',
            'services' => ['Service A'],
            'hours' => 'Mon-Fri',
            'contact_phone' => '+265 999',
            'contact_email' => 'test@example.com',
            'summary' => 'Summary',
            'related_units' => ['Unit A'],
            'order' => 0,
        ]);

        foreach (["admin/departments/{$department->id}", "admin/departments/{$department->id}/edit"] as $path) {
            $response = $this->get('/'.$path);
            if ($response->getStatusCode() !== 200) {
                fwrite(STDERR, "\n--- {$path} ({$response->getStatusCode()}) ---\n".$response->getContent()."\n");
            }
            $this->assertSame(200, $response->getStatusCode(), "Failed loading /{$path}: got {$response->getStatusCode()}");
        }
    }
}
