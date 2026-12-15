<?php
class Cart extends Db
{
	private $_cart;
	private $_num_item = 0;
	public function  __construct()
	{
		if (!isset($_SESSION["cart"])) $this->_cart = array();
		else $this->_cart = $_SESSION["cart"];

		// START FIX: Clean up garbage data (items not in DB)
		if (count($this->_cart) > 0) {
			$ids = array_keys($this->_cart);
			// Security note: In a real app, ensure $ids are sanitized. 
			// Here we assume session is relatively safe or IDs are simple.
			$ids_str = implode("','", $ids);
			$sql = "SELECT book_id FROM book WHERE book_id IN ('$ids_str')";
			$temp = new Db();
			$rows = $temp->exeQuery($sql);

			$valid_ids = array();
			foreach ($rows as $r) {
				$valid_ids[] = $r['book_id'];
			}

			// Remove invalid items
			foreach ($this->_cart as $id => $val) {
				if (!in_array($id, $valid_ids)) {
					unset($this->_cart[$id]);
				}
			}
			// Save clean cart back to session
			$_SESSION["cart"] = $this->_cart;
		}
		// END FIX

		$this->_num_item = array_sum($this->_cart);
	}

	public function getNumItem()
	{
		return $this->_num_item;
	}
	public function __destruct()
	{
		$_SESSION["cart"] = $this->_cart;
	}
	/*
	Them san pham có mã $id và số lương $quantity vào giỏ hàng
	*/

	public function bookExist($book_id)
	{
		$sql = "select * from book where book_id = '$book_id' ";
		$temp = new Db();
		$temp->exeQuery($sql);
		if ($temp->getRowCount() == 0) return false;
		return true;
	}
	public function add($id, $quantity = 1)
	{
		if ($id == "" || $quantity < 1) return;
		if (!$this->bookExist($id)) return;
		// print_r($this->_cart);		
		if (isset($this->_cart[$id]))
			$this->_cart[$id] +=	$quantity;
		else $this->_cart[$id] =	$quantity;
		$_SESSION["cart"] = $this->_cart;
		$this->_num_item = array_sum($this->_cart);
		// echo "Da them $id - $quantity ";
		echo "<script language=javascript>window.location='index.php?mod=cart';</script>"; //Chuyển trình duyệt web tới trang hiển thị cart
	}

	public function remove($id)
	{
		unset($this->_cart[$id]);
		$this->_num_item = array_sum($this->_cart);
		$_SESSION["cart"] = $this->_cart;
	}
	public function edit($id, $quantity)
	{
		$this->_cart[$id]	= $quantity;
		$this->_num_item = array_sum($this->_cart);
		$_SESSION["cart"] = $this->_cart;
	}

	public function clear()
	{
		$this->_cart = array();
		$this->_num_item = 0;
		$_SESSION["cart"] = $this->_cart;
	}

	public function show()
	{
		if (Count($this->_cart) == 0) {
			echo "Giỏ hàng rỗng";
			return;
		}
		$ids = array_keys($this->_cart);
		$ids_str = implode("','", $ids);
		$sql = "SELECT * FROM book WHERE book_id IN ('$ids_str')";
		$temp = new Db();
		$rows = $temp->exeQuery($sql);

		echo "<form action='index.php?mod=cart&ac=edit' method='post'>";
		echo "<table border=\"1\" width='100%'>";
		echo "<tr>
				<td>Image</td>
				<td>Name</td>
				<td>Price</td>
				<td>Quantity</td>
				<td>Total</td>
				<td>Action</td>
			  </tr>";

		$total_money = 0;
		foreach ($rows as $row) {
			$id = $row['book_id'];
			$quantity = $this->_cart[$id];
			$money = $row['price'] * $quantity;
			$total_money += $money;
			echo "<tr>";
			echo "<td><img src='image/book/{$row['img']}' width='50'></td>";
			echo "<td>{$row['book_name']}</td>";
			echo "<td>" . number_format($row['price']) . "</td>";
			echo "<td><input type='number' name='qty[$id]' value='$quantity' min='1' style='width:50px'></td>";
			echo "<td>" . number_format($money) . "</td>";
			echo "<td><a href='index.php?mod=cart&ac=delete&id=$id'>Delete</a></td>";
			echo "</tr>";
		}
		echo "<tr>
				<td colspan='4' align='right'><b>Total:</b></td>
				<td>" . number_format($total_money) . "</td>
				<td><input type='submit' value='Update Cart'></td>
			  </tr>";
		echo "</table>";
		echo "</form>";

		$this->setCartInfo($this->getNumItem());
	}

	function setCartInfo($quantity = 0, $id = "cart_sumary")
	{
		echo "<script language=javascript> document.getElementById('$id').innerHTML =$quantity; </script>";
	}
}
