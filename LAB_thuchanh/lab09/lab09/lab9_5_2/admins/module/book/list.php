<h3>Book Management</h3>
<div style="margin-bottom: 20px;">
    <form action="index.php" method="get">
        <input type="hidden" name="mod" value="book">
        <input type="hidden" name="ac" value="list">
        Search: <input type="text" name="search_name" value="<?php echo isset($search_name) ? $search_name : ''; ?>" placeholder="Book Name">
        <select name="search_cat">
            <option value="">-- Category --</option>
            <?php foreach ($cats as $c) {
                $sel = (isset($search_cat) && $c['cat_id'] == $search_cat) ? "selected" : "";
                echo "<option value='{$c['cat_id']}' $sel>{$c['cat_name']}</option>";
            } ?>
        </select>
        <select name="search_pub">
            <option value="">-- Publisher --</option>
            <?php foreach ($pubs as $p) {
                $sel = (isset($search_pub) && $p['pub_id'] == $search_pub) ? "selected" : "";
                echo "<option value='{$p['pub_id']}' $sel>{$p['pub_name']}</option>";
            } ?>
        </select>
        <input type="submit" value="Search">
        <a href="index.php?mod=book&ac=add"><button type="button">Add New Book</button></a>
    </form>
</div>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Publisher</th>
        <th>Action</th>
    </tr>
    <?php foreach ($books as $b) { ?>
        <tr>
            <td><?php echo $b['book_id']; ?></td>
            <td><img src="../image/book/<?php echo $b['img']; ?>" width="50"></td>
            <td><?php echo $b['book_name']; ?></td>
            <td><?php echo number_format($b['price']); ?></td>
            <td><?php echo $b['cat_name']; ?></td>
            <td><?php echo $b['pub_name']; ?></td>
            <td>
                <a href="index.php?mod=book&ac=edit&id=<?php echo $b['book_id']; ?>">Edit</a> |
                <a href="index.php?mod=book&ac=delete&id=<?php echo $b['book_id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>