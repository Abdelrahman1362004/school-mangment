<?php
class connect {
    private const host_name = "localhost"; 
    private const user_name = "root";
    private const password  = '';
    private const db        = 'school_mangment';

    private $conn;

    public function __construct() {
        $this->conn = mysqli_connect(
            self::host_name,
            self::user_name,
            self::password,
            self::db
        );

        if (!$this->conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    }

    // إدراج بيانات
    public function insert(array $post, string $tableName = 'user_info'): bool {
        $columns = [];
        $values = [];

        foreach($post as $key => $value){
            $columns[] = "`$key`";
            $values[] = "'" . $this->conn->real_escape_string($value) . "'";
        }

        $columnsString = implode(",", $columns);
        $valuesString = implode(",", $values);

        $query = "INSERT INTO `$tableName` ($columnsString) VALUES($valuesString)";
        return $this->conn->query($query) ? true : false;
    }

    // اختيار كل البيانات
    public function select(string $tableName = 'user_info') {
        $s = "SELECT * FROM `$tableName`";
        $rows = $this->conn->query($s);

        if ($rows && $rows->num_rows > 0) {
            return $rows->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    // اختيار سجل واحد
    public function selectOne(int $id, string $tableName = 'user_info') {
        $s = "SELECT * FROM `$tableName` WHERE id = " . intval($id) . " LIMIT 1";
        $row = $this->conn->query($s);
        if ($row && $row->num_rows > 0) {
            return $row->fetch_assoc();
        }
        return [];
    }

    // تحديث
    public function update(array $post, int $id, string $tableName = 'user_info'): bool {
        $fields = [];
        foreach($post as $key => $value){
            $fields[] = "`$key`='" . $this->conn->real_escape_string($value) . "'";
        }
        $fieldsString = implode(',', $fields);

        $s = "UPDATE `$tableName` SET $fieldsString WHERE id=" . intval($id);
        return $this->conn->query($s) ? true : false;
    }

    // تسجيل الدخول
    public function login(string $username, string $password) {
        $s = "SELECT * FROM user_info WHERE user_name = '" . 
              $this->conn->real_escape_string($username) . 
             "' AND password = '" . 
              $this->conn->real_escape_string($password) . "' LIMIT 1";

        $result = $this->conn->query($s); 

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return [];
    }

    // حذف
    public function delete(int $id, string $tableName = 'user_info'): bool {
        $s = "DELETE FROM `$tableName` WHERE id=" . intval($id);
        return $this->conn->query($s) ? true : false;
    }
}
?>
