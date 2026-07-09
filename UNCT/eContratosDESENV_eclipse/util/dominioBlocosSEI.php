<?php
include_once(caminho_util. "dominio.class.php");

class dominioBlocosSEI extends dominio{
    
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	/*
[110007643]=> string(52) "SEFAZ - GATJ - GERÊNCIA DE APOIO TÉCNICO-JURÍDICO" 
[110014839]=> string(36) "SEFAZ - GCOMP - GERÊNCIA DE COMPRAS" 
[110007702]=> string(56) "SEFAZ - GEAC - GERÊNCIA DE ADMINISTRAÇÃO DE CONTRATOS" 
[110018724]=> string(84) "SEFAZ - GEAC.APOSTILAMENTO - GERÊNCIA DE ADMINISTRAÇÃO DE CONTRATOS APOSTILAMENTO" 
[110007642]=> string(58) "SEFAZ - GGAD (antiga SUAD) - GERENCIA GERAL ADMINISTRATIVA" 
[110007524]=> string(48) "SEFAZ - GSF - GABINETE DO SECRETÁRIO DA FAZENDA" 
[110007749]=> string(65) "SEFAZ - SCI - SECRETARIA EXECUTIVA DE COORDENAÇÃO INSTITUCIONAL" 
[110007648]=> string(75) "SEFAZ - SULIC (antiga DILC) - SUPERINTENDÊNCIA DE LICITAÇÕES E CONTRATOS" 
[110018680]=> string(83) "SEFAZ - SULIC SECRETARIA - SECRETARIA SUPERINTENDÊNCIA DE LICITAÇÕES E CONTRATOS" }
	 */
	/**
	 * funcao indica qual bloco usar a depender da unidade
	 * @return number[]
	 */
	static function getColecao(){
	    return array(
	            110007643 => dominioTabelas::$CD_BLOCO_SEI_ECONTI,
	            110007642 => dominioTabelas::$CD_BLOCO_SEI_ECONTI,
	            110007749 => dominioTabelas::$CD_BLOCO_SEI_ECONTI,
	            110007648 => dominioTabelas::$CD_BLOCO_SEI_ECONTI,
	            110018680 => dominioTabelas::$CD_BLOCO_SEI_ECONTI,
	            110007524 => dominioTabelas::$CD_BLOCO_SEI_ECONTI,
	    );
	}
	
	static function getNumBloco($idunidade){
	    $colecao = static::getColecao();
	    return $colecao[$idunidade];
	}	
}
?>