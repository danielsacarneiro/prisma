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
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	
	static function getColecao(){		
		$retorno[static::$CD_TESOURO] = static::$DS_TESOURO;
		$retorno[static::$CD_PROFISCO] = static::$DS_PROFISCO;
		
		return $retorno;
	}	
	
	static function getColecaoTpContratoTesouro(){
	    return array(dominioTipoContrato::$CD_TIPO_SEFAZ, dominioTipoContrato::$CD_TIPO_SUAD, dominioTipoContrato::$CD_TIPO_CONTRATO, dominioTipoContrato::$CD_TIPO_ADESAO_SAD);	    
	}
	
	static function getColecaoTpContratoSemFonte(){
	    return array(dominioTipoContrato::$CD_TIPO_CONVENIO, dominioTipoContrato::$CD_TIPO_CONVENIO_SEFAZ, dominioTipoContrato::$CD_TIPO_CESSAO_USO);
	}
	
	static function getColecaoTpContrato(){
		return array(
		    static::$CD_TESOURO => static::getColecaoTpContratoTesouro(),
		    static::$CD_PROFISCO => array(dominioTipoContrato::$CD_TIPO_PROFISCO),
		    constantes::$CD_OPCAO_NENHUM => static::getColecaoTpContratoSemFonte()
		);
	}
	
	static function getColecaoUG(){
	    return array(
	            static::$CD_TESOURO => array(dominioUGSolicCompra::$CD_UG_150101, dominioUGSolicCompra::$CD_UG_290301),
	            static::$CD_PROFISCO => array(dominioUGSolicCompra::$CD_UG_150110),
	    );
	}
	
	static function getCdUG($tpFonte){
	    $colecao = static::getColecaoUG();
	    $colecao = $colecao[$tpFonte];	    
	    return $colecao;
	}
	
	static function getTpFontePorUG($cdUG){
	    $retorno = null;
	    if(!isAtributoValido($cdUG)){
	        throw new excecaoAtributoObrigatorio("Codigo da UG nao pode ser nulo.");
	    }
	    $array = static::getColecaoUG();
	    foreach ($array as $fonte => $arrayUG){
	        if(in_array($cdUG, $arrayUG)){
	            $retorno = $fonte;
	            break;
	        }
	    }
	    return $retorno;
	}
	
	/**
	 * @deprecated
	 * @param string $tpcontrato
	 * @return NULL|string[]
	 */
	static function getTpFontePorTpContrato($tpcontrato){
	    $retorno = null;
	    if(!isAtributoValido($tpcontrato)){
	        throw new excecaoAtributoObrigatorio("Tipo contrato nao pode ser nulo.");
	    }
	    $array = static::getColecaoTpContrato();
	    foreach ($array as $fonte => $arraytpcontrato){
	        if(in_array($tpcontrato, $arraytpcontrato)){
	            $retorno = $fonte;
	            break;
	        }	        
	    }	    
	    return $retorno;	    
	}
	/**
	 * se nao existirem tipos relacionados, retorna NULL
	 * @param string $fonte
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
	
	static function getColecaoCores(){
	    return array(
	            static::$CD_TESOURO => getCorClassDestaqueBordaRedonda("_azul1e6495"),
	            static::$CD_PROFISCO => getCorClassDestaqueBordaRedonda("_azul0a4b75"),
	    );
	}
}
?>