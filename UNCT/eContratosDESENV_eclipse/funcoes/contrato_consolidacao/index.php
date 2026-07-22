<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."selectExercicio.php");

//inicia os parametros
inicio();

$vo = new voContratoInfo();

$titulo = "CONSULTAR " . voContratoInfo::getTituloJSPConsolidacao();
setCabecalho($titulo);

$filtro  = new filtroConsultarContratoConsolidacao();
$cdAtribOrdn = $filtro->cdAtrOrdenacao;
if(!isAtributoValido($cdAtribOrdn)){
    // $nmatribOrdenacaoPadrao = $filtro->getNmAtributoConsolidado(vocontrato::$nmAtrDtAssinaturaContrato, filtroConsultarContratoConsolidacao::$NmTabContratoATUAL, filtroConsultarContratoConsolidacao::getColecaoNomeAtributosTabelaContratoConsolidada());
    $nmatribOrdenacaoPadrao = $filtro->getNmAtributoConsolidado ( vocontrato::$nmAtrDtVigenciaFinalContrato
            , filtroConsultarContratoConsolidacao::$NmTabContratoATUAL
            , filtroConsultarContratoConsolidacao::getColecaoNomeAtributosTabelaContratoConsolidada () );
    $filtro->cdAtrOrdenacao = $nmatribOrdenacaoPadrao;
    $filtro->cdOrdenacao = constantes::$CD_ORDEM_CRESCENTE;
}

//$filtro->voPrincipal = $vo;
$nmMetodoExportarPlanilha = "consultarTelaConsultaConsolidacao";
$arrayObjetosExportarPlanilha = array($vo, $nmMetodoExportarPlanilha);
$filtro->setArrayObjetosExportarPlanilha($arrayObjetosExportarPlanilha);

$filtro = filtroManter::verificaFiltroSessao($filtro);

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

$nmCampoCaracteristicasHtml = filtroConsultarContratoConsolidacao::$ID_REQ_Caracteristicas . "[]";
$nmCampoCaractInfoAdicionaisHtml = voContratoInfo::$nmAtrInCaracteristicas . "[]";
$nmCampoFaseDemandaHtml = filtroConsultarContratoConsolidacao::$ID_REQ_FaseDemanda ."[]";
$nmCampoCaracteristicasGeraisSADHtml = filtroConsultarContratoConsolidacao::$ID_REQ_CaracteristicasGeraisSAD ."[]";
$nmCampoCaracteristicasARPHtml = voARP::$nmAtrInCaracteristicas ."[]";

$idCampoPendencias = voContratoInfo::$nmAtrInPendencias;
$nmCampoPendenciasHTML = $idCampoPendencias ."[]";

$isPrimeiraConsulta = !$filtro->isConsultaRealizada();
if($isPrimeiraConsulta){
	//echooAdmin("primeira consulta");
	//$filtro->faseDemanda = array(dominioFaseDemanda::$CD_PUBLICADO . constantes::$CD_CAMPO_SEPARADOR . constantes::$CD_SIM);
	//$filtro->tpVigencia = constantes::$CD_OPCAO_VIGENTES;
	$filtro->tpVigencia = constantes::$CD_OPCAO_TODOS;
	setFiltroConsultarContratoProrrogacaoValido($filtro, true);
}

?>

<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function detalhar(){
	funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }
	chave = document.frm_principal.rdb_consulta.value;
    url = "../contrato_info/detalhar.php?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);
}

function excluir() {
    detalhar(true);
}

function incluir() {
	location.href="manter.php?funcao=<?=constantes::$CD_FUNCAO_INCLUIR?>";
}

function alterar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	chave = document.frm_principal.rdb_consulta.value;	
	location.href="manter.php?funcao=<?=constantes::$CD_FUNCAO_ALTERAR?>&chave=" + chave;

}


function execucao(){
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }
  	//marreta
	chave = "hist*" + document.frm_principal.rdb_consulta.value + "CM*1";	
    url = "../contrato/execucao.php?chave=" + chave;	
    abrirJanelaAuxiliar(url, true, false, false);    
}

function seiProrrogacao(){
	var funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
        return;
	}
	var chave = document.frm_principal.rdb_consulta.value;
	//alert(chave);
	
    url = "sei.prorrogacao.php?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);	    
}

function movimentacoes(){
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }
  	//marreta
	chave = "hist*" + document.frm_principal.rdb_consulta.value + "CM*1";	
    url = "../contrato/movimentacaoContrato.php?chave=" + chave;	
    abrirJanelaAuxiliar(url, true, false, false);
}

function itens(){
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }    
   <?php
   	$link = "../" . voContratoEventoItem::getNmTabela() ."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&";
   ?>     					
  	//marreta
	chave = "hist*" + document.frm_principal.rdb_consulta.value + "CM*1";	
    var url = "<?=$link?>" + "chave=" + chave;	
    abrirJanelaAuxiliar(url, true, false, false);
}

function percentuais(){
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }    
   <?php
   	$link = "../" . voContratoEvento::getNmTabela() ."/det.acrescimo.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&".voContratoEvento::$CD_FUNCAO_SITUACAO_CONTRATO."=S";
   ?>     					
  	//marreta
	chave = "hist*" + document.frm_principal.rdb_consulta.value + "CM*1";	
    var url = "<?=$link?>" + "&chave=" + chave;	
    abrirJanelaAuxiliar(url, true, false, false);
}

function eventos(){
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }    
   <?php
   	$link = "../" . voContratoEvento::getNmTabela() ."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&";
   ?>     					
  	//marreta
	chave = document.frm_principal.rdb_consulta.value + "CM*1";	
    var url = "<?=$link?>" + "chave=" + chave;	
    abrirJanelaAuxiliar(url, true, false, false);
}

function transferirDadosARP(ano, cd, cdorgao, dsorgao, dtfimvigencia, anodemanda, cddemanda){
	var pcampoDsOrgao = getElementByIdValido("<?=voARP::$ID_REQ_DsOrgaoGestor?>");
	var pcampocdOrgao = getElementByIdValido("<?=voContratoInfo::$nmAtrCdPLOrgaoSetor?>");
	var pcampoanoarp = getElementByIdValido("<?=voARP::$nmAtrAno?>");
	var pcampocdarp = getElementByIdValido("<?=voARP::$nmAtrCd?>");

	pcampocdOrgao.value = cdorgao;
	pcampoanoarp.value = ano;
	pcampocdarp.value = completarNumeroComZerosEsquerda(cd, <?=TAMANHO_CODIGOS_SAFI?>);
	//pcampoDsOrgao.value = dsorgao;
}


function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

<?php
$nmvartermocontratojs = "varcolecaotermocontratojs";
echo getJSColecaoComoVariavel(vocontrato::getAtributosChaveLogica(), $nmvartermocontratojs);
?>

</SCRIPT>
<?=setTituloPaginaVO($vo, voContratoInfo::getTituloJSPConsolidacao())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">

<?php
inserirInputsFormConsultar($numTotalRegistros);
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
	        
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        $arrayCssClass = array("camponaoobrigatorio","camponaoobrigatorio", "camponaoobrigatorio");
	        	        
	        ?>        
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" nowrap width="1%">
	            <?php	            
	            $vocontratoconsulta = new vocontrato();
	            $vocontratoconsulta->anoContrato = $filtro->anoContrato;
	            $vocontratoconsulta->cdContrato = $filtro->cdContrato;
	            $vocontratoconsulta->tipo = $filtro->tipoContrato;
	            
	            //getContratoEntradaDeDadosVO($vocontratoconsulta, $arrayCssClass, null, null, false, false);	       
	            
	            $array = array($vocontratoconsulta, $arrayCssClass);
	            $array[4] = false;
	            $nmCheckFonte = filtroConsultarContratoConsolidacao::$ID_REQ_InFonteRecurso . "[]";
	            $array[12] = $nmCheckFonte;
	            $array[13] = $filtro->inFonteRecurso;
	            getContratoEntradaDeDadosVOGenericoArray($array);
	            
	            $idCdORgaoInterveniente = voContratoInfo::$nmAtrCdOrgaoInterveniente;	            
	            $arrayParamOrgao[] = $idCdORgaoInterveniente;
	            $arrayParamOrgao[] = $idCdORgaoInterveniente;
	            $arrayParamOrgao[] = $filtro->cdOrgaoInterveniente;
	            $arrayParamOrgao[5] = true;
	            $arrayParamOrgao[8] = true;
	            echo " Interveniente: ".getComponenteHTMLOrgao($arrayParamOrgao) . "&nbsp";	            
	            ?>
	            </TD>
                <TH class="campoformulario" nowrapwidth="1%" >Contratada:</TH>
                <TD class="campoformulario" >Nome: <INPUT type="text" id="<?=vopessoa::$nmAtrNome?>" name="<?=vopessoa::$nmAtrNome?>"  value="<?php echo($filtro->nmContratada);?>"  class="camponaoobrigatorio" size="15">
                |CNPJ/CPF: <INPUT type="text" id="<?=vopessoa::$nmAtrDoc?>" name="<?=vopessoa::$nmAtrDoc?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo($filtro->docContratada);?>" class="camponaoobrigatorio" size="20" maxlength="18">
                </TD>
			</TR>
			<TR>
				<TH class="campoformulario" nowrap>Objeto:</TH>
				<TD class="campoformulario" width="1%" nowrap>
				<INPUT type="text" id="<?=vocontrato::$nmAtrObjetoContrato?>" name="<?=vocontrato::$nmAtrObjetoContrato?>"  value="<?php echo($filtro->objeto);?>"  class="camponaoobrigatorio" size="20" >
				<?php 
				echo " |Regramento: " . (new select(dominioLeiRegramentoPL::getColecao()))->getHtmlCombo(voContratoInfo::$nmAtrCdRegramentoPL,voContratoInfo::$nmAtrCdRegramentoPL
				        , $filtro->vocontratoinfo->cdRegramentoPL, true, "camponaoobrigatorio", false);				
				echo " |Será.Prorrog.?:" . $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInSeraProrrogado,
				        voContratoInfo::$nmAtrInSeraProrrogado,
				        $filtro->inSeraProrrogado, true, "camponaoobrigatorio", false, " ");
				?>				
				</TD>
               <TH class="campoformulario" nowrap width="1%">Valor.Global:</TH>
               <TD class="campoformulario">   
						<?php 
                        			echo getInputCampoCheckBox(filtroConsultarContratoConsolidacao::$ID_REQ_InConsultaValor
                        					, filtroConsultarContratoConsolidacao::$ID_REQ_InConsultaValor
                        					, constantes::$CD_SIM
                        					, $filtro->inConsultaValor
                        					, getTextoHTMLNegrito("Por.12.Meses?"));
                        			?>
                           
               				<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_ValorInicial?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_ValorInicial?>" 
                        			value="<?php echo($filtro->valorInicial);?>" 
                        			onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" 
                        			class="camponaoobrigatorio" 
                        			size="<?=CONSTANTES::$TAMANHO_CAMPO_VALOR?>"
                        			> a               
                        	<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_ValorFinal?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_ValorFinal?>" 
                        			value="<?php echo($filtro->valorFinal);?>" 
                        			onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" 
                        			class="camponaoobrigatorio" 
                        			size="<?=CONSTANTES::$TAMANHO_CAMPO_VALOR?>"
                        			>
                        			<?php 
                        			echo getInputCampoCheckBox(filtroConsultarContratoConsolidacao::$ID_REQ_InConsultaValorAnualContrato
                        							, filtroConsultarContratoConsolidacao::$ID_REQ_InConsultaValorAnualContrato
                        							, constantes::$CD_SIM
                        							, $filtro->inConsultaValorAnualContrato
                        							, getTextoHTMLNegrito("Retorno.Valor.Anual?"));                        			
                        			?>
                </TD>				
			</TR>
			<TR>
       			<TH class="campoformulario" ><?=getTextoHTMLDestacado("Efeitos", "red", false)?>:</TH>
                <TD class="campoformulario" colspan=3>
                <?php 
                $pArrayFaseDemanda = array(
                		$nmCampoFaseDemandaHtml,
                		$filtro->faseDemanda,
                		dominioFaseDemanda::getColecaoFaseContrato(),
                		1,
                		true,
                		"",
                		true,
                		"",
                		false,
                		"", //filtroManterDemanda::$NmAtrInOR_AND_Fase,
                		"", //$filtro->inOR_AND_Fase,
                		false,
                		true,
                		true
                );
                echo dominio::getHtmlChecksBoxArray($pArrayFaseDemanda);                
                ?>                        			
                </TD>
            </TR>
            <TR>
               <TH class="campoformulario" nowrap>Vigência:</TH>
               <TD class="campoformulario" colspan=3>
	            <?php
	            include_once(caminho_util."dominioTpVigencia.php");
	            $comboVigencia = new select(dominioTpVigencia::getColecaoSimples());
	             
	            echo $comboVigencia->getHtmlOpcao($filtro::$nmAtrTpVigencia,$filtro::$nmAtrTpVigencia, $filtro->tpVigencia, false);	            
	            echo " |Vigente na data: "	             
	            ?>
                        	<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$nmAtrDtVigencia?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$nmAtrDtVigencia?>" 
                        			value="<?php echo($filtro->dtVigencia);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
                <?php
                $nmCamposVigencia = array(
                		filtroConsultarContratoConsolidacao::$nmAtrTpVigencia,
                		filtroConsultarContratoConsolidacao::$nmAtrDtVigencia,
                		//filtroConsultarContratoConsolidacao::$ID_REQ_InProduzindoEfeitos,
                );                
                echo getBorracha($nmCamposVigencia, "");

                echo " |Dias.Vencimento:" . getInputText(filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimento, filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimento, $filtro->qtdDiasParaVencimento,
                        null, 3);
                
		        $comboMeses = new select(dominioMeses::getColecao());
                        	echo getTextoHTMLNegrito(" |Fim.Vigência:") . "Mês " . $comboMeses->getHtmlCombo(filtroConsultarContratoConsolidacao::$ID_REQ_MesIntervaloFimVigencia
                        			,filtroConsultarContratoConsolidacao::$ID_REQ_MesIntervaloFimVigencia, 
                        			$filtro->mesIntervaloFimVigencia
                        			, true
                        			, "camponaoobrigatorio"
                        			, true
                        			, "");
                        	$selectExercicio = new selectExercicio ();
                        	echo " Ano ". $selectExercicio->getHtmlCombo ( filtroConsultarContratoConsolidacao::$ID_REQ_AnoIntervaloFimVigencia, 
                        			filtroConsultarContratoConsolidacao::$ID_REQ_AnoIntervaloFimVigencia, 
                        			$filtro->anoIntervaloFimVigencia, 
                        			true
                        			, "camponaoobrigatorio"
                        			, false
                        			, "");
                        	?>               
               				ou
               				Período: 
               				<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtFimVigenciaInicial?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtFimVigenciaInicial?>" 
                        			value="<?php echo($filtro->dtFimVigenciaInicial);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a               
                        	<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtFimVigenciaFinal?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtFimVigenciaFinal?>" 
                        			value="<?php echo($filtro->dtFimVigenciaFinal);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
                        <?php 
                        $nmCamposDtFimVigencia = array(
                        		filtroConsultarContratoConsolidacao::$ID_REQ_MesIntervaloFimVigencia,
                        		filtroConsultarContratoConsolidacao::$ID_REQ_AnoIntervaloFimVigencia,
                        		filtroConsultarContratoConsolidacao::$ID_REQ_DtFimVigenciaInicial,
                        		filtroConsultarContratoConsolidacao::$ID_REQ_DtFimVigenciaFinal,
                        );
                        echo getBorracha($nmCamposDtFimVigencia, "");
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
               <TH class="campoformulario" nowrap>Prorrogação:</TH>
               <TD class="campoformulario" colspan=3>
				<?php
				$comboProrrogacaoContrato = new select(dominioProrrogacaoContrato::getColecao());
				$comboFiltroProrrogacaoConsolidacao= new select(dominioProrrogacaoFiltroConsolidacao::getColecao());
				
				$arrayTemp = array(
						voContratoInfo::$nmAtrInPrazoProrrogacao,
						voContratoInfo::$nmAtrInPrazoProrrogacao,
						$filtro->inPrazoProrrogacao,
						true,
						true,
						"camponaoobrigatorio",
						false,
						"",
						select::$TAM_PADRAO
				);
				echo $comboProrrogacaoContrato->getHtmlComboArray($arrayTemp);
				echo "| Situação: ". $comboFiltroProrrogacaoConsolidacao->getHtmlCombo(filtroConsultarContratoConsolidacao::$nmAtrInProrrogacao,filtroConsultarContratoConsolidacao::$nmAtrInProrrogacao, $filtro->inProrrogacao, true, "camponaoobrigatorio", false,"");
				
				echo "|" .  getTextoHTMLNegrito("Em.andamento?") . ":";
				echo $comboSimNao->getHtmlCombo(filtroConsultarContratoConsolidacao::$ID_REQ_InTemDemandaProrrogacao,
						filtroConsultarContratoConsolidacao::$ID_REQ_InTemDemandaProrrogacao,
						$filtro->inTemDemandaProrrogacao, true, "camponaoobrigatorio", false, " ") . getTextoHTMLItalico("(*o uso desse filtro obriga a consulta por contratos que provocam efeitos.)");
				?>                        			
                </TD>
            </TR>
			<TR>
				<TH class="campoformulario" nowrap>Útil:</TH>
	            <TD class="campoformulario" nowrap colspan=3>
	            <?php 
                echo getTextoHTMLNegrito("Prazo") . ": Anos"
                ?>
               				<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_NumPeriodoEmAnosInicial?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_NumPeriodoEmAnosInicial?>" 
                        			value="<?php echo($filtro->numPeriodoEmAnosInicial);?>" 
                        			onkeyup="validarCampoNumericoPositivo(this, event);" 
                        			class="camponaoobrigatorio" 
                        			size="3" 
                        			maxlength="3" > a               
                        	<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_NumPeriodoEmAnosFinal?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_NumPeriodoEmAnosFinal?>" 
                        			value="<?php echo($filtro->numPeriodoEmAnosFinal);?>" 
                        			onkeyup="validarCampoNumericoPositivo(this, event);" 
                        			class="camponaoobrigatorio" 
                        			size="3" 
                        			maxlength="3" >
				<?php				
					$idSeiSubstituto = voContratoInfo::$nmAtrSEIContratoSubstituto;
                  	echo " |Sei.Substituto: " . getInputText($idSeiSubstituto, $idSeiSubstituto, $filtro->seiSubstituto, null, 25, null, " onkeyup='formatarCampoPRT(this, event);' ");
                  	echo " Tem?:";
                  	echo $comboSimNao->getHtmlCombo(filtroConsultarContratoConsolidacao::$ID_REQ_InTemSEISubstituto,
                  			filtroConsultarContratoConsolidacao::$ID_REQ_InTemSEISubstituto,
                  			$filtro->inTemSEISubstituto, true, "camponaoobrigatorio", false, " ");
                  	echo " |".getTextoHTMLTagMouseOver("Mensageria?", "Considera os mensagerias respondidos(desabilitados).").":";
                  	echo $comboSimNao->getHtmlCombo(filtroConsultarContratoConsolidacao::$ID_REQ_InTemMensageria,
                  			filtroConsultarContratoConsolidacao::$ID_REQ_InTemMensageria,
                  			$filtro->inTemMensageria, true, "camponaoobrigatorio", false, " ");
                  	
                  	$selectExercicioLicon = new selectExercicio (2019);
                  	$array = array(
                  	        filtroManterContrato::$ID_REQ_AnoMapaContratosLicon,
                  	        filtroManterContrato::$ID_REQ_AnoMapaContratosLicon,
                  	        $filtro->anoMapaContratosLicon,
                  	        true,
                  	        null,
                  	        constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
                  	        false,
                  	);
                  	echo " |Ano.Mapa.Licon: " . $selectExercicioLicon->getHtmlComboArray($array);                  	 
                  ?>
	            </TD>
		    </TR>            	            
	        <TR>	        
	            <TH class="campoformulario" nowrap >Licitação:</TH>
		        <TD class="campoformulario" colspan=3>
	            <?php
	            	            	 
	            $arrayPL[] = $filtro->voproclic;
	            $arrayPL[3] = true;
	            $arrayPL[5] = true;	            
	            $arrayPL[8] = $filtro->inExcetoModalidadePL;
	             
	            getCampoDadosProcLicitatorioArray($arrayPL);
	           
	            $idCdORgaoResp = voContratoInfo::$nmAtrCdPLOrgaoSetor;
	            $arrayCdORgaoResp = array($idCdORgaoResp,$idCdORgaoResp, $filtro->cdSetorOrgaoDemandantePL, true);
	            $arrayCdORgaoResp[11]=true;
	            $arrayCdORgaoResp[12]=$filtro->inExcetoSetorOrgaoDemandantePL;
	            //$selectCdOrgaoResp = new select(dominioSetor::getColecaoSetorOrgaoLicitacao());
	            $selectCdOrgaoResp = getComboOrgaoLicitante($arrayCdORgaoResp);	             
	            echo " Órgão: $selectCdOrgaoResp";
	            
	            //$dsorgaoarp = $colecao[filtroManterContratoInfo::$NmColDsOrgaoARP]; 
	            $voarp = new voARP();
	            $voarp->ano = $filtro->anoARP; 
	            $voarp->cd = $filtro->cdARP;
	            $voarp->cdOrgaoGestor = $filtro->cdARPOrgao;
	            //varDumpAdmin($voarp);
	            $arrayARP = array($voarp, voARP::$nmAtrCdOrgaoGestor, voARP::$ID_REQ_DsOrgaoGestor, voARP::$nmAtrCd, voARP::$nmAtrAno, $dsorgaoarp);
	            $arrayARP[9] = true;
	            $arrayARP[10] = $filtro->inTemARP;
	            echo "<br>".getTextoHTMLNegrito("ARP").":".getHTMLComponenteARPLupa($arrayARP, false, false, false, true);	
	            
	            //$filtro = new filtroConsultarContratoConsolidacao();
	            $pArraycaracARP = array(
	            		$nmCampoCaracteristicasARPHtml,
	            		$filtro->inCaracteristicasARP,
	            		dominioCaracteristicasARP::getColecao(),
	            		1,
	            		true,
	            		"",
	            		true,
	            		"",
	            		false,
	            		"", //filtroManterDemanda::$NmAtrInOR_AND_Fase,
	            		"", //$filtro->inOR_AND_Fase,
	            		false,
	            		true,
	            );
	            $pArraycaracARP[19] = "ARP";
	            echo dominio::getHtmlChecksBoxArray($pArraycaracARP);	           
	            ?>		            
		        </TD>
		    </TR>
			<TR>
               <TH class="campoformulario" nowrap width="1%"><b>Gestor</b>:</TH>               
               <TD class="campoformulario" nowRAP width="1%">             
	            <?php 
	            echo "Tem? ".$comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrCdPessoaGestor,voContratoInfo::$nmAtrCdPessoaGestor
							, $filtro->inGestor, true, "camponaoobrigatorio", false,"");
	            ?>	            
	            |Nome: <INPUT type="text" id="<?=vocontrato::$nmAtrGestorContrato?>" name="<?=vocontrato::$nmAtrGestorContrato?>"  value="<?php echo($filtro->gestor);?>"  class="camponaoobrigatorio" size="10" >
     	        |Órgão: <INPUT type="text" id="<?=vogestor::$nmAtrDescricao?>" name="<?=vogestor::$nmAtrDescricao?>"  value="<?php echo($filtro->orgaoGestor);?>"  class="camponaoobrigatorio" size="10" >
     	        <?php
     	        
	            $idCdORgaoPAI = vogestor::$nmAtrCdPai;
	            $arrayCdORgaoPAI = array($idCdORgaoPAI,$idCdORgaoPAI, $filtro->cdOrgaoGestorPai, true);
	            $arrayCdORgaoPAI[6]=false;            
	            $arrayCdORgaoPAI[9]=true;
	            $arrayCdORgaoPAI[10]=false;
	            $arrayCdORgaoPAI[11]=true;
	            
	            echo "Superior: " . getComponenteHTMLOrgao($arrayCdORgaoPAI);
            	?>
     	        
     	        <br>Email: <INPUT type="text" id="<?=filtroManterContratoInfo::$ID_REQ_EmailGestor?>" name="<?=filtroManterContratoInfo::$ID_REQ_EmailGestor?>"  
	            	value="<?=$filtro->emailGestor;?>"  class="camponaoobrigatorio" size="40" >                         			                        			                	 
                </TD>
               <TH class="campoformulario" nowrap width="1%"><b>Fiscal</b>:</TH>
               <TD class="campoformulario" >
	            <?php 
	            //$filtro = new filtroConsultarContratoConsolidacao();
	            echo "Tem? ".$comboSimNao->getHtmlCombo(filtroManterContratoInfo::$ID_REQ_InFiscal,filtroManterContratoInfo::$ID_REQ_InFiscal
							, $filtro->inFiscal , true, "camponaoobrigatorio", false,"");
	            ?>	            
	            |Nome: <INPUT type="text" id="<?=voContratoInfo::$IDREQNmPessoaFiscal?>" name="<?=voContratoInfo::$IDREQNmPessoaFiscal?>"  value="<?php echo($filtro->fiscal);?>"  class="camponaoobrigatorio" size="10" >
	            |Órgão: <INPUT type="text" id="<?=filtroManterContratoInfo::$ID_REQ_DsOrgaoFiscal?>" name="<?=filtroManterContratoInfo::$ID_REQ_DsOrgaoFiscal?>"  value="<?php echo($filtro->orgaoFiscal);?>"  class="camponaoobrigatorio" size="10" >               
     	        <br>Email: <INPUT type="text" id="<?=filtroManterContratoInfo::$ID_REQ_EmailFiscal?>" name="<?=filtroManterContratoInfo::$ID_REQ_EmailFiscal?>"  
	            	value="<?=$filtro->emailFiscal;?>"  class="camponaoobrigatorio" size="40" >                         			                        			                	 
                </TD>
			</TR>
            <TR>
	            <TH class="campoformulario" nowrap>Características:&nbsp;</TH>
	            <TD class="campoformulario" width="1%">
	            <?php
	            $comboClassificacao = new select(dominioClassificacaoContrato::getColecao());
	            echo "|Classificação: " . $comboClassificacao->getHtmlCombo(voContratoInfo::$nmAtrCdClassificacao,voContratoInfo::$nmAtrCdClassificacao, $filtro->cdClassificacao, true, "camponaoobrigatorio", true, "");
	            //$radioMaodeObra = new radiobutton ( dominioSimNao::getColecao());
	            //echo "&nbsp;&nbsp;Mão de obra incluída (planilha de custos)?: " . $radioMaodeObra->getHtmlRadioButton ( voContratoInfo::$nmAtrInMaoDeObra, voContratoInfo::$nmAtrInMaoDeObra, $vo->inMaoDeObra, false, " required " );
	            
	            include_once(caminho_util. "dominioSimNao.php");
	            $comboSimNao = new select(dominioSimNao::getColecao());
	            echo "&nbsp;&nbsp;Terceirização (planilha de custos)?: ";
	            echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInMaoDeObra,voContratoInfo::$nmAtrInMaoDeObra, $filtro->inMaoDeObra, true, "camponaoobrigatorio", false,"");
	             
	            $pArrayCaracteristica = array(
	            		$nmCampoCaracteristicasHtml,
	            		$filtro->inCaracteristicas,
	            		filtroConsultarContratoConsolidacao::getColecaoCaracteristicas(),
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
	            //$pArrayCaracteristica[16]=true;
	            echo dominio::getHtmlChecksBoxArray($pArrayCaracteristica);
	             
	            $pArrayCaracteristica = array(
	            		$nmCampoCaractInfoAdicionaisHtml,
	            		$filtro->inCaracteristicasCtInfo,
	            		null,
	            		2,
	            		true,
	            		"",
	            		true,
	            		"",
	            		false,
	            		null,
	            		false,
	            		true,
	            		true
	            );
	            $pArrayCaracteristica[16]=true;
	            echo dominioCaracteristicasContratoInfo::getHtmlChecksBoxArray($pArrayCaracteristica);
	            //require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioAutorizacao.php");
	            //include_once(caminho_funcoes. "contrato/dominioTpGarantiaContrato.php");
	            $nmCheckAutorizacaoArray = voContratoInfo::$nmAtrCdAutorizacaoContrato . "[]";
	            $colecaoAutorizacao = $filtro->cdAutorizacao;
	            
	            require_once (caminho_util . "/selectOR_AND.php");
	            $comboOuE = new selectOR_AND();
	            ?>
	            <b>Autorização</b>: <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_SAD?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_SAD?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_SAD, $colecaoAutorizacao)?> >SAD
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_PGE?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_PGE?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_PGE, $colecaoAutorizacao)?>>PGE
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_GOV?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_GOV?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_GOV, $colecaoAutorizacao)?>>GOV
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_NENHUM?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_NENHUM?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_NENHUM, $colecaoAutorizacao)?>>Nenhum
	            <?php 
	            echo $comboOuE->getHtmlSelect(filtroConsultarContratoConsolidacao::$NmAtrInOR_AND,filtroConsultarContratoConsolidacao::$NmAtrInOR_AND, $filtro->InOR_AND, false, "camponaoobrigatorio", false);	            
                echo "<br><b>Assinatura</b>:  Ano ". $selectExercicio->getHtmlCombo ( filtroConsultarContratoConsolidacao::$ID_REQ_AnoAssinatura,
               		filtroConsultarContratoConsolidacao::$ID_REQ_AnoAssinatura,
               		$filtro->anoAssinatura,
               		true
               		, "camponaoobrigatorio"
               		, false
               		, "");
                
               ?>  ou Período:
               				<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtAssinaturaInicial?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtAssinaturaInicial?>" 
                        			value="<?php echo($filtro->dtAssinaturaInicial);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a               
                        	<INPUT type="text" 
                        	       id="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtAssinaturaFinal?>" 
                        	       name="<?=filtroConsultarContratoConsolidacao::$ID_REQ_DtAssinaturaFinal?>" 
                        			value="<?php echo($filtro->dtAssinaturaFinal);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
                        <?php 
                        $nmCamposDtAssinatura = array(
                        		filtroConsultarContratoConsolidacao::$ID_REQ_DtAssinaturaFinal,
                        		filtroConsultarContratoConsolidacao::$ID_REQ_DtAssinaturaInicial,
                        		filtroConsultarContratoConsolidacao::$ID_REQ_AnoAssinatura,
                        );
                        echo getBorracha($nmCamposDtAssinatura, "");
                        ?>                                                                                               				
	            <TH class="campoformulario" nowrap width="1%">Sis.Externos:&nbsp;</TH>
                <TD class="campoformulario">		        
                <?php 
                $vocontratoinfo = new voContratoInfo();
                $vocontratoinfo->contratoPEIntegrado = $filtro->vocontratoinfo->contratoPEIntegrado;
                $vocontratoinfo->plContratacaoPNCP = $filtro->vocontratoinfo->plContratacaoPNCP;
                $vocontratoinfo->contratoPNCP = $filtro->vocontratoinfo->contratoPNCP;
                $vocontratoinfo->setCodigoContratoEfiscoValido($filtro->contratoEfisco, false);
                
                echo getComponenteCamposSisteasExternos($vocontratoinfo, false, "");
		        ?>		        
                </TD>	            
	        </TR>            
			<TR>
				<TH class="campoformulario" nowrap rowspan=2 width=1%>SAD:&nbsp;</TH>
	            <TD class="campoformulario" rowspan=2 nowrap>
	            <?php
	            $comboEstudoTecnico = new select(dominioEstudoTecnicoSAD::getColecao());
	            echo "Estudo.Técnico:" . $comboEstudoTecnico->getHtmlCombo(voContratoInfo::$nmAtrInEstudoTecnicoSAD,voContratoInfo::$nmAtrInEstudoTecnicoSAD, $filtro->inEstudoTecnico, true, "camponaoobrigatorio", FALSE, "");
	             
	            //$filtro = new filtroConsultarContratoConsolidacao();
	            $pArrayEstudo = array(
	            		$nmCampoCaracteristicasGeraisSADHtml,
	            		$filtro->inCaracteristicasGeraisSAD,
	            		dominioEstudoTecnicoSAD::getColecaoCaracteristicasGeraisSAD(),
	            		1,
	            		true,
	            		"",
	            		true,
	            		"",
	            		false,
	            		"", //filtroManterDemanda::$NmAtrInOR_AND_Fase,
	            		"", //$filtro->inOR_AND_Fase,
	            		false,
	            		true,
	            		true
	            );
	            echo dominio::getHtmlChecksBoxArray($pArrayEstudo);	            
	            ?>
	            </TD>
			</TR>          
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Mais:</TH>
				<TD class="campoformulario" colspan=3>	            
	            <?php	            
	            echo " Tem.Garantia?:" . $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInTemGarantia,voContratoInfo::$nmAtrInTemGarantia, $filtro->inTemGarantia
	            		, true, "camponaoobrigatorio", false,"");
	            echo "| Tem.Reajuste?:" . $comboSimNao->getHtmlCombo(filtroConsultarContratoConsolidacao::$ID_REQ_InTemReajuste,filtroConsultarContratoConsolidacao::$ID_REQ_InTemReajuste
	            		, $filtro->inTemReajuste
	            		, true, "camponaoobrigatorio", false,"");	            
	            ?>
	            | Vencimento.Proposta:
	            <INPUT type="text" id="<?=filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimentoProposta?>" name="<?=filtroConsultarContratoConsolidacao::$nmAtrQtdDiasParaVencimentoProposta?>"  
								value="<?php echo($filtro->qtdDiasParaVencimentoProposta);?>"  class="camponaoobrigatorio" size="3">(dias)
								
                <?php 
                /*$idCampoTipo = voSolicCompra::$nmAtrTipo;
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
                echo dominioTipoSolicCompra::getHtmlChecksBoxArray($pArraytemp);*/
                
                $pArrayPendencias = array(
                        $nmCampoPendenciasHTML, 
                        $filtro->vocontratoinfo->inPendencias,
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
				<?=getTagHTMlFechaDivFiltroExpansivel();?>
	            </TD>
	        </TR>
	    <script>
	    var pArrayIdCamposFiltroPortalTransparencia = new Array(
	    		'<?=filtroManterContrato::$nmAtrTpVigencia?>',
	    		'<?=filtroManterContrato::$nmAtrIsTpVigenciaMAxSq?>',
	    		'<?=dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, "S")?>',
	    		'<?=vocontrato::$nmAtrAnoContrato?>',
	    		'<?=vocontrato::$nmAtrTipoContrato?>',
	    		'<?=filtroConsultarContratoConsolidacao::$ID_REQ_ValorInicial?>',
	    		'<?=filtroConsultarContratoConsolidacao::$ID_REQ_ValorFinal?>',
	    		'<?=filtroConsultarContratoConsolidacao::$ID_REQ_IN_FILTRO_LAI?>'
	    		);			

	    </script>	        	        
       <?php
       
       if(isUsuarioChefia()){
	       $linkMontaFiltroPlanilhaDILC = "&nbsp;"
	       		. getTextoLink("|<mark>ExportarPlanilhaDILC</mark>", "exportarPlanilhaDILCContratos.php", null, true);
       }
       		
       $pArrayFiltroConsulta = array(
       		$filtro,
       		false,
       		true,
       		$linkMontaFiltroPlanilhaDILC
       );    
              
       //echo getComponenteConsultaFiltro($voContrato->temTabHistorico, $filtro, true, $colecao);
       echo getComponenteConsultaPaginacaoArray($pArrayFiltroConsulta);
        
       //echo getComponenteConsultaFiltro(false, $filtro);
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
                <?php
                $rowspan="rowspan=2";
                ?>
                  <TH class="headertabeladados" width="1%" <?=$rowspan?>>&nbsp;X&nbsp;</TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%" <?=$rowspan?>>Sq.Hist</TH>
                  <?php                  
                  }
                  
                  $dsColVlContrato = "Global";
                  if(getAtributoComoBooleano($filtro->inConsultaValorAnualContrato)){
                  	$dsColVlContrato = getTextoHTMLDestacado("Anual", "black", false, "amarelo");
                  }
                  
                  ?>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Contrato</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Atual</TH>
                    <TH class="headertabeladados" width="25%" <?=$rowspan?>>Contratada</TH>
                    <TH class="headertabeladados" width="60%" <?=$rowspan?>>Objeto</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Gestor</TH>                    
                    <TH class="headertabeladadosalinhadocentro" width="1%" colspan="3">Prorrogação</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Escopo</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Início</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Fim</TH>                    
                    <TH class="headertabeladadosalinhadocentro" width="1%" colspan="2">Anos</TH>                    
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Mensal</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>><?=$dsColVlContrato?></TH>
                </TR>
                <TR>
					<TH class="headertabeladados" width="1%">Será?</TH>
                    <TH class="headertabeladados" width="1%">Permite?</TH>
                    <TH class="headertabeladados" width="1%">Excep.?</TH>
                    
                    <TH class="headertabeladados" width="1%">Atual</TH>
                    <TH class="headertabeladados" width="1%">Max.</TH>                                    
                </TR>
                
                
                <?php                
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;                                
                                
                $colspan=16;
                if($isHistorico){
                	$colspan++;
                }
                
                $dominioTipoContrato = new dominioTipoContrato();
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];

                		$voAtual = new voContratoInfo();
                        $voAtual->getDadosBanco($registro);
                        
                        $voPessoa = new voPessoa();
                        $voPessoa->getDadosBanco($registro);                        
                        
                        $voContratoAtual = new vocontrato();
                        $voContratoAtual->getDadosBanco($registro);
                        
                        $tipo = $dominioTipoContrato->getDescricao($registro["ct_tipo"]);
                        $autorizacaoAtual = $registro[filtroConsultarContratoConsolidacao::$NmColAutorizacao];
                        
                        $dsPessoa = $voPessoa->nome;
                        $dsPessoa = getTextoHTMLNegrito($dsPessoa);
                        if($dsPessoa == null){
                        	$dsPessoa = "<B>CONTRATO NÃO INCLUÍDO</B>";
                        }else{
                            $doc = $registro[vopessoa::$nmAtrDoc];
                            $doc = documentoPessoa::getNumeroDocFormatado($doc, true);
                            if(isAtributoValido($doc)){
                                $dsPessoa = "$doc | $dsPessoa";
                            }                            
                        }
                        
                        $dataFinalHtml = $datafimSQL = $registro[filtroConsultarContratoConsolidacao::$NmColDtFimVigencia];
                        $dataFinalHtml = getData($dataFinalHtml);
                        
                        $cdEspeciaAtual = $registro[filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual];
                        $sqEspeciaAtual = $registro[filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual];
                        $isTermoAtualOP = $cdEspeciaAtual == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO;
                        if($sqEspeciaAtual == null){
                        	//var_dump($registro);
                        	//echo $cdEspeciaAtual;
                        	$termoAtual = getTextoHTMLDestacado("Verifique<br>Vigência");
                        }else{
                        	$termoAtual = $cdEspeciaAtual==dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_MATER:$sqEspeciaAtual ."o $cdEspeciaAtual";
                        	if($isTermoAtualOP){
                        		$termoAtual = getTextoHTMLTagMouseOver(getTextoHTMLDestacado($termoAtual), "Vigência alterada devido às ordens de paralisação.");
                        	}
                        }
                        //$termoAtual = $sqEspeciaAtual ."o $cdEspeciaAtual";
                        $gestor = toPrimeiraLetraMaiuscula($registro[vocontrato::$nmAtrGestorContrato]);
                        $pArraygestor[1] = $gestor;
                        $pArraygestor[2] = 30;
                        $pArraygestor[6] = 2;
                        $gestor = truncarStringHTMLArray($pArraygestor);
                        //$arrayParam = array(null, $gestor, 15, true, false, "black", 3);
                        //$gestor = truncarStringHTMLArray($arrayParam);                        
                        
                        $inPrazoProrrogacao = $registro[voContratoInfo::$nmAtrInPrazoProrrogacao];
                        
                        //$inSeraProrrogado = dominioSimNao::getDescricao($voAtual->inSeraProrrogado);
                        $strSeraProrrogadoContratoInfo = $voAtual->inSeraProrrogado;
                        $strSeraProrrogado = $registro[filtroConsultarContratoConsolidacao::$NmColInSeraProrrogadoConsolidado];
                        $inSeraProrrogado = dominioSimNao::getDescricao($strSeraProrrogadoContratoInfo);
                        $inprorrogavel = $registro[filtroConsultarContratoConsolidacao::$NmColInProrrogavel];
                        $inprorrogacaoExcepcional = $registro[filtroConsultarContratoConsolidacao::$NmColInProrrogacaoExcepcional];
                        if(!isAtributoValido($inPrazoProrrogacao) && !isAtributoValido($strSeraProrrogadoContratoInfo)){
                        	$inprorrogavel = $inprorrogacaoExcepcional= getTextoHTMLDestacado(constantes::$DS_OPCAO_NAO_INFORMADO, "red", false);
                        	$inSeraProrrogado = getTextoHTMLTagMouseOver(getTextoHTMLDestacado(constantes::$DS_SIM)
                        			, voMensageria::$MSG_IN_VERIFICAR_SERA_PRORROGADO);                        	 
                        }else{
                            if($strSeraProrrogado == filtroConsultarContratoConsolidacao::$CD_ATENCAO){                              
                                $inSeraProrrogado = getTextoHTMLDestacado($inSeraProrrogado, "red", false);
                        	    $inSeraProrrogado = getTextoHTMLTagMouseOver($inSeraProrrogado
	                        				, voMensageria::$MSG_IN_VERIFICAR_SERA_PRORROGADO);
                        	}                        	 
                        	 
                        	$inprorrogavel = dominioSimNao::getDescricao($inprorrogavel);
                        	$inprorrogacaoExcepcional = dominioSimNao::getDescricao($inprorrogacaoExcepcional);
                        }
                        
                        if($inprorrogavel == constantes::$DS_NAO){
                        	$inprorrogavel = getTextoHTMLDestacado($inprorrogavel, "red", false);
                        }
                                                
                        $validaAlerta = true;                        
                        try{
                        	$qtDiasFimVigencia = getQtdDiasEntreDatas(dtHojeSQL, $datafimSQL);
                        }catch (Exception $e){
                        	$validaAlerta = false;
                        }
                        
                        $classColuna = "tabeladados";
                        $classLinha = "dados";
                        $mensagemAlerta = "";
                        
                         if($validaAlerta){                         	
                         	if($qtDiasFimVigencia < 0){
                         		$classLinha = dominioTipoDemandaContrato::$class_cor_mater;                         		
                         	} else if($qtDiasFimVigencia <= constantes::$qts_dias_ALERTA_VERMELHO){
                         	//if(true){
                         		$classColuna = "tabeladadosdestacadovermelho";
                         	} else if($qtDiasFimVigencia <= constantes::$qts_dias_ALERTA_AMARELO){
                         			$classColuna = "tabeladadosdestacadoamarelo";
                         	}else if($isTermoAtualOP){
                         		//muda a cor da datafim
                        		$dataFinalHtml = getTextoHTMLDestacado($dataFinalHtml);
                        	}                         		
                        
                         	$mensagemAlerta = "onMouseOver=toolTip('".$qtDiasFimVigencia."dias') onMouseOut=toolTip()";
                         }
                         
                         $tagCelula = "class='$classColuna' " . $mensagemAlerta;                         
                         
                         
                         $contratocodigo = $voContratoAtual->getCodigoContratoFormatado(true,true, false, false);
                         $votermoatual = new vocontrato();
                         $votermoatual = clone $voContratoAtual;
                         $votermoatual->cdEspecie = $cdEspeciaAtual;
                         $votermoatual->sqEspecie = $sqEspeciaAtual;
                         $votermoatual->sq = $registro[filtroConsultarContratoConsolidacao::$NmColSqContratoAtual];
                                                  
                         $chavecontrato = $votermoatual->getValorChaveHTML();                         
                         $arraylinkcontrato = array("../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato
                                 , "lupa.png"
                                 , null
                                 , "Detalhar"
                                 , null
                                 , true);
                         $arraylinkcontrato[8] = array(17,17);
                         $linkdetalhar = getImagemLinkArray ($arraylinkcontrato);
                         
                         $textoDetalhar = $voContratoAtual->getTextoDadosLinkDetalhar(false);
                         if(isAtributoValido($textoDetalhar)){
                             $textoDetalhar = " ($textoDetalhar)";
                         }                         
                         
                         //$voContratoAtual->cdPessoaContratada = $registro[];                         
                         $contratolink = getLinkMovimentacoesContrato($votermoatual, true, true, "", '15', false);
                         //getLinkMovimentacoesContrato($voContrato, $comcontratada=true,$semdescricao=false, $separador="|", $dimensaoquadrada = 17, $comConsolidacao=true){
                         $contratolink .= $linkdetalhar;
                           
                         $contratolink = getHTMLSpan($contratocodigo, "onClick=\"copiarFiltroTermoContrato('$chavecontrato',$nmvartermocontratojs);\""
                                 , "destaque-borda-arredondada_brancofixo_bold", null,"Clique para filtrar$textoDetalhar")
                         . "<br>$contratolink";
                         $contrato = $contratolink;
                         
                         $objeto = $registro[vocontrato::$nmAtrObjetoContrato];
                         $chaveContratoTemp = $voAtual->getValorChaveHTML();
                         $nmDivObjeto = "div".$chaveContratoTemp;
                         $objeto = truncarStringHTMLComDivExpansivel($nmDivObjeto, $objeto, 200);     
                         
                         $qtdAnosMaximo =  $registro[filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnosMaximo];
                         if(is_numeric($qtdAnosMaximo)){
                         	$qtdAnosMaximo =  getMoeda($qtdAnosMaximo,1);
                         }
                   ?>
                <TR class="<?=$classLinha?>" <?=getJSLinhaSelecionarRegistro($voAtual)?>>                
                    <TD class="tabeladados" width=1%>
                    <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados" width=1%><?php echo complementarCharAEsquerda($colecao[$i][$voAtual::$nmAtrSqHist], "0", TAMANHO_CODIGOS);?></TD>
                  <?php 
                  }
                  ?>                    
                    <TD class="tabeladados" nowrap><?php echo $contrato?></TD>
                    <TD class="tabeladados" nowrap><?php echo $termoAtual?></TD>
                    <TD class="tabeladados"><?php echo $dsPessoa?></TD>
                    <TD class="tabeladados"><?php echo $objeto?></TD>
					<TD class="tabeladados" width=1%><?php echo $gestor?></TD>
                    <TD class="tabeladados" nowrap><?php echo getTextoHTMLNegrito($inSeraProrrogado)?></TD>
                    <TD class="tabeladados" nowrap><?php echo $inprorrogavel?></TD>					
					<TD class="tabeladados" nowrap><?php echo $inprorrogacaoExcepcional?></TD>
					<TD class="tabeladados" nowrap><?php echo dominioSimNao::getDescricao($voAtual->inEscopo)?></TD>
                    <TD class="tabeladados" nowrap><?php echo getData($colecao[$i][filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia])?></TD>
                    <TD <?=$tagCelula?>><?php echo $dataFinalHtml?></TD>
                    <TD class="tabeladados" nowrap><?php echo getMoeda($registro[filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnos],1)?></TD>
                    <TD class="tabeladados" nowrap><?=$qtdAnosMaximo?></TD>
                    <TD class="tabeladados" nowrap><?php echo $voContratoAtual->vlMensal?></TD>
                    <TD class="tabeladados" nowrap><?php echo $voContratoAtual->vlGlobal?></TD>
                </TR>					
                <?php
				}
				
				$numTotalizadorConsolidadoViaOverPartition = 1;
				if($filtro->temColecaoTotalizadores()){
					$arrayTotalizadores = $filtro->getColecaoTotalizadores();
					$colspanTotalizador = $colspan - sizeof($arrayTotalizadores)+1-$numTotalizadorConsolidadoViaOverPartition;
					//var_dump($arrayTotalizadores);
                ?>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspanTotalizador?>>TOTAL:</TD>
                    <TD class="totalizadortabeladadosalinhadodireita"><?php echo getMoeda($arrayTotalizadores[filtroConsultarContratoConsolidacao::$NmColVlMensalConsolidado])?></TD>
                    <TD class="totalizadortabeladadosalinhadodireita"><?php echo getMoeda($registro[filtroConsultarContratoConsolidacao::$NmColTotalizadorValorContrato])?></TD>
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
                            //echo getBotoesRodape();                            
                            ?>
                            <TD class='botaofuncao'>
                            <?php 
                            echo getBotaoValidacaoAcesso("bttDetalhar", "Detalhar", "botaofuncaop", false, false,true,false,"onClick='javascript:detalhar();' accesskey='g'");
                            ?>                                                        	                   	
                            </TD>
                            <TD class='botaofuncao'>
                            <?php 
                            echo getBotaoValidacaoAcesso("bttSEIProrrogacao", "CI.SEI.Prorrogacao", "botaofuncaop", false, false,true,false,"onClick='javascript:seiProrrogacao();' accesskey='s'");
                            ?>                                                        
                            </TD>                            
                            <TD class="botaofuncao"><?=getBotao("bttMovimentacao", "Movimentações", null, false, "onClick='javascript:movimentacoes();' accesskey='m'")?></TD>
                            <TD class="botaofuncao"><?=getBotao("bttEventos", "Eventos", null, false, "onClick='javascript:eventos();' accesskey='e'")?></TD>                            
                            <TD class="botaofuncao"><?=getBotao("bttItens", "Itens", null, false, "onClick='javascript:itens();' accesskey='i'")?></TD>   
                            <TD class="botaofuncao"><?=getBotao("bttPerc", "Percentuais", null, false, "onClick='javascript:percentuais();' accesskey='p'")?></TD>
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
