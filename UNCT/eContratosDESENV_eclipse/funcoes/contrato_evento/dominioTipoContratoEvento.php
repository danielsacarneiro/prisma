<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");
include_once (caminho_funcoes . "demanda/dominioTipoDemandaContrato.php");

class dominioTipoContratoEvento extends dominioTipoDemandaContrato {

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
		
		$array1 = static::getColecaoAlteraValores();
		
		$array2 = array (
				dominioTipoDemandaContrato::$CD_TIPO_ALTERACAO_VIGENCIA => dominioTipoDemandaContrato::$DS_TIPO_ALTERACAO_VIGENCIA,
				dominioTipoDemandaContrato::$CD_TIPO_MODIFICACAO_LOTE => dominioTipoDemandaContrato::$DS_TIPO_MODIFICACAO_LOTE,
				dominioTipoDemandaContrato::$CD_TIPO_MATER => dominioTipoDemandaContrato::$DS_TIPO_MATER,				
		);
		
		//o array_merge da erro nao detectado
		$retorno = array_merge_keys($array1, $array2);
		//var_dump($temp);
		
		return $retorno;
	}
	
	static function getColecaoAlteraValores() {	
		return dominioTipoDemandaContrato::getColecaoAlteraValorContrato();	
	}
	
	static function getColecaoAcrescimoSupressao() {		
		$retorno = array (
				dominioTipoDemandaContrato::$CD_TIPO_ACRESCIMO => dominioTipoDemandaContrato::$DS_TIPO_ACRESCIMO,
				dominioTipoDemandaContrato::$CD_TIPO_SUPRESSAO => dominioTipoDemandaContrato::$DS_TIPO_SUPRESSAO,
		);
	
		return $retorno;
	}
		
	/**
	 * tabela de cores html https://celke.com.br/artigo/tabela-de-cores-html-nome-hexadecimal-rgb
	 * @param unknown $tipo
	 * @return string
	 */
	static function getCorTipoEvento($tipo) {
		$cor = "";
		if ($tipo == static::$CD_TIPO_REAJUSTE) {
			$cor = "green";
		} else if ($tipo == static::$CD_TIPO_ACRESCIMO) {
			$cor = "blue";
		} else if ($tipo == static::$CD_TIPO_SUPRESSAO) {
			$cor = "red";
		} else if ($tipo == static::$CD_TIPO_PRORROGACAO) {
			$cor = "Chocolate";
		} else if ($tipo == static::$CD_TIPO_REEQUILIBRIO || $tipo == static::$CD_TIPO_REVISAO) {
			$cor = "Olive";
		}
	
		return $cor;
	}	
}
