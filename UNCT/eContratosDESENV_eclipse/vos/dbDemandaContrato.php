<?php
include_once(caminho_lib. "dbprocesso.obj.php");
require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioEspeciesContrato.php");

Class dbDemandaContrato extends dbprocesso{
	
    function incluir($vo){
        //$vo = new voDemandaContrato();
        $vocontrato = $vo->voContrato;
        if(isContratoValido($vocontrato)){
            //$vocontrato = new vocontrato();
            $tpcontrato = $vocontrato->tipo;            
            $ano = $vocontrato->anoContrato;
            $array = dominioTipoContrato::getColecaoContratosDescontinuados();
            if(isMaterContrato($vocontrato) && in_array($tpcontrato, $array) && $ano >=2025){
                throw new excecaoAtributoInvalido("Tipo de instrumento '".dominioTipoContrato::getDescricao($tpcontrato)
                    ."' descontinuado a partir de 2025. <br>Contacte, se necessário, o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR . ".");
            }
        }
        
        return parent::incluir($vo);
    }
    
    function incluirSQL($vo){
		return $this->incluirQueryVO($vo);
	}	
	
	function getSQLValuesInsert($vo, $comColunasVOEntidade = true){		
		if($vo->voContrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
			$vo->voContrato->sqEspecie = 1;
		}
		
		$retorno = "";
		$retorno.= $this-> getVarComoNumero($vo->anoDemanda) . ",";
		$retorno.= $this-> getVarComoNumero($vo->cdDemanda) . ",";
		
		$retorno.= $this-> getVarComoNumero($vo->voContrato->anoContrato) . ",";
		$retorno.= $this-> getVarComoString($vo->voContrato->tipo) . ",";
		$retorno.= $this-> getVarComoString($vo->voContrato->cdEspecie) . ",";
		$retorno.= $this-> getVarComoNumero($vo->voContrato->cdContrato) . ",";		
		$retorno.= $this-> getVarComoNumero($vo->voContrato->sqEspecie);
						
		if($comColunasVOEntidade){
			//usado pelo dbContratoLicon
			$retorno.= $vo->getSQLValuesInsertEntidade();
		}

		return $retorno;
	}
	 
}
?>