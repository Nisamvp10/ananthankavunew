<?php
// Notices come from the existing free-text scroll editor.
$notices = [];
foreach (($news ?? []) as $entry) {
    $message = preg_replace('~<br\s*/?>|</(?:p|div|li)>~i', "\n", $entry->scroll_news ?? '');
    $message = trim(html_entity_decode(strip_tags($message), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($message !== '') $notices[] = $message;
}
if (!$notices) return;

$escapeNotice = static function ($text) {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$readDate = static function ($text, $label) {
    if (!preg_match('~\b'.$label.'\s*[:.-]?\s*(\d{4})\s+([a-z]+)\s+(\d{1,2})\b~i', $text, $parts)) return null;
    $date = DateTimeImmutable::createFromFormat('!Y F j', "$parts[1] $parts[2] $parts[3]", new DateTimeZone('Asia/Kolkata'));
    $errors = DateTimeImmutable::getLastErrors();
    if (!$date || ($errors && ($errors['warning_count'] || $errors['error_count']))) return null;
    return $date;
};
?>
<section class="bulletin" id="notices" aria-labelledby="notice-heading">
<div class="bulletin-title">
<svg viewBox="0 0 48 52" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
<circle cx="24" cy="6" r="4"/><path d="M20 11h8l2 4H18zM19 16C7 21 15 33 5 38v3h38v-3c-10-5-2-17-14-22M8 36h32M18 42a6 6 0 0 0 12 0M16 29q0-7 4-9"/>
</svg>
<h2 id="notice-heading"><span lang="ml">അറിയിപ്പുകൾ</span>Temple notices</h2>
</div>
<div class="bulletin-list">
<?php foreach ($notices as $message):
    $puja = $readDate($message, '(?:next\s+)?p(?:u|oo)ja\s+date');
    $booking = $readDate($message, 'booking\s+(?:started|open)\s+for');
    $lines = preg_split('/\R+|(?<=\.)\s+(?=24 hours|Temple open|For more details|All are welcome|Temple Managed|Google pay|എല്ലാ മാസവും)/iu', $message, -1, PREG_SPLIT_NO_EMPTY);
?>
<article>
<?php if ($puja || $booking): ?>
<div class="notice-dates">
<?php foreach (['Pooja date'=>$puja,'Booking for'=>$booking] as $label=>$day): if (!$day) continue; ?>
<div><span><?=$label?></span>
<time datetime="<?=$day->format('Y-m-d')?>"><?=$day->format('j F Y')?></time>
<small><?=$day->format('l')?></small></div>
<?php endforeach ?>
</div>
<?php else: ?>
<p class="notice-lead"><?=$escapeNotice(array_shift($lines))?></p>
<?php endif ?>
<?php if ($lines): ?>
<details>
<summary><span lang="ml">കൂടുതൽ വായിക്കുക</span> <span class="read-en">Read full notice</span></summary>
<div class="notice-text">
<?php foreach ($lines as $line): if (!trim($line)) continue; ?>
<p lang="<?=preg_match('/[\x{0D00}-\x{0D7F}]/u',$line)?'ml':'en'?>"><?=$escapeNotice(trim($line))?></p>
<?php endforeach ?>
</div>
</details>
<?php endif ?>
</article>
<?php endforeach ?>
</div>
</section>
