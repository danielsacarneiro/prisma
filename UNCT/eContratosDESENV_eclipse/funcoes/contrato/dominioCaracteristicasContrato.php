<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");
include_once (caminho_funcoes . "demanda/dominioTipoDemandaContrato.php");

class dominioCaracteristicasContrato extends dominioTipoDemandaContrato {
	static $CD_CARAC_SUBSTITUICAO = "SUBS";

	static function getColecaoConsulta() {
		$array1 = static::getColecao();
		$array2 = array (
				constantes::$CD_OPCAO_NENHUM => constantes::$DS_OPCAO_NENHUM,
				//constantes::$CD_OPCAO_EXCETO => constantes::$DS_OPCAO_EXCETO,
		);
		$retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);
		
		return $retorno;
	}
		
	static function getColecao() {		
		return dominioTipoDemandaContrato::getColecaoCaracteristicasContrato();
	}	
	
	static function getColecaoNaoPermitidaApost(){
	    $colecaoValidaCaracTermo = dominioTipoDemandaContrato::getColecaoDemandaContratoExecucaoObrigatorio(false, false, false);
	    $colecaoValidaCaracTermo = array_diff($colecaoValidaCaracTermo, dominioTipoDemandaContrato::getColecaoAlteraVLUnitario());
	    $colecaoValidaCaracTermo = array_keys($colecaoValidaCaracTermo);	    
	    return $colecaoValidaCaracTermo;
	}
	
}
