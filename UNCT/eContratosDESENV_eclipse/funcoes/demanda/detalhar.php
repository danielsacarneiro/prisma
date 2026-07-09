<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

try{
//inicia os parametros
inicio();

$vo = new voDemanda();
$vo->getVOExplodeChave();
//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";
$dbprocesso = $vo->dbprocesso;

//$vo = $dbprocesso->consultarPorChaveTelaColecaoContrato($vo, $isHistorico);
$arrayVO = $dbprocesso->consultarPorChaveTelaColecaoContratoRegistro($vo, $isHistorico);
$vo = $arrayVO[0];
$registrobanco = $arrayVO[1];

putObjetoSessao($vo->getNmTabela(), $vo);

$nmFuncao = "DETALHAR ";
$titulo = $vo->getTituloJSP();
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

$inConsultaHTML = getInConsultarHTMLString();

?>

<!DOCTYPE html>
<HEAD>
<?=setTituloPagina($vo->getTituloJSP())?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function cancelar() {

	lupa = document.frm_principal.lupa.value;
	//location.href="index.php?consultar=S&lupa="+ lupa;	
	location.href="index.php?consultar=<?=$inConsultaHTML?>&lupa="+ lupa;
}

function encaminhar() {
	<?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite encaminhamento.');return";
    }?>
    
	var chave = "<?=$vo->getValorChaveHTML()?>";
	var arrayChave = chave.split("*");
	var situacao = "'" + arrayChave[3] + "'";
	var strSituacaoFechada = "<?=dominioSituacaoDemanda::getColecaoChavesComoStringSeparador(dominioSituacaoDemanda::getColecaoEncerrada())?>";
	if(strSituacaoFechada.indexOf(situacao) != -1){
		exibirMensagem('Encaminhamento não permitido. Verifique a situação da demanda.');
		return;
	}
	//alert(situacao);
	//location.href="encaminhar.novo.php?funcao=<?=dbDemandaTramitacao::$NM_FUNCAO_ENCAMINHAR?>&chave=" + chave;

	location.href="<?=getLinkManter("encaminhar.novo.php",dbDemandaTramitacao::$NM_FUNCAO_ENCAMINHAR)?>&chave=" + chave;
}

function alterar() {
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?> 
    var chave = "<?=$vo->getValorChaveHTML()?>";
	location.href="manterDemanda.novo.php?funcao=<?=constantes::$CD_FUNCAO_ALTERAR?>&chave=" + chave;
}

function convocarAssinatura(){
	var funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
	var idCampoRB = null;
	var chave = "<?=$vo->getValorChaveHTML()?>";
	var msgConfirmacaoSIMNAO = "<?=voMensageria::$MSG_CONFIRMACAO_SIM_NAO?>";
	var cdSituacaoDemandaAssinatura = <?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ASSINATURA?>;

	var pArray = new Array();
	pArray[0] = funcao;		
	pArray[1] = idCampoRB;
	pArray[2] = chave;
	pArray[3] = msgConfirmacaoSIMNAO;
	pArray[4] = cdSituacaoDemandaAssinatura;
	convocarAssinaturaArray(pArray);
}

function confirmar() {
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="confirmarAlteracaoDemanda.php" onSubmit="return confirmar();">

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
            <?php if($isHistorico){?>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Sq.Hist:</TH>
                <TD class="campoformulario" colspan=3><INPUT type="text" value="<?php echo(complementarCharAEsquerda($vo->sqHist, "0", TAMANHO_CODIGOS));?>"  class="camporeadonlyalinhadodireita" size="5" readonly></TD>
                <INPUT type="hidden" id="<?=voDemanda::$nmAtrSqHist?>" name="<?=voDemanda::$nmAtrSqHist?>" value="<?=$vo->sqHist?>">
            </TR>               
            <?php }                     
            
	        $comboTipo = new select(dominioTipoDemanda::getColecao());
	        $comboSetor = new select(dominioSetor::getColecao());
	        $comboSituacao = new select(dominioSituacaoDemanda::getColecao());
	        $comboPrioridade = new select(dominioPrioridadeDemanda::getColecao());
	        $selectExercicio = new selectExercicio();	         
	        	        	        
	        $complementoHTML = "";	
	        //var_dump($vo);
	        getDemandaDetalhamentoComLupa($registrobanco, false);
	        ?>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Setor Responsável:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php echo $comboSetor->getHtmlCombo("","", $vo->cdSetor, true, "camporeadonly", false, " disabled ");?>
				</TD>
	            <TH class="campoformulario" nowrap width="1%">Prioridade:</TH>
	            <TD class="campoformulario" >
	            <?php 
	            //o setor destino da ultima tramitacao sera o origem da nova
	            echo $comboPrioridade->getHtmlCombo(voDemanda::$nmAtrPrioridade,voDemanda::$nmAtrPrioridade, $vo->prioridade, true, "camporeadonly", false, " disabled ");
	            echo " | " . getTextoHTMLTagMouseOver(getTextoHTMLDestacado("Monitorar?"), "Permite aviso por email.") . ": " . dominioSimNao::getHtmlDetalhamentoRadio("", "", $vo->inMonitorar);
	            if($vo->dtMonitoramento != null){
	            echo " | " . getTextoHTMLTagMouseOver("Dt.Monitoramento", "Data de início do monitoramento.") . ":";
	            ?>
         	            	 <INPUT type="text" 
         	            	       id="<?=voDemandaTramitacao::$nmAtrDtMonitoramento?>" 
         	            	       name="<?=voDemandaTramitacao::$nmAtrDtMonitoramento?>" 
          	            			value="<?php echo(getData($vo->dtMonitoramento));?>"	            	            			 
          	            			class="camporeadonly" 
          	            			size="10" 
          	            			maxlength="10" readonly>
	            <?php 
	            }
	            ?>	            	            			
				</TD>				
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Situação:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php 
	            echo $comboSituacao->getHtmlCombo("","", $vo->situacao, true, "camporeadonly", false, " disabled ");	            
	             ?>
	            </TD>
	            <TH class="campoformulario" nowrap width="1%">Data.Referência:</TH>
	            <TD class="campoformulario" >	            	            	            
	            <INPUT type="text" value="<?=getData($vo->dtReferencia);?>"  class="camporeadonly" size="12" readonly>
            	</TD>
            </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Atores:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $conector = "";	            
	            if(isAtributoValido($vo->cdPessoaRespApoio)){
	            	$idCdUsuarioRespApoio = voDemanda::$nmAtrCdPessoaRespApoio;
	            	$idNomeusuRespApoio = voDemanda::$ID_REQ_NmApoio;
	            	$arrayParamUsuario[0] = $idCdUsuarioRespApoio;
	            	$arrayParamUsuario[1] = $idCdUsuarioRespApoio;
	            	$arrayParamUsuario[2] = $vo->cdPessoaRespApoio;
	            	$arrayParamUsuario[8] = $idNomeusuRespApoio;
	            	$arrayParamUsuario[11] = dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO;
	            	$arrayParamUsuario[12] = true;
	            	$arrayParamUsuario[14] = true;
	            	$arraySetor = getSetorArrayUsuario();
	            	echo "Apoio:&nbsp;" . getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor);
	            	$arrayParamUsuario[14] = false;
	            }
	            if($vo->cdPessoaRespUNCT != null){
	            	$arrayParamUsuario = array(
	            			voDemanda::$nmAtrCdPessoaRespUNCT,
	            			voDemanda::$nmAtrCdPessoaRespUNCT,
	            			$vo->cdPessoaRespUNCT,
	            			true,
	            			true,
	            			constantes::$CD_CLASS_CAMPO_READONLY,
	            			false,
	            			"disabled",
	            	);	            	
	            	echo "Resp.: " . getComboUsuarioResponsavelDemanda($arrayParamUsuario, $arraySetor). "&nbsp;";	            	
	            }
	            //$vo = new voDemanda();
	            if($vo->cdPessoaRespRevisor != null){
	            	$arrayParamUsuario = array(
	            			voDemanda::$nmAtrCdPessoaRespRevisor,
	            			voDemanda::$nmAtrCdPessoaRespRevisor,
	            			$vo->cdPessoaRespRevisor,
	            			true,
	            			true,
	            			constantes::$CD_CLASS_CAMPO_READONLY,
	            			false,
	            			"disabled",
	            	);
	            	$arrayParamUsuario[14] = true;
	            	echo "Revisor.: " . getComboUsuarioResponsavelDemanda($arrayParamUsuario, $arraySetor, voDemanda::$nmAtrCdPessoaRespRevisor). "&nbsp;";
	            }	             
	             if($vo->cdPessoaRespATJA != null){	             	
	             	$assessorResp = $vo->cdPessoaRespATJA==null?constantes::$CD_OPCAO_NENHUM:$vo->cdPessoaRespATJA;
	             	
	             	$arrayATJAResp = array(voDemanda::$nmAtrCdPessoaRespATJA,
	             			voDemanda::$nmAtrCdPessoaRespATJA,
	             			$assessorResp);
	             	$arrayATJAResp[3] = true;
	             	$arrayATJAResp[4] = true;
	             	$arrayATJAResp[5] = "camponaoobrigatorio";
	             	$arrayATJAResp[7] = "disabled";
	             	$htmlatja = getComboPessoaRespATJAArray($arrayATJAResp, true);
	             	echo $conector . dominioSetor::$DS_SETOR_ATJA . ":&nbsp;$htmlatja";
	            }
	             ?>
	            </TD>				
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Fase:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php 
	            echo dominioFaseDemanda::getHtmlChecksBoxDetalhamento("", $vo->fase, 1, false, $vo->tipo);	            
	             ?>
	            <TH class="campoformulario" nowrap width="1%">Docs.CK:</TH>
	            <TD class="campoformulario">
	            <?php 
	            echo dominioDocumentosDemanda::getHtmlChecksBoxDetalhamento("", $vo->inDocumentos, 1);	            
	             ?>
	            </TD>	            
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">SEI(principal):</TH>
	            <TD class="campoformulario" colspan=3>				
	            <INPUT type="hidden" id="<?=voDemanda::$nmAtrProtocolo?>" name="<?=voDemanda::$nmAtrProtocolo?>" value="<?=$vo->prt?>" >
	            <?php
	            $seilink = $vo->prt;
	            //echo getSEIExibicaoPadraoEconti($seilink);	            
	            $arraySEI = array($seilink);
	            $arraySEI[8]=true;
	            echo getSEIExibicaoPadraoEcontiArray($arraySEI);	            
	            ?>
	        </TR>	        
	        
				<?php
				include_once 'biblioteca_htmlDemanda.php';
				$colecaoTramitacao = $vo->dbprocesso->consultarDemandaTramitacao($vo);
				mostrarGridDemanda($colecaoTramitacao, true);
				?>       	    
			<TR>
				<TH class='textoseparadorgrupocampos' halign='left' colspan='4'>
				<DIV class='campoformulario' id='div_tramitacao'>&nbsp;&nbsp;Detalhamento Demanda
				</DIV>
				</TH>
			</TR>       	    
	        <?php 
	            echo "<TR>" . incluirUsuarioDataHoraDetalhamento($vo) .  "</TR>";	        	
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
	                    	<?php 
	                    	echo getBotoesRodape($vo);
	                    	?>
	                        </TR>
		                   	<TR>
			                   	<TD class='botaofuncao'>
									<TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
									<TR>
			                    	<?php 
			                    	if(!$isExclusao && !in_array($vo->situacao, array_keys(dominioSituacaoDemanda::getColecaoEncerrada()))){
			                    		echo "<TD class='botaofuncao'>";
			                    		echo getBotaoValidacaoAcesso("bttConvocacaoAssinatura", "Convocar.Assinatura", "botaofuncaop", false, false,true,false,"onClick='javascript:convocarAssinatura();' accesskey='c'");
			                    		echo "</TD>";
			                    		echo "<TD class='totalizadortabeladadosalinhadocentro'>";
			                    		echo getBotaoIncluirJanelaAuxiliarJS("bttEncaminhar","Encaminhar" , "onClick=\" javascript:encaminhar(); \" ");
			                    		echo "</TD>";			                    		
			                    	}
			                    	?>
									</TR>
									</TABLE>
			                   	</TD> 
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
	tratarExcecaoHTML($ex,$vo);
	throw $ex;
}
?>
