<?php

namespace App\Console\Commands;

use App\Models\Question;
use App\Support\SocialCard;
use Illuminate\Console\Command;

/** php artisan social:brand  ->  social-posts/brand/ profile picture (1080x1080), Facebook cover (1640x624) and YouTube banner (2560x1440). */
class SocialBrand extends Command
{
    protected $signature = 'social:brand';

    protected $description = 'Make the profile picture, Facebook cover and YouTube banner for the social media pages';

    public function handle(): int
    {
        $dir = base_path('social-posts/brand');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $host = parse_url((string) config('app.social_site_url', 'https://studycirclepak.com'), PHP_URL_HOST);
        $total = number_format(floor(Question::approved()->count() / 1000) * 1000);

        imagepng((new SocialCard())->profile(), "$dir/profile-picture.png", 6);
        imagepng((new SocialCard())->cover(
            'Free MCQs for CSS, PMS, FPSC, PPSC, NTS & more',
            "{$total}+ MCQs with answers and explanations · Mock tests · Daily quizzes",
            $host,
        ), "$dir/facebook-cover.png", 6);
        imagepng((new SocialCard())->youtubeBanner(
            'Daily MCQs for CSS, PMS, FPSC, PPSC, NTS, HAT & GRE',
            "{$total}+ MCQs with answers and explanations · Mock tests · Quiz Shorts",
            $host,
        ), "$dir/youtube-banner.png", 6);

        $this->info('Saved to ' . str_replace('/', DIRECTORY_SEPARATOR, $dir));

        return self::SUCCESS;
    }
}
