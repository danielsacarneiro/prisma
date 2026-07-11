<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'wp-load.php';

global $wp_db_version;

echo "Versão do banco (salva nas opções): " . get_option('db_version') . "<br>";
echo "Versão esperada pelos arquivos (\$wp_db_version): " . $wp_db_version . "<br>";
echo "É multisite? " . (is_multisite() ? "SIM" : "NÃO") . "<br>";
echo "Versão do WordPress (segundo wp_get_wp_version, se existir): " . (function_exists('get_bloginfo') ? get_bloginfo('version') : 'n/d') . "<br>";