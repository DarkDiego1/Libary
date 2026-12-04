<?php
if (!defined('APP_UI')) {
    http_response_code(403);
    exit;
}

function ui_head(string $title): void {
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $favicon = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 32'%3E%3Cpath d='M16.8 4C10.8 5.6 5.2 11.4 2.8 21.2C7.8 19.8 12.6 20.2 16.8 23.6V4Z' fill='%231b1f24'/%3E%3Cpath d='M19.2 4C25.2 5.6 30.8 11.4 33.2 21.2C28.2 19.8 23.4 20.2 19.2 23.6V4Z' fill='%23a6322b'/%3E%3C/svg%3E";
    echo <<<HTML
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$safeTitle} · Archivo de Berk</title>
    <link rel="icon" type="image/svg+xml" href="{$favicon}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Source+Serif+4:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
HTML;
}

function ui_backdrop(): void {
    echo <<<HTML
    <div class="berk-watermark" aria-hidden="true">
        <!-- Minimalist soaring Night Fury silhouette sketch -->
        <svg class="wm-dragon" viewBox="0 0 260 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M130 62C122 54 114 49 102 47C82 44 54 52 24 68C48 72 68 79 86 92C72 96 58 103 44 112C70 109 94 110 116 118C121 128 125 142 126 156L114 166C121 165 126 166 130 171C134 166 139 165 146 166L134 156C135 142 139 128 144 118C166 110 190 109 216 112C202 103 188 96 174 92C192 79 212 72 236 68C206 52 178 44 158 47C146 49 138 54 130 62Z" fill="currentColor"/>
            <path d="M124 58L120 42L128 50L130 38L132 50L140 42L136 58Z" fill="currentColor"/>
        </svg>

        <!-- Minimalist Nordic archipelago compass rose sketch -->
        <svg class="wm-compass" viewBox="0 0 220 220" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="110" cy="110" r="88" stroke="currentColor" stroke-width="1.2" stroke-dasharray="4 5"/>
            <circle cx="110" cy="110" r="64" stroke="currentColor" stroke-width="1"/>
            <circle cx="110" cy="110" r="8" stroke="currentColor" stroke-width="1.2"/>
            <path d="M110 12L120 96L208 110L120 124L110 208L100 124L12 110L100 96L110 12Z" stroke="currentColor" stroke-width="1.2"/>
            <path d="M44 44L102 102M176 44L118 102M176 176L118 118M44 176L102 118" stroke="currentColor" stroke-width="0.9"/>
        </svg>
    </div>
HTML;
}

function ui_header(string $heading, string $subtitle = ''): void {
    $safeHeading = htmlspecialchars($heading, ENT_QUOTES, 'UTF-8');
    $safeSubtitle = htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8');

    // Crisp Night Fury prosthetic tail-fin emblem (charcoal left fin, Hiccup crimson right fin with subtle white emblem)
    $tailMark = '<svg class="tail-mark" viewBox="0 0 42 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<path d="M19.6 5C12.2 7 5.8 13.6 3 25.4C9.1 23.6 14.8 24.1 19.6 28.2V5Z" fill="#1b1f24"/>'
        . '<path d="M22.4 5C29.8 7 36.2 13.6 39 25.4C32.9 23.6 27.2 24.1 22.4 28.2V5Z" fill="#a6322b"/>'
        . '<path d="M26.8 15.2C28.8 15.5 30.6 16.9 31.6 19.1C29.8 18.8 28.1 18.9 26.8 19.7V15.2Z" fill="#fcf9f2" fill-opacity="0.72"/>'
        . '<path d="M21 2.5V32.5" stroke="#8d6e47" stroke-width="1.5" stroke-linecap="round"/>'
        . '<path d="M19.6 9.5H22.4M19.6 21.5H22.4" stroke="#fcf9f2" stroke-width="1.1" stroke-linecap="round"/>'
        . '</svg>';

    echo <<<HTML
    <header class="page-header">
        <div class="header-top">
            <div class="header-titles">
                <span class="eyebrow">Archivo de Berk</span>
                <h1>{$safeHeading}</h1>
            </div>
            {$tailMark}
        </div>
HTML;
    if ($safeSubtitle !== '') {
        echo "<p class=\"subtitle\">{$safeSubtitle}</p>";
    }
    echo '</header>';
}

function ui_scripts(): void {
    echo '<script src="js/app.js" defer></script>';
}
