<?php
if (session_status() === PHP_SESSION_NONE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>isset($_SERVER['HTTPS'])]); session_start(); }
function app_url($p=''){ return '/customer-loyalty-rewards/'.ltrim($p,'/'); }
