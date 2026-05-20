<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioCaracteristicasSistemasExternos extends dominio{
	static $CD_NAO_VALIDA_DISPENSA = 1;
	
	static $DS_NAO_VALIDA_DISPENSA = "Não.Valida.Dispensa";
		
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return array(				
		        self::$CD_NAO_VALIDA_DISPENSA => self::$DS_NAO_VALIDA_DISPENSA,
		);
	}	
	
	static function getColecaoPermissaoCaracteristicasUsuario() {
	    $colecaoNaoValidaFator = array(dominioUsuarioCaracteristicas::$CD_CHEFE,dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1);
	    $retorno = array (
	            static::$CD_NAO_VALIDA_DISPENSA => getArrayComoStringCampoSeparador($colecaoNaoValidaFator),
	    );
	    
	    return $retorno;
	}	
	
}
?>