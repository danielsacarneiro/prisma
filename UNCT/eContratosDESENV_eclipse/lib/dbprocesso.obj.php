<?php
include_once "config.obj.php";
include_once "db.obj.php";
include_once (caminho_util . "paginacao.php");
include_once (caminho_util . "bibliotecaHTML.php");
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
// include_once (caminho_excecoes . "ExcecaoMaisDeUmRegistroRetornado.php");
class dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	var $cDb;
	//var $cConfig;
	static $nmCampoCount = "nmCampoCount";
	static $nmTabelaUsuarioInclusao = "TAB_USU_INCLUSAO";
	static $nmTabelaUsuarioUltAlteracao = "TAB_USU_ULT_ALTERACAO";
	static $nmTabelaUsuarioOperacao = "TAB_USU_OPERACAO";

	static $NM_FUNCAO_EXCLUIR_MULTIPLOS = "excluirMultiplos";

	// ...............................................................
	// construtor
	function __construct($cDb=null, $isabrirconexao=true) {
		//$this->cConfig = new config ();
		if($cDb == null){
			$this->cDb = new db ();
		}else{
			$this->cDb = $cDb;
		}

		if($isabrirconexao){
		   // $this->cDb->abrirConexao ( $this->cConfig->db, $this->cConfig->login, $this->cConfig->senha, $this->cConfig->odbc, $this->cConfig->driver, $this->cConfig->servidor );
		}		
	}
	
	function incluirHistorico($voEntidade) {
		// par ao historico funcionar, a tabela de historico deve estar adequada a estrutura da query abaixo
		/*
		 * deve possuir sempre:
		 * 1 - o hist como seguencial
		 * 2 - o dhoperacao (CURRENT TIMESTAMP) que diz a hora em q o registro foi historiado
		 * 3 - o usuario da operacao id_user logado que fez a operacao
		 */
		$tabelaHistorico = $voEntidade->getNmTabelaEntidade ( true );

		$novoSeq = " SELECT MAX(" . voentidade::$nmAtrSqHist . ")+1 FROM " . $tabelaHistorico;

		$query = "INSERT INTO " . $tabelaHistorico;
		$query .= " SELECT ($novoSeq),";
		$query .= $voEntidade->getNmTabela () . ".*,";
		$query .= " CURRENT_TIMESTAMP, ";
		$query .= id_user;
		$query .= " FROM " . $voEntidade->getNmTabela ();
		$query .= " WHERE ";
		$query .= $voEntidade->getValoresWhereSQLChave ( false );

		// echo $query;

		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	
	/**
	 * data usada como referencia eh a de ultima alteracao
	 * @param STRING $voEntidade
	 * @throws Exception
	 * @return string
	 */
	function validaAlteracao($voEntidade) {
		//$query = "SELECT " . voentidade::$nmAtrDhUltAlteracao . " FROM " . $voEntidade->getNmTabela ();
		$query = "SELECT * FROM " . $voEntidade->getNmTabela ();
		$query .= " WHERE ";
		$query .= $voEntidade->getValoresWhereSQLChave ( false );

		//echo $query;
		//$registro = $this->consultarEntidade ( $query, true );
		$colecao = $this->consultarEntidadeComValidacao ( $query, true, true);
		$registro = $colecao[0];
		$dhValidacao = $registro[voentidade::$nmAtrDhUltAlteracao];
			
		//$voEntidade = new vocontrato();
		//$nmclass = get_class($voEntidade);
		$vobase = $voEntidade::getVODeRegistroBanco($registro);
		//$vobase->getDadosBanco($registro);		
		
		$voEntidade->setColecaoAtributosAlterados($vobase);

		$infoEntidade = $voEntidade->getMensagemRetornoTelaSucesso() ;
		if ($dhValidacao != $voEntidade->dhUltAlteracao) {
			$msg = "Registro desatualizado: $infoEntidade| ENTIDADE (" . $voEntidade->getTituloJSP() . ")";
			$msg .= "<br>data banco: " . getDataHora($dhValidacao);
			$msg .= "<br>data registro: " . getDataHora($voEntidade->dhUltAlteracao);
				
			throw new Exception ( $msg );
		}

		return $registro;
	}

	// acrescenta os dados dos usuarios guardados na tabela
	function getQueryNmUsuarioTabelaAComparar($vo, $nmTabelaACompararCdUsuario, $queryJoin, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		// $temUsuInclusao = false;
		$temUsuInclusao = existeItemNoArray ( voentidade::$nmAtrCdUsuarioInclusao, $vo->getTodosAtributos () );
		//var_dump($vo->getTodosAtributos ());
		$temUsuUltAlteracao = existeItemNoArray ( voentidade::$nmAtrCdUsuarioUltAlteracao, $vo->getTodosAtributos () );
		$temUsuHistorico = $vo->temTabHistorico && $isHistorico;

		// var_dump($vo->getTodosAtributos ());

		/*
		 * if($temUsuHistorico){
		 * echo "tem usu ";
		 * }else{
		 * echo "NAO tem usu ";
		 * }
		 */
		$query = "";
		if ($temUsuInclusao) {
			$query .= ", " . self::$nmTabelaUsuarioInclusao . "." . vousuario::$nmAtrName . " AS " . voentidade::$nmAtrNmUsuarioInclusao;
		}
		if ($temUsuUltAlteracao) {
			$query .= ", " . self::$nmTabelaUsuarioUltAlteracao . "." . vousuario::$nmAtrName . " AS " . voentidade::$nmAtrNmUsuarioUltAlteracao;
		}
		if ($temUsuHistorico) {
			$query .= ", " . self::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . " AS " . voentidade::$nmAtrNmUsuarioOperacao;
		}

		$query .= $this->getQueryFrom_NmUsuarioTabelaAComparar ( $vo, $nmTabelaACompararCdUsuario, $queryJoin, $isHistorico );

		return $query;
	}

	/**
	 * retorna os joins necessarios para recuperar os dados do usuario
	 * @param STRING $vo
	 * @param STRING $nmTabelaACompararCdUsuario
	 * @param STRING $isHistorico
	 * @return string
	 */
	function getQueryJoinUsuarioTabelaAComparar($vo, $nmTabelaACompararCdUsuario, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		//echo $nmTabela;
		// $temUsuInclusao = false;		
		$temUsuInclusao = existeItemNoArray ( voentidade::$nmAtrCdUsuarioInclusao, $vo->getTodosAtributos () );
		$temUsuUltAlteracao = existeItemNoArray ( voentidade::$nmAtrCdUsuarioUltAlteracao, $vo->getTodosAtributos () );
		$temUsuHistorico = $vo->temTabHistorico && $isHistorico;
			
		$retorno = "";
		
		if ($temUsuInclusao) {
			$retorno .= "\n LEFT JOIN " . vousuario::$nmEntidade;
			$retorno .= "\n " . self::$nmTabelaUsuarioInclusao . " ON ";
			$retorno .= self::$nmTabelaUsuarioInclusao . "." . vousuario::$nmAtrID . "=" . $nmTabelaACompararCdUsuario . "." . voentidade::$nmAtrCdUsuarioInclusao;

			//echoo("temusuinclusao");
		}

		if ($temUsuUltAlteracao) {
			$retorno .= "\n LEFT JOIN " . vousuario::$nmEntidade;
			$retorno .= "\n " . self::$nmTabelaUsuarioUltAlteracao . " ON ";
			$retorno .= self::$nmTabelaUsuarioUltAlteracao . "." . vousuario::$nmAtrID . "=" . $nmTabelaACompararCdUsuario . "." . voentidade::$nmAtrCdUsuarioUltAlteracao;

			//echoo("temusualteracao");
		}

		if ($temUsuHistorico) {
			$retorno .= "\n LEFT JOIN " . vousuario::$nmEntidade;
			$retorno .= "\n " . self::$nmTabelaUsuarioOperacao . " ON ";
			$retorno .= self::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrID . "=" . $nmTabelaACompararCdUsuario . "." . voentidade::$nmAtrCdUsuarioOperacao;

			//echoo("temusuHistorico");
		}

		return $retorno;
	}

	/**
	 * monta o select from para o metodo generico
	 * @param STRING $vo
	 * @param STRING $nmTabelaACompararCdUsuario
	 * @param STRING $queryJoin
	 * @param STRING $isHistorico
	 * @return string
	 */
	function getQueryFrom_NmUsuarioTabelaAComparar($vo, $nmTabelaACompararCdUsuario, $queryJoin, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$queryFrom = "";
		$queryFrom .= "\n FROM " . $nmTabela;
		$queryFrom .= $queryJoin;
		$queryFrom .= $this->getQueryJoinUsuarioTabelaAComparar($vo, $nmTabelaACompararCdUsuario, $isHistorico);

		return $queryFrom;
	}
	function consultarPorChaveVO($vo, $isHistorico=false, $levantarExcecao = true) {
		if($vo == null){
			$ex = new excecaoAtributoInvalido("Operação inválida: não é possível clonar objeto nulo |" . get_class($this));
			if($levantarExcecao){
				throw $ex;
			}else{
				return null;
			}
		}
		try{
			$voTemp = clone $vo;
			$registrobanco = $this->consultarPorChave ($voTemp , $isHistorico );
			//para o caso, como por ex, vogestor, que eh entidade antiga e usa o mesmo metodo de consulta para chave primaria
			/*if(is_array($registrobanco)){
				$registrobanco = $registrobanco[0];
			}*/
			$voTemp->getDadosBancoPorChave ( $registrobanco );
		}catch(excecaoGenerica $ex){
			$voTemp = null;
			if($levantarExcecao){
				throw $ex;
			}					
			/*
		new excecaoChaveRegistroInexistente ($this->getNomeVOEntidade() . "|DbProcesso. Consulta Chave Primária");
		throw new excecaoMaisDeUmRegistroRetornado ();
		throw new excecaoConsultaVazia ($query);*/
		}
		

		return $voTemp;
	}
	function consultarPorChave($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$arrayColunasRetornadas = array (
				$nmTabela . ".*"
		);

		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, "", $isHistorico );
	}
	function consultarPorChaveMontandoQuery($vo, $arrayColunasRetornadas, $queryJoin, $isHistorico, $isConsultaPorChave = true, $nmMetodoAtributosWhere = null, $comDistinct=false) {
		$queryWhere = " WHERE ";

		$temp = $vo->getValoresWhereSQLChave ( $isHistorico );
		if($nmMetodoAtributosWhere != null){
			$temp = $vo->$nmMetodoAtributosWhere ( $isHistorico );
		}

		$queryWhere .= $temp;
		
		
		//return $this->consultarMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, $isConsultaPorChave );
		
		$nmTabelaACompararCdUsuario = $vo->getNmTabelaEntidade ( $isHistorico );
		$array = array( $vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, $isConsultaPorChave );
		$array[8]=$comDistinct;
		return $this->consultarMontandoQueryUsuarioArray($array);
		
	}
	function consultarMontandoQuery($vo, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, $isConsultaPorChave, $sqlComplemento=null) {
		$nmTabelaACompararCdUsuario = $vo->getNmTabelaEntidade ( $isHistorico );
		return $this->consultarMontandoQueryUsuario ( $vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, $isConsultaPorChave, $sqlComplemento);
	}
	function consultarMontandoQueryTelaConsulta($vo, $filtro, $arrayColunasRetornadas, $queryJoin) {
		$nmTabelaACompararCdUsuario = $vo->getNmTabelaEntidade ( $filtro->isHistorico );
		// $retorno = $this->consultarMontandoQueryUsuarioFiltro ( $vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, false, $filtro->isValidarConsulta );
		$retorno = $this->consultarMontandoQueryUsuarioFiltro ( $vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, false );

		return $retorno;
	}
	
	function consultarMontandoQueryUsuario($vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, $isConsultaPorChave, $sqlComplemento=null) {
		return $this->consultarMontandoQueryUsuarioArray(array($vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $queryWhere, $isHistorico, $isConsultaPorChave, $sqlComplemento));
	}		
	
	function consultarMontandoQueryUsuarioArray($array) {
		$vo=$array[0];
		$nmTabelaACompararCdUsuario=$array[1];
		$arrayColunasRetornadas=$array[2];
		$queryJoin=$array[3];
		$queryWhere=$array[4];
		$isHistorico=$array[5];
		$isConsultaPorChave=$array[6];
		$sqlComplemento=$array[7];
		$comDistinct = getAtributoComoBooleano($array[8]);
		if($comDistinct){
			$sqlDISTINC = "DISTINCT ";
		}
		
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadas, false );
		$query = "SELECT $sqlDISTINC" . $atributos;
		$query .= $this->getQueryNmUsuarioTabelaAComparar ( $vo, $nmTabelaACompararCdUsuario, $queryJoin, $isHistorico );

		$query .= $queryWhere;
		$query .= $sqlComplemento;

		/*if(!$isHistorico){
			$conector = "\n AND ";
			$query .= $conector . $vo->getNmTabela() . "." . voentidade::$nmAtrInDesativado . " = '" . constantes::$CD_NAO . "'";
			}	*/
		// echo $query;
		$retorno = $this->consultarEntidade ( $query, $isConsultaPorChave,$vo );
		if ($retorno != "" && $isConsultaPorChave) {
			$retorno = $retorno [0];
		}
		return $retorno;
	}

	function consultarMontandoQueryUsuarioFiltro($vo, $nmTabelaACompararCdUsuario, $arrayColunasRetornadas, $queryJoin, $filtro, $isConsultaPorChave) {
		//var_dump("ATEEEENCAAAAAAAAO");
		$isHistorico = $filtro->isHistorico;

		$arrayColunasAdicionais = $filtro->arrayColunasAdicionais;
		if(!isColecaoVazia($arrayColunasAdicionais)){
			$arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayColunasAdicionais);
		}

		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadas, false );
		$querySelect = "SELECT " . $atributos;

		$queryFrom = $this->getQueryFrom_NmUsuarioTabelaAComparar ( $vo, $nmTabelaACompararCdUsuario, $queryJoin, $isHistorico );

		//echoo("query join $queryJoin ");
		//echoo ("query from $queryFrom ");

		//echo $querySelect;
		//echo " testando $filtro->isValidarConsulta";
		//var_dump("$querySelect $queryFrom");
		$retorno = $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta );
		if ($retorno != "" && $isConsultaPorChave) {
			$retorno = $retorno [0];
		}

		return $retorno;
	}
	function consultarEntidade($query, $isPorChavePrimaria, $vo = null) { 
		return $this->consultarEntidadeComValidacao ( $query, $isPorChavePrimaria, false, $vo);		
	}
	function consultarEntidadeComValidacao($query, $isPorChavePrimaria, $levantarExcecaoSeConsultaVazia, $vo = null) {
		// echo $query;
		$query = str_replace ( constantes::$CD_NOVA_LINHA, "", $query );

		//if(static::$FLAG_PRINTAR_SQL){
		if(static::isPrintarSQL()){
			echo "<br>$query<br>";
		}

		//var_dump($retorno);
		$retorno = $this->cDb->consultar ( $query, $vo);
		//var_dump($retorno);

		if ($isPorChavePrimaria) {			
				
			if ($retorno == "" || $retorno == null){
				if($vo != null){
					//$vo = new voentidade();
					$chave = $vo->getValorChaveLogica();
					$chave = " (CHAVE: $chave)";
				}
				$ex = new excecaoChaveRegistroInexistente ($this->getNomeVOEntidade() . "|DbProcesso. Consulta Chave Primária$chave");
				if($this->isPrintarSQL()){
					$ex->msgAdicional = $query;
				}
				throw $ex;
			}
			
			$tamanho = sizeof ( $retorno );
				
			if ($tamanho > 1)
				throw new excecaoMaisDeUmRegistroRetornado ();
		}

		if ($levantarExcecaoSeConsultaVazia && $retorno == "") {
			throw new excecaoConsultaVazia ($query);
		}

		// var_dump($retorno);

		// throw new excecaoGenerica("QUALQUER COPISA");

		return $retorno;
	}
	function atualizarEntidade($query) {
		// echo $query;
		$retorno = $this->cDb->atualizar ( $query );

		return $retorno;
	}
	function getEntidadePorChavePrimariaComValoresDiversosEmColunas($recordset, $colecaoAtr) {
		$retorno = null;
		if (! isColecaoVazia ( $recordset ) && ! isColecaoVazia ( $colecaoAtr )) {
				
			$tamanho = count ( $colecaoAtr );
			$retorno = $recordset [0];
				
			for($i = 0; $i < $tamanho; $i ++) {
				$nmColuna = $colecaoAtr [$i];
				$retorno [$nmColuna] = getColunaEmLinha ( $recordset, $nmColuna, CAMPO_SEPARADOR );
			}
		}

		return $retorno;
	}
	function consultarComPaginacao($voentidade, $filtro) {
		$isHistorico = ("S" == $filtro->cdHistorico);
		$nmTabela = $voentidade->getNmTabelaEntidade ( $isHistorico );

		$querySelect = "SELECT * ";
		$queryFrom = " FROM " . $nmTabela;

		return $this->consultarComPaginacaoQuery ( $voentidade, $filtro, $querySelect, $queryFrom );
	}
	function consultarComPaginacaoQuery($voentidade, $filtro, $querySelect, $queryFrom) {
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, true );
	}
	/**
	 * marretada por conta da nova versao php que impede a nao definicao de parametros em metodos herdados na classe filha que pedem parametros na classe pai
	 * Enter description here ...
	 * @param STRING $filtro
	 * @param STRING $querySelect
	 * @param STRING $queryFrom
	 */
	function consultarTelaConsulta($filtro, $querySelect, $queryFrom) {
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, true );
	}
		
	/**
	 * serve para executar qualquer operacao antes de chamar a consulta na tela
	 * inclusive permite passagem com facilidade de novos parametros
	 * @param STRING $arrayParam
	 * @return string
	 */
	function consultarTelaConsultaParam($arrayParam) {
		$filtro=$arrayParam[0];

		//determina se deve consultar ou nao
		$isConsultar =filtroManter::isConsultarHTML() || !$filtro->isValidarConsulta;

		$retorno = "";
		if($isConsultar){
			$retorno = $this->consultarTelaConsulta ($arrayParam);
		}else{
			//ou remover da sessao
			$filtro = null;
		}
		return $retorno;
	}

	function consultarFiltroManter($filtro, $validaConsulta=null) {
		//$filtro = new filtroManter();

		if($validaConsulta == null && $filtro->isValidarConsulta != null){
			$validaConsulta = $filtro->isValidarConsulta;
		}

		return $this->consultarFiltro ( $filtro, $filtro->getQuerySelect (), $filtro->getQueryFromJoin (), $validaConsulta );
	}
	
	static function isFuncaoListar(){
		$funcao = getAtributoHTMLGETouPOST("funcao");
		//echooAdmin("funcao: " . $funcao);
		$isFuncaoListar = $funcao == constantes::$CD_FUNCAO_LISTAR;
		return $isFuncaoListar;
	}
	
	/**
	 * ver como implementar essa funcao considerando os filtros da funcao listar em contrato evento item, por ex
	 * @param STRING $id
	 * @return string
	 */
	static function getIDFiltroSessao($id){
		$funcao = getAtributoHTMLGETouPOST("funcao");
		$isFuncaoListar = static::isFuncaoListar();
		if($isFuncaoListar){
			$sufixo = "_SS_LISTAR";
		}		
		return $id . $sufixo;
	}
	
	function incluirFiltroNaSessao($filtro){
		//$isFuncaoListar = static::isFuncaoListar();		
		if($filtro->isIncluirFiltroNaSessao && !$isFuncaoListar){
			//echoo ("incluir $filtro->nmFiltro dbprocesso na sessao");
			$filtro->setNomeFiltroControleSessao();
			$id = $filtro->nmFiltro;
			//$id = static::getIDFiltroSessao($id);
			putObjetoSessao ( $id, $filtro );				
			//echoo("DBPROCESSO pos na sessao " .  $filtro->nmFiltro);
		}

	}

	/**
	 * permite usar o substituir uma chave para incluir o filtro em qualquer lugar da query
	 * @param STRING $filtro
	 * @param STRING $querySelect
	 * @param STRING $queryFrom
	 * @param STRING $validaConsulta
	 * @return string
	 */
	function consultarFiltroPorSubstituicao(&$filtro, $query) {
		$retorno = "";
		$isHistorico = ("S" == $filtro->cdHistorico);
		$isConsultar = $filtro->isConsultarHTML();
		$validaConsulta = $filtro->isValidarConsulta;

		//aqui
		$queryfinal = $filtro->getSQLQueryComFiltroSubstituicao($query, $filtro->sqlFiltrosASubstituir);
		//varDumpAdmin($queryfinal);

		if ($isConsultar || ! $validaConsulta) {
			// verifica se tem paginacao
			$limite = "";
			if ($filtro->TemPaginacao) {
				// ECHO "TEM PAGINACAO";
				$pagina = $filtro->paginacao->getPaginaAtual ();

				// echo $filtroSQLPaginacao. "<br>";
				$queryCount = "SELECT count(*) as " . dbprocesso::$nmCampoCount;
				$queryCount .= "\n FROM ($queryfinal) ALIAS_COUNT";

				// guarda o numero total de registros para nao ter que executar a consulta TODOS novamente
				$numTotalRegistros = $filtro->numTotalRegistros = $this->getNumTotalRegistrosQuery ( $queryCount );
				$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;

				// echo $qtdRegistrosPorPag;
				if ($qtdRegistrosPorPag != null && $qtdRegistrosPorPag != constantes::$CD_OPCAO_TODOS) {
					// calcula o número de páginas arredondando o resultado para cima
					$numPaginas = ceil ( $numTotalRegistros / $qtdRegistrosPorPag );
					$filtro->paginacao->setNumTotalPaginas ( $numPaginas );

					$inicio = ($qtdRegistrosPorPag * $pagina) - $qtdRegistrosPorPag;
					$limite = " LIMIT $inicio,$qtdRegistrosPorPag";
				}
			}

			// aqui eh onde faz realmente a consulta a retornar
			$queryfinal = $queryfinal . " $limite";

			if(static::isPrintarSQL()){
				echo "<br> ".$filtro->getNmFiltro()." $queryfinal<br>";
			}
			
			//echo "<br> ".$filtro->getNmFiltro()." $queryfinal<br>";

			//echo $query;
			$retorno = $this->cDb->consultar ( $queryfinal );
			$this->incluirFiltroNaSessao($filtro);
			$filtro->setConsultaRealizada();
		}else{
			static::exibeFlagValidacaoConsulta($validaConsulta);
		}

		return $retorno;
	}


	static function getQuerySQLTotalizadores(&$filtro, $queryFrom){
		$sqlAtributosTotalizados = "";
		$sqlAtributosInternoTotalizados = "'X'";
		$filtroSQLPaginacao = $filtro->getSQLWhere ( false );

		if($filtro->temTotalizadoresFiltro()){
			$sqlAtributosTotalizados = ",".$filtro->getStringSQLAtributosTotalizados($filtro->getAtributosTotalizadoresOperacionados());
			$sqlAtributosInternoTotalizados = $filtro->getStringSQLAtributosTotalizados();
			//echooAdmin("$sqlAtributosTotalizados | $sqlAtributosInternoTotalizados");
		}

		//echo $filtroSQLPaginacao. "<br>";
		$queryCount = "SELECT count(*) as " . dbprocesso::$nmCampoCount . $sqlAtributosTotalizados;
		$queryCount .= "\n FROM (SELECT $sqlAtributosInternoTotalizados " . $queryFrom . $filtroSQLPaginacao . ") ALIAS_COUNT";

		//echo $queryCount;

		return $queryCount;
	}

	static function exibeFlagValidacaoConsulta($validaConsulta){
		if(!$validaConsulta){
			$msg = getTextoHTMLDestacado("ATENÇÃO: Flag validação da consulta desativado.");
			//echo $msg;
			throw new excecaoConsultaVazia($msg);
		}
	}

	/**
	 * 
	 * @param filtroManter|filtroConsultar $filtro
	 * @param string $querySelect
	 * @param string $queryFrom
	 * @param boolean $validaConsulta
	 * @param string $complementoUniao
	 * @return void|string|array
	 */
	function consultarFiltro(&$filtro, $querySelect, $queryFrom, $validaConsulta, $complementoUniao=null) {
		//$filtro = new filtroConsultar();
		$retorno = "";
		try{
			$isRetornarApenasQueryCompleta = getAtributoComoBooleano($filtro->isRetornarQueryCompleta);
			/*if($isRetornarApenasQueryCompleta){
				echo "true";
				}else{
				echo "false";
				}*/
			$isHistorico = ("S" == $filtro->cdHistorico);

			/*if(!isUsuarioAdmin()){
			 $limiteGenerico = " LIMIT 100 ";
				}*/

			// flag que diz se pode consultar ou nao
			if($filtro == null){
				throw new excecaoAtributoInvalido("Filtro para consulta inválido. <br>Favor realizar novamente a operação, atualizando os dados e atentando para os passos corretos. 
						Evite o uso do botão 'voltar', posto que algumas informações podem ser perdidas.");
			}
			//varDumpAdmin($filtro);
			$isConsultar = $filtro->isConsultarHTML();					

			//echoo("valida consulta " . $filtro->nmFiltro);
			if ($isConsultar || ! $validaConsulta || $isRetornarApenasQueryCompleta) {
				//echoo("valida consulta " . $filtro->nmFiltro);
				// removeObjetoSessao($filtro->nmFiltro);
					
				$filtroSQL = $filtro->getSQLWhere ( true );
				// echo $filtroSQL. "<br>";
					
				// para os casos em que o filtro possa conter o sql de consulta internamente
				if ($filtro->temQueryPadrao ()) {
					$queryFrom = $filtro->getQueryFromJoin ();
				}

				//para o caso de haver filtro a substituir no join
				if($filtro->temSQLFiltrosASubstituir()){
					$queryFrom = $filtro->getSQLQueryComFiltroSubstituicao($queryFrom, $filtro->getSQLFiltrosASubstituir(), false);
					//echoo("teste");
				}

				// verifica se tem paginacao
				$limite = "";
				if ($filtro->TemPaginacao && !$isRetornarApenasQueryCompleta) {
					// ECHO "TEM PAGINACAO";
					$pagina = $filtro->paginacao->getPaginaAtual ();

					/*$filtroSQLPaginacao = $filtro->getSQLWhere ( false );
					 // echo $filtroSQLPaginacao. "<br>";
					 $queryCount = "SELECT count(*) as " . dbprocesso::$nmCampoCount;
					 $queryCount .= "\n FROM (SELECT 'X' " . $queryFrom . $filtroSQLPaginacao . ") ALIAS_COUNT";*/
					$queryCount = static::getQuerySQLTotalizadores($filtro, $queryFrom);
					//echo $queryCount;

					// guarda o numero total de registros para nao ter que executar a consulta TODOS novamente
					$numTotalRegistros = $filtro->numTotalRegistros = $this->getNumTotalRegistrosQuery ( $queryCount, $filtro );
					$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;					

					// echo $qtdRegistrosPorPag;
					if ($qtdRegistrosPorPag != null && $qtdRegistrosPorPag != constantes::$CD_OPCAO_TODOS) {
						// calcula o número de páginas arredondando o resultado para cima
						$numPaginas = ceil ( $numTotalRegistros / $qtdRegistrosPorPag );
						$filtro->paginacao->setNumTotalPaginas ( $numPaginas );
							
						$inicio = ($qtdRegistrosPorPag * $pagina) - $qtdRegistrosPorPag;
						$limite = " LIMIT $inicio,$qtdRegistrosPorPag";
					}
				}
					
				// aqui eh onde faz realmente a consulta a retornar
				$query = $querySelect . $queryFrom . " $filtroSQL ";
				$query = $query . " $limite";
				$query .= $complementoUniao;
				
				//$filtro = new filtroManter();
				$isConsultarComHistorico = $filtro->isConsultarComHistorico;
				if($isConsultarComHistorico){
					$vohistorico = $filtro->voConsultarComHistorico;
					$colecaoAtributos = $filtro->colecaoAtributosRetornoComHistorico;
					if($vohistorico == null || isColecaoVazia($colecaoAtributos)){
						throw new excecaoGenerica("Para consulta com historico, obrigatório informar a tabela principal e os atributos a retornar.");
					}
					
					$strAtributos = getSQLStringFormatadaColecaoIN($colecaoAtributos);					
										
					//$vohistorico = new voARP();
					$nmtabprincipal = $vohistorico->getNmTabelaStatic(false);
					$nmtabhistorico = $vohistorico->getNmTabelaStatic(true);

					//retira o 'select *' para substituir pelos $colecaoAtributos
					$query = str_replace($querySelect, "SELECT $strAtributos ", $query);					
					$queryhistorico = str_replace($nmtabprincipal, $nmtabhistorico, $query);
					
					$queryfinal = "SELECT DISTINCT * FROM (($query) UNION ALL ($queryhistorico)) TAB_FINAL";
					
					$query = $queryfinal; 
					
				}

				//echo $queryFrom;
					
				// echo $filtroSQL;
				// echo "$queryCount<br>";
				//if(static::$FLAG_PRINTAR_SQL){
				if(SELF::isPrintarSQL()){
					echo "<br> ".$filtro->getNmFiltro()." $query<br>";
				}

				//para o caso de apenas retornar a query completa
				if($isRetornarApenasQueryCompleta){
					$filtro->setSQL_QUERY_COMPLETA($query);
					return;
				}
				
				$scriptTemporario = $filtro->scriptTemporario;
				if(isAtributoValido($scriptTemporario)){
					$query = $scriptTemporario ."\n". $query;
				}
				
				$scriptTemporariofinal = $filtro->scriptTemporarioFinal;
				if(isAtributoValido($scriptTemporariofinal)){
					$query .= "\n". $scriptTemporariofinal;
				}
				
				//echo $query;
				//var_dump($query);
				$retorno = $this->cDb->consultar ( $query );
				$this->incluirFiltroNaSessao($filtro);
					
				$filtro->setConsultaRealizada();
			}else{
				self::exibeFlagValidacaoConsulta($validaConsulta);
			}
		}catch(Exception $ex){
			self::tratarExcecao($ex, $query);
		}
		//$filtro = new filtroManter();
		if($filtro->isFecharConexao()){
		    //varDumpAdmin("fechou conexao id " . $this->cDb->getIdConexao());
			$this->finalizar();
		}
		// echo $filtro->toString();

		return $retorno;
	}

	static function tratarExcecao($ex, $query){
		$msg = $ex->getMessage ();
				
		if(isAtributoValido($ex->msgAdicional)){
			$msg .= $ex->msgAdicional;
		}
		echo $msg .= "\n\n\QUERY: $query";
		$exGen = new excecaoGenerica($msg);
		throw $exGen;
	}

	function consultarFiltroSemPaginacao(&$filtro, $querySelect, $incluirWhereFiltro=true) {
		$retorno = "";
		$validaConsulta = $filtro->isValidarConsulta;
		$isHistorico = ("S" == $filtro->cdHistorico);
		// flag que diz se pode consultar ou nao
		$isConsultar = $filtro->isConsultarHTML();
		//echoo("valida consulta " . $filtro->nmFiltro);
		if ($isConsultar || ! $validaConsulta) {
			$filtroSQL = $filtro->getSQLWhere ( true );
			// echo $filtroSQL. "<br>";
				
			// aqui eh onde faz realmente a consulta a retornar
			//echoo("FILTRO SQL: $filtroSQL");
			$query = $querySelect . " $filtroSQL ";
			//$query = str_replace(constantes::$CD_CAMPO_SEPARADOR_FILTRO, " $filtroSQL ", $querySelect);
				
			if(static::isPrintarSQL()){
				echo "<br> ".$filtro->getNmFiltro()." $query<br>";
			}
				
			//echo $query;
			$retorno = $this->cDb->consultar ( $query );
			$this->incluirFiltroNaSessao($filtro);
			/*if($filtro->isIncluirFiltroNaSessao){
			 //echoo ("incluir $filtro->nmFiltro dbprocesso na sessao");
				$filtro->setNomeFiltroControleSessao();
				putObjetoSessao ( $filtro->nmFiltro, $filtro );
			 }*/
			$filtro->setConsultaRealizada();
		}else{
			static::exibeFlagValidacaoConsulta($validaConsulta);
		}

		return $retorno;
	}


	function getNumTotalRegistrosQuery($query, &$filtro = null) {
		$temTotalizadorValor=false;
		if($filtro != null){
			//$filtro = new filtroManter();
			$temTotalizadorValor = $filtro->temTotalizadoresFiltro();
		}
		$queryCount = $query;
		//echo $queryCount;
		$retorno = $this->cDb->consultar ( $queryCount);
		$numTotalRegistros = 0;

		if ($retorno != "") {
			$registro = $retorno [0];
			$numTotalRegistros =  $registro[dbprocesso::$nmCampoCount];
			if($temTotalizadorValor){
				//echo $queryCount;
				//varDumpAdmin($registro);
				$filtro->setColecaoTotalizadores($registro);
			}
		}
		return $numTotalRegistros;
	}

	// metodo mais simples de inclusao
	// havendo complexidade, cada class implementa o seu
	function incluirSQL($vo) {
		return $this->incluirQueryVO ( $vo );
	}
	function incluir($voEntidade) {
		// ta na classe filha
		$query = $this->incluirSQL ( $voEntidade );
		// echo "<br>".$query."<br>";
		$retorno = $this->cDb->atualizar ( $query, $voEntidade );
		return $voEntidade;
	}
	function incluirVarios($colecaoVOEntidade) {
		$voEntidade = $colecaoVOEntidade[0];
		// ta na classe filha
		$query = $this->incluirQueryVarios($colecaoVOEntidade);
		// echo "<br>".$query."<br>";
		$retorno = $this->cDb->atualizar ( $query, $voEntidade );
		return $voEntidade;
	}
	function incluirQueryVO($voEntidade) {
		//$arrayAtribRemover = $voEntidade->varAtributosARemover;
		$arrayAtribRemover = $voEntidade->varAtributosDBDefault;
		return $this->incluirQuery ( $voEntidade, $arrayAtribRemover );
	}
	function incluirQuery($voEntidade, $arrayAtribRemover) {
		$atributosInsert = $voEntidade->getTodosAtributos ();
		// var_dump ($atributosInsert);
		// echo "<br>";
		// var_dump($arrayAtribRemover);

		$atributosInsert = removeColecaoAtributos ( $atributosInsert, $arrayAtribRemover );
		// var_dump ($atributosInsert);
		// echo "<br>";

		$atributosInsert = getColecaoEntreSeparador ( $atributosInsert, ", " );

        //throw new excecaoAlteracaoEspecificaInvalida($atributosInsert);


		// echo "<br>$atributosInsert";

		$query = " INSERT INTO " . $voEntidade->getNmTabela () . " \n";
		$query .= " (";
		$query .= $atributosInsert;
		$query .= ") ";
		$query .= " \nVALUES(";
		// o metodo abaixo eh implementado para cada classe filha
		$query .= $this->getSQLValuesInsert ( $voEntidade );
		$query .= ")";

		// echo $query;

		return $query;
	}
	function incluirQueryVarios($colecaoVOEntidade) {
		$voEntidade = $colecaoVOEntidade[0];
		$arrayAtribRemover = $voEntidade->varAtributosDBDefault;
		$atributosInsert = $voEntidade->getTodosAtributos ();
		// var_dump ($atributosInsert);
		// echo "<br>";
		// var_dump($arrayAtribRemover);

		$atributosInsert = removeColecaoAtributos ( $atributosInsert, $arrayAtribRemover );
		// var_dump ($atributosInsert);
		// echo "<br>";

		$atributosInsert = getColecaoEntreSeparador ( $atributosInsert, ", " );

		// echo "<br>$atributosInsert";

		$query = " INSERT INTO " . $voEntidade->getNmTabela () . " \n";
		$query .= " (";
		$query .= $atributosInsert;
		$query .= ") ";
		$query .= " \nVALUES ";
		foreach ($colecaoVOEntidade as $voEntidadeTemp){
			$query .= " \n(";
			// o metodo abaixo eh implementado para cada classe filha
			$query .= $this->getSQLValuesInsert ( $voEntidadeTemp );
			$query .= "),";
		}
		$query = removerUltimaString(",", $query);

		throw new excecaoGenerica("ATENCAO A QUERY:<BR>$query");

		// echo $query;

		return $query;
	}
	function validaExclusaoHistorico($voEntidade) {
		// se a operacao com historico foi selecionada da tela
		// quando o vo for incluido na sessao para executar a operacao desejada pelo usuario
		// teremos a identificacao se trata-se de uma operacao com historico ou nao
		// e ela precisa ser garantida aqui
		// $voSessao = new voentidade();
		$voSessao = getObjetoSessao ( $voEntidade->getNmTabela (), true );
		$isOperacaoHistoricoSelecionadaPeloUsuario = $voSessao->isHistorico ();
		$isOperacaoHistoricoARealizar = $voEntidade->isHistorico ();

		if ($isOperacaoHistoricoSelecionadaPeloUsuario && ! $isOperacaoHistoricoARealizar) {
			throw new excecaoGenerica ( "Operação com registro de histórico não pode ser realizada por ausência do SQ Histórico." . $this->getNomeVOEntidade());
		}
	}
	function excluir($voEntidade) {
		
		// Start transaction
		$this->cDb->retiraAutoCommit ();
		try {
			// echo $voEntidade->sqHist;
			$this->validaExclusaoHistorico ( $voEntidade );

			$isExcluirHistorico = $voEntidade->isHistorico ();
			if ($isExcluirHistorico) {
				//echoo("EH HISTORICO");
				// verifica se deve excluir historico direto ou com o desativado
				$retorno = $this->excluirHistoricoEDesativado ( $voEntidade );
			} else {
				//echoo("NAO EH HISTORICO");
				if ($voEntidade->temTabHistorico) {
					//echoo("EXCLUIR HISTORIANDO");
					$retorno = $this->excluirHistoriando ( $voEntidade );
				} else {
					//echoo("EXCLUIR VO PRINCIPAL SEM HISTORIAR");
					$retorno = $this->excluirPrincipal ( $voEntidade );
				}
			}
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}

		return $retorno;
	}
	function excluirVarios($voEntidade, $chaves, $isHistorico=false) {
		//$voEntidade = new voContratoModificacao();
		$nmTabela = $voEntidade->getNmTabelaEntidade ( $isHistorico );

		if(!isAtributoValido($chaves)){
			throw new excecaoAtributoInvalido("Coleção de registros inválida." . $this->getNomeVOEntidade());
		}
		//echo $chaves;
		$array = explode ( constantes::$CD_CAMPO_SEPARADOR_CHAVES, $chaves );
		$sqlConector = ",";
		foreach ($array as $item){
			$voTemp = clone $voEntidade;
			$voTemp->getChavePrimariaVOExplodeParam($item, true);
			$sqlTemp = $voTemp->getValorChaveHTML(",", true);
			$sql .= "($sqlTemp)$sqlConector";
		}
		$sql = removerUltimaString($sqlConector, $sql);

		$query = " DELETE FROM " . $nmTabela . " \n";
		$query .= "\n WHERE (";
		$query .= getSQLStringFormatadaColecaoIN($voEntidade->getAtributosChavePrimaria());
		$query .= ") IN ($sql)";

		//DELETE FROM table WHERE (col1,col2) IN ((1,2),(3,4),(5,6))

		//echo $query;
		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	function desativarOuExcluirPrincipal($voEntidade) {
		// exclui o principal em caso de nao ter historico
		// a desativacao soh eh necessaria quando ha tabelas de relacionamento que impedem a exclusao direta
		if (! $voEntidade->temTabHistorico ()) {
			// exclusao simples
			$query = $this->excluirSQL ( $voEntidade, $isHistorico );
		} else {
			$query = $this->excluirDesativandoSQL ( $voEntidade );
		}
		// echo $query;
		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	function excluirERegularizarSequencialInvalido($voEntidade) {
		$nmTabela = $voEntidade->getNmTabelaEntidade ( false );
		$nmTabelaHist = $voEntidade->getNmTabelaEntidade ( true );
		
		/*$query = " DELETE FROM ";
		$query .= "$nmTabela,$nmTabelaHist";
		$query .= " USING ";
		$query .= " $nmTabela,$nmTabelaHist ";
		$query .= " WHERE ";
		$query .= $voEntidade->getValoresWhereSQLChave ( false );
		$query .= " AND ";
		$query .= $voEntidade->getValoresWhereSQLChaveComOutraTabela ( false,  $nmTabelaHist);*/
		
		$query = " DELETE FROM $nmTabela WHERE ";
		$query .= $voEntidade->getValoresWhereSQLChave ( false );		
		
		//echo $query . "<br>";		
		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	
	function excluirHistoricoEDesativado($voEntidade) {
		if (! temPermissaoParamHistorico ( true )) {
			throw new Exception ( "Usuário não tem permissão para exclusão de histórico." . $voEntidade->toString());
		}

		// sempre exclui o historico em questao
		$query = $this->excluirSQLRegistroHistorico ( $voEntidade );

		// se implementar historico, verifica se exclui o principal tambem
		// o principal pode nao ser excluido se existirem outros historicos

		// echo "entrou temhistorico";
		// se eh o registro de historico, deve verificar se pode excluir o registro desativado na tabela principal
		// so pode excluir o registro principal se eh o ultimo historico e nao ha outro registro ativo
		// (quando tem tabelas relacionadas que nao permitem exclusao direta)
		if ($this->permiteExclusaoPrincipal ( $voEntidade )) {
			// echo "entrou aqui permiteExclusaoPrincipal";
			// exclui o registro desativado na tabela principal
			$query = $this->excluirHistoricoEPrincipalSQL ( $voEntidade );
		}

		// echo $query;
		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	function excluirHistoriando($voEntidade) {
		$this->validaAlteracao ( $voEntidade );
		$this->incluirHistorico ( $voEntidade );
		$this->desativarOuExcluirPrincipal ( $voEntidade );
	}
	function excluirDesativandoSQL($voEntidade) {
		$nmTabela = $voEntidade->getNmTabelaEntidade ( false );

		$query = " UPDATE " . $nmTabela . " \n";
		$query .= " SET " . voentidade::$nmAtrInDesativado . " = 'S' ";
		$query .= ", " . voentidade::$nmAtrDhUltAlteracao . " = now() ";
		$query .= "\n WHERE ";
		// chave primaria
		$query .= $voEntidade->getValoresWhereSQLChave ( $isHistorico );

		// echo $query;
		return $query;
	}
	function excluirSQLRegistroHistorico($voEntidade) {
		return $this->excluirSQL ( $voEntidade, true );
	}
	function excluirSQLRegistroPrincipal($voEntidade) {
		return $this->excluirSQL ( $voEntidade, false );
	}
	function excluirPrincipal($voEntidade) {
		$query = $this->excluirSQLRegistroPrincipal ( $voEntidade );
		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	function excluirHistorico($voEntidade) {
		$query = $this->excluirSQLRegistroHistorico ( $voEntidade );
		$retorno = $this->cDb->atualizar ( $query );
		return $retorno;
	}
	function excluirSQL($voEntidade, $isHistorico) {
		$nmTabela = $voEntidade->getNmTabelaEntidade ( $isHistorico );

		$query = " SELECT * FROM " . $nmTabela . " \n";
		$query .= "\n WHERE ";
		// chave primaria
		$query .= $voEntidade->getValoresWhereSQLChave ( $isHistorico );

		$retorno = $this->cDb->consultar( $query );
		if(isColecaoVazia($retorno)){
			throw new excecaoChaveRegistroInexistente("Registro inexistente para exclusão." . $this->getNomeVOEntidade());
		}
		if(sizeof($retorno) > 1){
			throw new excecaoMaisDeUmRegistroRetornado("Mais de um registro a ser excluído. Contate o Suporte." . $this->getNomeVOEntidade());
		}

		$query = " DELETE FROM " . $nmTabela . " \n";
		$query .= "\n WHERE ";
		// chave primaria
		$query .= $voEntidade->getValoresWhereSQLChave ( $isHistorico );

		// echo $query . "<br>";
		return $query;
	}
	function excluirHistoricoEPrincipalSQL($voEntidade) {
		$nmTabela = $voEntidade->getNmTabelaEntidade ( false );
		$nmTabelaHist = $voEntidade->getNmTabelaEntidade ( true );

		$query = " DELETE FROM ";
		$query .= "$nmTabela,$nmTabelaHist";
		$query .= " USING ";
		$query .= " $nmTabela,$nmTabelaHist ";
		$query .= " WHERE ";
		$query .= $voEntidade->getValoresWhereSQLChave ( false );
		// so permite excluir o registro desativado
		$query .= " AND $nmTabela." . voentidade::$nmAtrInDesativado . " = '" . constantes::$CD_SIM . "'";
		$query .= " AND ";				
		$query .= $voEntidade->getValoresWhereSQLChave ( true );
		
		//echo $query . "<br>";
		return $query;
	}

	/**
	 * $pArrayColunasAlternativas traz as colunas desejadas chaveadas com seus valores no formato array (coluna => valor)
	 * somente quando desejado um sq que difere da chave primaria
	 * @param STRING $nmColunaSq
	 * @param STRING $voEntidade
	 * @param STRING $isHistorico
	 * @param STRING $pArrayColunasAlternativas
	 * @return string
	 */
	function getSQLSequencialPorTabela($nmColunaSq, $voEntidade, $isHistorico, $pArrayColunasAlternativas = null, $sqlTabelaTemporaria=null) {
		$nmTabela = $voEntidade->getNmTabelaEntidade ( $isHistorico );

		if($sqlTabelaTemporaria != null){
			$nmTabela = $sqlTabelaTemporaria;
		}

		//$voEntidade = new voentidade();
		if(!$isHistorico && $voEntidade->temTabHistorico){			
			$atributoDesativado = " AND " . voentidade::$nmAtrInDesativado . "= 'N'";
		}

		if($pArrayColunasAlternativas == null){
			//vai pelos valores normais do voentidade
			$arrayAtribRemover = array (
					$nmColunaSq
			);
			$arrayColunasChaveSemSq = removeColecaoAtributos ( $voEntidade->getAtributosChavePrimaria (), $arrayAtribRemover );
			$valoresTemp = $voEntidade->getValoresWhereSQLChaveLogicaSemSQ ( $isHistorico );
		}else{
			//vai pelas colunas alternativas, considerando apenas as colunas passadas como parametro
			//o array tem que ser MULTIDIMENSIONAL, incluindo os valores WHERE, para ter a certeza de pegar o sequencial referente ao objeto/CHAVE desejado
			$arrayColunasChaveSemSq = array_keys($pArrayColunasAlternativas);
			$conector = "AND ";
			foreach ($pArrayColunasAlternativas as $coluna => $valor){
				$valoresTemp .= "$coluna = $valor $conector";
			}
			$valoresTemp = removerUltimaString($conector, $valoresTemp);
		}

		$query = " SELECT MAX($nmColunaSq) AS $nmColunaSq FROM $nmTabela ";
		$query .= " WHERE ";
		$query .= $valoresTemp . $atributoDesativado;
		$query .= "\n GROUP BY " . getSQLStringFormatadaColecaoIN ( $arrayColunasChaveSemSq, false );
		
		//varDumpAdmin("$query");

		return $query;
	}
	function getProximoSequencial($nmColuna, $voEntidade) {
		$query = " SELECT MAX(" . $nmColuna . ")+1 AS " . $nmColuna . " FROM " . $voEntidade->getNmTabela () . " ";
		// echo $query;
		$registro = $this->consultarEntidade ( $query, false );

		$retorno = $registro [0] [$nmColuna];

		if ($retorno == null) {
			$retorno = 1;
		}

		return $retorno;
	}

	/**
	 * $pArrayColunasAlternativas serve para trazer o prox sq de qualquer combinacao de colunas diferentes da chave primaria
	 * @param STRING $nmColunaSq
	 * @param STRING $voEntidade
	 * @param STRING $pArrayColunasAlternativas
	 * @return number|string
	 */
	function getProximoSequencialChaveComposta($nmColunaSq, $voEntidade, $pArrayColunasAlternativas=null) {
		// nao eh mais necessario consultar tambem na tabela historico
		// a consulta no historico existia para os casos de relacionamento, quando a exclusao do registro principal causava a perda dos relacionamentos
		// isto porque a implementacao do desativado obriga a existencia de um registro na tabela principal
		// se nao houver, eh porque o registro desativado tambem foi excluido, e o seu numero pode ser reutilizado

		// porem, nao ha problemas em deixar como esta, apenas por mais seguranca
		$query = " SELECT COALESCE(MAX(" . $nmColunaSq . "),0)+1 AS " . $nmColunaSq . " FROM ";
		$query .= "(";
		$query .= $this->getSQLSequencialPorTabela ( $nmColunaSq, $voEntidade, false, $pArrayColunasAlternativas);
		if ($voEntidade->temTabHistorico ()) {
			$query .= " UNION ";
			$query .= $this->getSQLSequencialPorTabela ( $nmColunaSq, $voEntidade, true, $pArrayColunasAlternativas );
		}
		//$query .= " WHERE $nmColunaSq <> " . constantes::$SQ_TERMO_URGENTE_A_VERIFICAR;
		
		$query .= ") TAB_SQ";
		//
		//varDumpAdmin($query);
		$registro = $this->consultarEntidade ( $query, false );

		if ($registro != ""){
			$retorno = $registro [0] [$nmColunaSq];
		}else{
			$retorno = 1;
		}					
		// echo $retorno;
		return $retorno;
	}

	/**
	 * retorna o maior SQ dentro de um universo de VOs semelhantes com os dados preenchidos no VO
	 * @param STRING $arrayConfiguracaoVOs
	 * @return number|string
	 * NUNCA TESTADA
	 */
	function getProximoSequencialMultiplosVOs($arrayConfiguracaoVOs) {
		$maiorSq = 1;
		foreach ($arrayConfiguracaoVOs as $arrayVO){
			$nmColunaSq = $arrayVO[0];
			$voEntidade = $arrayVO[1];
			$pArrayColunasAlternativas = $arrayVO[2];
				
			$sqTemp = $this->getProximoSequencialChaveComposta($nmColunaSq, $voEntidade, $pArrayColunasAlternativas);
			if($sqTemp > $maiorSq){
				$maiorSq = $sqTemp;
			}
		}

		return $maiorSq;
	}

	function existeRegistroVigente($vo) {
		$retorno = true;
		// verifica se existe outro registro vigente (que nao seja historico - obvio) com a mesma chave
		try {
			$this->consultarPorChave ( $vo, false );
		} catch ( excecaoChaveRegistroInexistente $ex ) {
			$retorno = false;
		}
		return $retorno;
	}
	/**
	 * retorna a situacao dos registros historicos
	 * traz a quantidade de registro historico existente pra uma chave
	 * se o vo implementar a desativacao, trara sempre a quantidade de historicos + 1 (+ o registro desativado na tabela principal)
	 * se nao implementar, traz apenas a quantidade de historicos pra certa chave
	 */
	function permiteExclusaoPrincipal($vo) {
		$nmTabela = $vo->getNmTabelaEntidade ( false );
		$nmTabelaHistorico = $vo->getNmTabelaEntidade ( true );
		$arrayColunasRetornadas = $vo->getAtributosChavePrimaria ();

		$querySelect .= "SELECT ";
		$querySelect .= getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadas, false );
		$querySelect .= ", null  AS " . voentidade::$nmAtrSqHist;
		$querySelect .= ", 1  AS " . voentidade::$nmAtrTemDesativado;
		$querySelect .= " FROM " . $nmTabela;
		$querySelect .= " WHERE ";
		$querySelect .= $vo->getValoresWhereSQLChave ( false );
		$querySelect .= " AND $nmTabela." . voentidade::$nmAtrInDesativado . " = '" . constantes::$CD_SIM . "'";

		// acrescenta o atributo de historico pra trazer no union
		$arrayColunasRetornadas [] = voentidade::$nmAtrSqHist;

		$querySelect .= "\n\n UNION \n\n SELECT ";
		$querySelect .= getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadas, false );
		$querySelect .= ", 0  AS " . voentidade::$nmAtrTemDesativado;
		$querySelect .= " FROM " . $nmTabelaHistorico;
		$querySelect .= " WHERE ";
		$querySelect .= $vo->getValoresWhereSQLChaveSemNomeTabela ( false );

		// echo "<br>" . $querySelect;
		$temDesativado = false;
		try {
			$colecao = $this->consultarEntidadeComValidacao ( $querySelect, false, true );
				
			foreach ( $colecao as $registro ) {
				if ($registro [voentidade::$nmAtrTemDesativado] == 1) {
					$temDesativado = true;
					break;
				}
			}
			$countColecao = count ( $colecao );
		} catch ( excecaoConsultaVazia $ex ) {
			// throw new excecaoGenerica ( "Erro ao excluir histórico. Inexiste histórico a ser excluído." );
			$countColecao = 0;
		}
		// se consulta vazia levanta excecao

		// se a qtd de registro for igual a 2, eh o proprio registro consultado, temos o registro de historico + o registro desativado
		// eh essa situacao que permite a exclusao do principal quando a desativacao eh implementada
		$retorno = ($vo->isHistorico () && $countColecao == 2 && $temDesativado);

		// echo "<br> valor retorno booleano:". $retorno;
		return $retorno;
	}

	// ---------------------------------
	function limpaResultado() {
		$this->cDb->limpaResultado ();
	}
	Function finalizar() {
		$this->cDb->fecharConexao ();
	}

	/**
	 * FUNCOES MANIPULACAO
	 * pega na bibliotecaSQL
	 */
	function getValorAtributo($param, $nmMetodo) {
		$retorno = "";
		if ($param == constantes::$CD_CAMPO_NULO) {
			$retorno = "null";
		} else {
			// pega o metodo na bibliotecaSQL.php
			$retorno = $nmMetodo ( $param );
		}

		return $retorno;
	}
	function getVarComoString($param) {
		// return getVarComoString ( $param );
		return $this->getValorAtributo ( $param, "getVarComoString" );
	}
	function getVarComoNumero($param) {
		// return getVarComoNumero ( $param );
		return $this->getValorAtributo ( $param, "getVarComoNumero" );
	}
	function getVarComoData($param) {
		// return getVarComoData ( $param );
		return $this->getValorAtributo ( $param, "getVarComoData" );
	}
	function getVarComoDecimal($param) {
		// return getDecimalSQL ( $param );
		return $this->getValorAtributo ( $param, "getDecimalSQL" );
	}
	
	function getVarComoDataHoraMinuto($dataBrasileira) {
	    $retorno = $this->getDataHoraSQL($dataBrasileira);
	    return "'$retorno'";	    
	}
	function getDataHoraSQL($dataBrasileira) {
	    if (empty($dataBrasileira)) {
	        return null;
	    }	    
	    // Cria o objeto DateTime especificando o formato de entrada exato
	    $dataHora = DateTime::createFromFormat('d/m/Y H:i', $dataBrasileira);	    
	    // Se a string for inválida, retorna falso
	    if (!$dataHora) {
	        throw new excecaoAtributoInvalido("Formato data hora inválido '$dataBrasileira' ");
	    }
	    // Retorna no formato padrão do MySQL (adicionando os segundos como 00)
	    return $dataHora->format('Y-m-d H:i:00');
	}

	/**
	 *
	 * @deprecated
	 *
	 * @param STRING $param
	 * @return string
	 */
	function getDataSQL($param) {
		return getVarComoDataSQL ( $param );
	}

	/**
	 *
	 * @deprecated
	 *
	 * @param STRING $param
	 * @return string|mixed
	 */
	function getDecimalSQL($param) {
		return $this->getVarComoDecimal ( $param );
	}

	static function isPrintarSQL(){
		$printarFilho = static::$FLAG_PRINTAR_SQL;
		$printarPAI = self::$FLAG_PRINTAR_SQL;

		$retorno = isUsuarioExcelentissimo() && ($printarPAI || $printarFilho);
		return $retorno;
	}

	static function printarSQL($query, $nmFiltro=null){
		if(static::isPrintarSQL()){
			echo "<br> $nmFiltro $query<br>";
		}
	}

	/**
	 * a entrada deve ter o formato $valor_atributo_entidade => descricao do atributo
	 * @param STRING $array
	 * @throws excecaoAtributoObrigatorio
	 * @throws excecaoGenerica
	 */
	static function validarDadosEntidadeArray($array) {
		return voentidade::validarDadosEntidadeArray($array);
	}

	/**
	 * funcao que serve para alterar outro VO a depender dos valores inseridos na tela
	 * @param STRING $vo
	 * @param STRING $pArrayNmAtributos
	 * @return void|STRING
	 * @deprecated
	 */
	function setVOEntidadeAAlterar($vo, $pArrayNmAtributos, $permiteNulo = false){
		if($vo == null){
			throw new excecaoGenerica("Entidade nula não permitida para alteração encadeada." . $this->getNomeVOEntidade());
		}
		if($pArrayNmAtributos == null){
			return;
		}
		$msgComplementar = $vo->getMsgComplementarRetornoTela();
		//$vo= new voMensageria();
		//$votemp = clone $vo;
		//var_dump($votemp);

		$dbVO = $vo->dbprocesso;
		$votemp = $dbVO->consultarPorChaveVO($vo);

		//echoo("teste2");
		$i=0;
		foreach ($pArrayNmAtributos as $nmAtributo => $vlAtributo){
			$validador = (isAtributoValido($vlAtributo) || $permiteNulo) &&
			$votemp->setAtributoTelaSeAlterado($vo, $nmAtributo, $vlAtributo);
				
			if($validador){
				$i++;
				$temAlteracao = true;
				$conectorTemp = "<br>$i. ";
				$atributos = $atributos . $conectorTemp . $nmAtributo . ";";
			}
		}

		//so retorna VO nao nulo se as condicoes abaixo forem satisfeitas, permitindo a alteracao do VODEMANDAPAI
		if($temAlteracao){
			//throw new excecaoGenerica("Repetir operacao e comentar essa excecao TESTE! FUNCIONA A ALTERACAO DO 'SERA PRORROGADO'!!");
			$dbVO->cDb = $this->cDb;
			$dbVO->alterar($votemp);
			//$atributos = removerUltimaString(",", $atributos);
			$msgComplementar .= "<br>" . "Atributo(s) ENTIDADE '". $vo->getTituloJSP()."' alterado(s):" . $atributos;
			
			$votemp->setMsgComplementarRetornoTela($msgComplementar);

			return $votemp;
		}
	}
	
	static function getTabelaTemporariaRegistroMaximo($atributoSq, $nmTabelaPrincipal, $voEntidade, $arrayAtributosJoin, $queryAdicionalWhereInterno = null, $strFiltroAdicional = null, $NM_TAB_MSG_ALTERNATIVO = NULL){
		$nmTabelaEntidade = $voEntidade->getNmTabela();
		$groupbyinterno = implode(",", $arrayAtributosJoin);
		/*varDumpAdmin($arrayAtributosRetornados);
		 varDumpAdmin($arrayAtributosJoin);*/
		$nmTabRegistroMaximoJoin = $nmTabelaEntidade . "_MAX";

		$queryJoin .= " (SELECT " . $groupbyinterno;
		$queryJoin .= ", MAX( $atributoSq ) AS $atributoSq ";
		$queryJoin .= " FROM $nmTabelaEntidade $queryAdicionalWhereInterno $strFiltroAdicional GROUP BY $groupbyinterno ";
		$queryJoin .= "\n) " . $nmTabRegistroMaximoJoin;
			
		$atributo = $arrayAtributosJoin[0];
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaPrincipal.$atributo=$nmTabRegistroMaximoJoin.$atributo";

		$tam = sizeof($arrayAtributosJoin);
		//varDumpAdmin($tam);
		if($tam>1){
			$conector .= "\n AND ";
			for($i=1;$i<$tam;$i++){
				$atributo = $arrayAtributosJoin[$i];
				$queryJoin .= "$conector $nmTabelaPrincipal.$atributo=$nmTabRegistroMaximoJoin.$atributo";
			}
				
		}

		$temNMTabAlternativo = isAtributoValido($NM_TAB_MSG_ALTERNATIVO);
		$nmTabAtributoEntidade  = $nmTabelaEntidade;
		if($temNMTabAlternativo){
		    $nmTabAtributoEntidade = $NM_TAB_MSG_ALTERNATIVO;
		    $NM_TAB_MSG_ALTERNATIVO = " $NM_TAB_MSG_ALTERNATIVO ";		    
		}
		
		$arrayAtributoChave = $voEntidade->getAtributosChavePrimaria();
		$queryJoin .= "\n LEFT JOIN $nmTabelaEntidade" . $NM_TAB_MSG_ALTERNATIVO;
		$atributo = $arrayAtributoChave[0];
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabAtributoEntidade.$atributo=$nmTabRegistroMaximoJoin.$atributo";

		$tam = sizeof($arrayAtributoChave);
		//varDumpAdmin($tam);
		if($tam>1){
			$conector .= "\n AND ";
			for($i=1;$i<$tam;$i++){
				$atributo = $arrayAtributoChave[$i];
				$queryJoin .= "$conector $nmTabelaEntidade.$atributo=$nmTabRegistroMaximoJoin.$atributo";
			}

		}

		return $queryJoin;
	}

	function getNomeVOEntidade(){
		$nmClassVO = get_class($this);
		$nmClassVO = str_replace("db", "vo", $nmClassVO);
		try{
			$voTemp = new $nmClassVO();
			//$voTemp = new vocontrato();
			$retorno = $voTemp->getTituloJSP();
		}catch(Exception $ex){
			$retorno = "Entidade 'VO' não encontrada: ". get_class($this);
		}
		return $retorno;
	}

	/**
	 * 
	 * @param string $param
	 * @deprecated usar converterExcelParaDecimal
	 * @return string|number
	 */
	function getDecimalLinhaImportacaoExcel($param) {
		$retorno = "null";
		$valor = str_replace ( ".", "", "$param" );
		$valor = str_replace ( ",", "", "$valor" );
		$valor = str_replace ( " ", "", "$valor" );
		$valor = str_replace ( "-", "", "$valor" );
		$valor = str_replace ( "R", "", "$valor" );
		$valor = str_replace ( "$", "", "$valor" );

		// echo "<br>decimal apos conversao:" . $valor;
		if (is_numeric( $valor )) {
			$retorno = getMoedaMascaraImportacao ( $param );
			// echo "Ã NÃÂMERO! <BR>";
		}
		else{
			echoo("'$valor' NAO EH NUMERO!");
		}

		return $retorno;
	}

	function getDecimalLinhaImportacao($param) {
		$retorno = "null";
		$valor = str_replace ( ",", "", "$param" );
		$valor = str_replace ( " ", "", "$valor" );
		$valor = str_replace ( "-", "", "$valor" );

		// echo "<br>decimal apos conversao:" . $valor;
		if (isNumero ( $valor )) {
			$retorno = getMoedaMascaraImportacao ( $param );
			// echo "Ã NÃÂMERO! <BR>";
		}
		// else
		// echo "NÃÂO ÃÂ NÃÂMERO! <BR>";

		return $retorno;
	}
	
	/**
	 * FALTA TERMINAAAAAAAAAAAAAAAARR AINDA NAO USADO
	 * @param STRING $voentidade
	 * @param STRING $listaAtributosJoin
	 * @param STRING $nmTabEntidadeAlternativa
	 * @return string
	 */
	static function getQueryJoinTabelaHistorico($voentidade, $listaAtributosJoin, $nmTabEntidadeAlternativa=null){
		$voentidade = new vocontrato();
		//falta terminar
		
		if(!isAtributoValido($nmTabEntidadeAlternativa)){
			$nmTabEntidadeAlternativa = $voentidade->getNmTabela();
		}
		
		$nmTabHistorico = $voentidade->getNmTabelaHistorico(); 
		$retorno .= " LEFT JOIN $nmTabHistorico ";
		
		$conector = " ON ";
		$tam = sizeof($listaAtributosJoin);

		for($i=0;$tam;$i++){
			if($i>0){
				$conector = " AND ";
			}
			$nmAtributo = $listaAtributosJoin[$i];
			$retorno .= " $conector $nmTabEntidadeAlternativa.$nmAtributo = $nmTabHistorico.$nmAtributo ";				
		}
		
		return $retorno;
	}
	
	static function getQueryJoinDadosEntidadeAtual($voentidade, $nmTabEntidadeATUAL, $nmAtributoSQEntidade, $joinTabs, $arrayAtributosAgrupar=null, $queryAdicionalWhereInterno=null, $mantendoFiltroGeral = true){		
		$nmTabelaPrincipal = $voentidade::getNmTabela();
		$nmTabEntidadeMAXSq = $nmTabelaPrincipal . "_MAX_SQ";
	
		$campo_subst = constantes::$CD_CAMPO_SUBSTITUICAO;
	
		if($queryAdicionalWhereInterno != null){
			if(!$mantendoFiltroGeral ){
				$campo_subst = " WHERE ";
			}else{
				//acrescenta o query adicional e mantem o campo substituicao pra substituir o filtro interno, quando necessario
				//o query externo ja terah o WHERE
				$queryAdicionalWhereInterno = " AND $queryAdicionalWhereInterno ";
			}
	
		}
	
		$queryAdicionalWhereInterno = $campo_subst . " " . $queryAdicionalWhereInterno;
	
		$nmTabContratoInterna = $nmTabelaPrincipal;
		$arrayAtributosChavePrimaria = $voentidade->getAtributosChavePrimaria() ;
		if($arrayAtributosAgrupar == null){
			//$voentidade = new vocontrato();
			$arrayAtributosAgrupar = $voentidade->getAtributosChavePrimaria() ;
		}
		
		$arrayatrib = incluiNomeTabelaAtributoArray($arrayAtributosAgrupar, $nmTabContratoInterna);
		//$groupbyinterno = $nmTabContratoInterna . "." . vocontrato::$nmAtrAnoContrato . "," . $nmTabContratoInterna . "." . vocontrato::$nmAtrCdContrato . "," . $nmTabContratoInterna . "." . vocontrato::$nmAtrTipoContrato;
		$groupbyinterno = getStringDoArrayComSeparador($arrayatrib, ",");		
	
		$queryJoin .= " $joinTabs (SELECT " . $groupbyinterno;
		$queryJoin .= ", MAX($nmAtributoSQEntidade) AS $nmAtributoSQEntidade";
		$queryJoin .= " FROM $nmTabContratoInterna $queryAdicionalWhereInterno $strFiltroAdicional GROUP BY " . $groupbyinterno;
		$queryJoin .= "\n) " . $nmTabEntidadeMAXSq;
		
		$conector = "ON";
		for($i=0; $i < sizeof($arrayAtributosChavePrimaria);$i++){
			$chave = $arrayAtributosChavePrimaria[$i];
			if($i!=0){
				$conector = "AND";
			}
			
			$joinChaves .= "\n $conector ";
			$joinChaves .= "\n$nmTabelaPrincipal.$chave = $nmTabEntidadeMAXSq.$chave";			
		}
		$queryJoin .= $joinChaves;
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaPrincipal $nmTabEntidadeATUAL";
		$joinChaves = str_replace($nmTabelaPrincipal, $nmTabEntidadeATUAL, $joinChaves);
		$queryJoin .= $joinChaves;		
	
		return $queryJoin;
	}
	
	/**
	 * funcao que altera atributos selecionados
	 * sem passar por processo de validacao da alteracao normal da entidade
	 * @param STRING $voEntidade
	 * @param string $pComControleTransacao
	 * @param STRING $arrayAtributosEspecificosCdValor
	 * @return STRING|string
	 *  
	 * EXEMPLO:	$arrayAtributosEspecificosCdValor[voContratoInfo::$nmAtrInSeraProrrogado] = "inSeraProrrogado";
  				$arrayAtributosEspecificosCdValor[voContratoInfo::$nmAtrSEIContratoSubstituto] = "SEIContratoSubstituto";
	 */
	function alterarEspecifico($voEntidade, &$arrayAtributosEspecificosCdValor, $pComControleTransacao=true, $levantarExcecao = true, $retornarVOAtualizado = false) {
		$temTabHistorico = $voEntidade->temTabHistorico;
		if (! $temTabHistorico){
			$retorno = $this->alterarPorCima ( $voEntidade, $arrayAtributosEspecificosCdValor, $levantarExcecao, $retornarVOAtualizado); 
		}else{
			$retorno = $this->alterarHistoriando ( $voEntidade, $pComControleTransacao, $arrayAtributosEspecificosCdValor, $levantarExcecao, $retornarVOAtualizado);
		} 
		return $retorno;
	}

	function alterar($voEntidade) {
		return $this->alterarComTransacao($voEntidade, true);
	}
	
	function alterarComTransacao($voEntidade, $pComControleTransacao=true, &$arrayAtributosEspecificosCdValor = null) {
		$temTabHistorico = $voEntidade->temTabHistorico;
		if (! $temTabHistorico){			
			$retorno = $this->alterarPorCima ( $voEntidade, $arrayAtributosEspecificosCdValor);
		}else{			
			$retorno = $this->alterarHistoriando ( $voEntidade, $pComControleTransacao, $arrayAtributosEspecificosCdValor);
		}	
		return $retorno;
	}
	
	/**
	 * $arrayAtributosEspecificosCdValor serve para alterar somente os valores indicados no formal nmatributosql => valorsql
	 * @param STRING $voEntidade
	 * @param STRING $arrayAtributosEspecificosCdValor
	 * @return STRING
	 */
	function alterarPorCima(&$voEntidade, &$arrayAtributosEspecificosCdValor=null, $levantarExcecao = true, $retornarVOAtualizado = false) {
		//so valida a alteracao (para evitar alteracoes simultaneas) se o voentidade permitir alteracao (tiverdhultimaalteracao)
		try{
			if($voEntidade->varAtributosARemover != null && !in_array(voentidade::$nmAtrDhUltAlteracao, $voEntidade->varAtributosARemover)){
				$this->validaAlteracao ( $voEntidade );
			}
		}catch(excecaoGenerica $ex){
			if($levantarExcecao){
				throw $ex;
			}			
		}
		//throw new excecaoAtributoInvalido(varDumpAdmin($arrayAtributosEspecificosCdValor));
		$query = $this->alterarSQL ( $voEntidade, $arrayAtributosEspecificosCdValor);
		$retorno = $this->cDb->atualizar ( $query );
				
		if($retorno && $retornarVOAtualizado){
			try{
				$voEntidade = $this->consultarPorChaveVO($voEntidade, false, $levantarExcecao);
			}catch(Exception $ex){
				if($levantarExcecao){
					throw $ex;
				}
			}			
		}
		
		//echo $query;
		return $voEntidade;
	}
	
	/**
	 * $arrayAtributosEspecificosCdValor ja deve vir preenchido com o valor correto a ser inserido no banco
	 * @param STRING $voEntidade
	 * @param string $pComControleTransacao
	 * @param STRING $arrayAtributosEspecificosCdValor
	 * @throws Exception
	 * @return string
	 */
	function alterarHistoriando($voEntidade, $pComControleTransacao=true, &$arrayAtributosEspecificosCdValor=null, $levantarExcecao = true, $retornarVOAtualizado = false) {
		// Start transaction
		if($pComControleTransacao){
			$this->cDb->retiraAutoCommit ();
		}		
		try {
			try{
				$this->validaAlteracao ( $voEntidade );				
			}catch(excecaoGenerica $ex){
				if($levantarExcecao){
					throw $ex;
				}
			}				
			
			$this->incluirHistorico ( $voEntidade );			
	
			// altera o registro sendo este o mais vigente			
			$this->alterarPorCima ( $voEntidade, $arrayAtributosEspecificosCdValor, $levantarExcecao, $retornarVOAtualizado);
			
			// End transaction
			if($pComControleTransacao){
				$this->cDb->commit ();
			}
			//echo "HISTORIOU";
		} catch ( Exception $e ) {
			if($pComControleTransacao){
				$this->cDb->rollback ();
			}
			throw $e;
		}
	
		return $voEntidade;
	}
	
	function alterarSQL(&$voEntidade, &$arrayAtributosEspecificosCdValor =null, $atributosEspecificos=null) {		
		$query = " UPDATE " . $voEntidade->getNmTabela () . " \n";
		$query .= " SET ";
		if($arrayAtributosEspecificosCdValor != null){
			$query .= "\n " . static::getSqlUpdateEspecifico($voEntidade, $arrayAtributosEspecificosCdValor);
		}else if(isAtributoValido($atributosEspecificos)){
			$query .= "\n $atributosEspecificos";
		}else{
			$query .= "\n " . $this->getSQLValuesUpdate ( $voEntidade );
		}
		$query .= "\n WHERE ";
		// chave primaria
		// $query.= vogestorpessoa::$nmAtrSqContrato . " = " . $voContrato->sq;	
		$query .= $voEntidade->getValoresWhereSQLChave ( false );	
		
		//echooAdmin($voEntidade->getNmTabela () . ": $query");
	
		return $query;
	}
	
	static function validarArrayAtributosEspecificos($arrayIdNmAtributoBiDimensional){
		//varDumpAdmin($arrayIdNmAtributoBiDimensional);
		if(isColecaoVazia($arrayIdNmAtributoBiDimensional)){	
			throw new excecaoAlteracaoEspecificaInvalida("Colecao vazia para alteracao especifica do registro ".$msgDados.".");
		}else{
			foreach ($arrayIdNmAtributoBiDimensional as $nmatributo => $array){
				//isso pq se array for nulo, nao ha o que alterar
				if(!is_array($array)){
					throw new excecaoAlteracaoEspecificaInvalida("Colecao de atributos para alteração específica deve conter um ID e um Array(NomeAtributo => TipoDadoSQLAtributo).");
				}
				
				$tpdado = $array[1];
				if(!in_array($tpdado, dominioTpDadosSQL::getColecaoSimplesChaves())){
					throw new excecaoAlteracaoEspecificaInvalida("Tipo de dados SQL '$tpdado' inexistente.");
				}
			}
		}
	}
	
	/**
	 * @param STRING $voEntidade
	 * @param STRING $arrayIdNmAtributoBiDimensional
	 * @throws excecaoGenerica
	 * @return string
	 */
	function atualizarVOParaAlterar($voEntidade, &$arrayIdNmAtributoBiDimensional) {
		try{
			static::validarArrayAtributosEspecificos($arrayIdNmAtributoBiDimensional);
			
			$vobase = clone $voEntidade;
			$vobase = $this->consultarPorChaveVO($vobase);
			
			//atualiza pelos dados a alterar que vieram da tela
			foreach ($arrayIdNmAtributoBiDimensional as $idatributo => $arrayNomeValorAtributo){
				$nmatributo = $arrayNomeValorAtributo[0];
				$valoratributo = $arrayNomeValorAtributo[1];
					
				$vlbase = $vobase->$nmatributo;
				$vlnovo = $voEntidade->$nmatributo;
				if($vlbase != $vlnovo){
					//atualiza o vobase com os novos valores
					$vobase->$nmatributo = $vlnovo;
				}else{
					$arrayIdNmAtributoBiDimensional[$idatributo] = null;
					$msg .= "Setando null '$idatributo'<br>";
				}
				$msg .= "$nmatributo BASE:$vlbase e NOVO:$vlnovo<br>";
			}
			
			//throw new excecaoGenerica("ATENCAO AO TESTE. NAO EH ERRO!! Verifique se os atributos estao com os valores corretos: <br>$msg .");
					
		}catch(excecaoAlteracaoEspecificaInvalida $ex){
			$vobase = null;
		}	
		
		return $vobase;
	}	

	/**
	 * funcao que gera sql para alterar somente os atributos indicados no array
	 * TUDO PARA EVITAR A RE-CONVERSAO DOS DADOS QUE FORAM CONVERTIDOS PARA A TELA como por ex o formato das datas
	 * @param STRING $vo
	 * @throws Exception
	 * @throws excecaoGenerica
	 * @return STRING
	 * 
	 * FUNCAO ALTERADA PARA NAO DEPENDER DO NOME DO ATRIBUTO DO VOENTIDADE, considerando que o valor do atributo deve vir no formato ja da base
	 * ja que ha novo script de update por aqui
	 */
	function getSqlUpdateEspecifico(&$voEntidade, &$arrayIdNmAtributoBiDimensional) {
		static::validarArrayAtributosEspecificos($arrayIdNmAtributoBiDimensional);
		
		//try{						
			//o voEntidade ja chega atualizado com os novos valores, mas evita chamar o update geral, pra chamar apenas dos atributos especificos		
			$sqlconector = "";
			$vobase = $voEntidade->dbprocesso->consultarPorChaveVO(clone $voEntidade);
						
			//varDumpAdmin($vobase);
			//throw new excecaoAtributoInvalido("teste");
			//varDumpAdmin($arrayIdNmAtributoBiDimensional);
			foreach ($arrayIdNmAtributoBiDimensional as $idatributo => $arrayNomeValorAtributo){
				$nmatributo = $arrayNomeValorAtributo[0];
				$tpDadoSQL = $arrayNomeValorAtributo[1];
				//pega se passado por parametro no array
				$valor = $arrayNomeValorAtributo[2];
				
				if(!isAtributoValido($valor)){
				    $valor = $voEntidade->$nmatributo;
				}
					
				$vlbase = $vobase->$nmatributo;
				$vlalterar = $valor;
				$vlalterar = dominioTpDadosSQL::getFuncaoSQLFormatadoAlteracaoEspecifica($vlalterar, $tpDadoSQL);
				
				$isAlterar =  $vlbase != $vlalterar;
				
				//throw new excecaoAtributoInvalido("$vlbase != $vlalterar");
				
				if($isAlterar){
				    $valoratributo = $valor;
					
					if(is_null($valoratributo)){
						$valoratributo = "null";
					}else{
						$nmFuncao = dominioTpDadosSQL::getFuncaoSQL($tpDadoSQL);
						$valoratributo = $nmFuncao($valoratributo);
					}			
					//altera na base se de fato houve alteracao solicitada
					$retorno .= $sqlconector . " $idatributo=$valoratributo ";
					$sqlconector = ",";
					$existeAtributoAAlterar = true;
					
					$dsMSGRetorno .= "Atributo alterado: '$nmatributo' Valor: '$valor'<br>";
				}else{
					//retira do array posto que nao havera alteracao
					$arrayIdNmAtributoBiDimensional[$idatributo] = null;
				}
			}
			
			$retorno = $retorno . $voEntidade->getSQLValuesEntidadeUpdate ();
				
		/*}catch(excecaoAlteracaoEspecificaInvalida $ex){
			$existeAtributoAAlterar = false;
		}*/
		
		//echooAdmin("NOVO TESTE:parametro passado com o '&' => ATENCAO: informar o conteúdo dessa tela ao Excelentissimo: ". $retorno);
		//varDumpAdmin($arrayIdNmAtributoBiDimensional);
		
		if(!$existeAtributoAAlterar){
			//$voEntidade = new voMensageria();
			throw new excecaoAlteracaoEspecificaSemDadosAlterar("Inexiste atributo a alterar '" . $voEntidade::getTituloJSP() . "'.");		
		}
		
		//$voEntidade = new voDemanda();
		$voEntidade->acrescentarMsgComplementarRetornoTela($dsMSGRetorno);
		
		return $retorno;
	}
	
	/**
	 * 
	 * @param voentidade $voentidade
	 * @param array $pArrayNmAtributos
	 * @param string $pComControleTransacao
	 * @throws excecaoGenerica
	 * @return NULL|STRING
	 * 
	 * EXEMPLO:	
	                    com 2 parametros
 						$pArrayNmAtributos[voDemanda::$nmAtrPrioridade] = array("prioridade", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
						$pArrayNmAtributos[voDemanda::$nmAtrCdUsuarioUltAlteracao] = array("cdUsuarioUltAlteracao", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
						
						OU
						
						com 3 parametros
						$pArrayNmAtributos[voDemanda::$nmAtrCdUsuarioUltAlteracao] = array("cdUsuarioUltAlteracao", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL, VALOR_A_ALTERAR);
	 */
	function alterarVOAtributosEspecificos($voentidade, $pArrayNmAtributos, $pComControleTransacao=true, $levantarExcecao = true, $retornarVOAtualizado = false){
		if($voentidade == null){
			throw new excecaoGenerica("Entidade nula não permitida para alteração encadeada." . $this->getNomeVOEntidade());
		}
		if($pArrayNmAtributos == null){
			throw new excecaoGenerica("Atributos especificos a alterar estão nulos." . $this->getNomeVOEntidade());
		}
		//$voentidade = new voContratoInfo();
		$voentidade->setAlterarEspecifico(true);
		//$msgComplementar = $voentidade->getMsgComplementarRetornoTela();
	
		$dbVO = $voentidade->dbprocesso;
		$dbVO->cDb = $this->cDb;
		//try{
		$voretornoatualizado = $dbVO->alterarEspecifico($voentidade, $pArrayNmAtributos, $pComControleTransacao, $levantarExcecao, $retornarVOAtualizado); 
			
		$i=0;
		//aqui para indicar em msg os atributos alterados
		foreach ($pArrayNmAtributos as $idAtributo => $arraytemp){
			$nmAtributo = $arraytemp[0];
			$valorAtributo = $arraytemp[1];
			if(isAtributoValido($nmAtributo)){
				$i++;
				$conectorTemp = "<br>$i. ";
				$atributos .= $conectorTemp . $nmAtributo . ";";
			}
		}		
				
		//$msgComplementar .= "<br>" . "Atributo(s) ENTIDADE '". $voentidade->getTituloJSP()."' alterado(s) especificamente:" . $atributos; 
		$msgComplementar .= "<br>ATENCAO!! VER SE FUNCIONOU A MUDANCA DAS MSGS!!<BR>" . "Atributo(s) ENTIDADE '". $voentidade->getTituloJSP()."' alterado(s) especificamente:" . $atributos;
		$voentidade->acrescentarMsgComplementarRetornoTela($msgComplementar);
		
		$votemp = $voentidade;		
		
		if($retornarVOAtualizado){
			$voretornoatualizado->setMsgComplementarRetornoTela($votemp->getMsgComplementarRetornoTela());
			$votemp = $voretornoatualizado; 
		}
		
		return $votemp;
	}
	
	function copiarConexao($db){
		$this->cDb = $db->cDb;		
	}
	
	static function incluirAtributoEspecificoArray($idAtributo, $varAtributoEntidade,  $tpdado, $pArrayNmAtributos=null){
		//exemplo
		//$pArrayNmAtributos[voContratoInfo::$nmAtrSEIContratoSubstituto] = array("SEIContratoSubstituto", dominioTpDadosSQL::$CD_TP_DADO_STRING);		
		if($pArrayNmAtributos == null){
			$pArrayNmAtributos = array();
		}
		
		$pArrayNmAtributos[$idAtributo] = array($varAtributoEntidade, $tpdado);
		
		return $pArrayNmAtributos;
	}
	
	function finalizarTodasConexoes(){
		$result = mysqli_query($this->cDb, "SHOW PROCESSLIST;");		
		if ($result) {
			while ($row = mysqli_fetch_assoc($result)) {
				$processId = $row['Id'];
				// encerra todas as conexões exceto a atual
				if ($processId != mysqli_thread_id($this)) {
					mysqli_kill($this, $processId);
				}
			}
			mysqli_free_result($result);
		}
		$this->finalizar();
	}
	
	function getArrayIdConexoesAtivas(){
		$result = mysqli_query($this->cDb, "SHOW PROCESSLIST;");
		if ($result) {
			while ($row = mysqli_fetch_assoc($result)) {
				$processId = $row['Id'];
			}
		}
		return $processId;
	}
	
	/**
	 * metodo que retorna o SQL da consulta completa ja formatada pelo filtro
	 * @param STRING $filtro
	 * @param STRING $nmmetodoconsultar
	 * @throws excecaoGenerica
	 * @return string
	 */
	function getQueryCompletaConsulta($filtro, $nmmetodoconsultar){
		if(!isAtributoValido($nmmetodoconsultar)){
			throw new excecaoGenerica("O nome do método cuja consulta se deseja retornar não pode ser nulo.");
		}
	
		$filtro->isRetornarQueryCompleta = true;
	
		//$colecao = $dbcontratoinfo->consultarTelaConsulta(array($filtro));
		$colecao = $this->$nmmetodoconsultar($filtro);
	
		$query = $filtro->getSQL_QUERY_COMPLETA();
	
		//zera o atributo
		$filtro->isRetornarQueryCompleta = null;
		//var_dump($colecao);
		return $query;
	}
	
	function INICIA_CONTROLE_TRANSACAO(){
	    $this->cDb->retiraAutoCommit ();
	}
	
	function FINALIZA_CONTROLE_TRANSACAO(){
	    $this->cDb->commit ();
	}
	
	function DESFAZ_TRANSACAO(){
	   $this->cDb->rollback ();
	}
	
	function getQTDConexoesAbertas(){
	    return $this->cDb->getQTDConexoesAbertas();
	}
	
}