<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioCaracteristicasContratoEvento extends dominio {
	static $CD_NAOVALIDA_FATOR = "01";	
	static $DS_NAOVALIDA_FATOR = "Nao.Valida.Fator";
	
	static $CD_COMPENSACAO = "02";
	static $DS_COMPENSACAO = "Compensado?";

	static $CD_QUALITATIVO = "03";
	static $DS_QUALITATIVO = "Qualitativo";
	
	static function getColecao() {
		$retorno = array (
				static::$CD_NAOVALIDA_FATOR => self::$DS_NAOVALIDA_FATOR,
				static::$CD_COMPENSACAO => self::$DS_COMPENSACAO,
				static::$CD_QUALITATIVO => self::$DS_QUALITATIVO,
		);

		return $retorno;
	}
	
	static function getColecaoPermissaoCaracteristicasUsuario() {
		$colecaoNaoValidaFator = array(dominioUsuarioCaracteristicas::$CD_CHEFE,dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1);
		$retorno = array (
				static::$CD_NAOVALIDA_FATOR => getArrayComoStringCampoSeparador($colecaoNaoValidaFator),
		);
	
		return $retorno;
	}
	
}
