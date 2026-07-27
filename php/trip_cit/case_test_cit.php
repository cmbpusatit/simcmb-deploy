<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$tgl_kurs = getHariKerjaTerdekat('2025-06-03');

$kurs = getKursLokal('JPY', $tgl_kurs);

echo $kurs['tengah'];
echo '<br>'.($kurs['tengah']*5000);