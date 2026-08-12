<?php
include_once(caminho_vos . "dbgestor.php");

function getComboGestor($db, $idCampo, $nmCampo, $cdOpcaoSelecionada){
    return getComboGestorMais($db, $idCampo, $nmCampo, $cdOpcaoSelecionada, "camponaoobrigatorio", "");
}

function getComboGestorMais($dbgestor, $idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml){
    if($dbgestor == null)
        $dbgestor = new dbgestor();
        
    $recordSet = $dbgestor->consultarSelect();
    
    $gestorSelect = new select(array());
    $gestorSelect->getRecordSetComoColecaoSelect(vogestor::$nmAtrCd, vogestor::$nmAtrDescricao, $recordSet);    
        
    return $gestorSelect->getHtmlCombo($idCampo, $nmCampo, $cdOpcaoSelecionada, true, $classCampo, true, $tagHtml);
    
}

function getComponenteHTMLOrgao($pArray){
	$dbprocesso = new dbgestor();
	$idComponente = $pArray[0];
	$nmComponente = $pArray[1];
	$cdSelecionado = $pArray[2];
	$tamDescricaoSelect = $pArray[3];
	$isDetalhamento = $pArray[4];
	$comOpcaoTem = getAtributoComoBooleano($pArray[5]);
	$isInterveniente = getAtributoComoBooleano($pArray[6], true);
	$nomeRegistro = $pArray[7];
	$comCheckNenhum = getAtributoComoBooleano($pArray[8]);
	$exibirCodigo = getAtributoComoBooleano($pArray[9]);
	$readOnly = getAtributoComoBooleano($pArray[10], true);
	$montaLupaObrigatorio = getAtributoComoBooleano($pArray[11]);
	
	if(!isAtributoValido($tamDescricaoSelect)){
		$tamDescricaoSelect = 10;
	}
	
	//se ja tem cd e descricao, nao precisa consultar combo
	$temSelecionadoComDescricao = isAtributoValido($cdSelecionado) && isAtributoValido($nomeRegistro);
	$montaLupaObrigatorio = $montaLupaObrigatorio || $temSelecionadoComDescricao; 
	//varDumpAdmin($temSelecionadoComDescricao);
	
	$cdInterveniente = constantes::$CD_NAO;
	if($isInterveniente){
		$cdInterveniente = constantes::$CD_SIM;
	}
	
	//se nao eh lupa de inicio, manda consultar
	if(!$montaLupaObrigatorio){
		$filtro = new filtroManterGestor(false);
		$filtro->inIsInterveniente = $cdInterveniente;
		$filtro->inNaoTrazerNenhum = constantes::$CD_SIM;
		$filtro->groupby = vogestor::$nmAtrCd;
		$filtro->cdAtrOrdenacao = vogestor::$nmAtrSigla . " ASC, " . vogestor::$nmAtrDescricao;
		$colecao = $dbprocesso->consultarTelaConsulta($filtro);
		//varDumpAdmin($colecao);		
		$iscomponenteLupa = sizeof($colecao) > 10;
	}	 
	
	$iscomponenteLupa = $montaLupaObrigatorio || $iscomponenteLupa;

	//se ainda assim nao for lupa
	$voentidade = new vogestor();
	//varDumpAdmin($nomeRegistro);
	if(!$iscomponenteLupa){
		$select = new select(array());
		//varDumpAdmin($colecao);
		$select->getRecordSetComoColecaoSelect(vogestor::$nmAtrCd, vogestor::$nmAtrSigla, $colecao);
		
		$pArraySelect[] = $pArray[0];
		$pArraySelect[] = $pArray[1];
		$pArraySelect[] = $cdSelecionado;
		$pArraySelect[] = true;		
		$pArraySelect[8] = $tamDescricaoSelect;
		$pArraySelect[13] = $comOpcaoTem;
		$pArraySelect[4] = $comCheckNenhum;
		if($isDetalhamento){
			$pArraySelect[7] = "disabled";
		}
		$html = $select->getHtmlComboArray ($pArraySelect);
	}else{
		//echo $cdSelecionado;
		if(!$temSelecionadoComDescricao){
			if(isAtributoValido($cdSelecionado)){
				//$filtro->id = $cdSelecionado;
				$arrayVOUSU = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, $voentidade, "cd", "sigla");
				//varDumpAdmin($colecao);
				$nomeRegistro = $arrayVOUSU[$cdSelecionado];
				//echo "$nomeRegistro NOME";
			}				
		}
		
		if(isOpcaoNenhum($cdSelecionado)){
		    $nomeRegistro = constantes::$DS_OPCAO_NENHUM;
		}
		//monta componente
		$idIDUsu = $idComponente;
		$idName = $idIDUsu . "_nm";

		$classLupa = constantes::$CD_CLASS_CAMPO_READONLY;
		if(!$readOnly){
			$classLupa = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
		}
		if($exibirCodigo){
			$html = getInputText($idIDUsu, $idIDUsu, complementarZerosAEsquerda($cdSelecionado),$classLupa, 6, 10, " onkeyup='validarCampoNumerico(this, event, false);'");
		}else{
			$html = getInputHidden($idIDUsu, $idIDUsu, $cdSelecionado);
		}
		$tamtexto = 16;
		if($isDetalhamento && !isAtributoValido($nomeRegistro)){
		   $nomeRegistro = constantes::$DS_NAOINFORMADO;
		}
		//$html .= getInputText($idName, $idName, $nomeRegistro, $classLupa, 15);
		
		$arrayTexto = array($idName, $idName, $nomeRegistro, $classLupa, $tamtexto);
		$arrayTexto[7] = $isDetalhamento;
		$html .= getInputTextArray($arrayTexto);
				
		if(!$isDetalhamento){
			$html .= getLinkPesquisaVOMais($voentidade);
			$nmCamposBorracha = array($idIDUsu,$idName);
			$html .= getBorracha($nmCamposBorracha);
			
			$script .= "\n\nfunction transferirDadosOrgaoGestor(id, nome){";
			$script .= "\nvar idIDUsu = \"$idIDUsu\";";
			$script .= "\nvar idName = \"$idName\";"
			. "\nvar campoId = getElementByIdValido(idIDUsu);"
					. "\nvar campoNome = getElementByIdValido(idName);"
					. "\ncampoId.value = completarNumeroComZerosEsquerda(id);"
							. "\ncampoNome.value = nome;"
									. "\n}";
			$html .= "\n".getTagHtmlJavaScript($script) ."\n";			
		}
		
		if($comCheckNenhum){	
			$jsapagar = getJSBorracha($nmCamposBorracha);
			$jsCheckOnClick = "onClick=\"javascript:$jsapagar\"";			
				
			$idCheckNenhum = select::getIDCheckExceto($idIDUsu);
			$isCheckNenhumSelecionado = $cdSelecionado == constantes::$CD_OPCAO_NENHUM_INTEIRO;
			$checknenhum = getTextoHTMLDestacado("Nenhum", "red", false).getCheckBoxBoolean($idCheckNenhum, $idCheckNenhum, $idCheckNenhum, $isCheckNenhumSelecionado, $jsCheckOnClick);
		}		
	}

	$html .= $checknenhum;
	return $html;
}

function verificaOrgaoLicitante($cdOrgao, $levantarExcecao=true, $vogestorpk = null){
	//echooAdmin($cdOrgao . " ORGAO GESTOR");
	$retorno = true;
	$dbgestor = new dbgestor();
	if($vogestorpk != null){
		$vogestor = clone $vogestorpk;
		$carac = $vogestor->inCaracteristicas;
	}else{
		$vogestor = new vogestor();
		$vogestor->cd = $cdOrgao;
		$vogestor = $dbgestor->consultarPorChaveVO($vogestor);
		//varDumpAdmin($vogestor);
		$carac = $vogestor->inCaracteristicas;
	}
	$isorgaolici = existeItemNoArrayOuString(dominioCaracteristicasGestor::$CD_ORGAO_LICITANTE, $carac);
	if(!$isorgaolici){
		$message = "O Órgão selecionado '".$vogestor->descricao."' não é licitante. Regularize o cadastro em '".vogestor::getTituloJSP()."'";
		if($levantarExcecao){
			throw new excecaoGenerica($message);
		}
		$retorno = false;
	}
	$array[] = $retorno; 
	$array[] = $vogestor;
	return $array;
}

function isOrgaoLicitante($cdOrgao, $levantarExcecao=true, $vogestorpk = null){
	return verificaOrgaoLicitante($cdOrgao, $levantarExcecao, $vogestorpk);
}

function getColecaoOrgaoLicitante($levantarExcecao=true){
	$dbprocesso = new dbgestor();
	$filtro = new filtroManterGestor(false);
	//$filtro->isValidarConsulta = false;
	$filtro->inCaracteristicas = array(dominioCaracteristicasGestor::$CD_ORGAO_LICITANTE);
	$filtro->cdAtrOrdenacao = vogestor::$nmAtrDescricao;
	$colecao = $dbprocesso->consultarTelaConsulta($filtro);
	return $colecao;
}

/**
 * artifico para buscar um orgao do econti dentro da string do PL
 * @param string $orgaods
 * @return string
 */
function getCdOrgaoLicitante($orgaods){ 
    $orgaods = str_replace("-PE", "", $orgaods);
	//MARRETA PRA PLS´S PROFISCO
    if(existeStr1NaStr2ComSeparador($orgaods, "PROFISC*PROFIS", FALSE) || $orgaods == "SEFAZ"){
        //situacoes bem especificas que, acaso nao forem satisfeitas, tenta-se com a busca abaixo na base
		$retorno = voorgao::$CD_ORGAO_SEFAZ;		
	}else{
		$recordset = getColecaoOrgaoLicitante();
		if(!isColecaoVazia($recordset)){
			foreach ($recordset as $registro){
			    $voorgao = new voorgao();
				$voorgao->getDadosBanco($registro);
				$cdorgao = $voorgao->cd;
				$dsorgao = $voorgao->sigla . " " . $voorgao->descricao;
				if(existeStr1NaStr2($orgaods, $dsorgao)){
					$retorno = $cdorgao;
					break;
				}			
			}
		}
	}
	return $retorno;
}

function getComboOrgaoLicitante($pArray, $cdSetor=null){
	$colecao = getColecaoOrgaoLicitante();
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(vogestor::$nmAtrCd, vogestor::$nmAtrDescricao, $colecao, 10);

	return $select->getHtmlComboArray ( $pArray );
}

function getComboOrgaoARP($pArray, $cdSetor=null){
	$colecao = getColecaoOrgaoLicitante();
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(vogestor::$nmAtrCd, vogestor::$nmAtrDescricao, $colecao, 10);

	return $select->getHtmlComboArray ( $pArray );
}


?>