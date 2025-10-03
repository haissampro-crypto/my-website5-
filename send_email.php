<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Validatie
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Alle velden zijn verplicht.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Ongeldig e-mailadres.']);
        exit;
    }
    
    // E-mail instellingen
    $to = 'chapocheap@hotmail.com';
    $email_subject = "Contactformulier: $subject";
    $email_body = "
        Naam: $name
        E-mail: $email
        Onderwerp: $subject
        
        Bericht:
        $message
    ";
    
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Verstuur e-mail
    if (mail($to, $email_subject, $email_body, $headers)) {
        echo json_encode(['success' => true, 'message' => 'E-mail succesvol verzonden.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Kon e-mail niet verzenden. Probeer het later opnieuw.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Ongeldig verzoek.']);
}
?>