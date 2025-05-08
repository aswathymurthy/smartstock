<?php
ob_start();
session_start();
include("wc-admin/inc/config.php");
include("wc-admin/inc/functions.php");
include("wc-admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
?>
