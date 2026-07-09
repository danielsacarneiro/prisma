<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioCaracteristicasARP extends dominio {
	static $CD_CONTRATO_ARP_CORPORATIVA = "03";
	static $DS_CONTRATO_ARP_CORPORATIVA = "Corporativa";
	
	static $CD_POSSUI_INTERVENIENTE = "04";
	static $DS_POSSUI_INTERVENIENTE = "Tem.Interveniente";
	
	static $CD_LICITANTE_REMANESCENTE = "05";
	static $DS_LICITANTE_REMANESCENTE = "Remanescente";
	
	static $CD_UG_PARTICIPANTE = "06";
	static $DS_UG_PARTICIPANTE = "Participante";
	
	static $CD_UG_PARTICIPANTE_NAO = "07";
	static $DS_UG_PARTICIPANTE_NAO = "NÃO.Participante";
	
	static function getColecao() {
		$retorno = array (
				//static::$CD_CONTRATO_PADRONIZADO_PGE=> self::$DS_CONTRATO_PADRONIZADO_PGE,
				//static::$CD_POSSUI_INTERVENIENTE => self::$DS_POSSUI_INTERVENIENTE,
				static::$CD_CONTRATO_ARP_CORPORATIVA=> self::$DS_CONTRATO_ARP_CORPORATIVA,
		        static::$CD_UG_PARTICIPANTE=> self::$DS_UG_PARTICIPANTE,
		        static::$CD_UG_PARTICIPANTE_NAO=> self::$DS_UG_PARTICIPANTE_NAO,
				static::$CD_LICITANTE_REMANESCENTE=> self::$DS_LICITANTE_REMANESCENTE,
		);

		return $retorno;
	}
	
	static function getColecaoConsulta() {
		$array1 = static::getColecao();
		$array2 = array (
				constantes::$CD_OPCAO_NENHUM => constantes::$DS_OPCAO_NENHUM,
		);
		$retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);
		return $retorno;
	}	
	
}
