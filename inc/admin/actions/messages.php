<?php

/** Actions for enquiries from the contact page. */

declare(strict_types=1);

function mark_message(): never
{
    run('UPDATE messages SET seen = 1 - seen WHERE id = ?', [(int) post('id')]);
    go('messages');
}

function delete_message(): never
{
    run('DELETE FROM messages WHERE id = ?', [(int) post('id')]);
    go('messages', 'Enquiry deleted.');
}
