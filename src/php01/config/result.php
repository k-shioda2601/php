<?php
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $set = htmlspecialchars($_POST['set'], ENT_QUOTES);
    $order_num = htmlspecialchars($_POST['order_num'], ENT_QUOTES);
    print "私の名前は、" . $name ."<br />";
    print "ご希望商品は、" . $set ."<br />";
    print "注文数は" . $order_num."<br />";
?>