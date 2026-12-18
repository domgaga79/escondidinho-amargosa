<?php
session_start();

class Database{
	
	private $host  = 'localhost';
    private $user  = 'SEU_USUARIO';
    private $password   = 'SUA_SENHA';
    private $database  = 'SEU_BANCO'; 
    
    public function getConexao(){		
		$con = new mysqli($this->host, $this->user, $this->password, $this->database);
		if($con->connect_error){
			die("Erro ao conectar ao MySQL: " . $con->connect_error);
		} else {
		    mysqli_set_charset( $con, 'utf8');
		    

			return $con;
		}
    }
}
    
?>