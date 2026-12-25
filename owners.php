<?php
require 'config/db.php';
$start = has_role('owner') ? 'add_property.php' : 'signup.php?as=owner';
page_start('For owners', 'List your home on HomeRent for free, choose who visits and pick your tenant.');
page_head('Rent out your home without the to-let sign', 'Add photos once. Visits, questions and applications all arrive on one page.', '<div class="row"><a class="btn" href="' . $start . '">' . (has_role('owner') ? 'Add a home' : 'Open an owner account') . '</a><a class="link" href="faq.php#owners">Read the owner questions</a></div>');
?>
<section class="band"><div class="in split">
<div><h2>What you decide</h2></div>
<dl class="decide">
<div><dt>Who visits, and when</dt><dd>Renters suggest a time between 9 am and 7 pm. You confirm it or turn it down.</dd></div>
<div><dt>Who moves in</dt><dd>Every application shows the renter's note, phone number and their rating from earlier owners.</dd></div>
<div><dt>What people see</dt><dd>Hide a home for a while, mark it as rented, or change the rent whenever you need to.</dd></div>
<div><dt>What it costs</dt><dd>Nothing. HomeRent takes no fee from you or the renter.</dd></div>
</dl>
</div></section>
<section class="band field"><div class="in split" style="align-items:end"><h2>Five minutes and a few photos</h2><div class="stack-y"><p class="lead">You need the address, the rent, the size and up to 8 photos.</p><a class="btn" href="<?= $start ?>">Start now</a></div></div></section>
<?php page_end();
