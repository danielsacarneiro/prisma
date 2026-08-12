<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioCaracteristicasContratoInfo extends dominio {
	static $CD_CONTRATO_PADRONIZADO_PGE = "01";
	static $DS_CONTRATO_PADRONIZADO_PGE = "Parecer.Referencial.PGE";

	/*static $CD_CONTRATO_ARP = "02";
	static $DS_CONTRATO_ARP = "ARP(legado)";
	
	static $CD_CONTRATO_ARP_CORPORATIVA = "03";
	static $DS_CONTRATO_ARP_CORPORATIVA = "ARP.Corporativa";*/
	
	static $CD_POSSUI_INTERVENIENTE = "04";
	static $DS_POSSUI_INTERVENIENTE = "Tem.Interveniente";
	
	static $CD_LICITANTE_REMANESCENTE = "05";
	static $DS_LICITANTE_REMANESCENTE = "Remanescente";
	
	static $CD_CONTRATO_SUIGENERIS = "06";
	static $DS_CONTRATO_SUIGENERIS = "<i>sui generis</i>";
	
	static $CD_PROFISCO_EX_ANTE = "08";
	static $DS_PROFISCO_EX_ANTE = "<i>Ex.ante</i>";

	static $CD_PROFISCO_EX_POST = "09";
	static $DS_PROFISCO_EX_POST = "<i>Ex.post</i>";
	
	static $CD_CONTRATO_NAO_CONTINUO = "07";
	static $DS_CONTRATO_NAO_CONTINUO = "Descontínuo";
			
	static $CD_CONTRATO_DESCENTRALIZADO_SAD = "10";
	static $DS_CONTRATO_DESCENTRALIZADO_SAD = "Descentralizado";
	
	static $CD_CONTRATO_POR_LOTE = "11";
	static $DS_CONTRATO_POR_LOTE = "Por.Lote";
	
	static $CD_CONTRATO_SEM_IMPACTO_FIN = "12";
	static $DS_CONTRATO_SEM_IMPACTO_FIN = "Sem.Impacto.Financeiro";
	
	static $CD_CONTRATO_FONTES_MULTIPLAS = "13";
	static $DS_CONTRATO_FONTES_MULTIPLAS = "Fontes.Múltiplas";
	
	static $CD_IN_ESCOPO = "in_escopo";
	static $CD_IN_CREDENCIAMENTO = "in_credenciamento";
	static $CD_IN_SERA_PRORROG = "in_seraprorrog";

	static $DS_IN_ESCOPO = "Escopo";
	static $DS_IN_CREDENCIAMENTO = "Credenciamento";
	static $DS_IN_SERA_PRORROG = "Será.Prorrog";
	
	static function getColecao() {
		$array2 = static::getColecaoMomentoValidacaoPROFISCO();
		
		$array3 = array (
				//static::$CD_CONTRATO_PADRONIZADO_PGE=> self::$DS_CONTRATO_PADRONIZADO_PGE,
				//static::$CD_POSSUI_INTERVENIENTE => self::$DS_POSSUI_INTERVENIENTE,
				//static::$CD_CONTRATO_ARP=> self::$DS_CONTRATO_ARP,
				//static::$CD_CONTRATO_ARP_CORPORATIVA=> self::$DS_CONTRATO_ARP_CORPORATIVA,
				static::$CD_LICITANTE_REMANESCENTE=> self::$DS_LICITANTE_REMANESCENTE,
				static::$CD_CONTRATO_DESCENTRALIZADO_SAD => self::$DS_CONTRATO_DESCENTRALIZADO_SAD,				
				static::$CD_CONTRATO_NAO_CONTINUO => self::$DS_CONTRATO_NAO_CONTINUO,
		        static::$CD_CONTRATO_FONTES_MULTIPLAS => self::$DS_CONTRATO_FONTES_MULTIPLAS,
		        static::$CD_CONTRATO_POR_LOTE => self::$DS_CONTRATO_POR_LOTE,
		        static::$CD_CONTRATO_SEM_IMPACTO_FIN => self::$DS_CONTRATO_SEM_IMPACTO_FIN,		        
		        static::$CD_CONTRATO_SUIGENERIS => self::$DS_CONTRATO_SUIGENERIS,
		);
		
		$retorno = array_merge_keys($array2, $array3);

		return $retorno;
	}
	
	static function getColecaoMomentoValidacaoPROFISCO() {
		$retorno = array (
				static::$CD_PROFISCO_EX_ANTE => self::$DS_PROFISCO_EX_ANTE,
				static::$CD_PROFISCO_EX_POST => self::$DS_PROFISCO_EX_POST,
		);
	
		return $retorno;
	}
	
	static function getColecaoAtributosContratoInfo() {
		$retorno = array (
				static::$CD_IN_ESCOPO=> self::$DS_IN_ESCOPO,
				static::$CD_IN_CREDENCIAMENTO => self::$DS_IN_CREDENCIAMENTO,
				static::$CD_IN_SERA_PRORROG => self::$DS_IN_SERA_PRORROG,
		);
	
		return $retorno;
	}
	
	/*static function getColecaoARP() {
		$retorno = array (
				static::$CD_CONTRATO_ARP,
				//static::$CD_CONTRATO_ARP_CORPORATIVA,
		);
	
		return $retorno;
	}*/	

}
