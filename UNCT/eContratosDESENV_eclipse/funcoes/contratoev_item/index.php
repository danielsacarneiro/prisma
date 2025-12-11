<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

//inicia os parametros
inicio();

$vo = new voContratoEventoItem();

$titulo = "CONSULTAR " . $vo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterContratoEventoItem();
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
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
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
	if(confirm("Só é permitida exclusão total de itens. <?=voMensageria::$MSG_CONFIRMACAO_EXCLUSAO_VARIOS?>")){
		//consultar vai como S porque, para excluir varios, eh preciso ter consultado antes
		location.href="confirmar.php?funcao=" + funcao + "&chave=" + chave;
	}	
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
	//location.href="manter.php?funcao=<?=constantes::$CD_FUNCAO_INCLUIR?>";
}

function alterar() {
	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }
    ?>
    var chave = document.frm_principal.rdb_consulta.value;
    //alert(chave);
    location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function transferirDadosEvento(sq, ano, cd, tp, cdEspecie, sqEspecie){
	var campoAnoContrato = document.frm_principal.<?=vocontrato::$nmAtrAnoContrato?>;
	var campoCdContrato = document.frm_principal.<?=vocontrato::$nmAtrCdContrato?>;
	var campoTipoContrato = document.frm_principal.<?=vocontrato::$nmAtrTipoContrato?>;
	var campoCdEspecie = document.frm_principal.<?=vocontrato::$nmAtrCdEspecieContrato?>;
	var campoSqEspecie = document.frm_principal.<?=vocontrato::$nmAtrSqEspecieContrato?>;
	var campoSqEvento = document.frm_principal.<?=voContratoEvento::$nmAtrTp?>;

	campoAnoContrato.value = ano;
	campoCdContrato.value = completarNumeroComZerosEsquerda(cd,3);
	campoTipoContrato.value = tp;
	campoCdEspecie.value = cdEspecie;
	campoSqEspecie.value = sqEspecie;
	campoSqEvento.value = sq;
}

function selecionar() {
	if(!isCheckBoxConsultaSelecionado("rdb_consulta"))
		return;
		
	if (window.opener != null) {
		var str = retornarValoresCheckBoxesSelecionadosComoString("rdb_consulta", true);
		//alert(str);						
		window.opener.transferirDadosEventoItens(str);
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
	        <?php	        	
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        ?>
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan=3>
	            <?php	             
	            $pArray = array($filtro->voContratoEvento->vocontrato,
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
				$combo = new select(dominioCaracteristicasContrato::getColecao());
				echo $combo->getHtmlCombo(voContratoEvento::$nmAtrTp, voContratoEvento::$nmAtrTp, $filtro->voContratoEvento->tp, true, "camponaoobrigatorio", false, "");
				?>
				</TD>
				<TH class="campoformulario" nowrap width="1%">Sq.:</TH>
	            <TD class="campoformulario">
				<?php				
				echo getInputText(voContratoEvento::$nmAtrSq, voContratoEvento::$nmAtrSq, complementarCharAEsquerda($filtro->voContratoEvento->sq, "0", 3), "camponaoobrigatorio", 3);
				echo "| Lote:" . getInputText(voContratoEventoItem::$nmAtrSqLote, voContratoEventoItem::$nmAtrSqLote, complementarCharAEsquerda($filtro->sqLote, "0", 3), "camponaoobrigatorio", 3);
				?>
				</TD>				
	        </TR>
	        <TR>	
            </TD>
			<TH class="campoformulario" nowrap width="1%">Cd.Efisco:</TH>
            <TD class="campoformulario" width="1%">
            <INPUT type="text" id="<?=voContratoEventoItem::$nmAtrCdItem?>" name="<?=voContratoEventoItem::$nmAtrCdItem?>"  
            value="<?php echo($filtro->cdItem);?>" 
            class="camponaoobrigatorio" size="12"
            onkeyup="validarCampoNumericoPositivo(this);"
            >
            </TD>
			<TH class="campoformulario" nowrap width="1%">Dt.Efeitos:</TH>
            <TD class="campoformulario">  
            <?php 
            $idTextDtEfeitos = voContratoEvento::$nmAtrDtReferencia;
            echo getInputTextData($idTextDtEfeitos, $idTextDtEfeitos, $filtro->voContratoEvento->dtReferencia);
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
                  <TH class="headertabeladadosalinhadocentro" width="1%"><?=getXGridConsulta("rdb_consulta", true)?></TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%">Sq.Hist</TH>
                  <?php 
                  }
                  ?>
                    <TH class="headertabeladados" width="1%" nowrap>Lote</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Cd.Efisco</TH>
					<TH class="headertabeladados" width="1%" nowrap >Tipo/Sq</TH>
                    <TH class="headertabeladados" width="80%" nowrap>Contrato</TH>
                    <TH class="headertabeladados" width="1%" nowrap>Carac.</TH>
					<TH class="headertabeladados" width="1%" nowrap>Dt.Referência</TH>
					<TH class="headertabeladados" width="1%" nowrap >Qtd</TH>                    
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Unit</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Fator</TH>
                    <TH class="headertabeladados" width="1%" nowrap >Vl.Item</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                                
                $colspan=10+1;
                if($isHistorico){
                	$colspan++;
                }
                
                for ($i=0;$i<$tamanho;$i++) {
                		$registro = $colecao[$i];
                		$voAtualcontratoev = new voContratoEvento();
                		$voAtualcontratoev->getDadosBanco($registro);
                		
                		$voAtual = new voContratoEventoItem();
                        $voAtual->getDadosBanco($registro);  
                                                
                        $vocontratoAtual = $voAtualcontratoev->vocontrato;
                        //$vocontratoAtual->getDadosBanco($registro);
                        $empresa = $registro[vopessoa::$nmAtrNome];
                        $contrato = $vocontratoAtual->getCodigoContratoFormatado(true,true);
                        if(isAtributoValido($empresa)){
                        	$contrato .= ": ".$empresa;
                        }  
                        
                        $dsCaracteristicas = $vocontratoAtual->inCaracteristicas;
                        $dsCaracteristicas = dominioCaracteristicasContrato::getDescricaoColecaoChave($dsCaracteristicas, false, dominioCaracteristicasContrato::getColecaoConsulta());
                        
                        $tipo = $voAtualcontratoev->tp;
                        $tipo = getTextoHTMLDestacado(dominioTipoContratoEvento::getDescricao($tipo), dominioTipoContratoEvento::getCorTipoEvento($tipo), false);
                        
                        $sqEvento = complementarZerosAEsquerda($voAtualcontratoev->sq);
                        $tipo .= "/".$sqEvento;
                                                
                        $array = getArrayHTMLInfoTermoNaoNumerado($voAtualcontratoev);
                        $classLinha = $array[1];
                        $isTermoNaoNumerado = $array[0];
                        if($isTermoNaoNumerado){
                        	$strONMouse = getJSTextoHTMLTabelaTagMouseOver(vocontrato::$DS_TERMO_NAO_NUMERADO);
                        }
                        
                        echo getHTMLTRAbreConsulta($voAtual, false, $classLinha, $strONMouse);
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
                    <TD class="tabeladados" width="1%" nowrap><?=complementarZerosAEsquerda($voAtual->sqLote);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=$voAtual->cdItem;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?php echo $tipo;?></TD>
                    <TD class="tabeladados" ><?php echo $contrato;?></TD>
                    <TD class="tabeladados" ><?php echo $dsCaracteristicas;?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getData($voAtualcontratoev->dtReferencia);?></TD>
					<TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->qtd);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->vlUnitario,4);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->fator);?></TD>
                    <TD class="tabeladados" width="1%" nowrap><?=getMoeda($voAtual->vlItem);?></TD>                    
                </TR>					
                <?php
				}	
				
				if($filtro->temColecaoTotalizadores()){
					$arrayTotalizadores = $filtro->getColecaoTotalizadores();
					$colspanTotalizador = $colspan - sizeof($arrayTotalizadores)+2;
					//var_dump($arrayTotalizadores);
					?>
	                <TR>
	                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspanTotalizador?>>TOTAL:</TD>
	                    <TD class="totalizadortabeladadosalinhadodireita"><?php echo getMoeda($arrayTotalizadores[voContratoEventoItem::$nmAtrVlItem])?></TD>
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
                            $arrayBotoesARemover = array(constantes::$CD_FUNCAO_ALTERAR);
                            echo getBotoesRodapeComRestricao($arrayBotoesARemover, true, null, $vo);
                            
                            //getBotoesRodapeComRestricao($arrayBotoesARemover, $restringeBotaoSemValidarPermissao = false, $arrayBotoesImprimirLupa=null, $voentidade=null) {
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
