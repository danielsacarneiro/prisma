<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_util."dominioSetor.php");
include_once(caminho_vos."dbDocumento.php");

//inicia os parametros
try{
inicio();

$vo = new voContratoConsumoItem();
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
<?php
echo getInputHidden(voContratoConsumoItem::$nmAtrSq, voContratoConsumoItem::$nmAtrSq, $vo->sq);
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
		echo getDadosContratoEvento(null, $vo->vocontratoeventoitem->vocontratoevento);
		?>
		<TR>
		<TD class="conteinerfiltro" colspan=4>
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">		
		<TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Geral:</TH>
            <TD class="campoformulario" colspan=3>
            <?php 
            $strhtmlClass = constantes::$CD_CLASS_CAMPO_READONLY;
            $combo = new select(dominioTpDocConsumo::getColecao());			
            $comboProjeto = new select(dominioProjetosCentralIT::getColecao());
            
            echo "Projeto.: ". $comboProjeto->getHTMLDetalhamento(voContratoConsumoItem::$nmAtrCdItemNivel2, voContratoConsumoItem::$nmAtrCdItemNivel2, $vo->cdItemNivel2);            
            echo "TipoDoc.: ". $combo->getHTMLDetalhamento(voContratoConsumoItem::$nmAtrTpDoc, voContratoConsumoItem::$nmAtrTpDoc, $vo->tpDoc);            
            
			echo getTextoHTMLTagMouseOver(" Num.DOC:", "Número da fatura/OS.");
			echo getInputText(voContratoConsumoItem::$nmAtrNumDoc, voContratoConsumoItem::$nmAtrNumDoc, $vo->numDoc, $strhtmlClass, 4, null, " readonly");
			echo getTextoHTMLTagMouseOver(" Doc.SEI:", "Id.Documento do SEI que registra a operação.");
			echo getInputText(voContratoConsumoItem::$nmAtrIdDocSEI, voContratoConsumoItem::$nmAtrIdDocSEI, $vo->idDocSEI, $strhtmlClass, 12, null, " readonly");
 
            echo "Data" . ": " . getInputTextData(voContratoConsumoItem::$nmAtrDtReferencia, voContratoConsumoItem::$nmAtrDtReferencia, getData($vo->dtReferencia), constantes::$CD_CLASS_CAMPO_READONLY, " readonly ");
            ?>
            </TD>            
        </TR>        	        	        
		<TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Item:</TH>
            <TD class="campoformulario" colspan=3>
            <?php 
			echo "Cd.Efisco: " . getInputText(voContratoEventoItem::$nmAtrCdItem, voContratoEventoItem::$nmAtrCdItem, $vo->vocontratoeventoitem->cdItem, $strhtmlClass, 12, null, " readonly");
			echo "| Lote: " . getInputText(voContratoEventoItem::$nmAtrSqLote, voContratoEventoItem::$nmAtrSqLote, complementarZerosAEsquerda($vo->vocontratoeventoitem->sqLote,3), $strhtmlClass, 12, null, " readonly");
			echo "| Qtd.: " . getInputText(voContratoConsumoItem::$nmAtrQtd, voContratoConsumoItem::$nmAtrQtd, getMoeda($vo->qtd), $strhtmlClass, 12, null, " readonly");
			echo "| Valor: " . getInputText(voContratoConsumoItem::$nmAtrVlConsumo, voContratoConsumoItem::$nmAtrVlConsumo, getMoeda($vo->vlConsumo), $strhtmlClass, 12, null, " readonly");
			echo "| Fator: " . getInputText(voContratoEventoItem::$nmAtrFator, voContratoEventoItem::$nmAtrFator, getMoeda($vo->vocontratoeventoitem->fator), $strhtmlClass, 12, null, " readonly");
			echo "| Vl.Unitario: " . getInputText(voContratoEventoItem::$nmAtrVlUnitario, voContratoEventoItem::$nmAtrVlUnitario, getMoeda($vo->vocontratoeventoitem->vlUnitario), $strhtmlClass, 12, null, " readonly");
			echo "| Vl.Item.Original: " . getInputText(voContratoEventoItem::$nmAtrVlItem, voContratoEventoItem::$nmAtrVlItem, getMoeda($vo->vocontratoeventoitem->vlItem), $strhtmlClass, 12, null, " readonly");
            ?>             
            </TD>            
        </TR>    
        <TR>
            <TH class="campoformulario" nowrap width="1%">Observação:</TH>
            <TD class="campoformulario" colspan="3"><textarea rows="3" cols="70" id="<?=voContratoConsumoItem::$nmAtrObs?>" name="<?=voContratoConsumoItem::$nmAtrObs?>" 
	            class="camporeadonly" readonly><?=$vo->obs?></textarea>
            <?php            
            include_once(caminho_util. "dominioSimNao.php");
            $comboSimNao = new select(dominioSimNao::getColecao());            
            echo " Autorização de saldo extra?: " . $comboSimNao->getHTMLDetalhamento(voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao,voContratoConsumoItem::$nmAtrInAutorizacaoSaldoGestao, $vo->inAutorizacaoSaldo);            
            ?>           
	            
	         </TD>
	    </TR>            	        	        
        </TABLE>
        </DIV>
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
