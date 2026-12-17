<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();
        $this->seedProfile();
        $this->seedSkills();
        $this->seedServices();
        $this->seedProjects();
        $this->seedExperiences();
        $this->seedEducations();
        $this->seedAchievements();
        $this->seedSocialLinks();
        $this->seedWebsiteSettings();
    }

    protected function seedAdminUser(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nazmussakib.dev'],
            [
                'name' => 'Nazmus Sakib',
                'password' => Hash::make('Admin@123456'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }

    protected function seedProfile(): void
    {
        $cvPath = 'cv/Nazmus_Sakib_CV.pdf';
        if (! Storage::disk('public')->exists($cvPath)) {
            Storage::disk('public')->put($cvPath, $this->buildStarterPdf());
        }

        Profile::updateOrCreate(
            ['initials' => 'NS'],
            [
                'full_name' => 'Nazmus Sakib',
                'headline' => 'Full-Stack Web Developer | Laravel & Modern Web Technologies',
                'hero_greeting' => "Hi, I'm",
                'hero_intro' => 'I build modern, scalable, and user-focused web applications by transforming ideas into practical digital solutions.',
                'typing_phrases' => [
                    'Full-Stack Web Developer',
                    'Laravel & PHP Architect',
                    'React & Next.js Builder',
                    'CSE Student & Innovator',
                ],
                'about_title' => 'Engineering thoughtful web systems from database schema to clean user interfaces.',
                'about_bio' => "I'm Nazmus Sakib, a passionate Full-Stack Web Developer and Computer Science & Engineering student at Northern University Bangladesh with hands-on experience designing and shipping production web applications.\n\nMy core focus spans robust backend engineering with Laravel and PHP, responsive component-driven interfaces with React and Next.js, and structured relational database design in MySQL. I enjoy solving real-world architectural problems, optimizing performance, and exploring how modern web technologies and AI can create practical, reliable software.",
                'about_highlights' => [
                    [
                        'title' => 'Backend Engineering',
                        'description' => 'Clean MVC architecture, REST APIs, authentication, and business logic with Laravel & PHP.',
                        'icon' => 'server',
                    ],
                    [
                        'title' => 'Modern Frontend Craft',
                        'description' => 'Responsive, accessible interfaces built with Blade, React.js, Next.js, and Tailwind CSS.',
                        'icon' => 'layout',
                    ],
                    [
                        'title' => 'Relational Data Modeling',
                        'description' => 'Normalized MySQL schemas, indexing, query optimization, and maintainable migrations.',
                        'icon' => 'database',
                    ],
                    [
                        'title' => 'AI & Modern Tech',
                        'description' => 'Integrating intelligent capabilities like Gemini Vision APIs into practical web workflows.',
                        'icon' => 'sparkles',
                    ],
                ],
                'location' => 'Dhaka, Bangladesh',
                'email' => 'contact@nazmussakib.dev',
                'phone' => null,
                'availability_status' => 'Available for Full-Stack Projects & Engineering Roles',
                'is_available' => true,
                'cv_path' => $cvPath,
                'cv_filename' => 'Nazmus_Sakib_CV.pdf',
                'years_experience' => '2+',
                'projects_completed' => '9+',
            ]
        );
    }

    protected function seedSkills(): void
    {
        $categories = [
            [
                'name' => 'Frontend',
                'slug' => 'frontend',
                'icon' => 'monitor',
                'description' => 'Building accessible, responsive, and modern interfaces.',
                'sort_order' => 1,
                'skills' => [
                    ['name' => 'HTML5', 'icon' => 'code', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'Semantic markup & accessibility'],
                    ['name' => 'CSS3', 'icon' => 'palette', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'Modern layout, Grid & Flexbox'],
                    ['name' => 'JavaScript', 'icon' => 'braces', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 4, 'summary' => 'ES6+, DOM & async workflows'],
                    ['name' => 'React.js', 'icon' => 'atom', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 3, 'summary' => 'Component-driven UI state'],
                    ['name' => 'Next.js', 'icon' => 'globe', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 3, 'summary' => 'Full-stack React & App Router'],
                    ['name' => 'Tailwind CSS', 'icon' => 'wind', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'Utility-first design systems'],
                    ['name' => 'Bootstrap', 'icon' => 'grid', 'proficiency_level' => 'Proficient', 'proficiency_tier' => 3, 'summary' => 'Rapid responsive UI layouts'],
                ],
            ],
            [
                'name' => 'Backend',
                'slug' => 'backend',
                'icon' => 'server',
                'description' => 'Scalable server-side architecture, APIs, and business logic.',
                'sort_order' => 2,
                'skills' => [
                    ['name' => 'PHP', 'icon' => 'terminal', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'Modern OOP & server scripting'],
                    ['name' => 'Laravel', 'icon' => 'layers', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'MVC, Eloquent, auth & queues'],
                    ['name' => 'REST API Development', 'icon' => 'webhook', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 4, 'summary' => 'Versioned endpoints & validation'],
                    ['name' => 'Node.js', 'icon' => 'cpu', 'proficiency_level' => 'Proficient', 'proficiency_tier' => 3, 'summary' => 'Runtime tooling & API services'],
                ],
            ],
            [
                'name' => 'Database',
                'slug' => 'database',
                'icon' => 'database',
                'description' => 'Structured data modeling, performance, and integrity.',
                'sort_order' => 3,
                'skills' => [
                    ['name' => 'MySQL', 'icon' => 'database', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'Queries, joins & indexing'],
                    ['name' => 'Database Design', 'icon' => 'git-fork', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 4, 'summary' => 'Normalization & ER modeling'],
                ],
            ],
            [
                'name' => 'Tools',
                'slug' => 'tools',
                'icon' => 'wrench',
                'description' => 'Version control, API testing, and design collaboration.',
                'sort_order' => 4,
                'skills' => [
                    ['name' => 'Git', 'icon' => 'git-branch', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 4, 'summary' => 'Branching & release workflows'],
                    ['name' => 'GitHub', 'icon' => 'github', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 4, 'summary' => 'Collaboration & code reviews'],
                    ['name' => 'VS Code', 'icon' => 'file-code', 'proficiency_level' => 'Core', 'proficiency_tier' => 4, 'summary' => 'Debugging & workspace tooling'],
                    ['name' => 'Postman', 'icon' => 'send', 'proficiency_level' => 'Advanced', 'proficiency_tier' => 3, 'summary' => 'API contract & payload testing'],
                    ['name' => 'Figma', 'icon' => 'pen-tool', 'proficiency_level' => 'Proficient', 'proficiency_tier' => 3, 'summary' => 'UI wireframes & design handoff'],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $skills = $categoryData['skills'];
            unset($categoryData['skills']);

            $category = SkillCategory::updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData + ['is_active' => true]
            );

            foreach ($skills as $index => $skillData) {
                Skill::updateOrCreate(
                    [
                        'skill_category_id' => $category->id,
                        'name' => $skillData['name'],
                    ],
                    $skillData + [
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }

    protected function seedServices(): void
    {
        $services = [
            [
                'title' => 'Full-Stack Web Development',
                'slug' => 'full-stack-web-development',
                'icon' => 'layers',
                'short_description' => 'End-to-end web application development combining resilient server-side engineering with clean, responsive user experiences.',
                'deliverables' => ['Architecture & system planning', 'Frontend + Backend integration', 'Production deployment readiness'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Laravel Application Development',
                'slug' => 'laravel-application-development',
                'icon' => 'code-2',
                'short_description' => 'Custom Laravel platforms built from the ground up with clean MVC architecture, custom admin dashboards, and strict security.',
                'deliverables' => ['Custom auth & role middleware', 'Eloquent modeling & validation', 'Maintainable service layers'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Frontend Development',
                'slug' => 'frontend-development',
                'icon' => 'layout',
                'short_description' => 'Modern, accessible, mobile-first interfaces crafted with Blade, React.js, Next.js, and Tailwind CSS.',
                'deliverables' => ['Responsive component systems', 'Accessible UI interactions', 'Performance-tuned assets'],
                'sort_order' => 3,
            ],
            [
                'title' => 'REST API Development',
                'slug' => 'rest-api-development',
                'icon' => 'webhook',
                'short_description' => 'Well-structured, documented RESTful APIs designed for web clients, mobile apps, and third-party integrations.',
                'deliverables' => ['Request validation & resource schemas', 'Token & session security', 'Third-party & AI API integration'],
                'sort_order' => 4,
            ],
            [
                'title' => 'Database Design & Management',
                'slug' => 'database-design-management',
                'icon' => 'database',
                'short_description' => 'Normalized MySQL relational schemas, efficient indexing, and clean migration pipelines built for data integrity at scale.',
                'deliverables' => ['Normalized schema architecture', 'Foreign key & index strategy', 'Query optimization & seeding'],
                'sort_order' => 5,
            ],
            [
                'title' => 'Website Maintenance & Optimization',
                'slug' => 'website-maintenance-optimization',
                'icon' => 'gauge',
                'short_description' => 'Ongoing technical audits, security hardening, Core Web Vitals tuning, and SEO improvements for live web applications.',
                'deliverables' => ['Technical SEO & metadata tuning', 'Security header & input hardening', 'Bug fixes & performance profiling'],
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service + ['is_active' => true]
            );
        }
    }

    protected function seedProjects(): void
    {
        $projects = [
            [
                'title' => 'Twin Campus',
                'slug' => 'twin-campus',
                'tagline' => 'Comprehensive University Management Platform',
                'description' => 'A full-featured university management platform built to streamline academic operations, student and faculty workflows, campus resources, and administrative coordination in a unified system.',
                'client_or_role' => 'Lead Full-Stack Developer',
                'category' => 'Featured Platform',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'Blade', 'Tailwind CSS'],
                'highlights' => [
                    'Normalized MySQL relational schema for academic entities',
                    'Role-aware workflows for campus administration and users',
                    'Production deployment with clean MVC architecture',
                ],
                'github_url' => 'https://github.com/NazmusSakib2036/Twin_Campus',
                'live_url' => 'https://twin-campus.fabcodelabs.com/',
                'completed_year' => '2025',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Padma TV',
                'slug' => 'padma-tv',
                'tagline' => 'News & Digital Media Management Platform',
                'description' => 'A structured news publishing and media management platform supporting editorial workflows, categorized articles, breaking news prioritization, and fast content delivery.',
                'client_or_role' => 'Full-Stack Developer',
                'category' => 'Media Platform',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'JavaScript'],
                'highlights' => [
                    'Editorial content publishing and category management',
                    'Media asset organization and dynamic frontpage sections',
                    'Database-backed search and SEO-friendly article routing',
                ],
                'github_url' => null,
                'live_url' => null,
                'completed_year' => '2025',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Photo Hunt AI Vision',
                'slug' => 'photo-hunt-ai-vision',
                'tagline' => 'AI-Powered Image Exploration Application',
                'description' => 'An intelligent image exploration web application powered by Google Gemini Vision capabilities, enabling users to analyze, interpret, and discover rich visual context from uploaded imagery.',
                'client_or_role' => 'Full-Stack & AI Developer',
                'category' => 'AI Application',
                'technologies' => ['Next.js', 'JavaScript', 'MySQL', 'Google Gemini API'],
                'highlights' => [
                    'Multimodal image analysis powered by Google Gemini API',
                    'Responsive Next.js frontend with interactive exploration flow',
                    'Structured MySQL persistence for visual queries and history',
                ],
                'github_url' => null,
                'live_url' => null,
                'completed_year' => '2025',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'WebShield',
                'slug' => 'webshield',
                'tagline' => 'Website Security Configuration Auditing Application',
                'description' => 'A dedicated web security auditing tool that inspects HTTP/HTTPS headers, TLS posture, and common misconfigurations to give developers clear, actionable security diagnostics.',
                'client_or_role' => 'Creator & Backend Architect',
                'category' => 'Security Tool',
                'technologies' => ['Laravel', 'PHP', 'HTTP/HTTPS', 'Security Headers'],
                'highlights' => [
                    'Automated HTTP/HTTPS header and transport inspection',
                    'Clear diagnostic reporting for security posture checks',
                    'Built with modular Laravel services for extensible audit rules',
                ],
                'github_url' => null,
                'live_url' => null,
                'completed_year' => '2025',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Nature Fresh Agro Park',
                'slug' => 'nature-fresh-agro-park',
                'tagline' => 'Agro-Tourism & Organic Showcase Platform',
                'description' => 'Custom client web platform designed to highlight agricultural experiences, visitor information, and organic product offerings with a clean, responsive browsing experience.',
                'client_or_role' => 'Client Project',
                'category' => 'Client Project',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'],
                'highlights' => [
                    'Custom content sections managed via backend dashboard',
                    'Responsive gallery and visitor inquiry integration',
                ],
                'completed_year' => '2024',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Proyash Pet & Vet Care',
                'slug' => 'proyash-pet-vet-care',
                'tagline' => 'Veterinary Clinic & Pet Care Management System',
                'description' => 'Client web application tailored for veterinary services, pet care information, appointment inquiries, and structured service catalogs.',
                'client_or_role' => 'Client Project',
                'category' => 'Client Project',
                'technologies' => ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
                'highlights' => [
                    'Structured veterinary service showcase and inquiry flow',
                    'Clean mobile-friendly interface for pet owners',
                ],
                'completed_year' => '2024',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Radia Fashion',
                'slug' => 'radia-fashion',
                'tagline' => 'Modern Apparel & Fashion Storefront',
                'description' => 'E-commerce storefront built for Radia Fashion featuring curated product collections, category browsing, and smooth customer order workflows.',
                'client_or_role' => 'Client Project',
                'category' => 'Client Project',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap'],
                'highlights' => [
                    'Catalog management with category filtering',
                    'Responsive product showcase optimized for mobile shoppers',
                ],
                'completed_year' => '2024',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 7,
            ],
            [
                'title' => 'Rebuild BD',
                'slug' => 'rebuild-bd',
                'tagline' => 'Corporate & Construction Digital Platform',
                'description' => 'Professional corporate web presence developed for Rebuild BD to present engineering services, completed portfolios, and client consultation requests.',
                'client_or_role' => 'Client Project',
                'category' => 'Client Project',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'JavaScript'],
                'highlights' => [
                    'Clean service and project showcase architecture',
                    'Lead capture and dynamic administrative updates',
                ],
                'completed_year' => '2024',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 8,
            ],
            [
                'title' => 'Trusted Electronic BD',
                'slug' => 'trusted-electronic-bd',
                'tagline' => 'Electronics Retail & Catalog Web Platform',
                'description' => 'Full-stack electronics retail platform enabling structured product specifications, inventory organization, and customer-focused browsing.',
                'client_or_role' => 'Client Project',
                'category' => 'Client Project',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'],
                'highlights' => [
                    'Product specification modeling and search filtering',
                    'Admin-managed catalog and storefront updates',
                ],
                'completed_year' => '2025',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }
    }

    protected function seedExperiences(): void
    {
        Experience::updateOrCreate(
            ['role_title' => 'Chief Technology Officer (CTO) | Full-Stack Developer'],
            [
                'organization' => 'Technology & Digital Solutions Team',
                'organization_url' => null,
                'employment_type' => 'Technical Leadership',
                'location' => 'Dhaka, Bangladesh',
                'start_date' => '2024',
                'end_date' => '2026',
                'is_current' => true,
                'summary' => 'Leading full-stack web engineering, technical architecture decisions, and end-to-end product delivery across client and internal software platforms.',
                'responsibilities' => [
                    'Full-stack application development across Laravel, PHP, React.js, and Next.js.',
                    'Backend architecture design, RESTful API development, and MySQL database management.',
                    'Frontend implementation focused on responsive UX, accessibility, and clean design systems.',
                    'Software lifecycle optimization, code quality reviews, and production deployment reliability.',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
    }

    protected function seedEducations(): void
    {
        Education::updateOrCreate(
            [
                'degree' => 'Bachelor of Science in Computer Science & Engineering',
                'institution' => 'Northern University Bangladesh',
            ],
            [
                'location' => 'Dhaka, Bangladesh',
                'start_year' => '2024',
                'end_year' => 'Present',
                'is_current' => true,
                'cgpa' => '3.50 / 4.00',
                'description' => 'Pursuing undergraduate studies in Computer Science & Engineering with a strong focus on software engineering, database management systems, algorithms, and modern web architecture.',
                'coursework' => [
                    'Data Structures & Algorithms',
                    'Database Management Systems',
                    'Object-Oriented Programming',
                    'Software Engineering',
                    'Computer Networks & Web Technologies',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
    }

    protected function seedAchievements(): void
    {
        $achievements = [
            [
                'title' => 'Campus Tech & Leadership Involvement',
                'category' => 'University Leadership',
                'issuer_or_org' => 'Northern University Bangladesh',
                'date_label' => '2024 – Present',
                'description' => 'Actively collaborating with student peers on technical initiatives, software project mentoring, and campus technology solutions.',
                'icon' => 'users',
                'sort_order' => 1,
            ],
            [
                'title' => 'Full-Stack Production Systems Delivery',
                'category' => 'Professional Achievements',
                'issuer_or_org' => 'Client & Product Engineering',
                'date_label' => '2024 – 2026',
                'description' => 'Architected and delivered multiple real-world web platforms spanning university management, media publishing, security auditing, and e-commerce.',
                'icon' => 'trophy',
                'sort_order' => 2,
            ],
            [
                'title' => 'AI & Security Tooling Exploration',
                'category' => 'Technical Activities',
                'issuer_or_org' => 'Independent R&D',
                'date_label' => '2025',
                'description' => 'Built specialized software applications including Photo Hunt AI Vision (Gemini API) and WebShield for HTTP/HTTPS configuration auditing.',
                'icon' => 'cpu',
                'sort_order' => 3,
            ],
            [
                'title' => 'Technical Writing & Open Knowledge Sharing',
                'category' => 'Developer Communities',
                'issuer_or_org' => 'DEV Community & Medium',
                'date_label' => 'Ongoing',
                'description' => 'Engaging with developer communities and sharing insights on Laravel, full-stack engineering, and practical software craftsmanship.',
                'icon' => 'book-open',
                'sort_order' => 4,
            ],
            [
                'title' => 'Modern Web & Laravel Engineering Practice',
                'category' => 'Certifications',
                'issuer_or_org' => 'Continuous Professional Learning',
                'date_label' => '2024 – 2025',
                'description' => 'Structured mastery in PHP/Laravel MVC architecture, MySQL database design, and modern JavaScript frameworks.',
                'icon' => 'award',
                'sort_order' => 5,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['title' => $achievement['title']],
                $achievement + ['is_active' => true]
            );
        }
    }

    protected function seedSocialLinks(): void
    {
        $links = [
            [
                'platform' => 'GitHub',
                'label' => 'GitHub',
                'url' => 'https://github.com/NazmusSakib2036',
                'icon' => 'github',
                'show_in_hero' => true,
                'show_in_footer' => true,
                'sort_order' => 1,
            ],
            [
                'platform' => 'LinkedIn',
                'label' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/in/nazmus-sakib-303345241/',
                'icon' => 'linkedin',
                'show_in_hero' => true,
                'show_in_footer' => true,
                'sort_order' => 2,
            ],
            [
                'platform' => 'Facebook',
                'label' => 'Facebook',
                'url' => 'https://www.facebook.com/Nazmus.Sakib.41240102036/',
                'icon' => 'facebook',
                'show_in_hero' => false,
                'show_in_footer' => true,
                'sort_order' => 3,
            ],
            [
                'platform' => 'Instagram',
                'label' => 'Instagram',
                'url' => 'https://www.instagram.com/nazmussakib2036/',
                'icon' => 'instagram',
                'show_in_hero' => false,
                'show_in_footer' => true,
                'sort_order' => 4,
            ],
            [
                'platform' => 'Medium',
                'label' => 'Medium',
                'url' => 'https://medium.com/@nazmussakib_2036',
                'icon' => 'book-open',
                'show_in_hero' => false,
                'show_in_footer' => true,
                'sort_order' => 5,
            ],
            [
                'platform' => 'DEV',
                'label' => 'DEV Community',
                'url' => 'https://dev.to/nazmus_sakib_2036',
                'icon' => 'terminal',
                'show_in_hero' => false,
                'show_in_footer' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($links as $link) {
            SocialLink::updateOrCreate(
                ['platform' => $link['platform']],
                $link + ['is_active' => true]
            );
        }
    }

    protected function seedWebsiteSettings(): void
    {
        WebsiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_title' => 'Nazmus Sakib — Full-Stack Web Developer',
                'site_tagline' => 'Laravel & Modern Web Technologies',
                'meta_description' => 'Personal portfolio of Nazmus Sakib, a Full-Stack Web Developer and Computer Science & Engineering student specializing in Laravel, PHP, React, Next.js, and MySQL.',
                'meta_keywords' => 'Nazmus Sakib, Full-Stack Web Developer, Laravel Developer, PHP, Next.js, React, MySQL, Bangladesh',
                'og_title' => 'Nazmus Sakib — Full-Stack Web Developer | Laravel & Modern Web Technologies',
                'og_description' => 'I build modern, scalable, and user-focused web applications by transforming ideas into practical digital solutions.',
                'canonical_url' => null,
                'robots_index' => true,
                'default_theme' => 'dark',
                'allow_theme_toggle' => true,
                'contact_notification_email' => 'admin@nazmussakib.dev',
                'email_notifications_enabled' => true,
                'footer_text' => 'Designed & engineered by Nazmus Sakib.',
                'google_analytics_id' => null,
            ]
        );
    }

    protected function buildStarterPdf(): string
    {
        $lines = [
            'NAZMUS SAKIB',
            'Full-Stack Web Developer | Laravel & Modern Web Technologies',
            'Northern University Bangladesh - B.Sc. in Computer Science & Engineering (2024 - Present, CGPA: 3.50 / 4.00)',
            '',
            'PROFILE',
            'Passionate Full-Stack Web Developer building modern, scalable, and user-focused web applications',
            'using Laravel, PHP, React.js, Next.js, Tailwind CSS, and MySQL.',
            '',
            'EXPERIENCE',
            'Chief Technology Officer (CTO) | Full-Stack Developer (2024 - 2026)',
            '- Full-stack application development, backend architecture, database design, and optimization.',
            '',
            'FEATURED PROJECTS',
            '- Twin Campus: University management platform (Laravel, PHP, MySQL)',
            '- Padma TV: News and media management platform (Laravel, PHP, MySQL)',
            '- Photo Hunt AI Vision: AI-powered image exploration app (Next.js, MySQL, Gemini API)',
            '- WebShield: Website security configuration auditing tool (Laravel, PHP, HTTP/HTTPS)',
            '',
            'LINKS',
            'GitHub: https://github.com/NazmusSakib2036',
            'LinkedIn: https://www.linkedin.com/in/nazmus-sakib-303345241/',
        ];

        $stream = "BT\n/F1 11 Tf\n50 760 Td\n16 TL\n";
        foreach ($lines as $i => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            if ($i === 0) {
                $stream .= "({$escaped}) Tj\n";
            } else {
                $stream .= "T* ({$escaped}) Tj\n";
            }
        }
        $stream .= "ET\n";

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n{$stream}endstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
