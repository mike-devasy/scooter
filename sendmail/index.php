<?php
// Налаштування відправки
require 'config.php';

//Від кого лист
$mail->setFrom('some@gmail.com', 'Newsletter from subscriber'); // Вказати потрібний E-mail
//Кому відправити
$mail->addAddress('mike250825@gmail.com'); // Вказати потрібний E-mail
//Тема листа
$mail->Subject = 'Hello!';

//Тіло листа
$body = '<h1>Meet a new subscriber!</h1>';

if(trim(!empty($_POST['email']))){
$body.=$_POST['email'];
}	

/*
	//Прикріпити файл
	if (!empty($_FILES['image']['tmp_name'])) {
		//шлях завантаження файлу
		$filePath = __DIR__ . "/files/sendmail/attachments/" . $_FILES['image']['name']; 
		//грузимо файл
		if (copy($_FILES['image']['tmp_name'], $filePath)){
			$fileAttach = $filePath;
			$body.='<p><strong>Фото у додатку</strong>';
			$mail->addAttachment($fileAttach);
		}
	}
	*/

$mail->Body = $body;

//Відправляємо
if (!$mail->send()) {
	$message = 'Помилка';
} else {
	$message = 'Дані надіслані!';
}

$response = ['message' => $message];

header('Content-type: application/json');
echo json_encode($response);
