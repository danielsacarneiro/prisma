<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once ("dbContratoModificacao.php");

class dbContratoExecucao extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}

	function consultarTelaConsultaFiltro($filtro) {
		$retorno = $this->consultarFiltroSemPaginacao( $filtro, $querySelect);
		return $retorno;
	}

	function incluirExecucao($vocontrato) {
		//o controle do commit vai no metodo mais amplo 'incluir'
			$dbContratoMod = new dbContratoModificacao();
			$colecao = $dbContratoMod->consultarPorChaveTela($vocontrato, false, true);
			$registroGenerico = $colecao[0];
			$colecao = $dbContratoMod->consultarExecucaoValorGlobalReferencial($registroGenerico);
			
			foreach ( $colecao as $registrobanco ) {
				$vocontratoExec = new voContratoExecucao();
				$vocontratoExec->getDadosBanco($registrobanco);
				parent::incluir ( $vocontratoExec );
			}
	}
	
	function incluir($vocontrato) {
		//$this->validarInclusao ( $vo );
		$this->cDb->retiraAutoCommit ();
		$retorno = $vo;
		try {
			$this->excluirExecucao($vocontrato);
			$this->incluirExecucao($vocontrato);
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}

		return $retorno;
	}
	
	function alterar($vo) {
		throw new excecaoGenerica ( "Operação não permitida." );
		// $this->validarInclusao($vo);
		// return parent::alterar($vo);
	}

	function excluirExecucao($vocontrato) {
		//$vo = new voContratoExecucao();		
		//$voContratoMod = $vo->vocontratoMOD;
		//$voContratoMod = new voContratoModificacao();
		$nmTabela = voContratoExecucao::getNmTabelaStatic ( false );
		$query = "DELETE FROM " . $nmTabela;
		$query .= "\n WHERE " . $vocontrato->getValoresWhereSQLChaveLogicaContrato(false, true);
		// echo $query;
		return $this->atualizarEntidade ( $query );
	}
	
	function excluirVarios($vo) {
		$chaveVarios = @$_POST["rdb_consulta"];
		echo $chaveVarios; 

		// $this->validarInclusao($vo);
		// return parent::alterar($vo);
	}

	function getSQLValuesInsert($vo) {
		$vocontrato = $vo->vocontratoMOD;
		//$vocontrato = new vocontrato();
		if ($vocontrato->sq == null || $vocontrato->sq == "") {
			$vocontrato->sq = $this->getProximoSequencialChaveComposta ( voContratoModificacao::$nmAtrSq, $vo );
		}		
		
		$retorno = "";		
		$retorno .= $this->getVarComoNumero ( $vocontrato->sq) . ",";
		$retorno .= $this->getVarComoNumero ( $vocontrato->anoContrato ) . ",";
		$retorno .= $this->getVarComoNumero ( $vocontrato->cdContrato ) . ",";
		$retorno .= $this->getVarComoString ( $vocontrato->tipo ) . ",";
		$retorno .= $this->getVarComoString ( $vocontrato->cdEspecie ) . ",";
		$retorno .= $this->getVarComoNumero ( $vocontrato->sqEspecie ) . ",";
		
		$retorno .= $this->getVarComoData($vocontrato->dtVigenciaInicial) . ",";
		$retorno .= $this->getVarComoData($vocontrato->dtVigenciaFinal) . ",";
		
		$retorno .= $this->getVarComoDecimal ( $vocontrato->vlGlobal) . ",";
		$retorno .= $this->getVarComoDecimal ( $vocontrato->vlMensal) . ",";

		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
}
?>