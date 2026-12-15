@php $email = '<span class="fw-semibold text-slate-800">' . e($siteSettings->support_email ?? 'support@studycirclepak.com') . '</span>'; @endphp
@include('public.legal', [
    'legalTitle' => 'Terms of Service',
    'legalDescription' => 'The terms that govern your use of StudyCirclePak.',
    'sections' => [
        ['Acceptance of Terms', 'By creating a StudyCirclePak account or using the platform, you agree to these Terms of Service and our Privacy Policy. If you do not agree, please do not use StudyCirclePak.'],
        ['Account Responsibilities', 'You are responsible for maintaining the confidentiality of your account credentials and for all activity that occurs under your account. Notify us immediately of any unauthorized use.'],
        ['Community Submissions', 'When you submit a question through StudyCirclePak, you confirm you have the right to share it and grant StudyCirclePak a license to display, edit and distribute it as part of the public question bank. Submitted content is reviewed before publication and may be edited, rejected or removed at our discretion.'],
        ['Acceptable Use', 'You agree not to misuse the platform, including by submitting plagiarized or copyrighted material without permission, attempting to disrupt the service, or using automated tools to scrape content without authorization.'],
        ['Memberships & Payments', 'Pro membership features, pricing and billing terms will be presented at the time of purchase. Fees are non-refundable except where required by law.'],
        ['Changes to These Terms', 'We may update these terms from time to time. Continued use of StudyCirclePak after changes take effect constitutes acceptance of the revised terms.'],
        ['Contact Us', "Questions about these terms can be sent to {$email}."],
    ],
])
