<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."selectExercicio.php");

try{
//inicia os parametros
inicio();
$chave = @$_GET["chave"];
$titulo = "DETALHAR " . voDemanda::getTituloDemandaUsuarioJSP();
setCabecalho($titulo);

$vo = new voDemanda();
$filtro  = new filtroConsultarDemandaUsuario(false, true);
$cdSetor = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrCdSetorVinculo);
if(!isAtributoValido($cdSetor)){
    $cdSetor = dominioSetor::$CD_SETOR_GEAC;
}
$filtro->cdSetorVinculo = $cdSetor;
$filtro->inCaracteristicasUsu = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrInCaracteristicas);
$filtro->inDesativado = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrInDesativado);
$filtro->situacao = getAtributoHTMLGETouPOST(voDemanda::$nmAtrSituacao);

$vodemanda = new voDemanda();
$tpdemandacontrato = getAtributoHTMLGETouPOST(voDemanda::$nmAtrTpDemandaContrato);
$dtreferencia = getAtributoHTMLGETouPOST(voDemanda::$nmAtrDtReferencia);
$vodemanda->tpDemandaContrato = $tpdemandacontrato;
$vodemanda->dtReferencia = $dtreferencia;
$filtro->vodemanda = $vodemanda;

/*$situacaoinicial = array(dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER);
if(!isAtributoValido($filtro->situacao)){
    $filtro->situacao = $situacaoinicial;
}*/

$filtro->voPrincipal = $vo;
//$filtro = filtroManter::verificaFiltroSessao($filtro);
//$filtro = getObjetoSessao($filtro->nmFiltro, true);
//$ano = @$_GET[voDemanda::$nmAtrAno];
//$filtro->vodemanda->ano = $ano;

//$filtro = new filtroManter();
$filtro->isValidarConsulta = false;
$filtro->cdAtrOrdenacao = filtroConsultarDemandaUsuario::$NmColNumTotalDemandas . " DESC ";

$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$dbprocesso = NEW dbDemanda();
$colecao = $dbprocesso->consultarTelaConsultaDemandaUsuario($filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$inConsultaHTML = getInConsultarHTMLString();
$idCampoCarac = voUsuarioInfo::$nmAtrInCaracteristicas;
$nmCampoCarac = $idCampoCarac ."[]";
$nmCampoTpDemandaContrato = voDemanda::$nmAtrTpDemandaContrato."[]";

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
<?=setTituloPagina($vo->getTituloDemandaRendimentoJSP())?>
</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="detalharDemandaUsuario.php?consultar=S">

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
	        <?php
	        include_once(caminho_util. "dominioSimNao.php");
	        
	        $jssubmit= " onChange='document.frm_principal.submit();' ";
	        $jssubmitcheckbox = str_replace("onChange=", "", $jssubmit);
	        $jssubmitcheckbox = str_replace("'", "", $jssubmitcheckbox);

	        	$comboSimNao = new select(dominioSimNao::getColecao());	         
	            $selectExercicio = new selectExercicio(constantes::$ANO_INICIO);
	            
	            $comboSetor = new select(dominioSetor::getColecao());
	            $idSetorVinculo = voUsuarioInfo::$nmAtrCdSetorVinculo;
	            $arraySetor = array($idSetorVinculo,$idSetorVinculo, $filtro->cdSetorVinculo, true, true, "camponaoobrigatorio", false, "", null, false, constantes::$CD_NAO);
	            $arraySetor[7] =$jssubmit;
	            $combovinculo = " Vínculo:" . $comboSetor->getHtmlComboArray($arraySetor);	            
			  ?>
			<TR>
			    <TH class="campoformulario" nowrap width="1%">Demanda:</TH>
                <TD class="campoformulario" nowrap width="1%">
                <?php                
                echo " Ano : " . $selectExercicio->getHtmlCombo(voDemanda::$nmAtrAno,voDemanda::$nmAtrAno, $filtro->ano
                        , true, "camponaoobrigatorio", false
                        , " $jssubmit ");
                echo $combovinculo;
                $arrayTipoDemandaContrato = array($nmCampoTpDemandaContrato, $filtro->vodemanda->tpDemandaContrato
                        , dominioTipoDemandaContrato::getColecaoConsulta(), 2, true, "$jssubmitcheckbox", true);
                //echo dominioTipoDemandaContrato::getHtmlChecksBox($nmCampoTpDemandaContrato, $filtro->vodemanda->tpDemandaContrato, dominioTipoDemandaContrato::getColecaoConsulta(), 2, true, "", true);
                $arrayTipoDemandaContrato[16] = true;
                $arrayTipoDemandaContrato[18] = dominioTipoDemandaContrato::getColecaoCores();
                echo dominioTipoDemandaContrato::getHtmlChecksBoxArray($arrayTipoDemandaContrato);
                
                ?>
                </TD>			
                <TH class="campoformulario" nowrap width="1%">Situação:</TH>
                <TD class="campoformulario" >
						<?php 
						$comboSituacao = new select(dominioSituacaoDemanda::getColecaoHTMLConsulta());
						echo $comboSituacao->getHtmlCombo(voDemanda::$nmAtrSituacao,voDemanda::$nmAtrSituacao."[]", $filtro->situacao
						        , true, "camponaoobrigatorio", false
						        , " $jssubmit multiple ");
						echo getCheckboxSelecionaTodos("teste", voDemanda::$nmAtrSituacao);?>
                </TD>
			</TR>
		<TR>
	            <TH class="campoformulario" nowrap width="1%">Características:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php 
	            $arrayParamCarac = array($nmCampoCarac, $filtro->inCaracteristicasUsu, null, 1, false, $jssubmitcheckbox, false, " ");
	            //$arrayParamCarac[12] = true;
	            echo dominioUsuarioCaracteristicas::getHtmlChecksBoxArray($arrayParamCarac);
	            
	            $dtcorte = filtroConsultarDemandaUsuario::$ID_REQ_DtInicial;
	            $dtcortefim = filtroConsultarDemandaUsuario::$ID_REQ_DtFinal;
	             ?>
	            </TD>            
        </TR>
		<TR>
	           <TH class="campoformulario" nowrap width="1%">Geral:</TH>
	            <TD class="campoformulario" colspan=3>
	            Período : 
						<INPUT type="text" 
	            	       id="<?=$dtcorte?>" 
	            	       name="<?=$dtcorte?>" 
	            			value="<?php echo($filtro->dtInicial);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10"> a
	            			 
						<INPUT type="text" 
	            	       id="<?=$dtcortefim?>" 
	            	       name="<?=$dtcortefim?>" 
	            			value="<?php echo($filtro->dtFinal);?>"
	            			onkeyup="formatarCampoData(this, event, false);" 
	            			class="camponaoobrigatorio" 
	            			size="10" 
	            			maxlength="10">
	            			 
	            
	            <?php            	
            	echo " | Desativado?: " . $comboSimNao->getHtmlCombo(voUsuarioInfo::$nmAtrInDesativado,voUsuarioInfo::$nmAtrInDesativado, $filtro->inDesativado, true, "camponaoobrigatorio", false,
            	$jssubmit);
            	
            	echo getBotao("bttpesquisa", "Pesquisar", "botaop", true, null);
	            ?>
			    </TD>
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
                    <TH class="headertabeladados" width="90%">Usuário</TH>
                    <TH class="headertabeladados"width="1%" nowrap >Num.Demandas</TH>                                       
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=1;
                //laco para calcular o total
                
                $numTotalDemandas = 0;
                
                $voAtual = new voDemanda();
                for ($i=0;$i<$tamanho;$i++) {
                	$registro = $colecao[$i];
                	$voAtual->getDadosBanco($registro);
                	
                	$nmUsuario = $registro[vousuario::$nmAtrName];
                	
                	$numDemandas = $registro[filtroConsultarDemandaUsuario::$NmColNumTotalDemandas];
                	$numTotalDemandas += $numDemandas; 
                ?>
                <TR class="dados">
                    <TD class="tabeladados"><?php echo $nmUsuario?></TD>
                    <TD class="tabeladadosalinhadodireita" nowrap>
                    <?php 
                    $str = complementarCharAEsquerda($numDemandas, "0", constantes::$TAMANHO_CODIGOS_SAFI);
                    echo $str;
                    ?>
                    </TD>                    
                </TR>					
                <?php
                	$numTotalRegistros++;
				}				
                ?>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total:</TD>
					<TD class="totalizadortabeladadosalinhadodireita"><?=complementarCharAEsquerda($numTotalDemandas, "0", constantes::$TAMANHO_CODIGOS_SAFI)?></TD>
                </TR>
				<TR>
                    <TD class="totalizadortabeladados" colspan=<?=$colspan+1?>>Total de registros(s): <?=$numTotalRegistros?></TD>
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
                            echo getBotaoFechar($vo);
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
	//tratarExcecaoHTML($ex, $vo);
}
?>
