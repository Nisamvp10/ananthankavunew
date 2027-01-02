<?php defined('BASEPATH') OR exit('No direct script access allowed');
$assigned=$a?admin_rights($a->permission):[]; ?>
<fieldset class="permissions"><legend>Menu permissions</legend>
<p>View shows the menu. Turn it off to revoke all actions in that row. Booking edits include completion and reopening.</p>
<table><thead><tr><th>Menu</th><th>View</th><th>Add</th><th>Edit</th><th>Delete</th></tr></thead><tbody>
<?php foreach(ADMIN_MODULES as $module=>[$label,$mask]): ?>
<tr><th scope="row"><?=$label?></th>
<?php foreach(ADMIN_ACTIONS as $action=>$bit): ?>
<td><?php if($mask & $bit): ?><input type="checkbox" aria-label="<?=$label.' '.$action?>" name="rights[<?=$module?>][<?=$action?>]" <?=($assigned[$module]??0)&$bit?'checked':''?>><?php else: ?>—<?php endif ?></td>
<?php endforeach ?></tr><?php endforeach ?>
</tbody></table><small>Account management and logo uploads are reserved for the Super Admin. Everyone can edit their own profile.</small></fieldset>
