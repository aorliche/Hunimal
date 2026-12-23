<? set_include_path('/home3/calmprepared/public_html/'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Hunimal.org</title>
    <? include('generic.php'); ?>
</head>
<body>
    <h1>Hunimal.org</h1>
    <? include('menu.php'); ?>
    <div id="container">
        <? include('navbar.php'); ?>
        <div id="main">
            <h2>Geometry, signal processing, and number systems.</h2>
            <p>Welcome to my website! Here I give examples of and talk about concepts in geometry,
            mathematics, signal processing, and the Hunimal number 
            system that I invented.</p>
            <p>Click the links on the left to check out each of these topics!</p>
			<big><? include 'latest-post.php'; ?></big>
            <p><strong>December 23, 2026:</strong></p>
            <p>
                <a href='/SuperGopherWorld/'><img src='/image/SuperGopherWorld.png' width='800' style='border: 2px solid blue;'></a>
            </p>
            <p>We have created a Super Mario clone using everyone's favorite programming mascots!
            A level editor is included for making your own campaigns.</p>
            <p><strong>November 19, 2026:</strong></p>
            <p>
                <a href='/Store/'>
                    <img src='/Store/image/cards-store.png' height='300'>
                    <img src='/Store/image/Design5.png' height='300'>
                </a>
            </p>
            <p>Special holiday deal: 107-card decks, shirts, hats, and humber grab bags
            are all $5 off! Visit the <a href='/Store/'>store</a>.</p>
            <p><strong>October 29, 2026:</strong></p>
            <p>
                <a href='/Hunimal/Humbart.php'>
                    <img src='/Hunimal/image/humbart/Earthworm_Jim_Zote.png' height='300'>
                </a>
            </p>
            <p>We have created a gallery of some of the Humbart fans have created over the years.
                <a href='/Hunimal/Humbart.php'>Check it out!</a>
            </p>
            <p><strong>October 26, 2026:</strong></p>
            <p>
                <a href='/rogue/FolioOne.pdf'>
                    <img src='/rogue/Cover.png' width='300'>
                </a>
            </p>
            <p>Anton has published the first book of his re-imagining of the Star Wars universe,
            with anthropomorphic animals as the main characters.</p>
            <p><strong>October 24, 2026:</strong></p>
            <p>
                <a href='/image/shirts/Design4a_shop.png'>
                    <img src='/image/shirts/Design4a_shop.png' width='300'>
                </a>
                <a href='/image/shirts/Design4b_shop.png'>
                    <img src='/image/shirts/Design4b_shop.png' width='300'>
                </a>
            </p>
            <p>We have two new shirt designs in the store!</p>
            <p><strong>October 20, 2026:</strong></p>
			<p><a style='font-size: 20px;' href='/Hunimal/Poker.php'>Hunimal Poker!</a> Play a game of Texas Hold-Em using David's Hunimal deck.</p>
			<p><strong>February 26, 2022:</strong></p>
			<p><a style='font-size: 20px;' href='/Hunimal/Brochure/Contest.php'>Hunimaker Brochure contest!</a> Click this to go to the contest</p>
			<p><strong>September 6, 2021:</strong></p>
			<p><a style="font-size: 20px;" href="/Email/">You can now get @hunimal.org email accounts!</a></p>
			<p><strong>March 16, 2021:</strong></p>
			<p><a style="font-size: 20px;" href="/Hunimal/Font/">We now have a Font</a>! <span class="hunimal-font">&#x5500; &#x5515; &#x5590;</span></p>
			<p><strong>January 24, 2021:</strong></p>
			<p><a href="/Blog/" style="font-size: 20px">The Blog section is now up and running! </a></p>
            <p><strong>December 20, 2020:</strong></p>
            <p><a href="https://www.tinyurl.com/learnhunimal" style="font-size: 20px;">Learn Hunimal</a> - 
            I've created a Google Doc that has all the Hunimal numbers 00-99 for easy learning and reference.
            </p>
        </div>
    </div>
    <? include('footer.php'); ?>
</body>
</html>
