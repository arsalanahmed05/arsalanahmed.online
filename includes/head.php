<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $title; ?></title>
  <meta name="description" content="<?php echo $desc; ?>">
  <link rel="canonical" href="https://arsalanahmed.online/<?php echo $page === 'home' ? '' : $page; ?>">
  <meta name="theme-color" content="#0b0b0b">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo $title; ?>">
  <meta property="og:description" content="<?php echo $desc; ?>">
  <meta property="og:url" content="https://arsalanahmed.online/<?php echo $page === 'home' ? '' : $page; ?>">
  <meta property="og:image" content="https://arsalanahmed.online/assets/images/arsalan-portrait.webp">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/assets/images/logo/aa05-icon-512.png">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@400;500;600;700&family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/style.css"); ?>">

  <!-- Schema: Person -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Person",
    "name": "Arsalan Ahmed",
    "jobTitle": "Global Sourcing & Supply Chain Partner",
    "url": "https://arsalanahmed.online/",
    "email": "mailto:info@arsalanahmed.online",
    "image": "https://arsalanahmed.online/assets/images/arsalan-portrait.webp",
    "knowsAbout": ["Product sourcing", "Apparel manufacturing", "Freight forwarding", "E-commerce store setup", "Supply chain"],
    "areaServed": ["United States", "Canada", "United Kingdom", "Middle East"]
  }
  </script>
</head>
<body class="page-<?php echo $page; ?>">
