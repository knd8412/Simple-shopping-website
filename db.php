<?php
date_default_timezone_set("Asia/Tehran");
class db{
    private static $instance = null;
    private $conn = "";    

    private function __construct($host, $username, $password, $db){
        if($db != ""){            
            $db = ";dbname=$db";
        }else{
            $db = "";
        }
        $this->conn = new PDO("mysql:host={$host}{$db}", $username, $password);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);        
        return $this->conn;
    }
    public static function connect($host = "localhost" , $username = "root" , $password = "" , $db = ""){
        if(self::$instance == null){
            self::$instance = new db($host, $username , $password , $db);            
        }
        return self::$instance;
    }

    public function getConnection(){
        return $this->conn;
    }

    public function close(){
        $this->conn->close();
    }

    public function exe($sql){
        try{
            return $this->conn->query($sql);
        }catch(PDOException $e){
            $err = $e->getMessage();        
            $err = str_replace("'","",$err);            
            echo "<script>";
            echo "console.log('$err');";
            echo "</script>";
        }
    }

    public function insert($sql){
        try{
            $this->conn->query($sql);
            return $this->conn->lastInsertId();
        }catch(PDOException $e){
            if($e->getCode() == 23000){
                return "duplicate";
            }
            $err = $e->getMessage();
            $err = str_replace("'","",$err);            
            echo "<script>";
            echo "console.log('$err');";
            echo "</script>";
        }
    }
    public function select($sql){
        try{
            $result = $this->conn->query($sql);
            $result->setFetchMode(PDO::FETCH_ASSOC);
            $resultSet = $result->fetchAll();
            return $resultSet;
        }catch(PDOException $e){
            $err = $e->getMessage();        
//            $err = str_replace("'","",$err);
            echo "<script>";
            echo "console.log(`$err``);";
            echo "</script>";
        }
    }
    public function first($sql){
        try{
            $result = $this->conn->query($sql);
            $result->setFetchMode(PDO::FETCH_ASSOC);
            $resultSet = $result->fetchAll();
            return (isset($resultSet[0])) == true ? $resultSet[0] : array();
        }catch(PDOException $e){
            $err = $e->getMessage();        
            $err = str_replace("'","",$err);            
            echo "<script>";
            echo "console.log('$err');";
            echo "</script>";
        }
    }

    public function update($sql){
        try{
            $result = $this->conn->query($sql);           
            if($result->rowCount() > 0){
                return true;
            }else{
                return false;
            }
        }catch(PDOException $e){
            $err = $e->getMessage();        
            $err = str_replace("'","",$err);            
            echo "<script>";
            echo "console.log('$err');";
            echo "</script>";
        }
    }
}

?>
