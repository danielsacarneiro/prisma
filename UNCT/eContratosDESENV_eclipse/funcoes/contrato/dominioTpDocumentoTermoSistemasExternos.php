<?php
include_once(caminho_util."dominio.class.php");

/*  
 (código = 1) Aviso de Contratação Direta
 (código = 2) Edital
 (código = 3) Minuta do Contrato
 (código = 4) Termo de Referência
 (código = 5) Anteprojeto
 (código = 6) Projeto Básico
 (código = 7) Estudo Técnico Preliminar
 (código = 8) Projeto Executivo
 (código = 9) Mapa de Riscos
 (código = 10) DFD
 (código = 19) Minuta de Ata de Registro de Preços
 (código = 20) Ato que autoriza a Contratação Direta
 

ARP
(código = 11) Ata de Registro de Preço

5.10. Tipo de Termo de Contrato
 (código = 1) Termo de Rescisão: Encerramento é antes da data final do contrato.
 (código = 2) Termo Aditivo: Atualiza o contrato como um todo, podendo prorrogar, reajustar, acrescer, suprimir, alterar cláusulas e reajustar.
 (código = 3) Termo de Apostilamento: Atualiza o valor do contrato.*/


Class dominioTpDocumentoTermoSistemasExternos extends dominio{
    //PARA CONTRATACAO
    static $CD_AVISO_CONTRATACAO_DIRETA = 1;
    static $CD_EDITAL = 2;
    static $CD_TR = 4;
    static $CD_ATO_AUTORIZACAO_CONTRATACAO_DIRETA = 20;
    
    static $DS_AVISO_CONTRATACAO_DIRETA = "Aviso de Contratação Direta";
    static $DS_EDITAL = "Edital";
    static $DS_TR = "Termo de Referência";
    static $DS_ATO_AUTORIZACAO_CONTRATACAO_DIRETA = "Ato que autoriza a Contratação Direta";
    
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
	    $array1 = static::getColecaoTipoContrato();
	    $array2 = static::getColecaoTipoContratacao();
	    
	    $retorno = putElementoArray2NoArray1ComChaves ( $array1, $array2);
	    
		return $retorno;
	}
	
	static function getColecaoTipoContrato(){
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
	
	static function getColecaoTipoContratacao(){
	    return array(
	            self::$CD_AVISO_CONTRATACAO_DIRETA  => self::$DS_AVISO_CONTRATACAO_DIRETA,
	            self::$CD_EDITAL  => self::$DS_EDITAL,
	            self::$CD_TR  => self::$DS_TR,
	            self::$CD_ATO_AUTORIZACAO_CONTRATACAO_DIRETA  => self::$DS_ATO_AUTORIZACAO_CONTRATACAO_DIRETA,
	    );
	}
	
	/**
	 * 
	 * @param vocontrato|voProcLicitatorio $termo
	 * @return number
	 */
	static function getTipoDocumento($termo){
	    if($termo instanceof vocontrato){
	        //$vocontrato = new vocontrato();
	        $cdespecie = $termo->cdEspecie;	        
	        $isAutonomo = isTermoAutonomo($termo);
	        if($isAutonomo){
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
	    }elseif($termo instanceof voProcLicitatorio){
	        $retorno = self::$CD_EDITAL;
	    }else{
	        throw new excecaoGenerica("Entidade não reconhecida para determinar tipo do documento Sistemas Externos.");
	    }
	    
	    return $retorno;
	}
	
}
?>