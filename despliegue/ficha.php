<?php
declare(strict_types=1);
ini_set('display_errors','0');
$url = $_SERVER['REQUEST_URI'] ?? '/';
if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    http_response_code(405); exit;
}
$base = 'http://127.0.0.1/preverix-d4-eclipse/';
header("Content-Security-Policy: default-src 'none'; style-src 'self'; form-action 'none'; frame-ancestors 'none'; base-uri 'none'");
header('X-Content-Type-Options: nosniff');
if ($url === '/estilos.css') {
    header('Content-Type: text/css; charset=utf-8');
    readfile($base.'estilos.css'); exit;
}
if (!in_array($url, ['/', '/?p=ficha'], true)) { http_response_code(404); exit; }
$page = file_get_contents($base.'?p=ficha');
if (!$page || !str_contains($page, 'Ficha del caso')) { http_response_code(503); exit('Ficha temporalmente no disponible.'); }
$doc = new DOMDocument();
@$doc->loadHTML('<?xml encoding="UTF-8">'.$page);
$xp = new DOMXPath($doc);
foreach ($xp->query('//nav|//button|//input[@type="hidden"]') as $item) $item->parentNode->removeChild($item);
foreach ($xp->query('//label/input|//label/select') as $item) {
    $value = $item->tagName === 'input' ? $item->getAttribute('value') : $xp->evaluate('string(option[@selected])',$item);
    $field = $doc->createElement('b');
    $field->appendChild($doc->createTextNode($value));
    $item->parentNode->replaceChild($field,$item);
}
foreach ($xp->query('//form') as $form) {
    $section=$doc->createElement('section'); $section->setAttribute('class','panel');
    while ($form->firstChild) $section->appendChild($form->firstChild);
    $form->parentNode->replaceChild($section,$form);
}
header('Content-Type: text/html; charset=utf-8');
echo $doc->saveHTML($doc->documentElement);
