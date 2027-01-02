<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Each module has a permanent slot in login.permission (v1: + one hex digit per module).
const ADMIN_MODULES=[
 'overview'=>['Dashboard',1], 'bookings'=>['Bookings',5], 'features'=>['Homepage features',15],
 'poojas'=>['Poojas',15], 'notices'=>['Notices',15], 'videos'=>['Videos',15],
 'events'=>['Events',15], 'sliders'=>['Sliders',15], 'bank'=>['Bank details',15], 'settings'=>['Settings',5], 'members'=>['Administrators',15]
];
const ADMIN_ACTIONS=['view'=>1,'add'=>2,'edit'=>4,'delete'=>8];
function admin_rights($value){
    $legacy=!str_starts_with((string)$value,'v1:');
    $rights=[];
    foreach(ADMIN_MODULES as $key=>[$label,$allowed]){
        if ($legacy && $key==='members') { $rights[$key]=0; continue; }
        $bits=$legacy ? ($key==='settings' && $value!=='settings'?0:$allowed)
            : hexdec($value[3+count($rights)]??'0');
        $rights[$key]=$bits & $allowed;
    }
    return $rights;
}
function encode_rights($posted){
    $code='v1:';
    foreach(ADMIN_MODULES as $key=>[$label,$allowed]){
        $bits=0;
        foreach(ADMIN_ACTIONS as $action=>$bit) if(isset($posted[$key][$action])) $bits|=$bit;
        $code.=dechex(($bits&1)?($bits&$allowed):0);
    }
    return $code;
}
function admin_can($module,$action='view'){
    $ci =& get_instance();
    if($ci->load->get_var('superAdmin')) return true;
    if($module==='admins') return true; // Own profile only, enforced by Panel::account.
    $bits=$ci->load->get_var('rights')[$module]??0;
    return ($bits & 1) && ($bits & ADMIN_ACTIONS[$action]);
}
function admin_require($module,$action='view'){
    if(!admin_can($module,$action)) show_error($module==='settings'?'Settings access required.':'You do not have permission for this action.',403);
}
function admin_gate(){
    $ci =& get_instance();
    $controller=strtolower($ci->router->fetch_class());
    $method=strtolower($ci->router->fetch_method());
    if($controller==='login' && $method==='index') return;
    $id=$ci->input->post('id');
    if($id!==null && (!is_string($id) || ($id!=='' && !preg_match('/^(0|[1-9][0-9]*)$/D',$id)))) show_error('Invalid record.',400);
    $action=empty($id)?'add':'edit';
    if($controller==='panel'){
        switch($method){
            case 'index':
                if($ci->input->get('q')!==null || $ci->input->get('state')!==null) admin_require('bookings');
                elseif(!admin_can('overview')) redirect(admin_can('bookings')?'admin/panel/index?state=all':'admin/panel/admins');
                break;
            case 'activity': admin_require('activity'); break;
            case 'status': admin_require('bookings','edit'); break;
            case 'features': admin_require('features'); break;
            case 'feature': admin_require('features',$action); break;
            case 'remove_feature': admin_require('features','delete'); break;
            case 'settings': admin_require('settings',$ci->input->method()==='post'?'edit':'view'); break;
            case 'admins': case 'account': break;
            default: show_404();
        }
        return;
    }
    if($controller==='members'){
        admin_require('members',match($method){'index'=>'view','save'=>$action,'remove'=>'delete',default=>'view'});
        return;
    }
    if($controller==='videos'){
        if($method==='import') admin_require('videos','add');
        elseif($method==='save') admin_require('videos',$id && $ci->input->post('remove')==='yes'?'delete':$action);
        else admin_require('videos');
        return;
    }
    if($controller==='common_controller' && $method==='index') redirect('admin/panel');
    $module=match($controller){
        'common_controller'=>str_contains($method,'bank')?'bank':'poojas',
        'slider'=>str_contains($method,'scroll')?'notices':'sliders',
        'events'=>'events',default=>null
    };
    if(!$module) show_404();
    if(str_contains($method,'delete')){
        admin_require($module,'delete');
        panel_post();
        if(!ctype_digit((string)$ci->uri->rsegment(3))) show_404();
    } elseif(in_array($method,['create_bank','create_poojas','scroll_insert','events_insert','slider_insert'],true)){
        admin_require($module,$action);
        panel_post();
    } elseif(in_array($method,['bank','poojas_create','scroll_create','events_create','slider_create'],true)){
        admin_require($module,$ci->uri->rsegment(3)?'edit':'add');
    } else admin_require($module);
}
