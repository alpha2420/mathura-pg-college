<?php

/**
 * Fixed values: folders, limits, and the lists of pages, categories and document sections.
 */

declare(strict_types=1);

const SITE_URL = 'https://mathurapgcollege.com/';

const ROOT = __DIR__ . '/..';
const DATA_DIR = ROOT . '/data';
const UPLOAD_DIR = ROOT . '/uploads';

const MAX_UPLOAD = 15 * 1024 * 1024;

const PHOTO_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];

const FILE_TYPES = ['application/pdf' => 'pdf'] + PHOTO_TYPES;

/** Notice categories. The same list is in assets/js/modules/notice-paper.js. */
const CATEGORIES = [
    'admission' => 'Admission',
    'exam' => 'Exam',
    'fees' => 'Fees',
    'academic' => 'Academic',
    'holiday' => 'Holiday',
    'event' => 'Event',
    'general' => 'General',
];

/** Public pages that the office can edit: file name without .html => name. */
const PAGES = [
    'index' => 'Homepage',
    'about' => 'About Us',
    'administration' => 'Administration',
    'academics' => 'Academics',
    'student-corner' => 'Student Corner',
    'others' => 'Others',
    'contact' => 'Contact Us',
    'notices' => 'Notice board',
    'admit26' => 'Admit cards',
    'tandc' => 'Terms and privacy',
];

/** Places where documents can be listed: section => [name, page]. */
const DOC_SECTIONS = [
    'timetable' => ['Time Table', 'student-corner'],
    'old-papers' => ['Old Exam Papers', 'student-corner'],
    'calendars' => ['Academic Calendar', 'student-corner'],
    'syllabus' => ['Syllabus', 'student-corner'],
    'admit-cards' => ['Admit cards', 'admit26'],
    'result' => ['Result', 'student-corner'],
    'elearning' => ['e-Education / e-Content', 'student-corner'],
    'skill' => ['Skill Courses', 'student-corner'],
    'publications' => ['Publications', 'student-corner'],
    'scholarships' => ['Scholarships', 'student-corner'],
    'programmes' => ['Programme Offered', 'academics'],
    'admission' => ['Admission', 'academics'],
    'fees' => ['Fee Structure', 'academics'],
    'faculty' => ['Faculty', 'administration'],
    'office-staff' => ['Office Staff', 'administration'],
    'committees' => ['College Committee', 'administration'],
    'vision' => ['Vision, Mission and Core Values', 'about'],
    'certification' => ['Certification', 'about'],
    'aishe' => ['AISHE', 'about'],
    'ugc' => ['UGC', 'about'],
    'iic' => ['IIC', 'about'],
    'best-practices' => ['Best Practices', 'others'],
    'iqac' => ['IQAC / NAAC', 'others'],
];

const SOCIAL = [
    'whatsapp' => 'WhatsApp channel',
    'facebook' => 'Facebook',
    'instagram' => 'Instagram',
    'youtube' => 'YouTube',
];

/**
 * Settings before the office has changed anything.
 * Phone, email, address and the portal links are written with exactly these words
 * in the .html files. render_page() looks for them and puts the saved value there.
 */
const SETTING_DEFAULTS = [
    'session' => '2026–27',
    'ug_open' => '1',
    'pg_open' => '1',
    'urgent_text' => 'जिन अभ्यर्थियों ने आवेदन में “Result awaiting” भरा है, वे लॉगिन कर अपना इण्टरमीडिएट का रिजल्ट यथाशीघ्र अपलोड करें।',
    'urgent_link' => 'https://app.mathurapgcollege.com/?action=login',
    'phone' => '(05491) 226141',
    'office_open' => '10:30',
    'office_close' => '13:30',
    'office_today' => '',
    'card_notice' => '',
    'card_label' => 'Latest notice',
    'card_button' => 'Read notice',
    'email' => 'principal@mathurapgcollege.com',
    'address' => 'Rasra, Ballia, Uttar Pradesh 221712',
    'whatsapp' => 'https://whatsapp.com/channel/0029VbC2KTa6WaKkbdo2Wg3x',
    'facebook' => 'https://www.facebook.com/share/p/1JMrHi674J/',
    'instagram' => 'https://www.instagram.com/mathurapgcollegerasraballia',
    'youtube' => 'https://www.youtube.com/@MATHURAPGCOLLEGERASRABALLIA',
    'login_url' => 'https://app.mathurapgcollege.com/?action=login',
    'ug_url' => 'https://app.mathurapgcollege.com/?course=UG',
    'pg_url' => 'https://app.mathurapgcollege.com/?course=PG',
];
