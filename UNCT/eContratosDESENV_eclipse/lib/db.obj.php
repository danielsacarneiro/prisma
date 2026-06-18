<?php

// .................................................................................................................
// Classe db
// Faz a conexao com o banco: responsavel pelas tarefas realizadas atraves do banco de dados
class db {
	var $id_conexao;
	var $resultado;
	
	// ...............................................................
	// Construtor
	function __construct() {
		$this->id_conexao = "";
		$this->resultado = "";
	}
	
	// ...............................................................
	// Funções ( Propriedades e métodos da classe )
	
	/**
	 * *********************************************************************
	 */
	// param:$db, $login, $senha, $odbc, $driver, $servidor
	// return : $id_conexao
	// retorna a identidade da conexao com o banco de dados especificado
	/**
	 * 
	 * @param string $db
	 * @param string $login
	 * @param string $senha
	 * @param string $odbc
	 * @param string $driver
	 * @param string $servidor
	 * @return string|mysqli
	 * 
	 * @deprecated
	 */
	function abrirConexao($db, $login, $senha, $odbc, $driver, $servidor) {
		// $this->id_conexao = mysqli_connect ($servidor, $login, $senha );
		//var_dump("$servidor $login $senha");
		$this->id_conexao = new mysqli ( $servidor, $login, $senha);
		//$conexao = mysqli_connect($servidor, $login, $senha, $db);
		
		$this->id_conexao->set_charset ( 'utf8' );
		
		// levanta erro se for o caso de nao conseguir a conexao		
		if (mysqli_connect_errno ())
			trigger_error ( mysqli_connect_error () );
			
			// if ($this->id_conexao){
		mysqli_select_db ( $this->id_conexao, $db );
		//var_dump($this->id_conexao);
		return $this->id_conexao;
		/*
		 * }
		 * else
		 * echo ("Erro ao conectar ao banco!");
		 */
	}
	
	/**
	 * funcao que verifica se ha uma conexao feita, caso contrario, cria uma
	 * @return string|mysqli
	 */
	function setaConexao() {
	    if($this->id_conexao == null){
	        $cConfig = new config ();
	        
	        $db=$cConfig->db;
	        $login=$cConfig->login;
	        $senha=$cConfig->senha;
	        $odbc=$cConfig->odbc;
	        $driver=$cConfig->driver;
	        $servidor=$cConfig->servidor;
	        
	        $this->id_conexao = new mysqli ( $servidor, $login, $senha);	        
	        $this->id_conexao->set_charset ( 'utf8' );
	        
	        // levanta erro se for o caso de nao conseguir a conexao
	        if (mysqli_connect_errno ())
	            trigger_error ( mysqli_connect_error () );	            
	        
	        mysqli_select_db ( $this->id_conexao, $db );

	        //varDumpAdmin("NAO TEM CONEXAO");
	    }else{
	        //varDumpAdmin("TEM CONEXAO");
	    }
	    return $this->id_conexao;
	}
	
	/**
	 * *********************************************************************
	 */
	// destroi a conexao com o bando de dados
	function fecharConexao() {
		mysqli_close ( $this->id_conexao );
		// $mysqli->close();
	}
	
	/**
	 * *********************************************************************
	 */
	// param:$query
	// return: $resultado, a consulta realizada
	// executa a query passada como parametro no banco, serve para as transacoes de consulta apenas
	function consultar($query, $vo = null) {		
		try {
		    $this->setaConexao();
		    
			$this->limpaResultado ();
			$dados = mysqli_query ( $this->id_conexao, $query );
			//var_dump($dados);
			if($dados === false){
				$exnova = new excecaoGenerica("ERRO AO CONSULTAR XXXXXXXXXXX ");
				$this->levantaExcecao($query, $exnova, $vo);
			}
			
			$numrows = mysqli_num_rows ( $dados );
			$this->resultado = array();
			if ($numrows > 0) {
				$nf = mysqli_num_fields ( $dados );
				for($x = 0; $row = mysqli_fetch_row ( $dados ); $x ++) {
					for($w = 0; $w < $nf; $w ++) {
						$finfo = mysqli_fetch_field_direct ( $dados, $w );
						
						// MARRETA
						$item = $row [$w];
						//$item = utf8_decode ( $item );
						
						$this->resultado[$x][$finfo->name] = $item;
						//var_dump("MARRETA");						
					}
				}
			} else
				$this->resultado = "";
		} catch ( Exception $e ) {
			// retira o pulo de linha se nao dah pau na impressao
			$query = str_replace ( constantes::$CD_NOVA_LINHA, "", $query );
			
			/*$MSG = "Query: " . $query . " | ERROR: " . $e->getMessage ();
			throw new Exception ( $MSG );*/
			$this->levantaExcecao("$query", $e, $vo);
		}
		
		return $this->resultado;
	}
	
	function levantaExcecao($query, $ex = null, $voentidade = null){	
		$query = str_replace ( constantes::$CD_NOVA_LINHA, "", $query );
		
		$msgError = "<br>----ERROR----:<br>";
		$msgExcecaoOriginal = $ex->getMessage ();
		$msg = $msgError . $msgExcecaoOriginal . "<br>";
		
		$msg = $msg. "Query: $query";
		
		if($voentidade != null){
			$msg = "Entidade '"
			        .$voentidade::getTituloJSP()
			        ."'<br>Dados:" .$voentidade->toString()."<br>" 
					. $ex->getTraceAsString() . "<br>"
					. $msg;
			
			//$msg = "Entidade '".$voentidade::getTituloJSP(). "':" .$voentidade->toString()."|" . $msg;
		}

		$arraylog = array("testeDIVErro", $msg, "Expandir", false);
		$msg = getDivHtmlExpansivelArray($arraylog);
		
		//$msg = truncarStringHTMLComDivExpansivel("testeDIVErro", $msg, strlen($msgError), false, true);

		$exRetorno = new excecaoGenerica($msg);
		
		if($ex != null){
			$exCode = $ex->getCode();
			if($exCode == excecaoGenerica::$CD_EXCECAO_CHAVE_INEXISTENTE){
				$exRetorno = new excecaoChaveRegistroInexistente($msg, $ex);				
			}else if($exCode == excecaoGenerica::$CD_EXCECAO_CHAVE_DUPLICADA){
				$exRetorno = new excecaoChaveRegistroDuplicado($msg 
				        . "<br><br>Verifique, inclusive, se o registro desejado encontra-se em histórico, removendo-o se necessário.", $ex);
			}else if($exCode == excecaoGenerica::$CD_EXCECAO_CHAVE_ESTRANGEIRA_INVALIDA){
					$exRetorno = new excecaoChaveEstrangeiraInvalida($msg, $ex);
			}else if($exCode == excecaoGenerica::$CD_EXCECAO_ERRO_SINTAXE){
				$exRetorno = new excecaoErroSintaxe($msg, $ex);			
			}else if(existeStr1NaStr2PHP("too many connection", $msgExcecaoOriginal)){			    
			    $msg = "<br><br>QTD.Conexoes: " . $this->getQTDConexoesAbertas() . "<br>$msg";			    
			    $exRetorno = new excecaoTooManyConnections($msg, $ex);
			}else{
				$msg .= "<br>".$ex->getTraceAsString();
				//$message .= $previous->getFile() . " " . $previous->getLine();				
				$exRetorno = new excecaoGenerica("$msg", $ex->getCode(), $ex);
			}
		}				
		
		throw $exRetorno;				
	}
	
	/**
	 * *********************************************************************
	 */
	// param:$query
	// return: $resultado, booleano que indica se a query foi realizada com sucesso ou nao
	// executa a query de atualizacao,insercao ou delecao passada como parametro no banco
	Function atualizarImportacao($query) {
		return $this->atualizarDecode ( $query, false );
	}
	Function atualizar($query, $voentidade = null) {
		return $this->atualizarDecode ( $query, true, $voentidade);
	}
	Function atualizarDecode($query, $iscodificar, $voentidade = null) {
	    $this->setaConexao();
	    
		$this->limpaResultado ();
		// MARRETA
		// utf8_encode usado para incluir com acentos no banco
		/*if ($iscodificar)
			$query = utf8_encode ( $query );*/
		
		try{		    
			$dados = mysqli_query ( $this->id_conexao, $query );
		}catch (Exception $ex){
			$this->levantaExcecao($query, $ex, $voentidade);
		}
		
		// MARRETA: volta ao padrao normal
		/*if ($iscodificar)
			$query = utf8_decode ( $query );*/
			
			// Verifica se ocorreu algum erro durante a execução da query.
		if (strlen ( trim ( mysqli_error ( $this->id_conexao ) ) ) == 0)
			$resultado = 1; // operacao efetuada com sucesso
		else {
			$resultado = 0;
			$this->levantaExcecao($query, null, $voentidade);
		}
		
		return $resultado;
	}
	
	/**
	 * *********************************************************************
	 */
	// limpa o campo resultado
	function limpaResultado() {
		$this->resultado = "";
	}
	
	/**
	 * *********************************************************************
	 */
	// Função usada para retornar os campos da tabela pessoa
	// param:$query
	// return: $resultado, a consulta realizada
	// executa a query passada como parametro no banco, serve para as transacoes de consulta apenas
	Function campos($tabela) {
	    $this->setaConexao();
	    
		$this->limpaResultado ();
		$res = mysqli_list_fields ( $this->id_conexao, $tabela );
		$numFields = mysqli_num_fields ( $res );
		for($i = 0; $i < $numFields; $i ++) {
			$finfo = mysqli_fetch_field_direct ( $res, $i );
			// $this->resultado[$x][$finfo->name] = $row[$w];
			$this->resultado [$i] = [ 
					$finfo->name 
			];
			// $this->resultado[$i] = mysqli_field_name($res,$i);
		}
		
		return $this->resultado;
	}
	
	// transacoes multiplas
	function exemploTransacoesmultriplas() {
		// Start transaction
		$mysqli->autocommit ( FALSE );
		$mysqli->query ( 'UPDATE `table` SET `col`=2' );
		$mysqli->query ( 'UPDATE `table1` SET `col1`=3;' );
		$mysqli->commit ();
		// End transaction
	}
	function retiraAutoCommit() {
	    $this->setaConexao();
		// Start transaction
		mysqli_autocommit ( $this->id_conexao, FALSE );
	}
	function commit() {
	    $this->setaConexao();
		// End transaction
		mysqli_commit ( $this->id_conexao );
	}
	function rollback() {
		mysqli_rollback ( $this->id_conexao );
	}
	
	function getIdConexao(){
		if($this->id_conexao != null){
			$retorno = $this->id_conexao->thread_id;
		}		
		return $retorno;
	}
	
	function getQTDConexoesAbertas(){
	    $retorno = 0;
	    $recordset = $this->consultar("SHOW STATUS LIKE 'Threads_connected';");
	    if(!isColecaoVazia($recordset)){
	        $retorno = $recordset[0]["Value"];
	    }
	    return $retorno;
	}
	
}

/**
 * ******************************* Fim da classe DB ******************************
 */
?>