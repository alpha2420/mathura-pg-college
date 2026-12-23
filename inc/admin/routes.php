<?php

/**
 * What the office area can do, and who may do it.
 *
 * editor  notices, documents, photos and enquiries
 * admin   everything
 */

declare(strict_types=1);

/** Screens: /admin/?view=name => [file in views/, role] */
const VIEWS = [
    'home' => ['home', 'editor'],
    'notices' => ['notices', 'editor'],
    'edit' => ['notice-form', 'editor'],
    'documents' => ['documents', 'editor'],
    'document' => ['document-form', 'editor'],
    'photos' => ['photos', 'editor'],
    'messages' => ['messages', 'editor'],
    'pages' => ['page', 'admin'],
    'seo' => ['seo', 'admin'],
    'links' => ['links', 'admin'],
    'settings' => ['settings', 'admin'],
    'accounts' => ['accounts', 'admin'],
    'history' => ['history', 'admin'],
    'account' => ['password', 'editor'],
];

/** Side menu: screen => [name, icon]. "Pages" and "Settings" open a second list below them. */
const MENU = [
    'home' => ['Start', 'home'],
    'notices' => ['Notices', 'form'],
    'documents' => ['Files', 'document'],
    'photos' => ['Photos', 'photo'],
    'messages' => ['Enquiries', 'message'],
    'pages' => ['Pages', 'page'],
    'settings' => ['Settings', 'settings'],
];

const SETTINGS_MENU = [
    'settings' => 'Admission and office',
    'links' => 'Contact and links',
    'seo' => 'Google titles',
    'accounts' => 'Accounts',
    'history' => 'History and backup',
    'account' => 'My password',
];

/** Hindi names of the pages in PAGES. */
const PAGES_HINDI = [
    'index' => 'मुख्य पेज',
    'about' => 'हमारे बारे में',
    'administration' => 'प्रशासन',
    'academics' => 'पढ़ाई',
    'student-corner' => 'छात्र',
    'others' => 'अन्य',
    'contact' => 'सम्पर्क',
    'notices' => 'सूचना पट्ट',
    'admit26' => 'प्रवेश पत्र',
    'tandc' => 'नियम',
];

/** Form buttons: value of the "do" button => [function in actions/, role] */
const ACTIONS = [
    // notices.php
    'notice_save' => ['save_notice', 'editor'],
    'notice_pin' => ['pin_notice', 'editor'],
    'notice_show' => ['show_or_hide_notice', 'editor'],
    'notice_delete' => ['delete_notice', 'editor'],
    // documents.php
    'doc_save' => ['save_document', 'editor'],
    'doc_up' => ['move_document', 'editor'],
    'doc_down' => ['move_document', 'editor'],
    'doc_show' => ['show_or_hide_document', 'editor'],
    'doc_delete' => ['delete_document', 'editor'],
    // photos.php
    'photo_add' => ['add_photo', 'editor'],
    'photo_save' => ['save_photo_caption', 'editor'],
    'photo_first' => ['move_photo_first', 'editor'],
    'photo_delete' => ['delete_photo', 'editor'],
    // messages.php
    'message_seen' => ['mark_message', 'editor'],
    'message_delete' => ['delete_message', 'editor'],
    // pages.php
    'page_save' => ['save_page', 'admin'],
    'part_undo' => ['undo_part', 'admin'],
    'part_original' => ['restore_part', 'admin'],
    // seo.php
    'seo_save' => ['save_seo', 'admin'],
    // settings.php
    'settings_save' => ['save_office_settings', 'admin'],
    'links_save' => ['save_links', 'admin'],
    'card_save' => ['save_notice_card', 'admin'],
    // accounts.php
    'password' => ['change_password', 'editor'],
    'logout' => ['sign_out', 'editor'],
    'user_add' => ['add_account', 'admin'],
    'user_delete' => ['delete_account', 'admin'],
    // backup.php
    'backup' => ['send_backup', 'admin'],
];
