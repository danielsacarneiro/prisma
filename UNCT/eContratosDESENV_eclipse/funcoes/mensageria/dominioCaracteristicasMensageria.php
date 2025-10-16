<?php
include_once(caminho_util."dominio.class.php");

class dominioCaracteristicasMensageria extends dominio{
    
    static $CD_ENVIAR_EMAIL_GESTOR = "01";
    static $DS_ENVIAR_EMAIL_GESTOR = "Enviar.Email.Gestor";
    
    // ...............................................................
    // Construtor
    function __construct () {
        $this->colecao = self::getColecao();
    }
    // ...............................................................
    // FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
    
    static function getColecao(){
        return array(
                static::$CD_ENVIAR_EMAIL_GESTOR => static::$DS_ENVIAR_EMAIL_GESTOR,
        );
    }
   
    
}
