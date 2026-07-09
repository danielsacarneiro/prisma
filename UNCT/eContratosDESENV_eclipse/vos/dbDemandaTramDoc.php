<?php
include_once(caminho_lib. "dbprocesso.obj.php");

Class dbDemandaTramDoc extends dbprocesso{
	static $FLAG_PRINTAR_SQL = false;
	
	function consultarFiltroManter($filtro, $ignorar=null) {
		static::$FLAG_PRINTAR_SQL = false;
		$vo = new voDemandaTramDoc();
		
		$isHistorico = $filtro->isHistorico;
		$nmTabelaDocTramitacao = $vo->getNmTabelaEntidade ( $isHistorico );
		
		$arrayColunasRetornadas = array (
				"*",
				voDemandaTramDoc::$nmAtrSqDoc . " AS " . voDocumento::$nmAtrSq
		);
		
		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
	
	function incluirSQL($vo){
		return $this->incluirQueryVO($vo);
	}	
	
	function getSQLValuesInsert($vo){				
		$retorno = "";
		$retorno.= $this-> getVarComoNumero($vo->anoDemanda) . ",";
		$retorno.= $this-> getVarComoNumero($vo->cdDemanda) . ",";
		$retorno.= $this-> getVarComoNumero($vo->sqDemandaTram) . ",";

		$retorno.= $this-> getVarComoNumero($vo->anoDoc) . ",";
		$retorno.= $this-> getVarComoNumero($vo->cdSetorDoc) . ",";
		$retorno.= $this-> getVarComoString($vo->tpDoc) . ",";
		$retorno.= $this-> getVarComoNumero($vo->sqDoc);

		$retorno.= $vo->getSQLValuesInsertEntidade();
		 
		return $retorno;
	}
	 
}
?>