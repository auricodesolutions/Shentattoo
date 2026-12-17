<?php
require __DIR__.'/../admin/bootstrap.php'; session_start_secure();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
try {
 if(time()-(int)($_SESSION['last_review']??0)<60) throw new RuntimeException('Please wait before submitting again.');
 $name=text_field('name',100); $text=text_field('text',4000); $rating=filter_var($_POST['rating']??0,FILTER_VALIDATE_INT); if(strlen($text)<10 || $rating<1 || $rating>5) throw new RuntimeException('Check your review and rating.');
 $s=db()->prepare('INSERT INTO records(kind,data) VALUES(?,?)'); $s->execute(['testimonials',json_encode(['name'=>$name,'text'=>$text,'rating'=>$rating,'iso'=>date('Y-m-d'),'date'=>date('M j, Y'),'published'=>false])]); $_SESSION['last_review']=time(); echo 'OK';
} catch(Throwable $e){http_response_code(422);echo 'Unable to submit review.';}
