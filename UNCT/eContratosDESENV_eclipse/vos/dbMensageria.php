<?php
include_once(caminho_lib. "dbprocesso.obj.php");

  Class dbMensageria extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = FALSE;
  	
  	function consultarPorChaveTela($vo, $isHistorico) {
  		static::$FLAG_PRINTAR_SQL = false;
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
  		$nmTabelaContratoPlanilha = vocontrato::getNmTabelaStatic ( false );
  		$nmTabelaPessoa = vopessoa::getNmTabelaStatic ( false );
  		$nmTabelaPessoaGestor = filtroManterMensageria::$NM_TAB_GESTOR;
  		$nmTabelaPessoaFiscal = filtroManterMensageria::$NM_TAB_FISCAL;
  		
  		$colecaoAtributoCoalesceNmPessoa = array(
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrNome,
  				$nmTabelaContratoInfo . "." . vocontrato::$nmAtrContratadaContrato,
  		);
  		 
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInSeraProrrogado,
  				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInPrazoProrrogacao,
  				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrSEIContratoSubstituto,
  				"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdPessoaFiscal,
  				voContratoInfo::getAtributoSQLDHUltimaAlteracaoEntidade(),
  				"$nmTabelaContratoPlanilha." . vocontrato::$nmAtrSqContrato,
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd. " AS " . voContratoInfo::$nmAtrCdPessoaGestor,
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrNome. " AS " . voContratoInfo::$IDREQNmPessoaGestor,
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrEmail,
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrEmail . " AS " . filtroManterMensageria::$NmColEmailGestor,
  				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrEmail . " AS " . filtroManterMensageria::$NmColEmailFiscal,
  				/*getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome),*/
  		);
  		  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaContratoInfo;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabela . "." . voMensageria::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato. "=" . $nmTabela . "." . voMensageria::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabela . "." . voMensageria::$nmAtrTipoContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInDesativado . "='N'";
  		
  		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa " . $nmTabelaPessoaGestor;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor;
  		$queryJoin .= " AND " . $nmTabelaPessoaGestor . "." . voContratoInfo::$nmAtrInDesativado . "='N'";

  		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoa " . $nmTabelaPessoaFiscal;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaFiscal;
  		$queryJoin .= " AND " . $nmTabelaPessoaFiscal . "." . voContratoInfo::$nmAtrInDesativado . "='N'";
  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaContratoPlanilha;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabelaContratoPlanilha . "." . vocontrato::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato. "=" . $nmTabelaContratoPlanilha . "." . vocontrato::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabelaContratoPlanilha . "." . vocontrato::$nmAtrTipoContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoPlanilha . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
  		
  		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
  	}

  	/**
  	 * metodo tambem usado para pegar os dados a serem enviados como alerta ao gestor
  	 * @param voMensageria $vo
  	 * @param filtroManterMensageria $filtro 
  	 * @see dbprocesso::consultarTelaConsulta()
  	 */
  	function consultarTelaConsulta($vo, $filtro, $ignorar1=null) {
  		//static::$FLAG_PRINTAR_SQL = true;
  		$isHistorico = $filtro->isHistorico();
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );  		
  		$nmTabelaContrato = filtroManterMensageria::$NM_TAB_CONTRATO_MAX;
  		//$nmTabelaContrato = vocontrato::getNmTabela();
  		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
  		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
  		$nmTabelaPessoaGestor = filtroManterMensageria::$NM_TAB_GESTOR;
  		$nmTabelaPessoaFiscal = filtroManterMensageria::$NM_TAB_FISCAL;
  		$nmTabelaMsgRegistro = voMensageriaRegistro::getNmTabelaStatic ( false );
  		$nmTabMsgRegistroMAXSq = filtroManterMensageria::$NM_TAB_MSGREGISTRO_MAX_SQ;
  		
  		$nmTabContratoATUAL = filtroConsultarContratoConsolidacao::$NmTabContratoConsolidado;
  		
  		$nmTabOrgaoGestor = vogestor::getNmTabela();
  		$consultarOrgaoSuperior = $filtro->inTrazerDadosOrgaoGestorSuperior;
  	
  		$colecaoAtributoCoalesceNmPessoa = array(
  				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,  				
  		);
  	
  		$nmColDTFim = voMensageria::$nmAtrDtFim;
  		$sqlDataFimMensageriaVigente = "$nmColDTFim IS NULL OR $nmColDTFim<=" . getDataSQL(getDataHoje());
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				filtroManterMensageria::getColunaDtUltimoEnvio(). " AS " . voMensageria::$nmCOLDhUltimoEnvio,
  				$nmTabMsgRegistroMAXSq . "." . voMensageriaRegistro::$nmAtrSq,
  				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtPublicacaoContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtAssinaturaContrato,
  				$nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrEmailsAlternativosGestao,
  				$nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInSeraProrrogado,
  				//$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
  				getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome),
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . " AS " . voContratoInfo::$nmAtrCdPessoaGestor,
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrNome . " AS " . voContratoInfo::$IDREQNmPessoaGestor,  				
  				$nmTabelaPessoaGestor . "." . vopessoa::$nmAtrEmail,
  				$nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrNome . " AS " . voContratoInfo::$IDREQNmPessoaFiscal,
  				"$nmTabelaPessoaFiscal." . vopessoa::$nmAtrEmail . " AS " . filtroManterMensageria::$NmColEmailFiscal,
  				getSQLCASE(voMensageria::$nmAtrInHabilitado, getVarComoString(constantes::$CD_NAO), voMensageria::$nmAtrInHabilitado
  							, getSQLCASEBooleano($sqlDataFimMensageriaVigente, getVarComoString(constantes::$CD_SIM), getVarComoString(constantes::$CD_NAO))
  							, filtroManterMensageria::$NmColInAtivo
  						),
  		        
  		        "$nmTabContratoATUAL." . filtroConsultarContratoConsolidacao::$NmColDtFimVigencia
  		);
  		
  		if($consultarOrgaoSuperior){
  		    $arrayColunasRetornadas[] = filtroManterGestor::$NmColCdOrgaoPai;
  		    $arrayColunasRetornadas[] = filtroManterGestor::$NmColEmailOrgaoPai;
  		}
  	  	  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaContratoInfo;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrAnoContrato . "=" . $nmTabela . "." . voMensageria::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdContrato. "=" . $nmTabela . "." . voMensageria::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrTipoContrato . "=" . $nmTabela . "." . voMensageria::$nmAtrTipoContrato;
  		$queryJoin .= " AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
  		 
  		$strFiltroCarac = getSQLBuscarStringCampoSeparador(array(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO),vocontrato::$nmAtrInCaracteristicas);
  		$strFiltroCarac .= " \nOR ". vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
  		$queryAdicionalWhereInterno = vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL AND ($strFiltroCarac)"; 
  		$queryJoin .= dbContratoEventoItem::getQueryContratoTermoAtualArray(
  				array(
  				$nmTabelaContratoInfo, 
  				$nmTabelaContrato,
  				"\n left JOIN ",
  				$queryAdicionalWhereInterno, 
  				false));
  		  		
  		/*$queryJoin .= "\n left JOIN " . $nmTabelaContrato;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . voMensageria::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . voMensageria::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . voMensageria::$nmAtrTipoContrato;*/
  	
  		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
  		$queryJoin .= " AND $nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";  	
  		
  		$queryJoin .= dbContratoInfo::getJoinTabelaPessoaGestao($nmTabelaContratoInfo, $nmTabelaPessoaGestor, voContratoInfo::$nmAtrCdPessoaGestor);
  		  		 
  		/*$queryJoin .= "\n LEFT JOIN $nmTabelaPessoaContrato $nmTabelaPessoaGestor";
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaGestor . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaGestor;*/
  		
  		$queryJoin .= "\n LEFT JOIN $nmTabelaPessoaContrato $nmTabelaPessoaFiscal";
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaFiscal . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrCdPessoaFiscal;
  		$queryJoin .= " AND $nmTabelaPessoaFiscal." . vopessoa::$nmAtrInDesativado . "='N'";
  		
  		$groupbyinterno = "$nmTabelaMsgRegistro." . voMensageriaRegistro::$nmAtrSqMensageria;
  		
  		$queryJoin .= "\n LEFT JOIN ";
  		$queryJoin .= " (SELECT " . $groupbyinterno . ", MAX(" . voMensageriaRegistro::$nmAtrSq. ") AS " . voMensageriaRegistro::$nmAtrSq
  		. " FROM " . $nmTabelaMsgRegistro;
  		$queryJoin .= " GROUP BY " . $groupbyinterno;
  		$queryJoin .= "\n) " . $nmTabMsgRegistroMAXSq;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabela . "." . voMensageria::$nmAtrSq . "=" . $nmTabMsgRegistroMAXSq . "." . voMensageriaRegistro::$nmAtrSqMensageria;

  		$queryJoin .= "\n LEFT JOIN $nmTabelaMsgRegistro";
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabMsgRegistroMAXSq . "." . voMensageriaRegistro::$nmAtrSq . "=" . $nmTabelaMsgRegistro . "." . voMensageriaRegistro::$nmAtrSq;
  		$queryJoin .= " AND " . $nmTabela . "." . voMensageria::$nmAtrSq . "=" . $nmTabelaMsgRegistro . "." . voMensageriaRegistro::$nmAtrSqMensageria; 
  		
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
  		
  		$arrayGroupby = array("$nmTabela.".voMensageria::$nmAtrSq, "$nmTabela.".voMensageria::$nmAtrAnoContrato, "$nmTabela.".voMensageria::$nmAtrCdContrato, "$nmTabela.".voMensageria::$nmAtrTipoContrato);

  		if($isHistorico){
  			$arrayGroupby[] = voMensageria::$nmAtrSqHist;
  		}
  		$filtro->groupby = $arrayGroupby; 
  	  	
  		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
  	}
  	
  	function validar($vo){
  	    $isFuncaoVeioTela = isPaginaNomeContemString("/funcoes/confirmar.php");
  	    $isGestorObrigatorio = !$isFuncaoVeioTela;
  	    if($isGestorObrigatorio){
  	        //$vomensa = new voMensageria();
  	        $vocontratoinfo = $vo->vocontratoinfo;
  	        $vocontratoInformacoesGerais = new voContratoInfo();
  	        $registro = $vocontratoInformacoesGerais->dbprocesso->consultarPorChaveTela($vocontratoinfo, false);
  	        $vocontratoInformacoesGerais->getDadosBanco($registro);
  	        
  	        if($vocontratoInformacoesGerais->cdPessoaGestor == null){
  	            throw new excecaoGenerica("O contrato não possui gestor cadastrado.");
  	        }
  	        
  	        $vopessoa = new vopessoa();
  	        $vopessoa->cd =$vocontratoInformacoesGerais->cdPessoaGestor;
  	        $registro = $vopessoa->dbprocesso->consultarPorChaveTela($vopessoa, false);
  	        $vopessoa->getDadosBanco($registro);
  	        
  	        $email = $vopessoa->email;
  	        if($email == null || $email == ""){
  	            throw new excecaoGenerica("O e-mail do gestor do contrato não é válido.");
  	        }
  	    }
  	}
  	 
  	function incluir($vo){
  		$this->validar($vo);  			
  		return parent::incluir($vo);
  	}
  	
  	function alterar($vo) {
  		// Start transaction
  		$this->cDb->retiraAutoCommit ();
  		try {
  			parent::alterarComTransacao ( $vo, false );  			
  			$this->setVOContratoInfoAAlterar($vo);  			
  			// End transaction
  			
  			$vousuinfo = getVOUsuarioInfoLogado();
  			$isUsuExterno = dominioPermissaoUsuario::isFuncaoAcessoListaBrancaVO($vo, $vousuinfo);
  			if($isUsuExterno){
  				voMensageriaRegistro::getMensagemPadraoAlteracaoUsuExterno($vo, $vousuinfo);  				
  			}
  			$this->cDb->commit ();
  		} catch ( Exception $e ) {
  			$this->cDb->rollback ();
  			//varDumpAdmin("rollback");
  			throw $e;
  		}  		 
  		return $vo;
  	}
  	  	
  	/**
  	 * indica quais atributos especificos tiveram alteracao solicitada
  	 * @param voMensageria $vo
  	 */
  	function setVOContratoInfoAAlterar($vo){
  		try{
  			//$vo= new voMensageria();
  			$voContratoinfo = $vo->vocontratoinfo;
  			//varDumpAdmin($voContratoinfo);
 			//throw new excecaoAtributoInvalido("CALMA");
  			//pega os dados atualizados do VO
  			//$voContratoinfo->getDadosFormulario(false);
  			//indica quais atributos serao usados na alteracao
  			//$voContratoinfo = new voContratoInfo();
  			$pArrayNmAtributos[voContratoInfo::$nmAtrInSeraProrrogado] = array("inSeraProrrogado", dominioTpDadosSQL::$CD_TP_DADO_STRING);
  			$pArrayNmAtributos[voContratoInfo::$nmAtrSEIContratoSubstituto] = array("SEIContratoSubstituto", dominioTpDadosSQL::$CD_TP_DADO_STRING); 
  			
  			//varDumpAdmin($pArrayNmAtributos);
  			$voContratoinfo = $this->alterarVOAtributosEspecificos($voContratoinfo, $pArrayNmAtributos, false);  			 
  			//$vo = new voMensageria();
  			if($voContratoinfo != null){
  				$vo->setMsgComplementarRetornoTelaDeUmVO($voContratoinfo);
  			}  				
  		}catch(excecaoAlteracaoEspecificaSemDadosAlterar $exespec){
  			//$vo = new voMensageria();
  			$vo->acrescentarMsgComplementarRetornoTela($exespec->getMsgEconti());
  		}		
  	}
  	 
  	function excluir($vo) {
  		// Start transaction
  		$this->cDb->retiraAutoCommit ();
  		try {
			$this->excluirMensageriaRegistro ( $vo );
  			$vo = parent::excluir ( $vo );
  			// End transaction
  			$this->cDb->commit ();
  		} catch ( Exception $e ) {
  			$this->cDb->rollback ();
  			throw new Exception ( $e->getMessage () );
  		}
  		return $vo;
  	}
  	function excluirMensageriaRegistro($voMensageria) {  		
  		$voMesgRegistroTemp = new voMensageriaRegistro();
  		$nmTabela = $voMesgRegistroTemp->getNmTabelaEntidade ( false );  		
  		$query = "DELETE FROM " . $nmTabela;
  		$query .= "\n WHERE " . voMensageriaRegistro::$nmAtrSqMensageria . " = " . $voMensageria->sq;

  		// echo $query;
  		return $this->atualizarEntidade ( $query );
  	}
  	 
  	/**
  	 * 
  	 * @param voMensageria $vo
  	 * @return string
  	 */
  	function getSQLValuesInsert($vo){
  		  		
		$retorno = "";
		
		$retorno.= $this-> getVarComoNumero($vo->vocontratoinfo->anoContrato). ",";
		$retorno.= $this-> getVarComoNumero($vo->vocontratoinfo->cdContrato). ",";
		$retorno.= $this-> getVarComoString($vo->vocontratoinfo->tipo). ",";
		
		$retorno.= $this-> getVarComoString($vo->tipo). ",";		
		$retorno.= $this-> getVarComoData($vo->dtInicio). ",";
		$retorno.= $this-> getVarComoData($vo->dtFim). ",";
        $retorno.= $this-> getVarComoString("S"). ",";
        $retorno.= $this-> getVarComoNumero($vo->numDiasFrequencia). ",";
        $retorno.= $this-> getVarComoString($vo->SEIProrrogacao). ",";
        $retorno.= $this-> getVarComoString($vo->inCaracteristicas). ",";
        $retorno.= $this-> getVarComoString($vo->obs);
        
        $retorno.= $vo->getSQLValuesInsertEntidade();
		        
		return $retorno;                
    }
      
    /**
     * 
     * @param voMensageria $vo
     * @return string
     */
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";
                
        if($vo->dtInicio != null){
        	$retorno.= $sqlConector . voMensageria::$nmAtrDtInicio . " = " . $this->getVarComoData($vo->dtInicio);
        	$sqlConector = ",";
        }        
        
        if($vo->dtFim != null){
        	$retorno.= $sqlConector . voMensageria::$nmAtrDtFim. " = " . $this->getVarComoData($vo->dtFim);
        	$sqlConector = ",";
        }
        
        if($vo->tipo != null){
        	$retorno.= $sqlConector . voMensageria::$nmAtrTipo . " = " . $this->getVarComoString($vo->tipo);
        	$sqlConector = ",";
        }
        
        if($vo->inHabilitado != null){
            $retorno.= $sqlConector . voMensageria::$nmAtrInHabilitado . " = " . $this->getVarComoString($vo->inHabilitado);
            $sqlConector = ",";
        }
                
        if($vo->numDiasFrequencia != null){
        	$retorno.= $sqlConector . voMensageria::$nmAtrNumDiasFrequencia . " = " . $this->getVarComoNumero($vo->numDiasFrequencia);
        	$sqlConector = ",";
        }
        
        if (isAtributoValido($vo->SEIProrrogacao)) {
	        $retorno.= $sqlConector . voMensageria::$nmAtrSEIProrrogacao . " = " . $this->getVarComoString(voDemanda::getNumeroPRTSemMascara($vo->SEIProrrogacao));
    	    $sqlConector = ","; 
        }else{
        	$retorno .= $sqlConector . voMensageria::$nmAtrSEIProrrogacao . " = null ";
        	$sqlConector = ",";
        }                
        
        if($vo->obs != null){
        	$retorno.= $sqlConector . voMensageria::$nmAtrObs . " = " . $this->getVarComoString($vo->obs);
        	$sqlConector = ",";
        }
        
        $retorno .= $sqlConector . voMensageria::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ( $vo->inCaracteristicas);
        $sqlConector = ",";
        
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();
		        
		return $retorno;                
    }
   
}
?>