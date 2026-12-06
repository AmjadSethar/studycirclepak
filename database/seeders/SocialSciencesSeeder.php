<?php

namespace Database\Seeders;

/**
 * Economics, Political Science, Sociology, Psychology, International Relations, Statistics and English Literature
 * (added December 2026): 8 topics each, 100+ questions per topic (data/{slug}-topics-mcqs.csv).
 */
class SocialSciencesSeeder extends TopicBankSeeder
{
    public const CATEGORIES = [
        'economics' => [
            'name' => 'Economics', 'icon' => 'TrendingUp', 'color' => 'cyan',
            'description' => 'Economics MCQs for CSS, PMS, FPSC, PPSC and lecturer tests: micro and macro economics, money and banking, public finance, trade, development and Pakistan\'s economy.',
            'topics' => ['Basic Concepts & Microeconomics', 'Demand, Supply & Markets', 'Macroeconomics & National Income', 'Money, Banking & Inflation', 'Public Finance & Taxation', 'International Trade', 'Economic Development', 'Economy of Pakistan'],
        ],
        'political-science' => [
            'name' => 'Political Science', 'icon' => 'Building', 'color' => 'violet',
            'description' => 'Political Science MCQs for CSS, PMS and lecturer tests: political theory, Western and Muslim thinkers, state and government, political systems and Pakistan\'s constitutional history.',
            'topics' => ['Political Theory & Concepts', 'Western Political Thinkers', 'Muslim Political Thought', 'Forms of Government', 'State, Sovereignty & Rights', 'Political Systems of the World', 'Political Parties & Elections', 'Constitutional Development of Pakistan'],
        ],
        'sociology' => [
            'name' => 'Sociology', 'icon' => 'UsersRound', 'color' => 'orange',
            'description' => 'Sociology MCQs for CSS, PMS and lecturer tests: basic concepts, thinkers, culture, institutions, stratification, social change, research methods and Pakistani society.',
            'topics' => ['Basic Concepts of Sociology', 'Sociological Thinkers', 'Culture & Socialisation', 'Social Institutions', 'Social Stratification', 'Social Change & Social Problems', 'Research Methods in Sociology', 'Society of Pakistan'],
        ],
        'psychology' => [
            'name' => 'Psychology', 'icon' => 'Smile', 'color' => 'pink',
            'description' => 'Psychology MCQs for CSS, PMS and lecturer tests: schools of psychology, brain and behaviour, perception, learning, motivation, personality, disorders and social psychology.',
            'topics' => ['Schools & History of Psychology', 'Biological Bases of Behaviour', 'Sensation & Perception', 'Learning & Memory', 'Motivation & Emotion', 'Personality & Intelligence', 'Psychological Disorders & Therapy', 'Social & Developmental Psychology'],
        ],
        'international-relations' => [
            'name' => 'International Relations', 'icon' => 'Globe', 'color' => 'indigo',
            'description' => 'International Relations MCQs for CSS, PMS and FPSC: IR theories, diplomacy, the UN and regional organisations, world wars and the Cold War, global issues and Pakistan\'s foreign policy.',
            'topics' => ['IR Theories & Concepts', 'Diplomacy & Foreign Policy', 'United Nations & Global Organisations', 'Regional Organisations', 'World Wars & Cold War', 'Contemporary Global Issues', 'Pakistan\'s Foreign Relations', 'Treaties, Agreements & Conferences'],
        ],
        'statistics' => [
            'name' => 'Statistics', 'icon' => 'BarChart', 'color' => 'teal',
            'description' => 'Statistics MCQs with worked answers: data, averages, dispersion, probability, distributions, sampling, hypothesis testing, correlation, regression and index numbers.',
            'topics' => ['Basic Concepts & Data', 'Measures of Central Tendency', 'Measures of Dispersion', 'Probability', 'Probability Distributions', 'Sampling & Estimation', 'Hypothesis Testing', 'Correlation, Regression & Index Numbers'],
        ],
        'english-literature' => [
            'name' => 'English Literature', 'icon' => 'Library', 'color' => 'amber',
            'description' => 'English Literature MCQs for lecturer, CSS and PMS tests: poets, dramatists, novelists, Shakespeare, literary ages, terms and devices, essayists and American literature.',
            'topics' => ['Poetry & Poets', 'Drama & Dramatists', 'Novels & Novelists', 'Shakespeare', 'Literary Ages & Movements', 'Literary Terms & Devices', 'Prose & Essayists', 'American Literature'],
        ],
    ];
}
