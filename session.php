<?php
                 $conn = mysqli_connect('localhost','root','','l1_nelson_db');  
                session_start();
                $n = isset($_SESSION['name'])?$_SESSION['name']:"";
                
?>