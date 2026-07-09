<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

inicioComValidacaoUsuario(true);

$vo = new voARP();
$vo->getDadosFormulario();

//varDumpAdmin($vo);

redirecionarConfirmarVO($vo);
?>