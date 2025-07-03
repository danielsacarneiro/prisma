<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	//$vo = new voContratoEvento();
	$vo = new voContratoEventoItem();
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
	var campoChavesItensImportar = document.frm_principal.<?=voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO?>;
	
	var isImportacaoChaves = campoChavesItensImportar != null && campoChavesItensImportar.value != "";
	var isImportacaoPlanilha = campoFileImportacao != null && campoFileImportacao.value != "";
	if(isImportacaoPlanilha){
		limpaChavesImportadas();
	}
	var isImportacao = isImportacaoPlanilha || isImportacaoChaves;
	//alert(isImportacao);
	
	if(campoCdContrato == null){
		exibirMensagem("Selecione o contrato!");
		return false;
	}else if(!isCampoNumericoValido(campoCdContrato, true)){
		return false;
	}

	if(!isImportacao){
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoEventoItem::$nmAtrVlUnitario?>, 
				4, true, 0.00)){
			return false;
		}
		
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoEventoItem::$nmAtrQtd?>, 
				4, true, 0.00)){
			return false;
		}
		
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoEventoItem::$nmAtrVlItem?>, 
				4, true, 0.00)){
			return false;
		}

		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voContratoEventoItem::$nmAtrFator?>, 
				4, true, 0.01)){
			exibirMensagem("Indique o fator para melhor indicação do valor referencial do contrato.");
			return false;
		}				
	}

	return true;
}

function cancelar() {
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {	
	if(!isFormularioValido())
		return false;

	return confirm("Confirmar Alteracoes?");    
}

<?php
$nmVariavelJS = "colecaoTpContratoEventoAcrescimo";
$colecaoAltQtd = array_keys(dominioTipoContratoEvento::getColecaoAcrescimoSupressao());
echo getColecaoComoVariavelJS($colecaoAltQtd, $nmVariavelJS, false, false);

$colecaoAumentoDespesa = array_keys(dominioTipoContratoEvento::getColecaoAumentoDespesa());
//varDumpAdmin($colecaoReajuste);
$nmVariavelJSAumentoDespesa = "colecaoVariavelJSAumentoDespesa";
echo getColecaoComoVariavelJS($colecaoAumentoDespesa, $nmVariavelJSAumentoDespesa, false, false);

$colecaoTodos= array_merge($colecaoAltQtd, $colecaoAumentoDespesa);
//varDumpAdmin($colecaoReajuste);
$nmVariavelJSTodos = "colecaoTpContratoEventoTodos";
echo getColecaoComoVariavelJS($colecaoTodos, $nmVariavelJSTodos, false, false);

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
	var isAltValor = <?=$nmVariavelJSTodos?>.indexOf(tpEvento) != -1;
	var isBaixaValor = <?=$nmVariavelJSAumentoDespesa?>.indexOf(tpEvento) == -1; //se nao encontrar
	if(isAltValor && campoVlModificacao != null){
		vlModificacao = getValorCampoMoedaComoNumeroValido(campoVlModificacao);
		if(isBaixaValor){
			vlModificacao = vlModificacao*(-1);
			exibirMensagem("Reduzindo valor!");
		}else{
			exibirMensagem("Aumentando valor!");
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

function setPercentual(){
	try{
		var campoPercentual = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_VlPercentualAlteracao?>")
		var campoVl = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlItem?>")
		var campoVlBase = getElementByIdValido("<?=getIdCampoBase(voContratoEventoItem::$nmAtrVlItem);?>")
		var vlbase = 0;
		if(campoVlBase != null){
			//percentual so faz sentido qd tem valor base 
			vlbase = parseFloat(campoVlBase.value);
			var vlAlterado = getValorCampoMoedaComoNumeroValido(campoVl);			
			var vlperc = 100*(vlAlterado - vlbase)/vlbase; 
			setValorCampoMoedaComSeparadorMilhar(campoPercentual, vlperc, 8);				
		}
	}catch(exfim){
		//exibirMensagem (exfim.error);
		tratarExcecao(exfim);
	}
}

function getValorItem(pCampo){
	var nmCampoTipoEvento = "<?=voContratoEvento::$nmAtrTp?>";
	var pArray = ["<?=voContratoEventoItem::$nmAtrVlUnitario?>",
			"<?=voContratoEventoItem::$nmAtrQtd?>",
			"<?=voContratoEventoItem::$nmAtrFator?>",
			"<?=voContratoEventoItem::$nmAtrVlItem?>",
			nmCampoTipoEvento];

	var retorno = 0;
	var campoTpContratoEvento = getElementByIdValido(nmCampoTipoEvento);
	if(campoTpContratoEvento != null){
		var isAcresSupre = <?=$nmVariavelJS?>.indexOf(campoTpContratoEvento.value) != -1;
		pArray[5] = isAcresSupre;
		retorno = getValorContratoEventoItem(pArray, pCampo, <?=$nmVariavelJS?>);

		setPercentual();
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
		getDadosPorChaveGenerica(chave, "campoDadosContratoEvento.php", "<?=voContratoEventoItem::$NmDivDadosContratoEvento?>");
	}
}

function copiaDadosContratoEventoItem(){
	var campoValoresItemBanco = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_ValoresItemBanco?>");
	if(campoValoresItemBanco != null){
		var valores = campoValoresItemBanco.value;
		var arrayValores = valores.split("*");

		var campoQtd = getElementByIdValido("<?=voContratoEventoItem::$nmAtrQtd?>");
		var campoVlUnitario = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlUnitario?>");
		var campoFator = getElementByIdValido("<?=voContratoEventoItem::$nmAtrFator?>");
		var campoVlItem = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlItem?>");

		setValorCampoMoedaComSeparadorMilhar(campoQtd, arrayValores[0], 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlUnitario, arrayValores[1], 4);
		setValorCampoMoedaComSeparadorMilhar(campoFator, arrayValores[2], 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlItem, arrayValores[3], 4); 
	}else{
		exibirMensagem("Item não carregado!");
	}
}

function limparCamposItem(){
	var campoQtd = getElementByIdValido("<?=voContratoEventoItem::$nmAtrQtd?>");
	var campoVlUnitario = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlUnitario?>");
	var campoFator = getElementByIdValido("<?=voContratoEventoItem::$nmAtrFator?>");
	var campoVlItem = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlItem?>");

	campoQtd.value = "0,00";
	campoVlUnitario.value = "0,00";
	campoFator.value = "0,00";
	campoVlItem.value = "0,00";
}

function carregaDadosContratoEventoItem(){
	var campoSqLote = getElementByIdValido("<?=voContratoEventoItem::$nmAtrSqLote?>");
	var campoitem = getElementByIdValido("<?=voContratoEventoItem::$nmAtrCdItem?>");
	var campoSqContratoEvento = getElementByIdValido("<?=voContratoEvento::$nmAtrSq?>");
	var campoVlUnitario = getElementByIdValido("<?=voContratoEventoItem::$nmAtrVlUnitario?>");
	var campoDtReferencia = getElementByIdValido("<?=voContratoEvento::$nmAtrDtReferencia?>");
	//var vlUnitario = getValorCampoMoedaComoNumeroValido(campoVlUnitario);
	var sqLote = 1;
	
	var vlUnitario = campoVlUnitario.value;
	var vlUnitarioNum = parseFloat(campoVlUnitario.value);		

	if(campoSqContratoEvento == null || campoSqContratoEvento.value == ""){
		exibirMensagem("Selecione o evento!");
		campoitem.value = "";
		return; 
	}
	
	var dtReferencia = campoDtReferencia.value;	
	var item = null;
	var chaveContratoEvento = getChaveVOContratoEvento();
	
	if(campoitem != null){
		item = campoitem.value; 
	}

	if(campoSqLote.value != null && campoSqLote.value != ""){
		sqLote = campoSqLote.value; 
	}

	if( item != null && item != ""){
		item = sqLote + '<?=CAMPO_SEPARADOR?>' + item + '<?=CAMPO_SEPARADOR?>' + chaveContratoEvento + '<?=CAMPO_SEPARADOR?>' + vlUnitario + '<?=CAMPO_SEPARADOR?>' + dtReferencia;
		//limparCamposItem();
		//vai no ajax
		getDadosPorChaveGenerica(item, "campoDadosContratoEventoItem.php", "<?=voContratoEventoItem::$NmDivDadosContratoEventoItem?>", copiaDadosContratoEventoItem);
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

	campoCdEfisco.value = "";
	//modificarValorItem();
}

function limpaChavesImportadas(){
	var campoChavesItensImportar = document.frm_principal.<?=voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO?>;
	campoChavesItensImportar.value = "";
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
			strDescricao += arrayItem[1] + "(lote "+arrayItem[0]+")"+",";			
		}

		//alert(strDescricao);
		strDescricao = removerUltimaString(",", strDescricao);
				
		campoDescricaoChavesItens.value = strDescricao;
		/*alert(campoChavesItensImportar.value);
		return false;*/
		exibirMensagem("Importação realizada com sucesso. Clique em confirmar para gravar a importação.");
		habilitarCamposItem(false);
	}else{
		exibirMensagem("Importação falhou.");
	}	
}

function habilitarCamposItem(habilitar=true){
	var pColecaoNmObjetosFormContrato = new Array(
			"<?=voContratoEventoItem::$nmAtrSqLote?>",
			"<?=voContratoEventoItem::$nmAtrCdItem?>",
			"<?=voContratoEventoItem::$nmAtrQtd?>",
			"<?=voContratoEventoItem::$nmAtrFator?>",
			"<?=voContratoEventoItem::$nmAtrVlUnitario?>",
			"<?=voContratoEventoItem::$nmAtrVlItem?>"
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
	var link = "<?= "../" . voContratoEvento::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR?>";
	abrirJanelaAuxiliar(link,true, false, false);	
}

function abrirTelaContratoEventoItens(){
	var link = "<?= "../" . voContratoEventoItem::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR?>";
	abrirJanelaAuxiliar(link,true, false, false);	
}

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
		
		if($isInclusao){
			$strhtmlChave = "required";
			$strhtmlClass = "camponaoobrigatorioalinhadodireita";
			
			/*include_once(caminho_util. "dominioSimNao.php");
			$comboSimNao = new select(dominioSimNao::getColecao());
			echo "&nbsp;&nbsp;<b>É novo evento?</b>:" . $comboSimNao->getHtmlCombo(dominioSimNao::$nmDominio,dominioSimNao::$nmDominio, "", true, "campoobrigatorio", false, " onChange='checaNovoEvento();' required ");
			echo " Data.Referência: " . getInputTextData(voContratoEvento::$nmAtrDtReferencia, voContratoEvento::$nmAtrDtReferencia, "", constantes::$CD_CLASS_CAMPO_OBRIGATORIO);*/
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
			echo "&nbsp;<b>Tipo</b>: " . getInputText(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, complementarCharAEsquerda($vo->vocontratoevento->tp, "0", 3), constantes::$CD_CLASS_CAMPO_READONLY, 3);
			
			$arrayParametro[0] = $vo->vocontrato;
			$arrayParametro[1] = null;
			$arrayParametro[2] = false;
			$arrayParametro[3] = true;
			$arrayParametro[4] = null;
			$arrayParametro[5] = true;			
			//var_dump($voContrato);			
			getContratoDetalhamentoParam($arrayParametro);
			$strhtmlChave = "readonly";
			$strhtmlClass = "camporeadonlyalinhadodireita";			
		}
		?>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">Dados do item:</DIV>
	</TD>
</TR>
		<TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Cd.Efisco:</TH>
            <TD class="campoformulario" colspan=3>
            <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrCdItem?>" name="<?=voContratoEventoItem::$nmAtrCdItem?>"  
            value="<?php echo($vo->cdItem);?>"
            class="<?=$strhtmlClass?>" size="12" <?=$strhtmlChave?>
            onkeyup="validarCampoNumericoPositivoAux(this);"
            onChange="carregaDadosContratoEventoItem();"
            >
            <?=getTextoHTMLTagMouseOver("Lote", "Se assim desejar, indique o número do lote.")?>: 
            <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrSqLote?>" name="<?=voContratoEventoItem::$nmAtrSqLote?>"  
            value="<?php echo($vo->sqLote);?>" 
            class="<?=$strhtmlClass?>" <?=$strhtmlChave?> size="3"
            onkeyup="validarCampoNumericoPositivo(this);"
            onChange="carregaDadosContratoEventoItem();"
            >
            
            <div id="<?=voContratoEventoItem::$NmDivDadosContratoEventoItem?>">
            </div>                       
            </TD>            
        </TR>        	        	        
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Quantidade:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEventoItem::$nmAtrQtd?>" name="<?=voContratoEventoItem::$nmAtrQtd?>"  value="<?=getMoeda($vo->qtd);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);" 
            onBlur="getValorItem(this);"
            class="camponaoobrigatorioalinhadodireita" size="12" required>
            |QTD.Supressão/Acréscimo (Opcional): 
            <INPUT type="text" id="<?=voContratoEventoItem::$ID_REQ_QTDModificacao?>" name="<?=voContratoEventoItem::$ID_REQ_QTDModificacao?>"  value=""
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onChange="modificarItem('<?=voContratoEventoItem::$nmAtrQtd?>', this)"
            class="camponaoobrigatorioalinhadodireita" size="15"> * indique valor absoluto!           
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Vl.Unitário:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEventoItem::$nmAtrVlUnitario?>" name="<?=voContratoEventoItem::$nmAtrVlUnitario?>"  value="<?=getMoeda($vo->vlUnitario,4);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onBlur="getValorItem(this);" 
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            </TD>
        </TR>
        <TR>	
			<TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Fator", "É a qts de vezes que o valor unitario deve ser multiplicado para ter o valor final do item. Se o valor unitario é mensal, o fator passa a ser a qtd de meses.")?>:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEventoItem::$nmAtrFator?>" name="<?=voContratoEventoItem::$nmAtrFator?>"  value="<?=getMoeda($vo->fator);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);" 
            onBlur="getValorItem();"
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            </TD>
        </TR>
        <TR>	
			<TH class="campoformulario" nowrap>Valor:</TH>
            <TD class="campoformulario" colspan="3">
            <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrVlItem?>" name="<?=voContratoEventoItem::$nmAtrVlItem?>"  value="<?=getMoeda($vo->vlItem,2);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onBlur="getValorItem(this);"             
            class="camponaoobrigatorioalinhadodireita" size="15" required>            
            |Valor.Supressão/Acréscimo (Opcional): 
            <INPUT type="text" id="<?=voContratoEventoItem::$ID_REQ_VlModificacao?>" name="<?=voContratoEventoItem::$ID_REQ_VlModificacao?>"  value=""
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onChange="modificarValorItem();"
            class="camponaoobrigatorioalinhadodireita" size="15">
            
            <br>|Percentual: 
            <INPUT type="text" id="<?=voContratoEventoItem::$ID_REQ_VlPercentualAlteracao?>" name="<?=voContratoEventoItem::$ID_REQ_VlPercentualAlteracao?>"  value=""
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            class="camporeadonlyalinhadodireita" size="15" readOnly>%
                        
            <?php 
            $nmCamposItem = array(
                    voContratoEventoItem::$nmAtrSqLote,
                    voContratoEventoItem::$nmAtrCdItem,
            		voContratoEventoItem::$nmAtrQtd,
            		voContratoEventoItem::$nmAtrVlUnitario,
            		voContratoEventoItem::$nmAtrFator,
            		voContratoEventoItem::$nmAtrVlItem,
            		voContratoEventoItem::$ID_REQ_QTDModificacao,
            		voContratoEventoItem::$ID_REQ_VlModificacao,
            		voContratoEventoItem::$ID_REQ_VlPercentualAlteracao,
            );
            
				echo getBorracha($nmCamposItem);
			?>            
            </TD>
        </TR>        
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;Ou...</DIV>
	</TD>
</TR>
			<TR>
                <TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Importar Itens do Evento", "Permite importar itens de um evento existente.")?>:</TH>
                <TD class="campoformulario" colspan=3>
                <?php 
                	echo getBotaoIncluirJanelaAuxiliarJS("bttImportarItensEvento","Buscar" , "onClick=\" javascript:abrirTelaContratoEventoItens(); \" ", true);
                	
                	//echo "&nbsp;Importados: " . getInputText($idTextDescricao, $idTextDescricao, "", constantes::$CD_CLASS_CAMPO_READONLY, 50);
                	echo "&nbsp;Importados: " . getInputTextArea($idTextDescricao, $idTextDescricao, "", constantes::$CD_CLASS_CAMPO_READONLY, 2);
                	$nmCampoChavesItem = array(
                			voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO,
                			$idTextDescricao,
                	);                	
                	echo getBorracha($nmCampoChavesItem, "habilitarCamposItem(true);");                	                	
                ?>                
                </TD>
            </TR>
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
				echo "|Utilizar o formato ao lado ".getLinkTexto("modelo.planilha", "../../Documentos/MODELOS/" . voContratoEventoItem::$NM_PLANILHA_MODELO_ITENS);
				echo "<br> NÃO UTILIZAR formatos do tipo MOEDA no excel";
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
