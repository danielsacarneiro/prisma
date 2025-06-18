<?php
include_once(caminho_util."dominio.class.php");

/*5.10. Tipo de Termo de Contrato
 (código = 1) Termo de Rescisão: Encerramento é antes da data final do contrato.
 (código = 2) Termo Aditivo: Atualiza o contrato como um todo, podendo prorrogar, reajustar, acrescer, suprimir, alterar cláusulas e reajustar.
 (código = 3) Termo de Apostilamento: Atualiza o valor do contrato.*/


Class dominioTpDocumentoTermoSistemasExternos extends dominio{
    //conforme https://www.gov.br/pncp/pt-br/central-de-conteudo/manuais/manual-de-integracao-pncp no item 5.9 tipo de contrato (tabela de dominio)
	
    static $CD_CONTRATO = 12;
    static $CD_RESCISAO = 13;
    static $CD_ADITIVO = 14;
    static $CD_APOST = 15;
    
    static $CD_EMPENHO = 17;
    static $CD_PUBLICACAO_CONTRATO = 33;
    static $CD_PUBLICACAO_TERMO = 34;
    
    static $CD_DOCS_FISCAL = 36;
    static $CD_GARANTIA = 39;
    static $CD_OUTROS = 99;
			
	// ...............................................................
	// Construtor
	// ...............................................................
	// Funcoes ( Propriedades e metodos da classe )

	static function getColecao(){
		return array(				
		        self::$CD_CONTRATO  => "Contrato",
		        self::$CD_ENCERRAMENTO  => "Termo de Extinção",
		        self::$CD_ADITIVO  => "Termo Aditivo",
		        self::$CD_APOST  => "Termo de Apostilamento",
		        self::$CD_EMPENHO  => "Nota de Empenho",
		        self::$CD_PUBLICACAO_CONTRATO  => "Extrato do instrumento jurídico publicado",
		        self::$CD_PUBLICACAO_TERMO  => "Extrato de termo publicado",
		        self::$CD_DOCS_FISCAL  => "Documentos afeitos à regularidade fiscal do contratado (art. 91, §4º, LF14133/2021)",		        
		        self::$CD_GARANTIA  => "Termo de garantia do instrumento jurídico",
		        self::$CD_OUTROS  => "Outros",		        
		);
	}	
	
	static function getTipoDocumento($vocontrato){
	    //$vocontrato = new vocontrato();
	    $cdespecie = $vocontrato->cdEspecie;
	    if($cdespecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
	        $retorno = self::$CD_CONTRATO;	        
	    }else if($cdespecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO){
	        $retorno = self::$CD_APOST;	        
	    }else if(in_array($cdespecie, dominioTpTermoContratoSistemasExternos::getColecaoAditivosPermitidosPNCP())){
	        $retorno = self::$CD_ADITIVO;
	    }else if(in_array($cdespecie, dominioTpTermoContratoSistemasExternos::getColecaoTermoRescisaoPermitidosPNCP())){
	        $retorno = self::$CD_RESCISAO;
	    }else{
	        throw new excecaoGenerica("Tipo do documento Sistemas Externos não reconhecido.");
	    }
	    
	    return $retorno;
	}
	
}
?>