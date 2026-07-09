<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioTpFila extends dominio {
	static $ID_RESPONSAVEL = 1;
	static $ID_APOIO = 2;
	static $ID_JURIDICO = 3;
	static $ID_REVISOR = 4;	
	static $ID_REVISOR_JURIDICO = 5;
	
	static $DS_RESPONSAVEL = "Responsavel";
	static $DS_APOIO = "Apoio";
	static $DS_JURIDICO = "Juridico";
	static $DS_REVISOR = "Revisor";
	static $DS_REVISOR_JURIDICO = "Revisor.Juridico";
	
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
		$retorno = array (
				static::$ID_APOIO => static::$DS_APOIO,
				static::$ID_RESPONSAVEL => static::$DS_RESPONSAVEL,
				static::$ID_REVISOR => static::$DS_REVISOR,				
				static::$ID_JURIDICO => static::$DS_JURIDICO,
				static::$ID_REVISOR_JURIDICO => static::$DS_REVISOR_JURIDICO,				
		);
				
		return $retorno;
	}
	
	private static function getColecaoColunaBanco() {
		$retorno = array (
				voDemanda::$nmAtrCdPessoaRespApoio=>static::$ID_APOIO,
				voDemanda::$nmAtrCdPessoaRespATJA =>static::$ID_JURIDICO,				
				voDemanda::$nmAtrCdPessoaRespRevisor =>static::$ID_REVISOR,
				voDemanda::$nmAtrCdPessoaRespRevisorATJ =>static::$ID_REVISOR_JURIDICO,
				voDemanda::$nmAtrCdPessoaRespUNCT=>static::$ID_RESPONSAVEL,
		);
	
		return $retorno;
	}
	
	private static function getColecaoCaracteristicaPorTpFila() {
		$retorno = array (
				static::$ID_APOIO => dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO,
				static::$ID_RESPONSAVEL => dominioUsuarioCaracteristicas::$CD_ASSESSOR_GEAC,
				static::$ID_REVISOR => dominioUsuarioCaracteristicas::$CD_REVISAO_DEMANDA,
				static::$ID_JURIDICO => dominioUsuarioCaracteristicas::$CD_ATJA,
				static::$ID_REVISOR_JURIDICO => array(dominioUsuarioCaracteristicas::$CD_REVISAO_DEMANDA, dominioUsuarioCaracteristicas::$CD_ATJA),
		);
	
		return $retorno;
	}
	
	static function getTpFilaPorTpResponsavel($coluna){
		$array = static::getColecaoColunaBanco(); 
		$retorno = $array[$coluna];
		//throw new excecaoGenerica(" $coluna & $retorno ");
		return $retorno;
	}
	
	static function getColunaRespPorTpFila($tpfila){
		$array = static::getColecaoColunaBanco();
		$retorno = array_search($tpfila, $array);
		//throw new excecaoGenerica(" $coluna & $retorno ");
		return $retorno;
	}
	
	static function getCaracteristicaUsuPorTpFila($tpfila){
		$array = static::getColecaoCaracteristicaPorTpFila()[$tpfila];
		//throw new excecaoGenerica(" $coluna & $retorno ");
		return $array;
	}
	
	
}
