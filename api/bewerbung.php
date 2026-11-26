<?php
/* Vos Cura — Endpunkt Bewerbung (Mitarbeiter) → info@voscura.de */
require __DIR__ . "/mailer.php";
require __DIR__ . "/templates.php";
$cfg = require __DIR__ . "/config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") { vc_respond(["ok" => false, "error" => "method"], 405); }

$d = vc_json_input();
$name     = vc_clean($d["name"] ?? "", 120);
$email    = vc_clean($d["email"] ?? "", 254);
$phone    = vc_clean($d["phone"] ?? "", 60);
$position = vc_clean($d["position"] ?? "", 60);
$message  = vc_clean($d["message"] ?? "", 4000);
$consent  = (($d["consent"] ?? false) === true);
if ($position === "") { $position = "Pflegefachkraft"; }

if ($name === "" || !vc_valid_email($email) || !$consent) {
  vc_respond(["ok" => false, "error" => "validation"], 400);
}

$felder = [
  "Name"          => $name,
  "E-Mail"        => $email,
  "Telefon"       => $phone !== "" ? $phone : "–",
  "Bewerbung als" => $position,
  "Nachricht"     => $message !== "" ? $message : "–",
];

$subject = $cfg["interne"]["subject_bewerbung"] . " – " . $name;
$intern  = vc_intern($cfg, $cfg["interne"]["titel_bewerbung"], $subject, $felder);

// 1) Interne Benachrichtigung ans Team (Antwort geht direkt an Bewerber)
$okTeam = vc_send($cfg, $cfg["to_bewerbung"], $cfg["marke"], $subject, $intern["html"], $intern["text"], $email, $name);

// 2) Bestätigung an den Bewerber
$conf = vc_bestaetigung($cfg, $cfg["bewerbung_bestaetigung"], vc_firstname($name));
vc_send($cfg, $email, $name, $cfg["bewerbung_bestaetigung"]["subject"], $conf["html"], $conf["text"], $cfg["to_bewerbung"]);

// 3) Bei "Ungelernt": Empfehlungsmail planen (Cron sendet nach Verzögerung)
if (!empty($cfg["ungelernt"]["aktiv"]) && stripos($position, "ungelernt") !== false) {
  vc_enqueue_ungelernt($email, $name);
}

if (!$okTeam) { vc_respond(["ok" => false, "error" => "mail"], 500); }
vc_respond(["ok" => true]);
