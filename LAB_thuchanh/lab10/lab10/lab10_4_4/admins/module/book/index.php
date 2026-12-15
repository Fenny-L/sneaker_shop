<?php
$group = Utils::getIndex("group", "book");

//cho xu ly table category
if ($group == "cat") {
	$category = new Category();
	$ac = Utils::getIndex("ac", "catShow");
	if ($ac != "delete")
		include ROOT . "/admins/module/book/catedit.php"; //Insert form edit or add new

	if ($ac == "catShow")
		include ROOT . "/admins/module/book/catshow.php";

	if ($ac == "delete") {
		//xu ly xoa	
		$n = $category->delete(Utils::getIndex("id"));
?>
		<script language="javascript">
			alert("Đã xóa <?php echo $n; ?> category!");
			window.location = "index.php?mod=book&group=cat";
		</script>
	<?php
	}
	if ($ac == "saveEdit") {
		//xu ly edit -> and redirect to index.php -> mod-> action	
		$n = $category->saveEdit();
	?>
		<script language="javascript">
			alert("Đã sửa <?php echo $n; ?> category!");
			window.location = "index.php?mod=book&group=cat";
		</script>
	<?php
	}
	if ($ac == "saveAdd") {
		//xu ly edit -> and redirect to index.php -> mod-> action	
		$n = $category->saveAddNew();
	?>
		<script language="javascript">
			alert("Da them <?php echo $n; ?> category!");
			window.location = "index.php?mod=book&group=cat";
		</script>
	<?php
	}
}
if ($group == "book") {
	$book = new Book();
	$ac = Utils::getIndex("ac", "bookShow");

	if ($ac == "bookShow") {
		include ROOT . "/admins/module/book/bookedit.php";
		include ROOT . "/admins/module/book/bookshow.php";
	}

	if ($ac == "add" || $ac == "edit")
		include ROOT . "/admins/module/book/bookedit.php";

	if ($ac == "saveAdd") {
		$n = $book->saveAddNew(); // Need to ensure Book class has this method
	?>
		<script language="javascript">
			alert("Đã thêm sách thành công!");
			window.location = "index.php?mod=book";
		</script>
	<?php
	}

	if ($ac == "saveEdit") {
		$n = $book->saveEdit(); // Need to ensure Book class has this method
	?>
		<script language="javascript">
			alert("Đã cập nhật sách thành công!");
			window.location = "index.php?mod=book";
		</script>
	<?php
	}
}

if ($group == "pub") {
	$publisher = new Publisher();
	$ac = Utils::getIndex("ac", "pubShow");

	if ($ac == "add" || $ac == "edit")
		include ROOT . "/admins/module/book/pubedit.php";

	if ($ac == "pubShow") {
		include ROOT . "/admins/module/book/pubedit.php";
		include ROOT . "/admins/module/book/pubshow.php";
	}

	if ($ac == "saveAdd") {
		$n = $publisher->saveAddNew();
	?>
		<script language="javascript">
			alert("Đã thêm NXB thành công!");
			window.location = "index.php?mod=book&group=pub";
		</script>
	<?php
	}

	if ($ac == "saveEdit") {
		$n = $publisher->saveEdit();
	?>
		<script language="javascript">
			alert("Đã sửa NXB thành công!");
			window.location = "index.php?mod=book&group=pub";
		</script>
	<?php
	}

	if ($ac == "delete") {
		$n = $publisher->delete(Utils::getIndex("id"));
	?>
		<script language="javascript">
			alert("Đã xóa NXB thành công!");
			window.location = "index.php?mod=book&group=pub";
		</script>
<?php
	}
}
