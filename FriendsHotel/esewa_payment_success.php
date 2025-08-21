<?php
    include'db_configure.php' ;

    // Check if the required parameters are set in the URL
if (isset($_GET['oid']) && isset($_GET['amt']) && isset($_GET['refId'])) {
    $od = $_GET['oid'];
    echo $od;
    $od = (int)$od;
    $paymentsuccess = "UPDATE `reservation` SET `online_payment` = 'paid' WHERE `rev_id` = $od";

    // Execute the query
    if (mysqli_query($conn, $paymentsuccess)) {
       ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="homeStyle.css" />
        <title>Friend's: Reservation success</title>
        <style>
            #Suite{
                background-image: url(images/BGbagli.jpg);
                background-size: cover;
                width: 100%;
                height: 80vh;
                margin-top: 5px;
                padding: 5px;
            }    
        </style>
    </head>
    <body>
    <div class="head" > 
        <a href="home.php" style="color:black"><span style="color: red;">FRIENDS'</span>&nbsp;Hotel </a>
        </div>
        
            <nav>
            <ul>
                    <li style="width:340px;"></li>
                    <li> <a href="home.php" ><button>Home</button></a></li>      
                    <li> <a href="room.php"><button class="active" style="color: red;">Rooms</button></a></li>
                    <li> <a href="about.php"><button>About us</button></a></li>
                    <li> <a href="Contact.php"><button>Contact us</button></a></li>
                    <?php 
                    if(!isset($_SESSION['username'])){?>
                    <li> <a><button onclick="document.getElementById('signdiv').style.display='block'">Sign in</button></a></li>
                    <?php }?>
                    <?php 
                    if(isset($_SESSION['username'])){?>
                    <li> <a href="logout.php"><button>Log out</button></a></li>
                   <?php }?>
                   <li style="width:340px;"></li>
                   <?php 
                    if(isset($_SESSION['username'])){?>
                    <?php 
                        $numuser = $_SESSION['username'];
                        $notification = "SELECT * from reservation where U_id = $numuser And status = 0";
                        $notifyquery = mysqli_query($conn,$notification);
                        
                        if(mysqli_num_rows($notifyquery)>0){
                            ?><li ><a href="notify.php"><img src="images/red.png" style="width:30px;margin-top:10px;"></a><?php
                        }else{
                            ?><li ><a href="notify.php"><img src="images/white.png" style="width:30px;margin-top:10px;"></a><?php
                        }
                    ?>
                   <?php }?>
                    
                </ul>
            </nav>
    <div id="Suite">
                <div class="RoomBook" style="margin-top: 5px; background-color:#f8f8ff; border-radius:10px;">  
                    <div style=" margin: 10px; height: 59vh; ">
                        
                        <fieldset class="room-fieldset">
                            <legend><b>Reservation Successful</b></legend>
                            
                            <p>Our hotel is always ready to provide you with best services. Our Hotel is and always be in your service.<br/> 

                            Please provide valid Govt. issued Address/ID proofs for all guests at check-in. (PAN Cards are not valid). <br/>
                            
                            Pay Reminder- 40% booking amount will be collected at the time of check-in. <br/>
                            
                            If you need any inquiries, please feel free to contact our customer service or office. We are always available to serve you.<br/>
                            <br>
                            <b>Thanking you</b> </p>
                            <a href="home.php" ><button class="BD-submit"><b>Home</b></button></a>
                        
                    </div>
                </div>
            </div>
            <footer>
                <p>Friends' Hotel, Copyright &copy; 2024</p>
            </footer>
    </body>
</html>

<?php
    } else {
        echo "Error updating payment status: " . mysqli_error($conn);
    }
    }
?>