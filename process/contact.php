<?php
// --- Jobs Application ---
if(isset($_POST['apply'])){
    $name     = htmlspecialchars(trim($_POST['full_name'] ?? ''));
    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone    = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $position = htmlspecialchars(trim($_POST['position'] ?? ''));
    $cover    = htmlspecialchars(trim($_POST['cover_letter'] ?? ''));

    if(empty($name) || empty($email) || empty($phone) || empty($position) || empty($cover)){
        $error = 'Please fill in all required fields.';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = 'Please enter a valid email address.';
    } else {
        // Resume upload
        $resumeInfo = '';
        if(!empty($_FILES['resume']['name'])){
            $allowed = ['pdf','doc','docx'];
            $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
            $size = $_FILES['resume']['size'];
            if(!in_array($ext, $allowed)){
                $error = 'Invalid file type. Please upload PDF, DOC, or DOCX.';
            } elseif($size > 5 * 1024 * 1024){
                $error = 'File size exceeds 5MB limit.';
            } else {
                $uploadDir = __DIR__ . '/../uploads/';
                if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['resume']['name']);
                move_uploaded_file($_FILES['resume']['tmp_name'], $uploadDir . $safeName);
                $resumeInfo = "Resume: $safeName\n";
            }
        }

        if(empty($error)){
            $to      = 'info@corevia.com';
            $subject = "New Job Application — $position — $name";
            $body    = "New application received:\n\n"
                     . "Full Name: $name\n"
                     . "Email: $email\n"
                     . "Phone: $phone\n"
                     . "Position: $position\n"
                     . $resumeInfo
                     . "\nCover Letter:\n$cover";
            $headers = "From: noreply@corevia.com\r\nReply-To: $email";
            // mail($to, $subject, $body, $headers);
            $success = 'Your application has been submitted! A recruiter will contact you within 24 hours.';
        }
    }
}

// --- Contact Form ---
if(isset($_POST['contact_submit'])){
    $first = htmlspecialchars(trim($_POST['first_name'] ?? ''));
    $last  = htmlspecialchars(trim($_POST['last_name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $msg   = htmlspecialchars(trim($_POST['message'] ?? ''));

    if(empty($first) || empty($last) || empty($email) || empty($msg)){
        $error = 'Please fill in all required fields.';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = 'Please enter a valid email address.';
    } else {
        $to      = 'info@corevia.com';
        $subject = 'New Contact Form Submission from ' . $first . ' ' . $last;
        $body    = "Name: $first $last\nEmail: $email\n";
        if(!empty($_POST['phone']))   $body .= "Phone: " . htmlspecialchars($_POST['phone']) . "\n";
        if(!empty($_POST['subject'])) $body .= "Subject: " . htmlspecialchars($_POST['subject']) . "\n";
        $body .= "\nMessage:\n$msg";
        $headers = "From: noreply@corevia.com\r\nReply-To: $email";
        // mail($to, $subject, $body, $headers);
        $success = "Thank you! Your message has been sent. We'll get back to you within 24 hours.";
    }
}
