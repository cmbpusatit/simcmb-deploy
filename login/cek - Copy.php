<?php
	$eroor ="lol";
	function cek(){
		global $eroor;
		$ldaphost = '192.168.223.8';
		$ldapport = 389;
		$username = strtolower($_REQUEST['form-username']);
		$password = $_REQUEST['form-password'];
		$ds = ldap_connect($ldaphost, $ldapport) or die("Could not connect to $ldaphost");
		ldap_set_option($ds, LDAP_OPT_PROTOCOL_VERSION, 3);
		ldap_set_option($ds, LDAP_OPT_REFERRALS, 0);
		$username_ldap = "uid=$username,ou=People,dc=pegawai,dc=assyifa";
		$upasswd = $password;
		// $ldapbind = @ldap_bind($ds, $username_ldap, $upasswd) or die (json_encode("Error trying to bind: ".ldap_error($ds)));;
		$ldapbind = @ldap_bind($ds, $username_ldap, $upasswd)or die (json_encode(false));
		// echo "dfds";
		echo $ldap_bind.json_encode(true);
		if ($ldapbind)$eroor = json_encode(true);
		else $eroor= "ahh";
	}
	$ldaphost = '202.62.9.134';
	$ldapport = 389;
	$username = strtolower($_REQUEST['form-username']);
	$password = $_REQUEST['form-password'];
	$ds = ldap_connect($ldaphost, $ldapport) or die("Could not connect to $ldaphost");
    ldap_set_option($ds, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ds, LDAP_OPT_REFERRALS, 0);
	$username_ldap = "uid=$username,ou=People,dc=alshifacharity,dc=com";
    $upasswd = $password;
	// $ldapbind = @ldap_bind($ds, $username_ldap, $upasswd) or die (json_encode("Error trying to bind: ".ldap_error($ds)));;
	$ldapbind = @ldap_bind($ds, $username_ldap, $upasswd) or die (cek());
	// if ($ldapbind)echo md5("kehidupan");
	if ($ldapbind)$eroor = json_encode(true);
	else {		
		$true = false;
	}
	$role_id = json_decode(@file_get_contents("http://192.168.223.4/hrd/php/json.php?table=dashboard_syifa.adm_user&id=$username&type=username"),true)["role_id"];
	$boleh = array(1,53,54,55,56,57);
	if($role_id!="1001"){
		$struktural = json_decode(@file_get_contents("http://192.168.223.4/hrd/php/json.php?id=$username"),true)["struktural"];
		if(!in_array($struktural,$boleh)) die($struktural);
	}
	echo $eroor;
?>