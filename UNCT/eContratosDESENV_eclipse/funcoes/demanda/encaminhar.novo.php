<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_vos."voDemandaTramitacao.php");
include_once(caminho_vos."voUsuarioInfo.php");
include_once (caminho_funcoes . "demanda/biblioteca_htmlDemanda.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	$vo = new voDemanda();
	$votram = new voDemandaTramitacao();
	//var_dump($vo->varAtributos);

	$funcao = @$_GET["funcao"];

	$readonly = "";
	$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

	$classChaves = "campoobrigatorio";
	$readonlyChaves = "";

	session_start();

	$nmFuncao = "";
	if($isInclusao){
		$nmFuncao = "INCLUIR ";
	}else{
		$classChaves = "camporeadonly";
		$readonlyChaves = "readonly";

		$readonly = "readonly";
		$vo->getVOExplodeChave();
		$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

		$dbprocesso = $vo->dbprocesso;
		//$vo = $dbprocesso->consultarPorChaveTelaColecaoContrato($vo, $isHistorico);
		
		$arrayconsulta = $dbprocesso->consultarPorChaveTelaColecaoContratoRegistro($vo, $isHistorico);
		$vo = $arrayconsulta[0];
		$registrodemanda = $arrayconsulta[1];		

		$dbDemandaTramitacao = new dbDemandaTramitacao();
		//$dbDemandaTramitacao->validarEncaminhamento($vo);

		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ENCAMINHAR ";
	}

	if($vo->dtReferencia == null|| $vo->dtReferencia == ""){
		$vo->dtReferencia = dtHoje;
	}

		$titulo = voDemanda::getTituloJSP();
		$titulo = $nmFuncao . $titulo;
		setCabecalho($titulo);

		$nmCampoTpDemandaContratoSimples = voDemanda::$nmAtrTpDemandaContrato;
		$nmCampoTpDemandaContrato = $nmCampoTpDemandaContratoSimples."[]";
		$nmCampoFaseHtml = voDemanda::$nmAtrFase."[]";
		
		$idCampoInDocumentos = voDemanda::$nmAtrInDocumentos;
		$nmCampoInDocumentos = $idCampoInDocumentos."[]";

		$vousuariologado = getVOUsuarioInfoLogado();
		//$vousuariologado = new voUsuarioInfo();
		$incaracUsuarioLogado = $vousuariologado->inCaracteristicas;
		$cdSetorVinculoUsuarioLogado = $vousuariologado->cdSetorVinculo;

		$isUsuVinculadoSetorATJA = $cdSetorVinculoUsuarioLogado == dominioSetor::$CD_SETOR_ATJA;
		$isUsuATJA = isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_ATJA, $incaracUsuarioLogado) && $isUsuVinculadoSetorATJA;

		$idCdUsuarioResp = voDemanda::$nmAtrCdPessoaRespUNCT;
		$idCdUsuarioRespRevisor = voDemanda::$nmAtrCdPessoaRespRevisor;
		$idCdUsuarioRespApoio = voDemanda::$nmAtrCdPessoaRespApoio;

		$idChaveDadosUsuResp = voDemanda::$ID_REQ_ChaveDadosProxUsuarioFila;
		
		$idNomeusuResp = voDemanda::$ID_REQ_NmResponsavel;
		$idNomeusuRespRevisor = voDemanda::$ID_REQ_NmRevisor;
		$idNomeusuRespApoio = voDemanda::$ID_REQ_NmApoio;

		$idcampoSeletorResp = voDemanda::$ID_REQ_InConsultaDadosResponsavel;

		$idInfoDocAutomatico = voDemandaTramitacao::$ID_REQ_INFO_DOCAUTOMATICO;
		
		$idCampoCaracteristicasDemTramHtml = voDemandaTramitacao::$nmAtrInCaracteristicas;
		$nmCampoCaracteristicasDemTramHtml = $idCampoCaracteristicasDemTramHtml."[]";
		
		$nmVarColecaoCaracUsuInfo = "nmVarColecaoCaracUsuInfo"; 
		
		$nmVarJSColecaoUnidadesSEI = "nmVarJSColecaoUnidadesSEI";
		?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_proclic.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
<?php
		//guarda os setores do econti
		$varColecaoGlobalSetor = "_globalColecaoSetor";
		echo getColecaoComoVariavelJS(dominioSetor::getColecao(), $varColecaoGlobalSetor);

		/*$varColecaoGlobalDsSetor = "_globalColecaoDsSetor";
		echo getColecaoComoVariavelJS(dominioSetor::getColecao(), $varColecaoGlobalDsSetor);*/
?>

function atualizaResponsavelProximaDemanda(){
	var campoTpUsuario = getElementByIdValido("<?=voDemanda::$ID_REQ_TpProxUsuarioFila?>");
	if(campoTpUsuario != null){
		var tpUsuario = campoTpUsuario.value;

		//limpa os campos auxiliares retornados pelo usuresp ja carregado na tela
		//realizarOperacao(() => limparCamposPorId(tpUsuario));
			
		//os campos especificos para cada dado permanece ate que se utilize o unico campo com todos os dados
		var idCampoCdUsuRespTela = tpUsuario;
		var idCampoNomeUsuRespTela = "<?=$idNomeusuResp?>";
		var idCampoChaveDadosUsu = "<?=$idChaveDadosUsuResp?>";			
		var pArrayCampos = [idCampoCdUsuRespTela, idCampoNomeUsuRespTela, idCampoChaveDadosUsu, "<?=voUsuarioInfo::$nmAtrCdSetorVinculo?>"];
		realizarOperacao(() => selecionaUsuarioRespDistribuicao(pArrayCampos, "<?=dominioFilaUsuarioDistribuicao::$ID_REQ_CRITERIO_FILA?>"));
	}else{
		exibirMensagem("Verifique o tipo de usuário para selecionar.");
	}
}

function atualizaRevisorProx(){
	//bibli.demanda.js
	selecionaResponsavelDistribuicao("<?=$idCdUsuarioRespRevisor?>","<?=$idNomeusuRespRevisor?>");
}

function atualizaApoioProx(){
	selecionaResponsavelDistribuicao("<?=$idCdUsuarioRespApoio?>","<?=$idNomeusuRespApoio?>");	
}

function carregaDadosProximoResponsavel(tpusuario=null){
	var isrevisao = tpusuario == "<?=voDemanda::$nmAtrCdPessoaRespRevisor?>";
	var isApoio = tpusuario == "<?=voDemanda::$nmAtrCdPessoaRespApoio?>";
	var isATJ = tpusuario == "<?=voDemanda::$nmAtrCdPessoaRespATJA?>";

	var campoChaveTpDemandaContrato = getElementByIdValido("<?=$nmCampoTpDemandaContratoSimples?>");
	var chaveTpDemandaContrato = retornarValoresCheckBoxesSelecionadosComoString("<?=$nmCampoTpDemandaContrato?>");
	//para o caso do valor vir num hidden
	if(!isAtributoValido(chaveTpDemandaContrato)){		
		if(campoChaveTpDemandaContrato != null){
			chaveTpDemandaContrato = campoChaveTpDemandaContrato.value;
		}
	}	
	//alert(chaveTpDemandaContrato);
		
	var campoTpDemanda = getElementByIdValido("<?=voDemanda::$nmAtrTipo?>");
	var chaveTpDemanda = campoTpDemanda.value;

	var campoEspecieContrato = getElementByIdValido("<?=vocontrato::$nmAtrCdEspecieContrato?>");

	var chaveEspecieContrato = null;
	if(campoEspecieContrato != null){
		chaveEspecieContrato = campoEspecieContrato.value;
	}
	
	var campoPrioridade = getElementByIdValido("<?=voDemanda::$nmAtrPrioridade?>");
	var chavePrioridade = campoPrioridade.value;	

	var chave = chaveTpDemanda + "<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>" + chaveTpDemandaContrato + "<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>" + chavePrioridade;
	var idChaveResp = '<?=voDemanda::$nmAtrCdPessoaRespUNCT?>';
	if(isrevisao){
		idChaveResp = '<?=voDemanda::$nmAtrCdPessoaRespRevisor?>';
	}else if(isApoio){
		idChaveResp = '<?=voDemanda::$nmAtrCdPessoaRespApoio?>';
	}else if(isATJ){
		idChaveResp = '<?=voDemanda::$nmAtrCdPessoaRespATJA?>';
	}
	chave = chave + "<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>" + idChaveResp;

	var campoCdUsuResp = getElementByIdValido("<?=voDemanda::$nmAtrCdPessoaRespUNCT?>");
	var cdUsuResp = campoCdUsuResp.value;
	
	chave = chave + "<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>" + cdUsuResp;
	chave = chave + "<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>" + chaveEspecieContrato;
	
	if(isrevisao){		
		getDadosPorChaveGenerica(chave, "campoDadosProximoResponsavel.php", "<?=voDemanda::$NM_DIV_RESPONSAVEL?>", atualizaRevisorProx);
	}else if(isApoio){	
		//alert("aqui");	
		getDadosPorChaveGenerica(chave, "campoDadosProximoResponsavel.php", "<?=voDemanda::$NM_DIV_RESPONSAVEL?>", atualizaApoioProx);
	}else{
		getDadosPorChaveGenerica(chave, "campoDadosProximoResponsavel.php", "<?=voDemanda::$NM_DIV_RESPONSAVEL?>", atualizaResponsavelProximaDemanda);		
	}	
}

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function formataPrioridade() {
	var campoPrioridade = document.frm_principal.<?=voDemandaTramitacao::$nmAtrPrioridade?>;
	var campoTipoDemanda = document.frm_principal.<?=voDemandaTramitacao::$nmAtrTipo?>;
	
		//alert(pCampoSituacao.type);
		if(campoPrioridade.value == <?=dominioPrioridadeDemanda::$CD_PRIORI_BAIXA?>){
			var continuar = confirm("Esta prioridade retira o monitoramento da demanda pelo sistema. Deseja continuar?");
			if(!continuar){
				campoPrioridade.value = <?=dominioPrioridadeDemanda::$CD_PRIORI_MEDIA?>;
			}		
		}		
}

function isValorCoberturaNEValido(pDtInicial, pVlMensal, pVlEmpenho, comMSG=true){
	var mesInicio = getMesData(pDtInicial);
	var anoInicio = getAnoData(pDtInicial);
	var numMesesAconsiderar = 4 - (mesInicio%4);
		
	var pDtfinalQuadrimestre = avancarDataComQtMeses(pDtInicial, numMesesAconsiderar);
	pDtfinalQuadrimestre = getDataComoString(pDtfinalQuadrimestre);
	var mesDtFinal = getMesData(pDtfinalQuadrimestre);

	var dia = (pDtfinalQuadrimestre.substring(0, 2));
	var mes = (pDtfinalQuadrimestre.substring(3, 5));
	var ano = (pDtfinalQuadrimestre.substring(6, 10));	

	//o periodo de cobertura tambem tem como data limite o fim do ano 
	if(ano != anoInicio){
		//alert("ano fim " + ano + " ano inicio " + anoInicio);
		pDtfinalQuadrimestre = "31/12/" + anoInicio;
	}else{	
		pDtfinalQuadrimestre = "31" + "/" + mes + "/" + ano;	
		if(parseInt(mesDtFinal) == 4){
			//abril
			pDtfinalQuadrimestre = "30" + "/" + mes + "/" + ano;
		}
	}
	//alert(pDtfinalQuadrimestre);	
	var dias = getQtDias(pDtInicial, pDtfinalQuadrimestre);
	var vlprorata = parseFloat(pVlMensal/30);
	var vlcobertura = vlprorata*dias;

	var strvlDeEmpenho = getValorMoedaHTML(pVlEmpenho,2);
	var strvlcobertura = getValorMoedaHTML(vlcobertura,2);

	if(comMSG){
		exibirMensagem("Valor de empenho '"+strvlDeEmpenho+"' deve cobrir "+dias+" dias (pro rata), equivalente a '"+strvlcobertura+"' até o fim do QUADRIMESTRE '"+pDtfinalQuadrimestre+"'");
	} 

	var retorno = pVlEmpenho >= vlcobertura;
	//alert("empenho " + pVlEmpenho + "| cobertura " + vlcobertura);
	//alert(retorno);
	
	return [retorno, vlcobertura, numMesesAconsiderar];	
}

function isTermoComEmpenho(pNmCampoVlEmpenho){
	var campoVlEmpenho = getElementByIdValido(pNmCampoVlEmpenho);
	var temEmpenho = campoVlEmpenho != null && parseInt(campoVlEmpenho.value) > 0;
	return temEmpenho;
}

function isCoberturaNEContratualValida(pNmCampoVlEmpenho, pNmCampoVlMensal, pNmCampoDtInicio, pSemMsg = false){
	var retorno = true;
	var campoVlEmpenho = getElementByIdValido(pNmCampoVlEmpenho);
	var campoVlMensal = getElementByIdValido(pNmCampoVlMensal);
	var campoDtInicio = getElementByIdValido(pNmCampoDtInicio);
	var temEmpenho = isTermoComEmpenho(pNmCampoVlEmpenho);

	var data = null;
	var numMesesAconsiderar = null;
	
	if(temEmpenho){		
		if(campoDtInicio == null){
			data = getDataComoString(getDataHoje());
		}else{
			data = campoDtInicio.value;	 
		}
		
		//alert(numMesesAconsiderar);		
		var vlEmpenho = 0;			
		//vlEmpenho = parseFloat(campoVlEmpenho.value);
		vlEmpenho = getValorCampoMoedaComoNumeroValido(campoVlEmpenho);			
		temEmpenho = vlEmpenho > 0; 
			
		var vlMensal = 0;
		if(campoVlMensal != null){
			vlMensal = getValorCampoMoedaComoNumeroValido(campoVlMensal);
		}	

		var arrayret = isValorCoberturaNEValido(data, vlMensal, vlEmpenho);
		var isCoberturaValida = arrayret[0];
		var vl4drimestre =  arrayret[1];
		numMesesAconsiderar = arrayret[2];
			
		var vlDiferenca = vlEmpenho - vl4drimestre;
		retorno = vlEmpenho >= vl4drimestre;

		var strvlDeEmpenho = getValorMoedaHTML(vlEmpenho,2);
		var strvlEsperado = getValorMoedaHTML(vl4drimestre,2);
		var strvlDiferenca = getValorMoedaHTML(vlDiferenca,2);
	
		//alert(strvlDeEmpenho + " " + strvlEsperado);
		
		var texto = "O valor do(s) empenho(s) '"
				+strvlDeEmpenho+"' não é suficiente para o(s) "+numMesesAconsiderar+" mes(es) restante(s), referentes à liberação financeira QUADRIMESTRAL do estado ('"
				+strvlEsperado+"'). Deseja continuar com o défict de '"+strvlDiferenca+"'?";
			
			//alert(texto);
		if(!retorno && !pSemMsg){		
			retorno = confirm(texto);
		}		
	}
	
	return retorno;
}

async function isFormularioValido() {
	try{
		var campoRespUNCT = document.frm_principal.<?=voDemandaTramitacao::$nmAtrCdPessoaRespUNCT?>;
		// Verifica se ele é uma instância de RadioNodeList
		if (campoRespUNCT instanceof RadioNodeList) {
		    exibirMensagem("Erro recuperando id. do usuário responsável!");
		    return false;
		}

		var campoRevisor = getElementByIdValido('<?=voDemandaTramitacao::$nmAtrCdPessoaRespRevisor?>');
		
		var campoSetorDestino = document.frm_principal.<?=voDemandaTramitacao::$nmAtrCdSetorDestino?>;
		var campoTipoDemanda = document.frm_principal.<?=voDemandaTramitacao::$nmAtrTipo?>;		
		//verifica se tem algum contrato selecionado atraves do campo pessoa contratada preenchido
		var campoPessoaContrato = document.getElementsByName("<?=vopessoa::getID_REQ_ColecaoContrato()?>")[0];
		var setorDestino = campoSetorDestino.value;
		var campoEspecieContrato = document.getElementById("<?=vocontrato::$nmAtrCdEspecieContrato?>");
		var campoTpContrato = document.getElementById("<?=vocontrato::$nmAtrTipoContrato?>");

		//o camposituacao vem duplicado pq ele ta vindo tambem no detalhamento da demanda...RESOLVER ISSO DEPOIS
		var campoSituacao = getElementoHTMLMultiplos("<?=voDemanda::$nmAtrSituacao?>", 1);		
		var cdSituacao = null;
		if(campoSituacao!=null){
			cdSituacao = campoSituacao.value;
		}				

		var isSituacaoEmAssinatura = Number(cdSituacao) == <?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ASSINATURA?>;
		var isSituacaoEmAssinaturaSAFI = isSituacaoEmAssinatura && setorDestino == <?=dominioSetor::$CD_SETOR_SAFI?>;
		var isSituacaoARevisar = Number(cdSituacao) == <?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR?>;
		var isSituacaoAndamento = Number(cdSituacao) == <?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO?>;
		
		if( setorDestino != "" && !isCampoTextoValido(document.frm_principal.<?=voDemandaTramitacao::$nmAtrTexto?>, true))	
			return false;		

		var tpDemanda = campoTipoDemanda.value;
		var isTpDemandaGEAC = (<?=getColecaoComoDadoJS(dominioTipoDemanda::getColecaoDemandaGEAC())?>).indexOf(tpDemanda) != -1;		
		var isTpDemandaContrato = campoTipoDemanda.value == "<?=dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO?>";
		var isTpDemandaEdital = campoTipoDemanda.value == "<?=dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL?>";						
		
		if(isTpDemandaEdital){
			if(campoPessoaContrato != null){		
				exibirMensagem("Tipo da Demanda não permite inclusão de contrato");	
				return false;		
			}
		}

		var campoPrioridade = getElementByIdValido('<?=voDemandaTramitacao::$nmAtrPrioridade?>');
		var isPrioridadeAlta = campoPrioridade.value == "<?=dominioPrioridadeDemanda::$CD_PRIORI_ALTA?>";		
		if(campoTipoDemanda.value == "<?=dominioTipoDemanda::$CD_TIPO_DEMANDA_JUDICIAL?>" &&
				!isPrioridadeAlta){
				exibirMensagem("ALERTA: confirme se, de fato, a prioridade da demanda tipo '<?=dominioTipoDemanda::$DS_TIPO_DEMANDA_JUDICIAL?>' deve ser diferente 'ALTA'.");			
		}

		campoDataReferencia = document.frm_principal.<?=voDemandaTramitacao::$nmAtrDtReferencia?>;
		campoAno = document.frm_principal.<?=voDemandaTramitacao::$nmAtrAno?>;
		var isMater = campoEspecieContrato != null && campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?>";
		var isTA = campoEspecieContrato != null && campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO?>";
		
		<?=getColecaoComoVariavelJS(dominioTipoContrato::getColecaoConvenios(), "colecaoTpContratoConvenio")?>;
		var isConvenio = campoTpContrato != null && colecaoTpContratoConvenio.indexOf(campoTpContrato.value)!= -1;
		
		var isApostilamentoSelecionado = campoEspecieContrato != null && campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>";
		var isRERRA = campoEspecieContrato != null && campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RERRATIFICACAO?>";
		var isProrrog = isTpDemandaContratoPorChave('<?=dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO?>');	

		var campoDtAssinatura = getElementByIdValido('<?=vocontrato::$nmAtrDtAssinaturaContrato?>');
		var isTermoAssinado = campoDtAssinatura != null && isAtributoValido(campoDtAssinatura.value);			
		
		var isInclusao = "<?=$isInclusao?>"=="1";
		var isUsuarioATJA = "<?=$isUsuATJA?>"=="1";
		//obriga a selecao do tpDemandaContrato
		var temContratoSelecionado = !isCheckBoxConsultaSelecionado('<?=vodemanda::$ID_REQ_InTemContrato?>', true);

		if(isInclusao){
			if(!isMater && isUsuarioATJA){
				exibirMensagem("Usuário não tem permissão para numerar o termo, Utilize o contrato \"MATER\" para registrar a demanda.");			
				return false;			
			}
			
			if(temContratoSelecionado && campoTipoDemanda.value == "<?=dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO?>"){
				if(!isCheckBoxConsultaSelecionado('<?=$nmCampoTpDemandaContrato?>', true)){
					exibirMensagem('Demanda de Contrato exige preenchimento das informações complementares.');
					focarLabel("<?=dominio::getIdLabelCheck($nmCampoTpDemandaContrato)?>");			
					return false;		
				}
			}
		
			if(!isCampoDataValidoPorCampoAno(campoDataReferencia, campoAno)){
				exibirMensagem("Data deve pertencer ao ano selecionado.");	
				return false;		
			}
			
			if(isRERRA){				
				//if(confirm("A demanda se trata de um RERRA de contrato MATER ainda não PUBLICADO?")){					
				//if(meuConfirmPersonalizado("A demanda se trata de um RERRA de contrato MATER ainda não PUBLICADO?")){
				var resultconfirm = await meuConfirmPersonalizado("A demanda se trata de um RERRA de contrato MATER ainda não PUBLICADO?"); 
				//var resultconfirm = confirm("A demanda se trata de um RERRA de contrato MATER ainda não PUBLICADO?");
				if(resultconfirm){
					if(confirm("Deseja alterar o próprio MATER, sendo desnecessária a presente demanda, passível de arquivamento?")){
						return false;
					}	 
				}	 
			}
		}

		//validacao de prorrog por escopo
		var temFaseSelecionada = isCheckBoxSelecionado("<?=$nmCampoFaseHtml?>", true);
		var isValidarApostProrrog = !temFaseSelecionada || isApenasUmCheckBoxSelecionado("<?=$nmCampoFaseHtml?>", true, "<?=dominioFaseDemanda::$CD_TRIAGEM?>");
		//alert(isValidarApostProrrog);
		var campoRegramentoPL = getElementByIdValido("<?=voContratoInfo::$nmAtrCdRegramentoPL?>");
		var campoInEscopo = getElementByIdValido("<?=voContratoInfo::$nmAtrInEscopo?>");
		var isEscopo = campoInEscopo != null && campoInEscopo.value == "S";
		var isNLC = campoRegramentoPL != null && campoRegramentoPL.value == <?=dominioLeiRegramentoPL::$CD_LEI_14133?>;

		var nmCampoEmpenho = '<?=vocontrato::$nmAtrNumEmpenhoContrato?>';
		var isEmpenhoValido = isContratoEmpenhoValido(nmCampoEmpenho);
		var isSemImpactoFinanceiro = isConvenio || !isEmpenhoValido;
		var isDemandaAumentoDespesa = isDemandaReajuste = false;
		try{
			isDemandaReajuste = isTpdDemandaContratoReajuste();
			isDemandaAumentoDespesa = isTpdDemandaContratoAumentoDespesa();
		}catch(ex){
			;
		}

		//if(isValidarApostProrrog && isNLC && isProrrog && isTA && isEscopo){
		if(isValidarApostProrrog && isNLC && isProrrog && isEscopo){ 
			if(!isApostilamentoSelecionado){
    			var msgtemp = "A autoridade competente autorizou o uso do 'Aditivo' no lugar do 'Apostilamento' permitido para prorrogação na NLLC 14.133?";
    			var resultconfirm = await meuConfirmPersonalizado(msgtemp);
    			if(!resultconfirm){
    				return false;
    			}			
			}else if(isSituacaoEmAssinaturaSAFI && isSemImpactoFinanceiro){
    			var msgtemp = "Confirma assinatura do '<?=dominioSetor::$DS_SETOR_SUAD?>' no lugar do '<?=dominioSetor::$DS_SETOR_DILC?>' considerando não haver impacto financeiro?";
    			var resultconfirm = await meuConfirmPersonalizado(msgtemp);
    			if(!resultconfirm){
    				return false;
    			}			
			}			
		}
		
		if(isMater && !isDemandaReajuste){
			//document.getElementsByName("<?=voDocumento::getNmTabela()?>").item(0).value = chave;
			var colecaoARP = document.getElementsByName("<?=voARP::getNmTabela()?>");
			//alert(colecaoARP);
			var temARP = !isColecaoVazia(colecaoARP); 
			if(temARP){				
				var item = colecaoARP[0];
				//.item(0).value = chave;
				if(item.value == null || !isCampoDataValido(item, true, null, true)){
					var continuar = confirm("ARP relacionada ao contrato não foi publicada. Deseja continuar?");
					if(!continuar){
						return false;
					}
				}
			}						
		}
		
		var campoCdPessoaAPOIO = getElementByIdValido('<?=voDemanda::$nmAtrCdPessoaRespApoio?>');
		var campoCdSetorVinculoUSU = getElementByIdValido('<?=getIdComponenteHTMLPorChave(voDemanda::$nmAtrCdPessoaRespUNCT, voUsuarioInfo::$nmAtrCdSetorVinculo)?>');		
		var isVinculoRespGEAC = campoCdSetorVinculoUSU!= null && campoCdSetorVinculoUSU.value == <?=dominioSetor::$CD_SETOR_GEAC?>;
		//alert(campoCdSetorVinculoUSU);
		<?php
			$nmVarColecaoTpDemandaApoioOpcional = "nmVarColecaoTpDemandaApoioOpcional";
			echo getColecaoComoVariavelJS(dominioTipoDemanda::getColecaoTipoDemandaApoioOpcional(), $nmVarColecaoTpDemandaApoioOpcional);
		?>
		var isTpDemandaApoioOpcional = <?=$nmVarColecaoTpDemandaApoioOpcional?>.indexOf(tpDemanda) != -1;

		var isUsuLogadoGEAC = <?=getJSExpressaoBoolean(isUsuarioVinculoSetor(dominioSetor::$CD_SETOR_GEAC, $vousuariologado))?>;
		var isUsuLogadoIgualRespDemanda = <?=getJSExpressaoBoolean($vo->cdPessoaRespUNCT == $vousuariologado->id)?>;
		//so deixa tramitar saindo da UNCT se o responsavel UNCT tiver inserido 
		var selecionarApoioAutom = setorDestino == <?=dominioSetor::$CD_SETOR_GEAC?> && campoCdPessoaAPOIO.value == "" && !isTpDemandaApoioOpcional;
		
		var selecionarRespAutomGEAC = setorDestino == <?=dominioSetor::$CD_SETOR_GEAC?> && campoRespUNCT.value == "";		
		var selecionarRespAutomCPL = isTpDemandaEdital && setorDestino == <?=dominioSetor::$CD_SETOR_CPL?> && campoRespUNCT.value == "";
		var selecionarRespAutom = selecionarRespAutomGEAC || selecionarRespAutomCPL;

		selecionarApoioAutom &&= isUsuLogadoGEAC;
		selecionarRespAutomGEAC &&= isUsuLogadoGEAC;		
		selecionarRespAutomCPL &&= isUsuLogadoGEAC;
		selecionarRespAutom &&= isUsuLogadoGEAC;				

		<?php
		$nmVarColecaoSituacaoDemandaFechada = "nmVarColecaoSituacaoDemandaFechada";
		echo getColecaoComoVariavelJS(array_keys(dominioSituacaoDemanda::getColecaoEncerrada()), $nmVarColecaoSituacaoDemandaFechada);
		?>
		var selecionarAtores = <?=$nmVarColecaoSituacaoDemandaFechada?>.indexOf(cdSituacao) == -1;
		if(selecionarAtores){
			//alert(isUsuLogadoGEAC);
			try{
				//forma que encontrei pra verificar se a variavel $nmVarColecaoCaracUsuInfo em java script existe e eh diferente de nula
				var colecaoCaracUsuInfo = <?=$nmVarColecaoCaracUsuInfo?>;
			}catch(ex){
				var colecaoCaracUsuInfo = null;
			}

			var campoUsuInfoUNCTDesativado = getElementByIdValido('<?=getIdComponenteHTMLPorChave(voDemanda::$nmAtrCdPessoaRespUNCT, voUsuarioInfo::$nmAtrInDesativado)?>'); 	
			var isUsuInfoUNCTDesativado = campoUsuInfoUNCTDesativado != null && campoUsuInfoUNCTDesativado.value == "S"; 
			var cdRespUNCT = campoRespUNCT.value;
			var isUsuRespAnalista = cdRespUNCT != "" && colecaoCaracUsuInfo != null && colecaoCaracUsuInfo[cdRespUNCT].indexOf("<?=dominioUsuarioCaracteristicas::$CD_ASSESSOR_GEAC?>") != -1;			
			var isUsuRespForaDistribuicao = isUsuRespAnalista && colecaoCaracUsuInfo[cdRespUNCT].indexOf("<?=dominioUsuarioCaracteristicas::$CD_DISTRIBUICAO_DEMANDA?>") == -1;

			var isDemandaTpContratoUSUNAOPERMITIDO = (isTpDemandaGEAC && !isVinculoRespGEAC);
			var isUsuNaoDeveSerResponsavelDemanda = isDemandaTpContratoUSUNAOPERMITIDO || isUsuRespForaDistribuicao || isUsuInfoUNCTDesativado;			
			var isPermiteTrocaResponsavel = isUsuNaoDeveSerResponsavelDemanda || (isDemandaTpContratoUSUNAOPERMITIDO && !isTermoAssinado && (isMater || isProrrog || isPrioridadeAlta));

			var trocarResp = isPermiteTrocaResponsavel && isUsuLogadoGEAC && !isUsuLogadoIgualRespDemanda;
			
			if(selecionarRespAutom){		
				//var confirmacao = confirm("Deseja selecionar o responsável automaticamente?");
				var confirmacao = await meuConfirmPersonalizado("Deseja selecionar o responsável automaticamente?");
				if(confirmacao){				
					carregaDadosProximoResponsavel("<?=voDemanda::$nmAtrCdPessoaRespUNCT?>");						
					return false;
				}
			}else if(trocarResp){
				var campoNmResp = getElementByIdValido("<?=$idNomeusuResp?>");
				var nmresp = "do responsável";
				var msgDesejaAlterarResp = "ALTERÁ-LO";
				if(campoNmResp != null && isAtributoValido(campoNmResp.value)){
					nmresp = "de " + campoNmResp.value;
					msgDesejaAlterarResp = "ALTERAR o responsável da demanda";
				}
				var confirmacao = await meuConfirmPersonalizado("ATENÇÃO: considerando a prioridade da demanda e a situação atual "+nmresp+", deseja "+msgDesejaAlterarResp+"?");
				if(confirmacao){				
					carregaDadosProximoResponsavel("<?=voDemanda::$nmAtrCdPessoaRespUNCT?>");	
					if(campoUsuInfoUNCTDesativado != null){
						//zera a info do usuatual desativado, considerando que houve nova selecao
						campoUsuInfoUNCTDesativado.value = "";
					}											
					return false;
				}				
			}
	
			if(selecionarApoioAutom){		
				var confirmacao = confirm("Deseja selecionar o apoio automaticamente?");
				if(confirmacao){
					carregaDadosProximoResponsavel("<?=voDemanda::$nmAtrCdPessoaRespApoio?>");
					return false;
				}
			}
	
			if(isSituacaoARevisar && campoRevisor.value == ""){		
				var confirmacao = confirm("Deseja selecionar o revisor automaticamente?");
				if(confirmacao){				
					carregaDadosProximoResponsavel("<?=voDemanda::$nmAtrCdPessoaRespRevisor?>");
					return false;
				}
			}
		}

		//ATJ
		var campoRespATJ = getElementByIdValido('<?=voDemanda::$nmAtrCdPessoaRespATJA?>'); 
		var isSetorDestinoATJ = setorDestino == <?=dominioSetor::$CD_SETOR_ATJA?>;
		var selecionarATJAutom = isUsuarioATJA && isSetorDestinoATJ && campoRespATJ != null && !isAtributoValido(campoRespATJ.value);
		//var selecionarATJAutom = true;
		if(selecionarATJAutom){		
			var confirmacao = confirm("Deseja selecionar o responsável jurídico automaticamente?");
			if(confirmacao){				
				carregaDadosProximoResponsavel("<?=voDemanda::$nmAtrCdPessoaRespATJA?>");
				return false;
			}
		}

		var nmCampoIdDocumentos = "<?=$nmCampoInDocumentos?>";
		var isDocsCkSelecionado = isCheckBoxSelecionado(nmCampoIdDocumentos, true);
		if(!isTermoAssinado && !isDocsCkSelecionado && isUsuLogadoGEAC){
			exibirMensagem("Campo informação de 'Documentos' obrigatório!");
			//focarLabel('label_doc_ck');
			focarLabel("<?=dominio::getIdLabelCheck($nmCampoInDocumentos)?>");
			return false;
		}
		var temDocNESelecionado = isCheckBoxNameIdSelecionado(nmCampoIdDocumentos, "<?=dominioDocumentosDemanda::$CD_EMPENHO?>");
		var temDocsCkDDOSelecionado = isCheckBoxNameIdSelecionado(nmCampoIdDocumentos, "<?=dominioDocumentosDemanda::$CD_DDO?>");
		var temDocsCkTermoCienciaSelecionado = isCheckBoxNameIdSelecionado(nmCampoIdDocumentos, "<?=dominioDocumentosDemanda::$CD_TERMO_CIENCIA?>");
		
		if(isTpDemandaContrato && isUsuLogadoGEAC){
    		if(!isSemImpactoFinanceiro && !isTermoAssinado){
        		if(!temDocsCkDDOSelecionado 
        				&& !temDocNESelecionado
        				&& !confirm("Indicação da DDO precisa ser informada. Deseja continuar?")){
        			focarLabel('label_doc_ck');
        			return false;
        		}
    		}else{
        		//so pergunta qd o termo tiver assinado, p diminuir o tempo de exibicao do alerta
        		if(temContratoSelecionado
        	    		&& !temDocsCkTermoCienciaSelecionado
        				&& !confirm("Ausente informação de conferência do Termo de Ciência. Deseja continuar?")){
        			focarLabel('label_doc_ck');
        			return false;
        		}
        	}
		}

		//para enviar a SAFI, lembrar de manifestacao juridica
		//biblio.checkbox.js
		var temVistoCondicionado = isItemCheckBoxSelecionado("<?=$nmCampoFaseHtml?>", "<?=dominioFaseDemanda::$CD_VISTO_JURIDICO_CONDICIONADO?>");
		//var temVistoATJA = isItemCheckBoxSelecionado("<?=$nmCampoFaseHtml?>", "<?=dominioFaseDemanda::$CD_VISTO_JURIDICO?>");
		<?=getColecaoComoVariavelJS(dominioFaseDemanda::getColecaoFaseVistoJuridico(), "arrayFaseVisto")?>;
		var temVistoATJA = isPeloMenosUmItemCheckBoxSelecionado("<?=$nmCampoFaseHtml?>", arrayFaseVisto);		
		if(temVistoCondicionado && !confirm("Há visto condicionado, deseja continuar?")){
			return false;
		}
		
		var msgSemvistoATJA = "A demanda não possui visto jurídico.";		
		if(!temVistoATJA){		
			if(<?=getExpressaoBooleanJS(dominioSetor::$CD_SETOR_ATJA == $vo->cdSetorAtual, false, true)?> && setorDestino == "<?=dominioSetor::$CD_SETOR_SAFI?>"){		
				exibirMensagem(msgSemvistoATJA + " Para envio à autoridade competente, verifique a necessidade de manifestação da <?=dominioSetor::$DS_SETOR_ATJA?>.");
			}else{
				if(setorDestino == "<?=dominioSetor::$CD_SETOR_ATJA?>" && isConvenio){		
					exibirMensagem("Confirme o setor jurídico correto, tratando-se o termo de CONVÊNIO/afins.");
				}
			}
		}
	
		var isAlertaATJA = isSituacaoEmAssinaturaSAFI && !temVistoATJA;
		if(isAlertaATJA){
			retorno = confirm(msgSemvistoATJA + " Deseja continuar o envio para Assinatura?");
			if(!retorno){
				return false; 
			}		
		}

		var campoInFornecedor = getElementByIdValido("<?=voDemandaTramitacao::$ID_REQ_InPassouFornecedor?>");
		var inPassouFornecedor = campoInFornecedor != null;
		var isAlertaAssinaturaEmpresa = isSituacaoEmAssinaturaSAFI && !inPassouFornecedor;
		if(isAlertaAssinaturaEmpresa){
			var msgSemAssinaturaFornecedor = "A demanda não passou pelo fornecedor.";
			retorno = confirm(msgSemAssinaturaFornecedor + " Deseja continuar o envio para autoridade competente?");
			if(!retorno){
				return false; 
			}		
		}

		//biblio.demanda
		if(!isContinuarMesmoComLembrete('<?=vocontrato::$ID_REQ_InTemLembreteDemanda?>')){
			return false
		}

		var isRescisaoUnilateral = campoEspecieContrato != null && campoEspecieContrato.value == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_RESCISAO_UNILATERAL?>";
		if(isRescisaoUnilateral){
			var msgTemp = "<?=vomensageria::$MSG_PAAP_RESCISAO_UNILATERAL?>";
			retorno = confirm(msgTemp + " Deseja continuar?");
			if(!retorno){
				return false; 
			}			
		}

		var campoTextoDespacho = getElementByIdValido("<?=voDemandaTramitacao::$nmAtrTexto?>");
		var textoDespacho = campoTextoDespacho.value;
		var textoDespachoCAIXAALTA = textoDespacho.toUpperCase();
		if((textoDespachoCAIXAALTA.indexOf("REVISAO") != -1 || textoDespachoCAIXAALTA.indexOf("REVISÃO") != -1) && !isSituacaoARevisar){
			exibirMensagem("ATENÇÃO: o despacho contém a palavra 'revisão'. Verifique se é necessário alterar a situação da demanda para '<?=dominioSituacaoDemanda::$DS_SITUACAO_DEMANDA_A_REVISAR?>'!");
		}
				
		var colecaoSetor=<?=$varColecaoGlobalSetor?>; 
		var colecaoSetorDespacho = filtrarStringsContidas(colecaoSetor, textoDespacho);
		if(colecaoSetorDespacho != null){
			//tem setor indicado no despacho pra validar se o encaminhamento vai pro local correto
			var campoSetorDestino = getElementByIdValido("<?=voDemandaTramitacao::$nmAtrCdSetorDestino?>");
			var setorDestino = campoSetorDestino.value;
			//alert(colecaoSetorDespacho); 
			var setorEncontrado = colecaoSetorDespacho[colecaoSetorDespacho.length-1];
			var setorDestinoDS = colecaoSetor[setorDestino];
			//if(setorDestino != null &&  setorEncontrado != setorDestinoDS){
			if(setorDestino != null &&  colecaoSetorDespacho.indexOf(setorDestinoDS) == -1){				
				retorno = confirm("ATENÇÃO: o setor destino '" + setorDestinoDS + "' é DISTINTO daquele(s) encontrado(s) no despacho '" + colecaoSetorDespacho + "'! Deseja Continuar?");
				if(!retorno){
					return false; 
				}
			}
		}

		//encerra as msgs de orientacao apos selecao dos reponsaveis
		if(isInclusao){
			//o dado abaixo vem das msgs das demandas ainda em aberto que podem ser reaproveitadas
			//sao demandas levantadas pelo metodo getTextoHTMLInformacoesDemandasArray, que presumem termos nao assinados
			//entao a regra eh que esse atributo, quando existir, seja sempre vazio
			var campoDtAssinaturaMater = getElementByIdValido("<?=vocontrato::$ID_REQ_DTASSINATURA_MATER?>");				
			var isNovoTermoDeContratoNaoAssinado = campoDtAssinaturaMater != null && !isAtributoValido(campoDtAssinaturaMater.value); 
			if(isNovoTermoDeContratoNaoAssinado){
				var campoIdDemandaMater = getElementByIdValido("<?=voDemanda::$ID_REQ_IdDemanda?>");
				var iddemandaMater = campoIdDemandaMater.value;
				var resultconfirm = await meuConfirmPersonalizado("Para novas demandas de contrato MATER ainda não ASSINADO, recomenda-se utilizar a demanda MATER '"+iddemandaMater+"'. Deseja continuar?"); 
				if(!resultconfirm){						
						return false;	 
				}
			}
		
			if(isApostilamentoSelecionado){
				if(!isProrrog){
					var msg = "Para demandas de apostilamento, certifique-se que o mesmo já tenha pagamento autorizado. Caso contrário, a demanda deve ser criada como 'contrato MATER', para posterior numeração.";			
					msg += "\nATENÇÃO: lembrar de indicar se a demanda se trata de 'Reajuste'.";
					exibirMensagem(msg);
				}									
			}
		}
				
		var msgDespachoAProcurar = new Array("ao apoio", "ao analista");
		var pNmCampoTextoDespacho = "<?=voDemandaTramitacao::$nmAtrTexto?>";
		var pNmCampoInEnvioEmailAux = "<?=voDemanda::$ID_REQ_InEnvioEmailApoio?>";
		var pNmCampoCdPessoaDestino = "<?=voDemanda::$nmAtrCdPessoaRespApoio?>";
		if(!formataCampoEnvioEmailAuxiliar(msgDespachoAProcurar, pNmCampoTextoDespacho, pNmCampoInEnvioEmailAux, pNmCampoCdPessoaDestino)){
			return false;
		}
				
		if(!isSemImpactoFinanceiro && isSituacaoEmAssinatura && !isEmpenhoValido && (isMater || isDemandaAumentoDespesa)){
			exibirMensagem("Termo exige empenho prévio. Cadastre-o no sistema ou informe à gestão.");
			return false;
		}
			
		var nmCampoVlMensalContrato = '<?=vocontrato::$nmAtrVlMensalContrato?>';
		var nmCampoDtInicioVigencia = '<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>';
		 		
		var sugestaoAltSituacaoEmpenho = isTpDemandaContrato 
			&& !isConvenio
			&& !isApostilamentoSelecionado
			&& isSituacaoAndamento 
			&& !isEmpenhoValido
			&& temVistoATJA; 

		//alert(isTermoAssinado);
		var validaEmpenho = isEmpenhoValido && !isTermoAssinado && (isMater || isTA);		
				
		if(sugestaoAltSituacaoEmpenho){		
			var confirmacao = confirm("Contrato sem empenho registrado: se houver repercussão financeira, deseja alterar a situação para <?=dominioSituacaoDemanda::$DS_SITUACAO_AGUARDANDO_EMPENHO?>?");
			if(confirmacao){				
				campoSituacao.value = <?=dominioSituacaoDemanda::$CD_SITUACAO_AGUARDANDO_EMPENHO?>;
				return false;
			}
		}else if(validaEmpenho){
			var isVlEmpenhoValido = isCoberturaNEContratualValida(nmCampoEmpenho, nmCampoVlMensalContrato, nmCampoDtInicioVigencia);
			if(!isVlEmpenhoValido){
				return false;
			}
		}		

		var confirmaInclusaoDocAut = campoTextoDespacho.value.indexOf("<?=voDemandaTramDoc::$TX_DESPACHO_ID_INCLUSAOAUT_DOC?>") != -1;
		var campoDocExpresso = getElementByIdValido('<?=$idInfoDocAutomatico?>');
		var temDocExpresso = campoDocExpresso!=null && isAtributoValido(campoDocExpresso.value);		
		if(confirmaInclusaoDocAut){		
			var confirmacaoDoc = confirm("Confirma inclusão de documento EXTRA automático?");
			if(!confirmacaoDoc){				
				return false;
			}
		}		

		var campoDemandasAConsolidar = getElementByIdValido('<?=voDemandaTramitacao::$ID_REQ_InDemandasAConsolidar?>');		
		if(campoDemandasAConsolidar != null && campoDemandasAConsolidar.value == "S"){
			exibirMensagem("Considerando haver demandas não concluídas para o mesmo contrato, verifique a possibilidade de unificá-las no mesmo termo!");
		}

		if(!confirmarEnvioDocAutomaticoSEI()){
			return false;
		}

		var nmcampoSEI = "<?=voDemandaTramitacao::$nmAtrProtocolo?>";
		var campoSEI = getElementByIdValido(nmcampoSEI);
		var isSeiVazio = !isAtributoValido(campoSEI.value);		
		if(isSeiVazio && isInclusao){		
			var resultSEI = await meuConfirmPersonalizado("Confirma operação sem informar SEI?");
			if(!resultSEI){
				campoSEI.focus();				
				return false;
			}
		}	

		/** INDICACAO DAS UNIDADES DE ENVIO SEI*/
		var campoUnidadeSeiEnvio = getElementByIdValido("<?=voDemandaTramitacao::$nmAtrIdUnidadeSEIEnvio?>");
		var temEnvioSEI = campoUnidadeSeiEnvio != null && isAtributoValido(campoUnidadeSeiEnvio.value); 
		var colecaoUnidades = null;
		try{
			colecaoUnidades = <?=$nmVarJSColecaoUnidadesSEI?>;
		}catch(ex){
			;
		}
		
		var mensagemSEI = null;
		if(temEnvioSEI){
			//valida o SEI informado por questao de seguranca
			if(!isCampoTextoValido(campoSEI, true)){
				return false;
			}
				
			var unidades = campoUnidadeSeiEnvio.value;
			var arrayIdsUnidades = unidades.split("<?=voDemandaTramitacao::$CD_CAMPO_SEPARADOR_UNIDADES_SEI?>");
			var tamunidades = arrayIdsUnidades.length; 
			//alert(tamunidades);
			if(tamunidades>0){
				var descricaounidades = "Erro ao recuperar unidades SEI!";
				if(colecaoUnidades != null){
					descricaounidades = "";
					for(var indiceunid=0; indiceunid<tamunidades;indiceunid++){
						var unidadeds = colecaoUnidades[arrayIdsUnidades[indiceunid]];
						if(isAtributoValido(unidadeds)){
							descricaounidades += "<br>" + unidadeds;
						}
					}						
				}

				// INCLUSAO EM BLOCO ASSINATURA 
				var temDocSelecionado = isPeloMenosUMDocumentoSelecionado();
				//alert(temDocSelecionado);
				var nmCampoCheckBoxSEI = '<?=$nmCampoCaracteristicasDemTramHtml?>';
				var isCheckEnvioBloco = isItemCheckBoxSelecionado(nmCampoCheckBoxSEI, <?=dominioCaracteristicasDemandaTram::$CD_INCLUIR_BLOCO?>);
				var msgbloco = "";
				if(isCheckEnvioBloco){
					if(!temDocSelecionado){
						exibirMensagem("Não há documento selecionado para envio em bloco.");
						return false;
					}
					msgbloco = "<br>Inclusão de documento em bloco de assinatura SELECIONADA!";					
				}else if(temDocSelecionado){
					msgbloco = "<br>Inclusão de documento em bloco de assinatura <b>NÃO</b> selecionada!";
    				var confirmacao = confirm("Deseja continuar sem incluir o doc.SEI em bloco?");
    				if(!confirmacao){				
    					return false;
    				}
				}

				mensagemSEI = "Confirma envio do SEI para as unidades selecionadas?" + descricaounidades;
				mensagemSEI += "<br><br>Esta operação implicará em mudanças diretas no sistema externo SEI!" + msgbloco;
				var resultconfirm = await meuConfirmPersonalizado(mensagemSEI); 
				if(!resultconfirm){
					return false;
				}				
			} 
		}
				
	}catch(exfim){
		//exibirMensagem (exfim.error);
		tratarExcecao(exfim);
		//throw exfim;
		exibirMensagem("Erro ao confirmar: " + "<?=voMensageria::$MSG_INFORMAR_SUPORTE?>");
		return false;
	}
			
	return true;
}

function isPeloMenosUMDocumentoSelecionado(){
	var campoDocExpresso = getElementByIdValido('<?=$idInfoDocAutomatico?>');			
	var campoDoc = getElementByIdValido('<?=voDocumento::getNmTabela()?>');
	return isDocumentoSelecionado(campoDocExpresso) || isDocumentoSelecionado(campoDoc);
}

function isDocumentoSelecionado(campoDoc){
	var temDoc = campoDoc!=null && isAtributoValido(campoDoc.value);
	return temDoc;
}

function isDocExpressoSelecionado(campoDocExpresso = null){
	if(campoDocExpresso == null){
		campoDocExpresso = getElementByIdValido('<?=$idInfoDocAutomatico?>');		
	}	
	return isDocumentoSelecionado(campoDocExpresso);
}

function confirmarEnvioDocAutomaticoSEI(){	
	var campoDocExpresso = getElementByIdValido('<?=$idInfoDocAutomatico?>');
	var temDocExpresso = campoDocExpresso!=null && isAtributoValido(campoDocExpresso.value);		

	var nmCampoCheckBoxSEI = '<?=$nmCampoCaracteristicasDemTramHtml?>';	
	var isCheckEnvioSEIDemanda = isItemCheckBoxSelecionado(nmCampoCheckBoxSEI, <?=dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI?>);
	var isCheckEnvioSEIRegistro = isItemCheckBoxSelecionado(nmCampoCheckBoxSEI, <?=dominioCaracteristicasDemandaTram::$CD_ENVIAR_DOC_SEI_REGISTRO?>);
	//var isCheckEnvioSEIMarcado = isCheckBoxConsultaSelecionado(nmCampoCheckBoxSEI, true);
	var isCheckEnvioSEIMarcado = isCheckEnvioSEIDemanda || isCheckEnvioSEIRegistro;
	
	var campoDocComum = getElementByIdValido('<?=voDocumento::getNmTabela()?>');		
	var temDocComum = campoDocComum != null && isAtributoValido(campoDocComum.value);
	var permiteEnvioSEI = false; 
	var exibirOrientacaoUpload = false;
	var temDocAincluir = (temDocExpresso || temDocComum) && isCheckEnvioSEIMarcado;
	var temMaisDeumDocAEnviarSEI = isCheckEnvioSEIMarcado && temDocExpresso && temDocComum;

	if(temMaisDeumDocAEnviarSEI){
		exibirMensagem("Para envio ao SEI, permite-se a seleção de apenas 1(um) documento.");
		return false;
	}

	if(temDocComum && !isCheckEnvioSEIMarcado){
		var confirmacao = confirm("Deseja continuar sem enviar o documento selecionado ao SEI?");
		if(!confirmacao){				
			return false;
		}	
	}

 	var chavedoc = campoDocComum.value;
	if(temDocAincluir){
		if(temDocExpresso){
			chavedoc = campoDocExpresso.value;
			var arraytemp = chavedoc.split(",");
			chavedoc = arraytemp[0];  
		}
		var campoSEI = getElementByIdValido('<?=voDemandaTramitacao::$nmAtrProtocolo?>');
		//so valida o SEI pra o envio ao SEI da demanda
		if(isCheckEnvioSEIDemanda && !isCampoTextoValido(campoSEI, true)){
			return false;
		}
			
		confirmacao = confirm("Confirma 'upload' automático do arquivo '"+chavedoc+"' para o SEI indicado?");
		if(!confirmacao){				
			return false;
		}
	}else if(isCheckEnvioSEIMarcado){
		exibirOrientacaoUpload = true;
	}

	if(exibirOrientacaoUpload){
		exibirMensagem("Para envio de documento ao SEI, é necessário selecionar algum documento. Desmarque o campo de 'upload', refazendo a operação.");
		return false;
	}

	return true;
}

function formatarSituacaoEncaminhar(pCampoSituacao){	
	//alert(pCampoSituacao.type);
	if(pCampoSituacao != null && pCampoSituacao.value == "<?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA?>"){
		//exibirMensagem("Situação não permitida. Alterando para '<?=dominioSituacaoDemanda::$DS_SITUACAO_DEMANDA_EM_ANDAMENTO?>'.");
		pCampoSituacao.value = "<?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO?>";		
	}
}

function cancelar() {
	//history.back();
	//location.href="index.php?consultar=S";	
	location.href="<?=getLinkRetornoConsulta()?>";
}

async function confirmar(event) {
	event.preventDefault();
	
	var resultado = await isFormularioValido();
	if(resultado && confirm("Confirmar Alteracoes?")){
		document.frm_principal.submit();
		return true;
	}   
	return false; 
}

function validaFormulario() {
	pColecaoNmObjetosFormEdital = ['<?=voProcLicitatorio::$nmAtrCd;?>', '<?=voProcLicitatorio::$nmAtrAno;?>', '<?=voProcLicitatorio::$nmAtrCdModalidade;?>', '<?=voProcLicitatorio::$nmAtrCdCPL;?>'];
	formataFormPorTpDemanda('<?=voDemanda::$nmAtrTipo?>', <?=dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL?>, pColecaoNmObjetosFormEdital);
	
	pColecaoNmObjetosFormSolicCompra = ['<?=voSolicCompra::$nmAtrCd;?>', '<?=voSolicCompra::$nmAtrAno;?>'];
	formataFormPorTpDemanda('<?=voDemanda::$nmAtrTipo?>', <?=dominioTipoDemanda::$CD_TIPO_DEMANDA_SOLIC_COMPRA?>, pColecaoNmObjetosFormSolicCompra);
	
	formataFormTpDemandaContrato();
}

function transferirDadosCompra(ano, cd){	
	document.getElementById("<?=voSolicCompra::$nmAtrAno?>").value = ano;
	document.getElementById("<?=voSolicCompra::$nmAtrCd?>").value = cd;
}

function transferirDadosDocumento(sq, cdSetor, ano, tpDoc, cdDocSEI){
	var chave = ano
	+ CD_CAMPO_SEPARADOR +  cdSetor
	+ CD_CAMPO_SEPARADOR +  tpDoc
	+ CD_CAMPO_SEPARADOR +  sq
	+ CD_CAMPO_SEPARADOR +  cdDocSEI;

	//alert(temlinkSEI);

	var colecaoSetor=<?=$varColecaoGlobalSetor?>;
	
	document.getElementsByName("<?=voDocumento::getNmTabela()?>").item(0).value = chave;
	document.getElementsByName("<?=voDocumento::$nmAtrSq?>").item(0).value = formatarCodigoDocumento(sq, cdSetor, ano, tpDoc, colecaoSetor);
}

function avisoReajuste(){
	try{
		var campoEspecie = document.getElementById("<?=vocontrato::$nmAtrCdEspecieContrato?>");
		var cdEspecie = campoEspecie.value;
		var isApostilamento = cdEspecie == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>"; 
		//alert(isApostilamento);
		if(isApostilamento && isTpdDemandaContratoReajuste()){
			var msg = "A numeração do apostilamento deve se dar, via de regra, pela DILC ou UNCT.";
			msg += "\nSe o reajuste está pendente de autorização da autoridade competente, utilize o contrato MATER para cadastro da demanda.";
			msg += "\nCaso contrário, apenas use a numeração indicada pelo sistema se tiver certeza.";
			exibirMensagem(msg);
		}
	}catch(ex){
		;
	}	
}

function isTpDemandaContratoPorChave(tpdemandacontrato){
	var nmCampoCheckTpDemandaContrato = '<?=$nmCampoTpDemandaContratoSimples?>';
	//console.log(nmCampoCheckTpDemandaContrato);
	var campo = getElementByIdValido(nmCampoCheckTpDemandaContrato);		
	//alert(arrayCheckSelecionado);		
	var retorno = campo != null && campo.value.indexOf(tpdemandacontrato) != -1;
	return retorno;
}

function isTpdDemandaContratoAumentoDespesa(){
	var nmCampoCheckTpDemandaContrato = '<?=$nmCampoTpDemandaContrato?>';
	var arrayCheckSelecionado = retornarValoresCheckBoxesSelecionadosComoArray(nmCampoCheckTpDemandaContrato);		
	var tpAumentoDespesa = '<?=dominioTipoDemandaContrato::$CD_TIPO_ACRESCIMO?>';
	var retorno = arrayCheckSelecionado.indexOf(tpAumentoDespesa) != -1; 
	//alert(toString(arrayCheckSelecionado) + " " + retorno);
	//alert(retorno);
	return retorno;
}

function isTpdDemandaContratoReajuste(){
	var nmCampoCheckTpDemandaContrato = '<?=$nmCampoTpDemandaContrato?>';
	//console.log(nmCampoCheckTpDemandaContrato);
	var arrayCheckSelecionado = retornarValoresCheckBoxesSelecionadosComoArray(nmCampoCheckTpDemandaContrato);
	//alert(arrayCheckSelecionado);		
	var tpReajuste = '<?=dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE?>';
	return isReajusteSelecionado = arrayCheckSelecionado.indexOf(tpReajuste) != -1;
}

function formataFormTpDemandaContrato(){
	<?php
	$dominioTipoDemanda = new dominioTipoDemanda(dominioTipoDemanda::getColecaoTipoDemandaContratoGenero());
	echo $dominioTipoDemanda->getArrayHTMLChaves("colecaoTpDemandaContrato");	
	?>		

	var nmCampoCheckTpDemandaContrato = '<?=$nmCampoTpDemandaContrato?>';
	//console.log(nmCampoCheckTpDemandaContrato);
	var arrayCheckSelecionado = retornarValoresCheckBoxesSelecionadosComoArray(nmCampoCheckTpDemandaContrato);
	//alert(arrayCheckSelecionado);		
	var tpReajuste = '<?=dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE?>';
	var isReajusteSelecionado = arrayCheckSelecionado.indexOf(tpReajuste) != -1;

	//alert(1);
	formataFormTpDemandaReajusteContrato("<?=voDemanda::$nmAtrTipo?>", 
			"<?=voDemanda::$ID_REQ_DIV_REAJUSTE_MONTANTE_A?>", 
			colecaoTpDemandaContrato, 
			"<?=voDemanda::$nmAtrInTpDemandaReajusteComMontanteA?>",
			isReajusteSelecionado, 
			false);
	formataFormTpDemanda('<?=voDemanda::$nmAtrTipo?>', nmCampoCheckTpDemandaContrato);
}

function verificaSEIExistente(pNmCampoDiv, pIDCampo){
	//alert(inDiasUteis);
	var SEI = "";
	if(pIDCampo != null){
		SEI = document.getElementById(pIDCampo).value;
	}	
	//alert(SEI);	
	if(SEI != "" && SEI.length > 5){
		chave = SEI;				
		link = "campoDadosSEIExistente.php";
		//biblio ajax
		getDadosPorChaveGenerica(chave, link, pNmCampoDiv);
	}else{
		//limpa o campodiv da contratada
		limpaCampoDiv(pNmCampoDiv);		
	}	
}

function carregaProximoPL(){
	var pNmCampoAno =  "<?=voProcLicitatorio::$nmAtrAno?>";
	var pNmCampoCdModalidade =  "<?=voProcLicitatorio::$nmAtrCdModalidade?>";
	var pNmCampoCd =  "<?=voProcLicitatorio::$nmAtrCd?>";
	var pNmCampoDiv = "<?=voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL?>";
	carregaCdProximoPL(pNmCampoAno, pNmCampoCdModalidade, pNmCampoCd, pNmCampoDiv);
}

function transferirDadosDocAutomatico(link, docSEI, ano, setor, tpdoc){
	var conector = "<?=voDemandaTramDoc::$CD_SEPARADOR_INCLUSAOAUT_DOC?>";
	
	var campoDespacho = document.getElementById("<?=voDemandaTramitacao::$nmAtrTexto?>");
	var campoInfoDocAutomatico = getElementByIdValido("<?=$idInfoDocAutomatico?>");
	
	var despachotextoDocAut = "<?=voDemandaTramDoc::$TX_DESPACHO_ID_INCLUSAOAUT_DOC?>";
	var textoDocAut = "<?=voDemandaTramDoc::$TX_DESPACHO_ID_INCLUSAOAUT_DOC?>";

	if(campoDespacho.value.indexOf(textoDocAut) != -1){
		exibirMensagem("Documento expresso já incluído.");
		return false;
	}

	despachotextoDocAut += "SEI " + docSEI;
	
	textoDocAut += docSEI;
	textoDocAut += conector + ano;
	textoDocAut += conector + setor;
	textoDocAut += conector + tpdoc;

	var pulolinha = "\n";
	if(!isAtributoValido(campoDespacho.value)){
		pulolinha = "";
	}

	campoDespacho.value += pulolinha + despachotextoDocAut;
	campoInfoDocAutomatico.value = textoDocAut;
	//alert(campoInfoDocAutomatico.value);
}

function iniciar(){	
	formataFormTpDemandaContrato();
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM id="frm_principal" name="frm_principal"  method="post" action="<?=getFuncaoFormSubmit()?>>" onSubmit="return confirmar(event);">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
<?php 
echo getInputHidden(voDemanda::$nmAtrInLegado, voDemanda::$nmAtrInLegado, "N");
echo getInputHidden(constantes::$ID_REQ_DT_HOJE, constantes::$ID_REQ_DT_HOJE, getDataHoje());
echo getInputHidden(voDemanda::$ID_PAGINA_ENCAMINHAR_NOVO, voDemanda::$ID_PAGINA_ENCAMINHAR_NOVO, voDemanda::$ID_PAGINA_ENCAMINHAR_NOVO);
echo getInputHidden(voUsuarioInfo::$nmAtrCdSetorVinculo, voUsuarioInfo::$nmAtrCdSetorVinculo, getCdUsuarioVinculoSetor($vousuariologado));
echo getInputHidden(voDemanda::$ID_REQ_InEnvioEmailApoio, voDemanda::$ID_REQ_InEnvioEmailApoio);
//informacao de que nesta pagina se deve exibir a informacao de demandas a consolidar
echo getInputHidden(voDemanda::$ID_REQ_InExibirDemandasAConsolidar, voDemanda::$ID_REQ_InExibirDemandasAConsolidar, "S");
?>
 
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
	        <?php	         
	        $comboTipo = new select(dominioTipoDemanda::getColecaoTipoDemanda(false));
	        $comboSetor = new select(dominioSetor::getColecao());
	        $comboSituacao = new select(dominioSituacaoDemanda::getColecao());
	        $comboPrioridade = new select(dominioPrioridadeDemanda::getColecao());
	        $selectExercicio = selectExercicio::getSelectColecaoAnoInicio();
	        
	        $votram->dtReferencia = getDataHoje();
	        
	        $complementoHTML = "";
	        
	        if(!$isInclusao){
	        	//ALTERACAO
	        	$complementoHTML = " required ";	        	
	        	$complementoHTMLSetorDestino .=  $complementoHTML;
	        	$readonlyChaves = " readonly ";
	        	
	        	getDemandaDetalhamento($registrodemanda);
	        ?>	        	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Setor Responsável:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php echo $comboSetor->getHtmlCombo("","", $vo->cdSetor, true, "camporeadonly", false, " disabled ");?>
	            <TH class="campoformulario" nowrap width="1%">Prioridade:</TH>
	            <TD class="campoformulario" >
	            <?php 
	            //o setor destino da ultima tramitacao sera o origem da nova
	            //echo $comboPrioridade->getHtmlCombo(voDemanda::$nmAtrPrioridade,voDemanda::$nmAtrPrioridade, $vo->prioridade, true, "camporeadonly", false, " onChange='formataPrioridade();' disabled ");
	            echo $comboPrioridade->getHtmlCombo(voDemanda::$nmAtrPrioridade,voDemanda::$nmAtrPrioridade, $vo->prioridade, true, "campoobrigatorio", false, " required onChange='formataPrioridade();' ");
	            $comboSimNao = new select(dominioSimNao::getColecao());
	            if(isUsuarioChefia()){
		            echo " | " . getTextoHTMLTagMouseOver(getTextoHTMLDestacado("Monitorar?"), voDemanda::$MSG_IN_MONITORAR) . ": ";
		            echo $comboSimNao->getHtmlCombo(voDemanda::$nmAtrInMonitorar,voDemanda::$nmAtrInMonitorar, $vo->inMonitorar, true, "camponaoobrigatorio", false, "");
		            echo getInputHiddenACompararBanco(voDemanda::$nmAtrInMonitorar, voDemanda::$nmAtrInMonitorar, $vo->inMonitorar);
	            }
	            ?>
	            	            
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Situação:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php 
	            //echo $comboSituacao->getHtmlCombo("","", $vo->situacao, true, "camporeadonly", false, " disabled ");
	            echo $comboSituacao->getHtmlCombo(voDemandaTramitacao::$nmAtrSituacao,voDemandaTramitacao::$nmAtrSituacao, $vo->situacao, true, "campoobrigatorio"
					, false, " onChange='formatarSituacaoEncaminhar(this)' required ");
	             ?>
	            </TD>            		        
	            <TH class="campoformulario" width="1%">Data.Demanda:</TH>
	            <TD class="campoformulario">	            	            	            
	            <INPUT type="text" value="<?=getData($vo->dtReferencia);?>"  class="camporeadonly" size="12" readonly>
            	</TD>
            </TR>
            <?php
            $isTpDemandaComFase = dominioFaseDemanda::isTpDemandaComFase($vo->tipo);
            if($isTpDemandaComFase){
            ?>
			<TR>
	            <TH class="campoformulario" width="1%">Fase:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	
	            //formatarSituacaoDemanda esta em bibli.demanda...js
	            //formatarSituacaoDemanda(pIdCampoSituacao, pIdCampoCheckBoxRevisado, pCampoCheckBoxRevisadoOpcional)
	            $jsMudarSituacao = "formatarSituacaoDemanda('".voDemanda::$nmAtrSituacao."','".dominioFaseDemanda::$CD_REVISAO_UNCT."', this);";
	            //$vo = new voDemanda();
	            $arrayFaseCheck = array($nmCampoFaseHtml, $vo->fase, $vo->tipo, 1, false, "$jsMudarSituacao", false, " required ");	             
	            //$arrayFaseCheck[11] = true;
	            echo dominioFaseDemanda::getHtmlChecksBoxArray($arrayFaseCheck);	            
	            //serve para comparar, ao enviar ao banco, se a fase foi alterada no encaminhamento, autorizando a alteracao do vodemanda
	            echo getInputHidden(voDemandaTramitacao::$nmAtrFaseRegistroBanco, voDemandaTramitacao::$nmAtrFaseRegistroBanco, $vo->fase);
	             ?>
	            </TD>	            
	        </TR>
	        <?php
            	}
	        }else{
	        	//INCLUSAO
	        	$comboTipoEditado = new select(dominioTipoDemanda::getColecaoTipoDemanda(false));
	        	//$comboTipoEditado = new select(dominioTipoDemanda::getColecaoComElementosARemover(dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO));
	        	//var_dump($comboTipoEditado->colecao);
			  ?>			            
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Demanda:</TH>
	            <TD class="campoformulario" colspan=3>	            
	            <?php	             
	            echo "Ano: " . $selectExercicio->getHtmlCombo(voDemanda::$nmAtrAno,voDemanda::$nmAtrAno, anoDefault, true, "campoobrigatorio", false, " required ");
	            echo "Tipo: " . $comboTipoEditado->getHtmlCombo(voDemanda::$nmAtrTipo,voDemanda::$nmAtrTipo, "", true, "campoobrigatorio", false, " required onChange='validaFormulario();'");
	            ?>	            			  
	        </TR>
	        <?php	        
	        require_once (caminho_funcoes . voSolicCompra::getNmTabela() . "/biblioteca_htmlSolicCompra.php");
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">
	            <?php 
	            echo voSolicCompra::getNomeObjetoJSP();
	            echo getTextoHTMLTagMouseOver("", "Numeração exclusiva do " . constantes::$nomeSistema);	             
	            ?>:
	            </TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            getCampoDadosSolicCompra();
	            ?>
	            </TD>
	        </TR>	        
	        <?php	        
	        require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Proc.Licitatório
	            <?php 
	            echo getTextoHTMLTagMouseOver("", "Numeração da modalidade somente é exigida na inclusão do registro na função ".voProcLicitatorio::getTituloJSP().".");
	            ?>	            
	            :</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            //getCampoDadosProcLicitatorio($voProcLicitatorio);
	            $jsPL = " onChange='carregaProximoPL();' ";	            
	            $arrayParamPL = array($voProcLicitatorio, null, $jsPL, true, voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL);
	            getCampoDadosProcLicitatorioArray($arrayParamPL);
	            ?>
	            </TD>
	        </TR>	        
	        <?php	        
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
				<TD class="campoformulario" colspan=3><?php
				//echo getCampoDadosContratoMultiplos();
				//echo getCampoDadosContratoSimples(constantes::$CD_CLASS_CAMPO_OBRIGATORIO, "", false);
				echo getContratoEntradaDeDadosVOSimples(null, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, true, true, false, true);
				?>
	            <SCRIPT language="JavaScript" type="text/javascript">
	            	 //segue com o numero 1 ao fim do id porque o contrato eh definido por indices
	            	 //para entender, basta olhar o metodo acima getCampoDadosContratoMultiplos
	            	colecaoIDCamposRequired = ["<?=vocontrato::$nmAtrTipoContrato?>",
		            	"<?=vocontrato::$nmAtrCdContrato?>",
		            	"<?=vocontrato::$nmAtrAnoContrato?>",
		            	"<?=vocontrato::$nmAtrCdEspecieContrato?>",
		            	"<?=vocontrato::$nmAtrSqEspecieContrato?>",
		            	];
	            </SCRIPT>
                    <div id="<?=voDemanda::$ID_REQ_DIV_REAJUSTE_MONTANTE_A?>"> <b>Informações complementares</b>
		                <?php		                
		                $arrayTipoDemandaContrato = array($nmCampoTpDemandaContrato, "", dominioTipoDemandaContrato::getColecao(), 2, true, "formataFormTpDemandaContrato();avisoReajuste();");
		                $arrayTipoDemandaContrato[18] = dominioTipoDemandaContrato::getColecaoCores();
		                echo dominioTipoDemandaContrato::getHtmlChecksBoxArray($arrayTipoDemandaContrato);		                			            
			            		                
			            //REMOVER: criado um tipo hidden para deixar em branco, para evitar erros de validacao
			            //MARRETA: NO FUTURO, REMOVER ESSE ATRIBUTO POSTO QUE FOI TRANSFERIDO AO CADASTRO DE EVENTOS DO CONTRATO
		                //$comboTpReajuste = new select(dominioTipoReajuste::getColecao());
		                //echo "Reajuste: " . $comboTpReajuste->getHtmlComObrigatorio(voDemanda::$nmAtrInTpDemandaReajusteComMontanteA,voDemanda::$nmAtrInTpDemandaReajusteComMontanteA, "", false,false);
		                
			            echo getInputHidden(voDemanda::$nmAtrInTpDemandaReajusteComMontanteA, voDemanda::$nmAtrInTpDemandaReajusteComMontanteA);
			            ?>
                    </div>	            
	            <INPUT type="checkbox" id="<?=vodemanda::$ID_REQ_InTemContrato?>" name="<?=vodemanda::$ID_REQ_InTemContrato?>" onClick="validaFormRequiredCheckBox(this, colecaoIDCamposRequired);"> *Não tem contrato.
	            </TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Setor Origem:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php 
	            //o setor destino da ultima tramitacao sera o origem da nova
	            echo $comboSetor->getHtmlCombo(voDemanda::$nmAtrCdSetor,voDemanda::$nmAtrCdSetor, "", true, "campoobrigatorio", false, " required ");?>
				</TD>
	            <TH class="campoformulario" nowrap width="1%">Prioridade:</TH>
	            <TD class="campoformulario">
	            <?php 
	            //o setor destino da ultima tramitacao sera o origem da nova
	            echo $comboPrioridade->getHtmlCombo(voDemanda::$nmAtrPrioridade,voDemanda::$nmAtrPrioridade, $vo->prioridade, true, "campoobrigatorio", false, " required onChange='formataPrioridade();' ");?>
				</TD>				
	        </TR>	 
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Título:</TH>
	            <TD class="campoformulario" colspan=3>				
	            <INPUT type="text" id="<?=voDemanda::$nmAtrTexto?>" name="<?=voDemanda::$nmAtrTexto?>" value=""  class="campoobrigatorio" size="80" required>	            	                        	                        
	        </TR>
	        <?php 
	       }	        
	       ?>
	       <TR>
	            <TH class="campoformulario" width="1%">
	            <?=getCampoHTMLLabel("label_doc_ck", "Documentos.CK:")?>
	            </TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	
	            $arrayDocsCheck = array($nmCampoInDocumentos, $vo->inDocumentos);	
	            $arrayDocsCheck[4] = true;
	            $arrayDocsCheck[6] = true;         
	            $arrayDocsCheck[12] = true;
	            //serve para comparar, ao enviar ao banco, se a fase foi alterada no encaminhamento, autorizando a alteracao do vodemanda
	            //$arrayDocsCheck[15] = true;
	            echo dominioDocumentosDemanda::getHtmlChecksBoxArray($arrayDocsCheck);	            
	             ?>
	            </TD>	            
	       </TR>	       
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Atores:
	            </TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $classRespATJA = $classResp = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
	            $jsRespATJA = $jsResp = " required ";	            	            
	            	         	
	            $arrayParamUsuario = array(
	            		$idCdUsuarioResp,
	            		$idCdUsuarioResp,
	            		$vo->cdPessoaRespUNCT,
	            		true,
	            		false,
	            		$classResp,
	            		false,
	            		$jsResp,
	            		$idNomeusuResp,
	            		"setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespUNCT."', '$idcampoSeletorResp');",
	            		array(true, $idCdUsuarioResp, $idcampoSeletorResp, $idCdUsuarioRespRevisor, $idNomeusuRespRevisor)
	            );             	             
	            	            
	            $arraySetor = getSetorArrayUsuario();
	            $arrayParamUsuario[15] = $nmVarColecaoCaracUsuInfo;	            
	             
	            $htmlresp = getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor) . "&nbsp";	            
	            
	            $arrayParamUsuario[15] = null;
	            //agora pro revisor
	            $arrayParamUsuario[0] = $idCdUsuarioRespRevisor;
	            $arrayParamUsuario[1] = $idCdUsuarioRespRevisor;
	            $arrayParamUsuario[2] = $vo->cdPessoaRespRevisor;
	            $arrayParamUsuario[8] = $idNomeusuRespRevisor;
	            $arrayParamUsuario[9] = "setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespRevisor."','$idcampoSeletorResp');";
	            $arrayParamUsuario[10] = array(false);	            
	            $htmlrevisor = getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor)
				. getInputHidden($idcampoSeletorResp, $idcampoSeletorResp);           
				
				$arrayParamatj = array(voDemanda::$nmAtrCdPessoaRespATJA,
						voDemanda::$nmAtrCdPessoaRespATJA,
						$vo->cdPessoaRespATJA);
				$arrayParamatj[3] = true;
				$arrayParamatj[4] = true;
				$arrayParamatj[5] = $classRespATJA;
				$arrayParamatj[7] = $jsRespATJA;							
				$htmlatja .= getComboPessoaRespATJAArray($arrayParamatj);
				
				/*$htmlatja .= getComboPessoaRespPAConsulta(
								voDemanda::$nmAtrCdPessoaRespATJA,
								voDemanda::$nmAtrCdPessoaRespATJA,
								$vo->cdPessoaRespATJA,
								$classRespATJA,
								$jsRespATJA);*/						

				//agora pro apoio
				$arrayParamUsuario[0] = $idCdUsuarioRespApoio;
				$arrayParamUsuario[1] = $idCdUsuarioRespApoio;
				$arrayParamUsuario[2] = $vo->cdPessoaRespApoio;
				$arrayParamUsuario[8] = $idNomeusuRespApoio;
				$arrayParamUsuario[9] = "setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespApoio."','$idcampoSeletorResp');";
				$arrayParamUsuario[11] = dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO;
				$htmlapoio = getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor);
				
				$dsTituloResp = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Resp.") .":", "Colaborador responsável por acompanhar a demanda.");
				$dsTituloApoio = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Apoio") .":", "Colaborador responsável pela triagem e instrução.");				
				$dsTituloATJ = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Resp.") .":", "Responsável jurídico por acompanhar a demanda.");
				$dsTituloATJRevisor = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Revisor.") .":", "Jurídico responsável pela revisão.");
				
				$arrayBidimensionalLinhaXCelula[] = array(getTextoHTMLNegrito(dominioSetor::$DS_SETOR_GEAC,true),"", getTextoHTMLNegrito(dominioSetor::$DS_SETOR_ATJA,true), "");						
				
				$arrayBidimensionalLinhaXCelula[] = array($dsTituloResp,
						$htmlresp,
						$dsTituloATJ,
						$htmlatja);
				//$arrayBidimensionalLinhaXCelula[] = array("Apoio (EM BREVE)", $htmlatja);
				$dsTituloRevisor = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Revisor") .":", "Colaborador responsável pela revisão.");
								
				$arrayBidimensionalLinhaXCelula[] = array($dsTituloRevisor,
									$htmlrevisor,
									$dsTituloATJRevisor,
									"Em breve");
				$arrayBidimensionalLinhaXCelula[] = array($dsTituloApoio,
						$htmlapoio);
				
				echo getHTMLTABLE($arrayBidimensionalLinhaXCelula);		
				
				$iddivresponsavel = voDemanda::$NM_DIV_RESPONSAVEL;
				echo "<div id='$iddivresponsavel' name='$iddivresponsavel'></div>";
	             ?>
	            </TD>				
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">SEI(principal):</TH>
	            <TD class="campoformulario" colspan=3>				
	            <INPUT type="hidden" value="<?=$vo->prt?>">
	            <?php
	            $nmCampoSEIPrincipal = voDemanda::$ID_REQ_PRTPrincipal;
	            echo getInputHidden($nmCampoSEIPrincipal, $nmCampoSEIPrincipal, $vo->prt);
	            $seilink = $vo->prt;	            
	            //echo getSEIExibicaoPadraoEconti($seilink);	     
	            $arraySEI = array($seilink);
	            $arraySEI[8]=true;
	            echo getSEIExibicaoPadraoEcontiArray($arraySEI);
	            ?>
	        </TR>	       
			<TR>
				<TH class="textoseparadorgrupocampos" halign="left" colspan="4">
				<DIV class="campoformulario" id="div_tramitacao">&nbsp;&nbsp;Novo Encaminhamento
				</DIV>
				</TH>
			</TR>			
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Setor Destino:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $idinputUnidades = voDemandaTramitacao::$ID_INPUT_DADOS;
	            $campojsunidades = "var campotemp = getElementByIdValido('$idinputUnidades');campotemp.value=getDescricaoComboPorValor(this);campotemp.dispatchEvent(new Event('keyup'));";
	            $complementoHTMLSetorDestino .= "onChange=\"javacript:$campojsunidades\"";	            	            
	            echo $comboSetor->getHtmlCombo(voDemandaTramitacao::$nmAtrCdSetorDestino,voDemandaTramitacao::$nmAtrCdSetorDestino
	                    , $vo->cdSetorDestino, true, "camponaoobrigatorio", false, $complementoHTMLSetorDestino);
	            ?>
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Despacho:</TH>
	            <TD class="campoformulario" colspan="3">
	            <textarea rows="5" cols="80" id="<?=voDemandaTramitacao::$nmAtrTexto?>" name="<?=voDemandaTramitacao::$nmAtrTexto?>" class="camponaoobrigatorio" <?=$complementoHTML?>></textarea>
	             <?php
	             echo getBorracha(array(voDemandaTramitacao::$nmAtrTexto, $idInfoDocAutomatico));	             
	             if(!$isInclusao){	             	
	             	$strlink .= voDocumento::$nmAtrAno . "=" . getAnoHoje();
	             	//$strlink .= "&" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=N";
	             	//echo $strlink;  
	             	$link = "../documento/selecionarDocDadosAut.php?$strlink";
	             	//echo getLinkPesquisaJS($link, null, "//novomenu//s01.documento.veloz.png");
	             	
	             	$arrayimagem[] = $link;
	             	$arrayimagem[] = "//novomenu//s01.documento.veloz.png";
	             	$arrayimagem[3] = "Relacione via despacho um documento EXTRA de forma mais rápida!";
	             	$arrayimagem[4] = voDocumento::$NM_DOC_EXPRESSO;
	             	$arrayimagem[5] = true;
	             	echo getImagemLinkArray($arrayimagem);
	             	echo getInputHidden($idInfoDocAutomatico, $idInfoDocAutomatico);
	             }	  
	             
	             try{
	                 $array = getColecaoUnidadesSEIFormatada();
	                 $varjs =  getColecaoComoVariavelJS($array, $nmVarJSColecaoUnidadesSEI);
	                 echo getTagHtmlJavaScript($varjs);
	                 
	                 echo retornaObjetoSEIValido("<br>".exibirHTMLConsultaUnidadesSEI());	                 
	             }catch (Exception $ex){
	                 echo "<br>Erro: ".$ex->getMessage();
	             }
	             ?>
				</TD>
	        </TR>	        
	        <TR>
 				<?php
 				$indicarObrigatorio = !isAtributoValido($vo->prt);
 				$nmClassSEI = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
 				if($indicarObrigatorio){
 					$nmClassSEI = constantes::$CD_CLASS_CAMPO_OBRIGATORIO;
 					$requiredSEI = " required";
 				}
 				$idSEI = voDemandaTramitacao::$nmAtrProtocolo;
 				$nmDivSEIExistente = voDemanda::$NM_DIV_SEI_EXISTENTE; 					
 					if($isInclusao){
						$javaScriptSEIExistente = "onBlur=\"verificaSEIExistente('$nmDivSEIExistente', '$idSEI');\"";
 					}
 					
 					$nmCampoSEI = voDemandaTramitacao::$nmAtrProtocolo;
				?>				
	            <TH class="campoformulario" nowrap width="1%">SEI:</TH>
	            <TD class="campoformulario" colspan=3>				
	            <INPUT type="text" onkeyup="formatarCampoPRT(this, event);" id="<?=$nmCampoSEI?>" name="<?=$nmCampoSEI?>" 
	               <?=$javaScriptSEIExistente?> value="" class="<?=$nmClassSEI?>" size="30" <?=$complementoHTML . " $requiredSEI "?>>
 				<?php
 				echo getLinkTexto("copiar.SEI.Principal", "#"
 				        , "onClick=\"javascript:var campoSEI=getElementByIdValido('$nmCampoSEI');var campoSEIPrincipal=getElementByIdValido('$nmCampoSEIPrincipal');campoSEI.value=campoSEIPrincipal.value;\""
 				        );
 				
					if($isInclusao){
						$nmCampos = array($idSEI);
				       echo getBorracha($nmCampos, "verificaSEIExistente('$nmDivSEIExistente');");
				       echo getTagHTMLDIV($nmDivSEIExistente);
 					}
				?>				
	        </TR>
	        <TR>
		        <TH class="campoformulario" width="1%" nowrap>Documento:</TH>
		        <TD class="campoformulario" nowrap colspan=3>
		        	<INPUT type="hidden" id="<?=voDocumento::getNmTabela()?>" name="<?=voDocumento::getNmTabela()?>" value="">
		        	<?php		        	
		        	$strlink = "";
		        	$vocontrato = $vo->getContrato();
		        	if(isContratoValido($vocontrato)){
		        		$chavecontrato = $vocontrato->getValorChaveHTML();
		        		$strlink = "&chave=$chavecontrato"; 
		        	} 
		        	$nmCampo = array(voDocumento::getNmTabela(), voDocumento::$nmAtrSq);
		        	
		        	$dadolinha1 = getInputText(voDocumento::$nmAtrSq, voDocumento::$nmAtrSq, "","camporeadonly",15, null, "readonly") 
		        	. getLinkPesquisa("../documento/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S$strlink")
		        	. getBorracha($nmCampo);		        	
		        	
		        	$arraytemp = array($nmCampoCaracteristicasDemTramHtml, $vo->inCaracteristicas, null, 1, false, "", false, "");
		        	//$descricao = getTextoHTMLTagMouseOver("Upload.SEI", "Upload automático do documento ao SEI indicado (apenas UM documento será enviado, com prioridade para o \"".voDocumento::$NM_DOC_EXPRESSO."\").");		        	
		        	//$arraytemp[17] = dominioCaracteristicasDemandaTram::getColecaoTextoHTMLAnteriorPorItem();		        	
		        	//$arraytemp[19] = "&nbsp;&nbsp;&nbsp;$descricao ";		        	 
		        	//$arraytemp[20] = "Informe se deseja enviar automaticamente o documento para o SEI.";
		        	$dadoslinha2 =  dominioCaracteristicasDemandaTram::getHtmlChecksBoxArray($arraytemp);		        	 
		        	
		        	echo getHTMLTABLE(array(array($dadolinha1, $dadoslinha2)));		        	 
		        	?>
				</TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Data:</TH>
	            <TD class="campoformulario" colspan="3">
	            	<INPUT type="text" 
	            	       id="<?=voDemandaTramitacao::$nmAtrDtReferencia?>" 
	            	       name="<?=voDemandaTramitacao::$nmAtrDtReferencia?>" 
	            			value="<?php echo($votram->dtReferencia);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="campoobrigatorio" 
	            			size="10" 
	            			maxlength="10" required>
	            			
	           	<?php
	           	$pArrayCamposResponsabilidade = array(
	           	        //voDemanda::$nmAtrInTpDemandaReajusteComMontanteA,
	           	        voDemanda::$nmAtrCdPessoaRespUNCT,
	           	        voDemanda::$nmAtrCdPessoaRespApoio,
	           	        voDemanda::$nmAtrCdPessoaRespATJA,
	           	        voDemandaTramitacao::$nmAtrProtocolo,	            		
	            		);
	           	$arraytemp1 = dominio::getColecaoCdsComoArray(dominioFaseDemanda::getColecao($vo->tipo), $nmCampoFaseHtml);
	           	$arraytemp2 = dominio::getColecaoCdsComoArray(voProcLicitatorio::getAtributosChavePrimaria(), null, true);
	           	$pArrayCamposResponsabilidade = array_merge($pArrayCamposResponsabilidade, $arraytemp1, $arraytemp2);
	           	echo getInputCampoCheckResponsabilidade($pArrayCamposResponsabilidade);	           	
	           	?>	           	
				</TD>
        	</TR>
        		<?php 
				if(!$isInclusao){
					include_once 'biblioteca_htmlDemanda.php';
					$colecaoTramitacao = $vo->dbprocesso->consultarDemandaTramitacao($vo);
					mostrarGridDemanda($colecaoTramitacao, true);
				}

	        if(!$isInclusao){
	            echo "<TR>" . incluirUsuarioDataHoraDetalhamento($vo) .  "</TR>";
	        }
	        ?>
            </TBODY>
            </TABLE>
            </DIV>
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
<?php
}catch(Exception $ex){
	putObjetoSessao("vo", $vo);
	//tratarExcecaoHTML($ex);
	throw $ex;
}
?>
