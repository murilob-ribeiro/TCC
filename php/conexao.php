<?php
class BancodeDados{
private $host = "localhost"; //o banco roda no meu pc
private $usuario = "root"; //usuario do mysql
private $senha = ""; //senha do xampp/wampp (nao tem senha)
private $banco = "brecho"; //nome do banco de dados
public $con;

#função que usa os dados de acesso definidos acima para conectar ao banco; se falhar, exibe mensagem de erro e interrompe a execução
function conecta(){
 $this->con = new mysqli($this->host,$this->usuario,$this->senha,$this->banco);
    if(!$this->con){
        die("erro na conexão");
}
}
#cria funcao fechar, fechando a conexao com mysql, sem necessidade de usar return para fechar o codigo
        function fechar(){
            mysqli_close($this->con);
        }
}
?> 

