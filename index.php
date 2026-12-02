<?php
/* ==========================================================
   arsalanahmed.online — simple router
   URL: /services  ->  views/services.php
   ========================================================== */

$page = isset($_GET['page']) ? trim($_GET['page'], '/') : 'home';
if ($page === '') { $page = 'home'; }

/* Page titles + SEO descriptions (edit here) */
$pages = [
  'home' => [
    'title' => 'Arsalan Ahmed | Global Sourcing & Supply Chain Partner',
    'desc'  => 'Arsalan Ahmed helps brands source products, manufacture apparel, ship freight and launch e-commerce stores. One partner for the US, Canada, UK and Middle East.'
  ],
  'services' => [
    'title' => 'Services | Sourcing, Apparel Manufacturing, Freight & E-commerce Setup',
    'desc'  => 'Product sourcing agent, private-label apparel manufacturing, door-to-door freight and complete e-commerce store setup, handled by one partner.'
  ],
  'about' => [
    'title' => 'About Arsalan Ahmed | Freight Professional & Apparel Manufacturer',
    'desc'  => 'Freight professional from a family apparel manufacturing business, helping buyers in the US, Canada, UK and Middle East source, make, ship and sell.'
  ],
  'contact' => [
    'title' => 'Contact Arsalan Ahmed | Start Your Sourcing or Shipping Project',
    'desc'  => 'Tell me what you want to source, make, ship or sell. Email info@arsalanahmed.online or send a brief through the form.'
  ],
];

if (!isset($pages[$page]) || !file_exists(__DIR__ . "/views/$page.php")) {
  http_response_code(404);
  $page = '404';
  $pages['404'] = ['title' => 'Page not found | Arsalan Ahmed', 'desc' => 'This page does not exist.'];
}

$title = $pages[$page]['title'];
$desc  = $pages[$page]['desc'];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
include __DIR__ . "/views/$page.php";
include __DIR__ . '/includes/footer.php';
