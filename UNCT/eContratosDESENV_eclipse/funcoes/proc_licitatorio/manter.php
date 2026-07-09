<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once (caminho_funcoes . "contrato/biblioteca_htmlContrato.php");
include_once (caminho_funcoes . "demanda/biblioteca_htmlDemanda.php");

//inicia os parametros
inicioComValidacaoUsuario(true);

$vo = new voProcLicitatorio();
//var_dump($vo->varAtributos);

$funcao = @$_GET["funcao"];

$readonly = "";
$isInclusao = $funcao == constantes::$CD_FUNCAO_INCLUIR;

$classChaves = "camponaoobrigatorioalinhadodireita";
$readonlyChaves = "";

session_start();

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
	$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);	
	$vo->getDadosBanco($colecao);
	
	putObjetoSessao($vo->getNmTabela(), $vo);

    $nmFuncao = "ALTERAR ";
}
	
$titulo = voProcLicitatorio::getTituloJSP();
$titulo = $nmFuncao . $titulo;
setCabecalho($titulo);

$idCampoCarac =  voProcLicitatorio::$nmAtrInCaracteristicas;
$nmCampoCaracteristicasHtml = $idCampoCarac ."[]";

?>
<!DOCTYPE html>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></script>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_proclic.js"></script>

<SCRIPT language="JavaScript" type="text/javascript">
<?php
		//guarda os setores do econti
		$varColecaoCdPregoeiroPorCPL = "_globalCdPregoeiroPorCPL";
		echo getColecaoComoVariavelJS(dominioComissaoProcLicitatorio::getColecaoCdPregoeiroPorCPL(), $varColecaoCdPregoeiroPorCPL);
?>

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	var campoorgao = getElementByIdValido("<?=voProcLicitatorio::$nmAtrCdOrgaoResponsavel?>");
	if(campoorgao == null || !isAtributoValido(campoorgao.value)){
		exibirMensagem("Informe o orgão gestor!");
		return false;
	}
	/*if (!validarPublicacao())
		return false;*/		
	return true;
}

function formataCampoAmparoLegalPNCP(pCdModalidade, pIdCampoAmparoLegal) {	
	var campoAmparo = getElementByIdValido(pIdCampoAmparoLegal);
	if(isAtributoValido(pCdModalidade)){		
		if(campoAmparo != null){
			var sucesso = confirm("Deseja preencher sugestão do campo Amparo Legal?");			
			if(sucesso){
				var msg = "Amparo legal alterado!";
				if(pCdModalidade == 2){
					campoAmparo.value = "005";
				}else if(pCdModalidade == 4){
					campoAmparo.value = "116";
				}else{
					msg = "Amparo legal não encontrado!";
				}
				exibirMensagem(msg);
			}		
		}
	}
}
function formataCampoCritJulgamentoPNCP(pCdModalidade, pIdCampoCritJulgamento) {	
	var campo = getElementByIdValido(pIdCampoCritJulgamento);
	if(isAtributoValido(pCdModalidade)){		
		if(campo != null){
			var sucesso = confirm("Deseja preencher sugestão do campo Critério de Julgamento?");			
			if(sucesso){
				var msg = "Valor alterado!";
				if(pCdModalidade == 4){
					campo.value = "004";
				}else{
					msg = "Valor não encontrado!";
				}
				exibirMensagem(msg);
			}		
		}
	}
}

function formataCampoModalidadePNCP(pIdCampoModEconti, pIdCampoModPNCP) {	
	var campoModEconti = getElementByIdValido(pIdCampoModEconti);
	var campoMod = getElementByIdValido(pIdCampoModPNCP);
	if(isAtributoValido(campoModEconti.value)){
		var cdModEconti = campoModEconti.value;		
		if(campoMod != null){
			var sucesso = true;//confirm("Deseja preencher sugestão do campo Amparo Legal?");			
			if(sucesso){
				var msg = "Modalidade PNCP alterada!";
				if(cdModEconti == '<?=dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SQC?>'){
					campoMod.value = "004";
				}else{
					msg = "Modalidade PNCP não encontrada!";
				}
				exibirMensagem(msg);
			}		
		}
	}
}

function formataCamposContratacaoPNCP(pEvent, pIdCampoModEconti, pIdCampoModPNCP, pIdCampoCritJulgamento, pIdCampoAmparoLegal) {
    let tipoEvento = pEvent.type; // Retornará "change"    
    // Captura o elemento e o valor
    let campoChamada = pEvent.target;
    let isCampoModChamada = campoChamada.id == pIdCampoModPNCP; 
    let isCampoModEcontiChamada = campoChamada.id == pIdCampoModEconti;
	
	var campoModEconti = getElementByIdValido(pIdCampoModEconti);
	var campoMod = getElementByIdValido(pIdCampoModPNCP);
	var cdModEconti = null;
	var cdMod = null;
	if(campoMod != null && isAtributoValido(campoMod.value)){
		cdMod = campoMod.value;
		cdMod = +cdMod;
	}
	
	if(isCampoModEcontiChamada && campoModEconti != null && isAtributoValido(campoModEconti.value)){
		cdModEconti = campoModEconti.value;
		//amparolegal
		formataCampoModalidadePNCP(pIdCampoModEconti, pIdCampoModPNCP);
	}
	formataCampoCritJulgamentoPNCP(cdMod, pIdCampoCritJulgamento);
	formataCampoAmparoLegalPNCP(cdMod, pIdCampoAmparoLegal);
}

function cancelar() {
	//history.back();
	location.href="<?=getLinkRetornoConsulta()?>";	
}

function confirmar() {
	if(!isFormularioValido()){
		return false;
	}
	
	return confirm("Confirmar Alteracoes?");    
}

function transferirDadosCompra(ano, cd){	
	document.getElementById("<?=voSolicCompra::$nmAtrAno?>").value = ano;
	document.getElementById("<?=voSolicCompra::$nmAtrCd?>").value = cd;
}

function getCampoPorNome(pName){
	return document.getElementsByName(pName).item(0);
}

function transferirDadosOrgaoGestor(cdGestor, dsGestor, inLicitante) {
	if(inLicitante != "S"){
		exibirMensagem("Órgão selecionado não é licitante.");
		return;	
	}

	var campogestor = getCampoPorNome("<?=voProcLicitatorio::$nmAtrCdOrgaoResponsavel?>");
	campogestor.value = completarNumeroComZerosEsquerda(cdGestor, <?=TAMANHO_CODIGOS?>);
	document.getElementsByName("<?=vogestor::$nmAtrDescricao?>").item(0).value = dsGestor;	
}

function setCdPregoeiro(){
	var colecao=<?=$varColecaoCdPregoeiroPorCPL?>;
	var cpl = document.frm_principal.<?=voProcLicitatorio::$nmAtrCdCPL?>.value;
	document.frm_principal.<?=voProcLicitatorio::$nmAtrCdPregoeiro?>.value = colecao[cpl];	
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
	        require_once (caminho_funcoes . voSolicCompra::getNmTabela() . "/biblioteca_htmlSolicCompra.php");
	        ?>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%"><?=voSolicCompra::getNomeObjetoJSP(true)?>:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            echo getTextoHTMLTagMouseOver("", "Numeração exclusiva do " . constantes::$nomeSistema);
	            getCampoDadosSolicCompra($vo->vosoliccompra, constantes::$CD_CLASS_CAMPO_OBRIGATORIO);
	            ?>
	            </TD>
	        </TR>
			<TR>
		        <TH class="campoformulario" nowrap width="1%">Órgão Gestor:</TH>
		        <TD class="campoformulario" colspan=3>
		        <INPUT type="text" id="<?=voProcLicitatorio::$nmAtrCdOrgaoResponsavel?>" name="<?=voProcLicitatorio::$nmAtrCdOrgaoResponsavel?>" 
		        	value="<?=complementarCharAEsquerda($vo->cdOrgaoResponsavel, "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
	            <?php 
	            echo "Descrição: " . getDetalhamentoHTML(vogestor::$nmAtrDescricao, vogestor::$nmAtrDescricao, $colecao[vogestor::$nmAtrSigla]);	            
	            if($isInclusao){
	            	echo getLinkPesquisa("../gestor");
	            	$nmCampos = array(voProcLicitatorio::$nmAtrCdOrgaoResponsavel,
	            			vogestor::$nmAtrDescricao
	            	);
	            	echo getBorracha($nmCampos);
	            }
			    ?>			    
	        </TR>
	        <?php
	        $selectExercicio = new selectExercicio();	        
	        if(!$isInclusao){
	            $comboSituacao = new select(dominioSituacaoPL::getColecao());
	        ?>	        	        
			<TR>
		         <TH class="campoformulario" nowrap width="1%">P.L.:</TH>
		         <TD class="campoformulario" colspan=3>
		         <?php 
		         echo getDetalhamentoHTMLCodigoAno($vo->ano, $vo->cd, TAMANHO_CODIGOS_SAFI);
		         ?>
			         <INPUT type="hidden" id="<?=voProcLicitatorio::$nmAtrAno?>" name="<?=voProcLicitatorio::$nmAtrAno?>" value="<?=$vo->ano?>">
					 <INPUT type="hidden" id="<?=voProcLicitatorio::$nmAtrCd?>" name="<?=voProcLicitatorio::$nmAtrCd?>" value="<?=$vo->cd?>">					 
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" width="1%" nowrap>Situação:</TH>
	            <TD class="campoformulario" colspan=3><?php echo $comboSituacao->getHtmlCombo(voProcLicitatorio::$nmAtrSituacao,voProcLicitatorio::$nmAtrSituacao, $vo->situacao, true, "campoobrigatorio", false, " required ");?></TD>
				</TD>
	        </TR>
			<?php			
	        }else{
	            echo getInputHidden(voProcLicitatorio::$nmAtrSituacao, voProcLicitatorio::$nmAtrSituacao, dominioSituacaoPL::$CD_SITUACAO_PL_ABERTO);
    	        $nmTextpl = voContratoInfo::$nmAtrProcLicitatorio;
    	        $listaCamposPL = array(voProcLicitatorio::$nmAtrCd,voProcLicitatorio::$nmAtrAno, voProcLicitatorio::$nmAtrCdCPL, voProcLicitatorio::$nmAtrCdModalidade);
    	        $listaCamposPL[] = voProcLicitatorio::$nmAtrNumModalidade;
    	        $listaCamposPL = getColecaoComoStringFormatada($listaCamposPL, true);
	        ?>
	        <TR>
	        	<TH class="campoformulario" nowrap><?=getTextoHTMLTagMouseOver("Proc.Licitatorio", voMensageria::$MSG_FORMATACAO_PL)?>:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <INPUT type="text" <?=getMsgPlaceHolder("Se inexistente, digite: " . constantes::$DS_NAOINFORMADO);?> 
	            id="<?=$nmTextpl?>" name="<?=$nmTextpl?>"  value="<?php echo($textoPL);?>"
	            onBlur="formatarCamposContratacao(this.value, [<?=$listaCamposPL?>])" 
	            class="campoobrigatorio" size="50">
	        </TR>	        
			<TR>
		        <TH class="campoformulario" nowrap width="1%">P.L.:</TH>
		        <TD class="campoformulario" colspan=3>		        
		        <?php		        		        
		        echo "Ano: " . $selectExercicio->getHtmlCombo(voProcLicitatorio::$nmAtrAno,voProcLicitatorio::$nmAtrAno, $vo->ano, true, "campoobrigatorio", false, " required ");
		        ?>			            
			    Número: <INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=voProcLicitatorio::$nmAtrCd?>" name="<?=voProcLicitatorio::$nmAtrCd?>"  value="<?php echo(complementarCharAEsquerda($vo->cd, "0", 3));?>"  class="camponaoobrigatorioalinhadodireita" size="6" maxlength="5" required>
	        </TR>	        			            
	        <?php 
	       }
	       
	       $comboModalidade = new select(dominioModalidadeProcLicitatorio::getColecao());
	       $comboTipo = new select(dominioTipoProcLicitatorio::getColecao());
	       $comboCPL = new select(dominioComissaoProcLicitatorio::getColecao());
	       ?>
			<TR>
				<TH class="campoformulario" nowrap width="1%">Modalidade:</TH>
				<TD class="campoformulario" nowrap width="1%">
				<?php 
				echo $comboModalidade->getHtmlCombo(voProcLicitatorio::$nmAtrCdModalidade,voProcLicitatorio::$nmAtrCdModalidade, $vo->cdModalidade, true, "campoobrigatorio", false, " required ");
				echo " Número: "
				?>
				<INPUT type="text" onkeyup="validarCampoNumericoPositivo(this)" id="<?=voProcLicitatorio::$nmAtrNumModalidade?>" name="<?=voProcLicitatorio::$nmAtrNumModalidade?>"  value="<?php echo(complementarCharAEsquerda($vo->numModalidade, "0", 5));?>"  class="campoobrigatorio" size="6" maxlength="5" required>
				</TD>
	            <TH class="campoformulario" nowrap width="1%">Tipo:</TH>
	            <TD class="campoformulario" ><?php echo $comboTipo->getHtmlCombo(voProcLicitatorio::$nmAtrTipo,voProcLicitatorio::$nmAtrTipo, $vo->tipo, true, "campoobrigatorio", false, " required ");?>
				</TD>				
			</TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $itemNenhum = constantes::$CD_OPCAO_NENHUM;
	            $javaScript = "onClick=marcarCheckBoxesExcludentes(this, '$nmCampoCaracteristicasHtml', '$itemNenhum');";
	            $arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasPL::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasPL::getHtmlChecksBoxArray($arrayParamCarac);	             
	          	?>
				</TD>				
	        </TR>
	        
			<TR>
				<TH class="campoformulario" width="1%" nowrap>CPL:</TH>
                <TD class="campoformulario" width="1%">
                <?php echo $comboCPL->getHtmlCombo(voProcLicitatorio::$nmAtrCdCPL,voProcLicitatorio::$nmAtrCdCPL, $vo->cdCPL, true, "campoobrigatorio", false, " onChange='setCdPregoeiro();' required ");?>
				</TD>
				<TH class="campoformulario" width="1%" nowrap>Pregoeiro:</TH>
                <TD class="campoformulario" >
                     <?php
                    include_once(caminho_funcoes."pessoa/biblioteca_htmlPessoa.php");
                    echo getComboPessoaPregoeiro(voProcLicitatorio::$nmAtrCdPregoeiro, voProcLicitatorio::$nmAtrCdPregoeiro, $vo->cdPregoeiro, "camponaoobrigatorio", "required");                                        
                    ?>
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap>Data Proposta:</TH>
	            <TD class="campoformulario" colspan="3">
	            	Abertura: <INPUT type="text" 
	            	       id="<?=voProcLicitatorio::$nmAtrDtAbertura?>" 
	            	       name="<?=voProcLicitatorio::$nmAtrDtAbertura?>" 
	            			value="<?php echo(getData($vo->dtAbertura));?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10" required>
	            			
	            	|Encerramento: <INPUT type="text" 
	            	       id="<?=voProcLicitatorio::$nmAtrDhEncerramento?>" 
	            	       name="<?=voProcLicitatorio::$nmAtrDhEncerramento?>" 
	            			value="<?php echo(getDataHoraBrasil($vo->dhEncerramento));?>"
	            			oninput="mascaraDataHora(this)" 
           					onblur="verificarCampo(this)"	            			 
	            			class="camponaoobrigatorio" 
	            			size="16" 
	            			maxlength="16" required>
				</TD>
        	</TR>
			<TR>
	            <TH class="campoformulario" nowrap>Dt.Publicação.EDITAL:</TH>
	            <TD class="campoformulario" colspan="3">
	            	<INPUT type="text" 
	            	       id="<?=voProcLicitatorio::$nmAtrDtPublicacao?>" 
	            	       name="<?=voProcLicitatorio::$nmAtrDtPublicacao?>" 
	            			value="<?php echo(getData($vo->dtPublicacao));?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10" required> 
	            			* Salvo CP e CD, que não publicam editais!.
	            			** Aviso de manifestação de interesse também faz as vezes de Edital.
				</TD>
        	</TR>
        	<?php
	        $strComboHTMLFundamentoLegal = getComponenteAmparoLegal($vo);
	        $jsModalidade = "onChange=\"formataCamposContratacaoPNCP(event, '".voProcLicitatorio::$nmAtrCdModalidade."', '".voProcLicitatorio::$nmAtrIdModalidadePNCP."','".voProcLicitatorio::$nmAtrIdCriterioJulgamentoPNCP."', '".voProcLicitatorio::$nmAtrIdFundamentoLegal."');\"";
	        $strComboHTMLModalidade = getComponenteModalidade($vo, array($jsModalidade));
	        $strComboHTMLJulgamento = getComponenteDominioPNCP($vo, voProcLicitatorio::$nmAtrIdCriterioJulgamentoPNCP); 
	        ?>        	
			<TR>
				<TH class="campoformulario" width=1%>PNCP:</TH>
	            <TD class="campoformulario" colspan="3">
	            <?php
	            $linha1 = array(" |Modalidade: ", $strComboHTMLModalidade);
	            $linha2 = array(" |Crit.Julgamento: ", $strComboHTMLJulgamento);
	            $linha3 = array(" |Amparo Legal: ", $strComboHTMLFundamentoLegal);
	            echo getHTMLTABLE(array($linha1, $linha2,$linha3));
	            ?>
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap>Objeto:</TH>
	            <TD class="campoformulario" colspan="3"><textarea rows="5" cols="80" id="<?=voProcLicitatorio::$nmAtrObjeto?>" name="<?=voProcLicitatorio::$nmAtrObjeto?>" class="camponaoobrigatorio" required><?php echo($vo->objeto);?></textarea>
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap>Valor.Total:</TH>
	            <TD class="campoformulario" colspan="3"><INPUT type="text" id="<?=voProcLicitatorio::$nmAtrValor?>" name="<?=voProcLicitatorio::$nmAtrValor?>"  value="<?php echo(getMoeda($vo->valor));?>"
	            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" class="camponaoobrigatorioalinhadodireita" size="15" required>
	            </TD>
	        </TR>
			<TR>
		        <TH class="campoformulario" width="1%" nowrap>Documento:</TH>
		        <TD class="campoformulario" nowrap colspan=3>
		        	<?php
		        	echo getTextoHTMLTagMouseOver("", "Documento a ser enviado aos sistemas externos.");
		        	$chavePL = $vo->getValorChaveHTML();
		        	$idcampo = voProcLicitatorio::$ID_REQ_DADOS_DOCUMENTO; 
		        	$IDcampoAparencia = voDocumento::$nmAtrSq;
		        	$strvodoc = getComponenteHTMLManterVODOC($vo->vodoc,$idcampo, $IDcampoAparencia, $chavePL);		        	
		        	echo $strvodoc;
		        	?>
				</TD>
	        </TR>						        
			<TR>
	            <TH class="campoformulario" nowrap>Observação:</TH>
	            <TD class="campoformulario" colspan="3"><textarea rows="5" cols="80" id="<?=voProcLicitatorio::$nmAtrObservacao?>" name="<?=voProcLicitatorio::$nmAtrObservacao?>" class="camponaoobrigatorio" ><?php echo($vo->obs);?></textarea>
	            <SCRIPT language="JavaScript" type="text/javascript">
	            	colecaoIDCamposRequired = [
	            		//"<?=voProcLicitatorio::$nmAtrTipo?>",
	            		"<?=voProcLicitatorio::$nmAtrDtAbertura?>",
	            		"<?=voProcLicitatorio::$nmAtrDhEncerramento?>",
	            		//"<?=voProcLicitatorio::$nmAtrValor?>",
	            		"<?=voProcLicitatorio::$nmAtrDtPublicacao?>",	            		
	            		"<?=voProcLicitatorio::$nmAtrCdPregoeiro?>",
	            		"<?=voProcLicitatorio::$nmAtrIdFundamentoLegal?>",
	            		"<?=voSolicCompra::$nmAtrAno?>",
	            		"<?=voSolicCompra::$nmAtrCd?>",
	            		];
	            </SCRIPT>
	            <br>
	            <INPUT type="checkbox" id="checkResponsabilidade" name="checkResponsabilidade" value="" onClick="validaFormRequiredCheckBox(this, colecaoIDCamposRequired);"> 
	            *Assumo a responsabilidade de não incluir os valores obrigatórios.	            				            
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
