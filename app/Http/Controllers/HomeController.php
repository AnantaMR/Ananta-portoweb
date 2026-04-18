<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'profile' => [
                'full_name'   => 'Ananta Mahardika Rachmat',
                'first_name'  => 'Ananta Mahardika',
                'last_name'   => 'Rachmat',
                'call_name'   => 'Ananta',
                'role'        => 'Fullstack Developer',
                'status'      => 'Fresh Graduate · Open to Opportunities',
                'tagline'     => 'I build modern web applications and AI-powered automation systems that turn complex workflows into elegant, efficient experiences.',
                'email'       => 'ananta.dika.mahardika@gmail.com',
                'location'    => 'Indonesia',
            ],

            'stats' => [
                ['value' => '1y',   'label' => 'DevOps Intern'],
                ['value' => '3+',   'label' => 'AI Projects'],
                ['value' => 'IEEE', 'label' => 'Published'],
            ],

            'skills' => [
                ['icon' => '⚙️', 'name' => 'Backend / Laravel',    'level' => 70],
                ['icon' => '🤖', 'name' => 'AI API Integration',   'level' => 60],
                ['icon' => '🔁', 'name' => 'N8N Automation',        'level' => 85],
                ['icon' => '⚡', 'name' => 'Power Automate',        'level' => 80],
                ['icon' => '🐳', 'name' => 'Docker / DevOps',       'level' => 78],
                ['icon' => '🎮', 'name' => 'Game Dev (Godot/Unity)','level' => 58],
                ['icon' => '🎨', 'name' => 'UI/UX Sense',           'level' => 85],
            ],

            'experience' => [
                [
                    'role'     => 'DevOps Intern',
                    'company'  => 'PrivyID',
                    'location' => 'Yogyakarta, Indonesia',
                    'period'   => 'Feb 2025 — Feb 2026',
                    'highlights' => [
                        'Developed a <strong>Document Generator Automation System</strong> using N8N to streamline internal HR document workflows.',
                        'Built a <strong>Questionnaire Automation System</strong> powered by OpenAI API that answers client inquiries based on the company knowledge base.',
                        'Developed an internal <strong>HRIS application</strong> using Microsoft Power Automate to digitize employee management processes.',
                    ],
                    'tools' => ['N8N', 'OpenAI API', 'Power Automate', 'Laravel', 'Docker', 'PostgreSQL'],
                ],
            ],

            'publication' => [
                'title'   => 'Evaluation of Indorelawan.org Website in User Experience Perspective using User Experience Questionnaire (UEQ)',
                'venue'   => 'IEEE',
                'topic'   => 'UI/UX Research',
                'summary' => 'A UX evaluation study using the User Experience Questionnaire (UEQ) methodology to systematically measure usability, attractiveness, and user satisfaction of a volunteer-matching platform.',
            ],

            'ai_highlight' => [
                'headline' => 'Building <span>AI-powered systems</span> with leading APIs',
                'sub'      => 'Hands-on experience integrating OpenAI API and Claude API into production workflows — from knowledge-base assistants for customer questionnaires to document automation that saves hours of manual operations work.',
                'apis'     => ['OpenAI API', 'Claude API'],
            ],

            'social' => [
                ['name' => 'LinkedIn', 'icon' => 'in', 'url' => '#'],
                ['name' => 'GitHub',   'icon' => 'gh', 'url' => '#'],
                ['name' => 'Email',    'icon' => '@',  'url' => 'mailto:ananta.dika.mahardika@gmail.com'],
            ],
        ];

        return view('home', $data);
    }
}
