@php $email = '<span class="fw-semibold text-slate-800">' . e($siteSettings->support_email ?? 'support@studycirclepak.com') . '</span>'; @endphp
@include('public.legal', [
    'legalTitle' => 'Privacy Policy',
    'legalDescription' => 'How StudyCirclePak collects, uses and protects your data.',
    'sections' => [
        ['Information We Collect', 'When you create a StudyCirclePak account, we collect your name, email address and password. When you take practice tests or mock tests, we record your answers, scores and time taken so we can show you performance analytics. When you submit a question, we store the question content and attribute it to your account.'],
        ['How We Use Your Information', 'We use your information to operate your account, calculate your performance analytics and recommendations, moderate questions submitted by the community, and communicate with you about your account and platform updates. We do not sell your personal information to third parties.'],
        ['Cookies', 'StudyCirclePak uses a session cookie to keep you signed in and to protect forms against cross site request forgery. This cookie is not shared with third parties.'],
        ['Data Retention', 'We retain your account data for as long as your account is active. You can request deletion of your account and associated data at any time from Account Settings or by contacting us.'],
        ['Your Rights', 'You may access, correct or delete your personal data at any time from your Profile and Account Settings pages, or by reaching out through our Contact page.'],
        ['Contact Us', "Questions about this policy can be sent to {$email}."],
    ],
])
