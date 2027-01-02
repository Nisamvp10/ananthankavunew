<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<form class="row audit" action="<?=$p?>activity">
<label>User<select name="actor_id"><option value="">All users</option><?php foreach($people as $person): ?><option value="<?=(int)$person->log_id?>" <?=$filters['actor_id']==$person->log_id?'selected':''?>><?=$e($person->user_name)?></option><?php endforeach ?></select></label>
<label>Action<select name="action"><option value="">All actions</option><?php foreach(['Login','Add','Edit','Delete'] as $action): ?><option <?=$filters['action']===$action?'selected':''?>><?=$action?></option><?php endforeach ?></select></label>
<label>Date (IST)<input type="date" name="day" value="<?=$e($filters['day'])?>"></label>
<button>Filter</button><a class="pill" href="<?=$p?>activity">Reset</a></form>
<article class="audit"><table><thead><tr><th>Time · IST</th><th>User</th><th>Action</th><th>Section</th><th>Details</th></tr></thead><tbody>
<?php foreach(array_slice($rows,0,30) as $log): ?><tr>
<td><?=$e($log->occurred)?></td><td><?=$e($log->actor)?></td><td><span class="tag <?=$log->action==='Login'?'done':''?>"><?=$e($log->action)?></span></td>
<td><?=$e($log->area)?></td><td><?=$log->record_id?'#'.(int)$log->record_id.' ':''?><?=$e($log->summary)?></td>
</tr><?php endforeach ?></tbody></table><?php if(!$rows): ?><p>No matching activity.</p><?php endif ?></article>
<?php foreach(['Previous'=>$offset-30,'Next'=>$offset+30] as $label=>$start) if($start>=0 && ($start<$offset || count($rows)>30)): ?>
<a class="pill" href="<?=$p?>activity?<?=$e(http_build_query($filters+['offset'=>$start]))?>"><?=$label?></a><?php endif ?>
