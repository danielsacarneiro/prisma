<?php
include_once(caminho_util."bibliotecaSQL.php");
include_once(caminho_lib ."filtroManter.php");

class filtroManterSolicCompra extends filtroManter{
    
    var $nmFiltro = "filtroManterSolicCompra";
    
    var $ano;
    var $cd;
    var $ug;
    
    var $objeto;
    var $cdAquisicaoEfisco = "";
    var $cdPEIntegrado = "";
    
    var $anoDemanda;
    var $cdDemanda;    
    
    // ...............................................................
	// construtor
    
    function getFiltroFormulario(){
    	
    	$this->cd = @$_POST[voSolicCompra::$nmAtrCd];
    	$this->ano = @$_POST[voSolicCompra::$nmAtrAno];
    	$this->ug = @$_POST[voSolicCompra::$nmAtrUG];
    	
    	$this->objeto = @$_POST[voSolicCompra::$nmAtrObjeto];    	
    	$this->tipo = @$_POST[voSolicCompra::$nmAtrTipo];
    	
    	$this->cdAquisicaoEfisco = @$_POST[voSolicCompra::$nmAtrCdAquisicaoEfisco];
    	$this->cdPEIntegrado = @$_POST[voSolicCompra::$nmAtrCdPEIntegrado];
    	  	
    	$this->cdDemanda = @$_POST[voDemanda::$nmAtrCd];
    	$this->anoDemanda = @$_POST[voDemanda::$nmAtrAno];
    	 
    	 //isso tudo pq o filtro pode ser usado por mais de um metodo
    	//e precisa saber qual voprincipal considera,
    	//pra pegar por ex os atributos de ordenacao da tabela correta
    	$this->nmEntidadePrincipal = "voSolicCompra";
    	if($this->cdOrdenacao == null)
    		$this->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
    }
    	
	function getFiltroConsultaSQL(){
        $voSolicCompra= new voSolicCompra();
        $vopessoa= new vopessoa();
        $vocontrato= new vocontrato();
		$filtro = "";
		$conector  = "";
	
		$isHistorico = $this->isHistorico;
		$nmTabela = $voSolicCompra->getNmTabelaEntidade($isHistorico);
		$nmTabelaDemandaSolicCompra = voDemandaSolicCompra::getNmTabelaStatic(false);
		
		if($this->nmEntidadePrincipal != null){
			$nmTabela = $this->getVOEntidadePrincipal()->getNmTabelaEntidade($isHistorico);
		}
		
		//seta os filtros obrigatorios        
		if($this->isSetaValorDefault()){
			//anoDefault foi definido como constante na index.php
            //echo "setou o ano defaul";
            ;                        
		}
		
		if($this->situacao != null){		
			$filtro = $filtro . $conector
					. $nmTabela. "." .voSolicCompra::$nmAtrSituacao
					. " = "
					. $this->situacao
					;						
			$conector  = "\n AND ";
		}
		
		if($this->cd != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voSolicCompra::$nmAtrCd 
			. " = "
					. $this->cd;
		
					$conector  = "\n AND ";
		}
		
		if($this->ano != null){
			$filtro = $filtro . $conector
					. $nmTabela. "." .voSolicCompra::$nmAtrAno
					. " = "
					. $this->ano;
						
			$conector  = "\n AND ";
		}
		
		if($this->ug != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voSolicCompra::$nmAtrUG 
			. " = "
					. $this->ug;
		
					$conector  = "\n AND ";
		}
				
		if($this->cdAquisicaoEfisco != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voSolicCompra::$nmAtrCdAquisicaoEfisco
			. " LIKE "
			. getVarComoString("%".$this->cdAquisicaoEfisco . "%");
		
					$conector  = "\n AND ";
		}
		
		if($this->cdPEIntegrado != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voSolicCompra::$nmAtrCdPEIntegrado
			. " LIKE "
					. getVarComoString("%".$this->cdPEIntegrado . "%");
		
					$conector  = "\n AND ";
		}
		
		if($this->objeto != null){
			$filtro = $filtro . $conector
			. $nmTabela. "." .voSolicCompra::$nmAtrObjeto
			. " LIKE " . getVarComoString("%$this->objeto%");					
		
			$conector  = "\n AND ";
		}
		
		/*if($this->tipo != null){
			$filtro = $filtro . $conector
			. "$nmTabela." .voSolicCompra::$nmAtrTipo
			. " = "
					. getVarComoString($this->tipo)
					;
		
					$conector  = "\n AND ";
		}*/
		
		$tipo = $this->tipo;		
		if (isAtributoValido($tipo)) {
			//echo "entrou1";
			$strFiltroCaracteristicas = getSQLBuscarStringCampoSeparador($tipo,
					voSolicCompra::$nmAtrTipo
					, $this->InOR_AND_InCaracteristicas);				

			$filtro = $filtro . $conector . $strFiltroCaracteristicas;
			$conector  = "\n AND ";
		}
		
		
		if($this->cdDemanda != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaSolicCompra. "." .voDemandaSolicCompra::$nmAtrCdDemanda
			. " = " . $this->cdDemanda;		
			$conector  = "\n AND ";
		}
		
		if($this->anoDemanda != null){
			$filtro = $filtro . $conector
			. $nmTabelaDemandaSolicCompra. "." .voDemandaSolicCompra::$nmAtrAnoDemanda
			. " = " . $this->anoDemanda;
			$conector  = "\n AND ";
		}
		
		
		//finaliza o filtro
		$filtro = parent::getFiltroSQLCompleto($filtro, new voSolicCompra());

		return $filtro;
	}
	
	function getAtributosOrdenacao(){		
		//$nmTabela = voSolicCompra::getNmTabelaStatic($this->isHistorico());		
		$varAtributos = array(
				voSolicCompra::$nmAtrAno=> "Ano",
				voSolicCompra::$nmAtrCd => "Código",
				voSolicCompra::$nmAtrUG => "UG",
				voSolicCompra::$nmAtrDhUltAlteracao=> "Dt.Alteração",
		);
		
		return $varAtributos;
	}
	
	function getArrayColunasExportarPlanilha(){
		$colecaoAtributos[] = new colunaPlanilha("Ano", voSolicCompra::$nmAtrAno);
		$colecaoAtributos[] = new colunaPlanilha("Numero", voSolicCompra::$nmAtrCd);
		$colecaoAtributos[] = new colunaPlanilha("UG", voSolicCompra::$nmAtrUG);
		$colecaoAtributos[] = new colunaPlanilha("Tipo", voSolicCompra::$nmAtrTipo, colunaPlanilha::$TP_DADO_DOMINIO, "dominioTipoSolicCompra");
		$colecaoAtributos[] = new colunaPlanilha("PEIntegrado", voSolicCompra::$nmAtrCdPEIntegrado);
		$colecaoAtributos[] = new colunaPlanilha("Efisco", voSolicCompra::$nmAtrCdAquisicaoEfisco);
		$colecaoAtributos[] = new colunaPlanilha("Objeto", voSolicCompra::$nmAtrObjeto);
		return $colecaoAtributos;
	}	
	

}

?>