<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
	//inicia os parametros
	inicioComValidacaoUsuario(true);

	$vo = new voMensageria();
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
		$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
		$vo->getDadosBanco($colecao);
		//var_dump($colecao);
		
		$voContrato = new vocontrato();
		$voContrato->getDadosBanco($colecao);
		
		$voContratoInfo = new voContratoInfo();
		$voContratoInfo->getDadosBanco($colecao);
		
		putObjetoSessao($vo->getNmTabela(), $vo);

		$nmFuncao = "ALTERAR ";
		
		//dados do alterar!
		$emailGestor = $colecao[filtroManterMensageria::$NmColEmailGestor];
		$emailFiscal = $colecao[filtroManterMensageria::$NmColEmailFiscal];
		
		$vousuinfo = getVOUsuarioInfoLogado();
		//varDumpAdmin($vousuinfo);
		//$vousuinfo = new voUsuarioInfo();
		$mailusu = $vousuinfo->email;
		$listamail = getStringListaEmailExpandida($emailGestor);
		$isusugestorOUFiscal = existeStr1NaStr2($mailusu, $listamail);
		
		//varDumpAdmin("$mailusu E $listamail");
		if(!$isusugestorOUFiscal){
			$listamail = getStringListaEmailExpandida($emailFiscal);
			$isusugestorOUFiscal = existeStr1NaStr2($mailusu, $listamail);
		}		
	}

	$titulo = $vo::getTituloJSP();
	$titulo = $nmFuncao . $titulo;
	setCabecalho($titulo);
		
	$isUsuExterno = dominioPermissaoUsuario::isFuncaoAcessoListaBrancaVO($vo);
	if($isUsuExterno && !$isusugestorOUFiscal){
		throw new excecaoGenerica("Apenas Gestor ou Fiscal do contrato tem autorização para a função desejada!");
	}
	
	$idCampoCarac = voMensageria::$nmAtrInCaracteristicas;
	$nmCampoCarac = voentidade::getNmAtributoFormParaArray($idCampoCarac);
	
	//varDumpAdmin($isUsuExterno);

?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>


<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValidoUsuExterno() {	
	var campoSEISubstituto = getElementByIdValido("<?=voContratoInfo::$nmAtrSEIContratoSubstituto?>");
	var campoSEIProrrog = getElementByIdValido("<?=voMensageria::$nmAtrSEIProrrogacao?>");
	var campoInProrrog = getElementByIdValido("<?=voContratoInfo::$nmAtrInSeraProrrogado?>");
	var inprorrog = campoInProrrog.value;

	if(!isAtributoValido(inprorrog)){
		exibirMensagem("Indique se o contrato será prorrogado ou não!");
		return false;
	}

	if(inprorrog == "N" && !isAtributoValido(campoSEISubstituto.value)){
		var flag = confirm("Deseja continuar sem indicação do SEI substituto ao presente contrato não prorrogado?");
		if(!flag){
			return false;
		}
	}

	var campoOBS = getElementByIdValido("<?=voMensageria::$nmAtrObs?>");
	//alert(campoOBS.value);
	if(campoOBS.value == "<?=voMensageria::$MSG_ALERTA_INCLUSAO_AUTOMATICA?>."){
		exibirMensagem("Se desejar, acrescente informações relevantes ao campo 'Observação'.");
	}	
	
	return true;
}

function isFormularioValido() {	
	if(<?=getExpressaoBooleanJS($isUsuExterno)?>){
		return isFormularioValidoUsuExterno();
	}
	//so valida se usu externo
	
	var nmCampoCheckCarac = '<?=$nmCampoCarac?>';
	var isCheckEnvioEmail = realizarOperacao(() => isItemCheckBoxSelecionado(nmCampoCheckCarac, <?=dominioCaracteristicasMensageria::$CD_ENVIAR_EMAIL_GESTOR?>));
	
	/*if(!isCheckEnvioEmail){
		var confirma = confirm("Confirma alteração sem envio de email à gestão contratual?");
		if(!confirma){
			return false;
		}			
	}*/

	return true;
}

function formatarForm() {	
	if(<?=getExpressaoBooleanJS($isUsuExterno)?>){
		var campoSEISubstituto = getElementByIdValido("<?=voContratoInfo::$nmAtrSEIContratoSubstituto?>");
		var campoSEIProrrog = getElementByIdValido("<?=voMensageria::$nmAtrSEIProrrogacao?>");
		var campoInProrrog = getElementByIdValido("<?=voContratoInfo::$nmAtrInSeraProrrogado?>");
		var inprorrog = campoInProrrog.value;
		if(inprorrog == "S"){
			tornarCampoObrigatorio(campoSEIProrrog, true);
		}else{
			tornarCampoObrigatorio(campoSEIProrrog, false);
		}
		//alert("aqui");
	}
}

function cancelar() {
	//history.back();	
	location.href="<?=getLinkRetornoConsulta()?>";
}

function confirmar() {
	if(!isFormularioValido())
		return false;

	var campoHabilitado = getElementByIdValido("<?=voMensageria::$nmAtrInHabilitado?>");
	if(campoHabilitado.value == "S"){
		var isContinuarHabil = confirm("Os alertas/e-mails permanecerão HABILITADOS. Desabilite-os no campo informado se assim entender. Deseja prosseguir?");
		if(!isContinuarHabil){
			campoHabilitado.focus();
			return false;
		}
	}

	return confirm("Confirmar Alteracoes?");    
}

function carregaDadosContrato(){    
}

function iniciar(){
	formatarForm();
}

function validarInfoSEI(nmdiv, chave){	
    var link = "<?=getCaminhoServidorFuncoes()?>" + "contrato/campoDadosAssinaturaTermo.php";
    //varDumpAdmin($link);
    realizarOperacao(() => getDadosAJAXPorChaveGenerica(nmdiv, chave, link));	
}


</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar()">
	  
<FORM name="frm_principal" method="post" action="confirmar.php" onSubmit="return confirmar();">
<?=inserirInputDHUltAlteracaoEntidade($voContratoInfo)?>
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
	        include_once(caminho_util. "dominioSimNao.php");
	        $comboSimNao = new select(dominioSimNao::getColecao());
	         
	        $selectExercicio = new selectExercicio();	        
	        $complementoHTML = "";

	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        if(!$isInclusao){
	        	//ALTERACAO
	        	$complementoHTML = " required ";
	        	$readonlyChaves = " readonly ";
	        ?>
			<TR> 
	            <TH class="campoformulario" nowrap width="1%">Alerta:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            echo getDetalhamentoHTML(voMensageria::$nmAtrSq, voMensageria::$nmAtrSq, complementarCharAEsquerda($vo->sq, "0", constantes::$TAMANHO_CODIGOS));

	            $arrayParamCarac = array($nmCampoCarac, $vo->inCaracteristicas, null, 1, false, "", false, " ");
	            $arrayParamCarac[19] = "Características";
	            //$arrayParamCarac[12] = true;
	            echo dominioCaracteristicasMensageria::getHtmlChecksBoxArray($arrayParamCarac);
	            ?>
				</TD>
	        </TR>	        
	        <?php
	        getContratoDet($voContrato, false, true);
	        }else{	        	
	        	//INCLUSAO
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3><?php getCampoDadosContratoSimples(constantes::$CD_CLASS_CAMPO_OBRIGATORIO, "carregaDadosContrato()", false);//getContratoEntradaDeDados($tipoContrato, $anoContrato, $cdContrato, $arrayCssClass, $arrayComplementoHTML, $nmCampoDiv);?></TD>
	        </TR>
	        <?php 
	       }	       
	       ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Tipo:</TH>
	            <TD class="campoformulario" width="1%" nowrap>
	            <?php
	            $comboTipo = new select(dominioTipoMensageria::getColecao());
	            $idMSgTp = voMensageria::$nmAtrTipo;
	            if($isUsuExterno){
	            	echo getInputHidden($idMSgTp, $idMSgTp, $vo->tipo);
	            	echo $comboTipo->getHtmlCombo("","", $vo->tipo, true, "camponaoobrigatorio", false,"disabled");
	            }else{
	            	echo $comboTipo->getHtmlCombo($idMSgTp,$idMSgTp, $vo->tipo, true, "camponaoobrigatorio", false,"required ");
	            }
	            ?></TD>
	            <TH class="campoformulario" nowrap width="1%"><?=getTextoHTMLTagMouseOver("Habilitado", "Indique se deseja habilitar/desabilitar os emails.")?>:</TH>
	            <TD class="campoformulario">
	            <?php
	            echo $comboSimNao->getHtmlCombo(voMensageria::$nmAtrInHabilitado,voMensageria::$nmAtrInHabilitado, $vo->inHabilitado, true, "camponaoobrigatorio", false,
	            		"required");
	            
	            if(!$isInclusao){
	                echo " |" . getTextoHTMLNegrito("Contrato.será.prorrogado?:")
	                . $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInSeraProrrogado,voContratoInfo::$nmAtrInSeraProrrogado,
	                        $voContratoInfo->inSeraProrrogado, true, "camponaoobrigatorio", false, "onChange=\"formatarForm();\"");
	            }
	            
	            ?></TD>	            
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">SEI:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	  
	            $tamcampoSEI = 25;
	            $nmdivprorrog = "div_prorrog";
	            
	            $htmlSEIProrrog = getInputText(
	            		voMensageria::$nmAtrSEIProrrogacao
	            		, voMensageria::$nmAtrSEIProrrogacao, 
	            			voDemandaTramitacao::getNumeroPRTComMascara($vo->SEIProrrogacao, false), null, $tamcampoSEI, null, " onChange=\"validarInfoSEI('$nmdivprorrog', this.value)\"");
	            
	            $htmlSEIProrrog .= getTagDivHTML($nmdivprorrog);	            	
	             
	            $nmdivseisubs = "div_seisubs";
	            $htmlSEISubst = getInputText(voContratoInfo::$nmAtrSEIContratoSubstituto
	            		, voContratoInfo::$nmAtrSEIContratoSubstituto, voDemandaTramitacao::getNumeroPRTComMascara($voContratoInfo->SEIContratoSubstituto, false), null, $tamcampoSEI, null
	             		        , " onChange=\"validarInfoSEI('$nmdivseisubs', this.value)\"");
	            $htmlSEISubst .= getTagDivHTML($nmdivseisubs);
	             
	             //varDumpAdmin($vo);
	            
	             //echo $voContratoInfo->inPrazoProrrogacao;
	            if(in_array($voContratoInfo->inPrazoProrrogacao, array_keys(dominioProrrogacaoContrato::getColecaoPermiteProrrogacaoSQL()))){
	                $htmlSEISubst .= " *" . getTextoHTMLDestacado("Confirmar se o SEI é de contrato substituto ou apenas prorrogação.");
	            }
	            
	            $arrayBidimensionalLinhaXCelula[] = array(getTextoHTMLNegrito("SEI.Prorrogação: "), $htmlSEIProrrog);
	            $arrayBidimensionalLinhaXCelula[] = array(getTextoHTMLTagMouseOver("<b>SEI.Contrato.Substituto:</b>", "Indique o SEI da contratação que eventualmente substituirá o presente contrato (se novo processo licitatório, por ex.).")
	                    ,$htmlSEISubst);
	            echo getHTMLTABLE($arrayBidimensionalLinhaXCelula);	            
	            ?></TD>	            
	        </TR>	        	       
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Frequência:</TH>
	            <TD class="campoformulario" colspan="3">
				<?php				                        
				echo getInputText(voMensageria::$nmAtrNumDiasFrequencia, voMensageria::$nmAtrNumDiasFrequencia, $vo->numDiasFrequencia
				        , constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 3, 3, " onkeyup='validarCampoNumerico(this, event, false);'");
				?>(dias)
				</TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Período:</TH>
	            <TD class="campoformulario" colspan="3">
				<?php
				$dataInicio = getData($vo->dtInicio);
				if($dataInicio == null){
					$dataInicio = getDataHoje();
				}
				echo getInputText(voMensageria::$nmAtrDtInicio, voMensageria::$nmAtrDtInicio, $dataInicio, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, 10, 10, " onkeyup='formatarCampoData(this, event, false);'");
				echo " a " . getInputText(voMensageria::$nmAtrDtFim, voMensageria::$nmAtrDtFim, getData($vo->dtFim), constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 10, 10, " onkeyup='formatarCampoData(this, event, false);'");
				?>
				</TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Observação:</TH>
	            <TD class="campoformulario" colspan="3"><textarea rows="5" cols="80" id="<?=voMensageria::$nmAtrObs?>" name="<?=voMensageria::$nmAtrObs?>" class="camponaoobrigatorio"><?=$vo->obs?></textarea>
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
