<?php
require_once (caminho_util . "selectExercicio.php");
require_once (caminho_util . "dominio.class.php");
require_once (caminho_util . "bibliotecaSistemasExternos.php");
// require_once(caminho_util."constantes.class.php");
include_once (caminho_funcoes . "pessoa/biblioteca_htmlPessoa.php");
require_once (caminho_funcoes . "contrato/dominioTipoContrato.php");
require_once (caminho_funcoes . "contrato/dominioEspeciesContrato.php");
include_once (caminho_funcoes . "pessoa/biblioteca_htmlPessoa.php");
require_once (caminho_vos . "voProcLicitatorio.php");
require_once (caminho_vos . "voMensageria.php");
require_once (caminho_vos . "stdClassContratoProgramaIntegridade.php");

/**
 * indica se o contrato eh de arp
 * @param vocontratoinfo $vocontratoInfo
 * @throws excecaoAtributoObrigatorio
 * @return boolean
 */
function isContratoARP($vocontratoInfo, $comARPValida=true, $levantarExcecao=true){
    return isContratoARPArray(array($vocontratoInfo, $comARPValida), $levantarExcecao);
}

/**
 * 
 * @param vocontrato $vo
 */
function isTermoRerra($vo){
    return $vo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RERRATIFICACAO;
}

/**
 * 
 * @param vocontrato $voContrato
 * @param boolean $permiteInCaracteristicasVazio
 * @param boolean $isTermoSqEspecie99Valido
 * @return boolean
 */
function isContratoValido($voContrato, $permiteInCaracteristicasVazio=true, $isTermoSqEspecie99Valido = true) {
    $retorno = $voContrato != null && $voContrato->isContratoValido($permiteInCaracteristicasVazio, $isTermoSqEspecie99Valido);
	return $retorno;
}
function getContratoDet($voContrato, $detalharContratoInfo = false, $isDetalharChaveCompleta=false, $isSemTagHtml=false) {
    $registro = $vocontratotemp = $voContrato;
    if(is_array($voContrato)){
        $registro = array_merge_keys(array(), $voContrato);
        $vocontratotemp = vocontrato::getVODeRegistroBanco($registro, false);
    }
    $colecao = consultarPessoasContrato ( $vocontratotemp );
	//var_dump($colecao);
    return getContratoDetalhamento ( $registro, $colecao, $detalharContratoInfo,$isDetalharChaveCompleta, $isSemTagHtml);
}
function getColecaoContratoDet($colecao,$isDetalharChaveCompleta=false) {
	$html = "";
	//var_dump($colecao);
	if(!isColecaoVazia($colecao)){
		foreach ( $colecao as $voContrato ) {
			//echo $voContrato->toString();
			$html .= getContratoDet ( $voContrato,false,$isDetalharChaveCompleta );
		}
	}else{
		$html = "NAO ENCONTRADO";
	}
	
	//echo "teste";
	return $html;
}
function getContratoDetalhamentoAvulso($voContrato, $apenasComplemento=false){
	if (isContratoValido ( $voContrato )) {
		//$contrato = getContratoDescricaoEspecie($voContrato);
		$contrato = getDsEspecie($voContrato);		
		
		if(!$apenasComplemento){
			$contrato = formatarCodigoAnoComplemento ( $voContrato->cdContrato, $voContrato->anoContrato, dominioTipoContrato::getDescricaoStatic($voContrato->tipo ) ) . "|$contrato";
		}
	}	
	return $contrato;	
}

function getContratoDetalhamento($voContrato, $colecao=null,  $detalharContratoInfo = false, $isDetalharChaveCompleta=false, $isSemTagHtml=false) {
	$arrayParametro[0] = $voContrato;
	$arrayParametro[1] = $colecao;
	$arrayParametro[2] = $detalharContratoInfo;
	$arrayParametro[3] = $isDetalharChaveCompleta;
	$arrayParametro[8] = $isSemTagHtml;
	
	getContratoDetalhamentoParam($arrayParametro);
}

function getContratoDetalhamentoParam($arrayParametro) {
	$voContrato = $arrayParametro[0];
	$temregistroBanco = is_array($voContrato);
	if($temregistroBanco){
	    $registroBanco = array_merge_keys([], $voContrato);
	    $voContrato = vocontrato::getVODeRegistroBanco($voContrato, false);
	}
	$colecao = $arrayParametro[1];
	$lupaDetalharContratoInfo = $arrayParametro[2];
	$isDetalharChaveCompleta=$arrayParametro[3];
	$complementoDetDIVContrato=$arrayParametro[4];
	$trazerPrazoUltimaProrrogacao=$arrayParametro[5];
	$isTelaDetalharContratoInfo=$arrayParametro[6];
	$isTelaTemDemanda =$arrayParametro[7];
	$isSemTagHtml = getAtributoComoBooleano($arrayParametro[8]);
	$vodemanda = $arrayParametro[9];	
	$isTrazerSomenteAssinados = getAtributoComoBooleano($arrayParametro[10], true); 
	
	if($isTelaDetalharContratoInfo == null){
		$isTelaDetalharContratoInfo = false;
	}
	
	// $voContrato = new vocontrato();
	if ($voContrato->cdEspecie == null) {
		$voContrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	}
	if ($voContrato->sqEspecie == null) {
		$voContrato->sqEspecie = 1;
	}
		
	if($colecao == null){
		$colecao = consultarPessoasContrato ( $voContrato );
	}
	
	//$vo = new vocontrato ();

	// so exibe contrato se tiver
	if (isContratoValido ( $voContrato )) {

		$dominioTipoContrato = new dominioTipoContrato ();
		$contrato = formatarCodigoAnoComplemento ( $voContrato->cdContrato, $voContrato->anoContrato, $dominioTipoContrato->getDescricao ( $voContrato->tipo ) );

		// $voContrato = new vocontrato();
		$chaveContrato = $voContrato->getValorChaveHTML ();
		$isContratoInfo = !isAtributoValido($voContrato->sqEspecie);
		$campoContratado = getCampoContratada ( "", "", $chaveContrato );
		$temLupa = false;
		
		$voPessoaTemp = new vopessoa();
		if ($colecao != "") {
			$temLupa = true;
			//var_dump($colecao);
			if (! isArrayMultiDimensional ( $colecao )) {
				$nmpessoa = $colecao [vopessoa::$nmAtrNome];
				$docpessoa = $colecao [vopessoa::$nmAtrDoc];
				//$complemento = $colecao [vopessoa::$nmAtrObservacao];
				
				$voPessoaTemp->getDadosBanco($colecao);
				$campoContratado = getCampoContratada ( $nmpessoa, $docpessoa, $chaveContrato,$complemento,$voPessoaTemp);				
			} else {
				$campoContratado = "";
				$tamanhoColecao = count ( $colecao );
				for($i = 0; $i < $tamanhoColecao; $i ++) {
					$nmpessoa = $colecao [$i] [vopessoa::$nmAtrNome];
					$docpessoa = $colecao [$i] [vopessoa::$nmAtrDoc];
					//$complemento = $colecao [$i] [vopessoa::$nmAtrObservacao];
					
					$voPessoaTemp->getDadosBanco($colecao [$i]);
					$campoContratado .= getCampoContratada ( $nmpessoa, $docpessoa, $chaveContrato,$complemento,$voPessoaTemp) . "<br>";
				}
			}
		}
		
		if($trazerPrazoUltimaProrrogacao){
			try{
				$arrayPrazo = getNumMesesUltimaProrrogacaoHTML($voContrato);
				echo $arrayPrazo[1];
			}catch(excecaoGenerica $ex){
				echo tratarExcecaoAlertaHTML($ex);
				//tratarExcecaoHTML($ex);
			}			
		}
		
		if(!$isSemTagHtml){
			echo "<TR>";
			$thinicial = "<TH class='campoformulario' nowrap width=1%>Contrato:</TH>
					\n<TD class='campoformulario' colspan=3>";
			
			$thFinal = "</TD>
					\n</TR>";
		}		
		?>
	<INPUT type="hidden" id="<?=vocontrato::$nmAtrAnoContrato?>"
		name="<?=vocontrato::$nmAtrAnoContrato?>"
		value="<?=$voContrato->anoContrato?>">
	<INPUT type="hidden" id="<?=vocontrato::$nmAtrCdContrato?>"
		name="<?=vocontrato::$nmAtrCdContrato?>"
		value="<?=$voContrato->cdContrato?>">
	<INPUT type="hidden" id="<?=vocontrato::$nmAtrTipoContrato?>"
		name="<?=vocontrato::$nmAtrTipoContrato?>"
		value="<?=$voContrato->tipo?>">
	<?=$thinicial?>
	<INPUT  type="text" value="<?php echo($contrato);?>" class="camporeadonlyalinhadodireita" size="<?=strlen($contrato)+1?>" readonly>	
	<?php	
		//$voContrato = new vocontrato();
		$infoEmpenho = $voContrato->empenho;
		//varDumpAdmin($voContrato);
		$idEmpenhos = vocontrato::$nmAtrNumEmpenhoContrato;
		echo getInputHidden($idEmpenhos,$idEmpenhos, getMoeda($infoEmpenho));
	
		if($isDetalharChaveCompleta){
			$str = getContratoDescricaoEspecie($voContrato);
			//var_dump($voContrato);
			echo getDetalhamentoHTML("", "", $str);
			echo getInputHidden(vocontrato::$nmAtrCdEspecieContrato, vocontrato::$nmAtrCdEspecieContrato, $voContrato->cdEspecie);
			echo getInputHidden(vocontrato::$nmAtrSqEspecieContrato, vocontrato::$nmAtrSqEspecieContrato, $voContrato->sqEspecie);
			
			$isPaginaManterContrato = existeStr1NaStr2("manterContrato", $_SERVER['PHP_SELF']);
				
			//$voContrato = new vocontrato();
			$conectorVigencia = "";
			if(isAtributoValido($voContrato->dtVigenciaInicial)){
				$infoVigencia = getTextoHTMLNegrito(getData($voContrato->dtVigenciaInicial));
				$conectorVigencia = " a ";
				
				if(!$isPaginaManterContrato){
					//para nao confundir com o proprio input da dela
					$infoVigencia .= getInputHidden(vocontrato::$nmAtrDtVigenciaInicialContrato, vocontrato::$nmAtrDtVigenciaInicialContrato, $voContrato->dtVigenciaInicial);
				}
				
			}
			if(isAtributoValido($voContrato->dtVigenciaFinal)){
				$infoVigencia .= $conectorVigencia. getTextoHTMLNegrito(getData($voContrato->dtVigenciaFinal));
				
				if(!$isPaginaManterContrato){
					$infoVigencia .= getInputHidden(vocontrato::$nmAtrDtVigenciaFinalContrato, vocontrato::$nmAtrDtVigenciaFinalContrato, $voContrato->dtVigenciaFinal);
				}
			}
			
			//$voContrato = new vocontrato();
			if(isAtributoValido($voContrato->dtAssinatura)){
				if(!$isPaginaManterContrato){
					$infoVigencia .= getInputHidden(vocontrato::$nmAtrDtAssinaturaContrato, vocontrato::$nmAtrDtAssinaturaContrato, $voContrato->dtAssinatura);
				}
			}				
			
			//$voContrato = new vocontrato();
			if(isAtributoValido($voContrato->vlMensalSQL)){
				$infoValor = getTextoHTMLNegrito("Vl.Mensal:" . getMoeda($voContrato->vlMensalSQL));				
				if(!$isPaginaManterContrato){
					$infoValor .= getInputHidden(vocontrato::$nmAtrVlMensalContrato, vocontrato::$nmAtrVlMensalContrato, getMoeda($voContrato->vlMensalSQL));
				}
				
				$conectorValorContrato = "&nbsp;&nbsp;&nbsp;";
			}
			if(isAtributoValido($voContrato->vlGlobalSQL)){
				$infoValor .= $conectorValorContrato . getTextoHTMLNegrito("Vl.Global:" . getMoeda($voContrato->vlGlobalSQL));
			}				
		}
		
		$voContratoInfoPK = voContratoInfo::getVOContratoInfoDeUmVoContrato($voContrato);		
		try{
			//varDumpAdmin($voContratoInfoPK);
			$colecao = $voContratoInfoPK->dbprocesso->consultarPorChaveTela($voContratoInfoPK, false);
			$idRemessaTCEMater = $colecao[filtroManterContrato::$NmColIdRemessaTCEMater];
			$voContratoInfoPK->getDadosBanco($colecao);
		}catch (excecaoChaveRegistroInexistente $ex){
				//echooAdmin($ex->getMessage());
		    echo "<br>".getTextoHTMLDestacado("Para exibir informações complementares, realize o cadastro completo das informações GERAIS do contrato")."<br>";
		}		
				
		if ($temLupa) {			
			$voContratoInfo = new voContratoInfo();
			$voContratoInfo->cdContrato = $voContrato->cdContrato;
			$voContratoInfo->anoContrato = $voContrato->anoContrato;
			$voContratoInfo->tipo = $voContrato->tipo;
						
				//neste caso, está no contrato é detalhado
				//echo getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveContrato ) . "&nbsp;";
				echo getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveContrato,
				"lupa.png", false, true, false) . "&nbsp;";
								
				$vocontratotemp = $voContrato;
				if($temregistroBanco){
				    $vocontratotemp = $registroBanco;
				}				
				echo getLinkMovimentacoesContrato($vocontratotemp, false, true);
								
				$strcombotaoMAnterLupa = constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S";
				$strcombotaoMAnterLupa = "&$strcombotaoMAnterLupa";
								
				echo " | " . getLinkTexto("Eventos", "../" .voContratoEvento::getNmTabela()."/index.php?funcao=" . constantes::$CD_FUNCAO_LISTAR . "$strcombotaoMAnterLupa&chave=" . $voContratoInfo->getValorChaveHTML(), null, true);
				echo " | " . getLinkTexto("Itens", "../" .voContratoEventoItem::getNmTabela()."/index.php?funcao=" . constantes::$CD_FUNCAO_LISTAR . "$strcombotaoMAnterLupa&chave=" . $voContrato->getValorChaveHTML(), null, true);
								
				$nmPaginaChamada = $_SERVER['PHP_SELF'];
				$isPaginaExecucao = existeStr1NaStr2("acrescimo", $nmPaginaChamada);
				
				if(!$isPaginaExecucao){				    
    				if($isTrazerSomenteAssinados){
    					$cdOpcaoSituacaoContrato = constantes::$CD_SIM;
    					$labellinkperc = "Exibirá APENAS os eventos assinados.";
    				}else{
    					$cdOpcaoSituacaoContrato = constantes::$CD_OPCAO_TODOS;
    					$labellinkperc = "Exibirá TODOS os eventos, mesmo os NÃO assinados.";
    				}
    				echo "<SCRIPT language='JavaScript' type='text/javascript' src=" . caminho_js . "tooltip.js'></SCRIPT>";
    				echo " | " . getTextoLink("Percentuais", "../" .voContratoEvento::getNmTabela()."/det.acrescimo.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR
    				        . "&chave=" . $voContrato->getValorChaveHTML()
    				        . "&".voContratoEvento::$CD_FUNCAO_SITUACAO_CONTRATO."=$cdOpcaoSituacaoContrato", null, true, false, "linkNormal", $labellinkperc);
    				
				}
				
				$parametroBotaoLupaGeral = getParametroPermiteBotaoGeralLupa();
				$linkSistemasExternos = getLinkTexto("S.Externos", "../" .voContratoLicon::getNmTabela()."/index.php?$parametroBotaoLupaGeral&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContrato->getValorChaveHTML(), null, true);
				$vlglobal = $voContrato->vlGlobalSQL;
				$vlglobalMoeda = getMoeda($vocontrato->vlGlobalSQL);
				
				$vlDispensa = dominioDispensaLicitacao::getValorLimiteDispensa($voContratoInfoPK->cdClassificacao, false); 
				$vlDispensaMoeda = getMoeda($vlDispensa);				
				$isdispensado = $vlDispensa >= $vlglobal;				
				
				if($isdispensado){
					$linkSistemasExternos = getTextoHTMLTagMouseOver($linkSistemasExternos, "Cadastro dispensado: valor global do contrato abaixo do limite de $vlDispensaMoeda, definido pela ".dominioSituacaoContratoLicon::$DS_SITUACAO_DISPENSADO_VALOR." !");
				}
				echo " | " . $linkSistemasExternos;				
				//$voContrato = new vocontrato();				
				if(isTermoAutonomo($voContrato)){
				    $idRemessaTCEMater = $voContrato->idRemessaTCE; 
				} 
				
				if(isAtributoValido($idRemessaTCEMater)){
				    $arraytce = getLinkContratoTCEArray($voContrato, $idRemessaTCEMater);
				    $sucessotce = $arraytce[0];
				    $linktce = $arraytce[1];
				    if(!$sucessotce){
				        $linkRemessaTCE = getTextoHTMLTagMouseOver("TCE", $linktce);
				    }else{
				        $linkRemessaTCE = getLinkTexto("TCE", $linktce, null, false, true);
				    }
				     
    				echo " | $linkRemessaTCE";
				}
				
				//varDumpAdmin($voContratoInfoPK);
				if(isLinkPNCPValido($voContratoInfoPK)){
				    $arraylinkPNCP = getLinkContratoPNCPVOArray($voContratoInfoPK);
				    $linkPNCP = $arraylinkPNCP[0];
				    $isContratacaoPNCP = $arraylinkPNCP[1];
				    $dslinkpncp = "PNCP";
				    $linkPNCP = getLinkTexto($dslinkpncp, $linkPNCP, null, false, true);
				    if($isContratacaoPNCP){
				        $linkPNCP .= getTextoHTMLTagMouseOver("", "Exibindo apenas a contratação");
				    }				    
    				echo " | $linkPNCP";
				}						
				
			$conectorTemp = "<br>";			
			if(isAtributoValido($infoVigencia)){
				echo "$conectorTemp $infoVigencia";
				$conectorTemp = " |";
			}
			
			if(isAtributoValido($infoValor)){
				echo $conectorTemp.$infoValor;
				$conectorTemp = "<br>";
			}
			
			$strtemp = alertaContratoInfoNaoCadastrado($voContratoInfo);
			if(isAtributoValido($strtemp)){
				echo $conectorTemp . $strtemp;
			}
		}	
			
		try{						
			//var_dump($colecao);
			if(!isColecaoVazia($colecao)){
				$numRerra = $colecao[voContratoInfo::$NmColNumRerra];
			}
			
			//echo "rerra $sqRerra";
			$temRerra = isAtributoValido($numRerra);
			if($temRerra){
				echo getTextoHTMLTagMouseOver("|". getTextoHTMLDestacado("ReRRA($numRerra)"), "Verifique se o(s) RERRA(s) alterou(raram) dados relevantes do contrato.", true);
			}
			
			$vocontratotemp = clone $voContrato;
						
			if(!isContratoValido($vocontratotemp)){
				throw new excecaoGenerica("Selecione um contrato válido|" . getNmFuncaoChamada());
			}					
						
			$arrayContratoEnvioSAD = getInfoContratoEnvioSADPGEArray($vocontratotemp, dominioSetor::$CD_SETOR_SAD, $voContratoInfoPK, $voPessoaTemp, $vodemanda);
			$arrayContratoEnvioPGE = getInfoContratoEnvioSADPGEArray($vocontratotemp, dominioSetor::$CD_SETOR_PGE, $voContratoInfoPK, $voPessoaTemp, $vodemanda);		
				
			$isContratoEnvioSAD = $arrayContratoEnvioSAD[0];			
			$isContratoEnvioPGE = $arrayContratoEnvioPGE[0];
			$temPendenciaEnvioSAD = $arrayContratoEnvioSAD[1];
			$TemPendenciaEnvioPGE = $arrayContratoEnvioPGE[1];				
			$msgComplementarSAD = $arrayContratoEnvioSAD[2];
			$msgComplementarPGE = $arrayContratoEnvioPGE[2];
			$isExcecaoSAD = $arrayContratoEnvioSAD[3];
			$isExcecaoPGE = $arrayContratoEnvioPGE[3];
			
			$arrayInfoSAD = $arrayContratoEnvioSAD[4];
			$arrayInfoPGE = $arrayContratoEnvioPGE[4];
			
			$infoSAD = criarInfoContratoAutorizacao($arrayInfoSAD);
			if(isAtributoValido($infoSAD)){
				$infoSAD =  getTextoHTMLTagMouseOver("", $infoSAD);
			}
			$infoPGE = criarInfoContratoAutorizacao($arrayInfoPGE);
			if(isAtributoValido($infoPGE)){
				$infoPGE =  getTextoHTMLTagMouseOver("", $infoPGE);
			}
				
			//verifica se vai pra SAD ou PGE pelo valor e valida se a informacao do econti esta de acordo
			//echo getTextoHTMLNegrito(constantes::$nomeSistema . ": ");
			$strPendencia="*";
			$strUltimoTermoVigente = $vocontratotemp->getEspecieFormatada(true);
			echo getTextoHTMLDestacado("<br>Autorização", "black", true) . "($strUltimoTermoVigente)";
			
			$exibirSAD = $isContratoEnvioSAD || $isExcecaoSAD;
			$exibirPGE = $isContratoEnvioPGE || $isExcecaoPGE;
			if($exibirSAD || $exibirPGE){
				$conector = "";
				if($exibirSAD){
					$arrayAutorizacao[]=dominioAutorizacao::$CD_AUTORIZ_SAD;
					$strSetoresTemp = dominioSetor::$DS_SETOR_SAD.$infoSAD;
					//$strSetoresTemp = dominioSetor::$DS_SETOR_SAD;
					if($isExcecaoSAD){
						$strSetoresTemp .= $strPendencia;
					}
					$conector = "|";
				}
				if($exibirPGE){
					$arrayAutorizacao[]=dominioAutorizacao::$CD_AUTORIZ_PGE;
					$strSetoresTemp .= $conector. dominioSetor::$DS_SETOR_PGE.$infoPGE;
					if($isExcecaoPGE){
						$strSetoresTemp .= $strPendencia;
					}						
					$conector = "|";
				}
				$cdAutorizacaoPorValor = dominioAutorizacao::getColecaoCdAutorizacaoInterfaceAND($arrayAutorizacao);				
				//echo ":" . dominioSetor::getHtmlDetalhamento("", "", $strSetoresTemp, false);
				echo ":" . getTextoHTMLDestacado($strSetoresTemp, "blue", false);												
			}else{
				//nao precisa validar, pega a informacao do econti
				//echo ":" . dominioAutorizacao::getHtmlDetalhamento("", "", $cdAutorizacaoEconti, false, null, constantes::$DS_OPCAO_NENHUM);
				echo ":" . dominioAutorizacao::getHtmlDetalhamento("", "", constantes::$DS_OPCAO_NENHUM, false);
			}
			
			if(isAtributoValido($msgComplementarSAD)){
				echo getTextoHTMLDestacado("<br>$msgComplementarSAD", "red", true);
				//$conectorInfo = "<br>";
			}
			if(isAtributoValido($msgComplementarPGE)){
				echo getTextoHTMLDestacado("<br>$msgComplementarPGE", "red", true);
				//$conectorInfo = "<br>";
			}
			echo $conectorInfo;
			echo getInformacaoHTMLContratoInfo($voContratoInfoPK, $isTelaDetalharContratoInfo);
			 
		}catch (excecaoChaveRegistroInexistente $ex){
			//echooAdmin($ex->getMessage());
			echo "<br>".getTextoHTMLDestacado("Para exibir informações complementares, realize o cadastro completo do contrato");
		}		
				
		
		if($temPendenciaEnvioSAD || $TemPendenciaEnvioPGE){		
			$conectorPendencia = "<BR>";
			if($temPendenciaEnvioSAD){
				$msgPendencias = $conectorPendencia.dominioAutorizacao::getMSGPendenciasPorSetor(dominioSetor::$CD_SETOR_SAD);				
			}		
			if($TemPendenciaEnvioPGE){
				$msgPendencias .= $conectorPendencia . dominioAutorizacao::getMSGPendenciasPorSetor(dominioSetor::$CD_SETOR_PGE);
			}		
			if(isAtributoValido($msgPendencias)){
				echo getTextoHTMLDestacado($msgPendencias, "black", false, "asdfasdassd");
			}
		}		
		?>							
		<div id=""><?=$campoContratado?></div>
		<?php 
		if ($complementoDetDIVContrato!= null){
			echo $complementoDetDIVContrato;
		}
		
		echo $thFinal;
	}
}

function alertaContratoInfoNaoCadastrado($vocontratoinfo){
	$db = new dbContratoInfo();
	$retorno = null;
	try{
		$db->consultarPorChaveVO($vocontratoinfo);
	}catch(excecaoChaveRegistroInexistente $ex){
		$texto = "ALERTA: Informações Adicionais ao contrato inexistentes. Providencie o cadastro urgentemente.";
		$retorno = getTextoLink($texto, "../contrato_info", null, false, true);		
		//ECHO getTextoHTMLDestacado();
	}	
	return $retorno;
}

function isContratoEnvioSADPGE($voContrato, $setor, $voContratoInfoPK=null, $voContratoMater=null){
	$retorno = getInfoContratoEnvioSADPGEArray($voContrato, $setor, $voContratoInfoPK);
	return $retorno[0];
}

function getInfoContratoEnvioSADPGEArray($voContrato, $setor, $voContratoInfoPK=null, $voPessoaContratada = null, $vodemanda=null){
	return getInfoContratoEnvioSADPGEDemanda(array($voContrato, $setor, $voContratoInfoPK, $voPessoaContratada, $vodemanda));
}

function getInfoContratoEnvioSADPGEDemanda($arrayparam){
	$voContrato = $arrayparam[0];
	$setor = $arrayparam[1];
	$voContratoInfoPK=$arrayparam[2];
	$voPessoaContratada = $arrayparam[3];			
	$vodemanda=$arrayparam[4];
	
	if($voContrato == null){
		throw new excecaoGenerica("Selecione um contrato|" . getNmFuncaoChamada());
	}
	
	if($voContratoInfoPK == null){
		$voContratoInfoPK = new voContratoInfo();
		$voContratoInfoPK = voContratoInfo::getVOContratoInfoDeUmVoContrato($voContratoVerificar);
		$dbcontratoinfo = new dbContratoInfo();
		try{
			$voContratoInfoPK = $dbcontratoinfo->consultarPorChaveVO($voContratoInfoPK);
		}catch (excecaoChaveRegistroInexistente $ex){
			echo $ex->getMessage();
		}
	}
	
	if($voPessoaContratada != null){
		$inCaracteristicasPessoa = $voPessoaContratada->inCaracteristicas;
		$isDispensaPGEContratada = existeItemNoArrayOuString(dominioPessoaCaracteristicas::$CD_DISPENSA_PGE, $inCaracteristicasPessoa);
	}
	
	$isConvenio = in_array($voContrato->tipo, dominioTipoContrato::getColecaoConvenios());
	$isContratoCredenciamento = false;
	$isContratoPorEscopo = false;	
	$isContratoGestao = $voContrato->tipo == dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO;
	$isProfisco = $voContrato->tipo == dominioTipoContrato::$CD_TIPO_PROFISCO;
	//$isContratoCessao = $voContrato->tipo == dominioTipoContrato::$CD_TIPO_CESSAO_USO;
	//$voContratoInfoPK = new voContratoInfo();
	if($voContratoInfoPK != null){		
		//$isAdesaoARP = isContratoAdesaoARP($voContratoInfoPK, false);
	    $isAdesaoARP = isContratoARPArray(array($voContratoInfoPK), false);
	    
		//varDumpAdmin($voContratoInfoPK);
		if($isAdesaoARP){
			$voarp = $voContratoInfoPK->voarp;			 			
			try {
			    $registroArp = $voarp->dbprocesso->consultarPorChaveTela($voarp, false);	
			    
			    //varDumpAdmin($registroArp);
			    $voarp->getDadosBanco($registroArp);
			    
			    $voorgao = new voorgao();
			    $voorgao->getDadosBanco($registroArp);
			    $incaractOrgao = $voorgao->inCaracteristicas;
			    $incaracARP = $voarp->inCaracteristicas;
			    
			    $isAdesaoATAOrgaoExterno = existeItemNoArrayOuString(dominioCaracteristicasGestor::$CD_ORGAO_EXTERNO_PE, $incaractOrgao);
			    
			    $dtVigenciaInicioARP = $voarp->dtVigenciaInicio;
			    $dtVigenciaInicioARPhtml = getData($dtVigenciaInicioARP);
			    $isARPCorporativa = existeItemNoArrayOuString(dominioCaracteristicasARP::$CD_CONTRATO_ARP_CORPORATIVA, $incaracARP);
			    $isARPVigente2023 = $isARPCorporativa && isAtributoValido($dtVigenciaInicioARP) && isDataFimMaiorDataInicio("01/01/2023", $dtVigenciaInicioARPhtml, true);
			    
			} catch (excecaoChaveRegistroInexistente $e) {
			    echo "<br>Erro exibindo ARP: Verifique se a ARP foi incluída corretamente em " . getLinkPesquisaVO($voContratoInfoPK);
			} catch (Exception $e) {
			    echo "<br>Erro exibindo ARP: " . $e->getMessage();
			}
		}
		
		$isContratoCredenciamento = $voContratoInfoPK->inCredenciamento == constantes::$CD_SIM;
		$isContratoPorEscopo = $voContratoInfoPK->inEscopo == constantes::$CD_SIM;
		$cdArtigoDispensa = $voContratoInfoPK->vopl->cdDispensaArtigo;
		
		$isDispensaEmergencial = isAtributoValido($cdArtigoDispensa) && existeItemNoArrayOuString($cdArtigoDispensa, array_keys(dominioDispensaLicitacao::getColecaoDispensaEmergencial())); 

		$pendencias = $voContratoInfoPK->inPendencias;
		$cdAutorizacaoPorSetor = dominioAutorizacao::getCdAutorizacaoPorSetor($setor);
		$temPendencia = isAtributoValido($pendencias) &&  existeItemNoArrayOuString($cdAutorizacaoPorSetor, $pendencias);
		//$voContratoInfoPK = new voContratoInfo();
		$isObjetoPadronizadoSAD = dominioEstudoTecnicoSAD::isObjetoPadronizado($voContratoInfoPK->inEstudoTecnicoSAD);
		$isEstudoTecnico = $voContratoInfoPK->inEstudoTecnicoSAD != dominioEstudoTecnicoSAD::$CD_NAO_SEAPLICA;
		$isLocacaoVeiculo = dominioClassificacaoContrato::$CD_LOCACAO_VEICULO == $voContratoInfoPK->cdClassificacao;
		$isLocacaoImovel = dominioClassificacaoContrato::$CD_LOCACAO_IMOVEL == $voContratoInfoPK->cdClassificacao;
		$isProrrog57IncIV = dominioProrrogacaoContrato::$CD_ART57_IV == $voContratoInfoPK->inPrazoProrrogacao;
		//echo "padronizado $isObjetoPadronizadoSAD";
		
		$cdModalidadeLic = $voContratoInfoPK->vopl->cdModalidade;
	}	
		
	$voContratoVerificar = clone $voContrato;
	//varDumpAdmin($voContrato);
	$vlAComparar = 0;
	$isSAD = $setor == dominioSetor::$CD_SETOR_SAD; 
	$isPGE = $setor == dominioSetor::$CD_SETOR_PGE;

	//$voContrato = new vocontrato();
	$isMater = $voContrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;	
	if($vodemanda != null){
		//$vodemanda = new voDemanda();
		//conforme art.3-A decreto SAD
		$colecaoAVerificar = array_keys(dominioTipoDemandaContrato::getColecaoAumentoDespesa());
		try{
		    $isReajusteSADNaoFormalizado = isDemandaReajustamentoNaoNumerado($vodemanda, true, $colecaoAVerificar);
		    $isReajusteSADNaoFormalizado = $isReajusteSADNaoFormalizado && ($isLocacaoVeiculo || $isEstudoTecnico || $isARPVigente2023);		    
		}catch(Exception $ex){
		    echo "<br>" . $ex->getMessage();
		}
		//echooAdmin(" isso $isReajusteSADNaoFormalizado ");
	}
	
	//echo "teste $cdModalidadeLic";
	if(!isAtributoValido($cdModalidadeLic)){
	    $permiteLicitacao = !(isTAC($voContrato) || $isConvenio); 
		$cdModalidadeLic = $voContratoVerificar->cdModalidadeLic;		
		if($permiteLicitacao && !isAtributoValido($cdModalidadeLic)){
			$msgComplementar = $conectormsg."Preencha a modalidade da licitação para informação correta.";
			$conectormsg = "<br>";
		}
	}
	$isDispensaINEXLic = $cdModalidadeLic == dominioModalidadeProcLicitatorio::$CD_MODALIDADE_INEXIGIBILIDADE || $cdModalidadeLic == dominioModalidadeProcLicitatorio::$CD_MODALIDADE_DISPENSA;	
	$isDispensaEmergencial = $isDispensaINEXLic && $isDispensaEmergencial;
	//varDumpAdmin($voContrato);
	$isPadronizadoPGETermo = getAtributoComoBooleano($voContrato->inPGEModeloPadrao);
	$temParecerReferencial = $isPadronizadoPGETermo;
	
	//ate agora os mater de dispensa nao foram padronizados
	$isNAOPadronizadoPGEGeralAteAgora = $isMater && $isDispensaINEXLic;	
	
	if($isSAD){
		$vlAComparar = constantes::$VL_GLOBAL_ENVIO_SAD;
		if($isLocacaoImovel){
			$vlAComparar = constantes::$VL_GLOBAL_ENVIO_SAD_IMOVEL;
		}		 
	}else if ($isPGE){		
		$vlAComparar = constantes::$VL_GLOBAL_ENVIO_PGE;
		if($isDispensaINEXLic || $isAdesaoATAOrgaoExterno){
			$vlAComparar = constantes::$VL_GLOBAL_ENVIO_PGE_DISPENSA_INEX;
		}
		//echoo ("vl base: $vlAComparar");		
	}else{
		throw new excecaoGenerica("Setor para validação inválido|" . getNmFuncaoChamada());
	}
			
	//o 57 inc IV NAO tem parecer referencial ainda
	$temParecerReferencial = $temParecerReferencial && !$isProrrog57IncIV;
	$isNAOPadronizadoPGEGeralAteAgora = $isNAOPadronizadoPGEGeralAteAgora || $isProrrog57IncIV;	
	
	$numPrazoMesesTotal = 0;
	if($isLocacaoImovel){
		//$numPrazoMesesTotal = getNumMesesPrazoTotalContrato($voContratoVerificar);		
		$numPrazoMesesTotal = getNumMesesUltimaProrrogContratoEvento($voContratoVerificar);		
	}
	
	//so validaSAD se NAO for locacao imovel OU se for, e o prazo total superar NUM_PRAZO_MESES_MAXIMO_PRORROG_IMOVEIS_SAD
	$isPrazoLocacaoVistoSADCumprido = $numPrazoMesesTotal > vocontrato::$NUM_PRAZO_MESES_MAXIMO_PRORROG_IMOVEIS_SAD;
	//varDumpAdmin($numPrazoMesesTotal . " prazo total $isPrazoLocacaoVistoSADCumprido");
	//$isSADEmQualquerHipotese = $isSAD && ($isObjetoPadronizadoSAD || $isLocacaoVeiculo || $isLocacaoImovel);
	
	//hipoteses que prescindem de autorizacao
	//$voContratoVerificar = new vocontrato();
	$inCaracteristicasContrato = $voContratoVerificar->inCaracteristicas;
	$isprorrogacao = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $inCaracteristicasContrato);
	//o mater nao eh considerado novas despesas, posto que a licitacao ja passou pela aprovacao da SAD
	$geraNovasdespesas = !$isMater && existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAumentoDespesa()), $inCaracteristicasContrato);
	//echoo("$geraNovasdespesas isso!");
	
	$isApost = $voContratoVerificar->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
			
	//$voContratoVerificar = new vocontrato();
	$vaiPeloValor = false;
	
	$qtMeses = vocontrato::$NUM_PRAZO_PADRAO;			
	$vlMensal = $voContratoVerificar->vlMensal;
	if(!isAtributoValido($vlMensal)){
		$vlMensal = 0;
	}
	if(isCampoMoedaFormatadado($vlMensal)){
		$vlMensal = getVarComoDecimal($vlMensal);
		//echo $vlMensal;
	}
	//lembrar que o valor de contrato eh recuperado diferente	
	$vlReferencia = multiplicar($vlMensal,$qtMeses);	
	$vaiPeloValor =  $vlReferencia >= $vlAComparar;

	$isAtribuicaoSAD = $vaiPeloValor || $isObjetoPadronizadoSAD || $isLocacaoImovel || $isEstudoTecnico || $isLocacaoVeiculo || $isReajusteSADNaoFormalizado || $isARPCorporativa;
	$isAtribuicaoPGE = $vaiPeloValor || $isContratoGestao;	
	
	//indica quando for o caso de nao ir
	$naoVaiGeral = $isContratoCredenciamento; 
	$naoVaiSAD = ($isARPCorporativa && !$isARPVigente2023) || ($isDispensaEmergencial && !$isAtribuicaoSAD) || ($vaiPeloValor && !$geraNovasdespesas) || ($isLocacaoImovel && !$isPrazoLocacaoVistoSADCumprido) || $isProfisco || $naoVaiGeral;	
	//varDumpAdmin(" resposta: $naoVaiSAD |||| $isDispensaEmergencial || ($vaiPeloValor && !$geraNovasdespesas) || ($isLocacaoImovel && !$isPrazoLocacaoVistoSADCumprido) || $naoVaiGeral");
	$naoVaiPGE = $isApost || $temParecerReferencial || $isDispensaPGEContratada || $naoVaiGeral;
	
	$isSADSemValor = $isSAD && ($isAtribuicaoSAD && !$naoVaiSAD);
	$isPGESemValor = $isPGE && ($isAtribuicaoPGE && !$naoVaiPGE);
	//$isExcecao = $vaiPeloValor && (($isSAD && $naoVaiSAD) || ($isPGE && $naoVaiPGE));	
	$isExcecao = ($isSAD && $naoVaiSAD) || ($isPGE && $naoVaiPGE);
	
	$retorno = $vaiPeloValor || $isSADSemValor || $isPGESemValor; 
	
	$array[] = $retorno; 
	$array[] = $temPendencia;
	$array[] = $msgComplementar;
	$array[] = $isExcecao;
	
	$arrayIndicadores[dominioInfoAutorizacao::$CD_VALOR]=$vaiPeloValor;
	$arrayIndicadores[dominioInfoAutorizacao::$CD_CREDENCIAMENTO]=$isContratoCredenciamento;
	$arrayIndicadores[dominioInfoAutorizacao::$CD_APOSTILAMENTO]=$isApost;
	$arrayIndicadores[dominioInfoAutorizacao::$CD_DISPENSA_LIC]=$isDispensaINEXLic;
	$arrayIndicadores[dominioInfoAutorizacao::$CD_MATER]=$isMater;
	//$arrayIndicadores[dominioInfoAutorizacao::$CD_PRORROGACAO]=$isprorrogacao;
	
	if($isSAD){
		$arrayIndicadores[dominioInfoAutorizacao::$CD_OBJETO_PADRONIZADO]=$isObjetoPadronizadoSAD;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_LOCACAO_IMOVEL]=$isLocacaoImovel;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_LOCACAO_IMOVEL_PRAZO60]=$isPrazoLocacaoVistoSADCumprido;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_LOCACAO_VEICULO]=$isLocacaoVeiculo;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_ESTUDO_TECNICO]=$isEstudoTecnico;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_NOVAS_DESPESAS]=$geraNovasdespesas;		
		$arrayIndicadores[dominioInfoAutorizacao::$CD_EMERGENCIAL]=$isDispensaEmergencial;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_ARP_CORPORATIVA]=$isARPCorporativa;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_ARP_CORPORATIVA_2023]=$isARPVigente2023;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_REAJUSTE_ANALISADO_SAD]=$isReajusteSADNaoFormalizado;		
		$arrayIndicadores[dominioInfoAutorizacao::$CD_RECURSO_PROFISCO]=$isProfisco;
		
		//varDumpAdmin($arrayIndicadores);
	}
	
	if($isPGE){
		$arrayIndicadores[dominioInfoAutorizacao::$CD_PARECER_REFERENCIAL]=$temParecerReferencial;	
		$arrayIndicadores[dominioInfoAutorizacao::$CD_ADESAO_ATA_EXTERNA_PE]=$isAdesaoATAOrgaoExterno;		
		$arrayIndicadores[dominioInfoAutorizacao::$CD_CONTRATO_GESTAO]=$isContratoGestao;
		$arrayIndicadores[dominioInfoAutorizacao::$CD_DISPENSA_PGE_FORNECEDOR]=$isDispensaPGEContratada;		
	}
		
	$array[] = $arrayIndicadores;
	
	return $array;
}

function getContratoDescricaoEspecie($voContrato, $porExtenso = true, $omitirEspecieMater=false){
	//fica na biblioHTML
	return getDsEspecie($voContrato, $porExtenso, $omitirEspecieMater);
}

function getContratoEntradaDeDados($tipoContrato, $cdContrato, $anoContrato, $arrayCssClass, $arrayComplementoHTML, $comChaveCompletaSeNulo = true) {
	return getContratoEntradaDeDadosMais ( $tipoContrato, $cdContrato, $anoContrato, $arrayCssClass, $arrayComplementoHTML, null, $comChaveCompletaSeNulo );
}
function getContratoEntradaDeDadosMais($tipoContrato, $cdContrato, $anoContrato, $arrayCssClass, $arrayComplementoHTML, $indiceContrato, $comChaveCompletaSeNulo = true) {
	$vocontrato = new vocontrato ();
	$vocontrato->tipo = $tipoContrato;
	$vocontrato->anoContrato = $anoContrato;
	$vocontrato->cdContrato = $cdContrato;
	return getContratoEntradaDeDadosVO ( $vocontrato, $arrayCssClass, $arrayComplementoHTML, $indiceContrato, false, $comChaveCompletaSeNulo );
}
function getContratoEntradaDeDadosVO($vocontrato, $arrayCssClass, $arrayComplementoHTML, $indiceContrato, $isExibirContratadaSePreenchido, $comChaveCompletaSeNulo = true, $pIsAlterarDemanda=false) {
	return 	getContratoEntradaDeDadosVOGenerico($vocontrato, $arrayCssClass, $arrayComplementoHTML, $indiceContrato, $isExibirContratadaSePreenchido, $comChaveCompletaSeNulo, $pIsAlterarDemanda, $comChaveCompletaSeNulo);
}

function getContratoEntradaDeDadosVOSimples($vocontrato, $nmClass = "camponaoobrigatorio", $isExibirContratadaSePreenchido, $pcomChaveCompleta=false, $pIsAlterarDemanda=false, $pTemInformacoesComplementares=false) {	 
	$pArray = array($vocontrato,$nmClass,$isExibirContratadaSePreenchido,$pcomChaveCompleta,$pIsAlterarDemanda,$pTemInformacoesComplementares);	
	 return getContratoEntradaArray($pArray);	 
}

/**
 * Mais novo: recomendavel o uso se comparado ao "getContratoEntradaArray" 
 * @param array $pArray
 * @return string
 */
function getContratoEntradaArrayGenerico($pArray) {
	$vocontrato = $pArray[0];	
	$nmClass = $pArray[1];
	$isExibirContratadaSePreenchido = $pArray[2];
	$pcomChaveCompleta = $pArray[3];
	$pTemInformacoesComplementares = $pArray[4];	
	$funcaoJS = $pArray[5];
	$arrayNmCamposFormularioContrato = $pArray[6];
	$complementoHTML = $pArray[7];
	$isTpContratoMultiple = $pArray[8];
	$pIsAlterarDemanda = getAtributoComoBooleano($pArray[9]);
	
	//colocou 12 e 13 para igualar a numeracao do array enviado a funcao principal
	$nmCheckInFonteRecurso = $pArray[12];
	$opcaoCheckInFonteRecurso = $pArray[13];	
		
	//$pIsAlterarDemanda= false;

	$chamadaFuncaoJS = "\"$funcaoJS\"";

	$required = "";

	if($nmClass == null){
		$nmClass = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
	}
	//se nao for um array, cria o array de classes
	//se nao for o array, todos os componentes terao a mesma classe
	if (!is_array($nmClass)) {
		if ($nmClass == constantes::$CD_CLASS_CAMPO_OBRIGATORIO) {
			$required = "required";
		}		
		$arrayCssClass = array (
				$nmClass,
				$nmClass,
				$nmClass,
				$nmClass,
				$nmClass
		);		
	}else{
		$arrayCssClass = $nmClass;
	}
	
	//se nao for o array, todos os componentes terao o mesmo javascript
	if($funcaoJS != null){
		if (!is_array($funcaoJS)) {
			$arrayfuncaoJS = array (
					" onChange=$chamadaFuncaoJS ",
					" onBlur=$chamadaFuncaoJS ",
					" onChange=$chamadaFuncaoJS ",
					" onChange=$chamadaFuncaoJS ",
					" onBlur=$chamadaFuncaoJS ",
					);
		}else{
			$arrayfuncaoJS = $funcaoJS;
			for ($i=0; $i < count($arrayfuncaoJS);$i++){
				$htmlAtual = $arrayfuncaoJS[$i];
				$htmlAtual = "$htmlAtual $required ";
				$arrayfuncaoJS[$i] = $htmlAtual ;			
			}
		}
	}
	
	//se nao for o array, todos os componentes terao o mesmo complemento
	if($complementoHTML != null){
		if (!is_array($complementoHTML)) {
			$arraycomplementoHTML = array (
					" $required $complementoHTML ",
					" $required $complementoHTML ",
					" $required $complementoHTML ",
					" $required $complementoHTML ",
					" $required $complementoHTML ",
			);
		}else{
			$arraycomplementoHTML = $complementoHTML;
			for ($i=0; $i < count($arraycomplementoHTML);$i++){
				$htmlAtual = $arraycomplementoHTML[$i];
				$htmlAtual = "$htmlAtual $required ";
				$arraycomplementoHTML[$i] = $htmlAtual ;
			}
		}
	}
	
	$arrayparam = array($vocontrato,
	    $arrayCssClass,
	    $arrayfuncaoJS,
	    null,
	    $isExibirContratadaSePreenchido,
	    $pcomChaveCompleta,
	    $pIsAlterarDemanda,
	    $pcomChaveCompleta,
	    $arraycomplementoHTML,
	    $arrayNmCamposFormularioContrato,
	    $isTpContratoMultiple);
	
	$arrayparam[12] = $pArray[12];
	$arrayparam[13] = $pArray[13];
	$arrayparam[14] = $pArray[14];
	$arrayparam[15] = $pArray[15];
	
	return getContratoEntradaDeDadosVOGenericoArray($arrayparam);
	
	/*return 	getContratoEntradaDeDadosVOGenerico(
	    $vocontrato,
	    $arrayCssClass,
	    $arrayfuncaoJS,
	    null,
	    $isExibirContratadaSePreenchido,
	    $pcomChaveCompleta,
	    $pIsAlterarDemanda,
	    $pcomChaveCompleta,
	    $arraycomplementoHTML,
	    $arrayNmCamposFormularioContrato,
	    $isTpContratoMultiple);*/
}

/**
 * @deprecated
 * usar o getContratoEntradaArrayGenerico
 * @param string $pArray
 * @return string
 */
function getContratoEntradaArray($pArray) {
	$vocontrato = $pArray[0];
	$nmClass = $pArray[1];
	$isExibirContratadaSePreenchido = $pArray[2];
	$pcomChaveCompleta = $pArray[3];
	$pIsAlterarDemanda= $pArray[4];
	$pTemInformacoesComplementares= $pArray[5];
	$complementoHTML = $pArray[6];
		
	$pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
	$pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
	$pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
	$pNmCampoCdEspecieContrato = vocontrato::$nmAtrCdEspecieContrato;
	$pNmCampoSqEspecieContrato = vocontrato::$nmAtrSqEspecieContrato;
	$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
	
	$indiceJS = $indice;	
	$indiceJS = "''";
	
	//biblio...contrato.js
	$chamadaFuncaoJS = "\"carregaContratada($indiceJS, '$pNmCampoCdContrato', '$pNmCampoAnoContrato', '$pNmCampoTipoContrato', '$pNmCampoCdEspecieContrato', '$pNmCampoSqEspecieContrato', '$nmCampoDivPessoaContratada');$complementoHTML\"";
	
	$required = "";
	if ($nmClass == constantes::$CD_CLASS_CAMPO_OBRIGATORIO) {
		$required = "required";
	}
		
	$arrayCssClass = array (
				$nmClass,
				$nmClass,
				$nmClass,
				$nmClass,
				$nmClass
	);
		
	$arrayComplementoHTML = array (
				" $required onChange=$chamadaFuncaoJS ",
				" $required onBlur=$chamadaFuncaoJS ",
				" $required onChange=$chamadaFuncaoJS ",
				" $required onChange=$chamadaFuncaoJS ",
				" $required onBlur=$chamadaFuncaoJS ",
	);
	
	return 	getContratoEntradaDeDadosVOGenerico($vocontrato, $arrayCssClass, $arrayComplementoHTML, null, $isExibirContratadaSePreenchido, $pcomChaveCompleta, $pIsAlterarDemanda,$pcomChaveCompleta);
}

/**
 * 
 * @param string $vocontrato
 * @param string $arrayCssClass
 * @param string $arrayJavaScript
 * @param string $indiceContrato
 * @param string $isExibirContratadaSePreenchido
 * @param string $comChaveCompletaSeNulo
 * @param string $pIsAlterarDemanda
 * @param string $pcomChaveCompleta
 * @param string $arrayComplementoHTML
 * @param string $arrayNmCamposFormularioContrato
 * @return string
 */
function getContratoEntradaDeDadosVOGenerico(	
	$vocontrato,
	$arrayCssClass,
	$arrayJavaScript,
	$indiceContrato,
	$isExibirContratadaSePreenchido,
	$comChaveCompletaSeNulo = true,
	$pIsAlterarDemanda=false,
	$pcomChaveCompleta=false,
	$arrayComplementoHTML=null,
	$arrayNmCamposFormularioContrato = null,
	$isTpContratoMultiple = null){
		
		$pArray = array(	
			$vocontrato,
			$arrayCssClass,
			$arrayJavaScript,
			$indiceContrato,
			$isExibirContratadaSePreenchido,
			$comChaveCompletaSeNulo,
			$pIsAlterarDemanda,
			$pcomChaveCompleta,
			$arrayComplementoHTML,
			$arrayNmCamposFormularioContrato,
			$isTpContratoMultiple,
		);
		
	return getContratoEntradaDeDadosVOGenericoArray($pArray);
}

/**
 * 
 * @param array $pArray
 */
function getContratoEntradaDeDadosVOGenericoArray($pArray){
		$vocontrato = $pArray[0]; 
		$arrayCssClass = $pArray[1];
		$arrayJavaScript = $pArray[2]; 
		$indiceContrato = $pArray[3];
		 
		$isExibirContratadaSePreenchido = getAtributoComoBooleano($pArray[4], true);
		
		$comChaveCompletaSeNulo = $pArray[5];
		$pIsAlterarDemanda = $pArray[6];
		$pcomChaveCompleta = $pArray[7];
		$arrayComplementoHTML = $pArray[8];
		$arrayNmCamposFormularioContrato = $pArray[9];
		$isTpContratoMultiple = $pArray[10];	
		$pInAvisoTemDemandaExistenteParaMesmaEspecie = getAtributoComoBooleano($pArray[11]);
		$nmCheckInFonteRecurso = $pArray[12];
		$opcaoCheckInFonteRecurso = $pArray[13];
		$comInFonteRecurso = isAtributoValido($nmCheckInFonteRecurso);
		$marcarNenhumAoSelecionarTodos = getAtributoComoBooleano($pArray[14], true);
		$semPuloLinhaEspecie = getAtributoComoBooleano($pArray[15]);
		//$htmlInternoOpcional = $pArray[12];
					
		if($arrayNmCamposFormularioContrato == null){
			$pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
			$pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
			$pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
			$pNmCampoCdEspecieContrato = vocontrato::$nmAtrCdEspecieContrato;
			$pNmCampoSqEspecieContrato = vocontrato::$nmAtrSqEspecieContrato;
			$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
		}else{
			//echo "teste";
			$pNmCampoCdContrato = $arrayNmCamposFormularioContrato[0];
			$pNmCampoAnoContrato = $arrayNmCamposFormularioContrato[1];
			$pNmCampoTipoContrato = $arrayNmCamposFormularioContrato[2];
			$pNmCampoCdEspecieContrato = $arrayNmCamposFormularioContrato[3];
			$pNmCampoSqEspecieContrato = $arrayNmCamposFormularioContrato[4];
			$nmCampoDivPessoaContratada = $arrayNmCamposFormularioContrato[5];
		}
			
		$isTpContratoMultiple === true;
		if($isTpContratoMultiple){
			$htmlComboTipo = " multiple ";
			$pNmCampoTipoContrato = $pNmCampoTipoContrato. "[]";
		}
		
	//var_dump($pNmCampoCdEspecieContrato);
					
	//$vocontrato = new vocontrato();
	if ($vocontrato != null) {
		$tipoContrato = $vocontrato->tipo;
		$cdContrato = $vocontrato->cdContrato;
		$anoContrato = $vocontrato->anoContrato;
		$cdEspecie = $vocontrato->cdEspecie;
		$sqEspecie = $vocontrato->sqEspecie;		
	}
				
	$isOpcaoMultiplos = $indiceContrato != null;
	
	$combo = new select ( dominioTipoContrato::getColecao () );
	$comboEspecie = new select ( dominioEspeciesContrato::getColecao () );
	$selectExercicio = new selectExercicio ();
	
	$cssTipoContrato = $arrayCssClass [0];
	$cssCdContrato = $arrayCssClass [1];
	$cssAnoContrato = $arrayCssClass [2];
	$cssCdEspecieContrato = $arrayCssClass [3];
	$cssSqEspecieContrato = $arrayCssClass [4];
	
	if($arrayJavaScript != null){
		$htmlTipoContrato = $arrayJavaScript [0];
		$htmlCdContrato = $arrayJavaScript [1];
		$htmlAnoContrato = $arrayJavaScript [2];
		$htmlCdEspecieContrato = $arrayJavaScript [3];
		$htmlSqEspecieContrato = $arrayJavaScript [4];
	}
		
	if($arrayComplementoHTML != null){
		$htmlTipoContrato .= $arrayComplementoHTML [0];
		$htmlCdContrato .= $arrayComplementoHTML [1];
		$htmlAnoContrato .= $arrayComplementoHTML [2];
		$htmlCdEspecieContrato .= $arrayComplementoHTML [3];
		$htmlSqEspecieContrato .= $arrayComplementoHTML [4];
	}
	
	// parametros para a recuperacao de dados
	$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
	if ($isOpcaoMultiplos) {
		$nmCampoDivNovoContrato = vocontrato::$ID_REQ_CAMPO_CONTRATO . $indiceContrato;
		$nmCampoDivContratoAnterior = vocontrato::$ID_REQ_CAMPO_CONTRATO . ($indiceContrato - 1);
		$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome . $indiceContrato;
	}
		
	$pIDCampoCdContrato = $pNmCampoCdContrato . $indiceContrato;
	$pIDCampoAnoContrato = $pNmCampoAnoContrato . $indiceContrato;
	$pIDCampoTipoContrato = $pNmCampoTipoContrato . $indiceContrato;
	$pIDCampoCdEspecieContrato = $pNmCampoCdEspecieContrato . $indiceContrato;
	$pIDCampoSqEspecieContrato = $pNmCampoSqEspecieContrato . $indiceContrato;
	
	$strCamposALimparSeparador = $pIDCampoCdContrato . "*" . $pIDCampoAnoContrato . "*" . $pIDCampoTipoContrato;
	
	/*
	 * $nmCampoDivPessoaContratada .= $indiceContrato;
	 * $nmCampoDivNovoContrato .= $indiceContrato;
	 * $pNmCampoCdContrato .= $indiceContrato;
	 * $pNmCampoAnoContrato .= $indiceContrato;
	 * $pNmCampoTipoContrato .= $indiceContrato;
	 * $pNmCampoCdEspecieContrato .= $indiceContrato;
	 * $pNmCampoSqEspecieContrato .= $indiceContrato;
	 */
	
	if($comInFonteRecurso){
	    $array = array($nmCheckInFonteRecurso, $opcaoCheckInFonteRecurso);
	    $array[4]=true;
	    $array[12]=true;
	    $array[18] = dominioTipoFonteRecurso::getColecaoCores();
	    $array[19]="F.Recurso";
	    $array[21]=$marcarNenhumAoSelecionarTodos;	    
	    echo dominioTipoFonteRecurso::getHtmlChecksBoxArray($array);	    
	}
	
	//se nao for multiplo, fica no comeco
	$comboTipoContrato = $combo->getHtmlCombo ( $pIDCampoTipoContrato, $pNmCampoTipoContrato, $tipoContrato, true, $cssTipoContrato, false, $htmlTipoContrato.$htmlComboTipo ); 
	if(!$isTpContratoMultiple){
		echo getTextoHTMLNegrito("Tp.:".$comboTipoContrato);
	}
	
	echo getTextoHTMLNegrito("Núm.:");
	?>	
<INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)"
	id="<?=$pIDCampoCdContrato?>" name="<?=$pNmCampoCdContrato?>"
	value="<?php echo(complementarCharAEsquerda($cdContrato, "0", TAMANHO_CODIGOS_SAFI));?>"
	class="<?=$cssCdContrato?>" size="4" maxlength="3" <?=$htmlCdContrato?>>
<?php
echo getTextoHTMLNegrito("Ano: ") . $selectExercicio->getHtmlCombo ( $pIDCampoAnoContrato, $pNmCampoAnoContrato, $anoContrato, true, $cssAnoContrato, false, $htmlAnoContrato );
	
	/*$nmCamposContrato = array(
			vocontrato::$nmAtrAnoContrato.$indiceContrato,
			vocontrato::$nmAtrCdContrato.$indiceContrato,
			vocontrato::$nmAtrTipoContrato.$indiceContrato,
			vocontrato::$nmAtrCdEspecieContrato.$indiceContrato,
			vocontrato::$nmAtrSqEspecieContrato.$indiceContrato,
	);	*/
	
	$nmCamposContrato = array(
			$pIDCampoAnoContrato,
			$pIDCampoCdContrato,
			$pIDCampoTipoContrato,
			$pIDCampoCdEspecieContrato,
			$pIDCampoSqEspecieContrato,
	);	
	
	if($pIsAlterarDemanda)
		$paramAlterarDemanda = "true";
	else
		$paramAlterarDemanda = "false";
	
	if ($isOpcaoMultiplos) {
		//ATENCAO a funcao carregaPublicacaoContrato so existe na pagina de 'publicacao' MARRETA
		echo "&nbsp;" . getImagemLink ( "javascript:carregaNovoCampoContrato('$nmCampoDivNovoContrato', $indiceContrato);\" ", "sinal_mais.gif" );
		echo "&nbsp;" . getImagemLink ( "javascript:limparCampoContrato('$nmCampoDivContratoAnterior', $indiceContrato, '$nmCampoDivPessoaContratada', '$strCamposALimparSeparador',$paramAlterarDemanda);\" ", "sinal_menos.gif", "LimparContrato");
	}
		
	//echo !$pcomChaveCompleta?"chave completa false":"true";
	$conectorLinha = "<br>";
	if($semPuloLinhaEspecie){
	    $conectorLinha = "";
	}
	if($pcomChaveCompleta){
	    echo $conectorLinha;
	    echo getTextoHTMLNegrito("Sq.:");
	?>
		<INPUT type="text" id="<?=$pIDCampoSqEspecieContrato?>" name="<?=vocontrato::$nmAtrSqEspecieContrato?>" value="<?=$sqEspecie;?>"  
			class="<?=$cssSqEspecieContrato?>" size="3" maxlength=2 <?=$htmlSqEspecieContrato?>>
		<?php				
		//cria o combo
		$combo = new select(dominioEspeciesContrato::getColecao());
		echo getTextoHTMLNegrito("Espécie:").$combo->getHtmlCombo($pIDCampoCdEspecieContrato, $pNmCampoCdEspecieContrato, $cdEspecie, true, $cssCdEspecieContrato, false, $htmlCdEspecieContrato);
		
	}else if ($comChaveCompletaSeNulo) {
		
		/*$dbcontrato = new dbContratoInfo();
		$vocontratochave = new vocontrato();
		$vocontratochave = $dbcontrato->consultarPorChaveVO($vocontrato);*/		
		
	?>
		<INPUT type="hidden"
			id="<?=$pNmCampoCdEspecieContrato.$indiceContrato?>"
			name="<?=$pNmCampoCdEspecieContrato?>"
			value="<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;?>">
		<INPUT type="hidden"
			id="<?=$pNmCampoSqEspecieContrato.$indiceContrato?>"
			name="<?=$pNmCampoSqEspecieContrato?>" value="1">
	<?php	
	}
	
	if($indiceContrato != null && $indiceContrato != ""){
		echo getTextoHTMLNegrito(" $indiceContrato º REGISTRO");
	}
	
	if($isTpContratoMultiple){
		echo $comboTipoContrato;		
	}
	
	$jsComplementarBorracha = "var campotemp = getElementByIdValido('$nmCampoDivPessoaContratada');if(campotemp!=null){campotemp.innerHTML='';}";
	echo getBorracha($nmCamposContrato, $jsComplementarBorracha);
	
	if($isExibirContratadaSePreenchido){
		echo "<div id='$nmCampoDivPessoaContratada'>";
		
		if ($vocontrato != null && $vocontrato->anoContrato != null) {
			
			if($vocontrato->cdEspecie == null){
				$vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;			
			}
			if($vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
				$vocontrato->sqEspecie = 1;
			}
			
			$chaveContrato = $vocontrato->getValorChaveHTML ();		
			echo getDadosContratada ( $chaveContrato );		
		}
		echo "</div>";
	}
	//echo getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveContrato );
	if($isOpcaoMultiplos){
		echo "<div id='$nmCampoDivNovoContrato'></div>";
	}
}

function getCdAutorizacaoMaisRecenteContrato($voContrato) {
	$colecao = consultarPessoasContrato ( $voContrato );
	return getContratoDetalhamento ( $voContrato, $colecao );
}
function consultarDadosContratoCompilado($voContrato) {
	$retorno = "";
	
	if (isContratoValido ( $voContrato )) {
		$nmTabela = $voContrato->getNmTabelaEntidade ( false );
		
		$nmAtributosWhere = array (
				vocontrato::$nmAtrAnoContrato => $voContrato->anoContrato,
				vocontrato::$nmAtrCdContrato => $voContrato->cdContrato,
				vocontrato::$nmAtrTipoContrato => "'$voContrato->tipo'" 
		);
		
		$query = "SELECT * ";
		$query .= "\n FROM " . $nmTabela;
		$query .= "\n WHERE ";
		$query .= $voContrato->getValoresWhereSQL ( $voContrato, $nmAtributosWhere );
		$query .= "\n ORDER BY " . vocontrato::$nmAtrSqContrato;
		
		$db = new dbcontrato ();
		$retorno = $db->consultarEntidade ( $query, false );
		$retorno = $retorno [0];
	}
	
	// echo $query;
	return $retorno;
}
function getCampoDadosContratoSimples($nmClass = "camponaoobrigatorio", $complementoHTML=null,$comChaveCompletaSeNulo = true) {
	//return getContratoEntradaDeDadosVO(new vocontrato(), $nmClass, $complementoHTML, null, true, $comChaveCompletaSeNulo);
	return getCampoDadosContratoMultiplosPorIndice ( null, $nmClass,$complementoHTML,$comChaveCompletaSeNulo);
}
//function getCampoDadosContratoMultiplos($nmClass = "campoobrigatorio") {
function getCampoDadosContratoMultiplos($isCampoObrigatorio = true, $pcomChaveCompleta=false, $complementoHTML=null) {	
	//porque a funcao pode receber tanto um booleano quanto a string do nome da class
	if($isCampoObrigatorio || $isCampoObrigatorio == constantes::$CD_CLASS_CAMPO_OBRIGATORIO){
		$nmClass = constantes::$CD_CLASS_CAMPO_OBRIGATORIO;
	}else{
		$nmClass = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
	}
	
	$indiceQtdContrato = 1;
	$html = getCampoDadosContratoMultiplosPorIndice ( $indiceQtdContrato, $nmClass, $complementoHTML, $pcomChaveCompleta);

	return $html;
}
function getCampoDadosContratoMultiplosPorIndice($indice, $nmClass = "camponaoobrigatorio", $complementoHTML=null, $comChaveCompletaSeNulo = true) {
	//return getCampoDadosVariosContrato ( "", "", "", $indice, $nmClass,$complementoHTML,$comChaveCompletaSeNulo);
	return getCampoDadosContratoVOPorIndice ( new vocontrato(), $indice, true, $nmClass, $comChaveCompletaSeNulo, $complementoHTML);
}

function getCampoDadosColecaoContratos($colecaoContrato, $isExibirContratadaSePreenchido, $nmClass = "camponaoobrigatorio", $pIsAlterarDemanda=false) {	
	// var_dump($colecaoContrato);
	$i = 1;
	if (! isColecaoVazia ( $colecaoContrato )) {
		$html = "";		
		foreach ( $colecaoContrato as $vocontrato ) {
			
			$html .= getCampoDadosContratoVOPorIndice ( $vocontrato, $i, $isExibirContratadaSePreenchido, $nmClass, true, null, $pIsAlterarDemanda);
			
			$i ++;
		}
	} else {
		// caso nao haja contrato, abrira um contrato em branco para ser incluido
		$html = getCampoDadosContratoVOPorIndice ( null, $i, $isExibirContratadaSePreenchido, $nmClass, true,null,$pIsAlterarDemanda );
	}
}
/*function getCampoDadosVariosContrato($tipoContrato, $cdContrato, $anoContrato, $indice, $nmClass = "camponaoobrigatorio", $complementoHTML=null, $comChaveCompletaSeNulo = true) {
	
	$vocontrato = new vocontrato ();
	$vocontrato->tipo = $tipoContrato;
	$vocontrato->anoContrato = $anoContrato;
	$vocontrato->cdContrato = $cdContrato;
		
	return getCampoDadosContratoVOPorIndice ( $vocontrato, $indice, false, $nmClass, $comChaveCompletaSeNulo, $complementoHTML);
}*/
function getCampoDadosContratoVOPorIndice($vocontrato, $indice, $isExibirContratadaSePreenchido, $nmClass = "camponaoobrigatorio", $comChaveCompletaSeNulo = true, $complementoHTML=null, $pIsAlterarDemanda=false) {	
	/*
	 * $tipoContrato = $vocontrato->tipo;
	 * $cdContrato = $vocontrato->cdContrato;
	 * $anoContrato = $vocontrato->anoContrato;
	 * asdas
	 */
	$pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
	$pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
	$pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
	$pNmCampoCdEspecieContrato = vocontrato::$nmAtrCdEspecieContrato;
	$pNmCampoSqEspecieContrato = vocontrato::$nmAtrSqEspecieContrato;
	$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
	
	$indiceJS = $indice;
	if ($indice == null)
		$indiceJS = "''";
	
	$chamadaFuncaoJS = "\"carregaContratada($indiceJS, '$pNmCampoCdContrato', '$pNmCampoAnoContrato', '$pNmCampoTipoContrato', '$pNmCampoCdEspecieContrato', '$pNmCampoSqEspecieContrato', '$nmCampoDivPessoaContratada');$complementoHTML\"";
	
	$required = "";
	if ($nmClass == constantes::$CD_CLASS_CAMPO_OBRIGATORIO) {
		$required = "required";
	}
	
	//a class sera sempre nao obrigatorio
	//pois o atributo required eh utilizado para alterar a class do css
	$nmClass = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
	
	$arrayCssClass = array (
			$nmClass,
			$nmClass,
			$nmClass,
			$nmClass,
			$nmClass,
	);
	$arrayComplementoHTML = array (
			" $required onChange=$chamadaFuncaoJS ",
			" $required onBlur=$chamadaFuncaoJS ",
			" $required onChange=$chamadaFuncaoJS ",
			" $required onChange=$chamadaFuncaoJS ",
			" $required onBlur=$chamadaFuncaoJS ",
	);
	
	// $html = getContratoEntradaDeDadosMais ( $tipoContrato, $cdContrato, $anoContrato, $arrayCssClass, $arrayComplementoHTML, $indice );
	$html = getContratoEntradaDeDadosVO ( $vocontrato, $arrayCssClass, $arrayComplementoHTML, $indice, $isExibirContratadaSePreenchido, $comChaveCompletaSeNulo,$pIsAlterarDemanda);
	
	return $html;
}
/**
 * @deprecated
 * @param string $cdProcLic
 * @param string $anoProcLic
 * @param string $arrayCssClass
 * @param string $arrayComplementoHTML
 */
function getProcLicitatorioEntradaDados($cdProcLic, $anoProcLic, $arrayCssClass, $arrayComplementoHTML) {
	$selectExercicio = new selectExercicio ();
	$cssCdProcLic = $arrayCssClass [0];
	$cssAnoProcLic = $arrayCssClass [1];
	
	$htmlCdProcLic = $arrayComplementoHTML [0];
	$htmlAnoProcLic = $arrayComplementoHTML [1];
	
	$pNmCampoCdProcLicitatorio = voProcLicitatorio::$nmAtrCd;
	$pNmCampoAnoProcLicitatorio = voProcLicitatorio::$nmAtrAno;
	
	echo "Número: <INPUT type='text' onkeyup='validarCampoNumericoPositivo(this)' id='" . $pNmCampoCdProcLicitatorio . "' name='" . $pNmCampoCdProcLicitatorio . "'  value='" . complementarCharAEsquerda ( $cdProcLic, "0", TAMANHO_CODIGOS_SAFI ) . "'  class='" . $cssCdProcLic . "' size='5' maxlength='5'  " . $htmlCdProcLic . ">";
	echo "&nbsp;Ano: " . $selectExercicio->getHtmlCombo ( $pNmCampoAnoProcLicitatorio, $pNmCampoAnoProcLicitatorio, $anoProcLic, true, $cssAnoProcLic, false, $htmlAnoProcLic );
}
function consultarContratosDemanda($voDemanda) {
	$db = new dbDemanda ();
	$colecao = $db->consultarDemandaContrato ( $voDemanda );
	return $colecao;
}
function consultarDadosHTMLDemanda($voDemanda) {
	$db = new dbDemanda ();
	$colecao = $db->consultarDadosDemanda ( $voDemanda );
	return $colecao;
}
function consultarContratosPAAP($voPAAP) {
	$db = new dbPA();
	$colecao = $db->consultarContratoPAAP ( $voPAAP );
	return $colecao;
}

/**
 * 
 * @param vocontrato$vocontrato
 * @return array
 */
function consultarDadosContratoSistemasExternos($vocontrato, $levantarExcecao=true, $dbconexaoopcional=null) {
    return consultarDadosSistemasExternos($vocontrato, null, $levantarExcecao, $dbconexaoopcional);
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param string $tpDocDemandaContrato
 * @param boolean $levantarExcecao
 * @param dbprocesso $dbconexaoopcional 
 * @return array
 */
function consultarDadosSistemasExternos($vocontrato, $tpDocDemandaContrato=null, $levantarExcecao=true, $dbconexaoopcional=null) {
    $filtro = new filtroManterContrato(false);
    
    if(!isContratoValido($vocontrato)){
        throw new excecaoAtributoInvalido("Demanda sem contrato deve ser cadastrada manualmente nos Sistemas Externos.");
    }
    
    if(!isAtributoValido($tpDocDemandaContrato)){
        $tpDocDemandaContrato = dominioTpDocumento::$CD_TP_DOC_CONTRATO;
    }
    
    $filtro->tpDocDemanda = $tpDocDemandaContrato;
    $filtro->anoContrato = $vocontrato->anoContrato;
    $filtro->cdContrato = $vocontrato->cdContrato;
    $filtro->tipo = $vocontrato->tipo;
    $filtro->cdEspecie = $vocontrato->cdEspecie;
    $filtro->sqEspecie = $vocontrato->sqEspecie;
    $filtro->inDesativado = "N";   
    
    $db = new dbcontrato();
    if($dbconexaoopcional != null){
        $db->copiarConexao($dbconexaoopcional);
    }
    $colecao = $db->consultarDadosContratoSistemasExternos(array($filtro));
    
    if($levantarExcecao){
        if(isColecaoVazia($colecao)){
            throw new excecaoConsultaVazia("Consulta envio Sistema Externo vazia!");
        }else if(sizeof($colecao)>1){
            //varDumpAdmin($colecao);
            throw  new excecaoMaisDeUmRegistroRetornado("Operação não permitida: mais de um contrato encontrado para ao Sistema Externo!", 0, null, $vocontrato);
        }
    }
    
    $colecao = $colecao[0];
    
    return $colecao;
}

/**
 * verifica se ha outras demandas para o mesmo contrato que podem ser feitas juntas
 * @param string $vocontratoparam
 * @throws excecaoGenerica
 * @return string|string|void
 */
function temDemandasParaConsolidar($vocontratoparam) {
	if($vocontratoparam != null){
		$vocontrato = clone $vocontratoparam;
		if($vocontrato == null
				|| $vocontrato->anoContrato == null
				|| $vocontrato->cdContrato == null
				|| $vocontrato->tipo == null){
					throw new excecaoGenerica("Para consulta de demandas a consolidar, o contrato deve ser informado.");
		}

		$filtro = new filtroManterDemanda ( false );
		$voDemandaTemp = new voDemanda ();
		$voDemandaTramTemp = new voDemandaTramitacao();
		//$voDemandaTramTemp->cdSetorDestino = dominioSetor::$CD_SETOR_GEAC;
		$voDemandaTramTemp->situacao = array (
				dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER,
				dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_SUSPENSA,
		);		
		
		$dbprocesso = new dbDemanda();
		$filtro->vodemanda = $voDemandaTramTemp;
		$filtro->voPrincipal = $voDemandaTemp;

		$vocontrato->cdEspecie = null;
		$vocontrato->sqEspecie = null;
		$filtro->vocontrato = $vocontrato;
		$filtro->setCdHistorico("N", $voDemandaTemp);
		$filtro->isValidarConsulta = false;
		// $filtro->voPrincipal = $voDemandaTemp;
		$filtro->setaFiltroConsultaSemLimiteRegistro ();
		$filtro->fasePlanilha = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_NAO));
		
		$nmTabelaContrato = filtroManterDemanda::$NM_TABELA_DADOS_CONTRATO_DEMANDA;
		//indica os casos em que deve trazer mesmo para os termos assinados
		$isTermoMaterSQL = "$nmTabelaContrato.".vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
		$naoEhDemandaMater = " NOT " . getSQLBuscarStringCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_MATER, voDemanda::$nmAtrTpDemandaContrato);
		$permiteMesmoTermo = getSQLBuscarStringCampoSeparador(array_keys(dominioTipoDemandaContrato::getColecaoPermiteVariasDemandasMesmoTermo()), voDemanda::$nmAtrTpDemandaContrato);
		$sqlPermiteMesmoTermoAlternativo = "OR ($isTermoMaterSQL AND $naoEhDemandaMater AND $permiteMesmoTermo)";		
		//LOGICA = $isEspecieMATER && (!$isDemandaMATER && ($isOutros || $isReajuste)));
		
		$filtro->fasePlanilhaAlternativo = $sqlPermiteMesmoTermoAlternativo;

		$colecao = $dbprocesso->consultarTelaConsulta ( $voDemandaTemp, $filtro );

		//var_dump($colecao);

		$retorno[] = !isColecaoVazia($colecao);
		$retorno[] = $colecao;
	}else{
		$retorno[] = false;
		$retorno[] = "";
	}

	return $retorno;
}

function temReajustePendente($vocontratoparam) {
	
	if($vocontratoparam != null){
		$vocontrato = clone $vocontratoparam;	
		if($vocontrato == null
				|| $vocontrato->anoContrato == null
				|| $vocontrato->cdContrato == null
				|| $vocontrato->tipo == null){
					throw new excecaoGenerica("Para consulta de reajustes, o contrato deve ser informado.");
		}
	
		$filtro = new filtroManterDemanda ( false );
		$voDemandaTemp = new voDemanda ();
		$dbprocesso = new dbDemanda();
		$filtro->vodemanda = $filtro->voPrincipal = $voDemandaTemp;
		
		$vocontrato->cdEspecie = null;
		$vocontrato->sqEspecie = null;
		$filtro->vocontrato = $vocontrato;
		
		$filtro->isValidarConsulta = false;
		// $filtro->voPrincipal = $voDemandaTemp;
		$filtro->setaFiltroConsultaSemLimiteRegistro ();
		$filtro->vodemanda->situacao = array (
				dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER,
				dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_SUSPENSA,
		);
		$filtro->vodemanda->tpDemandaContrato = array(dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE);
		//traz apenas os nao assinados
		$filtro->fasePlanilha = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_NAO));
		
		$filtro->inDesativado = 'N';
		$filtro->setCdHistorico("N", $voDemandaTemp);
		
		//busca com datas mais recentes: demandas anteriores podem nao ter sido fechadas indevidamente
		$filtro->dtReferenciaInicial = "01/01/2020";	
		//$filtro->prioridadeExcludente = dominioPrioridadeDemanda::$CD_PRIORI_BAIXA;
		
		$colecao = $dbprocesso->consultarTelaConsulta ( $voDemandaTemp, $filtro );		
		//var_dump($colecao);
	
		$retorno[] = !isColecaoVazia($colecao);
		$retorno[] = $colecao;
	}else{
		$retorno[] = false;
		$retorno[] = "";		
	}
	
	return $retorno;
}

function temPAAPAberto($vocontrato) {
	$pLevantaExcecao = true;
	//$vocontrato = new vocontrato();
	$temPaapPorDoc = false;
	$temPaapPorContrato = false;
	
	if($vocontrato == null 
			|| $vocontrato->anoContrato == null 
			|| $vocontrato->cdContrato == null  
			|| $vocontrato->tipo == null){
		throw new excecaoGenerica("Para consulta de PAAP´s, o contrato deve ser informado.");
	}
	
	try{
		//$registroContratoTemp = getContratoVigentePorData($vocontrato, getDataHoje(), true, true);
		$registroContratoTemp = getUltimoContratoVigente($vocontrato);
		//var_dump($registroContratoTemp);
	
	}catch (excecaoChaveRegistroInexistente $ex){
		throw new excecaoGenerica("Verifique se o contrato foi incluído corretamente em suas funções correspondentes.");		
	}
		$voContratoDemanda = new vocontrato();
		$voContratoDemanda->getDadosBanco($registroContratoTemp[0]);
		//var_dump($voContratoDemanda);
		//echo "doc contrato" . $voContratoDemanda->docContratada;
		$docContratada = $voContratoDemanda->docContratada;
		
		if($pLevantaExcecao && $docContratada == null){
			throw new excecaoGenerica("Para consulta de PAAP´s, o documento do fornecedor deve ser informado.");
		}			
		
		//consulta primeiro para o doc da contratada		
		if($docContratada != null){		
			$filtro = new filtroManterPA(false);
			$filtro->doc = $docContratada;
	
			$db = new dbPA();
			$colecao = $db->consultarPAAP(new voPA(), $filtro);
			$temPaapPorDoc = !isColecaoVazia($colecao);
		}
		
		//se nao achou nada pelo doc, tenta pelo contrato
		if(!$temPaapPorDoc 
			&& $isContratoValido){
			$filtro = new filtroManterPA(false);

			$filtro->anoContrato = $vocontrato->anoContrato;
			$filtro->cdContrato = $vocontrato->cdContrato;
			$filtro->tipoContrato = $vocontrato->tipo;
		
			$db = new dbPA();
			$colecao = $db->consultarPAAP(new voPA(), $filtro);
			$temPaapPorContrato = !isColecaoVazia($colecao);
		}
	
	$retorno = $temPaapPorDoc || $temPaapPorContrato; 
	return $retorno;
}

function getDadosContratoMod($chave) {
	//echo $chave;
	if ($chave != null && $chave != "") {
		$vo = new vocontrato ();
		$vo->getChavePrimariaVOExplodeParam ( $chave );
		
		$array = explode ( CAMPO_SEPARADOR, $chave );
		//definido em manter.php vocontratomod carregaDadosContrato();
		$dtEfeitoModificacao = $array[6];
		$tipoModificacao = $array[7];
		
		$arrayParamComplemento = array($dtEfeitoModificacao, $tipoModificacao);
		//echo $chave;
		//var_dump($vo);
		try{
			$retorno = getCamposContratoMod($vo, $arrayParamComplemento);
		}catch(excecaoChaveRegistroInexistente $ex){
			$retorno = "Dados: <INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O CONTRATO'>\n";		
		}catch(excecaoMaisDeUmRegistroRetornado $ex){
			$retorno = "Dados: <INPUT type='text' class='camporeadonly' size=50 readonly value='MAIS DE UM T.A. VIGENTE - VERIFIQUE O CONTRATO'>\n";
		}			

	}

	return $retorno;
}

function getDadosContratoItemConsumo($chave, $tpdoc = null) {	
	$arrayparam = explode(constantes::$CD_CAMPO_SEPARADOR_AUXILIAR, $chave);
	$dtreferencia = $arrayparam[10];
	$inEscopo = $arrayparam[12];
	$numdoc = $arrayparam[13];
	$numprojeto = $arrayparam[14];
	$inArea = $arrayparam[15];
	$sq = $arrayparam[16];	
	$inAutorizacaoSaldo = $arrayparam[17];
	
	
	//$arrayparam = explode("**", $chave);
	$inCaracteristicas = $arrayparam[18];
	//varDumpAdmin($inCaracteristicas);
	if(isAtributoValido($inCaracteristicas)){
		$inCaracteristicas = explode(constantes::$CD_CAMPO_SEPARADOR_AUXILIAR, $inCaracteristicas);
		$inCaracteristicas = getStringDoArrayComSeparador($inCaracteristicas);		
	}	
	/*varDumpAdmin($chave);
	varDumpAdmin(dominioAreaSEFAZ::getDescricao($inArea));		
	varDumpAdmin(dominioProjetosCentralIT::getDescricao($numprojeto));*/	
			
	$isEscopo = getAtributoComoBooleano($inEscopo);
	//echo $inEscopo;	
	$retorno = "<INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O ".voContratoEventoItem::getTituloJSP()."'>";
	try{
		if (isAtributoValido($chave)) {
			
			if(!isAtributoValido($tpdoc)){
				$retorno .= "<br>Tpd.Documento inválido";
				return $retorno;
			}
			$vocontratoeventoitem = new voContratoEventoItem();
			$vocontratoeventoitem->vocontratoevento = new voContratoEvento();			
			$vocontratoeventoitem->getChavePrimariaVOExplodeParam($chave, false, constantes::$CD_CAMPO_SEPARADOR_AUXILIAR);
			$vocontratoeventoitem->vocontratoevento->dtReferencia = $dtreferencia;			
			
			$voconsumo = new voContratoConsumoItem();
			$voconsumo->vocontratoeventoitem = $vocontratoeventoitem;
			$voconsumo->cdItemNivel2 = $numprojeto; 
			$voconsumo->tpDoc = $tpdoc;
			$voconsumo->inAutorizacaoSaldo = $inAutorizacaoSaldo;
			$voconsumo->inCaracteristicas = $inCaracteristicas;
			$isPermissaoSaldoTotal = getAtributoComoBooleano($inAutorizacaoSaldo);
			$voconsumo->inArea = $inArea;			
			//varDumpAdmin($isPermissaoSaldoTotal);
			if($isPermissaoSaldoTotal){
				$msgcomplementar .= getTextoHTMLDestacado("Permissão de uso do saldo Total!") . "<br>";
			} 
			$voconsumo->sq = $sq;
			//varDumpAdmin($voconsumo->vocontratoeventoitem->vocontratoevento->dtReferencia);
			
			if($tpdoc == dominioTpDocConsumo::$CD_DOC_OS){
				$colecao = getArraySaldoOSItem($voconsumo, true, $isEscopo, $numdoc);
			}else{
				$voconsumo->numDoc = $numdoc;				
				$colecao = getArraySaldoFaturaItem($voconsumo); 
			}
				
			if(isColecaoVazia($colecao)){
				return $retorno;
			}
			
			$vocontratoeventoitembanco = $colecao[2];
			//var_dump($colecao);
			$votermorecuperado = $vocontratoeventoitem->vocontratoevento;

			$msgContratoRecuperado = getTextoHTMLNegrito($votermorecuperado->getMensagemRetornoTelaSucesso());
			$msgcomplementar .=  "Dados recuperados: $msgContratoRecuperado<BR>";
		}		
				
		$QTDITEM = $colecao[0];
		$valores[] = $QTDITEM;
		$valores[] = $vocontratoeventoitembanco->vlUnitario;
		$valores[] = $vocontratoeventoitembanco->fator;
		$valores[] = $colecao[1];
		
		$msgOrientacao = $colecao[3]; 

		$idText = voContratoEventoItem::$ID_REQ_ValoresItemBanco;
		//$vocontratoeventoitembanco = new voContratoEventoItem();
		$vlValoresItemBanco = getStringDoArrayComSeparador($valores);
		//varDumpAdmin($vlValoresItemBanco);
		$retorno = $msgcomplementar . $msgOrientacao . getInputHidden($idText, $idText, $vlValoresItemBanco) . getLinkTexto("Carregar.Dados", "#", "onClick='copiaDadosContratoEventoItem()'");

	}catch(Exception $ex){
		$retorno =  $ex->getMessage();
	}

	return $retorno;
}

function getDadosContratoEventoItem($chave, $isTrazerSomenteAssinados=false) {
	$db = new dbContratoEventoItem();
	//echo $chave;
	$retorno = "<INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O ".voContratoEventoItem::getTituloJSP()."'>";	
	try{
		if (isAtributoValido($chave)) {
			$vocontratoeventoitem = new voContratoEventoItem();
			$vocontratoeventoitem->getChavePrimariaVOExplodeParam($chave);
			/*$recordSet = $db->consultarPorChaveTela($vocontratoeventoitem, false);
			$vocontratoeventoitem->getDadosBanco($recordSet);*/
			$dtReferencia = $vocontratoeventoitem->vocontratoevento->dtReferencia;
			if(isAtributoValido($dtReferencia)){
				$vocontratoeventoitem->vocontratoevento->dtReferencia = getDataHoje();
			}
			//getContratoEventoItemTermoAnterior($vocontratoeventoitem, $levantarExcecao = true, $usarDataAtual=false, $pegarDataHojeSeDtReferenciaNula = false, $isTrazerSomenteAssinados = null){
			//$colecao = getContratoEventoItemTermoAnterior($vocontratoeventoitem, true, false, true, true); 
			$colecao = getContratoEventoItemTermoAnterior($vocontratoeventoitem, true, false, true, $isTrazerSomenteAssinados);
					
			if(isColecaoVazia($colecao)){
				return $retorno;
			}			
			//var_dump($colecao);
			$registro = $colecao[0];
			$vocontratoeventoitembanco = getVODeRegistroBanco($registro, new voContratoEventoItem());
			$votermorecuperado = new voContratoEvento();
			$votermorecuperado->getDadosBanco($registro);
			$msgContratoRecuperado = getTextoHTMLNegrito($votermorecuperado->getMensagemRetornoTelaSucesso());

			$votermorecuperadoCONTRATO = new vocontrato();
			$votermorecuperadoCONTRATO->getDadosBanco($registro);			
			if(!isAtributoValido($votermorecuperadoCONTRATO->dtAssinatura)){
			    $msgContratoRecuperado .= "<br>".getTextoHTMLDestaqueAmarelo("ATENÇÃO: Termo NÃO ASSINADO. Confirme se deseja utilizá-lo mesmo assim!");
			}
			
			echo "Dados recuperados: $msgContratoRecuperado<BR>";				
		}
		$valores[] = $vocontratoeventoitembanco->qtd;  
		$valores[] = $vocontratoeventoitembanco->vlUnitario;
		$valores[] = $vocontratoeventoitembanco->fator;
		$valores[] = $vocontratoeventoitembanco->vlItem;
		
		$idText = voContratoEventoItem::$ID_REQ_ValoresItemBanco;
		//$vocontratoeventoitembanco = new voContratoEventoItem();
		$retorno = getInputHidden($idText, $idText, getStringDoArrayComSeparador($valores)) . getLinkTexto("Carregar.Dados", "#", "onClick='copiaDadosContratoEventoItem()'");
		$idcampovlitem = getIdCampoBase(voContratoEventoItem::$nmAtrVlItem);
		$retorno .= getInputHidden($idcampovlitem, $idcampovlitem, $vocontratoeventoitembanco->vlItem);
		
	}catch(Exception $ex){
		$retorno =  $ex->getMessage();
	}

	return $retorno;
}

function getDadosContratoEvento($chave, $vocontratoeventoparam=null, $isTrazerSomenteAssinados = true) {
	$db = new dbContratoEvento();
		
	//echo $chave;
	try{
		if (isAtributoValido($chave)) {
			$vocontratoevento = new voContratoEvento();
			$vocontratoevento->getChavePrimariaVOExplodeParam($chave);
			$recordSet = $db->consultarPorChaveTela($vocontratoevento, false);
			$vocontratoevento->getDadosBanco($recordSet);
			
			$vocontratoinfo = new voContratoInfo();
			$vocontratoinfo->getDadosBanco($recordSet);
			
		}else if ($vocontratoeventoparam != null) {
			$vocontratoevento = clone $vocontratoeventoparam;
			//$vocontratoevento = new voContratoEvento();
			$vocontratoinfo = new voContratoInfo();
			$vocontratoinfo->anoContrato = $vocontratoevento->vocontrato->anoContrato; 
			$vocontratoinfo->cdContrato = $vocontratoevento->vocontrato->cdContrato;
			$vocontratoinfo->tipo = $vocontratoevento->vocontrato->tipo;
			$dbinfo = new dbContratoInfo();
			$vocontratoinfo = $dbinfo->consultarPorChaveVO($vocontratoinfo);
			$dtbase = $vocontratoinfo->dtBaseReajuste;
			if(!isAtributoValido($dtbase)){
			    $dtbase = $vocontratoinfo->dtProposta;
			}
		}
		
		putObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO, $vocontratoevento);
		
		//varDumpAdmin($vocontratoinfo);
		
			//$retorno = getContratoDetalhamento($vocontratoevento->vocontrato, null, false, true);
			$comp .= " |Tipo:" . dominioTipoContratoEvento::getHtmlDetalhamento("","", $vocontratoevento->tp);
			$comp .= getInputHidden(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, $vocontratoevento->tp);
			$comp .= getInputHidden(voContratoEvento::$nmAtrSq, voContratoEvento::$nmAtrSq, $vocontratoevento->sq);
			$comp .= getInputHidden(voContratoInfo::$nmAtrInEscopo, voContratoInfo::$nmAtrInEscopo, $vocontratoinfo->inEscopo);
			$idDtReferencia = voContratoEvento::$nmAtrDtReferencia;
			$idDtBase = voContratoInfo::$nmAtrDtBaseReajuste;
			$comp .= " |Dt.Referência:" . getInputTextData($idDtReferencia, $idDtReferencia, getData($vocontratoevento->dtReferencia), constantes::$CD_CLASS_CAMPO_READONLY);
			$comp .= " |Dt.Base.Reajuste:" . getInputTextData($idDtBase, $idDtBase, getData($dtbase), constantes::$CD_CLASS_CAMPO_READONLY);
			$comp .= " |Vl.Mensal: " . getInputText($idText, $nmText, getMoeda($vocontratoevento->vlMensal), constantes::$CD_CLASS_CAMPO_READONLY_DIREITA);
			$comp .= " |Vl.Global: " . getInputText($idText, $nmText, getMoeda($vocontratoevento->vlGlobal), constantes::$CD_CLASS_CAMPO_READONLY_DIREITA);			
			$comp .= getInputHidden(voContratoEvento::$nmAtrVlIndice, voContratoEvento::$nmAtrVlIndice, $vocontratoevento->vlIndice);
			$comp .= dominioCaracteristicasContratoEvento::getHtmlChecksBoxDetalhamento("", $vocontratoevento->inCaracteristicas, 1, false, null, false, "Carac.Evento");	
			$comp .= dominioCaracteristicasContratoInfo::getHtmlChecksBoxDetalhamento("", $vocontratoinfo->inCaracteristicas, 1, false, null, false, "Carac.Geral");
			$comp .= getInputHidden(voContratoInfo::$IDREQInLote
			        , voContratoInfo::$IDREQInLote
			        , getAtributoBooleanoComoString(existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_POR_LOTE, $vocontratoinfo->inCaracteristicas)));			
						
			$arrayparamcontrato = array($vocontratoevento->vocontrato, null, false, true, $comp);
			//traz os percentuais de todos os eventos e nao somente os assinados
			$arrayparamcontrato[10] = $isTrazerSomenteAssinados;
			$retorno = getContratoDetalhamentoParam($arrayparamcontrato);	
			
			$array = getArrayHTMLInfoTermoNaoNumerado($vocontratoevento, "campoformulario", 4);
			$alertaTermoNaoNumerado = $array[2];
			
			$retorno .= getTextoHTMLDestacado($alertaTermoNaoNumerado);
			
			//varDumpAdmin($alertaTermoNaoNumerado);
				
			
		}catch(excecaoChaveRegistroInexistente $ex){
			$retorno = "<INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O CONTRATO'>";
		}
	
	return $retorno;
}

function getDadosContratoLicon($chave) {
	//echo $chave;
	if (isAtributoValido($chave)) {
			$vo = new vocontrato ();
			$vo->getChavePrimariaVOExplodeParam ( $chave );
			$dbcontrato = new dbcontrato();
			//$dbcontrato = new dbContratoInfo();
			//$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vo);			
			try{
				$recordSet = $dbcontrato->consultarPorChaveTela($vo, false);
				//varDumpAdmin($recordSet);
				$retorno = getCamposContratoLicon($recordSet);
			}catch(excecaoChaveRegistroInexistente $ex){
				$retorno = "Dados: <INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O CONTRATO'>\n";
			}
						
	}

	return $retorno;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param boolean $levantarexcecao
 * @param boolean $consultaBase
 * @return vocontrato
 */
function getContratoMaterVO($vocontrato, $levantarexcecao= true, $consultaBase = true){
	//echo $vocontrato->toString();
	try{
	    if($consultaBase){
	        $registro = getRegistroContratoMater($vocontrato);	
    		if($registro != null){
    			$retorno = new vocontrato();
    			$retorno->getDadosBanco($registro);
    			//varDumpAdmin($registro[0]);
		     }
	    }else{
	        $retorno = clone $vocontrato;
	        $retorno->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	        $retorno->sqEspecie = 1;
	    }
	}catch(Exception $ex){
		if($levantarexcecao){
			throw $ex;
		}
	}
	
	return $retorno;
}

/**
 * @deprecated
 * usar o getRegistroContratoMater
 * @param vocontrato $vocontrato
 * @return string[]
 */
function getContratoMater($vocontrato){
    return getColecaoContratoMater($vocontrato);
}
function getRegistroContratoMater($vocontrato){
    $array = getColecaoContratoMater($vocontrato);
    if(!isColecaoVazia($array)){
        $retorno = $array[0];
    }
    return $retorno;
}
function getColecaoContratoMater($vocontrato){
	$db = new dbcontrato();	
	$vocontratoTemp = clone $vocontrato;
	$vocontratoTemp->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$vocontratoTemp->sqEspecie = 1;
	$recordset = $db->consultarContratoPorChave($vocontratoTemp, false);	
	if(isColecaoVazia($recordset)){
		throw new excecaoChaveRegistroInexistente("BiblioHtmlContrato. getContratoMater.");
	}

	if(count($recordset) > 2){
		throw new excecaoMaisDeUmRegistroRetornado();
	}
	return $recordset;	
}

/**
 * retorna a consulta de consolidacao de um contrato especifico
 * @param string $vocontrato
 * @throws excecaoChaveRegistroInexistente
 * @return string|string
 */
function getContratoConsolidacao($vocontrato, $pArray=null){
	$comefeitos=$pArray[0];
	$tpVigencia=$pArray[1];
	if($comefeitos == null){
		$comefeitos = true;
	}
	//varDumpAdmin($vocontrato);
	//$vocontrato = new vocontrato();
	$filtro = new filtroConsultarContratoConsolidacao(false);
	$filtro->tipo = $vocontrato->tipo;
	$filtro->cdContrato = $vocontrato->cdContrato;
	$filtro->anoContrato = $vocontrato->anoContrato;
	if($comefeitos){
		$filtro->faseDemanda = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_SIM));
	}
	if(isAtributoValido($tpVigencia)){
		$filtro->tpVigencia = $tpVigencia;
	}

	$db = new dbContratoInfo();
	$recordset = $db->consultarTelaConsultaConsolidacao($filtro);
	if(isColecaoVazia($recordset)){
		throw new excecaoChaveRegistroInexistente("BiblioHtmlContrato. " . __FUNCTION__);		
	}

	return $recordset;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param String $pData
 * @param boolean $isTpVigenciaMAxSq
 * @param boolean $inTrazerVigenciaFutura
 * @param boolean $isLevantarExcecao
 * @return string|void|array
 */
function getContratoVigentePorData($vocontrato, $pDataHTML = null, $isTpVigenciaMAxSq=false, $inTrazerVigenciaFutura = false, $isLevantarExcecao=true){
    $pArray = array($vocontrato, $pDataHTML, $isTpVigenciaMAxSq, $inTrazerVigenciaFutura);
    $retorno = getContratoVigentePorArray($pArray, $isLevantarExcecao);	
	//varDumpAdmin($retorno);
	return $retorno;
}

/**
 * 
 * @param vocontrato $votermo
 * @return vocontrato
 */
function getVOContratoTermoAnterior($votermo, $inTrazerVigenciaFutura = true){
    if($votermo != null){
        $registrotemp =  getContratoTermoAnterior(clone $votermo, true, $inTrazerVigenciaFutura); 
        //varDumpAdmin($registrotemp);
        $registrocontrato = $registrotemp[0];
        $vocontratoatual = new vocontrato();
        $vocontratoatual->getDadosBanco($registrocontrato);
    }
    return $vocontratoatual;
}

/**
 * considera a busca por um contrato vigente ainda que se trate de um RERRa de um MATER
 * cujo um dos efeitos é alterar a vigencia do proprio MATER o que provocaria retorno nulo se a busca fosse feita de forma convencional
 * @param vocontrato $vocontrato
 * @param string $pDataHTML
 * @param boolean $isTpVigenciaMAxSq
 * @param boolean $inTrazerVigenciaFutura
 * @param boolean $isLevantarExcecao
 * @return array
 */
function getContratoTermoAnterior($vocontrato, $isTpVigenciaMAxSq=false, $inTrazerVigenciaFutura = false, $inTrazerAssinados = true, $pDataHTMLOpcional = null, $isLevantarExcecao=true){
    if(!isAtributoValido($pDataHTMLOpcional) && isAtributoValido($vocontrato->dtVigenciaInicial)){
        $pDataHTMLOpcional = somarOuSubtrairDias($vocontrato->dtVigenciaInicial, 1, "-", false);
    } 
    
    $pArray = array($vocontrato, $pDataHTMLOpcional, $isTpVigenciaMAxSq, $inTrazerVigenciaFutura);
    $pArray[7] = $inTrazerAssinados;
    try {        
        $retorno = getContratoVigentePorArray($pArray, $isLevantarExcecao);
    } catch (excecaoChaveRegistroInexistente $e) {
        $isRerra = isTermoRerra($vocontrato);
        $incaracContrato = $vocontrato->inCaracteristicas;
        $isnaovalidatamodvigencia = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_NAO_VALIDA_DATA, $incaracContrato) 
        && existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_ALTERACAO_VIGENCIA, $incaracContrato);
        //Em 03.06.2026 SITUACAO MUITO ESPECIFICA QUE OCORREU COM O SEI 002.2025.SEFAZ.001
        //quando a SAD autorizou retroagir o contrato pra antes da data de assinatura original
        $isTermoSADGenerico = $vocontrato->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD && $isnaovalidatamodvigencia;
        if($isRerra || $isTermoSADGenerico){
            $pArray[1] = $vocontrato->dtAssinatura;
            $retorno = getContratoVigentePorArray($pArray, $isLevantarExcecao);            
        }else{
            throw new excecaoGenerica("ERRO MONITORADO. Informe ao gestor do sistema a respeito da consulta por termo vigente considerando RERRA.", 0, null, $vocontrato);
        }
    }
    
    return $retorno;
}

function getUltimoContratoVigenteValido($vocontrato, $pDtVigencia=null, $levantarExcecao=true){ 
	//valido eh o que foi assinado
	//se fosse publicado, corre o risco de ser assinado mas nao publicado e retornar nulo
	return getUltimoContratoVigente($vocontrato, $pDtVigencia, null, true, $levantarExcecao);
}

function getUltimoContratoVigente($vocontrato, $pDtVigencia=null, $inTrazerPublicados=null, $inTrazerAssinados=null, $levantarExcecao=true){ 
	$pArrayContratoRetorno = array($vocontrato, $pDtVigencia, true, $pDtVigencia==null, dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO);
	if($inTrazerPublicados != null)
		$pArrayContratoRetorno[6] = $inTrazerPublicados;
	
	if($inTrazerAssinados != null)
		$pArrayContratoRetorno[7] = $inTrazerAssinados; 
		
	return getContratoVigentePorArray($pArrayContratoRetorno, $levantarExcecao);
}

/**
 * VER SE TEM OUTRO METODO QUE FAZ O MESMO OBJETIVO
 * @param string $vocontrato
 * @param string $dataVigencia
 */
function getRegistroContratoVigenteValido($vocontrato, $dataVigencia, $levantarExcecao = true, $trazerapenasaditivos=false, $excluirTermo = false){
	$contratoTemp = clone $vocontrato;
	/*$contratoTemp->cdEspecie = null;
	$contratoTemp->sqEspecie = null;*/
	
	$pArraycontrato[] = $contratoTemp;
	$pArraycontrato[] = $dataVigencia;
	$pArraycontrato[] = true;
	
	$pArraycontrato[4] = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO;
	if(!$trazerapenasaditivos){
		$pArraycontrato[5] = true;
	} 
	//assinados
	$pArraycontrato[7] = true;
	
	if($excluirTermo){
		$pArraycontrato[9] = clone $vocontrato;
	}
	
	return getContratoVigentePorArray($pArraycontrato, $levantarExcecao);
}

/**
 * METODO PARA TRAZER O CONTRATO ATUAL / TERMO ATUAL
 * @param vocontrato $votermo
 * @param string $dtVigenciahtml
 * @return vocontrato 
 */
function getVOContratoUltimoVigente($votermo, $dtVigenciahtml=null){
    if(!isAtributoValido($dtVigenciahtml)){
        $dtVigenciahtml = getDataHoje();
    }
    //como se trata de trazer o contrato atual, o termo usado para consulta NAO DEVE SER EXCLUIDO
    //2026.02.23
    $registrotemp =  getColecaoUltimoContratoDaExecucaoAssinado(clone $votermo, $dtVigenciahtml, true, false, true, true);
    $registrocontrato = $registrotemp[0];
    $vocontratoatual = new vocontrato();
    $vocontratoatual->getDadosBanco($registrocontrato);
    
    return $vocontratoatual;    
}
/**
 * se $trazerProrrog for true, a consulta retorna inclusive o apost de prorrogacao, novidade na NLCC
 * METODO PARA TRAZER O CONTRATO ATUAL / TERMO ATUAL
 * @param vocontrato $vocontrato
 * @param string $dataVigencia
 * @param boolean $trazerProrrog
 * @param boolean $excluirTermo
 * @param boolean $trazervigenciafuturaassinada
 * @return string|void
 */
function getColecaoUltimoContratoDaExecucaoAssinado($vocontrato, $dataVigencia, $trazerProrrog=false, $excluirTermo=false, $trazervigenciafuturaassinada=false, $inTrazerUltimoContratoAteADtAssinaturaInformada=false){
    //SO TRAZ VIGENCIA MAXIMA SQ na condicao abaixo posto que a estrutura da query muda se $inTrazerUltimoContratoAteADtAssinaturaInformada = true
    $isTpVigenciaMAxSq = !$inTrazerUltimoContratoAteADtAssinaturaInformada;
    
    $pArrayContratoRetorno = array($vocontrato, $dataVigencia, $isTpVigenciaMAxSq, $trazervigenciafuturaassinada, dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO, true); 
	//trazer assinados
	$pArrayContratoRetorno[7] = true;//trazer assinados
	$pArrayContratoRetorno[8] = true;
	$pArrayContratoRetorno[10] = $trazerProrrog;	
	if($excluirTermo){
		$pArrayContratoRetorno[9] = clone $vocontrato;
	}
	$pArrayContratoRetorno[11] = $inTrazerUltimoContratoAteADtAssinaturaInformada;
	return getContratoVigentePorArray($pArrayContratoRetorno);	
}

/**
 * retorna o contrato com o valor atualizado da execucao
 * @param string $votermo
 * @param string $dataVigencia
 * @return vocontrato
 */
function getVOContratoExecucao($votermo, $dataVigencia=null){	 
	$colecaoContrato =  getColecaoUltimoContratoDaExecucaoAssinado($votermo, $dataVigencia, true);
	if(!isColecaoVazia($colecaoContrato)){
		$registroExec = $colecaoContrato[sizeof($colecaoContrato)-1];
		$vocontratoExecAtual = new vocontrato();
		$vocontratoExecAtual->getDadosBanco($registroExec);		
	}
	return $vocontratoExecAtual;
}


/**
 * traz o contrato vigente na data escolhida
 * se a data for nula, ele traz o MATER ou o ULTIMO vigente, a depender da escolha do usuario
 * @param string $pArray
 * @throws excecaoChaveRegistroInexistente
 * @throws excecaoMaisDeUmRegistroRetornado
 * @return string|void|array
 */
function getContratoVigentePorArray($pArray, $isLevantarExcecao = true){
	$vocontrato = $pArray[0];
	$pData = $pArray[1];
	$isTpVigenciaMAxSq = $pArray[2];
	$inTrazerVigenciaFutura = $pArray[3];
	$inTermoARetornarSeDataNula = $pArray[4];
	$inTrazerApostilamento = getAtributoComoBooleano($pArray[5], true);
	$inTrazerPublicados = $pArray[6];
	$inTrazerAssinados = $pArray[7];
	$inTrazerDeContratoExecucao = $pArray[8];
	$voTermoExcludente = $pArray[9];		
	$inTrazerProrrogacao = getAtributoComoBooleano($pArray[10]);
	$inTrazerUltimoContratoAteADtAssinaturaInformada = getAtributoComoBooleano($pArray[11]);
	
	//$cdEspecie = $pArray[5];
	//echo "data:" . $pData;
	
	if($inTermoARetornarSeDataNula == null){
		$inTermoARetornarSeDataNula = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	}
	
	//$vocontrato = new vocontrato();	
	$filtro = new filtroManterContrato(false);
	$filtro->inTrazerUltimoContratoAteADtAssinaturaInformada = $inTrazerUltimoContratoAteADtAssinaturaInformada;
	$filtro->tipo = $vocontrato->tipo;
	$filtro->cdContrato = $vocontrato->cdContrato;
	$filtro->anoContrato = $vocontrato->anoContrato;
	
	if($voTermoExcludente != null){
		$filtro->voContratoExcludente = $voTermoExcludente;
	}
	
	$cdEspecie = dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigencia();
	if($inTrazerApostilamento){
	    //considerando que o AP agora tambem pode prorrogar, ele foi incluido na colecao acima '$cdEspecie' e esse trecho, portanto, nao esta valendo de nada
	    //em 15/10/2025
		$cdEspecie[] =  dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;		
	}

	//para o caso de trazer apenas os termos que alteram vigencia e valor
	//cadastrados em contrato execucao
	if($inTrazerDeContratoExecucao){
		//echooAdmin("aqui");
		$filtro->InOR_AND_InCaracteristicas = "OR";
		$filtro->inCaracteristicas = array_keys(dominioTipoDemandaContrato::getColecaoDemandaContratoExecucaoObrigatorioSemProrrog());
		//traz o mater tambem
		$filtro->inCaracteristicas[] = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		if($inTrazerProrrogacao){
			$filtro->inCaracteristicas[] = dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO;
		}
	}
		
	$filtro->cdEspecie = $cdEspecie;

	//se a data eh nula e nao deve trazer o MATER, traz o ultimo registro vigente
	if($pData == null && $inTermoARetornarSeDataNula == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){		
		$filtro->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		//$filtro->sqEspecie = 1;
	}	
		
	$filtro->isTpVigenciaMAxSq = $isTpVigenciaMAxSq;
	if(!$inTrazerUltimoContratoAteADtAssinaturaInformada){
	    $filtro->dtVigencia = $pData;
	}else{
	    $filtro->dtAssinaturaMaxima = $pData;
	}
	
	if(isAtributoValido($pData)){
		$msgnadata = " na data " . getData($pData) . ".";
	}
	if(isAtributoValido($inTrazerVigenciaFutura, true)){
		$inTrazerVigenciaFutura = true;
	}
	
	$filtro->inTrazerVigenciaFutura = $inTrazerVigenciaFutura;
	//echo " VIGENCIA FITURA $inTrazerVigenciaFutura";
	$filtro->voPrincipal = $vocontrato;
	$filtro->inDesativado = "N";
	//$filtro->setCdHistorico("N", $vocontrato);

	if($inTrazerPublicados){
		$filtro->inPublicado = constantes::$CD_SIM;
	}
	if($inTrazerAssinados){
		$filtro->inAssinado = constantes::$CD_SIM;
	}
	
	$db = new dbcontrato();	
	$filtro->cdAtrOrdenacao = vocontrato::$nmAtrDtAssinaturaContrato . " DESC ";
	//$recordset = $db->consultarFiltroManter($filtro, false);	
	
	$arrayParamConsulta = array($filtro);
	//echooAdmin("TESTE");
	$recordset = $db->consultarTelaConsulta($arrayParamConsulta);
	
	if(isColecaoVazia($recordset)){
		if($isLevantarExcecao){
			throw new excecaoChaveRegistroInexistente($msgnadata . "<br><br>BiblioHtmlContrato FUNCAO(getContratoVigentePorArray)", null, $vocontrato, true);
		}
	}elseif(count($recordset) > 1){
		if($isLevantarExcecao)
			throw new excecaoMaisDeUmRegistroRetornado();
	}
	
	return $recordset;
	//var_dump($recordset);	
}

function getCamposContratoMod($vo, $arrayParamComplemento = null){
	$voTermoInseridoTela = clone $vo;
	
	if($arrayParamComplemento != null){
		$dtEfeitoModificacao = $arrayParamComplemento[0];
		$tipoModificacao = $arrayParamComplemento[1];
	}
		
	$dbcontrato = new dbcontrato();
	$registrobanco = $dbcontrato->consultarContratoModificacao($vo, false);
	
	$voContrato = new vocontrato();
	$voContrato->getDadosBanco($registrobanco);

	$voContratoInfo = new voContratoInfo();
	$voContratoInfo->getDadosBanco($registrobanco);
	
	$registroMater = getContratoMater($vo)[0];
	$voContratoMater = new vocontrato();
	$voContratoMater->getDadosBanco($registroMater);
	//var_dump($registrobanco);
				
	$vo->dtAssinatura = getData($registrobanco[vocontrato::$nmAtrDtAssinaturaContrato]);

	//consulta o periodo de vigencia do termo inserido apenas se ele nao for um TA
	//quando nesse caso, sendo apostilamento ou qualquer outro, o periodo de vigencia sera determinado pelo TA vigente na data de assinatura
	//if($vo->cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO){
	$voContratoReferencia = clone $voContrato;
	
	//aqui determina a vigencia do termo inserido na tela

	$colecaoVigenteNaData = getContratoVigentePorData($vo, $dtEfeitoModificacao, true);	 
	//varDumpAdmin($colecaoVigenteNaData);
	$registro = $colecaoVigenteNaData[0];
	
	$voContratoVigenteNaData = getVODeRegistroBanco($registro, new vocontrato());
	
	//aqui eh o termo inserido na tela
	$voTermoInseridoTela = $dbcontrato->consultarPorChaveVO($voTermoInseridoTela, false);
	//echo $vo->toString();
	$vlMensalTermoInseridoTela = $voTermoInseridoTela->vlMensal;
	$vlGlobalTermoInseridoTela = $voTermoInseridoTela->vlGlobal;
							
	$voContratoReferencia = clone $voContratoVigenteNaData;
		//var_dump($voContratoReferencia);		
	//traz o valor atualizado do contrato segundo o e-conti
	$dbcontratomod = new dbContratoModificacao();
	//como está calculando valor para inserir, busca por todos os termos, assinados ou nao
	$registroExecucao = $dbcontratomod->consultarExecucaoTermoEspecifico($voContratoMater, $dtEfeitoModificacao, false);
	//pega o contratomod que primeiro chegou ao valor correto, posto que, ainda que haja posterior prorrogacao com o mesmo valor
	//o valor correto foi determinado pelo contratomod anterior de 'reajuste'
	$voContratoModEspecificoReajustado = $registroExecucao[filtroManterContratoModificacao::$NmColVOContratoModReajustado];
	
	$vlGlobalAtualizadoParaFinsMod = $registroExecucao[voContratoModificacao::$nmAtrVlGlobalModAtual];
	$vlMensalAtualizadoParaFinsMod = $registroExecucao[voContratoModificacao::$nmAtrVlMensalModAtual];
	
	$vlMensalAtualizadoParaFinsMod = getMoeda($vlMensalAtualizadoParaFinsMod);
	$vlGlobalAtualizadoParaFinsMod = getMoeda($vlGlobalAtualizadoParaFinsMod);	
	
	$numMesesPeriodoTermo = "Não.informado";
	$dsTermoAnterior = "MATER";
	$isContratoPorEscopo = $voContratoInfo->inEscopo == constantes::$CD_SIM;
	if($isContratoPorEscopo){ 
		$dsTermoAnterior = "ANTERIOR";
		$numMesesPeriodoMater = getNumMesesUltimaProrrogacaoContratoInfo($voTermoInseridoTela, $dtEfeitoModificacao); 
	}else{
		$numMesesPeriodoMater = getQtdMesesEntreDatas($voContratoMater->dtVigenciaInicial, $voContratoMater->dtVigenciaFinal);
	} 
	
	if($voContrato != null){
		if(isAtributoValido($voContrato->dtVigenciaInicial) && isAtributoValido($voContrato->dtVigenciaFinal)){
			$numMesesPeriodoTermo = getQtdMesesEntreDatas($voContrato->dtVigenciaInicial, $voContrato->dtVigenciaFinal);
		}
		
		$retorno .= getTextoHTMLNegrito("Termo"). ": Dt.Assinatura: " . getInputText(vocontrato::$nmAtrDtAssinaturaContrato, vocontrato::$nmAtrDtAssinaturaContrato, getData($voContrato->dtAssinatura), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= ", Prazo (meses): " . getInputText(voContratoInfo::$nmAtrNumPrazo, voContratoInfo::$nmAtrNumPrazo, $numMesesPeriodoTermo, constantes::$CD_CLASS_CAMPO_READONLY) . "<br>";
	}
	
	$retorno .= getTextoHTMLNegrito("VIGÊNCIA"). " determinada pelo " . getTextoHTMLNegrito(getContratoDetalhamentoAvulso($voContratoVigenteNaData, true));
	$retorno .= " de " . getInputText(vocontrato::$nmAtrDtVigenciaInicialContrato, vocontrato::$nmAtrDtVigenciaInicialContrato, getData($voContratoVigenteNaData->dtVigenciaInicial), constantes::$CD_CLASS_CAMPO_READONLY);
	$retorno .= " a " . getInputText(vocontrato::$nmAtrDtVigenciaFinalContrato, vocontrato::$nmAtrDtVigenciaFinalContrato, getData($voContratoVigenteNaData->dtVigenciaFinal), constantes::$CD_CLASS_CAMPO_READONLY) . "<br>";	

	if($voContratoModEspecificoReajustado->vlMensalAtual != null){		
		$retorno .= getTextoHTMLNegrito("EXECUÇÃO"). " determinada pelo "
			. getTextoHTMLNegrito(getContratoDetalhamentoAvulso($voContratoModEspecificoReajustado->vocontrato, true));
		if($voContratoModEspecificoReajustado->sq != null){
			$retorno.= " SeqMod.nº. ".$voContratoModEspecificoReajustado->sq;
		}
		$retorno.= "<br>";
		//serve para buscar os valores de execucao atual
		//echo "entrou";
		//$voContratoModEspecificoReajustado = new voContratoModificacao();
		$voContrato->vlMensal = getMoeda($voContratoModEspecificoReajustado->vlMensalAtual, 2);
		$voContrato->vlGlobal = getMoeda($voContratoModEspecificoReajustado->vlGlobalAtual,2);
	}else{	
		$voContrato = $voContratoReferencia;
	}	

	//varDumpAdmin($voContrato);
	$vlMensalExecucao = $voContrato->vlMensal;
	if($voContrato != null){
		
		//$numMesesUltimaProrrogacao = getNumMesesUltimaProrrogacao($voContratoVigenteNaData, null, getAtributoComoBooleano($voContratoInfo->inEscopo));
		$numMesesUltimaProrrogacao = getNumMesesUltimaProrrogacaoContratoInfo($voContratoVigenteNaData);
		
		$retorno .= getTextoHTMLNegrito("Dados.$dsTermoAnterior:") . " Início: " . getInputText(voContratoInfo::$ID_REQ_DtVigenciaInicialMater, voContratoInfo::$ID_REQ_DtVigenciaInicialMater, getData($voContratoMater->dtVigenciaInicial), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "| Prazos(meses): $dsTermoAnterior: " . getInputText(voContratoInfo::$nmAtrNumPrazoMater, voContratoInfo::$nmAtrNumPrazoMater, $numMesesPeriodoMater, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, null, null, "");
		$retorno .= " Última.Prorrogação: " . getInputText(voContratoModificacao::$ID_REQ_NumPrazoUltimaProrrogacao, voContratoModificacao::$ID_REQ_NumPrazoUltimaProrrogacao, $numMesesUltimaProrrogacao, constantes::$CD_CLASS_CAMPO_READONLY);
		
		$jsCopiaVlMensalReajuste = "document.frm_principal." . voContratoModificacao::$ID_REQ_VL_BASE_REAJUSTE . ".value = this.value;";
		$javaScriptOnKeyUpMoeda = " onkeyup='formatarCampoMoedaComSeparadorMilhar(this, 2, event);$jsCopiaVlMensalReajuste;' ";
		$javaScriptOnBlurVlMensalExecucao= " onBlur='getValorGlobalDoMensal(this, document.frm_principal.".vocontrato::$nmAtrVlGlobalContrato.");formataForm(true);' ";
		
		$retorno .= "<br>Valor Mensal Execução: " . getInputText(vocontrato::$nmAtrVlMensalContrato, vocontrato::$nmAtrVlMensalContrato, $vlMensalExecucao, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, null, null, "$javaScriptOnKeyUpMoeda $javaScriptOnBlurVlMensalExecucao");
		$retorno .= " Valor Mensal Termo: " . getInputText(voContratoModificacao::$ID_REQ_VlMensalContratoInseridoTela, voContratoModificacao::$ID_REQ_VlMensalContratoInseridoTela, $vlMensalTermoInseridoTela, constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= " Valor Mensal Referência (%Acréscimos): " . getInputText(voContratoModificacao::$nmAtrVlMensalModAtual, voContratoModificacao::$nmAtrVlMensalModAtual, $vlMensalAtualizadoParaFinsMod, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, null, null, $javaScriptOnKeyUpMoeda);

		$retorno .= "<br>Valor Global Execução: " . getInputText(vocontrato::$nmAtrVlGlobalContrato, vocontrato::$nmAtrVlGlobalContrato, $voContrato->vlGlobal, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, null, null, $javaScriptOnKeyUpMoeda);
		$retorno .= " Valor Global Termo: " . getInputText(voContratoModificacao::$ID_REQ_VlGlobalContratoInseridoTela, voContratoModificacao::$ID_REQ_VlGlobalContratoInseridoTela, $vlGlobalTermoInseridoTela, constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= " Valor Global Referência (%Acréscimos): " . getInputText(voContratoModificacao::$nmAtrVlGlobalModAtual, voContratoModificacao::$nmAtrVlGlobalModAtual, $vlGlobalAtualizadoParaFinsMod, constantes::$CD_CLASS_CAMPO_READONLY);
		
		
		//coloca informacao sobre escopo
		$voContratoInfoTemp = new voContratoInfo(); 
		$voContratoInfoTemp->getDadosBanco($registroMater);
		$retorno .= getHTMLContratoPorEscopo($voContratoInfoTemp);
	}

	return $retorno;
}

function getHTMLContratoPorEscopo($vocontratoinfo){
	$inEscopo = $vocontratoinfo->inEscopo;
	$isContratoPorEscopo =  $inEscopo == constantes::$CD_SIM;
	
	$textoContratoEscopo = "Informação 'Contrato por Escopo' inexistente";
	if($inEscopo != null){
		if($isContratoPorEscopo){
			$textoContratoEscopo = "Contrato por Escopo (incluir valor adicional/suprimido em 'Valor Global Referencial')";
		}else{
			$textoContratoEscopo = "NÃO É Contrato por Escopo";
		}
		$retorno .= getInputHidden(voContratoInfo::$nmAtrInEscopo, voContratoInfo::$nmAtrInEscopo, $inEscopo);
	}
	
	$retorno .= "<br>". getTextoHTMLDestacado($textoContratoEscopo, "red");
	return $retorno;	
}

function getCamposContratoLicon($recordSet){
	$registrobanco = $recordSet;
	$voContrato = new vocontrato();
	$voContrato->getDadosBanco($registrobanco);
	
	$voContratoInfo = new voContratoInfo();
	$voContratoInfo->getDadosBanco($registrobanco);		
	
	if($voContrato != null){		
		$retorno .= getTextoHTMLNegrito("PL") .":". getInputText("", "", $voContratoInfo->procLicitatorio, constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "<br>".getTextoHTMLNegrito("Vigência").":" . getInputText("", "", getData($voContrato->dtVigenciaInicial), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= " a " . getInputText("", "", getData($voContrato->dtVigenciaFinal), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "|".getTextoHTMLNegrito("Publicação").": " . getInputText("", "", getData($voContrato->dtPublicacao), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "|".getTextoHTMLNegrito("Assinatura").": " . getInputText("", "", getData($voContrato->dtAssinatura), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "<br>".getTextoHTMLNegrito("Valores").": Mensal: " . getInputText("", "", getMoeda($voContrato->vlMensalSQL,2), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "|Global: " . getInputText("", "", getMoeda($voContrato->vlGlobalSQL,2), constantes::$CD_CLASS_CAMPO_READONLY);
		
		$vopessoagestor = new vopessoa();
		$vopessoagestor->cd = $registrobanco[voContratoInfo::$nmAtrCdPessoaGestor];
		$vopessoafiscal = new vopessoa();
		$vopessoafiscal->cd = $registrobanco[voContratoInfo::$nmAtrCdPessoaFiscal];
		
		$retorno .= "<br>Gestor: " . getDetalhamentoHTML("", "", $registrobanco[filtroManterContratoInfo::$NmColNomeGestor]);
		$retorno .= "Doc." . getDetalhamentoHTML("", "", documentoPessoa::getNumeroDocFormatado($registrobanco[filtroManterContratoInfo::$NmColDocGestor]));
		$retorno .= getLinkPesquisaVO($vopessoagestor, null, "pessoa.png");
		
		$retorno .= "<br>Fiscal: " . getDetalhamentoHTML("", "", $registrobanco[filtroManterContratoInfo::$NmColNomeFiscal]);
		$retorno .= "Doc." . getDetalhamentoHTML("", "", documentoPessoa::getNumeroDocFormatado($registrobanco[filtroManterContratoInfo::$NmColDocFiscal]));
		$retorno .= getLinkPesquisaVO($vopessoagestor, null, "pessoa.png"); 
		
		$str = "Valores atuais para dispensa TCE";
		$str = getTextoHTMLDestaqueAmarelo($str);
		$retorno .= "<br><br>$str:";
		$retorno .= "<br>*Art 75,I, NLC R$ ".getDetalhamentoHTML("","",getMoeda(dominioDispensaLicitacao::$VL_DISPENSA_OBRAS));
		$retorno .= "<br>*Art 75,II, NLC R$ ".getDetalhamentoHTML("","",getMoeda(dominioDispensaLicitacao::$VL_DISPENSA_COMUM));		
								
		if($voContrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){			
			$retorno .= getInformacaoCPL($registrobanco);
		}		
				
	}

	return $retorno;
}

function getInformacaoCPL($registroBanco, $mostrarTodasPortarias = true){
	$voContrato = new vocontrato ();
	$voContrato->getDadosBanco ( $registrobanco );
	
	if (! $mostrarTodasPortarias) {
		$anoPortaria = $voContrato->anoContrato;
	}
	
	$nmPregoeiro = $registroBanco [voProcLicitatorio::$NmColNomePregoeiro];
	$proclic = $registroBanco [vocontrato::$nmAtrProcessoLicContrato];
	//echo " pregoeiro $nmPregoeiro";
	if ($nmPregoeiro == null) {
		//var_dump($registroBanco);		
		//echo $proclic;
		$nmPregoeiro = dominioComissaoProcLicitatorio::getNmPregoeiroPorCPL ( $proclic );
		//echo $nmPregoeiro;
	} 
		
	$cpl = dominioComissaoProcLicitatorio::getDescricao($registroBanco [voProcLicitatorio::$nmAtrCdCPL]);
	if (!isAtributoValido($cpl)) {
		$cpl = dominioComissaoProcLicitatorio::getChaveDeUmaStringPorColecaoSimples($proclic, dominioComissaoProcLicitatorio::getColecaoSimplesApenasDescricao());
	}
	
	if (isAtributoValido($cpl)) {
		$complemento .= "<br>CPL: " . $cpl;		
	}else if(existeStr1NaStr2("CCD", $proclic)){
		$complemento = "<br>CCD-Comissão de Compra Direta, criada pelo PEIntegrado. Incluir como Processo Administrativo!";
	}
	if ($nmPregoeiro != null) {
		$complemento .= "-" . $nmPregoeiro;
	}	
	$complemento = getTextoHTMLNegrito ( $complemento );
	$retorno .= $complemento;
	//$retorno .= "<br><br>Todas Portarias:<br>" . dominioComissaoProcLicitatorio::getNumPortariaTodasCPL ( $anoPortaria );
	$retorno .= getTextoHTMLDestacado("<br><br>Portarias Comissões: buscar a PORTARIA da CPL relacionada ao processo na consulta de processos licitatórios do LICON, indo em 'listar processos'.");
	
	return $retorno;
}


function getValorNumPercentualAcrescimoContrato($vo, $isSupressao = false){
	$voContratomod = getVOContratoModAcrescimo($vo,$isSupressao);
	$retorno = 0;
	if($voContratomod != null){
		//$retorno = $voContratomod->getPercentualAcrescimoAtual();
		$retorno = $voContratomod->numPercentual;
	}
	return $retorno;
}

function consultarContratoModificacaoArray($pArray){	
	$voParam = $pArray[0];
	$dtInicio = $pArray[1];
	$isConsultarContratoAmplo = $pArray[2];
	$tpMod = $pArray[3];
	$dtVigencia = $pArray[4];
	$isTrazerMater = $pArray[5];
	
	$filtro = new filtroManterContratoModificacao(false);
	$dbcontratomod = new dbContratoModificacao();
	
	if($isConsultarContratoAmplo == null){
		$isConsultarContratoAmplo = true;
	}
	
	//usando o clone aqui para nao alterar a variavel voParam fora do escodo da funcao por acidente
	//tendo em vista que se esta suprimindo informacoes do voParam
	$vo = clone ($voParam);
	if($isConsultarContratoAmplo){
		$vo->cdEspecie = null;
		$vo->sqEspecie = null;
	}
	if($isTrazerMater != null){
		$filtro->inTrazerMater = $isTrazerMater;
	}
	
	if($dtInicio != null){
		$filtro->dtModificacao = $dtInicio;
	}
	
	if($dtVigencia != null){
		$filtro->dtVigenciaOpcional = $dtVigencia;
	}
	
	if($tpMod != null){
		$filtro->tipo = $tpMod;
	}
	
	$filtro->vocontrato = $vo;
	$filtro->cdAtrOrdenacao = voContratoModificacao::$nmAtrDhUltAlteracao;
	$filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
	$recordSet = $dbcontratomod->consultarTelaConsulta(new voContratoModificacao(), $filtro);

	return $recordSet;
}

/**
 * retorna os eventuais termos que podem alterar a vigencia do contrato
 * servirao como base para a verificacao dos reajustes
 * @param string $recordSetContratoMod
 * @return string[]
 */
function getColecaoContratosModVigencia($recordSetContratoMod) {
	$retornoTemp = array();
	foreach ( $recordSetContratoMod as $registro) {
		$voContrato = new vocontrato();
		$voContrato->getDadosBanco($registro);
		
		if (existeItemNoArray($voContrato->cdEspecie, dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigencia(false))) {
			$retornoTemp[] = $registro;
		}
	}

	return $retornoTemp;
}

function getDataAssinaturaReajusteValida($dataHTML, $trazerDataFormatoSQL = false){
	$retorno = $dataHTML;
	//acaso o reajuste ainda nao tenha sido assinado, considera como data a atual
	if(!isAtributoValido($retorno)){
		$retorno = getDataHoje();
	}
	
	if($trazerDataFormatoSQL){
		$retorno = getDataSQL($retorno);
	}
	return $retorno;
}
/**
 * verifica se o reajuste deve ser aplicado ao contrato
 * @param string $voContratoModReajuste
 * @return boolean
 */
function isReajusteAAplicarContratoMod($voContratoAModificar, $registroModificacao, $ultimoVoContratoModRetornado = null){
	$voContratoModReajuste = new voContratoModificacao ();
	$voContratoModReajuste->getDadosBanco ( $registroModificacao );
	
	$voContratoModificacao = new vocontrato();
	$voContratoModificacao->getDadosBanco ( $registroModificacao );
	
	//$voContratoAModificar = new vocontrato();
	//echoo("Analisando se o reajuste  ".$voContratoModReajuste->getValorChavePrimariaContratoModCompleto()." sera aplicado ao ".$voContratoAModificar->toString(true));
	$retorno = false;
	if($voContratoModReajuste != null){
		//echoo($voContratoModReajuste->toString(true));
		$dtAssinaturaContratoAModificar = getDataSQL($voContratoAModificar->dtAssinatura);
		//acaso o reajuste ainda nao tenha sido assinado, considera como data a atual
		/*$dataAssinaturaReajusteHTML = $voContratoModificacao->dtAssinatura;
		if(!isAtributoValido($dataAssinaturaReajusteHTML)){
			$dataAssinaturaReajusteHTML = getDataHoje();
		}
		$dtAssinaturaReajuste = getDataSQL($dataAssinaturaReajusteHTML);*/
		//$dtAssinaturaReajuste = getDataAssinaturaReajusteValida($voContratoModificacao->dtAssinatura, true);
		$dtAssinaturaReajuste = getDataSQL($voContratoModificacao->dtAssinatura);
		
		$dtEfeitosContratoAModificar = getDataSQL($voContratoAModificar->dtVigenciaInicial);
		$dtEfeitosContratoAModificarFinal = getDataSQL($voContratoAModificar->dtVigenciaFinal);
		$dtEfeitosReajuste = $voContratoModReajuste->dtModificacao;
		
		//var_dump($ultimoVoContratoModRetornado);
		$dtVigenciaFinalUltimoContratoMod = $ultimoVoContratoModRetornado->dtModificacaoFim;
		//a modificacao atual so pode ser considerada para o caso de seus efeitos pertencerem a vigencia do ultimo contratomod registrado
		$isReajusteIncluidoDepois = strtotime($dtAssinaturaContratoAModificar) <= strtotime($dtAssinaturaReajuste);
		$isReajusteAplicavelAoTermo = strtotime($dtEfeitosContratoAModificarFinal) >= strtotime($dtEfeitosReajuste);
		//echoo("dtVigenciaFinalUltimoContratoMod: $dtVigenciaFinalUltimoContratoMod && dtEfeitosReajuste:$dtEfeitosReajuste");
		$isReajusteAplicavelAoContratoModAnterior = $dtVigenciaFinalUltimoContratoMod == null || strtotime($dtVigenciaFinalUltimoContratoMod) >= strtotime($dtEfeitosReajuste);
		//echoo("dataMod: $dtVigenciaFinalUltimoContratoMod e $dtEfeitosReajuste");
		
		//para aplicar o reajuste precisa
		//o reajuste ter sido incluido depois
		//se referir a uma data anterior a data do contratomod a verificar
		//e seus efeitos estarem dentro da vigencia do contratomod a verificar
		$chave = $voContratoModReajuste->getValorChavePrimariaContratoModCompleto();
		$isReajusteJaAplicado = existeItemNoArray($chave, voContratoModificacao::$ColecaoReajustesAplicados);		
		//echoo("$chave::reajuste ja aplicado: $isReajusteJaAplicado| reajuste incluidodepois: $isReajusteIncluidoDepois| reajusteaplicavelaotermo: $isReajusteAplicavelAoTermo| reajusteaplicavelaomodanterior: $isReajusteAplicavelAoContratoModAnterior");

		if(!$isReajusteJaAplicado
				&&  $isReajusteIncluidoDepois//o reajuste veio depois
				&&  $isReajusteAplicavelAoTermo//antes da data final de vigencia do termo a modificar
				&& $isReajusteAplicavelAoContratoModAnterior
				){
					//echoo("aqui");
					/*if($voContratoModReajuste->sq == 6){
						//var_dump($ultimoVoContratoModRetornado);
						echoo($voContratoModReajuste->toString(true));
						echoo("data assinatura do termo base:" . getData($dtAssinaturaContratoAModificar));
						echoo("data vigencia inicial do termo reajuste:" . getData($dtEfeitosContratoAModificar));
					
						echoo("data assinatura reajuste:" . getData($dtAssinaturaReajuste));
						echoo("data efeitos reajuste:" . getData($dtEfeitosReajuste));
						
						echoo($dtVigenciaFinalUltimoContratoMod);
						echoo($dtEfeitosReajuste);
						
					}*/
					//echoo("reajuste ao ".$voContratoAModificar->toString(true) . " aplicado pelo: ". $voContratoModReajuste->getValorChavePrimariaContratoModCompleto());
					//echoo("APLICADO");
					voContratoModificacao::$ColecaoReajustesAplicados[] = $chave;
					$retorno = true;
		}
	}
	return $retorno;
}

/**
 * 
 * @param vocontrato $vocontrato
 */
function isModificacaoVigencia($vocontrato){
    return isAtributoValido($vocontrato->inCaracteristicas) && existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia()), $vocontrato->inCaracteristicas);
}
/**
 * registra a prorrogacao para que seja exibida na execucao
 * @param string $voContratoModificacao
 * @return boolean
 */
function isProrrogacaoNaoRegistrada($voContratoModificacao){
	$retorno = false;
	//$voContratoModificacao = new voContratoModificacao();
	$chave = $voContratoModificacao->getValorChavePrimariaContratoModCompleto();	
	if($voContratoModificacao->tpModificacao == dominioTpContratoModificacao::$CD_TIPO_PRORROGACAO
			&& !in_array($chave, voContratoModificacao::$ColecaoProrrogacoesRegistradas)
			){	
		//registra a prorrogacao, indicando que ela ja foi analisada
		voContratoModificacao::$ColecaoProrrogacoesRegistradas[] = $chave;
		$retorno = true;
	}/*else{
		echoo("<br><br>$chave");
		var_dump(voContratoModificacao::$ColecaoProrrogacoesRegistradas);
	}*/
	
	return $retorno;
}

function getLinkPortarias() {
	$link = "../proc_licitatorio/portarias.php";
	return "Portarias " . getLinkPesquisa($link);
}

/**
 * Texto a ser exibido nas telas de consultas
 * @param string $voContrato
 * @return string|mixed
 */
function getTextoGridContrato($voContrato, $empresa=null, $porExtenso=true, $omitirEspecieMater = false, $exibirComplemento=true){
	$contrato = formatarCodigoAnoComplemento($voContrato->cdContrato,
			$voContrato->anoContrato,
			dominioTipoContrato::getDescricao($voContrato->tipo));
	
	if($exibirComplemento){
		$complementoContrato = getContratoDescricaoEspecie($voContrato, $porExtenso, $omitirEspecieMater);
		
		if($complementoContrato != ""){
			$contrato .= "|$complementoContrato";
		}
	}
	
	if($empresa != null){
		$contrato .= ": ".$empresa;
	}
	
	return $contrato;	
}

function getTextoGridContratoPublicacao($termo){
	$exibirEspecie = !in_array($termo->cdEspecie, dominioEspeciesContrato::getColecaoTermosNaoNumeradosPublicacao());
	return getTextoGridContrato($termo, null, false, true, $exibirEspecie);	
}



function getContratoSubstituidoString($vocontrato, $comLupa=false){
	$retorno = "";
	if($vocontrato != null){
		$colecao = getColecaoContratoSubstituido($vocontrato);
		//varDumpAdmin($colecao);
		if(!isColecaoVazia($colecao)){			
			$conectorHtml = "<br>";			
			foreach ($colecao as $registrobanco){
				$vocontrato = new vocontrato();
				$vocontrato->getDadosBanco($registrobanco);
				$retorno .= getCodigoContratoComEmpresa($vocontrato, $comLupa) . $conectorHtml;
			}			
			$retorno = removerUltimaString($conectorHtml, $retorno);
		}
	}
	return $retorno;
}

function getColecaoContratoSubstituido($vocontrato){
	$retorno = "";
	if($vocontrato != null){

		$filtro = new filtroManterDemanda(false);
		$filtro->situacaoExceto = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
		$filtro->setCdHistorico(constantes::$CD_NAO, $vocontrato);

		$filtro->vocontrato = clone $vocontrato;
		$filtro->vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$filtro->vocontrato->sqEspecie = 1;
		//$filtro->fasePlanilha = array(getIdComponenteHtmlCheckSimNao(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_SIM));

		$nmTabelaContrato = vocontrato::getNmTabelaStatic($filtro->isHistorico());
		$arrayGroupby = array("$nmTabelaContrato." . vocontrato::$nmAtrAnoContrato,
				"$nmTabelaContrato." . vocontrato::$nmAtrCdContrato,
				"$nmTabelaContrato." . vocontrato::$nmAtrTipoContrato
		);

		$filtro->groupby = $arrayGroupby;

		$db = new dbContratoInfo();
		$retorno = $db->consultarContratosSubstituidos($filtro);
	}
	return $retorno;
}


function getCodigoContratoComEmpresa($vocontrato, $comLupa=false){ 
	$nmEmpresa = $vocontrato->contratada;
	$texto = getContratoDetalhamentoAvulso($vocontrato);
	if($nmEmpresa != null){
		$texto = $texto . "-$nmEmpresa";
	}
	$texto = truncarStringHTML($texto, 50, true);
	if($comLupa){
		//$vocontrato = new vocontrato();
		$chaveContrato = $vocontrato->getValorChaveHTML();
		$texto .= getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveContrato );
	}
	return $texto;
}

function getTextoContratoSubstituto($vocontrato, $formatadoemcores=true){
	if(isContratoValido($vocontrato)){
		$retorno = getCodigoContratoComEmpresa($vocontrato);
		if($formatadoemcores){
			$retorno = getTextoHTMLDestacado($retorno, "blue", false);
		}
		$retorno .= getLinkPesquisaVO($vocontrato, "detalharContrato.php");
	}else{
		if(is_string($vocontrato)){
			$retorno = $vocontrato;
		}else{
			$retorno = "Contrato MATER inexistente para o SEI informado.";
		}
	}
	return $retorno;	
}

/**
 * @deprecated
 */
function getContratoDemandaPorSEI($SEI, $formatadoemcores=true){
	return getArrayContratoDemandaPorSEI($SEI, $formatadoemcores)[1];
}

function getArrayContratoDemandaPorSEI($SEI, $formatadoemcores=true){
	$retorno = "";
	if($SEI != null){
		$arrayvocontrato = getVOContratoDemandaPorSEI($SEI, true);
		if(is_array($arrayvocontrato)){
			$temcontrato = true;
			foreach ($arrayvocontrato as $vocontrato){
				$retorno .= getTextoContratoSubstituto($vocontrato) . "<br>";				
			}
			$retorno = removerUltimaString("<br>", $retorno);
		}else if(isContratoValido($arrayvocontrato)){
			$temcontrato = true;
			$retorno .= getTextoContratoSubstituto($vocontrato);
		}else{
		    $SEI = getSEIExibicaoPadraoEconti($SEI);
		    $retorno = "SEI $SEI";
			//$retorno = "Contrato MATER inexistente para o SEI informado.";
		}
	}else{
		$retorno = "Número de SEI vazio.";
	}
	
	return array($temcontrato,$retorno);
}

function getArrayVOContratoDemandaPorSEIComFiltro($filtro, $retornarContratosVarios=false){
	$retorno = null;
	if(isAtributoValido($filtro->vodemanda->prt)){
		$db = new dbDemanda();
		$colecao = $db->consultarTelaConsulta(new voDemanda(), $filtro);
		//varDumpAdmin($colecao);
		if(!isColecaoVazia($colecao)){
			if($retornarContratosVarios){
				foreach ($colecao as $registrobanco){
					$vocontrato = new vocontrato();
					$vocontrato->getDadosBanco($registrobanco);
					$nmEmpresa = $registrobanco[vopessoa::$nmAtrNome];
					$vocontrato->contratada = $nmEmpresa;
					$arraycontrato[] = $vocontrato;					
					$vodemanda = voDemanda::getVODeRegistroBanco($registrobanco);
					$arraydemanda[] = $vodemanda;						
				}				
				$retorno[0] = $arraycontrato;
				$retorno[1] = $arraydemanda;				
			}else{			
				if(sizeof($colecao) == 1){
					$registrobanco = $colecao[0];
					$vocontrato = new vocontrato();
					$vocontrato->getDadosBanco($registrobanco);
					$nmEmpresa = $registrobanco[vopessoa::$nmAtrNome];
					$vocontrato->contratada = $nmEmpresa;
					$retorno[0] = $vocontrato;
					
					$vodemanda = voDemanda::getVODeRegistroBanco($registrobanco);
					$retorno[1] = $vodemanda; 
				}else{
					$retorno[0] = "Há mais de um contrato por demanda. Verifique e tente novamente.";
				}
			}
		}
	}
	return $retorno;
}

function getVOContratoDemandaPorSEI($SEI, $retornarContratosVarios=false){
	$retorno = null;
	if($SEI != null){
		$SEI = voDemandaTramitacao::getNumeroPRTSemMascara($SEI);
		$filtro = new filtroManterDemanda(false);
		//$filtro->inDesativado = constantes::$CD_NAO;
		$filtro->situacaoExceto = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA;
		$filtro->setCdHistorico(constantes::$CD_NAO, new voDemanda());
		
		$filtro->vodemanda->prt = $SEI;
		/*$colecaotpdemandacontrato = array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario());
		$colecaotpdemandacontrato[] = constantes::$CD_OPCAO_EXCETO;
		$filtro->vodemanda->tpDemandaContrato = $colecaotpdemandacontrato;*/ 
		$filtro->situacaoExceto = dominioSituacaoDemanda::getColecaoDescontinuada();
		$filtro->vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$filtro->groupby = array(voDemandaContrato::$nmAtrAnoContrato, voDemandaContrato::$nmAtrCdContrato, voDemandaContrato::$nmAtrTipoContrato);
		
		$retorno = getArrayVOContratoDemandaPorSEIComFiltro($filtro, $retornarContratosVarios)[0];  
	}
	return $retorno;
}

function getDuracaoEmMesesContratoAutorizacaoPGE_SAD($voContrato){
	//$voContrato = new vocontrato();	
	if($voContrato->dtVigenciaInicial != null && $voContrato->dtVigenciaFinal != null){
		$qtMeses = getQtdMesesEntreDatas($voContrato->dtVigenciaInicial, $voContrato->dtVigenciaFinal);
	}else{
		$qtMeses = vocontrato::$NUM_PRAZO_PADRAO;
	}
	
	return $qtMeses;
}

/**
 * o resultado da consulta abaixo, por consolidar, mes a mes, os contratos que vencem em determinado ano
 * pode apresentar resultado diferente da consulta de consolidacao, se feita buscando os contratos que vencem em certo mÊs
 * isto porque, na consolidacao, os contratos que vencem em certo mês podem também vencer em um mês mais a frente, num novo aditivo
 * dai que aquele contrato, considerando o ano como um todo, nao encerrará no mes consultado no filtro de consolidacao, e sim mais a frente
 * nao incrementando o número de contratos vencidos para o mes consultado em consolidacao
 * Ex.: a consulta de consolidacao retorna 9 contratos que vencem em fev.2021 , mas a consulta de contratos a vencer por ano, traz apenas 8 que vencem em fev.2021
 * isto porque o contrato que sobra tem um aditivo que vence em agosto.2021 (5 TA do CSAFI 04.2018), nao sendo computado como vencido em fev.2021 (4 TA)
 * Isto quer dizer que a data final de vigencia correta para o contrato em questao, considerando o ano de 2021, é dada pelo 5 TA, e nao pelo 4 TA
 * @param string $ano
 * @return string
 */
function getContratosAVencerAno($ano=null){
	if($ano == null){
		$ano = getAnoHoje();
	}
	
	//echo $ano; 
	$filtro = new filtroManterContrato(false);
	$filtro->dtFim1 = "01/01/$ano";
	$filtro->dtFim2 = "31/12/$ano";
	$filtro->cdEspecie = dominioEspeciesContrato::getColecaoFiltroContratoConsolidacao();
	$filtro->voPrincipal = new vocontrato();
	//$filtro->isConsultarHTML = true;
	//$filtro->dtVigencia = $data;
	
	//echo $data;
	
	$filtro->isTpVigenciaMAxSq = true;
	$filtro->isRetornarQueryCompleta = true;
	$filtro->inDesativado = constantes::$CD_NAO;
	
	$dbcontrato = new dbcontrato();
	//$colecao = $dbcontratoinfo->consultarTelaConsulta(array($filtro));
	$colecao = $dbcontrato->consultarFiltroManterContrato($filtro);
	
	$query = $filtro->getSQL_QUERY_COMPLETA();
	
	$coluna = vocontrato::$nmAtrDtVigenciaFinalContrato;
	$atribMes = "MONTH($coluna)";
	$query = "SELECT COUNT(*) AS " . filtroManterContrato::$NmColCOUNTFiltroManter 
	. ", $atribMes AS $coluna" 
	. " FROM ($query) TAB GROUP BY $atribMes ORDER BY $atribMes"; 	
	
	$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
	$nmTabela = vocontrato::getNmTabela();
	
	//MARRETA PARA FAZER SQL FUNCIONAR
	$arrayCoalesce[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrProcLicitatorio;
	$arrayCoalesce[] = "$nmTabela." . vocontrato::$nmAtrProcessoLicContrato;
	$subst =  getSQLCOALESCE($arrayCoalesce, vocontrato::$nmAtrProcessoLicContrato) . ",";
	
	$query = str_replace($subst, "", $query);
	//echo $query;
	$colecao = $dbcontrato->consultarEntidade($query, false);
	
	//var_dump($colecao);
	return $colecao;	
}
/**
 * funcao chamada na tela manter contrato
 * @param string $chave
 * @return string
 */
function getDadosManterContrato($chave) {
	//echo $chave;
	if ($chave != null && $chave != "") {
		$vo = new vocontrato ();
		$vo->getChavePrimariaVOExplodeParam ( $chave );
		
		$arrayChave = explode(CAMPO_SEPARADOR, $chave);
		$dataVigencia = $arrayChave[6];	
		$inCarac = $arrayChave[7];
		$inCarac = str_replace(constantes::$CD_CAMPO_SEPARADOR_AUXILIAR, CAMPO_SEPARADOR, $inCarac);
		
		$vo->inCaracteristicas = $inCarac;
		//varDumpAdmin($inCarac);
		if(isAtributoValido($dataVigencia)){
			$vo->dtAssinatura = $dataVigencia;
			$msg = " na data $dataVigencia";
			
			if(!isDiaUtil($dataVigencia)){
				return  "Dados: <INPUT type='text' class='camporeadonly' size=50 readonly value='Data de assinatura inválida: verifique se o dia é útil.'>\n";
			}				
			//echo $msg;
		}
		
		try{	
			$recordSet =  getColecaoUltimoContratoDaExecucaoAssinado($vo, $dataVigencia, true);
			//$recordSet = getUltimoContratoVigente($vo, $dataVigencia);			
		}catch(excecaoChaveRegistroInexistente $ex){
			$retorno = "Dados: <INPUT type='text' class='camporeadonly' size=50 readonly value='Último termo vigente não encontrado$msg.'>\n";
		}catch(Exception $ex){
			$msg = $ex->getMessage();
			$retorno = "Dados: <INPUT type='text' class='camporeadonly' size=50 readonly value='$msg.'>\n";
		}
		
		if(!isColecaoVazia($recordSet)){
			$retorno .= getCamposManterContrato($recordSet[0], $vo);
		}

	}

	return $retorno;
}

function getCamposManterContrato($recordSet, $voContratoInseridoNaTela=null){
	$registrobanco = $recordSet;
	
	if($registrobanco != null){	
		$voContrato = new vocontrato();
		$voContrato->getDadosBanco($registrobanco);
	
		$voContratoInfo = new voContratoInfo();
		$voContratoInfo->getDadosBanco($registrobanco);
		$nmFuncaoJSCopiaDados = constantes::$NM_FUNCAO_JS_COPIADADOS_TERMO_ANTERIOR;
		$temContratoInfo = $registrobanco[filtroManterContrato::$NmColTemContratoInfo] == constantes::$CD_SIM;
		
		$countATENCAO = 1;
	
		$isInclusaoMater = $voContratoInseridoNaTela != null 
				&& $voContratoInseridoNaTela->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER
			//		&& getFuncaoOperacaoHTML() == constantes::$CD_FUNCAO_INCLUIR
		;
		
		/*$isApostilamento = $voContratoInseridoNaTela != null 
			&& $voContratoInseridoNaTela->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;	
		
		$dtAssinatura = $voContratoInseridoNaTela->dtAssinatura;*/
			
		if(!$isInclusaoMater){
			if(!$temContratoInfo){
				$nmfuncaoContratoInfo = voContratoInfo::getNmTabela();
				$texto = "ATENÇÃO$countATENCAO: Contrato deve ser incluído em '".voContratoInfo::getTituloJSP()."'.";
				$retorno .= getInputHidden(voentidade::$ID_REQ_IN_FORMULARIO_VALIDO, voentidade::$ID_REQ_IN_FORMULARIO_VALIDO, constantes::$CD_NAO);
				$retorno .= $conectorAlerta . getTextoLink($texto, "../$nmfuncaoContratoInfo", null, false, true);
				$conectorAlerta = "<BR>";
				$countATENCAO++;
				return $retorno;
			}
		
			if($voContrato != null){
			    $vocontratoBuscaPrazo = $voContratoInseridoNaTela;
			    if($vocontratoBuscaPrazo == null){
			        $vocontratoBuscaPrazo = $voContrato;
			    }
			    
			    $arrayPrazo = getNumMesesUltimaProrrogacaoHTML($vocontratoBuscaPrazo);
			    //$voTermoUltProrrog = $arrayPrazo[2];
			    
			    $lupatermo = getLinkPesquisaVO($voContrato, "detalharContrato.php");			    
				$retorno .= getTextoHTMLDestacado(getTextoLink("Copiar dados último termo vigente ("
					. getTextoHTMLNegrito(getContratoDetalhamentoAvulso($voContrato, true)) 
					. ").", "#", "onclick='$nmFuncaoJSCopiaDados()'")) . "$lupatermo<br>";
					
				$retorno .= "Vigência: " . getInputText(vocontrato::$ID_REQ_DtVigenciaInicialTermoAnterior, vocontrato::$ID_REQ_DtVigenciaInicialTermoAnterior, getData($voContrato->dtVigenciaInicial), constantes::$CD_CLASS_CAMPO_READONLY);
				$retorno .= " a " . getInputText(vocontrato::$ID_REQ_DtVigenciaFinalTermoAnterior, vocontrato::$ID_REQ_DtVigenciaFinalTermoAnterior, getData($voContrato->dtVigenciaFinal), constantes::$CD_CLASS_CAMPO_READONLY);				
								
				$retorno .= $arrayPrazo[1];

				
				 
				//COMENTADO EM 26.06.2025 AVALIAR IMPACTO
				/* $pArray = array(vocontrato::$nmAtrGestorContrato => $voContrato->gestor,
						vocontrato::$nmAtrProcessoLicContrato => $voContrato->procLic,
						vocontrato::$nmAtrContratadaContrato => $voContrato->contratada,
						vocontrato::$nmAtrVlGlobalContrato => $voContrato->vlGlobal,
						vocontrato::$nmAtrVlMensalContrato => $voContrato->vlMensal,
						voContratoInfo::$nmAtrInEscopo => $voContratoInfo->inEscopo,
						vocontrato::$nmAtrDocContratadaContrato => documentoPessoa::getNumeroDocFormatado($voContrato->docContratada),
				);
				
				//a data inicial a ser preenchida na tela vai com o valor da data final do termo anterior
				$campovalorVigenciaDtInicial = somarOuSubtrairDiasNaData(getData($voContrato->dtVigenciaFinal), 1);
				$campovalorVigenciaDtFinal = "";
				if($isApostilamento){
					//apostilamento nao tem data inicial sincronizada com o ultimo termo aditivo
					$campovalorVigenciaDtInicial = $dtAssinatura;
				    $campovalorVigenciaDtFinal = getData($voContrato->dtVigenciaFinal);					
				}
				
				$pArray[vocontrato::$nmAtrDtVigenciaInicialContrato] = $campovalorVigenciaDtInicial;
				$pArray[vocontrato::$nmAtrDtVigenciaFinalContrato] = $campovalorVigenciaDtFinal;
				$pArray[vocontrato::$nmAtrTpContagemPrazo] = $voContrato->tpContagemPrazo;
				$pArray[vocontrato::$nmAtrDtExecucaoInicialContrato] = getData($voContrato->dtExecucaoInicialSQL);*/
				
				//varDumpAdmin($voContratoInseridoNaTela);				
				$pArray = getArrayNomesAlternativosManterContrato($voContrato, $voContratoInfo, $voContratoInseridoNaTela);
				
				$retorno .= getInputHiddenPorArrayNomeAlternativo($pArray);
				
				//varDumpAdmin($retorno);
				
				//$retorno .= getTagHtmlJavaScript("$nmFuncaoJSCopiaDados();");
		
			}
		}
	}

	return $retorno;
}

/**
 * retorna apenas as chaves dos atributos usados para transferir os dados do termo anterior
 * na tela de manterContrato
 */
function getArrayNomesCamposTransferidosManterContrato(){
    return array_keys(getArrayNomesAlternativosManterContrato(NULL, NULL, NULL));
}

/**
 * 
 * @param vocontrato $voContrato
 * @param voContratoInfo $voContratoInfo
 * @param vocontrato $voContratoInseridoNaTela
 * @return NULL[]|string[]|array[]
 */
function getArrayNomesAlternativosManterContrato($voContrato, $voContratoInfo, $voContratoInseridoNaTela){
    
    $isApostilamento = $voContratoInseridoNaTela != null && $voContratoInseridoNaTela->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;    
    $dtAssinatura = $voContratoInseridoNaTela->dtAssinatura;    
    
    $pArray = array(vocontrato::$nmAtrGestorContrato => $voContrato->gestor,
            vocontrato::$nmAtrProcessoLicContrato => $voContrato->procLic,
            vocontrato::$nmAtrContratadaContrato => $voContrato->contratada,
            vocontrato::$nmAtrVlGlobalContrato => $voContrato->vlGlobal,
            vocontrato::$nmAtrVlMensalContrato => $voContrato->vlMensal,
            voContratoInfo::$nmAtrInEscopo => $voContratoInfo->inEscopo,
            vocontrato::$nmAtrDocContratadaContrato => documentoPessoa::getNumeroDocFormatado($voContrato->docContratada),
    );
    
    //a data inicial a ser preenchida na tela vai com o valor da data final do termo anterior
    $campovalorVigenciaDtInicial = somarOuSubtrairDiasNaData(getData($voContrato->dtVigenciaFinal), 1);
    $campovalorVigenciaDtFinal = "";
    if($isApostilamento){
        //apostilamento nao tem data inicial sincronizada com o ultimo termo aditivo
        $campovalorVigenciaDtInicial = $dtAssinatura;
        $campovalorVigenciaDtFinal = getData($voContrato->dtVigenciaFinal);
    }
    
    //$voContrato = new vocontrato();
    //$voContratoInfo = new voContratoInfo();
    $pArray[vocontrato::$nmAtrDtVigenciaInicialContrato] = $campovalorVigenciaDtInicial;
    $pArray[vocontrato::$nmAtrDtVigenciaFinalContrato] = $campovalorVigenciaDtFinal;
    $pArray[vocontrato::$nmAtrDtExecucaoInicialContrato] = getData($voContrato->dtExecucaoInicialSQL);
    
    $colecaoAlteraPrazo = dominioCaracteristicasContrato::getColecaoAlteraVigencia(true, true);
    $colecaoAlteraPrazo = array_keys($colecaoAlteraPrazo);
    $incarac = $voContratoInseridoNaTela->inCaracteristicas;
    $ismodvigencia = existePeloMenosUmItemNoArrayOuString($colecaoAlteraPrazo, $incarac);
    //varDumpAdmin($colecaoAlteraPrazo);
    if(!$ismodvigencia){
        //varDumpAdmin("ENTROU");
        $pArray[vocontrato::$nmAtrTpContagemPrazo] = $voContrato->tpContagemPrazo;
        $pArray[vocontrato::$nmAtrNumPrazo] = intval($voContrato->numPrazo);        
    }
    
    return $pArray;
    
}

/**
 * formata os dados do proc lic por extenso no vocontrato
 * @param string $vocontrato
 * @deprecated
 */
function setProcLiciContratoFormatado(&$vocontrato){
	//$vocontrato = new vocontrato();
	$processoLic = $vocontrato->procLic;
	$processoLic = getStringImportacaoCaracterEspecial ($processoLic, true);
	$processoLic = str_replace("..", ".", $processoLic);
	$vocontrato->procLic = $processoLic;

	$isValido = isAtributoValido($processoLic);
	//if ($processoLic != null && isProcLicSEFAZ($processoLic)) {
	if($isValido){
		$array = explode(".",$processoLic);
		$cdPL = $array[0];
		$anoPL = $array[1];
		$cdComissao = $array[2];
		$tipoModalidadeini = $tipoModalidade = $array[3];
		$numModalidade = $array[4];

		$anoPL = removerNaoNumericos($anoPL);
		//faz com que o ano tenha 4 digitos
		$anoPL = $anoPL + 0;
		
		if(99 < $anoPL && $anoPL < 1000){
			//ano com 3 digitos nao sera aceito
			throw new excecaoAtributoInvalido("Verifique o ano '$anoPL' do PL, corrigindo-o.");
		}
		
		if($anoPL < 999){
			$anoPL = $anoPL + getAnoHoje();
		}
		
		if(isAtributoValido($tipoModalidade)){
			$isModalidadeValida = dominioModalidadeProcLicitatorio::existeItem($tipoModalidade);
			if(isProcLicSEFAZ($processoLic)){
				if(!$isModalidadeValida){
					//verifica se consegue consertar a formatacao, considerando erro no formato do PL
					$cdComissao = $cdComissao.$array[3];
					$tipoModalidade = $array[4];
					$numModalidade = $array[5];
					
					$isModalidadeValida = dominioModalidadeProcLicitatorio::existeItem($tipoModalidade);
					if(!$isModalidadeValida){				
						$msg = "Modalidade '$tipoModalidadeini' (ou '$tipoModalidade') do PL inexistente. Verifique se o formato informado obedece o padrão 'NUMERO.ANO.COMISSAO.MODALIDADE.NUMERO.ORGAO'.";
						$msg .= "<br>Caso contrário, " . voMensageria::$MSG_SOLICITACAO_CADASTRO_NO_SISTEMA;
						throw new excecaoAtributoInvalido($msg);
					}
				}
			}
		}
		
		if(isAtributoValido($anoPL)){
			$vocontrato->anoProcLic = $anoPL;
		}else{
			$vocontrato->anoProcLic = null;
		}
		
		if(isAtributoValido($cdPL)){
			$vocontrato->cdProcLic = removerNaoNumericos($cdPL);
		}else{
			$vocontrato->cdProcLic = null;
		}
		
		if(isAtributoValido($tipoModalidade)){
			$vocontrato->cdModalidadeLic = $tipoModalidade;
		}else{
			$vocontrato->cdModalidadeLic = null;
		}
				
		//echooAdmin($vocontrato->cdModalidadeLic);
	}
}

/**
 * verifica se estao validos os contratos inseridos na planilha ou ja podemos usasr os documentos inseridos na demanda com a nova sistematica de arquivos e pastas da UNCT
 * @param string $voContrato
 * @return boolean
 */
function usarDocumentosContratoDaPlanilha($voContrato){
	return $voContrato->importacao != constantes::$CD_NAO;	
}

/**
 * se existir reajuste retroativo com data posterior ao da data do contrato, esse reajuste alterara o valor do contrato
 * caso contrario, o valor do contrato será o correto e nao precisa ser reajustado
 * @param string $vocontrato
 * @param string $recordset
 * @throws excecaoGenerica
 * @return boolean
 */
function existeReajusteRetroativoComEfeitos($vocontrato, $recordset){
	$retorno = false;
	$dtAssinaturaTermo = $vocontrato->dtAssinatura;
	//$vocontrato = new vocontrato();
	
	if($dtAssinaturaTermo == null){
		//$msg = "Data assinatura inválida para validação do valor da prorrogação em contrato modificação|". $vocontrato->getCodigoContratoFormatado(true);
		$msg = "ATENÇÃO: Para correta exibição dos valores, verifique a data de assinatura do ". $vocontrato->getCodigoContratoFormatado(true);
		echoo(getTextoHTMLDestacado($msg));
		//throw new excecaoAtributoInvalido($msg);		
	}else{	
		foreach ($recordset as $registro){
			$voTemp = new voContratoModificacao ();
			$voTemp->getDadosBanco ( $registro );
			
			if($voTemp->tpModificacao == dominioTpContratoModificacao::$CD_TIPO_REAJUSTE){
				//$dtAssinaturaReajuste = $voTemp->vocontrato->dtAssinatura;
				//$dtAssinaturaReajuste = getDataAssinaturaReajusteValida($voTemp->vocontrato->dtAssinatura);				
				$dtAssinaturaReajuste = $voTemp->vocontrato->dtAssinatura;
				//echoo($vocontrato->toString() . "|data inicio $dtAssinaturaTermo e data fim reajuste $dtAssinaturaReajuste|" . $voTemp->vocontrato->toString());
				//$vocontrato = new vocontrato();
				//echoo("data reajuste: $dtAssinaturaReajuste | data assinatura termo: $dtAssinaturaTermo =>" . $vocontrato->getCodigoContratoFormatado(true));
				if(isDataFimMaiorDataInicio($dtAssinaturaTermo, $dtAssinaturaReajuste)){
					$retorno = true;
					//echoo("data maior: reajuste retroativo.");
					break;
				}
				
			}
			
		}
	}
	
	return $retorno;
	
}

function getCodigoContratoPublicacao($vocontrato){
	$exibirEspecie = !in_array($vocontrato->cdEspecie, dominioEspeciesContrato::getColecaoTermosNaoNumeradosPublicacao());	
	$contrato = getTextoHTMLNegrito(getTextoGridContrato($vocontrato, null, false, true, $exibirEspecie));
	
	return $contrato;	
}

function getCodigoContratoMensageria($registro){
	$vomensageria = new voMensageria();
	$vomensageria->getDadosBanco($registro);
	$vocontratoinfo = $vomensageria->vocontratoinfo;	
	$codigo = formatarCodigoContrato($vocontratoinfo->cdContrato, $vocontratoinfo->anoContrato, $vocontratoinfo->tipo);
	$dsPessoa = $registro[vopessoa::$nmAtrNome];
	if($dsPessoa != null && $dsPessoa != ""){
		$codigo = "$codigo - $dsPessoa";
	}	
	
	return $codigo;
}

/**
 * essa funcao serve para retornar o prazo da ultima prorrogacao (nao contando com as Ordens de paralisacao)
 * @param string $voContrato
 * @param string $idCampoFormulario
 * @param string $nmCampoFormulario
 * @return string[]|string[]
 */
function getNumMesesUltimaProrrogacaoHTML($voContrato, $idCampoFormulario=null,$nmCampoFormulario=null ){
	if(!isAtributoValido($idCampoFormulario)){
		$idCampoFormulario = vocontrato::$ID_REQ_NumMesesUltimaProrrogacao; 
	}
	if(!isAtributoValido($nmCampoFormulario)){
		$nmCampoFormulario = vocontrato::$ID_REQ_NumMesesUltimaProrrogacao;
	}
	
	/*echooAdmin("AQUI!");
	varDumpAdmin($voContrato);*/
	
	//$numMesesUltimaProrrog = getNumMesesUltimaProrrogContratoEvento($voContrato, $voContrato->dtAssinatura, true); 
	$arraynumMeses = getNumMesesUltimaProrrogContratoEventoArray($voContrato, $voContrato->dtAssinatura, true,false, null, true);
	$numMesesUltimaProrrog = $arraynumMeses[0];
	$votermoultprorrog = $arraynumMeses[1];
	//$votermoultprorrog = new vocontrato();
	$strTermo = $votermoultprorrog->getCodigoContratoFormatado(true,true,false);
	
	$retorno = array($numMesesUltimaProrrog, "<b>Ult.Prorrog ($strTermo)</b>:" . getDetalhamentoHTML($idCampoFormulario, $nmCampoFormulario, $numMesesUltimaProrrog) . "(meses)", $votermoultprorrog);	
	
	return $retorno;
}

function getNumMesesVigenciaTermo($votermo){
	//$votermo = new vocontrato();
	$retorno = getQtdMesesEntreDatas($votermo->dtVigenciaInicial, $votermo->dtVigenciaFinal);
	return $retorno;
}

function getNumMesesPrazoTotalContrato($votermo){
	$colecao = getContratoConsolidacao($votermo);	
	if(isColecaoVazia($colecao)){
		throw new excecaoGenerica("Não existe contrato para cálculo do período total.");
	}
	
	//echo "NAO  eh vazia";
	$registro = $colecao[0];
	$vocontratomod = new vocontrato();
	$vocontratomod->getDadosBanco($registro);
	//echo $vocontratomod->dtVigenciaInicial . " " . $vocontratomod->dtVigenciaFinal;
	$retorno = getQtdMesesEntreDatas($vocontratomod->dtVigenciaInicial, $vocontratomod->dtVigenciaFinal);	
	
	return $retorno;	
}

/**
 * verifica se existe algum lembrete a exibir do contrato na demanda
 * @param string $vocontratoinfo
 * @return string|void|string
 */
function consultarLembreteContrato($vocontrato, $inHabilitados="S"){
	//$vocontratoinfo = new voContratoInfo();
	$db = new dbMensageria();
	$filtro = new filtroManterMensageria(false);
	if(isContratoValido($vocontrato)){
		//echooAdmin("TESTE");
		$filtro->anoContrato = $vocontrato->anoContrato;
		$filtro->cdContrato = $vocontrato->cdContrato;
		$filtro->tipoContrato = $vocontrato->tipo;
		$filtro->inHabilitado = $inHabilitados;
		$filtro->inVerificarPeriodoVigente = $inHabilitados;
		$filtro->setCdHistorico(constantes::$CD_NAO, new voMensageria());
		$filtro->tipo = dominioTipoMensageria::$CD_CONTRATO_LEMBRETE;
	
		$colecao = $db->consultarTelaConsulta(new voMensageria(), $filtro);
	}

	return $colecao;
}

function getHTMLLembreteContrato($voContrato, $countATENCAO, $conectorAlerta, $inHabilitados=null){	
	try{
		$colecaoLembreteContrato = consultarLembreteContrato($voContrato, $inHabilitados);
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
	
	return $html;
}

function getTextoLembreteContrato($colecao){
	//var_dump($colecao);
	if(!isColecaoVazia($colecao)){
		$conector = "<br><br>";
		//$conector = "";
		$texto = "";
		foreach ($colecao as $registro){
			$voMensageria = new voMensageria();
			$voMensageria->getDadosBanco($registro);
			
			$inAtivo = $registro[filtroManterMensageria::$NmColInAtivo];
			$DSativo = "ATIVO-";
			$cor = "blue";
			if($inAtivo == constantes::$CD_NAO){
				$cor = "red";
				$DSativo = "INATIVO-";
			}			

			$texto .= getTextoHTMLDestacado("[$DSativo" . $voMensageria->toString(false) . "]" . $voMensageria->getLinkPesquisa(), $cor) . ": " . $voMensageria->obs. $conector;
		}
		
		if(isAtributoValido($texto)){
		    $texto = removerUltimaString($conector, $texto);
			//$retorno = getDivHtmlExpansivel("divLembrete", $texto);			
			$retorno = getDivHtmlExpansivel("divLembrete", $texto, false, 'campoformulario', constantes::$CD_OPCAO_SEM_COR);
		}
		
	}
	
	return $retorno;	
}

function isContratadaAssinaPeloSEI($vopessoa=null, $vocontratoDemanda=null){
	if($vocontratoDemanda == null && $vopessoa == null){
		$msg = "Pelo menos o contrato ou a contratada devem ser repassados como parametro.";
		//throw new excecaoAtributoInvalido($msg);
		return false;
	}
	
	if($vopessoa == null){
		$vopessoa = getVOPessoaContratadaContrato($vocontratoDemanda);
	}
	
	$var = existeItemNoArrayOuString(dominioPessoaCaracteristicas::$CD_FORNECEDOR_INTERNO, $vopessoa->inCaracteristicas)
	|| isAtributoValido($vopessoa->emailSEI);
	
	return $var;	
}

function getVOPessoaContratadaContrato($vocontratoDemanda, $retornarMaisRecente=false){
	
	if(isContratoValido($vocontratoDemanda)){
	    $registroContratada = getContratadaContratoRegistro($vocontratoDemanda, $retornarMaisRecente);
		$vopessoa = new vopessoa();
		$vopessoa->getDadosBanco($registroContratada);
	}
					
	return	$vopessoa;
}

function getDataAssinaturaLimite($vocontrato){
	//$vocontrato = new vocontrato();
	
	$dtInicioVigencia = $vocontrato->dtVigenciaInicial;
	if(!isAtributoValido($dtInicioVigencia)){
		return null;
	}
	
	$dtAssinaturaDigital = $dtInicioVigencia = getData($vocontrato->dtVigenciaInicial);
	if(isTermoProrrogacaoContrato($vocontrato)){
		$dtAssinaturaDigital = somarOuSubtrairDias($dtInicioVigencia, 1, "-", false);
	}
	
	if(isTermoConvalidado($vocontrato)){
		$dtAssinaturaDigital = somarOuSubtrairDias($dtAssinaturaDigital, 30, "+", false);
	}
	return $dtAssinaturaDigital;
}

function isTermoConvalidado($vocontrato){
	//$vocontrato = new vocontrato();
	$inCaracteristicas = $vocontrato->inCaracteristicas;
	if(!isAtributoValido($inCaracteristicas)){
		throw new excecaoAtributoObrigatorio("Campo 'caracteristicas' não pode ser nulo.");
	}
	$retorno = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_CONVALIDADO, $inCaracteristicas);

	return $retorno;
}


function isTermoProrrogacaoContrato($vocontrato){
	//$vocontrato = new vocontrato();	
	$inCaracteristicas = $vocontrato->inCaracteristicas;
	if(!isAtributoValido($inCaracteristicas)){
		throw new excecaoAtributoObrigatorio("Campo 'caracteristicas' não pode ser nulo.");
	}	
	$retorno = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $inCaracteristicas);
	
	return $retorno;
}

function setFiltroConsultarContratoProrrogacaoValido($filtro, $consultaTelaConsolidacao=false){
	//$filtro = new filtroConsultarContratoConsolidacao();
	//a validacao se dá por contrato assinado (deveria ser publicado)
	$filtro->faseDemanda = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_SIM));
	if(!$consultaTelaConsolidacao){
		$filtro->inContratoProrrogacaoValida = "S";
		//echooAdmin("teste1");
	}
}

/**
 * 
 * @param voContratoInfo $voContratoInfoPK
 * @param boolean $isDetalharContratoInfo
 * @return string
 */
function getInformacaoHTMLContratoInfo($voContratoInfoPK){
	$retorno = "";
	$inProrrogacao = $voContratoInfoPK->inPrazoProrrogacao;
	if($voContratoInfoPK != null && isAtributoValido($inProrrogacao)){
		$retorno = getTextoHTMLNegrito(dominioProrrogacaoContrato::getDescricao($inProrrogacao));
		
		if($inProrrogacao == dominioProrrogacaoContrato::$CD_COVID){
			$retorno = getTextoHTMLDestacado(dominioProrrogacaoContrato::getDescricao($inProrrogacao), "red", false);
		}
		
		$retorno = getTextoHTMLDestacado("Prorrog.", "black", true) . ":'$retorno'";
		//se estiver na tela de contrato info, como la ja tem um campo de escopo, nao cria o hidden para nao bugar o js
		$isTelaContratoInfo = isPaginaVO(new voContratoInfo());
		if(!$isTelaContratoInfo){
		    $retorno .= getInputHidden(voContratoInfo::$nmAtrInEscopo, voContratoInfo::$nmAtrInEscopo, $voContratoInfoPK->inEscopo);
		}		
		$retorno .= getInputHidden(voContratoInfo::$nmAtrCdRegramentoPL, voContratoInfo::$nmAtrCdRegramentoPL, $voContratoInfoPK->cdRegramentoPL);
	}
	return $retorno;	
}

function getUltimaMensageriaContrato($voContratoInfo, $isRetornarVO=true){
	//$voContratoInfo = new voContratoInfo();
	$filtro = new filtroManterMensageria(false);
	$filtro->anoContrato = $voContratoInfo->anoContrato;
	$filtro->tipoContrato = $voContratoInfo->tipo;
	$filtro->cdContrato = $voContratoInfo->cdContrato;
	$filtro->tipo = dominioTipoMensageria::getColecaoTipoAlertaGestor();
	$filtro->cdAtrOrdenacao = voMensageria::$nmAtrSq . " DESC";
	$filtro->setCdHistorico(constantes::$CD_NAO, new voMensageria());
	/*
	$filtro->inHabilitado = constantes::$CD_SIM;
	$filtro->tpVigencia = dominioTpVigencia::cdinDesativado = constantes::$CD_NAO;*/
	$dbMensageria = new dbMensageria();
	$colecao = $dbMensageria->consultarTelaConsulta(new voMensageria(), $filtro);
	//consultarTelaConsulta($vo, $filtro)
	$registro = $colecao[0]; 
	if($registro != null){
		$retorno = $registro;
		if($isRetornarVO){
			$retorno = new voMensageria();
			$retorno->getDadosBanco($registro);
		}	
	}
	return $retorno;	
}

/**
 * funcao que verifica se o tipo de contrato mod esta de acordo com as caracteristicas
 * do termo na funcao contratos
 */
function isCompativelTpContratoModXCaracteristicas($tpMod , $inCaracContrato){
	/*if(!isAtributoValido($tpMod) || !isAtributoValido($inCaracContrato)){
		throw new excecaoAtributoObrigatorio("Verifique os atributos 'tpMod' em '".voContratoModificacao::getTituloJSP()."' ou 'inCaracContrato' em '".vocontrato::getTituloJSP()."'");		
	}*/
	
	if(!isAtributoValido($inCaracContrato)){
		throw new excecaoAtributoObrigatorio("Preencha o campo 'Características' em '".vocontrato::getTituloJSP()."'");
	}
	
	$colecaoChaveada = dominioTpContratoModificacao::getColecaoChaveadaTpModificacaoCaracteristicasContrato();
	$tpModConvertida = $colecaoChaveada[$tpMod];
	
	return existeItemNoArrayOuString($tpModConvertida, $inCaracContrato);
}

/**
 * funcao que verifica se as datas do termo devem ser validadas
 */
function isPermiteDtFimVigenciaTermoNula($pArray){
	$vocontrato = $pArray[0];
	$voContratoInfo = $pArray[1];
	$levantarExcecao = getAtributoComoBooleano($pArray[2],true);
	
	$inCaracteristicasTermo = $vocontrato->inCaracteristicas;
	$inPrazoProrrogInfo = $voContratoInfo->inPrazoProrrogacao;
	
	if($levantarExcecao){
		if(!isContratoValido($vocontrato)){
			throw new excecaoAtributoObrigatorio("Verifique se o contrato foi corretamente indicado.");
		}else if(!isAtributoValido($inCaracteristicasTermo)){
			throw new excecaoAtributoObrigatorio("Verifique se as caracteristicas do contrato foram corretamente indicadas.");
		}
		
		if($voContratoInfo == null){
			throw new excecaoAtributoObrigatorio("Cadastre o contrato em ", null, new voContratoInfo());
		}else if(!isAtributoValido($inPrazoProrrogInfo)){
		    throw new excecaoAtributoObrigatorio("Verifique se o 'inPrazoProrrogInfo' do contrato foi corretamente indicado.", null, $voContratoInfo);
		}				
	}
	
	$naovalidadata = isAtributoValido($inCaracteristicasTermo) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_NAO_VALIDA_DATA, $inCaracteristicasTermo);
	//so permite a nao indicacao da data fim vigencia pra CONVENIO e situacoes especificas
	//considerando que a ATJA permitiu o convenio CV-SAFI 007/22 (doc SEI 27669364) por prazo indeterminado, o padrao sera esse... 
	$permiteDtFimVigenciaNula = $vocontrato->tipo == dominioTipoContrato::$CD_TIPO_CONVENIO || in_array($inPrazoProrrogInfo,dominioProrrogacaoContrato::getColecaoPermiteDtFimVigenciaNula());
	
	return $permiteDtFimVigenciaNula;
}

function informarApostilamentoDemandaValido($vocontrato, $voAIncluirMsgComplementar=null){
		try{
			isApostilamentoDemandaValido($vocontrato);
		}catch(excecaoGenerica $ex){
			$msg = $ex->getMsgEconti();
			//$vo = new vocontrato();
			$msgComplementar = $vocontrato->getMsgComplementarRetornoTela();
			if(isAtributoValido($msgComplementar)){
				$conectorTemp = "<br>";
			}
			$msgComplementar =  $msgComplementar . $conectorTemp . $msg;
			$vocontrato->setMsgComplementarRetornoTela($msgComplementar);
			if($voAIncluirMsgComplementar != null){
				$voAIncluirMsgComplementar->setMsgComplementarRetornoTela($voAIncluirMsgComplementar->getMsgComplementarRetornoTela() ."<br>".$msgComplementar);
			}
		}	
}

/**
 * 
 * @param vocontrato $vocontratoTemp
 * @param boolean $levantaExcecao
 * @return boolean
 */
function isApostilamentoDemandaValido($vocontratoTemp, $levantaExcecao=true){        
	$isApostilamento = $vocontratoTemp->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
	//antes permitia o fechamento sem validacao pela chefia
	//if(isAtributoValido($vocontratoTemp) && $isApostilamento && !isUsuarioChefia()){
	if(isAtributoValido($vocontratoTemp) && $isApostilamento){
		$vocontrato = clone $vocontratoTemp;
		try {
			if (!isContratoValido ($vocontrato, false)) {
				$dbcontrato = new dbcontrato();
				try{
					$vocontrato = $dbcontrato->consultarPorChaveVO($vocontrato);
				}catch (excecaoChaveRegistroInexistente $ex){
					throw new excecaoGenerica("Insira o termo em questão na função '".vocontrato::getTituloJSP()."'");
				}
			}
			
			$inCaracteristicasTermo = $vocontrato->inCaracteristicas;
			
			$naovalidaapost = validaApostilamentoEmpenhoSemVigencia($vocontratoTemp, false);
			
			if(!$naovalidaapost){
				if (isContratoValido ( $vocontrato, false )) {					
					//varDumpAdmin($vocontrato);
					$naovalidadata = isAtributoValido($inCaracteristicasTermo) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_NAO_VALIDA_DATA, $inCaracteristicasTermo);
					$dtAssinatura = $vocontrato->dtAssinatura;
					$dtAssinaturaHTML = getData($dtAssinatura);
	
					if(!$naovalidadata){
						//deve haver contrato vigente para apostilar
						try {
						    $registrocontratoTemp = getUltimoContratoVigente(clone $vocontrato, $dtAssinaturaHTML);						    						    
						} catch (excecaoChaveRegistroInexistente $e) {						    
						  throw new excecaoGenerica("Não existe contrato vigente para apostilar na data de assinatura '$dtAssinaturaHTML'. Se deseja continuar, indique '"
						                . dominioTipoDemandaContrato::$DS_NAO_VALIDA_DATA
						                ."' no termo em questão, ou inclua-o como MATER.");
						}						 
						
						//se nao for o primeiro apostilamento, deve validar se o anterior foi assinado, para confirmar a numeracao correta
						if ($vocontrato->sqEspecie > 1) {
							$msgRegularizacaoApostilamento = "Regularize-o " . getTextoHTMLSublinhado ( "OU verifique se a numeração está correta" ) . " OU selecione 'MATER'.";
							$vocontratoapostanterior = clone $vocontrato;
							$vocontratoapostanterior->sqEspecie = $vocontrato->sqEspecie - 1;
							$dbcontrato = new dbcontrato ();
							try {
								$vocontratoapostanterior = $dbcontrato->consultarPorChaveVO ( $vocontratoapostanterior );
								// so valida se for no fechamento da demanda
								if ($vocontratoapostanterior->dtAssinatura == null) {
									$msg = "Apostilamento " . getTextoHTMLSublinhado ( "ANTERIOR NÃO ASSINADO" ) . ". $msgRegularizacaoApostilamento";
									$msg .= $vocontratoapostanterior->getMensagemRetornoTelaSucesso();
									throw new excecaoGenerica ( $msg );
								}
							} catch ( excecaoChaveRegistroInexistente $ex ) {
								$msg = "Apostilamento " . getTextoHTMLSublinhado ( "ANTERIOR INEXISTENTE" ) . ". $msgRegularizacaoApostilamento<br>";
								//$msg .= $ex->getMessage ();
								$msg .= $vocontratoapostanterior->getMensagemRetornoTelaSucesso();
								throw new excecaoChaveRegistroInexistente ( $msg );
							}
						}
							
					}
					
				}else{
					throw new excecaoGenerica("Operação inválida para o contrato em questão. Informe as características do termo.");
				}
			}
		} catch ( Exception $ex ) {
			if($levantaExcecao){
				throw $ex;
			}
			return false;
		}
	}
	
	return true;
}

function criarInfoContratoAutorizacao($arrayInfo){
	$retorno = null;
	foreach($arrayInfo as $item => $boolean){
		if($boolean){
			$retornoSIM[] = dominioInfoAutorizacao::getDescricao($item);
		}else{
			$retornoNAO[] = dominioInfoAutorizacao::getDescricao($item);
		}
	}
	$cola = "|"; 
	if(!isColecaoVazia($retornoSIM)){
		$retorno = "É: ".implode($cola, $retornoSIM);
		$conector = "\n";
	}
	
	if(!isColecaoVazia($retornoNAO)){
		$retorno .= $conector . "NÃO É: ". implode($cola, $retornoNAO);
	}
	
	return $retorno;	
}

function getTermoExecucaoValido($colecaoExecucao){	
	if(!isColecaoVazia($colecaoExecucao)){
		$voContratoAtual = getVODeRegistroBanco($colecaoExecucao[0], new vocontrato());
		$dtAssinaturaHtmlAtual = getData($voContratoAtual->dtAssinatura);
		
		foreach($colecaoExecucao as $registro){
			//ja o valor do ultimo documento, dependerá do ultimo assinado
			$voContratoAtual = getVODeRegistroBanco($registro, new vocontrato());
			$dtAssinaturaHtmlTemp = getData($voContratoAtual->dtAssinatura);
			if(isAtributoValido($dtAssinaturaHtmlTemp)){
				//$dtAssinaturaHtmlTemp = getData($dtAssinaturaHtmlTemp);
				$isDataAssinaturaMaiorIgual = isDataFimMaiorDataInicio($dtAssinaturaHtmlAtual, $dtAssinaturaHtmlTemp, true);
			
				if($isDataAssinaturaMaiorIgual){
					$dtAssinaturaHtmlAtual = $dtAssinaturaHtmlTemp;
					$retorno = $registro;
					/*$vlContratoDoc = getVarComoDecimal($vlGlobalContratoAtual);
					$vlContratoDocMensal = getVarComoDecimal($vlMensalContratoAtual);
					$dsTermoAtual = "(".$voContratoAtual->getCodigoContratoFormatado(true).")";*/
				}
			}
		}
	}
	
	return $retorno;
}

function existeContratoVigenteNaData($vocontrato, $pDtVigencia, $levantarExcecao=true){ 
	$flag = false;
	try{
		$colecao = getUltimoContratoVigenteValido($vocontrato, $pDtVigencia, $levantarExcecao);
		
		if(!isColecaoVazia($colecao)){
			$flag = true;
			$retorno[] = $colecao[0];
		}
		
	}catch(excecaoGenerica $e){
		;
	}
	
	$retorno[1] = $flag;

	return $retorno;
}

function getNumQtdContratoEventosPorTipoEvento($colecao){
	$retorno = 0;
	if(isColecaoVazia($colecao)){
		return 0;
	}

	$vocontratoev = new voContratoEvento();
	$vocontratoev = voContratoEvento::getVODeRegistroBanco($colecao[0]);
	$tpAtual = $tp = $vocontratoev->tp;
	
	$retorno = 1;
	for ($i=1 ; $i < sizeof($colecao); $i++){
		$registro = $colecao[$i];
		$vocontratoev = voContratoEvento::getVODeRegistroBanco($registro);
		$tpAtual = $vocontratoev->tp;
		if($tpAtual != $tp){
			$tp = $tpAtual;
			$retorno++;
		}		
	}
	
	return $retorno;
}

/**
 * 
 * @param vocontratoevento $vocontratoevento
 * @param voContratoInfo $vocontratoinfo
 * @param string $inCaracteristicasTermo
 */
function validarEventoContratoEscopo($vocontratoevento, $vocontratoinfo, $inCaracteristicasTermo){
    $tipoEvento = $vocontratoevento->tp;
	$isEscopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
	$cdCaracModVigencia = dominioCaracteristicasContrato::$CD_TIPO_ALTERACAO_VIGENCIA;
	$isCaracModVigencia = existeItemNoArrayOuString($cdCaracModVigencia, $inCaracteristicasTermo);
	
	$isEventoModVigencia = $tipoEvento == dominioTipoContratoEvento::$CD_TIPO_ALTERACAO_VIGENCIA;
	if($isEscopo && $isEventoModVigencia){
		throw new excecaoGenerica("Para contrato por escopo não é necessário inclusão de evento de '". dominioCaracteristicasContrato::getDescricao($cdCaracModVigencia)."'.");
	}	
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param voDemanda $voDemanda
 * @return array
 */
function validarCaracteristicasDemandaContrato($vocontrato, $voDemanda){
    $isMater = isMaterContrato($vocontrato);
    $isAlteracaoVlUnitario = existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $voDemanda->tpDemandaContrato);
    //throw new excecaoGenerica("is alteracao '$isAlteracaoVlUnitario'" . " tpdemanda " . $voDemanda->tpDemandaContrato);
    $vocontratoevento = new voContratoEvento();
    $vocontratoevento->vocontrato = clone $vocontrato;
    $colecaoContratoEv = getColecaoContratoEvento($vocontratoevento, true);
    if(!isColecaoVazia($colecaoContratoEv)){
        //var_dump($colecaoContratoEv);
        //$qtdEventos = sizeof($colecaoContratoEv);
        $qtdEventos = getNumQtdContratoEventosPorTipoEvento($colecaoContratoEv);
        $qtdtipoContratoMod = dominioTipoDemandaContrato::getNumChavesColecaoNoArrayOuStrSeparador(
                array_keys(dominioTipoDemandaContrato::getColecaoDemandaContratoExecucaoObrigatorioSemProrrog()), $voDemanda->tpDemandaContrato, true);
        if($isMater && !$isAlteracaoVlUnitario){
            //MARRETA
            //issto porque nao ha tipo demanda contrato MATER (deveria ter) haahahah
            $qtdtipoContratoMod++;
        }
        //$vocontratoDemanda = new vocontrato();
        if($qtdtipoContratoMod != $qtdEventos){
            $msg = "Necessário regularizar o presente termo na função '".voContratoEvento::getTituloJSP()
            ."', ou as características da própria demanda. <br>Há diferença na quantidade de registro(s): Demanda: $qtdtipoContratoMod | Eventos: $qtdEventos .";
            $msg .= "<br>Verifique, inclusive, se os eventos foram corretamente indicados na demanda, no termo e em eventos.";
            
            $dsTpDemandaContrato = $voDemanda->tpDemandaContrato;
            $dsTpDemandaContrato = dominioTipoDemandaContrato::getDescricaoColecaoChave($dsTpDemandaContrato, false, dominioTipoDemandaContrato::getColecaoAntiga());
            
            //var_dump($dsTpDemandaContrato);
            $msg .= "<br>'$dsTpDemandaContrato'";
            $msg .= "|" . $vocontrato->getCodigoContratoFormatado(true);
            throw new excecaoGenerica($msg, 0, null, $vocontratoevento);
        }
        //como eh ordenado em descrescente, pega o primeiro
        $registro = $colecaoContratoEv[0];
    }
    
    //throw new excecaoGenerica("CAAAAAAALMA testando chamada a funcao!!" . toString($registro));
    
    return $registro;        
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param voDemanda $voDemanda
 * @param boolean $isFechamentoDemanda
 */
function validaDemandaContratoEvento($vocontrato, $voDemanda, $isFechamentoDemanda=false){
	//$vocontrato = new vocontrato;
	//$voDemanda = new voDemanda();
	//varDumpAdmin($vocontrato);
	$isMater = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$isTQ = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;
	$isExcecaoContratoValidacao = $vocontrato->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
	$tpDemandaContratoTemp = $voDemanda->tpDemandaContrato;
	$isTpDemandaEXCLUSIVAMENTEContratoOutros = $tpDemandaContratoTemp == dominioTipoDemandaContrato::$CD_TIPO_OUTROS;
	
	$dbcontratoinfo = new dbContratoInfo();
	try {
	    $vocontratoinfo = $dbcontratoinfo->consultarPorChaveVO($vocontrato->getVOContratoInfo());
	} catch (Exception $e) {
	    $vocontratoinfo = new voContratoInfo();
	}	
	
	//$vocontrato = new vocontrato();
	//$vocontratoinfo = new voContratoInfo();
	$isescopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
	$arrayeventoobrigatorio = array_keys(dominioTipoDemandaContrato::getColecaoDemandaContratoExecucaoObrigatorioSemProrrog($isescopo));	
	
	$isdemandacomeventodemanda = existePeloMenosUmItemNoArrayOuString($arrayeventoobrigatorio, $tpDemandaContratoTemp); 
	$iscontratocomeventodemanda = existePeloMenosUmItemNoArrayOuString($arrayeventoobrigatorio, $vocontrato->inCaracteristicas);		
	
	$isProrrog = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO, $vocontrato->inCaracteristicas);
	$temValorFinanceiro = isMaiorQueZero($vocontrato->vlGlobalSQL);
	//varDumpAdmin($temValorFinanceiro);
	$isdemandacomevento = $temValorFinanceiro && $isFechamentoDemanda
			&& (isAtributoValido($tpDemandaContratoTemp) 
					&& ($isdemandacomeventodemanda || $iscontratocomeventodemanda));
				
	if($isExcecaoContratoValidacao){		
		//$voDemanda = new voDemanda();
		$voDemanda->setMsgComplementarRetornoTela("Contrato do tipo '".dominioTipoContrato::getDescricao($vocontrato->tipo)."' não exige validação completa.", false);
	}
		
	$isValidarItensContrato = !$isExcecaoContratoValidacao && ($isdemandacomevento || validarItensContrato($vocontrato, $vocontratoinfo, true, $isFechamentoDemanda));
	
	//trouxe a validacao para fora do if para testar
	$registro = validarCaracteristicasDemandaContrato($vocontrato, $voDemanda);
	$temRegistroValidado = $registro != null;
	
	if($isValidarItensContrato){
		if($isTpDemandaEXCLUSIVAMENTEContratoOutros){
			//SE EH pra validar contrato, a demanda NAO pode ser somente outros
			throw new excecaoGenerica("Verifique se o tipo da demanda e as características do termo relacionado estão condizentes com o objetivo desejado.");
		}else{			
			$isApostilamento = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
			
			if($temRegistroValidado){				
				$vocontratoevTemp = voContratoEvento::getVODeRegistroBanco($registro);
				if($isFechamentoDemanda){
					voContratoEvento::validarDadosEntidadeVO($vocontratoevTemp);
				}
				
				if(!isAtributoValido($vocontrato->vlGlobalSQL)){
					throw new excecaoGenerica("O valor do contrato não pode ser nulo registrado na função '".vocontrato::getTituloJSP() ."'.");
				}
				
				//echo "valor contrato: " . $vocontrato->vlGlobalSQL . "| valor evento: " . $vocontratoevTemp->vlGlobal;
				$vlInformado = $vocontrato->vlGlobalSQL ;
				$vlEsperado = $vocontratoevTemp->vlGlobal;
				
				$vlInformadotemp = round($vlInformado,2);
				$vlEsperadotemp = round($vlEsperado,2);
				
				//varDumpAdmin($vocontratoevTemp);
				if($vlInformadotemp != $vlEsperadotemp){
					throw new excecaoGenerica("O valor do contrato encontra-se divergente daquele registrado na função '".voContratoEvento::getTituloJSP() ."'
							.<br>Valor esperado: ".getMoeda($vlEsperado)." |Valor informado: " . getMoeda($vlInformado));
				}
				
				$validarDataVigencia = !$isApostilamento && $isFechamentoDemanda; 
				if($validarDataVigencia){
					//varDumpAdmin($vocontrato);
					$dtAValidar = $vocontrato->dtVigenciaInicialSQL;
					if(!isAtributoValido($dtAValidar)){
						throw new excecaoAtributoObrigatorio("Preencha o período de vigência do " . $vocontrato->getMensagemRetornoTelaSucesso());
					}
					$dtAComparar =  $vocontratoevTemp->dtReferencia;
					$isDataEfeitosValida =  $dtAComparar == $dtAValidar;
					
					$NAOLevantaExcecaoDataEfeitos = $isTQ || $isProrrog || $isDataEfeitosValida; 
					if(!$NAOLevantaExcecaoDataEfeitos){ 
						$msg = "A data dos efeitos '".getData($dtAComparar)."' do ('".$vocontratoevTemp->getMensagemRetornoTelaSucesso()
								."') registrado não confere com o início de vigência '".getData($dtAValidar)."' do " . $vocontrato->getMensagemRetornoTelaSucesso();
						
								$msg .= "<br> Verifique, inclusive, se não esqueceu de informar ao sistema que se trata de uma prorrogação.";
						
						$votempevento = clone $vocontratoevTemp;
						$votempevento->dtReferencia = $dtAValidar;
						$msgcomplementar = "<br>Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR; 
						throw new excecaoAlteracaoEspecificaInvalida($msg . $msgcomplementar, null, $votempevento);
					}
				}
				
			}else{
				$isModVigencia = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_ALTERACAO_VIGENCIA, $vocontrato->inCaracteristicas);				
				$isModVigenciaMSG = $isProrrog && $isModVigencia;
				$msgtemp = "Verifique se os itens foram corretamente informados para o termo '". $vocontrato->getMensagemRetornoTelaSucesso() . "'.";
				if($isModVigenciaMSG){
					$dsmodvi = dominioCaracteristicasContrato::$DS_TIPO_ALTERACAO_VIGENCIA;
					$msgtemp .= "<br>Ainda que se trate de PRORROGAÇÃO, faz-se necessário o cadastro dos itens, posto se tratar de '$dsmodvi '.";
				}			

				throw new excecaoGenerica($msgtemp);
			}
			
			/*if(!$isMater){
				throw new excecaoGenerica("CAAAAAAAAAAAALMAAAAAAAAA!. Converse AMIGAVELMENTE com o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
			}*/		
		}
	}
}

function getVOContratoEventoPorData($vocontrato, $data=null, $chaveCompleta=false, $naovalidatada = false, $considerarsomenteassinados = false){
	if($data == null){
		$data = getDataHoje();
	}
	
	if(!isContratoValido($vocontrato)){
		$retorno = null;
	}
	$db = new dbContratoEvento();
	$filtro = new filtroManterContratoEvento(false);
	$vocontratoevento = new voContratoEvento();
	$vocontratoevento->vocontrato = clone $vocontrato;
	if(!$chaveCompleta){
		$vocontratoevento->vocontrato->cdEspecie = null;
		$vocontratoevento->vocontrato->sqEspecie = null;
	}
	if(!$naovalidatada){
		//naovalidata = false pega os termos anteriores
		$filtro->dtReferenciaParaTermoAnterior = $data;
	}else{
		//naovalidata = true pega os termos com datareferencia igual a passada em parametro
		//se nao vai validar data, pega pelo menos os que compoem a mesma data parametro
		//solucao dada para o problema de mici demanda 00572.2022 - verificar se serve pra outros casos
		$vocontratoevento->dtReferencia = $data;
	}
	if($considerarsomenteassinados){
		$filtro->inEventosComEfeitos = "S";
		//$filtro->inTermosComEfeitos = "S";
	}
	//$filtro->dtVigencia = $data;
	$filtro->voContratoEvento = $vocontratoevento;
	$filtro->cdAtrOrdenacao = vocontrato::getNmTabela() . "." . vocontrato::$nmAtrDtAssinaturaContrato . " DESC, " 
        . vocontratoevento::$nmAtrDtReferencia . " DESC, "
        . voContratoEvento::getNmTabela() . ".". vocontratoevento::$nmAtrSq . " DESC ";
	$colecao = $db->consultarContratoItens($filtro);
		
	//pega o mais possivel de ser retornado	
	if(!isColecaoVazia($colecao)){
	    $tam = sizeof($colecao);
		$registro = $colecao[0];
		//echooAdmin($registro[filtroManterContratoEvento::$NmColQTDEventos]);
		$voeventofim = voContratoEvento::getVODeRegistroBanco($registro);
		
		//artificio abaixo serve para pegar o evento mais recente, quando houver mais de um que satisfaca a data passada
		if($tam > 1){
			//pega o que contem a data informada
			foreach ($colecao as $registro){
				//varDumpAdmin($registro);
				$voevento = voContratoEvento::getVODeRegistroBanco($registro);
				//$dataSQLAComparar = $registro[voContratoEvento::$nmAtrDtReferencia];
				$dataSQLAComparar = $registro[filtroManterContratoEvento::$NmColDtReferencia_HojeSeNula];				
				
				if(!isAtributoValido($dataSQLAComparar)){
					//$voevento = new voContratoEvento();
					throw new excecaoAtributoInvalido("Data de referência do termo/evento consultado é nula." . $voevento->getMensagemRetornoTelaSucesso());
				}				
				
				//echooAdmin("aqui ".getData($dataSQLAComparar)." E $data");
				//echooAdmin("isDataFimMaiorDataInicio(" . $data . " , ". getData($dataSQLAComparar) . "assinados $considerarsomenteassinados");
				if(isDataFimMaiorDataInicio($data, getData($dataSQLAComparar),true)){
					break;
				}else{
					$voevento = null;
				}
			}
			
			if($voevento != null){
				$voeventofim = $voevento;
			}
		}		
	}
	
	//throw new excecaoAtributoInvalido("AGUARDE");
	return $voeventofim;
}

function getColecaoContratoItensFiltro($filtro){
	/*$db = new dbContratoEvento();
	$colecao = $db->consultarContratoItens($filtro);
	return $colecao;*/
	return getColecaoContratoEventoFiltro($filtro);
}

function getColecaoContratoEventoFiltro($filtro){
	$db = new dbContratoEvento();
	//echoFlag("AQUEEEEEEE");
	$colecao = $db->consultarContratoItens($filtro);
	return $colecao;
}

function getColecaoContratoEvento($vocontratoevento, $trazerSoEventos = false, $cdAtributoOrdenacao = null, $vlmininoEvento = null){
	if(!isAtributoValido($cdAtributoOrdenacao)){
		$nmTabelaEvento = voContratoEvento::getNmTabela();
		//$cdAtributoOrdenacao = " $nmTabelaEvento.".voContratoEvento::$nmAtrDhUltAlteracao." DESC ";
		
		$cdAtributoOrdenacao = " $nmTabelaEvento.".voContratoEvento::$nmAtrDtReferencia ." DESC, ";
		$cdAtributoOrdenacao .= " $nmTabelaEvento.".voContratoEvento::$nmAtrSq ." DESC ";
	}
	//$vocontratoevento = new voContratoEvento();
	if(!isContratoValido($vocontratoevento->vocontrato)){
		return "";
	}
	$db = new dbContratoEvento();
	$filtro = new filtroManterContratoEvento(false);
	$filtro->voContratoEvento = clone $vocontratoevento;
	$filtro->vlInicial = $vlmininoEvento;
	
	$filtro->trazerSoEventos = $trazerSoEventos;	
	$filtro->cdAtrOrdenacao = $cdAtributoOrdenacao;
	//echooAdmin("teste");
	$colecao = $db->consultarContratoItens($filtro);
	return $colecao;
}

/**
 * retorna os itens do contrato atualizado em relacao a determinado evento
 * @param string $vocontrato
 * @param string $vocontratoevento
 * @return string[]|number[]|string[]
 */
function getArrayColecaoVOItensContratoAtualizadoPorEvento($vocontrato, $vocontratoeventoATUALopcional = null){ 
	/*$vocontratomater = new vocontrato();
	$vocontratomater->copiarChavePrimaria($vocontrato);
	$vocontratomater->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$vocontratomater->sqEspecie = 1;*/	
	$colecao = getColecaoContratoItens($vocontrato, $vocontratoeventoATUALopcional);

	foreach ($colecao as $registro){
		$voitemmateratual = new voContratoEventoItem();
		$voitemmateratual->getDadosBanco($registro);
		$vlcontratoatual += $voitemmateratual->vlItem;
		//varDumpAdmin($voitemmateratual->vlItem);
	}
	//varDumpAdmin("total " . $vlcontratoatual);
	
	$colecaoChave = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, new voContratoEventoItem(),
			voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
	
	return array($colecaoChave, $vlcontratoatual);	
}

/**
 * usa ordenacao extra para facilitar a exibicao da informacao
 * MARRETA ORDENACAO!
 * @param string $vocontratoevento
 * @param string $vocontratoeventoATUALopcional
 * @return string|void|string
 */
function getColecaoContratoItens($vocontratoevento,$vocontratoeventoATUALopcional = null){
	$vocontratoeventoConsultar = clone $vocontratoevento;
	if($vocontratoevento instanceof vocontrato){
		$vocontrato = clone $vocontratoevento;
		$vocontratoeventoConsultar  = new voContratoEvento();
		$vocontratoeventoConsultar->vocontrato = $vocontratoevento;
		if($vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
		    //alteracao feita em 25.03.2026 combatendo MARRETA COM MARRETA
		    //a linha abaixo nao funcionava quando o sq do evento do MATER fosse diferente de 1... o que de fato estaria errado
		    //mas que podia acontecer, como no caso do  C-SAFI 006/21, cujo sq = 3...fazendo com 1 nao era retornado nenhum registro
		    //dai a correcao
			//$vocontratoeventoConsultar->sq = 1;			
			$vocontratoeventoConsultar->tp = dominioTipoContratoEvento::$CD_TIPO_MATER;
		}
	}
	//$vocontratoevento = new voContratoEvento();
	if(!isContratoValido($vocontratoeventoConsultar->vocontrato)){
		//echo "aqui";
		return "";
	}
	$db = new dbContratoEvento();
	$filtro = new filtroManterContratoEvento(false);
	$filtro->voContratoEventoATUALOpcional = $vocontratoeventoATUALopcional;
	$filtro->voContratoEvento = $vocontratoeventoConsultar;
	//$nmtabeventoitem = voContratoEventoItem::getNmTabela();
	$filtro->scriptTemporarioFinal = " ORDER BY " . voContratoEventoItem::$nmAtrSqLote . " ASC," . voContratoEventoItem::$nmAtrCdItem; 
	$colecao = $db->consultarContratoItens($filtro); 
	return $colecao;	
}

/**
 * 
 * @param vocontrato $vocontratoTemp
 * @param voContratoInfo $vocontratoinfo
 * @param boolean $levantaExcecao
 * @param boolean $considerarsomenteassinados
 * @return boolean
 */
function validarItensContrato($vocontratoTemp, $vocontratoinfo=null, $levantaExcecao = true, $considerarsomenteassinados=false) {
	try{
		if($vocontratoinfo == null){
			$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vocontratoTemp);
			$vocontratoinfo = $vocontratoinfo->dbprocesso->consultarPorChaveVO($vocontratoinfo);
		}
		
		//$vocontratoTemp = NEW vocontrato();
		$isAdesaoSAD = $vocontratoTemp->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
		$isconvenio = dominioTipoContrato::isConvenioEAfins($vocontratoTemp->tipo);
		$isMater = $vocontratoTemp->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$isTermoAutonomo = $vocontratoTemp->isTermoAutonomo();
		if(!isAtributoValido($vocontratoinfo->inEscopo)){
			throw new excecaoAtributoObrigatorio("Atributo 'ESCOPO' deve ser informado na função '".voContratoInfo::getTituloJSP()."'");
		}
		
		$isEscopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
		//$isVariosItens = isAtributoValido($vocontratoinfo->inVariosItens) && getAtributoComoBooleano($vocontratoinfo->inVariosItens);
		$inCaracteristicasContratoInfo = $vocontratoinfo->inCaracteristicas;
		$isContratoInfoSuiGeneris = isAtributoValido($inCaracteristicasContratoInfo)
		&& dominioCaracteristicasContratoInfo::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SUIGENERIS, $inCaracteristicasContratoInfo, true);
		
		$inCaracteristicasTermo = $vocontratoTemp->inCaracteristicas;
		if(!isAtributoValido($inCaracteristicasTermo)){
			$vocontratoTemp = (new dbcontrato())->consultarPorChaveVO($vocontratoTemp);
			$inCaracteristicasTermo = $vocontratoTemp->inCaracteristicas;
		}
		
		if(!isAtributoValido($inCaracteristicasTermo)){
			throw new excecaoAtributoObrigatorio("Indique as caractéristicas do termo analisado na função '".vocontrato::getTituloJSP()."'.");
		}
		
		//throw new excecaoGenerica("DEU PAU! $inCaracteristicasTermo");
		$naovalidata = isAtributoValido($inCaracteristicasTermo) 
			&& dominioCaracteristicasContrato::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContrato::$CD_NAO_VALIDA_DATA, $inCaracteristicasTermo);
		
		$isTermoAlteraVALOR = isAtributoValido($inCaracteristicasTermo) && dominioTipoDemandaContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador(
				array_keys(dominioTipoDemandaContrato::getColecaoAlteraValorContrato()), $inCaracteristicasTermo);
		
		//varDumpAdmin($isTermoAlteraVALOR);
		
		$validarItens = !($isconvenio || $isAdesaoSAD);
		$validarTermoOrdinario = $validarItens && !$isTermoAlteraVALOR;
		
		//valida para aqueles termos que nao mudam valor do contrato
		if($validarTermoOrdinario){
		    //$vocontratoTemp = new vocontrato();
		    //era data de inicio de vigencia, mas faz mais sentido ser data de assinatura
		    //logica alterada em 05.03.2026 por conta do 4ºTA-C-SUAD 031/23, que tem vigencia FUTURA...pode ser essa questao de vigencia futura
			$dtConsultar = $vocontratoTemp->dtAssinatura;
			if(!isAtributoValido($dtConsultar)){
				$dtConsultar = getDataHoje();
				//throw new excecaoAtributoObrigatorio("Preencha a data de início de vigência do termo.");				
			}
			
			if(!$naovalidata){
				$msgComplementar = " na data '$dtConsultar'";
				$msgComplementarFim = "<br>Data de referência do evento nula não é permitida.";
			}
			
			//varDumpAdmin($dtConsultar);			
			//echooAdmin($vocontratoTemp->toString() . " dt '$dtConsultar' naovalidata '$naovalidata' assinados? '$considerarsomenteassinados'");
			$vocontratoeventotemp = getVOContratoEventoPorData($vocontratoTemp, $dtConsultar, false, $naovalidata, $considerarsomenteassinados);
			if($vocontratoeventotemp == null){
			    $dtConsultar=$vocontratoTemp->dtVigenciaInicial;
			    //se nao encontrou, tenta na data de inicio de vigencia
			    $vocontratoeventotemp = getVOContratoEventoPorData($vocontratoTemp, $dtConsultar, false, $naovalidata, $considerarsomenteassinados);
			}
			
			$msgTemp .= "<br>Data referência utilizada '$dtConsultar'";
			$conectormsg = "<br>";

			//varDumpAdmin($vocontratoeventotemp); 
			if($vocontratoeventotemp == null){
				throw new excecaoGenerica("Não há '".voContratoEventoItem::getTituloJSP()."' válidos$msgComplementar
						.<br>Verifique se todos os campos necessários (como por ex. a Dt.Efeitos/Referência) foram informados."
                        . $msgComplementarFim);
			}
			
			if(!$isTermoAutonomo){			
				//$vocontratoeventotemp = new voContratoEvento();
				$vlAcomparar = $vocontratoeventotemp->vlGlobal;
				$vlAtual = $vocontratoTemp->vlGlobalSQL; 
				$medidaTempo = "TOTAL";
				
				//consultar por referencia
				//varDumpAdmin($vlAtual);
				$infoComplementar = ".";
				if(!$isEscopo){
				    $medidaTempo = "MENSAL";
					//varDumpAdmin($vocontratoeventotemp);
					//varDumpAdmin($vocontratoeventotemp->vocontrato);
					//PORQUE ESSE AQUI TAMBEM NAO EH PRA CONSULTAR OS ASSINADOS??????
					//lembrar que deve excluir o contrato que esta em processo de alteracao, pra pegar o anterior a ele e validar
					
				    $vocontratoconsulta = $vocontratoeventotemp->vocontrato;
					//$arrayvlAtual = getValorReferencialContratoArray($vocontratoeventotemp->vocontrato, $vocontratoinfo);
					$arrayvlAtual = getValorReferencialContratoArray($vocontratoconsulta, $vocontratoinfo, null, false, false, true);					
					
					$vlAcomparar = $arrayvlAtual[0];
					$numMesesVlAcomparar = $arrayvlAtual[1];
					$infoComplementar = ", para '$numMesesVlAcomparar' meses.";
					
					//varDumpAdmin($vocontratoTemp);
					//ALTERADO EM 10/12/2024 PARA CONSULTAR APENAS OS ASSINADOS - CUIDADO AO ALTERAR
					//ESSA ALTERACAO FOI FEITA PRA LIBERAR PRA ASSINATURA UM APOSTILAMENTO COMUM, para rodar o robô					
					/*$arrayvlAtual = getValorReferencialContratoArray($vocontratoTemp, $vocontratoinfo, null, true, true);										
					$vlAtual = $arrayvlAtual[0];
					$numMesesVlAtual = $arrayvlAtual[1];*/
					
					//NOVA ALTERACAO feita em 28/03/2025 voltando ao valor como deveria ser
					//ENTENDER A DIFERENCA DO Q FOI FEITO ANTES EM 10/12/2024 antes de qq nova alteracao
					$vlAtual = $vocontratoTemp->vlMensalSQL;
					//varDumpAdmin($vlAtual);
				}
				
				/*varDumpAdmin($vlAcomparar);
				varDumpAdmin($vlAtual);*/
				if(compararFloats2Decimos($vlAcomparar, $vlAtual) != 0){
					$msgTemp .= $conectormsg . "Valor do contrato está em desacordo com o '".voContratoEvento::getTituloJSP()."' relacionado (".$vocontratoeventotemp->toString().").";
					$msgTemp .= "<br>Valor esperado: " . getMoeda($vlAcomparar) . $infoComplementar;
					$msgTemp .= "<br>Valor REFERENCIAL $medidaTempo do termo: " . getMoeda($vlAtual);
					$msgTemp .= "<br>Diferença: " . getMoeda(subtrair($vlAtual, $vlAcomparar));
											
					throw new excecaoGenerica($msgTemp);
				}
			}
		}
		
	}catch (Exception $ex){
		if($levantaExcecao){
			throw $ex;
		}		
	}
	
	$retorno = vocontrato::$VALIDA_INCLUSAO_ITENS_CONTRATO && !$isContratoInfoSuiGeneris && $validarItens && $isTermoAlteraVALOR;
	return $retorno; 
}

/**
 * retorna o item anterior, cuja determinacao dependerá se a data de referencia foi passada
 * 	Se SIM foi passada: o termo anterior será o anterior à data de referencia (ou seja, o item anterior àquela data)
 *  Se NAO foi passada: a data será considerada a data de hoje, e o termo anterior sera o termo MAIS atual
 * @param string $vocontratoeventoitem
 * @param string $levantarExcecao
 * @param string $pegarDataHojeSeDtReferenciaNula
 * @throws excecaoAtributoObrigatorio
 * @throws excecaoMaisDeUmRegistroRetornado
 * @return string
 */
function getContratoEventoItemTermoAnterior($vocontratoeventoitem, $levantarExcecao = true, $usarDataReferenciaAtual=false, $pegarDataHojeSeDtReferenciaNula = false, $isTrazerSomenteAssinados = null){
	//$vocontratoevento = new voContratoEvento();
	//$vocontratoeventoitem = new voContratoEventoItem();	
	$vocontratoevento = $vocontratoeventoitem->vocontratoevento;
	$tpEvento = $vocontratoevento->tp; 
	$vocontrato = $vocontratoevento->vocontrato;
	if(!isContratoValido($vocontrato)){
		return "";
	}
	$db = new dbContratoEventoItem();
	$filtro = new filtroManterContratoEventoItem(false);
	$filtro->isTrazerSomenteAssinados = $isTrazerSomenteAssinados;
	$vocontratoeventotemp = clone $vocontratoevento;
	$vocontratoeventotemp->vocontrato = clone $vocontratoevento->vocontrato;
	//$vocontratoeventotemp = new voContratoEvento();
		
	if($usarDataReferenciaAtual){
		//echo "aqui1";
		$dtReferencia = getDataHoje();
	}else{	
		//echo "aqui2";
		$dtReferencia = getData($vocontratoeventotemp->dtReferencia);		
		if(!isAtributoValido($dtReferencia)){
			if($pegarDataHojeSeDtReferenciaNula){
				$dtReferencia = getDataHoje();
			}else if($levantarExcecao){
				throw new excecaoAtributoObrigatorio("Indique a data de efeitos para consultar ITEM anterior.");
			}
		}
	}		
	
	//echo $dtReferencia;
	$nmAtributoDtAssinaturaOrd = vocontrato::getNmTabela() . "." . vocontrato::$nmAtrDtAssinaturaContrato;
	if($isTrazerSomenteAssinados){
	    //so faz sentido usar a data de referencia se for trazer os termos assinados
	    $filtro->dtReferenciaParaTermoAnterior = $dtReferencia;
	    //echo "ATENCAO: SO ASSINADOS!";
	}else{
	    //se nao vai trazer os assinados apenas, permite data assinatura nula
	    //entao, para que a ordenacao com data assinatura nula funcione, ela precisa ser considerada como a data mais atual
	    //echo "INCLUINDO EVENTOS NAO ASSINADOS!";
	    $nmAtributoDtAssinaturaOrd = getSQLCOALESCE(array($nmAtributoDtAssinaturaOrd, getDataHojeSQL()));
	}
	
	$vocontratoeventotemp->vocontrato->cdEspecie = null;
	$vocontratoeventotemp->vocontrato->sqEspecie = null;
	$vocontratoeventotemp->sq = null;
	$vocontratoeventotemp->tp = null;
	$vocontratoeventotemp->dtReferencia = null;
	
	$sqLote = $vocontratoeventoitem->sqLote;
	if(isAtributoValido($sqLote)){
		//consulta o item com vl unitario diferente
		$filtro->sqLote = $sqLote;
	}else{
		//filtra por valor unitario se nao conseguir por lote
		$vlUnitario = $vocontratoeventoitem->vlUnitario;
		$vlUnitarioDecimal = getVarComoDecimal($vlUnitario);
		//echooAdmin("VALOR UNITARIO " . $vlUnitario);	
		if(isAtributoValido($vlUnitario) && $vlUnitarioDecimal > 0){
			//consulta o item com vl unitario diferente
			$filtro->vlUnitario = $vlUnitario;
		}
	}
	
	$cdItem = $vocontratoeventoitem->cdItem;
	$filtro->cdItem = $cdItem;
	$filtro->voContratoEvento = $vocontratoeventotemp;	
	$nmAtributoSqEvento = voContratoEvento::getNmTabela() . "." . voContratoEvento::$nmAtrSq;

	$filtro->cdAtrOrdenacao = "$nmAtributoDtAssinaturaOrd DESC," . voContratoEvento::$nmAtrDtReferencia . " DESC, $nmAtributoSqEvento DESC";
	$colecao = $db->consultarTelaConsultaFiltro($filtro);

	return $colecao;
}

function isEspecieContrato($vocontrato, $especie){
	return 	$vocontrato->cdEspecie == $especie;
}

/**
 * 
 * @param voContratoEvento $vocontratoevento
 * @param boolean $levantarExcecao
 * @param boolean $usarDataAtual
 * @param boolean $pegarDataHojeSeDtReferenciaNula
 * @return string
 */
function getContratoEventoTermoAnterior($vocontratoevento, $levantarExcecao = true, $usarDataAtual=false, $pegarDataHojeSeDtReferenciaNula = false){
    //para resolver o problema eh pegar todos os eventos com data de assinatura menor ou igual ao evento parametro
    //ordenando por sq e data assinatura
    $tpEvento = $vocontratoevento->tp;
    $vocontrato = $vocontratoevento->vocontrato;
    if(!isContratoValido($vocontrato)){
        return "";
    }    
    $db = new dbContratoEvento();
    $filtro = new filtroManterContratoEvento(false);
    $vocontratoeventotemp = new voContratoEvento();
    
    $vocontratoeventotemp->vocontrato = clone $vocontrato;
    $vocontratoeventotemp->vocontrato->cdEspecie = null;
    $vocontratoeventotemp->vocontrato->sqEspecie = null;
    
    $ismater = isEspecieContrato($vocontrato, dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
    if($usarDataAtual){
        //echo "aqui1";
        $dtReferencia = getDataHoje();
    }else{
        //echo "aqui2";
        $dtReferencia = getData($vocontratoeventotemp->dtReferencia);
        $dtReferencia = getData($vocontrato->dtAssinatura);
        //varDumpAdmin($dtReferencia);        
        if(!isAtributoValido($dtReferencia)){
            if($pegarDataHojeSeDtReferenciaNula){
                $dtReferencia = getDataHoje();
            }else if(!$ismater && $levantarExcecao){
                throw new excecaoAtributoObrigatorio("Indique a data de efeitos para consultar TERMO anterior.");
            }
        }
    }
    //echo $dtReferencia;
    $filtro->dtReferenciaParaTermoAnterior = $dtReferencia;    
    $filtro->voContratoEvento = $vocontratoeventotemp;
    
    $nmAtributoSqEvento = voContratoEvento::getNmTabela() . "." . voContratoEvento::$nmAtrSq;
    $nmAtributoData = voContratoEvento::getNmTabela() . "." . voContratoEvento::$nmAtrDtReferencia;
    //$nmAtributoData = vocontrato::getNmTabela() . "." . vocontrato::$nmAtrDtAssinaturaContrato;
    
    $filtro->cdAtrOrdenacao = "$nmAtributoData DESC, $nmAtributoSqEvento DESC";
    $colecao = $db->consultarTelaConsultaFiltro($filtro);
    
    return $colecao;
}


/**
 * retorna em formato de array os percentuais por item
 * PASSOU A USAR VALOR PQ O QUANTITATIVO NEM SEMPRE EH EXATO
 * @param voContratoInfo $vocontratoinfo
 * @return number[]
 * @deprecated
 */
function getArrayPercentuaisExecucaoContrato($vocontratoinfo, $vlMaterAtualizadoTela, $trazerSomenteAssinados=true){	
	$arraycolecao = getColecaoExecucaoItensPorContratoInfoArray($vocontratoinfo, $trazerSomenteAssinados);	
	
	$colecao = $arraycolecao[0];
	$colecaoItemTermo = $arraycolecao[1];
		
	if(!isColecaoVazia($colecao)){
		
		$arrayChaveQTD = array_keys($colecao);
		$arrayEventosPorItemInicial = $colecaoItemTermo[$arrayChaveQTD[0]];
		//varDumpAdmin($arrayEventosPorItemInicial);
		$qtdEventosPorItemInicial = sizeof($arrayEventosPorItemInicial); 
		for ($iqtd=0; $iqtd < sizeof($colecao);$iqtd++){
			$chaveitem = $arrayChaveQTD[$iqtd];
			//array de vocontratoeventoitem do item especifico
			$arrayEvolucao = $colecao[$chaveitem];
			/*varDumpAdmin($chaveitem);
			foreach ($arrayEvolucao as $value) {
			    varDumpAdmin($value);
			}*/
			
			$arrayEvolucaoItemTermo = $colecaoItemTermo[$chaveitem];
			
			$qtdEventosPorItemAtual = sizeof($arrayEvolucao);
			
			$tam = sizeof($arrayEvolucao);
			$voitemMater = $arrayEvolucao[$tam-1];
			$voitemAtualizado = $arrayEvolucao[0];
								
			$voitemMaterAtualizado =  clone $voitemMater;
			$voitemMaterAtualizado->setVlItemAtualizado($voitemAtualizado->vlUnitario, $voitemAtualizado->fator);
			
			$vlItemMATERTemp = $voitemMater->vlItem;
			$vlItemMATERAtualizado = $voitemMaterAtualizado->vlItem;			
			
			$vlMATERAtualizado += $vlItemMATERAtualizado;
			
			//varDumpAdmin(array_diff_key($array1, $arrayEvolucao));
			//varDumpAdmin("$qtdEventosPorItemAtual < $qtdEventosPorItemInicial");
			//LOGICA ERRADA: aqui diz que se o qtd de eventos de 1 item for menor que o de outro (qq q seja), sera SUPRESSAO
			//mas esquece de analisar a sequencia, pq mesmo com 1 evento a menos, esse item pode ter sido acrescido de forma qualitativa - ENTAO NAO FUNCIONA
			$isAcrescimoQualitativo = false;
			if($qtdEventosPorItemAtual < $qtdEventosPorItemInicial){
			    $voiteminicialtemp = new voContratoEventoItem();			     
			    $voiteminicialtemp = $arrayEvolucao[0];
			    $isAcrescimoQualitativo = existeItemNoArrayOuString(dominioCaracteristicasContratoEvento::$CD_QUALITATIVO, $voiteminicialtemp->vocontratoevento->inCaracteristicas);
			    //varDumpAdmin($isAcrescimoQualitativo);
				$arrayTermoEventoExclusao = array_diff($arrayEventosPorItemInicial,$arrayEvolucaoItemTermo);
				if(!$isAcrescimoQualitativo){
				    $arrayItemExclusao[$chaveitem] = $arrayTermoEventoExclusao;
				}else{
				    echo "Confirmar se o item '$chaveitem' de fato foi acrescido qualitativamente!";
				}
				//varDumpAdmin($arrayTermoEventoExclusao);
			}
			
			$qtdEventosPorItemInicial = $qtdEventosPorItemAtual;
			$arrayEventosPorItemInicial = $arrayEvolucaoItemTermo;
		}
					
		//varDumpAdmin($colecao[$arrayChaveQTD[0]]);
		foreach ($colecao as $chaveitem => $arrayEvolucao){
			//echooAdmin($chaveitem);
			$vlTotalAcrescidoItem = 0;
			$vlTotalSuprimidoItem = 0;
			$vlTotalSuprimidoItemContrato = 0;
			$vlTotalAcrescidoItemContrato = 0;
			
			$tam = sizeof($arrayEvolucao);
			$voitemMater = $arrayEvolucao[$tam-1]; 
			$voitemATUALIZADO = $arrayEvolucao[0];
			 
			$vlItemMATERTemp = $voitemMater->vlItem;
			$vlUnitAtual = $voitemATUALIZADO->vlUnitario;			
			
			//atualiza o valor do MATER			
			$vlItemMATER = $vlItemANTERIOR = $voitemMater->getQTDRelativaPercentual();
			//varDumpAdmin("item mater $vlItemMATERTemp e item mater atualizado $vlItemMATER");
			
			//novo entendimento PGe = pode compensar apenas em caso de restabelecimento
			$isrestabelecimento = false;
			$vlreferenciaRestabelecimentoATUAL = $vlItemMATER;
						
			for ($i=$tam-1; $i >= 0; $i--){
				//$voitem = new voContratoEventoItem();				
				$voitem = $arrayEvolucao[$i];				
				$tpEvento = $voitem->vocontratoevento->tp;
				//echoo("$tpEvento");
				//$flag = $voitem->cdItem == 5261775;
				$flag = true;
				$isAlteraQTD = in_array($tpEvento, array_keys(dominioTipoContratoEvento::getColecaoAlteraQuantidade())); 
				if($flag && $isAlteraQTD){
					//echooAdmin($chaveitem . " $tpEvento");
					//atualiza o valor do item
					//echoo($voitem->toString());
					$vlAtualizado = $voitem->getQTDRelativaPercentual();
					
					//$vlItemEventoAtual = $voitem->qtd;					
					//varDumpAdmin($voitem->cdItem . " Loop: $vlItemEventoAtual ATUAL: $vlAtualizado");
					//restabelecimento so ocorre quando ha acrescimo
					$vlDiferencaRestabelecimento = floatval($vlAtualizado) - floatval($vlreferenciaRestabelecimentoATUAL);
					$isrestabelecimento = dominioTipoContratoEvento::$CD_TIPO_ACRESCIMO && $vlDiferencaRestabelecimento <= 0;
					//PARA AJUSTAR QUANDO FOR O CASO DE RESTABELECIMENTO
					$isrestabelecimento = false;
					//varDumpAdmin("$vlAtualizado < $vlreferenciaRestabelecimentoATUAL");
					//varDumpAdmin($isrestabelecimento);
					
					if($isrestabelecimento){
						//compensa do que ja foi suprimido
						$vlTotalSuprimidoItem -= $vlAtualizado - $vlItemANTERIOR;
						$vlTotalSuprimidoItemContrato -= ($vlTotalSuprimidoItem * $voitem->fator * $vlUnitAtual);
												
					}else{					
						if($tpEvento == dominioTipoContratoEvento::$CD_TIPO_ACRESCIMO){
							$vlDiferenca = $vlAtualizado - $vlItemANTERIOR;
							/*if($vlDiferenca > 0 ){
								//so considera acrescimo quando a diferenca eh positiva, posto que foi acrescimo
								//se der negativa, eh porque o valor teve uma supressao em outro momento
								
							}*/
							$vlTotalAcrescidoItem += $vlDiferenca;
							$vlTotalAcrescidoItemContrato += ($vlTotalAcrescidoItem * $voitem->fator * $vlUnitAtual);
							//varDumpAdmin("vlacres ". $vlTotalAcrescidoItem. " fator " . $voitem->fator . " vlnuniit " . $vlUnitAtual);
						}else{
							//varDumpAdmin("suprre");
							$vlDiferenca = $vlItemANTERIOR - $vlAtualizado;
							$vlTotalSuprimidoItem += $vlDiferenca;
							//varDumpAdmin("$indice || SUPRESSAO $vlItemANTERIOR - ATUAL $vlAtualizado = $vlTotalSuprimidoItem" );						
							
							//varDumpAdmin("suprimido atualizado:" . $vlTotalSuprimidoItem);						
							/*$vlTotalSuprimidoItemoriginal += $vlItemMATERTemp - $voitem->vlItem;
							varDumpAdmin("suprimido original:" . $vlTotalSuprimidoItemoriginal);*/
							//varDumpAdmin($voitem);
							$vlTotalSuprimidoItemContrato += ($vlTotalSuprimidoItem * $voitem->fator * $vlUnitAtual);
							//varDumpAdmin($vlTotalSuprimidoItemContrato);											
						}
					}
					//echoo("qtd atual $qtdAtual");
					$vlItemANTERIOR = $vlAtualizado;
					$vlreferenciaRestabelecimentoATUAL = $vlAtualizado;
				}
			}			
			
			/*if(floatval($vlItemMATER) == 0){
				throw new excecaoAtributoInvalido("Valor do item em relação ao contrato mater não pode ser zero.");				
			}*/					
			
			if(floatval($vlItemMATER) != 0){
				$percAcrescimo = 100*$vlTotalAcrescidoItem/$vlItemMATER;
				$percSupressao = 100*$vlTotalSuprimidoItem/$vlItemMATER;
			}
			
			//ATENCAO: MARRETA: ALTERACAO FEITA EM 2025.02.06 POR CONTA DO CSUAD 30/23 DE IVAN QUE TEVE MOD VIGENCIA E ACRESCIMO AO MESMO TEMPO
			//VERIFICAR IMPACTO PARA O CALCULO DO VALOR MATER ATUALIZADO
			//varDumpAdmin($vlMATERAtualizado);
			//varDumpAdmin($vlMaterAtualizadoTela);
				
			if($vlMaterAtualizadoTela > 0){
				//$vlMATERAtualizado = $vlMaterAtualizadoTela;
			}
			$percAcrescimoItemContrato = 100*$vlTotalAcrescidoItemContrato/$vlMATERAtualizado;
			//echooAdmin("vlacrescimo $vlTotalAcrescidoItemContrato  vlmateratual $vlMATERAtualizado");
			$percSupressaoItemContrato = 100*$vlTotalSuprimidoItemContrato/$vlMATERAtualizado;
			
			//varDumpAdmin("item $vlTotalSuprimidoItemContrato ct.atualiz: $vlMATERAtualizado");
			
			//verifica se o item teve supressao 100%
			if($arrayItemExclusao != null){
				$isItemExcluido = array_key_exists($chaveitem, $arrayItemExclusao);
			}
			if($isItemExcluido){
				$percSupressao = 100;
				//verificar o que acontece quando tem reajuste, se o valor vlItemMATERTemp esta correto
				//posto que deve tambem considerar o valor reajustado para calcular o percentual do item junto ao contrato
				$percSupressaoItemContrato = 100*$vlItemMATERTemp/$vlMATERAtualizado;
				echoo("Confirmar se o percentual do item '$chaveitem' 100% alterado está correto.");
			}
				
			//varDumpAdmin($percAcrescimo);
				
			$percAcrescimo = round($percAcrescimo, 4);
			$percSupressao = round($percSupressao, 4);
			$percAcrescimoItemContrato = round($percAcrescimoItemContrato, 4);
			$percSupressaoItemContrato = round($percSupressaoItemContrato, 4);
				
			$retorno[$chaveitem]=array($percAcrescimo,$percSupressao,$percAcrescimoItemContrato,$percSupressaoItemContrato);
			//varDumpAdmin($retorno);
		}		
	}	
	
	return $retorno;
}

/**
 * 
 * @param voContratoEventoItem $voitem
 */
function consultarItemEventoAlteracaoQualitativa($voitem){
    $filtro = new filtroManterContratoEventoItem(false);
    $vocontratoevento = $voitem->vocontratoevento;
    $vocontrato = $vocontratoevento->vocontrato;
    $vocontratoeventoconsulta = new voContratoEvento();
    $vocontratoeventoconsulta->vocontrato = new vocontrato();
    
    $vocontratoeventoconsulta->vocontrato->anoContrato = $vocontrato->anoContrato;
    $vocontratoeventoconsulta->vocontrato->cdContrato = $vocontrato->cdContrato;
    $vocontratoeventoconsulta->vocontrato->tipo = $vocontrato->tipo;
    $vocontratoeventoconsulta->vocontrato->sqEspecie = null;
    
    $vocontratoeventoconsulta->tp = dominioTipoContratoEvento::$CD_TIPO_ACRESCIMO;
    $vocontratoeventoconsulta->inCaracteristicas = dominioCaracteristicasContratoEvento::$CD_QUALITATIVO;
    
    $filtro->cdItem = $voitem->cdItem;
    $filtro->sqLote = $voitem->sqLote;
    $filtro->voContratoEvento = $vocontratoeventoconsulta;
    $dbitem = new dbContratoEventoItem();
    $colecao = $dbitem->consultarTelaConsultaFiltro($filtro);
    //varDumpAdmin($colecao); 
    return $colecao;
}
/**
 * 
 * @param voContratoInfo $vocontratoinfo
 * @param string $vlMaterAtualizadoTela
 * @param boolean $trazerSomenteAssinados
 * RETORNA A DIFERENCA ENTRE O MATER O EVENTO MAIS ATUAL SOMENTE
 * @return number[]
 */
function getPercentuaisExecucaoContratoSimples($vocontratoinfo, $vlMaterAtualizadoTela, $trazerSomenteAssinados=true){
    $arraycolecao = getColecaoExecucaoItensPorContratoInfoArray($vocontratoinfo, $trazerSomenteAssinados, true);
    //echo toString($arraycolecao);
    $isContratoPorLote = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_POR_LOTE, $vocontratoinfo->inCaracteristicas);    
        
    $colecao = $arraycolecao[0];
    $colecaoItemTermo = $arraycolecao[1];
    //2026.01.21
    //um artificio que podeeria ser usado para idenfiticar a supressao total...mas por enquanto nao funciona
    $qtdMaximaEvento = $arraycolecao[2];
    
    if(!isColecaoVazia($colecao)){        
        $arrayChaveQTD = array_keys($colecao);
        $arrayEventosPorItemInicial = $colecaoItemTermo[$arrayChaveQTD[0]];        
        $qtdEventosPorItemInicial = sizeof($arrayEventosPorItemInicial);

        for ($iqtd=0; $iqtd < sizeof($colecao);$iqtd++){            
            $chaveitem = $arrayChaveQTD[$iqtd];
            //varDumpAdmin($chaveitem);
            //array de vocontratoeventoitem do item especifico
            $arrayEvolucao = $colecao[$chaveitem];
            
            $arrayEvolucaoItemTermo = $colecaoItemTermo[$chaveitem];            
            $qtdEventosPorItemAtual = sizeof($arrayEvolucao);
            
            $tam = sizeof($arrayEvolucao);
            $voitemMater = $arrayEvolucao[$tam-1];
            $voitemAtualizado = $arrayEvolucao[0];
                        
            $voitemMaterAtualizado =  clone $voitemMater;
            $voitemMaterAtualizado->setVlItemAtualizado($voitemAtualizado->vlUnitario, $voitemAtualizado->fator);
            
            $vlItemMATERTemp = $voitemMater->vlItem;            
            $vlItemMATERAtualizado = $voitemMaterAtualizado->vlItem;            
            //varDumpAdmin($vlItemMATERAtualizado);
            //varDumpAdmin("$qtdEventosPorItemAtual < $qtdEventosPorItemInicial");
            //LOGICA ERRADA: aqui diz que se o qtd de eventos de 1 item for menor que o de outro (qq q seja), sera SUPRESSAO
            //mas esquece de analisar a sequencia, pq mesmo com 1 evento a menos, esse item pode ter sido acrescido de forma qualitativa - ENTAO NAO FUNCIONA
            $isAcrescimoQualitativo = false;
            
            //varDumpAdmin($voitemMater->toString() . " $qtdEventosPorItemAtual < $qtdEventosPorItemInicial" );
            if($qtdEventosPorItemAtual < $qtdEventosPorItemInicial){
            //if($qtdEventosPorItemAtual < $qtdMaximaEvento){
                $voiteminicialtemp = $arrayEvolucao[0];                
                
                $colecaoitemqlt = consultarItemEventoAlteracaoQualitativa($voiteminicialtemp);
                $isAcrescimoQualitativo = !isColecaoVazia($colecaoitemqlt);
                //varDumpAdmin($chaveitem);
                //$voiteminicialtemp = new voContratoEventoItem();
                $arrayTermoEventoExclusao = array_diff($arrayEventosPorItemInicial,$arrayEvolucaoItemTermo);
                if(!$isAcrescimoQualitativo){
                    $arrayItemExclusao[$chaveitem] = $arrayTermoEventoExclusao;
                }else{
                    $arrayItemAcrescidoQLT[] = $chaveitem;
                }
                //varDumpAdmin($arrayTermoEventoExclusao);
            }
            
            //se for acrescimo qlt, o item nao esta originalmente no MATER
            if(!$isAcrescimoQualitativo){
                $vlMATERAtualizado += $vlItemMATERAtualizado;
            }            
            
            //ALTERACAO 12/11/2025 posto que os itens seguintes deixavam de ser validados
            //ainda q tivesse sido suprimidos, pq $qtdEventosPorItemInicial era atualizado
            //creio que se a colecao acima for ordenada por lote, a alteracao de comentar as 2 linhas abaixo esta correta
            //$qtdEventosPorItemInicial = $qtdEventosPorItemAtual;
            //$arrayEventosPorItemInicial = $arrayEvolucaoItemTermo;
        }
        
        //varDumpAdmin($arrayItemExclusao);
                 
        $chaveitemAtual = 0;
        //varDumpAdmin($colecao);
        foreach ($colecao as $chaveitem => $arrayEvolucao){            
            $vlTotalAcrescidoItem = 0;
            $vlTotalSuprimidoItem = 0;
            $vlTotalSuprimidoItemContrato = 0;
            $vlTotalAcrescidoItemContrato = 0;
            
            $tam = sizeof($arrayEvolucao);

            $voitemMater = $arrayEvolucao[$tam-1];
            $voitemATUALIZADO = $arrayEvolucao[0];
            //$voitemATUALIZADO = new voContratoEventoItem();
            $sqLoteAtual = $voitemATUALIZADO->sqLote;
            //varDumpAdmin($sqLoteAtual);
            //registra quantos lotes tem o MATER
            if($colecaoSqLote == null || !in_array($sqLoteAtual, $colecaoSqLote)){
                $colecaoSqLote[] = $sqLoteAtual;
            }            
                                                
            $vlItemMATERTemp = $voitemMater->vlItem;             
            $vlItemATUALTemp = $voitemATUALIZADO->vlItem;
            //$vlItemATUALTemp = clone $vlItemATUALTemp;
            $vlUnitAtual = $voitemATUALIZADO->vlUnitario;
            
            //$voitemMaterAtualizado = new voContratoEventoItem();
            //PEGA O VALOR DO ITEM MATER ATUALIZADO
            $vlItemMATERAtualizado = $voitemMater->getVlItemOpcional($vlUnitAtual);
                        
            $QTDRelativaItemMATERTemp = $voitemMater->getQTDRelativaPercentual();      
            $QTDRelativaItemATUALTemp = $voitemATUALIZADO->getQTDRelativaPercentual();
            //verifica se o item teve acrescimo qualitativo            
            $isAcresciomQLTItem = false;
            //verifica se o item teve supressao 100%
            $isSupressaoTotal = false;
            if($arrayItemExclusao != null){
                //como a estrutura traz o valor mater atualizado e o valor ATUAL, presume o tamanho do array como 2
                //se o tamanho do array for menor que 2, quer dizer que o item do mater nao encontra-se mais ou que teve um acrescimo qualitativo                
                $isSupressaoTotal = array_key_exists($chaveitem, $arrayItemExclusao);
                if($isSupressaoTotal){
                    $QTDRelativaItemATUALTemp = 0;
                    //$vlItemATUALTemp = 0;
                }
            }

            if($arrayItemAcrescidoQLT != null){
                $isAcresciomQLTItem = in_array($chaveitem, $arrayItemAcrescidoQLT);
                if($isAcresciomQLTItem){
                    $QTDRelativaItemMATERTemp = 0;
                }
            }
                        
            $tpEvento = $voitemATUALIZADO->vocontratoevento->tp;
            $qtdDiferenca = subtrair($QTDRelativaItemATUALTemp,$QTDRelativaItemMATERTemp);
            /*varDumpAdmin("$QTDRelativaItemATUALTemp / $QTDRelativaItemMATERTemp");
            varDumpAdmin($qtdDiferenca);*/
                        
            $isAcrescimo = $qtdDiferenca > 0;
            $isSupressao = $qtdDiferenca < 0;
            $isNeutro = !$isAcrescimo && !$isSupressao;
            $qtdDiferenca = abs($qtdDiferenca);
            //$vlDiferenca = $voitemMater->getVlItemOpcional(null, $qtdDiferenca);
            
            $vlDiferencaCalculado = $qtdDiferenca * $voitemATUALIZADO->fator * $vlUnitAtual;
            //varDumpAdmin("$chaveitem $qtdDiferenca");
            if($isAcrescimo){                                            
                $vlTotalAcrescidoItem = $qtdDiferenca;
                $vlDiferenca = $vlTotalAcrescidoItemContrato = $vlDiferencaCalculado;
                //para ajudar na diferenciacao entre acrescimo e reajuste referente ao lote
            }elseif($isSupressao){
                $vlTotalSuprimidoItem = $qtdDiferenca;
                $vlDiferenca = $vlTotalSuprimidoItemContrato = $vlDiferencaCalculado;                                
            }
                        
            if(floatval($QTDRelativaItemMATERTemp) != 0){
                $percAcrescimo = 100*$vlTotalAcrescidoItem/$QTDRelativaItemMATERTemp;                
                $percSupressao = 100*$vlTotalSuprimidoItem/$QTDRelativaItemMATERTemp;
            }            
                        
            $percAcrescimoItemContrato = 100*$vlTotalAcrescidoItemContrato/$vlMATERAtualizado;
            $percSupressaoItemContrato = 100*$vlTotalSuprimidoItemContrato/$vlMATERAtualizado;
                        
            if($isSupressaoTotal){
                $percSupressao = 100;
                //verificar o que acontece quando tem reajuste, se o valor vlItemMATERTemp esta correto
                //posto que deve tambem considerar o valor reajustado para calcular o percentual do item junto ao contrato
                $percSupressaoItemContrato = 100*$QTDRelativaItemMATERTemp/$vlMATERAtualizado;
                echoo("Confirmar se o percentual do item '$chaveitem' 100% alterado está correto.");
            }

            $percAcrescimo = round($percAcrescimo, 4);
            $percSupressao = round($percSupressao, 4);
            $percAcrescimoItemContrato = round($percAcrescimoItemContrato, 4);
            $percSupressaoItemContrato = round($percSupressaoItemContrato, 4);
            //varDumpAdmin($percSupressaoItemContrato);
            
            //varDumpAdmin($percAcrescimo);
            $retorno[$chaveitem]=array($percAcrescimo,$percSupressao,$percAcrescimoItemContrato,$percSupressaoItemContrato);
                        
            //$voitemMater = new voContratoEventoItem();
            //PARA CALCULAR O VALOR DO LOTE
            $sqloteItemMATER = $voitemMater->sqLote;            
            //SOMA O VALOR POR LOTE PARA UM ITEM APENAS,posto que os dados dos itens sao duplicados
            //se forem iguais, eh pq ja somou
            $issomarlote = $chaveitemAtual != $chaveitem;
            if($issomarlote){
                //PARA CALCULAR O VALOR DO LOTE, por isso nao se usa aqui o qtdreferencial
                if(!$isAcresciomQLTItem){
                    //se o item foi acrescido qualitativo, nao vai compor o MATER
                    $arrayLoteMater = acumularSomaPorLote($sqloteItemMATER, $vlItemMATERAtualizado, $arrayLoteMater);
                }  
                if(!$isSupressaoTotal){
                    //se o item foi totalmente suprimido, nao vai compor o ATUAL
                    $arrayLoteAtual = acumularSomaPorLote($sqloteItemMATER, $vlItemATUALTemp, $arrayLoteAtual);
                }                                
                $chaveitemAtual = $chaveitem;
            }
        }  
        
        foreach ($colecaoSqLote as $itemSqLote){
            $isLoteSupressaoTotal = isColecaoVazia($arrayLoteAtual) || !array_key_exists($itemSqLote, $arrayLoteAtual);
            //varDumpAdmin($itemSqLote);
            //varDumpAdmin($isLoteSupressaoTotal);
            
            //GUARDA OS VALORES DO LOTES
            //transforma o array do lote atual para incluir o percentual alterado
            if($isLoteSupressaoTotal){
                $vlAtual = 0; //pq foi suprimido
            }else{      
                $vlAtual = $arrayLoteAtual[$itemSqLote];
            }
            
            $vlAtual = $arrayLoteAtual[$itemSqLote];
            $vlMater =  $arrayLoteMater[$itemSqLote];
            $dif = $vlAtual - $vlMater;
            $percent = $dif/$vlMATERAtualizado;
            $percent = round($percent, 4);
            //varDumpAdmin($dif ."/". $vlMATERAtualizado);
            $arrayLoteAtual[$itemSqLote] = array($vlAtual, $percent);            
        }    
        
        $retorno[voContratoEventoItem::$nmAtrSqLote]=array($arrayLoteMater, $arrayLoteAtual);        
    } 
    
    //varDumpAdmin($retorno);
    return $retorno;
}

/**
 * retorna a colecao dos itens considerando a evolucao que sofreram durante a execucao  
 * no formato chave => arrayevolucao, onde chave eh o itemxlote
 * ATENCAO: a ordem dos eventos se refere a data de assinatura, por isso o ultimo evento possui o valor ATUALIZADO
 * @param string $vocontratoinfo
 * @throws excecaoAtributoInvalido
 * @return string
 */
function getColecaoExecucaoItensPorContratoInfoArray($vocontratoinfo, $trazerassinados=true, $trazerApenasMaterE_Atual=true){
	//$vocontratoinfo = new voContratoInfo();
	//var_dump($vocontratoinfo);
	$vocontratoevento = new voContratoEvento();
	$vocontratoevento->vocontrato = new vocontrato();
	//$vocontratoeventoitem = new voContratoEventoItem();
	$vocontratoevento->vocontrato->anoContrato = $vocontratoinfo->anoContrato;
	$vocontratoevento->vocontrato->cdContrato = $vocontratoinfo->cdContrato;
	$vocontratoevento->vocontrato->tipo = $vocontratoinfo->tipo;
	$vocontratoevento->vocontrato->cdEspecie = null;
	$vocontratoevento->vocontrato->sqEspecie = null;

	$vocontrato = $vocontratoevento->vocontrato;
	if(!isContratoValido($vocontrato)){
		throw new excecaoAtributoInvalido("Consulta de itens inválida: verifique o contrato.");
	}

	$db = new dbContratoEventoItem();
	$filtro = new filtroManterContratoEventoItem(false);
	$filtro->voContratoEvento = $vocontratoevento;
	$filtro->trazerApenasMaterE_Atual = $trazerApenasMaterE_Atual;
	$filtro->isTrazerSomenteAssinados = $trazerassinados;
	if($trazerassinados){
		$filtro->dtAssinaturaTermo = constantes::$CD_OPCAO_TEM;
	}
	
	$nmtabItem = voContratoEventoItem::getNmTabela();
	$orderbyAssinatura = "";
	if($trazerassinados){
	    $orderbyAssinatura = vocontrato::$nmAtrDtAssinaturaContrato . " DESC,";
	}

	$filtro->cdAtrOrdenacao = "$nmtabItem.".voContratoEventoItem::$nmAtrSqLote . " ASC," 
					. voContratoEventoItem::$nmAtrCdItem . " ASC," 					
                    . $orderbyAssinatura
					. "$nmtabItem.".voContratoEvento::$nmAtrSq . " DESC";					

	//REMOVER
	//$filtro->voContratoEvento->tp = array(dominioTipoContratoEvento::$CD_TIPO_MATER, dominioTipoContratoEvento::$CD_TIPO_SUPRESSAO);
	//$filtro->setInFecharConexao(true);
	$colecao = $db->consultarTelaConsultaFiltro($filtro);
	
	//varDumpAdmin($colecao);
	//ordena os itensXlote inserindo no array cada alteracao sofrida
	$qtMaximaEvento = 0;
	if(!isColecaoVazia($colecao)){
		$registro = $colecao[0];
		$voitem = voContratoEventoItem::getVODeRegistroBanco($registro, false);
		$chavePrincipal = getChaveVOPorArrayAtributos($voitem, voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
	
		$arraytemp = array();
		$arraytempItemTermo = array();
		//throw new excecaoAlteracaoEspecificaInvalida("PAAAAAAAARE " . sizeof($colecao));
		foreach ($colecao as $registro){
						
			$voitem = voContratoEventoItem::getVODeRegistroBanco($registro, false);
			$chaveAtual = getChaveVOPorArrayAtributos($voitem, voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
				
			if($chaveAtual == $chavePrincipal){
				//echoo("aqui1");
				$arraytemp[] = $voitem;
				//$voitem = new voContratoEventoItem();
				$arraytempItemTermo[] = $voitem->vocontratoevento->getValorChavePrimaria();
			}else{				
				//echoo("aqui2");
				//inclui os dados do registro e passa pro seguinte
				$retorno[$chavePrincipal] = $arraytemp;
				$retornoItemTermo[$chavePrincipal] = $arraytempItemTermo;
				$chavePrincipal = $chaveAtual;
				//o novo item ja pertence ao novo array
				$arraytemp = array();
				$arraytempItemTermo = array();
				$arraytemp[] = $voitem;
				$arraytempItemTermo[] = $voitem->vocontratoevento->getValorChavePrimaria();
			}
						
		}

		$qtEventoAtual = sizeof($arraytemp);
		if($qtMaximaEvento < $qtEventoAtual){
		    $qtMaximaEvento = $qtEventoAtual;
		}
		$retorno[$chavePrincipal] = $arraytemp;
		$retornoItemTermo[$chavePrincipal] = $arraytempItemTermo;
	}
	
	return array($retorno, $retornoItemTermo, $qtMaximaEvento);
}

function getContratoInfoItensAtual($vocontratoinfo, $trazerSomenteAssinados=true, $trazerApenasMaterE_Atual =true){
	//$vocontratoinfo = new voContratoInfo();
	//var_dump($vocontratoinfo);	
	$vocontratoevento = new voContratoEvento();
	$vocontratoevento->vocontrato = new vocontrato();
	//$vocontratoeventoitem = new voContratoEventoItem();
	$vocontratoevento->vocontrato->anoContrato = $vocontratoinfo->anoContrato;
	$vocontratoevento->vocontrato->cdContrato = $vocontratoinfo->cdContrato;
	$vocontratoevento->vocontrato->tipo = $vocontratoinfo->tipo;
	$vocontratoevento->vocontrato->cdEspecie = null;
	$vocontratoevento->vocontrato->sqEspecie = null;
	
	$vocontrato = $vocontratoevento->vocontrato;
	if(!isContratoValido($vocontrato)){
		throw new excecaoAtributoInvalido("Consulta de itens inválida: verifique o contrato.");
	}
	
	$db = new dbContratoEventoItem();	
	$filtro = new filtroManterContratoEventoItem(false);	
	$filtro->voContratoEvento = $vocontratoevento;	
	//REMOVER
	//$filtro->voContratoEvento->tp = array(dominioTipoContratoEvento::$CD_TIPO_MATER, dominioTipoContratoEvento::$CD_TIPO_SUPRESSAO);	

	$filtro->cdAtrOrdenacao = filtroManterContratoEventoItem::$nmTabelaContratoAtual.".".vocontrato::$nmAtrDtAssinaturaContrato . " DESC," 
	. filtroManterContratoEventoItem::$nmTabContratoEventoAtual .".".voContratoEvento::$nmAtrDtReferencia . " DESC,"					
	. filtroManterContratoEventoItem::$nmTabContratoEventoAtual .".".voContratoEvento::$nmAtrSq . " DESC,"
	. filtroManterContratoEventoItem::$nmColDhUltAlteracaoContratoEvento . " DESC";
	
	$filtro->isContratoEventoAtual = true;
	$filtro->trazerApenasMaterE_Atual = $trazerApenasMaterE_Atual;
	$filtro->isTrazerSomenteAssinados = $trazerSomenteAssinados; 
	//$filtro->inDesativado = constantes::$CD_NAO;
	$colecao = $db->consultarTelaConsultaFiltro($filtro);
	//varDumpAdmin($colecao);
	
	return $colecao;
}

/**
 * retorna colecao de itens importados com o novo contrato evento selecionado para incluir/alterar
 **/
function getColecaoItensContratoDeUmaString($vocontratoevento, $chavesItensImportados){
	$arrayChavesItens = explode(constantes::$CD_CAMPO_SEPARADOR_CHAVES, $chavesItensImportados);
	
	foreach ($arrayChavesItens as $strChave){
		$vocontratoeventoitem = new voContratoEventoItem();
		$vocontratoeventoitem->getChavePrimariaVOExplodeParam($strChave);
		
		$arrayCdItens[] = array($vocontratoeventoitem->cdItem, $vocontratoeventoitem->sqLote);		
	}
	
	$vocontratoeventoImportado = $vocontratoeventoitem->vocontratoevento;	
	$dbitem = new dbContratoEventoItem();
	$filtroItens = new filtroManterContratoEventoItem(false);
	$filtroItens->voContratoEvento = $vocontratoeventoImportado;
	$filtroItens->colecaoCdItens = $arrayCdItens;	
	$colecaoItens = $dbitem->consultarTelaConsultaFiltro($filtroItens);
	if(isColecaoVazia($colecaoItens)){
		throw new excecaoAtributoInvalido("Colecao de itens importados não pode ser vazia.");
	}
	
	$vlTotal = 0;
	//var_dump($colecaoItens);
	//cria os itens importados para o evento alterado
	foreach ($colecaoItens as $registro){
		//$vocontratoeventoitem = new voContratoEventoItem();
		$vocontratoeventoitem = getVODeRegistroBanco($registro, new voContratoEventoItem());
		$vocontratoeventoitem->vocontratoevento = $vocontratoevento;
		$vlTotal = $vlTotal + $vocontratoeventoitem->vlItem;
		//echoo("valor total $vlTotal e item : " . $vocontratoeventoitem->vlItem);
		$retorno[] = $vocontratoeventoitem;		
	}
	
	return array($retorno,$vlTotal);
}

/**
 * funcao traz os itens do mater e os itens com valores atuais
 * @param string $vocontratoMATER
 * @return string[]
 */
function getArrayColecaoContratoExecucaoItens($vocontratoMATER, $comValoresUnitariosAtualizados=false, $trazerSomenteAssinados=true, $arrayOpcional=null){
    $vocontratoMater = clone $vocontratoMATER;
    $vocontratoInfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vocontratoMater);
    
    //echooAdmin("IMPRIMINDO CONSULTA PARA MONITORAR");
    $colecaoItensAtual = getContratoInfoItensAtual($vocontratoInfo, $trazerSomenteAssinados, true);
    if(!isColecaoVazia($colecaoItensAtual)){
        $registro0 = $colecaoItensAtual[0];
        $vocontratoInfo = new voContratoInfo();
        $vocontratoInfo->getDadosBanco($registro0);
        $indicereajuste = $vocontratoInfo->indiceReajuste;
    }
    
    if($arrayOpcional != null){
        $vlPercReajusteInformado=$arrayOpcional[0];
        $dtPeriodo1=$arrayOpcional[1];
        $dtPeriodo2=$arrayOpcional[2];
        $isPeriodoValido = isAtributoValido($dtPeriodo1) && isAtributoValido($dtPeriodo2);
        if($isPeriodoValido){
            $periodo_inicio = converterDataFormato($dtPeriodo1, "m/Y");
            $periodo_fim = converterDataFormato($dtPeriodo2, "m/Y"); 
            //varDumpAdmin($indicereajuste);
            $vlPercReajustePeriodo = obterIndiceBCB($periodo_inicio, $periodo_fim, $indicereajuste);
        }
        
        $vlPercReajusteAplicado = $vlPercReajusteInformado;
        if(isAtributoValido($vlPercReajustePeriodo)){
            $vlPercReajusteAplicado = $vlPercReajustePeriodo;
        }
    }
    
    $temIndiceOpcionalReajuste = isAtributoValido($vlPercReajusteAplicado);
     
	$colecaoItensAtual = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoItensAtual, new voContratoEventoItem(), 
			voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
	//var_dump($colecaoItensAtual);
	$vocontratoeventoitematual = getItemPrimeiroColecaoChaveada($colecaoItensAtual);	
	
	if($comValoresUnitariosAtualizados && isAtributoValido($vocontratoeventoitematual)){
		//$vocontratoeventoitematual = new voContratoEventoItem();
		$vocontratoeventoAtual = $vocontratoeventoitematual->vocontratoevento;
	}

	$colecaoREGISTROItensMater = getColecaoContratoItens($vocontratoMater,$vocontratoeventoAtual);		
	if(isColecaoVazia($colecaoREGISTROItensMater)){
		$message = "Não há itens cadastrados para o contrato MATER. Regularize-os, inclusive os ".voContratoEvento::getTituloJSP()."´s seguintes, se necessário, e tente novamente.";
		throw new excecaoGenerica($message);
	}	
	
	//$vocontratoeventoitematual = new voContratoEventoItem();
	//varDumpAdmin($vocontratoeventoitematual);
	$iscontratoAtualMater = $vocontratoeventoitematual == NULL 
		|| $vocontratoeventoitematual->vocontratoevento->vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	if($iscontratoAtualMater && !$temIndiceOpcionalReajuste){
		//pq se for MAter, a colecao ja está em $colecaoREGISTROItensMater
		/*$colecaoItensAtual = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoREGISTROItensMater, new voContratoEventoItem(),
				voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());*/		
		$colecaoItensAtual = null;		
	}else{
		$vlEventoMaterAtualizado = 0;		
		//varDumpAdmin($colecaoREGISTROItensMater);
		for($j=0;$j<sizeof($colecaoREGISTROItensMater);$j++){
			$registro = $colecaoREGISTROItensMater[$j];
			$voContratoEventoItem = voContratoEventoItem::getVODeRegistroBanco($registro);
			$chaveItem = $voContratoEventoItem->getValorChaveItemIsolado();
			$voItemVlUnitAtual = $colecaoItensAtual[$chaveItem];
			
			//$voItemVlUnitAtual = new voContratoEventoItem();
			if($voItemVlUnitAtual != null && $temIndiceOpcionalReajuste){
			    $voItemVlUnitAtual->atualizarItemPercentual($vlPercReajusteAplicado);
			    //varDumpAdmin($voItemVlUnitAtual->vlUnitario);
			}
			
			//varDumpAdmin($vocontratoeventoitematualizado);
			//$voContratoEventoItem = new voContratoEventoItem();
			$vlUnitarioTemp = $voContratoEventoItem->vlUnitario;
			$fator = $voContratoEventoItem->fator;
			//varDumpAdmin($voItemVlUnitAtual);
			$isatualizarItemMAter = $voItemVlUnitAtual != null;
			if($isatualizarItemMAter){
				$vlUnitarioTemp = $voItemVlUnitAtual->vlUnitario;
				$fator = $voItemVlUnitAtual->fator;			
			}
			$vlASomar = $voContratoEventoItem->qtd*$fator*$vlUnitarioTemp;			
			
			if($isatualizarItemMAter){
				$registro[voContratoEventoItem::$nmAtrVlUnitario] = $vlUnitarioTemp;
				$registro[voContratoEventoItem::$nmAtrFator] = $fator;
				$registro[voContratoEventoItem::$nmAtrVlItem] = $vlASomar;				
				$colecaoREGISTROItensMater[$j] = $registro;
			}	
			
			$vlEventoMaterAtualizado += $vlASomar;			
			//echo $vlEventoMaterAtualizado;
		}
	}
	
	$textoIndiceSimulacao .= getTxObservacaoIndiceReajuste($indicereajuste, $periodo_inicio, $periodo_fim, $vlPercReajusteInformado);
	//varDumpAdmin($colecaoREGISTROItensMater);
	return array($colecaoREGISTROItensMater, $colecaoItensAtual,$vlEventoMaterAtualizado, array($vlPercReajusteAplicado, $textoIndiceSimulacao));
}

function getPercentualAcrescimoLegal($vocontratoinfo){
	$vocontratotemp = new voContratoInfo();	
	//$vocontratoinfo = new voContratoInfo();
	$vocontratotemp->anoContrato = $vocontratoinfo->anoContrato;
	$vocontratotemp->cdContrato = $vocontratoinfo->cdContrato;
	$vocontratotemp->tipo = $vocontratoinfo->tipo;
	
	//if(!isAtributoValido($vocontratoinfo->cdClassificacao)){
		$dbcontratoinfo = new dbContratoInfo();
		$vocontratotemp = $dbcontratoinfo->consultarPorChaveVO($vocontratoinfo);		
	//}
	//echoo("classificacao " . $vocontratoinfo->cdClassificacao);
	
	$classifi = $vocontratotemp->cdClassificacao;
	$isObra = $classifi == dominioClassificacaoContrato::$CD_SERV_REFORMA_EDIFICIO;
	if(!$isObra){
		$retorno = normativos::$LIMITE_ACRESCIMO;
	}else{
		$retorno = normativos::$LIMITE_ACRESCIMO_REFORMA;
	}
	
	return $retorno;
}

function getFiltroContratoEventoUltimaProrrogacao($votermo, $dtVigenciaHTML=null, $excluirTermoDaConsulta=true, $inTrazerUltimoSeVigenciaEncerrada=false, $inTrazerSomenteAssinados=false){
	/*varDumpAdmin($votermo->getValorChaveHTML());
	varDumpAdmin($dtVigenciaHTML);
	varDumpAdmin($excluirTermoDaConsulta);*/
	
	$filtro = new filtroManterContrato(false);
	//so exclui do retorno o contrato a consultar, se for um termo especifico (posto que o termo especifico n deve constar no retorno)
	//caso contrario, se for contrato generico, deve retornar exatamente a ultima prorrogacao
	$incarac = $votermo->inCaracteristicas;
	if(!isAtributoValido($incarac)){
		$votermo = (new dbcontrato())->consultarPorChaveVO($votermo);
		$incarac = $votermo->inCaracteristicas;
		//throw new excecaoAtributoObrigatorio("Indique as características do termo.");
	}
	$isMater = $votermo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$isProrrog = dominioCaracteristicasContrato::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO, $incarac, true);
	//echoo(" PRORROG $isProrrog $incarac ");
	//varDumpAdmin($votermo);
	//se for prorrogacao, considera que a ultima prorrogacao nao envolve a que se deseja consultar, dai a exclusao do termo
	// caso o $excluirTermoDaConsulta seja false, ele forca o retorno incluindo o termo consultado
	if((($votermo->cdEspecie != null && !$isMater) || $isProrrog) && $excluirTermoDaConsulta){
		//varDumpAdmin($votermo);
		$filtro->voContratoExcludente = $votermo;
	}
		
	$vocontrato = clone $votermo;
	$vocontrato->cdEspecie = null;
	$vocontrato->sqEspecie = null;

	//$vocontrato = new vocontrato();
	$filtro->anoContrato = $vocontrato->anoContrato;
	$filtro->cdContrato = $vocontrato->cdContrato;
	$filtro->tipo = $vocontrato->tipo;
	
	if($inTrazerSomenteAssinados){
		$filtro->inAssinado = "S";
	}
	
	$filtro->inCaracteristicas = array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia());
	$filtro->InOR_AND_InCaracteristicas = "OR";
	
	//OP NAO EH considerada prorrogacao para fins de determinacao do ultimo periodo prorrogado
	$filtro->cdEspecieExcepto = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO;
	
	$filtro->inTrazerUltimaProrrogVigenteOpcional = $inTrazerUltimoSeVigenciaEncerrada;
	
	if($dtVigenciaHTML != null){
		$filtro->dtVigencia = $dtVigenciaHTML;
	}
	//echo "<br>teste2<br>";

	//se a assinatura for nula, considera a data de hoje para o mais atual
	$arrayAtributos[] = vocontrato::$nmAtrDtAssinaturaContrato;
	$arrayAtributos[] = "DATE(NOW())";
	$nmatribordenacao = getSQLCOALESCE($arrayAtributos);
	$filtro->cdAtrOrdenacao .=  "$nmatribordenacao DESC";
	
	//seta para false porque ha uma operacao na identificacao do atributo ordenacao
	$filtro->setInformataCampoOrdenacao(false);
	//$filtro->cdAtrOrdenacao .= voContratoModificacao::$nmAtrSqEspecieContrato . " DESC";

	//varDumpAdmin($filtro);
	return $filtro;
}

function getNumMesesUltimaProrrogContratoEventoArray(
		$votermo
		, $dtVigenciaHTML=null
		, $excluirTermoDaConsulta=true
		, $levantarExcecao = false
		, $voContratoInfoPK = null
		, $inTrazerUltimoSeVigenciaEncerrada=false
		,$comMsgOrientacao=true
		, $inTrazerSomenteAssinados=false): array{
	//echooAdmin($votermo->toString());
	$consultarContratoInfo = $voContratoInfoPK == null || !isAtributoValido($voContratoInfoPK->inEscopo);
	
	if($consultarContratoInfo){
		$voContratoInfoPK = voContratoInfo::getVOContratoInfoDeUmVoContrato($votermo);		
		$colecao = $voContratoInfoPK->dbprocesso->consultarPorChaveTela($voContratoInfoPK, false);				
		$voContratoInfoPK->getDadosBanco($colecao);
	}	
	$inEscopo = $voContratoInfoPK->inEscopo;
	
	if(!isAtributoValido($inEscopo)){
		throw new excecaoGenerica("Necessário incluir a informação 'Por Escopo' do termo na função '".voContratoInfo::getTituloJSP()."'.");
	}
	
	$isEscopo = $inEscopo == "S";	
	//$excluirTermoDaConsulta = $excluirTermoDaConsulta && !($isEscopo && $isProrrog);
	//echooAdmin("teste " .$excluirTermoDaConsulta);
	$filtro = getFiltroContratoEventoUltimaProrrogacao($votermo, $dtVigenciaHTML, $excluirTermoDaConsulta, $inTrazerUltimoSeVigenciaEncerrada, $inTrazerSomenteAssinados);	
	
	$dbContratoMod = new dbcontrato();	
	//dbcontrato::$FLAG_PRINTAR_SQL = true;
	$colecao = $dbContratoMod->consultarTelaConsulta(array($filtro));
	dbcontrato::$FLAG_PRINTAR_SQL = false;	
	
	$retorno = 0;
	if(isColecaoVazia($colecao) || $isEscopo){
		//$retorno = vocontrato::$NUM_PRAZO_PADRAO;
		
		$colecaomater = getContratoMater($votermo);
		$registroretorno = $colecaomater[0];		 
		//$vocontrato = getContratoMaterVO($votermo);
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registroretorno);
		
		//echo $vocontrato->toString();
		//$vocontrato = new vocontrato();
		$dtinicialMater = $vocontrato->dtVigenciaInicialSQL;
		$retorno = getQtdMesesEntreDatas($dtinicialMater , $vocontrato->dtVigenciaFinalSQL, false, $levantarExcecao, 0, $comMsgOrientacao);
		//varDumpAdmin("entroumater");
	}
	
	//varDumpAdmin($colecao);
	if(!isColecaoVazia($colecao)){
		//varDumpAdmin("entrouADITIVO");
		$registro = $colecao[0]; 
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registro);
		
		if($isEscopo){
			//CORRIGIU METODO EM 02.08.2023
			//pega desde o MATEr ate o fim de vigencia ult prorrog considerada
			$retorno = getQtdMesesEntreDatas($dtinicialMater, $vocontrato->dtVigenciaFinalSQL, false, $levantarExcecao,0, $comMsgOrientacao);				
		}else{
			//varDumpAdmin($vocontrato);
			$retorno = getQtdMesesEntreDatas($vocontrato->dtVigenciaInicialSQL, $vocontrato->dtVigenciaFinalSQL, false, $levantarExcecao,0, $comMsgOrientacao);
		}
		
		//somente se nao foi setado anteriormente
		if($registroretorno == null){
			$registroretorno = $registro;
		}
	}	
	//varDumpAdmin($vocontrato);
	//varDumpAdmin(vocontrato::getVODeRegistroBanco($registroretorno));
	return array($retorno, $vocontrato, $registroretorno);
}

function getNumMesesUltimaProrrogContratoEvento($votermo, $dtVigenciaHTML=null, $inTrazerUltimaProrrogSeVigenciaEncerrada=false){ 
	return getNumMesesUltimaProrrogContratoEventoArray($votermo, $dtVigenciaHTML, true, false, null, $inTrazerUltimaProrrogSeVigenciaEncerrada)[0];	
}

function isProrrogacaoValida($termo, $vocontratoinfo=null, $levantarExcecao=true){
	//$termo = new vocontrato();
	if($vocontratoinfo == null){
		$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($termo);
		$dbcontratoinfo = new dbContratoInfo();
		$vocontratoinfo = $dbcontratoinfo->consultarPorChaveVO($vocontratoinfo);
	}
	
	$isEscopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
	$isAlteracaoVigencia = $termo->temAtributo(dominioCaracteristicasContrato::$CD_TIPO_ALTERACAO_VIGENCIA);
	$isProrrog = $termo->temAtributo(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO);
	$isNaoValidaData = $termo->temAtributo(dominioCaracteristicasContrato::$CD_NAO_VALIDA_DATA);
	$qtdMeses = getQtdMesesEntreDatas($termo->dtVigenciaInicial, $termo->dtVigenciaFinal);
	$qtdMesesUltProrrog = getNumMesesUltimaProrrogContratoEvento($termo, $termo->dtAssinatura);	
	
	$arrayprorrog =  getNumMesesUltimaProrrogContratoEventoArray($termo, $termo->dtAssinatura, true, false, null, false);
	$qtdMesesUltProrrog = $arrayprorrog[0];
	$votermobase = $arrayprorrog[1];
	
	//$votermobase = new vocontrato()
	$dstermo = $votermobase->getMensagemInfoRegistroTelaSucesso();
	
	$retorno = !$isNaoValidaData && !$isEscopo && !$isAlteracaoVigencia && $isProrrog && ($qtdMeses != $qtdMesesUltProrrog);
	if($retorno){
		if($levantarExcecao){
			//$termo = new vocontrato();
			$msgAlternativa = "Verifique se se trata de Contrato por escopo OU "
				.getTextoHTMLDestacado("Modificação FORMAL de vigência", "white").", OU se há algum RERRA alterando a condição contratual: " . $termo->getMensagemRetornoTelaSucesso();					
			throw new excecaoAtributoInvalido("O prazo de prorrogação não está de acordo com o termo anterior '$dstermo' (Prazo informado: $qtdMeses meses|Prazo esperado: $qtdMesesUltProrrog meses).<br>$msgAlternativa");
		}
	}	
	
	return !$retorno;
}

function getFiltroContratoModUltimaProrrogacao($votermo, $dtVigencia=null, $considerarOP=true){
	//echo $votermo->getValorChaveHTML();
	$filtro = new filtroManterContratoModificacao(false);
	//$filtro->cdEspecieExcludente = $votermo->cdEspecie;
	//$filtro->sqEspecieExcludente = $votermo->sqEspecie;
	//so exclue do retorno o contrato a consultar, se for um termo especifico (posto que o termo especifico n deve constar no retorno)
	//caso contrario, se for contrato generico, deve retornar exatamente a ultima prorrogacao
	if($votermo->cdEspecie != null){
		$filtro->voContratoExcludente = $votermo;
	}
	$vocontrato = clone $votermo;
	$vocontrato->cdEspecie = null;
	$vocontrato->sqEspecie = null;

	$filtro->vocontrato = $vocontrato;
	$filtro->tipo = dominioTpContratoModificacao::$CD_TIPO_PRORROGACAO;
	//OP nao altera o ultimo prazo prorrogado
	if(!$considerarOP){
		$filtro->cdEspecieExcludente = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO;
	}

	//$votermo = new vocontrato();
	$isTermoAlteraVigencia = dominioEspeciesContrato::existeItemColecaoUnidimensional($votermo->cdEspecie, dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigencia());
	//echo "<br>aqui!".$votermo->cdEspecie."$isTermoAlteraVigencia<br>";
	if(!$isTermoAlteraVigencia){
		$filtro->sqEspecieMaximoNaoIncluso = $votermo->sqEspecie;
		//echo "<br>teste<br>";
	}

	if($dtVigencia != null){
		$filtro->dtVigencia = $dtVigencia;
	}
	//echo "<br>teste2<br>";

	//$filtro->cdAtrOrdenacao = voContratoModificacao::$nmAtrSq;
	$filtro->cdAtrOrdenacao = voContratoModificacao::$nmAtrDtModificacao . " DESC,";
	$filtro->cdAtrOrdenacao .= voContratoModificacao::$nmAtrSqEspecieContrato . " DESC,";
	$filtro->cdAtrOrdenacao .= voContratoModificacao::$nmAtrSq . " DESC";
	//$filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;

	return $filtro;
}

/**
 * calculo referencial do contrato so usara o valor unitario vezes a quantidade referencial
 * @param string $vocontratoevento
 * @throws excecaoConsultaVazia
 * @return number
 */
function getVlReferenciaReajusteContratoEvento($vocontratoeventoTemp, $arrayQtdReferencialPorItem=null){
	$vocontratoevento = clone $vocontratoeventoTemp;
	$vocontratoevento->dtReferencia = null;
	//var_dump($arrayQtdReferencialPorItem);
	
	//varDumpAdmin($vocontratoevento->vocontrato);
	$colecao = getColecaoContratoItens($vocontratoevento);
	/*if($vocontratoevento->vocontrato->cdEspecie == 'AP'){
		var_dump($arrayQtdReferencialPorItem);
	}*/
	if(isColecaoVazia($colecao)){
		throw new excecaoConsultaVazia("Consulta de itens do evento vazia.");
	}
	
	//$vocontratoevento = new voContratoEvento();
	$vocontrato = $vocontratoevento->vocontrato;	
	if($arrayQtdReferencialPorItem == null){
		$voContratoAConsultarItensMater = vocontrato::getVOContratoMater($vocontrato);
		$colecaoItensMater = getColecaoContratoItens($voContratoAConsultarItensMater);
		$arrayQtdReferencialPorItem = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoItensMater, new voContratoEventoItem(), voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());		
	}
	
	$retorno = 0;
	foreach ($colecao as $registrobanco){
		$vocontratoitem = new voContratoEventoItem();
		$vocontratoitem->getDadosBanco($registrobanco);
		
		$cdItemChave = $vocontratoitem->getValorChaveItemIsolado();
		$cdItemBase = $vocontratoitem->cdItem;
		$vlUniBase = $vocontratoitem->vlUnitario;
		//$qtd = $vocontratoitem->qtd;
		$voItemMater = $arrayQtdReferencialPorItem[$cdItemChave];
		$qtdMater = $voItemMater->qtd;
		$vlUnitMater = $voItemMater->vlUnitario;
		//para o caso de ter havido uma supressao
		if($vlUniBase == null || $vlUniBase == 0){
			$vlUniBase = $vlUniMater;
		}
		$prod = $vlUniBase*$qtdMater;
		$retorno += $prod;
		
		//para checar se itens foram suprimidos
		$arrayItensAtual[] = $cdItemChave;
		
		//echoo("$qtd VEZES $vlUniBase = $prod ");
	}
	
	//soma possiveis valores suprimidos
	foreach ($arrayQtdReferencialPorItem as $voItemMater){
		$cdItemChaveMater = $voItemMater->getValorChaveItemIsolado();
		$cdItemMater = $voItemMater->cdItem;
		//verifica se algum foi suprimido
		if(!in_array($cdItemChaveMater, $arrayItensAtual)){
			$qtdMater = $voItemMater->qtd;
			$vlUniBase = $voItemMater->vlUnitario;
			$prod = $vlUniBase*$qtdMater;
			$retorno += $prod;
		}
	}
	//echoo("TOTAL $retorno");
	return $retorno;	
}

function getHTMLTableReajusteContrato($vocontrato){
	$voAtual = $vocontrato;
	//$tituloSimulacaoConteudo .= "<FORM name='frm_simulacao'>";
	$tituloSimulacaoConteudo = "<TABLE class=filtro cellpadding=0 cellspacing=0>";
	$tituloSimulacaoConteudo .= "<TR>";
	
	$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladados' width='90%' nowrap>Termo.Reajuste</TD>"
			. "<TD class='totalizadortabeladados' width='1%' nowrap>Data</TD>"
			. "<TD class='totalizadortabeladados' width='1%' nowrap>Perc.%</TD>";
	
			$tituloSimulacaoConteudo .= "</TR>";
	
			$vocontratoeventoFiltro = new voContratoEvento();
			$arrayTipoEvento = array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario());
			$arrayTipoEvento[] = dominioTipoContratoEvento::$CD_TIPO_MATER;
			$vocontratoeventoFiltro->tp = $arrayTipoEvento;
			$voContratoAConsultarItens = clone $voAtual;
			$voContratoAConsultarItens->cdEspecie = null;
			$voContratoAConsultarItens->sqEspecie = null;
	
			$voContratoAConsultarItensMater = vocontrato::getVOContratoMater($voContratoAConsultarItens);
	
			$vocontratoeventoFiltro->vocontrato = $voContratoAConsultarItens;
			$filtroEventos = new filtroManterContratoEvento(false);
			$filtroEventos->voContratoEvento = $vocontratoeventoFiltro;
			$filtroEventos->trazerSoEventos = true;
			$ordenacao = vocontrato::getNmTabela() .".".vocontrato::$nmAtrDtAssinaturaContrato . " ASC, " . voContratoEvento::$nmAtrDtReferencia . " ASC ";
			//echo $ordenacao;
			$filtroEventos->cdAtrOrdenacao = $ordenacao;
			//$colecaoReajustes = getColecaoContratoItensFiltro($filtroItens);
			$colecaoReajustes = getColecaoContratoItensFiltro($filtroEventos);
	
			//var_dump($voContratoAConsultarItensMater);
			$colecaoItensMater = getColecaoContratoItens($voContratoAConsultarItensMater);
			$colecaoChaveItens = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoItensMater, new voContratoEventoItem(), voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
			//var_dump($colecaoReajustes);
			if(isColecaoVazia($colecaoReajustes)){
				$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap> ERRO AO CONSULTAR: NÃO EXISTE CONTRATO EVENTO </TD>\n";
				$tituloSimulacaoConteudo .= $dadosSimulacao;
			}else{
			    $tamReajuste = sizeof($colecaoReajustes);
			}
			
			if($tamReajuste == 1){
				$dadosSimulacao = "<TR>";
				$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap> SEM DADOS DE REAJUSTE </TD>\n";
				$dadosSimulacao .= "</TR>";
				$tituloSimulacaoConteudo .= $dadosSimulacao;
			}else{
				$registroReajus = $colecaoReajustes[0];
				$voEventoAtual = new voContratoEvento();
				$voEventoAtual->getDadosBanco($registroReajus);
				$vlReferencialAtual = $vlReferencialAnterior = getVlReferenciaReajusteContratoEvento($voEventoAtual, $colecaoChaveItens);
				//ignora o primeiro registro e segue
				for ($j=1;$j<$tamReajuste;$j++) {
					$registroReajus = $colecaoReajustes[$j];
					$voEventoAtual = new voContratoEvento();
					$voEventoAtual->getDadosBanco($registroReajus);
						
					$voEventoAtualItem = new voContratoEventoItem();
					$voEventoAtualItem->getDadosBanco($registroReajus);
	
					//var_dump($colecaoChaveItens);
					$vlReferencialAtual = getVlReferenciaReajusteContratoEvento($voEventoAtual, $colecaoChaveItens);
					$perc = 100*($vlReferencialAtual-$vlReferencialAnterior)/$vlReferencialAnterior;
						
					//$debug = "$vlReferencialAtual e $vlReferencialAnterior";
					$dadosSimulacao = "<TR>";
					$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>".$voEventoAtual->getMensagemRetornoTelaSucesso()."</TD>\n";
					$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>".getData($voEventoAtual->dtReferencia)."</TD>\n";
					$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>".getMoeda($perc)."%$debug</TD>\n";
					$dadosSimulacao .= "</TR>";
	
					$tituloSimulacaoConteudo .= $dadosSimulacao;
					$vlReferencialAnterior = $vlReferencialAtual;
					//echo $dadosSimulacao;
				}
			}
	
			$tituloSimulacaoConteudo .= "</TABLE>";
			return $tituloSimulacaoConteudo;	
}

function getValorReferencialContrato($vocontrato, $voContratoInfoPK = null, $vlGlobalPAraConverterEmReferencial=null){
	return getValorReferencialContratoArray($vocontrato, $voContratoInfoPK, $vlGlobalPAraConverterEmReferencial)[0];
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param voContratoInfo $voContratoInfoPK
 * @param string $vlGlobalPAraConverterEmReferencial
 * @param boolean $inTrazerUltimoSeVigenciaEncerrada
 * @param boolean $inTrazerSomenteAssinados
 * @param boolean $excluirTermoDaConsulta 
 * @return number[]
 */
function getValorReferencialContratoArray($vocontrato, $voContratoInfoPK = null, $vlGlobalPAraConverterEmReferencial=null, $inTrazerUltimoSeVigenciaEncerrada=false, $inTrazerSomenteAssinados=false, $excluirTermoDaConsulta=false){  
    $array = getNumMesesUltimaProrrogContratoEventoArray($vocontrato, $vocontrato->dtVigenciaInicial, $excluirTermoDaConsulta, true, $voContratoInfoPK, $inTrazerUltimoSeVigenciaEncerrada, true, $inTrazerSomenteAssinados);		 
	$numMeses = $array[0];
	
	$vlGlobal = $vlGlobalPAraConverterEmReferencial;
	if($vlGlobal == null){
		$vlGlobal = $vocontrato->vlGlobalSQL; 
	}
	
	//$vocontrato = new vocontrato();
	if($vlGlobal == null || $vlGlobal <= 0){
	    $inCaracInfo = $voContratoInfoPK->inCaracteristicas;
	    $isSemimpactoFinanceiro = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SEM_IMPACTO_FIN, $inCaracInfo);
	    if(!$isSemimpactoFinanceiro){
	        $msg = "Valor global do contrato inválido.<br>Verifique se tratar de contrato com característica '"					        
					        . dominioCaracteristicasContratoInfo::$DS_CONTRATO_SEM_IMPACTO_FIN
					        ."' em " 
						    . voContratoInfo::getTituloJSP();
	        throw new excecaoAtributoObrigatorio($msg, null, $vocontrato);
	    }		
	}
	//varDumpAdmin($vocontrato);
	/*$mensagem = $vocontrato->toString() . " MESES $numMeses e " . $vocontrato->vlGlobalSQL;
	$mensagem .= "NumMEses: " . $numMeses;
	
	throw new excecaoGenerica($mensagem);*/
	if(!$numMeses){
	    $numMeses=1;
	}
	return array(round($vlGlobal/$numMeses,2),$numMeses) ;
}

function existeDemandaProrrogacaoAFazer($votermo, $incluirassinados=true){
	//$votermo = new vocontrato();
	$vodemandatemp = new voDemanda();
	$vodemandatemp->tpDemandaContrato = dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO;
	$filtroDemanda = new filtroManterDemanda(false);
	$vocontratotemp = vocontrato::getVOApenasComChave($votermo);
	$vocontratotemp->cdEspecie = null;
	$vocontratotemp->sqEspecie = null;
	$filtroDemanda->vocontrato = $vocontratotemp; 
	$filtroDemanda->vodemanda = $vodemandatemp;
	$filtroDemanda->vodemanda->situacao = array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
	if(!$incluirassinados){
		$filtroDemanda->fasePlanilha = array(dominioFaseDemanda::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_NAO));
	}
	$filtroDemanda->setCdHistorico(constantes::$CD_NAO, $vodemandatemp);
	$dbdemanda = new dbDemanda();
	$colecao = $dbdemanda->consultarTelaConsulta($vodemandatemp, $filtroDemanda);
	
	$existe = !isColecaoVazia($colecao);
	if($existe){
		$vodemanda = voDemanda::getVODeRegistroBanco($colecao[0]);
	}
	
	return array($existe, $vodemanda);
}

/**
 * Calcula o valor total acumulado do contrato, considerando os valores que deveriam ter sido aplicados no periodo regular
 * Atende pedido do pessoal do controle interno sefaz
 * @param string $vocontrato
 * @return number
 */
function getValorAcumuladoPorContrato($vocontrato) {
	$voAtual = clone $vocontrato;
	
	$vocontratoeventoFiltro = new voContratoEvento ();
	$arrayTipoEvento = array_keys ( dominioTipoContratoEvento::getColecaoAlteraValorContrato () );
	$arrayTipoEvento [] = dominioTipoContratoEvento::$CD_TIPO_MATER;
	$vocontratoeventoFiltro->tp = $arrayTipoEvento;
	$voContratoAConsultarItens = clone $voAtual;
	$voContratoAConsultarItens->cdEspecie = null;
	$voContratoAConsultarItens->sqEspecie = null;
	
	$voContratoAConsultarItensMater = vocontrato::getVOContratoMater ( $voContratoAConsultarItens );
	
	$vocontratoeventoFiltro->vocontrato = $voContratoAConsultarItens;
	$filtroEventos = new filtroManterContratoEvento ( false );
	$filtroEventos->voContratoEvento = $vocontratoeventoFiltro;
	$filtroEventos->trazerSoEventos = true;
	$filtroEventos->inTermosComEfeitos = "S";
	
	$nmTabContratoEvento = voContratoEvento::getNmTabela (); 
	$ordenacao =  "$nmTabContratoEvento." . voContratoEvento::$nmAtrDtReferencia . " ASC, " 
								. "$nmTabContratoEvento." . voContratoEvento::$nmAtrSq . " ASC ";
	// echo $ordenacao;
	$filtroEventos->cdAtrOrdenacao = $ordenacao;
	// $colecaoEventosValor = getColecaoContratoItensFiltro($filtroItens);
	$colecaoEventosValor = getColecaoContratoItensFiltro ( $filtroEventos );
	
	$vlAcumulado = 0;
	$tamanho = sizeof ( $colecaoEventosValor );
	//considera que o mater sempre foi incluido em eventos
	//varDumpAdmin($colecaoEventosValor);
	if ($tamanho > 1) {		
		//PEGA O MATER
		$registroValor = $colecaoEventosValor [0];
		$voEventoAtual = new voContratoEvento ();
		$voEventoAtual->getDadosBanco ( $registroValor );	
		$vocontratoatual = new vocontrato();
		$vocontratoatual->getDadosBanco ( $registroValor );
		//$vocontratoatual = new vocontrato();
		$dtAtualInicial = getData($vocontratoatual->dtVigenciaInicialSQL);
		$dtFINAL_TOTAL = getData($registroValor[filtroManterContratoEvento::$NmColDtVigenciaFimTermoMAximo]);
		//echo $dtFINAL_TOTAL;
				
		//$vlMensalSQLAtual = $vlMensalSQL = $vocontratotemp->vlMensalSQL;
		//$vlAcumulado = $vocontratotemp->vlGlobalSQL;		
		$arrayItens = null;
		for($j = 0; $j < $tamanho; $j ++) {
			$registroValor = $colecaoEventosValor [$j];
			$voEventoAtual = new voContratoEvento ();
			$voEventoAtual->getDadosBanco ( $registroValor );
			$vocontratoatual = new vocontrato();
			$vocontratoatual->getDadosBanco ( $registroValor );
			
			//$vocontratoatual = new vocontrato();			
			$arrayRetorno = getArrayValorDiarioAcumuladoPorContrato($voEventoAtual,$arrayItens);
			$vlMensalSQLAtual = $arrayRetorno[0];
			if($vlMensalSQLAtual == 0){
				echooAdmin("ERRO VALOR ZERO " . $voEventoAtual->toString());
			}
			//echoo($voEventoAtual->getMensagemRetornoTelaSucesso() . ": VALOR MENSAL " . getMoeda($vlMensalSQLAtual));
			$arrayItens = $arrayRetorno[1];
				
			//ve se tem proximo para definir a data final a calcular
			$indiceprox = $j+1;
			$proximo = $colecaoEventosValor[$indiceprox];
			if($proximo != null){
				$voEventoProximo = voContratoEvento::getVODeRegistroBanco($proximo);
				$dtFinalContrato = getData($voEventoProximo->dtReferencia);
				//subtrai um dia, posto que a data de referencia ja inicia uma nova relacao
				//entao o periodo atual vai ate a data referencia-1
				$dtFinalContrato = somarOuSubtrairDiasNaData($dtFinalContrato, 1, "-");
			}else{
				$dtFinalContrato = $dtFINAL_TOTAL;				
			}			
			
			$dtAtualFinal = $dtFinalContrato;
			
			try{
				$vlAcumuladoAtual = getValorAcumulado($dtAtualInicial, $dtAtualFinal, $vlMensalSQLAtual, $voEventoAtual, true);
			}catch(excecaoGenerica $ex){
				echoFlag($ex->getMessage());
			}
			
			//a nova data passa a ser a antiga data final + 1, para nao considera-la novamente
			$dtAtualInicial = $dtAtualFinal;
			$dtAtualInicial = somarOuSubtrairDiasNaData($dtAtualInicial, 1);
			
			$vlAcumulado += $vlAcumuladoAtual;			
		}
	}else{
		//pega o MATER
		$dbcontrato = new dbcontrato();
		$voContratoAConsultarItensMater = $dbcontrato->consultarPorChaveVO($voContratoAConsultarItensMater); 
		$dtAtualInicial = getData($voContratoAConsultarItensMater->dtVigenciaInicialSQL);
		$dtAtualFinal = getData($voContratoAConsultarItensMater->dtVigenciaFinalSQL);		
		$vlAcumulado = $voContratoAConsultarItensMater->vlGlobalSQL;
	}
	
	return $vlAcumulado;
}

/**
 * NA MODALIDADE pro-rata, a funcao calcula a qtd de meses e pega o valor por dia, considerando a referencia financeira FIXA de 30 dias por mes
 * @param string $dtInicial
 * @param string $dtFinal
 * @param string $vlMensalSQL
 * @param string $voEventoAtual
 * @param string $isVlDiarioProRata
 * @throws excecaoAtributoObrigatorio
 * @return number
 */
function getValorAcumulado($dtInicial, $dtFinal, $vlMensalSQL, $voEventoAtual, $isVlDiarioProRata=false){
	if(!isAtributoValido($dtInicial)){
		$atributo = "Data de vigência INICIAL";
		$vl = $dtInicial;
	}
	if(!isAtributoValido($dtFinal)){
		$atributo = "Data de vigência FINAL";
		$vl = $dtFinal;
	}
	if(!isAtributoValido($vlMensalSQL) || $vlMensalSQL <= 0){
		$atributo = "Valor";
		$vl = $vlMensalSQL;
	}
	
	//$voEventoAtual = new voContratoEvento();
	if($atributo != null){
		throw new excecaoAtributoObrigatorio("$atributo do contrato inválido(a) para determinar o valor acumulado: VALOR REFERÊNCIA: '$vl' |" 
				. $voEventoAtual->getMensagemRetornoTelaSucesso());
	}
	
	if($isVlDiarioProRata){
		$qtd = getQtdDiasEntreDatasFinanceiro($dtInicial, $dtFinal); 
	}else{
		$qtd = getQtdMesesEntreDatas($dtInicial, $dtFinal, true, true);
	}
	$retorno = round($qtd*$vlMensalSQL,2);
	
	//echoFlag("Valor ".getMoeda($vlMensalSQL)."|ValorGlobal ".getMoeda($retorno)."|Periodo: $dtInicial a $dtFinal => QTAPLICADA = " . $qtd);
	
	return $retorno;	
}

function getArrayValorDiarioAcumuladoPorContrato($vocontratoeventoTemp, $arrayQtdReferencialPorItem=null){
	$qtdiasmes = constantes::$NUM_MEDIAFINANCEIRO_DIAS_POR_MES;
	$array = getArrayValorMensalAcumuladoPorContrato($vocontratoeventoTemp, $arrayQtdReferencialPorItem);
	$vlmensal = $array[0];
	$vldiaria = round($vlmensal/$qtdiasmes, 2);
	
	//echooAdmin("vlmensal $voEventoAtual e vldiaria $vldiaria");
	return array($vldiaria, $array[1]);
}

function getArrayValorMensalAcumuladoPorContrato($vocontratoeventoTemp, $arrayQtdReferencialPorItem=null){
	$vocontratoevento = clone $vocontratoeventoTemp;
	$vocontratoevento->dtReferencia = null;
	//$vocontratoevento = new voContratoEvento();
	$tipoevento = $vocontratoevento->tp;
	$isAlteraValorUnitario = existeChaveNoArray($tipoevento, dominioTipoContratoEvento::getColecaoAlteraVLUnitario());
	//echoo(dominioTipoContratoEvento::getDescricao($tipoevento) . " flag $isAlteraValorUnitario");
	$isAlteraQtd = existeChaveNoArray($tipoevento, dominioTipoContratoEvento::getColecaoAlteraQuantidade());
	$isModVigencia = $tipoevento == dominioTipoContratoEvento::$CD_TIPO_ALTERACAO_VIGENCIA;
	//var_dump($arrayQtdReferencialPorItem);

	//varDumpAdmin($vocontratoevento->vocontrato);
	$colecao = getColecaoContratoItens($vocontratoevento);
	/*if($vocontratoevento->vocontrato->cdEspecie == 'AP'){
		var_dump($arrayQtdReferencialPorItem);
		}*/
	if(isColecaoVazia($colecao)){
		throw new excecaoConsultaVazia("Consulta de itens do evento vazia.");
	}

	$vocontrato = clone $vocontratoevento->vocontrato;
	$retorno = 0;
	if($arrayQtdReferencialPorItem == null){
		//echoo("aqui1");
		$voContratoAConsultarItensMater = vocontrato::getVOContratoMater($vocontrato);
		$dbcontrato = new dbcontrato();
		$voContratoAConsultarItensMater = $dbcontrato->consultarPorChaveVO($voContratoAConsultarItensMater);
		
		$colecaoItensMater = getColecaoContratoItens($voContratoAConsultarItensMater);
		$arrayQtdReferencialPorItem = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoItensMater, new voContratoEventoItem()
				, voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
		//$voContratoAConsultarItensMater = new vocontrato();
		$retorno = $voContratoAConsultarItensMater->vlMensalSQL;
	}else{
		//$vocontrato = new vocontrato();
		$dbcontratoinfo = new dbContratoInfo();
		$voContratoInfoPK = voContratoInfo::getVOContratoInfoDeUmVoContrato($vocontrato);
		$voContratoInfoPK = $dbcontratoinfo->consultarPorChaveVO($voContratoInfoPK);
		//echoo("aqui2");
		foreach ($colecao as $registrobanco){
			$vocontratoitem = new voContratoEventoItem();
			$vocontratoitem->getDadosBanco($registrobanco);
	
			$cdItemChave = $vocontratoitem->getValorChaveItemIsolado();
			
			$cdItemAtual = $vocontratoitem->cdItem;
			$vlUniAtual = $vocontratoitem->vlUnitario;
			$qtdAtual = $vocontratoitem->qtd;
			$fatorAtual = $vocontratoitem->fator;
			
			$voItemAnterior = $arrayQtdReferencialPorItem[$cdItemChave];
			$vlUnitAnterior = $voItemAnterior->vlUnitario;
			$qtdAnterior = $voItemAnterior->qtd;
			$fatorAnterior = $voItemAnterior->fator;
			
			//para o caso de ter havido uma supressao/reajuste ou outro termo que altere alguma configuracao do item
			//$voItemAnterior = new voContratoEventoItem();
			if($isAlteraValorUnitario){
				$voItemAnterior->vlUnitario = $vlUniAtual;
				//echoo("ALTERA VL UNITARIO");
			}
			if($isAlteraQtd){
				$voItemAnterior->qtd = $qtdAtual;
				//echoo("ALTERA QTD");
			}
			if($isModVigencia){
				$voItemAnterior->fator = $fatorAtual;
			}
			
			$valor = round(($voItemAnterior->qtd)*($voItemAnterior->vlUnitario),2);
			if($fatorAtual != 12){
				//precisa achar o valor referencial para 1 mes (ja que a referencia deixou de ser 1 ano = 12 meses)
				$valor = getValorReferencialContrato($vocontrato,$voContratoInfoPK ,$valor);
				//echooAdmin("teste");
			}						
			 
			$retorno += $valor;
			//echooAdmin($voItemAnterior->vlUnitario);
			
			$arrayQtdReferencialPorItem[$cdItemChave] = $voItemAnterior;			
		}
	}
	//echoo("valor acumulado: " . getMoeda($retorno));
	//echoo("TOTAL $retorno");
	return array($retorno, $arrayQtdReferencialPorItem);
}

/**
 * formata processo licitatorio VOCONTRATOINFO
 *@param voContratoInfo $vocontratoinfo
 *@param boolean $levantarExcecao
 *@param boolean $isPLObrigatorio
 * @throws excecaoAtributoInvalido
 */
function setProcLiciContratoINFOFormatado(&$vocontratoinfo, $levantarExcecao=true, $isPLObrigatorio=true){
	//$vocontratoinfo = new voContratoInfo();
	$processoLic = $vocontratoinfo->procLicitatorio;
	$processoLic = getStringImportacaoCaracterEspecial ($processoLic, true);
	$processoLic = str_replace("..", ".", $processoLic);
	//$processoLic = str_replace("\"", "", $processoLic);	
	$processoLic = removerCaracteresEspeciais($processoLic);
	//$processoLic = str_replace(constantes::$DS_NAOINFORMADO, "", $processoLic);
	$vocontratoinfo->procLicitatorio = $processoLic;
	
	$tpContrato = $vocontratoinfo->tipo;
	$isValido = isAtributoValido($processoLic) && $processoLic != trim(constantes::$DS_NAOINFORMADO);
	//if ($processoLic != null && isProcLicSEFAZ($processoLic)) {	
	if($isValido){	    
	    $iscredenciamento = getAtributoComoBooleano($vocontratoinfo->inCredenciamento);
		$array = explode(".",$processoLic);
		//if(!$iscredenciamento){
		    $cdPL = $array[0];
		    $anoPL = $array[1];
		    $dscpl = $array[2];
		    $tipoModalidade = $array[3];
		    $numModalidade = $array[4];
		    $orgao = $array[5];

		  $anoPL = removerNaoNumericos($anoPL);
		//faz com que o ano tenha 4 digitos
		$anoPL = intval($anoPL);

		if(99 < $anoPL && $anoPL < 1000){
			//ano com 3 digitos nao sera aceito
			if($levantarExcecao){
				throw new excecaoAtributoInvalido("Verifique o ano '$anoPL' do PL, corrigindo-o.");
			}
		}

		if($anoPL < 999){
			$anoPL = $anoPL + getAnoHoje();
		}
		
		//$vocontratoinfo = new voContratoInfo();
		$msgcomplemento = "<br>".$vocontratoinfo->getMensagemRetornoTelaSucesso();
		if(isAtributoValido($processoLic)){
			$msgcomplemento .= "| PL.: $processoLic";
		}
		if(isAtributoValido($tipoModalidade)){
			$isModalidadeValida = dominioModalidadeProcLicitatorio::existeItem($tipoModalidade);
			if(!$isModalidadeValida && $levantarExcecao){
				$msg = "Modalidade de licitação '$tipoModalidade' inexistente. Verifique se o formato informado obedece o padrão 'NUMERO.ANO.COMISSAO.MODALIDADE.NUMERO.ORGAO'.";
				$msg .= "<br>Caso contrário, " . voMensageria::$MSG_SOLICITACAO_CADASTRO_NO_SISTEMA;
				throw new excecaoAtributoInvalido($msg);
			}			
		}
		
		$isprocSEFAZ = isProcLicSEFAZ($processoLic);		
		//$cdOrgao = dominioSetor::getChaveDeUmaStringPorExtenso($orgao);
		$cdOrgao = getCdOrgaoLicitante($orgao);
						
		if($isprocSEFAZ){
			$isSetorValido = isAtributoValido($cdOrgao);
			if($levantarExcecao && (!$isSetorValido || !isAtributoValido($orgao))){
				$msg = "Órgão da licitação '$orgao' inexistente.";
				$msg .= "<br>" . voMensageria::$MSG_SOLICITACAO_CADASTRO_NO_SISTEMA;
				throw new excecaoAtributoInvalido($msg.$msgcomplemento);
			}				
			
			$cdOrgao = voorgao::$CD_ORGAO_SEFAZ;
			$cdCPL = dominioComissaoProcLicitatorio::getChaveDeUmaStringPorExtenso($dscpl, dominioComissaoProcLicitatorio::getColecaoCdDsConsulta());
			//throw new excecaoAtributoInvalido("EH SEFAZ  $cdCPL E $dscpl");
			$isCPLValido = isAtributoValido($cdCPL) && isAtributoValido($dscpl);
			if(!$isCPLValido && $levantarExcecao){
				$msg = "Comissão de licitação '$dscpl' inexistente.";
				$msg .= "<br>" . voMensageria::$MSG_SOLICITACAO_CADASTRO_NO_SISTEMA;
				//SUSPEITO QUE A PREVISAO DESSA EXCECAO ERA APENAS PARA GARANTIR IDENTIFICAR O PREGOEIRO
				///VAMOS VER O IMPACTO DE COMENTAR A LINHA ABAIXO 05/08/2025
				//throw new excecaoAtributoInvalido($msg.$msgcomplemento);				
				$vocontratoinfo->acrescentarMsgComplementarRetornoTela("Comissão licitação não registrada no sistema. Verifique o impacto da falta dessa informação.");
			}
			
			if($levantarExcecao && !isAtributoValido($cdOrgao)){
				throw new excecaoAtributoInvalido("Informação do Órgão Licitante obrigatória para PL SEFAZ.");
			}				
		}
				
		if(!isAtributoValido($cdOrgao) && ($isPLObrigatorio || $levantarExcecao)){
		  throw new excecaoAtributoInvalido("Órgão licitante '$orgao' não identificado. 
            Verifique se não se trata apenas de uma atualização do registro " . $vocontratoinfo->getTituloJSPComLinkPesquisa());
		}
		
		//$vocontratoinfo = new voContratoInfo();
		if(isAtributoValido($anoPL)){
			$vocontratoinfo->vopl->ano = $anoPL;
		}else{
			$vocontratoinfo->vopl->ano = null;
		}

		if(isAtributoValido($cdPL)){
			$vocontratoinfo->vopl->cd = removerNaoNumericos($cdPL);
		}else{
			$vocontratoinfo->vopl->cd = null;
		}

		if(isAtributoValido($tipoModalidade)){
			$vocontratoinfo->vopl->cdModalidade = $tipoModalidade;
		}else{
			$vocontratoinfo->vopl->cdModalidade = null;
		}
				
		if(isAtributoValido($numModalidade)){
		    $vocontratoinfo->vopl->numModalidade = $numModalidade;
		}else{
		    $vocontratoinfo->vopl->numModalidade = null;
		}
		
		if(isAtributoValido($cdCPL)){
			$vocontratoinfo->vopl->cdCPL = $cdCPL;
		}else{
			$vocontratoinfo->vopl->cdCPL = null;
		}		
		
		//$vocontratoinfo = new voContratoInfo();
		if(isAtributoValido($orgao)){
			$vocontratoinfo->orgaoPL = $orgao;
			$vocontratoinfo->cdOrgaoPL = $cdOrgao;
		}else{
			$vocontratoinfo->orgaoPL = null;
		}
		//echooAdmin($vocontratoinfo->cdModalidadeLic);
	}else{
		if($tpContrato == dominioTipoContrato::$CD_TIPO_CONVENIO){
			$vocontratoinfo->procLicitatorio = constantes::$DS_NAOINFORMADO;
		}else if($isPLObrigatorio && $tpContrato != dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO && $levantarExcecao){
			$msg = "Indicação de processo licitatório válido obrigatória.";
			throw new excecaoAtributoInvalido($msg);
		}		
	}
		
	if(isContratoARP($vocontratoinfo, true, false)){
	    $voARP = $vocontratoinfo->voarp;
	    if(!isAtributoValido($vocontratoinfo->cdOrgaoPL)){
	        $vocontratoinfo->cdOrgaoPL = $voARP->cdOrgaoGestor;
	    }
	    
	    //ATENCAO VALIDAR SE COPIAR OS DADOS DO VOPL DA ARP ESTA CORRETO AQUI
	    //01.07.2025 POR DANIEL
	    $atualizarPLARP = !isProcLicitatorioValido($vocontratoinfo->vopl)
	    ;
	    if($atualizarPLARP){
	        $vocontratoinfo->vopl = $voARP->vopl;
	        //varDumpAdmin($voARP->vopl);
	        $msgtemp = "ATENÇÃO: Dados PL da ARP importados ao Contrato.";
	        $msgVOAtual = $vocontratoinfo->getMsgComplementarRetornoTela();
	        //so insere se ja nao existe pra nao ficar repetido
	        if(!existeStr1NaStr2PHP($msgtemp, $msgVOAtual)){
	            $vocontratoinfo->acrescentarMsgComplementarRetornoTela($msgtemp);
	        }	        
	        //throw new excecaoGenerica("Erro monitorado: informe ao Excelentissimo do sistema. Dados PL:" . $vocontratoinfo->vopl->toString());
	    }	    
	}
	
	$colecaoModRemessaTCE = dominioModalidadeProcLicitatorio::getColecaoCodigoRemessaTCE();
	$cdmodPL = $vocontratoinfo->vopl->cdModalidade;
	if(isAtributoValido($cdmodPL)){
	    $cdmodPLTCE = $colecaoModRemessaTCE[$cdmodPL];
	    $vocontratoinfo->cdModalidadePLTCE = $cdmodPLTCE;
	    if(!isAtributoValido($cdmodPLTCE)){
	        throw new excecaoAtributoObrigatorio("Código da modalidade Remessa TCE obrigatório.");
	    }
	}
	
	$vocontratoinfo->setDadosContratoPNCPFormatado();
}

 

function isAtributoPNCPValido($param){
    return isAtributoValido($param) && $param != constantes::$CD_OPCAO_NENHUM;
}

function getDsLeiAplicada($inprazoprorrog){
	if(isAtributoValido($inprazoprorrog)){
		$retorno = dominioProrrogacaoContrato::getDescricao($inprazoprorrog);
	}	
	return $retorno;
}

function getVOContratoInfoPorChave($vocontratoTemp){
	if($vocontratoTemp != null){
		$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vocontratoTemp);
		$vocontratoinfo = $vocontratoinfo->dbprocesso->consultarPorChaveVO($vocontratoinfo);
	}
	return $vocontratoinfo;
}

function validarSaldoConsumoItem($vo){
	$isfatura = $vo->tpDoc == dominioTpDocConsumo::$CD_DOC_FATURA;
	//varDumpAdmin("doc " . $vo->tpDoc);
	if($isfatura){
		getArraySaldoFaturaItem($vo, true);
	}else{
		getArraySaldoOSItem($vo, true);
	}
}
	
function setFiltroContratoConsumo($filtro, $vocontratoconsumoitem, $isEscopo, $isConsultaSaldo, $isConsultaSaldoFonteRecurso=false){
		$vocontratoevento = $vocontratoconsumoitem->vocontratoeventoitem->vocontratoevento;
		//varDumpAdmin($vocontratoevento);
		$filtro->voContratoEvento = $vocontratoevento;
		$filtro->voContratoEvento->dtReferencia = null;
		$filtro->tpDocConsumo = $vocontratoconsumoitem->tpDoc;
		if(!$isConsultaSaldoFonteRecurso){
			$filtro->cdItem = $vocontratoconsumoitem->vocontratoeventoitem->cdItem;
			$filtro->sqLote = $vocontratoconsumoitem->vocontratoeventoitem->sqLote;
		}
	
		$inAutorizacaoSaldoTotal = $vocontratoconsumoitem->inAutorizacaoSaldo;
		$filtro->inAutorizacaoSaldoTotal = $inAutorizacaoSaldoTotal;
		//varDumpAdmin("autorizacao " . $vocontratoconsumoitem->inAutorizacaoSaldo);
		$incaracter = $vocontratoconsumoitem->inCaracteristicas;
		$inArea = $vocontratoconsumoitem->inArea;
		$isPermissaoSaldoTotal = getAtributoComoBooleano($inAutorizacaoSaldo);
		//varDumpAdmin($isPermissaoSaldoTotal);
		$ISAutorizacaoSaldoTotal = getAtributoComoBooleano($inAutorizacaoSaldoTotal);
		if(!$ISAutorizacaoSaldoTotal){
			//se nao tem permissao da gestao, so pode usar o saldo da AREA
			$filtro->inArea = $inArea;
		};	
		//$filtro->inArea = $inArea;
		
		$filtro->isConsultaSaldo = $isConsultaSaldo;
		echo "SALDO CUMULADO não informado desde 08/09/2025<br>";
		//$filtro->isSaldoTACumulavel = $isEscopo;	
}


function validaConsultaSaldo($filtro, $colecao, $levantarExcecao = true){
	$cditem = $filtro->cdItem;
	$sqlote = $filtro->sqLote;		
	$tpDoc = $filtro->tpDocConsumo;
	 
	$retorno = true;	
	if(isColecaoVazia($colecao)){
		$retorno = false;
		if($levantarExcecao){
			throw new excecaoAtributoInvalido("Não há item '$cditem'x'$sqlote' registrado.Tp.Doc.:<b>$tpDoc</b>");
		}
	}else if(sizeof($colecao) > 1){
		$retorno = false;
		//echo imprimeColecao($colecao);
		if($levantarExcecao){
			throw new excecaoAtributoInvalido("Mais de um item '$cditem'x'$sqlote' foi encontrado.Tp.Doc.:<b>$tpDoc</b>");
		}
	}	
	
	return $retorno;
}

/**
 * 
 * @param voContratoConsumoItem $vocontratoconsumoitem
 * @param boolean $levantarExcecao
 * @return void|string|array
 */
function consultaSaldoComprometido($vocontratoconsumoitem, $levantarExcecao = true){    
    $votermo = $vocontratoconsumoitem->vocontratoeventoitem->vocontratoevento->vocontrato;
    $cdItem=$vocontratoconsumoitem->vocontratoeventoitem->cdItem;
    $inArea=$vocontratoconsumoitem->inArea;
    
    $temRetornoTotalizador = true;
    $filtro = new filtroManterContratoConsumoItem($temRetornoTotalizador,false);
    $vocontratoevento = new voContratoEvento();
    $vocontratoevento->vocontrato = $votermo;
    $filtro->voContratoEvento = $vocontratoevento;
    $filtro->tpDocConsumo = dominioTpDocConsumo::$CD_DOC_COMPROMETIDO;
    $filtro->cdItem = $cdItem;
    
    if(getAtributoComoBooleano($vocontratoconsumoitem->inAutorizacaoSaldo)){
        $inArea = null;
    }
    $filtro->inArea = $inArea;
    
    $dbconsumo = new dbContratoConsumoItem();
    $retorno = $dbconsumo->consultarTelaConsultaFiltro($filtro);    
    
    $juntarOsSaldos = !isAtributoValido($inArea);    
    if(!isColecaoVazia($retorno)){
        $registro = $retorno[0];
        $arrayTotalizadores = $filtro->getColecaoTotalizadores();
        //selecionada a area ou nao, os valores abaixo '$qtdconsumo'  e '$valorconsumo' estarao corretos, posto sao pegos direto da consulta
        $qtdconsumo = $arrayTotalizadores[voContratoConsumoItem::$nmAtrQtd];        
        $valorconsumo = $arrayTotalizadores[voContratoConsumoItem::$nmAtrVlConsumo];

        $qtdOriginal = 0;
        $valorOriginal = 0;
        if($juntarOsSaldos){
            //se for pra juntar os saldos, soma o valor original para todas as areas
            foreach ($retorno as $registrobanco){
                $vo = new voContratoConsumoItem();
                $vo->getDadosBanco($registrobanco);
                if(isColecaoSemQualquerValor($qtdArea) || !in_array($vo->inArea, $qtdArea)){
                    //guarda a qtd e valor original por area
                    $qtdArea[$vo->inArea] = $vo->vocontratoeventoitem->qtd;
                    $valorArea[$vo->inArea] = $vo->vocontratoeventoitem->vlItem;                    
                }
            }            
            
            foreach ($qtdArea as $inarea => $value){
                $qtdOriginal += $value;
                $valorOriginal += $valorArea[$inarea];
            }            
        }else{
            //se nao for p somar, pega o valor original apenas da area selecionada, ou seja, aquela do item ja filtrado por area
            $qtdOriginal = $registro[voContratoEventoItem::$nmAtrQtd];
            $valorOriginal = $registro[voContratoEventoItem::$nmAtrVlItem];            
        }
        
        $retorno[filtroManterContratoConsumoItem::$nmColSALDOQtdTotal] = $qtdOriginal - $qtdconsumo;
        $retorno[filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal] = $valorOriginal - $valorconsumo;
    }    
    //array_shift($arrayTotalizadores);   
    
    //$qtd = $retorno[];    
    //validaConsultaSaldo($filtro, $retorno, $levantarExcecao);
    return $retorno;
}

function consultaSaldoUsadoPorAmbasAsAreas($filtro, $levantarExcecao = true){
	$dbconsumo = new dbContratoConsumoItem();
	$retorno = $dbconsumo->consultarTelaConsultaFiltroSaldoSCIAtual($filtro);
	//varDumpAdmin($retorno);
	validaConsultaSaldo($filtro, $retorno, $levantarExcecao);			
	return $retorno;
}

function isItemCompatilhadoCentralIt($cditem){
	return $cditem == "5220467";
}

/**
 * 
 * @param voContratoConsumoItem $vocontratoconsumoitem
 * @param boolean $levantarExcecao
 * @param boolean $isEscopo
 * @param string $numDoc
 * @return string
 */
function getArraySaldoOSItem($vocontratoconsumoitem, $levantarExcecao=true, $isEscopo = false, $numDoc=null){
	bcscale(4);
	//$vocontratoconsumoitem = new voContratoConsumoItem();
	$incaracter = $vocontratoconsumoitem->inCaracteristicas;
	$inArea = $vocontratoconsumoitem->inArea;
	$inAutorizacaoSaldoTotal = $vocontratoconsumoitem->inAutorizacaoSaldo;
	$isPermissaoSaldoTotal = getAtributoComoBooleano($inAutorizacaoSaldoTotal);
	$cditem = $vocontratoconsumoitem->vocontratoeventoitem->cdItem;
	$sqlote = $vocontratoconsumoitem->vocontratoeventoitem->sqLote;
	$tpDoc = $vocontratoconsumoitem->tpDoc;	
	$dtreferencia = $vocontratoconsumoitem->vocontratoeventoitem->vocontratoevento->dtReferencia;
	//varDumpAdmin($dtreferencia);
	
	$isFonteTesouroSelecionada = existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, $incaracter);
	$isFonteProfiscoSelecionada = existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, $incaracter);	
	
	$dbconsumo = new dbContratoConsumoItem();
	$filtromanter = new filtroManterContratoConsumoItem(true, false);
	$filtromanter->inCaracteristicas = $incaracter;
	$filtromanter->cdItem = $cditem;
	//so busca saldo por AREA se for profisco, quando os saldos sao separados por area
	if($isFonteProfiscoSelecionada){
		$filtromanter->inArea = $inArea;
	}
	/**** AQUI EH A LOGICA DE PEGAR TODOS OS REGISTROS A FRENTE MENOS O MATER 08/09/2025 ***/
	/*$vocontratoconsumoEXCLUDENTE = new voContratoConsumoItem();
	$vocontratoEXCLUDENTE = new vocontrato();
	$vocontratoEXCLUDENTE->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$vocontratoEventoEXCLUDENTE = new voContratoEvento();
	$vocontratoEventoEXCLUDENTE->vocontrato = $vocontratoEXCLUDENTE;	
	$vocontratoconsumoEXCLUDENTE->vocontratoeventoitem->vocontratoevento = $vocontratoEventoEXCLUDENTE;
	$filtromanter->voConsumoExcludente = $vocontratoconsumoEXCLUDENTE;*/
	/**** AQUI EH A LOGICA DE PEGAR TODOS OS REGISTROS A FRENTE MENOS O MATER ***/
	/**** SUBSTITUIR A LOGICA ACIMA PARA TRAZER, INICIALMENTE, APENAS OS REGISTROS DO TERMO SELECIONADO 08/09/2025 ***/
	$vocontratoTermoEvento = new voContratoEvento();
	$vocontratoTermo = new vocontrato();
	$vocontratoTermo->copiarChavePrimaria($vocontratoconsumoitem->vocontratoeventoitem->vocontratoevento->vocontrato);
	$vocontratoTermoEvento->vocontrato = $vocontratoTermo;
	$filtromanter->voContratoEvento = $vocontratoTermoEvento; 
	/**** SUBSTITUIR A LOGICA ACIMA PARA TRAZER, INICIALMENTE, APENAS OS REGISTROS DO TERMO SELECIONADO 08/09/2025 ***/
	
	/** CONSULTA PRIMEIRO OS FATURADOS **/
	$filtromanter->tpDocConsumo = dominioTpDocConsumo::$CD_DOC_FATURA;	
	$colecao = $dbconsumo->consultarTelaConsultaFiltro($filtromanter);
	$arraytotal = $filtromanter->getColecaoTotalizadores();
	$qtdFaturado = $arraytotal[voContratoConsumoItem::$nmAtrQtd];
	$vlFaturado = $arraytotal[voContratoConsumoItem::$nmAtrVlConsumo];
	//$registro = $colecao[0]; 
//	$msgAuxiliarSaldo = "<br>QTD. FATURADO: " . getMoeda($qtdFaturado) . "<br>";
	//$msgAuxiliarSaldo .= "VALOR FATURADO: " . getMoeda($vlFaturado) . "<br><br>";
	
	/** CONSULTA AGORA OS NAO FATURADOS **/
	$filtromanter->tpDocConsumo = dominioTpDocConsumo::$CD_DOC_NAO_FATURADO;
	$colecao = $dbconsumo->consultarTelaConsultaFiltro($filtromanter);
	$arraytotal = $filtromanter->getColecaoTotalizadores();
	$qtdNAOFaturado = $arraytotal[voContratoConsumoItem::$nmAtrQtd];
	$vlNAOFaturado = $arraytotal[voContratoConsumoItem::$nmAtrVlConsumo];
	
	//$registro = $colecao[0];
	//$msgAuxiliarSaldo .= "QTD. NAO FATURADO: " . getMoeda($qtdNAOFaturado) . "<br>";
	//$msgAuxiliarSaldo .= "VALOR NAO FATURADO: " . getMoeda($vlNAOFaturado) . "<br><br>";

	$qtdConsumoAConsiderar = $qtdFaturado + $qtdNAOFaturado;
	$vlConsumoAConsiderar = $vlFaturado + $vlNAOFaturado;
	$msgAuxiliarSaldo .= "**********************<BR>";
	$msgAuxiliarSaldo .= getTextoHTMLDestacado("VALORES FONTE DE RECURSO PARA O ITEM SELECIONADO:<br>");
	$msgAuxiliarSaldo .= getTextoHTMLDestacado("QTD. CONSUMO: " . getMoeda($qtdConsumoAConsiderar) . "<br>");
	$msgAuxiliarSaldo .= getTextoHTMLDestacado("VALOR CONSUMO: " . getMoeda($vlConsumoAConsiderar) . "<br>");
	$msgAuxiliarSaldo .= "**********************<BR>";
	
	$msgcompl = $msgAuxiliarSaldo; 
	
	$filtro = new filtroConsultarContratoConsumoItemSaldo(false);
	//$filtro->inArea = 1;
	setFiltroContratoConsumo($filtro, $vocontratoconsumoitem, $isEscopo, true); 
	//varDumpAdmin(voentidade::getAtributosNaoEstaticos($filtro, false, true));
	//CORRECAO REAJUSTE CENTRAL IT
	//SETAR ESPECIE PORQUE TODAS AS ESPECIES SAO TRAZIDAS, AQUELAS COM E SEM VALORES DE CONSUMO
	//pra isso a consulta do saldo aqui nao sera cumulavel por termo
	$filtro->isSaldoTACumulavel = false;		
	//$colecao = consultaSaldoUsadoPorAmbasAsAreas($filtro, $levantarExcecao);	
	$colecao  = consultaSaldoComprometido($vocontratoconsumoitem);
	$registro = $colecao[0];	
	
	$saldoqtd = $colecao[filtroManterContratoConsumoItem::$nmColSALDOQtdTotal];
	$saldovalor = $colecao[filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal];				
				
		if(isItemCompatilhadoCentralIt($cditem) && !$isPermissaoSaldoTotal){
			//$msgcompl .= getTagHtmlJavaScript("alert(1);");
			throw new excecaoGenerica("<br>ATENÇÃO: EXISTE VALOR UTILIZADO PELA OUTRA ÁREA! Verifique se nao se trata de saldo compartilhado.<br><br>");			
		}

		$vocontratoitembase = voContratoEventoItem::getVODeRegistroBanco($registro);
		
		if(!isAtributoValidoNumerico($saldoqtd) || !isAtributoValidoNumerico($saldovalor)){
			if($levantarExcecao){
				//$msgcompl = "<br>Valor solicitado: " . getMoeda($saldovalor). "|" . "QTD solicitada: " . getMoeda($saldoqtd);
				$msgcompl .= "<br>Valor disponível: " . getMoeda($saldovalor). "|" . "QTD disponível: " . getMoeda($saldoqtd);
				throw new excecaoAtributoInvalido("Não há saldo disponível para o item '$cditem'x'$sqlote'.$msgcompl");
			}
		}	
		
		//$vocontratoitembase = new voContratoEventoItem();		
		$vlconsumo = floatval($vocontratoconsumoitem->vlConsumo);
		$qtdconsumo = floatval($vocontratoconsumoitem->qtd);
		
		$vlsaldoNaoFaturadoOS = getArrayVlOSFaturadaSaldoNaoUtilizado($filtro, true, $numDoc);
		$qdtSaldoLivre = $vlsaldoNaoFaturadoOS[0];
		$vlSaldoLivre = $vlsaldoNaoFaturadoOS[1]; 
				
		$isFonteSelecionada = existePeloMenosUmItemNoArrayOuString(dominioCaracteristicasContratoConsumo::getColecaoFonteRecurso(), $incaracter);
		if(!$isFonteSelecionada){
			throw new excecaoAtributoObrigatorio("Obrigatória a seleção da fonte de recurso a utilizar!");
		}
		
		//varDumpAdmin($incaracter);		
		if($isFonteTesouroSelecionada && $isFonteProfiscoSelecionada){
			throw new excecaoGenerica("Selecione apenas uma fonte de recurso!");
		}
		
		$tpfonterecurso = dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO;
		$filtroFonte = new filtroManterContratoConsumoItem(false);
		setFiltroContratoConsumo($filtroFonte, $vocontratoconsumoitem, $isEscopo, false, true);
 
		//SE A FONTE FOR TESOURO, COMO AMBAS AS AREAS COMPARTILHAM DO SALDO, O VALOR CONSUMIDO DEVERAH SER O TOTAL DAS AREAS
		$strfontecomplementar = " [POR ÁREA]";
		$tpDominioFonteRecurso = dominioTipoFonteRecurso::$CD_PROFISCO;
		if($isFonteTesouroSelecionada){
		    $tpDominioFonteRecurso = dominioTipoFonteRecurso::$CD_TESOURO;
			$filtroFonte->inArea = null;
			$filtroFonte->sqLote = null;
			$tpfonterecurso = dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO;
			$strfontecomplementar = " [COMPARTILHADO]";
		}
		
		/**
		 * os saldos PROFISCO E TESOURO foram determinados o 4 TA central it no doc SEI 70262603		 
		 */
		$vlTesouro = 484033.98;
		$vlProfiscoSCI = 625501.30;
		$vlProfiscoDFA = 419958.76;
		
		$cdug = dominioTipoFonteRecurso::getCdUG($tpDominioFonteRecurso);
		/*$vocontratoempenhofiltro = new voContratoEmpenho();
		$vocontratoempenhofiltro->cdUG = $cdug;		
		$vocontratoempenhofiltro->ano = getAnoData($dtreferencia);
		
		$voTermoConsultaEmpenho = new vocontrato();
		$voTermoConsultaEmpenho->sqEspecie = null;
		$voTermoConsultaEmpenho->anoContrato = $vocontratoTermo->anoContrato;
		$voTermoConsultaEmpenho->cdContrato = $vocontratoTermo->cdContrato;
		$voTermoConsultaEmpenho->tipo = $vocontratoTermo->tipo;
		$vocontratoempenhofiltro->vocontrato = $voTermoConsultaEmpenho;
		//PARA O CASO ESPECIFICO DA CENTRAL IT, VAMOS USAR O ANO DO EMPENHO TB COMO FILTRO
		//o mesmo para a fonte de recurso, que o empenho TESOURO sera aquele do termo, enquanto os PROFISCO, de 2025
		if(!$isFonteTesouroSelecionada){
		    $colecao = getColecaoEmpenhosContrato($vocontratoTermo, $vocontratoempenhofiltro);
		    $valorempenho = $vlProfiscoDFA + $vlProfiscoSCI;
		}else{
		    $colecao = getColecaoEmpenhosContrato($vocontratoTermo, null, $cdug);
		    $valorempenho = getValorSaldoEmpenhoColecao($colecao);
		}*/
		
		if(!$isFonteTesouroSelecionada){
		    $isSCI = $inArea == dominioAreaSEFAZ::$IN_AREA_MEIO;
		    $isDFA = $inArea == dominioAreaSEFAZ::$IN_AREA_FIM;
		    if($isSCI){
		        $valorempenho = $vlProfiscoSCI;
		    }else if($isDFA){
		        $valorempenho = $vlProfiscoDFA;
		    }else{
		        $msgOrientacaoFonteItem .= getTextoHTMLDestaqueAmarelo("NENHUMA ÁREA SELECIONADA<BR>");
		        $valorempenho = $vlProfiscoDFA + $vlProfiscoSCI;
		    }
		}else{
		    $valorempenho = $vlTesouro;
		}		
				
		//$saldofonteinicial = $saldofontearea = voContratoQTDCentralIT::getSaldoPorFonteRecurso($tpfonterecurso, $inArea);
		$saldofonteinicial = $saldofontearea = $valorempenho;
		
		$filtroFonte->inCaracteristicas = $incaracter;
		$filtroFonte->inAutorizacaoSaldoTotal = "N";
		//isto porque o saldo da fonte de recurso eh para todos os itens
		$filtroFonte->cdItem = null;
		//pega o valor OS NAO FATURADA
		$filtroFonte->tpDocConsumo = dominioTpDocConsumo::$CD_DOC_NAO_FATURADO;
		//$filtroFonte->sqLote = null;
		$colecaoSaldo = $dbconsumo->consultarTelaConsultaFiltro($filtroFonte);
		//varDumpAdmin($filtroFonte);
		//varDumpAdmin($colecaoSaldo);		
		$colecaoSaldoRegistro = criarArraySaldoFonteColecaoRegistro($colecaoSaldo);
		//varDumpAdmin($colecaoSaldoRegistro);		
		//consumo da fonte sera o que foi faturado SOMADO com o que se tem de OS nao faturada
		$qtdConsumoFonte = $colecaoSaldoRegistro[0];
		$vlConsumoFonte = $colecaoSaldoRegistro[1];
				
		$msgOrientacaoFonteItem .= "VALOR NÃO FATURADO: <br>" . $colecaoSaldoRegistro[3];		
		
		//PEGA AGORA OS FATURADOS
		$filtroFonte->tpDocConsumo = dominioTpDocConsumo::$CD_DOC_FATURA;
		//$filtroFonte->sqLote = null;
		$colecaoSaldo = $dbconsumo->consultarTelaConsultaFiltro($filtroFonte);
		//varDumpAdmin($filtroFonte);
		//varDumpAdmin($colecaoSaldo);
		$colecaoSaldoRegistroFaturado = criarArraySaldoFonteColecaoRegistro($colecaoSaldo);
		//varDumpAdmin($colecaoSaldoRegistro);
		//consumo da fonte sera o que foi faturado SOMADO com o que se tem de OS nao faturada
		$qtdConsumoFonteFaturado = $colecaoSaldoRegistroFaturado[0];
		$vlConsumoFonteFaturado = $colecaoSaldoRegistroFaturado[1];
		$msgOrientacaoFonteItem .= "<BR>VALOR FATURADO: <br>" . $colecaoSaldoRegistroFaturado[3];
		
		$qtdAbertoEFaturado = $qtdConsumoFonte + $qtdConsumoFonteFaturado;
		/*varDumpAdmin("OS NAO FATURADAS $vlConsumoFonte");
		varDumpAdmin("OS FATURADAS $vlConsumoFonteFaturado");*/
		
        $vlAbertoEFaturado = $vlConsumoFonte + $vlConsumoFonteFaturado;
		
		$saldofontearea = $saldofontearea - $vlAbertoEFaturado;
		/*$msgOrientacaoFonteItem .= "<BR>SALDO FONTE SELECIONADA: " . getMoeda($saldofontearea);
		$msgOrientacaoFonteItem .= "<BR>";*/
				
		if(floatval($saldofontearea) <= 0){
		    throw new excecaoAtributoInvalido("Não há saldo disponível para a FONTE RECURSO selecionada. Valor '".getMoeda($saldofontearea)."'");
		}
		
		/*$numEmpenho = "2024NE000036";
		if($inArea == dominioAreaSEFAZ::$IN_AREA_MEIO){
			$numEmpenho = "2024NE000037";
		}		
		if($isFonteTesouroSelecionada){
			$numEmpenho = "2024NE000647";
		}*/		
		
		$numEmpenho = "2025NE000019";
		if($inArea == dominioAreaSEFAZ::$IN_AREA_MEIO){
			$numEmpenho = "2025NE000041";
		}
		if($isFonteTesouroSelecionada){
			$numEmpenho = "2025NE000176";
		}
				
		/*O de reforço do empenho NE000036 (área tributária) é o NE000186 (UG PROFISCO), a OS deve constar o 2024NE000036.
		Da mesma forma deve constar o empenho 2024NE000037 para área meio (UG PROFISCO).
		Já em relação ao empenho processado com recursos do tesouro (2024NE000647) UG 150101, deve constar na OS.*/
		
		$docSEI = getDocExibicaoPadraoEconti(70262603);
		$msgcompl .= getTextoHTMLNegrito("Valores da FONTE DE RECURSO conforme doc. SEI $docSEI <br>");
		
		if(isAtributoValido($msgOrientacaoFonteItem)){
			$msgOrientacaoFonteItem = getTextoHTMLDestacado($msgOrientacaoFonteItem);
		}
		
		$saldofontedestaque = getTextoHTMLDestaqueAmarelo("Saldo.Vl: " . getMoeda($saldofontearea));
		$msgcompl .= getTextoHTMLNegrito("Dados empenho selecionado $numEmpenho<br>");		
		$msgcompl .= getTextoHTMLNegrito("Dados Fonte Recurso Selecionada [PARA TODOS OS ITENS]$strfontecomplementar: Qtd.Consumo: " 
		        . getMoeda($qtdAbertoEFaturado) . " e Vl.Consumo: " 
		        . getMoeda($vlAbertoEFaturado) 
		        . " | $saldofontedestaque sobre o valor disponibilizado de "
		        . getTextoHTMLNegrito(getMoeda($saldofonteinicial)) ." <br> "
				. $msgOrientacaoFonteItem);		
		
		//varDumpAdmin($vlsaldoNaoFaturadoOS);								
		$PERMITE_NEGATIVO = $vocontratoconsumoitem->isPermiteSaldoNegativo;
		if(!$PERMITE_NEGATIVO && $levantarExcecao){
			if(!isAtributoValido($saldoqtd) || $saldoqtd < $qtdconsumo){
				$msgtemp = "QTD consumo insuficiente. QTD disponível:'".getMoeda($saldoqtd)."'| Consumo: '".getMoeda($qtdconsumo)."'. $idvoconsumo";
				throw new excecaoGenerica($msgtemp);
			}else if(!isAtributoValido($saldovalor) || $saldovalor < $vlconsumo){
				throw new excecaoGenerica("Saldo consumo insuficiente. Valor disponível:'".getMoeda($saldovl)."'| Consumo: '".getMoeda($vlconsumo)."'. $idvoconsumo");
			}			
		}		
								
		$retorno[] = $saldoqtd;
		$retorno[] = $saldovalor;		
		$retorno[] = $vocontratoitembase;
		$retorno[] = $msgcompl;
	
	return $retorno;	
}

function getArraySaldoFaturaItem($vocontratoconsumoitem, $levantarExcecao=true){
	//$vocontratoconsumoitem = new voContratoConsumoItem();
	$filtro = new filtroManterContratoConsumoItem(false);
	$vocontratoevento = new voContratoEvento();
	$vocontratoevento = $vocontratoconsumoitem->vocontratoeventoitem->vocontratoevento;
	$vocontratofiltro = clone $vocontratoevento->vocontrato;
	$vocontratoeventofiltro = clone $vocontratoevento;
	$vocontratofiltro->cdEspecie = null;
	$vocontratofiltro->sqEspecie = null;
	$vocontratoeventofiltro->tp = null;
	$vocontratoeventofiltro->sq = null;
	$vocontratoeventofiltro->vocontrato = $vocontratofiltro; 
	
	$filtro->voContratoEvento = $vocontratoeventofiltro;
	$filtro->voContratoEvento->dtReferencia = null;	
	
	$numdoc = $vocontratoconsumoitem->numDoc;
	$tpDoc = $vocontratoconsumoitem->tpDoc;
	$inCarac = $vocontratoconsumoitem->inCaracteristicas;
	//varDumpAdmin($inCarac);
	
	$filtro->numDoc = $numdoc;
	//ATENCAO VER SE ISSO INFLUENCIOU NA CONSULTA DO SALDO
	$filtro->inCaracteristicas = $inCarac;
		
	$filtro->inArea = $vocontratoconsumoitem->inArea;
	$filtro->cdItemNivel2 = $vocontratoconsumoitem->cdItemNivel2;
	$cditem = $filtro->cdItem = $vocontratoconsumoitem->vocontratoeventoitem->cdItem;
	$sqlote = $filtro->sqLote = $vocontratoconsumoitem->vocontratoeventoitem->sqLote;
	//$filtro->isConsultaSaldoTela()
	//$sqlote = $filtro->sqLote = $vocontratoconsumoitem->vocontratoeventoitem->sqLote;

	$filtro->cdAtrOrdenacao = voContratoConsumoItem::$nmAtrTpDoc . " ASC ";
	$dbconsumo = new dbContratoConsumoItem();	
	
	if(isAtributoValido($numdoc)){
		$numdoc = complementarZerosAEsquerda($numdoc);
	}	
	//consulta valor da OS
	$filtro->tpDocConsumo = dominioTpDocConsumo::$CD_DOC_OS;	
	//aqui se busca o total de fatura e total de OS, QUE EH DIFERENTE DO SALDO	
	$colecao = $dbconsumo->consultarTelaConsultaFiltro($filtro);
	if(isColecaoVazia($colecao)){
		throw new excecaoAtributoInvalido("Não há item '$cditem'x'$sqlote' registrado.Numero Doc.: '$tpDoc'$numdoc");		
	}
	
	$qtOS = 0;
	$vlOS = 0;
	foreach ($colecao as $registrobanco){
		$voconsumoitem = new voContratoConsumoItem();
		$voconsumoitem->getDadosBanco($registrobanco);
		$vlOS = $vlOS + $voconsumoitem->vlConsumo;
		$qtOS = $qtOS + $voconsumoitem->qtd;
	}
		
	//para consultar a Fatura
	//exclui o consumo atual para tambem considerar o saldo dele
	$voconsumoFatura = clone $vocontratoconsumoitem;
	//$voconsumoFatura = new voContratoConsumoItem();
	$tpDocFA = dominioTpDocConsumo::$CD_DOC_FATURA;
	$voconsumoFatura->tpDoc = $tpDocFA;
	//varDumpAdmin($voconsumoFatura->sq);
	$isAlteracao = isAtributoValido($voconsumoFatura->sq) &&  $voconsumoFatura->sq != "null";
	if($isAlteracao){
		$filtro->voConsumoExcludente = $voconsumoFatura;
	}
	$filtro->tpDocConsumo = $tpDocFA;
	//aqui se busca o total de fatura e total de OS, QUE EH DIFERENTE DO SALDO
	$colecao = $dbconsumo->consultarTelaConsultaFiltro($filtro);
	$qtFA = 0;
	$vlFA = 0;	
	if(!isColecaoVazia($colecao)){
		foreach ($colecao as $registrobanco){
			$voconsumoitem = new voContratoConsumoItem();
			$voconsumoitem->getDadosBanco($registrobanco);
			$vlFA = $vlFA + $voconsumoitem->vlConsumo;
			$qtFA = $qtFA + $voconsumoitem->qtd;
		}		
	}
	
	$saldoQTDAComparar = $qtOS - $qtFA;
	$saldoVALORAComparar = $vlOS - $vlFA;
	$vocontratoitem = new voContratoEventoItem();
	$vocontratoitem->getDadosBanco($registrobanco);
	
	//varDumpAdmin("OS: $qtOS | FA: $qtFA");						
			
			$PERMITE_NEGATIVO = $voconsumoitem->isPermiteSaldoNegativo;
			if(!$PERMITE_NEGATIVO && $levantarExcecao){
				//VALIDA SE TEM SALDO E QTD DE OS PRA REGISTRAR A FATURA

				/*varDumpAdmin("$saldoQTDAComparar < $qtdconsumo");
				varDumpAdmin($saldoQTDAComparar);
				varDumpAdmin($qtdconsumo);
				varDumpAdmin(number_format($qtdconsumo,2) > number_format($saldoQTDAComparar,2));*/
				
				//PARA RESOLVER VALORES MUITO APROXIMADOS
				$qtdconsumo = number_format($qtdconsumo,2);
				$saldoQTDAComparar = number_format($saldoQTDAComparar,2);
								
				if(!isAtributoValido($saldoQTDAComparar) || $saldoQTDAComparar < $qtdconsumo){
					$msgtemp = "QTD consumo FATURA insuficiente. QTD disponível:'".getMoeda($saldoQTDAComparar)."'| Consumo: '".getMoeda($qtdconsumo)."'. $idvoconsumo";
					$msgtemp .= "<br> Valor exato: QTD disponível:'$saldoQTDAComparar'| Consumo: '$qtdconsumo'";						
					throw new excecaoGenerica($msgtemp);
				}else if(!isAtributoValido($saldoVALORAComparar ) || $saldoVALORAComparar < $vlconsumo){
					throw new excecaoGenerica("Saldo consumo FATURA insuficiente. Valor disponível:'".getMoeda($saldoVALORAComparar)."'| Consumo: '".getMoeda($vlconsumo)."'. $idvoconsumo");
				}
			}			
		
		//$vo = new voContratoConsumoItem();
		$retorno[] = $saldoQTDAComparar;
		$retorno[] = $saldoVALORAComparar;
		$retorno[] = $vocontratoitem;
		
		//varDumpAdmin($retorno);
		
		/*$arrayValoresLimites = dominioProjetosCentralIT::getColecaoValoresRestantesAFaturar();
		$vlLimiteAFaturarCentralIT = $vlLimiteAFaturarCentralIT[$cditem];
		
		echo "teste" . $vlLimiteAFaturarCentralIT;		
		
		if($saldoVALORAComparar ){
			
		}*/
		
	return $retorno;
}

function getArrayVlOSNaoFaturadas($levantarExcecao=true, $filtroPrevio = null){
	try{
		$filtro = new filtroManterContratoConsumoItem(false);
		//$vocontratoconsumoitem = new voContratoConsumoItem();
		//$filtro = new filtroManterContratoConsumoItem(false);
		$tpDoc = dominioTpDocConsumo::$CD_DOC_NAO_FATURADO;
		$filtro->tpDocConsumo = $tpDoc;
		if($filtroPrevio != null){
			$filtro->inArea = $filtroPrevio->inArea;
		}
		//$filtro->inArea = $vocontratoconsumoitem->inArea;
		//$filtro->cdItemNivel2 = $vocontratoconsumoitem->cdItemNivel2;
		//$cditem = $filtro->cdItem = $vocontratoconsumoitem->vocontratoeventoitem->cdItem;
		//$sqlote = $filtro->sqLote = $vocontratoconsumoitem->vocontratoeventoitem->sqLote;
		//$filtro->isConsultaSaldoTela()
		//$sqlote = $filtro->sqLote = $vocontratoconsumoitem->vocontratoeventoitem->sqLote;

		//$filtro->cdAtrOrdenacao = voContratoConsumoItem::$nmAtrTpDoc . " ASC ";
		$dbconsumo = new dbContratoConsumoItem();
		$colecao = $dbconsumo->consultarTelaConsultaFiltro($filtro);
		$qtOS = 0;
		$vlOS = 0;

		if(!isColecaoVazia($colecao)){
			foreach ($colecao as $registrobanco){
				$voconsumoitem = new voContratoConsumoItem();
				$voconsumoitem->getDadosBanco($registrobanco);
				$vlOS = $vlOS + $voconsumoitem->vlConsumo;
				$qtOS = $qtOS + $voconsumoitem->qtd;
			}
			$vocontratoitem = new voContratoEventoItem();
			$vocontratoitem->getDadosBanco($registrobanco);
				
			//$vo = new voContratoConsumoItem();
			$retorno[] = $qtOS;
			$retorno[] = $vlOS;
			//$retorno[] = $vocontratoitem;
		}
	}catch (Exception $ex){
		if($levantarExcecao || isUsuarioAdmin()){
			throw $ex;
		}
	}

	return $retorno;
}

function getArrayVlOSFaturadaSaldoNaoUtilizado($filtro, $levantarExcecao=true, $numDoc=null){
	try{		
		//constroi o filtro na mao
		$isSaldoExtraAutorizado = getAtributoComoBooleano($filtro->inAutorizacaoSaldoTotal);
		//varDumpAdmin($isSaldoExtraAutorizado);
		$sqlconector = " AND ";
		$cdItem = $filtro->cdItem;
		if(isAtributoValido($cdItem)){
			$strASubstituir .= $sqlconector . voContratoEventoItem::$nmAtrCdItem ."=$cdItem";
			$sqlconector = " AND ";
		}		
		
		if(!$isSaldoExtraAutorizado){
			$sqLote = $filtro->sqLote;
			if(isAtributoValido($sqLote)){
				$strASubstituir .= $sqlconector . voContratoEventoItem::$nmAtrSqLote ."=$sqLote";
				$sqlconector = " AND ";
			}
			
			$inArea = $filtro->inArea;
			if(isAtributoValido($inArea)){
				$strASubstituir .= $sqlconector . voContratoConsumoItem::$nmAtrInArea ."=$inArea";
				$sqlconector = " AND ";
			}
			
			/*if(isAtributoValido($numDoc)){
				$strASubstituir .= $sqlconector . voContratoConsumoItem::$nmAtrNumDoc ."=$numDoc";
				$sqlconector = " AND ";
			}*/
		}
		
		$STR_SUBSTITUICAO = filtroManter::$CD_CAMPO_SUBSTITUICAO;
		$query = "SELECT SUM(ctcons_qtd) - SUM(QTDFA) AS QTD_SALDO, SUM(ctcons_vlConsumo) - SUM(VLFA) AS VL_SALDO FROM (
				select ctcons_tpdoc,  ctcons_qtd, ctcons_vlConsumo, 0 AS QTDFA, 0 AS VLFA FROM (
				
				SELECT ctcons_tpdoc, SUM(ctcons_qtd) AS ctcons_qtd, SUM(ctcons_vlConsumo) AS ctcons_vlConsumo from contrato_item_consumo
				WHERE ctcons_numdoc IN (SELECT ctcons_numdoc FROM contrato_item_consumo WHERE ctcons_tpdoc = 'FA')
				$STR_SUBSTITUICAO
				group by ctcons_tpdoc
				) TESTE
				WHERE ctcons_tpdoc = 'OS'				
				
				UNION 
				
				select ctcons_tpdoc,  0 ,0 , ctcons_qtd AS QTDFA, ctcons_vlConsumo AS VLFA FROM (
				
				SELECT ctcons_tpdoc, SUM(ctcons_qtd) AS ctcons_qtd, SUM(ctcons_vlConsumo) AS ctcons_vlConsumo from contrato_item_consumo
				WHERE ctcons_numdoc IN (SELECT ctcons_numdoc FROM contrato_item_consumo WHERE ctcons_tpdoc = 'FA')
				$STR_SUBSTITUICAO
				group by ctcons_tpdoc
				) TESTE
				WHERE ctcons_tpdoc = 'FA'
				) TAB";
				
		//$filtro = new filtroManterContratoConsumoItem();
		//$strASubstituir = $filtrotemp->getFiltroAtributosASubstituirComplementar();
		$query = str_replace($STR_SUBSTITUICAO, $strASubstituir, $query);
		
		//varDumpAdmin("analisar filtro saldo extra: " . $strASubstituir);
		$dbconsumo = new dbContratoConsumoItem();
		$colecao = $dbconsumo->consultarEntidade($query, false);
		$registro = $colecao[0];
		$qdtOS = $registro[filtroConsultarContratoConsumoItemSaldo::$nmColQTDSALDO_NAO_FATURADO_OS]; 
		$vlOS = $registro[filtroConsultarContratoConsumoItemSaldo::$nmColVLSALDO_NAO_FATURADO_OS];
		
		$retorno[] = $qdtOS; 
		$retorno[] = $vlOS;
		
		/*echoo("$qdtOS e $vlOS");
		varDumpAdmin($retorno);*/
		
	}catch (Exception $ex){
		if($levantarExcecao || isUsuarioAdmin()){
			throw $ex;
		}
	}

	return $retorno;
}

function isCaracteristicaContrato($vocontrato, $caracteristica){
	//$vocontrato = new vocontrato();
	$inCaracteristicas = $vocontrato->inCaracteristicas;
	if(!isAtributoValido($inCaracteristicas)){
		throw new excecaoAtributoObrigatorio("Para validação das características do termo, o campo específico não pode ser nulo.");
	}
	if(!is_array($inCaracteristicas)){
		$inCaracteristicas = getStringCampoSeparadorComoArray($inCaracteristicas);		
	}
	
	$retorno = existePeloMenosUmItemNoArrayOuString($caracteristica, $inCaracteristicas);
	
	/*varDumpAdmin($caracteristica);
	varDumpAdmin($inCaracteristicas);
	
	throw new excecaoErroSintaxe("CALMA");*/

	return $retorno;
}

function isContratoARPArray($pArray, $levantarExcecao=true){
    $vocontratoInfo = $pArray[0];
    $comARPValida= getAtributoComoBooleano($pArray[1], true);
    $permiteARPPeriodoVigenciaNulo = getAtributoComoBooleano($pArray[2], true);
    
    if(!isContratoValido($vocontratoInfo)){
        if($levantarExcecao){
            throw new excecaoAtributoObrigatorio("Contrato não pode ser nulo para validação de ARP.");
        }
    }
    
    $voarp = $vocontratoInfo->voarp;
    //$voarp = new voARP();
    //$vocontratoInfo = new voContratoInfo();
    $cdorgaogestor = $voarp->cdOrgaoGestor;
    $cdarp = $voarp->cd;
    $anoarp = $voarp->ano;
    if(!isAtributoValido($cdorgaogestor) && !isAtributoValido($cdarp) && !isAtributoValido($anoarp)){
        if($levantarExcecao){
            throw new excecaoAtributoObrigatorio("Informação da ARP é obrigatória para o termo em questão.");
        }
    }    
     
    $retorno = $cdorgaogestor != constantes::$CD_OPCAO_NENHUM_INTEIRO && isAtributoValido($cdarp) && isAtributoValido($anoarp);
    
    if($comARPValida){
        $retorno = $retorno && isARPValida($voarp, true, $permiteARPPeriodoVigenciaNulo);
    }
    
    return $retorno;
}

/**
 * usada na planilha de apostilamento do robô
 * @return string
 */
function getDescricaoTermoDemanda(){	
	$contrato = $voDemandaContrato->voContrato->getCodigoContratoFormatado(true,true);
	if($empresa != null){
		$contrato .= ": ".$empresa;
	}
	
	return "Jorge Ulisses Sobreira Cysneiros";
}

function isTemEmpenhoContrato($votermo){
	return existeEmpenhosContrato($votermo)[0];
}

function temEmpenhoContratoAtributo($votermo){
	$empenho = $votermo->empenho;
	return !(isAtributoValido($empenho) && $empenho == constantes::$CD_OPCAO_NENHUM_INTEIRO);	
}

function existeEmpenhosContrato($votermo){
	//$votermo = new vocontrato();
	$semempenho = !temEmpenhoContratoAtributo($votermo);
	//varDumpAdmin($semempenho);
	if(!$semempenho){
		$colecao = getColecaoEmpenhosContrato($votermo);
		//varDumpAdmin($colecao);
		$temempenho = !isColecaoVazia($colecao);		
	}
	return array($temempenho,$colecao);	
}

function getValorSaldoEmpenhoColecao($colecaoEmpenho){
    $retorno = 0;
    foreach ($colecaoEmpenho as $registrobanco){
        $vocontratoempenho = new voContratoEmpenho();
        $vocontratoempenho->getDadosBanco($registrobanco);
        $valor = $vocontratoempenho->valor;
        if($vocontratoempenho->tipo == dominioTipoContratoEmpenho::$CD_TIPO_NA){
            $valor *= -1;
        }       
        $retorno = somar($retorno, $valor);
        //varDumpAdmin($valor);
    }    
    return $retorno;
}

function getColecaoEmpenhosContrato($votermo, $vocontratoempenhoOpcional=null, $cdugEmpenho=null){
    if($vocontratoempenhoOpcional != null){
        $vocontratoempenho = $vocontratoempenhoOpcional;
    }else{
        $vocontratoempenho = new voContratoEmpenho();
        $vocontratoempenho->vocontrato = clone $votermo;
        $vocontratoempenho->cdUG = $cdugEmpenho;
    }    
	$filtro = new filtroManterContratoEmpenho(false);	
	$filtro->vocontratoempenho = $vocontratoempenho;
	
	$dbcontratoempenho = new dbContratoEmpenho();	
	
	$order = voContratoEmpenho::$nmAtrAno . " ASC,";
	$order .= voContratoEmpenho::$nmAtrCdUG . " ASC,";
	$order .= voContratoEmpenho::$nmAtrCd . " ASC";	
	$filtro->cdAtrOrdenacao= $order;
	
	$colecao = $dbcontratoempenho->consultarTelaConsultaFiltro($filtro);	
	return $colecao;	
}

function validarEmpenhosContrato($vo){
	$iscontratoSemEmpenho = existePeloMenosUmItemNoArrayOuString(dominioTipoContrato::getColecaoConvenios(), $vo->tipo);
	//verifica o que diz o termo
	$termoTemEmpenho = temEmpenhoContratoAtributo($vo);

	$voempenho = new vocontrato();
	$voempenho->copiarChavePrimaria($vo);
	$retornoConsultaEmpenho = existeEmpenhosContrato($voempenho);
	$existeEmpenho = $retornoConsultaEmpenho[0];

	if($iscontratoSemEmpenho){
		if($existeEmpenho){
			throw new excecaoAtributoObrigatorio("Termo indicado não possui empenho.");
		}
	
	}else{
		if($termoTemEmpenho && !$existeEmpenho){
			throw new excecaoAtributoObrigatorio("Não foram encontrados empenhos relacionados. 
					Verifique se foram incluídos na função '".voContratoEmpenho::getTituloJSP()."' OU remova a data de assinatura, e tente novamente.");
		}
		
		if(!$termoTemEmpenho && $existeEmpenho){
			throw new excecaoAtributoObrigatorio("Termo indicado não possui empenho. Remova os empenhos relacionados ou indique existência de empenho na função '".vocontrato::getTituloJSP()."'.");
		}	
	}	
}

/**
 *
 * @param string $pArray
 */
function getContratoHTMLArray($pArray){
	$vocontrato = $pArray[0];
	$arrayCssClass = $pArray[1];
	$arrayJavaScript = $pArray[2];
	//$indiceContrato = $pArray[3];
	$indiceContrato = null;
		
	$isExibirContratadaSePreenchido = getAtributoComoBooleano($pArray[4], true);

	$comChaveCompletaSeNulo = $pArray[5];
	$pIsAlterarDemanda = $pArray[6];
	$pcomChaveCompleta = $pArray[7];
	$arrayComplementoHTML = $pArray[8];
	$arrayNmCamposFormularioContrato = $pArray[9];
	$isTpContratoMultiple = $pArray[10];
	$pInAvisoTemDemandaExistenteParaMesmaEspecie = getAtributoComoBooleano($pArray[11]);
	//$htmlInternoOpcional = $pArray[12];
		
	if($arrayNmCamposFormularioContrato == null){
		$pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
		$pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
		$pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
		$pNmCampoCdEspecieContrato = vocontrato::$nmAtrCdEspecieContrato;
		$pNmCampoSqEspecieContrato = vocontrato::$nmAtrSqEspecieContrato;
		$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
	}else{
		//echo "teste";
		$pNmCampoCdContrato = $arrayNmCamposFormularioContrato[0];
		$pNmCampoAnoContrato = $arrayNmCamposFormularioContrato[1];
		$pNmCampoTipoContrato = $arrayNmCamposFormularioContrato[2];
		$pNmCampoCdEspecieContrato = $arrayNmCamposFormularioContrato[3];
		$pNmCampoSqEspecieContrato = $arrayNmCamposFormularioContrato[4];
		$nmCampoDivPessoaContratada = $arrayNmCamposFormularioContrato[5];
	}
		
	$isTpContratoMultiple === true;
	if($isTpContratoMultiple){
		$htmlComboTipo = " multiple ";
		$pNmCampoTipoContrato = $pNmCampoTipoContrato. "[]";
	}

	//var_dump($pNmCampoCdEspecieContrato);
		
	//$vocontrato = new vocontrato();
	if ($vocontrato != null) {
		$tipoContrato = $vocontrato->tipo;
		$cdContrato = $vocontrato->cdContrato;
		$anoContrato = $vocontrato->anoContrato;
		$cdEspecie = $vocontrato->cdEspecie;
		$sqEspecie = $vocontrato->sqEspecie;
	}

	$combo = new select ( dominioTipoContrato::getColecao () );
	$comboEspecie = new select ( dominioEspeciesContrato::getColecao () );
	$selectExercicio = new selectExercicio ();

	$cssTipoContrato = $arrayCssClass [0];
	$cssCdContrato = $arrayCssClass [1];
	$cssAnoContrato = $arrayCssClass [2];
	$cssCdEspecieContrato = $arrayCssClass [3];
	$cssSqEspecieContrato = $arrayCssClass [4];

	if($arrayJavaScript != null){
		$htmlTipoContrato = $arrayJavaScript [0];
		$htmlCdContrato = $arrayJavaScript [1];
		$htmlAnoContrato = $arrayJavaScript [2];
		$htmlCdEspecieContrato = $arrayJavaScript [3];
		$htmlSqEspecieContrato = $arrayJavaScript [4];
	}

	if($arrayComplementoHTML != null){
		$htmlTipoContrato .= $arrayComplementoHTML [0];
		$htmlCdContrato .= $arrayComplementoHTML [1];
		$htmlAnoContrato .= $arrayComplementoHTML [2];
		$htmlCdEspecieContrato .= $arrayComplementoHTML [3];
		$htmlSqEspecieContrato .= $arrayComplementoHTML [4];
	}

	// parametros para a recuperacao de dados
	$nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;

	$pIDCampoCdContrato = $pNmCampoCdContrato . $indiceContrato;
	$pIDCampoAnoContrato = $pNmCampoAnoContrato . $indiceContrato;
	$pIDCampoTipoContrato = $pNmCampoTipoContrato . $indiceContrato;
	$pIDCampoCdEspecieContrato = $pNmCampoCdEspecieContrato . $indiceContrato;
	$pIDCampoSqEspecieContrato = $pNmCampoSqEspecieContrato . $indiceContrato;

	$strCamposALimparSeparador = $pIDCampoCdContrato . "*" . $pIDCampoAnoContrato . "*" . $pIDCampoTipoContrato;

	//se nao for multiplo, fica no comeco
	$comboTipoContrato = $combo->getHtmlCombo ( $pIDCampoTipoContrato, $pNmCampoTipoContrato, $tipoContrato, true, $cssTipoContrato, false, $htmlTipoContrato.$htmlComboTipo );
	echo getTagHTMLAbreTabela();
	echo "<TR><TD>";
	echo $comboTipoContrato;
	echo "</TD><TD>";
	?>
	Número:
<INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)"
	id="<?=$pIDCampoCdContrato?>" name="<?=$pNmCampoCdContrato?>"
	value="<?php echo(complementarCharAEsquerda($cdContrato, "0", TAMANHO_CODIGOS_SAFI));?>"
	class="<?=$cssCdContrato?>" size="4" maxlength="3" <?=$htmlCdContrato?>>
<?php
	echo "Ano: " . $selectExercicio->getHtmlCombo ( $pIDCampoAnoContrato, $pNmCampoAnoContrato, $anoContrato, true, $cssAnoContrato, false, $htmlAnoContrato );
		
	$nmCamposContrato = array(
			$pIDCampoAnoContrato,
			$pIDCampoCdContrato,
			$pIDCampoTipoContrato,
			$pIDCampoCdEspecieContrato,
			$pIDCampoSqEspecieContrato,
	);	
	
	if($pIsAlterarDemanda)
		$paramAlterarDemanda = "true";
	else
		$paramAlterarDemanda = "false";
			
	//echo !$pcomChaveCompleta?"chave completa false":"true";
	if($pcomChaveCompleta){
	?>
		<br>
		<INPUT type="text" id="<?=$pIDCampoSqEspecieContrato?>" name="<?=vocontrato::$nmAtrSqEspecieContrato?>" value="<?=$sqEspecie;?>"  class="<?=$cssSqEspecieContrato?>" size="3" maxlength=2 <?=$htmlSqEspecieContrato?>> º
		<?php				
		//cria o combo
		$combo = new select(dominioEspeciesContrato::getColecao());
		echo $combo->getHtmlCombo($pIDCampoCdEspecieContrato, $pNmCampoCdEspecieContrato, $cdEspecie, true, $cssCdEspecieContrato, false, $htmlCdEspecieContrato);
		
	}else if ($comChaveCompletaSeNulo) {
		
		/*$dbcontrato = new dbContratoInfo();
		$vocontratochave = new vocontrato();
		$vocontratochave = $dbcontrato->consultarPorChaveVO($vocontrato);*/		
		
	?>
		<INPUT type="hidden"
			id="<?=$pNmCampoCdEspecieContrato.$indiceContrato?>"
			name="<?=$pNmCampoCdEspecieContrato?>"
			value="<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;?>">
		<INPUT type="hidden"
			id="<?=$pNmCampoSqEspecieContrato.$indiceContrato?>"
			name="<?=$pNmCampoSqEspecieContrato?>" value="1">
	<?php	
	}
		
	$jsComplementarBorracha = "var campotemp = getElementByIdValido('$nmCampoDivPessoaContratada');if(campotemp!=null){campotemp.innerHTML='';}";
	echo getBorracha($nmCamposContrato, $jsComplementarBorracha);
	
	if($isExibirContratadaSePreenchido){
		echo "<div id='$nmCampoDivPessoaContratada'>";
		
		if ($vocontrato != null && $vocontrato->anoContrato != null) {
			
			if($vocontrato->cdEspecie == null){
				$vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;			
			}
			if($vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
				$vocontrato->sqEspecie = 1;
			}
			
			$chaveContrato = $vocontrato->getValorChaveHTML ();		
			echo getDadosContratada ( $chaveContrato );		
		}
		echo "</div>";
	}
	echo "</TD></TR>";
	echo getTagHTMLFechaTabela();
}

function getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, $id){
	return $id. constantes::$CD_CAMPO_SEPARADOR . $chaveitem;
}

/**
 * 
 * @param voContratoEventoItem $voAtual
 * @param voContratoEventoItem $voitemAtualizado
 * @param voContratoEventoItem $voitemMATERAtualizado
 * @param array $colecaoPercentuaisPorItem
 * @param string $js
 * @param number $tamCampoMoeda
 * @return string
 */
function getHTMLInfoHiddenItemContrato($voAtual, $voitemAtualizado, $voitemMATERAtualizado, $colecaoPercentuaisPorItem, $js, $tamCampoMoeda = 15){	
	$chaveitemisolado = $voAtual->getValorChaveItemIsolado ();
	$chaveitem = $voAtual->getValorChaveItemIsolado ( "_" );
	
	$qtdOriginal = $voitemAtualizado->qtd;
	$vlOriginal = $voitemAtualizado->vlItem;
	$vlUnitarioOriginal = $voitemAtualizado->vlUnitario;	
	
	$arrayPercentuais = $colecaoPercentuaisPorItem [$chaveitemisolado];
	$vlPercenAcrescimoUsado = $arrayPercentuais [0];
	$vlPercenSupressaoUsado = $arrayPercentuais [1];
	//$vlsimuladoitem = floatval ( $vlPercenAcrescimoUsado ) - floatval ( $vlPercenSupressaoUsado );
	
	$idVlReferenciaMater = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$ID_REQ_VlReferenciaMater);
	$idVlReferenciaAtual = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$ID_REQ_VlReferenciaAtual);	
	$idVlItemMaterAtualizado = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idVlItemMaterAtualizadoHidden);
	$qtdItemMaterAtualizado = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idQTDItemMaterAtualizadoHidden);
	$idVlAtual = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idVlItemAlteradoHidden);
	$idVlAtualAcresOpcional = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idVlItemAcrescidoOpcional);
	$idQTDAtual = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idQTDItemAlteradoHidden);
	$idQTDAtualAcresOpcional = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idQTDItemAcrescidoOpcional);
	
	$idCampoQtd = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idQTDItemHidden);
	$idCampoVU = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idVlUnitItemHidden);
	$idCampoFa = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idFatorItemHidden);
	$idVlItem = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idVlItemHidden);
	
	//$nmclassTD = "tabeladadosdestacado";
	$nmclassTD = "tabeladados";
	$dadosSimulacao = "<TR class=dados>";
	$dadosSimulacao .= "\n" . getInputHidden ( $idVlItemMaterAtualizado, $idVlItemMaterAtualizado, getMoeda ( $voitemMATERAtualizado->vlItem, 4 ) );
	$dadosSimulacao .= "\n" . getInputHidden ( $qtdItemMaterAtualizado, $qtdItemMaterAtualizado, getMoeda ( $voitemMATERAtualizado->qtd, 4 ) );
	$dadosSimulacao .= "\n" . getInputHidden ( $idVlReferenciaMater, $idVlReferenciaMater, getMoeda ( $voitemMATERAtualizado->getQTDRelativaPercentual (), 4 ) );
	$dadosSimulacao .= "\n" . getInputHidden ( $idVlReferenciaAtual, $idVlReferenciaAtual, getMoeda ( $qtdOriginal) );
	$dadosSimulacao .= "\n" . getInputHidden ( $idVlItem, $idVlItem, getMoeda ( $vlOriginal, 4) );		
	$dadosSimulacao .= "\n" . getInputHidden ( $idCampoQtd, $idCampoQtd, getMoeda ( $qtdOriginal, 4) );
			
	$idPercentual = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idPercentualItemHidden);
	$idPercAnteriorAcres = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idPercentualAcresItemHidden);
	$idPercAnteriorSupres = getChaveItemContratoCampoHiddenDetAcrescimo($chaveitem, voContratoEventoItem::$idPercentualSupresItemHidden);
	$tammenor = 8; 
	
	//$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>$chaveitemisolado</TD>\n";
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>".getTextoHTMLNegrito($voAtual->cdItem)."</TD>\n";
	
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>"
			. "Supr/Acrés(Opcional):" . getInputText ( $idQTDAtualAcresOpcional, $idQTDAtualAcresOpcional, "", "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, "$js" )
			. "|Item:" . getInputText ( $idQTDAtual, $idQTDAtual, getMoeda ($qtdOriginal), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, $js )
			. "</TD>\n";
	
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>" . getInputText ( $idCampoVU, $idCampoVU, getMoeda ( $vlUnitarioOriginal, 4 ), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, $js ) . "</TD>\n";
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>" . getInputText ( $idCampoFa, $idCampoFa, getMoeda ( $voAtual->fator ), "camponaoobrigatorioalinhadodireita", $tammenor, null, $js ) . "</TD>\n";	
 
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>"
					. "Supr/Acrés(Opcional):" . getInputText ( $idVlAtualAcresOpcional, $idVlAtualAcresOpcional, "", "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, "$js" )
					. "|Item:" . getInputText ( $idVlAtual, $idVlAtual, getMoeda ( $vlOriginal, 4 ), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, "$js" )	
					. "</TD>\n";
	
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>" . getInputText ( $idPercentual, $idPercentual, getMoeda ( $vlsimuladoitem ), "camporeadonlyalinhadodireita", $tammenor, null, "readonly" ) . "</TD>\n";		
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>" . getInputText ( $idPercAnteriorAcres, $idPercAnteriorAcres, getMoeda ( $vlPercenAcrescimoUsado ), "camporeadonlyalinhadodireita", $tammenor, null, "readonly" ) . "</TD>\n";
	$dadosSimulacao .= "<TD class='$nmclassTD' nowrap>" . getInputText ( $idPercAnteriorSupres, $idPercAnteriorSupres, getMoeda ( $vlPercenSupressaoUsado ), "camporeadonlyalinhadodireita", $tammenor, null, "readonly" ) . "</TD>\n";
	$dadosSimulacao .= "</TR>";	
	
	return $dadosSimulacao;
}

/**
 * consulta de emails da gestao contratual
 * @param vocontrato $vocontrato
 * @param array $registroemails
 * @return string[]
 */
function getEmailGestaoContratoArray($vocontrato, $registroemails=null){
	if($registroemails == null){
		$filtro = new filtroConsultarContratoConsolidacao(false);
		$filtro->vocontrato = $vocontrato;
		$db = new dbContratoInfo();
		$colecao = $db->consultarTelaConsultaConsolidacao($filtro);
		if(isColecaoVazia($colecao)){
			throw new excecaoConsultaVazia("Consulta de emails para enviar vazia.");
		}
		$registroemails = $colecao[0];
	}	
			
	//varDumpAdmin($registroemails);	
	
	$emailFiscal = $registroemails[filtroConsultarContratoConsolidacao::$NmColEmailFiscal];
	$emailGestor = $registroemails[filtroConsultarContratoConsolidacao::$NmColEmailGestor];
	$emailGestorAlternativo = $registroemails[voContratoInfo::$nmAtrEmailsAlternativosGestao];
	//para o caso de ser mais de um email cadastrado
	//$arrayEmailGestor = explode(";", $emailGestor);
	$arrayEmailGestor = getEmailArrayFormatado($emailGestor);
	if(isAtributoValido($emailFiscal)){
		$arrayEmailFiscal = getEmailArrayFormatado($emailFiscal);
		$arrayEmailGestor = array_merge($arrayEmailGestor, $arrayEmailFiscal);
	}
	$arrayEmailGestorAlter = getEmailArrayFormatado($emailGestorAlternativo);
	$isEmailGestorValidoAlter = isAtributoValido($arrayEmailGestorAlter) && !isColecaoVazia($arrayEmailGestorAlter);
	$isEmailGestorValido = isAtributoValido($emailGestor) && !isColecaoVazia($arrayEmailGestor);
	
	if($isEmailGestorValidoAlter){
		$arrayEmailGestor = array_merge($arrayEmailGestor, $arrayEmailGestorAlter);
	}
	
	if(!$isEmailGestorValido){
		$msg = "<br><br><u><b>Contrato SEM E-MAIL VÁLIDO para o Gestor.</b></u> ".$vocontrato->getMensagemRetornoTelaSucesso() .".";
		throw new excecaoGenerica($msg);
	}else{
		//se o alerta for valido, acrescenta o e-mail do gestor
		if(!voMensageria::$ENVIAR_EMAIL_GESTOR_CONTRATO){
			$msg .= "<br><br><u><b>Encaminhamento ao gestor desativado. Entre em contato com o ".voMensageria::$EXCELENTISSIMO_SR_DOUTOR."</b></u>.";
			throw new excecaoGenerica($msg);
		}		
	}
	
	return $arrayEmailGestor;	
}


function getDadosContratoCalculoReajuste(){
	$dataSolicitacaoHtml = getAtributoHTMLGETouPOST(filtroManterContrato::$nmAtrDtVigencia);
	$ano = getAtributoHTMLGETouPOST(vocontrato::$nmAtrAnoContrato);
	$cd = getAtributoHTMLGETouPOST(vocontrato::$nmAtrCdContrato);
	$tipo = getAtributoHTMLGETouPOST(vocontrato::$nmAtrTipoContrato);
	
	if(!isAtributoValido($dataSolicitacaoHtml)){
		$dataSolicitacaoHtml = getDataHoje();
	}

	$filtro = new filtroManterContrato(false);
	$filtro->anoContrato = $ano;
	$filtro->cdContrato = $cd;
	$filtro->tipo = $tipo;
	
	$filtro->dtVigencia = $dataSolicitacaoHtml;
	$filtro->cdEspecie = dominioEspeciesContrato::getColecaoFiltroContratoConsolidacao();
	$filtro->voPrincipal = new vocontrato();

	$filtro->isTpVigenciaMAxSq = true;
	//$filtro->isRetornarQueryCompleta = true;
	$filtro->inDesativado = constantes::$CD_NAO;

	$dbcontrato = new dbcontrato();
	//$colecao = $dbcontratoinfo->consultarTelaConsulta(array($filtro));
	$colecao = $dbcontrato->consultarFiltroManterContrato($filtro);
	
	//var_dump($colecao);
	return $colecao;
}

function getPeriodoCalculoIndiceReajuste($dtBasehtml){
	//$anoInicioVigencia = getAnoData($dtInicioVigenciaTermo);	
	$anoInicioVigencia = getAnoData($dtBasehtml);	
	$mesBase = getMesData($dtBasehtml);
	
	//ano do inicio do calculo do reajuste sera sempre o ano anterior do ano da dt de solicitacao, SALVO SE O MES BASE FOR JANEIRO
	//$anoinicio = $anoSolic-1;
	//$anofim = $anoSolic;
	$anoinicio = $anoInicioVigencia-1;	
	$anofim = $anoInicioVigencia;
	
	if($mesBase == 1){
		$anoinicio = $anofim;
	}
		
	$dtinicio = getDataAnoDiferente($dtBasehtml, $anoinicio, true);		
	//retrocede 1 mes
	$mesfim = $mesBase-1;
	$anoDataBase = $anofim;
	//echo " $mesfim e $anoDataBase";
	if($mesfim == 0){
		$mesfim = 12;
		//verificar quando deve somar o ano base
		//$anoDataBase++;
		//se a proposta eh em janeiro, o ano do periodo nao muda
		$anofim = $anoinicio;
	}
	$dtfim = getDataMesDiferente($dtBasehtml, $mesfim);	
	$dtfim = getDataAnoDiferente($dtfim, $anofim, true);

	$retorno = "$dtinicio a $dtfim";
	return array($retorno, $anoDataBase, "01/$dtinicio", "01/$dtfim");
}

function getObsPeriodoReajusteContrato($array){
	$votermovigente = $array[0];
	$dtSolicitacao = $array[1];
	$dtBaseReajuste = $array[2];
	$dtBaseReajustehtml = getData($dtBaseReajuste);
	
	//$votermovigente = new vocontrato();
	$dtInicioPedidoReajusteTAVigente = $votermovigente->dtVigenciaInicialSQL; 
	$dtInicioPedidoReajusteTAVigenteHTML = getData($dtInicioPedidoReajusteTAVigente);

	$dtFimPedidoReajusteTAVigenteHTML = getData($votermovigente->dtVigenciaFinalSQL);
	$dtLimiteTAAnteriorHTML = somarOuSubtrairDias($dtInicioPedidoReajusteTAVigenteHTML, 1, "-", false);		
	
	if(isAtributoValido($dtInicioPedidoReajusteTAVigenteHTML)){
	    $qtMeses = getQtdMesesEntreDatas($dtInicioPedidoReajusteTAVigenteHTML, $dtFimPedidoReajusteTAVigenteHTML);
	    //varDumpAdmin($qtMeses);
	    if($qtMeses > 12){
	        //pega o ultimo ano do termo, considerando ser ele vigente por mais de 12 meses
	        $anoSolic = getAnoData($dtFimPedidoReajusteTAVigenteHTML)-1;
	    }else{
	        //pega a data de inicio considerando ser o termo menor que 12 meses
	       $anoSolic = getAnoData($dtInicioPedidoReajusteTAVigenteHTML);
	    }
	    //$votermovigente = new vocontrato(); 
	    $existeTermoVigentenaDataInicial = !isDataFimMaiorDataInicio($votermovigente->dtVigenciaFinal, $dtBaseReajuste);
	    if($existeTermoVigentenaDataInicial){
	        $texto .= isPedidoReajusteTempestivoAno($votermovigente, $dtSolicitacao, $dtBaseReajuste, $anoSolic-1)[1];
	        $conector = "<br><br>";
	    }else{
	        $anoSolic--;
	    }
	    
	    $texto .= $conector.isPedidoReajusteTempestivoAno($votermovigente, $dtSolicitacao, $dtBaseReajuste, $anoSolic)[1];
	    $texto .= "<br><br>".isPedidoReajusteTempestivoAno($votermovigente, $dtSolicitacao, $dtBaseReajuste, $anoSolic+1)[1];
	}	
	
	return $texto;
}

/**
 * 
 * @param vocontrato $votermovigente
 * @param string $dtSolicitacao
 * @param string $dtBaseReajuste
 * @param string $ano
 * @return boolean[]|string[]
 */
function isPedidoReajusteTempestivoAno($votermovigente, $dtSolicitacao, $dtBaseReajuste, $ano){	
	if($votermovigente != null && isAtributoValido($dtSolicitacao) && isAtributoValido($ano)){
		$dtBaseReajustehtml = getData($dtBaseReajuste);
		$anoSolic = getAnoData($dtSolicitacao);
		$anoSolicNegrito = getTextoHTMLNegrito($anoSolic);
		
		//pega a data base para o ano em questao		
		$dtBaseAnoReajuste = getDataAnoDiferente($dtBaseReajustehtml, $ano);
		
		$vocontratoaconsultar = clone $votermovigente;
		//consulta o termo vigente quando a data base foi contemplada
		$array = array($vocontratoaconsultar, $dtBaseAnoReajuste, true, false, false, false, false, true, true, false, true);
		$recordset = getContratoVigentePorArray($array,false);
		
		$dtInicioPedidoReajusteTAVigente = getDataHoje(true);
		$dtFimPedidoReajusteTAVigenteHTML = getData($dtInicioPedidoReajusteTAVigente);
		//varDumpAdmin($dtFimPedidoReajusteTAVigenteHTML);
		
		if(!isColecaoVazia($recordset)){
			$registrovigente = $recordset[0];
			$votermovigente = vocontrato::getVODeRegistroBanco($registrovigente);
			//$votermovigente = new vocontrato();
			$periodoTermoVigente = $votermovigente->dtVigenciaInicial . " a " . $votermovigente->dtVigenciaFinal;
			$periodoTermoVigente = " ($periodoTermoVigente)";
			$dstermovigente = $votermovigente->getMensagemRetornoTelaSucesso() . $periodoTermoVigente;
			$dtInicioPedidoReajusteTAVigente = $votermovigente->dtVigenciaInicialSQL;
			$dtFimPedidoReajusteTAVigenteHTML = getData($votermovigente->dtVigenciaFinalSQL);
		}		
		//varDumpAdmin($dtInicioPedidoReajusteTAVigente);
		
		$dtInicioPedidoReajusteTAVigenteHTML = getData($dtInicioPedidoReajusteTAVigente);
		$dtLimiteTAAnteriorHTML = somarOuSubtrairDias($dtInicioPedidoReajusteTAVigenteHTML, 1, "-", false);
		
		//$arraytemp = getPeriodoCalculoIndiceReajuste($dtBaseAnoReajuste, $dtSolicitacao, $dtInicioPedidoReajusteTAVigenteHTML);
		$arraytemp = getPeriodoCalculoIndiceReajuste($dtBaseAnoReajuste);
				
		$periodo = $arraytemp[0];
		$anoDataBaseReajuste = $arraytemp[1];				
		
		$isPedidoTempestivoPRORROG = isDataFimMaiorDataInicio($dtSolicitacao,$dtFimPedidoReajusteTAVigenteHTML, true);
		//de acordo com a nova lei, o contratado tem mais 12 meses a partir do direito adquirido para postular o reajuste
		//CONFIRMAR!!!
		$isPedidoTempestivoMais12Meses = isDataFimMaiorDataInicio($dtSolicitacao,somarOuSubtrairMesesHTML($dtFimPedidoReajusteTAVigenteHTML, 12), true);				
		$isPrazoReajusteCompleto = isDataFimMaiorDataInicio($dtBaseAnoReajuste, getDataHoje(), true);
		
	}else{
		throw new excecaoGenerica("Para determinar tempestividade do pedido de reajuste, informe os campos necessários.");
	}
	
	if(isAtributoValidoNenhum($dstermovigente)){
	    $dstermovigente = getTextoHTMLNegrito($dstermovigente);
	    $msg = "Para o decurso ". ($ano-1) . "-" . getTextoHTMLNegrito($ano) 
	           . ", tendo como termo vigente $dstermovigente na data BASE "
			        . getTextoHTMLNegrito($dtBaseAnoReajuste) .":";
	    $conector = "<br>";
	    
	    //a lei exige em regra 12 meses da data base
	    //varDumpAdmin("$dtBaseReajustehtml, $dtFimPedidoReajusteTAVigenteHTML");
	    $isPassado12Meses = getQtdMesesEntreDatas($dtBaseReajustehtml, $dtFimPedidoReajusteTAVigenteHTML) >= 12;	    
	    $isPedidoTempestivo = $isPassado12Meses && ($isPedidoTempestivoPRORROG || $isPedidoTempestivoMais12Meses);
	    $permitecalculoreajuste = $isPrazoReajusteCompleto && $isPedidoTempestivo;
	    
	    if($isPedidoTempestivo){
	        if($permitecalculoreajuste){
	            $periodo = getTextoHTMLNegrito($periodo);
	            $msgtemp = "=> o período de cálculo do índice será: de $periodo , concedido a partir da data base acima indicada.";
	            $msgtemp = getTextoHTMLDestacado($msgtemp , "blue");
	            $msg .= $conector . $msgtemp;
	            
	            $dt1 = $arraytemp[2];
	            $dt2 = $arraytemp[3];
	            try {	                
	                $arrayTemp = getArrayColecaoContratoExecucaoItens($votermovigente, true, true, array(null,$dt1,$dt2));
	                $arrayReajusteDetalhes = $arrayTemp[3];
	                $vlPercentualReajuste = $arrayReajusteDetalhes[0];
	                $textoReajusteOpcional = $arrayReajusteDetalhes[1];
	                $temIndiceReajusteSimulacao = isAtributoValido($vlPercentualReajuste);
	                if($temIndiceReajusteSimulacao){
	                    $msg .= $conector . getMsgHTMLErro("ÍNDICE OBTIDO EM SIMULAÇÃO:") . getMsgHTMLSucesso("$textoReajusteOpcional ");
	                }	                
	            } catch (Exception $e) {
	                $msg .= $conector . getMsgHTMLErro($e->getMessage());
	            }
	            	            
	            $conector = "<br>";
	        }else{
	            $msg .= $conector . "Reajuste não permitido.";
	            $conector = "<br>";
	        }
	        
	        if(!$isPedidoTempestivoPRORROG){
	            $msgtemp = "=> ATENÇÃO ao verificar a preclusão do direito nas cláusulas contratuais, posto o encerramento em '$dtFimPedidoReajusteTAVigenteHTML' do termo vinculado ao período informado.";
	            $msgtemp = getTextoHTMLDestacado($msgtemp , constantes::$CD_OPCAO_SEM_COR, false, "yellow");
	            $msg .= $conector . $msgtemp ;
	            $conector = "<br>";
	        }	        
	    }elseif(!$isPrazoReajusteCompleto){
	        $dttemp = getDataAnoDiferente($dtBaseReajustehtml, $ano);
	        $msgtemp = "=> o prazo para reajuste se consuma apenas em $dttemp.";
	        $msgtemp = getTextoHTMLDestacado($msgtemp , constantes::$CD_OPCAO_SEM_COR, false, "yellow");
	        $msg .= $conector . $msgtemp;
	    }else{
	        $msg .= $conector . "Pedido intempestivo.";
	        $conector = "<br>";
	    }
	}else{
	    $msg = "Para o decurso ". ($ano-1) . "-" . getTextoHTMLNegrito($ano) . ", NÃO há termo vigente na data BASE ". getTextoHTMLNegrito($dtBaseAnoReajuste);
	}
		 
	return array($permitecalculoreajuste, $msg);	
}

/**
 * COMPLEMENTAR FUNCAO PARA TODOS OS CASOS
 * A IDEIA EH PERMITIR INCLUSAO DE EVENTOS QUE AINDA NAO FORAM NUMERADOS, para validar as alteracoes de valores do contrato
 * @param string $vocontratoevento
 * @throws excecaoGenerica
 */
function isTpContratoEventoValido($vocontratoevento){ 
	//$vocontratoevento = new voContratoEvento();
	$vocontrato = $vocontratoevento->vocontrato;
	
	if(!isContratoValido($vocontrato, false)){
		//varDumpAdmin($vocontrato);
		throw new excecaoGenerica("As características do termo é campo obrigatório para determinar se seu tipo é permitido!");
	}
	$carac = $vocontrato->inCaracteristicas;
	//$isTermoMater = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER; 
	//$isTermoReajuste = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $carac);
		
	$tipo = $vocontratoevento->tp;
	//varDumpAdmin($vocontratoevento);
	$isEventoMater = $tipo == dominioTipoContratoEvento::$CD_TIPO_MATER;
	//$isEventoReajuste = existeItemNoArrayOuString($tipo, array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()));
	
	//$isReajusteNaoNumerado = $isTermoMater && $isEventoReajuste;
	
	$isReajusteNaoNumerado = isContratoEventoTermoNaoNumerado($vocontratoevento);		
	
	//permite evento para: evento MATER, para evento de acordo com as caracteristicas do termo (se houver), ou por fim se eh reajuste nao numerado 
	$isEventoValido = $isEventoMater || $isReajusteNaoNumerado || dominioCaracteristicasContrato::existeItemArrayOuStrCampoSeparador($tipo,$carac , true);
	
	return $isEventoValido;
	
}

/**
 * ATENCAO: DEVE ESTAR SINCRONIZADO COM O metodo getSQLDataContratoEventoTermoNaoNumerado 
 * @param string $vocontratoevento
 * @return boolean
 */
function isContratoEventoTermoNaoNumerado($vocontratoevento){
	//$vocontratoevento = new voContratoEvento();
	$vocontrato = $vocontratoevento->vocontrato;
	$isTermoMater = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;

	$tipo = $vocontratoevento->tp;
	$isEventoReajuste = existeItemNoArrayOuString($tipo, array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()));

	$retorno = $isTermoMater && $isEventoReajuste;

	return $retorno;
}

/**
 * @deprecated usar isDemandaReajustamentoNaoNumerado
 * @param vocontrato $vocontrato
 * @param voDemanda $vodemanda
 * @return boolean
 */
function isContratoTermoNaoNumerado($vocontrato, $vodemanda){
	//$vocontratoevento = new voContratoEvento();
	//$vodemanda = new voDemanda();
	$isTermoMater = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$carac = $vodemanda->tpDemandaContrato;
	//varDumpAdmin($vodemanda);
	$isEventoReajuste = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $carac);

	$retorno = $isTermoMater && $isEventoReajuste;

	return $retorno;
}

function getSQLIsContratoEventoTermoNaoNumerado($nmtabelaContratoauxiliar=null){
	if(isAtributoValido($nmtabelaContratoauxiliar)){
		$nmtabelaContratoauxiliar = "$nmtabelaContratoauxiliar.";
	}
	$nmtabelaevento = voContratoEvento::getNmTabela();
	$nmColunaDTAssinatura = $nmtabelaContratoauxiliar . vocontrato::$nmAtrDtAssinaturaContrato;
	$sqlBoolean = "$nmtabelaevento.".voContratoEvento::$nmAtrTp . " IN (" . getStringDoArrayComSeparador(array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()), ",") . ")";
	$sqlBoolean = "$sqlBoolean AND $nmtabelaevento." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
	$sqlBoolean = "(($sqlBoolean) OR $nmColunaDTAssinatura IS NULL)";
	$retorno = $sqlBoolean;
	return $retorno;
}

function getSQLDataContratoEventoTermoNaoNumerado(){	
	$nmColunaDTAssinatura = vocontrato::$nmAtrDtAssinaturaContrato;
	/*$nmtabelaevento = voContratoEvento::getNmTabela();
	$sqlBoolean = "$nmtabelaevento.".voContratoEvento::$nmAtrTp . " IN (" . getStringDoArrayComSeparador(array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()), ",") . ")";
	$sqlBoolean = "$sqlBoolean AND $nmtabelaevento." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
	$sqlBoolean = "(($sqlBoolean) OR $nmColunaDTAssinatura IS NULL)";*/
	$sqlBoolean = getSQLIsContratoEventoTermoNaoNumerado();
	$retorno = getSQLCASEBooleano($sqlBoolean, "NOW()", $nmColunaDTAssinatura, $nmColunaDTAssinatura);

	return $retorno;
}

function getCorLinhaTermoNaoNumerado($vocontratoevento, $class="dados"){
	$retorno = $class;
	if(isContratoEventoTermoNaoNumerado($vocontratoevento)){
		$retorno = dominioTipoDemandaContrato::$class_cor_mater;
	}
	//echo $retorno;
	return $retorno;	
}

function getArrayHTMLInfoTermoNaoNumerado($vocontratoevento, $classLinha="dados", $colspan=null){	
	$retorno[] = $istermonaonumerado = isContratoEventoTermoNaoNumerado($vocontratoevento);
	$retorno[] = $cor = getCorLinhaTermoNaoNumerado($vocontratoevento, $classLinha);	
	//echo $cor;	
	if($istermonaonumerado){
		$alertaTermoNaoNumerado = getLinhaHTML(array(getTextoHTMLNegrito("*".vocontrato::$DS_TERMO_NAO_NUMERADO)),$cor,$colspan);
		$retorno[] = $alertaTermoNaoNumerado;
	}	
	return $retorno;
}

function validaValorItemContrato($vocontrato, $levantarExcecao = true, $msgComplementar=null){
	$valido = true;	
	$filtro = new filtroManterContratoEventoItem(false);
	$filtro->voContratoEvento = new voContratoEvento();
	$filtro->voContratoEvento->vocontrato = clone $vocontrato;
	$filtro->setaFiltroConsultaSemLimiteRegistro();
	$dbitem = new dbContratoEventoItem();
	$incarac = $vocontrato->inCaracteristicas;
	
	$isTermoAlteraQTD = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraQuantidade()), $incarac);
	//varDumpAdmin($isTermoAlteraQTD);
	$isTermoAlteraVlUnitario = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $incarac);
	
	$isTermoAlteraValor = $isTermoAlteraQTD || $isTermoAlteraVlUnitario;
	$isTermoAlteraAmbos = $isTermoAlteraQTD && $isTermoAlteraVlUnitario;
	
	if($isTermoAlteraValor){	  		
		$vocontratoeventoatual = getVOContratoEventoPorData($vocontrato, null, false, false, true);
		//traz os dados convertidos pra HTML
		//$vocontrato = new vocontrato();
		if($vocontratoeventoatual == null){
			throw new excecaoGenerica("Inexiste evento, na data consultada, para o termo : " . $vocontrato->getMensagemRetornoTelaSucesso());
		}
		$vocontratoeventoatual->setDadosParaHTML();
		//$vocontratoeventoatual = new voContratoEvento();
		$idEventoAtual = $vocontratoeventoatual->getMensagemRetornoTelaSucesso();
		//a data de referencia vai ser usada abaixo, entao precisa estar no formato html
		$colecaoTermo = $dbitem->consultarTelaConsultaFiltro($filtro);		
			
		//$vocontratoeventoatual = new voContratoEvento();
		if(!$vocontrato->isChavePrimariaIgual($vocontratoeventoatual->vocontrato)){			
			$filtro->voContratoEvento = $vocontratoeventoatual;
			$colecaoAtual = $dbitem->consultarTelaConsultaFiltro($filtro);
			
			$voitem = new voContratoEventoItem();		
			//pega colecao VO com cditem x sqlote
			$colecaoColunasEAtributos = voContratoEventoItem::getColecaoColunasEAtributos();
			$arrayChave = array($colecaoColunasEAtributos[$voitem::$nmAtrSqLote][0], $colecaoColunasEAtributos[$voitem::$nmAtrCdItem][0]);
			$colecaoVOTermo = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoTermo, $voitem, $arrayChave);
			$colecaoVOTermoAtual = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoAtual, $voitem, $arrayChave);
			
			$colecaoCaracteristicaEvento = getColecaoAtributoDeUMAColecaoRegistro($colecaoTermo, filtroManterContratoEventoItem::$nmColInCaracteristicasEvento, array_keys($colecaoColunasEAtributos));
			//varDumpAdmin($colecaoCaracteristicaEvento);
			
			$conector = "";
			//varDumpAdmin($colecaoVOTermo);			
			if(!isColecaoVazia($colecaoVOTermo)){			
				foreach ($colecaoVOTermo as $voitem){				
					$chave = getChaveVOPorArrayAtributos($voitem, $arrayChave);
					$voitematual = $colecaoVOTermoAtual[$chave];
					//$voitematual = new voContratoEventoItem();
					//varDumpAdmin($voitematual);
					$vocontratoeventotemp = $voitematual->vocontratoevento;
					//$vocontratoeventotemp = new voContratoEvento();
					$incaracevento = $colecaoCaracteristicaEvento[$chave];
					//varDumpAdmin($vocontratoeventotemp->toString() . " " . '$incaracevento');
					//varDumpAdmin($incaracevento);
					$isEventoQualitativo = existeItemNoArrayOuString(dominioCaracteristicasContratoEvento::$CD_QUALITATIVO,$incaracevento);
					
					//$voitem = new voContratoEventoItem();
					$qtdTermo = $voitem->qtd;
					$vlTermo = $voitem->vlUnitario;
					if($voitematual != null){
						$cdItemAtual = $voitematual->cdItem;
						$qtdTermoAtual = $voitematual->qtd;
						$vlTermoAtual = $voitematual->vlUnitario;
					}
						
					/*$msgtermo = "QTD: $qtdTermo | VL: $vlTermo";
					$msgtermoatual = "Atualizado:QTD $qtdTermoAtual | VL: $vlTermoAtual";
					$msgFim = "Valor do termo inválido.<br>$msgtermo<br>$msgtermoatual ";*/
					
					if($qtdTermo != $qtdTermoAtual){
						$isAlteraQTD = true; 
					}
					
					//varDumpAdmin(!isAtributoValido($vlTermoAtual));
					$isacrescimoQualitativoItem = false;
					if($vlTermo != $vlTermoAtual){
						//varDumpAdmin("$vlTermo != $vlTermoAtual");
						$isAlteraVlUnitario = true;
												
						if($isEventoQualitativo && !isAtributoValido($vlTermoAtual)){
							//quando o valor do termo atual eh zero, quer dizer que ele nao existia, e passou a existir
							//trata-se portanto de acrescimo qualitativo para o item em questao
							$isacrescimoQualitativo = $isacrescimoQualitativoItem = true;
						}
					}
					
					if($isAlteraQTD || $isAlteraVlUnitario){
						//$voitematual = new voContratoEventoItem();
						//guarda os indicativos de acrescimo qualitativo por item, se existirem
						if(isAtributoValido($cdItemAtual)){
							$arrayItens[$cdItemAtual] = $isacrescimoQualitativo;
						}
					}
				}
			}else{				
				if(isAtributoValido($msgComplementar)){
					$conector = "<br>";
				}
				$msgComplementar .= $conector . getTextoHTMLDestaqueAmarelo("Não ha itens cadastrados para o presente termo.");
			}
			try{
				$conector = "";
				$isAlteraAmbos = $isAlteraQTD && $isAlteraVlUnitario;
				//varDumpAdmin($isTermoAlteraVlUnitario);
				//varDumpAdmin($isAlteraVlUnitario);
				if($isTermoAlteraQTD xor $isAlteraQTD){
					$levantarerro = true;
					$atriberro .= "QTD";
					$conector = " e ";
				}
				
				if($isTermoAlteraVlUnitario xor $isAlteraVlUnitario){
					$levantarerro = true;
					$atriberro .= $conector . "Vl.Unitário";
					$conector = " e ";					
				}
				
				//verifica se eh caso de acrescimo qualitativo para nao levantar o erro indicado
				if($levantarerro && $isacrescimoQualitativo){
					$atriberro .= " " . getTextoHTMLDestaqueAmarelo("(TEM ALTERAÇÃO QUALITATIVA)");
					//verifica se vai levantar o erro para o caso de NAO ser alteracao qualitativa
					foreach ($arrayItens as $cdItemTemp => $booleanQualitativo){
						if(!$booleanQualitativo){
							//quer dizer que nem todos sao acrescimo qualitativo
							//entao tem que levantar a excecao quando o sistema perceber distincao de valores
							$levantarerroFinal = true;
							break;
						}
					}
				}				
								
				//if(isAtributoValido($atriberro)){ 
				if($levantarerroFinal){
					if(!isColecaoVazia($arrayItens)){
						$strItens = getArrayComoStringCampoSeparador(array_keys($arrayItens), ",");
						$strItens = "<br>Itens: ($strItens) ";
					}
					$msgOrientacao = "Há divergência, em relação ao evento atual, do(s) atributo(s) seguinte(s): $atriberro.
							$strItens
							<br>Evento Atual: '$idEventoAtual'
							<br>Verifique se as alterações aos itens foram corretamente registradas, inclusive, se a DATA DE EFEITOS do termo desejado foi corretament informada.<br>";
					
					if(isAtributoValido($msgComplementar)){
						$msgOrientacao .= "<br>$msgComplementar<br>";
					}
					throw new excecaoGenerica($msgOrientacao);
				}
			}catch(Exception $ex){
				$valido = false;
				if($levantarExcecao){
					throw $ex;
				}
			}
		}else{
			$msgOrientacao .= "Termo é o atual. Itens válidos.";
		}
		
	}else{
		$msgOrientacao .= "Termo não altera valor contratual.";
	}		
	
	return array($valido, $msgOrientacao);	
}


function criarArraySaldoFonteColecaoRegistro($colecaoSaldo){	
	if(!isColecaoVazia($colecaoSaldo)){
		foreach ($colecaoSaldo as $registrosaldo){
			$qtdFonteRecurso = $registrosaldo[voContratoConsumoItem::$nmAtrQtd];
			$vlFonteRecurso = $registrosaldo[voContratoConsumoItem::$nmAtrVlConsumo];
				
			$caracteristicas = $registrosaldo[voContratoConsumoItem::$nmAtrInCaracteristicas];
			$isfonteTesouro = isAtributoValido($caracteristicas) && existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, $caracteristicas);
			$isfonteProfisco = isAtributoValido($caracteristicas) && existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, $caracteristicas);
			
			$item = $registrosaldo[voContratoEventoItem::$nmAtrCdItem];
			
			/*if($isfonteTesouro){
				$fonte = dominioCaracteristicasContratoConsumo::$DS_SALDO_TESOURO;				  
			} else if($isfonteProfisco){
				$fonte = dominioCaracteristicasContratoConsumo::$DS_SALDO_PROFISCO;
			}*/				
				
			$colecaoFonte[$item] += $vlFonteRecurso;
			
			//varDumpAdmin($qtdFonteRecurso);
			$qtdConsumoFonte = bcadd($qtdConsumoFonte, $qtdFonteRecurso);
			$vlConsumoFonte = bcadd($vlConsumoFonte, $vlFonteRecurso);			 
		}
		
		foreach ($colecaoFonte as $item => $valor){
			$msgOrienacao .= "[$item] = " . getMoeda($valor) . "<br>";
		}
	}
	
	return array($qtdConsumoFonte, $vlConsumoFonte, $colecaoFonte, $msgOrienacao);	
}

function isContratoNLC($vocontratoinfo, $levantarexcecao=true){
	//$vocontratoinfo = new voContratoInfo();
	$cdprorrog = $vocontratoinfo->inPrazoProrrogacao;
	if(!isAtributoValido($cdprorrog) && $levantarexcecao){
		throw new excecaoAtributoObrigatorio("Não é possível verificar a Lei da contratação posto que o campo 'PrazoPrrog.' não foi preenchido.");
	}
	$colecaoNLC = dominioProrrogacaoContrato::getColecaoNovaLeiLicitacoes();
	
	return existePeloMenosUmItemNoArrayOuString($colecaoNLC, $cdprorrog);
}

/**
 * 
 * @param vocontrato $vo
 * @throws excecaoGenerica
 * @return boolean
 */
function validaApostilamentoEmpenhoSemVigencia($vocontrato, $levantaexcecao = true){
	$caracteristicas  = $vocontrato->inCaracteristicas;
	$isAlteraValorContrato = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraValorContrato()), $caracteristicas);
	$isApost = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
	$naovalidadata = false;
	$isEscopo = getAtributoHTMLGETouPOST(voContratoInfo::$nmAtrInEscopo);
	$isEscopo = getAtributoComoBooleano($isEscopo);
	$isProrrog = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO, $caracteristicas);
	$isProrrogEscopo = $isEscopo && $isProrrog;
	if($isApost && !$isAlteraValorContrato){
		//reajuste permitido ainda que nao tenha contrato vigente se todas as datas forem iguais
		//$vocontrato = new vocontrato();
	    $permiteapostForaVigencia = $isProrrogEscopo || ($vocontrato->dtAssinatura == $vocontrato->dtVigenciaInicial && $vocontrato->dtAssinatura == $vocontrato->dtVigenciaFinal);
		if(!$permiteapostForaVigencia){
			if($levantaexcecao){
				throw new excecaoGenerica("Para apostilamento de empenho fora da vigência, as datas devem ser iguais!");
			}
		}else{
			//dai nao precisa validar data!
			$naovalidadata = true;
			if($levantaexcecao){
				$vocontrato->acrescentarMsgComplementarRetornoTela("Apostilamento de empenho permitido, ainda que para contrato não vigente!");
			}
		}
	}		
	return $naovalidadata;
}

/**
 * compoente atalho das consultas relacionadas ao contato
 * @param vocontrato|array $voContratoRegistro
 * @param boolean $comcontratada
 * @param boolean $semdescricao
 * @param string $separador
 * @param number $dimensaoquadrada
 * @param boolean $comConsolidacao
 * @return string
 */
function getLinkMovimentacoesContrato($voContratoRegistro, $comcontratada=true,$semdescricao=false, $separador="|", $dimensaoquadrada = 17, $comConsolidacao=true){
    $voContrato = new vocontrato();
    $voContratoInfo = new voContratoInfo();
    if($voContratoRegistro instanceof vocontrato){
        $voContrato = $voContratoRegistro;
        $voContratoInfo = $voContrato->getVOContratoInfo();
    }else{        
        //quando for do tipo registro, permite recuperar eventual docSEI relacionado ao contrato
        $cdDocSEI = $voContratoRegistro[voDocumento::$nmAtrCdDocSEI];
        //varDumpAdmin($cdDocSEI);
        $voContrato->getDadosBanco($voContratoRegistro);                
        $voContratoInfo->getDadosBanco($voContratoRegistro);        
    }    
        
	$descricaoIMAGEMMov = "Movimentações";
	$descricaoIMAGEMConso = "Consolidação";
	$descricaoIMAGEMGeral = "Geral";
	$descricaoIMAGEMFornecedor = "Fornecedor";
	$descricaoIMAGEMMensagem = "Mensageria";
	
	if(!$semdescricao){
		$descricaoMov = "Mov.";
		$descricaoConso = "Cons.";
		$descricaoGeral = "Geral";
	}

	$cdcontratada = $voContrato->cdPessoaContratada;
	$comMsgJSContextoSessao = false;
	//varDumpAdmin($cdcontratada);
	if(isAtributoValido($cdcontratada) && $comcontratada){
	    //varDumpAdmin(1);
		$vopessoa = new vopessoa();
		$vopessoa->cd = $cdcontratada;
		//$retorno .= getLinkPesquisaVO($vopessoa, null, "pessoa.png");		

		$arrayimagemlink = array(getURLPesquisaVO($vopessoa), "pessoa.png", null, $descricaoIMAGEMFornecedor, "", true);
		$arrayimagemlink[8] = array($dimensaoquadrada,$dimensaoquadrada);
		$arrayimagemlink[10] = $comMsgJSContextoSessao;
		$retorno .= getImagemLinkArray($arrayimagemlink);				
	}
	
	$arrayRegistro = array($voContrato->getSEIRegistro(), false);
	$arrayRegistro[2] = "sei.png";
	$arrayRegistro[7] = "SEI.Registro";
	$arrayRegistro[9] = array($dimensaoquadrada+1,$dimensaoquadrada+1);
	$arrayRegistro[11] = "imagem-efeito";
	$linkSEIRegistro = getSEIExibicaoPadraoEcontiArray($arrayRegistro);
	 
	if(isAtributoValido($linkSEIRegistro)){
	    $retorno .= $linkSEIRegistro;
	}
	
	//varDumpAdmin(caminho_funcoesHTML);
	$caminhoFuncoes = getCaminhoServidorFuncoes();
	if($comConsolidacao){
	    $arrayimagemlink = array($caminhoFuncoes .voContratoInfo::getNmFuncaoConsolidacao()."/index.php?funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContratoInfo->getValorChaveHTML()
	            , "/" . constantes::$NM_IMAGEM_LOGO_SISTEMA_VERMELHO, null, $descricaoIMAGEMConso, $descricaoConso, '_blank');
	    $arrayimagemlink[8] = array($dimensaoquadrada,$dimensaoquadrada);	
	    $arrayimagemlink[10] = $comMsgJSContextoSessao;
	    $retorno .= $separador . getImagemLinkArray($arrayimagemlink);
	}
	
	$nmPaginaChamada = $_SERVER['PHP_SELF'];
	$isPaginaMovimentacao = existeStr1NaStr2("movimentacao", $nmPaginaChamada);
	
	$importartooltips = false;
	$arrayimagemlink = array($caminhoFuncoes .voContratoInfo::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $voContratoInfo->getValorChaveHTML()
	        , "/".constantes::$NM_IMAGEM_LOGO_SISTEMA_LARANJA, null, $descricaoIMAGEMGeral, $descricaoGeral, true);
	$arrayimagemlink[6] = $importartooltips;	
	$arrayimagemlink[8] = array($dimensaoquadrada,$dimensaoquadrada);
	$arrayimagemlink[10] = $comMsgJSContextoSessao;
	$retorno .= $separador . getImagemLinkArray($arrayimagemlink);
	
	if(!$isPaginaMovimentacao){
	    $arrayimagemlink = array($caminhoFuncoes .vocontrato::getNmTabela()."/movimentacaoContrato.php?funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContrato->getValorChaveHTML()
		        , "/".constantes::$NM_IMAGEM_LOGO_SISTEMA_VERDE, null, $descricaoIMAGEMMov, $descricaoMov, true);
		$arrayimagemlink[8] = array($dimensaoquadrada,$dimensaoquadrada);
		$arrayimagemlink[6] = $importartooltips;
		$arrayimagemlink[10] = $comMsgJSContextoSessao;
		$retorno .= $separador . getImagemLinkArray($arrayimagemlink);
	}
	
	/** TRECHO PARA BUSCAR A ULTIMA MENSAGERIA **/
	    $funcao = voMensageria::$CD_FUNCAO_DETALHAR_ULTIMA_MENSAGERIA; 
	    $chave = $voContratoInfo->getValorChaveHTML();	        
	    $arrayimagemlink = array($caminhoFuncoes . "redirecionamentoVO.php?funcao=$funcao&chave=$chave"
	                , "/message.png", null, $descricaoIMAGEMMensagem, $descricaoMov, true);
	    $arrayimagemlink[8] = array(20,20);
	    $arrayimagemlink[6] = $importartooltips;
	    $arrayimagemlink[10] = $comMsgJSContextoSessao;
	    $retorno .= $separador . getImagemLinkArray($arrayimagemlink);
	    /** TRECHO PARA BUSCAR A ULTIMA MENSAGERIA **/
	    
	    /** TRECHO DOCUMENTO **/
	    $funcao = voDocumento::$CD_FUNCAO_EXIBIR_DOC_SEI;
	    $chave = $voContrato->getValorChaveHTML();
	    $arrayimagemlink = array($caminhoFuncoes . "redirecionamentoVO.php?funcao=$funcao&chave=$chave"
	            , "novomenu/s01.documento.png", null, "Documento", null, "_blank");
	    $arrayimagemlink[8] = array(20,20);
	    $arrayimagemlink[6] = $importartooltips;
	    $linkDoc = getImagemLinkArray($arrayimagemlink);
	    $retorno .= $separador . $linkDoc;	    	    
	    /*$linkDocSEI = getDocExibicaoPadraoEconti($cdDocSEI, false, "novomenu/s01.documento.png", "", "Documento");
	    if(isAtributoValido($linkDocSEI)){
	        $retorno .= $linkDocSEI;
	    }*/	    
	    /** TRECHO DOCUMENTO **/
	    
	    $isDOE = $voContratoInfo->isPublicacaoDOE();//cdRegramentoPL == dominioLeiRegramentoPL::$CD_LEI_8666;
	    if($isDOE){
	        $retorno .= getImagemLink("#", "doe.png", null, "DOE");
	    }
		
	return $retorno;	
}


function isTipoContratoValido($vocontrato, $naovalidadata){
	$datahtmlinclusao = getDataDeDataHoraHTML($vocontrato->dhInclusao);
	//$vocontrato = new vocontrato();
	$isMater = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$tipo = $vocontrato->tipo;
	//var_dump($dtInclusao);
	$isInclusaoMenor2023 = isAtributoValido($datahtmlinclusao) && isDataFimMaiorDataInicio($datahtmlinclusao, "01/01/2023");
	$isInclusaoMenor2025 = isAtributoValido($datahtmlinclusao) && isDataFimMaiorDataInicio($datahtmlinclusao, "10/04/2025");
	$descricao = dominioTipoContrato::getDescricao($tipo);
	$isdescricaodescontinuada = existeStr1NaStr2ComSeparador($descricao, "SUAD*SAFI");
	
	$iscontratodescontinuado = in_array($tipo, dominioTipoContrato::getColecaoContratosDescontinuados()) || $isdescricaodescontinuada;
	if(!$naovalidadata && !$isInclusaoMenor2025 && $isMater && $iscontratodescontinuado){
		throw new excecaoAtributoInvalido("Tipo '".dominioTipoContrato::getDescricao($tipo)."' descontinuado para novos contratos MATER. Utilize aqueles indicados pela gestão.");
	}	
}

/**
 * 
 * @param voentidade $vo
 * @param boolean $isDetalhamento
 * @param string $required
 * @return string
 * @deprecated
 */
function getComponenteCamposSisteasExternos($vo, $isDetalhamento=false, $required="required"){
    return getComponenteCamposSistemasExternos($vo, $isDetalhamento, $required);
}
/**
 * 
 * @param voContratoInfo|vocontrato $vo
 * @param boolean $isDetalhamento
 * @param string $required
 * @return string
 */
function getComponenteCamposSistemasExternos($vo, $isDetalhamento=false, $required="required"){
    $classreadonly = constantes::$CD_CLASS_CAMPO_READONLY;
    $arrayCampoPLPNCP = array(voContratoInfo::$nmAtrPlContratacaoPNCP,voContratoInfo::$nmAtrPlContratacaoPNCP, $vo->plContratacaoPNCP, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 30, 30, true, $isDetalhamento, " $required ");
    $campoPLPNCP = getInputTextArray($arrayCampoPLPNCP);

    $arrayCampoPLPNCP[0] = voContratoInfo::$nmAtrCdPlContratacaoRemessaTCE;
    $arrayCampoPLPNCP[1] = voContratoInfo::$nmAtrCdPlContratacaoRemessaTCE;
    $arrayCampoPLPNCP[2] = $vo->cdPlContratacaoRemessaTCE;    
    $campoPLRemessaTCECd = getInputTextArray($arrayCampoPLPNCP);
    
    $isVOContratoInfo = $vo instanceof voContratoInfo;    
    if(!$isVOContratoInfo){
        //na tela manter contrato
        if($isDetalhamento){
            $campoFundamentacaoLegal .= getTextoHTMLNegrito($vo->fundamentacaoLegal);
            $campoContratoRemessaTCE .= getInputText(vocontrato::$nmAtrIdRemessaTCE, vocontrato::$nmAtrIdRemessaTCE, $vo->idRemessaTCE, $classreadonly);
        }else{
            $campoContratoRemessaTCE .= getInputText(vocontrato::$nmAtrIdRemessaTCE, vocontrato::$nmAtrIdRemessaTCE, $vo->idRemessaTCE, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 10, 10, " $required ");
            $campoFundamentacaoLegal .= getInputText(vocontrato::$nmAtrFundamentacaoLegal, vocontrato::$nmAtrFundamentacaoLegal, $vo->fundamentacaoLegal, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 45, null, " required ");
        }
        
        $arrayBidimensionalLinhaXCelula[] = array(
                "&nbsp;<b>Id.Remessa.TCE</b>:",
                getTextoHTMLTagMouseOver("", "Id. do Instrumento jurídico gerado pelo TCE") . $campoContratoRemessaTCE,
        );
        $arrayBidimensionalLinhaXCelula[] = array(
                "&nbsp;<b>Fundamentação.Legal</b>:",
                getTextoHTMLTagMouseOver("", "Fundamentação legal indicada no termo. Se MATER, indique apenas a LEI aplicada.") . $campoFundamentacaoLegal,
        );
        
    }else{
        //varDumpAdmin("aqui " . $vo->anoContratoEfisco);
        if($isDetalhamento){
            $campoefisco .= getInputText(voContratoInfo::$nmAtrCdContratoEfisco, voContratoInfo::$nmAtrCdContratoEfisco, $vo->getCodigoContratoEfisco(), $classreadonly, 30);
            $campoPEI .= getInputText(voContratoInfo::$nmAtrContratoPEIntegrado, voContratoInfo::$nmAtrContratoPEIntegrado, $vo->contratoPEIntegrado, $classreadonly, 30);
            $campoContratoRemessaTCE .= getInputText(vocontrato::$nmAtrIdRemessaTCE, vocontrato::$nmAtrIdRemessaTCE, $vo->idRemessaTCE, $classreadonly, 30);
            
            //$campoContratoPNCP .= getInputText(voContratoInfo::$nmAtrContratoPNCP, voContratoInfo::$nmAtrContratoPNCP, $vo->contratoPNCP, $classreadonly, 30);
            
            $arrayCampoPNCP = array(voContratoInfo::$nmAtrContratoPNCP,voContratoInfo::$nmAtrContratoPNCP
                    , $vo->contratoPNCP, $classreadonly, 30, 30, true, $isDetalhamento);
            $campoContratoPNCP = getInputTextArray($arrayCampoPNCP);
            
        }else{
            $campoefisco .= getInputText(voContratoInfo::$nmAtrCdContratoEfisco, voContratoInfo::$nmAtrCdContratoEfisco, $vo->getCodigoContratoEfisco(true), constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 30, null, " onkeyup='formatarCampoContratoEfisco(this, event);' $required ");
            $campoPEI .= getInputText(voContratoInfo::$nmAtrContratoPEIntegrado, voContratoInfo::$nmAtrContratoPEIntegrado, $vo->contratoPEIntegrado, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 30, null, " $required ");
            //$campoContratoPNCP .= getInputText(voContratoInfo::$nmAtrContratoPNCP, voContratoInfo::$nmAtrContratoPNCP, $vo->contratoPNCP, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 30, 30, " $required ");
            
            $arrayCampoPNCP = array(voContratoInfo::$nmAtrContratoPNCP,voContratoInfo::$nmAtrContratoPNCP
            , $vo->contratoPNCP, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 30, 30, true, $isDetalhamento, " $required ");
            $campoContratoPNCP = getInputTextArray($arrayCampoPNCP);            
            $campoContratoRemessaTCE .= getInputText(vocontrato::$nmAtrIdRemessaTCE, vocontrato::$nmAtrIdRemessaTCE, $vo->idRemessaTCE, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 30, 30, " $required ");
        }
        
        $arrayBidimensionalLinhaXCelula[] = array(
                "&nbsp;<b>Efisco</b>.Contrato('principal'):",
                getTextoHTMLTagMouseOver("", "Informação encontrada, geralmente, na nota de empenho. " . voContratoInfo::$MSG_FORMATO_CONTRATOEFISCO. ")")
                . $campoefisco
                . getDivHtmlAreaTransferencia("CP", voContratoInfo::$nmAtrCdContratoEfisco, null, null, null, true),
        );

        $copiarPEI = getDivHtmlAreaTransferencia("CP", voContratoInfo::$nmAtrContratoPEIntegrado, null, null, null, true);        
        $arrayBidimensionalLinhaXCelula[] = array(
                "&nbsp;".getHTMLTextoSpan("PEIntegrado.Contrato").":",
                getTextoHTMLTagMouseOver("", "Número do contrato cadastrado no PEIntegrado"). $campoPEI . $copiarPEI,
        );
 
        $arrayBidimensionalLinhaXCelula[] = array(
                "&nbsp;".getHTMLTextoSpan("TCE.Id.Contratação").":",
                getTextoHTMLTagMouseOver("", "Id. do Processo da contratação gerado pelo Remessa TCE, APENAS QUANDO NECESSÁRIO - ex.formato: 60067607") 
                . $campoPLRemessaTCECd
                . getDivHtmlAreaTransferencia("CP", voContratoInfo::$nmAtrCdPlContratacaoRemessaTCE, null, null, null, true)
        );
        $arrayBidimensionalLinhaXCelula[] = array(
                "&nbsp;" . getHTMLTextoSpan("PNCP"),
                "",
        );
        $arrayBidimensionalLinhaXCelula[] = array(
            "&nbsp;Contratação(PL):",
            getTextoHTMLTagMouseOver("", "Processo da contratação gerado pelo PNCP - ex.formato: 10572014001024-1-000001/2025") 
                . $campoPLPNCP
                . getDivHtmlAreaTransferencia("CP", voContratoInfo::$nmAtrPlContratacaoPNCP, null, null, null, true),
        );
        $arrayBidimensionalLinhaXCelula[] = array(
            "&nbsp;Contrato:",
            getTextoHTMLTagMouseOver("", "Contrato gerado pelo PNCP - ex.formato: 10572014001024-2-000001/2025")
                . $campoContratoPNCP
                . getDivHtmlAreaTransferencia("CP", voContratoInfo::$nmAtrContratoPNCP, null, null, null, true),
        );
        
        /*$msgAlternaticaProfisco = " *Ao cadastrar o contrato no PEIntegrado, atentar para o fato de que apenas a modalidade PREGÃO tem o PL processado no sistema.";
        if($vo->tipo != dominioTipoContrato::$CD_TIPO_PROFISCO){
            $msgAlternaticaProfisco = "";
        }*/
    }
    
    //varDumpAdmin($vo->getCodigoContratoEfisco(true));
    return getHTMLTABLE($arrayBidimensionalLinhaXCelula).$msgAlternaticaProfisco;    
}

/**
 * 
 * @param vocontrato $voContrato
 * @return boolean
 */
function isTermoAutonomo($voContrato){
    $ismater = isMaterContrato($voContrato);
    $isInstrumentoJuridicoAutonomo = $ismater || isTAC($voContrato) || $voContrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;    
    return $isInstrumentoJuridicoAutonomo;
}

function isMaterContrato($voContrato, $voDemanda=null){
    $isDemandaMATER = true;
    if($voDemanda != null){
        $tpDemandaContrato = $voDemanda->tpDemandaContrato;
        $isDemandaMATER = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $tpDemandaContrato);
    }
    
    $retorno = isEspecieContrato($voContrato, dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER) && $isDemandaMATER;
    return $retorno;
}

function isEmailAutoridadeAssinante($email){
    try{
    $array1 = getColecaoUsuariosArrayParam(dominioUsuarioCaracteristicas::$CD_AUTORIDADE_ASSINANTE);
    $array = getColecaoAtributoDeUMAColecaoRegistro($array1, voUsuarioInfo::$nmAtrEmail, null, "mb_strtolower");
    $isemailautoridade = in_array($email, $array);
    }catch (Exception $ex){
        return true;
    }
    return $isemailautoridade;
}
function getRetornoHTMLAssinaturaTermo($numDoc, $trazerUnidadesAbertas=true){    
    try{        
        if(isAtributoValido($numDoc)){
            //$isemailautoridade = isEmailAutoridadeAssinante($email);
            $ret = getDadosSEIAssinaturasDoc($numDoc);
            $stdClassRetornoConsultaDoc = new stdClassSEIRetornoDocumento($ret);            
            $arrayassinaturas = $stdClassRetornoConsultaDoc->Assinaturas;
            $sei = $stdClassRetornoConsultaDoc->sei;            
            
            if(is_array($arrayassinaturas)){
                $arrayassinaturas = ordenarPorDataHoraDecrescente($arrayassinaturas);            
                $dtUltima = $arrayassinaturas[0]->DataHora;
                $email = $arrayassinaturas[0]->Sigla;
                
                $isemailautoridade = true;                     
                //pega a ultima assinatura se for da autoridade assinante encontrada na base econti na funcao usuarios                      
                if(isAtributoValido($dtUltima) && $isemailautoridade){
                    $dtUltima = explode(" ", $dtUltima)[0];
                    if(!isDataValidaHtml($dtUltima)){
                        $dtUltima = null;
                    }                
                }            
            }
            
            $assinaturas = getAssinaturasDocDados($arrayassinaturas);
            //$assinaturas = getAssinaturasDocString($numDoc);
            $retorno = getTextoHTMLDestacado($assinaturas, "blue", false);
            $idText = vocontrato::$ID_REQ_DtUltimaAssinaturaSEI;
            $retorno .= getInputHidden($idText, $idText, $dtUltima);
            
            if($trazerUnidadesAbertas && isAtributoSEIValido($sei)){
                $seiformatadado = getSEIExibicaoPadraoEconti($sei);
                $textoSEI = "<br><br>".getLabelUnidadesEmAberto(" $seiformatadado ") . ":<br>" . getRetornoHTMLSetoresSEI($sei);
                $retorno .= $textoSEI;
            }
        }   
    }catch(Exception $ex){
        $retorno = $ex->getMessage();
    }
    return $retorno;
}

function getRetornoHTMLSetoresSEI($SEI){
    $retorno = "Nenhum";
    try{
        if(isAtributoValido($SEI)){
            //$isemailautoridade = isEmailAutoridadeAssinante($email);
            $dados = getDadosConsultarSEI($SEI);
            //varDumpAdmin($dados);
            $unidadesAberto = $dados->UnidadesProcedimentoAberto;
            if($unidadesAberto != null){
                $retorno = "";
                foreach ($unidadesAberto as $item){
                    //varDumpAdmin($item);
                    $unidade = $item->Unidade;
                    $usuario = $item->UsuarioAtribuicao;
                    $nomeusu = $usuario->Nome;
                    if(isAtributoValido($nomeusu)){
                        $nomeusu = " ($nomeusu)";
                    }
                    $sigla = $unidade->Sigla;
                    //varDumpAdmin($unidadesAberto);
                    $retorno .= $sigla . "$nomeusu<br>";                    
                }
                $retorno = removerUltimaString("<br>", $retorno);
                $retorno = getTextoHTMLDestacado($retorno, "blue", false);
            }
        }
    }catch(Exception $ex){
        $retorno = $ex->getMessage();
    }
    return $retorno;
}

/** 
 * @param vocontrato $vocontrato
 * @param voDemanda $vodemanda 
 * @return boolean
 */
function isTAC($vocontrato, $vodemanda=null){
    $cdespecie = $vocontrato->cdEspecie;
    $tipo = $vocontrato->tipo;
    $retorno = false;
    $retorno = $cdespecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOAJUSTE
            || $tipo == dominioTipoContrato::$CD_TIPO_TAC;
    
            $retorno = $retorno || ($vodemanda != null && $vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC);
    
    return $retorno;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @return boolean
 */
function isConvenioEAFins($vocontrato){
    return dominioTipoContrato::isConvenioEAfins($vocontrato->tipo);
}

/**
 * 
 * @param vocontratoinfo|string $chave
 * @return string
 */
function getHTMLComboClasseObjetoContrato($chavehtmlajax){
    $array = explode("*", $chavehtmlajax);
    $cdClassificacaoContrato = $array[0];
    $cdClasseObjeto = $array[1];
    
    $html = "<b>Não.tem</b>";
    //if(isAtributoValido($cdClassificacaoContrato) && in_array($cdClassificacaoContrato, array_keys(dominioClassificacaoContratoRemessaTCE::getColecaoClassificacaoObjeto()))){
    if(isAtributoValido($cdClassificacaoContrato)){
        $colecao = dominioClassificacaoObjetoObras_Engenharia::getColecaoPorClassificacao($cdClassificacaoContrato);
        if($colecao != null){
            $idclassobjeto = voContratoInfo::$nmAtrCdClasseObjeto;
            $arrayCombo = array(
                    $idclassobjeto,
                    $idclassobjeto,
                    $cdClasseObjeto,
                    true,
                    null,
                    "camponaoobrigatorio",
                    false,
                    ""
            );
            $arrayCombo[14] = dominioClassificacaoObjetoObras_Engenharia::getColecaoOpcaoDesabilitadas();
            $html = dominioClassificacaoObjetoObras_Engenharia::getComboSelect($colecao)->getHtmlComboArray($arrayCombo);
        }
    }
    //$descricaoDiv="teste", $nmDiv="div_generico", $nmfuncaojs=""){
    $html = "|Classe.Objeto(Obra): ". $html;    
    
    return $html;
}

/** 
 * @param voContratoInfo $vocontratoinfo
 * @return string
 */
function exibirHTMLComboClasseObjetoContrato($vocontratoinfo, $nmfuncaojsonchange="", $nmDiv="div_generico"){
    $CHAVEQUERYparam = getChaveAjaxClasseObjetoContrato($vocontratoinfo);
    $retorno .= exibirHTMLAjaxJSDivGenerico($CHAVEQUERYparam, $nmfuncaojsonchange, $nmDiv);    
    return $retorno;
}

function getChaveAjaxClasseObjetoContrato($vocontratoinfo){
    $paramajax = implode("*", array($vocontratoinfo->cdClassificacao, $vocontratoinfo->cdClasseObjeto));
    //pega o nome da funcao atual para ser chamada pelo ajax quando necessario
    $nmfuncao = "getHTMLComboClasseObjetoContrato";
    $FUNCAOQUERY = "&funcao=$nmfuncao";
    $CHAVEQUERYparam = $paramajax . $FUNCAOQUERY;    
    return $CHAVEQUERYparam;
}

function exibirHTMLAjaxJSDivGenerico($chave, $nmfuncaojs="", $nmDiv="div_generico", $descricaoDiv=null, $visivel=true, $comImagem=false){
    //varDumpAdmin($chave);
    $link = getCaminhoServidorFuncoes() . "campoDadosGenerico.php";
    //varDumpAdmin($link);
    if(!isAtributoValido($nmfuncaojs)){
        $nmfuncaojs = "getDadosGenerico_" . $nmDiv;
    }    
    $script = "\n\n
        			function $nmfuncaojs(pNmCampoDiv, chave){
        			    if(isAtributoValido(chave)){
        			        var link = '$link';
                            //alert(chave);
        			        //biblio ajax
        			        getDadosPorChaveGenerica(chave, link, pNmCampoDiv);
        			    }else{
        			        //limpa o campodiv da contratada
        			        limpaCampoDiv(pNmCampoDiv);
        			    }
        			}";
    
    //so chama o ajax se chave for valida
    if(isAtributoValido($chave)){
        $script .= "\n$nmfuncaojs('$nmDiv', '$chave');";
    }    
    
    $script = getTagHtmlJavaScript($script);
    
    if(isAtributoValido($descricaoDiv)){
        $descricaoDiv = "<b>$descricaoDiv</b>:"; 
    }
    
    //getDivHtmlExpansivel($nmDiv, $conteudoDiv=null, $visivel=false, $class = 'campoformulario', $corTexto="red", $comImagem=true){        
    
    $html .= "<br> ".getDivHtmlExpansivel($nmDiv, "", $visivel, null, null, $comImagem). "\n";
    $html .= $script;
    
    return $html;
}

/**
 * 
 * @param vocontrato $votermo
 * @param voContratoInfo $voContratoInfo 
 * @return string[]
 */ 
function getColecaoSistemaExternosContrato($votermo, $voContratoInfo=null){    
    $isPEI = isIncluirSistemaExterno($votermo, $voContratoInfo, constantes::$CD_FUNCAO_PUBLICAR_PEI);
    $isTCe = isIncluirSistemaExterno($votermo, $voContratoInfo, constantes::$CD_FUNCAO_PUBLICAR_TCE);
    $isPNCP = isIncluirSistemaExterno($votermo, $voContratoInfo, constantes::$CD_FUNCAO_PUBLICAR_PNCP);
    
    if($isPEI){
        $retorno[] = constantes::$CD_FUNCAO_PUBLICAR_PEI;
    }
    if($isTCe){
        $retorno[] = constantes::$CD_FUNCAO_PUBLICAR_TCE;
    }
    if($isPNCP){
        $retorno[] = constantes::$CD_FUNCAO_PUBLICAR_PNCP;
    }
    
    if($voContratoInfo == null || !$voContratoInfo->isContratoValido() || !isAtributoValido($voContratoInfo->cdRegramentoPL)){
        $retorno[] = getMsgHTMLErro("|(Sem info.geral)");
    }
    return $retorno;        
}

/**
 * funcao que determina para quais sistemas externos o contrato deve ser enviado
 * @param vocontrato $votermo
 * @param string $funcao
 * @return boolean
 */
function isIncluirSistemaExterno($votermo, $voContratoInfo, $funcao=null){
    if(!isAtributoValido($funcao)){
        $funcao = constantes::$CD_FUNCAO_PUBLICAR_TCE;
    }
    $isDOE = $voContratoInfo != null && $voContratoInfo->isPublicacaoDOE();
    
    $isAdesaoSAD = $votermo->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
    
    //$retorno = !$isAdesaoSAD;
    $retorno = true;
    $temImpactoFinanceiro = !isConvenioEAFins($votermo);
    if($funcao == constantes::$CD_FUNCAO_PUBLICAR_TCE){
        $retornoaux = isIncluirRemessaTCE($votermo);
    }elseif($funcao == constantes::$CD_FUNCAO_PUBLICAR_PEI){
        return $temImpactoFinanceiro;
    }elseif($funcao == constantes::$CD_FUNCAO_PUBLICAR_PNCP){
        return $temImpactoFinanceiro && !$isDOE;
    }else{
        throw new excecaoAtributoInvalido("Sistema Externo '$funcao' não reconhecido para validação de inclusão.");
    }
    
    $retorno = $retorno && $retornoaux;
    
    return $retorno;
}

/**
 * 
 * @param vocontrato $votermo
 * @return boolean
 */
function isIncluirRemessaTCE($votermo){
    $ismater = isMaterContrato($votermo);
    $isAdesaoSAD = $votermo->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
    $inCaracteristicas = $votermo->inCaracteristicas;
    if(!isAtributoValido($inCaracteristicas)){
        throw new excecaoAtributoObrigatorio("As características do termo são de informação obrigatória!", null, $votermo);
    }    
    $isTAC = isTAC($votermo);
    $cdEspecie = $votermo->cdEspecie;

    $isEspecieCadastrarLicon = $ismater|| $isTAC
    || 
    (
      $cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOQUITACAO
        && (
        existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraValorContrato()), $inCaracteristicas)
        || existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia(false, false)),$inCaracteristicas)
        )
    );    
        
    //$iscadastrarlicon = ! $isAdesaoSAD &&  $isEspecieCadastrarLicon && $votermo->anoContrato >= 2013;// && !$isDispensaValorCadastroRemessaTCE;
    $iscadastrarlicon = $isEspecieCadastrarLicon && $votermo->anoContrato >= 2013;// && !$isDispensaValorCadastroRemessaTCE;
        
    return $iscadastrarlicon;
}

function isQtdMesesTermoValido($qtMeses){
    return isAtributoValido($qtMeses) && intval($qtMeses) != 0;
}

/**
 * Soma o valor fornecido ao total acumulado para o lote específico.
 * Retorna o array atualizado com todos os somatórios.
 *
 * @param string $lote O número ou identificador do lote.
 * @param float $valor O valor a ser somado.
 * @return array Um array associativo (Lote => Somatório Total).
 */
function acumularSomaPorLote(string $lote, float $valor, array $somas=null): array
{
    //varDumpAdmin("string $lote, float $valor, array " . toString($somas));
    // O array $somas mantém seu valor entre as chamadas da função.
    //static $somas = [];
    
    // Se o lote já existe no array, soma o novo valor.
    if (isset($somas[$lote])) {
        $somas[$lote] += $valor;        
    }
    // Caso contrário, inicializa o lote com o valor atual.
    else {
        $somas[$lote] = $valor;
    }
    
    //varDumpAdmin("lote $lote Soma " . $somas[$lote]);
    
    return $somas;
}

function getHTMLLinhaLoteTelaPercentuais($sqlote, $sqloteAtual, $arrayLoteMater=null, $arrayLoteAtual=null){
    $classlinha="tabeladadosdestacadoazul";
    $classlinhadireita="tabeladadosdestacadoazulalinhadodireita";
    if($sqlote != $sqloteAtual){
        $titulo = getTextoHTMLDestacado("LOTE " . complementarZerosAEsquerda($sqlote), "white", false);
        $html = "<TR>
            <TD class='$classlinha' colspan=4> &nbsp;$titulo</TD>";
        //varDumpAdmin($arrayLoteAtual);
        if($arrayLoteMater != null){
            $vlLoteMater = $arrayLoteMater[$sqlote];
            $vlLoteAtual = $arrayLoteAtual[$sqlote][0];
            $percentLoteAtual = $arrayLoteAtual[$sqlote][1];            
            $vlLoteMaterStr = getMoeda($vlLoteMater);
            $vlLoteAtualStr = getMoeda($vlLoteAtual);
            
            $percentLoteAtualStr = getMoeda(100*$percentLoteAtual);
            
            $diferenca = $vlLoteAtual-$vlLoteMater;
            $diferencaStr = getMoeda($diferenca);
            //varDumpAdmin($diferenca);
            $isAcrescimo = $diferenca > 0;
            $isSupressao = $diferenca < 0;
            $isNeutro = isZero($diferenca);
            $dsTipo = "(+)";
            if($isSupressao){
                $dsTipo = "(-)";
            }else if($isNeutro){
                $dsTipo = "";
            }
            
            /*varDumpAdmin($vlLoteMater);
            varDumpAdmin($vlLoteAtual);
            varDumpAdmin($diferenca);            
            varDumpAdmin($diferenca/$vlLoteMater);*/
            
            $idItemLoteMaterAtual = getIdComponenteHTMLPorChave($sqlote, voContratoEventoItem::$idCampoVlMATERAtualizadoContrato);
            $idItemLoteAtual = getIdComponenteHTMLPorChave($sqlote, voContratoEventoItem::$idCampoVlAtualContrato);
            
            $dslote = getTextoHTMLDestacado("$dsTipo $diferencaStr ($percentLoteAtualStr %)", "white", false);
            //$vlLoteMaterStr = getTextoHTMLDestacado($vlLoteMaterStr, "white", false);
            //$vlLoteAtualStr = getTextoHTMLDestacado($vlLoteAtualStr, "white", false);
            
            $arraybotaovalor = array($idItemLoteMaterAtual, $idItemLoteMaterAtual, $vlLoteMaterStr, "camporeadonlyalinhadodireita");
            $arraybotaovalor[6] = "readonly";
            $vlLoteMaterStr = getInputTextGenerico($arraybotaovalor);
            
            $arraybotaovalor[0] = $idItemLoteAtual;
            $arraybotaovalor[1] = $idItemLoteAtual;
            $arraybotaovalor[2] = $vlLoteAtualStr;
            $vlLoteAtualStr = getInputTextGenerico($arraybotaovalor);
            
            $html .= "<TD class='$classlinhadireita' halign='rigth' colspan=4> &nbsp;$vlLoteMaterStr</TD>";
            $html .= "<TD class='$classlinhadireita' halign='rigth' colspan=3 nowrap> &nbsp;$dslote</TD>";
            $html .= "<TD class='$classlinhadireita' halign='rigth' colspan=1> &nbsp;$vlLoteAtualStr</TD>";
        }
        $html .= "</TR>";
    }
    return $html;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @return string|array
 */
function consultarDocumentoContrato($vocontrato){
    $filtro = new filtroManterDocumento(false);
    $filtro->vocontrato = $vocontrato;
    $filtro->tp = dominioTpDocumento::$CD_TP_DOC_CONTRATO;
    
    $db = new dbDocumento();
    $colecao = $db->consultarDocumentoDemanda($filtro);
    if(!isColecaoVazia($colecao)){
        $retorno = $colecao[0];
    }
    return $retorno;
}

/**
 * funcao que lista os contratos cujo programa de integridade eh obrigatorio
 * @return vocontrato
 */
function listarContratosProgramaIntegridadeObrigatorio(){
    $filtro = new filtroConsultarContratoConsolidacao(false);
    //$filtro->setCdHistorico("N", $vo);
    $filtro->isValidarConsulta = false;
    $filtro->setaFiltroConsultaSemLimiteRegistro ();
    $filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;
    $filtro->faseDemanda = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_SIM));
    
    $colecaoClassificacaoComTodosEmGeral = dominioClassificacaoContrato::getColecaoComDescricaoTodos();
    $colecaoStdClass = getHashDadosValorProgramaIntegridade();
    $valor = getStdClassExtremo($colecaoStdClass, "vlMinimo", false);
    $filtro->valorInicial = $valor;
    
    $dbprocesso = new dbContratoInfo();
    $nmTabelaContratoInfo = voContratoInfo::getNmTabela();
    $nmTabelaContrato = vocontrato::getNmTabela();
    $nmTabContratoMater = filtroConsultarContratoConsolidacao::$NmTabContratoConsolidado;
    
    $filtro->cdAtrOrdenacao =
    "$nmTabContratoMater." . vocontrato::$nmAtrDtAssinaturaContrato
    . ", $nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato
    . ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato
    . ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato
    ;
    
    $colecao = $dbprocesso->consultarTelaConsultaConsolidacao ($filtro);

    if(!isColecaoVazia($colecao )){        
        echoo("Encontrados para validar " . sizeof($colecao) . " registros:");        
        foreach ($colecao  as $registrobanco){            
            $arrayRet = isContratoProgramaIntegridadeObrigatorioArray($registrobanco, $colecaoStdClass, $colecaoClassificacaoComTodosEmGeral);
            $flag = $arrayRet[0];                        
            if($flag){
                $log = $arrayRet[2];
                $vocontrato = new vocontrato();
                $vocontrato->getDadosBanco($registrobanco);
                echoo($log. "<br>");
                $retorno[] = $vocontrato;	        
            }
        } 
        
        if(!isColecaoVazia($retorno)){
            echoo("HÁ " .sizeof($retorno). " CONTRATOS QUE EXIGEM O PROGRAMA!");
        }
    }else{
        echoo("NÃO HÁ CONTRATOS ENCONTRADOS!");
    }    
    
    return $retorno ;
}

/**
 * 
 * @param vocontrato $vocontrato
 * @param voContratoInfo $vocontratoinfo
 */
function isContratoProgramaIntegridadeObrigatorio($vocontrato, $vocontratoinfo){
    return isContratoProgramaIntegridadeObrigatorioArray(null, null, null, $vocontrato, $vocontratoinfo)[0];    
}
/**
 * @param array $registrobanco 
 * @param $vlAtual string 
 * @return boolean
 */
function isContratoProgramaIntegridadeObrigatorioArray($registrobanco,  $arrayStdClassPIntegridadeOpcional=null, $colecaoClassificacaoComTodosEmGeral = null, $vocontratoopcional=null, $vocontratoinfoopcional=null){
     if(!isAtributoValido($arrayStdClassPIntegridadeOpcional)){
         $arrayStdClassPIntegridadeOpcional = getHashDadosValorProgramaIntegridade();
     }
     if(!isAtributoValido($colecaoClassificacaoComTodosEmGeral)){
         $colecaoClassificacaoComTodosEmGeral = dominioClassificacaoContrato::getColecaoComDescricaoTodos();
     }
     if($registrobanco != null){
         $vocontrato = new vocontrato();
         $vocontrato->getDadosBanco($registrobanco);
         
         $vocontratoinfo = new voContratoInfo();
         $vocontratoinfo->getDadosBanco($registrobanco);
         $vocontratoinfo = $vocontratoinfo->dbprocesso->consultarPorChaveVO($vocontratoinfo);         
     }else{
         if($vocontratoopcional == null || $vocontratoinfoopcional == null){
             throw new excecaoAtributoObrigatorio("Informe o contrato que deseja verificar o programa de integridade!");
         }         
         $vocontrato = clone $vocontratoopcional;
         $vocontratoinfo = clone $vocontratoinfoopcional;
     }
     
     $cdNaturezaServico = $vocontratoinfo->cdClassificacao;
     if(!isAtributoValido($cdNaturezaServico)){
         throw new excecaoAtributoObrigatorio("Informe a natureza do serviço do contrato para verificar o programa de integridade!");
     }
     $stcl = new stdClassContratoProgramaIntegridade();
     $nomesAtributos = voentidade::getAtributosNaoEstaticos($stcl);
     //remove o criterio do valor, que eh o ultimo, ja que a comparacao nao eh igual, e sim maior ou menor que
     array_pop($nomesAtributos);
     $valoresCriterio = array(array($cdNaturezaServico, constantes::$CD_OPCAO_TODOS), $vocontratoinfo->anoContrato);     
     
     $colecaoStdCriterio = getColecaoStdClassPorFiltro($arrayStdClassPIntegridadeOpcional, $nomesAtributos, $valoresCriterio);
     $flag = !isColecaoVazia($colecaoStdCriterio); 
     $isProgramaObrigatorio = false;
     if($flag){
         //verifica o criterio do valor minimo
        foreach ($colecaoStdCriterio  as $stdPrograma){
                 $vlminimo = $stdPrograma->vlMinimo;
                 $atendeCriterioValor = compararFloats($vocontrato->vlGlobalSQL, $vlminimo) != -1;
                 if($atendeCriterioValor){
                     //$stdPrograma = new stdClassContratoProgramaIntegridade();
                     $criterio = "<br>Critério: Natureza.Servico:[" . dominioClassificacaoContrato::getDescricaoStatic($stdPrograma->cdNaturezaContrato, $colecaoClassificacaoComTodosEmGeral). "]"
                    . " Ano:[" . $stdPrograma->ano . "]"
                    . " Valor.Minimo:[" . getMoeda($vlminimo) . "]"
	           ;
	        
	           $dtAssinatura = $vocontrato->dtAssinatura;
    	        $vopessoaContratada = new vopessoa();
    	        $vopessoaContratada->getDadosBanco($registrobanco);
    	        $numDoc = $vopessoaContratada->doc;
    	        $nmPessoa = $vopessoaContratada->nome;
    	        $log .= $vocontrato->getMensagemInfoRegistroTelaSucesso() . " Assinatura: $dtAssinatura ". " Doc.Contratada: " . documentoPessoa::getNumeroDocFormatado($numDoc) . "|$nmPessoa";
    	        $log .= $criterio;
    	        $isProgramaObrigatorio = true;
    	        break;
            }
        }
     }
         
     return array($isProgramaObrigatorio, $colecaoStdCriterio, $log);
}

/**
 * 
 * @param stdClassContratoProgramaIntegridade $stdClassPlanoIntegridade
 * @return string
 */
function getinfoRegistroPlanoIntegridade($stdClassPlanoIntegridade, $colecaoClassificacaoComTodosEmGeral=null){
    if(!isAtributoValido($colecaoClassificacaoComTodosEmGeral)){
        $colecaoClassificacaoComTodosEmGeral = dominioClassificacaoContrato::getColecaoComDescricaoTodos();
    }
    
    if($stdClassPlanoIntegridade != null){    
        //$stdPrograma = new stdClassContratoProgramaIntegridade();
        $criterio = "<br>Critério: Natureza.Servico:[" . dominioClassificacaoContrato::getDescricaoStatic($stdClassPlanoIntegridade->cdNaturezaContrato, $colecaoClassificacaoComTodosEmGeral). "]"
			        . " Ano:[" . $stdClassPlanoIntegridade->ano . "]"
			        . " Valor.Minimo:[" . getMoeda($stdClassPlanoIntegridade->vlMinimo) . "]";
    }
    
    return $criterio;			        
}

/**
 * funcao para estruturar as validacoes necessarias quanto aos valores dos contratos que 
 * devem exigir plano de integridade de acordo com o doc SEI 79932809
 * @return stdClassContratoProgramaIntegridade
 */
function getHashDadosValorProgramaIntegridade(){
    $vl_1 = 10000000;
    $vl_2 = 12232928.10;
    $vl_3 = 6116416.55;
    $vl_4 = 6714890.59;
    $vl_5 = 13429781.18;
    $vl_6 = 7014494.35;
    $vl_7 = 14028988.70;    
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERVICOS_ENGENHARIA;
    $array[1] = 2022;
    $array[2] = $vl_1;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERV_REFORMA_EDIFICIO;
    $array[1] = 2022;
    $array[2] = $vl_1;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO;
    $array[1] = 2022;
    $array[2] = $vl_1;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERVICOS_ENGENHARIA;
    $array[1] = 2023;
    $array[2] = $vl_2;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERV_REFORMA_EDIFICIO;
    $array[1] = 2023;
    $array[2] = $vl_2;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO;
    $array[1] = 2023;
    $array[2] = $vl_2;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERVICOS_ENGENHARIA;
    $array[1] = 2024;
    $array[2] = $vl_3;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERV_REFORMA_EDIFICIO;
    $array[1] = 2024;
    $array[2] = $vl_3;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO;
    $array[1] = 2024;
    $array[2] = $vl_3;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERVICOS_ENGENHARIA;
    $array[1] = 2025;
    $array[2] = $vl_4;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERV_REFORMA_EDIFICIO;
    $array[1] = 2025;
    $array[2] = $vl_4;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO;
    $array[1] = 2025;
    $array[2] = $vl_4;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERVICOS_ENGENHARIA;
    $array[1] = 2026;
    $array[2] = $vl_6;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioClassificacaoContratoRemessaTCE::$CD_SERV_REFORMA_EDIFICIO;
    $array[1] = 2026;
    $array[2] = $vl_6;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = dominioTipoContrato::$CD_TIPO_CONTRATO_GESTAO;
    $array[1] = 2026;
    $array[2] = $vl_6;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);

    //CONTRATOS EM GERAL
    $array[0] = constantes::$CD_OPCAO_TODOS;
    $array[1] = 2025;
    $array[2] = $vl_5;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    $array[0] = constantes::$CD_OPCAO_TODOS;
    $array[1] = 2026;
    $array[2] = $vl_7;
    $retorno[] = new stdClassContratoProgramaIntegridade($array);
    
    return $retorno;
}

/**
 * antigo licon
 * @param vocontrato $votermo
 * @return boolean
 */
function consultarDadosContratoEcontiTCE($votermo){
    $filtro = new filtroManterContratoLicon(false);
    $filtro->anoContrato = $votermo->anoContrato;
    $filtro->cdContrato = $votermo->cdContrato;
    $filtro->tipoContrato = $votermo->tipo;
    $filtro->cdEspecieContrato = $votermo->cdEspecie;
    $filtro->sqEspecieContrato = $votermo->sqEspecie;
    $filtro->cdAtrOrdenacao = voContratoLicon::$nmAtrDhUltAlteracao;
    
    $dbcontratolicon = new dbContratoLicon();
    $colecao = $dbcontratolicon->consultarTelaConsulta(new voContratoLicon(), $filtro);
    return $colecao;
}

function isInclusaoSistemasExternosValida($vocontrato, $voContratoInfo){
    return isInclusaoSistemasExternosValidaArray($vocontrato, $voContratoInfo)[1];
}
/**
 * 
 * @param vocontrato $vocontrato
 * @param voContratoInfo $voContratoInfo 
 * @return boolean
 */
function isInclusaoSistemasExternosValidaArray($vocontrato, $voContratoInfo){
    $isvalida = true;
    $isEspecieCadastrarLicon = isIncluirSistemaExterno($vocontrato, $voContratoInfo);
    if($isEspecieCadastrarLicon){
        $colecao = consultarDadosContratoEcontiTCE($vocontrato);
        $temlicon = !isColecaoVazia($colecao);
        if($temlicon){
            $vocontratolicon = new voContratoLicon();
            $vocontratolicon->getDadosBanco($colecao[0]);
            $situacao = $vocontratolicon->situacao;
            $temliconvalido = in_array($situacao, array_keys(dominioSituacaoContratoLicon::getColecaoIncluidoSucesso()));
        }        
        if(!$temliconvalido){
            $isvalida = false;
        }
    }
    return array($isEspecieCadastrarLicon, $isvalida);
}

/**
 * @param voContratoInfo $vocontratoinfo 
 * @param vocontrato $vocontrato
 */
function getTextoFundamentacaoLegalMater($vocontratoinfo,$vocontrato){
    /*varDumpAdmin($vocontratoinfo);
    varDumpAdmin($vocontrato);*/
    $retorno =  $vocontrato->fundamentacaoLegal;
    
    if(!isAtributoValido($retorno)){
        $colecao = dominioLeiRegramentoPL::getColecaoFundamentacaoLegal($vocontrato);
        if(!isColecaoVazia($colecao)){
            foreach ($colecao as $chave => $descricao){
                $retorno .= "Para a " . getMsgHTMLSucesso(dominioLeiRegramentoPL::getDescricao($chave)) . " pode ser usado ". getMsgHTMLSucesso($descricao) ."<br>";
            }
        }        
    }
    
    return $retorno;
}

/**
 *
 * @param vocontrato $vocontrato
 */
function validarEnvioSistemasExternosPreliminar($votermo,$voContratoInfo, $funcao){
    if(!isAtributoValido($funcao)){
        throw new excecaoGenerica("Indique o sistema externo para publicação!", 0, null, $votermo);
    }
    
    if(!isFuncaoPublicacaoPNCP($funcao) && !isIncluirSistemaExterno($votermo, $voContratoInfo, $funcao)){
        throw new excecaoGenerica("Termo não deve ser enviado ao sistema externo selecionado!<br>Verifique se as características do termo e da demanda estão corretas.", 0, null, $votermo);
    }
}

function getHTMLObjetoContrato($voContrato){
    return  getTextoHTMLEmMoldura($voContrato->objeto, '#e8f5e9');
}

function isTermoPermitePublicacao(vocontrato $vocontrato, voContratoInfo $vocontratoinfo, array $arraySistemasExternos = null){
    $istac = isTAC($vocontrato);        
    $istermospublicacao = !$istac && in_array($vocontrato->cdEspecie, dominioEspeciesContrato::getColecaoTermosPublicacao($vocontrato));    
    
    if($arraySistemasExternos == null){
        $arrayTextoPub = getArrayTextoIndicacaoSistemasExternos(null, $vocontrato, $vocontratoinfo);
        $arraySistemasExternos = $arrayTextoPub[1];
    }
    
    $isTCE = in_array(constantes::$CD_FUNCAO_PUBLICAR_TCE, $arraySistemasExternos);
    $isPNCP = in_array(constantes::$CD_FUNCAO_PUBLICAR_PNCP, $arraySistemasExternos);
    $isdoe = $vocontratoinfo->isPublicacaoDOE();
    
    $istermospublicacao = $istermospublicacao && ($isTCE || $isPNCP || ($isdoe && $vocontrato->cdEspecie != dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO));
    
    return $istermospublicacao;
    
}


?>