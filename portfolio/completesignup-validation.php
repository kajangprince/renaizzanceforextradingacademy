<?php 

    session_start();
    
    include_once("pdoconfig.php");
    
    $email = $_SESSION['email'];
    
    $firstname = strtolower(trim($_POST['firstname'])); 
    $lastname = strtolower(trim($_POST['lastname'])); 
    $country = strtolower(trim($_POST['country'])); 
    $gender = strtolower(trim($_POST['gender']));

            
$error = false;

		    // Validate input fields 

            if(empty($_POST['firstname'])){
                die(header("location:./completesignup?registerUnsuccessfulemptyFirstname=true&reason=emptyFirstname=true"));
                $error = true;	
            }
            
            if(empty($_POST['lastname'])){
                die(header("location:./completesignup?registerUnsuccessfulemptyLastname=true&reason=emptyLastname=true"));
                $error = true;	
            }
            
            if(empty($_POST['country'])){
                die(header("location:./completesignup?registerUnsuccessfulemptyCountry=true&reason=emptyCountry=true"));
                $error = true;	
            }
            
            if(empty($_POST['gender'])){
                die(header("location:./completesignup?registerUnsuccessfulemptyGender=true&reason=emptyGender=true"));
                $error = true;	
            }

			if(!$error){
                $sql = $con->prepare("SELECT email FROM users WHERE email = :email LIMIT 1");
                $sql->execute(array('email' => $email));
                if($sql->rowCount() > 0){
                $row = $sql->fetch(PDO::FETCH_ASSOC);
                if($email==$row['email'])
                {
                    $reg1 = "UPDATE users SET firstname = :firstname, lastname = :lastname, country = :country, gender = :gender WHERE email = :email LIMIT 1";	
                    
                    $stmt = $con->prepare($reg1);
                    $stmt->bindParam(":firstname",$firstname);			
                    $stmt->bindParam(":lastname",$lastname);			
                    $stmt->bindParam(":country",$country);			
                    $stmt->bindParam(":gender",$gender);			
                    $stmt->bindParam(":email",$email);			
                    $stmt->execute();
                    
                    die(header("location:./dashboard?registerationSuccessful=true&reason=successfullyregistered=true"));
                }            
                }else{

                    die(header("location:./completesignup?registerFailed=true&reason=unknownerror=true"));
                    $con = null;
                }  
            }
		
?>