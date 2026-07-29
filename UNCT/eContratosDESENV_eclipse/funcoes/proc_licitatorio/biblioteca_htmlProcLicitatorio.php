<?php
include_once (caminho_funcoes . "pessoa/biblioteca_htmlPessoa.php");

function isProcLicitatorioValido($voProcLicitatorio) {
	// so exibe contrato se tiver
	return $voProcLicitatorio != null && $voProcLicitatorio->cd;
}

/**
 * 
 * @param voProcLicitatorio $voProcLicitatorio
 * @return string
 */
function getCodigoPLFormatado($voProcLicitatorio) {
	//$voProcLicitatorio = new voProcLicitatorio();
	$dsorgao = $voProcLicitatorio->dsOrgaoResponsavel;	
	$dsorgao = vogestor::getDescricaoSigla($dsorgao);
	//0044.2020.CPL-II.PE.0024.SEFAZ-PE
	//$voProcLicitatorio = new voProcLicitatorio();
	$retorno = complementarCharAEsquerda($voProcLicitatorio->cd, "0", 4);
	$retorno .= "." . complementarCharAEsquerda($voProcLicitatorio->ano, "0", 4);
	$retorno .= "." . strtoupper(dominioComissaoProcLicitatorio::getDescricao($voProcLicitatorio->cdCPL));
	$retorno .= "." . $voProcLicitatorio->cdModalidade;
	if(isAtributoValido($voProcLicitatorio->numModalidade)){
		$retorno .= "." . complementarCharAEsquerda($voProcLicitatorio->numModalidade, "0", 4);
	}
	else{
		$retorno .= ".XXX";
	}

	//a principio apenas PL´s sefaz sao cadastrdos no econti
    $retorno .= ".$dsorgao";	

	return $retorno;
}

function getProcLicitatorioDetalhamento($voProcLicitatorio,$temLupa=true, $vocontrato=null) {
	//$voProcLicitatorio = new voProcLicitatorio();
	if(isProcLicitatorioValido($voProcLicitatorio)){
	?>
<TR>
	<INPUT type="hidden" id="<?=voProcLicitatorio::$nmAtrCd?>"
		name="<?=voProcLicitatorio::$nmAtrCd?>"
		value="<?=$voProcLicitatorio->cd?>">
	<INPUT type="hidden" id="<?=voProcLicitatorio::$nmAtrAno?>"
		name="<?=voProcLicitatorio::$nmAtrAno?>"
		value="<?=$voProcLicitatorio->ano?>">
	<INPUT type="hidden" id="<?=voProcLicitatorio::$nmAtrCdModalidade?>"
		name="<?=voProcLicitatorio::$nmAtrCdModalidade?>"
		value="<?=$voProcLicitatorio->cdModalidade?>">
	<INPUT type="hidden" id="<?=voProcLicitatorio::$nmAtrCdOrgaoResponsavel?>"
		name="<?=voProcLicitatorio::$nmAtrCdOrgaoResponsavel?>"
		value="<?=$voProcLicitatorio->cdOrgaoResponsavel?>">		
	<TH class="campoformulario" nowrap width=1%>Proc.Licitatório:</TH>
	<TD class="campoformulario" colspan=3>
	<?php
	$arrayParametroXNmAtributo = array ("cd" => voProcLicitatorio::$nmAtrCd,
			"ano" => voProcLicitatorio::$nmAtrAno
	);
	//$voProcLicitatorio = new voProcLicitatorio();
	$temCPL = isAtributoValido($voProcLicitatorio->cdCPL);	
	if(!$temCPL && isContratoValido($vocontrato) && isAtributoValido($vocontrato->procLic)){
		$dspl = $vocontrato->procLic;
	}else{
		$dspl = getCodigoPLFormatado($voProcLicitatorio);
	}
	echo getInputText("", "", $dspl, constantes::$CD_CLASS_CAMPO_READONLY);
	
	echo getCampoDadosVOAnoCdDetalhamento($voProcLicitatorio,$arrayParametroXNmAtributo,$temLupa);
	//echo getTextoHTMLNegrito(dominioModalidadeProcLicitatorio::getDescricaoStatic($voProcLicitatorio->cdModalidade));
	$cdMod = $voProcLicitatorio->cdModalidade;
	if(!array_key_exists($cdMod, dominioModalidadeProcLicitatorio::getColecao())){
		$detModalidade = "Verifique se o PL inserido no termo foi corretamente informado. Corrija-o se necessário.";
		$detModalidade = getTextoHTMLDestacado($detModalidade);
	}else{
		$detModalidade = dominioModalidadeProcLicitatorio::getDescricaoStatic($voProcLicitatorio->cdModalidade);
		$detModalidade = getTextoHTMLNegrito($detModalidade);
	}
	echo $detModalidade;
	if($temCPL){
		echo "-". dominioComissaoProcLicitatorio::getDescricaoStatic($voProcLicitatorio->cdCPL);
		
		/*$idpregoeiro = "idpregoeiro";
		if($voProcLicitatorio->cdPregoeiro != null){
		    echo getInputText($idpregoeiro, $idpregoeiro, dominioComissaoProcLicitatorio::getNmPregoeiroPorCPL($voProcLicitatorio->cdCPL), constantes::$CD_CLASS_CAMPO_READONLY);
		}*/		
	}
	
	if($voProcLicitatorio->objeto != null){
		echo "<br>" . getInputTextArea(voProcLicitatorio::$nmAtrObjeto, voProcLicitatorio::$nmAtrObjeto, $voProcLicitatorio->objeto, constantes::$CD_CLASS_CAMPO_READONLY);
	}		
	
	?>
	</TD>	
</TR>
<?php
	}
	
}

function getCampoDadosProcLicitatorioComCPL($voProcLicitatorio, $nmClass = "camponaoobrigatorio", $complementoHTML=null) {
	getCampoDadosProcLicitatorio($voProcLicitatorio, $nmClass, $complementoHTML, true);
}

function getCampoDadosProcLicitatorio($voProcLicitatorio, $nmClass = "camponaoobrigatorio", $complementoHTML=null, $comCampoCPL=false) {
	$array = array($voProcLicitatorio, $nmClass, $complementoHTML, $comCampoCPL);
	getCampoDadosProcLicitatorioArray($array);
}

function getCampoDadosProcLicitatorioArray($array) {
	$voProcLicitatorio = $array[0];
	$nmClass = $array[1];
	$arraycomplementoHTML=$array[2];
	$comCampoCPL=getAtributoComoBooleano($array[3], true);
	$nmDivDados=$array[4];
	$comCampoDispensaArtigo = getAtributoComoBooleano($array[5]);
	$comCampoOrgaoLicitante = getAtributoComoBooleano($array[6]);
	$naoExibirEmLinha = getAtributoComoBooleano($array[7]);
	
	$cdOpcaoSelecionadoCheckExceto=$array[8];
	
	if($naoExibirEmLinha){
	    $conectorhtml = "<br>";
	}
	
	if($nmClass == null){
		$nmClass = "camponaoobrigatorio";
	}
		
	if(!is_array($arraycomplementoHTML)){
		//posto que o componente eh composto por 3 itens
		$arraycomplementoHTML = array($arraycomplementoHTML,$arraycomplementoHTML,$arraycomplementoHTML);
	}
	
	$arrayParametroXNmAtributo = array ("cd" => voProcLicitatorio::$nmAtrCd,
			"ano" => voProcLicitatorio::$nmAtrAno,
			"cdModalidade" => voProcLicitatorio::$nmAtrCdModalidade
	);
	
	getCampoDadosVOAnoCd($voProcLicitatorio, $arrayParametroXNmAtributo, $nmClass, $arraycomplementoHTML);	
		    
	$comboModalidade = new select(dominioModalidadeProcLicitatorio::getColecao());
	$pIDCampoCdModalidade = $pNmCampoCdModalidade = voProcLicitatorio::$nmAtrCdModalidade;
	$htmlCdModalidade = $arraycomplementoHTML [2];
	
	
	$arraymod = array( $pIDCampoCdModalidade , $pNmCampoCdModalidade , $voProcLicitatorio->cdModalidade , true, false, $nmClass , false, $htmlCdModalidade);
	$temCheckExceto=true;
	$arraymod[11] = $temCheckExceto;
	$arraymod[12] = $cdOpcaoSelecionadoCheckExceto;
	
	//$strComboModalidade = $comboModalidade->getHtmlCombo ( $pIDCampoCdModalidade , $pNmCampoCdModalidade , $voProcLicitatorio->cdModalidade , true, $nmClass , false, $htmlCdModalidade) . $conectorhtml;
	$strComboModalidade = $comboModalidade->getHtmlComboArray ($arraymod) . $conectorhtml;

	echo " Mod.: " . $strComboModalidade;
	
	
	$arrayNmCampos = array(voProcLicitatorio::$nmAtrAno, voProcLicitatorio::$nmAtrCd, voProcLicitatorio::$nmAtrCdModalidade);
	if($comCampoCPL){
		$comboCPL = new select(dominioComissaoProcLicitatorio::getColecao(true));
		$pIDCampoCdCPL = $pNmCampoCdCPL = voProcLicitatorio::$nmAtrCdCPL;
		$arrayNmCampos[] = $pIDCampoCdCPL;
		echo " CPL.: " . $comboCPL->getHtmlCombo(voProcLicitatorio::$nmAtrCdCPL,voProcLicitatorio::$nmAtrCdCPL, $voProcLicitatorio->cdCPL, true, $nmClass, false, $htmlCdModalidade);		
	}
	
	if($comCampoOrgaoLicitante){
		$idCdORgaoResp = voProcLicitatorio::$nmAtrCdOrgaoResponsavel;
		$arrayCdORgaoResp = array($idCdORgaoResp,$idCdORgaoResp, $voProcLicitatorio->cdOrgaoResponsavel, true);
		$arrayCdORgaoResp[11]=true;
		$arrayCdORgaoResp[12]=$voProcLicitatorio->cdOrgaoResponsavel;
		//$selectCdOrgaoResp = new select(dominioSetor::getColecaoSetorOrgaoLicitacao());
		$selectCdOrgaoResp = getComboOrgaoLicitante($arrayCdORgaoResp);
		echo " Órgão: $selectCdOrgaoResp";		
	}
	
	if($comCampoDispensaArtigo){
		$comboDispensa = new select(dominioDispensaLicitacao::getColecao());
		echo " Dispensa: ". $comboDispensa->getHtmlCombo(voProcLicitatorio::$nmAtrCdDispensaArtigo,voProcLicitatorio::$nmAtrCdDispensaArtigo
						, $voProcLicitatorio->cdDispensaArtigo, true, "camponaoobrigatorio", false,"", true);
		$arrayNmCampos[] = voProcLicitatorio::$nmAtrCdDispensaArtigo;
	}
	
	$temCampoDiv = isAtributoValido($nmDivDados);
	if($temCampoDiv){
		$jsBorracha = "limparCampoDiv('$nmDivDados')";
	}
	
	echo getBorracha($arrayNmCampos, $jsBorracha);
	
	if($temCampoDiv){
		echo getTagHTMLDIV($nmDivDados);
	}
	
	
}

/**
 * valida se o PL foi feito pela SEFAZ
 * @param string $procLicExtenso
 * @return boolean
 */
function isProcLicSEFAZ($procLicExtenso){
		$procLicExtenso = str_replace(" ", "", $procLicExtenso);
		//tem SEFAZ e nao tem SAD
		//se tiver SAD o processo eh centralizado na SAD, nao da SEFAZ 
		//return $procLicExtenso != null && existeStr1NaStr2("SEFAZ", $procLicExtenso) && !existeStr1NaStr2("SAD", $procLicExtenso);		
		//return $procLicExtenso != null && existeStr1NaStr2ComSeparador($procLicExtenso, "SEFAZ*PROFIS") && !existeStr1NaStr2("SAD", $procLicExtenso);
		return $procLicExtenso != null && existePeloMenosUmItemNoArrayOuString(array("SEFAZ", "PROFISC"), $procLicExtenso) && !existeStr1NaStr2("SAD", $procLicExtenso);
} 

function isOrgaoSEFAZ($cdOrgao){
	return $cdOrgao == voorgao::$CD_ORGAO_SEFAZ;
}

function isOrgaoSAD($cdOrgao){
	return $cdOrgao == voorgao::$CD_ORGAO_SAD;
}

/**
 * funcao para identificar os dados do PL considerando o campo por extenso
 * @param string $procLic
 * @return string
 * TERMINAR: comecou a fazer a normalizacao mas desistiu
 */
function getCamposNormalizarPL($procLic){
	if($procLic != null){
		$procLic = getStringImportacaoCaracterEspecial ( $procLic );
		$procLic = str_replace("SEFAZ-PE", "SEFAZ-PE", $procLic);
		
		if(!isProcLicSEFAZ($procLic)){
			$retorno = getTextoHTMLDestacado("NÃO É PL SEFAZ");
			return $retorno;			
		}
		
		$arrayProcLic = getArrayFormatadoLinhaImportacaoPorSeparador ( $procLic );
		$cd = $arrayProcLic[0];
		$ano = $arrayProcLic[1];
		$dsComissao = $arrayProcLic[2];
		$cdModalidade = $arrayProcLic[3];
		$sqModalidade = $arrayProcLic[4];		
		
		$retorno .= "PL.Formatado: Cd:" . getInputText(vocontrato::$nmAtrCdProcessoLicContrato, vocontrato::$nmAtrCdProcessoLicContrato, complementarCharAEsquerda($cd, "0", constantes::$TAMANHO_CODIGOS_SAFI), constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "Ano:" . getInputText(vocontrato::$nmAtrAnoProcessoLicContrato, vocontrato::$nmAtrAnoProcessoLicContrato, $ano , constantes::$CD_CLASS_CAMPO_READONLY);
		$retorno .= "<BR>Modalidade.Formatado:" . getInputText(vocontrato::$nmAtrCdModalidadeProcessoLicContrato, vocontrato::$nmAtrCdModalidadeProcessoLicContrato, $cdModalidade, constantes::$CD_CLASS_CAMPO_READONLY);
		//ACRESCENTRA NO VOCONTRATO OS ATRIBUTOS ABAIXO
		//$retorno .= "getInputText(vocontrato::$nmAtrsqModalidadeProcessoLicContrato, vocontrato::$nmAtrCdModalidadeProcessoLicContrato, $cdModalidade, constantes::$CD_CLASS_CAMPO_READONLY);

	}

	return $retorno;
}

function getDadosCampoPL($chave) {
	$db = new dbContratoEventoItem();
	//echo $chave;
	$retorno = "<INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O ".voProcLicitatorio::getTituloJSP()."'>";
	$voPL = new voProcLicitatorio();
	try{
		if (isAtributoValido($chave)) {			
			$voPL->getChavePrimariaVOExplodeParam($chave);
			$dbproclic = new dbProcLicitatorio();
			//$voPL = $dbproclic->consultarPorChaveVO($voPL);
			
			$filtro = new filtroManterProcLicitatorio(false);
			$filtro->anoProc = $voPL->ano;
			$filtro->cdProc = $voPL->cd;
			$filtro->cdModalidade = $voPL->cdModalidade;
			if(isAtributoValido($voPL->cdCPL)){
				$filtro->cdCPL = $voPL->cdCPL;
			}
			
			if(isAtributoValido($voPL->cdOrgaoResponsavel)){
				$filtro->cdOrgaoResponsavel = $voPL->cdOrgaoResponsavel;
			}
			
			$consulta = $dbproclic->consultarTelaConsulta($voPL, $filtro);
			if(!isColecaoVazia($consulta)){				
				$registro = $consulta[0];
				//varDumpAdmin($registro);
				$voPL = voProcLicitatorio::getVODeRegistroBanco($registro);
			}else{
				$voPL = null;
			}
				
			if($voPL == null){
				return $retorno;
			}
		}

		$idText = voProcLicitatorio::$nmAtrObjeto;
		//$vocontratoeventoitembanco = new voContratoEventoItem();
		$retorno = getInputTextArea($idText, $idText, $voPL->objeto, constantes::$CD_CLASS_CAMPO_READONLY);

	}catch(Exception $ex){
		$retorno =  exibirMensagemErroAjaxHtml($ex,$voPL);
	}

	return $retorno;
}

function getComponenteAmparoLegal(voProcLicitatorio $voproc){
    $array = consultarAmparosLegais();
    //varDumpAdmin($array);
    foreach ($array as $std){
        $idamparo = complementarZerosAEsquerda($std->id);
        $nomeamparo = $std->nome;
        $descricaoamparo = $std->descricao;
        
        $colecaoFundamentoLegal[$idamparo] = $nomeamparo . "|". truncarStringHTML($descricaoamparo, 40, true);
                
        $colecaoDSAmparo[$idamparo] = $descricaoamparo;
    }
    asort($colecaoFundamentoLegal);
    
    //varDumpAdmin($colecaoFundamentoLegal);
    $comboFundamentoLegal = new select($colecaoFundamentoLegal);
    $arrayAmparo[] = $voproc::$nmAtrIdFundamentoLegal;
    $arrayAmparo[] = $voproc::$nmAtrIdFundamentoLegal;
    $arrayAmparo[] = $voproc->idFundamentoLegal;
    $arrayAmparo[] = true;
    $arrayAmparo[5] = "campoobrigatorio";
    $arrayAmparo[6] = true;
    $arrayAmparo[15] = $colecaoDSAmparo;
    
    return $comboFundamentoLegal->getHtmlComboArray($arrayAmparo);    
}
function getComponenteModalidade(voProcLicitatorio $voproc, $pArrayComplementar=null){
    return getComponenteDominioPNCP($voproc, voProcLicitatorio::$nmAtrIdModalidadePNCP, $pArrayComplementar);    
}

function getComponenteDominioPNCP(voProcLicitatorio $voproc, $idDominio, $pArrayComplementar=null){
    $TagEJavaScript = $pArrayComplementar[0];
    
    if($voproc::$nmAtrIdFundamentoLegal == $idDominio){
        $valorselecionado =  $voproc->idFundamentoLegal;
        $array = consultarAmparosLegais();
        $ordemAlfabetica = true;
    }elseif($voproc::$nmAtrIdModalidadePNCP == $idDominio){
        $valorselecionado =  $voproc->idModalidadePNCP;
        $array = consultarModalidadePNCP();
    }elseif($voproc::$nmAtrIdCriterioJulgamentoPNCP == $idDominio){
        $valorselecionado =  $voproc->idCriterioJulgamentoPNCP;
        $array = consultarDominioPNCP(voProcLicitatorio::$nmAtrIdCriterioJulgamentoPNCP);
    }else{
        throw new excecaoAtributoInvalido("Componente de domínio PNCP inválido.");
    }
    
    //varDumpAdmin($array);
    foreach ($array as $std){
        $idamparo = complementarZerosAEsquerda($std->id);
        $nomeamparo = $std->nome;
        $colecaoFundamentoLegal[$idamparo] = $nomeamparo;
        
        $descricaoamparo = $std->descricao;
        $colecaoDSAmparo[$idamparo] = $descricaoamparo;
    }
    if($ordemAlfabetica){
        asort($colecaoFundamentoLegal);
    }    
    
    //varDumpAdmin($colecaoFundamentoLegal);
    $comboFundamentoLegal = new select($colecaoFundamentoLegal);
    $arrayAmparo[] = $idDominio;
    $arrayAmparo[] = $idDominio;
    $arrayAmparo[] = $valorselecionado;
    $arrayAmparo[] = true;
    $arrayAmparo[5] = "campoobrigatorio";
    $arrayAmparo[6] = true;
    $arrayAmparo[7] = $TagEJavaScript;
    $arrayAmparo[15] = $colecaoDSAmparo;
    
    return $comboFundamentoLegal->getHtmlComboArray($arrayAmparo);
}

