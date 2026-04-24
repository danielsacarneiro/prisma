<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

class dominioCaracteristicasDemandaTram extends dominio{
	static $CD_ENVIAR_DOC_SEI = 1;
	static $CD_ENVIAR_DOC_SEI_REGISTRO = 2;
	//static $CD_SALVAR_DESPACHO_SEI = 3;
	static $CD_INCLUIR_BLOCO = 3;
	static $CD_ENCAMINHAR_SEI = 4;
	static $CD_MANTER_SEI_UNIDADE = 5;
	static $CD_CRIAR_SEI = 6;
	static $CD_NAO_VALIDA_DOCS = 7;

	static $DS_ENVIAR_DOC_SEI = "SEI.Demanda";
	static $DS_ENVIAR_DOC_SEI_REGISTRO = "SEI.Registro";
	//static $DS_SALVAR_DESPACHO_SEI = "Envio.SEI";
	static $DS_ENCAMINHAR_SEI = "Encaminhar.SEI";
	static $DS_INCLUIR_BLOCO = "Incluir.Bloco";
	static $DS_MANTER_SEI_UNIDADE = "Manter.SEI.Unidade";
	static $DS_CRIAR_SEI = "Criar.SEI";
	static $DS_NAO_VALIDA_DOCS = "Não.Valida.Docs";
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
	    $retorno = static::getColecaoUpLoadSEI();
	    /*$array2 = array (
	            constantes::$CD_OPCAO_NENHUM => constantes::$DS_OPCAO_NENHUM,
	    );	    
	    $retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);*/
	    
	    $retorno[self::$CD_NAO_VALIDA_DOCS] = self::$DS_NAO_VALIDA_DOCS;
	    
	    return $retorno;
	    
		/*return array(
				self::$CD_ENVIAR_DOC_SEI => self::$DS_ENVIAR_DOC_SEI,
				self::$CD_ENVIAR_DOC_SEI_REGISTRO => self::$DS_ENVIAR_DOC_SEI_REGISTRO,
		        self::$CD_CRIAR_SEI => self::$DS_CRIAR_SEI,
		        self::$CD_INCLUIR_BLOCO => self::$DS_INCLUIR_BLOCO,
		        self::$CD_MANTER_SEI_UNIDADE => self::$DS_MANTER_SEI_UNIDADE,
		        self::$CD_ENCAMINHAR_SEI => self::$DS_ENCAMINHAR_SEI,		        
		        self::$CD_NAO_VALIDA_DOCS => self::$DS_NAO_VALIDA_DOCS,
		        //self::$CD_SALVAR_DESPACHO_SEI => self::$DS_SALVAR_DESPACHO_SEI,
		);*/
	}
	
	static function getColecaoUpLoadSEI(){
	    return array(
	            self::$CD_ENVIAR_DOC_SEI => self::$DS_ENVIAR_DOC_SEI,
	            self::$CD_ENVIAR_DOC_SEI_REGISTRO => self::$DS_ENVIAR_DOC_SEI_REGISTRO,
	            self::$CD_CRIAR_SEI => self::$DS_CRIAR_SEI,
	            self::$CD_INCLUIR_BLOCO => self::$DS_INCLUIR_BLOCO,
	            self::$CD_MANTER_SEI_UNIDADE => self::$DS_MANTER_SEI_UNIDADE,
	            self::$CD_ENCAMINHAR_SEI => self::$DS_ENCAMINHAR_SEI,
	            //self::$CD_SALVAR_DESPACHO_SEI => self::$DS_SALVAR_DESPACHO_SEI,
	    );
	}
	
	/**
	 * metodo usado para incluir descricao no campo de caracteristicas quando for o caso
	 * metodo eh chamado na classe pai, que verifica se o metodo existe para poder exibir
	 * @return string[]
	 */
	static function getColecaoTextoHTMLAnteriorPorItem() {
	    $texto = getTextoHTMLNegrito("Upload.SEI");
	    $descricao = getTextoHTMLTagMouseOver($texto, "Upload automático do documento ao SEI indicado (apenas UM documento será enviado, com prioridade para o \"".voDocumento::$NM_DOC_EXPRESSO."\").");	    
	    $retorno = array (
	            static::$CD_ENVIAR_DOC_SEI => $descricao.":",
	            static::$CD_INCLUIR_BLOCO => getTextoHTMLNegrito("Geral") . ":",
	            static::$CD_NAO_VALIDA_DOCS => getTextoHTMLNegrito("Config.") . ":",
	    );
	    
	    return $retorno;
	}
	
	static function getColecaoItemHTMLDisabled() {
	    return array(
	            static::$CD_ENCAMINHAR_SEI
	    );
	}
}
?>