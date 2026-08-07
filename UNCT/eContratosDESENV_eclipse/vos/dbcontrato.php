<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_funcoes . "/contrato/dominioEspeciesContrato.php");
include_once (caminho_vos . "vocontrato.php");
include_once (caminho_vos . "vousuario.php");
include_once (caminho_filtros . "filtroManterContrato.php");

// .................................................................................................................
// Classe select
// cria um combo select html
class dbcontrato extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;
	
	static $FLAG_PRINTAR_LOG_IMPORTACAO = false;
	static $FLAG_PRINTAR_LOG_IMPORTACAO_ERRO = TRUE;
	static $FLAG_PRINTAR_LOG_IMPORTACAO_NUM_LINHA = false;

	static $CD_CONSTANTE_FIM_IMPORTACAO = "FIM";
	static $CD_CONSTANTE_PENDENTE_IMPORTACAO = "PENDENTE";
	static $CD_CONSTANTE_DATA_INVALIDA = "00-00-00";
	
	static $ID_REQ_INICIAR_TAB_CONTRATO= "ID_REQ_INICIAR_TAB_CONTRATO";
	static $ID_REQ_REMOVER_CARACTER_ESPECIAL = "ID_REQ_REMOVER_CARACTER_ESPECIAL";

	static $NM_ARQUIVO_PLANILHA_CONTRATOS= "CONTRATOS C-SAFI  2017- UNCT - ATUAL.xlsx";
	static $NM_ARQUIVO_PLANILHA_CONTRATOS_PROFISCO = "CONTRATOS-PROFISCO.xls";
	static $NM_PLANILHA_CONTRATOS= "Contratos Vigentes";
	static $NM_PLANILHA_CONVENIOS= "ConvÃªnios";

	function consultarFiltroManterContrato($filtro) {
		//$filtro = new filtroManterContrato();
		$ishistorico = $filtro->isHistorico();
		$groupby = array (
					vocontrato::$nmAtrSqContrato
		);
		if($ishistorico){			
			$groupby[] =vocontrato::$nmAtrSqHist;
		}
		$filtro->groupby = $groupby;			
		
		$arrayParamConsulta = array($filtro);
		$retorno = $this->consultarTelaConsulta($arrayParamConsulta);
			
		return $retorno;
		
	}
		
	function consultarTelaConsulta($arrayParamConsulta, $ignorar1=null, $ignorar2=null){
		//static::$FLAG_PRINTAR_SQL = true;
		$comInfoSetorGestao = false;
		$filtro = $arrayParamConsulta[0];
		
		$vo = $filtro->voPrincipal;
		if( $vo == null){
			$vo = new vocontrato();
			$filtro->voPrincipal = $vo;
		}		
		$isHistorico = ("S" == $filtro->cdHistorico);
		$nmTabela = $vo->getNmTabelaEntidade($isHistorico);
		
		$nmTabelaContratoMATER = "TAB_CONTRATO_MATER"; 
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic(false);
		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPessoaGestor = filtroManterContrato::$NM_TAB_PESSOA_GESTOR;
		$nmTabelaPessoaFiscal = filtroManterContrato::$NM_TAB_PESSOA_FISCAL;

		$nmTabelaSetor = voorgao::getNmTabela();
		$nmTabelaSetorPessoaGestor = filtroManterContrato::$NM_TAB_SETORPESSOA_GESTOR;
		$nmTabelaSetorPessoaFiscal = filtroManterContrato::$NM_TAB_SETORPESSOA_FISCAL;		
		
		$arrayCoalesceNmContratada = array(
				"$nmTabelaPessoa." . vopessoa::$nmAtrNome,
				"$nmTabela." . vocontrato::$nmAtrContratadaContrato,
		);
		
		$arrayCoalesce[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio;
		$arrayCoalesce[] = "$nmTabela." . vocontrato::$nmAtrProcessoLicContrato;
		
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				$nmTabelaPessoa . "." . vopessoa::$nmAtrDoc,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInEscopo,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdClassificacao,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoPlContratacaoPNCP,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdPlContratacaoPNCP,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrPlContratacaoPNCP,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContratoPNCP,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInCaracteristicas,
		        
		        "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrCdDispensaArtigo,
		    
				getSQLCOALESCE(array("$nmTabelaContratoInfo.".voProcLicitatorio::$nmAtrCdModalidade, vocontrato::$nmAtrCdModalidadeProcessoLicContrato), voProcLicitatorio::$nmAtrCdModalidade),
				getSQLCOALESCE($arrayCoalesce, vocontrato::$nmAtrProcessoLicContrato),
				getSQLCOALESCE($arrayCoalesceNmContratada, vopessoa::$nmAtrNome),
				getSQLCASEIsNULL("$nmTabelaContratoInfo.".voContratoInfo::$nmAtrCdContrato
						, getVarComoString(constantes::$CD_NAO)
						, getVarComoString(constantes::$CD_SIM)
						, filtroManterContrato::$NmColTemContratoInfo),
				"$nmTabelaContratoMATER.".vocontrato::$nmAtrObjetoContrato . " AS " . filtroManterContrato::$NmColObjetoMATER,
				"$nmTabelaContratoMATER.".vocontrato::$nmAtrDtVigenciaInicialContrato . " AS " . filtroManterContrato::$NmColDtVigenciaInicialMATER,
		);	
				
		if($filtro->inFiltroLAI){
			$arrayColunasRetornadas[] = filtroManterContrato::$NmColNumEmpenhosConcatenado;
			$arrayColunasRetornadas[] = filtroManterContrato::$NmColNumTAPrazo;
			$arrayColunasRetornadas[] = filtroManterContrato::$NmColNumTAValor;
			$arrayColunasRetornadas[] = filtroManterContrato::$NmColNumApostilamentos;
			$arrayColunasRetornadas[] = "$nmTabelaPessoaGestor.".vopessoa::$nmAtrNome . " AS ".filtroManterContrato::$NmColNmGestor;
			$arrayColunasRetornadas[] = "$nmTabelaPessoaFiscal.".vopessoa::$nmAtrNome . " AS ".filtroManterContrato::$NmColNmFiscal;
			
			if($comInfoSetorGestao){
				$arrayColunasRetornadas[] = "$nmTabelaSetorPessoaGestor.".voorgao::$nmAtrDescricao . " AS ".filtroManterContrato::$NmColDsSetorGestor;
				$arrayColunasRetornadas[] = "$nmTabelaSetorPessoaFiscal.".voorgao::$nmAtrDescricao . " AS ".filtroManterContrato::$NmColDsSetorFiscal;
			}
		}		
				
		$inSQLJoinContratoInfo = "LEFT JOIN";
		//$filtro = new filtroManterContrato();
		if($filtro->inSQLJoinContratoInfo != null){
			$inSQLJoinContratoInfo = $filtro->inSQLJoinContratoInfo;			
		}
		 		 
		$queryJoin .= "\n $inSQLJoinContratoInfo " . $nmTabelaContratoInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= " AND $nmTabelaContratoInfo." . vocontrato::$nmAtrInDesativado . "='N'";
		
		/*$queryJoin .= "\n left JOIN " . $nmTabelaLicon;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaLicon . "." . voContratoLicon::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= " AND " . $nmTabelaLicon . "." . voContratoLicon::$nmAtrCdContrato. "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= " AND " . $nmTabelaLicon . "." . voContratoLicon::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= " AND " . $nmTabelaLicon . "." . voContratoLicon::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= " AND " . $nmTabelaLicon . "." . voContratoLicon::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;*/
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoa;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryJoin .= "\n AND $nmTabelaPessoa." . vopessoa::$nmAtrInDesativado . "='N'";
	
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaPessoaGestor ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor;
		$queryJoin .= "\n AND $nmTabelaPessoaGestor." . vopessoa::$nmAtrInDesativado . "='N'";
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaPessoaFiscal ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaFiscal;
		$queryJoin .= "\n AND $nmTabelaPessoaFiscal." . vopessoa::$nmAtrInDesativado . "='N'";
		
		//trazer os dados QUANDO necessarios do contrato mater
		$nmTabelaContrato = vocontrato::getNmTabela();
		$stringAtributosChaveContrato = getSQLStringFormatadaColecaoIN(vocontrato::getAtributosChaveLogica());
		$arrayDadosRetornoContratoMATER[] = vocontrato::$nmAtrObjetoContrato;
		$arrayDadosRetornoContratoMATER[] = vocontrato::$nmAtrDtVigenciaInicialContrato;		
		$stringDadosRetorno = getSQLStringFormatadaColecaoIN($arrayDadosRetornoContratoMATER); 
		$queryJoin .= "\n LEFT JOIN (SELECT $stringAtributosChaveContrato, $stringDadosRetorno FROM $nmTabelaContrato WHERE " 
				. vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER)
				. " AND " . vocontrato::$nmAtrSqEspecieContrato . "=1"
				. " AND " . vocontrato::$nmAtrInDesativado . "='N'"
				. " GROUP BY $stringAtributosChaveContrato) $nmTabelaContratoMATER ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoMATER . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= " AND " . $nmTabelaContratoMATER . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= " AND " . $nmTabelaContratoMATER . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		
		//19.01.2026 
		//ARTIFICIO PARA MELHORAR A PERFORMANCE DA CONSULTA DO MAIOR SQ DE CONTRATO NUMA DATA DE ASSINATURA ESPECIFICA
		$inTrazerUltimoContratoAteADtAssinaturaInformada = $filtro->inTrazerUltimoContratoAteADtAssinaturaInformada;
		if($inTrazerUltimoContratoAteADtAssinaturaInformada){		    
		    //$filtro = new filtroManterContrato();
		    $filtroInternoMaiorSq = $filtro->getSQLFiltroPreenchido(false);
		    $selectMAIOR_sq = "SELECT 
                                contrato.ct_numero,
                                    contrato.ct_exercicio,
                                    contrato.ct_tipo,
                                    contrato.ct_cd_especie,
                                    contrato.ct_sq_especie,
                                    contrato.sq
                            FROM
                                contrato
            ";
		    if(isAtributoValido($filtroInternoMaiorSq)){
		        $selectMAIOR_sq .= " WHERE $filtroInternoMaiorSq ";
		    }
		    $selectMAIOR_sq .= " ORDER BY " . vocontrato::$nmAtrDtAssinaturaContrato . " DESC LIMIT 1";
		    $nmTabMaiorSQ = "TAB_MAIOR_SQ";		    
		    //throw new excecaoGenerica($selectMAIOR_sq);		    
		    $queryJoin .= " JOIN ($selectMAIOR_sq) $nmTabMaiorSQ ON $nmTabMaiorSQ.SQ = $nmTabela.sq";
		}
		
		//$filtro = new filtroManterContrato();
		if($filtro->inFiltroLAI){
			$nmTabContratoDadosComplementares = "NMTAB_DADOS_COMPLEMENTARES_CONTRATO";
			//pega dados complementares. Ex empenhos concatenados
			$queryJoin .= static::getQueryDadosComplementaresControleInterno($nmTabela, $nmTabContratoDadosComplementares);
			
			if($comInfoSetorGestao){
				$nmtabelapessoaorgaogestor = vopessoagestor::getNmTabela(); 
				
				$nmAtribPessoaGestor = voorgao::$nmAtrDescricao;
				$nmAtribCODIGOPessoaGestor = vopessoa::$nmAtrCd;
				$nmAtribCODIGOGestor = voorgao::$nmAtrCd;
				
				$querySelectPessoaGestor = "SELECT $nmtabelapessoaorgaogestor.*, $nmAtribPessoaGestor FROM $nmTabelaPessoa LEFT JOIN $nmtabelapessoaorgaogestor ";
				$querySelectPessoaGestor .= " ON $nmtabelapessoaorgaogestor.$nmAtribCODIGOPessoaGestor = $nmTabelaPessoa.$nmAtribCODIGOPessoaGestor";
				$querySelectPessoaGestor .= " LEFT JOIN $nmTabelaSetor ";
				$querySelectPessoaGestor .= " ON $nmtabelapessoaorgaogestor.$nmAtribCODIGOGestor = $nmTabelaSetor.$nmAtribCODIGOGestor";
				$querySelectPessoaGestor .= "\n WHERE " . vopessoa::$nmAtrInDesativado . "='N'";
				
				$queryJoin .= "\n LEFT JOIN ($querySelectPessoaGestor) $nmTabelaSetorPessoaGestor";
				$queryJoin .= "\n ON ";
				$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=$nmTabelaSetorPessoaGestor.". $nmAtribCODIGOPessoaGestor;
				
				$queryJoin .= "\n LEFT JOIN ($querySelectPessoaGestor) $nmTabelaSetorPessoaFiscal";
				$queryJoin .= "\n ON ";
				$queryJoin .= $nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . "=$nmTabelaSetorPessoaFiscal.". $nmAtribCODIGOPessoaGestor;
			}
				
			//echooAdmin("eh lai");
		}
		
		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
	
	/**
	 * Usado para retornar os dados do contrato que serao usados para a integracao com sistemas externos
	 * @param array$arrayParamConsulta
	 * @return void|string|array
	 */
	function consultarDadosContratoSistemasExternos($arrayParamConsulta){
	    //static::$FLAG_PRINTAR_SQL = true;
	    $filtro = $arrayParamConsulta[0];
	    
	    $vo = $filtro->voPrincipal;
	    if( $vo == null){
	        $vo = new vocontrato();
	        $filtro->voPrincipal = $vo;
	    }
	    $isHistorico = ("S" == $filtro->cdHistorico);
	    $nmTabela = $vo->getNmTabelaEntidade($isHistorico);
	    
	    $nmTabDocPL = "TAB_FIM_DOCUMENTOPL";
	    
	    $nmTabelaContratoMATER = "TAB_CONTRATO_MATER";
	    $nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic(false);
	    $nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
	    $nmTabelaOrgaoGestor = vogestor::getNmTabelaStatic ( false );
	    $nmTabARP = voARP::getNmTabela();
	    $nmTabPL = voProcLicitatorio::getNmTabela();
	    
	    $nmTabelaPessoaGestor = filtroManterContrato::$NM_TAB_PESSOA_GESTOR;
	    $nmTabelaPessoaFiscal = filtroManterContrato::$NM_TAB_PESSOA_FISCAL;
	    $nmTabDemandaContratoATUAL = "TAB_DEMANDA_TERMO";
	    	    
	    $arrayCoalesceNmContratada = array(
	            "$nmTabelaPessoa." . vopessoa::$nmAtrNome,
	            "$nmTabela." . vocontrato::$nmAtrContratadaContrato,
	    );
	    
	    $arrayCoalesce[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio;
	    $arrayCoalesce[] = "$nmTabela." . vocontrato::$nmAtrProcessoLicContrato;
	    
	    $arrayColunasRetornadas = array (
	            $nmTabela . ".*",
	            $nmTabelaPessoa . "." . vopessoa::$nmAtrDoc,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInEscopo,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInPendencias,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdClassificacao,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdClasseObjeto,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdPlContratacaoRemessaTCE,
	            
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoPlContratacaoPNCP,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdPlContratacaoPNCP,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrPlContratacaoPNCP,
	            
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrContratoPNCP,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContratoPNCP,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContratoPNCP,
	            
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrContratoPEIntegrado,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInCaracteristicas,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdPLOrgaoSetor,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdModalidadePLTCE,
	            "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdRegramentoPL,
	            "$nmTabelaContratoInfo.".voARP::$nmAtrCd,
	            "$nmTabelaContratoInfo.".voARP::$nmAtrAno,
	            "$nmTabelaContratoInfo.".voARP::$nmAtrCdOrgaoGestor,
	            "$nmTabelaContratoInfo.".voContratoInfo::$nmAtrDhUltAlteracao . " AS " . voContratoInfo::getNmAtributoSQLDHUltimaAlteracaoEntidade(),
	            
	            getSQLCOALESCE($arrayCoalesce, vocontrato::$nmAtrProcessoLicContrato),
	            
	            getSQLCOALESCE($arrayCoalesceNmContratada, vopessoa::$nmAtrNome),
	            getSQLCASEIsNULL("$nmTabelaContratoInfo.".voContratoInfo::$nmAtrCdContrato
	                    , getVarComoString(constantes::$CD_NAO)
	                    , getVarComoString(constantes::$CD_SIM)
	                    , filtroManterContrato::$NmColTemContratoInfo),
	            "$nmTabelaContratoMATER.".vocontrato::$nmAtrObjetoContrato . " AS " . filtroManterContrato::$NmColObjetoMATER,
	            "$nmTabelaContratoMATER.".vocontrato::$nmAtrDtVigenciaInicialContrato . " AS " . filtroManterContrato::$NmColDtVigenciaInicialMATER,
	            
	            voARP::$nmAtrInCaracteristicas,
	            voARP::$nmAtrDtVigenciaFim,
	            voARP::$nmAtrDtVigenciaInicio,
	            voARP::$nmAtrIdARP_PNCP,
	            
	            "$nmTabelaOrgaoGestor." . vogestor::$nmAtrCd,
	            vogestor::$nmAtrNumDoc,
	            
	            "$nmTabDocPL." . voDocumento::$nmAtrAno . " AS " . filtroManterContrato::$NmColAnoDocPL,
	            "$nmTabDocPL." . voDocumento::$nmAtrCdSetor . " AS " . filtroManterContrato::$NmColCdSetorDocPL,
	            "$nmTabDocPL." . voDocumento::$nmAtrTp . " AS " . filtroManterContrato::$NmColTPDocPL,
	            "$nmTabDocPL." . voDocumento::$nmAtrSq . " AS " . filtroManterContrato::$NmColSQDocPL,
	            "$nmTabDocPL." . voDocumento::$nmAtrLink . " AS " . filtroManterContrato::$NmColLinkDocPL,	            
	            
	    );	   	
	    
	    $arrayCoalesce = array("$nmTabPL.".voProcLicitatorio::$nmAtrCdModalidade
	            ,"$nmTabelaContratoInfo.".voProcLicitatorio::$nmAtrCdModalidade
	            , vocontrato::$nmAtrCdModalidadeProcessoLicContrato);	    
	    //DADOS PL MODALIDADE        
	    $arrayColunasRetornadas[] = getSQLCOALESCE($arrayCoalesce, voProcLicitatorio::$nmAtrCdModalidade);
	    $arrayColunasRetornadas[] = voProcLicitatorio::$nmAtrIdFundamentoLegal;
	    $arrayColunasRetornadas[] = voProcLicitatorio::$nmAtrIdModalidadePNCP;
	    $arrayColunasRetornadas[] = voProcLicitatorio::$nmAtrIdCriterioJulgamentoPNCP;
	    $arrayColunasRetornadas[] = voProcLicitatorio::$nmAtrDtAbertura;
	    $arrayColunasRetornadas[] = voProcLicitatorio::$nmAtrDhEncerramento;
	    
        $arrayColunasRetornadas[] = "$nmTabelaContratoInfo." . voARP::$nmAtrCdOrgaoGestor;
        $arrayColunasRetornadas[] = "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrCd;
        $arrayColunasRetornadas[] = "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrAno;
        $arrayColunasRetornadas[] = "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrNumModalidade;
        $arraycoalesceDocFiscal = array("$nmTabelaPessoaFiscal." . vopessoa::$nmAtrDoc, "$nmTabelaPessoaGestor." . vopessoa::$nmAtrDoc);
        $arrayColunasRetornadas[] = getSQLCOALESCE($arraycoalesceDocFiscal,filtroManterContratoInfo::$NmColDocFiscal);
        
        $arrayColunasRetornadas[] = "$nmTabDemandaContratoATUAL.".voDemandaTramDoc::$nmAtrAnoDemanda;
        $arrayColunasRetornadas[] = "$nmTabDemandaContratoATUAL.". voDemandaTramDoc::$nmAtrCdDemanda;                
        $arrayColunasRetornadas[] = voDemanda::$nmAtrInCaracteristicas;
        $arrayColunasRetornadas[] = voDemanda::$nmAtrCdPessoaRespUNCT;
        $arrayColunasRetornadas[] = voDemanda::$nmAtrCdPessoaRespApoio;
        
        $nmtabeladoctram = voDemandaTramDoc::getNmTabela();
        $nmtabeladoc = voDocumento::getNmTabela();
        $arrayColunasDoc = voDocumento::getAtributosChavePrimariaComNomeTabela($nmtabeladoc);
        $arrayColunasDoc[] = "$nmtabeladoc.".voDocumento::$nmAtrLink;
        $arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayColunasDoc);
        
        $arrayDadosRetornoContratoMATER[] = vocontrato::$nmAtrIdRemessaTCE;
        $arrayColunasRetornadas[] = "$nmTabelaContratoMATER." . vocontrato::$nmAtrIdRemessaTCE . " AS " . filtroManterContrato::$NmColIdRemessaTCEMater;       
	    	    
	    $inSQLJoinContratoInfo = "LEFT JOIN";
	    //$filtro = new filtroManterContrato();
	    if($filtro->inSQLJoinContratoInfo != null){
	        $inSQLJoinContratoInfo = $filtro->inSQLJoinContratoInfo;
	    }
	    
	    $queryJoin .= "\n $inSQLJoinContratoInfo " . $nmTabelaContratoInfo;
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
	    $queryJoin .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
	    $queryJoin .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
	    $queryJoin .= " AND $nmTabelaContratoInfo." . vocontrato::$nmAtrInDesativado . "='N'";	   	    
	    	    
	    $queryJoin .= "\n LEFT JOIN " . $nmTabPL;
	    $queryJoin .= "\n ON ";
	    $queryJoin .= "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrAno . "=$nmTabPL." . voProcLicitatorio::$nmAtrAno;
	    $queryJoin .= " AND " . "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrCd . "=$nmTabPL." . voProcLicitatorio::$nmAtrCd;
	    $queryJoin .= " AND " . "$nmTabelaContratoInfo." . voProcLicitatorio::$nmAtrCdCPL . "=$nmTabPL." . voProcLicitatorio::$nmAtrCdCPL;
	    $queryJoin .= " AND $nmTabPL." . voProcLicitatorio::$nmAtrInDesativado . "='N'";
	    
	    $queryJoin .= "\n LEFT JOIN " . $nmTabARP;
	    $queryJoin .= "\n ON ";
	    $queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrAno . "=$nmTabARP." . voARP::$nmAtrAno;
	    $queryJoin .= " AND " . "$nmTabelaContratoInfo." . voARP::$nmAtrCd . "=$nmTabARP." . voARP::$nmAtrCd;
	    $queryJoin .= " AND " . "$nmTabelaContratoInfo." . voARP::$nmAtrCdOrgaoGestor . "=$nmTabARP." . voARP::$nmAtrCdOrgaoGestor;
	    $queryJoin .= " AND $nmTabARP." . voARP::$nmAtrInDesativado . "='N'";
	    
	    $queryJoin .= "\n LEFT JOIN " . $nmTabelaOrgaoGestor;
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabelaOrgaoGestor . "." . vogestor::$nmAtrCd . "=" . $nmTabARP . "." . voARP::$nmAtrCdOrgaoGestor;
	    
	    $queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoa;
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . vocontrato::$nmAtrCdPessoaContratada;
	    $queryJoin .= "\n AND $nmTabelaPessoa." . vopessoa::$nmAtrInDesativado . "='N'";
	    
	    $queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaPessoaGestor ";
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor;
	    $queryJoin .= "\n AND $nmTabelaPessoaGestor." . vopessoa::$nmAtrInDesativado . "='N'";
	    
	    $queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaPessoaFiscal ";
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaFiscal;
	    $queryJoin .= "\n AND $nmTabelaPessoaFiscal." . vopessoa::$nmAtrInDesativado . "='N'";	    
	    
	    //PEGA A TRAMITACAO MAXIMA COM DOC CONTRATO
	    $nmtabelatramitacao = voDemandaTramitacao::getNmTabela();
	    $queryExistsDocTRam = "SELECT 'X' FROM $nmtabeladoctram ";
	    $queryExistsDocTRam .= " WHERE $nmtabeladoctram." . voDemandaTramDoc::$nmAtrAnoDemanda . "=$nmtabelatramitacao." . voDemandaTramitacao::$nmAtrAno;
	    $queryExistsDocTRam .= " AND $nmtabeladoctram." . voDemandaTramDoc::$nmAtrCdDemanda . "=$nmtabelatramitacao." . voDemandaTramitacao::$nmAtrCd;	    
	    $queryExistsDocTRam .= " AND $nmtabeladoctram." . voDemandaTramDoc::$nmAtrSqDemandaTram . "=$nmtabelatramitacao." . voDemandaTramitacao::$nmAtrSq;
	    $queryExistsDocTRam .= " AND " . voDemandaTramDoc::$nmAtrTpDoc . "=" . getVarComoString($filtro->tpDocDemanda);
	    
	    $filtroDemandaTramComplementar = " EXISTS ($queryExistsDocTRam)"; 
	    $queryJoin .= dbContratoInfo::getJoinTabelaContratoJoinDemandaSEI($nmTabDemandaContratoATUAL, true, false
	       	            , array(false, $filtroDemandaTramComplementar, true));
	    
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrAnoContrato . "=$nmTabela." . vocontrato::$nmAtrAnoContrato;
	    $queryJoin .= "\n AND ";
	    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrTipoContrato . "=$nmTabela." . vocontrato::$nmAtrTipoContrato;
	    $queryJoin .= "\n AND ";
	    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrCdContrato . "=$nmTabela." . vocontrato::$nmAtrCdContrato;
	    $queryJoin .= "\n AND ";
	    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrCdEspecieContrato;
	    $queryJoin .= "\n AND ";
	    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=$nmTabela." . vocontrato::$nmAtrSqEspecieContrato;	    
	    //E AGORA FAZ JOIN COM A DEMANDATRAM COM O VODOCTRAM
	    $nmAtributoMaxSqTramitacao = filtroConsultarContratoConsolidacao::$NmColSqDemandaTramitacao;
	    $queryJoin .= "\n LEFT JOIN $nmtabeladoctram ";
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrAnoDemanda . "=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrAnoDemanda;
	    $queryJoin .= "\n AND $nmTabDemandaContratoATUAL." . voDemandaContrato::$nmAtrCdDemanda . "=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrCdDemanda;
	    //ULTIMA ALTERACAO PRA IMPEDIR O DISTINCT
	    $queryJoin .= "\n AND $nmTabDemandaContratoATUAL." . "$nmAtributoMaxSqTramitacao=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrSqDemandaTram;
	    $queryJoin .= "\n AND " . voDemandaTramDoc::$nmAtrTpDoc ."=". getVarComoString($filtro->tpDocDemanda);
	    
	    $queryJoin .= "\n LEFT JOIN $nmtabeladoc ";
	    $queryJoin .= "\n ON ";
	    $queryJoin .= $nmtabeladoc . "." . voDocumento::$nmAtrAno . "=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrAnoDoc;
	    $queryJoin .= "\n AND $nmtabeladoc." . voDocumento::$nmAtrCdSetor . "=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrCdSetorDoc;
	    $queryJoin .= "\n AND $nmtabeladoc." . voDocumento::$nmAtrTp . "=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrTpDoc;
	    $queryJoin .= "\n AND $nmtabeladoc." . voDocumento::$nmAtrSq . "=$nmtabeladoctram." . voDemandaTramDoc::$nmAtrSqDoc;
	    
	    $queryJoin .= "\n " . dbDocumentoPL::getSQLJoinTabDocumentoPL($nmTabelaContratoInfo, $nmTabDocPL);
	    
	    //trazer os dados QUANDO necessarios do contrato mater
	    $nmTabelaContrato = vocontrato::getNmTabela();
	    $stringAtributosChaveContrato = getSQLStringFormatadaColecaoIN(vocontrato::getAtributosChaveLogica());
	    $arrayDadosRetornoContratoMATER[] = vocontrato::$nmAtrObjetoContrato;
	    $arrayDadosRetornoContratoMATER[] = vocontrato::$nmAtrDtVigenciaInicialContrato;
	    $stringDadosRetorno = getSQLStringFormatadaColecaoIN($arrayDadosRetornoContratoMATER);
	    $queryJoin .= "\n LEFT JOIN (SELECT $stringAtributosChaveContrato, $stringDadosRetorno FROM $nmTabelaContrato WHERE "
	    . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER)
	    . " AND " . vocontrato::$nmAtrSqEspecieContrato . "=1"
	            . " AND " . vocontrato::$nmAtrInDesativado . "='N'"
	                    . " GROUP BY $stringAtributosChaveContrato) $nmTabelaContratoMATER ";
	                    $queryJoin .= "\n ON ";
	                    $queryJoin .= $nmTabelaContratoMATER . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
	                    $queryJoin .= " AND " . $nmTabelaContratoMATER . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
	                    $queryJoin .= " AND " . $nmTabelaContratoMATER . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
	                    	                    
        return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}

	/**
	 * @deprecated analisar a possibilidade de remover esse metodo, considerando que o metodo mais utilizado eh o consultarContratoPorChave
	 * @param string $vo
	 * @param string $isHistorico
	 * @return string|string
	 */
	function consultarPorChaveTela($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
		$nmTabelaProcLic = voProcLicitatorio::getNmTabelaStatic ( false );
		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPregoeiro = "NM_TAB_PREGOEIRO";
		
		$nmTabelaPessoaGestor = filtroManterContratoInfo::$NmTabelaPessoaGestor;
		$nmTabelaPessoaFiscal = filtroManterContratoInfo::$NmTabelaPessoaFiscal;		

		//USADO NA TELA DE INCLUSAO CONTRATO-LICON		
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				"$nmTabelaPessoa." . vopessoa::$nmAtrDoc,
				"$nmTabelaProcLic.".voProcLicitatorio::$nmAtrCdCPL,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInEscopo,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio,
				"$nmTabelaPregoeiro." . vopessoa::$nmAtrNome . " AS " . voProcLicitatorio::$NmColNomePregoeiro,
				"TAB2." . vousuario::$nmAtrName . " AS " . voentidade::$nmAtrNmUsuarioUltAlteracao,
				
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . " AS " . voContratoInfo::$nmAtrCdPessoaGestor,
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrNome . " AS " . filtroManterContratoInfo::$NmColNomeGestor,
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrDoc . " AS " . filtroManterContratoInfo::$NmColDocGestor,
				
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . " AS " . voContratoInfo::$nmAtrCdPessoaFiscal,
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrNome . " AS " . filtroManterContratoInfo::$NmColNomeFiscal,
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrDoc . " AS " . filtroManterContratoInfo::$NmColDocFiscal,
				
		);

		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= " AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
							
		$queryJoin .= dbContratoInfo::getJoinTabelaPessoaGestao($nmTabelaContratoInfo, $nmTabelaPessoaGestor, voContratoInfo::$nmAtrCdPessoaGestor);
		$queryJoin .= dbContratoInfo::getJoinTabelaPessoaGestao($nmTabelaContratoInfo, $nmTabelaPessoaFiscal, voContratoInfo::$nmAtrCdPessoaFiscal);		

		$queryJoin .= "\n LEFT JOIN " . $nmTabelaProcLic;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrAnoProcessoLicContrato . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdProcessoLicContrato . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdModalidadeProcessoLicContrato . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdModalidade;
		/*$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdcpl . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdCPL;*/
		//isto porque nas adesoes a ATA, os PlÂ´s sao de outros orgaos
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrProcessoLicContrato . " LIKE '%SEFAZ%' ";		
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa " ;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . vocontrato::$nmAtrCdPessoaContratada;

		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaPregoeiro" ;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPregoeiro . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaProcLic . "." . voProcLicitatorio::$nmAtrCdPregoeiro;
		
		$queryJoin .= "\n LEFT JOIN " . vousuario::$nmEntidade;
		$queryJoin .= "\n TAB1 ON ";
		$queryJoin .= "TAB1." . vousuario::$nmAtrID . "=$nmTabela." . vocontrato::$nmAtrCdUsuarioInclusao;
		$queryJoin .= "\n LEFT JOIN " . vousuario::$nmEntidade;
		$queryJoin .= "\n TAB2 ON ";
		$queryJoin .= "TAB2." . vousuario::$nmAtrID . "=$nmTabela." . vocontrato::$nmAtrCdUsuarioUltAlteracao;
			
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}
	
	/**
	 * MARRETA INCLUINDO DISTINCT !!!
	 * @param string $voContrato
	 * @param string $isHistorico
	 * @return string[]|string[]
	 */
	function consultarContratoPorChave($voContrato, $isHistorico) {
		//static::$FLAG_PRINTAR_SQL = true;
		$nmTabela = vocontrato::getNmTabelaStatic ( $isHistorico );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
		$nmTabelaContratoLicon = voContratoLicon::getNmTabelaStatic ( false );
		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPessoaGestor = "NM_TAB_GESTOR";
		$nmTabelaContratoMater = "NM_TAB_CONTRATO_MATER";
		
		$nmTabContratoLiconSqMAX = "TAB_MAX_LICON_CONTRATO";
		
		$arrayCoalesceResponsavel = array(
				"$nmTabelaPessoaGestor.". vopessoa::$nmAtrNome,
				"$nmTabela." . vocontrato::$nmAtrGestorPessoaContrato
		);
		
		$arrayCoalesceDTBaseReajuste[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtBaseReajuste;
		$arrayCoalesceDTBaseReajuste[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta;		
		
		$arrayColunasRetornadas = array("$nmTabela.*",
			"$nmTabelaPessoa." . vopessoa::$nmAtrDoc,
			"$nmTabelaPessoa." . vopessoa::$nmAtrInCaracteristicas,
			"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta,
			getSQLCOALESCE($arrayCoalesceDTBaseReajuste, voContratoInfo::$nmAtrDtBaseReajuste),
			"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInEscopo,
		    "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInCaracteristicas,
			"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInVariosItens,
			"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio,
		    "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInPrazoProrrogacao,
		    "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdRegramentoPL,
			"$nmTabelaContratoMater." . vocontrato::$nmAtrDtVigenciaInicialContrato . " AS " . vocontrato::$NmColDtInicioVigenciaMater,
		    "$nmTabelaContratoMater." . vocontrato::$nmAtrIdRemessaTCE . " AS " . filtroManterContrato::$NmColIdRemessaTCEMater,
			getSQLCOALESCE($arrayCoalesceResponsavel, vocontrato::$nmAtrGestorPessoaContrato),
			"$nmTabelaContratoLicon." . voContratoLicon::$nmAtrSituacao,
			"TAB1." . vousuario::$nmAtrName . " AS " . voentidade::$nmAtrNmUsuarioInclusao,
			"TAB2." . vousuario::$nmAtrName . " AS " . voentidade::$nmAtrNmUsuarioUltAlteracao,
		);

		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa $nmTabelaPessoaGestor " ;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPessoaGestor." . vopessoa::$nmAtrInDesativado . "='N'";
		
		$groupbyinterno = $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrAnoContrato
		. "," . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdContrato
		. "," . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrTipoContrato
		. "," . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdEspecieContrato
		. "," . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrSqEspecieContrato
		;

		//a query abaixo eh p pegar a ultima situacao incluida em contratolicon que definirah se o contrato foi incluido no licon
		$nmTabContratoInterna = $nmTabelaContratoLicon;
		$queryJoin .= "\n left JOIN ";

		$queryJoin .= " (SELECT " . voContratoLicon::$nmAtrAnoDemanda . "," . voContratoLicon::$nmAtrCdDemanda . ", $groupbyinterno, MAX($nmTabContratoInterna." . voContratoLicon::$nmAtrDhInclusao . ") FROM " . $nmTabContratoInterna;
		$queryJoin .= " INNER JOIN $nmTabela ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoInterna . "." . voContratoLicon::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoInterna . "." . voContratoLicon::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoInterna . "." . voContratoLicon::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabContratoInterna . "." . voContratoLicon::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabContratoInterna . "." . voContratoLicon::$nmAtrSqEspecieContrato;
		$queryJoin .= " WHERE " . voContratoLicon::$nmAtrSituacao . " IN (" . getSQLStringFormatadaColecaoIN(array_keys(dominioSituacaoContratoLicon::getColecaoIncluidoSucesso()), false) . ")";
		$queryJoin .= " AND " . $voContrato->getValoresWhereSQLChave ( $isHistorico );
		$queryJoin .= " GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabContratoLiconSqMAX;

		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoLiconSqMAX . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoLiconSqMAX . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoLiconSqMAX . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato. "=" . $nmTabContratoLiconSqMAX . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabContratoLiconSqMAX . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrInDesativado . "='N' ";		
			
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoLicon;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdContrato . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrAnoContrato . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrTipoContrato . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdEspecieContrato . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrSqEspecieContrato . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrSqEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrAnoDemanda . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrAnoDemanda;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdDemanda . "=" . $nmTabContratoLiconSqMAX . "." . voContratoLicon::$nmAtrCdDemanda;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContratoLicon." . voContratoLicon::$nmAtrInDesativado . "='N'";
		
		//$queryJoin .= "\n LEFT JOIN $nmTabela $nmTabelaContratoMater ";
		$queryJoin .= "\n LEFT JOIN " . vocontrato::getNmTabela() . " $nmTabelaContratoMater ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoMater . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoMater . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoMater . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoMater . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoMater . "." . vocontrato::$nmAtrInDesativado . "='N' ";
		//para o caso de o historico fazer join somente com o historico consultado, se passado como parametro
		//$voContrato = new vocontrato();
		/*if($voContrato->sqHist != null){
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaContratoMater . "." . vocontrato::$nmAtrSqHist . "=" . $voContrato->sqHist;				
		}*/
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa " ;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryJoin .= " AND $nmTabelaPessoa." . vopessoa::$nmAtrInDesativado . "='N'";

		$queryJoin .= "\n LEFT JOIN " . vousuario::$nmEntidade;
		$queryJoin .= "\n TAB1 ON ";
		$queryJoin .= "TAB1." . vousuario::$nmAtrID . "=$nmTabela." . vocontrato::$nmAtrCdUsuarioInclusao;
		$queryJoin .= "\n LEFT JOIN " . vousuario::$nmEntidade;
		$queryJoin .= "\n TAB2 ON ";
		$queryJoin .= "TAB2." . vousuario::$nmAtrID . "=$nmTabela." . vocontrato::$nmAtrCdUsuarioUltAlteracao;

		$registro = $this->consultarPorChaveMontandoQuery ( $voContrato, $arrayColunasRetornadas, $queryJoin, $isHistorico, true, null, false );
		
		return array($registro);
	}

	function consultarContratoMovimentacoes($voContrato, $isHistorico=false) {
		$pArray = array($voContrato, $isHistorico);
		return $this->consultarContratoMovimentacoesArray($pArray);
		
	}
	function consultarContratoMovimentacoesArray($pArray) {
		//static::$FLAG_PRINTAR_SQL=true;
		$voContrato = $pArray[0];
		$isHistorico=$pArray[1];
		$cdEspecie =$pArray[2];
		$dtVigencia =$pArray[3];
		
		$nmTabela = $voContrato->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( $isHistorico );
		$nmTramitacaoDemanda = voDemandaTramitacao::getNmTabela();
		//$nmTabDemanda = filtroManterContrato::$NM_TAB_DEMANDA_CONTRATO;
		
		$arraycoalesceDtBase[] = voContratoInfo::$nmAtrDtBaseReajuste;
		$arraycoalesceDtBase[] = voContratoInfo::$nmAtrDtProposta;
		
		$nmTabDemandaContratoATUAL = filtroConsultarContratoConsolidacao::$NmTabDemandaContratoATUAL;
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta,
				getSQLCOALESCE($arraycoalesceDtBase, voContratoInfo::$nmAtrDtBaseReajuste),
				voDemandaContrato::$nmAtrAnoDemanda,
				voDemandaContrato::$nmAtrCdDemanda,
		        voDemanda::$nmAtrSituacao,
		);
		$arrayColunasRetornadas[] =  filtroConsultarContratoConsolidacao::$NmColSEIDemTramitacao;

		$queryJoin = "\n LEFT JOIN " . $nmTabelaContratoInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInDesativado . "='N'";
		
		//$selectJoinDemandaSEI = dbContratoInfo::getJoinTabelaContratoJoinDemandaSEI($nmTabDemandaContratoATUAL, true, false);
		$selectJoinDemandaSEI = dbContratoInfo::getJoinTabelaContratoJoinDemandaSEI($nmTabDemandaContratoATUAL);
		
		$queryJoin .= $selectJoinDemandaSEI;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemanda::$nmAtrInDesativado . "='N'";
		
		$nmAtributosWhere = array (
				"$nmTabela.".vocontrato::$nmAtrAnoContrato => $voContrato->anoContrato,
				"$nmTabela.".vocontrato::$nmAtrCdContrato => $voContrato->cdContrato,
				"$nmTabela.".vocontrato::$nmAtrTipoContrato => "'$voContrato->tipo'",
				"$nmTabela.".vocontrato::$nmAtrInDesativado => "'N'",
		);
		
		if(isAtributoValido($cdEspecie)){
			$nmAtributosWhere["$nmTabela.".vocontrato::$nmAtrCdEspecieContrato] = "'$cdEspecie'";
		}
		
		if (isAtributoValido($dtVigencia)){
			$pChaveTuplaComparacaoSemSequencial = array(
					vocontrato::$nmAtrCdContrato
					,vocontrato::$nmAtrAnoContrato
					, vocontrato::$nmAtrTipoContrato);
				
			$nmColDtFimVigencia = vocontrato::$nmAtrDtVigenciaFinalContrato;
			$pArrayParam = array(
					$nmTabela,
					vocontrato::$nmAtrSqContrato,
					$pChaveTuplaComparacaoSemSequencial,
					$pChaveTuplaComparacaoSemSequencial,
					$dtVigencia,
					vocontrato::$nmAtrDtVigenciaInicialContrato,
					$nmColDtFimVigencia,
					true					
			);						
			$sqlFiltroVigenciaPorData = getSQLDataVigenteArrayParam($pArrayParam);
			$sqlFiltroVigenciaPorData = " AND $sqlFiltroVigenciaPorData";
		}
		
		//tem que verificar se a situacao da demanda eh nula praqueles termos sem demanda		
		//em 2026.06.18 retirou o filtro abaixo
		//$filtroDemanda = voDemanda::$nmAtrSituacao. " IS NULL";
		//$filtroDemanda .= " OR " . voDemanda::$nmAtrSituacao. "<>" . dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
		
		$queryWhere = "\n WHERE " . voentidade::getValoresWhereSQL ( $voContrato, $nmAtributosWhere );
		//$queryWhere .= " AND ($filtroDemanda)"; 
		$queryWhere .= $sqlFiltroVigenciaPorData;

		//garante que nao vai trazer demandas desativadas
		//traz apenas as demandas MAXIMAS ativadas, ou, nao havendo demanda, traz mesmo assim o contrato cuja cd_demanda seja nula (pq nao ha demanda)
		/*$nmAtrInDemandaAtivada = "$nmTabDemanda." . voDemanda::$nmAtrInDesativado; 
		$queryWhere .= " AND ($nmAtrInDemandaAtivada='N' OR $nmTabDemandaContrato.". voDemanda::$nmAtrAno ." IS NULL)";*/ 
				
		$orderby = "\n GROUP BY " . vocontrato::$nmAtrSqContrato;
		$orderby .= "\n ORDER BY " . vocontrato::$nmAtrDtAssinaturaContrato . " " . constantes::$CD_ORDEM_CRESCENTE 
			. ",". vocontrato::$nmAtrCdEspecieContrato . " " . constantes::$CD_ORDEM_CRESCENTE
			. ",". vocontrato::$nmAtrSqEspecieContrato . " " . constantes::$CD_ORDEM_CRESCENTE;

		$colecao = $this->consultarMontandoQuery($voContrato, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, false, $orderby);
		return $colecao;
	}
	
	/**
	 * usado pra consultar informacoes do contrato incluindo informacoes de contrato_licon
	 * @param string $vo
	 * @param string $isHistorico
	 * @return string|string
	 */
	function consultarContratoComLicon($vo, $isHistorico, $isConsultaPorChave=true) {
	    //static::$FLAG_PRINTAR_SQL = true;
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
		$nmTabelaContratoLicon = voContratoLicon::getNmTabelaStatic ( false );
		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
		$nmTabContratoDoc ="TAB_CONTRATO_DOC";
		
		$arrayAtributosContratada = array(
				vopessoa::$nmAtrNome,
				"$nmTabela.".vocontrato::$nmAtrContratadaContrato
		);
	
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInEscopo,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInPrazoProrrogacao,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInCaracteristicas,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdRegramentoPL,
				"$nmTabelaContratoLicon." . voContratoLicon::$nmAtrAnoDemanda, //usado para saber se ha contrato_licon relacionado
				"$nmTabelaContratoLicon." . voContratoLicon::$nmAtrCdDemanda,
				"$nmTabelaContratoLicon." . voContratoLicon::$nmAtrSituacao,

				getSQLCOALESCE($arrayAtributosContratada, vocontrato::$nmAtrContratadaContrato),
		        
		        voDocumento::$nmAtrAno,
		        voDocumento::$nmAtrCdSetor,
		        voDocumento::$nmAtrTp,
		        voDocumento::$nmAtrLink,
		        filtroManterContrato::$NmColSQDoc 
		);
		
		$queryJoin .= "\n left JOIN " . $nmTabelaContratoLicon;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrAnoContrato;
		$queryJoin .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdContrato;
		$queryJoin .= " AND " . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrTipoContrato;
		$queryJoin .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrCdEspecieContrato;
		$queryJoin .= " AND " . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoLicon . "." . voContratoLicon::$nmAtrSqEspecieContrato;
		$queryJoin .= " AND $nmTabelaContratoLicon." . voContratoLicon::$nmAtrInDesativado . "='N'";
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= " AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoa;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoa . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryJoin .= " AND $nmTabelaPessoa." . vopessoa::$nmAtrInDesativado . "='N'";
				
		
		$sqlJoinContratoDocumento = dbDocumento::getSQLTabelaDocumentoContrato($nmTabela, $nmTabContratoDoc);
		$queryJoin .= "\n LEFT JOIN " . $sqlJoinContratoDocumento;		    
				
				
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico , $isConsultaPorChave);
	}
	
	private static function getSQLTabelaContratoDemanda(){
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabela();
		$nmTabelaDemanda = voDemanda::getNmTabela();
		
		$queryJoin .= "SELECT $nmTabelaDemandaContrato.* FROM $nmTabelaDemandaContrato";
		$queryJoin .= "\n INNER JOIN $nmTabelaDemanda ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND " . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
		$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrInDesativado . "='N'";
		//ignora as demandas que foram arquivadas, posto que nao concluidas
		$queryJoin .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrSituacao . " <> " . dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
		
		/*$queryJoin .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;*/
		 
		return $queryJoin;		
	}
	
	/**
	 * consulta o numero do prox contrato mater
	 * @param string $vo
	 * @param string $isHistorico
	 * @param string $isConsultaPorChave
	 * @return string|string
	 */
	function consultarProxSequencialTermoContrato($vo, $nmColunaSq) {
		//$vo = new vocontrato();
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
	
		$ano = $vo->anoContrato;
		$tipo = $vo->tipo;
		$cd = $vo->cdContrato;
		$cdEspecie = $vo->cdEspecie;
		if($ano == null || $tipo == null){
			throw new excecaoGenerica("O ano e tipo do contrato devem ser informados.");
		}
		$voDemandaContrato = new voDemandaContrato();
		$voDemandaContrato->voContrato = $vo;
		
		$arrayColunasRetornadas = array (
				vocontrato::$nmAtrAnoContrato => $ano,
				vocontrato::$nmAtrTipoContrato => getVarComoString($tipo),
		);
		
		if(isAtributoValido($cd)){
			$arrayColunasRetornadas[vocontrato::$nmAtrCdContrato] = $cd;			
		}
		if(isAtributoValido($cdEspecie)){
			$arrayColunasRetornadas[vocontrato::$nmAtrCdEspecieContrato] = getVarComoString($cdEspecie);
		}
		
		/*$nmInDesativadoContrato = "$nmTabela." . voentidade::$nmAtrInDesativado;
		$nmInDesativadoDemandaContrato = "$nmTabelaDemandaContrato." . voentidade::$nmAtrInDesativado;*/
		
		$sqlContratoDemanda = static::getSQLTabelaContratoDemanda();
		$sqlContratoDemanda = "($sqlContratoDemanda) TAB_TEMP ";
		
		$query = " SELECT COALESCE(MAX($nmColunaSq),0)+1 AS " . $nmColunaSq . " FROM (";		
		$query .= $this->getSQLSequencialPorTabela ( $nmColunaSq, $vo, false, $arrayColunasRetornadas);
		$query .= " UNION ALL ";
		//$query .= $this->getSQLSequencialPorTabela ( $nmColunaSq, $voDemandaContrato, false, $arrayColunasRetornadas);
		$query .= $this->getSQLSequencialPorTabela ( $nmColunaSq, $voDemandaContrato, false, $arrayColunasRetornadas, $sqlContratoDemanda);
		$query .= ") TAB ";
		$query .= " WHERE $nmColunaSq <> " . constantes::$SQ_TERMO_URGENTE_A_VERIFICAR;
		
		//echo $query;
		
		$colecao = $this->consultarEntidade($query, false);
		return $colecao[0][$nmColunaSq];
	}
			
	/**
	 * 
	 * @param vocontrato $vo
	 */
	function validarObjeto($vo){
		//$vo = new vocontrato();
	    $caracteristicas = $vo->inCaracteristicas;
	    $isReajuste = $vo->temAtributo(dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE, $caracteristicas);
	    $isProrrog = $vo->temAtributo(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $caracteristicas);
		$objeto = $vo->objeto;		
		$objeto = ltrim($objeto);
		$vo->objeto = $objeto;
		
		$array = explode(" ", $objeto);
		$strInicio = $array[0];
		$strValidar = "constitui*constitue";
		if(existeStr1NaStr2ComSeparador($strInicio, $strValidar, false)){
			throw new excecaoAtributoInvalido("Verifique o início do campo 'objeto' do termo. Exclua palavras tais como '$strValidar'");
		}
		
		if(existeStr1NaStr2("xxx", mb_strtolower($objeto))){
		    throw new excecaoAtributoInvalido("Trecho 'xxx' não permitido para o objeto do termo.");
		}
		
		$arraystrValidar = array("reajus", "reequi", "revi");
		if($isReajuste && !existePeloMenosUmItemNoArrayOuString($arraystrValidar, $objeto, false)){
			throw new excecaoAtributoInvalido("Verifique a descrição correta para o objeto do termo, considerando tratar-se de alteração de valor. Inclua palavras tais como '".implode(",", $arraystrValidar)."'");
		}
		
		$arraystrValidar = array("prorrog");
		if($isProrrog && !existePeloMenosUmItemNoArrayOuString($arraystrValidar, $objeto, false)){
		    throw new excecaoAtributoInvalido("Verifique a descrição correta para o objeto do termo, considerando tratar-se de prorrogação de prazo. Inclua palavras tais como '".implode(",", $arraystrValidar)."'");
		}		
	}
	
	/**
	 * valida o contrato
	 * @param vocontrato $vo
	 * @throws excecaoAtributoInvalido
	 * @throws excecaoAtributoObrigatorio
	 * @throws excecaoGenerica
	 */
	function validarGenerico($vo, $isAlteracao = false){
		//static::verificarTravaMAXSequencial($vo);		
		//$vo = new vocontrato();
		$this->validarObjeto($vo);
		$isOrdemParalisacao = $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO;
		$dtiniciovigencia = $vo->dtVigenciaInicial;
		$dtfimvigencia = $vo->dtVigenciaFinal;
		$caracteristicas  = $vo->inCaracteristicas;
		$isProrrog = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $caracteristicas);
		$isModVigencia = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_ALTERACAO_VIGENCIA, $caracteristicas);
		$isCaracteristicasTermoNenhum = !isAtributoValido($caracteristicas) || $caracteristicas == constantes::$CD_OPCAO_NENHUM;
		
		$isAlteraValorContrato = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraValorContrato()), $caracteristicas);
		$isReajuste = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE, $caracteristicas);
		//reequilibrio tem entendimento diverso, entende-se que deve ser fundamentada a alteracao contratual e deve ser formalizada via aditivo
		$isReequilibrio = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_REEQUILIBRIO, $caracteristicas);
		
		$isConvalidacao = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_CONVALIDADO, $caracteristicas);
		$isMater = $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$isRerra = isTermoRerra($vo);
		$isApost = $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
		$isApostComoTA = $isApost && $isProrrog; 
		$isTermoQuitacao = $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;
		$isTAC = isTAC($vo);
		$isTACOuAfins = $isTAC || $isTermoQuitacao;
		
		$isTermoAutonomo = isTermoAutonomo($vo);
		
		$tipo = $vo->tipo;
		$dtAssinatura = $vo->dtAssinatura;	
		$isContratoAssinado = isAtributoValido($dtAssinatura);
				
		//se for convalidado, tem que ser nao valida data		
		/*if(!isAtributoValido($vo->inPGEModeloPadrao)){
			throw new excecaoAtributoObrigatorio("Indique se se trata de termo padronizado pela PGE.");
		}*/
		
		if($isReequilibrio && $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO){
			throw new excecaoAtributoInvalido("A espécie '".dominioTipoDemandaContrato::$DS_TIPO_REEQUILIBRIO . "' não é formalizada por '".dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_APOSTILAMENTO ."'");
		}
		
		if($isConvalidacao){
			//$vo = new vocontrato();
			$vo->inCaracteristicas = $caracteristicas = voentidade::acrescentaValorAtributoMultiplo($caracteristicas, dominioTipoDemandaContrato::$CD_NAO_VALIDA_DATA);
		}
		//so valida mesmo quando o termo for assinado
		$naovalidadata = isAtributoValido($caracteristicas) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_NAO_VALIDA_DATA, $caracteristicas);
		//$naovalidadata = $naovalidadata || !$isContratoAssinado;
		
		isTipoContratoValido($vo, $naovalidadata);
		
		try{
		    $vocontratobase = clone $vo;
		    $registrocontratobase = $this->consultarContratoPorChave($vocontratobase, false);
		    $registrocontratobase = $registrocontratobase[0];
		    $vocontratobase = new vocontrato();
		    $vocontratobase->getDadosBanco($registrocontratobase);
		    $vocontratoinfotemp = voContratoInfo::getVODeRegistroBanco($registrocontratobase);		    
		}catch (excecaoChaveRegistroInexistente $ex){
		    $vocontratobase = null;
		}			
		
		if(!$isMater){
		    $fundamentacaolegal = $vo->fundamentacaoLegal;
		    if($isContratoAssinado && !existeStr1NaStr2PHP("art", $fundamentacaolegal)){
		        //quando nao eh mater, eh necessario indicar os artivos que fundamentam o termo
		        throw new excecaoAtributoObrigatorio("Para 'aditivos', indique o dispositivo legal(artigo) da fundamentação legal.", null, $vo);		        
		    }
		    if(!$naovalidadata){
		        //quando for inclusao, procura o ultimo termo mesmo que em data futura pra validar
		        try{		            
		            //ALTERACAO EM 28/11/2025
		            $isTrazerVigenciaDataFutura = true;
		            //entender a implicacao acima, posto que para validar o valor correto do apostilamento a data futura deve ser considerada
		            //mas para validar dados vigentes, DEPENDERÁ DA NECESSIDADE da alteracao, se implica em validar o valor ou nao
		            //SERA PRECISO OBSERVAR MELHOR OS IMPACTOS
		            
		            //ANTES ERA $isTrazerVigenciaDataFutura = !$isAlteracao ;
		            //CONFIRMAR SE O USO DO $isAlteracao ESTÁ CORRETO		            
		            //COMENTÁRIO INSERIDO EM 19/11/2024 quando andrielle tentava fechar a demanda do 6 TA ao CSAFI 39/19
		            
		            //19.01.2026 incluido o filtro $inTrazerUltimoContratoAteADtAssinaturaInformada para retornar o termo anterior imediato 
		            //varDumpAdmin($vo->dtAssinatura . " dtfutura $isTrazerVigenciaDataFutura");
		            $registrotemp =  getColecaoUltimoContratoDaExecucaoAssinado($vo, $vo->dtAssinatura, true, true, $isTrazerVigenciaDataFutura, true); 
		            //$registrotemp =  getColecaoUltimoContratoDaExecucaoAssinado($vo, $vo->dtAssinatura, true, true, true);
		            //varDumpAdmin($registrotemp);
		        }catch (excecaoChaveRegistroInexistente $ex){
		            $naovalidadata = $naovalidadata || validaApostilamentoEmpenhoSemVigencia($vo);
		        }
		        //varDumpAdmin($registrotemp);
		        //$registrotemp = getRegistroContratoVigenteValido($vo, $vo->dtAssinatura, true, FALSE, true);
		        //varDumpAdmin($registrotemp);
		        
		        $registrocontrato = $registrotemp[0];
		        $vocontratotemp = vocontrato::getVODeRegistroBanco($registrocontrato);
		        if(isContratoValido($vocontratotemp, true, false)){
		            $dsContratoUltimaProrrog = $vocontratotemp->getCodigoContratoFormatado(true);
		            $vo->acrescentarMsgComplementarRetornoTela("<br>Verifique se o termo anterior considerado está correto: $dsContratoUltimaProrrog");		            
		        }else{
		            $vo->acrescentarMsgComplementarRetornoTela(getMsgHTMLErro("<br>Termo anterior não encontrado. Confirme se as informações estão corretas."));
		        }
		        
		        //varDumpAdmin($vocontratotemp);
		        //$vocontratotemp = new vocontrato();
		        $isEscopo = getAtributoComoBooleano($vocontratoinfotemp->inEscopo);
		        $dsTermoUltProrrog = $vocontratotemp->getMensagemRetornoTelaSucesso();
		        $dsTermoUltProrrog = "($dsTermoUltProrrog)";
		        $dtfimvigenciaAtualValida = $vocontratotemp->dtVigenciaFinal;
		    }
		}	
		
		$temPeriodoVigenciaValida = isAtributoValido($vo->dtVigenciaInicial) && isAtributoValido($vo->dtVigenciaFinal);
		if($isTACOuAfins && !$naovalidadata && $temPeriodoVigenciaValida){
		    $validaAssinatura = $isContratoAssinado && $dtAssinatura != $vo->dtVigenciaInicial; 
		    $qtdias = getQtdDiasEntreDatas($vo->dtVigenciaInicial, $vo->dtVigenciaFinal);
		    if($validaAssinatura || $qtdias > 1){
		      throw new excecaoAtributoInvalido("A vigência do termo deve ser igual à assinatura '$dtAssinatura'.",null, $vo);   
		    }		    
		}
		
		//$vocontratoinfotemp = new voContratoInfo();
		$tratarComoApost = $isApost && !$isApostComoTA;
		$isPrazoVigenciaIndeterminado = $vocontratoinfotemp->inPrazoProrrogacao == dominioProrrogacaoContrato::$CD_NOVA_LEINLC_PRAZO_INDETERMINADO;
		if($isContratoAssinado){
		    if(!isAtributoValido($dtiniciovigencia) || (!$isPrazoVigenciaIndeterminado && !isAtributoValido($dtfimvigencia))){
		        throw new excecaoAtributoObrigatorio("Período de vigência obrigatório!");
		    }
		    
		    if($tratarComoApost){
		        $colecaoValidaCaracTermo = dominioCaracteristicasContrato::getColecaoNaoPermitidaApost();		        
		        $isCaracNAOPermitida = existePeloMenosUmItemNoArrayOuString($colecaoValidaCaracTermo, $caracteristicas);
		        
		        //throw new excecaoAtributoInvalido("caaaaaaaalma " .  toString($colecaoValidaCaracTermo));
		        
		        if(!isAtributoValido($dtfimvigencia)){
		            throw new excecaoAtributoObrigatorio("Indique a data de fim de vigência para o apostilamento.", null, null, $vo);
		        }		        
		        		        
		        if($isCaracNAOPermitida){
		            throw new excecaoAtributoInvalido("Características do termo não permitidas.", null, $vo);
		        }
		    }
		}
		
		if($isProrrog){
			if(!$naovalidadata && isAtributoValido($dtiniciovigencia)){				
				$dtiniciocorreta = getData($vocontratotemp->dtVigenciaFinal);
				//echooAdmin(" correta eh $dtiniciocorreta| inicio vigencia eh $dtiniciovigencia");
				if(isAtributoValido($dtiniciocorreta) && $dtiniciocorreta != somarOuSubtrairDiasNaData($dtiniciovigencia, 1, "-")){
					//$vocontratotemp = new vocontrato();
					$dsContratoUltimaProrrog = $vocontratotemp->getCodigoContratoFormatado(true);
					//$msgFuncao = getTextoHTMLDestacado(voContratoModificacao::getTituloJSP(), "black", null, "yellow");
					$msgFuncao = getTextoHTMLDestacado(vocontrato::getTituloJSP(), "black", null, "yellow");
					$msg = "A data inicial do termo deve ter como referência o fim de vigência do último período válido do contrato, dado pelo ('$dsContratoUltimaProrrog'), 
					registrada na função '$msgFuncao'. Data: '$dtiniciocorreta'.";					
					$msg .= "<br>" . getTextoHTMLSublinhado("Verifique se os termos do contrato foram corretamente incluídos.") . "<br>";					
					throw new excecaoGenerica($msg, null, null, $vocontratotemp);
				}
			}
		}else if($isOrdemParalisacao){
				throw new excecaoGenerica("Ordem de Paralisação inválida: selecione o item 'prorrogação' em 'características'.");				
		}else{			
			$permitemudarData = $isProrrog || $isModVigencia || $isMater || $isTACOuAfins || $isRerra;
			if(!$naovalidadata && !$permitemudarData && $dtfimvigenciaAtualValida != $dtfimvigencia){			    
			    if(!isAtributoValido($dtfimvigenciaAtualValida)){
			        throw new excecaoGenerica("Não encontrado período de vigência válido para o termo em questão!", null, null, $vo);			        
			    }			    
				throw new excecaoGenerica("Data de fim de vigência '$dtfimvigencia' diverge de '$dtfimvigenciaAtualValida' atualmente válida $dsTermoUltProrrog. 
						<br>Para mudança da data de fim de vigência, verifique se o termo não se trata de uma 'PRORROGAÇÃO' ou 'MOD.VIGÊNCIA'.", null, null, $vocontratotemp);
			}
		}
						
		$permiteTermoSemContratoVigente = $isApost && ($isCaracteristicasTermoNenhum || $naovalidadata); 
		if($isContratoAssinado){
			validarEmpenhosContrato($vo);
				
			//$naovalidadata = false;			
			if(!$naovalidadata){		
			    //if(!$isMater){
			    if(!$isTermoAutonomo){
					try{
					    /*$arraycontratoVigente = array($vo, $dtAssinatura, true);
					    $arraycontratoVigente[7] = true;					    
						$colecao = getContratoVigentePorArray($arraycontratoVigente);*/						
						//MUDANCA RECENTE 07.11.2025 por erro de Vivi que nao trazia o apostilamento de prorrogacao, ao usar o metodo comentado acima
						$colecao =  getColecaoUltimoContratoDaExecucaoAssinado($vo, $dtAssinatura, true);						
					}catch (excecaoGenerica $ex){
					    if(!$permiteTermoSemContratoVigente){
					        $msg = getTextoHTMLSublinhado("Erro ao buscar,na data de assinatura informada, contrato vigente e ASSINADO na função '".vocontrato::getTituloJSP() ."'. Regularize-a.");
					        $msg .= getTextoHTMLSublinhado("<br>Verifique se tratar de ".dominioTpDocumento::$DS_TP_DOC_TERMO_CONVALIDACAO.", informando ao sistema ou se os dados do termo supostamente vigente estão completos, como datas de assinatura e publicação.");
					        $msg .= getTextoHTMLSublinhado("<br>Ex.: se o termo vigente, na data de assinatura informada, é o 1 TA, verifique se as datas de assinatura e publicação do 1 TA foram preenchidas corretamente.");
					        $msg .= getTextoHTMLSublinhado("<br><br>ATENÇÃO: em se tratando de RERRa com vigência anterior ao próprio mater, contate o ".voMensageria::$EXCELENTISSIMO_SR_DOUTOR.".");
					        throw new excecaoGenerica("$msg<br><br>" . $ex->getMsgEconti(), 0, null, $vo);
					    }
					}
				}						
				
				$voDemanda = getVODemandaPorContrato($vo);
				$temDemanda = $voDemanda != null;
				//$voDemanda = new voDemanda()
				$inFaseDemanda = $voDemanda->fase;
				//se a data de assinatura eh nao nula, a demanda relacionada tem que informar o modo como foi assinado
				$temInformacaoFaseAssinatura = isAtributoValido($inFaseDemanda) && existePeloMenosUmItemNoArrayOuString(dominioFaseDemanda::getColecaoFaseContratoAssinado(), $inFaseDemanda);
				$isDemandaAberta = array_key_exists($voDemanda->situacao, dominioSituacaoDemanda::getColecaoAFazer());
								
				$isDemandaImpressa = isAtributoValido($inFaseDemanda) && existeItemNoArrayOuString(dominioFaseDemanda::$CD_ASSINADO_FISICO, $inFaseDemanda);  
				$isNAOpermiteAssinaturaDiaNaoUtil = $isMater || $isDemandaImpressa; 
				if(!isDiaUtil($dtAssinatura) && $isNAOpermiteAssinaturaDiaNaoUtil){
					$msg = "Data de assinatura inválida: verifique se o dia '$dtAssinatura' é útil.";
					$msg .= "<br><u>ATENÇÃO</u>: se o documento já foi assinado, marque, em 'Características', a opção '".dominioTipoDemandaContrato::$DS_NAO_VALIDA_DATA."'";
					throw new excecaoAtributoInvalido($msg);
				}
								
				if($isRerra){
					//$vocontratotemprerra = new vocontrato();
					$vocontratotemprerra = getVOContratoExecucao($vo, $vo->dtAssinatura);
					//para o caso do RERRA alterar vigencia do mater, deve alterar no proprio mater tambem
					if($vocontratotemprerra->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER							
							&& ($vocontratotemprerra->dtVigenciaFinal != $vo->dtVigenciaFinal || $vocontratotemprerra->dtVigenciaInicial != $vo->dtVigenciaInicial)){
						throw new excecaoGenerica("Considerando que se trata de RERRA de contrato MATER, o período de vigência de ambos devem ser iguais, salvo indicação superior.");
					}
				}
				
			}
			
			if($tratarComoApost){ 
			    if(isAtributoValido($dtiniciovigencia) && !$permiteTermoSemContratoVigente){ 
					if(compararDatas($dtAssinatura, $dtiniciovigencia) != 0){
						$msg = "O início de vigência deve ser igual à data de assinatura do '" .dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_APOSTILAMENTO . "'.";
						//$msg .= "<br><u>ATENÇÃO</u>: em caso de alteração de valor retroativo, seus efeitos devem ser registrados na funcao '".voContratoModificacao::getTituloJSP()."'.";
						throw new excecaoAtributoInvalido($msg);
					}
			
					if(isAtributoValido($dtfimvigencia)){ 
						$arraTemp = existeContratoVigenteNaData(clone $vo, $dtfimvigencia, false);
						$existeContratoVigenteNaData = $arraTemp[1];
						$registroContratoVigente = $arraTemp[0];
						//var_dump($registroContratoVigente);
						
						//so valida para o caso de apost de reajuste
						//permite apost fora da vigencia se for somente de empenho
						if($isReajuste){
							if(!$existeContratoVigenteNaData){
								$msg = "Não existe termo vigente na data final '$dtfimvigencia'.";
								$msg .= "Verifique se tratar de um '".dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_TERMOQUITACAO."' nos termos do Boletim PGE10-2022.";
								throw new excecaoAtributoInvalido($msg);
							}
									
							$dtFimRegistroVigente = getData($registroContratoVigente[vocontrato::$nmAtrDtVigenciaFinalContrato]);
							$isDataIgual = compararDatas($dtfimvigencia, $dtFimRegistroVigente) == 0;
							if(!$isDataIgual){
								$msg = "A data de fim de vigência '$dtfimvigencia' difere daquela do último termo vigente '$dtFimRegistroVigente'.";
								throw new excecaoAtributoInvalido($msg);
							}
						}
			
					}
				}
			}
				
			$naoAlteraValor = !existePeloMenosUmItemNoArrayOuString(dominioCaracteristicasContrato::getColecaoPermiteAlterarValorContrato(), $caracteristicas);
			//POR ENQUANTO SO VALIDA VALOR QD TIVER DATA ASSINATURA
			//nao deve validar o valor com os eventos porque o TQ segundo a GGAD eh dissociado do contrato
			//em 10/04/2026
			//$validaValor = $vocontratotemp != null && ($naoAlteraValor || $isAlteraValorContrato) && !$isTermoQuitacao;
			$validaValor = $vocontratotemp != null && !$isTermoQuitacao;
			
			if($validaValor){
				//$vo = new vocontrato();
				$vlComparar = $vo->vlMensalSQL;
				$vlreferencia = $vocontratotemp->vlMensalSQL;
				$msgValor = "MENSAL ";
				
				$isprazomodvigenciaMAIOR = $isprazomodvigenciaMENOR = false;
				if($naoAlteraValor && $vo->vlGlobalSQL != $vocontratotemp->vlGlobalSQL){
				        throw new excecaoGenerica("Valor GLOBAL do termo incorreto.
								<br>Vl.Termo = '" . getMoeda($vo->vlGlobalSQL)
				                . ";<br>Vl.Esperado = '" . getMoeda($vocontratotemp->vlGlobalSQL) . "'");				    
				}
				
				//levantaExcecaoValidacaoSistemaExterno(new excecaoGenerica(" teste $validaValor"), isUsuarioAdmin());
				
				if($isModVigencia){
					$msgValor = "GLOBAL ";
					//se modificou a vigencia, testa pelo valor global
					$vlComparar = $vo->vlGlobalSQL;
					$vlreferencia = $vocontratotemp->vlGlobalSQL;					
					//$vocontratotemp = new vocontrato();
					
					$prazomesesmodificado = getQtdMesesEntreDatasArray(array($vo->dtVigenciaInicial, $vo->dtVigenciaFinal));
					$numprazoultprorrog = getQtdMesesEntreDatasArray(array($vocontratotemp->dtVigenciaInicial, $vocontratotemp->dtVigenciaFinal));
					
					$isprazomodvigenciaMENOR = $numprazoultprorrog > $prazomesesmodificado;					
					$isprazomodvigenciaMAIOR = $numprazoultprorrog < $prazomesesmodificado;
					
					$msgorientacao = "REDUÇÃO";
					if($isprazomodvigenciaMAIOR)
						$msgorientacao = "AUMENTO";					
										
					$vo->acrescentarMsgComplementarRetornoTela("Prazo vigência SOFREU $msgorientacao 
							. <br>Prazo ANTERIOR '$numprazoultprorrog' meses - ".$vocontratotemp->getMensagemRetornoTelaSucesso()
							."<br>Prazo ATUAL '$prazomesesmodificado' meses - " . $vo->getMensagemRetornoTelaSucesso());					
				}
				
				
				$isAlteraAMenor = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoReducaoDespesa()), $caracteristicas);
				$isAlteraAMaior = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAumentoDespesa()), $caracteristicas);
				
				$isAlteracaoIndefinida = $isAlteraAMenor && $isAlteraAMaior;
				//levantaExcecaoValidacao(new excecaoGenerica("teste $isAlteraAMenor E $isAlteraAMaior "), isUsuarioAdmin());
				
				if($isAlteracaoIndefinida){
					$msgcomplementar = "Considerando se tratar, SIMULTANEAMENTE, de AUMENTO e REDUÇÃO de valores, NÃO HAVERÁ VALIDAÇÃO que obste a operação. Esteja certo do valor informado.";
					$vo->acrescentarMsgComplementarRetornoTela($msgcomplementar);
				}elseif($isAlteraValorContrato){				
				//EH PRECISO CHECAR O $isprazomodvigenciaMAIOR ou $isprazomodvigenciaMENOR posto que eles podem contradizer o aumento ou a reducao de despesa
				//EXEMPLO se $isprazomodvigenciaMAIOR for true, mas houve reducao de despesa, nao da p dizer que houve reducao do contrato posto que o valor global pode ser maior
				//VERIFICAR PORQUE O MODVIGENCIA COMPARA COM O VALOR GLOBAL
					if($isAlteraAMenor){
						//DIMINUI VALOR DO CONTRATO						
						if($isprazomodvigenciaMAIOR){
							$vo->acrescentarMsgComplementarRetornoTela("Considerando que houve aumento da vigência, CONFIRME se realmente houve redução do valor do contrato.");
						}else if($vlComparar >= $vlreferencia){						
							throw new excecaoGenerica("Verifique o valor $msgValor do termo, posto se tratar de redução de despesa.
								<br>Vl.Termo = '" . getMoeda($vlComparar)
									. ";<br>Vl.Anterior = '" . getMoeda($vlreferencia) . "'");
						}
					}else{					
						//AUMENTA VALOR DO CONTRATO
						if($isprazomodvigenciaMENOR){
							$vo->acrescentarMsgComplementarRetornoTela("Considerando que houve redução da vigência, CONFIRME se de fato houve aumento do valor do contrato.");
						}else if($vlComparar <= $vlreferencia && !$isEscopo){
							throw new excecaoGenerica("Verifique o valor $msgValor do termo, posto se tratar de aumento de despesa.
								<br>Vl.Termo = '" . getMoeda($vlComparar)
								. ";<br>Vl.Anterior = '" . getMoeda($vlreferencia) . "'");
						}
					}
				}
			}				
		}
		
		$vocontratoclone= new vocontrato();
		$vocontratoclone->copiarChavePrimaria($vo);		
		$colecaoSubstituidos = getColecaoContratoSubstituido($vocontratoclone);
		
		if($isMater && !isColecaoVazia($colecaoSubstituidos) && !$naovalidadata){
			//validar tambem se o contrato substituido exige continuidade
			if(sizeof($colecaoSubstituidos) > 1 ){
				throw new excecaoAtributoInvalido("Mais de um contrato substituído para identificar a data de início de vigência do termo em questão.");
			}
			
			$registro = $colecaoSubstituidos[0];
			//varDumpAdmin($registro);
			
			$vocontratosubstituido = vocontrato::getVODeRegistroBanco($registro);
			$vocontratosubstituidoinfo = voContratoInfo::getVODeRegistroBanco($registro);
			//$vocontratosubstituidoinfo = new voContratoInfo();
			$exigeContinuidade = in_array($vocontratosubstituidoinfo->inPrazoProrrogacao, dominioProrrogacaoContrato::getColecaoFundamentacaoServicoContinuo());
			
			//$vocontratoinfo = getVOContratoInfoPorChave($vo);
			$caracteristicasInfo = $vocontratoinfotemp->inCaracteristicas;
			$isDescontinuoInfo = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_NAO_CONTINUO, $caracteristicasInfo);
			$msg = null;
			//varDumpAdmin($vocontratosubstituidoinfo->inPrazoProrrogacao);
			//varDumpAdmin($exigeContinuidade);
			$exigeContinuidade = $exigeContinuidade && !$isDescontinuoInfo;
			if($exigeContinuidade){				
				$dtFimVigenciaSubstituidoSQL = $registro[filtroManterContratoInfo::$NmColDtVigenciaFinalContratoSubstituido];
				//varDumpAdmin($dtFimVigenciaSubstituidoSQL);
				$dtFimVigenciaSubstituidoHTML = getData($dtFimVigenciaSubstituidoSQL);
				$dtFimVigenciaSubstituidoHTML = somarOuSubtrairDiasNaData($dtFimVigenciaSubstituidoHTML, 1);
				$dtFimVigenciaSubstituidoSQL = getDataSQL($dtFimVigenciaSubstituidoHTML);
				
				//$vo = new vocontrato();
				$dtInicioVigenciaTermoHTML = $vo->dtVigenciaInicial;
				$dtInicioVigenciaTermoSQL = getDataSQL($dtInicioVigenciaTermoHTML);
				
				if($dtFimVigenciaSubstituidoSQL != $dtInicioVigenciaTermoSQL){
				    $msgexce = "Data de início de vigência do contrato '$dtInicioVigenciaTermoHTML' não condiz com a data de fim de vigência + 1 de seu substituído '$dtFimVigenciaSubstituidoHTML'
							|Substituído: " . $vocontratosubstituido->getMensagemRetornoTelaSucesso();
				    $msgexce .= "<br>Sugere-se, inclusive, confirmar se não se trata de contrato descontinuo, devendo tal informação ser registrada na função '".voContratoInfo::getTituloJSP()."'.";
				    throw new excecaoAtributoInvalido($msgexce, null, $vocontratoinfotemp);
				}
			}else{
				$strCompl = " NÃO";
			}
			
			$msg = "Contrato SUBSTITUTO válido:$strCompl EXIGE continuidade.";
			//$vo = new vocontrato();
			$vo->setMsgComplementarRetornoTela($msg, false);
			
		}
			
		$dtFimExecucao = $vo->dtExecucaoFinalSQL;
		if(isAtributoValido($dtFimExecucao) && isAtributoValido($dtfimvigencia)){
		    if(compararDatas($dtFimExecucao, $dtfimvigencia) == -1){
		        throw new excecaoAtributoInvalido("Data de fim de execução '$dtFimExecucao' não pode ser maior que a data de fim de vigência '$dtfimvigencia'!");		        
		    }
		}
				
		$dtFimGarantia = $vo->dtGarantiaFinalSQL;		
		if(isAtributoValido($dtFimGarantia) && isAtributoValido($dtfimvigencia)){
		    if(compararDatas($dtFimGarantia, $dtfimvigencia) == 1){
		        throw new excecaoAtributoInvalido("Data de fim de garantia '$dtFimGarantia' não pode ser menor que a data de fim de vigência '$dtfimvigencia'!");
		    }
		}
		
		//$vo = new vocontrato();				
		static::validarDadosContratada($vo);
		//varDumpAdmin(3);
		//$recordSet = getUltimoContratoVigente($vo, $dataVigencia);
		//permite a inclusao do apostilamento, mas informa se ha alguma irregularidade
		informarApostilamentoDemandaValido($vo);
	}
	
	/**
	 * funcao existe para garantir que o maximo sequencial sera o registro mais atual
	 * @throws excecaoChaveConstraintViolada
	 */
	static function verificarTravaMAXSequencial($vocontrato){
		$dTvalidar = $vocontrato->dtAssinatura;
		/*if($dTvalidar == null){
			$dTvalidar = getDataHoje();
		}*/		
		if(isAtributoValido($dTvalidar) && isAtributoValido($vocontrato->sq)){
			$nmtabela = vocontrato::getNmTabelaStatic(false);
			$atributoschave = voContratoInfo::getAtributosChavePrimaria();
			$colunaschave = getSQLStringFormatadaColecaoIN($atributoschave);
			$nmColunaSQContrato = vocontrato::$nmAtrSqContrato;
			$nmColunaDtAvalidar = vocontrato::$nmAtrDtAssinaturaContrato;
			//$vocontrato = new vocontrato();
			$valorchave = $vocontrato->getValoresWhereSQLChaveLogicaContrato(false, true);
			//vocontrato::getValoresWhereSQL($voEntidade, $colecaoAtributos);
			
			$nmatributosGROUPBY = "$nmColunaSQContrato, $colunaschave";
			$nmtabMAXDATA = "TAB_CONTRATO_MAX_DATA";
			$queryMAXData = "SELECT $nmatributosGROUPBY, MAX($nmColunaDtAvalidar) AS $nmColunaDtAvalidar FROM $nmtabela WHERE $valorchave AND $nmColunaDtAvalidar <= " . getVarComoData($dTvalidar);
			$queryMAXData .= " GROUP BY $nmatributosGROUPBY";
			$query = "SELECT $colunaschave, MAX($nmColunaSQContrato) AS $nmColunaSQContrato FROM ($queryMAXData) $nmtabMAXDATA WHERE $valorchave GROUP BY $colunaschave";
			
			$dbcontrato = new dbcontrato();
			$colecao = $dbcontrato->consultarEntidade($query, false, $vocontrato);
			//varDumpAdmin($colecao);
			//throw new excecaoAtributoInvalido($query);
			if(!isColecaoVazia($colecao)){
				$registro = $colecao[0];
				$sqmax = $registro[$nmColunaSQContrato];
				$sqtermo = $vocontrato->sq;
				if($sqmax != $sqtermo){
					$msg = "Controle Sequencial inválido. Verifique se a relação entre a data de assinatura do termo e o momento de sua inclusão estão de acordo com seu sequencial.";
					$msg .= "<br>Sequencial informado '$sqtermo'| Sequencial esperado '$sqmax'.";
					$msg .= "<br>$query";					
					
					throw new excecaoChaveConstraintViolada($msg);
				}
			}
		}
		
	}
	
	static function validarDadosContratada($vocontrato){
		//$vocontrato = new vocontrato();	 
		$vopessoa = consultarVOPessoaDocumento($vocontrato->docContratada);
		//$vopessoa = new vopessoa();		
		$inCaracteristicas = $vopessoa->inCaracteristicas;
		$isRestricaoContrato = isAtributoValido($inCaracteristicas) && existeItemNoArrayOuString(dominioPessoaCaracteristicas::$CD_RESTRICAO_CONTRATO, $inCaracteristicas);		
		if($isRestricaoContrato){
			throw new excecaoGenerica("Fornecedor informado possui restrição contratual. Confirme junto à gestão, confirmando tal informação na funcao '".vopessoa::getTituloJSP()."'|"
					. $vopessoa->toString() . ".");
		}
	}
		 
	 function incluir($vo) {
	 	// Start transaction	 	
	 	$this->cDb->retiraAutoCommit ();
	 	try {	 		
	 		if($vo->importacao == "N"){
	 			$vo = $this->setDadosNormalizados($vo);
	 			//throw new excecaoGenerica("NAO PASSARAS!");
	 		}
	 		$this->validarGenerico($vo);
	 		
	 		parent::incluir ( $vo );
	 		
	 		// End transaction
	 		$this->cDb->commit ();
	 	} catch ( Exception $e ) {
	 		$this->cDb->rollback ();
	 		throw new Exception ( $e->getMessage () );
	 	}
	 	
	 	return $vo;
	 }
	 
	 function alterar($vo) {	 	
	 	$this->cDb->retiraAutoCommit ();
	 	try {	 	    
	 		$vo = $this->setDadosNormalizados($vo);
	 			 		
	 		$this->validarGenerico($vo, true);

	 		try{
	 			//self::verificarTravaMAXSequencial($vo);
	 			parent::alterarComTransacao($vo, false );
	 			//verificar um meio de indicar que houve alteracao da data de assinatura para enviar o email pro gestor indicando
	 			//$vo = new vocontrato();
	 			$isapost = $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
	 			$isReajustamento = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $vo->inCaracteristicas); 
	 			$isenvioemailparagestor = $isReajustamento || !$isapost;
	 			$isDtAssinaturaAlterada = $vo->isAtributoAlterado(vocontrato::$nmAtrDtAssinaturaContrato);
	 			$isenvioemailparagestor =  $isDtAssinaturaAlterada && $isenvioemailparagestor;
	 			if($isenvioemailparagestor){
	 				//$vo = new vocontrato();
	 				//mandar pra lista sti.scso
	 				$log = voMensageriaRegistro::getMensagemAssinaturaTermo($vo);
	 				$vo->acrescentarMsgComplementarRetornoTela($log);	 				
	 			}	 			
	 			
	 			$array = $vo->getColecaoAtributosAlterados();
	 			if(!isColecaoVazia($array)){
	 				$log = getArrayComoStringCampoSeparador($array);
	 				$log =  "Lista de atributos alterados: '$log' .";	 				
	 			}else{
	 				$log =  "Sem atributos alterados na lista da entidade.";
	 			}
	 			$vo->acrescentarMsgComplementarRetornoTela($log);
	 				
	 			
	 		}catch (excecaoChaveConstraintViolada $ex){
	 			/*$this->excluirERegularizarSequencialInvalido($vo);
	 			//echoo($vo->sq);
	 			$this->incluir($vo);
	 			$msg = "Erro sequencial corrigido automaticamente!";	 				 			
	 			$vo->setMsgComplementarRetornoTela($msg, false);*/
	 			throw $ex;
	 		}	 			 		
	 		// End transaction
	 		$this->cDb->commit ();
	 	} catch ( Exception $e ) {
	 		$this->cDb->rollback ();
	 		throw new Exception ( $e->getMessage () );
	 	}
	 	 	 	 	 
	 }	 
	
	 /**
	  * 
	  * @param vocontrato $voContrato
	  * @return string
	  */
	function getSQLValuesInsert($voContrato) {
		//$voContrato = new vocontrato();
		
		$retorno = "";
		$retorno .= $voContrato->anoContrato . ",";
		$retorno .= $voContrato->cdContrato . ",";
		$retorno .= $this->getVarComoString ( $voContrato->tipo ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->especie ) . ",";
		$retorno .= $this->getVarComoNumero ( $voContrato->sqEspecie ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->cdEspecie ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->situacao ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->objeto ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->nmGestorPessoa ) . ",";
		$retorno .= $this->getVarComoNumero ( $voContrato->cdPessoaGestor ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->gestor ) . ",";
		$retorno .= $this->getVarComoNumero ( $voContrato->cdGestor ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->procLic ) . ",";
		$retorno .= $this->getVarComoNumero($voContrato->cdProcLic ) . ",";
		$retorno .= $this->getVarComoNumero($voContrato->anoProcLic ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->cdModalidadeLic ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->modalidade ) . ",";

		$retorno .= $this->getVarComoString ( $voContrato->dataPublicacao ) . ",";
		$retorno .= $this->getVarComoData( $voContrato->dtPublicacao ) . ",";
		$retorno .= $this->getVarComoData ( $voContrato->dtAssinatura ) . ",";
		$retorno .= $this->getVarComoData ( $voContrato->dtVigenciaInicial ) . ",";
		$retorno .= $this->getVarComoData ( $voContrato->dtVigenciaFinal ) . ",";
		
		$retorno .= $this->getVarComoData ( $voContrato->dtExecucaoInicialSQL ) . ",";
		$retorno .= $this->getVarComoData ( $voContrato->dtExecucaoFinalSQL ) . ",";
		
		$retorno .= $this->getVarComoData ( $voContrato->dtGarantiaInicialSQL) . ",";
		$retorno .= $this->getVarComoData ( $voContrato->dtGarantiaFinalSQL) . ",";
		
		$retorno .= $this->getVarComoString ( $voContrato->contratada ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->docContratada ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->empenho ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->tpAutorizacao ) . ",";
		$retorno .= $this->getVarComoNumero ( $voContrato->cdAutorizacao ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->licom ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->importacao ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->inCaracteristicas) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->inPGEModeloPadrao) . ",";
		
		$retorno .= $this->getVarComoString ( $voContrato->obs ) . ",";
		/*$retorno .= $this->getDecimalSQL ( $voContrato->vlGlobal ) . ",";
		 $retorno .= $this->getDecimalSQL ( $voContrato->vlMensal ) . ",";*/
		//echoo("valor global:".$voContrato->vlGlobal);
		$retorno .= $this->getVarComoDecimal($voContrato->vlGlobal ) . ",";
		$retorno .= $this->getVarComoDecimal($voContrato->vlMensal ) . ",";

		$retorno .= $this->getDataSQL ( $voContrato->dtProposta ) . ",";
		$retorno .= $this->getVarComoNumero ( $voContrato->cdPessoaContratada ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->linkDoc ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->linkMinutaDoc ) . ",";
		$retorno .= $this->getVarComoString ( $voContrato->tpContagemPrazo) . ",";
		$retorno .= $this->getVarComoDecimal($voContrato->numPrazo) . ",";
		$retorno .= $this->getVarComoNumero($voContrato->idRemessaTCE) . ",";
		$retorno .= $this->getVarComoString($voContrato->fundamentacaoLegal);

		$retorno .= $voContrato->getSQLValuesInsertEntidade ();

		//echoo($retorno);

		return $retorno;
	}
	
	/**
	 * 
	 * @param vocontrato $voContrato
	 * @return string
	 */
	function getSQLValuesUpdate($voContrato) {
		$retorno = "";
		$sqlConector = "";
		
		//$voContrato = new vocontrato();
		//se o contrato foi alterado, ele deixa de ser IMPORTADO
		if ($voContrato->importacao != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrInImportacaoContrato . " = " . $this->getVarComoString ($voContrato->importacao);
			$sqlConector = ",";
		}
		
		if ($voContrato->inCaracteristicas != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ($voContrato->inCaracteristicas);
			$sqlConector = ",";
		}
		
		
		$retorno .= $sqlConector . vocontrato::$nmAtrInPGEModeloPadrao . " = " . $this->getVarComoString ($voContrato->inPGEModeloPadrao);
		$sqlConector = ",";
		
		
		if ($voContrato->cdPessoaContratada != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrCdPessoaContratada . " = " . $this->getVarComoNumero ( $voContrato->cdPessoaContratada );
			$sqlConector = ",";
		}
		
		if ($voContrato->contratada != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrContratadaContrato . " = " . $this->getVarComoString ( $voContrato->contratada );
			$sqlConector = ",";
		}
		//$voContrato = new vocontrato();
		if ($voContrato->docContratada != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrDocContratadaContrato . " = " . $this->getVarComoString ( documentoPessoa::getNumeroDocSemMascara($voContrato->docContratada));
			$sqlConector = ",";
		}
		
		if ($voContrato->gestor != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrGestorContrato . " = " . $this->getVarComoString ( $voContrato->gestor );
			$sqlConector = ",";
		}

		if ($voContrato->objeto != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrObjetoContrato . " = " . $this->getVarComoString ( $voContrato->objeto );
			$sqlConector = ",";
		}
		
		if ($voContrato->procLic != null) {			
			$retorno .= $sqlConector . vocontrato::$nmAtrProcessoLicContrato . " = " . $this->getVarComoString ( $voContrato->procLic );
			$sqlConector = ",";			
			//seta os outros dados do proclic para tambem serem alterados nos ifs seguintes
			setProcLiciContratoFormatado($voContrato);
		}

			$retorno .= $sqlConector . vocontrato::$nmAtrCdProcessoLicContrato . " = " . $this->getVarComoNumero($voContrato->cdProcLic );
			$sqlConector = ",";

			$retorno .= $sqlConector . vocontrato::$nmAtrAnoProcessoLicContrato . " = " . $this->getVarComoNumero($voContrato->anoProcLic );
			$sqlConector = ",";
		//$voContrato = new vocontrato();
			$retorno .= $sqlConector . vocontrato::$nmAtrCdModalidadeProcessoLicContrato . " = " . $this->getVarComoString($voContrato->cdModalidadeLic);
			$sqlConector = ",";
		
			$retorno .= $sqlConector . vocontrato::$nmAtrVlMensalContrato . " = " . $this->getVarComoDecimal( $voContrato->vlMensal );
			$sqlConector = ",";
		
			//throw new excecaoGenerica($this->getVarComoDecimal( $voContrato->vlMensal ));

			$retorno .= $sqlConector . vocontrato::$nmAtrVlGlobalContrato . " = " . $this->getVarComoDecimal ( $voContrato->vlGlobal );
			$sqlConector = ",";
		
			$retorno .= $sqlConector . vocontrato::$nmAtrDtVigenciaInicialContrato . " = " . $this->getVarComoData($voContrato->dtVigenciaInicial );
			$sqlConector = ",";
		
			$retorno .= $sqlConector . vocontrato::$nmAtrDtVigenciaFinalContrato . " = " . $this->getVarComoData ( $voContrato->dtVigenciaFinal );
			$sqlConector = ",";
			
			$retorno .= $sqlConector . vocontrato::$nmAtrDtExecucaoInicialContrato . " = " . $this->getVarComoData($voContrato->dtExecucaoInicialSQL );
			$sqlConector = ",";
			
			$retorno .= $sqlConector . vocontrato::$nmAtrDtExecucaoFinalContrato . " = " . $this->getVarComoData($voContrato->dtExecucaoFinalSQL );
			$sqlConector = ",";
				
			//throw new excecaoGenerica($voContrato->dtGarantiaInicialSQL . " " . $voContrato->dtGarantiaFinalSQL);
			
			$retorno .= $sqlConector . vocontrato::$nmAtrDtGarantiaInicial . " = " . $this->getVarComoData($voContrato->dtGarantiaInicialSQL);
			$sqlConector = ",";
			
			$retorno .= $sqlConector . vocontrato::$nmAtrDtGarantiaFinal . " = " . $this->getVarComoData($voContrato->dtGarantiaFinalSQL);
			$sqlConector = ",";
			
			$retorno .= $sqlConector . vocontrato::$nmAtrDtAssinaturaContrato . " = " . $this->getVarComoData ( $voContrato->dtAssinatura );
			$sqlConector = ",";

			$retorno .= $sqlConector . vocontrato::$nmAtrDtPublicacaoContrato . " = " . $this->getVarComoData ( $voContrato->dtPublicacao );
			$sqlConector = ",";
				
			$retorno .= $sqlConector . vocontrato::$nmAtrNumEmpenhoContrato . " = " . $this->getVarComoString ( $voContrato->empenho );
			$sqlConector = ",";
				
			$retorno .= $sqlConector . vocontrato::$nmAtrObservacaoContrato . " = " . $this->getVarComoString ( $voContrato->obs );
			$sqlConector = ",";
		
		//throw new excecaoGenerica("link:" . $voContrato->linkDoc);
		if ($voContrato->linkDoc != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrLinkDoc . " = " . $this->getVarComoString ( $voContrato->linkDoc );
			$sqlConector = ",";
		}
		if ($voContrato->linkMinutaDoc != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrLinkMinutaDoc . " = " . $this->getVarComoString ( $voContrato->linkMinutaDoc );
			$sqlConector = ",";
		}
		
		if ($voContrato->tpContagemPrazo != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrTpContagemPrazo . " = " . $this->getVarComoString ( $voContrato->tpContagemPrazo );
			$sqlConector = ",";
		}
		
		$retorno .= $sqlConector . vocontrato::$nmAtrNumPrazo . " = " . $this->getVarComoDecimal($voContrato->numPrazo);
		$sqlConector = ",";		
		
		$retorno .= $sqlConector . vocontrato::$nmAtrIdRemessaTCE . " = " . $this->getVarComoNumero($voContrato->idRemessaTCE);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . vocontrato::$nmAtrFundamentacaoLegal . " = " . $this->getVarComoString($voContrato->fundamentacaoLegal);
		$sqlConector = ",";		

		/*if ($voContrato->tpAutorizacao != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrTipoAutorizacaoContrato . " = " . $this->getVarComoString ( $voContrato->tpAutorizacao );
			$sqlConector = ",";
		}

		if ($voContrato->cdAutorizacao != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrCdAutorizacaoContrato . " = " . $this->getVarComoNumero ( $voContrato->cdAutorizacao );
			$sqlConector = ",";
		}

		if ($voContrato->licom != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrInLicomContrato . " = " . $this->getVarComoString ( $voContrato->licom );
			$sqlConector = ",";
		}

		if ($voContrato->situacao != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrCdSituacaoContrato . " = " . $this->getVarComoString ( $voContrato->situacao );
			$sqlConector = ",";
		}
		if ($voContrato->dtProposta != null) {
			$retorno .= $sqlConector . vocontrato::$nmAtrDtProposta . " = " . $this->getDataSQL ( $voContrato->dtProposta );
			$sqlConector = ",";
		}*/
		
		$retorno = $retorno . $sqlConector . $voContrato->getSQLValuesUpdate ();

		return $retorno;
	}

	/**
	 * FUNCOES DE IMPORTACAO EXCLUSIVA
	 */
	function incluirContratoImport($tipo, $linha, $numLinhaPlanilha=null) {
		$voContrato = new vocontrato ();

		$atributosInsert = $voContrato->getTodosAtributos ();
		/*
		 * $arrayAtribRemover = array(
		 * vocontrato::$nmAtrSqContrato,
		 * vocontrato::$nmAtrDhInclusao,
		 * vocontrato::$nmAtrDhUltAlteracao,
		 * vocontrato::$nmAtrDataPublicacaoContrato,
		 * vocontrato::$nmAtrInImportacaoContrato
		 * );
		 */

		$arrayAtribRemover = array (
				vocontrato::$nmAtrSqContrato,
				vocontrato::$nmAtrDhInclusao,
				vocontrato::$nmAtrDhUltAlteracao
		);

		$atributosInsert = removeColecaoAtributos ( $atributosInsert, $arrayAtribRemover );
		$atributosInsert = getColecaoEntreSeparador ( $atributosInsert, "," );

		try {
			$voContrato = $this->getVOImportacaoPlanilha ( $tipo, $linha );
				
			$query = " INSERT INTO " . $voContrato->getNmTabela () . " \n";
			$query .= " (";
			$query .= $atributosInsert;
			$query .= ") ";
				
			$query .= " \nVALUES(";
			$query .= $this->getAtributosInsertImportacaoPlanilha ($voContrato );
			$query .= ")";
				
			//echoo("query inclusao contrato: $query");
				
			// tenta incluir
			$retorno = $this->cDb->atualizarImportacao ( $query );
			
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echoo("Contrato incluÃ­do com sucesso: " . $voContrato->getCodigoContratoFormatado());
			}
		} catch ( excecaoFimImportacaoContrato $exFim ) {
			echo "<BR> FIM DA IMPORTAÃÃO. <BR>";
			throw $exFim;
		} catch ( Exception $e ) {
			
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO_ERRO){
				echo "<BR> ERRO INCLUSAO. LINHA $numLinhaPlanilha <BR>";
				$msgErro = "CONTRATO:: "
						. $voContrato->getCodigoContratoFormatado()
						. "|" .$voContrato->sqEspecie
						. "Âº " . dominioEspeciesContrato::getDescricaoStatic($voContrato->cdEspecie);
	
						$msgErro .= "<BR>" . $e->getMessage ();
				echo "<BR>" . $msgErro . "<BR>";
			}
		}

		return $retorno;
	}
	/*private function getAtributosInsertImportacaoPlanilha($tipo, $linha, $voContrato = null) {
		$voContrato = $this->getVOImportacaoPlanilha ( $tipo, $linha );
		$retorno = $this->getSQLValuesInsert ( $voContrato );

		return $retorno;
		}*/
	private function getAtributosInsertImportacaoPlanilha($voContrato) {
		$retorno = $this->getSQLValuesInsert ( $voContrato );
		return $retorno;
	}
	function getCdAutorizacao($tipoAutorizacao) {
		include_once (caminho_funcoes . "contrato/dominioAutorizacao.php");

		$retorno = dominioAutorizacao::$CD_AUTORIZ_NENHUM;

		$isPGE = mb_stripos ( $tipoAutorizacao, "pge" ) !== false;
		$isSAD = mb_stripos ( $tipoAutorizacao, "sad" ) !== false;
		$isGOV = mb_stripos ( $tipoAutorizacao, "gov" ) !== false;

		if ($isPGE && $isSAD && $isGOV)
			$retorno = dominioAutorizacao::$CD_AUTORIZ_SAD_PGE_GOV;
			else if ($isPGE && $isSAD)
				$retorno = dominioAutorizacao::$CD_AUTORIZ_SAD_PGE;
				else if ($isPGE)
					$retorno = dominioAutorizacao::$CD_AUTORIZ_PGE;
					else if ($isSAD)
						$retorno = dominioAutorizacao::$CD_AUTORIZ_SAD;

						return $retorno;
	}

	/**
	 * pega excepcionalmente a informacao do tipo do contrato na especie
	 * alguns contratos foram inseridos incorretamente ate 2019. CAso daqueles que tem Cessao de Uso na especie, quando deveriam estar no tipo
	 *
	 * @param string $paramEspecie
	 * @param string $objeto
	 * @return NULL|mixed
	 */
	function getTpContratoNaEspecie($paramEspecie, $objeto=null) {
		return $this->getCdEspecieContrato($paramEspecie, $objeto, true);
	}
	// recebe tambem o objeto porque as vezes a informacao esta nele
	// quando a informacao nao estiver na especie, ele tenta no objeto
	function getCdEspecieContrato($paramEspecie, $objeto=null, $isTpContrato = false) {
		$retorno = null;
		//se for true, a consulta da especie vai ser usada para determinar o tpcontrato
		//pq alguns contratos foram inseridos incorretamente ate 2019. CAso daqueles que tem Cessao de Uso na especie, quando deveriam estar no tipo
		if(!$isTpContrato){
			/*$dominioEspecies = new dominioEspeciesContrato ();
			 $colecao = $dominioEspecies->getDominioImportacaoPlanilha ();*/
			$colecao = dominioEspeciesContrato::getColecaoImportacaoPlanilha();
		}else{
			$colecao = dominioTipoContrato::getColecaoImportacaoPlanilhaExcecao();
		}

		$tamanho = count ( $colecao );
		// echo $tamanho . "<br>";
		// var_dump($colecao) . "<br>";
		$chaves = array_keys ( $colecao );
		// echo "<br>especie:$paramEspecie";

		for($i = 0; $i < $tamanho; $i ++) {
			$chave = $chaves [$i];
			$especie = $colecao [$chave];
				
			$mystring = $especie;
			// $mystring = $especie;
			// echo "<br>$mystring X $paramEspecie";
				
			// verifica se eh o tipo da especie em questao
			if (existeStr1NaStr2ComSeparador ( $paramEspecie, $mystring, false )) {
				$retorno = $chave;
				break;
			}
		}

		if ($retorno != null) {
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echo "<br>EXISTE<br>";
			}
		} else {
			// se nao conseguiu na especie, tenta no objeto
			if ($objeto != null) {
				$retorno = $this->getCdEspecieContrato ( $objeto, null,$isTpContrato);
			} else {
				if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
					echo "<br>NAO EXISTE $paramEspecie <br>";
				}
			}
		}

		// $mystring = utf8_decode($param);
		return $retorno;
	}
	
	function getDataLinhaImportacao($param) {
		$datahtml = null;
		if (isAtributoValido ( $param )) {
			$param = str_replace ( " ", "", $param );
			//echoo(" valor vindo planilha: $param ");
				
			if ($param != static::$CD_CONSTANTE_PENDENTE_IMPORTACAO && $param != static::$CD_CONSTANTE_DATA_INVALIDA) {
				
				$datahtml = substr ( $param, 3, 2 ) . "/" . substr ( $param, 0, 2 ) . "/" . (substr ( $param, 6, 4 ) + 2000);
				$isdatavalida = checkDataValida($datahtml);
				//echoo(" tentativa1: $datahtml ");
	
				if(!$isdatavalida){
					// trecho que serve para data de publicacao quando vier com o extrato de publicacao nao formatado em data
					//ou ultima tentativa de recuperar a data mal formatada
					$datahtml = getDataHtmlDoFinaldoTexto($param);
					$isdatavalida = checkDataValida($datahtml);
					//echoo(" tentativa2: $datahtml");
					if(!$isdatavalida){
						$datahtml = null;
					}
						
				}
			}
		}
	
		//echoo(" retorno: $datahtml ");
		return $datahtml;
	}	
	
	function getNumeroLinhaImportacao($param) {
		$retorno = "null";
		if ($param != null)
			$retorno = substr ( $param, 0, 3 );

			return $retorno;
	}
	function getAnoLinhaImportacao($param) {
		$retorno = "null";
		if ($param != null)
			$retorno = substr ( $param, 4, 2 ) + 2000;

			return $retorno;
	}
	
	function atualizarPessoasContrato() {
		
		echoo("Atualizando contratadas");

		$query = "SELECT ";
		$query .= vopessoa::getNmTabela () . "." . vopessoa::$nmAtrDoc;
		$query .= "," . vopessoa::getNmTabela () . "." . vopessoa::$nmAtrCd;
		$query .= "\n FROM " . vopessoa::getNmTabela ();
		$query .= "\n WHERE " . vopessoa::$nmAtrDoc . " IS NOT NULL";
		$query .= "\n GROUP BY " . vopessoa::$nmAtrDoc;
		$colecaoDocs = $this->consultarEntidade ( $query, false );
		$tam = count ( $colecaoDocs );
		echoo("NÃºmero de documentos registrados:" . $tam);

		$arrayDocs = array ();
		for($i = 0; $i < $tam; $i ++) {
				
			$doc = $colecaoDocs [$i] [vopessoa::$nmAtrDoc];
			$cdPessoa = $colecaoDocs [$i] [vopessoa::$nmAtrCd];
				
			$doc = new documentoPessoa ( $doc );
			$arrayDocs [$doc->getNumDoc ()] = $cdPessoa;
		}

		//var_dump($arrayDocs);

		$query = "SELECT * ";
		$query .= "\n FROM " . vocontrato::getNmTabela ();
		$query .= "\n WHERE " . vocontrato::$nmAtrDocContratadaContrato . " IS NOT NULL";
		$query .= "\n AND " . vocontrato::$nmAtrCdPessoaContratada . " IS NULL";
		$query .= "\n ORDER BY " . vocontrato::$nmAtrSqContrato;

		// echo $query;

		$colecaoContratos = $this->consultarEntidade ( $query, false );

		$tam = count ( $colecaoContratos );

		$qtdRegistros = 0;

		if(!isColecaoVazia($colecaoContratos)){
			for($i = 0; $i < $tam; $i ++) {
				try{
				$voContrato = new voContrato ();
				$voContrato->getDadosBanco ( $colecaoContratos [$i] );
				$docContrato = new documentoPessoa ( $voContrato->docContratada );
				$doc = $docContrato->getNumDoc ();

				if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
					echoo("<br>__________");
					echo "<br> Documento: " . $doc;
					echo "<br> Cd.Pessoa: " . $arrayDocs [$doc];
				}
				/*
				 * $key = array_search($doc, $arrayDocs);
				 * $key = in_array($doc, $arrayDocs);
				 *
				 * echo $key;
				 */

				$cdPessoa = $arrayDocs [$doc];
				if (($voContrato->cdPessoaContratada == null || $voContrato->cdPessoaContratada == "" || $voContrato->cdPessoaContratada == 0)
						&& $cdPessoa != null && $cdPessoa != "") {
							$voContrato->cdPessoaContratada = $cdPessoa;
							$voContrato->cdUsuarioUltAlteracao = constantes::$CD_USUARIO_BATCH;
							$this->alterarPorCima ( $voContrato );
								
							$qtdRegistros ++;
													
						}
						
				if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
					echoo("CONTRATO:: " . $voContrato->getCodigoContratoFormatado() . "|" .$voContrato->sqEspecie . " " . dominioEspeciesContrato::getDescricaoStatic($voContrato->cdEspecie));
				}
				
				}catch(Exception $ex){
					echoo("CONTRATO:: " . $voContrato->getCodigoContratoFormatado() . "|" .$voContrato->sqEspecie . " " . dominioEspeciesContrato::getDescricaoStatic($voContrato->cdEspecie));
					echoo($ex->getMessage());
				}
				
			}
		}

		//echoo("Removendo caracteres especiais...");
		//$this->removerCaracterEspecial();

		echo "<br>quantidade registros alterados:" . $qtdRegistros;
	}
	function atualizarNomesCaracteresEspeciais() {
		// a ideia aqui eh colocar a atualizacao do objeto e nome contratada
		// pra retirar os caracterees especiais
		; // $retorno = $this->cDb->atualizar($query);
	}
	/**
	 * monta a matriz de sequencial para o contrato especie passado como parametro
	 * para tanto eh necessario que os registros sejam listados por ordem de contrato
	 * @param string $matriz
	 * @param string $vocontrato
	 * @return number[]
	 */
	static function manterMatrizTpDocContratoSqEspecie($vocontrato) {
		$vocontratoTempMater = clone $vocontrato;
		/*$vocontratoTempMater->anoContrato = $vocontrato->anoContrato ;
		 $vocontratoTempMater->cdContrato = $vocontrato->cdContrato ;
		 $vocontratoTempMater->tipo = $vocontrato->tipo ;*/
		$vocontratoTempMater->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$vocontratoTempMater->sqEspecie = 1;
		// se o contrato for valido, mas nao tiver sequencial, vamos dar um sequencial
		//echoo("contrato eh nulo? " . $vocontrato->anoContrato . " a especie do contrato eh " . $vocontrato->sqEspecie);

		if ($vocontrato != null && $vocontrato->sqEspecie == null) {
				
			$chaveContratoEspecie = $vocontrato->getValorChaveLogica ();
			$chaveContratoEspecieMater = $vocontrato->getValorChaveMater ();
			$chaveContratoMater = $vocontratoTempMater->getValorChaveMater ();
			$isMesmoContrato = $chaveContratoEspecieMater == $chaveContratoMater;
			//verifica se eh do mesmo contrato, se nao, zera
			if (vocontrato::$matrizImportacao != null && $isMesmoContrato) {
				//$arrayChaves = array_keys ( vocontrato::$matrizImportacao );
				if (array_key_exists ( $chaveContratoEspecie, vocontrato::$matrizImportacao )) {
					$sqEspecie = vocontrato::$matrizImportacao [$chaveContratoEspecie];
					vocontrato::$matrizImportacao [$chaveContratoEspecie] = $sqEspecie + 1;
					//echoo("alterou o sequencial $chaveContratoEspecie para " . vocontrato::$matrizImportacao [$chaveContratoEspecie]);
				}else{
					//para o caso da especie nao existir na matriz
					vocontrato::$matrizImportacao[$chaveContratoEspecie] = 1;
					//echoo("incluiu para $chaveContratoEspecie sq 1");
				}
			} else {
				vocontrato::$matrizImportacao = array($chaveContratoEspecie => 1);
				//echoo("criou nova matriz para $chaveContratoEspecie");
			}
		}

		//return $matriz;
	}

	/**
	 * funcao usada para processar os dados informados por extenso para dados normalizados do contrato
	 * como ex o PL, quando eh traduzido em cd e ano e mod
	 * @throws excecaoFimImportacaoContrato
	 * @throws excecaoGenerica
	 * @param vocontrato $vo
	 * @return vocontrato
	 */
	function setDadosNormalizados($vo) {
		//$vo = new vocontrato();
		//nao se trata mais de importacao da planilha				
		$importacao = "N";
		$registro = consultarPessoaDocumento($vo->docContratada);
		$cdPessoa = $registro[vopessoa::$nmAtrCd];
		$nmPessoa = $registro[vopessoa::$nmAtrNome];
		
		$retorno = $vo;
		 	// corrige os tipos de dados
		$retorno->cdPessoaContratada = $cdPessoa;
		//pega nome mais recente da contratada
		$retorno->contratada = $nmPessoa;
			
		$retorno->objeto = getStringImportacaoCaracterEspecial ( $retorno->objeto );
		$retorno->gestor = getStringImportacaoCaracterEspecial ( $retorno->gestor );	
		
		setProcLiciContratoFormatado($retorno);
				
	 	// echo "<br> VALOR GLOBAL: " . $retorno->vlGlobal;
	 	// echo "<br> VALOR vlMensal: " . $retorno->vlMensal;
	 	$retorno->vlGlobal = $this->getDecimalLinhaImportacao ( $retorno->vlGlobal );
	 	$retorno->vlMensal = $this->getDecimalLinhaImportacao ( $retorno->vlMensal );
	 	
	 	$retorno->linkDoc = getDocLinkMascaraImportacao ( $retorno->linkDoc );
	 	$retorno->linkMinutaDoc = getDocLinkMascaraImportacao ( $retorno->linkMinutaDoc );	 	 
	 	//getEnderecoArquivoAInserirBase($retorno);
	 	
	 	//throw new excecaoGenerica($vo->dtGarantiaInicialSQL . " " .$vo->dtGarantiaFinalSQL );
				
	 	return $retorno;	
	}
	
	function getVOImportacaoPlanilha($tipo, $linha) {
		$tpContrato = $linha ["A"];
		
		if ($tpContrato == trim ( static::$CD_CONSTANTE_FIM_IMPORTACAO )) {
			throw new excecaoFimImportacaoContrato ();
		}

		$numero = $linha ["B"];
		$ano = $linha ["B"];
		$especie = $linha ["D"];
		//pega antes para validacoes anteriores
		if ($tipo != "V") {
			// contrato/profisco
			$nomeContratada = $linha ["O"];
		} else {
			// convenio
			$nomeContratada = $linha ["M"];
		}

		$dtAlteracao = $linha ["E"];
		$objeto = $linha ["F"];
		
		$cancelado = "CANCELADO";
		$isCancelado = existeStr1NaStr2($cancelado, $especie) || $nomeContratada == $cancelado || $objeto == $cancelado;		
		if($isCancelado){
			throw new excecaoGenerica("Contrato CANCELADO.");
		}
		
		$gestorPessoa = $linha ["G"];
		$linkDoc = $linha [vocontrato::$nmAtrLinkDoc];
		$linkMinutaDoc = $linha [vocontrato::$nmAtrLinkMinutaDoc];
		
		if ($tipo != "V") {
			// contrato/profisco
			$gestor = $linha ["H"];
			
			$valorGlobal = $linha ["J"];
			$valorMensal = $linha ["I"];
			$processoLic = $linha ["K"];
			$modalidadeLic = $linha ["L"];
			$dtAssinatura = $linha ["M"];
			$dataPublic = $linha ["N"];
			//$nomeContratada = $linha ["O"];
			$docContratada = $linha ["P"];
			
			$dtVigenciaInicio = $linha ["Q"];
			$dtVigenciaFim = $linha ["R"];
			$sqEmpenho = $linha ["T"];
			// $sqEmpenho = $linha ["S"];
			$tpAutorizacao = $linha ["U"];
			// $tpAutorizacao = $linha ["T"];
			// $inLicom = $linha ["V"];
			$obs = $linha ["V"];
		} else {
			// convenio
			$gestor = null;
			
			$valorGlobal = $linha ["H"];
			$valorMensal = null;
			// $processoLic = $linha ["H"];
			$modalidadeLic = $linha ["J"];
			$dtAssinatura = $linha ["K"];
			$dataPublic = $linha ["L"];
			//$nomeContratada = $linha ["M"];
			$docContratada = $linha ["N"];
			
			$dtVigenciaInicio = $linha ["O"];
			$dtVigenciaFim = $linha ["P"];
			
			if ($tipo == "V")
				$sqEmpenho = $linha ["R"];
			else
				$sqEmpenho = $linha ["Q"];
			
			$tpAutorizacao = null;
			// $inLicom = $linha ["S"];
			$obs = $linha ["S"];
		}
		
		// recupera o sequencial da especie (aditivo, apostilamento) quando existir
		$sqEspecie = substr ( $especie, 0, 3 );
		$indiceEspecie = getIndicePosteriorAoUltimoNumeroAPartirDoComeco ( $sqEspecie );
		$sqEspecie = substr ( $sqEspecie, 0, $indiceEspecie );
		// recuperar a especie propriamente dita
		// $cdEspecie = $this->getCdEspecieContrato ( $especie, $objeto );
		$cdEspecie = $this->getCdEspecieContrato ( $especie );
		
		// pega tp contrato que esteja na especie apenas excepcionalmente
		// casos de contratos que foram cadastrados incorretamente. Em 2020 isso nao deve mais ocorrer
		$tpContratoEspecie = $this->getTpContratoNaEspecie ( $especie );
		// se tpContratoEspecie nao for nulo, quer dizer que o tipo esta na especie e ele deve prevalecer
		if ($tpContratoEspecie != null) {
			$tipo = $tpContratoEspecie;
		}
		
		$situacao = "null";
		$dtProposta = "null";
		$cdGestor = "null";
		$cdPessoaGestor = "null";
		$cdPessoaContratada = "null";
		
		$importacao = "S";
		// trata o valor do inlicom
		/*
		 * if ($inLicom == "OK")
		 * $inLicom = "S";
		 * else
		 * $inLicom = "N";
		 */
		
		$retorno = new vocontrato ();
		/*
		 * $retorno->cdContrato = $numero;
		 * $retorno->anoContrato = $ano;
		 */
		// corrige os tipos de dados
		$retorno->anoContrato = $this->getAnoLinhaImportacao ( $ano );
		$retorno->cdContrato = $this->getNumeroLinhaImportacao ( $numero );
		$retorno->tipo = $tipo;
		$retorno->especie = $especie;
		$retorno->cdEspecie = $cdEspecie;
		$retorno->linkDoc = getDocLinkMascaraImportacao ( $linkDoc );
		$retorno->linkMinutaDoc = getDocLinkMascaraImportacao ( $linkMinutaDoc );
		
		if ($sqEspecie != null) {
			$retorno->sqEspecie = $sqEspecie;
			// echoo("Encontrou sqEspecie $sqEspecie");
		} else {
			$retorno->sqEspecie = null;
			static::manterMatrizTpDocContratoSqEspecie ( $retorno );
			$retorno->sqEspecie = vocontrato::$matrizImportacao [$retorno->getValorChaveLogica ()];
			// echoo("Incluindo sequencial " . $retorno->sqEspecie . " para a especie " . dominioEspeciesContrato::getDescricao($cdEspecie));
		}
		
		// $retorno->objeto = $objeto;
		$retorno->objeto = getStringImportacaoCaracterEspecial ( $objeto );
		$retorno->nmGestorPessoa = $gestorPessoa;
		// $retorno->gestor = $gestor;
		$retorno->gestor = getStringImportacaoCaracterEspecial ( $gestor );
		
		$retorno->vlGlobal = $valorGlobal;
		$retorno->vlMensal = $valorMensal;
		if ($processoLic != null) {
			// $retorno->procLic = $processoLic;
			$retorno->procLic = getStringImportacaoCaracterEspecial ( $processoLic );
			
			try {
				$arrayProcLic = getArrayFormatadoLinhaImportacaoPorSeparador ( $processoLic );
				$retorno->cdProcLic = $arrayProcLic [0];
				$retorno->anoProcLic = $arrayProcLic [1];
				
				// pega o cdmodalidade no campo modalidade da planilha
				$retorno->cdModalidadeLic = dominioModalidadeProcLicitatorio::getChaveDeUmaStringPorExtenso ( $modalidadeLic, dominioModalidadeProcLicitatorio::getColecaoImportacaoPlanilha () );
				if ($retorno->cdModalidadeLic == null) {
					// se nao achar, busca no campo proclic
					$retorno->cdModalidadeLic = dominioModalidadeProcLicitatorio::getChaveDeUmaStringPorColecaoSimples ( $processoLic, dominioModalidadeProcLicitatorio::getColecaoImportacaoPlanilhaPorCodigoSimples () );
				}
			} catch ( excecaoNumProcLicImportacaoInvalido $exProcLic ) {
				if (static::$FLAG_PRINTAR_LOG_IMPORTACAO) {
					echoo ( $exProcLic->getMessage () );
				}
			} catch ( Exception $ex ) {
				if (static::$FLAG_PRINTAR_LOG_IMPORTACAO) {
					echoo ( $ex->getMessage () );
				}
			}
		}
		
		$retorno->modalidade = $modalidadeLic;
		$retorno->contratada = getStringImportacaoCaracterEspecial ( $nomeContratada );
		
		$documento = new documentoPessoa ( $docContratada );
		$retorno->docContratada = $documento->getNumDoc ();
		
		$retorno->empenho = $sqEmpenho;
		$retorno->tpAutorizacao = $tpAutorizacao;
		$retorno->licom = $inLicom;
		$retorno->obs = $obs;
		$retorno->importacao = $importacao;
		
		// corrige os tipos de dados
		$retorno->cdAutorizacao = $this->getCdAutorizacao ( $retorno->tpAutorizacao );
		// echoo("valor global:" . $valorGlobal);
		// echo "<br> VALOR GLOBAL: " . $retorno->vlGlobal;
		// echo "<br> VALOR vlMensal: " . $retorno->vlMensal;
		$retorno->vlGlobal = $this->getDecimalLinhaImportacao ( $retorno->vlGlobal );
		$retorno->vlMensal = $this->getDecimalLinhaImportacao ( $retorno->vlMensal );
		// echo "<br> VALOR GLOBAL: " . $retorno->vlGlobal;
		
		$retorno->dtAssinatura = $this->getDataLinhaImportacao ( $dtAssinatura );
		$retorno->dtPublicacao = $this->getDataLinhaImportacao ( $dataPublic );
		$retorno->dtVigenciaInicial = $this->getDataLinhaImportacao ( $dtVigenciaInicio );
		$retorno->dtVigenciaFinal = $this->getDataLinhaImportacao ( $dtVigenciaFim );
		
		/*
		 * $retorno->cdUsuarioInclusao = "null";
		 * $retorno->cdUsuarioUltAlteracao = "null";
		 */
		
		$retorno->cdUsuarioInclusao = constantes::$CD_USUARIO_BATCH;
		$retorno->cdUsuarioUltAlteracao = constantes::$CD_USUARIO_BATCH;
		
		/*
		 * echo "<br>data assinatura: " . $retorno->dtAssinatura;
		 * echo "<br>data dtVigenciaInicial: " . $retorno->dtVigenciaInicial;
		 * echo "<br>data dtVigenciaFinal: " . $retorno->dtVigenciaFinal;
		 */
		
		return $retorno;
	}

	function iniciarTabelaContrato(){
		$this->atualizarEntidade("drop table IF EXISTS contrato;");
		$this->atualizarEntidade(static::getSQLLimparTabelaContrato());
	}

	function removerCaracterEspecial(){
		echoo("Removendo caracteres especiais.");
		$this->atualizarEntidade(static::getSQLRemoveCaracteresEspeciais());
	}

	static function getSQLLimparTabelaContrato(){
		
		$sql = 
		"CREATE TABLE contrato (
				sq INT NOT NULL AUTO_INCREMENT,
				ct_exercicio INT NOT NULL,
				ct_numero INT NOT NULL,
				ct_tipo char(1) NOT NULL,
				ct_especie VARCHAR(50),
				ct_sq_especie INT DEFAULT 1 NOT NULL, -- indice do documento em questao (primeiro ou segundo apostilamento, por ex)
				ct_cd_especie CHAR(2) NOT NULL, -- especie do registro (mater, apostilamento, aditivo)
				ct_cd_situacao CHAR(2),
				ct_objeto LONGTEXT,
				ct_gestor_pessoa VARCHAR(300) ,
				pe_cd_resp INT ,
				ct_gestor VARCHAR(200) ,
				gt_cd INT ,
				ct_processo_lic VARCHAR(300),
				ct_cd_processo_lic INT,
				ct_ano_processo_lic INT,
				ct_cdmod_processo_lic CHAR(2),
				ct_modalidade_lic VARCHAR(300),
				ct_data_public VARCHAR(300),
				ct_dt_public DATE,
				ct_dt_assinatura DATE,
				ct_dt_vigencia_inicio DATE,
				ct_dt_vigencia_fim DATE,
				ct_dt_proposta DATE NULL,
				ct_contratada VARCHAR(300),
				pe_cd_contratada INT,
				ct_doc_contratada VARCHAR(30),
				ct_num_empenho VARCHAR(50),
				ct_tp_autorizacao VARCHAR(15),
				ct_cd_autorizacao INT,
				ct_in_licom CHAR(1),
				ct_in_importacao CHAR(1) DEFAULT 'N',
				ct_observacao LONGTEXT,
				ct_valor_global DECIMAL (14,4),
				ct_valor_mensal DECIMAL (14,4),
				ct_doc_link TEXT NULL,
				ct_doc_minuta TEXT NULL,
		
				dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
				dh_ultima_alt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
				cd_usuario_incl INT,
				cd_usuario_ultalt INT,
				in_desativado CHAR(1) NOT NULL DEFAULT 'N',
		
				CONSTRAINT pk PRIMARY KEY (sq, ct_exercicio, ct_numero, ct_tipo),
				UNIQUE KEY chave_logica_contrato (ct_exercicio, ct_numero, ct_tipo, ct_cd_especie, ct_sq_especie),
				CONSTRAINT fk_ct_gestor FOREIGN KEY ( gt_cd ) REFERENCES gestor (gt_cd)
				ON DELETE RESTRICT
				ON UPDATE RESTRICT,
				CONSTRAINT fk_ct_pessoa_resp FOREIGN KEY ( pe_cd_resp ) REFERENCES pessoa (pe_cd)
				ON DELETE RESTRICT
				ON UPDATE RESTRICT,
				CONSTRAINT fk_ct_pessoa_contratada FOREIGN KEY ( pe_cd_contratada ) REFERENCES pessoa (pe_cd)
				ON DELETE RESTRICT
				ON UPDATE RESTRICT
				);";
		
		return $sql;
	}

	static function getSQLRemoveCaracteresEspeciais(){
		$sql =
		//"quotestr(
		"UPDATE contrato SET
			ct_contratada = replace(replace(replace(replace(ct_contratada,'â','\"'),'â','\"'),'â','-'), '?','-'),
			ct_objeto = replace(replace(replace(replace(ct_objeto,'â','\"'),'â','\"'),'â','-'), '?','-'),
			ct_gestor = replace(replace(replace(replace(ct_gestor,'â','\"'),'â','\"'),'â','-'), '?','-'),
			ct_processo_lic = replace(replace(replace(replace(ct_processo_lic,'â','\"'),'â','\"'),'â','-'), '?','-')
			"
				;

				return $sql;

	}
	
	/**
	 * consulta funcao estatisticas da tela de consulta de contrato
	 * {@inheritDoc}
	 * @see dbprocesso::consultarTelaConsulta()
	 */
	function consultarEstatisticas($ano){
		$retorno = "";
		if($ano != null){
			$vo = new vocontrato();
			$nmTabela = $vo->getNmTabelaEntidade(false);
			$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic(false);
			//$nmTabelaDemandaSolicCompra = voDemandaPL::getNmTabelaStatic(false);
				
			$query .= " SELECT ";
			$query .= vocontrato::$nmAtrTipoContrato;
			$query .= ",COUNT(" . vocontrato::$nmAtrTipoContrato;
			$query .= ") AS " . vocontrato::$nmAtrNumQuantidade;
			$query .= ") FROM " . $nmTabela;
			/*$query .= "\n left JOIN " . $nmTabelaContratoInfo;
			$query .= "\n ON ";
			$query .= $nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
			$query .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
			$query .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
			*/
			$query .= " WHERE " 
					. vocontrato::$nmAtrAnoContrato ." = $ano ";
					//. " AND " . vocontrato::$nmAtrAnoContrato ." = $ano ";
			
			static::printarSQL($query);
		
			$retorno = parent::consultarEntidade ( $query, false);
		}
		
		return $retorno;
	}
	
	function consultarContratosNaoIncluidosPlanilha(){
		$retorno = "";
		
			$vo = new voDemandaContrato();
			$nmTabela = $vo->getNmTabelaEntidade(false);
			$nmTabelaContrato = vocontrato::getNmTabela();
			$nmTabelaDemanda = voDemanda::getNmTabela();
			$nmTabelaWPUsers = vousuario::getNmTabelaStatic ( false);
			
			//$nmTabelaDemandaSolicCompra = voDemandaPL::getNmTabelaStatic(false);
			$groupby = "$nmTabela." . voDemandaContrato::$nmAtrAnoContrato
			. ",$nmTabela." . voDemandaContrato::$nmAtrTipoContrato
			. ",$nmTabela." . voDemandaContrato::$nmAtrCdContrato
			. ",$nmTabela." . voDemandaContrato::$nmAtrCdEspecieContrato
			. ",$nmTabela." . voDemandaContrato::$nmAtrSqEspecieContrato;
			
			/*$arrayTermos = array(
					dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER,
					dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO,
					dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RERRATIFICACAO,
					dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO,
			);*/
			
			$arrayTermos = array_keys(dominioEspeciesContrato::getColecaoImportacaoPlanilha());
	
			$query .= " SELECT $nmTabela.*,  $nmTabelaWPUsers." . vousuario::$nmAtrName;
			$query .= " FROM " . $nmTabela;
			$query .= " INNER JOIN " . $nmTabelaDemanda;
			$query .= " ON $nmTabela." . voDemandaContrato::$nmAtrAnoDemanda . "= $nmTabelaDemanda.". voDemanda::$nmAtrAno;
			$query .= " AND $nmTabela." . voDemandaContrato::$nmAtrCdDemanda . "= $nmTabelaDemanda.". voDemanda::$nmAtrCd;
			
			//pega o usuario responsavel da UNCT
			$query .= "\n LEFT JOIN $nmTabelaWPUsers ";
			$query .= "\n ON ";
			$query .= "$nmTabelaDemanda." . voDemanda::$nmAtrCdPessoaRespUNCT . "=" . "$nmTabelaWPUsers." . vousuario::$nmAtrID;
								
			$query .= " WHERE "
			//. vousuario::$nmAtrID . "=12 AND "  
			. "$nmTabela." .  voDemandaContrato::$nmAtrCdEspecieContrato . "  IN (". getSQLStringFormatadaColecaoIN($arrayTermos, true).") AND " 
			. " NOT EXISTS (SELECT 'X' FROM " . $nmTabelaContrato 
			. " WHERE $nmTabela." . voDemandaContrato::$nmAtrAnoContrato . "= $nmTabelaContrato.". vocontrato::$nmAtrAnoContrato 
			. " AND $nmTabela." . voDemandaContrato::$nmAtrTipoContrato . "= $nmTabelaContrato.". vocontrato::$nmAtrTipoContrato
			. " AND $nmTabela." . voDemandaContrato::$nmAtrCdContrato . "= $nmTabelaContrato.". vocontrato::$nmAtrCdContrato
			. " AND $nmTabela." . voDemandaContrato::$nmAtrCdEspecieContrato . "= $nmTabelaContrato.". vocontrato::$nmAtrCdEspecieContrato
			. " AND $nmTabela." . voDemandaContrato::$nmAtrSqEspecieContrato . "= $nmTabelaContrato.". vocontrato::$nmAtrSqEspecieContrato
			. ")\n";
			
			//$query .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrSituacao . " NOT IN (". getSQLStringFormatadaColecaoIN(array_keys(dominioSituacaoDemanda::getColecaoFechada())).") ";
			$query .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrAno . " >= 2020 ";
			$query .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "= 'N' ";
			
			$usulogado = getIdUsuarioLogado();
			if(!isUsuarioAdmin() && $usulogado != null){
				$usuUNCT = "$nmTabelaDemanda." . voDemanda::$nmAtrCdPessoaRespUNCT;
				$query .= " AND ($usuUNCT IS NULL OR $usuUNCT = $usulogado) ";
			}
						
			$query .= " group by $groupby";
			$arrayGroupby = array(voDemandaContrato::$nmAtrAnoContrato . " DESC ",
					voDemandaContrato::$nmAtrTipoContrato,
					voDemandaContrato::$nmAtrCdContrato,
					voDemandaContrato::$nmAtrCdEspecieContrato,
			);
			//$orderby = voDemanda::$nmAtrDtReferencia . " DESC, " . voDemanda::$nmAtrCdPessoaRespUNCT . " ASC, "; 
			$query .= " order by $orderby". getSQLStringFormatadaColecaoIN($arrayGroupby);
						
		static::printarSQL($query);	
		$retorno = parent::consultarEntidade ( $query, false);	
	
		return $retorno;
	}
	
	static function getQueryDadosComplementaresControleInterno($nmTabelaPrincipal, $nmTabContratoDadosComplementares, $joinTabs = "\n LEFT JOIN ", $queryAdicionalWhereInterno=null, $mantendoFiltroGeral = true){
		$nmTabContratoComplementar = "TAB_CONTRATO_DADOS_COMPLEMENTARES_XXX";
		$nmTabContratoCompleTAPRAZO= $nmTabContratoComplementar . "TA_PRAZO";
		$nmTabContratoCompleTAVALOR = $nmTabContratoComplementar . "TA_VALOR";
		$nmTabContratoCompleAPOST = $nmTabContratoComplementar . "APOSTILAMENTO";
	
		$campo_subst = constantes::$CD_CAMPO_SUBSTITUICAO;
	
		if($queryAdicionalWhereInterno != null){
			if(!$mantendoFiltroGeral ){
				$campo_subst = " WHERE ";
			}else{
				//acrescenta o query adicional e mantem o campo substituicao pra substituir o filtro interno, quando necessario
				//o query externo ja terah o WHERE
				$queryAdicionalWhereInterno = " AND $queryAdicionalWhereInterno ";
			}
			$queryAdicionalWhereInterno = $campo_subst . " " . $queryAdicionalWhereInterno;
		}
	
		$nmTabContratoInterna = vocontrato::getNmTabela();
		$groupbyinterno = $nmTabContratoInterna . "." . vocontrato::$nmAtrAnoContrato . "," . $nmTabContratoInterna . "." . vocontrato::$nmAtrCdContrato . "," . $nmTabContratoInterna . "." . vocontrato::$nmAtrTipoContrato;
		
		/* SELECT ct_exercicio, ct_numero, ct_tipo,
             GROUP_CONCAT(DISTINCT ct_num_empenho
                          ORDER BY ct_num_empenho DESC SEPARATOR ";")
            FROM contrato
            GROUP BY ct_exercicio, ct_numero, ct_tipo;*/
		
		$atributodadosempenho = "GROUP_CONCAT(DISTINCT ".vocontrato::$nmAtrNumEmpenhoContrato."
				ORDER BY ct_num_empenho DESC SEPARATOR \";\")";		
	
		$queryJoin .= " $joinTabs (SELECT " . $groupbyinterno;
		$queryJoin .= ", $atributodadosempenho AS " . filtroManterContrato::$NmColNumEmpenhosConcatenado;
		$queryJoin .= " FROM $nmTabContratoInterna $queryAdicionalWhereInterno $strFiltroAdicional GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabContratoComplementar;			
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPrincipal . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoComplementar . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoComplementar . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoComplementar . "." . vocontrato::$nmAtrTipoContrato;
	
		$strFiltroAdicionalLAI = "";
		$where = "where";
		if(!existeStr1NaStr2($where, $queryAdicionalWhereInterno, false, true) 
				&& !existeStr1NaStr2($where, $strFiltroAdicional, false, true)){
					$strFiltroAdicionalLAI = " WHERE ";
		}else{
			$sqlconectorLAI = " AND ";
		}
		$strFiltroAdicionalLAI .= $sqlconectorLAI . vocontrato::$nmAtrInDesativado . "='N'";
		$strFiltroAdicionalLAI .= " \nAND ". vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL \n AND ";
		$arrayAtributos[]="COUNT(*)";
		$arrayAtributos[]=0;
		$sqlcoalesce = getSQLCOALESCE($arrayAtributos, filtroManterContrato::$NmColNumTAPrazo);
		$strFiltroComplemento = $strFiltroAdicionalLAI 
			. getSQLBuscarStringCampoSeparador(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia()), vocontrato::$nmAtrInCaracteristicas)
			. " \nAND ". vocontrato::$nmAtrCdEspecieContrato . "=". getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO);
		$queryJoin .= " $joinTabs (SELECT " . $groupbyinterno;
		$queryJoin .= ",$sqlcoalesce FROM $nmTabContratoInterna $queryAdicionalWhereInterno $strFiltroAdicional $strFiltroComplemento GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabContratoCompleTAPRAZO;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPrincipal . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoCompleTAPRAZO . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoCompleTAPRAZO . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoCompleTAPRAZO . "." . vocontrato::$nmAtrTipoContrato;

		$sqlcoalesce = getSQLCOALESCE($arrayAtributos, filtroManterContrato::$NmColNumTAValor);
		$strFiltroComplemento = $strFiltroAdicionalLAI 
			. getSQLBuscarStringCampoSeparador(array_keys(dominioCaracteristicasContrato::getColecaoAlteraValorContrato()), vocontrato::$nmAtrInCaracteristicas)
			. " \nAND ". vocontrato::$nmAtrCdEspecieContrato . "=". getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO);
		$queryJoin .= " $joinTabs (SELECT " . $groupbyinterno;
		$queryJoin .= ",$sqlcoalesce FROM $nmTabContratoInterna $queryAdicionalWhereInterno $strFiltroAdicional $strFiltroComplemento GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabContratoCompleTAVALOR;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPrincipal . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoCompleTAVALOR . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoCompleTAVALOR . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoCompleTAVALOR . "." . vocontrato::$nmAtrTipoContrato;

		$strFiltroComplemento = $strFiltroAdicionalLAI . vocontrato::$nmAtrCdEspecieContrato ."=". getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO);		
		$sqlcoalesce = getSQLCOALESCE($arrayAtributos, filtroManterContrato::$NmColNumApostilamentos);
		$queryJoin .= " $joinTabs (SELECT " . $groupbyinterno;
		$queryJoin .= ",$sqlcoalesce FROM $nmTabContratoInterna $queryAdicionalWhereInterno $strFiltroAdicional $strFiltroComplemento GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabContratoCompleAPOST;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPrincipal . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoCompleAPOST . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoCompleAPOST . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaPrincipal." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoCompleAPOST . "." . vocontrato::$nmAtrTipoContrato;
		
		return $queryJoin;
	}
	
	
	/**
	 * OPERACOES COM A PLANILHA
	 */
	 static function getCaminhoArquivoPlanilha($tipoContrato){
	 	$retorno = caminho."planilha/";
	 	if($tipoContrato == dominioTipoContrato::$CD_TIPO_CONTRATO
	 			|| $tipoContrato == dominioTipoContrato::$CD_TIPO_CONVENIO){
	 		$retorno .= static::$NM_ARQUIVO_PLANILHA_CONTRATOS;	 		
	 	}else if($tipoContrato == dominioTipoContrato::$CD_TIPO_PROFISCO){
	 		$retorno .= static::$NM_ARQUIVO_PLANILHA_CONTRATOS_PROFISCO;
	 	}
	 	
	 	return $retorno;
	}
	
	static function getNomePlanilhaAtiva($tipoContrato){
		if($tipoContrato == dominioTipoContrato::$CD_TIPO_CONTRATO){
			$retorno = static::$NM_PLANILHA_CONTRATOS;
		}else if($tipoContrato == dominioTipoContrato::$CD_TIPO_CONVENIO){
			$retorno = static::$NM_PLANILHA_CONVENIOS;
		}
		 
		return $retorno;
	}	
	
}
?>