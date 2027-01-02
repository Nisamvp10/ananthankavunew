<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Legacy reset links have been retired. Password changes require an authenticated admin.
class Signup_verify extends CI_Controller {
    public function _remap($method){ redirect('admin/login'); }
}
