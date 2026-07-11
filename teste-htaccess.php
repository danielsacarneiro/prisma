<?php
$htaccess = __DIR__ . '/.htaccess';
if (!file_exists($htaccess)) {
    echo "O arquivo .htaccess NÃO existe.<br>";
} else {
    echo is_writable($htaccess) ? ".htaccess existe e é gravável.<br>" : ".htaccess existe mas NÃO é gravável.<br>";
}
echo is_writable(__DIR__) ? "Pasta raiz é gravável.<br>" : "Pasta raiz NÃO é gravável.<br>";