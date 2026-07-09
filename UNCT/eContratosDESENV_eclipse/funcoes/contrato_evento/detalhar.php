<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_util."dominioSetor.php");
include_once(caminho_vos."dbDocumento.php");

try{
//inicia os parametros
inicio();
$vo = new voContratoEvento();

	$vo->getVOExplodeChave();
	$dbprocesso = $vo->dbprocesso;
	
	//detalhamento normal
	$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
	$vo->getDadosBanco($colecao);
	putObjetoSessao($vo->getNmTabela(), $vo);	

	$voconsulta = clone $vo;
	
	$voconsulta->dtReferencia = null;
	$colecao = getColecaoContratoItens($voconsulta);

//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";

$nmFuncao = "DETALHAR ";

$titulo = $vo::getTituloJSP();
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

$idCampoTotal = "idCampoTotalSimulacao";
$idCampoPercentualTotal = "idCampoPercentualTotalSimulacao";

$array = getArrayHTMLInfoTermoNaoNumerado($vo);
$istermonaonumerado = $array[0];
$classLinha = $array[1];
if($istermonaonumerado){
	$alertaTermoNaoNumerado = getLinhaHTML(array(getTextoHTMLNegrito("*".vocontrato::$DS_TERMO_NAO_NUMERADO)),$classLinha,4);
}
?>

<!DOCTYPE html>
<HEAD>
<?=setTituloPagina($vo->getTituloJSP())?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function cancelar() {
	//history.back();
	/*lupa = document.frm_principal.lupa.value;	
	location.href="index.php?consultar=S&lupa="+ lupa;*/

	location.href="<?=getLinkRetornoConsulta()?>";	
}

function setValorPercentual(pVlOriginal, pNmCampoVlAlterado, pNmCampoPercentual) {
	var campoVlAlterado = getElementByIdValido(pNmCampoVlAlterado);
	var campoPercentual = getElementByIdValido(pNmCampoPercentual);

	var campoIdTotalSimu = getElementByIdValido("<?=$idCampoTotal?>");
	var campoIdPercTotalSimu = getElementByIdValido("<?=$idCampoPercentualTotal?>");
	
	var vlTotal = getValorCampoMoedaComoNumeroValido(campoIdTotalSimu);
	var vlTotalPerc = getValorCampoMoedaComoNumeroValido(campoIdPercTotalSimu);

	var vlAlterado = getValorCampoMoedaComoNumeroValido(campoVlAlterado);
	var vlDiferenca = vlAlterado-pVlOriginal;
	var vlPerc = eval(100*(vlDiferenca)/pVlOriginal);
	
	if(!isNaN(vlPerc)){
		setValorCampoMoedaComSeparadorMilhar(campoPercentual, vlPerc, 2);

		var vlTotalAlterado = vlTotal + vlDiferenca;
		var vlTotalPerc = vlTotalPerc + eval(100*(vlDiferenca)/vlTotal);
		//alert("vl alterado:"+vlAlterado + "|vl original: " + pVlOriginal);
		setValorCampoMoedaComSeparadorMilhar(campoIdTotalSimu, vlTotalAlterado, 2);
		setValorCampoMoedaComSeparadorMilhar(campoIdPercTotalSimu, vlTotalPerc, 2);
	}else{
		campoPercentual.value="Erro";
	}
}

function confirmar() {
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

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
            <?=$alertaTermoNaoNumerado?>
			<TR>
	            <TH class="campoformulario" colspan=4>
	            <div id="<?=voContratoEventoItem::$NmDivDadosContratoEvento?>">
				<?php		
				echo getDadosContratoEvento(null, $vo, false);
								
				if (is_array($colecao))
					$tamanho = sizeof($colecao);
					else
						$tamanho = 0;				
				?>
                </div>	            
	            </TH>
	          </TR>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">
	<?php
	$vocontrato = clone $vo->vocontrato;
	$voeventoanterior = new voContratoEvento();

	$colecaoanterior = getContratoEventoTermoAnterior($vo, true, false, true);
	
	if(!isColecaoVazia($colecaoanterior)){ 
		foreach ($colecaoanterior as $registrobanco){
			$votemp = new voContratoEvento();
			$votemp->getDadosBanco($registrobanco);
			//varDumpAdmin($votemp->toString());
			if($votemp->sq < $vo->sq){
				break;
				//varDumpAdmin("break");
			}			
		}
		
	/*$registroanterior = $colecaoanterior[0];
	 $voeventoanterior->getDadosBanco($registroanterior);*/
	$voeventoanterior = $votemp;
	$voeventoanterior->dtReferencia = getData($voeventoanterior->dtReferencia);
	$arrayeventotermoanterior = getArrayColecaoVOItensContratoAtualizadoPorEvento($voeventoanterior);
	$colecaoItensTermAnterior = $arrayeventotermoanterior[0];
	$vltermoanterior = $arrayeventotermoanterior[1];
	//varDumpAdmin($voeventoanterior);

	
	echo $strContratoEventoSituacao;
	echo "&nbsp;" . getTextoHTMLDestacado("EVENTO ANTERIOR: " . $voeventoanterior->toString());
	}else{
		echo "&nbsp;" . getTextoHTMLDestacado("NÃO HÁ EVENTO ANTERIOR");
	}
	
	echo "<br>&nbsp;Item(ns) - $tamanho registros (com valores unitários ATUALIZADOS):";	
	?>	
	</DIV>
	</TD>
</TR>        	        	        		
		<TR>
		<TD class="conteinerfiltro" colspan=4>
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
			<TR>
                    <TH class="headertabeladados" width="1%" nowrap>Lote</TH>
                    <TH class="headertabeladados" width="90%" nowrap>Cd.Efisco</TH>
                    <?php
                    $tituloComum = "<TH class='headertabeladados' width='1%' >Qtd</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Vl.Unitário</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Fator</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Valor</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Vl.Anterior</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Perc.<br>Operação</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Perc.<br>Acréscimo</TH>\n";
                    $tituloComum .= "<TH class='headertabeladados' width='1%' nowrap>Perc.<br>Supressão</TH>\n";
                    
                    $somacoluna = 1;                    
                    echo $tituloComum;
                    ?>                    
        	</TR>
                <?php                                
                $colspan=9 + $somacoluna;
                if($isHistorico){
                	$colspan++;
                }

                $vlTotalAtual = 0;
                $vlPercAcrescimoTotal = 0;
                $vlPercSupressaoTotal = 0;
                $perc = 0;
                                
                $vocontratomater = clone $vocontrato;
                $vocontratomater->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
                $vocontratomater->sqEspecie = 1;
                
                if(!$isExclusao){                    
                $arrayevento = getArrayColecaoVOItensContratoAtualizadoPorEvento($vocontratomater, $vo);
                $colecaoItensMaterAtualizadoEvento = $arrayevento[0]; 
                $vlmateratualComAcrescimosQualitativos = $vlmateratual = $arrayevento[1];
                //varDumpAdmin($vo);
                        
                $vlcontratoAcres = $vlContratoAtual = 0;
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                        $voAtual = new voContratoEventoItem();
                        $voAtual->getDadosBanco($registro);
                        $vlContratoAtual += $voAtual->vlItem;
                        
                        $vocontratoAtual = $voAtual->vocontratoevento->vocontrato;
                        $vlItem = $voAtual->vlItem;
                        $vlTotalAtual += $vlItem;
                        
                        $voitemtermoanterior = $colecaoItensTermAnterior[getChaveVOPorArrayAtributos($voAtual, voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado())];
                        $vlitemAnterior = $voitemtermoanterior->vlItem;
                        $vlTotalAtualAnterior += $vlitemAnterior;
                        
                        $voitemmateratual = $colecaoItensMaterAtualizadoEvento[getChaveVOPorArrayAtributos($voAtual, voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado())];
                        //ver se o nome do boolean abaixo esta adequado
                        $temItemAnteriorAtualizado = $voitemmateratual != null && !isZero($voitemmateratual->vlItem);
                        if($temItemAnteriorAtualizado){
                            //varDumpAdmin("TEM ITEM MATER ATUAL");
                            $vlitemmateratual = $voitemmateratual->getVlItemOpcional(null,null,$voAtual->fator);                            
                            $voAtualAtualizado = clone $voAtual;
                            $voAtualAtualizado->setVlItemAtualizado($voitemmateratual->vlUnitario);
                            $vlItemAtualizado = $voAtualAtualizado->vlItem;                            
                        }else{
                            $vlitemmateratual = 0;
                            //$vlitemAnterior = 0;
                            $vlItemAtualizado = $voAtual->vlItem;                            
                        }                        
                        
                        $perc = 0;
                        $percAcres = 0;
                        $percSupres = 0;
                        if($temItemAnteriorAtualizado && $vlitemAnterior != 0){
                        	$perc = 100*($vlItem-$vlitemAnterior)/$vlitemAnterior;
                        }
                        $vldiferencaatual = $vlItemAtualizado -  $vlitemmateratual;
                        if(isZero($vldiferencaatual)){
                            $vldiferencaatual = 0;
                        }
                        //varDumpAdmin($voitemmateratual);
                        //varDumpAdmin("$vlItemAtualizado -  $vlitemmateratual");
                        if($temItemAnteriorAtualizado && $vlitemmateratual != 0){
	                        if($vldiferencaatual > 0){
	                        	$percAcres = 100*($vldiferencaatual)/$vlitemmateratual;
	                        	/*varDumpAdmin("acresc $percAcres %");
	                        	varDumpAdmin("$vlItemAtualizado -  $vlitemmateratual");*/
	                        	$vlcontratoAcres += $vldiferencaatual;
	                        }else{
	                        	$percSupres = 100*($vldiferencaatual)/$vlitemmateratual;
	                        	$vlcontratoSupres += $vldiferencaatual;
	                        }    
                        }else{                            
                            //2026.01.22
                            //presume-se que o item foi acrescido qualitativamente em relacao ao evento anterior
                            //ele nao existia no evento anterior
                            //acrescenta o item inexistente ao saldo do mater para dar o percentual correto acresc e supress
                            //varDumpAdmin($vlItemAtualizado);
                            $percAcres = 100;
                            $vlmateratualComAcrescimosQualitativos += $vlItemAtualizado;
                            $vlcontratoAcres += $vlItemAtualizado;
                        }
                        
                        $nmclassvlanterior = "tabeladadosalinhadodireita";
                        if(compararFloats($vlItem, $vlitemAnterior) != 0){
                        	$nmclassvlanterior = "tabeladadosdestacadovermelho";
                        }
                        
                        $isAumentoDespesa = existeItemNoArrayOuString($voAtual->vocontratoevento->tp, array_keys(dominioTipoContratoEvento::getColecaoAumentoDespesa()));
                        $nmclassPercAterior = "tabeladadosalinhadodireita";
                        $msgIncoerencia = "";
                        if(compararFloats($perc, 0)==-1 && $isAumentoDespesa){
                            $nmclassPercAterior = "tabeladadosdestacadoamarelo";
                            $msgIncoerencia = getTextoHTMLMouseOverTag("", "Verifique o valor indicado posto não condizer com o tipo do evento.");
                        }
                       ?>        
		<TR class="dados">	
                    <TD class="tabeladados" nowrap><?php echo complementarZerosAEsquerda($voAtual->sqLote);?></TD>
                    <TD class="tabeladados" nowrap><?php echo complementarCharAEsquerda($voAtual->cdItem, "0", TAMANHO_CODIGOS_SAFI);?></TD>
                    <?=$strInfoPercentuais?>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($voAtual->qtd);?></TD>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($voAtual->vlUnitario,4);?></TD>
					<TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($voAtual->fator);?></TD>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($vlItem);?></TD>
                    <TD class="<?=$nmclassvlanterior?>" nowrap><?=getMoeda($vlitemAnterior);?></TD>
                    <TD class="<?=$nmclassPercAterior?>" nowrap><?=getMoeda($perc) . $msgIncoerencia;?>%</TD>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($percAcres);?>%</TD>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($percSupres);?>%</TD>
                    <?=$strInfoAtual?>
        </TR>        
        	<?php
                }
                
                if(intval($vlmateratual) != 0){
                    //$vlContratoAtual = $vo->vlGlobal;
                    $vldiferenca = $vlContratoAtual-$vltermoanterior;
                    $vldiferencaLegal = $vlContratoAtual-$vlmateratual;                    
                    $percAcresTotal = 100*($vlcontratoAcres)/$vlmateratual;
                    $percSupresTotal = 100*($vlcontratoSupres)/$vlmateratual;
                    
                    /*varDumpAdmin("MATER ATUALIZADO $vlmateratual");
                    varDumpAdmin("VL ACRESCIDO $vlcontratoAcres");*/                    

                    //em relacao ao termo anterior
                    if($tamanho>0){
                        //varDumpAdmin("$vldiferenca  $vltermoanterior");
                        $percTotal = 100*($vldiferenca)/$vltermoanterior;
                    }
                }

               	$celulasTotalAtual = "<TD class=totalizadortabeladadosalinhadodireita nowrap colspan=".($colspan -5) .">Total:</TD>";
               	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($vlTotalAtual)."</TD>";
               	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($vlTotalAtualAnterior)."</TD>";
               	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($percTotal)."%</TD>";
               	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($percAcresTotal)."%</TD>";
               	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($percSupresTotal)."%</TD>";
               	$celulasTotalAtual .= "<TR><TD class=totalizadortabeladadosalinhadodireita width=1% colspan=".($colspan) .">$tamanho Registro(s)</TD></TR>";
	        ?>
		<TR>	
            <?php 
            echo $celulasTotalAtual;
            }?>
        </TR>
        </TABLE>
        </FORM>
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

        <TR>
            <TD class="conteinerbarraacoes" colspan="4">
            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                <TBODY>
                    <TR>
						<TD>
                    		<TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
	                    	<TR>
	                    	<?=getBotoesRodape($vo);?>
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

</BODY>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}
?>
