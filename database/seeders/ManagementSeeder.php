<?php

namespace Database\Seeders;

/**
 * Finance, HRM, Marketing, Accounting and Auditing (added December 2026):
 * 8 topics each, 100+ questions per topic (data/{slug}-topics-mcqs.csv).
 */
class ManagementSeeder extends TopicBankSeeder
{
    public const CATEGORIES = [
        'finance' => [
            'name' => 'Finance', 'icon' => 'Wallet', 'color' => 'emerald',
            'description' => 'Finance MCQs for banking, FPSC, PPSC and MBA tests: time value of money, financial statements, ratios, capital budgeting, cost of capital, working capital, markets and Islamic finance.',
            'topics' => ['Basics of Finance', 'Time Value of Money', 'Financial Statements & Ratio Analysis', 'Capital Budgeting', 'Cost of Capital & Capital Structure', 'Working Capital Management', 'Financial Markets & Institutions', 'Islamic Banking & Finance'],
        ],
        'hrm' => [
            'name' => 'Human Resource Management', 'icon' => 'Briefcase', 'color' => 'blue',
            'description' => 'HRM MCQs for FPSC, PPSC, NTS and MBA tests: HR planning, recruitment, training, performance appraisal, compensation, employee relations, labour laws and organisational behaviour.',
            'topics' => ['Introduction to HRM', 'HR Planning & Job Analysis', 'Recruitment & Selection', 'Training & Development', 'Performance Appraisal', 'Compensation & Benefits', 'Employee Relations & Labour Laws', 'Organisational Behaviour & Leadership'],
        ],
        'marketing' => [
            'name' => 'Marketing', 'icon' => 'Megaphone', 'color' => 'rose',
            'description' => 'Marketing MCQs for FPSC, PPSC, NTS and MBA tests: marketing concepts, consumer behaviour, segmentation, product, pricing, distribution, promotion and digital marketing.',
            'topics' => ['Marketing Concepts & Environment', 'Consumer Behaviour', 'Segmentation, Targeting & Positioning', 'Product & Brand Management', 'Pricing Strategies', 'Distribution & Supply Chain', 'Promotion & Advertising', 'Digital & Services Marketing'],
        ],
        'accounting' => [
            'name' => 'Accounting', 'icon' => 'Receipt', 'color' => 'indigo',
            'description' => 'Accounting MCQs with worked answers: principles, journal and ledger, trial balance, final accounts, depreciation, partnership and company accounts, cost and management accounting.',
            'topics' => ['Accounting Principles & Concepts', 'Journal, Ledger & Trial Balance', 'Final Accounts & Adjustments', 'Depreciation & Fixed Assets', 'Bank Reconciliation & Errors', 'Partnership & Company Accounts', 'Cost Accounting', 'Management Accounting & Budgeting'],
        ],
        'auditing' => [
            'name' => 'Auditing', 'icon' => 'FileSearch', 'color' => 'amber',
            'description' => 'Auditing MCQs for FPSC, PPSC, audit officer and CA tests: audit concepts, planning, internal control, evidence, vouching and verification, audit reports, public sector audit and ethics.',
            'topics' => ['Basics of Auditing', 'Audit Planning & Risk', 'Internal Control', 'Audit Evidence & Sampling', 'Vouching & Verification', 'Audit Reports', 'Public Sector Audit in Pakistan', 'Professional Ethics & Standards'],
        ],
    ];
}
