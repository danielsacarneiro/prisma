<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util. "select.php");
include_once(caminho_vos . "dbcontrato.php");

//inicia os parametros
try{
inicio();

$titulo = "CONSULTAR CONTRATOS";
setCabecalho($titulo);

$voContrato = new vocontrato();

$filtro  = new filtroManterContrato();
$filtro->isTrazerApostSeProrrog = false;

$filtro->voPrincipal = $voContrato;
$cdOrdn = $filtro->cdOrdenacao;
if(!isAtributoValido($cdOrdn)){
    $filtro->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE; 
}

$nmMetodoExportarPlanilha = "consultarFiltroManterContrato";
$arrayObjetosExportarPlanilha = array($voContrato, $nmMetodoExportarPlanilha);
$filtro->setArrayObjetosExportarPlanilha($arrayObjetosExportarPlanilha);

$filtro = filtroManter::verificaFiltroSessao($filtro);

$isFuncaoListar = $voContrato->getArrayAtributosFiltroListarVOEntidade($filtro);

$cdContrato = $filtro->cdContrato;
$anoContrato = $filtro->anoContrato;
$tipo = $filtro->tipo;

$especie  = $filtro->especie;
$cdEspecie  = $filtro->cdEspecie;
$nmGestor  = $filtro->gestor;
$nmContratada  = $filtro->contratada;
$docContratada = $filtro->docContratada;
$dsObjeto  = $filtro->objeto;
$dtVigenciaInicial  = $filtro->dtVigenciaInicial;
$dtVigenciaFinal  = $filtro->dtVigenciaFinal;
$dtVigencia  = $filtro->dtVigencia;
$dtInicio1  = $filtro->dtInicio1;
$dtInicio2  = $filtro->dtInicio2;
$dtFim1  = $filtro->dtFim1;
$dtFim2  = $filtro->dtFim2;
$cdHistorico = $filtro->cdHistorico;
$isHistorico = ("S" == $cdHistorico);

$complementoTitulo = "";
if($filtro->cdConsultarArquivo == null){
	$filtro->cdConsultarArquivo = "N";
}else if($filtro->cdConsultarArquivo != "N"){
	$complementoTitulo = "/ARQUIVO";
}

$requiredArquivo = "";


$dbprocesso = new dbcontrato();
//$colecao = $dbprocesso->consultarComPaginacao($voContrato, $filtro, $numTotalRegistros, $pagina, $qtdRegistrosPorPag);
$colecao = $dbprocesso->$nmMetodoExportarPlanilha($filtro);

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;
?>

<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
<?php
$colecaoCaracTermoRemessaTCE = dominioCaracteristicasContrato::getColecaoDemandaContratoInclusaoPNCP();
$nmVariavelJSCaracterTermoRemessaTCE = "variavelJSCaracterTermoRemessaTCE";
echo getColecaoComoVariavelJS($colecaoCaracTermoRemessaTCE, $nmVariavelJSCaracterTermoRemessaTCE);
?>


// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
/*function formataForm() {
	var campoConsultarArquivo = null;
	try{
		campoConsultarArquivo = document.frm_principal.cdConsultarArquivo;
	}catch(ex){
		var isConsultarArquivo = campoConsultarArquivo.value;
	
		if(isConsultarArquivo != "<?=dominioConsultaArquivoContrato::$CD_CONSULTA_COMUM?>"){
			document.frm_principal.<?=filtroManterContrato::$nmAtrAnoArquivo?>.disabled = false;
		}else{
			document.frm_principal.<?=filtroManterContrato::$nmAtrAnoArquivo?>.disabled = true;
		}
		
		//if(isConsultarArquivo == "<?=dominioConsultaArquivoContrato::$CD_CONSULTA_ARQUIVO_CONTRATO_ASSINADO?>"){
		if(isConsultarArquivo != "<?=dominioConsultaArquivoContrato::$CD_CONSULTA_COMUM?>"){	
				//por conta da estrutura de arquivos da _dag$/UNCT, deve-se obrigar o nome da contratada			
			document.frm_principal.<?=vocontrato::$nmAtrContratadaContrato?>.required = true;
		}else{
			document.frm_principal.<?=vocontrato::$nmAtrContratadaContrato?>.required = false;
		}
	
}

function validaFormulario() {

	isConsultarArquivo = document.frm_principal.cdConsultarArquivo.value;
	if(isConsultarArquivo != "<?=dominioConsultaArquivoContrato::$CD_CONSULTA_COMUM?>"){							
		var colecaoNmCamposForm = ["<?=vocontrato::$nmAtrCdContrato?>", "<?=vocontrato::$nmAtrContratadaContrato?>"];
		var colecaoDescricaoCamposForm = ["Número do Contrato", " ou Nome Contratada"];
		if(!isPeloMenosUmCampoFormularioSelecionado(colecaoNmCamposForm, colecaoDescricaoCamposForm, true))
			return false;	
	}

	return true;			
}*/

// Transfere dados selecionados para a janela principal
function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta");
		cdReferenciaLegal = array[0];
		dsReferenciaLegal = array[1];
		dtInicioVigenciaReferenciaLegal = array[2];
		dtFimVigenciaReferenciaLegal = array[3];
		window.opener.transferirDadosReferenciaLegal(cdReferenciaLegal, dsReferenciaLegal, dtInicioVigenciaReferenciaLegal, dtFimVigenciaReferenciaLegal);
		window.close();
	}
}

function detalhar(isExcluir) {
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
    	
	var chave = document.frm_principal.rdb_consulta.value;	
	location.href="detalharContrato.php?funcao=" + funcao + "&chave=" + chave;
}


function reativar(){    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }  

    var confirmacao = confirm("Deseja realmente reativar o termo selecionado?");
    if(!confirmacao){
        return false;
    }  

  	var nmvo = "<?=get_class($voContrato)?>";
	var chave = document.frm_principal.rdb_consulta.value;
    var url = "../reativacao.php?vo="+nmvo+"&chave=" + chave;
	
    abrirJanelaAuxiliar(url, true, false, false);    
}

function movimentacoes(){    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }    
  	
	var chave = document.frm_principal.rdb_consulta.value;
    var url = "movimentacaoContrato.php?chave=" + chave;
	
    abrirJanelaAuxiliar(url, true, false, false);    
}

function excluir() {
    detalhar(true);
}

function incluir() {
	location.href="<?=getLinkManter("manterContrato.php", constantes::$CD_FUNCAO_INCLUIR)?>";	
}

function alterar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("manterContrato.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function confirmar() {
	/*if (!validaFormulario()) {
		return false;
	}*/	
	    
	return true;
}

function estatisticas(){
	funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    if (!isCampoSelectValido(document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>)){
            return;
    }
	var chave = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>.value;
    url = "detalharEstatisticas.php?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    	
    abrirJanelaAuxiliar(url, true, false, false);
}

function limparTpContratoExportarPlanilha(){
	var campoInFiltroLAI = getElementByIdValido("<?=filtroManterContrato::$ID_REQ_IN_FILTRO_LAI?>");
	var msgcomplementar = "";
	if(campoInFiltroLAI != null && campoInFiltroLAI.value == "S"){
		msgcomplementar = "Filtro Portal Transparência selecionado.\n";
	}
	
	var campoTipoContrato = document.getElementById("<?=vocontrato::$nmAtrTipoContrato."[]"?>");
	exibirMensagem(msgcomplementar + "Limpando campo 'tipo' contrato!");

	campoTipoContrato.value = "";	
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina(vocontrato::getTituloJSP().$complementoTitulo)?>
</HEAD>
<BODY class="paginadados" onload="iniciar()">	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S" onSubmit="return confirmar();">

<?php
inserirInputsFormConsultar($numTotalRegistros, $isFuncaoListar);
?>
 
<INPUT type="hidden" id="<?=constantes::$ID_REQ_CD_CONSULTAR?>" name="<?=constantes::$ID_REQ_CD_CONSULTAR?>" value="N">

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
	        include_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        include_once(caminho_util. "dominioSimNao.php");	        
	        include_once (caminho_util . "/selectOR_AND.php");
	        
	        $comboOuE = new selectOR_AND();	        
	        $comboSimNao = new select(dominioSimNao::getColecao());
	        $arrayCssClass = array("camponaoobrigatorio","camponaoobrigatorio", "camponaoobrigatorio");	        
	        
	        ?>
            <TR>
            <TD class="campoformulario" colspan=4>
	            <TABLE class="filtro" cellpadding="0" cellspacing="0">
	        	<TBODY>
	        	<TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:&nbsp;</TH>
	            <TD class="campoformulario" width="1%" nowrap>
	            <?php
	            
	            $voContratoFiltro = new vocontrato();
	            $voContratoFiltro->tipo = $tipo;
	            $voContratoFiltro->cdContrato = $cdContrato;
	            $voContratoFiltro->anoContrato = $anoContrato;
	            $voContratoFiltro->cdEspecie = $filtro->cdEspecie;
	            $voContratoFiltro->sqEspecie = $filtro->sqEspecie;
	            
	            $arrayComplementoHTML = array (
	            		" ",
	            		" ",
	            		" ",
	            		" multiple ",
	            		" ",
	            );
	             
	            $pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
	            $pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
	            $pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
	            $pNmCampoCdEspecieContrato = vocontrato::$nmAtrCdEspecieContrato . "[]";
	            $pNmCampoSqEspecieContrato = vocontrato::$nmAtrSqEspecieContrato;
	            $nmCampoDivPessoaContratada = vopessoa::$nmAtrNome;
	             
	            $arrayNmCamposFormularioContrato[0] = $pNmCampoCdContrato;
	            $arrayNmCamposFormularioContrato[1] = $pNmCampoAnoContrato;
	            $arrayNmCamposFormularioContrato[2] = $pNmCampoTipoContrato;
	            $arrayNmCamposFormularioContrato[3] = $pNmCampoCdEspecieContrato;
	            $arrayNmCamposFormularioContrato[4] = $pNmCampoSqEspecieContrato;
	            $arrayNmCamposFormularioContrato[5] = $nmCampoDivPessoaContratada;
	             
	            $pArray = array($voContratoFiltro,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		false,
	            		true,
	            		false,
	            		null,
	            		$arrayNmCamposFormularioContrato,
	            		$arrayComplementoHTML,
	            		true,
	            );
	            
	            $pArray[12] = filtroManterContratoInfo::$ID_REQ_InFonteRecurso . "[]";
	            $pArray[13] = $filtro->inFonteRecurso;
	            
	            getContratoEntradaArrayGenerico($pArray);
	            ?>
	            </TD>
	            <TD class="campoformulario">
	                <TABLE class="filtro" cellpadding="0" cellspacing="0">
        			<TBODY>
						<TR>
				            <TH class="campoformulario" width="1%" nowrap>TCE:</TH>
				            <TD class="campoformulario">
				            <?php 	            
				            $comboLiconContrato = new select(dominioSituacaoContratoLicon::getColecaoFiltroManterContrato());
				            echo $comboLiconContrato->getHtmlCombo(vocontrato::$nmAtrInLicomContrato,vocontrato::$nmAtrInLicomContrato, $filtro->licon, true, "camponaoobrigatorio", false,"");
				            echo "| Ano Contrato: de" 
							. getInputText(filtroManterContrato::$ID_REQ_AnoInicial, filtroManterContrato::$ID_REQ_AnoInicial, $filtro->anoInicial, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 5) 
				            . " a " 
							. getInputText(filtroManterContrato::$ID_REQ_AnoFinal, filtroManterContrato::$ID_REQ_AnoFinal, $filtro->anoFinal, constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO, 5);
				            
							$selectExercicio = new selectExercicio (2019);
							
							$idCaracteristicas = vocontrato::$nmAtrInCaracteristicas;
							$nmCaracteristicas = $idCaracteristicas."[]";
							
							$jsChamadaFuncaoSetFiltroLicon = "setFiltroContratosLicon(pArrayIdCamposFiltroLicon, ['$nmCaracteristicas', $nmVariavelJSCaracterTermoRemessaTCE])";
							$array = array(
									filtroManterContrato::$ID_REQ_AnoMapaContratosLicon,
									filtroManterContrato::$ID_REQ_AnoMapaContratosLicon,
									$filtro->anoMapaContratosLicon,
									true,
									null,
									constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
									false,
									"onChange=\"$jsChamadaFuncaoSetFiltroLicon\";",
							);
							echo "Ano.Mapa: " . $selectExercicio->getHtmlComboArray($array);
				            ?>
						</TR>
            			<TR>
            				<TH class="campoformulario" nowrap>Datas:&nbsp;&nbsp;</TH>
            				<TD class="campoformulario" colspan=3>
            				            <?php
                                    	echo "<b> |Assinatura</b>: Tem? " . $comboSimNao->getHtmlCombo(filtroManterContrato::$ID_REQ_InAssinado,
                                    			filtroManterContrato::$ID_REQ_InAssinado, 
                                    			$filtro->inAssinado, true, "camponaoobrigatorio", false,"");
                                    	?>
                                      	De <INPUT type="text" 
                                    	       id="<?=filtroManterContrato::$ID_REQ_DtAssinaturaInicial?>" 
                                    	       name="<?=filtroManterContrato::$ID_REQ_DtAssinaturaInicial?>" 
                                    			value="<?php echo($filtro->dtAssinaturaInicial);?>" 
                                    			onkeyup="formatarCampoData(this, event, false);" 
                                    			class="camponaoobrigatorio" 
                                    			size="10" 
                                    			maxlength="10" > a
                                    	<INPUT type="text" 
                                    	       id="<?=filtroManterContrato::$ID_REQ_DtAssinaturaFinal?>" 
                                    	       name="<?=filtroManterContrato::$ID_REQ_DtAssinaturaFinal?>"
                                    			value="<?php echo($filtro->dtAssinaturaFinal);?>" 
                                    			onkeyup="formatarCampoData(this, event, false);" 
                                    			class="camponaoobrigatorio" 
                                    			size="10" 
                                    			maxlength="10" >                        	 
                                    	<?php
                                    	echo "<br> <b>|Publicação</b>: Tem? " . $comboSimNao->getHtmlCombo(filtroManterContrato::$ID_REQ_InPublicado,
                                    			filtroManterContrato::$ID_REQ_InPublicado, 
                                    			$filtro->inPublicado, true, "camponaoobrigatorio", false,"");
                                    	
                                    	$idDtPublicacaoInicial = filtroManterContrato::$ID_REQ_DtPublicacaoInicial;
                                    	$idDtPublicacaoFinal = filtroManterContrato::$ID_REQ_DtPublicacaoFinal;
                                    	echo " De "
                                    			. getInputTextData($idDtPublicacaoInicial, $idDtPublicacaoInicial, $filtro->dtPublicacaoInicial)
                                    			. " a "
                                    			. getInputTextData($idDtPublicacaoFinal, $idDtPublicacaoFinal, $filtro->dtPublicacaoFinal);
                                    					 
                                    	
                                    	$idDtRegistroInicial = filtroManterContrato::$ID_REQ_DtRegistroInicial;
                                    	$idDtRegistroFinal = filtroManterContrato::$ID_REQ_DtRegistroFinal;
                                    	echo "<br> <b>|Registro</b>: de "
            								. getInputTextData($idDtRegistroInicial, $idDtRegistroInicial, $filtro->dtRegistroInicial)
            								. " a "
            								. getInputTextData($idDtRegistroFinal, $idDtRegistroFinal, $filtro->dtRegistroFinal);
                                    	?>
            				</TD>
                     </TR>						        			
        			</TBODY>
        			</TABLE>	            
	            </TD>	            	        	
	        	</TR>
	        	</TBODY>
	        	</TABLE>
            </TD>	            
 	        </TR>
		 <TR>
				<TH class="campoformulario" nowrap>Vigência:&nbsp;</TH>
				<TD class="campoformulario" colspan=3>
                          	Data Inicial: <INPUT type="text" 
                        	       id="<?=filtroManterContrato::$ID_REQ_DtInicio1?>" 
                        	       name="<?=filtroManterContrato::$ID_REQ_DtInicio1?>" 
                        			value="<?php echo($dtInicio1);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a
                        	<INPUT type="text" 
                        	       id="<?=filtroManterContrato::$ID_REQ_DtInicio2?>" 
                        	       name="<?=filtroManterContrato::$ID_REQ_DtInicio2?>" 
                        			value="<?php echo($dtInicio2);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
                        	| Data Final:
                        	<INPUT type="text" 
                        	       id="<?=filtroManterContrato::$ID_REQ_DtFim1?>" 
                        	       name="<?=filtroManterContrato::$ID_REQ_DtFim1?>"
                        			value="<?php echo($dtFim1);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a
                        	<INPUT type="text" 
                        	       id="<?=filtroManterContrato::$ID_REQ_DtFim2?>" 
                        	       name="<?=filtroManterContrato::$ID_REQ_DtFim2?>" 
                        			value="<?php echo($dtFim2);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
                        	| <b>Vl.Global</b>:
							<INPUT type="text" id="<?=filtroManterContrato::$NmAtrVlGlobalInicial?>" name="<?=filtroManterContrato::$NmAtrVlGlobalInicial?>"  value="<?php echo($filtro->vlGlobalInicial);?>"
	            					onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" class="camponaoobrigatorioalinhadodireita" size="15" >
	            				a <INPUT type="text" id="<?=filtroManterContrato::$NmAtrVlGlobalFinal?>" name="<?=filtroManterContrato::$NmAtrVlGlobalFinal?>"  value="<?php echo($filtro->vlGlobalFinal);?>"
	            					onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" class="camponaoobrigatorioalinhadodireita" size="15" >
				</TD>
         </TR>	         	
         <TR>
			<TH class="campoformulario" nowrap>Tp.Vigência:</TH>
			<?php
			include_once(caminho_util."dominioTpVigencia.php");
			$comboVigencia = new select(dominioTpVigencia::getColecao());						
			?>
            <TD class="campoformulario" nowrap colspan=3>
            <?php echo $comboVigencia->getHtmlOpcao($filtro::$nmAtrTpVigencia,$filtro::$nmAtrTpVigencia, $filtro->tpVigencia, false);?>
			| Vigente na Data:
			<INPUT type="text" 
                        	       id="dtVigencia" 
                        	       name="dtVigencia" 
                        			value="<?php echo($dtVigencia);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
                        	| Sq.Max? 
                        	<?php
                        	//$filtro->isTpVigenciaMAxSq = true;
                        	echo $comboSimNao->getHtmlCombo(filtroManterContrato::$nmAtrIsTpVigenciaMAxSq,
                        			filtroManterContrato::$nmAtrIsTpVigenciaMAxSq, 
                        			dominioSimNao::getString($filtro->isTpVigenciaMAxSq), true, "camponaoobrigatorio", false,"");
                        	?>                        			           
            </TD>
	    </TR>
	    <TR>
	    	<TD class="headertabeladados" colspan=4>
	            <?php
	            $pArray= array($filtro);
	            echo getTagHTMlAbreLDivFiltroExpansivel($pArray);
	            ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            $pArrayCaracContrato = array(
	            		$nmCaracteristicas,
	            		$filtro->inCaracteristicas,
	            		dominioTipoDemandaContrato::getColecaoCaracteristicasContrato(false),
	            		1,
	            		true,
	            		"",
	            		true,
	            		"",
	            		false,
	            		filtroManterContrato::$NmAtrInOR_AND_InCaracteristicas,
	            		$filtro->InOR_AND_InCaracteristicas,
	            		false,
	            		true,
	            );
	            $pArrayCaracContrato[16] = true;
	            echo dominioTipoDemandaContrato::getHtmlChecksBoxArray($pArrayCaracContrato);
	            ?>
	            </TD>
	        </TR>	
	        <?php	        
	        require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");	         
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Proc.Licitatório:</TH>
	            <TD class="campoformulario" colspan=3><?php getCampoDadosProcLicitatorio($filtro->voproclic);?>
	            |Extenso: 
	            <INPUT type="text" id="<?=vocontrato::$nmAtrProcessoLicContrato?>" name="<?=vocontrato::$nmAtrProcessoLicContrato?>"  value="<?php echo($filtro->dsproclic);?>"  class="camponaoobrigatorio" size="15" >
	            <?php 
	            	echo "NLC (14.133/21)? :" . $comboSimNao->getHtmlCombo(
				            		filtroManterContratoInfo::$ID_REQ_InNLC,
	            					filtroManterContratoInfo::$ID_REQ_InNLC,
				            		$filtro->inNLC, true, "camponaoobrigatorio", false,
				            	"");
				?>
	            </TD>
	        </TR>
			<TR>
                <TH class="campoformulario" nowrap >Contratada:</TH>
                <TD class="campoformulario" nowrap width="1%">
                Nome: 
                <INPUT type="text" id="<?=vocontrato::$nmAtrContratadaContrato?>" name="<?=vocontrato::$nmAtrContratadaContrato?>"  value="<?php echo($nmContratada);?>"  class="camponaoobrigatorio" size="20" <?=$requiredArquivo?>>
                |CPF/CNPJ: 
                <INPUT type="text" id="<?=vocontrato::$nmAtrDocContratadaContrato?>" name="<?=vocontrato::$nmAtrDocContratadaContrato?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo($docContratada);?>" class="camponaoobrigatorio" size="20" maxlength="18">
                </TD>
				<TH class="campoformulario" width="1%" nowrap>Objeto:&nbsp;</TH>
				<TD class="campoformulario" >
				<INPUT type="text" id="<?=vocontrato::$nmAtrObjetoContrato?>" name="<?=vocontrato::$nmAtrObjetoContrato?>"  value="<?php echo($dsObjeto);?>"  class="camponaoobrigatorio" size="30">
				</TD>
            </TR>
                        
            <TR>
				<TH class="campoformulario" nowrap>Geral:</TH>
				<TD class="campoformulario" colspan=3>				                 
				            <?php				             
				            echo "<b>Gestor</b> |E-mail:" . $comboSimNao->getHtmlCombo(
				            		filtroManterContratoInfo::$ID_REQ_InGestor,
				            		filtroManterContratoInfo::$ID_REQ_InGestor, 
				            		$filtro->inGestor, true, "camponaoobrigatorio", false,
				            	"");				            
				            echo "|Nome:" . getInputText(vocontrato::$nmAtrGestorContrato, vocontrato::$nmAtrGestorContrato, $nmGestor, null, 20); 

				            require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioAutorizacao.php");
				            $nmCheckAutorizacaoArray = vocontrato::$nmAtrCdAutorizacaoContrato . "[]";
				            $colecaoAutorizacao = $filtro->cdAutorizacao;				            
				            echo "<b> |Autorização</b>:";
				            ?>							
				            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_SAD?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_SAD?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_SAD, $colecaoAutorizacao)?> >SAD
				            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_PGE?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_PGE?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_PGE, $colecaoAutorizacao)?>>PGE
				            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_GOV?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_GOV?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_GOV, $colecaoAutorizacao)?>>GOV
				            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_NENHUM?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_NENHUM?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_NENHUM, $colecaoAutorizacao)?>>Nenhum
				            <?php				            
				            echo $comboOuE->getHtmlSelect(filtroManterContrato::$NmAtrInOR_AND,filtroManterContrato::$NmAtrInOR_AND, $filtro->InOR_AND, false, "camponaoobrigatorio", false);
				            echo "|Empenho:" . getInputText(vocontrato::$nmAtrNumEmpenhoContrato, vocontrato::$nmAtrNumEmpenhoContrato, $filtro->empenho, null, 14);
				            ?>				            								            
				</TD>
			</TR>  
         <TR>
			<TH class="campoformulario" nowrap>(+)Vigência:</TH>
            <TD class="campoformulario" nowrap colspan=3>
			| <?=getTextoHTMLMouseOverTag("Intervalo de vigência", "Consulta por início e fim de vigência.")?>: 
			<INPUT type="text" 
                        	       id="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
                        	       name="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
                        			value="<?php echo($dtVigenciaInicial);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a
                        	<INPUT type="text" 
                        	       id="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
                        	       name="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
                        			value="<?php echo($dtVigenciaFinal);?>"
                        			onkeyup="formatarCampoData(this, event, false);"
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > 
			| <?=getTextoHTMLMouseOverTag("Vigente no intervalo", "Período intrínseco à vigência contratual.")?>: 
			<INPUT type="text" 
                        	       id="<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>" 
                        	       name="<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>" 
                        			value="<?=$filtro->dtExecucaoInicial?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a
                        	<INPUT type="text" 
                        	       id="<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>" 
                        	       name="<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>" 
                        			value="<?=$filtro->dtExecucaoFinal?>"
                        			onkeyup="formatarCampoData(this, event, false);"
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >  
            </TD>
	    </TR>			          	            
	            <?php
	            echo getTagHTMlFechaDivFiltroExpansivelMais();
	            ?>
			</TD>
	    </TR>	    
	    	
	    <script>
	    <?php 
	    $colecaoespecieLAI = dominioEspeciesContrato::getColecaoTermosQuePodemAlterarVigencia();
	    $nmVariavelJSEspecieContratosLAI = "varNmVariavelJSEspecieContratosLAI";
	    echo getColecaoComoVariavelJS($colecaoespecieLAI, $nmVariavelJSEspecieContratosLAI);
	    
	    $colecaoTiposLAI = dominioTipoContrato::getColecaoContratosLAI();
	    $nmVariavelJSTiposContratosLAI = "varNmVariavelJSTiposContratosLAI";
	    echo getColecaoComoVariavelJS($colecaoTiposLAI, $nmVariavelJSTiposContratosLAI);
	     
	    $colecaoespecieLICON= dominioEspeciesContrato::getColecaoTermosLICON();
	    $nmVariavelJSEspecieContratosLICON = "varNmVariavelJSEspecieContratosLICON";
	    echo getColecaoComoVariavelJS($colecaoespecieLICON, $nmVariavelJSEspecieContratosLICON);
	    ?>
	    var pArrayIdCamposFiltroPortalTransparencia = new Array(
	    		'<?=filtroManterContrato::$nmAtrTpVigencia?>',
	    		'<?=filtroManterContrato::$nmAtrIsTpVigenciaMAxSq?>',
	    		'<?=filtroManterContrato::$ID_REQ_InAssinado?>',
	    		'<?=$pNmCampoCdEspecieContrato?>',
	    		'<?=vocontrato::$nmAtrAnoContrato?>',
	    		'<?=$pNmCampoTipoContrato . "[]"?>',
	    		'<?=filtroManterContrato::$NmAtrVlGlobalInicial?>',
	    		'<?=filtroManterContrato::$NmAtrVlGlobalFinal?>',
	    		'<?=filtroManterContrato::$ID_REQ_DtFim1?>',
	    		'<?=filtroManterContrato::$ID_REQ_IN_FILTRO_LAI?>'
	    		);			

	    var pArrayIdCamposFiltroLicon = new Array(
	    		'<?=filtroManterContrato::$ID_REQ_InPublicado?>',
	    		'<?=vocontrato::$nmAtrInLicomContrato?>',	    		
	    		'<?=$pNmCampoCdEspecieContrato?>',
	    		'<?=filtroManterContrato::$nmAtrIsTpVigenciaMAxSq?>',	    		
	    		'<?=filtroManterContrato::$ID_REQ_AnoInicial?>',
	    		'<?=filtroManterContrato::$ID_REQ_AnoMapaContratosLicon?>',
	    		'<?=$pNmCampoTipoContrato."[]"?>',
	    		'<?=filtroManterContrato::$ID_REQ_DtInicio1?>',
	    		'<?=filtroManterContrato::$ID_REQ_DtInicio2?>',
	    		'<?=filtroManterContrato::$ID_REQ_InAssinado?>',
	    		'<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>',
	    		'<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>',
	    		
	    		'<?=filtroManterContrato::$ID_REQ_DtAssinaturaInicial?>',
	    		'<?=filtroManterContrato::$ID_REQ_DtAssinaturaFinal?>',
	    			    		
	    		);

	    //alert(pArrayIdCamposFiltroPortalTransparencia);
	    </script>				
		<?php
		$idinfiltrolai = filtroManterContrato::$ID_REQ_IN_FILTRO_LAI;
		//$filtro = new filtroConsultarContratoConsolidacao();
		echo getInputHidden($idinfiltrolai, $idinfiltrolai, $filtro->inFiltroLAI);		
		
		$linkMontaFiltroPortalTransparencia = "&nbsp;" 
		. getTextoLink("|FiltroPortalTransparencia", "#"
				, "onClick='setFiltroContratosPortalTransparencia(
				pArrayIdCamposFiltroPortalTransparencia
				, varNmVariavelJSEspecieContratosLAI
				, varNmVariavelJSTiposContratosLAI);'");
		
		$linkMontaFiltroLicon = "&nbsp;"
				. getTextoLink("|<mark>Filtro.Mapa.TCE</mark>", "#", "onClick=\"$jsChamadaFuncaoSetFiltroLicon;\"");
		
				/*$pArrayFiltroConsulta = array(
						$filtro->getComboOrdenacao(),
						$filtro->cdAtrOrdenacao,
						$filtro->cdOrdenacao,
						$filtro->TemPaginacao,
						$filtro->qtdRegistrosPorPag,
						$voContrato->temTabHistorico,
						$filtro->cdHistorico,
						$colecao,
						$linkMontaFiltroPortalTransparencia . $linkMontaFiltroLicon
				);*/
				
				$pArrayFiltroConsulta = array(
						$filtro,
						$voContrato->temTabHistorico,
						true,
						$linkMontaFiltroPortalTransparencia . $linkMontaFiltroLicon,
						"onClick=\"limparTpContratoExportarPlanilha();\""
				);
				
				//echo getComponenteConsultaFiltro($voContrato->temTabHistorico, $filtro, true, $colecao);
				echo getComponenteConsultaPaginacaoArray($pArrayFiltroConsulta);
				?>
       </TBODY>
  </TABLE>
		</DIV>
  </TD>
</TR>
<?php 

/*if($filtro->cdConsultarArquivo != "N"){
	include("grid_arquivo.php");
}else{*/
	include("grid_contrato.php");
//}

?>
    </TBODY>
</TABLE>
</FORM>

</BODY>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);	
}
