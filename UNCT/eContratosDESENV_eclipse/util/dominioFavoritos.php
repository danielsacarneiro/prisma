<?php
include_once(caminho_util. "dominio.class.php");

Class dominioFavoritos extends dominio{

	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return array(
				new voDemanda(),
		);
	}

	static function getColecaoGEAC(){
		$retorno = static::getColecao();
		$retorno[] = new vocontrato();
		$retorno[] = new voContratoInfo();
		$retorno[] = array(voContratoInfo::getNmFuncaoConsolidacao(), voContratoInfo::getTituloJSPConsolidacao());
		$retorno[] = new vopessoa();
		return $retorno;
	}	

}
?>