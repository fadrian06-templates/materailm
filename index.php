<?php

require 'vendor/autoload.php';

Flight::view()->preserveVars = false;

Flight::route('GET /', static function (): void {
  Flight::redirect('/html');
});

Flight::route('GET /html/*', static function (): void {
  $pageName = 'index';

  if (!in_array(Flight::request()->url, ['/html/', '/html'])) {
    $pageName = str_replace(['.html', '/html/'], '', Flight::request()->url);
  }

  Flight::render("free/pages/$pageName", [], 'page');

  if (str_starts_with($pageName, 'authentication-')) {
    Flight::render('free/layouts/authentication', [], 'page');
  } else {
    Flight::render('free/layouts/dashboard', [], 'page');
  }

  Flight::render('free/layouts/base');
});

Flight::start();
