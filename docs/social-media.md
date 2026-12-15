# StudyCirclePak on Facebook, Instagram and TikTok

## Making the images

Run these in the project folder (VS Code terminal):

| Command | What it makes |
|---|---|
| `php artisan social:brand` | `social-posts/brand/`: `profile-picture.png` (all platforms), `facebook-cover.png` and `youtube-banner.png` (2560×1440; text inside the 1546×423 phone-safe centre) |
| `php artisan social:posts` | `social-posts/<today>/`: 3 new MCQs, each from a different subject |
| `php artisan social:posts --count=2` | 2 instead of 3 |
| `php artisan social:posts --category=mathematics` | only from one subject (use the slug from the website URL) |
| `php artisan social:posts --id=123` | a specific question (the number in its website link `/mcq/123/...`) |

Each MCQ gets its own folder, with files named by where they go:

| Files | Size | Post them on |
|---|---|---|
| `facebook-post-1-question.png`, `facebook-post-2-answer.png`, `facebook-caption.txt` | 1080×1080 | Facebook feed |
| `instagram-post-1-question.png`, `instagram-post-2-answer.png`, `instagram-caption.txt` | 1080×1350 (4:5) | Instagram feed |
| `reel-story-1-question.png`, `reel-story-2-answer.png` (caption: `instagram-caption.txt`) | 1080×1920 | Reels and Stories (Instagram, Facebook) |
| `tiktok-post-1-question.png`, `tiktok-post-2-answer.png`, `tiktok-caption.txt` | 1080×1920 | TikTok |

Questions already made are remembered in `social-posts/posted.json`, so they don't come again.
Urdu questions and long reading passages are skipped (they don't fit an image well).
The `social-posts` folder stays on your PC: it is not uploaded to GitHub or the website.

## Posting

- **Facebook:** Create post → Photo/video → pick `facebook-post-1-question` then `facebook-post-2-answer` → paste `facebook-caption.txt` → Post.
- **Instagram:** + → Post → select `instagram-post-1-question` then `instagram-post-2-answer` (multi-select) → paste `instagram-caption.txt` → Share.
  Links in Instagram captions are not clickable, so the caption says "Link in bio".
- **TikTok:** + → Photo → pick `tiktok-post-1-question` then `tiktok-post-2-answer` → add a sound → paste `tiktok-caption.txt` → Post.
- **Reels:** both `reel-story` images (question ~5 seconds, then answer) + a sound + `instagram-caption.txt`.
- **Stories:** `reel-story-1-question.png` with a Link sticker (the MCQ link from `facebook-caption.txt`); post `reel-story-2-answer.png` a few hours later.

Post at the same times every day (for example 9 am, 2 pm and 8 pm) so followers learn when to expect them.
Reply to comments with "Correct!" or the right answer, it helps the post reach more people.

## Page setup text

Use **StudyCirclePak** as the name and **@studycirclepak** as the username everywhere (if it is taken, try @studycirclepak.official). YouTube is https://www.youtube.com/@studycirclepakofficial.
Website field: `https://studycirclepak.com`. Profile picture: `profile-picture.png`. Facebook cover: `facebook-cover.png`.

**Facebook category:** Education website

**Facebook intro (max 101 characters):**
Free MCQs with answers for CSS, PMS, FPSC, PPSC & NTS. 2–3 new MCQs every day 📚

**Facebook "About" / description:**
StudyCirclePak is a free practice website for Pakistan's competitive exams and job tests: CSS, PMS, FPSC, PPSC, SPSC, KPPSC, NTS, ETEA and lecturer tests. We share 2–3 new MCQs here every day, with the answer and a short explanation. On the website you'll find 33,000+ MCQs in 34 subjects, practice and mock tests, and quick quizzes. No sign-up needed. Visit https://studycirclepak.com

**Instagram bio (max 150 characters):**
📚 Free MCQs with answers
🎯 CSS · PMS · FPSC · PPSC · NTS
🆕 2–3 new MCQs every day
👇 33,000+ free MCQs

**TikTok bio (max 80 characters):**
Daily MCQs for CSS, PMS, FPSC, PPSC & NTS 📚 Free practice 👇
