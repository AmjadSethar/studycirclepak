# StudyCirclePak on Facebook, Instagram and TikTok

## Making the images

Run these in the project folder (VS Code terminal):

| Command | What it makes |
|---|---|
| `php artisan social:brand` | `social-posts/brand/`: `profile-picture.png` (all three platforms) and `facebook-cover.png` |
| `php artisan social:posts` | `social-posts/<today>/`: 3 new MCQs, each from a different subject |
| `php artisan social:posts --count=2` | 2 instead of 3 |
| `php artisan social:posts --category=mathematics` | only from one subject (use the slug from the website URL) |
| `php artisan social:posts --id=123` | a specific question (the number in its website link `/mcq/123/...`) |

Each MCQ gets its own folder with:

- `1-question-square.png` + `2-answer-square.png`: Facebook posts (1080×1080)
- `1-question-portrait.png` + `2-answer-portrait.png`: Instagram feed posts (1080×1350, 4:5, fills more of the screen)
- `1-question-vertical.png` + `2-answer-vertical.png`: TikTok photo posts, Reels, Stories (1080×1920)
- `caption-facebook.txt`, `caption-instagram.txt`, `caption-tiktok.txt`: copy and paste

Questions already made are remembered in `social-posts/posted.json`, so they don't come again.
Urdu questions and long reading passages are skipped (they don't fit an image well).
The `social-posts` folder stays on your PC: it is not uploaded to GitHub or the website.

## Posting

- **Facebook:** Create post → Photo/video → pick both square images (question first) → paste `caption-facebook.txt` → Post.
- **Instagram:** + → Post → select both portrait images (multi-select, question first) → paste `caption-instagram.txt` → Share.
  Links in Instagram captions are not clickable, so the caption says "Link in bio".
- **TikTok:** + → Photo → pick both vertical images → add a sound → paste `caption-tiktok.txt` → Post.
- Stories and Reels (Facebook/Instagram): the vertical question image (don't use vertical images for Instagram feed posts: they get cropped); add a "Link" sticker to the MCQ's website link.

Post at the same times every day (for example 9 am, 2 pm and 8 pm) so followers learn when to expect them.
Reply to comments with "Correct!" or the right answer, it helps the post reach more people.

## Page setup text

Use **StudyCirclePak** as the name and **@studycirclepak** as the username everywhere (if it is taken, try @studycirclepak.official).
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
