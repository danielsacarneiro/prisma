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
/*if(!isUsuarioAdmin()){
	throw new excecaoSistemaEmManutencao();
}*/

$nmdt1 = vocontrato::$nmAtrDtVigenciaInicialContrato;
$nmdt2 = vocontrato::$nmAtrDtVigenciaFinalContrato;
$idCampoPercentual = "id_percentual";
$vlPercentualReajuste = getAtributoFormularioHTML($idCampoPercentual);
$dt1 = getAtributoFormularioHTML($nmdt1);
$dt2 = getAtributoFormularioHTML($nmdt2);

$vlPercentualReajuste = getAtributoFormularioHTML($idCampoPercentual);
$chave = getAtributoHTMLGETouPOST("chave");

$isConsultarContratosAssinados = constantes::$CD_OPCAO_TODOS != getAtributoHTMLGETouPOST(voContratoEvento::$CD_FUNCAO_SITUACAO_CONTRATO);
$existeExecucaoAcomparar = false;

	$vocontratoMATER = new vocontrato();
	$vocontratoMATER->getVOExplodeChave();
	$vocontratoMATER->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$vocontratoMATER->sqEspecie = 1;	
	
	//varDumpAdmin("CONSULTA VALIDAR");
	$arrayTemp = getArrayColecaoContratoExecucaoItens($vocontratoMATER, true, $isConsultarContratosAssinados, array($vlPercentualReajuste,$dt1,$dt2));
	$arrayReajusteDetalhes = $arrayTemp[3];
	$vlPercentualReajuste = $arrayReajusteDetalhes[0];
	$textoReajusteOpcional = $arrayReajusteDetalhes[1];
	$temIndiceReajusteSimulacao = isAtributoValido($vlPercentualReajuste);
	
	$colecao = $arrayTemp[0];
	$registroitem = $colecao[0];
	
	//varDumpAdmin($colecao);
	$colecaoVOItensAtuais = $arrayTemp[1];

	$vo->getDadosBanco($registroitem);
		
	$existeExecucaoAcomparar = !isColecaoVazia($colecaoVOItensAtuais);
	//varDumpAdmin($colecaoVOItensAtuais);
	
	//echo "$existeExecucaoAcomparar teste";
	if($existeExecucaoAcomparar){
		$vocontratoeventoitem1 = getItemPrimeiroColecaoChaveada($colecaoVOItensAtuais);
		//varDumpAdmin($vocontratoeventoitem1);
		//$vocontratoeventoitem1 = new voContratoEventoItem();
		$vocontratoEventoSituacao = $vocontratoeventoitem1->vocontratoevento;
		$vocontratotemp = $vocontratoEventoSituacao->vocontrato;
		$chaveContrato = $vocontratotemp->getValorChaveHTML();
		//$dsCaracteristicas = DOMINIOtipocontratoevento::getDescricao($vocontratoEventoSituacao->tp);
		$dsCaracteristicas = dominioCaracteristicasContrato::getDescricaoColecaoChave($vocontratotemp->inCaracteristicas, false,dominioCaracteristicasContrato::getColecaoConsulta(), true);
		$dsCaracteristicas = "<br>($dsCaracteristicas)";
		$strContratoEventoSituacao = $vocontratotemp->getCodigoContratoFormatado(true, true) . $dsCaracteristicas
		. getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveContrato );
		$vlMaterAtualizado = $arrayTemp[2];	
		
		//echoo($vlMaterAtualizado);
	}else{
		$strContratoEventoSituacao = $vocontratoMATER->getCodigoContratoFormatado(true, true);
		$vocontratotemp = clone $vocontratoMATER;
		$vlMaterAtualizado = $vo->vlGlobal;
	}		
	
	$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vo->vocontrato);
	//$dbcontratoinfo = new dbContratoInfo();$dbcontratoinfo->consultarPorChaveVO($vocontratoinfo)
	//faz mais uma consulta pra trazer os dados gerais, ver se consegue eliminar isso no futuro
	$vocontratoinfo = $vocontratoinfo->dbprocesso->consultarPorChaveVO($vocontratoinfo);
	//$vocontratoinfo = new voContratoInfo();
	$dtBaseReajusteInfo = $vocontratoinfo->getDtBaseReajuste();
	$vlPercenAcrescimoLegal = getPercentualAcrescimoLegal($vocontratoinfo);
	
	try {
	    //$colecaoPercentuaisPorItem = getArrayPercentuaisExecucaoContrato($vocontratoMATER, $vlMaterAtualizado, $isConsultarContratosAssinados);
	    $colecaoPercentuaisPorItem = getPercentuaisExecucaoContratoSimples($vocontratoinfo, $vlMaterAtualizado, $isConsultarContratosAssinados);
	    //echo toString($colecaoPercentuaisPorItem);
	} catch (mysqli_sql_exception $e) { 
	    throw new excecaoTooManyConnections("", $e, $vo);
	}
		
	$chaveContratoReajuste = $vocontratotemp->getValorChaveHTML(); // "hist*" + document.frm_principal.rdb_consulta.value + "CM*1";
	$linkForm = "det.acrescimo.php?lupa=S&chave=$chave&chaveReajuste=$chaveContratoReajuste&funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&".voContratoEvento::$CD_FUNCAO_SITUACAO_CONTRATO."=S";	
	
	//var_dump($vo);
	$voconsulta = clone $vo;
	$voconsulta->dtReferencia = null;

//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";

$nmFuncao = "DETALHAR ";

$titulo = "VALORES-EXECUÇÃO";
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

$idCampoTotal = voContratoEventoItem::$idCampoVlAlteradoContrato;
$idCampoPercTotalAnteriorAcres = voContratoEventoItem::$idCampoPercAcrescimoContrato;
$idCampoPercTotalAnteriorSupres = voContratoEventoItem::$idCampoPercSupressaoContrato;

$idCampoPercentualTotal = voContratoEventoItem::$idCampoPercContrato;

?>

<!DOCTYPE html>
<HEAD>
<?=setTituloPagina($titulo)?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function cancelar() {
	location.href="<?=getLinkRetornoConsulta()?>";	
}

<?php
		$nmVariavelJSTpContratoEventoAcrescimo = "colecaoTpContratoEventoAcrescimo";
		echo getColecaoComoVariavelJS(array_keys(dominioTipoContratoEvento::getColecaoAcrescimoSupressao()), $nmVariavelJSTpContratoEventoAcrescimo, false, false);
?>

function simularVlContratoItem(pArrayItem, pCampoChamada){
	return getValorContratoEventoItemAcrescimoSimulacao(pArrayItem, pCampoChamada, <?=$nmVariavelJSTpContratoEventoAcrescimo?>);
}

function isPeriodoDataValido(){
	var retorno = false;
	var campodt1 = getElementByIdValido('<?=$nmdt1?>');
	var campodt2 = getElementByIdValido('<?=$nmdt2?>');

	if(campodt1 != null && campodt2 != null && isAtributoValido(campodt1.value) && isAtributoValido(campodt2.value)){
		retorno = true;
	}
	return retorno;
}

function confirmar() {
	var campodt1 = getElementByIdValido('<?=$nmdt1?>');
	var campodt2 = getElementByIdValido('<?=$nmdt2?>');
	
	if(campodt2!=null && !isAtributoValido(campodt2.value) && isAtributoValido(campodt1.value)){
		if(confirm("Deseja complementar o período para 1 ano a frente?")){
			campodt2.value=getDataComoString(avancarDataComQtMeses(campodt1.value, 11));
			return false;
		}		
	}
	
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit($linkForm)?>>" onSubmit="return confirmar(event);">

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
			<TR>
	            <TH class="campoformulario" colspan=4>
	            <div id="<?=voContratoEventoItem::$NmDivDadosContratoEvento?>">
				<?php		
				echo getDadosContratoEvento(null, $vo);
				
				//varDumpAdmin($colecao);
				if (is_array($colecao)){
					$tamanho = sizeof($colecao);
				}else{
				    $tamanho = 0;
				}					
				$flagAssinados = getAtributoHTMLGETouPOST(voContratoEvento::$CD_FUNCAO_SITUACAO_CONTRATO);
				$isFlagAssinados = getAtributoComoBooleano($flagAssinados);
				$textotitulo = "cujos termos foram ASSINADOS";
				if(!$isFlagAssinados){
				    $textotitulo = "de TODOS os termos, ainda que NÃO ASSINADOS";
				}
				?>
                </div>	            
	            </TH>
	          </TR>
	          <TR>
            	<TD class="campoformulario" nowrap> <b>Simular Reajuste</b>:
            	</TD>
            	<TD class="conteinerfiltro" colspan=3>
            	<?php
            	//$vocontratoinfo = new voContratoInfo();            	
            	$setarDataFim = "var campodata2=getElementByIdValido('$nmdt2');if(campodata2!=null && isAtributoValido(this.value)){campodata2.value=getDataComoString(avancarDataComQtMeses(this.value, 11));}";
            	$jsReajusteData1 =  " onChange=\"javascript:$setarDataFim if(isPeriodoDataValido()){document.frm_principal.submit();}\"";
            	$jsReajusteData2 =  " onChange='javascript:if(isPeriodoDataValido()){document.frm_principal.submit();}'";
            	$jsReajuste =  " onChange='javascript:if(isAtributoValido(this.value)){document.frm_principal.submit();}'";
            	echo "Índice: " . getInputText($idCampoPercentual, $idCampoPercentual, $vlPercentualReajuste, "camponaoobrigatorioalinhadodireita"
            	        , 10, null, " onkeyup='formatarCampoMoedaComSeparadorMilhar(this, 6, event, true);' $jsReajuste ")
            	        . "<b>%</b>";           
            	
            	$dtBaseReajusteInfoHTML = getData($dtBaseReajusteInfo);
            	if(!isAtributoValido($dt1) && isAtributoValido($dtBaseReajusteInfoHTML)){
            	    $dtBaseReajusteInfoHTML = getDataAnoDiferente($dtBaseReajusteInfoHTML, getAnoHoje()-1);
            	    $dt1 = $dtBaseReajusteInfoHTML;            	    
            	}            	
            	 
            	$campodt1 = getInputTextData($nmdt1, $nmdt1, $dt1, null, $jsReajusteData1);
            	$campodt2 = getInputTextData($nmdt2, $nmdt2, $dt2, null, $jsReajusteData2);
            	echo " <b>ou Período: </b> $campodt1 a $campodt2" ;
            	echo getBorracha(array($idCampoPercentual,$nmdt1,$nmdt2), "document.frm_principal.submit();");
            	echo getBotao("teste", "Buscar.Índice", $classe, true, "");
            	$texto = "";
            	if($temIndiceReajusteSimulacao){
            	    $texto = getTextoHTMLDestaqueAmarelo("<br>ATENÇÃO: ÍNDICE INDICADO APLICADO PARA SIMULAÇÃO. $textoReajusteOpcional ");
            	}
            	echo $texto;
				?>            	
            	</TD>
	          </TR>
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;<?=getTextoHTMLDestacado("SUPRESSÃO DE 100% DE ITEM AINDA EM IMPLEMENTAÇÃO", "red", false)?></DIV>
	<DIV class="textoseparadorgrupocampos">&nbsp;Item(ns) - <?=$tamanho?> registros (com valores unitários ATUALIZADOS, <?=getTextoHTMLDestacado($textotitulo, "red", false)?>):</DIV>
	<DIV class="">&nbsp; *Lembrando que o % do lote é que fará a diferença no percentual acrescido ao contrato, posto que o lote faz as vezes de item para fins de acréscimo/supressão.</DIV>	
	</TD>
</TR>        	        	        		
		<TR>
		<TD class="conteinerfiltro" colspan=4>
            <DIV id="div_filtro" class="div_filtro">
            <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
			<TR>                    
                    <?php
                    $somacoluna = 0;                    
                    	$somacoluna = 7;
                    	$rowspan = "ROWSPAN=2";
                    	echo "<TH class='headertabeladados' width='90%' nowrap $rowspan>Cd.Efisco</TH>\n";
                    	echo "<TH class='headertabeladados' width='1%' nowrap $rowspan>Acresc.(%)</TH>\n";
                    	echo "<TH class='headertabeladados' width='1%' nowrap $rowspan>Supr.(%)</TH>\n";
                    	echo "<TH class='headertabeladados' width='1%' nowrap $rowspan>Permite(%)</TH>\n";
                    	echo "<TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=4>MATER ATUALIZADO</TH>\n";
                    	echo "<TH class='headertabeladadosalinhadocentro' width='1%' nowrap colspan=4>$strContratoEventoSituacao</TH>\n";
                    ?>                    
        	</TR>
			<TR>
                    <TH class="headertabeladados" width="1%" nowrap>Qtd.</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Vl.Unitário</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Fator</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Global</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Qtd.</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Vl.Unitário</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Fator</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Global</TH>                    
        	</TR>        	
                <?php                                
                $colspan=5 + $somacoluna;
                if($isHistorico){
                	$colspan++;
                }

                $vlTotalAtual = 0;
                $vlPercAcrescimoTotal = 0;
                $vlPercSupressaoTotal = 0;
                $vlItem = $vlMaterAtualizado;
                //echo "$tamanho TAMANHO";    
                
                $arrayLoteMater = $colecaoPercentuaisPorItem[voContratoEventoItem::$nmAtrSqLote][0];
                $arrayLoteAtual = $colecaoPercentuaisPorItem[voContratoEventoItem::$nmAtrSqLote][1];
                           
                $sqloteAtual = $sqlote = 0;
                $nmClasseDiferente = "tabeladadosdestacado";
                $nmClasseValoresPadrao = "tabeladadosalinhadodireita";
                if($temIndiceReajusteSimulacao){
                    $nmClasseValoresPadrao = "tabeladadosalinhadodireitavermelho";
                }
                for ($i=0;$i<$tamanho;$i++) {                    
                		$registro = $colecao[$i];
                		//echoo($registro[voContratoEventoItem::$nmAtrSqLote]);
                        $voAtual = new voContratoEventoItem();
                        $voAtual->getDadosBanco($registro);
                        
                        $sqlote =  $voAtual->sqLote;
                        
                        $arrayLoteMater = $colecaoPercentuaisPorItem[voContratoEventoItem::$nmAtrSqLote][0];
                        $arrayLoteAtual = $colecaoPercentuaisPorItem[voContratoEventoItem::$nmAtrSqLote][1];
                        echo getHTMLLinhaLoteTelaPercentuais($sqlote, $sqloteAtual, $arrayLoteMater, $arrayLoteAtual);                            
                        $sqloteAtual = $sqlote;
                                                
                        $vocontratoAtual = $voAtual->vocontratoevento->vocontrato;
                        //var_dump($voAtual);
                        $vlItemAtual = $vlItemATUALIZADOMater = $voAtual->vlItem;                        
                        $qtdAtual = $qtdMater = $voAtual->qtd;
                        $fatorAtual = $fatorMater = $voAtual->fator;
                        $vlUnitarioAtual = $vlUnitarioMater = $voAtual->vlUnitario;
                        /*if($voAtual->cdItem == 4731956){
                        	var_dump($voAtual);
                        }*/
                        //$vlTotal += $vlItem;
                        		//echo "teste";
                        		$vlPercenAcrescimoUsado = 0;
                        		$vlPercenSupressaoUsado = 0;
                        		$vlPercenAcrescimoRestante = $vlPercenAcrescimoLegal;
                        		$nmClasseAtencao = "tabeladadosdestacadovermelho";
                        		$nmClasseOK = "tabeladadosdestacadoazul";                        		                        		
                        		$nmClasseAcrescimo = $nmClasseAcrescimoRestante = $nmClasseOK;                        		
                        		
                        		$chaveItem = $voAtual->getValorChaveItemIsolado();
                        		$cdItem = $voAtual->cdItem;
                        		
                        		$voItemAtual = $colecaoVOItensAtuais[$chaveItem];
                        		//varDumpAdmin($voItemAtual);
                        		//echoo($chaveItem);
                        		if($voItemAtual != null){
                        			//echo "aqui1";
                        			//varDumpAdmin($voItemAtual);
                        			$vlItemAtual = $voItemAtual->vlItem;
                        			$qtdAtual = $voItemAtual->qtd;
                        			$fatorAtual = $voItemAtual->fator;
                        			$vlUnitarioAtual = $voItemAtual->vlUnitario;
                        			
                        			//para o caso do item nao pertencer ao mater, sendo acrescido qualitativamente
                        			if(false){
                        				$vlItemATUALIZADOMater = $vlItemAtual;
                        			}
                        			//echo $cdItem;
                        		}else if($existeExecucaoAcomparar){
                        			//echo "aqui2";
                        			//como existem itens atuais, e este nao foi encontrado, eh porque foi suprimido
                        			//$vlUnitarioAtual = $fatorAtual = $qtdAtual = $vlItemAtual = 0;
                        			$vlItemAtual = $qtdAtual = 0;                        			
                        			//vlitem do mater eh mantido, ja que houve supressao
                        			$vlItemATUALIZADOMater = $voAtual->vlItem;
                        			$vlUnitarioMater = $voAtual->vlUnitario; //$registro[voContratoEventoItem::$nmAtrVlUnitario];
                        		}
                        		
                        		$vlTotalAtual += $vlItemAtual;
                        		
                        		//varDumpAdmin($colecaoPercentuaisPorItem);
                        		$arrayPercentuais = $colecaoPercentuaisPorItem[$chaveItem];
                        		//varDumpAdmin($arrayPercentuais);
                        		$vlPercenAcrescimoUsado = $arrayPercentuais[0];                        		
                        		$vlPercenSupressaoUsado = $arrayPercentuais[1];                        		
                        		$vlPercenAcrescimoContrato = $arrayPercentuais[2];
                        		$vlPercenSupressaoContrato = $arrayPercentuais[3];                        		
                        		
                        		//echoo($vlPercenAcrescimoUsado);
                        		//echoo($vlPercenAcrescimoContrato);
                        		//varDumpAdmin($vlPercenAcrescimoContrato);
                        		$vlPercAcrescimoTotal += $vlPercenAcrescimoContrato;
                        		$vlPercSupressaoTotal += $vlPercenSupressaoContrato;                        		
                        		                        		
                        		$vlPercenAcrescimoRestante = $vlPercenAcrescimoLegal - $vlPercenAcrescimoUsado;                        
                        		
                        		$nmClassQtd = $nmClassVlUnitario = $nmClassFator = $nmClassVlItem = $nmClasseValoresPadrao;
                        		$nmClasseSupresao = 'tabeladadosdestacadoverde';
                        		
                        		if($vlPercenAcrescimoUsado > $vlPercenAcrescimoLegal){
                        		    $nmClassVlItem = $nmClassQtd = $nmClasseAcrescimo = $nmClasseAtencao;
                        		}                        		
                        		if($vlPercenAcrescimoRestante < 0){
                        		    $nmClassVlItem = $nmClassQtd = $nmClasseAcrescimoRestante = $nmClasseAtencao;
                        		}                        		
                        		                        		
                        		//if($voItemAtual!=null){
                        		$temQTDDiferenteDoMATER = $qtdMater != $qtdAtual;
                        		$temAcrescimoQualitativo = $temQTDDiferenteDoMATER && isZero($qtdMater);                        		
                        		$msghtml = "";
                        		if($temAcrescimoQualitativo){
                        		    $msghtml = getTextoHTMLTagMouseOver("", "Atenção ao Acréscimo Qualitativo que pode influenciar no PERCENTUAL!");
                        		}
                        		
                        		if($temQTDDiferenteDoMATER){
	                        		    if($qtdMater > $qtdAtual){
	                        		        $nmClasseSupresao = $nmClasseDiferente;
	                        		    }else if($nmClasseAcrescimo != $nmClasseAtencao){
	                        		        $nmClasseAcrescimo = $nmClasseDiferente;
	                        		    }
	                        		    if($nmClasseAcrescimoRestante != $nmClasseAtencao){
	                        		        $nmClasseAcrescimoRestante = $nmClasseDiferente;
	                        		    }
	                        		    //$nmClassQtd = $nmClasseDiferente;
	                        		}
	                        		if($vlUnitarioMater != $vlUnitarioAtual){
	                        			$nmClassVlUnitario = $nmClasseDiferente;
	                        		}                        		
	                        		if($fatorMater != $fatorAtual){
	                        			$nmClassFator = $nmClasseDiferente;
	                        		}
	                        		if(compararFloats($vlItemATUALIZADOMater,$vlItemAtual) != 0){
	                        		    if($nmClassVlItem != $nmClasseAtencao){
	                        			    $nmClassVlItem = $nmClasseDiferente;
	                        		    }
	                        		}
	                        		
	                        		$strInfoPercentuais = "<TD class='$nmClasseAcrescimo' nowrap>".getMoeda($vlPercenAcrescimoUsado)."%$msghtml</TD>\n";
	                        		$strInfoPercentuais .= "<TD class='$nmClasseSupresao' nowrap>".getMoeda($vlPercenSupressaoUsado)."%</TD>\n";
	                        		$strInfoPercentuais .= "<TD class='$nmClasseAcrescimoRestante' nowrap>".getMoeda($vlPercenAcrescimoRestante)."%</TD>\n";
	                        		
	                        		//varDumpAdmin($vlItemATUALIZADOMater . " " . $vlItemAtual);
                        		//}
                        		$strInfoAtual = "<TD class='$nmClassQtd' nowrap>".getMoeda($qtdAtual)."</TD>\n";
                        		$strInfoAtual .= "<TD class='$nmClassVlUnitario' nowrap>".getMoeda($vlUnitarioAtual,4)."</TD>\n";
                        		$strInfoAtual .= "<TD class='$nmClassFator' nowrap>".getMoeda($fatorAtual)."</TD>\n";
                        		$strInfoAtual .= "<TD class='$nmClassVlItem' nowrap>".getMoeda($vlItemAtual,4)."</TD>\n";  
                        		
                        		//$arrayVlPercPorItem[$chaveItem]=$vlPercenAcrescimoUsado-$vlPercenSupressaoUsado;
                       ?>        
		<TR class="dados">	
                    <TD class="tabeladados" nowrap><?php echo getTextoHTMLNegrito($voAtual->cdItem);?></TD>
                    <?=$strInfoPercentuais?>
                    <TD class="<?=$nmClasseValoresPadrao?>" nowrap><?=getMoeda($qtdMater);?></TD>
                    <TD class="<?=$nmClasseValoresPadrao?>" nowrap><?=getMoeda($vlUnitarioMater,4);?></TD>
					<TD class="<?=$nmClasseValoresPadrao?>" nowrap><?=getMoeda($fatorMater);?></TD>
                    <TD class="<?=$nmClasseValoresPadrao?>" nowrap><?=getMoeda($vlItemATUALIZADOMater,4);?></TD>
                    <?=$strInfoAtual?>
        </TR>        
        	<?php
        	//varDumpAdmin("$chaveItem & $vlPercAcrescimoTotal");
                }
                //varDumpAdmin($vocontratoinfo->inCaracteristicas);
                $isPorlote = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_POR_LOTE, $vocontratoinfo->inCaracteristicas);
                $descricaoItem = "Contrato por ITEM! Percentuais se referem às alterações de cada Item";
                $descricaoLote = "Contrato por LOTE! Percentuais se referem às alterações dos lotes";
                $numLotes = 1;
                if($arrayLoteAtual != null){
                    $numLotes = sizeof($arrayLoteAtual);
                }
                
                $isProvavelContratoPorLote = !$isPorlote &&  $numLotes>1;
                if($isProvavelContratoPorLote){
                    $scriptItem = "exibirMensagem('Confirme se tratar de contrato POR LOTE para a correta exibição do resultado!');";
                }else{
                    $scriptItem = "exibirMensagem('$descricaoItem');";
                }
                
                if($isPorlote){ 
                    $arrayLoteValoresAtual = array_values($arrayLoteAtual);                    
                    //o array_column eh o metodo do PHP que pega somente os valores da coluna 1 dos itens do array passado como parametro
                    //considerando que os itens do array tambem sao um array, dai se deseja pega apenas os valores da coluna 1 desse ultimo array
                    $somentePercentuaisLote = array_column($arrayLoteValoresAtual, '1');                                         
                    try{
                        //pra saber se teve alteracao de qtd para o lote, deve-se comparar o valor do lote atual com o valor do lote mater atualizado
                        //se forem iguais, n houve alteracao de qtd, caso contrario, houve...e ai mostram-se os percentuais do lote
                        //Ha diferenca portanto:
                        //a) se o contrato eh por lote, os percentuais sao determinados pela diferenca de valor do lote atual comparado com o valor do lote do mater atualizado(isso pq nao tem qtd a comparar) 
                        //b) se o contrato NAO eh por lote, os percentuais sao determinados por aqueles calculados pelos itens separadamente
                        //entao, para o lote, somam-se os valores positivos
                        $vlPercAcrescimoTotal = 100*somarValoresArray($somentePercentuaisLote);
                        //entao, para o lote, somam-se os valores negativos
                        $vlPercSupressaoTotal = abs(100*somarValoresArray($somentePercentuaisLote, 'N'));
                    }catch (Exception $ex){
                        echoo($ex->getMessage());
                    }
                }
                $nmCampoDocHtmlPorLote = "getElementByIdValido(" . getVarComoString(voContratoInfo::$IDREQInLote) . ")";
                echo getTagHtmlJavaScript("if($nmCampoDocHtmlPorLote.value=='S'){exibirMensagem('$descricaoLote');}else{" . $scriptItem ."}");
                	$vlPercRestante = $vlPercenAcrescimoLegal-$vlPercAcrescimoTotal;
                	$colspanTotalAtual = 4;

                	$celulasTotalAtual = "<TD class=totalizadortabeladadosalinhadodireita nowrap>Total:</TD>";
                	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($vlPercAcrescimoTotal)."%</TD>";
                	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($vlPercSupressaoTotal)."%</TD>";
                	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($vlPercRestante)."%</TD>";
                	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita colspan=3></TD>";
                	$celulasTotalAtual .= "<TD class=totalizadortabeladadosalinhadodireita width=1% nowrap>". getMoeda($vlMaterAtualizado)."</TD>";                	
                	$celulasTotalAtual .= "<TD class='totalizadortabeladadosalinhadodireita' colspan=3></TD>";
                	$celulasTotalAtual .= "<TD class='totalizadortabeladadosalinhadodireita'>".getMoeda($vlTotalAtual)."</TD>";
	        ?>
		<TR>	
                    <?=$celulasTotalAtual?>
        </TR>
        </TABLE>
        </FORM>
        </DIV>
        </TD>
        </TR>  
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos"></DIV>
	</TD>
</TR>        	        	
<TR>
	<TD halign="left" colspan="4">
	<?php
	echo getHTMLTableReajusteContrato($vocontratoMATER);
	?>
	</TD>
</TR>        	        	
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;</DIV>
	</TD>
</TR>        	        	
			<?php
			$colecaoItensMaterAtualizados = getColecaoVOEntidadeDeUMAColecaoRegistro ( $colecao, new voContratoEventoItem (), voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado () );
				
			
			$tituloSimulacaoConteudo .= "<FORM name='frm_simulacao'>";
			$tituloSimulacaoConteudo .= "<TABLE class=filtro cellpadding=0 cellspacing=0>";
			$tituloSimulacaoConteudo .= "<TR>";
			
			$tituloSimulacaoConteudo .=
			"<TH class='headertabeladados' width='90%' nowrap>Cd.Efisco</TH>"
					. "<TH class='headertabeladadosalinhadocentro' width='1%' nowrap>Qtd.</TH>"
					. "<TH class='headertabeladados' width='1%' nowrap>Vl.Unitário</TH>"
							. "<TH class='headertabeladados' width='1%' nowrap>Fator</TH>"
									. "<TH class='headertabeladadosalinhadocentro' width='1%' nowrap>Valor</TH>"
											. "<TH class='headertabeladadosalinhadocentro' width='1%' >(%)Operação</TH>"
													. "<TH class='headertabeladados' width='1%' >(%)Total.Acres</TH>"
															. "<TH class='headertabeladados' width='1%' >(%)Total.Supres</TH>";
			
															$tituloSimulacaoConteudo .= "</TR>";
			
															// echo $tituloSimulacaoConteudo;
															$tamCampoMoeda = 15;
			
															$evntKeyup = "onkeyup='formatarCampoMoedaComSeparadorMilhar(this, 4, event);'";
			
															$tamanho = 0;
															if (!isColecaoVazia($colecao)){
																$tamanho = sizeof($colecao);
															}
															
															//monta o array de ids para calcular os valores
															$pArrayIdRequisicao= voContratoEventoItem::getArrayIdsRequisicaoAcrescimoSupres();
															
															$nmVarArrayIdRequisicao = "nmVarArrayIdRequisicao";															
															//imprime a variavel js
															echo getTagHtmlJavaScript(getColecaoComoVariavelJS($pArrayIdRequisicao, $nmVarArrayIdRequisicao));
			
															$sqlote = $sqloteAtual = 0;
															for($i = 0; $i < $tamanho; $i ++) {
																//zera o nome dos campos
																$idQtd = voContratoEventoItem::$idQTDItemAlteradoHidden;
																$idVlUnit = "vu";
																$idFator = "fa";
																$idVlItem = voContratoEventoItem::$idVlItemAlteradoHidden;
																$idVlItemMaterAtualizado = voContratoEventoItem::$idVlItemMaterAtualizadoHidden;
																$idVlReferenciaMater = voContratoEventoItem::$ID_REQ_VlReferenciaMater;
																$idVlReferenciaAtual = voContratoEventoItem::$ID_REQ_VlReferenciaAtual;
																$idPercentual = "perc";																
			
																$registro = $colecao [$i];
																$voEventoAtual = new voContratoEvento ();
																$voEventoAtual->getDadosBanco ( $registro );
			
																$voAtual = new voContratoEventoItem ();
																$voAtual->getDadosBanco ( $registro );
																$chave = $voAtual->getValorChaveItemIsolado ( "_" );
																
																$sqlote =  $voAtual->sqLote;
																$dslote = getTextoHTMLDestacado("LOTE " . complementarZerosAEsquerda($sqlote), "white", false);																
																
																$vlLoteAtual = $arrayLoteAtual[$sqlote][0];
																$vlLoteAtualStr = getMoeda($vlLoteAtual);
																$idItemLoteAtual = getIdComponenteHTMLPorChave($sqlote, voContratoEventoItem::$idCampoVlAtualLoteContrato);																
																$arraybotaovalor = array($idItemLoteAtual, $idItemLoteAtual, $vlLoteAtualStr, "camporeadonlyalinhadodireita");
																$arraybotaovalor[6] = "readonly";
																$dslote .= "&nbsp;&nbsp;&nbsp;" . getInputTextGenerico($arraybotaovalor);
																
																
																$tituloSimulacaoConteudo .= getHTMLLinhaTituloSeparacaoColecao($dslote, $sqlote, $sqloteAtual, "tabeladadosdestacadoazul", "colspan=12");																
																$sqloteAtual = $sqlote;																
																
																$idCampoQtd = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idQtd);
																$idQTDAcrescidoItemOpcional = getChaveItemContratoCampoHiddenDetAcrescimo($chave, voContratoEventoItem::$idQTDItemAcrescidoOpcional);
																$idCampoVU = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idVlUnit);
																$idCampoFa = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idFator);
																$idVlItem = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idVlItem );
																$idVlAcrescidoItemOpcional = getChaveItemContratoCampoHiddenDetAcrescimo($chave, voContratoEventoItem::$idVlItemAcrescidoOpcional);
																$idVlItemMaterAtualizado = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idVlItemMaterAtualizado );
																$idVlReferenciaMater = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idVlReferenciaMater );
																$idVlReferenciaAtual = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idVlReferenciaAtual );
			
																$idVlPercentual = getChaveItemContratoCampoHiddenDetAcrescimo($chave, $idPercentual );
																$idPercAnteriorAcres = getChaveItemContratoCampoHiddenDetAcrescimo($chave, "perc_acres" );
																$idPercAnteriorSupres = getChaveItemContratoCampoHiddenDetAcrescimo($chave, "perc_supres" );
			
																// echo $idCampoQtd;
			
																$nmCampoTpContratoEvento = voContratoEvento::$ID_REQ_TIPO_SIMULACAO;
																$arraySimulVlItem [0] = $idCampoVU;
																$arraySimulVlItem [1] = $idCampoQtd;
																$arraySimulVlItem [2] = $idCampoFa;
																$arraySimulVlItem [3] = $idVlItem;
																$arraySimulVlItem [4] = $nmCampoTpContratoEvento;
																$arraySimulVlItem [5] = $idVlAcrescidoItemOpcional;
																$arraySimulVlItem [6] = $idQTDAcrescidoItemOpcional;																
			
																$arrayNmCamposBorracha [] = $idCampoVU;
																$arrayNmCamposBorracha [] = $idCampoQtd;
																$arrayNmCamposBorracha [] = $idCampoFa;
																$arrayNmCamposBorracha [] = $idVlItem;
																$arrayNmCamposBorracha [] = $idVlAcrescidoItemOpcional;
																$arrayNmCamposBorracha [] = $idQTDAcrescidoItemOpcional;																
																// $arrayNmCamposBorracha[]=$nmCampoTpContratoEvento;
			
																$nmVarVlContratoEvItem = "nmVarVlContratoEvItem" . $chave;
			
																$chaveitemisolado = $voAtual->getValorChaveItemIsolado ();
																$voitemAtualizado = $colecaoVOItensAtuais [$chaveitemisolado];
																if ($voitemAtualizado == null) {
																	$voitemAtualizado = $colecaoItensMaterAtualizados [$chaveitemisolado];
																}
																// varDumpAdmin($voitemAtualizado);
			
																$qtdOriginal = $voAtual->qtd;
																$vlOriginal = $voAtual->vlItem;
																$vlUnitarioOriginal = $voAtual->vlUnitario;
			
																$qtdOriginal = $voitemAtualizado->qtd;
																$vlOriginal = $voitemAtualizado->vlItem;
																$vlUnitarioOriginal = $voitemAtualizado->vlUnitario;
																
																$eventoJS = "onChange";			
												$nmVarArrayIndicadores = "arraytempindicadores";
												//varDumpAdmin($nmVarArrayIdRequisicao);
												$jsPercentual = "setValorPercentual(this, $nmVarArrayIdRequisicao, $nmVarArrayIndicadores);";
												//$indiceinclusaoarray = $nmVarArrayIdRequisicao.".length-1";
												$javascript = " $evntKeyup $eventoJS=\"javascript:var $nmVarArrayIndicadores =simularVlContratoItem($nmVarVlContratoEvItem, this);$jsPercentual\"";
												
																$tituloSimulacaoConteudo .= "\n" . getTagHTMLAbreJavaScript () . "\n" 
																	. getColecaoComoVariavelJS ( $arraySimulVlItem, $nmVarVlContratoEvItem ) . getTagHTMLFechaJavaScript () . "\n";
			
																$arrayPercentuais = $colecaoPercentuaisPorItem [$chaveitemisolado];
																$vlPercenAcrescimoUsado = $arrayPercentuais [0];
																$vlPercenSupressaoUsado = $arrayPercentuais [1];
																$vlPercenAcrescimoContrato = $arrayPercentuais [2];
																$vlPercenSupressaoContrato = $arrayPercentuais [3];

																$voitemMATERAtualizado = $colecaoItensMaterAtualizados [$chaveitemisolado];
																			
																$dadosSimulacao = getHTMLInfoHiddenItemContrato($voAtual, $voitemAtualizado, $voitemMATERAtualizado, $colecaoPercentuaisPorItem, $javascript);
																$tituloSimulacaoConteudo .= $dadosSimulacao;
															}
			
															$tituloSimulacaoConteudo .= "<TR>";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' colspan=4>Total:</TD>\n";
															$tammenor = 8;
			
															$tituloSimulacaoConteudo .= getInputHidden(voContratoEventoItem::$idCampoPercAcrescimoLegal, voContratoEventoItem::$idCampoPercAcrescimoLegal, getMoeda($vlPercenAcrescimoLegal));
															$tituloSimulacaoConteudo .= getInputHidden(voContratoEventoItem::$idCampoVlMATERAtualizadoContrato, voContratoEventoItem::$idCampoVlMATERAtualizadoContrato, getMoeda($vlMaterAtualizado,4));
															$tituloSimulacaoConteudo .= getInputHidden(voContratoEventoItem::$idCampoVlAtualContrato, voContratoEventoItem::$idCampoVlAtualContrato, getMoeda ( $vlTotalAtual,4 ));
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoTotal, $idCampoTotal, getMoeda ( $vlTotalAtual,4 ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoPercentualTotal, $idCampoPercentualTotal, getMoeda ( $vlsimuladocontratototal ), "camporeadonlyalinhadodireita", $tammenor, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoPercTotalAnteriorAcres, $idCampoPercTotalAnteriorAcres, getMoeda ( $vlPercAcrescimoTotal ), "camporeadonlyalinhadodireita", $tammenor, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoPercTotalAnteriorSupres, $idCampoPercTotalAnteriorSupres, getMoeda ( $vlPercSupressaoTotal ), "camporeadonlyalinhadodireita", $tammenor, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "</TR>";
			
															$tituloSimulacaoConteudo .= "<TR>";
															$tituloSimulacaoConteudo .= "<TD class='headertabeladadosalinhadodireita' colspan=5></TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='headertabeladadosalinhadodireita'>" . getBorracha ( $arrayNmCamposBorracha, "document.frm_simulacao.reset();" );
															$tituloSimulacaoConteudo .= getTextoHTMLTagMouseOver ( "", "Limpe os campos para uma nova simulação: as operações sucessivas são acumuláveis." );
															$tituloSimulacaoConteudo .= "</TD>\n";
															$tituloSimulacaoConteudo .= "</TR>";
			
															$tituloSimulacaoConteudo .= "</TABLE>";
															$tituloSimulacaoConteudo .= "</FORM>";
			
															$idtiposimulacao = voContratoEvento::$ID_REQ_TIPO_SIMULACAO;
															$selectTpSimulacao = new select ( dominioTipoContratoEvento::getColecaoAlteraValores () );
															$array = array (
																	$idtiposimulacao,
																	$idtiposimulacao,
																	dominioTipoDemandaContrato::$CD_TIPO_ACRESCIMO,
																	false,
																	false,
																	constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
																	false
															);
															$comboTpSimulacao = $selectTpSimulacao->getHtmlComboArray ( $array );
															$tituloSimulacao = "";
															$tituloSimulacao .= "<TR>";
															//$tituloSimulacao .= "<TD class='conteinerfiltro' colspan=4> <b>Simulação (a partir da situação ATUAL do CONTRATO): $comboTpSimulacao </b>";
															$tituloSimulacao .= "<TD class='conteinerfiltro' colspan=4> <b>Simulação (a partir da situação ATUAL do CONTRATO)</b>&nbsp;";
															$tituloSimulacao .= getDivHtmlExpansivel ( "simulacao", $tituloSimulacaoConteudo, true );
															$tituloSimulacao .= "</TD>";
															$tituloSimulacao .= "</TR>";
			
															echo $tituloSimulacao;

				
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
</form>
</BODY>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
    //throw $ex;
}
?>
