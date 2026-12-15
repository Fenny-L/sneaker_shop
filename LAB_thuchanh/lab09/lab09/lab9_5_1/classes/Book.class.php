<?php
class Book extends Db
{
	public function getRand($n)
	{
		$sql = "select book_id, book_name, img from book order by rand() limit 0, $n ";
		return $this->exeQuery($sql);
	}


	public function delete($book_id) {}

	public function getDetail($book_id)
	{
		$sql = "select * from book where book_id=:book_id ";
		$arr = array(":book_id" => $book_id);
		$data = $this->exeQuery($sql, $arr);
		if (count($data) > 0) return $data[0];
		return array();
	}

	public function search($criteria, $page = 1, $limit = 10)
	{
		$sql = "select * from book where 1=1 ";
		$arr = array();

		if (!empty($criteria['book_name'])) {
			$sql .= " and book_name like :book_name ";
			$arr[':book_name'] = "%" . $criteria['book_name'] . "%";
		}

		if (isset($criteria['cat_id']) && $criteria['cat_id'] != 'all') {
			$sql .= " and cat_id = :cat_id ";
			$arr[':cat_id'] = $criteria['cat_id'];
		}

		if (isset($criteria['pub_id']) && $criteria['pub_id'] != 'all') {
			$sql .= " and pub_id = :pub_id ";
			$arr[':pub_id'] = $criteria['pub_id'];
		}

		if (!empty($criteria['min_price'])) {
			$sql .= " and price >= :min_price ";
			$arr[':min_price'] = $criteria['min_price'];
		}

		if (!empty($criteria['max_price'])) {
			$sql .= " and price <= :max_price ";
			$arr[':max_price'] = $criteria['max_price'];
		}

		$start = ($page - 1) * $limit;
		$sql .= " limit $start, $limit";

		return $this->exeQuery($sql, $arr);
	}

	public function getSearchCount($criteria)
	{
		$sql = "select count(*) as cnt from book where 1=1 ";
		$arr = array();

		if (!empty($criteria['book_name'])) {
			$sql .= " and book_name like :book_name ";
			$arr[':book_name'] = "%" . $criteria['book_name'] . "%";
		}

		if (isset($criteria['cat_id']) && $criteria['cat_id'] != 'all') {
			$sql .= " and cat_id = :cat_id ";
			$arr[':cat_id'] = $criteria['cat_id'];
		}

		if (isset($criteria['pub_id']) && $criteria['pub_id'] != 'all') {
			$sql .= " and pub_id = :pub_id ";
			$arr[':pub_id'] = $criteria['pub_id'];
		}

		if (!empty($criteria['min_price'])) {
			$sql .= " and price >= :min_price ";
			$arr[':min_price'] = $criteria['min_price'];
		}

		if (!empty($criteria['max_price'])) {
			$sql .= " and price <= :max_price ";
			$arr[':max_price'] = $criteria['max_price'];
		}

		$res = $this->exeQuery($sql, $arr);
		return $res[0]['cnt'];
	}
}
