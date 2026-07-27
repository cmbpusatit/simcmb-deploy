<?php

function fn_petik($p_string)
{
    $b = str_replace("'", "''", $p_string);
    $b = str_replace("\''", "`", $b);

    return $b;
}


?>