<?php
class DBController {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "cpo";
    private $conn;

    function __construct() {
        if($_SERVER['SERVER_NAME']=="www.dev.commonprayeronline.com"||$_SERVER['SERVER_NAME']=="dev.commonprayeronline.com"){
            $this->host = "chi200";
            $this->user = "commonp1_cpo_new";
            $this->password = "H(6P%rH6.(@K";
            $this->database = "commonp1_cpo_new";
        }

        $this->conn = $this->connectDB();
    }

    function connectDB() {
        $conn = mysqli_connect($this->host,$this->user,$this->password,$this->database);
        return $conn;
    }

    function checkValue($value) {
        $value=mysqli_real_escape_string($this->conn, $value);
        return $value;
    }

    function runQuery($query) {
        $result = mysqli_query($this->conn,$query);
        while($row=mysqli_fetch_assoc($result)) {
            $resultset[] = $row;
        }
        if(!empty($resultset))
            return $resultset;
    }

    function insertQuery($query) {
        $result = mysqli_query($this->conn,$query);
        return $result;
    }

    function numRows($query) {
        $result  = mysqli_query($this->conn,$query);
        $rowcount = mysqli_num_rows($result);
        return $rowcount;
    }
}
