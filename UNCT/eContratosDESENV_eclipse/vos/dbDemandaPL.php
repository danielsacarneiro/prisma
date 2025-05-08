<?php
include_once(caminho_lib. "dbprocesso.obj.php");

Class dbDemandaPL extends dbprocesso{
	
	function incluirSQL($vo){
		return $this->incluirQueryVO($vo);
	}	
	
	function incluir($vo) {
		$this->validar($vo);	
		return parent::incluir($vo);
	}	
	
	function validar($vo){
		//$vo = new voDemandaPL();
		$cdMod = $vo->cdModProcLic;
		if(isAtributoValido($cdMod) && !existeChaveNoArray($cdMod, dominioModalidadeProcLicitatorio::getColecao())){
			throw new excecaoAtributoInvalido("Verifique a Modalidade do processo licitatório informado. Confirme se o formato do PL foi corretamente observado.");			
		}
		return true;
	}
	
	function getSQLValuesInsert($vo){		
		
		$retorno = "";
		$retorno.= $this-> getVarComoNumero($vo->anoDemanda) . ",";
		$retorno.= $this-> getVarComoNumero($vo->cdDemanda) . ",";
		
		$retorno.= $this-> getVarComoNumero($vo->anoProcLic) . ",";
		$retorno.= $this-> getVarComoNumero($vo->cdProcLic) . ",";
		$retorno.= $this-> getVarComoString($vo->cdModProcLic) . ",";
		$retorno.= $this-> getVarComoString($vo->cdCPL);
				
		$retorno.= $vo->getSQLValuesInsertEntidade();

		return $retorno;
	}
	 
}
?>