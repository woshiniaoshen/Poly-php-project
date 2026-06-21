<header>
        <nav id="nav1">
            <ul id="abt">
                <li><a href="./aboutus.php">ABOUT US</a></li>
                
            </ul>
            <ul id="login">

                <?php if($n != "") {?>
                    Welcome,<?php echo $n?>
                    <br>    
                    <a href="./logout.php">Log out</a>
                    
                <?php } else { ?>
                    <li><a href="./login.php">LOGIN</a></li>
                <li id="or">OR</li>
                <li><a href="./register.php">REGISTER</a></li>  
                <?php } ?>
                
            </ul>
            <a href="#">
                <ul id="carts">
                
                    <li >YOUR CART</li>
                    <li><img src="./images/trolley.png" alt="CART"><a href="./index.php"></a></li>
                    <li>S$0.00</li>
                </ul>
            </a>
            
        </nav>
        <br>
        <nav id="nav2">
            <a href="./index.php"><img src="./images/logo-2.png" alt="Logo" id="logo"></a>
            <ul>
                <li><a href="./index.php">HOME</a></li>
                <li><a href="./product.php">PRODUCTS</a></li>
                <li><a href="./contactus.php">CONTACT US</a></li>
                <li><a href="./search.php">SEARCH<img src="./images/search.png" alt=""></a></li>
            </ul>
            
        </nav>
        <nav id="nav3">
            <ul id="n3login">
            <?php if($n != "") {?>
                    Welcome,<?php echo $n?>
                    <br>    
                    <a href="./logout.php">Log out</a>
                    
                <?php } else { ?>
                    <li><a href="./login.php">LOGIN</a></li>
                <li id="or">OR</li>
                <li><a href="./register.php">REGISTER</a></li>  
                <?php } ?>
            </ul>
            <ul id="n3tab">
                <li><a href="./index.php">HOME</a></li>
                <li><a href="./aboutus.php">ABOUT</a></li>
                <li><a href="./product.php">PRODUCTS</a></li>
                <li><a href="./contactus.php">CONTACT US</a></li>
                <li><a href="./search.php">SEARCH<img src="./images/search.png" alt=""></a></li>
            </ul>
        </nav>
        <div id="try">
            <ul id="n5login">
            <?php if($n != "") {?>
                    Welcome,<?php echo $n?>
                    <br>    
                    <a href="./logout.php">Log out</a>
                    
                <?php } else { ?>
                    <li><a href="./login.php">LOGIN</a></li>
                <li id="or">OR</li>
                <li><a href="./register.php">REGISTER</a></li>  
                <?php } ?>
            </ul>
            <nav id="nav5">
                
                <ul id="n5tab">
                    <li><b>NAVIGATION</b></li>
                    <li><a class="nav-link" href="./index.php">HOME</a></li>
                    <li><a class="nav-link" href="./aboutus.php">ABOUT</a></li>
                    <li><a class="nav-link" href="./product.php">PRODUCTS</a></li>
                    <li><a class="nav-link" href="./contactus.php">CONTACT US</a></li>
                    <li><a class="nav-link" href="./search.php">SEARCH<img src="./images/search.png" alt=""></a></li>
                </ul>
                <div id="hamburger">
                    <span class="bar"></span>
                    <span id="bar2" class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
        <nav id="nav4">
            <a href="./index.php"><img src="./images/logo-2.png" alt="Logo" id="n4logo"></a>
            <a href="#">
                <ul id="n4carts">
                
                    <li id="crt">YOUR CART</li>
                    <li><img src="./images/trolley.png" alt="CART"><a href="index.php"></a></li>
                    <li>S$0.00</li>
                </ul>
            </a>
            
        </nav>

    </header>