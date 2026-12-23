<?php

/** Email, address and social media, as they are now. */

$settings = settings();
?>
<section class="block">
  <h3>Email, address and links</h3>
  <dl class="values">
    <div><dt>Email</dt><dd><?= h($settings['email']) ?></dd></div>
    <div><dt>Address</dt><dd><?= h($settings['address']) ?></dd></div>
<?php foreach (SOCIAL as $key => $name): ?>
    <div><dt><?= $name ?></dt><dd><?= $settings[$key] === '' ? 'Hidden' : h($settings[$key]) ?></dd></div>
<?php endforeach ?>
  </dl>
  <div class="actions"><a class="btn btn-line" href="?view=links&amp;from=<?= $place ?>">Change these</a></div>
</section>
