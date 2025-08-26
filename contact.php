<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Adresse email où envoyer le message
    $to = "j45581695@gmail.com";

    // Sujet de l'email
    $email_subject = "Nouveau message de $name : $subject";

    // Contenu de l'email
    $email_body = "
    Vous avez reçu un nouveau message de votre formulaire de contact :
    Nom : $name
    Email : $email
    Sujet : $subject

    Message :
    $message
    ";

    // En-têtes de l'email
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Envoi de l'email
    if (mail($to, $email_subject, $email_body, $headers)) {
        // Redirection en cas de succès
        header("Location: merci.html");
        exit;
    } else {
        echo "Une erreur est survenue lors de l'envoi du message.";
    }
} else {
    echo "Méthode non autorisée.";
}
?>
