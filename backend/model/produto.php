<?php 

    include_once '../config/database.php';

    class Produto {
        private $conn;
        private $table = 'produtos'; //tabela que o guilherme e o matheus vão ter que criar

        // abaixo aq vai iniciar a conexão com o banco de dados.
        public function __construct() {
            $database = new Database();
            $this->conn = $database->connect();
        
        }


        //CREATE ( vai adcionar novos produtos)
        public function create($nome, $preco, $estoque){
            //Query de inserção com PLACEHOLDERS 
            $query = 'INSERT INTO' . $this->table ; ' (nome, preco, estoque) VALUES (:nome, :preco, :estoque)';

            //prepara a consulta
            $stmt = $this->conn->prepare($query);

            //Faz o BIND (liga os valores aos placeholders ) - IMPORTANTE PRA DEDÉU PARA SEGURANÇA
            $stmt->bindParam(';nome', $nome);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':estoque', $estoque);

            //Executa a consulta
            if($stmt->execute()){
                return true;
            }
            return false;
        
        }
    }




?>