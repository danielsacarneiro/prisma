<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once 'voContratoLicon.php';

  Class dbContratoLicon extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = false;
  	
  	function consultarPorChaveTela($vo, $isHistorico=false) {
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		
  		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
  		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
  		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
  		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
  		
  		$nmTabelaPessoaGestor = filtroManterContratoInfo::$NmTabelaPessoaGestor;
  		$nmTabelaPessoaFiscal = filtroManterContratoInfo::$NmTabelaPessoaFiscal;  		
  		
  		$colecaoAtributoCoalesceNmPessoa = array(
  				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,
  		);
  		 
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrTipo,
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrTexto,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtAssinaturaContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtPublicacaoContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtVigenciaInicialContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtVigenciaFinalContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrProcessoLicContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrVlMensalContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrVlGlobalContrato,
  				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc,
  				//$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
  				getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome),
  		);
  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaDemanda;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voContratoLicon::$nmAtrAnoDemanda;
  		$queryJoin .= " AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdDemanda;
  		$queryJoin .= " AND $nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";
  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaContrato;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrTipoContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdEspecieContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrSqEspecieContrato;
  		$queryJoin .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaContratoInfo;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrTipoContrato;
  		$queryJoin .= " AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";
  		 
  		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
  		$queryJoin .= " AND $nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";
  		  	
  		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
  	}
  	
  	function consultarTelaConsulta($vo, $filtro, $ignorar=null) {
  		$isHistorico = $filtro->isHistorico();
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );  		
  		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
  		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
  		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
  	
  		$colecaoAtributoCoalesceNmPessoa = array(
  				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,
  		);
  	
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrTipo,
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrTexto,
  				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrDoc,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrDtPublicacaoContrato,
  				$nmTabelaContrato . "." . vocontrato::$nmAtrVlGlobalContrato,
  				//$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
  				getSQLCOALESCE($colecaoAtributoCoalesceNmPessoa,vopessoa::$nmAtrNome),
  				static::$nmTabelaUsuarioUltAlteracao . "." . voUsuarioInfo::$nmAtrName,
  		);
  	  	
  		$queryJoin .= "\n left JOIN " . $nmTabelaDemanda;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabela . "." . voContratoLicon::$nmAtrAnoDemanda;
  		$queryJoin .= " AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdDemanda;
  		
  		$queryJoin .= "\n left JOIN " . $nmTabelaContrato;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrAnoContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato. "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrTipoContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrCdEspecieContrato;
  		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . voContratoLicon::$nmAtrSqEspecieContrato;
  	
  		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
  	  	
  		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
  	}
  	   	
  	/**
  	 * 
  	 * @param voContratoLicon $vo
  	 */
  	function validarInclusao($vo){  
  		//$vo = new voContratoLicon();
  		$vocontrato = $vo->vodemandacontrato->voContrato;
  		$voContratoInfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vocontrato);
  		
  		$cdSistema = $vo->cdSistema;
  		if($cdSistema == dominioSistemasExternos::$CD_PEINTEGRADO){
  			$linkVO = getLinkTexto(voContratoInfo::getTituloJSP(), "../" .voContratoInfo::getNmTabela()."/index.php?funcao=" . constantes::$CD_FUNCAO_LISTAR 
  					. "&chave=" . $voContratoInfo->getValorChaveHTML(), null, true);
  			
  			$msg = "Cadastro não permitido. A gestão está avaliando o impacto da alteração.";
  			//$msg .= "<br>No momento, favor incluir a informação APENAS no campo específico na função '".voContratoInfo::getTituloJSP()."'.";  			
  			$msg .= "<br>No momento, favor incluir a informação APENAS no campo específico na função '".$linkVO."'."; 			  			
  			
  			throw new excecaoGenerica($msg);	
  		}  		
  		
  		$dbcontrato = new dbcontrato();
  		$filtrocontrato = new filtroManterContrato(false);
  		//$vocontrato = new vocontrato();
  		$filtrocontrato->anoContrato = $vocontrato->anoContrato; 
  		$filtrocontrato->cdContrato = $vocontrato->cdContrato;
  		$filtrocontrato->tipo = $vocontrato->tipo;
  		$filtrocontrato->cdEspecie = $vocontrato->cdEspecie;
  		$filtrocontrato->sqEspecie = $vocontrato->sqEspecie;  		
  		
  		$colecao = $dbcontrato->consultarFiltroManterContrato($filtrocontrato);
  		$registro = $colecao[0];
  		$vocontrato = new vocontrato();
  		$vocontrato->getDadosBanco($registro);
  		
  		$vocontratoinfo = voContratoInfo::getVODeRegistroBanco($registro);
  		//$vocontratoinfo = new voContratoInfo();
  		
  		$vlglobal = $vocontrato->vlGlobalSQL;
  		$vlglobalMoeda = getMoeda($vocontrato->vlGlobalSQL);
  		 
  		$vlDispensa = dominioDispensaLicitacao::getValorLimiteDispensa($vocontratoinfo->cdClassificacao);
  		
  		//atualizado conforme Resolução nº 262/2024
  		$arraydispensa = array_keys(dominioDispensaLicitacao::getColecaoDispensaValor());  		
  		
  		//$vocontratoinfo = new voContratoInfo();
  		$cddispensa = $vocontratoinfo->vopl->cdDispensaArtigo;
  		$isdispensa = $vocontratoinfo->vopl->cdModalidade == dominioModalidadeProcLicitatorio::$CD_MODALIDADE_DISPENSA;  		
  		//if($isdispensa && !isAtributoValido($cddispensa)){
  		if($isdispensa && !isAtributoValido($cddispensa)){
  		    throw new excecaoAtributoObrigatorio("Indicação do art. de dispensa é obrigatória!");
  		}
  		//throw new excecaoGenerica($cddispensa);
  		$isdispensado = $isdispensa && in_array($cddispensa, $arraydispensa);
  		if(isAtributoValido($cddispensa)){
  		    $dsdispensa =  dominioDispensaLicitacao::getDescricao($cddispensa);
  		    $dsdispensa = "<br>Dispositivo: " . $dsdispensa;
  		}
  		
  		//$vlDispensaMoeda = getMoeda($vlDispensa);  		
  		//$isdispensado = $vlDispensa >= $vlglobal; 
  		  		
  		$CDSITUACAO = $vo->situacao;
  		
  		/*varDumpAdmin($arraydispensa);
  		varDumpAdmin(in_array($cddispensa, $arraydispensa));
  		varDumpAdmin($isdispensado);
  		varDumpAdmin($CDSITUACAO);*/  		
  		$naovalidar = existeItemNoArrayOuString(dominioCaracteristicasSistemasExternos::$CD_NAO_VALIDA_DISPENSA, $vo->inCaracteristicas);
  		if(!$naovalidar ){
  		    $temRemessa = isAtributoValido($vocontrato->idRemessaTCE);
  		    $isSituacaoDispensa = $CDSITUACAO == dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR;
  		    if($temRemessa && $isSituacaoDispensa){
  		        throw new excecaoGenerica("Para registro da dispensa, remova o id. Remessa TCE do termo.$dsdispensa",0,null, $vocontrato);
  		    }
 
  		    if($isdispensado){
  		        if($CDSITUACAO != dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR){
  		            throw new excecaoGenerica("Termo está dispensado de cadastro no Remessa TCE (Verificar se a previsão legal está atualizada!).",0,null, $vo);
  		        }
  		    }elseif($isSituacaoDispensa){
  		        throw new excecaoGenerica("Termo não fundamentado como dispensa de licitação, sendo, portanto, obrigatório o cadastro no Remessa TCE.$dsdispensa",0,null, $vocontratoinfo);
  		    }  		    
  		}  		
  	}
  	 
  	 function incluir($vo){
  	 	$this->validarInclusao($vo);
  	 	
  		return parent::incluir($vo);
  	}
  	 
  	/**
  	 * 
  	 * @param voContratoLicon $vo
  	 * @see dbprocesso::alterar()
  	 */
  	function alterar($vo){
  		$this->validarInclusao($vo);
  			
  		return parent::alterar($vo);
  	}
  	 
  	/**
  	 * 
  	 * @param voContratoLicon $vo
  	 * @return string
  	 */
  	function getSQLValuesInsert($vo){
		$retorno = "";
		$retorno.= $vo->vodemandacontrato->dbprocesso->getSQLValuesInsert($vo->vodemandacontrato, false) . ",";
		
		$retorno.= $this-> getVarComoString($vo->cdSistema). ",";
		$retorno.= $this-> getVarComoNumero($vo->situacao). ",";
		$retorno.= $this-> getVarComoString($vo->inCaracteristicas). ",";
        $retorno.= $this-> getVarComoString($vo->obs);
        
        $retorno.= $vo->getSQLValuesInsertEntidade();
		        
		return $retorno;                
    }
    
    /**
     *
     * @param voContratoLicon $vo
     * @return string
     */
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";
                
        if($vo->situacao != null){
            $retorno.= $sqlConector . voContratoLicon::$nmAtrSituacao . " = " . $this->getVarComoNumero($vo->situacao);
            $sqlConector = ",";
        }                
        
        $retorno.= $sqlConector . voContratoLicon::$nmAtrObs . " = " . $this->getVarComoString($vo->obs);
        $sqlConector = ",";        
        
        $retorno.= $sqlConector . voContratoLicon::$nmAtrInCaracteristicas . " = " . $this->getVarComoString($vo->inCaracteristicas);
        $sqlConector = ",";
        
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();
		        
		return $retorno;                
    }
   
}
?>