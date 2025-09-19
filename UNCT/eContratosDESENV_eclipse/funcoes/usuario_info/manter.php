<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	$vo = new voUsuarioInfo();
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
		$isHistorico = ($voContrato->sqHist != null && $voContrato->sqHist != "");

		$dbprocesso = $vo->dbprocesso;
		//pode vir mais de um registro porque pode ter mais de um setor associado
		$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
		$vo->getDadosBanco($colecao[0]);
		$vo->setColecaoSetorRegistroBanco($colecao);

		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ALTERAR ";
	}


	$titulo = voUsuarioInfo::getTituloJSP();
	$titulo = $nmFuncao . $titulo;
	setCabecalho($titulo);
	
	$ID_REQ_CDSETOR_ORIGEM = "cdSetorOrigem";
	//colecao
	$ID_REQ_CDSETOR_DESTINO = voUsuarioInfo::$nmAtrSetor;
	
	$idCampoCarac = voUsuarioInfo::$nmAtrInCaracteristicas;
	$nmCampoCarac = $idCampoCarac ."[]";
	
	$nmdivSEI = "div_SEI";
	$isCarregarUsuarios = !isAtributoValido($vo->idSEI);
	$login = $vo->login;
	?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	
	return true;
}

function cancelar() {
	//history.back();
	location.href="index.php?consultar=S";	
}

function confirmar() {
	if(!isFormularioValido())
		return false;

	return confirm("Confirmar Alteracoes?");    
}

function formatarFormNovoUsuarioPadrao() {
	//inicialmente o usuario padrao pode tramitar  DE TODOS OS SETORES;
}

function listarUsuariosSEI(nmdiv, chave){	
    var link = "<?=getCaminhoServidorFuncoes()?>" + "usuario_info/campoDadosListarUsuarioSEI.php";
    //varDumpAdmin($link);
    realizarOperacao(() => getDadosAJAXPorChaveGenerica(nmdiv, chave, link, true));	
}

</SCRIPT>

<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="if(<?=getJSExpressaoBoolean($isCarregarUsuarios)?>){listarUsuariosSEI('<?=$nmdivSEI?>', '<?=$login?>');}">
	  
<FORM name="frm_principal" method="post" action="confirmar.php" onSubmit="return confirmar();">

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
	        
	        $comboSetor = new select(dominioSetor::getColecao());
	        if(!$isInclusao){
	        	$id = $vo->id;
	        }
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">ID:</TH>
				<TD class="campoformulario" nowrap width="1%"><INPUT type="text" id="<?=voUsuarioInfo::$nmAtrID?>" name="<?=voUsuarioInfo::$nmAtrID?>" value="<?php echo complementarCharAEsquerda($vo->id, "0", TAMANHO_CODIGOS);?>"  class="camporeadonly" size="7" readonly></TD>
				<TH class="campoformulario" >Nome:</TH>
				<TD class="campoformulario"><INPUT type="text" id="<?=voUsuarioInfo::$nmAtrName?>" name="<?=voUsuarioInfo::$nmAtrName?>" value="<?php echo $vo->name;?>"  class="camporeadonly" size="30" readonly>
				<?php
				//echo "Setor.Vínculo:" . $comboSetor->getHtmlCombo(voUsuarioInfo::$nmAtrCdSetorVinculo,voUsuarioInfo::$nmAtrCdSetorVinculo, $vo->cdSetorVinculo, true, "camponaoobrigatorio", false, " required ");
				$idSetorVinculo = voUsuarioInfo::$nmAtrCdSetorVinculo;
				$arraySetor = array($idSetorVinculo,$idSetorVinculo, $vo->cdSetorVinculo, true, true, "camponaoobrigatorio", false, " required ", null, false, constantes::$CD_NAO);
				echo "Setor.Vínculo:" . $comboSetor->getHtmlComboArray($arraySetor);						
				?>
				</TD>
	        </TR>			
		<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	            
	            $isusuavancado = isUsuarioAvancado(); 
	            $varJSisusuAvancado = getExpressaoBooleanJS($isusuavancado);
	            $jsOnClickAdicional = "if(!($varJSisusuAvancado)){exibirMensagem('Usuário não tem permissão para alteração.');this.checked = this.defaultChecked;}";	            
	            //$jsOnClickAdicional = "alert(1)";
	            $arrayParamCarac = array($nmCampoCarac, $vo->inCaracteristicas, null, 1, false, "$jsOnClickAdicional", false, " ");
	            //$arrayParamCarac[12] = true;
	            echo dominioUsuarioCaracteristicas::getHtmlChecksBoxArray($arrayParamCarac);
	             ?>
	            </TD>            
        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLDestacado("EXCEÇÃO")?>:</TH>
	            <TD class="campoformulario">
	            <?php
	            echo $comboSetor->getHtmlComboMultiplo($ID_REQ_CDSETOR_ORIGEM, $ID_REQ_CDSETOR_DESTINO, $vo->colecaoSetor, "camponaoobrigatorio", 10, " ", getTextoHTMLDestacado("Setor"));
	            ?>
			    </TD>
	            <TD class="campoformulario" colspan=2>
	            <?php	            
	            $comboIdFila = new select(dominioFilaUsuarioDistribuicao::getColecao());
	            $idFila = voUsuarioInfo::$nmAtrIdFilaDistribuicao;
	            $nmFila = $idFila . "[]";
	            //varDumpAdmin($vo->idFilaDistribuicao);
	            $arrayfila = array($idFila,$nmFila, $vo->idFilaDistribuicao, true, false, "camponaoobrigatorio", false, "", null, false);
	            $arrayfila[10] = "multiple size=10";
	            echo " |" . getTextoHTMLDestacado("Fila") . ":". $comboIdFila->getHtmlComboArray($arrayfila). getCheckboxSelecionaTodos("teste", $idFila);
	           	            
	            $idUsuSEI = voUsuarioInfo::$nmAtrIdSEI;
	            echo " |Id.SEI: " . getInputText($idUsuSEI, $idUsuSEI, $vo->idSEI, constantes::$CD_CLASS_CAMPO_OBRIGATORIO);
	            echo getTagDivHTML($nmdivSEI);
	            ?>
			    </TD>
	        </TR>
	        <?php
	            if(!$isInclusao){
	        ?>
	       	<TR>
	            <TH class="campoformulario" nowrap width="1%">Desativado?:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
            	include_once(caminho_util. "dominioSimNao.php");
            	$comboSimNao = new select(dominioSimNao::getColecao());
            	//varDumpAdmin($vo);
            	echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInDesativado,voContratoInfo::$nmAtrInDesativado, $vo->inDesativado, true, "campoobrigatorio", false,
	            			" required ");
            	
            	$pArrayCamposResponsabilidade = array(
            	        voUsuarioInfo::$nmAtrCdSetorVinculo,
            	        voUsuarioInfo::$nmAtrIdSEI,
            	);
            	echo getInputCampoCheckResponsabilidade($pArrayCamposResponsabilidade);
            	
	            ?>
			    </TD>
	        </TR>	        
	        <?php
	            }
	        ?>
	        	        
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
