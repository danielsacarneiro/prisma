<?php
include_once (caminho_lib . "dbprocesso.obj.php");
// include_once(caminho_util."bibliotecaDataHora.php");

class dbContratoEvento extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );

		$colecaoAtributoCoalesceNmPessoa = array (
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato,
		);

		$atributoCoalesceDtBaseReajuste[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtBaseReajuste;
		$atributoCoalesceDtBaseReajuste[] = "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrDtProposta;
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				"$nmTabelaContrato.".vocontrato::$nmAtrDtVigenciaInicialContrato,
				"$nmTabelaContrato.".vocontrato::$nmAtrDtVigenciaFinalContrato,
				"$nmTabelaContrato.".vocontrato::$nmAtrVlGlobalContrato,
				$nmTabelaContratoInfo . "." . voContratoInfo::$nmAtrInEscopo,
		        getSQLCOALESCE($atributoCoalesceDtBaseReajuste,voContratoInfo::$nmAtrDtBaseReajuste),
				getSQLCOALESCE ( $colecaoAtributoCoalesceNmPessoa, vopessoa::$nmAtrNome )
		);

		$queryJoin .= "\n left JOIN " . $nmTabelaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryJoin .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
			
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaContratoInfo ;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato;
		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato;
		$queryJoin .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato;
		$queryJoin .= " AND $nmTabelaContratoInfo." . vocontrato::$nmAtrInDesativado . "='N'";
		
		$queryJoin .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
		$queryJoin .= "\n ON ";
		$queryJoin .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;


		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
	}

	/**
	 * 
	 * @param filtroManterContratoEvento $filtro
	 * @return string
	 */
	function consultarTelaConsultaFiltro($filtro) {
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		//static::$FLAG_PRINTAR_SQL = true;
		$vo = new vocontrato();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabelaContrato = $vo->getNmTabelaEntidade ($isHistorico);

		//define as tabelas
		$nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );
		//define os atributos
		$colecaoAtributoCoalesceNmPessoa = array (
				$nmTabelaPessoaContrato . "." . vopessoa::$nmAtrNome,
				$nmTabelaContrato . "." . vocontrato::$nmAtrContratadaContrato
		);
				
		$arrayColunasRetornadasComum = array (
				"$nmTabelaContratoEvento.*",
				//"$nmTabelaContrato.".vocontrato::$nmAtrDtAssinaturaContrato,
				
				getSQLDataContratoEventoTermoNaoNumerado(),
				
				"$nmTabelaContrato.".vocontrato::$nmAtrDtVigenciaInicialContrato,
				"$nmTabelaContrato.".vocontrato::$nmAtrDtVigenciaFinalContrato,				
				"$nmTabelaContrato.".vocontrato::$nmAtrInCaracteristicas,
				getSQLCOALESCE ( $colecaoAtributoCoalesceNmPessoa, vopessoa::$nmAtrNome ),
		);
		
		if (isAtributoValido($filtro->inTrazerSomenteAssinados)) {
			$sqlComDataAssinaturaNaoNula = " AND " . vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";
		}		

		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		$queryFrom = " FROM $nmTabelaContratoEvento ";
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";		
		$queryFrom .= $sqlComDataAssinaturaNaoNula;				

		$queryFrom .= "\n LEFT JOIN " . $nmTabelaPessoaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaPessoaContrato . "." . vopessoa::$nmAtrCd . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdPessoaContratada;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContratoEventoItem;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrSq;
		$queryFrom .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrTp;
		
		//$filtro = new filtroManterContratoEvento();			
		//$arrayColunasChaveSemSq = removeColecaoAtributos ( voContratoEvento::getAtributosChavePrimaria (), array(voContratoEvento::$nmAtrSq) );
		$arrayColunasChaveSemSq = voContratoEvento::getAtributosChavePrimaria();
		$arrayColunasChaveSemSq = incluiNomeTabelaAtributoArray($arrayColunasChaveSemSq, $nmTabelaContratoEvento);
		$filtro->groupby = $arrayColunasChaveSemSq;
		
		//var_dump($arrayColunasChaveSemSq);
		
		//$filtro = new filtroManterContratoItem();
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
		
		//$retorno = $this->consultarFiltroSemPaginacao( $filtro, $querySelect);
	}
	
	function consultarContratoItens($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		$vo = new vocontrato();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabelaContrato = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaContratoMAX = filtroManterContratoEvento::$NM_TABELA_CONTRATO_MAX;
	
		//define as tabelas
		$nmTabContratoEventoITEMVlUniAtualizado = $nmTabelaContratoEventoItem = voContratoEventoItem::getNmTabelaStatic ( false );
		$nmTabContratoEventoVlUniAtualizado = $nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		
		$isAtualizarValorUnitario = isAtributoValido($filtro->voContratoEventoATUALOpcional);
		
		$arrayDtReferencia = array("$nmTabelaContratoEvento.". voContratoEvento::$nmAtrDtReferencia, "$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaInicialContrato, "DATE(NOW())");
		$arrayColunasRetornadasComum = array (
					"$nmTabelaContratoEventoItem.*",
					"$nmTabelaContratoEvento.*",
		            getSQLCOALESCE($arrayDtReferencia,filtroManterContratoEvento::$NmColDtReferencia_HojeSeNula),
					"$nmTabelaContrato." . vocontrato::$nmAtrVlGlobalContrato,
					"$nmTabelaContrato." . vocontrato::$nmAtrDtAssinaturaContrato,
					"$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaInicialContrato,
					"$nmTabelaContrato." . vocontrato::$nmAtrDtVigenciaFinalContrato,		            
					"$nmTabelaContratoMAX." . vocontrato::$nmAtrDtVigenciaFinalContrato . " AS " 
						. filtroManterContratoEvento::$NmColDtVigenciaFimTermoMAximo,				
			);		
		
		//novas colunas a retornar
		//novos atributos sao colocados em novo array por conta da logica do if abaixo
		//tentar melhorar isso no futuro
		$arrayColunasRetornadasComplementar[] = filtroManterContratoEvento::$NmColQTDEventos;
		
		//novas colunas a retornar
		$arrayColunasRetornadasComum = array_merge($arrayColunasRetornadasComum, $arrayColunasRetornadasComplementar);			
		
		if($isAtualizarValorUnitario){
			//$filtro = new filtroManterContratoEvento();
			$voEventoATUAL = $filtro->voContratoEvento;
			$voEventoATUALOpcional = $filtro->voContratoEventoATUALOpcional;
			/*varDumpAdmin($voEventoATUAL->toString());
			varDumpAdmin($voEventoATUALOpcional->toString());*/

			$nmTabContratoEventoITEMVlUniAtualizado = $nmTabelaContratoEventoItem . "ATUALIZADO";
			$nmTabContratoEventoVlUniAtualizado = $nmTabelaContratoEvento . "ATUALIZADO";
						
			$queryVLUnitAtualizado .= "";
			$queryVLUnitAtualizado .= "\n LEFT JOIN $nmTabelaContratoEventoItem $nmTabContratoEventoITEMVlUniAtualizado ";
			$queryONJOINItemAtualizado .= "\n ON ";
			$queryONJOINItemAtualizado .= $voEventoATUALOpcional->getValoresWhereSQLChaveComOutraTabela(false, $nmTabContratoEventoITEMVlUniAtualizado);
			//varDumpAdmin($queryONJOINItemAtualizado);
			
			$queryONJOINItemAtualizado .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrCdItem . "=" . $nmTabContratoEventoITEMVlUniAtualizado . "." . voContratoEventoItem::$nmAtrCdItem;
			$queryONJOINItemAtualizado .= " AND " . $nmTabelaContratoEventoItem . "." . voContratoEventoItem::$nmAtrSqLote . "=" . $nmTabContratoEventoITEMVlUniAtualizado . "." . voContratoEventoItem::$nmAtrSqLote;
			
			$queryVLUnitAtualizado .= $queryONJOINItemAtualizado;
			
			$tuplaItemOriginal = "($nmTabelaContratoEventoItem." . vocontrato::$nmAtrCdEspecieContrato . ", $nmTabelaContratoEventoItem." . vocontrato::$nmAtrSqEspecieContrato . ")";
			$tuplaItemAtualizado = "($nmTabContratoEventoITEMVlUniAtualizado." . vocontrato::$nmAtrCdEspecieContrato . ", $nmTabContratoEventoITEMVlUniAtualizado." . vocontrato::$nmAtrSqEspecieContrato . ")";
			
			$validacao = "$tuplaItemOriginal <> $tuplaItemAtualizado";
			$qtdItem = "$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrQtd;
			$fator = "$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrFator;
			$vlUnitarioItem = "$nmTabContratoEventoITEMVlUniAtualizado." . voContratoEventoItem::$nmAtrVlUnitario;
			$vlUnitarioItem = getSQLCASEBooleano($validacao
					, "$nmTabContratoEventoITEMVlUniAtualizado." . voContratoEventoItem::$nmAtrVlUnitario
					, "$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrVlUnitario);
			
			$vlItem = getSQLCASEBooleano($validacao					
					, "($qtdItem*$vlUnitarioItem*$fator)"
					, "$nmTabelaContratoEventoItem.".voContratoEventoItem::$nmAtrVlItem);				
						
			$groupby = voContratoEventoItem::$nmAtrCdItem . ",$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote;
			
			$arrayColunasRetornadasComum = array (
					"$nmTabelaContratoEvento." . vocontrato::$nmAtrAnoContrato,
					"$nmTabelaContratoEvento." . vocontrato::$nmAtrCdContrato,
					"$nmTabelaContratoEvento." . vocontrato::$nmAtrTipoContrato,
					"$nmTabelaContratoEvento." . vocontrato::$nmAtrCdEspecieContrato,
					"$nmTabelaContratoEvento." . vocontrato::$nmAtrSqEspecieContrato,
					"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrTp,
					"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrSq,
					"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrDtReferencia,
					"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrVlGlobal,
					"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrVlMensal,
			
					"$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrCdItem,
					"$nmTabelaContratoEventoItem." . voContratoEventoItem::$nmAtrSqLote,
					$qtdItem,
					$fator,
					$vlUnitarioItem . " AS " . voContratoEventoItem::$nmAtrVlUnitario,
					$vlItem . " AS " . voContratoEventoItem::$nmAtrVlItem,
			);
				
			//acrescenta as colunas complementares, considerando a logica acima
			//$arrayColunasRetornadasComum = array_merge($arrayColunasRetornadasComum, $arrayColunasRetornadasComplementar);
			
			$nmTabelaItemNaoInclusoMaterTermoAtual = voContratoEventoItem::getNmTabela();// . "TERMO_ATUAL_EXCLUDENTE";
			$nmTabelaEventoItemNaoInclusoMaterTermoAtual = voContratoEvento::getNmTabela();// . "TERMO_ATUAL_EXCLUDENTE";
			$arrayColunasRetornadasExcludentes = array_values($arrayColunasRetornadasComum);
			$arrayColunasRetornadasExcludentes[12] = "0";
			$arrayColunasRetornadasExcludentes[13] = "0";
			$arrayColunasRetornadasExcludentes[14] = "0";
			$arrayColunasRetornadasExcludentes[15] = "0";
			
			//$arrayColunasRetornadasExcludentes = removeNomeTabelaAtributoArray($arrayColunasRetornadasExcludentes);			
			$atributosExcludentes = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasExcludentes, false );				
			//retorna os itens inclusos/acrescidos que nao estao no mater, mas estao no termo atual
			$queryUNIAOItensTermoAtual = "\n UNION ALL \n ";
			$queryUNIAOItensTermoAtual .= "(SELECT $atributosExcludentes FROM $nmTabelaContratoEventoItem $nmTabelaItemNaoInclusoMaterTermoAtual ";
			$queryUNIAOItensTermoAtual .= " INNER JOIN $nmTabelaContratoEvento $nmTabelaEventoItemNaoInclusoMaterTermoAtual ";
			$queryUNIAOItensTermoAtual .= "\n ON ";
			$queryUNIAOItensTermoAtual .= $nmTabelaItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrAnoContrato;
			$queryUNIAOItensTermoAtual .= " AND " . $nmTabelaItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrCdContrato;
			$queryUNIAOItensTermoAtual .= " AND " . $nmTabelaItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrTipoContrato;
			$queryUNIAOItensTermoAtual .= " AND " . $nmTabelaItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrCdEspecieContrato;
			$queryUNIAOItensTermoAtual .= " AND " . $nmTabelaItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . vocontrato::$nmAtrSqEspecieContrato;
			$queryUNIAOItensTermoAtual .= " AND " . $nmTabelaItemNaoInclusoMaterTermoAtual . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . voContratoEvento::$nmAtrSq;
			$queryUNIAOItensTermoAtual .= " AND " . $nmTabelaItemNaoInclusoMaterTermoAtual . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabelaEventoItemNaoInclusoMaterTermoAtual . "." . voContratoEvento::$nmAtrTp;			
			$queryUNIAOItensTermoAtual .= "\n WHERE ";
			$queryUNIAOItensTermoAtual .= $voEventoATUALOpcional->getValoresWhereSQLChaveComOutraTabela(false, $nmTabelaEventoItemNaoInclusoMaterTermoAtual);
			$tuplaExcludente = voContratoEventoItem::$nmAtrCdItem.",".voContratoEventoItem::$nmAtrSqLote;
						
			$queryUNIAOItensTermoAtual .= " AND ($tuplaExcludente) 
                    NOT IN (SELECT $tuplaExcludente FROM $nmTabelaContratoEventoItem WHERE "
                            //.$voEventoATUAL->getValoresWhereSQLChaveSemNomeTabela()
                            .$voEventoATUAL->getValoresWhereSQLChave(false, false, true)
			             .")";
			$queryUNIAOItensTermoAtual .= ")";				
		}		
		
		if (isAtributoValido($filtro->inTrazerSomenteAssinados)) {
			$sqlComDataAssinaturaNaoNula = " AND " . vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";
		}	
				
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		$queryFrom = " FROM $nmTabelaContratoEventoItem ";
				
		$queryFrom .= "\n INNER JOIN " . $nmTabelaContratoEvento;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrSq;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabelaContratoEventoItem . "." . voContratoEvento::$nmAtrTp;
		
		$nmatributosqtdcontratoevento = vocontrato::getAtributosChaveLogica($nmTabelaContratoEvento);
		$stringnmatributosqtdcontratoevento = getSQLStringFormatadaColecaoIN($nmatributosqtdcontratoevento);
		$stringnmatributosqtdcontratoevento .= "," . vocontrato::$nmAtrDtAssinaturaContrato;
		$selectQTDEventos = "SELECT $stringnmatributosqtdcontratoevento, COUNT(*) AS " . filtroManterContratoEvento::$NmColQTDEventos;
		$selectQTDEventos .= " FROM $nmTabelaContratoEvento";
		$selectQTDEventos .= "\n INNER JOIN " . $nmTabelaContrato;
		$selectQTDEventos .= "\n ON ";
		$selectQTDEventos .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato;
		$selectQTDEventos .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato;
		$selectQTDEventos .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato;
		$selectQTDEventos .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato;
		$selectQTDEventos .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato;
		$selectQTDEventos .= " WHERE $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";		
		$selectQTDEventos .= " GROUP BY $stringnmatributosqtdcontratoevento";
		
		$nmtabQTDEventos = filtroManterContratoEvento::$NM_TABELA_QTD_EVENTOS;
		$queryFromQTDEventos .= "\n LEFT JOIN ($selectQTDEventos) $nmtabQTDEventos ";
		$queryFromQTDEventos .= "\n ON ";
		$queryFromQTDEventos .= $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmtabQTDEventos . "." . vocontrato::$nmAtrAnoContrato;
		$queryFromQTDEventos .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato . "=" . $nmtabQTDEventos . "." . vocontrato::$nmAtrCdContrato;
		$queryFromQTDEventos .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmtabQTDEventos . "." . vocontrato::$nmAtrTipoContrato;
		$queryFromQTDEventos .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmtabQTDEventos . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFromQTDEventos .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmtabQTDEventos . "." . vocontrato::$nmAtrSqEspecieContrato;
		
		$queryFrom .= $queryFromQTDEventos;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
		
		$nmtabelacontratoinfo = voContratoInfo::getNmTabela();
		$queryFrom .= "\n LEFT JOIN " . $nmtabelacontratoinfo;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmtabelacontratoinfo . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmtabelacontratoinfo . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmtabelacontratoinfo . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND $nmtabelacontratoinfo." . voContratoInfo::$nmAtrInDesativado . "='N'";		
				
		$queryFrom .= dbContratoEventoItem::getQueryContratoTermoAtualArray(array($nmTabelaContratoEventoItem, $nmTabelaContratoMAX));		
		
		/*$queryFrom .= "\n ON $nmTabelaContratoMAX." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoMAX . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoMAX . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEventoItem . "." . vocontrato::$nmAtrTipoContrato;*/
		
		$queryFrom .= $queryVLUnitAtualizado;
		
		$queryFrom .= $sqlComDataAssinaturaNaoNula;
		
		//$queryFrom .= $queryUNIAOItensTermoAtual;
		//echooAdmin($queryUNIAOItensTermoAtual);
		
		//$filtro = new filtroManterContratoItem();		
		$filtro->groupby = $groupby;
		if($filtro->trazerSoEventos){
			$filtro->groupby = incluiNomeTabelaAtributoArray(voContratoEvento::getAtributosChavePrimaria(), voContratoEvento::getNmTabela());
		}
		
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta, $queryUNIAOItensTermoAtual);
	}
	
	function validarExclusao($vo) {
		return true;
	}
	
	/**
	 * 
	 * @param voContratoEvento $vo
	 * @return boolean
	 */
	function validarGenerico($vo) {
		//$vo = new voContratoEvento();
		$vocontrato = clone $vo->vocontrato;
		if(!isContratoValido($vocontrato)){
			throw new excecaoGenerica("Inclua o termo na funcao '".vocontrato::getTituloJSP()."'.");
			return false;
		}
		
		$dbcontrato = new dbcontrato();
		//$vocontrato = $dbcontrato->consultarPorChaveVO($vocontrato);		
		$colecaocontrato = $dbcontrato->consultarContratoPorChave($vocontrato,false);
		//varDumpAdmin($colecaocontrato);
		$registrocontrato = $colecaocontrato[0];
		$vocontrato = new vocontrato();
		$vocontrato->getDadosBanco($registrocontrato);
		
		$vocontratoinfo = new voContratoInfo();
		$vocontratoinfo->getDadosBanco($registrocontrato);		
		
		$tipo = $vo->tp;
		$inCaracteristicasTermo = $vocontrato->inCaracteristicas;
		$isMater = $tipo == dominioTipoContratoEvento::$CD_TIPO_MATER;
		if($isMater && isAtributoValido($vo->sq) && $vo->sq != 1){
		    throw new excecaoAtributoInvalido("O evento 'MATER' deve ser o primeiro registrado! Sequencial do evento é diferente de '001'.", null. $vo);
		    
		}
		$isReajuste = existeItemNoArrayOuString($tipo, array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()));
		
		//$isEventoValido = $isMater || dominioCaracteristicasContrato::existeItemArrayOuStrCampoSeparador($tipo,$inCaracteristicasTermo , true);
		$voeventoAValidarTp = clone $vo;
		//para pegar os dados das caracteristicas do termo
		$voeventoAValidarTp->vocontrato = $vocontrato;
		$isEventoValido = isTpContratoEventoValido($voeventoAValidarTp);
		if(!$isEventoValido){
			$tipo = dominioTipoContratoEvento::getDescricao($tipo);			
			$dsCaractTermo = dominioCaracteristicasContrato::getDescricaoColecaoChave($inCaracteristicasTermo, false, null, true);
			throw new excecaoGenerica("Tipo do evento '$tipo' não condiz com as características do termo na funcao '".vocontrato::getTituloJSP()."': '$dsCaractTermo'.");
		}
		
		$dtReferencia = $vo->dtReferencia;
		$permiteDtDistintaDaVigencia = in_array($tipo, array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()));
		if(!$permiteDtDistintaDaVigencia){
			//$vo = new voContratoEvento();
			//$vocontrato = new vocontrato();
			$dtiniciovigencia = $vocontrato->dtVigenciaInicialSQL;		
			
			$dtReferenciahtml = getData($dtReferencia);
			$dtiniciovigenciahtml = getData($dtiniciovigencia);
			
			if(isAtributoValido($dtReferencia) && $dtReferenciahtml != $dtiniciovigenciahtml){
				throw new excecaoAtributoInvalido("A data de referência '$dtReferenciahtml' deve coincidir com a data de início de vigência '$dtiniciovigenciahtml'.");
			}			
		}	
		
		//$vo = new voContratoEvento();
		if($isReajuste && !getAtributoComoBooleano($vo->inCCT, true) && !isAtributoValido($vo->vlIndice)){
			throw new excecaoAtributoInvalido("Para reajustamentos que não forem CCT, o índice aplicado deve ser informado!");
		}
		
		validarEventoContratoEscopo($vo, $vocontratoinfo, $inCaracteristicasTermo);
				
		return true;
	}
	
	/**
	 * aqui tem controle de transacao porque o metodo pode ser chamado de varias formas
	 * {@inheritDoc}
	 * @see dbprocesso::incluir()
	 */
	function incluir($vo, $pComControleTransacao = true) {
		// Start transaction
		if ($this->validarGenerico($vo )) {
			if($pComControleTransacao){
				$this->cDb->retiraAutoCommit ();
			}
			try {
				parent::incluir($vo );
				// End transaction
				if($pComControleTransacao){
					$this->cDb->commit ();
				}
			} catch ( Exception $e ) {
				if($pComControleTransacao){
					$this->cDb->rollback ();
				}
				throw new Exception ( $e->getMessage () );
			}
		}else{
			throw new excecaoGenerica("Inclusao não permitida.");
		}
	
		return $vo;
	}
	
	/**
	 * recebe o novo contrato evento e transfere as informacoes do contratobase antigo
	 * @param voContratoEvento $voevento
	 * @param voContratoEvento $vocontratoBase
	 */
	function alterarChaveTermoEvento($voevento, $vocontratoBase) {
		$voeventofinal = new voContratoEvento();
		$voeventofinal = clone $voevento;
		//renova o sq caso venha preenchida, posto que sera um novo evento
		$voeventofinal->sq = $this->getProximoSequencialChaveComposta(voContratoEvento::$nmAtrSq, $voeventofinal);
		$voeventofinal->vocontrato = clone $voevento->vocontrato;			
		
		/*varDumpAdmin($voeventofinal);
		varDumpAdmin($vocontratoBase);
		throw new excecaoAtributoObrigatorio("CAAAAAAAAAALMA veja se o contrato e eventos estao corretos");*/
		// Start transaction
		$this->cDb->retiraAutoCommit ();
		try {
			//verificar se eh necesario usar o controle transacao
			$this->incluir($voeventofinal, false);
			$filtro = new filtroManterContratoEventoItem(false);
			$filtro->isTrazerSomenteAssinados=null;
			$vocontratoeventoconsultar = new voContratoEvento();
			$vocontratoeventoconsultar->tp = $voevento->tp;
			//varDumpAdmin($vocontratoBase);
			$vocontratoeventoconsultar->vocontrato = $vocontratoBase; 
			$filtro->voContratoEvento = $vocontratoeventoconsultar;
			$dbitem = new dbContratoEventoItem();
			$dbitem->cDb = $this->cDb;
			$colecao = $dbitem->consultarTelaConsultaFiltro($filtro);
			if(isColecaoVazia($colecao)){
				throw new excecaoConsultaVazia("Não existem itens para o evento selecionado: " . $vocontratoeventoconsultar->getMensagemRetornoTelaSucesso());
			}
			
			/*varDumpAdmin($colecao);
			throw new excecaoConsultaVazia("CAAAAAAAALMA VEJA SE OS ITENS CLONADOS ESTAO CORRETOS");*/			
			foreach ($colecao as $registrobanco){
				$voitem = new voContratoEventoItem();
				$voitem->getDadosBanco($registrobanco);
				$voitem->vocontratoevento = $voeventofinal;
				$voitem->normalizarValoresHTML();
				$colecaoitemAincluir[] = $voitem; 
				//nao altera o termo evento nao numerado porque ele ja vai com o valor correto
				$dbitem->incluirUmItem($voitem, false, false, $this); 
			}
			
			/*varDumpAdmin($colecaoitemAincluir);
			throw new excecaoConsultaVazia("CAAAAAAAALMA VEJA SE OS ITENS CLONADOS ESTAO CORRETOS");*/
			
			//evento a excluir			
			$voeventoExclusao = clone $voevento;
			$voeventoExclusao->vocontrato = clone $vocontratoBase;				
			/*varDumpAdmin($voeventoExclusao);
			throw new excecaoAtributoObrigatorio("CAAAAAAAAAALMA veja se o evento a excluir esta correto");*/				
			//ultimo
			$this->excluir($voeventoExclusao, false);
			// End transaction
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw $e;
		}	
		
		return $voeventofinal;			
	}
	
	function alterar($vo, $pComControleTransacao = true, $isAlteracaoTelaEvento=true) {
		//em caso de alteracao, o vo da sessao eh obrigatorio
		if($isAlteracaoTelaEvento){
			if(!existeObjetoSessao(voContratoEvento::$ID_REQ_VOCONTRATOEVENTO_BASE)){
				throw new excecaoAtributoObrigatorio("O termo BASE indicado é obrigatório.");
			}
				
			$vosessao = getObjetoSessao(voContratoEvento::$ID_REQ_VOCONTRATOEVENTO_BASE);
			//$vo = new voContratoEvento();
			$vocontratoBase = $vosessao->vocontrato;
			$vocontratoAlteracao = $vo->vocontrato;
			$vocontratoAlteracao->normalizarValoresChave();
			//$vocontratoBase = new vocontrato();
			$isChaveTermoAlterada = !$vocontratoBase->isChavePrimariaIgual($vocontratoAlteracao);			
			if($isChaveTermoAlterada){
				$istermonaonumerado = isContratoEventoTermoNaoNumerado($vosessao);
				if(!$istermonaonumerado){
					throw new excecaoAtributoInvalido("Alteração da chave primária do evento apenas permitida para " . vocontrato::$DS_TERMO_NAO_NUMERADO . ".");
				}
				
				$msg .= "TERMO NUMERADO<br>";
				//$vocontratoBase = new vocontrato();
				$msg .= "Termo Anterior: " . $vocontratoBase->getMensagemRetornoTelaSucesso();
				$msg .= "<br>Termo Alterado: " . $vocontratoAlteracao->getMensagemRetornoTelaSucesso(); 
			}
		}
		
		// Start transaction
		if ($this->validarGenerico($vo )) {	
			if(!$isChaveTermoAlterada){
				parent::alterarComTransacao($vo, $pComControleTransacao);
			}else{
				//implementar a alteracao da chave
				$this->alterarChaveTermoEvento($vo, $vocontratoBase);
				//$vo = new voContratoEvento();
				$vo->acrescentarMsgComplementarRetornoTela($msg);
			}
		}else{
			throw new excecaoGenerica("Alteração não permitida.");
		}
	
		return $vo;
	}
	
	function excluir($vo, $pComControleTransacao = true) {
		// Start transaction
		$isExclusaoPermitida = $this->validarExclusao ( $vo );
		if ($isExclusaoPermitida) {
			if($pComControleTransacao){
				$this->cDb->retiraAutoCommit ();
			}
			try {
				//so se tiver historico, ativar linha abaixo
				$permiteExcluirPrincipal = true;//$this->permiteExclusaoPrincipal ( $vo );				
				if ($permiteExcluirPrincipal) {
					$this->excluirContratoEventosItens ( $vo );
				}
				
				parent::excluir ( $vo );
				
				// End transaction
				if($pComControleTransacao){
					$this->cDb->commit ();
				}
			} catch ( Exception $e ) {
				if($pComControleTransacao){
					$this->cDb->rollback ();
				}
				throw $e;
			}
		}else{
			throw new excecaoGenerica("Exclusao não permitida.");
		}
	
		return $vo;
	}
	
	function excluirContratoEventosItens($vocontratoevento, $ishistorico=false) {
		$query = "DELETE FROM " . voContratoEventoItem::getNmTabelaStatic($ishistorico);
		$query .= "\n WHERE " . $vocontratoevento->getValoresWhereSQLChaveSemNomeTabela($ishistorico);
		// echo $query;
		return $this->atualizarEntidade ( $query );
	}
	
	function getSQLValuesInsert($vo) {
		if ($vo->sq == null || $vo->sq == "") {
			
			$arrayColunasChaveSQ[vocontrato::$nmAtrAnoContrato] = $vo->vocontrato->anoContrato;
			$arrayColunasChaveSQ[vocontrato::$nmAtrCdContrato] = $vo->vocontrato->cdContrato;
			$arrayColunasChaveSQ[vocontrato::$nmAtrTipoContrato] = getVarComoString($vo->vocontrato->tipo);
			/*$arrayColunasChaveSQ[vocontrato::$nmAtrCdEspecieContrato] = getVarComoString($vo->vocontrato->cdEspecie);
			$arrayColunasChaveSQ[vocontrato::$nmAtrSqEspecieContrato] = $vo->vocontrato->sqEspecie;*/
				
			$vo->sq = $this->getProximoSequencialChaveComposta ( voContratoEvento::$nmAtrSq, $vo, $arrayColunasChaveSQ );
		}

		//$vo = new voContratoEvento();
		$retorno = "";
		$retorno .= $this->getVarComoNumero ( $vo->sq) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->tp) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontrato->anoContrato ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontrato->cdContrato ) . ",";
		$retorno .= $this->getVarComoString ( $vo->vocontrato->tipo ) . ",";
		$retorno .= $this->getVarComoString ( $vo->vocontrato->cdEspecie ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontrato->sqEspecie ) . ",";
		
		$retorno .= $this->getVarComoString($vo->inCaracteristicas) . ",";
		$retorno .= $this->getVarComoData($vo->dtReferencia) . ",";
		$retorno .= $this->getVarComoString($vo->inCCT) . ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlMensal). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlGlobal). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlIndice);

		$retorno .= $vo->getSQLValuesInsertEntidade ();
		//throw new excecaoAtributoInvalido($retorno);

		return $retorno;
	}
	
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		//$sqlConector = "";
		
		//$vo = new voContratoEvento();
		//varDumpAdmin($vo);		
		if (isDataValidaNaoVazia($vo->dtReferencia)) {
			$retorno .= $sqlConector . voContratoEvento::$nmAtrDtReferencia . " = " . $this->getVarComoData($vo->dtReferencia);
		}else{
			$retorno .= $sqlConector . voContratoEvento::$nmAtrDtReferencia . " = null";
		}
		$sqlConector = ",";
		
		if (isAtributoValido($vo->inCCT)) {
			$retorno .= $sqlConector . voContratoEvento::$nmAtrInCCT . " = " . $this->getVarComoString ($vo->inCCT);
		}else{
			$retorno .= $sqlConector . voContratoEvento::$nmAtrInCCT . " = null ";
		}
		$sqlConector = ",";
		
		if (isAtributoValido($vo->inCaracteristicas)) {
			$retorno .= $sqlConector . voContratoEvento::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ($vo->inCaracteristicas);
		}else{
			$retorno .= $sqlConector . voContratoEvento::$nmAtrInCaracteristicas . " = null ";
		}
		
		$sqlConector = ",";		

		if (isAtributoValido($vo->vlMensal, false, true)) {
			$retorno .= $sqlConector . voContratoEvento::$nmAtrVlMensal . " = " . $this->getVarComoDecimal($vo->vlMensal);
			$sqlConector = ",";
		}
		
		if (isAtributoValido($vo->vlGlobal, false, true)) {
			$retorno .= $sqlConector . voContratoEvento::$nmAtrVlGlobal . " = " . $this->getVarComoDecimal($vo->vlGlobal);
			$sqlConector = ",";
		}
		
		//throw new excecaoAtributoInvalido($this->getVarComoDecimal($vo->vlIndice));
		$retorno .= $sqlConector . voContratoEvento::$nmAtrVlIndice . " = " . $this->getVarComoDecimal($vo->vlIndice);
		$sqlConector = ",";		
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		return $retorno;
	}
}
?>