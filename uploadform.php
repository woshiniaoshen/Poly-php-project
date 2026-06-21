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

        $name= $_POST['name'];
        $phone=$_POST['phone'];
        $email=$_POST['email'];
        $password=$_POST['pword'];
        $address=$_POST['address'];

        /*echo $name;
        echo $phone;
        echo $email;
        echo $password;
        echo $_FILES["fileToUpload"]["name"];  */
        $target="./uploaded_pics/".$name."_".$_FILES["fileToUpload"]["name"];
        $result = move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],$target);
        
        $allowedType = array("image/jpg","image/gif","image/jpeg","image/png");

        if(in_array($_FILES["fileToUpload"]["type"],$allowedType))
        {
           if(checkuser($email))
            {
                header("Location:register.php?msg=login_failed_user");
            }
            else
            {
                savedata($email,$name,$password,$address,$phone,$target);
                header("Location:login.php?msg=registersc");
            }
        }
        else
        {
            echo"Invalid file type";
            header("Location:register.php?msg=login_failed");
        }

       
        function savedata($em,$nm,$pw,$add,$ph,$tgt)
        {
            $conn = mysqli_connect('localhost','root','','l1_nelson_db');
            $sql = "INSERT INTO member (Email, Name, Password,DeliveryAddress , PhoneNumber, ProfilePicture)
            VALUES ('$em','$nm','$pw','$add','$ph','$tgt')";
            $result = mysqli_query($conn, $sql);
            if($result)
            {
                echo"Thank you, Your Feedback has been submitted";
            }
            else
            {
                echo"failed to write to database";
            }
        }

        function checkuser($em)
        {
            $conn = mysqli_connect('localhost','root','','l1_nelson_db');
            $sql = "SELECT * FROM member
            where Email = '$em'";
            $result = mysqli_query($conn, $sql);
            $resultCheck = mysqli_num_rows($result);
            return $resultCheck;
        }
    ?>
</body>
</html>