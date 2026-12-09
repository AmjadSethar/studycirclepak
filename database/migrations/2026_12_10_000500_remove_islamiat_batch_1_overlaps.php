<?php

use App\Models\Question;
use Illuminate\Database\Migrations\Migration;

/**
 * Removes 31 Islamiat batch 1 questions that restate facts already in islamiat-topics-mcqs.csv in
 * different words (the text-similarity check missed them). They were also taken out of the batch CSV, so a fresh
 * database never gets them; this cleans up databases that imported the first version.
 */
return new class extends Migration
{
    private const QUESTIONS = [
        'Surah Al-Fil refers to the attack on the Kaaba by:',
        'The kunyah (family title) of the Holy Prophet (PBUH) was:',
        'The Farewell Sermon (Khutbat-ul-Wida) was delivered in which year?',
        'The Christian monk who recognised signs of prophethood in the young Prophet (PBUH) at Busra was:',
        'Among women, the largest number of ahadith were narrated by:',
        'The "Musnad" collection of hadith was compiled by:',
        'A narrator of hadith is called a:',
        'The angel who guards the gates of Paradise is named:',
        'The angel in charge of Hell (Jahannam) is named:',
        'According to the Holy Quran, angels were created from light, jinn from smokeless fire and man from:',
        'Pilgrims spend the night of 9–10 Dhul Hijjah in the open at:',
        'The voluntary prayer offered in the last part of the night is called:',
        'A scholar qualified to derive rulings through independent reasoning is called a:',
        'Following the rulings of a school of law or a qualified scholar is called:',
        'An act that is neither rewarded nor punished, i.e. simply permitted, is called:',
        'A Sunnah that the Prophet (PBUH) practised regularly and rarely left is called:',
        'Allah made iron soft for which prophet, who made coats of armour?',
        'Hazrat Musa (AS) travelled to learn from a wise servant of Allah, commonly known as:',
        'Soon after becoming caliph, Hazrat Abu Bakr (RA) sent out the army that the Prophet (PBUH) had prepared under:',
        'Whom did the Prophet (PBUH) send to Madinah before the Hijrah to teach the Quran?',
        'Hazrat Hamza (RA), uncle of the Prophet (PBUH), is called:',
        'Who was the companion called "Sayyid-ul-Qurra" (leader of the reciters)?',
        'Who generously equipped a large part of the Tabuk army?',
        'How many Muslims marched with the Prophet (PBUH) to conquer Makkah?',
        'The first Abbasid caliph was:',
        'Eid-ul-Fitr falls on the first of which month?',
        'The two angels sent to Babylon as a test, mentioned in Surah Al-Baqarah, were:',
        'Pharaoh\'s minister who was ordered to build a tall tower was:',
        'The chief of the Aws tribe at whose death the Throne of Allah shook, according to hadith, was:',
        'Hazrat Juwairiyah (RA), a wife of the Prophet (PBUH), was the daughter of the chief of:',
        'The golden water spout on the roof of the Kaaba is called:',
    ];

    public function up(): void
    {
        Question::where('tags', 'like', '%batch-2026-12-is1%')->whereIn('text', self::QUESTIONS)->delete();
    }

    public function down(): void
    {
        // Not restored: the questions duplicate existing ones.
    }
};
