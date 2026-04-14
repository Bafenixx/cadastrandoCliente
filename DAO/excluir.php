<?php 
    namespace Projeto\DAO;
    require_once('Conexao.php');

    Class Excluir{
        function excluirCliente(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar(); // Abrir o acesso ao BD
                $sql  = "delete from cliente where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql); //Executando o comando
                //Fechar a conexao com banco
                mysqli_close($conn);
                //Aviso para o usuário se o dado foi colocado na tabela
                if($result){
                    return "<br><br>Excluido com sucesso!";
                }
                return "<br><br>Não excluido!";
            }catch(Exception $erro){
                echo $erro;
            }
        }//Fim do Atualizar
    }//Fim da classe
?>