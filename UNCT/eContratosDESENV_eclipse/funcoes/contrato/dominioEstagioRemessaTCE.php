<?php
include_once (caminho_util . "dominio.class.php");
class dominioEstagioRemessaTCE  extends dominio {
	/**
	Estágio do Instrumento Jurídico

(id=1) Em Rascunho (não enviado ao TCE)
(id=2) Em execução
(id=3) Suspenso
(id=4) Concluído - Fim de vigência
(id=5) Concluído - Anulado
(id=6) Concluído - Rescindido

	**/
	static $CD_EM_RASCUNHO = 1;
	static $CD_EM_EXECUCAO = 2;
	static $CD_SUSPENSO = 3;
	static $CD_CONCLUIDO = 4;
	static $CD_CONCLUIDO_ANULADO = 5;
	static $CD_CONCLUIDO_RESCINDIDO = 6;
	
	static $DS_EM_RASCUNHO = "Em Rascunho (não enviado ao TCE)";
	static $DS_EM_EXECUCAO = "Em execução";
	static $DS_SUSPENSO = "Suspenso";
	static $DS_CONCLUIDO = "Concluído-Fim.Vigência";
	static $DS_CONCLUIDO_ANULADO = "Concluído-Anulado";
	static $DS_CONCLUIDO_RESCINDIDO = "Concluído-Rescindido";	
		
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = $this->getColecao ();
	}
	
	// ...............................................................
	// Funcoes
	static function getColecao() {
		return array (
		        self::$CD_EM_RASCUNHO => static::$DS_EM_RASCUNHO,
		        self::$CD_EM_EXECUCAO => self::$DS_EM_EXECUCAO,
		        self::$CD_SUSPENSO => self::$DS_SUSPENSO,
		        self::$CD_CONCLUIDO => self::$DS_CONCLUIDO,
		        self::$CD_CONCLUIDO_ANULADO => self::$DS_CONCLUIDO_ANULADO,
		        self::$CD_CONCLUIDO_RESCINDIDO => self::$DS_CONCLUIDO_RESCINDIDO,
		);
	}
	
	//CONFIRMAR!!!
	static function getColecaoEstagioRemessaValida() {
	    return array (
	            self::$CD_EM_EXECUCAO,
	            self::$CD_CONCLUIDO,
	            self::$CD_CONCLUIDO_RESCINDIDO,
	    );
	}
	
}
