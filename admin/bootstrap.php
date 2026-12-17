<?php
declare(strict_types=1);
const IMAGE_LIMIT = 2097152;
function db(): PDO {
 static $db; if ($db) return $db;
 $c=require __DIR__.'/database.php';
 $server=new PDO("mysql:host={$c['host']};port={$c['port']};charset=utf8mb4",$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $server->exec('CREATE DATABASE IF NOT EXISTS shentattoo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
 $db=new PDO("mysql:host={$c['host']};port={$c['port']};dbname=shentattoo_db;charset=utf8mb4",$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $db->exec('CREATE TABLE IF NOT EXISTS admins(id INT PRIMARY KEY AUTO_INCREMENT,email VARCHAR(200) UNIQUE,password VARCHAR(255)); CREATE TABLE IF NOT EXISTS records(id INT PRIMARY KEY AUTO_INCREMENT,kind VARCHAR(40) NOT NULL,data LONGTEXT NOT NULL); CREATE TABLE IF NOT EXISTS settings(`key` VARCHAR(50) PRIMARY KEY,value TEXT); CREATE TABLE IF NOT EXISTS attempts(ip VARCHAR(64) PRIMARY KEY,count INT,stamp BIGINT)');
 // Import existing local SQLite content once, preserving administrator accounts.
 $legacy=__DIR__.'/../storage/studio.sqlite';
 if(is_file($legacy) && !$db->query("SELECT 1 FROM settings WHERE `key`='seeded'")->fetchColumn()) {
 $source=new PDO('sqlite:'.$legacy); $db->beginTransaction();
 foreach(['admins','records','settings'] as $table) foreach($source->query('SELECT * FROM '.$table)->fetchAll(PDO::FETCH_ASSOC) as $row) { $cols=implode(',',array_map(fn($k)=>'`'.$k.'`',array_keys($row)));$st=$db->prepare('INSERT IGNORE INTO '.$table.' ('.$cols.') VALUES ('.implode(',',array_fill(0,count($row),'?')).')');$st->execute(array_values($row)); }
 $db->commit();
 }
 if (!$db->query("SELECT 1 FROM settings WHERE `key`='seeded'")->fetchColumn()) {
 $db->beginTransaction();
 foreach (json_decode(file_get_contents(__DIR__.'/seed.json'),true) as $kind=>$rows) foreach($rows as $row) { $s=$db->prepare('INSERT INTO records(kind,data) VALUES(?,?)'); $s->execute([$kind,json_encode($row)]); }
 $db->exec("INSERT INTO settings VALUES('seeded','1')"); $db->commit();
 } return $db;
}
function rows(string $kind): array { $s=db()->prepare('SELECT id,data FROM records WHERE kind=? ORDER BY id DESC'); $s->execute([$kind]); return array_map(fn($r)=>array_merge(json_decode($r['data'],true),['id'=>$r['id']]),$s->fetchAll(PDO::FETCH_ASSOC)); }
function h($s): string { return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8'); }
function session_start_secure(): void { session_name('shen_admin'); session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Strict','path'=>'/']); session_start(); if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); }
function csrf(): void { if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))) throw new RuntimeException('Your session expired. Refresh and try again.'); }
function upload(string $field, string $old=''): string {
 $f=$_FILES[$field]??null; if(!$f || $f['error']===UPLOAD_ERR_NO_FILE) return $old;
 if($f['error']!==UPLOAD_ERR_OK || $f['size']>IMAGE_LIMIT) throw new RuntimeException('Choose an image smaller than 2 MB.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
 $size=@getimagesize($f['tmp_name']); if(!$ext || !$size || $size[0]>8000 || $size[1]>8000 || $size[0]*$size[1]>20000000) throw new RuntimeException('Use a JPG, PNG or WebP image, up to 8000 × 8000 pixels.');
 if(!function_exists('imagewebp')) throw new RuntimeException('Enable PHP GD with WebP support to upload images.');
 $source=@imagecreatefromstring(file_get_contents($f['tmp_name'])); if(!$source) throw new RuntimeException('This image could not be decoded.');
 $scale=min(1,1600/max($size[0],$size[1])); $width=max(1,(int)round($size[0]*$scale)); $height=max(1,(int)round($size[1]*$scale));
 $output=imagecreatetruecolor($width,$height); imagealphablending($output,false); imagesavealpha($output,true); imagefill($output,0,0,imagecolorallocatealpha($output,0,0,0,127)); imagecopyresampled($output,$source,0,0,0,0,$width,$height,$size[0],$size[1]); imagedestroy($source);
 $dir=__DIR__.'/../uploads/admin'; if(!is_dir($dir)) mkdir($dir,0755,true); $path='uploads/admin/'.bin2hex(random_bytes(16)).'.webp';
  $saved=imagewebp($output,__DIR__.'/../'.$path,80); imagedestroy($output); if(!$saved) throw new RuntimeException('Image could not be saved.'); return '/'.$path;
}
function clean_image(string $path): void { if(preg_match('~^/uploads/admin/[a-f0-9]{32}\.(jpg|png|webp)$~',$path)) @unlink(__DIR__.'/..'.$path); }
function text_field(string $key,int $max=200,bool $required=true): string { $v=trim((string)($_POST[$key]??'')); if(($required && $v==='') || mb_strlen($v)>$max) throw new RuntimeException('Please check the '.str_replace('_',' ',$key).' field.'); return $v; }
