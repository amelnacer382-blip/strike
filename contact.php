<?php
        $name    = htmlspecialchars($_POST["name"]);
        $email   = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        $subject = htmlspecialchars($_POST["subject"]);
        $message = htmlspecialchars($_POST["message"]);
$to      = 'contact@strike-food.com'; // ENTER YOUR EMAIL ADDRESS

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_subject = "Envoyé de site Strike-Food"; // ENTER YOUR EMAIL SUBJECT

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
    $headers .= "From: " . $name . " <" . $email . ">\r\n" . "Reply-To: " . $email . "\r\n";
    $message = "<strong>Objet : </strong> $subject <br><br><br><strong>Message :</strong><br><br>$message <br><br><br><strong>De : </strong> $name<br><br><strong>E-mail : </strong> $email";

    $mail = mail($to, $email_subject, $message, $headers);
    if ($mail) {
        echo 'success';
        } else {
            echo "Le mail n'a pas pu être envoyé. Réessayez plus tard !";
        }
} else {
    echo "Seules les données saisis sur la page contact de strike-food sont autorisées.";
}
/*
if ($_SERVER["REQUEST_METHOD"] === "POST") {
        require_once 'php/mail.php';
        $name    = htmlspecialchars($_POST["name"]);
        $email   = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        $subject = htmlspecialchars($_POST["subject"]);
        $message = htmlspecialchars($_POST["message"]);
        $mail->setFrom($email, $name);
        $mail->addAddress('mounir8mehdi@gmail.com', 'Strike-Food support');
        $mail->addReplyTo($email, $name);
        $mail->Subject = $subject.', de '.$name.', site Strike-food';
        $mail->Body    = "<strong>Objet:</strong> $subject <br><br><strong>Message:</strong><br>$message<br><br><strong>De:</strong> $name<br><strong>Email:</strong> $email <br>";
        if ($mail->send()) {
            echo 'success';
        } else {
            echo "Le mail n'a pas pu être envoyé. Réessayez plus tard !";
        }
} else {
    echo "Seules les demandes de strike-food sont autorisées.";
}*/