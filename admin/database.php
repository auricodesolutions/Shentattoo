<?php
return ['host'=>getenv('DB_HOST')?:'127.0.0.1','port'=>getenv('DB_PORT')?:'3306','database'=>'shentattoo_db','user'=>getenv('DB_USER')?:'root','password'=>getenv('DB_PASSWORD')?:''];
