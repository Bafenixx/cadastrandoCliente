<?php
    namespace Projeto\DAO;

    class Conexao{
        function conectar(){
            try{
                $conn = mysqli_connect('localhost',
                                       'root',
                                       '',
                                       'projetoCliente');
                //Validação
                if($conn){
                    echo "<br> Conectado com sucesso!";
                    return $conn;
                }
                echo "Algo deu errado!";
            }
            catch(Exception $erro){
                return "Algo deu errado!<br><br> $erro";
            }
        }// Fim do método conectar
    }// Fim da classe 
    
    //APENAS PARA TESTE
    //$conexao = new Conexao(); 
    //$conexao->conectar();//Chamandao um método
?>