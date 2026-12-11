<?php

echo 'PHP Version: ' . PHP_VERSION . '<br>';
echo 'Loaded php.ini: ' . php_ini_loaded_file() . '<br>';
echo 'post_max_size: ' . ini_get('post_max_size') . '<br>';
echo 'upload_max_filesize: ' . ini_get('upload_max_filesize') . '<br>';
echo 'memory_limit: ' . ini_get('memory_limit') . '<br>';