<?php

$json_string = file_get_contents('dischi.json');
$dischi_array = json_decode($json_string, true);
