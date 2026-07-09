<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioCaracteristicasPL extends dominio {
	static $CD_REGISTRO_PRECOS = "RP";
	static $DS_REGISTRO_PRECOS = "Registro.Preços";
	
	static function getColecao() {
		$retorno = array (
				static::$CD_REGISTRO_PRECOS => static::$DS_REGISTRO_PRECOS ,
		);

		return $retorno;
	}
	
}
