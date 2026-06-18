<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");
include_once (caminho_funcoes."contrato/dominioEspeciesContrato.php");
include_once (caminho_funcoes."pa/dominioSituacaoPA.php");

// .................................................................................................................
// Classe select
// cria um combo select html

  Class dbProcLicitatorio extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = false;
  	
  	function consultarPorChaveTela($vo, $isHistorico) {  		
  		$retorno = "";
  		// para o caso de haver mais de uma demanda por proclic
  		$retornoGeral = $this->consultarPorChaveTelaColecao ( $vo, $isHistorico, false);
  		if(!isColecaoVazia($retornoGeral)){
	  		if(sizeof($retornoGeral)==1){
	  			$retorno = $retornoGeral[0];
	  		}else{
	  			//$temDemandaEdital = false;
	  			foreach ($retornoGeral as $registrobanco){
	  				$voDemanda = new voDemanda();
	  				$voDemanda->getDadosBanco($registrobanco);
	  				
	  				if($voDemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL){
	  					//$temDemandaEdital = true;
	  					break;
	  				}
	  			}
	  			  			
	  			$retorno = $registrobanco;
	  			
	  		}
  		}else {
  			throw new excecaoChaveRegistroInexistente("", null, $vo);
  		}
  	
  		return $retorno;
  	}
    
  	function consultarPorChaveTelaColecao($vo, $isHistorico, $isConsultarPorChave) {
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		$nmTabelaDemandaPL = voDemandaPL::getNmTabela();
  		$nmTabelaDemanda = voDemanda::getNmTabela();
  		$nmTabelaSolicCompra = voSolicCompra::getNmTabelaStatic(false);
  		$nmTabelaGestor = vogestor::getNmTabelaStatic ( false );
  		$nmTabelaDocPL = voDocumentoPL::getNmTabelaStatic ( false );
  		$nmtabDoc = voDocumento::getNmTabela();
  	
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",  
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrCd,
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrAno,
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrTipo,
  				$nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrUG,
  				$nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrTipo,
  		        vogestor::$nmAtrSigla,
  		        
  		        "$nmtabDoc.".voDocumento::$nmAtrAno,
  		        "$nmtabDoc.".voDocumento::$nmAtrTp,
  		        "$nmtabDoc.".voDocumento::$nmAtrCdSetor,
  		        "$nmtabDoc.".voDocumento::$nmAtrSq,
  		        "$nmtabDoc.".voDocumento::$nmAtrLink,
  		        "$nmtabDoc.".voDocumento::$nmAtrLinkSEI,
  		);
  		
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaPL;
  		$queryFrom .= "\n ON $nmTabela." . voProcLicitatorio::$nmAtrCd . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdProcLic;
  		$queryFrom .= "\n AND $nmTabela." . voProcLicitatorio::$nmAtrAno . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoProcLic;
  		$queryFrom .= "\n AND $nmTabela." . voProcLicitatorio::$nmAtrCdModalidade . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdModalidadeProcLic;
  		$queryFrom .= "\n AND $nmTabela." . voProcLicitatorio::$nmAtrCdCPL . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdCPL;
  		
  		$queryFrom .= "\n LEFT JOIN (SELECT * FROM $nmTabelaDemanda WHERE 
  					". voDemanda::$nmAtrInDesativado 
  					. "='N' AND ". voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL . ") $nmTabelaDemanda " ;
  		$queryFrom .= "\n ON $nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdDemanda;
  		$queryFrom .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoDemanda;  		

  		$queryFrom .= "\n LEFT JOIN " . $nmTabelaSolicCompra;
  		$queryFrom .= "\n ON ";
  		$queryFrom .= $nmTabela . "." . voSolicCompra::$nmAtrAno . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrAno;
  		$queryFrom .= "\n AND " . $nmTabela . "." . voSolicCompra::$nmAtrCd . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrCd;
  		$queryFrom .= "\n AND $nmTabelaSolicCompra." . voSolicCompra::$nmAtrInDesativado . "='N'";
  		
  		$queryFrom .= "\n LEFT JOIN " . $nmTabelaDocPL;
  		$queryFrom .= "\n ON ";
  		$queryFrom .= $nmTabela . "." . voProcLicitatorio::$nmAtrAno . "=" . $nmTabelaDocPL . "." . voProcLicitatorio::$nmAtrAno;
  		$queryFrom .= "\n AND " . $nmTabela . "." . voProcLicitatorio::$nmAtrCd . "=" . $nmTabelaDocPL . "." . voProcLicitatorio::$nmAtrCd;
  		$queryFrom .= "\n AND " . $nmTabela . "." . voProcLicitatorio::$nmAtrCdModalidade . "=" . $nmTabelaDocPL . "." . voProcLicitatorio::$nmAtrCdModalidade;
  		$queryFrom .= "\n AND " . $nmTabela . "." . voProcLicitatorio::$nmAtrCdCPL . "=" . $nmTabelaDocPL . "." . voProcLicitatorio::$nmAtrCdCPL;
  		$queryFrom .= "\n AND $nmTabela." . voSolicCompra::$nmAtrInDesativado . "='N'";
  		
  		$queryFrom .= "\n LEFT JOIN " . $nmtabDoc;
  		$queryFrom .= "\n ON ";
  		$queryFrom .= $nmtabDoc . "." . voDocumento::$nmAtrAno . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrAno;
  		$queryFrom .= "\n AND " . $nmtabDoc . "." . voDocumento::$nmAtrCdSetor . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrCdSetor;
  		$queryFrom .= "\n AND " . $nmtabDoc . "." . voDocumento::$nmAtrTp . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrTp;
  		$queryFrom .= "\n AND " . $nmtabDoc . "." . voDocumento::$nmAtrSq . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrSq;
  		
  		$queryFrom .= "\n left JOIN " . $nmTabelaGestor;
  		$queryFrom .= "\n ON ";
  		$queryFrom .= "$nmTabelaGestor." . vogestor::$nmAtrCd . "=$nmTabela." . voProcLicitatorio::$nmAtrCdOrgaoResponsavel;
  		
  		
  		$atributoDesativadoDemanda = "$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado; 
  		
  		$queryWhere = " WHERE ";
  		$queryWhere .=  "($atributoDesativadoDemanda IS NULL OR ($atributoDesativadoDemanda IS NOT NULL AND $atributoDesativadoDemanda='N')) AND ";
  		$queryWhere .= $vo->getValoresWhereSQLChave ( $isHistorico );
  		
  		//echo $queryWhere;
  		//traz apenas a demanda do tipo EDITAL
  		//$queryWhere .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrTipo . " = " . dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL;
  		/*if($isFiltrarPorDemandaEdital){
  			$queryWhere .= "\n AND $nmTabelaDemanda.". voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL;
  		}*/
  		return $this->consultarMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $queryWhere, $isHistorico, $isConsultarPorChave );
  		
  		//return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $isHistorico );
  	}
    
    function consultarTelaConsulta($vo, $filtro, $ignorar1=null){
        //static::$FLAG_PRINTAR_SQL = true;
    	$isHistorico = ("S" == $filtro->cdHistorico);
    	$nmTabela = $vo->getNmTabelaEntidade($isHistorico);    	
    	$nmTabelaContrato = vocontrato::getNmTabelaStatic(false);
    	$nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);
    	$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
    	$nmTabelaDemandaPL = voDemandaPL::getNmTabelaStatic(false);
    	$nmTabelaSolicCompra = voSolicCompra::getNmTabelaStatic(false);
    	//$nmTabelaPessoaContrato = $filtro->nmTabelaPessoaContrato;
    	$nmTabelaPessoaPregoeiro = filtroManterProcLicitatorio::$nmTabelaPregoeiro;
    	
    	$colunaUsuHistorico = "";
    	
    	if ($isHistorico) {
    		$sqHist = $nmTabela . "." . voPA::$nmAtrSqHist;
    		$colunaUsuHistorico = self::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voProcLicitatorio::$nmAtrNmUsuarioOperacao;
    	}
    	$arrayColunasRetornadas = array (
    			$nmTabela . ".*",
    			$nmTabelaDemanda . "." . voDemanda::$nmAtrSituacao,
    			$nmTabelaPessoaPregoeiro . "." . vopessoa::$nmAtrCd,
    			$nmTabelaPessoaPregoeiro . "." . vopessoa::$nmAtrNome . " AS " . filtroManterProcLicitatorio::$nmColNomePregoeiro,    			 
    			$colunaUsuHistorico,
    			$sqHist
    	);
    	        
    	$queryJoin .= "\n LEFT JOIN ". vopessoa::getNmTabela();
    	$queryJoin .= " ". $nmTabelaPessoaPregoeiro . " \n ON ". $nmTabela . "." . voProcLicitatorio::$nmAtrCdPregoeiro . "=" . $nmTabelaPessoaPregoeiro . "." . vopessoa::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaPL;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabela . "." . voProcLicitatorio::$nmAtrAno . "=" . $nmTabelaDemandaPL . "." . voDemandaPL::$nmAtrAnoProcLic;
        $queryJoin .= "\n AND " . $nmTabela . "." . voProcLicitatorio::$nmAtrCd . "=" . $nmTabelaDemandaPL . "." . voDemandaPL::$nmAtrCdProcLic;
        $queryJoin .= "\n AND " . $nmTabela . "." . voProcLicitatorio::$nmAtrCdModalidade . "=" . $nmTabelaDemandaPL . "." . voDemandaPL::$nmAtrCdModalidadeProcLic;
        $queryJoin .= "\n AND " . $nmTabela . "." . voProcLicitatorio::$nmAtrCdCPL . "=" . $nmTabelaDemandaPL . "." . voDemandaPL::$nmAtrCdCPL;
                
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaDemanda;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabelaDemandaPL . "." . voDemandaPL::$nmAtrAnoDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabelaDemandaPL . "." . voDemandaPL::$nmAtrCdDemanda . "=" . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd;
        
        $queryJoin .= "\n LEFT JOIN " . $nmTabelaSolicCompra;
        $queryJoin .= "\n ON ";
        $queryJoin .= $nmTabela . "." . voSolicCompra::$nmAtrAno . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrAno;
        $queryJoin .= "\n AND " . $nmTabela . "." . voSolicCompra::$nmAtrCd . "=" . $nmTabelaSolicCompra . "." . voSolicCompra::$nmAtrCd;
        $queryJoin .= "\n AND $nmTabelaSolicCompra." . voSolicCompra::$nmAtrInDesativado . "='N'";
        
        //$filtro->tpDemanda = dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL;
        $groupby = array("$nmTabela.". voProcLicitatorio::$nmAtrAno,
        		"$nmTabela.". voProcLicitatorio::$nmAtrCd,
        		"$nmTabela.". voProcLicitatorio::$nmAtrCdModalidade,
        		"$nmTabela.". voProcLicitatorio::$nmAtrCdCPL);
        $filtro->groupby = $groupby; 
        
        //$filtro->cdEspecieContrato = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
        
        return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );        
    }

    /**
     *
     * @param voProcLicitatorio $vo
     * @return string
     */
    function manterVODOC($vo) {
        $vodoc = $vo->vodoc;
        if ($vodoc != null && $vodoc->isDocValido ()) {
            $vodocPL = new voDocumentoPL ();
            $vodocPL->vodoc = $vodoc;
            $vodocPL->voPL = $vo;
            
            $log .= "<br>".$this->excluirDocPL($vodocPL );
            $log .= "<br>".$this->incluirDocPL($vodocPL );
            /*try {
                $log .= "<br>".$this->incluirDocPL ( $vodocPL );
            } catch (excecaoChaveRegistroDuplicado $e) {
                $log .= "<br>Documento já existe e permanece inalterado";
            } */           
            
        }else{
            $log = "Não há documento para relacionar.";
        }
        return $log;
    }
    
    /**
     *
     * @param voProcLicitatorio $vo
     * @see dbprocesso::incluir()
     */
    function incluir($vo) {
        //$this->validar($vopessoa, true);
        // Start transaction
        $this->cDb->retiraAutoCommit ();
        try {
            $log = $this->manterVODOC($vo);
            $vo->acrescentarMsgComplementarRetornoTela($log);
            
            parent::incluir ($vo);
            // End transaction
            $this->cDb->commit ();
        } catch ( Exception $e ) {
            $this->cDb->rollback ();
            throw $e;
        }
        return $vo;
    }
    
    /**
     * 
     * @param voProcLicitatorio $vo
     * @see dbprocesso::alterar()
     */
    function alterar($vo) {        
        //$this->validar($vopessoa, true);
        // Start transaction
        $this->cDb->retiraAutoCommit ();
        try {
            $log = $this->manterVODOC($vo);
            $vo->acrescentarMsgComplementarRetornoTela($log);            
            
            parent::alterarComTransacao($vo, false);
            // End transaction
            $this->cDb->commit ();
        } catch ( Exception $e ) {
            $this->cDb->rollback ();
            throw $e;
        }        
        return $vo;
    }
    
    /**
     * 
     * @param voDocumentoPL $vodocPL
     */
    function incluirDocPL($vodocPL) {
        $log = "Documento PL incluído com sucesso.";
        $db = new dbDocumentoPL();
        $db->copiarConexao($this);
        $db->incluir($vodocPL);
        return $log;
    }
    /**
     * 
     * @param voDocumentoPL $vodocPL
     * @return string
     */
    /*function excluirDocPL($vodocPL) {
        $log = "Documento PL excluído com sucesso.";
        try {
            $db = new dbDocumentoPL();
            $db->copiarConexao($this);
            $db->excluir($vodocPL);            
        } catch (Exception $e) {
            $log = $e->getMessage();            
        }
        return $log;
    }*/

    /**
     *
     * @param voDocumentoPL $vodocPL
     * @return string
     */    
    function excluirDocPL($vodocPL) {
        $log = "Documento PL excluído com sucesso.";
        
        $vo = new voDocumentoPL();
        $nmTabela = $vo->getNmTabelaEntidade ( false );
        $query = "DELETE FROM " . $nmTabela;
        $query .= "\n WHERE " . $vodocPL->getValoresWhereSQLChave(false);        
        // echo $query;
        //throw new excecaoGenerica($query);
        $this->atualizarEntidade ( $query );
        return $log;
    }    
    
    /**
     * 
     * @param voProcLicitatorio $vo
     * @return string
     */
    function getSQLValuesInsert($vo, $isapenasChave=false){
    	if($vo->cd == null){
    		$vo->cd = $this->getProximoSequencialChaveComposta (voProcLicitatorio::$nmAtrCd, $vo );
    	}
    	
		$retorno = "";		
		$retorno.= $this-> getVarComoNumero($vo->ano) . ",";
		$retorno.= $this-> getVarComoNumero($vo->cd) . ",";
		$retorno.= $this-> getVarComoString($vo->cdModalidade). ",";
		$retorno.= $this-> getVarComoNumero($vo->cdCPL). ",";
		
		if(!$isapenasChave){
		    $retorno.= $this-> getVarComoNumero($vo->cdOrgaoResponsavel) . ",";
		    $retorno.= $this-> getVarComoNumero($vo->numModalidade). ",";
		    $retorno.= $this-> getVarComoString($vo->tipo). ",";
		    $retorno.= $this-> getVarComoNumero($vo->cdPregoeiro). ",";
		    
		    $retorno.= $this-> getVarComoNumero($vo->idFundamentoLegal). ",";
		    $retorno.= $this-> getVarComoNumero($vo->idModalidadePNCP). ",";
		    $retorno.= $this-> getVarComoNumero($vo->idCriterioJulgamentoPNCP). ",";
		    
		    $retorno.= $this-> getVarComoData($vo->dtAbertura). ",";
		    $retorno.= $this-> getVarComoData($vo->dhEncerramento). ",";
		    $retorno.= $this-> getVarComoData($vo->dtPublicacao). ",";
		    $retorno.= $this-> getVarComoString($vo->objeto). ",";
		    $retorno.= $this-> getVarComoString($vo->obs). ",";
		    $retorno.= $this-> getVarComoNumero($vo->situacao). ",";
		    $retorno.= $this-> getVarComoString($vo->inCaracteristicas). ",";
		    $retorno.= $this-> getVarComoString($vo->docsLicitantes). ",";
		    $retorno.= $this-> getVarComoDecimal($vo->valor) . ",";
		    
		    $retorno.= $this-> getVarComoNumero($vo->vosoliccompra->ano). ",";
		    $retorno.= $this-> getVarComoNumero($vo->vosoliccompra->cd);
		    $retorno.= $vo->getSQLValuesInsertEntidade();
		}
	
		return $retorno;
	}	
       
	/**
	 * 
	 * @param voProcLicitatorio $vo
	 * @return string
	 */
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";
                        
        if($vo->tipo != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrTipo . " = " . $this->getVarComoString($vo->tipo);
        	$sqlConector = ",";
        }
        
        if($vo->cdModalidade != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrCdModalidade . " = " . $this->getVarComoString($vo->cdModalidade);
        	$sqlConector = ",";
        }
                
        if($vo->numModalidade != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrNumModalidade . " = " . $this->getVarComoNumero($vo->numModalidade);
        	$sqlConector = ",";
        }
        
        if($vo->objeto != null){
            $retorno.= $sqlConector . voProcLicitatorio::$nmAtrObjeto . " = " . $this->getVarComoString($vo->objeto);
            $sqlConector = ",";
        }
        
        if($vo->obs != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrObservacao . " = " . $this->getVarComoString($vo->obs);
        	$sqlConector = ",";
        }
                
        $retorno.= $sqlConector . voProcLicitatorio::$nmAtrIdFundamentoLegal . " = " . $this->getVarComoNumero($vo->idFundamentoLegal);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voProcLicitatorio::$nmAtrIdModalidadePNCP . " = " . $this->getVarComoNumero($vo->idModalidadePNCP);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voProcLicitatorio::$nmAtrIdCriterioJulgamentoPNCP . " = " . $this->getVarComoNumero($vo->idCriterioJulgamentoPNCP);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voProcLicitatorio::$nmAtrDtAbertura . " = " . $this->getVarComoData($vo->dtAbertura);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voProcLicitatorio::$nmAtrDhEncerramento . " = " . $this->getVarComoDataHoraMinuto($vo->dhEncerramento);
        $sqlConector = ",";
        
        if($vo->dtPublicacao != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrDtPublicacao . " = " . $this->getVarComoData($vo->dtPublicacao);
        	$sqlConector = ",";
        }
        
        if($vo->situacao != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrSituacao. " = " . $this->getVarComoNumero($vo->situacao);
        	$sqlConector = ",";
        }
        
        if($vo->inCaracteristicas != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrInCaracteristicas . " = " . $this->getVarComoString($vo->inCaracteristicas);
        	$sqlConector = ",";
        }
        
        if($vo->docsLicitantes != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrDocsLicitantes . " = " . $this->getVarComoString($vo->docsLicitantes);
        	$sqlConector = ",";
        }
        
        if($vo->valor != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrValor . " = " . $this->getVarComoDecimal($vo->valor);
        	$sqlConector = ",";
        }
        
        if($vo->cdPregoeiro != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrCdPregoeiro . " = " . $this->getVarComoNumero($vo->cdPregoeiro);
        	$sqlConector = ",";
        }
        
        if($vo->cdCPL != null){
        	$retorno.= $sqlConector . voProcLicitatorio::$nmAtrCdCPL . " = " . $this->getVarComoNumero($vo->cdCPL);
        	$sqlConector = ",";
        }
        
        $retorno.= $sqlConector . voSolicCompra::$nmAtrAno . " = " . $this->getVarComoNumero($vo->vosoliccompra->anoSolicCotacao);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voSolicCompra::$nmAtrCd  . " = " . $this->getVarComoNumero($vo->vosoliccompra->cdSolicCotacao);
        $sqlConector = ",";        
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();
		        
		return $retorno;                
    }
}
?>