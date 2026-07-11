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

function getComponenteHTMLUsuarioPorSetor($array, $cdSetor){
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
    $nmVarJSArrayCaracteristicasUsu = $array[15];
    
    //varDumpAdmin($array);
    if($strOuArrayCaracteristicasUsu != null){
        $arrayCaracteristicasUsu = $strOuArrayCaracteristicasUsu;
        if(!is_array($strOuArrayCaracteristicasUsu)){
            $arrayCaracteristicasUsu = explode(constantes::$CD_CAMPO_SEPARADOR, $strOuArrayCaracteristicasUsu);
        }
    }
    
    $filtro = new filtroManterUsuario(false);
    //$filtro->cdSetorVinculo = $cdSetor;
    $filtro->cdAtrOrdenacao = voUsuarioInfo::$nmAtrName;
    $filtro->inCaracteristicas = $arrayCaracteristicasUsu;
    
    if($isConsultarComHistorico){
        $filtro->isConsultarComHistorico = true;
        $filtro->voConsultarComHistorico = new voUsuarioInfo();
        $nmtabelausu = vousuario::getNmTabela();
        $colecaoAtributosUsu[] = "$nmtabelausu.".voUsuarioInfo::$nmAtrID;
        $colecaoAtributosUsu[] = "$nmtabelausu.".voUsuarioInfo::$nmAtrName;
        
        $filtro->colecaoAtributosRetornoComHistorico = $colecaoAtributosUsu;        
    }
    
    //$filtro->isRetornarQueryCompleta = false;
    $colecao = $dbprocesso->consultarSetorUsuario($filtro);
    
    $idName = $nmCampoNomeUsu;
    if(!isAtributoValido($nmCampoNomeUsu)){
        $idName = voUsuarioInfo::$nmAtrName;
    }
    
    $idCampoUsuDesativado = getIdComponenteHTMLPorChave($idIDUsu, voUsuarioInfo::$nmAtrInDesativado);
    $tamsizeof = 0;
	if(!isColecaoVazia($colecao)){
		$tamsizeof = sizeof($colecao);
	}
    if($tamsizeof <= 12){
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
            //$arrayVOUSU = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, $vousu, "id", "name");
            $arraytemp = array($colecao, $vousu, "id");
            $arraytemp[5] = $cdSelecionado;
            $arrayVOUSU = getColecaoVOEntidadeDeUMAColecaoRegistroArray($arraytemp);
            
            $voususelecionado = $arrayVOUSU[$cdSelecionado];
            
            $dadosUsu = $voususelecionado->getValorChaveDadosUsuarioDistribuicao();
            $nomeRegistro = $voususelecionado->name;
            $emailregistro = $voususelecionado->email;            
            $indesativado = $voususelecionado->inDesativado;            
            $cdSetorVinculo = $voususelecionado->cdSetorVinculo ;
        }

        $idDados = voDemanda::$ID_REQ_ChaveDadosProxUsuarioFila;
        $idChaveDadosUsu = getIdComponenteHTMLPorChave($idIDUsu, $idDados);
        $idemailchave = voUsuarioInfo::$nmAtrEmail;
        $idemail = getIdComponenteHTMLPorChave($idIDUsu, $idemailchave);
        
        //if(isUsuarioAdmin()){
            $html .= getCamposHTMLDadosAuxiliaresResponsavel($voususelecionado, $idIDUsu, false, $idName);            
        /*}else{
            $idCdSetorVinculo = getIdComponenteHTMLPorChave($idIDUsu, voUsuarioInfo::$nmAtrCdSetorVinculo);
            $html .= getInputHidden($idIDUsu, $idIDUsu, $cdSelecionado);
            $html .= getInputHidden($idemail, $idemail, $emailregistro);
            $html .= getInputHidden($idCdSetorVinculo, $idCdSetorVinculo, $cdSetorVinculo);
            
            $html .= getInputHidden($idChaveDadosUsu, $idChaveDadosUsu, $dadosUsu);
            $html .= getInputText($idName, $idName, $nomeRegistro, constantes::$CD_CLASS_CAMPO_READONLY, 20);        
        }*/
                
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
        $nmCamposBorracha = array($idIDUsu,$idName, $idemail, $idChaveDadosUsu, $idCampoUsuDesativado);
        $html .= getBorracha($nmCamposBorracha); 
        //bibli*.demanda.js                
        if(!isColecaoVazia($arrayParamJSTransferirDados)){
            $temJSTransferirDados = getAtributoComoBooleano($arrayParamJSTransferirDados[0], true);
            $idChaveLupaAuxiliar = $arrayParamJSTransferirDados[1];
            $idCampoHTMLChaveLupaAuxiliar = $arrayParamJSTransferirDados[2];
            $idAuxiliar = $arrayParamJSTransferirDados[3];
            $dsAuxiliar = $arrayParamJSTransferirDados[4];
            $idAuxiliaremail = getIdComponenteHTMLPorChave($idAuxiliar, $idemailchave);
            $idAuxiliarDados = getIdComponenteHTMLPorChave($idAuxiliar, $idDados);
            
            $scriptTemp .= "\nvar pcampoindados = getElementByIdValido('$idCampoHTMLChaveLupaAuxiliar');";
            //o if abaixo indica que a chave eh distinta daquela usada pelo componente que chamou a funcao, por isso deve mudar o id lupa
            //ocorre quando no lugar de selecionar o responsavel da demanda, esta chamando o revisor '$idChaveLupaAuxiliar'
            $scriptTemp .= "\nif(pcampoindados != null && pcampoindados.value != '$idChaveLupaAuxiliar'){";
            $scriptTemp .= "\ncampoId = getElementByIdValido('$idAuxiliar');";
            $scriptTemp .= "\ncampoNome = getElementByIdValido('$dsAuxiliar');";
            $scriptTemp .= "\ncampoemail = getElementByIdValido('$idAuxiliaremail');";
            $scriptTemp .= "\ncampoDados = getElementByIdValido('$idAuxiliarDados');";
            $scriptTemp .= "\n}";
        }else{
            //padrao eh escrever o js
            $temJSTransferirDados = true;
        }
        
        $script .= "\n\nfunction transferirDadosUsuario(id, nome, email){";
        $script .= "\nvar idIDUsu = \"$idIDUsu\";";
        $script .= "\nvar idName = \"$idName\";";
        $script .= "\nvar idemail = \"$idemail\";"
        . "\nvar idDados = \"$idChaveDadosUsu\";"
        . "\nvar campoId = getElementByIdValido(idIDUsu);"
        . "\nvar campoNome = getElementByIdValido(idName);"
        . "\nvar campoemail = getElementByIdValido(idemail);"
        . "\nvar campoDados = getElementByIdValido(idDados);"
        
        . $scriptTemp
        //. "\nalert(id + ' ' + nome);"
        . "\ncampoId.value = id;"
        . "\ncampoNome.value = nome;"
        . "\nif(campoemail!=null){campoemail.value=email;}"
        . "\nif(campoDados!=null){var arraychave=[id,nome,email];campoDados.value=arraychave.join('*');}else{alert('dados nao encontrados');}"
        . "\n}";
                                
        if($temJSTransferirDados){
            $html .= "\n".getTagHtmlJavaScript($script) ."\n";
        }                                
    }
    
    if(isAtributoValido($nmVarJSArrayCaracteristicasUsu) && !isColecaoVazia($colecao)){
        //varDumpAdmin($colecao);
        $arrayVOUSUCaracteristicas = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, $vousu, "id", null, voUsuarioInfo::$nmAtrInCaracteristicas);
        //varDumpAdmin($arrayVOUSUCaracteristicas);
        $script = getJSColecaoComoVariavel($arrayVOUSUCaracteristicas, $nmVarJSArrayCaracteristicasUsu);
        //inclui a variavel com as caracteristicas dos usu no html retornado para ser acessada via js
        $html .= getTagHtmlJavaScript($script);
    }
    
    //traz informacao se o usuario esta desativado
    if(isAtributoValido($indesativado)){        
        $html .= "\n".getInputHidden($idCampoUsuDesativado, $idCampoUsuDesativado, $indesativado);
    }
    
    return $html;
}


function getComboUsuarioResponsavelDemanda($pArray, $cdSetor=null, $nmColunaRespDemanda = null){
    if(!isAtributoValido($nmColunaRespDemanda)){
        $nmColunaRespDemanda = voDemanda::$nmAtrCdPessoaRespUNCT;
    }
    $dbprocesso = new dbUsuarioInfo();
    $filtro = new filtroManterUsuario(false);
    $filtro->cdSetor = $cdSetor;
    $filtro->cdColunaUsuarioDemanda = $nmColunaRespDemanda;
    $filtro->trazerSomenteUsuariosDemanda = true;
    $filtro->cdAtrOrdenacao = voUsuarioInfo::$nmAtrName;
    $colecao = $dbprocesso->consultarFiltroConsultaUsuarioDemanda($filtro);
    //varDumpAdmin(sizeof($colecao));
    
    $select = new select(array());
    $select->getRecordSetComoColecaoSelect(voUsuarioInfo::$nmAtrID, voUsuarioInfo::$nmAtrName, $colecao);
    
    return $select->getHtmlComboArray ( $pArray );
}

function getComboUsuarioPorSetor($pArray, $cdSetor=null, $incaracteristicas=null){
    $dbprocesso = new dbUsuarioInfo();
    $filtro = new filtroManterUsuario(false);
    $filtro->cdSetor = $cdSetor;
    $filtro->inCaracteristicas = $incaracteristicas;
    $filtro->cdAtrOrdenacao = voUsuarioInfo::$nmAtrName;
    
    $isconsultacomhistorico = getAtributoComoBooleano($pArray[14]);
    if($isconsultacomhistorico){
        $filtro->isConsultarComHistorico = $isconsultacomhistorico;
        $filtro->voConsultarComHistorico = new voUsuarioInfo();
        $nmtabela = vousuario::getNmTabela();
        $filtro->colecaoAtributosRetornoComHistorico = array("$nmtabela.".voUsuarioInfo::$nmAtrID, "$nmtabela.".voUsuarioInfo::$nmAtrName);
    }
        
    $filtro->isRetornarQueryCompleta = false;
    $colecao = $dbprocesso->consultarSetorUsuario($filtro);
    
    $select = new select(array());
    $select->getRecordSetComoColecaoSelect(voUsuarioInfo::$nmAtrID, voUsuarioInfo::$nmAtrName, $colecao);
    
    return $select->getHtmlComboArray ( $pArray );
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

/**
 * 
 * @param vodemanda $vodemanda
 * @param string $idTiporesp
 * @param voUsuarioInfo $vousuinfo
 * @return voFilaDistribuicao
 */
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
		$vofila->anoDemanda = $vodemanda->ano;
		$vofila->cdDemanda = $vodemanda->cd;
		//$vodemanda = new voDemanda();
		$texto = $vodemanda->getMensagemComplementarTelaSucesso(null, false);
		$vofila->idfila = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicaoGeral($vodemanda, $idTiporesp);
		$tpfila = dominioTpFila::getTpFilaPorTpResponsavel($idTiporesp);
		
		$vofila->tpfila = $tpfila;
		$vofila->idUsu =  $cdusu;
		$vofila->cdSetor =  $cdSetor;
		$vofila->obs =  $texto;
	}else{
		//$vodemanda->acrescentarMsgComplementarRetornoTela("Usuário de distribuição '$idTiporesp' não informado.");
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

/**
 * 
 * @param vodemanda $vodemanda
 * @param string $email
 * @param string $textoLinkOpcional
 * @return string
 */
function getLinkPesquisaSatisfacao($vodemanda, $email, $textoLinkOpcional = "CLIQUE.AQUI") {
    $linkpesquisa = constantes::getEnderecoServidorFuncoes () . voUsuarioInfo::getNmTabela () . "/pesquisaSatisfacao.php";
    $requisicaoComplementar = "?" . constantes::$ID_REQ_CD_FUNCAO . "=" . voUsuarioInfo::$CD_FUNCAO_PESQUISA_SATISFACAO;
    $requisicaoComplementar .= "&" . voUsuarioInfo::$nmAtrEmail . "=" . encriptarString ( $email );
    // o email segue validado considerando se tratar do email gestor/fiscal do sistema
    $requisicaoComplementar .= "&" . voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO . "=S";
    if($vodemanda != null){
        $requisicaoComplementar .= "&" . voDemanda::getNmTabela() . "=" . encriptarString($vodemanda->toString(true));
    }

    $linkpesquisa .= $requisicaoComplementar;

    $linkpesquisa = getLinkTexto ( $textoLinkOpcional, $linkpesquisa, "", false, true );

    return $linkpesquisa;
}

/**
 * 
 * @param voPesquisaUsuario $vopesquisa
 */
function incluirPesquisaSatisfacao($vopesquisa) {
    $dbpesquisa = new dbPesquisaUsuario ();
    try {
        $dbpesquisa->incluir ( $vopesquisa );
        $retorno = getMsgHTMLSucesso ( "Pesquisa respondida com sucesso!" );
        $flagsucesso = true;        
    } catch ( excecaoChaveRegistroDuplicado $ex ) {
        $retorno = getMsgHTMLErro("Pesquisa já realizada!");    
    } catch ( Exception $ex ) {
        $retorno = getMsgHTMLErro($ex->getMessage());
    }
    
    if(voMensageria::$ENVIAR_EMAIL_PESQUISA_REALIZADA){
        try {
            $msgConteudo = "Pesquisa de satisfação realizada para a demanda " . $vopesquisa->vodemanda->toString ();
            $email = "daniel.ribeiro@sefaz.pe.gov.br";
            
            if(!$flagsucesso){
                $msgConteudo = "Erro ao realizar pesquisa de satisfação para a demanda " . $vopesquisa->vodemanda->toString (). getMsgHTMLErro("<br><br>$retorno");
            }
            enviarEmail ( "REALIZAÇÃO PESQUISA SATISFAÇÃO", $msgConteudo, true, array (
                    $email
            ), null, true, true );
        } catch ( Exception $ex ) {
            //$retorno = getMsgHTMLErro($ex->getMessage());
        }
    }
    
    
    return $retorno;
}

/**
 * 
 * @param voUsuarioInfo $vousu
 * @param string $idIDUsu tipo de usu responsavel
 */
function getCamposHTMLDadosAuxiliaresResponsavel($vousu, $idIDUsu, $isDadosProxFila=false, $idCampoNomeExibirUsuResp=null){
    
    $idSetor = voUsuarioInfo::$nmAtrCdSetorVinculo;
    /** VEM DO USUARIO */
    $idCampoUsuDesativado = getIdComponenteHTMLPorChave($idIDUsu, voUsuarioInfo::$nmAtrInDesativado);
    $idChaveDadosUsu = getIdComponenteHTMLPorChave($idIDUsu, voDemanda::$ID_REQ_ChaveDadosProxUsuarioFila);
    $idemail = getIdComponenteHTMLPorChave($idIDUsu, voUsuarioInfo::$nmAtrEmail);
    $idCdSetorVinculo = getIdComponenteHTMLPorChave($idIDUsu, $idSetor);
    /** VEM DO USUARIO */
    
    if($vousu != null){
        $dadosUsu = $vousu->getValorChaveDadosUsuarioDistribuicao();        
        $nomeRegistro = $vousu->name;
        $emailregistro = $vousu->email;
        $indesativado = $vousu->inDesativado;
        $cdSetorVinculo = $vousu->cdSetorVinculo ;
        $cdSelecionado = $vousu->id;                
        /** VEM DA DEMANDA */       
                
        //exclusivo para manter os dados do prox usuario da fila
        if($isDadosProxFila){
            //TRANSFORMAR NO FUTURO TODOS OS COMPOENTES DE DADOS DO USU EM 1 SO
            $idInputChaveDadosUsu = voDemanda::$ID_REQ_ChaveDadosProxUsuarioFila;
            $idinputCd = voDemanda::$ID_REQ_CdProxUsuarioFila;
            $idinputNm = voDemanda::$ID_REQ_NmProxUsuarioFila;
            $idinputEmail = voDemanda::$ID_REQ_EmailProxUsuarioFila;
            $idinputtp = voDemanda::$ID_REQ_TpProxUsuarioFila;            
            
            $retorno .= getInputHidden($idInputChaveDadosUsu, $idInputChaveDadosUsu, $dadosUsu);
            $retorno .= getInputHidden($idinputCd, $idinputCd, $cdSelecionado);
            $retorno .= getInputHidden($idinputNm, $idinputNm, $nomeRegistro);
            $retorno .= getInputHidden($idinputEmail, $idinputEmail, $emailregistro);
            $retorno .= getInputHidden($idinputtp, $idinputtp, $idIDUsu);
            
            $retorno .= getInputHidden($idSetor, $idSetor, $cdSetorVinculo);
                                    
        }
        /** VEM DA DEMANDA */
    } 
    
    if(!$isDadosProxFila){
        $retorno .= getInputHidden($idIDUsu, $idIDUsu, $cdSelecionado);
        $retorno .= getInputHidden($idCdSetorVinculo, $idCdSetorVinculo, $cdSetorVinculo);
    }
    //campos que permitem vazio
    //ver possibilidade de alterar: herdado do metodo anterior
    $retorno .= getInputHidden($idChaveDadosUsu, $idChaveDadosUsu, $dadosUsu);
    $retorno .= getInputHidden($idemail, $idemail, $emailregistro);

    if(isAtributoValido($idCampoNomeExibirUsuResp)){
        $retorno .= getInputText($idCampoNomeExibirUsuResp, $idCampoNomeExibirUsuResp, $nomeRegistro, constantes::$CD_CLASS_CAMPO_READONLY, 20);
    }

    if(isAtributoValido($indesativado)){
        $retorno .= getInputHidden($idCampoUsuDesativado, $idCampoUsuDesativado, $indesativado);
    }
    
    return $retorno;
}

?>