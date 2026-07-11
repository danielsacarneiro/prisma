<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "1<br>"; flush();
require_once 'wp-load.php';
echo "2<br>"; flush();

$valor = get_option('db_upgraded');
echo "3 - valor: "; var_dump($valor); flush();

echo "4<br>"; flush();