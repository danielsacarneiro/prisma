<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "1<br>";

require_once 'wp-load.php';

echo "2<br>";

require_once 'wp-admin/includes/admin.php';

echo "3<br>";