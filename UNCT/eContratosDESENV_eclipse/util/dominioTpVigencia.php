<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioTpVigencia extends dominio{	
	static $CD_OPCAO_VIGENTES = 1;
	static $CD_OPCAO_NAO_VIGENTES = 2;
	static $CD_OPCAO_FUTURA = 3;
	static $CD_OPCAO_VIGENCIA_VALIDA = 4;
	static $CD_OPCAO_VIGENCIA_INVALIDA = 5;
	
	static $DS_OPCAO_VIGENTES = "Vigentes";
	static $DS_OPCAO_NAO_VIGENTES = "Não vigentes";
	static $DS_OPCAO_FUTURA = "Futura";
	static $DS_OPCAO_VIGENCIA_VALIDA = "Válidos";
	static $DS_OPCAO_VIGENCIA_INVALIDA = "INválidos";
	// ...............................................................
	// Construtor
	static function getColecao(){
		return array(
				constantes::$CD_OPCAO_TODOS => constantes::$DS_OPCAO_TODOS,
				self::$CD_OPCAO_VIGENTES => self::$DS_OPCAO_VIGENTES ,
				self::$CD_OPCAO_NAO_VIGENTES => self::$DS_OPCAO_NAO_VIGENTES,
				self::$CD_OPCAO_FUTURA => self::$DS_OPCAO_FUTURA,
				self::$CD_OPCAO_VIGENCIA_VALIDA => self::$DS_OPCAO_VIGENCIA_VALIDA,
				self::$CD_OPCAO_VIGENCIA_INVALIDA => self::$DS_OPCAO_VIGENCIA_INVALIDA,
		);
	}
	
	static function getColecaoSimples(){
		return array(
				constantes::$CD_OPCAO_TODOS => constantes::$DS_OPCAO_TODOS,
				self::$CD_OPCAO_VIGENTES => self::$DS_OPCAO_VIGENTES ,
				self::$CD_OPCAO_NAO_VIGENTES => self::$DS_OPCAO_NAO_VIGENTES,
		);
	}
	
	static function getColecaoComVazio(){
		/*$array1 = array(
				"" => constantes::$DS_OPCAO_SELECIONE,
		);
		$array2= static::getColecao();
		
		return array_merge($array1, $array2);*/
		return static::getColecao();
	}

}
?>