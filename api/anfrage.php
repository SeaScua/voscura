<?php
/* Vos Cura — Endpunkt Anfrage (Dienstleister) → a.jafar@voscura.de */
require __DIR__ . "/mailer.php";
require __DIR__ . "/templates.php";
$cfg = require __DIR__ . "/config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") { vc_respond(["ok" => false, "error" => "method"], 405); }

$d = vc_json_input();
$name    = vc_clean($d["name"] ?? "", 120);
$org     = vc_clean($d["org"] ?? "", 160);
$email   = vc_clean($d["email"] ?? "", 254);
$phone   = vc_clean($d["phone"] ?? "", 60);
$bedarf  = vc_clean($d["bedarf"] ?? "", 120);
$message = vc_clean($d["message"] ?? "", 4000);
$consent = (($d["consent"] ?? false) === true);

if ($name === "" || $org === "" || !vc_valid_email($email) || $message === "" || !$consent) {
  vc_respond(["ok" => false, "error" => "validation"], 400);
}

$felder = [
  "Name"                    => $name,
  "Einrichtung"             => $org,
  "E-Mail"                  => $email,
  "Telefon"                 => $phone !== "" ? $phone : "–",
  "Benötigte Qualifikation" => $bedarf !== "" ? $bedarf : "–",
  "Bedarf"                  => $message,
];

$subject = $cfg["interne"]["subject_anfrage"] . " – " . $org;
$intern  = vc_intern($cfg, $cfg["interne"]["titel_anfrage"], $subject, $felder);

$okTeam = vc_send($cfg, $cfg["to_anfrage"], $cfg["marke"], $subject, $intern["html"], $intern["text"], $email, $name);

$conf = vc_bestaetigung($cfg, $cfg["anfrage_bestaetigung"], vc_firstname($name));
vc_send($cfg, $email, $name, $cfg["anfrage_bestaetigung"]["subject"], $conf["html"], $conf["text"], $cfg["to_anfrage"]);

if (!$okTeam) { vc_respond(["ok" => false, "error" => "mail"], 500); }
vc_respond(["ok" => true]);
