<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once (caminho_funcoes . "demanda/biblioteca_htmlDemanda.php");

//inicia os parametros
inicioComValidacaoUsuario(true);

$vo = new voDemanda();
$vo->getVOExplodeChave();
//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";
$dbprocesso = $vo->dbprocesso;
$vo = $dbprocesso->consultarPorChaveTelaColecaoContrato($vo, $isHistorico);
putObjetoSessao($vo->getNmTabela(), $vo);

$nmFuncao = "ALTERAR ";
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

$nmCampoTpDemandaContratoSimples = voDemanda::$nmAtrTpDemandaContrato;
$nmCampoTpDemandaContrato = $nmCampoTpDemandaContratoSimples."[]";
$nmCampoFaseHtml = voDemanda::$nmAtrFase."[]";

$idCampoInDocumentos = voDemanda::$nmAtrInDocumentos;
$nmCampoInDocumentos = $idCampoInDocumentos."[]";

$nmCampoCaracteristicasHtml = voDemanda::$nmAtrInCaracteristicas ."[]";
$nmDivInformacoesComplementares = voDemanda::$ID_REQ_DIV_REAJUSTE_MONTANTE_A;
$nmCampoTpDemandaReajuste = voDemanda::$nmAtrInTpDemandaReajusteComMontanteA;

$idNomeusuResp = voDemanda::$ID_REQ_NmResponsavel;
$idNomeusuRespRevisor = voDemanda::$ID_REQ_NmRevisor;

$idcampoSeletorResp = voDemanda::$ID_REQ_InConsultaDadosResponsavel;

if($vo != null && $vo->colecaoContrato != null){
	$vocontratodemanda = $vo->colecaoContrato[0];
}

?>

<!DOCTYPE html>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_proclic.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
function formataPrioridade() {
	campoPrioridade = document.frm_principal.<?=voDemandaTramitacao::$nmAtrPrioridade?>;
		//alert(pCampoSituacao.type);
		if(campoPrioridade.value == <?=dominioPrioridadeDemanda::$CD_PRIORI_BAIXA?>){
			var continuar = confirm("Esta prioridade retira o monitoramento da demanda pelo sistema. Deseja continuar?");
			if(!continuar){
				campoPrioridade.value = "<?=$vo->prioridade?>";
			}		
		}		
}	

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {

	campoTipoDemanda = document.frm_principal.<?=voDemandaTramitacao::$nmAtrTipo?>;
	campoPessoaContrato = document.getElementsByName("<?=vopessoa::getID_REQ_ColecaoContrato()?>")[0];
	if(campoTipoDemanda.value == "<?=dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL?>" && campoPessoaContrato != null){
		exibirMensagem("Tipo da Demanda não permite inclusão de contrato");	
		return false;		
	}
	
	//obriga a selecao do tpDemandaContrato
	var temContratoSelecionado = !isCheckBoxConsultaSelecionado('<?=vodemanda::$ID_REQ_InTemContrato?>', true);
	if(temContratoSelecionado && campoTipoDemanda.value == "<?=dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO?>"){
		if(!isCheckBoxConsultaSelecionado('<?=$nmCampoTpDemandaContrato?>', true)){
			exibirMensagem('Demanda de Contrato exige preenchimento das informações complementares.');			
			return false;		
		}
	}
			
	return true;
}


function cancelar() {
	//history.back();
	lupa = document.frm_principal.lupa.value;	
	location.href="index.php?consultar=S&lupa="+ lupa;	
}

function confirmar() {
	if(!isFormularioValido())
		return false;
	
	return confirm("Confirmar Alteracoes?");    
}

function validaFormulario() {
	var pColecaoNmObjetosFormEdital = ['<?=voProcLicitatorio::$nmAtrCd;?>', '<?=voProcLicitatorio::$nmAtrAno;?>', '<?=voProcLicitatorio::$nmAtrCdModalidade;?>'];
	formataFormPorTpDemanda('<?=voDemanda::$nmAtrTipo?>', <?=dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL?>, pColecaoNmObjetosFormEdital);

	var pColecaoNmObjetosFormCompra = ['<?=voSolicCompra::$nmAtrCd;?>', '<?=voSolicCompra::$nmAtrAno;?>'];
	formataFormPorTpDemanda('<?=voDemanda::$nmAtrTipo?>', <?=dominioTipoDemanda::$CD_TIPO_DEMANDA_SOLIC_COMPRA?>, pColecaoNmObjetosFormCompra);
	formataFormTpDemandaContrato();
}

function formataFormTpDemandaContrato(){
	<?php
	$dominioTipoDemanda = new dominioTipoDemanda(dominioTipoDemanda::getColecaoTipoDemandaContratoGenero());
	echo $dominioTipoDemanda->getArrayHTMLChaves("colecaoTpDemandaContrato");	
	?>		

	var nmCampoCheckTpDemandaContrato = '<?=$nmCampoTpDemandaContrato?>';
	var arrayCheckSelecionado = retornarValoresCheckBoxesSelecionadosComoArray(nmCampoCheckTpDemandaContrato);
	//alert(arrayCheckSelecionado);
	var tpReajuste = '<?=dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE?>';
	var isReajusteSelecionado = arrayCheckSelecionado.indexOf(tpReajuste) != -1;
		
	formataFormTpDemandaReajusteContrato("<?=voDemanda::$nmAtrTipo?>", 
			"<?=$nmDivInformacoesComplementares?>", 
			colecaoTpDemandaContrato, 
			"<?=$nmCampoTpDemandaReajuste?>",
			isReajusteSelecionado, 
			false);
	formataFormTpDemanda('<?=voDemanda::$nmAtrTipo?>', nmCampoCheckTpDemandaContrato);
}

function carregaProximoPL(){
	var pNmCampoAno =  "<?=voProcLicitatorio::$nmAtrAno?>";
	var pNmCampoCdModalidade =  "<?=voProcLicitatorio::$nmAtrCdModalidade?>";
	var pNmCampoCd =  "<?=voProcLicitatorio::$nmAtrCd?>";
	var pNmCampoDiv = "<?=voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL?>";
	carregaCdProximoPL(pNmCampoAno, pNmCampoCdModalidade, pNmCampoCd, pNmCampoDiv);
}

function isTpDemandaReajuste(){
	var nmCampoCheckTpDemandaContrato = '<?=$nmCampoTpDemandaContrato?>';
	var arrayCheckSelecionado = retornarValoresCheckBoxesSelecionadosComoArray(nmCampoCheckTpDemandaContrato);
	//alert(arrayCheckSelecionado);
	var tpReajuste = '<?=dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE?>';
	var isReajusteSelecionado = arrayCheckSelecionado.indexOf(tpReajuste) != -1;
	return isReajusteSelecionado
}


function setIndicadorNumeracaoTermo(){	
	var cdEspecieBase = "<?=$vocontratodemanda->cdEspecie?>";
	var isEspecieBaseMater = cdEspecieBase == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?>";
	
	var campoEspecie = getElementByIdValido("<?=vocontrato::$nmAtrCdEspecieContrato?>");
	var cdEspecieAlterada = campoEspecie.value;
	var isEspecieAlteradaApost = cdEspecieAlterada == "<?=dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO?>";

	var isDemandaReajuste = isTpDemandaReajuste();

	var campoInNumeracaoTermo = getElementByIdValido("<?=voDemanda::$ID_REQ_InNumeracaoTermo?>");
	if(isDemandaReajuste && isEspecieBaseMater && isEspecieAlteradaApost && campoInNumeracaoTermo != null){
		campoInNumeracaoTermo.value = "S";
		//exibirMensagem("Numeração de apostilamento.");
	}else{
		campoInNumeracaoTermo.value = "N";
	}
	//alert(isDemandaReajuste);
}

function iniciar(){	
	formataFormTpDemandaContrato();
}

</SCRIPT>

</HEAD>
<?=setTituloPagina($vo->getTituloJSP())?>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="confirmarAlteracaoDemanda.php" onSubmit="return confirmar();">

<INPUT type="hidden" id="funcao" name="funcao" value="<?=$funcao?>">
<?php 
echo getInputHidden(voDemanda::$nmAtrInLegado, voDemanda::$nmAtrInLegado, "N");
echo getInputHidden(voDemanda::$ID_REQ_InNumeracaoTermo, voDemanda::$ID_REQ_InNumeracaoTermo, "N");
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
            
	        $comboTipo = new select(dominioTipoDemanda::getColecaoTipoDemanda());
	        $comboSetor = new select(dominioSetor::getColecao());
	        $comboSituacao = new select(dominioSituacaoDemanda::getColecao());
	        $comboPrioridade = new select(dominioPrioridadeDemanda::getColecao());
	        $selectExercicio = new selectExercicio();	         
	        	        	        
	        $complementoHTML = "";
	        
	        getDemandaDetalhamentoComLupa($vo, false, false, null, true);
	        //function getDemandaDetalhamentoComLupa($voDemanda, $temLupaDet, $exibeTipoDemanda = true, $colspan=null, $comProcLici = true){
	        ?>	        	        
	        <TR>
            <TH class="campoformulario" nowrap width="1%">Tipo:</TH>	        
	        <TD class="campoformulario" colspan=3>
				<TABLE id="table_tipo" class="filtro" cellpadding="0" cellspacing="0">
					<TBODY>
					<TR>
		            <TD class="campoformulario">					
	            <?php 
	            echo "Tipo: " . $comboTipo->getHtmlCombo(voDemanda::$nmAtrTipo, voDemanda::$nmAtrTipo, $vo->tipo, true, "campoobrigatorio", false, " required onChange='validaFormulario();'");
	            echo getTpDemandaContrato($nmCampoTpDemandaContrato, $nmCampoTpDemandaReajuste, $nmDivInformacoesComplementares, $vo->tpDemandaContrato, $vo->inTpDemandaReajusteComMontanteA);	            
	            ?>
	            </TD>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" nowrap>
	            <?php
	            echo dominioCaracteristicasDemanda::getHtmlChecksBox($nmCampoCaracteristicasHtml , $vo->inCaracteristicas, null, 1, false, "");
	          	?>	 
	          	 </TD>
		          	</TR>
		          	</TBODY>
		         </TABLE>
		    </TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Setor Responsável:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php echo $comboSetor->getHtmlCombo("","", $vo->cdSetor, true, "camporeadonly", false, " disabled ");?>
				</TD>
	            <TH class="campoformulario" nowrap width="1%">Prioridade:</TH>
	            <TD class="campoformulario" >
	            <?php 
	            //o setor destino da ultima tramitacao sera o origem da nova
	            echo $comboPrioridade->getHtmlCombo(voDemanda::$nmAtrPrioridade,voDemanda::$nmAtrPrioridade, $vo->prioridade, true, "campoobrigatorio", false, " onChange='formataPrioridade();' required ");
	            include_once(caminho_util. "dominioSimNao.php");
	            $comboSimNao = new select(dominioSimNao::getColecao());
	            echo " | " . getTextoHTMLTagMouseOver(getTextoHTMLDestacado("Monitorar?"), voDemanda::$MSG_IN_MONITORAR) . ": ";
	            echo $comboSimNao->getHtmlCombo(voDemanda::$nmAtrInMonitorar,voDemanda::$nmAtrInMonitorar, $vo->inMonitorar, true, "camponaoobrigatorio", false, "");
	            echo "|" . getTextoHTMLTagMouseOver("Dt.Monitoramento", "Data de início do monitoramento: apenas para demandas não urgentes!");
	            ?>
	            : 
	            	 <INPUT type="text" 
	            	       id="<?=voDemandaTramitacao::$nmAtrDtMonitoramento?>" 
	            	       name="<?=voDemandaTramitacao::$nmAtrDtMonitoramento?>" 
	            			value="<?php echo(getData($vo->dtMonitoramento));?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10">
				</TD>				
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Título:</TH>
	            <TD class="campoformulario" colspan=3>				
	            <INPUT type="text" id="<?=voDemanda::$nmAtrTexto?>" name="<?=voDemanda::$nmAtrTexto?>" value="<?=getVarComoStringHTML($vo->texto)?>"  class="campoobrigatorio" size="80" required>
	        </TR>
	        <?php	        
	        require_once (caminho_funcoes . voSolicCompra::getNmTabela() . "/biblioteca_htmlSolicCompra.php");
	        require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">
	            <?php 
	            echo voSolicCompra::getNomeObjetoJSP();
	            echo getTextoHTMLTagMouseOver("", "Numeração exclusiva do " . constantes::$nomeSistema);	             
	            ?>:
	            </TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            //$vo = new voDemanda();
	            getCampoDadosSolicCompra($vo->voSolicCompra);
	            ?>
	            </TD>
	        </TR>
	        <?php	        
	        
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Proc.Licitatório:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            //getCampoDadosProcLicitatorio($vo->voProcLicitatorio);	            
	            $jsPL = " onChange='carregaProximoPL();' ";
	            $arrayParamPL = array($vo->voProcLicitatorio, null, $jsPL, true, voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL);
	            getCampoDadosProcLicitatorioArray($arrayParamPL);	            
	            ?>
	            </TD>
	        </TR>	        
	        <?php
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");	        
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" nowrap colspan=3>
	            <?php	            
	            //getContratoEntradaDeDadosVOSimples($vo->colecaoContrato[0], constantes::$CD_CLASS_CAMPO_OBRIGATORIO, true, true, true, true);
	            $arraycontrato = array($vocontratodemanda, constantes::$CD_CLASS_CAMPO_OBRIGATORIO, true, true, true, true);
	            $arraycontrato[6] = "setIndicadorNumeracaoTermo();";
	            getContratoEntradaArray($arraycontrato);	            
	            ?>
	            <SCRIPT language="JavaScript" type="text/javascript">
	            	 //segue com o numero 1 ao fim do id porque o contrato eh definido por indices
	            	 //para entender, basta olhar o metodo acima getCampoDadosContratoMultiplos
	            	colecaoIDCamposRequired = ["<?=vocontrato::$nmAtrTipoContrato?>",
		            	"<?=vocontrato::$nmAtrCdContrato?>",
		            	"<?=vocontrato::$nmAtrAnoContrato?>",
		            	"<?=vocontrato::$nmAtrCdEspecieContrato?>",
		            	"<?=vocontrato::$nmAtrSqEspecieContrato?>",
		            	];
	            </SCRIPT>
	            <INPUT type="checkbox" id="<?=vodemanda::$ID_REQ_InTemContrato?>" name="<?=vodemanda::$ID_REQ_InTemContrato?>" onClick="validaFormRequiredCheckBox(this, colecaoIDCamposRequired);"> *Não tem contrato.	            
				</TD>
			</TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Situação:</TH>
	            <TD class="campoformulario" width="1%">
	            <?php 
	            echo $comboSituacao->getHtmlCombo(voDemanda::$nmAtrSituacao,voDemanda::$nmAtrSituacao, $vo->situacao, true, "campoobrigatorio", false, " required ");
	            ?>
				</TD>
	            <TH class="campoformulario" width="1%">Data.Demanda:</TH>
	            <TD class="campoformulario">	            	            	            
	            <INPUT type="text" value="<?=getData($vo->dtReferencia);?>"  class="camporeadonly" size="12" readonly>
            	</TD>				
	        </TR>
	        <?php
	            if(dominioFaseDemanda::isTpDemandaComFase($vo->tipo)){
            ?>	        
			<TR>
	            <TH class="campoformulario" width="1%">Fase:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            //manterdemanda nao terah validacao das fases para permitir os casos excepcionais (por ex, um termo assinado por certificado e impresso ao mesmo tempo)
	            $jsMudarSituacao = "formatarSituacaoDemanda('".voDemanda::$nmAtrSituacao."','".dominioFaseDemanda::$CD_REVISAO_UNCT."', this);";
	            //$vo = new voDemanda();
	            $arrayFaseCheck = array($nmCampoFaseHtml, $vo->fase, $vo->tipo, 1, true, "$jsMudarSituacao", false, " required ");
	            //$desativarExcludentes = TRUE porque as excludentes estavam desabilitando as informacoes complementares do contrato
	            //posto que tem o mesmo codigo...precisa ajustar isso pra nao ter conflito se quiser manter o JS funcionando
	            echo dominioFaseDemanda::getHtmlChecksBoxArray($arrayFaseCheck, true);
	          	?>
				</TD>				
	        </TR>
	       	<TR>
	            <TH class="campoformulario" width="1%">Documentos.CK:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	
	            $arrayDocsCheck = array($nmCampoInDocumentos, $vo->inDocumentos);	
	            $arrayDocsCheck[4] = true;
	            $arrayDocsCheck[6] = true;
	            $arrayDocsCheck[12] = true;
	            echo dominioDocumentosDemanda::getHtmlChecksBoxArray($arrayDocsCheck);	            
	            //serve para comparar, ao enviar ao banco, se a fase foi alterada no encaminhamento, autorizando a alteracao do vodemanda
	            //echo getInputHidden(voDemandaTramitacao::$nmAtrFaseRegistroBanco, voDemandaTramitacao::$nmAtrFaseRegistroBanco, $vo->fase);
	             ?>
	            </TD>	            
	        </TR>	        
	        <?php
	            }
            ?>	        
			<TR>
				            <TH class="campoformulario" width="1%">Atores:</TH>
				            <TD class="campoformulario" colspan=3>
				            <?php
				            $idCdUsuarioResp = voDemanda::$nmAtrCdPessoaRespUNCT; 
				            $idCdUsuarioRespRevisor = voDemanda::$nmAtrCdPessoaRespRevisor;
				            $arrayParamUsuario = array(
				            		$idCdUsuarioResp,
				            		$idCdUsuarioResp,
				            		$vo->cdPessoaRespUNCT,
				            		true,
				            		false,
				            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
				            		false,
				            		"required",
				            		$idNomeusuResp,
				            		"setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespUNCT."','$idcampoSeletorResp');",
				            		array(true, $idCdUsuarioResp, $idcampoSeletorResp, $idCdUsuarioRespRevisor, $idNomeusuRespRevisor)
				            );

				            $arraySetor = getSetorArrayUsuario();				            				             
				            $htmlresp .= getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor);				            
				            
				            //agora pro revisor				            
				            $arrayParamUsuario[0] = voDemanda::$nmAtrCdPessoaRespRevisor;
				            $arrayParamUsuario[1] = voDemanda::$nmAtrCdPessoaRespRevisor;
				            $arrayParamUsuario[2] = $vo->cdPessoaRespRevisor;
				            $arrayParamUsuario[8] = $idNomeusuRespRevisor;
				            $arrayParamUsuario[9] = "setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespRevisor."','$idcampoSeletorResp');";
				            $arrayParamUsuario[10] = array(false); 
				            $htmlrevisor .= getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor) . "&nbsp";
				            $htmlrevisor .= getInputHidden($idcampoSeletorResp, $idcampoSeletorResp);				             
				            
				            $arrayATJAResp = array(voDemanda::$nmAtrCdPessoaRespATJA,
				            		voDemanda::$nmAtrCdPessoaRespATJA,
				            		$vo->cdPessoaRespATJA);
				            $arrayATJAResp[3] = true;
				            $arrayATJAResp[4] = true;
				            $arrayATJAResp[5] = "camponaoobrigatorio";
				            $arrayATJAResp[7] = "required";
				            $htmlatja .= getComboPessoaRespATJAArray($arrayATJAResp, true);				           
				           				            
								$idCdUsuarioRespApoio = voDemanda::$nmAtrCdPessoaRespApoio;
								$idNomeusuRespApoio = voDemanda::$ID_REQ_NmApoio;
								//agora pro apoio
								$arrayParamUsuario[0] = $idCdUsuarioRespApoio;
								$arrayParamUsuario[1] = $idCdUsuarioRespApoio;
								$arrayParamUsuario[2] = $vo->cdPessoaRespApoio;
								$arrayParamUsuario[8] = $idNomeusuRespApoio;
								$arrayParamUsuario[9] = "setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespApoio."','$idcampoSeletorResp');";
								$arrayParamUsuario[11] = dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO;
								$arrayParamUsuario[14] = true;
								$htmlapoio = getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor);								
				            				            
										$dsTituloResp = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Resp.") .":", "Colaborador responsável por acompanhar a demanda.");
										$dsTituloApoio = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Apoio") .":", "Colaborador responsável pela triagem e instrução.");
										$arrayBidimensionalLinhaXCelula[] = array($dsTituloResp,
												$htmlresp,
												$dsTituloApoio,
												$htmlapoio);
										//$arrayBidimensionalLinhaXCelula[] = array("Apoio (EM BREVE)", $htmlatja);
										$dsTituloRevisor = getTextoHTMLTagMouseOver(getTextoHTMLNegrito("Revisor") .":", "Colaborador responsável pela revisão.");
										$dsTituloATJ = getTextoHTMLTagMouseOver(getTextoHTMLNegrito(dominioSetor::$DS_SETOR_ATJA) .".: ", "Responsável jurídico por acompanhar a demanda.");
										$arrayBidimensionalLinhaXCelula[] = array($dsTituloRevisor,
												$htmlrevisor,
												$dsTituloATJ,
												$htmlatja);
										echo getHTMLTABLE($arrayBidimensionalLinhaXCelula);										
				          	?>
							</TD>
	        </TR>	        
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">PRT/SEI(principal):</TH>
	            <TD class="campoformulario" colspan=3>				
	            <INPUT type="text" onkeyup="formatarCampoPRT(this, event);" id="<?=voDemanda::$nmAtrProtocolo?>" name="<?=voDemanda::$nmAtrProtocolo?>" value="<?=$vo->prt?>"  class="camponaoobrigatorio" size="30" required>
	           	<?php
	           	$pArrayCamposResponsabilidade = array(
	           	        //$nmCampoTpDemandaReajuste,
	           	        voDemanda::$nmAtrCdPessoaRespUNCT,
	           	        voDemanda::$nmAtrCdPessoaRespApoio,
	           	        voDemanda::$nmAtrCdPessoaRespATJA,
	           	        voDemanda::$nmAtrFase,
	           	        voDemandaTramitacao::$nmAtrProtocolo,	            		
	            		);
	           	$arraytemp1 = dominio::getColecaoCdsComoArray(dominioFaseDemanda::getColecao($vo->tipo), $nmCampoFaseHtml);
	           	$pArrayCamposResponsabilidade = array_merge($pArrayCamposResponsabilidade, $arraytemp1);
	           	echo getInputCampoCheckResponsabilidade($pArrayCamposResponsabilidade);	           	
	           	?>				            
				</TD>	            
	        </TR>	        
			<?php 
				include_once 'biblioteca_htmlDemanda.php';
				//varDumpAdmin($vo);				 
				$colecaoTramitacao = $vo->dbprocesso->consultarDemandaTramitacao($vo);
				mostrarGridDemanda($colecaoTramitacao, true);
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