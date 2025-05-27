<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	//$vo = new voContratoEvento();
	$vo = new voContratoEvento();
	$funcao = @$_GET["funcao"];

	$readonly = "";
	$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

	$classChaves = "campoobrigatorio";
	$readonlyChaves = "";

	$nmFuncao = "";
	
	if($isInclusao){
		$nmFuncao = "INCLUIR ";
		//if($isFuncaoListar){
		//}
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

	$idCampoCarac =  voContratoEvento::$nmAtrInCaracteristicas;
	$nmCampoCaracteristicasHtml = $idCampoCarac ."[]";	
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

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {

	var campoDtReferencia = getElementByIdValido("<?=voContratoEvento::$nmAtrDtReferencia?>");
	var campoEspecieContrato = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>;
	var cdEspecieContrato = campoEspecieContrato.value;

	var nmCampoCaracteristicas = "<?=$nmCampoCaracteristicasHtml?>";
	if(!isCheckBoxSelecionado(nmCampoCaracteristicas, true)){
		exibirMensagem("Selecione pelo menos um item 'Características'.");		
		return false;		
	}

	if(campoDtReferencia.value == null || campoDtReferencia.value == ""){
		exibirMensagem("Se conhecida, indique a data de efeitos para melhor funcionamento do sistema!");
	}	
	
	if(campoDtReferencia != null && !isCampoDataValido(campoDtReferencia, false)){
		return false;
	}

	return true;
}

function formataTipo() {
	var campoInCCT = document.frm_principal.<?=voContratoEvento::$nmAtrInCCT?>;
	var campoTipo = document.frm_principal.<?=voContratoEvento::$nmAtrTp?>;
	var tipo = campoTipo.value;

	if(tipo != "<?=dominioTipoContratoEvento::$CD_TIPO_REAJUSTE?>"){
		campoInCCT.value = "N";				
	}else{
		campoInCCT.value = "";
	}
}

function cancelar() {
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {	
	if(!isFormularioValido())
		return false;

	return confirm("Confirmar Alteracoes?");    
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar()">
	  
<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
<?php 
$idSq = voContratoEvento::$nmAtrSq;
echo getInputHidden($idSq, $idSq, $vo->sq);
	
$array = getArrayHTMLInfoTermoNaoNumerado($vo, "dados", 4);
$istermonaonumerado = $array[0]; 
$classLinha = $array[1];
$alertaTermoNaoNumerado = $array[2];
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
		//if($isInclusao){
			$strhtmlChave = "required";
			$strhtmlClass = "camponaoobrigatorioalinhadodireita";
			echo $alertaTermoNaoNumerado;
		?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            if($isInclusao){
		            if(existeObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO)){
		            	$vosessao = getObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO);
		            	$voContrato = $vosessao->vocontrato;	            	
		            }
	            }else{
	            	$voContrato = $vo->vocontrato;
	            	//PARA PERMITIR ALTERACAO DA CHAVE PRIMARIA DO VO A ALTERAR
	            	putObjetoSessao(voContratoEvento::$ID_REQ_VOCONTRATOEVENTO_BASE, $vo);
	            }
	             
	            $pArray = array($voContrato,constantes::$CD_CLASS_CAMPO_OBRIGATORIO,true,true,false,true,"");
	            getContratoEntradaArray($pArray);	            	 
	            ?>
	            </TD>
	        </TR>			
		<?php 
		/*}else{
			$arrayParametro[0] = $voContrato;
			$arrayParametro[1] = null;
			$arrayParametro[2] = false;
			$arrayParametro[3] = true;
			$arrayParametro[4] = null;
			$arrayParametro[5] = true;			
			//var_dump($voContrato);			
			getContratoDetalhamentoParam($arrayParametro);
			$strhtmlChave = "readonly";
			$strhtmlClass = "camporeadonlyalinhadodireita";
		}*/
		?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Tipo:</TH>
	            <TD class="campoformulario" colspan="3">
				<?php
				$combo = new select(dominioTipoContratoEvento::getColecao());
				echo $combo->getHtmlCombo(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, $vo->tp, true, "camponaoobrigatorio", false, " onChange='formataTipo();' required");
				
				include_once(caminho_util. "dominioSimNao.php");
				$comboSimNao = new select(dominioSimNao::getColecao());
				echo "| ". getTextoHTMLTagMouseOver("Reajuste.CCT", "Indicar se se trata de reajuste por convenção coletiva de trabalho (CCT).") . ":" . $comboSimNao->getHtmlCombo(voContratoEvento::$nmAtrInCCT,voContratoEvento::$nmAtrInCCT, $vo->inCCT, true, "campoobrigatorio", false,
	            		" required ");
				?>	
			| Índice: 
            <INPUT type="text" id="<?=voContratoEvento::$nmAtrVlIndice?>" name="<?=voContratoEvento::$nmAtrVlIndice?>"  value="<?=getMoeda($vo->vlIndice,6);?>" 
            class="camponaoobrigatorioalinhadodireita" size="15" >
							
				</TD>
	        </TR>	        	        	        		
		<TR>	
			<TH class="campoformulario" nowrap><?=getTextoHTMLTagMouseOver("Dt.Efeitos", "Efeitos se iniciam com a vigência do contrato.")?>:&nbsp;&nbsp;</TH>
            <TD class="campoformulario" colspan="3">
				<?=getInputTextData(voContratoEvento::$nmAtrDtReferencia, voContratoEvento::$nmAtrDtReferencia, getData($vo->dtReferencia), constantes::$CD_CLASS_CAMPO_OBRIGATORIO);?>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap>Características:&nbsp;&nbsp;</TH>
            <TD class="campoformulario" colspan="3">            
            <?php
            $varCamposPermiteAlteracao = "varJSCamposCaracteristicasPermitidos";
            $varHTMLJSNaoValidaFator = getColecaoComoVariavelJS(dominioCaracteristicasContratoEvento::getColecaoPermissaoCaracteristicasUsuario(),
            		$varCamposPermiteAlteracao, true);
            echo getTagHtmlJavaScript($varHTMLJSNaoValidaFator);
	             
	        $pPropriedadeValorCondicao = getVarComoString(getCaracteristicasUsuarioLogado());
	        $jsOnClickNaoValidaData = "isCheckBoxPermiteAlteracao(this, $pPropriedadeValorCondicao, $varCamposPermiteAlteracao);";
	            
	        $arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasContratoEvento::getColecao(), 1, false, $jsOnClickNaoValidaData, false, " ");
	        $legenda[dominioCaracteristicasContratoEvento::$CD_NAOVALIDA_FATOR] = "Sugere-se utilizar quando o valor unitário NÃO for mensal!";
	        $arrayParamCarac[12] = true;
	        $arrayParamCarac[20] = $legenda;
	        echo dominioAutorizacao::getHtmlChecksBoxArray($arrayParamCarac);
	            ?>
            </TD>
        </TR>
		<TR>	
			<TH class="campoformulario" nowrap>Valor:</TH>
            <TD class="campoformulario" colspan="3">
            Vl.Mensal: 
            <INPUT type="text" id="<?=voContratoEvento::$nmAtrVlMensal?>" name="<?=voContratoEvento::$nmAtrVlMensal?>"  value="<?=getMoeda($vo->vlMensal);?>" 
            class="camporeadonlyalinhadodireita" size="15" readonly>
                        
            Vl.Global: 
            <INPUT type="text" id="<?=voContratoEvento::$nmAtrVlGlobal?>" name="<?=voContratoEvento::$nmAtrVlGlobal?>"  value="<?=getMoeda($vo->vlGlobal);?>" 
            class="camporeadonlyalinhadodireita" size="15" readonly>
            </TD>
        </TR>
<TR>
	<TD halign="left" colspan="4">
	<SCRIPT language="JavaScript" type="text/javascript">
	var colecaoIDCamposRequired = ["<?=voContratoEvento::$nmAtrDtReferencia?>"];
	</SCRIPT>
	<INPUT type="checkbox" id="checkResponsabilidade" name="checkResponsabilidade" value="" onClick="validaFormRequiredCheckBox(this, colecaoIDCamposRequired);"> <?=voMensageria::$DS_RESPONSABILIDADE_CAMPO_OBR?>
	</DIV>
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
