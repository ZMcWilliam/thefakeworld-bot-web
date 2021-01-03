<script async src="https://www.googletagmanager.com/gtag/js?id=UA-162956288-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-162956288-2');
</script>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
echo stripos($_SERVER['SERVER_PROTOCOL'],'https')===0 ? '<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">' : '' 
?>

<title><?php echo $head_title ?></title>

<meta name="description" content="<?php echo $head_description ?>">
<meta name="keywords" content="TheFakeWorld, TheFakeWorld Bot, Discord, Discord Bot" />
<meta name="author" content="TheFakeWorld">

<meta name="HandheldFriendly" content="true">
<meta name="apple-mobile-web-app-title" content="value">
<meta name="apple-mobile-web-app-capable" content="yes" />
<link rel="apple-touch-icon" sizes="180x180" href="/img/ico/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/img/ico/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/img/ico/favicon-16x16.png">
<link rel="manifest" href="/img/ico/site.webmanifest">
<link rel="mask-icon" href="/img/ico/safari-pinned-tab.svg" color="#22aa66">
<link rel="shortcut icon" href="/img/ico/favicon.ico">
<meta name="msapplication-TileColor" content="#2b5797">
<meta name="msapplication-config" content="/img/ico/browserconfig.xml">
<meta name="theme-color" content="#86acff">

<meta property="og:title" content="<?php echo $meta_title ?>">
<meta property="og:description" content="<?php echo $meta_description ?>">
<meta property="og:image" content="/img/ico/android-chrome-256x256.png">

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:700|Roboto&display=swap">
<link rel="stylesheet" href="/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/mdb.min.css">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "url": "https://bot.thefakeworld.net",
  "logo": "https://bot.thefakeworld.net/img/Logo.png"
}
</script>

<style>
.button_slide {
  color: #FFF;
  font-weight: 500;
  border: 2px solid #7289DA;
  border-radius: 5px;
  display: inline-block;
  cursor: pointer;
  box-shadow: inset 0 0 0 0 #7289DA;
  -webkit-transition: ease-out 0.4s;
  -moz-transition: ease-out 0.4s;
  transition: ease-out 0.4s;
}

.button_slide:hover {
  box-shadow: inset 400px 0 0 0 #7289DA;
}

.navbar-dark .navbar-nav .nav-link {
    color: hsl(0deg 0% 100%);
}

.navbar-dark .navbar-nav .nav-link:hover {
    background-color: #464e57;
}

a:hover {
    color: #CDCECF;
    text-decoration: none;
}

footer a {
    color: #bdbdbd;
}
nav a {
    color: #FFFFFF;
}
}

</style>
