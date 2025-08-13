<?php
include_once(caminho_util."dominio.class.php");

/*5.10. Tipo de Termo de Contrato
 (código = 1) Termo de Rescisão: Encerramento é antes da data final do contrato.
 (código = 2) Termo Aditivo: Atualiza o contrato como um todo, podendo prorrogar, reajustar, acrescer, suprimir, alterar cláusulas e reajustar.
 (código = 3) Termo de Apostilamento: Atualiza o valor do contrato.*/


Class dominioTpTermoContratoSistemasExternos extends dominio{
    //conforme https://www.gov.br/pncp/pt-br/central-de-conteudo/manuais/manual-de-integracao-pncp no item 5.9 tipo de contrato (tabela de dominio)
	
	static $CD_RESCISAO = 1;
	static $CD_ADITIVO = 2;
	static $CD_APOST = 3;
		
	// ...............................................................
	// Construtor
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){
		return array(				
		        self::$CD_RESCISAO  => dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RESCISAO_AMIGAVEL,
		        self::$CD_ADITIVO => dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO,
		        self::$CD_APOST => dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO,
		);
	}
	
	static function getColecaoAditivosPermitidosPNCP(){
	    return array(
	            dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO,
	            dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO,
	    );
	}	
	
	static function getColecaoTermoRescisaoPermitidosPNCP(){
	    return dominioEspeciesContrato::getColecaoTermosEncerramento();
	}

	/**
	 * usar o getTipoTermo
	 * @deprecated
	 * @return string[]
	 */	
	static function getTipoTermoPNCP($vocontrato){
	    return static::getTipoTermo($vocontrato);
	}
	static function getTipoTermo($vocontrato){
	    //$vocontrato = new vocontrato();
	    $cdespecie = $vocontrato->cdEspecie;
	    if($cdespecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO){
	        $retorno = self::$CD_APOST;	        
	    }else if(in_array($cdespecie, static::getColecaoAditivosPermitidosPNCP())){
	        $retorno = self::$CD_ADITIVO;
	    }else if(in_array($cdespecie, static::getColecaoTermoRescisaoPermitidosPNCP())){
	        $retorno = self::$CD_RESCISAO;
	    }else{
	        throw new excecaoGenerica("Tipo do termo de contrato não reconhecido.");
	    }
	    
	    return $retorno;
	}
	
}
?>