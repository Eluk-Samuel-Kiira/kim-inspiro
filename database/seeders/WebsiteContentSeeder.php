<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Settings
            $settings = [
                // Hero
                ['key' => 'hero_headline',        'value' => "Because mental\nhealth matters...", 'type' => 'textarea'],
                ['key' => 'hero_subtext',         'value' => 'Kim Inspirations · Mental health & wellbeing', 'type' => 'text'],
                ['key' => 'hero_btn_primary',     'value' => 'Book Now', 'type' => 'text'],
                ['key' => 'hero_btn_secondary',   'value' => 'Our services', 'type' => 'text'],
                ['key' => 'hero_phase_1',         'value' => 'Stress scatters the mind.', 'type' => 'text'],
                ['key' => 'hero_phase_2',         'value' => 'Awareness gathers the pieces.', 'type' => 'text'],
                ['key' => 'hero_phase_3',         'value' => 'Support brings it into shape.', 'type' => 'text'],
                ['key' => 'hero_phase_4',         'value' => 'Balance: a mind at ease.', 'type' => 'text'],

                // Heartbeat panel
                ['key' => 'heartbeat_label',      'value' => 'Our heartbeat', 'type' => 'text'],
                ['key' => 'heartbeat_title',      'value' => 'Promoting mental wellbeing, inspiring healthier lives.', 'type' => 'text'],
                ['key' => 'heartbeat_description','value' => 'Kim Inspirations is a mental health and wellbeing consultancy committed to promoting emotional, psychological and social wellbeing among individuals, organisations and communities.', 'type' => 'textarea'],

                // Approach panel
                ['key' => 'approach_label',       'value' => 'Our approach', 'type' => 'text'],
                ['key' => 'approach_title',       'value' => 'Awareness. Prevention. Support. Empowerment.', 'type' => 'text'],
                ['key' => 'approach_description', 'value' => '<p>Four principles that guide every programme we design, from the first conversation to lasting resilience.</p>', 'type' => 'textarea'],

                // Services heading
                ['key' => 'services_title',       'value' => 'What we do', 'type' => 'text'],
                ['key' => 'services_hint',        'value' => 'Scroll to deal the next card', 'type' => 'text'],

                // Team heading
                ['key' => 'team_title',           'value' => 'The people behind the work', 'type' => 'text'],

                // Voices / Testimonials heading
                ['key' => 'voices_label',         'value' => 'Voices', 'type' => 'text'],
                ['key' => 'voices_title',         'value' => 'Healthier minds, in their own words.', 'type' => 'text'],
                ['key' => 'voices_caption',       'value' => 'Tap a face to hear their story', 'type' => 'text'],

                // Final CTA
                ['key' => 'cta_headline',         'value' => "Let's create healthier minds and better lives together.", 'type' => 'textarea'],
                ['key' => 'cta_highlight',        'value' => 'better lives', 'type' => 'text'],

                // Footer
                ['key' => 'footer_tagline',       'value' => 'Because Mental Health Matters.', 'type' => 'text'],

                // Contact
                ['key' => 'contact_phone',        'value' => '+256 751 805 111', 'type' => 'text'],
                ['key' => 'contact_whatsapp',     'value' => '+256 785 299 824', 'type' => 'text'],
                ['key' => 'contact_email',        'value' => 'benkconsult@gmail.com', 'type' => 'text'],

                // SEO
                ['key' => 'meta_description',     'value' => 'Kim Inspirations is a mental health and wellbeing consultancy promoting emotional, psychological and social wellbeing.', 'type' => 'textarea'],
            ];
                    
            foreach ($settings as $s) {
            SiteSetting::updateOrCreate(
                ['key' => $s['key']],
                ['value' => $s['value'], 'type' => $s['type']]
            );
        }

        // 2. Services
        Service::updateOrCreate(
            ['title' => 'Workplace mental well-being'],
            [
                'description' => 'Training and sensitisation that builds understanding across every level of your organisation.',
                'features' => null,
                'theme' => 'light',
                'order' => 1,
            ]
        );
        
        Service::updateOrCreate(
            ['title' => 'Teams facing stress and burnout'],
            [
                'description' => 'Practical tools to recognise the warning signs, and a guide to living with and managing them.',
                'features' => ['Self-assessment tools', 'A practical guide to managing stress'],
                'theme' => 'purple',
                'order' => 2,
            ]
        );

        Service::updateOrCreate(
            ['title' => 'Psychosocial support'],
            [
                'description' => 'Employee Assistance Programmes, family support, counselling, referrals and Mental Health First Aid.',
                'features' => ['EAPs and family support', 'Individual and group counselling', 'Mental Health First Aid'],
                'theme' => 'light',
                'order' => 3,
            ]
        );

        // 3. Team
        TeamMember::updateOrCreate(
            ['name' => 'Nyadoi Esther'],
            [
                'role' => 'Business Support Officer',
                'image_path' => 'assets/esther.png',
                'order' => 1,
                'is_active' => true,
            ]
        );

        TeamMember::updateOrCreate(
            ['name' => 'Ben Kigozi'],
            [
                'role' => 'Mental Health Specialist',
                'image_path' => 'assets/ben.png',
                'order' => 2,
                'is_active' => true,
            ]
        );

        // 4. Testimonials
        $testimonials = [
            ['client_name' => 'Grace A.', 'client_title' => 'HR Manager', 'quote' => 'The workplace session gave our team words for what we were feeling. People now speak up earlier and support each other better.', 'is_approved' => true],
            ['client_name' => 'Sarah N.', 'client_title' => 'Programme participant', 'quote' => 'I finally understood my stress signs. The practical tools helped me recover my focus and my evenings.', 'is_approved' => true],
            ['client_name' => 'David M.', 'client_title' => 'Team Leader', 'quote' => 'Warm, professional and practical. Our managers left with confidence to start honest conversations.', 'is_approved' => true],
            ['client_name' => 'Joan K.', 'client_title' => 'Counselling client', 'quote' => 'The counselling support made me feel heard. I felt safe, and I felt hopeful again.', 'is_approved' => true],
            ['client_name' => 'Peter O.', 'client_title' => 'Community volunteer', 'quote' => 'Mental Health First Aid training changed how we look out for one another in our community.', 'is_approved' => true],
        ];
        
        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['client_name' => $t['client_name']],
                [
                    'client_title' => $t['client_title'],
                    'quote' => $t['quote'],
                    'is_approved' => $t['is_approved']
                ]
            );
        }
    }
}