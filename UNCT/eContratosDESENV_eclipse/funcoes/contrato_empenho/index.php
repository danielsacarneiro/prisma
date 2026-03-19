<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voContratoEmpenho();

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterContratoEmpenho();
$filtro->voPrincipal = $vo;
$filtro = filtroManter::verificaFiltroSessao($filtro);
	
$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro, true);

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
	
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    	
    var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];	
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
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
}

function alterar() {

	if(!isApenasUmCheckBoxSelecionado("rdb_consulta"))
		return;	
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }
    ?>
    var chave = retornarValoresCheckBoxesSelecionadosComoArray("rdb_consulta")[0];
    //alert(chave);
    location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function selecionar() {
	exibirMensagem("Operação não permitida. Não há necessidade de selecionar registros nessa função!");
	/*if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
		
	if (window.opener != null) {
		var str = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);
		//alert(str);						
		window.opener.transferirDadosEventoItens(str);
		window.close();
	}*/
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina($vo::getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar()">
	  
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
	            $vocontratofiltro = $filtro->vocontratoempenho->vocontrato;
	            //varDumpAdmin($vocontratofiltro);
	            //varDumpAdmin($filtro->vocontratoempenho);
	            $pArray = array($vocontratofiltro,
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
	            <TD class="campoformulario" width="1%">
				<?php                        
				$combo = new select(dominioTipoContratoEmpenho::getColecao());
				echo $combo->getHtmlCombo(voContratoEmpenho::$nmAtrTipo, voContratoEmpenho::$nmAtrTipo, $filtro->vocontratoempenho->tipo, true, "camponaoobrigatorio", false, "");
				?>
				</TD>
				<TH class="campoformulario" nowrap width="1%">Empenho.:</TH>
	            <TD class="campoformulario">
				<?php				
				echo "Ano.: " . getInputText(voContratoEmpenho::$nmAtrAno, voContratoEmpenho::$nmAtrAno, $filtro->vocontratoempenho->ano, "camponaoobrigatorio", 5);
				echo "UG.: " . getInputText(voContratoEmpenho::$nmAtrCdUG, voContratoEmpenho::$nmAtrCdUG, $filtro->vocontratoempenho->cdUG, "camponaoobrigatorio", 7);
				echo "Num.: " . getInputText(voContratoEmpenho::$nmAtrCd, voContratoEmpenho::$nmAtrCd, complementarCharAEsquerda($filtro->vocontratoempenho->cd, "0", 6), "camponaoobrigatorio", 7);
				echo "Doc.SEI: " . getInputText(voContratoEmpenho::$nmAtrNumDocSEI, voContratoEmpenho::$nmAtrNumDocSEI, $filtro->vocontratoempenho->numDocSEI, "camponaoobrigatorio", 10);
				?>
				</TD>				
	        </TR>
	        			<TR>
	            <TH class="campoformulario" nowrap width="1%">Período:</TH>
	            <TD class="campoformulario" colspan=3> 
               				<INPUT type="text" 
                        	       id="<?=filtroManterContratoEmpenho::$ID_REQ_DtInicial?>" 
                        	       name="<?=filtroManterContratoEmpenho::$ID_REQ_DtInicial?>" 
                        			value="<?php echo($filtro->dtinicial);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" > a               
                        	<INPUT type="text" 
                        	       id="<?=filtroManterContratoEmpenho::$ID_REQ_DtFinal?>" 
                        	       name="<?=filtroManterContratoEmpenho::$ID_REQ_DtFinal?>" 
                        			value="<?php echo($filtro->dtfinal);?>" 
                        			onkeyup="formatarCampoData(this, event, false);" 
                        			class="camponaoobrigatorio" 
                        			size="10" 
                        			maxlength="10" >
				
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
                  <TH class="headertabeladadosalinhadocentro" width="1%"><?=getXGridConsulta("rdb_consulta", true)?></TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%">Sq.Hist</TH>
                  <?php 
                  }
                  ?>                  
                  <TH class="headertabeladados" width="60%" nowrap>Contrato</TH>
                  	<TH class="headertabeladados" width="1%" nowrap>Doc.</TH>
                    <TH class="headertabeladados" width="1%" nowrap>UG</TH>                    
					<TH class="headertabeladados" width="1%" nowrap>Empenho</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Doc.SEI</TH>
					<TH class="headertabeladados" width="1%" nowrap>Data</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Valor</TH>					
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=7+1;
                if($isHistorico){
                	$colspan++;
                }
                
                $vlNE = 0;
                $vlNA = 0;
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                		$voAtual = new voContratoEmpenho();
                        $voAtual->getDadosBanco($registro);  
                                                
                        $vocontratoAtual = $voAtual->vocontrato;
                        //$vocontratoAtual->getDadosBanco($registro);
                        $empresa = $registro[vopessoa::$nmAtrNome];
                        $contrato = $vocontratoAtual->getCodigoContratoFormatado(true,true);
                        $contratolink = getLinkMovimentacoesContrato($vocontratoAtual, true, true);
                        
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
                        
                        $contratolink .= $linkdetalhar;
                        $contrato .= $contratolink;
                        if(isAtributoValido($empresa)){
                        	$contrato .= ": ".$empresa;
                        }
                        
                        $numempenho = $voAtual->getNumEmpenhoFormatado();
                        if($voAtual->tipo == dominioTipoContratoEmpenho::$CD_TIPO_NE){
                            $vlNE = $registro[filtroManterContratoEmpenho::$NmColValorTotalTpDoc];                           
                        }else{
                            $vlNA = $registro[filtroManterContratoEmpenho::$NmColValorTotalTpDoc];
                        }
                        
                        echo getHTMLTRAbreConsulta($voAtual);
                ?>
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
                    <TD class="tabeladados"><?=$contrato;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=documentoPessoa::getNumeroDocFormatado($voAtual->numDOCCredor);?></TD>
					<TD class="tabeladados" width="1%" nowrap><?=$voAtual->cdUG;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=$numempenho;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getDocExibicaoPadraoEconti($voAtual->numDocSEI);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtual->data);?></TD>                    
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->valor,2);?></TD>
                </TR>					
                <?php
				}	
				
				if($filtro->temColecaoTotalizadores()){
					$arrayTotalizadores = $filtro->getColecaoTotalizadores();
					$colspanTotalizador = $colspan - sizeof($arrayTotalizadores)+1;
					//var_dump($arrayTotalizadores);
					?>
	                <TR>
	                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspanTotalizador?>>TOTAL NE:</TD>
	                    <TD class="totalizadortabeladadosalinhadodireita"><?php echo getMoeda(subtrair($vlNE, $vlNA))?></TD>
	                </TR>				
	                <TR>
	                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspanTotalizador?>>TOTAL DOCS:</TD>
	                    <TD class="totalizadortabeladadosalinhadodireita"><?php echo getMoeda($arrayTotalizadores[voContratoEmpenho::$nmAtrValor])?></TD>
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
                            //$arrayBotoesARemover = array(constantes::$CD_FUNCAO_SELECIONAR);
                            echo getBotoesRodapeComRestricao($arrayBotoesARemover, true);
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
