<?php
class BancodeDados{
private $host = "localhost"; //o banco roda no meu pc
private $usuario = "root"; //usuario do mysql e xampp
private $senha = ""; //senha do xampp (nao tem senha)
private $banco = ""; //meu BD
public $con;
    
function conecta(){
 $this->con = mysqli($this->host,$this->usuario,$this->senha,$this->banco);
    if(!$this->con){
        die("erro na conexão");
}
}
        function fechar(){
            msqli_close($this->con);
            return;
        }
}
?> 

