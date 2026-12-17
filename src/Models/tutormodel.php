<?php

use LDAP\Result;

require_once __DIR__ . '/../../Config/DBConnection.php';

class tutormodel extends DBConnection
{

    public function fetch()
    {
        $data = null;


        $query = "SELECT * FROM registerform";

        if ($sql = $this->conn->query($query)) {
            while ($rows = mysqli_fetch_assoc($sql)) {
                $data[] = $rows;
            }
        }
        return $data;
    }

    public function insertTutor($snumber, $name, $address, $email, $doe)
    {
        $query = 'INSERT  INTO registerform (snum, name, address, email, DOE) VALUES (?, ?, ?, ?, ?)';

        if ($stat = $this->conn->prepare($query)) {
            $stat->bind_Param('sssss', $snumber, $name, $address, $email, $doe);
            $stat->execute();
            $stat->close();
        } else {
            echo 'Error Preparing Statements:' . $this->conn->error;
        }
    }

    public function deleteTutor($snum)
    {
        $query = "DELETE FROM registerform WHERE snum = ?";
        
        if ($stat = $this->conn->prepare($query)) {
            $stat->bind_param("s", $snum);
            $result = $stat->execute();
            $stat->close();
            return $result;
        }
        return false;
    }
}
