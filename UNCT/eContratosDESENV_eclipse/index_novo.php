<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
//inicia os parametros
inicio();

$titulo = "MENU de Funções";
setCabecalho($titulo);

//var_dump(getEmailUsuarioLogado());
// echo getEmailUsuarioLogado();
?>

<!DOCTYPE html>
<HTML>
<HEAD>

<link rel="stylesheet" href="estilo.css"/>
<script type="text/javascript" src="jquery-1.4.2.js"></script>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_treemenu.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>

<SCRIPT language="javascript">
<?php
$countServicos = 0;
function getNumServico($count){
	$qtdfinalServicos = 2;
	return complementarCharAEsquerda($count, "0", $qtdfinalServicos);	
}

?>
	f = new Tree('Menu de Funcionalidades finalizadas e entregue a SEFAZ-PE (Homologação)', true);
	
	f2 = new Tree('Serviço <?=getNumServico(++$count)?> (Contratos)');
	f2.adicionarItem(new Link("Empenhos", "<?=caminho_funcoesHTML?>contrato_empenho", ""));
	f2.adicionarItem(new Link("CRIAR.Publicação.GERAL", "<?=caminho_funcoesHTML?>contrato/apublicar.php", "", null, true));
	f2.adicionarItem(new Link("Atualizar.Publicação", "<?=caminho_funcoesHTML?>contrato/atualizarPublicacao.php", "", null, true));
	f2.adicionarItem(new Link("Detalhamento.Reajustes", "<?=caminho_funcoesHTML?>contrato_consolidacao/detalharReajusteConsolidacao.php", "", null, true));
	f2.adicionarItem(new Link("Cálculo.Reajuste", "<?=caminho_funcoesHTML?>contrato/exibirInfoCalculoReajuste.php", "", null, true));

	f2.adicionarItem(new Link("Contratos não incluídos!", "<?=caminho_funcoesHTML?>contrato/contratoAincluir.php", "", null,true));
	f.adicionarItem(f2);
	
	//f3.adicionarItem(new Link("Demandas", "<?=caminho_funcoesHTML?>demanda", ""));
	f3 = new Tree('Serviço <?=getNumServico(++$count)?> (Demanda)');
	fgestao = new Tree('Serviço <?=getNumServico(++$count)?> (Gestão)');	
	<?php
	if(isUsuarioChefia()){
	?>			    
		f3.adicionarItem(new Link("Demanda por Usuário", "<?=caminho_funcoesHTML?>demanda_gestao/detalharDemandaUsuario.php", "", null, true));
		f3.adicionarItem(new Link("Metas", "<?=caminho_funcoesHTML?>demanda_gestao/exibirMetaGEAC.php", "", null, true));
		//f3.adicionarItem(new Link("Demanda por Usuário/Mês", "<?=caminho_funcoesHTML?>demanda_gestao/detalharDemandaUsuarioMes.php", "", null, true));
		f3.adicionarItem(new Link('______', '#', ''));
		f3.adicionarItem(new Link("ATENÇÃO: Tramitação Demanda", "<?=caminho_funcoesHTML?>demanda_tram", ""));

		fgestao.adicionarItem(new Link("Contratos a vencer/Ano", "<?=caminho_funcoesHTML?>contrato_consolidacao/detalharContratosAnosAVencer.php", "", null, true));		
		
		fgestao.adicionarItem(new Link("Rendimento Demanda", "<?=caminho_funcoesHTML?>demanda_gestao/indexRendimento.php", ""));
		fgestao.adicionarItem(new Link("Gestão Demanda", "<?=caminho_funcoesHTML?>demanda_gestao", ""));
							
	<?php 
	}
	?>	
	f.adicionarItem(f3);
	f.adicionarItem(fgestao);	

	f4 = new Tree('Serviço <?=getNumServico(++$count)?> (PAAP)');
    //f4.adicionarItem(new Link('Processo Administrativo de Aplicação de Penalidade (PAAP)', '<?=caminho_funcoesHTML?>pa', ''));    
    //f4.adicionarItem(new Link('Penalidades', '<?=caminho_funcoesHTML?>pa_penalidade', ''));
    f4.adicionarItem(new Link('EXTERNO: Penalidades e-Fisco', 'http://efisco.sefaz.pe.gov.br/sfi_fin_gbp/PREmitirFornecedorPenalidade', ''));
    f4.adicionarItem(new Link('EXTERNO: Penalidades e-Fisco (Por empresa)', 'https://efisco.sefaz.pe.gov.br/sfi_fin_gbp/PRManterFornecedorOcorrencia', ''));
    f4.adicionarItem(new Link('EXTERNO: Penalidades Portal da Transparência', 'http://www.portaltransparencia.gov.br/sancoes/ceis?ordenarPor=nome&direcao=asc', ''));
	f.adicionarItem(f4);

	/*fprocLic = new Tree('Serviço <?//=getNumServico(++$count)?> (Proc.Licitatório)');
	//fprocLic.adicionarItem(new Link('ARP', '<?=caminho_funcoesHTML.voARP::getNmTabela()?>', ''));
	//fprocLic.adicionarItem(new Link('Proc.Licitatório', '<?=caminho_funcoesHTML.voProcLicitatorio::getNmTabela()?>', ''));
	fprocLic.adicionarItem(new Link('Portarias das CPL´s', '<?=caminho_funcoesHTML.voProcLicitatorio::getNmTabela()?>/portarias.php', "", null,true));
	fprocLic.adicionarItem(new Link('EXTERNO: Mural PEIntegrado', 'https://www.peintegrado.pe.gov.br/Portal/Mural.aspx', "", null,true));	
	f.adicionarItem(fprocLic);*/	
	
	/*fSolicCompra = new Tree('Serviço <?//=getNumServico(++$count)?> (Compra)');
	//fSolicCompra.adicionarItem(new Link('<?=voSolicCompra::getTituloJSP()?>', '<?=caminho_funcoesHTML.voSolicCompra::getNmTabela()?>', ''));
	f.adicionarItem(fSolicCompra);*/	

	fMensageria = new Tree('Servico <?=getNumServico(++$count)?> (Mensageria)');
	//fMensageria.adicionarItem(new Link('Mensageria', '<?=caminho_funcoesHTML.voMensageria::getNmTabela()?>', ''));	
	fMensageria.adicionarItem(new Link('Mensageria Registro', '<?=caminho_funcoesHTML.voMensageriaRegistro::getNmTabela()?>', ''));
	f.adicionarItem(fMensageria);

	fADM = new Tree('ADMINISTRATIVO');
	<?php
	if(isUsuarioAdmin()){?>
		fADM.adicionarItem(new Link('Fila', '<?=caminho_funcoesHTML.voFilaDistribuicao::getNmTabela()?>', ''));
		fADM.adicionarItem(new Link('econti.3.0', 'index.html', ''));
	<?php }?>
			
	fADM.adicionarItem(new Link("Organograma-SEFAZ", "https://www.sefaz.pe.gov.br/Institucional/Secretaria/PublishingImages/Organograma2023v02.png", "", null,true));
	//fADM.adicionarItem(new Link("PAINEL (Atividades relevantes)", "agendamento.php?<?=constantes::$ID_REQ_IN_ENVIAR_EMAIL?>=N", ""));
	fADM.adicionarItem(new Link("Pagina TESTE", "teste.php", "", null,true));
	f.adicionarItem(fADM);

	<?php
		//documento de designacao do SAFI
		$vodocumento = new voDocumento(array(2019, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_LEGISLACAO, 1));
	?>
	f7 = new Tree('LEGISLAÇÃO');
	//f7.adicionarItem(new Link('Designação SAFI','<?=caminho_funcoesHTML."exibir_pdf.php?chave=". $vodocumento->getValorChaveHTML()?>', "", null,true));
	f7.adicionarItem(new Link('EXTERNO: Decreto Estadual Penalidade (DECRETO Nº 42.191/2015)', 'http://legis.alepe.pe.gov.br/texto.aspx?id=15904&tipo=', "", null,true));
	f7.adicionarItem(new Link('EXTERNO: Lei Execução Fiscal Multa (LEI Nº 13.178/2006)', 'http://legis.alepe.pe.gov.br/texto.aspx?id=2257&tipo=', "", null,true));
	f7.adicionarItem(new Link('EXTERNO: Boletins SCGE', 'http://www.scge.pe.gov.br/?page_id=781', "", null,true));
	f7.adicionarItem(new Link('EXTERNO: SCGEOrienta', 'https://www.scgeorienta.pe.gov.br/scgeorienta/login.jsf', "", null,true));

	
	f.adicionarItem(f7);
	
	/*flegislacao = new Tree('Serviço 05 (Legislação)');    
	flegislacao.adicionarItem(new Link('Decreto 42.191 - Aplicação de penalidade(PAAP)', 'h:\\ASSESSORIA JURÍDICA\\ATJA\\LEGISLAÇÃO\\DECRETO Nº 42.191 DE 2015 - APLICAÇÃO DE PENALIDADES A LICITANTES.pdf', ''));
	f.adicionarItem(flegislacao);*/

	<?php 
	if(isUsuarioRodaImportacao()){		
		if(isUsuarioAdmin()){?>
			/*f5 = new Tree('ADMINISTRADOR');				    
			f5.adicionarItem(new Link("ATUALIZAR CONTRATADA", "<?=caminho_funcoesHTML?>contrato/atualizarContratada.php", "", null,true));*/				
		<?php }?>
		/*f5.adicionarItem(new Link('______', '#', ''));
		f5.adicionarItem(new Link('______', '#', ''));
		f5.adicionarItem(new Link("LIMPAR TABELA CONTRATO", "<?=caminho_funcoesHTML. "contrato/importarContrato.php?". dbcontrato::$ID_REQ_INICIAR_TAB_CONTRATO?>=S", "", null,true));
		f5.adicionarItem(new Link('______', '#', ''));
		f5.adicionarItem(new Link('______', '#', ''));	
		f5.adicionarItem(new Link("IMPORTAR CSAFI", "<?=caminho_funcoesHTML?>contrato/importarContrato.php", "", null,true));
		f5.adicionarItem(new Link('______', '#', ''));

		//Link(label, href, seq, background, pInJanelaAuxiliar, pValue, pInSelecionado, pNmClasseCSS, pInComParametrosFramework, isLinkArquivo)
		//abre com janela auxiliar
		f5.adicionarItem(new Link("IMPORTAR CV-SAFI", "<?=caminho_funcoesHTML?>contrato/importarConvenio.php?tipo=V", "", null,true));
		f5.adicionarItem(new Link('______', '#', ''));
		f5.adicionarItem(new Link("IMPORTAR PROFISCO", "<?=caminho_funcoesHTML?>contrato/importarConvenio.php?tipo=P", "", null,true));
		//f5.adicionarItem(new Link("REMOVER CARACTERES ESPECIAIS", "<?=caminho_funcoesHTML."contrato/atualizarContratada.php?". dbcontrato::$ID_REQ_REMOVER_CARACTER_ESPECIAL?>=S", "", null,true));*/
		//f.adicionarItem(f5);	
	<?php
	}
	?>

</SCRIPT>
</HEAD>
<?php 
echo setTituloPagina($titulo);

$linhanovomenu = getMenuHTML();

$numcolspanbottom = 2;
$colspanbottom = "colspan=$numcolspanbottom";
?>
<BODY CLASS="paginadados">
	<FORM name="frm_principal" method="post">
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value=""> 
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
        			<TR>
            			<TD class="conteinerconteudodados">
            			 <DIV id="div_conteudodados" class="conteudodados">
							<TABLE id="table_conteudodados" class="conteudodados" cellpadding="0" cellspacing="0">
                    				<TR>
                        				<TD valign="top" bgcolor="#A5B9D7" width="1%" nowrap>
											<div class="container">
											      <?=$linhanovomenu?>
											</div>											
                        				</TD>                    				
                        				<TD valign="top" bgcolor="#A5B9D7">
                        				<?=getTextoHTMLNegrito("<br>MENU COMPLEMENTAR")?>:
											<SCRIPT>f.escrever(false, 0);</SCRIPT>
                        				</TD>
                    				</TR>
                    				<TR>
                        				<TD class="tabeladadosdestacadonegrito" <?=$colspanbottom?>>ORIENTAÇÃO:
                        				</TD>
                    				</TR>
                    				<?php
                    				$pastafluxos = "fluxos/geac";
                    				$SUBFLUXO = "";
                    				$fluxos = getTextoHTMLNegrito("MACROFLUXO - ") . imprimeLinkDocumento("https://drive.google.com/file/d/18NSAw4WlLK3wrXCXp9ADsfEWdRB32XrZ/view?usp=sharing"
                    						, "GEAC","", false);                    				
                    				$fluxos .= getTextoHTMLNegrito("SUBFLUXOS - ") . $SUBFLUXO . imprimeLinkDocumento(caminho_imagens . "/$pastafluxos/Gestão de Contratos e Convênios - Formalização contrato mater.png"
                    						, "Mater", "", false);
                    				$fluxos .= $SUBFLUXO . imprimeLinkDocumento(caminho_imagens . "/$pastafluxos/Gestão de Contratos e Convênios - Prorrogação.png"
                    						, "Prorrogação", "", false);
                    				$fluxos .= $SUBFLUXO . imprimeLinkDocumento(caminho_imagens . "/$pastafluxos/Gestão de Contratos e Convênios - Reajuste.png"
                    						, "Reajuste", "", false);
                    				$fluxos .= $SUBFLUXO . imprimeLinkDocumento(caminho_imagens . "/$pastafluxos/Gestão de Contratos e Convênios - Acréscimo-Supressão.png"
                    						, "Acréscimo.Supressão", "", false);
                    				$fluxos .= $SUBFLUXO . imprimeLinkDocumento(caminho_imagens . "/$pastafluxos/Gestão de Contratos e Convênios - Rerratificação.png"
                    						, "Rerratificação", "", false);
                    				
                    				echo "<TR><TD class='campoformulario' $colspanbottom>$fluxos</TD></TR>";
                    				                    				
                    				/*$vodocumento = new voDocumento(array(2018, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_OUTROS, 3));
                    				echo imprimeBotaoDocumento($vodocumento, "Manual Visto Edital");*/
                    				                    				
                    				echo imprimeLinkDocumento("https://drive.google.com/file/d/17huw7UuA4A3U5V6EIYUelDWGKXJA1BE-/view?usp=sharing"
                    						, getTextoHTMLNegrito("ECONTI - MANUAL (em constante evolução)"),$numcolspanbottom);

                    				echo imprimeLinkDocumento("https://drive.google.com/file/d/17jRd3Yf82ye4CKPdbxjxQZQviMojV2Rq/view?usp=sharing"
                    						, getTextoHTMLNegrito(dominioSetor::$DS_SETOR_GEAC . "2.0 - MANUAL (em constante evolução)"),$numcolspanbottom);                    				                    				
                    				
                    				echo imprimeLinkDocumento("https://drive.google.com/file/d/14RsY1lx7kaPACTiNWVlVpOJUCYJH9j44/view?usp=drive_link"
                    						, getTextoHTMLDestacado(dominioSetor::$DS_SETOR_GEAC . " MANUAL CONTRATOS - PEINTEGRADO"),$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2025, dominioSetor::$CD_SETOR_GEAC,dominioTpDocumento::$CD_TP_DOC_OUTROS, 3));
                    				echo imprimeBotaoDocumento($vodocumento, getTextoHTMLDestaqueAmarelo("CONTRATO LEGADO PEI"),$numcolspanbottom);                    				
                    				
                    				/*echo imprimeLinkDocumento("https://drive.google.com/file/d/17iB_biLuQBCRKVc3jsYH3vLxBHfBzvxo/view?usp=sharing"
                    						, getTextoHTMLNegrito(dominioSetor::$DS_SETOR_GEAC . " ANTIGO - MANUAL"),$numcolspanbottom);*/                    				                 				                    				
                    				
                    				$vodocumento = new voDocumento(array(2019, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_CHECKLIST, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Procedimento ATJA/CPL para visto em Edital.",$numcolspanbottom);
                    				
                    				/*$vodocumento = new voDocumento(array(2018, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_CHECKLIST, 4));
                    				echo imprimeBotaoDocumento($vodocumento, "Quadro Resumo Competência e Autorização Prévia SAD");*/
                    				
                    				$vodocumento = new voDocumento(array(2018, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_OUTROS, 47));
                    				echo imprimeBotaoDocumento($vodocumento, "Documentação exigida pela SAD",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2018, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_CHECKLIST, 3));
                    				echo imprimeBotaoDocumento($vodocumento, "Compilação Decreto 42.191/15 - PAAP",$numcolspanbottom);
                    				                    				
                    				/*$vodocumento = new voDocumento(array(2019, dominioSetor::$CD_SETOR_PGE,dominioTpDocumento::$CD_TP_DOC_CHECKLIST, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Checklist PGE para inscrição em dívida ativa.");*/
                    				
                    				$vodocumento = new voDocumento(array(2019, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_CHECKLIST, 2));
                    				echo imprimeBotaoDocumento($vodocumento, "Manual Publicação CEPE.DOE.",$numcolspanbottom);
                    				
                    				?>
                    				<TR>
                        				<TD class="tabeladadosdestacadonegrito" <?=$colspanbottom?>>PROCESSOS:
                        				</TD>
                    				</TR>
                    				<?php 
                    				//verificar a possibilidade de usar o documento checklist pra fazer um laco e buscar esses documentos dinamicamente no econti
                    				//facilitando a exibicao nesta tela direto quando incluido no banco
                    				//SUGESTAO: usar o tipo documento CHECKLIST
                    				/*$vodocumento = new voDocumento(array(2020, dominioSetor::$CD_SETOR_UNCT,dominioTpDocumento::$CD_TP_DOC_OUTROS, 44));
                    				echo imprimeBotaoDocumento($vodocumento, "FLUXOGRAMA CONTRATOS");*/
                    				                    				
                    				$vodocumento = new voDocumento(array(2020, dominioSetor::$CD_SETOR_UNCT,dominioTpDocumento::$CD_TP_DOC_OUTROS, 50));
                    				echo imprimeBotaoDocumento($vodocumento, "COMO CADASTRAR FORNECEDOR EXTERNO NO SEI",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2020, dominioSetor::$CD_SETOR_UNCT,dominioTpDocumento::$CD_TP_DOC_OUTROS, 45));
                    				echo imprimeBotaoDocumento($vodocumento, "COMO REGISTRAR APOSTILAMENTOS",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2019, dominioSetor::$CD_SETOR_DILC,dominioTpDocumento::$CD_TP_DOC_OUTROS, 2));
                    				echo imprimeBotaoDocumento($vodocumento, "MACROPROCESSO LICITAÇÃO",$numcolspanbottom);
                    				
                    				?>
                    				<TR>
                        				<TD class="tabeladadosdestacadonegrito" <?=$colspanbottom?>>LEGISLAÇÃO:
                        				</TD>
                    				</TR>                    				
                    				<?php 
                    				/*$vodocumento = new voDocumento(array(2018, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_LEGISLACAO, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Decreto Penalidade");*/
                    				
                    				$vodocumento = new voDocumento(array(2020, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_OUTROS, 116));
                    				echo imprimeBotaoDocumento($vodocumento, "Resolucao TCE 003/16 - Publicação extrato contratos",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2020, dominioSetor::$CD_SETOR_GOV,dominioTpDocumento::$CD_TP_DOC_LEGISLACAO, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Resolucao CPF 001/20 - suspensao contratacoes CORONAVIRUS",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2023, dominioSetor::$CD_SETOR_PGE,dominioTpDocumento::$CD_TP_DOC_LEGISLACAO, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Consulta boletins PGE",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2015, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_LEGISLACAO, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Centralização SAD",$numcolspanbottom);
                    				
                    				$vodocumento = new voDocumento(array(2019, dominioSetor::$CD_SETOR_ATJA,dominioTpDocumento::$CD_TP_DOC_LEGISLACAO, 1));
                    				echo imprimeBotaoDocumento($vodocumento, "Designacao SAFI",$numcolspanbottom);
                    				
                    				?>
                     				<!--<TR>
                                    	<TH  class="titulopassoapasso" ><B>Outros Sistemas</B></TH>
                                	</TR>
                    				<TR>
                        				<TD valign="top" bgcolor="#A5B9D7">
											<SCRIPT>fOutros.escrever(false, 0);</SCRIPT>
                        				</TD>
                    				</TR>-->
                				
            				</TABLE>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
		</FORM>
</BODY>
<script type="text/javascript" src="script.js"></script>
</HTML>
<?php 
}catch(Exception $ex){
	tratarExcecaoHTML($ex, null, "funcoes/mensagemErro.php");
}
?>
