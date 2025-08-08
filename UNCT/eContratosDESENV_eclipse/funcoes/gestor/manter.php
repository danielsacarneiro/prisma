<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_vos."vousuario.php");
include_once(caminho_vos."dbgestor.php");

//inicia os parametros
inicioComValidacaoUsuario(true);

$vo = new vogestor();
//var_dump($vo->varAtributos);

$funcao = @$_GET["funcao"];

$readonly = "";
$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

$nmFuncao = "";
if($isInclusao){    
	$nmFuncao = "INCLUIR ";	
}else{
    $readonly = "readonly";
	$chave = @$_GET["chave"];
	$array = explode("*",$chave);
	
	$vo->cd = $array[0];
    $vo->cdHistorico = $array[1];
    $isHistorico = ("S" == $vo->cdHistorico);        
	
	$dbprocesso = new dbgestor(null);					
	$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
	
	$descricaoPai = $colecao[filtroManterGestor::$NmColDescricaoOrgaoPai];
	
	$vo->getDadosBanco($colecao);
	putObjetoSessao($vo->getNmTabela(), $vo);

    $nmFuncao = "ALTERAR ";
}

$titulo = "ÓRGÃO GESTOR";
$titulo = $nmFuncao . $titulo;
setCabecalho($titulo);

$nome  = $vo->descricao;
    
$dhInclusao = $vo->dhInclusao;
$dhUltAlteracao = $vo->dhUltAlteracao;
$cdUsuarioInclusao = $vo->cdUsuarioInclusao;
$cdUsuarioUltAlteracao = $vo->cdUsuarioUltAlteracao;

$idCampoCarac =  vogestor::$nmAtrInCaracteristicas;
$nmCampoCaracteristicasHtml = $idCampoCarac ."[]";

?>
<!DOCTYPE html>
<HTML lang="pt-BR">
<HEAD>
<?=setTituloPagina($titulo)?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function cancela() {
	//history.back();
	location.href="<?=getLinkRetornoConsulta()?>";	
}

function transferirDadosOrgaoGestor(cdGestor, dsGestor) {		   
	document.getElementsByName("<?=vogestor::$nmAtrCd?>").item(0).value = completarNumeroComZerosEsquerda(cdGestor, <?=TAMANHO_CODIGOS?>);
	document.getElementsByName("<?=vogestor::$nmAtrDescricao?>").item(0).value = dsGestor;
}

function validarCampoTextoHierarquia(pCampo, pEvento) {
	var str = pCampo.value;
	var tam = str.length;

	if (isTeclaFuncional(pEvento)) {
		return;
	}

	/*var filtro = /^([a-zA-Z0-9 -])*$/;
	if (!filtro.test(str)) {
		pCampo.value = str.substr(0, tam - 1)
		exibirMensagem("Inclua no formato XXX-YYY-ZZZ para separar setores com hierarquia. Não utilize acentos.");
		focarCampo(pCampo);
	}*/
}

function confirmar() {
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="confirmar.php" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
<INPUT type="hidden" id="<?=vousuario::$nmAtrID?>" name="<?=vousuario::$nmAtrID?>" value="<?=id_user?>">
<INPUT type="hidden" id="<?=vogestor::$nmAtrCd?>" name="<?=vogestor::$nmAtrCd?>" value="<?=$vo->cd?>">
 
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
	        <?php if(!$isInclusao){?>
				<TR>
	                <TH class="campoformulario" nowrap width=1%>Código:</TH>
	                <TD class="campoformulario" colspan=3><INPUT type="text" value="<?php echo(complementarCharAEsquerda($vo->cd, "0", TAMANHO_CODIGOS));?>"  class="camporeadonlyalinhadodireita" size="5" readonly></TD>
	            </TR>                            
	        <?php }
	        
	        $idCdORgaoPAI = vogestor::$nmAtrCdPai;	        
	        $arrayCdORgaoPAI = array($idCdORgaoPAI,$idCdORgaoPAI, $vo->cdPai, true);
	        $arrayCdORgaoPAI[6]=false;	        
	        $arrayCdORgaoPAI[7]=$descricaoPai ;
	        $arrayCdORgaoPAI[8]=true;
	        ?> 
			<TR>
                <TH class="campoformulario" nowrap width=1%>Órgão Superior:</TH>
                <TD class="campoformulario" colspan=3><?=getComponenteHTMLOrgao($arrayCdORgaoPAI)?></TD>
            </TR>	                   
			<TR>
                <TH class="campoformulario" nowrap width=1%>Descrição:</TH>
                <TD class="campoformulario" colspan=3>
                |Sigla: <INPUT type="text" id="<?=vogestor::$nmAtrSigla?>" name="<?=vogestor::$nmAtrSigla?>"  value="<?php echo(str_replace("/", "-", $vo->sigla));?>" class="camponaoobrigatorio" size="9" required>
                |Descrição: <INPUT type="text" id="<?=vogestor::$nmAtrDescricao?>" name="<?=vogestor::$nmAtrDescricao?>"  value="<?php echo(str_replace("/", "-", $nome));?>" onKeyUp='validarCampoTextoHierarquia(this);' class="camponaoobrigatorio" size="50" required>
                |CNPJ: <INPUT type="text" id="<?=vogestor::$nmAtrNumDoc?>" name="<?=vogestor::$nmAtrNumDoc?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo(documentoPessoa::getNumeroDocFormatado($vo->numdoc));?>" class="camponaoobrigatorio" size="20" maxlength="18" required>
                </TD>                
            </TR>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Email(s):</TH>
                <?php
                $msgVariosEmails = voMensageria::$MSG_INCLUSAO_VARIOS_EMAILS;
                ?>
                <TD class="campoformulario" width="1%" colspan=3>
                <INPUT type="text" onKeyUp="validarCampoTexto(this,100);" id="<?=vogestor::$nmAtrEmail?>" name="<?=vogestor::$nmAtrEmail?>"  value="<?php echo($vo->email);?>" <?=getMsgPadraoInputText($msgVariosEmails);?> class="camponaoobrigatorio" size="100" required>                
                <?php
                echo getTextoHTMLTagMouseOver("", $msgVariosEmails);
                echo getDivHtmlAreaTransferencia("copiar.lista.email", vopessoa::$nmAtrEmail);
                ?>
                </TD>
            </TR>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Telefone:</TH>
                <TD class="campoformulario" colspan=3><INPUT type="text" id="<?=vogestor::$nmAtrTelefone?>" name="<?=vogestor::$nmAtrTelefone?>"  value="<?=$vo->telefone;?>" onKeyUp='validarCampoTexto(this);' class="camponaoobrigatorio" size="50" required></TD>
            </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            $arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasGestor::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasGestor::getHtmlChecksBoxArray($arrayParamCarac);	
	            
	            echo getInputHiddenACompararBanco($idCampoCarac, $idCampoCarac, $vo->inCaracteristicas);
	            	            
	            echo getInputCampoCheckResponsabilidade(array(vogestor::$nmAtrNumDoc, vogestor::$nmAtrTelefone, vogestor::$nmAtrEmail));	            	            
	          	?>
				</TD>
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
								<?php
								if($funcao == "I" || $funcao == "A"){
								?>
                                    <TD class="botaofuncao"><?=getBotaoConfirmar()?></TD>
								<?php
								}?>
								<TD class="botaofuncao"><button id="cancelar" onClick="javascript:cancela();" class="botaofuncaop" type="button" accesskey="c">Cancelar</button></TD>                                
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
