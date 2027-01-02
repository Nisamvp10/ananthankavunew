<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$e=static function($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');};
$url=base_url().'admin/';
$p=$url.'panel/';
$csrf='<input type="hidden" name="token" value="'.panel_token().'">';
$title=['settings'=>'Settings','overview'=>'Dashboard','login'=>'Admin sign in','bookings'=>'Pooja bookings','admins'=>(!empty($superAdmin)?'Users':'My account'),'members'=>'Administrators','activity'=>'Activity Log','features'=>'Homepage features'][$page];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=$title?> · AnanthanKavu</title>
<link rel="stylesheet" href="<?=base_url()?>assets/bower_components/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="<?=base_url()?>assets/temple-admin.css?v=7">
<link rel="stylesheet" href="<?=base_url()?>assets/admin-tailwind.css?v=1"></head><body>
<?php if($page!=='login'): ?>
<?php include 'inc_header/inc_side.php'; ?>
<?php endif ?>
<main class="<?=$page?>"><?php if($page==='login'): ?><div class="row"><span class="icon mark"><i class="fa fa-bar-chart"></i></span>AnanthanKavu</div><?php endif ?>
<?php if($page!=='overview'): ?><h1><?=$title?></h1><?php endif ?>
<?php include 'inc_header/toast.php'; ?>
<?php if($page==='login'): ?>
<article><form method="post" action="<?=$url?>login/loginfun"><?=$csrf?>
<label>Email or username<input name="username" autocomplete="username" required></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<button>Sign in</button></form><p class="muted">Forgot your password? Contact another temple administrator to reset it.</p></article>
<?php elseif($page==='overview'): include 'overview.php'; elseif($page==='bookings'):
$link=static function($s,$start=0)use($p,$q,$e){return $p.'index?'.$e(http_build_query(['state'=>$s,'offset'=>$start,'q'=>$q]));}; ?>
<div class="stats"><?php foreach(['all'=>$totals->total,'pending'=>$totals->total-$totals->done,'completed'=>$totals->done] as $s=>$n): ?>
<a href="<?=$link($s)?>" class="<?=$state===$s?'on':''?>"><?=ucfirst($s)?><b><?=$n?></b></a><?php endforeach ?></div>
<form class="row search" action="<?=$p?>index"><input name="state" type="hidden" value="<?=$state?>"><input id="search" aria-label="Search bookings" name="q" type="search" value="<?=$e($q)?>" placeholder="Name, phone, pooja, date or ID"><button>Search</button><?php if($q!==''): ?><a href="<?=$p?>index?state=<?=$state?>">Clear</a><?php endif ?></form>
<div class="muted"><?=$count?($offset+1).'–'.($offset+count($rows)).' of '.$count.' bookings':'No matching bookings'?></div>
<?php foreach($rows as $b): $done=$b->completed_at!==null; ?>
<article id="booking-<?=(int)$b->booking_id?>"><div class="row"><div class="grow"><small>#<?=(int)$b->booking_id?> · <?=$e($b->date)?></small><br><strong><?=$e($b->pooja)?></strong><br><?=$e($b->customer_name)?> · <?=$e($b->ph)?></div>
<span class="tag <?=$done?'done':''?>"><?=$done?'Completed':'Pending'?></span>
<?php if(admin_can('bookings','edit')): ?><form method="post" action="<?=$p?>status"><?=$csrf?><input type="hidden" name="id" value="<?=(int)$b->booking_id?>">
<input type="hidden" name="q" value="<?=$e($q)?>"><input type="hidden" name="state" value="<?=$state?>"><input type="hidden" name="offset" value="<?=$offset?>">
<button name="action" value="<?=$done?'reopen':'complete'?>"><?=$done?'Reopen':'Mark completed'?></button></form><?php endif ?></div>
<details><summary>Booking details</summary>
<?php foreach(['email','star','age','country','address','message'] as $k) if(!empty($b->$k)) echo '<div>'.ucfirst($k).' · '.$e($b->$k).'</div>'; ?>
<?php if(!empty($b->path) && preg_match('/[.](png|gif|jpe?g)$/i',$b->path)): ?><a target="_blank" rel="noopener" href="<?=base_url()?>uploads/<?=rawurlencode(basename($b->path))?>">View receipt</a><?php endif ?>
<?php if($done): ?><p>Completed by <?=$e($b->user_name)?> · <?=$e($b->completed_at)?> IST</p><?php endif ?></details></article>
<?php endforeach ?>
<div class="row"><?php if($offset): ?><a class="btn" href="<?=$link($state,$offset-20)?>">Previous</a><?php endif ?><?php if($offset+20<$count): ?><a class="btn" href="<?=$link($state,$offset+20)?>">Next</a><?php endif ?></div>
<?php elseif($page==='activity'): include 'activity.php'; elseif($page==='members'): include 'members.php'; elseif($page==='settings'): include 'settings.php'; elseif($page==='admins'): ?>
<p><?=$superAdmin?'Super Admin · Manage accounts and grant site settings access.':'Manage your own account. Only the Super Admin can change permissions.'?> Confirm changes with your own password.</p>
<?php if($superAdmin) array_unshift($rows,null); foreach($rows as $a): $self=$a && $a->log_id==$this->session->login_id; ?>
<article><details><summary><?=$a?$e($a->user_name).($self?' · You':($a->status?' · Active':' · Disabled')):'+ Add user'?></summary>
<form method="post" action="<?=$p?>account"><?=$csrf?><input type="hidden" name="id" value="<?=(int)($a->log_id??0)?>">
<label>Email or username<input name="username" maxlength="70" value="<?=$e($a->user_name??'')?>" required autocomplete="off"></label>
<div class="grid"><label>New password <?=$a?'(optional)':''?><input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" placeholder="At least 12 characters" <?=$a?'':'required'?>></label>
<label>Your current password<input type="password" name="current" autocomplete="current-password" required></label></div>
<?php if(!$self && $superAdmin): ?>
<?php include 'permissions.php'; ?>
<?php endif ?>
<?php if($a && !$self): ?><label><input type="checkbox" name="active" <?=$a->status?'checked':''?>> Allow sign in</label><?php endif ?>
<button><?=$a?'Save changes':'Add user'?></button></form></details></article>
<?php endforeach; else: ?>
<p>Published features appear below temple notices. Lower numbers appear first. Uncheck Publish to hide a feature.</p>
<?php if(admin_can('features','add')) array_unshift($rows,null); foreach($rows as $f): $editable=!$f || admin_can('features','edit'); ?>
<article><details><summary><?=$f?$e($f->title).($f->published?' · Published':' · Draft'):'+ Add homepage feature'?></summary>
<form method="post" action="<?=$p?>feature"><?=$csrf?><input type="hidden" name="id" value="<?=(int)($f->id??0)?>">
<fieldset style="border:0;padding:0;min-width:0" <?=$editable?'':'disabled'?>><label>Title<input name="title" required maxlength="120" value="<?=$e($f->title??'')?>"></label>
<label>Description<textarea name="body" maxlength="4000" rows="4"><?=$e($f->body??'')?></textarea></label>
<div class="grid"><label>Link (optional)<input name="link" type="url" placeholder="https://" maxlength="500" value="<?=$e($f->link??'')?>"></label>
<label>Display order<input name="position" type="number" value="<?=(int)($f->position??10)?>"></label></div>
<label><input type="checkbox" name="published" <?=!empty($f->published)?'checked':''?>> Publish on homepage</label><?php if($editable): ?><button>Save feature</button><?php endif ?></fieldset></form>
<?php if($f && admin_can('features','delete')): ?><form method="post" action="<?=$p?>remove_feature" onsubmit="return confirm('Delete this feature?')"><?=$csrf?><input type="hidden" name="id" value="<?=(int)$f->id?>"><button>Delete feature</button></form><?php endif ?></details></article>
<?php endforeach; endif ?></main><?php if($page!=="login"): ?></div></div><?php endif ?></body></html>
