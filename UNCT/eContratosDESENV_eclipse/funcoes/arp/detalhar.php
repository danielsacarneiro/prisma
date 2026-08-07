<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

//inicia os parametros
inicio();

$vo = new voARP();
$vo->getVOExplodeChave();
//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";
$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
$vo->getDadosBanco($colecao);
putObjetoSessao($vo->getNmTabela(), $vo);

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

?>

<!DOCTYPE html>
<HEAD>
<?=setTituloPagina($vo->getTituloJSP())?>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>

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

function confirmar() {
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="<?=getFuncaoFormSubmit()?>" onSubmit="return confirmar();">
<?=inserirInputsFormDetalhar($vo);?>
 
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
            <TH class="campoformulario" nowrap>Data Assinatura:</TH>
            <TD class="campoformulario">
            	<INPUT type="text" 
            	       id="<?=voARP::$nmAtrDtAssinatura?>" 
            	       name="<?=voARP::$nmAtrDtAssinatura?>" 
            			value="<?=getData($vo->dtAssinatura);?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" readonly><?=$msgAssinatura?>
			</TD>
			<TH class="campoformulario" nowrap width="1%"><?=voDemanda::getNomeObjetoJSP().getTextoHTMLTagMouseOver("", "Numeração exclusiva do " . constantes::$nomeSistema)?>:</TH>
	        <TD class="campoformulario">
	            <?php 
	            $arrayParametroXNmAtributo = array ("cd" => voDemanda::$nmAtrCd,
	            		"ano" => voDemanda::$nmAtrAno,
	            );	             
	            getCampoDadosVOAnoCdDetalhamento($vo->vodemanda, $arrayParametroXNmAtributo);
	            ?>
	        </TD>
           </TR>
		<TR>
            </TD>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $itemNenhum = constantes::$CD_OPCAO_NENHUM;
	            $javaScript = "onClick=marcarCheckBoxesExcludentes(this, '$nmCampoCaracteristicasHtml', '$itemNenhum');";
	            $arrayParamCarac = array($nmCampoCaracteristicasHtml, $vo->inCaracteristicas, dominioCaracteristicasARP::getColecao(), 1, false, $javaScript, false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasARP::getHtmlChecksBoxDetalhamento($nmCampoCaracteristicasHtml, $vo->inCaracteristicas);
	             ?>
	            </TD>            
        </TR>
			<TR>
			<?php
			$nmTextARP = voarp::$nmAtrARP;
			$textoARP = $vo->arp;
			?>
	            <TH class="campoformulario" nowrap>ARP:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <?=getDetalhamentoHTML($nmTextARP, $nmTextARP, $textoARP)?>
	            </TD>
	        </TR>        
			<TR>
		        <TH class="campoformulario" nowrap width="1%">ARP(econti):</TH>
		        <TD class="campoformulario" colspan=3>
	            <?php 
	            $vogestor = new vogestor();
	            $vogestor->getDadosBanco($colecao);
	            echo(getDetalhamentoHTMLCodigoAno($vo->ano, $vo->cd, TAMANHO_CODIGOS_SAFI)) . getDetalhamentoHTML("", "", $vogestor->sigla) . getLinkPesquisaVO($vogestor);
	            echo getInputHidden(voARP::$nmAtrAno, voARP::$nmAtrAno, $vo->ano);
	            echo getInputHidden(voARP::$nmAtrCd, voARP::$nmAtrCd, $vo->cd);
	            echo getInputHidden(voARP::$nmAtrCdOrgaoGestor, voARP::$nmAtrCdOrgaoGestor, $vo->cdOrgaoGestor);
	            ?>
	        </TR>  
			<TR>
		        <TH class="campoformulario" nowrap width="1%"><?=getHTMLTextoSpan("PNCP.Id")?>:</TH>
		        <TD class="campoformulario" colspan=3>
	            <?php	          
	            $isDetalhamento = true;
	            $arrayCampoPNCP = array(voARP::$nmAtrIdARP_PNCP,voARP::$nmAtrIdARP_PNCP
	            , $vo->idARPPNCP, constantes::$CD_CLASS_CAMPO_READONLY);
	            $arrayCampoPNCP[6]=true;
	            $arrayCampoPNCP[7]=$isDetalhamento;
	            echo getInputTextArray($arrayCampoPNCP);	                
			    ?>			    
	        </TR>	                                		
			<?php			
	           $selectExercicio = new selectExercicio();
	           $nmEmpresa = $colecao[vopessoa::$nmAtrNome];
	           //var_dump($colecao);
			require_once (caminho_funcoes . voProcLicitatorio::getNmTabela() . "/biblioteca_htmlProcLicitatorio.php");
			getProcLicitatorioDetalhamento($vo->vopl, true);
			?>                          		
		<TR>
            <TH class="campoformulario" width="1%" nowrap>Contratada:</TH>
            <TD class="campoformulario" colspan=3>
            <?php
            	//varDumpAdmin($doccontratada);
				$array = array(vocontrato::$nmAtrContratadaContrato, voARP::$nmAtrCdDocPessoaContratada, $nmEmpresa, $vo->cdDocPessoaContratada, vocontrato::$nmAtrContratadaContrato, voARP::$nmAtrCdDocPessoaContratada);
				$array[8] = true;            	
            	$html = getComponenteHTMLContratada($array);
            	echo $html;
            ?>
            <!--  <INPUT type="text" id="<?=vocontrato::$nmAtrContratadaContrato?>" name="<?=vocontrato::$nmAtrContratadaContrato?>"  
            value="<?php echo($nmEmpresa);?>"  class="camporeadonly" size="50" readonly readonly>
            | CNPJ/CNPF:
            <INPUT type="text" id="<?=voARP::$nmAtrCdDocPessoaContratada?>" name="<?=voARP::$nmAtrCdDocPessoaContratada?>"  
            value="<?php echo(documentoPessoa::getNumeroDocFormatado($vo->cdDocPessoaContratada));?>"  onkeyup="formatarCampoCNPFouCNPJ(this, event);" class="camporeadonly" size="20" maxlength="40"  readonly>
            -->
            </TD>
        </TR>	                	        
		<TR>
            <TH class="campoformulario" nowrap>Validade:</TH>
            <TD class="campoformulario" nowrap width="1%">
            	<INPUT type="text" 
            	       id="<?=voARP::$nmAtrDtVigenciaInicio?>" 
            	       name="<?=voARP::$nmAtrDtVigenciaInicio?>" 
            			value="<?=getData($vo->dtVigenciaInicio)?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onChange='zeraValorGlobal();'
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" readonly > a
            	<INPUT type="text" 
            	       id="<?=voARP::$nmAtrDtVigenciaFim?>" 
            	       name="<?=voARP::$nmAtrDtVigenciaFim?>" 
            			value="<?=getData($vo->dtVigenciaFim)?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			onChange='zeraValorGlobal();'
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" readonly>
            	<?php
            	//$numDias = getQtdDiasEntreDatas(getDataSQL($dtVigenciaInicial), getDataSQL($dtVigenciaFinal));
            	$numDias = getQtdDiasEntreDatas($dtVigenciaInicial, $dtVigenciaFinal);
            	?>		
            	<INPUT type="text" 
            	       id="<?=vocontrato::$ID_REQ_NumDias?>" 
            	       name="<?=vocontrato::$ID_REQ_NumDias?>" 
            			value="<?php echo($numDias);?>" 
            			class="camporeadonly" 
            			size="4" 
            			readonly> (dias aprox.)
            			
			</TD>
			<TH class="campoformulario" nowrap width="1%">Datas:</TH>
               <TD class="campoformulario">
                    	Proposta: <INPUT type="text" 
                    	       id="<?=voARP::$nmAtrDtProposta?>" 
                    	       name="<?=voARP::$nmAtrDtProposta?>" 
                    			value="<?=getData($vo->dtProposta);?>"
                    			onkeyup="formatarCampoData(this, event, false);" 
                    			class="camporeadonly" 
                    			size="10" 
                    			maxlength="10" readonly>
                    			
                    	Publicação: <INPUT type="text" 
                    	       id="<?=voARP::$nmAtrDtPublicacao?>" 
                    	       name="<?=voARP::$nmAtrDtPublicacao?>" 
                    			value="<?=getData($vo->dtPublicacao)?>" 
                    			class="camporeadonly" 
                    			size="10" 
                    			maxlength="10" readonly>                    			
    		</TD>
        </TR>
		<TR>	
	<TH class="campoformulario" nowrap>Valor:</TH>
            <TD class="campoformulario" colspan=3>
            <INPUT type="text" id="<?=voARP::$nmAtrValor?>" name="<?=voARP::$nmAtrValor?>"  value="<?=getMoeda($vo->valor);?>"
            onkeyup="formatarCampoMoedaComSeparadorMilhar(this, 2, event);" 
            class="camporeadonly" size="15" readonly>
            </TD>
        </TR>
			<TR>
            <TH class="campoformulario" nowrap>Objeto:</TH>
            <TD class="campoformulario" colspan="3">
				<textarea rows=5 cols="80" id="<?=voARP::$nmAtrObs?>" name="<?=voARP::$nmAtrObs?>" class="camporeadonly" readonly><?php echo($vo->obs);?></textarea>
			</TD>
        </TR>
		<TR>
		     <TH class="campoformulario" nowrap width="1%">Documento:</TH>
		        <?php
		        /*$endereco = $voContrato->getLinkDocumento();
		        $enderecoMinuta = $voContrato->getLinkMinutaDocumento();
		        $isContratoPlanilha = $voContrato->importacao != constantes::$CD_NAO;
		        
		        $arrayRetorno = getHTMLDocumentosContratoAssinaturaSEI($voContrato);
		        $temDocsAExibir = $arrayRetorno[0];
		        $docsAexibir = $arrayRetorno[1]; 
		        $temdocPDF = $arrayRetorno[3];*/
		        $docsAexibir = "Em construção";
		        echo "<TD class='campoformulario' colspan=3>" .  $docsAexibir . "</TD>"; 
				?>													
			</TR>  
<TR>
	<TD halign="left" colspan="4">
	<DIV class="textoseparadorgrupocampos">&nbsp;</DIV>
	</TD>
</TR>        	        	
			<?php
	            echo incluirUsuarioDataHoraDetalhamento($vo);	        	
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
</FORM>

</BODY>
</HTML>