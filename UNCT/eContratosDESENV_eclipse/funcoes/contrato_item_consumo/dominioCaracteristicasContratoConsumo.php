<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioCaracteristicasContratoConsumo extends dominio {
	static $CD_SALDO_LIVRE_FATURA = "01";
	static $DS_SALDO_LIVRE_FATURA = "Saldo.Livre.Fatura";
	
	static $CD_SALDO_TESOURO = "02";
	static $DS_SALDO_TESOURO = "Tesouro";
	
	static $CD_SALDO_PROFISCO = "03";
	static $DS_SALDO_PROFISCO = "Profisco";
	
	static function getColecao() {	
		$retorno = array (
				static::$CD_SALDO_LIVRE_FATURA => self::$DS_SALDO_LIVRE_FATURA,
				static::$CD_SALDO_TESOURO => self::$DS_SALDO_TESOURO,
				static::$CD_SALDO_PROFISCO => self::$DS_SALDO_PROFISCO,
		);		
		return $retorno;
	}
		
	static function getColecaoFonteRecurso() {
		$retorno = array (					
					static::$CD_SALDO_TESOURO,
					static::$CD_SALDO_PROFISCO);				

		return $retorno;
	}
}
