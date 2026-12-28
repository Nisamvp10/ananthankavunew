<?php if($msg=$this->session->flashdata('xmsg')): ?>
<div role="status" class="notice"><?=htmlspecialchars($msg,ENT_QUOTES,'UTF-8')?></div>
<?php endif ?>
