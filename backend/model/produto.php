<?php 


    
    class Produto {
        private $conn;
        private $table = 'produtos'; //tabela que o guilherme e o matheus vão ter que criar
        
        // abaixo aq vai iniciar a conexão com o banco de dados.
        public function __construct() {
            require('../config/database.php');
            $this->conn = $db;
        
        }


        //CREATE ( vai adcionar novos produtos)
        public function create($nome, $preco, $estoque){
            //Query de inserção com PLACEHOLDERS 
            $query = 'INSERT INTO' . $this->table ; ' (nome, preco, estoque) VALUES (:nome, :preco, :estoque)';

            //prepara a consulta
            $stmt = $this->conn->prepare($query);

            //Faz o BIND (liga os valores aos placeholders ) - IMPORTANTE PRA DEDÉU PARA SEGURANÇA
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':estoque', $estoque);
            
            //Executa a consulta
            if($stmt->execute()){
                return true;
            }
            return false;
        
        }

        public function delete($id){
            $squery = 'SELECT * FROM'. $this->conn . 'WHERE produtoID = :id';
            $sstmt = $this->conn->prepare($squery);
            $sstmt -> bindParam(':id',$id);
            $sres = $sstmt -> execute();
            
            

            $query = 'DELETE FROM' . $this -> conn . 'WHERE produtoID = :id';
            $stmt = $this->conn->prepare($query);
            $stmt -> bindParam(':id', $id);
            if($stmt -> execute()){
                return true;
            }
            return false;

        }
    }




?>