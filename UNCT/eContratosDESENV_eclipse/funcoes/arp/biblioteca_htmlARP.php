<?php
require_once (caminho_util . "selectExercicio.php");
require_once (caminho_util . "dominio.class.php");

function getColecaoFiltroManterARP($voarp, $isHistorico=false) {
	$filtro = new filtroManterARP(false);
	$filtro->voARP = $voarp;
	$filtro->setCdHistorico(dominioSimNao::getString($isHistorico), $voarp);
	$db = new dbARP();
	$colecao = $db->consultarTelaConsultaFiltro($filtro);
	//varDumpAdmin($colecao);	
	//throw new excecaoSistemaEmManutencao();
	return $colecao;
}

function getColecaoARPPorDemanda($vodemanda) {
	$voarp = new voARP();
	$voarp->vodemanda = $vodemanda;
	
	return getColecaoFiltroManterARP($voarp);
}

function getHTMLComponenteARPLupa($pArray, $isObrigatorio=false, $isDetalhamento=false, $comdescricaoorgao=true,$isPermiteEdicao=false, $comInformacaoCaracteristicas = true){	
	$vo = $pArray[0];
	if(!($vo instanceof voARP)){
		$registroBancoARP = $pArray[0];
		$vo = voARP::getVODeRegistroBanco($registroBancoARP);
	}
	$NmCampoCdOrgao = $pArray[1];
	$NmCampoDSOrgao = $pArray[2];
	$NmCampoCdARP = $pArray[3];
	$NmCampoAnoARP = $pArray[4];
	$pValorDsOrgao = $pArray[5];
	$comCampoOpcaoNenhumCheckBox = getAtributoComoBooleano($pArray[6]);
	$permiteInclusaoLupa = getAtributoComoBooleano($pArray[7]);
	$comObjeto = getAtributoComoBooleano($pArray[8], true);
	$comCampoComboTEM = getAtributoComoBooleano($pArray[9]);
	$inTemARP = $pArray[10];
	//$pNmCampoHiddenOpcionalOrgaosMultiplos = $pArray[7];	

	$required = "";
	if($isObrigatorio){
		$required = "required";
	}
	
	$class = "camporeadonly";
	if($isPermiteEdicao){
		$class = "camponaoobrigatorio";
	}
	
	$nmCampos = array($NmCampoCdARP,
			$NmCampoAnoARP,
			$NmCampoCdOrgao,
	);	
		
	//$vo = NEW voARP();
	$valueCD = $vo->cdOrgaoGestor;
	$isNenhumSelecionado = $valueCD == constantes::$CD_OPCAO_NENHUM_INTEIRO;
	//echo "ANO" . $vo->ano;
	if(!$isNenhumSelecionado){
	    $ano = $vo->ano;
	    $cd = $vo->cd;
	    if($ano == 0){
	        $ano = "";
	    }
	}
	
	$html .= getInputDadosHTMLCodigoAno($NmCampoAnoARP, $NmCampoCdARP, $ano, $cd, null, $isPermiteEdicao);
	if($comdescricaoorgao){
		$html .= getInputText($NmCampoDSOrgao, $NmCampoDSOrgao, $pValorDsOrgao, $class, null, null, $required);
		$nmCampos[] = $NmCampoDSOrgao;		
	}
	
	$html .= getInputHidden($NmCampoCdOrgao,$NmCampoCdOrgao, $vo->cdOrgaoGestor);
	
	/*if(isAtributoValido($pNmCampoHiddenOpcionalOrgaosMultiplos)){
		$js = "function setDadosOrgaoAConsultar(cd) {
		var pcampoindados = getElementByIdValido('$pNmCampoHiddenOpcionalOrgaosMultiplos');
		pcampoindados.value = cd;
		}";
		
		$js = getTagHtmlJavaScript($js);
		
		$html .= getInputHidden($pNmCampoHiddenOpcionalOrgaosMultiplos, $pNmCampoHiddenOpcionalOrgaosMultiplos);
		$html .= $js;
	}*/	
	
	$idCheck = select::getIDCheckExceto($NmCampoCdOrgao);
	
	if(!$isDetalhamento){
		if($permiteInclusaoLupa){
			$complem = "?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR; 	
		}
		$html .= getLinkPesquisaJS('../' . voARP::getNmTabela() . "/index.php".$complem);		
				
		if($comCampoOpcaoNenhumCheckBox){
			$jsapagar = getJSBorracha($nmCampos, $jscheck);
			$jsatribuirvalornenhum = "if(getElementByIdValido('$idCheck')!=null && getElementByIdValido('$idCheck').checked){getElementByIdValido('$NmCampoCdOrgao').value=".constantes::$CD_OPCAO_NENHUM_INTEIRO. ";}";
			$html .= getInputCampoCheckBox($idCheck, $idCheck, constantes::$CD_OPCAO_NENHUM_INTEIRO, $valueCD, "Nenhum", "onClick=\"javascript:$jsapagar;$jsatribuirvalornenhum\"");
		}
		
		if($comCampoComboTEM){ 
			//include_once(caminho_util. "dominioSimNao.php");
			$comboSimNao = new select(dominioSimNao::getColecao());				
			$html .= " Tem?:";
			$html .= $comboSimNao->getHtmlCombo(filtroConsultarContratoConsolidacao::$ID_REQ_InTemARP,
					filtroConsultarContratoConsolidacao::$ID_REQ_InTemARP,
					$inTemARP, true, "camponaoobrigatorio", false, " ");
			$nmCampos[] = filtroConsultarContratoConsolidacao::$ID_REQ_InTemARP;
		}
		
		$html .= getBorracha($nmCampos);
		
	}else{
	    if($isNenhumSelecionado){
			$html = getInputCampoCheckBox($idCheck, $idCheck, constantes::$CD_OPCAO_NENHUM_INTEIRO, $valueCD, "Nenhum", "disabled");
		}else if(is_null($valueCD)){
			$html = getDetalhamentoHTML($idCheck, $idCheck, constantes::$DS_OPCAO_NENHUM);
		}
		if(isAtributoValido($vo->cd) && $vo->cd != constantes::$CD_OPCAO_NENHUM_INTEIRO){
			//echooAdmin("teste " . $vo->cd);
			$html .= getLinkPesquisaJS('../' . voARP::getNmTabela() . "/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $vo->getValorChaveHTML());
			if($registroBancoARP != null){
				//varDumpAdmin($registroBancoARP);
				$nmEmpresa = $registroBancoARP[vopessoa::$nmAtrNome];
				$html .= getTextoHTMLNegrito($nmEmpresa);
			}
			if($comObjeto){
				//varDumpAdmin($vo);
				//$vo = new voARP();
				$obs = $vo->obs;
				if(isAtributoValido($obs)){
					$chaveARP = $vo->getValorChaveHTML();
					$html .= ":" .truncarStringHTMLComDivExpansivel("div_" . $chaveARP, $obs, 50);
				}
			}				
		}
		//echooAdmin($vo->inCaracteristicas);
		if($comInformacaoCaracteristicas && isAtributoValido($vo->inCaracteristicas)){
			$html .= dominioCaracteristicasARP::getHtmlChecksBoxDetalhamento("", $vo->inCaracteristicas, 1, false);
		}
		//$html .= getLinkTexto("Info.Gerais", "../" .voContratoInfo::getNmTabela()."/detalhar.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $voContratoInfo->getValorChaveHTML(), null, true);
	}
			
	return $html;
}

function getHTMLComponenteARP($pArray, $isObrigatorio=false, $isDetalhamento=false){
	$selectExercicio = new selectExercicio();
	$vo = $pArray[0];
	$NmCampoCdOrgao = $pArray[1];
	$NmCampoDSOrgao = $pArray[2];
	$NmCampoCdARP = $pArray[3];
	$NmCampoAnoARP = $pArray[4];
	$pValorDsOrgao = $pArray[5];
	
	$required = ""; 
	if($isObrigatorio){
		$required = "required";
	}
	
	$html .= "Órgão: <INPUT type='text' id='$NmCampoCdOrgao' name='$NmCampoCdOrgao' 
		        	value='". complementarCharAEsquerda($vo->cdOrgaoGestor, '0', TAMANHO_CODIGOS). "'  class='camporeadonly' size='5' readonly>";
	             
	$html .= "Descrição: " . getDetalhamentoHTML($NmCampoDSOrgao, $NmCampoDSOrgao, $pValorDsOrgao);	            
	if(!$isDetalhamento){
		$html .= getLinkPesquisa('../gestor');
	    $nmCampos = array($NmCampoCdOrgao,
	    		$NmCampoDSOrgao
	            );
	    $html .= getBorracha($nmCampos,'carregaCdProximoARP()');	            	
	            
	    $html .= "Número: <INPUT type='text' onkeyup='validarCampoNumericoPositivo(this)' id='$NmCampoCdARP' name='$NmCampoCdARP'  value='" .complementarZerosAEsquerda($vo->cd) . "'  
				    class='camponaoobrigatorioalinhadodireita' size='6' maxlength='5' $required onBlur='carregaCdProximoARP();'>";
			     
		$html .= "Ano: " . $selectExercicio->getHtmlCombo($NmCampoAnoARP,$NmCampoAnoARP, $vo->ano, true, 'camponaoobrigatorio', false, " onChange='carregaCdProximoARP();' $required ");
	 }else{
	 	$html .= getDetalhamentoHTMLCodigoAno($vo->ano, $vo->cd);
	    $html .= getInputHidden($NmCampoAnoARP,$NmCampoAnoARP, $vo->ano);
	    $html .= getInputHidden($NmCampoCdARP,$NmCampoCdARP, $vo->cd);
	 }
	 
	 $html .= getTagHTMLDIV(voARP::$ID_REQ_PROXIMO_SQ);	

	return $html;
}

/**
 * 
 * @param voARP $voARP
 * @param boolean $permiteInCaracteristicasVazio
 * @return boolean
 */
function isARPValida($voARP, $permiteInCaracteristicasVazio=true, $permitePeriodoVigenciaNulo=true) {
    return isARPValidaArray($voARP, $permiteInCaracteristicasVazio, $permitePeriodoVigenciaNulo);
}

/**
 *
 * @param voARP $voARP
 * @param boolean $permiteInCaracteristicasVazio
 * @return array
 */
function isARPValidaArray($voARP, $permiteInCaracteristicasVazio=true, $permitePeriodoVigenciaNulo=true) {
    //varDumpAdmin($voARP);
    if(!isAtributoValido($voARP->cdOrgaoGestor)){
        $arrayErro[] = "Órgão Gestor";
    }
   
    $retorno = $voARP != null && isAtributoValidoNenhum($voARP->cdOrgaoGestor) && isAtributoValidoNenhum($voARP->cd);
    if(!$permiteInCaracteristicasVazio){
        $valid_carc = isAtributoValido($voARP->inCaracteristicas);
        $retorno = $retorno && $valid_carc;
        if(!$valid_carc){
            $arrayErro[] = "Características";
        }           
    }
    
    if(!$permitePeriodoVigenciaNulo){
        $valid_periodo = isAtributoValido($voARP->dtVigenciaInicio) && isAtributoValido($voARP->dtVigenciaFim);
        $retorno = $retorno && $valid_periodo;
        if(!$valid_periodo){
            $arrayErro[] = "Período.Vigência";
        }                
    }
    //se true, nao tem erro
    /*if($retorno){
        $arrayErro = null;
    }*/
    return array($retorno, $arrayErro);
}

?>