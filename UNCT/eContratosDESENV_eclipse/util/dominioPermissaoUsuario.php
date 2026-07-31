<?php
include_once("dominio.class.php");

  Class dominioPermissaoUsuario extends dominio{
  	//essas constantes vieram do wordpress wp-users
  	static $id_usuario_visitante = 0;
  	static $cd_usuario_admin = "administrator";
  	static $cd_usuario_nivel1 = "contributor";
  	static $cd_usuario_nivel2 = "subscriber";
  	 
  	static $DS_usuario_admin = "Administrador";
  	static $DS_usuario_nivel1 = "Nível1";
  	static $DS_usuario_nivel2 = "Nível2";
 
 // ...............................................................
// Construtor
	function __construct () {
        		$this->colecao = array(
				self::$cd_usuario_admin => self::$DS_usuario_admin,
        		self::$cd_usuario_nivel1 => self::$DS_usuario_nivel1,
        		self::$cd_usuario_nivel2 => self::$DS_usuario_nivel2
				);
	}
    
    static function isAdministrador($colecaoAtributos=null){
        return static::isUsuarioPorCodigo(static::$cd_usuario_admin);
    }
        
    static function isUsuarioAutorizadoAvulso(){
    	/*$idUsuarioEduardo = 19;
    	$colecaoAtributos=array($idUsuarioEduardo);
    	return in_array($idUsuario, $colecaoAtributos);*/
    	
    	return isUsuarioPorCaracteristica(dominioUsuarioCaracteristicas::$CD_AUTORIZACAO_NIVEL1);
    }
    
    static function isUsuarioPorCodigo($cdUsuario){
    	$colecaoAtributos=getColecaoPermissaoUsuarioLogado();    	    	 
    	return in_array($cdUsuario, $colecaoAtributos);
    }
    
    /**
     * 
     * @param WP_User $dadosUsuLogado
     * @return boolean
     */
    static function isUsuarioPermissaoIntermediaria($dadosUsuLogado=null){
        if($dadosUsuLogado != null){
            $colecaoAtributos=$dadosUsuLogado->roles();
        }else{
    	   $colecaoAtributos=getColecaoPermissaoUsuarioLogado();
        }
    	return static::isAdministrador() || static::isUsuarioPorCodigo(static::$cd_usuario_nivel1);
    }
    
    static function temPermissaoExcluirHistorico($colecaoAtributos=null){
    	return static::isAdministrador($colecaoAtributos);
    }
    
    static function temPermissaoPorFuncao($pCdFuncao, $pArrayPermissaoUsuario){
    	$retorno = true;
    	if($pCdFuncao != null && $pCdFuncao != ""){
    		$retorno = in_array($pCdFuncao, static::getPermissaoFuncaoTpUsuario($pArrayPermissaoUsuario));
    	}
    	
    	return $retorno;
    }
    
    static function getPermissaoFuncaoTpUsuario($pArrayPermissaoUsuario){ 
    	 
    	$arrayPermissao = array();
    	$arrayPermissao[] = constantes::$CD_FUNCAO_DETALHAR;
    	$arrayPermissao[] = constantes::$CD_FUNCAO_SELECIONAR;
    	
    	$isUserAdmin = static::isAdministrador($pArrayPermissaoUsuario);
    	$isUserAutorizadoAvulso = static::isUsuarioAutorizadoAvulso(); 
    	
    	//dasdas asd sa
    	$isUserNivel1 = in_array(self::$cd_usuario_nivel1, $pArrayPermissaoUsuario);
    	$isUserNivel2 = in_array(self::$cd_usuario_nivel2, $pArrayPermissaoUsuario);
    	
    	if($isUserAdmin || $isUserNivel1 || $isUserNivel2){
    		$arrayPermissao[] = constantes::$CD_FUNCAO_INCLUIR;
    		
    		//echo "user 2";
    	}
    	
    	if($isUserAdmin || $isUserNivel1){
    		$arrayPermissao[] = constantes::$CD_FUNCAO_ALTERAR;
    		$arrayPermissao[] = constantes::$CD_FUNCAO_EXCLUIR;
    		//echo "user 1";
    	}
    	 
    	if($isUserAdmin || $isUserAutorizadoAvulso){
    		$arrayPermissao[] = constantes::$CD_FUNCAO_HISTORICO;
    		
    		if($isUserAdmin){
    			$arrayPermissao[] = constantes::$CD_FUNCAO_TODAS;
    		}
    		//echo "user admin";
    	}   	
    	    	 
    	//var_dump($arrayPermissao);
    	
    	return $arrayPermissao;
    }
    
    static function isFuncaoAcessoListaBrancaVO($vo, $vousuinfo = null){
    	if($vousuinfo == null){
    		$vousuinfo = getVOUsuarioInfoLogado();
    	}    	
    	$incarac = $vousuinfo->inCaracteristicas;
    	return static::isFuncaoAcessoListaBranca($vo, $incarac);
    }
    
    static function isFuncaoAcessoListaBranca($voOUfuncao, $incarac){
    	//$vo = new voUsuarioInfo();
    	if(!isAtributoValido($voOUfuncao)){
    		throw new excecaoAtributoObrigatorio("Nome da função para acesso via lista branca inválido.");
    	}
    	
    	if($voOUfuncao instanceof voentidade){
    		$funcao = $voOUfuncao->getNmTabela();
    	}else{
    		$funcao = $voOUfuncao;
    	}
    	
    	$colecaoListaBranca = dominioUsuarioCaracteristicas::getListaBrancaFuncaoAcesso($incarac);
    	if(isAtributoValido($incarac) && !isColecaoVazia($colecaoListaBranca)){
    		if(!is_array($incarac)){
    			$array = static::getStringCampoSeparadorComoArray($incarac);
    		}else{
    			$array = $incarac;
    		}
    		//procura nas caracteristicas do usu
    		foreach ($array as $carac){
    			$arrayFuncaoListaBranca = $colecaoListaBranca[$carac];
    			if(!isColecaoVazia($arrayFuncaoListaBranca)){
    				//procura nas funcoes da lista
    				foreach ($arrayFuncaoListaBranca as $it_funcao){
    					varDumpAdmin("$funcao == $it_funcao");
    					if($funcao == $it_funcao){
    						return true;
    					}
    				}
    			}
    		}    			
    	}
    	return false;
    }
    
    
 }
?>