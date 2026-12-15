<?php
session_start();
include "config/config.php";
include ROOT . "/include/function.php";
spl_autoload_register("loadClass");
$db = new Db();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Database!</title>
  <link rel="stylesheet" type="text/css" href="css/style.css?v=<?php echo time(); ?>" />
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

</head>

<body>
  <table width="90%" border="1" align="center">
    <tr>
      <td colspan="3"><?php
                      include "include/header.php";
                      ?></td>
    </tr>
    <tr>
      <td width="20%" valign="top">

        <div class='boxleft'><?php
                              include "include/category.php";
                              ?>
        </div>
        <div class='boxleft'>
          <?php
          include "include/publisher.php";
          ?>
        </div>
        <div class='boxleft'>
          <a href="index.php?mod=user&ac=sendmail">Gửi email</a> |
          <a href="index.php?mod=user&ac=register">Đăng ký</a>
        </div>
      </td>
      <td width="60%" valign="top">
        <?php
        $mod = getIndex("mod", "book");

        if ($mod == "book")
          include "module/book/index.php";
        if ($mod == "news")
          include "module/news/index.php";
        if ($mod == "user")
          include "module/user/index.php";
        if ($mod == "cart")
          include "module/cart/index.php";
        //....

        ?>
      </td>
      <td width="20%" valign="top"><?php
                                    $news = $db->exeQuery("select * from news where hot=1 limit 0, 10");
                                    foreach ($news as $r) {
                                    ?>
          <div class=news>
            <a href="index.php?mod=news&ac=detail&id=<?php echo $r["id"]; ?>">
              <?php echo $r["title"]; ?>
            </a>
          </div>
        <?php

                                    }
        ?>
      </td>
    </tr>
    <tr>
      <td colspan="3">&nbsp;</td>
    </tr>
  </table>
</body>

</html>