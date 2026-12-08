<?php

declare(strict_types=1);

namespace QuantumBuilder;

final class PrivacyNotice
{
    public static function language(mixed $value): string
    {
        return $value === 'en' ? 'en' : 'de';
    }

    public static function read(string $dataDir, string $language): string
    {
        $directory = $dataDir . '/privacy';
        $file = $directory . '/' . self::language($language) . '.txt';
        if (is_link($directory) || is_link($file) || !is_file($file) || !is_readable($file)) {
            return '';
        }
        $text = @file_get_contents($file, false, null, 0, 131073);
        return is_string($text) && strlen($text) <= 131072 ? trim($text) : '';
    }

    public static function render(string $language, string $notice): string
    {
        $language = self::language($language);
        $de = $language === 'de';
        $title = $de ? 'Datenschutzerkl&auml;rung' : 'Privacy notice';
        $missing = $de
            ? 'Der Betreiber hat noch keinen Datenschutzhinweis in dieser Sprache bereitgestellt. Frage vor der Eingabe personenbezogener Daten nach den vollst&auml;ndigen Informationen.'
            : 'The operator has not provided a privacy notice in this language. Ask for the complete information before submitting personal data.';
        $technical = $de
            ? 'Quantum Builder ist selbst hostbare Software. Diese Installation verarbeitet je nach Nutzung Konto- und Sitzungsdaten, App-Profile, Ziel-URLs, Vorschauen, Build-Verlauf und Artefakte. Die eigentliche erzeugte App und ihre Website haben eigene Datenwege und Datenschutzhinweise. Der Softwareanbieter ist nicht automatisch der Verantwortliche dieser Installation.'
            : 'Quantum Builder is self-hostable software. Depending on use, this installation processes account and session data, app profiles, target URLs, previews, build history and artifacts. The generated app and its website have separate data paths and privacy notices. The software provider is not automatically the controller of this installation.';
        $label = $de ? 'Technische Produktinformation' : 'Technical product information';
        $safe = htmlspecialchars(trim($notice), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $body = $safe === '' ? '<p role="status">' . $missing . '</p>' : '<div class="notice">' . $safe . '</div>';
        return '<!doctype html><html lang="' . $language . '"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<meta name="robots" content="noindex,nofollow"><title>' . $title . ' | Quantum Builder</title>'
            . '<style>html{color-scheme:light dark}body{font:1rem/1.6 system-ui,sans-serif;max-width:48rem;margin:auto;padding:1.25rem;overflow-wrap:anywhere}nav{display:flex;flex-wrap:wrap;gap:1rem}.notice{white-space:pre-wrap}a:focus-visible{outline:2px solid currentColor}</style></head><body>'
            . '<nav aria-label="Language"><a href="?lang=de" lang="de">Deutsch</a><a href="?lang=en" lang="en">English</a></nav>'
            . '<main><h1>' . $title . '</h1>' . $body . '<h2>' . $label . '</h2><p>' . $technical . '</p></main>'
            . '<p><a href="./">' . ($de ? 'Zur&uuml;ck' : 'Back') . '</a></p></body></html>';
    }

    private function __construct() {}
}
