<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	$vo = new voContratoInfo();
	$funcao = @$_GET["funcao"];

	$readonly = "";
	$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

	$classChaves = "campoobrigatorio";
	$readonlyChaves = "";
	
	$nmFuncao = "";
	if($isInclusao){
		$nmFuncao = "INCLUIR ";
	}else{
		$classChaves = "camporeadonly";
		$readonlyChaves = "readonly";

		$readonly = "readonly";
		$vo->getVOExplodeChave();
		$isHistorico = ($voContrato->sqHist != null && $voContrato->sqHist != "");

		$dbprocesso = $vo->dbprocesso;
		$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
		$vo->getDadosBanco($colecao);
		
		$voarp = new voARP();
		$voarp->getDadosBanco($colecao);

		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ALTERAR ";
	}


	$titulo = voContratoInfo::getTituloJSP();
	$titulo = $nmFuncao . $titulo;
	setCabecalho($titulo);
	
	$idCampoCarac =  voContratoInfo::$nmAtrInCaracteristicas;
	$nmCampoCaracteristicasHtml = $idCampoCarac ."[]";
	$idCheckNenhumInterveniente = select::getIDCheckExceto(voContratoInfo::$nmAtrCdOrgaoInterveniente);
	$idCheckNenhumARP = select::getIDCheckExceto(voARP::$nmAtrCdOrgaoGestor);
	$iddsOrgaoInterveniente = filtroManterContratoInfo::$NmColDsOrgaoInterveniente;
	
	$idCampoIndicacaoInterveniencia = "idCampoIndicacaoInterveniencia";
	
	$nmCampoPendenciasHtml = voContratoInfo::$nmAtrInPendencias ."[]";
?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	var documento = document.frm_principal;
	var campoCaracteristicas = documento.<?=$idCampoCarac?>;
	var nmCampoCaracteristicas = "<?=$nmCampoCaracteristicasHtml?>";

	var campoClassificacao = document.frm_principal.<?=voContratoInfo::$nmAtrCdClassificacao?>;
	var classificacao = campoClassificacao.value;
	var campoProrrogacao = document.frm_principal.<?=voContratoInfo::$nmAtrInPrazoProrrogacao?>;
	var inProrrog = campoProrrogacao.value;
	var campoTemGarantia = document.frm_principal.<?=voContratoInfo::$nmAtrInTemGarantia?>;
	var inTemGarantia = campoTemGarantia.value;	
	//var campoAutorizacao = document.frm_principal.<?=voContratoInfo::$nmAtrCdAutorizacaoContrato?>;
	var campoEstudoTecnicoSAD = document.frm_principal.<?=voContratoInfo::$nmAtrInEstudoTecnicoSAD?>;
	var inEstudoTecnicoSAD = campoEstudoTecnicoSAD.value;

	var pcampocdorgaoInterveniente = getElementByIdValido("<?=voContratoInfo::$nmAtrCdOrgaoInterveniente?>");
	var pcampochecknenhumorgao = getElementByIdValido("<?=$idCheckNenhumInterveniente?>");
	var pcampocdorgaoARP = getElementByIdValido("<?=voARP::$nmAtrCdOrgaoGestor?>");
	var pcampocdARP = getElementByIdValido("<?=voARP::$nmAtrCd?>");
	var pcampoAnoARP = getElementByIdValido("<?=voARP::$nmAtrAno?>");
	var pcampochecknenhumARP = getElementByIdValido("<?=$idCheckNenhumARP?>");
	
	var pcampocheckresp = getElementByIdValido("checkResponsabilidade");

	/*var dispensaobrig = formataCampoDispensa();
	var campoDispensa = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdDispensaArtigo?>");
	if(dispensaobrig && !isCampoSelectValido(campoDispensa)){
		return false;
	}*/
	var isARPSelecionada = isAtributoValido(pcampocdARP.value) && isAtributoValido(pcampoAnoARP.value) && isAtributoValido(pcampocdorgaoARP.value);	
	if(!isARPSelecionada && !pcampochecknenhumARP.checked){
		exibirMensagem("Informação da ARP obrigatória!");
		return false;
	}
		
	if(!pcampocheckresp.checked && !isAtributoValido(pcampocdorgaoInterveniente.value) && !pcampochecknenhumorgao.checked){
		exibirMensagem("Informação do órgão interveniente obrigatória!");
		return false;
	}

	var pcampoindicadorInterviencia = getElementByIdValido("<?=$idCampoIndicacaoInterveniencia?>");
	var naoTemOrgaoInterveniente = pcampochecknenhumorgao.checked || !isAtributoValido(pcampocdorgaoInterveniente.value);	
	if(pcampoindicadorInterviencia.value == "S" && naoTemOrgaoInterveniente){
		var confirma = confirm("Gestor/Fiscal é usuário externo a SEFAZ, resultando na indicação de possível interveniência ao contrato, embora não informada! Deseja continuar?");
		if(!confirma){
			return false;
		}
	}
	

	<?php
		$nmVarJSInProrrogacao = "nmVarColecaoInProrrogacao";
		echo getColecaoComoVariavelJS(dominioProrrogacaoContrato::getColecao(), $nmVarJSInProrrogacao);
	?>
			
	var isProrrogGeral = inProrrog == "<?=dominioProrrogacaoContrato::$CD_NAO_SEAPLICA?>" 
		|| inProrrog == "<?=dominioProrrogacaoContrato::$CD_ART57_PAR_1?>" 
		|| inProrrog == "<?=dominioProrrogacaoContrato::$CD_NOVA_LEI_LICITACOES?>";
	if(isProrrogGeral){
		campoProrrogacao.focus();
		exibirMensagem("INFORMAÇÃO: Utilize o tipo de prorrogação '"+<?=$nmVarJSInProrrogacao?>[inProrrog]+"' apenas de forma SUBSIDIÁRIA às outras opções.");
	}	
	 
	if(classificacao == "<?=dominioClassificacaoContrato::$CD_LOCACAO_IMOVEL?>"
		&& !(isProrrogGeral)){
		exibirMensagem("<?=voContratoInfo::getTextoAlertaContratoLocação()?>");
		campoProrrogacao.focus();
		//campoProrrogacao.value = "<?=dominioProrrogacaoContrato::$CD_NAO_SEAPLICA?>";
		campoProrrogacao.value = "";
		return false;			
	}	
	
	if(classificacao == "<?=dominioClassificacaoContrato::$CD_MAO_OBRA?>"
		&& inTemGarantia != "<?=constantes::$CD_SIM?>"){

		exibirMensagem("<?=voContratoInfo::getTextoAlertaContratoMaodeObra()?>");
		campoTemGarantia.focus();
		return false;			
	}

	var campoSeraProrrog = getElementByIdValido("<?=voContratoInfo::$nmAtrInSeraProrrogado?>");
	var isSeraProrrog = campoSeraProrrog.value;
	if(isSeraProrrog == "N"){
		var confirma = confirm("ATENÇÃO: contratos com indicação de 'NÃO PRORROGAÇÃO' são exceção. Deseja continuar?");
		if(!confirma){			
			//focarCampoCSS(campoSeraProrrog);
			campoSeraProrrog.focus();			
			
			return false;
		}
	}	
		

	if(!isCheckBoxSelecionado(nmCampoCaracteristicas, true)){
		exibirMensagem("Selecione pelo menos um item no 'checkbox' 'Características'.");		
		return false;		
	}

	var campoContratoPEI = document.frm_principal.<?=voContratoInfo::$nmAtrContratoPEIntegrado?>;
	var isPendenciaPEI = isItemCheckBoxSelecionado("<?=$nmCampoPendenciasHtml?>", "<?=dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO?>");
	if(campoContratoPEI != null){
		var vlcampoContratoPEI = campoContratoPEI.value;
		if(isAtributoValido(vlcampoContratoPEI) && !isPendenciaPEI){
			var confirma = confirm("O contratoPEI inserido encontra-se vigente no sistema externo?");
			if(!confirma){
				//campoContratoPEI.value = "";
				exibirMensagem("O campo somente deve ser preenchido em caso de regularidade no sistema externo, salvo existir indicação de pendência!");
				return false;
			}
		}			
	}
		
	var retorno = formataFormCampoProrrogacao();
	
	return retorno;
}

function cancelar() {
	//history.back();
	location.href="<?=getLinkRetornoConsulta()?>";	
}

function confirmar(event) {
	
	var resultado = isFormularioValido();
	if(resultado && confirm("Confirmar Alteracoes?")){
		document.frm_principal.submit();
		return true;
	}   
	return false; 
}

function formataFormCampoProrrogacao() {
	return formataFormEscopo();
}

function formataFormEscopo() {
	campoInEscopo = document.frm_principal.<?=voContratoInfo::$nmAtrInEscopo?>;
	campoProrrogacao = document.frm_principal.<?=voContratoInfo::$nmAtrInPrazoProrrogacao?>;
	campoRegramento = document.frm_principal.<?=voContratoInfo::$nmAtrCdRegramentoPL?>;

	var isEscopo =  false;
	try{
		isEscopo = campoInEscopo.value == "S";
	}catch(ex){
		;
	}

	<?php
	$nmVarJSEscopo = "nmVarPorEscopo";
	echo getColecaoComoVariavelJS(dominioProrrogacaoContrato::getColecaoFundamentacaoEscopo(), $nmVarJSEscopo);
	?>
	var colecaoChavesEscopo = Object.keys(<?=$nmVarJSEscopo?>);

	var isContratoExcecao = isItemCheckBoxSelecionado("<?=$nmCampoCaracteristicasHtml?>", "<?=dominioCaracteristicasContratoInfo::$CD_CONTRATO_SUIGENERIS?>");
	var isRegramentoBID = campoRegramento.value == <?=dominioLeiRegramentoPL::$CD_LEI_BID_BIRD?>;
	//alert(isContratoExcecao);
	if(!isContratoExcecao){
		var cdProrrog = campoProrrogacao.value;
		var isProrrogEscopo = colecaoChavesEscopo.indexOf(cdProrrog) != -1;
		var dsProrrog = "<?=dominioProrrogacaoContrato::$DS_ART57_PAR_1 . " ou " . dominioProrrogacaoContrato::$DS_ART57_I_PPA . " ou " . dominioProrrogacaoContrato::$DS_NOVA_LEI_LICITACOES_ESCOPO_ART111?>";
		//alert("escopo " + isEscopo + " isprorrog " + isProrrogEscopo + " campoprorog " + isAtributoValido(campoProrrogacao.value) + " valor prorrog " + cdProrrog);
		if(isEscopo){					
			if(!isRegramentoBID && isAtributoValido(campoProrrogacao.value) && !isProrrogEscopo){
				exibirMensagem("A prorrogação do contrato por escopo fundamenta-se no "+dsProrrog+".");
				campoProrrogacao.focus();
				campoProrrogacao.value = "";
				return false;
			}
		}else{
			//alert(colecaoChavesEscopo);
			if(cdProrrog != null && isProrrogEscopo){
				exibirMensagem("Verifique se tratar de contrato por Escopo, tendo em vista a fundamentação da prorrogação no "+dsProrrog+".");
			}			
		}
	}

	return true;
}

function formataFormClassificacao(pCampoChamada) {
	var idCampoClasseObjeto = "<?=voContratoInfo::$nmAtrCdClasseObjeto?>";
	var campoClassificacao = document.frm_principal.<?=voContratoInfo::$nmAtrCdClassificacao?>;
	var campoClasseObjeto = getElementByIdValido(idCampoClasseObjeto);
	var campoMaodeObra = document.frm_principal.<?=voContratoInfo::$nmAtrInMaoDeObra?>;
	var campoTipoContrato = document.frm_principal.<?=voContratoInfo::$nmAtrTipoContrato?>;
	//var campoAutorizacao = document.frm_principal.<?=voContratoInfo::$nmAtrCdAutorizacaoContrato?>;	

	var classificacao = campoClassificacao.value;
	var tipoContrato = campoTipoContrato.value;

	/*if(classificacao == "<?=dominioClassificacaoContrato::$CD_MAO_OBRA?>"){
		campoMaodeObra.value = "<?=constantes::$CD_SIM?>";
	}
	else if(classificacao != null 
			&& classificacao != ""
			&& classificacao != "<?=dominioClassificacaoContrato::$CD_SERVICOS?>"){
		campoMaodeObra.value = "<?=constantes::$CD_NAO?>";
	}
	else if(pCampoChamada != null && pCampoChamada == campoClassificacao){		
		campoMaodeObra.value = "";
	}*/

	<?php	
	$nmvarColecaoClassObjeto = "colecaoClassObjeto";
	echo getJSColecaoComoVariavel(array_keys(dominioClassificacaoContratoRemessaTCE::getColecaoClassificacaoObjeto()), $nmvarColecaoClassObjeto);
	?>
	if(campoClasseObjeto != null){
		var habilitarcampoclasse = false;
		if(colecaoClassObjeto != null && colecaoClassObjeto.indexOf(classificacao) != -1){
			habilitarcampoclasse = true;
		}
		habilitarElementoMais(idCampoClasseObjeto, habilitarcampoclasse, classificacao.required);			
	}

	if(pCampoChamada != null 
			&& pCampoChamada.name == "<?=voContratoInfo::$nmAtrInCredenciamento?>"
			&& pCampoChamada.value == "<?=constantes::$CD_SIM?>"){
			
		exibirMensagem("<?=voContratoInfo::getTextoAlertaContratoCredenciamento()?>");
	}
}

function setDadosPessoaAConsultar(cd) {		
	var pcampoindadospessoa = getElementByIdValido("<?=voContratoInfo::$IDREQInConsultaDadosPessoa?>");
	pcampoindadospessoa.value = cd;
}

function transferirDadosARP(ano, cd, cdorgao, dsorgao, dtfimvigencia, anodemanda, cddemanda){
	var pcampoNumPrazoDias = getElementByIdValido("<?=$nmatrPrazoDias?>");
	var pcampoDtLimiteContrato = getElementByIdValido("<?=voContratoInfo::$nmAtrDtLimiteContratacao?>");
	var pcampoDsOrgao = getElementByIdValido("<?=voARP::$ID_REQ_DsOrgaoGestor?>");
	var pcampocdOrgao = getElementByIdValido("<?=voARP::$nmAtrCdOrgaoGestor?>");
	var pcampoanoarp = getElementByIdValido("<?=voARP::$nmAtrAno?>");
	var pcampocdarp = getElementByIdValido("<?=voARP::$nmAtrCd?>");

	var pcampoanodemandaarp = getElementByIdValido("<?=voDemanda::$nmAtrAno?>");
	var pcampocddemandaarp = getElementByIdValido("<?=voDemanda::$nmAtrCd?>");	
		
	var pcampoarpchecknenhum = getElementByIdValido("<?=select::getIDCheckExceto(voARP::$nmAtrCdOrgaoGestor)?>");

	pcampocdOrgao.value = cdorgao;
	pcampoanoarp.value = ano;
	pcampocdarp.value = completarNumeroComZerosEsquerda(cd, <?=TAMANHO_CODIGOS_SAFI?>);
	pcampoDsOrgao.value = dsorgao;

	pcampoanodemandaarp.value = anodemanda;
	pcampocddemandaarp.value = cddemanda;

	//alert(anodemanda + " " + cddemanda);

	if(isAtributoValido(dtfimvigencia)){
		pcampoDtLimiteContrato.value = dtfimvigencia;
	}else{
		exibirMensagem("Fim de vigência da ARP não informado.");
	}

	if(pcampoarpchecknenhum != null){
		pcampoarpchecknenhum.checked = false;
	}else{
		pcampoDtLimiteContrato.value = null;
		pcampoNumPrazoDias.value = null;
		pcampoanodemandaarp.value = null;
		pcampocddemandaarp.value = null;
	}	
}

function transferirDadosPessoa(cd, nm, doc, mail) {

	var pcampocdorgaoInterveniente = getElementByIdValido("<?=voContratoInfo::$nmAtrCdOrgaoInterveniente?>");
	var pcampochecknenhumorgao = getElementByIdValido("<?=$idCheckNenhumInterveniente?>");
	var naoTemOrgaoInterveniente = pcampochecknenhumorgao.checked || !isAtributoValido(pcampocdorgaoInterveniente.value);
	//alert(mail);
	if(naoTemOrgaoInterveniente && isAtributoValido(mail)){
		try{
    		var array = mail.split("@");
    		var strorgao = array[1]; 
    		strorgao = strorgao.split(".");
    		strorgao = strorgao[0];
    		if(strorgao != "sefaz"){
    			exibirMensagem("Considerando tratar-se de pessoa externa à SEFAZ, verifique se tratar de contrato com interveniência!");
    			var pcampoindicador = getElementByIdValido("<?=$idCampoIndicacaoInterveniencia?>");
    			pcampoindicador.value = "S";
        	}
		}catch(ex){
			exibirMensagem("Erro ao validar órgão do gestor/fiscal.");
		}
	}

	var pcampoindadospessoa = getElementByIdValido("<?=voContratoInfo::$IDREQInConsultaDadosPessoa?>");
	var pcampocdpessoa = getElementByIdValido("<?=voContratoInfo::$nmAtrCdPessoaGestor?>");
	var pcampodspessoa = getElementByIdValido("<?=voContratoInfo::$IDREQNmPessoaGestor?>");
	if(pcampoindadospessoa.value == "<?=voContratoInfo::$nmAtrCdPessoaFiscal?>"){
		pcampocdpessoa = getElementByIdValido("<?=voContratoInfo::$nmAtrCdPessoaFiscal?>");
		pcampodspessoa = getElementByIdValido("<?=voContratoInfo::$IDREQNmPessoaFiscal?>");			
	}

	pcampocdpessoa.value = completarNumeroComZerosEsquerda(cd, <?=TAMANHO_CODIGOS?>);
	pcampodspessoa.value = nm;
}

function transferirDadosOrgaoGestor(cd, ds) {
	//var pcampoinOrgao = getElementByIdValido("<?=voContratoInfo::$IDREQInConsultaDadosOrgaoGestor?>");
	var pcampocd = getElementByIdValido("<?=voContratoInfo::$nmAtrCdOrgaoInterveniente?>");
	var pcampods = getElementByIdValido("<?=$iddsOrgaoInterveniente?>");
	var pcampochecknenhum = getElementByIdValido("<?=$idCheckNenhumInterveniente?>");
		
	if(pcampochecknenhum != null){
		pcampochecknenhum.checked = false;
	}

	pcampocd.value = completarNumeroComZerosEsquerda(cd, <?=TAMANHO_CODIGOS?>);
	pcampods.value = ds;
}

function getContratoSubstitutoLocal(){
	var pNmCampoDiv = "<?=voContratoInfo::$NM_DIV_CONTRATO_SUBS?>";
	var pIDCampo = "<?=voContratoInfo::$nmAtrSEIContratoSubstituto?>";	
	
	getContratoSubstituto(pIDCampo, pNmCampoDiv);
	
}

function formataCampoDispensa(){
	var pcampopl = getElementByIdValido("<?=voContratoInfo::$nmAtrProcLicitatorio?>");
	var pcampodispensa = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdDispensaArtigo?>");
	var procpl = pcampopl.value;
	var cdDL = ".<?=dominioModalidadeProcLicitatorio::$CD_MODALIDADE_DISPENSA?>.";
	var obrigatorio = false;
	if(procpl != null && procpl.toUpperCase().indexOf(cdDL)!=-1){
		obrigatorio = true;
	}	
	tornarCampoObrigatorio(pcampodispensa, obrigatorio);

	return obrigatorio;
}

function atualizarComboClasseObjeto(){
	<?php 
	$nmfuncaoLoadClasseObjeto = "carregaComboClasseObjeto";
	$nmDivClasseObjeto = "divClasseObjeto";
	$cdClassificacao = $vo->cdClassificacao;
	$chaveajax = getChaveAjaxClasseObjetoContrato($vo);	
	?>
	var campoclassificacao = getElementByIdValido("<?=voContratoInfo::$nmAtrCdClassificacao?>");

	var chave = campoclassificacao.value + "&funcao=getHTMLComboClasseObjetoContrato";
	<?=$nmfuncaoLoadClasseObjeto. "('$nmDivClasseObjeto',"?>chave); 
}

function iniciar(){
	formataCampoDispensa();
	getContratoSubstitutoLocal();
	//formataFormClassificacao();
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
 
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
			<?php
			$nmTextpl = voContratoInfo::$nmAtrProcLicitatorio;
			$textoPL = $vo->procLicitatorio;
			if(!isAtributoValido($textoPL)){
				$textoPL = $colecao[vocontrato::$nmAtrProcessoLicContrato];
			}				
			?>
	            <TH class="campoformulario" nowrap><?=getTextoHTMLTagMouseOver("Proc.Licitatorio", voMensageria::$MSG_FORMATACAO_PL)?>:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <INPUT type="text" <?=getMsgPlaceHolder("Se inexistente, digite: " . constantes::$DS_NAOINFORMADO);?> 
	            id="<?=$nmTextpl?>" name="<?=$nmTextpl?>"  value="<?php echo($textoPL);?>"  
	            onKeyUp='formatarCampoProcLicitatorio(this, event)'
	            onBlur='formataCampoDispensa()' 
	            class="campoobrigatorio" size="50" required>	            
	        <?php	                
            $comboDispensa = new select(dominioDispensaLicitacao::getColecao());
            echo getTextoHTMLTagMouseOver("Dispensa", "Informação pode ser encontrada no parecer de dispensa.").":"
				.$comboDispensa->getHtmlCombo(voProcLicitatorio::$nmAtrCdDispensaArtigo,voProcLicitatorio::$nmAtrCdDispensaArtigo
            		, $vo->vopl->cdDispensaArtigo, true, "camponaoobrigatorio", false,"");
            
			$dsorgaoarp = $colecao[filtroManterContratoInfo::$NmColDsOrgaoARP];
            $arrayARP = array($voarp, voARP::$nmAtrCdOrgaoGestor, voARP::$ID_REQ_DsOrgaoGestor, voARP::$nmAtrCd, voARP::$nmAtrAno, $dsorgaoarp);
            $arrayARP[6] = true;
            $arrayARP[7] = true;
            echo "<br><b>ARP</b>:".getHTMLComponenteARPLupa($arrayARP);
            
            echo getInputHidden(voDemanda::$nmAtrAno, voDemanda::$nmAtrAno);
            echo getInputHidden(voDemanda::$nmAtrCd, voDemanda::$nmAtrCd);
            ?>  
	            </TD>
	        </TR>	        
	        <?php	        
	        $selectExercicio = new selectExercicio();
	        $comboEstudoTecnico = new select(dominioEstudoTecnicoSAD::getColecaoFormatada());
	        $complementoHTML = "";

	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        
	        //$arrayCdORgaoInt[11]=true;
	        //$arrayCdORgaoInt[12]=$filtro->inExcetoSetorOrgaoDemandantePL;	        
	        $descricaointerveniente = getTextoHTMLTagMouseOver("Órgão.Interveniente", "Quando o contratante é outro órgão que não a SEFAZ, mas usa recurso SEFAZ.");
	        
	        $idOrgao = voContratoInfo::$nmAtrCdOrgaoInterveniente;
	        $dsOrgao = $colecao[filtroManterContratoInfo::$NmColDsOrgaoInterveniente];
	        //echo $dsOrgao;

	        $arraygestor = array(new vogestor(), $idOrgao, $iddsOrgaoInterveniente, $vo->cdOrgaoInterveniente, $dsOrgao, $descricaointerveniente, true);	        
	        $interveniente = getInputTextCodigoDescricao($arraygestor);	         
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" nowrap colspan=3>
	            <?php
	            if(!$isInclusao){
	            	$cdAutorizacao = $vo->cdAutorizacao;
	            	//ALTERACAO
	            	$complementoHTML = " required ";
	            	$readonlyChaves = " readonly ";
	            	
	            	$voContrato = $vo->getVOContrato($colecao);
	            	getContratoDet($voContrato, false, false, true);	            	
	            }else{
	            	$complementoHTML = 'formataFormClassificacao();';
	            	getCampoDadosContratoSimples(constantes::$CD_CLASS_CAMPO_OBRIGATORIO, $complementoHTML, false);	            	
	            }
	            echo $interveniente;	            
	        	?>
	            </TD>
	        </TR>	        
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Classificação:</TH>
	            <TD class="campoformulario" nowrap width="1%" colspan=3>
	            <?php
	            include_once(caminho_util. "dominioSimNao.php");
	            $comboSimNao = new select(dominioSimNao::getColecao());	            
	             
				require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioClassificacaoContrato.php");
				$comboClassificacao = new select(dominioClassificacaoContrato::getColecao());
				$cdClassificacao = $vo->cdClassificacao;
				$jsLoadClasseObjeto = "atualizarComboClasseObjeto();";
				
	            echo $comboClassificacao->getHtmlCombo(voContratoInfo::$nmAtrCdClassificacao,voContratoInfo::$nmAtrCdClassificacao, 
	                    $cdClassificacao , true, "camponaoobrigatorio", false, " onChange=\"formataFormClassificacao();$jsLoadClasseObjeto\" required ");
	            
	            echo " |Regramento: " . (new select(dominioLeiRegramentoPL::getColecao()))->getHtmlCombo(voContratoInfo::$nmAtrCdRegramentoPL,voContratoInfo::$nmAtrCdRegramentoPL, $vo->cdRegramentoPL, true, "camponaoobrigatorio", false, " required ");
	            
	            echo " |Estudo Técnico: " . $comboEstudoTecnico->getHtmlCombo(voContratoInfo::$nmAtrInEstudoTecnicoSAD,voContratoInfo::$nmAtrInEstudoTecnicoSAD, $vo->inEstudoTecnicoSAD, true, "camponaoobrigatorio", false, " onChange='' required ");
	            
	            echo " |".getTextoHTMLTagMouseOver("Classe.Reajuste", "Informe CCT mesmo que haja previsão de Montante B") . ":";	            
	            /*echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInMaoDeObra,voContratoInfo::$nmAtrInMaoDeObra, $vo->inMaoDeObra, true, "camponaoobrigatorio", false,
	                    " onChange='formataFormClassificacao(this);' required ");*/
	            $comboTpReajuste = new select(dominioClassificacaoReajuste::getColecao());
	            //echo $comboTpReajuste->getHtmlCombo(voContratoInfo::$nmAtrInMaoDeObra,voContratoInfo::$nmAtrInMaoDeObra, $vo->inMaoDeObra, true, "camponaoobrigatorio", false," required ");
	            

	            $arrayClassifiReajuste = array(voContratoInfo::$nmAtrInMaoDeObra, voContratoInfo::$nmAtrInMaoDeObra, $vo->inMaoDeObra, true, true, "campoobrigatorio");
	            echo $comboTpReajuste->getHtmlComboArray($arrayClassifiReajuste);	 	                
	            
	            echo exibirHTMLComboClasseObjetoContrato($vo, $nmfuncaoLoadClasseObjeto, $nmDivClasseObjeto);
	            	            	            
	            ?>				
				</TD>
	        </TR>
	        <?php 	        
	        $comboProrrogacao = new select(dominioProrrogacaoContrato::getColecao());
	        ?>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Prorrogação:</TH>
	            <TD class="campoformulario" width="1%"><?php echo $comboProrrogacao->getHtmlCombo(voContratoInfo::$nmAtrInPrazoProrrogacao,voContratoInfo::$nmAtrInPrazoProrrogacao, $vo->inPrazoProrrogacao, true, "campoobrigatorio", false," onChange='formataFormCampoProrrogacao();' ");?>
	            <TH class="campoformulario" nowrap width="1%">
	            <?=getTextoHTMLTagMouseOver("SEI.Contrato.Substituto", "SEI da demanda do contrato MATER substituto da presente contratação.")?>:
	            </TH>
	            <TD class="campoformulario">
			            <INPUT type="text" onkeyup="formatarCampoPRT(this, event);" id="<?=voContratoInfo::$nmAtrSEIContratoSubstituto?>" 
			            		name="<?=voContratoInfo::$nmAtrSEIContratoSubstituto?>" 
			            		value="<?=voDemandaTramitacao::getNumeroPRTComMascara($vo->SEIContratoSubstituto, false)?>"  
			            		class="camponaoobrigatorio" size="30" onBlur='getContratoSubstitutoLocal()'>       
 							<?php	            
				            $nmCampos = array(voContratoInfo::$nmAtrSEIContratoSubstituto,
				            );
				            echo getBorracha($nmCampos, "getContratoSubstituto();");
				            ?>
						<div id="<?=voContratoInfo::$NM_DIV_CONTRATO_SUBS?>">				  
				        </div>	
				</TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            //echo "Vários.Itens?:". $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInVariosItens,voContratoInfo::$nmAtrInVariosItens, $vo->inVariosItens, true, "camponaoobrigatorio", false, " required ");
	            echo getTextoHTMLTagMouseOver("É por escopo?", "Sem valor referencial mensal?") . ":";
	            echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInEscopo,voContratoInfo::$nmAtrInEscopo, $vo->inEscopo, true, "camponaoobrigatorio", false, " onChange='formataFormEscopo();' required ");?>
	            | É credenciamento?:
	            <?php echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInCredenciamento,voContratoInfo::$nmAtrInCredenciamento, $vo->inCredenciamento, true, "camponaoobrigatorio", false, " required onChange='formataFormClassificacao(this);' ");?>
	            | Será prorrogado?:
	            <?php 
	            $seraProrrogTemp = $vo->inSeraProrrogado;
	            if($seraProrrogTemp == null){
	            	$seraProrrogTemp = constantes::$CD_SIM;
	            }
	            echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInSeraProrrogado,voContratoInfo::$nmAtrInSeraProrrogado, $seraProrrogTemp, false, "camponaoobrigatorio", false, " required ");	            	             
	            
	            //echo dominioCaracteristicasContratoInfo::getHtmlChecksBox($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, null, 1, false);
	            $itemNenhum = constantes::$CD_OPCAO_NENHUM;
	            $javaScript = "onClick=marcarCheckBoxesExcludentes(this, '$nmCampoCaracteristicasHtml', '$itemNenhum');";
	            $arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasContratoInfo::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasContratoInfo::getHtmlChecksBoxArray($arrayParamCarac);	             
	          	?>
				</TD>
	        </TR>
			<TR>
			<TH class="campoformulario" nowrap width="1%">Garantia:</TH>
	            <TD class="campoformulario" >
	            Tem?: 
	            <?php 
	            echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInTemGarantia,voContratoInfo::$nmAtrInTemGarantia, $vo->inTemGarantia, true, "camponaoobrigatorio", false,
	            		" onChange=\"". $jsGarantia. "\" required ");?>
	            </TD>
	            <TH class="campoformulario" nowrap width="1%">Pendências:</TH>
	            <TD class="campoformulario" colspan=1>
	            <?php
	            $arrayParamPendencias = array($nmCampoPendenciasHtml, $vo->inPendencias, dominioAutorizacao::getColecaoPendencias(), 1, false, "", false, " ");
	            //$arrayParamPendencias[11] = true;
	            //$arrayParamPendencias[15] = vocontratoinfo::$nmAtrInPendenciasBANCO;
	            echo dominioAutorizacao::getHtmlChecksBoxArray($arrayParamPendencias);
	             ?>
	            </TD>	            
	        </TR>	        	       
	        <TR>	       
	            <TH class="campoformulario" nowrap width="1%">Proposta:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
					<?php
					echo getTextoHTMLTagMouseOver("Dt.PREÇO", "Data da proposta de preços que fundamenta o valor contratado.") . ":";
					$nmatribuDataProposta = voContratoInfo::$nmAtrDtProposta; 
					$nmatrPrazoDias = "NM_ATRIB_PRAZO_DIAS_LIMITEPROPOSTA";
					$nmAtrDtLimiteContrato = voContratoInfo::$nmAtrDtLimiteContratacao;						
					?>
	            	<INPUT type="text" 
	            	       id="<?=$nmatribuDataProposta?>" 
	            	       name="<?=$nmatribuDataProposta?>" 
	            			value="<?php echo(getData($vo->dtProposta));?>"
	            			onkeyup="formatarCampoData(this, event, false);"
	            			onBlur="javascript:var campodias = getElementByIdValido('<?=$nmatrPrazoDias?>'); if(campodias.value > 0){setaCampoDataAvancandoDias(getElementByIdValido('<?=$nmAtrDtLimiteContrato?>')
	            				, getElementByIdValido('<?=$nmatribuDataProposta?>').value
	            				, campodias.value);}" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"
	            			required>	            			
	            <?=getTextoHTMLTagMouseOver("Dt.BASE.Reajuste", "Incluir somente se a data base para reajuste for DIFERENTE da data da proposta (VER NO CONTRATO. Ex.: pode ser a data da assinatura ou outra determinada por um TA).")?>:
	            	<INPUT type="text" 
	            	       id="<?=voContratoInfo::$nmAtrDtBaseReajuste?>" 
	            	       name="<?=voContratoInfo::$nmAtrDtBaseReajuste?>" 
	            			value="<?php echo(getData($vo->dtBaseReajuste));?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"
	            			>	            	
	            	<?php 
	            	$comboIndiceReajuste = new select(dominioIndiceReajuste::getColecao());
	            	echo "| Índice.Reajuste: " . $comboIndiceReajuste->getHtmlCombo(voContratoInfo::$nmAtrIndiceReajuste,voContratoInfo::$nmAtrIndiceReajuste, $vo->indiceReajuste, true, "camponaoobrigatorio", false, " onChange='' required ");
	            	?>
	            	<BR>
	            	<?php
	            	echo getTextoHTMLTagMouseOver("Dt.LIMITE.Contratação", "Data limite para contratação. Soma do prazo limite do edital com a data da proposta de preços OU data fim de vigência da ARP OU outra data informada.") . ":";
	            	?>
	            	<INPUT type="text" 
	            	       id="<?=$nmAtrDtLimiteContrato?>" 
	            	       name="<?=$nmAtrDtLimiteContrato?>" 
	            			value="<?php echo(getData($vo->dtLimiteContrato));?>"
	            			onkeyup="formatarCampoData(this, event, false);"		            		 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"
	            			required>	 
	            			
	            	<?=getTextoHTMLTagMouseOver("Prazo", "Utilize o prazo para somar na data da proposta de preços e obter a data LIMITE da contratação.") . ":"?>
	            	<INPUT type="text" 
            	       id="<?=$nmatrPrazoDias?>" 
            	       name="<?=$nmatrPrazoDias?>" 
            			value="" 
            			onBlur="setaCampoDataAvancandoDias(getElementByIdValido('<?=$nmAtrDtLimiteContrato?>'), getElementByIdValido('<?=$nmatribuDataProposta?>').value, this.value);"
            			class="camponaoobrigatorio" 
            			size="4">
            			(dias aprox.)
            			<br>	            			           	
				</TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Gestor/Fiscal:</TH>
	            <TD class="campoformulario" nowrap colspan=3>
	            	<?php
	            	$cdPessoaGestor = voContratoInfo::$nmAtrCdPessoaGestor;
	            	$cdPessoaFiscal = voContratoInfo::$nmAtrCdPessoaFiscal;
	            	$mailgestor = $colecao[filtroManterContratoInfo::$NmColEmailGestor];
	            	if(isAtributoValido($mailgestor)){
	            	    $arrayMail = explode("@", $mailgestor);
	            	    if(sizeof($arrayMail)>1){
	            	        $orgaomailgestor = $arrayMail[1];
	            	        $arrayMail = explode(".", $orgaomailgestor);
	            	        $orgaomailgestor = $arrayMail[0];
	            	        $orgaomailgestor = strtolower($orgaomailgestor);
	            	        if(isAtributoValido($orgaomailgestor) && $orgaomailgestor != "sefaz"){
	            	            $valueindicadorInter = "S";
	            	        }
	            	    }
	            	}
	            	echo getInputHidden($idCampoIndicacaoInterveniencia, $idCampoIndicacaoInterveniencia, $valueindicadorInter);
	            	?>
                    Código:<INPUT type="text" id="<?=$cdPessoaGestor?>" name="<?=$cdPessoaGestor?>" value="<?=complementarCharAEsquerda($colecao[voContratoInfo::$nmAtrCdPessoaGestor], "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
                    Nome: <INPUT type="text" id="<?=voContratoInfo::$IDREQNmPessoaGestor?>" name="<?=voContratoInfo::$IDREQNmPessoaGestor?>" value="<?=$colecao[voContratoInfo::$IDREQNmPessoaGestor]?>"   class="camporeadonly" size="30" readonly>
                    <?php                     
                    $linkpessoa = "../" . vopessoa::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR;                    
                    echo getLinkPesquisaJS($linkpessoa, "setDadosPessoaAConsultar('$cdPessoaGestor');");                   
                    $nmCamposDocApagar = array(
                    		voContratoInfo::$nmAtrCdPessoaGestor,
                    		voContratoInfo::$IDREQNmPessoaGestor,
                    );
                    echo getBorracha($nmCamposDocApagar, ""). getTextoHTMLNegrito("GESTOR"); 
                    ?>
                    <BR>Código:<INPUT type="text" id="<?=voContratoInfo::$nmAtrCdPessoaFiscal?>" name="<?=voContratoInfo::$nmAtrCdPessoaFiscal?>" value="<?=complementarCharAEsquerda($colecao[voContratoInfo::$nmAtrCdPessoaFiscal], "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
                    Nome: <INPUT type="text" id="<?=voContratoInfo::$IDREQNmPessoaFiscal?>" name="<?=voContratoInfo::$IDREQNmPessoaFiscal?>" value="<?=$colecao[voContratoInfo::$IDREQNmPessoaFiscal]?>"   class="camporeadonly" size="30" readonly>
                    <?php 
                    echo getLinkPesquisaJS($linkpessoa, "setDadosPessoaAConsultar('$cdPessoaFiscal');");
                    $nmCamposDocApagar = array(
                    		voContratoInfo::$nmAtrCdPessoaFiscal,
                    		voContratoInfo::$IDREQNmPessoaFiscal,
                    );
                    echo getBorracha($nmCamposDocApagar, "") . getTextoHTMLNegrito("FISCAL"); 

                $msgVariosEmails = voMensageria::$MSG_INCLUSAO_VARIOS_EMAILS;
                $nminputEmailsAlternativos = voContratoInfo::$nmAtrEmailsAlternativosGestao;
                
                echo getInputHidden(voContratoInfo::$IDREQInConsultaDadosPessoa, voContratoInfo::$IDREQInConsultaDadosPessoa);
                ?>
                <br>Emails.Alternativos GESTOR/FISCAL:
                <INPUT type="text" onKeyUp="validarCampoTexto(this,100);" id="<?=$nminputEmailsAlternativos?>" name="<?=$nminputEmailsAlternativos?>"  value="<?php echo($vo->emailsAlternativosGestao);?>" <?=getMsgPadraoInputText($msgVariosEmails);?> class="camponaoobrigatorio" size="50" required>                
                <?php
                echo getTextoHTMLTagMouseOver("", $msgVariosEmails);
                echo getDivHtmlAreaTransferencia("copiar.lista.email", $nminputEmailsAlternativos);
                ?>               
	            </TD>
	            </TR>
	            <TR>
	            <TH class="campoformulario" width="1%" nowrap>Sistemas.Externos:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            echo getComponenteCamposSisteasExternos($vo);
	            $obs = $vo->obs;
				?>
	            </TD>
	            </TR>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Observação:</TH>
	            <TD class="campoformulario" colspan="3">
	            <textarea rows="5" cols="80" id="<?=voContratoInfo::$nmAtrObs?>" name="<?=voContratoInfo::$nmAtrObs?>" class="camponaoobrigatorio"><?=$obs?></textarea>
	            <br>
	            <?php
	           	$pArrayCamposResponsabilidade = array(
	           	        voContratoInfo::$nmAtrProcLicitatorio,
	           	        voContratoInfo::$nmAtrInEstudoTecnicoSAD,
	           	        voContratoInfo::$nmAtrInEscopo,
	           	        voContratoInfo::$nmAtrInSeraProrrogado,
	           	        voContratoInfo::$nmAtrCdClassificacao,
	           	        voContratoInfo::$nmAtrInMaoDeObra,
	           	        voContratoInfo::$nmAtrDtProposta,
	           	        voContratoInfo::$nmAtrDtLimiteContratacao,
	           	        voContratoInfo::$nmAtrCdContratoEfisco,
	           	        voContratoInfo::$nmAtrContratoPEIntegrado,
	           	        voContratoInfo::$nmAtrInPrazoProrrogacao,
	           	        voContratoInfo::$nmAtrIndiceReajuste,
	           	        voContratoInfo::$nmAtrCdPlContratacaoRemessaTCE,
	           	        voContratoInfo::$nmAtrEmailsAlternativosGestao,
	           	        voContratoInfo::$nmAtrPlContratacaoPNCP,
	           	        getIdTelaCampoHiddenComCheckBox(voContratoInfo::$nmAtrPlContratacaoPNCP),
	           	        voContratoInfo::$nmAtrContratoPNCP,
	           	        voContratoInfo::$nmAtrCdClasseObjeto
	           	);
	           	echo getInputCampoCheckResponsabilidade($pArrayCamposResponsabilidade);	           	
	           	?>	            
				</TD>
	        </TR>	        
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;</DIV>
	</TD>
</TR>        	        	
	        <?php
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
	tratarExcecaoHTML($ex, $vo);
}
?>
