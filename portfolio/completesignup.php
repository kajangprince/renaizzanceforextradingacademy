<?php
session_start();
if(!isset($_SESSION['email'])){
   header("location:../access/login");
}
?>

<?php $email = $_SESSION['email']; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="/images/favicon.ico"/>
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32x32.png">
	<title>Complete Signup</title>


	<!-- font awesome v5.5.0 free version -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css" rel="stylesheet">
	<!-- bootstrap version v4.0.0 -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-alpha.6/css/bootstrap.min.css" rel="stylesheet">
	<!-- custom css -->
	<link href="assets/css/style.css" rel="stylesheet">
	
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	
	<style>
	 /*-------define root colors---------*/
    :root {
        --color-facebook: #3b5998;
        --color-google: #ea4335;
        --color-twitter: #1da1f2;
    
        --style-1-color: #009688;
        --style-2-color: #009688;
        --style-3-color: #009688;
    }
    
    /*-------------------------------------------------
     * Modal Style 2 CSS start
     *-----------------------------------------------*/
    
    .modal-style-2 .modal-login {
        width: 370px;
    }
    
    .modal-style-2 .modal-login a{
        text-decoration: none !important;
    }
    
    .modal-style-2 .modal-login .modal-content {
        padding: 20px;
        border-radius: 5px;
        border: none;
    }
    
    .modal-style-2 .modal-login .modal-header {
        border-bottom: none;
        position: relative;
        justify-content: center;
    }
    
    .modal-style-2 .modal-login .close {
        position: absolute;
        top: -10px;
        right: -10px;
    }
    .modal-style-2  .close:focus, .modal-style-2 .close:active {
       outline: none !important;
       box-shadow: none;
    }
    .modal-style-2 .modal-login h4 {
        color: var(--style-2-color);
        text-align: center;
        font-size: 18px;
        margin-top: 0;
        border-bottom: 0;
        text-transform: uppercase;
        line-height: 1;
        letter-spacing: 3px;
        font-weight: bold;
    }
    
    .modal-style-2 .modal-login .modal-content {
        color: #999;
        margin-bottom: 15px;
        background: #fff;
        box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
        padding: 25px;
    }
    
    .modal-style-2 .modal-login .form-group {
        margin-bottom: 20px;
    }
    
    .modal-style-2 .modal-login label {
        font-weight: normal;
        font-size: 13px;
    }
    
    .modal-style-2 .modal-login .modal-body {
        padding: 0;
    }
    
    .modal-style-2 .modal-login .form-control {
        min-height: 38px;
        padding-left: 5px;
        box-shadow: none !important;
        border-width: 0 0 1px 0;
        border-radius: 0;
        font-size: 13px
    }
    
    .modal-style-2 .modal-login .form-control:focus {
        border-color: #ccc;
    }
    
    .modal-style-2 .modal-login .input-group-addon {
        max-width: 42px;
        text-align: center;
        background: none;
        border-width: 0 0 1px 0;
        padding-left: 5px;
        border-radius: 0;
        margin-right: 10px;
        padding-top: 15px;
    }
    
    .modal-style-2 .modal-login .btn {
        font-size: 15px;
        font-weight: bold;
        background: var(--style-2-color);
        border-radius: 25px;
        border: none;
        min-width: 140px;
        padding: 10px;
        outline: none !important;
    }
    
    .modal-style-2 .modal-login .btn:hover,
    .modal-style-2 .modal-login .btn:focus {
        background: var(--style-2-color);
    }
    .modal-style-2  input:-internal-autofill-selected {
        background-color: transparent !important;
    }
    .modal-style-2 .modal-login .hint-text {
        text-align: center;
        padding-top: 5px;
        font-size: 13px;
    }
    
    .modal-style-2 .modal-login .modal-footer {
        color: #999;
        border-color: #dee4e7;
        text-align: center;
        margin: 0 -25px -25px;
        font-size: 13px;
        justify-content: center;
    }
    
    .modal-style-2 .modal-login a {
        color: #fff;
        text-decoration: underline;
    }
    
    .modal-style-2 .modal-login a:hover {
        text-decoration: none;
    }
    
    .modal-style-2 .modal-login a {
        color: var(--style-2-color);
        text-decoration: none;
    }
    
    .modal-style-2 .modal-login a:hover {
        text-decoration: underline;
    }
    
    .modal-style-2 .modal-login .fa {
        font-size: 16px;
    }
    
    
    .dark.modal-style-2 .modal-content{
        background: #0b0b1f !important;
        color: #fff!important;
    }
    .dark.modal-style-2 .close, .modal-style-2.dark .modal-login h4{
        color:#fff!important;
    }
    .dark.modal-style-2 .modal-login .form-control{
        background: transparent !important;
        color: #fff;
        border-color: #777;
    }
    .dark.modal-style-2 .modal-login .input-group-addon{
        color:#9E9E9E;
    }
    .dark.modal-style-2 .modal-login .modal-footer{
        border: none;
    }
    .dark.modal-style-2 .modal-login .btn{
        background: #70807e;
    }
    .dark .text-danger{
        color: #777!important;
    }
    
    @media only screen and (max-width: 360px) {
        .modal-style-2 .modal-login {width: 100%; margin:5px;}
        .modal-style-2 .modal-login form{width: 100%;}
    }
    
    
    /*------extra css----------*/
    
    .main-container{
        width:1140px;
        margin: 0 auto;
    }
    .text-12{
        font-size: 12px;
    }
    
    .button-card {
        margin: 0 auto;
        box-shadow: 1px 2px 5px 2px #d1d1d1;
        padding: 20px;
        border-radius: 5px;
    }
    .button-card img {
        border: 1px solid #f1f1f1;
        border-radius: 5px;
        max-height: 350px;
        position: relative;
    }
    
    .btn-theme{
        width: 100px;
        height: 35px;
        padding: 3px;
        border-radius: 26px;
    }
    
    @media only screen and (max-width: 1140px) {
        .main-container{ width: 100%; margin: 0 15px;}
    }
    
    @media only screen and (max-width: 480px) {
        .button-card img {width: 100%; height: auto;}
    }
    
    select option {
      margin: 40px;
      background: rgba(0, 0, 0, 0.3);
      color: #fff;
      text-shadow: 0 1px 0 rgba(0, 0, 0, 0.4);
    }
	</style>
	
</head>
<body>
    
    <script>
    function validatePassword() {
    var firstname,lastname,country,gender,output = true;
    
    firstname = document.frmChange.firstname;
    lastname = document.frmChange.lastname;
    gender = document.frmChange.gender;
    country = document.frmChange.country;
    
    if(!firstname.value) {
        firstname.focus();
    	document.getElementById("firstname").innerHTML = "<span class='' style='color:red; font-size:13px'>First name cannot be empty</span>";
        output = false;
    }
    else if(!lastname.value) {	
        lastname.focus();
    	document.getElementById("lastname").innerHTML = "<span class='' style='color:red; font-size:13px'>Lastname cannot be empty</span>";
    	output = false;
    }
    else if(!gender.value) {	
        gender.focus();
    	document.getElementById("gender").innerHTML = "<span class='' style='color:red; font-size:13px'>Gender cannot be empty</span>";
    	output = false;
    } 
    else if(!country.value) {	
        country.focus();
    	document.getElementById("country").innerHTML = "<span class='' style='color:red; font-size:13px'>Country cannot be empty</span>";
    	output = false;
    }
    return output;
    }
    </script>
        
    <script type="text/javascript">
        $(window).on('load', function() {
            $('#registerModal2').modal('show');
        });
    </script>
    
    <center>
	<div class="main-container" style="margin-top:100px">
			<div class="col-sm-4 ">
				<div class="button-card mt-4">
					<p class="text-muted"><strong class="text-uppercase" style="color:#D3B442">Complete Signup</strong> Click "Start" to fill the required information</p>
					<div class="action-buttons mb-3 mt-2">
						<!-- action button for modal style 2 start -->
						<a href="logout" class="btn btn-theme btn-danger text-white"> Exit</a>
						<a href="#registerModal2" data-toggle="modal" class="btn btn-theme btn-success text-white" style="background-color:#D3B442">Start</a>
						<!-- action button for modal style 2 end -->
					</div>
					<img src="http://res.cloudinary.com/rinma/image/upload/v1500489833/Airplane-flying-desktop-pictureproba2_rlcced.jpg" style="width:300px">
				</div>
			</div>
		</div>
		</center>


<!--modal style 2 start -->

    <!-- JS Auto dismiss alert box after 6 seconds -->
    <script>
      const alert = document.getElementById('alert');
      setTimeout(() => {
         $('#alert').alert('close')
      }, 6000)
    </script>

	<!-- register modal 2 -->
	<div id="registerModal2" class="modal-style-2 dark modal">
		<div class="modal-dialog modal-login">
			<div class="modal-content">
				<div class="modal-header p-0">				
					<h4 class="modal-title">Complete signup</h4>
	                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
                <?php $Invalidmsg = array("unknownerror=true" => "<div class='alert' id='alert' style='color:red'>
                Unknown error occured</div>" ); 
                if(isset($_GET['registerFailed'])) echo $Invalidmsg[$_GET['reason']]; ?>
				<div class="modal-body">
					<form action="completesignup-validation" method="post" name="frmChange" onSubmit="return validatePassword()" class="mt-3">
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-user"></i></span>
								<input type="text" class="form-control" name="firstname" placeholder="Enter your firstname">
							</div>
							<span id="firstname" class="required"></span>
							<?php $InvalidFirstnamemsg = array("emptyFirstname=true" => "<div class='alert' id='alert' style='color:red'>
                            Firstname is required</div>" );
                            if(isset($_GET['registerUnsuccessfulemptyFirstname'])) echo $InvalidFirstnamemsg[$_GET['reason']]; ?>
						</div>
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-user"></i></span>
								<input type="text" class="form-control" name="lastname" placeholder="Enter your lastname">
							</div>
							<span id="lastname" class="required"></span>
							<?php $InvalidLastnamemsg = array("emptyLastname=true" => "<div class='alert' id='alert' style='color:red'>
                            Lastname is required</div>" ); 
                            if(isset($_GET['registerUnsuccessfulemptyLastname'])) echo $InvalidLastnamemsg[$_GET['reason']]; ?>
						</div>
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-user"></i></span>
                                <select name="gender" class="form-control">
                                <option value="">Choose gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                </select>
							</div>
							<span id="gender" class="required"></span>
							<?php $InvalidGendermsg = array("emptyGender=true" => "<div class='alert' id='alert' style='color:red'>
                            Gender is required</div>" ); 
                            if(isset($_GET['registerUnsuccessfulemptyGender'])) echo $InvalidGendermsg[$_GET['reason']]; ?>
						</div>
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-globe"></i></span>
                                <select name="country" class="form-control">
                                <option value="">Choose country</option>
                                <option value="Afghanistan">Afghanistan</option>
                                <option value="Aland Islands">Åland Islands</option>
                                <option value="Albania">Albania</option>
                                <option value="Algeria">Algeria</option>
                                <option value="American Samoa">American Samoa</option>
                                <option value="Andorra">Andorra</option>
                                <option value="Angola">Angola</option>
                                <option value="Anguilla">Anguilla</option>
                                <option value="Antarctica">Antarctica</option>
                                <option value="Antigua and Barbuda">Antigua & Barbuda</option>
                                <option value="Argentina">Argentina</option>
                                <option value="Armenia">Armenia</option>
                                <option value="Aruba">Aruba</option>
                                <option value="Australia">Australia</option>
                                <option value="Austria">Austria</option>
                                <option value="Azerbaijan">Azerbaijan</option>
                                <option value="Bahamas">Bahamas</option>
                                <option value="Bahrain">Bahrain</option>
                                <option value="Bangladesh">Bangladesh</option>
                                <option value="Barbados">Barbados</option>
                                <option value="Belarus">Belarus</option>
                                <option value="Belgium">Belgium</option>
                                <option value="Belize">Belize</option>
                                <option value="Benin">Benin</option>
                                <option value="Bermuda">Bermuda</option>
                                <option value="Bhutan">Bhutan</option>
                                <option value="Bolivia">Bolivia</option>
                                <option value="Bonaire, Sint Eustatius and Saba">Caribbean Netherlands</option>
                                <option value="Bosnia and Herzegovina">Bosnia & Herzegovina</option>
                                <option value="Botswana">Botswana</option>
                                <option value="Bouvet Island">Bouvet Island</option>
                                <option value="Brazil">Brazil</option>
                                <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                <option value="Brunei Darussalam">Brunei</option>
                                <option value="Bulgaria">Bulgaria</option>
                                <option value="Burkina Faso">Burkina Faso</option>
                                <option value="Burundi">Burundi</option>
                                <option value="Cambodia">Cambodia</option>
                                <option value="Cameroon">Cameroon</option>
                                <option value="Canada">Canada</option>
                                <option value="Cape Verde">Cape Verde</option>
                                <option value="Cayman Islands">Cayman Islands</option>
                                <option value="Central African Republic">Central African Republic</option>
                                <option value="Chad">Chad</option>
                                <option value="Chile">Chile</option>
                                <option value="China">China</option>
                                <option value="Christmas Island">Christmas Island</option>
                                <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                <option value="Colombia">Colombia</option>
                                <option value="Comoros">Comoros</option>
                                <option value="Congo">Congo - Brazzaville</option>
                                <option value="Congo, Democratic Republic of the Congo">Congo - Kinshasa</option>
                                <option value="Cook Islands">Cook Islands</option>
                                <option value="Costa Rica">Costa Rica</option>
                                <option value="Cote D'Ivoire">Côte d’Ivoire</option>
                                <option value="Croatia">Croatia</option>
                                <option value="Cuba">Cuba</option>
                                <option value="Curacao">Curaçao</option>
                                <option value="Cyprus">Cyprus</option>
                                <option value="Czech Republic">Czechia</option>
                                <option value="Denmark">Denmark</option>
                                <option value="Djibouti">Djibouti</option>
                                <option value="Dominica">Dominica</option>
                                <option value="Dominican Republic">Dominican Republic</option>
                                <option value="Ecuador">Ecuador</option>
                                <option value="Egypt">Egypt</option>
                                <option value="El Salvador">El Salvador</option>
                                <option value="Equatorial Guinea">Equatorial Guinea</option>
                                <option value="Eritrea">Eritrea</option>
                                <option value="Estonia">Estonia</option>
                                <option value="Ethiopia">Ethiopia</option>
                                <option value="Falkland Islands (Malvinas)">Falkland Islands (Islas Malvinas)</option>
                                <option value="Faroe Islands">Faroe Islands</option>
                                <option value="Fiji">Fiji</option>
                                <option value="Finland">Finland</option>
                                <option value="France">France</option>
                                <option value="French Guiana">French Guiana</option>
                                <option value="French Polynesia">French Polynesia</option>
                                <option value="French Southern Territories">French Southern Territories</option>
                                <option value="Gabon">Gabon</option>
                                <option value="Gambia">Gambia</option>
                                <option value="Georgia">Georgia</option>
                                <option value="Germany">Germany</option>
                                <option value="Ghana">Ghana</option>
                                <option value="Gibraltar">Gibraltar</option>
                                <option value="Greece">Greece</option>
                                <option value="Greenland">Greenland</option>
                                <option value="Grenada">Grenada</option>
                                <option value="Guadeloupe">Guadeloupe</option>
                                <option value="Guam">Guam</option>
                                <option value="Guatemala">Guatemala</option>
                                <option value="Guernsey">Guernsey</option>
                                <option value="Guinea">Guinea</option>
                                <option value="Guinea-Bissau">Guinea-Bissau</option>
                                <option value="Guyana">Guyana</option>
                                <option value="Haiti">Haiti</option>
                                <option value="Heard Island and Mcdonald Islands">Heard & McDonald Islands</option>
                                <option value="Holy See (Vatican City State)">Vatican City</option>
                                <option value="Honduras">Honduras</option>
                                <option value="Hong Kong">Hong Kong</option>
                                <option value="Hungary">Hungary</option>
                                <option value="Iceland">Iceland</option>
                                <option value="India">India</option>
                                <option value="Indonesia">Indonesia</option>
                                <option value="Iran, Islamic Republic of">Iran</option>
                                <option value="Iraq">Iraq</option>
                                <option value="Ireland">Ireland</option>
                                <option value="Isle of Man">Isle of Man</option>
                                <option value="Israel">Israel</option>
                                <option value="Italy">Italy</option>
                                <option value="Jamaica">Jamaica</option>
                                <option value="Japan">Japan</option>
                                <option value="Jersey">Jersey</option>
                                <option value="Jordan">Jordan</option>
                                <option value="Kazakhstan">Kazakhstan</option>
                                <option value="Kenya">Kenya</option>
                                <option value="Kiribati">Kiribati</option>
                                <option value="Korea, Democratic People's Republic of">North Korea</option>
                                <option value="Korea, Republic of">South Korea</option>
                                <option value="Kosovo">Kosovo</option>
                                <option value="Kuwait">Kuwait</option>
                                <option value="Kyrgyzstan">Kyrgyzstan</option>
                                <option value="Lao People's Democratic Republic">Laos</option>
                                <option value="Latvia">Latvia</option>
                                <option value="Lebanon">Lebanon</option>
                                <option value="Lesotho">Lesotho</option>
                                <option value="Liberia">Liberia</option>
                                <option value="Libyan Arab Jamahiriya">Libya</option>
                                <option value="Liechtenstein">Liechtenstein</option>
                                <option value="Lithuania">Lithuania</option>
                                <option value="Luxembourg">Luxembourg</option>
                                <option value="Macao">Macao</option>
                                <option value="Macedonia, the Former Yugoslav Republic of">North Macedonia</option>
                                <option value="Madagascar">Madagascar</option>
                                <option value="Malawi">Malawi</option>
                                <option value="Malaysia">Malaysia</option>
                                <option value="Maldives">Maldives</option>
                                <option value="Mali">Mali</option>
                                <option value="Malta">Malta</option>
                                <option value="Marshall Islands">Marshall Islands</option>
                                <option value="Martinique">Martinique</option>
                                <option value="Mauritania">Mauritania</option>
                                <option value="Mauritius">Mauritius</option>
                                <option value="Mayotte">Mayotte</option>
                                <option value="Mexico">Mexico</option>
                                <option value="Micronesia, Federated States of">Micronesia</option>
                                <option value="Moldova, Republic of">Moldova</option>
                                <option value="Monaco">Monaco</option>
                                <option value="Mongolia">Mongolia</option>
                                <option value="Montenegro">Montenegro</option>
                                <option value="Montserrat">Montserrat</option>
                                <option value="Morocco">Morocco</option>
                                <option value="Mozambique">Mozambique</option>
                                <option value="Myanmar">Myanmar (Burma)</option>
                                <option value="Namibia">Namibia</option>
                                <option value="Nauru">Nauru</option>
                                <option value="Nepal">Nepal</option>
                                <option value="Netherlands">Netherlands</option>
                                <option value="Netherlands Antilles">Curaçao</option>
                                <option value="New Caledonia">New Caledonia</option>
                                <option value="New Zealand">New Zealand</option>
                                <option value="Nicaragua">Nicaragua</option>
                                <option value="Niger">Niger</option>
                                <option value="Nigeria">Nigeria</option>
                                <option value="Niue">Niue</option>
                                <option value="Norfolk Island">Norfolk Island</option>
                                <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                <option value="Norway">Norway</option>
                                <option value="Oman">Oman</option>
                                <option value="Pakistan">Pakistan</option>
                                <option value="Palau">Palau</option>
                                <option value="Palestinian Territory, Occupied">Palestine</option>
                                <option value="Panama">Panama</option>
                                <option value="Papua New Guinea">Papua New Guinea</option>
                                <option value="Paraguay">Paraguay</option>
                                <option value="Peru">Peru</option>
                                <option value="Philippines">Philippines</option>
                                <option value="Pitcairn">Pitcairn Islands</option>
                                <option value="Poland">Poland</option>
                                <option value="Portugal">Portugal</option>
                                <option value="Puerto Rico">Puerto Rico</option>
                                <option value="Qatar">Qatar</option>
                                <option value="Reunion">Réunion</option>
                                <option value="Romania">Romania</option>
                                <option value="Russian Federation">Russia</option>
                                <option value="Rwanda">Rwanda</option>
                                <option value="Saint Barthelemy">St. Barthélemy</option>
                                <option value="Saint Helena">St. Helena</option>
                                <option value="Saint Kitts and Nevis">St. Kitts & Nevis</option>
                                <option value="Saint Lucia">St. Lucia</option>
                                <option value="Saint Martin">St. Martin</option>
                                <option value="Saint Pierre and Miquelon">St. Pierre & Miquelon</option>
                                <option value="Saint Vincent and the Grenadines">St. Vincent & Grenadines</option>
                                <option value="Samoa">Samoa</option>
                                <option value="San Marino">San Marino</option>
                                <option value="Sao Tome and Principe">São Tomé & Príncipe</option>
                                <option value="Saudi Arabia">Saudi Arabia</option>
                                <option value="Senegal">Senegal</option>
                                <option value="Serbia">Serbia</option>
                                <option value="Serbia and Montenegro">Serbia</option>
                                <option value="Seychelles">Seychelles</option>
                                <option value="Sierra Leone">Sierra Leone</option>
                                <option value="Singapore">Singapore</option>
                                <option value="Sint Maarten">Sint Maarten</option>
                                <option value="Slovakia">Slovakia</option>
                                <option value="Slovenia">Slovenia</option>
                                <option value="Solomon Islands">Solomon Islands</option>
                                <option value="Somalia">Somalia</option>
                                <option value="South Africa">South Africa</option>
                                <option value="South Georgia and the South Sandwich Islands">South Georgia & South Sandwich Islands</option>
                                <option value="South Sudan">South Sudan</option>
                                <option value="Spain">Spain</option>
                                <option value="Sri Lanka">Sri Lanka</option>
                                <option value="Sudan">Sudan</option>
                                <option value="Suriname">Suriname</option>
                                <option value="Svalbard and Jan Mayen">Svalbard & Jan Mayen</option>
                                <option value="Swaziland">Eswatini</option>
                                <option value="Sweden">Sweden</option>
                                <option value="Switzerland">Switzerland</option>
                                <option value="Syrian Arab Republic">Syria</option>
                                <option value="Taiwan, Province of China">Taiwan</option>
                                <option value="Tajikistan">Tajikistan</option>
                                <option value="Tanzania, United Republic of">Tanzania</option>
                                <option value="Thailand">Thailand</option>
                                <option value="Timor-Leste">Timor-Leste</option>
                                <option value="Togo">Togo</option>
                                <option value="Tokelau">Tokelau</option>
                                <option value="Tonga">Tonga</option>
                                <option value="Trinidad and Tobago">Trinidad & Tobago</option>
                                <option value="Tunisia">Tunisia</option>
                                <option value="Turkey">Turkey</option>
                                <option value="Turkmenistan">Turkmenistan</option>
                                <option value="Turks and Caicos Islands">Turks & Caicos Islands</option>
                                <option value="Tuvalu">Tuvalu</option>
                                <option value="Uganda">Uganda</option>
                                <option value="Ukraine">Ukraine</option>
                                <option value="United Arab Emirates">United Arab Emirates</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="United States">United States</option>
                                <option value="United States Minor Outlying Islands">U.S. Outlying Islands</option>
                                <option value="Uruguay">Uruguay</option>
                                <option value="Uzbekistan">Uzbekistan</option>
                                <option value="Vanuatu">Vanuatu</option>
                                <option value="Venezuela">Venezuela</option>
                                <option value="Viet Nam">Vietnam</option>
                                <option value="Virgin Islands, British">British Virgin Islands</option>
                                <option value="Virgin Islands, U.s.">U.S. Virgin Islands</option>
                                <option value="Wallis and Futuna">Wallis & Futuna</option>
                                <option value="Western Sahara">Western Sahara</option>
                                <option value="Yemen">Yemen</option>
                                <option value="Zambia">Zambia</option>
                                <option value="Zimbabwe">Zimbabwe</option>
                                </select>
							</div>
							<span id="country" class="required"></span>
							<?php $InvalidCountrymsg = array("emptyCountry=true" => "<div class='alert' id='alert' style='color:red'>
                            Country is required</div>" ); 
                            if(isset($_GET['registerUnsuccessfulemptyCountry'])) echo $InvalidCountrymsg[$_GET['reason']]; ?>
						</div>

						<div class="form-group text-center">
							<button id="signup-button" type="submit" class="btn btn-primary btn-sm">Submit</button>
						</div>
					</form>
				</div>
				<!-- social icons -->
				<p class="hint-text"><a href="logout">Exit</a></p>
				<div class="social-login text-center mb-2">
					<!--<a class=" btn-facebook  text-uppercase" href="redirect/facebook"><i class="fab fa-facebook-f mr-2 ml-2"></i> </a>
					<a class=" btn-facebook  text-uppercase" href="redirect/google"><i class="fab fa-google mr-2 ml-2"></i></a>
					<a class=" btn-facebook  text-uppercase" href="redirect/twitter"><i class="fab fa-twitter mr-2 ml-2"></i></a>-->
				</div>
				<div class="modal-footer">Don't want to proceed? <a href="logout"> terminate</a></div>
			</div>
		</div>
	</div> 
<!--modal style 2 end -->


	<!-- include scripts here -->

	<!-- jQuery v3.4.1 -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js" ></script>
	<!-- bootstrap js -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.min.js" ></script>
</body>
</html>