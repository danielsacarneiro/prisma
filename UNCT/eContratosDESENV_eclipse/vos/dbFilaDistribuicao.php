<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_util . "bibliotecaPlanilha.php");

//o db nao herdada do dbcontratoitem porque precisa usar metodos de mesmo nome da classe avô, e isso nao eh possivel em php
class dbFilaDistribuicao extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		//varDumpAdmin($vo);
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
		);
		
		/*$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";*/
		
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $isHistorico );
	}
			
	/**
	 * 
	 * @param filtroManterFilaDistribuicao $filtro
	 * @return void|string|array
	 */
	function consultarProxUsuFila($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new voFilaDistribuicao();
		$isHistorico = $filtro->isHistorico ();
		$nmTabelaWPUsers = vousuario::getNmTabelaStatic(false);
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();
	
		$nmTabela = $vo::getNmTabelaStatic ( $isHistorico );
		$nmTabelafila = filtroManterFilaDistribuicao::$NM_TABELA_FILA;
	
		//$filtro = new filtroManterFilaDistribuicao();
		$filtro->inConsultaProximoFila = constantes::$CD_SIM;
	
		//$queryJoinFila = "\n INNER JOIN $nmTabela $nmTabelafila";
		$nmTabelaACompararCdUsuario = $nmTabelaUsuInfo;
	
		$arrayColunasRetornadas = array (
				"$nmTabelaWPUsers." . vousuario::$nmAtrID,
				"$nmTabelaWPUsers." . vousuario::$nmAtrName,
				"$nmTabelaWPUsers." . vousuario::$nmAtrEmail,
		        voUsuarioInfo::$nmAtrIdFilaDistribuicao,
		        voUsuarioInfo::$nmAtrCdSetorVinculo,
				"MAX($nmTabelafila." . voFilaDistribuicao::$nmAtrDhUltDistribuicao . ") AS " .voFilaDistribuicao::$nmAtrDhUltDistribuicao,
		);
	
		//$joinComplementar = $filtro->getAtributosJoinFilaDistribuicao();
		$joinComplementar = $filtro->getSQLFiltroJoinFila($nmTabelafila);				
		if(isAtributoValido($joinComplementar)){
			$joinComplementar = " AND ".  $joinComplementar;
			//varDumpAdmin($joinComplementar);
		}
		$queryJoinFila = "\n LEFT JOIN $nmTabela $nmTabelafila";
	
		$queryJoin .= $queryJoinFila;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=" . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrIdUsuario;
		$queryJoin .= $joinComplementar;
	
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaUsuInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=" . $nmTabelaUsuInfo . "." . voUsuarioInfo::$nmAtrID;
		$queryJoin .= " AND $nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInDesativado . " = 'N'";				
		
		//$condicaoUSUFila = " NOT LOCATE(". voUsuarioInfo::$nmAtrIdFilaDistribuicao . ",$nmTabelafila." . voFilaDistribuicao::$nmAtrIdFila. ") ";
		$nmatributoABuscar = "$nmTabelafila." . voFilaDistribuicao::$nmAtrIdFila;
		$nmatributoFilaUsuComparacao = voUsuarioInfo::$nmAtrIdFilaDistribuicao;
		//artificio para achar exatamente a fila buscada
		$asterisco = "*";
		$separador = "'$asterisco'";
		//ARTIFICIO USADO PARA VERIFICAR SE A FILA FAZ PARTE DA EXCECAO DO USUARIO
		/*$nmatributoABuscarComSeparador = "CONCAT($separador,". $nmatributoABuscar . ",$separador)";
		$atributoFilaComSeparador = "CONCAT($separador,". voUsuarioInfo::$nmAtrIdFilaDistribuicao . ",$separador)";
		$condicaoUSUFila = " LOCATE($nmatributoABuscarComSeparador,$atributoFilaComSeparador) = 0 ";*/

		$condicaoUSUFila = getSQLLocateBooleanoExisteSubString($nmatributoABuscar, voUsuarioInfo::$nmAtrIdFilaDistribuicao);
		$condicaoUSUFila = " $condicaoUSUFila ";
		 
		//traz os de valores diferentes porque o campo se refere A EXCECAO DA LISTA
		//dai so trazer aqueles que NAO ESTAO no campo, por isso o operador <>
		$condicaoFilaSemAsterisco = getSQLCASEBooleano("$nmatributoFilaUsuComparacao LIKE '%$asterisco%'", $condicaoUSUFila, "$nmatributoABuscar <> $nmatributoFilaUsuComparacao");
		
		//$joinUsuPorFila = getSQLCASEIsNULL($nmatributoFilaUsuComparacao, 'TRUE', $condicaoFilaSemAsterisco);		
		$joinUsuPorFila = getSQLCASEBooleano("$nmatributoFilaUsuComparacao IS NULL OR $nmatributoABuscar IS NULL", 'TRUE', $condicaoFilaSemAsterisco);
		
		$queryJoin .= " AND " . $joinUsuPorFila;
		
	
		$filtro->groupby = array("$nmTabelaWPUsers." . vousuario::$nmAtrID, "$nmTabelaWPUsers." . vousuario::$nmAtrName, "$nmTabelaWPUsers." . vousuario::$nmAtrEmail);
	
		//ATENCAO
		//QUANDO PASSAR A USAR A TABELA VOUSUARIOINFO, ALTERAR O METODO PARA O ABAIXO
		//return parent::consultarMontandoQueryTelaConsulta ( $vouserwp, $filtro, $arrayColunasRetornadas, $queryJoin );
		return parent::consultarMontandoQueryUsuarioFiltro ( new vousuario(), $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, false );
	}
	
	function consultarTelaConsulta($filtro, $ignorar1=null, $ignorar2=null) {	
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new voFilaDistribuicao();
		$isHistorico = $filtro->isHistorico ();
		$nmTabelaWPUsers = vousuario::getNmTabelaStatic(false);
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();
				
		$nmTabela = $vo::getNmTabelaStatic ( $isHistorico );
		$nmTabelafila = filtroManterFilaDistribuicao::$NM_TABELA_FILA;		
				
		$isconsultaproximo = $filtro->isConsultaProximoFila();
		
		$nmTabelaACompararCdUsuario = $nmTabelaUsuInfo;
		$nmcolunaDHDistribuicao = "$nmTabelafila." . voFilaDistribuicao::$nmAtrDhUltDistribuicao;
		
		$arrayColunasRetornadas = array (
				$nmTabelaWPUsers . ".*",				
				"$nmTabelafila." . voFilaDistribuicao::$nmAtrIdFila,
				"$nmTabelafila." . voFilaDistribuicao::$nmAtrTpFila,
				"$nmTabelafila." . voFilaDistribuicao::$nmAtrCdSetor,		
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrCdSetorVinculo,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInCaracteristicas,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInDesativado,
		)
		;
		$arrayColunasRetornadas[] = "$nmTabelafila." . voFilaDistribuicao::$nmAtrSq;
		$arrayColunasRetornadas[] = "$nmTabelafila." . voFilaDistribuicao::$nmAtrObs;		
		
		$jointabelafila = "INNER JOIN";
		if($isconsultaproximo){	
			//$filtro = new filtroManterFilaDistribuicao();
			//se a consulta pede o proximo, tem que fazer parte da lista de distribuicao
			/*$filtro->inCaracteristicas = array(dominioUsuarioCaracteristicas::$CD_DISTRIBUICAO_DEMANDA);
			$filtro->isRetornarQueryCompleta = true;
			$this->consultarProxUsuFila($filtro);
			$queryproxfila = $filtro->getSQL_QUERY_COMPLETA();
			$filtro->isRetornarQueryCompleta = false;
			$filtro->cdAtrOrdenacao = voFilaDistribuicao::$nmAtrDhUltDistribuicao;
			$filtro->cdOrdenacao = "ASC";
			//por que o proximo da fila seta group by
			$filtro->groupby = "";
			//varDumpAdmin($queryproxfila);*/
			$jointabelafila = "LEFT JOIN";
			
			$joinComplementar = $filtro->getSQLFiltroJoinFila($nmTabelafila);
			if(isAtributoValido($joinComplementar)){
				$joinComplementar = " AND ".  $joinComplementar;
				//varDumpAdmin($joinComplementar);
			}		
			
			$arrayColunasRetornadas[] = "MAX($nmcolunaDHDistribuicao) AS ". voFilaDistribuicao::$nmAtrDhUltDistribuicao;
		}else{
			$arrayColunasRetornadas[] = $nmcolunaDHDistribuicao;
		} 
		
		$queryJoin .= "\n $jointabelafila $nmTabela $nmTabelafila";
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=" . $nmTabelafila . "." . voFilaDistribuicao::$nmAtrIdUsuario;
		$queryJoin .= $joinComplementar;	
				
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaUsuInfo;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=" . $nmTabelaUsuInfo . "." . voUsuarioInfo::$nmAtrID;
		$queryJoin .= " AND $nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInDesativado . " = 'N'";
		
		/*if(isAtributoValido($queryproxfila)){
			$nmtabproxfila = "TABPROXIMO_FILA";				
			$queryJoin .= " INNER JOIN ($queryproxfila) $nmtabproxfila ";
			$queryJoin .= "\n ON ";
			$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=$nmtabproxfila.". vousuario::$nmAtrID;
			$queryJoin .= "\n AND ";
			$queryJoin .= "$nmTabelafila." . voFilaDistribuicao::$nmAtrDhUltDistribuicao . "=$nmtabproxfila.". voFilaDistribuicao::$nmAtrDhUltDistribuicao;					
		}*/
		
		/*$queryJoin .= constantes::$CD_CAMPO_SUBSTITUICAO;
		
		if(!$filtro->temJoinFiltroASubstituir()){
			$queryJoin = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, "", $queryJoin);
		}*/
	
			
		//$filtro->groupby = array($vouserwp::getNmTabelaStatic($isHistorico) . "." . $vouserwp::$nmAtrID);
		//$filtro->groupby = $vouserwp->getAtributosComIdentificacaoTabela($vouserwp->getAtributosChavePrimaria(), $isHistorico);
		
		//ATENCAO
		//QUANDO PASSAR A USAR A TABELA VOUSUARIOINFO, ALTERAR O METODO PARA O ABAIXO
		//return parent::consultarMontandoQueryTelaConsulta ( $vouserwp, $filtro, $arrayColunasRetornadas, $queryJoin );
		return parent::consultarMontandoQueryUsuarioFiltro ( new vousuario(), $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, false );	
	}	
	
	function validarInclusao($vo) {
		//$vo = new voFilaDistribuicao();		
		if(!isAtributoValido($vo->tpfila)){
			throw new excecaoAtributoObrigatorio("Tipo da fila é obrigatório!");
		}
		
		/*$filtro = new filtroManterFilaDistribuicao(false);
		
		$vofilatemp = new voFilaDistribuicao();
		$vofilatemp->idfila = $vo->idfila; 
		$vofilatemp->cdSetor = $vo->cdSetor;		
		$filtro->vofila = $vofilatemp;
		$filtro->cdAtrOrdenacao = voFilaDistribuicao::$nmAtrDhUltDistribuicao . " ASC";				
		
		$colecao = $this->consultarTelaConsulta($filtro);
		if(!isColecaoVazia($colecao)){
			$registro = $colecao[0];
			
			$dataini = $registro[voFilaDistribuicao::$nmAtrDhUltDistribuicao];
			$datafim = getDataHoraAtual(true);
			$vofilatemp = $vofilatemp->getDadosBanco($registro); 
			//varDumpAdmin($colecao);
			
			//varDumpAdmin("data inicio $dataini e data fim $datafim");
						
			if(!isDataHoraFimMaiorDhInicio($dataini, $datafim)){
				//throw new excecaoGenerica("Distribuição desatualizada. Refaça a operação: Tempo passado: | Tempo consultado: ");
			}				
		}*/
	}	
	
	function incluir($vo) {
		$this->validarInclusao ( $vo );		
		parent::incluir($vo);
		$retorno = $vo;			
		return $retorno;
	}
	
	/**
	 * 
	 * @param voFilaDistribuicao $vo
	 * @return string
	 */
	function getSQLValuesInsert($vo) {
		//$vo = new voContratoConsumoItem();
		$retorno = "";
		/*$sq = $vo->sq;
		if (!isAtributoValido($sq)) {
			$sq = $this->getProximoSequencialChaveComposta ( voFilaDistribuicao::$nmAtrSq, $vo );
		}		
		
		//$vo = new voFilaDistribuicao();
		$retorno .= $this->getVarComoNumero ($sq) . ",";*/
		$retorno .= $this->getVarComoNumero ($vo->anoDemanda) . ",";
		$retorno .= $this->getVarComoNumero ($vo->cdDemanda) . ",";
		
		$retorno .= $this->getVarComoNumero ($vo->cdSetor) . ",";		
		$retorno .= $this->getVarComoString($vo->idfila) . ",";
		$retorno .= $this->getVarComoString($vo->tpfila) . ",";
		$retorno .= $this->getVarComoNumero ($vo->idUsu) . ",";
		
		$retorno .= $this->getVarComoData( $vo->dhUltDistribuicao) . ",";
		$retorno .= $this->getVarComoString($vo->obs);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	/**
	 * 
	 * @param voFilaDistribuicao $vo
	 * @return string
	 */
	function getSQLValuesUpdate($vo) {
		$retorno = "";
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

		return $retorno;
	}
	
}
?>