<?php
header('Content-Type: application/json');

if (file_exists('royxat.txt')) {
	$lines = file('royxat.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	foreach ($lines as $line) {
		$folderName = trim($line);
		if (!empty($folderName)) {
			if (!is_dir($folderName)) {
				mkdir($folderName, 0777, true);
				file_put_contents("$folderName/kunlik.txt", '1000');
				file_put_contents("$folderName/narx.txt", '0');
				file_put_contents("$folderName/tavsif.txt", $folderName);
				file_put_contents("$folderName/til.txt", 'O‘zbekcha');
				file_put_contents("$folderName/turi.txt", $folderName);
				file_put_contents("$folderName/versiya.txt", '10.0');
				echo '✅ Yaratildi: ' . $folderName . "\n";
			} else {
				echo '❌ Yaratilmadi: ' . $folderName . "\n";
			}
		}
	}
} else {
	echo 'Fayl topilmadi: <b><i><u>royxat.txt</u></i></b>';
}
?>