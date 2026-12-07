<?php

use App\Models\Exam;
use App\Models\JobPosting;
use Illuminate\Database\Migrations\Migration;

/**
 * Open job advertisements found on 7 December 2026 (deadlines 9–19 December 2026).
 * Each one links to the official portal; candidates should confirm details in the advertisement.
 * Postings close automatically after their last date. Skips any slug that already exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Exam::query()->exists()) {
            return; // fresh install before seeding
        }
        $exam = fn (string $slug) => Exam::where('slug', $slug)->value('id');

        $jobs = [
            [
                'slug' => 'fpsc-consolidated-advertisement-4b-2026-balochistan-quota',
                'title' => 'Consolidated Advertisement No. 4-B/2026 (BS-16 posts, Balochistan quota)',
                'organization' => 'Federal Public Service Commission (FPSC)',
                'exam' => 'government-jobs', 'testing_agency' => 'FPSC', 'posts' => 214, 'pay_scale' => 'BS-16',
                'qualification' => 'As specified for each post in the advertisement',
                'location' => 'Federal government posts; candidates with Balochistan domicile',
                'posted_on' => '2026-11-30', 'last_date' => '2026-12-14',
                'apply_url' => 'https://www.fpsc.gov.pk',
                'description' => "FPSC has advertised 214 permanent BS-16 posts in federal ministries and departments, reserved for candidates with a Balochistan domicile. Applications are online only at fpsc.gov.pk.\n\nCheck the post-wise qualification, age limit and experience in the official advertisement before applying.",
            ],
            [
                'slug' => 'police-communication-officer-punjab-safe-cities-authority-dec-2026',
                'title' => 'Police Communication Officer (PCO)',
                'organization' => 'Punjab Safe Cities Authority (PSCA)',
                'exam' => 'police-tests', 'testing_agency' => 'NTS', 'posts' => 294, 'pay_scale' => 'PKR 85,000 per month (starting)',
                'qualification' => '16 years of IT-related education (e.g. BCS, BS IT, BS Telecom, MCS, MSc IT)',
                'location' => 'Punjab (Punjab domicile required)',
                'posted_on' => '2026-12-01', 'last_date' => '2026-12-15',
                'apply_url' => 'https://www.nts.org.pk',
                'advertisement_url' => 'https://nts.org.pk/Test&Products/Announced/11_26/PSCA_Dec2026_Online/PSCA_2026_Adv.pdf',
                'description' => "PSCA is hiring 294 Police Communication Officers on contract, with a starting salary of PKR 85,000 per month plus benefits such as health insurance. Selection is through an NTS test followed by an interview for shortlisted candidates.\n\nThe age limit in PSCA's previous round was 25 years for men and 28 for women; confirm the current limit in the NTS advertisement.",
            ],
            [
                'slug' => 'clinical-quality-control-officer-hsiu-punjab-health-dec-2026',
                'title' => 'Clinical Quality Control Officer, Dental, Pharmacy and Coordinator posts (HSIU)',
                'organization' => 'Health & Population Department, Punjab – Healthcare Services Implementation Unit',
                'exam' => 'medical-tests', 'testing_agency' => 'NTS', 'posts' => 150,
                'qualification' => 'MBBS/BDS (PMDC) or Pharm-D (Punjab Pharmacy Council) with 1 year experience; BA/BSc/B.Com for coordinator posts',
                'age_limit' => '23–35 years (clinical posts)',
                'location' => 'Punjab',
                'posted_on' => '2026-11-23', 'last_date' => '2026-12-09',
                'apply_url' => 'https://www.nts.org.pk',
                'description' => "150 posts, including 120 Clinical Quality Control Officers. Apply online through NTS, then courier the printed form so that it reaches NTS by the last date. Candidates need at least 50% marks in the NTS test.",
            ],
            [
                'slug' => 'management-trainee-officer-quaid-e-azam-thermal-power-dec-2026',
                'title' => 'Management Trainee Officer (Electrical / Mechanical)',
                'organization' => 'Quaid-e-Azam Thermal Power (Pvt.) Ltd (QATPL), Government of Punjab',
                'exam' => 'engineering-tests', 'testing_agency' => 'NTS', 'posts' => 3,
                'qualification' => 'Engineering degree in Electrical (2 posts) or Mechanical (1 post) engineering',
                'location' => 'Punjab',
                'posted_on' => '2026-12-06', 'last_date' => '2026-12-18',
                'apply_url' => 'https://www.nts.org.pk',
                'description' => "QATPL, the Punjab government company that runs the Bhikki power plant, is recruiting Management Trainee Officers through NTS: 2 Electrical and 1 Mechanical. Confirm eligibility and the age limit in the advertisement.",
            ],
            [
                'slug' => 'deputy-director-nimar-digital-communication-ministry-of-information-dec-2026',
                'title' => 'Deputy Director (Network & Security / Data Science) – NIMAR project',
                'organization' => 'Ministry of Information & Broadcasting – Digital Communication Department',
                'exam' => 'it-tests', 'testing_agency' => 'NTS', 'posts' => 3, 'pay_scale' => 'PPS-08',
                'qualification' => 'Relevant IT, networking/security or data science qualification and experience as per advertisement',
                'location' => 'Islamabad',
                'posted_on' => '2026-11-30', 'last_date' => '2026-12-14',
                'apply_url' => 'https://www.nts.org.pk',
                'description' => "Contract posts under the PSDP project NIMAR: 2 Deputy Directors (Network and Security) and 1 Deputy Director (Data Science), PPS-08. Apply online through NTS. Government employees should apply through proper channel. The department may change the number of posts.",
            ],
            [
                'slug' => 'court-staff-district-sessions-judge-naushahro-feroze-dec-2026',
                'title' => 'Various court staff posts',
                'organization' => 'District & Sessions Judge, Naushahro Feroze (Sindh)',
                'exam' => 'government-jobs', 'testing_agency' => 'NTS',
                'qualification' => 'As specified for each post in the advertisement',
                'location' => 'Naushahro Feroze, Sindh (district domicile usually required)',
                'posted_on' => '2026-12-05', 'last_date' => '2026-12-19',
                'apply_url' => 'https://www.nts.org.pk',
                'description' => "The office of the District & Sessions Judge, Naushahro Feroze, is recruiting for court posts through NTS. See the NTS advertisement for the list of posts, qualifications and domicile conditions.",
            ],
            [
                'slug' => 'biomedical-equipment-resource-centre-punjab-health-dec-2026',
                'title' => 'Posts at the Biomedical Equipment Resource Centre (BERC)',
                'organization' => 'Health & Population Department, Punjab – BERC',
                'exam' => 'engineering-tests', 'testing_agency' => 'NTS',
                'qualification' => 'As specified for each post in the advertisement (biomedical/engineering and support posts)',
                'location' => 'Punjab',
                'posted_on' => '2026-12-04', 'last_date' => '2026-12-18',
                'apply_url' => 'https://www.nts.org.pk',
                'description' => "The Punjab Health & Population Department is recruiting for its Biomedical Equipment Resource Centre through NTS. Check the post list, qualifications and age limits in the NTS advertisement.",
            ],
            [
                'slug' => 'relationship-manager-national-bank-of-pakistan-dec-2026',
                'title' => 'Senior Relationship Manager (OG-II) and Relationship Manager (OG-III)',
                'organization' => 'National Bank of Pakistan (NBP)',
                'exam' => 'banking-tests', 'pay_scale' => 'OG-II / OG-III',
                'qualification' => 'Graduate/Master\'s degree with relevant banking or sales experience as per advertisement',
                'location' => 'Various cities',
                'posted_on' => '2026-11-27', 'last_date' => '2026-12-11',
                'apply_url' => 'https://www.nbp.com.pk',
                'description' => "NBP is hiring Senior Relationship Managers and Relationship Managers. Apply through the careers section of the NBP website and confirm the eligibility and experience requirements there.",
            ],
        ];

        foreach ($jobs as $job) {
            if (JobPosting::where('slug', $job['slug'])->exists()) {
                continue;
            }
            $job['exam_id'] = $exam($job['exam']);
            unset($job['exam']);
            JobPosting::create($job + ['status' => 'Open']);
        }
    }

    public function down(): void
    {
        // Admins manage postings from the admin panel; nothing is removed automatically.
    }
};
