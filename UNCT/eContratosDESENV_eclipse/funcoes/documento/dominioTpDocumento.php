<?php
include_once (caminho_util . "dominio.class.php");
class dominioTpDocumento extends dominio {
	static $UNIDADE_REDE_LOCAL = "J:";
	static $UNIDADE_REDE_PLANILHA = "G:";
	static $ENDERECO_DRIVE = "\\\\sf044836\\_dag$";
	static $ENDERECO_NOVA_PASTA_PDF = "PDFs";

	// static $ENDERECO_DRIVE_HTML = "\\sf044836\\\\_dag$";
	static $ENDERECO_DRIVE_HTML = "J:";
	static $ENDERECO_PASTABASE = "ATJA";
	static $ENDERECO_PASTABASE_UNCT = "UNCT";
	static $ENDERECO_PASTA_DOCUMENTOS = "Documentos";
	static $ENDERECO_PASTA_PA = "\PROCESSO ADMINISTRATIVO";
	
	static $CD_TP_DOC_TAC = "TA";
	static $DS_TP_DOC_TAC = "TAC.Sem.Contrato";
	
	static $CD_TP_DOC_PAAP = "PE";
	static $CD_TP_DOC_APOSTILAMENTO = "AP";
	static $CD_TP_DOC_CONTROLE_AQUISICAO = "CA";
	static $CD_TP_DOC_COTA = "CO";
	static $CD_TP_DOC_CHECKLIST = "CK";
	static $CD_TP_DOC_CI = "CI";
	static $CD_TP_DOC_DECISAO = "DC";
	static $CD_TP_DOC_DEFESA = "DF";
	static $CD_TP_DOC_DESPACHO = "DE";
	// static $CD_TP_DOC_INTIMACAO = "IN";
	static $CD_TP_DOC_EDITAL = "ED";
	static $CD_TP_DOC_LEGISLACAO = "LE";
	static $CD_TP_DOC_NOTA_TECNICA = "NT";
	static $CD_TP_DOC_NOTA_IMPUTACAO = "NI";
	// static $CD_TP_DOC_NOTIFICACAO = "NO";
	static $CD_TP_DOC_OFICIO = "OF";
	static $CD_TP_DOC_OUTROS = "OT";
	static $CD_TP_DOC_PARECER = "PA";
	static $CD_TP_DOC_PLANILHA_CUSTOS = "PC";
	static $CD_TP_DOC_PLANILHA_LICON = "LC";
	static $CD_TP_DOC_PROPOSTA_PRECOS = "PP";
	static $CD_TP_DOC_PUBLICACAO_PAAP = "PU";
	static $CD_TP_DOC_PUBLICACAO = "PU";
	static $CD_TP_DOC_RELATORIO = "RE";	
	// static $CD_TP_DOC_RELATORIO_CONCLUSAO = "RC";
	static $CD_TP_DOC_MINUTA = "MI";
	static $CD_TP_DOC_CERTIDAO_TRANSITO_JULGADO = "TJ";
	static $CD_TP_DOC_TERMO_CONST_CREDITO = "TC";
	static $CD_TP_DOC_CONTRATO = "CT";
	static $CD_TP_DOC_ARP = "AR";
	static $CD_TP_DOC_TERMO_CONVALIDACAO = "TV";
	static $CD_TP_DOC_TERMO_QUITACAO = "TQ";
	static $CD_TP_DOC_TERMO_COMPROMISSO = "TM";
	static $CD_TP_DOC_TERMO_REFERENCIA = "TR";	
	
	static $CD_TP_DOC_CIENCIAGESTOR_FISCAL = "TG";
	static $CD_TP_DOC_PLANO_INTEGRIDADE = "PI";
	
	static $DS_TP_DOC_PLANO_INTEGRIDADE = "Plano.Integridade";	
	static $DS_TP_DOC_CIENCIAGESTOR_FISCAL = "Termo.Ciencia";
	
	static $CD_TP_DOC_GARANTIA = "GA";
	
	static $CD_TP_DOC_DECLARACAO = "DL";
	static $DS_TP_DOC_DECLARACAO = "Declaração";
	
	static $CD_TP_DOC_ADESAO_MATER = "AM";
	static $DS_TP_DOC_ADESAO_MATER = "Adesão.Mater";
	
	static $DS_TP_DOC_PAAP = "PAAP(digitalizado)";
	static $DS_TP_DOC_APOSTILAMENTO = "Apostilamento";
	static $DS_TP_DOC_CONTROLE_AQUISICAO = "Controle Aquisição";
	static $DS_TP_DOC_COTA = "Cota";
	static $DS_TP_DOC_CHECKLIST = "Checklist";
	static $DS_TP_DOC_CI = "CI";
	static $DS_TP_DOC_DECISAO = "Decisão";
	static $DS_TP_DOC_DEFESA = "Defesa";
	static $DS_TP_DOC_DESPACHO = "Despacho";
	// static $DS_TP_DOC_INTIMACAO = "Intimação";
	static $DS_TP_DOC_EDITAL = "Edital";
	static $DS_TP_DOC_LEGISLACAO = "Legislação";
	static $DS_TP_DOC_NOTA_TECNICA = "Nota Técnica";
	static $DS_TP_DOC_NOTA_IMPUTACAO = "Nota de Imputação";
	// static $DS_TP_DOC_NOTIFICACAO = "Notificação";
	static $DS_TP_DOC_OFICIO = "Ofício";
	static $DS_TP_DOC_OUTROS = "Outros";
	static $DS_TP_DOC_PARECER = "Parecer";
	static $DS_TP_DOC_PLANILHA_CUSTOS = "Planilha";
	static $DS_TP_DOC_PLANILHA_LICON = "Planilha Licon";
	static $DS_TP_DOC_PROPOSTA_PRECOS = "Proposta de Preços";
	static $DS_TP_DOC_PUBLICACAO_PAAP = "Publicação";
	static $DS_TP_DOC_PUBLICACAO = "Publicação";
	static $DS_TP_DOC_RELATORIO = "Relatório";
	// static $DS_TP_DOC_RELATORIO_CONCLUSAO = "Relatório Com Alegações Finais";
	static $DS_TP_DOC_MINUTA = "Minuta";
	static $DS_TP_DOC_CERTIDAO_TRANSITO_JULGADO = "Certidão Transito Julgado";
	//static $DS_TP_DOC_TERMO_CONST_CREDITO = "Termo Const. Crédito";
	static $DS_TP_DOC_TERMO_CONST_CREDITO = "Termo.Const.Crédito";
	static $DS_TP_DOC_CONTRATO = "Contrato";
	static $DS_TP_DOC_ARP = "ARP";
	static $DS_TP_DOC_TERMO_CONVALIDACAO = "Termo.Convalidacao";
	static $DS_TP_DOC_TERMO_QUITACAO = "Termo.Quitação";
	static $DS_TP_DOC_TERMO_COMPROMISSO = "Termo.Compromisso";
	static $DS_TP_DOC_TERMO_REFERENCIA = "Termo.Referencia";
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = self::getColecao ();
	}
	
	static function getColecaoConsulta() {
		return static::getColecao();
	}
	
	static function getColecao() {
		$retorno = static::getColecaoComum();
		$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoATJA(false));
		$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoUNCT(false));
		$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoGCOMP(false));
		$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoCPL(false));
				
		ksort ( $retorno );
		return $retorno;
	}
	
	static function getColecaoCPL($comComum = true) {
	
		$retorno = array (
				self::$CD_TP_DOC_EDITAL => self::$DS_TP_DOC_EDITAL,
		);
	
		if($comComum)
			$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoComum () );
			// return ksort($retorno);
		ksort ( $retorno );
		return $retorno;
	}
		
	static function getColecaoATJA($comComum = true) {
				
		$retorno = array (
				self::$CD_TP_DOC_CONTROLE_AQUISICAO => self::$DS_TP_DOC_CONTROLE_AQUISICAO,
				self::$CD_TP_DOC_LEGISLACAO => self::$DS_TP_DOC_LEGISLACAO,
		);
		
		$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoDocsPAAP());
		
		if($comComum)
			$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoComum () );
		// return ksort($retorno);
		ksort ( $retorno );
		return $retorno;
	}
	
	/**
	 * documentos que devem constar no SEI de registro
	 * @return string[]
	 */
	static function getColecaoSEIRegistro() {
		$retorno = array (
				self::$CD_TP_DOC_CONTRATO,
				self::$CD_TP_DOC_TERMO_CONVALIDACAO,
		);
		return $retorno;
	}
	
	static function getColecaoComum() {
		$retorno = array (		        
		        self::$CD_TP_DOC_ADESAO_MATER => self::$DS_TP_DOC_ADESAO_MATER,
				self::$CD_TP_DOC_CIENCIAGESTOR_FISCAL => self::$DS_TP_DOC_CIENCIAGESTOR_FISCAL,
				self::$CD_TP_DOC_DECLARACAO => self::$DS_TP_DOC_DECLARACAO,
				self::$CD_TP_DOC_PLANILHA_CUSTOS => self::$DS_TP_DOC_PLANILHA_CUSTOS,
				self::$CD_TP_DOC_CHECKLIST => self::$DS_TP_DOC_CHECKLIST,
				self::$CD_TP_DOC_CI => self::$DS_TP_DOC_CI,
				self::$CD_TP_DOC_DESPACHO => self::$DS_TP_DOC_DESPACHO,
				self::$CD_TP_DOC_OFICIO => self::$DS_TP_DOC_OFICIO,
				self::$CD_TP_DOC_OUTROS => self::$DS_TP_DOC_OUTROS,
				self::$CD_TP_DOC_NOTA_TECNICA => "Nota Técnica",
				self::$CD_TP_DOC_PARECER => self::$DS_TP_DOC_PARECER,
				self::$CD_TP_DOC_PROPOSTA_PRECOS => self::$DS_TP_DOC_PROPOSTA_PRECOS,
				self::$CD_TP_DOC_PUBLICACAO_PAAP => self::$DS_TP_DOC_PUBLICACAO_PAAP,
				self::$CD_TP_DOC_COTA => self::$DS_TP_DOC_COTA,
		        self::$CD_TP_DOC_PLANO_INTEGRIDADE => self::$DS_TP_DOC_PLANO_INTEGRIDADE,
		);
		
		ksort ( $retorno );
		return $retorno;
	}
	static function getColecaoGCOMP($comComum = true) {
		$retorno = array (
				self::$CD_TP_DOC_TERMO_REFERENCIA => self::$DS_TP_DOC_TERMO_REFERENCIA,
		);
	
		if($comComum)
			$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoComum () );
	
			ksort ( $retorno );
			return $retorno;
	}
	static function getColecaoUNCT($comComum = true) {
		$retorno = array (
				self::$CD_TP_DOC_ARP => self::$DS_TP_DOC_ARP,
				self::$CD_TP_DOC_CONTRATO => self::$DS_TP_DOC_CONTRATO,
				self::$CD_TP_DOC_MINUTA => self::$DS_TP_DOC_MINUTA,
				self::$CD_TP_DOC_TERMO_CONVALIDACAO => self::$DS_TP_DOC_TERMO_CONVALIDACAO,
				//self::$CD_TP_DOC_TERMO_QUITACAO => self::$DS_TP_DOC_TERMO_QUITACAO,
				self::$CD_TP_DOC_TERMO_COMPROMISSO => self::$DS_TP_DOC_TERMO_COMPROMISSO,
				self::$CD_TP_DOC_TAC => self::$DS_TP_DOC_TAC,
		      self::$CD_TP_DOC_GARANTIA => "Garantia",
		);
		
		if($comComum)
			$retorno = putElementoArray2NoArray1ComChaves ( $retorno, static::getColecaoComum () );
		
		ksort ( $retorno );
		return $retorno;
	}
	static function getColecaoDocsPAAP() {
		$retorno = array (
				self::$CD_TP_DOC_DECISAO => self::$DS_TP_DOC_DECISAO,
				self::$CD_TP_DOC_DEFESA => self::$DS_TP_DOC_DEFESA,
				//self::$CD_TP_DOC_DESPACHO => self::$DS_TP_DOC_DESPACHO,
				// self::$CD_TP_DOC_INTIMACAO => self::$DS_TP_DOC_INTIMACAO,
				self::$CD_TP_DOC_NOTA_IMPUTACAO => self::$DS_TP_DOC_NOTA_IMPUTACAO,
				self::$CD_TP_DOC_RELATORIO => self::$DS_TP_DOC_RELATORIO,
				self::$CD_TP_DOC_PAAP => self::$DS_TP_DOC_PAAP,
				self::$CD_TP_DOC_CERTIDAO_TRANSITO_JULGADO => self::$DS_TP_DOC_CERTIDAO_TRANSITO_JULGADO, 
				self::$CD_TP_DOC_TERMO_CONST_CREDITO => self::$DS_TP_DOC_TERMO_CONST_CREDITO,
		);

		ksort ( $retorno );
		return $retorno;
	}
	static function getEnderecoPastaBase() {
		return self::$ENDERECO_DRIVE . "\\" . self::$ENDERECO_PASTABASE;
	}
	static function getEnderecoPastaBaseUNCT() {
		return self::$ENDERECO_DRIVE . "\\" . self::$ENDERECO_PASTABASE_UNCT;
	}
/*	static function getEnderecoPastaTermoDigitalizado($tipoContrato) {
		if($tipoContrato == dominioTipoContrato::$CD_TIPO_CONTRATO){
			$retorno = "CONTRATOS DIGITALIZADOS";	
		}ELSE if($tipoContrato == dominioTipoContrato::$CD_TIPO_PROFISCO){
			$retorno = "CONTRATOS DIGITALIZADOS PROFISCO II";	
		}ELSE if($tipoContrato == dominioTipoContrato::$CD_TIPO_CONVENIO){
				$retorno = "CONVÊNIOS DIGITALIZADOS";
		}				
		
		return $retorno;
	}*/
	
	static function getEnderecoAntigoPastaTermoDigitalizado() {
		$retorno = array ("CONTRATOS%20DIGITALIZADOS",
				"CONTRATOS DIGITALIZADOS"
		);
		return $retorno;
	}
	
	static function getEnderecoPastaTermoDigitalizado($isPastaCodificada=true) {
		if($isPastaCodificada){
			$retorno = STATIC::$ENDERECO_NOVA_PASTA_PDF . "\\CONTRATOS%20DIGITALIZADOS";
		}else{
			$retorno = STATIC::$ENDERECO_NOVA_PASTA_PDF . "\\CONTRATOS DIGITALIZADOS";
		}
		return $retorno;
	}
		
	static function getEnderecoPastaBasePorTpDocumento($tpDoc) {
		if(in_array($tpDoc, static::getColecaoSEIRegistro())){
			$retorno = self::$DS_TP_DOC_CONTRATO;
		}else{
			$retorno = self::getDescricaoStatic ( $tpDoc, self::getColecao () );
		}
				
		return $retorno;
	}
	
	static function getColecaoTpDocGridDemandaExibicaoObrigatoria(){
	    return array(
	            static::$CD_TP_DOC_CONTRATO,
	            static::$CD_TP_DOC_ARP,
	    );
	    
	}
}
?>