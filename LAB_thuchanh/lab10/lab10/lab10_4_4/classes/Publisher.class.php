<?php
class Publisher extends Db
{
    public function getAll()
    {
        return $this->exeQuery("select * from publisher");
    }

    public function getById($pub_id)
    {
        $sql = "select * from publisher where pub_id=:pub_id ";
        $arr = array(":pub_id" => $pub_id);
        $data = $this->exeQuery($sql, $arr);
        if (count($data) > 0) return $data[0];
        else return array();
    }

    public function delete($pub_id)
    {
        $sql = "delete from publisher where pub_id=:pub_id ";
        $arr = array(":pub_id" => $pub_id);
        return $this->exeNoneQuery($sql, $arr);
    }

    public function saveAddNew()
    {
        $pub_id = $_POST["pub_id"];
        $pub_name = $_POST["pub_name"];
        $sql = "insert into publisher(pub_id, pub_name) values(:pub_id, :pub_name)";
        $arr = array(":pub_id" => $pub_id, ":pub_name" => $pub_name);
        return $this->exeNoneQuery($sql, $arr);
    }

    public function saveEdit()
    {
        $pub_id = $_POST["pub_id"];
        $pub_name = $_POST["pub_name"];
        $sql = "update publisher set pub_name=:pub_name where pub_id=:pub_id ";
        $arr = array(":pub_name" => $pub_name, ":pub_id" => $pub_id);
        return $this->exeNoneQuery($sql, $arr);
    }
}
