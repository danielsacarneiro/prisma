<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_util."dominioSetor.php");
include_once(caminho_vos."dbDocumento.php");

//inicia os parametros
inicio();

$vo = new voContratoEmpenho();
$vo->getVOExplodeChave();
//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";
$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
$vo->getDadosBanco($colecao);
putObjetoSessao($vo->getNmTabela(), $vo);

$nmFuncao = "DETALHAR ";

$titulo = $vo::getTituloJSP();
$complementoTit = "";
$isExclusao = false;
if($isHistorico)
	$complementoTit = " Histórico";

$funcao = @$_GET["funcao"];
if($funcao == constantes::$CD_FUNCAO_EXCLUIR){
	$nmFuncao = "EXCLUIR ";
	$isExclusao = true;
}

$titulo = $nmFuncao. $titulo. $complementoTit;
setCabecalho($titulo);

?>

<!DOCTYPE html>
<HEAD>
<?=setTituloPagina($vo->getTituloJSP())?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function cancelar() {
	//history.back();
	/*lupa = document.frm_principal.lupa.value;	
	location.href="index.php?consultar=S&lupa="+ lupa;*/

	location.href="<?=getLinkRetornoConsulta()?>";	
}

function confirmar() {
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
	  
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
		<?php		
		require_once (caminho_funcoes."contrato/biblioteca_htmlContrato.php");
		//getColecaoContratoDet($voDemanda->colecaoContrato, true);
		//$voDemanda = new voDemanda();
		$arrayContrato = array($vo->vocontrato, null, false, true);
		$arrayContrato[7] = true;
		getContratoDetalhamentoParam($arrayContrato);		
		?>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">Dados do Empenho:</DIV>
	</TD>
</TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Número:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrCd?>" name="<?=voContratoEmpenho::$nmAtrCd?>"  value="<?=$vo->getNumEmpenhoFormatado()?>"             
            class="camporeadonly" size="13" readonly>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">UG:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrCdUG?>" name="<?=voContratoEmpenho::$nmAtrCdUG?>"  value="<?=$vo->cdUG?>"             
            class="camporeadonly" size="7" readonly>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Data:</TH>
            <TD class="campoformulario" colspan="3">
            <?=getInputTextData(voContratoEmpenho::$nmAtrData, voContratoEmpenho::$nmAtrData, getData($vo->data), constantes::$CD_CLASS_CAMPO_READONLY, "readonly")?>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Num.Doc.SEI:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrNumDocSEI?>" name="<?=voContratoEmpenho::$nmAtrNumDocSEI?>"  value="<?=$vo->numDocSEI?>"             
            class="camporeadonly" size="12" readonly>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap width="1%">Valor:</TH>
            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voContratoEmpenho::$nmAtrValor?>" name="<?=voContratoEmpenho::$nmAtrValor?>"  value="<?=getMoeda($vo->valor,4);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 4, event);"             
            class="camporeadonly" size="15" readonly>
            </TD>
        </TR>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;</DIV>
	</TD>
</TR>        	        	
			<?php
	            echo incluirUsuarioDataHoraDetalhamento($vo);	        	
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