<?php
//include_once("../../config_lib.php");
include_once(caminho_vos . "dbpessoa.php");
include_once(caminho_vos . "vogestor.php");
include_once(caminho_filtros. "filtroManterPessoa.php");
include_once (caminho_funcoes . "contrato/biblioteca_htmlContrato.php");

function getHTMLInputNumDocumentoPessoa($ID, $Name, $value="", $class = "camponaoobrigatorio"){
	return getInputText($ID
						, $Name
						, $value
						, $class,
						dominioTpDOCPessoa::$TAMANHO_HTML,
						dominioTpDOCPessoa::$NUM_MAX_CARACTER_HTML,
						" onkeyup='formatarCampoCNPFouCNPJ(this, event);' ");
}

function formataEmail($mail){
	$retorno = str_replace(" ", "", $mail);
	$retorno = str_replace(",", ";", $retorno);
	return $retorno;
}

function getHTMLConsultaPorDemanda($chave, $isFuncaoInserirDados=false){
	$vo = new voDemanda ();
	$vo->getChavePrimariaVOExplodeParam ( $chave );
	$colecao= consultarDadosHTMLDemanda ( $vo );
	
	if(!isColecaoVazia($colecao)){
		$vo->getDadosBanco($colecao[0]);
		$colecaoContrato = converteRecordSetEmColecaoVOsContrato ( $colecao );
		
		$retorno = "<TR><TD>Título: <INPUT type='text' value='" . $vo->texto . "'  class='camporeadonly' size='70' readonly></TD></TR>";
		// vai na bibliotacontrato
		//var_dump($colecaoContrato);
		if(!isColecaoVazia($colecaoContrato)){
			$retorno = $retorno . getColecaoContratoDet ( $colecaoContrato );
		}else{
			if($isFuncaoInserirDados){
				$retorno = $retorno . "<br>CNPJ/CPF imputada:" . getHTMLInputNumDocumentoPessoa(voPA::$nmAtrNumDocImputada,
						voPA::$nmAtrNumDocImputada, "", constantes::$CD_CLASS_CAMPO_OBRIGATORIO);
				$retorno .= voPA::getMensagemCadastroImputada();
			}
		}
	}else{
		$stringTexto = getHTMLTextoObjetoNaoEncontrato();
		$retorno = $stringTexto;
	}
	
	return $retorno; 
}
function getHTMLConsultaPorPAAP($chave){
	$vo = new voPA();
	$vo->getChavePrimariaVOExplodeParam ( $chave );
	$colecaoContrato = consultarContratosPAAP ( $vo );
	if(!isColecaoVazia($colecaoContrato)){
		$vo->getDadosBanco($colecaoContrato[0]);	
		$colecaoContrato = converteRecordSetEmColecaoVOsContrato ( $colecaoContrato );
	}
	// vai na bibliotacontrato
	$retorno = $retorno . getColecaoContratoDet ( $colecaoContrato );
	return $retorno;	
}
function getDadosContratada($chave, $voentidade = null, $funcao = null) {
	$isConsultaPessoaPorDemanda = $voentidade == "vodemanda";
	$isConsultaPessoaPorPAAP = $voentidade == "voPA";
	$isConsultaPorContrato = !($isConsultaPessoaPorDemanda || $isConsultaPessoaPorPAAP);
	
	//echo $chave;
	if ($chave != null && $chave != "") {
		if ($isConsultaPorContrato) {				
			$vo = new vocontrato ();
			$vo->getChavePrimariaVOExplodeParam ( $chave );
			$arrayseparador = explode("*", $chave);
			//PEGA O ULTIMO ELEMENTO
			//CONFORME FUNCAO carregaDadosContratada DA BIBLIO*pessoa.js java script
			$isInformarDadosDemandasAConsolidar = $arrayseparador[sizeof($arrayseparador)-1];
			//varDumpAdmin($arrayseparador);			
			$isInformarDadosDemandasAConsolidar = $isInformarDadosDemandasAConsolidar == "S";
			if($isInformarDadosDemandasAConsolidar){
				$countATENCAO = 1;
				$arraytemp = getHTMLInfoDemandasAConsolidar($countATENCAO, $vo);				
				$htmltemp = $arraytemp[0];
				if(isAtributoValido($htmltemp)){
					$htmltemp = "<br>$htmltemp";
				}
			}
			//echo $chave;
			$recordSet = consultarPessoasContrato ( $vo, $vo->sqEspecie != null);
							
			$retorno = getCampoContratada ( "", "", $chave );
			if ($recordSet != "") {
				// $colecaoColunasAgrupar = array(vopessoa::$nmAtrDoc, vopessoa::$nmAtrNome);
				// $recordSet = getRecordSetGroupBy($recordSet, $colecaoColunasAgrupar);
				$tam = count ( $recordSet );

				//$retorno = "";
				
				//bota a lupa sempre pro mater
				$retorno = "";
				$lupaTemp = getLupaContratoMaterPorChaveHTML($chave);
				
				for($i = 0; $i < $tam; $i ++) {
					$registro = $recordSet [$i];
					$vopessoa = new vopessoa();
					$vopessoa->getDadosBanco($registro);
					
					$retorno .= getCampoContratada ( $registro [vopessoa::$nmAtrNome], $registro [vopessoa::$nmAtrDoc], $chave, null, $vopessoa) . "<br>";
				}
				
				$retorno = removerUltimaString("<br>", $retorno);
				$retorno = $lupaTemp. $retorno;
				
				//aproveita pra trazer dados complementares contrato
				$idcarac = vocontrato::$nmAtrInCaracteristicas;
				$incaraccontrato = $registro[vocontrato::$nmAtrInCaracteristicas];
				$retorno .= getInputHidden($idcarac, $idcarac, $incaraccontrato);				

			}
			
			$retorno .= $htmltemp; 
		
		} else {
			if($isConsultaPessoaPorDemanda){
				$retorno =	getHTMLConsultaPorDemanda($chave, $funcao == constantes::$CD_FUNCAO_INCLUIR);
			}else{
				$retorno =	getHTMLConsultaPorPAAP($chave);
			}
		}
	}
	
	return $retorno;
}
function getLupaContratoMaterPorChaveHTML($chave){
	//bota a lupa sempre pro mater
	$voContTemp = new vocontrato();
	$voContTemp->getChavePrimariaVOExplodeParam($chave);
	
	if($voContTemp->cdEspecie == null){
		$voContTemp->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	}
	if($voContTemp->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
		$voContTemp->sqEspecie = 1;
	}	
	//echo $voContTemp->sqEspecie;
	/*$voContTemp->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$voContTemp->sqEspecie = 1;*/
	$chaveTemp = $voContTemp->getValorChaveHTML();
	//echo $chaveTemp;
	return getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveTemp );	
}
function converteRecordSetEmColecaoVOsContrato($colecao) {
	$retorno = "";
	if (! isColecaoVazia ( $colecao )) {
		foreach ( $colecao as $registrobanco ) {
			$vocontrato = new vocontrato ();
			$vocontrato->getDadosBanco ( $registrobanco );
			
			if(isContratoValido($vocontrato)){
				$retorno [] = $vocontrato;
			}
		}
	}

	return $retorno;
}

/**
 * passa a usar o ID usuario no lugar do cd pessoa 
 * @param array $arrayParam
 * @param string $isTrazerHistoricoATJ
 * @return string
 */
function getComboPessoaRespATJAArray($arrayParam, $isTrazerHistoricoATJ=false){
	$dbprocesso = new dbUsuarioInfo();
	$vo = new voUsuarioInfo();
	$filtro = new filtroManterUsuario(false);
	$filtro->isTrazerHistoricoRespATJ = $isTrazerHistoricoATJ;
	$filtro->setCdHistorico(constantes::$CD_NAO, $vo);
	$filtro->inCaracteristicas = array(dominioUsuarioCaracteristicas::$CD_ATJA);
	
	if(!$isTrazerHistoricoATJ){
		$recordset = $dbprocesso->consultarTelaConsulta($vo, $filtro);
	}else{
		$filtro->cdColunaUsuarioDemanda = voDemanda::$nmAtrCdPessoaRespATJA;
		$recordset = $dbprocesso->consultarFiltroConsultaUsuarioDemanda($filtro);		
	}
	
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(voUsuarioInfo::$nmAtrID, vousuario::$nmAtrName, $recordset);

	return $select->getHtmlComboArray ( $arrayParam );	
}

/**
 * metodo criado para exibir os servidores que instruiram PAAP, mesmo para aqueles que ja perderam essa funcao
 * eh uma marreta para o nao funcionamento correto de vigencia
 * @param string $idCampo
 * @param string $nmCampo
 * @param string $cdOpcaoSelecionada
 * @param string $classCampo
 * @param string $tagHtml
 * @return string
 */
function getComboPessoaRespPAConsulta($idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml, $comCampoHiddenACompararBanco = false){
	$dbprocesso = new dbpessoa();
	$recordset = $dbprocesso->consultarPessoaManterConsultaPAAP();
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(vopessoa::$nmAtrCd, vopessoa::$nmAtrNome, $recordset);
	
	$arrayCombo = array($idCampo, $nmCampo, $cdOpcaoSelecionada, true, false, $classCampo, false, $tagHtml);
	$arrayCombo[9] = $comCampoHiddenACompararBanco;
	
	//return $select->getHtmlCombo ( $idCampo, $nmCampo, $cdOpcaoSelecionada, true, $classCampo, false, $tagHtml );
	return $select->getHtmlComboArray ($arrayCombo);

}

function getComboPessoaRespATJAConsulta($arrayParam){
	$dbprocesso = new dbpessoa();
	$recordset = $dbprocesso->consultarPessoaManterConsultaPAAP();
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(vopessoa::$nmAtrCd, vopessoa::$nmAtrNome, $recordset);
			
	return $select->getHtmlComboArray ( $arrayParam );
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
	//$voDemanda = $array[9];
		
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
		
		//$filtro->isRetornarQueryCompleta = true;	
		//$colecao = $dbprocesso->consultarSetorUsuario($filtro);
		//varDumpAdmin($querycompleta);
	}
	
	//$filtro->isRetornarQueryCompleta = false;	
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
			//$arrayVOUSU = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, $vousu, "id", "name");
			$arraytemp = array($colecao, $vousu, "id");
			$arraytemp[5] = $cdSelecionado;
			$arrayVOUSU = getColecaoVOEntidadeDeUMAColecaoRegistroArray($arraytemp);
			
			$voususelecionado = $arrayVOUSU[$cdSelecionado];
			//varDumpAdmin($arrayVOUSU);
			//$nomeRegistro = $arrayVOUSU[$cdSelecionado];
			//$voususelecionado = new voUsuarioInfo();
			$nomeRegistro = $voususelecionado->name;
			$loginregistro = $voususelecionado->login;
			//varDumpAdmin($loginregistro);
		}

		$idlogin = getIdComponenteHTMLPorChave($idIDUsu, voUsuarioInfo::$nmAtrLogin);
		$html .= getInputHidden($idIDUsu, $idIDUsu, $cdSelecionado);  
		$html .= getInputHidden($idlogin, $idlogin, $loginregistro);		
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
		$nmCamposBorracha = array($idIDUsu,$idName, $idlogin);
		$html .= getBorracha($nmCamposBorracha);
		//bibli*.demanda.js

		/*
		 var pcampoindadospessoa = getElementByIdValido("<?=voContratoInfo::$IDREQInConsultaDadosPessoa?>");
		 if(pcampoindadospessoa.value == "<?=voContratoInfo::$nmAtrCdPessoaFiscal?>"){
			pcampocdpessoa = getElementByIdValido("<?=voContratoInfo::$nmAtrCdPessoaFiscal?>");
			pcampodspessoa = getElementByIdValido("<?=voContratoInfo::$IDREQNmPessoaFiscal?>");
			}
			*/

		if(!isColecaoVazia($arrayParamJSTransferirDados)){
			$temJSTransferirDados = getAtributoComoBooleano($arrayParamJSTransferirDados[0], true);
			$idChaveLupaAuxiliar = $arrayParamJSTransferirDados[1];
			$idCampoHTMLChaveLupaAuxiliar = $arrayParamJSTransferirDados[2];
			$idAuxiliar = $arrayParamJSTransferirDados[3];
			$dsAuxiliar = $arrayParamJSTransferirDados[4];

			$nmvarJSParamAuxiliarTransferirDados = "varJSParamAuxiliarTransferirDados";
			$strJSPAram = getColecaoComoVariavelJS(array($temJSTransferirDados, "'$idAuxiliar'", "'$dsAuxiliar'"), $nmvarJSParamAuxiliarTransferirDados);
				
			//$script .= $strJSPAram;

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
	
	if(isAtributoValido($nmVarJSArrayCaracteristicasUsu) && !isColecaoVazia($colecao)){
		//varDumpAdmin($colecao);		
		$arrayVOUSUCaracteristicas = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, $vousu, "id", null, voUsuarioInfo::$nmAtrInCaracteristicas);		
		$script = getJSColecaoComoVariavel($arrayVOUSUCaracteristicas, $nmVarJSArrayCaracteristicasUsu);
		//inclui a variavel com as caracteristicas dos usu no html retornado para ser acessada via js
		$html .= getTagHtmlJavaScript($script);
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
	
	/*$filtro->isRetornarQueryCompleta = true;
	$colecao = $dbprocesso->consultarSetorUsuario($filtro);
	$filtro->imprimeQueryCompleta();*/	
	
	$filtro->isRetornarQueryCompleta = false;
	$colecao = $dbprocesso->consultarSetorUsuario($filtro);	
	
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(voUsuarioInfo::$nmAtrID, voUsuarioInfo::$nmAtrName, $colecao);
	
	return $select->getHtmlComboArray ( $pArray );
}

function getComboPessoaRespPA($idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml){	
	$dbprocesso = new dbpessoa();
	$filtro = new filtroManterPessoa(false);
	$filtro->cdvinculo = dominioVinculoPessoa::$CD_VINCULO_SERVIDOR;
	$filtro->inAtribuicaoPAAP = constantes::$CD_SIM;
	$filtro->cdAtrOrdenacao = null;
	$recordset = $dbprocesso->consultarPessoaManter($filtro, false);
		
	$select = new select(array());
	$select->getRecordSetComoColecaoSelect(vopessoa::$nmAtrCd, vopessoa::$nmAtrNome, $recordset);
	
	return getComboColecaoGenerico($select->colecao, $idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml);
	
}

function getComboPessoaPregoeiro($idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml){
	$dbprocesso = new dbpessoa();
	$filtro = new filtroManterPessoa(false);
	$filtro->cdvinculo = dominioVinculoPessoa::$CD_VINCULO_SERVIDOR;
	$filtro->inAtribuicaoPregoeiro = constantes::$CD_SIM;
	$filtro->cdAtrOrdenacao = null;
	$recordset = $dbprocesso->consultarPessoaManter($filtro, false);

	$select = new select(array());
	//$select->getRecordSetComoColecaoSelect(vopessoa::$nmAtrCd, vopessoa::$nmAtrNome, acrescentarCdCPLNomePregoeiro($recordset));
	$select->getRecordSetComoColecaoSelect(vopessoa::$nmAtrCd, vopessoa::$nmAtrNome, $recordset);

	return getComboColecaoGenerico($select->colecao, $idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml);
}

/*function acrescentarCdCPLNomePregoeiro($recordset){
	for($i =0 ; $i<sizeof($recordset);$i++){
		$registro = $recordset[$i];
		$nmpessoa = $registro[vopessoa::$nmAtrNome];
		$registro[vopessoa::$nmAtrNome] = $nmpessoa . "-" . dominioComissaoProcLicitatorio::getCPLPorPregoeiro($nmpessoa, true);
		$recordset[$i] = $registro;
	}	
	
	return $recordset;
}*/


function getComboPessoaVinculo($idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml){
	$dominioVinculo = new dominioVinculoPessoa();
	return getComboColecaoGenerico($dominioVinculo->colecao, $idCampo, $nmCampo, $cdOpcaoSelecionada, $classCampo, $tagHtml, false);
}

function getComboGestorResponsavel($cdGestor){
	$pCdOpcaoSelecionada = null;
	$db = new dbpessoa();
	$recordSet = "";
		
		$retorno = "";		
		
		if($cdGestor != "")
			$recordSet = $db->consultarGestorPorParam($cdGestor);
		//var_dump($recordSet);	
		$tam = count($recordSet);
		//echo $tam;	
		
		if($recordSet != "" && $tam > 0){
			
			$retorno .= "<TABLE class='tabeladados' cellpadding='0' cellspacing='0'>\n";
			$retorno .= "<TR>\n";
			$retorno .= "<TH class='headertabeladados' width='1%'>X</TH>\n";
			$retorno .= "<TH class='headertabeladados' width='1%'>Código</TH>\n";
			$retorno .= "<TH class='headertabeladados' width='90%'>Descrição</TH>\n";
			$retorno .= "</TR>\n";
			
			for($i=0;$i<$tam;$i++){
				
				$cd = $recordSet[$i][vogestor::$nmAtrCd];
				$checked = "";
				if($cd == $pCdOpcaoSelecionada)
					$checked = "checked";				
				
				$retorno .= "<TR>\n";
				$retorno .= "<TD class='tabeladados' width='1%'>" . getRadioButton(vogestor::$nmAtrCd, vogestor::$nmAtrCd, $cd ,$checked,"") . "</TD>\n";
				$retorno .= "<TD class='tabeladados' width='1%'>" . complementarCharAEsquerda($cd ,"0", TAMANHO_CODIGOS) . "</TD>\n";
				$retorno .= "<TD class='tabeladados' width='90%'>". $recordSet[$i][vogestor::$nmAtrDescricao] . "</TD>\n";
				$retorno .= "</TR>\n";
			}
			
			$retorno .= "</TABLE>\n";
		
	}

	return $retorno;
}

function getContratadaContratoRegistro($vocontrato, $cdFuncao = null){
	$retorno = null;
	$colecao = consultarPessoasContrato($vocontrato, false, true);
	if(!isColecaoVazia($colecao)){				
		if(sizeof($colecao)>1){
			throw new excecaoGenerica("Mais de uma contratada encontrada. Regularize o contrato e tente novamente.");
		}
	}else{
		//tenta uma segunda vez
		//consulta sem dados atualizados
		$colecao = consultarPessoasContrato($vocontrato);
		if(!isColecaoVazia($colecao)){
			if(sizeof($colecao)>1){
				throw new excecaoGenerica("Mais de uma contratada encontrada. Regularize o contrato e tente novamente.");
			}				
		}else{		
			throw new excecaoGenerica("Contratada não encontrada.");
		}
	}
		
	$retorno = $colecao[0];
	return $retorno;
}

function consultarPessoasContrato($voContrato, $pIsChaveCompleta=false, $isTrazerFornecedorAtualizado=false){
	//$voContrato = new vocontrato();
	$filtro = new filtroManterPessoa(false);
	//$filtro->voPrincipal = new vopessoa();
	
	$filtro->anoContrato = $voContrato->anoContrato;
	$filtro->cdContrato = $voContrato->cdContrato;
	$filtro->tpContrato = $voContrato->tipo;
	if($pIsChaveCompleta){
		$filtro->cdEspecieContrato = $voContrato->cdEspecie;
		$filtro->sqEspecieContrato = $voContrato->sqEspecie;
		//echo $filtro->cdEspecieContrato ;
	}

	$filtro->setaFiltroConsultaSemLimiteRegistro();
	//traz so os contratos vigentes
	$filtro->inDesativadoContrato = 'N';
	if($isTrazerFornecedorAtualizado){
		$filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;
		$filtro->dtVigencia = $voContrato->dtAssinatura;
	}
	//seta clausula group by
	$filtro->groupby = array(vopessoa::$nmAtrDoc, vopessoa::$nmAtrNome);
	$filtro->cdAtrOrdenacao = vocontrato::$nmAtrSqContrato;
	$filtro->cdOrdenacao = constantes::$CD_ORDEM_CRESCENTE;

	$db = new dbpessoa();
	//varDumpAdmin($filtro);
	$colecao = $db->consultarPessoaContratoFiltro($filtro);

	return $colecao;
}

function consultarVOPessoaDocumento($numDoc, $pDataVigencia = null, $levantarExcecao=true){
	$retorno = consultarPessoaDocumento($numDoc, $pDataVigencia, $levantarExcecao);
	if(is_array($retorno)){
		if(!$levantarExcecao){
			$vopessoa = $retorno;
		}
	}else{
		$vopessoa = new vopessoa();
		$vopessoa->getDadosBanco($retorno);
	}
	
	return $vopessoa;
}
function consultarPessoaDocumentoEmail($numDoc=null, $email=null, $pDataVigencia = null, $levantarExcecao=true){

	$filtro = new filtroManterPessoa(false);	
	if(isAtributoValido($numDoc)){
		$numDoc = documentoPessoa::getNumeroDocSemMascara($numDoc);
		$filtro->doc = $numDoc;
	}else if(isAtributoValido($email)){
		$filtro->email = $email;
	}else if($levantarExcecao){
		throw new excecaoAtributoInvalido("Documento/Email nulo inválido.");
	}		
	
	$filtro->dtVigencia = $pDataVigencia;
	//echo $numDoc;
	//seta clausula group by
	$filtro->groupby = array(vopessoa::$nmAtrCd);
	$filtro->cdAtrOrdenacao = vopessoa::$nmAtrCd;
	$filtro->cdOrdenacao = constantes::$CD_ORDEM_CRESCENTE;

	$db = new dbpessoa();
	$colecao = $db->consultarTelaConsulta($filtro);

	$msgpessoa = "Não existe pessoa em '".vopessoa::getTituloJSP()."' com o documento CPF/CNPJ em questão.";
	if($levantarExcecao){
		if(isColecaoVazia($colecao)){
			throw new excecaoConsultaVazia($msgpessoa);
		}

		if(sizeof($colecao)>1){
			throw new excecaoConsultaVazia("Verifique o cadastro de pessoas. Existe mais de um registro associado ao documento.");
		}
	}

	$retorno = $colecao[0];
	if(!$levantarExcecao){
		$retorno = $colecao;
	}

	return $retorno;
}

function consultarPessoaDocumento($numDoc, $pDataVigencia = null, $levantarExcecao=true){
	if($levantarExcecao && !isAtributoValido($numDoc)){
		throw new excecaoAtributoInvalido("Documento nulo inválido.");		
	}
	
	$filtro = new filtroManterPessoa(false);
	$numDoc = documentoPessoa::getNumeroDocSemMascara($numDoc);
	$filtro->doc = $numDoc;
	$filtro->dtVigencia = $pDataVigencia;
	//echo $numDoc;
	//seta clausula group by
	$filtro->groupby = array(vopessoa::$nmAtrCd);
	$filtro->cdAtrOrdenacao = vopessoa::$nmAtrCd;
	$filtro->cdOrdenacao = constantes::$CD_ORDEM_CRESCENTE;
	
	$db = new dbpessoa();
	$colecao = $db->consultarPessoaManter($filtro, false);
	
	//ECHO "AQUI";
	$msgpessoa = "Não existe pessoa em '".vopessoa::getTituloJSP()."' com o documento CPF/CNPJ em questão.";
	if($levantarExcecao){
		if(isColecaoVazia($colecao)){
			throw new excecaoConsultaVazia($msgpessoa);
		}
		
		if(sizeof($colecao)>1){
			throw new excecaoConsultaVazia("Verifique o cadastro de pessoas. Existe mais de um registro associado ao documento.");
		}
	}
	
	$retorno = $colecao[0];
	if(!$levantarExcecao){
		$retorno = $colecao;
	}
	
	return $retorno;
}

function getCampoHTMLDoc($pDocContratada){
	if(isAtributoValido($pDocContratada)){
		$doc = new documentoPessoa($pDocContratada);
		$docComMascara = $doc->formata();
		$sizeDoc = strlen($docComMascara);
		
		$descricao = "CNPJ/CNPF";
		if($doc->valida()){
			$sizeDoc = 18;
		}else{
			//convencionou-se para NIF (ver convenio com a UNIVERSIDADE AMILCAR CABRAL - UAC)
			//nao temos informacao sobre esse tpdodc por enquanto
			if($sizeDoc == 9){
				$descricao = getTextoHTMLMouseOverTag("NIF", "Entidade Internacional");
			}else{
				$descricao = getTextoHTMLMouseOverTag("Doc.", "Documento desconhecido");
			}			
		}		
	
		$retorno .= "&nbsp;$descricao: <INPUT type='text' class='camporeadonlyalinhadodireita' size=".$sizeDoc. " readonly value='". $docComMascara."' ".$javaScript.">\n";
		$retorno .= "<INPUT type='hidden' id='" . vopessoa::$ID_DOC_DADOS_CONTRATADA. "' name='".vopessoa::$ID_DOC_DADOS_CONTRATADA."' value='".$pDocContratada."' >\n";
	}
	return $retorno;
}

function getCampoContratada($pNmContratada, $pDocContratada, $pChaveContrato, $complemento=null, $vopessoa=null){

	$retorno = "Contratado: <INPUT type='text' class='camporeadonly' size=50 readonly value='NÃO ENCONTRADO - VERIFIQUE O CONTRATO'>\n";
	if($pNmContratada != ""){
		
		$javaScript = "onLoad=''";
		$retorno = "Contratado: <INPUT type='text' class='camporeadonly' size=40 readonly value='".$pNmContratada."' ".$javaScript.">\n";
		if($vopessoa != null){
			$retorno .= getLinkPesquisaVO($vopessoa, null, "pessoa.png");
			//echo teste;
		}

		$retorno .= "<INPUT type='hidden' id='" . vopessoa::$ID_NOME_DADOS_CONTRATADA . "' name='".vopessoa::$ID_NOME_DADOS_CONTRATADA."' value='".$pNmContratada."' >\n";
		
		$retorno .= getCampoHTMLDoc($pDocContratada);
				
		if($complemento != null && $complemento != ""){
			$retorno .= "<br>". getTextoHTMLNegrito(getTextoHTMLFonteParametros($complemento,1))."\n";
		}
		
	}
	
	$idContrato = vopessoa::$ID_CONTRATO . $pChaveContrato;
	//echooAdmin($idContrato);
	
	//vai em colchete porque podem ser retornados mais de um contrato
	$retorno .= "<INPUT type='hidden' id='" . $idContrato. "' name='".vopessoa::getID_REQ_ColecaoContrato()."' value='".$pChaveContrato."' onLoad='alert(this.name);'>\n";

	return $retorno;
}

function temPAAPAbertoPorPessoa($docContratada, $pLevantaExcecao = true) {
	$temPaapPorDoc = false;

	if($docContratada == null){
		if($pLevantaExcecao){
			throw new excecaoGenerica("Para consulta de PAAP´s, o documento do fornecedor deve ser informado.");
		}
	}else{
		$filtro = new filtroManterPA(false);
		$filtro->doc = $docContratada;

		$db = new dbPA();
		$colecao = $db->consultarPAAP(new voPA(), $filtro);
		$temPaapPorDoc = !isColecaoVazia($colecao);
	}

	$retorno = $temPaapPorDoc;
	return $retorno;
}

function getComponenteHTMLContratada($array){		
	$idNomeContratada = $array[0];
	$idDocContratada=$array[1];
	$nomecontratada=$array[2];
	$docContratada=$array[3];

	$nmCampoPessoaDsArray=$array[4];
	$nmCampoDocPessoaArray=$array[5];

	$jsOpcional=$array[6];
	$nmBorracha=$array[7];
	$isDetalhamento =getAtributoComoBooleano($array[8]);
	
	$nmlupa = "teste1";
	$nmBorracha = "teste2";

	$arrayparamnovocomponentecontratada[] = $idDocContratada;
	$arrayparamnovocomponentecontratada[] = $idNomeContratada;

	$nmcolecaoComponentecontratada = "arrayVarContratada";
	$required = "";	
	$botoes = "";
	
	if(!$isDetalhamento){
		//inclui os botoes pra clonar
		$arrayparamnovocomponentecontratada[] = $nmlupa;
		$arrayparamnovocomponentecontratada[] = $nmBorracha;		

		$colecaocomponente = getJSColecaoComoVariavel($arrayparamnovocomponentecontratada, $nmcolecaoComponentecontratada);
		$html .= getTagHtmlJavaScript($colecaocomponente);	
		
		$jsonclickContratada = "criarNovoComponenteContratada('contratada', $nmcolecaoComponentecontratada)\"";
			
			//echo getLinkPesquisa("../pessoa");
		$link = "../pessoa";
		$link = "javascript:" . $jsOpcional . "abrirJanelaAuxiliar('$link',true, false, false);\" ";
	
		$botoes .= getImagemLinkArray(array($link, "lupa.png", $nmlupa));
		$nmCamposDocApagar = array(
		$nmCampoPessoaDsArray,
		$nmCampoDocPessoaArray,
		);
		//echo getBorracha($nmCamposDocApagar, "");
	
		$botoes .=  getBorrachaArray(array($nmCamposDocApagar, $nmBorracha));
		
		$botoes .="\n&nbsp;" . getImagemLink ("javascript:$jsonclickContratada", "sinal_mais.gif" )
		. "&nbsp;" . getImagemLink ("javascript:limparDiv('contratada')", "sinal_menos.gif" );
		$required = "required";		
	}	
	
    $arraydoccontratada = explode(constantes::$CD_CAMPO_SEPARADOR, $docContratada);
    $tam = sizeof($arraydoccontratada);	
    $doc = $arraydoccontratada[0];
    $nome = ""; 
    if(isAtributoValido($doc)){
    	$registropessoa = consultarPessoaDocumento($doc);
    	$nome = $registropessoa[vopessoa::$nmAtrNome];
    }
	$html .= "<INPUT type='text' id='$idNomeContratada' name='$nmCampoPessoaDsArray'
	            value='$nome'  class=camporeadonly size=50 readonly $required>
	            | CNPJ/CNPF:
	            <INPUT type='text' id='$idDocContratada' name='$nmCampoDocPessoaArray'  
	            value='" . documentoPessoa::getNumeroDocFormatado($doc) . "'  
	            onkeyup='formatarCampoCNPFouCNPJ(this, event);' class='camporeadonly' size='20' maxlength='40'  readonly $required>";
	
	$html .=  $botoes;	

	$html .=  "<div id='contratada'>$complementoDIV</div>";
	
	if($tam > 1){
		$indice=1;
		$scriptjsexecutar = "";
		for(;$indice<$tam;$indice++){
			//da nome a nova variavel js
			$nmcolecaoComponentecontratadanova = $nmcolecaoComponentecontratada . $indice;
			$arraydadoscomplementares = array_merge($arrayparamnovocomponentecontratada, array());
			$doc = $arraydoccontratada[$indice];
			//varDumpAdmin($doc);
			$registropessoa = consultarPessoaDocumento($doc);
			$nome = $registropessoa[vopessoa::$nmAtrNome]; 

			//TUDO DE ACORDO COM A FUNCAO JS QUE CLONA COMPONENTE EM bibli.principal.js
			$arraydadoscomplementares[4] = documentoPessoa::getNumeroDocFormatado($doc); 
			$arraydadoscomplementares[5] = $nome;
			$scriptjsexecutar .=  getJSColecaoComoVariavel($arraydadoscomplementares, $nmcolecaoComponentecontratadanova) . "\n\n";
			$scriptjsexecutar .= "criarNovoComponenteContratada('contratada', $nmcolecaoComponentecontratadanova);\n\n";
		}		
		//executa js
		$html .= getTagHtmlJavaScript($scriptjsexecutar);	
		
	}	
	
	return $html;
}


?>