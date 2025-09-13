<?php

@session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once 'vendor/phpmailer/src/Exception.php';
require_once 'vendor/phpmailer/src/PHPMailer.php';
require_once 'vendor/phpmailer/src/SMTP.php';
include_once 'config.php';
$cfg= new $config();
$conn = $cfg->conn;
$validUser = isset($_SESSION['valid_user']) ? $_SESSION['valid_user'] : '';
$timezone = 3600 * 1;

    function getMailConfiguration($conn){
      $query = "SELECT paramkey, paramval FROM settings WHERE paramkey IN('smtp', 'port', 'username', 'password')";
      // echo $query."===".mysqli_error($conn)."<br>"; 
      $result = mysqli_query($conn, $query);    
      $getReceipt = array();   
      if (($result) && (mysqli_num_rows($result) > 0)) {            
          while ($value = mysqli_fetch_assoc($result)) {
              array_push($getReceipt, $value);
          }
      }
      return $getReceipt;  
    }
    
    function sendMail($host, $port, $emailUsername, $emailPassword, $mailTo, $userFirstname, $subject, $mailContent, $replyTo = null, $copyMail = null, $copyBMail = null ){
      try {
        $mail = new PHPMailer();

        //Tell PHPMailer to use SMTP
        $mail->isSMTP();
        // $mail->isSendMail();

        $mail->SMTPDebug = 0;
        
        //Set the hostname of the mail server

        // return $getMailConfig->EmailServerUsername;
        $mail->Host = $host;
        $mail->Port = $port;
        $mail->SMTPKeepAlive = true;  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;

        //Whether to use SMTP authentication
        $mail->SMTPAuth = true;

        //Username to use for SMTP authentication - use full email address for gmail
        $mail->Username = $emailUsername;

        //Password to use for SMTP authentication
        $mail->Password = $emailPassword;

        $mail->setFrom($emailUsername, 'LASUCOM');

        //Set an alternative reply-to address
        //This is a good place to put user-submitted addresses
        $mail->addReplyTo($emailUsername, 'LASUCOM');
        if($copyMail != "" || $copyMail != null){
          $mail->addCC($copyMail);
        }
        if($copyBMail != "" || $copyBMail != null){
          $mail->addBCC($copyBMail);
        }
        
        //Set who the message is to be sent to
        $mail->addAddress($mailTo, $userFirstname);

        //Set the subject line
        $mail->Subject = $subject;


        // $mail->msgHTML("<p>This is to notify you that <b>". $surname. " " . $userLastName ."</b> has sent ".$transactionType." for your attention.</p>");

        $htmlMessage = "
            <html xmlns='http://www.w3.org/1999/xhtml' style='font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;'>
            <head>
            <meta name='viewport' content='width=device-width' />
            <meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
            <title>Payment notification</title>

            </head>

            <body style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: none; width: 100% !important; height: 100%; line-height: 1.6em; background-color: #f6f6f6; margin: 0;' bgcolor='#f6f6f6'>

            <table  style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; width: 100%; background-color: #f6f6f6; margin: 0;' bgcolor='#f6f6f6'><tr style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;'><td style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0;' valign='top'></td>
                    <td width='600' style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;' valign='top'>
                        <div style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; max-width: 600px; display: block; margin: 0 auto; padding: 20px;'>
                            <table width='100%' cellpadding='0' cellspacing='0' itemprop='action' itemscope itemtype='http://schema.org/ConfirmAction' style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; border-radius: 3px; background-color: #fff; margin: 0; border: 1px solid #e9e9e9;' bgcolor='#fff'><tr style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;'><td  style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 20px;' valign='top'>
                                        <meta itemprop='name' content='Confirm Email' style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;' /><table width='100%' cellpadding='0' cellspacing='0' style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;'><tr style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;'><td  style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;' valign='top'>Hello {$userFirstname}!
                                        <br><br>
                                        <center>
                                            {$mailContent}
                                            </center>
                                                </td>
                                                <br><br><br><br>
                                            </tr><tr style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;'><td  itemprop='handler' itemscope itemtype='http://schema.org/HttpActionHandler' style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;' valign='top'>
                                            </td>
                                        
                                </tr></table></div>
                    </td>
                    <td style='font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0;' valign='top'></td>
                </tr></table></body>
            </html>
        ";


        $mail->msgHTML($htmlMessage);
        //Replace the plain text body with one created manually
        $mail->AltBody = 'This is a plain-text message body';

        //Attach an image file
        //$mail->addAttachment('images/phpmailer_mini.png');

        //send the message, check for errors
        if (!$mail->send()) {
          return false;
            // file_put_contents('errorlog.txt', $mail->ErrorInfo);
            // echo 'Mailer Error: ' . $mail->ErrorInfo;
        } else {
            return true;
            //Section 2: IMAP
            //Uncomment these to save your message in the 'Sent Mail' folder.
            #if (save_mail($mail)) {
            #    echo "Message saved!";
            #}
        }
      } catch (\Throwable $th) {
          // file_put_contents('check.txt', $mail->ErrorInfo);
          // echo "Error in sending email. Mailer Error: {$mail->ErrorInfo}";
          return false;
      } 
    }

    function addProductCategory($conn,$items){	
      $timezone = 3600 * 1;   
      $filename = $_POST['upload'];
      $filechunks	=	explode('.', $filename);
      $ext = $filechunks[count($filechunks)-1];
      $allowedext = array('.jpg', 'pjpeg', 'png');
      $filechunks	=	explode('.', $_FILES['imgurl']['name']);
      $ext = '.'.$filechunks[count($filechunks)-1];
      if(in_array($ext, $allowedext))
      {
          $file = rand(1000,100000)."-".$_FILES['imgurl']['name'];
          $file_loc = $_FILES['imgurl']['tmp_name'];
          $file_size = $_FILES['imgurl']['size'];
          $file_type = $_FILES['imgurl']['type'];
          $folder="assets/images/shop/categories/";
          $new_size = $file_size/1024;  
          $new_file_name = strtolower($file);
          $final_file=str_replace(' ','-',$new_file_name);        
          if(move_uploaded_file($file_loc,$folder.$final_file))
          {
              $path = $folder.$final_file;
              $items['imgurl'] = $final_file;
              if(isset($_POST['upload']) && !empty($_POST) && ($_POST['upload']=='imgurl')) {
                  unset($items['upload']);
                $query = "insert into productcategory(".implode(",",array_keys($items)).",entryby,entrydate,modifyby,modifydate,isDeleted) 
                VALUES ('".implode("','",$items)."','','".gmdate("Y-m-d H:i:s", time()+$timezone)."','','',0)";
                echo $query."===".mysqli_error($conn)."<br>";
                $result = mysqli_query($conn, $query);  
              if ($result) { 
                  return true;
              }
              else{
                    echo mysqli_error($conn);
                  return false;
              }
          }
              ?>
              <script>
              alert('successfully uploaded');
              window.history.back();        
              </script>
              <?php
                  }
              }
              else{
                  return -1;                              
              ?>
              <script>
                  alert('error while uploading file');
              </script>
              <?php              
      }
    }

    function addNewProductandCategory($conn,$items,$table){	
        $timezone = 3600 * 1;   
        $filename = $_POST['upload'];
        $filechunks	=	explode('.', $filename);
        $ext = $filechunks[count($filechunks)-1];
        $allowedext = array('.jpg', 'pjpeg', 'png');
        $filechunks	=	explode('.', $_FILES['imgurl']['name']);
        $ext = '.'.$filechunks[count($filechunks)-1];
        if(in_array($ext, $allowedext)){
            $file = rand(1000,100000)."-".$_FILES['imgurl']['name'];
            $file_loc = $_FILES['imgurl']['tmp_name'];
            $file_size = $_FILES['imgurl']['size'];
            $file_type = $_FILES['imgurl']['type'];
            isset($table) && $table=='product'? $folder="assets/images/shop/product/":$folder="assets/images/shop/categories/";
            if(isset($_GET['debug'])) echo $folder."<br>";
            $new_size = $file_size/1024;  
            $new_file_name = strtolower($file);
            $final_file=str_replace(' ','-',$new_file_name);        
            if(move_uploaded_file($file_loc,$folder.$final_file)){
                $path = $folder.$final_file;
                $items['imgurl'] = $final_file;
                if(isset($_POST['upload']) && !empty($_POST) && ($_POST['upload']=='imgurl')) {
                    unset($items['upload']);
                  $query = "insert into $table(".implode(",",array_keys($items)).",entryby,entrydate,modifyby,modifydate,isDeleted) 
                  VALUES ('".implode("','",$items)."','','".gmdate("Y-m-d H:i:s", time()+$timezone)."','','',0)";
                    if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
                  $result = mysqli_query($conn, $query);  
                    if ($result) { 
                        return true;
                    }
                    else{
                        if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
                        return false;
                    }
                }
            }
            else{                                
                return -1;           
            }
        }
    }
    function getProductCategory($conn){
        $query = "SELECT * FROM productcategory WHERE isDeleted=0 ORDER BY catname ASC";
        if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);   
        $productcategory = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_array($result)) {
                $productcategory[count($productcategory)] = $value;
            }
        }
        return $productcategory;
    }
    
    function getAllProduct($conn){
        $query = "SELECT (qtysupplied - qtysold) as 'avail', product.* FROM product WHERE isDeleted='0' ORDER BY productid DESC";
        if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);   
        $viewproducts = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_array($result)) {
                $viewproducts[count($viewproducts)] = $value;
            }
        }
        return $viewproducts;
    }

    function getRecentProduct($conn){
        $query = "SELECT * FROM product WHERE (qtysupplied - qtysold) > 0 AND isDeleted=0 AND entrydate > (NOW() - INTERVAL 7 DAY) ORDER BY productid DESC";
        if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);   
        $viewrecentproducts = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_array($result)) {
                $viewrecentproducts[count($viewrecentproducts)] = $value;
            }
        }
        return $viewrecentproducts;
    }


    function getProductDetails($conn,$id){
        $query = "SELECT (qtysupplied - qtysold) as 'avail', product.* FROM product WHERE productid = '$id' AND isDeleted=0";
        if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);   
        $viewproductdetails = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_array($result)) {
                $viewproductdetails[count($viewproductdetails)] = $value;
            }
        }
        return $viewproductdetails;
    }

    function numberofproduct($conn){    
        $query = "SELECT COUNT(productid) as available FROM product WHERE isDeleted=0";
        $result = mysqli_query($conn, $query);
        if($result && mysqli_num_rows($result) > 0){
          $value = mysqli_fetch_assoc($result);
          return (isset($value['available']) && is_numeric($value['available'])) ? $value['available'] : 0;
          }
            else return 0;
    }

    function numberofproductcat($conn,$catid){    
        $query = "SELECT COUNT(productid) as availablecat FROM product WHERE catid ='$catid' AND isDeleted=0";
        $result = mysqli_query($conn, $query);
        if($result && mysqli_num_rows($result) > 0){
          $value = mysqli_fetch_assoc($result);
          return (isset($value['availablecat']) && is_numeric($value['availablecat'])) ? $value['availablecat'] : 0;
          }
            else return 0;
    }

// category name

function getCatName($conn,$catid){    
    $query = "SELECT catname FROM productcategory WHERE catid='$catid' and isDeleted=0;";
    $result = mysqli_query($conn, $query);
    if($result && mysqli_num_rows($result) > 0){
      $value = mysqli_fetch_assoc($result);
      return (isset($value['catname'])) ? $value['catname'] : 'All Products';
      }
        else return false;
}


    
    function getRelatedProducts($conn,$id){
        $query = "SELECT (qtysupplied - qtysold) as 'avail', product.* FROM `product` WHERE catid='$id' AND isDeleted=0";
        if(isset($_GET['debug'])) echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);   
        $viewrelatedproducts = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_array($result)) {
                $viewrelatedproducts[count($viewrelatedproducts)] = $value;
            }
        }
        return $viewrelatedproducts;
    }

    function addOrder($conn,$invoiceno,$item,$tableName){ 
        $timezone = 3600 * 1;
        $usercheck = $item[$invoiceno];
        $query = "SELECT $invoiceno FROM $tableName WHERE $invoiceno = '$usercheck' and isDeleted =0"; 
        // echo $query."===".mysqli_error($conn)."<br>";
        $result1 = mysqli_query($conn,$query);
        if (($result1) && mysqli_num_rows($resul1t) > 0) {        
          return -1; // already exists  
        }
        else{         
          $query = "insert into `$tableName`(".implode(",",array_keys($item)).",entryby,entrydate,modifyby,modifydate,isDeleted) 
          VALUES ('".implode("','",$item)."','".$_SESSION['valid_user']."','".gmdate("Y-m-d H:i:s", time()+$timezone)."','".$_SESSION['valid_user']."','".gmdate("Y-m-d H:i:s", time()+$timezone)."',0)";
            if(isset($_GET['debug']))            
            // echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);  
          if($result){
            return true;                          
          } else{                    
            return false;  
          }
        }            
      } 
      
      function getDeleiveryFees($conn){
        $query = "SELECT * FROM deliveryfee WHERE 1";
        if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);
        $viewdeliveryfee = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_assoc($result)) {
                array_push($viewdeliveryfee, $value);
            }
        }
        return $viewdeliveryfee;  
    }

    // get state
    function getStates($conn){
        $query = "SELECT * FROM states WHERE 1";
        if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);
        $viewstates = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_assoc($result)) {
                array_push($viewstates, $value);
            }
        }
        return $viewstates;  
    }
    // user details
    function getUserdetails($conn,$id){
        $query = "SELECT t.title,c.customercategory, s.firstname,s.surname,s.mname,s.add1,s.add2,s.add3,s.phoneno,s.passporturl,s.entrydate,s.email,s.customernumber FROM `users` s JOIN customercategory c ON s.customercategoryid=c.customercategoryid JOIN usertype t ON t.usertypeid=s.usertypeid WHERE s.email='$id' AND s.isDeleted=0";
        if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
        $result = mysqli_query($conn, $query);
        $viewcustomerdetails = array();   
        if (($result) && (mysqli_num_rows($result) > 0)) {            
            while ($value = mysqli_fetch_assoc($result)) {
                array_push($viewcustomerdetails, $value);
            }
        }
        return $viewcustomerdetails;  
    }

        // customers invoices
        function getCustomerInvoices($conn,$id){
            $query = "SELECT status,invoiceno,sum(amount),deliveryfee, sum(amount)+deliveryfee as 'total', entrydate FROM neworder WHERE customerid=(SELECT userid FROM users WHERE email='$id') AND isDeleted=0 GROUP BY invoiceno HAVING sum(amount) > 0 ORDER BY entrydate DESC";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewcustomerinvoices = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewcustomerinvoices, $value);
                }
            }
            return $viewcustomerinvoices;  
        }

        // customers invoices
        function getInvoiceDetails($conn,$invoiceno){
            $query = "SELECT d.location,n.deliveryfee,concat(p.name,' - ',p.brand) as product, n.qty,n.price,n.amount, p.imgurl,n.comments,n.remark FROM neworder n JOIN deliveryfee d ON d.delid=n.delid JOIN states s ON s.stateid=n.receipientstateid JOIN product p ON n.productid=p.productid WHERE n.invoiceno='$invoiceno' and n.isDeleted=0 UNION ALL SELECT '','','','','Grand Total', SUM(amount),'','','' FROM neworder WHERE invoiceno='$invoiceno' and isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewinvoicedetails = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewinvoicedetails, $value);
                }
            }
            return $viewinvoicedetails;  
        }

        // customers delivery details
        function getDevliveryDetails($conn,$invoiceno){
            $query = "SELECT concat(receipientsurname,', ',receipientfname) as receipientname, receipientaddress,s.name, receipientnearestbs,receipientphone,d.location FROM neworder n JOIN deliveryfee d ON d.delid=n.delid JOIN states s ON s.stateid=n.receipientstateid  WHERE n.invoiceno='$invoiceno' GROUP BY n.delid";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewdeliverydetails = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewdeliverydetails, $value);
                }
            }
            return $viewdeliverydetails;  
        }


        // customers order history details
        function getOrderHistory($conn,$id){
            $query = "SELECT n.invoiceno,n.receipientaddress,concat(p.name,' - ',p.brand) as product, n.qty,n.price,n.amount, p.imgurl, n.entrydate FROM neworder n JOIN deliveryfee d ON d.delid=n.delid JOIN states s ON s.stateid=n.receipientstateid JOIN product p ON n.productid=p.productid WHERE n.customerid=(SELECT userid FROM users WHERE email='$id') and n.isDeleted=0 ORDER BY entrydate ASC";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $vieworderhistory = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($vieworderhistory, $value);
                }
            }
            return $vieworderhistory;  
        }

        // customers payments history details
        function getPaymentHistory($conn,$id){
            $query = "SELECT peurl,status,invoiceno,deliveryfee,sum(amount) as 'amount', date(entrydate) as 'entrydate' FROM neworder WHERE customerid=(SELECT userid FROM users WHERE email='$id') AND isDeleted=0 GROUP BY invoiceno,delid
            UNION ALL
            SELECT '','','', 'Grand Total',sum(amount),'' FROM neworder WHERE customerid=(SELECT userid FROM users WHERE email='$id') AND isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewpaymenthistory = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewpaymenthistory, $value);
                }
            }
            return $viewpaymenthistory;  
        }

        function getTotalMSales($conn){
            $query = "SELECT SUM(amount) as 'sales' FROM neworder WHERE status=1 AND isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            if($result && mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_assoc($result);
            return (isset($value['sales']) && is_numeric($value['sales'])) ? $value['sales'] : 0;
            }
            else return 0;
          } 

          function getNumberofOrders($conn){
            $query = "SELECT COUNT(DISTINCT invoiceno) AS orders FROM neworder WHERE isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            if($result && mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_assoc($result);
            return (isset($value['orders']) && is_numeric($value['orders'])) ? $value['orders'] : 0;
            }
            else return 0;
          } 

          function getItemsinStock($conn){
            $query = "SELECT count(*) AS stock FROM product WHERE isDeleted=0 AND (qtysupplied-qtysold) > 0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            if($result && mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_assoc($result);
            return (isset($value['stock']) && is_numeric($value['stock'])) ? $value['stock'] : 0;
            }
            else return 0;
          } 
          
          function getUsers($conn){
            $query = "SELECT count(*) as users FROM users WHERE usertypeid=3 AND isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            // $result = mysqli_query($conn, $query);
            $result = $conn->query($query);
            if($result && mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_assoc($result);
            return (isset($value['users']) && is_numeric($value['users'])) ? $value['users'] : 0;
            }
            else return 0;
          } 

        //   get all unconfirmed invoices
          function getUnconfirmedInvoices($conn,$status){
            $query = "SELECT u.passporturl,concat(u.surname,'  ',u.firstname) as name,u.phoneno,status,invoiceno,sum(amount)+deliveryfee as 'amount', n.entrydate FROM neworder n JOIN users u ON u.userid=n.customerid WHERE n.status='$status' AND n.isDeleted=0 GROUP BY invoiceno ORDER BY entrydate ASC";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);
            $viewallunconfirmedinvoices = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewallunconfirmedinvoices, $value);
                }
            }
            return $viewallunconfirmedinvoices;  
        }


        function updateUserType($conn,$usertype,$id){
            $query = "UPDATE users SET usertypeid ='$usertype' where userid='$id' and isDeleted =0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);  
            if($result){ 
                return true;           
            }
            else {
                return false;
            }
        }

        function updateCustomerCategory($conn,$catid,$userid){
            $query = "UPDATE users SET customercategoryid ='$catid' where userid='$userid' and isDeleted =0";
            // if(isset($_GET['debug']))  
            echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);  
            if($result){ 
              return true;           
            }
            else {
              return false;
              if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            }
          }


        function updatePassword($conn,$pw){
            $query = "UPDATE users SET password ='$pw' where userid='$id' and isDeleted =0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);  
            if($result){ 
                return true;           
            }
            else {
                return false;
            }
        }

        function updatePaymentstatus($conn,$invoiceno){
            $query = "UPDATE neworder SET status = 1 where invoiceno='$invoiceno' and isDeleted =0";
            // if(isset($_GET['debug']))
              echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);  
            if($result){ 
                return true;           
            }
            else {
                return false;
            }
        }


        function confirmationrateA($conn){
            $query = "SELECT count(DISTINCT invoiceno) as a FROM `neworder` WHERE status=1";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);
            if($result && mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_assoc($result);
            return (isset($value['a']) && is_numeric($value['a'])) ? $value['a'] : 0;
            }
            else return 0;
          } 

          function confirmationrateB($conn){
            $query = "SELECT count(DISTINCT invoiceno)  as b FROM `neworder` WHERE 1";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = $conn->query($query);
            if($result && mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_assoc($result);
            return (isset($value['b']) && is_numeric($value['b'])) ? $value['b'] : 0;
            }
            else return 0;
          } 


          // get all users

        function getAllUserdetails($conn){
            $query = "SELECT t.title,c.customercategory, concat(s.surname, ' ',s.firstname) as name,s.userid,s.add1,s.add2,s.add3,s.phoneno,s.passporturl,s.entrydate,s.email,s.customernumber FROM `users` s JOIN customercategory c ON s.customercategoryid=c.customercategoryid JOIN usertype t ON t.usertypeid=s.usertypeid WHERE s.isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewcustomerdetails = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewcustomerdetails, $value);
                }
            }
            return $viewcustomerdetails;  
        }

        function getUserType($conn){
            $query = "SELECT * FROM `usertype` WHERE isDeleted = '0' order by title asc";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";  
            $result = mysqli_query($conn, $query); 
            $viewusertype = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_array($result)) {
                    $viewusertype[count($viewusertype)] = $value;
                }
            }
            return $viewusertype;
          }

          function getCustomerCategory($conn){
            $query = "SELECT * FROM `customercategory` WHERE isDeleted = '0' order by customercategory asc";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";  
            $result = mysqli_query($conn, $query); 
            $viewCustomerCategory = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_array($result)) {
                    $viewCustomerCategory[count($viewCustomerCategory)] = $value;
                }
            }
            return $viewCustomerCategory;
          }

        //general add
        function addDataGeneral($conn,$items,$tableName){ 
            $timezone = 3600 * 1;
            $query = "insert into $tableName(".implode(",",array_keys($items)).",entryby,entrydate,modifyby,modifydate,isDeleted) 
                  VALUES ('".implode("','",$items)."','".$_SESSION['customernumber']."','".gmdate("Y-m-d H:i:s", time()+$timezone)."','','',0)";
                  $result = mysqli_query($conn, $query);  
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            if($result){
              return true;                          
            } else{                    
              return false;  
            }
          }        

          // view orders
          function getOrders($conn){ 
          $query = "SELECT concat(u.surname,' ', u.firstname) as customer,u.phoneno,u.passporturl,status,invoiceno,sum(amount),deliveryfee, sum(amount)+deliveryfee as 'total', n.entrydate FROM neworder n JOIN users u ON u.userid=n.customerid WHERE n.isDeleted=0 GROUP BY invoiceno HAVING sum(amount) > 0 ORDER BY n.entrydate DESC";
          if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";  
          $result = mysqli_query($conn, $query); 
          $vieworders = array();   
          if (($result) && (mysqli_num_rows($result) > 0)) {            
              while ($value = mysqli_fetch_assoc($result)) {
                  array_push($vieworders, $value);
              }
          }
          return $vieworders;  
      }
        // get all products
        function getAllProductDetails($conn){
            $query = "SELECT c.catname,c.catid,name,productid,brand,overview,description,additionalinfo,qtysupplied,buyprice,sellprice,dropshippingprice,newprice,(qtysupplied - qtysold) as 'availability',p.imgurl FROM product p JOIN productcategory c ON c.catid=p.catid WHERE p.isDeleted=0";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewallproducts = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewallproducts, $value);
                }
            }
            return $viewallproducts;  
        }

        // get all payments history details
        function getAllPaymentHistory($conn){
            $query = "SELECT peurl,status,invoiceno,deliveryfee,sum(amount) as 'amount', date(entrydate) as 'entrydate' FROM neworder WHERE status='1' AND isDeleted=0 GROUP BY invoiceno,delid
            UNION ALL
            SELECT '','','', 'Grand Total',sum(amount),'' FROM neworder WHERE status='1' AND isDeleted=0 ";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);
            $viewallpaymenthistory = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($viewallpaymenthistory, $value);
                }
            }
            return $viewallpaymenthistory;  
        }      


        function searchProduct($conn,$searchTerm){
            $query = "SELECT * FROM product WHERE name LIKE '%$searchTerm%' OR brand LIKE '%$searchTerm%' OR description LIKE '%$searchTerm%'";
            if(isset($_GET['debug']))  echo $query."===".mysqli_error($conn)."<br>";
            $result = mysqli_query($conn, $query);    
            $getproduct = array();   
            if (($result) && (mysqli_num_rows($result) > 0)) {            
                while ($value = mysqli_fetch_assoc($result)) {
                    array_push($getproduct, $value);
                }
            }
            return $getproduct;  
        }

        function numberoforderplaced($conn){    
            $query = "SELECT COUNT(DISTINCT invoiceno) 'orderno' FROM neworder WHERE customerid=68 AND isDeleted=0";
            $result = mysqli_query($conn, $query);
            if($result && mysqli_num_rows($result) > 0){
              $value = mysqli_fetch_assoc($result);
              return (isset($value['orderno']) && is_numeric($value['orderno'])) ? $value['orderno'] : 0;
              }
                else return 0;
        }


?>