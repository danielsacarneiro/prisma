<?php
include_once (caminho_util . "dominio.class.php");
class dominioTipoSolicCompra extends dominio {
		
	static $CD_TIPO_TERMO_REFERENCIA = 1;
	static $CD_TIPO_AQUISICAO = 2;
	static $CD_TIPO_COTACAO_PRECO = 3;
	
	static $CD_TIPO_ANALISE_MAPA_PRECO = 4;
	static $CD_TIPO_REALIZAR_CP = 5;
	static $CD_TIPO_CADASTRO_EFISCO = 6;
	
	static $CD_TIPO_PUBLICACAO = 7;
	static $CD_TIPO_PESQUISA_PRECO = 8;
	static $CD_TIPO_MAPA_PRECOS = 9;
	
	static $DS_TIPO_TERMO_REFERENCIA = "Termo.Referência";
	static $DS_TIPO_AQUISICAO = "Cadastro.SC/SA";
	static $DS_TIPO_COTACAO_PRECO = "Cotação.PEI";
	
	static $DS_TIPO_ANALISE_MAPA_PRECO = "Análise.Mapa.Preços";
	static $DS_TIPO_REALIZAR_CP = "Compra.Direta";
	static $DS_TIPO_CADASTRO_EFISCO = "Cadastro.Efisco";
	
	static $DS_TIPO_PUBLICACAO = "Publicação.DOE";
	static $DS_TIPO_PESQUISA_PRECO = "Pesquisa.Preço.Público";
	static $DS_TIPO_MAPA_PRECOS = "Mapa.Preços";
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = self::getColecao();
	}
	static function getColecao() {
		$retorno = array (
				//self::$CD_TIPO_TERMO_REFERENCIA => self::$DS_TIPO_TERMO_REFERENCIA,
				self::$CD_TIPO_AQUISICAO => self::$DS_TIPO_AQUISICAO,
				self::$CD_TIPO_COTACAO_PRECO => self::$DS_TIPO_COTACAO_PRECO,				
				self::$CD_TIPO_ANALISE_MAPA_PRECO => self::$DS_TIPO_ANALISE_MAPA_PRECO,
				self::$CD_TIPO_REALIZAR_CP => self::$DS_TIPO_REALIZAR_CP,
				//self::$CD_TIPO_CADASTRO_EFISCO => self::$DS_TIPO_CADASTRO_EFISCO,
		        
		        self::$CD_TIPO_PUBLICACAO => self::$DS_TIPO_PUBLICACAO,
		        self::$CD_TIPO_PESQUISA_PRECO => self::$DS_TIPO_PESQUISA_PRECO,
		        self::$CD_TIPO_MAPA_PRECOS => self::$DS_TIPO_MAPA_PRECOS,
		);
		
		return $retorno;
	}
			
}
?>