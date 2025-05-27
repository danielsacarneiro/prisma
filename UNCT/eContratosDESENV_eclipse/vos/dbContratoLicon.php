<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once 'voContratoLicon.php';

  Class dbContratoLicon extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = false;
  	
  	function consultarPorChaveTela($vo, $isHistorico) {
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
  		$vocontrato = vocontrato::getVODeRegistroBanco($registro);
  		$vocontratoinfo = voContratoInfo::getVODeRegistroBanco($registro);
  		//$vocontratoinfo = new voContratoInfo();
  		
  		$vlglobal = $vocontrato->vlGlobalSQL;
  		$vlglobalMoeda = getMoeda($vocontrato->vlGlobalSQL);
  		
  		$vlDispensa = dominioDispensaLicitacao::getValorLimiteDispensa($vocontratoinfo->cdClassificacao);
  		$vlDispensaMoeda = getMoeda($vlDispensa);
  		
  		$isdispensado = $vlDispensa >= $vlglobal; 
  		/*if($isdispensado){
  			if($vo->situacao != dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR){
  				//$vo = new vocontrato();
  				//$vo->acrescentarMsgComplementarRetornoTela("Apenas como informação, o contrato '$vlglobalMoeda' permite a dispensa do cadastro. Valor limite: '$vlDispensaMoeda'.");
  			}
  		}else if($vo->situacao == dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR){
  			throw new excecaoGenerica("Erro ao cadastrar situação não permitida.");
  		}*/
  		  		
  		if(!$isdispensado && $vo->situacao == dominioSituacaoContratoLicon::$CD_SITUACAO_DISPENSADO_VALOR){
  			throw new excecaoGenerica("Erro ao cadastrar situação não permitida.");  		 	
  		}  		
  		
  	}
  	 
  	 function incluir($vo){
  	 	$this->validarInclusao($vo);
  	 	
  		return parent::incluir($vo);
  	}
  	 
  	function alterar($vo){
  		$this->validarInclusao($vo);
  			
  		return parent::alterar($vo);
  	}
  	 
  	function getSQLValuesInsert($vo){
		$retorno = "";
		$retorno.= $vo->vodemandacontrato->dbprocesso->getSQLValuesInsert($vo->vodemandacontrato, false) . ",";
		
		$retorno.= $this-> getVarComoString($vo->cdSistema). ",";
		$retorno.= $this-> getVarComoNumero($vo->situacao). ",";
        $retorno.= $this-> getVarComoString($vo->obs);
        
        $retorno.= $vo->getSQLValuesInsertEntidade();
		        
		return $retorno;                
    }
        
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";
                
        if($vo->situacao != null){
            $retorno.= $sqlConector . voContratoLicon::$nmAtrSituacao . " = " . $this->getVarComoNumero($vo->situacao);
            $sqlConector = ",";
        }
                
        if($vo->obs != null){
        	$retorno.= $sqlConector . voContratoLicon::$nmAtrObs . " = " . $this->getVarComoString($vo->obs);
        	$sqlConector = ",";
        }
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();
		        
		return $retorno;                
    }
   
}
?>