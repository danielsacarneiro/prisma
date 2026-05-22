<?php
include_once(caminho_lib. "dbprocesso.obj.php");
include_once 'voDocumentoPL.php';

  class dbDocumentoPL extends dbprocesso{
  	
  	static $FLAG_PRINTAR_SQL = false;
              	 
  	function consultarTelaConsulta($arrayParamConsulta, $ignorar1=null, $ignorar2=null){
  		//static::$FLAG_PRINTAR_SQL = true;
  		$filtro = $arrayParamConsulta[0];
  		$voentidade = $filtro->voPrincipal;
  		if($voentidade  == null){
  			$voentidade = new voDocumento();
  		}
  		
  		$isHistorico = ("S" == $filtro->cdHistorico);
  		$nmTabela = $voentidade->getNmTabelaEntidade($isHistorico);
  		$nmTabelaDemandaContrato = voDemandaContrato::getNmTabelaStatic(false);
  		$nmTabelaDemanda = voDemanda::getNmTabelaStatic(false);
  		$nmTabelaDemandaDoc = voDemandaTramDoc::getNmTabelaStatic(false);
  			
  		$arrayColunasRetornadas = array("$nmTabela.*");
  		//$atributosConsulta = "$nmTabela.*";
  		//$querySelect = "SELECT ". $atributosConsulta;
  		//$queryFrom .= "\n FROM ". $nmTabela;
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaDoc;
  		$queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDoc . "= $nmTabela." . voDocumento::$nmAtrAno;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrTpDoc . "= $nmTabela." . voDocumento::$nmAtrTp;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdSetorDoc . "= $nmTabela." . voDocumento::$nmAtrCdSetor;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrSqDoc . "= $nmTabela." . voDocumento::$nmAtrSq;
  		
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemanda;
  		$queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemanda." . voDemanda::$nmAtrAno;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemanda." . voDemanda::$nmAtrCd;
  		
  		$queryFrom .= "\n LEFT JOIN ". $nmTabelaDemandaContrato;
  		$queryFrom .= "\n ON $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrAnoDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrAnoDemanda;
  		$queryFrom .= "\n AND $nmTabelaDemandaDoc.". voDemandaTramDoc::$nmAtrCdDemanda . "= $nmTabelaDemandaContrato." . voDemandaContrato::$nmAtrCdDemanda;
  		
  		$groupby = array("$nmTabela." . voDocumento::$nmAtrAno,
  				"$nmTabela." . voDocumento::$nmAtrTp,
  				"$nmTabela." . voDocumento::$nmAtrCdSetor,
  				"$nmTabela." . voDocumento::$nmAtrSq,
  		);
  		
  		$filtro->groupby = $groupby;
  		
  		//echo $queryFrom;
  		
  		//return $this->consultarComPaginacaoQuery($voentidade, $filtro, $querySelect, $queryFrom);  
  		return parent::consultarMontandoQueryTelaConsulta ( $voentidade, $filtro, $arrayColunasRetornadas, $queryFrom );
  	}
  	
  	static function getSQLJoinTabDocumentoPL($mTabelaPL, $nmTabFim) {  	    
  	    $nmTabelaDocPL = voDocumentoPL::getNmTabelaStatic ( false );
  	    $nmtabDoc = voDocumento::getNmTabela();
  	    $queryFrom .= " LEFT JOIN (";
  	    $queryFrom .= "SELECT $nmtabDoc.*, ";
  	    
  	    $queryFrom .= "$nmTabelaDocPL." . voProcLicitatorio::$nmAtrAno. ",";
  	    $queryFrom .= "$nmTabelaDocPL." . voProcLicitatorio::$nmAtrCd . ",";
  	    $queryFrom .= "$nmTabelaDocPL." . voProcLicitatorio::$nmAtrCdModalidade . ",";
  	    $queryFrom .= "$nmTabelaDocPL." . voProcLicitatorio::$nmAtrCdCPL ;  	    
  	    $queryFrom .= " FROM $nmtabDoc ";
  	    $queryFrom .= "\n LEFT JOIN " . $nmTabelaDocPL;
  	    $queryFrom .= "\n ON ";  	    
  	    $queryFrom .= $nmtabDoc . "." . voDocumento::$nmAtrAno . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrAno;
  	    $queryFrom .= "\n AND " . $nmtabDoc . "." . voDocumento::$nmAtrCdSetor . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrCdSetor;
  	    $queryFrom .= "\n AND " . $nmtabDoc . "." . voDocumento::$nmAtrTp . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrTp;
  	    $queryFrom .= "\n AND " . $nmtabDoc . "." . voDocumento::$nmAtrSq . "=" . $nmTabelaDocPL . "." . voDocumento::$nmAtrSq;  	    
  	    $queryFrom .= ") $nmTabFim ";
  		$queryFrom .= "\n ON ";
  		$queryFrom .= $mTabelaPL . "." . voProcLicitatorio::$nmAtrAno . "=" . $nmTabFim . "." . voProcLicitatorio::$nmAtrAno;
  		$queryFrom .= "\n AND " . $mTabelaPL . "." . voProcLicitatorio::$nmAtrCd . "=" . $nmTabFim . "." . voProcLicitatorio::$nmAtrCd;
  		$queryFrom .= "\n AND " . $mTabelaPL . "." . voProcLicitatorio::$nmAtrCdModalidade . "=" . $nmTabFim . "." . voProcLicitatorio::$nmAtrCdModalidade;
  		$queryFrom .= "\n AND " . $mTabelaPL . "." . voProcLicitatorio::$nmAtrCdCPL . "=" . $nmTabFim . "." . voProcLicitatorio::$nmAtrCdCPL;
  		$queryFrom .= "\n AND $mTabelaPL." . voProcLicitatorio::$nmAtrInDesativado . "='N'";  		
  		
  		return $queryFrom;  		
  	}

  	/**
  	 * 
  	 * @param voDocumentoPL $voDocumentoPL
  	 * @return string
  	 */
    function getSQLValuesInsert($voDocumentoPL){
		$retorno = "";        
		$retorno.= $voDocumentoPL->vodoc->dbprocesso->getSQLValuesInsert($voDocumentoPL->vodoc, true);
		$retorno.= $voDocumentoPL->voPL->dbprocesso->getSQLValuesInsert($voDocumentoPL->voPL, true);
		$retorno = removerUltimaString(",", $retorno);
		
		$retorno.= $voDocumentoPL->getSQLValuesInsertEntidade();
		        
		return $retorno;                
    }
        
    function getSQLValuesUpdate($vo){
        throw new excecaoMetodoNaoImplementado();
    }   
}
?>