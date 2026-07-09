<?php
include_once("../../config_lib.php");
include_once (caminho_funcoes . "demanda/biblioteca_htmlDemanda.php");


$chaveTpDemandaContrato = @$_GET ["chave"];
//$vo = new voDemanda();
//echooAdmin($chaveTpDemandaContrato);
//$array = explode ( CAMPO_SEPARADOR, $chave );

/*$ano = $array[0];
$setor = $array[1];
$tipo = $array[2];
$idchaveresp = $array[3];*/

echo getRetornoHTMLProximoResponsavelDemanda($chaveTpDemandaContrato);

?>