<?php
class DB
{
    protected  $dbType;
    protected  $dbName;
    protected  $host;
    protected  $userName;
    protected  $password;
    protected  $connection;

    private static $instance = null;



    private function __construct($dbType, $dbName, $host, $password, $userName)
    {
        $this->dbName = $dbName;
        $this->dbType = $dbType;
        $this->host = $host;
        $this->password = $password;
        $this->userName = $userName;
        $this->connection = new PDO("$this->dbType:host=$this->host;dbname=$this->dbName", $this->userName, $this->password);
    }

    // singleton desgin patern (to insure that just one instance of db is created)
    public static function getInctance(){
        if(self::$instance == null){
            
            self::$instance =  new DB(dbType: "mysql", userName: "root", password: "", dbName: "iti", host: "localhost");
            return self::$instance;
        }
        return $instance;
    }

    // get all users 
    function index($table)
    {
        try {
            $query = "select * from $table";

            $sqlQuery = $this->connection->prepare($query);


            $sqlQuery->execute();
            $result = $sqlQuery->fetchAll(PDO::FETCH_ASSOC);

            if ($result) {
                return $result;
            } else {
                echo "Empty Data";
            }
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }
    // show single user
    function show($table, $id)
    {
        try {
            $query = "select * from $table where id=:id";
            $sqlQuery = $this->connection->prepare($query);
            $sqlQuery->execute([
                ':id' => $id
            ]);
            $result = $sqlQuery->fetchAll(PDO::FETCH_ASSOC);

            if ($result) {
                return $result;
            } else {
                echo "Empty Data";
            }
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }
    // delete user

    function delete ($table, $id)
    {
         try {
            $query = "delete from $table where id=:id";
            $sqlQuery = $this->connection->prepare($query);
            $result=$sqlQuery->execute([
                ':id' => $id
            ]);
          

            if ($result) {
                return "deleted successfully";
            } else {
                echo "check your data";
            }
        } catch (PDOException $e) {
            $e->getMessage();
        }

    }


    function create ($table,$data)
    {
        try{
            $dataKeys=array_keys($data); 
            $dataKeysString=implode(',', $dataKeys); 
            $dataValues=array_values($data);
            $dataValuesString=":" . implode(", :",$dataKeys);     
        
            $query ="insert into $table ($dataKeysString) values($dataValuesString)";
            $sqlQuery = $this->connection->prepare($query);
            $sqlQuery->execute($data);
        }catch(PDOException $e){
            echo $e->getMessage;
        }

    }

    function update ($table,$data, $id)
    {
        try{
            $dataKeys=array_keys($data); 
            $dataKeysString=implode(',', array_map(fn($k) => "$k = :$k" , array_keys($data))); 

            $query ="update $table set $dataKeysString where id= :id";
            $data['id'] = $id;
            $sqlQuery = $this->connection->prepare($query);
            $sqlQuery->execute($data);
        }catch(PDOException $e){
            echo $e->getMessage;
        }
    }

}

$database = DB::getInctance();
var_dump($database);
