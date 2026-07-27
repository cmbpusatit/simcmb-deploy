 <?php
$dir = "RBC_NEW_UNZIP";

// Sort in ascending order - this is default
$entries = scandir($dir);

//$filelist = array();
foreach($entries as $entry) {
	//echo $entry;
	$entries2 = scandir($dir.'/'.str_replace('..','',$entry));
foreach($entries2 as $entry2) {
echo "<br>";
echo $entry2;
}	
}
?> 