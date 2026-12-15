<h3><?php echo $task; ?> Book</h3>
<form action="index.php?mod=book&ac=<?php echo ($task == 'Add') ? 'do_add' : 'do_edit'; ?>" method="post" enctype="multipart/form-data">
    <?php if ($task == 'Edit') { ?>
        <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
    <?php } ?>

    <div class="form-group">
        <label>Book ID:</label>
        <?php if ($task == 'Add') { ?>
            <input type="text" name="book_id" required>
        <?php } else { ?>
            <strong><?php echo $row['book_id']; ?></strong>
        <?php } ?>
    </div>

    <div class="form-group">
        <label>Name:</label>
        <input type="text" name="book_name" value="<?php echo isset($row) ? $row['book_name'] : ''; ?>" required>
    </div>

    <div class="form-group">
        <label>Price:</label>
        <input type="number" name="price" value="<?php echo isset($row) ? $row['price'] : ''; ?>" required>
    </div>

    <div class="form-group">
        <label>Category:</label>
        <select name="cat_id" required>
            <?php foreach ($cats as $c) {
                $sel = (isset($row) && $row['cat_id'] == $c['cat_id']) ? "selected" : "";
                echo "<option value='{$c['cat_id']}' $sel>{$c['cat_name']}</option>";
            } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Publisher:</label>
        <select name="pub_id" required>
            <?php foreach ($pubs as $p) {
                $sel = (isset($row) && $row['pub_id'] == $p['pub_id']) ? "selected" : "";
                echo "<option value='{$p['pub_id']}' $sel>{$p['pub_name']}</option>";
            } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Description:</label>
        <textarea name="description" rows="5"><?php echo isset($row) ? $row['description'] : ''; ?></textarea>
    </div>

    <div class="form-group">
        <label>Image:</label>
        <input type="file" name="img">
        <?php if (isset($row) && $row['img']) { ?>
            <br><img src="../image/book/<?php echo $row['img']; ?>" width="100">
        <?php } ?>
    </div>

    <div class="form-group">
        <label></label>
        <input type="submit" value="Save">
        <a href="index.php?mod=book"><button type="button">Cancel</button></a>
    </div>
</form>