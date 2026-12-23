<?php

/** Admissions, office hours and phone, as they are now. The same values are used on several pages. */

$settings = settings();
$closed = closed_today($settings);
?>
<section class="block">
  <h3>Admission and office</h3>
  <dl class="values">
    <div><dt>Session</dt><dd><?= h($settings['session']) ?></dd></div>
    <div><dt>B.A. admission</dt><dd><?= $settings['ug_open'] === '1' ? 'Open' : 'Closed' ?></dd></div>
    <div><dt>M.A. admission</dt><dd><?= $settings['pg_open'] === '1' ? 'Open' : 'Closed' ?></dd></div>
    <div><dt>Office</dt><dd><?= $closed === '' ? office_hours($settings) : 'Closed today: ' . h($closed) ?></dd></div>
    <div><dt>Phone</dt><dd><?= h($settings['phone']) ?></dd></div>
  </dl>
  <div class="actions"><a class="btn btn-line" href="?view=settings&amp;from=<?= $place ?>">Change these</a></div>
</section>
