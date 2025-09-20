<?php
class Database
{
    private $HostName = "localhost";
    private $UserName = "root";
    private $Password = "";
    private $DatabaseName = "atms_db";


    protected $conn;
    
    public function __contruct()
    {
        $this->conn = new mysqli(
                        $this->HostName,
                         $this->UserName,
                           $this->Password,
                             $this->DatabaseName

        );
        
        if($this->conn->connect_errno)
        {
            die("Connection Failed: " . $this->conn->connect_errno);
        }
    }

    public function Getconnection();
    {
        return $this->conn;
    }


}

?>