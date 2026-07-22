<?php
//include_once("../../config_lib.php");
include_once (caminho_funcoes . "contrato/biblioteca_htmlContrato.php");


/**
 * quando o contrato tem valor alto, publicamos o valor anual para nao gerar efervescencia
 * @param vocontrato $termo
 * @return boolean
 */
function isPublicarValorAnual($termo){	
	$datainicio = $termo->dtVigenciaInicial;
	$datafim = $termo->dtVigenciaFinal;
	//$termo = new vocontrato();
	$valor = $termo->vlGlobalSQL;	
	
	//$qtdMeses = getQtdMesesEntreDatas($datainicio, $datafim);
	
	$arraynumMeses = getNumMesesUltimaProrrogContratoEventoArray($termo, $termo->dtAssinatura, true,false, null, true);
	$qtdMeses = $arraynumMeses[0];
	//$votermoultprorrog = $arraynumMeses[1];
	
	$isAdesaoSAD = $termo->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
		
	$retorno = $isAdesaoSAD || ($qtdMeses > 12 && $valor > vocontrato::$VL_CONTRATO_ESCONDER_PUBLICACAO);
	//echo "$qtdMeses meses e $valor e retorno $retorno<br>";
	return $retorno;
}

function getModeloPublicacaoPreenchido($registrobanco, $isARP=false, $usarValorAnual=false){
	/*
	 MODELO PUBLICACAO
	 5º T.A. AO C-SAFI Nº 017/17. Prorrogação do prazo de vigência do contrato mater.
	 Contratada: ORGANIZAÇÕES CERCRED LTDA EPP, CNPJ: 11.222.008/0001-19. Vigência: 01.01.2020 a 31.12.2020.
	 */
	$iscontrato = !$isARP;
	$exigevalor = false;
	if($isARP){
		$termo = new voARP();
		$termo->getDadosBanco($registrobanco);
		
		$empresa = $registrobanco[vopessoa::$nmAtrNome];
		$docBase = $registrobanco[vopessoa::$nmAtrDoc];
		$datainicio = getData($termo->dtVigenciaInicio);
		$datafim = getData($termo->dtVigenciaFim);		
		
		$dsorgao = $registrobanco[vogestor::$nmAtrDescricao];
		$dsorgao = vogestor::getDescricaoSigla($dsorgao);		
		$contrato = getTextoHTMLNegrito("ARP".formatarCodigoAno($termo->cd, $termo->ano) . "-" . $dsorgao);
		$objeto = $termo->obs;
		$valor = getMoeda($termo->valor);
		$dataAssinatura = getData($termo->dtAssinatura);
		$exigevalor = true;	 
		
	}else{
		$termo = new vocontrato();
		$termo->getDadosBanco($registrobanco);
		$contrato = getTextoHTMLNegrito(getTextoGridContratoPublicacao($termo));
		
		$exigevalor = in_array($termo->tipo, dominioTipoContrato::getColecaoContratosLAI());
		
		$isAdesaoSAD = $termo->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
		/*if($isAdesaoSAD){
			$message = "Contratos '".dominioTipoContrato::$DS_TIPO_ADESAO_SAD."' possuem texto de publicação próprio. Verifique no SEI relacionado ao '$contrato'.<br>";			
			$publicacao = getTextoHTMLDestacado($message);
			return $publicacao;
			//throw new excecaoGenerica($message);
		}*/
		
		$voContratoInfo = new voContratoInfo();
		$voContratoInfo->getDadosBanco($registrobanco);
		$isEscopo = getAtributoComoBooleano($voContratoInfo->inEscopo);
		$caracInfo = $voContratoInfo->inCaracteristicas;
		
		$empresa = $registrobanco[vocontrato::$nmAtrContratadaContrato];
		$docBase = $termo->docContratada;
		$datainicio = $termo->dtVigenciaInicial;
		$datafim = $termo->dtVigenciaFinal;	
		
		/*$exibirEspecie = !in_array($termo->cdEspecie, dominioEspeciesContrato::getColecaoTermosNaoNumeradosPublicacao());
		$contrato = getTextoHTMLNegrito(getTextoGridContrato($termo, null, false, true, $exibirEspecie));*/		
		
		$carac = $termo->inCaracteristicas;
		//varDumpAdmin($termo);
		$isprorrog = isAtributoValido($carac) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO, $carac);
		$isAcrescimo = isAtributoValido($carac) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_ACRESCIMO, $carac);
		$isSupressao = isAtributoValido($carac) && existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_SUPRESSAO, $carac);
		$isReajuste = isAtributoValido($carac) && existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $carac);
		$isEncerramento = in_array($termo->cdEspecie, dominioEspeciesContrato::getColecaoTermosEncerramento());
		$isAumentaValor = isAtributoValido($carac) && existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAumentoDespesa()), $carac);
		
		$objeto = $termo->objeto;
		$resumirobjeto = $isprorrog || $isAcrescimo || $isSupressao || $isReajuste || $isEncerramento;
		if($resumirobjeto){
			$conectemp = "";
			if($isprorrog){
				$definicaoobjeto .= $conectemp."Prorrogação";
				$conectemp = ",";
			}
			if($isAcrescimo){
				$definicaoobjeto .= $conectemp."Acréscimo";
				$conectemp = ",";
			}
			if($isSupressao){
				$definicaoobjeto .= $conectemp."Supressão";
				$conectemp = ",";
			}
			if($isReajuste){
				$definicaoobjeto .= $conectemp."Reajuste";
				$conectemp = ",";
			}
			if($isEncerramento){
			    $definicaoobjeto .= $conectemp."Extinção";
			    $conectemp = ",";
			}		
			$objeto = "$definicaoobjeto Contratual";
		}
		
		isProrrogacaoValida($termo, $voContratoInfo);
		$valor = $termo->vlGlobal;
		$dsValorTemp = " Global";
		
		$array = array($termo, $voContratoInfo);
		$permiteDtFimNula = isPermiteDtFimVigenciaTermoNula($array);
		$dataAssinatura = $termo->dtAssinatura;
	}
		
	$doc = documentoPessoa::getNumeroDocFormatado($docBase);
	$tpdoc = dominioTpDOCPessoa::getDescricao(documentoPessoa::getTpDocSemMascara($docBase));	 
	
	$publicacao = "$contrato $empresa $tpdoc:$doc ";
	
	if(!$resumirobjeto){
		$objeto = getTextoHTMLDestacado("XXX[RESUMIR OBJETO AO MÁXIMO]", "blue")
		. $objeto
		.getTextoHTMLDestacado("[RESUMIR]XXX", "blue");		
	}
	
	$publicacao	.= $objeto;		
	
	$publicacao .= " Ass:$dataAssinatura";
	$usarExpressaoAPArtirDe = !$isprorrog && ($isAcrescimo || $isSupressao);
	if($datainicio == $datafim){
		$publicacao .= " Vigência:$datainicio.";
	}else{
		$publicacao .= " Vigência:";
		$conector = "";		
		//sempre vai ter data de inicio
		//if(isAtributoValido($datainicio)){
		if($usarExpressaoAPArtirDe){
			$publicacao .= "a partir de $datainicio";
		}else{
			$publicacao .= $datainicio;
			$temDataFimVigencia = isAtributoValido($datafim);
			if($temDataFimVigencia){
				$conector = " a ";
				$publicacao .= $conector . $datafim;
			}				
		}
		
		//}
		$publicacao .= " ";
	}
	
	$formatoMoeda="R$";
	$dsValor = "Valor$dsValorTemp: ".$formatoMoeda."$valor ";
	$semcusto = constantes::$DS_SEM_CUSTO_PUBLICACAO;
	$isSemEmpenho = !isTemEmpenhoContrato($termo);
	
	$isRERRA = $termo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RERRATIFICACAO;
	$isRerraSemAumentoValor = !$isAumentaValor && $isRERRA;  
	$isSemImpactoFinanceiro =  $isRerraSemAumentoValor || (isAtributoValido($caracInfo) && existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SEM_IMPACTO_FIN, $caracInfo));	
			
	//varDumpAdmin("$isSemImpactoFinanceiro || ($isEscopo && (($isprorrog && !$isAumentaValor) || $isSemEmpenho))");
	if($isSemImpactoFinanceiro || ($isEscopo && (($isprorrog && !$isAumentaValor) || $isSemEmpenho))){
		$dsValor = $semcusto;// . getTextoHTMLDestacado("[ATENCAO: CONFIRME SE PRORROG POR ESCOPO ou CONTRATO SEM EMPENHO/CUSTO]");
	}else if(!isAtributoValido($valor) || $valor=="0,00"){
		$dsValor = $semcusto . getTextoHTMLDestacado("[ATENCAO: CONFIRME SE O TERMO DE FATO NÃO TEM VALOR]");		
		if($exigevalor){			
			$id = $termo->getMensagemRetornoTelaSucesso();
			$message = "<br>Termo exige valor maior que zero. $id<br>";
			throw new excecaoGenerica($message);
		}
		
	}elseif(!$isARP && isPublicarValorAnual($termo)){		
		//so ajusta pra o caso dos contratos acima de 1 ano, e que tem valores muito altos
	    $isAdesaoSAD = $termo->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
	    $valor = $termo->vlGlobalSQL;
	    if(!$isAdesaoSAD){
	        $valor = $termo->vlMensalSQL * 12;
	    }		
		$dsValor = "Valor Anual: $formatoMoeda" . getMoeda($valor);
		$dsValor = "$dsValor ";
	}
	
	$publicacao .= $dsValor; 
	
	$arrayAtributosObrigatorios = array(
			"Nome.Contratada" => $empresa,
			"Tp.Doc.Contratada" => $tpdoc,
			"Num.Doc.Contratada" =>$doc,
			"Data.Início.Vigência" => $datainicio,
			"Contrato" => $contrato,
			"Data.Assinatura" =>$dataAssinatura,
			"Valor" =>$valor,
	);
	
	if(!$permiteDtFimNula){
		//$arrayValidacao[]=$datafim;
		$arrayAtributosObrigatorios = putElementoArray2NoArray1ComChaves ( $arrayAtributosObrigatorios, array("Data.Fim.Vigência" => $datafim));
	}
	
	$indice = getIndiceArrayAtributoInValido(array_values($arrayAtributosObrigatorios));
	$arrayIndicesInvalidos = getColecaoIndiceArrayAtributoInValido(array_values($arrayAtributosObrigatorios));
	$arrayIndicesInvalidos = removeElementoArray($arrayIndicesInvalidos, $indice);
	//como o indice ja vai no aviso abaixo, nao precisa ser listado de novo a seguir
	if($indice != -1){
		$msg = "$publicacao" . getTextoHTMLNegrito("<br><br>Atributo obrigatório não pode ser vazio:<br> " . array_keys($arrayAtributosObrigatorios)[$indice]);
		//varDumpAdmin($arrayIndicesInvalidos);
		if(!isAtributoArrayVazio($arrayIndicesInvalidos)){
			//varDumpAdmin($arrayAtributosObrigatorios);
			$str = getStringDoArrayPorIndices(array_keys($arrayAtributosObrigatorios), $arrayIndicesInvalidos);
			//if(isatributo){
				$msg .= "<br><br>Verifique também: $str" ;
			//}
		}
		throw new excecaoAtributoInvalido($msg);
	}
		
	return $publicacao;
}

/**
 * gera texto publicacao para todos os contratos em publicacao
 * @return string
 */
function getTextoPublicacaoARPs($cdusuresp=null){
	return getTextoPublicacaoARPArray($cdusuresp)[0];
}

function getTextoPublicacaoARPArray($cdusuresp=null){	
	$vodemanda = new voDemanda();	
	$vodemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO;
	$vodemanda->tipo = dominioTipoDemanda::$CD_TIPO_DEMANDA_ARP;
	$vodemanda->cdPessoaRespUNCT = $cdusuresp;
	
	$voarp = new voARP();
	$voarp->vodemanda = $vodemanda;
	//atas ainda a publicar
	$voarp->dtPublicacao = constantes::$CD_CAMPO_NULO;
	//$voarp->cdOrgaoGestor = voorgao::$CD_ORGAO_SEFAZ;
	$voarp->dtAssinatura = constantes::$CD_CAMPO_NAO_NULO;	

	$colecao = getColecaoFiltroManterARP($voarp);

	if(!isColecaoVazia($colecao)){
		$indice = 0;
		echoo(getTextoHTMLNegrito("<BR><BR>Existem " . sizeof($colecao) . " ARPs a publicar.<BR><BR>"));
		foreach ($colecao as $registro){
			$indice++;
			$voarp = voARP::getVODeRegistroBanco($registro);
			//$vocontrato = new vocontrato();
			$chave = $voarp->getValorChaveHTML();
			
			try{
				$retorno .= getModeloPublicacaoPreenchido($registro, true);
				$retornoChaves .= voARP::getCodigoFormatado($voarp) . "<br>";
			}catch(Exception $ex){
				$retorno .= "<br><br>". getTextoHTMLDestacado($ex->getMessage());
			}			
			//$publicacao .= getDadosPublicacaoContrato($chave, $indice);
		}
	}

	return array($retorno, $retornoChaves);
}

function getTextoPublicacaoContratos($cdusuresp=null){
	return getTextoPublicacaoContratosArray($cdusuresp)[0];
}

function getTextoPublicacaoContratosArray($cdusuresp=null){ 
	$filtro = new filtroManterDemanda(false);
	$filtro->vodemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO;
	$filtro->vodemanda->tipo = dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
	$filtro->vodemanda->cdSetorDestino = dominioSetor::$CD_SETOR_GEAC;
	//nao inclui adesao SAd porque essa segue formato de publicacao dito pela SAD
	//$filtro->tipoContratoExcludente = dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
	$filtro->vodemanda->cdPessoaRespUNCT = $cdusuresp;
	$db = new dbDemanda();
	$colecao = $db->consultarTelaConsulta(new voDemanda(), $filtro); 
	
	if(!isColecaoVazia($colecao)){		
		echoo(getTextoHTMLNegrito("Verificar se o valor será GLOBAL ou ANUAL."));
		foreach ($colecao as $registro){
			$vocontrato = vocontrato::getVODeRegistroBanco($registro);
			$usarValorAnual = isPublicarValorAnual($vocontrato);
			if($usarValorAnual){
				echoo(getTextoHTMLNegrito("<BR>Usando Valor Anual."));
				break;				
			}
		}
		
		$indice = 0;
		echoo(getTextoHTMLNegrito("<BR>Existem " . sizeof($colecao) . " contratos a publicar.<br>"));
		$conector = "<br>";
		foreach ($colecao as $registro){
			$indice++;
			$vocontrato = vocontrato::getVODeRegistroBanco($registro);
			//$vocontrato = new vocontrato();
			$chave = $vocontrato->getValorChaveHTML();
			
			$retorno .= getDadosPublicacaoContrato($chave, $indice, false, false, $usarValorAnual);
			$retornoChaves .= $vocontrato->getCodigoContratoFormatado(true, true, true) . $conector;			
		}		 
	}
			
	return array($retorno, $retornoChaves, $indice);
}

function getTextoPublicacaoGeral($alertaemail=true, $cdusuresp=null){
	$retorno .= "SUBTÍTULO: <b>EXTRATO DE CONTRATOS</b><br>";
	$array = getTextoPublicacaoContratosArray($cdusuresp);

	$retorno .= $array[0];	
	$retornoChaves .= $array[1];
	$qtd = $array[2];
	$numdemandas += $qtd;
	 
	$retorno .= constantes::$NM_AUTORIDADE_PUBLICACAO;
	$retorno .= "<br><br>SUBTÍTULO: <b>EXTRATO DE ATAS DE REGISTRO DE PREÇO</b><br>";
	//$retorno .= getTextoPublicacaoARPs($cdusuresp);
	$array = getTextoPublicacaoARPArray($cdusuresp);
	$retorno .= $array[0];
	$retornoChaves .= $array[1];
	$qtd = $array[2];	
	$numdemandas += $qtd;
	
	if(isAtributoValido($retornoChaves)){
		$retornoChaves .= "<br>" . complementarZerosAEsquerda($numdemandas) . " demandas encontradas.";
	}
	
	$retorno .= constantes::$NM_AUTORIDADE_PUBLICACAO;	
	if($alertaemail){
	    $retorno .= "<br>" . enviarEmailAtualizacaoPublicacao(true, $retornoChaves);
	}
	
	return $retorno;
}

/**
 * retorna a publicacao das chaves selecionadas
 * @param string $chave
 * @return string
 */
function getDadosPublicacaoChaves($chave) {
	$array = explode ( constantes::$CD_CAMPO_SUBSTITUICAO, $chave );
	$indice = 0;
	
	foreach ($array as $chave){
		$indice++;
		if($chave != ""){
			$retorno .= getDadosPublicacaoContrato($chave, $indice, false, true);
			$tempublic = true;
		}
	}
	
	if($tempublic){
		//retira o ultimo caracter
		$ultiCar = $retorno[strlen($retorno)-1];
		if(existeStr1NaStr2ComSeparador($ultiCar, ".* *;*-")){
			$retorno = removerUltimaString($ultiCar, $retorno);
		}
	}
	
	return $retorno;
}

/**
 * retorna publicacao de uma chave somente
 * @param string $chaveContrato
 * @throws excecaoChaveRegistroInexistente
 * @throws excecaoMaisDeUmRegistroRetornado
 * @return string
 */
function getDadosPublicacaoContrato($chaveContrato, $indice, $levantaExcecao = false, $isValidacaoDemanda=false, $usarValorAnual = false) {
	return getDadosPublicacaoContratoArray(array($chaveContrato, $indice, $levantaExcecao, $isValidacaoDemanda, $usarValorAnual));
}

function getDadosPublicacaoContratoArray($array) {
	$chaveContrato = $array[0]; 
	$indice = $array[1];
	$levantaExcecao = getAtributoComoBooleano($array[2]);
	$isValidacaoDemanda = getAtributoComoBooleano($array[3]);
	$usarValorAnual = getAtributoComoBooleano($array[4]);
	if(isAtributoValido($array[5])){
		$vodemandaoriginal = $array[5]; 
		$vodemanda = clone $vodemandaoriginal;
	}	
	
	$vocontrato = new vocontrato();
	$vocontrato->getChavePrimariaVOExplodeParam($chaveContrato);

	$dbcontrato = new dbcontrato();
	$id = $vocontrato->getMensagemRetornoTelaSucesso();
	if(isAtributoValido($indice)){
		$id = $id . "($indice º REGISTRO)";
	}

	try{
		$colecao = $dbcontrato->consultarContratoComLicon($vocontrato, false, false);		
		
		$tamanho = sizeof ( $colecao );
		//echo "tamanho $tamanho!"; 
		$registrobanco = $colecao[0];
		//varDumpAdmin($registrobanco);
		$vocontratotemp = vocontrato::getVODeRegistroBanco($registrobanco);
		$vocontratoinfo = new voContratoInfo();
		$vocontratoinfo->getDadosBanco($registrobanco);
				
		//$vocontratotemp = new vocontrato();
		if(!$isValidacaoDemanda && isAtributoValido($vocontratotemp->dtPublicacao)){
		    $publicacao .= getTextoHTMLDestaqueAmarelo("Termo já publicado em '".$vocontratotemp->dtPublicacao."'.") . "<br>";
			//throw new excecaoGenerica("Termo já publicado em '".$vocontratotemp->dtPublicacao."'.");
		}
		
		$isMater = $vocontratotemp->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$dsSistemaExterno = voContratoLicon::getTituloJSP();
		$dsSistemaExterno = "'$dsSistemaExterno'";
		
		$isRegistroValidar = isRegistroSistemasExternosValido($vocontratotemp);		
		if($isRegistroValidar){
			$vocontratoremessa = new voContratoLicon();
			$vocontratoremessa->getDadosBanco($registrobanco);
			$isIncluidoSistemaExterno = in_array($vocontratoremessa->situacao, array_keys(dominioSituacaoContratoLicon::getColecaoIncluidoSucesso()));
			if(!$isIncluidoSistemaExterno){
			    $volicon = new voContratoLicon();
			    /*if($vocontratoinfo->tipo == dominioTipoContrato::$CD_TIPO_ADESAO_SAD){
			        $dsAdesao = "<br>Para termos '".dominioTipoContrato::$DS_TIPO_ADESAO_SAD."', incluir registro em " . $volicon->getLinkPesquisa() . " indicando:"
			                ."<br>Situação '".dominioSituacaoContratoLicon::$Ds_SITUACAO_INCLUIDO_COM_OBS
			                ."';<br>Observação: 'Termo não incluído por ausência de 'Tipo do Instrumento Jurídico(IJ)' no Remessa TCE.";			                
			    }*/
				throw new excecaoGenerica("Indique o registro do '$id' em $dsSistemaExterno ou fundamente a dispensa do cadastro em " . $volicon->getLinkPesquisa().$dsAdesao);
			}
		}else{
			if($vodemandaoriginal != null){
				//$vodemandaoriginal = new voDemanda();
				$vodemandaoriginal->acrescentarMsgComplementarRetornoTela(getTextoHTMLDestaqueAmarelo("Atenção ao prazo de envio dos dados em $dsSistemaExterno."));
			}
		}
						
		$publicacao .= getModeloPublicacaoPreenchido($registrobanco, false, $usarValorAnual);		
		if($vocontratoinfo->cdRegramentoPL != dominioLeiRegramentoPL::$CD_LEI_8666){
		    $publicacao .= "<br>". getTextoHTMLDestaqueAmarelo("Verifique ser possível a publicação no PNCP antes de enviar ao DOE.");
		}		
				
		if (isDataValidaNaoVazia($registrobanco[vocontrato::$nmAtrDtPublicacaoContrato])){
			$data = getData($registrobanco[vocontrato::$nmAtrDtPublicacaoContrato]);
			//caso tenha demanda LICON preenchida, significa que ja houve pelo menos uma tentativa de publicacao
			//se ja houve publicacao anterior, deve ser alertado
			//o alerta eh igual aquele levantado em caso de mais de um registro. Dai irem para a mesma opcao
			//levantando a mesma excecao
			
			$publicacao .= "<br>". getTextoHTMLDestaqueAmarelo("Termo $id já possui data de publicação '$data' .");
			//throw new excecaoAtributoInvalido("Termo $id já possui data de publicação '$data' .");
		}
		
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registrobanco);
		//throw NEW excecaoAlteracaoEspecificaInvalida("$isValidacaoDemanda");		
		
		if($vodemanda != null){
			//$vodemanda = new voDemandaTramitacao();
			$vodocdemanda = $vodemanda->voDoc;
		}
		
		if($vodocdemanda == null){
		    $vodocdemanda = new voDocumento();
		    $vodocdemanda->getDadosBanco($registrobanco);
		}
		
		$existePDFContratoNaDemanda = $vodocdemanda != null && $vodocdemanda->isDocValido() && $vodocdemanda->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO;			
		//se nao tem na demanda tramitada , procura na base  
		if(!$existePDFContratoNaDemanda){
			$arrayDocs = getHTMLDocumentosContrato($vocontrato);
			$existePDFContratoNaDemanda = $arrayDocs[3];
		}
		//varDumpAdmin($arrayDocs);
		if(!$existePDFContratoNaDemanda){
			if($vodemanda == null){
				$vodemanda = getVODemandaPorContrato($vocontrato, true);
			}
			$dstpdoc = dominioTpDocumento::$CD_TP_DOC_CONTRATO . "-" . dominioTpDocumento::$DS_TP_DOC_CONTRATO;
			throw new excecaoGenerica("Para publicação, insira o documento do tipo '$dstpdoc' na função '"
					.voDocumento::getTituloJSP()."' e relacione-o à demanda.|".$vodemanda->getMensagemRetornoTelaSucesso());
		}else{
		    if($vodocdemanda == null){
		        throw new excecaoAtributoObrigatorio("Arquivo do termo não encontrado. Insira-o na demanda.", null, $vodemanda);
		    }
		    //em 2026
		    //para envio a publicacao, o arquivo fisico precisa existir no sistema de arquivos
		    try {
		        $temarquivofisico = isArquivoUpLoadValidoSistemasExternos($vodocdemanda);
		    } catch (Exception $e) {
		        throw new excecaoAtributoObrigatorio("Arquivo físico encontrado. Gere-o (ex.: PDF), associando ao documento relacionado ao termo da demanda.", $e, $vodocdemanda);
		    }
		}
		
		$numprazo = $vocontrato->numPrazo;
		if(!isAtributoValido($numprazo) || intval($numprazo) == 0){
		    throw new excecaoAtributoObrigatorio("Indicação do número de parcelas/prazo do termo obrigatória.", null, $vocontrato);
		}		    
		
		$isTAC = isTAC($vocontrato, $vodemanda); 
		if ($isTAC) {
		    $msgExcecao = "Considerando o boletim PGE 10/2022 que sumariza o TAC e nada menciona a respeito da obrigatoriedade da publicação, esta é prescindível.
						https://www.pge.pe.gov.br/app_themes/doc_consultiva_boletim_10_2022.pdf";
		    throw new excecaoGenerica ( $msgExcecao );
		}
		
		if(!$isValidacaoDemanda){			
			//var_dump($vocontrato);
			$vodemanda = getVODemandaPorContrato($vocontrato, true, dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO); 
			//$vodemanda = getVODemandaPorContrato($vocontrato, true);
			//$vodemanda = new voDemanda();
			if($vodemanda->situacao != dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO){
				throw new excecaoGenerica("Para publicação, a situação da demanda relacionada deve ser '".dominioSituacaoDemanda::$DS_SITUACAO_EM_PUBLICACAO."'.|".$vodemanda->getMensagemRetornoTelaSucesso());
			}		
		}		

	}catch (excecaoChaveRegistroInexistente $ex){
		//$publicacao = "<br>".getTextoHTMLDestacado("VERIFIQUE O $id. CONSTA COMO INEXISTENTE.");
		$publicacao = trataExcecaoPublicacao($ex, "<br>".getTextoHTMLDestacado("O $id CONSTA COMO INEXISTENTE."), $levantaExcecao);
		
	}catch (excecaoMaisDeUmRegistroRetornado $ex){
		//informa a existencia de publicacao anterior e deixa pro usuario pensar o que fazer.
		/*$publicacao = "<br>".getTextoHTMLDestacado("VERIFIQUE O $id. É POSSÍVEL QUE JÁ TENHA SIDO PUBLICADO. APAGUE PARA DESCONSIDERAR.")
		. $publicacao;*/
		
		$publicacao = trataExcecaoPublicacao($ex
				, "<br>".getTextoHTMLDestacado("VERIFIQUE O $id. É POSSÍVEL QUE JÁ TENHA SIDO PUBLICADO. APAGUE PARA DESCONSIDERAR: " . $ex->getMessage()) . $publicacao
				, $levantaExcecao);
		
	}catch (Exception $ex){
		//informa a existencia de publicacao anterior e deixa pro usuario pensar o que fazer.		
		$publicacao = trataExcecaoPublicacao($ex
				, "<br>".getTextoHTMLDestacado($ex->getMsgEconti(true)) //. "." . getTextoHTMLDestacado("HÁ DADOS NÃO PREENCHIDOS DO $id.")
				, $levantaExcecao);		
		
	}		

	return $publicacao;
}

/**
 * valida inclusao em sistemas externos
 * @param vocontrato $vocontratotemp
 * @return boolean
 */
function isRegistroSistemasExternosValido($vocontratotemp){
    $idremessaTCE = $vocontratotemp->idRemessaTCE;
    
	$isconvenio = in_array($vocontratotemp->tipo, dominioTipoContrato::getColecaoConvenios());
	$isMater = $vocontratotemp->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$retorno = $isMater && !$isconvenio && !isAtributoValido($idremessaTCE); 
	return $retorno;	
}

/**
 * 
 * @param excecaoGenerica $ex
 * @param string $msg
 * @param boolean $levantaExcecao
 * @return string|void
 */
function trataExcecaoPublicacao($ex, $msg, $levantaExcecao=false){ 
	if(!$levantaExcecao){
		return $msg;
	}else{
		throw $ex;
	}
}

?>