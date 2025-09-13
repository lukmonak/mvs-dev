<?php
@session_start();
include_once('config.php');
$cfg= new $config();
$conn = $cfg->conn;

function login($conn){
    if (isset($_POST['submit']) && $_POST['submit']=='register') { 
        if (!$_POST['email'] || !$_POST['surname'] || !$_POST['password'] || !$_POST['password2'])
            echo ('You did not complete all of the required fields');    
        // if (!get_magic_quotes_gpc()) {
            $_POST['email'] = addslashes($_POST['email']);
        // }
        $usercheck = $_POST['email'];
        $check = mysqli_query($conn, "SELECT email FROM users WHERE email = '$usercheck'") 
        or die(mysqli_error($conn));
        if (mysqli_num_rows($check) > 0) {        
            die('Sorry, email address "'.$_POST['email'].'" is already been used by another customer.');
        }
        if ($_POST['password'] != $_POST['password2']) {
             die('Ooooh sorry! Your password did not match.');
        }

        // if (!get_magic_quotes_gpc()) {
            $_POST['surname'] = addslashes($_POST['surname']);
            $_POST['firstname'] = addslashes($_POST['firstname']);
            $_POST['email'] = addslashes($_POST['email']);
            $_POST['password'] = addslashes($_POST['password']);
            $surname = $_POST['surname'];
            $firstname = $_POST['firstname'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $terms = isset($_POST['terms']) && $_POST['terms']='checked'? "1":"0";
            $customercategoryid = '1';
            $usertypeid = '3';
            $customernumber = rand(100,1000000);
            $entryby = $customernumber;
            $isDeleted = 0;
        // }
        $password = md5($_POST['password']);
        $sql = "INSERT INTO users (
            surname, firstname,  email, password, terms, customercategoryid, customernumber, 
            usertypeid,entryby, isDeleted
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssdddiis",
            $surname, $firstname,$email, $password, $terms, $customercategoryid, $customernumber,
            $usertypeid, $entryby, $isDeleted
        );

        if ($stmt->execute()) {
            echo "You have successfully registered.";
            header("location:login.php");
        } else {
            echo "Error: " . $stmt->error;
        }
    }
    else {     
        //if the login form is submitted 
        if(isset($_GET['logout']) && ($_GET['logout'] == 1)){        
            session_unset();
            session_destroy();
        ?>
            <script>
                alert('You have logged out successfully'); 
            </script>
        <?php  
            // $message = "You have logged out successfully";
        }
        else if (isset($_POST['submit']) && $_POST['submit']=='login') { 
            // if form has been submitted
            // makes sure they filled it in
            if(!$_POST['email'] || !$_POST['password']) {
                echo "<p class='alert alert-danger'>You did not fill in a required field</p>";
            }
        
            // checks it against the database      
        
            // if (!get_magic_quotes_gpc()) {
                $_POST['email'] = addslashes($_POST['email']);               
            // }
            
            $query = "SELECT * FROM users WHERE email = '".$_POST['email']."' and password = '".md5($_POST['password'])."' AND isDeleted=0";
            $result = mysqli_query($conn,$query);
            // echo $query."===".mysqli_error($conn)."<br>";

            if($result && (mysqli_num_rows($result) > 0))        
            {
                $info = mysqli_fetch_assoc($result);
                if(isset($info['password'],$info['userid'],$info['email'],$info['usertypeid']) && (strtolower($info['email']) == strtolower($_POST['email'])) && (md5($_POST['password']) == $info['password']))
                {           
                    $_SESSION['valid_user']             =  $info['email'];  
                    $_SESSION['usertypeid']             =  $info['usertypeid']; 
                    $_SESSION['surname']                =  $info['surname'];
                    $_SESSION['firstname']              =  $info['firstname'];
                    $_SESSION['id']                     =  $info['userid'];
                    $_SESSION['customernumber']         =  $info['customernumber'];
                    $_SESSION['customercategoryid']     =  $info['customercategoryid'];
                    
                     echo "<p class='alert alert-success'>Success! logged in</p>";

                    if(isset($_SESSION['valid_user'],$_SESSION['usertypeid']) && $_SESSION['usertypeid']==3)
                    {
                        if(!(isset($_SESSION['cart']))){                                                                   
                        ?>
                            <script>
                                window.location.href='profile.php';
                            </script>
                        <?php     
                        }else{
                        ?>
                            <script>
                                window.location.href='checkout.php';
                            </script>
                        <?php
                        }
                        // echo getcwd();
                    }
                    else if(isset($_SESSION['valid_user'],$_SESSION['usertypeid']) && $_SESSION['usertypeid']==1)
                        {                                    
                        ?>
                            <script>
                                window.location.href='f7488fdc6a083e520457fea7a5d9ff11/'; 
                            </script>
                        <?php                
                        }
                    else if(isset($_SESSION['valid_user'],$_SESSION['usertypeid']) && $_SESSION['usertypeid']==2)
                        {                                    
                        ?>
                            <script>
                                window.location.href='3e69aa69802ee179ab6efaa5b54a5dbc/'; 
                            </script>
                        <?php                
                        }
                    else
                    {	 
                        echo "<p class='alert alert-danger'>Invalid login details1</p>".mysqli_error($conn);                            
                    } 
                }
                else {
                    echo "<p class='alert alert-danger'>Invalid login details3</p>";
                    echo mysqli_error($conn);

                }  
            }
            else {               
                echo "<p class='alert alert-danger'>Invalid login details2</p>";
            } 
        } 
    }  
}
//checks cookies to make sure they are logged in 
