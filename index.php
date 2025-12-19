<?php

require 'vendor/autoload.php';

Flight::view()->preserveVars = false;

Flight::route('GET /', static function (): void {
  Flight::redirect('/html');
});

Flight::route('GET /html/*', static function (): void {
  $pageName = 'index';

  if (Flight::request()->url !== '/html/') {
    $pageName = str_replace(['.html', '/html/'], '', Flight::request()->url);
  }

  Flight::render("free/pages/$pageName", [], 'page');
  Flight::render('free/layout');
});

Flight::start();
