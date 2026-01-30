<?php
include_once("../../config_lib.php");
include_once("dominioTipoContrato.php");
include_once(caminho_vos."dbcontrato.php");

//inicia os parametros
inicio();

$vo = $voContrato = new voContrato();

$classChaves = "camporeadonly";
$readonly = "readonly";		
	
try{
	$voContrato->getVOExplodeChave($chave);	 
    $isHistorico = ($voContrato->sqHist != null && $voContrato->sqHist != "");    
        
	$dbprocesso = new dbcontrato();				
	$colecao = $dbprocesso->limpaResultado();
	$msgComplementar = null;
	
	//echo $voContrato->getValorChaveHTML();
	try{
		$colecao = $dbprocesso->consultarContratoPorChave($voContrato, $isHistorico);
	}catch (excecaoChaveRegistroInexistente $excecao){
		//caso nao exista o contrato passado como parametro, tenta buscar sempre o mater
		$voContrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$voContrato->sqEspecie = 1;
		$colecao = $dbprocesso->consultarContratoPorChave($voContrato, $isHistorico);
		$msgComplementar = "TERMO BUSCADO INEXISTENTE - EXIBINDO O CONTRATO MATER.";
				
	/*}catch (excecaoMaisDeUmRegistroRetornado $excecao){
		$colecao = $dbprocesso->consultarContratoPorChave($voContrato, $isHistorico, true);*/
	}
		
	$registrobanco = $colecao[0];
	
	$voContrato->getDadosBanco($registrobanco);
	
	//echo $voContrato->linkMinutaDoc;
	
	$voContratoInfo = new voContratoInfo();
	$voContratoInfo->getDadosBanco($colecao[0]);
	
	putObjetoSessao($voContrato->getNmTabela(), $voContrato);

	$nmGestor  = $voContrato->gestor;
	$nmGestorPessoa  = $voContrato->nmGestorPessoa;
	$nmContratada  = $voContrato->contratada;
	$docContratada  = $voContrato->docContratada;	
	$dsObjeto  = $voContrato->objeto;
	$dtVigenciaInicial  = $voContrato->dtVigenciaInicial;
	$dtVigenciaFinal  = $voContrato->dtVigenciaFinal;	
	$vlMensal  = $voContrato->vlMensal;
	$vlGlobal  = $voContrato->vlGlobal;	
	$procLic = $voContrato->procLic;
	$modalidade = $voContrato->modalidade;
	$dtAssinatura = $voContrato->dtAssinatura;
	$dtPublicacao = $voContrato->dtPublicacao;
    $dataPublicacao = $voContrato->dataPublicacao;
	$empenho = $voContrato->empenho;
	$tpAutorizacao = $voContrato->tpAutorizacao;
	$licom = $voContrato->licom;
    $obs = $voContrato->obs;
    
//echo $voContrato->importacao;

$complementoTit = "";
$isExclusao = false;
if($isHistorico)
    $complementoTit = " Histórico";

$funcao = @$_GET["funcao"];
if($funcao == constantes::$CD_FUNCAO_EXCLUIR){
	$titulo = "EXCLUIR CONTRATO";
    $isExclusao = true;
}else{
    $titulo = "DETALHAR CONTRATO";
}
$titulo .=  $complementoTit;
setCabecalho($titulo);    

?>
<!DOCTYPE html>

<HEAD>    
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_contrato.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_ajax.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function cancelar() {
	lupa = document.frm_principal.lupa.value;	
	location.href="index.php?consultar=S&lupa="+ lupa;
}

function abrirTelaContratoItens(){
	//bibli.contratos..
	var chaveContrato = getChaveVOContratoArray(
				["<?=vocontrato::$nmAtrAnoContrato?>", "<?=vocontrato::$nmAtrCdContrato?>", "<?=vocontrato::$nmAtrTipoContrato?>"
				, "<?=vocontrato::$nmAtrCdEspecieContrato?>", "<?=vocontrato::$nmAtrSqEspecieContrato?>"]
				);
	//alert(chaveContrato);
	chaveContrato = "<?=vocontrato::$ID_REQ_CAMPO_CONTRATO?>="+chaveContrato;
	//var link = "<?= "../" . vocontrato::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR?>&" + chaveContrato; 
	abrirJanelaAuxiliar(link,true, false, false);
}

function abrirTelaContrato(){
	var link = "<?= "../" . vocontrato::getNmTabela() ."/index.php?" 
		. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContrato->getValorChaveHTML()?>";

	//location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
	window.open(link, "_blank");
	//abrirJanelaAuxiliar(link,true, false, false);
}

function abrirTelaContratoEmpenhos(){
	var link = "<?= "../" . voContratoEmpenho::getNmTabela() ."/index.php?" 
		. constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&funcao=" . constantes::$CD_FUNCAO_LISTAR . "&chave=" . $voContrato->getValorChaveHTML()?>";
	abrirJanelaAuxiliar(link,true, false, false);
}

function confirmar() {
	return confirm("Confirmar Alteracoes?");    
}

</SCRIPT>

</HEAD>
<?=setTituloPagina($titulo)?>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="confirmarManterContrato.php" onSubmit="return confirmar();">

<?=inserirInputsFormDetalhar($voContrato)?>

<INPUT type="hidden" id="<?=vousuario::$nmAtrID?>" name="<?=vousuario::$nmAtrID?>" value="<?=id_user?>">
<INPUT type="hidden" id="<?=vocontrato::$nmAtrSqContrato?>" name="<?=vocontrato::$nmAtrSqContrato?>" value="<?=$voContrato->sq?>">
 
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
            <?php if($isHistorico){?>
			<TR>
                <TH class="campoformulario" nowrap width=1%>Sq.Hist:</TH>
                <TD class="campoformulario" colspan=3><INPUT type="text" value="<?php echo(complementarCharAEsquerda($vo->sqHist, "0", TAMANHO_CODIGOS));?>"  class="camporeadonlyalinhadodireita" size="5" readonly></TD>
                <INPUT type="hidden" id="<?=voRegistroLivro::$nmAtrSqHist?>" name="<?=voRegistroLivro::$nmAtrSqHist?>" value="<?=$vo->sqHist?>">
            </TR>            
           <?php
			}
           if($msgComplementar != null){
           ?>
			<TR>
	            <TD class="campoformulario" colspan="4"><?=getTextoHTMLDestacado($msgComplementar)?></TD>
	        </TR>  
        <?php
          }
          ?>
		<TR>
            <TH class="campoformulario" nowrap>Data Assinatura:</TH>
            <TD class="campoformulario">
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtAssinaturaContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtAssinaturaContrato?>" 
            			value="<?php echo($voContrato->dtAssinatura);?>" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>>
			</TD>
            <TH class="campoformulario" nowrap width="1%">Características:</TH>
            <TD class="campoformulario">
            <?php 
            echo dominioTipoDemandaContrato::getHtmlChecksBoxDetalhamento("", $voContrato->inCaracteristicas, 1, false, dominioTipoDemandaContrato::getColecaoCaracteristicasContrato());
            include_once(caminho_util. "dominioSimNao.php");
            echo "Instrumento.Padronizado.PGE? ". dominioSimNao::getHtmlDetalhamentoRadio(vocontrato::$nmAtrInPGEModeloPadrao, vocontrato::$nmAtrInPGEModeloPadrao, $vo->inPGEModeloPadrao);
             ?>
            </TD>			
        </TR>          
        <?php
        require_once (caminho_funcoes."contrato/biblioteca_htmlContrato.php");
        //getContratoDet($voContrato, true);      
        getContratoDet($voContrato, true, true);
        ?>
		<TR>
            <TH class="campoformulario" nowrap>Unid.Demandante:</TH>
            <TD class="campoformulario" colspan="3">
			<INPUT type="text" id="<?=vocontrato::$nmAtrGestorContrato?>" name="<?=vocontrato::$nmAtrGestorContrato?>"  value="<?php echo($nmGestor);?>"  class="camporeadonly" size="50" readonly></TD>                </TD>
        </TR>
		<TR>
            <TH class="campoformulario" nowrap>Objeto:</TH>
            <TD class="campoformulario" colspan="3"><textarea rows="5" id="dsObjeto" name="dsObjeto" class="camporeadonlytext" <?=$readonly?>><?php echo($dsObjeto);?></textarea>
			</TD>
        </TR>
		<TR>
            <TH class="campoformulario" nowrap>Vigência:<br>Execução:</TH>
            <TD class="campoformulario" colspan="1" nowrap>
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
            			value="<?php echo($dtVigenciaInicial);?>" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>> a
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
            			value="<?php echo($dtVigenciaFinal);?>" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>>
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
            	<?php
            	$array[0] = "dt1";
            	$array[1] = "dt2";
            	$array[2] = vocontrato::$nmAtrTpContagemPrazo;
            	$array[3] = vocontrato::$nmAtrNumPrazo;
            	$array[4] = $vo;
            	echo getComponenteHTMLPeriodoDiasMesesAnosDetalhamento($array);            	 
            	?>
            			<br>
            
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtExecucaoInicialContrato?>" 
            			value="<?php echo(getData($voContrato->dtExecucaoInicialSQL));?>" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>> a
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtExecucaoFinalContrato?>" 
            			value="<?php echo(getData($voContrato->dtExecucaoFinalSQL));?>" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>>
            	<?php
            	//$numDias = getQtdDiasEntreDatas(getDataSQL($dtVigenciaInicial), getDataSQL($dtVigenciaFinal));
            	$numDiasExec = getQtdDiasEntreDatas($voContrato->dtExecucaoInicialSQL, $voContrato->dtExecucaoFinalSQL, false);
            	?>		
            	<INPUT type="text" 
            	       id="<?=vocontrato::$ID_REQ_NumDiasExecucao?>" 
            	       name="<?=vocontrato::$ID_REQ_NumDiasExecucao?>" 
            			value="<?php echo($numDiasExec);?>" 
            			class="camporeadonly" 
            			size="4" 
            			readonly> (dias aprox.)
			</TD>
            <TH class="campoformulario" nowrap>Data.Publicação:<br>Garantia:</TH>
            <TD class="campoformulario" colspan="1">
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtPublicacaoContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtPublicacaoContrato?>" 
            			value="<?php echo($dtPublicacao);?>" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>>
            
            <?php 
            $nmAtrib = vocontrato::$nmAtrDtGarantiaInicial;
            echo "<br>" 
                . getInputTextData($nmAtrib, $nmAtrib, $voContrato->dtGarantiaInicialSQL, "camporeadonly");
            $nmAtrib = vocontrato::$nmAtrDtGarantiaFinal;
            echo " a " . getInputTextData($nmAtrib, $nmAtrib, $voContrato->dtGarantiaFinalSQL, "camporeadonly");            
            $numDiasGarantia = getQtdDiasEntreDatas($voContrato->dtExecucaoInicialSQL, $voContrato->dtExecucaoFinalSQL, false);
            ?>		
            	<INPUT type="text" 
            	       id="<?=vocontrato::$ID_REQ_NumDiasGarantia?>" 
            	       name="<?=vocontrato::$ID_REQ_NumDiasGarantia?>" 
            			value="<?php echo($numDiasGarantia);?>" 
            			class="camporeadonly" 
            			size="4" 
            			readonly> (dias aprox.)
			
			</TD>			
        </TR>       
		<TR>
            <TH class="campoformulario" nowrap>Valor Mensal:</TH>
            <TD class="campoformulario" ><INPUT type="text" id="<?=vocontrato::$nmAtrVlMensalContrato?>" name="<?=vocontrato::$nmAtrVlMensalContrato?>"  value="<?php echo($vlMensal);?>"  class="camporeadonlyalinhadodireita" size="15" <?=$readonly?>></TD>
            <TH class="campoformulario" nowrap>Valor Global:</TH>
            <TD class="campoformulario" ><INPUT type="text" id="<?=vocontrato::$nmAtrVlGlobalContrato?>" name="<?=vocontrato::$nmAtrVlGlobalContrato?>"  value="<?php echo($vlGlobal);?>"  class="camporeadonlyalinhadodireita" size="15" <?=$readonly?>>
            <?php
            if(isAtributoValido($voContrato->vlMensal)){
            	$valorPor12meses = multiplicar($voContrato->vlMensalSQL,12);
            	$valords12meses =  "Para 12 meses: " . getMoeda($valorPor12meses);
            	echo getTextoHTMLNegrito($valords12meses);
            }
            ?>
            </TD>
        </TR>		
		<TR>
				<?php
			include_once("dominioAutorizacao.php");
			$autorizacao = new dominioAutorizacao();
			$combo = new select($autorizacao->colecao);						
			?>
	
        <TH class="campoformulario" nowrap>Autorizacao Previa:</TH>
        <TD class="campoformulario"><?php echo $combo->getHtmlCombo(vocontrato::$nmAtrCdAutorizacaoContrato,vocontrato::$nmAtrCdAutorizacaoContrato, $voContrato->cdAutorizacao, true, "camporeadonly", true, " disabled");?> 
    <?php
    $licom = $registrobanco[voContratoLicon::$nmAtrSituacao];
    $incluidoLicon = array_key_exists($licom, dominioSituacaoContratoLicon::getColecaoIncluidoSucesso());
    ?>
        <TH class="campoformulario" nowrap>Sistemas.Externos:</TH>
        <TD class="campoformulario" ><INPUT type="text" id="<?=vocontrato::$nmAtrInLicomContrato?>" name="<?=vocontrato::$nmAtrInLicomContrato?>"  value="<?php echo dominioSituacaoContratoLicon::getDescricao($incluidoLicon);?>"  class="camporeadonly" size="10" <?=$readonly?>></TD>
    </TR>
        <TR>
	            <TH class="campoformulario" width="1%" nowrap>Sistemas.Externos:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php
	            echo getComponenteCamposSisteasExternos($voContrato, true, "required", true);
				?>
	            </TD>
        </TR>    
	<TR>
        <TH class="campoformulario" nowrap>Observacao:</TH>
        <TD class="campoformulario" colspan="3">
        <?php echo($obs);?>
			<!--  <textarea rows=5 cols="80" id="<?=vocontrato::$nmAtrObservacaoContrato?>" name="<?=vocontrato::$nmAtrObservacaoContrato?>" class="camporeadonly" <?=$readonly?>><?php echo($obs);?></textarea>-->  
		</TD>
    </TR>
			<TR>
		        <TH class="campoformulario" nowrap width="1%">Documento:</TH>
		        <?php
		        $endereco = $voContrato->getLinkDocumento();
		        $enderecoMinuta = $voContrato->getLinkMinutaDocumento();
		        $isContratoPlanilha = $voContrato->importacao != constantes::$CD_NAO;
		        
		        $arrayRetorno = getHTMLDocumentosContratoAssinaturaSEI($voContrato);
		        $temDocsAExibir = $arrayRetorno[0];
		        $docsAexibir = $arrayRetorno[1]; 
		        $temdocPDF = $arrayRetorno[3];
		        ?>
				<TD class="campoformulario" colspan=3>
				<?php
				if(!$temdocPDF){					
				?>
				<TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
					<TR>						
						<TH class="campoformulario">
						Minuta:
						</TH>											
						<TD class="campoformulario">
				        <textarea id="<?=vocontrato::$nmAtrLinkMinutaDoc?>" name="<?=vocontrato::$nmAtrLinkMinutaDoc?>" rows="2" cols="80" class="camporeadonly" readonly><?php echo  $enderecoMinuta;?></textarea>
					    	<?php    	
					    	echo getBotaoAbrirDocumento(vocontrato::$nmAtrLinkMinutaDoc);
					    	?>					        
				        </TD>
						</TR>
						<TR>
							<TH class="campoformulario">
							Assinado:
							</TH>			
							<TD class="campoformulario">
					        <textarea id="<?=vocontrato::$nmAtrLinkDoc?>" name="<?=vocontrato::$nmAtrLinkDoc?>" rows="2" cols="80" class="camporeadonly" readonly><?php echo  $endereco;?></textarea>
					    	<?php    	
					    	echo getBotaoAbrirDocumento(vocontrato::$nmAtrLinkDoc);
					    	?>				
							</TD>						
					</TR>
			    </TABLE>
			   <?php
				}else{		
				echo $docsAexibir; 
				}
				?>	
				</TD>								
			</TR>
    
	<TR><?=incluirUsuarioDataHoraDetalhamento($voContrato);?></TR>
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
							<TD class="botaofuncao"><?=getBotao("bttMovimentacao", "Movimentações", null, false, "onClick=\"javascript:movimentacoes('".$voContrato->getValorChaveHTML()."');\" accesskey='m'")?>
							</TD>
							<TD class='totalizadortabeladadosalinhadocentro'>
	                    	<?php
	                    	echo getBotaoIncluirJanelaAuxiliarJS("bttEmpenhos","Empenhos" , "onClick=\" javascript:abrirTelaContratoEmpenhos(); \" ", true);
	                    	
	                    	$idempenho = vocontrato::$nmAtrNumEmpenhoContrato;
	                    	$arrayChecEmpenho[] = $idempenho;
	                    	$arrayChecEmpenho[] = $idempenho;
	                    	$arrayChecEmpenho[] = constantes::$CD_OPCAO_NENHUM_INTEIRO;
	                    	$arrayChecEmpenho[] = $empenho == constantes::$CD_OPCAO_NENHUM_INTEIRO || $empenho == constantes::$CD_OPCAO_NENHUM || $empenho == constantes::$DS_NAOINFORMADO;
	                    	$arrayChecEmpenho[5] = "Sem.Empenho";
	                    	$arrayChecEmpenho[7] = true;
	                    	echo getCheckBoxArray($arrayChecEmpenho);
	                    	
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
<?php 
}catch (Exception $excecao){
    //nao existindo direciona para a pagina de erro;
    tratarExcecaoHTML($excecao);
    //echo $excecao->getTraceAsString();
}

?>
</BODY>
</HTML>
