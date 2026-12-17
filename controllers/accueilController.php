<?php

$error = [];
$student = new Models\Student();
$allInfo = null;
$alltag = [];


try {
	$allInfo = $student->getAllStudent();
} catch (\Throwable $th) {
	$error[] = $th->getMessage();
}

if (empty($error)) {
	foreach ($allInfo as $info) {
		$student->setTagList($info["id"]);
		$alltag[] = $student->getTagList();
	}
}



render('accueil', false, [
	'error' => $error,
	'infos' => $allInfo,
	'tags' => $alltag,
]);