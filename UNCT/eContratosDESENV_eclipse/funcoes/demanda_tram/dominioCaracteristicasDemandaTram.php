<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioCaracteristicasDemandaTram extends dominio{
	static $CD_ENVIAR_DOC_SEI = 1;
	static $CD_ENVIAR_DOC_SEI_REGISTRO = 2;
	//static $CD_SALVAR_DESPACHO_SEI = 3;
	static $CD_ENCAMINHAR_SEI = 3;

	static $DS_ENVIAR_DOC_SEI = "SEI.Demanda";
	static $DS_ENVIAR_DOC_SEI_REGISTRO = "SEI.Registro";
	//static $DS_SALVAR_DESPACHO_SEI = "Envio.SEI";
	static $DS_ENCAMINHAR_SEI = "Encaminhar.SEI";
	
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		return array(
				self::$CD_ENVIAR_DOC_SEI => self::$DS_ENVIAR_DOC_SEI,
				self::$CD_ENVIAR_DOC_SEI_REGISTRO => self::$DS_ENVIAR_DOC_SEI_REGISTRO,				
				self::$CD_ENCAMINHAR_SEI => self::$DS_ENCAMINHAR_SEI,
		        //self::$CD_SALVAR_DESPACHO_SEI => self::$DS_SALVAR_DESPACHO_SEI,
		);
	}

}
?>