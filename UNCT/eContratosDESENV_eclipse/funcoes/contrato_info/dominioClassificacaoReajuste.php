<?php
include_once (caminho_util . "dominio.class.php");
class dominioClassificacaoReajuste extends dominio {	
	static $CD_CCT = 'C';
	static $CD_INDICE = 'I';
	static $CD_PLANILHA_OBRAS = 'O';
	static $CD_TARIFA = 'T';
	
	static $DS_CCT = 'CCT';
	static $DS_INDICE = 'Índice';
	static $DS_PLANILHA_OBRAS = 'Planilha.Obras';
	static $DS_TARIFA = 'Tarifa';	
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = $this->getColecao ();
	}

	// ...............................................................
	// Funcoes
	static function getColecao() {
	    return array (
	            self::$CD_CCT => self::$DS_CCT,
	            self::$CD_INDICE => self::$DS_INDICE,
	            self::$CD_PLANILHA_OBRAS => self::$DS_PLANILHA_OBRAS,
	            self::$CD_TARIFA => self::$DS_TARIFA,
	    );
	}
	
}