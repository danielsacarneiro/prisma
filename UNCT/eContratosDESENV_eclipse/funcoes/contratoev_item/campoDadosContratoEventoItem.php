<?php
include_once ("../../config_lib.php");
include_once (caminho_funcoes . "contrato/biblioteca_htmlContrato.php");

//a instancia abaixo serve para importar o dominiotpdoc
$voconsumo = new voContratoConsumoItem();
$chave = @$_GET ["chave"];

$arrayConsumo = explode(constantes::$CD_CAMPO_SEPARADOR_AUXILIAR, $chave);
$tpdoc = $arrayConsumo[11];

$array = explode(constantes::$CD_CAMPO_SEPARADOR, $chave);
//varDumpAdmin($array);

if(array_key_exists($tpdoc, dominioTpDocConsumo::getColecao())){
	//varDumpAdmin($chave);
	echo getDadosContratoItemConsumo($chave, $tpdoc);
}else{
	echo getDadosContratoEventoItem($chave);
}
