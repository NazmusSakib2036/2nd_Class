<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Project;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(PortfolioSeeder::class);
        $this->admin = User::query()->where('email', 'admin@nazmussakib.dev')->firstOrFail();
    }

    public function test_guests_and_non_admin_users_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $regularUser = User::query()->create([
            'name' => 'Standard User',
            'email' => 'user@example.com',
            'password' => Hash::make('Password123!'),
            'is_admin' => false,
        ]);

        $this->actingAs($regularUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_sign_in_and_sign_out(): void
    {
        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@nazmussakib.dev',
            'password' => 'Admin@123456',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_can_update_profile_and_upload_cv(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.profile.update'), [
            'full_name' => 'Nazmus Sakib',
            'initials' => 'NS',
            'headline' => 'Senior Full-Stack Laravel Engineer',
            'hero_greeting' => "Hi, I'm",
            'hero_intro' => 'Updated hero introduction.',
            'typing_phrases_text' => "Laravel Architect\nNext.js Engineer",
            'about_title' => 'Updated About Title',
            'about_bio' => 'Updated detailed biography.',
            'location' => 'Dhaka, Bangladesh',
            'email' => 'hello@nazmussakib.dev',
            'is_available' => '1',
            'profile_image' => UploadedFile::fake()->image('portrait.png', 400, 400),
        ])->assertRedirect(route('admin.profile.edit'));

        $profile = Profile::query()->firstOrFail();
        $this->assertSame('Senior Full-Stack Laravel Engineer', $profile->headline);
        $this->assertNotNull($profile->profile_image);
        Storage::disk('public')->assertExists($profile->profile_image);

        $cvFile = UploadedFile::fake()->create('My_Resume.pdf', 120, 'application/pdf');
        $this->post(route('admin.profile.cv.upload'), ['cv_file' => $cvFile])
            ->assertRedirect(route('admin.profile.edit'));

        $profile->refresh();
        $this->assertSame('My_Resume.pdf', $profile->cv_filename);
        Storage::disk('public')->assertExists($profile->cv_path);
    }

    public function test_admin_can_create_project_with_screenshots_and_delete_it(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.projects.store'), [
            'title' => 'Cloud Monitor Pro',
            'tagline' => 'Real-time uptime & latency tracker',
            'description' => 'Built with Laravel, MySQL, and Tailwind CSS.',
            'category' => 'SaaS Tool',
            'technologies_text' => 'Laravel, PHP, MySQL',
            'highlights_text' => "Real-time alerts\nClean metrics UI",
            'is_featured' => '1',
            'is_published' => '1',
            'thumbnail' => UploadedFile::fake()->image('thumb.png', 800, 500),
            'screenshots' => [
                UploadedFile::fake()->image('screen1.png', 1200, 800),
                UploadedFile::fake()->image('screen2.png', 1200, 800),
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $project = Project::query()->where('slug', 'cloud-monitor-pro')->firstOrFail();
        $response->assertRedirect(route('admin.projects.edit', $project));
        $this->assertCount(2, $project->images);
        Storage::disk('public')->assertExists($project->thumbnail_path);

        $secondImage = $project->images->last();
        $this->patch(route('admin.projects.images.primary', [$project, $secondImage]))
            ->assertRedirect(route('admin.projects.edit', $project));
        $this->assertTrue($secondImage->fresh()->is_primary);

        $this->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_admin_can_manage_messages_and_website_settings(): void
    {
        $this->actingAs($this->admin);

        $message = ContactMessage::query()->create([
            'name' => 'Client A',
            'email' => 'client@example.com',
            'subject' => 'Project Quote',
            'message' => 'Can we schedule a call next week?',
        ]);

        $this->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Can we schedule a call next week?');

        $this->assertTrue($message->fresh()->is_read);

        $this->put(route('admin.messages.notes', $message), [
            'admin_notes' => 'Follow up on Monday.',
            'mark_replied' => '1',
        ])->assertRedirect(route('admin.messages.show', $message));

        $this->assertNotNull($message->fresh()->replied_at);

        $this->put(route('admin.settings.update'), [
            'site_title' => 'Nazmus Sakib — Portfolio',
            'meta_description' => 'Updated SEO description.',
            'default_theme' => 'light',
            'allow_theme_toggle' => '1',
            'robots_index' => '1',
            'email_notifications_enabled' => '1',
            'contact_notification_email' => 'admin@nazmussakib.dev',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('light', WebsiteSetting::query()->first()->default_theme);
    }

    public function test_all_admin_pages_render_and_remaining_crud_modules_work(): void
    {
        $this->actingAs($this->admin);

        $routes = [
            route('admin.dashboard'),
            route('admin.profile.edit'),
            route('admin.skills.index'),
            route('admin.services.index'),
            route('admin.projects.index'),
            route('admin.projects.create'),
            route('admin.experiences.index'),
            route('admin.educations.index'),
            route('admin.achievements.index'),
            route('admin.social-links.index'),
            route('admin.messages.index'),
            route('admin.settings.edit'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }

        $this->post(route('admin.skill-categories.store'), [
            'name' => 'DevOps',
            'icon' => 'cloud',
            'is_active' => '1',
        ])->assertRedirect(route('admin.skills.index'));

        $this->post(route('admin.services.store'), [
            'title' => 'Cloud Architecture',
            'icon' => 'cloud',
            'short_description' => 'Scalable cloud setup.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $this->post(route('admin.experiences.store'), [
            'role_title' => 'Lead Developer',
            'organization' => 'Studio X',
            'start_date' => '2025',
            'is_active' => '1',
        ])->assertRedirect(route('admin.experiences.index'));

        $this->post(route('admin.educations.store'), [
            'degree' => 'Certificate in Algorithms',
            'institution' => 'Tech Institute',
            'start_year' => '2024',
            'is_active' => '1',
        ])->assertRedirect(route('admin.educations.index'));

        $this->post(route('admin.achievements.store'), [
            'title' => 'Hackathon Finalist',
            'category' => 'Technical Activities',
            'description' => 'Built an AI prototype in 24 hours.',
            'icon' => 'trophy',
            'is_active' => '1',
        ])->assertRedirect(route('admin.achievements.index'));

        $this->post(route('admin.social-links.store'), [
            'platform' => 'X',
            'label' => 'X Profile',
            'url' => 'https://x.com/example',
            'icon' => 'link',
            'show_in_footer' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.social-links.index'));
    }
}
