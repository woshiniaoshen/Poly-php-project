<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="./_css/cssReset.css">
    <link rel="stylesheet" href="./_css/global.css">
    <link rel="stylesheet" href="./_css/search.css">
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
        <section id="sr">
            <p id="head1">SEARCH</p>
            <p id="sr2">Search for Product</p>
            <form action="">
                <div id="sr3">
                <input type="text" name="" id="">
                </div>
                <input type="submit" value="Search">
            </form>
        </section>
    </main>
    <?php include 'footer.php';?>
    <script src="./js/jquery-1.12.4.js"></script>
    <script src="./js/home.js"></script>
</body>
</html>