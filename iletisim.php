<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }
function al($k) { return trim((string)($_POST[$k] ?? '')); }
function satir($v) { return str_replace(["\r", "\n"], ' ', $v); }

$ad = satir(al('ad'));
$eposta = al('eposta');
$telefon = satir(al('telefon'));
$mesaj = al('mesaj');

$ok = al('website') === '' && al('onay') !== '' && $ad !== '' && $mesaj !== ''
   && strlen($mesaj) <= 16000 && filter_var($eposta, FILTER_VALIDATE_EMAIL);

if ($ok) {
    $konu = '=?UTF-8?B?' . base64_encode('Web sitesi mesajı: ' . $ad) . '?=';
    $govde = "Ad Soyad: $ad\nE-posta: $eposta\nTelefon: $telefon\n\n$mesaj";
    $baslik = "From: info@akyuzakturk.av.tr\r\nReply-To: $eposta\r\n"
            . "Content-Type: text/plain; charset=UTF-8";
    $ok = mail('info@akyuzakturk.av.tr', $konu, $govde, $baslik);
}
header('Location: index.html?durum=' . ($ok ? 'ok' : 'hata') . '#iletisim');
