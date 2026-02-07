<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Profile
        Profile::create([
            'name' => 'Your Name',
            'title' => 'Full Stack Developer',
            'subtitle' => 'Membangun solusi digital yang kreatif dan inovatif',
            'bio' => 'Saya adalah seorang developer yang bersemangat dalam membangun aplikasi web yang modern dan user-friendly. Dengan pengalaman dalam berbagai teknologi, saya selalu berusaha untuk menghadirkan solusi terbaik.',
            'bio_en' => 'I am a passionate developer who loves building modern and user-friendly web applications. With experience in various technologies, I always strive to deliver the best solutions.',
            'email' => 'hello@example.com',
            'phone' => '+62 812 3456 7890',
            'location' => 'Jakarta, Indonesia',
            'github_url' => 'https://github.com',
            'linkedin_url' => 'https://linkedin.com',
            'instagram_url' => 'https://instagram.com',
        ]);

        // Create Sample Projects
        $projects = [
            [
                'title' => 'E-Commerce Platform',
                'title_en' => 'E-Commerce Platform',
                'description' => 'Platform e-commerce modern dengan fitur cart, payment gateway, dan dashboard admin yang lengkap.',
                'description_en' => 'Modern e-commerce platform with cart, payment gateway, and comprehensive admin dashboard.',
                'category' => 'Web',
                'technologies' => ['Laravel', 'Vue.js', 'Tailwind CSS', 'MySQL'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Task Management App',
                'title_en' => 'Task Management App',
                'description' => 'Aplikasi manajemen tugas dengan fitur drag-and-drop, kolaborasi tim, dan notifikasi real-time.',
                'description_en' => 'Task management app with drag-and-drop, team collaboration, and real-time notifications.',
                'category' => 'Web',
                'technologies' => ['React', 'Node.js', 'Socket.io', 'MongoDB'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Portfolio Website',
                'title_en' => 'Portfolio Website',
                'description' => 'Website portfolio dinamis dengan CMS untuk mengelola konten dan blog.',
                'description_en' => 'Dynamic portfolio website with CMS to manage content and blog.',
                'category' => 'Web',
                'technologies' => ['Laravel', 'Tailwind CSS', 'Alpine.js'],
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        // Create Skills
        $skills = [
            // Frontend
            ['name' => 'HTML/CSS', 'category' => 'Frontend', 'proficiency' => 95, 'order' => 1],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'proficiency' => 90, 'order' => 2],
            ['name' => 'Vue.js', 'category' => 'Frontend', 'proficiency' => 85, 'order' => 3],
            ['name' => 'React', 'category' => 'Frontend', 'proficiency' => 80, 'order' => 4],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'proficiency' => 90, 'order' => 5],
            // Backend
            ['name' => 'PHP', 'category' => 'Backend', 'proficiency' => 90, 'order' => 1],
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 92, 'order' => 2],
            ['name' => 'Node.js', 'category' => 'Backend', 'proficiency' => 75, 'order' => 3],
            ['name' => 'MySQL', 'category' => 'Backend', 'proficiency' => 85, 'order' => 4],
            // Tools
            ['name' => 'Git', 'category' => 'Tools', 'proficiency' => 88, 'order' => 1],
            ['name' => 'Docker', 'category' => 'Tools', 'proficiency' => 70, 'order' => 2],
            ['name' => 'VS Code', 'category' => 'Tools', 'proficiency' => 95, 'order' => 3],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // Create Experiences
        Experience::create([
            'title' => 'Full Stack Developer',
            'title_en' => 'Full Stack Developer',
            'company' => 'Tech Company',
            'location' => 'Jakarta',
            'type' => 'work',
            'description' => 'Mengembangkan aplikasi web menggunakan Laravel dan Vue.js. Mengelola infrastruktur cloud dan CI/CD.',
            'description_en' => 'Developing web applications using Laravel and Vue.js. Managing cloud infrastructure and CI/CD.',
            'start_date' => '2022-01-01',
            'is_current' => true,
            'is_active' => true,
        ]);

        Experience::create([
            'title' => 'Junior Developer',
            'title_en' => 'Junior Developer',
            'company' => 'Startup Indonesia',
            'location' => 'Bandung',
            'type' => 'work',
            'description' => 'Membantu dalam pengembangan fitur backend dan integrasi API.',
            'description_en' => 'Assisted in backend feature development and API integration.',
            'start_date' => '2020-06-01',
            'end_date' => '2021-12-31',
            'is_current' => false,
            'is_active' => true,
        ]);

        Experience::create([
            'title' => 'S1 Teknik Informatika',
            'title_en' => 'Bachelor of Computer Science',
            'company' => 'Universitas Indonesia',
            'location' => 'Depok',
            'type' => 'education',
            'description' => 'Lulus dengan predikat Cum Laude. Fokus pada pengembangan web dan machine learning.',
            'description_en' => 'Graduated with Cum Laude. Focused on web development and machine learning.',
            'start_date' => '2016-08-01',
            'end_date' => '2020-05-01',
            'is_current' => false,
            'is_active' => true,
        ]);
    }
}
