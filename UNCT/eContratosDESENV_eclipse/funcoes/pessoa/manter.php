<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_vos."dbpessoa.php");
include_once(caminho_vos . "vopessoavinculo.php");
include_once("dominioVinculoPessoa.php");

//inicia os parametros
inicioComValidacaoUsuario(true);

$vo = new vopessoa();
//var_dump($vo->varAtributos);

$funcao = @$_GET["funcao"];

$readonly = "";
$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

//$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro);

$nmFuncao = "";
if($isInclusao){    
	$nmFuncao = "INCLUIR ";	
}else{
    $readonly = "readonly";
    $vo->getVOExplodeChave($chave);
    $isHistorico = ($vo->sqHist != null && $vo->sqHist != "");
    
	$dbprocesso = new dbpessoa();					
	$colecao = $dbprocesso->consultarPorChave($vo, $isHistorico);	
	$vo->getDadosBanco($colecao);
	
	$vopessoavinculo = new vopessoavinculo();
	$vopessoavinculo->getDadosBanco($colecao);
	
	putObjetoSessao($vo->getNmTabela(), $vo);

    $nmFuncao = "ALTERAR ";
}

$titulo = $vo::getTituloJSP();
$titulo = $nmFuncao . $titulo;
setCabecalho($titulo);

$nome  = $vo->nome;
$doc  = $vo->doc;
$email  = $vo->email;
    
$dhInclusao = $vo->dhInclusao;
$dhUltAlteracao = $vo->dhUltAlteracao;
$cdUsuarioInclusao = $vo->cdUsuarioInclusao;
$cdUsuarioUltAlteracao = $vo->cdUsuarioUltAlteracao;

$nmCampoCaracteristicasHtml = vopessoa::$nmAtrInCaracteristicas ."[]";
?>
<!DOCTYPE html>

<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></script>

<SCRIPT language="JavaScript" type="text/javascript">

function transferirDadosOrgaoGestor(cdGestor, dsGestor) {		   
	document.getElementsByName("<?=vogestor::$nmAtrCd?>").item(0).value = completarNumeroComZerosEsquerda(cdGestor, <?=TAMANHO_CODIGOS?>);
	document.getElementsByName("<?=vogestor::$nmAtrDescricao?>").item(0).value = dsGestor;
}

function limpaCampoGestor() {		   
	document.getElementsByName("<?=vogestor::$nmAtrCd?>").item(0).value = "";
	document.getElementsByName("<?=vogestor::$nmAtrDescricao?>").item(0).value = "";
}

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!validaVinculo())
		return false;	

	if (!validaAssinaturaSEI())
		return false;

	if (!validaProcurador())
		return false;		
		
	return true;
}

function validaProcurador(){
	var campovinculo = document.frm_principal.<?=vopessoavinculo::$nmAtrCd?>;		
	var campoProcurador = document.frm_principal.<?=vopessoavinculo::$nmAtrCdPessoaRepresentante?>;
	var campoCheckResponsabilidade = document.frm_principal.<?=constantes::$ID_REQ_CHECK_RESPONSABILIDADE?>;

	var isContratado = campovinculo.value == <?=dominioVinculoPessoa::$CD_VINCULO_CONTRATADO?>;
	if (isContratado && !campoCheckResponsabilidade.checked && !isCampoTextoValido(campoProcurador, true, 1, <?=TAMANHO_CODIGOS?>, true)){
		exibirMensagem("Selecione o Representante!");
	    return false;
	}
	
	return true;
}

function cancelar() {
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {
	if(!isFormularioValido()){
		return false;
	}
	return confirm("Confirmar Alteracoes?");    
}

function validaAssinaturaSEI(){
	try{
		var isAssinaturaSEI = isItemCheckBoxSelecionado("<?=$nmCampoCaracteristicasHtml?>", "<?=dominioPessoaCaracteristicas::$CD_ASSINA_SEI?>");
		//alert(isAssinaturaSEI);
		if(isAssinaturaSEI){
			var campoObs = document.frm_principal.<?=vopessoa::$nmAtrObservacao?>;
			var obs = campoObs.value;
			var msgassinaturaSEI = "<?=vopessoa::$MSG_INCIDENTE_PADRAO_NUMERO?>";
			var msgincidente = "<?=vopessoa::$MSG_INCIDENTE_PADRAO?>";
			var isIncidenteInformado = existeString1EmString2(msgincidente, obs);
			var msgNaoInformado = "<?=voMensageria::getMSGSemIncidenteCadastroPessoaSEI()?>";
			var isIncidenteDispensado = existeString1EmString2(msgNaoInformado, obs);
			var msg = "Informe o número do incidente de cadastro do fornecedor externo no SEI, no campo de 'observações', no seguinte formato: \n" + msgassinaturaSEI + ".";
			msg += "\nAcaso seja totalmente desconhecido, digite: \n"+msgNaoInformado+".";
	
			var numeroIncidente = "";		
			var tamanhoStrIncidente = msgincidente.length;
			var obsSemBraco = obs.replaceAll(" ","");
			indiceInicial = obsSemBraco.indexOf(msgincidente);
			numeroIncidente = obsSemBraco.substr(indiceInicial+tamanhoStrIncidente+1, <?=constantes::$TAM_NUM_INCIDENTE_PADRAO?>);
			/*alert(obsSemBraco);
			alert(numeroIncidente);*/
			if(!isIncidenteDispensado && (!isIncidenteInformado || !isNumero(numeroIncidente))){
				exibirMensagem(msg);
				campoObs.focus();
			    return false;			
			}
		}		 				
				
		}catch(ex){
			alert("<?=CONSTANTES::$MSG_REFRESH_BIBLIO?>");
			alert(ex);
			return false;
		}	
	
	return true;
}

function validaVinculo(){
	var vinculo = document.frm_principal.<?=vopessoavinculo::$nmAtrCd?>.value;
	if(vinculo == <?=dominioVinculoPessoa::$CD_VINCULO_SERVIDOR?>){		
		if (!isCampoTextoValido(document.frm_principal.<?=vogestor::$nmAtrCd?>, true, 1, <?=TAMANHO_CODIGOS?>, true)){
			exibirMensagem("Selecione o Órgão Gestor!");
		    return false;
		}
	}	
	return true;
}

function verificaVinculo(){
	var vinculo = document.frm_principal.<?=vopessoavinculo::$nmAtrCd?>.value;
	var campoDIVGestor = document.getElementById("<?=vogestor::getNmTabela()?>");
	var campoDIVContratado = document.getElementById("<?=vopessoa::$ID_REQ_DIV_CONTRATADO?>");
	var campoDIVServidor = document.getElementById("<?=vopessoa::$ID_REQ_DIV_SERVIDOR?>");
	if(vinculo == <?=dominioVinculoPessoa::$CD_VINCULO_SERVIDOR?>){
		campoDIVGestor.style.display = "";		
	}
	else{ 
		campoDIVGestor.style.display = "none";
		limpaCampoGestor();
	}

	if(vinculo == <?=dominioVinculoPessoa::$CD_VINCULO_CONTRATADO?>){
		campoDIVContratado.style.display = "";		
	}
	else{ 
		campoDIVContratado.style.display = "none";
	}	

	var pColecaoIDCamposRequired = ["<?=vopessoavinculo::$nmAtrInAtribuicaoPAAP?>",
		"<?=vopessoavinculo::$nmAtrInAtribuicaoPregoeiro?>"];
	if(vinculo == <?=dominioVinculoPessoa::$CD_VINCULO_SERVIDOR?>){
		//biblioteca_funcoes_principal.js
		esconderDiv(campoDIVServidor, pColecaoIDCamposRequired, false);		
	}
	else{ 
		esconderDiv(campoDIVServidor, pColecaoIDCamposRequired, true);
	}	
	
}

function iniciar(){
	verificaVinculo();	
}

function abrirJanelaAuxiliarGestor(){
	//abrirJanelaAuxiliar('".$link."',true, false, false);\" "		
}

function alteracaoNome(){
	var vinculo = document.getElementById("<?=vopessoavinculo::$nmAtrCd?>");
	var isFornecedor = vinculo.value == <?=dominioVinculoPessoa::$CD_VINCULO_CONTRATADO?>;
	if(isFornecedor){ 
		exibirMensagem("Em se tratando de fornecedor, para identificação futura, inclua o nome antigo no campo de observações.");
	}
}

function transferirDadosPessoa(cd, nm) {		
	document.getElementById("<?=vopessoavinculo::$nmAtrCdPessoaRepresentante?>").value = completarNumeroComZerosEsquerda(cd, <?=TAMANHO_CODIGOS?>);
	document.getElementById("<?=vopessoavinculo::$ID_REQ_NmRepresentante?>").value = nm;
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
<INPUT type="hidden" id="<?=vopessoa::$nmAtrCd?>" name="<?=vopessoa::$nmAtrCd?>" value="<?=$vo->cd?>">
 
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
	        include_once(caminho_util. "dominioSimNao.php");
	        $comboSimNao = new select(dominioSimNao::getColecao());
	         
	        if(!$isInclusao){?>
	        	<TR>
	        	<TH class="campoformulario" nowrap width=1%>Código:</TH>
	        	<TD class="campoformulario" colspan=3><INPUT type="text" value="<?php echo(complementarCharAEsquerda($vo->cd, "0", TAMANHO_CODIGOS));?>"  class="camporeadonlyalinhadodireita" size="5" readonly></TD>
	        	</TR>        	 
	        <?php }?>            
            <!-- <TR>
                <TH class="campoformulario" nowrap>Órgão Gestor:</TH>
                <TD class="campoformulario" colspan="3">
                     <?php
                    include_once(caminho_funcoes. "gestor/biblioteca_htmlGestor.php");
                    echo getComboGestor(null, $nmAtrCdGestor, $nmAtrCdGestor, $vo->cdGestor);                    
                    ?>
            </TR>-->                            
			<TR>
                <TH class="campoformulario" nowrap width=1%>Nome:</TH>
                <TD class="campoformulario" width="1%"><INPUT type="text" id="<?=vopessoa::$nmAtrNome?>" name="<?=vopessoa::$nmAtrNome?>" onChange="alteracaoNome();" value="<?php echo($nome);?>"  class="camponaoobrigatorio" size="50" required></TD>
                <TH class="campoformulario" width="1%" nowrap>CNPJ/CPF:</TH>
                <TD class="campoformulario" ><INPUT type="text" id="<?=vopessoa::$nmAtrDoc?>" name="<?=vopessoa::$nmAtrDoc?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo(documentoPessoa::getNumeroDocFormatado($doc));?>" required class="camponaoobrigatorio" size="20" maxlength="18"></TD>
            </TR>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Email(s):</TH>
                <?php
                $msgVariosEmails = voMensageria::$MSG_INCLUSAO_VARIOS_EMAILS;
                ?>
                <TD class="campoformulario" width="1%" colspan=3>
                <INPUT type="text" onKeyUp="validarCampoTexto(this,100);" id="<?=vopessoa::$nmAtrEmail?>" name="<?=vopessoa::$nmAtrEmail?>"  value="<?php echo($email);?>" <?=getMsgPadraoInputText($msgVariosEmails);?> class="camponaoobrigatorio" size="100" required>                
                <?php
                echo getTextoHTMLTagMouseOver("", $msgVariosEmails);
                echo getDivHtmlAreaTransferencia("copiar.lista.email", vopessoa::$nmAtrEmail);
                ?>
                </TD>
            </TR>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Telefone(s):</TH>
                <TD class="campoformulario" width="1%" colspan=3><INPUT type="text" id="<?=vopessoa::$nmAtrTel?>" name="<?=vopessoa::$nmAtrTel?>"  value="<?php echo($vo->tel);?>"  class="camponaoobrigatorio" size="50" maxlength="100"></TD>
            </TR>    
			<TR>
                <TH class="campoformulario" nowrap width=1%>Endereço:</TH>
                <TD class="campoformulario" width="1%" colspan=3>
                				<textarea rows="2" cols="60" id="<?=vopessoa::$nmAtrEndereco?>" name="<?=vopessoa::$nmAtrEndereco?>" class="camponaoobrigatorio" maxlength="300"><?php echo($vo->endereco);?></textarea>
				</TD>
            </TR>
            <?php
            $idobs = vopessoa::$nmAtrObservacao;            
            ?>                 
			<TR>
                <TH class="campoformulario" nowrap width=1%>Observação:</TH>
                <TD class="campoformulario" width="1%" colspan=3>
                				<textarea rows="2" cols="60" id="<?=$idobs?>" name="<?=$idobs?>" class="camponaoobrigatorio" maxlength="300"><?php echo($vo->obs);?></textarea>
                				<?php
                				$idRadioCheck = "Sem.incidente";
                				echo getCheckBoxBoolean($idRadioCheck, $idRadioCheck, voMensageria::getMSGSemIncidenteCadastroPessoaSEI(), null,
                						"onClick=\"var campoobs = getElementByIdValido('$idobs');if(this.checked){campoobs.value += this.value;}else{campoobs.value = campoobs.value.replaceAll(this.value,'');}\"",
                						$idRadioCheck);                				
                				?>
                				
	            <SCRIPT language="JavaScript" type="text/javascript">
	            	colecaoIDCamposRequired = ["<?=vopessoa::$nmAtrEmail?>",
	            							"<?=vopessoa::$nmAtrDoc?>"];
	            </SCRIPT>
	            <br><INPUT type="checkbox" id="checkResponsabilidade" name="checkResponsabilidade" value="" onClick="validaFormRequiredCheckBox(this, colecaoIDCamposRequired);">
	            <?=voMensageria::$DS_RESPONSABILIDADE_CAMPO_OBR?>
                				
				</TD>
            </TR>     
            <TR>
                <TH class="campoformulario" nowrap>Vínculo:</TH>
                <TD class="campoformulario" colspan="3" nowrap>
                     <?php
                    include_once("biblioteca_htmlPessoa.php");
                    echo getComboPessoaVinculo(vopessoavinculo::$nmAtrCd, vopessoavinculo::$nmAtrCd, $vopessoavinculo->cd, "camponaoobrigatorio", " required onChange='verificaVinculo();' ");                    
                    ?>                     
                    <div id="<?=vogestor::getNmTabela()?>">
	                    Órgão Gestor/Código:<INPUT type="text" id="<?=vogestor::$nmAtrCd?>" name="<?=vogestor::$nmAtrCd?>" value="<?=complementarCharAEsquerda($colecao[vogestor::$nmAtrCd], "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
	                    Descrição: <INPUT type="text" id="<?=vogestor::$nmAtrDescricao?>" name="<?=vogestor::$nmAtrDescricao?>" value="<?=$colecao[vogestor::$nmAtrDescricao]?>"   class="camporeadonly" size="30" readonly>
	                    <?php echo getLinkPesquisa("../gestor");?>
                    </div>
                    <div id="<?=vopessoa::$ID_REQ_DIV_CONTRATADO?>">
			            <TABLE class="filtro" cellpadding="0" cellspacing="0">
			            <TBODY>
			            	 <TR>
					            <TH class="campoformulario" nowrap width="1%">Representante:</TH>
					            <TD class="campoformulario" colspan="3">
				                    Código:<INPUT type="text" id="<?=vopessoavinculo::$nmAtrCdPessoaRepresentante?>" name="<?=vopessoavinculo::$nmAtrCdPessoaRepresentante?>" value="<?=complementarCharAEsquerda($colecao[vopessoavinculo::$nmAtrCdPessoaRepresentante], "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
				                    Nome: <INPUT type="text" id="<?=vopessoavinculo::$ID_REQ_NmRepresentante?>" name="<?=vopessoavinculo::$ID_REQ_NmRepresentante?>" value="<?=$colecao[vopessoavinculo::$ID_REQ_NmRepresentante]?>"   class="camporeadonly" size="30" readonly>
				                    <?php 
				                    $linkpessoa = "../" . vopessoa::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR;
				                    echo getLinkPesquisa($linkpessoa);				                    
				                    $nmCamposDocApagar = array(
				                    		vopessoavinculo::$nmAtrCdPessoaRepresentante,
				                    		vopessoavinculo::$ID_REQ_NmRepresentante,
				                    );
				                    echo getBorracha($nmCamposDocApagar, "");
				                    
				                    ?>
					            </TD>
					        </TR>			            
				        	<TR>
				        	<TD class="campoformulario" nowrap colspan=4>
				                <?php					            
					            $arrayParamCaracteristicas = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas , dominioPessoaCaracteristicas::getColecao(), 1, false, "", false, " ");
					            $arraylegenda[dominioPessoaCaracteristicas::$CD_DISPENSA_PGE] = "Dispensa de acordo com a portaria PGE.";
					            $arraylegenda[dominioPessoaCaracteristicas::$CD_FORNECEDOR_INTERNO] = "Entidade que trabalha com o SEI. Tem acesso de usuário INTERNO.";
					            $arrayParamCaracteristicas[20] = $arraylegenda; 
					            echo dominio::getHtmlChecksBoxArray($arrayParamCaracteristicas);

					            echo "Email/Setor SEI:" .getInputText(vopessoa::$nmAtrEmailSEI, vopessoa::$nmAtrEmailSEI, $vo->emailSEI, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 60, null, 
					            		getMsgPlaceHolder("inclua o e-mail (ou setor) de quem assina no SEI (se mais de um, separe-os por ';')."));
					            echo getDivHtmlAreaTransferencia("copiar.lista.email", vopessoa::$nmAtrEmailSEI);
					            ?>
				        	</TD>
				        	</TR>
				        	<TR>
				        	<TD class="campoformulario" colspan=4>
				                <?php 
					            echo "Participa do PAT (Programa de Alimentação do Trabalhador)?: ";
					            echo $comboSimNao->getHtmlCombo(vopessoa::$nmAtrInPAT,vopessoa::$nmAtrInPAT, $vo->inPAT, true, "camponaoobrigatorio", false,"");
					            ?>				        	
				        	</TD>
				        	</TR>
				        </TBODY>        	 
			            </TABLE>
                    </div>
                    <div id="<?=vopessoa::$ID_REQ_DIV_SERVIDOR?>">
		                <?php 
			            echoo("Tem atribuição de instruir PAAP?: ". $comboSimNao->getHtmlCombo(vopessoavinculo::$nmAtrInAtribuicaoPAAP,vopessoavinculo::$nmAtrInAtribuicaoPAAP, $vopessoavinculo->inAtribuicaoPAAP, true, "camponaoobrigatorio", false," required "));
			            echo "É pregoeiro?: ".$comboSimNao->getHtmlCombo(vopessoavinculo::$nmAtrInAtribuicaoPregoeiro ,vopessoavinculo::$nmAtrInAtribuicaoPregoeiro , $vopessoavinculo->inAtribuicaoPregoeiro, true, "camponaoobrigatorio", false," required ");
			            ?>
                    </div>
            </TR>               

        <?php if(!$isInclusao){
            echo "<TR>" . incluirUsuarioDataHoraDetalhamento($vo) .  "</TR>";
        }?>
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
