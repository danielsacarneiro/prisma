<?php
include_once (caminho_util . "dominio.class.php");
class dominioSetor extends dominio {
	static $CD_SETOR_SAFI = 1;
	static $CD_SETOR_SUAD = 1;
	static $CD_SETOR_UNCT = 2;
	static $CD_SETOR_GEAC = 2;
	static $CD_SETOR_ATJA = 3;
	static $CD_SETOR_DILC = 4;
	static $CD_SETOR_PGE = 5;
	static $CD_SETOR_SAD = 6;
	static $CD_SETOR_UNCP = 7;
	static $CD_SETOR_GCOMP = 7;
	static $CD_SETOR_CPL = 8;
	static $CD_SETOR_UNSG = 9;
	static $CD_SETOR_DIFIN = 10;
	static $CD_SETOR_DIENG = 11;
	static $CD_SETOR_SEFAZ = 12;
	static $CD_SETOR_GEBES = 13;
	static $CD_SETOR_GOV = 14;
	static $CD_SETOR_DAFE = 15;
	static $CD_SETOR_UNEO = 16;
	static $CD_SETOR_DISCON = 17;
	static $CD_SETOR_DILOG = 18;
	static $CD_SETOR_SCI = 19;
	static $CD_SETOR_FORNECEDOR = 20;
	static $CD_SETOR_SES = 21;
	static $CD_SETOR_SCGE = 22;
	static $CD_SETOR_SCI_SGF = 23;
	static $CD_SETOR_SCI_STI = 24;
	static $CD_SETOR_SCI_SGP = 25;
	static $CD_SETOR_SCI_SJF = 26;

	static $CD_SETOR_EXTERNO = 99;
	
	static $DS_SETOR_SAFI = "GGAD";
	static $DS_SETOR_SUAD = "GGAD";
	static $DS_SETOR_UNCT = "GEAC";
	static $DS_SETOR_GEAC = "GEAC";
	static $DS_SETOR_UNCP = "GCOMP";
	static $DS_SETOR_GCOMP = "GCOMP";
	static $DS_SETOR_ATJA = "GATJ";
	static $DS_SETOR_DILC = "SULIC";
	static $DS_SETOR_PGE = "PGE";
	static $DS_SETOR_SAD = "SAD";
	static $DS_SETOR_CPL = "CPL";
	static $DS_SETOR_UNSG = "UNSG";
	static $DS_SETOR_DIFIN = "GOF";
	static $DS_SETOR_DIENG = "SIENG";
	static $DS_SETOR_SEFAZ = "SEFAZ";
	static $DS_SETOR_GEBES = "GEBES";
	static $DS_SETOR_GOV = "GOV";
	static $DS_SETOR_DAFE = "DAFE";
	static $DS_SETOR_UNEO = "UNEO";
	static $DS_SETOR_DISCON = "DISCON";	
	static $DS_SETOR_EXTERNO = "Externo";
	static $DS_SETOR_DILOG = "SULOG";
	static $DS_SETOR_SCI = "SCI";
	static $DS_SETOR_SES = "SES";
	static $DS_SETOR_SCGE = "SCGE";
	static $DS_SETOR_FORNECEDOR = "Contratado";
	static $DS_SETOR_SCI_STI = "GGTI";
	static $DS_SETOR_SCI_SGF = "GGEF";	
	static $DS_SETOR_SCI_SGP = "GGGP";
	static $DS_SETOR_SCI_SJF = "SJF";
	
	// ...............................................................
	// Construtor
	static function getColecao() {
		
		//uksort ( $retorno, 'strnatcmp' );
		// sort($retorno);
		
		$array1 = static::getColecaoEncaminhamento();
		$array2 = array (
				self::$CD_SETOR_SEFAZ => self::$DS_SETOR_SEFAZ,
		);
		$array1 = putElementoArray2NoArray1ComChaves ( $array1, $array2);	
		
		asort($array1);
		
		return $array1;
	}
	
	static function getColecaoEncaminhamento() {
		$retorno = array (
				self::$CD_SETOR_SCI => self::$DS_SETOR_SCI,
				
				self::$CD_SETOR_SAFI => self::$DS_SETOR_SAFI,
				self::$CD_SETOR_SCI_STI => self::$DS_SETOR_SCI_STI,
				self::$CD_SETOR_SCI_SGF => self::$DS_SETOR_SCI_SGF,
				self::$CD_SETOR_SCI_SGP => self::$DS_SETOR_SCI_SGP,
				self::$CD_SETOR_SCI_SJF => self::$DS_SETOR_SCI_SJF,
				
				self::$CD_SETOR_DILC => self::$DS_SETOR_DILC,
				self::$CD_SETOR_DIENG => self::$DS_SETOR_DIENG,
				self::$CD_SETOR_DILOG => self::$DS_SETOR_DILOG,
				self::$CD_SETOR_DIFIN => self::$DS_SETOR_DIFIN,
				self::$CD_SETOR_ATJA => self::$DS_SETOR_ATJA,
				self::$CD_SETOR_CPL => self::$DS_SETOR_CPL,
				self::$CD_SETOR_UNCT => self::$DS_SETOR_UNCT,
				self::$CD_SETOR_GCOMP => self::$DS_SETOR_GCOMP,
				self::$CD_SETOR_SAD => self::$DS_SETOR_SAD,
				self::$CD_SETOR_PGE => self::$DS_SETOR_PGE,
								
				self::$CD_SETOR_EXTERNO => self::$DS_SETOR_EXTERNO,
				self::$CD_SETOR_FORNECEDOR => self::$DS_SETOR_FORNECEDOR,
				//self::$CD_SETOR_GEBES => self::$DS_SETOR_GEBES,
		);
		asort($retorno);
		
		return $retorno;
	}
	
	static function getDescricaoAtualizada($chave) {
		$retorno = parent::getDescricao($chave);
		/*if(!array_key_exists($chave, static::getColecaoEncaminhamento())){
			$retorno = static::$DS_SETOR_EXTERNO;
		}*/		
		return $retorno;
	}
	
	static function getColecaoProcLicitatorio() {
		$retorno = array (
				self::$CD_SETOR_SEFAZ => self::$DS_SETOR_SEFAZ
		);
	
		//uksort ( $retorno, 'strnatcmp' );
	
		return $retorno;
	}
	static function getColecaoImplantacaoEcontiDemanda() {
		$retorno = array (
				self::$CD_SETOR_ATJA => self::$DS_SETOR_ATJA,
				self::$CD_SETOR_UNCT => self::$DS_SETOR_UNCT
		);
		
		return $retorno;
	}
	
	static function getColecaoSetorEmAssinatura(){
		$retorno = array (
				self::$CD_SETOR_FORNECEDOR,
				self::$CD_SETOR_SAFI,
				self::$CD_SETOR_SCI,
				self::$CD_SETOR_ATJA,
				self::$CD_SETOR_SEFAZ,
		);
		
		return $retorno;		
	}	
	
	/**
	 * informa os emails por setor
	 * se mais de um email, deve vir no formato de um array E NAO DE STRING!
	 * @return string[]|string[][]
	 */
	static function getColecaoEmailSetor() {
		$emailGeral = email_sefaz::$REMETENTE_UNCT;
		$listaUNCT = email_sefaz::getListaEmailUNCT();
		$listaUNCT[] = $emailGeral;
		
		$listaDilc = email_sefaz::getListaEmailDILC();
		$listaDilc[] = $emailGeral;
		
		$retorno = array (
				//self::$CD_SETOR_ATJA => array(email_sefaz::$REMETENTE_ATJA, $emailGeral),
				self::$CD_SETOR_UNCT => $listaUNCT,
				self::$CD_SETOR_DILC => $listaDilc,		
		);	 
		
		$listaSAFI = email_sefaz::getListaEmailSAFI();
		$listaSAFI[] = $emailGeral;
		$retorno[self::$CD_SETOR_SAFI] = $listaSAFI;
			
		return $retorno;
	}
	
	static function getColecaoSetorContratosVencidosOuAVencer(){
		return array(dominioSetor::$CD_SETOR_DIFIN, dominioSetor::$CD_SETOR_UNCT, dominioSetor::$CD_SETOR_EXTERNO);
	}
	
	/**
	 * identifica qual o setor do usuario deve ser considerado ao buscar pelo $inTipoUsuario
	 * @param string $inTipoUsuario
	 * @return number
	 */
	static function getCdSetorVinculoUsuarioDemanda($inTipoUsuario){
		//define o setor que deve buscar o usuario
		$arraySetorGEAC[]  = vodemanda::$nmAtrCdPessoaRespRevisor;
		$arraySetorGEAC[]  = vodemanda::$nmAtrCdPessoaRespUNCT;
		$isSetorGEAC = in_array($inTipoUsuario, $arraySetorGEAC);
		if($isSetorGEAC){
			$cdSetorVinculado = dominioSetor::$CD_SETOR_GEAC;
		}else{
			$arraySetorATJ[]  = vodemanda::$nmAtrCdPessoaRespATJA;
			$arraySetorATJ[]  = vodemanda::$nmAtrCdPessoaRespRevisor;
			$isSetorATJ = in_array($inTipoUsuario, $arraySetorATJ);
			if($isSetorATJ){
				$cdSetorVinculado = dominioSetor::$CD_SETOR_ATJA;
			}
		}
		
		return $cdSetorVinculado;
		
	}
			
}
?>