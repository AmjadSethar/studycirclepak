<?php

namespace Database\Seeders;


/**
 * Physics, Chemistry, Biology, Pedagogy and Urdu (added December 2026): categories, 8 topics each,
 * and their MCQ banks (data/{slug}-topics-mcqs.csv, 100+ questions per topic). Safe to run again.
 */
class SciencesUrduSeeder extends TopicBankSeeder
{
    public const CATEGORIES = [
        'physics' => [
            'name' => 'Physics', 'icon' => 'Zap', 'color' => 'blue',
            'description' => 'Physics MCQs for FPSC, PPSC, NTS, lecturer and teacher tests: mechanics, energy, heat, waves, light, electricity and modern physics.',
            'topics' => ['Units & Measurements', 'Mechanics & Motion', 'Work, Energy & Power', 'Heat & Thermodynamics', 'Waves & Sound', 'Light & Optics', 'Electricity & Magnetism', 'Modern & Nuclear Physics'],
        ],
        'chemistry' => [
            'name' => 'Chemistry', 'icon' => 'TestTube', 'color' => 'emerald',
            'description' => 'Chemistry MCQs for competitive exams and lecturer tests: atoms, the periodic table, bonding, reactions, acids and bases, and organic chemistry.',
            'topics' => ['Atomic Structure', 'Periodic Table & Elements', 'Chemical Bonding', 'States of Matter & Solutions', 'Acids, Bases & Salts', 'Chemical Reactions & Electrochemistry', 'Organic Chemistry', 'Environmental & Industrial Chemistry'],
        ],
        'biology' => [
            'name' => 'Biology', 'icon' => 'Leaf', 'color' => 'teal',
            'description' => 'Biology MCQs for MDCAT-style revision, lecturer and teacher tests: cells, genetics, human body, plants, animals, microbes and ecology.',
            'topics' => ['Cell Biology', 'Genetics & Evolution', 'Human Body Systems', 'Plant Biology', 'Animal Kingdom & Classification', 'Microbiology & Diseases', 'Ecology & Environment', 'Biotechnology & Famous Biologists'],
        ],
        'pedagogy' => [
            'name' => 'Pedagogy', 'icon' => 'Presentation', 'color' => 'amber',
            'description' => 'Pedagogy and education MCQs for teacher recruitment (SST, EST, PST, lecturer) tests: learning theories, teaching methods, assessment and curriculum.',
            'topics' => ['Learning Theories', 'Educational Psychology', 'Teaching Methods & Strategies', 'Assessment & Evaluation', 'Curriculum Development', 'Classroom Management', 'Philosophy & Educationists', 'Education in Pakistan'],
        ],
        'urdu' => [
            'name' => 'Urdu', 'icon' => 'PenLine', 'color' => 'rose',
            'description' => 'اردو MCQs: قواعد، مترادف و متضاد، محاورات، ضرب الامثال، شعرا، نثر نگار اور اردو ادب کی تاریخ — for FPSC, PPSC and teacher tests.',
            'topics' => ['Urdu Grammar (Qawaid)', 'Synonyms & Antonyms', 'Idioms (Muhavarat)', 'Proverbs (Zarb-ul-Amsal)', 'Urdu Poets & Poetry', 'Prose & Fiction Writers', 'Famous Books & Authors', 'Urdu Literary History'],
        ],
    ];

}
