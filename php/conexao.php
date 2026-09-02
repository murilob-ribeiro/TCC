<?php
class BancodeDados{
private $host = "localhost"; //o banco roda no meu pc
private $usuario = "root"; //usuario do mysql
private $senha = ""; //senha do xampp/wampp (nao tem senha)
private $banco = "brecho"; //nome do banco de dados
public $con;

#cria funcao chamando os dados no banco para conectar no mysql, caso nao consiga exibe a mensagem erro na conexao
function conecta(){
 $this->con = new mysqli($this->host,$this->usuario,$this->senha,$this->banco);
    if(!$this->con){
        die("erro na conexão");
}
}
#cria funcao fechar, fechando a conexao com mysql
        function fechar(){
            mysqli_close($this->con);
            return;
        }
}
?> 

