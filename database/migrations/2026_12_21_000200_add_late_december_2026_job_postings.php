<?php

use App\Models\Exam;
use App\Models\JobPosting;
use Illuminate\Database\Migrations\Migration;

/**
 * Open job advertisements found on 21 December 2026 (deadlines 30 December 2026 to 8 January 2027).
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
                'slug' => 'ppsc-advertisement-14-2026-266-posts',
                'title' => 'Advertisement No. 14/2026 (266 posts, BS-11 to BS-18)',
                'organization' => 'Punjab Public Service Commission (PPSC)',
                'exam' => 'government-jobs', 'testing_agency' => 'PPSC', 'posts' => 266, 'pay_scale' => 'BS-11 to BS-18',
                'qualification' => 'Intermediate to PhD, as specified for each post',
                'location' => 'Punjab (some clerk posts need Rawalpindi, Multan or Murree domicile)',
                'posted_on' => '2026-12-17', 'last_date' => '2027-01-01',
                'apply_url' => 'https://www.ppsc.gop.pk',
                'description' => "PPSC has advertised 266 contract posts (3 or 5 years) in 14 cases. The largest are 73 Probation and Parole Officers (BS-17, Home Department), 63 Assistant Directors Accounts / Accounts Officers (BS-17, Specialized Healthcare and Medical Education) and 76 Junior Clerks (BS-11) for the Deputy Commissioner offices in Rawalpindi, Multan and Murree.\n\nThe others include Deputy Director Statistics (BS-18) and Assistant Director Agriculture Plant Protection (BS-17), Assistants and Stenographers for the Board of Revenue and DC Multan, Civil Defence Officers (BS-16), a GIS Programmer and a Network Administrator for the Forestry and Wildlife Department.\n\nApply online only at ppsc.gop.pk. The fee is paid online (ATM, mobile banking, JazzCash, EasyPaisa and similar). Check the qualification, age limit and domicile for each post in the advertisement.",
            ],
            [
                'slug' => 'spsc-advertisement-10-2026-assistant-engineer',
                'title' => 'Assistant Engineer (BPS-17), Advertisement No. 10/2026',
                'organization' => 'Sindh Public Service Commission (SPSC)',
                'exam' => 'spsc', 'testing_agency' => 'SPSC', 'pay_scale' => 'BPS-17',
                'qualification' => 'B.E. Civil or Electrical (2nd division) with PEC registration',
                'age_limit' => '21–30 years (21–28 for College Education Works)',
                'location' => 'Sindh (Sindh domicile, urban/rural quota)',
                'posted_on' => '2026-12-11', 'last_date' => '2026-12-31',
                'apply_url' => 'https://spsc.gov.pk',
                'advertisement_url' => 'https://spsc.gov.pk/advertisement/2026/adv-10-2026.pdf',
                'description' => "SPSC is recruiting Assistant Engineers (BPS-17) through a competitive examination: Civil and Electrical posts in the Communication & Works Department and Civil posts in College Education Works.\n\nApply online through the SPSC candidate portal before 5:00 PM on the closing date. The fee is Rs 1,000, paid through a PSID. See the advertisement PDF for the number of posts in each department and the quota.",
            ],
            [
                'slug' => 'kp-police-constable-etea-dec-2026',
                'title' => 'Police Constable (BPS-07), male and female',
                'organization' => 'Khyber Pakhtunkhwa Police',
                'exam' => 'police-tests', 'testing_agency' => 'ETEA', 'pay_scale' => 'BPS-07',
                'qualification' => 'Matric',
                'age_limit' => '18–25 years',
                'location' => 'Khyber Pakhtunkhwa (apply in your own domicile district)',
                'posted_on' => '2026-12-12', 'last_date' => '2027-01-03',
                'apply_url' => 'https://www.etea.edu.pk',
                'description' => "KP Police is recruiting Constables in every district through ETEA. Candidates apply for the vacancies of their own domicile district; the number of posts has not been announced.\n\nMinimum height is 5 feet 7 inches for men and 5 feet 1 inch for women. Selection includes a physical test, a written test and an interview. Create an ETEA profile and apply online at etea.edu.pk. Check the running test, quotas and any age relaxation in the official advertisement.",
            ],
            [
                'slug' => 'walled-city-of-lahore-authority-nts-dec-2026',
                'title' => 'Assistant Director (Architect / Engineer) and Computer Operator',
                'organization' => 'Punjab Walled Cities and Heritage Areas Authority (Walled City of Lahore)',
                'exam' => 'government-jobs', 'testing_agency' => 'NTS', 'pay_scale' => 'BPS-12 / BPS-17',
                'qualification' => 'Architecture or engineering degree (Assistant Directors); as advertised for Computer Operator',
                'age_limit' => '21–28 years (Assistant Directors), 18–25 years (Computer Operator)',
                'location' => 'Lahore',
                'posted_on' => '2026-12-17', 'last_date' => '2027-01-08',
                'apply_url' => 'https://portal.nts.org.pk/Alldetail/MTAxNDQz',
                'advertisement_url' => 'https://portal.nts.org.pk/uploads/projects/1797596408_Advertisement.pdf',
                'description' => "The authority is hiring Assistant Directors (Architect and Engineer, BPS-17) and Computer Operators (BPS-12). The test is conducted by NTS, tentatively on 20 January 2027.\n\nApply online on the NTS portal. The fee is Rs 750 plus Rs 10 service charges. Check the qualification and experience for each post in the advertisement.",
            ],
            [
                'slug' => 'nimar-data-center-technician-it-nts-dec-2026',
                'title' => 'Data Center Technician (IT), PPS-5',
                'organization' => 'Ministry of Information and Broadcasting, Digital Communication Department (NIMAR)',
                'exam' => 'it-tests', 'testing_agency' => 'NTS', 'posts' => 2, 'pay_scale' => 'PPS-5',
                'qualification' => 'As specified in the advertisement (IT)',
                'age_limit' => '18–35 years',
                'posted_on' => '2026-12-17', 'last_date' => '2026-12-31',
                'apply_url' => 'https://portal.nts.org.pk/Alldetail/MTAxNDQx',
                'advertisement_url' => 'https://portal.nts.org.pk/uploads/projects/1797486246_Technicians_IT_2026.pdf',
                'description' => "The Digital Communication Department is filling two Data Center Technician (IT) posts. The screening test is conducted by NTS.\n\nApply online on the NTS portal. The fee is Rs 560 plus Rs 10 service charges.",
            ],
            [
                'slug' => 'university-of-gwadar-teaching-fellows-spring-2027',
                'title' => 'Teaching Fellows, Teaching Assistants and Visiting Teachers (Spring 2027)',
                'organization' => 'University of Gwadar',
                'exam' => 'teaching-tests',
                'qualification' => 'MPhil/MS (Teaching Fellows) or BS 16 years (Teaching Assistants, Visiting Teachers), CGPA 2.5 or above, no third division',
                'location' => 'Gwadar, Balochistan',
                'posted_on' => '2026-12-16', 'last_date' => '2026-12-30',
                'description' => "The University of Gwadar needs teaching staff for the Spring 2027 semester in Computer Science, Information Technology, Education, Management Sciences, Chemistry, Mathematics, Statistics and Commerce.\n\nSend the application and documents by email to the Registrar and a hard copy to the Office of the Registrar, Academic Block-I, University of Gwadar, as given in the advertisement. Interviews are on 4 January 2027 at the university.",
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
