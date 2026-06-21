<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="./_css/cssReset.css">
    <link rel="stylesheet" href="./_css/global.css">
    <link rel="stylesheet" href="./_css/aboutus.css">
    <!-- <script src="./js/home.js"></script> -->
    <?php include 'session.php';?>
    <style>
          <?php
    include './_css/global.css';
    ?>  
    </style>
</head>
<body>
    <?php include 'header.php';?>
    
    <main>
        <section id="abanner">
            <h2 id="weare">we are urbanware</h2>
            <p id="now">Now we are offering a convenient way to purchase our products online. We invite <br> you to take some time to browse through our catalogue. Do not hesitate <br> to e-mail or give us a call if you have any queries on any product you are <br> interested in. Let our professional and friendly sales team be of service to you.</p>
        </section>
        <section id="midcont">
            <p id="abt1">ABOUT US</p>
            <P id="yh">Yong Huat Hardware</P>
            <p class="txt">Our team has over 20 years of experience in sourcing and supply of quality hardware products from Europe and the Asia Pacific region. The wide range of hardware products supplied ranges from industrial, power and air tools to marine hardware. Our products are quality-assured yet affordable.</p>
            <p class="txt">We value all our customers and are highly dedicated towards satisfying their needs. We go the EXTRA mile to add value for them. Besides sourcing for products based on their specifications and ensuring timely delivery, we further “value-add” our service by fabricating, installing, designing and building the product on request by our customers. At Yong Huat Hardware, we aim to be a one-stop total solution provider for our customers.</p>
            <p class="txt">We believe in maintaining a long term relationship with our customers and business associates. Besides serving with integrity and upholding honesty in our business dealings, we actively embrace continuous innovation by constantly updating our product knowledge so as to better engage our customers in the long run.</p>
        </section>
        <section id="abtcont"> 
            <div id="ct1">
                <img src="./images/thumbnail-abt1.jpg" alt="">
                <p class="title">Our Vision</p>
                <p class="txt2">To be the preferred Neighbourhood and Industrial <br> hardware store, a one-stop total solution provider.</p>
            </div>
            <div id="ct2">
            <img src="./images/thumbnail-abt2.jpg" alt="">
                <p class="title">Our Mission</p>
                <p class="txt2">To create a superior buying experience for <br> our Valued Customers that translates into <br> customer loyalty. </p>
            </div>
            <div id="ct3">
            <img src="./images/thumbnail-abt3.jpg" alt="">
                <p class="title">Our Values</p>
                <p class="txt2">Our TEAM is committed to serve and add <br> value for YOU. </p>
            </div>
        </section>
    </main>
    <?php include 'footer.php';?>
    <script src="./js/jquery-1.12.4.js"></script>
    <script src="./js/home.js"></script>
</body>
</html>