<?php
require 'config/db.php';
$questions = [
    'renters' => ['Renting a home', [
        ['How do I find a home in one area?', 'Open Homes and type the area or street. You can also set the rent, bedrooms, bathrooms and furnishing, and sort by the lowest rent.'],
        ['How does a visit work?', 'Open a home, choose a day and time, and send it. The owner confirms or declines it, and you see the answer on your dashboard. You can cancel at any time.'],
        ['What happens after I apply?', 'The owner reads your note and approves or rejects it. When you are approved, the home is marked as rented so nobody else can apply.'],
        ['Has someone checked the homes?', 'Owners write their own listings, and an admin can remove one that breaks the rules. Always visit a home before you pay anything, and never send money to hold a place you have not seen.'],
        ['Can I pay rent here?', 'No. You agree on payment with the owner directly. HomeRent never asks for money.'],
    ]],
    'owners' => ['Listing a home', [
        ['What does it cost?', 'Nothing. You can list as many homes as you like.'],
        ['Which photos should I add?', 'Up to 8 photos as JPG, PNG, WebP or GIF, each under 5 MB. Start with the living room in daylight, because the first photo is the one people see in the search.'],
        ['How do I hide a home?', 'Open Edit on your dashboard and set the status to Hidden. Set it to Listed when you want it back.'],
        ['Can I choose between renters?', 'Yes. You see every application with the renter\'s note and their rating from earlier owners. Nothing is approved until you press Approve.'],
    ]],
    'account' => ['Your account', [
        ['Why do you ask for an NID number?', 'It tells owners and renters that they are dealing with a real person. This demo only checks that the number has 10, 13 or 17 digits. Please do not enter a real one here.'],
        ['I forgot my password', 'Send a message from the Contact page. An admin can give you a link that lets you choose a new one.'],
    ]],
];
page_start('Help', 'Answers about finding a home, visits, applications and listing your own place.');
page_head('Help', '', '<div class="row">' . implode('', array_map(fn($k) => "<a class=\"btn line\" href=\"#$k\">{$questions[$k][0]}</a>", array_keys($questions))) . '</div>');
?>
<div class="band"><div class="in stack-l">
<?php foreach ($questions as $key => [$title, $list]): ?>
<section class="split" id="<?= $key ?>"><h2><?= $title ?></h2><div class="ask"><?php foreach ($list as $i => [$q, $a]): ?><details<?= $i ? '' : ' open' ?>><summary><?= h($q) ?></summary><p><?= h($a) ?></p></details><?php endforeach; ?></div></section>
<?php endforeach; ?>
</div></div>
<section class="band soft tight"><div class="in between" style="margin-bottom:0"><h2>Something else?</h2><a class="btn" href="contact.php">Write to us</a></div></section>
<?php page_end();
