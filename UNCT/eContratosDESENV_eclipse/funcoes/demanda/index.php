<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_vos . "voDemanda.php");
include_once(caminho_filtros . "filtroManterDemanda.php");

try{
//inicia os parametros
inicio();
$isUsuarioAdministrador = isUsuarioAdmin();

$titulo = "CONSULTAR " . voDemanda::getTituloJSP();
setCabecalho($titulo);

$vo = new voDemanda();
$filtro  = new filtroManterDemanda();
$filtro->voPrincipal = $vo;

$nmMetodoExportarPlanilha = "consultarTelaConsultaFiltro";
$arrayObjetosExportarPlanilha = array($vo, $nmMetodoExportarPlanilha);
$filtro->setArrayObjetosExportarPlanilha($arrayObjetosExportarPlanilha);

//$filtro = filtroManter::verificaFiltroSessao($filtro);
filtroManter::verificaFiltroSessaoReferencia($filtro);
	
$nome = $filtro->nome;
$doc = $filtro->doc;
$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro);

$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->$nmMetodoExportarPlanilha($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$inConsultaHTML = getInConsultarHTMLString();
$nmCampoFaseHtml = voDemanda::$nmAtrFase."[]";

$nmCampoInDocsCkHTML = voDemanda::$nmAtrInDocumentos ."[]";

$nmCampoFasePlanilhaHtml = filtroManterDemanda::$NmAtrFasePlanilha ."[]";
$nmCampoInAtributosContratoInfoHTML = filtroManterDemanda::$ID_REQ_InAtributosContratoInfo ."[]";
$nmCampoInCaracteristicasContratoHTML = filtroManterDemanda::$ID_REQ_InCaracteristicasContrato ."[]";
$nmCampoInCaracteristicasDemandaHTML = voDemanda::$nmAtrInCaracteristicas ."[]";
?>

<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

<?=getFuncaoJSDetalhar()?>

function excluir() {
    detalhar(true);
}

function incluir() {
	//location.href="encaminhar.novo.php?funcao=<?=constantes::$CD_FUNCAO_INCLUIR?>";
	location.href="<?=getLinkManter("encaminhar.novo.php", constantes::$CD_FUNCAO_INCLUIR)?>";
}

function alterar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	chave = document.frm_principal.rdb_consulta.value;	
	location.href="manterDemanda.novo.php?funcao=<?=constantes::$CD_FUNCAO_ALTERAR?>&chave=" + chave;

	//location.href="<?=getLinkManter("manterDemanda.novo.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function alertar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	chave = document.frm_principal.rdb_consulta.value;	
	location.href="demandaAlerta.php?consultar=<?=$inConsultaHTML?>&chave=" + chave;	
}

function isSituacaoDemandaValida(chave, pMensagem=null){
	var arrayChave = chave.split("*");
	var situacao = "'" + arrayChave[3] + "'";
	var strSituacaoFechada = "<?=dominioSituacaoDemanda::getColecaoChavesComoStringSeparador(dominioSituacaoDemanda::getColecaoFechada())?>";
	if(strSituacaoFechada.indexOf(situacao) != -1){
		if(isAtributoValido(pMensagem)){
			exibirMensagem(pMensagem);
		}		
		return false;
	}	
	return true;
}

function encaminhar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite encaminhamento.');return";
    }?>
    
	var chave = document.frm_principal.rdb_consulta.value;
	var arrayChave = chave.split("*");
	var situacao = "'" + arrayChave[3] + "'";
	var strSituacaoFechada = "<?=dominioSituacaoDemanda::getColecaoChavesComoStringSeparador(dominioSituacaoDemanda::getColecaoFechada())?>";
	if(strSituacaoFechada.indexOf(situacao) != -1){
		exibirMensagem('Encaminhamento não permitido. Verifique a situação da demanda.');
		return;
	}
	//alert(situacao);
	//location.href="encaminhar.novo.php?funcao=<?=dbDemandaTramitacao::$NM_FUNCAO_ENCAMINHAR?>&chave=" + chave;

	location.href="<?=getLinkManter("encaminhar.novo.php",dbDemandaTramitacao::$NM_FUNCAO_ENCAMINHAR)?>&chave=" + chave;
}

function detalharDemandaGestao(){
	funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }
	chave = document.frm_principal.rdb_consulta.value;
    url = "../demanda_gestao/detalharDemandaGestao.php?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);
}


function convocarAssinatura(){
	var funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";

    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
        return;
	}
	
	var idCampoRB = "rdb_consulta";
	var chave = document.frm_principal.rdb_consulta.value;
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

async function publicar(funcao){
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
        return;
	}	
	var idCampoRB = "rdb_consulta";
	var chave = document.frm_principal.rdb_consulta.value;

	var resultconfirm = false;
	var isadmin = <?=getJSExpressaoBoolean(isUsuarioAdmin())?>;
   	if(!isSituacaoDemandaValida(chave, "Situação da demanda não permite a operação!")){
   		if(isadmin){
   	    	resultconfirm = await meuConfirmPersonalizado("Deseja continuar como ADMIN?");
   	    	if(!resultconfirm){
   	    		return false;	 
   	    	} 		
   		}else{
   			return false;
   	   	}   		
   	}

	var isTCE = funcao == "<?=constantes::$CD_FUNCAO_PUBLICAR_TCE?>";
	var isPNCP = !isTCE;
	var isProdPNCP = <?=getJSExpressaoBoolean(acessoPNCP::isServidorProducao())?>;
	var isProdTCE = <?=getJSExpressaoBoolean(acessoRemessaTCE::isServidorProducao())?>;

	var alertarTreinamento = (isTCE && !isProdTCE) || (!isTCE && !isProdPNCP);
	
	if(alertarTreinamento){  
    	resultconfirm = await meuConfirmPersonalizado("A publicação está direcionada para o servidor de TREINAMENTO. Deseja continuar?");
    	if(!resultconfirm){
    		return false;	 
    	}
	}

	var forcarPublicacao = false;
	var incluirContratacao = false;
	if(isadmin && isPNCP){
		forcarPublicacao = await meuConfirmPersonalizado("Deseja forçar publicação ainda que o termo já tenha sido publicado?");						
	}	

	incluirContratacao = await meuConfirmPersonalizado("Confirma inclusão da contratação acaso ela inexista?");
	if(!incluirContratacao){
		return false;
	}

	resultconfirm = false;
	resultconfirm = await meuConfirmPersonalizado("A confirmação efetivará a publicação do termo no portal '"+funcao+"'. Deseja continuar?");
	if(!resultconfirm){
		return false;	 
	} 

	//return false;
    var url = "publicarSistemasExternos.php?forcarPublicacao="+forcarPublicacao+"&funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);	 
}

async function indicarPublicacao(funcao){
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
        return;
	}	
	var idCampoRB = "rdb_consulta";
	var chave = document.frm_principal.rdb_consulta.value;

	var resultconfirm = false;
	var isadmin = <?=getJSExpressaoBoolean(isUsuarioAdmin())?>;
   	if(!isSituacaoDemandaValida(chave, "Situação da demanda não permite a operação!")){
   		if(isadmin){
   	    	resultconfirm = await meuConfirmPersonalizado("Deseja continuar como ADMIN?");
   	    	if(!resultconfirm){
   	    		return false;	 
   	    	} 		
   		}else{
   			return false;
   	   	}   		
   	}

	resultconfirm = false;
	resultconfirm = await meuConfirmPersonalizado("A confirmação tramitará a demanda com as informações necessárias. Deseja continuar?");
	if(!resultconfirm){
		return false;	 
	} 

	//return false;
    var url = "../<?=getNmPaginaExecutarOperacao()?>?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);	 
}

async function gerarPDFPublicacao(funcao){
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
        return;
	}	
	var idCampoRB = "rdb_consulta";
	var chave = document.frm_principal.rdb_consulta.value;

	var resultconfirm = false;
	var isadmin = <?=getJSExpressaoBoolean(isUsuarioAdmin())?>;
   	if(!isSituacaoDemandaValida(chave, "Situação da demanda não permite a operação!")){
   		if(isadmin){
   	    	resultconfirm = await meuConfirmPersonalizado("Deseja continuar como ADMIN?");
   	    	if(!resultconfirm){
   	    		return false;	 
   	    	} 		
   		}else{
   			return false;
   	   	}   		
   	}

	resultconfirm = false;
	resultconfirm = await meuConfirmPersonalizado("Confirma a geração e o registro do PDF da publicação?");
	if(!resultconfirm){
		return false;	 
	} 

	//return false;
    var url = "../<?=getNmPaginaExecutarOperacao()?>?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);	 
}

function getArrayChave(chave, pseparador="*") {
	var arrayChave = chave.split(pseparador);
	return arrayChave;
}

function getTpContratoChave(chave) {
	var array = getArrayChave(chave);
	var retorno = array[5];
	return retorno;
}

function setFormTermoPrioritario(){
	var campoColuna = getElementByIdValido("<?=filtroManter::$nmAtrCdAtrOrdenacao?>");
	var campoOrdem = getElementByIdValido("<?=filtroManter::$nmAtrCdOrdenacao?>");

	campoColuna.value = "<?=filtroManterDemanda::getColDtInicialVigenciaTermoDemanda()?>";
	campoOrdem.value = "<?=constantes::$CD_ORDEM_CRESCENTE?>";
}

function copiarFiltroResp(chave) {
	var campo = getElementByIdValido("<?=voDemanda::$nmAtrCdPessoaRespUNCT?>");	
	//var arrayChave = chave.split("*");
	campo.value = chave;
}

function copiarFiltroTermo(chave) {
	var campoAno = getElementByIdValido("<?=vocontrato::$nmAtrAnoContrato?>");
	var campoCd = getElementByIdValido("<?=vocontrato::$nmAtrCdContrato?>");
	var campoTipo = getElementByIdValido("<?=vocontrato::$nmAtrTipoContrato?>");
	var campoCdEspecie = getElementByIdValido("<?=vocontrato::$nmAtrCdEspecieContrato?>");
	var campoSqEspecie = getElementByIdValido("<?=vocontrato::$nmAtrSqEspecieContrato?>");
	
	var arrayChave = chave.split("*");
	campoAno.value = arrayChave[1];
	campoCd.value = arrayChave[2];
	campoTipo.value = arrayChave[3];
	//campoCdEspecie.value = arrayChave[1];
	//campoSqEspecie.value = arrayChave[1];
}

//Transfere dados selecionados para a janela principal
function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		var array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "<?=CAMPO_SEPARADOR?>");
		window.opener.transferirDadosDemanda(array);
		window.close();
	}
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

function exportarPlanilha(){
	var campoFiltroRobo = getElementByIdValido('<?=filtroManterDemanda::$ID_REQ_InFiltroExportarPlanilhaRoboApost?>');
	var isplanilharobo = campoFiltroRobo.value == "S";

	var msg = "Exportação de planilha comum!";
	if(isplanilharobo){
		msg = "A exportação da planilha de apostilamento implica em alteração das demandas consultadas!";
	}

	var confirmaPlanilha = confirm(msg + " Deseja continuar?");
	if(!confirmaPlanilha){
		return;
	}
		
	var url = "../exportarPlanilha.php?<?=filtroManter::$ID_REQ_NmFiltroExportarPlanilha . "=" . $filtro->nmFiltro?>";		
	abrirJanelaAuxiliar(url, true, false, false);
}
</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>

<style>

.dadosresponsavel,
.situacaodadosdestacadoverde,
.situacaodadosdestacadoazulclaro,
.situacaodadosdestacadoverdeclaro,
.situacaodadosdestacadoazul,
.situacaodadosdestacadovermelhoclaro,
.situacaodadosdestacadovermelho,
.situacaodadosdestacadomarrom,
.situacaodadosdestacadolaranja,
.situacaodadosdestacadocinza,
.situacaodadosdestacadocinzaclaro {
      background-color: #28a745;
      color: white;
      padding: 1px 5px; /* distancia vertical e distancia horizontal*/
      border-radius: 10px;
      text-align: center; /* Adiciona o alinhamento central ao conteúdo */
    }

.situacaodadosdestacadoverde {
      background-color: #28a745;
 }
 .situacaodadosdestacadoazulclaro {
      background-color: #DEEBF5;
      color: #003399;
 }
 .situacaodadosdestacadoverdeclaro {
      background-color: #00FF00;
      color: black;
 }
 .situacaodadosdestacadoazul {
      background-color: blue;
 }
 .situacaodadosdestacadovermelhoclaro {
    background-color: #FFBFB0;
	color: black;
 }
 .situacaodadosdestacadovermelho {
      background-color: red;
 }
 .situacaodadosdestacadomarrom {
      background-color: brown;
 }
 .situacaodadosdestacadolaranja {
      background-color: orange;
      color: black;
 }
 .situacaodadosdestacadocinza {
    background-color: #B5B5B5;
	color: black;
 }  
  .situacaodadosdestacadocinzaclaro {
    background-color: #cccccc;
	color: black;
 } 
 .dadosresponsavel {
    background-color: B5B5B5;
	color: black;
 }
 .dadosresponsavel:hover,
 .situacaodadosdestacadoverde:hover,
.situacaodadosdestacadoazulclaro:hover,
.situacaodadosdestacadoverdeclaro:hover,
.situacaodadosdestacadoazul:hover,
.situacaodadosdestacadovermelhoclaro:hover,
.situacaodadosdestacadovermelho:hover,
.situacaodadosdestacadomarrom:hover,
.situacaodadosdestacadolaranja:hover,
.situacaodadosdestacadocinza:hover {
    background-color: #cccccc !important;
} 
 </style>
 
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">
<?php
inserirInputsFormConsultar($numTotalRegistros, $isFuncaoListar);    
?>

<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
		<TR>
		<TD class="conteinerfiltro">
        <?=cabecalho?>
		</TD>
		</TR>
<TR>
    <TD class="conteinerfiltro">
    <DIV id="div_filtro" class="div_filtro">
    <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
        <TBODY>
	        <?php	        	
	        include_once(caminho_util. "dominioSimNao.php");
	        $comboSimNao = new select(dominioSimNao::getColecao());
	         
	        	$comboTipo = new select(dominioTipoDemanda::getColecao(false));
	        	$comboSituacao = new select(dominioSituacaoDemanda::getColecaoHTMLConsulta());
	        	$comboSetor = new select(dominioSetor::getColecao());
	        	$comboSetorImplantacaoEconti = new select(dominioSetor::getColecaoImplantacaoEcontiDemanda());
	            $selectExercicio = new selectExercicio(constantes::$ANO_INICIO);	            
			  ?>			            
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Demanda:</TH>
	            <TD class="campoformulario" nowrap width="1%">
	            <?php echo "Ano: " . $selectExercicio->getHtmlCombo(voDemanda::$nmAtrAno,voDemanda::$nmAtrAno, $filtro->vodemanda->ano, true, "camponaoobrigatorio", false, "");?>
			  Número:<INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=voDemanda::$nmAtrCd?>" name="<?=voDemanda::$nmAtrCd?>"  value="<?php echo(complementarCharAEsquerda($filtro->vodemanda->cd, "0", TAMANHO_CODIGOS));?>"  class="camponaoobrigatorio" size="6" maxlength="5">
			  Título:<INPUT type="text" id="<?=voDemanda::$nmAtrTexto?>" name="<?=voDemanda::$nmAtrTexto?>" value="<?=$filtro->vodemanda->texto?>"  class="camponaoobrigatorio" size="15">
			  </TD>			  
	            <TH class="campoformulario" nowrap width="1%">SEI/Protoc.:</TH>
	            <TD class="campoformulario">				
	            <INPUT type="text" onkeyup="formatarCampoPRT(this, event);" id="<?=voDemandaTramitacao::$nmAtrProtocolo?>" name="<?=voDemandaTramitacao::$nmAtrProtocolo?>" value="<?php echo($filtro->vodemanda->prt);?>" class="camponaoobrigatorio" size="25">
	            <?php	            								
				 $comboPrioridade = new select(dominioPrioridadeDemanda::getColecao());
				 echo " |Prioridade:" . $comboPrioridade->getHtmlCombo(voDemanda::$nmAtrPrioridade,voDemanda::$nmAtrPrioridade, $filtro->vodemanda->prioridade, true, "camponaoobrigatorio", false, "");
				 
				 $combomonitorar = $comboSimNao->getHtmlCombo(filtroManterDemanda::$ID_REQ_InMonitorar,
				         filtroManterDemanda::$ID_REQ_InMonitorar,
				         $filtro->inMonitorar, true, "camponaoobrigatorio", false,"");
				 
				 echo " |".getTextoHTMLDestacado("Monitorar", "red", false).": " . $combomonitorar;				 
				  ?>
	            </TD>	            	                        	                        
			</TR>			            
            <TR>
                <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
                <TD class="campoformulario" width="1%">
	                <TABLE class="filtro" cellpadding="0" cellspacing="0">
	                <TR>
        	            <TD class="campoformulario" colspan=3 rowspan=1>
        	            <?php
        	            require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");
        	            require_once (caminho_funcoes . voPA::getNmTabela() . "/biblioteca_htmlPA.php");
        	            require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
        	            
        	            $voContratoFiltro = new vocontrato();
        	            $voContratoFiltro->tipo = $filtro->vocontrato->tipo;
        	            $voContratoFiltro->cdContrato = $filtro->vocontrato->cdContrato;
        	            $voContratoFiltro->anoContrato = $filtro->vocontrato->anoContrato;
        	            $voContratoFiltro->cdEspecie = $filtro->vocontrato->cdEspecie;
        	            $voContratoFiltro->sqEspecie = $filtro->vocontrato->sqEspecie;
        	             
        	            $pArray = array($voContratoFiltro,
        	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
        	            		false,
        	            		true,
        	            		false,
        	            		null,	            		
        	            		null);
        	             
        	            $pArray[12] = filtroManterContratoInfo::$ID_REQ_InFonteRecurso . "[]";
        	            $pArray[13] = $filtro->inFonteRecurso;
        	            //$pArray[15] = true;
        	            //$pArray[14] = true;
        	            getContratoEntradaArrayGenerico($pArray);
        	            
        	            $comboVigencia = new select(dominioTpVigencia::getColecaoSimples());
        				echo "<br>Vigência:" . $comboVigencia->getHtmlOpcao(filtroManterDemanda::$nmAtrTpVigencia,filtroManterDemanda::$nmAtrTpVigencia, $filtro->tpVigencia, false) . "| Vencimento:";				 
        				?>
        				<INPUT type="text" id="<?=filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimento?>" name="<?=filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimento?>"
        				value="<?php echo($filtro->qtdDiasParaVencimento);?>"  class="camponaoobrigatorio" size="3">
        				(dias)
        				<?php 
        				$nmCamposDoc = array(
        						filtroManterDemanda::$nmAtrTpVigencia,
        						filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimento,
        				);
        				echo getBorracha($nmCamposDoc, "");
        				?>
        	            </TD>
	                </TR>
	                </TABLE>
                </TD>
                <TH class="campoformulario" nowrap width="1%" rowspan=2>Tipo:</TH>
                <TD rowspan=2>
	                <TABLE class="filtro" cellpadding="0" cellspacing="0">
	                <TR>
	                	<TD class="campoformulario" width="1%">
		                <?php 
	                	  echo $comboTipo->getHtmlCombo(voDemanda::$nmAtrTipo, voDemanda::$nmAtrTipo."[]", $filtro->vodemanda->tipo, true, "camponaoobrigatorio", false, " multiple ");
	                	  $nmCampoTpDemandaContrato = voDemanda::$nmAtrTpDemandaContrato."[]";
		               	?>
	                	<TD class="campoformulario" width="1%"><b>Situação</b>: </TD>
	                	<TD class="campoformulario" >
						<?php
						$camposituacao = $comboSituacao->getHtmlCombo(voDemanda::$nmAtrSituacao,voDemanda::$nmAtrSituacao."[]", $filtro->vodemanda->situacao, true, "camponaoobrigatorio", false, " multiple ")
						. getCheckboxSelecionaTodos("teste", voDemanda::$nmAtrSituacao);
						echo $camposituacao;
						?>	                	
						</TD>
	                </TR>
	                <TR>
	                	<TD class="campoformulario" colspan=4>
	                	<?php
	                		$arrayTipoDemandaContrato = array($nmCampoTpDemandaContrato, $filtro->vodemanda->tpDemandaContrato
	                				, dominioTipoDemandaContrato::getColecaoConsulta(), 3, true, "", true);	                		
	                		//echo dominioTipoDemandaContrato::getHtmlChecksBox($nmCampoTpDemandaContrato, $filtro->vodemanda->tpDemandaContrato, dominioTipoDemandaContrato::getColecaoConsulta(), 2, true, "", true);
	                		$arrayTipoDemandaContrato[16] = true;
	                		$arrayTipoDemandaContrato[18] = dominioTipoDemandaContrato::getColecaoCores();	                		
	                		echo dominioTipoDemandaContrato::getHtmlChecksBoxArray($arrayTipoDemandaContrato);
	                	?>
	                	</TD>
	                </TR>
	                </TABLE>
                </TD>                                
            </TR>
			<TR>
                <TH class="campoformulario" nowrap>Contratada:&nbsp;&nbsp;</TH>
                <TD class="campoformulario" width="1%" nowrap>
                Nome: <INPUT type="text" id="<?=vopessoa::$nmAtrNome?>" name="<?=vopessoa::$nmAtrNome?>"  value="<?php echo($filtro->nmContratada);?>"  class="camponaoobrigatorio" size="15">                
                CNPJ/CPF: <INPUT type="text" id="<?=vopessoa::$nmAtrDoc?>" name="<?=vopessoa::$nmAtrDoc?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo($filtro->docContratada);?>" class="camponaoobrigatorio" size="20" maxlength="18">
                </TD>
            </TR>
            <TR>
            		<TH class="campoformulario" nowrap width="1%">Atores:</TH>
            		<TD class="campoformulario" colspan=3>
					<?php 
						/*$campoSetorAtual = $comboSetor->getHtmlCombo(
						        voDemandaTramitacao::$nmAtrCdSetorDestino,
						        voDemandaTramitacao::$nmAtrCdSetorDestino, 
						        $filtro->vodemanda->cdSetorDestino, 
						        true, 
						        "camponaoobrigatorio", 
						        false, 
						        "");*/
						
						$arraySetorAtual = array(
						                voDemandaTramitacao::$nmAtrCdSetorDestino,
						                voDemandaTramitacao::$nmAtrCdSetorDestino,
						                $filtro->vodemanda->cdSetorDestino,
						                true
						        );
				        $arraySetorAtual[5] = "camponaoobrigatorio";
				        $arraySetorAtual[6] = false;
				        $arraySetorAtual[11] = true;
				        $arraySetorAtual[12] = $filtro->cdSetorAtualComboExceto;
						
				        $campoSetorAtual = $comboSetor->getHtmlComboArray($arraySetorAtual);						    
						
						$voUsuario = new voUsuarioInfo();
						$filtroUsu = new filtroManterUsuario(false);
						$filtroUsu->cdAtrOrdenacao = voUsuarioInfo::$nmAtrName;
						$dbusuario = new dbUsuarioInfo();
						//$colecaoUsu = $voUsuario->dbprocesso->consultarTelaConsulta($voUsuario, $filtroUsu);
						$colecaoUsu = $dbusuario->consultarTelaConsulta($voUsuario, $filtroUsu);
						
						$comboUsuTramitacao = new select($colecaoUsu, voUsuarioInfo::$nmAtrID, voUsuarioInfo::$nmAtrName);
						
						$arrayParamUsuario = array(
						        voDemanda::$nmAtrCdPessoaRespUNCT,
						        voDemanda::$nmAtrCdPessoaRespUNCT,
						        $filtro->vodemanda->cdPessoaRespUNCT,
						        true,
						        true,
						        "camponaoobrigatorio",
						        false,
						        "",
						        20
						);
						$arrayParamUsuario[13] = true;
						$htmldemanda = getComboUsuarioResponsavelDemanda($arrayParamUsuario) . "&nbsp";
						
						$arrayParamUsuario[0] = voDemanda::$nmAtrCdPessoaRespRevisor;
						$arrayParamUsuario[1] = voDemanda::$nmAtrCdPessoaRespRevisor;
						$arrayParamUsuario[2] = $filtro->vodemanda->cdPessoaRespRevisor;
						$arrayParamUsuario[14] = true;
						$htmlrevisor = getComboUsuarioPorSetor($arrayParamUsuario, null, dominioUsuarioCaracteristicas::$CD_REVISAO_DEMANDA) . "&nbsp";
						$arrayParamUsuario[14] = false;
						
						$arrayATJAResp = array(
						        voDemanda::$nmAtrCdPessoaRespATJA,
						        voDemanda::$nmAtrCdPessoaRespATJA,
						        $filtro->vodemanda->cdPessoaRespATJA,
						        true,
						        true,
						        "camponaoobrigatorio",
						        false,
						        "",
						        20
						);
						
						$htmlatja = getComboPessoaRespATJAArray($arrayATJAResp, true);
						
						$arrayParamUsuarioTram = array(
						        filtroManterDemanda::$NmAtrCdUsuarioTramitacao,
						        filtroManterDemanda::$NmAtrCdUsuarioTramitacao,
						        $filtro->cdUsuarioTramitacao,
						        true,
						        true,
						        "camponaoobrigatorio",
						        false,
						        "",
						        20
						);
						$htmltram = $comboUsuTramitacao->getHtmlComboArray($arrayParamUsuarioTram);
						
						/*$arrayParamUsuario[0] = voDemanda::$nmAtrCdPessoaRespApoio;
						 $arrayParamUsuario[1] = voDemanda::$nmAtrCdPessoaRespApoio;
						 $arrayParamUsuario[2] = $filtro->vodemanda->cdPessoaRespApoio;
						 $htmlapoio = "Apoio:&nbsp;".getComboUsuarioPorSetor($arrayParamUsuario) . "&nbsp";*/
						$arraySetor = getSetorArrayUsuario();
						$idCdUsuarioRespApoio = voDemanda::$nmAtrCdPessoaRespApoio;
						$idNomeusuRespApoio = voDemanda::$ID_REQ_NmApoio;
						$arrayParamUsuario[0] = $idCdUsuarioRespApoio;
						$arrayParamUsuario[1] = $idCdUsuarioRespApoio;
						$arrayParamUsuario[2] = $filtro->vodemanda->cdPessoaRespApoio;
						$arrayParamUsuario[8] = $idNomeusuRespApoio;
						//$arrayParamUsuario[9] = "setDadosResponsavelAConsultar('".voDemanda::$nmAtrCdPessoaRespApoio."','$idcampoSeletorResp');";
						$arrayParamUsuario[11] = dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO;
						$arrayParamUsuario[14] = true;
						$htmlapoio = getComponenteHTMLUsuarioPorSetor($arrayParamUsuario, $arraySetor);
						$arrayParamUsuario[14] = false;
																
						/*$arrayAtores[] = array("<font color=red><b>Setor.Atual</b>:</font>", $campoSetorAtual);
						$arrayAtores[] = array("Demanda:", $htmldemanda);
						$arrayAtores[] = array("Apoio:", $htmlapoio);						
						echo getHTMLTABLE($arrayAtores);*/						
						echo " |Demanda:" . $htmldemanda . " |Apoio:" . $htmlapoio . " |<font color=red><b>Setor.Atual</b>:</font> $campoSetorAtual";
						?>	                	
                </TD>
			</TR>
	        <TR>
	            <TD class="headertabeladados" colspan=4>
	            <?php
	            $pArray= array($filtro);
	            echo getTagHTMlAbreLDivFiltroExpansivel($pArray);
	            ?>
	            </TD>
            <TR>            
	            <TH class="campoformulario" nowrap width="1%">Atores(Aux.):</TH>
				<TD class="campoformulario" width="1%" colspan=3>
				<?php				
				$arrayBidimensionalLinhaXCelula = array(array("Tram.:", $htmltram, "Revisor:", $htmlrevisor, "Jurídico:", $htmlatja));
				echo getHTMLTABLE($arrayBidimensionalLinhaXCelula);				
				?>				
				</TD>			
			</TR>         
            <TR>
                <TH class="campoformulario" nowrap width="1%">Setor:</TH>
                <TD class="campoformulario" width="1%" >
                <?php 
                
                $camporesp =  $comboSetor->getHtmlCombo(voDemanda::$nmAtrCdSetor,voDemanda::$nmAtrCdSetor, $filtro->vodemanda->cdSetor, true, "camponaoobrigatorio", false, "");                
                $campoapartirde = $comboSetorImplantacaoEconti->getHtmlCombo(filtroManterDemanda::$NmAtrCdSetorImplementacaoEConti,filtroManterDemanda::$NmAtrCdSetorImplementacaoEConti, $filtro->cdSetorImplementacaoEconti, true, "camponaoobrigatorio", false, "");;                			
                
				$arraySetor[] = array("Originário:", $camporesp);
				$arraySetor[] = array("A partir da implementação em:", $campoapartirde);
				
				echo getHTMLTABLE($arraySetor, 0, "middle", "left", true);
				?>				
				</TD>
				<TD class="campoformulario" width="1%" colspan=2>
				<?php 						
				$combotpdemandaExceto = $comboTipo->getHtmlCombo(filtroManterDemanda::$NmAtrTipoExcludente, filtroManterDemanda::$NmAtrTipoExcludente."[]", $filtro->tipoExcludente
						        , true, "camponaoobrigatorio", false, " multiple size=3");
				$idSituacaoExceto = filtroManterDemanda::$ID_REQ_SituacaoExceto; 
				
				$comboTpContratoExceto = new select(dominioTipoContrato::getColecao());
				$idTpContratoExceto = filtroManterDemanda::$ID_REQ_TipoContratoExcludente;
				$strComboTpContratoExceto = $comboTpContratoExceto->getHtmlCombo($idTpContratoExceto
				        , $idTpContratoExceto."[]"
				        , $filtro->tipoContratoExcludente
				        , true
				        , "camponaoobrigatorio"
				        , false
				        , " multiple size=3");
				
				/*function getHtmlComboArray($array){
				    $idSelect = $array[0];
				    $nmSelect  = $array[1];
				    $opcaoSelecionada  = $array[2];
				    $comOpcaoSelecione  = $array[3];
				    $comOpcaoNenhum = $array[4];
				    $class = $array[5];
				    $isTrazerValuenoOption = $array[6];
				    $TagEJavaScript = $array[7];
				    $tamMaximoDescricao = $array[8];
				    $comCampoHiddenACompararBanco = $array[9];
				    $inMultiplo = $array[10];
				    $temCheckExceto = $array[11];
				    $cdOpcaoSelecionadCheckExceto = $array[12];
				    $comOpcaoTem = getAtributoComoBooleano($array[13]);
				    $colecaoOpcoesDesabilitadas = $array[14];*/
				    
				$idCdEspecieContratoExceto = filtroManterDemanda::$ID_REQ_CdEspecieContratoExcludente;
				$arraEspecieContratoExceto = array($idCdEspecieContratoExceto
				            , $idCdEspecieContratoExceto."[]"
				            , $filtro->cdEspecieContratoExcludente
				            , true
				            , null
				            , "camponaoobrigatorio"
				            , false
				            , " multiple size=3");
				   $arraEspecieContratoExceto[8] = 23;
				
				$comboCdEspecieContratoExceto = new select(dominioEspeciesContrato::getColecao());				
				$strComboCdEspecieContratoExceto = $comboCdEspecieContratoExceto->getHtmlComboArray($arraEspecieContratoExceto);
				
				$combosituacaoExceto = $comboSituacao->getHtmlCombo($idSituacaoExceto
                                , $idSituacaoExceto."[]"
                                , $filtro->situacaoExceto
						        , true
                                , "camponaoobrigatorio"
                                , false
                                , " multiple size=3");
						
				$strcampoPassagem = $comboSetor->getHtmlCombo(filtroManterDemanda::$NmAtrCdSetorPassagem,filtroManterDemanda::$NmAtrCdSetorPassagem."[]", $filtro->cdSetorPassagem
				        , true, "camponaoobrigatorio", false, " multiple size=3 ");
				
                $arraySetor = array();                
                $arraySetor[] = array("Passou.por.Setor: ", "|<b>Tp.Contrato</b>.Exceto: ", "|<b>Espécie.Contrato</b>.Exceto: ", "<b>|Tp.Demanda</b>.Exceto: ", "|<b>Situação</b>.Exceto: ");
                $arraySetor[] = array($strcampoPassagem, $strComboTpContratoExceto, $strComboCdEspecieContratoExceto, $combotpdemandaExceto, $combosituacaoExceto);                            
                echo getHTMLTABLE($arraySetor, 0, "middle", "left", true);                       
				?>				
				</TD>				
            </TR>	            
            <TR>            
	            <TH class="campoformulario" nowrap width="1%">Tp.Compra:</TH>
				<TD class="campoformulario" colspan=3> 
				<?php	
				$idCampoTipo = voSolicCompra::$nmAtrTipo;
				$nmCampoTipo = $idCampoTipo ."[]";				
				$pArraytemp = array(
						$nmCampoTipo,
						$filtro->tpSolicCompra,
						null,
						1,
						true,
						"",
						true,
						"",
						true,
						filtroManterDemanda::$NmAtrInOR_AND_Fase_Compra,
						$filtro->inOR_AND_Fase_compra,
						false,
						true,
				);
				$pArraytemp[16] = true;
				echo dominioTipoSolicCompra::getHtmlChecksBoxArray($pArraytemp);
				?>
				</TD>												
			</TR>
            <TR>
	            <TH class="campoformulario" nowrap width="1%" ROWSPAN=2>Licitação:</TH>
	            <TD class="campoformulario" ROWSPAN=2 width="1%" nowrap>
	            <?php 
	            	//getCampoDadosProcLicitatorioComCPL($filtro->voproclic);
	            	$arrayPL[] = $filtro->voproclic;
	            	$arrayPL[3] = true;
	            	$arrayPL[6] = $arrayPL[7] = true;
	            	$arrayPL[8] = $filtro->inExcetoModalidadePL;
	            	getCampoDadosProcLicitatorioArray($arrayPL);
	            	
	            	$voarp = new voARP();
	            	$voarp->ano = $filtro->voARP->ano;
	            	$voarp->cd = $filtro->voARP->cd;
	            	$voarp->cdOrgaoGestor = $filtro->voARP->cdARPOrgao;
	            	//varDumpAdmin($voarp);
	            	$arrayARP = array($voarp, voARP::$nmAtrCdOrgaoGestor, voARP::$ID_REQ_DsOrgaoGestor, voARP::$nmAtrCd, voARP::$nmAtrAno, $dsorgaoarp);
	            	$arrayARP[9] = true;
	            	$arrayARP[10] = $filtro->inTemARP;
	            	echo "<br>".getTextoHTMLNegrito("ARP").":".getHTMLComponenteARPLupa($arrayARP, false, false, false, true);
	            	
	            ?>
	            </TD>	            
	            <TH class="campoformulario" >Vl.Contrato:</TH>
	            <TD class="campoformulario" >
	            <INPUT type="text" id="<?=filtroManterDemanda::$NmAtrVlGlobalInicial?>" name="<?=filtroManterDemanda::$NmAtrVlGlobalInicial?>"  value="<?php echo($filtro->vlGlobalInicial);?>"
	            							onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" class="camponaoobrigatorioalinhadodireita" size="15" <?=getMsgPlaceHolder("Vl.Global")?>>
	            							a <INPUT type="text" id="<?=filtroManterDemanda::$NmAtrVlGlobalFinal?>" name="<?=filtroManterDemanda::$NmAtrVlGlobalFinal?>"  value="<?php echo($filtro->vlGlobalFinal);?>"
	            							onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" class="camponaoobrigatorioalinhadodireita" size="15" >
	            							|Objeto: 
	            							<?php
	            							$idTextObjeto = vocontrato::$nmAtrObjetoContrato;
	            							//$filtro = new filtroManterDemanda();
	            							echo getInputText($idTextObjeto, $idTextObjeto, $filtro->vocontrato->objeto, null, 20);?>
	            </TD>        	            
			</TR>
			<TR>
				<?php
				require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioAutorizacao.php");
				//$combo = new select(dominioAutorizacao::getColecao());				
				$nmCheckAutorizacaoArray = vocontrato::$nmAtrCdAutorizacaoContrato . "[]";
				$colecaoAutorizacao = $filtro->vocontrato->cdAutorizacao;
								
				require_once (caminho_util . "/selectOR_AND.php");
				$comboOuE = new selectOR_AND();
				?>
	            <TH class="campoformulario" nowrap>Autorização:</TH>
	            <TD class="campoformulario">
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_SAD?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_SAD?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_SAD, $colecaoAutorizacao)?> >SAD
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_PGE?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_PGE?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_PGE, $colecaoAutorizacao)?>>PGE
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_GOV?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_GOV?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_GOV, $colecaoAutorizacao)?>>GOV
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_NENHUM?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_NENHUM?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_NENHUM, $colecaoAutorizacao)?>>Nenhum
	            <?php echo $comboOuE->getHtmlSelect(filtroManterDemanda::$NmAtrInOR_AND,filtroManterDemanda::$NmAtrInOR_AND, $filtro->InOR_AND, false, "camponaoobrigatorio", false);?>					            	            
	        </TR>
			<TR>
	            <TH class="campoformulario" width="1%" nowrap>Geral:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <?php
	            
	            $comboTpReajuste = new select(dominioClassificacaoReajuste::getColecao());
	            echo "Reajuste: " . $comboTpReajuste->getHtmlCombo(
	                    voContratoInfo::$nmAtrInMaoDeObra
	                    ,voContratoInfo::$nmAtrInMaoDeObra
	                    , $filtro->inMaoDeObra
	                    , true
	                    , null
	                    ,false
	                    ,""
	                    , true);	            
	           
	            
	            require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioClassificacaoContrato.php");
	            $comboClassificacao = new select(dominioClassificacaoContrato::getColecao());
	            
	            echo " |Classificação: " . $comboClassificacao->getHtmlCombo(voContratoInfo::$nmAtrCdClassificacao,voContratoInfo::$nmAtrCdClassificacao, $filtro->cdClassificacaoContrato, true, "camponaoobrigatorio", false, "");
	            
	            $comboProrrogacaoContrato = new select(dominioProrrogacaoContrato::getColecao());
	            $arrayTemp = array(
	            		voContratoInfo::$nmAtrInPrazoProrrogacao,
	            		voContratoInfo::$nmAtrInPrazoProrrogacao,
	            		$filtro->inPrazoProrrogacao,
	            		true,
	            		true,
	            		"camponaoobrigatorio",
	            		false,
	            		"",
	            		38
	            );	             
	            echo "| Prorrog.: " . $comboProrrogacaoContrato->getHtmlComboArray($arrayTemp);	            
	            /*echo "| NLC (14.133/21)? :" . $comboSimNao->getHtmlCombo(
	            		filtroConsultarContratoConsolidacao::$ID_REQ_InNLC,
	            		filtroConsultarContratoConsolidacao::$ID_REQ_InNLC,
	            		$filtro->inNLC, true, "camponaoobrigatorio", false,
	            		"");*/
	            
	            echo "| Regramento: " . (new select(dominioLeiRegramentoPL::getColecao()))->getHtmlCombo(voContratoInfo::$nmAtrCdRegramentoPL,voContratoInfo::$nmAtrCdRegramentoPL
	            		        , $filtro->cdRegramentoPL, true, "camponaoobrigatorio", false);
	            		
	            
	            		$nmCampoPendenciasHTML = voContratoInfo::$nmAtrInPendencias . "[]";
	            		$pArrayPendencias = array(
	            		        $nmCampoPendenciasHTML,
	            		        $filtro->inPendenciasInfo,
	            		        dominioAutorizacao::getColecaoPendencias(),
	            		        1,
	            		        true,
	            		        "",
	            		        true,
	            		        ""
	            		);
	            		$pArrayPendencias[16] = true;
	            		$pArrayPendencias[19] = "Pendências";
	            		echo dominioAutorizacao::getHtmlChecksBoxArray($pArrayPendencias);
	            		
	            ?>
	            </TD>
			</TR>
			<TR>
	            <TH class="campoformulario" width="1%" nowrap>Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $pArrayTemporario = array(
	                    $nmCampoInCaracteristicasDemandaHTML,
	                    $filtro->inCaracteristicasDemanda,
	                    null,
	                    1,
	                    true,
	                    "",
	                    true,
	                    "",
	                    false,
	                    filtroManterDemanda::$NmAtrInOR_AND_Fase,
	                    $filtro->inOR_AND_Fase,
	                    false,
	                    true,
	            );
	            $pArrayTemporario[16] = true;
	            echo dominioCaracteristicasDemanda::getHtmlChecksBoxArray($pArrayTemporario);
	            
	            $pArrayFasePlanilha = array(
	            		$nmCampoFasePlanilhaHtml,
	            		$filtro->fasePlanilha,
	            		dominioFaseDemanda::getColecaoFaseContrato(),
	            		1,
	            		true,
	            		"",
	            		true,
	            		"",
	            		false,
	            		filtroManterDemanda::$NmAtrInOR_AND_Fase,
	            		$filtro->inOR_AND_Fase,
	            		false,
	            		true,
	            		true
	            );
	            echo dominioFaseDemanda::getHtmlChecksBoxArray($pArrayFasePlanilha);
	            
	            $pArrayAtributosContratoInfo = array(
	            		$nmCampoInAtributosContratoInfoHTML,
	            		$filtro->inAtributosContratoInfo,
	            		dominioCaracteristicasContratoInfo::getColecaoAtributosContratoInfo(),
	            		1,
	            		true,
	            		"",
	            		true,
	            		"",
	            		false,
	            		filtroManterDemanda::$NmAtrInOR_AND_Fase,
	            		$filtro->inOR_AND_Fase,
	            		false,
	            		true,
	            		true
	            );
	            echo dominioFaseDemanda::getHtmlChecksBoxArray($pArrayAtributosContratoInfo);
	             ?>
	            </TD>
	        </TR>	        
            <TR>            
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
				<TD class="campoformulario" colspan=3> 
				<?php			
				$pArrayCaracContrato = array(
						$nmCampoInCaracteristicasContratoHTML,
						$filtro->inCaracteristicasContrato,
						dominioTipoDemandaContrato::getColecaoCaracteristicasContrato(),
						1,
						true,
						"",
						true,
						"",
						false,
						filtroManterDemanda::$NmAtrInOR_AND_Fase,
						$filtro->inOR_AND_Fase,
						false,
						true,
				);
				$pArrayCaracContrato[16] = true;
				echo dominioTipoDemandaContrato::getHtmlChecksBoxArray($pArrayCaracContrato);
				?>
				</TD>												
			</TR>	        
            <TR>            
	            <TH class="campoformulario" nowrap width="1%">Fase.Contrato:</TH>
				<TD class="campoformulario" colspan=3> 
				<?php				
				$pArrayFase = array(
						$nmCampoFaseHtml,
						$filtro->vodemanda->fase,
						null,
						1,
						true,
						"",
						true,
						"",
						true,
						filtroManterDemanda::$NmAtrInOR_AND_Fase,
						$filtro->inOR_AND_Fase,
						false,
						true,
				);
				$pArrayFase[16] = true;
				echo dominioFaseDemanda::getHtmlChecksBoxArray($pArrayFase);
				
				$pArrayDocsCheck = array(
				        $nmCampoInDocsCkHTML,
				        $filtro->vodemanda->inDocumentos,
				        null,
				        1,
				        true,
				        "",
				        true,
				        ""
				);
				$pArrayDocsCheck[12] = true;
				$pArrayDocsCheck[16] = true;
				echo dominioDocumentosDemanda::getHtmlChecksBoxArray($pArrayDocsCheck);				
				?>
				</TD>												
			</TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">PAAP:</TH>
	            <TD class="campoformulario" nowrap>
	            <?php getCampoDadosPAAP($filtro->voPA);
	            echo " Tem?: " . $comboSimNao->getHtmlCombo(filtroManterDemanda::$NmAtrInComPAAPInstaurado,
	            								filtroManterDemanda::$NmAtrInComPAAPInstaurado, 
	            								$filtro->inComPAAPInstaurado, true, "camponaoobrigatorio", false,"");
	            ?>
	            </TD>	        
			  	<TH class="campoformulario" nowrap width="1%">Datas:</TH>
                <TD class="campoformulario" >Referência:
                	            	<INPUT type="text" 
	            	       id="<?=filtroManterDemanda::$NmAtrDtReferenciaInicial?>" 
	            	       name="<?=filtroManterDemanda::$NmAtrDtReferenciaInicial?>" 
	            			value="<?php echo($filtro->dtReferenciaInicial);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"> a 
	            	<INPUT type="text" 
	            	       id="<?=filtroManterDemanda::$NmAtrDtReferenciaFinal?>" 
	            	       name="<?=filtroManterDemanda::$NmAtrDtReferenciaFinal?>" 
	            			value="<?php echo($filtro->dtReferenciaFinal);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10">
                | Últ.Mov.:
	            	<INPUT type="text" 
	            	       id="<?=filtroManterDemanda::$NmAtrDtUltimaMovimentacaoInicial?>" 
	            	       name="<?=filtroManterDemanda::$NmAtrDtUltimaMovimentacaoInicial?>" 
	            			value="<?php echo($filtro->dtUltMovimentacaoInicial);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"> a 
	            	<INPUT type="text" 
	            	       id="<?=filtroManterDemanda::$NmAtrDtUltimaMovimentacaoFinal?>" 
	            	       name="<?=filtroManterDemanda::$NmAtrDtUltimaMovimentacaoFinal?>" 
	            			value="<?php echo($filtro->dtUltMovimentacaoFinal);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10">                
                </TD>			  		  
            </TR>
            <TR>
				<TH class="campoformulario" nowrap width="1%">Doc.Anexo:</TH>
				<TD class="campoformulario" colspan=3>				
				Ano: <?php echo $selectExercicio->getHtmlCombo(voDocumento::$nmAtrAno,voDocumento::$nmAtrAno, $filtro->anoDocumento, true, "camponaoobrigatorio", false, "");?>
				Setor: <?php 				
				echo $comboSetor->getHtmlCombo(voDocumento::$nmAtrCdSetor,voDocumento::$nmAtrCdSetor, $filtro->cdSetorDocumento, true, "camponaoobrigatorio", false, "");

				//$comboTpDoc = new select(dominioTpDocumento::getColecaoConsultaMais(array(true,true)));
				//echo "Tipo: ". $comboTpDoc->getHtmlSelect(voDocumento::$nmAtrTp,voDocumento::$nmAtrTp, $filtro->tpDocumento, true, "camponaoobrigatorio", true);
				$comboTpDoc = new select(dominioTpDocumento::getColecao());
				$arraycombotp = array(voDocumento::$nmAtrTp,voDocumento::$nmAtrTp, $filtro->tpDocumento, true, true, null, false);
				$arraycombotp[11] = true;
				$arraycombotp[12] = $filtro->cdDocComboExceto;
				$arraycombotp[13] = true;
				echo "Tipo: ". $comboTpDoc->getHtmlComboArray($arraycombotp);				
				?>
				Número: <INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=voDocumento::$nmAtrSq?>" name="<?=voDocumento::$nmAtrSq?>"  value="<?php echo(complementarCharAEsquerda($filtro->sqDocumento, "0", TAMANHO_CODIGOS));?>"  class="camponaoobrigatorio" size="6" maxlength="5">
				Doc.SEI: <INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" 
					id="<?=voDocumento::$nmAtrCdDocSEI?>" 
					name="<?=voDocumento::$nmAtrCdDocSEI?>"  value="<?php echo(complementarCharAEsquerda($filtro->cdDocSEI, "0", TAMANHO_CODIGOS));?>"  class="camponaoobrigatorio" size="9">
				| Período:
                	     <INPUT type="text" 
	            	       id="<?=filtroManterDemanda::$ID_REQ_DtDocInicial?>" 
	            	       name="<?=filtroManterDemanda::$ID_REQ_DtDocInicial?>" 
	            			value="<?php echo($filtro->dtDocInicial);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"> a 
	            	<INPUT type="text" 
	            	       id="<?=filtroManterDemanda::$ID_REQ_DtDocFinal?>" 
	            	       name="<?=filtroManterDemanda::$ID_REQ_DtDocFinal?>" 
	            			value="<?php echo($filtro->dtDocFinal);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10">
				<?php 
				$nmCamposDoc = array(
						voDocumento::$nmAtrTp,
						voDocumento::$nmAtrAno,
						voDocumento::$nmAtrSq,
						voDocumento::$nmAtrCdSetor,
				);
				echo getBorracha($nmCamposDoc, "");
				?>
			</TR>	            
            <TR>            
	            <TH class="campoformulario" nowrap width="1%">Tempo.Vida.Mínimo:</TH>
				<TD class="campoformulario" colspan=3>
				Última Tramitação: <INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=filtroManterDemanda::$ID_REQ_NuTempoVidaMinimoUltimaTram?>" name="<?=filtroManterDemanda::$ID_REQ_NuTempoVidaMinimoUltimaTram?>"  value="<?php echo(complementarCharAEsquerda($filtro->nuTempoVidaMinimoUltimaTram, "0", TAMANHO_CODIGOS_SAFI));?>"  class="camponaoobrigatorio" size="3" maxlength="3"> 
				(dias)				
				| Total: <INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=filtroManterDemanda::$ID_REQ_NuTempoVidaMinimo?>" name="<?=filtroManterDemanda::$ID_REQ_NuTempoVidaMinimo?>"  value="<?php echo(complementarCharAEsquerda($filtro->nuTempoVidaMinimo, "0", TAMANHO_CODIGOS_SAFI));?>"  class="camponaoobrigatorio" size="3" maxlength="3"> 
				(dias)
				<?php 
				$nmCamposDoc = array(
						filtroManterDemanda::$ID_REQ_NuTempoVidaMinimo,
						filtroManterDemanda::$ID_REQ_NuTempoVidaMinimoUltimaTram,
				);
				echo getBorracha($nmCamposDoc, "");
				
				echo " |<b>Legado</b>: é SEI?: " . $comboSimNao->getHtmlCombo(filtroManterDemanda::$NmAtrInSEI,
				    filtroManterDemanda::$NmAtrInSEI,
				    $filtro->inSEI, true, "camponaoobrigatorio", false,"");				
				?>
				</TD>											
			</TR>
			<?=getTagHTMlFechaDivFiltroExpansivel();?>
            </TD>
	        </TR>
<script>
	    var pArrayFiltroUsuarioDemanda = new Array(
	    		'<?=vodemanda::$nmAtrCdPessoaRespUNCT?>',
	    		'<?=vodemanda::$nmAtrSituacao?>',	    		
	    		'<?=getIdUsuarioLogado()?>',
	    		'<?=dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER?>'	    		
	    		);

	    var pArrayIdCamposFiltroExportarPlanilhaRoboApost = new Array(
	    		'<?=filtroManterDemanda::$ID_REQ_InFiltroExportarPlanilhaRoboApost?>',	    		
	    		'<?=filtroManter::$NM_DIV_FILTRO_EXPANSIVEL;?>',
	    		'<?=voDemandaTramitacao::$nmAtrCdSetorDestino?>',
	    		'<?=voDemanda::$nmAtrSituacao?>',
	    		'<?=vocontrato::$nmAtrCdEspecieContrato?>'
	    		);		    
	    
		<?php
				$arrayCamposCheckBoxHTMLRoboApost[] = getIdPrimariaComponenteHtmlCheckBox($nmCampoTpDemandaContrato, dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE);
				$arrayCamposCheckBoxHTMLRoboApost[] = getIdPrimariaComponenteHtmlCheckBox($nmCampoTpDemandaContrato, constantes::$CD_OPCAO_EXCETO);
				$arrayCamposCheckBoxHTMLRoboApost[] = getIdPrimariaComponenteHtmlCheckBox($nmCampoFasePlanilhaHtml, getIdComponenteHtmlCheckSimNao(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_NAO));				
				echo getColecaoComoVariavelJS($arrayCamposCheckBoxHTMLRoboApost, "arrayCamposCheckBoxApostEmpenho");
								
				//formato eh um array simples de nomecheckbox * idcheckbox
				$arrayNAmeIdCheckBox[] = dominioFaseDemanda::$CD_ASSINADO_SEI;
				$arrayNAmeIdCheckBox[] = dominioFaseDemanda::$CD_ASSINADO_DIGITAL;
				$arrayNAmeIdCheckBox[] = dominioFaseDemanda::$CD_ASSINADO_FISICO;
				$arrayNAmeIdCheckBox[] = constantes::$CD_OPCAO_EXCETO;
				
				$pArrayAtributosHashNameIdCheck[$nmCampoFaseHtml] = $arrayNAmeIdCheckBox; 
				echo montarHashJS($pArrayAtributosHashNameIdCheck, "hashCamposNameIdCheckBoxApost", true, false);				
		?>
		
</script>				
		<?php
				
		$inFiltroPlanilhaRoboApost = $filtro->inFiltroPlanilhaRoboApostilamento;
		$permitirExportarPlanilhaRobo = isUsuarioChefia();		
		echo getInputHidden(filtroManterDemanda::$ID_REQ_InFiltroExportarPlanilhaRoboApost, filtroManterDemanda::$ID_REQ_InFiltroExportarPlanilhaRoboApost, $inFiltroPlanilhaRoboApost);
		//$filtro = new filtroManterDemanda();		
		$valorStringBoolean = dominioSimNao::getString($permitirExportarPlanilhaRobo);
		$valorStringBoolean = "'$valorStringBoolean'";
		//varDumpAdmin($valorStringBoolean);
		//echo " pode? $valorStringBoolean | filtro " . $filtro->inFiltroPlanilhaRoboApostilamento;		
		
		$textolinkfiltroapost = "|<mark>FiltroApost.Robô</mark>";
	    $linkMontaFiltroUsuUNCT = "&nbsp;"
            . getTextoLink($textolinkfiltroapost, "#",
                "onClick=\"setFiltroDemandaRoboApost(pArrayIdCamposFiltroExportarPlanilhaRoboApost, arrayCamposCheckBoxApostEmpenho, hashCamposNameIdCheckBoxApost, $valorStringBoolean)\"");    
			
		$jsSetFiltroDemandaUsuario = "setFiltroDemandaPorUsuario(pArrayFiltroUsuarioDemanda)";
		
		$linkMontaFiltroUsuUNCT .= "&nbsp;"
				. getTextoLink("|<mark>FiltroDemandaPorUsuario</mark>", "#", "onClick='$jsSetFiltroDemandaUsuario;'");
		
		$linkSetFormTermoPrioritario = "&nbsp;"
				. getTextoLink("|<mark>Termo.Prioritário</mark>", "#", "onClick='setFormTermoPrioritario();'");	
        $filtro->jsAlternativoExportarPlanilha = "onClick='exportarPlanilha();'";
				
				$pArrayFiltroConsulta = array(
						$filtro,
						$vo->temTabHistorico,
						true,
						$linkMontaFiltroUsuUNCT . $linkSetFormTermoPrioritario
				);				
				
				//echo getComponenteConsultaFiltro($voContrato->temTabHistorico, $filtro, true, $colecao);
				echo getComponenteConsultaPaginacaoArray($pArrayFiltroConsulta);
			?>     
       </TBODY>
  </TABLE>
		</DIV>
  </TD>
</TR>

<TR>
       <TD class="conteinertabeladados">
        <DIV id="div_tabeladados" class="tabeladados">
         <TABLE id="table_tabeladados" class="tabeladados" cellpadding="0" cellspacing="0">						
             <TBODY>
                <TR>
                  <TH class="headertabeladados" width="1%" rowspan=2>&nbsp;&nbsp;X</TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%" rowspan=2><?=voentidade::$DS_HISTORICO?></TH>
                  	<TH class="headertabeladados" width="1%" rowspan=2><?=voentidade::$DS_OPERACAO?></TH>
                  <?php 
                  }
                  ?>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Ano</TH>
                    <TH class="headertabeladados" width="1%" rowspan=2>Núm.</TH>
                    <TH class="headertabeladados" width="1%" rowspan=2>Orig</TH>
                    <TH class="headertabeladados" width="1%" rowspan=2>Atual</TH>
                    <TH class="headertabeladados" width="1%" rowspan=2>Tipo</TH>
                    <TH class="headertabeladados" width="40%" rowspan=2>Complemento</TH>
                    <TH class="headertabeladados"width="50%"  rowspan=2>Título</TH>                    
                    <TH class="headertabeladados" width="1%" rowspan=2>PRT/SEI</TH>
					<TH class="headertabeladados"width="1%" nowrap rowspan=2>Vigência</TH>
                    <TH class="headertabeladados"width="1%" nowrap rowspan=2>Abertura</TH>
                    <TH class="headertabeladados"width="1%" nowrap rowspan=2>Últ.Movim</TH>
                    <TH class="headertabeladadosalinhadocentro"width="1%" nowrap colspan="2">Prazo</TH>
                    <TH class="headertabeladados" width="10%" rowspan=2>Resp.</TH>
                    <TH class="headertabeladados" width="1%" rowspan=2>Situação</TH>                    
                </TR>
                <TR>
                    <TH class="headertabeladados"width="1%">Últ.</TH>
                    <TH class="headertabeladados" width="1%">Total</TH>                    
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                //require_once ("dominioSituacaoPA.php");
                $dominioSituacao = new dominioSituacaoDemanda();
                $dominioSetor = new dominioSetor();
                //$dominioPrioridade = new dominioPrioridadeDemanda();
                                
                $colspan=16;
                if($isHistorico){
                	$colspan=$colspan+2;
                }
                
                $dominioTipoContrato = new dominioTipoContrato();
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                		$contrato = "";
                        $voAtual = new voDemanda();
                        $voAtual->getDadosBanco($registro);                        
                        
                        $voContratoDadosDemandaAtual = new vocontrato();
                        $voContratoDadosDemandaAtual->getDadosBanco($registro);
                        
                        $voDemandaContrato = new voDemandaContrato();
                        $voDemandaContrato->getDadosBanco($registro);
                        
                        $voDemandaPL = new voDemandaPL();
                        $voDemandaPL->getDadosBanco($registro);
                        
                        $qtContratos = $registro[filtroManterDemanda::$NmColQtdContratos];                        
                                                
                        //$especie = getDsEspecie($voAtual);
                        $cdSituacao = $voAtual->situacao;
                        $situacao = $dominioSituacao->getDescricao($cdSituacao);                        
                        $classColunaSituacao = dominioSituacaoDemanda::getCorColuna($cdSituacao);
                        //$situacao =  getHTMLSpan($situacao, "", dominioSituacaoDemanda::getCorColuna($cdSituacao));
                        
                        $setor = dominioSetor::getDescricaoAtualizada($voAtual->cdSetor);                        
                        
                        $setorDestinoAtual = $colecao[$i][voDemandaTramitacao::$nmAtrCdSetorDestino];
                        //$setorDestinoAtual = $dominioSetor->getDescricao($setorDestinoAtual);
                        $setorDestinoAtual = dominioSetor::getDescricaoAtualizada($setorDestinoAtual);
                        
                        $cdTipoDemanda = $voAtual->tipo;
                        $tipo = dominioTipoDemanda::getDescricaoStatic($cdTipoDemanda);
                        $dsTpDemandaContrato = $voAtual->tpDemandaContrato;
                        //$dsTpDemandaContrato = dominioTipoDemandaContrato::getDescricaoColecaoChave($dsTpDemandaContrato, false, dominioTipoDemandaContrato::getColecaoAntiga());
                        $dsTpDemandaContrato = dominioTipoDemandaContrato::getDescricaoChaveArrayOuComSeparador($dsTpDemandaContrato, null, false, true, false, dominioTipoDemandaContrato::getColecaoImagens());
                        
                        $vocontratodematual = $voDemandaContrato->voContrato;
                        if(isContratoValido($vocontratodematual) && $voAtual->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO){
                        	$tpTempContrato = dominioTipoContrato::getDescricaoStatic($vocontratodematual->tipo, dominioTipoContrato::getColecaoInstrumentos());
                        	$tipo = "$tpTempContrato<br>$dsTpDemandaContrato";
                        }else if($voAtual->tpDemandaContrato != null){
                        	$tipo = "$tipo<br>$dsTpDemandaContrato";
                        }                        
                        //varDumpAdmin($cdTipoDemanda);
                        //varDumpAdmin($tipo);
                        
                        $empresa = $registro[vopessoa::$nmAtrNome];
                        //echooAdmin($empresa);
                        $contratolink = "";
                        if($voDemandaContrato->voContrato->cdContrato != null){
                        	
                        	if($qtContratos > 1){
                        		$contrato = "VÁRIOS";
                        	}else{
                        		$contratocodigo = $voDemandaContrato->voContrato->getCodigoContratoFormatado(true,true, false, false, $voAtual);                        			
                        		$chavecontrato = $voContratoDadosDemandaAtual->getValorChaveHTML();
                        		
                        		$textoDetalhar = $voContratoDadosDemandaAtual->getTextoDadosLinkDetalhar();
                        		if(isAtributoValido($textoDetalhar)){
                        		    $textoDetalhar = " ($textoDetalhar)";
                        		}
                        		$arraylinkcontrato = array("../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato
                        				, "lupa.png"
                        				, null
                        		        , "Detalhar"
                        				, null
                        				, true);
                        		$arraylinkcontrato[8] = array(17,17);                        		
                        		//$linkdetalhar = getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato);
                        		$linkdetalhar = getImagemLinkArray ($arraylinkcontrato);
                        		
                        		$contratolink = getLinkMovimentacoesContrato($registro, true, true);
                        		$contratolink .= $linkdetalhar                         		
                        		. getHTMLSpan($contratocodigo, "onClick=\"copiarFiltroTermo('$chavecontrato');\"", "destaque-borda-arredondada_brancofixo_bold", null,"Clique para filtrar$textoDetalhar");
                        		
	                        	if($empresa != null){
	                        		$contrato .= " $empresa";
	                        	}
                        	}                        	 
                        	//$tipo = $tipo . ":". $contrato;
                        }else if($voDemandaPL->cdProcLic != null){                        	
	                        	$contrato = formatarCodigoAnoComplemento($voDemandaPL->cdProcLic,
	                        			$voDemandaPL->anoProcLic);
	                        	
	                        	if(isAtributoValido($voDemandaPL->cdCPL)){
	                        		$contrato .= "." . dominioComissaoProcLicitatorio::getDescricao($voDemandaPL->cdCPL);
	                        	}
	                        	$contrato .= "." . dominioModalidadeProcLicitatorio::getDescricao($voDemandaPL->cdModProcLic);	                        	
	                        	
	                    }else if($cdTipoDemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_SOLIC_COMPRA){
	                    	$voSolicCompraAtual = new voSolicCompra();
	                    	$voSolicCompraAtual->getDadosBanco($registro);	                    	
	                    	$contrato = $voSolicCompraAtual->getCodigoSolicCompra();	                    	
	                     }
                        	
                        //$prioridade = $dominioPrioridade->getDescricao($voAtual->prioridade);
                        //$prt = voDemanda::getNumeroPRTComMascara($voAtual->prt);
                        $prt = $voAtual->prt;
                                                
                        $dataUltimaMovimentacao = $registro[filtroManterDemanda::$NmColDhUltimaMovimentacao];
                        $tempovida = $registro[filtroManterDemanda::$NmColNuTempoVida];
                        $tempoUltTram = $registro[filtroManterDemanda::$NmColNuTempoUltimaTram];
                        
                        $respUNCT = $registro[filtroManterDemanda::$NM_COL_NOME_RESP_UNCT];
                        $paramresp = $registro[voDemanda::$nmAtrCdPessoaRespUNCT];
                        if(isAtributoValido($paramresp)){
                            $arrayParam = array(null, $respUNCT, 10, true, false, "", 2);
                            $arrayParam[7] = ".";
                            $respUNCT = truncarStringHTMLArray($arrayParam);
                            //$respUNCT = getTextoLink($respUNCT, "#","onClick=\"copiarFiltroResp('$paramresp');\"", false, false, "borda-arredondada_azul", "Seta.filtro");
                            
                            $respUNCT =  getHTMLSpan(mb_strtolower($respUNCT), "onClick=\"copiarFiltroResp('$paramresp');\"", getCorClassDestaqueBordaRedonda("_azul0a4b75"));
                        }
                        
                        $classLinha = dominioSituacaoDemanda::getCorLinha($voAtual, $voContratoDadosDemandaAtual, $registro);
                        //varDumpAdmin($classLinha);
                        
                        $textodemanda = $voAtual->texto;
                        if(isAtributoValido($voContratoDadosDemandaAtual->objeto)){
                        	$textodemanda .= "-" . $voContratoDadosDemandaAtual->objeto;
                        }
                        
                        //artificio usado para tentar identificar a demanda mais proxima do encerramento da vigencia
                        $dtvigenciatermo = getDtVigenciaAExibirConsultaDemanda($registro);
                        $dtvigenciatermohtml = getData($dtvigenciatermo);
                        $dtvigenciatermohtml = getTextoHTMLNegrito($dtvigenciatermohtml);
                              
                        $nmApoio = "";
                        if(isAtributoValido($registro[filtroManterDemanda::$NM_COL_NOME_APOIO])){
                        	$nmApoio = $registro[filtroManterDemanda::$NM_COL_NOME_APOIO];
                        	$nmApoio = "\\n[Apoio:$nmApoio]\\n";
                        }                                                                                              
                        
                        $dtHtmlUltMov = getData($dataUltimaMovimentacao);
                        $msgAlertaSq = getJSTextoHTMLTabelaTagMouseOver("id.:".$voAtual->toString(true) . " $nmApoio".$registro[filtroManterDemanda::$NmColULTIMO_DESPACHO].", em $dtHtmlUltMov.");
                        
                        $nmradio = "rdb_consulta";
                ?>
                <TR class="<?=$classLinha?>" <?=getJSLinhaSelecionarRegistro($voAtual)?>>
                    <TD class="tabeladados" <?=$msgAlertaSq?>>
                    <?php 
                    echo getHTMLRadioButtonConsulta($nmradio, $nmradio, $voAtual);
                    $chavedemanda = $voAtual->getValorChaveHTML();
                    if(isContratoValido($voContratoDadosDemandaAtual)){                    	
                    	$idchavehtlcontratohid = $chavedemanda;
                    	echo "\n" . getInputHidden($idchavehtlcontratohid, $idchavehtlcontratohid, $voContratoDadosDemandaAtual->getChaveHTMLIdHiddenContrato());
                    }
                    ?>					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados"><?php echo complementarCharAEsquerda($voAtual->sqHist, "0", TAMANHO_CODIGOS);?></TD>
                  	<TD class="tabeladados"><?php echo getDataHora($voAtual->dhOperacao);?></TD>
                  <?php 
                  }
                  
                  //$filtro = new filtroManterDemanda();
                  $linkprt = $prt;
                  if(isAtributoValido($prt)){
                  	$linkprt = getSEIExibicaoPadraoEconti($prt);
                  	
                  	/*if(isUsuarioAdmin()){
                  	    $linkprt = getHTMLSpan($linkprt, null, "destaque-borda-arredondada_branco");
                  	} */                 	
                  }
                  
                 /* $textodemanda = truncarStringHTML(strtolower($textodemanda), 100, true);
                  $textodemanda = truncarStringHTML(getStringMinuscula($textodemanda), 100, true);*/    
                              
                  $nmDivObjeto = "div".$chavedemanda;
                  $textodemanda = mb_strtolower($textodemanda);
                  $textodemanda = truncarStringHTMLComDivExpansivel($nmDivObjeto, $textodemanda, 150);
                  ?>                    
                    <TD class="tabeladadosalinhadodireita"><?php echo $voAtual->ano;?></TD>
                    <TD class="tabeladadosdestacadonegrito"><?php echo complementarCharAEsquerda($voAtual->cd, "0", TAMANHO_CODIGOS)?></TD>
					<TD class="tabeladados" nowrap><?php echo $setor?></TD>
					<TD class="tabeladados" nowrap><?php echo $setorDestinoAtual?></TD>
					<TD class="tabeladados"><?php echo $tipo?></TD>
					<TD class="tabeladados" ><?php echo $contratolink . truncarStringHTML($contrato, 60, true)?></TD>
                    <TD class="tabeladados" ><?php echo $textodemanda;?></TD>                    
                    <TD class="tabeladados" nowrap><?php echo $linkprt?></TD>
                    <TD class="tabeladados" nowrap><?php echo $dtvigenciatermohtml;?></TD>
					<TD class="tabeladados" nowrap><?php echo getData($voAtual->dtReferencia);?></TD>
                    <TD class="tabeladados" nowrap><?php echo $dtHtmlUltMov;?></TD>
					<TD class="tabeladadosalinhadodireita" nowrap><?php echo complementarCharAEsquerda($tempoUltTram, "0", 3);?></TD>
					<TD class="tabeladadosalinhadodireita" nowrap><?php echo complementarCharAEsquerda($tempovida, "0", 3);?></TD>
					<TD class="tabeladados" nowrap><?php echo $respUNCT?></TD>                    
                    <TD class="<?=$classColunaSituacao;?>"><?php echo $situacao?></TD>
                </TR>					
                <?php
				}				
                ?>
                <TR>
                    <TD class="tabeladadosalinhadocentro" colspan=<?=$colspan?>><?=$paginacao->criarLinkPaginacaoGET()?></TD>
                </TR>				
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s) na página: <?=$i?></TD>
                </TR>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s): <?=$numTotalRegistros?></TD>
                </TR>				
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
                            $arrayBotoesARemover = array(constantes::$CD_FUNCAO_EXCLUIR);
                            echo getBotoesRodapeComRestricao($arrayBotoesARemover);
                            //echo getBotoesRodape();
                            ?>
                            <TD class='botaofuncao'>
                            <?php 
                            echo getBotaoValidacaoAcesso("bttEncaminhar", "Encaminhar", "botaofuncaop", false, false,true,false,"onClick='javascript:encaminhar();' accesskey='e'");
                            ?>                                                        
                            </TD>                            
                        </TR>
	                   	<TR>
		                   	<TD class='botaofuncao' colspan=5>
								<TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
								<TR>
									<TD class='botaofuncao'>																		
									<?php									
									if($filtro->isHistorico()){
										echo getBotaoReativar($vo);
									}										
									echo getBotaoValidacaoAcesso("bttConvocacaoAssinatura", "Convocar.Assinatura", "botaofuncaop", false, false,true,false,"onClick='javascript:convocarAssinatura();' accesskey='c'");
									?>                                                        
									</TD>
									<?php
									
									echo "<TD class='botaofuncao'>";
									echo getBotaoValidacaoAcesso("bttGerarPDFPublicacaoPNCP", "PDF.Publicação", "btt_novo_cinza", false, false,true,false
									        ,"onClick=\"javascript:gerarPDFPublicacao('".voDemanda::$NM_FUNCAO_GERAR_PDF_PNCP."');\" accesskey='g'");
									echo "</TD>";
									
									if($isUsuarioAdministrador){
									    echo "<TD class='botaofuncao'>";
									    echo getBotaoValidacaoAcesso("bttIndicarPublicacao", "Indicar.Publicação", "botaofuncaop", false, false,true,false
									            ,"onClick=\"javascript:indicarPublicacao('".voDemanda::$NM_FUNCAO_INDICAR_PUBLICACAO."');\" accesskey='p'");
									    echo "</TD>";
									    									    
									    echo "<TD class='botaofuncao'>";
									    echo getBotaoValidacaoAcesso("bttPublicarPNCP", "Publicar.PNCP", "btt_novo_cinza", false, false,true,false
									            ,"onClick=\"javascript:publicar('".constantes::$CD_FUNCAO_PUBLICAR_PNCP."');\" accesskey='p'");									    
									    echo "</TD>";
									}
									    echo "<TD class='botaofuncao'>";
									    echo getBotaoValidacaoAcesso("bttPublicarTCE", "Enviar.TCE", "botaofuncaop", false, false,true,false
									            ,"onClick=\"javascript:publicar('".constantes::$CD_FUNCAO_PUBLICAR_TCE."');\" accesskey='t'");
									    echo "</TD>";									    
																		
									?>									
									<TD class='botaofuncao'>
									<?=getBotaoValidacaoAcesso("bttDetalharDemandaGestao", "Gestao.Prazo", "botaofuncaop", false, false,true,false,"onClick='javascript:detalharDemandaGestao();' accesskey='g'");?>                                                        
									</TD>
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
	tratarExcecaoHTML($ex, $vo);
}
?>
