<?php 

class Conexao{
    
    public static function LigarConexao(){

        //DADOS DE CONEXAO

        $host       = getenv('DB_HOST') ?: "localhost";
        $username   = getenv('DB_USERNAME') ?: "root";
        $password   = getenv('DB_PASSWORD') ?: "";
        $dbname     = getenv('DB_DATABASE') ?: "db_barista";

        try{

            //referencia da classe do php que trabalha com dados do objeto - DENTRO DO () É O DRIVE DE CONEXAO, NOME DO BANCO, SENHA E OPCAO DO BANCO
            $pdo = new PDO("mysql:host=$host;dbname=$dbname; charset=utf8", $username, $password); 

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        }catch(PDOException $e){

            echo "ERRO de conexão" . $e->getMessage();
        }

        
    }

}

?>
