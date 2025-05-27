<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	$vo = new voARPItem();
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

		$voarp = $vo->voarp;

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
	var campoCdARP = getElementByIdValido("<?=voARP::$nmAtrCd?>");
	var campoFileImportacao = getElementByIdValido("<?=constantes::$ID_REQ_FILE_IMPORTACAO_ITEM?>");
	var isImportacao = campoFileImportacao != null && campoFileImportacao.value != "";
	
	if(campoCdARP == null){
		exibirMensagem("Selecione a ARP!");
		return false;
	}else if(!isCampoNumericoValido(campoCdARP, true)){
		return false;
	}

	if(!isImportacao){
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voARPItem::$nmAtrVlUnitario?>, 
				4, true, 0.00)){
			return false;
		}
		
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voARPItem::$nmAtrQtd?>, 
				4, true, 0.00)){
			return false;
		}
	
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voARPItem::$nmAtrFator?>, 
				4, true, 0.00)){
			return false;
		}
	
		if(!isCampoMoedaComSeparadorMilharValido(document.frm_principal.<?=voARPItem::$nmAtrVlItem?>, 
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
	if(!isFormularioValido())
		return false;

	return confirm("Confirmar Alteracoes?");    
}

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

function getValorItem(pCampo){
	var nmCampoTipoEvento = "<?=voContratoEvento::$nmAtrTp?>";
	var pArray = ["<?=voARPItem::$nmAtrVlUnitario?>",
			"<?=voARPItem::$nmAtrQtd?>",
			"<?=voARPItem::$nmAtrFator?>",
			"<?=voARPItem::$nmAtrVlItem?>",
			nmCampoTipoEvento];

	var retorno = 0;
	var campoTpContratoEvento = getElementByIdValido(nmCampoTipoEvento);
	if(campoTpContratoEvento != null){
		var isAcresSupre = <?=$nmVariavelJS?>.indexOf(campoTpContratoEvento.value) != -1;
		pArray[5] = isAcresSupre;
		retorno = getValorARPItem(pArray, pCampo, <?=$nmVariavelJS?>);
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

function carregaDadosARP(chave){
	if( chave != ""){		
		//vai no ajax
		getDadosPorChaveGenerica(chave, "campoDadosARP.php", "<?=voARP::$NmDivDadosARP?>");
	}
}

function copiaDadosARPItem(){
	var campoValoresItemBanco = getElementByIdValido("<?=constantes::$ID_REQ_ValoresItemBanco?>");
	if(campoValoresItemBanco != null){
		var valores = campoValoresItemBanco.value;
		var arrayValores = valores.split("*");

		var campoQtd = getElementByIdValido("<?=voARPItem::$nmAtrQtd?>");
		var campoVlUnitario = getElementByIdValido("<?=voARPItem::$nmAtrVlUnitario?>");
		var campoFator = getElementByIdValido("<?=voARPItem::$nmAtrFator?>");
		var campoVlItem = getElementByIdValido("<?=voARPItem::$nmAtrVlItem?>");

		setValorCampoMoedaComSeparadorMilhar(campoQtd, arrayValores[0], 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlUnitario, arrayValores[1], 4);
		setValorCampoMoedaComSeparadorMilhar(campoFator, arrayValores[2], 4);
		setValorCampoMoedaComSeparadorMilhar(campoVlItem, arrayValores[3], 4); 
	}else{
		exibirMensagem("Item não carregado!");
	}
}

function limparCamposItem(){
	var campoQtd = getElementByIdValido("<?=voARPItem::$nmAtrQtd?>");
	var campoVlUnitario = getElementByIdValido("<?=voARPItem::$nmAtrVlUnitario?>");
	var campoFator = getElementByIdValido("<?=voARPItem::$nmAtrFator?>");
	var campoVlItem = getElementByIdValido("<?=voARPItem::$nmAtrVlItem?>");

	campoQtd.value = "0,00";
	campoVlUnitario.value = "0,00";
	campoFator.value = "0,00";
	campoVlItem.value = "0,00";
}

function carregaDadosARPItem(){
	var campoSqLote = getElementByIdValido("<?=voARPItem::$nmAtrSqLote?>");
	var campoitem = getElementByIdValido("<?=voARPItem::$nmAtrCdItem?>");
	var campoSqContratoEvento = getElementByIdValido("<?=voContratoEvento::$nmAtrSq?>");
	var campoVlUnitario = getElementByIdValido("<?=voARPItem::$nmAtrVlUnitario?>");
	var campoDtReferencia = getElementByIdValido("<?=voContratoEvento::$nmAtrDtReferencia?>");
	//var vlUnitario = getValorCampoMoedaComoNumeroValido(campoVlUnitario);
	var sqLote = 1;
	var vlUnitario = campoVlUnitario.value;
	var vlUnitarioNum = parseFloat(campoVlUnitario.value);	
	var dtReferencia = campoDtReferencia.value;
	
	var item = null;

	if(!(campoSqContratoEvento != null && campoSqContratoEvento.value != "")){
		exibirMensagem("Selecione o evento!");
		campoitem.value = "";
		return; 
	}
	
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
		getDadosPorChaveGenerica(item, "campoDadosARPItem.php", "<?=voARP::$NmDivDadosARP?>", copiaDadosARPItem);
		//copiaDadosARPItem();
	}
}

function transferirDadosARP(cd, ano, cdorgao){
	var str = cd	
	+ '<?=CAMPO_SEPARADOR?>' + ano
	+ '<?=CAMPO_SEPARADOR?>' + cdorgao
	;
	carregaDadosContratoEvento(str);
}

function habilitarCamposItem(habilitar=true){
	var pColecaoNmObjetosFormContrato = new Array(
			"<?=voARPItem::$nmAtrCdItem?>",
			"<?=voARPItem::$nmAtrQtd?>",
			"<?=voARPItem::$nmAtrFator?>",
			"<?=voARPItem::$nmAtrVlUnitario?>",
			"<?=voARPItem::$nmAtrVlItem?>"
			);

	habilitarCamposPorNome(pColecaoNmObjetosFormContrato, habilitar);
}

function validaImportacao(pCampo){
	var campoFile = getElementByIdValido("<?=constantes::$ID_REQ_FILE_IMPORTACAO_ITEM?>");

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

function abrirTelaARP(){
	var link = "<?= "../" . voARP::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR?>";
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
		
		if($isInclusao){
			$strhtmlChave = "required";
			$strhtmlClass = "camponaoobrigatorioalinhadodireita";
			
			echo "&nbsp;<b>Selecionar ARP</b>: " . getBotaoIncluirJanelaAuxiliarJS("bttItens","ARP", "onClick=\" javascript:abrirTelaARP(); \" ", true);		
		?>
	        <TR>
	            <TH class="campoformulario" colspan=4>
	            <div id="<?=voARP::$NmDivDadosARP?>">
	            	Selecione a ARP...
                </div>	            
	            </TH>
	        </TR>	        			
		<?php 
		}else{					
			$arrayParametro[0] = $vo->arp;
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
            <INPUT type="text" id="<?=voARPItem::$nmAtrCdItem?>" name="<?=voARPItem::$nmAtrCdItem?>"  
            value="<?php echo($vo->cdItem);?>"
            class="<?=$strhtmlClass?>" size="12" <?=$strhtmlChave?>
            onkeyup="validarCampoNumericoPositivo(this);"
            onChange="carregaDadosARPItem();"
            >
            <?=getTextoHTMLTagMouseOver("Lote", "Se assim desejar, indique o número do lote.")?>: 
            <INPUT type="text" id="<?=voARPItem::$nmAtrSqLote?>" name="<?=voARPItem::$nmAtrSqLote?>"  
            value="<?php echo($vo->sqLote);?>" 
            class="<?=constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO_DIREITA?>" size="3"
            onkeyup="validarCampoNumericoPositivo(this);"
            onChange="carregaDadosARPItem();"
            >
            
            <div id="<?=voARPItem::$NmDivDadosARPItem?>">
            </div>                       
            </TD>            
        </TR>        	        	        
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Quantidade:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voARPItem::$nmAtrQtd?>" name="<?=voARPItem::$nmAtrQtd?>"  value="<?=getMoeda($vo->qtd);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);" 
            onBlur="getValorItem(this);"
            class="camponaoobrigatorioalinhadodireita" size="12" required>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Vl.Unitário:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voARPItem::$nmAtrVlUnitario?>" name="<?=voARPItem::$nmAtrVlUnitario?>"  value="<?=getMoeda($vo->vlUnitario,4);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onBlur="getValorItem(this);" 
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            </TD>
        </TR>
        <TR>	
			<TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Fator", "É a qts de vezes que o valor unitario deve ser multiplicado para ter o valor final do item. Se o valor unitario é mensal, o fator passa a ser a qtd de meses.")?>:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voARPItem::$nmAtrFator?>" name="<?=voARPItem::$nmAtrFator?>"  value="<?=getMoeda($vo->fator);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);" 
            onBlur="getValorItem();"
            class="camponaoobrigatorioalinhadodireita" size="15" required>
            </TD>
        </TR>
        <TR>	
			<TH class="campoformulario" nowrap>Valor:</TH>
            <TD class="campoformulario" colspan="3">
            <INPUT type="text" id="<?=voARPItem::$nmAtrVlItem?>" name="<?=voARPItem::$nmAtrVlItem?>"  value="<?=getMoeda($vo->vlItem,2);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"
            onBlur="getValorItem(this);"             
            class="camponaoobrigatorioalinhadodireita" size="15" required>            
            <?php 
            $nmCamposItem = array(
            		voARPItem::$nmAtrCdItem,
            		voARPItem::$nmAtrQtd,
            		voARPItem::$nmAtrVlUnitario,
            		voARPItem::$nmAtrFator,
            		voARPItem::$nmAtrVlItem,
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
                <TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Arquivo.Importação", "Usar SOMENTE para incluir vários itens em planilha.")?>:</TH>
                <TD class="campoformulario" colspan=3>
                <?php 
                	$jsUpload = "validaImportacao(this);";
                	$idReqArquivoImportacao = constantes::$ID_REQ_FILE_IMPORTACAO_ITEM;
                	$borrachaUpload = getBorracha(array($idReqArquivoImportacao),$jsUpload);
                	echo getInputFile($idReqArquivoImportacao, $idReqArquivoImportacao, "onChange='$jsUpload'") . "$borrachaUpload<br>";
				echo "|Utilizar o formato ao lado ".getLinkTexto("modelo.planilha", "../../Documentos/MODELOS/" . constantes::$NM_PLANILHA_MODELO_ITENS)?>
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
