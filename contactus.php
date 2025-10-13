<?php
session_start();
$msg = "";
if (isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $messageContent = htmlspecialchars(trim($_POST['message']));
    if ($name && $email && $subject && $messageContent) {
        $to = "jatinpadvi63@gmail.com";
        $subjectMail = "Contact Form: " . $subject;
        $messageMail = "Name: $name\nEmail: $email\n\nMessage:\n$messageContent";
        $headers = "From: $email";
        if (mail($to, $subjectMail, $messageMail, $headers)) {
            $msg = "Your message has been sent successfully!";
        } else {
            $msg = "Sorry, something went wrong. Please try again.";
        }
    } else {
        $msg = "Please fill all fields correctly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - AgriRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin-top: 60px;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2E8B57;
            text-align: center;
            margin-bottom: 30px;
        }
        label {
            font-weight: bold;
        }
        .btn-success {
            background-color: #2E8B57;
            border-color: #2E8B57;
        }
        .btn-success:hover {
            background-color: #246b45;
            border-color: #246b45;
        }
        .alert {
            border-radius: 5px;
            text-align: center;
        }
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact Us</h1>
        <?php if($msg != "") { 
            $alertClass = (strpos($msg, 'successfully') !== false) ? 'alert-info' : 'alert-error';
        ?>
        <div class="alert <?php echo $alertClass; ?>"><?php echo $msg; ?></div>
        <?php } ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control" id="subject" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea name="message" class="form-control" id="message" rows="5" required></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-success">Send Message</button>
        </form>
    </div>
</body>
</html>