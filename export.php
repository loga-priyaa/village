<?php
require 'config.php'; require_admin();
header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="villageconnect-households.csv"');
$out=fopen('php://output','w'); fputcsv($out,['ID','Full name','Family ID','Phone','Village','Ward','Gender','Age','Occupation','Address','Created at']);
foreach($pdo->query("SELECT * FROM households ORDER BY id") as $r) fputcsv($out,[$r['id'],$r['full_name'],$r['family_id'],$r['phone'],$r['village'],$r['ward'],$r['gender'],$r['age'],$r['occupation'],$r['address'],$r['created_at']]);
fclose($out); exit;
