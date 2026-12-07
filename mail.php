<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /cnr/#contact', true, 303);
    exit;
}

function showResult(string $title, string $message, bool $success): void
{
    $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $color = $success ? '#166534' : '#b91c1c';
    $lang = (string)($_POST['language'] ?? 'cnr');
    if (!in_array($lang, ['cnr','en','sq','ru','tr'], true)) $lang = 'cnr';
    $returnPath = '/' . $lang . '/#contact';
    http_response_code($success ? 200 : 400);
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.$safeTitle.' | Adriatec</title><style>body{font:16px Arial,sans-serif;background:#f3f6f9;color:#172033;min-height:100vh;display:grid;place-items:center;margin:0;padding:24px}.box{max-width:560px;background:white;padding:36px;border-radius:12px;box-shadow:0 12px 40px #0c2c521a}h1{color:'.$color.'}p{line-height:1.7}a{display:inline-block;margin-top:14px;padding:12px 20px;background:#0c2c52;color:white;text-decoration:none;border-radius:6px}</style></head><body><main class="box"><h1>'.$safeTitle.'</h1><p>'.nl2br($safeMessage).'</p><a href="'.htmlspecialchars($returnPath, ENT_QUOTES, 'UTF-8').'">Back to Adriatec</a></main></body></html>';
    exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$service = trim((string)($_POST['service'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$location = trim((string)($_POST['location'] ?? ''));
$property = trim((string)($_POST['property_type'] ?? ''));
$timeline = trim((string)($_POST['timeline'] ?? ''));

// Quietly discard automated submissions caught by the honeypot.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    showResult('Thank you', 'Your enquiry has been received.', true);
}
if (($_POST['consent'] ?? '') !== 'yes') {
    showResult('Consent required', 'Please confirm that Adriatec may use your details to respond to this enquiry.', false);
}
if ($name === '' || $email === '' || $message === '') {
    showResult('Missing information', 'Please provide your name, a valid email address and project details.', false);
}
if ((function_exists('mb_strlen') ? mb_strlen($name,'UTF-8') : strlen($name)) > 150 || strlen($email) > 254 ||
    (function_exists('mb_strlen') ? mb_strlen($message,'UTF-8') : strlen($message)) > 10000 ||
    (function_exists('mb_strlen') ? mb_strlen($phone,'UTF-8') : strlen($phone)) > 40 ||
    (function_exists('mb_strlen') ? mb_strlen($location,'UTF-8') : strlen($location)) > 160 ||
    (function_exists('mb_strlen') ? mb_strlen($property,'UTF-8') : strlen($property)) > 80 ||
    (function_exists('mb_strlen') ? mb_strlen($timeline,'UTF-8') : strlen($timeline)) > 80 ||
    preg_match('/[\r\n]/', $email) || preg_match('/[\r\n]/', $name)) {
    showResult('Invalid information', 'Some fields are too long or contain invalid characters. Please review and try again.', false);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showResult('Invalid email', 'Please enter a valid email address.', false);
}
$allowedServices = ['Electrical Solutions','Smart Home & Building Automation','Hotel & Commercial Projects','Construction & Renovation','Metalwork, Doors & Tiling','Project Coordination','Other / Multiple services'];
if ($service !== '' && !in_array($service,$allowedServices,true)) $service = 'Other / Multiple services';

// Basic server-side rate limit: max 5 submissions per IP in one hour.
$ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$rateFile = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'adriatec-rate-'.hash('sha256',$ip).'.json';
$fp = @fopen($rateFile,'c+');
if ($fp) {
    flock($fp, LOCK_EX);
    $raw = stream_get_contents($fp);
    $times = json_decode($raw ?: '[]', true);
    if (!is_array($times)) $times = [];
    $times = array_values(array_filter($times, static fn($t) => is_numeric($t) && (int)$t > time()-3600));
    if (count($times) >= 5) {
        flock($fp, LOCK_UN); fclose($fp);
        showResult('Please try again later', 'Too many enquiries have been sent from this connection. Please try again later or email info@adriatec.me.', false);
    }
    $times[] = time();
    rewind($fp); ftruncate($fp,0); fwrite($fp,json_encode($times)); fflush($fp);
    flock($fp, LOCK_UN); fclose($fp);
}

$to = 'info@adriatec.me';
$subject = 'New project enquiry - Adriatec';
$body = "New message from the Adriatec website\n\n"
      ."Name: {$name}\nEmail: {$email}\nPhone: ".($phone ?: 'Not provided')."\n"
      ."Service: ".($service ?: 'Not selected')."\nLocation: ".($location ?: 'Not provided')."\n"
      ."Property type: ".($property ?: 'Not provided')."\nTimeframe: ".($timeline ?: 'Not provided')."\n\n"
      ."Project details:\n{$message}\n";
$encodedSubject = '=?UTF-8?B?'.base64_encode($subject).'?=';
$headers = [
    'From' => 'Adriatec Website <noreply@adriatec.me>',
    'Reply-To' => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
    'X-Mailer' => 'PHP/'.PHP_VERSION,
];
$sent = mail($to,$encodedSubject,$body,$headers);
if ($sent) showResult('Thank you for your enquiry', 'Your message has been sent. Adriatec will review your request and get back to you.', true);
error_log('Adriatec contact form: PHP mail() returned false.');
showResult('Message not sent', 'There was a problem sending your message. Please try again or email info@adriatec.me directly.', false);