<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	$vo = new voFilaDistribuicao();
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
		$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

		$dbprocesso = $vo->dbprocesso;
		//pode vir mais de um registro porque pode ter mais de um setor associado
		$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
		$vo->getDadosBanco($colecao);
		
		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ALTERAR ";
	}


	$titulo = $vo::getTituloJSP();
	$titulo = $nmFuncao . $titulo;
	setCabecalho($titulo);
	
	$ID_REQ_CDSETOR_ORIGEM = "cdSetorOrigem";
	//colecao
	$ID_REQ_CDSETOR_DESTINO = voUsuarioInfo::$nmAtrSetor;
	
	$idCampoCarac = voUsuarioInfo::$nmAtrInCaracteristicas;
	$nmCampoCarac = $idCampoCarac ."[]";	
	?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	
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

function formatarFormNovoUsuarioPadrao() {
	//inicialmente o usuario padrao pode tramitar  DE TODOS OS SETORES;
}

</SCRIPT>

<?=setTituloPagina($vo->getTituloJSP())?>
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
	        $complementoHTML = "";	        
	        if(!$isInclusao){
	        	$id = $vo->id;
	        	echo getInputHidden(voFilaDistribuicao::$nmAtrSq, voFilaDistribuicao::$nmAtrSq, $vo->sq);
	        }
	        ?>
			<TR>
                <TH class="campoformulario" nowrap>Fila:</TH>
                <TD class="campoformulario" width="95%" colspan=3>
                <?php                
                $comboSetor = new select(dominioSetor::getColecao());
                $comboIdFila = new select(dominioFilaUsuarioDistribuicao::getColecao());
                $idFila = voFilaDistribuicao::$nmAtrIdFila;
                echo " |ID.Fila :". $comboIdFila->getHtmlComboArray(array($idFila,$idFila, $vo->idfila, true, false, "camponaoobrigatorio", false, "", null, false));
                
                $comboTpFila = new select(dominioTpFila::getColecao());
                $tpFila = voFilaDistribuicao::$nmAtrTpFila;
                echo " |Tp.Fila :". $comboTpFila->getHtmlComboArray(array($tpFila,$tpFila, $vo->tpfila, true, false, "camponaoobrigatorio", false, "", null, false));
                
                $idSetorFila = voFilaDistribuicao::$nmAtrCdSetor;
                $arraySetor = array($idSetorFila,$idSetorFila, $vo->cdSetor, true, true, "camponaoobrigatorio", false, "", null, false, constantes::$CD_NAO);
                echo " |Setor.Fila:" . $comboSetor->getHtmlComboArray($arraySetor);                
        		?>                
                </TD>
            </TR>	        	        
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;</DIV>
	</TD>
</TR>        	        	
	        <?php
	        //if(!$isInclusao){
	            echo "<TR>" . incluirUsuarioDataHoraDetalhamento($vo) .  "</TR>";
	        //}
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
