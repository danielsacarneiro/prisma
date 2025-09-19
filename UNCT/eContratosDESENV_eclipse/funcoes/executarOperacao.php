<?php  
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
//inicia os parametros
inicioComValidacaoUsuario(true);
//inicioComValidacaoUsuario(true);

$titulo = "OPERAÇÃO RECEBIMENTO DEMANDA";
//setCabecalho($titulo);
$nivel = 1;
setCabecalhoPorNivel ( $titulo, $nivel);
?>
<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
</HEAD>
<?php
//echo setTituloPagina($titulo);
echo setTituloPaginaPorNivel ( $titulo, $nivel);
?>
<BODY CLASS="paginadados">
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
        			<TR>
            			<TH class="campoformulario">
<?php
$nmFiltroExportar = @$_GET [filtroManter::$ID_REQ_NmFiltroExportar];
if(isAtributoValido($nmFiltroExportar)){
    $filtro = getObjetoSessao($nmFiltroExportar);
    $colecaoPlanilha = $filtro->consultarExportarPlanilha();    
}else{
    $textoDemanda = getAtributoHTMLGETouPOST(voDemanda::$nmAtrTexto);    
    if(isAtributoValido($textoDemanda)){
        $filtroDemanda = new filtroManterDemanda(false);
        $vodemanda = new voDemanda();
        $arraySEI = explode(";", $textoDemanda);
        $vodemanda->prt = $arraySEI;
        $vodemanda->situacao = array_keys(dominioSituacaoDemanda::getColecaoAFazer());
        $filtroDemanda->cdSetorAtualExcludente = dominioSetor::$CD_SETOR_GEAC;
        $filtroDemanda->vodemanda = $vodemanda;
        
        $dbdemanda = new dbDemanda();        
        $colecaoPlanilha = $dbdemanda->consultarDemandasAReceber($filtroDemanda);
    }
}


if(!isColecaoVazia($colecaoPlanilha)){
    $numDemandas = sizeof($colecaoPlanilha);
    $str = complementarZerosAEsquerda($numDemandas) . " SEI(s) encontrados para processamento!<br>";
    echoo(getTextoHTMLNegrito($str));
    
    $dbdemanda = new dbDemanda();
    $qtdprocessadas = 0;
    foreach ($colecaoPlanilha as $registrobanco){
        $vodemanda = new voDemanda();
        $vodemanda->getDadosBanco($registrobanco);
        
        try {
            $chavestr = $vodemanda->getMensagemRetornoTelaSucesso();
            $numDemandasPorSEI = $registrobanco[filtroManterDemanda::$NmColQtdDemandas];
            $sei = $vodemanda->prt;
            $sei = voDemanda::getNumeroPRTComMascara($sei);
            if($numDemandasPorSEI != 1){
                throw new excecaoGenerica("Erro operação: $numDemandasPorSEI demandas encontradas para o SEI '$sei'.");
            }            
            
            $vodemanda = $dbdemanda->receberSEIDemanda($vodemanda);
            echoo($vodemanda->getMensagemRetornoTelaSucesso());
            $qtdprocessadas++;
        } catch (Exception $e) {
            echoo($chavestr);
            echoo(getTextoHTMLDestaqueAmarelo($e->getMessage()));
        }
        echoo("");
    }
    $qtdprocessadas = complementarZerosAEsquerda($qtdprocessadas);
    echoo("<br>".getTextoHTMLNegrito("$qtdprocessadas demandas processadas!"));
    
}else{
    echoo(getTextoHTMLNegrito("Nenhuma demanda selecionada para processamento!"));
}
echoo("* Demandas não relacionadas podem não preencher os requisitos para processamento!");
//echo getTagHtmlJavaScript("alert('Operação realizada com sucesso!');window.close();");
//echo getTagHtmlJavaScript("alert('Operação realizada com sucesso!');");

//redirecionarPagina($linkSEI);
}catch (Exception $ex){
	tratarExcecaoHTML($ex,null, "mensagemErro.php","funcaoJS=window.close");
}
?>
            			</TH>
            			</TR>
            			
						<TR>
                            <TD class="conteinerbarraacoes">
                            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                                <TBODY>
                                    <TR>
                                     <TD class='botaofuncao'>            			            			
									<?=getBotaoFechar()?>
									</TD>
									<TD class='botaofuncao'>            			            			
									<?=getBotaoVoltar()?>
									</TD>																		
									</TR>
								</TBODY>
							</TABLE>     
						</TR>   			        			       			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>