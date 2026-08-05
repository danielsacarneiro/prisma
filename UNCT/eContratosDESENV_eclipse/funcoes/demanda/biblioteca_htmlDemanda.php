<?php

use Symfony\Polyfill\Mbstring\Mbstring;

function getDemandaDetalhamento($voDemanda, $exibeTipoDemanda = true, $colspan=null){
	return getDemandaDetalhamentoComLupa($voDemanda, true, $exibeTipoDemanda, $colspan);
	
}

function getDemandaDetalhamentoComLupa($voDemanda, $temLupaDet, $exibeTipoDemanda = true, $colspan=null, $semcomplementos = false){
    if(is_array($voDemanda)){
        $registrobanco = $voDemanda;
        
        $voDemanda = new voDemanda();
        $voDemanda->getDadosBanco($registrobanco);
    }
	
	$comComplementos = !$semcomplementos;
	
	if($colspan==null){
		$colspan=3;
	}
	$colspanDemanda = " colspan = $colspan";

	$incaracDemanda = $voDemanda->inCaracteristicas;
	if(isAtributoValido($incaracDemanda)){
	    $colspanDemanda = "";
	    $htmlCarac = "<TH class='campoformulario' nowrap width='1%'>Carac.:</TH>"
	                . "<TD class='campoformulario' colspan=2>"
	                . dominioCaracteristicasDemanda::getHtmlChecksBoxDetalhamento("", $incaracDemanda, null, 1, false, "")
	                . "</TD>"
	                        ;
	 }	    
	?>
	<TR>
	<TH class="campoformulario" nowrap width="1%">Demanda:</TH>
	<TD class="campoformulario" nowrap <?=$colspanDemanda?>>
	<?php	
	echo getDetalhamentoHTMLCodigoAno($voDemanda->ano, $voDemanda->cd);
	if ($voDemanda != null && $temLupaDet) {
		//$voDemanda = new voDemanda();
		echo getLinkPesquisa ( "../demanda/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $voDemanda->getValorChaveHTML() );
	}	
	if($exibeTipoDemanda){	
		if($voDemanda->tipo != null){
			echo "Tipo: " . getInputText("", "", dominioTipoDemanda::getDescricaoStaticTeste($voDemanda->tipo),constantes::$CD_CLASS_CAMPO_READONLY);			
			//$voDemanda = new voDemanda();
			if($voDemanda->texto != null){
				echo "<br>Título: " . getInputText("", "", getVarComoStringHTML($voDemanda->texto), constantes::$CD_CLASS_CAMPO_READONLY, 70);				
			}
				
			if(dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO == $voDemanda->tipo){
				//echo "teste";
				echo getTpDemandaContratoDetalhamento(voDemanda::$nmAtrTpDemandaContrato, "", "DIV_DETALHAR", $voDemanda);
				echo getInputHidden(voDemanda::$nmAtrTpDemandaContrato, voDemanda::$nmAtrTpDemandaContrato, $voDemanda->tpDemandaContrato);
				//$conector = "<br>";
			}			
			echo "<INPUT type='hidden' id='" . voDemanda::$nmAtrTipo . "' name='" . voDemanda::$nmAtrTipo . "' value='$voDemanda->tipo'>";
		}
	}
	?>
		<INPUT type="hidden" id="<?=voDemanda::$nmAtrAno?>" name="<?=voDemanda::$nmAtrAno?>" value="<?=$voDemanda->ano?>">
		<INPUT type="hidden" id="<?=voDemanda::$nmAtrCd?>" name="<?=voDemanda::$nmAtrCd?>" value="<?=$voDemanda->cd?>">		
		<INPUT type="hidden" id="<?=voDemanda::$nmAtrCdSetor?>" name="<?=voDemanda::$nmAtrCdSetor?>" value="<?=$voDemanda->cdSetor?>">
		<INPUT type="hidden" id="<?=voDemanda::$nmAtrSituacao?>" name="<?=voDemanda::$nmAtrSituacao?>" value="<?=$voDemanda->situacao?>">	
	</TD>		
	<?php
	if(isAtributoValido($htmlCarac)){
	    echo $htmlCarac;
	}
	?>
	</TR>
	<?php	
	$dbprocesso = $voDemanda->dbprocesso;
	$voPAAP = $dbprocesso->consultarPAAPDemanda($voDemanda, false);
	if($voPAAP != null){
		require_once (caminho_funcoes . voPA::getNmTabela() . "/biblioteca_htmlPA.php");
		getPAAPDetalhamento($voPAAP);
	}
		
	if($comComplementos){		
		require_once (caminho_funcoes . voSolicCompra::getNmTabela() . "/biblioteca_htmlSolicCompra.php");
		//var_dump($voDemanda->voSolicCompra);		
		getSolicCompraDetalhamento($voDemanda->voSolicCompra);
		
		//$voDemanda = new voDemanda();
		$vocontrato = $voDemanda->getContrato();
		require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");
		getProcLicitatorioDetalhamento($voDemanda->voProcLicitatorio, true, $vocontrato);
		
		echo getDetalhamentoARPPorDemanda($voDemanda);

		require_once (caminho_funcoes."contrato/biblioteca_htmlContrato.php");
		//getColecaoContratoDet($voDemanda->colecaoContrato, true);
		//$voDemanda = new voDemanda();
		$arrayContrato = array($voDemanda->getContrato(), null, false, true);		
		if(is_array($registrobanco)){
		    $arrayContrato = array($registrobanco, null, false, true);
		}	
				
		$arrayContrato[7] = true;
		$arrayContrato[9] = $voDemanda;
		getContratoDetalhamentoParam($arrayContrato); 
	}
}

function getTpDemandaContrato($nmCampoTpDemandaContrato, $nmCampoTpDemandaReajuste, $nmDivInformacoesComplementares, $pCdOpcaoSelecionadaTpDemandaContrato=null, $pCdOpcaoSelecionadaReajuste=null){	
	$html = "<div id='$nmDivInformacoesComplementares'> <b>Informações complementares</b>";	
	$arrayTipoDemandaContrato = array($nmCampoTpDemandaContrato, $pCdOpcaoSelecionadaTpDemandaContrato, dominioTipoDemandaContrato::getColecao(), 2, true, "formataFormTpDemandaContrato();");
	$arrayTipoDemandaContrato[18] = dominioTipoDemandaContrato::getColecaoCores();
	$html .= dominioTipoDemandaContrato::getHtmlChecksBoxArray($arrayTipoDemandaContrato);

	//MARRETA: tipo de reajuste removido da demanda e transferido ao cadastro dos eventos do contrato
	//$comboTpReajuste = new select(dominioTipoReajuste::getColecao());
	//$html .= "Reajuste: " . $comboTpReajuste->getHtmlComObrigatorio($nmCampoTpDemandaReajuste,$nmCampoTpDemandaReajuste, $pCdOpcaoSelecionadaReajuste, false,false);
	$html .= getInputHidden($nmCampoTpDemandaReajuste, $nmCampoTpDemandaReajuste, $pCdOpcaoSelecionadaReajuste);
	$html .= "</div>";	
	return $html; 		
}
/**
 * Gera um filtro predeterminado para a consulta de demandas com reajuste prontos para serem calculados (com data base vencida)
 * @param string $filtro
 * @return string
 */
function getFiltroManterDemandaDataBaseReajusteVencida(){
		$filtro = new filtroManterDemanda ( false );
		//$voDemanda = new voDemanda ();
		//$filtro->voPrincipal = $voDemanda;
		$filtro->isValidarConsulta = false;
		$filtro->setaFiltroConsultaSemLimiteRegistro ();
		$filtro->vodemanda->situacao = array (
				dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA,
				dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO,
				//dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_SUSPENSA,
		);
		$filtro->inContratoComDtPropostaVencida = constantes::$CD_SIM;
		//$filtro->vocontrato->dtProposta = getDataHoje();
		//$filtro->vodemanda->tipo = array_keys ( dominioTipoDemanda::getColecaoTipoDemandaSAD () );
		$filtro->vodemanda->tipo = array(dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO);
		$filtro->vodemanda->tpDemandaContrato = array(dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE);
		//$filtro->prioridadeExcludente = dominioPrioridadeDemanda::$CD_PRIORI_BAIXA;
		//$filtro->vocontrato->dtProposta = "11/11/2017";
		$filtro->vodemanda->cdSetorDestino = dominioSetor::$CD_SETOR_ATJA;
		$filtro->cdAtrOrdenacao = filtroManterDemanda::$NmColDtReferenciaSetorAtual;
		
		return $filtro;
}

/**
 * Consulta a demanda a partir de um filtro predeterminado
 * @param string $filtro
 * @return string
 */
function consultarFiltroManterDemandaTelaConsulta($filtro){
	$voDemanda = new voDemanda ();
	$dbprocesso = $voDemanda->dbprocesso;
	return $dbprocesso->consultarTelaConsulta ( $voDemanda, $filtro );
}

/**
 * Verifica se uma demanda eh de reajuste pronto para ser calculado 
 * @param string $voDemanda
 * @return string
 */
function isSinalizarDemandaReajustePeriodoNaoTranscorrido ($voDemanda){
	$retorno = false;
	if($voDemanda != null){
		$filtro = getFiltroManterDemandaDataBaseReajusteVencida();
		//$filtro = new filtroManterDemanda();
		$vodemandatemp = new voDemanda();
		$vodemandatemp->ano = $voDemanda->ano;
		$vodemandatemp->cd = $voDemanda->cd;
		$filtro->vodemanda = $vodemandatemp;
		$colecao = consultarFiltroManterDemandaTelaConsulta($filtro);
		
		//$voDemanda = new voDemanda();	
		//echo " setor atual " . $voDemanda->cdSetorAtual;
		$cdSetorAtual = $voDemanda->cdSetorAtual;
		$isColecaoVazia = isColecaoVazia($colecao);
		//var_dump($colecao);
		//echo "colecao eh vazia: " . !$isColecaoVazia;
		
		$retorno = $cdSetorAtual == dominioSetor::$CD_SETOR_ATJA && $isColecaoVazia;
	}
	
	return $retorno;
}

/**
 * verifica se o contrato da demanda permite prorrogacao e se eh servico continuo
 * @param string $voDemanda
 * @return boolean
 */
function isContratoPermiteProrrogacao($voContrato){
	$isContratoPermiteProrrogacao = false;
	$isPrazoProrrogacaoServicoContinuo = false;
	
	//$vocontrato = new vocontrato();
	if($voContrato != null){

		$filtro = new filtroConsultarContratoConsolidacao(false);
		$filtro->isValidarConsulta = false;
		$filtro->setaFiltroConsultaSemLimiteRegistro ();
		
		$filtro->anoContrato = $voContrato->anoContrato;
		$filtro->cdContrato = $voContrato->cdContrato;
		$filtro->tipoContrato = $voContrato->tipo;
		//$filtro->inProduzindoEfeitos = dominioContratoProducaoEfeitos::$CD_VISTO_COM_EFEITOS;
		setFiltroConsultarContratoProrrogacaoValido($filtro);
		$db = new dbContratoInfo();				
		$colecao = $db->consultarTelaConsultaConsolidacao($filtro);
		//echo "eh vazia";
		//echo $filtro->tpVigencia;

		if(!isColecaoVazia($colecao)){
			//var_dump($colecao);
			//echo "nao eh vazia";	
			$registro = $colecao[0];
			$vocontratoinfo = new voContratoInfo();
			$vocontratoinfo->getDadosBanco($registro);
			
			$prorrogavel = $registro[filtroConsultarContratoConsolidacao::$NmColInProrrogavel];
			$prorrExcepcional = $registro[filtroConsultarContratoConsolidacao::$NmColInProrrogacaoExcepcional];			
			$tpProrrogacao = $vocontratoinfo->inPrazoProrrogacao;
			$isPrazoProrrogacaoServicoContinuo = $tpProrrogacao == dominioProrrogacaoContrato::$CD_ART57_II;
			$isPrazoProrrogacaoServicoInformatica = $tpProrrogacao == dominioProrrogacaoContrato::$CD_ART57_IV;
			$isContratoNaoSeraProrrogado = $vocontratoinfo->inSeraProrrogado == "N";
			//echo "$prorrogavel $prorrExcepcional";			
			//verifica se o contrato permite prorrogacao
			//$retorno = getAtributoComoBooleano($prorrogavel) || getAtributoComoBooleano($prorrExcepcional); 
			$isContratoPermiteProrrogacao = getAtributoComoBooleano($prorrogavel);
		}		
		
	}
	return array($isContratoPermiteProrrogacao, $isPrazoProrrogacaoServicoContinuo, $isPrazoProrrogacaoServicoInformatica, $isContratoNaoSeraProrrogado);
}

function isSituacaoDemandaFechada($situacao, $comarquivada=false){
    $retorno = array_key_exists($situacao, dominioSituacaoDemanda::getColecaoFechada());
    if($comarquivada){
        $retorno = array_key_exists($situacao, dominioSituacaoDemanda::getColecaoEncerrada());
    }    
    return $retorno;
}

function getAlertaOrientacao($msgAlerta, &$countATENCAO, $conectorAlerta = null, $link=null, $cor="red"){		
	
	$texto = "ATENÇÃO$countATENCAO: $msgAlerta";
	
	if($link != null){
		$texto = getTextoLink($texto, $link, null, false, true);
	}else{
		if($cor != constantes::$CD_TEXTO_MARCADO)
			$texto = getTextoHTMLDestacado($texto, $cor, false);
		else
			$texto = getTextoHTMLDestacado($texto, "black", false, constantes::$CD_TEXTO_MARCADO);
	}
	
	$html .= $conectorAlerta . $texto;
	
	$countATENCAO++;
		
	return $html;	
}

function getTpDemandaContratoDetalhamento($nmCampoTpDemandaContrato, $nmCampoTpDemandaReajuste, $nmDivInformacoesComplementares, $voDemanda = null){

	$pCdOpcaoSelecionadaTpDemandaContrato=$voDemanda->tpDemandaContrato;
	$pCdOpcaoSelecionadaReajuste=$voDemanda->inTpDemandaReajusteComMontanteA;
	$voContratoDemanda = $voDemanda->getContrato();
	//echo "teste";
	
	$countATENCAO = 1;
	$isVODemandaNaoNulo = $voDemanda != null;
	$exibirAlertas = false;
	if($isVODemandaNaoNulo){
		//$exibirInfoProrrog = $voDemanda->situacao != dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA;
		$exibirAlertas = !isSituacaoDemandaFechada($voDemanda->situacao);
	}
	//$exibirAlertas = false;
		
	$html .= dominioTipoDemandaContrato::getHtmlChecksBoxDetalhamento($nmCampoTpDemandaContrato, $pCdOpcaoSelecionadaTpDemandaContrato, 2, true);
	$isReajusteDemanda = $isVODemandaNaoNulo 
		&& dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE, $pCdOpcaoSelecionadaTpDemandaContrato);
	
	if($isReajusteDemanda){
		//echo "eh reajuste";
		//MARRETA: informacoes do tipo de reajuste foram transferidas ao cadastro de eventos do contrato
		//$html .= "Tipo.Reajuste: " . dominioTipoReajuste::getHtmlDetalhamento($nmCampoTpDemandaReajuste, $nmCampoTpDemandaReajuste, $pCdOpcaoSelecionadaReajuste, false);
		//$conectorAlerta = "<BR>";
		$html .= getInputHidden($nmCampoTpDemandaReajuste, $nmCampoTpDemandaReajuste, $pCdOpcaoSelecionadaReajuste);
		
		if(isSinalizarDemandaReajustePeriodoNaoTranscorrido($voDemanda)){
			$html .= $conectorAlerta . getTextoHTMLDestacado("ATENÇÃO$countATENCAO: o período contratual necessário para o cálculo do reajuste(índice contratual) ainda não transcorreu. Verifique a Data Base de Reajuste do contrato.");
			$countATENCAO++;
			$conectorAlerta = "<BR>";
		}
	}

	//$voContratoDemanda = new vocontrato();
	$dtInicioContrato = $voContratoDemanda->dtVigenciaInicial;
	//echooAdmin($dtInicioContrato);
	$isContratoRetroativo = $dtInicioContrato != null && isDataRetroativa($dtInicioContrato);
	$inCaracteristicaContrato = $voContratoDemanda->inCaracteristicas;	
	
	if($exibirAlertas && $isContratoRetroativo && !$isTermoConvalidado){
		$isTermoConvalidado = (isAtributoValido($inCaracteristicaContrato) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_CONVALIDADO, $inCaracteristicaContrato));
		$msgTemp = "ATENÇÃO AOS DESPACHOS NO SEI";
		if($isTermoConvalidado){
			$msgTemp = "A gestão indica CONVALIDAÇÃO, portanto, permanecerá assinado no SEI";
		}
		
		$html .= getAlertaOrientacao("Termo RETROATIVO: $msgTemp.", $countATENCAO, $conectorAlerta);
		$conectorAlerta = "<BR>";
	}
	
	try{		
		$colecaoLembreteContrato = consultarLembreteContrato($voContratoDemanda);
		$exibirAlertaLembrete = !isColecaoVazia($colecaoLembreteContrato);		
		if($exibirAlertaLembrete){
			$textoLembrete = getTextoLembreteContrato($colecaoLembreteContrato);
			$lembrete = strtoupper(dominioTipoMensageria::$DS_CONTRATO_LEMBRETE);
			$html .= getAlertaOrientacao("$lembrete " . $textoLembrete, $countATENCAO, $conectorAlerta, null, constantes::$CD_TEXTO_MARCADO);
			$html .= getInputHidden(vocontrato::$ID_REQ_InTemLembreteDemanda, vocontrato::$ID_REQ_InTemLembreteDemanda, constantes::$CD_SIM);
			$conectorAlerta = "<BR>";
		}
	}catch (excecaoGenerica $exLembrete){
		$html .= getAlertaOrientacao($exReajuste->getMessage(), $countATENCAO, $conectorAlerta);
		$conectorAlerta = "<BR>";
	} 
		
	try{
	    //varDumpAdmin("aqui");
		$retornoTemReajustePendente = temReajustePendente($voContratoDemanda);		 
		$temReajustePendente = $retornoTemReajustePendente[0];	
		$exibirAlertaReajustePendente = $temReajustePendente;
		
		if($exibirAlertaReajustePendente){			
			$colecaoTemp = $retornoTemReajustePendente[1];
			//varDumpAdmin($colecaoTemp);
			if(!isColecaoVazia($colecaoTemp)){
				$htmltemp = getTextoHTMLInformacoesDemandas($colecaoTemp,"black", false, "yellow", $voDemanda); 
			}			
			if(isAtributoValido($htmltemp)){
				$html .= getAlertaOrientacao(getTextoHTMLDestacado("Há REAJUSTES pendentes.", "red", false, "marked"), $countATENCAO, $conectorAlerta) . $htmltemp;
				$conectorAlerta = "<BR>";
			}			
		}
	}catch (excecaoGenerica $exReajuste){
		$html .= getAlertaOrientacao($exReajuste->getMessage(), $countATENCAO, $conectorAlerta);
		$conectorAlerta = "<BR>";
	}
		
	$arraytemp = getHTMLInfoDemandasAConsolidar($countATENCAO, $voContratoDemanda, $voDemanda, $conectorAlerta);
	$htmldemandaaconsolidar = $arraytemp[0];
	$conectorAlerta = $arraytemp[1];
	
	$html .= $htmldemandaaconsolidar;
	
	//informa que ha PAAPs abertos para o contrato
	try{
		$temPAAPAberto = temPAAPAberto($voContratoDemanda);
		if($temPAAPAberto){
			//$html .= getAlertaOrientacao("há PAAP(s) cadastrado(s) para este fornecedor.", $countATENCAO);
			$texto = "ATENÇÃO$countATENCAO: há PAAP(s) cadastrado(s) para este fornecedor.";
			$html .= $conectorAlerta . getTextoLink($texto, "../pa", null, false, true);
		
			$conectorAlerta = "<BR>";
			$countATENCAO++;			
		}
	}catch (excecaoGenerica $exPAAP){
		/*$texto = "ATENÇÃO$countATENCAO: " . $exPAAP->getMessage();		
		$html .= $conectorAlerta . getTextoLink($texto, "../pa", null, false, true);
		$conectorAlerta = "<BR>";
		$countATENCAO++;*/	
				 
		$html .= getAlertaOrientacao($exPAAP->getMessage(), $countATENCAO, $conectorAlerta);
		$conectorAlerta = "<BR>";		
	}
	//var_dump($voContratoDemanda);
	$arrayPermiteProrrogacao = isContratoPermiteProrrogacao($voContratoDemanda);
	//var_dump($arrayPermiteProrrogacao);
	$permiteProrrogacao = $arrayPermiteProrrogacao[0];
	//echoo("permite $permiteProrrogacao");
	$ehServicoContinuo = $arrayPermiteProrrogacao[1];
	$ehServicoInformatica = $arrayPermiteProrrogacao[2];
	$isContratoNaoProrrogado = $arrayPermiteProrrogacao[3];	
	$isContratoMater = $voContratoDemanda->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	
	if(dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $pCdOpcaoSelecionadaTpDemandaContrato)){
		//var_dump($voDemanda->getContrato());
		if($exibirAlertas){
			if(!($ehServicoContinuo || $ehServicoInformatica)){ 
				$texto = "ATENÇÃO$countATENCAO: verifique se a prorrogação está bem instruída, considerando a fundamentação da prorrogação do contrato.";
				//$html .= $conectorAlerta . getTextoHTMLDestacado($texto);
				$html .= $conectorAlerta . getTextoLink($texto, "../contrato_consolidacao", null, false, true);
				
				$conectorAlerta = "<BR>";
				$countATENCAO++;				
			}
			
			if(!$permiteProrrogacao){				
				$texto = "ATENÇÃO$countATENCAO: verifique se o contrato comporta prorrogação em 'Contratos-Consolidação'";
				//$html .= $conectorAlerta . getTextoLink($texto, "../contrato_consolidacao", null, false, true);		
				$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($voContratoDemanda);				
				$html .= $conectorAlerta . getLinkTexto($texto, "../" .voContratoInfo::getNmFuncaoConsolidacao()."/index.php?funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $vocontratoinfo->getValorChaveHTML(), null, false, true);
				
				$conectorAlerta = "<BR>";
				$countATENCAO++;				
			}
				
		}	
	}
	
	if($exibirAlertas && $isContratoNaoProrrogado){
		try{
			$registrocontratoTemp = getUltimoContratoVigente($voContratoDemanda);
			//var_dump($registrocontratoTemp);
			if(isAtributoValido($registrocontratoTemp)){
				$vocontratoTempVO = new vocontrato();
				$vocontratoTempVO->getDadosBanco($registrocontratoTemp[0]);
				//echooAdmin("teste" . $vocontratoTempVO->dtVigenciaFinal);
				$iscontratoencerrado = isDataRetroativa($vocontratoTempVO->dtVigenciaFinal);
				if($iscontratoencerrado){
					$html .= getAlertaOrientacao("Contrato NÃO vigente: verifique a necessidade da demanda.", $countATENCAO, $conectorAlerta);
					$conectorAlerta = "<BR>";
				}
			}
		}catch (excecaoGenerica $exTemp){
			$html .= getAlertaOrientacao($exTemp->getMessage(), $countATENCAO, $conectorAlerta);
			$conectorAlerta = "<BR>";
		}
		
		 if(!$iscontratoencerrado && !$isContratoMater){
			 $html .= getAlertaOrientacao("Contrato NÃO SERÁ PRORROGADO: verifique a necessidade da demanda.", $countATENCAO, $conectorAlerta);
			 $conectorAlerta = "<BR>";
		 }			 
	}
	 	
	$dtinicioContrato = $voContratoDemanda->dtVigenciaInicial;
	/*if($dtinicioContrato >= normativos::$DATA_PUBLICACAO_RESOLUCAOCPF0012020){
		//var_dump($voDemanda->getContrato());

		if($exibirAlertas){
			$html .= $conectorAlerta . getTextoHTMLDestacado("ATENÇÃO$countATENCAO: verifique se o contrato não está suspenso pela RESOLUÇÃO CPF 001.2020 ou 002.2020(CORONAVIRUS)");
			$conectorAlerta = "<BR>";
			$countATENCAO++;
		}
	}*/
		
	return $html;
}

function getHtmlDocumentoSemTD($voAtual, $comDescricaoPorExtenso = false, $nmClassCelula="tabeladadosalinhadodireita", $msgDocNaoExiste=null, $exibirCodigoDocFormatado=true) {
	$pArray = array($voAtual, $comDescricaoPorExtenso, $nmClassCelula, $msgDocNaoExiste, $exibirCodigoDocFormatado);
	return getHtmlDocumentoArray($pArray);
}

function getImagemLinkLupaMenor($voentidade){
	$arraylinkdoc = array( "../".$voentidade::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $voentidade->getValorChaveHTML()
			,"lupa.png"
			,null
			,"Detalhar"
			, null
			,true
			,false
			,false
			,array(17,17)
	);
	return getImagemLinkArray($arraylinkdoc);	
}

function compilarHTMLDadosDocEmpenho($texto){
    //$textodoc = base64_encode($textodoc);
    $retorno = extrairDadosTextoExtra($texto);
    //$retorno = extrairDadosTextoSemZero($textodoc);
    $data = $retorno["datas"][0]["valor"];
    $arraycnpjs = $retorno["cnpjs"];
    //varDumpAdmin($arraycnpjs);
    
    $arraycpfs = $retorno["cpfs"];
    $tAmcnpj = sizeof($arraycnpjs);
    //varDumpAdmin($tAmcnpj);
    $temcnpj = isAtributoValido($arraycnpjs[0]["valor"]);
    if($temcnpj){
        $doc = $arraycnpjs[1]["valor"];
        if(!isAtributoValido($doc)){
            $doc = $arraycnpjs[0]["valor"];
        }
    }
        
    if(!isAtributoValido($doc)){
        $doc = $arraycpfs[0]["valor"];
    }
    
    $valor = $retorno["valores_financeiros"][1]["valor"];
    $empenho = $retorno["numeros_empenho"][0]["valor"];
    $ug = $retorno["unidades_gestoras"][0]["valor"];
    //$valor = $retorno["valores_financeiros"];
    /*varDumpAdmin($data);
    varDumpAdmin($doc);
    varDumpAdmin($valor);
    varDumpAdmin($empenho);
    varDumpAdmin($ug);*/
    $array = array($empenho,$ug,$data,$doc,$valor);
    $texto = implode(constantes::$CD_CAMPO_SEPARADOR_AUXILIAR, $array);
    //varDumpAdmin($texto);
    $idText = voContratoEmpenho::$ID_REQ_TextoDados;
    $jscript = getInputHidden($idText, $idText, $texto);    
    
    $html .= $jscript;    
    return $html;
}

function getLabelUnidadesEmAberto($textoopcional=null){
    return "<b>Unidades em aberto</b>$textoopcional";
}

function exibirHTMLSetoresSEI($SEI, $nmDiv="setores_SEI"){
    $link = getCaminhoServidorFuncoes() . "contrato/campoDadosAssinaturaTermo.php";
    //varDumpAdmin($link);
    $script .= "\nrealizarOperacao(() => getDadosAJAXPorChaveGenerica('$nmDiv', '$SEI', '$link'));";
    
    $script = getTagHtmlJavaScript($script);
    $html .= "<br>" .getLabelUnidadesEmAberto(). " : ".getDivHtmlExpansivel($nmDiv, "", true). "\n";
    $html .= $script;
    return $html;        
}

function exibirHTMLAssinaturasDocumento($voDoc, $nmDiv="assinatura_doc", $exibirSei=false){
    $link = getCaminhoServidorFuncoes() . "contrato/campoDadosAssinaturaTermo.php";
    //varDumpAdmin($link);
        $script = "
        			function getAssinaturaDocJS(pNmCampoDiv, chave){
        			    if(isAtributoValido(chave)){
        			        var link = '$link';
        			        //biblio ajax
        			        getDadosPorChaveGenerica(chave, link, pNmCampoDiv);
        			    }else{
        			        //limpa o campodiv da contratada
        			        limpaCampoDiv(pNmCampoDiv);
        			    }
        			}";
        
        $cdDocSEI = $voDoc->cdDocSEI;
        $script .= "\ngetAssinaturaDocJS('$nmDiv', '$cdDocSEI');";        
        
        $script = getTagHtmlJavaScript($script);
        $html .= "<br><b>Assinatura.SEI</b>: ".getDivHtmlExpansivel($nmDiv, "", true). "\n";
        $html .= $script;
            
    return $html;
}

/**
 * voAtual pode ser vodemandatram ou vocontrato ou vodocumento
 * @param string $pArray
 * @return string|string
 */
function getHtmlDocumentoArray($pArray) {
	$voAtual = $pArray[0];
	$comDescricaoPorExtenso  = $pArray[1];
	$nmClassCelula = $pArray[2];
	$msgDocNaoExiste = $pArray[3];
	$exibirCodigoDocFormatado = $pArray[4];
	$exibirDocComoLink = $pArray[5];
	$textoLink = $pArray[6];
	$isMostrarAssinaturaDoc = getAtributoComoBooleano($pArray[7]);
	
	if($exibirDocComoLink == null){
		$exibirDocComoLink = false;
	}
		
	if($voAtual instanceof voDemandaTramitacao){
	    $vocontrato = $voAtual->getContrato();
		$voDoc = $voAtual->voDoc;
	}else if($voAtual instanceof vocontrato){
	    $vocontrato = clone $voAtual;
		$voDoc = getDocumentoContrato($voAtual);
	}else if($voAtual instanceof voDocumento){		
		$voDoc = clone $voAtual;
	}else{
		throw new excecaoAtributoInvalido("Parametro inválido para exibição de documento relacionado.");		
	}
	
	if (isAtributoValido($voDoc->sq)) {
		//varDumpAdmin($voDoc);	
		try {
		    $endereco = $voDoc->getEnderecoTpDocumento ();
		} catch (Exception $e) {
		    //aqui so levanta a excecao quando o contrato for valido,
		    //porque o metodo de buscar endereco fisico presume que exista um contrato para achar o endereco fisico do doc
		    //se n tiver contrato, nao vai achar o endereco fisico, e de fato nao havera documento fisico, dia n precisa levar o erro
		    if(isContratoValido($vocontrato)){
		        throw $e;
		    }else{
		        $html .= getTextoHTMLTagMouseOver("", "Não existe contrato para buscar endereço físico do documento.");
		    }
		}				
		$chave = $voDoc->getValorChavePrimaria ();
		
		$cdFormatDOC = $voDoc->formatarCodigo ($comDescricaoPorExtenso); 
		if($exibirCodigoDocFormatado){
			$html .=  "$cdFormatDOC \n";
		}
		$html .= "<input type='hidden' name='" . $chave . "' id='" . $chave . "' value='" . $endereco . "'>" . " \n";

		//$voDoc = new voDocumento();
		//varDumpAdmin($voDoc);
		$isDocSEI = $voDoc->isDocSEI();		
		if($isDocSEI){
			//$html .= getDocExibicaoPadraoEconti($voDoc->cdDocSEI,false,"/novomenu/s01.documento.png",$voDoc->tp,$cdFormatDOC); 
			$html .= getDocExibicaoPadraoEconti($voDoc->cdDocSEI,false,"/novomenu/s01.documento.png",dominioTpDocumento::getDescricao($voDoc->tp),$cdFormatDOC);
			
									
			$idhtmlNMdoc = $chave . "_nmarquivo";				
			$html .= getInputHidden($idhtmlNMdoc, $idhtmlNMdoc, $voDoc->link);
			$linkdoc = getImagemLinkLupaMenor($voDoc);
			$html .= $linkdoc;			 
			
			if($isMostrarAssinaturaDoc && $voDoc->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO){			    
			    $html .= exibirHTMLAssinaturasDocumento($voDoc, "assinatura_doc");
			}
			
		}else{			
			if(!$exibirDocComoLink){
				//$descricao = $voDoc->getValorChavePrimaria (true);
				$legendabot = getLegendaInferior($voDoc->tp); 
				$html .= getBotaoAbrirDocumento ( $chave ) . "$linkdoc<br>" . $legendabot;				
				//$html .= getDocExibicaoPadraoEconti($voDoc->cdDocSEI,false,"/novomenu/s01.documento.png",dominioTpDocumento::getDescricao($voDoc->tp),$cdFormatDOC);
			}else{
				$nmFuncaoJavaScript = "abrirArquivo";
				$complementoJS = "onClick=javascript:".$nmFuncaoJavaScript."Cliente('" . $chave. "',false);";
				if(isUsuarioAdmin()){
					$complementoJS = "onClick=javascript:".$nmFuncaoJavaScript."('" . $chave. "',false);";
				}
				
				$html .= "<SCRIPT language='JavaScript' type='text/javascript' src='". caminho_js. "tooltip.js'></SCRIPT>";
				$complementoJS .= " onMouseOver=toolTip('$chave') onMouseOut=toolTip() ";
				 
				$html .= getTextoLink($textoLink,"#",$complementoJS);
			}
		}
	}else{
		if(isAtributoValido($msgDocNaoExiste)){
			$html .= $msgDocNaoExiste;
		}
	}

	return $html;
}

function getHtmlDocumento($voAtualDemandatram, $comDescricaoPorExtenso = false, $nmClassCelula="tabeladadosalinhadodireita", $exibirCodigoDocFormatado=true) {
	$html .= "<TD class='$nmClassCelula' nowrap width='1%'> \n";
	$html .= getHtmlDocumentoSemTD($voAtualDemandatram, $comDescricaoPorExtenso, $nmClassCelula, null, $exibirCodigoDocFormatado);
	
	//getHtmlDocumentoSemTD($voAtual, $comDescricaoPorExtenso = false, $nmClassCelula="tabeladadosalinhadodireita", $msgDocNaoExiste=null, $exibirCodigoDocFormatado=true) {
	 
	$html .= "</TD>\n";
	
	return $html;	
}

/**
 * monta a grid da tela de detalhamento demanda
 * @param string $colecaoTramitacao
 * @param string $isDetalhamento
 */

function mostrarGridDemanda($colecaoTramitacao, $isDetalhamento) {
	// var_dump($colecaoTramitacao);	
	if (is_array ( $colecaoTramitacao )) {
		$tamanho = sizeof ( $colecaoTramitacao );
	} else {
		$tamanho = 0;
	}
	
	$html = "";
	if ($tamanho > 0) {
		$vodemandatramAtual = new voDemandaTramitacao();
		$vodemandatramAtual->getDadosBanco($colecaoTramitacao[0]);
		$cdSetorAtual = $vodemandatramAtual->cdSetorDestino;
		
		$numColunas = 10;
				
		$html .= "<TR>\n";
		$html .= getInputHidden(voDemanda::$nmAtrCdSetorAtual, voDemanda::$nmAtrCdSetorAtual, $cdSetorAtual);
		$html .= "<TH class='textoseparadorgrupocampos' halign='left' colspan='4'>\n";
		$html .= "<DIV class='campoformulario' id='div_tramitacao'>&nbsp;&nbsp;Histórico ($tamanho registros)\n";
		
		$html .= "<TABLE id='table_tabeladados' class='tabeladados' cellpadding='0' cellspacing='0'> \n";
		$html .= " <TBODY>  \n";
		$html .= "        <TR>    \n";
		if (! $isDetalhamento) {
			$numColunas ++;
			$html .= "<TH class='headertabeladados' width='1%'>&nbsp;&nbsp;X</TH>  \n";
		}
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Número</TH>   \n";
		$html .= "<TH class='headertabeladados' width='1%'>Origem</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%'>Destino</TH> \n";
		$html .= "<TH class='headertabeladados' >Despacho</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Carac.</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Anexo</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>PRT/SEI</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Usuário</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Dt.Referência</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Ult.Mov.</TH> \n";
		$html .= "</TR> \n";
		
		$sq = 1;
		
		$dominioSetor = new dominioSetor ();
		$isusuAdmin = isUsuarioAdmin();
		$tamanhoMaximo = voDemanda::$NUM_MAXIMO_TRAMITACOES_TELA;

		$achouDocExibicaoObrigatoria = false;
		$indiceDocObrigatorio = null;
		for($i = 0; $i < $tamanho; $i ++) {
		    $voAtual = new voDemandaTramitacao ();
		    $voAtual->getDadosBanco ( $colecaoTramitacao [$i] );

		    //enqt nao achar o doc exibicao obrigatoria ele nao oculta
		    $achouDocExibicaoObrigatoria = in_array($voAtual->voDoc->tp, dominioTpDocumento::getColecaoTpDocGridDemandaExibicaoObrigatoria());
		    if($achouDocExibicaoObrigatoria){
		        break;
		    }		    
		}

		if($achouDocExibicaoObrigatoria){
		    $indiceDocObrigatorio = $i;
		}		
		
		for($i = 0; $i < $tamanho; $i ++) {			
			$voAtual = new voDemandaTramitacao ();
			$voAtual->getDadosBanco ( $colecaoTramitacao [$i] );
			
			$sq = $voAtual->sq;
			
			if ($voAtual != null) {
				$htmlLINHADADOS = "<TR class='dados'> \n";				
				// Se passou de 10, adicionamos a classe CSS "linha-oculta" para esconder via JavaScript/CSS
				//Para ocular os dados normalmente PRIMEIRO o indice deve ser maior que o MAX
				//se TRUE segue:				
				//SE achou o doc obrigatorio, so oculta se o indice for depois daquele doc obrigatorio
				//caso contrario, como nao tem doc obrigatorio, pode ocultar normalmente
				$isIncluirDadosEmDivOculto = $i > $tamanhoMaximo && (!$achouDocExibicaoObrigatoria || $i > $indiceDocObrigatorio);
				if ($isIncluirDadosEmDivOculto) {
				        // Usamos style="display: none;" e uma classe comum para identificá-las depois
				        $htmlLINHADADOS = "<TR class='dadosoculto'> \n";
				        //echo '<tr class="linha-oculta" style="display: none;">';
				} 
				
				if (! $isDetalhamento) {
					$htmlLINHADADOS .= "<TD class='tabeladados'> \n";
					$htmlLINHADADOS .= getHTMLRadioButtonConsulta ( "rdb_tramitacao", "rdb_tramitacao", $i );
					$htmlLINHADADOS .= "</TD> \n";
				}				
				
				//$textoTram = truncarStringHTML($voAtual->textoTram,300, false);
				$despachotram = formatarTextoHTML($voAtual->textoTram);
				$textoTram = truncarStringHTMLComDivExpansivel($voAtual->getValorChaveHTML(),$despachotram,220, false);
				$respUNCT = $voAtual->nmUsuarioInclusao;				
				
				//$respUNCT = truncarStringHTML($respUNCT, 15, true);
				$arrayParam = array(null, $respUNCT, 15, true, false, "", 2);
				$respUNCT = truncarStringHTMLArray($arrayParam);
					/*$nmDiv = $pArray[0];
					$string = $pArray[1];
					$tamMAximo = $pArray[2];
					$usarReticencia = $pArray[3];
					$comDivExpansivel = $pArray[4];
					$corTextoTruncado = $pArray[5];
					$numMaximoPalavras = $pArray[6];*/
				
				$cdSetorDestino = $voAtual->cdSetorDestino;				
				$dsSetorDestino = dominioSetor::getDescricaoAtualizada($cdSetorDestino);
				//varDumpAdmin($dsSetorDestino);
				$dsSetorOrigem = dominioSetor::getDescricaoAtualizada($voAtual->cdSetorOrigem);
				$passouPelaEmpresa = $voAtual->cdSetorDestino == dominioSetor::$CD_SETOR_FORNECEDOR;
				$primeiraVez = true;
				if($passouPelaEmpresa && $primeiraVez){
					$primeiraVez = false;
					$id = voDemandaTramitacao::$ID_REQ_InPassouFornecedor;
					$htmlLINHADADOS .= getInputHidden($id, $id);
				}				
				
				if($isusuAdmin){
					//$link = getLinkPesquisaVO($voAtual);	
					$link = getImagemLinkLupaMenor($voAtual);
				}
				$htmlLINHADADOS .= "<TD class='tabeladados' nowrap>" . complementarCharAEsquerda ( $sq, "0", TAMANHO_CODIGOS ) . "$link</TD> \n";
				$htmlLINHADADOS .= "<TD class='tabeladados' nowrap>$dsSetorOrigem</TD> \n";
				$htmlLINHADADOS .= "<TD class='tabeladados' nowrap>$dsSetorDestino</TD> \n";
				$htmlLINHADADOS .= "<TD class='tabeladados' >" . $textoTram . "</TD> \n";				
				$htmlLINHADADOS .= "<TD class='tabeladados' >" 
					. dominioCaracteristicasDemandaTram::getDescricaoChaveArrayOuComSeparador($voAtual->inCaracteristicas) 
				. "</TD> \n";
				$htmlLINHADADOS .= getHtmlDocumento($voAtual, false, "tabeladadosalinhadocentro", false);	
				//getHtmlDocumento($voAtualDemandatram, $comDescricaoPorExtenso = false, $nmClassCelula="tabeladadosalinhadodireita", $exibirCodigoDocFormatado=true) {
				
				
				$seilink = $voAtual->prt;
				$seilink = getSEIExibicaoPadraoEconti($seilink);
				//getLinkSEI($seilink,$seilink);
 
				$htmlLINHADADOS .= "<TD class='tabeladados' nowrap>$seilink</TD> \n";
				$htmlLINHADADOS .= "<TD class='tabeladados'>" . $respUNCT . "</TD> \n";
				$htmlLINHADADOS .= "<TD class='tabeladados' nowrap>" . getData ( $voAtual->dtReferencia ) . "</TD> \n";
				$htmlLINHADADOS .= "<TD class='tabeladados'>" . getDataHora($voAtual->dhInclusao ) . "</TD> \n";
				
				$htmlLINHADADOS .= "</TR> \n";
				
				$sq ++;
				
				$isSetorAtual = $i == 0;
				// o setor origem vai ser o setor destino da ultima tramitacao
				//ATENCAo a ordenacao da consulta. O setor atual/origem serah o da ultima tramitacao em caso de ordenacao crescente. Caso contrario, sera o da primeira tramitacao.				
				if($isSetorAtual){
					//echo "setor atual é $voAtual->cdSetorDestino";
					$htmlLINHADADOS .= "<INPUT type='hidden' id='" . voDemandaTramitacao::$nmAtrCdSetorOrigem . "' name='" . voDemandaTramitacao::$nmAtrCdSetorOrigem . "' value='" . $voAtual->cdSetorDestino . "'> \n";
				}											

				$htmlLINHADADOSIniciais .= $htmlLINHADADOS;
			}
		}
						
		$html .= $htmlLINHADADOSIniciais;
						
		// Seleciona todas as linhas que possuem a classe "linha-oculta"
		/*$script = "function mostrarRestante() {		    
		    var linhasOcultas = document.querySelectorAll('.dadosoculto');
		    var btnMostrar = document.getElementById('btn-mostrar-mais');		    
		    // Faz um laço para exibir linha por linha mantendo a estrutura da tabela
		    linhasOcultas.forEach(function(linha) {
		        linha.style.display = 'table-row'; // 'table-row' garante que o alinhamento do HTML não quebre
		    });		        
		    
            // Esconde o botão de mostrar mais
		    btnMostrar.style.display = 'none';
		}";*/

		$html .= "</TBODY> \n";
		$html .= "</TABLE> \n";
		
		$numItensRestantes = $tamanho - ($tamanhoMaximo +1);
		if($achouDocExibicaoObrigatoria){
		    $numItensRestantes = $tamanho - ($indiceDocObrigatorio+1);
		}
		
		if($isIncluirDadosEmDivOculto && $numItensRestantes > 0){
		    $strMostrarMais = 'Mostrar mais ('.$numItensRestantes.' tramitações ocultas)';
		    $script = "function mostrarRestante() {
                var linhasOcultas = document.querySelectorAll('.dadosoculto');
                var btnMostrar = document.getElementById('btn-mostrar-mais');
            				        
                // Guarda quantos registros extras existem (extraído do texto atual ou do PHP)
                // Para simplificar, vamos apenas alternar o texto fixo ou ler o estado
                if (linhasOcultas.length === 0) return;
            				        
                // Verifica o estado da primeira linha para decidir se vai mostrar ou esconder
                if (linhasOcultas[0].style.display === 'none' || linhasOcultas[0].style.display === '') {
                    // Mostra todas as linhas
                    linhasOcultas.forEach(function(linha) {
                        linha.style.display = 'table-row';
                    });
                    // Altera o texto do botão
                    btnMostrar.innerHTML = 'Mostrar menos';
                } else {
                    // Esconde todas as linhas novamente
                    linhasOcultas.forEach(function(linha) {
                        linha.style.display = 'none';
                    });
                    // Restaura o texto original (pode customizar com o total se preferir)
                    btnMostrar.innerHTML = '$strMostrarMais';
                }
            }";
		    
		    $html .= '<div id="btn-mostrar-mais" onclick="mostrarRestante()" style="cursor: pointer; margin-top: 10px; color: blue; text-decoration: underline;">';
		    $html .= $strMostrarMais;
		    $html .= '</div>';
		    //$pArrayDiv = array("dados_expandir", $htmlLINHADADOSDiv, "Restante das tramitações");
		    //$html .= getDivHtmlExpansivelArray($pArrayDiv);
		    $html .= getTagHtmlJavaScript($script);
		}		
		
		$html .= "</DIV> \n";
		$html .= "</TH>\n";
		$html .= "</TR>\n";		
	}
	
	echo $html;
}

/**
 * monta a grid da tela de detalhamento demanda gestao
 * @param string $colecaoTramitacao
 * @param string $isDetalhamento
 */

function mostrarGridDemandaGestao($colecaoTramitacao, $isDetalhamento) {
	// var_dump($colecaoTramitacao);

	if (is_array ( $colecaoTramitacao )) {
		$tamanho = sizeof ( $colecaoTramitacao );
	} else {
		$tamanho = 0;
	}

	$html = "";
	$numregistros = 0;
	if ($tamanho > 0) {

		$numColunas = 8;

		$html .= "<TR>\n";
		$html .= "<TH class='textoseparadorgrupocampos' halign='left' colspan='4'>\n";
		$html .= "<DIV class='campoformulario' id='div_tramitacao'>&nbsp;&nbsp;Prazos\n";

		$html .= "<TABLE id='table_tabeladados' class='tabeladados' cellpadding='0' cellspacing='0'> \n";
		$html .= " <TBODY>  \n";
		$html .= "        <TR>    \n";
		if (! $isDetalhamento) {
			$numColunas ++;
			$html .= "<TH class='headertabeladados' width='1%'>&nbsp;&nbsp;X</TH>  \n";
		}
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Número</TH>   \n";
		$html .= "<TH class='headertabeladados' width='1%'>Destino</TH> \n";
		$html .= "<TH class='headertabeladados' >Despacho</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>PRT/SEI</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Usuário</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Dt.Início</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Dt.Fim</TH> \n";
		$html .= "<TH class='headertabeladados' width='1%' nowrap>Prazo</TH> \n";
		$html .= "</TR> \n";

		$sq = 1;

		$dominioSetor = new dominioSetor ();
		for($i = 0; $i < $tamanho; $i ++) {
				
			$voAtual = new voDemandaTramitacao ();
			$voAtual->getDadosBanco ( $colecaoTramitacao [$i] );
				
			$sq = $voAtual->sq;

			$prazo = $colecaoTramitacao [$i][filtroConsultarDemandaGestao::$NmColNuTempoVida];
			$prazototal += $prazo;
			//exibe apenas as tramitacoes com prazo acima de zero
			//if ($voAtual != null && $prazo > 0) {
			if ($voAtual != null) {
				$numregistros = $numregistros + 1;
				$html .= "<TR class='dados'> \n";

				if (! $isDetalhamento) {
					$html .= "<TD class='tabeladados'> \n";
					$html .= getHTMLRadioButtonConsulta ( "rdb_tramitacao", "rdb_tramitacao", $i );
					$html .= "</TD> \n";
				}


				//$textoTram = truncarStringHTML($voAtual->textoTram, 300);
				$textoTram = truncarStringHTMLComDivExpansivel($voAtual->getValorChaveHTML(),$voAtual->textoTram,220, false);
				$dataEntrada = $colecaoTramitacao [$i][filtroConsultarDemandaGestao::$NmColDtReferenciaEntrada];
				$dataSaida = $colecaoTramitacao [$i][filtroConsultarDemandaGestao::$NmColDtReferenciaSaida];
				
				$html .= "<TD class='tabeladados' nowrap>" . complementarCharAEsquerda ( $sq, "0", TAMANHO_CODIGOS ) . "</TD> \n";
				$html .= "<TD class='tabeladados' nowrap>" . $dominioSetor->getDescricao ( $voAtual->cdSetorDestino ) . "</TD> \n";
				$html .= "<TD class='tabeladados' >" . $textoTram . "</TD> \n";
				$html .= "<TD class='tabeladados' nowrap>" . $voAtual->prt . "</TD> \n";
				$html .= "<TD class='tabeladados' nowrap>" . $voAtual->nmUsuarioInclusao . "</TD> \n";
				$html .= "<TD class='tabeladados' nowrap>" . getData ( $dataEntrada ) . "</TD> \n";
				$html .= "<TD class='tabeladados' nowrap>" . getData ( $dataSaida ) . "</TD> \n";
				$html .= "<TD class='tabeladadosalinhadodireita' nowrap>" . complementarCharAEsquerda($prazo, "0", constantes::$TAMANHO_CODIGOS_SAFI) . "</TD> \n";

				$html .= "</TR> \n";

				$sq ++;

				$isSetorAtual = $i == 0;
				// o setor origem vai ser o setor destino da ultima tramitacao
				//ATENCAo a ordenacao da consulta. O setor atual/origem serah o da ultima tramitacao em caso de ordenacao crescente. Caso contrario, sera o da primeira tramitacao.
				if($isSetorAtual){
					//echo "setor atual é $voAtual->cdSetorDestino";
					$html .= "<INPUT type='hidden' id='" . voDemandaTramitacao::$nmAtrCdSetorOrigem . "' name='" . voDemandaTramitacao::$nmAtrCdSetorOrigem . "' value='" . $voAtual->cdSetorDestino . "'> \n";
				}
			}
		}
		$html .= "<TR> \n";
		$html .= "<TD class='totalizadortabeladadosalinhadodireita' colspan=";
		$html .= $numColunas - 1 . ">Prazo Total</TD> \n";
		$html .= "<TD class='totalizadortabeladadosalinhadodireita' >". complementarCharAEsquerda($prazototal, "0", constantes::$TAMANHO_CODIGOS_SAFI). " </TD> \n";
		$html .= "</TR>\n";
		$html .= "<TR> \n";
		$html .= "<TD class='totalizadortabeladadosalinhadodireita' colspan=$numColunas>Total de registro(s) na página: $numregistros</TD> \n";
		$html .= "</TR>\n";
		
		$html .= "</TBODY> \n";
		$html .= "</TABLE> \n";
		$html .= "</DIV> \n";
		$html .= "</TH>\n";
		$html .= "</TR>\n";

	}

	echo $html;
}

function mostrarGridDemandaContrato($colecaoTramitacao, $isDetalhamento, $comDadosDemanda = true, $comDivExpansao = false) {
	// var_dump($colecaoTramitacao);	
	if (is_array ( $colecaoTramitacao )) {
		$tamanho = sizeof ( $colecaoTramitacao );
	} else {
		$tamanho = 0;
	}

	$html = "";
	if ($tamanho > 0) {

		$numColunas = 11;
		if($comDadosDemanda){
			$numColunas --;
		}

		$html .= "<TR>\n";
		$html .= "<TH class='textoseparadorgrupocampos' halign='left' colspan='4'>\n";
		
		$htmlDiv .= "<TABLE id='table_tabeladados' class='tabeladados' cellpadding='0' cellspacing='0'> \n";
		$htmlDiv .= " <TBODY>  \n";
		$htmlDiv .= "        <TR>    \n";
		if (! $isDetalhamento) {
			$numColunas ++;
			$htmlDiv .= "<TH class='headertabeladados' width='1%'>&nbsp;&nbsp;X</TH>  \n";
		}
		$htmlDiv .= "<TH class='headertabeladados' width='1%'>Ano</TH>   \n";
		$htmlDiv .= "<TH class='headertabeladados' width='1%'>Dem.</TH> \n";
		$htmlDiv .= "<TH class='headertabeladados' width='1%'>Tram.</TH> \n";
		// $htmlDiv .= "<TH class='headertabeladados' width='1%'>Origem</TH> \n";
		// $htmlDiv .= "<TH class='headertabeladados' width='1%'>Destino</TH> \n";
		$htmlDiv .= "<TH class='headertabeladados' width='1%'>Tipo</TH> \n";		
		if($comDadosDemanda){			
			$htmlDiv .= "<TH class='headertabeladados' width='30%'>Título</TH> \n";
		}
		$htmlDiv .= "<TH class='headertabeladados' width='90%'>Despacho</TH> \n";
		$htmlDiv .= "<TH class='headertabeladados' width='1%' >Anexo</TH> \n";
		$htmlDiv .= "<TH class='headertabeladados' width='1%' >Usuário</TH> \n";
		$htmlDiv .= "<TH class='headertabeladados' width='1%' >Referência</TH> \n";
		$htmlDiv .= "</TR> \n";

		$sq = 1;

		$dominioSetor = new dominioSetor ();
		for($i = 0; $i < $tamanho; $i ++) {
				
			$voAtual = new voDemandaTramitacao ();
			$voAtual->getDadosBanco ( $colecaoTramitacao [$i] );
			$sq = $voAtual->sq;
							
			if ($voAtual != null) {
				$tipo = dominioTipoDemanda::getDescricaoStatic($voAtual->tipo);
				$dsTpDemandaContrato = $voAtual->tpDemandaContrato;
				$dsTpDemandaContrato = dominioTipoDemandaContrato::getDescricaoColecaoChave($dsTpDemandaContrato, false, dominioTipoDemandaContrato::getColecaoAntiga());
				if($voAtual->tpDemandaContrato != null){
					$tipo = $tipo ."<br>". $dsTpDemandaContrato;
				}
				
				$htmlDiv .= "<TR class='dados'> \n";

				if (! $isDetalhamento) {
					$htmlDiv .= "<TD class='tabeladados'> \n";
					$htmlDiv .= getHTMLRadioButtonConsulta ( "rdb_tramitacao", "rdb_tramitacao", $i );
					$htmlDiv .= "</TD> \n";
				}

				$htmlDiv .= "<TD class='tabeladados' nowrap>" . $voAtual->ano . "</TD> \n";
				$htmlDiv .= "<TD class='tabeladados' nowrap>" . complementarCharAEsquerda ( $voAtual->cd, "0", TAMANHO_CODIGOS ) . "</TD> \n";
				$htmlDiv .= "<TD class='tabeladados' nowrap>" . complementarCharAEsquerda ( $voAtual->sq, "0", TAMANHO_CODIGOS ) . "</TD> \n";
				//$htmlDiv .= "<TD class='tabeladados' nowrap>" . $dominioSetor->getDescricao ( $voAtual->cdSetorOrigem ) . "</TD> \n";
				//$htmlDiv .= "<TD class='tabeladados' nowrap>" . $dominioSetor->getDescricao ( $voAtual->cdSetorDestino ) . "</TD> \n";				
				$htmlDiv .= "<TD class='tabeladados'>$tipo</TD> \n";
				if($comDadosDemanda){
					$htmlDiv .= "<TD class='tabeladados'>" .  mb_strtolower($voAtual->texto) . "</TD> \n";
				}
				$htmlDiv .= "<TD class='tabeladados' >" . mb_strtolower($voAtual->textoTram) . "</TD> \n";
				
				$htmlDiv .= getHtmlDocumento($voAtual, false);				

				$htmlDiv .= "<TD class='tabeladados'>" . $voAtual->nmUsuarioInclusao . "</TD> \n";
				$htmlDiv .= "<TD class='tabeladados'>" . getData ( $voAtual->dtReferencia) . "</TD> \n";

				$htmlDiv .= "</TR> \n";

				$sq ++;
			}
		}
		
		$htmlDiv .= "<TR>\n
		<TD class='totalizadortabeladadosalinhadodireita' colspan=$numColunas> Total registros: $i </TD>\n
		</TR>\n";
		

		$htmlDiv .= "</TBODY> \n";
		$htmlDiv .= "</TABLE> \n";
		
		$titulo = "&nbsp;&nbsp;Anexos/Demandas";
		$idDiv = "div_tramitacao";
		
		if($tamanho > 0){
			if(!$comDivExpansao){
				$html .= "<DIV class='campoformulario' id='$idDiv'>$titulo\n";
				$html .= $htmlDiv;
				$html .= "</DIV> \n";
			}else{
				$pArray = array($idDiv, $htmlDiv, $titulo);
				$html .= getDivHtmlExpansivelArray($pArray);
			}
		}else{
			$html .= "Sem tramitações";
		}
				
		$html .= "</TH>\n";
		$html .= "</TR>\n";
	}

	echo $html;
}
	
function getEmailConvocacaoAssinatura($registro, $isAssinaturaSEI=false, $isEmailSEIAtualizado=false){

 	$vocontratoinfo = new voContratoInfo();
 	$vocontratoinfo->getDadosBanco($registro);
 	
 	$vocontrato = new vocontrato();
 	$vocontrato->getDadosBanco($registro);
 	$dbcontrato = new dbcontrato();
 	
 	$vodemanda = new voDemanda();
 	$vodemanda->getDadosBanco($registro);
 	
 	/*if(!isContratoValido($vocontrato))
 		throw new excecaoAtributoInvalido("Demanda sem contrato. Verifique o contrato da demanda.");*/
 	
 	if(isContratoValido($vocontrato)){	 	
	 	try{
		 	$colecao = $dbcontrato->consultarContratoPorChave($vocontrato, false);
		 	$registrocontrato = $colecao[0];
		 	$vocontrato->getDadosBanco($registrocontrato);
	 	}catch (excecaoChaveRegistroInexistente $ex){
	 		throw new excecaoChaveRegistroInexistente("Inclua o termo em questão na função de contratos."); 		
	 	}
	 	
	 	$codigoContratoCompleto = getTextoHTMLNegrito(getCodigoContratoPublicacao($vocontrato));
 	}else{
 		$retorno = getTextoEmailAConfirmar("ATENÇÃO: CONVOCAÇÃO POR EMAIL SEM CONTRATO REGISTRADO");
 	}
 	
 	//$codigoContrato = getCodigoContratoFormatadoEmail($registro);
 	
 	//$codigoContrato = formatarCodigoContrato($vocontratoinfo->cdContrato, $vocontratoinfo->anoContrato, $vocontratoinfo->tipo);
 	
 	$dsPessoa = $registro[vopessoa::$nmAtrNome];
 	$inCaracteristicasPessoa = $registrocontrato[vopessoa::$nmAtrInCaracteristicas];
 	
 	$isAssinanteInternoSEI = existeItemNoArrayOuString(dominioPessoaCaracteristicas::$CD_FORNECEDOR_INTERNO, $inCaracteristicasPessoa);
 	
 	$a_preencher = "XXXXXXX";
 	$numSEI = $vodemanda->prt;
 	if(!isAtributoValido($numSEI)){
 		$numSEI = $a_preencher;
 	}else{
 		//echo $numSEI;
 		//$numSEI = getSEIExibicaoPadraoEconti($numSEI, true,null, "", $classlink);
 		$numSEI = getSEIExibicaoPadraoEconti($numSEI, true); 		 
 	}
 	$str_confirmar = getTextoEmailAConfirmar();
	
	$pArrayCamposSubstituicao = array($vocontrato, $vocontratoinfo, $dsPessoa, $numSEI, $str_confirmar, $isEmailSEIAtualizado, $isAssinanteInternoSEI);
	if($isAssinaturaSEI || $isAssinanteInternoSEI){
		$retorno .= getCorpoEmailAssinaturaSEI($pArrayCamposSubstituicao);
	}else{
		$retorno .= getCorpoEmailAssinatura($pArrayCamposSubstituicao);
	}
	
	$emailGestor = $registro[filtroManterContratoInfo::$NmColEmailGestor];
	//varDumpAdmin($emailGestor);
	
	if(isAtributoValido($emailGestor)){
	    $emailGestor = getEmailArrayFormatado($emailGestor);
	    $emailGestorstr = getArrayComoStringCampoSeparador($emailGestor, ";");
	    $retorno .= "<br><br>" . getTextoHTMLDestaqueAmarelo("ATENÇÃO: Recomenda-se incluir na convocação para assinatura os emails do gestor contratual a seguir: $emailGestorstr", "red");
	}
	    
	return $retorno;
}

function getDataLimiteAssinaturaDigital($dtInicioVigencia){
	return somarOuSubtrairDias($dtInicioVigencia, 1, "-", false);
}

function getCorpoEmailAssinatura($pArrayCamposSubstituicao){
	
	$vocontrato = $pArrayCamposSubstituicao[0];
	$vocontratoinfo = $pArrayCamposSubstituicao[1];
	$dsPessoa = $pArrayCamposSubstituicao[2];
	$numSEI = $pArrayCamposSubstituicao[3];
	$str_confirmar = $pArrayCamposSubstituicao[4];
	
	$codigoContratoCompleto = getTextoHTMLNegrito(getCodigoContratoPublicacao($vocontrato));
	
	$dtInicioVigencia = getData($vocontrato->dtVigenciaInicial);
	$isVigenciaAPartirAssinatura = $dtInicioVigencia == null;
	if($dtInicioVigencia == null){
		$dtAssinaturaDigital = $dtInicioVigencia = $str_confirmar;
		$dtInicioVigencia = "<u>SUA ASSINATURA</u>" . $dtInicioVigencia;
	}else{		
		//$dtAssinaturaDigital = somarOuSubtrairDias($dtInicioVigencia, 1, "-", false);
		$dtAssinaturaDigital = getDataAssinaturaLimite($vocontrato);
	}	

	$retorno = "<br>A ".getTextoHTMLNegrito($dsPessoa).",
	<br><br>
	ASSUNTO: ".getTextoHTMLNegrito("ASSINATURA DO $codigoContratoCompleto")."
	<br><br>Ref. SEI nº $numSEI"	
		. "<br><br><br>Prezado(s) Senhor(es),<br><br><br>
		A Gerência de Contratos da Secretaria da Fazenda-PE, vem, por este e-mail, encaminhar para assinatura o supramencionado contrato, em anexo 'pdf',
		cujo objeto é ".getTextoHTMLNegrito($vocontrato->objeto)."$str_confirmar, com vigência a partir de ".getTextoHTMLNegrito($dtInicioVigencia).".
	
	<br><br>Solicitamos que sejam ".getTextoHTMLNegrito("IMPRESSAS 02(duas) vias").", assinadas e rubricadas pelo representante legal, no prazo de até ".getTextoHTMLNegrito("10(dez) dias")."
	contados a partir do recebimento do presente email, sendo posteriormente devolvidas pelos Correios ou protocoladas na  recepção do prédio desta SEFAZ,
	situada na Av. Cruz Cabugá, N° 1419, Térreo, Santo Amaro, Recife/PE, CEP.: 50.040-000, no horário de atendimento presencial ".getTextoHTMLNegrito("excepcional: 9h as 15h.");
	
	$retorno .= getTextoReforcoGarantia($vocontratoinfo);
	
	try{
		//echooAdmin($dtInicioVigencia);
		//$isDataRetroativa = isDataRetroativa($dtInicioVigencia);
		$isDataRetroativa = isDataRetroativa($dtAssinaturaDigital);
		if(isDataValidaNaoVazia($dtAssinaturaDigital) && !$isDataRetroativa){
			$retorno .= "<br><br>Permite-se o uso da assinatura digital, desde que sejam também encaminhados os meios necessários
			à autenticação do documento digital.$str_confirmar";
					
			$retorno .= getTextoDataAssinaturaDigital($dtAssinaturaDigital);
		}
	
	}catch (excecaoAtributoInvalido $ex){
		if(!$isVigenciaAPartirAssinatura){
			$retorno .= getTextoHTMLDestacado("<br><br>*****ATENÇÃO: verifique a data de início de vigência do contrato.*****<br><br>");
		}
	}
	//echo compararDatas($dthtmlassinatura, getDataHoje()) . " $dthtmlassinatura  e " . getDataHoje();
	
	$retorno .= "<br><br>Favor acusar recebimento, devolvendo a via assinada junto com os documentos que comprovem a legitimidade da representação legal do procurador assinante.";
	
	$sublinhado = getTextoHTMLDestacado("o número do SEI", "black", true);
	$retorno .= getTextoHTMLNegrito("<br><br>Para um melhor atendimento, ao comparecer a este setor para recolhimento da via contratual, favor trazer, em mãos, $sublinhado a que se refere a presente demanda.");
	
	$retorno .= "<br><br>Atenciosamente,";
	
	return $retorno;
}

function getCorpoEmailAssinaturaSEI($pArrayCamposSubstituicao){

	$vocontrato = $pArrayCamposSubstituicao[0];
	$vocontratoinfo = $pArrayCamposSubstituicao[1];
	$dsPessoa = $pArrayCamposSubstituicao[2];
	$numSEI = $pArrayCamposSubstituicao[3];
	$str_confirmar = $pArrayCamposSubstituicao[4];
	$isEmailSEIAtualizado = $pArrayCamposSubstituicao[5];
	$isAssinanteInternoSEI = getAtributoComoBooleano($pArrayCamposSubstituicao[6]);

	$codigoContratoCompleto = getTextoHTMLNegrito(getCodigoContratoPublicacao($vocontrato));
	
	$dtInicioVigenciaBanco = $vocontrato->dtVigenciaInicial;
	$dtInicioVigencia = getData($dtInicioVigenciaBanco);
	//$vocontrato = new vocontrato();
	
	/*if(isDataValidaHtml($vocontrato->dtAssinatura)){
		throw new excecaoGenerica("Contrato já assinado. Não permitida nova assinatura pelo SEI.|". $vocontrato->getCodigoContratoFormatado(true));
	}*/
	//echo "especie " . $vocontrato->cdEspecie;
	$isRERRA = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RERRATIFICACAO;
	$caracteristicas = $vocontrato->inCaracteristicas;
	$naovalidadata = isAtributoValido($caracteristicas) 
		&& (existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_NAO_VALIDA_DATA, $caracteristicas)||existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_CONVALIDADO, $caracteristicas));
	/*if(!$naovalidadata && isDataValidaNaoVazia($dtInicioVigenciaBanco) && isDataRetroativa($dtInicioVigencia) && !$isRERRA){
		throw new excecaoGenerica("Contrato retroativo: assinatura não permitida no SEI. Início de vigência é $dtInicioVigencia.<br>Verifique se o termo da demanda ou a data de vigência estão corretos.|". $vocontrato->getCodigoContratoFormatado(true));
	}*/
	
	$isVigenciaAPartirAssinatura = $dtInicioVigencia == null;
	if($dtInicioVigencia == null){
		$dtAssinaturaDigital = $dtInicioVigencia = $str_confirmar;
		$dtInicioVigencia = "<u>SUA ASSINATURA</u>" . $dtInicioVigencia;
	}else{
		$dtAssinaturaDigital = $dtInicioVigencia;
		//somente o contrato mater permite que a assinatura seja igual ao inicio da vigencia
		/*if($vocontrato->cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
			$dtAssinaturaDigital = somarOuSubtrairDias($dtInicioVigencia, 1, "-", false);
		}*/		
		$dtAssinaturaDigital = getDataAssinaturaLimite($vocontrato);		
	}
	
	$linkATI = "http://www.portaisgoverno.pe.gov.br/web/site-ati/cadusuarioorgao";
	$linkDeclaracao = "http://www.portaisgoverno.pe.gov.br/c/document_library/get_file?uuid=b4cecfd0-b36b-4b4a-894a-cd8f0facd21e&groupId=20653";
	
	$nomeSEI = "Sistema Eletrônico de Informação-SEI";
	$retorno = "<br>A ".getTextoHTMLNegrito($dsPessoa).",
	<br><br>
	ASSUNTO: ".getTextoHTMLNegrito("ASSINATURA DO $codigoContratoCompleto")."
	<br><br>Ref. SEI nº $numSEI"				
		. "<br><br><br>A Gerência de Contratos-".dominioSetor::$DS_SETOR_GEAC."/SEFAZ, vem, por meio deste, convocar para a assinatura do termo supramencionado, cujo objeto é ".getTextoHTMLNegrito($vocontrato->objeto)
		."$str_confirmar, com vigência a partir de ".getTextoHTMLNegrito($dtInicioVigencia);
		
		$vopessoa = getVOPessoaContratadaContrato($vocontrato, true); 
		$isEmpresaAssinaPeloSEI = isContratadaAssinaPeloSEI($vopessoa); 
		if($isAssinanteInternoSEI || ($isEmpresaAssinaPeloSEI && $isEmailSEIAtualizado)){
			//$vopessoa = new vopessoa();
			$email = $vopessoa->emailSEI;
			$email = getStringListaEmailExpandida($email);
			$dadosSEI = getTextoHTMLDestacado($email);
			if(!$isAssinanteInternoSEI){
				$retorno .= ", já disponível no <b>$nomeSEI</b>, conforme cadastro já realizado anteriormente, cujo email assinante é <b><u>'$dadosSEI'</u></b>.";
			}else{
				$retorno .= ", já disponível no <b>$nomeSEI</b>, e liberado para o(s) setor(es) competente(s).";
			}
			
			$informarLink = true;
		}else{					
			$retorno .= ", fazendo-se necessário o cadastro no <b>$nomeSEI</b>, de acordo com os seguintes passos:";			
			$msgPasso1 = "1.	Se o responsável pela assinatura já possuir cadastro no sistema, deve apenas responder este email indicando 'nome' e 'email' do 
			responsável pela assinatura do termo em questão no SEI, <u>ignorando os passos, a seguir, que se referem exclusivamente ao cadastro</u></b>.";
			$msgPasso1 = getTextoEmailAConfirmar($msgPasso1, false);
			
			$retorno .= "<b><br><br>$msgPasso1";  
	
			$retorno .=  "<b><br><br>2.	Caso contrário, o responsável pela assinatura deve realizar o cadastro de usuário externo ao SEI no site da ATI</b>: 
			<br>	a.Ir em ".getTextoLink($linkATI,$linkATI)." ;
			<br>	b.Selecionar o órgão ao qual tem seu processo vinculado (nosso caso: SEFAZ);
			<br>	c.Para se cadastrar, ir em: 'Clique aqui se você ainda não está cadastrado';
			
			<b><br><br>3.	Após o cadastro, o responsável receberá um e-mail automático solicitando a documentação necessária, dentre as quais</b>:
			<br>	a.Cópia de comprovante de residência;
			<br>	b.Cópias de RG e CPF ou de outro documento de identidade no qual conste o CPF;
			<br>	c.Termo de Declaração de Concordância e Veracidade preenchido e assinado, no link ".getTextoLink($linkDeclaracao,$linkDeclaracao).";"
				. getTextoHTMLDestacado("<br><br>ATENÇÃO: DESCONSIDERAR as informações contidas no e-mail automático de orientação enviado pelo SEI, após o envio do formulário, a respeito da entrega da documentação, cujas regras a serem seguidas estão detalhadas no item a seguir")
				
				. "<b><br><br>4.	Os documentos necessários devem ser enviados como anexos em RESPOSTA A ESTE EMAIL.</b>"
		
				. "<b><br><br>5.	O responsável deve aguardar novo contato indicando as instruções para assinatura.</b>";
		}
		
		if(!isAtributoValido($dtAssinaturaDigital)){
			$msg  = getTextoHTMLDestacado("<br><br>*****ATENÇÃO: verifique a data de início de vigência do contrato.*****<br><br>");
			throw new excecaoAtributoInvalido($msg);
		}
		
		if(!$isVigenciaAPartirAssinatura && !$isRERRA){
			$isconvalidado = isTermoConvalidado($vocontrato);
			if($isconvalidado){
				$msgComplementar = getTextoHTMLSublinhado("*TERMO CONVALIDADO");
			}
			$retorno .= getTextoDataAssinaturaDigital($dtAssinaturaDigital,$msgComplementar);
		}
		
		$retorno .= getTextoReforcoGarantia($vocontratoinfo);
		
		$retorno .= "<br><br><u>Havendo qualquer erro ou impedimento, favor nos informar, em resposta A TODOS, por este email</u>.";
		
		$linkSEIExterno = "https://sei.pe.gov.br/sei/controlador_externo.php?acao=usuario_externo_logar&id_orgao_acesso_externo=37";
		
		$str2Via = getTextoHTMLDestacado("INCLUSIVE COMO ACESSO À 2 VIA, após assinado por completo");
		$msgAcessoAlternativo = "<br><br>*Não obstante o envio automático do email pelo sistema SEI, informando a liberação do documento para assinatura, ";
		$msgAcessoAlternativo .= "o responsável poderá acessá-lo através deste " . getTextoLink("link", $linkSEIExterno) . ", $str2Via . ";
		
		if($informarLink){
			$retorno .= getTextoHTMLNegrito($msgAcessoAlternativo);
		}
		
		//$retorno .= "<br><br>Atenciosamente,";		
		//$retorno .= "<br><br>" . voMensageriaRegistro::getMensagemAtenciosamente(null, null, null, isUsuarioAdmin());
		$retorno .= "<br><br>" . voMensageriaRegistro::getMensagemAtenciosamente();

	return $retorno;
}

function getTextoReforcoGarantia($vocontratoinfo){
	if($vocontratoinfo->inTemGarantia == "S"){
		$retorno = "<br><br>Por oportuno, informamos que será necessária a PRESTAÇÃO (ou REFORÇO, se acréscimo) ".getTextoHTMLNegrito("DA GARANTIA CONTRATUAL").",
				conforme previsão editalícia, devendo esta ser apresentada no prazo de até ".getTextoHTMLNegrito("10(dez) dias úteis").", <b>salvo outro prazo definido no edital/contrato e/ou anexos</b>.";
	}
	
	return 	$retorno;
}

function isDemandaContratoModificacaoObrigatorio($vodemanda){
	if($vodemanda->tpDemandaContrato == null){
		throw new excecaoAtributoInvalido("tpDemandaContrato nao pode ser nulo.");		
	}	
	return dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador(array_keys(dominioTipoDemandaContrato::getColecaoDemandaContratoExecucaoObrigatorioSemProrrog()), $vodemanda->tpDemandaContrato);
}

function getTextoHTMLInformacoesDemandas($colecao, $cor="blue", $sublinhado = false, $cordefundo=null, $voDemandaExcludente=null){
    return getTextoHTMLInformacoesDemandasArray($colecao, $cor, $sublinhado, $cordefundo, $voDemandaExcludente)[0];    
}
function getTextoHTMLInformacoesDemandasArray($colecao, $cor="blue", $sublinhado = false, $cordefundo=null, $voDemandaExcludente=null){
	if($voDemandaExcludente != null){
		//$voDemandaExcludente = new voDemanda();
		$chaveexcludente = $voDemandaExcludente->getValorChavePrimaria();
	}
	if(!isColecaoVazia($colecao)){			
		foreach ($colecao as $registro){			
			$vodemanda = new voDemanda();
			$vodemanda->getDadosBanco($registro);
			$chave = $vodemanda->getValorChavePrimaria();			
			//echooAdmin("'$chaveexcludente' != '$chave'");
			if($chaveexcludente != $chave){
				$destacar = false;
				$setorAtual = $registro[voDemanda::$nmAtrCdSetorAtual];
				
				if(isAtributoValido($setorAtual)){
				    $destacar = $setorAtual == dominioSetor::$CD_SETOR_GEAC && !isDemandaReajustamentoNaoNumerado($vodemanda, false);
					$setorAtual = dominioSetor::getDescricao($setorAtual);					
					$setorAtual = "($setorAtual)";
										
					if($destacar){
					   $temdemandaParaCumular = true;
					}
				}
				$texto = $vodemanda->getMensagemComplementarTelaSucesso($registro).$setorAtual;
				if($destacar){
					$texto = getTextoHTMLDestacado($texto,$cor , false, $cordefundo);
				}				
				$retorno .= "<br>$texto"
				. getLinkPesquisa ( "../".$vodemanda::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $vodemanda->getValorChaveHTML());
				
				$vocontrato = $vodemanda->getContrato();
				$isMater = isMaterContrato($vocontrato, $vodemanda);
				//se for MATER, insere a data de assinatura do mater para ser usada como validacao na tela de inclusao de demanda
				if($isMater){
				    //como a colecao para info adicionais na tela de demanda se refere a demandas ainda em aberto NAO ASSINADAS
				    //a regra eh que a data de assinatura aqui SEJA SEMPRE NULA
				    $dtAssinaturaMater = $vocontrato->dtAssinaturaSQL;
				    $retorno .= getInputHidden(vocontrato::$ID_REQ_DTASSINATURA_MATER, vocontrato::$ID_REQ_DTASSINATURA_MATER, $dtAssinaturaMater);
				    $retorno .= getInputHidden(voDemanda::$ID_REQ_IdDemanda, voDemanda::$ID_REQ_IdDemanda, $vodemanda->getIdDemanda());
				    
				    if(isAtributoValido($dtAssinaturaMater)){
				        $retorno .= "<br>".getTextoHTMLDestacado("Data de assinatura DO MATER deveria ser NULA. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR,$cor , false, $cordefundo);
				    }				    
				}
			}
		}	
	}
	return array($retorno, $temdemandaParaCumular);
} 

function validaSEIExistente($SEI){
	$retorno = "";
	if($SEI != null){
		
		$SEI = voDemandaTramitacao::getNumeroPRTSemMascara($SEI);
		$filtro = new filtroManterDemanda(false);
		//$filtro->inDesativado = constantes::$CD_NAO;
		$filtro->setCdHistorico(constantes::$CD_NAO, new voDemanda());
		$filtro->vodemanda->prt = $SEI;
		$filtro->vodemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER;
		$filtro->cdAtrOrdenacao = voDemanda::$nmAtrAno . " DESC, " . voDemanda::$nmAtrCd . " DESC ";
		//$filtro->vodemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER;

		$db = new dbDemanda();
		$colecao = $db->consultarTelaConsulta(new voDemanda(), $filtro);
		if(!isColecaoVazia($colecao)){
			$numDemandaMATER = 0;
			$retorno = getTextoHTMLDestacado("Demanda SEI existente. <u>UTILIZE-A SE SE TRATAR DO MESMO 'EVENTO'</u>.", "red", false);
			
			foreach ($colecao as $registro){
				$vodemanda = new voDemanda();
				$vodemanda->getDadosBanco($registro);
				
				$vocontratotemp = new vocontrato();
				$vocontratotemp->getDadosBanco($registro);
				
				if($vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO 
						&& existePeloMenosUmItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_MATER, $vodemanda->tpDemandaContrato)
						&& $vocontratotemp->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
							$numDemandaMATER++;
				}
				
				//varDumpAdmin($vodemanda);
				//varDumpAdmin(existePeloMenosUmItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_MATER, $vodemanda->inCaracteristicas));
				
				$retorno .= "<br>". getTextoHTMLDestacado($vodemanda->getMensagemComplementarTelaSucesso($registro), "blue", false) 
					. getLinkPesquisa ( "../".$vodemanda::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $vodemanda->getValorChaveHTML() );				
			}
			
			if($numDemandaMATER > 1){
				$msgcomplementar = voMensageria::getMsgHTMLVariosContratosMATER();
				$retorno .= "<br>$msgcomplementar";
				$retorno .= getInputHidden(voDemanda::$ID_REQ_ALERTA_COMPLEMENTAR, voDemanda::$ID_REQ_ALERTA_COMPLEMENTAR, voMensageria::$MSG_SEI_VARIOS_CONTRATOS);
				//varDumpAdmin($retorno);
			}
			//$retorno .= getTagHTMLAbreJavaScript() . "alert(1);" . getTagHTMLFechaJavaScript(); 
		}

	}
	return $retorno;
}

function isDemandaContratoAssinado($voDemanda){
	return existePeloMenosUmItemNoArrayOuString(dominioFaseDemanda::getColecaoFaseContratoAssinado(), $voDemanda->fase);
}

function getTextoEmailAConfirmar($texto="[CONFIRMAR", $comTrechoRemoverAposConfirmacao=true){
	if($comTrechoRemoverAposConfirmacao){
		$comTrechoAremover = ", REMOVENDO ESSE TRECHO APÓS A CONFIRMAÇÃO]";
	}
	return getTextoHTMLDestacado($texto . $comTrechoAremover, "red", false, "amarelo");
}

function getTextoDataAssinaturaDigital($dtAssinaturaDigital, $msgComplementar=null){
	if(isAtributoValido($msgComplementar)){
		$msgComplementar = " ($msgComplementar)";		
	}
	return getTextoHTMLDestacado("<br><br>ATENÇÃO$msgComplementar"). "<b>: sob pena de inadmissibilidade, a assinatura digital deve ocorrer até "
				.getTextoHTMLDestacado($dtAssinaturaDigital)
				."</b>." 
				. getTextoEmailAConfirmar();
}

function getTextoConfirmacaoData(){
	return getTextoHTMLDestacado("[NÃO HAVENDO DATA PRE-ESTABELECIDA, REMOVER TODO O TRECHO QUE MENCIONA A DATA EM QUESTÃO]", "red", false, "amarelo");
}

function getVODemandaPorContrato($vocontrato, $levantaExcecao = false, $situacaodemanda=null){
	if($vocontrato != null){
			$db = new dbDemanda();
			$vodemanda = new voDemanda();
			$filtro = new filtroManterDemanda(false);
			//$filtro->voPrincipal= $vodemanda;
			//varDumpAdmin($vocontrato);
			
			$vocontratoConsultar = vocontrato::getVOApenasComChave($vocontrato);			
			//varDumpAdmin($vocontratoConsultar);
			$filtro->vocontrato = $vocontratoConsultar;			
			$filtro->situacaoExceto = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
			$filtro->setCdHistorico(constantes::$CD_NAO, $vodemanda);
			$vodemanda->situacao = $situacaodemanda; 
			$filtro->vodemanda = $vodemanda;
			//var_dump($voTemp);
			$colecao = $db->consultarTelaConsulta($vodemanda, $filtro);
			//var_dump($colecao);
			if(isColecaoVazia($colecao)){
				if($levantaExcecao){
					throw new excecaoGenerica("DEMANDA INEXISTENTE! Verifique se a demanda relacionada ao termo foi incluída corretamente na função '".voDemanda::getTituloJSP()."'"
							."|Contrato:" . $vocontrato->getCodigoContratoFormatado(true) . ".");						
				}else{
					$registrobanco = null;
				}
			}else if(sizeof($colecao) >= 1){
				$registrobanco = $colecao[0];
				if($levantaExcecao && sizeof($colecao) > 1){
					throw new excecaoGenerica("Há mais de uma demanda para o termo em questão. Regularize-as. |Contrato:" . $vocontrato->getCodigoContratoFormatado(true) . ".");
				}				
			}
			
			if($registrobanco != null){
				$vodemanda = new voDemanda();
				$vodemanda->getDadosBanco($registrobanco);
				$retorno = $vodemanda;				
			}
	}
			
	return $retorno;
}

/**
 * 
 * @param string $sei
 * @param string $situacaodemanda
 * @param boolean $levantarExcecao 
 * @return voDemanda
 */
function getVODemandaPorSEI($sei, $situacaodemanda=null, $levantarExcecao = true){
    if(isAtributoValido($sei)){
        $db = new dbDemanda();
        $vodemanda = new voDemanda();
        $vodemanda->prt = $sei;        
        if(!isAtributoValido($situacaodemanda)){
            $situacaodemanda = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER;
        }
        $vodemanda->situacao = $situacaodemanda;
        
        $filtro = new filtroManterDemanda(false);
        $filtro->setCdHistorico(constantes::$CD_NAO, $vodemanda);
        $filtro->vodemanda = $vodemanda;
        //var_dump($voTemp);
        $colecao = $db->consultarTelaConsulta($vodemanda, $filtro);
        //var_dump($colecao);
        if(isColecaoVazia($colecao)){
            $excecao = new excecaoGenerica("Não existe demanda relacionada ao SEI " . getSEIExibicaoPadraoEconti($sei));            
        }else if(sizeof($colecao) > 1){
            $excecao = new excecaoGenerica("Há mais de uma demanda relacionada ao SEI " . getSEIExibicaoPadraoEconti($sei));
        }
        
        if($excecao != null){
            validaLevantaExcecao($excecao, $levantarExcecao);
        }
        
        $registrobanco = $colecao[0];
        $vodemanda = new voDemanda();
        $vodemanda->getDadosBanco($registrobanco);
        $retorno = $vodemanda;
        
    }else{
        $excecao = new excecaoGenerica("SEI não informado!");
        validaLevantaExcecao($excecao, $levantarExcecao);
    }
    
    return $retorno;
}

function getVODemandaProrrogPorContrato($vocontrato, $levantaExcecao = false){
	if($vocontrato != null){
		$db = new dbDemanda();
		$vodemanda = new voDemanda();
		$filtro = new filtroManterDemanda(false);
		//$filtro->voPrincipal= $vodemanda;
		//varDumpAdmin($vocontrato);
			
		$vocontratoConsultar = vocontrato::getVOApenasComChave($vocontrato);
		$vocontratoConsultar->cdEspecie = null;
		$vocontratoConsultar->sqEspecie = null;
		//varDumpAdmin($vocontratoConsultar);
		$filtro->vocontrato = $vocontratoConsultar;
		//busca as demandas que nao foram assinadas
		$filtro->vodemanda->fase = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_NAO));
		
		$filtro->vodemanda->tpDemandaContrato= array(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO);
		$filtro->situacaoExceto = array_keys(dominioSituacaoDemanda::getColecaoEncerrada());
		$filtro->setCdHistorico(constantes::$CD_NAO, $vodemanda);
		//var_dump($voTemp);
		$colecao = $db->consultarTelaConsulta($vodemanda, $filtro);
		//var_dump($colecao);
		if(isColecaoVazia($colecao)){
			if($levantaExcecao){
				throw new excecaoChaveRegistroInexistente("DEMANDA DE PRORROGAÇÃO INEXISTENTE! Verifique se a demanda relacionada ao termo foi incluída corretamente na função '".voDemanda::getTituloJSP()."'"
						."|Contrato:" . $vocontrato->getCodigoContratoFormatado(true) . ".");
			}else{
				$registrobanco = null;
			}
		}
			
		if(sizeof($colecao) >= 1){
			$registrobanco = $colecao[0];
			if($levantaExcecao && sizeof($colecao) > 1){
				throw new excecaoGenerica("Há mais de uma demanda para o termo em questão. Regularize-as. |Contrato:" . $vocontrato->getCodigoContratoFormatado(true) . ".");
			}
		}
			
		if($registrobanco != null){
			$vodemanda = new voDemanda();
			$vodemanda->getDadosBanco($registrobanco);
			$retorno = $vodemanda;
		}
	}
		
	return $retorno;
}

/**
 * retorna a demanda, se existir, do contrato substituto
 * @param string $vocontrato
 * @param string $levantaExcecao
 * @throws excecaoChaveRegistroInexistente
 * @throws excecaoGenerica
 * @return voDemanda
 */
function getVODemandaContratoSubstituto($vocontratoinfo, $levantaExcecao = false){
	if($vocontratoinfo != null && isAtributoValido($vocontratoinfo->SEIContratoSubstituto)){
		//$vocontratoinfo = new voContratoInfo();
		$SEI = $vocontratoinfo->SEIContratoSubstituto;
		$SEI = voDemandaTramitacao::getNumeroPRTSemMascara($SEI);
		$filtro = new filtroManterDemanda(false);
		//$filtro->inDesativado = constantes::$CD_NAO;
		$filtro->situacaoExceto = array_keys(dominioSituacaoDemanda::getColecaoEncerrada());
		$filtro->setCdHistorico(constantes::$CD_NAO, new voDemanda());
		
		$filtro->vodemanda->prt = $SEI;
		$filtro->vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$filtro->groupby = array(voDemandaContrato::$nmAtrAnoContrato, voDemandaContrato::$nmAtrCdContrato, voDemandaContrato::$nmAtrTipoContrato);			
		
		$array = getArrayVOContratoDemandaPorSEIComFiltro($filtro);
		if($array[1] != null){
			$vodemanda = $array[1];
		}
	}
	
	if($vodemanda == null && $levantaExcecao){
		throw new excecaoChaveRegistroInexistente("INEXISTE DEMANDA DE CONTRATO SUBSTITUTO " . $vocontratoinfo->getMensagemRetornoTelaSucesso());
	}	

	return $vodemanda;
}

function getVOContratoDemandaPorChave($vo, $levantaExcecao = true){
	$voTemp = clone $vo;
	$vocontratoDemanda = $voTemp->getContrato();
	//varDumpAdmin($vocontratoDemanda);
	if($vocontratoDemanda != null){
		try{
			$dbContrato = new dbcontrato();
			//var_dump($voTemp);
			$vocontratoDemanda =$dbContrato->consultarPorChaveVO($vocontratoDemanda);
		}catch (excecaoChaveRegistroInexistente $ex){			
			if($levantaExcecao){
				throw new excecaoChaveRegistroInexistente("Consulta por chave do contrato inválida. Verifique se o termo relacionado foi incluído corretamente na função '".vocontrato::getTituloJSP()."'"
						."|Contrato:" . $vocontratoDemanda->getCodigoContratoFormatado(true) . ".");
			}
		}
	}

	return $vocontratoDemanda;
}

function getColecaoAnexoContratoRegistradoDemanda($vodemanda, $dbConexao=null){
	//$vodemanda = new voDemanda();
	$vodemandadoc = new voDemandaTramDoc();
	$db = new dbDemandaTramDoc();
	if($dbConexao != null){
		$db->cDb = $dbConexao->cDb;
	}
	$vodemandadoc->anoDemanda = $vodemanda->ano;
	$vodemandadoc->cdDemanda = $vodemanda->cd;
	$vodemandadoc->tpDoc = dominioTpDocumento::$CD_TP_DOC_CONTRATO;
	$filtro = new filtroManterDemandaTramDoc(false);
	$filtro->vodemandadoc = $vodemandadoc;
	$retorno = $db->consultarFiltroManter($filtro);

	return $retorno;
}

function isDemandaComAnexoContratoRegistrado($vodemanda){
	$colecao = getColecaoAnexoContratoRegistradoDemanda($vodemanda);
	$retorno = !isColecaoVazia($colecao);
	return $retorno;
}

/** 
 * @param voDemanda $vodemanda
 * @param dbDemanda $dbConexao
 * @return boolean
 */
function isAnexoDemandaContratoPermitido($vodemanda, $dbConexao=null){
	$vodocparam = $vodemanda->voDoc;
	//varDumpAdmin($vodemanda);
	if($vodocparam != null){
		$colecao = getColecaoAnexoContratoRegistradoDemanda($vodemanda, $dbConexao);
		if(!isColecaoVazia($colecao)){
			$vodoc = new voDocumento();
			$vodoc->getDadosBanco($colecao[0]);
		}
		$retorno = $vodoc == null || $vodoc->isChavePrimariaIgual($vodocparam, false);		
		return $retorno; 
	}
	return true;
}

function existeContratoDemandaFechada($vocontrato){
	return 	existeContratoDemandaFechadaArray($vocontrato)[0];
}

function existeContratoDemandaFechadaArray($vocontrato){
	$retorno = false;
	if($vocontrato != null){
		$filtro = new filtroManterDemanda(false);
		//$filtro->inDesativado = constantes::$CD_NAO;
		$filtro->setCdHistorico(constantes::$CD_NAO, new voDemanda());
				
		$filtro->vocontrato->anoContrato = $vocontrato->anoContrato;
		$filtro->vocontrato->cdContrato = $vocontrato->cdContrato;
		$filtro->vocontrato->tipo = $vocontrato->tipo;
		$filtro->vocontrato->cdEspecie = $vocontrato->cdEspecie;
		$filtro->vocontrato->sqEspecie = $vocontrato->sqEspecie;
		$filtro->cdAtrOrdenacao = voDemanda::$nmAtrAno . " DESC, " . voDemanda::$nmAtrCd . " DESC ";
		$filtro->vodemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA;
		$filtro->vodemanda->tipo = dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
		//echooAdmin("AQUI!");
		$db = new dbDemanda();
		$colecao = $db->consultarTelaConsulta(new voDemanda(), $filtro);
		if(!isColecaoVazia($colecao)){
			$retorno = true;
			$objeto = $colecao[0];
		}
	}
	return array($retorno,$objeto);
}

function enviarEmailRevisor($vo, $voDemandaInclusao=null){
	$isInclusao=$voDemandaInclusao != null;
	try{
		//$vo = new voDemandaTramitacao();
		$cdUsuarioAtual = $vo->cdPessoaRespRevisor;	
		if(isAtributoValido($cdUsuarioAtual) && ($isInclusao  || $vo->isResponsavelRevisorAlterado)){
			$cdUsuarioLogado = getIdUsuarioLogado();
			$isUsuarioDiferenteLogado = $cdUsuarioLogado != $cdUsuarioAtual;
				//se for o proprio usuario, nao precisa avisar por email
				if($isUsuarioDiferenteLogado){
					$vousuinfo = getUsuarioInfoVO($cdUsuarioAtual);
					//$vo = new voDemanda();
					$sei = $vo->prt;
					if(isAtributoValido($sei)){
						$sei = " (SEI $sei)";
					}
					$msgConteudo = "<br>Prezado,<br><br>A ". $vo->getMensagemRetornoTelaSucesso()."$sei foi atribuída a sua REVISÃO.";
					$msgConteudo .= "<br><br>" . getLinkTextoVO("Link.opcional", $vo);
					$msgAux = "<br>".enviarEmail(constantes::$nomeSistema . "-AVISO DE REVISÃO de demanda.", $msgConteudo, true, array($vousuinfo->email), null, true, true);
				}
			/*if($isInclusao && isAtributoValido($msgAux)){
				$msgComple = $voDemandaInclusao->getMsgComplementarRetornoTela();
				$voDemandaInclusao->setMsgComplementarRetornoTela($msgComple . "<br><br>$msgAux");
			}*/
		}
	}catch(Exception $ex){
		$msgAux = $ex->getMessage();
		$msgAux = "<br><br>ERRO COMPLEMENTAR (informe ao ".voMensageria::$EXCELENTISSIMO_SR_DOUTOR ."): $msgAux";	
	}
	
	if(isAtributoValido($msgAux)){
		//$msgComple = $vo->getMsgComplementarRetornoTela();
		$vo->setMsgComplementarRetornoTela("$msgAux", false);
		if($voDemandaInclusao != null){
			$voDemandaInclusao->setMsgComplementarRetornoTela("$msgAux", false);
		}
	}	
}

/**
 * envia email para os responsavel e apoio da demanda
 * @param string $vo
 * @param string $voDemandaInclusao
 */
function enviarEmailResponsavel($vo, $voDemandaInclusao=null){
	$isInclusao=$voDemandaInclusao != null;
	try{
		//vai informar selecao de responsavel
		if($isInclusao  || $vo->isResponsavelUNCTAlterado || $vo->isResponsavelApoioAlterado){
			$cdUsuarioLogado = getIdUsuarioLogado();
			$inclusaovalida = true;			
			$cdusuariorResponsavel = $vo->cdPessoaRespUNCT;
			$cdusuariorApoio = $vo->cdPessoaRespApoio;
		}
		//$vo = new voDemanda();
		//throw new excecaoAtributoInvalido("entrou na responsavel");
		if($inclusaovalida){				
			//so manda msg se o usuario for diferente do logado, por motivos obvios
			$cdUsuarioAtual = $cdusuariorResponsavel;
			if(isAtributoValido($cdUsuarioAtual)){
				if($cdUsuarioLogado != $cdUsuarioAtual){
					$msgAux = voMensageriaRegistro::getMensagemPadraoAtribuicaoResponsavel($vo, $cdUsuarioAtual, "RESPONSABILIDADE");
				}else{
					$msgAux = "Responsável é o usuário logado. E-mail informativo não enviado.";
				}
				
				$conector = "<br>";
			}
			
			$cdUsuarioAtual = $cdusuariorApoio;
			if(isAtributoValido($cdUsuarioAtual)){
				if($cdUsuarioLogado != $cdUsuarioAtual){
					$msgAux .= $conector.voMensageriaRegistro::getMensagemPadraoAtribuicaoResponsavel($vo, $cdUsuarioAtual, "APOIO");
				}else{
					$msgAux = "Apoio é o usuário logado. E-mail informativo não enviado.";
				}
				$conector = "<br>";
			}				
		}
		
	}catch(Exception $ex){
		$msgAux = $ex->getMessage();
		$msgAux = "<br><br>ERRO COMPLEMENTAR (informe ao ".voMensageria::$EXCELENTISSIMO_SR_DOUTOR ."): $msgAux";
	}	
	
	if(isAtributoValido($msgAux)){
		//$msgComple = $vo->getMsgComplementarRetornoTela();
		$vo->setMsgComplementarRetornoTela("$msgAux", false);
	}	
}

/**
 * envia email de conclusao de demanda e pesquisa de satisfacao
 * @param voDemanda $vo
 * @param vocontrato $vocontratoatualizado
 */
function enviarEmailConclusaoDemanda($vo, $vocontratoatualizado){        
        $isDemandaConcluida = in_array($vo->situacao, array_keys(dominioSituacaoDemanda::getColecaoFechada()));
        if($isDemandaConcluida){
            try{
                $isDemandaEnvioEmailConclusao = isDemandaQueGeraTermoFormalizado($vo, $vocontratoatualizado);
                
                $dbpesquisa = new dbPesquisaUsuario();                
                $array = $dbpesquisa->consultarPesquisaNaoEnviada($vo);
                //ele verifica na base se ja houve pesquisa, caso positivo eh pq houve envio de email anterior
                //caso negativo, envia email novamente sem problemas
                $isPesquisaNaoEnviada = $array[0];
                 
                $isEnvioEmailValido = $isPesquisaNaoEnviada && $isDemandaEnvioEmailConclusao && $vo->ano >= 2026;
                if($isEnvioEmailValido){
                    $msgAux = voMensageriaRegistro::enviarMensagemConclusaoDemanda($vo);
                }else{
                    $msgAux = "Sem envio de email de conclusão e pesquisa de satisfação.";
                }
            }catch(Exception $ex){
                $msgAux = "<br>".$ex->getMessage() . "<br>";
                $msgAux = getMsgHTMLErro("<br><br>Não houve envio de email de conclusão de demanda (informe ao ".voMensageria::$EXCELENTISSIMO_SR_DOUTOR ."): $msgAux");
            }
        }
            
    if(isAtributoValido($msgAux)){
        $vo->setMsgComplementarRetornoTela("$msgAux", false);
    }
}

function getLinhaHTMLDemandaGestaoMetas($colecao, $descricaoOpcional=null){
	if (is_array($colecao))
		$tamanho = sizeof($colecao);
	else
		$tamanho = 0;
	
			$colspan=1;	
			$numTotalDemandas = 0;	
			$voAtual = new voDemanda();
			
			$qtdDiasTotal = 0;
			for ($i=0;$i<$tamanho;$i++) {
				$registro = $colecao[$i];
				$voAtual->getDadosBanco($registro);
				 
				$voDemandaContratoAtual = new voDemandaContrato();
				$voDemandaContratoAtual->getDadosBanco($registro);
				 
				$dataini = getData($voAtual->dtReferencia);
				$datafim = getData($voAtual->dhUltAlteracao);
				 
				$qtdDias = getQtdDiasEntreDatas($dataini, $datafim);
				$qtdDiasTotal += $qtdDias;
				 
				//$cdUsuario = $registro[vousuario::$nmAtrID];
				//$nmUsuario = $registro[vousuario::$nmAtrName];
				
				$numDemandas = $registro[filtroConsultarDemandaUsuario::$NmColNumTotalDemandas];
				$numTotalDemandas += $numDemandas;
	
				$numTotalRegistros++;
			}
			$valor = 0;
			if($numTotalRegistros != 0){
				$valor = $qtdDiasTotal/$numTotalRegistros;
			}
			
			$descricao = $descricaoOpcional;
			if(!isAtributoValido($descricaoOpcional)){
				$descricao = dominioEspeciesContrato::getDescricao($voDemandaContratoAtual->voContrato->cdEspecie);
			}
			
			$textoComplementar = "Num.Demandas: $numTotalRegistros | Total.Dias: $qtdDiasTotal"; 
			$html = "\n<TR class='dados'>"
	                    . "\n<TD class='tabeladados'> $descricao"  
	                    . "\n</TD>"
	                    . "\n<TD class='tabeladados' nowrap>"	                     
	                    . getTextoHTMLNegrito(complementarCharAEsquerda(getMoeda($valor,2), "0", constantes::$TAMANHO_CODIGOS_SAFI)) . " - ($textoComplementar)"
	                    . "\n</TD>"
	                	. "\n</TR>\n";
			
	        return $html;
}

/**
 * funcao que retorna o proximo responsavel da demanda
 * 
 * @param string $vodemanda
 * @throws excecaoConsultaVazia
 * @return string
 * @deprecated
 * usar getVOUsuarioProxDemandaArray ?
 */
function getVOUsuarioProxDemanda($vodemanda=null, $inTipoUsuario=null, $cdResponsavelDemanda = null){
	
	$usupermitido = isAtributoValido($inTipoUsuario) && in_array($inTipoUsuario, voDemanda::getColecaoColunasUsuDistribuicao());
	if(!$usupermitido){
		throw new excecaoGenerica("tipo usuário inválido '$inTipoUsuario'. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
	}	
			
	if($vodemanda == null){
		$vo = new voDemanda();
	}else{
		$vo = clone $vodemanda;
	}
	
	$filtro = new filtroConsultarDemandaUsuario(false);
	$filtro->isConsultaUsuarioDistribuicao = true;
	$filtro->isValidarConsulta = false;
	//$inCaracteristicasUSU = dominioUsuarioCaracteristicas::$CD_DISTRIBUICAO_DEMANDA;
	//$filtro->inCaracteristicasUsu = $inCaracteristicasUSU;
	//$filtro->situacao = array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);	
	$filtro->vodemanda = $vo;
	$filtro->voPrincipal = $vo;
	$filtro->cdAtrOrdenacao = filtroConsultarDemandaUsuario::$NmColNumTotalDemandas . " ASC ";
	
	$dbprocesso = NEW dbDemanda();
	$filtro->setCdHistorico(constantes::$CD_NAO, $vo);
	
	//define o setor que deve buscar o usuario
	$cdSetorVinculado = dominioSetor::getCdSetorVinculoUsuarioDemanda($inTipoUsuario);
		
	$colecao = $dbprocesso->consultarProximoUsuarioDemanda($filtro, $cdResponsavelDemanda, $inTipoUsuario, $cdSetorVinculado);
	
	//varDumpAdmin($colecao);
	
	if(isColecaoVazia($colecao)){
		throw new excecaoConsultaVazia("Não há analistas disponíveis. Verifique com a gestão.");
	}	
	//var_dump($colecao);
	return voUsuarioInfo::getVODeRegistroBanco($colecao[0]);
}

/**
 * 
 * @param vodemanda $vodemanda
 * @param string $inTipoUsuario
 * @param string $cdResponsavelDemanda
 * @return NULL[]|void[]|voUsuarioInfo[]|array[voUsuarioInfo, array]
 */
function getVOUsuarioProxDemandaArray($vodemanda=null, $inTipoUsuario=null, $cdResponsavelDemanda = null){
	$dbprocesso = new dbFilaDistribuicao();
	
	if($vodemanda == null){
		$vodemandatemp = new voDemanda();
	}else{
		$vodemandatemp = clone $vodemanda;		
		$dbprocesso->copiarConexao($vodemanda->dbprocesso);
	}
	
	$usupermitido = isAtributoValido($inTipoUsuario) && in_array($inTipoUsuario, voDemanda::getColecaoColunasUsuDistribuicao());
	if(!$usupermitido){
		throw new excecaoGenerica("tipo usuário inválido '$inTipoUsuario'. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
	}
			
	$cdSetorVinculado = dominioSetor::getCdSetorVinculoUsuarioDemanda($inTipoUsuario);	 
	
	$filtro = new filtroManterFilaDistribuicao(false);
	$filtro->inConsultaProximoFila = constantes::$CD_SIM;
	// selecao usu apoio permite ser o mesmo resp
	$isusuapoio = $inTipoUsuario == voDemanda::$nmAtrCdPessoaRespApoio;
	if (!$isusuapoio && isAtributoValido($cdResponsavelDemanda)){
		$filtro->idusuexcepto = $cdResponsavelDemanda;
	}	
			
	$idfila = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicaoGeral($vodemandatemp, $inTipoUsuario);		
	
	$vofila = new voFilaDistribuicao();
	$vofila->tpfila = dominioTpFila::getTpFilaPorTpResponsavel($inTipoUsuario);
	$vofila->idfila = $idfila;
	$filtro->vofila = $vofila;
	$filtro->cdSetorVinculo = $cdSetorVinculado;	
	
	$incaracteristicas = dominioUsuarioCaracteristicas::getColecaoTipoUsuario ($idfila) [$inTipoUsuario];
	$filtro->inCaracteristicas = $incaracteristicas;
	
	$filtro->isValidarConsulta = false;
	//$filtro->cdAtrOrdenacao = voFilaDistribuicao::$nmAtrDhUltDistribuicao . " ASC," . voUsuarioInfo::$nmAtrName;
	$filtro->cdAtrOrdenacao = voFilaDistribuicao::$nmAtrDhUltDistribuicao . " ASC";
	
	$filtro->setCdHistorico(constantes::$CD_NAO, new voUsuarioInfo());
	
	//$colecao = $dbprocesso->consultarTelaConsulta($filtro);
	$colecao = $dbprocesso->consultarProxUsuFila($filtro);
	/*$arraytemp = getColecaoAtributoDeUMAColecaoRegistro($colecao, vousuario::$nmAtrName);
	varDumpAdmin($arraytemp);*/

	if(isColecaoVazia($colecao)){
		throw new excecaoConsultaVazia("Não há analistas disponíveis. Verifique com a gestão.");
	}
	//var_dump($colecao);
	return array(voUsuarioInfo::getVODeRegistroBanco($colecao[0]), $colecao);
}

/**
 * inclui demanda para monitoramento do caso de contrato que vai encerrar e nao tem prorrog
 */
function incluirDemandaContratoProrrogMonitoramento($vocontrato, $registro=null){
	//$vocontrato = new vocontrato();
    if($registro != null){
	   $vomensageria = new voMensageria();
	   $vomensageria->getDadosBanco($registro);
	   $seiprorrog = $vomensageria->SEIProrrogacao;
    }
    
	$dscontrato = $vocontrato->getMensagemRetornoTelaSucesso();
	$isconvenio = in_array($vocontrato->tipo, dominioTipoContrato::getColecaoConvenios());
	if($isconvenio){
		throw new excecaoGenerica("Demandas prioritárias de prorrogação não são abertas para CONVÊNIOS e afins: $dscontrato.");
	}
	
	$vodemanda = new voDemandaTramitacao();
	$vodemanda->dtReferencia = getDataHoje();
	$vodemanda->ano = getAnoHoje();
	$vodemanda->cdSetorOrigem = dominioSetor::$CD_SETOR_GEAC;
	$vodemanda->prioridade = dominioPrioridadeDemanda::$CD_PRIORI_ALTA;
	$vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO;
	$vocontrato->sqEspecie = constantes::$SQ_TERMO_URGENTE_A_VERIFICAR;
	
	$vodemanda->setContrato($vocontrato);
	//$vodemanda->colecaoContrato = array($vocontrato);
	//coloca o tipo 'outros' pra permitir a inclusao de uma demanda de prorrogacao
	$tpDemandaContrato = array(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, dominioTipoDemandaContrato::$CD_TIPO_OUTROS);	
	$tpDemandaContrato = voDemanda::getArrayComoStringCampoSeparador($tpDemandaContrato);	
	
	$vodemanda->tpDemandaContrato =  $tpDemandaContrato;
	$vodemanda->tipo = dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
	$vodemanda->cdSetorDestino = $vodemanda->cdSetorAtual = $vodemanda->cdSetor = dominioSetor::$CD_SETOR_GEAC;
	$vodemanda->texto = "INCLUSAO AUTOMATICA:VERIFICAR URGENTE COM O GESTOR SE HAVERÁ PRORROGAÇÃO OU SUBSTITUTO - termo deve ser reenumerado quando necessário."; 
	
	$textotram .= "Passos:\n1.Solicitar o envio do SEI da prorrogacao ao gestor;";
	$textotram .= "\n2.Caso não haja prorrogação, solicitar que o gestor formalize tal informação DOCUMENTALMENTE (via email, encaminhado ao GEAC ou via SEI);";
	$textotram .= "\n3.Confirme se eventual SEI informado na demanda está correto;";
	$vodemanda->textoTram = $textotram;
	if(isAtributoValido($seiprorrog)){
	    $vodemanda->prt = $seiprorrog;
	}
	
	//$vousu = getVOUsuarioProxDemanda($vodemanda, voDemanda::$nmAtrCdPessoaRespUNCT, null);
	$vodemanda->dbprocesso->copiarConexao($vocontrato->dbprocesso);	
	$arrayusu = getVOUsuarioProxDemandaArray($vodemanda, voDemanda::$nmAtrCdPessoaRespUNCT, null);
	 
	$vousu = $arrayusu[0];
	 
	$vodemanda->cdPessoaRespUNCT = $vousu->id;
	$vodemanda->cdUsuarioInclusao = constantes::$CD_USUARIO_BATCH;
	$vodemanda->setUsuarioAlteracaoRegistro(constantes::$CD_USUARIO_BATCH);
	$vodemanda->voUsuarioInfo = $vocontrato->voUsuarioInfo;
	
	$dbdemanda = new dbDemandaTramitacao();	
	$dbdemanda->copiarConexao($vocontrato->dbprocesso);
	$vodemanda = $dbdemanda->incluir($vodemanda);
	return $vodemanda;	
} 

function getRetornoHTMLProximoResponsavelDemanda($chave){
	//varDumpAdmin($chave);
	//include_once (caminho_vos . "voDemanda.php");	
	$vo = new voDemanda();
	//entrada de paulo na GEAC
	//$vo->dhInclusao = dominioFilaUsuarioDistribuicao::$DATA_BASE_DISTRIBUICAO;
	$arrayChave = explode(constantes::$CD_CAMPO_SEPARADOR_AUXILIAR, $chave);
	//var_dump($arrayChave);
	$tipo = $arrayChave[0];
	$tpDemandaContrato = $arrayChave[1];
	if(isAtributoValido($tpDemandaContrato)){
		$tpDemandaContrato = explode(constantes::$CD_CAMPO_SEPARADOR_CHAVES, $tpDemandaContrato);
	}
	$prioridade = $arrayChave[2];
	$idChaveResp = $arrayChave[3];
	$cdResponsavelDemanda = $arrayChave[4];
	$cdEspecieContrato = $arrayChave[5];
	
	$vocontrato = new vocontrato();	
	$vocontrato->sqEspecie = null;
	$vocontrato->cdEspecie = $cdEspecieContrato; 
	$vo->setContrato($vocontrato, false);
		
	//DISTRIBUICAO GEAC
	$tpUsuario = $idChaveResp;
	$vo->prioridade = $prioridade;
	//nao consulta pelo tipo se a prioridade for ALTA
	if($prioridade != dominioPrioridadeDemanda::$CD_PRIORI_ALTA){
		$vo->tipo = $tipo;
		$vo->tpDemandaContrato = $tpDemandaContrato;
	}
			
	try{
		$vo->situacao = array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
		//$vousu = getVOUsuarioProxDemanda($vo,$tpUsuario, $cdResponsavelDemanda);
		
		$arrayproxfila = getVOUsuarioProxDemandaArray($vo,$tpUsuario, $cdResponsavelDemanda);
		$vousu = $arrayproxfila[0];
		//varDumpAdmin($vousu);
		
		$idUsuProximo = $vousu->id;		
		$nmUsuProximo = $vousu->name;
		$emailUsuProximo = $vousu->email;
		$cdSetorUsuProximo = $vousu->cdSetorVinculo;
		
		$idcriteriofila = dominioFilaUsuarioDistribuicao::$ID_REQ_CRITERIO_FILA;
		
		//if(isUsuarioAdmin()){
		    $retorno .= getCamposHTMLDadosAuxiliaresResponsavel($vousu, $tpUsuario, true);
		/*}else{			
		//TRANSFORMAR NO FUTURO TODOS OS COMPONENTES DE DADOS DO USU EM 1 SO
		$idInputChaveDadosUsu = voDemanda::$ID_REQ_ChaveDadosProxUsuarioFila;
		$idinputCd = voDemanda::$ID_REQ_CdProxUsuarioFila;
		$idinputNm = voDemanda::$ID_REQ_NmProxUsuarioFila;		
		$idinputEmail = voDemanda::$ID_REQ_EmailProxUsuarioFila;
		$idinputtp = voDemanda::$ID_REQ_TpProxUsuarioFila;
		$idSetor = voUsuarioInfo::$nmAtrCdSetorVinculo;		
		
		//$retorno .= getInputHidden($idSetor, $idSetor, $cdSetorUsuProximo);
		$retorno .= getInputHidden($idinputCd, $idinputCd, $idUsuProximo);
		$retorno .= getInputHidden($idinputNm, $idinputNm, $nmUsuProximo);
		$retorno .= getInputHidden($idinputEmail, $idinputEmail, $emailUsuProximo);
		$retorno .= getInputHidden($idinputtp, $idinputtp, $tpUsuario);
		$retorno .= getInputHidden($idInputChaveDadosUsu, $idInputChaveDadosUsu, $vousu->getValorChaveDadosUsuarioDistribuicao());
		}*/
				
		$criterio = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicaoGeral($vo, $idChaveResp);
		//varDumpAdmin($criterio);
				
		if(!isAtributoValido($criterio)){
			$criterio = "Comum";
		}		
		$retorno .= getInputHidden($idcriteriofila, $idcriteriofila, dominioFilaUsuarioDistribuicao::getDescricao($criterio));
		
	}catch (excecaoGenerica $ex){
		$msgorientacao = $ex->getMessage();
		$retorno = $msgorientacao;		
	}
	 
	return $retorno;
}

function getCampoDadosDemanda($vo=null, $nmClass = "camponaoobrigatorio", $arraycomplementoHTML=null, $comLupaPesquisa=true) {
	$arrayParametroXNmAtributo = array ("cd" => $vo::$nmAtrCd,
			"ano" => $vo::$nmAtrAno,
	);
	getCampoDadosVOAnoCd($vo, $arrayParametroXNmAtributo, $nmClass, $arraycomplementoHTML);
	
	if($comLupaPesquisa){
		$arrayNmCampos = array(voDemanda::$nmAtrAno, voDemanda::$nmAtrCd);
		$html = getLinkPesquisaVOMais(new voDemanda());
		$html .= getBorracha($arrayNmCampos);
	}
	echo $html;
}

function formataTextoImportacaoPublicacao($texto){
	$retorno = str_replace("-", "", $texto);
	$retorno = str_replace(" ", "", $retorno);
	//as vezes o Ó minusculo se confunde com o grau
	$retorno = str_replace("o", "º", $retorno);
	return $retorno;
}

function incluirDocumentoUpload($arquivopublic, $tpdoc, $cdSetor, $datahtml, $cdbConexaoOpcional = null){
	$vodoc = new voDocumento();
	$vodoc->ano = getAnoHoje();
	$vodoc->tp = $tpdoc;
	$vodoc->cdSetor = $cdSetor;
	$isinclusao = true;
	$log = "Inclusão de novo documento verificada.";
	$conector = "<br>";
	$datatextopub = str_replace("/", ".", $datahtml);
	//varDumpAdmin($arquivopublic);	
	
	$nmArquivo = $vodoc->getSiglaNomeDocumento(). "_" . $datatextopub . "." . getExtensaoArquivo($arquivopublic ["name"]);	
	//throw new excecaoAtributoInvalido("CAAAAAAAAAALMA $nmArquivo");
	//atributo usado pelo econti para fazer o upload do arquivo
	$arquivo[voDocumento::$ID_REQ_NM_FILE_UPLOAD] = $nmArquivo;	
	$vodoc->link = $nmArquivo; 	
	$vodoc->fileUpload = $arquivopublic;
		
	$dbdocumento = new dbDocumento();
	if($cdbConexaoOpcional != null){
		$dbdocumento->cDb = $cdbConexaoOpcional;
	}
	$filtro = new filtroManterDocumento(false);
	$filtro->link = $vodoc->link;
	$recordset = $dbdocumento->consultarTelaConsulta(array($filtro));
		
	if($isinclusao){
		if(!isColecaoVazia($recordset)){
			throw new excecaoGenerica("Utilize o documento de publicação já existente para data informada '$datahtml'.");
		}
		$dbdocumento->incluir($vodoc);
		$log .= $conector . "Documento upload incluído com sucesso: " . $vodoc->getMensagemRetornoTelaSucesso();
	}
	
	return array($vodoc, $log);	
}

function getColecaoDemandasAtualizarPublicacao(){	
	$dbdemanda = new dbDemanda();
	$filtromanter = new filtroManterDemanda(false);
	$filtromanter->isValidarConsulta = false;
	$vodemanda = new voDemanda();
	$vodemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO;
	$vodemanda->fase = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO,constantes::$CD_SIM));
	$filtromanter->vodemanda = $vodemanda;
	$filtromanter->fasePlanilha = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_PUBLICADO,constantes::$CD_NAO));
	
	$colecaoDemandasPublicadas = $dbdemanda->consultarTelaConsulta($vodemanda, $filtromanter);
	return $colecaoDemandasPublicadas;
}

/**
 * atualiza demanda via texto inserido por formulario
 * @param string $texto
 * @param string $datahtmlpublicacao
 * @throws excecaoAtributoInvalido
 * @return string
 */
function atualizarArquivoPublicacaoContratoTexto($datahtmlpublicacao, $arquivopublic = null, $texto=null){
    $conector = "<br>";
    $levantarErro = !isAtributoValido($arquivopublic) && !isAtributoValido($texto);
    if(!isAtributoValido($arquivopublic)){
        $msgerro = $conector . "Arquivo não encontrado!";
    }    
    if(!isAtributoValido($texto)){
        $msgerro .= $conector . "Texto não enviado!";
    }
    
    if($levantarErro){
        throw new excecaoAtributoInvalido("Erro ao processar publicação: $msgerro");
    }
    
    if(isAtributoValido($arquivopublic)){
        $log .= "Publicação se dará por leitura do arquivo!";
        $texto = lerPdfDeUploadEExibirConteudoTexto($arquivopublic);
                
        
        //throw new excecaoGenerica(toString($arquivopublic) . " texto: <br> " . $texto);
        $datas = converterDatasExtensoParaPadrao($texto);        
        $datas = array_unique($datas);
        //varDumpAdmin($datas);
        
        if(!isAtributoValido($datahtmlpublicacao)){
            $colecaodatas = getColecaoComoStringFormatada($datas, true);
            if(isColecaoVazia($datas)){               
                throw new excecaoAtributoInvalido("Não encontrada data de publicação no texto. Favor informar a data correta manualmente!");
            }            
            if(sizeof($datas) > 1){                
                throw new excecaoAtributoInvalido("Mais de uma data de publicação '".toString($colecaodatas)."' reconhecida no texto. Favor informar a data correta manualmente!<br>Datas: $colecaodatas");
            }
            $datahtmlpublicacao = $datas[0];
        }        
        
        if($texto === false){
            throw new excecaoGenerica("Erro ao recuperar texto do arquivo de publicação!");
        }
        
        $texto = normalizarString($texto);
        
       // throw new excecaoGenerica("PARA VALIDAR SE O TEXTO ESTA CORRETO:<BR>$texto");
    }else{
        $log .= "Publicação se dará por leitura do texto inserido!";        
        if(!isAtributoValido($texto)){
            throw new excecaoAtributoInvalido("Não há conteúdo de texto de publicacao para importar!");
        }        
    }        
    
	$dbdemandaTram = new dbDemandaTramitacao();
	$textoOrientacao = "ASSINADAS e NÃO PUBLICADAS";
	
	$colecaoDemandasPublicadas = getColecaoDemandasAtualizarPublicacao();	
	//varDumpAdmin($colecaoDemandasPublicadas);
		
	if(!isAtributoValido($datahtmlpublicacao)){
		throw new excecaoAtributoInvalido("A data é de informação obrigatória.");
	}
	
	if(!isColecaoVazia($colecaoDemandasPublicadas)){
		$temArquivoUpload = $arquivopublic != null;
		$vodoc = voDemandaTramitacao::getVODocFormulario();
		$temDocBase = $vodoc != null;
		if($temDocBase){
			$log .= "Documento Base selecionado " . $vodoc->getMensagemRetornoTelaSucesso();
		}else if($temArquivoUpload){
			$array = incluirDocumentoUpload($arquivopublic, dominioTpDocumento::$CD_TP_DOC_PUBLICACAO, dominioSetor::$CD_SETOR_GEAC, $datahtmlpublicacao, $dbdemandaTram->cDb);
			$vodoc = $array[0];
			$log .= $array[1];		
		}else{
			$log .= "Nenhum arquivo selecionado!";
		}
		
		//throw new excecaoGenerica($msgtemp);
		
		//$log .= "$texto<br>";		
		$tam = sizeof($colecaoDemandasPublicadas);				
		$log .= "<BR>".getTextoHTMLSublinhado(complementarZerosAEsquerda($tam, 2). " demandas '$textoOrientacao' encontradas para a data '$datahtmlpublicacao'.<br>");
				
		$textoformatado = formataTextoImportacaoPublicacao($texto);
		$numDemandaAtualizada = 0;
		foreach ($colecaoDemandasPublicadas as $registro){
			$chavetemp = "";
			try{				
				$vodemandatemp = voDemanda::getVODeRegistroBanco($registro);
				$iddemanda = $vodemandatemp->getMensagemRetornoTelaSucesso();
				
				//$vodemandatemp = new voDemanda();
				if(dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO == $vodemandatemp->tipo){
					$vocontratotemp = vocontrato::getVODeRegistroBanco($registro);
					$chave = getTextoGridContratoPublicacao($vocontratotemp);
					//$log .= $chave;
					$isadesaoSAD = $vocontratotemp->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;						
				/*}else if(dominioTipoDemanda::$CD_TIPO_DEMANDA_ARP == $vodemandatemp->tipo){					
				*/}else{
					throw new excecaoGenerica("Tipo de demanda não permite atualização automática da publicação.");
				}				
				
				$achou = existeStr1NaStr2($chave, $texto, false, false);
				//se nao achou pode ser por conta do traco/pulo de linha no arquivo
				if(!$achou){
					$chavetemp = formataTextoImportacaoPublicacao($chave);
					$achou = existeStr1NaStr2($chavetemp, $textoformatado, false, false);
					//varDumpAdmin($chavetemp);
				}
				
				/*$chavebuscada = $chave . " ou " . $chavetemp;
				varDumpAdmin($chavebuscada);*/
								
				$log .= "<br>";
				if($achou){					
					//inclui eventual documento que deve ser relacionado a tramitacao da demanda
					$registro[voDocumento::getNmTabela()] = $vodoc;
					$voDemTramitacaoRetorno = $dbdemandaTram->atualizarDemandaPublicacao($registro, $datahtmlpublicacao);					
					$log .= getTextoHTMLDestacado("ATUALIZADA: ", "blue", false, "yellow");
					
					$iddemanda = $voDemTramitacaoRetorno->getMensagemRetornoTelaSucesso();
					$log .= $iddemanda;										
					
					$numDemandaAtualizada++;
					$conteudoExtra .= $chave . "<br>";
				}else{
					$seiDemanda = $vodemandatemp->prt;
					$achousei = isAtributoValido($seiDemanda) && existeStr1NaStr2($seiDemanda, $texto, false, false);
					$alertarADESAOSAD = $isadesaoSAD && $achousei;
						
					if($alertarADESAOSAD){
						$log .= getTextoHTMLDestacado("DEMANDAS DESTA NATUREZA REQUEREM ATUALIZAÇÃO MANUAL: ", "red", false, "yellow") . $iddemanda;
					}else{
						$log .= getTextoHTMLDestacado("NÃO ENCONTRADA: ", "red", false, "yellow") . $iddemanda;
					}
				}				
			}catch(Exception $ex){
				//$log .= "<br>$iddemanda<br>ERRO:". getTextoHTMLDestacado($ex->getMessage(), "white", false);				
				$log .= getMsgHTMLErro("<br>$iddemanda<br>ERRO:". $ex->getMessage(), "yellow");
			}
			$log .= "<br>";			
		}
	}else{
		throw new excecaoAtributoInvalido("Não existem demandas a atualizar.");
	}
	
	$msgdemandaaatualizada = "<br> Num.Demandas atualizadas : " . $numDemandaAtualizada;		
	$log .= $msgdemandaaatualizada;
	
	$conteudoExtra .= "<br>$log";
	
	if($numDemandaAtualizada > 0){
		//enviar email
		$log .= enviarEmailAtualizacaoPublicacao(false, $conteudoExtra); 
	}
	
	return array($log, $texto);
}

function enviarEmailAtualizacaoPublicacao($iscriacaoArquivo=false, $conteudoextra=null){
	$msgConteudo = "<br>Prezado(s),<br><br>Informamos a atualização da publicação das demandas sob sua responsabilidade:";
	$listaEMAILGEAC = getListaEmailGEAC(true); 
	if($iscriacaoArquivo){
		//try{
			$vousuinfo = getVOUsuarioInfoLogado(true);
		/*}catch(excecaoGenerica $ex){
			return $ex->getMessage();			
		}*/	
		//$vousuinfo = new voUsuarioInfo();
		$msgConteudo = "<br>Prezado(s),<br><br>Informamos a CRIAÇÃO do arquivo de publicação, objetivando o NÃO ESQUECIMENTO do processamento do retorno:";
		$listaEMAILGEAC = array($vousuinfo->email);
	}	
	
	$msgConteudo .= "<br>$conteudoextra";
	$msgAux = "<br><br>".enviarEmail(constantes::$nomeSistema . "-AVISO DE ATUALIZAÇÃO DE PUBLICAÇÃO", $msgConteudo, true, $listaEMAILGEAC, null, true, true);		
	return $msgAux;
}

function isDemandaReajustamentoNaoNumerado($voDemanda, $levantarExcecao=true, $colecaoValidarOpcional = null){
	try{
		if($voDemanda == null){
			throw new excecaoGenerica("Demanda não pode ser nula para consulta de demanda de reajustamento.");
		}
		
		//$voDemanda = new voDemanda();
		if($voDemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO && !isAtributoValido($voDemanda->tpDemandaContrato)){
			throw new excecaoGenerica("Tipo Contrato da Demanda não pode ser nulo para consulta de demanda de reajustamento.");
		}
		
		$vocontrato = $voDemanda->getContrato();
		if(!isContratoValido($vocontrato)){
			throw new excecaoGenerica("Contrato não pode ser nulo para consulta de demanda de reajustamento.");
		}	
		//$votemp = new vocontrato();
		$colecaovalidar = array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario());
		//varDumpAdmin($colecaovalidar);
		if($colecaoValidarOpcional != null){
			$colecaovalidar = $colecaoValidarOpcional;
		}
				
		$isTermoMater = isMaterContrato($vocontrato);
		$retorno = existePeloMenosUmItemNoArrayOuString($colecaovalidar, $voDemanda->tpDemandaContrato) && $isTermoMater;
		//varDumpAdmin($retorno);
	}catch (Exception $ex){
		if($levantarExcecao)
			throw $ex;
		else
			$retorno = false;
	}
	return $retorno;	
}

function getDetalhamentoARPPorDemanda($vodemanda, $isTelaDetalhamentoDemanda = true){
	if($vodemanda != null){
		$colecao = getColecaoARPPorDemanda($vodemanda);
		if(!isColecaoVazia($colecao)){
			if($isTelaDetalhamentoDemanda){
				$conector = "<br>";
			}				
			foreach ($colecao as $registro){
				$voarp = voARP::getVODeRegistroBanco($registro);
				//echo "teste";
				$arrayARP = array($registro);
				$arrayARP[5] = $registro[voorgao::$nmAtrDescricao];
				$retorno .= getHTMLComponenteARPLupa($arrayARP, false, true, true, false, false); 
				//$voarp = new voARP();
				$nmText = voARP::getNmTabela();
				$idText = getIdComponenteHTMLPorChave($voarp->getValorChavePrimaria(), voARP::$nmAtrDtPublicacao);
				$retorno .= getInputHidden($idText, $nmText, getData($voarp->dtPublicacao));				
				
				$retorno .= $conector;
			}			
			//$retorno .= getTagHTMLFechaTabela();
			if($isTelaDetalhamentoDemanda){
				$retorno = removerUltimaString($conector, $retorno);
				$retorno = "<TR><TH class='campoformulario' nowrap>ARP´s:</TH>
				<TD class='campoformulario'  colspan=3>$retorno</TD></TR>";								
			}
			
			//$retorno = getHTMLTABLE(array(array($retorno)));
		}
	}
	return $retorno;
}

/**
 * busca uma data de vigencia para ajudar o analista a identificar as demandas a vencer
 * @param string $registro
 * @return string
 */
function getDtVigenciaAExibirConsultaDemanda($registro){	
	$vodemanda = new voDemanda();
	$vodemanda->getDadosBanco($registro);
	
	$voDemandaContrato = new voDemandaContrato();
	$voDemandaContrato->getDadosBanco($registro);
	
	$vocontratoatual = new vocontrato();
	$vocontratoatual->getDadosBanco($registro);
	
	if($voDemandaContrato->voContrato != null){
		$isTermoDemandaANumerar = $voDemandaContrato->voContrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER 
				&& !existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_MATER, $vodemanda->tpDemandaContrato);
		;
	}
	$dtvigenciatermo = $registro[filtroManterDemanda::$NmColDtVigenciaReferenciaContratoDemanda];
	if($isTermoDemandaANumerar){
		$dtvigenciatermo = $vocontratoatual->dtVigenciaFinalSQL;
	}
	return $dtvigenciatermo;
}

/**
 * @param string $voContratoDemanda
 * @param string $voDemanda
 * @param string $countATENCAO
 * @param string $conectorAlerta
 * @return string[]
 */
function getHTMLInfoDemandasAConsolidar(&$countATENCAO, $voContratoDemanda, $voDemandaExcludente=null, $conectorAlerta=null){
	$infoDemandasConsolidadas = "N";
	//varDumpAdmin($voDemandaExcludente);
	try{
		$retornoTemDemandasConsolidar = temDemandasParaConsolidar($voContratoDemanda);
		//varDumpAdmin($retornoTemDemandasConsolidar[1]);
		$temDemandaConsolid = $retornoTemDemandasConsolidar[0];
		if($temDemandaConsolid){
			$colecaoTemp = $retornoTemDemandasConsolidar[1];
			if(!isColecaoVazia($colecaoTemp)){
				$arraytemp = getTextoHTMLInformacoesDemandasArray($colecaoTemp,"black", false, "yellow", $voDemandaExcludente);
				$htmltemp = $arraytemp[0];
				$temDemandaConsolidar = $arraytemp[1];
				if(isAtributoValido($htmltemp)){
					$html .= getAlertaOrientacao(getTextoHTMLDestacado("Há demandas pendentes para o mesmo contrato.", "red", false, "marked"), $countATENCAO, $conectorAlerta) 
						. $htmltemp;
					$infoDemandasConsolidadas = getAtributoBooleanoComoString($temDemandaConsolidar);
					$conectorAlerta = "<BR>";
				}
			}
		}
	}catch (excecaoGenerica $ex){
		$html .= getAlertaOrientacao($ex->getMessage(), $countATENCAO, $conectorAlerta);
		$conectorAlerta = "<BR>";
	}
	
	$html .= getInputHidden(voDemanda::$ID_REQ_InDemandasAConsolidar, voDemanda::$ID_REQ_InDemandasAConsolidar, $infoDemandasConsolidadas);
	return array($html, $conectorAlerta);
}

function temDocAutomaticoDemanda($vodemtramparam){
	$strID = voDemandaTramDoc::$TX_DESPACHO_ID_INCLUSAOAUT_DOC;
	$incluirDocAut = existeStr1NaStr2($strID, $vodemtramparam->textoTram);
	return $incluirDocAut;
}

function temDocAutomaticoDemandaPorTipoValido($vodocautdem, $tipodoc, $setor=null){
    if(!isAtributoValido($setor)){
        $setor = dominioSetor::$CD_SETOR_GEAC;
    }
    $retorno = $vodocautdem != null && $vodocautdem->cdSetor == $setor && $vodocautdem->tp == $tipodoc;
    return  $retorno;
}

/**
 * retorna um vodocumento para ser incluido automatico
 * @param string $vodemantram
 * @throws excecaoAtributoObrigatorio
 * @throws excecaoAtributoInvalido
 * @return voDocumento
 */
function getVODocumentoInclusaoTramitacaoDespacho($vodemantram){
	//$vodemantram = new voDemandaTramitacao();	
	$despacho = $vodemantram->textoTram;
	//echooAdmin($despacho);
	if(temDocAutomaticoDemanda($vodemantram)){
		$infoDocAutomatico = $vodemantram->infoDocAutomatico;
		if(!isAtributoValido($infoDocAutomatico)){
			throw new excecaoAtributoObrigatorio("Informação do documento automático inválida.");
		}
		
		$strID = voDemandaTramDoc::$TX_DESPACHO_ID_INCLUSAOAUT_DOC;
		$array = explode($strID, $infoDocAutomatico);
		//o que vier depois do ID
		$strDOC = $array[1];
		//varDumpAdmin($strDOC);
		$array = explode(voDemandaTramDoc::$CD_SEPARADOR_INCLUSAOAUT_DOC, $strDOC);		
		
		$docSEI = $array[0];		
		$anoDoc = $array[1];
		$cdSetorDoc = $array[2];
		$tpDoc = $array[3];
		$tpDoc = substr($tpDoc, 0,2);
		
		/*if(!isAtributoValido($linkSEI)){
			throw new excecaoAtributoObrigatorio("Link SEI obrigatório para inclusão de documento automatico na demanda.");
		}*/
		
		if(!isAtributoValido($tpDoc)){
			throw new excecaoAtributoObrigatorio("Tipo documento obrigatório para inclusão de documento automatico na demanda.");
		}
		
		if(!is_numeric($docSEI)){
			throw new excecaoAtributoInvalido("Doc. SEI '$docSEI' NÃO é um número.");
		}	
		
		//$iddemanda =  $vodemantram->getMsgComplementarRetornoTela();
		
		$retorno = new voDocumento();
		$retorno->ano = $anoDoc;
		$retorno->tp = $tpDoc;

		$retorno->cdSetor = $cdSetorDoc;
		$retorno->cdDocSEI = $docSEI;
			
	}
	
	return $retorno;
}

/**
 * verifica se mais de uma demanda pode ser aberta para o mesmo contrato
 * @param string $voDemanda
 * @param string $vocontratoparam
 * @throws excecaoAtributoObrigatorio
 * @return boolean
 */
function isDemandaPermitidaTermoIgual($voDemanda, $vocontratoparam=null){
	//so permitira demanda para o mesmo termo se ele for CM e a demanda NAO FOR MATER e a opcao OUTROS estiver selecionada
	//atendidos os requisitos acima, permite-se indicar tambem qq outra caracteristica	
	$vocontrato = $voDemanda->getContrato();
	if(!isContratoValido($vocontrato)){
		$vocontrato = $vocontratoparam;		
	}

	if(!isContratoValido($vocontrato)){
		throw new excecaoAtributoObrigatorio("Para informar se a demanda permite termos iguais, necessário que o contrato não seja nulo.");
	}
	
	$isReajuste = dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador(array_keys(dominioTipoDemandaContrato::getColecaoReajustamento()), $voDemanda->tpDemandaContrato);
	$isOutros = dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_OUTROS, $voDemanda->tpDemandaContrato, true);
	$isEspecieMATER = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$isDemandaMATER = dominioTipoDemandaContrato::existeItemArrayOuStrCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_MATER, $voDemanda->tpDemandaContrato, true);
	
	$permiteDemandaMesmoContrato = $voDemanda->tipo != dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO
	|| ($isEspecieMATER && (!$isDemandaMATER && ($isOutros || $isReajuste)));
	
	return $permiteDemandaMesmoContrato;	
}

function getCdContratoLinkSEIRegistro($vocontrato){
	$seiregistro = $vocontrato->getSEIRegistro();
	//$seiregistro = getTextoHTMLMouseOverTag($seiregistro, "SEI.Registro");
	return getSEIExibicaoPadraoEconti($seiregistro, false, "", "","linkContrato", null, false, "SEI.Registro");		
}


function getSEIExibicaoPadraoEconti($SEI, $linkExterno=false, $imagem="", $labelOpcional = "",$classlink="linkSEIOficial", $voDemanda=null, $comLinkCopiar=true, $textomouseover = null){
    return getSEIExibicaoPadraoEcontiArray(array($SEI, $linkExterno, $imagem, $labelOpcional,$classlink, $voDemanda, $comLinkCopiar, $textomouseover));
}

function getSEIExibicaoPadraoEcontiComDadosUnidade($SEI){
    $pArray = array($SEI);
    $pArray[8] = true;

    $retorno = getSEIExibicaoPadraoEcontiArray($pArray);
    
    $temexcecao = existeStr1NaStr2PHP("excecaoUnidadeSemAcessoSEI",$retorno);        
    if($temexcecao){
        $retorno = "Acesso negado para consulta de unidades!";
    }
    return $retorno;
}
//function getSEIExibicaoPadraoEcontiArray($SEI, $linkExterno=false, $imagem="", $labelOpcional = "",$classlink="linkNormal", $voDemanda=null, $comLinkCopiar=true, $textomouseover = null){
function getSEIExibicaoPadraoEcontiArray($pArray){
    $SEI=$pArray[0];
    $linkExterno=$pArray[1];
    $imagem=$pArray[2];
    $labelOpcional=$pArray[3];
    $classlink=$pArray[4];    
    $voDemanda=$pArray[5];
    $comLinkCopiar=$pArray[6];
    $textomouseover=$pArray[7];
    $comDadosSetoresSEI=getAtributoComoBooleano($pArray[8]);
    $arrayDimensoesImagem = $pArray[9];
    $atualizarResponsavelNoSEI = getAtributoComoBooleano($pArray[10]);
    $classImagem = $pArray[11];
    
    if(!isAtributoValido($classlink)){
        $classlink="linkSEIOficial";
    }    
        
	if(isAtributoValido($SEI)){
	    //$SEI = voDemanda::formataPRTParaApenasNumero($SEI);
		$href = "../";
		if($linkExterno){
			$href = url_sistema . "funcoes/";			
		}
		$href .= "redirecionamento.php?chave=$SEI";
		
		if(isAtributoValido($imagem)){			
		    $arrayimagemlink = array($href, $imagem, null, $textomouseover, $labelOpcional, "_blank");
			$arrayimagemlink[6] = false;
			$arrayimagemlink[8] = $arrayDimensoesImagem;
			$arrayimagemlink[9] = $classImagem; 
			$retorno = getImagemLinkArray($arrayimagemlink);				
		}else{
		    $SEI = voDemandaTramitacao::getNumeroPRTComMascara($SEI,false);
		    $classSpan = "destaque-borda-arredondada_brancofixo";
			$retorno = getTextoLink($SEI, $href, null, false, true, $classlink, $textomouseover);
			$retorno = getHTMLSpan($retorno, null, $classSpan);
			//$retorno = getTextoLink($SEI, $href, null, false, true, "linkSEIOficial", $textomouseover);
		}			
		
		if($voDemanda != null){
			$retorno .= "<br>" . getLinkPesquisaVO($voDemanda);
		}
		
		if($comDadosSetoresSEI){		    
		    $setoresSEI = exibirHTMLSetoresSEI($SEI);
		    if(isAtributoValido($setoresSEI)){
		      $retorno .= $setoresSEI;
		    }
		}
		
		/*if($comLinkCopiar){
			$seiformatado = formatarSEI($SEI, false);
			$retorno .= copiarTextoAreaTransferencia($seiformatado, $seiformatado . "_copiar");
		}*/
	}
	return $retorno;
}

function getLinkDocExibicaoPadraoEconti($numDocSEI, $linkExterno=false){
	//$href = "#";
	if(isAtributoValido($numDocSEI)){
		$href = "../";
		if($linkExterno){
			$href = url_sistema . "funcoes/";
		}
		$href .= "redirecionamento.php?chave=$numDocSEI" . CAMPO_SEPARADOR . dominioTabelas::$IN_DOC_GERADO;
	}
	return $href;
}

function getDocExibicaoPadraoEconti($numDocSEI, $linkExterno=false, $imagem="", $labelOpcional = "", $stronmouseover = ""){
	if(isAtributoValido($numDocSEI)){
		
		$href = getLinkDocExibicaoPadraoEconti($numDocSEI, $linkExterno);
		
		if(isAtributoValido($imagem)){
			$arrayimagemlink = array($href, $imagem, null, $stronmouseover, $labelOpcional, "_blank");
			$arrayimagemlink[6] = false;
			$retorno = getImagemLinkArray($arrayimagemlink);
		}else{
			$retorno = getLinkTexto($numDocSEI, $href, null, false, true);
		}
	}
	return $retorno;
}

function getDespachoPadraoDemandaUsuarioAut($texto, $ishtml=true){
	$pulolinha = "\n";
	if($ishtml){
		$pulolinha = "<br>";
	}
	return $pulolinha."[" . constantes::$NM_USUARIO_BATCH . "]:$texto";
}

/**
 *  
 * @param array $colecaoDocs colecao de VODocumento
 * @return string
 */
function retirarDocDemandaBlocoSEI($colecaoDocs, $objWS=null){
    $conector = "";
    if(!isColecaoVazia($colecaoDocs)){
        foreach ($colecaoDocs as $vodoc) {
            //$vodoc = new voDocumento();
            $iddoc = $vodoc->cdDocSEI;
            if($vodoc->isDocSEI()){
                //$tembloco = true;                
                $msg .= $conector . retirarDocumentoBlocoSTDClass($iddoc, $objWS);
                $conector = "<br>";
                /*$msg .= "<br>Doc. '$iddoc'";
                
                try {
                 retirarDocumentoBloco($idbloco, $iddoc);
                 $msg .= "Doc. '$iddoc' removido com sucesso do bloco '$idbloco'";
                 } catch (Exception $e) {
                 $msg .= $e->getMessage();
                 }
                 $msg .= "<br>";*/
            }            
        }        
    }    
    
    /*if($tembloco){
        $msg = "Lembre-se de remover do bloco de assinatura no SEI os seguintes doc´s: $msg";
    }*/
    return $msg;
}

/**
 * 
 * @param voDemanda $voDemanda
 * @param dbDemanda $dbconexaoDemandaOpcional
 * @param voDemandaTramitacao $vodemandatram
 */
function validaFechamentoDemandaSEI($voDemanda, $dbconexaoDemandaOpcional = null, $vodemandatram=null){
    //varDumpAdmin($voDemanda);
    //$voDemanda = new voDemanda();
    if($vodemandatram == null && $voDemanda instanceof voDemandaTramitacao){
        $vodemandatram = clone $voDemanda;
    }
    $SEI = $voDemanda->prt;
    
    $filtro = new filtroManterDocumento(false);
    $vodemandafiltro = new voDemanda();
    $vodemandafiltro->prt = $SEI;
    //$vodemandafiltro->tipo = dominioTipoDemandaContrato::$CD_TIPO_DEMANDA_CONTRATO;
    $vodemandafiltro->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER;    
    $filtro->vodemanda = $vodemandafiltro;
    //$filtro->vodemandaExceto = $voDemanda;
    $dbDocumento = new dbDocumento();
    if($dbconexaoDemandaOpcional != null){
        $dbDocumento->copiarConexao($dbconexaoDemandaOpcional);
    }
    
    $cdTipoDemanda = $voDemanda->tipo;
    $isDocObrigatorio = dominioTipoDemanda::isContratoObrigatorio($cdTipoDemanda);
    //PROBLEMA AQUI EH QUE PRA SABER QUE A DEMANDA FOI ENCERRADA, TEM QUE CONSULTAR NA BASE DE NOVO    
    //$isDemandaJaEncerrada = dominioSituacaoDemanda::isSituacaoDemandaConcluida($voDemanda->situacao);
    
    $consulta = $dbDocumento->consultarDocumentoDemanda($filtro);
    $existedemanda = !isColecaoVazia($consulta);
    
    $objWS = getObjetoComunicacaoSEI();
    $colecaoDemanda = array();    
    if(!$existedemanda){
        if($isDocObrigatorio && !$isDemandaJaEncerrada){
            throw new excecaoGenerica ( "Não há demanda com documentos para validar fechamento. Verifique utilizar uma situação distinta, repetindo, na sequência, a operação desejada.", 0, null, $voDemanda);
        }
    }else{
        $colecaoDemanda = getColecaoVOEntidadeDeUMAColecaoRegistroArray(array($consulta, new voDemanda()));        
        //busca agora os docs relacionados a demanda para retirar do bloco de assinatura
        $arrayparam = array($consulta, new voDocumento());
        $arrayparam[6] = array(voDemanda::$nmAtrAno => $voDemanda->ano, voDemanda::$nmAtrCd => $voDemanda->cd);
        $colecaoDocs = getColecaoVOEntidadeDeUMAColecaoRegistroArray($arrayparam);
        $log = retirarDocDemandaBlocoSEI($colecaoDocs, $objWS);
        $voDemanda->acrescentarMsgComplementarRetornoTela($log);
    }    
    
    //o SEI poderá permanecer aberto se o tamanho da colecao for > 1, contando, inclusive, a demanda que se deseja fechar
    //throw new excecaoGenerica(toString($colecaoDemanda));
    $permiteSEIAberto = sizeof($colecaoDemanda)>1;   
    
    $vocontratoDemanda = $voDemanda->getContrato();
    $naoValidaDocs = existeItemNoArrayOuString(dominioCaracteristicasDemanda::$CD_NAO_VALIDA_DOCS, $voDemanda->inCaracteristicas);
    if(isContratoValido($vocontratoDemanda)){
        //$isTipoExcecaoRegistro = $vocontratoDemanda->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
        $isTipoExcecaoRegistro = isTAC($vocontratoDemanda) || $naoValidaDocs;
        if(!$isTipoExcecaoRegistro){
            $seiregistro = $vocontratoDemanda->getSEIRegistro();
            if(!isAtributoValido($seiregistro)){
                throw new excecaoAtributoInvalido("Erro ao determinar SEI de registro!", null, $vocontratoDemanda);
            }
            
            $retRegistro = getDadosConsultarSEI($seiregistro, $objWS);
            $temSEIDeRegistro = $retRegistro !== false;
            
            $isContratoRegistradoSEI = (isAtributoValido ( $voDemanda->fase ) && existeItemNoArrayOuString ( dominioFaseDemanda::$CD_REGISTRADO, $voDemanda->fase ));
            $isContratoRegistradoSEI = $isContratoRegistradoSEI && $temSEIDeRegistro;
            $isContratoRegistradoSEI = $isTipoExcecaoRegistro || $isContratoRegistradoSEI;
            
            if (! $isContratoRegistradoSEI) {
                if($temSEIDeRegistro){
                    $msgtemp = "existente";
                }
                throw new excecaoGenerica ( "Fechamento não permitido: inclua os documentos no SEI de registro $msgtemp '$seiregistro', conforme item 'Como REGISTRAR um termo' no manual ECONTI.
									<br>Após, indique na demanda que o termo foi '" . dominioFaseDemanda::$DS_REGISTRADO . "', fechando-a em seguida | Fase demanda: '".$voDemanda->fase."' .", null, null, $voDemanda);
            }            
        }        
    }    
          
    $isSituacaoEncerrarSEI = existeItemNoArrayOuString($voDemanda->situacao, array_keys(dominioSituacaoDemanda::getColecaoEncerrada()));
    $isTramMesmoSetor = isDemandaTramitacaoMesmoSetor($voDemanda, $vodemandatram);
    $arraySetorDestinoSEI = getUnidadeSEIDestinoDemanda($vodemandatram);
    $arraySetorDestinoSEI = removerItensVaziosArray($arraySetorDestinoSEI);
    $permiteFechamentoSEIAutomatico = $isSituacaoEncerrarSEI && $isTramMesmoSetor && $arraySetorDestinoSEI != null && sizeof($arraySetorDestinoSEI) == 1;
    if($permiteFechamentoSEIAutomatico){
        $idUnidadeFechamento = $arraySetorDestinoSEI[0];
    }
    
    if(!$permiteSEIAberto && isAtributoValido($SEI)){
        //o SEI deve ser fechado tambem, porque eh a unica demanda relacionada a ele, entao ele nao pode ficar aberto
        $ret = getDadosConsultarSEI($SEI, $objWS);
        $array = getIdUnidadesRetornoSEIConsulta($ret);
        $isSEIAbertoUnidadeFechamento = $array != null && isAtributoValido($idUnidadeFechamento) && in_array($idUnidadeFechamento, $array);        
        //TENTA FECHAR AUTOMATICAMENTE BASEADO NOS PARAMETROS DETERMINADOS ACIMA
        $permiteFechamentoSEIAutomatico = $permiteFechamentoSEIAutomatico && $isSEIAbertoUnidadeFechamento;        
        
        if($permiteFechamentoSEIAutomatico){
            //throw new excecaoGenerica("CAAAAAAAALMA permite $permiteFechamentoSEIAutomatico idunid $idUnidadeFechamento mesmosetor $isTramMesmoSetor");
            $despachoSEI = $vodemandatram->textoTram;
            if(!isAtributoValido($despachoSEI)){
                $despachoSEI = "Ciência da conclusão.";
            }
            lancarAndamentoSEI($SEI, $despachoSEI, array($objWS, $idUnidadeFechamento));
            $ret = concluirProcessoSEI($objWS, $SEI, $idUnidadeFechamento);
            $msgFechamentoSEI = getMsgHTMLSucesso("SEI '$SEI' encerrado automaticamente na unidade '$idUnidadeFechamento'.");
            if(!$ret){
                $msgFechamentoSEI = getMsgHTMLErro("ERRO ao encerrar automaticamente '$SEI' na unidade '$idUnidadeFechamento'.");
            }
            $voDemanda->acrescentarMsgComplementarRetornoTela($msgFechamentoSEI);
            
        }else{
            if(!isColecaoVazia($array)){
                $arrayUnidades = dominioTabelas::getColecaoUnidades();
                $colecaoUnidadeAVerificar[] = $arrayUnidades[dominioTabelas::$CD_UNID_GEAC];
                $colecaoUnidadeAVerificar[] = $arrayUnidades[dominioTabelas::$CD_UNID_GEAC_APOST];
                foreach ($array as $unid){
                    $seiAbertoGEAC = in_array($unid, $colecaoUnidadeAVerificar);
                    $chave = array_search($unid, $arrayUnidades);
                    //varDumpAdmin("chave " . $chave);
                    
                    if($chave !== false){
                        $setores = dominioTabelas::getDescricaoStatic($chave, dominioTabelas::getColecaoNmSetorSEI());
                    }
                    //varDumpAdmin($seiAbertoGEAC);
                    if($seiAbertoGEAC){
                        if(!isAtributoValido($setores)){
                            $setores = "GEAC|GEAC-APOSTILAMENTO";
                        }
                        throw new excecaoGenerica("Fechamento não permitido: o SEI '$SEI' da demanda encontra-se aberto nos setores relacionados ($setores), sem outra demanda associada.
							<br>Encerre-o também nos setores relacionados OU inclua nova demanda associada ao mesmo SEI.");
                    }
                }
            }
        }
    }
}

function distribuirUsuRespFila($parray) {
	$vo=$parray[0];
	$idTiporesp=$parray[1];
	$vousuinfo=$parray[2];	
	$dbfilaopcional=$parray[3];
	$dbprincipal=$parray[4];

	//$vo = new voDemanda();
	if($dbfilaopcional == null){
		$dbfilaopcional = new dbFilaDistribuicao();
		$dbfilaopcional->cDb = $dbprincipal->cDb;
	}
	
	//$vofila = new voFilaDistribuicao();
	$vofila = getVOFilaDistribuicaoUsuResp($vo, $idTiporesp, $vousuinfo);
	$isvofilaNAONulo = $vofila != null;
	$isfilavalida = $isvofilaNAONulo && $vofila->isFilaValida();	
	if($isfilavalida){
		$msgcomplem = $vofila->getMensagemRetornoTelaSucesso();
		
		if(!isAtributoValido($vofila->cdSetor)){
			throw new excecaoAtributoObrigatorio("Atributo 'setor' da fila é obrigatório para indicar usuário da distribuição $msgcomplem .");
		}
		
		$dbfilaopcional->incluir($vofila);
		$retorno = clone $vofila;
	}else{
		if($isvofilaNAONulo){
			$msgcomplem = "|FILA: " . $vofila->toString();
		}
		//$vo = new voDemandaTramitacao();
		$vo->acrescentarMsgComplementarRetornoTela("Não houve inclusão de fila para o tipo '$idTiporesp'$msgcomplem");
	}
	
	return $retorno;
}

function getTextoTramitacaoAutomatica($str, $textoexistente=null){
	$conector = "";
	if(isAtributoValido($textoexistente)){
		$conector = "\n";
	}	
	$retorno = $textoexistente . $conector . "[" . constantes::$NM_USUARIO_BATCH . "]:$str"; 
	return $retorno;
}

function incluirTramitacaoRegistroDemanda($registroDemanda, $despacho, $dbconexao, $comControleTransacao=true){
    $cdSetorOrigem = $registroDemanda[voDemandaTramitacao::$nmAtrCdSetorDestino];
    $cdSetorDestino = $cdSetorOrigem;    
    return incluirTramitacaoDemanda($cdSetorOrigem, $cdSetorDestino, $registroDemanda, $despacho, $dbconexao, $comControleTransacao);
}
function incluirTramitacaoDemanda($cdSetorOrigem, $cdSetorDestino, $registroDemanda, $despacho, $dbconexao, $comControleTransacao=true){
    $vodemanda = new voDemanda();
    $vodemanda->getDadosBanco($registroDemanda);
    
    $vocontrato = $vodemanda->getContrato();
    if(!isContratoValido($vocontrato)){
        throw new excecaoGenerica("Verifique o contrato da demanda para para determinar SEI de registro.");
    }    
    
    if(!isAtributoValido($cdSetorOrigem)){
        throw new excecaoAtributoObrigatorio("Setor origem é obrigatório.");
    }
    
    if(!isAtributoValido($cdSetorDestino)){
        throw new excecaoAtributoObrigatorio("Setor destino é obrigatório.");
    }
    
    $vodemandaaux = new voDemandaTramitacao ();
    $vodemandaaux->ano = $vodemanda->ano;
    $vodemandaaux->cd = $vodemanda->cd;
    
    $dbtram = new dbDemandaTramitacao();
    $dbtram->copiarConexao($dbconexao);
    $vodemandaaux->dbprocesso = $dbtram;    
    $vodemandaaux->cdSetorDestino = $cdSetorDestino;
    $vodemandaaux->cdSetorOrigem = $cdSetorOrigem;
    $vodemandaaux->dtReferencia = getDataHoje();
    $vodemandaaux->setContrato($vocontrato);
        
    $inEnvioSEIRegistroDoc = getAtributoHTMLGETouPOST(voDemandaTramitacao::$nmAtrInCaracteristicas);
    if(getAtributoComoBooleano($inEnvioSEIRegistroDoc)){
        //throw new excecaoGenerica("Erro monitorado: atencao ao envio do termo ao SEI de registro!");        
        $vodoc = new voDocumento();
        $vodoc->getDadosBanco($registroDemanda);
        
        if(!$vodoc->isDocValido()){
            throw new excecaoAtributoInvalido("Documento inválido para envio ao SEI!");
        }        
              
        $vodemandaaux->inCaracteristicas = dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI_REGISTRO;
        $vodemandaaux->voDoc = $vodoc; 
        
        //verificar se a linha abaixo eh necessaria
        $dbtram->setVODocUpLoadSEIManual($vodoc);
        
        $log = "Selecionado envio do arquivo ao SEI de Registro!";
    }else{
        $log = "NÃO selecionado envio do arquivo ao SEI de Registro!";
    }
     
    $despacho = $despacho . "<br>$log";
    $vodemandaaux->textoTram = $despacho;
    //NAO ALTERA O VO PAI
    $dbtram->encaminharDemanda($vodemandaaux, $comControleTransacao, null, true, true);
    
    return $despacho;
    
    //encaminharDemanda(&$vo, $comControleTransacao=true, $vocontratoatualizado=null, $isTramitacaoPrincipal=true, $forcarNAOalterarVOPAI=false) {
}

/**
 * 
 * @param voDemandaTramitacao $vodemandaaux
 * @param array $pArray
 * @return string
 */
function incluirTramitacaoDemandaArray($vodemandaaux, $pArray){    
    $registroDemanda=$pArray[0];
    $dbconexao=$pArray[1];
    $comControleTransacao=getAtributoComoBooleano($pArray[2],true);
    $incaracDemandaAdicionar = $pArray[voDemanda::$nmAtrInCaracteristicas];
        
    $cdSetorOrigem=$vodemandaaux->cdSetorOrigem;
    $cdSetorDestino=$vodemandaaux->cdSetorDestino;
    
    $despacho=$vodemandaaux->textoTram;
    $inCaracteristicasTramitacao=$vodemandaaux->inCaracteristicas;
        
    $vodemanda = new voDemanda();
    $vodemanda->getDadosBanco($registroDemanda);
    $seiprincipal = $vodemanda->prt;
    
    $vocontrato = $vodemandaaux->getContrato();
    if(!$vocontrato->isContratoValido()){
        $vocontrato = $vodemanda->getContrato();
        if(!isContratoValido($vocontrato)){
            throw new excecaoGenerica("Verifique o contrato da demanda para para determinar SEI de registro.");
        }
    }
    
    if(!isAtributoValido($cdSetorOrigem)){
        throw new excecaoAtributoObrigatorio("Setor origem é obrigatório.");
    }
    
    if(!isAtributoValido($cdSetorDestino)){
        throw new excecaoAtributoObrigatorio("Setor destino é obrigatório.");
    }
        
    $dbtram = new dbDemandaTramitacao();
    $dbtram->copiarConexao($dbconexao);
    $vodemandaaux->dbprocesso = $dbtram;
    $vodemandaaux->dtReferencia = getDataHoje();
    $vodemandaaux->setContrato($vocontrato);
    $vodemandaaux->prt = $seiprincipal;
    
    $vodoc = $vodemandaaux->voDoc;
    $temDoc = $vodoc != null;    
    $temEnvioDoc = $temDoc
        && existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasDemandaTram::getColecaoEnvioArquivoSEI()), $inCaracteristicasTramitacao);    
    
    if($temEnvioDoc){
        if(!$vodoc->isDocValido()){
            throw new excecaoAtributoInvalido("Documento inválido para envio ao SEI!");
        }
        $log = "Selecionado envio do arquivo ao SEI!";
    }elseif($temDoc && $vodoc->isDocValido()){
        $log = "NÃO selecionado envio do arquivo ao SEI!";
    }
    
    $despacho = $despacho . "<br>$log";
    $vodemandaaux->textoTram = $despacho;
    
    //SO ALTERA O VO PAI SE FOR ENVIO PNCP
    //inclui identificador PNCP no econti pra marcar a demandapra buscas futuras
    $arrayNomesAtributosVOPAIAAlterar = null;
    if(isAtributoValido($incaracDemandaAdicionar)){        
        $incaracDemanda = $vodemanda->inCaracteristicas;
        $codigoPNCP = dominioCaracteristicasDemanda::$CD_INTEGRACAO_ISOLADA_PNCP;
        if(!existeItemNoArrayOuString($codigoPNCP, $incaracDemanda)){
            $incaracDemanda = voDemanda::acrescentaValorAtributoMultiplo($incaracDemanda, $codigoPNCP);
            $stdhash = voDemanda::getStdClassHashAtributosEntidade(voDemanda::$nmAtrInCaracteristicas, $incaracDemanda);
            $arrayNomesAtributosVOPAIAAlterar = voentidade::incluirItemArrayAtributoEspecifico($stdhash);
        }
    }    
    $dbtram->encaminharDemanda($vodemandaaux, $comControleTransacao, null, true, true, false, $arrayNomesAtributosVOPAIAAlterar);
    
    return $despacho;
}

/**
 * ATENCAO: na dinamica atual as funcoes exibirHTMLConsultaUnidadesSEI e getComponenteConsultaUnidadesSEI ESTAO TOTALMENTE VINCULADAS
 * CUIDADO AO ALTERAR QQ UMA DELAS  
 * @param voContratoInfo $vocontratoinfo
 * @return string
 */
function exibirHTMLConsultaUnidadesSEI($paramajax=null, $nmfuncaoJSAjax="getDadosUnidadesSEIAjax", $nmDiv="div_generico", $idTextInputDados=null){
    if(!isAtributoValido($idTextInputDados)){
        $idTextInputDados = voDemandaTramitacao::$ID_INPUT_DADOS;
    }
    $nmFuncaoAtualizarJS = "atualizarUnidadesSEI";
    $arraytext = array($idTextInputDados, $idTextInputDados, $value);
    $arraytext[4] = 8;
    $arraytext[6] = " onKeyUp='$nmFuncaoAtualizarJS()'";
    $campoinput = getInputTextGenerico($arraytext);
    
    $idTextDS = voDemandaTramitacao::$nmAtrIdUnidadeSEIEnvio;
    $arraytext = array($idTextDS, $idTextDS, $value, constantes::$CD_CLASS_CAMPO_READONLY);
    $arraytext[4] = 40;
    $campods = getInputTextGenerico($arraytext);
        
    /*** define a chave e funcao q sera passada para o ajax ****/
    //pega o nome da funcao atual para ser chamada pelo ajax quando necessario
    $nmfuncao = "getComponenteConsultaUnidadesSEI";
    if(isAtributoValido($paramajax)){
        $FUNCAOQUERY = "&funcao=$nmfuncao";
        $CHAVEQUERYparam = $paramajax . $FUNCAOQUERY;
    }
    /*** define a chave q sera passada para o ajax ****/    
    
    $campoinput .= $campods. getBorracha(array($idTextInputDados, $idTextDS, $idTextUnidadesEnvio), "limpaCampoDiv('$nmDiv');");
    $retorno .= "<b>Unidades.SEI</b>: " . $campoinput . exibirHTMLAjaxJSDivGenerico($CHAVEQUERYparam, $nmfuncaoJSAjax, $nmDiv);          
    
    $funcaoJSPaginaAtualizar = "\nfunction $nmFuncaoAtualizarJS(){"
	 . "\nvar campoinputdados = getElementByIdValido('$idTextInputDados');"
	 . "\nvar input = campoinputdados.value;"
	 . "\nvar chave = input + '&funcao=$nmfuncao';"	 	 
	 . "\nif(input.length>2){" . $nmfuncaoJSAjax ."('$nmDiv',chave);}"
	 . "\n}";
	 
	 $scriptjs = $funcaoJSPaginaAtualizar;
	 
	 $retorno .= getTagHtmlJavaScript($scriptjs);
    
    return $retorno;
}

function getComponenteConsultaUnidadesSEI($chavehtmlajax){
    $array = getColecaoUnidadesSEIFormatada();
    $tam = sizeof($array);
    $qt = 0;
    $separador = voDemandaTramitacao::$CD_CAMPO_SEPARADOR_UNIDADES_SEI; 
    $idTextDS = voDemandaTramitacao::$nmAtrIdUnidadeSEIEnvio;
    
    $jsapagarocorrencia = "campoDSSEI.value=campoDSSEI.value.replaceAll(valor,'');"; 
    //$js = "onClick=\"var campoDSSEI = getElementByIdValido('$idTextDS');campoDSSEI.value += this.value + '$separador';campoDSSEI.value = removerUltimaString('$separador', campoDSSEI.value);\"";
    $js = "onClick=\"var campoDSSEI = getElementByIdValido('$idTextDS');var valor=this.value+'$separador';if(campoDSSEI.value.indexOf(valor)==-1){campoDSSEI.value += valor;}else{ $jsapagarocorrencia}\"";
    foreach ($array as $chave => $registro){
        if(existeStr1NaStr2PHP($chavehtmlajax, $registro)){
            $nmRadio = "unidadesei";
            $idRadio = getIdComponenteHTMLPorChave($nmRadio, $chave);  
                
            $array = array($idRadio, $nmRadio, $chave);
            $array[5] = $registro;
            //$array[10] = "destaque-borda-arredondada";//getCorClassDestaqueBordaRedonda("_azul");
            $array[4] = $js;
            $array[10] = getCorClassDestaqueBordaRedonda("_branco");
            $checkbox = getCheckBoxArray($array);
            $str .= "$checkbox<br>";
            $qt++;            
        }        
    }

    $qt = complementarZerosAEsquerda($qt,2);
    $str .= getTextoHTMLNegrito("$qt registros encontrados!");    
    $html = $str;    
    return $html;
}

/**
 * consulta as unidades SEI
 * verificar a possibilidade de criar filtros para as unidades SEI
 * @return string
 */
function getColecaoUnidadesSEIFormatada(){
    $ret = listarUnidadesSEI();
    if(isResponseAPISEIValido($ret)){
        foreach ($ret as $stclassUnidade){
            $idunidade = $stclassUnidade->IdUnidade;
            $sigla = $stclassUnidade->Sigla;
            $descricao = $stclassUnidade->Descricao;
            $retorno[$idunidade] = "$sigla - $descricao";
        }
    }
    return $retorno;
}

function formatarTpDemandaContrato($tpdemandacontrato){
    $separador = "*";
    $isArrayNaoFormatado = is_array($tpdemandacontrato) && sizeof($tpdemandacontrato) == 1 && existeStringNoArray($separador, $tpdemandacontrato);
    if($isArrayNaoFormatado){
        $tpdemandacontrato = $tpdemandacontrato[0];
    }
    return $tpdemandacontrato;
}

/** 
 * @param stdClassSEIUnidadeProcedimentoAberto[] $colecao
 * * @return stdClassSEIUnidadeProcedimentoAberto
 */
function getColecaoUnidadesAbertasGEAC($colecao){
    $retorno = null;
    if(!isColecaoVazia($colecao)){
        foreach ($colecao as $unidadeAberto){
            if(dominioTabelas::isUnidadeGEAC($unidadeAberto->Unidade->IdUnidade)){
                $retorno[] = $unidadeAberto;
            }        
        }
    }
    return $retorno;
}

/** 
 * @param stdClassSEIUnidadeProcedimentoAberto[] $colecao
 * * @return stdClassSEIUnidadeProcedimentoAberto
 */
function getColecaoUnidadesAbertasDILC($colecao){
    $retorno = null;
    if(!isColecaoVazia($colecao)){
        foreach ($colecao as $unidadeAberto){
            if(dominioTabelas::isUnidadeDILC($unidadeAberto->Unidade->IdUnidade)){
                $retorno[] = $unidadeAberto;
            }        
        }
    }
    return $retorno;
}

/**
 * analisa o despacho e formata as informacoes para identificar a finalidade do SEI
 * @param string $texto
 * @return stdClassAnaliseDespachoApostilamento
 */
function analisarDespachoApostilamento(string $texto): stdClassAnaliseDespachoApostilamento
{
    include_once ("stdClassAnaliseDespachoApostilamento.php");
    $resultado = new stdClassAnaliseDespachoApostilamento();
    
    // 1. Atributo: isApostilamento
    // Busca pelas duas expressões exatas mencionadas
    $patternApostilamento = '/QUANTO (ÀS|À|à|AS|a|A) Nota de Empenho/iu';
    $resultado->isApostilamento = (bool)preg_match($patternApostilamento, $texto);
    
    // 2. Atributo: Empenhos
    // Busca o padrão "Nota de Empenho" até fechar o parênteses com o número
    $patternEmpenhos = '/Nota de Empenho .*?\(\d+\)/iu';
    preg_match_all($patternEmpenhos, $texto, $matchesEmpenhos);
    $resultado->Empenhos = $matchesEmpenhos[0] ?? [];
    
    // 3. Atributo: DocumentosSEI
    // Captura apenas os dígitos que estão dentro de parênteses
    $patternSEI = '/\((\d+)\)/';
    preg_match_all($patternSEI, $texto, $matchesSEI);
    $resultado->DocumentosSEI = $matchesSEI[1] ?? [];
    
    // 4. Atributo: Setores
    // Captura o que está entre "À" e "PARA"
    if (preg_match('/À\s+(.*?)\s+PARA/iu', $texto, $matchSetores)) {
        // Limpamos "E", "," e espaços extras para isolar as siglas
        $limpo = str_replace([',', ' E ', ' e '], ' ', $matchSetores[1]);
        $setoresArray = array_filter(explode(' ', $limpo));
        $resultado->Setores = array_values($setoresArray);
    } else {
        $resultado->Setores = [];
    }
    
    return $resultado;
}

/**
 * 
 * @param voDemanda $vo
 * @param voDemandaTramitacao $vodemandatram
 * @return boolean
 */
function isDemandaTramitacaoMesmoSetor($vo, $vodemandatram){
    $cdSetorDestino = $vo->cdSetorDestino;
    $cdSetorAtual =  $vo->cdSetorOrigem;
    if($vodemandatram != null){
        $cdSetorAtual = $vodemandatram->cdSetorOrigem;
    }
    $isTramMesmoSetor = $cdSetorDestino == $cdSetorAtual;
    return $isTramMesmoSetor;
}

/**
 * 
 * @param voDemandaTramitacao $voDemandaTramitacao
 * @return array
 */
function getUnidadeSEIDestinoDemanda($voDemandaTramitacao){    
    $unidadedestino = $voDemandaTramitacao->unidadedestino;
    if(!isAtributoValido($unidadedestino)){
        $unidadedestino = getAtributoHTMLGETouPOST(voDemandaTramitacao::$nmAtrIdUnidadeSEIEnvio);        
    }    
    if(!isAtributoValido($unidadedestino)){
        return null;
    }
    
    if(!is_array($unidadedestino)){
        $unidadedestino = explode(voDemandaTramitacao::$CD_CAMPO_SEPARADOR_UNIDADES_SEI, $unidadedestino);
    }   
    
    return $unidadedestino;
}

/**
 * @param voDemanda $vodemanda
 * @param vocontrato $vocontratoatualizado
 * @param voContratoInfo $voContratoInfo 
 * 
 */
function getArrayTextoIndicacaoSistemasExternos($vodemanda, $vocontratoatualizado=null, $voContratoInfo=null){
    $votermo = $vocontratoatualizado;    
    if($votermo == null || !$votermo->isContratoValido()){
        $votermo = $vodemanda->getContrato();
    }

    try {
        $array = getColecaoSistemaExternosContrato($votermo, $voContratoInfo);
    } catch (Exception $e) {
        $votermo->dbprocesso->copiarConexao($vodemanda->dbprocesso);
        $votermo = $votermo->dbprocesso->consultarPorChaveVO($votermo);
        $array = getColecaoSistemaExternosContrato($votermo, $voContratoInfo);
    }    
    
    if(!isColecaoVazia($array)){
        $listaSistemas = getColecaoComoStringFormatada($array);
    }else{
        //excecao ou por previsão contratual
        $listaSistemas = "DOE";
    }
    
    if(isAtributoValido($listaSistemas)){
        $listaSistemas = getMsgHTMLSucesso($listaSistemas);
        $retorno = voMensageria::getMSGIndicacaoSistemasExternos(). " $listaSistemas.";
    }    
    
    return array($retorno,$array);
}

/**
 * 
 * @param voDemanda $vo
 * @param vocontrato $vocontratoDemandaAtualizado
 */
function isDemandaQueGeraTermoFormalizado($vo, $vocontratoDemandaAtualizado, $levantarExcecao = true){
    $tpDemanda = $vo->tipo;
    $isDemandaTipoContrato = $tpDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
    $dtassinatura = $vocontratoDemandaAtualizado->dtAssinatura;
    $isContratoAssinado = isAtributoValido ($dtassinatura);
            
    if($isDemandaTipoContrato && ($vocontratoDemandaAtualizado == null || !$isContratoAssinado) && $levantarExcecao){
        throw new excecaoAtributoObrigatorio("Para análise completa de demanda de formalização contratual, o termo da demanda e sua assinatura devem ser informados.", null, $vo);
    }
    $isEspecieContratoMater =  isMaterContrato($vocontratoDemandaAtualizado);    
    $isDemandaContratoAlteracaoVLUnitario = $isDemandaTipoContrato
    && dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador ( array_keys ( dominioTipoDemandaContrato::getColecaoAlteraVLUnitario () ), $vo->tpDemandaContrato );
    
    //se for apenas demanda de analise, que nao chegou a gerar termo, mas houve analise, sendo portanto computada como demanda fechada 
    $isDemandaApenasAnaliseAlteracaoVlUnitario = $isEspecieContratoMater && $isDemandaContratoAlteracaoVLUnitario;
    
    $retorno = $isContratoAssinado && !$isDemandaApenasAnaliseAlteracaoVlUnitario;
    return $retorno ;    
}

function isSituacaoDemandaPublicacaoPermitidaArray(voContratoInfo $vocontratoinfo, vocontrato $vocontrato, array $arraySistemasExternos){
    $isTCE = in_array(constantes::$CD_FUNCAO_PUBLICAR_TCE, $arraySistemasExternos);
    $isPNCP = in_array(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $arraySistemasExternos);
    $isdoe = $vocontratoinfo->isPublicacaoDOE();
    $istermospublicacao = in_array($vocontrato->cdEspecie, dominioEspeciesContrato::getColecaoTermosPublicacao($vocontrato->inCaracteristicas));
    //throw new excecaoGenerica("eh publicado " .$istermospublicacao);
    
    //dbDemanda::validaPublicacao ( clone $vo, $vocontratopk );
    
    $temRemessa = $vocontrato != null && isAtributoValido($vocontrato->idRemessaTCE);
    $isTCEPublicado = $vocontrato != null && $temRemessa;    
    if(!$temRemessa){
        $log = "Sem Registro Remessa TCE.";
    }
    //varDumpAdmin("$istermospublicacao E ($isdoe OU $isPNCP OU ($isTCE E !$isTCEPublicado))");
    //return array($istermospublicacao && ($isdoe || $isPNCP || ($isTCE && !$isTCEPublicado)), $log);
    return array($istermospublicacao && ($isdoe || $isPNCP ||$isTCE), $log);
}

function isDemandaIndicacaoSistemasExternosValida($vodemandaparam){
    $filtro = new filtroManterDemandaTram(false);
    $db = new dbDemandaTramitacao();
    $vodemanda = new voDemanda();
    $vodemanda->copiarChavePrimaria($vodemandaparam);
    $vodemanda->texto = voMensageria::getMSGIndicacaoSistemasExternos();
    $filtro->vodemanda = $vodemanda;
    $colecao = $db->consultarTelaConsulta(new voDemandaTramitacao(), $filtro);
    return !isColecaoVazia($colecao);
}

/**
 * 
 * @param voDemanda $vodemanda
 * @return string
 */
function indicarPublicacaoDemanda($vodemanda) {        
    try {        
        $db = new dbDemanda();
        $vodemanda = $db->consultarPorChaveTelaColecaoContrato($vodemanda);
        
        $vocontrato = $vodemanda->getContrato();
        //throw new excecaoGenerica(toString($vocontrato));
        $registro = consultarDadosContratoSistemasExternos($vocontrato);
        
        $arraydados[] = $registro;
        $arraydados[] = $despachoComplementar;
        $vodemandatram = $db->indicarPublicacaoSistemasExternos($vodemanda, $arraydados);
        $retorno = getMsgHTMLSucesso ($vodemandatram->textoTram . "<br>Indicação de Publicação realizada com sucesso na tramitação da demanda!" );
    } catch ( Exception $ex ) {
        $retorno = getMsgHTMLErro($ex->getMessage());
    }
    return $retorno;
}

/**
 * 
 * @param voDemanda $vodemanda
 * @return string
 */
function gerarPublicacaoPDFDemanda($vodemanda) {
    try {
        $db = new dbDemanda();
        $registrodemanda = $db->consultarPorChaveTelaColecaoContratoRegistro($vodemanda, false)[1];
        $vodemanda->getDadosBanco($registrodemanda);
        
        $vocontrato = $vodemanda->getContrato();
        //throw new excecaoGenerica(toString($vocontrato));
        $registrocontrato = consultarDadosContratoSistemasExternos($vocontrato);
        
        $vodemandatram = $db->geraPDFPublicacaoDemanda($registrodemanda, $registrocontrato, $despachoComplementar);
        $retorno = getMsgHTMLSucesso ($vodemandatram->textoTram . "<br>Geração da publicação e envio ao SEI realizados com sucesso na tramitação da demanda!" );
    } catch ( Exception $ex ) {
        $retorno = getMsgHTMLErro($ex->getMessage());
    }
    return $retorno;
}

?>