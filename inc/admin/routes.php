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
    'notices' => ['notices', 'editor'],
    'edit' => ['notice-form', 'editor'],
    'documents' => ['documents', 'editor'],
    'document' => ['document-form', 'editor'],
    'photos' => ['photos', 'editor'],
    'messages' => ['messages', 'editor'],
    'pages' => ['pages', 'admin'],
    'seo' => ['seo', 'admin'],
    'links' => ['links', 'admin'],
    'settings' => ['settings', 'admin'],
    'accounts' => ['accounts', 'admin'],
    'history' => ['history', 'admin'],
    'account' => ['password', 'editor'],
];

/** Side menu: group => screens, each with its English and Hindi name. */
const MENU = [
    'Every day' => [
        'notices' => ['Notices', 'सूचनाएँ'],
        'documents' => ['Documents', 'दस्तावेज़'],
        'photos' => ['Photos', 'फोटो'],
        'messages' => ['Enquiries', 'पूछताछ'],
    ],
    'Website' => [
        'pages' => ['Page text', 'पेज'],
        'seo' => ['Meta titles, SEO', 'गूगल'],
        'links' => ['Contact and links', 'सम्पर्क'],
        'settings' => ['Settings', 'सेटिंग'],
    ],
    'Office' => [
        'accounts' => ['Accounts', 'खाते'],
        'history' => ['History, backup', 'इतिहास'],
        'account' => ['Password', 'पासवर्ड'],
    ],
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
    'doc_first' => ['move_document_first', 'editor'],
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
    // accounts.php
    'password' => ['change_password', 'editor'],
    'logout' => ['sign_out', 'editor'],
    'user_add' => ['add_account', 'admin'],
    'user_delete' => ['delete_account', 'admin'],
    // backup.php
    'backup' => ['send_backup', 'admin'],
];
