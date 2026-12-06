<?php

namespace Database\Seeders;

/**
 * Software Engineering, Agriculture and Physical Education (added December 2026):
 * 8 topics each, 100+ questions per topic (data/{slug}-topics-mcqs.csv).
 */
class SpecialistSubjectsSeeder extends TopicBankSeeder
{
    public const CATEGORIES = [
        'software-engineering' => [
            'name' => 'Software Engineering', 'icon' => 'Code', 'color' => 'violet',
            'description' => 'Software Engineering MCQs for FPSC, PPSC, NTS and lecturer tests: SDLC, process models and Agile, requirements, design and UML, OOP, data structures and algorithms, testing and project management.',
            'topics' => ['Software Engineering Fundamentals', 'Process Models & Agile', 'Requirements Engineering', 'Software Design & UML', 'OOP & Programming Concepts', 'Data Structures & Algorithms', 'Software Testing & Quality', 'Project Management & Maintenance'],
        ],
        'agriculture' => [
            'name' => 'Agriculture', 'icon' => 'Sprout', 'color' => 'emerald',
            'description' => 'Agriculture MCQs for PPSC, FPSC, agriculture officer and lecturer tests: crops of Pakistan, soil and fertilizers, plant breeding, horticulture, plant protection, irrigation, livestock and agricultural economics.',
            'topics' => ['Agronomy & Crops of Pakistan', 'Soil Science & Fertilizers', 'Plant Breeding & Genetics', 'Horticulture', 'Plant Protection', 'Irrigation & Water Management', 'Livestock & Poultry', 'Agricultural Economics & Extension'],
        ],
        'physical-education' => [
            'name' => 'Physical Education', 'icon' => 'Dumbbell', 'color' => 'orange',
            'description' => 'Physical Education MCQs for PPSC, FPSC and PET/lecturer tests: history of PE, Olympics, sports in Pakistan, rules of games, anatomy and exercise physiology, fitness, injuries and sports psychology.',
            'topics' => ['Foundations & History of PE', 'Olympics & International Games', 'Sports in Pakistan', 'Rules of Games & Sports', 'Anatomy, Physiology & Exercise', 'Health, Fitness & Nutrition', 'Sports Injuries & First Aid', 'Sports Psychology, Training & Coaching'],
        ],
    ];
}
