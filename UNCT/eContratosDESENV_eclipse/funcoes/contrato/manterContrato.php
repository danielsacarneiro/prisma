<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once("dominioTipoContrato.php");
include_once("dominioEspeciesContrato.php");
include_once(caminho_util."dominioSimNao.php");
include_once(caminho_util."select.php");
include_once(caminho_vos."vousuario.php");
include_once(caminho_vos."dbcontrato.php");

//inicia os parametros
inicioComValidacaoUsuario(true);

$vo=$voContrato = new vocontrato();
$voContratoInfo = new voContratoInfo();
//var_dump($voContrato->varAtributos);

$funcao = @$_GET["funcao"];

$classChaves = "";
$readonlyChaves = "";

$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;
$isAlteracao = $funcao == constantes::$CD_FUNCAO_ALTERAR;

if($isInclusao){
    $classChaves = "campoobrigatorio";    	
    $titComplemento = "INCLUIR";
    //$msgAssinatura = getTextoHTMLDestacado("*preencha para carregar os dados atualizados. Se incerta, para o carregamento, utilize o último dia de vigência do termo atual.", "blue", false);
    $msgAssinatura = getTextoHTMLDestacado("*preencha para carregar os dados na data desejada. Se incerta, deixe-a em branco para carregar o último termo vigente.", "blue", false);
}else{
    $classChaves = "camporeadonly";
    $readonlyChaves = "readonly";
	
	$voContrato->getVOExplodeChave();
	$isHistorico = ($voContrato->sqHist != null && $voContrato->sqHist != "");
	
	$dbprocesso = new dbcontrato();				
	$colecao = $dbprocesso->limpaResultado();
	$colecao = $dbprocesso->consultarContratoPorChave($voContrato, $isHistorico);	
	$voContrato->getDadosBanco($colecao[0]);
	$voContratoInfo->getDadosBanco($colecao[0]);
	 
	//var_dump($voContrato);
	$vopessoacontratada = new vopessoa();
	$vopessoacontratada->getDadosBanco($colecao[0]);
	//var_dump($vopessoacontratada);
	
	putObjetoSessao($voContrato->getNmTabela(), $voContrato);

	$titComplemento = "ALTERAR";        
}

$titulo = $vo->getTituloJSP();
$titulo = "$titComplemento $titulo";
setCabecalho($titulo);

	$nmGestor  = $voContrato->gestor;
	$nmGestorPessoa  = $voContrato->nmGestorPessoa;
	$nmContratada  = $voContrato->contratada;
	$docContratada  = documentoPessoa::getNumeroDocFormatado($voContrato->docContratada);	
	$dsObjeto  = $voContrato->objeto;
	$dtVigenciaInicial  = $voContrato->dtVigenciaInicial;
	$dtVigenciaFinal  = $voContrato->dtVigenciaFinal;	
	$vlMensal  = $voContrato->vlMensal;
	$vlGlobal  = $voContrato->vlGlobal;	
	$procLic = $voContrato->procLic;
	$modalidade = $voContrato->modalidade;
	$dtAssinatura = $voContrato->dtAssinatura;
	$dtPublicacao = $voContrato->dtPublicacao;
    $dtProposta = $voContrato->dtProposta;
    $dataPublicacao = $voContrato->dataPublicacao;
	$empenho = $voContrato->empenho;
	$tpAutorizacao = $voContrato->tpAutorizacao;
	$licom = $voContrato->licom;
    $obs = $voContrato->obs;
    
    $dhInclusao = $voContrato->dhInclusao;
    $dhUltAlteracao = $voContrato->dhUltAlteracao;
    $cdUsuarioInclusao = $voContrato->cdUsuarioInclusao;
    $cdUsuarioUltAlteracao = $voContrato->cdUsuarioUltAlteracao;
	
    $idCampoCarac = vocontrato::$nmAtrInCaracteristicas;
    $nmCampoCarac = $idCampoCarac ."[]";
    
    //varDumpAdmin(getArrayNomesCamposTransferidosManterContrato());
?>
<!DOCTYPE html>    
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></script>

<SCRIPT language="JavaScript" type="text/javascript">
<?php
		 $varNomesAlternativos = "varJSNomesAlternativos";		 
		 $pArrayAtributos = getArrayNomesCamposTransferidosManterContrato();		 
		 /*$pArrayAtributos = array(
		 		//vocontrato::$nmAtrProcessoLicContrato,
		 		//vocontrato::$nmAtrGestorContrato,
		 		vocontrato::$nmAtrContratadaContrato,
		 		vocontrato::$nmAtrDocContratadaContrato,
		 		vocontrato::$nmAtrDtVigenciaInicialContrato,
		 		vocontrato::$nmAtrDtVigenciaFinalContrato,
		 		vocontrato::$nmAtrVlGlobalContrato,
		 		vocontrato::$nmAtrVlMensalContrato,
		 		voContratoInfo::$nmAtrInEscopo,
		 );*/		 		 	
		 echo montarHashNomeAlternativo($pArrayAtributos, $varNomesAlternativos, true);
?>

function isPeriodoVigenciaValido(nmCampoDtFimVigenciaTermoAnterior, nmCampoDtInicialTermoAtual, pExibirMensagem=true){
	//valida periodo vigencia 
	var campoDtFimVigenciaTermoAnterior = null;	
	var dtFimVigenciaTermoAnterior = null;
	try{
		campoDtFimVigenciaTermoAnterior = document.getElementById(nmCampoDtFimVigenciaTermoAnterior);
		dtFimVigenciaTermoAnterior = campoDtFimVigenciaTermoAnterior.value;
	}catch(ex){
		campoDtFimVigenciaTermoAnterior = null;
	}
	var campoDtInicialTermoAtual = document.getElementById(nmCampoDtInicialTermoAtual);
	var dataInicioTermoAtual = campoDtInicialTermoAtual.value;
	//alert("dtFimVigenciaTermoAnterior:" + dtFimVigenciaTermoAnterior + " |dataInicioTermoAtual:" + dataInicioTermoAtual);
	var isDatasValidas = dataInicioTermoAtual != null && dtFimVigenciaTermoAnterior != null;
	
	if(isDatasValidas){
		var dtInicioTermoCorreta = avancarDataComQtDias(dtFimVigenciaTermoAnterior, 1);
		//alert(dtInicioTermoCorreta + " " + dataInicioTermoAtual);
		var isPeriodoVigenciaContinuoInvalido = !isDataIgual(dtInicioTermoCorreta, dataInicioTermoAtual, true);
		if(isPeriodoVigenciaContinuoInvalido && pExibirMensagem){
			exibirMensagem("A data de início de vigência deve ser igual a '" + dtFimVigenciaTermoAnterior + "'+1.");
			campoDtInicialTermoAtual.focus();
			return false;
		}
	} 

	return true;
}

function isObjetoValido(){
	var campoObjeto = document.getElementById("<?=vocontrato::$nmAtrObjetoContrato?>");
	var campoEspecie = document.getElementById("<?=vocontrato::$nmAtrCdEspecieContrato?>");
	//var isApost = campoEspecie.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>";
	var msgDespachoGestor = "gestor";
	var msgDespachoFiscal = "fiscal";
	var msgDespachoAComparar = campoObjeto.value;
	var isapostgestao = existeString1EmString2(msgDespachoGestor,msgDespachoAComparar,false,true)
				|| existeString1EmString2(msgDespachoFiscal,msgDespachoAComparar,false,true);

	var msgobs = msgDespachoGestor + "/" + msgDespachoFiscal;
	
	//alert(msgDespachoApoio + " || " + msgDespachoAComparar + " " + isPerguntarEnvioApoio);
	if(isapostgestao){
		var isgestaoSelecionado = isCheckBoxNameIdSelecionado("<?=$nmCampoCarac?>", <?=dominioCaracteristicasContrato::$CD_TIPO_GESTOR_FISCAL?>);
		var isNenhumSelecionado = isCheckBoxNameIdSelecionado("<?=$nmCampoCarac?>", "<?=constantes::$CD_OPCAO_NENHUM?>");
		var alertar = !isgestaoSelecionado
			&& confirm("Considerando o termo '"+msgobs+"' no objeto, deseja selecionar a caractéristica do termo '<?=dominioCaracteristicasContrato::$DS_TIPO_GESTOR_FISCAL?>'?");
		if(alertar){
			marcarUmCheckBoxNameId("<?=$nmCampoCarac?>", <?=dominioCaracteristicasContrato::$CD_TIPO_GESTOR_FISCAL?>, true, isNenhumSelecionado);
			return false;
		}			
	} 

	return true;
}

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	var documento = document.frm_principal;
	var campoFormularioValido = documento.<?=voentidade::$ID_REQ_IN_FORMULARIO_VALIDO?>;
	var campoTipoContrato = document.getElementById("<?=vocontrato::$nmAtrTipoContrato?>");
	var campoEspecieContrato = documento.<?=vocontrato::$nmAtrCdEspecieContrato?>;
	var campoCaracteristicas = documento.<?=$idCampoCarac?>;
	var nmCampoCaracteristicas = "<?=$nmCampoCarac?>";
	var isTA = campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO?>";
	var isMater = campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?>";
	
	if (campoFormularioValido != null && campoFormularioValido.value == 'N'){
		exibirMensagem("Para continuar, corriga os ALERTAS encontrados na parte superior da página.");
		return false;		
	}

	var campoNAOValidaDocContratada = getElementByIdValido("<?=vopessoa::$ID_REQ_InNAOValidarDoc?>");
	var isNAOValidarDoc = campoNAOValidaDocContratada != null && campoNAOValidaDocContratada.checked;
	
	var campoDoc = documento.<?=vocontrato::$nmAtrDocContratadaContrato?>;
	if (!isNAOValidarDoc && campoDoc != null && !isCampoCNPFouCNPJValido(campoDoc, true)){
		return false;		
	}

	if (!isRadioButtonConsultaSelecionado('<?=vocontrato::$nmAtrTpContagemPrazo?>', true)){
    	exibirMensagem("Informe como se dá a contagem de prazo para o contrato (se em dias,meses ou anos)!");
        return;
	}		

	var campoDataInicial = documento.<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>;
	var campoDataFinal = documento.<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>;
	var campoDataAssinatura = documento.<?=vocontrato::$nmAtrDtAssinaturaContrato?>;
	var campoInEscopo = getElementByIdValido('<?=voContratoInfo::$nmAtrInEscopo?>');
	var isEscopo = false;
	if(campoInEscopo != null){
		isEscopo = campoInEscopo.value == 'S';
	}
	var dataInicial = campoDataInicial.value;
	var dataAssinatura = campoDataAssinatura.value;

	var campoDtUlAssinaturaSEI = getElementByIdValido('<?=vocontrato::$ID_REQ_DtUltimaAssinaturaSEI?>');
	if(!isAtributoValido(dataAssinatura) && campoDtUlAssinaturaSEI != null){
		var dtUlAssinatura = campoDtUlAssinaturaSEI.value;
		if(isAtributoValido(dtUlAssinatura)){
			/*var resultconfirm = meuConfirmPersonalizado("Considerando a última assinatura '"+dtUlAssinatura+"' registrada no SEI, deseja atualizar a assinatura do termo?");
			alert(resultconfirm);
			alert(typeof resultconfirm);*/
			var resultconfirm = confirm("Considerando a última assinatura '"+dtUlAssinatura+"' registrada no SEI, deseja atualizar a assinatura do termo?");
			if(resultconfirm){
				campoDataAssinatura.value = dtUlAssinatura;
				exibirMensagem("Data Assinatura alterada!");
				campoDataAssinatura.focus();
				return false;
			}
		}
	}
	//var dataAssinatura = campoDataAssinatura.value;
	//function isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
	if(!isPeriodoValido(campoDataInicial, campoDataFinal, true, true)){
		return false;
	}

	//a data de assinatura deve ser antes da vigencia para os casos de prorrogacao
	var isprorrogacao = isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO?>");
	var isprorrogacaoEscopo = isprorrogacao && isEscopo;
	//alert(isprorrogacaoEscopo);
	var isReajuste = isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE?>");
	var isApostilamento = campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>";
	var isApostilamentoReajuste = isApostilamento && isReajuste;

	var strTipoContratoPermitemRetro = "<?=dominioTipoContrato::$CD_TIPO_TAC?>";
	var isTipoContratoPermitemRetro = campoTipoContrato.value == strTipoContratoPermitemRetro;
	var strTermosPermitemRetro = "<?=getStringDoArrayComSeparador(dominioEspeciesContrato::getColecaoTermosPermitemRetroativo())?>";

	var isTermoPermiteRetro = strTermosPermitemRetro.indexOf(campoEspecieContrato.value) != -1 || isTipoContratoPermitemRetro || isprorrogacaoEscopo;	
	var isCaracTermoApenasNenhum = isApenasUmCheckBoxSelecionado(nmCampoCaracteristicas, true, "<?=constantes::$CD_OPCAO_NENHUM?>");
	//tambem permitira nao validar data pra apostilamentos apenas de reforco de empenho
	var permiteDataRetroativa = isTermoPermiteRetro || isApostilamentoReajuste || isCaracTermoApenasNenhum;

	var isConvalidacao = isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=dominioTipoDemandaContrato::$CD_TIPO_CONVALIDADO?>");
	var naoValidaData = isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=dominioTipoDemandaContrato::$CD_NAO_VALIDA_DATA?>");
	if(!naoValidaData){

		if(isMater || isprorrogacao){
			var diainicio = getDiaData(campoDataInicial.value);
			var diafim = getDiaData(campoDataFinal.value);
			if(isAtributoValido(diainicio) && !isNaN(diainicio) && !isNaN(diafim)){
				if(diainicio == diafim){					
					var confirme = confirm("Considerando que o DIA da data final '"+diainicio+"' é igual ao da data inicial '"+diafim+"', confirma uso do período em desacordo à contagem em ANOS ou MESES?");
					if(!confirme){
						return false;
					}
				}
			}
		}
						
		if(isprorrogacao){
			if(!isTermoPermiteRetro && !isConvalidacao && !isPeriodoValido(campoDataAssinatura, campoDataInicial, false, true, false, true, isTA)){
				//(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {
				exibirMensagem("A data de assinatura deve ser anterior ao início da vigência.");
				return false;
			}

			//serve para evitar interrupcao nas vigencias
			if(!isPeriodoVigenciaValido("<?=vocontrato::$ID_REQ_DtVigenciaFinalTermoAnterior?>", "<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>")){
				return false;
			}

			//function isPeriodoValido(pCampoDataInicial, pCampoDataFinal, pColocarFocoNaDataFinal, pInCampoDataFinalOpcional, pInCampoDataInicialObrigatoria, pSemMensagem, pInNaoPermitirDatasIguais) {		
		}else if(!permiteDataRetroativa){
			if(isApostilamento && dataAssinatura!= null && dataInicial != null && !isDataIgual(dataAssinatura, dataInicial, true)){
				exibirMensagem("Para 'apostilamento', a data de assinatura e início de vigência devem ser iguais.\nHavendo efeitos retroativos, registre-os na função '<?=voContratoModificacao::getTituloJSP()?>'.");
				return false;
			}

			if(!isPeriodoValido(campoDataAssinatura, campoDataInicial, true, true, false, true)){
				exibirMensagem("A data de assinatura não deve ser posterior ao início da vigência.");
				return false;
			}
		}
	}

	//checa valores
	var campoVlGlobal = documento.<?=vocontrato::$nmAtrVlGlobalContrato?>;
	var campoVlMensal = documento.<?=vocontrato::$nmAtrVlMensalContrato?>;
	var vlGlobal = getValorCampoMoedaComoNumero(campoVlGlobal);
	var vlMensal = getValorCampoMoedaComoNumero(campoVlMensal);
	if(vlGlobal != null && vlMensal != null
			&& vlGlobal < vlMensal){
		exibirMensagem("Valor Global do contrato não pode ser menor que o mensal.\nDeixei-o em branco se não souber.");
		return false;
	}

	var funcao = document.frm_principal.funcao.value;
	var isInclusao = funcao == "<?=constantes::$CD_FUNCAO_INCLUIR?>";
	
	var isValidaValor = isInclusao && campoVlGlobal.required == true && !(isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=constantes::$CD_OPCAO_NENHUM?>")
			|| isprorrogacao
			|| naoValidaData); 
	var arrayNomesCamposTermoAnterior = <?=$varNomesAlternativos?>;

	if(!isObjetoValido()){
		return false;	
	}
	
	//if(isCheckBoxConsultaSelecionado("<?=$nmCampoCarac?>", true)){
	if(!isCheckBoxSelecionado(nmCampoCaracteristicas, true)){
		exibirMensagem("Selecione pelo menos um item 'Características'.");	
		focarLabel('label_incarac');	
		return false;		
	}else if(isValidaValor){
		var pArrayNomeCamposOriginais = [
			"<?=vocontrato::$nmAtrVlMensalContrato?>",
			"<?=vocontrato::$nmAtrVlGlobalContrato?>"];
		//so valida na inclusao
		if(!isValoresCamposAlternativosAlterados(pArrayNomeCamposOriginais, arrayNomesCamposTermoAnterior, true)){
				exibirMensagem("O termo em questão altera o valor do contrato, revise o valor inserido.");
				var campoValorGlobal = document.getElementById("<?=vocontrato::$nmAtrVlGlobalContrato?>");
				campoValorGlobal.focus();
				return false;
		}		
	}

	
	if(!isValoresCorretos()){
		//exibirMensagem("Corrija os valores Mensal e Global do termo.");
		return false;
	}

	return true;
}

function isValoresCorretos(){
	//passa o arrayvalorglobal pra retornar o vlmensal correto
	var pArray = pArrayCalcularValorGlobal;

	var pCampoVlMensal =  document.frm_principal.<?=vocontrato::$nmAtrVlMensalContrato?>;
	var pCampoVlGlobal =  document.frm_principal.<?=vocontrato::$nmAtrVlGlobalContrato?>;	

	var vlMensal = pCampoVlMensal.value;
	var vlGlobal = pCampoVlGlobal.value;

	if(vlMensal == null || vlGlobal == null){
		return true;
	}

	pArray[13] = "<?=vocontrato::$nmAtrTipoContrato?>"; 
	//biblio.contrato
	var vlMensalAValidar = getValorCampoPorFator(pArray, true);
	vlMensal = getValorCampoMoedaComoNumero(pCampoVlMensal);

	//alert(vlMensal + "  " + vlMensalAValidar);
	if(vlMensal != vlMensalAValidar){
		var isCorrigir = confirm("Valores Mensal e Global não batem com o período informado. Deseja corrigi-los?");
		if(isCorrigir){
			setValorCampoMoedaComSeparadorMilhar(pCampoVlMensal, vlMensalAValidar);
			return false;
		}	
	}

	return true;
}

function isValoresCamposAlternativosAlterados(pArrayNomeCamposOriginais, pArrayValoresAlternativos, pSemMensagem, pNaoSetarFoco){
		
	var i=0;
	for(i=0;i<pArrayNomeCamposOriginais.length;i++){
		var nome = pArrayNomeCamposOriginais[i];
		var campoOriginal = document.getElementById(nome);

		var nomeAlternatico = pArrayValoresAlternativos[nome];
		var campoAlternativo = document.getElementById(nomeAlternatico);

		if(campoAlternativo.value == campoOriginal.value){
			if(!pSemMensagem){
				exibirMensagem("Valor deve sofrer alteração.");
				pNaoSetarFoco = false;
			}

			if(!pNaoSetarFoco){
				campoOriginal.focus();
			}
			return false;
		}
		
	}

	return true;
}
	
function isNmArquivoValido(){
	var documento = document.frm_principal;
	var campo = documento.<?=vocontrato::$nmAtrLinkDoc?>;
	var chave = campo.value;

	chave = chave.replace("C:\\fakepath\\", "");
	var tamMaximo = <?=CONSTANTES::$TAMANHO_MAXIMO_NM_ARQUIVO?>;

	if(!isExtensaoArquivoValida(chave, ".pdf")){
		exibirMensagem("Selecione um arquivo 'pdf'!");
		return false;
	}
	if(chave != null && chave.length > tamMaximo){
		exibirMensagem("Reescreva o nome do arquivo com no máximo <?=CONSTANTES::$TAMANHO_MAXIMO_NM_ARQUIVO?> caracteres.");
		campo.focus();
		return false;
	}

	//alert(chave);
	//getDadosPorChaveGenerica(chave, 'campoDadosArquivo.php', '<?=vocontrato::$ID_REQ_DIV_DADOS_MANTER_CONTRATO?>');
	return true;
}


function cancelar() {
	//history.back();
	//location.href="index.php?consultar=S";
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {	
	try{
		var retorno = isFormularioValido();
		if(!retorno){
			return false;
		}
			
	}catch(ex){
		alert("Erro de sistema. Atualize as bibliotecas do sistema utilizando as teclas 'ctrl + f5' e tente novamente: " + ex.message);
		return false;
	}
	
	return confirm("Confirmar Alteracoes?\n*Se a data de assinatura é incerta, deixe-a em branco, para incluí-la posteriormente.");    
}

function carregaGestorPessoa(){    
    <?php    
    $idDiv = vocontrato::$nmAtrCdPessoaGestorContrato."DIV";
    $idCampoGestor = vocontrato::$nmAtrCdGestorContrato. "";
    ?>
    getDadosGestorPessoa('<?=$idCampoGestor?>', '<?=$idDiv?>');     
}

function isChaveContratoInfoValida(){
	var campoTipoContrato = document.getElementById("<?=vocontrato::$nmAtrTipoContrato?>");
	var tipoContrato = campoTipoContrato.value;	
	var campoCD = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>;
	var cdContrato = campoCD.value;
	var campoAno = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>;
	var anoContrato = campoAno.value;

	if(!isCampoSelectValido(campoTipoContrato)){		
		return false;
	}

	if(!isCampoSelectValido(campoAno)){		
		return false;
	}

	if(!isCampoNumericoPositivoValido(campoCD, true)){		
		return false;
	}	

	return 	true; 
}

function getChaveVOContrato(){
	var campoTipoContrato = document.getElementById("<?=vocontrato::$nmAtrTipoContrato?>");
	var tipoContrato = campoTipoContrato.value;	
	var cdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>.value;
	var anoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>.value;	
	var cdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>.value;
	var sqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>.value;
	
	var str = "null"+ '<?=CAMPO_SEPARADOR?>' + anoContrato + '<?=CAMPO_SEPARADOR?>' + cdContrato + '<?=CAMPO_SEPARADOR?>' 
	+ tipoContrato + '<?=CAMPO_SEPARADOR?>' + cdEspecie
	+ '<?=CAMPO_SEPARADOR?>' + sqEspecie;

	return str;
}

function setDtVigenciaAssinaturaApost(){
	var nmCampoCaracteristicas = "<?=$nmCampoCarac?>";
	var isprorrogacao = isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO?>");

	var campoEspecie = getElementByIdValido("<?=vocontrato::$nmAtrCdEspecieContrato?>");
	var campoDtAssinatura = getElementByIdValido("<?=vocontrato::$nmAtrDtAssinaturaContrato?>");
	var campoDtIniVigencia = getElementByIdValido("<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>");
	var isapost = campoEspecie.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>";
	if(isapost && campoDtAssinatura.value != null && !isprorrogacao){
		exibirMensagem("Alterando Data Vigência Inicial!");
		campoDtIniVigencia.value = campoDtAssinatura.value;
		getDiferencaDiasVigencia();
	}
}

function carregaDadosContrato(pCampoChamada=null){
	var str = "";

	var campoTipoContrato = document.getElementById("<?=vocontrato::$nmAtrTipoContrato?>");
	var tipoContrato = campoTipoContrato.value;
	
	var cdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>.value;
	var anoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>.value;	
	var cdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>.value;
	var sqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>.value;
	var dataVigencia = document.frm_principal.<?=vocontrato::$nmAtrDtAssinaturaContrato?>.value;

	//marreta com o campo separador
	var inCaract = retornarValoresCheckBoxesSelecionadosComoString('<?=$nmCampoCarac?>',true, '<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>');

	var funcao = document.frm_principal.funcao.value;
	var isAlteracao = funcao == "<?=constantes::$CD_FUNCAO_ALTERAR?>";

	var nmCampoCaracteristicas = "<?=$nmCampoCarac?>";
	if(!isCheckBoxSelecionado(nmCampoCaracteristicas, true)){
		exibirMensagem("Selecione pelo menos um item 'Características'.");	
		campoTipoContrato.value = "";			
		return;		
	}
		
	if(!isAlteracao && cdContrato != "" && anoContrato != "" && tipoContrato != "" && cdEspecie != ""){
		var isMater = cdEspecie == '<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?>';
		var carregarDados = !isMater && (sqEspecie != null && sqEspecie != "");		
		if(isMater){
			sqEspecie = 1;
		}
		
		if(carregarDados){					
			var recarregar = confirm("Deseja recarregar os dados?");
			if(!recarregar){
				return;
			}
				
			str = "null"+ '<?=CAMPO_SEPARADOR?>' + anoContrato + '<?=CAMPO_SEPARADOR?>' + cdContrato + '<?=CAMPO_SEPARADOR?>' 
			+ tipoContrato + '<?=CAMPO_SEPARADOR?>' + cdEspecie
			+ '<?=CAMPO_SEPARADOR?>' + sqEspecie
			+ '<?=CAMPO_SEPARADOR?>' + dataVigencia
			+ '<?=CAMPO_SEPARADOR?>' + inCaract;

			//alert(inCaract);
			//vai no ajax
			getDadosPorChaveGenerica(str, 'campoDadosManterContrato.php', '<?=vocontrato::$ID_REQ_DIV_DADOS_MANTER_CONTRATO?>', copiarDadosTermoAnterior);
			
			limpaDadosContrato(pCampoChamada);
		}
	}
}

function copiaDadosPorTpCampo(campoTela, campoAlternativo){
	//realizarOperacao(() => selecionarRadio('$nmradio', '$chaveregistro'));	
	try{
		//alert(campoTela.name + " tipo: " + campoTela.type);
		if(campoTela.type=="radio"){
			if(campoAlternativo != null){
				realizarOperacao(() => selecionarRadio(campoTela.name, campoAlternativo.value));
			}			
		}else{	
			campoTela.value = campoAlternativo.value;
		}
	}catch(ex){
		;
	}
}

/**
 * copia o valor do campo da CHAVE do hash para o campo do VALOR do hash pArrayNomes
 */
 function setValorCamposNomesAlternativos(pArrayNomes){
		var colecao = pArrayNomes;
		var colecaoChaves = Object.keys(colecao);
		var i=0;
		var nmCampoTela = "";
		var nmCampoalternativo = "";
		//alert(1);
		for(i=0;i<colecaoChaves.length;i++){
			nmCampoTela = colecaoChaves[i];			
			nmCampoAlternativo = colecao[nmCampoTela];
			if(nmCampoAlternativo != null){
				//alert(nmCampoAlternativo);						
				var campoTela = document.getElementById(nmCampoTela);
				var campoAlternativo = document.getElementById(nmCampoAlternativo);
				if(campoTela != null){
					copiaDadosPorTpCampo(campoTela, campoAlternativo);
				}				
			}			
			//alert("NOME CAMPO:" + nmCampoTela + "|hidden:"+ nmCampoAlternativo + "|VALOR => campoTela:" + campoTela.value + "|campoAlternativoHidden:" + campoAlternativo.value);	
		}
	}

 var _globalVarTemp = <?=$varNomesAlternativos?>["<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>"];
function setaCarregarDadosTermoSelecionadoPorCaracteristicas(){
		//se o termo NAO for prorrogacao, nao seta a data inicial de vigencia do termo a incluir, ao se carregarem os dados do ultimo termo vigente
		var nmCampoCaracteristicas = "<?=$nmCampoCarac?>";
		var isprorrogacao = isItemCheckBoxSelecionado(nmCampoCaracteristicas, "<?=dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO?>");
		if(!isprorrogacao){
			_globalVarTemp = <?=$varNomesAlternativos?>["<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>"]; 
			<?=$varNomesAlternativos?>["<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>"] = null;
		}else{
			<?=$varNomesAlternativos?>["<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>"] = _globalVarTemp;
			_globalVarTemp = null;
		}
}
	 
 /**
  * o nome dessa funcao deve ser igual ao da constantes::$NM_FUNCAO_JS_COPIADADOS_TERMO_ANTERIOR
  */
function copiarDadosTermoAnterior(){
	setaCarregarDadosTermoSelecionadoPorCaracteristicas();
	setValorCamposNomesAlternativos(<?=$varNomesAlternativos?>);
}

function limpaDadosContrato(pCampoChamada=null){
	var documento = document.frm_principal;
	campoEspecie = documento.<?=vocontrato::$nmAtrCdEspecieContrato?>;
	cdEspecie = campoEspecie.value;

	var isCampoChamadaDataAssinatura = false;
	if(pCampoChamada != null){
		isCampoChamadaDataAssinatura = pCampoChamada.id = "<?=vocontrato::$nmAtrDtAssinaturaContrato?>";
	}
	
	<?php
			 $varCamposExcecao = "varJSCamposExcecao";
			 $colecaoLimpar = vocontrato::getNmCamposLimparManterContrato();
			 $colecaoLimpar = array_diff($colecaoLimpar, array($nmCampoCarac));
			 echo getColecaoComoVariavelJS($colecaoLimpar, $varCamposExcecao);
			 ?>

	if(!isCampoChamadaDataAssinatura){
		//nao apaga os campos com name='', posto que servem apenas pra detalhamento
		<?=$varCamposExcecao?>.push("");
	}

	//para nunca apagar a data de assinatura;
	/*<?=$varCamposExcecao?>.push("<?=vocontrato::$nmAtrDtAssinaturaContrato?>");
	limparFormularioGeral(<?=$varCamposExcecao?>);*/

	limparCamposColecaoFormularioPorNome(<?=$varCamposExcecao?>);
}

function transferirDadosPessoa(cd, nm, doc) {
	campoDoc = document.getElementById("<?=vocontrato::$nmAtrDocContratadaContrato?>"); 
	campoDoc.value = doc;
	document.getElementById("<?=vocontrato::$nmAtrContratadaContrato?>").value = nm;
	formatarCampoCNPFouCNPJ(campoDoc);

	//formatarCampoCNPFouCNPJ(this, event);
}

function zeraValorGlobal(){
	var campoEspecie = document.getElementById("<?=vocontrato::$nmAtrCdEspecieContrato?>");
	var isapost = campoEspecie.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>";
	var campoValorGlobal = document.getElementById("<?=vocontrato::$nmAtrVlGlobalContrato?>");

	if(!isapost){		
		if(confirm("Período de vigência alterado. Deseja reiniciar o valor do termo?")){
			campoValorGlobal.value = "";
		}
	}
}

function getDiferencaDiasVigencia(){
	getDiferencaDias("<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>", "<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>", "<?=vocontrato::$nmAtrNumPrazo?>");
}

function getDiferencaDiasExecucao(){
	getDiferencaDias("<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>", "<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>", "<?=vocontrato::$ID_REQ_NumDiasExecucao?>");
}

function formatarEmpenho(pCampo){
	var valor = pCampo.value;
	var primeira = null;
	if(valor != null && valor != ""){
		primeira = valor[0];

		if (primeira != "N" && isNaN(primeira)) {
			removerCaracterer(pCampo, primeira, '');
			exibirMensagem("Verifique o formato correto.");
			focarCampo(pCampo);
		}			
	}

	removerCaracterer(pCampo, ' ', '');
}

function criarLinkDoc(campoChamada){	
	var constante = "C:\\fakepath\\";
	var campolinkPDF = getElementByIdValido("<?=$voContrato->getValorChaveLogica().vocontrato::$nmAtrLinkDoc?>");	
	var campoFileDoc = document.frm_principal.<?=voDocumento::$ID_REQ_FILE_UPLOAD?>;
	if(campolinkPDF != null){
		var ano = "<?=$voContrato->anoContrato?>";
		var pastacontrato = "/<?=$voContrato->getSEIRegistro()?>/";
		var endereco = "Contrato " + ano + pastacontrato + campoFileDoc.value;
		endereco = endereco.replaceAll(constante,"");
		campolinkPDF.value = endereco;
	}
}

function abrirTelaContratoItens(){
	var link = "<?= "../" . voContratoEventoItem::getNmTabela() ."/index.php?" 
		. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContrato->getValorChaveHTML()?>";
	abrirJanelaAuxiliar(link,true, false, false);
}

function abrirTelaContratoEmpenhos(){
	var link = "<?= "../" . voContratoEmpenho::getNmTabela() ."/index.php?" 
		. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContrato->getValorChaveHTML()?>";
	abrirJanelaAuxiliar(link,true, false, false);
}

function abrirTelaContratoInfo(){
	if(isChaveContratoInfoValida()){
		var link = "<?= "../" . voContratoInfo::getNmTabela() ."/index.php?" 
			. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContratoInfo->getValorChaveHTML()?>";
		abrirJanelaAuxiliar(link,true, false, false);
	}
}

function iniciar(){
	var campo = getElementByIdValido('<?=vocontrato::$nmAtrCdContrato?>');
	if(campo != null && isAtributoValido(campo.value)){
		//biblio.datahora
		formataCampoPeriodoDatasPorPrazo(null
				, 'dt1'
				, 'dt2'
				, '<?=vocontrato::$nmAtrNumPrazo?>'
				,'<?=vocontrato::$nmAtrTpContagemPrazo?>'
				,'<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>'
				,'<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>');
	}
}

</SCRIPT>
<?=setTituloPagina($titulo)?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="confirmarManterContrato.php" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">

<INPUT type="hidden" id="<?=vocontrato::$nmAtrSqContrato?>" name="<?=vocontrato::$nmAtrSqContrato?>" value="<?=$voContrato->sq?>">
 
<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
		<TR>
		<TD class="conteinerfiltro"><?=cabecalho?></TD>
		</TR>
        <TR>
            <TD class="conteinerfiltro">
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
                <TBODY>
		<TR>
            <TH class="campoformulario" nowrap>Data Assinatura:</TH>
            <TD class="campoformulario"  colspan="3">
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtAssinaturaContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtAssinaturaContrato?>" 
            			value="<?php echo($dtAssinatura);?>"
            			onkeyup="formatarCampoData(this, event, false);" 
                		onChange="setDtVigenciaAssinaturaApost();carregaDadosContrato(this);"
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" required><?=$msgAssinatura?>
			</TD>
           </TR>
		<TR>
            </TD>
	            <TH class="campoformulario" nowrap width="1%">	            
	            <?=getCampoHTMLLabel("label_incarac", "Características:")?></TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $varCamposPermiteAlteracao = "varJSCamposCaracteristicasPermitidos";
	            $varHTMLJSNaoValidaDataPermissao = getColecaoComoVariavelJS(dominioTipoDemandaContrato::getColecaoPermissaoCaracteristicasUsuario(),
	            		$varCamposPermiteAlteracao, true);
	            echo getTagHtmlJavaScript($varHTMLJSNaoValidaDataPermissao);
	             
	            $pPropriedadeValorCondicao = getVarComoString(getCaracteristicasUsuarioLogado());
	            $jsOnClickNaoValidaData = "isCheckBoxPermiteAlteracao(this, $pPropriedadeValorCondicao, $varCamposPermiteAlteracao);";
	            
	            $itemNenhum = constantes::$CD_OPCAO_NENHUM;
	            $javaScript = "onClick=$jsOnClickNaoValidaData;marcarCheckBoxesExcludentes(this, '$nmCampoCarac', '$itemNenhum');";
	            $arrayParamCarac = array($nmCampoCarac, $vo->inCaracteristicas, dominioCaracteristicasContrato::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            $arrayParamCarac[18] = dominioTipoDemandaContrato::getColecaoCores();
	            echo dominioAutorizacao::getHtmlChecksBoxArray($arrayParamCarac);
	            
	            include_once(caminho_util. "dominioSimNao.php");
	            $comboSimNao = new select(dominioSimNao::getColecao());	             
	            echo "Instrumento.Padronizado.PGE? ". $comboSimNao->getHtmlCombo(vocontrato::$nmAtrInPGEModeloPadrao,vocontrato::$nmAtrInPGEModeloPadrao
	            		, $vo->inPGEModeloPadrao, true, "campoobrigatorio", false, " required ");
	             ?>
	            </TD>            
        </TR>		
                          		
		<?php 
		if($isInclusao){
		?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 	            	            
	            $pArray = array(null,constantes::$CD_CLASS_CAMPO_OBRIGATORIO,true,true,false,true,"carregaDadosContrato();");
	            getContratoEntradaArray($pArray);	            	 
	            ?>
				<div id="<?=vocontrato::$ID_REQ_DIV_DADOS_MANTER_CONTRATO?>">
				</div>	            
	            </TD>
	        </TR>			
		<?php 
		}else{
			$arrayParametro[0] = $voContrato;
			$arrayParametro[1] = null;
			$arrayParametro[2] = false;
			$arrayParametro[3] = true;
			$arrayParametro[4] = null;
			$arrayParametro[5] = true;			
			//var_dump($voContrato);			
			getContratoDetalhamentoParam($arrayParametro);
				
		}
		//inclui a informacao do contrato por escopo quando existente
		echo getInputHidden(voContratoInfo::$nmAtrInEscopo, voContratoInfo::$nmAtrInEscopo, $voContratoInfo->inEscopo);
		?>
		<TR>
            <TH class="campoformulario" width="1%" nowrap>Contratada:</TH>
            <TD class="campoformulario" colspan=3>
            <INPUT type="text" id="<?=vocontrato::$nmAtrContratadaContrato?>" name="<?=vocontrato::$nmAtrContratadaContrato?>"  
            value="<?php echo($nmContratada);?>"  class="camporeadonly" size="50" readonly required>
            | CNPJ/CNPF (em caso de alteração):
            <INPUT type="text" id="<?=vocontrato::$nmAtrDocContratadaContrato?>" name="<?=vocontrato::$nmAtrDocContratadaContrato?>"  
            value="<?php echo(documentoPessoa::getNumeroDocFormatado($vopessoacontratada->doc));?>"  onkeyup="formatarCampoCNPFouCNPJ(this, event);" class="camporeadonly" size="20" maxlength="40"  readonly required>
             <?php                    
                    $linkpessoa = "../" . vopessoa::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR;
                    echo getLinkPesquisa($linkpessoa);                    
                    $nmCamposDocApagar = array(
                    		vocontrato::$nmAtrContratadaContrato,
                    		vocontrato::$nmAtrDocContratadaContrato,
                    );
                    echo getBorracha($nmCamposDocApagar, "");
                    
                    $idCheckNAOValidaDOCContratada = vopessoa::$ID_REQ_InNAOValidarDoc;
                    echo getCheckBoxBoolean($idCheckNAOValidaDOCContratada, $idCheckNAOValidaDOCContratada, $chave, false, null, getTextoHTMLMouseOverTag("Não valida doc. contratada.", "Use com responsabilidade!"));
                    ?>            
            </TD>
        </TR>	                	        
		<TR>
            <TH class="campoformulario" nowrap>Objeto:</TH>
            <TD class="campoformulario" colspan="3"><textarea rows="5" cols="80" id="<?=vocontrato::$nmAtrObjetoContrato?>" name="<?=vocontrato::$nmAtrObjetoContrato?>" class="camponaoobrigatorio" required><?php echo($dsObjeto);?></textarea>
			</TD>
        </TR>
<SCRIPT language="JavaScript" type="text/javascript">	
	var pArrayCalcularValorMensal = new Array();
	pArrayCalcularValorMensal[0] = "<?=vocontrato::$nmAtrVlMensalContrato?>"; 
	pArrayCalcularValorMensal[1] = "<?=vocontrato::$nmAtrVlGlobalContrato?>";
	pArrayCalcularValorMensal[2] = "<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>";
	pArrayCalcularValorMensal[3] = "<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>";
	pArrayCalcularValorMensal[4] = "<?=vocontrato::$ID_REQ_NumMesesUltimaProrrogacao?>";
	pArrayCalcularValorMensal[5] = "<?=$nmCampoCarac?>";
	pArrayCalcularValorMensal[6] = "<?=dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO?>";
	pArrayCalcularValorMensal[7] = null;
	pArrayCalcularValorMensal[8] = "*";
	pArrayCalcularValorMensal[9] = "<?=voContratoInfo::$nmAtrInEscopo?>";
	pArrayCalcularValorMensal[10] = "<?=vocontrato::$nmAtrCdEspecieContrato?>";
	pArrayCalcularValorMensal[11] = "<?=vocontrato::$nmAtrTpContagemPrazo?>";
	pArrayCalcularValorMensal[12] = "<?=vocontrato::$nmAtrNumPrazo?>";
	

	var pArrayCalcularValorGlobal = new Array();
	pArrayCalcularValorGlobal[0] = "<?=vocontrato::$nmAtrVlGlobalContrato?>"; 
	pArrayCalcularValorGlobal[1] = "<?=vocontrato::$nmAtrVlMensalContrato?>";
	pArrayCalcularValorGlobal[2] = "<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>";
	pArrayCalcularValorGlobal[3] = "<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>";
	pArrayCalcularValorGlobal[4] = "<?=vocontrato::$ID_REQ_NumMesesUltimaProrrogacao?>";
	pArrayCalcularValorGlobal[5] = "<?=$nmCampoCarac?>";
	pArrayCalcularValorGlobal[6] = "<?=dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO?>";
	pArrayCalcularValorGlobal[7] = null;
	pArrayCalcularValorGlobal[8] = "/";
	pArrayCalcularValorGlobal[9] = "<?=voContratoInfo::$nmAtrInEscopo?>";
	pArrayCalcularValorGlobal[10] = "<?=vocontrato::$nmAtrCdEspecieContrato?>";
	pArrayCalcularValorGlobal[11] = "<?=vocontrato::$nmAtrTpContagemPrazo?>";
	pArrayCalcularValorGlobal[12] = "<?=vocontrato::$nmAtrNumPrazo?>";
	
</SCRIPT>

		<TR>
            <TH class="campoformulario" nowrap>Vigência:</TH>
            <TD class="campoformulario" colspan=3>            
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
            			value="<?php echo($dtVigenciaInicial);?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onChange='zeraValorGlobal(); iniciar();'
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" required > a
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
            			value="<?php echo($dtVigenciaFinal);?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onChange='zeraValorGlobal();'
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" required>
            	<?php

            	$array[0] = "dt1";
	            $array[1] = "dt2";
	            $array[2] = vocontrato::$nmAtrTpContagemPrazo;
	            $array[3] = vocontrato::$nmAtrNumPrazo;
	            $array[4] = $voContrato;
	            $array[8] = vocontrato::$nmAtrDtVigenciaInicialContrato;
	            	            
	            //"formataCampoPeriodoDatasPorPrazo(this, '$pNmCampoDtInicio', '$pNmCampoDtFim', '$pNmCampoVlPrazo', '$pNmCampoRadio' ,$pNmCampoDtInicioVigencia , $pNmCampoDtFimVigencia)";	           	           	            
	            echo getTextoHTMLNegrito("Cálculo auxiliar do período do contrato: ") . getComponenteHTMLPeriodoDiasMesesAnos($array);            
            ?>          			
			</TD>
			</TR>
		<TR>
            <TH class="campoformulario" nowrap>Execução:</TH>
            <TD class="campoformulario" colspan=3>
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>" 
            			value="<?php echo(getData($voContrato->dtExecucaoInicialSQL));?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onBlur='getDiferencaDiasExecucao();'            			
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10" > a
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>" 
            			value="<?php echo(getData($voContrato->dtExecucaoFinalSQL));?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onBlur='getDiferencaDiasExecucao();'            			
            			class="camponaoobrigatorio" 
            			size="10" 
            			maxlength="10">
            	<?php
            	//$numDias = getQtdDiasEntreDatas(getDataSQL($dtVigenciaInicial), getDataSQL($dtVigenciaFinal));
            	$numDiasExec = getQtdDiasEntreDatas($voContrato->dtExecucaoInicialSQL, $voContrato->dtExecucaoFinalSQL, false);
            	?>		
            	<INPUT type="text" 
            	       id="<?=vocontrato::$ID_REQ_NumDiasExecucao?>" 
            	       name="<?=vocontrato::$ID_REQ_NumDiasExecucao?>" 
            			value="<?php echo($numDiasExec);?>" 
            			class="camporeadonly" 
            			size="4" 
            			readonly> (dias aprox.)
			</TD>
			</TR>			
			
			<TR>
            <TH class="campoformulario" nowrap>Garantia:</TH>
            <TD class="campoformulario" colspan=3>
            <?php 
            $nmAtrib = vocontrato::$nmAtrDtGarantiaInicial;
            echo getInputTextData($nmAtrib, $nmAtrib, getData($voContrato->dtGarantiaInicialSQL));
            $nmAtrib = vocontrato::$nmAtrDtGarantiaFinal;
            echo " a " . getInputTextData($nmAtrib, $nmAtrib, getData($voContrato->dtGarantiaFinalSQL));            
            $numDiasGarantia = getQtdDiasEntreDatas($voContrato->dtGarantiaInicialSQL, $voContrato->dtGarantiaFinalSQL, false);
            ?>		
            	<INPUT type="text" 
            	       id="<?=vocontrato::$ID_REQ_NumDiasGarantia?>" 
            	       name="<?=vocontrato::$ID_REQ_NumDiasGarantia?>" 
            			value="<?php echo($numDiasGarantia);?>" 
            			class="camporeadonly" 
            			size="4" 
            			readonly> (dias aprox.)
			</TD>
			</TR>			
						
			<TR>
			<TH class="campoformulario" nowrap>Dt.Publicacao:</TH>
             <TD class="campoformulario" colspan=3>
                    	<INPUT type="text" 
                    	       id="<?=vocontrato::$nmAtrDtPublicacaoContrato?>" 
                    	       name="<?=vocontrato::$nmAtrDtPublicacaoContrato?>" 
                    			value="<?php echo($dtPublicacao);?>"
                    			onkeyup="formatarCampoData(this, event, false);" 
                    			class="camponaoobrigatorio" 
                    			size="10" 
                    			required>               			
    		</TD>    		    		
        </TR>
		<TR>	
	<TH class="campoformulario" nowrap>Valores:</TH>
            <TD class="campoformulario" colspan=3>
            Mensal: <INPUT type="text" id="<?=vocontrato::$nmAtrVlMensalContrato?>" name="<?=vocontrato::$nmAtrVlMensalContrato?>"  value="<?php echo($vlMensal);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event, true);" 
            onChange="setaValorCampoPorFator(pArrayCalcularValorMensal);"
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            
            Global: 
            <INPUT type="text" id="<?=vocontrato::$nmAtrVlGlobalContrato?>" name="<?=vocontrato::$nmAtrVlGlobalContrato?>"  value="<?php echo($vlGlobal);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event, true);" 
           	onChange="setaValorCampoPorFator(pArrayCalcularValorGlobal);"
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            <?php
            echo getTextoHTMLDestacado(" *Lembrar de considerar os Valores e QUANTITATIVOS ATUALIZADOS na data da ASSINATURA.");
        	?>
            </TD>
        </TR>
        <?php
        if(!$isInclusao){
        ?>
			<TR>
		        <TH class="campoformulario" nowrap width="1%">Documento:</TH>
		        <?php
		        $endereco = $voContrato->getLinkDocumento();
		        $enderecoMinuta = $voContrato->getLinkMinutaDocumento();
		        $isContratoPlanilha = $voContrato->importacao != constantes::$CD_NAO;
		        
		        $arrayRetorno = getHTMLDocumentosContratoAssinaturaSEI($voContrato);
		        $temDocsAExibir = $arrayRetorno[0];
		        $docsAexibir = $arrayRetorno[1];
		        $temDocPDF = $arrayRetorno[3];
		        ?>
				<TD class="campoformulario" colspan=3>
				<?php
				if(!$temDocPDF){
				?>
				<TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
					<TR>						
						<TH class="campoformulario">
						Minuta:
						</TH>											
						<TD class="campoformulario">
				        <textarea id="<?=vocontrato::$nmAtrLinkMinutaDoc?>" name="<?=vocontrato::$nmAtrLinkMinutaDoc?>" rows="2" cols="80" class="camponaoobrigatorio"><?php echo  $enderecoMinuta;?></textarea>
					    	<?php    	
					    	echo getBotaoAbrirDocumento(vocontrato::$nmAtrLinkMinutaDoc);
					    	?>					        
				        </TD>
						</TR>
						<TR>
							<TH class="campoformulario">
							Assinado:
							</TH>			
							<TD class="campoformulario">
					        <textarea id="<?=vocontrato::$nmAtrLinkDoc?>" name="<?=vocontrato::$nmAtrLinkDoc?>" rows="2" cols="80" class="camponaoobrigatorio"><?php echo  $endereco;?></textarea>
					    	<?php    	
					    	echo getBotaoAbrirDocumento(vocontrato::$nmAtrLinkDoc);
					    	echo getTextoHTMLAjudaLinkDoc();
					    	?>				
							</TD>						
					</TR>
			    </TABLE>
			   <?php
				}else{				
				echo $docsAexibir;
				}
				?>	
				</TD>								
			</TR>	
        <?php
        }
        ?>		
        <TR>
	            <TH class="campoformulario" width="1%" nowrap>Sistemas.Externos:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            $textoajuda = getTextoFundamentacaoLegalMater($voContratoInfo, $voContrato);
	            if(isAtributoValido($textoajuda)){
	                $textoajuda = "<b>Verifique as sugestões para fundamentação legal a seguir para termo MATER</b>:<br>$textoajuda";
	            }
	            echo getComponenteCamposSisteasExternos($voContrato, false, "", true) . $textoajuda;
				?>
	            </TD>
        </TR>			
			<TR>
            <TH class="campoformulario" nowrap>Observação:</TH>
            <TD class="campoformulario" colspan="3">
				<textarea rows=5 cols="80" id="<?=vocontrato::$nmAtrObservacaoContrato?>" name="<?=vocontrato::$nmAtrObservacaoContrato?>" class="camponaoobrigatorio" ><?php echo($obs);?></textarea>
				<?php 
				$pArrayResponsabilidade = array(
						vocontrato::$nmAtrInPGEModeloPadrao,
						vocontrato::$nmAtrDtAssinaturaContrato,
						vocontrato::$nmAtrDtPublicacaoContrato,
						vocontrato::$nmAtrDtVigenciaInicialContrato,
						vocontrato::$nmAtrDtVigenciaFinalContrato,
						vocontrato::$nmAtrNumEmpenhoContrato,
						vocontrato::$nmAtrVlMensalContrato,
						vocontrato::$nmAtrVlGlobalContrato,
						vocontrato::$nmAtrLinkDoc,
				        vocontrato::$nmAtrFundamentacaoLegal,
				);
				
				echo "<br>".getInputCampoCheckResponsabilidade($pArrayResponsabilidade);
				?>  
			</TD>
        </TR>
        <?php if(!$isInclusao){
            echo "<TR>" . incluirUsuarioDataHoraDetalhamento($voContrato) .  "</TR>";
        }?>
            </TBODY>
            </TABLE>
            </DIV>
            </TD>
        </TR>
        <TR>
			<TD>
        	<TABLE class="conteiner" cellpadding="0" cellspacing="0">
		    <TBODY>
				<TR>
	                    	<TD class='totalizadortabeladadosalinhadocentro' WIDTH=50%>
	                    	<?php
	                    	echo getBotaoIncluirJanelaAuxiliarJS("bttContratoInfo",voContratoInfo::getTituloJSP(), "onClick=\" javascript:abrirTelaContratoInfo(); \" ");
	                    	?>
							</TD>
	                    	<TD class='totalizadortabeladadosalinhadocentro'>
	                    	<?php
	                    	echo getBotaoIncluirJanelaAuxiliarJS("bttItens","Itens" , "onClick=\" javascript:abrirTelaContratoItens(); \" ");
	                    	?>
							</TD>
	                    	<TD class='totalizadortabeladadosalinhadocentro'>
	                    	<?php
	                    	echo getBotaoIncluirJanelaAuxiliarJS("bttEmpenhos","Empenhos" , "onClick=\" javascript:abrirTelaContratoEmpenhos(); \" ");
	                    	$idempenho = vocontrato::$nmAtrNumEmpenhoContrato;
	                    	$arrayChecEmpenho[] = $idempenho;
	                    	$arrayChecEmpenho[] = $idempenho ."[]";
	                    	$arrayChecEmpenho[] = constantes::$CD_OPCAO_NENHUM_INTEIRO;
	                    	$arrayChecEmpenho[] = $empenho == constantes::$CD_OPCAO_NENHUM_INTEIRO || $empenho == constantes::$CD_OPCAO_NENHUM || $empenho == constantes::$DS_NAOINFORMADO;
	                    	$arrayChecEmpenho[5] = "Sem.Empenho";
	                    	$arrayChecEmpenho[7] = false;
	                    	echo getCheckBoxArray($arrayChecEmpenho);
	                    	?>
							</TD>							
				</TR>
			</TBODY>
            </TABLE>						
			</TD>
		</TR>        
        
        <TR>
            <TD class="conteinerbarraacoes">
            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                <TBODY>
                    <TR>
						<TD>
                    		<TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
	                    	<TR>
							<?=getBotoesRodape();?>
							</TR>
		                    </TABLE>
	                    </TD>
                    </TR>  
                </TBODY>
            </TABLE>
            </TD>
        </TR>
    </TBODY>
</TABLE>
</FORM>

</BODY>
</HTML>
