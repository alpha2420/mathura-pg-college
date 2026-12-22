<?php

/**
 * POST api/contact.php: saves an enquiry from the contact page.
 * The office reads it under Enquiries.
 */

require __DIR__ . '/../inc/bootstrap.php';

/** Field => longest text that is accepted. */
const CONTACT_FIELDS = [
    'name' => 100,
    'email' => 150,
    'phone' => 25,
    'subject' => 80,
    'message' => 3000,
];

function read_enquiry(): array
{
    $enquiry = [];
    foreach (CONTACT_FIELDS as $field => $max) {
        $value = $_POST[$field] ?? '';
        $enquiry[$field] = is_string($value) ? mb_substr(trim(mb_scrub($value)), 0, $max) : '';
    }
    return $enquiry;
}

/** Field => what is wrong with it. Empty when everything is fine. */
function check_enquiry(array $enquiry): array
{
    $errors = [];
    if ($enquiry['name'] === '') {
        $errors['name'] = 'Enter your name.';
    }
    if ($enquiry['email'] === '' && $enquiry['phone'] === '') {
        $errors['phone'] = 'Enter a phone number or an email address so the office can reply.';
    }
    if ($enquiry['email'] !== '' && !filter_var($enquiry['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Check the email address. It should look like name@example.com.';
    }
    if ($enquiry['phone'] !== '' && !preg_match('~^[+\d][\d\s()-]{7,}$~', $enquiry['phone'])) {
        $errors['phone'] = 'Check the phone number. Use digits only, such as 98765 43210.';
    }
    if ($enquiry['message'] === '') {
        $errors['message'] = 'Write your question.';
    }
    return $errors;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_out(['error' => 'Use the form on the contact page.'], 405);
}

// People do not see the "website" field. Only spam robots fill it in.
if (($_POST['website'] ?? '') !== '') {
    json_out(['ok' => true]);
}

try {
    $enquiry = read_enquiry();
    $errors = check_enquiry($enquiry);
    if ($errors) {
        json_out(['errors' => $errors], 422);
    }
    if (too_many('contact', 5, 3600)) {
        json_out(['error' => 'You have sent several messages already. Call the office, or try again in an hour.'], 429);
    }
    record_attempt('contact');
    run(
        'INSERT INTO messages (name, email, phone, subject, message, at) VALUES (?, ?, ?, ?, ?, ?)',
        [...array_values($enquiry), time()]
    );
    json_out(['ok' => true]);
} catch (Throwable $e) {
    error_log('contact api: ' . $e->getMessage());
    json_out(['error' => 'unavailable'], 500);
}
