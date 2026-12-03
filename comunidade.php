<?php
/* Botão "Entrar na comunidade" das mensagens de WhatsApp.
   A Meta não aceita link do WhatsApp (chat.whatsapp.com, wa.me) em botão de modelo, então o botão
   aponta para https://ambaralternativewebinar.com.br/comunidade.php e aqui redirecionamos para o convite.
   Link mudou? Coloque o novo no ~/.ambar_capi.json, chave "comunidade_url" (o modelo da Meta não muda).
   Sem a chave, usa o mesmo convite da página de obrigado do Ingresso + Comunidade. */
require __DIR__ . '/capi-lib.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$PADRAO = 'https://chat.whatsapp.com/LHWUwU7OoCYDlatNQxKcsG';
$url = trim((string)(capi_config()['comunidade_url'] ?? ''));
if ($url === '') $url = $PADRAO;

if (!preg_match('#^https://(chat\.whatsapp\.com|wa\.me|(www\.)?whatsapp\.com)/[A-Za-z0-9/?=&_.-]+$#', $url)) {
  capi_log('ERRO comunidade: comunidade_url invalida na configuracao');
  http_response_code(503);
  header('Content-Type: text/html; charset=utf-8');
  echo '<p>O link da comunidade está indisponível no momento. Fale com a Âmbar: '
     . '<a href="https://wa.me/5511927394858">(11) 92739-4858</a></p>';
  exit;
}
header('Location: ' . $url, true, 302);
