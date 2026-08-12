<?php
include_once (caminho_lib . "dbprocesso.obj.php");

//o db nao herdada do dbcontratoitem porque precisa usar metodos de mesmo nome da classe avô, e isso nao eh possivel em php
class dbPesquisaUsuario extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		//varDumpAdmin($vo);
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
		);
				
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $isHistorico );
	}
				
	function consultarTelaConsulta($filtro, $ignorar1=null, $ignorar2=null) {
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new voPesquisaUsuario();
		$isHistorico = $filtro->isHistorico ();
				
		$nmTabela = $vo::getNmTabelaStatic ( $isHistorico );		
						
		$nmAtributoQTDPorScoreGroupby = voPesquisaUsuario::$nmAtrScore;
		$arrayColunasRetornadas = array (
		        $nmTabela . ".*",
		        //"COUNT('X') OVER(PARTITION BY ctempenho_tipo) AS " . filtroManterContratoEmpenho::$NmColValorTotalTpDoc
		        "COUNT('X') OVER(PARTITION BY $nmAtributoQTDPorScoreGroupby) AS " . filtroManterPesquisaUsuario::$NmColNumQTDPorScore,
		        "COUNT('X') OVER() AS " . filtroManterPesquisaUsuario::$NmColNumTotalAvaliacoes
		)
		;
		
		//return parent::consultarMontandoQueryUsuarioFiltro ( new vousuario(), $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, false );
		return parent::consultarMontandoQueryTelaConsulta ( new voPesquisaUsuario(), $filtro, $arrayColunasRetornadas, $queryFrom );
	}	
	
	/**
	 * 
	 * @param voDemanda $vodemanda
	 * @return void|string|array
	 */
	function consultarPesquisaNaoEnviada($vodemanda) {
	    $filtro = new filtroManterPesquisaUsuario(false);
	    $vopesquisa = new voPesquisaUsuario();
	    $vopesquisa->vodemanda = $vodemanda;
	    $filtro->vopesquisa = $vopesquisa;
	    $colecao = $this->consultarTelaConsulta($filtro);
	    
	    return array(isColecaoVazia($colecao), $colecao);
	}
	
	/**
	 * 
	 * @param voPesquisaUsuario $vo
	 * @return boolean
	 */
	function validarGenerico($vo) {
	    return isAtributoValido($vo->score);
	}	
		
	/**
	 * 
	 * @param voPesquisaUsuario $vo
	 * @return boolean
	 */
	function incluir($vo) {
		$this->validarGenerico($vo );		
		parent::incluir($vo);
		
		$retorno = $vo;			
		return $retorno;
	}
	
	/**
	 * 
	 * @param voPesquisaUsuario $vo
	 * @return string
	 */
	function getSQLValuesInsert($vo) {
		//$vo = new voContratoConsumoItem();
		$retorno = "";
		/*$sq = $vo->sq;
		if (!isAtributoValido($sq)) {
			$sq = $this->getProximoSequencialChaveComposta ( voFilaDistribuicao::$nmAtrSq, $vo );
		}
		$retorno .= $this->getVarComoNumero ($sq) . ",";*/
		
		$retorno .= $this->getVarComoString($vo->cdHash) . ",";
		$retorno .= $this->getVarComoNumero ($vo->vodemanda->ano) . ",";
		$retorno .= $this->getVarComoNumero ($vo->vodemanda->cd) . ",";
		
		$retorno .= $this->getVarComoNumero ($vo->score) . ",";
		$retorno .= $this->getVarComoString($vo->comentarios);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	/**
	 * 
	 * @param voPesquisaUsuario $vo
	 * @return string
	 */
	function getSQLValuesUpdate($vo) {
	    throw new excecaoMetodoNaoImplementado();

	    /*$retorno = "";
		if(!isUsuarioAdmin()){
		    //varDumpAdmin($vo);
		  throw new excecaoGenerica("Evento nao permitido.");    
		}		
		$sqlConector = "";
		 
		//$vo = new voContratoConsumoItem();
		if (isAtributoValido($vo->idfila)){
		    $retorno .= $sqlConector . voFilaDistribuicao::$nmAtrIdFila . " = " . $this->getVarComoString($vo->idfila);
			$sqlConector = ",";
		}
		
		if (isAtributoValido($vo->tpfila)){
		    $retorno .= $sqlConector . voFilaDistribuicao::$nmAtrTpFila . " = " . $this->getVarComoNumero($vo->tpfila);
		    $sqlConector = ",";
		}
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		return $retorno;*/
	}
	
}
?>