<?php

namespace Database\Seeders;

/**
 * Electrical, Civil and Mechanical Engineering (added December 2026):
 * 8 topics each, 100+ questions per topic (data/{slug}-topics-mcqs.csv).
 */
class EngineeringSeeder extends TopicBankSeeder
{
    public const CATEGORIES = [
        'electrical-engineering' => [
            'name' => 'Electrical Engineering', 'icon' => 'Plug', 'color' => 'amber',
            'description' => 'Electrical Engineering MCQs with worked answers for FPSC, PPSC, WAPDA, NTS and lecturer tests: DC and AC circuits, machines, power systems, electronics, digital logic, measurements and control.',
            'topics' => ['DC Circuits & Fundamentals', 'AC Circuits', 'Electrical Machines', 'Power Systems', 'Electronic Devices & Circuits', 'Digital Electronics', 'Measurements & Instrumentation', 'Control Systems'],
        ],
        'civil-engineering' => [
            'name' => 'Civil Engineering', 'icon' => 'Construction', 'color' => 'orange',
            'description' => 'Civil Engineering MCQs with worked answers for FPSC, PPSC, NHA, WAPDA and lecturer tests: materials, surveying, strength of materials, structures, soil mechanics, hydraulics, highways and environmental engineering.',
            'topics' => ['Building Materials & Construction', 'Surveying', 'Strength of Materials', 'Structural Analysis & Design', 'Soil Mechanics & Foundations', 'Fluid Mechanics & Hydraulics', 'Transportation & Highway Engineering', 'Environmental & Water Supply Engineering'],
        ],
        'mechanical-engineering' => [
            'name' => 'Mechanical Engineering', 'icon' => 'Cog', 'color' => 'blue',
            'description' => 'Mechanical Engineering MCQs with worked answers for FPSC, PPSC, NTS and lecturer tests: engineering mechanics, thermodynamics, heat transfer and refrigeration, fluid machines, machine design, theory of machines, manufacturing and IC engines.',
            'topics' => ['Engineering Mechanics', 'Thermodynamics', 'Heat Transfer & Refrigeration', 'Fluid Mechanics & Machines', 'Machine Design & Materials', 'Theory of Machines', 'Manufacturing Processes', 'IC Engines & Power Plants'],
        ],
    ];
}
