<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_util."dominioSetor.php");
include_once(caminho_vos."dbDocumento.php");

//inicia os parametros
inicio();

$vo = new voContratoEventoItem();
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
echo getInputHidden(voContratoEventoItem::$nmAtrCdItem, voContratoEventoItem::$nmAtrCdItem, $vo->cdItem);
echo getInputHidden(voContratoEventoItem::$nmAtrSqLote, voContratoEventoItem::$nmAtrSqLote, $vo->sqLote);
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
		echo getDadosContratoEvento(null, $vo->vocontratoevento);
		?>
		<TR>
		<TD class="conteinerfiltro" colspan=4>
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">		
			<TR>
                    <TH class="headertabeladados" width="1%" nowrap>Lote</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Cd.Efisco</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Qtd.</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Unitário</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Fator</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Valor</TH>
        	</TR>
                <?php
                //var_dump($vo);
                //$vo->dtReferencia = null;                                
                $colspan=6;
                if($isHistorico){
                	$colspan++;
                }
                
                
                        $voAtual = $vo; 
                                                
                        $vocontratoAtual = $voAtual->vocontratoevento->vocontrato;
                        $vlItem = $voAtual->vlItem;
                        
                        $vlTotal += $vlItem;
                ?>        
		<TR>	
                    <TD class="tabeladados" nowrap><?php echo complementarZerosAEsquerda($vo->sqLote);?></TD>
                    <TD class="tabeladados" nowrap><?php echo complementarCharAEsquerda($vo->cdItem, "0", TAMANHO_CODIGOS_SAFI);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->qtd,2);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->vlUnitario,4);?></TD>
					<TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->fator);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($vlItem,4);?></TD>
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