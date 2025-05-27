<?php
include_once("../../config_lib.php");
include_once("dominioTipoContrato.php");
include_once("dominioEspeciesContrato.php");
include_once(caminho_vos."dbcontrato.php");

//inicia os parametros
try{
inicio();

$voContrato = new voContrato();
$voContratoInfo = new voContratoInfo();

$classChaves = "camporeadonly";
$readonly = "readonly";

$voContrato->getVOExplodeChave();
$isHistorico = ($voContrato->sqHist != null && $voContrato->sqHist != "");

	$dbprocesso = new dbcontrato();
	$vocontratoMater = clone $voContrato;
	$vocontratoMater->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
	$vocontratoMater->sqEspecie = 1;
	
	$colecao = $dbprocesso->limpaResultado();
	$colecao = $dbprocesso->consultarContratoPorChave($vocontratoMater, $isHistorico);
	$registromater = $colecao[0];
	$voContrato->getDadosBanco($registromater);   
	$voContratoInfo->getDadosBanco($registromater);
	$dtBaseReajuste = getData($voContratoInfo->dtBaseReajuste);
	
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

$funcao = @$_GET["funcao"];

$titulo = vocontrato::getTituloJSP() . "-MOVIMENTAÇÕES";
setCabecalho($titulo);

$cdEspecieSelecionada = getAtributoFormularioHTML(vocontrato::$nmAtrCdEspecieContrato);

$idCampoDT = filtroManterContrato::$nmAtrDtVigencia;
$dtReajuste = getAtributoFormularioHTML($idCampoDT);

$pAtributos = array($voContrato, $isHistorico, $cdEspecieSelecionada, $dtReajuste);
$colecaoMov = $dbprocesso->consultarContratoMovimentacoesArray($pAtributos);
//varDumpAdmin($colecaoMov);
if (!isColecaoVazia($colecaoMov)){	
    $tamanho = sizeof($colecaoMov);
    //pega a ultima data, que seria a mais recente
    //$dtFinalAConsiderar = $colecaoMov[$tamanho-1][vocontrato::$nmAtrDtVigenciaFinalContrato];         
}else{ 
    $tamanho = 0;    
}

//verifica calculo reajuste
$votermovigenteReajuste = new vocontrato();
$isConsultaPorDataVigencia = isAtributoValido($dtReajuste);
if($isConsultaPorDataVigencia){
	/*if(!isColecaoVazia($colecaoMov)){
		$registro = $colecaoMov[0];
		//traz o vigente na data repassada
		$votermovigenteReajuste->getDadosBanco($registro);		 
		$dtBase = $registro[voContratoInfo::$nmAtrDtBaseReajuste];		 
	}else{*/
	
	/*function getNumMesesUltimaProrrogContratoEventoArray(
			$votermo
			, $dtVigenciaHTML=null
			, $excluirTermoDaConsulta=true
			, $levantarExcecao = false
			, $voContratoInfoPK = null
			, $inTrazerUltimoSeVigenciaEncerrada=false
			,$comMsgOrientacao=true){*/
	
	/*function getContratoVigentePorArray($pArray, $isLevantarExcecao = true){
		$vocontrato = $pArray[0];
		$pData = $pArray[1];
		$isTpVigenciaMAxSq = $pArray[2];
		$inTrazerVigenciaFutura = $pArray[3];
		$inTermoARetornarSeDataNula = $pArray[4];
		$inTrazerApostilamento = $pArray[5];
		$inTrazerPublicados = $pArray[6];
		$inTrazerAssinados = $pArray[7];
		$inTrazerApenasDeContratoExecucao = $pArray[8];
		$voTermoExcludente = $pArray[9];
		$inTrazerProrrogacao = getAtributoComoBooleano($pArray[10]);*/
	
				
		$array = array($vocontratoMater, $dtReajuste, true, false, false, false, false, true, true, false, true);
		$registrovigente = getContratoVigentePorArray($array)[0];
		$votermovigenteReajuste = vocontrato::getVODeRegistroBanco($registrovigente);		
		/*$array = getNumMesesUltimaProrrogContratoEventoArray($vocontratoMater, $dtReajuste, true, false, null, false);		
		$votermovigenteReajuste = $array[1];
		$registrovigente = $array[2];*/		
		
		$dtBase = $dtBaseReajuste;
	//}
	
	$texto = getObsPeriodoReajusteContrato(array($votermovigenteReajuste, $dtReajuste, $dtBase));
	//$texto = getTextoHTMLDestacado($texto, constantes::$CD_OPCAO_SEM_COR, false, "yellow");	
	$texto = "<br>$texto";
	
	//$votermovigenteReajuste = new vocontrato();
	//se tem termo vigente
	if($votermovigenteReajuste != null){
		$colecaoMov = array($registrovigente);
		$tamanho = 1;
	}
}


$chaveContrato = $voContrato->getValorChaveHTML(); // "hist*" + document.frm_principal.rdb_consulta.value + "CM*1";

?>
<!DOCTYPE html>
<HTML lang="pt-BR">

<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>mensagens_globais.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript">

function cancela() {	
	window.close();
	//location.href="index.php";	
}

function detalhar(isExcluir) {
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
    	
	chave = document.frm_principal.rdb_consulta.value;
	lupa = document.frm_principal.lupa.value;
	location.href="detalharContrato.php?funcao=" + funcao + "&chave=" + chave + "&lupa="+ lupa;	
}

</SCRIPT>
<?=setTituloPagina($titulo)?>
</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="movimentacaoContrato.php?lupa=S&chave=<?=$chaveContrato?>">

<INPUT type="hidden" id="<?=vousuario::$nmAtrID?>" name="<?=vousuario::$nmAtrID?>" value="<?=id_user?>">
<INPUT type="hidden" id="<?=vocontrato::$nmAtrSqContrato?>" name="<?=vocontrato::$nmAtrSqContrato?>" value="<?=$voContrato->sq?>">

<?=inserirInputsFormConsultar($tamanho)?>
 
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
        require_once (caminho_funcoes."contrato/biblioteca_htmlContrato.php");
        getContratoDet($voContrato);
        ?>
		<TR>
            <TH class="campoformulario" nowrap>Gestor:</TH>
            <TD class="campoformulario" colspan="3">
            <?php echo "Unidade: " . getTextoHTMLNegrito($nmGestor) 
            		. "| Responsável: " . getTextoHTMLNegrito($nmGestorPessoa)?> 
            </TD> 
        </TR>
		<TR>
            <TH class="campoformulario" nowrap>Data Proposta:</TH>
            <TD class="campoformulario" width='1%'>
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtProposta?>" 
            	       name="<?=vocontrato::$nmAtrDtProposta?>" 
            			value="<?php echo(getData($voContratoInfo->dtProposta));?>"            			 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>>
			</TD>
            <TH class="campoformulario" nowrap width='1%'>Termo:</TH>
            <TD class="campoformulario">
            	<?php
            	$comboEspecie = new select(dominioEspeciesContrato::getColecao());
            	echo $comboEspecie->getHtmlCombo(vocontrato::$nmAtrCdEspecieContrato,vocontrato::$nmAtrCdEspecieContrato, $cdEspecieSelecionada, true, "camponaoobrigatorio", false, " onChange='form.submit();'");
            	            	
            	echo " | Data.Solic.Reajuste: " . getInputTextData($idCampoDT, $idCampoDT, $dtReajuste, null, " onChange='form.submit();'");
            	echo getBorracha(array($idCampoDT), "document.frm_principal.submit();"); 
            	echo " $texto";
            	?>
			</TD>
        </TR>
		<!--  <TR>
            <TH class="campoformulario" nowrap>Período de Movimentação:</TH>
            <TD class="campoformulario" colspan="3">
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtVigenciaInicialContrato?>" 
            			value="<?php echo($dtVigenciaInicial);?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>> a
            	<INPUT type="text" 
            	       id="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
            	       name="<?=vocontrato::$nmAtrDtVigenciaFinalContrato?>" 
            			value="<?php echo(getData($dtFinalAConsiderar));?>"
            			onkeyup="formatarCampoData(this, event, false);" 
            			class="camporeadonly" 
            			size="10" 
            			maxlength="10" <?=$readonly?>>
			</TD>
        </TR>-->
        </TBODY>
    </TABLE>
    </DIV>
    </TD>
    </TR>
    
    <TR>
       <TD class="textoseparadorgrupocampos"> Movimentações</TD>
    </TR>
    
    <TR>
           <TD class='conteinertabeladados'>
            <DIV id='div_tabeladados' class='tabeladados'>
             <TABLE id='table_tabeladados' class='tabeladados' cellpadding='0' cellspacing='0'>						
                 <TBODY>
                    <TR>
                      	<TH class='headertabeladados' width='1%'>&nbsp;&nbsp;X</TH>
                        <TH class='headertabeladados' width='1%'>Termo</TH>
                    	<TH class="headertabeladados" width="1%">Carac.</TH>                        
                        <TH class='headertabeladados' width='1%'>Demanda</TH>
                        <TH class='headertabeladados' width='50%'>Objeto</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Assinatura</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Vl.Mensal</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Vl.Global</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Dt.Início</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Dt.Fim</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Prazo</TH>
                        <TH class='headertabeladados' width='1%' nowrap>Arquivo</TH>
                    </TR>
                    <?php
                    $dominioTipoContrato = new dominioTipoContrato();
                    
                    $colspan = 12;
                    if(isColecaoVazia(!$colecaoMov)){
                                                    
                    	$prazoDiasTotal = 0;
                    	$prazoMesesTotal = 0;
                    	 
                    for ($i=0;$i<$tamanho;$i++) {
                    	$registroAtual = $colecaoMov[$i];
                        $voAtual = new vocontrato();
                        $voAtual->getDadosBanco($registroAtual);
                        
                        $voDemanda = new voDemanda();
                        $voDemanda->getDadosBanco($registroAtual);
                        
                        $prt = $voDemanda->prt;
                        $especie = getDsEspecie($voAtual, false, false, true);                                            
                    
                           $dtAssinatura = $registroAtual[vocontrato::$nmAtrDtAssinaturaContrato];
                           $classColuna = "tabeladados";
                            
                            $tipo = $dominioTipoContrato->getDescricao($registroAtual["ct_tipo"]);                            
                            
                            //$especie = $especiesContrato->getDescricao($colecaoMov[$i]["ct_cd_especie"]);      
                            if($voAtual->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_ORDEM_PARALISACAO){
                            	$especie = getTextoHTMLDestacado($especie);
                            }
                            
                            $objeto = $voAtual->objeto;
                            $chaveContratoTemp = $voAtual->getValorChaveHTML();
                            $nmDivObjeto = "div".$chaveContratoTemp;
                            $objeto = truncarStringHTMLComDivExpansivel($nmDivObjeto, $objeto, 200);
                            
                            $dsCaracteristicas = $voAtual->inCaracteristicas;
                            //echo $dsCaracteristicas;                            
                            $dsCaracteristicas = dominioCaracteristicasContrato::getDescricaoColecaoChave($dsCaracteristicas, false,dominioCaracteristicasContrato::getColecaoConsulta(), false, true, dominioCaracteristicasContrato::getColecaoCores());                                                    
                            
                            $prazo = $prazoAnos = $prazoMeses = "";
                            $dtInicio = getData($registroAtual[vocontrato::$nmAtrDtVigenciaInicialContrato]);
                            $dtFim = getData($registroAtual[vocontrato::$nmAtrDtVigenciaFinalContrato]);                                                        
                            if(isAtributoValido($dtInicio) && isAtributoValido($dtFim)){
                            	$prazo = getQtdDiasEntreDatas($dtInicio, $dtFim);
                            	$prazoMeses = getQtdMesesEntreDatas($dtInicio, $dtFim, true, false, 1);
                            	
                            	$prazoDiasTotal += $prazo;                            	
                            	$prazoMesesTotal += $prazoMeses;
                            	
                            	$prazo = "$prazo(dias)<br>$prazoMeses(meses)";
                            	$prazoAnos= getQtdAnosEntreDatas($dtInicio, $dtFim, true, false, 2);
                            	$prazo .= "<br>$prazoAnos(anos)";
                            	//echoo($prazoMesesTotal);
                            }
                    ?>
                    <TR class='dados'>
                        <TD class='tabeladados'>
                        <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual, false);?>
                        </TD>                        
                        <TD class='tabeladados'>                        
                        <?php echo $especie?>
                        </TD>
                        <TD class="tabeladados" ><?php echo $dsCaracteristicas;?></TD>
                        <TD class='tabeladadosalinhadocentro' nowrap>
                        <?php 
                        //varDumpAdmin($prt);
                        $linkSEI = "";
                        $chaveTemp = $chaveContratoTemp;
                        if(isAtributoValido($prt)){
                        	//echo $chaveContrato;
                        	$chaveTemp .= constantes::$CD_CAMPO_SEPARADOR . $prt;
                        	//$prt = getLinkSEI($prt,$prt);
                        	$prt = getSEIExibicaoPadraoEconti($prt);
                        	
                        }
                        echo $prt;
                                                
                        echo "<br>" . getLinkPesquisaVO($voDemanda);
                        //$linkdemanda = "../" . voDemanda::getNmTabela()."/index.php?" . constantes::$ID_REQ_PERMITE_BOTAO_GERAL_LUPA . "=S&chave=$chaveTemp"."&funcao=" . constantes::$CD_FUNCAO_LISTAR;
                        //echo "<br>" . $linkdemanda = getLinkTexto("(e-conti)", $linkdemanda, null, true, false, "linkpretofav" );
                        
                       // getLinkTexto($texto, $href, $javascript=null, $isJanelaAuxiliar=false, $isAbrirOutraJanela=false, $class="linkNormal") {
                        
                        ?>
                        </TD>
                        <TD class='tabeladados'><?=$objeto?></TD>
                        <TD class='tabeladados'><?php echo getData($dtAssinatura)?></TD>
                        <TD class='tabeladadosalinhadodireita' ><?php echo getMoeda($registroAtual["ct_valor_mensal"])?></TD>                    
                        <TD class='tabeladadosalinhadodireita' ><?php echo getMoeda($registroAtual["ct_valor_global"])?></TD>
                        <TD class='tabeladados' nowrap><?php echo getData($registroAtual[vocontrato::$nmAtrDtVigenciaInicialContrato])?></TD>
                        <TD class='tabeladados' nowrap><?php echo getData($registroAtual[vocontrato::$nmAtrDtVigenciaFinalContrato])?></TD>
                        <TD class='tabeladados' nowrap><?php echo $prazo?></TD>
                        <TD class='tabeladados' nowrap width=1%><?=exibirLinksDocumentoTela($voAtual)?></TD>
                    </TR>
                    <?php
                    	}                    	
                    	echo "<TR>
                    			<TD class='totalizadortabeladadosalinhadodireita' colspan=".($colspan-2).">Total: </TD>
                    			<TD class='totalizadortabeladadosalinhadodireita'>$prazoDiasTotal(dias)<br>$prazoMesesTotal(meses)</TD>
                    			<TD class='totalizadortabeladadosalinhadodireita' nowrap>$i item(ns)</TD>
                    			</TR>";
                    }
                    ?>    
</TBODY>
</TABLE>
</TD>
</TR>
</TBODY>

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
</FORM>

</BODY>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, $vo);
}
?>
