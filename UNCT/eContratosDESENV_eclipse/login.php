<<<<<<< HEAD
<?php 
include_once ("../../wp-config.php"); 

$funcao = @$_GET["funcao"]; 

if ($funcao == "O") { 
    wp_logout(); 
    // Usamos o header nativo do PHP para garantir que o redirecionamento funcione fora do WP
    header("Location: index.php");
    exit; 
} else if (!is_user_logged_in()) { 
    // Sem echo aqui para não quebrar o auth_redirect()
    auth_redirect(); 
    exit;            
} else { 
    // Usuário está logado: removemos o echo "usuario logado" 
    // e fazemos o redirecionamento direto e limpo para a index.php da mesma pasta
    //header("Location: index.php");
	header("Location: index.php?funcao=$funcao",TRUE,307);
    exit; // Interrompe o script imediatamente*/	
	
}
=======
<?php
include_once ("../../wp-config.php");

$funcao = @$_GET["funcao"];    

//redireciona o user para o login se n tiver logado
if($funcao == "O"){
    wp_logout(); 
}else{
    if(!is_user_logged_in()){
        echo "usuario nao logado <br>";
        auth_redirect();
    }else{
        echo "usuario logado <br>"; 
    }
}

wp_safe_redirect("index.php");

?>
>>>>>>> refs/remotes/econti/principal
