<?php
include_once (caminho_lib . "dbprocesso.obj.php");
include_once (caminho_util . "bibliotecaPlanilha.php");

class dbContratoEventoItem extends dbprocesso {
	static $FLAG_PRINTAR_SQL = false;

	function consultarPorChaveTela($vo, $isHistorico) {
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );

		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				$nmTabelaContratoEvento . ".*",
		);

		$queryFrom .= "\n INNER JOIN " . $nmTabelaContratoEvento;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabela . "." . voContratoEvento::$nmAtrTp;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabela . "." . voContratoEvento::$nmAtrSq;
		
		$queryFrom .= "\n LEFT JOIN " . $nmTabelaContrato;
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
		
		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryFrom, $isHistorico );
	}

	/**
	 * 
	 * @param filtroManterContratoEventoItem $filtro
	 * @return string
	 */
	function consultarTelaConsultaFiltro($filtro) {
		//static::$FLAG_PRINTAR_SQL = true;
		//varDumpAdmin("aqui");
		//mudando o vo para vocontrato porque esta passarah a ser a tabela base da consulta
		$vo = new voContratoEventoItem();
		$isHistorico = $filtro->isHistorico;
		$isConsultaPorChave = false;
		$nmTabela = $vo->getNmTabelaEntidade ($isHistorico);
		$nmTabelaContratoEvento = voContratoEvento::getNmTabelaStatic ( false );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaContratoInfo = voContratoInfo::getNmTabelaStatic ( false );
		
		$arrayColunasRetornadasComum = array (
				"$nmTabela.*",
				"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrDhUltAlteracao . " AS " . filtroManterContratoEventoItem::$nmColDhUltAlteracaoContratoEvento ,
				"$nmTabelaContratoEvento." . voContratoEvento::$nmAtrInCaracteristicas . " AS " . filtroManterContratoEventoItem::$nmColInCaracteristicasEvento ,
				"$nmTabelaContrato." . vocontrato::$nmAtrInCaracteristicas,
		        
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrInEscopo,
		        "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrIndiceReajuste,
		);
		
		$nmTabContratoEventoAtual = filtroManterContratoEventoItem::$nmTabContratoEventoAtual;
		$nmTabelaContratoAtual = filtroManterContratoEventoItem::$nmTabelaContratoAtual;
		$isConsultaContratoAtual = $filtro->isContratoEventoAtual;
		$isSomenteAssinados = $filtro->isTrazerSomenteAssinados;
		
		$filtro->nmTabelaContratoAuxiliarDtAssinatura = $nmTabelaContrato;
		
		if($isConsultaContratoAtual){			
			/*$arraycoalesce[] = "$nmTabContratoEventoAtual." . voContratoEvento::$nmAtrDtReferencia;
			$arraycoalesce[] = getDataHojeSQL();
			$atribDtReferencia = getSQLCOALESCE($arraycoalesce, voContratoEvento::$nmAtrDtReferencia);*/
			$atribDtReferencia = "$nmTabContratoEventoAtual." . voContratoEvento::$nmAtrDtReferencia;
				
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . vocontrato::$nmAtrAnoContrato;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . vocontrato::$nmAtrCdContrato;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . vocontrato::$nmAtrTipoContrato;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . vocontrato::$nmAtrCdEspecieContrato;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . vocontrato::$nmAtrSqEspecieContrato;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . voContratoEvento::$nmAtrTp;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . voContratoEvento::$nmAtrSq;
			$arrayColunasRetornadasComum[] = $atribDtReferencia;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . voContratoEvento::$nmAtrVlGlobal;
			$arrayColunasRetornadasComum[] = "$nmTabContratoEventoAtual." . voContratoEvento::$nmAtrVlMensal;
		}else{
			$arrayColunasRetornadasComum[] = "$nmTabelaContratoEvento.*";
		}
		
		$atributos = getSQLStringFormatadaColecaoIN ( $arrayColunasRetornadasComum, false );
		$querySelect .= "SELECT " . $atributos;
		$queryFrom = " FROM $nmTabela  ";
		$queryFrom .= "\n INNER JOIN $nmTabelaContratoEvento ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabela . "." . voContratoEvento::$nmAtrTp;
		$queryFrom .= " AND " . $nmTabelaContratoEvento . "." . voContratoEvento::$nmAtrSq . "=" . $nmTabela . "." . voContratoEvento::$nmAtrSq;

		$queryFrom .= "\n LEFT JOIN $nmTabelaContrato ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato;
		$queryFrom .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato;
		$queryFrom .= " AND $nmTabelaContrato." . vocontrato::$nmAtrInDesativado . "='N'";
		 
		$queryFrom .= "\n LEFT JOIN $nmTabelaContratoInfo ";
		$queryFrom .= "\n ON ";
		$queryFrom .= $nmTabelaContratoInfo . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrAnoContrato;
		$queryFrom .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrCdContrato;
		$queryFrom .= " AND " . $nmTabelaContratoInfo . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabela . "." . vocontrato::$nmAtrTipoContrato;
		$queryFrom .= " AND $nmTabelaContratoInfo." . voContratoInfo::$nmAtrInDesativado . "='N'";		
		
		if($isConsultaContratoAtual){
			$nmTabContratoEventoItem = voContratoEventoItem::getNmTabela();
			
			$queryExists .= "\n SELECT 'X' FROM  $nmTabContratoEventoItem ";
			$queryExists .= "\n WHERE ";
			$queryExists .= $nmTabContratoEventoItem . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato;
			$queryExists .= "\n AND $nmTabContratoEventoItem." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato;			
			$queryExists .= "\n AND $nmTabContratoEventoItem." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato;
			$queryExists .= "\n AND $nmTabContratoEventoItem." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato;
			$queryExists .= "\n AND $nmTabContratoEventoItem." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato;
			$queryExists = " AND EXISTS ($queryExists)";
			
			if($isSomenteAssinados){
				$sqlContratoValido = " AND $nmTabelaContrato.".vocontrato::$nmAtrDtAssinaturaContrato . " IS NOT NULL ";
			} 
			$sqlJoinTabelaContratoAtual = static::getQueryContratoTermoAtualArray(
					array($nmTabelaContrato
							, $nmTabelaContratoAtual
							, " INNER JOIN "
							, "$nmTabelaContrato.".vocontrato::$nmAtrInDesativado . "='N' $sqlContratoValido $queryExists "
							, false));
			
			$queryFrom .= $sqlJoinTabelaContratoAtual;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato;
												
			$sqlAtributoChaveEvento = voContratoEvento::$nmAtrSq;
			$arrayAtributosContratoEventoAtual = voContratoInfo::getAtributosChavePrimaria();			
			$sqlAtributosRetornoEventoAtual = getStringDoArrayComSeparador($arrayAtributosContratoEventoAtual,",");
			$sqlAtributosRetornoEventoAtual = str_replace($sqlAtributoChaveEvento, "MAX(".$sqlAtributoChaveEvento.") AS $sqlAtributoChaveEvento ", $sqlAtributosRetornoEventoAtual);
			
			$colecaoeventogroupby = voContratoInfo::getAtributosChavePrimaria();
			$colecaoeventogroupby = voContratoEvento::getAtributosComIdentificacaoTabela($colecaoeventogroupby, false);			
			$sqlAtributosRetornoEventoAtualGroupby = getStringDoArrayComSeparador($colecaoeventogroupby,",");
			
			$sqlJoinTabelaContratoAssinado = "INNER JOIN $nmTabelaContrato ";
			$sqlJoinTabelaContratoAssinado .= "\n ON ";
			$sqlJoinTabelaContratoAssinado .= $nmTabelaContrato . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrAnoContrato;
			$sqlJoinTabelaContratoAssinado .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdContrato;
			$sqlJoinTabelaContratoAssinado .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrTipoContrato;
			$sqlJoinTabelaContratoAssinado .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrCdEspecieContrato;
			$sqlJoinTabelaContratoAssinado .= " AND " . $nmTabelaContrato . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabelaContratoEvento . "." . vocontrato::$nmAtrSqEspecieContrato;				
			
			//PARA PEGAR O EVENTO ATUAL, CONSIDERA APENAS AQUELES QUE JA FORAM ASSINADOS e com termo evento com valor > 0
				
			//$sqlEventoComValor = " AND ".voContratoEvento::$nmAtrVlGlobal . " > 0 ";
			$queryEventoAtual .= " SELECT $nmTabelaContratoEvento.* FROM $nmTabelaContratoEvento WHERE
			($sqlAtributosRetornoEventoAtual, $sqlAtributoChaveEvento) IN (
				SELECT $sqlAtributosRetornoEventoAtualGroupby, MAX($sqlAtributoChaveEvento) AS  $sqlAtributoChaveEvento FROM "
					. " $nmTabelaContratoEvento $sqlJoinTabelaContratoAssinado 
					WHERE $nmTabelaContrato.".vocontrato::$nmAtrInDesativado."='N' 
					$sqlEventoComValor
					$sqlContratoValido 
					GROUP BY $sqlAtributosRetornoEventoAtualGroupby
			)";
						
			//o join abaixo retorna os dados do evento atual
			$queryFrom .= "\n INNER JOIN  ($queryEventoAtual) $nmTabContratoEventoAtual ";
			$queryFrom .= "\n ON ";
			$queryFrom .= $nmTabelaContratoAtual . "." . vocontrato::$nmAtrAnoContrato . "=" . $nmTabContratoEventoAtual . "." . vocontrato::$nmAtrAnoContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdContrato . "=" . $nmTabContratoEventoAtual . "." . vocontrato::$nmAtrCdContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrTipoContrato . "=" . $nmTabContratoEventoAtual . "." . vocontrato::$nmAtrTipoContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . $nmTabContratoEventoAtual . "." . vocontrato::$nmAtrCdEspecieContrato;
			$queryFrom .= " AND " . $nmTabelaContratoAtual . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . $nmTabContratoEventoAtual . "." . vocontrato::$nmAtrSqEspecieContrato;
			$queryFrom .= " AND " . $nmTabela . "." . voContratoEvento::$nmAtrTp . "=" . $nmTabContratoEventoAtual . "." . voContratoEvento::$nmAtrTp;
			$queryFrom .= " AND $nmTabelaContratoEvento."."$sqlAtributoChaveEvento=$nmTabContratoEventoAtual."."$sqlAtributoChaveEvento";
			
		}
		
		//$filtro = new filtroManterContratoItem();
		return $this->consultarFiltro ( $filtro, $querySelect, $queryFrom, $filtro->isValidarConsulta);
	}
	
	
	function validarInclusao($vo, $dbConexaoOpcional=null) {
		//$vo = new voContratoEventoItem();
		//$votermo = new vocontrato();
		//varDumpAdmin($vo);
		
		$voevento = clone $vo->vocontratoevento;
		$dbcontratoevento = new dbContratoEvento();
		if(isAtributoValido($dbConexaoOpcional)){
			$dbcontratoevento->cDb = $dbConexaoOpcional->cDb;
		}
		$voevento = $dbcontratoevento->consultarPorChaveVO($voevento);
				
		$votermo = clone $voevento->vocontrato;
		$cdEspecie = $votermo->cdEspecie;
		$isMater = $cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$isAcrescimo = $voevento->tp == dominioTipoContratoEvento::$CD_TIPO_ACRESCIMO;
		$isAlteraValorUnitario = in_array($voevento->tp, array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()));
				
		$incarac = $votermo->inCaracteristicas;
		if(!isAtributoValido($incarac)){
			$votermo = (new dbcontrato())->consultarPorChaveVO($votermo);
			$incarac = $votermo->inCaracteristicas;
		}
				
		$isProrrog = dominioCaracteristicasContrato::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO, $incarac, true);
		$isModVigencia = dominioCaracteristicasContrato::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContrato::$CD_TIPO_ALTERACAO_VIGENCIA, $incarac, true);
		$isAlteraVlUnitario = dominioCaracteristicasContrato::existePeloMenosUmaChaveColecaoNoArrayOuStrSeparador(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVLUnitario()), $incarac, true);
		//varDumpAdmin("prorrog $isProrrog");
		$isEventoNaoNumerado = isContratoEventoTermoNaoNumerado($voevento); 
		//se o proprio termo, cujo item se edita, for tambem prorrog, ele NAO deve ser excluido da consulta de ult prorrog
		//se for termo nao numerado, eh porque ainda sera autorizado, e portanto, deve se relacionar ao evento mais atual
		$pegaCaracteristicasTermoAtual = $isEventoNaoNumerado || ($isProrrog && $isAlteraVlUnitario && $isModVigencia);
		$excluirTermoAtualConsultaUltProrrog = !$isProrrog;
		//$dtReferenciaHTML = getData($voevento->dtReferencia);
		//ALTERACAO RECENTE, PARA TER COMO BASE O ADITIVO QUE FUNDAMENTA AS CARACTERISTICAS DO CONTRATO NA DATA DE ASSINATURA, E NAO NA DE EFEITOS
		//ISSO PORQUE O CADASTRO DO ITEM SERVE PARA DAR O VALOR ATUAL DO CONTRATO, e nao o valor na data dos efeitos
		$isContratoAssinado = isAtributoValido($votermo->dtAssinaturaSQL);
		//$votermo = new vocontrato();
		//$dtReferenciaHTML = getData($votermo->dtAssinaturaSQL);
		$dtReferenciaHTML = getData($votermo->dtVigenciaInicialSQL);
		//se $pegaCaracteristicasTermoAtual = true, deve pegar o termo atual ainda que nao esteja assinado, pois eh ele o responsavel pela vigencia do novo reajuste
		if($pegaCaracteristicasTermoAtual){
			$dtReferenciaHTML = null;
			//echoFlag("aqui");
		}

		$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($votermo);
		$vocontratoinfo = (new dbContratoInfo())->consultarPorChaveVO($vocontratoinfo);
		//$vocontratoinfo = new voContratoInfo();
		$isEscopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
		
		//varDumpAdmin($votermo);
		//varDumpAdmin($dtReferenciaHTML);
		//alteracao para trazer apenas os assinados feita em 27/03/2025 para o caso de andriele 19ºApostilamento-C-SAFI 005/21
		/*ANTES a consulta abaixo considerava todos os termos de prorrog, assinados ou n
		 $arrayUltProrrog = getNumMesesUltimaProrrogContratoEventoArray($votermo,
		 $dtReferenciaHTML,
		 $excluirTermoAtualConsultaUltProrrog,
		 false,
		 $vocontratoinfo);*/
		
		$arrayUltProrrog = getNumMesesUltimaProrrogContratoEventoArray($votermo, 
				$dtReferenciaHTML, 
				$excluirTermoAtualConsultaUltProrrog,
				false,
				$vocontratoinfo,
				false,
				true,
				true);
				
		
		/*function getNumMesesUltimaProrrogContratoEventoArray(
				$votermo
				, $dtVigenciaHTML=null
				, $excluirTermoDaConsulta=true
				, $levantarExcecao = false
				, $voContratoInfoPK = null
				, $inTrazerUltimoSeVigenciaEncerrada=false
				,$comMsgOrientacao=true
				, $inTrazerSomenteAssinados=false){*/
		
		
		//echooAdmin($dtReferenciaHTML);
		//varDumpAdmin($arrayUltProrrog);
		
		$fatorVigencia = $arrayUltProrrog[0]; 
		$voContratoTemp = $arrayUltProrrog[1];
				
		$isNaoValidaFator = dominioCaracteristicasContratoEvento::existeItemArrayOuStrCampoSeparador(dominioCaracteristicasContratoEvento::$CD_NAOVALIDA_FATOR, $voevento->inCaracteristicas, true);
		if(!$isNaoValidaFator){
		    $fator = intval($vo->fator);
			if($isEscopo){
			    if($fator != 1){
					//isto porque a prorrogacao do contrato por escopo nao cria um novo periodo, ela se junta ao periodo anterior, alterando o valor de referencia mensal
					$message = "Contrato 'por Escopo' exige fator '1' - fator informado é '$fator'.";
					throw new excecaoGenerica($message);				
				}				
			}else if(!($isMater && !$isContratoAssinado) && compararFloats($fatorVigencia,$vo->fator) != 0){
				//quando for mater e nao tiver assinado, nao valida
				$message = "Campo 'fator' informado NÃO está de acordo com o período de vigência do termo: fator '".$vo->fator."'|Fator.Vigência: '$fatorVigencia'";
				$message .= "<br> ATENÇÃO1: verifique também se o '".$voContratoTemp->getMensagemRetornoTelaSucesso()."' está cadastrado corretamente, principalmente seu campo 'características'.";
				$message .= "<br> ATENÇÃO2: verifique se a DATA DO EVENTO selecionado está correta, ou se é caso de selecionar a opção '".dominioCaracteristicasContratoEvento::$DS_NAOVALIDA_FATOR ."' na função '".voContratoEvento::getTituloJSP()."'.";
				throw new excecaoGenerica($message);	
			}
		}
					
		$voItem = clone $vo;
		//se altera o valor unitario, exige que o item ja exista, nao precisa analisar vlunitario, portanto
		
		if(!($isMater || $isAcrescimo)){
			$this->validarAlteracaoQtdValorItem($voItem);
		}else if($isAcrescimo){
			//so checa pelos itens do mater se for acrescimo
			$filtro = new filtroManterContratoEventoItem(false);
			$filtro->voContratoEvento = new voContratoEvento();
			$filtro->voContratoEvento->vocontrato = vocontrato::getVOContratoMater($votermo);
									 
			$colecao = $this->consultarTelaConsultaFiltro($filtro);
			
			if(isColecaoVazia($colecao)){
				throw new excecaoConsultaVazia("É necessário incluir os itens do contrato MATER previamente.");
			}				
		}				
	}
	
	/**
	 * ajusta os valores do evento, baseado no item incluso
	 * @param string $vo
	 */
	function alterarContratoEventoParaUmItem($vo, $isExclusao=false){
		$filtro = new filtroManterContratoEvento(false);
		$vocontratoevento = $vo->vocontratoevento;
		$filtro->voContratoEvento = clone $vocontratoevento;
		//echo "item $vo->cdItem ";
		if(!isAtributoValido($vo->cdItem)){
			throw new excecaoAtributoObrigatorio("Selecione o item a verificar.");
		}
		//$vo = new voContratoEventoItem();
		$filtro->sqLote = $vo->sqLote;
		$filtro->cdItem = $vo->cdItem;
		$filtro->vlUnitario = $vo->vlUnitario;
		$dbcontratoevento = new dbContratoEvento($this->cDb);
		
		$colecaocontratoevento = $dbcontratoevento->consultarTelaConsultaFiltro($filtro);
		if(!isColecaoVazia($colecaocontratoevento)){
			throw new excecaoAtributoInvalido("'".voContratoEvento::getTituloJSP()."' já possui o item informado. Certifique-se se tratar de outro evento.");
		}
				
		$this->alterarContratoEvento($vo, $isExclusao);
	}
	
	function alterarContratoEvento($voitem, $isExclusao=false, $pComControleTransacao=true){
		//$voitem = new voContratoEventoItem();
		$dbcontratoevento = new dbContratoEvento($this->cDb);
		$vocontratoevento = clone $voitem->vocontratoevento;
		$vocontratoevento = $dbcontratoevento->consultarPorChaveVO($vocontratoevento);
		
		$vlItemAModificar = getVarComoDecimal($voitem->vlItem);
		if($isExclusao){
			$vlItemAModificar = (-1)*$vlItemAModificar;
		}
		
		$vlMensal = $vlItemAModificar/getVarComoDecimal($voitem->fator);
					
		$vocontratoevento->vlGlobal += $vlItemAModificar;
		$vocontratoevento->vlMensal += $vlMensal;
					
		$vlValidar = getValorMoedaComoDecimal($vocontratoevento->vlGlobal);
		if($vlValidar < 0){
			//ajusta se for caso de arredondamento
			$vlValidarVerificar = round($vlValidar,2);
			if(floatval($vlValidarVerificar) == 0){
				$msgcomplementar = "Corrigindo arredondamento de " . getMoeda($vocontratoevento->vlGlobal, 4);
						
				$vocontratoevento->vlMensal = $vocontratoevento->vlGlobal = 0;
				//$voitem = new voContratoEventoItem();
				$vocontratoevento->acrescentarMsgComplementarRetornoTela($msgcomplementar);
				$voitem->acrescentarMsgComplementarRetornoTela($msgcomplementar);
			}else{
				throw new excecaoAtributoInvalido("Valor global não pode ser negativo.");
			}
		}
		
		//converte a dataSQL em data HTML para poder fazer a alteracao correta
		$vocontratoevento->dtReferencia = getData($vocontratoevento->dtReferencia);
		//throw new excecaoGenerica($vocontratoevento->dtReferencia);
		
		$dbcontratoevento->cDb = $this->cDb;
		$dbcontratoevento->alterar($vocontratoevento, $pComControleTransacao, false); 
	}

	function atualizaValorContratoEventoVariosItens($vocontratoeventohtml, $vlGlobalFinal, $vocontratoeventoitem=null){
		//$vocontratoeventoitem = new voContratoEventoItem();
		//$qtMeses = getNumMesesUltimaProrrogacaoHTML($vocontratoevento->vocontrato)[0];
		//$vocontratoevento = new voContratoEvento();
		//$vocontratoeventohtml = new voContratoEvento();
		$tpevento = $vocontratoeventohtml->tp;		
		$vocontrato = $vocontratoeventohtml->vocontrato;		
		//$dtReferencia = $vocontrato->dtVigenciaInicial;		
		$dtReferencia = $vocontratoeventohtml->dtReferencia;
		$inCaracTermo = $vocontrato->inCaracteristicas;
		
		$isConsultarContrato = !isAtributoValido($dtReferencia) || !isAtributoValido($inCaracTermo);
		
		if($isConsultarContrato){
			$vocontrato = (new dbcontrato())->consultarPorChaveVO($vocontrato);						
		}
		
		$dtReferencia = getData($vocontrato->dtVigenciaInicialSQL);		
		$inCaracTermo = $vocontrato->inCaracteristicas;		

		if(!isAtributoValido($dtReferencia)){		
			//throw new excecaoAtributoInvalido("Data de referencia nao pode ser nula.");
			$dtReferencia = getDataHoje();
		}
		 		
		$dbcontratoevento = new dbContratoEvento();
		$vocontratoevento = $dbcontratoevento->consultarPorChaveVO(clone $vocontratoeventohtml);		
		//throw new excecaoGenerica("fator " . $qtMeses);
		//$qtMeses = getQtdMesesEntreDatas($vocontrato->dtVigenciaInicial , $vocontrato->dtVigenciaFinal);
		//echoo("FATOR REFERENCIA = $qtMeses " . $vocontratoeventohtml->vocontrato->toString());
		$vlGlobalFinalTemp = $vlGlobalFinal + $vocontratoevento->vlGlobal;
		
		//para garantir a atualizacao com a data no formato correto
		$vocontratoevento->dtReferencia = getData($vocontratoevento->dtReferencia);		

		//se for mod vigencia, o prazo da prorrog sera o dele proprio
		if(!isAtributoValido($inCaracTermo)){
			throw new excecaoAtributoObrigatorio("Para incluir os itens, o atributo 'Características' do termo é obrigatório.");
		}
		
		$ismodvigencia = existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_ALTERACAO_VIGENCIA, $inCaracTermo);
		if($ismodvigencia){
			//$vocontrato = new vocontrato();
			if(!isAtributoValido($vocontrato->dtVigenciaInicial) || !isAtributoValido($vocontrato->dtVigenciaFinal)){
				throw new excecaoGenerica("O período de vigência do termo não pode ser nulo: " . $vocontrato->getMensagemRetornoTelaSucesso());
			}
			
			$qtMeses = getQtdMesesEntreDatasArray(array($vocontrato->dtVigenciaInicial, $vocontrato->dtVigenciaFinal));
			$vocontratomeses = $vocontrato;
		}else{						
			$levantarexcecao = false;
			//como os eventos sao cadastrados considerando sempre o valor atual do contrato, pegasse a ultima prorrogacao mais recente
			//ATENCAO VER O IMPACTO DA MUDANCA ABAIXO
			//DATA MUDANCA 30.01.2025 para pegar o valor de meses a ser considerado corretamente
			$arraydataUltProrrog = getNumMesesUltimaProrrogContratoEventoArray(
					$vocontrato
					, getDataHoje()
					//, $dtReferencia
					, true
					, $levantarexcecao
					, null
					, false
					,false);
			
			$qtMeses = $arraydataUltProrrog[0];
			$vocontratomeses = $arraydataUltProrrog[1];				
		}
		
		/*varDumpAdmin($vocontratomeses);
		varDumpAdmin($qtMeses);
		throw new excecaoSistemaEmManutencao();*/
		
		//$isQTDMesesInvalido = !isAtributoValido($qtMeses) || intval($qtMeses) == 0;	
		$isQTDMesesInvalido = !isQtdMesesTermoValido($qtMeses);				
		if($vocontratoeventoitem != null && $isQTDMesesInvalido){
			$qtMeses = $vocontratoeventoitem->fator;
		}
		
		$isQTDMesesInvalido = !isQtdMesesTermoValido($qtMeses);
		//varDumpAdmin($vocontratoeventoitem);
		if(!$isQTDMesesInvalido){		    
		    $log .= "Qtd. Meses '$qtMeses' determinada pelo fator do evento em questão.";
		}else{
		    //$vocontrato = new vocontrato();
		    $qtMeses = $vocontrato->numPrazo;
		    $log .= "Qtd. Meses '$qtMeses' determinada pelo termo consultado " . $vocontratomeses->getMensagemRetornoTelaSucesso();
		}
		
		$isQTDMesesInvalido = !isQtdMesesTermoValido($qtMeses);
		if($isQTDMesesInvalido){
		    $log .= "<br>Erro ao indicar valor Mensal! Período entre datas inválido.";
		    throw new excecaoAtributoInvalido($log);
		}
		
		$vocontratoevento->vlGlobal = $vlGlobalFinalTemp;		
		$vocontratoevento->vlMensal = $vlGlobalFinalTemp/$qtMeses;		
		//echoo("valor global $vlGlobalFinal");
			
		if($vlGlobalFinalTemp > 0){
			$dbcontratoevento->cDb = $this->cDb;
			//$dbcontratoevento->alterar($vocontratoevento);
			$dbcontratoevento->alterar($vocontratoevento, true, false);			 
		}else{
			throw new excecaoAtributoObrigatorio("Valor Global do termo/evento inválido.");
		}
		
		return $log;
	}
	
	/**
	 * para opcao para itens especificos selecionados na tela
	 * @param string $vo
	 * @param string $isExclusao
	 * @throws excecaoAtributoObrigatorio
	 * @throws excecaoMetodoNaoImplementado
	 * @throws excecaoGenerica
	 * @throws Exception
	 * @return string
	 */
	function incluirContratoEventoVariosItens($vo, $isExclusao=false){	
		$chavesItensImportados = getAtributoHTMLGETouPOST(voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO);
		//varDumpAdmin($chavesItensImportados);
		/*$voitemincluir = new voContratoEventoItem();
		$voitemincluir->getChavePrimariaVOExplodeParam($chave);
		varDumpAdmin($voitemincluir);*/
		
		//throw new excecaoGenerica($chavesItensImportados);
		
		//$vo = new voContratoEventoItem();
		$this->cDb->retiraAutoCommit ();
		
		$vocontratoevento = $vo->vocontratoevento;
		//$vocontratoevento = new voContratoEvento();		
		$isAlteracaoVlUnitario = in_array($vocontratoevento->tp, array_keys(dominioTipoContratoEvento::getColecaoAlteraVLUnitario()));
		$vlIndice = $vocontratoevento->vlIndice;
		$isReajusteComIndiceIndicado = $isAlteracaoVlUnitario && isAtributoValido($vlIndice);
		
		try {			
			if(!isAtributoValido($chavesItensImportados)){
				throw new excecaoAtributoObrigatorio("Itens não importados corretamente.");
			}
						
			$arrayTemp = getColecaoItensContratoDeUmaString($vocontratoevento, $chavesItensImportados);
			$arrayVOsItens = $arrayTemp[0];
			$vlGlobalFinal = $arrayTemp[1];
			
			//varDumpAdmin($arrayVOsItens);
			//throw new excecaoMetodoNaoImplementado("CONFIRME SE OS ITENS ESTAO CORRETOS");
			//$vocontratoevento = new voContratoEvento();
			$vlIndice = 1+$vlIndice;			
				
			foreach ($arrayVOsItens as $voitem){
				//$voitem = new voContratoEventoItem();
				//throw new excecaoGenerica("CONFIRME SE O EVENTO É O DESEJADO: " . $vocontratoevento->toString());
				
				if($isReajusteComIndiceIndicado){					
					throw new excecaoGenerica("CONFIRME SE O ÍNDICE É O DESEJADO: " . $vlIndice);
					$voitem->setVlItemAtualizado(null,null, $vlIndice);
					throw new excecaoMetodoNaoImplementado();
				}						
				
				$voitem->vocontratoevento = $vocontratoevento;
				$voitem->normalizarValoresHTML();
				$this->validarInclusao ( $voitem );
				
				//$voitem = new voContratoEventoItem();
				/*if($voitem->cdItem == 5571839){
				    varDumpAdmin($voitem->toString());  
				}*/
				//throw new excecaoGenerica("CONFIRME SE O ITEM É O DESEJADO: " . $voitem->toString());
				parent::incluir($voitem);				
			}
			
			//$vocontratoevento = new voContratoEvento();
			$log = $this->atualizaValorContratoEventoVariosItens($vocontratoevento, $vlGlobalFinal, $vo);
			
			$retorno = $voitem;
			if(isAtributoValido($log)){
				//$retorno = new voContratoEventoItem();
				$retorno->acrescentarMsgComplementarRetornoTela($log);
			}

			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
		return $retorno;
		
	}
	
	function alterar($vo) {
		$this->validarInclusao ( $vo );
		$this->cDb->retiraAutoCommit ();		
		try {
			$voItemBase = clone $vo;
			$voItemBase = $this->consultarPorChaveVO($voItemBase);
			$voItemBase->normalizarValoresHTML();

			throw new excecaoGenerica("CAAAAAAAAAAAAALMA:  " . $vlItemAlterar . " - ".  $vlItemBase);
			
			$this->alterarContratoEvento($voItemBase, TRUE);
			$this->alterarContratoEvento($vo); 
			$retorno = parent::alterar ( $vo );
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
		
		return $retorno;
	}
	
	function excluirVarios($voEntidade, $chaves, $isHistorico=false) {
		//throw new excecaoGenerica("CAAAAAAAAAAAAALMA:  " . $vlItemAlterar . " - ".  $vlItemBase);		
		//$voEntidade = new voContratoModificacao();
		$nmTabela = $voEntidade->getNmTabelaEntidade ( $isHistorico );	
		if(!isAtributoValido($chaves)){
			throw new excecaoAtributoInvalido("Coleção de registros inválida." . $this->getNomeVOEntidade());
		}
		//echo $chaves;
		$array = explode ( constantes::$CD_CAMPO_SEPARADOR_CHAVES, $chaves );
		$sqlConector = ",";
		foreach ($array as $item){
			$voTemp = clone $voEntidade;
			$voTemp->getChavePrimariaVOExplodeParam($item);
			//putObjetoSessao(voContratoEventoItem::get, $voTemp);
			$this->excluir($voTemp, false);  
		}
	}	
	
	function excluir($vo, $pComControleTransacao=true) {		
		$this->cDb->retiraAutoCommit ();
		$retorno = $vo;
		try {
			$voItemBase = clone $vo;
			$voItemBase = $this->consultarPorChaveVO($voItemBase);
			$voItemBase->normalizarValoresHTML();
			
			$this->alterarContratoEvento($voItemBase, TRUE, $pComControleTransacao); 
			parent::excluir($vo );
			
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
	
		return $retorno;
	}
		
	function incluir($vo) {		
		//$vo = new voContratoEventoItem();
		$vocontratoevento = $vo->vocontratoevento;
		
		$isReajuste = existeChaveNoArray($vocontratoevento->tp, dominioTipoContratoEvento::getColecaoAlteraVLUnitario());
		$strChavesItensImportados = getAtributoHTMLGETouPOST(voContratoEventoItem::$ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO);
		$temChavesItensImportados = isAtributoValido($strChavesItensImportados);		
		$temArquivoImportacao = isArquivoUpLoadSelecionado(voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM);		
		if($temArquivoImportacao){
			/*if($isReajuste){
				throw new excecaoGenerica("Operacao arriscada. Contate o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
			}*/
			isUpLoadValido(voContratoEventoItem::$ID_REQ_FILE_IMPORTACAO_ITEM);			
			return $this->incluirVariosItensExcel($vo);				
		}else if($temChavesItensImportados){
			/*if($isReajuste){
				throw new excecaoGenerica("Operacao arriscada. Contate o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
			}*/
				
			return $this->incluirContratoEventoVariosItens($vo);
		}else{
			return $this->incluirUmItem($vo);
		}		
	}
	
	/**
	 * Novos parametros acrescentados para o caso de numeracao de contrato evento nao numerado
	 * @param string $vo
	 * @param string $pComControleTransacao
	 * @param string $alterarContratoEvento
	 * @throws Exception
	 * @return string
	 */
	function incluirUmItem($vo, $pComControleTransacao = true, $alterarContratoEvento=true, $dbConexaoOpcional=null) { 
		//throw new excecaoAtributoInvalido(" eh eventoitem sim ou nao? resultado:" . $isItemConsumo);		
		//so chama o validarinclusao daqui se for o eventoitem
		$this->validarInclusao ( $vo,$dbConexaoOpcional );
		if($pComControleTransacao){
			$this->cDb->retiraAutoCommit ();
		}
		$retorno = $vo;
		try {
			//$vo = new voContratoEventoItem();
			if($alterarContratoEvento){
				$this->alterarContratoEventoParaUmItem($vo);
			}
			$retorno = parent::incluir ( $vo );
			
			if($pComControleTransacao){
				$this->cDb->commit ();
			}
		} catch ( Exception $e ) {
			if($pComControleTransacao){
				$this->cDb->rollback ();
			}
			throw $e;
		}
	
		return $retorno;
	}
	
	function incluirVariosItensExcel($vo) {
		//$vo = new voContratoEventoItem();
		$this->cDb->retiraAutoCommit ();
		$retorno = $vo;		
		$vocontratoevento = $vo->vocontratoevento;		
		try {
			$log = "";
			//$vocontratoevento = new voContratoEvento();			
			$vlGlobalFinal = importarItensContrato($vocontratoevento, $this, $log);
			//$vocontratoevento = new voContratoEvento();  
			$log = $this->atualizaValorContratoEventoVariosItens($vocontratoevento, $vlGlobalFinal,$vo);
			if(isAtributoValido($log)){
				//$retorno = new voContratoEventoItem();
				$retorno->acrescentarMsgComplementarRetornoTela($log);
			}				
			
			$this->cDb->commit ();
		} catch ( Exception $e ) {
			$this->cDb->rollback ();
			throw new Exception ( $e->getMessage () );
		}
				
		return $retorno;
	}	

	function getSQLValuesInsert($vo) {
		//$vo = new voContratoEventoItem();
		$retorno = "";
		$sqLote = $vo->sqLote;
		if (!isAtributoValido($sqLote)) {
			$sqLote = $this->getProximoSequencialChaveComposta ( voContratoEventoItem::$nmAtrSqLote, $vo );
		}		
		//echoo("LOTE $sqLote");
		$retorno .= $this->getVarComoNumero ($sqLote) . ",";
		
		$cditem = $vo->cdItem;
		$cditem = removerNaoNumericos($cditem);
		//$cditem = str_replace("-", "", $cditem);
		$retorno .= $this->getVarComoNumero ( $cditem) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontratoevento->sq) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontratoevento->tp ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontratoevento->vocontrato->anoContrato ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontratoevento->vocontrato->cdContrato ) . ",";
		$retorno .= $this->getVarComoString ( $vo->vocontratoevento->vocontrato->tipo ) . ",";
		$retorno .= $this->getVarComoString ( $vo->vocontratoevento->vocontrato->cdEspecie ) . ",";
		$retorno .= $this->getVarComoNumero ( $vo->vocontratoevento->vocontrato->sqEspecie ) . ",";
				
		$retorno .= $this->getVarComoDecimal ( $vo->qtd ) . ",";		
		$retorno .= $this->getVarComoDecimal ( $vo->vlUnitario). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->fator). ",";
		$retorno .= $this->getVarComoDecimal ( $vo->vlItem);
		
		$retorno .= $vo->getSQLValuesInsertEntidade ();

		return $retorno;
	}
	
	function getSQLValuesUpdate($vo) {
		$retorno = "";
		throw new excecaoGenerica("Evento nao permitido.");
		//$sqlConector = "";
		 
		//$vo = new voContratoItem();
		/*if ($vo->vlUnitario != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrVlUnitario . " = " . $this->getVarComoDecimal($vo->vlUnitario );
			$sqlConector = ",";
		}

		if ($vo->fator != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrFator . " = " . $this->getVarComoDecimal($vo->fator);
			$sqlConector = ",";
		}
		
		if ($vo->ds != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrDescricao . " = " . $this->getVarComoString($vo->ds);
			$sqlConector = ",";
		}

		if ($vo->qtd != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrQtd . " = " . $this->getVarComoDecimal($vo->qtd);
			$sqlConector = ",";
		}
		
		/*if ($vo->cdEfisco != null) {
			$retorno .= $sqlConector . voContratoItem::$nmAtrCdEfisco . " = " . $this->getVarComoNumero($vo->cdEfisco);
			$sqlConector = ",";
		}*/
		
		$retorno = $retorno . $vo->getSQLValuesEntidadeUpdate ();

		return $retorno;
	}
	
	function incluirItemContratoImport($vocontratoevento, $linha, $numLinhaPlanilha=null) {
		$vocontratoitem = new voContratoEventoItem();	
		$atributosInsert = $vocontratoitem->getTodosAtributos ();
		$arrayAtribRemover = array (
				vocontrato::$nmAtrDhInclusao,
				vocontrato::$nmAtrDhUltAlteracao
		);
	
		$atributosInsert = removeColecaoAtributos ( $atributosInsert, $arrayAtribRemover );
		$atributosInsert = getColecaoEntreSeparador ( $atributosInsert, "," );
	
		try {
			$vocontratoitem = $this->getVOImportacaoPlanilha($linha, getIdUsuarioLogado());
			$vocontratoitem->vocontratoevento = $vocontratoevento;

			$this->validarInclusao($vocontratoitem);	
	
			$query = " INSERT INTO " . $vocontratoitem->getNmTabela () . " \n";
			$query .= " (";
			$query .= $atributosInsert;
			$query .= ") ";
	
			$query .= " \nVALUES(";
			$query .= $this->getSQLValuesInsert ($vocontratoitem );
			$query .= ")";
	
			//echoo("query inclusao contrato: $query");
	
			// tenta incluir
			$retorno = $this->cDb->atualizarImportacao ( $query );
				
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO){
				echoo("Registro incluido com sucesso: " . $vocontratoitem->toString());
			}
		} catch ( excecaoFimImportacaoContrato $exFim ) {
			echo "<BR> FIM DA IMPORTACAO. <BR>";
			throw $exFim;
		} catch ( Exception $e ) {				
			if(dbcontrato::$FLAG_PRINTAR_LOG_IMPORTACAO_ERRO){
				echo "<BR> ERRO INCLUSAO. LINHA $numLinhaPlanilha <BR>";
				$msgErro = "REGISTRO:: " . $vocontratoitem->toString();	
				$msgErro .= "<BR>" . $e->getMessage ();
				echo "<BR>" . $msgErro . "<BR>";
			}
			throw $e;
		}
	
		return $vocontratoitem;
	}
	
	function getVOImportacaoPlanilha($linha, $cdusuimportacao = null) {
		if(!isAtributoValido($cdusuimportacao)){
			$cdusuimportacao = 	constantes::$CD_USUARIO_BATCH;		
		}
		
		$sqLote = $linha ["A"];
		$cdefisco = $linha ["B"];
		$qtd = $linha ["C"];
		$vlUnitario = $linha ["D"];
		$fator = $linha ["E"];
		$vlItem = $linha ["F"];
	
		$retorno = new voContratoEventoItem();
		$retorno->sqLote = removerNaoNumericos($sqLote);
		$retorno->cdItem = removerNaoNumericos($cdefisco);
		$retorno->qtd = converterExcelParaDecimal($qtd);
		$retorno->vlUnitario = converterExcelParaDecimal ($vlUnitario);
		$retorno->fator = converterExcelParaDecimal($fator);
		$retorno->vlItem = converterExcelParaDecimal($vlItem);
		
		$retorno->cdUsuarioUltAlteracao = $cdusuimportacao;
		
		return $retorno;
	}
					
	/**
	 * esse metodo ja faz o join total com a tabela solicitada, nao havendo necessidade de incluir o JOIN e 'ON'
	 * o atributo '$mantendoFiltroGeral' eh importante para, se desejado, manter o filtro geral dentro da consulta do contrato maximo
	 * ACASO NAO SE DESEJE QQ FILTRO, setar ele pra false
	 * @param string $nmTabelaPrincipal
	 * @param string $nmTabContratoATUAL
	 * @param string $joinTabs
	 * @param string $queryAdicionalWhereInterno
	 * @param string $mantendoFiltroGeral
	 * @param string $comVigenciaValida
	 * @return string
	 */
	static function getQueryContratoTermoAtualArray($parray){
		return dbContratoInfo::getQueryContratoTermoAtualArray($parray);
	}
	
	/**
	 * valida as alteracoes nos itens
	 * @param string $vocontratoeventoitem
	 * @throws excecaoGenerica
	 */
	function validarAlteracaoQtdValorItem($vocontratoeventoitem){
		//$vocontratoeventoitem = new voContratoEventoItem();
		$qtd = $vocontratoeventoitem->qtd;
		$valor = $vocontratoeventoitem->vlUnitario;
		
		$vocontratoevento = $vocontratoeventoitem->vocontratoevento;
		$vocontrato = $vocontratoevento->vocontrato;
		$tipoEvento = $vocontratoevento->tp;
		$isvalidar = in_array($tipoEvento,dominioTipoContratoEvento::getColecaoAlteraValores());
		$isAcrescimo = $tipoEvento == dominioTipoContratoEvento::$CD_TIPO_ACRESCIMO;
		$isAlteracaoQtd = existeChaveNoArray($tipoEvento,dominioTipoContratoEvento::getColecaoAcrescimoSupressao());
		
		if($isvalidar){
			//o valor a incluir no item sera SEMPRE em relacao ao valor atual
			$colecao = getContratoEventoItemTermoAnterior($vocontratoeventoitem, true, true);
			
			if(!$isAcrescimo && isColecaoVazia($colecao)){
				throw new excecaoGenerica("Item inexistente no termo anterior.");
			}			
			$registro = $colecao[0];
			
			$voitemAChecar = voContratoEventoItem::getVODeRegistroBanco($registro);
			$qtdChecar = $voitemAChecar->qtd;
			$valorChecar = $voitemAChecar->vlUnitario;
			$dstpEvento = dominioTipoContratoEvento::getDescricao($tipoEvento);
			if($isAlteracaoQtd){
				if($qtdChecar == $qtd){
					throw new excecaoGenerica("O evento '$dstpEvento' exige alteração de quantitativo.");
				}
				if($valorChecar <> $valor){
					throw new excecaoGenerica("O evento '$dstpEvento' não permite alteração de valor unitário em relação ao evento atual.");
				}				
			}else{
				//entao eh alteracao de valor unitario
				if($qtdChecar <> $qtd){
					throw new excecaoGenerica("O evento '$dstpEvento' não permite alteração de quantitativo em relação ao evento atual.");
				}
				if($valorChecar == $valor){
					throw new excecaoGenerica("O evento '$dstpEvento' exige alteração de valor unitário.");					
				}				
			}
		}		 
	}
	
}
?>