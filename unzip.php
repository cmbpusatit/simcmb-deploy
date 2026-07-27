<?php
$p_file	=$_REQUEST["p_file"];   
$unzip = new ZipArchive;
$out = $unzip->open($p_file);
if ($out === TRUE) {
  $unzip->extractTo(getcwd());
  $unzip->close();
  echo 'File unzipped';
} else {
  echo 'Error';
}
?>