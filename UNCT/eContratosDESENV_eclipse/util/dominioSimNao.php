<?php
include_once(caminho_util. "dominio.class.php");

Class dominioSimNao extends dominio{
	
	static $nmDominio = "dominioSimNao"; 
	static $CD_ATENCAO = "CD_ATENCAO";
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();        
	}

	static function getColecao(){
		return array(
				constantes::$CD_SIM => constantes::$DS_SIM,
				constantes::$CD_NAO => constantes::$DS_NAO
		);
	}
	
	/**
	 * permite o retorno da descricao tanto para numero como para booleano
	 * @param unknown $chave
	 * @return unknown|string
	 */
	/*static function getDescricao($chave){
		//echo $chave;
		/*$isnumero = is_numeric($chave);
		if(($isnumero && $chave == 1) || $chave === true){
			$chave = constantes::$CD_SIM;
		} else if(($isnumero && $chave == 0) || $chave === false){
			$chave = constantes::$CD_NAO;
		}
		//echo $chave;
				
		
		return parent::getDescricao($chave);
	}*/
	
	static function getDescricao($chave, $comopcaonenhuminteiro = false) {
		return self::getDescricaoStatic ( $chave);
	}
	
	/**
	 * o DescricaoStatic foi reimplementado aqui para tambem fazer efeito nos relatorios dos alertas diarios
	 * @param unknown $chave
	 * @param unknown $colecao
	 * @param string $isDescricaoMaiuscula
	 */
	static function getDescricaoStatic($chave, $colecao = null, $isDescricaoMaiuscula=false) {
		$retorno = $chave;
		if ($colecao == null) {
			$colecao = static::getColecao ();
		}		
		
		if($chave != static::$CD_ATENCAO){
			if($chave == 1 || $chave == "1" || $chave == "S" || $chave === true){
				$retorno = constantes::$DS_SIM;
			} else if($chave == 0 || $chave == "0" || $chave == "N" || $chave === false){
				$retorno = constantes::$DS_NAO;
			}
		}
		//echooAdmin($chave);
		
		if($isDescricaoMaiuscula){
			$retorno = strtoupper($retorno);
		}		
		
		return $retorno;		
	}
	
	static function getBooleanFormulario($IdReq){
		$atributo = @$_POST[$IdReq];
		if(isAtributoValido($atributo)){
			$retorno = static::getBooleano($atributo);
			}
		return $retorno;
	}
	
	static function getBooleano($atributo){		
		$retorno = null;
		if(isAtributoValido($atributo)){
			$retorno = $atributo == constantes::$CD_SIM;
		}
		return $retorno;
	}
	
	static function getString($booleano){
		$retorno = null;
		if($booleano !== null){
			if($booleano){
				$retorno = constantes::$CD_SIM;				
			}else{
				$retorno = constantes::$CD_NAO;
			}
		}	
		return $retorno;
	}
	
	
	// ...............................................................
// Funções( Propriedades e metodos da classe )
	
}
?>