<?php
include_once (caminho_lib . "dbprocesso.obj.php");
class dbARP extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;
	
	function consultarPorChaveTela($vo, $isHistorico) {

		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaPL = voProcLicitatorio::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaGestor = vogestor::getNmTabelaStatic ( false );
		//$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
		
		$arrayColunasRetornadas = array (
				"$nmTabela.*",
				voProcLicitatorio::$nmAtrNumModalidade,
				"$nmTabelaPessoaContrato." . vopessoa::$nmAtrNome,
		        vogestor::$nmAtrCd,
		        vogestor::$nmAtrSigla,
		        vogestor::$nmAtrDescricao,
		        vogestor::$nmAtrNumDoc,
				vogestor::$nmAtrInCaracteristicas,
		);
		
		if ($isHistorico) {
			$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
			$arrayColunasHistorico = array (
					"$nmTabela.". voContratoInfo::$nmAtrSqHist,
					$colunaUsuHistorico,
			);
				
			$arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayColunasHistorico);
		}
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPL;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrAno . "=$nmTabela." . voProcLicitatorio::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrCd . "=$nmTabela." . voProcLicitatorio::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrCdModalidade . "=$nmTabela." . voProcLicitatorio::$nmAtrCdModalidade;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrCdCPL . "=$nmTabela." . voProcLicitatorio::$nmAtrCdCPL;
		
		$queryJoin .= "\n left JOIN " . $nmTabelaPessoaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaPessoaContrato." . vopessoa::$nmAtrDoc . "=$nmTabela." . voARP::$nmAtrCdDocPessoaContratada;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";

		$queryJoin .= "\n left JOIN " . $nmTabelaGestor;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaGestor." . vogestor::$nmAtrCd . "=$nmTabela." . voARP::$nmAtrCdOrgaoGestor;
		
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}
	
	function consultarTelaConsultaFiltro($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;		
		$vo = new voARP();
		$isHistorico = $filtro->isHistorico;
		//$filtro = new filtroManterGestor();
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaPL = voProcLicitatorio::getNmTabelaStatic ( false );
		$nmTabelaARP = voARP::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		$nmTabelaGestor = vogestor::getNmTabelaStatic ( false );
		$nmTabelaDemanda = voDemanda::getNmTabelaStatic ( false );
						
		$arrayColunasRetornadas = array (
				"$nmTabela.*",
				voProcLicitatorio::$nmAtrNumModalidade,
				voProcLicitatorio::$nmAtrObjeto,
				vopessoa::$nmAtrNome,
				vopessoa::$nmAtrDoc,
				vogestor::$nmAtrSigla,
		        vogestor::$nmAtrDescricao,
				//voDemanda::$nmAtrAno,
				//voDemanda::$nmAtrCd,
		);		
		
		if ($isHistorico) {			
			$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
			$arrayColunasHistorico = array (
					"$nmTabela.". voContratoInfo::$nmAtrSqHist,
					$colunaUsuHistorico,
					);
			
			$arrayColunasRetornadas = array_merge($arrayColunasRetornadas, $arrayColunasHistorico);
		}		
				
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPL;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrAno . "=$nmTabela." . voProcLicitatorio::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrCd . "=$nmTabela." . voProcLicitatorio::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrCdModalidade . "=$nmTabela." . voProcLicitatorio::$nmAtrCdModalidade;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPL." . voProcLicitatorio::$nmAtrCdCPL . "=$nmTabela." . voProcLicitatorio::$nmAtrCdCPL;
		
		$queryJoin .= "\n left JOIN " . $nmTabelaPessoaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaPessoaContrato." . vopessoa::$nmAtrDoc . "=$nmTabela." . voARP::$nmAtrCdDocPessoaContratada;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaPessoaContrato." . vopessoa::$nmAtrInDesativado . "='N'";		
		
		$queryJoin .= "\n left JOIN " . $nmTabelaGestor;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabelaGestor." . vogestor::$nmAtrCd . "=$nmTabela." . voARP::$nmAtrCdOrgaoGestor;
		
		$queryJoin .= "\n left JOIN " . $nmTabelaDemanda;
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabela." . voDemanda::$nmAtrAno . "=$nmTabelaDemanda." . voDemanda::$nmAtrAno;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabela." . voDemanda::$nmAtrCd . "=$nmTabelaDemanda." . voDemanda::$nmAtrCd;
		$queryJoin .= "\n AND ";
		$queryJoin .= "$nmTabelaDemanda." . voDemanda::$nmAtrInDesativado . "='N'";		
		
		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
	
	static function validarGenerico(&$vo) {
		//$vo = new voARP();
		$cdOrgao = $vo->cdOrgaoGestor;
		$arp = $vo->arp;
		if(isAtributoValido($arp)){
			$isSAD = isOrgaoSAD($cdOrgao);
			$array = explode(".", $arp);

			$tamanhoValidoARP = sizeof($array) == 7 || sizeof($array) == 6 || sizeof($array) == 3 || sizeof($array) == 4;
			//exemplos 
			//ARPC-PE.0405.2023-SAD
			//ARPC-PE.0723.2024.SAD
			//ou ARPC.0030.00.2023.GOV.SAD.PE
			//conforme formatos das ATAS usados pela SAD em https://www.sad.pe.gov.br/compras-e-licitacoes/47-compras-e-licitacoes/22693-atas-de-registro-de-precos-corporativas 
			//escrito em 31/03/2025
			if($isSAD && !$tamanhoValidoARP){
				throw new excecaoAtributoInvalido("O número da ARP exige formatação específica para seu órgão gestor.");
			}
			
			/*if(strlen($arp) > 15){
				throw new excecaoAtributoInvalido("Permite-se apenas 1 fornecedora por ARP. '$arp'");
			}*/
		}
		//isOrgaoLicitante($cdOrgao);
		$array = verificaOrgaoLicitante($cdOrgao);
		$vogestor = $array[1];
		$vo->voorgaogestor = $vogestor; 
	}
	
	function incluir($vo){		
		static::validarGenerico($vo);
		return parent::incluir($vo);
	}
	
	function alterar($vo){
		static::validarGenerico($vo);
		//varDumpAdmin($vo);
		//throw new excecaoAtributoInvalido("CAAAAAAAAAAALMA");
		return parent::alterar($vo);
	}
	
	function incluirSQL($vo) {
		return $this->incluirQueryVO ( $vo );
	}
	
	/**
	 * 
	 * @param voARP $vo
	 * @return string
	 */
	function getSQLValuesInsert($vo) {
		//$vo = new voARP();
		
		$retorno = "";
		$retorno .= $this->getVarComoNumero ( $vo->ano) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cd) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->cdOrgaoGestor) . ",";
		
		$retorno .= $this->getVarComoNumero($vo->vopl->ano ) . ",";
		$retorno .= $this->getVarComoNumero($vo->vopl->cd) . ",";
		$retorno .= $this->getVarComoString($vo->vopl->cdModalidade) . ",";
		$retorno .= $this->getVarComoString($vo->vopl->cdCPL) . ",";
		// $retorno.= $this-> getVarComoNumero($vo->situacao);
		// $retorno .= $this->getVarComoNumero ( dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA ) . ",";
		$retorno .= $this->getVarComoNumero($vo->vodemanda->ano) . ",";
		$retorno .= $this->getVarComoNumero($vo->vodemanda->cd) . ",";
		
		$retorno .= $this->getVarComoString($vo->arp) . ",";
		
		$retorno .= $this->getVarComoData ( $vo->dtAssinatura ) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtPublicacao) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtVigenciaInicio ) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtVigenciaFim ) . ",";
		$retorno .= $this->getVarComoData ( $vo->dtProposta ) . ",";
				
		$retorno .= $this->getVarComoString($vo->cdDocPessoaContratada) . ",";
		$retorno .= $this->getVarComoString ( $vo->inCaracteristicas) . ",";
		
		$retorno .= $this->getVarComoDecimal($vo->valor) . ",";
		$retorno .= $this->getVarComoString ( $vo->obs ). ",";
		$retorno .= $this->getVarComoString ( $vo->idARPPNCP ). ",";
		
		$retorno = removerUltimaString(",", $retorno);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();
		
		return $retorno;
	}
	
	/**
	 *
	 * @param voARP $vo
	 * @return string
	 */	
	function getSQLValuesUpdate($vo) {
		// $vo = new voContratoInfo();
		$retorno = "";
		$sqlConector = "";
		
		//$vo = new voARP();
		//se o contrato foi alterado, ele deixa de ser IMPORTADO		
		if ($vo->inCaracteristicas != null) {
			$retorno .= $sqlConector . voARP::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ($vo->inCaracteristicas);
			$sqlConector = ",";
		}		
		
		if ($vo->cdDocPessoaContratada != null) {
			//$retorno .= $sqlConector . voARP::$nmAtrCdDocPessoaContratada . " = " . $this->getVarComoString(documentoPessoa::getNumeroDocSemMascara($vo->cdDocPessoaContratada));
			$retorno .= $sqlConector . voARP::$nmAtrCdDocPessoaContratada . " = " . $this->getVarComoString($vo->cdDocPessoaContratada);
			$sqlConector = ",";
		}
								
		if ($vo->arp != null) {
			$retorno .= $sqlConector . voARP::$nmAtrARP . " = " . $this->getVarComoString($vo->arp);
			$sqlConector = ",";
		}
		
		//throw new excecaoGenerica($vo->vopl->toString());
		if ($vo->vopl != null) {
			$voproc = $vo->vopl;
			//$voproc = new voProcLicitatorio();
			if ($voproc->cd != null) {
				$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCd. " = " . $this->getVarComoNumero($voproc->cd);
			}else{
				$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCd. " = null";
			}
			$sqlConector = ",";
			
			if ($voproc->ano != null) {				
				$retorno .= $sqlConector . voProcLicitatorio::$nmAtrAno . " = " . $this->getVarComoNumero($voproc->ano);
				$sqlConector = ",";
			}
			
			//$vo = new vocontrato();
			if ($voproc->cdModalidade != null) {
				$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdModalidade . " = " . $this->getVarComoString($voproc->cdModalidade);
				$sqlConector = ",";
			}
			
			if ($voproc->cdCPL != null) {
				$retorno .= $sqlConector . voProcLicitatorio::$nmAtrCdCPL . " = " . $this->getVarComoString($voproc->cdCPL);
				$sqlConector = ",";
			}				
		}				
		
		//throw new excecaoGenerica($vo->vopl->toString());
		
		$retorno .= $sqlConector . voARP::$nmAtrValor . " = " . $this->getVarComoDecimal( $vo->valor);
		$sqlConector = ",";		
		
		$retorno .= $sqlConector . voARP::$nmAtrDtProposta . " = " . $this->getVarComoData($vo->dtProposta);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voARP::$nmAtrDtVigenciaInicio . " = " . $this->getVarComoData($vo->dtVigenciaInicio);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voARP::$nmAtrDtVigenciaFim . " = " . $this->getVarComoData ( $vo->dtVigenciaFim);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voARP::$nmAtrDtAssinatura . " = " . $this->getVarComoData ( $vo->dtAssinatura);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voARP::$nmAtrDtPublicacao . " = " . $this->getVarComoData ( $vo->dtPublicacao);
		$sqlConector = ",";
				
		$retorno .= $sqlConector . voARP::$nmAtrObs . " = " . $this->getVarComoString ( $vo->obs );				
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voARP::$nmAtrIdARP_PNCP . " = " . $this->getVarComoString ( $vo->idARPPNCP);
		$sqlConector = ",";
		
		$retorno .= $sqlConector . voDemanda::$nmAtrAno . " = " . $this->getVarComoNumero ( $vo->vodemanda->ano );
		$sqlConector = ",";
		$retorno .= $sqlConector . voDemanda::$nmAtrCd . " = " . $this->getVarComoNumero ( $vo->vodemanda->cd);
		$sqlConector = ",";
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();
		
		return $retorno;
	}
}
?>