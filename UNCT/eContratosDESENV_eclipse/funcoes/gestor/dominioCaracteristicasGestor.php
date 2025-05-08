<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioCaracteristicasGestor extends dominio {
	static $CD_ORGAO_SEFAZ = 79;
	
	static $CD_ORGAO_LICITANTE = 1;
	static $DS_ORGAO_LICITANTE = "Licitante";

	static $CD_ORGAO_EXTERNO_PE = 2;
	static $DS_ORGAO_EXTERNO_PE = "Órgão.Externo.PE";
	
	static function getColecao() {
		$retorno = array (
				static::$CD_ORGAO_LICITANTE => self::$DS_ORGAO_LICITANTE,
				static::$CD_ORGAO_EXTERNO_PE => self::$DS_ORGAO_EXTERNO_PE,
		);

		return $retorno;
	}

}

class dominioCaracteristicasOrgao extends dominioCaracteristicasGestor {
}
