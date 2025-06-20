<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	//$vo = new voContratoEvento();
	$vo = new voContratoEmpenho();
	$voContrato = new vocontrato();
	$funcao = @$_GET["funcao"];

	$readonly = "";
	$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

	$classChaves = "campoobrigatorio";
	$readonlyChaves = "";

	$nmFuncao = "";
	if($isInclusao){
		$nmFuncao = "INCLUIR ";
		if(existeObjetoSessao(voContratoEmpenho::$ID_REQ_VOCONTRATOEMPENHO_SESSAO)){
			$voContrato = getObjetoSessao(voContratoEmpenho::$ID_REQ_VOCONTRATOEMPENHO_SESSAO);
		}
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
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	try{
		var campoCdContrato = getElementByIdValido("<?=vocontrato::$nmAtrCdContrato?>");
		var campoCdEmpenho = getElementByIdValido("<?=voContratoEmpenho::$nmAtrCd?>");
		var campoValor = getElementByIdValido("<?=voContratoEmpenho::$nmAtrValor?>");
		var campoFileImportacao = getElementByIdValido("<?=voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM?>");
		var campoNumDocEmpenho = getElementByIdValido("<?=voContratoEmpenho::$nmAtrNumDocCredor?>");
		var campoNumDocContrato = getElementByIdValido("<?=vopessoa::$ID_DOC_DADOS_CONTRATADA?>");

		var isImportacao = campoFileImportacao != null && campoFileImportacao.value != "";
		
		if(!isImportacao){
			if(!isCampoMoedaComSeparadorMilharValido(campoValor,4, true, 0.01)){
				return false;
			}
		}	
		
		if(campoNumDocContrato != null){
			formatarCampoCNPFouCNPJ(campoNumDocEmpenho);
			formatarCampoCNPFouCNPJ(campoNumDocContrato);

			var docEmpenho = campoNumDocEmpenho.value;
			var docContrato = campoNumDocContrato.value;
			
			//alert(docEmpenho + "!=" + docContrato);
				
			if(docEmpenho != docContrato){		
				exibirMensagem("O CNPJ/CPF do empenho '"+docEmpenho+"' difere daquele do fornecedor do contrato '"+docContrato+"'.");
				campoNumDocEmpenho.focus();
				return false;
			}
		}

		var vlminimo = 10;
		var valor = getValorCampoMoedaComoNumero(campoValor);
		var isvlbaixo = valor <= vlminimo;
		if(isvlbaixo){
			var confirma = confirm("Confirma valor abaixo de "+vlminimo+",00?");
			if(!confirma){
				return false;
			}	
		}		
				
	}catch(exfim){
		exibirMensagem (exfim.error);
		//throw exfim;
		exibirMensagem("Erro ao confirmar: " + "<?=voMensageria::$MSG_INFORMAR_SUPORTE?>");
		return false;		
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

function habilitarCamposItem(habilitar=true){
	var pColecaoNmObjetosFormContrato = new Array(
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
function copiarDadosEmpenhoTexto(){
	var campo = getElementByIdValido('<?=voContratoEmpenho::$ID_REQ_TextoDados?>');
	if(campo!=null){
		var array = campo.value.split('<?=constantes::$CD_CAMPO_SEPARADOR_AUXILIAR?>');
		getElementByIdValido('<?=voContratoEmpenho::$nmAtrCd?>').value=array[0]; 
		getElementByIdValido('<?=voContratoEmpenho::$nmAtrCdUG?>').value=array[1];
		getElementByIdValido('<?=voContratoEmpenho::$nmAtrData?>').value=array[2];
		getElementByIdValido('<?=voContratoEmpenho::$nmAtrNumDocCredor?>').value=array[3];
		getElementByIdValido('<?=voContratoEmpenho::$nmAtrValor?>').value=array[4];
		exibirMensagem("Confirme se os dados estão corretos!");
	}	
}
function lerDadosDocEmpenho(pNmCampoDiv, pnmCampoTexto){	
	var campo = getElementByIdValido(pnmCampoTexto);
	campo.value = campo.value.replace(/\n/g,' ');	
	chave = campo.value; 
    if(isAtributoValido(chave)){    	
    	//chave = chave.replaceAll("\n",'');
        var link = 'campoDadosInfoEmpenho.php';
        //biblio ajax
        getDadosPorChaveGenerica(chave, link, pNmCampoDiv,copiarDadosEmpenhoTexto);
    }else{
        //limpa o campodiv da contratada
        limpaCampoDiv(pNmCampoDiv);
    }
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
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
				<TD class="campoformulario" colspan=3>
				<?=getContratoEntradaDeDadosVOSimples($voContrato, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, true, true, false, true);?>
	            </TD>
	        </TR>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">Dados do Empenho:</DIV>
		<?php
	if(isUsuarioAdmin()){
	    $nmDiv = "empenho";
	    $idText = "teste";
	    $parray = array($idText, $idText, "");
	    $parray[6] = 3000;
	    $parray[7] = " onChange=\"lerDadosDocEmpenho('$nmDiv', '$idText')\"";	    
	    echo "|Campo auxiliar dados: " . getDivHtmlExpansivel("dados", getInputTextAreaArray($parray), false);
	    echo getDivHtmlExpansivel($nmDiv, "", true, null, null, false);
	    
	    //getDivHtmlExpansivel($nmDiv, $conteudoDiv=null, $visivel=false, $class = 'campoformulario', $corTexto="red", $comImagem=true){
	    //($idText, $nmText, $value, $class = null, $rows = null, $cols = null, $maxlength = null, $complementoHTML = null) {
	    //echo compilarHTMLDadosDocEmpenho($idText);
	}	
	?>
	
	</TD>
</TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Número", "Use o formato do efisco: AAAANEXXXXXX. Ex.: 2023NE000644.")?>:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrCd?>" name="<?=voContratoEmpenho::$nmAtrCd?>"  value="<?=$vo->getNumEmpenhoFormatado()?>"             
            class="campoobrigatorio" size="13" MAXLENGTH=12  required>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">UG:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrCdUG?>" name="<?=voContratoEmpenho::$nmAtrCdUG?>"  value="<?=$vo->cdUG?>"             
            class="campoobrigatorio" size="7" required>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Data:</TH>
            <TD class="campoformulario" colspan="3">
            <?=getInputTextData(voContratoEmpenho::$nmAtrData, voContratoEmpenho::$nmAtrData, getData($vo->data), constantes::$CD_CLASS_CAMPO_OBRIGATORIO)?>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Num.Doc.SEI:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrNumDocSEI?>" name="<?=voContratoEmpenho::$nmAtrNumDocSEI?>"  value="<?=$vo->numDocSEI?>"             
            class="campoobrigatorio" size="12" required>
            </TD>
        </TR>
		<TR>
            <TH class="campoformulario" width="1%" nowrap>CNPJ/CPF credor:</TH>
            <TD class="campoformulario" colspan="3" required><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrNumDocCredor?>" name="<?=voContratoEmpenho::$nmAtrNumDocCredor?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo(documentoPessoa::getNumeroDocFormatado($vo->numDOCCredor));?>" required class="camponaoobrigatorio" size="20" maxlength="18"></TD>
        </TR>        
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Valor:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrValor?>" name="<?=voContratoEmpenho::$nmAtrValor?>"  value="<?=getMoeda($vo->valor,4);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"             
            class="campoobrigatorioalinhadodireita" size="15" required>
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
