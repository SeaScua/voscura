<?php
/* ============================================================
   Vos Cura — Cron: sendet die verzögerten "Ungelernt"-Mails
   Aufruf per Cronjob, z. B. jede Minute:
     CLI:  php /pfad/zu/site/api/cron.php
     URL:  https://voscura.de/api/cron.php?key=DEIN_CRON_SECRET
   ============================================================ */
$cfg = require __DIR__ . "/config.php";

// Schutz: per CLI frei, per URL nur mit korrektem Schlüssel
if (PHP_SAPI !== "cli") {
  $key = isset($_GET["key"]) ? (string)$_GET["key"] : "";
  if (!hash_equals((string)$cfg["cron_secret"], $key)) {
    http_response_code(403);
    exit("forbidden");
  }
}

require __DIR__ . "/mailer.php";
require __DIR__ . "/templates.php";

$dir   = __DIR__ . "/queue";
$delay = (int)($cfg["ungelernt"]["verzoegerung_sekunden"] ?? 300);
$now   = time();
$sent  = 0;

foreach (glob($dir . "/u_*.json") as $file) {
  $job = json_decode(@file_get_contents($file), true);
  if (!is_array($job) || empty($job["email"])) { @unlink($file); continue; }
  if ($now - (int)($job["created"] ?? 0) < $delay) { continue; } // noch nicht fällig

  $mail = vc_ungelernt($cfg, vc_firstname($job["name"] ?? ""));
  $ok = vc_send($cfg, $job["email"], $job["name"] ?? "", $cfg["ungelernt"]["subject"], $mail["html"], $mail["text"], $cfg["to_bewerbung"]);
  if ($ok) { @unlink($file); $sent++; } // bei Fehler: bleibt liegen, nächster Lauf versucht erneut
}

echo "ok (" . $sent . " gesendet)\n";
