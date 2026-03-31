<?php
include_once (caminho_util . "dominio.class.php");
class dominioTipoReajuste extends dominio {
	static $CD_REAJUSTE_MONTANTE_A= 'A';
	static $CD_REAJUSTE_MONTANTE_B= 'B';
	static $CD_REAJUSTE_MONTANTE_B_INDICE= 'C';
	static $CD_REAJUSTE_AMBOS = 'S';
	static $CD_REAJUSTE_OUTROS = 'N';
	
	static $DS_REAJUSTE_MONTANTE_A= 'Mont.A/CCT';
	static $DS_REAJUSTE_MONTANTE_B= 'Mont.B/CCT';
	static $DS_REAJUSTE_MONTANTE_B_INDICE= 'Mont.B/Índice';
	static $DS_REAJUSTE_AMBOS = 'Ambos/CCT';
	static $DS_REAJUSTE_OUTROS = 'Outros índices';
	
	/*static $CD_CCT = '1';
	static $CD_INDICE = '2';
	static $CD_PLANILHA_OBRAS = '3';
	static $CD_TARIFA = '4';
	
	static $DS_CCT = 'CCT';
	static $DS_INDICE = 'Índice';
	static $DS_PLANILHA_OBRAS = 'Planilha.Obras';
	static $DS_TARIFA = 'Tarifa';*/	
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = $this->getColecao ();
	}

	// ...............................................................
	// Funcoes
	static function getColecao() {
		return array (
				self::$CD_REAJUSTE_MONTANTE_A => self::$DS_REAJUSTE_MONTANTE_A,
				self::$CD_REAJUSTE_MONTANTE_B => self::$DS_REAJUSTE_MONTANTE_B,
				self::$CD_REAJUSTE_AMBOS => self::$DS_REAJUSTE_AMBOS,
				self::$CD_REAJUSTE_MONTANTE_B_INDICE => self::$DS_REAJUSTE_MONTANTE_B_INDICE,
				self::$CD_REAJUSTE_OUTROS => self::$DS_REAJUSTE_OUTROS,
		);
	}
	
	/*static function getColecaoNova() {
	    return array (
	            self::$CD_CCT => self::$DS_CCT,
	            self::$CD_INDICE => self::$DS_INDICE,
	            self::$CD_PLANILHA_OBRAS => self::$DS_PLANILHA_OBRAS,
	            self::$CD_TARIFA => self::$DS_TARIFA,
	    );
	}*/
	
}