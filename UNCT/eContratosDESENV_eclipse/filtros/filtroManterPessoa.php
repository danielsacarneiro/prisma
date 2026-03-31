<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_vos ."vopessoa.php");
include_once(caminho_vos ."vopessoavinculo.php");
include_once(caminho_lib ."filtroManter.php");

class filtroManterPessoa extends filtroManter{
    
    var $nmFiltro = "filtroManterPessoa";
    static $ID_REQ_DT_REFERENCIA = "filtroManterPessoa_ID_REQ_DT_REFERENCIA";
    static $ID_REQ_InCaracteristicas = "ID_REQ_InCaracteristicas";
    
    static $NM_TAB_CONTRATOINFO_FISCAL = "NM_TAB_CONTRATOINFO_FISCAL";
    static $NM_TAB_CONTRATOINFO_GESTOR = "NM_TAB_CONTRATOINFO_GESTOR";
    
    static $IN_FISCAL = "in_fiscal";
    static $IN_GESTOR = "in_gestor";   
    
    // ...............................................................
	// construtor
    var $cd;
    var $cdGestor;
    var $doc="";
    var $nome="";
    var $email="";
    var $emailSEI="";
    var $dsGestor="";
    var $cdvinculo="";
    var $inAtribuicaoPAAP ="";
    var $inAtribuicaoPregoeiro ="";
    
    var $cdContrato="";
    var $anoContrato="";
    var $tpContrato="";
    var $cdEspecieContrato="";
    var $sqEspecieContrato="";
    var $dtReferenciaContrato ="";
    
    var $inCaracteristicas ="";
    var $inCaracPessoa ="";
    
    var $cdDemanda ="";
    var $anoDemanda ="";
    var $inDesativadoContrato ="";
	
	function getFiltroFormulario(){		
		$this->cd = @$_POST[vopessoa::$nmAtrCd];
		//$this->cdGestor = @$_POST[vopessoa::$nmAtrCdGestor];
		$this->doc = @$_POST[vopessoa::$nmAtrDoc];
		$this->nome = @$_POST[vopessoa::$nmAtrNome];
		$this->email = @$_POST[vopessoa::$nmAtrEmail];
		$this->emailSEI = @$_POST[vopessoa::$nmAtrEmailSEI];
		$this->dsGestor = @$_POST[vogestor::$nmAtrDescricao];
		$this->cdvinculo = @$_POST[vopessoavinculo::$nmAtrCd];
		$this->cdGestor = @$_POST[vogestor::$nmAtrCd];
		$this->inAtribuicaoPAAP = @$_POST[vopessoavinculo::$nmAtrInAtribuicaoPAAP];
		$this->inAtribuicaoPregoeiro = @$_POST[vopessoavinculo::$nmAtrInAtribuicaoPregoeiro];
		
		$this->inCaracteristicas = @$_POST[static::$ID_REQ_InCaracteristicas];
		$this->inCaracPessoa = @$_POST[vopessoa::$nmAtrInCaracteristicas];
		
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null){
        $voPessoa= new vopessoa();
        $voPessoaVinculo= new vopessoavinculo();
		$filtro = "";
		$conector  = "";

		$isHistorico = $this->isHistorico();
        $nmTabela = $voPessoa->getNmTabelaEntidade($isHistorico);
        $isTrazerComHistorico = $filtro->inTrazerComHistorico;
        if($isTrazerComHistorico){
        	$nmTabela = vopessoa::getNmTabelaGeralComHistorico();
        }
        
        $nmTabelaPessoaVinculo = $voPessoaVinculo->getNmTabela();        
        $nmTabelaOrgaoGestor = vogestor::getNmTabela();
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic($isHistorico);
        $nmTabelaContrato = vocontrato::getNmTabela();
        
		//seta os filtros obrigatorios        
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
            //echo "setou o ano defaul";
            ;                        
		}
         
		$cdPessoa = $this->cd; 
		if(isAtributoValido($cdPessoa)){
			$iscolecao = is_array($cdPessoa);
			if($iscolecao){
				$filtro = $filtro . $conector
				. $nmTabela. "." .vopessoa::$nmAtrCd
				. " IN (" . getSQLStringFormatadaColecaoIN($cdPessoa) . ")"
				;				
			}else{
				$filtro = $filtro . $conector
				. $nmTabela. "." .vopessoa::$nmAtrCd
				. " = $cdPessoa"
						;				
			}
			
			$conector  = "\n AND ";
		}
        
		if($this->cdGestor != null){
			$filtro = $filtro . $conector
			. $nmTabelaOrgaoGestor. "." .vogestor::$nmAtrCd
			. " = "
					. $this->cdGestor;
						
					$conector  = "\n AND ";
		}
		
		if($this->cdvinculo != null){
			$filtro = $filtro . $conector
					. $nmTabelaPessoaVinculo. "." .vopessoavinculo::$nmAtrCd
					. " = "
					. $this->cdvinculo;
						
					$conector  = "\n AND ";
		}
		
		if($this->inAtribuicaoPAAP != null){
			$filtro = $filtro . $conector
			. "($nmTabelaPessoaVinculo." .vopessoavinculo::$nmAtrInAtribuicaoPAAP
			. " = "
			. getVarComoString($this->inAtribuicaoPAAP);
			
			if($this->inAtribuicaoPAAP == constantes::$CD_NAO){
				$filtro .= " OR $nmTabelaPessoaVinculo." . vopessoavinculo::$nmAtrInAtribuicaoPAAP . " IS NULL";
			}
			
			$filtro .= ") ";
		
					$conector  = "\n AND ";
		}
		
		if($this->inAtribuicaoPregoeiro != null){
			$filtro = $filtro . $conector
			. "($nmTabelaPessoaVinculo." .vopessoavinculo::$nmAtrInAtribuicaoPregoeiro 
			. " = "
					. getVarComoString($this->inAtribuicaoPregoeiro);
						
					if($this->inAtribuicaoPregoeiro == constantes::$CD_NAO){
						$filtro .= " OR $nmTabelaPessoaVinculo." . vopessoavinculo::$nmAtrInAtribuicaoPregoeiro . " IS NULL";
					}
						
					$filtro .= ") ";
		
					$conector  = "\n AND ";
		}
		
		if($this->nome != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .vopessoa::$nmAtrNome
			. " LIKE '%"
					. utf8_encode($this->nome)
					. "%'";
						
					$conector  = "\n AND ";
		}
		
		if(isAtributoValido($this->email)){
			$filtro = $filtro . $conector
			. $nmTabela. "." .vopessoa::$nmAtrEmail
			. " LIKE '%"
			. utf8_encode($this->email)
					. "%'";
		
					$conector  = "\n AND ";
		}
		
		if(isAtributoValido($this->emailSEI)){
			$filtro = $filtro . $conector
			. $nmTabela. "." .vopessoa::$nmAtrEmailSEI
			. " LIKE '%"
					. utf8_encode($this->emailSEI)
					. "%'";
		
					$conector  = "\n AND ";
		}
		
		if(isAtributoValido($this->dsGestor)){
			$filtro = $filtro . $conector
			. $nmTabelaOrgaoGestor. "." .vogestor::$nmAtrDescricao
			. " LIKE '%"
					. $this->dsGestor
					. "%'";
		
					$conector  = "\n AND ";
		}
		
		if($this->doc != null){			
			$filtro = $filtro . $conector
						. $nmTabela. "." .vopessoa::$nmAtrDoc
						. "='"
						. documentoPessoa::getNumeroDocSemMascara($this->doc)
						. "'";
			
			$conector  = "\n AND ";
		}	
		
		if($this->inDesativadoContrato != null){
			$filtro = $filtro . $conector
			. "$nmTabelaContrato." .vocontrato::$nmAtrInDesativado
			. "="
					. getVarComoString($this->inDesativadoContrato);
		
					$conector  = "\n AND ";
		}
		
		if($this->cdContrato != null){
			$filtro = $filtro . $conector
					. vocontrato::getNmTabela(). "." .vocontrato::$nmAtrCdContrato
					. "="
					. $this->cdContrato;
						
					$conector  = "\n AND ";
		}
		
		if($this->anoContrato != null){
			$filtro = $filtro . $conector
					. vocontrato::getNmTabela(). "." .vocontrato::$nmAtrAnoContrato
					. "="
					. $this->anoContrato;
		
					$conector  = "\n AND ";
		}
		
		if($this->tpContrato != null){
			$filtro = $filtro . $conector
					. vocontrato::getNmTabela(). "." .vocontrato::$nmAtrTipoContrato
					. "='"
					. $this->tpContrato
					. "'";
		
					$conector  = "\n AND ";
		}
		
		if($this->cdEspecieContrato != null){
			$filtro = $filtro . $conector
					. vocontrato::getNmTabela(). "." .vocontrato::$nmAtrCdEspecieContrato
					. "="
					. getVarComoString($this->cdEspecieContrato)
					;
		
					$conector  = "\n AND ";
		}
		
		if($this->sqEspecieContrato != null){
			$filtro = $filtro . $conector
			. vocontrato::getNmTabela(). "." .vocontrato::$nmAtrSqEspecieContrato
			. "="
					. $this->sqEspecieContrato;
		
					$conector  = "\n AND ";
		}
				
		if($this->dtReferenciaContrato != null){
			$filtro = $filtro . $conector
					.  getSQLDataVigenteSimplesPorData(
							vocontrato::getNmTabela(),
							$this->dtReferenciaContrato,
							vocontrato::$nmAtrDtVigenciaInicialContrato,
							vocontrato::$nmAtrDtVigenciaFinalContrato)
			;
		
					$conector  = "\n AND ";
		}
		
		if($this->cdDemanda != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemanda . "." .voDemanda::$nmAtrCd
			. "="
					. $this->cdDemanda;
		
					$conector  = "\n AND ";
		}
		
		if($this->anoDemanda != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemanda . "." .voDemanda::$nmAtrAno
			. "="
					. $this->anoDemanda;
		
					$conector  = "\n AND ";
		}
		
		$incarac = $this->inCaracteristicas;
		//var_dump($faseDemanda);
		if (isAtributoValido($incarac)) {
			$strFiltroFase = getSQLBuscarAtributoSimOuNaoOuSeNulo (
					$incarac,
					static::getNmAtributosInCaracteristicas());
		
			//indicar no filtro que se for apostilamento nao deve validar se foi publicado
			$filtro = $filtro . $conector . $strFiltroFase;
			$conector = "\n AND ";
		}
		
		$incaracpessoa = $this->inCaracPessoa;
		//var_dump($faseDemanda);
		if (isAtributoValido($incaracpessoa)) {
		    $operador = "OR";
		    $strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador($incaracpessoa,
		            vopessoa::$nmAtrInCaracteristicas, $operador);
		    $filtro = $filtro . $conector . $strFiltroCaracteristicas;
		    
		    $conector = "\n AND ";
		}
		
		if (isAtributoValido($this->tpVigencia) && $this->tpVigencia != constantes::$CD_OPCAO_TODOS) {
			$nmcoldtinicio = vocontrato::$nmAtrDtVigenciaInicialContrato;
			$nmcoldtfim = vocontrato::$nmAtrDtVigenciaFinalContrato;
			//echo "tpvigencia-" . $this->tpVigencia;
			$dtVigencia = $this->dtVigencia;
			/*$dtVigencia = $this->dtVigencia;
			if($dtVigencia == null){
				$dtVigencia = getDataHoje();
			}*/
				
			if(isAtributoValido($dtVigencia)){
				if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENTES) {
					$pChaveTuplaComparacaoSemSequencial = array(
							vocontrato::$nmAtrCdContrato
							,vocontrato::$nmAtrAnoContrato
							, vocontrato::$nmAtrTipoContrato);
						
					//data de vigencia tem preferencia sobre o vigenciaMaiorSq pois ja o leva em consideracao dentro de sua query
					$isTrazerMaiorSqVigente = true;					
					//data de vigencia tem preferencia sobre o tpvigencia, se tiver sido setado, eh desconsiderado
					$pArrayParam = array(
							$nmTabelaContrato,
							vocontrato::$nmAtrSqContrato,
							$pChaveTuplaComparacaoSemSequencial,
							$pChaveTuplaComparacaoSemSequencial,
							$dtVigencia,
							vocontrato::$nmAtrDtVigenciaInicialContrato,
							vocontrato::$nmAtrDtVigenciaFinalContrato,
							$isTrazerMaiorSqVigente,
							$filtro,
							TRUE,							
					);					

					$filtroTempstr = getSQLDataVigenteArrayParam($pArrayParam);
					$filtroTempstr = "($filtroTempstr OR "
					. filtroManterContrato::getSQLFiltroContratoDataFimVigenciaPermiteNulo("$nmTabelaContrato.$nmcoldtfim","$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato)
					. ")";
					
					$filtro = $filtro . $conector . $filtroTempstr;
					
				} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_NAO_VIGENTES) {					
					$filtro = $filtro . $conector . getSQLDataNaoVigenteSqSimples ( $nmTabelaContrato, $nmcoldtinicio, $nmcoldtfim );
				} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_VALIDA) {
					$filtroTempstr = getSQLFiltroDataValidaNaoVazia ("$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato);
				} else if ($this->tpVigencia == dominioTpVigencia::$CD_OPCAO_VIGENCIA_INVALIDA) {
					$filtro = $filtro . $conector . getSQLFiltroDataINValida ($nmcoldtfim);
					$filtro .= " AND " . filtroManterContrato::getSQLFiltroContratoDataFimVigenciaNAOPermitida();
				}
					
				$conector = "\n AND ";
			}
		}

		$this->formataCampoOrdenacao(new vopessoa());
		//finaliza o filtro		
		$filtro = parent::getFiltroSQL($filtro, $comAtributoOrdenacao);
		//echo "Filtro:$filtro<br>";

		return $filtro;
	}
	
	/**
	 * usado para fases retiradas da planilha
	 */
	static function getColecaoInCaracteristicas() {
		$retorno = array (
				static::$IN_FISCAL => "Fiscal",
				static::$IN_GESTOR => "Gestor",
		);
	
		return $retorno;
	}	
	
	static function getNmAtributosInCaracteristicas() {
		$retorno = array (
				static::$IN_FISCAL => static::$NM_TAB_CONTRATOINFO_FISCAL ."." . voContratoInfo::$nmAtrCdPessoaFiscal,
				static::$IN_GESTOR => static::$NM_TAB_CONTRATOINFO_GESTOR ."." . voContratoInfo::$nmAtrCdPessoaGestor,
			);
	
		return $retorno;
	}
	
	
	function getAtributosOrdenacao(){
		$varAtributos = array(
				vopessoa::$nmAtrNome => "Nome",
				vopessoavinculo::$nmAtrCd=> "Vinculo",				
				vopessoa::$nmAtrDhUltAlteracao=> "Data.Alteração",
				vopessoa::$nmAtrCd => "Código"
		);
		return $varAtributos;
	}
}

?>