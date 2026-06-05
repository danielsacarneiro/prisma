<?php
include_once (caminho_lib . "dbprocesso.obj.php");
class dbDemandaTramitacao extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;
	static $NM_FUNCAO_ENCAMINHAR = "encaminhar";
	
	private $voDocUploadSEI = null;
	private $voDocUploadSEIExpresso = null;
		
	function limparVODocUploadSEI(){
	    $this->voDocUploadSEI = null;
	    $this->voDocUploadSEIExpresso = null;
	}
	
	function setVODocUpLoadSEIManual($vodoc){
	    $this->voDocUploadSEI = $vodoc;
	}
	
	function consultarPorChaveTela($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaDoc = voDocumento::getNmTabelaStatic ( false );
		$nmTabelaDemandaDoc = voDemandaTramDoc::getNmTabelaStatic ( false );
	
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				$nmTabelaDemanda . "." . voDemanda::$nmAtrTipo,
				$nmTabelaDemanda . "." . voDemanda::$nmAtrCdSetor,
				$nmTabelaDemanda . "." . voDemanda::$nmAtrTexto,
				$nmTabelaDemanda . "." . voDemanda::$nmAtrPrioridade,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato,
				$nmTabelaPessoa . "." . vopessoa::$nmAtrDoc,
				$nmTabelaPessoa . "." . vopessoa::$nmAtrNome,
				$nmTabelaDoc . "." . voDocumento::$nmAtrAno,
				$nmTabelaDoc . "." . voDocumento::$nmAtrCdSetor,
				$nmTabelaDoc . "." . voDocumento::$nmAtrTp,
				$nmTabelaDoc . "." . voDocumento::$nmAtrSq
		);
	
		$queryJoin .= "\n INNER JOIN " . $nmTabelaDemanda;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoa;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaDoc;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaDoc;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrAnoDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrCdSetorDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrCdSetor;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrTpDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrTp;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrSqDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrSq;
	
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}
	
	function consultarPorChaveTramitacao($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaDoc = voDocumento::getNmTabelaStatic ( false );
		$nmTabelaDemandaDoc = voDemandaTramDoc::getNmTabelaStatic ( false );
		
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				$nmTabelaDemanda . "." . voDemanda::$nmAtrTipo,
				$nmTabelaDemanda . "." . voDemanda::$nmAtrCdSetor,
				$nmTabelaDemanda . "." . voDemanda::$nmAtrTexto,
				$nmTabelaDemanda . "." . voDemanda::$nmAtrPrioridade,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato,
				$nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato,
				$nmTabelaPessoa . "." . vopessoa::$nmAtrDoc,
				$nmTabelaPessoa . "." . vopessoa::$nmAtrNome,
				$nmTabelaDoc . "." . voDocumento::$nmAtrAno,
				$nmTabelaDoc . "." . voDocumento::$nmAtrCdSetor,
				$nmTabelaDoc . "." . voDocumento::$nmAtrTp,
				$nmTabelaDoc . "." . voDocumento::$nmAtrSq				
		);
		
		$queryJoin .= "\n INNER JOIN " . $nmTabelaDemanda;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoa;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaDoc;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrSqDemandaTram . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrSq;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaDoc;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrAnoDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrCdSetorDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrCdSetor;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrTpDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrTp;
		$queryJoin .= "\n AND " . $nmTabelaDemandaDoc . "." . voDemandaTramDoc::$nmAtrSqDoc . "=" . $nmTabelaDoc . "." . voDocumento::$nmAtrSq;
		
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}
	
	function consultarTelaConsulta($vo, $filtro, $ignorar=null) {
		$isHistorico = $filtro->isHistorico;
		$nmTabelaTramitacao = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaDemanda = voDemanda::getNmTabela ();
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabela ();
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		
		$colunaUsuHistorico = "";
		
		if ($isHistorico) {
			$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
		}
		$arrayColunasRetornadas = array (
				$nmTabelaTramitacao . ".*",
				"$nmTabelaDemanda." . voDemanda::$nmAtrTipo,
				"$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoContrato,
				"$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdContrato,
				"$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrTipoContrato,
				"$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdEspecieContrato,
				"$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrSqEspecieContrato,
				"$nmTabelaPessoaContrato." . vopessoa::$nmAtrNome,
				
				static::$nmTabelaUsuarioInclusao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioInclusao,
				$colunaUsuHistorico 
		);
		
		// agora pega dos dados da ultima tramitacao, se houver
		$queryJoin .= "\n INNER JOIN ";
		$queryJoin .= $nmTabelaDemanda;
		$queryJoin .= "\n ON " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrAno . " = " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaTramitacao . "." . voDemandaTramitacao::$nmAtrCd . " = " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
		
		$queryJoin .= "\n LEFT JOIN ";
		$queryJoin .= $nmTabelaDemandaContrato;
		$queryJoin .= "\n ON " . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda;
		$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . " = " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		
		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
	
	function consultarDemandaTramitacaoUsuario($filtro) {	
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaDemandaTram = voDemandaTramitacao::getNmTabelaStatic ( false );
		$nmTabelaDemandaTramDoc = voDemandaTramDoc::getNmTabelaStatic ( false );
		$nmTabelaWPUsers = vousuario::getNmTabela();
		$nmTabelaUsuarioInfo = voUsuarioInfo::getNmTabela();
		$nmTabelaContratoLicon = voContratoLicon::getNmTabela();
		$nmTabelaNumLICON = "nmTabelaNumLICON";
		$nmCOLNumLICON = "nmCOLNumLICON";
		$nmCOLNumMensageria = "nmCOLNumMensageria";
		$nmCOLNumDemandaRevisada = "nmCOLNumDemandaRevisada";
		/**
		 * pesos
		 * 1 se nao houver doc
		 * 3 se houver doc DIFERENTE DE MINUTA
		 * 5 SE O DOC FOR MINUTA
		 */
		$COL_PESOS = "COLUNA_VALORES_PESOS";
		$tpDocsPeso5 = "(".voDemandaTramDoc::$nmAtrAnoDoc . "='".dominioTpDocumento::$CD_TP_DOC_MINUTA."' OR " .voDemandaTramDoc::$nmAtrAnoDoc . "='".dominioTpDocumento::$CD_TP_DOC_PLANILHA_CUSTOS."')";
		$sqlCaseDocMinuta = getSQLCASEBooleano($tpDocsPeso5, 5, 3);
		$arrayColunasRetornadasParaSomar = array (
				getSQLCASEBooleano(voDemandaTramDoc::$nmAtrAnoDoc . " IS NOT NULL ", $sqlCaseDocMinuta, 1, $COL_PESOS),
				"$nmTabelaWPUsers." . vousuario::$nmAtrName,
				"$nmTabelaWPUsers." . vousuario::$nmAtrID,
		);
		
		$colunasRetorno = getSQLStringFormatadaColecaoIN($arrayColunasRetornadasParaSomar);
		$queryJoin .= "SELECT $colunasRetorno FROM $nmTabelaDemandaTram ";
		$queryJoin .= "\n INNER JOIN $nmTabelaDemanda ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaTram." . voDemanda::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaTram." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaDemandaTramDoc ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaTramDoc." . voDemanda::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaTramDoc." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrSq . "=$nmTabelaDemandaTramDoc." . voDemandaTramDoc::$nmAtrSqDemandaTram;
		
		$colunaCDUsuario = "$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrCdUsuarioInclusao;
		$queryJoin .= "\n LEFT JOIN $nmTabelaWPUsers ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$colunaCDUsuario=" . $nmTabelaWPUsers . "." . vousuario::$nmAtrID;		
				
		$queryJoin .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
		//COMO SEMPRE HAVERA FILTRO SETADO, PODE COMPLETAR COM O QUE SEGUE ABAIXO
		//consultando somente os IDs dos analistas UNCT
		$queryJoin .= " AND " . voUsuarioInfo::$nmAtrID . " IN (11,33,38,19,37,39)";		
		
		/****************************************************/
		$numDemandas = "SUM($COL_PESOS)";
		$numLicon = getSQLCOALESCE(array($nmCOLNumLICON,0));
		$numMensageria = getSQLCOALESCE(array($nmCOLNumMensageria,0));
		$numDemandasRevisadas = getSQLCOALESCE(array($nmCOLNumDemandaRevisada,0));
		
		$arrayColunasRetornadas = array (
				vousuario::$nmAtrName,
				vousuario::$nmAtrID,				
				"($numDemandas + $numLicon + $numMensageria + $numDemandasRevisadas) AS " . filtroConsultarDemandaGestao::$NmColNumTotalDemandas,
		);
		
		$colunasRetorno = getSQLStringFormatadaColecaoIN($arrayColunasRetornadas);
		$nmTabelaFIM = "TABELA_FIM";
		$query = "SELECT $colunasRetorno FROM ($queryJoin) $nmTabelaFIM ";
		//inclui o filtro interno na consultalicon
		$sqlFiltroLicon = $filtro->getFiltroAtributoSubstituicaoDemandaUsuMes(voContratoLicon::$nmAtrDhInclusao);
		
		//LICON TEM PESO regra 3, se for MATER eh 5 
		$nmAtribuGroupbyLicon = voContratoLicon::$nmAtrCdUsuarioInclusao;
		$nmVlAtributoPeso = getSQLCASE(voContratoLicon::$nmAtrCdEspecieContrato, getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER), 5, 3);
		//$nmVlAtributoPeso = 3;
		$queryLICON = "SELECT $nmAtribuGroupbyLicon, (count(*)*$nmVlAtributoPeso) AS $nmCOLNumLICON 
			FROM $nmTabelaContratoLicon $sqlFiltroLicon GROUP BY $nmAtribuGroupbyLicon";
		$query .= "\n LEFT JOIN ($queryLICON) $nmTabelaNumLICON ";
		$query .= "\n ON ";
		$query .= "$nmTabelaFIM.".vousuario::$nmAtrID . "=$nmTabelaNumLICON.$nmAtribuGroupbyLicon";		
		
		//MENSAGERIA TEM PESO 1
		$nmTabelaMensageria = voMensageria::getNmTabelaHistorico();
		$nmTabelaMensageriaTEMP = $nmTabelaMensageria ."_TEMP";
		$nmAtribuGroupbyMensageria = voMensageria::$nmAtrCdUsuarioOperacao;
		$sqlFiltroMensageria = $filtro->getFiltroAtributoSubstituicaoDemandaUsuMes(voMensageria::$nmAtrDhOperacao);		
		$queryLICON = "SELECT $nmAtribuGroupbyMensageria, count(*) AS $nmCOLNumMensageria FROM $nmTabelaMensageria $sqlFiltroMensageria GROUP BY $nmAtribuGroupbyMensageria";
		$query .= "\n LEFT JOIN ($queryLICON) $nmTabelaMensageriaTEMP ";
		$query .= "\n ON ";
		$query .= "$nmTabelaFIM.".vousuario::$nmAtrID . "=$nmTabelaMensageriaTEMP.$nmAtribuGroupbyMensageria";
		
		//DEMANDAS REVISADAS TEM PESO 3 (e sempre tera uma unidade a mais porque a tramitacao dela tambem vai contar na tabela principal)
		$nmTabelaDemandaRevisadaTEMP = $nmTabelaDemanda . "_TEMP";
		$nmAtribuUSUARIOGroupby = voDemanda::$nmAtrCdUsuarioUltAlteracao;
		$nmTabelaDemandaHist = voDemanda::getNmTabelaHistorico();
		$chaveDemanda = incluiNomeTabelaAtributoArray(voDemanda::getAtributosChaveLogica(), $nmTabelaDemandaHist);
		$chaveDemanda = getSQLStringFormatadaColecaoIN($chaveDemanda);
		
		$sqlFiltroInterno = $filtro->getFiltroAtributoSubstituicaoDemandaUsuMes("$nmTabelaDemandaHist.".voDemanda::$nmAtrDhUltAlteracao);
		//$sqlFiltroInterno .= " AND " . voDemanda::$nmAtrSituacao . "=" . dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR;
		$sqlFiltroInterno = " $sqlFiltroInterno AND " . getSQLBuscarStringCampoSeparador(array(dominioFaseDemanda::$CD_REVISAO_UNCT), voDemanda::$nmAtrFase);
		//somente para os assessores GEAC
		$sqlFiltroInterno = " $sqlFiltroInterno AND " . getSQLBuscarStringCampoSeparador(array(dominioUsuarioCaracteristicas::$CD_ASSESSOR_GEAC), voUsuarioInfo::$nmAtrInCaracteristicas);		
		$queryLICON = "SELECT $nmTabelaDemandaHist.$nmAtribuUSUARIOGroupby, count(*) AS $nmCOLNumDemandaRevisada FROM $nmTabelaDemandaHist ";
		$queryLICON .= "\n INNER JOIN $nmTabelaUsuarioInfo ";
		$queryLICON .= "\n ON ";
		$queryLICON .= "$nmTabelaUsuarioInfo.".voUsuarioInfo::$nmAtrID . "=$nmTabelaDemandaHist.$nmAtribuUSUARIOGroupby";
		$queryLICON .= " $sqlFiltroInterno ";
		$queryLICON .= " GROUP BY $chaveDemanda";
		
		$nmTabUsuDemandaRevisada = "NM_TA_USU_DEMANDAREVISADA";
		$queryLICON = "SELECT $nmAtribuUSUARIOGroupby, SUM($nmCOLNumDemandaRevisada) AS $nmCOLNumDemandaRevisada 
				FROM ($queryLICON) $nmTabUsuDemandaRevisada GROUP BY $nmAtribuUSUARIOGroupby ";
		
		$query .= "\n LEFT JOIN ($queryLICON) $nmTabelaDemandaRevisadaTEMP ";
		$query .= "\n ON ";
		$query .= "$nmTabelaFIM.".vousuario::$nmAtrID . "=$nmTabelaDemandaRevisadaTEMP.$nmAtribuUSUARIOGroupby";
		
		$query .= " GROUP BY " . voUsuarioInfo::$nmAtrID;
	
		$arraySubstituicao = array(
				filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido(),		
		);
		
		$filtro->sqlFiltrosASubstituir = $arraySubstituicao;
		
		if($filtro->cdAtrOrdenacao != null){
			$query .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
		}
				
		//ECHO $query;
		
		$retorno = parent::consultarFiltroPorSubstituicao($filtro, $query);		
		return $retorno;
	}
	
	function consultarMetasTramitacao($filtro) {
		//$filtro = new filtroConsultarDemandaUsuario();
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
		$nmTabelaDemandaTram = voDemandaTramitacao::getNmTabelaStatic ( false );
		$nmTabelaWPUsers = vousuario::getNmTabela();
		
		$nmTabDemandaTotal = "NM_TAB_DEMANDA_TOTAL";
		$nmColunaNumDemandas = filtroConsultarDemandaUsuario::$NmColNumTotalDemandas;
		$nmColunaNumDias = filtroConsultarDemandaUsuario::$NmColNumDias;

		$cdSetor = dominioSetor::$CD_SETOR_GEAC;
		$cdSituacaoDemanda = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA;
		$nmAtributoInReajuste = filtroConsultarDemandaUsuario::$NmColInAtributoReajuste;
		
		$ano = $filtro->anoFiltro;
		$atribgROUPBYFIM = vocontrato::$nmAtrCdEspecieContrato . ",$nmAtributoInReajuste";
		$valorAtributoInReajuste = getSQLBuscarStringCampoSeparador(array_keys(dominioCaracteristicasContrato::getColecaoReajustamento()), vocontrato::$nmAtrInCaracteristicas); 
		$valorAtributoInReajuste = getSQLCOALESCE(array($valorAtributoInReajuste,0), $nmAtributoInReajuste);
		
		$arrayColunasRetornadas = array (
				"$nmTabelaContrato.".vocontrato::$nmAtrCdEspecieContrato,
				$valorAtributoInReajuste,
				voDemanda::$nmAtrCdSetor,
				"COUNT(*) AS $nmColunaNumDemandas",
				"SUM(" . getDataSQLDiferencaDias(voDemanda::$nmAtrDtReferencia, "DATE($nmTabelaDemanda.".voDemanda::$nmAtrDhUltAlteracao . ")") . ") AS $nmColunaNumDias",
		);		
		$chaveDemanda = incluiNomeTabelaAtributoArray(voDemanda::getAtributosChaveLogica(), $nmTabelaDemanda);
		$chaveDemanda = getSQLStringFormatadaColecaoIN($chaveDemanda);		
		
		//pega as demandas que iniciaram na GEAC
		$colunasRetorno = getSQLStringFormatadaColecaoIN($arrayColunasRetornadas);
		$queryJoin .= "SELECT $colunasRetorno FROM $nmTabelaDemanda ";
		$queryJoin .= "\n INNER JOIN $nmTabelaDemandaContrato ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaContrato." . voDemanda::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaContrato." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n INNER JOIN $nmTabelaContrato ";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrCdContrato. "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrSqEspecieContrato;
		$queryJoin .= "\n WHERE ";
		$queryJoin .= "$nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrCdSetor . "=$cdSetor";
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrSituacao . "=$cdSituacaoDemanda";
		$queryJoin .= "\n AND ";
		$queryJoin .= " $nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$ano";
		//$queryJoin .= " YEAR($nmTabelaDemanda." . voDemanda::$nmAtrDtReferencia. ")=$ano";		
		$queryJoin .= " GROUP BY $atribgROUPBYFIM ";
		
		$arrayColunasRetornadasTram = array (
				"$nmTabelaContrato.".vocontrato::$nmAtrCdEspecieContrato,
				$valorAtributoInReajuste,
				voDemandaTramitacao::$nmAtrCdSetorDestino,				
				"COUNT(*) AS $nmColunaNumDemandas",
				"SUM(" . getDataSQLDiferencaDias("DATE($nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrDhInclusao . ")", "DATE($nmTabelaDemanda.".voDemanda::$nmAtrDhUltAlteracao . ")") . ") AS $nmColunaNumDias",				
		);
		//PEGA AS TRAMITACOES QUE NAO TEM A GEAC COMO SETOR ORIGINARIO, com os dados da primeira tramitacao a GEAC
		$nmTabDemandaTramMIN = "nmTabDemandaTramMIN"; 
		$colunasRetornoTram = getSQLStringFormatadaColecaoIN($arrayColunasRetornadasTram);
		$atribSqTram = voDemandaTramitacao::$nmAtrSq;
		$queryJoinTram = "SELECT MIN($atribSqTram) AS $atribSqTram,$chaveDemanda FROM $nmTabelaDemandaTram ";
		$queryJoinTram .= "\n INNER JOIN $nmTabelaDemanda ";
		$queryJoinTram .= "\n ON ";
		$queryJoinTram .= "$nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaTram." . voDemanda::$nmAtrCd;
		$queryJoinTram .= "\n AND ";
		$queryJoinTram .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaTram." . voDemanda::$nmAtrAno;
		$queryJoinTram .= "\n WHERE ";
		$queryJoinTram .= "$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";
		$queryJoinTram .= "\n AND ";
		$queryJoinTram .= "$nmTabelaDemanda." . voDemanda::$nmAtrSituacao . "=$cdSituacaoDemanda";
		$queryJoinTram .= "\n AND ";
		$queryJoinTram .= "$nmTabelaDemanda." . voDemanda::$nmAtrCdSetor . "<>$cdSetor";
		$queryJoinTram .= "\n AND ";
		$queryJoinTram .= " $nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrAno."=$ano";		
		//$queryJoinTram .= " YEAR($nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrDhInclusao.")=$ano";
		$queryJoinTram .= "\n AND ";
		$queryJoinTram .= "$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrCdSetorDestino. "=$cdSetor";		
		$queryJoinTram .= " GROUP BY $chaveDemanda ";
					
		$queryJoinTramMIN = "SELECT $colunasRetornoTram FROM ($queryJoinTram) $nmTabDemandaTramMIN ";
		$queryJoinTramMIN .= "\n INNER JOIN $nmTabelaDemanda ";
		$queryJoinTramMIN .= "\n ON ";
		$queryJoinTramMIN .= "$nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabDemandaTramMIN." . voDemanda::$nmAtrCd;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabDemandaTramMIN." . voDemanda::$nmAtrAno;
		$queryJoinTramMIN .= "\n INNER JOIN $nmTabelaDemandaTram ";
		$queryJoinTramMIN .= "\n ON ";
		$queryJoinTramMIN .= "$nmTabDemandaTramMIN." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaTram." . voDemanda::$nmAtrCd;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabDemandaTramMIN." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaTram." . voDemanda::$nmAtrAno;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabDemandaTramMIN." . voDemandaTramitacao::$nmAtrSq . "=$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrSq;
		$queryJoinTramMIN .= "\n INNER JOIN $nmTabelaDemandaContrato ";
		$queryJoinTramMIN .= "\n ON ";
		$queryJoinTramMIN .= "$nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaContrato." . voDemanda::$nmAtrCd;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaContrato." . voDemanda::$nmAtrAno;
		$queryJoinTramMIN .= "\n INNER JOIN $nmTabelaContrato ";
		$queryJoinTramMIN .= "\n ON ";
		$queryJoinTramMIN .= "$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrAnoContrato;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrTipoContrato;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabelaContrato." . vocontrato::$nmAtrCdContrato. "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrCdContrato;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabelaContrato." . vocontrato::$nmAtrCdEspecieContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoinTramMIN .= "\n AND ";
		$queryJoinTramMIN .= "$nmTabelaContrato." . vocontrato::$nmAtrSqEspecieContrato . "=$nmTabelaDemandaContrato." . vocontrato::$nmAtrSqEspecieContrato;
		$queryJoinTramMIN .= "\n WHERE ";
		$queryJoinTramMIN .= "$nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
		
		$queryJoinTramMIN .= " GROUP BY $atribgROUPBYFIM ";
	
		$queryJoin = "($queryJoin) UNION ALL ($queryJoinTramMIN)";
		$queryJoin = "SELECT $atribgROUPBYFIM"
			. ",".getSQLCOALESCE(array("SUM($nmColunaNumDemandas)",0),$nmColunaNumDemandas)
			.", " . getSQLCOALESCE(array("SUM($nmColunaNumDias)",0),$nmColunaNumDias)
			." FROM($queryJoin) $nmTabDemandaTotal ";
		$queryJoin .= " GROUP BY $atribgROUPBYFIM";
		
		//$queryJoin .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
	
		/*$arraySubstituicao = array(
				filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido(),
		);*/
	
		//$filtro->sqlFiltrosASubstituir = $arraySubstituicao;
	
		if($filtro->cdAtrOrdenacao != null){
			$queryJoin .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
		}
	
		//ECHO $query;
	
		$retorno = parent::consultarFiltroPorSubstituicao($filtro, $queryJoin);
		return $retorno;
	}
	
	function incluirSQL($vo) {
		if ($vo->sq == null || $vo->sq == "") {
			$vo->sq = $this->getProximoSequencialChaveComposta ( voDemandaTramitacao::$nmAtrSq, $vo );
		}
		return $this->incluirQueryVO ( $vo );
	}
	
	
	// o incluir eh implementado para nao usar da voentidade
	// por ser mais complexo
	/**
	 * 
	 * @param voDemandaTramitacao $vo
	 * @see dbprocesso::incluir()
	 */
	function incluir($vo) {
		$this->validarInclusao ( $vo );
		
		// Start transaction
		$this->cDb->retiraAutoCommit ();
		try {			
		    //varDumpAdmin($vo->getNmClassVO());
		    
			$voDemanda = new voDemanda ();
			//mapeamento para o caso de mal funcionamento $vo deve ser instancia de tramitacao
			if($vo instanceof voDemandaTramitacao){
			    $voDemanda = $vo->getVOPai ();
			}else{
			    throw new excecaoGenerica("erro de atribuicao de " . $vo->getNmClassVO());
			}		
			
			$voDemanda->dbprocesso->cDb = $this->cDb;
												
			$voDemanda->dbprocesso->incluir ( $voDemanda );		
			$vo->cd = $voDemanda->cd;
			
			if ($voDemanda->temContratoParaIncluir ()) {
				$voDemanda->dbprocesso->incluirColecaoDemandaContrato($voDemanda);				
			}

			//$voDemanda = new voDemandaTramitacao();
			if ($voDemanda->temProcLicitatorioParaIncluir()) {
				$voProcLic = $voDemanda->voProcLicitatorio;
				$voDemandaProcLic = $voDemanda->getVODemandaProcLicitatorio($voProcLic);
				$voDemanda->dbprocesso->incluirDemandaProcLicitatorio($voDemandaProcLic);
			}							

			//$voDemanda = new voDemandaTramitacao();
			if ($voDemanda->temSolicCompraParaIncluir()) {				
				$voSolicCompra = $voDemanda->voSolicCompra;				
				$voDemandaSolicCompra = $voDemanda->getVODemandaSolicCompra($voSolicCompra);
				$voDemanda->dbprocesso->incluirDemandaSolicCompra($voDemandaSolicCompra);				
			}
			
			//if(isUsuarioAdmin()){
				$this->distribuirUsuRespDemanda($vo);
			//}
				
			// a transacao ja eh controlada acima
			$this->incluirDemandaTramitacaoSEMControleTransacao ( $vo, new vocontrato(), true );
			
			enviarEmailResponsavel($vo, $voDemanda);
			
			//$vo = new voDemandaTramitacao();
			$voDemanda->acrescentarMsgComplementarRetornoTela($vo->getMsgComplementarRetornoTela());
			
			// End transaction
			$this->cDb->commit ();
			
			$this->confirmarEnvioEmailTramitacao($vo);
			
			try{
			    $this->atualizarSEIDistribuicao($voDemanda, $vo);
			}catch ( Exception $ex ){
			    $voDemanda->acrescentarMsgComplementarRetornoTela("Erro de inclusão ao atribuir Usuário SEI: " . $ex->getMessage());
			}
			
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( get_class($this)." | ". $e->getMessage () );
		}
		
		return $voDemanda;
	}
	
	function validarGenerico($vo, $vocontratoInfo = null, &$voContratoDemandaAtualizado = null){
		$dbdemanda = new dbDemanda();
		$dbdemanda->copiarConexao($this);
		$dbdemanda->validarGenerico($vo, $vocontratoInfo, $voContratoDemandaAtualizado);
	}
	
	function validarTramitacaoSetor($cdSetor) {
	    $dbUsuarioInfo = new dbUsuarioInfo();
	    if (!$dbUsuarioInfo->isUsuarioPertenceAoSetor($cdSetor)) {
	        $msg = "Usuário não autorizado pelo Setor ". dominioSetor::getDescricaoStaticTeste($cdSetor);
	        throw new excecaoGenerica( $msg );
	    }
	}
	
	/**
	 * @param voDemanda $vo
	 * @return boolean
	 */
	static function validarInclusaoDemanda($vo) {
	    // $vo = new voDemanda();
	    $tpDemandaContrato = $vo->tpDemandaContrato;
	    $termo = $vo->getContrato ();
	    
	    $isProrrog = isAtributoValido ( $tpDemandaContrato ) && existeItemNoArrayOuString ( dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $tpDemandaContrato );
	    
	    if ($isProrrog) {
	        $isOP = $termo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO;
	        if($isOP){
	            //para ordem de paralisacao, permite-se varias demandas de prorrog
	            return true;
	        }
	        
	        $array = existeDemandaProrrogacaoAFazer ( $termo, false );
	        $existe = $array [0];
	        $vodemanda = $array [1];
	        if ($existe) {
	            $message = "Já existe demanda de PRORROGAÇÃO não assinada para o mesmo termo: " . $vodemanda->getMensagemComplementarTelaSucesso () . ".";
	            throw new excecaoGenerica ( $message );
	        }
	    }
	    // varDumpAdmin($vo);
	}
	
	
	function validarInclusao($vo) {
	    $this->validarTramitacaoSetor($vo->cdSetor);		
	    static::validarInclusaoDemanda($vo);
		//para o caso do encaminhar.novo.php
		$this->validarGenerico($vo);
	}
	
	function validarEncaminhamento($vo, &$vocontratoatualizado = null, $isInclusao=false) {
		$this->validarGenerico($vo, null, $vocontratoatualizado);
		
		$dbUsuarioInfo = new dbUsuarioInfo();
		$cdSetor = $vo->cdSetorOrigem;
		$cdSetorDestino = $vo->cdSetorDestino;
		//var_dump("Setor atual:" . $cdSetor);
		//$vo = new voDemandaTramitacao();
		//se o texto for um caracter, coloca o despacho padrao
		if(strlen($vo->textoTram) == 1){
			$vo->textoTram = constantes::$TEXTO_DESPACHO_PADRAO;
		}
						
		$vodoc = $vo->voDoc;
		//varDumpAdmin($vodoc);
		//$vodoc = new voDocumento();
		if($vodoc != null){
			$isDocLinkSEI = $vodoc->isDocSEI();
			$isDocTpContrato = $vodoc->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO;
		}
		
		$isDemantaTpContrato = $vo->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
		if($isDemantaTpContrato){
			$vocontratodemandainfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vo->getContrato()); 
			//$incarac = getCaracteristicasUsuarioLogado();
			$isUsuPermissao = existePeloMenosUmaCaracteristicaUsuario(array(dominioUsuarioCaracteristicas::$CD_CHEFE, dominioUsuarioCaracteristicas::$CD_ATJA));			
			$validarInfoGeral = !$isUsuPermissao && !$isInclusao && $vo->cdSetorDestino != $vo->cdSetorOrigem;			
			if($validarInfoGeral){
				$dbcontratoinfo = new dbContratoInfo();
				try{
					$vocontratodemandainfo = $dbcontratoinfo->consultarPorChaveVO($vocontratodemandainfo);
				}catch (Exception $ex){
					//$vo = new voDemandaTramitacao();
					$vo->acrescentarMsgComplementarRetornoTela("É obrigatória a inclusão dos dados GERAIS do contrato para tramitação em setor diferente!");
					throw $ex;
				}			
			}			
		}
						
		if($isDocTpContrato){
			if(!$isDocLinkSEI){
				$dbdoc = new dbDocumento();
				$vodoc = $dbdoc->consultarPorChaveVO($vodoc); 							
				$vocontratodoc = vocontrato::getVOContratoChaveCodigoGenerico($vodoc->link, true);			
				$vocontratodocinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vocontratodoc);
				
				if($vocontratodemandainfo != null && !$vocontratodocinfo->isChavePrimariaIgual($vocontratodemandainfo)){
					$msg = "Documento não pertence ao contrato da demanda. Contrato do documento: " 
							. $vocontratodocinfo->getMensagemComplementarTelaSucesso();					
					$msg .= "| Contrato da demanda: " . $vocontratodemandainfo->getMensagemComplementarTelaSucesso();					
					throw new excecaoGenerica($msg );
				}	
			}
			
			if(!isAnexoDemandaContratoPermitido($vo, $this)){
				$msg = "Demanda já possui um documento do tipo 'Contrato' registrado. Apenas um é permitido. Sobrescreva-o, se for o caso.";
				//$msg .= "<br>".$vo->getMensagemComplementarTelaSucesso();
				throw new excecaoGenerica($msg );				
			}
		}
		//o usuario NAO pode retirar a demanda do setor ao qual nao pertence, mas pode tramitar deixando no mesmo setor
		if ($cdSetor != $cdSetorDestino) {
		    $this->validarTramitacaoSetor($cdSetor);
		}
						
		return true;
	}
	
	/**
	 * atualiza a fase da demanda, verificando se foi atualizado o SEI de registro
	 * @param string $voDemandaPai
	 * @param string $voDemTram
	 */
	function alteraCampoFaseRegistro(&$voDemandaPai, &$voDemTram){
		//$voDemTram = new voDemandaTramitacao();
		$fasebase = $voDemandaPai->fase;
		$incarac = $voDemTram->inCaracteristicas;
		$isenvioSEIRegistro = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI_REGISTRO, $incarac);
		
		if($isenvioSEIRegistro){
			$vodoc = $this->voDocUploadSEIExpresso;
			//$vodocExpresso = new voDocumento();
			$temDocExpressoContrato = $vodoc != null && $vodoc->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO;			
			$vodoc = $this->voDocUploadSEI;
			//$vodocExpresso = new voDocumento();
			$temDocLupaContrato = $vodoc != null && $vodoc->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO;				
			$existeDocCONTRATODemanda = $temDocExpressoContrato ||  $temDocLupaContrato;
			
			$faseAdicionar = dominioFaseDemanda::$CD_REGISTRADO;
			$isDemandaRegistrada = existeItemNoArrayOuString($faseAdicionar, $fasebase);
			if($existeDocCONTRATODemanda && !$isDemandaRegistrada){
				//procede a alteracao para registrado na fase
				//$voDemandaPai = new voDemanda();
				if(is_array($fasebase)){
					$fasebase[] = $faseAdicionar;
				}else{
					//string separador
					$fasebase .= CAMPO_SEPARADOR . $faseAdicionar;
				}
				
				$voDemTram->fase = $fasebase;
				$voDemTram->textoTram .= getDespachoPadraoDemandaUsuarioAut(voDemandaTramitacao::$MSG_INFO_DEMANDA_REGISTRADA_AUTO);
				$textotram = $voDemTram->textoTram; 
				$msgtemp = "Identificado upload ao SEI de REGISTRO: fase da demanda 'REGISTRADA' automaticamente!";
				
				$voDemTram->textoTram = getTextoTramitacaoAutomatica($msgtemp, $textotram);
				$msgtemp = getMSGOrientacaoHTML($msgtemp);
				$voDemTram->acrescentarMsgComplementarRetornoTela($msgtemp);
			}			
		}
		//varDumpAdmin("$isenvioSEIRegistro || $temDocExpressoContrato ||  $temDocLupaContrato || $isDemandaRegistrada");
	}
			
	/**
	 * verifica se os atributos cuja alteracao da DEMANDA eh permitida na tela de encaminhamento foram alterados
	 * se existir alteracao a fazer, ja faz no vo
	 * 
	 * RETORNA NULO se nao houver alteracao a fazer
	 * @param voDemandaTramitacao $vo
	 * @return voDemanda
	 */
	function getVODemandaPaiAAlterarEncaminhamento($vo){
		$voDemanda = new voDemanda ();
		$voDemanda->dbprocesso->copiarConexao($this);
		
		$vousuinfo = $vo->voUsuarioInfo; 
		if(!isVOUsuarioInfoValido($vousuinfo)){
			$vousuinfo = getVOUsuarioInfoLogado();
		}		
		
		$voDemanda = $vo->getVOPai ();
		$dbdemanda = $voDemanda->dbprocesso;
		//$dbdemanda->copiarConexao($this);		
		$voDemanda = $dbdemanda->consultarPorChaveVO($voDemanda, false);
		//isto porque o setor atual pode ser usado pela demanda em operacoes mais a frente
		$voDemanda->cdSetorAtual = $vo->cdSetorDestino;

		$this->alteraCampoFaseRegistro($voDemanda, $vo);
    		//validacao anterior a presente alteracao: deixei como esta, alterar no futuro
    		$isFaseAlterada = $this->isFaseTelaAlterada($vo);	
    		if($isFaseAlterada){
    			$voDemanda->fase = $vo->fase;
    			$dsAtributosAlterados .= "Fase*";
    		}		
    		
    		$inMonitorarTela = $vo->inMonitorar;
    		//$inMonitorarBanco = getAtributoTelaACompararBanco(voDemanda::$nmAtrInMonitorar);
    		$inMonitorarBanco = $voDemanda->inMonitorar;
    		$isInMonitorarAlterado = $inMonitorarTela != $inMonitorarBanco;
    		if($isInMonitorarAlterado){
    			$voDemanda->inMonitorar = $vo->inMonitorar;
    			$dsAtributosAlterados .= "Monitorar*";
    		}
    				
    		$arraytemprespdemanda = $this->setarResponsavelDemandaPaiAAlteracao($vousuinfo, $vo, $voDemanda, voDemanda::$nmAtrCdPessoaRespATJA, "cdPessoaRespATJA");
    		$iscdPessoaRespATJAAlterado = $arraytemprespdemanda[0];		
    		if($iscdPessoaRespATJAAlterado){
    		    $dsAtributosAlterados .= "Juridico*";
    		}		
    				
    		$arraytemprespdemanda = $this->setarResponsavelDemandaPaiAAlteracao($vousuinfo, $vo, $voDemanda, voDemanda::$nmAtrCdPessoaRespUNCT, "cdPessoaRespUNCT");		
    		//$arraytemprespdemanda = $voDemanda->setAtributoTelaSeAlteradoArray($vo, "cdPessoaRespUNCT");
    		$isCdPessoaRespUNCTAlterado = $arraytemprespdemanda[0];
    		$cdusurespdemandaBASE = $arraytemprespdemanda[1];
    		if($isCdPessoaRespUNCTAlterado){
    		    $dsAtributosAlterados .= "Analista*";
    		}		
    
    		$arraytemprespdemanda = $this->setarResponsavelDemandaPaiAAlteracao($vousuinfo, $vo, $voDemanda, voDemanda::$nmAtrCdPessoaRespRevisor, "cdPessoaRespRevisor");
    		$isCdPessoaRevisorAlterado = $arraytemprespdemanda[0];
    		if($isCdPessoaRevisorAlterado){
    		    $dsAtributosAlterados .= "Revisor*";
    		}		
    		
    		$arraytemprespdemanda = $this->setarResponsavelDemandaPaiAAlteracao($vousuinfo, $vo, $voDemanda, voDemanda::$nmAtrCdPessoaRespApoio, "cdPessoaRespApoio");
    		$isCdPessoaRespApoioAlterado = $arraytemprespdemanda[0];
    		if($isCdPessoaRespApoioAlterado){
    		    $dsAtributosAlterados .= "Apoio*";
    		}		
    				
    		$isSituacaoAlterada = false;
    		//com o encaminhamento, a situacao fica, no minimo, EM ANDAMENTO
    		if(!isAtributoValido($vo->situacao) || $vo->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA){
    			$vo->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO;
    		}		
    		
    		$isSituacaoAlterada = $voDemanda->setAtributoTelaSeAlterado($vo, "situacao");
    		$isPrioridadeAlterada = $voDemanda->setAtributoTelaSeAlterado($vo, "prioridade");
    		if($isSituacaoAlterada){
    		    $dsAtributosAlterados .= "Situacao*";
    		}
    		if($isPrioridadeAlterada){
    		    $dsAtributosAlterados .= "Prioridade*";
    		}
    		
    		$vo->tratarDadosInDocumentos();
    		$isDocumentosCKAlterado = $voDemanda->setAtributoTelaSeAlterado($vo, "inDocumentos");
    		if($isDocumentosCKAlterado){
    		    $dsAtributosAlterados .= "Docs.CK*";
    		}
    		
    		//$isPrioridadeAlterada = $voDemanda->setAtributoTelaSeAlterado($vo, "prioridade", null, true);	
    		
    		//se a demanda nao tiver SEI principal, coloca o SEI da tramitacao
    		if(!isAtributoValido($voDemanda->prt)){
    			if(isAtributoValido($vo->prt)){
    				$voDemanda->prt = $vo->prt;
    				$isSEIPrincipalAlterado = true;
    				$dsAtributosAlterados .= "SEI*";
    			}
    		}
    
    		/*$STRLOG = 	"$isSituacaoAlterada
    		        1|| $isFaseAlterada
    		        2|| $isInMonitorarAlterado
    		        3|| $iscdPessoaRespATJAAlterado
    		        4|| $isCdPessoaRespUNCTAlterado
    		        5|| $isCdPessoaRespApoioAlterado
    		        6|| $isCdPessoaRevisorAlterado
    		        7|| $isPrioridadeAlterada
    		        8|| $isSEIPrincipalAlterado";		
    		
    		$STRLOG .= "<br> demanda prioridade:$prioriDemanda|tram prioridade:$prioriTram";
    		varDumpAdmin($STRLOG);*/
    		$temVOAlterado = $isSituacaoAlterada
    		|| $isFaseAlterada
    		|| $isInMonitorarAlterado
    		|| $iscdPessoaRespATJAAlterado
    		|| $isCdPessoaRespUNCTAlterado
    		|| $isCdPessoaRespApoioAlterado
    		|| $isCdPessoaRevisorAlterado
    		|| $isPrioridadeAlterada
    		|| $isSEIPrincipalAlterado
    		|| $isDocumentosCKAlterado;
		
		if($temVOAlterado){
		      $dsAtributosAlterados = removerUltimaString("*", $dsAtributosAlterados);		
			//$vo= new voDemandaTramitacao();
			$retorno = $voDemanda;
			$retorno->cdSetorDestino = $vo->cdSetorDestino;
			
			$vo->textoTram = getTextoTramitacaoAutomatica("Atrib.Alterados[$dsAtributosAlterados].", $vo->textoTram);
			
			if($isCdPessoaRespUNCTAlterado){
				//acrescentar no despacho mudanca de responsavel
				//$nmResponsavelAnt = getAtributoHTMLGETouPOST(voDemanda::$ID_REQ_NmResponsavel);
				$vousu = getUsuarioInfoVO($cdusurespdemandaBASE);
				$nmResponsavelAnt = $vousu->name;
				
				if(isAtributoValido($nmResponsavelAnt)){
					$nmResponsavelAnt = "Redistribuição!Resp.Ant.:$nmResponsavelAnt.";					 
				}else{
					$nmResponsavelAnt = "Inclusão.Resp.";
				}
				$vo->textoTram .= "\n" . voMensageria::getMsgTramitacaoIdUserBatch() . ":$nmResponsavelAnt";
			}
		}
			
		return $retorno;
	}
	
	/**
	 * verifica se a fase da demanda foi alterada na tela
	 * usada para saber se eh necessario alterar a demanda na tela de encaminhamento
	 * @param string $vo
	 * @throws excecaoGenerica
	 * @return boolean
	 */
	function isFaseTelaAlterada($vo){
		$faseTela = $vo->fase;
		$faseBanco = $_POST[voDemandaTramitacao::$nmAtrFaseRegistroBanco];
		if(is_array($faseBanco)){
			$faseBanco = voDemanda::getArrayComoStringCampoSeparador($faseBanco);
		}
		if(is_array($faseTela)){
			$faseTela = voDemanda::getArrayComoStringCampoSeparador($faseTela);
		}
		
		$isFaseAlterada = $faseTela != $faseBanco;
		/*echo "banco $faseBanco - tela $faseTela";		
		if($isFaseAlterada){
		 	throw new excecaoGenerica("fases DIFERENTES da demanda");
		}else{
			throw new excecaoGenerica("fases IGUAIS da demanda");
		}*/
		
		return $isFaseAlterada;		
	}
	
	/**
	 * 
	 * @param voDemandaTramitacao $vo
	 */
	function confirmarEnvioEmailTramitacao($vo){
		$msgComplementar = $this->enviarEmailTramitacao($vo);
		if(isAtributoValido($msgComplementar)){
			//$vo = new vocontrato();
			$vo->acrescentarMsgComplementarRetornoTela($msgComplementar);
		}
	}
	
	/**
	 * 
	 * @param vodemanda $vo
	 * @param voDemandaTramitacao $voDemandaTramitacao
	 * @return boolean
	 */
	function atualizarSEIDistribuicao(&$vo, $voDemandaTramitacao, $enviarEmailTramitacao=false, $levantarExcecao = true){
	    $retorno = false;
	    //try{
	        if($voDemandaTramitacao != null){
	            $cdSetorDestino = $voDemandaTramitacao->cdSetorDestino;
	        }	
	        
	        if($cdSetorDestino != dominioSetor::$CD_SETOR_GEAC){
	            throw new excecaoGenerica("Atribuição automática de usuário do SEI permitada temporariamente apenas para o setor " . dominioSetor::$DS_SETOR_GEAC);
	        }
	         
    	    $cdrespdemanda = $vo->cdPessoaRespUNCT;
    	    $isResponsavelSelecionado = isAtributoValido($cdrespdemanda);
    	    if($isResponsavelSelecionado){    	        
    	        $sei = $vo->prt;
    	        if(!isAtributoValido($sei)){
    	            $sei = getAtributoHTMLGETouPOST(voDemanda::$ID_REQ_PRTPrincipal);
    	        }
    	        if(isAtributoValido($sei)){
    	            $iddadosUsu = getIdComponenteHTMLPorChave(voDemanda::$nmAtrCdPessoaRespUNCT, voDemanda::$ID_REQ_ChaveDadosProxUsuarioFila);
    	            $dadosUsu = getAtributoHTMLGETouPOST($iddadosUsu); 
    	            $vousuarioinfo = voUsuarioInfo::getVOUsuarioInfoDeChaveDadosDistribuicao($dadosUsu);
    	            $loginusu = getLoginDeEmail($vousuarioinfo->email);
    	            if(!isAtributoValido($loginusu)){
    	                //se nao veio da pagina, tenta pegar do vo
    	                $vousuarioinfo = getUsuarioInfoVO($cdrespdemanda);
    	                $loginusu = getLoginDeEmail($vousuarioinfo->email);
    	            }
    	            
    	            if(isAtributoValido($loginusu)){    	                    	                
    	                $objWS = getObjetoComunicacaoSEI();
    	                $ret = getDadosConsultarSEI($sei, $objWS);
    	                if(isAtributoSEIValido($ret)){    	                    
    	                    $arrayunidades = $ret->UnidadesProcedimentoAberto;
    	                    if(isAtributoSEIValido($arrayunidades)){
    	                        $idGEAC[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC_APOST);
    	                        $idGEAC[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
    	                        //$idGEAC = "110007702"
    	                        $arrayunidadeAberta = getRegistroPorIdUnidade($arrayunidades, $idGEAC);
    	                        if($arrayunidadeAberta != null){
    	                            $numUnidadesAbertas = sizeof($arrayunidadeAberta);
    	                        }else{
    	                            $msgFim = "Erro ao atribuir usuário: SEI '$sei' não está aberto.";
    	                            return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	                            
    	                        }
    	                           	                        
    	                        if($numUnidadesAbertas > 1){
    	                            $msgFim = "Há mais de uma unidade aberta encontrada para atribuição de usuário ao SEI '$sei'.";    	                            
    	                            return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	                            
    	                        }    	                        
    	                        $objetoUnidade = $arrayunidadeAberta[0];
    	                        $idunidade = $objetoUnidade->Unidade->IdUnidade;
    	                        if(isAtributoSEIValido($objetoUnidade)){
    	                            $usuAtribuicao = $objetoUnidade->UsuarioAtribuicao;
    	                            $idusutemp = $usuAtribuicao->IdUsuario;    	                            
    	                            $isSEIAtribuido = isAtributoSEIValido($idusutemp);    
    	                            
    	                            $atribuirUsuarioSEI = true;
    	                            if($isSEIAtribuido){
    	                                $nome = $usuAtribuicao->Nome;
    	                                $idusu = $usuAtribuicao->IdUsuario;
    	                                $sigla = $usuAtribuicao->Sigla;
    	                                
    	                                $isUsuSEIDiferenteEconti = !isUsuarioSEIIgualEcontiPorLogin($loginusu, $sigla);
    	                                if($isUsuSEIDiferenteEconti){
    	                                    $msgFim = "Usuário '$sigla' atribuído no SEI é distinto daquele '$loginusu' atribuído no sistema.";
    	                                    $msgFim .= "<br>Usuário registrado no SEI alterado.";
    	                                    $vo->acrescentarMsgComplementarRetornoTela($msgFim);    	                                    
    	                                }else{
    	                                    //se o usu econti for igual ao SEI esta correto, nao precisa trocar
    	                                    $atribuirUsuarioSEI = false;
    	                                    $vo->acrescentarMsgComplementarRetornoTela("SEI '$sei' já registrado para o usuário '$nome' na unidade.");
    	                                }
    	                            }
    	                            
    	                            if($atribuirUsuarioSEI){
    	                                $parrayatrib[0] = $objWS;
    	                                $parrayatrib[3] = $loginusu;    	                                
    	                                $stClassUsu = consultarStdClassUsuarioSEI($parrayatrib);
    	                                $idusu = $stClassUsu->IdUsuario;
    	                                $nome = $stClassUsu->Nome;
    	                                $login = $stClassUsu->Sigla;
    	                                
    	                                if(isAtributoValido($idusu)){   
    	                                    //$objetoUnidade = new stdClassSEIUnidadeProcedimentoAberto($ret);
    	                                    $arrayatribuicao = array($objWS, $idusu, $sei, $idunidade);
    	                                    $arrayatribuicao[4] = "Processo atribuído ao usuário '$login'.";    	                                        	                                    
    	                                    $status = atribuirProcessoUsuarioSEI($arrayatribuicao);
    	                                    if($status){
    	                                        $vo->acrescentarMsgComplementarRetornoTela("SEI atribuído ao usuário '$nome($loginusu)'.");
    	                                        if($enviarEmailTramitacao){
    	                                            try {
    	                                                $this->confirmarEnvioEmailTramitacao($voDemandaTramitacao);
    	                                            } catch (Exception $e) {
    	                                                $vo->acrescentarMsgComplementarRetornoTela("Erro ao enviar email de atribuição ao usuário '$nome($loginusu)'.");
    	                                            }    	                                            
    	                                        }    	                                        
    	                                    }else{
    	                                        $msgFim = "Falha ao atribuir SEI ao usuário '$nome($loginusu)'.";
    	                                        //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	                                        return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao); 
    	                                    }
    	                                }else{    	                                    
    	                                    $msgFim = "Id. do usuário a atribuir é inválido. Login: '$loginusu'.";
    	                                    //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	                                    return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);
    	                                }    	                                
    	                            }else{
    	                                $vo->acrescentarMsgComplementarRetornoTela("Não houve atribuição de usuário.");
    	                            }
    	                        }else{
    	                            $msgFim = "Unidade aberta não autorizada para atribuição automática no SEI.";
    	                            //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	                            return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	                            
    	                        }
    	                    }else{
    	                        $msgFim = "O SEI '$sei' não possui unidades abertas.";
    	                        //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	                        return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	                        
    	                    }
    	                }else{
    	                    $msgFim = "Erro ao consultar dados SEI.";
    	                    //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	                    return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	                    
    	                }
    	            }else{
    	                $msgFim = "Não identificado usuário para atribuição automática no SEI."; 
    	                //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	                return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);
    	            }
    	        }else{
    	            $msgFim = "SEI não informado para atribuição automática.";
    	            //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	            return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	            
    	        }
    	    }else{
    	        $msgFim = "Responsável não selecionado para atribuição automática no SEI.";
    	        //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
    	        return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);    	        
    	    }
	    /*}catch (Exception $ex){
	        $msgFim = "Erro atribuindo automaticamente usuário ao SEI: <br> " . $ex->getMessage();
	        //$vo->acrescentarMsgComplementarRetornoTela($msgFim);
	        return validaLevantaExcecao(new excecaoGenerica($msgFim, 0, null, $vo), $levantarExcecao);	        
	    }*/	
	    
	    $retorno = true;
	    return $retorno;
	}
	
	/**
	 * funcao para envio do SEI pelo econti
	 * @param voDemandaTramitacao $voDemandaTramitacao
	 * @param vodemanda $vo
	 */
	function enviarSEIDemanda($voDemandaTramitacao, $unidadedestino = null){
	    $retorno = false;
	    $isusuarioadm = isUsuarioAdmin();	    	    
	    //$isEnvioDestinoGEACApost = existeStr1NaStr2PHP("GEAC-APOST", $voDemandaTramitacao->textoTram) && $voDemandaTramitacao->cdSetorDestino == dominioSetor::$CD_SETOR_GEAC;
	    //try{	        
	        if(!isAtributoValido($unidadedestino)){
	            $unidadedestino = $voDemandaTramitacao->unidadedestino;
	            if(!is_array($unidadedestino)){
	                $unidadedestino = explode(voDemandaTramitacao::$CD_CAMPO_SEPARADOR_UNIDADES_SEI, $unidadedestino);
	            }	            
	        }
	        
	        if(!isAtributoValido($unidadedestino)){
	            $unidadedestino = getAtributoHTMLGETouPOST(voDemandaTramitacao::$nmAtrIdUnidadeSEIEnvio);
	            $unidadedestino = explode(voDemandaTramitacao::$CD_CAMPO_SEPARADOR_UNIDADES_SEI, $unidadedestino);
	        }
	        
	        if(!isAtributoValido($unidadedestino)){
	            return false;
	            //throw new excecaoAtributoObrigatorio("Unidade destino não informada.");
	        }
	        
	        if(!is_array($unidadedestino)){
	            $unidadedestino = array($unidadedestino);
	        }
	        
	        $vousuarioinfo = getVOUsuarioInfoLogado(false);	        
	        $isResponsavelSelecionado = $vousuarioinfo != null;
	        if($isResponsavelSelecionado){
	            if(!$isusuarioadm && $vousuarioinfo->cdSetorVinculo != dominioSetor::$CD_SETOR_GEAC){
	                $msg = "Função permitida apenas para o setor ".dominioSetor::$DS_SETOR_GEAC." .";
	                $msg .= "<br>Solicite ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR. " a liberação desta funcionalidade.";
	                throw new excecaoAtributoObrigatorio($msg);
	            }
	            
	            $sei = $voDemandaTramitacao->prt;
	            if(!isAtributoValido($sei)){
	                $sei = getAtributoHTMLGETouPOST(voDemanda::$ID_REQ_PRTPrincipal);
	            }
	            if(isAtributoValido($sei)){
	                $idusu = $vousuarioinfo->idSEI;
	                $loginusu = getLoginDeEmail($vousuarioinfo->email);	                
	                if(isAtributoValido($idusu) && isAtributoValido($loginusu)){
	                    $objWS = getObjetoComunicacaoSEI();
	                    $ret = getDadosConsultarSEI($sei, $objWS);
	                    if(isAtributoSEIValido($ret)){
	                        $arrayunidades = $ret->UnidadesProcedimentoAberto;
	                        $temunidades = isAtributoSEIValido($arrayunidades);
	                        $colecaoIdUnidades = getColecaoIdUnidades($arrayunidades);
	                        $isUnidSULICSEIAberto = dominioTabelas::isUnidadeDILC($colecaoIdUnidades);
	                        
	                        //considera que o SEI sera enviado pela SULIC somente se o econti tiver SULIC como origem e o SEI estiver tambem aberto na SULIC
	                        $isEnvioViaSULIC = $voDemandaTramitacao->cdSetorOrigem != dominioSetor::$CD_SETOR_GEAC;
	                        $isEnvioViaSULIC = $isEnvioViaSULIC && $isUnidSULICSEIAberto;
	                        	                        
	                        $incarac = $voDemandaTramitacao->inCaracteristicas;
	                        $vodoc = $this->getVODocSEIInclusaoBloco();
	                        $temdoc = $vodoc != null;	                        
	                        $incluirDocBloco = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_INCLUIR_BLOCO, $incarac) && $temdoc;
	                        
	                        if($isEnvioViaSULIC){
	                            $idGEAC[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_DILC);
	                            $idGEAC[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_DILC_SEC);
	                            $dsSetorConsiderado = dominioSetor::$DS_SETOR_DILC;
	                        }else{
	                            $idGEAC[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
	                            
	                            if(!$incluirDocBloco){
	                                //so considera GEAC apost se nao precisar incluir em bloco, posto que o bloco criado eh da unidade GEAC
	                                //tem que pegar a unidade correta, cujo bloco a pertence
	                                $idGEAC[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC_APOST);
	                            }	                            
	                            $dsSetorConsiderado = dominioSetor::$DS_SETOR_GEAC;	                            
	                        }
	                        //$idGEAC = "110007702"
	                        $objetoUnidadeArray = getRegistroPorIdUnidade($arrayunidades, $idGEAC);	                        
	                        $objetoUnidade = $objetoUnidadeArray[0];
	                        $idunidtemp = $objetoUnidade->Unidade->IdUnidade;
	                        
	                        if($temunidades && isAtributoSEIValido($idunidtemp)){
	                            $arrayatribuicao = array($objWS, $idunidtemp);	                            
	                            $manterSEIUnidade = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_MANTER_SEI_UNIDADE, $incarac);
	                            if($incluirDocBloco){	                                
	                                try {	         
	                                    $numDocSEI = $vodoc->cdDocSEI;
	                                    if(!isAtributoValido($numDocSEI)){
	                                        $vodoc = $vodoc->dbprocesso->consultarPorChaveVO($vodoc);
	                                        $numDocSEI = $vodoc->cdDocSEI;
	                                    }	                                    
	                                    $colecaoBlocoSEI = array_keys(dominioBlocosSEI::getColecao());
	                                    foreach ($unidadedestino as $idunidtemp){
	                                        if(isAtributoValido($idunidtemp)){
	                                            if(!in_array($idunidtemp, $colecaoBlocoSEI)){
    	                                            $colDescricao = getColecaoUnidadesSEIFormatada();
    	                                            throw new excecaoAtributoInvalido("Inclusão em bloco não permitida para a unidade '($idunidtemp)".$colDescricao[$idunidtemp]."' !");
	                                            }
	                                        }	                                        
	                                    }
	                                    $numBloco = dominioTabelas::$CD_BLOCO_SEI_ECONTI;
	                                    incluirDocumentoBlocoSEI($numDocSEI, $numBloco, $arrayatribuicao);
	                                    $cddoc = $vodoc->getMensagemInfoRegistroTelaSucesso();
	                                    $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela(getMsgHTMLSucesso("Doc. '$cddoc' ($numDocSEI) disponibilizado no bloco '$numBloco' com sucesso!"));
	                                } catch (Exception $e) {
	                                    $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela(getMsgHTMLErro("Erro ao disponibilizar '$numDocSEI' em bloco:<br>" . $e->getMessage()));
	                                    throw $e;
	                                }	                                
	                            }
                                
                                $andamento = $voDemandaTramitacao->despachoSEI;
                                if(isAtributoValido($andamento)){
                                    $conector = "\n";
                                }                                
                                $andamento .= $conector. "Processo remetido pelo usuário '$loginusu'.";
                                $arrayatribuicao[2] = $manterSEIUnidade;
                                $status = enviarProcessoSEI($sei, $unidadedestino, $andamento, $arrayatribuicao);
                                if($status){
                                    if($manterSEIUnidade){
                                        $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Selecionada manutenção do SEI na Unidade.");
                                    }
                                    $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("SEI tramitado com sucesso pelo usuário '$loginusu'.");                                    
                                                                        
                                    $item = dominioCaracteristicasDemandaTram::$CD_ENCAMINHAR_SEI;                                    
                                    if(!existeItemNoArrayOuString($item, $incarac)){
                                        try {
                                             $incarac = dominio::incluirItemArrayOuString($item, $incarac, true);
                                             $pArrayNmAtributos[voDemandaTramitacao::$nmAtrInCaracteristicas] = array("inCaracteristicas", dominioTpDadosSQL::$CD_TP_DADO_STRING, $incarac);
                                             $voDemandaTramitacao = $this->alterarVOAtributosEspecificos($voDemandaTramitacao, $pArrayNmAtributos, false);                                                                                                                             
                                        } catch (Exception $e) {
                                            $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Falha ao alterar características da tramitação!");
                                            $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela($e->getMessage());                                            
                                        }
                                    }
                                        
                                    return true;                                    
                                }else{
                                    $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Falha ao tramitar SEI pelo usuário '$loginusu'.");
                                }
	                        }else{	                            
	                            $msg = "Necessário que o SEI '$sei' esteja aberto em unidades autorizadas da '$dsSetorConsiderado' para envio automático.";
	                            throw new excecaoErroSEI($msg);
	                            //$voDemandaTramitacao->acrescentarMsgComplementarRetornoTela($msg);
	                        }
	                    }else{
	                        $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("SEI '$sei' inexistente.");
	                    }
	                }else{
	                    $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Não identificado usuário SEI para envio automático| Id.SEI: '$idusu' e Login: '$loginusu'");
	                }
	            }else{
	                $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("SEI não informado para envio automático.");
	            }
	        }else{
	            $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Para envio do processo SEI, é obrigatória a indicação do usuário logado.");
	        }
	    /*}catch (Exception $ex){
	        if($msgamigavel){
	            $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Sem indicação de envio automático do SEI.");
	        }else{
	            $voDemandaTramitacao->acrescentarMsgComplementarRetornoTela("Erro enviando automaticamente SEI: <br> " . $ex->getMessage());
	        }
	    }*/
	    
	    return $retorno;
	}
	
	function isVODocUploadSEIPermitido($vodoc){
		//return $vodoc != null && dominioTpDocumento::$CD_TP_DOC_PUBLICACAO == $vodoc->tp;
		return $vodoc != null;
	}
	
	/**
	 * envia vodoc para o SEI
	 * @param string $objWS
	 * @param voDemanda $voPrincipal
	 * @param voDocumento $vodoc
	 * @param string $SEI
	 * @param string $serieDocSEI
	 * @return string
	 */
	function enviarDocSEIVODoc($objWS, $voPrincipal, $vodoc, $SEI, $serieDocSEI=null,$concluirSEIAOFinal=false, $criarSEISeNaoExistir=false, $SEIRelacionado=null){
		//$voPrincipal = NEW voDemanda();
		$tpdemanda = $voPrincipal->tipo;
		$istpddemandacontrato = $tpdemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO; 
		$vocontrato = $voPrincipal->getContrato();
		if($istpddemandacontrato && !isContratoValido($vocontrato)){
			throw new excecaoGenerica("Contrato inválido para determinar SEI de registro.");
		}
		//$vodoc = new voDocumento();
		$nmarquivo = $vodoc->getNmArquivoUploadSEI($vocontrato);

		if(!isAtributoValido($serieDocSEI)){
			$serieDocSEI = dominioTabelas::getColecaoCdDocumentoSeries()[$tpdoc];
		}
		$enderecofile = $vodoc->getEnderecoFisico();
				
		//$vodoc = new voDocumento();
		$numDocSEI = $vodoc->cdDocSEI;
		$numDocumento = $vodoc->sq;
		if(isAtributoValido($numDocSEI)){
			$numDocSEI = complementarZerosAEsquerda($numDocSEI,7);
		}
		
		//faz o envio ao SEI
		$arrayEnvioSEI = array($objWS, $voPrincipal, $nmarquivo, $SEI, $numDocSEI,$enderecofile, $serieDocSEI, $numDocumento,$concluirSEIAOFinal, $criarSEISeNaoExistir);
		$SEIRelacionado = voDemandaTramitacao::formataPRTParaApenasNumero($SEIRelacionado);
		//ATENCAO: API DO SEI DÁ ERRO QD SE PASSA UM SEI PARA RELACIONAR
		//EX.: Processo [1500000195000084202511] não encontrado.
		//$arrayEnvioSEI[10] = $SEIRelacionado;
		$retorno = $this->enviarDocSEIArray($arrayEnvioSEI);		
		
		$numDocSEI = $retorno[0];
		$flag = $retorno[1];
		$linkSEI = $retorno[2]; 
 		
		$isDocExterno = $flag == dominioTabelas::$IN_DOC_EXTERNO;
		if(!$isDocExterno){
		    $msgcompl = "Selecionado para envio documento SEI '$nmarquivo'";
		    $numDocSEIUpload = "'doc.".$numDocSEI."'";
		    $isDocPrecisaAssinar = isDocNaoAssinado($flag);
		    if($isDocPrecisaAssinar){
		        $numDocSEIUpload = getLinkTextoSEI($numDocSEIUpload, $linkSEI);
		        $msgcompl .= getTextoHTMLDestacado("ATENÇÃO: É IMPRESCINDÍVEL a assinatura do $numDocSEIUpload para que se permita a visualização pública!", "red", false, "yellow");
		    }
		}else{
		    $msgcompl = "Selecionado para envio documento FÍSICO '$nmarquivo'";
		}		
		
		$msgcompl = "$msgcompl<br>";
		$voPrincipal->acrescentarMsgComplementarRetornoTela($msgcompl);		

		$retorno[] = $nmarquivo;
		return $retorno;		
	}
	
	/**
	 * envia qualquer doc para o SEI
	 * @param string $objWS
	 * @param voentidade $vo
	 * @param string $nmarquivo
	 * @param string $SEI
	 * @param string $numDocSEI
	 * @param string $enderecofile
	 * @param string $serieDocSEI
	 * @param string $numDocumentoOpcional
	 * @throws excecaoGenerica
	 * @return string
	 */
	function enviarDocSEI($objWS, $vo, $nmarquivo, $SEI = null, $numDocSEI=null,$enderecofile=null, $serieDocSEI=null, $numDocumentoOpcional = null, $concluirSEIAOFinal=false, $criarSEISeNaoExistir=false, $SEIRelacionado=null){
	    return enviarDocSEIArray($objWS, $vo, $nmarquivo, $SEI, $numDocSEI,$enderecofile, $serieDocSEI, $numDocumentoOpcional, $concluirSEIAOFinal, $criarSEISeNaoExistir, $SEIRelacionado);
	}
	
	function enviarDocSEIArray($pArray){
	    $objWS = $pArray[0];
	    $vo = $pArray[1];
	    $nmarquivo = $pArray[2];
	    $SEI  = $pArray[3];
	    $numDocSEI = $pArray[4];
	    $enderecofile = $pArray[5];
	    $serieDocSEI = $pArray[6];
	    $numDocumentoOpcional  = $pArray[7];
	    $concluirSEIAOFinal  = getAtributoComoBooleano($pArray[8]);
	    $criarSEISeNaoExistir=getAtributoComoBooleano($pArray[9]);
	    $SEIRelacionado = $pArray[10];
	    
		$seiupload = $SEI;
		if(!isAtributoValido($SEI)){
			throw new excecaoAtributoObrigatorio("SEI deve ser informado para upload do arquivo!");
			//$seiupload = $vo->prt;
		}
		
		if(isAtributoValido($numDocSEI)){
			$numDocSEI = complementarZerosAEsquerda($numDocSEI,7);
		}
		
		try{
			$retorno = uploadDocumentoSEI($objWS, $seiupload, $nmarquivo, $numDocSEI,$enderecofile, $serieDocSEI, $numDocumentoOpcional);
		}catch(Exception $ex){
			if($criarSEISeNaoExistir && isSEINaoEncontrado($ex)){
				//throw $ex;
				//vai tentar criar o SEI e repetir a operacao 
			    $retorno = gerarProcessoSEI($objWS, $seiupload, null, null, $SEIRelacionado); 
				$retorno = uploadDocumentoSEI($objWS, $seiupload, $nmarquivo, $numDocSEI,$enderecofile, $serieDocSEI, $numDocumentoOpcional);
				$vo->acrescentarMsgComplementarRetornoTela("SEI '$seiupload' criado com sucesso!");
				$seiCriadoComSucesso = true;				
			}else{
				$msg = "Erro ao fazer upload do documento.";
				$msg .= "<br>".$ex->getMessage();
				$msg .= "<br>TRACE: ".$ex->getTraceAsString();
				$msg .= "<br> CODIGO EXCECAO: ".$ex->getCode();
				$exgenerica = new excecaoGenerica($msg, 0, $ex);
				throw $exgenerica;
			}
		}
		
		$numDocSEIUpload = $retorno[0];
		$flag = $retorno[1];
		$linkSEI = $retorno[2];
		
		if(!isAtributoValido($numDocSEIUpload)){
			throw new excecaoGenerica("Documento SEI não incluído/copiado!");
		}
		
		//o doc agora passa a ser o mais recente
		$numDocSEI = $numDocSEIUpload;
		$numDocSEIUpload = "'doc.".$numDocSEIUpload."'";
		$numDocSEIUpload = getLinkTextoSEI($numDocSEIUpload, $linkSEI);
		
		$isDocExterno = $flag == dominioTabelas::$IN_DOC_EXTERNO;
		if(!$isDocExterno){
		    $isDocPrecisaAssinar = isDocNaoAssinado($flag);
		    if($isDocPrecisaAssinar){
		        $msgcompl = getTextoHTMLDestacado("<br><br>ATENÇÃO: É IMPRESCINDÍVEL a assinatura do $numDocSEIUpload para que se permita a visualização pública!", "red", false, "yellow");
		    }		    
		}else{
		    //$msgcompl = getTextoHTMLDestacado("<br>Documento físico '$nmarquivo' selecionado para envio.", "red", false, "yellow");
		    $msgcompl = getMsgHTMLSucesso("<br>Documento físico '$nmarquivo' selecionado para envio.", "yellow");
		}

		$vo->acrescentarMsgComplementarRetornoTela("Upload ". $numDocSEIUpload ." ao SEI '$seiupload' realizado com sucesso!$msgcompl");
		
		//$vo = new voDemandaTramitacao();
		$cdSetorAtual = $vo->getCdSetorAtual();
		if(!isAtributoValido($cdSetorAtual)){
			throw new excecaoAtributoObrigatorio("Demanda sem setor ATUAL. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
		}
		
		//permite encerrar o SEI se a demanda econti nao estiver na GEAC
		$issetorGEAC = $cdSetorAtual == dominioSetor::$CD_SETOR_GEAC;
		$concluirSEIAOFinal = $concluirSEIAOFinal || $seiCriadoComSucesso;
		
		$encerrarSEI = !$issetorGEAC || $concluirSEIAOFinal; 
		
		$msgaux = "SEI permite conclusão automática no setor.";
		if($issetorGEAC){
			$msgaux = "Demanda encontra-se no setor " . dominioSetor::$DS_SETOR_GEAC ;
		}
		$vo->acrescentarMsgComplementarRetornoTela($msgaux);		
		
		$msgConclusaoSinal = "Sinalizada conclusão automática do SEI '$SEI' ao final da operação.";
		if(!$concluirSEIAOFinal){
			$msgConclusaoSinal = "NÃO $msgConclusaoSinal";
		}		
		$vo->acrescentarMsgComplementarRetornoTela($msgConclusaoSinal);
		
		if($encerrarSEI){
			//se ja foi sinalizado o fechamento, nao precisa validar
			if(!$concluirSEIAOFinal){
				try{
					validaFechamentoDemandaSEI($vo, $this);
				}catch(excecaoGenerica $ex){
					$encerrarSEI = false;
					$vo->acrescentarMsgComplementarRetornoTela($ex->getMessage());
				}
			}
			
			try{
			    $ret = concluirProcessoSEI($objWS, $SEI);
			    if($ret){
			        $vo->acrescentarMsgComplementarRetornoTela("SEI concluído com sucesso na unidade.");
			    }
			}catch(Exception $ex){
			    $vo->acrescentarMsgComplementarRetornoTela("Erro ao concluir processo SEI: " . $ex->getMessage());
			}			
		}
				
		return $retorno;		
	}
	
	function enviarDocumentoAutomaticoSEI($vo){
		if(voDemanda::$IN_HABILITAR_UPLOAD_SEI){
			//$vo = new voDemandaTramitacao();
			$incarac = $vo->inCaracteristicas;
			$isUploadSEI = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasDemandaTram::getColecaoAlteracaoDocSEI()), $incarac);
			if($isUploadSEI){	

				$vodoc = $this->voDocUploadSEI;				
				$permiteUpload = $this->isVODocUploadSEIPermitido($vodoc);
				if(!$permiteUpload){
					$vodoc = $this->voDocUploadSEIExpresso;
					$permiteUpload = $this->isVODocUploadSEIPermitido($vodoc);
				}

				if($permiteUpload){
					$dbdoc = new dbDocumento();
					$dbdoc->cDb = $this->cDb;
					//$dbdoc->copiarConexao($this->cDb);
					//pra pegar o endereco completo
					//echooAdmin("MAPEANDO ERRO: Buscando documento a incluir");
					$vodoc = $dbdoc->consultarPorChaveVO($vodoc); 
					//echooAdmin("MAPEANDO ERRO: consulta finalizada");
					
					$isenvioSEIDemanda = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI, $incarac);
					$isenvioSEIRegistro = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI_REGISTRO, $incarac);

					$vocontrato = $vo->getContrato();
					if($isenvioSEIRegistro && !isContratoValido($vocontrato)){
						throw new excecaoGenerica("Contrato inválido para determinar envio automático ao SEI de registro.");
					}						
					//$dscontrato = $vocontrato->getCodigoContratoFormatado(true, true);
					$enderecofile = $vodoc->getEnderecoFisico();
					
					//chama a conexao com o SEI
					$objWS = getObjetoComunicacaoSEI();
					//$vo = new voDemandaTramitacao();
					$isdocFisico = $vodoc->isDocFisico();
					$seiDemanda = $vo->prt;
					if($isenvioSEIDemanda){
					    $seiupload = $seiDemanda;
					    $concluirSEIAOFinal = isSEINaoAbertoGEAC($objWS, $seiupload);
					    
					    $arraytemp = $this->enviarDocSEIVODoc($objWS, $vo, $vodoc, $seiupload, null, $concluirSEIAOFinal);
						$numDocSEIDemanda = $numDocSEIUpload = $arraytemp[0]; 
						$nmarquivoupload = $arraytemp[3];
						$envioSEIDemandaOK = true;
					}
					$flagdocretorno = $arraytemp[1];
					$isdocFisico = $isdocFisico || $flagdocretorno;
					
					if(isContratoValido($vocontrato)){
						$seiregistro = $vocontrato->getSEIRegistro();
					}
					//para envio do SEI de Registro
					if($isenvioSEIRegistro && $seiregistro != $seiupload){
						try{
							//$vodoc = new voDocumento();
							//apenas para o arquivo de publicacao em pdf, há o upload do pdf para o SEI de registro, sem usar a referencia
							$criarSEISENaoExistir = true;
							$uploadcomreferencia = !$isdocFisico && isAtributoValido($numDocSEIUpload);
							
							//nao conclui o SEI de registro ao final porque o doc ainda tera que ser assinado
							//o uso do !$uploadcomreferencia eh uma indicacao de seguranca apenas para dizer que nao precisa deixar o SEI aberto para assinar porque nao havera assinatura de doc por referencia
							$concluirSEI = !$uploadcomreferencia;
							
							if($uploadcomreferencia){
								//quer dizer q foi feito upload e o novo doc so vai fazer referencia a esse novo upload
							    $arraytemp = $this->enviarDocSEI($objWS, $vo, $nmarquivoupload, $seiregistro, $numDocSEIUpload,$enderecofile, $serieDocSEI, $vodoc->sq,$concluirSEI, $criarSEISENaoExistir, $seiDemanda); 
								//$vo = new voDemandaTramitacao();
								$vo->acrescentarMsgComplementarRetornoTela("Upload de documento via referência ao documento original.");
							}else{						
							    $arraytemp = $this->enviarDocSEIVODoc($objWS, $vo, $vodoc, $seiregistro, null,$concluirSEI,$criarSEISENaoExistir, $seiDemanda);  
							}
							$numDocSEIRegistro = $arraytemp[0];
						}catch(Exception $ex){
						    $msgSEIRegistro = getMsgHTMLErro("ERRO SEI.REGISTRO: verifique se é necessário refazer a operação.");
							if($envioSEIDemandaOK){
								//isso quer dizer que houve envio com sucesso dE DOCUMENTO anterior
								//e que qq erro posterior nao deve ser capaz de retroceder com os dados já persistidos 
								$vo->acrescentarMsgComplementarRetornoTela("$msgSEIRegistro<br> => " . $ex->getMessage());
							}else{
								//SE NAO HOUVE UPLOAD ANTERIOR, PODE TRAVAR A PERSISTENCIA DOS DADOS
								throw $ex;
							}
						}
					}						    					
					//atualiza o numdocSEI
				    $numDocUploadFim = $numDocSEIDemanda;
				    if(!isAtributoValido($numDocUploadFim)){
					    $numDocUploadFim = $numDocSEIRegistro;
					}
					
					if(isAtributoValido($numDocUploadFim)){
					    $vodoc->cdDocSEI = $numDocUploadFim;
					    $dbdoc->alterar($vodoc);
					    $vo->acrescentarMsgComplementarRetornoTela(getMsgHTMLSucesso("Número SEI '$numDocUploadFim' atualizado ao documento utilizado."));    					    
					}else{
					    $vo->acrescentarMsgComplementarRetornoTela(getMsgHTMLSucesso("Atualização de número/link de documento SEI desnecessária."));
					}    					
				}else{
					$msg = "Erro no upload automático ao SEI.";
					throw new excecaoGenerica("Documento inválido:<br>$msg");
				}
			}	
		}
	}
	
	/**
	 * MUITO CUIDADO COM O $isTramitacaoPrincipal = FALSE
	 * @param voDemandaTramitacao $vo
	 * @param string $comControleTransacao
	 * @param vocontrato $vocontratoatualizado
	 * @param string $alterarDemandaPAI
	 * 
	 * $forcarNAOalterarVOPAI INCLUIDO PARA IMPEDIR QUE O VODEMANDAPAI SEJA ALTERADO NA TRAMITACAO, POSTO ISSO SER O PADRAO DA TRAMITACAO PELA PAGINA
	 * @throws Exception
	 * @return voDemandaTramitacao
	 */
	function encaminharDemanda(
	        &$vo
	        , $comControleTransacao=true
	        , $vocontratoatualizado=null
	        , $isTramitacaoPrincipal=true
	        , $forcarNAOalterarVOPAI=false
	        , $levantarExcecaoSeNaoAtribuirSEI=false
	        , $arrayNomesAtributosVOPAIAAlterar=null) { 
		//se $isTramitacaoPrincipal == true, eh a primeira vez que entra no metodo e deve verificar se tem doc automatico pra incluir
		//se for FALSE, eh porque ja passou por esse trecho e nao precisa passar de novo		

		//so vai controlar transacao se $isTramitacaoPrincipal == TRUE
		//por seguranca se $isTramitacaoPrincipal = FALSE, setar o $comControleTransacao para FALSE
		
	            if($vocontratoatualizado == null){
	                $vocontratoatualizado = new vocontrato();
	            }
	            
		$vousuinfo = $vo->voUsuarioInfo;
		$controlarTRANSACAO = $comControleTransacao && $isTramitacaoPrincipal; 
		// Start transaction
		if($controlarTRANSACAO){
			$this->cDb->retiraAutoCommit ();
		}
		try {	
			$temDocComumNaDemanda = $vo->temDocParaIncluir ();
			if(!$temDocComumNaDemanda){ 
				//verifica se tem doc automatico pra incluir na mesma tramitacao e segue
				$this->incluirDocumentoMESMATramDespacho($vo);
			}else if($isTramitacaoPrincipal){
				//POR SEEGURANCA repete o $isTramitacaoPrincipal VER SE PODE MELHORAR NO FUTURO
				//COMO ja tem doc COMUM na demanda, pega esse doc e guarda para eventual envio ao SEI 
				$this->voDocUploadSEI = $vo->voDoc;				
			}
			//verifica se tem alteracao a fazer no voPai
			//para alterar o voDemandaPAI eh necessario atribuir os novos valores expressamente
			//considerando que a busca pela chave eh feita antes, e sobrescreve os valores recuperados na tela
			//ATENCAO: ALTERAR PAI fica antes do tramitar porque pode fazer alteracoes no despacho da tramitacao
			
			//O $forcarNAOalterarVOPAI EH PRA GARANTIR A TRAMITACAO SEM ALTERAR O DEMANDA PAI
			//14/02/2025 ERRO QUE OCORRE NO JOB ALTERACAO DA PRIORIDADE
			if(!$forcarNAOalterarVOPAI){			    
			    $voDemandaPaiAlterar = $this->getVODemandaPaiAAlterarEncaminhamento($vo);
			}
			
			$this->incluirDemandaTramitacaoSEMControleTransacao ( $vo , $vocontratoatualizado); 
						 			
			if($isTramitacaoPrincipal){
				//TENTAR MUDAR DE LUGAR P VER O QUE ACONTECE!!
				//trouxe alterar demanda PAi para apos a inclusao do doc, para ele reconhecer o doc expresso incluido
				$isAlterarDemandaPai = $voDemandaPaiAlterar != null;
				if($isAlterarDemandaPai){
					//$voDemandaPaiAlterar = new voDemandaTramitacao();
					//inclui eventual documento da tramitacao para validacao usada tambem no alterar demanda pai
					$vodoctemp = $vo->voDoc;
					if($vodoctemp != null){
						$voDemandaPaiAlterar->voDoc = clone $vodoctemp;
					}
					$voDemandaPaiAlterar->dbprocesso->copiarConexao($this);
					
					$voDemandaPaiAlterar->limparMsgComplementarRetornoTela();					
					$isAlteracaoEspecificaVOPAI = !isColecaoVazia($arrayNomesAtributosVOPAIAAlterar);
					$dbAlteracaoDemanda = $voDemandaPaiAlterar->dbprocesso;
					if(!$isAlteracaoEspecificaVOPAI){
					    $dbAlteracaoDemanda->alterarApenasVODemanda($voDemandaPaiAlterar, false, $vocontratoatualizado, $vo);
					}else{
					    /** ALTERACAO ESPECIFICA DO VOPAI **/					    
					    //FORMATO $arrayNomesAtributosVOPAIAAlterar[voDemandaTramitacao::$nmAtrInCaracteristicas] = array("inCaracteristicas", dominioTpDadosSQL::$CD_TP_DADO_STRING, $incarac);
					    $this->alterarVOAtributosEspecificos($voDemandaPaiAlterar, $arrayNomesAtributosVOPAIAAlterar, false);
					}					
					$vo->setMsgComplementarRetornoTelaDeUmVO($voDemandaPaiAlterar);
					$vo->acrescentarMsgComplementarRetornoTela("Alteração da demanda principal realizada.");
				}				
				
				//VERIFICA SE EH P INCLUIR DOC/TRAMITACAO EXTRA
				if($temDocComumNaDemanda){
					//$vo = new voDemandaTramitacao();
					//SE JA TEM DOC, analisa se vai criar uma nova tramitacao para EVENTUAL doc expresso					
					$novatram = $this->incluirDocumentoTramDespacho($vo);
					//faz uma nova tramitacao
					//MUITA ATENCAO AQUI!!!!CHAMADA RECURSIVA
					$isNovaTramitacao = $novatram != null; 
					if($isNovaTramitacao){
						$novatram = $this->encaminharDemanda($novatram, false, $vocontratoatualizado, false);
						//$novatram = new voDemandaTramitacao();
						$msgaux = "<br>".$novatram->getMensagemRetornoTelaSucesso();						
						//echooAdmin($msgaux);
						$vo->acrescentarMsgComplementarRetornoTela($msgaux);
						//echooAdmin("MENSAGEM COMPLEMENTAR" . $vo->getMsgComplementarRetornoTela());
					}
				}
								
				$voPaiFim = $vo->getVOPai();				
				$enviouSEI = $this->enviarSEIDemanda($vo);
				
				//verifica envio de upload ao SEI
				$this->enviarDocumentoAutomaticoSEI($vo);
								
				/** ATRIBUICAO AUTOMATICA **/
				if(!$enviouSEI){
				    //so atualiza usu se nao tramitou
				    try{
				        $this->atualizarSEIDistribuicao($voPaiFim, $vo);
				        $vo->acrescentarMsgComplementarDeUmVO($voPaiFim);
				    }catch ( Exception $ex ){
				        $vo->acrescentarMsgComplementarRetornoTela("Erro ao atribuir Usuário SEI: " . $ex->getMessage());				        
				        if($levantarExcecaoSeNaoAtribuirSEI){
				            throw $ex;
				        }
				    }
				}else{
				    $vo->acrescentarMsgComplementarRetornoTela("ATENCAO: Não houve tentativa de associacao do SEI.");
				}		
				/** ATRIBUICAO AUTOMATICA **/
								
				// End transaction
				if($controlarTRANSACAO){
					$this->cDb->commit ();
				}
					
				//$vo = new voDemanda();				
				if(getAtributoComoBooleano($vo->inEnvioEmailApoio)){
					//$assunto = "Solicitação APOIO/ANALISTA";
					$assunto = "ATENÇÃO LEITURA OBRIGATÓRIA";
					$this->enviarEmailPadraoApoio($vo, $assunto);					
				}
								
				$this->confirmarEnvioEmailTramitacao($vo);				
			}
			
		} catch ( Exception $e ) {
		    $this->tratarExcecaoTramitacao($e, $controlarTRANSACAO, $vo, $log);  
		}

		return $vo;
	}
	
	/**
	 * email quando houver despacho direcionado ao apoio
	 * @param voDemandaTramitacao $vo
	 * @param string $assunto
	 */
	function enviarEmailPadraoApoio($vo, $assunto){
		$arraymensagem = voMensageriaRegistro::getTextoPadraoEmailDespachoDemanda($vo, $assunto);
		$mensagem = $arraymensagem[0];
		$assunto = $arraymensagem[1];
				
			//$vo = new voDemandaTramitacao();
				try{
					$retornousu = getUsuarioInfoVO(array($vo->cdPessoaRespApoio, $vo->cdPessoaRespUNCT));
					if(!is_array($retornousu)){
						$vousuinfo = $retornousu;						
						$listaEmailTemp[] = $vousuinfo->email; 
					}else{
						foreach ($retornousu as $vousuinfo){
							$listaEmailTemp[] = $vousuinfo->email;
						}
					}					
				}catch(Exception $ex){			
					$log .= getTextoHTMLDestacado("<br>ATENÇÃO: Email dos responsáveis consultados inválidos|" . $ex->getMessage());
				}
			
		if(isColecaoSemQualquerValor($listaEmailTemp)){
			$log .= getTextoHTMLDestacado("<br>ATENÇÃO: lista de email vazia.");					
		}else{
			//$listaEmailTemp[] = email_sefaz::$REMETENTE_CHEFE_UNCT;
			//$listaEmailTemp[] = email_sefaz::$REMETENTE_GERENTE_GEAC;			
			$arraytemp = $this->enviarEmailDespacho($assunto, $mensagem, $listaEmailTemp); 
		 
			$enviado = $arraytemp[0];			
			if(!$enviado){
				$log .= $arraytemp[1];
			}else{
				$log .= "<br>".getMsgHTMLSucesso("Email enviado com sucesso aos responsáveis pela demanda.");
			}
		}		
					
		$vo->acrescentarMsgComplementarRetornoTela("<br>$log");		
	}
	
	/**
	 * email despacho padrao com o controle de log
	 * @param string $assunto
	 * @param string $msg
	 * @param string $listaEmailTemp
	 * @return boolean[]|string[]
	 */
	function enviarEmailDespacho($assunto, $msg, $listaEmailTemp){
		try{
			enviarEmail($assunto, $msg, voMensageria::$ENVIAR_EMAIL_TRAMITACAO_DEMANDA, $listaEmailTemp, null, true);
			
			$dsemail = $listaEmailTemp;
			if(is_array($listaEmailTemp)){
				$dsemail = "<br>";
				foreach ($listaEmailTemp as $email){				
					$dsemail .= "$email<br>";
				}				
			}
			
			$log = "Email despacho enviado sucesso: '$dsemail'";
			$enviado = true;
		}catch(Exception $ex){
			$log = "Email despacho NÃO enviado:" . $ex->getMessage();
			$enviado = false;
		}
		
		return array($enviado, $log);
	}	
	
	/**
	 * funcao especifica para o envio de email automatico a depender da configuracao da demanda
	 * @param string $vo
	 * @return string
	 */
	function enviarEmailTramitacao($vo) {
		try{
			if(voMensageria::$ENVIAR_EMAIL_TRAMITACAO_DEMANDA){
				$dbMensageriaRegistro = new dbMensageriaRegistro();
				$arrayEmail = $dbMensageriaRegistro->enviarEmailTramitacaoDemanda($vo);
				$enviado = $arrayEmail[0];
				$listaEmails = $arrayEmail[1];
				$msgComplementar = $arrayEmail[2];
				if($enviado){
					$dslistaEmails = getStringDoArrayComSeparador($listaEmails, ",");
					$dslistaEmails = "'$dslistaEmails'";
					$log = "Email tramitação enviado com sucesso para $dslistaEmails.";
				}				
			}else{
				$log = "Opção 'envio email tramitação' desativada.";
			}
		}catch(excecaoGenerica $ex){
			$log = "Email tramitação NÃO enviado." . $ex->getMessage();
		}
		
		if(isAtributoValido($msgComplementar)){
			$msgComplementar = "<br>" . $msgComplementar;
			$log .= $msgComplementar;
		}
		return $log;
	}
			
	function incluirDemandaTramitacaoSEMControleTransacao($vo, &$vocontratoatualizado = null, $isInclusao=false) {
		// echo "codigo demandatramitacao: " . $vo->cd;
		if ($vo->temTramitacaoParaIncluir ()) {
			
			$this->validarEncaminhamento ( $vo, $vocontratoatualizado, $isInclusao); 
			
			if ($vo->sq == null || $vo->sq == "") {
				$vo->sq = $this->getProximoSequencialChaveComposta ( voDemandaTramitacao::$nmAtrSq, $vo );
			}
			
			parent::incluir ( $vo );			
			
			// verifica se tem voDoc pra incluir
			if ($vo->temDocParaIncluir ()) {
				$voDemandaTramDoc = new voDemandaTramDoc ();
				$voDemandaTramDoc = $vo->getVODemandaTramDoc ();
				$voDemandaTramDoc->dbprocesso->cDb = $this->cDb;
				$voDemandaTramDoc->dbprocesso->incluir ( $voDemandaTramDoc );
				//varDumpAdmin($voDemandaTramDoc);
				//throw new excecaoGenerica("CAAAAAALMA: $nmResponsavelAnt");
			}
		}
	}
	// usa a opcao EXCEPCIONAL do voentidade: $NM_METODO_RETORNO_CONFIRMAR
	function alterar($vo) {
		// Start transaction
		$vo->NM_METODO_RETORNO_CONFIRMAR = voDemandaTramitacao::getNmTabela ();
		
		$this->cDb->retiraAutoCommit ();
		try {
			$this->excluirDemandaTramDoc($vo);
			
			if ($vo->temDocParaIncluir ()) {				
				//echo "tem doc p incluir";
				$voDemandaTramDoc = new voDemandaTramDoc ();
				$voDemandaTramDoc = $vo->getVODemandaTramDoc ();
				$voDemandaTramDoc->dbprocesso->cDb = $this->cDb;
				$voDemandaTramDoc->dbprocesso->incluir ( $voDemandaTramDoc );
			}
			
			//echo "passou doc p incluir";			
			parent::alterar ( $vo );
			// End transaction
			$this->cDb->commit ();
				
		} catch ( Exception $e ) {
			//echo "DEU ROLLBACK";
			$this->cDb->rollback ();
			throw $e;
		}
	}
	function excluirDemandaTramDoc($voDemandaTram) {
		$nmTabela = voDemandaTramDoc::getNmTabelaStatic ( false );
		$query = "DELETE FROM " . $nmTabela;
		$query .= "\n WHERE " . voDemandaTramDoc::$nmAtrAnoDemanda . " = " . $voDemandaTram->ano;
		$query .= "\n AND " . voDemandaTramDoc::$nmAtrCdDemanda . " = " . $voDemandaTram->cd;
		$query .= "\n AND " . voDemandaTramDoc::$nmAtrSqDemandaTram . " = " . $voDemandaTram->sq;
		// echo $query;
		return $this->atualizarEntidade ( $query );
	}
	// usa a opcao EXCEPCIONAL do voentidade: $NM_METODO_RETORNO_CONFIRMAR
	function excluir($vo) {
		$vo->NM_METODO_RETORNO_CONFIRMAR = voDemandaTramitacao::getNmTabela ();
		$this->cDb->retiraAutoCommit ();
		try {
			$this->excluirDemandaTramDoc($vo);
			parent::excluir ( $vo );
			
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			//echo "DEU ROLLBACK";
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}		
	}
	
	/**
	 * usar o encaminharDemanda
	 * SEM CONTROLE DE TRANSACAO - PARA TRANSACOES SIMPLES
	 * @param string $vo	  
	 * @return string
	 */
	function encaminhar($vo) { 
		$this->encaminharDemanda ( $vo );
		return $vo;
	}
	
	/**
	 * usado para qualquer encaminhamento automatico
	 * @param array $registro
	 * @param voDemandaTramitacao $vodemandaaux 
	 * @param string $comControleTransacao
     * @param boolean $forcarNAOalterarVOPAI
     * @param boolean $levantarExcecaoSeNaoAtribuirSEI 
	 * @return voDemandaTramitacao
	 * @throws excecaoGenerica
	 */
	function atualizarEncaminhamentoDemanda($registro, $vodemandaaux, $comControleTransacao=true, $forcarNAOalterarVOPAI=false, $levantarExcecaoSeNaoAtribuirSEI=false, $arrayNomesAtributosVOPAIAAlterar=null){
		//$vodemandatemp = $vodemandaaux = new voDemandaTramitacao();
		$vousuinfo = $vodemandaaux->voUsuarioInfo;
		$despacho = $vodemandaaux->textoTram;
		$cdSetorDestino = $vodemandaaux->cdSetorDestino;
		$cdusualteracaoaux = $vodemandaaux->cdUsuarioUltAlteracao;
		//$dhultalteracao = $vodemandaaux->dhUltAlteracao;
		
		if($registro == null){
		    $vodemandatemp = $vodemandaaux;
		    $cdSetorOrigem = $vodemandaaux->cdSetorOrigem;
		}else{
		    $cdSetorOrigem = $registro[voDemandaTramitacao::$nmAtrCdSetorAtual];
		    $vodemandatemp = voDemandaTramitacao::getVODeRegistroBanco($registro);
		    $vodemandatemp->dbprocesso->copiarConexao($vodemandaaux->dbprocesso);
		}
		
		$vodemandatemp->isForcarEnvioEmailTram = $vodemandaaux->isForcarEnvioEmailTram;
		
		//aqui tambem pode ser chamado pelo job, dai importante registrar o usuario job quando existir
		$vodemandatemp->setUsuarioAlteracaoRegistro($cdusualteracaoaux);		
		//$vodemandatemp->dhUltAlteracao = $dhultalteracao;
		$vodemandatemp->voDoc = null;	
		
		if(!isAtributoValido($cdSetorOrigem)){
			throw new excecaoGenerica("Setor origem inválido para atualização de encaminhamento demanda.");			
		}
		
		if(!isAtributoValido($cdSetorDestino)){
			throw new excecaoGenerica("Setor destino inválido para atualização de encaminhamento demanda.");
		}
		
		$vodemandatemp->cdSetorDestino = $cdSetorDestino;
		$vodemandatemp->cdSetorOrigem = $cdSetorOrigem;
		
		$vodemandatemp->textoTram = $despacho;
		$vodemandatemp->dtReferencia = getDataHoje();
		$vodemandatemp->voUsuarioInfo = $vousuinfo;		
		
		//$this->encaminharDemanda($vodemandatemp, $comControleTransacao, null, true);
		$vodemandaaux = $this->encaminharDemanda($vodemandatemp, $comControleTransacao, null, true, $forcarNAOalterarVOPAI, $levantarExcecaoSeNaoAtribuirSEI, $arrayNomesAtributosVOPAIAAlterar); 

		//$vodemandaaux = new voDemandaTramitacao();
		$vodemandaaux->acrescentarMsgComplementarRetornoTela("Sq. encaminhamento automático de demanda nº " . $vodemandaaux->sq);
		return $vodemandaaux;
	}
	
	function atualizarDemandaExportacaoRoboApostilamento($registro, $comControleTransacao=true){
		$this->atualizarDemandaExportacaoRoboApostilamentoArray(array($registro), $comControleTransacao);
	}
	
	function atualizarDemandaExportacaoRoboApostilamentoArray($array, $comControleTransacao=true){
		$registro = $array[0];
		$despachoalternativo = $array[1];
		$reportarerro = getAtributoComoBooleano($array[2]);
		$cdSetorDEstinoFim = $array[3];
		//throw new excecaoGenerica(toString($array));
		
		$vodemanda = new voDemanda();
		$vodemanda->getDadosBanco($registro);
		$ismonitorar = getAtributoComoBooleano($vodemanda->inMonitorar);
				
		$vodemandatemp = voDemandaTramitacao::getVODeRegistroBanco($registro);

		//a regra sera permanecer no mesmo setor, salvo se for nao monitorada
		$cdSetorDEstino = $vodemandatemp->cdSetorAtual;
		if(!$ismonitorar){
		    if(!isAtributoValido($cdSetorDEstinoFim)){		     
		      throw new excecaoAtributoObrigatorio("Indique o setor ao qual será encaminhada a demanda!");
		    }		        
		    $cdSetorDEstino = $cdSetorDEstinoFim;
		}		
		
		$vodemandaaux = new voDemandaTramitacao();
		if(!$reportarerro){
			//pra demanda monitorada o funcionamento difere
			if($ismonitorar){
				$msgauxiliar = "\nDemanda monitorada. Setor não alterado.";
			}		
			$despacho = voMensageria::getMsgTramitacaoIdUserRobo() . "Segue para assinatura.$msgauxiliar";
		}else{
			if(!isAtributoValido($despachoalternativo)){
				throw new excecaoAtributoObrigatorio("Despacho da demanda para execuçâo do robô é obrigatório.");
			}
			$despacho = voMensageria::getMsgTramitacaoIdUserRobo() . $despachoalternativo;
		}		
		$vodemandaaux->textoTram = $despacho;
		$vodemandaaux->cdSetorDestino = $cdSetorDEstino;
		//
		$this->atualizarEncaminhamentoDemanda($registro, $vodemandaaux, $comControleTransacao, true);		
	}
	
	function atualizarDemandaPublicacao($registro, $datahtmlpublicacao){		
		// Start transaction
		$this->cDb->retiraAutoCommit ();		
		try{
			$vodemanda = new voDemanda();
			$vodemanda->getDadosBanco($registro);
				
			$vodemandatemp = voDemandaTramitacao::getVODeRegistroBanco($registro);
			$vocontratotemp = vocontrato::getVODeRegistroBanco($registro);
			$voarp = voARP::getVODeRegistroBanco($registro);
			
			$isDemandaContrato = $vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
			$isDemandaARP = $vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_ARP;
			$dbcontrato = new dbcontrato();
			$dbcontrato->cDb = $this->cDb;
			
			$dbARP = new dbARP();
			$dbARP->cDb = $this->cDb;
			
			/*$vodemandatemp = new voDemandaTramitacao();
			 $vodemandatemp->ano = $vodemandatram->ano;
			 $vodemandatemp->cd = $vodemandatram->cd;*/
			
			//$vocontratotemp = new vocontrato();
			$isadesaoSAD = $vocontratotemp->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
			
			$vodemandatemp->setUsuarioAlteracaoRegistro();
			$vodemandatemp->voDoc = null;
			//se eh mater, ja foi enviado ao remessa
			$situacao = dominioSituacaoDemanda::$CD_SITUACAO_AGUARDANDO_LICON;
			if(isMaterContrato($vocontratotemp)){			    
			    $situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO;
			}
			$vodemandatemp->situacao = $situacao;
			
			$vodemandatemp->cdSetorOrigem = $registro[voDemandaTramitacao::$nmAtrCdSetorDestino];
			$vodemandatemp->cdSetorDestino = dominioSetor::$CD_SETOR_GEAC;
			$vodemandatemp->textoTram = getTextoTramitacaoAutomatica("Demanda publicada em $datahtmlpublicacao.");
			
			$vodemandatemp->dtReferencia = getDataHoje();
			$vodoc = $registro[voDocumento::getNmTabela()];
			if($vodoc != null){
				//$vodemandatemp = new voDemandaTramitacao();
				$vodemandatemp->voDoc = $vodoc;
				$vodemandatemp->inCaracteristicas = getAtributoHTMLGETouPOST(voDemandaTramitacao::$nmAtrInCaracteristicas);
			}
			/*varDumpAdmin($vodemandatemp->inCaracteristicas);
			throw new excecaoGenerica("CAAAAAAAAAAALMA.");*/
			
			$vodemandatemp->dbprocesso = $this->cDb;
			
			if(!$isDemandaContrato){
				throw new excecaoGenerica("Demandas que não são de CONTRATO requerem atualização manual.");
			}
				
			//POR SER ALTERACAO ESPECIFICA, JA TEM QUE VIR COM O VALOR QUE VAI AO BANCO
			//COLOCAR O FORMATO COMO SE VIESSE DA BASE
			if(!$isDemandaARP){
				$vocontratotemp->dtPublicacao = $datahtmlpublicacao;
				$arrayAtributosEspecificosCdValor[vocontrato::$nmAtrDtPublicacaoContrato] = array("dtPublicacao", dominioTpDadosSQL::$CD_TP_DADO_DATA);
					
				//varDumpAdmin($vocontratotemp);
				$dbcontrato->alterarEspecifico($vocontratotemp, $arrayAtributosEspecificosCdValor, false);				
			}else{
				$voarp->dtPublicacao = $datahtmlpublicacao;
				$arrayAtributosEspecificosCdValor[voARP::$nmAtrDtPublicacao] = array("dtPublicacao", dominioTpDadosSQL::$CD_TP_DADO_DATA);
					
				//varDumpAdmin($vocontratotemp);
				$dbARP->alterarEspecifico($voarp, $arrayAtributosEspecificosCdValor, false);				
			}				
			//varDumpAdmin($vocontratotemp);
			//$dbdemanda = new dbDemandaTramitacao();
			//IMPORTANTE QUE ESSE COMANDO SEJA O ULTIMO PORQUE ELE ENVIA EMAIL EM ALGUNS CASOS
			//NA DUVIDA, ESTUDAR A FUNCAO 'encaminharDemanda' NA PARTE QUE ENVIA EMAIL
			//aqui nao precisa ser os dados que vao ao banco porque usa a funcao que vem da tela
			
			//TESTANDO COM A CONEXAO IGUAL A TODOS
			$this->encaminharDemanda($vodemandatemp, false);				
			
			$this->cDb->commit ();
		}catch (Exception $ex){
			$this->cDb->rollback ();
			throw $ex;				
		}
		
		return $vodemandatemp;
	}
		
	
	function tratarDados($vo){
		$inCaracteristicas = $vo->inCaracteristicas;
		if(is_array($inCaracteristicas)){
			$inCaracteristicas = voDemanda::getArrayComoStringCampoSeparador($inCaracteristicas);
			$vo->inCaracteristicas = $inCaracteristicas;
		}	
	}
	
	function getSQLValuesInsert($vo) {
		$this->tratarDados($vo);
		$retorno = "";
		$retorno .= $this->getVarComoNumero ( $vo->ano ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cd ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->sq ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdSetorOrigem ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdSetorDestino ) . ",";
		$retorno .= $this->getVarComoString ( $vo->textoTram ) . ",";
		$retorno .= $this->getVarComoString ($vo->inCaracteristicas). ",";
		$retorno .= $this->getVarComoString ( voDemandaTramitacao::getNumeroPRTSemMascara($vo->prt) ) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtReferencia );
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();
		
		return $retorno;
	}
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		$sqlConector = "";
		
		if ($vo->cdSetorOrigem != null) {
			$retorno .= $sqlConector . voDemandaTramitacao::$nmAtrCdSetorOrigem . " = " . $this->getVarComoNumero($vo->cdSetorOrigem);
			$sqlConector = ",";
		}
		
		if ($vo->cdSetorDestino != null) {
			$retorno .= $sqlConector . voDemandaTramitacao::$nmAtrCdSetorDestino . " = " . $this->getVarComoNumero($vo->cdSetorDestino);
			$sqlConector = ",";
		}
		
		if ($vo->textoTram != null) {
			$retorno .= $sqlConector . voDemandaTramitacao::$nmAtrTexto . " = " . $this->getVarComoString ( $vo->textoTram );
			$sqlConector = ",";
		}
		
		if ($vo->prt != null) {
			$retorno .= $sqlConector . voDemandaTramitacao::$nmAtrProtocolo . " = " . $this->getVarComoString ( voDemandaTramitacao::getNumeroPRTSemMascara($vo->prt));
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voDemandaTramitacao::$nmAtrProtocolo . " = null ";
			$sqlConector = ",";
		}
		
		if ($vo->dtReferencia != null) {
			$retorno .= $sqlConector . voDemandaTramitacao::$nmAtrDtReferencia . " = " . $this->getVarComoData($vo->dtReferencia);
			$sqlConector = ",";
		}
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();
		
		return $retorno;
	}
	
	/**
	 * 
	 * @param voDemandaTramitacao $vodemtramparam
	 * @return voDocumento
	 */
	function incluiERetornaDocumentoAutomatico($vodemtramparam){
		$incluirDocAut = temDocAutomaticoDemanda($vodemtramparam);		
		if($incluirDocAut){
			$vodoc = getVODocumentoInclusaoTramitacaoDespacho($vodemtramparam);
			if($vodoc != null){
				//varDumpAdmin("incluiu doc");
			    $vocontrato = $vodemtramparam->getContrato();
				$vodoc->dbprocesso->cDb = $this->cDb;
				$vodoc->dbprocesso->incluir ( $vodoc,$vocontrato );
				
				$vodemtramparam->acrescentarMsgComplementarDeUmVO($vodoc);
			}
		}		
		return $vodoc;		
	}
	/**
	 * cria e inclui documento automatico na tramitacao
	 * @param voDemandaTramitacao $vodemtram
	 * @param boolean $isIncluirNovaTramitacao 
	 * @return voDemandaTramitacao 
	 */
	function incluirDocumentoTramDespacho(&$vodemtramparam, $isIncluirNovaTramitacao=true){
	    $incluirDocAut = temDocAutomaticoDemanda($vodemtramparam);
	    if($incluirDocAut){
	        $vodoc = $this->incluiERetornaDocumentoAutomatico($vodemtramparam);
	        $retorno = $this->incluirDocumentoTramitacao($vodemtramparam, $vodoc, $isIncluirNovaTramitacao);
	    }	    
	    return $retorno;
	}
	
	/**
	 * 
	 * @param voDemandaTramitacao $vodemtramparam
	 * @param voDocumento $vodoc
	 * @param boolean $isIncluirNovaTramitacao
	 * @return voDemandaTramitacao
	 */
	function incluirDocumentoTramitacao(&$vodemtramparam, $vodoc, $isIncluirNovaTramitacao=true){			
		if($vodoc != null){
		    $despachotext = voDemandaTramDoc::$TX_DESPACHO_DEMANDA_INCLUSAOAUT_DOC;
			if($isIncluirNovaTramitacao){
				//se incluiu o doc, CRIA A NOVA DEMANDA
				$retorno = clone $vodemtramparam;
				//pra garantir que seja uma nova demanda
				$retorno->sq = null;				
				//para reconhecer como uma nova tramitacao			
				$retorno->voDoc = $vodoc;					
				$retorno->textoTram = $despachotext;
				//$vodemtramparam->acrescentarMsgComplementarRetornoTela("Nova tramitação: $despachotext");
			}else{
				$retorno = $vodemtramparam;
			}
			
			$this->voDocUploadSEIExpresso = $retorno->voDoc = $vodoc;
			$retorno->acrescentarMsgComplementarRetornoTela($despachotext);				
		}		
		return $retorno;
	}
	
	function incluirDocumentoMESMATramDespacho(&$vodemtramparam){
		return $this->incluirDocumentoTramDespacho($vodemtramparam, false);
	}
	
	function distribuirUsuRespFila($parray) {
		$parray[4] = $this;
		return distribuirUsuRespFila($parray);
	}
	
	/**
	 * presume-se que a distribuicao ocorre na inclusao da demanda
	 * @param string $vo
	 * @param string $isinclusaoDemanda
	 */
	function distribuirUsuRespDemanda($vo, $isinclusaoDemanda=true) {
		//$vo = new voDemandaTramitacao();
		$vousuinfo = $vo->voUsuarioInfo;
		if(isVOUsuarioInfoValido($vousuinfo)){
			$vousuinfo = getVOUsuarioInfoLogado();
		}	
		//$vo = new voDemanda();
		$dbfila = new dbFilaDistribuicao();
		$dbfila->cDb = $this->cDb;			
	
		$array = array($vo, voDemanda::$nmAtrCdPessoaRespApoio, $vousuinfo, $dbfila);	
		$vofila = $this->distribuirUsuRespFila($array);
		$retorno[$array[1]] = $vofila;
	
		$array[1] = voDemanda::$nmAtrCdPessoaRespATJA;
		$vofila = $this->distribuirUsuRespFila($array);
		$retorno[$array[1]] = $vofila;
	
		$array[1] = voDemanda::$nmAtrCdPessoaRespRevisor;
		$vofila = $this->distribuirUsuRespFila($array);
		$retorno[$array[1]] = $vofila;
	
		$array[1] = voDemanda::$nmAtrCdPessoaRespUNCT;
		$vofila = $this->distribuirUsuRespFila($array);
		$retorno[$array[1]] = $vofila;
	
		return $retorno;
	}
	
	/**
	 * 
	 * @param voUsuarioInfo $vousuinfo
	 * @param voDemandaTramitacao $vodemandatram
	 * @param vodemanda $vodemandapai
	 * @param string $nmAtributoColunaEntidade
	 * @param string $nmatributovalorresp
	 * @return array
	 */
	function setarResponsavelDemandaPaiAAlteracao($vousuinfo, $vodemandatram, $vodemandapai, $nmAtributoColunaEntidade, $nmatributovalorresp){
		if($vousuinfo == null){
			throw new excecaoAtributoObrigatorio("Usuário logado é obrigatório para a atualização do responsável da demanda.");
		}
		$retorno = $vodemandapai->setAtributoTelaSeAlteradoArray($vodemandatram, $nmatributovalorresp);
		$isCdPessoaRespAlterado = $retorno[0];		
	
		if($isCdPessoaRespAlterado){
			$array = array($vodemandatram, $nmAtributoColunaEntidade, $vousuinfo, $dbfila, $isinclusaoDemanda);
			
			$vofila = $this->distribuirUsuRespFila($array);
			if($vofila != null){
				//$vodemandatram = new voDemandaTramitacao();
				$vodemandatram->acrescentarMsgComplementarRetornoTela("Registro inserido na fila distribuição '$nmAtributoColunaEntidade'.");
				$retorno[$array[1]] = $vofila;
			}
		}	
		
		return $retorno;
	}
	
	/**
	 * 
	 * @param excecaoGenerica $ex
	 * @param boolean $controlarTRANSACAO
	 * @param string $log
	 */
	function tratarExcecaoTramitacao($ex, $controlarTRANSACAO, $voentidade = null, $log=null){	    
	    if($controlarTRANSACAO){
	        $this->cDb->rollback ();
	    }
	    	    
	    if(!($ex instanceof excecaoGenerica)){
	        $ex = new excecaoGenerica(null, 0, $ex, $voentidade);
	    }	    
	    
	    if(isAtributoValido($log)){
	        $ex->acrescentarMsgExcecao($log);
	    }	    
	    
	    throw $ex;
	}
	
	function getVODocSEIInclusaoBloco(){
	    $vodoc = $this->voDocUploadSEIExpresso;
	    if($vodoc == null){
	        $vodoc = $this->voDocUploadSEI;
	    }	    
	    if($vodoc != null){
	        $retorno = $vodoc;
	    }
	    return  $retorno;
	}
}
