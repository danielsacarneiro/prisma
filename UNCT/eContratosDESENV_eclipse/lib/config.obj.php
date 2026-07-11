<?php
// .................................................................................................................
// Classe classConfig

Class config {
    STATIC $PASS = "dba@econti";
    STATIC $USU = "dbaprisma";
        var $db;
        var $login;
        var $senha;
        var $odbc;
        var $driver;
        var $servidor;
		var $cDb;
          // ...............................................................
         // Construtor

      function __construct() {
                 $this->db        = "db_demoeconti";
                 $this->login     = static::$USU;
                 $this->senha     = static::$PASS;
                 $this->odbc      = "";
                 $this->driver    = "";
                 $this->servidor  = "mysql.prisma.inf.br";
      }
		
}

?>