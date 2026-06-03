<?php
include_once(caminho_util."dominio.class.php");

Class dominioRemessaTCETpContrato extends dominio{
    /**
     * conforme https://docs.google.com/document/d/1wCuG8z2BVKxE9o15ClbT03YtsKAbsJeVQgxPanlgWLc/edit?tab=t.0
     * pag 16     
    
    (id=1) Contrato com PC / ARP
    (id=6) Convênio
    (id=8) Outros Instrumentos Jurídicos
    (id=10) Acordo de Cooperação Técnica (ACT)
    (id=101) Ata de Registro de Preço - ARP (UG Gerenciadora)
    (id=102) Contrato com ARP (UG Participante)
    (id=103) Contrato com ARP (UG Não Participante)
    (id=104) Contrato de Gestão - OS
    (id=105) Termo de Parceria - OSCIP
    (id=106) Termo de colaboração - OSC
    (id=107) Termo de fomento - OSC
    (id=108) Acordo de cooperação - OSC
    (id=109) Concessão de serviço público e de obras públicas
    (id=110) Permissão de serviço público
    (id=111) Concessão de uso de bem público
    (id=112) Permissão de uso de bem público
    (id=113) Contrato de programa
    (id=114) Contrato de Parceria Público-Privada
    (id=115) Contrato público para solução inovadora (CPSI)
    (id=116) Contrato para fornecimento de produto, processo ou solução resultante do CPSI
    (id=117) Doação
    (id=118) Termo de Ajuste de Contas
    (id=119) Operação de Crédito
    (id=200) Execução Direta de Obras/Serviços de Engenharia */  
	
	static $CD_CONTRATO = 1;
	static $CD_CONVENIO = 6;
	static $CD_OUTROS = 8;
	static $CD_ACT = 10;
	static $CD_CONTRATO_ARP_PARTICIPANTE = 102;
	static $CD_CONTRATO_ARP_ADESAO = 103;	
	static $CD_TERMO_AJUSTE_CONTAS = 118;
	
	
	// ...............................................................
	// Construtor
	// ...............................................................
	// Funcoes ( Propriedades e meotodos da classe )

	static function getColecao(){
		return array(
		        self::$CD_CONTRATO_ARP_PARTICIPANTE => "Contrato.ARP-Participante",
		        self::$CD_CONTRATO_ARP_ADESAO => "Contrato.ARP-Adesão",
		        self::$CD_CONTRATO  => "Contrato.Geral",
		        self::$CD_CONVENIO => "Convênio",
		        self::$CD_ACT => "Acordo.Cooperação.Técnica",
		        self::$CD_TERMO_AJUSTE_CONTAS => "Ajuste.Contas",
		        self::$CD_OUTROS => "Outros",
		);
	}
	
/**
 * 
 * @param vocontrato $vocontrato
 * @param voARP $voarp
 * @return number
 */
	static function getTpInstrumentoJuridico($vocontrato, $voarp){
	    if($voarp != null){
	        //varDumpAdmin($voarp);
	        $arrayARPValida = isARPValidaArray($voarp, false);
	        $isARPValida = $arrayARPValida[0];
	        if(!$isARPValida){
	            $erro = $arrayARPValida[1];
	            if(isAtributoValido($erro)){
	                $erro = "Verifique os campos: <br>" . getArrayComoStringCampoSeparador($erro, "<br>");	                
	            }else{
	                $erro = "";
	            }
	            throw new excecaoAtributoObrigatorio("Dados da ARP para publicação em sistemas externos inválido!$erro", null, $voarp);
	        }	        
	        $isARPCorporativa = existeItemNoArrayOuString(dominioCaracteristicasARP::$CD_CONTRATO_ARP_CORPORATIVA, $voarp->inCaracteristicas);
	        $isUGParticipante = $isARPCorporativa || existeItemNoArrayOuString(dominioCaracteristicasARP::$CD_UG_PARTICIPANTE, $voarp->inCaracteristicas);
	        $isUGParticipanteNAO = existeItemNoArrayOuString(dominioCaracteristicasARP::$CD_UG_PARTICIPANTE_NAO, $voarp->inCaracteristicas);
	        
	        if($isUGParticipante){
	            $retorno = static::$CD_CONTRATO_ARP_PARTICIPANTE;
	        }else if($isUGParticipanteNAO){
	            $retorno = static::$CD_CONTRATO_ARP_ADESAO;
	        }else{
	           throw new excecaoGenerica("Características da ARP incompletas. Informe se se trata de UG Participante!", null, null, $voarp);       
	        }	        
	    }else{	    
    	    $retorno = static::$CD_CONTRATO;
    	    $isconvenio = isConvenioEAFins($vocontrato);
    	    if($isconvenio){
    	        $retorno = static::$CD_ACT;
    	        $temvalor = isAtributoValido($vocontrato->vlGlobalSQL) && $vocontrato->vlGlobalSQL > 0;
    	        if($temvalor){
    	            $retorno = static::$CD_CONVENIO;
    	        }    	        
    	    }else if(isTAC($vocontrato)){
    	       $retorno = static::$CD_TERMO_AJUSTE_CONTAS;
    	    }else if($vocontrato->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD){
    	        $retorno = static::$CD_OUTROS;
    	    }
	    }
	    
	    //varDumpAdmin($retorno);
	    return $retorno;
	}
	
}
?>