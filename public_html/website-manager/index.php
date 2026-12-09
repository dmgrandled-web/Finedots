<?php
require __DIR__ . '/includes/bootstrap.php';
header('Location: ' . (cms_user() ? url('dashboard') : url('login')));
exit;
