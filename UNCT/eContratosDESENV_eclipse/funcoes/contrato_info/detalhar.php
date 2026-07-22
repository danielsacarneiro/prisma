<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."selectExercicio.php");

//inicia os parametros
try{
	inicio();

$vo = new voContratoInfo();
$vo->getVOExplodeChave();
//var_dump($vo->varAtributos);
$isHistorico = ($vo->sqHist != null && $vo->sqHist != "");

$readonly = "";
$nmFuncao = "";
$readonly = "readonly";
$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarPorChaveTela($vo, $isHistorico);
$vo->getDadosBanco($colecao);

$voarp = new voARP();
$voarp->getDadosBanco($colecao);

putObjetoSessao($vo->getNmTabela(), $vo);

//echo "TESTE". $vo->vopl->cdCPL;

$nmFuncao = "DETALHAR ";
$titulo = $vo->getTituloJSP();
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

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_pessoa.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">
// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	
	return true;
}

function cancelar() {
	//history.back();
	location.href="index.php?consultar=S";	
}

function confirmar() {
	if(!isFormularioValido())
		return false;

	return confirm("Confirmar Alteracoes?");    
}

function iniciar(){
	/*var pNmCampoDiv = "<?=voContratoInfo::$NM_DIV_CONTRATO_SUBS?>";
	var pIDCampo = "<?=voContratoInfo::$nmAtrSEIContratoSubstituto?>";		
	getContratoSubstituto(pIDCampo, pNmCampoDiv);*/
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar();">
	  
<FORM name="frm_principal" method="post" action="confirmar.php" onSubmit="return confirmar();">

<?=inserirInputsFormDetalhar($vo)?>
 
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
			<?php
			if($isHistorico){
			?>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Sq.Hist:</TH>
                <TD class="campoformulario" colspan=3><INPUT type="text" value="<?php echo(complementarCharAEsquerda($vo->sqHist, "0", TAMANHO_CODIGOS));?>"  class="camporeadonlyalinhadodireita" size="5" readonly></TD>
                <INPUT type="hidden" id="<?=voContratoInfo::$nmAtrSqHist?>" name="<?=voContratoInfo::$nmAtrSqHist?>" value="<?=$vo->sqHist?>">
            </TR>               
            <?php 
			}
            ?>            
            <TR>
	            <TH class="campoformulario" nowrap>Proc.Licitatorio:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <?php 
	            $nmTextpl = voContratoInfo::$nmAtrProcLicitatorio;
	            $textoPL = $vo->procLicitatorio;
	            if(!isAtributoValido($textoPL)){
	            	$textoPL = $colecao[vocontrato::$nmAtrProcessoLicContrato];
	            }
	            echo getInputText($nmTextpl, $nmTextpl,$textoPL , constantes::$CD_CLASS_CAMPO_READONLY);
	            echo getLinkPesquisaVO($vo->vopl);
	            
	            $cdArtDispensa = $vo->vopl->cdDispensaArtigo;
	            if(isAtributoValido($cdArtDispensa)){
		            echo " Dispensa: ". getDetalhamentoHTML(voProcLicitatorio::$nmAtrCdDispensaArtigo, voProcLicitatorio::$nmAtrCdDispensaArtigo, dominioDispensaLicitacao::getDescricao($cdArtDispensa));
	            }
	            $dsorgaoarp = $colecao[filtroManterContratoInfo::$NmColDsOrgaoARP];
	            $arrayARP = array($voarp, voARP::$nmAtrCdOrgaoGestor, voARP::$ID_REQ_DsOrgaoGestor, voARP::$nmAtrCd, voARP::$nmAtrAno, $dsorgaoarp);
	            $arrayARP[6] = true;	            
	            echo "<br><b>ARP</b>:".getHTMLComponenteARPLupa($arrayARP, false, true);	             
	            ?>
	            </TD>
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap>Contrato:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>	        	        
            <?php	        
			$voContrato = $vo->getVOContrato($colecao);
			//echo $voContrato->vlMensal . "teste";	          
 	        require_once (caminho_funcoes."contrato/biblioteca_htmlContrato.php");
 	        $arrayParametroContrato[] = $colecao;
 	        $arrayParametroContrato[2] = false;
 	        $arrayParametroContrato[3] = false;
 	        //$arrayParametroContrato[4] = true;
 	        $arrayParametroContrato[6] = true;
 	        $arrayParametroContrato[8] = true;
 	        getContratoDetalhamentoParam($arrayParametroContrato); 
 	         	        
 	        $descricaointerveniente = getTextoHTMLTagMouseOver("Órgão.Interveniente", "Quando o contratante é outro órgão que não a SEFAZ, mas usa recurso SEFAZ."); 	        
 	        $arraygestor = array($idOrgao, $dsOrgao, $vo->cdOrgaoInterveniente, 15, true);
 	        $interveniente = "$descricaointerveniente:" . getComponenteHTMLOrgao($arraygestor);
 	        echo $interveniente; 	         	         	        
 	        
 	        include_once(caminho_util. "dominioSimNao.php");
 	        $comboSimNao = new select(dominioSimNao::getColecao()); 	        
 	        echo "<br>" . getHTMLObjetoContrato($voContrato);
			?>			
	            </TD>
	        </TR>
	        <TR>
	            <TH class="campoformulario" nowrap width="1%">Estudo Técnico:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <?php 
	            
	            echo dominioEstudoTecnicoSAD::getHtmlDetalhamento(
	            		voContratoInfo::$nmAtrInEstudoTecnicoSAD,
	            		voContratoInfo::$nmAtrInEstudoTecnicoSAD, 
	            		$vo->inEstudoTecnicoSAD,
	            		false,
	            		dominioEstudoTecnicoSAD::getColecaoFormatada(),
	            		constantes::$DS_OPCAO_NAO_SEAPLICA
	            		);?>
	            </TD>
				<?php
				require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioAutorizacao.php");
				$combo = new select(dominioAutorizacao::getColecao());
				?>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Garantia:</TH>
	            <TD class="campoformulario">
	            <?php 
	            echo "Tem?: " 
	            	. dominioSimNao::getHtmlDetalhamentoRadio(voContratoInfo::$nmAtrInTemGarantia, voContratoInfo::$nmAtrInTemGarantia, $vo->inTemGarantia);
	            
	            	$inPendencias = $vo->inPendencias;
	            	//varDumpAdmin($inPendencias);
	            	$temPendencias = isAtributoValido($inPendencias);
	            	$dsPendencias = "Pendências";
	            	if($temPendencias){
	            	    $dsPendencias = getMsgHTMLErro($dsPendencias);
	            	}else{
	            	    $dsPendencias = getMsgHTMLSucesso($dsPendencias);
	            	}
	            ?>
	            </TD>					            	        	            		            
	            <TH class="campoformulario" nowrap width="1%"><?=$dsPendencias?>:</TH>
	            <TD class="campoformulario" colspan=1>
	            <?php 
	            echo dominioAutorizacao::getHtmlChecksBoxDetalhamento("", $inPendencias, 1, false, dominioAutorizacao::getColecaoPendencias());	             
	             ?>
	            </TD>	            
	        </TR>
	        			
			<TR>
				<TH class="campoformulario" nowrap width="1%">Classificação:</TH>
				<TD class="campoformulario" colspan=3>	            
	            <?php
	            echo " |Tipo: ".dominioClassificacaoContrato::getHtmlDetalhamento(voContratoInfo::$nmAtrCdClassificacao, voContratoInfo::$nmAtrCdClassificacao, $vo->cdClassificacao);
	            echo  "|Classe.Objeto(Obra): ". dominioClassificacaoObjetoObras_Engenharia::getHtmlDetalhamento(voContratoInfo::$nmAtrCdClasseObjeto, voContratoInfo::$nmAtrCdClasseObjeto, $vo->cdClasseObjeto);
	            $radioMaodeObra = new radiobutton ( dominioClassificacaoReajuste::getColecao());
	            echo " |Regramento" . dominioLeiRegramentoPL::getHtmlDetalhamento(voContratoInfo::$nmAtrCdRegramentoPL, voContratoInfo::$nmAtrCdRegramentoPL, $vo->cdRegramentoPL);
	            echo "<br> |Prorrogação: " . dominioProrrogacaoContrato::getHtmlDetalhamento(voContratoInfo::$nmAtrInPrazoProrrogacao,voContratoInfo::$nmAtrInPrazoProrrogacao, $vo->inPrazoProrrogacao);
	            echo "&nbsp;&nbsp; |Class.Reajuste: " 
						. $radioMaodeObra->getHTMLDetalhamento( 
						voContratoInfo::$nmAtrInMaoDeObra 
						,voContratoInfo::$nmAtrInMaoDeObra
						, $vo->inMaoDeObra);
	            ?>
	        </TR>			
	        <TR>	       
	            <TH class="campoformulario" nowrap width="1%">Dt.Proposta de preços:</TH>
	            <TD class="campoformulario" width="1%" nowrap>
	            	<INPUT type="text" 
	            	       id="<?=voContratoInfo::$nmAtrDtProposta?>" 
	            	       name="<?=voContratoInfo::$nmAtrDtProposta?>" 
	            			value="<?php echo(getData($vo->dtProposta));?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camporeadonly" 
	            			size="10" 
	            			maxlength="10"
	            			readonly>
	            			| Dt.Limite.Proposta: <?=getDetalhamentoHTML(voContratoInfo::$nmAtrDtLimiteContratacao, voContratoInfo::$nmAtrDtLimiteContratacao, getData($vo->dtLimiteContrato), 10)?>
				</TD>
	            <TH class="campoformulario" nowrap width="1%">Data.Base Reajuste:</TH>
	            <TD class="campoformulario">
	            	<INPUT type="text" 
	            	       id="<?=voContratoInfo::$nmAtrDtBaseReajuste?>" 
	            	       name="<?=voContratoInfo::$nmAtrDtBaseReajuste?>" 
	            			value="<?php echo(getData($vo->dtBaseReajuste));?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camporeadonly" 
	            			size="10" 
	            			maxlength="10"
	            			readonly>
	            	<?php 
	            	echo "| Índice.Reajuste: " . dominioIndiceReajuste::getHtmlDetalhamento(voContratoInfo::$nmAtrIndiceReajuste,voContratoInfo::$nmAtrIndiceReajuste, $vo->indiceReajuste);
	            	?>
				</TD>
	        </TR>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            echo getTextoHTMLTagMouseOver("Escopo?:", "Sem valor referencial mensal?");
	            echo dominioSimNao::getHtmlDetalhamentoRadio(voContratoInfo::$nmAtrInEscopo, voContratoInfo::$nmAtrInEscopo, $vo->inEscopo);
	            echo " | Credenciamento?:" 
					. dominioSimNao::getHtmlDetalhamentoRadio(voContratoInfo::$nmAtrInCredenciamento, voContratoInfo::$nmAtrInCredenciamento, $vo->inCredenciamento);
	            echo " | Será.prorrogado?:" 
					. dominioSimNao::getHtmlDetalhamentoRadio(voContratoInfo::$nmAtrInSeraProrrogado, voContratoInfo::$nmAtrInSeraProrrogado, $vo->inSeraProrrogado);
				echo dominioCaracteristicasContratoInfo::getHtmlChecksBoxDetalhamento("", $vo->inCaracteristicas, 1, false);
				
				$strSubstitutoDE= getContratoSubstituidoString($vo->getVOContrato(), true);
				//echooAdmin("teste " . $strSubstitutoDE);
				$seiSubstituto = $vo->SEIContratoSubstituto;			
				
				$arraycontratosubs = getArrayContratoDemandaPorSEI($seiSubstituto);
				$temContratoSubstituidoPOR = $arraycontratosubs[0] || isAtributoValido($seiSubstituto);							
				$temContratoSubstitutoDE = isAtributoValido($strSubstitutoDE);
				
				//echooAdmin($temContratoSubstitutoDE . " teste");
				if($temContratoSubstitutoDE || $temContratoSubstituidoPOR){
					if($temContratoSubstitutoDE){
						echo getTextoHTMLDestacado("Substituto DE:<BR> $strSubstitutoDE", "blue", false);
						$conector = "<br>";
					}					
					if($temContratoSubstituidoPOR){
						$stringSUBs = $arraycontratosubs[1];
						echo $conector . getTextoHTMLDestacado("Substituído POR:<BR> $stringSUBs", "red", false);
					}						
				}								 								
	            ?>
	        	</TD>
	        </TR>	        
	        <?php	        
	        include_once(caminho_funcoes. "contrato/dominioTpGarantiaContrato.php");
	        $comboGarantia = new select(dominioTpGarantiaContrato::getColecao());
	        //$jsGarantia = "formataFormTpGarantia('".voContratoInfo::$nmAtrInTemGarantia."', '".voContratoInfo::$nmAtrTpGarantia."');"
	        
	        $vopessoagestor = new vopessoa();
	        $vopessoagestor->cd = $colecao[voContratoInfo::$nmAtrCdPessoaGestor];
	        $vopessoafiscal = new vopessoa();
	        $vopessoafiscal->cd = $colecao[voContratoInfo::$nmAtrCdPessoaFiscal];	        
	        //varDumpAdmin($colecao);
	        ?>	        
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Gestor/Fiscal:</TH>
	            <TD class="campoformulario" colspan="3">
                    Cd.:<INPUT type="text" id="<?=voContratoInfo::$nmAtrCdPessoaGestor?>" name="<?=voContratoInfo::$nmAtrCdPessoaGestor?>" value="<?=complementarCharAEsquerda($vopessoagestor->cd, "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
                    Nome: <INPUT type="text" id="<?=voContratoInfo::$IDREQNmPessoaGestor?>" name="<?=voContratoInfo::$IDREQNmPessoaGestor?>" value="<?=$colecao[voContratoInfo::$IDREQNmPessoaGestor]?>"   class="camporeadonly" size="30" readonly> 
                    <?php
                    echo "Doc: " . getDetalhamentoHTML("", "", documentoPessoa::getNumeroDocFormatado($colecao[filtroManterContratoInfo::$NmColDocGestor]));                    
                    echo getLinkPesquisaVO($vopessoagestor, null, "pessoa.png");
                    echo getTextoHTMLNegrito("&nbsp;GESTOR");
                    ?>
                    <BR>
                    Cd.:<INPUT type="text" id="<?=voContratoInfo::$nmAtrCdPessoaFiscal?>" name="<?=voContratoInfo::$nmAtrCdPessoaFiscal?>" value="<?=complementarCharAEsquerda($colecao[voContratoInfo::$nmAtrCdPessoaFiscal], "0", TAMANHO_CODIGOS)?>"  class="camporeadonly" size="5" readonly>
                    Nome: <INPUT type="text" id="<?=voContratoInfo::$IDREQNmPessoaFiscal?>" name="<?=voContratoInfo::$IDREQNmPessoaFiscal?>" value="<?=$colecao[voContratoInfo::$IDREQNmPessoaFiscal]?>"   class="camporeadonly" size="30" readonly>
                    <?php
                    echo "Doc: " . getDetalhamentoHTML("", "", documentoPessoa::getNumeroDocFormatado($colecao[filtroManterContratoInfo::$NmColDocFiscal]));                    
                    echo getLinkPesquisaVO($vopessoafiscal, null, "pessoa.png");
                    echo getTextoHTMLNegrito("&nbsp;FISCAL");

                    $emailsAlter = voContratoInfo::$nmAtrEmailsAlternativosGestao;
                    ?>
                <br>
                Emails.Alternativos: 
                <INPUT type="text" id="<?=$emailsAlter?>" name="<?=$emailsAlter?>"  value="<?php echo($vo->emailsAlternativosGestao);?>"  class="camporeadonly" size="50" readonly>
                <?php
                echo getDivHtmlAreaTransferencia("copiar.lista.email", $emailsAlter);
                ?>
	            </TD>
	        </TR>
	        <TR>
	            <TH class="campoformulario" width="1%" nowrap>Sistemas.Externos:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            echo getComponenteCamposSisteasExternos($vo, true);
				?>
	            </TD>
	        </TR>
			<TR>
	            <TH class="campoformulario" nowrap width="1%">Observação:</TH>	            
	            <TD class="campoformulario" colspan="3" ><?=getTextoHTMLEmMoldura($vo->obs)?></TD>
	        </TR>
				<?php 
				if(!$isHistorico){
					include_once '../demanda/biblioteca_htmlDemanda.php';
					$nmTabelaDemandaTramDoc = voDemandaTramDoc::getNmTabela();
					$filtroTramitacaoContrato = new filtroConsultarDemandaContrato(false);
					$filtroTramitacaoContrato->vocontrato->cdContrato = $vo->cdContrato;
					$filtroTramitacaoContrato->vocontrato->anoContrato = $vo->anoContrato;
					$filtroTramitacaoContrato->vocontrato->tipo = $vo->tipo;				
					$filtroTramitacaoContrato->temDocumentoAnexo = constantes::$CD_SIM;
					//agrupa por documentos
					$filtroTramitacaoContrato->groupby = voDocumento::getAtributosChavePrimaria();
					$filtroTramitacaoContrato->TemPaginacao = false;
					/*$filtroTramitacaoContrato->cdAtrOrdenacao = voDemandaTramitacao::$nmAtrDhUltAlteracao;
					$filtroTramitacaoContrato->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;*/
	
					$filtroTramitacaoContrato->cdAtrOrdenacao = 
					" $nmTabelaDemandaTramDoc.".voDemandaTramDoc::$nmAtrAnoDoc . " " . constantes::$CD_ORDEM_DECRESCENTE
					. ", $nmTabelaDemandaTramDoc.".voDemandaTramDoc::$nmAtrDhInclusao . " " . constantes::$CD_ORDEM_DECRESCENTE;					
					
					$colecaoTramitacao = $vo->dbprocesso->consultarDemandaTramitacaoContrato($filtroTramitacaoContrato);
					mostrarGridDemandaContrato($colecaoTramitacao, true, true, true);
				}
				?>	        
	        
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
<?php 
}catch (excecaoGenerica $ex){
	tratarExcecaoHTML($ex);
	//echo $ex->getMessage();
}?>

</BODY>
</HTML>