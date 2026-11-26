# Vos Cura – Website + PHP-Backend

Moderne, DSGVO-freundliche Website für **Vos Cura** (Personalservice für die Pflege) mit
getrennten Bereichen für **Mitarbeiter** und **Dienstleister**. Das Formular-Backend läuft
auf klassischem **PHP-Hosting** (SMTP-Versand + Cronjob für die 5-Minuten-Mail).

## Struktur

```
site/                        ← kompletter Webauftritt (alles hier gehört in den Webroot)
├─ index.html                ← Auswahlseite beim Öffnen (Mitarbeiter / Dienstleister)
├─ mitarbeiter.html          ← Pflegekräfte: Benefits, Zuschläge, Bewerbung
├─ dienstleister.html        ← Einrichtungen: Business, Leistungen, Vergleich, Anfrage
├─ impressum.html · datenschutz.html
├─ css/  js/  assets/        ← Design, Skripte, Logo & Schriften (selbst gehostet)
└─ api/                      ← PHP-Backend
   ├─ config.php             ← SMTP-Zugang + ALLE Mail-Texte (hier anpassen)
   ├─ bewerbung.php          ← nimmt Bewerbungen an → info@voscura.de
   ├─ anfrage.php            ← nimmt Anfragen an → a.jafar@voscura.de
   ├─ cron.php               ← sendet die 5-Minuten-Empfehlungsmail (per Cronjob)
   ├─ mailer.php · templates.php
   ├─ lib/PHPMailer/         ← SMTP-Bibliothek
   └─ queue/                 ← Warteschlange (muss beschreibbar sein)
```

## Was die Seite kann

- **Auswahl beim Öffnen:** „Ich suche Arbeit" oder „Ich suche Personal".
- **Mitarbeiter:** Benefits, Zuschläge (Sa/So/Feiertag/Nacht), Firmenwagen, Bewerbung mit Auswahl
  (Pflegefachkraft, Pflegeassistenz, Pflegehelfer, Ungelernt) → `info@voscura.de`.
- **Dienstleister:** Unternehmen, Leistungen, Vergleich, Standort, Anfrage → `a.jafar@voscura.de`.
- **„Ungelernt"**: automatische Empfehlungsmail (Blue Light College) nach 5 Minuten (Cronjob).
- **CI-konforme E-Mails**, selbst gehostete Schriften, kein Tracking/Cookies.

## Vorschau (nur Frontend)

```bash
python -m http.server 8777
```
`http://127.0.0.1:8777` öffnen. Ohne PHP nutzen die Formulare den mailto-Fallback.

## Live schalten (PHP-Hosting)

Siehe **[../DEPLOY.md](../DEPLOY.md)**: Dateien hochladen, `api/config.php` mit SMTP-Daten füllen,
Cronjob (jede Minute) einrichten, testen.

## ⚠️ Noch zu ergänzen (Platzhalter)

- **SMTP-Zugangsdaten** in `api/config.php` + `cron_secret`.
- **Standort-Daten** (Adresse, Bürozeiten) und **Telefonnummer** in `mitarbeiter.html` / `dienstleister.html`.
- **Impressum / Datenschutz**: alle `[Platzhalter]` (inkl. AÜG-Erlaubnis prüfen).
- **Echte Fotos** statt der Platzhalter-Illustration (`assets/img/portrait-illustration.svg`).
- Optional: **Karte** im Standort-Bereich (datenschutzfreundlich, z. B. OpenStreetMap).
