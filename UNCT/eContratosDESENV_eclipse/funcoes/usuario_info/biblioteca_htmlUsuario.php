<?php

function getSetorArrayUsuario(){
	$retorno = null;
	//$vousuario = new voUsuarioInfo();
	$vousuario = getUsuarioInfoVO(getIdUsuarioLogado());
	if($vousuario != null){
		$vousuario->setColecaoSetorRegistroBanco();
		$retorno = $vousuario->colecaoSetor; 
	}
	return $retorno;	
}

/**
 * se Id for array, ele retorna um array de vos
 * @param string $id
 * @throws excecaoConsultaVazia
 * @throws excecaoGenerica
 * @return voUsuarioInfo
 */
function getUsuarioInfoVO($id){
	if(isAtributoValido($id)){
		$dbusuario = new dbUsuarioInfo();
		$filtro = new filtroManterUsuario(false);
		$filtro->id = $id;
		$filtro->isValidarConsulta = false;	
		$recordset = $dbusuario->consultarTelaConsulta(new voUsuarioInfo(), $filtro);
		
		$strtemp = $id;
		if(is_array($id)){
			$strtemp = getSQLStringFormatadaColecaoIN($id);
		}
		
		if(isColecaoVazia($recordset)){
			throw new excecaoConsultaVazia("Usuário informado inexistente: id = '$strtemp'.");		
		}elseif (count($recordset)>1){
			if(!is_array($id)){
				throw new excecaoGenerica("Impossível recuperar email. Mais de um usuário retornado: id = '$strtemp'.");
			}
		}
		
		if(!is_array($id)){
			$registro = $recordset[0];
			$vousuinfo = new voUsuarioInfo();
			$vousuinfo->getDadosBanco($registro);
			$retorno = $vousuinfo;
		}else{
			foreach ($recordset as $registro){
				$vousuinfo = new voUsuarioInfo();
				$vousuinfo->getDadosBanco($registro);	
				$retorno[] = $vousuinfo; 
			}				
		}
	}
	//var_dump($retorno);
	return $retorno;
}

function getColecaoUsuariosInfo($cdSetorVinculo=null, $filtro=null){
	$dbusuario = new dbUsuarioInfo();
	if($filtro == null){
		$filtro = new filtroManterUsuario();
		$filtro->cdSetorVinculo = $cdSetorVinculo;
	}		
	$filtro->isValidarConsulta = false;

	$retorno = $dbusuario->consultarTelaConsulta(new voUsuarioInfo(), $filtro);
	//var_dump($retorno);
	return $retorno;
}

function getColecaoUsuariosArrayParam($incaracteriticas){
    $dbusuario = new dbUsuarioInfo();
    $filtro = new filtroManterUsuario();
    $filtro->cdSetorVinculo = $setor;
    $filtro->inCaracteristicas = $incaracteriticas;
    $filtro->inDesativado = "N";
    //$filtro->inCaracteristicas = dominioUsuarioCaracteristicas::$CD_DISTRIBUICAO_DEMANDA;
    $filtro->isValidarConsulta = false;    
    $retorno = $dbusuario->consultarTelaConsulta(new voUsuarioInfo(), $filtro);
    //var_dump($retorno);
    return $retorno;
}

function getColecaoUsuariosDemandasGEAC(){
	$dbusuario = new dbUsuarioInfo();
	$filtro = new filtroManterUsuario();
	$filtro->cdSetorVinculo = dominioSetor::$CD_SETOR_GEAC;
	$filtro->inDesativado = "N";
	//$filtro->inCaracteristicas = dominioUsuarioCaracteristicas::$CD_DISTRIBUICAO_DEMANDA;
	$filtro->isValidarConsulta = false;

	$retorno = $dbusuario->consultarTelaConsulta(new voUsuarioInfo(), $filtro);
	//var_dump($retorno);
	return $retorno;
}

function getUsuarioATJA(){
	$dbusuario = new dbUsuarioInfo();
	$filtro = new filtroManterUsuario();
	$filtro->cdSetor = dominioSetor::$CD_SETOR_ATJA;
	$filtro->isValidarConsulta = false;
	
	$retorno = $dbusuario->consultarTelaConsulta(new voUsuarioInfo(), $filtro);
	//var_dump($retorno);
	return $retorno;
}

function getComboUsuarioATJA($idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml){
	$recordset = getUsuarioATJA();
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(voUsuarioInfo::$nmAtrID, voUsuarioInfo::$nmAtrName, $recordset);

	$arrayCombo = array($idCampo, $nmCampo, $cdOpcaoSelecionada, true, false, $classCampo, false, $tagHtml);
	
	return $select->getHtmlComboArray ($arrayCombo);
}

function isUsuarioChefia(){
	//return existeStr1NaStr2(dominioUsuarioCaracteristicas::$CD_CHEFE, getCaracteristicasUsuarioLogado());
	$arraytemp[] = dominioUsuarioCaracteristicas::$CD_CHEFE;
	//$arraytemp[] = dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1;
	$strtemp = getArrayComoStringCampoSeparador($arraytemp);
	
	return existeStr1NaStr2ComSeparador(getCaracteristicasUsuarioLogado(), $strtemp);
}

function isUsuarioAvancado(){
	return isUsuarioChefia()
	|| existeStr1NaStr2(dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1, getCaracteristicasUsuarioLogado());
}

function isUsuarioPorCaracteristica($cdCaracUsu, $inCaracteristicas=null) {
	$retorno = false;
	if(isAtributoValido($cdCaracUsu)){
		//varDumpAdmin(getCaracteristicasUsuarioLogado());
		if(!isAtributoValido($inCaracteristicas)){
			$inCaracteristicas = getCaracteristicasUsuarioLogado();
		}
		$retorno = existeStr1NaStr2($cdCaracUsu, $inCaracteristicas);
	}
	return $retorno;
}

function existePeloMenosUmaCaracteristicaUsuario($arrayOuStringCaracUsu, $pcamposeparador="*", $inCaracteristicasUSUOpcional=null) {
	$retorno = false; 
	if($inCaracteristicasUSUOpcional == null){
		$inCaracteristicasUSUOpcional = getCaracteristicasUsuarioLogado();
	}
	if($arrayOuStringCaracUsu != null){		
		if(!is_array($arrayOuStringCaracUsu)){
			$arrayOuStringCaracUsu = explode($pcamposeparador, $arrayOuStringCaracUsu);
		}
		
		foreach ($arrayOuStringCaracUsu as $carac){
			$retorno = existeStr1NaStr2($carac, $inCaracteristicasUSUOpcional);
			if($retorno){
				break;
			}
		}			
	}
	return $retorno;
}

/**
 * consulta os dados do usuario logado
 * verifica se está na sessao para nao ter que consultar novamente
 * @return NULL|voUsuarioInfo|mixed
 */
function getVOUsuarioInfoLogado($levantarexcecao = false) {
	$idusuario = getIdUsuarioLogado();
	if(isAtributoValido($idusuario)){
		/*if(existeObjetoSessao(voUsuarioInfo::$ID_USUARIOINFO_SESSAO)){
			$vousuarioinfo = getObjetoSessao(voUsuarioInfo::$ID_USUARIOINFO_SESSAO);
			echoo("pegou sessao $idusuario CARACTER " . $vousuarioinfo->inCaracteristicas);
		}else{*/
			$vousuarioinfo = new voUsuarioInfo();
			$vousuarioinfo->id = $idusuario;
			$dbusuario = new dbUsuarioInfo();
			$colecao = $dbusuario->consultarPorChaveTela($vousuarioinfo, false);
			
			$vousuarioinfo->getDadosBanco($colecao[0]);
			$vousuarioinfo->setColecaoSetorRegistroBanco($colecao);
			
			//echoo( "NAO pegou sessao $idusuario CARACTER " . $vousuarioinfo->inCaracteristicas);
			//varDumpAdmin($registrobanco);
			//$vousuarioinfo = voUsuarioInfo::getVODeRegistroBanco($registrobanco);
			//varDumpAdmin($vousuarioinfo);
			putObjetoSessao(voUsuarioInfo::$ID_USUARIOINFO_SESSAO, $vousuarioinfo);
		//}
	}

	if($levantarexcecao && (!isAtributoValido($idusuario) || $vousuarioinfo == null)){
		throw new excecaoAtributoObrigatorio("Não há usuário logado!");
	}

	return $vousuarioinfo;
}

function getVOUsuarioBatch() {
	$idusuario = constantes::$CD_USUARIO_BATCH;
	
	$vousuarioinfo = new voUsuarioInfo();
	$vousuarioinfo->id = $idusuario;
	$dbusuario = new dbUsuarioInfo();
	$colecao = $dbusuario->consultarPorChaveTela($vousuarioinfo, false);
		
	$vousuarioinfo->getDadosBanco($colecao[0]);
	$vousuarioinfo->setColecaoSetorRegistroBanco($colecao);		

	return $vousuarioinfo;
}


function getCdUsuarioVinculoSetor($vo = null){
	if($vo == null){
		$vo = getVOUsuarioInfoLogado();
	}
	//$vo = new voUsuarioInfo();
	if($vo != null){
		$retorno = $vo->cdSetorVinculo;
	}
	return $retorno;
}

function isUsuarioVinculoSetor($cdsetor, $vo = null){
	$cdsetorusu = getCdUsuarioVinculoSetor($vo);
	$retorno = $cdsetorusu == $cdsetor;	
	return $retorno;
}

function getIdAtributoUsuarioProximaDemanda($id){
	return 	$id . "_proxdem";
}

function getComponenteHTMLUsuarioPorSetorArray($array, $cdSetor){
	$dbprocesso = new dbUsuarioInfo();
	$idIDUsu = $array[0];
	$nmIDUsu = $array[1];
	$cdSelecionado = $array[2];
	$class = $array[5];
	$XXX = $array[6];
	$jsEtags = $array[7];
	$nmCampoNomeUsu = $array[8];
	$jsclickantes = $array[9];
	$arrayParamJSTransferirDados = $array[10];
	$strOuArrayCaracteristicasUsu = $array[11];
	$isDetalhamento = getAtributoComoBooleano($array[12]);
	$isConsultarComHistorico = getAtributoComoBooleano($array[14]);

	if($strOuArrayCaracteristicasUsu != null){
		$arrayCaracteristicasUsu = $strOuArrayCaracteristicasUsu;
		if(!is_array($strOuArrayCaracteristicasUsu)){
			$arrayCaracteristicasUsu = explode(constantes::$CD_CAMPO_SEPARADOR, $strOuArrayCaracteristicasUsu);
		}
	}
	//$voDemanda = $array[9];
		
	$filtro = new filtroManterUsuario(false);
	$filtro->cdSetorVinculo = $cdSetor;
	$filtro->cdAtrOrdenacao = voUsuarioInfo::$nmAtrName;
	$filtro->inCaracteristicas = $arrayCaracteristicasUsu;
	$colecao = $dbprocesso->consultarSetorUsuario($filtro);

	$idName = $nmCampoNomeUsu;
	if(!isAtributoValido($nmCampoNomeUsu)){
		$idName = voUsuarioInfo::$nmAtrName;
	}

	if(sizeof($colecao) <= 10){
		$select = new select(array());
		$select->getRecordSetComoColecaoSelect(voUsuarioInfo::$nmAtrID, voUsuarioInfo::$nmAtrName, $colecao);
		//como vira um select, alguns campos do array precisam mudar
		$tamanhoMaximoDescricao = 20;
		$array[8] = $tamanhoMaximoDescricao;
		$array[11] = false;
		if(!$isDetalhamento){
			$html .= $select->getHtmlComboArray ( $array );
		}else{
			$html .= $select->getHTMLDetalhamento($idIDUsu, $nmIDUsu, $cdSelecionado);
		}
	}else{
		//echo $cdSelecionado;
		if(isAtributoValido($cdSelecionado)){
			//$filtro->id = $cdSelecionado;
			$vousu = new voUsuarioInfo();
			$arrayVOUSU = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, $vousu, "id", "name");
			//varDumpAdmin($arrayVOUSU);
			$nomeRegistro = $arrayVOUSU[$cdSelecionado];
			//echo "$nomeRegistro NOME";
		}

		$html .= getInputHidden($idIDUsu, $idIDUsu, $cdSelecionado);
		$html .= getInputText($idName, $idName, $nomeRegistro, constantes::$CD_CLASS_CAMPO_READONLY, 20);

		$arrayLupa = array(
				new voUsuarioInfo(),
				"index.php",
				"lupa.png",
				"S",
				false,
				true,
				$jsclickantes
		);

		$html .= getLinkPesquisaVOArray($arrayLupa);
		$nmCamposBorracha = array($idIDUsu,$idName);
		$html .= getBorracha($nmCamposBorracha);
		//bibli*.demanda.js

		if(!isColecaoVazia($arrayParamJSTransferirDados)){
			$temJSTransferirDados = getAtributoComoBooleano($arrayParamJSTransferirDados[0], true);
			$idChaveLupaAuxiliar = $arrayParamJSTransferirDados[1];
			$idCampoHTMLChaveLupaAuxiliar = $arrayParamJSTransferirDados[2];
			$idAuxiliar = $arrayParamJSTransferirDados[3];
			$dsAuxiliar = $arrayParamJSTransferirDados[4];

			$nmvarJSParamAuxiliarTransferirDados = "varJSParamAuxiliarTransferirDados";
			$strJSPAram = getColecaoComoVariavelJS(array($temJSTransferirDados, "'$idAuxiliar'", "'$dsAuxiliar'"), $nmvarJSParamAuxiliarTransferirDados);

			$scriptTemp .= "\nvar pcampoindados = getElementByIdValido('$idCampoHTMLChaveLupaAuxiliar');";
			//o if abaixo indica que a chave eh distinta daquela usada pelo componente que chamou a funcao, por isso deve mudar o id lupa
			$scriptTemp .= "\nif(pcampoindados != null && pcampoindados.value != '$idChaveLupaAuxiliar'){";
			$scriptTemp .= "\ncampoId = getElementByIdValido('$idAuxiliar');";
			$scriptTemp .= "\ncampoNome = getElementByIdValido('$dsAuxiliar');";
			$scriptTemp .= "\n}";
		}else{
			//padrao eh escrever o js
			$temJSTransferirDados = true;
		}

		$script .= "\n\nfunction transferirDadosUsuario(id, nome){";
		$script .= "\nvar idIDUsu = \"$idIDUsu\";";
		$script .= "\nvar idName = \"$idName\";"
		. "\nvar campoId = getElementByIdValido(idIDUsu);"
				. "\nvar campoNome = getElementByIdValido(idName);"
						. $scriptTemp
						//. "\nalert(id + ' ' + campoId.id);"
		. "\ncampoId.value = id;"
								. "\ncampoNome.value = nome;"
										. "\n}";

										if($temJSTransferirDados){
											$html .= "\n".getTagHtmlJavaScript($script) ."\n";
										}

	}

	return $html;
}

function getArrayPessoaResponsavelDemanda($vodemanda, $idTiporesp, $vousuinfo=null) {
	//$vodemanda = new voDemanda();
	if($vousuinfo == null){
		$vousuinfo = getVOUsuarioInfoLogado();
	}
	//$vousuinfo = new voUsuarioInfo();
	$cdsetortemp = $cdSetor = $vousuinfo->cdSetorVinculo;
		
	switch ($idTiporesp) {
		case voDemanda::$nmAtrCdPessoaRespApoio:
			$retorno = $vodemanda->cdPessoaRespApoio;
			$cdsetortemp = dominioSetor::$CD_SETOR_GEAC;
			break;
		case voDemanda::$nmAtrCdPessoaRespATJA:
			$retorno = $vodemanda->cdPessoaRespATJA;
			$cdsetortemp = dominioSetor::$CD_SETOR_ATJA;
			break;
		case voDemanda::$nmAtrCdPessoaRespRevisor:
			$retorno = $vodemanda->cdPessoaRespRevisor;
			$cdsetortemp = dominioSetor::$CD_SETOR_GEAC;
			break;			
		case voDemanda::$nmAtrCdPessoaRespRevisorATJ:			
			$retorno = $vodemanda->cdPessoaRespRevisorATJ;
			$cdsetortemp = dominioSetor::$CD_SETOR_ATJA;
			break;			
		case voDemanda::$nmAtrCdPessoaRespUNCT:			
			$retorno = $vodemanda->cdPessoaRespUNCT;
			$cdsetortemp = dominioSetor::$CD_SETOR_GEAC;
			break;			
		default:
			throw new excecaoGenerica("Não existe responsável válido|" . $vodemanda->getMensagemRetornoTelaSucesso());
	}
	
	if(!isAtributoValido($cdSetor)){ 
		$cdSetor = $cdsetortemp;
	}
	
	return array($retorno, $cdSetor);
}

function getVOFilaDistribuicaoUsuResp($vodemanda, $idTiporesp, $vousuinfo=null) {
	if($vousuinfo == null){
		$vousuinfo = getVOUsuarioInfoLogado();
	}	
	//$vodemanda = new voDemanda();
	$array = getArrayPessoaResponsavelDemanda($vodemanda, $idTiporesp, $vousuinfo);
	/*varDumpAdmin($array);
	varDumpAdmin($idTiporesp);*/
	
	$cdusu = $array[0];
	$cdSetor = $array[1];
	if(isAtributoValido($cdusu)){
		//echo "teste";
		$vofila = new voFilaDistribuicao();
		//$vodemanda = new voDemanda();
		$texto = $vodemanda->getMensagemComplementarTelaSucesso(null, false);
		$vofila->idfila = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicaoGeral($vodemanda, $idTiporesp);
		$tpfila = dominioTpFila::getTpFilaPorTpResponsavel($idTiporesp);
		
		$vofila->tpfila = $tpfila;
		$vofila->idUsu =  $cdusu;
		$vofila->cdSetor =  $cdSetor;
		$vofila->obs =  $texto;
	}else{
		$vodemanda->acrescentarMsgComplementarRetornoTela("Usuário de distribuição '$idTiporesp' não informado.");
	}
	return $vofila;
}

function getComboIdFilaDistribuicao($arrayParam, $isTrazerHistoricoATJ=false){
	$dbprocesso = new dbFilaDistribuicao();
	$vo = new voFilaDistribuicao();
	$filtro = new filtroManterFilaDistribuicao(false);
	$filtro->groupby = voFilaDistribuicao::$nmAtrIdFila;
	
	$recordset = $dbprocesso->consultarTelaConsulta($filtro);

	$select = new select(array());
	$select->getRecordSetComoColecaoSelectArray(array(voFilaDistribuicao::$nmAtrIdFila, voFilaDistribuicao::$nmAtrIdFila, $recordset, null, "getDescricaoIdFila"));

	return $select->getHtmlComboArray ( $arrayParam );
}

function getDescricaoIdFila($idfila){
	$retorno = $idfila;
	if(is_numeric($idfila)){
		$retorno = dominioTipoDemanda::getDescricao($idfila);
	}
	return $retorno;	
}

function isVOUsuarioInfoValido($vo){
	//$vo = new voUsuarioInfo();
	$retorno = $vo != null && isAtributoValido($vo->id);
	return $retorno;	
}



?>