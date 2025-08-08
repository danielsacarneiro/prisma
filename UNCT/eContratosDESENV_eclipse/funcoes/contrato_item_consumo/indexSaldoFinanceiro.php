<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voContratoConsumoItem();

$titulo = "CONSULTAR SALDO FINANCEIRO " . $vo->getTituloJSP();
setCabecalho($titulo);

$vocontrato = new vocontrato();
$vocontrato->anoContrato = 2022;
$vocontrato->cdContrato = 27;
$vocontrato->tipo = 'P';

$filtro  = new filtroConsultarSaldoFinanceiroContratoConsumo(false, true);
$vocontratofiltro = $filtro->voContratoEvento->vocontrato;

$filtro->voPrincipal = $vo;

$filtro = filtroManter::verificaFiltroSessao($filtro);

$isConsultaPorSolucao = getAtributoComoBooleano(getAtributoHTMLGETouPOST($filtro::$ID_REQ_InConsultaPorSolucao));

$vocontratoevento = $filtro->voContratoEvento;
if($vocontratoevento == null){
	$vocontratoevento = new voContratoEvento();
}
$vocontratoevento->vocontrato = $vocontrato;

$vocontrato->cdEspecie = $vocontratofiltro->cdEspecie;
$vocontrato->sqEspecie = $vocontratofiltro->sqEspecie;

$filtro->voContratoEvento = $vocontratoevento;

//$filtro->isConsultaSaldo = true;
//$filtro->cdAtrOrdenacao = null;
//varDumpAdmin($filtro->cdAtrOrdenacao);

if(!isAtributoValido($filtro->inConsultaPorSolucao)){
	$filtro->inConsultaPorSolucao = constantes::$CD_NAO;
}

$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico;

//$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro, true);
$isFuncaoListar = $vo->getArrayAtributosFiltroListar($filtro, false, true);
//echo "listar $isFuncaoListar";

$filtro->tpDocConsumo = dominioTpDocConsumo::getColecaoComposicaoSaldoFinanceiro();

$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarTelaConsultaFiltroSaldo($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$idCampoCarac = voContratoConsumoItem::$nmAtrInCaracteristicas;
$nmCampoCarac = $idCampoCarac ."[]";

?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function detalhar(isExcluir) {

	if(!isApenasUmCheckBoxSelecionado("rdb_consulta"))
		return;

	var funcao = "<?=constantes::$CD_FUNCAO_LISTAR?>";
    /*if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";*/
    	
    var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];        	
	//location.href="<?=getLinkManter("index.php")?>&chave=" + chave + "&funcao=" + funcao;
	//alert(chave);
	var link ="<?=getLinkManter("index.php")?>&chave=" + chave + "&funcao=" + funcao;
	abrirJanelaAuxiliar(link,true, false, false);
}

function excluir() {
	if(isApenasUmCheckBoxSelecionado("rdb_consulta", true)){
		detalhar(true);
	}else{
		excluirVarios();
	}
}

function excluirVarios() {

	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
	
	var funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR_VARIOS?>";	
	var chave = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);

	//alert("Implementar Funcao." + chave);
	if(confirm("<?=voMensageria::$MSG_CONFIRMACAO_EXCLUSAO_VARIOS?>")){
		//consultar vai como S porque, para excluir varios, eh preciso ter consultado antes
		location.href="confirmar.php?funcao=" + funcao + "&chave=" + chave;
	}	
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
	//location.href="manter.php?funcao=<?=constantes::$CD_FUNCAO_INCLUIR?>";
}

function alterar() {
	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }
    ?>
    var chave = document.frm_principal.rdb_consulta.value;
    //alert(chave);
    location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function transferirDadosEvento(sq, ano, cd, tp, cdEspecie, sqEspecie){
	var campoAnoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>;
	var campoCdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>;
	var campoTipoContrato = document.frm_principal.<?=vocontrato::$nmAtrTipoContrato?>;
	var campoCdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>;
	var campoSqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>;
	var campoSqEvento = document.frm_principal.<?=voContratoEvento::$nmAtrTp?>;

	campoAnoContrato.value = ano;
	campoCdContrato.value = completarNumeroComZerosEsquerda(cd,3);
	campoTipoContrato.value = tp;
	campoCdEspecie.value = cdEspecie;
	campoSqEspecie.value = sqEspecie;
	campoSqEvento.value = sq;
}

function selecionar() {
	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
		
	if (window.opener != null) {
		var str = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);
		//alert(str);						
		window.opener.transferirDadosEventoItens(str);
		window.close();
	}
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina($vo::getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="indexSaldoFinanceiro.php?consultar=S">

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
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        ?>
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	            
	            $pArray = array($vocontrato,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		false,
	            		true,
	            		false,
	            		null,	            		
	            		null);
	             
	            getContratoEntradaArrayGenerico($pArray);
	            echo getTextoHTMLDestacado("O termo exibido é aquele cuja configuração contratual é a atual.");
				?>
				</TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Evento:</TH>
	            <TD class="campoformulario" colspan=3>
				<?php                        
				$combo = new select(dominioCaracteristicasContrato::getColecao());
				echo "Tipo: ". $combo->getHtmlCombo(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, $filtro->voContratoEvento->tp, true, "camponaoobrigatorio", false, "");
				echo " |Sq.: ".getInputText(voContratoEvento::$nmAtrSq, voContratoEvento::$nmAtrSq, complementarCharAEsquerda($filtro->voContratoEvento->sq, "0", 3), "camponaoobrigatorio", 3);
				
				$combo = new select(dominioAreaSEFAZ::getColecao());
				echo " |Área: ". $combo->getHtmlCombo(voContratoConsumoItem::$nmAtrInArea, voContratoConsumoItem::$nmAtrInArea, $filtro->inArea, true, "camponaoobrigatorio"
						, false, " onChange=\"getElementByIdValido('".voContratoEventoItem::$nmAtrSqLote."').value=this.value;\"");				
				
				$combo = new select(dominioTpDocConsumo::getColecao());
				echo " |Num.: ".getInputText(voContratoConsumoItem::$nmAtrNumDoc, voContratoConsumoItem::$nmAtrNumDoc, complementarCharAEsquerda($filtro->numDoc, "0", 3), "camponaoobrigatorio", 3);
				echo " |Id.Doc.SEI.: ".getInputText(voContratoConsumoItem::$nmAtrIdDocSEI, voContratoConsumoItem::$nmAtrIdDocSEI, $filtro->IdDocSEI, "camponaoobrigatorio", 10);				
								
				?>
				</TD>				
	        </TR>	        
	        <TR>
	        <?php
            include_once(caminho_util. "dominioSimNao.php");
            $comboSimNao = new select(dominioSimNao::getColecao());            
            ?>
				<TH class="campoformulario" nowrap width="1%">Item:</TH>
	            <TD class="campoformulario" colspan=3>
	            Cd.Efisco: <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrCdItem?>" name="<?=voContratoEventoItem::$nmAtrCdItem?>"  
	            value="<?php echo($filtro->cdItem);?>" 
	            class="camponaoobrigatorio" size="12"
	            onkeyup="validarCampoNumericoPositivo(this);"
	            >
	            | Lote: <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrSqLote?>" name="<?=voContratoEventoItem::$nmAtrSqLote?>"  
	            value="<?php echo($filtro->sqLote);?>" 
	            class="camponaoobrigatorio" size="3"
	            onkeyup="validarCampoNumericoPositivo(this);"
	            >
	            
	            | Dt.Efeitos: 
	            <?php 
	            $idTextDtEfeitos = voContratoEvento::$nmAtrDtReferencia;
	            echo getInputTextData($idTextDtEfeitos, $idTextDtEfeitos, $filtro->voContratoEvento->dtReferencia);
	            
	            echo "| Saldo.Negativo: " . $comboSimNao->getHtmlCombo(filtroManterContratoConsumoItem::$ID_REQ_InSaldoNegativo,
	            		filtroManterContratoConsumoItem::$ID_REQ_InSaldoNegativo,
	            		$filtro->inSaldoNegativo, true, "camponaoobrigatorio", false, " ");
	            
	            $comboCentralit = new select(dominioProjetosCentralIT::getColecao());
	            echo "| Projetos: ". $comboCentralit->getHtmlCombo(voContratoConsumoItem::$nmAtrCdItemNivel2, voContratoConsumoItem::$nmAtrCdItemNivel2, $filtro->cdItemNivel2, true, "camponaoobrigatorio", false, "");	             
	            
	            echo "| Exibir por Projeto?: " . $comboSimNao->getHtmlCombo(filtroManterContratoConsumoItem::$ID_REQ_InConsultaPorSolucao,
	            		filtroManterContratoConsumoItem::$ID_REQ_InConsultaPorSolucao,
	            		$filtro->inConsultaPorSolucao, false, "camponaoobrigatorio", false, " ");	
	            
	            $arrayParamCarac = array($nmCampoCarac, $filtro->inCaracteristicas, null, 1, false, "", false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasContratoConsumo::getHtmlChecksBoxArray($arrayParamCarac);
	             
	            ?> 
	            </TD>                        
        	</TR>        	        	        	        
       <?php
        //$comboOrdenacao = new select(voContratoEvento::getAtributosOrdenacao($cdHistorico));        
        //echo getComponenteConsultaFiltro($comboOrdenacao, false, $filtro);
        echo getComponenteConsultaFiltro($vo->temTabHistorico, $filtro);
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
                  <TH class="headertabeladadosalinhadocentro" width="1%" rowspan=2><?=getXGridConsulta("rdb_consulta", true)?></TH>
                    <?php 
                    if(!$isConsultaPorSolucao){
                    ?>                                        
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Area</TH>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Efisco</TH>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Item</TH>
                    <TH class="headertabeladados" width="80%" nowrap rowspan=2>Descrição</TH>                    
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Qtd.3TA</TH>
                    <TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=2>Consumo</TH>
                    <TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=2>Saldo</TH>                    
                    <TR>
                    <TH class="headertabeladados" width="1%" nowrap>QTD</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Valor</TH>
                    <TH class="headertabeladados" width="1%" nowrap>QTD</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Valor</TH>                    
                    <?php 
                    }else{
                    ?>                    
                    <TH class="headertabeladados" width="90%" nowrap rowspan=2>Projeto</TH>
                    <TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=2>Consumo</TH>                    
                    <TR>
                    <TH class="headertabeladados" width="1%" nowrap>QTD</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Valor</TH>
                    <?php 
                    }
                    ?>                                                            
                </TR>
                
                <?php
                
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                       $tamanho = 0;
                            
                $colspan = 6;
                if($isConsultaPorSolucao){
                	$colspan = 2;
                }
                
                for ($i=0;$i<$tamanho;$i++) {
                	
                	$registro = $colecao[$i];
                	//as duas variaveis abaixo sao usadas ao final, em hipotese especifica
                		$qtdConsumo = $registro[voContratoConsumoItem::$nmAtrQtd];                		
                		$vlConsumo = $registro[voContratoConsumoItem::$nmAtrVlConsumo];
                		
                		$qtdOriginal = $registro[voContratoQTDCentralIT::$nmAtrQtd];
                		$vlOriginal = $registro[voContratoQTDCentralIT::$nmAtrVL];
                		
                		$qtdsaldo = subtrair($qtdOriginal ,$qtdConsumo);
                		$vlsaldo = subtrair($vlOriginal,$vlConsumo);                		
                		
                		$qtdConsumoTotal += $qtdConsumo; 
                		$vlConsumoTotal += $vlConsumo;
                		$qtdsaldoTotal += $qtdsaldo;
                		$vlsaldoTotal += $vlsaldo;
                		                		
                        $cdEfisco = $registro[voContratoEventoItem::$nmAtrCdItem];
                        //echoo($qtdOriginal . " " . $vlOriginal);
                        $area = $registro[voContratoConsumoItem::$nmAtrInArea];
                        $areads = dominioAreaSEFAZ::getDescricao($area);
                        
                        $classTabelaDadosArea = "tabeladados";
                        if(isAtributoValido($area)){
	                        if($area == dominioAreaSEFAZ::$IN_AREA_MEIO){
	                        	$classTabelaDadosArea = "tabeladadosdestacadoazulclaro";
	                        }else{
	                        	$classTabelaDadosArea = "tabeladadosdestacadovermelhoclaro";
	                        }
                        }
                        
                        $nmclasscelula = "tabeladados";
                        
                        $nmclasscelulaazul = "tabeladadosdestacadoazul";
                        if(floatval($qtdsaldo) == 0){
                        	$nmclasscelula = "tabeladadosdestacado";
                        }else if(floatval($qtdsaldo) < 0){
                        	$nmclasscelula = "tabeladadosdestacadovermelho";
                        }else{
                        	$nmclasscelula = "tabeladadosdestacadoazul";
                        }
                ?>
                <TR class="dados">
                    <TD class="tabeladados">                    
                    <?php echo getHTMLCheckBoxConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>				
                    </TD>
                    <?php 
                    if(!$isConsultaPorSolucao){
                    ?>                    
                    <TD class="<?=$classTabelaDadosArea?>" width="1%" nowrap><?=$areads;?></TD>                                        
                    <TD class="tabeladados" width="1%" nowrap><?=$cdEfisco;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getTextoHTMLNegrito(dominioItemEfiscoCentralIT::getCdItemARP($cdEfisco));?></TD>
                    <TD class="tabeladados" width="1%" ><?=dominioItemEfiscoCentralIT::getDsItemARP($cdEfisco);?></TD>
                    
                    <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($qtdOriginal);?></TD>
                    <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($qtdConsumo);?></TD>
                    <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($vlConsumo);?></TD>
                    
                    <TD class="<?=$nmclasscelula?>" width="1%" nowrap><?=getMoeda($qtdsaldo);?></TD>
                    <TD class="<?=$nmclasscelula?>" width="1%" nowrap><?=getMoeda($vlsaldo);?></TD>
                    <?php 
                   }else{
                   ?>
                   <TD class="<?=$classTabelaDadosArea?>" width="1%" nowrap><?=dominioProjetosCentralIT::getDescricao($cdEfisco);?></TD>                                        
                   <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($qtdConsumo);?></TD>
                   <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($vlConsumo);?></TD>                    		                    
                    <?php                    		                    		
                	}
                    ?>                                                            
                </TR>					
                <?php
				}
	
				//como nao tem paginacao, fica no formato abaixo				
				echo "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap colspan=$colspan> TOTAL </TD>";								
				echo "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap >".getMoeda($qtdConsumoTotal)."</TD>";
				echo "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap >".getMoeda($vlConsumoTotal)."</TD>";
				
				$colspantotal = 10; 
				if(!$isConsultaPorSolucao){
					echo "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap >".getMoeda($qtdsaldoTotal)."</TD>";
					echo "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap >".getMoeda($vlsaldoTotal)."</TD>";					
				}
                ?>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspantotal?>>Total de registro(s): <?=$i?></TD>
                </TR>	
                
                <?php
                
                //old
                /*$vlSaldoProfiscoDFA = 920564.41;
                $vlSaldoProfiscoSCI = 795618.74;
                $vlSaldoTesouro = 919845.04;*/
                
                $vlSaldoProfiscoDFA = voContratoQTDCentralIT::getVlFonteProfiscoPorArea(dominioAreaSEFAZ::$IN_AREA_FIM);
                $vlSaldoProfiscoSCI = voContratoQTDCentralIT::getVlFonteProfiscoPorArea(dominioAreaSEFAZ::$IN_AREA_MEIO);
                $vlSaldoTesouro = voContratoQTDCentralIT::getVlFonteTesouroUnificado();                
                $vlSaldoProfisco = $vlSaldoProfiscoDFA + $vlSaldoProfiscoSCI;
                                        
                $caracteristicas = $filtro->inCaracteristicas;
                //varDumpAdmin($caracteristicas);
                //$filtro = new filtroConsultarSaldoFinanceiroContratoConsumo();
                $isProfisco = existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, $caracteristicas);
                $isTesouro = existeItemNoArrayOuString(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, $caracteristicas);  
                $isnenhum = !$isTesouro && !$isProfisco;
                $isambos = $isTesouro && $isProfisco;
                foreach ($colecao as $registro) {
                            //varDumpAdmin($registro);
                            $inarea = $registro[voContratoConsumoItem::$nmAtrInArea];
                            $valor = $registro[voContratoConsumoItem::$nmAtrVlConsumo];
                            if($inarea == dominioAreaSEFAZ::$IN_AREA_FIM){
                                $vlAreaFIM += $valor;
                            }else if($inarea == dominioAreaSEFAZ::$IN_AREA_MEIO){
                                $vlAreaMEIO += $valor;
                            }
                }
                        
                $espaco = "&nbsp;&nbsp;";
                $arrayBidimensionalLinhaXCelula[] = array("CONSUMO", "-");
                $arrayBidimensionalLinhaXCelula[] = array("DFA:", $espaco. getMoeda($vlAreaFIM));
                $arrayBidimensionalLinhaXCelula[] = array("SCI:", $espaco. getMoeda($vlAreaMEIO));
                $arrayBidimensionalLinhaXCelula[] = array("DISPONIBILIZADO", "-");
                if($isnenhum){
                    $SaldoTotal = $vlSaldoProfisco + $vlSaldoTesouro - $vlAreaFIM - $vlAreaMEIO;
                    $arrayBidimensionalLinhaXCelula[] = array("Saldo:", $espaco. getMoeda($SaldoTotal));
                }else{
                    if($isTesouro){
                        $arrayBidimensionalLinhaXCelula[] = array("Total Tesouro:",  $espaco. getMoeda($vlSaldoTesouro));
                        $arrayBidimensionalLinhaXCelula[] = array("SALDO TESOURO", "-");
                        $SaldoTesouro = $vlSaldoTesouro - $vlAreaFIM - $vlAreaMEIO;
                        $arrayBidimensionalLinhaXCelula[] = array("Saldo:", $espaco. getMoeda($SaldoTesouro));
                    }
                                            
                    if($isProfisco){
                        $arrayBidimensionalLinhaXCelula[] = array("Profisco DFA:", $espaco. getMoeda($vlSaldoProfiscoDFA));
                        $arrayBidimensionalLinhaXCelula[] = array("Profisco SCI:", $espaco. getMoeda($vlSaldoProfiscoSCI));
                        $arrayBidimensionalLinhaXCelula[] = array("Total Profisco:",  $espaco. getMoeda($vlSaldoProfisco));
                        
                        $arrayBidimensionalLinhaXCelula[] = array("SALDO PROFISCO", "-");
                        $SaldoProfiscoDFA = $vlSaldoProfiscoDFA - $vlAreaFIM;
                        $SaldoProfiscoSCI = $vlSaldoProfiscoSCI - $vlAreaMEIO;
                        $SaldoProfisco= $vlSaldoProfisco - $vlAreaMEIO - $vlAreaFIM;
                        $arrayBidimensionalLinhaXCelula[] = array("DFA:", $espaco. getMoeda($SaldoProfiscoDFA));
                        $arrayBidimensionalLinhaXCelula[] = array("SCI:", $espaco. getMoeda($SaldoProfiscoSCI));
                        $arrayBidimensionalLinhaXCelula[] = array("Saldo TOTAL:", $espaco. getMoeda($SaldoProfisco));
                    }
                }
                
                $colspantable = $colspan + 4;
                if(!$isambos){                    
                $tabela = getHTMLTABLE($arrayBidimensionalLinhaXCelula);
                echo "<TR><TH class='' colspan=$colspantable>$tabela</TH></TR>";
                }else{
                    echo "ESCOLHA O TIPO DA FONTE";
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
                            <?php 
                            echo getBotoesRodape();
                            ?>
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
