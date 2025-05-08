<?php
include_once(caminho_lib. "dbprocesso.obj.php");

Class dbDemandaSolicCompra extends dbprocesso{
	
	function incluirSQL($vo){
		return $this->incluirQueryVO($vo);
	}	
	
	function getSQLValuesInsert($vo){		
		
		$retorno = "";
		$colecaoAtributos = array(
				$this-> getVarComoNumero($vo->anoDemanda),
				$this-> getVarComoNumero($vo->cdDemanda),
		
				$this-> getVarComoNumero($vo->anoSolicCompra),		
				$this-> getVarComoNumero($vo->cdSolicCompra),
		);
		
		$retorno = getSQLStringFormatadaColecaoIN($colecaoAtributos);
		$retorno.= $vo->getSQLValuesInsertEntidade();		

		return $retorno;
	}
	 
}
?>