<?php
include_once ("../../config_lib.php");
include_once (caminho_funcoes . "proc_licitatorio/biblioteca_htmlProcLicitatorio.php");

$chave = @$_GET ["chave"];
echo getDadosCampoPL($chave);
