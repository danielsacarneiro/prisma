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

$isConsultarSituacao = getAtributoComoBooleano(getAtributoHTMLGETouPOST(voContratoEvento::$CD_FUNCAO_SITUACAO_CONTRATO));
$existeExecucaoAcomparar = false;
if($isConsultarSituacao){
	$vocontratoMATER = new vocontrato();
	$vocontratoMATER->getVOExplodeChave();
	$vocontratoMATER->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$vocontratoMATER->sqEspecie = 1;	
	
	//$colecaoEvolucaoPorItem = getColecaoExecucaoItensPorContratoInfo($vocontratoMATER);
	$arrayTemp = getArrayColecaoContratoExecucaoItens($vocontratoMATER, true);		
	$colecao = $arrayTemp[0];
	$colecaoItensMATER = getColecaoVOEntidadeDeUMAColecaoRegistro($colecao, new voContratoEventoItem(),
	 	voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
	
	//varDumpAdmin($colecao);
	$colecaoVOItensAtuais = $arrayTemp[1];

	$vo->getDadosBanco($colecao[0]);
	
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
		$strContratoEventoSituacao = $vocontratotemp->getCodigoContratoFormatado(true, true)
		. getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chaveContrato );
		$vlMaterAtualizado = $arrayTemp[2];	
		
		//echoo($vlMaterAtualizado);
	}else{
		$strContratoEventoSituacao = $vocontratoMATER->getCodigoContratoFormatado(true, true);
		$vlMaterAtualizado = $vo->vlGlobal;
	}	
	
	//echo "VALOR ".$vlMaterAtualizado;
	$colecaoPercentuaisPorItem = getArrayPercentuaisExecucaoContrato($vocontratoMATER, $vlMaterAtualizado);
		
	//var_dump($vo);
	$voconsulta = clone $vo;
	$voconsulta->dtReferencia = null;
}else{
	throw new excecaoGenerica("Operacao inválida!");
}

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

$idCampoTotal = "idCampoTotalSimulacao";
$idCampoPercTotalAnteriorAcres = "idCampoPercTotalAnteriorSimulacaoAcres";
$idCampoPercTotalAnteriorSupres = "idCampoPercTotalAnteriorSimulacaoSupres";
$idCampoPercentualTotal = "idCampoPercentualTotalSimulacao";

$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($vo->vocontrato);
$vlPercenAcrescimoLegal = getPercentualAcrescimoLegal($vocontratoinfo);
?>

<!DOCTYPE html>
<HEAD>
<?=setTituloPagina($titulo)?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>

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

function simularVlContratoItem(pArrayItem, pCampoChamada=null){
	return getValorContratoEventoItem(pArrayItem, pCampoChamada, <?=$nmVariavelJSTpContratoEventoAcrescimo?>);
}

function getValorMoedaHTML(vl, qtcasasdecimais = 2, comCifrao=false){
	var retorno = "";
	if(comCifrao){
		retorno = "R$ ";
	}
	return retorno+getValorMoedaComoStringComSeparadorMilhar(vl, qtcasasdecimais, true);
}

function setValorPercentual(pCampoChamada, pVlOriginal, pNmCampoVlAlterado, pNmCampoPercentual, pNmCampoPercAnteriorAcres, pNmCampoPercAnteriorSupres) {
	//alert(pNmCampoPercAnteriorAcres);
	var vlPercentualLimiteLegal = parseFloat(<?=($vlPercenAcrescimoLegal)?>);

	//artifico para pegar o campo que contem o valor do item do mater atualizado
	var nmCampoVlItemMATERAtualizado = pNmCampoVlAlterado.replaceAll("<?=voContratoEventoItem::$idVlItemHidden?>", "<?=voContratoEventoItem::$idVlMaterAtualizadoHidden?>");
	var nmCampoVlItem = pNmCampoVlAlterado.replaceAll("<?=voContratoEventoItem::$idVlItemHidden?>", "<?=voContratoEventoItem::$idVlItemAtualHidden?>");
	var nmCampoVlItemAlterado = pNmCampoVlAlterado;
	var nmCampoQTDtemMATER = pNmCampoVlAlterado.replaceAll("<?=voContratoEventoItem::$idVlItemHidden?>", "<?=voContratoEventoItem::$ID_REQ_VlReferenciaMater?>");
	var nmCampoQTDItem = pNmCampoVlAlterado.replaceAll("<?=voContratoEventoItem::$idVlItemHidden?>", "<?=voContratoEventoItem::$ID_REQ_VlReferenciaAtual?>");
	var nmCampoQTDItemSimulado = pNmCampoVlAlterado.replaceAll("<?=voContratoEventoItem::$idVlItemHidden?>", "<?=voContratoEventoItem::$idQTDItemHidden?>");

	var vlItemAtual = getValorCampoMoedaComoNumeroValido(getElementByIdValido(nmCampoVlItem));
	var vlItemAlterado = getValorCampoMoedaComoNumeroValido(getElementByIdValido(nmCampoVlItemAlterado));
	//alert(vlItemAtual + " " + vlItemAlterado);
	
	//qtd do termo vigente
	var campoQTDItem = getElementByIdValido(nmCampoQTDItem);
	//atd simulada
	var campoQTDItemSimulado = getElementByIdValido(nmCampoQTDItemSimulado);
	
	var campoQTDItemMATER = getElementByIdValido(nmCampoQTDtemMATER);
	var campoVlItemMATERAtualizado = getElementByIdValido(nmCampoVlItemMATERAtualizado);
	if(campoVlItemMATERAtualizado == null || campoQTDItemMATER == null){
		exibirMensagem("Erro ao buscar valor do item atualizado no contrato MATER!");
		return;
	}
	var vlItemMATERAtualizado = getValorCampoMoedaComoNumeroValido(campoVlItemMATERAtualizado);
	var QTDItemMATER = getValorCampoMoedaComoNumeroValido(campoQTDItemMATER);
	var qtdItem = getValorCampoMoedaComoNumeroValido(campoQTDItem);
	var qtdItemSimulado = getValorCampoMoedaComoNumeroValido(campoQTDItemSimulado);
	
	var campoVlAlterado = getElementByIdValido(pNmCampoVlAlterado);
	//alert(pNmCampoPercentual);
	var campoPercentual = getElementByIdValido(pNmCampoPercentual);
	var campoPercAnterior = getElementByIdValido(pNmCampoPercAnteriorAcres);
	var campoPercAnteriorSupres = getElementByIdValido(pNmCampoPercAnteriorSupres);

	var campoIdTotalSimu = getElementByIdValido("<?=$idCampoTotal?>");
	var campoIdPercTotalSimu = getElementByIdValido("<?=$idCampoPercentualTotal?>");
	var campoIdPercTotalAnteriorSimu = getElementByIdValido("<?=$idCampoPercTotalAnteriorAcres?>");
	var campoIdPercTotalAnteriorSimuSupres = getElementByIdValido("<?=$idCampoPercTotalAnteriorSupres?>");
	
	var vlTotal = getValorCampoMoedaComoNumeroValido(campoIdTotalSimu);
	//o valor abaixo eh o usado para calcular o percentual, entao eh fixo
	var vlContratoMaterAtualizado = parseFloat(<?=($vlMaterAtualizado)?>);
	var vlTotalPerc = getValorCampoMoedaComoNumeroValido(campoIdPercTotalSimu);
	var vlPercTotalAnterior = getValorCampoMoedaComoNumeroValido(campoIdPercTotalAnteriorSimu);
	var vlPercTotalAnteriorSupres = getValorCampoMoedaComoNumeroValido(campoIdPercTotalAnteriorSimuSupres);

	//vlPercAnterior indica o percentual de acrescimo atual
	var vlPercAnterior = getValorCampoMoedaComoNumeroValido(campoPercAnterior);
	//vlPercAnteriorSupres indica o percentual de supressao atual	
	var vlPercAnteriorSupres = getValorCampoMoedaComoNumeroValido(campoPercAnteriorSupres);	
	var isAlteracaoQtd = pCampoChamada.id.indexOf("<?=voContratoEventoItem::$idQTDItemHidden?>") != -1;

	var vlAlterado = getValorCampoMoedaComoNumeroValido(campoVlAlterado);
	var vlDiferencaTEMP = vlAlterado-pVlOriginal;
	var vlDiferenca = vlDiferencaTEMP;
	var isAcrescimo = vlDiferenca > 0;
	var isSupressao = vlDiferenca < 0;	

	/*************** CONSIDERANDO RESTABELECIMENTO ***********************/
	//verifica a diferenca da referencia atual com aquela do MATER atualizado para verificar se eh restabelecimento
	var vlRestabMaximo = vlItemAtual - vlItemMATERAtualizado;
	var vlRestabMaximoAbs = Math.abs(vlRestabMaximo);

	var qtdDiferencaEquiv = qtdItemSimulado-qtdItem;
	var qtdRestabMaximo = qtdItem - QTDItemMATER;
	var qtdRestabMaximoAbs = Math.abs(qtdRestabMaximo);
	
	var permiteRestabelecimento = vlRestabMaximo < 0;		
	
	//alert(qtdItemSimulado + "-" + vlRestabMaximo + "-" + QTDItemMATER);
	var vlRestabelecido = 0;
	var qtdRestabelecidoEquiv = 0;		
	var isRestabelecimento = permiteRestabelecimento && isAcrescimo;
	if(isRestabelecimento){			
		var vlDiferencaRestab = vlItemAlterado - vlItemMATERAtualizado;
		var qtdDiferencaRestab = qtdItemSimulado - QTDItemMATER;
		vlRestabelecido = vlRestabMaximoAbs + vlDiferencaRestab;
		qtdRestabelecidoEquiv = qtdRestabMaximoAbs + qtdDiferencaRestab;
		
		if(vlDiferencaRestab > 0){
			//alert("tem saldo a acrescer");
			vlRestabelecido = vlRestabMaximoAbs;
			qtdRestabelecidoEquiv = qtdRestabMaximoAbs;
		}		
	}		

	/*vlItemAtual
	vlItemAlterado
	vlItemMATERAtualizado*/					

	var temVlAlterado = vlItemAtual != vlItemAlterado;
	var vlIncidePercentual = 0;
	var qtdIncidePercentualEquiv = 0;
	
	if(isSupressao || isAcrescimo){
		vlIncidePercentual = Math.abs(vlDiferencaTEMP);
		qtdIncidePercentualEquiv = Math.abs(qtdDiferencaEquiv);
		//alert(vlIncidePercentual);
		if(isRestabelecimento){
			//O RESTABELECIMENTO EH UMA DIMINUICAO DA SUPRESSAO
			//E O SALDO REMANECESCENTE, SE EXISTIR, SERA ACRESCIMO
			vlIncidePercentual -= vlRestabelecido;
			qtdIncidePercentualEquiv -= qtdRestabelecidoEquiv;
		} 
	} 

	var msgcompl = ", sendo considerado apenas o valor de "+getValorMoedaHTML(vlIncidePercentual,2,true)+".";
	var msgQtdIncidePercentualEquiv = " (equivalente a "+getValorMoedaHTML(qtdIncidePercentualEquiv)+" un.)";
	if(vlIncidePercentual <= 0){
		isAcrescimo = false;
		vlIncidePercentual = 0;
		qtdIncidePercentualEquiv = 0;
		msgcompl = "";
		msgQtdIncidePercentualEquiv = "";
	}
	var vlPercIncidenciaRestabelecimento = 0;
	vlPercIncidenciaRestabelecimento = (100*(vlIncidePercentual)/pVlOriginal);
	vlPercIncidenciaRestabelecimento = +vlPercIncidenciaRestabelecimento.toFixed(2);

	if(isRestabelecimento){
		var rest = ""; 
		if(isAcrescimo){
			rest = " + Acréscimo";
		}		
		alert("Restabelecimento" + rest);	
	}else if(isSupressao){
		alert("Supressão");	
	}else if(isAcrescimo){
		alert("Acréscimo");
	}	

	var msgQtdRestabequiv = " (equivalente a "+getValorMoedaHTML(qtdRestabelecidoEquiv)+" un.)";
	
	if(temVlAlterado){
		//vlIncidePercentual = qtdItemSimulado - vlRestabelecido;
		
		msgcompl = msgQtdRestabequiv + msgcompl;
		
		if(permiteRestabelecimento){
			exibirMensagem("ATENÇÃO: Quanto aos percentuais legais, não incidirá o restabelecimento de " + getValorMoedaHTML(vlRestabelecido,2,true) 
					+ msgcompl + msgQtdIncidePercentualEquiv + ".");
		}else{
			//alert(vlRestabMaximo);			
			exibirMensagem("Valor a incidir percentual legal aproximado: " + getValorMoedaHTML(vlIncidePercentual,2,true) + msgQtdIncidePercentualEquiv + ".");			
		}				
	}	
	/**************************************/
	//aqui se define o valor que vai servir para dar o percentual legal
	//vlDiferenca = vlIncidePercentual;
	var vlPerc = (100*(vlDiferenca)/pVlOriginal);
	vlPerc = +vlPerc.toFixed(2);
	var valorPercentualDiferencaAnterior = (100*(vlDiferenca/vlTotal));
	valorPercentualDiferencaAnterior = +valorPercentualDiferencaAnterior.toFixed(2);
	
	var vlPercIncidenciaRestabelecimentoTotal = (100*(vlIncidePercentual)/vlTotal);
	vlPercIncidenciaRestabelecimentoTotal = +vlPercIncidenciaRestabelecimentoTotal.toFixed(2);

	//o % do que foi restabelecido sera sempre em relacao ao mater
	var vlPercRestabelecido = (100*(vlRestabelecido)/vlItemMATERAtualizado);
	vlPercRestabelecido = +vlPercRestabelecido.toFixed(2);

	var vlPercRestabelecidoTotal = (100*(vlRestabelecido)/vlContratoMaterAtualizado);
	vlPercRestabelecidoTotal = +vlPercRestabelecidoTotal.toFixed(2);
	
	var isPercValido = !isNaN(vlPerc) && isFinite(vlPerc);	
	var vlTotalAlterado = vlTotal + vlDiferenca;
	//alert("diferenca:" + vlDiferenca + "| total.referencia: " + vlContratoMaterAtualizado);		
	var vlTotalPercTemp = (100*(vlDiferenca/vlContratoMaterAtualizado));

	if(isPercValido){
		//alert(1);
		//vlPerc eh o percentual matematico da alteracao
		setValorCampoMoedaComSeparadorMilhar(campoPercentual, vlPerc, 2);

		if(isAlteracaoQtd){
			//so incidirá o valor no % acrescimo se nao se tratar de restabelecimento 
			if(isRestabelecimento){
				//so aumenta % de acrescimo para o remanescente
				vlPercAnterior = vlPercAnterior + vlPercIncidenciaRestabelecimento;
				//atualiza o percentual de acrescimo
				vlPercTotalAnterior = vlPercIncidenciaRestabelecimentoTotal;

				//SUPRESSAO
				//DIMINUI o percentual de supressao para o restabelecimento
				//alert(vlPercRestabelecido);
				vlPercAnteriorSupres = vlPercAnteriorSupres - vlPercRestabelecido;				
				vlPercTotalAnteriorSupres = vlPercTotalAnteriorSupres - vlPercRestabelecidoTotal;				
				
			}else if(isAcrescimo){
				vlPercAnterior = vlPercAnterior + vlPerc;
				vlPercTotalAnterior = valorPercentualDiferencaAnterior;
			}else{
				vlPercAnteriorSupres = vlPercAnteriorSupres + vlPerc;				
				vlPercTotalAnteriorSupres = valorPercentualDiferencaAnterior;
			}

			setValorCampoMoedaComSeparadorMilhar(campoPercAnterior, vlPercAnterior, 2);
			//alert(vlPercAnterior);
			//alert(3);
			setValorCampoMoedaComSeparadorMilhar(campoPercAnteriorSupres, vlPercAnteriorSupres, 2);
			//alert(vlPercAnteriorSupres);
			//alert(4);
			setValorCampoMoedaComSeparadorMilhar(campoIdPercTotalAnteriorSimu, vlPercTotalAnterior, 2);
			//alert(4);			
			setValorCampoMoedaComSeparadorMilhar(campoIdPercTotalAnteriorSimuSupres, vlPercTotalAnteriorSupres, 2);							
			//alert(5);		
			if(vlPerc > vlPercentualLimiteLegal){
				exibirMensagem("ATENÇÃO: limite de acréscimo legal('<?=getMoeda($vlPercenAcrescimoLegal)?>%') POR ITEM extrapolado.");
			}
		}
	}else{
		campoPercentual.value="Erro";
		campoPercAnterior.value="Erro";
		campoPercAnteriorSupres.value="Erro";
	}	

		//alert(vlTotalPercTemp);
		vlTotalPercTemp = +vlTotalPercTemp.toFixed(2);
		//alert(vlTotalPercTemp);
		vlTotalPerc = vlTotalPerc + vlTotalPercTemp;
		
		//alert("perc.anterior.item:"+vlPercAnterior + "|perc a somar: " + vlTotalPercTemp + "|total.perc.anterior:" + vlPercTotalAnterior);
		//alert(4);
		setValorCampoMoedaComSeparadorMilhar(campoIdTotalSimu, vlTotalAlterado, 4);
		//alert(5);
		setValorCampoMoedaComSeparadorMilhar(campoIdPercTotalSimu, vlTotalPerc, 2);

		if(vlTotalPerc > vlPercentualLimiteLegal){
			exibirMensagem("ATENÇÃO: limite de acréscimo legal('<?=getMoeda($vlPercenAcrescimoLegal)?>%') DO CONTRATO extrapolado. Verifique se o acréscimo se dará 'POR LOTE'.");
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
			<TR>
	            <TH class="campoformulario" colspan=4>
	            <div id="<?=voContratoEventoItem::$NmDivDadosContratoEvento?>">
				<?php		
				echo getDadosContratoEvento(null, $vo);
				
				//varDumpAdmin($colecao);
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
	<DIV class="textoseparadorgrupocampos">&nbsp;Item(ns) - <?=$tamanho?> registros (com valores unitários ATUALIZADOS, <?=getTextoHTMLDestacado("cujos termos foram assinados", "red", false)?>):</DIV>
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
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                		//echoo($registro[voContratoEventoItem::$nmAtrSqLote]);
                        $voAtual = new voContratoEventoItem();
                        $voAtual->getDadosBanco($registro); 
                                                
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
                        		$nmClasseDiferente = "tabeladadosdestacado";                        		
                        		$nmClasseAcrescimo = $nmClasseAcrescimoRestante = $nmClasseOK;                        		
                        		
                        		$chaveItem = $voAtual->getValorChaveItemIsolado();
                        		$cdItem = $voAtual->cdItem;
                        		
                        		$voItemAtual = $colecaoVOItensAtuais[$chaveItem];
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
                        		//varDumpAdmin($arrayPercentuais);
                        		
                        		//echoo($vlPercenAcrescimoUsado);
                        		//echoo($vlPercenAcrescimoContrato);
                        		$vlPercAcrescimoTotal += $vlPercenAcrescimoContrato;
                        		$vlPercSupressaoTotal += $vlPercenSupressaoContrato;                        		
                        		
                        		$vlPercenAcrescimoRestante = $vlPercenAcrescimoLegal - $vlPercenAcrescimoUsado;
                        
                        		if($vlPercenAcrescimoUsado > $vlPercenAcrescimoLegal){
                        			$nmClasseAcrescimo = $nmClasseAtencao;
                        		}
                        		if($vlPercenAcrescimoRestante < 0){
                        			$nmClasseAcrescimoRestante = $nmClasseAtencao;
                        		}
                        
                        		//echoo($voItemAtual->qtd);
                        		//varDumpAdmin($voItemAtual);
                        		//$vlPercenAcrescimoLegal = 100;
                        		//echoo("acrescimo $vlPercenAcrescimoUsado | supressao $vlPercenSupressaoUsado");
                        		$strInfoPercentuais = "<TD class='$nmClasseAcrescimo' nowrap>".getMoeda($vlPercenAcrescimoUsado)."%</TD>\n";
                        		$strInfoPercentuais .= "<TD class='tabeladadosdestacadoverde' nowrap>".getMoeda($vlPercenSupressaoUsado)."%</TD>\n";
                        		$strInfoPercentuais .= "<TD class='$nmClasseAcrescimoRestante' nowrap>".getMoeda($vlPercenAcrescimoRestante)."%</TD>\n";
                        		
                        		$nmClassQtd = $nmClassVlUnitario = $nmClassFator = $nmClassVlItem = "tabeladadosalinhadodireita";
                        		//if($voItemAtual!=null){
	                        		if($qtdMater != $qtdAtual){
	                        			$nmClassQtd = $nmClasseDiferente;
	                        		}
	                        		if($vlUnitarioMater != $vlUnitarioAtual){
	                        			$nmClassVlUnitario = $nmClasseDiferente;
	                        		}                        		
	                        		if($fatorMater != $fatorAtual){
	                        			$nmClassFator = $nmClasseDiferente;
	                        		}
	                        		if($vlItemATUALIZADOMater != $vlItemAtual){
	                        			$nmClassVlItem = $nmClasseDiferente;
	                        		} 
                        		//}
                        		$strInfoAtual = "<TD class='$nmClassQtd' nowrap>".getMoeda($qtdAtual)."</TD>\n";
                        		$strInfoAtual .= "<TD class='$nmClassVlUnitario' nowrap>".getMoeda($vlUnitarioAtual,4)."</TD>\n";
                        		$strInfoAtual .= "<TD class='$nmClassFator' nowrap>".getMoeda($fatorAtual)."</TD>\n";
                        		$strInfoAtual .= "<TD class='$nmClassVlItem' nowrap>".getMoeda($vlItemAtual,4)."</TD>\n";  
                        		
                        		//$arrayVlPercPorItem[$chaveItem]=$vlPercenAcrescimoUsado-$vlPercenSupressaoUsado;
                       ?>        
		<TR>	
                    <TD class="tabeladados" nowrap><?php echo $voAtual->getValorHTMLItemLote();?></TD>
                    <?=$strInfoPercentuais?>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($qtdMater);?></TD>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($vlUnitarioMater,4);?></TD>
					<TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($fatorMater);?></TD>
                    <TD class="tabeladadosalinhadodireita" nowrap><?=getMoeda($vlItemATUALIZADOMater,4);?></TD>
                    <?=$strInfoAtual?>
        </TR>        
        	<?php
                }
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
					. "<TH class='headertabeladados' width='1%' nowrap>Qtd.</TH>"
					. "<TH class='headertabeladados' width='1%' nowrap>Vl.Unitário</TH>"
							. "<TH class='headertabeladados' width='1%' nowrap>Fator</TH>"
									. "<TH class='headertabeladados' width='1%' nowrap>Valor</TH>"
											. "<TH class='headertabeladados' width='1%' >(%)Simulado</TH>"
													. "<TH class='headertabeladados' width='1%' >(%)Acres.Ref</TH>"
															. "<TH class='headertabeladados' width='1%' >(%)Supres.Ref</TH>";
			
															$tituloSimulacaoConteudo .= "</TR>";
			
															// echo $tituloSimulacaoConteudo;
															$tamCampoMoeda = 15;
			
															$evntKeyup = "onkeyup='formatarCampoMoedaComSeparadorMilhar(this, 4, event);'";
			
															$tamanho = 0;
															if (!isColecaoVazia($colecao)){
																$tamanho = sizeof($colecao);
															}
			
															for($i = 0; $i < $tamanho; $i ++) {
																//zera o nome dos campos
																$idQtd = voContratoEventoItem::$idQTDItemHidden;
																$idVlUnit = "vu";
																$idFator = "fa";
																$idVlItem = voContratoEventoItem::$idVlItemHidden;
																$idVlItemMaterAtualizado = voContratoEventoItem::$idVlMaterAtualizadoHidden;
																$idVlReferenciaMater = voContratoEventoItem::$ID_REQ_VlReferenciaMater;
																$idVlReferenciaAtual = voContratoEventoItem::$ID_REQ_VlReferenciaAtual;
																$idPercentual = "perc";																
			
																$registro = $colecao [$i];
																$voEventoAtual = new voContratoEvento ();
																$voEventoAtual->getDadosBanco ( $registro );
			
																$voAtual = new voContratoEventoItem ();
																$voAtual->getDadosBanco ( $registro );
																$chave = $voAtual->getValorChaveItemIsolado ( "_" );
																// $chave = $voAtual->cdItem;
																// echoo($chaveIsolada);
			
																$idCampoQtd = $idQtd . $chave;
																$idCampoVU = $idVlUnit . $chave;
																$idCampoFa = $idFator . $chave;
																$idVlItem = $idVlItem . $chave;
																$idVlItemMaterAtualizado = $idVlItemMaterAtualizado . $chave;
																$idVlReferenciaMater = $idVlReferenciaMater . $chave;
																$idVlReferenciaAtual = $idVlReferenciaAtual . $chave;
			
																$idVlPercentual = $idPercentual . $chave;
																$idPercAnteriorAcres = "perc_acres" . $chave;
																$idPercAnteriorSupres = "perc_supres" . $chave;
			
																// echo $idCampoQtd;
			
																$nmCampoTpContratoEvento = voContratoEvento::$ID_REQ_TIPO_SIMULACAO;
																$arraySimulVlItem [0] = $idCampoVU;
																$arraySimulVlItem [1] = $idCampoQtd;
																$arraySimulVlItem [2] = $idCampoFa;
																$arraySimulVlItem [3] = $idVlItem;
																$arraySimulVlItem [4] = $nmCampoTpContratoEvento;
			
																$arrayNmCamposBorracha [] = $idCampoVU;
																$arrayNmCamposBorracha [] = $idCampoQtd;
																$arrayNmCamposBorracha [] = $idCampoFa;
																$arrayNmCamposBorracha [] = $idVlItem;
																// $arrayNmCamposBorracha[]=$nmCampoTpContratoEvento;
			
																$nmVarVlContratoEvItem = "nmVarVlContratoEvItem" . $chave;
			
																$chaveitemisolado = $voAtual->getValorChaveItemIsolado ();
																$voitemAtualizado = $colecaoVOItensAtuais [$chaveitemisolado];
																if ($voitemAtualizado == null) {
																	$voitemAtualizado = $colecaoItensMATER [$chaveitemisolado];
																}
																// varDumpAdmin($voitemAtualizado);
			
																$qtdOriginal = $voAtual->qtd;
																$vlOriginal = $voAtual->vlItem;
																$vlUnitarioOriginal = $voAtual->vlUnitario;
			
																$qtdOriginal = $voitemAtualizado->qtd;
																$vlOriginal = $voitemAtualizado->vlItem;
																$vlUnitarioOriginal = $voitemAtualizado->vlUnitario;
																
																$eventoJS = "onChange";			
																// echo "var retornoVlItemAnterior=$vlOriginal;";
																$jsPercentual = "setValorPercentual(this, $vlOriginal, '$idVlItem', '$idVlPercentual','$idPercAnteriorAcres','$idPercAnteriorSupres');";
																$js = "  $evntKeyup $eventoJS=\"simularVlContratoItem($nmVarVlContratoEvItem);$jsPercentual\"";
																$jsThis = " $evntKeyup $eventoJS=\"simularVlContratoItem($nmVarVlContratoEvItem, this);$jsPercentual\"";
			
																$tituloSimulacaoConteudo .= "\n" . getTagHTMLAbreJavaScript () . "\n" . getColecaoComoVariavelJS ( $arraySimulVlItem, $nmVarVlContratoEvItem ) . getTagHTMLFechaJavaScript () . "\n";
			
																$arrayPercentuais = $colecaoPercentuaisPorItem [$chaveitemisolado];
																$vlPercenAcrescimoUsado = $arrayPercentuais [0];
																$vlPercenSupressaoUsado = $arrayPercentuais [1];
																$vlPercenAcrescimoContrato = $arrayPercentuais [2];
																$vlPercenSupressaoContrato = $arrayPercentuais [3];
																/*$vlsimuladoitem = floatval ( $vlPercenAcrescimoUsado ) - floatval ( $vlPercenSupressaoUsado );
																$vlsimuladocontrato = floatval ( $vlPercenAcrescimoContrato ) - floatval ( $vlPercenSupressaoContrato );
																$vlsimuladocontratototal += $vlsimuladocontrato;*/
			
																$voitemMATERAtualizado = $colecaoItensMaterAtualizados [$chaveitemisolado];
																
																/*$dadosSimulacao = "<TR>";
																$dadosSimulacao .= "\n" . getInputHidden ( $idVlItemMaterAtualizado, $idVlItemMaterAtualizado, getMoeda ( $voitemMATERAtualizado->vlItem, 4 ) );
																$dadosSimulacao .= "\n" . getInputHidden ( $idVlReferenciaMater, $idVlReferenciaMater, getMoeda ( $voitemMATERAtualizado->getQTDRelativaPercentual (), 4 ) );
																$dadosSimulacao .= "\n" . getInputHidden ( $idVlReferenciaAtual, $idVlReferenciaAtual, getMoeda ( $qtdOriginal) );
			
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>$chaveitemisolado</TD>\n";
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idCampoQtd, $idCampoQtd, getMoeda ($qtdOriginal), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, $jsThis ) . "</TD>\n";
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idCampoVU, $idCampoVU, getMoeda ( $vlUnitarioOriginal, 4 ), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, $jsThis ) . "</TD>\n";
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idCampoFa, $idCampoFa, getMoeda ( $voAtual->fator ), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, $js ) . "</TD>\n";
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idVlItem, $idVlItem, getMoeda ( $vlOriginal, 4 ), "camponaoobrigatorioalinhadodireita", $tamCampoMoeda, null, "$jsThis" ) . "</TD>\n";
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idVlPercentual, $idVlPercentual, getMoeda ( $vlsimuladoitem ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null, "readonly" ) . "</TD>\n";
			
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idPercAnteriorAcres, $idPercAnteriorAcres, getMoeda ( $vlPercenAcrescimoUsado ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null, "readonly" ) . "</TD>\n";
																$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>" . getInputText ( $idPercAnteriorSupres, $idPercAnteriorSupres, getMoeda ( $vlPercenSupressaoUsado ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null, "readonly" ) . "</TD>\n";
																$dadosSimulacao .= "</TR>";*/
			
																$dadosSimulacao = getHTMLInfoHiddenItemContrato($voAtual, $voitemAtualizado, $voitemMATERAtualizado, $colecaoPercentuaisPorItem, $js, $jsThis);
																$tituloSimulacaoConteudo .= $dadosSimulacao;
															}
			
															$tituloSimulacaoConteudo .= "<TR>";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' colspan=4>Total:</TD>\n";
			
															// $tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >".getInputText($idCampoTotal, $idCampoTotal, getMoeda($vlMaterAtualizado), "camporeadonlyalinhadodireita", $tamCampoMoeda, null)."</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoTotal, $idCampoTotal, getMoeda ( $vlTotalAtual,4 ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoPercentualTotal, $idCampoPercentualTotal, getMoeda ( $vlsimuladocontratototal ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoPercTotalAnteriorAcres, $idCampoPercTotalAnteriorAcres, getMoeda ( $vlPercAcrescimoTotal ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null ) . "</TD>\n";
															$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladadosalinhadodireita' >" . getInputText ( $idCampoPercTotalAnteriorSupres, $idCampoPercTotalAnteriorSupres, getMoeda ( $vlPercSupressaoTotal ), "camporeadonlyalinhadodireita", $tamCampoMoeda, null ) . "</TD>\n";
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
															$tituloSimulacao .= "<TD class='conteinerfiltro' colspan=4> <b>Simulação (a partir da situação ATUAL do CONTRATO): $comboTpSimulacao </b>";
															$tituloSimulacao .= getDivHtmlExpansivel ( "simulacao", $tituloSimulacaoConteudo, true );
															$tituloSimulacao .= "</TD>";
															$tituloSimulacao .= "</TR>";
			
															echo $tituloSimulacao;
				//echo getFormularioHTMLSimulacaoAcrescimo($colecao,$colecaoVOItensAtuais, $colecaoItensMATER);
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

</BODY>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}
?>
