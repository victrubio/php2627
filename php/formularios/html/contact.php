<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>sungla</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
   </head>
   <!-- body -->
   <body class="main-layout position_head">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#" /></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <header>
         <!-- header inner -->
         <div class="header">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                     <div class="full">
                        <div class="center-desk">
                           <div class="logo">
                              <a href="index.html"><img src="images/logo.png" alt="#" /></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04">
                           <ul class="navbar-nav mr-auto">
                              <li class="nav-item ">
                                 <a class="nav-link" href="index.html">Home</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="about.html">About</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="glasses.html">Our Glasses</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="shop.html">Shop</a>
                              </li>
                              <li class="nav-item active">
                                 <a class="nav-link" href="contact.html">Contact Us</a>
                              </li>
                              <li class="nav-item d_none login_btn">
                                 <a class="nav-link" href="#">Login</a>
                              </li>
                              <li class="nav-item d_none">
                                 <a class="nav-link" href="#">Register</a>
                              </li>
                              <li class="nav-item d_none sea_icon">
                                 <a class="nav-link" href="#"><i class="fa fa-shopping-bag" aria-hidden="true"></i><i class="fa fa-search" aria-hidden="true"></i></a>
                              </li>
                           </ul>
                        </div>
                     </nav>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <!-- end header inner -->
      <!-- end header -->
      <!-- contact section -->
      <div id="contact" class="contact">
         <div class="container">
            <div class="row">
               <div class="col-md-6">
               <?php
                     // define variables and set to empty values
                     $name = $surname = $nif = $birthday = $phone = $email = $address = $website = $conditions = "";
                     $nameErr = $surnameErr = $nifErr = $emailErr = $websiteErr = "";

                     if ($_SERVER["REQUEST_METHOD"] == "POST") {
                           
                           if (empty($_POST["name"])) {
                              $nameErr = "Name is required";
                           } else {
                              $name = test_input($_POST["name"]);
                              if (!preg_match("/^[\p{L}\-' ]*$/u",$name)) {
                                 $nameErr = "Only letters and white space allowed";
                              }                              
                           }



                           if (empty($_POST["surname"])) {
                              $surnameErr = "Surname is required";
                           } else {
                              $surname = test_input($_POST["surname"]);
                              if (!preg_match("/^[\p{L}\-' ]*$/u",$surname)) {
                                 $surnameErr = "Only letters and white space allowed";
                              }
                           }
                           
                           if (empty($_POST["nif"])) {
                              $nifErr = "NIF is required";
                           } else {
                              $nif = test_input($_POST["nif"]);
                              if (!validDniCifNie($nif)){
                                 $nifErr = "El NIF introducido no es válido";
                              }
                           }
                                                      
                           $birthday = test_input($_POST["birthday"]);
                           $phone = test_input($_POST["phone"]);
                                                    
                           if (empty($_POST["email"])) {
                              $emailErr = "email is required";
                           } else {
                              $email = test_input($_POST["email"]);
                              if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                 $emailErr = "Invalid email format";
                              }

                           }

                           $address = test_input($_POST["address"]);
                           $website = test_input($_POST["website"]);
                           if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$website)) {
                               $websiteErr = "Invalid URL";
                           }

                           $conditions = test_input($_POST["conditions"]);
                     }

                     function test_input($data) {
                        $data = trim($data);
                        $data = stripslashes($data);
                        $data = htmlspecialchars($data);
                        return $data;
                     }


                                       /**
                   * Validar DNI (NIF), CIF, NIE
                  *
                  * @param string $dni Número de identificación
                  *
                  * @return bool Si es válido (true) o no (false)
                  */
                  function validDniCifNie($dni) {
                     $dni = strtoupper($dni); // Convertir a mayúsculas
                     $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';

                     // Validar formato general
                     if (!preg_match('/^[A-Z0-9]{9}$/', $dni)) {
                        return false;
                     }

                     // Validar NIF estándar (8 números + 1 letra)
                     if (preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
                        $numero = substr($dni, 0, 8);
                        $letra = substr($dni, -1);
                        return $letra === $letras[$numero % 23];
                     }

                     // Validar NIE (X, Y, Z seguido de 7 números y una letra)
                     if (preg_match('/^[XYZ][0-9]{7}[A-Z]$/', $dni)) {
                        $numero = str_replace(['X', 'Y', 'Z'], ['0', '1', '2'], substr($dni, 0, 1)) . substr($dni, 1, 7);
                        $letra = substr($dni, -1);
                        return $letra === $letras[$numero % 23];
                     }

                     // Validar CIF (letra + 7 números + letra/número)
                     if (preg_match('/^[ABCDEFGHJNPQRSUVW][0-9]{7}[A-Z0-9]$/', $dni)) {
                        $sumaPar = 0;
                        $sumaImpar = 0;

                        for ($i = 1; $i <= 6; $i += 2) {
                              $sumaPar += (int) $dni[$i];
                        }

                        for ($i = 0; $i <= 6; $i += 2) {
                              $doble = (int) $dni[$i] * 2;
                              $sumaImpar += $doble > 9 ? $doble - 9 : $doble;
                        }

                        $sumaTotal = $sumaPar + $sumaImpar;
                        $control = (10 - ($sumaTotal % 10)) % 10;

                        $controlEsperado = $dni[8];
                        if (ctype_alpha($controlEsperado)) {
                              return $controlEsperado === chr(64 + $control); // Letra como control
                        } else {
                              return $controlEsperado == $control; // Número como control
                        }
                     }

                     // Validar NIE especial (T seguido de 8 caracteres)
                     if (preg_match('/^T[0-9]{8}$/', $dni)) {
                        return true; // Se acepta directamente
                     }

                     return false; // No cumple ningún formato válido
                  }


               ?>
                  <form id="request" class="main_form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
                     <div class="row">
                        <div class="col-md-12 ">
                           <h3>Contact Us</h3>
                        </div>
                        <div class="col-md-12 ">
                           <input class="contactus" placeholder="Name *" type="type" name="name" value="<?php echo $name;?>">
                           <span class="test-danger"><?php echo $nameErr;?></span> 
                        </div>
                        <div class="col-md-12 ">
                           <input class="contactus" placeholder="Surname *" type="type" name="surname" value="<?php echo $surname;?>"> 
                           <span class="test-danger"><?php echo $surnameErr;?></span>
                        </div>
                        <div class="col-md-12 ">
                           <input class="contactus" placeholder="Birth day" type="date" name="birthday" value="<?php echo $birthday;?>"> 
                        </div>
                        <div class="col-md-12 ">
                           <input class="contactus" placeholder="NIF *" type="type" name="nif" value="<?php echo $nif;?>">
                           <span class="test-danger"><?php echo $nifErr;?></span> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Phone Number" type="type" name="phone" value="<?php echo $phone;?>"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Address" type="type" name="address" value="<?php echo $address;?>"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Email *" type="type" name="email" value="<?php echo $email;?>">
                           <span class="test-danger"><?php echo $emailErr;?></span>                          
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="website" type="type" name="website" value="<?php echo $website;?>">                          
                           <span class="test-danger"><?php echo $websiteErr;?></span>   
                        
                        </div>
                        <div class="custom-control custom-checkbox">
                              <input type="checkbox" class="custom-control-input"  name="conditions">
                              <label class="custom-control-label" for="conditions">Acepto condiciones de uso</label>
                        </div>
                        <div class="col-md-12">
                           <button class="send_btn">Send</button>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
         <div class="container-fluid">
            <div class="map_section">
               <div id="map">
               </div>
            </div>
         </div>
      </div>
      </div>
      <!-- end contact section -->
      <!--  footer -->
      <footer>
         <div class="footer">
            <div class="container">
               <div class="row">
                  <div class="col-md-8 offset-md-2">
                     <ul class="location_icon">
                        <li><a href="#"><i class="fa fa-map-marker" aria-hidden="true"></i></a><br> Location</li>
                        <li><a href="#"><i class="fa fa-phone" aria-hidden="true"></i></a><br> +01 1234567890</li>
                        <li><a href="#"><i class="fa fa-envelope" aria-hidden="true"></i></a><br> demo@gmail.com</li>
                     </ul>
                  </div>
               </div>
            </div>
            <div class="copyright">
               <div class="container">
                  <div class="row">
                     <div class="col-md-12">
                        <p>© 2019 All Rights Reserved. Design by<a href="https://html.design/"> Free Html Templates</a></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </footer>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
      <script>
         // This example adds a marker to indicate the position of Bondi Beach in Sydney,
         // Australia.
         function initMap() {
           var map = new google.maps.Map(document.getElementById('map'), {
             zoom: 11,
             center: {lat: 40.645037, lng: -73.880224},
             });
         
         var image = 'images/maps-and-flags.png';
         var beachMarker = new google.maps.Marker({
             position: {lat: 40.645037, lng: -73.880224},
             map: map,
             icon: image
           });
         }
      </script>
      <!-- google map js -->
      <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA8eaHt9Dh5H57Zh0xVTqxVdBFCvFMqFjQ&callback=initMap"></script>
      <!-- end google map js --> 
   </body>
</html>