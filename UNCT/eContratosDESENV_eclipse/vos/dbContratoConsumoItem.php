<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_util . "bibliotecaPlanilha.php");

//o db nao herdada do dbcontratoitem porque precisa usar metodos de mesmo nome da classe avô, e isso nao eh possivel em php
class dbContratoConsumoItem extends dbprocesso {
	//static $FLAG_PRINTAR_SQL = true;

	function consultarPorChaveTela($vo, $isHistorico) {
		//varDumpAdmin($vo);
		//static::$FLAG_PRINTAR_SQL = true;
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );

		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				voContratoEventoItem::$nmAtrQtd,
				voContratoEventoItem::$nmAtrVlUnitario,
				voContratoEventoItem::$nmAtrVlItem,
				voContratoEventoItem::$nmAtrFator,
				
				voContratoEvento::$nmAtrInCaracteristicas,
				voContratoEvento::$nmAtrDtReferencia,
				voContratoEvento::$nmAtrVlMensal,
				voContratoEvento::$nmAtrVlGlobal,				
		);

		$queryFrom .= "\n INNER JOIN " . $nmTabelaContratoEventoItem;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabela . "." . voContratoEvento::$nmAtrTp;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabela . "." . voContratoEvento::$nmAtrSq;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabela . "." . voContratoEventoItem::$nmAtrCdItem;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrSqLote . "=" . $nmTabela . "." . voContratoEventoItem::$nmAtrSqLote;
		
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
	 * @param unknown $filtro
	 * INCLUI OS VALORES LIMITADOS POR AREA DO QTD ORIGINAL
	 * @return string
	 */
	function consultarTelaConsultaFiltroSaldoSCI($filtro) {		
		//static::$FLAG_PRINTAR_SQL = true;
		$isconsultaTelaSaldo = $filtro->isConsultaSaldoTela();
		$filtro->isConsultaSaldo = true;
		$isConsultaPaginaSaldoSCI = $filtro->isConsultaSaldoSCI;
		//varDumpAdmin($isConsultaPaginaSaldoSCI);
		$isConsultaSaltoTotal = getAtributoComoBooleano($filtro->inAutorizacaoSaldoTotal);
		$isTrazerPorArea = !$isConsultaSaltoTotal;
		//$isTrazerPorArea = true;
		
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		//$isConsultaBaseConsumo = false;
		$vo = new voContratoConsumoItem();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
		$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
		//para o caso de uma area usar saldo da outra
		$nmTabelaSaldoConsumoOutraArea = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumoOutraArea;
		
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
		//$nmTabelaContratoEventoItemConsumo = voContratoConsumoItemgetNmTabelaStatic ( false );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoConsumoItem = $nmTabela;
		$nmTabValoresOriginais = filtroManterContratoConsumoItem::$NmTabelaQTDOriginal;
		$nmTabValoresOriginaisOutraArea = filtroManterContratoConsumoItem::$NmTabelaQTDOriginalOutraArea;		
		
		//se for consulta total nao passa a area		
		$vlcolunaQtExecucaoOriginal = "$nmTabelaSaldoConsumo." . voContratoQTDCentralIT::$nmAtrQtd;
		$vlcolunaVALORExecucaoOriginal = filtroManterContratoConsumoItem::getVlOriginalExecucao($nmTabelaContratoEventoItem, $vlcolunaQtExecucaoOriginal);
		$arrayParam[] = $vlcolunaQtExecucaoOriginal;
		$arrayParam[] = $vlcolunaVALORExecucaoOriginal;
		
		$arrayAtributosTotalizadores = filtroManterContratoConsumoItem::getArraySQLOperacoesTotalizadores($filtro, $arrayParam, !$isConsultaSaltoTotal);
		
		$arrayColunasRetornadasComum = array (
				"$nmTabelaContratoEventoItem.*",
				/*"$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrCdItem,
				"$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrSqLote,*/
				 	
					"$vlcolunaQtExecucaoOriginal AS " . filtroManterContratoConsumoItem::$nmColQtdOriginalArea,					
					"$vlcolunaVALORExecucaoOriginal AS " . filtroManterContratoConsumoItem::$nmColVlOriginalArea,			
	
				"$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrTpDoc,
				"$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrQtd ." AS " . filtroManterContratoConsumoItem::$nmColQtdTotal,
				"$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrVlConsumo . " AS " . filtroManterContratoConsumoItem::$nmColVlConsumoTotal,
	
				$arrayAtributosTotalizadores[0] . " AS " . filtroManterContratoConsumoItem::$nmColSALDOQtdTotal,
				$arrayAtributosTotalizadores[1] . " AS " . filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal,
		);	
		
		if(!$isConsultaSaltoTotal){
			//$arrayColunasRetornadasComum[] = "$nmTabelaSaldoConsumoOutraArea.".voContratoConsumoItem::$nmAtrQtd ." AS " . filtroManterContratoConsumoItem::$nmColQtdTotalOutraArea;			
		}
		
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT DISTINCT " . $atributos;
		$queryFrom = " FROM $nmTabelaContratoEventoItem ";
	
		//$arraygroupbysaldo = voContratoEventoItem::getAtributosChavePrimaria();
		$arraygroupbysaldo = voContratoInfo::getAtributosChavePrimariaComNomeTabela($nmTabelaContratoEventoItem);
		$arraygroupbysaldo[] = voContratoConsumoItem::$nmAtrTpDoc;
		$arraygroupbysaldo[] = "$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrCdItem;	
		$arraygroupbysaldo[] = voContratoQTDCentralIT::$nmAtrInArea;
		//o retorno deve vir a AREA
		$str_arrayatributossaldo = getSQLStringFormatadaColecaoIN($arraygroupbysaldo);		
		
		$queryitemContrato .= $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;		
								
		//varDumpAdmin(" saldo db total? $isConsultaSaltoTotal");
		if(!$isConsultaSaltoTotal){
			//verificar query de eventual saldo utilizado pela outra area
			$filtrooutraarea = clone $filtro;
			$outraArea = dominioAreaSEFAZ::getAreaOutra($filtro->inArea);
			$filtrooutraarea->inArea = $outraArea;
			//varDumpAdmin("outra area " . $filtro->inArea);
			//varDumpAdmin("outra area");
			$querytabsaldoOutraArea = filtroManterContratoConsumoItem::getQueryTabelaSaldoConsumo($filtrooutraarea, $isconsultaTelaSaldo);
			//varDumpAdmin($querytabsaldoOutraArea);
			
			$queryitemContratoOutraArea = str_replace($nmTabelaSaldoConsumo, $nmTabelaSaldoConsumoOutraArea, $queryitemContrato);
			$queryitemContratoOutraArea = str_replace($nmTabelaContratoEventoItem, $nmTabelaContratoEventoItem, $queryitemContratoOutraArea);				
			
			$joinOutraArea .= "\n left JOIN ($querytabsaldoOutraArea) $nmTabelaSaldoConsumoOutraArea";
			$joinOutraArea .= "\n ON ";
			$joinOutraArea .= $queryitemContratoOutraArea;
			$joinOutraArea .= " AND " . $nmTabelaSaldoConsumoOutraArea . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem;
			//como aqui ja se sabe que o valor consumido eh da outra area, nao precisa fazer join com a area
			if($isTrazerPorArea){
				$joinOutraArea .= " AND $nmTabelaSaldoConsumoOutraArea." . voContratoEventoItem::$nmAtrSqLote . "=$outraArea";
			}				
		}
		
		$querytabsaldo = filtroManterContratoConsumoItem::getQueryTabelaSaldoConsumo($filtro, $isconsultaTelaSaldo);
		//echo $querytabsaldo;
	
		$queryFrom .= "\n left JOIN ($querytabsaldo) \n $nmTabelaSaldoConsumo";
		$queryFrom .= "\n ON ";
		$queryFrom .= $queryitemContrato;
		$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem;
		if($isTrazerPorArea){			
			$queryFrom .= " AND $nmTabelaSaldoConsumo." . voContratoEventoItem::$nmAtrSqLote . "= $nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote;
		}
		
		//para o caso de precisar subtrair eventual saldo usado pela outra area
		$queryFrom .= $joinOutraArea;	
		
		$queryJoinContrato = str_replace($nmTabelaSaldoConsumo, $nmTabelaContrato, $queryitemContrato);		
			
		$queryFrom .= "\n LEFT JOIN $nmTabelaContrato ";
		$queryFrom .= "\n ON $queryJoinContrato ";
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
		
		if($isConsultaSaltoTotal){			
				//agrupar para considerar eventual valor usado pela outra area e dar o valor total
				/*$groupby[] = voContratoEventoItem::$nmAtrCdItem;
				$groupby[] = voContratoEventoItem::$nmAtrSqLote;
				$groupby[] = voContratoConsumoItem::$nmAtrTpDoc;
					
				$groupby = getSQLStringFormatadaColecaoIN($groupby);
				$filtro->groupby  = $groupby;*/
			//$filtro = new filtroManterContratoConsumoItem();
			$filtro->isRetornarQueryCompleta = true;
			$this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
			$query = $filtro->getSQL_QUERY_COMPLETA();
			
			$nmAtributoSqLote = voContratoEventoItem::$nmAtrSqLote; 
			$groupby[] = voContratoEventoItem::$nmAtrCdItem;
			//$groupby[] = voContratoEventoItem::$nmAtrSqLote;
			$groupby[] = voContratoConsumoItem::$nmAtrTpDoc;
			$groupby[] = voContratoEventoItem::$nmAtrVlUnitario;
			$groupby[] = voContratoEventoItem::$nmAtrFator;
			$groupby = getSQLStringFormatadaColecaoIN($groupby);
			
			$nmColSALDOQtdTotal = filtroManterContratoConsumoItem::$nmColSALDOQtdTotal;
			$nmColSALDOVlConsumoTotal = filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal;
			
			$nmColQTDOriginal = filtroManterContratoConsumoItem::$nmColQtdOriginalArea;
			$nmColVlOriginal = filtroManterContratoConsumoItem::$nmColVlOriginalArea;
			
			$nmColQTDTermo = voContratoEventoItem::$nmAtrQtd;
			$nmColVlTermo = voContratoEventoItem::$nmAtrVlItem;
				
			$nmColQTDConsumo = filtroManterContratoConsumoItem::$nmColQtdTotal;
			$nmColVlConsumo = filtroManterContratoConsumoItem::$nmColVlConsumoTotal;						
			
			$query = "SELECT DISTINCT $groupby
				,SUM($nmColSALDOQtdTotal) AS $nmColSALDOQtdTotal
				,SUM($nmColSALDOVlConsumoTotal) AS $nmColSALDOVlConsumoTotal  
				
				,SUM($nmColQTDOriginal) AS $nmColQTDOriginal
				,SUM($nmColVlOriginal) AS $nmColVlOriginal				
				
			FROM ($query) TAB_FIM GROUP BY $groupby,$nmAtributoSqLote";
			return $this->consultarEntidade($query, false);				
		}				
						
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
		
	}
		
	/**
	 * novo metodo para permitir a consulta considerando a continuidade dos contratos, e nao somente aquilo consumido por um termo especifico
	 * @param unknown $filtro
	 * @return string|void|string
	 */
	function consultarTelaConsultaFiltroSaldoSCIAtual($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		$isconsultaTelaSaldo = $filtro->isConsultaSaldoTela();
		$filtro->isConsultaSaldo = true;
		$isConsultaPaginaSaldoSCI = $filtro->isConsultaSaldoSCI;
		//varDumpAdmin($isConsultaPaginaSaldoSCI);
		$isConsultaSaltoTotal = getAtributoComoBooleano($filtro->inAutorizacaoSaldoTotal);
		$isTrazerPorArea = !$isConsultaSaltoTotal;
		//$isTrazerPorArea = true;
	
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		//$isConsultaBaseConsumo = false;
		$vo = new voContratoConsumoItem();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
		$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
		//para o caso de uma area usar saldo da outra
		$nmTabelaSaldoConsumoOutraArea = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumoOutraArea;
	
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
		//$nmTabelaContratoEventoItemConsumo = voContratoConsumoItemgetNmTabelaStatic ( false );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoConsumoItem = $nmTabela;
		$nmTabValoresOriginais = filtroManterContratoConsumoItem::$NmTabelaQTDOriginal;
		$nmTabValoresOriginaisOutraArea = filtroManterContratoConsumoItem::$NmTabelaQTDOriginalOutraArea;
	
		//se for consulta total nao passa a area
		$vlcolunaQtExecucaoOriginal = "$nmTabelaSaldoConsumo." . voContratoQTDCentralIT::$nmAtrQtd;
		$vlcolunaVALORExecucaoOriginal = filtroManterContratoConsumoItem::getVlOriginalExecucao($nmTabelaContratoEventoItem, $vlcolunaQtExecucaoOriginal);
		$arrayParam[] = $vlcolunaQtExecucaoOriginal;
		$arrayParam[] = $vlcolunaVALORExecucaoOriginal;
	
		$arrayAtributosTotalizadores = filtroManterContratoConsumoItem::getArraySQLOperacoesTotalizadores($filtro, $arrayParam, !$isConsultaSaltoTotal);
	
		$arrayColunasRetornadasComum = array (
				"$nmTabelaContratoEventoItem.*",
				/*"$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrCdItem,
					"$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrSqLote,*/
	
				"$vlcolunaQtExecucaoOriginal AS " . filtroManterContratoConsumoItem::$nmColQtdOriginalArea,
				"$vlcolunaVALORExecucaoOriginal AS " . filtroManterContratoConsumoItem::$nmColVlOriginalArea,
	
				"$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrTpDoc,
				"$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrQtd ." AS " . filtroManterContratoConsumoItem::$nmColQtdTotal,
				"$nmTabelaSaldoConsumo.".voContratoConsumoItem::$nmAtrVlConsumo . " AS " . filtroManterContratoConsumoItem::$nmColVlConsumoTotal,
	
				$arrayAtributosTotalizadores[0] . " AS " . filtroManterContratoConsumoItem::$nmColSALDOQtdTotal,
				$arrayAtributosTotalizadores[1] . " AS " . filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal,
		);
		
		/*if(!$isConsultaSaltoTotal){
			$arrayColunasRetornadasComum[] = "$nmTabelaSaldoConsumoOutraArea.".voContratoConsumoItem::$nmAtrQtd ." AS " . filtroManterContratoConsumoItem::$nmColQtdTotalOutraArea;
		}*/		
		
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT DISTINCT " . $atributos;
		$queryFrom = " FROM $nmTabelaContratoEventoItem ";
	
		//$arraygroupbysaldo = voContratoEventoItem::getAtributosChavePrimaria();
		$arraygroupbysaldo = voContratoInfo::getAtributosChavePrimariaComNomeTabela($nmTabelaContratoEventoItem);
		$arraygroupbysaldo[] = voContratoConsumoItem::$nmAtrTpDoc;
		$arraygroupbysaldo[] = "$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrCdItem;
		$arraygroupbysaldo[] = voContratoQTDCentralIT::$nmAtrInArea;
		//o retorno deve vir a AREA
		$str_arrayatributossaldo = getSQLStringFormatadaColecaoIN($arraygroupbysaldo);
	
		$queryitemContrato .= $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		
		/*$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryitemContrato .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;*/
	
		//varDumpAdmin(" saldo db total? $isConsultaSaltoTotal");
		/*if(!$isConsultaSaltoTotal){
			//verificar query de eventual saldo utilizado pela outra area
			$filtrooutraarea = clone $filtro;
			$outraArea = dominioAreaSEFAZ::getAreaOutra($filtro->inArea);
			$filtrooutraarea->inArea = $outraArea;
			//varDumpAdmin("outra area " . $filtro->inArea);
			//varDumpAdmin("outra area");
			$querytabsaldoOutraArea = filtroManterContratoConsumoItem::getQueryTabelaSaldoConsumoAtual($filtrooutraarea, $isconsultaTelaSaldo);
			//varDumpAdmin($querytabsaldoOutraArea);
				
			$queryitemContratoOutraArea = str_replace($nmTabelaSaldoConsumo, $nmTabelaSaldoConsumoOutraArea, $queryitemContrato);
			$queryitemContratoOutraArea = str_replace($nmTabelaContratoEventoItem, $nmTabelaContratoEventoItem, $queryitemContratoOutraArea);
				
			$joinOutraArea .= "\n left JOIN ($querytabsaldoOutraArea) $nmTabelaSaldoConsumoOutraArea";
			$joinOutraArea .= "\n ON ";
			$joinOutraArea .= $queryitemContratoOutraArea;
			$joinOutraArea .= " AND " . $nmTabelaSaldoConsumoOutraArea . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem;
			// $joinOutraArea .= " AND " . $nmTabelaSaldoConsumoOutraArea . "." . voContratoEventoItem::$nmAtrCdItem . "<>5220467";
			//como aqui ja se sabe que o valor consumido eh da outra area, nao precisa fazer join com a area
			if($isTrazerPorArea){
				$joinOutraArea .= " AND $nmTabelaSaldoConsumoOutraArea." . voContratoEventoItem::$nmAtrSqLote . "=$outraArea";
			}
		}*/
	
		$querytabsaldo = filtroManterContratoConsumoItem::getQueryTabelaSaldoConsumoAtual($filtro, $isconsultaTelaSaldo);
		//echo $querytabsaldo;
	
		$queryFrom .= "\n left JOIN ($querytabsaldo) \n $nmTabelaSaldoConsumo";
		$queryFrom .= "\n ON ";
		$queryFrom .= $queryitemContrato;
		$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem;
		if($isTrazerPorArea){
			$queryFrom .= " AND $nmTabelaSaldoConsumo." . voContratoEventoItem::$nmAtrSqLote . "= $nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote;
		}
	
		//para o caso de precisar subtrair eventual saldo usado pela outra area
		$queryFrom .= $joinOutraArea;
	
		$queryJoinContrato = str_replace($nmTabelaSaldoConsumo, $nmTabelaContrato, $queryitemContrato);
			
		$queryFrom .= "\n LEFT JOIN $nmTabelaContrato ";
		$queryFrom .= "\n ON $queryJoinContrato ";
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
	
		if($isConsultaSaltoTotal){			
			//agrupar para considerar eventual valor usado pela outra area e dar o valor total
			/*$groupby[] = voContratoEventoItem::$nmAtrCdItem;
			 $groupby[] = voContratoEventoItem::$nmAtrSqLote;
			 $groupby[] = voContratoConsumoItem::$nmAtrTpDoc;
			 	
			 $groupby = getSQLStringFormatadaColecaoIN($groupby);
			 $filtro->groupby  = $groupby;*/
			//$filtro = new filtroManterContratoConsumoItem();
			$filtro->isRetornarQueryCompleta = true;
			$this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
			$query = $filtro->getSQL_QUERY_COMPLETA();
				
			$nmAtributoSqLote = voContratoEventoItem::$nmAtrSqLote;
			$groupby[] = voContratoEventoItem::$nmAtrCdItem;
			//$groupby[] = voContratoEventoItem::$nmAtrSqLote;
			$groupby[] = voContratoConsumoItem::$nmAtrTpDoc;
			$groupby[] = voContratoEventoItem::$nmAtrVlUnitario;
			$groupby[] = voContratoEventoItem::$nmAtrFator;
			$groupby = getSQLStringFormatadaColecaoIN($groupby);
				
			$nmColSALDOQtdTotal = filtroManterContratoConsumoItem::$nmColSALDOQtdTotal;
			$nmColSALDOVlConsumoTotal = filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal;
				
			$nmColQTDOriginal = filtroManterContratoConsumoItem::$nmColQtdOriginalArea;
			$nmColVlOriginal = filtroManterContratoConsumoItem::$nmColVlOriginalArea;
				
			$nmColQTDTermo = voContratoEventoItem::$nmAtrQtd;
			$nmColVlTermo = voContratoEventoItem::$nmAtrVlItem;
	
			$nmColQTDConsumo = filtroManterContratoConsumoItem::$nmColQtdTotal;
			$nmColVlConsumo = filtroManterContratoConsumoItem::$nmColVlConsumoTotal;
				
			$query = "SELECT DISTINCT $groupby
			,SUM($nmColSALDOQtdTotal) AS $nmColSALDOQtdTotal
			,SUM($nmColSALDOVlConsumoTotal) AS $nmColSALDOVlConsumoTotal
	
			,SUM($nmColQTDOriginal) AS $nmColQTDOriginal
			,SUM($nmColVlOriginal) AS $nmColVlOriginal
	
			FROM ($query) TAB_FIM GROUP BY $groupby,$nmAtributoSqLote";
			return $this->consultarEntidade($query, false);
		}
	
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
	
	}	
		
	function consultarTelaConsultaFiltroSaldoPorProjeto($filtro) {		
		//static::$FLAG_PRINTAR_SQL = true;
		$filtro->isConsultaSaldo = true;		
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		//$isConsultaBaseConsumo = false;
		$vo = new voContratoConsumoItem();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaProjetoCentralIt = voProjetoCentralIt::getNmTabela();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela();		
		$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
		
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		
		$arrayColunasRetornadasComum = array (
				"$nmTabela.".vocontrato::$nmAtrCdContrato,
				"$nmTabela.".vocontrato::$nmAtrAnoContrato,
				"$nmTabela.".vocontrato::$nmAtrTipoContrato,
				//"$nmTabelaContratoEventoItem.".voContratoEvento::$nmAtrTp,
				
				voContratoConsumoItem::$nmAtrCdItemNivel2,
				voContratoConsumoItem::$nmAtrTpDoc,
				
				voProjetoCentralIt::$nmAtrDescricao,				
				/*"SUM(".voContratoConsumoItem::$nmAtrQtd .") AS " . filtroManterContratoConsumoItem::$nmColQtdTotal,
				"SUM(".voContratoConsumoItem::$nmAtrVlConsumo .") AS " . filtroManterContratoConsumoItem::$nmColVlConsumoTotal,*/
				
				"COUNT(*) AS " . filtroManterContratoConsumoItem::$nmColNumDocs,
				"SUM(".voContratoConsumoItem::$nmAtrQtd .") AS " . voContratoConsumoItem::$nmAtrQtd,
				"SUM(".voContratoConsumoItem::$nmAtrVlConsumo .") AS " . voContratoConsumoItem::$nmAtrVlConsumo,					
		);
	
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		$queryFrom = " FROM $nmTabela ";
	
		$arraygroupbysaldo = voContratoInfo::getAtributosChavePrimariaComNomeTabela($nmTabela);
		$arraygroupbysaldo[] = voContratoConsumoItem::$nmAtrTpDoc;
		$arraygroupbysaldo[] = voContratoConsumoItem::$nmAtrCdItemNivel2;	
	
		$queryFrom .= "\n LEFT JOIN $nmTabelaContratoEventoItem ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;
		
		$queryFrom .= " AND " . $nmTabela . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem;
		$queryFrom .= " AND " . $nmTabela . "." . voContratoEventoItem::$nmAtrSqLote . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrSqLote;
		
		$queryFrom .= " AND " . $nmTabela . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrTp;
		$queryFrom .= " AND " . $nmTabela . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrSq;

		$queryFrom .= "\n LEFT JOIN $nmTabelaProjetoCentralIt ";
		$queryFrom .= "\n ON ";
		$queryFrom .= "$nmTabela." . voContratoConsumoItem::$nmAtrCdItemNivel2 . "=$nmTabelaProjetoCentralIt." . voProjetoCentralIt::$nmAtrCd;
		
		/*$queryFrom .= "\n LEFT JOIN $nmTabelaContrato ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";*/
		
		//varDumpAdmin($filtro->cdAtrOrdenacao);
		
		$filtro->groupby = $arraygroupbysaldo;
	
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
		//return $this->consultarFiltroPorSubstituicao($filtro, $query);
	}
		
	function consultarTelaConsultaFiltro($filtro) {
				//static::$FLAG_PRINTAR_SQL = true;
				//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
				//$isConsultaBaseConsumo = false;
				$vo = new voContratoConsumoItem();
				$isHistorico = $filtro->isHistorico;
				$isConsultaPorChave = false;
				$nmTabelaConsumoOS = $nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
				$nmTabelaSaldoConsumo = filtroManterContratoConsumoItem::$NmTabelaSaldoConsumo;
				$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
				$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
				$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
			
				$arrayColunasRetornadasComum = array (
						"$nmTabela.*",
			
						"$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrFator,
						"$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrVlUnitario,
						"$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrQtd,
						"$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrVlItem,
			
						"$nmTabelaContrato." . vocontrato::$nmAtrInCaracteristicas,
				);
			
				$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
				$querySelect .= "SELECT " . $atributos;
				$queryFrom = " FROM $nmTabela  ";
				$queryFrom .= "\n left JOIN $nmTabelaContratoEventoItem ";
				$queryFrom .= "\n ON ";
				$queryFrom .= $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabela . "." . voContratoEvento::$nmAtrTp;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabela . "." . voContratoEvento::$nmAtrSq;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabela . "." . voContratoEventoItem::$nmAtrCdItem;
				$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrSqLote . "=" . $nmTabela . "." . voContratoEventoItem::$nmAtrSqLote;
			
				$arraygroupbydoc = voContratoConsumoItem::getAtributosChaveLogicaPorTpDoc();
			
				//TERMO PARA SUBSTITUIR FILTRO INTERNO QUANDO O CASO
				//SUBSTITUI NO FILTROMANTERCONTRATOCONSUMOITEM
				$STR_SUBSTITUICAO = filtroManter::$CD_CAMPO_SUBSTITUICAO;
				$str_arraygroupby = getSQLStringFormatadaColecaoIN($arraygroupbydoc);
				$tpdocaconsultar = dominioTpDocConsumo::$CD_DOC_OS;
				$querytabFA .= "SELECT $str_arraygroupby ";
				$querytabFA .= ", COUNT(*) AS " . filtroManterContratoConsumoItem::$nmColNumDocs;
				$querytabFA .= " FROM $nmTabela WHERE ".voContratoConsumoItem::$nmAtrTpDoc." = ".getVarComoString($tpdocaconsultar)." GROUP BY $str_arraygroupby ";
			
				//echoo($querytabFA);
			
				//$filtro = new filtroManterContratoConsumoItem();
				$strASubstituir = $filtro->getFiltroAtributosASubstituirComplementar();
				$querytabsaldo = str_replace($STR_SUBSTITUICAO, $strASubstituir, $querytabsaldo);
			
				$queryFrom .= "\n LEFT JOIN $nmTabelaContrato ";
				$queryFrom .= "\n ON ";
				$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
				$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
				$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
				$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
				$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
				$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
			
				//$filtro = new filtroManterContratoItem();
				return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
			}
			
	
	/**
	 * consulta o item do contrato evento e o saldo a consumir
	 * @param unknown $filtro
	 * @return void|string
	 */
	function consultarItemSaldoConsumo($filtro) {
		$vo = new voContratoConsumoItem();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaSaldoConsumo = $nmTabela . "_SALDO";
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
	
		$atributoQTDitem = "$nmTabelaContratoEventoItem.". voContratoEventoItem::$nmAtrQtd;
		$atributoQTDitem = getSQLCOALESCE(array($atributoQTDitem,0));
		$atributoQTDconsumo = "$nmTabelaSaldoConsumo.". voContratoConsumoItem::$nmAtrQtd;
		$atributoQTDconsumo = getSQLCOALESCE(array($atributoQTDconsumo,0));
	
		$atributoVALORditem = "$nmTabelaContratoEventoItem.". voContratoEventoItem::$nmAtrVlItem;
		$atributoVALORditem = getSQLCOALESCE(array($atributoVALORditem,0));
		$atributoVALORconsumo = "$nmTabelaSaldoConsumo.". voContratoConsumoItem::$nmAtrVlConsumo;
		$atributoVALORconsumo = getSQLCOALESCE(array($atributoVALORconsumo,0));
	
		$atributoQTDSaldo = "$atributoQTDitem - $atributoQTDconsumo";
		$atributoVALORSaldo = "$atributoVALORditem - $atributoVALORconsumo";
			
		$arrayColunasRetornadasComum = array (
				"$nmTabelaContratoEventoItem.*",
				"$nmTabelaContrato." . vocontrato::$nmAtrInCaracteristicas,
				"($atributoQTDSaldo) AS " . filtroManterContratoConsumoItem::$nmColQtdTotal, //saldo a consumir
				"($atributoVALORSaldo) AS " . filtroManterContratoConsumoItem::$nmColVlConsumoTotal, //saldo a consumir
		);	
	
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		$queryFrom = " FROM $nmTabelaContratoEventoItem  ";
	
		$arraygroupbysaldo = voContratoEventoItem::getAtributosChavePrimaria();		
		$isSaldoTAAcumuladoPorEscopo = $filtro->isSaldoTACumulavel;
		if($isSaldoTAAcumuladoPorEscopo){
			//o saldo acumulado deixara de 1 TA apenas, e passará a ser de todo o contrato
			$arraygroupbysaldo = voContratoInfo::getAtributosChavePrimaria();
			$arraygroupbysaldo[]  = voContratoEventoItem::$nmAtrCdItem;				
		}
		$arraygroupbysaldo[] = voContratoConsumoItem::$nmAtrTpDoc;
		
		$STR_SUBSTITUICAO = filtroManter::$CD_CAMPO_SUBSTITUICAO;
		$str_arraygroupbysaldo = getSQLStringFormatadaColecaoIN($arraygroupbysaldo);		
		$querytabsaldo .= "SELECT $str_arraygroupbysaldo, SUM(".voContratoConsumoItem::$nmAtrQtd.") AS " . voContratoConsumoItem::$nmAtrQtd ;
		$querytabsaldo .= ", SUM(".voContratoConsumoItem::$nmAtrVlConsumo.") AS " . voContratoConsumoItem::$nmAtrVlConsumo;
		$querytabsaldo .= " FROM $nmTabela $STR_SUBSTITUICAO GROUP BY $str_arraygroupbysaldo ";
		
		//$filtro = new filtroManterContratoConsumoItem();
		$strASubstituir = $filtro->getFiltroAtributosASubstituirComplementar();
		$querytabsaldo = str_replace($STR_SUBSTITUICAO, $strASubstituir, $querytabsaldo);
	
		$queryFrom .= "\n LEFT JOIN ($querytabsaldo) $nmTabelaSaldoConsumo";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem;
		
		if(!$isSaldoTAAcumuladoPorEscopo){
			$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
			$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;
			$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrTp;
			$queryFrom .= " AND " . $nmTabelaSaldoConsumo . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrSq;
			//ATENCAO: AQUI TEM QUE CONSIDERAR O FATO DE QUE SE O ADITIVO NAO MODIFICAR LOTE, O LOTE DEVE SER CONSIDERADO NO JOIN
			//LEMBRAR DE CORRIGIR ESSA FALHA PARA OS CONTRATOS QUE MANTEM LOTES DO TERMO ANTERIOR, E NAO O REINICIAM
			$queryFrom .= " AND $nmTabelaSaldoConsumo." . voContratoEventoItem::$nmAtrSqLote . "=$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote;
		}
	
		$queryFrom .= "\n LEFT JOIN $nmTabelaContrato ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
	
	
		//$filtro = new filtroManterContratoItem();
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
	}
	
	function validarInclusao($vo) {
		//$vo = new voContratoConsumoItem();
		//varDumpAdmin($vo);
		$PERMITE_NEGATIVO = $vo->isPermiteSaldoNegativo; 
		$qtdconsumo = $vo->qtd;
		$valor = $vo->vlConsumo;
		$cditem = $vo->vocontratoeventoitem->cdItem;
		$sqlote = $vo->vocontratoeventoitem->sqLote;
		//varDumpAdmin($vo->vocontratoeventoitem);
		$dtreferencia = $vo->dtReferencia;
		$numdoc = $vo->numDoc;
		
		$idvoconsumo = $vo->getMensagemRetornoTelaSucesso();
		if(!isAtributoValido($qtdconsumo) && !isAtributoValido($valor)){
			throw new excecaoAtributoInvalido("Informações de quantidade e valor inválidos. Verifique a planilha: $idvoconsumo");
		}
		
		if(!isAtributoValido($numdoc)){
			throw new excecaoAtributoInvalido("Número do documento SEI inválido '$numdoc': $idvoconsumo");
		}
		if(!isAtributoValido($dtreferencia)){
			throw new excecaoAtributoInvalido("Data inválida '$dtreferencia': $idvoconsumo");
		}
					
		if(!isAtributoValido($valor)){
			throw new excecaoAtributoInvalido("Atributo 'valor' não pode ser zero: $idvoconsumo");
		}
		
		if(!isAtributoValido($qtdconsumo)){
			throw new excecaoAtributoInvalido("Atributo 'qtd' não pode ser zero: $idvoconsumo");
		}	
				
		//$vo = new voContratoConsumoItem();
		$voconsulta = clone $vo;
		$arraysaldo = validarSaldoConsumoItem($voconsulta);
		
		//echoo("Saldo valor $saldovl e consumo valor $valor|| saldo qtd $saldoqtd e consumo qtd $qtdconsumo");
		//$votermo = new vocontrato();
	}	
	
	function incluir($vo) {
		$vocontratoevento = $vo->vocontratoeventoitem->vocontratoevento;
		$temArquivoImportacao = isArquivoUpLoadSelecionado(constantes::$ID_REQ_FILE_IMPORTACAO_ITEM);
		if($temArquivoImportacao){
			isUpLoadValido(voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM);
			return $this->incluirVariosItensExcel($vo);
		}else{
			return $this->incluirUmItem($vo);
		}
	}
	
	function incluirUmItem($vo) {
		$this->validarInclusao ( $vo );
		$retorno = $vo;
		parent::incluir($vo);
		return $retorno;
	}
	
	function incluirVariosItensExcel($vo) {
		//$vo = new voContratoConsumoItem();
		$this->cDb->retiraAutoCommit ();
		$retorno = $vo;
		$vocontratoevento = $vo->vocontratoeventoitem->vocontratoevento;
		try {
			$log = "";
			//$vocontratoevento = new voContratoEvento();
			importarItensContratoConsumo($vocontratoevento, $this, $log);
	
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
	
		//$retorno = new voContratoEventoItem();
		$msgComple = $retorno->getMsgComplementarRetornoTela();
		$retorno->setMsgComplementarRetornoTela($msgComple . "<br>$log");
	
		return $retorno;
	}
		
	function getSQLValuesInsert($vo) {
		//$vo = new voContratoConsumoItem();
		$retorno = "";
		$sq = $vo->sq;
		if (!isAtributoValido($sq)) {
			$sq = $this->getProximoSequencialChaveComposta ( voContratoConsumoItem::$nmAtrSq, $vo );
		}		
		//echoo("LOTE $sqLote");
		$retorno .= $this->getVarComoNumero ($sq) . ",";
		
		$voitem = $vo->vocontratoeventoitem; 
		$cditem = $voitem->cdItem;
		$cditem = removerNaoNumericos($cditem);
		//$cditem = str_replace("-", "", $cditem);
		$retorno .= $this->getVarComoNumero ($voitem->sqLote) . ",";
		$retorno .= $this->getVarComoNumero ( $cditem) . ",";
		$retorno .= $this->getVarComoNumero ( $voitem->vocontratoevento->sq) . ",";
		$retorno .= $this->getVarComoNumero ( $voitem->vocontratoevento->tp ) . ",";
		$retorno .= $this->getVarComoNumero ( $voitem->vocontratoevento->vocontrato->anoContrato ) . ",";
		$retorno .= $this->getVarComoNumero ( $voitem->vocontratoevento->vocontrato->cdContrato ) . ",";
		$retorno .= $this->getVarComoString ( $voitem->vocontratoevento->vocontrato->tipo ) . ",";
		$retorno .= $this->getVarComoString ( $voitem->vocontratoevento->vocontrato->cdEspecie ) . ",";
		$retorno .= $this->getVarComoNumero ( $voitem->vocontratoevento->vocontrato->sqEspecie ) . ",";
						
		$retorno .= $this->getVarComoNumero($vo->inArea) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtReferencia) . ",";
		$retorno .= $this->getVarComoNumero($vo->idDocSEI) . ",";
		$retorno .= $this->getVarComoNumero($vo->numDoc) . ",";
		$retorno .= $this->getVarComoString($vo->tpDoc) . ",";
		$retorno .= $this->getVarComoNumero($vo->cdPessoaFiscal) . ",";
		$retorno .= $this->getVarComoNumero($vo->cdItemNivel2) . ",";
		$retorno .= $this->getVarComoString($vo->inAutorizacaoSaldo) . ",";
		$retorno .= $this->getVarComoString($vo->inCaracteristicas) . ",";
		$retorno .= $this->getVarComoString($vo->obs) . ",";
		
		$retorno .= $this->getVarComoDecimal ( $vo->qtd). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlConsumo) . ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlPercGlosa);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		//throw new excecaoGenerica("Evento nao permitido.");
		$sqlConector = "";
		 
		//$vo = new voContratoConsumoItem();
		if ($vo->tpDoc != null) {
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrTpDoc . " = " . $this->getVarComoString($vo->tpDoc);
			$sqlConector = ",";
		}
		
		if ($vo->numDoc != null) {
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrNumDoc . " = " . $this->getVarComoNumero($vo->numDoc);
			$sqlConector = ",";
		}
		
		$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrDtReferencia . " = " . $this->getVarComoData($vo->dtReferencia);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrIdDocSEI . " = " . $this->getVarComoNumero($vo->idDocSEI);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrCdItemNivel2 . " = " . $this->getVarComoNumero($vo->cdItemNivel2);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrObs . " = " . $this->getVarComoString($vo->obs);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao . " = " . $this->getVarComoString($vo->inAutorizacaoSaldo);
		$sqlConector = ",";
		
		if ($vo->inCaracteristicas != null) {
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ($vo->inCaracteristicas);
		}else{
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrInCaracteristicas . " = null ";
		}
		$sqlConector = ","; 
		
		if ($vo->inArea != null) {
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrInArea . " = " . $this->getVarComoNumero($vo->inArea);
			$sqlConector = ",";
		}
		
		if ($vo->qtd != null) {
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrQtd . " = " . $this->getVarComoDecimal($vo->qtd);
			$sqlConector = ",";
		}
		if ($vo->vlConsumo != null) {		
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrVlConsumo . " = " . $this->getVarComoDecimal($vo->vlConsumo);
			$sqlConector = ",";
		}
		
		//varDumpAdmin($vo);
		//throw new excecaoGenerica("CALMA");
		if ($vo->vlPercGlosa != null) {
			$retorno .= $sqlConector . voContratoConsumoItem::$nmAtrVlPercGlosa . " = " . $this->getVarComoDecimal($vo->vlPercGlosa);
			$sqlConector = ",";			
			//echoo($retorno);
		}
		
		if ($vo->vocontratoeventoitem->cdEfisco != null) {
			$retorno .= $sqlConector . voContratoEventoItem::$nmAtrCdItem . " = " . $this->getVarComoNumero($vo->vocontratoeventoitem->cdItem);
			$sqlConector = ",";
		}
		
		if (isAtributoValido($vo->vocontratoeventoitem->sqLote)) {
			$retorno .= $sqlConector . voContratoEventoItem::$nmAtrSqLote . " = " . $this->getVarComoNumero($vo->vocontratoeventoitem->sqLote);
			$sqlConector = ",";
		}
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		return $retorno;
	}
	
	function consultarOSDAFJulio() {
		$query = "select DISTINCT ctcons_numdoc, ctcons_dtreferencia, ctcons_iddoc_sei from contrato_item_consumo 
				WHERE ctcons_tpdoc = 'OS' 
					AND ctcons_numdoc in (1,11,011,026 ,026,028,028,031 ,031 ,042 ,042 ,043,047,047,055,060,060,061,061,066,066,068,068,072,072,073,074,074,076,076,076,077,077,079,080,080,081,081,082,082,083,084
				,086,086,087,088,089,090,091,092,093,094,095,096,097,100,100,101,102,103,104,105,106,107,108,109,110,111,112,112,116,116,117,117,118,118)ORDER BY ctcons_numdoc ASC";
		$retorno = $this->cDb->consultar ( $query );
		
		if(!isColecaoVazia($retorno)){
			foreach ($retorno as $registro){				
				$retornonova[$registro[voContratoConsumoItem::$nmAtrNumDoc]] = array($registro[voContratoConsumoItem::$nmAtrIdDocSEI], getData($registro[voContratoConsumoItem::$nmAtrDtReferencia]));
			}
		}
		return $retornonova;
	}
	
	function incluirItemContratoConsumoImport($vocontratoevento, $linha, $numLinhaPlanilha=null, $colecaoOSvalidar=null) {
		$vocontratoitem = new voContratoConsumoItem();
		$atributosInsert = $vocontratoitem->getTodosAtributos ();
		$arrayAtribRemover = array (
				vocontrato::$nmAtrDhInclusao,
				vocontrato::$nmAtrDhUltAlteracao
		);
	
		$atributosInsert = removeColecaoAtributos ( $atributosInsert, $arrayAtribRemover );
		$atributosInsert = getColecaoEntreSeparador ( $atributosInsert, "," );
	
		try {			
			$vocontratoitem = $this->getVOImportacaoPlanilha($linha, getIdUsuarioLogado());
			$vocontratoitem->vocontratoeventoitem->vocontratoevento = $vocontratoevento;
			
			if(!isColecaoVazia($colecaoOSvalidar)){
				$array = $colecaoOSvalidar[$vocontratoitem->numDoc];
				//corrige data e numdocsei
				$vocontratoitem->idDocSEI = $array[0];
				$vocontratoitem->dtReferencia = $array[1];
				//echoo("doc.: " . $vocontratoitem->numDoc . "  |Data " . $vocontratoitem->dtReferencia);
			}
	
			$this->validarInclusao($vocontratoitem);
	
			$query = " INSERT INTO " . $vocontratoitem->getNmTabela () . " \n";
			$query .= " (";
			$query .= $atributosInsert;
			$query .= ") ";
	
			$query .= " \nVALUES(";
			$query .= $this->getSQLValuesInsert ($vocontratoitem );
			$query .= ")";
	
			//echoo("query inclusao contrato: $query");
	
			// tenta incluir
			$retorno = $this->cDb->atualizarImportacao ( $query );
	
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echoo("Registro incluido com sucesso: " . $vocontratoitem->toString());
			}
		} catch ( excecaoFimImportacaoContrato $exFim ) {
			echo "<BR> FIM DA IMPORTACAO. <BR>";
			throw $exFim;
		} catch ( Exception $e ) {
			/*if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO_ERRO){
				echo "<BR> ERRO INCLUSAO. LINHA $numLinhaPlanilha <BR>";
				$msgErro = "REGISTRO:: " . $vocontratoitem->toString();
				$msgErro .= "<BR>" . $e->getMessage ();
				echo "<BR>" . $msgErro . "<BR>";
			}*/
			throw $e;
		}
	
		return $vocontratoitem;
	}
	
	function getVOImportacaoPlanilha($linha, $cdusuimportacao = null) {
		if(!isAtributoValido($cdusuimportacao)){
			$cdusuimportacao = 	constantes::$CD_USUARIO_BATCH;
		}
	
		$sqLote = $linha ["A"];
		$cdefisco = $linha ["B"];
		$qtd = $linha ["C"];
		$vlItem = $linha ["D"];
		$docSEI = $linha ["E"];
		$doc = $linha ["F"];
		$tpdoc = $linha ["G"];
		$data = $linha ["H"];
		$cdClassificacaoNivel2 = $linha ["I"];		
		$cdfiscal = $linha ["J"];		
		$inarea = $linha ["K"];
		$vlpercglosa = $linha ["L"];
		//$PERMITE_NEGATIVO = getAtributoComoBooleano($linha ["K"]);

		$retorno = new voContratoConsumoItem();
		
		if(isAtributoValido($data)){
			if(!isDataValidaHtml($data)){
				$data = getDataHTMLDeDataExcel($data);
				//echoo("data formatada " . $data);
			}
			$retorno->dtReferencia = $data;
		}else{
			$retorno->dtReferencia = null;
		}
			
		//$retorno->isPermiteSaldoNegativo = $PERMITE_NEGATIVO;
		$vocontratoeventoitem = new voContratoEventoItem();
		//echoo("lote " . $sqLote);
		$vocontratoeventoitem->sqLote = removerNaoNumericos($sqLote);
		//echoo("lote " . $vocontratoeventoitem->sqLote);
		$vocontratoeventoitem->cdItem = removerNaoNumericos($cdefisco);
		$retorno->vocontratoeventoitem = $vocontratoeventoitem;
		
		$retorno->idDocSEI = $docSEI;
		$retorno->numDoc = intval($doc);
		$retorno->tpDoc = $tpdoc;
		$retorno->cdPessoaFiscal = $cdfiscal;
		$retorno->cdItemNivel2 = $cdClassificacaoNivel2;
		
		$retorno->qtd = $this->getDecimalLinhaImportacaoExcel ($qtd);		
		//echoo($vlItem);
		$vlItem = $this->getDecimalLinhaImportacaoExcel ($vlItem);
		//echoo($vlItem);
		$retorno->vlConsumo = $vlItem;
		if($tpdoc == dominioTpDocConsumo::$CD_DOC_FATURA){
			$retorno->vlPercGlosa = $this->getDecimalLinhaImportacaoExcel($vlpercglosa);
		}
		$retorno->inArea = $inarea;
		
		$retorno->cdUsuarioUltAlteracao = $cdusuimportacao;
		
		//varDumpAdmin($retorno);
		//throw new excecaoGenerica("CALMA ");
	
		return $retorno;
	}
	
	/**
	 * @param unknown $filtro
	 * @return void|string
	 */
	function consultarTelaConsultaFiltroSaldo($filtro) { 
		$isConsultaPorSolucao = getAtributoComoBooleano(getAtributoHTMLGETouPOST($filtro::$ID_REQ_InConsultaPorSolucao));
		
		$nmtabelaValorOriginal = voContratoQTDCentralIT::getNmTabela();
		$nmcolCdItemOriginal = voContratoQTDCentralIT::$nmAtrCdItem;
		$nmcolAreaOriginal = voContratoQTDCentralIT::$nmAtrInArea;
		
		$nmcolCdProjeto = voContratoConsumoItem::$nmAtrCdItemNivel2;
		$nmcolCdItem = voContratoEventoItem::$nmAtrCdItem;
		$nmcolArea = voContratoConsumoItem::$nmAtrInArea;		
		//varDumpAdmin($filtro);
		//$filtro = new filtroManterContratoConsumoItem();
		$filtro->isRetornarQueryCompleta = true;
		if($isConsultaPorSolucao){
			$colecao = $this->consultarTelaConsultaFiltroSaldoPorProjeto($filtro);
		}else{
			$colecao = $this->consultarTelaConsultaFiltro($filtro);
		}
		$querymanter = $filtro->getSQL_QUERY_COMPLETA();
		
		//varDumpAdmin($querymanter);				
		$conectorjoin = " ON ";
		$joinoriginal = "";

		$arrayretorno[] = $nmcolCdItem;
		$arrayretornoOriginal[] = $nmcolCdItemOriginal;
		$conectorjoin = " AND ";
		
		//if(isAtributoValido($filtro->inArea)){
		$arrayretorno[] = $nmcolArea;
		$arrayretornoOriginal[] = $nmcolAreaOriginal;
		$conectorjoin = " AND ";
		//}
		
		if(isAtributoValido($filtro->cdItemNivel2)){
			$arrayretorno[] = $nmcolCdProjeto;
			$conectorjoin = " AND ";
		}
		
		$arrayretorno[] = $nmcolCdItem;
		$arrayretornoOriginal[] = $nmcolCdItemOriginal;
				
		$nmcolunaconsumoQTD = voContratoConsumoItem::$nmAtrQtd;
		$nmcolunaconsumoVL = voContratoConsumoItem::$nmAtrVlConsumo;		
		
		$nmcolVlOriginal = voContratoQTDCentralIT::$nmAtrVL; 
		$nmcolQTDOriginal = voContratoQTDCentralIT::$nmAtrQtd;
		$strgroupbyoriginal = getColecaoComoStringFormatada($arrayretornoOriginal);

		//QUERY VALOR ORIGINAL
		$queryvloriginal = "SELECT SUM($nmcolQTDOriginal) AS $nmcolQTDOriginal,SUM($nmcolVlOriginal) AS $nmcolVlOriginal, $nmcolCdItemOriginal AS $nmcolCdItem";
		$queryvloriginal .= ",$nmcolAreaOriginal AS $nmcolArea";
		$queryvloriginal .= " FROM $nmtabelaValorOriginal WHERE " . vocontrato::$nmAtrCdEspecieContrato . "<>'CM'";
		$queryvloriginal .= " GROUP BY $strgroupbyoriginal ";
		
		$nmtabConsumo = "A";
		$nmtabvloriginal = "B";
		$joinvalororiginal = " LEFT JOIN ($queryvloriginal) $nmtabvloriginal ";
		$joinvalororiginal .= " ON B.$nmcolCdItem = A.$nmcolCdItem";
		
		if($isConsultaPorSolucao){
			$strgroupby = "$nmtabConsumo." . $nmcolCdItem;
			//PEGA SOMENTE O QTD E VALOR
			$querymanter = "SELECT $nmcolCdProjeto AS $nmcolCdItem,SUM($nmcolunaconsumoQTD) AS $nmcolunaconsumoQTD
			,SUM($nmcolunaconsumoVL) AS $nmcolunaconsumoVL
			, " . voProjetoCentralIt::$nmAtrDescricao 
			. " FROM ($querymanter) PROJETO group by $nmcolCdProjeto";
			 
			//varDumpAdmin($querymanter);
		}else{
			$joinvalororiginal .= " AND B.$nmcolArea = A.$nmcolArea";
			$arrayretorno = voContratoConsumoItem::getAtributosComIdentificacaoTabela($arrayretorno, false, $nmtabConsumo);
			$strgroupby = getColecaoComoStringFormatada($arrayretorno);				
		}
				
		//$cdAtributoOrdenacaoTela = $filtro->cdAtrOrdenacao;
		if($isConsultaPorSolucao){
			$cdAtributoOrdenacaoTela = voProjetoCentralIt::$nmAtrDescricao;
			$cdAtributoOrdenacaoTela = $cdAtributoOrdenacaoTela . " ". $filtro->cdOrdenacao . ","; 
		}else{
			$cdAtributoOrdenacaoTela = "";
		}	
		
		$query = "SELECT $nmcolQTDOriginal,$nmcolVlOriginal, SUM($nmcolunaconsumoQTD) AS $nmcolunaconsumoQTD,SUM($nmcolunaconsumoVL) AS $nmcolunaconsumoVL
		, $strgroupby FROM ($querymanter) A $joinvalororiginal "
		. "GROUP BY $strgroupby ORDER BY $cdAtributoOrdenacaoTela $nmcolArea";
						
		//varDumpAdmin($query);
		$colecao = $this->consultarEntidade($query, false);
		
		//var_dump($colecao);
		RETURN $colecao;
		
	}	
	
}
?>