<?php
include_once("../../config_lib.php");

$vousu = new voUsuarioInfo();

$chave = @$_GET ["chave"];
//varDumpAdmin($chave );


/*$ano = $array[0];
$setor = $array[1];
$tipo = $array[2];*/
$array[3] = $chave;

echo imprimelistarUsuarioSEI($array);

?>