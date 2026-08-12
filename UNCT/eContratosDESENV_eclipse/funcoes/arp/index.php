<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voARP();

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterARP();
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
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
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
            	
    var chave = document.frm_principal.rdb_consulta.value;	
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
		array = retornarValorRadioButtonSelecionadoComoArray("document.frm_principal.rdb_consulta", "<?=CAMPO_SEPARADOR?>");
				
		var ano = array[0];
		var cd = array[1];
		var cdorgao = array[2];
		var dsorgao = array[4];
		var dtfimvigencia = array[5];
		var anodemanda = array[6];
		var cddemanda = array[7];

		//alert(anodemanda + " " + cddemanda);

		window.opener.transferirDadosARP(ano, cd, cdorgao,dsorgao, dtfimvigencia, anodemanda, cddemanda);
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
			<TR>
	            <TH class="campoformulario" nowrap width="1%">ARP:</TH>
	            <TD class="campoformulario" colspan=3>
				<?php
				$nminputano = voARP::$nmAtrAno;
				$selectExercicio = new selectExercicio();
				$nminputcd = voARP::$nmAtrCd;
				//$filtro = new filtroManterARP();
				echo "Cd.: " . getInputText($nminputcd, $nminputcd, complementarCharAEsquerda($filtro->voARP->cd, "0", 3), "camponaoobrigatorio", 3);
				echo "Ano: " . $selectExercicio->getHtmlCombo($nminputano,$nminputano, $filtro->voARP->ano, true, "camponaoobrigatorio", false, "");
				echo " Órgão: Cd." . getInputText(voARP::$nmAtrCdOrgaoGestor, voARP::$nmAtrCdOrgaoGestor, complementarZerosAEsquerda($filtro->voARP->cdOrgaoGestor), "camponaoobrigatorio", 3);
				echo " Ds.: " . getInputText(vogestor::$nmAtrDescricao, vogestor::$nmAtrDescricao, $filtro->voARP->voorgaogestor->descricao, "camponaoobrigatorio", 20);
				
				//$filtro = new filtroManterARP();
				echo " |Demanda:" . getInputDadosHTMLCodigoAno(voDemanda::$nmAtrAno, voDemanda::$nmAtrCd, $filtro->voARP->vodemanda->ano, $filtro->voARP->vodemanda->cd, null, true);
				echo " SEI:" . getInputText(voDemandaTramitacao::$nmAtrProtocolo, voDemandaTramitacao::$nmAtrProtocolo, $filtro->voARP->vodemanda->prt, null, 25, null, "onkeyup='formatarCampoPRT(this, event);'");
				?>
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Proc.Licitatório:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");
	            //getCampoDadosProcLicitatorio($voProcLicitatorio);
	            //$jsPL = " onChange='carregaProximoPL();' ";	            
	            $arrayParamPL = array($filtro->voARP->vopl, null, $jsPL, false, voProcLicitatorio::$ID_REQ_PROXIMO_SQ_PL);
	            getCampoDadosProcLicitatorioArray($arrayParamPL);
	            ?>
	            </TD>
	        </TR>	
			<TR>
                <TH class="campoformulario" width="1%" nowrap>Contratada:</TH>
                <TD class="campoformulario" colspan=3>
                Nome: <INPUT type="text" id="<?=vopessoa::$nmAtrNome?>" name="<?=vopessoa::$nmAtrNome?>"  value="<?php echo($filtro->nmContratada);?>"  class="camponaoobrigatorio" size="25">                
                CNPJ/CPF: <INPUT type="text" id="<?=voARP::$nmAtrCdDocPessoaContratada?>" name="<?=voARP::$nmAtrCdDocPessoaContratada?>" 
                					onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo($filtro->voARP->cdDocPessoaContratada);?>" class="camponaoobrigatorio" size="20" maxlength="18">                                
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
					<TH class="headertabeladados" width="1%" nowrap >ATA</TH>
					<TH class="headertabeladados" width="1%" nowrap >PL</TH>
                    <TH class="headertabeladados" width="90%" nowrap>Empresa</TH>
                    <TH class="headertabeladados" width="1%">Carac.</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Início</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Fim</TH>
					<TH class="headertabeladados" width="1%" nowrap>Assinatura</TH>
					<TH class="headertabeladados" width="1%" nowrap>Publicação</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Valor</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=10;
                if($isHistorico){
                	$colspan++;
                }
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                        $voAtual = new voARP();
                        $voAtual->getDadosBanco($registro);
                        $doc = $voAtual->cdDocPessoaContratada;
                        //echo $voAtual->vodemanda->cd;
                        //$vocontratoAtual->getDadosBanco($registro);
                        $empresa = $registro[vopessoa::$nmAtrNome];                        
                        
                        $arraydoccontratada = explode(constantes::$CD_CAMPO_SEPARADOR, $doc);
                        $tam = sizeof($arraydoccontratada);
                        if($tam > 1){
                        	$empresa = getTextoHTMLDestacado(constantes::$DS_MULTIPLOS_REGISTROS);
                        } 
                                                
                        $dsCaracteristicas = $voAtual->inCaracteristicas;
                        $dsCaracteristicas = dominioCaracteristicasARP::getDescricaoColecaoChave($dsCaracteristicas, false, dominioCaracteristicasARP::getColecaoConsulta());
                        
                  echo getHTMLTRAbreConsulta($voAtual);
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
                    <TD class="tabeladados" width="1%" nowrap>
                    <?php 
                    $dsorgao = $registro[vogestor::$nmAtrSigla];
                    //$dsorgao = vogestor::getDescricaoSigla($dsorgao);
                    echo formatarCodigoAno($voAtual->cd, $voAtual->ano) . "-" . $dsorgao;
                    ?>
                    </TD>
                    <TD class="tabeladados" width="1%" nowrap>
                    <?php
                    //echo formatarCodigoAnoComplemento($voAtual->vopl->cd, $voAtual->vopl->ano, dominioModalidadeProcLicitatorio::getDescricaoStatic($voAtual->vopl->cdModalidade, null, true));
                    //varDumpAdmin($voAtual->vopl);
                    echo getCodigoPLFormatado($voAtual->vopl);
                    ?>
                    </TD>
                    <TD class="tabeladados" ><?php echo $empresa;?></TD>
                    <TD class="tabeladados" ><?php echo $dsCaracteristicas;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtual->dtVigenciaInicio);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtual->dtVigenciaFim);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtual->dtAssinatura);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtual->dtPublicacao);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->valor);?></TD>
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
	                   		<TD class="botaofuncao">
	                   	    <?php 
	                   	    if($filtro->isHistorico()){
	                   	        echo getBotaoReativar($vo);
	                   	    }
	                   	    ?>
	                   	    </TD>
                            <?php 
                            //echo getBotoesRodape();
                            //nao vai ter o selecionar porque ja inclui direto
                            //$arrayBotoesARemover = array(constantes::$CD_FUNCAO_ALTERAR);
                            echo getBotoesRodapeComRestricao($arrayBotoesARemover, true);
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
