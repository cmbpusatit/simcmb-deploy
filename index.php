<?php
if($_SERVER['HTTPS']=='on'){
?>
<script>
// location.href="login";
location.href="https://drc.simcmbonline.com/erp/login/";
</script>
<?php
}else{
?>
<script>
location.href="https://drc.simcmbonline.com/erp/login/";
</script>
<?php
}
?>