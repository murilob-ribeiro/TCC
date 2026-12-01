<?php
//estabelece a conexão entre o php e o banco de dados
class BancodeDados{
private $host = "localhost:3306"; //o banco roda no meu pc
private $usuario = "root"; //usuario do mysql
private $senha = ""; //senha do xampp/wampp (nao tem senha)
private $banco = "brecho"; //nome do banco de dados
public $con;
    
function conecta(){
 $this->con = new mysqli($this->host,$this->usuario,$this->senha,$this->banco);
    if(!$this->con){
        die("erro na conexão");
}
}
function fechar(){
    mysqli_close($this->con);
    return;
}
}

