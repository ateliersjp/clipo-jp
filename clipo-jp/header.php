<?php status_header(200); ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<title>clipo.jp - クリックポスト伝票印刷</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="wrapper">
<header id="header" role="banner">
<aside class="external-link">
<a href="https://clickpost.jp/" target="_blank">〒</a>
</aside>
<nav><span id="current-file"></span>&nbsp;(<span id="file-counter">0</span>)</nav>
<aside class="hamburger-menu">
<label for="menu-toggle">
<i class="fa-solid fa-bars"></i>
</label>
</aside>
<input type="checkbox" id="menu-toggle">
<ul class="menu">
<li><a href="#" onclick="print()"><i class="fa-solid fa-print"></i>印刷</a></li>
<li><a href="#" onclick="clearPDF()"><i class="fa-solid fa-trash"></i>すべて削除</a></li>
<li><a href="#" onclick="showHelp()"><i class="fa-solid fa-question-circle"></i>ヘルプ</a></li>
</ul>
</header>
<div id="container">
<main id="content" role="main">
