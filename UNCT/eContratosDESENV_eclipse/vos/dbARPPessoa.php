<?php
include_once(caminho_lib. "dbprocesso.obj.php");

Class dbARPPessoa extends dbprocesso{
	
	function incluirSQL($vo){
		return $this->incluirQueryVO($vo);
	}	
	
	function getSQLValuesInsert($vo, $comColunasVOEntidade = true){
		//$vo = new voARPPessoa();
				
		$retorno .= $this->getVarComoNumero ( $vo->voarp->ano) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->voarp->cd) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->voarp->cdOrgaoGestor) . ",";
		
		$retorno .= $this->getVarComoString($vo->vopessoa->doc) . ",";
		
		$retorno = removerUltimaString(",", $retorno);
		
		if($comColunasVOEntidade){
			//usado pelo dbContratoLicon
			$retorno.= $vo->getSQLValuesInsertEntidade();
		}

		return $retorno;
	}	 
}
?>