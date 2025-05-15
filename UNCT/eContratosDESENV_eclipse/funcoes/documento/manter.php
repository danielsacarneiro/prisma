<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_util."dominioSetor.php");
include_once(caminho_vos."voDocumento.php");

//inicia os parametros
inicioComValidacaoUsuario(true);

$vo = new voDocumento();
//var_dump($vo->varAtributos);

$funcao = @$_GET["funcao"];

$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

$classChaves = "campoobrigatorio";
$readonlyChaves = "";
$disabledChaves = "";
$required = "";

$nmFuncao = "";
if($isInclusao){    
	$nmFuncao = "INCLUIR ";	
	$required = "required";
	
	if(existeObjetoSessao(vocontrato::$ID_REQ_VOCONTRATO_SESSAO)){
		$vocontrato = getObjetoSessao(vocontrato::$ID_REQ_VOCONTRATO_SESSAO);
		if(!isNumero($vocontrato->cdContrato)){
		    $vocontrato = null;
		}
	}
	
}else{
	$classChaves = "camporeadonly";
	$readonlyChaves = "readonly";
	$disabledChaves = "disabled";	
	
    $vo->getVOExplodeChave();
    $isHistorico = ($vo->sqHist != null && $vo->sqHist != "");
	
	$dbprocesso = $vo->dbprocesso;					
	$colecao = $dbprocesso->consultarPorChave($vo, $isHistorico);	
	$vo->getDadosBanco($colecao);
	putObjetoSessao($vo->getNmTabela(), $vo);
	
    $nmFuncao = "ALTERAR ";
}
	
$titulo = $vo::getTituloJSP();
$titulo = $nmFuncao . $titulo;
setCabecalho($titulo);

?>
<!DOCTYPE html>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

<?php
//guarda os setores do econti
$varColecaoTpDocPastaContrato = "_globalColecaoTpDocPastaContrato";
echo getColecaoComoVariavelJS(dominioTpDocumento::getColecaoSEIRegistro(), $varColecaoTpDocPastaContrato);
?>				

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isNomeDocumentoValido())
		return false;

	var campoLinkSEI = getElementByIdValido("<?=voDocumento::$nmAtrLinkSEI?>");
	var validarLinkSEI = campoLinkSEI != null && isAtributoValido(campoLinkSEI.value);

	if(validarLinkSEI){
		var linkSEI = campoLinkSEI.value;
		var strbusca = "https://";
		var isLinkErrado = !existeString1EmString2(strbusca,linkSEI,false,true);
		if(isLinkErrado){
			exibirMensagem("O linkSEI deve conter o endereçodo documento obtido ao clicar no 'LINK PARA ACESSO DIRETO' no doc SEI selecionado!");
			campoLinkSEI.value = "";
			campoLinkSEI.focus();		
			return false;
		}
	}
			
	return true;
}

function cancelar() {
	//history.back();
	//location.href="index.php?consultar=S";	
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {
	var retorno = true;
	if(!isFormularioValido()){
		retorno = false;
	}

	var campoUpload = document.frm_principal.<?=voDocumento::$ID_REQ_FILE_UPLOAD?>;
	if(campoUpload != null && campoUpload.value == ""){
		retorno = confirm("Arquivo para upload não selecionado. Deseja continuar sem o upload e copiar manualmente o arquivo?"); 			
	}

	var campoSqAtual = null;
	var campoSq = document.frm_principal.<?=voDocumento::$nmAtrSq?>;
	try{
		campoSqAtual = document.frm_principal.<?=voDocumento::$ID_REQ_SQ_ATUAL?>;
	}catch(ex){
		;
	}
	
	var isNumeroErrado = campoSqAtual != null && campoSq.value != null && eval(campoSqAtual.value) != eval(campoSq.value); 
	if(isNumeroErrado){
		retorno = confirm("O Número escolhido '"+campoSq.value+"'é diferente do informado pelo sistema. Deseja continuar?");
		if(!retorno){
			return false; 
		}			 
	}

	if(retorno){
		retorno = confirm("Confirmar Alteracoes?"); 
	}

	return  retorno;	
}

function isNomeDocumentoValido(){
	var naoencontrado = "<?=constantes::$DS_CAMPO_NAO_ENCONTRADO?>";
	var campoDoc = document.frm_principal.<?=voDocumento::$nmAtrLink?>; 
	var nomeDoc = campoDoc.value;

	if(nomeDoc.indexOf(naoencontrado) == -1){
		return true;
	}else{
		exibirMensagem("Verifique o trecho '" + naoencontrado + "' para o nome do contratado. Tente incluir o termo desejado na função 'contratos'.");
		criarNomeDocumento();
		campoDoc.focus();
		return false;
	}	
}

<?php
//guarda os setores do econti
$varColecaoGlobalSetor = "_globalColecaoSetor";
echo getColecaoComoVariavelJS(dominioSetor::getColecao(), $varColecaoGlobalSetor);
?>

function getDSPAAP(){

	anoPAAP = document.frm_principal.<?=voPA::$nmAtrAnoPA?>.value;
	cdPAAP = document.frm_principal.<?=voPA::$nmAtrCdPA?>.value;

	retorno = "";
	if(anoPAAP != "" && cdPAAP != ""){
		retorno = "PAAP." + formatarCodigoDocumento(cdPAAP, null, anoPAAP, null, null, ".");
	}
	return retorno;
}

function formataFormDocContrato(){
	var documento =  document.frm_principal;
	var isDocContrato = false;
	var campoComplemento = "";
	try{
		campoComplemento = documento.<?=voDocumento::$nmAtrComplemento?>;
		var tpDoc = documento.<?=voDocumento::$nmAtrTp?>.value;
		//isDocContrato = tpDoc == 'CT';
		isDocContrato = <?=$varColecaoTpDocPastaContrato?>.includes(tpDoc);
	}catch(ex){
		;
	}
	
	var colecaoIDCamposRequired = [
	'<?=vocontrato::$nmAtrAnoContrato?>',
	'<?=vocontrato::$nmAtrCdContrato?>',
	'<?=vocontrato::$nmAtrTipoContrato?>',
	'<?=vocontrato::$nmAtrCdEspecieContrato?>',
	'<?=vocontrato::$nmAtrSqEspecieContrato?>'];
		
	tornarRequiredCamposColecaoFormulario(colecaoIDCamposRequired, isDocContrato);

	if(campoComplemento != null){
		if(isDocContrato){
			campoComplemento.value = "";
		}
		tornarCampoReadOnly(campoComplemento, isDocContrato, false);
	}
	
}


function criarNomeDocumento(campoChamada){
	<?php
	if($isInclusao){
	?>
	formataFormDocContrato();
	
	//formatarNomeDocumento(sq, cdSetor, ano, tpDoc, complemento);
	
	var ano = document.frm_principal.<?=voDocumento::$nmAtrAno?>.value;
	var cdSetor = document.frm_principal.<?=voDocumento::$nmAtrCdSetor?>.value;	
	var sq = document.frm_principal.<?=voDocumento::$nmAtrSq?>.value;
	var tpDoc = "";

	try{
		tpDoc = document.frm_principal.<?=voDocumento::$nmAtrTp?>.value;
	}catch(e){
		tpDoc = "";
	}

	var anoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>.value;
	var cdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>.value;
	var tpContrato = document.frm_principal.<?=vocontrato::$nmAtrTipoContrato?>.value;
	var cdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>.value;
	var sqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>.value;
	<?php
	$varColecaoTipoContratoJS = "varColecaoTipoContratoJS";
	echo getColecaoComoVariavelJS(dominioTipoContrato::getColecao(), $varColecaoTipoContratoJS, true);
	?>
	var tpContrato = varColecaoTipoContratoJS[tpContrato];

	var anoProcLic = document.frm_principal.<?=voProcLicitatorio::$nmAtrAno?>.value;
	var cdProcLic = document.frm_principal.<?=voProcLicitatorio::$nmAtrCd?>.value;	
	var cdModProcLic = document.frm_principal.<?=voProcLicitatorio::$nmAtrCdModalidade?>.value;
	
	var anoARP = document.frm_principal.<?=voDocumento::$nmAtrAnoARP?>.value;
	var cdARP = document.frm_principal.<?=voDocumento::$nmAtrCdARP?>.value;	

	var complemento = "";
	var temContrato = (cdContrato != "" && anoContrato != "" && tpContrato != "");

	//var isDocContrato = (tpDoc == 'CT' || tpDoc == 'TV');
	var isDocContrato = <?=$varColecaoTpDocPastaContrato?>.includes(tpDoc);
	
	var isEdital = (anoProcLic != "" && cdProcLic != "");
	var isARP = (anoARP != "" && cdARP != "");
	
	var colecaoSetor=<?=$varColecaoGlobalSetor?>;
	var nome = "";

	//o nome do arquivo de contrato CT segue logica distinta
	if(isDocContrato){
		//em biblio.pessoas.js
		nome = getNomePessoaContratada('<?=vopessoa::$ID_NOME_DADOS_CONTRATADA?>');
		//nome = "_" + nome  + "_";
		complemento = formatarCodigoContrato(cdContrato, anoContrato, tpContrato, cdEspecie, sqEspecie);
		complemento = complemento + "_" + nome + "_"; 
		complemento = complemento + formatarCodigoDocumento(sq, cdSetor, ano, tpDoc, colecaoSetor, "-", true);
		
	}else{
		if(temContrato){
			nome = getNomePessoaContratada('<?=vopessoa::$ID_NOME_DADOS_CONTRATADA?>');
			nome = "_" + nome  + "_";
			//se nao eh parecer, eh contrato
			//pega o contrato
			//vai em biblio...oficio.js
			//complemento = formatarCodigoDocumento(cdContrato, "", anoContrato, tpContrato, colecaoSetor);	
			complemento = formatarCodigoContrato(cdContrato, anoContrato, tpContrato, cdEspecie, sqEspecie);
				
		}else{ 
			if(isARP){
				nome = nome + "_AQUISICAO_ARP-" + formatarCodigoDocumento(cdARP, null, anoARP, null, colecaoSetor);
			}
	
			if(isEdital){
				var cdModDs = ""; 
				if(cdModProcLic != null){
					cdModDs = cdModProcLic;
				}
	
				//alert(cdModDs);
				nome = nome + "_PL-" + formatarCodigoDocumento(cdProcLic, null, anoProcLic, null, colecaoSetor) + "." + cdModDs;
			}
		}	
		
		textoComplemento = "";
		conectorLocal = "";
		//paap = "PAAP001";
		paap = getDSPAAP();	
		if(paap != null && paap != ""){
			textoComplemento = conectorLocal + paap;
			conectorLocal = ".";
		}		
	
		textoComplementoHTML = document.frm_principal.<?=voDocumento::$nmAtrComplemento?>.value;
		if(textoComplementoHTML != null && textoComplementoHTML != ""){
			textoComplemento = textoComplemento + conectorLocal + textoComplementoHTML;
		}
		
		if(textoComplemento != null && textoComplemento != ""){
			nome = "_" + textoComplemento.toUpperCase() + nome;
		}

		complemento = nome + complemento;
		complemento = formatarNomeDocumento(sq, cdSetor, ano, tpDoc, complemento, colecaoSetor);
	}
	
	complemento = complemento.toUpperCase();
	//complemento = complemento + ".doc";
	var campoArquivoUpload = document.frm_principal.<?=voDocumento::$ID_REQ_FILE_UPLOAD?>;
	//alert(campoArquivoUpload.value);
	var textArquivoUpload = campoArquivoUpload.value;
	var extensao = getExtensaoDocumentoUpload(textArquivoUpload);
	var temArquivoUpload = textArquivoUpload != null && textArquivoUpload != "" && extensao != null;	
	if(!temArquivoUpload){
		complemento = complemento + getExtensaoDocumento(tpDoc);
	}else{
		complemento = complemento + extensao;
	}

	//bibli.principal
	complemento = removerCaractererEspeciais(complemento);	
	
	document.frm_principal.<?=voDocumento::$nmAtrLink?>.value = complemento;
	getPreviaEnderecoArquivo();

	isCampoChaveDoc = false;
	//isChavesPreenchidas = ano != "" && cdSetor != "" && tpDoc != "" && sq != "";
				
	if(campoChamada != null){
		isCampoChaveDoc = campoChamada.name == "<?=vodocumento::$nmAtrAno?>" || campoChamada.name == "<?=vodocumento::$nmAtrCdSetor?>" 
			|| campoChamada.name == "<?=vodocumento::$nmAtrTp?>";
		document.frm_principal.<?=voDocumento::$nmAtrSq?>.value = "";
		//alert(isCampoChaveDoc);		
	} 

	if(isCampoChaveDoc){
		getSqAtual();	
	}

	<?php
	}
	?>
}

function getSqAtual(){
	var pNmCampoDiv = "<?=voDocumento::$ID_REQ_DIV_SQATUAL?>";
	var pIDCampoAno = "<?=voDocumento::$nmAtrAno?>";
	var pIDCampoSetor = "<?=voDocumento::$nmAtrCdSetor?>";
	var pIDCampoTp = "<?=voDocumento::$nmAtrTp?>";	
	
	//alert(inDiasUteis);
	var ano = document.getElementById(pIDCampoAno).value;
	var setor = document.getElementById(pIDCampoSetor).value;
	var tipo = "";
	try{
		tipo = document.getElementById(pIDCampoTp).value;
	}catch(e){
		tipo = "";
	}
	//alert(tipo);	
	if(ano != "" && setor != "" && tipo != ""){
		chave = ano + '<?=CAMPO_SEPARADOR?>' + setor + '<?=CAMPO_SEPARADOR?>' + tipo;			
		getSqDocumentoAtual(chave, pNmCampoDiv) ;		
	}else{
		//limpa o campodiv da contratada
		limpaCampoDiv(pNmCampoDiv);		
	}	
}

function getTpDocumentoSetor(){
	
	var pNmCampoDiv = "<?=voDocumento::$ID_REQ_DIV_TpDocumentoSetor?>";
	var pIDCampoSetor = "<?=voDocumento::$nmAtrCdSetor?>";
	var setor = document.getElementById(pIDCampoSetor).value;	
	
	if(setor != ""){
		var chave = setor;			
		//chave = ano + '<?=CAMPO_SEPARADOR?>' + setor + '<?=CAMPO_SEPARADOR?>' + tipo;
		getTpDocumentoPorSetorAjax(chave, pNmCampoDiv) ;		
	}	
}

function getChaveAjaxDocumento(){	
	var pIDCampoAno = "<?=voDocumento::$nmAtrAno?>";
	var pIDCampoSetor = "<?=voDocumento::$nmAtrCdSetor?>";
	var pIDCampoTp = "<?=voDocumento::$nmAtrTp?>";	
	var pIDCampoSq = "<?=voDocumento::$nmAtrSq?>";
	
	//alert(inDiasUteis);
	var ano = document.getElementById(pIDCampoAno).value;
	var setor = document.getElementById(pIDCampoSetor).value;
	var sq = document.getElementById(pIDCampoSq).value;
	var tipo = "";
	try{
		tipo = document.getElementById(pIDCampoTp).value;
	}catch(e){
		tipo = "";
	}

	var chave = null;
	if(ano != "" && setor != "" && tipo != "" && sq != ""){
		chave = ano + '<?=CAMPO_SEPARADOR?>' + setor + '<?=CAMPO_SEPARADOR?>' + tipo + '<?=CAMPO_SEPARADOR?>' + sq;			
	}
	return chave;	
}

function getPreviaEnderecoArquivo(){
	var pNmCampoDiv = "<?=voDocumento::$ID_REQ_DIV_Endereco?>";
	var chave = getChaveAjaxDocumento();
	var nmArquivo = document.getElementById("<?=voDocumento::$nmAtrLink?>").value;
	
	if(chave != null){
		chave = chave + '<?=CAMPO_SEPARADOR?>' + nmArquivo;
		getDadosPorChaveGenerica(chave, "campoDadosEndereco.php", pNmCampoDiv);		
	}else{
		limpaCampoDiv(pNmCampoDiv);
	}	
}

function iniciar(){
	//alert(getDescricaoChaveDS(11,<?=$varColecaoGlobalSetor?>));
}
</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" enctype="multipart/form-data" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">

<?php
inserirInputsFormManter();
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
			<TR>
                <TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Link.SEI", "colar o link obtido na opcao SEI \"Link para acesso direto\".")?>:</TH>
                <TD class="campoformulario" colspan=3>
                <?php                	
                	$idTextCdDocSEI = voDocumento::$nmAtrCdDocSEI;
                	$idTextLinkSEI = voDocumento::$nmAtrLinkSEI;
                	$borrachaUpload = getBorracha(array($idTextLinkSEI));                	
                	echo getInputText($idTextLinkSEI, $idTextLinkSEI, $vo->linkSEI, null, 50,300, "onBlur=\"javascript:if(this.value.length > 300){exibirMensagem('Tamanho do link SEI inválido.');this.value = '';}\" required");
                	echo "| Num.Doc.SEI:" . getInputText($idTextCdDocSEI, $idTextCdDocSEI, $vo->cdDocSEI, null, 10,null, "required") . "$borrachaUpload";
                	$idRadioCheck = "checkteste";
                	$nmVariavelNmCamposCheck = "nmVariavelNmCamposCheck";
                	$arrayNmCamposRadio= array($idTextCdDocSEI,$idTextLinkSEI);
                	$strCriarVariavel = getColecaoComoVariavelJS($arrayNmCamposRadio, $nmVariavelNmCamposCheck);                	 
                	echo getTagHtmlJavaScript($strCriarVariavel);
                	
                	echo getCheckBoxBoolean($idRadioCheck, $idRadioCheck, "xxx", null,
                			"onClick=\"tornarCampoObrigatorio(getElementByIdValido('".voDocumento::$nmAtrLink."'), this.checked);validaFormRequiredCheckBox(this, $nmVariavelNmCamposCheck);\"",
                			"Sem.link");
                ?>                
                </TD>
            </TR>
            <?php
            if($isInclusao){
            ?>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;Ou</DIV>
	</TD>
</TR>        	        		        
			<TR>
                <TH class="campoformulario" nowrap width="1%">Arquivo:</TH>
                <TD class="campoformulario" colspan=3>
                <?php 
                	$jsUpload = "criarNomeDocumento(this);";
                	$borrachaUpload = getBorracha(array(voDocumento::$ID_REQ_FILE_UPLOAD),$jsUpload);                	
                	echo getInputFile(voDocumento::$ID_REQ_FILE_UPLOAD, voDocumento::$ID_REQ_FILE_UPLOAD, "onChange='$jsUpload'") . "$borrachaUpload<br>";                	
                ?>                
            	</TD>
            </TR>
            <?php
            }
            ?>            
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;Dados.Documento</DIV>
	</TD>
</TR>        	        		        
                      
	        <?php
	        $selectExercicio = selectExercicio::getSelectColecaoAnoInicio();
	        $domSetor = new dominioSetor();
	        $domTp = new dominioTpDocumento();
	        $comboTipoDocMinuta = new select(dominioEspeciesContrato::getColecao());
	        
	        require_once (caminho_funcoes . voPA::getNmTabela() . "/biblioteca_htmlPA.php");
	        
	        if($isInclusao){	            
	            $comboSetor = new select($domSetor->colecao);

	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        
	        
	        $nmClass = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
	        
	        $js_procLic = " onChange='criarNomeDocumento();' ";
	        $arrayComplementoHTML = array($js_procLic, $js_procLic, $js_procLic);
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" width="1%" NOWRAP>
	            <?php
	            	/*$pArray = array(null,constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,true,FALSE,false,true,"criarNomeDocumento();");
	            	getContratoEntradaArray($pArray);*/	             

	            //echo getContratoEntradaDeDadosVOSimples(null, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, true, true, false, true);
	            
	            $pArray = array($vocontrato, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, true, true, false, true, "criarNomeDocumento();");
	            varDumpAdmin($vocontrato);
	            echo getContratoEntradaArray($pArray);
	             
	            ?></TD>
	            <TH class="campoformulario" nowrap width="1%">Limpar:</TH>
	            <TD class="campoformulario">
	            <?php	            
	            $nmCampos = array(vocontrato::$nmAtrAnoContrato,
	            		vocontrato::$nmAtrCdContrato,
	            		vocontrato::$nmAtrTipoContrato,
	            		voProcLicitatorio::$nmAtrAno,
	            		voProcLicitatorio::$nmAtrCd,
	            		voProcLicitatorio::$nmAtrCdModalidade,
	            		voDocumento::$nmAtrAnoARP,
	            		voDocumento::$nmAtrCdARP,
	            		voPA::$nmAtrAnoPA,
	            		voPA::$nmAtrCdPA,
	            		voDocumento::$ID_REQ_FILE_UPLOAD,
	            );
	            echo "<br>".getBorracha($nmCampos, "criarNomeDocumento();");
	            ?>
	            </TD>	            
	            
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Proc.Licitatório:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $arrayCssClass = array($nmClass,$nmClass);
	            //getProcLicitatorioEntradaDados("", "", $arrayCssClass, $arrayComplementoHTML);
	            $voProcLicitatorio = new voProcLicitatorio();
	            getCampoDadosProcLicitatorio($voProcLicitatorio, "camponaoobrigatorio", $arrayComplementoHTML);
	            ?>
	            </TD>
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">ARP (aquisição):</TH>
	            <TD class="campoformulario" colspan=3><?php getEntradaDadosCdAno("", "", voDocumento::$nmAtrCdARP, voDocumento::$nmAtrAnoARP, $arrayCssClass, $arrayComplementoHTML);
	            ?></TD>	            
	        </TR>
			<TR>
		        <TH class="campoformulario" nowrap width="1%">P.A.A.P.:</TH>
				<TD class="campoformulario" colspan=3><?php getCampoDadosPAAP($voPAAP, "camponaoobrigatorio", $arrayComplementoHTML);?></TD>			                                           
	        </TR>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;</DIV>
	</TD>
</TR>            
			<TR>
                <TH class="campoformulario" nowrap width="1%">Setor:</TH>
                <TD class="campoformulario" width="1%"><?php echo $comboSetor->getHtmlCombo(voDocumento::$nmAtrCdSetor,voDocumento::$nmAtrCdSetor, $vo->cdSetor, true, $classChaves, false, "onChange='getTpDocumentoSetor();criarNomeDocumento(this);' $disabledChaves $required");?></TD>
                <TH class="campoformulario" nowrap width="1%">Ano.Doc.:</TH>
                <TD class="campoformulario" nowrap><?php echo $selectExercicio->getHtmlCombo(voDocumento::$nmAtrAno,voDocumento::$nmAtrAno, $vo->ano, true, $classChaves, false, " onChange='criarNomeDocumento(this);' $disabledChaves $required");?></TD>                
            </TR>            
			<TR>
                <TH class="campoformulario" nowrap width="1%">Tp.Documento:</TH>
                <TD class="campoformulario">
                <div id="<?=voDocumento::$ID_REQ_DIV_TpDocumentoSetor?>">
                	<?php 
                	$comboTp= new select(array());
                	echo $comboTp->getHtmlCombo(voDocumento::$nmAtrTp,voDocumento::$nmAtrTp, $vo->tp, true, $classChaves, true, " onChange='criarNomeDocumento(this);' $disabledChaves $required");
                	?>
                	</TD>
				</div>			
                <TH class="campoformulario" nowrap>Número:</TH>
                <TD class="campoformulario">
                <INPUT type="text" id="<?=voDocumento::$nmAtrSq?>" onkeyup="validarCampoNumericoPositivo(this);" name="<?=voDocumento::$nmAtrSq?>" onBlur='criarNomeDocumento();' value="<?php echo complementarCharAEsquerda($vo->sq, "0", TAMANHO_CODIGOS);?>"  class="camponaoobrigatorio" size="7" required>
                <div id="<?=voDocumento::$ID_REQ_DIV_SQATUAL?>">				  
		        </div>
                </TD>
            </TR>
			<TR>
                <TH class="campoformulario" nowrap>Complemento:</TH>
                <TD class="campoformulario" colspan=3>
                <INPUT type="text" id="<?=voDocumento::$nmAtrComplemento?>" name="<?=voDocumento::$nmAtrComplemento?>" onBlur='criarNomeDocumento();' class="camponaoobrigatorio" size="30" maxlength=50>                
                </TD>
            </TR>
            <?php 
	        }else{	  
	        ?>
			<TR>
                <TH class="campoformulario" nowrap width="1%">Exercício:</TH>
                <TD class="campoformulario" nowrap width="1%"><INPUT type="text" id="<?=voDocumento::$nmAtrAno?>" name="<?=voDocumento::$nmAtrAno?>"  value="<?php echo $vo->ano;?>"  class="camporeadonly" size="5" readonly></TD>
                <TH class="campoformulario" nowrap width="1%">Setor:</TH>
                <TD class="campoformulario" nowrap >
                		<INPUT type="text" value="<?php echo $domSetor->getDescricao($vo->cdSetor);?>"  class="camporeadonly" size="7" readonly>
                		<INPUT type="hidden" id="<?=voDocumento::$nmAtrCdSetor?>" name="<?=voDocumento::$nmAtrCdSetor?>"  value="<?php echo $vo->cdSetor;?>">
                </TD>
            </TR>            
			<TR>
                <TH class="campoformulario" nowrap width="1%">Tp.Documento:</TH>
                <TD class="campoformulario" nowrap width="1%">
                		<INPUT type="text" value="<?php echo $domTp->getDescricao($vo->tp);?>"  class="camporeadonly" size="20" readonly>
                		<INPUT type="hidden" id="<?=voDocumento::$nmAtrTp?>" name="<?=voDocumento::$nmAtrTp?>"  value="<?php echo $vo->tp;?>">			
                </TD>
                <TH class="campoformulario" nowrap width="1%">Número:</TH>
                <TD class="campoformulario"><INPUT type="text" id="<?=voDocumento::$nmAtrSq?>" name="<?=voDocumento::$nmAtrSq?>"  value="<?php echo complementarCharAEsquerda($vo->sq, "0", TAMANHO_CODIGOS);?>" class="<?=$classChaves?>" size="7" <?=$readonlyChaves?>></TD>
            </TR>
	        <?php 
	        }	        
             ?>	        
			<TR>
                <TH class="campoformulario" nowrap width="1%">Nome:</TH>
                <TD class="campoformulario" colspan=3>
                <INPUT type="text" id="<?=voDocumento::$nmAtrLink?>" name="<?=voDocumento::$nmAtrLink?>" value="<?php echo $vo->link;?>"  class="camponaoobrigatorio" size="80" onClick='criarNomeDocumento();'>
                <div id="<?=voDocumento::$ID_REQ_DIV_Endereco?>">
                </div>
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
							<?=getBotoesRodape($vo);?>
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
