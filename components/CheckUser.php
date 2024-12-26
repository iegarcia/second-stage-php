<?php
function CheckUser($page)
{
    if (isset($_SESSION['user'])) {
        header("Location: ?route=platform");
        exit();
    } else {
        include $page;
    }
}
