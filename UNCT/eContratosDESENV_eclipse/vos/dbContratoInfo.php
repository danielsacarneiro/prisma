<?php
include_once (caminho_lib . "dbprocesso.obj.php");
class dbContratoInfo extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
	    //static::$FLAG_PRINTAR_SQL = true;
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPessoaGestor = filtroManterContratoInfo::$NmTabelaPessoaGestor;
		$nmTabelaPessoaFiscal = filtroManterContratoInfo::$NmTabelaPessoaFiscal;
		
		$nmTabelaContratoMATER = "nmTabelaContratoMATER";
		$nmTabelaContratoAtual = filtroConsultarContratoConsolidacao::$NmTabContratoATUAL;
		$nmTabelaContratoInfoRerra = voContratoInfo::$NM_TABELA_RERRA;
		$nmTabOrgao = vogestor::getNmTabela();
		$nmTabOrgaoInterveniente = $nmTabOrgao . "_INTERV";
		$nmTabOrgaoARP= $nmTabOrgao . "_ARP";

		$colecaoAtributoCoalesceNmPessoa = array(
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
				$nmTabelaContratoAtual . "." . vocontrato::$nmAtrContratadaContrato,
		);

		$colecaoAtributoAutorizacaoCoalesce = array(
				$nmTabela . "." . voContratoInfo::$nmAtrCdAutorizacaoContrato,
				$nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdAutorizacaoContrato,
		);
		
		$arrayDsORgaoARP = array("$nmTabOrgaoARP.".vogestor::$nmAtrSigla, "$nmTabOrgaoARP.".vogestor::$nmAtrDescricao);

		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				getSQLCOALESCE($colecaoAtributoAutorizacaoCoalesce,voContratoInfo::$nmAtrCdAutorizacaoContrato),
				$nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdAutorizacaoContrato,
				$nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdModalidadeProcessoLicContrato,
				$nmTabelaContratoAtual . "." . vocontrato::$nmAtrProcessoLicContrato,
				$nmTabelaContratoAtual . "." . vocontrato::$nmAtrVlMensalContrato,
		        $nmTabelaContratoAtual . "." . vocontrato::$nmAtrVlGlobalContrato,
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc,
		        $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrEmailSEI,
				//$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
				getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome),
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . " AS " . voContratoInfo::$nmAtrCdPessoaGestor,
				//REMOVER ATRIBUTO NO FUTURO E USAR O PROXIMO
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrNome . " AS " . voContratoInfo::$IDREQNmPessoaGestor,
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrNome . " AS " . filtroManterContratoInfo::$NmColNomeGestor,
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrEmail . " AS " . filtroManterContratoInfo::$NmColEmailGestor,
				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrDoc . " AS " . filtroManterContratoInfo::$NmColDocGestor,
				$nmTabelaPessoaGestor . "." . voorgao::$nmAtrDescricao . " AS " . filtroManterContratoInfo::$NmColDsOrgaoGestor,

				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . " AS " . voContratoInfo::$nmAtrCdPessoaFiscal,
				//REMOVER ATRIBUTO NO FUTURO E USAR O PROXIMO
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrNome . " AS " . voContratoInfo::$IDREQNmPessoaFiscal,
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrNome . " AS " . filtroManterContratoInfo::$NmColNomeFiscal,
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrEmail . " AS " . filtroManterContratoInfo::$NmColEmailFiscal,
				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrDoc . " AS " . filtroManterContratoInfo::$NmColDocFiscal,
				$nmTabelaPessoaFiscal . "." . voorgao::$nmAtrDescricao . " AS " . filtroManterContratoInfo::$NmColDsOrgaoFiscal,

				"$nmTabelaContratoInfoRerra." . voContratoInfo::$NmColNumRerra,

				"$nmTabOrgaoInterveniente." . vogestor::$nmAtrDescricao . " AS " . filtroManterContratoInfo::$NmColDsOrgaoInterveniente,		        
		        getSQLCOALESCE($arrayDsORgaoARP, filtroManterContratoInfo::$NmColDsOrgaoARP),
		        
		        "$nmTabelaContratoMATER." . vocontrato::$nmAtrIdRemessaTCE . " AS " . filtroManterContrato::$NmColIdRemessaTCEMater,
		        "$nmTabelaContratoMATER." . vocontrato::$nmAtrObjetoContrato,
		);

		$arrayJoinContratoAtual = array($nmTabela, $nmTabelaContratoAtual, "\n LEFT JOIN ");
		//alteracao feita em 06/08/2026 porque nao estava retornando quando o contrato ainda nao tinha vigencia valida
		//para retornar pelo menos o mater
		$arrayJoinContratoAtual[6]=false;
		$sqlJoinTabelaContratoAtual = static::getQueryContratoTermoAtualArray($arrayJoinContratoAtual);
		$queryJoin .= $sqlJoinTabelaContratoAtual;
		
		/*$trazerVigentes=getAtributoComoBooleano($parray[5]);
		$comVigenciaValida=getAtributoComoBooleano($parray[6], true);
		sdfsd sd s*/
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaContrato $nmTabelaContratoMATER "; 
		$queryJoin .= "\n ON $nmTabelaContratoMATER." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . voContratoInfo::$nmAtrAnoContrato;		
		$queryJoin .= "\n AND $nmTabelaContratoMATER." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . voContratoInfo::$nmAtrTipoContrato;
		$queryJoin .= "\n AND $nmTabelaContratoMATER." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . voContratoInfo::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaContratoMATER." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		$queryJoin .= "\n AND $nmTabelaContratoMATER." . vocontrato::$nmAtrInDesativado . "='N'";

		$queryJoin .= static::getJoinTabelaPessoaGestao($nmTabelaContratoAtual, $nmTabelaPessoaContrato, vocontrato::$nmAtrCdPessoaContratada);
			
		$queryJoin .= static::getJoinTabelaPessoaGestao($nmTabela, $nmTabelaPessoaGestor, voContratoInfo::$nmAtrCdPessoaGestor);
		$queryJoin .= static::getJoinTabelaPessoaGestao($nmTabela, $nmTabelaPessoaFiscal, voContratoInfo::$nmAtrCdPessoaFiscal);


		$queryJoin .= "\n LEFT JOIN $nmTabOrgao $nmTabOrgaoInterveniente";
		$queryJoin .= "\n ON $nmTabOrgaoInterveniente." . vogestor::$nmAtrCd . "=" . $nmTabela . "." . voContratoInfo::$nmAtrCdOrgaoInterveniente;

		$queryJoin .= "\n LEFT JOIN $nmTabOrgao $nmTabOrgaoARP";
		$queryJoin .= "\n ON $nmTabOrgaoARP." . vogestor::$nmAtrCd . "=" . $nmTabela . "." . voARP::$nmAtrCdOrgaoGestor;

		//indica se o contrato tem RERRA, para que seja chamada a atencao para qq alteracao contratual
		$dadosRerra = "$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato
		. "," . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato
		. "," . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato
		;

		$queryJoin .= "\n LEFT JOIN ";
		$queryJoin .= " (SELECT $dadosRerra, MAX(" . vocontrato::$nmAtrSqContrato . ") AS " . vocontrato::$nmAtrSqContrato
		. ", COUNT(*) AS " . voContratoInfo::$NmColNumRerra
		. " FROM $nmTabelaContrato";
		$queryJoin .= " WHERE " . vocontrato::$nmAtrCdEspecieContrato . " = " . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RERRATIFICACAO);
		$queryJoin .= " AND " . voContratoInfo::$nmAtrInDesativado . "='N'";
		$queryJoin .= " group by $dadosRerra) $nmTabelaContratoInfoRerra \n ON ";
		$queryJoin .= $nmTabela . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabelaContratoInfoRerra . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabelaContratoInfoRerra . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabelaContratoInfoRerra . "." . vocontrato::$nmAtrCdContrato;

		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}

	function consultarTelaConsulta($vo, $filtro, $ignorar1=null) {
		$isHistorico = $filtro->isHistorico;
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPessoaGestor = filtroManterContratoInfo::$NmTabelaPessoaGestor;
		$nmTabelaPessoaFiscal = filtroManterContratoInfo::$NmTabelaPessoaFiscal;

		$colecaoAtributoCoalesceNmPessoa = array(
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,
		);

		$arrayColunasRetornadas = array (
				"$nmTabela.". voContratoInfo::$nmAtrAnoContrato,
				"$nmTabela.". voContratoInfo::$nmAtrTipoContrato,
				"$nmTabela.". voContratoInfo::$nmAtrCdContrato,
				"$nmTabela.". voContratoInfo::$nmAtrDtProposta,
				"$nmTabela.". voContratoInfo::$nmAtrInSeraProrrogado,
				"$nmTabela.". voContratoInfo::$nmAtrInPrazoProrrogacao,
				"$nmTabela.". voContratoInfo::$nmAtrProcLicitatorio,
		        "$nmTabela.". voContratoInfo::$nmAtrCdClassificacao,
		        "$nmTabela.". voContratoInfo::$nmAtrCdRegramentoPL,
		    
				$filtro->getSqlAtributoCoalesceAutorizacao() . " AS " . filtroManterContratoInfo::$NmColAutorizacao,
				getSQLNmContratada(),
				//getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome),
				$nmTabelaContrato . "." . vocontrato::$nmAtrProcessoLicContrato,
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc,
		);

		if ($isHistorico) {
			$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
			$arrayColunasRetornadas[] = "$nmTabela.". voContratoInfo::$nmAtrSqHist;
			$arrayColunasRetornadas[] = $colunaUsuHistorico;
			/*$arrayColunasHistorico = array (
			 "$nmTabela.". voContratoInfo::$nmAtrSqHist,
			 $colunaUsuHistorico,
			 );
				
			$arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayColunasHistorico);*/
		}

		//$groupbyinterno = $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "," . $nmTabela . "." . vocontrato::$nmAtrCdContrato . "," . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$groupbyinterno = $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "," . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "," . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;

		$nmTabContratoInterna = vocontrato::getNmTabelaStatic ( false );
		$nmTabContratoSqMAX = "TAB_MAXCONTRATO";
		$queryJoin .= "\n LEFT JOIN ";
		$queryJoin .= " (SELECT " . $groupbyinterno . ", MAX(" . vocontrato::$nmAtrSqContrato . ") AS " . vocontrato::$nmAtrSqContrato . " FROM " . $nmTabContratoInterna;
		$queryJoin .= " WHERE " . vocontrato::$nmAtrContratadaContrato . " IS NOT NULL ";
		$queryJoin .= " GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabContratoSqMAX;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabela . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabContratoSqMAX . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabContratoSqMAX . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabela . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabContratoSqMAX . "." . vocontrato::$nmAtrTipoContrato;

		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrSqContrato . "=" . $nmTabContratoSqMAX . "." . vocontrato::$nmAtrSqContrato;

		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryJoin .= " AND $nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";

		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoaContrato $nmTabelaPessoaGestor";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . voContratoInfo::$nmAtrCdPessoaGestor;
		$queryJoin .= " AND $nmTabelaPessoaGestor." . vopessoa::$nmAtrInDesativado . "='N'";

		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoaContrato $nmTabelaPessoaFiscal";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . "=" . $nmTabela . "." . voContratoInfo::$nmAtrCdPessoaFiscal;
		$queryJoin .= " AND $nmTabelaPessoaFiscal." . vopessoa::$nmAtrInDesativado . "='N'";

		/*
		 * $arrayGroupby = array($nmTabela . "." . voContratoInfo::$nmAtrAnoContrato,
		 * $nmTabela . "." . voContratoInfo::$nmAtrCdContrato,
		 * $nmTabela . "." . voContratoInfo::$nmAtrTipoContrato
		 * );
		 *
		 * $filtro->groupby = $arrayGroupby;
		 */

		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}

	function consultarContratosSubstituidos($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new vocontrato();
		$isHistorico = $filtro->isHistorico;
		$nmTabelaContrato = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContratoSubstituido = $nmTabelaContrato . "_SUBSTITUIDO";
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
		$nmTabelaContratoInfoSubstituido = "$nmTabelaContratoInfo" . "_SUBSTITUIDO";
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaDemandaTram = voDemandaTramitacao::getNmTabelaStatic ( false );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );

		$colecaoAtributoCoalesceNmPessoa = array(
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,
		);

		$arrayColunasRetornadas = array (
				"$nmTabelaContratoInfo.". voContratoInfo::$nmAtrAnoContrato,
				"$nmTabelaContratoInfo.". voContratoInfo::$nmAtrTipoContrato,
				"$nmTabelaContratoInfo.". voContratoInfo::$nmAtrCdContrato,
				getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER) . " AS " . vocontrato::$nmAtrCdEspecieContrato,
				"1 AS " . vocontrato::$nmAtrSqEspecieContrato,
				getSQLNmContratada(true, false, vocontrato::$nmAtrContratadaContrato),
				"$nmTabelaContratoSubstituido.". vocontrato::$nmAtrDtVigenciaFinalContrato . " AS " . filtroManterContratoInfo::$NmColDtVigenciaFinalContratoSubstituido,
				"$nmTabelaContratoInfo.". voContratoInfo::$nmAtrInPrazoProrrogacao,
		);

		if ($isHistorico) {
			$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
			$arrayColunasHistorico = array (
					"$nmTabelaContrato.". vocontrato::$nmAtrSqHist,
					$colunaUsuHistorico,
			);

			$arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayColunasHistorico);
		}

		//liga a demanda ao contrato demanda, apenas MATER
		$queryJoin .= "\n INNER JOIN " . $nmTabelaDemandaContrato;
		$queryJoin .= "\n ON $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrTipoContrato . "=$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);

		//$NM_TAB_DEMANDASEI = "NM_TAB_DEMANDASEI";
		$NM_TAB_DEMANDASEI = voDemanda::getNmTabelaStatic(false);
		$chavedemanda = voDemanda::$nmAtrAno .",".voDemanda::$nmAtrCd.",".voDemanda::$nmAtrSituacao;
		$prtDemanda = voDemanda::$nmAtrProtocolo;
		$querySEIDemanda = "SELECT DISTINCT $chavedemanda,$prtDemanda FROM $nmTabelaDemanda ";
		$querySEIDemanda .= " WHERE ".voDemanda::$nmAtrInDesativado."='N'";
		$querySEIDemanda .= " UNION ";
		$querySEIDemanda .= "SELECT DISTINCT $nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrAno
		.",$nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrCd
		."," . voDemanda::$nmAtrSituacao
		.",$nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrProtocolo ." FROM $nmTabelaDemanda ";
		$querySEIDemanda .= " INNER JOIN $nmTabelaDemandaTram ";
		$querySEIDemanda .= " ON $nmTabelaDemanda.".voDemanda::$nmAtrAno." = $nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrAno;
		$querySEIDemanda .= " AND $nmTabelaDemanda.".voDemanda::$nmAtrCd." = $nmTabelaDemandaTram.".voDemandaTramitacao::$nmAtrCd;
		$querySEIDemanda .= " WHERE ".voDemanda::$nmAtrInDesativado."='N'";

		//liga a demanda ao contrato substituto
		$queryJoin .= "\n INNER JOIN ($querySEIDemanda) $NM_TAB_DEMANDASEI";
		$queryJoin .= "\n ON $NM_TAB_DEMANDASEI." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
		$queryJoin .= "\n AND $NM_TAB_DEMANDASEI." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;

		//liga contrato com contratoinfo
		$queryJoin .= "\n INNER JOIN " . $nmTabelaContratoInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$NM_TAB_DEMANDASEI." . voDemanda::$nmAtrProtocolo . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrSEIContratoSubstituto;

		//PARA O CONTRATO SUBSTITUIDO TRAZ A MAIOR DATA DE FIM DE VIGENCIA
		$arraycolunasubs[] = vocontrato::$nmAtrAnoContrato;
		$arraycolunasubs[] = vocontrato::$nmAtrTipoContrato;
		$arraycolunasubs[] = vocontrato::$nmAtrCdContrato;
		$arraycolunasubs[] = vocontrato::$nmAtrCdPessoaContratada;
		$strcolunasubs = getSQLStringFormatadaColecaoIN($arraycolunasubs);
		$nmcolDtFimVigenciatermosubs = vocontrato::$nmAtrDtVigenciaFinalContrato;
		$querycontratosubstituido .= "SELECT $strcolunasubs, MAX($nmcolDtFimVigenciatermosubs) AS $nmcolDtFimVigenciatermosubs FROM $nmTabelaContrato ";
		$querycontratosubstituido .= " WHERE ".vocontrato::$nmAtrInDesativado. "='N'";
		//trara apenas os assinados
		$querycontratosubstituido .= " AND ".vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";
		$querycontratosubstituido .= " GROUP BY $strcolunasubs";

		$queryJoin .= "\n INNER JOIN ($querycontratosubstituido) $nmTabelaContratoSubstituido";
		$queryJoin .= "\n ON $nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato . "=$nmTabelaContratoSubstituido." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato . "=$nmTabelaContratoSubstituido." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato . "=$nmTabelaContratoSubstituido." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";

		/*$queryJoin .= "\n LEFT JOIN $nmTabelaContratoInfo $nmTabelaContratoInfoSubstituido";
		 $queryJoin .= "\n ON $nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato . "=$nmTabelaContratoSubstituido." . vocontrato::$nmAtrAnoContrato;
		 $queryJoin .= "\n AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato . "=$nmTabelaContratoSubstituido." . vocontrato::$nmAtrCdContrato;
		 $queryJoin .= "\n AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato . "=$nmTabelaContratoSubstituido." . vocontrato::$nmAtrTipoContrato;
		 $queryJoin .= "\n AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";*/

		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoSubstituido . "." . vocontrato::$nmAtrCdPessoaContratada;
		$queryJoin .= " AND $nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";

			
		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
	
	function consultarTelaConsultaConsolidacao($filtro, $isDashBoard=false) {
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new vocontrato();
		$vocontratoinfo = new voContratoInfo();
		$isHistorico = $filtro->isHistorico;
		//$isHistorico = false;
		$nmTabela = $vo->getNmTabelaEntidade ( false );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( $isHistorico );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaPessoaGestorContratoInfo = filtroManterContrato::$NM_TAB_PESSOA_GESTOR;
		$nmTabelaPessoaFiscalContratoInfo = filtroManterContrato::$NM_TAB_PESSOA_FISCAL;
		$nmTabelaOrgaoGestor = vogestor::getNmTabela();
		$nmTabelaOrgaoInterveniente = "TAB_INTERVENIENTE";
		$nmTabelaWPUsers = vousuario::getNmTabela();
	
		$nmTabContratoDemandaSubstituto = filtroConsultarContratoConsolidacao::$NmTabDemandaContratoSubstituto;
		$nmTabContratoSubstituto = filtroConsultarContratoConsolidacao::$NmTabContratoSubstituto;
		$nmTabContratoATUAL = $nmTabContratoMater = filtroConsultarContratoConsolidacao::$NmTabContratoConsolidado;
	
		//$nmTabDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );		

		$inAtributoSeraProrrogado = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInSeraProrrogado;
		$inPrazoProrrogacao = voContratoInfo::$nmAtrInPrazoProrrogacao;
		
		//faz as operacoes nas datas de vigencia
		$nmTempAtributoDtVigenciaInicio = "$nmTabContratoMater." . vocontrato::$nmAtrDtVigenciaInicialContrato;
		//corrige para o caso da data ser inserida em formato errado antigo da planilha
		$nmTempAtributoDtVigenciaInicio = getComparacaoWhereDataVigencia($nmTempAtributoDtVigenciaInicio);		
		$nmTempAtributoDtVigenciaFim = filtroConsultarContratoConsolidacao::getAtributoDtFimVigenciaConsolidacao("$nmTabContratoATUAL.".filtroConsultarContratoConsolidacao::$NmColDtFimVigencia);
		  
		$atributoProrrogavel = filtroConsultarContratoConsolidacao::getSQLComparacaoPrazoProrrogacao(dominioProrrogacaoFiltroConsolidacao::$CD_PRORROGAVEL, $nmTempAtributoDtVigenciaInicio, $nmTempAtributoDtVigenciaFim);
		$atributoProrrogavelExcepcional = filtroConsultarContratoConsolidacao::getSQLComparacaoPrazoProrrogacao(dominioProrrogacaoFiltroConsolidacao::$CD_PERMITE_EXCEPCIONAL, $nmTempAtributoDtVigenciaInicio, $nmTempAtributoDtVigenciaFim);				
			
		$isretornoValorAnual = $filtro->inConsultaValorAnualContrato == constantes::$CD_SIM;
		
		$nmAtributoVlMater_Global = "$nmTabContratoMater." . vocontrato::$nmAtrVlGlobalContrato;
		$nmAtributoVlMater_Mensal = "$nmTabContratoMater." . vocontrato::$nmAtrVlMensalContrato;
		
		$nmatribuloValorContrato = "$nmTabContratoATUAL." . filtroConsultarContratoConsolidacao::$NmColVlGlobalConsolidado;
		$nmatribuloValorMensalContrato = "$nmTabContratoATUAL." . filtroConsultarContratoConsolidacao::$NmColVlMensalConsolidado;
		$nmatribuloValorMensalContrato = getSQLCOALESCE(array($nmatribuloValorMensalContrato, $nmAtributoVlMater_Mensal), vocontrato::$nmAtrVlMensalContrato);
		
		/*if($isretornoValorAnual){
			$nmatribuloValorContrato = "$nmatribuloValorMensalContrato*12";
			$nmAtributoVlMater_Global = "$nmAtributoVlMater_Mensal*12";
		}*/
		
		$nmatribuloValorContratoSEmAlias = getSQLCOALESCE(array($nmatribuloValorContrato, $nmAtributoVlMater_Global));
		
		$pArrayNmAtributosSQL[] = $nmatribuloValorContratoSEmAlias;
		$pArrayNmAtributosSQL[] = $nmTempAtributoDtVigenciaInicio;
		$pArrayNmAtributosSQL[] = $nmTempAtributoDtVigenciaFim;
		
		$nmatribuloValorContratoSEmAlias = static::getSQLAtributoValorContratoConsolidado($pArrayNmAtributosSQL, $isretornoValorAnual);
		$nmatribuloValorContrato = $nmatribuloValorContratoSEmAlias . " AS " . vocontrato::$nmAtrVlGlobalContrato;
	
		$arrayColunasRetornadas = array (
				$nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato,
				$nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato,
				$nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato,
		        $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInEscopo,
				
				$nmTabContratoMater . "." . vocontrato::$nmAtrSqContrato . " AS " . filtroConsultarContratoConsolidacao::$NmColSqContratoMater,				
		        getSQLCOALESCE(array("$nmTabContratoATUAL." . filtroConsultarContratoConsolidacao::$NmColSqContratoAtual, "$nmTabContratoMater." . vocontrato::$nmAtrSqContrato),filtroConsultarContratoConsolidacao::$NmColSqContratoAtual),
				
				$nmTabContratoMater . "." . vocontrato::$nmAtrObjetoContrato,
				$nmTabContratoMater . "." . vocontrato::$nmAtrDtAssinaturaContrato,
				"$nmAtributoVlMater_Global AS " . filtroConsultarContratoConsolidacao::$NmColVlGlobalMater,
				"$nmAtributoVlMater_Mensal AS " . filtroConsultarContratoConsolidacao::$NmColVlMensalMater,
				voContratoInfo::$nmAtrProcLicitatorio . " AS " . vocontrato::$nmAtrProcessoLicContrato,
				
				$nmatribuloValorMensalContrato,
				$nmatribuloValorContrato,
				
				$nmTabContratoATUAL . "." . vocontrato::$nmAtrNumEmpenhoContrato,
		        $nmTabContratoATUAL . "." . vocontrato::$nmAtrCdPessoaContratada, 
		        getSQLCOALESCE(array(filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual, "$nmTabContratoMater." . vocontrato::$nmAtrCdEspecieContrato), filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual),
		        getSQLCOALESCE(array(filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual, "$nmTabContratoMater." . vocontrato::$nmAtrSqEspecieContrato), filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual),
	
				"$nmTabelaPessoaGestorContratoInfo." . vopessoa::$nmAtrNome . " AS " . vocontrato::$nmAtrGestorContrato,
				"$nmTabelaPessoaFiscalContratoInfo." . vopessoa::$nmAtrNome . " AS " . vocontrato::$nmAtrFiscalContrato,
				"$nmTabelaPessoaFiscalContratoInfo." . vopessoa::$nmAtrEmail . " AS " . filtroConsultarContratoConsolidacao::$NmColEmailFiscal,
				"$nmTabelaPessoaGestorContratoInfo." . vopessoa::$nmAtrEmail . " AS " . filtroConsultarContratoConsolidacao::$NmColEmailGestor,
				"$nmTabelaPessoaGestorContratoInfo." . vopessoa::$nmAtrTel . " AS " . filtroConsultarContratoConsolidacao::$NmColTelefoneGestor,
				"$nmTabelaOrgaoGestor." . vogestor::$nmAtrDescricao,
	
				" $nmTempAtributoDtVigenciaInicio AS " . filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia,
				" $nmTempAtributoDtVigenciaFim AS " . filtroConsultarContratoConsolidacao::$NmColDtFimVigencia,
				//repete as colunas para trazer com outro nome - usado na consulta por chave de contratoinfo quando precisar consolidar
				" $nmTempAtributoDtVigenciaInicio AS " . vocontrato::$nmAtrDtVigenciaInicialContrato,
				" $nmTempAtributoDtVigenciaFim AS " . vocontrato::$nmAtrDtVigenciaFinalContrato,
		        filtroConsultarContratoConsolidacao::$NmColDtInicioVigenciaAtual,
		        filtroConsultarContratoConsolidacao::$NmColInCaracteristicasConsolidado,
	
				getDataSQLDiferencaDias(getVarComoDataSQL(getDataHoje()), $nmTabContratoATUAL . "." . filtroConsultarContratoConsolidacao::$NmColDtFimVigencia) . " AS " . filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento,
	
				filtroConsultarContratoConsolidacao::getSQLQtdAnosVigenciaContrato(1, $nmTempAtributoDtVigenciaInicio, $nmTempAtributoDtVigenciaFim) . " AS " . filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnos,
				filtroConsultarContratoConsolidacao::getSQLPrazoProrrogacao(voContratoInfo::$nmAtrInPrazoProrrogacao, filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnosMaximo),
	
				"$atributoProrrogavel" . " AS " . filtroConsultarContratoConsolidacao::$NmColInProrrogavel,
				$atributoProrrogavelExcepcional . " AS " . filtroConsultarContratoConsolidacao::$NmColInProrrogacaoExcepcional,
	
				filtroConsultarContratoConsolidacao::getDataBaseReajuste($nmTabelaContratoInfo, $nmTabContratoATUAL) . "AS " . voContratoInfo::$nmAtrDtProposta,
  
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrIndiceReajuste,
				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrSEIContratoSubstituto,
				$inPrazoProrrogacao,
				$inAtributoSeraProrrogado,
				getSQLCASEBooleano(
						voContratoInfo::$nmAtrInPrazoProrrogacao . " IN (" . getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoExibirAlertaSeProrrog())
						. ") AND ($inAtributoSeraProrrogado = 'S' OR $inAtributoSeraProrrogado IS NULL)",
						getVarComoString(filtroConsultarContratoConsolidacao::$CD_ATENCAO),
						$inAtributoSeraProrrogado,
						filtroConsultarContratoConsolidacao::$NmColInSeraProrrogadoConsolidado),
				$filtro->getSqlAtributoCoalesceAutorizacao($nmTabContratoATUAL) . " AS " . filtroManterContratoInfo::$NmColAutorizacao,
				getSQLNmContratada(true, false, null, false, $nmTabContratoATUAL),				
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc,
		        //voDocumento::$nmAtrCdDocSEI,
		);

		$arrayColunasRetornadas[] = "SUM($nmatribuloValorContratoSEmAlias) OVER() AS " . filtroConsultarContratoConsolidacao::$NmColTotalizadorValorContrato;
		
		if ($isHistorico) {
			$arrayColunasRetornadas[] = "$nmTabelaContratoInfo.". voContratoInfo::$nmAtrSqHist;
		}
		
		if($isDashBoard){
		    $arrayColunasRetornadas[] = voContratoInfo::$nmAtrCdClassificacao;
		    $grupadoTpContrato = "$nmatribuloValorContratoSEmAlias) OVER(PARTITION BY ".vocontrato::$nmAtrTipoContrato;
		    
		    $arrayColunasRetornadas[] = "SUM($grupadoTpContrato) AS " . filtroConsultarContratoConsolidacao::$NmColDashBoardValor;
		    $arrayColunasRetornadas[] = "SUM($grupadoTpContrato,".voContratoInfo::$nmAtrCdClassificacao.") AS " . filtroConsultarContratoConsolidacao::$NmColDashBoardValorPorClass;
		    
		    $arrayColunasRetornadas[] = "COUNT($grupadoTpContrato) AS " . filtroConsultarContratoConsolidacao::$NmColDashBoardQTD;
		    $arrayColunasRetornadas[] = "COUNT($grupadoTpContrato,".voContratoInfo::$nmAtrCdClassificacao.") AS " . filtroConsultarContratoConsolidacao::$NmColDashBoardQTDPorClass;
		    
		}
	
		$nmTabContratoInterna = $nmTabela;
		/*** aqueeeeeeeeeeeeeeeeeeee **/
		$sqlJoinTabelaContratoAtual = dbContratoInfo::getQueryContratoTermoConsolidado(array($filtro));
		//echooAdmin($sqlJoinTabelaContratoAtual);
		$queryJoin .= " LEFT JOIN ($sqlJoinTabelaContratoAtual) $nmTabContratoATUAL ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
	
		$nmTabelaARP = voARP::getNmTabela();
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaARP;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrAno . "=$nmTabelaARP.". voARP::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrCd . "=$nmTabelaARP.". voARP::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaContratoInfo." . voARP::$nmAtrCdOrgaoGestor . "=$nmTabelaARP.". voARP::$nmAtrCdOrgaoGestor;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaARP." . voARP::$nmAtrInDesativado . "='N'";
	
		$istpconsultaDILC = $filtro->tipoConsulta == filtroConsultarContratoConsolidacao::$TP_CONSULTA_TRAZER_DADOS_PRORROG;
		$temDadosMensageriaSelecionado = $filtro->isTrazerDadosMensageria();
		if ($temDadosMensageriaSelecionado) {		    
			$arrayJoin[] = voMensageria::$nmAtrAnoContrato;
			$arrayJoin[] = voMensageria::$nmAtrTipoContrato;
			$arrayJoin[] = voMensageria::$nmAtrCdContrato;	
							
			$JoinMensageria .= static::getTabelaTemporariaRegistroMaximo(voMensageria::$nmAtrSq, $nmTabelaContratoInfo, new voMensageria(), $arrayJoin, " where " . voMensageria::$nmAtrInDesativado . "='N'");			
			$queryJoin .= "\n LEFT JOIN $JoinMensageria ";				
			$arrayColunasRetornadas[] = voMensageria::$nmAtrSEIProrrogacao;			
		}
	
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoaContrato $nmTabelaPessoaGestorContratoInfo ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaGestorContratoInfo . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor;
		$queryJoin .= " AND " . $nmTabelaPessoaGestorContratoInfo . "." . vopessoa::$nmAtrInDesativado . "= 'N'";
	
		//tabela que faz a relacao entre pessoa e orgao gestor
		$nmTabelaPessoaGestor = vopessoagestor::getNmTabela();
		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoaGestor ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaGestorContratoInfo . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd;
		//$queryJoin .= " AND $nmTabelaPessoaGestor." . vopessoa::$nmAtrInDesativado . "= 'N'";
	
		$queryJoin .= "\n LEFT JOIN $nmTabelaOrgaoGestor ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoagestor::$nmAtrCdGestor . "=" . $nmTabelaOrgaoGestor . "." . vogestor::$nmAtrCd;
	
		$nmtabOrgaoPai = filtroManterGestor::$NM_TABELA_ORGAOPAI;
		$queryJoin .= "\n LEFT JOIN $nmTabelaOrgaoGestor $nmtabOrgaoPai ";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaOrgaoGestor . "." . vogestor::$nmAtrCdPai . "=" . $nmtabOrgaoPai . "." . vogestor::$nmAtrCd;
		
		$queryJoin .= static::getJoinTabelaPessoaGestao($nmTabContratoATUAL, $nmTabelaPessoaContrato, vocontrato::$nmAtrCdPessoaContratada, "\n LEFT JOIN", true);
	
		$queryJoin .= dbContratoInfo::getJoinTabelaPessoaGestao($nmTabelaContratoInfo, $nmTabelaPessoaFiscalContratoInfo, voContratoInfo::$nmAtrCdPessoaFiscal);
	
		//PEGA A QTD DE DIAS SOMADAS DE ORDEM DE SUSPENSAO PRA ACRESCENTAR NO TERMO ATUAL
		//a ordem de suspensao so tera efeito na vigencia quando forem o termo atual
		//posto que, havendo TA posterior, este ja estara considerando o periodo alterado pela ordem de paralisacao
		//$queryJoin .= static::getQueryContratoOrdemParalisacao($nmTabContratoATUAL, $nmTabDadosOrdemParalisacao, " LEFT JOIN ");
	
		$queryJoin .= "\n LEFT JOIN " . filtroConsultarContratoConsolidacao::getSQLJoinNumPeriodoAnoParalisacao($nmTabContratoATUAL); 
	
		$nmTabDemandaContratoATUAL = filtroConsultarContratoConsolidacao::$NmTabDemandaContratoATUAL;
		//$filtro = new filtroConsultarContratoConsolidacao();
		//if($filtro->isConsultaFiltroPlanilhaExportarRealizada() || $filtro->isTrazerDadosDemandaContrato){
		$queryJoin .= static::getJoinTabelaContratoJoinDemandaSEI($nmTabDemandaContratoATUAL, true, false);
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . $nmTabContratoATUAL . "." . filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual;
		$queryJoin .= "\n AND ";
		$queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemandaContrato::$nmAtrSqEspecieContrato . "=" . $nmTabContratoATUAL . "." . filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual;		
	
		if($istpconsultaDILC){
			$nmTabelaEventualDemandaProrrog = "TABELA_DEMANDA_PRORROGACAO";
			//faz o join com eventual demanda de prorrogacao para o contrato atual
			$queryJoin .= " LEFT JOIN ("
					. filtroConsultarContratoConsolidacao::getSQLTabelaEventualDemandaProrrogacao($nmTabContratoATUAL, $nmTabDemandaContratoATUAL, false, false) . ") $nmTabelaEventualDemandaProrrog ";
					$queryJoin .= "\n ON ";
					$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrAnoContrato;
					$queryJoin .= "\n AND ";
					$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrTipoContrato;
					$queryJoin .= "\n AND ";
					$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrCdContrato;
					$queryJoin .= "\n AND ";
					$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemanda::$nmAtrDtReferencia . ">" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrDtAssinaturaContrato;
					//e que sejam diferentes da propria demanda do contrato atual
					$arrayBiAtributosEValoresETipo = array(
							"$nmTabelaEventualDemandaProrrog." . voDemandaContrato::$nmAtrAnoDemanda => "$nmTabDemandaContratoATUAL." . voDemandaContrato::$nmAtrAnoDemanda,
							"$nmTabelaEventualDemandaProrrog." . voDemandaContrato::$nmAtrCdDemanda => "$nmTabDemandaContratoATUAL." . voDemandaContrato::$nmAtrCdDemanda
					);
					//diferentes da demanda do contrato atual
					$queryJoin .= "\n AND " . getSQLComparacaoTupla($arrayBiAtributosEValoresETipo, "<>");
	
					$nmcolNomeResponsavel = "$nmTabelaWPUsers.".vousuario::$nmAtrName . " AS " . filtroConsultarContratoConsolidacao::$NmColNomeResponsavelContrato;
	
					$queryJoin .= "\n LEFT JOIN $nmTabelaWPUsers ";
					$queryJoin .= "\n ON ";
					$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemanda::$nmAtrCdPessoaRespUNCT . "=" . $nmTabelaWPUsers . "." . vousuario::$nmAtrID;
	
					$queryJoin .= "\n LEFT JOIN $nmTabelaOrgaoGestor $nmTabelaOrgaoInterveniente ";
					$queryJoin .= "\n ON ";
					$queryJoin .= $nmTabelaOrgaoInterveniente . "." . vogestor::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdOrgaoInterveniente;
	
					$arrayColunasRetornadas[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdOrgaoInterveniente;
					$arrayColunasRetornadas[] = "$nmTabelaOrgaoInterveniente." . vogestor::$nmAtrDescricao . " AS " . filtroConsultarContratoConsolidacao::$NmColDsOrgaoInterveniente;
					$arrayColunasRetornadas[] = "$nmTabContratoATUAL." . filtroConsultarContratoConsolidacao::$NmColDtExecucaoFinalConsolidado . " AS " . vocontrato::$nmAtrDtExecucaoFinalContrato;
					$arrayColunasRetornadas[] = $nmcolNomeResponsavel;
					$arrayColunasRetornadas[] = filtroConsultarContratoConsolidacao::$NmColSEIDemandaProrrog;
					$arrayColunasRetornadas[] = filtroConsultarContratoConsolidacao::$NmColCdSetorAtualDemandaProrrog;
					$arrayColunasRetornadas[] = filtroConsultarContratoConsolidacao::$NmColDtUltimaMovimentacaoDemanda;
					$arrayColunasRetornadas[] = filtroConsultarContratoConsolidacao::$NmColNomePreposto;
					$arrayColunasRetornadas[] = "$nmTabelaEventualDemandaProrrog.".voDemanda::$nmAtrTexto;
					$arrayColunasRetornadas[] = "$nmTabelaEventualDemandaProrrog.".voDemandaTramitacao::$nmAtrTexto;
					$arrayColunasRetornadas[] = "$nmTabelaEventualDemandaProrrog.".voDemanda::$nmAtrDtReferencia;
					$arrayColunasRetornadas[] = "$nmTabelaEventualDemandaProrrog.".voDemanda::$nmAtrSituacao;
					$arrayColunasRetornadas[] = voMensageria::$nmAtrObs;
		}else{
		    //INCLUSAO DOS DADOS DO APOIO APENAS PARA TESTE
		    /*$nmTabelaUsuarioApoioGEAC = "NM_TAB_USU_APOIO";
		    $queryJoin .= " LEFT JOIN $nmTabelaWPUsers $nmTabelaUsuarioApoioGEAC ";
		    $queryJoin .= "\n ON ";
		    $queryJoin .= $nmTabDemandaContratoATUAL . "." . voDemanda::$nmAtrCdPessoaRespApoio . "=" . $nmTabelaUsuarioApoioGEAC . "." . vousuario::$nmAtrID;
		    
		    $arrayColunasRetornadas[] = "NM_TAB_USU_APOIO.". vousuario::$nmAtrName . " AS " . filtroConsultarContratoConsolidacao::$NmColNomeUsuarioApoio;*/
			//inclui o atributo SEI na consulta normal			
			$arrayColunasRetornadas[] = "$nmTabDemandaContratoATUAL.".filtroConsultarContratoConsolidacao::$NmColSEIDemTramitacao;
		}
	
		//$filtro = new filtroConsultarContratoConsolidacao();
		$isDadosContratoSubstituto = getAtributoComoBooleano($filtro->inTrazerDadosContratoSubstituto);
		if($isDadosContratoSubstituto){
			$queryJoin .= static::getJoinTabelaContratoJoinDemandaSEI($nmTabContratoDemandaSubstituto, true, false);
			$queryJoin .= "\n ON ";
			$queryJoin .= "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrSEIContratoSubstituto . "=" . $nmTabContratoDemandaSubstituto . "." . filtroConsultarContratoConsolidacao::$NmColSEIDemTramitacao;
	
			$filtrointerno = vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
			$sqlJoinTabelaContratoSubst = static::getQueryContratoTermoAtualArray(
					array(
							$nmTabContratoDemandaSubstituto,
							$nmTabContratoSubstituto,
							"\n LEFT JOIN ",
							$filtrointerno,
							false,
							false,
							false,
							"subs")
					);
	
			$queryJoin .= $sqlJoinTabelaContratoSubst;
			$arrayColunasRetornadas[] = "$nmTabContratoSubstituto.". vocontrato::$nmAtrDtAssinaturaContrato . " AS ". filtroConsultarContratoConsolidacao::$NmColDtAssinaturaContratoSubstituto;
		}
	
		$trazerDadosDemanda = $filtro->cdTpDemandaContratoAtual != null;
		if($trazerDadosDemanda){
			$nmTabelaEventualDemandaProrrog = "TABELA_DEMANDA_PRORROGACAO";
			$nmTabelaUsuarioREspGEAC = "TABELA_USU_DEMANDA_PRORROG";
			$sqlDemanda = filtroConsultarContratoConsolidacao::getSQLTabelaEventualDemandaProrrogacao($nmTabContratoATUAL, null, false, false);
			//faz o join com eventual demanda de prorrogacao para o contrato atual
			$queryJoin .= " LEFT JOIN ($sqlDemanda) $nmTabelaEventualDemandaProrrog ";
			$queryJoin .= "\n ON ";
			$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemandaContrato::$nmAtrAnoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrAnoContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemandaContrato::$nmAtrTipoContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrTipoContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemandaContrato::$nmAtrCdContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrCdContrato;
			$queryJoin .= "\n AND ";
			$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemanda::$nmAtrDtReferencia . ">" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrDtAssinaturaContrato;
	
			$queryJoin .= " LEFT JOIN $nmTabelaWPUsers $nmTabelaUsuarioREspGEAC ";
			$queryJoin .= "\n ON ";
			$queryJoin .= $nmTabelaEventualDemandaProrrog . "." . voDemanda::$nmAtrCdPessoaRespUNCT . "=" . $nmTabelaUsuarioREspGEAC . "." . vousuario::$nmAtrID;
			
			$arrayColunasRetornadas[] = filtroConsultarContratoConsolidacao::$NmColCdSetorAtualDemandaProrrog;
			$arrayColunasRetornadas[] = "$nmTabelaUsuarioREspGEAC.". vousuario::$nmAtrName;
			$arrayColunasRetornadas[] = filtroConsultarContratoConsolidacao::$NmColSEIDemandaProrrog;
		}
	
		$cdCampoSubstituir = $filtro->getSQLTermoMaiorSqVigencia($nmTabContratoInterna, true, $filtro->tpVigencia);
		//substitui o sql no join do MAXCONTRATO
		//echo "\n " . $cdCampoSubstituir . "\n";
		$queryJoin = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, $cdCampoSubstituir . $filtro::$CD_CAMPO_SUBSTITUICAO, $queryJoin);
		//$queryJoin = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, $cdCampoSubstituir, $queryJoin);
	
		//varDumpAdmin($filtro);
		$groupbyinternoarray = voContratoInfo::getAtributosChavePrimariaComNomeTabela();
		$groupbyinterno = getSQLStringFormatadaColecaoIN($groupbyinternoarray); 
				
		$filtro->groupby = $groupbyinterno;	
		//echo $queryJoin;
		
		return parent::consultarMontandoQueryTelaConsulta ( $vocontratoinfo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
	
	
	function consultarDemandaTramitacaoContrato($filtro) {
		$nmTabela = voDemandaTramitacao::getNmTabelaStatic ( false );
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		$nmTabelaDemandaTramDoc = voDemandaTramDoc::getNmTabelaStatic ( false );
		$nmTabelaDocumento = voDocumento::getNmTabelaStatic ( false );
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic ( false );

		$nmTabelaUsuario = vousuario::getNmTabela ();

		$querySelect = "SELECT ";
		$querySelect .= $nmTabela . ".*,";
		$querySelect .= $nmTabelaDemanda . "." . voDemanda::$nmAtrTipo . ",";
		$querySelect .= $nmTabelaDemanda . "." . voDemanda::$nmAtrTpDemandaContrato . ",";
		$querySelect .= $nmTabelaDemanda . "." . voDemanda::$nmAtrTexto . ",";
		$querySelect .= $nmTabelaDocumento . ".*";
		$querySelect .= "," . $nmTabelaUsuario . "." . vousuario::$nmAtrName;
		$querySelect .= "  AS " . voDemanda::$nmAtrNmUsuarioInclusao;
		$queryFrom = " FROM " . $nmTabela;

		$queryFrom .= "\n INNER JOIN " . $nmTabelaDemanda;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
		$queryFrom .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;

		$queryFrom .= "\n INNER JOIN " . $nmTabelaUsuario;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaUsuario . "." . vousuario::$nmAtrID . "=" . $nmTabela . "." . voDemanda::$nmAtrCdUsuarioInclusao;

		$queryFrom .= "\n LEFT JOIN " . $nmTabelaDemandaTramDoc;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrAnoDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrAno;
		$queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrCdDemanda . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrCd;
		$queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrSqDemandaTram . "=" . $nmTabela . "." . voDemandaTramitacao::$nmAtrSq;

		$queryFrom .= "\n LEFT JOIN " . $nmTabelaDocumento;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrAnoDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrAno;
		$queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrCdSetorDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrCdSetor;
		$queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrTpDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrTp;
		$queryFrom .= "\n AND " . $nmTabelaDemandaTramDoc . "." . voDemandaTramDoc::$nmAtrSqDoc . "=" . $nmTabelaDocumento . "." . voDocumento::$nmAtrSq;

		$queryFrom .= "\n LEFT JOIN " . $nmTabelaDemandaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda;
		$queryFrom .= "\n AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda;

		return parent::consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
	}

	static function validarAutorizacaoBIDProfisco($vo) {
		//$vo = new voContratoInfo();
		$inCaracteristicas = $vo->inCaracteristicas;
		$ismaterprofisco = $vo->tipo == dominioTipoContrato::$CD_TIPO_PROFISCO;

		$isprofisco = $ismaterprofisco && existeChaveNoArray($vo->vopl->cdModalidade, dominioModalidadeProcLicitatorio::getColecaoPROFISCO());
		if($isprofisco){
			$autorizacaoBID = array_keys(dominioCaracteristicasContratoInfo::getColecaoMomentoValidacaoPROFISCO());
			$temAutorizacaoSelecionada = dominioCaracteristicasContratoInfo::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador($autorizacaoBID, $inCaracteristicas);

			if(!$temAutorizacaoSelecionada){
				throw new excecaoGenerica ( "Para contrato '".dominioTipoContrato::$DS_TIPO_PROFISCO."', necessário indicar o momento da autorização BID, se '"
						. dominioCaracteristicasContratoInfo::$DS_PROFISCO_EX_ANTE
						."' ou '"
						. dominioCaracteristicasContratoInfo::$DS_PROFISCO_EX_POST
						."'." );
			}
		}
	}

	static function validarDadosATA($vo){
		//$vo = new voContratoInfo();
		$docContratada = $vo->cdDocPessoaContratada;
		if(!isAtributoValido($docContratada)){
			throw new excecaoAtributoInvalido("Documento do fornecedor não pode ser nulo. Verifique se ele é exibido na tela e, caso contrário, atualize o contrato.");
		}
		$voarp = clone $vo->voarp;
		$temARP = $voarp != null && isAtributoValido($voarp->cd) && $voarp->cd != constantes::$CD_OPCAO_NENHUM_INTEIRO;
		if($temARP){
			$dbarp = new dbARP();
			try{
				$voarp = $dbarp->consultarPorChaveVO($voarp);
			}catch (excecaoChaveRegistroInexistente $exinexiste){
				throw new excecaoChaveRegistroInexistente("Erro ao consultar '".voARP::getTituloJSP()."' em '".voContratoInfo::getTituloJSP()."'.", $exinexiste);
			}
				
			//$voarp = new voARP();
			$docARP = $voarp->cdDocPessoaContratada;
			$arraydocs = explode(constantes::$CD_CAMPO_SEPARADOR, $docARP);
			$tam = sizeof($arraydocs);
			$ismultiplosfornecedores = $tam > 1;
			$isdocNAOvalido = $docContratada != $docARP; 
			if($ismultiplosfornecedores){
				$isdocNAOvalido = !in_array($docContratada, $arraydocs);
			}
			if($isdocNAOvalido){
				throw new excecaoGenerica("Fornecedor do contrato '$docContratada' não pode ser distinto daquele registrado '$docARP' na ARP|" . $voarp->getMensagemComplementarTelaSucesso());
			}

			$cdPLARP = intval($voarp->vopl->cd);
			$cdPL = intval($vo->vopl->cd);

			$anoPLARP = intval($voarp->vopl->ano);
			$anoPL = intval($vo->vopl->ano);

			if($cdPLARP != $cdPL
					|| $anoPLARP !=  $anoPL){
						//|| $voarp->vopl->cdOrgaoResponsavel !=  $vo->vopl->cdOrgaoResponsavel){
						$msgARP = $voarp->getMensagemComplementarTelaSucesso();
						$msgEx = "Verifique se a ARP '$msgARP' pertence ao PL informado ('$cdPL/$anoPL').";
						throw new excecaoGenerica($msgEx);
			}
				
			$inCaracteristicasARP = $voarp->inCaracteristicas;;
			$isATACorporativa = dominioCaracteristicasARP::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasARP::$CD_CONTRATO_ARP_CORPORATIVA, $inCaracteristicasARP);
				
			$array = $voarp->getValoresAtributosObrigatorios(false);
			static::validarDadosEntidadeArray($array);
		}

	}

	/**
	 *
	 * @param voContratoInfo $vo
	 * @param boolean $isPLObrigatorio
	 */
	static function validarDadosPNCP($vo) {
	    $contratopncp = $vo->contratoPNCP;
	    $isPNCPValido = isCodigoContratoPNCPValido($vo);
	    if(!$isPNCPValido){
	        throw new excecaoGenerica("Código contrato PNCP '$contratopncp' inválido.");	      
	    }
	    
	    $plcontratopncp = $vo->cdPlContratacaoPNCP;
	    $isPNCPContratacaoValido = isCodigoProcessoContratacaoPNCPValido($vo);
	    if(!$isPNCPContratacaoValido){
	        throw new excecaoGenerica("Código contratação PNCP '$plcontratopncp' inválido.");
	    }	    
	}
	
	/**
	 *
	 * @param voContratoInfo $vo
	 * @param boolean $isPLObrigatorio
	 */
	static function validarModalidadePL($vo) {
	    $cdmodalidade = $vo->vopl->cdModalidade;
	    $cdRegramento = $vo->cdRegramentoPL;
	    
	    if(!isAtributoValido($cdmodalidade)){
	        $cdmodalidade = $vo->cdModalidadePLTCE;
	    }
	    
	    /*if(isAtributoValido($cdmodalidade)){	    
	        $ismodalidadePROFISCO = existeItemNoArrayOuString($cdmodalidade, array_keys(dominioModalidadeProcLicitatorio::getColecaoPROFISCO()));
	        if($ismodalidadePROFISCO){
	            if($cdRegramento != dominioLeiRegramentoPL::$CD_LEI_BID_BIRD){
	                $dsmodalidade = dominioModalidadeProcLicitatorio::getDescricao($cdmodalidade);
	                $regramento = dominioLeiRegramentoPL::getDescricao($cdRegramento);
	                throw new excecaoAtributoInvalido("A modalidade da contratação '$dsmodalidade' não está de acordo com o regramento '$regramento' selecionado.", null, $vo);
	            }	             
	        }
	    }*/	
	    //Modalidade PROFISCO pode aceitar qq regramento de prorrogacao de forma subsidiaria	    
	    if(isAtributoValido($cdmodalidade)){
	        $ismodalidadePROFISCO = existeItemNoArrayOuString($cdmodalidade, array_keys(dominioModalidadeProcLicitatorio::getColecaoPROFISCO()));
	        if(!$ismodalidadePROFISCO){
	            dominioLeiRegramentoPL::validarRegramentoArtigoProrrogacao($cdRegramento, $vo->inPrazoProrrogacao);
	        }	       
	    }
	}

	/**
	 * 
	 * @param voContratoInfo $vo
	 * @param boolean $isPLObrigatorio
	 */
	static function validarGenerico(&$vo, $isPLObrigatorio=true) {
		//$vo = new voContratoInfo();
		setProcLiciContratoINFOFormatado($vo, true, $isPLObrigatorio);
		
		static::validarDadosPNCP($vo);
		static::validarModalidadePL($vo);
		//varDumpAdmin($vo->vopl);
		static::validarAutorizacaoBIDProfisco($vo);

		static::validarDadosATA($vo);

		$cdDispensa = $vo->vopl->cdDispensaArtigo;
		$isEmergencial = isAtributoValido($cdDispensa) && array_key_exists($cdDispensa, dominioDispensaLicitacao::getColecaoDispensaEmergencial());

		//$vo = new voContratoInfo();
		$vocontratomater = clone $vo->getVOContrato();
		$vocontratomater = getContratoMaterVO($vocontratomater, false);
		//$vocontratomater = new vocontrato();

		if($vocontratomater != null){
			$isMaterAssinado = isAtributoValido($vocontratomater->dtAssinatura);
		}
		$exigeDtLimite = $vo->isValidaDTProposta();
		if(!$isMaterAssinado && $exigeDtLimite){
			$dtLimiteAssinatura = $vo->dtLimiteContrato;
			if(!isAtributoValido($dtLimiteAssinatura)){
				throw new excecaoGenerica ( "Para contratos NÃO assinados, sob pena de perda do prazo para contratação, a data limite da contratação deve ser informada." );
			}
		}
		
		if($isEmergencial){
			//se for emergencial, ele eh substituto de algum contrato anterior
			$strSubstitutoDE= getContratoSubstituidoString($vo->getVOContrato());
			$temContratoSubstitutoDE = isAtributoValido($strSubstitutoDE);
			if(!$temContratoSubstitutoDE){
				throw new excecaoGenerica ( "Contrato emergencial '".dominioDispensaLicitacao::getDescricao($cdDispensa)."'.
						<br>Insira na função '".(new voContratoInfo())->getLinkPesquisa()."', para o contrato 'substituído/vencido/a vencer', a informação do PRESENTE contrato como substituto." );
			}
			
			$isNaoProrrog = in_array($vo->inPrazoProrrogacao, array_keys(dominioProrrogacaoContrato::getColecaoIMProrrogavel()));
			if(!$isNaoProrrog){
			    throw new excecaoAtributoInvalido("Indicador Prorrogação '".dominioProrrogacaoContrato::getDescricao($vo->inPrazoProrrogacao)."' inválida!
                    <br>Contrato emergencial não permite prorrogação." );			    
			}
		}

		if(isAtributoValido($vo->cdPessoaGestor)){
			$vopessoa = new vopessoa();
			$vopessoa->cd =	$vo->cdPessoaGestor;
			$dbPessoa = new dbpessoa();
			$registro = $dbPessoa->consultarPorChaveTela($vopessoa);
			$vopessoa->getDadosBanco($registro);
			//echo "vinculo" . $vopessoa->cdVinculo;
			if($vopessoa->cdVinculo != dominioVinculoPessoa::$CD_VINCULO_SERVIDOR){
				throw new excecaoGenerica ( "O gestor selecionado não possui vínculo de servidor. Atualize o cadastro em '".vopessoa::getTituloJSP()."'." );
			}
		}
				
		$ugEfisco = $vo->ugContratoEfisco;
		if(isAtributoValido($ugEfisco)){
		    $temUGEfisco = true;
			$cdUG = $vo->ugContratoEfisco;
			$tipoContrato = $vo->tipo;
			$colecaoUG = dominioTipoContrato::getColecaoUGContratoEfisco();
			$colecaoUGPorTipo = $colecaoUG[$tipoContrato];
			if($colecaoUGPorTipo != null && !in_array($cdUG, $colecaoUGPorTipo)){
			    throw new excecaoAtributoInvalido("UG do contrato efisco inválida! Esperado: " . getArrayComoStringCampoSeparador($colecaoUGPorTipo) . "| Informado: '$cdUG' .",null, $vo);
			}
		}
		
		$contratoPEI = $vo->contratoPEIntegrado;
		if(isAtributoValido($contratoPEI)){
		    if(!$temUGEfisco){
		        throw new excecaoAtributoInvalido("Informe o contrato Efisco principal.",null, $vo);
		    }		    
		    $array = explode("-", $contratoPEI);
		    $ugPEI = $array[2];
		    if(!is_numeric($ugPEI)){
		        $ugPEI = $array[3];
		    }
		    $ugPEI = trim($ugPEI);
		    $inCaracContratoInfo = $vo->inCaracteristicas;
		    $isFontesMultiplas = dominioCaracteristicasContratoInfo::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContratoInfo::$CD_CONTRATO_FONTES_MULTIPLAS, $inCaracContratoInfo);
		    
		    if($ugPEI != $ugEfisco && !$isFontesMultiplas){
		        throw new excecaoAtributoInvalido("A UG '$ugPEI' do contrato PEI não condiz com a UG Efisco '$ugEfisco'.", null, $vo);		        
		    }
		}		

		//$vo = new voContratoInfo();
		$inPendenciasstr = $inPendencias = $vo->inPendencias;
		if(isAtributoValido($inPendenciasstr)){
			if(!is_array($inPendencias)){
				$inPendencias = voentidade::getStringCampoSeparadorComoArray($inPendencias);
			}

			$temjustificativa = true;
			foreach ($inPendencias as $item){			    
			    $descricao = dominioAutorizacao::getDescricaoStatic($item, dominioAutorizacao::getColecaoPendencias());
			    $temjustificativa = existeItemNoArrayOuString($descricao, $vo->obs, FALSE);
			    if($item == dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO){
			        $temjustificativa = existePeloMenosUmItemNoArrayOuString(array("PEI", $item), $vo->obs);
			    }
			    
				if(!$temjustificativa){
					$msg = "Informe no campo 'observações' o motivo da indicação das pendências '$descricao', usando a palavra chave referente a cada setor.";
					throw new excecaoAtributoObrigatorio($msg);
				}
			}
		}
		
		$classificacao = $vo->cdClassificacao;
		$classeObjeto = $vo->cdClasseObjeto;
		if(isAtributoValido($classificacao)){
		    $isClassificacaoObjetoObrigatorio = in_array($classificacao, array_keys(dominioClassificacaoContratoRemessaTCE::getColecaoClassificacaoObjeto()));
		    $temobjetoclasse = isAtributoValido($classeObjeto);
		    
		    if($isClassificacaoObjetoObrigatorio){		        
		        $dsclasse = dominioClassificacaoObjetoObras_Engenharia::getDescricao($classeObjeto);
		        $dsclassificacao = dominioClassificacaoContrato::getDescricao($classificacao);		        
		        if(!$temobjetoclasse){
		            $msg = "A classificação '$dsclassificacao' exige inclusão da Classe/Natureza do objeto contratado.";
		            throw new excecaoAtributoObrigatorio($msg);
		        }else{
		            $colecaoValidarClassificacao = dominioClassificacaoObjetoObras_Engenharia::getColecaoPorClassificacao($classificacao);
		            
		            $isClasseObjetoValida = in_array($classeObjeto, array_keys($colecaoValidarClassificacao));
		            $levantarExcecao = !$isClasseObjetoValida;
		            if($levantarExcecao){
		                $msg = "A Classe/Natureza '$dsclasse' do Objeto de Obra não condiz com a classificação '$dsclassificacao' do contrato.";
		                throw new excecaoAtributoInvalido($msg);
		            }
		        }		        
		    }elseif($temobjetoclasse){
		        $msg = "Remova a Classe/Natureza do Objeto de Obra informada ao contrato.";
		        throw new excecaoAtributoInvalido($msg);		        
		    }
		}
		//throw new excecaoAtributoObrigatorio("CALMA valor booleano " . $levantarExcecao);
	}

	function incluir($vo){
		//$vo = new voContratoInfo();
		//throw new excecaoGenerica($message)ç
		if(!isAtributoValido($vo->inSeraProrrogado)){
			throw new excecaoAtributoObrigatorio("A inclusão de qualquer contrato exige indicação de que será prorrogado.");
		}
		static::validarGenerico($vo, false);
		return parent::incluir($vo);
	}

	/**
	 * @param vocontratoinfo $vo
	 * {@inheritDoc}
	 * @see dbprocesso::alterar()
	 */
	function alterar($vo){
	    
	    /*$vobase = $this->consultarPorChaveVO($vo);
	    throw new excecaoGenerica("Erro monitorado: informe ao Excelentissimo do sistema. <br>Dados PL: BASE(".$vobase->vopl->toString().") <br>Dados tela: " . $vo->vopl->toString());*/	    
	    
		static::validarGenerico($vo, false);		
		
		return parent::alterar($vo);
	}

	function incluirSQL($vo) {
		return $this->incluirQueryVO ( $vo );
	}
	
	/**
	 * 
	 * @param vocontratoinfo $vo
	 * @return string
	 */
	function getSQLValuesInsert($vo) {
		// $vo = new voContratoInfo();
		$retorno = "";
		$retorno .= $this->getVarComoNumero ( $vo->anoContrato ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdContrato ) . ",";
		$retorno .= $this->getVarComoString ( $vo->tipo ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdAutorizacao ) . ",";
		// $retorno.= $this-> getVarComoNumero($vo->situacao);
		// $retorno .= $this->getVarComoNumero ( dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA ) . ",";

		$retorno .= $this->getVarComoString ( $vo->obs ) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtProposta ) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtLimiteContrato) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtBaseReajuste) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->indiceReajuste) . ",";

		$retorno .= $this->getVarComoString ( $vo->inTemGarantia ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->tpGarantia ) . ",";

		$retorno .= $this->getVarComoNumero($vo->cdClassificacao) . ",";
		$retorno .= $this->getVarComoNumero($vo->cdClasseObjeto) . ",";
		$retorno .= $this->getVarComoString($vo->inCredenciamento) . ",";
		$retorno .= $this->getVarComoString($vo->inSeraProrrogado) . ",";
		$retorno .= $this->getVarComoString( $vo->inMaoDeObra ) . ",";
		$retorno .= $this->getVarComoNumero($vo->cdPessoaGestor) . ",";
		$retorno .= $this->getVarComoNumero($vo->cdPessoaFiscal) . ",";
		$retorno .= $this->getVarComoString($vo->inEscopo) . ",";
		$retorno .= $this->getVarComoString($vo->inVariosItens) . ",";
		$retorno .= $this->getVarComoNumero($vo->inPrazoProrrogacao). ",";
		$retorno .= $this->getVarComoNumero($vo->inEstudoTecnicoSAD). ",";
		$retorno .= $this->getVarComoString($vo->inPendencias). ",";
		$retorno .= $this->getVarComoString ( $vo->inCaracteristicas) . ",";
		$retorno .= $this->getVarComoString(voDemanda::getNumeroPRTSemMascara($vo->SEIContratoSubstituto)) . ",";
		$retorno .= $this->getVarComoNumero($vo->cdContratoEfisco) . ",";
		$retorno .= $this->getVarComoNumero($vo->anoContratoEfisco). ",";
		$retorno .= $this->getVarComoNumero($vo->ugContratoEfisco). ",";
		$retorno .= $this->getVarComoString($vo->contratoPEIntegrado). ",";

		//$vo = new voContratoInfo();
		$retorno .= $this->getVarComoString ( $vo->emailsAlternativosGestao). ",";

		$retorno .= $this->getVarComoString ( $vo->cdPlContratacaoRemessaTCE). ",";
		$retorno .= $this->getVarComoString ( $vo->plContratacaoPNCP). ",";
		$retorno .= $this->getVarComoString ( $vo->contratoPNCP). ",";
		$retorno .= $this->getVarComoNumero($vo->cdPlContratacaoPNCP). ",";
		$retorno .= $this->getVarComoNumero($vo->anoPlContratacaoPNCP). ",";
		$retorno .= $this->getVarComoNumero($vo->cdContratoPNCP). ",";
		$retorno .= $this->getVarComoNumero($vo->anoContratoPNCP). ",";		
		
		$retorno .= $this->getVarComoString ( $vo->procLicitatorio). ",";
		$vopl = $vo->vopl;
		//$vopl = $vo->vopl = new voProcLicitatorio();
		$retorno .= $this->getVarComoNumero($vopl->ano). ",";
		$retorno .= $this->getVarComoNumero($vopl->cd). ",";
		$retorno .= $this->getVarComoString ($vopl->cdModalidade). ",";
		$retorno .= $this->getVarComoNumero($vopl->numModalidade). ",";
		$retorno .= $this->getVarComoNumero($vopl->cdCPL). ",";
		$retorno .= $this->getVarComoNumero($vopl->cdDispensaArtigo). ",";

		//$vo = new voContratoInfo();
		$retorno .= $this->getVarComoString ( $vo->orgaoPL). ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdOrgaoPL). ",";

		$voarp = $vo->voarp;
		//$voarp = new voARP();
		$retorno .= $this->getVarComoNumero($voarp->ano). ",";
		$retorno .= $this->getVarComoNumero($voarp->cd). ",";
		$retorno .= $this->getVarComoNumero($voarp->cdOrgaoGestor). ",";
		
		$retorno .= $this->getVarComoNumero($vo->cdModalidadePLTCE). ",";
		$retorno .= $this->getVarComoNumero($vo->cdRegramentoPL). ",";

		$retorno .= $this->getVarComoNumero ( $vo->cdPessoaContratada). ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdOrgaoInterveniente);

		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	/**
	 * 
	 * @param vocontratoinfo $vo
	 * @return string
	 */
	function getSQLValuesUpdate($vo) {
		//$vo = new voContratoInfo();
		$retorno = "";
		$sqlConector = "";

		if ($vo->cdAutorizacao != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdAutorizacaoContrato . " = " . $this->getVarComoString ( $vo->cdAutorizacao );
			$sqlConector = ",";
		}

		if ($vo->obs != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrObs . " = " . $this->getVarComoString ( $vo->obs );
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrObs . " = null ";
			$sqlConector = ",";
		}

		if ($vo->dtProposta!= null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrDtProposta . " = " . $this->getVarComoData ( $vo->dtProposta );
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrDtProposta . " = null ";
			$sqlConector = ",";
		}

		$retorno .= $sqlConector . voContratoInfo::$nmAtrDtLimiteContratacao . " = " . $this->getVarComoData($vo->dtLimiteContrato);
		$sqlConector = ",";

		if ($vo->dtBaseReajuste != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrDtBaseReajuste . " = " . $this->getVarComoData ( $vo->dtBaseReajuste );
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrDtBaseReajuste . " = null ";
			$sqlConector = ",";
		}

		if ($vo->indiceReajuste != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrIndiceReajuste . " = " . $this->getVarComoNumero ( $vo->indiceReajuste );
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrIndiceReajuste . " = null ";
			$sqlConector = ",";
		}

		if ($vo->inTemGarantia != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInTemGarantia . " = " . $this->getVarComoString ( $vo->inTemGarantia );
			$sqlConector = ",";
				
			if ($vo->inTemGarantia == constantes::$CD_NAO) {
				$vo->inPrestacaoGarantia = constantes::$CD_CAMPO_NULO;
				$vo->tpGarantia = constantes::$CD_CAMPO_NULO;
			}
		}

		if ($vo->tpGarantia != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrTpGarantia . " = " . $this->getVarComoNumero ( $vo->tpGarantia );
			$sqlConector = ",";
		}

		if ($vo->cdClassificacao != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdClassificacao . " = " . $this->getVarComoNumero ( $vo->cdClassificacao );
			$sqlConector = ",";
		}

		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdClasseObjeto . " = " . $this->getVarComoNumero ( $vo->cdClasseObjeto);		
		
		if ($vo->inCredenciamento != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInCredenciamento . " = " . $this->getVarComoString($vo->inCredenciamento );
			$sqlConector = ",";
		}

		//throw new excecaoAtributoInvalido("info " . $vo->inSeraProrrogado);

		if ($vo->inSeraProrrogado != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInSeraProrrogado . " = " . $this->getVarComoString($vo->inSeraProrrogado );
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInSeraProrrogado . " = null ";
			$sqlConector = ",";
		}

		if ($vo->inMaoDeObra != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInMaoDeObra . " = " . $this->getVarComoString( $vo->inMaoDeObra );
			$sqlConector = ",";
		}

		if ($vo->cdPessoaGestor != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPessoaGestor . " = " . $this->getVarComoNumero( $vo->cdPessoaGestor);
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPessoaGestor . " = null ";
			$sqlConector = ",";
		}

		if ($vo->cdPessoaFiscal != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPessoaFiscal . " = " . $this->getVarComoNumero( $vo->cdPessoaFiscal);
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPessoaFiscal . " = null ";
			$sqlConector = ",";
		}

		if ($vo->inEscopo != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInEscopo . " = " . $this->getVarComoString($vo->inEscopo);
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInEscopo . " = null ";
			$sqlConector = ",";
		}

		if ($vo->inVariosItens != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInVariosItens . " = " . $this->getVarComoString($vo->inVariosItens);
			$sqlConector = ",";
		}

		if ($vo->inPrazoProrrogacao != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInPrazoProrrogacao . " = " . $this->getVarComoNumero($vo->inPrazoProrrogacao);
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInPrazoProrrogacao . " = null ";
			$sqlConector = ",";
		}

		if ($vo->inEstudoTecnicoSAD != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInEstudoTecnicoSAD . " = " . $this->getVarComoNumero($vo->inEstudoTecnicoSAD);
			$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInEstudoTecnicoSAD . " = null ";
			$sqlConector = ",";
		}

		if ($vo->inPendencias != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInPendencias . " = "
					. $this->getVarComoString($vo->inPendencias);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInPendencias . " = null ";
		}
		$sqlConector = ",";

		if ($vo->inCaracteristicas != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ($vo->inCaracteristicas);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrInCaracteristicas . " = null ";
		}
		$sqlConector = ",";

		if ($vo->emailsAlternativosGestao != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrEmailsAlternativosGestao . " = " . $this->getVarComoString ($vo->emailsAlternativosGestao);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrEmailsAlternativosGestao . " = null ";
		}
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPlContratacaoRemessaTCE . " = " . $this->getVarComoString($vo->cdPlContratacaoRemessaTCE);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrPlContratacaoPNCP . " = " . $this->getVarComoString($vo->plContratacaoPNCP);
		
		$retorno .= $sqlConector . voContratoInfo::$nmAtrContratoPNCP . " = " . $this->getVarComoString($vo->contratoPNCP);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPlContratacaoPNCP . " = " . $this->getVarComoNumero($vo->cdPlContratacaoPNCP);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrAnoPlContratacaoPNCP . " = " . $this->getVarComoNumero($vo->anoPlContratacaoPNCP);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdContratoPNCP . " = " . $this->getVarComoNumero($vo->cdContratoPNCP);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrAnoContratoPNCP . " = " . $this->getVarComoNumero($vo->anoContratoPNCP);
		
		//varDumpAdmin($vo);
		if ($vo->SEIContratoSubstituto != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrSEIContratoSubstituto . " = "
					. $this->getVarComoString(voDemanda::getNumeroPRTSemMascara($vo->SEIContratoSubstituto));
					$sqlConector = ",";
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrSEIContratoSubstituto . " = null ";
			$sqlConector = ",";
		}

		if ($vo->cdContratoEfisco != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdContratoEfisco . " = " . $this->getVarComoNumero($vo->cdContratoEfisco);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrCdContratoEfisco . " = null ";
		}
		if ($vo->anoContratoEfisco != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrAnoContratoEfisco . " = " . $this->getVarComoNumero($vo->anoContratoEfisco);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrAnoContratoEfisco . " = null ";
		}
		if ($vo->ugContratoEfisco != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrUGContratoEfisco . " = " . $this->getVarComoNumero($vo->ugContratoEfisco);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrUGContratoEfisco . " = null ";
		}

		if ($vo->contratoPEIntegrado != null) {
			$retorno .= $sqlConector . voContratoInfo::$nmAtrContratoPEIntegrado . " = " . $this->getVarComoString($vo->contratoPEIntegrado);
		}else{
			$retorno .= $sqlConector . voContratoInfo::$nmAtrContratoPEIntegrado . " = null ";
		}

		$sqlConector = ",";
		//$vo = new voContratoInfo();
		$vopl = $vo->vopl;
		$retorno .= $sqlConector . voContratoInfo::$nmAtrProcLicitatorio . " = " . $this->getVarComoString($vo->procLicitatorio);

		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrAno . " = " . $this->getVarComoNumero($vopl->ano);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCd . " = " . $this->getVarComoNumero($vopl->cd);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdModalidade . " = " . $this->getVarComoString($vopl->cdModalidade);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrNumModalidade . " = " . $this->getVarComoNumero($vopl->numModalidade);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdCPL . " = " . $this->getVarComoNumero($vopl->cdCPL);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdDispensaArtigo . " = " . $this->getVarComoNumero($vopl->cdDispensaArtigo);

		$retorno .= $sqlConector . voContratoInfo::$nmAtrPLOrgao . " = " . $this->getVarComoString($vo->orgaoPL);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPLOrgaoSetor . " = " . $this->getVarComoNumero($vo->cdOrgaoPL);
		
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdModalidadePLTCE . " = " . $this->getVarComoNumero($vo->cdModalidadePLTCE);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdRegramentoPL . " = " . $this->getVarComoNumero($vo->cdRegramentoPL);

		$voarp = $vo->voarp;
		//$voarp = new voARP();
		$retorno .= $sqlConector . voARP::$nmAtrAno . " = " . $this->getVarComoNumero($voarp->ano);
		$retorno .= $sqlConector . voARP::$nmAtrCd . " = " . $this->getVarComoNumero($voarp->cd);
		$retorno .= $sqlConector . voARP::$nmAtrCdOrgaoGestor . " = " . $this->getVarComoNumero($voarp->cdOrgaoGestor);

		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPessoaContratada . " = " . $this->getVarComoNumero($vo->cdPessoaContratada);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdOrgaoInterveniente . " = " . $this->getVarComoNumero($vo->cdOrgaoInterveniente);		

		//var_dump($vopl);

		//throw new excecaoAtributoInvalido("ATRIBUTO A CORRIGIR:" . $vopl->cdCPL);

		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		//throw new excecaoAtributoInvalido($retorno);
		return $retorno;
	}

	static function getSQLTabelaDemandaTramitacaoMaxima($comSEIExistente=true, $filtroComplementar=null){
		$nmTabelaDemandaTram = voDemandaTramitacao::getNmTabela();
		$nmTabelaDemandaTramMax = $nmTabelaDemandaTram . "_MAX";
		$nmTabelaDemanda = voDemanda::getNmTabela();
		
		//varDumpAdmin($filtroComplementar);
		if(isAtributoValido($filtroComplementar)){
		    $filtroComplementarMAX = " WHERE $filtroComplementar ";
		    $filtroComplementar = " AND $filtroComplementar ";
		}

		if($comSEIExistente){
			$filtroExtra .= " AND $nmTabelaDemandaTram.".voDemanda::$nmAtrProtocolo . " IS NOT NULL ";
			$filtroExtra .= " AND $nmTabelaDemandaTram.". voDemanda::$nmAtrProtocolo . "<>''";
		}

		$nmAtributosDemandaSEI = " $nmTabelaDemandaTram.".voDemanda::$nmAtrAno . ",$nmTabelaDemandaTram." . voDemanda::$nmAtrCd;
		$nmSelectDemandaSEILimit1 = "SELECT $nmTabelaDemandaTram.* FROM (";
		$nmSelectDemandaSEILimit1 .= "SELECT $nmAtributosDemandaSEI";
		$nmSelectDemandaSEILimit1 .= ",MAX(" . voDemandaTramitacao::$nmAtrSq . ") AS " . voDemandaTramitacao::$nmAtrSq;
		$nmSelectDemandaSEILimit1 .= " FROM $nmTabelaDemandaTram ";
		$nmSelectDemandaSEILimit1 .= $filtroComplementarMAX;		
		$nmSelectDemandaSEILimit1 .= " GROUP BY $nmAtributosDemandaSEI";
		$nmSelectDemandaSEILimit1 .= ") $nmTabelaDemandaTramMax ";
		$nmSelectDemandaSEILimit1 .= "\n INNER JOIN $nmTabelaDemandaTram";
		$nmSelectDemandaSEILimit1 .= "\n ON ";
		$nmSelectDemandaSEILimit1 .= $nmTabelaDemandaTramMax . "." . voDemandaTramitacao::$nmAtrAno . "=$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrAno;
		$nmSelectDemandaSEILimit1 .= "\n AND ";
		$nmSelectDemandaSEILimit1 .= $nmTabelaDemandaTramMax . "." . voDemandaTramitacao::$nmAtrCd . "=$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrCd;
		$nmSelectDemandaSEILimit1 .= "\n AND ";
		$nmSelectDemandaSEILimit1 .= $nmTabelaDemandaTramMax . "." . voDemandaTramitacao::$nmAtrSq . "=$nmTabelaDemandaTram." . voDemandaTramitacao::$nmAtrSq;

		$nmSelectDemandaSEILimit1 .= "\n INNER JOIN $nmTabelaDemanda";
		$nmSelectDemandaSEILimit1 .= "\n ON ";
		$nmSelectDemandaSEILimit1 .= $nmTabelaDemandaTramMax . "." . voDemandaTramitacao::$nmAtrAno . "=$nmTabelaDemanda." . voDemanda::$nmAtrAno;
		$nmSelectDemandaSEILimit1 .= "\n AND ";
		$nmSelectDemandaSEILimit1 .= $nmTabelaDemandaTramMax . "." . voDemandaTramitacao::$nmAtrCd . "=$nmTabelaDemanda." . voDemanda::$nmAtrCd;
		$nmSelectDemandaSEILimit1 .= " WHERE ";
		$nmSelectDemandaSEILimit1 .= voDemanda::$nmAtrInDesativado . "='N'";
		$nmSelectDemandaSEILimit1 .= $filtroExtra;
		$nmSelectDemandaSEILimit1 .= $filtroComplementar;

		return $nmSelectDemandaSEILimit1;
	}

	/**
	 * traz dados da pessoa com do orgao vinculado
	 * @param string $nmTabelaPrincipal
	 * @param string $nmTabContratoGestorATUAL
	 * @return string
	 */
	static function getJoinTabelaPessoaGestao($nmTabelaPessoaPrincipal, $nmTabPessoaGestaoCRIADA, $nmAtributoCdPessoaPrincipal, $join="\n LEFT JOIN", $comVinculoERepresentante=false){
		$nmTabelaPessoaOrgaoGestor = vopessoagestor::getNmTabela();
		$nmTabelaOrgaoGestor = vogestor::getNmTabela();
		$nmTabelaPessoa = vopessoa::getNmTabela();
		$nmTabelaPessoaRepresentante = $nmTabelaPessoa . "_REPRESENTANTE";
		$nmTabelaPessoaVinculo = vopessoavinculo::getNmTabela();
		$nmTabOrgaoSuperior = "TAB_ORGAO_SUPERIOR_INTERNA";

		$arrayRetorno[] = "$nmTabelaPessoa.".vopessoa::$nmAtrCd;
		$arrayRetorno[] = "$nmTabelaPessoa.".vopessoa::$nmAtrNome;
		$arrayRetorno[] = "$nmTabelaPessoa.".vopessoa::$nmAtrEmail;
		$arrayRetorno[] = "$nmTabelaPessoa.".vopessoa::$nmAtrEmailSEI;
		$arrayRetorno[] = "$nmTabelaPessoa.".vopessoa::$nmAtrDoc;
		$arrayRetorno[] = "$nmTabelaOrgaoGestor.".vogestor::$nmAtrCd;
		$arrayRetorno[] = "$nmTabelaOrgaoGestor.".vogestor::$nmAtrDescricao;
		$arrayRetorno[] = "$nmTabOrgaoSuperior.".vogestor::$nmAtrCd . " AS " . filtroManterGestor::$NmColCdOrgaoPai;
		$arrayRetorno[] = "$nmTabOrgaoSuperior.".vogestor::$nmAtrEmail . " AS " . filtroManterGestor::$NmColEmailOrgaoPai;
		if($comVinculoERepresentante){
			$arrayRetorno[] = "$nmTabelaPessoaVinculo.".vopessoavinculo::$nmAtrCd;
			$arrayRetorno[] = "$nmTabelaPessoaVinculo.".vopessoavinculo::$nmAtrCdPessoaRepresentante;
			$arrayRetorno[] = "$nmTabelaPessoaRepresentante.".vopessoa::$nmAtrNome . " AS " . filtroConsultarContratoConsolidacao::$NmColNomePreposto;
		}
		$atributosretorno = getSQLStringFormatadaColecaoIN($arrayRetorno);

		$querysecundaria = "SELECT $atributosretorno FROM $nmTabelaPessoa LEFT JOIN $nmTabelaPessoaOrgaoGestor ";
		$querysecundaria .= "\n ON ";
		$querysecundaria .= "$nmTabelaPessoa." . vopessoa::$nmAtrCd. "=" . $nmTabelaPessoaOrgaoGestor . "." . vopessoagestor::$nmAtrCdPessoa;

		if($comVinculoERepresentante){
			$querysecundaria .= " LEFT JOIN $nmTabelaPessoaVinculo ";
			$querysecundaria .= "\n ON ";
			$querysecundaria .= "$nmTabelaPessoaVinculo." . vopessoavinculo::$nmAtrCdPessoa. "=" . $nmTabelaPessoa . "." . vopessoa::$nmAtrCd;
				
			$querysecundaria .= " LEFT JOIN $nmTabelaPessoa $nmTabelaPessoaRepresentante ";
			$querysecundaria .= "\n ON ";
			$querysecundaria .= "$nmTabelaPessoaRepresentante." . vopessoa::$nmAtrCd. "=" . $nmTabelaPessoaVinculo . "." . vopessoavinculo::$nmAtrCdPessoaRepresentante;
			$querysecundaria .= " AND $nmTabelaPessoaRepresentante." . vopessoa::$nmAtrInDesativado . "='N'";
		}

		$querysecundaria .= " LEFT JOIN $nmTabelaOrgaoGestor ";
		$querysecundaria .= "\n ON ";
		$querysecundaria .= "$nmTabelaOrgaoGestor." . vogestor::$nmAtrCd. "=" . $nmTabelaPessoaOrgaoGestor . "." . vopessoagestor::$nmAtrCdGestor;
				
		$querysecundaria .= " LEFT JOIN $nmTabelaOrgaoGestor $nmTabOrgaoSuperior";
		$querysecundaria .= "\n ON ";
		$querysecundaria .= "$nmTabOrgaoSuperior." . vogestor::$nmAtrCd. "=" . $nmTabelaOrgaoGestor . "." . vogestor::$nmAtrCdPai;		
		
		$querysecundaria .= "\n WHERE ";
		$querysecundaria .= "$nmTabelaPessoa." . vopessoa::$nmAtrInDesativado . "='N'";

		$retorno .= "\n $join ($querysecundaria) $nmTabPessoaGestaoCRIADA";
		$retorno .= "\n ON ";
		$retorno .= "$nmTabPessoaGestaoCRIADA." . vopessoa::$nmAtrCd . "=$nmTabelaPessoaPrincipal." . $nmAtributoCdPessoaPrincipal;

		return $retorno;
	}

	/**
	 * a tabela tem que retornar os dados do contrato, da demandamaxima principal e da demandamaximatramitacao
	 * @param string $nmTabDemandaContrato
	 * @param string $trazerTermoSemDemanda
	 * @param string $trazerDemandasArquivadas
	 * @param string $nmTabDemandaOpcional
	 * @param string $nmTabDemandaTramOpcional
	 * @return string
	 */
	static function getJoinTabelaContratoJoinDemandaSEI($nmTabelaRetorno, $trazerTermoMESMOSemDemanda=true, $trazerDemandasArquivadas = true, $arraycomplementar=null){
	    if($arraycomplementar != null){
	        $comSEIExistenteMAXTram=getAtributoComoBooleano($arraycomplementar[0], true);
	        $filtroComplementar=$arraycomplementar[1];
	        $isExcecaoClassificacaoDemandaAClassificar = getAtributoComoBooleano($arraycomplementar[2]);
	    }
		$nmTabelaDemandaTramTemp="TAB_TESTE";
		$nmTabelaDemandaSEI = voDemanda::getNmTabela();
		$nmSelectDemandaSEILimit1 = static::getSQLTabelaDemandaTramitacaoMaxima($comSEIExistenteMAXTram, $filtroComplementar);

		$joinDemanda = " LEFT JOIN";
		if(!$trazerTermoMESMOSemDemanda){
			$joinDemanda = "INNER JOIN";
		}

		if(!$trazerDemandasArquivadas){
			//traz tambem para o caso de nao existir demanda que satisfaca as condicoes do where, tais como aquelas com SEI nulo
			$filtrotemp = "$nmTabelaDemandaSEI." . voDemanda::$nmAtrSituacao . "<>" . dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
			$filtroJoinDemanda = "\n AND $filtrotemp";
		}
		$nmTabelaDemandaMAX = $nmTabelaDemandaSEI . "_MAX";
		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabela();
		$nmGroupbyContratoArray = vocontrato::getAtributosChaveLogica();
		$nmGroupbyContratoArray[] = "$nmTabelaDemandaSEI.".voDemanda::$nmAtrAno;
		$nmGroupbyContratoSTR = getSQLStringFormatadaColecaoIN($nmGroupbyContratoArray);
			
		//pega a demanda maxima pro contrato
		//isso tudo pra trazer apenas uma demanda relacionada ao contrato
		//presume-se que a ultima registrada (maior sq),e nao arquivada, eh a correta
		$selectDemandaMAX = "SELECT $nmTabelaDemandaSEI.".vodemanda::$nmAtrAno.", MAX($nmTabelaDemandaSEI.".vodemanda::$nmAtrCd.") AS ".vodemanda::$nmAtrCd
		." FROM $nmTabelaDemandaSEI";
		$selectDemandaMAX .= " INNER JOIN $nmTabelaDemandaContrato";
		$selectDemandaMAX .= " ON $nmTabelaDemandaSEI.".vodemanda::$nmAtrAno." = $nmTabelaDemandaContrato." . vodemanda::$nmAtrAno;
		$selectDemandaMAX .= " AND $nmTabelaDemandaSEI.".vodemanda::$nmAtrCd ." = $nmTabelaDemandaContrato." . vodemanda::$nmAtrCd;
		$selectDemandaMAX .= " WHERE ";
		$selectDemandaMAX .= " $nmTabelaDemandaSEI.".vodemanda::$nmAtrInDesativado ." = 'N'";
		//o trecho abaixo garante que a demanda a retornar terah um SEI...mas...o que ocorre com as demandas sem SEI?
		//$selectDemandaMAX .= " AND $nmTabelaDemandaSEI.".vodemanda::$nmAtrProtocolo ." IS NOT NULL ";

		//$selectDemandaMAX .= " AND $nmTabelaDemandaSEI.".vodemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
		$COLECAOsqlIN = getSQLStringFormatadaColecaoIN(dominioTipoDemanda::getColecaoTipoDemandaComRegistrosContratuais());
		$COLECAOsqlIN = "($COLECAOsqlIN)";
		$selectDemandaMAX .= " AND $nmTabelaDemandaSEI.".vodemanda::$nmAtrTipo . " IN $COLECAOsqlIN ";
				
		//para o caso de termo NAO NUMERADO
		$nmatributoespecie = voDemandaContrato::$nmAtrCdEspecieContrato;
		$cdespecieMater = getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		$atribTpDemandaContrato = voDemanda::$nmAtrTpDemandaContrato;
		$isdemandamater = getSQLBuscarStringCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_MATER, $atribTpDemandaContrato);		
		//EXCECAO PARA AS DEMANDAS A CLASSIFICAR QUE TENHAM CONTRATO
		if(isAtributoValido($isExcecaoClassificacaoDemandaAClassificar)){
		    $isdemandamater = "($nmTabelaDemandaSEI." . vodemanda::$nmAtrTipo . " = " .dominioTipoDemanda::$CD_TIPO_DEMANDA_A_CLASSIFICAR. " OR $isdemandamater)";
		}
		
		//$isdemandamater = "($atribTpDemandaContrato IS NULL OR $isdemandamater)";		
		$selectDemandaMAX .= " AND ($nmatributoespecie <> $cdespecieMater OR ($nmatributoespecie=$cdespecieMater AND $isdemandamater))";
		$selectDemandaMAX .= $filtroJoinDemanda;
		$selectDemandaMAX .= " group by $nmGroupbyContratoSTR ";

		$nmTabDemandaContrato = voDemandaContrato::getNmTabela();
		$nmChavesContrato = vocontrato::getAtributosChaveLogica();
		$nmChavesContrato = getSQLStringFormatadaColecaoIN($nmChavesContrato);

		$arrayCoalesceSEI[] =  "$nmTabelaDemandaSEI." . voDemanda::$nmAtrProtocolo;

		$arrayCoalesceSEI[] =  "$nmTabelaDemandaTramTemp." . voDemandaTramitacao::$nmAtrProtocolo;
		$nmretornoSEI = getSQLCOALESCE($arrayCoalesceSEI, filtroConsultarContratoConsolidacao::$NmColSEIDemTramitacao);
		//$situacaoDemanda = voDemanda::$nmAtrSituacao;

		$nmAtributoMaxSqTramitacao = filtroConsultarContratoConsolidacao::$NmColSqDemandaTramitacao;
		//faz o join pra pegar os dados da demanda maxima
		$arrayAtributosTramitacaoTemp[] = voDemandaTramitacao::$nmAtrCdSetorDestino . " AS " . filtroConsultarContratoConsolidacao::$NmColCdSetorAtualDemandaTramitacao;
		$arrayAtributosTramitacaoTemp[] = voDemandaTramitacao::$nmAtrDhInclusao . " AS " . filtroConsultarContratoConsolidacao::$NmColDHInclusaoDemandaTramitacao;
		$arrayAtributosTramitacaoTemp[] = voDemandaTramitacao::$nmAtrDtReferencia . " AS " . filtroConsultarContratoConsolidacao::$NmColDtReferenciaDemandaTramitacao;
		$arrayAtributosTramitacaoTemp[] = voDemandaTramitacao::$nmAtrSq . " AS $nmAtributoMaxSqTramitacao";
		$arrayAtributosTramitacaoTemp = incluiNomeTabelaAtributoArray($arrayAtributosTramitacaoTemp, $nmTabelaDemandaTramTemp);
		$atributosTramitacaoRetorno = getStringDoArrayComSeparador($arrayAtributosTramitacaoTemp, ",");

		//varDumpAdmin($atributosTramitacaoRetorno);

		$selectDemandaMAX = " SELECT $atributosTramitacaoRetorno, $nmChavesContrato, $nmTabelaDemandaSEI.*,$nmretornoSEI FROM ($selectDemandaMAX) $nmTabelaDemandaMAX ";
		$selectDemandaMAX .= " INNER JOIN $nmTabelaDemandaSEI ";
		$selectDemandaMAX .= " ON $nmTabelaDemandaSEI.".vodemanda::$nmAtrAno." = $nmTabelaDemandaMAX." . vodemanda::$nmAtrAno;
		$selectDemandaMAX .= " AND $nmTabelaDemandaSEI.".vodemanda::$nmAtrCd ." = $nmTabelaDemandaMAX." . vodemanda::$nmAtrCd;
		$selectDemandaMAX .= " INNER JOIN $nmTabDemandaContrato ";
		$selectDemandaMAX .= " ON $nmTabDemandaContrato.".vodemanda::$nmAtrAno." = $nmTabelaDemandaMAX." . vodemanda::$nmAtrAno;
		$selectDemandaMAX .= " AND $nmTabDemandaContrato.".vodemanda::$nmAtrCd ." = $nmTabelaDemandaMAX." . vodemanda::$nmAtrCd;

		//ou procura no SEI das tramitacoes
		$queryJointemp .= $selectDemandaMAX . "\n LEFT JOIN ($nmSelectDemandaSEILimit1) $nmTabelaDemandaTramTemp";
		$queryJointemp .= "\n ON ";
		$queryJointemp .= $nmTabDemandaContrato . "." . voDemandaContrato::$nmAtrAnoDemanda . "=$nmTabelaDemandaTramTemp." . voDemanda::$nmAtrAno;
		$queryJointemp .= "\n AND ";
		$queryJointemp .= $nmTabDemandaContrato . "." . voDemandaContrato::$nmAtrCdDemanda . "=$nmTabelaDemandaTramTemp." . voDemanda::$nmAtrCd;

		//varDumpAdmin($queryJointemp);

		$queryJoin = " $joinDemanda ($queryJointemp) $nmTabelaRetorno ";

		return $queryJoin;		
	}


	static function cargaProcLicitatorioInfo() {
		$db = new dbContratoInfo();
		$vocontratoinfo = new voContratoInfo();
		$filtro = new filtroConsultarContratoConsolidacao(false);
		$filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;

		$filtro->anoContrato= 2018;
		$filtro->cdContrato = 47;
		$filtro->tipoContrato ="C";

		$consulta = $db->consultarTelaConsultaConsolidacao($filtro);

		if(!isColecaoVazia($consulta)){
			$tam = sizeof($consulta);
			echoo("Registros a alterar: $tam.<br>");
			$i = 0;
			foreach ($consulta as $registro){
				try{
					$vo = voContratoInfo::getVODeRegistroBanco($registro);
					$vocontrato = vocontrato::getVODeRegistroBanco($registro);
					$vocontrato->cdEspecie = $registro[filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual];
					$vocontrato->sqEspecie = $registro[filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual];
					$tipocontrato = $vocontrato->tipo;

					$vo = $db->consultarPorChaveVO($vo);
					voentidade::normalizarAtributosFromVOGenerico($vo);
					//varDumpAdmin($vo->dtProposta);
					//$vo = new voContratoInfo();
					//$vocontrato = new vocontrato();
					$proclic = $vocontrato->procLic;
					if(!isAtributoValido($vo->procLicitatorio)){
						if($tipocontrato != dominioTipoContrato::$CD_TIPO_CONVENIO && !isAtributoValido($proclic)){
							throw new excecaoGenerica("PROC LIC INEXISTENTE");
						}
							
						$vo->procLicitatorio = $proclic;
						setProcLiciContratoINFOFormatado($vo);

						$query = $db->alterarSQL($vo, null, $db->getSQLValuesUpdateProcLicitatorio($vo));
						throw new excecaoGenerica("ATENCAO! CUIDADO. COMENTE ESSA LINHA");
						$db->atualizarEntidade($query);
						echoo("alterado CONTRATO: " .$vocontrato->toString(). "<BR>PROCLIC: $proclic"."<br>");
					}else{
						$naoprocessado[] = "CONTRATO: " .$vocontrato->toString();
					}
					//alterarSQL
				}catch(Exception $ex){
					$i++;
					echoo("$i  - CONTRATO: " .$vocontrato->toString(). "<BR>PROCLIC: $proclic"."<br>".$ex->getMessage());
				}
			}

			/*if(!isColecaoVazia($naoprocessado)){
			 echoo("NAO PROCESSADOS:");
			 foreach ($naoprocessado as $item){
			 echoo($item);
			 }
				}*/

			echoo("FIM");
		}else{
			echoo("NAO EXISTEM CONTRATOS");
		}
	}

	/**
	 * ver a possibilidade de substituir pelo getQueryContratoTermoConsolidado
	 * esse metodo ja faz o join total com a tabela solicitada, nao havendo necessidade de incluir o JOIN e 'ON'
	 * o atributo '$mantendoFiltroGeral' eh importante para, se desejado, manter o filtro geral dentro da consulta do contrato maximo
	 * ACASO NAO SE DESEJE QQ FILTRO, setar ele pra false
	 * @param string $nmTabelaPrincipal
	 * @param string $nmTabContratoATUAL
	 * @param string $joinTabs
	 * @param string $queryAdicionalWhereInterno
	 * @param string $mantendoFiltroGeral
	 * @param string $comVigenciaValida
	 * @return string
	 */
	static function getQueryContratoTermoAtualArray($parray){
		$nmTabelaPrincipal = $parray[0];
		$nmTabContratoATUAL = $parray[1];
		$joinTabs = $parray[2];
		$queryAdicionalWhereInterno=$parray[3];
		$mantendoFiltroGeral = $parray[4];
		$trazerVigentes=getAtributoComoBooleano($parray[5]);
		$comVigenciaValida=getAtributoComoBooleano($parray[6], true);
		$aliasunico=$parray[7];

		if(!isAtributoValido($joinTabs)){
			$joinTabs = "\n LEFT JOIN ";
		}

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

		$sqlConector = "";
		//verifica data vigencia valida
		if(isAtributoValido($queryAdicionalWhereInterno)){
			$sqlConector = " AND ";
		}else{
			$sqlConector = " WHERE ";
		}
		$nmTabContratoInterna = vocontrato::getNmTabela();

		$nmAtributoDtVigenciaValidaFinal = vocontrato::$nmAtrDtVigenciaFinalContrato;
		$nmAtributoDtVigenciaValidaInicial = vocontrato::$nmAtrDtVigenciaInicialContrato;

		$nmAtributoCdEspecie = "$nmTabContratoInterna.".vocontrato::$nmAtrCdEspecieContrato;
		$sqlfiltroMATER = "$nmAtributoCdEspecie=".getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);		
		if($comVigenciaValida || $trazerVigentes){		    
			//VAMOS CONSIDERAR ATUALMENTE APENAS OS TERMOS QUE ALTERAM VIGENCIA OU VALOR
			$nmAtributoCaracteristicasContrato = "$nmTabContratoInterna" . "." .vocontrato::$nmAtrInCaracteristicas;			 

			$sqlTermosValidos = getSQLBuscarStringCampoSeparador(array_keys(dominioCaracteristicasContrato::getColecaoDemandaContratoExecucaoObrigatorio()), $nmAtributoCaracteristicasContrato);
			$sqlTermosValidos = "($sqlfiltroMATER OR ($sqlTermosValidos))";

			$nmAtributoTpContrato = "$nmTabContratoInterna.".vocontrato::$nmAtrTipoContrato;
			$nmAtributoProrrogContratoInfo = voContratoInfo::$nmAtrInPrazoProrrogacao;
			
			$sqlFiltroDataNaoVazia = getSQLFiltroDataValidaNaoVazia($nmAtributoDtVigenciaValidaFinal);
			//se nao for trazer os vigentes, traz no minimo o mater
			/*if(!$trazerVigentes){			    
			    $sqlFiltroDataNaoVazia = "($sqlfiltroMATER OR $sqlFiltroDataNaoVazia)";
			}*/

			$sqlVigenciaValidaInterna = "($sqlFiltroDataNaoVazia AND $sqlTermosValidos)";
			//$sqlVigenciaValidaInterna = "($sqlTermosValidos)";
			$sqlVigenciaValidaInterna .= " OR $nmAtributoTpContrato IN (".getSQLStringFormatadaColecaoIN(dominioTipoContrato::getColecaoConvenios(),true).")";
			$sqlVigenciaValidaInterna .= " OR $nmAtributoProrrogContratoInfo IN (".getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPermiteDtFimVigenciaNula())
			.")";

			$queryAdicionalWhereInterno .= $sqlConector . "($sqlVigenciaValidaInterna)";
			 

			if($trazerVigentes){
				/*$nmatributoDtAssinatura = vocontrato::$nmAtrDtAssinaturaContrato;
				 $arraychave = voContratoInfo::getAtributosChaveLogica();
				 $strgroupby = getSQLStringFormatadaColecaoIN($arraychave);
				 $queryExistsUltimoTermoAssinado = "SELECT $strgroupby FROM (SELECT $strgroupby, MAX($nmatributoDtAssinatura) FROM contrato group by $strgroupby) TABxxxC";

				 $arraychave = voContratoInfo::getAtributosComIdentificacaoTabela($arraychave);
				 $strgroupby = getSQLStringFormatadaColecaoIN($arraychave);
				 $queryExistsUltimoTermoAssinado = " ($strgroupby) IN ($queryExistsUltimoTermoAssinado)";*/

				//echooAdmin("entra aqui");
				//como eh CONTRATO ATUAL, TEM QUE TRAZER O VIGENTE, inclusive prevendo aqueles ja assinados com vigencia futura???
				$sqlComplementar = " AND $nmTabContratoInterna. " .vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";				
				$sqltrazerVigentes = getSQLDataVigenteSqSimplesComDataFutura($nmTabContratoInterna, $nmAtributoDtVigenciaValidaInicial, $nmAtributoDtVigenciaValidaFinal, $sqlComplementar);
				$queryAdicionalWhereInterno .= " AND ($sqltrazerVigentes)";
				//$queryAdicionalWhereInterno .= " AND $queryExistsUltimoTermoAssinado ";
			}

			$sqlConector = " AND ";
		}

		$queryAdicionalWhereInterno .= " $sqlConector $nmTabContratoInterna." . vocontrato::$nmAtrInDesativado ." = 'N'";
		$sqlConector = " AND ";

		$groupbyinterno = $nmTabContratoInterna . "." . vocontrato::$nmAtrAnoContrato . "," . $nmTabContratoInterna . "." . vocontrato::$nmAtrCdContrato . "," . $nmTabContratoInterna . "." . vocontrato::$nmAtrTipoContrato;
		$nmTabelaContratoINFO = voContratoInfo::getNmTabela();

		//PEGA A DATA MAXIMA PRA SABER QUAL O CONTRATO MAIS ATUAL DENTRO DO FILTRO PASSADO
		$nmTabContratoMAXSq = "TAB_CONTRATO_MAX_SQ_XXX".$aliasunico;

		$queryJoinMAxDataAss .= "SELECT " . $groupbyinterno;
		$queryJoinMAxDataAss .= ", MAX(" . vocontrato::$nmAtrDtAssinaturaContrato . ") AS " . vocontrato::$nmAtrDtAssinaturaContrato;
		$queryJoinMAxDataAss .= ", MAX(" . vocontrato::$nmAtrSqContrato . ") AS " . vocontrato::$nmAtrSqContrato;
		$queryJoinMAxDataAss .= " FROM $nmTabContratoInterna ";
		$queryJoinMAxDataAss .= " \n\nLEFT JOIN $nmTabelaContratoINFO ";
		$queryJoinMAxDataAss .= "\n ON ";
		$queryJoinMAxDataAss .= $nmTabContratoInterna . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoINFO . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoinMAxDataAss .= "\n AND $nmTabContratoInterna." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoINFO . "." . vocontrato::$nmAtrCdContrato;
		$queryJoinMAxDataAss .= "\n AND $nmTabContratoInterna." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoINFO . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoinMAxDataAss .= " $queryAdicionalWhereInterno $strFiltroAdicional GROUP BY " . $groupbyinterno;
		$queryJoinMAxDataAss .= "\n ";
		/****************/
		//AGORA PEGA O MAIOR SQ DEPOIS DA DATA MAXIMA
		$queryJoinMAxSQ .= "($queryJoinMAxDataAss) $nmTabContratoMAXSq";
		$queryJoinMAxSQ .= "\n ON ";
		$queryJoinMAxSQ .= $nmTabelaPrincipal . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoMAXSq . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoinMAxSQ .= "\n AND $nmTabelaPrincipal." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoMAXSq . "." . vocontrato::$nmAtrCdContrato;
		$queryJoinMAxSQ .= "\n AND $nmTabelaPrincipal." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoMAXSq . "." . vocontrato::$nmAtrTipoContrato;
		//AGORA LIGA A TABELA MAXSQ COM A TABELA DE CONTRATO PRA PEGAR OS DADOS DO CONTRATO_MAXSQ
		$queryJoinMAxSQ .= "\n LEFT JOIN ".vocontrato::getNmTabela()." $nmTabContratoATUAL";
		$queryJoinMAxSQ .= "\n ON ";
		$queryJoinMAxSQ .= $nmTabContratoMAXSq . "." . vocontrato::$nmAtrSqContrato . "=" . $nmTabContratoATUAL . "." . vocontrato::$nmAtrSqContrato;

		$queryJoin .= " $joinTabs $queryJoinMAxSQ";
		//echo $queryJoin;
		return $queryJoin;
	}

	/**
	 * query para recuperar o contrato atual consolidado
	 * @param array $parray
	 * @return string
	 */
	static function getQueryContratoTermoConsolidado($parray=null){
		if($parray != null){
			$filtro=$parray[0];
			$aliasunico=$parray[1];
		}
		
		$nmTabContratoInterna = vocontrato::getNmTabela();
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
		
		$strFiltroAdicionalAtual = $sqlConector = $sqlConectorAtualMATER = "";
		$strFiltroAdicional .= $sqlConector . "$nmTabContratoInterna." . vocontrato::$nmAtrInDesativado . "= 'N'";
		$sqlConector = " \nAND ";
		//$strFiltroAdicional = " $nmTabContratoInterna. " .vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL";				
		
		if($filtro != null){
			//$filtro = new filtroConsultarContratoConsolidacao();
			//busca filtros que precisam ser incluidos na consulta dos contratos
			if($filtro->faseDemanda != null){				
				$strFiltroTermo = getSQLBuscarAtributoSimOuNaoOuSeNulo (
						$filtro->faseDemanda,
						filtroConsultarContratoConsolidacao::getDadosFiltroContratoColecaoCheckBox($nmTabContratoInterna),
						constantes::$CD_OPCAO_AND);				
					
				//indicar no filtro que se for apostilamento nao deve validar se foi publicado
				$strFiltroAdicional .= $sqlConector . $strFiltroTermo;				
			}			
		}		
		//varDumpAdmin($strFiltroTermo);
			
		//para o mater
		$strFiltroAdicionalMATER .= $sqlConectorAtualMATER . "$nmTabContratoInterna." . vocontrato::$nmAtrCdEspecieContrato . "= ". getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		$sqlConectorAtualMATER = " \nAND ";

		//o contrato maximo se for o mater, virah nulo
		//$strFiltroAdicionalAtual .= $sqlConectorAtual . "$nmTabContratoInterna." . vocontrato::$nmAtrCdEspecieContrato . "<> ". getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		//$sqlConectorAtual = " \nAND ";
		$strFiltroAdicionalAtual .= $sqlConectorAtual . $strFiltroAdicional;	
		$sqlConectorAtual = " \nAND ";
		//PEGA APENAS OS QUE TEM VIGENCIA VALIDA
		
		//VAMOS CONSIDERAR ATUALMENTE APENAS OS TERMOS QUE ALTERAM VIGENCIA OU VALOR
		$nmAtributoCaracteristicasContrato = "$nmTabContratoInterna" . "." .vocontrato::$nmAtrInCaracteristicas;		
		$nmAtributoCdEspecie = "$nmTabContratoInterna.".vocontrato::$nmAtrCdEspecieContrato;
		$nmAtributoTpContrato = "$nmTabContratoInterna.".vocontrato::$nmAtrTipoContrato;
		$nmAtributoProrrogContratoInfo = voContratoInfo::$nmAtrInPrazoProrrogacao;
		$nmAtributoDtVigenciaValidaFinal = vocontrato::$nmAtrDtVigenciaFinalContrato;
		
		/*$sqlTermosValidos = getSQLBuscarStringCampoSeparador(array_keys(dominioCaracteristicasContrato::getColecaoDemandaContratoExecucaoObrigatorio()), $nmAtributoCaracteristicasContrato);
		$sqlTermosValidos = "($nmAtributoCdEspecie=".getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER)." OR ($sqlTermosValidos))";		
		$sqlVigenciaValidaInterna = "(".getSQLFiltroDataValidaNaoVazia($nmAtributoDtVigenciaValidaFinal). " AND $sqlTermosValidos)";		
		$sqlVigenciaValidaInterna .= " OR $nmAtributoTpContrato IN (".getSQLStringFormatadaColecaoIN(dominioTipoContrato::getColecaoConvenios(),true).")";
		$sqlVigenciaValidaInterna .= " OR $nmAtributoProrrogContratoInfo IN (".getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPermiteDtFimVigenciaNula())
		.")";
		$sqlVigenciaValidaInterna = "($sqlVigenciaValidaInterna)";*/
		
		/***************/
		$listaEspeciesNaoValidas = dominioEspeciesContrato::getColecaoTermosForaVigenciaConsolidacao();
		$listaEspeciesValidas = dominioCaracteristicasContrato::getColecaoDemandaContratoExecucaoObrigatorio();
		//varDumpAdmin($listaEspeciesValidas);
		$sqlTermosValidos = getSQLBuscarStringCampoSeparador(array_keys($listaEspeciesValidas), $nmAtributoCaracteristicasContrato);
		//varDumpAdmin($sqlTermosValidos);
		$sqlMATER = "$nmAtributoCdEspecie=".getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		$sqlEspecieNaoValido = "$nmAtributoCdEspecie NOT IN ".getColecaoComoStringFormatada($listaEspeciesNaoValidas, true, true);
		//varDumpAdmin($sqlEspecieNaoValido);
		$sqlTermosValidos = "($sqlEspecieNaoValido AND ($sqlMATER OR ($sqlTermosValidos)))";		
		$sqlVigenciaValida = getSQLFiltroDataValidaNaoVazia($nmAtributoDtVigenciaValidaFinal);
		//para o caso de nao haver termo valido
		$sqlVigenciaINVALIDASubsidiaria= "($nmAtributoTpContrato IN (".getSQLStringFormatadaColecaoIN(dominioTipoContrato::getColecaoConvenios(),true)
                    .") OR $nmAtributoProrrogContratoInfo IN (".getSQLStringFormatadaColecaoIN(dominioProrrogacaoContrato::getColecaoPermiteDtFimVigenciaNula())
                    ."))";
		
        $sqlVigenciaValidaInterna = "($sqlVigenciaValida) OR ($sqlVigenciaINVALIDASubsidiaria)";

        //SEJA A VIGENCIA VALIDA OU NAO, OS TERMOS BUSCADOS TEM Q SER AQUELES VALIDOS
		$sqlVigenciaValidaInterna = "($sqlTermosValidos AND ($sqlVigenciaValidaInterna))";
		/***************/
				
		//varDumpAdmin($sqlVigenciaValidaInterna);
		$strFiltroAdicionalAtual .= $sqlConectorAtual . $sqlVigenciaValidaInterna;		
		$strFiltroAdicionalMATER .= $sqlConectorAtualMATER . $strFiltroAdicional;

		$ARRAYgroupbyinterno = voContratoInfo::getAtributosChavePrimariaComNomeTabela();
		$groupbyinterno = getSQLStringFormatadaColecaoIN($ARRAYgroupbyinterno);
		//PEGA A DATA MAXIMA PRA SABER QUAL O CONTRATO ATUAL
		$nmTabContratoMAXSq = filtroConsultarContratoConsolidacao::$NM_TABELA_CONTRATO_MAX_SQ .$aliasunico;

		$nmatributoDtAssinatura = vocontrato::$nmAtrDtAssinaturaContrato;
		$nmatributoSQContrato = vocontrato::$nmAtrSqContrato;		
		$aliasMAx = "_MAX";
		$nmatributoSQMAX = $nmatributoSQContrato . $aliasMAx;
		$nmatributoDtAssinaturaMAX = $nmatributoDtAssinatura . $aliasMAx;
		
		$queryJoinMAxDataAss .= "SELECT " . $groupbyinterno;
		$queryJoinMAxDataAss .= ", MAX(" . vocontrato::$nmAtrDtAssinaturaContrato . ") AS $nmatributoDtAssinatura";
		$queryJoinMAxDataAss .= " FROM $nmTabContratoInterna ";
		$queryJoinMAxDataAss .= " LEFT JOIN $nmTabelaContratoInfo ";
		$queryJoinMAxDataAss .= " \nON $nmTabelaContratoInfo.".vocontrato::$nmAtrAnoContrato." = $nmTabContratoInterna." . vocontrato::$nmAtrAnoContrato;
		$queryJoinMAxDataAss .= " \nAND $nmTabelaContratoInfo.".vocontrato::$nmAtrCdContrato ." = $nmTabContratoInterna." . vocontrato::$nmAtrCdContrato;
		$queryJoinMAxDataAss .= " \nAND $nmTabelaContratoInfo.".vocontrato::$nmAtrTipoContrato ." = $nmTabContratoInterna." . vocontrato::$nmAtrTipoContrato;
		$queryJoinMAxDataAss .= " \nAND $nmTabelaContratoInfo.".voContratoInfo::$nmAtrInDesativado ." = 'N'";
		$queryJoinMAxDataAss .= " WHERE $strFiltroAdicionalAtual GROUP BY " . $groupbyinterno;
		
		$queryJoinMAxDataAss .= "\n ";
		
		//varDumpAdmin($queryJoinMAxDataAss);

		//B EH O ATUAL
		$queryJoinMAxDataAssATUAL = "SELECT A.*, A.$nmatributoSQContrato AS $nmatributoSQMAX, A.$nmatributoDtAssinatura AS $nmatributoDtAssinaturaMAX FROM $nmTabContratoInterna A ";
		$queryJoinMAxDataAssATUAL .= " INNER JOIN ($queryJoinMAxDataAss) B ";		
		$queryJoinMAxDataAssATUAL .= " \nON B.".vocontrato::$nmAtrAnoContrato." = A." . vocontrato::$nmAtrAnoContrato;
		$queryJoinMAxDataAssATUAL .= " \nAND B.".vocontrato::$nmAtrCdContrato ." = A." . vocontrato::$nmAtrCdContrato;
		$queryJoinMAxDataAssATUAL .= " \nAND B." .vocontrato::$nmAtrTipoContrato ." = A." . vocontrato::$nmAtrTipoContrato;
		$queryJoinMAxDataAssATUAL .= " \nAND B." .$nmatributoDtAssinatura ." = A." . vocontrato::$nmAtrDtAssinaturaContrato;		
		
		$queryJoinMAxDataAssATUAL .= "\n ";			

		//atributos do termo atual consolidado
		$arrayAtribTermoAtual = filtroConsultarContratoConsolidacao::getColecaoNomeAtributosTabelaContratoConsolidada($nmTabContratoMAXSq, $nmatributoSQMAX, $nmatributoDtAssinaturaMAX);
		$strAtributosTermoAtual = getSQLStringFormatadaColecaoAtributosTabela($arrayAtribTermoAtual);

		//por fim, inclui o filtro para pegar o sq mais atual ainda que com datas de assinaturas iguais		
		$sqlSQMAX = filtroConsultarContratoConsolidacao::getSqlFiltroSQMAximoContrato("A", "B", " AND $strFiltroAdicionalAtual");
				
		$queryJoinMATER .= "SELECT $nmTabContratoInterna.*,$strAtributosTermoAtual FROM $nmTabContratoInterna ";
		$queryJoinMATER .= " LEFT JOIN ($queryJoinMAxDataAssATUAL WHERE $sqlSQMAX) $nmTabContratoMAXSq ";
		$queryJoinMATER .= " ON $nmTabContratoInterna." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoMAXSq . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoinMATER .= "\n AND $nmTabContratoInterna." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoMAXSq . "." . vocontrato::$nmAtrCdContrato;
		$queryJoinMATER .= "\n AND $nmTabContratoInterna." .vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoMAXSq . "." . vocontrato::$nmAtrTipoContrato;
		
		$queryJoinMATER .= " LEFT JOIN $nmTabelaContratoInfo ";
		$queryJoinMATER .= " \nON $nmTabelaContratoInfo.".vocontrato::$nmAtrAnoContrato." = $nmTabContratoInterna." . vocontrato::$nmAtrAnoContrato;
		$queryJoinMATER .= " \nAND $nmTabelaContratoInfo.".vocontrato::$nmAtrCdContrato ." = $nmTabContratoInterna." . vocontrato::$nmAtrCdContrato;
		$queryJoinMATER .= " \nAND $nmTabelaContratoInfo.".vocontrato::$nmAtrTipoContrato ." = $nmTabContratoInterna." . vocontrato::$nmAtrTipoContrato;
		$queryJoinMATER .= " \nAND $nmTabelaContratoInfo.".voContratoInfo::$nmAtrInDesativado ." = 'N'";
		
		$queryJoinMATER .= " WHERE $strFiltroAdicionalMATER ";
		$queryJoinMATER .= "\n ";		
		/****************/
		
		//echo $queryJoinMATER;
		return $queryJoinMATER;
	}

	function getSQLValuesUpdateProcLicitatorio($vo) {
		//$vo = new voContratoInfo();
		$retorno = "";
		$sqlConector = "";

		$vopl = $vo->vopl;
		//$vo = new voContratoInfo();
		$retorno .= $sqlConector . voContratoInfo::$nmAtrProcLicitatorio . " = " . $this->getVarComoString($vo->procLicitatorio);

		$sqlConector = ",";
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrAno . " = " . $this->getVarComoNumero($vopl->ano);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCd . " = " . $this->getVarComoNumero($vopl->cd);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdModalidade . " = " . $this->getVarComoString($vopl->cdModalidade);
		$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdCPL . " = " . $this->getVarComoNumero($vopl->cdCPL);

		$retorno .= $sqlConector . voContratoInfo::$nmAtrPLOrgao . " = " . $this->getVarComoString($vo->orgaoPL);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPLOrgaoSetor . " = " . $this->getVarComoNumero($vo->cdOrgaoPL);
		$retorno .= $sqlConector . voContratoInfo::$nmAtrCdPessoaContratada . " = " . $this->getVarComoNumero($vo->cdPessoaContratada);

		//var_dump($vopl);

		//throw new excecaoAtributoInvalido("ATRIBUTO A CORRIGIR:" . $vopl->cdCPL);

		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		//throw new excecaoAtributoInvalido($retorno);
		return $retorno;
	}

	/**
	 *  Regra A: Se a vigência total for menor ou igual a 365 dias (1 ano),
        -- o valor anual assume diretamente o valor global do contrato.                
        Regra B: Se a vigência for maior que 1 ano, calculamos o valor anual proporcional:
        -- ((valor_global / total_dias_vigencia) * 365)
        -- Nota: Usamos o Valor Global dividido pelos dias totais para achar o valor diário exato,
        -- e multiplicamos por 365 para projetar exatamente 1 ano (período anualizado).

	 * @param boolean $isAnual
	 * @return string
	 */
	function getSQLAtributoValorContratoConsolidado($pArrayNmAtributosSQL, $isAnual=false, $nmcampoatributoretorno=null){
	    $nmcampoVlGlobal = $pArrayNmAtributosSQL[0];
	    $nmcampoDtInicial = $pArrayNmAtributosSQL[1];
	    $nmcampoDtFinal = $pArrayNmAtributosSQL[2];
	    
	    if(isAtributoValido($nmcampoatributoretorno)){
	        $nmcampoatributoretorno = " AS $nmcampoatributoretorno";
	    }
	    
	    $retorno = $nmcampoVlGlobal;
	    
	    if($isAnual){
	        $sqlDif = getDataSQLDiferencaDias($nmcampoDtInicial, $nmcampoDtFinal);
	        $sqlDif = "$sqlDif + 1";
	        
	        $retorno = "    CASE
            WHEN ($sqlDif) <= 365 THEN $nmcampoVlGlobal
            ELSE ROUND(($nmcampoVlGlobal / ($sqlDif)) * 365, 2)
            END $nmcampoatributoretorno";	        
	    }
	    
	    return $retorno;
	}
}
?>