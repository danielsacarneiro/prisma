<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_lib ."filtroManter.php");
include_once(caminho_vos ."voDocumento.php");

class filtroManterDocumento extends filtroManter{
    
    public $nmFiltro = "filtroManterDocumento";
    
    	var $sq = "";
    	var $cdSetor = "";
    	var $ano = "";
    	var $tp = "";
    	var $link = "";
    	var $cdDocSEI = "";
    	var $vocontrato;
    	var $vodemanda;
    	var $situacaoExceto;
    // ...............................................................
	// construtor	
	//function __construct() {
	function getFiltroFormulario(){
        //parent::__construct(true);        
        $this->sq = @$_POST[voDocumento::$nmAtrSq];
        $this->cdSetor = @$_POST[voDocumento::$nmAtrCdSetor];
        $this->ano = @$_POST[voDocumento::$nmAtrAno];
        if(!isset($_POST[voDocumento::$nmAtrAno])){
        	$this->ano = getAnoHoje();
        }
        
        $this->tp= @$_POST[voDocumento::$nmAtrTp];
        $this->link= @$_POST[voDocumento::$nmAtrLink];
        $this->cdDocSEI = @$_POST[voDocumento::$nmAtrCdDocSEI];
        
        $this->nmEntidadePrincipal = (new voDocumento())->getNmClassVO(); 
        
        $this->vodemanda = new voDemanda();
              
		if($this->cdOrdenacao == null){        	
        	$this->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
        }
	}
    	
	function getFiltroConsultaSQL(){
        $voDocumento= new voDocumento();
		$filtro = "";
		$conector  = "";

		$isHistorico = $this->isHistorico;
        $nmTabela = $voDocumento->getNmTabelaEntidade($isHistorico);
        $nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
        $nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);     
        $nmTabelaTramitacao = voDemandaTramitacao::getNmTabela();
		//seta os filtros obrigatorios        
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
            //echo "setou o ano defaul";
            ;                        
		}			 
        
		$vodemanda = $this->vodemanda;
		$sqlFiltroDemanda = " AND $nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";
		if(isAtributoValido($vodemanda->ano)){
		    $filtro = $filtro . $conector
		    . "$nmTabelaDemanda." .voDemanda::$nmAtrAno
		    . " = ". $vodemanda->ano . $sqlFiltroDemanda;		            
		    $conector  = "\n AND ";
		}
		
		if(isAtributoValido($vodemanda->cd)){
		    $filtro = $filtro . $conector
		    . "$nmTabelaDemanda." .voDemanda::$nmAtrCd
		    . " = ". $vodemanda->cd . $sqlFiltroDemanda;
		    $conector  = "\n AND ";
		}
		
		if($vodemanda->prt != null){
		    $sqlFiltroPRTPrincipal = "$nmTabelaDemanda." . voDemanda::$nmAtrProtocolo . " LIKE '%"
		            . voDemandaTramitacao::getNumeroPRTSemMascara($vodemanda->prt,false)
		            . "%'";		            
		            $filtro = $filtro . $conector
		            . "($sqlFiltroPRTPrincipal OR EXISTS (SELECT 'X' FROM " . $nmTabelaTramitacao
		            . " WHERE "
		                    . $nmTabelaDemanda . "." . voDemanda::$nmAtrAno . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrAno
		                    . " AND " . $nmTabelaDemanda . "." . voDemanda::$nmAtrCd . "=" . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrCd
		                    . " AND " . $nmTabelaTramitacao. "." . voDemandaTramitacao::$nmAtrProtocolo
		                    . " LIKE '%"
		                            . voDemandaTramitacao::getNumeroPRTSemMascara($vodemanda->prt,false)
		                            . "%'))\n" . $sqlFiltroDemanda;
		                            
		                            $conector  = "\n AND ";
		}		
		
		$situacaoDemanda = $vodemanda->situacao;
		if(isAtributoValido($situacaoDemanda)){
		    $filtrotemp = filtroManterDemanda::getSQLFiltroSituacao($situacaoDemanda);		    
		    $filtro = $filtro . $conector . $filtrotemp;
		    $conector  = "\n AND ";
		}
		
		$tpdemanda = $vodemanda->tipo;
		if(isAtributoValido($tpdemanda)){
		    $filtrotemp = filtroManterDemanda::getSQLFiltroTipoDemanda($tpdemanda);
		    $filtro = $filtro . $conector . $filtrotemp;
		    $conector  = "\n AND ";
		}
		
		if($this->vocontrato->anoContrato != null){
			$filtro = $filtro . $conector
			. "$nmTabelaDemandaContrato." .voDemandaContrato::$nmAtrAnoContrato
			. " = "
					. $this->vocontrato->anoContrato
					;
						
					$conector  = "\n AND ";
		
		}

		if($this->vocontrato->cdContrato != null){
			$filtro = $filtro . $conector
			. "$nmTabelaDemandaContrato." .voDemandaContrato::$nmAtrCdContrato
			. " = "
					. $this->vocontrato->cdContrato
					;
		
					$conector  = "\n AND ";
		
		}
		
		if($this->vocontrato->tipo != null){
			$filtro = $filtro . $conector
			. "$nmTabelaDemandaContrato." .voDemandaContrato::$nmAtrTipoContrato
			. " = "
					. getVarComoString($this->vocontrato->tipo)
					;
		
					$conector  = "\n AND ";
		
		}
		
		if($this->vocontrato->cdEspecie != null){
			$filtro = $filtro . $conector
			. "$nmTabelaDemandaContrato." .voDemandaContrato::$nmAtrCdEspecieContrato
			. " = "
					. getVarComoString($this->vocontrato->cdEspecie)
					;
		
					$conector  = "\n AND ";
		
		}
		
		if($this->vocontrato->sqEspecie != null){
			$filtro = $filtro . $conector
			. "$nmTabelaDemandaContrato." .voDemandaContrato::$nmAtrSqEspecieContrato
			. " = "
					. $this->vocontrato->sqEspecie
					;
		
					$conector  = "\n AND ";
		
		}		
		
		if($this->cdDocSEI != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDocumento::$nmAtrCdDocSEI 
			. " = " . getVarComoString($this->cdDocSEI)
			;						
			$conector  = "\n AND ";		
		}
		
		if($this->sq != null){
			$filtro = $filtro . $conector
						. $nmTabela. "." .voDocumento::$nmAtrSq
						. " = "
						. $this->sq
						;
			
			$conector  = "\n AND ";
        
		}		

		if($this->cdSetor != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDocumento::$nmAtrCdSetor
			. " = "
					. $this->cdSetor
					;
						
					$conector  = "\n AND ";
		
		}
		
		if($this->ano != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDocumento::$nmAtrAno
			. " = "
					. $this->ano
					;
						
					$conector  = "\n AND ";
		
		}
		
		if($this->tp != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDocumento::$nmAtrTp
			. " = '"
			. $this->tp
			. "'"
			;
		
			$conector  = "\n AND ";		
		}
		
		if($this->link != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voDocumento::$nmAtrLink
			. " LIKE '%"
			//. substituirCaracterSQLLike($this->link)
			. $this->link
			. "%'"
			;		
			$conector  = "\n AND ";		
		}
		
		$situacaoExceto = $this->situacaoExceto;
		if ($situacaoExceto != null
				&& (!is_array($situacaoExceto) || (is_array($situacaoExceto) && !$this->isAtributoArrayVazio($situacaoExceto)))) {
		
					$comparar = " <> '" . $situacaoExceto . "'";
					$colecaoAComparar = $situacaoExceto;
		
					if(is_array($colecaoAComparar)){
						//acrescenta os itens que compoem o A FAZER
						if(in_array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER, $colecaoAComparar)){
							$colecaoAComparar = array_merge($colecaoAComparar, array_keys(dominioSituacaoDemanda::getColecaoAFazer()));
							$colecaoAComparar = removeElementoArray($colecaoAComparar, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
						}
						$comparar = " NOT IN (" . getSQLStringFormatadaColecaoIN($colecaoAComparar, true) . ")";
					}
		
					$filtro = $filtro . $conector . voDemanda::$nmAtrSituacao . $comparar;
		
					$conector = "\n AND ";
		}
		
		//finaliza o filtro
		$filtro = parent::getFiltroSQL($filtro);
		
		//echo "Filtro:$filtro<br>";

		return $filtro;
	}
	
	function getAtributoOrdenacaoAnteriorDefault(){
		$nmTabela = voDocumento::getNmTabelaStatic($this->isHistorico);
		$retorno = $nmTabela . "." . voDocumento::$nmAtrAno . " " . $this->cdOrdenacao;
		return $retorno;
	}
	
	function getAtributoOrdenacaoDefault(){
		return voDocumento::getNmTabelaStatic($this->isHistorico) . "." . voDocumento::$nmAtrDhUltAlteracao . " " . constantes::$CD_ORDEM_DECRESCENTE;
	}
	
	function getAtributosOrdenacao(){
		$varAtributos = array(
				voDocumento::$nmAtrSq => "Número",
				voDocumento::$nmAtrDhUltAlteracao => "Data",
				voDocumento::$nmAtrCdSetor=> "Setor",
				voDocumento::$nmAtrAno => "Ano",
				voDocumento::$nmAtrTp => "Tp.Doc"
		);
		return $varAtributos;
	}	

}

?>