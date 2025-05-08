<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	//$vo = new voContratoEvento();
	$vo = new voContratoConsumoItem();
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
		//varDumpAdmin($vo);
		$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

		$dbprocesso = $vo->dbprocesso;
		$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
		$vo->getDadosBanco($colecao);

		$voContrato = new vocontrato();
		$voContrato->getDadosBanco($colecao);

		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ALTERAR ";
	}

	$titulo = $vo->getTituloJSP();
	$titulo = $nmFuncao . $titulo;
	setCabecalho($titulo);
	
	$idTextDescricao = "teste_descricao";
	
	$idCampoCarac =  voContratoConsumoItem::$nmAtrInCaracteristicas;
	$nmCampoCaracteristicasHtml = $idCampoCarac ."[]";	

	?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	var campoCdContrato = getElementByIdValido("<?=vocontrato::$nmAtrCdContrato?>");
	var campoFileImportacao = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM?>");
	var isImportacao = campoFileImportacao != null && campoFileImportacao.value != "";
	
	if(campoCdContrato == null){
		exibirMensagem("Selecione o contrato!");
		return false;
	}else if(!isCampoNumericoValido(campoCdContrato, true)){
		return false;
	}

	var nmCampoCaracteristicas = "<?=$nmCampoCaracteristicasHtml?>";
	if(!isCheckBoxSelecionado(nmCampoCaracteristicas, true)){
		exibirMensagem("Selecione pelo menos um item 'Características'.");		
		return false;		
	}
	
	if(!isImportacao){
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoConsumoItem::$nmAtrVlConsumo?>, 
				4, true, 0.00)){
			return false;
		}
		
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoConsumoItem::$nmAtrQtd?>, 
				4, true, 0.00)){
			return false;
		}
	
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoEventoItem::$nmAtrFator?>, 
				4, true, 0.00)){
			return false;
		}
	
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoEventoItem::$nmAtrVlUnitario?>, 
				4, true, 0.00)){
			return false;
		}
	}
	

	return true;
}

function cancelar() {
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {
	try{
		if(!isFormularioValido())
			return false;

		return confirm("Confirmar Alteracoes?");
	}catch(ex){
		exibirMensagem(ex);
		return false;
	}	
}

<?php
$nmVariavelJS = "colecaoTpContratoEventoAcrescimo";
echo getColecaoComoVariavelJS(array_keys(dominioTipoContratoEvento::getColecaoAcrescimoSupressao()), $nmVariavelJS, false, false);
?>

function modificarItem(pNmCampoAAlterar, campoVlModificacao){
	var campoVlItem = getElementByIdValido(pNmCampoAAlterar);
	var campoTpEvento = getElementByIdValido("<?=voContratoEvento::$nmAtrTp?>");
	var vlModificacao = null;
	vlItem = getValorCampoMoedaComoNumeroValido(campoVlItem);

	if(campoTpEvento == null){
		exibirMensagem("Indique o tipo de evento.");
		campoVlModificacao.value = "";
		return;
	}
	
	if(vlItem <=0){
		exibirMensagem("Indique o valor do item a ser modificado.");
		campoVlModificacao.value = "";
		campoVlItem.focus();
		return;
	}

	var tpEvento = parseInt(campoTpEvento.value);
	var isAcresSupre = <?=$nmVariavelJS?>.indexOf(tpEvento) != -1;
	var isSupressao = <?=dominioTipoDemandaContrato::$CD_TIPO_SUPRESSAO?> == tpEvento;
	if(isAcresSupre && campoVlModificacao != null){
		vlModificacao = getValorCampoMoedaComoNumeroValido(campoVlModificacao);
		if(isSupressao){
			vlModificacao = vlModificacao*(-1);
		}
		
		vlItem = vlItem + vlModificacao;
		setValorCampoMoedaComSeparadorMilhar(campoVlItem, vlItem, 4);

		getValorItem(campoVlItem);
	}	
}

function modificarValorItem(){	
	var campoVlModificacao = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_VlModificacao?>");	
	modificarItem("<?=voContratoEventoItem::$nmAtrVlItem?>", campoVlModificacao);
}

function getValorItemGlosa(){
	var campoVlGlosa = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrVlPercGlosa?>");
	var campoVlItem = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrVlConsumo?>");
	var campoChekcGlosa = getElementByIdValido("<?=voContratoConsumoItem::$ID_REQ_InAplicarGlosa?>");	
	var vlpercglosa = getValorCampoMoedaComoNumeroValido(campoVlGlosa);
	var isAplicarGlosa = campoChekcGlosa != null && campoChekcGlosa.checked && vlpercglosa>0;	
	/*alert(campoChekcGlosa != null);
	alert(campoChekcGlosa.checked);
	alert(vlpercglosa>0);*/
	
	if(isAplicarGlosa){		
		var vl = getValorCampoMoedaComoNumeroValido(campoVlItem);
		vl = vl*(1-(vlpercglosa/100));
		setValorCampoMoedaComSeparadorMilhar(campoVlItem, vl, 4);
		getValorItem(campoVlItem);		
		exibirMensagem("Glosa aplicada em "+campoVlGlosa.value+"%.");
	}
}

function getValorItem(pCampo){	
	//var isUsarSaldoLivre = isItemCheckBoxSelecionado("<?=$nmCampoCaracteristicasHtml?>", "<?=dominioCaracteristicasContratoConsumo::$CD_SALDO_LIVRE_FATURA?>");
	//alert("usar saldo livre " + isUsarSaldoLivre);
	var nmCampoTipoEvento = "<?=voContratoEvento::$nmAtrTp?>";
	var pArray = ["<?=voContratoEventoItem::$nmAtrVlUnitario?>",
			"<?=voContratoConsumoItem::$nmAtrQtd?>",
			"<?=voContratoEventoItem::$nmAtrFator?>",
			"<?=voContratoConsumoItem::$nmAtrVlConsumo?>",
			nmCampoTipoEvento];

	var retorno = 0;
	var campoTpContratoEvento = getElementByIdValido(nmCampoTipoEvento);

	var campoCheckAtualizar = getElementByIdValido("<?=voContratoConsumoItem::$ID_REQ_InAtualizarValor?>");	
	var calcular = campoTpContratoEvento != null && campoCheckAtualizar.checked;	
	if(calcular){
		var isAcresSupre = <?=$nmVariavelJS?>.indexOf(campoTpContratoEvento.value) != -1;
		pArray[5] = isAcresSupre;
		pArray[6] = true;
		retorno = getValorContratoEventoItem(pArray, pCampo, <?=$nmVariavelJS?>);
	}
	//alert(isReajuste); 	
	return retorno;	
}

function getChaveVOContratoEvento(){
	var retorno = null;
	var campoTipoContrato = getElementByIdValido("<?=vocontrato::$nmAtrTipoContrato?>");
	if(campoTipoContrato != null){
		//presume-se que os outros tambem sao validos
		var tipoContrato = campoTipoContrato.value;	
		var cdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>.value;
		var anoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>.value;	
		var cdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>.value;
		var sqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>.value;
		var sq = document.frm_principal.<?=voContratoEvento::$nmAtrSq?>.value;
		var tp = document.frm_principal.<?=voContratoEvento::$nmAtrTp?>.value;
		
		retorno =  
			sq + '<?=CAMPO_SEPARADOR?>' 
			+ tp + '<?=CAMPO_SEPARADOR?>' 
			+ anoContrato + '<?=CAMPO_SEPARADOR?>' 
			+ cdContrato + '<?=CAMPO_SEPARADOR?>' 
			+ tipoContrato + '<?=CAMPO_SEPARADOR?>' 
			+ cdEspecie + '<?=CAMPO_SEPARADOR?>' 
			+ sqEspecie;
	}
	
	return retorno;
}

function carregaDadosContratoEvento(chave){	
	if( chave != ""){		
		//vai no ajax
		getDadosPorChaveGenerica(chave, "../" + "<?=voContratoEventoItem::getNmTabela()?>" + "/campoDadosContratoEvento.php", "<?=voContratoEventoItem::$NmDivDadosContratoEvento?>");
	}
}

function copiaDadosContratoEventoItem(){
	var campoValoresItemBanco = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_ValoresItemBanco?>");
	if(campoValoresItemBanco != null){
		var valores = campoValoresItemBanco.value;
		var arrayValores = valores.split("*");

		var campoQtd = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrQtd?>");
		var campoVlUnitario = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlUnitario?>");
		var campoFator = getElementByIdValido("<?=voContratoEventoItem::$nmAtrFator?>");
		var campoVlItem = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrVlConsumo?>");

		setValorCampoMoedaComSeparadorMilhar(campoQtd, arrayValores[0], 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlUnitario, arrayValores[1], 4);
		setValorCampoMoedaComSeparadorMilhar(campoFator, arrayValores[2], 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlItem, arrayValores[3], 4); 
	}else{
		//exibirMensagem("Item não carregado!");
		limparCamposItem();
	}
}

function limparCamposItem(){
	var campoQtd = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrQtd?>");
	var campoVlUnitario = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlUnitario?>");
	var campoFator = getElementByIdValido("<?=voContratoEventoItem::$nmAtrFator?>");
	var campoVlItem = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrVlConsumo?>");

	campoQtd.value = "0,00";
	campoVlUnitario.value = "0,00";
	campoFator.value = "0,00";
	campoVlItem.value = "0,00";
}

function formatarProjeto(){
	var campoProjeto = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrCdItemNivel2?>");
	var projeto = completarNumeroComZerosEsquerda(campoProjeto.value,2);
	var campoInArea = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrInArea?>");
	var campoData = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrDtReferencia?>");
	var data = "<?=getDataHoje()?>";
	if(campoData != null && isAtributoValido(campoData.value)){
		data = campoData.value;
	}
	var inArea = campoInArea.value;
	var isAreaFIM = inArea == <?=dominioAreaSEFAZ::$IN_AREA_FIM?>;

	var nmCampoCaracteristicas = "<?=$nmCampoCaracteristicasHtml?>";	
	var strColecaoProjetos = "<?=getArrayComoStringCampoSeparador(dominioProjetosCentralIT::getColecaoSustentacao())?>";

	//combinou-se que somente a partir de setembro é que a sustentacao daria pelo tesouro
	var isSustentacaoTesouro = isDataMaiorOuIgual("01/09/2024",data, true);
	//alert(isSustentacaoTesouro);

	var marcar = isSustentacaoTesouro && strColecaoProjetos.indexOf(projeto) != -1;
	/*alert(isSustentacaoTesouro); 
	alert(marcar);*/

	marcarUmCheckBoxNameId(nmCampoCaracteristicas, "<?=dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO?>", marcar);
	marcarUmCheckBoxNameId(nmCampoCaracteristicas, "<?=dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO?>", !marcar);
}

function carregaDadosContratoEventoItem(){
	var campoSqLote = getElementByIdValido("<?=voContratoEventoItem::$nmAtrSqLote?>");
	var campoitem = getElementByIdValido("<?=voContratoEventoItem::$nmAtrCdItem?>");
	var campoSqContratoEvento = getElementByIdValido("<?=voContratoEvento::$nmAtrSq?>");
	var campoVlUnitario = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlUnitario?>");
	var campoDtReferencia = getElementByIdValido("<?=voContratoEvento::$nmAtrDtReferencia?>");
	var campotpDoc = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrTpDoc?>");
	var campoInEscopo = getElementByIdValido("<?=voContratoInfo::$nmAtrInEscopo?>");
	var campoNumDoc = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrNumDoc?>");
	var campoProjeto = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrCdItemNivel2?>");
	var campoInArea = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrInArea?>");
	var inArea = campoInArea.value;

	var campoAutorizacao = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao?>");
	var inAutorizacao = campoAutorizacao.value;

	var campoCaracteristicas = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrInCaracteristicas?>");
	var inCaracter = retornarValoresCheckBoxesSelecionadosComoString("<?=$nmCampoCaracteristicasHtml?>",true);
	//alert(inCaracter);

	var campoSq = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrSq?>");
	var sq = null;
	if(campoSq != null){
		sq = campoSq.value;
	}	
	
	var numprojeto = null;
	if(campoProjeto != null){
		numprojeto = campoProjeto.value;
	}
	//var vlUnitario = getValorCampoMoedaComoNumeroValido(campoVlUnitario);

	var sqLote = 1;
	var vlUnitario = campoVlUnitario.value;
	var vlUnitarioNum = parseFloat(campoVlUnitario.value);	
	var dtReferencia = null;
	if(campoDtReferencia !== null){
		dtReferencia = campoDtReferencia.value;
	}
	var numdoc = null;
	if(campoNumDoc !== null){
		numdoc = campoNumDoc.value;
	}

	var item = null;

	if(!(campoSqContratoEvento != null && campoSqContratoEvento.value != "")){
		exibirMensagem("Selecione o evento!");
		campoitem.value = "";
		return; 
	}

	var chaveContratoEvento = getChaveVOContratoEvento();
	chaveContratoEvento = chaveContratoEvento.replaceAll("*", "@");

	var tpDoc = campotpDoc.value;
	if(!isCampoSelectValido(campotpDoc, false, true)){
		campoitem.value = "";
		campoSqLote.value = "";
		return;
	}

	if(campoitem != null){
		item = campoitem.value; 
	}

	if(campoSqLote.value != null && campoSqLote.value != ""){
		sqLote = campoSqLote.value;
	}
	campoSqLote.value = sqLote; 

	if(campoInEscopo == null || !isAtributoValido(campoInEscopo.value)){
		exibirMensagem("Informação de Escopo do contrato é obrigatória!");
		return false;
	}
	var isTpDocOS = tpDoc == "OS";
	var campoGlosa = getElementByIdValido("<?=voContratoConsumoItem::$nmAtrVlPercGlosa?>");
	if(campoGlosa != null){
		habilitarCampoElementoMais(campoGlosa, !isTpDocOS, false, !isTpDocOS);
	}
	var inEscopo = campoInEscopo.value;
	var separador = "<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>";
	if( item != null && item != ""){
		
		item = sqLote + separador + item + separador + chaveContratoEvento + separador + vlUnitario 
		+ separador + dtReferencia
		+ separador + tpDoc		
		+ separador + inEscopo
		+ separador + numdoc
		+ separador + numprojeto
		+ separador + inArea
		+ separador + sq
		+ separador + inAutorizacao
		+ separador + inCaracter				
		;
		//limparCamposItem();
		//vai no ajax
		getDadosPorChaveGenerica(item, "../" + "<?=voContratoEventoItem::getNmTabela()?>" + "/campoDadosContratoEventoItem.php", "<?=voContratoEventoItem::$NmDivDadosContratoEventoItem?>", copiaDadosContratoEventoItem);		
		//copiaDadosContratoEventoItem();
	}
}

function transferirDadosEvento(sq, tp, ano, cd, tipo, cdEspecie, sqEspecie){
	var campoCdEfisco = document.frm_principal.<?=voContratoEventoItem::$nmAtrCdItem?>;

	var str = sq 
	+ '<?=CAMPO_SEPARADOR?>' + tp
	+ '<?=CAMPO_SEPARADOR?>' + ano
	+ '<?=CAMPO_SEPARADOR?>' + cd
	+ '<?=CAMPO_SEPARADOR?>' + tipo
	+ '<?=CAMPO_SEPARADOR?>' + cdEspecie
	+ '<?=CAMPO_SEPARADOR?>' + sqEspecie
	;
	carregaDadosContratoEvento(str);
}

function transferirDadosEventoItens(strItensChaves){
	var campoChavesItensImportar = document.frm_principal.<?=voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO?>;
	var campoDescricaoChavesItens = document.frm_principal.<?=$idTextDescricao?>;
	
	campoChavesItensImportar.value = strItensChaves;
	if(strItensChaves != null && strItensChaves != ""){
		var arrayItens = strItensChaves.split(CD_CAMPO_SEPARADOR_AUX);
		var strDescricao = "";
		for (var i=0;i<arrayItens.length;i++){
			var strItem = arrayItens[i];
			var arrayItem = strItem.split(CD_CAMPO_SEPARADOR);
			strDescricao += arrayItem[0] + ",";			
		}
		
		campoDescricaoChavesItens.value = strDescricao;
		exibirMensagem("Importação realizada com sucesso. Clique em confirmar para gravar a importação.");
		habilitarCamposItem(false);
	}else{
		exibirMensagem("Importação falhou.");
	}	
}

function habilitarCamposItem(habilitar=true){
	var pColecaoNmObjetosFormContrato = new Array(
			"<?=voContratoEventoItem::$nmAtrCdItem?>",
			"<?=voContratoEventoItem::$nmAtrSqLote?>",
			"<?=voContratoEventoItem::$nmAtrFator?>",
			"<?=voContratoEventoItem::$nmAtrVlUnitario?>",
			"<?=voContratoConsumoItem::$nmAtrQtd?>",
			"<?=voContratoConsumoItem::$nmAtrVlConsumo?>",
			"<?=voContratoConsumoItem::$nmAtrDtReferencia?>",
			"<?=voContratoConsumoItem::$nmAtrNumDoc?>",
			"<?=voContratoConsumoItem::$nmAtrIdDocSEI?>",
			"<?=voContratoConsumoItem::$nmAtrTpDoc?>",
			"<?=voContratoConsumoItem::$nmAtrCdItemNivel2?>",
			"<?=voContratoConsumoItem::$nmAtrInArea?>"
			);

	habilitarCamposPorNome(pColecaoNmObjetosFormContrato, habilitar);
}

function validaImportacao(pCampo){
	var campoFile = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM?>");

	if(campoFile.value != ""){
		var extensao = getExtensaoDocumentoUpload(campoFile.value);
		if(!(extensao == ".xlsx" || extensao == ".xls")){
			exibirMensagem("Tipo de arquivo não permitido!");
			campoFile.value = "";
			return;
		}else{
			habilitarCamposItem(false);
		}
	}else{
		habilitarCamposItem(true);
	}
}

function abrirTelaContratoEvento(){
	var link = "<?= "../" . voContratoEvento::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA 
	. "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR
	. "&datahoje=S&" . constantes::$ID_REQ_VO_ID ."=" . voContratoConsumoItem::getNmTabela()?>";
	abrirJanelaAuxiliar(link,true, false, false);	
}

/*function abrirTelaContratoEventoItens(){
	var link = "<?= "../" . voContratoEventoItem::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR. "&datahoje=S";?>";
	abrirJanelaAuxiliar(link,true, false, false);	
}*/

function iniciar(){
	//carregaDadosContrato();
	//formataForm(false);
	//getValorItem();
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" enctype="multipart/form-data" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">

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
		<?php
		$idChavesItensImportar = voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO;
		echo getInputHidden($idChavesItensImportar, $idChavesItensImportar);
		
		$nmclass = $strhtmlClass = "camponaoobrigatorio";
		$jscomplementar = $strhtmlChave = "required";
		if($isInclusao){			
			echo "&nbsp;<b>Selecionar Termo</b>: " . getBotaoIncluirJanelaAuxiliarJS("bttItens","Termo(Evento)" , "onClick=\" javascript:abrirTelaContratoEvento(); \" ", true);		
		?>
	        <TR>
	            <TH class="campoformulario" colspan=4>
	            <div id="<?=voContratoEventoItem::$NmDivDadosContratoEvento?>">
	            	Selecione o termo a que se refere a alteração de valores do contrato...
                </div>	            
	            </TH>
	        </TR>
		<?php 
		}else{
			$nmclass = "camporeadonly";
			$jscomplementar = "readonly";
				
			echo getInputHidden(voContratoConsumoItem::$nmAtrSq, voContratoConsumoItem::$nmAtrSq, $vo->sq);						
		?>
		   <TR>
            <TH class="campoformulario" colspan=4>
		<?php		
		echo getDadosContratoEvento(null, $vo->vocontratoeventoitem->vocontratoevento);
		}
		?>
			</TD>
			</TR>		        
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">Dados do consumo:</DIV>
	</TD>
</TR>
		<TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Doc:</TH>
            <TD class="campoformulario" colspan=3>
            <?php            
            $combo = new select(dominioTpDocConsumo::getColecao());
			echo "TipoDoc.: ". $combo->getHtmlCombo(voContratoConsumoItem::$nmAtrTpDoc, voContratoConsumoItem::$nmAtrTpDoc, $vo->tpDoc, true, "campoobrigatorio", false, " onChange='carregaDadosContratoEventoItem();'");
			
			$combo = new select(dominioAreaSEFAZ::getColecao());
			echo "|Área: ". $combo->getHtmlCombo(voContratoConsumoItem::$nmAtrInArea, voContratoConsumoItem::$nmAtrInArea, $vo->inArea, true, "camponaoobrigatorio", false
					, " onChange=\"getElementByIdValido('".voContratoEventoItem::$nmAtrSqLote."').value=this.value;formatarProjeto();carregaDadosContratoEventoItem();\" required");
				
			echo "|" . getTextoHTMLTagMouseOver(" Num.DOC:", "Número da fatura/OS.");
			echo getInputText(voContratoConsumoItem::$nmAtrNumDoc, voContratoConsumoItem::$nmAtrNumDoc, $vo->numDoc, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, 4, null
					, " onChange='carregaDadosContratoEventoItem();' onkeyup='validarCampoNumericoPositivo(this);'");	
			
			$combo = new select(dominioProjetosCentralIT::getColecao());
			echo "|Projeto: ". $combo->getHtmlCombo(voContratoConsumoItem::$nmAtrCdItemNivel2, voContratoConsumoItem::$nmAtrCdItemNivel2, $vo->cdItemNivel2, true, "campoobrigatorio"
					, false, " onChange='formatarProjeto();carregaDadosContratoEventoItem();'");				
			?>
            </TD>            
        </TR>        	        	        
		<TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Cd.Efisco:</TH>
            <TD class="campoformulario" colspan=3>
            <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrCdItem?>" name="<?=voContratoEventoItem::$nmAtrCdItem?>"  
            value="<?php echo($vo->vocontratoeventoitem->cdItem);?>"
            class="<?=$nmclass?>" size="12" <?=$jscomplementar?>
            onkeyup="validarCampoNumericoPositivoAux(this);"
            onChange="carregaDadosContratoEventoItem();"
            >
            <?=getTextoHTMLTagMouseOver("Lote", "Se assim desejar, indique o número do lote.")?>: 
            <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrSqLote?>" name="<?=voContratoEventoItem::$nmAtrSqLote?>"  
            value="<?php echo($vo->vocontratoeventoitem->sqLote);?>" 
            class="campoobrigatorio" size="3"
            required
            onkeyup="validarCampoNumericoPositivo(this);"
            onChange="carregaDadosContratoEventoItem();"
            >
            <?php            
            include_once(caminho_util. "dominioSimNao.php");
            $comboSimNao = new select(dominioSimNao::getColecao());            
            echo " Autorização de saldo extra?: " 
				. $comboSimNao->getHtmlCombo(voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao,voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao
						, $vo->inAutorizacaoSaldo, true, "camponaoobrigatorio", false, "onChange='carregaDadosContratoEventoItem();'");   
            
				$javaScript = "carregaDadosContratoEventoItem();";
				
				$varIdsExcludentesFonteRecurso = "varIdsExcludentesFonteRecurso";
				$varHTMLJSFonteRecurso = getTagHtmlJavaScript(getColecaoComoVariavelJS(dominioCaracteristicasContratoConsumo::getColecaoFonteRecurso(),
						$varIdsExcludentesFonteRecurso));
					
				$jsIdsExcludentesFonteRecurso = "marcarCheckBoxesExcludentesPorColecao(this,'".$nmCampoCaracteristicasHtml."',$varIdsExcludentesFonteRecurso);";
				$javaScript = $jsIdsExcludentesFonteRecurso . $javaScript;
				
				$arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasContratoConsumo::getColecao(), 1, false, $javaScript, false, " ");
				$arrayParamCarac[12] = true;
				$arrayParamCarac[19] = "Características";
								
				echo $varHTMLJSFonteRecurso . dominioCaracteristicasContratoConsumo::getHtmlChecksBoxArray($arrayParamCarac);
				
            ?>            
            <div id="<?=voContratoEventoItem::$NmDivDadosContratoEventoItem?>">
            </div>                       
            </TD>            
        </TR>        	        	        
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Quantidade:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoConsumoItem::$nmAtrQtd?>" name="<?=voContratoConsumoItem::$nmAtrQtd?>"  value="<?=getMoeda($vo->qtd);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);" 
           	onBlur="getValorItem(this);"
            class="camponaoobrigatorioalinhadodireita" size="12" required>
            <?php 
            echo getCheckBoxBoolean(voContratoConsumoItem::$ID_REQ_InAtualizarValor, voContratoConsumoItem::$ID_REQ_InAtualizarValor, "", true, " onClick='getValorItem(document.frm_principal.".voContratoConsumoItem::$nmAtrVlConsumo.")' ", "Atualizar.Valor");
            echo " (Conforme estipulado quando da formalização do 3 TA de prorrogação, em reunião de planejamento, sobre os valores comprometidos.)";
            ?>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Vl.Unitário:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEventoItem::$nmAtrVlUnitario?>" name="<?=voContratoEventoItem::$nmAtrVlUnitario?>"  value="<?=getMoeda($vo->vocontratoeventoitem->vlUnitario,4);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);" 
            class="camporeadonlyalinhadodireita" size="15" readonly>
            </TD>
        </TR>
        <TR>	
			<TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Fator", "É a qts de vezes que o valor unitario deve ser multiplicado para ter o valor final do item. Se o valor unitario é mensal, o fator passa a ser a qtd de meses.")?>:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEventoItem::$nmAtrFator?>" name="<?=voContratoEventoItem::$nmAtrFator?>"  value="<?=getMoeda($vo->vocontratoeventoitem->fator);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"            
            class="camporeadonlyalinhadodireita" size="15" readonly>
            </TD>
        </TR>
        <TR>	
			<TH class="campoformulario" nowrap>Valor:</TH>
            <TD class="campoformulario" colspan="3">
            <INPUT type="text" id="<?=voContratoConsumoItem::$nmAtrVlConsumo?>" name="<?=voContratoConsumoItem::$nmAtrVlConsumo?>"  value="<?=getMoeda($vo->vlConsumo,2);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onChange ="getValorItemGlosa();getValorItem(this);"             
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            
            |Glosa <INPUT type="text" id="<?=voContratoConsumoItem::$nmAtrVlPercGlosa?>" name="<?=voContratoConsumoItem::$nmAtrVlPercGlosa?>"  value="<?=getMoeda($vo->vlPercGlosa,2);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);"
            onChange ="getValorItemGlosa()"             
            class="camponaoobrigatorioalinhadodireita" size="15">(%)                        
            <?php 
            echo getCheckBoxBoolean(voContratoConsumoItem::$ID_REQ_InAplicarGlosa, voContratoConsumoItem::$ID_REQ_InAplicarGlosa, "", true, " onClick='getValorItemGlosa()' ", "Aplicar.glosa");
            $nmCamposItem = array(
            		voContratoEventoItem::$nmAtrCdItem,
            		voContratoEventoItem::$nmAtrQtd,
            		voContratoEventoItem::$nmAtrVlUnitario,
            		voContratoEventoItem::$nmAtrFator,
            		voContratoEventoItem::$nmAtrVlItem,
            		voContratoConsumoItem::$nmAtrVlPercGlosa,
            		voContratoConsumoItem::$nmAtrVlConsumo,
            );
            
				echo getBorracha($nmCamposItem);
			?>            
            </TD>
        </TR>
		<TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Geral:</TH>
            <TD class="campoformulario" colspan=3>
            <?php 				
			echo getTextoHTMLTagMouseOver(" Doc.SEI:", "Id.Documento do SEI que registra a operação.");
            ?> 
            <INPUT type="text" id="<?=voContratoConsumoItem::$nmAtrIdDocSEI?>" name="<?=voContratoConsumoItem::$nmAtrIdDocSEI?>"  
            value="<?php echo($vo->idDocSEI);?>"
            class="<?=constantes::$CD_CLASS_CAMPO_OBRIGATORIO?>" size="12" required
            onkeyup="validarCampoNumericoPositivo(this);"            
            >
            <?="Data" . ": " . getInputTextData(voContratoConsumoItem::$nmAtrDtReferencia, voContratoConsumoItem::$nmAtrDtReferencia, getData($vo->dtReferencia), constantes::$CD_CLASS_CAMPO_OBRIGATORIO)?>            
            </TD>            
        </TR> 
        <TR>
	            <TH class="campoformulario" nowrap width="1%">Observação:</TH>
	            <TD class="campoformulario" colspan="3"><textarea rows="3" cols="70" id="<?=voContratoConsumoItem::$nmAtrObs?>" name="<?=voContratoConsumoItem::$nmAtrObs?>" 
	            class="camponaoobrigatorio"><?=$vo->obs?></textarea>
	            <SCRIPT language="JavaScript" type="text/javascript">
	            	colecaoIDCamposRequiredTramitacao = [
	            		"<?=voContratoConsumoItem::$nmAtrIdDocSEI?>"
	            		];
	            </SCRIPT>
	            <br><INPUT type="checkbox" id="checkResponsabilidade" name="checkResponsabilidade" value="" onClick="validaFormRequiredCheckBox(this, colecaoIDCamposRequiredTramitacao);"> 
	            <?=getTextoHTMLNegrito(voMensageria::$DS_RESPONSABILIDADE_CAMPO_OBR)?>	            
				</TD>
	    </TR>        
    <?php 
	if($isInclusao){
	?>
		<TR>
			<TD halign="left" colspan="4">
			<DIV class="textoseparadorgrupocampos">&nbsp;Ou...</DIV>
			</TD>
		</TR>
		<TR>
			<TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Arquivo.Importação", "Usar SOMENTE para incluir vários itens em planilha.")?>:</TH>
		    <TD class="campoformulario" colspan=3>
		    <?php 
		    $jsUpload = "validaImportacao(this);";
		    $borrachaUpload = getBorracha(array(voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM),$jsUpload);
		    echo getInputFile(voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM, voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM, "onChange='$jsUpload'") . "$borrachaUpload<br>";
			echo "|Utilizar o formato ao lado ".getLinkTexto("modelo.planilha", "../../Documentos/MODELOS/" . voContratoEventoItem::$NM_PLANILHA_MODELO_ITENS)?>
		    </TD>
		</TR>
    <?php 
	}
	?>		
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
							<?=getBotoesRodapeManter();?>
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
