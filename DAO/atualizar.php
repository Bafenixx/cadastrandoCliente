<?php 
    namespace Projeto\DAO;
    require_once('Conexao.php');

    Class Atualizar{
        function atualizarCliente(Conexao $conexao, int $codigo, string $campo, string $novoDado){
            try{
                $conn = $conexao->conectar(); // Abrir o acesso ao BD
                $sql  = "update cliente set $campo = '$novoDado' where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql); //Executando o comando
                //Fechar a conexao com banco
                mysqli_close($conn);
                //Aviso para o usuário se o dado foi colocado na tabela
                if($result){
                    return "<br><br>Atualizado com sucesso!";
                }
                return "<br><br>Não atualizado!";
            }catch(Exception $erro){
                echo $erro;
            }
        }//Fim do Atualizar
    }//Fim da classe
?>