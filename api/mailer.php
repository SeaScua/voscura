<?php
/* ============================================================
   Vos Cura — Mailversand (SMTP via PHPMailer) + Helfer
   ============================================================ */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/lib/PHPMailer/Exception.php";
require_once __DIR__ . "/lib/PHPMailer/PHPMailer.php";
require_once __DIR__ . "/lib/PHPMailer/SMTP.php";

/* JSON-Body einlesen (Formulare senden application/json) */
function vc_json_input() {
  $raw = file_get_contents("php://input");
  $d = json_decode($raw, true);
  return is_array($d) ? $d : [];
}

function vc_respond($arr, $status = 200) {
  http_response_code($status);
  header("Content-Type: application/json; charset=utf-8");
  echo json_encode($arr);
  exit;
}

function vc_valid_email($v) {
  return is_string($v) && strlen($v) < 255 && filter_var($v, FILTER_VALIDATE_EMAIL);
}

function vc_clean($v, $max = 2000) {
  $v = is_scalar($v) ? (string)$v : "";
  $v = trim(mb_substr($v, 0, $max));
  // Zeilenumbrüche vereinheitlichen, Steuerzeichen raus
  $v = str_replace(["\r\n", "\r"], "\n", $v);
  return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', "", $v);
}

function vc_firstname($name) {
  $parts = preg_split('/\s+/', trim($name));
  return $parts && $parts[0] !== "" ? $parts[0] : $name;
}

/* E-Mail per SMTP senden. Gibt true/false zurück. */
function vc_send($cfg, $toEmail, $toName, $subject, $html, $text, $replyToEmail = null, $replyToName = "") {
  $s = $cfg["smtp"];
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = $s["host"];
    $mail->SMTPAuth   = true;
    $mail->Username   = $s["user"];
    $mail->Password   = $s["pass"];
    $mail->SMTPSecure = $s["secure"]; // "tls" oder "ssl"
    $mail->Port       = (int)$s["port"];
    $mail->CharSet    = "UTF-8";
    $mail->setFrom($s["from"], $s["from_name"]);
    $mail->addAddress($toEmail, $toName !== "" ? $toName : $toEmail);
    if ($replyToEmail) { $mail->addReplyTo($replyToEmail, $replyToName); }
    $mail->Subject = $subject;
    $mail->isHTML(true);
    $mail->Body    = $html;
    $mail->AltBody = $text;
    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Vos Cura Mailfehler: " . $mail->ErrorInfo);
    return false;
  }
}

/* "Ungelernt"-Empfehlung in die Warteschlange legen (wird per Cron gesendet) */
function vc_enqueue_ungelernt($email, $name) {
  $dir = __DIR__ . "/queue";
  if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
  $job = ["email" => $email, "name" => $name, "created" => time()];
  try { $rnd = bin2hex(random_bytes(6)); } catch (Exception $e) { $rnd = uniqid(); }
  $file = $dir . "/u_" . time() . "_" . $rnd . ".json";
  @file_put_contents($file, json_encode($job), LOCK_EX);
}
