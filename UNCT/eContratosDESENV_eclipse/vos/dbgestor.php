<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once (caminho_vos. "vogestor.php");
include_once (caminho_vos. "vousuario.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

// .................................................................................................................
// Classe select
// cria um combo select html

  Class dbgestor extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = false;
    
  	function consultarPorChaveTela($vo, $isHistorico) {
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		$nmTabelaOrgaoPAI = $nmTabela . "_PAI";
  		  	
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				"$nmTabelaOrgaoPAI." . vogestor::$nmAtrCd . " AS " . filtroManterGestor::$NmColCdOrgaoPai,
  				"$nmTabelaOrgaoPAI." . vogestor::$nmAtrSigla . " AS " . filtroManterGestor::$NmColDescricaoOrgaoPai,
  		);  	  	
  	
  		$queryJoin .= "\n LEFT JOIN $nmTabela $nmTabelaOrgaoPAI";
  		$queryJoin .= "\n ON $nmTabelaOrgaoPAI." . vogestor::$nmAtrCd . "=" . $nmTabela . "." . vogestor::$nmAtrCdPai;
  	  	
  		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
  	}
  	
	/**
	 * parametros IGNORAR sao para adequar a escritura do metodo na classe pai
	 * @see dbprocesso::consultarTelaConsulta()
	 */
	function consultarTelaConsulta($filtro, $ignorar1=null, $ignorar2=null){
	    //static::$FLAG_PRINTAR_SQL = true;
		$vo = new vogestor();
		$isHistorico = $filtro->isHistorico;
		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
		$nmTabelaOrgaoPAI = filtroManterGestor::$NM_TABELA_ORGAOPAI;
		$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
		$nmTabelaARP = voARP::getNmTabela();
		$nmTabelaWPUsers = vousuario::getNmTabelaStatic ( false);
		
		$isJoinComARP = $filtro->inIsOrgaoARP;
		
		$colunaUsuHistorico = "";	
	
		$arrayColunasRetornadas = array (
				$nmTabela . ".*",
				"$nmTabelaOrgaoPAI." . vogestor::$nmAtrCd . " AS " . filtroManterGestor::$NmColCdOrgaoPai,
				"$nmTabelaOrgaoPAI." . vogestor::$nmAtrSigla . " AS " . filtroManterGestor::$NmColDescricaoOrgaoPai,				
				static::$nmTabelaUsuarioInclusao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioInclusao,
				$colunaUsuHistorico,
		);
		
		$queryJoin .= "\n LEFT JOIN $nmTabelaContratoInfo";
		$queryJoin .= "\n ON ";
		$queryJoin .= "$nmTabela." . vogestor::$nmAtrCd . "=$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdOrgaoInterveniente;
		
		$queryJoin .= "\n LEFT JOIN $nmTabela $nmTabelaOrgaoPAI";
		$queryJoin .= "\n ON $nmTabelaOrgaoPAI." . vogestor::$nmAtrCd . "=" . $nmTabela . "." . vogestor::$nmAtrCdPai;		
		
		if($isJoinComARP){
			$queryJoin .= "\n LEFT JOIN $nmTabelaARP";
			$queryJoin .= "\n ON ";
			$queryJoin .= "$nmTabela." . vogestor::$nmAtrCd . "=$nmTabelaARP." . voARP::$nmAtrCdOrgaoGestor;
			$queryJoin .= "$nmTabelaARP." . voARP::$nmAtrInDesativado . "='N'";
		}
		
		//$filtro = new filtroManterGestor();
		$arrayGroupby [] = "$nmTabela." . vogestor::$nmAtrCd;
		if ($isHistorico) {
			$colunaUsuHistorico = static::$nmTabelaUsuarioOperacao . "." . vousuario::$nmAtrName . "  AS " . voDemanda::$nmAtrNmUsuarioOperacao;
			$arrayGroupby [] = voentidade::$nmAtrSqHist;
			$arrayGroupby [] = $colunaUsuHistorico;
		}
		
		$filtro->groupby = $arrayGroupby;
	
		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
	}
    
	function consultarSelect(){        
        $vo = new vogestor();            
        $nmTabela = $vo->getNmTabelaEntidade(false);        
		$query = "SELECT * FROM ".$nmTabela;        
        		
		//echo $query;
        return $this->consultarEntidade($query, false);
	}    

    function incluirSQL($voGestor){
        $arrayAtribRemover = array(
            vogestor::$nmAtrDhInclusao,
            vogestor::$nmAtrDhUltAlteracao
            );
        
        if($voGestor->cd == null || $voGestor->cd == ""){
        	$voGestor->cd = $this->getProximoSequencial(vogestor::$nmAtrCd, $voGestor);        
        }
        
        //$voGestor->cd = $this->getProximoSequencial(vogestor::$nmAtrCd, $voGestor);        
        
        return $this->incluirQuery($voGestor, $arrayAtribRemover);
    }    

    static function levantarSuspensao(){
    	if(!isUsuarioAdmin()){
    		throw new excecaoGenerica("Gestão sobre os órgãos está suspensa. Contate o " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
    	}
    }
    
    function existeSetor($ds){
    	$filtro = new filtroManterGestor(false);
    	$filtro->descricao = $ds;
    	$recordset = $this->consultarComPaginacao(new vogestor(), $filtro);
    	$temRegistro = !isColecaoVazia($recordset);
    	$retorno[] = $temRegistro;
    	if($temRegistro){
    		$retorno[] = $recordset[vogestor::$nmAtrDescricao];
    	}    	
    	return $retorno;
    }
    
    function validarOLD_PRAEXCLUIR($vo){
        $levantarExcecao=true;
        $msgcompl = ", ou solicite a inclusão à chefia";
        if(existePeloMenosUmaCaracteristicaUsuario(dominioUsuarioCaracteristicas::getColecaoPermiteCriarOrgaoDemandante())){
            $levantarExcecao=false;
            $msgcompl = "";
        }
        
        //varDumpAdmin($vo);
        
        if(isAtributoValido($vo->cd) && intval($vo->cdPai) == intval($vo->cd)){
            throw new excecaoAtributoInvalido("Órgão superior inválido.");
        }
        
        $ds = $vo->descricao;
        $delimiter = "-";
        $arraySetores = explode($delimiter, $ds);
        $tam = $ultimoRegistro = sizeof($arraySetores);
        $i=1;
        //o formato vai ficar SECRETARIA/SUPERINTENDENCIA/DIRETORIA/GERENCIA/UNIDADE/descricao...
        /*$tamMinimo = 3;//secretaria/super/diretoria e descricao (opcional)...
         if($tam < $tamMinimo && $levantarExcecao){
         throw new excecaoAtributoInvalido("Formato inválido. Indique, no mínimo, e no formato a seguir, a secretaria-superintendencia-diretoria$msgcompl.");
         }*/
        foreach ($arraySetores as $setor){
            $setor = trim($setor);
            if(strlen($setor)>7 && $ultimoRegistro != $i){
                //se NAO for ultimo registro, deve ser uma sigla, nao tendo mais que 7 caracteres
                throw new excecaoAtributoInvalido("Formato inválido. Informe primeiro a sigla, para depois, se desejar, descrever o setor.");
            }
            
            $arrayExisteSetor = $this->existeSetor($setor);
            $existeSetor = $arrayExisteSetor[0];
            //if($existeSetor && strtoupper($arrayExisteSetor[1]) == strtoupper($ds)){
            if($existeSetor && $levantarExcecao){
                throw new excecaoAtributoInvalido("Setor '$setor' existente. Verifique o motivo de não utilizá-lo: '$ds'. Na dúvida, consulta a gestão.");
            }
            
            $i++;
        }
        
        //$vo = new vogestor();
        
        $incaractbase = getAtributoTelaACompararBanco(vogestor::$nmAtrInCaracteristicas);
        $incaracnovo = $vo->inCaracteristicas;
        $isAlteracaoCarac = $incaractbase != $incaracnovo;
        
        /*$islicitanteBase =  isAtributoValido($incaractbase) && existeItemNoArrayOuString(dominioCaracteristicasGestor::$CD_ORGAO_LICITANTE, $incaractbase);
         $cdOrgao = $vo->cd;
         $islicitante = isOrgaoLicitante($cdOrgao, false);
         $isAlteracaoParaLicitante = !$islicitanteBase && $islicitante;*/
        if($isAlteracaoCarac && !isUsuarioChefia()){
            throw new excecaoGenerica("Usuário não tem permissão para determinar órgão licitante. Verifique com a gestão.");
        }
        
        //static::levantarSuspensao();
    }
    
    /**
     * 
     * @param vogestor $vo
     */
    function validar($vo){
    	if(isAtributoValido($vo->cd) && intval($vo->cdPai) == intval($vo->cd)){
    		throw new excecaoAtributoInvalido("Órgão superior inválido.");
    	}
    }
    
    function excluir($vo){
    	$islicitante = isOrgaoLicitante($vo->cd, false, $vo);
    	if(!isUsuarioAdmin() && $islicitante){
    		throw new excecaoGenerica("Exclusão de Órgão Licitante não permitida!");
    	}
    	parent::excluir($vo);
    	return $vo;
    }
    
    function incluir($vo){
    	
    	if($vo->descricao == dominioSetor::$DS_SETOR_SEFAZ){
    		throw new excecaoGenerica("Inclusão de Órgão SEFAZ não permitida!");
    	}
    	 
    	//$vo = new vogestor();    	 
    	$this->validar($vo);
    	parent::incluir($vo);    	
    	return $vo;
    }
    
    function alterar($vo){
    	$this->validar($vo);    	
    	parent::alterar($vo);    	 
    	return $vo;
    }
    
    /**
     * 
     * @param vogestor $voGestor
     * @return string
     */
    function getSQLValuesInsert($voGestor){
		$retorno = "";
        $retorno.= $this-> getVarComoNumero($voGestor->cd) . ",";
        $retorno.= $this-> getVarComoString($voGestor->numdoc) . ",";
        $retorno.= $this-> getVarComoNumero($voGestor->cdPai) . ",";
        $retorno.= $this-> getVarComoString(strtoupper($voGestor->sigla)) . ",";
        $retorno.= $this-> getVarComoString($voGestor->descricao) . ",";
        $retorno.= $this-> getVarComoString($voGestor->inCaracteristicas) . ",";
        $retorno.= $this-> getVarComoString($voGestor->telefone). ",";
        $retorno.= $this-> getVarComoString($voGestor->email);
        
        $retorno.= $voGestor->getSQLValuesInsertEntidade();
		        
		return $retorno;                
    }
        
    /**
     * 
     * @param vogestor $vo
     * @return string
     */
    function getSQLValuesUpdate($vo){        
        $retorno = "";
        $sqlConector = "";
                
        if($vo->descricao != null){
            $retorno.= $sqlConector . vogestor::$nmAtrDescricao . " = " . $this->getVarComoString($vo->descricao);
            $sqlConector = ",";
        }
        
        if ($vo->inCaracteristicas != null) {
        	$retorno .= $sqlConector . vogestor::$nmAtrInCaracteristicas . " = " . $this->getVarComoString ($vo->inCaracteristicas);
        }else{
        	$retorno .= $sqlConector . vogestor::$nmAtrInCaracteristicas . " = null ";
        }
        
        if ($vo->telefone != null) {
        	$retorno .= $sqlConector . vogestor::$nmAtrTelefone . " = " . $this->getVarComoString ($vo->telefone);
        }else{
        	$retorno .= $sqlConector . vogestor::$nmAtrTelefone . " = null ";
        }
        
        if ($vo->cdPai != null) {
        	$retorno .= $sqlConector . vogestor::$nmAtrCdPai . " = " . $this->getVarComoNumero($vo->cdPai);
        }else{
        	$retorno .= $sqlConector . vogestor::$nmAtrCdPai . " = null ";
        }
        
        if ($vo->sigla != null) {
        	$retorno .= $sqlConector . vogestor::$nmAtrSigla . " = " . $this->getVarComoString($vo->sigla);
        }else{
        	$retorno .= $sqlConector . vogestor::$nmAtrSigla . " = null ";
        }
        
        $retorno .= $sqlConector . vogestor::$nmAtrNumDoc . " = " . $this->getVarComoString($vo->numdoc);
        $retorno .= $sqlConector . vogestor::$nmAtrEmail . " = " . $this->getVarComoString($vo->email);
        
        $sqlConector = ",";
        
        $retorno = $retorno . $sqlConector . $vo->getSQLValuesUpdate();		        
		return $retorno;                
    }
    
    /**
     *FUNCOES DE IMPORTACAO EXCLUSIVA
     */
    
	function importar(){        
        $query = "SELECT ct_gestor from contrato where ct_gestor is not null GROUP BY ct_gestor ";
        $retorno = $this->consultarEntidade($query, false);        
            if($retorno != null){
                $tamanho = count($retorno);
                //echo "<br> qtd registros: " . $tamanho;
                               
                for ($i=0; $i<=$tamanho; $i++) {
                    $vo = new vogestor();
                    
                    $vo->descricao = $retorno[$i]["ct_gestor"];
                    //$vo->cd = $i."";
                    
                    //echo $vo->toString() . "<br>";
                    echo $this->incluir($vo) . "<br>";
                    
                }

            } 
        /*$vo = new vogestor();
        $vo->descricao = "TESTE";
                    
        //echo $vo->toString() . "<br>";
        echo $this->incluir($vo) . "<br>";*/
	}	
}

Class dborgao extends dbgestor{
}

?>