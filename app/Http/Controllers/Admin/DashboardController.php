<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'projects_total' => Project::query()->count(),
            'projects_published' => Project::query()->published()->count(),
            'projects_featured' => Project::query()->featured()->count(),
            'skills_total' => Skill::query()->count(),
            'skill_categories' => SkillCategory::query()->count(),
            'services_total' => Service::query()->count(),
            'experiences_total' => Experience::query()->count(),
            'educations_total' => Education::query()->count(),
            'achievements_total' => Achievement::query()->count(),
            'social_links_total' => SocialLink::query()->count(),
            'messages_total' => ContactMessage::query()->count(),
            'messages_unread' => ContactMessage::query()->unread()->count(),
        ];

        $recentMessages = ContactMessage::query()->latest()->limit(5)->get();
        $recentProjects = Project::query()->latest('updated_at')->limit(5)->get();
        $profile = Profile::query()->first();
        $settings = WebsiteSetting::query()->first();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentMessages' => $recentMessages,
            'recentProjects' => $recentProjects,
            'profile' => $profile,
            'settings' => $settings,
        ]);
    }
}
