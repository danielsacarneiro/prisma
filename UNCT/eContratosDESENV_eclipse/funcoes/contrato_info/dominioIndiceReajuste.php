<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioIndiceReajuste extends dominio {
	static $CD_INPC = 1;	
	static $CD_IPCA = 2;
	static $CD_INCC = 3;
	static $CD_OUTROS = 99;
	
	static $DS_INPC = "INPC";
	static $DS_IPCA = "IPCA";
	static $DS_INCC = "INCC";
	static $DS_OUTROS = "OUTROS";
	
	static function getColecao() {
		$retorno = array (
				static::$CD_INPC => self::$DS_INPC,
				static::$CD_IPCA=> self::$DS_IPCA,
				static::$CD_INCC => self::$DS_INCC,
				STATIC::$CD_OUTROS => STATIC::$DS_OUTROS
		);

		return $retorno;
	}
	
	private static function getColecaoCodigoBCBApi() {
	    $retorno = array (
	            static::$CD_INPC => 188,
	            static::$CD_IPCA=> 433,
	    );
	    
	    return $retorno;
	}
	
	static function getCodigoBCBApi($cd) {
	    return static::getColecaoCodigoBCBApi()[$cd];
	}	

}
