<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_util . "bibliotecaPlanilha.php");

class dbARPItem extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
	
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				$nmTabelaContratoEvento . ".*",
		);
	
		$queryFrom .= "\n INNER JOIN " . $nmTabelaContratoEvento;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabela . "." . voContratoEvento::$nmAtrTp;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabela . "." . voContratoEvento::$nmAtrSq;
	
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
	
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $isHistorico );
	}
	
	/**
	 *
	 * @param filtroManterARPItem $filtro
	 * @return string
	 */
	function consultarTelaConsultaFiltro($filtro) {
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		$vo = new voARPItem();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaARP = voARP::getNmTabelaStatic ( false );
	
		$arrayColunasRetornadasComum = array (
				"$nmTabela.*",
				"$nmTabelaARP." . voARP::$nmAtrInCaracteristicas,
		);
	
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		$queryFrom = " FROM $nmTabela  ";
		$queryFrom .= "\n INNER JOIN $nmTabelaARP ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaARP . "." . voARP::$nmAtrAno . "=" . $nmTabela . "." . voARP::$nmAtrAno;
		$queryFrom .= " AND " . $nmTabelaARP . "." . voARP::$nmAtrCd . "=" . $nmTabela . "." . voARP::$nmAtrCd;
		$queryFrom .= " AND " . $nmTabelaARP . "." . voARP::$nmAtrCdOrgaoGestor . "=" . $nmTabela . "." . voARP::$nmAtrCdOrgaoGestor;
		$queryFrom .= " AND $nmTabelaARP." . voARP::$nmAtrInDesativado . "='N'";	
	
		//$filtro = new filtroManterContratoItem();
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
	}
	
	function validarInclusao($vo) {
		//$vo = new voContratoConsumoItem();
		//$votermo = new vocontrato();
	}
	
	//lembrar que tem metodo de igual nome da classe pai
	function incluir($vo) {
		$this->validarInclusao ( $vo );
		$retorno = $vo;
		parent::incluir($vo);
		return $retorno;
	}

	function getSQLValuesInsert($vo) {
		//$vo = new voContratoEventoItem();
		$retorno = "";
		$sqLote = $vo->sqLote;
		if (!isAtributoValido($sqLote)) {
			$sqLote = $this->getProximoSequencialChaveComposta ( voARPItem::$nmAtrSqLote, $vo );
		}		
		//echoo("LOTE $sqLote");
		$retorno .= $this->getVarComoNumero ($sqLote) . ",";
		
		$cditem = $vo->cdItem;
		$cditem = removerNaoNumericos($cditem);
		//$cditem = str_replace("-", "", $cditem);
		//$vo = new voARPItem();
		$retorno .= $this->getVarComoNumero ( $cditem) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->voarp->ano ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->voarp->cd ) . ",";
		$retorno .= $this->getVarComoString ( $vo->voarp->cdOrgaoGestor) . ",";
				
		$retorno .= $this->getVarComoDecimal ( $vo->qtd ) . ",";		
		$retorno .= $this->getVarComoDecimal ( $vo->vlUnitario). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->fator). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlItem);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		throw new excecaoGenerica("Evento nao permitido.");
		//$sqlConector = "";
		 
		//$vo = new voContratoItem();
		/*if ($vo->vlUnitario != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrVlUnitario . " = " . $this->getVarComoDecimal($vo->vlUnitario );
			$sqlConector = ",";
		}

		if ($vo->fator != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrFator . " = " . $this->getVarComoDecimal($vo->fator);
			$sqlConector = ",";
		}
		
		if ($vo->ds != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrDescricao . " = " . $this->getVarComoString($vo->ds);
			$sqlConector = ",";
		}

		if ($vo->qtd != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrQtd . " = " . $this->getVarComoDecimal($vo->qtd);
			$sqlConector = ",";
		}
		
		/*if ($vo->cdEfisco != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrCdEfisco . " = " . $this->getVarComoNumero($vo->cdEfisco);
			$sqlConector = ",";
		}*/
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		return $retorno;
	}	
}
?>