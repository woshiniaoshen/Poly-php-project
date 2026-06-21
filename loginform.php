<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
            echo $email=$_POST['email'];
            echo $password=$_POST['pword'];

            checkuser($email,$password);

            function checkuser($em ,$pw)
            {
                $conn = mysqli_connect('localhost','root','','l1_nelson_db');
                $sql = "SELECT * FROM member
                where Email  = '$em' AND Password = '$pw'";
                $result = mysqli_query($conn, $sql);
                $oneresult = mysqli_fetch_assoc($result);
                $n = $oneresult['Name'];
                $resultCheck = mysqli_num_rows($result);
                if ($resultCheck)
                {
                   session_start();

                   $_SESSION['email'] = $em;
                   $_SESSION['name'] = $n;
                    header("Location:index.php");
                }
                else{
                    header("Location:login.php?msg=login_failed");
                }
            }
    ?>
</body>
</html>