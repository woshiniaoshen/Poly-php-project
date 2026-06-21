<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="./_css/cssReset.css">
    <link rel="stylesheet" href="./_css/global.css">
    <link rel="stylesheet" href="./_css/contactus.css">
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
        <section id="bdy">
            <p id="cnt1">CONTACT US</p>
            <p id="rdy1">we ready for your questions and feedbacks</p>
        <div class="map-responsive">
        <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7322076661912!2d103.85181611533109!3d1.3369290619878402!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da176fa27039bf%3A0x9296c8c1aceaac9f!2sUrbanWare%20%7C%20Yong%20Huat%20Hardware%20Pte%20Ltd!5e0!3m2!1sen!2ssg!4v1626528667153!5m2!1sen!2ssg" 
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe> -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7322076661912!2d103.85181611533109!3d1.3369290619878402!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da176fa27039bf%3A0x9296c8c1aceaac9f!2sUrbanWare%20%7C%20Yong%20Huat%20Hardware%20Pte%20Ltd!5e0!3m2!1sen!2ssg!4v1626528667153!5m2!1sen!2ssg" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        <div id="cnt-cont">
            <div>
                <img src="./images/icon-cnt1.png" alt="">
                <p class="title">address</p>
                <p>Blk 47 #01-136 Toa Payoh Lor 6 <br> 310047 Singapore</p>
            </div>
            <div>
                <img src="./images/icon-cnt2.png" alt="">
                <p class="title">phone</p>
                <p>+65 6251 0826</p>
            </div>
            <div>
                <img src="./images/icon-cnt3.png" alt="">
                <p class="title">email</p>
                <p>Sales@urbanware.com.sg</p>
            </div>
        </div>
        <p id="pls">please feel free to ask us anything or give us your valuable feedback <br>
        for us to improve ourselves to serve you better</p>
        <form action="http://jkorpela.fi/cgi-bin/echo.cgi" id="form1">
            <div id="txt1">
                <input type="text" name="Name" class="txt txt2" placeholder="Name">
                <input type="text" name="Email" class="txt" placeholder="Email">
            </div>
            <div>
                <input type="text" name="Phone" class="txt  txt2" placeholder="Phone">
                <input type="text" name="Subject" class="txt" placeholder="Subject">
            </div>
            <textarea name="Message" id="ta"  placeholder="Your message"></textarea>
            <input type="submit" value="SEND MESSAGE">
        </form>
        </section>
    </main>
    <?php include 'footer.php';?>
    <script src="./js/jquery-1.12.4.js"></script>
    <script src="./js/home.js"></script>
</body>
</html>