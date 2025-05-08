<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."selectExercicio.php");

try{
//inicia os parametros
inicio();
$chave = @$_GET["chave"];
$titulo = "DETALHAR " . voContratoInfo::getTituloJSPReajusteConsolidacao();
setCabecalho($titulo);

$vocontratoinfo = new voContratoInfo();
$dbdemandacontratoinfo = new dbContratoInfo();
$filtro = new filtroConsultarContratoConsolidacao(false);
/*$filtro->anoContrato = 2019;
$filtro->cdContrato = 7;
$filtro->tipoContrato = "C";*/
$filtro->isValidarConsulta = false;
$filtro->voPrincipal = new vocontrato();
$filtro->valorInicial = 0.01;
$filtro->inTemReajuste = "S";

$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;


$filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;

$colecao = $dbdemandacontratoinfo->consultarTelaConsultaConsolidacao($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$inConsultaHTML = getInConsultarHTMLString();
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
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

<?php 
//getFuncaoJSDetalhar()
?>

function detalharDemandaRendimento(){
	funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }
	chave = document.frm_principal.rdb_consulta.value;
    url = "../demanda_gestao/detalharDemandaRendimento.php?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);
}

</SCRIPT>
<?=setTituloPagina($titulo)?>
</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="<?=getLinkManter("detalharDemandaUsuarioMes.php");?>">

<INPUT type="hidden" name="utilizarSessao" value="N">
<INPUT type="hidden" id="numTotalRegistros" value="<?=$numTotalRegistros?>">
<INPUT type="hidden" name="consultar" id="consultar" value="N">    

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
			<TR>
                <TH class="campoformulario" nowrap width="1%">
                       <?php                        
                        	/*$comboMeses = new select(dominioMeses::getColecao());
                        	echo "Mês " . $comboMeses->getHtmlCombo(filtroConsultarDemandaUsuario::$ID_REQ_MES
                        			,filtroConsultarDemandaUsuario::$ID_REQ_MES
                        			,$filtro->mesFiltro
                        			, true
                        			, "camponaoobrigatorio"
                        			, true
                        			, " onChange='frm_principal.submit();'");
                        	
                        	$selectExercicio = new selectExercicio ();
                        	echo " Ano ". $selectExercicio->getHtmlCombo (voDemanda::$nmAtrAno, 
                        			voDemanda::$nmAtrAno, 
                        			$ano, 
                        			true
                        			, "campoobrigatorio"
                        			, false
                        			, " onChange='frm_principal.submit();' required");*/
                       ?>                
				</TH>
            </TR>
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
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Contrato</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Atual</TH>
                    <TH class="headertabeladados" width="30%" <?=$rowspan?>>Contratada</TH>
                    <TH class="headertabeladados" width="70%" <?=$rowspan?>>Objeto</TH>
                    <TH class="headertabeladados" width="15%" <?=$rowspan?>>Gestor</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Início</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Fim</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Anos</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Mensal</TH>
                    <TH class="headertabeladados" width="1%" <?=$rowspan?>>Global</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=9;
                //laco para calcular o total
                
                $numTotalDemandas = 0;
                                
                for ($i=0;$i<$tamanho;$i++) {
                	$voAtual = new vocontrato();
                	$registro = $colecao[$i];
                	$voAtual->getDadosBanco($registro);
                	
                	$voPessoa = new voPessoa();
                	$voPessoa->getDadosBanco($registro);                	 
                	                	
                	$contrato = formatarCodigoAnoComplemento($voAtual->cdContrato,
                			$voAtual->anoContrato,
                			dominioTipoContrato::getDescricao($voAtual->tipo));
                	$dsPessoa = $voPessoa->nome;
                	 
                	
                	$objeto = $registro[vocontrato::$nmAtrObjetoContrato];
                	$chaveContratoTemp = $voAtual->getValorChaveHTML();
                	$nmDivObjeto = "div".$chaveContratoTemp;
                	$objeto = truncarStringHTMLComDivExpansivel($nmDivObjeto, $objeto, 200);
                	 
                	$cdEspeciaAtual = $registro[filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual];
                	$sqEspeciaAtual = $registro[filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual];
                	$termoAtual = $cdEspeciaAtual==dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_MATER:$sqEspeciaAtual ."o $cdEspeciaAtual";
                	
                	$gestor = $registro[vocontrato::$nmAtrGestorContrato];
                	$arrayParam = array(null, $gestor, 15, true, false, "", 2);
                	$gestor = truncarStringHTMLArray($arrayParam);
                	
                	$dataFinalHtml = $datafimSQL = $registro[filtroConsultarContratoConsolidacao::$NmColDtFimVigencia];
                	$dataFinalHtml = getData($dataFinalHtml);
                		 
                ?>
                <TR class="dados">
                    <TD class="tabeladados" nowrap><?php echo $contrato . getLinkPesquisaVO($voAtual, "../contrato/movimentacaoContrato.php")?></TD>                    
                    <TD class="tabeladados" nowrap><?php echo $termoAtual?></TD>
                    <TD class="tabeladados"><?php echo $dsPessoa?></TD>
                    <TD class="tabeladados"><?php echo $objeto?></TD>
					<TD class="tabeladados" ><?php echo $gestor?></TD>
                    <TD class="tabeladados" nowrap><?php echo getData($registro[filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia])?></TD>
                    <TD class="tabeladados"><?php echo $dataFinalHtml?></TD>
                    <TD class="tabeladados" nowrap><?php echo getMoeda($registro[filtroConsultarContratoConsolidacao::$NmColPeriodoEmAnos],1)?></TD>
                    <TD class="tabeladados" nowrap><?php echo $voAtual->vlMensal?></TD>
                    <TD class="tabeladados" nowrap><?php echo $voAtual->vlGlobal?></TD>
                    </TD>
                </TR>
                			<?php
				//$tituloSimulacaoConteudo .= "<FORM name='frm_simulacao'>";
				/*$tituloSimulacaoConteudo = "<TABLE class=filtro cellpadding=0 cellspacing=0>";
				$tituloSimulacaoConteudo .= "<TR>";
				
				$tituloSimulacaoConteudo .= "<TD class='totalizadortabeladados' width='90%' nowrap>Termo.Reajuste</TD>"
									. "<TD class='totalizadortabeladados' width='1%' nowrap>Data</TD>"
									. "<TD class='totalizadortabeladados' width='1%' nowrap>Perc.%</TD>";
				
						$tituloSimulacaoConteudo .= "</TR>";					
												
						$vocontratoeventoFiltro = new voContratoEvento();
						$arrayTipoEvento = array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario());
						$arrayTipoEvento[] = dominioTipoContratoEvento::$CD_TIPO_MATER;
						$vocontratoeventoFiltro->tp = $arrayTipoEvento; 
						$voContratoAConsultarItens = clone $voAtual;
						$voContratoAConsultarItens->cdEspecie = null;
						$voContratoAConsultarItens->sqEspecie = null;
						
						$voContratoAConsultarItensMater = vocontrato::getVOContratoMater($voContratoAConsultarItens);
						
						$vocontratoeventoFiltro->vocontrato = $voContratoAConsultarItens;
						$filtroEventos = new filtroManterContratoEvento(false);
						$filtroEventos->voContratoEvento = $vocontratoeventoFiltro;
						$filtroEventos->trazerSoEventos = true;
						$ordenacao = vocontrato::getNmTabela() .".".vocontrato::$nmAtrDtAssinaturaContrato . " ASC, " . voContratoEvento::$nmAtrDtReferencia . " ASC ";
						//echo $ordenacao;
						$filtroEventos->cdAtrOrdenacao = $ordenacao; 
						//$colecaoReajustes = getColecaoContratoItensFiltro($filtroItens);
						$colecaoReajustes = getColecaoContratoItensFiltro($filtroEventos);
						
						//var_dump($voContratoAConsultarItensMater);
						$colecaoItensMater = getColecaoContratoItens($voContratoAConsultarItensMater);
						$colecaoChaveItens = getColecaoVOEntidadeDeUMAColecaoRegistro($colecaoItensMater, new voContratoEventoItem(), voContratoEventoItem::getColecaoNomeAtributosChaveItemIsolado());
						//var_dump($colecaoReajustes);
						if(isColecaoVazia($colecaoReajustes)){
							$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap> ERRO AO CONSULTAR: NÃO EXISTE CONTRATO EVENTO </TD>\n";
							$tituloSimulacaoConteudo .= $dadosSimulacao;
						}
						$tamReajuste = sizeof($colecaoReajustes);
						if($tamReajuste == 1){
							$dadosSimulacao = "<TR>";
							$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap> SEM DADOS DE REAJUSTE </TD>\n";
							$dadosSimulacao .= "</TR>";
							$tituloSimulacaoConteudo .= $dadosSimulacao;
						}else{								
							$registroReajus = $colecaoReajustes[0];
							$voEventoAtual = new voContratoEvento();
							$voEventoAtual->getDadosBanco($registroReajus);
							$vlReferencialAtual = $vlReferencialAnterior = getVlReferenciaReajusteContratoEvento($voEventoAtual, $colecaoChaveItens);
							//ignora o primeiro registro e segue
							for ($j=1;$j<$tamReajuste;$j++) {								
								$registroReajus = $colecaoReajustes[$j];
								$voEventoAtual = new voContratoEvento();
								$voEventoAtual->getDadosBanco($registroReajus);
											
								$voEventoAtualItem = new voContratoEventoItem();
								$voEventoAtualItem->getDadosBanco($registroReajus);
								
								//var_dump($colecaoChaveItens);
								$vlReferencialAtual = getVlReferenciaReajusteContratoEvento($voEventoAtual, $colecaoChaveItens); 
								$perc = 100*($vlReferencialAtual-$vlReferencialAnterior)/$vlReferencialAnterior;
									
								//$debug = "$vlReferencialAtual e $vlReferencialAnterior";
								$dadosSimulacao = "<TR>";
								$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>".$voEventoAtual->getMensagemRetornoTelaSucesso()."</TD>\n";
								$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>".getData($voEventoAtual->dtReferencia)."</TD>\n";
								$dadosSimulacao .= "<TD class='tabeladadosdestacado' nowrap>".getMoeda($perc)."%$debug</TD>\n";
								$dadosSimulacao .= "</TR>";
								
								$tituloSimulacaoConteudo .= $dadosSimulacao;
								$vlReferencialAnterior = $vlReferencialAtual;									
								//echo $dadosSimulacao;
							}
						}						
						
						$tituloSimulacaoConteudo .= "</TABLE>";*/
						
						$tituloSimulacaoConteudo = getHTMLTableReajusteContrato($voAtual);
						//$tituloSimulacaoConteudo .= "</FORM>";
				
				$tituloSimulacao = "";
				$tituloSimulacao .= "<TR>";
				$tituloSimulacao .= "<TD class='conteinerfiltro' colspan=4>";
				$tituloSimulacao .= getDivHtmlExpansivel("simulacao".$i, $tituloSimulacaoConteudo, true);
				$tituloSimulacao .= "</TD>";
				$tituloSimulacao .= "</TR>";

				echo $tituloSimulacao;

					$numTotalRegistros++;
				}				
                ?>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total:</TD>
					<TD class="totalizadortabeladadosalinhadodireita"><?=complementarCharAEsquerda($numTotalDemandas, "0", constantes::$TAMANHO_CODIGOS_SAFI)?></TD>
                </TR>
				<TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan+1?>>Total de registros(s): <?=$numTotalRegistros?></TD>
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
                            <TD class='botaofuncao'>
                            <?php 
                            echo getBotaoFechar();
                            ?>                                                        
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
