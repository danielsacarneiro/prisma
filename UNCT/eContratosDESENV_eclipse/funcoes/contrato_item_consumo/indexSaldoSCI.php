<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voContratoConsumoItem();

$titulo = "CONSULTAR " . $vo::getTituloJSP() . " (SALDO)";
setCabecalho($titulo);

$vocontrato = new vocontrato();
$vocontrato->anoContrato = 2022;
$vocontrato->cdContrato = 27;
$vocontrato->tipo = 'P';

$filtro  = new filtroConsultarContratoConsumoItemSaldo(false, true);
$vocontratofiltro = $filtro->voContratoEvento->vocontrato;
//$filtro  = new filtroManterContratoConsumoItem();
$filtro->voPrincipal = $vo;
$filtro->isConsultaSaldoSCI = true;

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

$filtro->isConsultaSaldo = true;
$filtro->cdAtrOrdenacao = null;

if(!isAtributoValido($filtro->inConsultaPorSolucao)){
	$filtro->inConsultaPorSolucao = constantes::$CD_NAO;
}

$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

//$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro, true);
$isFuncaoListar = $vo->getArrayAtributosFiltroListar($filtro, false, true);
//echo "listar $isFuncaoListar";


$dbprocesso = $vo->dbprocesso;
if($isConsultaPorSolucao){
	$colecao = $dbprocesso->consultarTelaConsultaFiltroSaldoPorProjeto($filtro);
}else{
	//$dbprocesso = new dbContratoConsumoItem();
	$colecao = $dbprocesso->consultarTelaConsultaFiltroSaldoSCIAtual($filtro);
}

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
	  
<FORM name="frm_principal" method="post" action="indexSaldoSCI.php?consultar=S">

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
				echo " |Tp.Doc.: ". $combo->getHtmlCombo(voContratoConsumoItem::$nmAtrTpDoc, voContratoConsumoItem::$nmAtrTpDoc, $filtro->tpDocConsumo, true, "camponaoobrigatorio", false, " required ");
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
                  //$filtro = new filtroManterContratoConsumoItem();                  
                  $labelAgrupado = "Cd.Efisco";
                  if($isConsultaPorSolucao){
                  	$labelAgrupado = "Projeto";                  	
                  }else{
                  	$titulogeral = "<TH class='headertabeladados' width='1%' nowrap rowspan=2>Vl.Unit</TH>
			                    <TH class='headertabeladados' width='1%'' nowrap rowspan=2>Fator</TH>
			                    <TH class='headertabeladados' width='1%' nowrap rowspan=2>Qtd.Original</TH>                    
			                    <TH class='headertabeladados' width='1%' nowrap rowspan=2>Vl.Original</TH>";
		
                  	
                  	$tituloSaldo = "<TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=2>Saldo Contrato</TH>"; 
                  	$tituloSaldoColuna =        "<TH class='headertabeladados' width='1%' nowrap>QTD</TH>
                    							<TH class='headertabeladados' width='1%' nowrap>Valor</TH>";                
                  	
                  }
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%" rowspan=2>Sq.Hist</TH>
                  <?php 
                  }
                  ?>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Lote</TH>                                        
					<TH class="headertabeladados" width="1%" nowrap rowspan=2>Tipo</TH>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Contrato</TH>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Area</TH>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2><?=$labelAgrupado?></TH>
                    <TH class="headertabeladados" width="1%" nowrap rowspan=2>Item</TH>
                    <TH class="headertabeladados" width="80%" nowrap rowspan=2>Descrição</TH>                    
                    <?=$titulogeral?>
                    <TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=2>Consumo</TH>
                  	<?=$tituloSaldo?>                    
                </TR>
                <TR>
                    <TH class="headertabeladados" width="1%" nowrap>QTD</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Valor</TH>
                    <?=$tituloSaldoColuna?>                    
                </TR>
                
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=15+1;
                if($isHistorico){
                	$colspan++;
                }
                
                $saldoqtd = 0;
                $saldovalor = 0;
                for ($i=0;$i<$tamanho;$i++) {
                	
                	//as duas variaveis abaixo sao usadas ao final, em hipotese especifica
                		$qtdConsumoanterior = $qtdConsumo;
                		$vlConsumoanterior = $vlConsumo;
                	
                		$registro = $colecao[$i];
                		$voAtualContratoConsumo = new voContratoConsumoItem();
                		$voAtualContratoConsumo->getDadosBanco($registro);
                		
                		$voAtualcontratoev = new voContratoEvento();
                		$voAtualcontratoev->getDadosBanco($registro);
                		
                		$voAtual = new voContratoEventoItem();
                        $voAtual->getDadosBanco($registro);  
                                                
                        $vocontratoAtual = $voAtualcontratoev->vocontrato;
                        //$vocontratoAtual->getDadosBanco($registro);
                        $empresa = $registro[vopessoa::$nmAtrNome];
                        $contrato = $vocontratoAtual->getCodigoContratoFormatado(true,true);
                        if(isAtributoValido($empresa)){
                        	$contrato .= ": ".$empresa;
                        }  
                        
                        $dsCaracteristicas = $vocontratoAtual->inCaracteristicas;
                        $dsCaracteristicas = dominioCaracteristicasContrato::getDescricaoColecaoChave($dsCaracteristicas, false, dominioCaracteristicasContrato::getColecaoConsulta());
                        
                        $tipo = $voAtualcontratoev->tp;
                        $tipo = getTextoHTMLDestacado(dominioTipoContratoEvento::getDescricao($tipo), dominioTipoContratoEvento::getCorTipoEvento($tipo), false);
                        
                        $qtdConsumo = $registro[filtroManterContratoConsumoItem::$nmColQtdTotal];
                        $vlConsumo = $registro[filtroManterContratoConsumoItem::$nmColVlConsumoTotal];                        
                        if($isConsultaPorSolucao){
	                        $qtdConsumo = $registro[voContratoConsumoItem::$nmAtrQtd];
	                        $vlConsumo = $registro[voContratoConsumoItem::$nmAtrVlConsumo];
                        }
                        
                        $cdEfisco = $vlAgrupado = $voAtual->cdItem;
                        //QTD E VALOR ORIGINAL SOFREM ALTERACOES CONSIDERANDO O VL ORIGINAL PRA CADA AREA, GUARDADO EM TEMPO DE EXECUCAO, CONFORME CONTRATO
                        //$qtdOriginal = $voAtual->qtd;
                        $qtdOriginal = $registro[filtroManterContratoConsumoItem::$nmColQtdOriginalArea];                        
                        //$vlOriginal = $voAtual->vlItem;
                        $vlOriginal = $registro[filtroManterContratoConsumoItem::$nmColVlOriginalArea];
                        
                        $area = $registro[voContratoEventoItem::$nmAtrSqLote];
                        $classTabelaDadosArea = "tabeladados";
                        if(isAtributoValido($area)){
	                        if($area == dominioAreaSEFAZ::$IN_AREA_MEIO){
	                        	$classTabelaDadosArea = "tabeladadosdestacadoazulclaro";
	                        }else{
	                        	$classTabelaDadosArea = "tabeladadosdestacadovermelhoclaro";
	                        }
                        }
                        
                        //varDumpAdmin($qtdConsumo);
                        $qtdSaldo = $qtdOriginal - $qtdConsumo;
                        //$qtdSaldo = $registro[filtroManterContratoConsumoItem::$nmColSALDOQtdTotal];
                        
                        $vlSaldo = $vlOriginal - $vlConsumo;
                        //$vlSaldo = $registro[filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal];
                        
                        $nmclasscelula = "tabeladados";
                        
                        $nmclasscelulaazul = "tabeladadosdestacadoazul";
                        if(floatval($vlSaldo) == 0){
                        	$nmclasscelula = "tabeladadosdestacado";
                        }else if(floatval($vlSaldo) < 0){
                        	$nmclasscelula = "tabeladadosdestacadovermelho";
                        }else{
                        	$nmclasscelula = "tabeladadosdestacadoazul";
                        }                        
                        
                        $saldoqtd += $qtdSaldo;
                        $saldovalor += $vlSaldo;
                        
                        //$saldoqtd += $registro[filtroManterContratoConsumoItem::$nmColSALDOQtdTotal];
                        //$saldovalor += $registro[filtroManterContratoConsumoItem::$nmColSALDOVlConsumoTotal];
                        
                        $totalQTDconsumo += $qtdConsumo;
                        $totalVLconsumo += $vlConsumo; 
                        
                        $totalQTDOriginal += $qtdOriginal;
                        $totalVLOriginal += $vlOriginal;                                                
                        
                        $sqlote = getTextoHTMLNegrito(complementarZerosAEsquerda($voAtual->sqLote));
                        $classvloriginal = "tabeladadosdestacado";
                        if($isConsultaPorSolucao){
                        	$vlAgrupado = dominioProjetosCentralIT::getDescricao($registro[voContratoConsumoItem::$nmAtrCdItemNivel2]);
                        	$sqlote = null;
                        	
                        	$totalqtdprojeto += $registro[voContratoConsumoItem::$nmAtrQtd];
                        	$totalvalorprojeto += $registro[voContratoConsumoItem::$nmAtrVlConsumo];                        	
                        	 
                        }else{
                        	$celulageral = "<TD class='tabeladados' width='1%' nowrap>". getMoeda($voAtual->vlUnitario,4) . "</TD>
						                    <TD class='tabeladados' width='1%' nowrap>". getMoeda($voAtual->fator) . "</TD>
						                    <TD class='$classvloriginal' width='1%' nowrap>". getMoeda($qtdOriginal) . "</TD>                    
						                    <TD class='$classvloriginal' width='1%' nowrap>". getMoeda($vlOriginal) . "</TD>";
                        	
                        	$celulasSaldo = "<TD class='$nmclasscelula' width='1%' nowrap>".getMoeda($qtdSaldo) ."</TD>
                        	                    <TD class='$nmclasscelula' width='1%' nowrap>". getMoeda($vlSaldo) . "</TD>";                        	                        	
                        }                                                
                ?>
                <TR class="dados">
                    <TD class="tabeladados">                    
                    <?php echo getHTMLCheckBoxConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][voContratoEvento::$nmAtrSqHist], "0", TAMANHO_CODIGOS);?></TD>
                  <?php 
                  }
                  ?>                    
                    <TD class="tabeladados" width="1%" nowrap><?=$sqlote;?></TD>                    
                    <TD class="tabeladados" width="1%" nowrap><?php echo $tipo;?></TD>
                    <TD class="tabeladados" nowrap><?php echo $contrato;?></TD>
                    <TD class="<?=$classTabelaDadosArea?>" nowrap><?=dominioAreaSEFAZ::getDescricao($area);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getTextoHTMLNegrito($vlAgrupado);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getTextoHTMLNegrito(dominioItemEfiscoCentralIT::getCdItemARP($cdEfisco));?></TD>
                    <TD class="tabeladados" width="1%" ><?=dominioItemEfiscoCentralIT::getDsItemARP($cdEfisco);?></TD>
                    <?=$celulageral?>
                    <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($qtdConsumo);?></TD>
                    <TD class="<?=$nmclasscelulaazul?>" width="1%" nowrap><?=getMoeda($vlConsumo);?></TD>
                    <?=$celulasSaldo?>                                        
                </TR>					
                <?php
				}	
				
				if(!$isConsultaPorSolucao){				
					//varDumpAdmin($saldoqtd);
					$arraytotaisauxiliar[] = $totalQTDOriginal;
					$arraytotaisauxiliar[] = $totalVLOriginal;
					$arraytotaisauxiliar[] = $totalQTDconsumo;
					$arraytotaisauxiliar[] = $totalVLconsumo;
					$arraytotaisauxiliar[] = $saldoqtd;
					$arraytotaisauxiliar[] = $saldovalor;
					
					//varDumpAdmin($arraytotaisauxiliar);
					//echo "TESTE1";					
					$html = $filtro->getHTMLColunasTotalizadoresGeral($colspan, $arraytotaisauxiliar);
					
					try{
						$arrayOSNaoFaturada = getArrayVlOSNaoFaturadas(true, $filtro);
						//varDumpAdmin($arrayOSNaoFaturada);
						if($arrayOSNaoFaturada != null){
							$arraySaldoContrato[] = $saldoqtd - $arrayOSNaoFaturada[0]; 
							$arraySaldoContrato[] = $saldovalor - $arrayOSNaoFaturada[1];
							//($colspan, $arrayTotalizadores, $nmclass = "totalizadortabeladadosalinhadodireita", $titulo="TOTAL"){
							$html .= $filtro->getHTMLColunasTotalizadoresGeral($colspan, $arrayOSNaoFaturada, "totalizadortabeladadosalinhadodireita", getTextoHTMLDestaqueAmarelo("TOTAL OS´s NÃO FATURADAs"), "getTextoHTMLDestaqueAmarelo");
							if($filtro->tpDocConsumo == dominioTpDocConsumo::$CD_DOC_FATURA){
								$html .= $filtro->getHTMLColunasTotalizadoresGeral($colspan, $arraySaldoContrato, "totalizadortabeladadosalinhadodireita"
										, getTextoHTMLDestaqueAmarelo("SALDO CONTRATO (reduzido pelas pendências da vigência anterior)"), "getTextoHTMLDestaqueAmarelo");
							}
							//$html .= "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap colspan=$colspan> TOTAL CONTRATO: Qtd. ". getMoeda($saldoqtd+$totalQTDconsumo) ." Vl. ". getMoeda($saldovalor+$totalVLconsumo) ."</TD>";
						}
					}catch(Exception $ex){
						if(isUsuarioAdmin()){
							throw $ex;
						}
					}
						
					echo $html; 
				}else{					
					//retirou os 2 totalizadores do saldo
					$arraytotaisauxiliar[] = $totalqtdprojeto;
					$arraytotaisauxiliar[] = $totalvalorprojeto;
					$colspan = $colspan -6;					
					
					echo $filtro->getHTMLColunasTotalizadores($colspan, null, "totalizadortabeladadosalinhadodireita", $arraytotaisauxiliar);					
				}	
				
				echo "<TD class='totalizadortabeladadosalinhadodireita width='1%' nowrap colspan=$colspan> TOTAL CONTRATO: Qtd. ". getMoeda($saldoqtd+$totalQTDconsumo) ." Vl. ". getMoeda($saldovalor+$totalVLconsumo) ."</TD>";				
								
				//ABAIXO EH TESTE...IGNORAR
				if($paginacao != null){	
					$html =" <TR><TD class='tabeladadosalinhadocentro' colspan=$colspan>".$paginacao->criarLinkPaginacaoGET(true) . "</TD></TR>";
					echo $html;
				}
				//como nao tem paginacao, fica no formato abaixo
                ?>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s): <?=$i?></TD>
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
