<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="./_css/cssReset.css">
    <link rel="stylesheet" href="./_css/global.css">
    <link rel="stylesheet" href="./_css/product.css">
    <?php include 'session.php';?>
    <style>
            <?php

        include './_css/product.css';
        include './_css/global.css';
    ?>
    </style>
    <!-- <script src="./js/home.js"></script> -->
</head>
<body>
    <?php include 'header.php';?>
    <main>
        <section id="pro-cont">
            <form method="post" id="try-cont" >
                <!-- <p id="hd">PRODUCTS</p> -->
                <?php 
                        

                        $filter ="";
                        if(isset($_POST['cate']))
                        {
                            $cate= $_POST['cate'];
                            $newcat=0;
                            if($cate== "PAINT + ACCESSORIES"){
                                $newcat=1;
                                $filter=" WHERE CategoryID='$newcat'";
                            }
                            else if($cate== "HOUSEWARE"){
                                $newcat=2;
                                $filter=" WHERE CategoryID='$newcat'";
                            }
                            elseif($cate== "GENERAL HARDWARE"){
                                $newcat=3;
                                $filter=" WHERE CategoryID='$newcat'";
                            }
                            elseif($cate== "PRODUCTS"){
                                $newcat=3;
                                $filter="";
                            }
                        }
                        $sql_ = "SELECT * FROM product".$filter;
                        $product_list = mysqli_query ( $conn, $sql_);
                    ?>
                    <div id="btn-cont">
                        <div class="btn-cont2">
                            <div class="btn3">
                            <input type="submit" name="cate" value="PRODUCTS">
                            </div>
                            <div class="btn3">
                            <input type="submit" name="cate" value="PAINT + ACCESSORIES">
                            </div>
                        </div>
                        <div class="btn-cont2">
                            <div class="btn3">
                            <input type="submit" name="cate" value="HOUSEWARE">
                            </div>
                            <divclass="btn3">
                            <input type="submit" name="cate" value="GENERAL HARDWARE">
                            </div>
                        </div>
                    </div>


            </form>
            <hr>
            <div id="duct-cont">
                <p id="hd">PRODUCTS</p>
                    <div id="list-cont">
                        <?php While ( $one_product = mysqli_fetch_assoc($product_list)  ) { ?>   
                            <div>
                            <p id="pname"><?php echo $one_product['ProductName'];?></p>
                                <?php $img =  $one_product['Location']; ?>
                                <a href="product_detail.php?ID=<?php echo $one_product['ProductID'];?>"><img src="./images/<?php echo $img?>" alt="img"></a>
                                <p id="pdesc"><?php echo $one_product['ProductDescription'];?></p>
                                <p id="price">$<?php echo $one_product['UnitPrice'];?>.00</p>
                                <form action="cart.php">
                                <input type="submit" name="cate" value="Add to Cart" id="atc">
                                </form>
                            </div>
                        <?php }  ?>
                    </div>
            </div>
        </section>
    </main>
    <?php include 'footer.php';?>
    <script src="./js/jquery-1.12.4.js"></script>
    <script src="./js/home.js"></script>
</body>
</html>