<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$page=$page??'manage';
$url=base_url().'admin/';
$p=$url.'panel/';
$e=static function($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');};
$menu=[
    'bookings'=>['panel/index?state=all','calendar','Bookings'],
    'features'=>['panel/features','th-large','Homepage features'],
    'admins'=>['panel/admins','users','Users'],
    'members'=>['members','id-card-o','Administrators'],
    'poojas'=>['common_controller/poojas','list-alt','Poojas'],
    'notices'=>['slider/scroll_views','bullhorn','Notices'],
    'videos'=>['videos','play-circle-o','Videos'],
    'events'=>['events','calendar','Events'],
    'sliders'=>['slider','picture-o','Sliders'],
    'bank'=>['common_controller/bank_details','university','Bank details']
];
if ($superAdmin) $menu['activity']=['panel/activity','history','Activity Log'];
if ($canSettings) $menu['settings']=['panel/settings','cog','Settings'];
if (!$superAdmin) $menu['admins'][2]='My account';
$active=$page;
if ($page==='manage') {
    $method=$this->router->fetch_method();
    $active=match(strtolower($this->router->fetch_class())){
        'common_controller'=>strpos($method,'bank')!==false?'bank':'poojas',
        'slider'=>strpos($method,'scroll')!==false?'notices':'sliders',
        default=>strtolower($this->router->fetch_class())
    };
}
?>
<div class="workspace">
<aside id="admin-nav" aria-label="Temple administration">
<a aria-label="Dashboard" title="Dashboard" class="brand-link tw-flex tw-items-center tw-gap-3 tw-px-2" href="<?=$p?>">
<img src="<?=base_url()?><?=$e($branding['logo'])?>" width="44" height="44" class="tw-object-contain" alt="">
<span><strong class="tw-block tw-text-[16px]"><?=$e($branding['title'])?></strong><small><?=$e($branding['subtitle'])?></small></span>
</a>
<nav aria-label="Management" class="tw-flex tw-flex-col tw-gap-1">
<?php foreach($menu as $section=>[$target,$icon,$label]): if(!admin_can($section)) continue; ?>
<a aria-label="<?=$label?>" title="<?=$label?>" class="admin-link" href="<?=$url.$target?>" <?=$active===$section?'aria-current="page"':''?>>
<i class="fa fa-<?=$icon?>" aria-hidden="true"></i><span><?=$label?></span></a>
<?php endforeach ?>
</nav>
<a aria-label="Sign out" class="admin-link exit" href="<?=$url?>login/logout"><i class="fa fa-sign-out" aria-hidden="true"></i><span>Sign out</span></a></aside>
<div class="desk"><header class="row">
<button class="icon pill" id="nav-toggle" type="button" aria-controls="admin-nav" aria-expanded="true" aria-label="Collapse sidebar"><i class="fa fa-angle-double-left" aria-hidden="true"></i></button>
<?php foreach(['overview'=>['','Dashboard'],'bookings'=>['index?state=all','Bookings'],'admins'=>['admins',$superAdmin?'Users':'Account']] as $key=>[$route,$label]): if(!admin_can($key)) continue; ?>
<a class="pill <?=$page===$key?'on':''?>" href="<?=$p.$route?>"><?=$label?></a>
<?php endforeach ?>
<?php if(admin_can("bookings")): ?><a class="icon" href="<?=$p?>index?state=all#search" aria-label="Search bookings"><i class="fa fa-search"></i></a><?php endif ?>
<span class="grow"></span><a class="pill site" href="<?=base_url()?>">View site ↗</a>
<a class="icon mark" title="<?=$e($this->session->user_name)?>" href="<?=$p?>admins"><?=$e(mb_strtoupper(mb_substr($this->session->user_name,0,1)))?></a>
</header>
