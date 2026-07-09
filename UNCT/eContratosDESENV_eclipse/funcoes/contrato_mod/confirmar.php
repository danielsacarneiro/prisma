<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");

inicioComValidacaoUsuario(true);

/*$funcao = @$_POST["funcao"];
$isExclusaoVarios = $funcao == constantes::$CD_FUNCAO_EXCLUIR_VARIOS;*/

$vo = new voContratoModificacao();
$vo->getDadosFormulario();
/*putObjetoSessao("vo", $vo);
header("Location: ../confirmar.php?class=".$vo->getNmClassProcesso(),TRUE,307);*/
redirecionarConfirmarVO($vo)
?>