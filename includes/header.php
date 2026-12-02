<?php
$baseHref = '/Web_Sistem/';
$bodyClass = '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo $baseHref; ?>">
    <title>BPBD - SPK AHP-TOPSIS</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/modern.css" rel="stylesheet">
    <meta name="theme-color" content="#0a0f1e">
    <style>
        #pageLoader .loader-ring {
            width: 64px; height: 64px;
        }
    </style>
</head>
<body class="<?php echo $bodyClass; ?>">

<!-- Loading Overlay -->
<div id="pageLoader">
  <div class="loader-ring"></div>
  <p class="loader-text">BPBD Systems</p>
</div>

<script>
(function(){
  var loader = document.getElementById('pageLoader');
  if(!loader) return;
  window.addEventListener('pageshow', function(e){
    if(e.persisted) hideLoader();
  });
  if(document.readyState === 'complete' || document.readyState === 'interactive'){
    setTimeout(hideLoader, 350);
  } else {
    window.addEventListener('load', function(){ setTimeout(hideLoader, 300); });
  }
  function hideLoader(){
    loader.classList.add('hidden-loader');
    setTimeout(function(){
      if(loader.parentNode) loader.parentNode.removeChild(loader);
    }, 500);
  }
})();
</script>
