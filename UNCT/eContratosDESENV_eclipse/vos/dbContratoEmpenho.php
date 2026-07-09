<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_util . "bibliotecaPlanilha.php");

class dbContratoEmpenho extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );

		$arrayColunasRetornadas = array (
				$nmTabela . ".*",			
		);
	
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
	 * @param $filtro
	 * @return string
	 */
	function consultarTelaConsultaFiltro($filtro) {
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new voContratoEmpenho();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		
		$arrayColunasRetornadasComum = array (
				"$nmTabela.*",
				vopessoa::$nmAtrNome,
		        "SUM(".voContratoEmpenho::$nmAtrValor.") OVER(PARTITION BY ctempenho_tipo) AS " . filtroManterContratoEmpenho::$NmColValorTotalTpDoc
		);
		
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		
		$queryFrom = " FROM $nmTabela  ";
		$queryFrom .= "\n left JOIN $nmTabelaContrato ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";		
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryFrom .= " AND $nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";
						
		//$filtro = new filtroManterContratoItem();
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
	}
	
	function incluir($vo){
		$this->validarInclusao($vo);
		return parent::incluir($vo);		
	}
	
	function validarInclusao($vo) {
		//$vo = new voContratoEmpenho();
		$vocontrato = $vo->vocontrato;
		//$dbcontrato = new dbcontrato();		
		//$vocontrato = $dbcontrato->consultarPorChaveVO($vocontrato);
		
		$recordset = consultarPessoasContrato($vocontrato, true);
		if(isColecaoVazia($recordset)){
			throw new excecaoGenerica("Inexiste fornecedor cadastrado para o contrato selecionado.");
		}

		if(sizeof($recordset) > 1){
			throw new excecaoGenerica("Há mais de um fornecedor cadastrado para o contrato selecionado.");
		}
		$registro = $recordset[0];
		$doccredor = $registro[vopessoa::$nmAtrDoc]; 
		$vocontrato = vocontrato::getVODeRegistroBanco($registro);
		//varDumpAdmin($vocontrato);
		$temEmpenho = temEmpenhoContratoAtributo($vocontrato);
		if(!$temEmpenho){
			throw new excecaoGenerica("Inclusão não permitida. Há indicação de que o termo não possui empenho na função '".vocontrato::getTituloJSP()."'.");
		}
		
		if($doccredor != $vo->numDOCCredor){
			$docempenhomascara = documentoPessoa::getNumeroDocFormatado($vo->numDOCCredor);
			$docfornecedorcontrato = documentoPessoa::getNumeroDocFormatado($doccredor);
			throw new excecaoGenerica("Verifique se o empenho informado se refere ao fornecedor do contrato.<br>Doc.Empenho '$docempenhomascara' difere do Doc.Fornecedor contrato '$docfornecedorcontrato'.");
		}
	}
	
	static function getSQLJoinTabelaContratoComEmpenho($NmTabelaContrato, $NmTabelaResultado, $join = "LEFT JOIN"){
		$nmTabela = voContratoEmpenho::getNmTabelaStatic ( false );		
		$arrayColunasRetornadas = vocontrato::getAtributosChaveLogica();
		$groupby = getSQLStringFormatadaColecaoIN($arrayColunasRetornadas);
		
		$nmcolunavalor = voContratoEmpenho::$nmAtrValor;
		//$querysoma = voContratoEmpenho::$nmAtrValor;
		$querysoma = getSQLCASE(voContratoEmpenho::$nmAtrTipo, getVarComoString(dominioTipoContratoEmpenho::$CD_TIPO_NA), "-$nmcolunavalor", $nmcolunavalor);
		
		$queryFrom .= "SELECT $groupby
					,COUNT(*)  AS ".filtroManterContratoEmpenho::$NmColNumEmpenhos ." 
					,SUM($querysoma)  AS ".filtroManterContratoEmpenho::$NmColVlEmpenhos."
					FROM $nmTabela GROUP BY $groupby"; 
		
		$queryFrom = "$join ($queryFrom) $NmTabelaResultado ON";
		$separador = "AND";
		foreach ($arrayColunasRetornadas as $chave){
			$sqlON .= " $NmTabelaContrato.$chave=$NmTabelaResultado.$chave \n $separador";
		}
		$sqlON = removerUltimaString($separador, $sqlON);
		$queryFrom .= $sqlON;
		
		return $queryFrom;		
	}
	

	function getSQLValuesInsert($vo) {
		//$vo = new voContratoEmpenho();
		$retorno = "";
		$retorno .= $this->getVarComoNumero ($vo->ano) . ",";
		$retorno .= $this->getVarComoNumero ($vo->cdUG) . ",";
		$retorno .= $this->getVarComoString($vo->tipo) . ",";
		$retorno .= $this->getVarComoNumero ($vo->cd) . ",";

		$retorno .= $this->getVarComoNumero ( $vo->vocontrato->anoContrato ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontrato->cdContrato ) . ",";
		$retorno .= $this->getVarComoString ( $vo->vocontrato->tipo ) . ",";
		$retorno .= $this->getVarComoString ( $vo->vocontrato->cdEspecie ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontrato->sqEspecie ) . ",";
				
		$retorno .= $this->getVarComoData($vo->data). ",";
		$retorno .= $this->getVarComoNumero($vo->numDocSEI). ",";
		$retorno .= $this->getVarComoString($vo->numDOCCredor). ",";
		
		$retorno .= $this->getVarComoDecimal ( $vo->valor);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		$sqlConector = "";
		$vocontrato = $vo->vocontrato;
		 
		if(isContratoValido($vocontrato)){
			//$vo = new voContratoEmpenho();			
			//$vocontrato = new vocontrato();
			$retorno .= $sqlConector . vocontrato::$nmAtrAnoContrato . " = " . $this->getVarComoNumero($vocontrato->anoContrato);
			$sqlConector = ",";
			$retorno .= $sqlConector . vocontrato::$nmAtrTipoContrato . " = " . $this->getVarComoString($vocontrato->tipo);
			$sqlConector = ",";				
			$retorno .= $sqlConector . vocontrato::$nmAtrCdContrato . " = " . $this->getVarComoNumero($vocontrato->cdContrato);
			$sqlConector = ",";
			$retorno .= $sqlConector . vocontrato::$nmAtrCdEspecieContrato . " = " . $this->getVarComoString($vocontrato->cdEspecie);
			$sqlConector = ",";
			$retorno .= $sqlConector . vocontrato::$nmAtrSqEspecieContrato . " = " . $this->getVarComoString($vocontrato->sqEspecie);
			$sqlConector = ",";				
		}
		
		$retorno .= $sqlConector . voContratoEmpenho::$nmAtrValor . " = " . $this->getVarComoDecimal($vo->valor);
		$sqlConector = ",";		

		$retorno .= $sqlConector . voContratoEmpenho::$nmAtrData . " = " . $this->getVarComoData($vo->data);
		$sqlConector = ",";
				
		$retorno .= $sqlConector . voContratoEmpenho::$nmAtrNumDocSEI . " = " . $this->getVarComoNumero($vo->numDocSEI);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voContratoEmpenho::$nmAtrNumDocCredor . " = " . $this->getVarComoString($vo->numDOCCredor);
		$sqlConector = ",";		
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		return $retorno;
	}	
}
?>