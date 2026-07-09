<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voContratoEvento();

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);
 
$filtro  = new filtroManterContratoEvento();
$filtro->voPrincipal = $vo;
$filtro = filtroManter::verificaFiltroSessao($filtro);
	
$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro);

$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarTelaConsultaFiltro($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

?>

<!DOCTYPE html>
<HTML>
<HEAD>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function detalhar(isExcluir) {

	if(!isRadioButtonConsultaSelecionado("rdb_consulta"))
		return;
	
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    	
    //var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];
    var chave = document.frm_principal.rdb_consulta.value;	
	/*var lupa = document.frm_principal.lupa.value;
	location.href="detalhar.php?funcao=" + funcao + "&chave=" + chave + "&lupa="+ lupa;*/
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
}

function excluir() {
	detalhar(true);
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
	if(!isRadioButtonConsultaSelecionado("rdb_consulta", false))
        return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return;";
    }
    ?>
    var chave = document.frm_principal.rdb_consulta.value;
    //alert(chave);
    location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}


//Transfere dados selecionados para a janela principal
function selecionar() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return;
		
	if (window.opener != null) {
		<?php
		$isSelecionarContratoConsumo = getAtributoHTMLGETouPOST(constantes::$ID_REQ_VO_ID) == voContratoConsumoItem::getNmTabela();
		if($isSelecionarContratoConsumo && !isAtributoValido($filtro->dtReferenciaFiltro)){
			$textotemp = "exibirMensagem('Realize a consulta selecionando uma data.');\nreturn;";
			echo($textotemp);
		}
		?>
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "<?=CAMPO_SEPARADOR?>");
				
		var sq = array[0];
		var tp = array[1];
		var ano = array[2];
		var cd = array[3];
		var tipo = array[4];
		var cdEspecie = array[5];
		var sqEspecie = array[6];
		
		window.opener.transferirDadosEvento(sq, tp, ano, cd, tipo, cdEspecie, sqEspecie);
		window.close();
	}
}

function gerarPlanilha(){
	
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
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        ?>
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            $voContratoFiltro = $filtro->voContratoEvento->vocontrato;
	            $pArray = array($voContratoFiltro,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		false,
	            		true,
	            		false,
	            		null,	            		
	            		null);
	             
	            getContratoEntradaArrayGenerico($pArray);
				?>
				</TD>
	        </TR> 
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Tipo:</TH>
	            <TD class="campoformulario" width="1%" nowrap>
				<?php                        
				$combo = new select(dominioTipoContratoEvento::getColecao());
				echo $combo->getHtmlCombo(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, $filtro->voContratoEvento->tp, true, "camponaoobrigatorio", false, "");
				
				include_once(caminho_util. "dominioSimNao.php");
				$comboSimNao = new select(dominioSimNao::getColecao());
				echo "| Reajuste.CCT: " 
						. $comboSimNao->getHtmlCombo(voContratoEvento::$nmAtrInCCT,voContratoEvento::$nmAtrInCCT, $filtro->voContratoEvento->inCCT, true, "camponaoobrigatorio", false, "");				
				
				$data = $filtro->dtReferenciaFiltro;
				echo " | Data: " . getInputTextData(filtroManterContratoEvento::$ID_REQ_DtReferenciaFiltro
						, filtroManterContratoEvento::$ID_REQ_DtReferenciaFiltro, $data);
				?>
				</TD>
				<TH class="campoformulario" nowrap width="1%">Sq.:</TH>
	            <TD class="campoformulario">
				<?php				
				echo getInputText(voContratoEvento::$nmAtrSq, voContratoEvento::$nmAtrSq, complementarCharAEsquerda($filtro->voContratoEvento->sq, "0", 3), "camponaoobrigatorio", 3);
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
                  <TH class="headertabeladados" width="1%"><?=getXGridConsulta("rdb_consulta", false)?></TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%">Sq.Hist</TH>
                  <?php 
                  }
                  ?>
					<TH class="headertabeladados" width="1%" nowrap >Sq.</TH>
					<TH class="headertabeladados" width="1%" nowrap >Tipo</TH>
					<TH class="headertabeladados" width="1%" nowrap>Carac.</TH>
                    <TH class="headertabeladados" width="80%" nowrap>Contrato</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Carac.Termo</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Dt.Referência</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Dt.Assinatura</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Início.Vigência</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Fim.Vigência</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Referencia</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Global</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=12;
                if($isHistorico){
                	$colspan++;
                }
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                        $voAtual = new voContratoEvento();
                        $voAtual->getDadosBanco($registro);  
                                                
                        $vocontratoAtual = $voAtual->vocontrato;
                        //$vocontratoAtual->getDadosBanco($registro);
                        $empresa = $registro[vopessoa::$nmAtrNome];
                        $contrato = $vocontratoAtual->getCodigoContratoFormatado(true,true,true);
                        
                        $chavecontrato = $vocontratoAtual->getValorChaveHTML();
                        
                        $arraylinkcontrato = array("../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato
                        		, "lupa.png"
                        		, null
                        		, "Detalhar"
                        		, null
                        		, true);
                        $arraylinkcontrato[8] = array(17,17);
                        //$linkdetalhar = getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato);
                        $linkdetalhar = getImagemLinkArray ($arraylinkcontrato);
                        //$contratolink = $linkdetalhar . getTextoLink($contratocodigo, "#","onClick=\"copiarFiltroTermo('$chavecontrato');\"", false, false, "linkNormal", "Seta.filtro");
                        
                        $contrato = $linkdetalhar . $contrato; 
                        if(isAtributoValido($empresa)){
                        	$contrato .= ": ".$empresa;
                        }  
                        
                        $dsCaracteristicas = $vocontratoAtual->inCaracteristicas;
                        $dsCaracteristicas = dominioCaracteristicasContrato::getDescricaoColecaoChave($dsCaracteristicas, false, dominioCaracteristicasContrato::getColecaoConsulta());
                        
                        $dsCaracEvento = $voAtual->inCaracteristicas;
                        $dsCaracEvento = dominioCaracteristicasContratoEvento::getDescricaoColecaoChave($dsCaracEvento, false);
                        
                        $tipo = $voAtual->tp;
                        //$tipo = getTextoHTMLDestacado(dominioTipoContratoEvento::getDescricao($tipo), dominioTipoContratoEvento::getCorTipoEvento($tipo), false);
                        $tipo = $voAtual->getDSTipo(true);     
                                                
                        
                        $array = getArrayHTMLInfoTermoNaoNumerado($voAtual);
                        $classLinha = $array[1];
                        $isTermoNaoNumerado = $array[0];
                        $strONMouse = "";
                        if($isTermoNaoNumerado){
                        	$strONMouse = getJSTextoHTMLTabelaTagMouseOver(vocontrato::$DS_TERMO_NAO_NUMERADO);
                        }
                        
                        echo getHTMLAbreTRConsulta($voAtual, true, $classLinha, $strONMouse);
                ?>
                    <TD class="tabeladados">                    
                    <?php echo getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual);?>					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][voContratoEvento::$nmAtrSqHist], "0", TAMANHO_CODIGOS);?></TD>
                  <?php 
                  }
                  ?>                    
                    <TD class="tabeladados" width="1%" nowrap><?php echo complementarCharAEsquerda($voAtual->sq, "0", 3);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo $tipo;?></TD>
                    <TD class="tabeladados" ><?php echo $dsCaracEvento;?></TD>
                    <TD class="tabeladados" ><?php echo $contrato;?></TD>
                    <TD class="tabeladados" ><?php echo $dsCaracteristicas;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getTextoHTMLNegrito(getData($voAtual->dtReferencia));?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($vocontratoAtual->dtAssinatura);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($vocontratoAtual->dtVigenciaInicial);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($vocontratoAtual->dtVigenciaFinal);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->vlMensal);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->vlGlobal);?></TD>
                </TR>					
                <?php
				}	
				
				if($filtro->temColecaoTotalizadores()){
					$arrayTotalizadores = $filtro->getColecaoTotalizadores();
					$colspanTotalizador = $colspan - sizeof($arrayTotalizadores)+1;
					//var_dump($arrayTotalizadores);
					?>
	                <TR>
	                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspanTotalizador?>>TOTAL:</TD>
	                    <TD class="totalizadortabeladadosalinhadodireita"><?php echo getMoeda($arrayTotalizadores[filtroManterContratoItem::$nmColValorItem])?></TD>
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
                            //nao vai ter o selecionar porque ja inclui direto
                            /*$arrayBotoesARemover = array(constantes::$CD_FUNCAO_ALTERAR);
                            echo getBotoesRodapeComRestricao($arrayBotoesARemover, true, array(constantes::$CD_FUNCAO_EXCLUIR));*/
                            echo getBotoesRodape();
                            ?>
                            <TD class='botaofuncao'>
                            <?php 
                            //echo getBotaoValidacaoAcesso("bttExportar", "Gerar.Planilha.Itens", "botaofuncaop", false, false,true,false,"onClick='javascript:gerarPlanilha();' accesskey='g'");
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
