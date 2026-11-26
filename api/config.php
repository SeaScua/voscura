<?php
/* ============================================================
   Vos Cura — zentrale Konfiguration
   ------------------------------------------------------------
   HIER trägst du die SMTP-Zugangsdaten ein und passt bei Bedarf
   die Mail-Texte an. Danach genügt das Hochladen dieser Datei.
   WICHTIG: Diese Datei enthält das Mail-Passwort — nicht öffentlich teilen.
   ============================================================ */

return [

  "marke"   => "Vos Cura",
  "tagline" => "Pflege mit Herz",

  /* ---------- SMTP-Zugang (Postfach bei voscura.de) ----------
     Diese Daten bekommst du von deinem Hoster / im Mail-Postfach.
     Beispiel IONOS: host "smtp.ionos.de", port 587, secure "tls". */
  "smtp" => [
    "host"      => "smtp.DEIN-HOSTER.de",   // <-- anpassen
    "port"      => 587,                       // 587 = STARTTLS, 465 = SSL
    "secure"    => "tls",                    // "tls" oder "ssl"
    "user"      => "no-reply@voscura.de",     // <-- Postfach-Benutzer
    "pass"      => "DEIN_SMTP_PASSWORT",       // <-- Passwort eintragen
    "from"      => "no-reply@voscura.de",     // Absenderadresse (zur Domain passend)
    "from_name" => "Vos Cura",
  ],

  /* ---------- Empfänger ---------- */
  "to_bewerbung" => "info@voscura.de",       // Bewerbungen (Mitarbeiter)
  "to_anfrage"   => "a.jafar@voscura.de",     // Anfragen (Dienstleister)

  /* ---------- Schutz für den Cron-Aufruf per URL ----------
     Falls der Cron per URL läuft (z. B. wget), diesen Schlüssel
     an die URL hängen: cron.php?key=DEIN_GEHEIMER_SCHLUESSEL */
  "cron_secret" => "BITTE_LANGEN_ZUFALLSWERT_EINTRAGEN",

  /* ---------- Bestätigung an Bewerber (Mitarbeiter) ---------- */
  "bewerbung_bestaetigung" => [
    "subject" => "Danke für deine Bewerbung bei Vos Cura",
    "titel"   => "Danke für deine Bewerbung!",
    "text"    => [
      "vielen Dank für deine Bewerbung bei Vos Cura.",
      "Wir haben deine Angaben erhalten und melden uns persönlich bei dir, in der Regel innerhalb weniger Werktage.",
      "Schön, dass du dir Vos Cura vorstellen kannst. Wir freuen uns darauf, dich kennenzulernen.",
    ],
    "gruss"   => "Herzliche Grüße\nDein Vos-Cura-Team",
  ],

  /* ---------- Bestätigung an Einrichtung (Dienstleister) ---------- */
  "anfrage_bestaetigung" => [
    "subject" => "Ihre Personalanfrage bei Vos Cura",
    "titel"   => "Ihre Anfrage ist bei uns angekommen",
    "text"    => [
      "vielen Dank für Ihre Personalanfrage bei Vos Cura.",
      "Wir haben Ihre Angaben erhalten und melden uns schnellstmöglich persönlich bei Ihnen mit einem passenden Vorschlag.",
      "Verlässlich, flexibel und rechtssicher, dafür steht Vos Cura.",
    ],
    "gruss"   => "Mit freundlichen Grüßen\nIhr Vos-Cura-Team",
  ],

  /* ---------- Interne Benachrichtigung ans Team ---------- */
  "interne" => [
    "subject_bewerbung" => "Neue Bewerbung über die Website",
    "subject_anfrage"   => "Neue Personalanfrage über die Website",
    "titel_bewerbung"   => "Neue Bewerbung",
    "titel_anfrage"     => "Neue Personalanfrage",
  ],

  /* ============================================================
     Empfehlungs-Mail bei "Ungelernt" (nach 5 Minuten)
     Frei anpassbar. {partnerName} / {partnerUrl} werden ersetzt.
     ============================================================ */
  "ungelernt" => [
    "aktiv"                => true,   // false = Automatik aus
    "verzoegerung_sekunden" => 300,    // 300 = 5 Minuten
    "partner_name"         => "Blue Light College",
    "partner_url"          => "https://bl-college.com/",
    "subject"              => "Dein Einstieg in die Pflege – eine Empfehlung von Vos Cura",
    "titel"                => "Dein Weg in die Pflege beginnt hier",
    "text"                 => [
      "vielen Dank für dein Interesse, in der Pflege durchzustarten.",
      "Damit du mit einer soliden Qualifikation beginnst, empfehlen wir dir wärmstens unseren Partner <strong>{partnerName}</strong>. Mit diesem Bildungsträger haben wir hervorragende Erfahrungen gemacht.",
      "Melde dich dort gerne direkt und erwähne, dass Vos Cura dich empfohlen hat. So findest du den passenden Einstieg, und wir sehen uns vielleicht schon bald als Kollegen wieder.",
    ],
    "button_text"          => "Zu {partnerName}",
    "gruss"                => "Herzliche Grüße\nDein Vos-Cura-Team",
  ],
];
