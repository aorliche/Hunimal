<? set_include_path('/home3/calmprepared/public_html/'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Super Gopher World</title>
    <!-- Generic Hunimal -->
    <? include('generic.php'); ?>
    <!-- Hunimal-specific -->
	<link rel="stylesheet" href="style/index.css">
    <link rel="icon" type="image/png" href="/super-gopher-world/favicon.png">
</head>
<body>
    <h1>Super Gopher World</h1>
    <? include('menu.php'); ?>
    <div id="container">
        <? include('navbar.php'); ?>
        <div id="main">
<?php
    $param = isset($_GET['editing']) ? '?editing=true' : '';
?>
			<iframe src='/super-gopher-world/<?= $param ?>' width=1210 height=700 style='border: none;'></iframe>
            <br>
            <p><img src='/super-gopher-world/snes/SNESControls.png'></p>
        </div>
    </div>
    <? include('footer.php'); ?>
</body>
</html>
