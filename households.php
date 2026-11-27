<?php
require 'config.php'; require_admin();
$action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $mode=$_POST['mode'] ?? '';
 if ($mode==='delete') { $pdo->prepare("DELETE FROM households WHERE id=?")->execute([(int)$_POST['id']]); header('Location: households.php?deleted=1'); exit; }
 $data=[trim($_POST['full_name']??''),trim($_POST['family_id']??''),trim($_POST['phone']??''),trim($_POST['village']??''),trim($_POST['ward']??''),trim($_POST['address']??''),trim($_POST['gender']??''),(int)($_POST['age']??0),trim($_POST['occupation']??'')];
 if ($data[0]==='' || $data[1]==='' || $data[3]==='') $error='Name, family ID and village are required.';
 else {
  if ($mode==='update') { $data[]=(int)$_POST['id']; $pdo->prepare("UPDATE households SET full_name=?,family_id=?,phone=?,village=?,ward=?,address=?,gender=?,age=?,occupation=? WHERE id=?")->execute($data); }
  else $pdo->prepare("INSERT INTO households(full_name,family_id,phone,village,ward,address,gender,age,occupation) VALUES(?,?,?,?,?,?,?,?,?)")->execute($data);
  header('Location: households.php?saved=1'); exit;
 }
}
if ($action==='edit' && $id) { $s=$pdo->prepare("SELECT * FROM households WHERE id=?"); $s->execute([$id]); $record=$s->fetch(); if(!$record){$action='list';} } else $record=[];
$q=trim($_GET['q']??'');
$pageTitle='Households'; require 'includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">COMMUNITY DIRECTORY</p><h1><?= $action==='add'||$action==='edit'?'Household details':'Household directory' ?></h1><p class="muted">Maintain accurate, searchable resident records.</p></div><a class="btn btn-primary" href="households.php?action=add">+ Add household</a></div>
<?php if(isset($_GET['saved'])): ?><div class="success">Household record saved successfully.</div><?php endif; ?><?php if(isset($_GET['deleted'])): ?><div class="success">Household record deleted.</div><?php endif; ?><?php if($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?>
<?php if($action==='add'||$action==='edit'): ?>
<section class="panel form-panel"><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="mode" value="<?=$action==='edit'?'update':'create'?>"><?php if($action==='edit'): ?><input type="hidden" name="id" value="<?=$id?>"><?php endif; ?>
<label>Full name *<input name="full_name" required value="<?=e($record['full_name']??$_POST['full_name']??'')?>"></label><label>Family ID *<input name="family_id" required value="<?=e($record['family_id']??$_POST['family_id']??'')?>"></label>
<label>Phone number<input name="phone" inputmode="tel" value="<?=e($record['phone']??'')?>"></label><label>Village *<input name="village" required value="<?=e($record['village']??'')?>"></label>
<label>Ward / Street<input name="ward" value="<?=e($record['ward']??'')?>"></label><label>Gender<select name="gender"><option value="">Select</option><?php foreach(['Female','Male','Other'] as $g): ?><option <?=$g===($record['gender']??'')?'selected':''?>><?=$g?></option><?php endforeach; ?></select></label>
<label>Age<input type="number" name="age" min="0" max="120" value="<?=e($record['age']??'')?>"></label><label>Occupation<input name="occupation" value="<?=e($record['occupation']??'')?>"></label>
<label class="span-2">Address<textarea name="address" rows="3"><?=e($record['address']??'')?></textarea></label><div class="form-actions span-2"><a class="btn btn-outline" href="households.php">Cancel</a><button class="btn btn-primary">Save household</button></div></form></section>
<?php else: ?>
<section class="panel"><form class="searchbar"><input id="householdSearch" name="q" placeholder="Search name, family ID, village or phone..." value="<?=e($q)?>"><button class="btn btn-primary">Search</button><?php if($q): ?><a class="btn btn-outline" href="households.php">Clear</a><?php endif; ?></form>
<?php $stmt=$pdo->prepare("SELECT * FROM households WHERE full_name LIKE ? OR family_id LIKE ? OR village LIKE ? OR phone LIKE ? ORDER BY id DESC"); $like="%$q%"; $stmt->execute([$like,$like,$like,$like]); $rows=$stmt->fetchAll(); ?>
<div class="table-wrap"><table><thead><tr><th>Resident</th><th>Family ID</th><th>Village / Ward</th><th>Phone</th><th>Age</th><th>Actions</th></tr></thead><tbody id="householdRows"><?php foreach($rows as $r): ?><tr><td><strong><?=e($r['full_name'])?></strong><small><?=e($r['occupation'])?></small></td><td><?=e($r['family_id'])?></td><td><?=e($r['village'])?><small><?=e($r['ward'])?></small></td><td><?=e($r['phone'])?></td><td><?=e($r['age'])?></td><td class="actions"><a class="text-link" href="households.php?action=edit&id=<?=$r['id']?>">Edit</a><form method="post" onsubmit="return confirm('Delete this household record?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="mode" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="6" class="empty-cell">No matching household records found.</td></tr><?php endif; ?></tbody></table></div><p class="hint"><?=count($rows)?> record(s) found.</p></section><?php endif; ?>
<?php require 'includes/footer.php'; ?>
