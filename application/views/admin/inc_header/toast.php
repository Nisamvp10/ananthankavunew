<?php
$key=($page??'')==='login'?'login_error':(isset($page)?'notice':'xmsg');
$msg=$this->session->flashdata($key);
$this->session->unset_userdata($key);
if($msg): ?>
<div role="status" data-admin-toast><?=html_escape($msg)?><button type="button" aria-label="Dismiss">×</button></div>
<?php endif ?>
<script defer src="<?=base_url()?>assets/admin-nav.js?v=3"></script>
