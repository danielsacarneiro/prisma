<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");
include_once (caminho_funcoes."contrato/dominioEspeciesContrato.php");

// .................................................................................................................
// Classe select
// cria um combo select html

  Class dbSolicCompra extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = false;
  	    
  	function consultarPorChaveTela($vo, $isHistorico) {
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		//$nmTabelaDemandaPL = voDemandaPL::getNmTabela();
  		$nmTabelaDemanda = voDemanda::getNmTabela();
  	
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",  				
  				/*$nmTabelaDemanda . "." . voDemanda::$nmAtrCd,
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrAno,
  				$nmTabelaDemanda . "." . voDemanda::$nmAtrTipo,*/
  		);
  		
  		/*$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaPL;
  		$queryFrom .= "\n ON $nmTabela." . voSolicCompra::$nmAtrCd . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdProcLic;
  		$queryFrom .= "\n AND $nmTabela." . voSolicCompra::$nmAtrAno . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoProcLic;
  		$queryFrom .= "\n AND $nmTabela." . voSolicCompra::$nmAtrCdModalidade . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdModalidadeProcLic;
  		
  		$queryFrom .= "\n LEFT JOIN (SELECT * FROM $nmTabelaDemanda WHERE ". voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL . ") $nmTabelaDemanda " ;
  		$queryFrom .= "\n ON $nmTabelaDemanda." . voDemanda::$nmAtrCd . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrCdDemanda;
  		$queryFrom .= "\n AND $nmTabelaDemanda." . voDemanda::$nmAtrAno . "=$nmTabelaDemandaPL." . voDemandaPL::$nmAtrAnoDemanda;  	*/  		
  		
  		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $isHistorico );
  	}
    
  	/**
  	 * metodo existe pq o exportar planilha pede parametro do tipo FILTRO
  	 * @param filtroManterSolicCompra $filtro
  	 * @return void|string
  	 */
  	function consultarTelaConsultaExportarPlanilha($filtro){
  		return $this->consultarTelaConsulta(array($filtro));
  	}
  	
    function consultarTelaConsulta($arrayParamConsulta, $ignorar1=null, $ignorar2=null){
    	$filtro = $arrayParamConsulta[0];
    	$vo = $filtro->voPrincipal;
    	$isHistorico = ("S" == $filtro->cdHistorico);
    	$nmTabela = $vo->getNmTabelaEntidade($isHistorico);    	
    	$nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);
    	$nmTabelaDemandaSolicCompra = voDemandaSolicCompra::getNmTabelaStatic(false);
    	
    	$colunaUsuHistorico = "";
    	
    	if ($isHistorico) {
    		$sqHist = $nmTabela . "." . voSolicCompra::$nmAtrSqHist;
    		$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voSolicCompra::$nmAtrNmUsuarioOperacao;
    	}
    	$arrayColunasRetornadas = array (
    			$nmTabela . ".*",
    			getSQLCOALESCE(array(voSolicCompra::$nmAtrCdPEIntegrado, voSolicCompra::$nmAtrCdPEIntegradoCotacao), voSolicCompra::$nmColCdPEIntegrado),
    			//$nmTabelaDemanda . "." . voDemanda::$nmAtrSituacao,
    			$colunaUsuHistorico,
    			$sqHist
    	);    	
    	
    	$queryJoin .= "\n LEFT JOIN " . $nmTabelaDemandaSolicCompra;
    	$queryJoin .= "\n ON ";
    	$queryJoin .= $nmTabela . "." . voSolicCompra::$nmAtrAno . "=" . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrAnoSolicCompra;
    	$queryJoin .= "\n AND " . $nmTabela . "." . voSolicCompra::$nmAtrCd . "=" . $nmTabelaDemandaSolicCompra . "." . voDemandaSolicCompra::$nmAtrCdSolicCompra;    	
    	         
        return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );        
    } 
    
    /**
     * 
     * @param voSolicCompra $vo
     * @param boolean $levantaExcecao
     * @return boolean
     */
    function validaGenerico($vo, $levantaExcecao=true) {
    	//$vo = new voSolicCompra();
    	$tipo = $vo->tipo;
    	if(!isAtributoValido($tipo)){
    	    throw new excecaoAtributoObrigatorio("Informe o tipo da solicitação!", null, $vo);
    	}
    	/*$isAquisicao = $tipo == dominioTipoSolicCompra::$CD_TIPO_AQUISICAO; 
    	$isCotacao = $tipo == dominioTipoSolicCompra::$CD_TIPO_COTACAO_PRECO;*/    	
    	$isAquisicao = existeItemNoArrayOuString(dominioTipoSolicCompra::$CD_TIPO_AQUISICAO, $tipo);
    	$isCotacao = existeItemNoArrayOuString(dominioTipoSolicCompra::$CD_TIPO_COTACAO_PRECO, $tipo);
    	
    	$cdPEIntegrado = $vo->cdPEIntegrado;
    	$cdAquisicao = $vo->cdAquisicaoEfisco;
    	
    	/*if($isAquisicao && !isAtributoValido($cdPEIntegrado) && !isAtributoValido($cdAquisicao)){
    		if($levantaExcecao){
    			throw new excecaoAtributoObrigatorio("Indique pelo menos o código PEIntegrado ou EFISCO.");
    		}else{
    			return false;
    		}
    	}*/

    	$numAlgarismos = 2;
    	if(isAtributoValido($cdPEIntegrado)){
    		$tam = strlen($cdPEIntegrado);
    		$num = substr($cdPEIntegrado, $tam-$numAlgarismos);    		
    		//echooAdmin("$cdPEIntegrado TESTE " . $num);    		
    		if($num <= 0){
	    		if($levantaExcecao){
	    			throw new excecaoAtributoObrigatorio("Valor código PEIntegrado não pode ser menor/igual a zero.");
	    		}else{
	    			return false;
	    		}
    		}
    	}
    	
    	if(isAtributoValido($cdAquisicao)){
    		$tam = strlen($cdAquisicao);
    		$num = substr($cdAquisicao, $tam-$numAlgarismos);
    		if($num <= 0){
    			if($levantaExcecao){
    				throw new excecaoAtributoObrigatorio("Valor código EFisco não pode ser menor/igual a zero.");
    			}else{
    				return false;
    			}
    		}
    	}    	 
    	return true;
    }    
    
    function incluir($vo){
    	$this->validaGenerico($vo);
    	return parent::incluir($vo);
    }
    
    function alterar($vo){
    	$this->validaGenerico($vo);
    	return parent::alterar($vo);
    }
    
    function getSQLValuesInsert($vo){
    	if($vo->cd == null){
    		$vo->cd = $this->getProximoSequencialChaveComposta (voSolicCompra::$nmAtrCd, $vo );
    	}
    			
		$colecaoAtributos = array(
				$this-> getVarComoNumero($vo->ano),
				$this-> getVarComoNumero($vo->cd),	
				
				$this-> getVarComoNumero($vo->ug),
				
				$this-> getVarComoString($vo->tipo),
				$this-> getVarComoString($vo->objeto),
				$this-> getVarComoString($vo->obs),
				
				$this-> getVarComoString($vo->cdAquisicaoEfisco),
				$this-> getVarComoString($vo->cdPEIntegrado),
				$this-> getVarComoString($vo->cdPEIntegradoCotacao),
				
				$this-> getVarComoNumero($vo->anoSolicCotacao),
				$this-> getVarComoNumero($vo->cdSolicCotacao),
				
		);
		
		$retorno = getSQLStringFormatadaColecaoIN($colecaoAtributos);
		$retorno.= $vo->getSQLValuesInsertEntidade();
	
		return $retorno;
	}	
        
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";                                
               
        if($vo->tipo != null){
        	$retorno.= $sqlConector . voSolicCompra::$nmAtrTipo . " = " . $this->getVarComoString($vo->tipo);
        	$sqlConector = ",";
        }
        
        if($vo->objeto != null){
            $retorno.= $sqlConector . voSolicCompra::$nmAtrObjeto . " = " . $this->getVarComoString($vo->objeto);
            $sqlConector = ",";
        }                
        
        $retorno.= $sqlConector . voSolicCompra::$nmAtrAnoSolicCotacao . " = " . $this->getVarComoNumero($vo->anoSolicCotacao);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voSolicCompra::$nmAtrCdSolicCotacao . " = " . $this->getVarComoNumero($vo->cdSolicCotacao);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voSolicCompra::$nmAtrObservacao . " = " . $this->getVarComoString($vo->obs);
        $sqlConector = ",";                        
                
        $retorno.= $sqlConector . voSolicCompra::$nmAtrCdAquisicaoEfisco . " = " . $this->getVarComoString($vo->cdAquisicaoEfisco);
        $sqlConector = ",";
                
        $retorno.= $sqlConector . voSolicCompra::$nmAtrCdPEIntegrado . " = " . $this->getVarComoString($vo->cdPEIntegrado);
        $sqlConector = ",";
        
        $retorno.= $sqlConector . voSolicCompra::$nmAtrCdPEIntegradoCotacao . " = " . $this->getVarComoString($vo->cdPEIntegradoCotacao);
        $sqlConector = ",";
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();
		        
		return $retorno;                
    }
}
?>