<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");
class filtroManterDemandaTramDoc extends filtroManter {
	var $nmFiltro = "filtroManterDemandaTramDoc";
	var $vodemandadoc;
	
	// ...............................................................
	// construtor
	
	
	//metodos
	function getFiltroFormulario() {
		;
	}
	function getFiltroConsultaSQL() {
		$vo = new voDemandaTramDoc ();
		$filtro = "";
		$conector = "";
		
		$isHistorico = $this->isHistorico;
		$nmTabela = $vo->getNmTabelaEntidade($isHistorico);
		if ($this->nmEntidadePrincipal != null) {
			$nmTabela = $this->getVOEntidadePrincipal ()->getNmTabelaEntidade ( $isHistorico );
		}
		
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
		
		if ($this->vodemandadoc->anoDemanda != null) {
			
			$filtro = $filtro . $conector . $nmTabela . "." . voDemandaTramDoc::$nmAtrAnoDemanda . " = " . $this->vodemandadoc->anoDemanda;
			
			$conector = "\n AND ";
		}
		
		if ($this->vodemandadoc->cdDemanda != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . voDemandaTramDoc::$nmAtrCdDemanda . " = " . $this->vodemandadoc->cdDemanda;
			
			$conector = "\n AND ";
		}
		
		if ($this->vodemandadoc->tpDoc != null) {
			$filtro = $filtro . $conector . $nmTabela . "." . voDemandaTramDoc::$nmAtrTpDoc . " = " . getVarComoString ( $this->vodemandadoc->tpDoc );
			
			$conector = "\n AND ";
		}
		
		// finaliza o filtro
		$filtro = parent::getFiltroSQLCompleto ( $filtro, $vo );
		
		return $filtro;
	}

}

?>