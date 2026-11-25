<? set_include_path('/home3/calmprepared/public_html/'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Hunimal Store</title>
    <? include('generic.php'); ?>
	<link rel='stylesheet' href='style/store.css'>
	<script src='script/store.js'></script>
</head>
<body>
    <h1>Hunimal Store: Shirts, 3D Prints, and Crypto</h1>
    <? include('menu.php'); ?>
    <div id="container">
        <? include('navbar.php'); ?>
        <div id="main">
			<? include('store-menu.php'); ?>
			<h2>Welcome to the hunimal store!</h2>
            <p><strong>All items are five dollars off for the 2026 holiday season!</strong></p>
			<div id='store-items' style='min-width: 700px;'>
                <div class='item' data-available>
                    <div class='item-data'>
                        <img class='pic' src='image/Design3.png' height='96' alt='Hunimal Shirt Design'>
                        <div class='title'>
                            <a href='Shirts.php' style='color: white;'>Hunimal Shirts and Hats</a>
                        </div>
                        <div class='price'>
                            Price: $<span class='hunimal-font'>&#x5530;.&#x5500;</span> per Shirt
                            <!--Price: $<span class='hunimal-font'>&#x5542;.&#x5500;</span> per Hat-->
                        </div>
                        <div class='desc'>
                            Custom hunimal shirts with several designs. Available in S,M,L,XL sizes.
                        </div>
                    </div>
                </div>
                <div class='item' data-available>
                    <div class='item-data'>
                        <img class='pic' src='image/cards-store.png' height='96' alt='Hunimal Cards Design'>
                        <div class='title'>
                            <a href='Cards.php' style='color: white;'>Hunimal 107-Card Decks</a>
                        </div>
                        <div class='price'>
                            Price: $<span class='hunimal-font'>&#x5515;.&#x5500;</span> per Deck
                        </div>
                        <div class='desc'>
                            Hunimal-themed 107-card decks. Two complete equivalents of a typical 52-card deck with added hunimal numbering.
                        </div>
                    </div>
                </div>
				<div class='item' data-available>
					<div class='item-data'>
						<img class='pic' src='image/hun-print-icon1.jpg' height='96' alt='Hunimal 3D Prints'>
						<div class='title'>
							<a href="3DPrints.php">Bag of 10 Random Hunimal 3D Prints</a>
						</div>
						<div class='price'>
							Price: $<span class='hunimal-font'>&#x5510;.&#x5500;</span> per 10 Random Digits
						</div>
						<div class='desc'>
							10 random 3D Printed Hunimal digits from <span class='hunimal-font'>&#x5500;-&#x5599;</span> that are about 2 inches in size. From a random grab bag.
						</div>
					</div>
				</div>
				<!--<div class='item' data-coming-soon>
					<div class='item-data'>
						<img class='pic' src='image/pig96.png' alt='Pigcoin Pig $$'>
						<div class='title'>
							<a href="">New American Dollar: Codename 'Pigcoin' Democratic Cryptocurrency</a>
						</div>
						<div class='price'>
							Price: $1 for 1 NAD
						</div>
						<div class='desc'>
							An experimental cryptocurrency currently under development by the owners of Hunimal.org.
						</div>
					</div>
					<div class='coming-soon'>
						Coming soon!
					</div>-->
				</div>
			</div>
        </div>
    </div>
    <? include('footer.php'); ?>
</body>
</html>
