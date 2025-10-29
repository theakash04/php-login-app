<?php
declare(strict_types=1);

// simple and clean 5-theme setup
$THEMES = [
  'blue' => [
    'name' => 'Blue Theme',
    'vars' => [
      '--primary'        => '#3b82f6',
      '--background'     => '#f0f4ff',
      '--surface'        => '#ffffff',
      '--text-primary'   => '#1e293b',
      '--border'         => '#cbd5e1',
      '--input-bg'       => '#ffffff',
      '--shadow'         => '0 2px 6px rgba(0,0,0,0.1)',
    ],
    'body_bg' => 'none',
  ],

  'green' => [
    'name' => 'Green Theme',
    'vars' => [
      '--primary'        => '#22c55e',
      '--background'     => '#ecfdf5',
      '--surface'        => '#ffffff',
      '--text-primary'   => '#14532d',
      '--border'         => '#d1fae5',
      '--input-bg'       => '#ffffff',
      '--shadow'         => '0 2px 6px rgba(0,0,0,0.1)',
    ],
    'body_bg' => 'none',
  ],

  'gray' => [
    'name' => 'Gray Theme',
    'vars' => [
      '--primary'        => '#6b7280',
      '--background'     => '#f9fafb',
      '--surface'        => '#ffffff',
      '--text-primary'   => '#111827',
      '--border'         => '#e5e7eb',
      '--input-bg'       => '#ffffff',
      '--shadow'         => '0 2px 4px rgba(0,0,0,0.08)',
    ],
    'body_bg' => 'none',
  ],

  'dark' => [
    'name' => 'Dark Theme',
    'vars' => [
      '--primary'        => '#818cf8',
      '--background'     => '#111827',
      '--surface'        => '#1f2937',
      '--text-primary'   => '#f1f5f9',
      '--border'         => '#374151',
      '--input-bg'       => '#1f2937',
      '--shadow'         => '0 2px 8px rgba(0,0,0,0.4)',
    ],
    'body_bg' => 'none',
  ],

  'red' => [
    'name' => 'Red Theme',
    'vars' => [
      '--primary'        => '#ef4444',
      '--background'     => '#fef2f2',
      '--surface'        => '#ffffff',
      '--text-primary'   => '#7f1d1d',
      '--border'         => '#fecaca',
      '--input-bg'       => '#ffffff',
      '--shadow'         => '0 2px 6px rgba(0,0,0,0.1)',
    ],
    'body_bg' => 'none',
  ],
];

// helper to pick active theme (GET > SESSION > default)
function select_theme(string $default = 'red'): array {
  global $THEMES;
  if (session_status() === PHP_SESSION_NONE) session_start();
  $key = $_GET['theme'] ?? ($_SESSION['theme'] ?? $default);
  if (!isset($THEMES[$key])) { $key = $default; }
  $_SESSION['theme'] = $key;
  return ['key' => $key, 'data' => $THEMES[$key]];
}

