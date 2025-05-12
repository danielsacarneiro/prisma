<?php
include_once(caminho_util."dominio.class.php");
include_once("dominioTipoContrato.php");

Class dominioTipoFonteRecurso extends dominio{
  	
  	static $CD_TESOURO = "01";
  	static $CD_PROFISCO = "02";
  	
  	static $DS_PROFISCO = "Profisco";
  	static $DS_TESOURO = "Tesouro";  	  	 
  	 
//ATENCAO, A SEFAz NUMERA TERMO DE COLABORACAO COMO CONVENIO
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// Funções ( Propriedades e métodos da classe )
	
	static function getColecao(){		
		$retorno[static::$CD_TESOURO] = static::$DS_TESOURO;
		$retorno[static::$CD_PROFISCO] = static::$DS_PROFISCO;
		
		return $retorno;
	}	
	
	static function getColecaoTpContratoTesouro(){
	    return array(dominioTipoContrato::$CD_TIPO_SEFAZ, dominioTipoContrato::$CD_TIPO_SUAD, dominioTipoContrato::$CD_TIPO_CONTRATO);	    
	}
	
	static function getColecaoTpContrato(){
		return array(
		    static::$CD_TESOURO => static::getColecaoTpContratoTesouro(),
		    static::$CD_PROFISCO => array(dominioTipoContrato::$CD_TIPO_PROFISCO)
		);
	}
	
	/**
	 * se nao existirem tipos relacionados, retorna NULL
	 * @param unknown $fonte
	 * @return array|NULL|string[]
	 */
	static function getColecaoTpContratoPorFonte($fonte){
	    $retorno = array();
	    if($fonte != null){
    	    if(is_array($fonte)){
    	        foreach ($fonte as $item) {
    	            $arrayadicionar = static::getColecaoTpContratoPorFonte($item);
    	            if($arrayadicionar != null){
    	                $retorno = array_merge($arrayadicionar, $retorno);
    	            }
    	        }	        
    	    }else{
    	        $colecao = static::getColecaoTpContrato();
    	        $retorno = $colecao[$fonte];
    	    }
	    }	    
	    if(isColecaoVazia($retorno)){
	        $retorno = null;
	    }
	    return $retorno;
	}	
	
}
?>