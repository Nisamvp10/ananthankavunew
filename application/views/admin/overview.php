<?php defined('BASEPATH') OR exit('No direct script access allowed');
if(admin_can('bookings')):
$pending=$totals->total-$totals->done;
$percent=$totals->total?round(100*$totals->done/$totals->total):0;
$days=[];
for($i=0;$i<14;$i++) $days[]=$start->modify("+$i days");
?>
<section class="pane">
<div class="row heading"><h1 class="grow">Pooja schedule</h1>
<a class="icon" aria-label="Previous fortnight" href="<?=$p?>?start=<?=$start->modify('-14 days')->format('Y-m-d')?>"><i class="fa fa-angle-left"></i></a>
<form class="row" action="<?=$p?>"><input aria-label="Start date" type="date" name="start" value="<?=$start->format('Y-m-d')?>"><button class="pill">Go</button></form>
<a class="icon" aria-label="Next fortnight" href="<?=$p?>?start=<?=$start->modify('+14 days')->format('Y-m-d')?>"><i class="fa fa-angle-right"></i></a>
<a class="pill" href="<?=$p?>">Today</a><a class="pill" href="<?=$p?>index?state=all">View all ↗</a></div>
<div class="scroll"><div class="calendar">
<div class="name muted">Offerings</div>
<?php foreach($days as $day): $iso=$day->format('Y-m-d'); ?>
<a class="day <?=$iso===$today?'today':''?>" href="<?=$p?>index?state=all&q=<?=$iso?>"><?=$day->format('D')?><b><?=$day->format('j')?></b></a>
<?php endforeach ?>
<?php $n=0; foreach($schedule as $pooja=>$dates): ?>
<div class="name"><span class="avatar tone<?=$n%4?>"><?=$e(mb_substr($pooja,0,1))?></span><div><?=$e($pooja)?><small><?=array_sum($dates)?> <?=array_sum($dates)==1?'booking':'bookings'?></small></div></div>
<?php foreach($days as $day): $iso=$day->format('Y-m-d'); ?>
<?php if(isset($dates[$iso])): ?>
<a class="slot tone<?=$n%4?>" title="<?=$e($pooja)?> · <?=$iso?>" href="<?=$p?>index?state=all&q=<?=$iso?>"><?=$dates[$iso]?></a>
<?php else: ?><div class="slot <?=$day->format('N')>5?'weekend':''?> <?=$today===$iso?'now':''?>"></div><?php endif ?>
<?php endforeach; $n++; endforeach ?>
</div></div>
<?php if(!$schedule): ?><div class="empty"><i class="fa fa-calendar-o"></i><p>No preferred dates in this fortnight.</p><a class="pill" href="<?=$p?>index?state=all">See all bookings</a></div><?php endif ?>
<small>Counts use devotees’ preferred dates. Select a date to view its bookings.</small>
</section>
<div class="widgets">
<section class="pane"><div class="row"><h2 class="grow">Latest bookings</h2><a class="pill" href="<?=$p?>index?state=all">View all ↗</a></div>
<?php foreach(array_slice($rows,0,4) as $i=>$b): ?>
<a class="item <?=$i===0?'yellow':''?>" href="<?=$p?>index?state=all&q=%23<?=(int)$b->booking_id?>#booking-<?=(int)$b->booking_id?>"><strong><?=$e($b->customer_name)?></strong><div><?=$e($b->pooja)?></div><div class="row"><small class="grow">#<?=(int)$b->booking_id?> · <?=$e($b->date?:'No date')?></small><span class="tag <?=$b->completed_at?'done':''?>"><?=$b->completed_at?'Completed':'Pending'?></span></div></a>
<?php endforeach; if(!$rows): ?><p>No bookings yet.</p><?php endif ?></section>
<section class="pane"><h2>Booking status</h2>
<div class="ring" style="--progress:<?=$percent?>%"><div><b><?=$percent?>%</b><small>Completed</small></div></div>
<?php foreach(['all'=>$totals->total,'pending'=>$pending,'completed'=>$totals->done] as $key=>$number): ?>
<a class="row item" href="<?=$p?>index?state=<?=$key?>"><span class="grow"><?=ucfirst($key)?></span><b><?=$number?></b> ↗</a>
<?php endforeach ?></section>
<?php else: ?><div><?php endif ?>
<section class="pane"><h2>Quick actions</h2><div class="tiles">
<?php foreach(['common_controller/poojas_create'=>['plus','Add pooja'],'slider/scroll_create'=>['bullhorn','Add notice'],'panel/features'=>['th-large','Homepage'],'videos'=>['play','Videos'],'events/events_create'=>['calendar-plus-o','Add event'],'panel/admins'=>['users','Users']] as $route=>[$icon,$label]):
[$area,$verb]=['common_controller/poojas_create'=>['poojas','add'],'slider/scroll_create'=>['notices','add'],'panel/features'=>['features','view'],'videos'=>['videos','view'],'events/events_create'=>['events','add'],'panel/admins'=>['admins','view']][$route];
if(!admin_can($area,$verb)) continue;
if($area==='admins' && !$superAdmin) $label='My account'; ?>
<a class="item" href="<?=$url.$route?>"><i class="fa fa-<?=$icon?>"></i><?=$label?></a><?php endforeach ?>
</div></section></div>
