<?php
/**
 * Define uma classe de exceção
 */
class excecaoArquivoInexistente extends excecaoGenerica
{
    // Redefine a exceção de forma que a mensagem não seja opcional
    public function __construct($message = "Arquivo Inexistente.", Exception $previous = null, $voentidade=null) {
        // código
        
        // garante que tudo está corretamente inicializado
        parent::__construct($message, excecaoGenerica::$CD_EXCECAO_ARQUIVO_INEXISTENTE , $previous, $voentidade);
    }
    
}
?>