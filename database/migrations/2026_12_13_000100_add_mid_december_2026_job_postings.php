<?php

use App\Models\Exam;
use App\Models\JobPosting;
use Illuminate\Database\Migrations\Migration;

/**
 * Open job advertisements found on 13 December 2026 (deadlines 17–28 December 2026).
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
                'slug' => 'kppsc-advertisement-10-2026-176-posts',
                'title' => 'Advertisement No. 10/2026 (176 posts, BPS-15 to BPS-18)',
                'organization' => 'Khyber Pakhtunkhwa Public Service Commission (KPPSC)',
                'exam' => 'government-jobs', 'testing_agency' => 'KPPSC', 'posts' => 176, 'pay_scale' => 'BPS-15 to BPS-18',
                'qualification' => 'As specified for each post in the advertisement',
                'location' => 'Khyber Pakhtunkhwa (KP domicile required)',
                'posted_on' => '2026-11-25', 'last_date' => '2026-12-17',
                'apply_url' => 'https://www.kppsc.gov.pk',
                'description' => "KPPSC has advertised 176 posts in 25 categories. They include Sub Accountant (BPS-16, Finance), Veterinary Officer, Sub Divisional Forest Officer and Sub Divisional Wildlife Officer (BPS-17), Assistant District Attorney (BPS-17), Assistant Engineer Civil (BPS-17) and Deputy District Attorney (BPS-18).\n\nApply online at kppsc.gov.pk by 5:00 PM on the last date. The fee is Rs 500 plus service charges, paid through 1Bill. Check the post-wise qualification, age limit and quota in the official advertisement.",
            ],
            [
                'slug' => 'spsc-advertisement-09-2026',
                'title' => 'Advertisement No. 09/2026',
                'organization' => 'Sindh Public Service Commission (SPSC)',
                'exam' => 'spsc', 'testing_agency' => 'SPSC',
                'qualification' => 'As specified for each post in the advertisement',
                'location' => 'Sindh (Sindh domicile required)',
                'posted_on' => '2026-12-11', 'last_date' => '2026-12-28',
                'apply_url' => 'https://spsc.gov.pk',
                'advertisement_url' => 'https://spsc.gov.pk/advertisement/2026/adv-09-2026.pdf',
                'description' => "SPSC has published Advertisement No. 09/2026 for posts in Sindh government departments, with applications closing on 28 December 2026.\n\nSee the advertisement PDF for the list of posts, scales, qualifications and age limits. SPSC counts age on the closing date.",
            ],
            [
                'slug' => 'comsats-university-lecturer-and-other-posts-dec-2026',
                'title' => 'Lecturer (58 posts) and other faculty/staff posts',
                'organization' => 'COMSATS University Islamabad (CUI)',
                'exam' => 'teaching-tests', 'posts' => 71, 'pay_scale' => 'OG-I to OG-III',
                'qualification' => 'As listed for each post on the CUI careers portal (HEC-attested degrees)',
                'location' => 'Islamabad, Lahore, Sahiwal, Vehari, Wah, Attock and Abbottabad campuses',
                'posted_on' => '2026-12-12', 'last_date' => '2026-12-26',
                'apply_url' => 'https://careers.comsats.edu.pk',
                'description' => "COMSATS University has advertised 71 contract posts across its campuses: 58 Lecturers, 3 Medical Officers, 3 Assistant Treasurers and single posts such as Security Officer, Senior Engineer and Senior Manager IT.\n\nApply online only through careers.comsats.edu.pk; hard copies are not accepted. A fee is charged per post and campus. Check the qualification and age limit for each post on the portal.",
            ],
            [
                'slug' => 'ztbl-it-posts-linux-database-administrator-dec-2026',
                'title' => 'Linux System Administrator, Database Administrator and IT Finance Manager',
                'organization' => 'Zarai Taraqiati Bank Limited (ZTBL)',
                'exam' => 'banking-tests', 'posts' => 3, 'pay_scale' => 'VP / AVP',
                'qualification' => "Bachelor's degree (HEC-recognised) with 8–10 years' relevant experience",
                'age_limit' => '40 years (AVP posts), 50 years (VP post)',
                'location' => 'Head Office, Islamabad',
                'posted_on' => '2026-12-13', 'last_date' => '2026-12-27',
                'apply_url' => 'https://www.ztbl.com.pk',
                'description' => "ZTBL is hiring for three IT posts at its Islamabad head office: Linux System Administrator (VP-I/VP), Database Administrator for Oracle, MSSQL and MySQL (AVP-I/AVP), and IT Finance Manager (AVP-I/AVP).\n\nApplications are online only through the jobs section of the ZTBL website. Confirm the experience requirements in the detailed job descriptions there.",
            ],
            [
                'slug' => 'pspc-leadership-induction-program-batch-04-trainee-engineers',
                'title' => 'Engineering/Technical Trainee – PSPC Leadership Induction Program (Batch 04)',
                'organization' => 'Pakistan Security Printing Corporation (PSPC)',
                'exam' => 'engineering-tests', 'pay_scale' => 'Rs 45,000 stipend; Rs 90,000 after induction',
                'qualification' => '16 years of education in the listed engineering/science/design fields with at least 60% marks or CGPA 2.5/4',
                'age_limit' => 'Up to 26 years (3 years relaxation for some regions)',
                'location' => 'Karachi (all Pakistan domicile)',
                'posted_on' => '2026-12-06', 'last_date' => '2026-12-20',
                'apply_url' => 'https://www.pspc.org.pk',
                'description' => "PSPC, a subsidiary of the State Bank of Pakistan, is inducting fresh graduates as trainees under its Leadership Induction Program. Trainees get a stipend of Rs 45,000 a month and, on completing training, become Assistant Managers (Officer Grade-I).\n\nSelection includes a test, interview, group discussion, psychometric assessment and medical. Candidates still awaiting final-year results are not eligible. Apply online at pspc.org.pk.",
            ],
            [
                'slug' => 'nicvd-karachi-electrophysiology-nursing-and-technical-posts-dec-2026',
                'title' => 'Assistant Professor, Senior Registrar, Nursing Supervisor and other posts',
                'organization' => 'National Institute of Cardiovascular Diseases (NICVD), Karachi',
                'exam' => 'medical-tests', 'testing_agency' => 'NTS (Nursing Supervisor)', 'posts' => 6,
                'qualification' => 'PM&DC criteria for doctors; B.ScN, BLIS or BS Medical Technology for other posts',
                'location' => 'Karachi (Sindh domicile required)',
                'posted_on' => '2026-12-06', 'last_date' => '2026-12-20',
                'apply_url' => 'https://www.nicvd.org',
                'description' => "NICVD is filling six contract posts: Assistant Professor and Senior Registrar in Cardiac Electrophysiology, Nursing Supervisor, Librarian, Trainee Respiratory Therapist and Trainee Cathlab Technician.\n\nThe Nursing Supervisor post is applied for through NTS; the others through the careers page of the NICVD website. Check the age limit and experience for each post in the advertisement.",
            ],
            [
                'slug' => 'rescue-1122-security-supervisor-and-guard-dec-2026',
                'title' => 'Security Supervisor and Security Guard (ex-Army)',
                'organization' => 'Punjab Emergency Service (Rescue 1122)',
                'exam' => 'police-tests', 'testing_agency' => 'CTS', 'posts' => 32, 'pay_scale' => 'BPS-01 / BPS-08',
                'qualification' => 'Ex-Army personnel; Supervisor needs 10 years of armed forces security experience',
                'age_limit' => '30–50 years',
                'location' => 'Lahore',
                'posted_on' => '2026-12-03', 'last_date' => '2026-12-22',
                'apply_url' => 'https://www.ctspak.com',
                'description' => "Rescue 1122 is recruiting 2 Security Supervisors (BPS-08) and 30 Security Guards (BPS-01) for its headquarters and academy in Lahore. Only ex-Army candidates are eligible, and guards need a minimum height of 5 feet 8 inches.\n\nApply online through CTS and send the printed form to CTS Lahore so that it reaches by the last date.",
            ],
            [
                'slug' => 'punjab-wildlife-parks-eco-tourism-project-posts-dec-2026',
                'title' => 'Senior Manager Wildlife, Security Manager and IT Support Specialist',
                'organization' => 'Punjab Wildlife & Parks Department – eco-tourism project (PMU)',
                'exam' => 'government-jobs', 'posts' => 3, 'pay_scale' => 'PPS-07 / PPS-08',
                'qualification' => "16 years of education (zoology/wildlife or IT) or retired Army officer, with 3–5 years' experience",
                'age_limit' => 'Up to 40–45 years',
                'location' => 'Lahore / Changa Manga (Punjab domicile required)',
                'posted_on' => '2026-12-03', 'last_date' => '2026-12-22',
                'description' => "Three contract posts for the department's eco-tourism project at Changa Manga and the Uchali and Chashma wetlands.\n\nApplications go by registered post or courier to the Project Director, PMU, Punjab Wildlife & Parks Department, Gulberg II, Lahore, and must arrive by the last date. Hand delivery is not accepted.",
            ],
            [
                'slug' => 'central-ordnance-depot-khanewal-fireman-usm-dec-2026',
                'title' => 'Fireman and Unskilled Manual (USM)',
                'organization' => 'Central Ordnance Depot (COD), Khanewal',
                'exam' => 'government-jobs', 'posts' => 4, 'pay_scale' => 'BPS-1 / BPS-2',
                'qualification' => 'Primary; Fireman also needs a fire-fighting course',
                'age_limit' => '18–30 years',
                'location' => 'Khanewal (domicile of Multan, Khanewal, Okara, D.G. Khan, Layyah, Rajanpur or Muzaffargarh)',
                'posted_on' => '2026-12-09', 'last_date' => '2026-12-24',
                'description' => "The Central Ordnance Depot in Khanewal is hiring 1 Fireman (BPS-2) and 3 Unskilled Manual workers (BPS-1). Applications are sent by post as described in the newspaper advertisement.",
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
