<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once 'voDocumento.php';

  Class dbDocumento extends dbprocesso{
  	
  	static $FLAG_PRINTAR_SQL = false;
            
  	function getProximoSqDoc($filtro){
  		//$filtro = new filtroManterDocumento();
  		$voentidade = new voDocumento();
  		$voentidade->cdSetor = $filtro->cdSetor; 
  		$voentidade->ano = $filtro->ano;
  		$voentidade->tp = $filtro->tp;
  		return $this->getProximoSequencialChaveComposta(voDocumento::$nmAtrSq, $voentidade);
  	}
  	 
  	function consultarTelaConsulta($arrayParamConsulta, $ignorar1=null, $ignorar2=null){
  		//static::$FLAG_PRINTAR_SQL = true;
  		$filtro = $arrayParamConsulta[0];
  		$voentidade = $filtro->voPrincipal;
  		if($voentidade  == null){
  			$voentidade = new voDocumento();
  		}
  		
  		$isHistorico = ("S" == $filtro->cdHistorico);
  		$nmTabela = $voentidade->getNmTabelaEntidade($isHistorico);
  		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
  		$nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);
  		$nmTabelaDemandaDoc = voDemandaTramDoc::getNmTabelaStatic(false);
  			
  		$arrayColunasRetornadas = array("$nmTabela.*");
  		//$atributosConsulta = "$nmTabela.*";
  		//$querySelect = "SELECT ". $atributosConsulta;
  		//$queryFrom .= "\n FROM ". $nmTabela;
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaDoc;
  		$queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDoc . "= $nmTabela." . voDocumento::$nmAtrAno;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrTpDoc . "= $nmTabela." . voDocumento::$nmAtrTp;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdSetorDoc . "= $nmTabela." . voDocumento::$nmAtrCdSetor;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrSqDoc . "= $nmTabela." . voDocumento::$nmAtrSq;
  		
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemanda;
  		$queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemanda." . voDemanda::$nmAtrAno;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemanda." . voDemanda::$nmAtrCd;
  		
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaContrato;
  		$queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;
  		
  		$groupby = array("$nmTabela." . voDocumento::$nmAtrAno,
  				"$nmTabela." . voDocumento::$nmAtrTp,
  				"$nmTabela." . voDocumento::$nmAtrCdSetor,
  				"$nmTabela." . voDocumento::$nmAtrSq,
  		);
  		
  		$filtro->groupby = $groupby;
  		
  		//echo $queryFrom;
  		
  		//return $this->consultarComPaginacaoQuery($voentidade, $filtro, $querySelect, $queryFrom);  
  		return parent::consultarMontandoQueryTelaConsulta ( $voentidade, $filtro, $arrayColunasRetornadas, $queryFrom );
  	}
  	
  	/**
  	 * 
  	 * @param filtroManterDocumento $filtro
  	 * @return void|string|array
  	 */
  	function consultarDocumentoDemanda($filtro){
  	   // static::$FLAG_PRINTAR_SQL = true;
        $voentidade = new voDemanda();  	    
  	    
  	    $isHistorico = false;
  	    $nmTabela = voDocumento::getNmTabela();
  	    $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
  	    $nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);
  	    $nmTabelaDemandaDoc = voDemandaTramDoc::getNmTabelaStatic(false);
  	    
  	    //$arrayColunasRetornadas = array("$nmTabela.*");
  	    $arrayColunasRetornadas[] = "$nmTabelaDemanda." . voDemanda::$nmAtrAno;
  	    $arrayColunasRetornadas[] = "$nmTabelaDemanda." . voDemanda::$nmAtrCd;
  	    $arrayColunasRetornadas[] = "$nmTabela." . voDocumento::$nmAtrAno;
  	    $arrayColunasRetornadas[] = "$nmTabela." . voDocumento::$nmAtrTp;
  	    $arrayColunasRetornadas[] = "$nmTabela." . voDocumento::$nmAtrCdSetor;
  	    $arrayColunasRetornadas[] = "$nmTabela." . voDocumento::$nmAtrSq;
  	    $arrayColunasRetornadas[] = "$nmTabela." . voDocumento::$nmAtrCdDocSEI;
  	    //$atributosConsulta = "$nmTabela.*";
  	    //$querySelect = "SELECT ". $atributosConsulta;
  	    //$queryFrom .= "\n FROM ". $nmTabela;
  	    
  	    $queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaDoc;
  	    $queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemanda." . voDemanda::$nmAtrAno;
  	    $queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemanda." . voDemanda::$nmAtrCd;
  	    
  	    $queryFrom .= "\n LEFT JOIN ". $nmTabela;
  	    $queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDoc . "= $nmTabela." . voDocumento::$nmAtrAno;
  	    $queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrTpDoc . "= $nmTabela." . voDocumento::$nmAtrTp;
  	    $queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdSetorDoc . "= $nmTabela." . voDocumento::$nmAtrCdSetor;
  	    $queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrSqDoc . "= $nmTabela." . voDocumento::$nmAtrSq;  	    
  	    
  	    $queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaContrato;
  	    $queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
  	    $queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;
  	    
  	    $groupby = array("$nmTabela." . voDocumento::$nmAtrAno,
  	            "$nmTabela." . voDocumento::$nmAtrTp,
  	            "$nmTabela." . voDocumento::$nmAtrCdSetor,
  	            "$nmTabela." . voDocumento::$nmAtrSq,
  	            "$nmTabelaDemanda." . voDemanda::$nmAtrAno,
  	            "$nmTabelaDemanda." . voDemanda::$nmAtrCd,
  	    );
  	    
  	    $filtro->groupby = $groupby;
  	    
  	    //echo $queryFrom;
  	    
  	    //return $this->consultarComPaginacaoQuery($voentidade, $filtro, $querySelect, $queryFrom);
  	    return parent::consultarMontandoQueryTelaConsulta ( $voentidade, $filtro, $arrayColunasRetornadas, $queryFrom );
  	}
  	
  	static function getSQLTabelaDocumentoContrato($nmTabelaContratoConsulta, $NMTAB_FIM, $comOnEmbutido = true, $join = "LEFT JOIN"){
  	    // static::$FLAG_PRINTAR_SQL = true;  	    
  	    $retorno = ""; 	
  	    $nmTabelaContrato = vocontrato::getNmTabela();
  	    $nmTabelaDoc = voDocumento::getNmTabela();
  	    $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
  	    $nmTabelaDemandaDoc = voDemandaTramDoc::getNmTabelaStatic(false);  	    
  	    $nmAtribSqDoc = voDocumento::$nmAtrSq;
  	    $nmAtribSqDocTRAM = voDemandaTramDoc::$nmAtrSqDoc;
  	    
  	    $nmAtribDocSEI = voDocumento::$nmAtrCdDocSEI;
  	    
  	    $array_groupbycontrato = vocontrato::getAtributosChaveLogica($nmTabelaContrato);
  	    $groupbycontrato = getArrayComoStringCampoSeparador($array_groupbycontrato, ",");
  	    
  	    $arrayAtribDoc = voDocumento::getAtributosChavePrimariaComNomeTabela($nmTabelaDoc);
  	    removerItemColecao($arrayAtribDoc, voDocumento::$nmAtrSq);
  	    $arrayAtribDoc[] = "$nmTabelaDoc.".voDocumento::$nmAtrLink;
  	    $arrayAtribDoc[] = "$nmTabelaDoc.".voDocumento::$nmAtrCdDocSEI;
  	    $arrayAtribDoc[] = "$nmTabelaDoc.".voDocumento::$nmAtrSq . " AS " . filtroManterContrato::$NmColSQDoc;
  	    //unset($arrayAtribDoc[array_search(voDocumento::$nmAtrSq, $arrayAtribDoc)]);
  	    
  	    $atribDoc = getSQLStringFormatadaColecaoIN($arrayAtribDoc);
  	    
  	    $retorno = "SELECT $atribDoc, $nmTabelaContrato.* FROM $nmTabelaContrato ";  	    
  	    $retorno .= "\n $join ". $nmTabelaDemandaContrato;
  	    $retorno .= "\n ON $nmTabelaContrato.". vocontrato::$nmAtrAnoContrato . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoContrato;
  	    $retorno .= "\n AND $nmTabelaContrato.". vocontrato::$nmAtrTipoContrato . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrTipoContrato;
  	    $retorno .= "\n AND $nmTabelaContrato.". vocontrato::$nmAtrCdContrato . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdContrato;
  	    $retorno .= "\n AND $nmTabelaContrato.". vocontrato::$nmAtrCdEspecieContrato . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdEspecieContrato;
  	    $retorno .= "\n AND $nmTabelaContrato.". vocontrato::$nmAtrSqEspecieContrato . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrSqEspecieContrato;
  	      	      	    
  	    $nmAtSQTram = voDemandaTramDoc::$nmAtrSqDemandaTram;  	    
  	    $retornoTRamDoc[] = voDemandaTramDoc::$nmAtrAnoDemanda;
  	    $retornoTRamDoc[] = voDemandaTramDoc::$nmAtrCdDemanda;
  	    $groupbyTRAMDOC = getArrayComoStringCampoSeparador($retornoTRamDoc, ",");  	    
  	    //pega somente as tramitacoes com documento contrato QUE DEVE SER APENAS 1 DOC, MESMO QUE REPETIDO
  	    $retornoMAXDoc .= "SELECT MAX($nmAtSQTram) AS $nmAtSQTram, $groupbyTRAMDOC FROM $nmTabelaDemandaDoc";
  	    $retornoMAXDoc .= "\n WHERE " . voDemandaTramDoc::$nmAtrTpDoc . "=" . getVarComoString(dominioTpDocumento::$CD_TP_DOC_CONTRATO);
  	    $retornoMAXDoc .= "\n GROUP BY $groupbyTRAMDOC";
  	    
  	    $retorno .= "\n $join ($retornoMAXDoc) A ";
  	    $retorno .= "\n ON A.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
  	    $retorno .= "\n AND A.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;
  	    
  	    //agora faz o join com as tramitacoes pra trazer os dados do documento, com o MAX tramitacao ja determinado acima
  	    $retorno .= "\n $join ". $nmTabelaDemandaDoc;
  	    $retorno .= "\n ON A.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemandaDoc." . voDemandaTramDoc::$nmAtrAnoDemanda;
  	    $retorno .= "\n AND A.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemandaDoc." . voDemandaTramDoc::$nmAtrCdDemanda;
  	    $retorno .= "\n AND A.". voDemandaTramDoc::$nmAtrSqDemandaTram . "= $nmTabelaDemandaDoc." . voDemandaTramDoc::$nmAtrSqDemandaTram;  	    
  	    
  	    $retorno .= "\n $join ". $nmTabelaDoc;
  	    $retorno .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDoc . "= $nmTabelaDoc." . voDocumento::$nmAtrAno;
  	    $retorno .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrTpDoc . "= $nmTabelaDoc." . voDocumento::$nmAtrTp;
  	    $retorno .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdSetorDoc . "= $nmTabelaDoc." . voDocumento::$nmAtrCdSetor;
  	    $retorno .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrSqDoc . "= $nmTabelaDoc." . voDocumento::$nmAtrSq;
  	    
  	    $retorno .= "\n\n WHERE $nmTabelaDoc." . voDocumento::$nmAtrTp . "=" . getVarComoString(dominioTpDocumento::$CD_TP_DOC_CONTRATO);
  	    $retorno .= "\n AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";  	    
  	    $retorno .= "\n GROUP BY $groupbycontrato";

  	    $retorno = "($retorno) $NMTAB_FIM ";
  	    if($comOnEmbutido){
  	    $retorno .= "\n ON $NMTAB_FIM.". vocontrato::$nmAtrAnoContrato . "= $nmTabelaContratoConsulta." . vocontrato::$nmAtrAnoContrato;
  	    $retorno .= "\n AND $NMTAB_FIM.". vocontrato::$nmAtrTipoContrato . "= $nmTabelaContratoConsulta." . vocontrato::$nmAtrTipoContrato;
  	    $retorno .= "\n AND $NMTAB_FIM.". vocontrato::$nmAtrCdContrato . "= $nmTabelaContratoConsulta." . vocontrato::$nmAtrCdContrato;
  	    $retorno .= "\n AND $NMTAB_FIM.". vocontrato::$nmAtrCdEspecieContrato . "= $nmTabelaContratoConsulta." . vocontrato::$nmAtrCdEspecieContrato;
  	    $retorno .= "\n AND $NMTAB_FIM.". vocontrato::$nmAtrSqEspecieContrato . "= $nmTabelaContratoConsulta." . vocontrato::$nmAtrSqEspecieContrato;
  	    }  	    
  	    //varDumpAdmin($retorno);
  	     	    
  	    return $retorno;
  	}
  	
  	function consultarDocumento($voentidade, $filtro){
  		$isHistorico = ("S" == $filtro->cdHistorico);
  		$nmTabela = $voentidade->getNmTabelaEntidade($isHistorico);
  			
  		$atributosConsulta = "*";
  		$querySelect = "SELECT ". $atributosConsulta;
  		$queryFrom = "\n FROM ". $nmTabela;
  	
  		return $this->consultarComPaginacaoQuery($voentidade, $filtro, $querySelect, $queryFrom);
  	}
  	
  	function validar($vo) {
  		//$vo = new voDocumento();
  		$linkSEI = $vo->linkSEI; 
  		
  		if(!isAtributoValido($linkSEI)){
  			//$linkSEI = getLinkSEIAcessoDiretoDocumento($cdDocSEI);
  			$vo->linkSEI = $linkSEI;
  		}
  		/*if(isAtributoValido($cdDocSEI) xor isAtributoValido($linkSEI)){
  			throw new excecaoGenerica("Inclua ambos os valores 'link.SEI' e 'num.Doc.SEI' ou indique 'sem.Link'.");
  		}*/
  	}
  	
  	/**
  	 * @param voDocumento $vo
  	 * @param vocontrato $vocontrato
  	 * {@inheritDoc}
  	 * @see dbprocesso::incluir()
  	 */
  	function incluir($vo, $vocontrato=null) {
  		$this->validar($vo);
  		$vo->uploadArquivo();
  		  		
  		if($vo->sq == null || $vo->sq == ""){
  			$vo->sq = $this->getProximoSequencialChaveComposta(voDocumento::$nmAtrSq, $vo);
  		}
  		
  		$link = $vo->link;
  		//acontece para os casos de docs criados exclusivamente para o SEI, sem doc fisico
  		if($vo->isDocSEI() && !isAtributoValido($link)){
  		    $link = $vo->getNmArquivoFisicoGeral(array($vocontrato, null, ".pdf"));
  		    $vo->link = $link;
  		    $vo->acrescentarMsgComplementarRetornoTela("Nome do documento '$link' inserido com sucesso automaticamente!");
  		    //throw new excecaoGenerica("ERRO CONTROLADO: calma!! INFORME ESSA MSG ao excelentissimo com o texto '$link'");  		    
  		}  	
  			 
  		$query = $this->incluirQueryVO($vo);
  		//echo $query;
  		$retorno = $this->cDb->atualizar($query);
  		  		
  		return $vo;
  	}
  	
  	/**
  	 * @param voDocumento $vo
  	 * {@inheritDoc}
  	 * @see dbprocesso::alterar()
  	 */
  	function alterar($vo) {
  	    $this->validar($vo);
  	    $vo->uploadArquivo(false, true);
  	    
  	    parent::alterar($vo);
  	    
  	    return $vo;
  	}
  	
  	function excluir($vo){
  		//$vo = new voDocumento();  		
  		//$nmPastaFinal = $vo->getEnderecoTpDocumentoMigracao(false);
  		
  		$permitedelecaoarquivofisico = isAtributoValido($vo->link);
  		
  		$votemp = clone $vo;
  		$votemp->linkSEI = null;  		
  		//$enderecoarquivo = $votemp->getEnderecoTpDocumento();
  		$enderecoarquivo = $votemp->getEnderecoTpDocumentoMigracao();
  		$enderecoarquivo = str_replace("Documentos/Documentos/", "Documentos/",$enderecoarquivo);
  		
  		if($permitedelecaoarquivofisico){
  			try{
  				$excluiu = removeArquivo($enderecoarquivo);
  			}catch(excecaoArquivoInexistente $ex){
  				$vo->acrescentarMsgComplementarRetornoTela("Arquivo físico '".$vo->link."' inexistente.");
  			}
  			if($excluiu){
  				$vo->acrescentarMsgComplementarRetornoTela("Arquivo físico '".$vo->link."' removido.");
  			}
  		}
  		parent::excluir($vo);
  	}
  	 
  	/*function incluir($vo){  		  	
  		if($vo->sq == null || $vo->sq == ""){
  			$vo->sq = $this->getProximoSequencialChaveComposta(voDocumento::$nmAtrSq, $vo);  			
  		}
  	
  		$query = $this->incluirQueryVO($vo);
  		//echo $query;
  		$retorno = $this->cDb->atualizar($query);
  	
  		return $vo;
  	}*/ 

    function getSQLValuesInsert($voDocumento, $isapenasChave=false){
		$retorno = "";        
        $retorno.= $this-> getVarComoNumero($voDocumento->sq) . ",";
        $retorno.= $this-> getVarComoNumero($voDocumento->cdSetor) . ",";
        $retorno.= $this-> getVarComoNumero($voDocumento->ano). ",";
        $retorno.= $this-> getVarComoString($voDocumento->tp). ",";
        if(!$isapenasChave){
            $retorno.= $this-> getVarComoString($voDocumento->link). ",";
            $retorno.= $this-> getVarComoString($voDocumento->linkSEI). ",";
            $retorno.= $this-> getVarComoString($voDocumento->cdDocSEI);
            $retorno.= $voDocumento->getSQLValuesInsertEntidade();
        }
		        
		return $retorno;                
    }
        
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";
                
        if($vo->link != null){
            $retorno.= $sqlConector . voDocumento::$nmAtrLink. " = " . $this->getVarComoString($vo->link);
            $sqlConector = ",";
        }
          
        //$vo = new voDocumento();        
        $retorno.= $sqlConector . voDocumento::$nmAtrLinkSEI. " = " . $this->getVarComoString($vo->linkSEI);
        $sqlConector = ",";
                
        $retorno.= $sqlConector . voDocumento::$nmAtrCdDocSEI . " = " . $this->getVarComoString($vo->cdDocSEI);
        $sqlConector = ",";         
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();
		        
		return $retorno;                
    }
   
}
?>