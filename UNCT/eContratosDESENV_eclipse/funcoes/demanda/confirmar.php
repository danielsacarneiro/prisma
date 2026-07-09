<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_vos."voDemandaTramitacao.php");

inicioComValidacaoUsuario(true);
$vo = new voDemandaTramitacao();
//varDumpAdmin($vo);

redirecionarConfirmarVO($vo);

?>