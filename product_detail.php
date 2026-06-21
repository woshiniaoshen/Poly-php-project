<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
    <link rel="stylesheet" href="./_css/cssReset.css">
    <link rel="stylesheet" href="./_css/global.css">
    <?php include 'session.php';?>
    <style>
            <?php

        include './_css/productdetail.css';
        include './_css/global.css';
    ?>
    </style>

    <!-- <script src="./js/home.js"></script> -->
</head>
<body>
    <?php include 'header.php';?>
    <main>
        <section id="detail-cont">
            <?php
                $filter ="";
                if(isset($_GET['ID'])){
                    $id = $_GET['ID'];
                    $filter = "WHERE ProductID=$id";
                }

                $sql = "SELECT * FROM product ". $filter;

                $selectedProduct = mysqli_query($conn,$sql);
            
                $product = mysqli_fetch_assoc($selectedProduct);

                
            ?>
            <form action="" id="form-cont">
                <div>
                <img src="./images/<?php echo $product['Location']?>" alt="img">
                </div>
                <div id="form2">
                <p id="pname"><?php echo $product['ProductName']; ?></p>
                <p id="pdesc"><?php echo $product['ProductDescription']; ?></p>
                <p id="price">$<?php echo $product['UnitPrice'];?>.00</p>
                <input type="submit" name="cate" value="Add to Cart" id="atc">
                </div>
            </form>
        </section>
    </main>
    <?php include 'footer.php';?>
    <script src="./js/jquery-1.12.4.js"></script>
    <script src="./js/home.js"></script>
</body>
</html>