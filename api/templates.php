<?php
/* ============================================================
   Vos Cura — E-Mail-Vorlagen (CI-konform)
   Tabellen-Layout + Inline-Styles für beste Darstellung in
   allen gängigen Mail-Programmen. Immer HTML + Text.
   ============================================================ */

function vc_esc($v) {
  return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function vc_layout($title, $preheader, $contentHtml, $marke, $tagline) {
  $C = [
    "indigo" => "#1b1842", "indigo2" => "#272260", "violet" => "#8a5a9b",
    "lilac" => "#f4eef7", "ink" => "#2a2140", "inkSoft" => "#5f5673",
    "line" => "#e7ddee", "cream" => "#fbf7f3",
  ];
  $pre = $preheader
    ? '<div style="display:none;max-height:0;overflow:hidden;opacity:0">' . vc_esc($preheader) . '</div>'
    : '';
  $year = date("Y");
  $m = vc_esc($marke); $t = vc_esc($tagline);
  return '<!doctype html><html lang="de"><head><meta charset="utf-8">'
    . '<meta name="viewport" content="width=device-width,initial-scale=1">'
    . '<meta name="color-scheme" content="light only"><title>' . vc_esc($title) . '</title></head>'
    . '<body style="margin:0;padding:0;background:' . $C["cream"] . ';">' . $pre
    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:' . $C["cream"] . ';padding:24px 12px;"><tr><td align="center">'
    . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid ' . $C["line"] . ';">'
    . '<tr><td style="background:' . $C["indigo"] . ';padding:26px 32px;">'
    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>'
    . '<td style="font-family:Georgia,serif;font-size:24px;font-weight:bold;color:#ffffff;letter-spacing:.3px;">' . $m . ' <span style="color:' . $C["violet"] . ';">&#9829;</span></td>'
    . '<td align="right" style="font-family:Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#c9a7d6;">' . $t . '</td>'
    . '</tr></table></td></tr>'
    . '<tr><td style="height:4px;background:' . $C["violet"] . ';line-height:4px;font-size:0;">&nbsp;</td></tr>'
    . '<tr><td style="padding:32px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:' . $C["ink"] . ';">' . $contentHtml . '</td></tr>'
    . '<tr><td style="padding:22px 32px;background:' . $C["lilac"] . ';font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:' . $C["inkSoft"] . ';">'
    . $m . ' · Personalservice für die Pflege<br>Diese E-Mail wurde automatisch im Zusammenhang mit Ihrer Anfrage auf voscura.de versendet.</td></tr>'
    . '</table>'
    . '<div style="font-family:Arial,Helvetica,sans-serif;font-size:11px;color:#9a93a8;padding:14px;">© ' . $year . ' ' . $m . '</div>'
    . '</td></tr></table></body></html>';
}

function vc_paras($arr) {
  $out = "";
  foreach ($arr as $p) { $out .= '<p style="margin:0 0 14px;">' . $p . '</p>'; }
  return $out;
}
function vc_gruss($gruss) {
  return '<p style="margin:18px 0 0;color:#5f5673;">' . nl2br(vc_esc($gruss)) . '</p>';
}
function vc_h($title) {
  return '<h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:22px;font-weight:bold;color:#272260;">' . vc_esc($title) . '</h1>';
}
function vc_button($text, $url) {
  return '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:8px 0 18px;"><tr>'
    . '<td style="border-radius:100px;background:#8a5a9b;">'
    . '<a href="' . vc_esc($url) . '" style="display:inline-block;padding:12px 26px;font-family:Arial,sans-serif;font-size:15px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:100px;">' . vc_esc($text) . ' &rarr;</a>'
    . '</td></tr></table>';
}

/* Bestätigung an Absender */
function vc_bestaetigung($cfg, $block, $anrede) {
  $body = vc_h($block["titel"])
    . '<p style="margin:0 0 14px;">Hallo ' . vc_esc($anrede) . ',</p>'
    . vc_paras(array_map("vc_esc", $block["text"]))
    . vc_gruss($block["gruss"]);
  return [
    "html" => vc_layout($block["subject"], $block["titel"], $body, $cfg["marke"], $cfg["tagline"]),
    "text" => $block["titel"] . "\n\nHallo " . $anrede . ",\n\n" . implode("\n\n", $block["text"]) . "\n\n" . $block["gruss"],
  ];
}

/* Interne Benachrichtigung */
function vc_intern($cfg, $titel, $subject, $felder) {
  $rows = "";
  foreach ($felder as $k => $v) {
    $rows .= '<tr><td style="padding:8px 0;border-top:1px solid #e7ddee;font-weight:bold;color:#5f5673;width:38%;vertical-align:top;">' . vc_esc($k) . '</td>'
      . '<td style="padding:8px 0;border-top:1px solid #e7ddee;">' . nl2br(vc_esc($v)) . '</td></tr>';
  }
  $body = vc_h($titel)
    . '<p style="margin:0 0 14px;color:#5f5673;">Neue Nachricht über das Formular auf voscura.de:</p>'
    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;">' . $rows . '</table>';
  $textParts = [];
  foreach ($felder as $k => $v) { $textParts[] = $k . ": " . $v; }
  return [
    "html" => vc_layout($subject, $titel, $body, $cfg["marke"], $cfg["tagline"]),
    "text" => $titel . "\n\n" . implode("\n", $textParts),
  ];
}

/* Empfehlungsmail bei "Ungelernt" */
function vc_ungelernt($cfg, $anrede) {
  $u = $cfg["ungelernt"];
  $fill = function ($s) use ($u) {
    return str_replace(["{partnerName}", "{partnerUrl}"], [vc_esc($u["partner_name"]), vc_esc($u["partner_url"])], $s);
  };
  $paras = "";
  foreach ($u["text"] as $p) { $paras .= '<p style="margin:0 0 14px;">' . $fill($p) . '</p>'; }
  $body = vc_h($u["titel"])
    . '<p style="margin:0 0 14px;">Hallo ' . vc_esc($anrede) . ',</p>'
    . $paras
    . vc_button($fill($u["button_text"]), $u["partner_url"])
    . vc_gruss($u["gruss"]);
  $textParas = [];
  foreach ($u["text"] as $p) { $textParas[] = strip_tags($fill($p)); }
  $text = $u["titel"] . "\n\nHallo " . $anrede . ",\n\n" . implode("\n\n", $textParas)
    . "\n\n" . $u["partner_name"] . ": " . $u["partner_url"] . "\n\n" . $u["gruss"];
  return [
    "html" => vc_layout($u["subject"], $u["titel"], $body, $cfg["marke"], $cfg["tagline"]),
    "text" => $text,
  ];
}
