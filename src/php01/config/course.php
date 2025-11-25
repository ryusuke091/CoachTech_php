<?php
$company = htmlspecialchars($_GET["company"], ENT_QUOTES);
printf("会社名は%sですね", $company);