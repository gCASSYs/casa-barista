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
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            return $pdo;

        }catch(PDOException $e){

            error_log($e->getMessage());
            throw new RuntimeException('Não foi possível conectar ao banco de dados.', 0, $e);
        }

        
    }

}

?>
