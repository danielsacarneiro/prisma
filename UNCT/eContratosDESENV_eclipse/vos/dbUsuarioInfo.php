<?php
include_once (caminho_lib . "dbprocesso.obj.php");
class dbUsuarioInfo extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		//SELF::$FLAG_PRINTAR_SQL = true;
		$nmTabela = $vo->getNmTabelaStatic ( $isHistorico );
		$nmTabelaWPUsers = vousuario::getNmTabela ();
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();

		$arrayComplementoEntidade = voentidade::getColecaoNmAtributosPadrao();

		$arrayid[] = "$nmTabelaWPUsers." . vousuario::$nmAtrID;
		$arrayid[] = "$nmTabelaUsuInfo." . vousuario::$nmAtrID;
		$arrayColunasRetornadas = array (
		        getSQLCOALESCE($arrayid, vousuario::$nmAtrID),
				$nmTabelaWPUsers . "." . vousuario::$nmAtrLogin,
				$nmTabelaWPUsers . "." . vousuario::$nmAtrName,
				$nmTabelaWPUsers . "." . vousuario::$nmAtrEmail,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInCaracteristicas,
		        "$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrIdFilaDistribuicao,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrSetor,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrCdSetorVinculo,
		        "$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrIdSEI,
		        //"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrIdFilaDistribuicao,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInDesativado,		        
		)
		;

		$arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayComplementoEntidade);

		$queryJoin .= "\n LEFT JOIN " . $nmTabela;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . vousuario::$nmAtrID . "=" . $nmTabela . "." . voUsuarioInfo::$nmAtrID;

		$vouserwp = new vousuario();
		$vouserwp->id = $vo->id;

		$queryWhere = " WHERE ";
		$queryWhere .= $vouserwp->getValoresWhereSQLChave ( $isHistorico );

		$nmTabelaACompararCdUsuario = $nmTabelaUsuInfo;
		return $this->consultarMontandoQueryUsuario($vouserwp, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, false);

		//ATENCAO
		//QUANDO PASSAR A USAR A TABELA VOUSUARIOINFO, ALTERAR O METODO PARA O ABAIXO
		//return $this->consultarMontandoQuery ( $vouserwp, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, false );
		//return $this->consultarPorChaveMontandoQuery ( $vouserwp, $arrayColunasRetornadas, $queryJoin, $isHistorico );

	}
	/**
	 * inclusao do ultimo parametro por exigencia novo php
	 * @see dbprocesso::consultarTelaConsulta()
	 */
	function consultarTelaConsulta($vo, $filtro, $ignorar=null) {
		//STATIC::$FLAG_PRINTAR_SQL = TRUE;
		$isHistorico = $filtro->isHistorico ();
		$nmTabela = $vo->getNmTabelaStatic ( $isHistorico );
		$nmTabelaWPUsers = vousuario::getNmTabelaStatic(false);
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();
		$nmTabelaUsuFila = voFilaDistribuicao::getNmTabela ();
		//$nmTabFilaMAXSq = filtroManterUsuario::$NMTAB_FILAMAX;

		$arrayColunasRetornadas = array (
				$nmTabelaWPUsers . ".*",
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrCdSetorVinculo,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInCaracteristicas,
		        "$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrIdFilaDistribuicao,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInDesativado,
				
				//"$nmTabFilaMAXSq." . voFilaDistribuicao::$nmAtrDhUltDistribuicao,
		)
		;

		$queryJoin .= "\n LEFT JOIN " . $nmTabela;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . voUsuarioInfo::$nmAtrID . "=" . $nmTabela . "." . voUsuarioInfo::$nmAtrID;
		
		/****************/
		/*$nmatridusu = voFilaDistribuicao::$nmAtrIdUsuario;
		$arraychavelogicafila = voFilaDistribuicao::getAtributosChaveLogica();
		$groupbyinterno = getSQLStringFormatadaColecaoIN($arraychavelogicafila); 
		//$nmatrdhdistrib = getSQLCOALESCE(array(), voFilaDistribuicao::$nmAtrDhUltDistribuicao);		
		$queryJoinMAxDistrib .= "SELECT " . $groupbyinterno;
		$queryJoinMAxDistrib .= ", MAX(" . voFilaDistribuicao::$nmAtrDhUltDistribuicao. ") AS " . voFilaDistribuicao::$nmAtrDhUltDistribuicao;
		$queryJoinMAxDistrib .= " FROM $nmTabelaUsuFila ";
		$queryJoinMAxDistrib .= "\n INNER JOIN " . $nmTabelaUsuInfo;
		$queryJoinMAxDistrib .= "\n ON ";
		$queryJoinMAxDistrib .= "$nmTabelaUsuFila." . voFilaDistribuicao::$nmAtrIdUsuario . "=$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrID;
		$queryJoinMAxDistrib .= "\n AND ";
		$queryJoinMAxDistrib .= "$nmTabelaUsuFila." . voFilaDistribuicao::$nmAtrCdSetor . "=$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrCdSetorVinculo;
		$queryJoinMAxDistrib .= " AND $nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInDesativado . "='N'";		
		$queryJoinMAxDistrib .= " GROUP BY " . $groupbyinterno;
		$queryJoinMAxDistrib .= "\n ";		
		//AGORA PEGA O MAIOR SQ FILA
		$queryJoin .= " LEFT JOIN ($queryJoinMAxDistrib) $nmTabFilaMAXSq";		
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabFilaMAXSq." . "$nmatridusu=$nmTabela." . voUsuarioInfo::$nmAtrID;
		*/
		/****************/ 
		
		$queryJoin .= constantes::$CD_CAMPO_SUBSTITUICAO;		

		if(!$filtro->temJoinFiltroASubstituir()){
			$queryJoin = str_replace(constantes::$CD_CAMPO_SUBSTITUICAO, "", $queryJoin);
		}

		$vouserwp = new vousuario();
		$nmTabelaACompararCdUsuario = $nmTabelaUsuInfo;
			
		//$filtro->groupby = array($vouserwp::getNmTabelaStatic($isHistorico) . "." . $vouserwp::$nmAtrID);
		$filtro->groupby = $vouserwp->getAtributosComIdentificacaoTabela($vouserwp->getAtributosChavePrimaria(), $isHistorico);

		//ATENCAO
		//QUANDO PASSAR A USAR A TABELA VOUSUARIOINFO, ALTERAR O METODO PARA O ABAIXO
		//return parent::consultarMontandoQueryTelaConsulta ( $vouserwp, $filtro, $arrayColunasRetornadas, $queryJoin );
		return parent::consultarMontandoQueryUsuarioFiltro ( $vouserwp, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, false );

	}
	
	function consultarFiltroConsultaUsuarioDemanda($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new voDemanda();		
		$isHistorico = $filtro->isHistorico ();
		$nmTabela = $vo->getNmTabelaStatic ( $isHistorico );
		$nmTabelaWPUsers = vousuario::getNmTabelaStatic(false);
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();
		
		$cdUsuarioDemandaAtributo = $filtro->cdColunaUsuarioDemanda;
		if(!isAtributoValido($cdUsuarioDemandaAtributo)){
			throw new excecaoAtributoObrigatorio("Indique o cdColunaUsuarioDemanda.");
		}

		$nmAtributoIDResp = $cdUsuarioDemandaAtributo;
		$nmAtributoIDuSER = voUsuarioInfo::$nmAtrID;
		
		$arrayColunasRetornadas = array (
				$nmTabelaWPUsers . ".*",
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrCdSetorVinculo,
				"$nmTabelaUsuInfo." . voUsuarioInfo::$nmAtrInCaracteristicas,
		)
		;
		$atributosConsulta = getSQLStringFormatadaColecaoIN($arrayColunasRetornadas);

		//CONSULTA QUEM JA FOI RESPONSAVEL ATJ NA DEMANDA
		$selectUsersATJDemanda .= "SELECT $atributosConsulta FROM $nmTabela ";
		$selectUsersATJDemanda .= "INNER JOIN $nmTabelaWPUsers ";
		$selectUsersATJDemanda .= "ON $nmTabela.".$nmAtributoIDResp."=$nmTabelaWPUsers." . $nmAtributoIDuSER;
		$selectUsersATJDemanda .= " LEFT JOIN $nmTabelaUsuInfo ";
		$selectUsersATJDemanda .= "ON $nmTabelaUsuInfo.".$nmAtributoIDuSER."=$nmTabelaWPUsers." . $nmAtributoIDuSER;
		
		$selectUsersATJDemanda .= " GROUP BY $nmAtributoIDResp";
		
		//$filtro = new filtroManterUsuario(false);
		if(!$filtro->trazerSomenteUsuariosDemanda){
			$selectUsersGeral .= "SELECT $atributosConsulta FROM $nmTabelaWPUsers ";
			$selectUsersGeral .= "INNER JOIN $nmTabelaUsuInfo ";
			$selectUsersGeral .= "ON $nmTabelaWPUsers.".$nmAtributoIDuSER."=$nmTabelaUsuInfo." . $nmAtributoIDuSER;
			$selectUsersGeral .= filtroManter::$CD_CAMPO_SUBSTITUICAO;
			$selectUsersGeral .= " GROUP BY $nmTabelaWPUsers." . $nmAtributoIDuSER;		
			
			$query = "($selectUsersATJDemanda) UNION ($selectUsersGeral)";
		}else{
			$query = $selectUsersATJDemanda;
		}
		
		$arraySubstituicao = array(
				filtroManter::$CD_CAMPO_SUBSTITUICAO => $filtro->getSQLFiltroPreenchido(),		
		);
		
		$filtro->sqlFiltrosASubstituir = $arraySubstituicao;
		
		//$filtro->groupby = $vouserwp->getAtributosComIdentificacaoTabela($vouserwp->getAtributosChavePrimaria(), $isHistorico);
		
		if($filtro->cdAtrOrdenacao != null){
			$query .= " ORDER BY " . $filtro->cdAtrOrdenacao . " " . $filtro->cdOrdenacao;
		}
		//$query .= " ORDER BY " . voDemanda::$nmAtrDtReferencia;
		
		$retorno = parent::consultarFiltroPorSubstituicao($filtro, $query);
		return $retorno;		
	}

	static function getSelectUsuarioInfo() {

		$nmTabelaWPUsers = vousuario::getNmTabela ();
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabela ();

		$arrayColunasRetornadas = array (
				$nmTabelaUsuInfo . ".*",
				"$nmTabelaWPUsers." . vousuario::$nmAtrName,
		)
		;

		$atributos = getStringDoArrayComSeparador($arrayColunasRetornadas, ",");

		$queryJoin .= "SELECT $atributos FROM $nmTabelaUsuInfo ";
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaWPUsers;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaWPUsers . "." . voUsuarioInfo::$nmAtrID . "=" . $nmTabelaUsuInfo . "." . voUsuarioInfo::$nmAtrID;

		return $queryJoin;
	}

	/**
	 * verifica se o usuario NAO está associado ao setor EXCECAO
	 * @param string $cdSetor
	 * @return boolean
	 */
	function isUsuarioPertenceAoSetor($cdSetor, $idusu=null) {
		$retorno = true;
		if(!isAtributoValido($idusu)){
		    $idusu = get_current_user_id ();
		}		
		$isusujob = isUsuarioVisitante($idusu) || isUsuarioBatch($idusu);

		if(!$isusujob && $cdSetor != null){
			$filtro = new filtroManterUsuario(false);
			$filtro->id = $idusu;
			$filtro->setCdHistorico("N", new voUsuarioInfo());
			$filtro->cdSetor = $cdSetor;
			$colecao = $this->consultarSetorUsuario($filtro);
			$retorno = isColecaoVazia($colecao);
		}

		return $retorno;

	}

	function consultarSetorUsuario($filtro) {
	    //static::$FLAG_PRINTAR_SQL = true;
		$nmTabelaUsuInfo = voUsuarioInfo::getNmTabelaStatic ( false);
		$nmTabelaWPUsers = vousuario::getNmTabelaStatic ( false);
			
		$querySelect = " SELECT * ";
		$queryFrom = " FROM " . $nmTabelaUsuInfo;
		$queryFrom .= " INNER JOIN " . $nmTabelaWPUsers;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaUsuInfo . "." . voUsuarioInfo::$nmAtrID . "=" . $nmTabelaWPUsers . "." . vousuario::$nmAtrID;

		$filtro->nmEntidadePrincipal = $nmTabelaUsuInfo;	

		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, false );
	}

	/**
	 * metodo alterar funciona distinto dos outros VO´s
	 * porque os usuarios sao mantidos pelo wordpress
	 * o econti apenas inclui novas informacoes ao usuario ja incluido, no caso apenas os setores
	 * permite incluir novas informacoes no futuro, mas NAO EXCLUI USUARIO, apenas mantem as novas informacoes do econti
	 * @param voUsuarioInfo $vo
	 * @see dbprocesso::alterar()
	 */
	function alterar($vo) {
		// Start transaction
		//throw new excecaoGenerica("fila usu: " . $vo->idFilaDistribuicao);
		$this->cDb->retiraAutoCommit ();
		try {
			try {
				//primeiro tenta incluir o usuario na tabela de usuario_info
				//nem sempre existira, so existirá se algum dia alguem associou algum setor a ele
				//echoo("tentando incluir");
				$this->incluir($vo);
			} catch ( Exception $e ) {
				//throw $e;
				//echoo("tentando alterar");
				//se ja existir, tenta alterar
				parent::alterar($vo);
			}
			// End transaction
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw $e;
		}
		
		//return $vo;
	}

	/**
	 * 
	 * @param voUsuarioInfo $vo
	 * @return string
	 */
	function getSQLValuesInsert($vo){
		//throw new excecaoGenerica ( "método não implementado" );

		$colecaoAtributos = array(
				$this-> getVarComoString($vo->id),
				$this-> getVarComoString($vo->setor),
				$this-> getVarComoNumero($vo->cdSetorVinculo),
				$this-> getVarComoString($vo->inCaracteristicas),
		        $this-> getVarComoString($vo->idSEI),
		        $this-> getVarComoString($vo->idFilaDistribuicao),
		);

		$retorno = getSQLStringFormatadaColecaoIN($colecaoAtributos);
		$retorno.= $vo->getSQLValuesInsertEntidade();

		return $retorno;
	}

	/**
	 *
	 * @param voUsuarioInfo $vo
	 * @return string
	 */	
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		$sqlConector = "";

		$retorno .= $sqlConector . voUsuarioInfo::$nmAtrSetor . " = " . $this->getVarComoString ( $vo->setor );
		$sqlConector = ",";

		$cdsetorvinculo = $vo->cdSetorVinculo;
		if($cdsetorvinculo == constantes::$CD_OPCAO_NENHUM){
			$cdsetorvinculo = constantes::$CD_OPCAO_NENHUM_INTEIRO;
		}
		$retorno .= $sqlConector . voUsuarioInfo::$nmAtrCdSetorVinculo . " = " . $this->getVarComoNumero($cdsetorvinculo);
		$sqlConector = ",";

		$retorno .= $sqlConector . voUsuarioInfo::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ( $vo->inCaracteristicas );
		$sqlConector = ",";

		$retorno .= $sqlConector . voUsuarioInfo::$nmAtrIdSEI . " = " . $this->getVarComoString ( $vo->idSEI);
		$sqlConector = ",";
				
		$retorno .= $sqlConector . voUsuarioInfo::$nmAtrIdFilaDistribuicao . " = " . $this->getVarComoString ( $vo->idFilaDistribuicao);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voUsuarioInfo::$nmAtrInDesativado . " = " . $this->getVarComoString ( $vo->inDesativado);
		$sqlConector = ",";
		
		$retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate ();

		return $retorno;
	}
	
	static function getSQLCorrecaoFatorUsuario($filtroExtra=null){
		if(isAtributoValido($filtroExtra)){
			$filtroExtra = " AND $filtroExtra ";
		}
		$camposubs = constantes::$CD_CAMPO_SUBSTITUICAO;
				
		$retorno = "SELECT dem_cdpessoaresp_unct as id_resp, user_login as nome, count(*) as contador , ";
		//$retorno .= "sum(datediff(demanda.dh_ultima_alt, demanda.dh_inclusao)) ";
		//MEDIA
		$retorno .= "(sum(datediff(demanda.dh_ultima_alt, demanda.dh_inclusao)))/datediff(date(now()), usuario_info.dh_inclusao)";
		$retorno .= " as fator FROM demanda
			left join demanda_tram
			on 
			demanda.dem_ex = demanda_tram.dem_ex
			and demanda.dem_cd = demanda_tram.dem_cd
			
			left join demanda_contrato
			on 
			demanda.dem_ex = demanda_contrato.dem_ex
			and demanda.dem_cd = demanda_contrato.dem_cd
			
			left join usuario_info
			on usuario_info.id = demanda.dem_cdpessoaresp_unct
			left join wp_users
			on wp_users.id = demanda.dem_cdpessoaresp_unct
			where 
			dem_situacao = 2
			and dem_cdpessoaresp_unct is not null
			and user_setorvinculo = 2
			and usuario_info.in_desativado = 'N'
			and date(demanda.dh_inclusao) >= '2024-05-21'
			$camposubs
			group by 
			dem_cdpessoaresp_unct
			order by
			fator, nome
	";
		
			$retorno = str_replace($camposubs, $filtroExtra, $retorno);
		return $retorno;
	}
}
?>