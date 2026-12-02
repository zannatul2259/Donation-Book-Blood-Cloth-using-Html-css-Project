<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kindness Exchange - Home</title>
  <link rel="stylesheet" href="homepage.css">
  
</head>
<body>

  <!-- Navigation Bar -->
  <nav class="navbar">
    <div class="navbar-logo">Kindness Exchange</div>
    <ul class="navbar-menu">
      <li><a href="homepage.php">Home</a></li>

      <li class="dropdown">
        <a href="#">Donate ▾</a>
        <ul class="dropdown-menu">
          <li><a href="blood_donator.html">Donate Blood</a></li>
          <li><a href="register.html">Donate Book</a></li>
          <li><a href="cloth_donate.html">Donate Clothes</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">Request ▾</a>
        <ul class="dropdown-menu">
          <li><a href="blooddonview.php">Request Blood</a></li>
          <li><a href="view_donors.php">Request Book</a></li>
          <li><a href="clothdonview.php">Request Clothes</a></li>
        </ul>
      </li>

      <li><a href="vision.html">Our Vision</a></li>
      <li><a href="aboutus.html">About</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>

    
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Kindness Exchange</h1>
      <p id="quote">“Small acts, when multiplied by millions of people, can transform the world.”</p>
    </div>
  </section>
  
  <script>
    const quotes = [
      "“Small acts, when multiplied by millions of people, can transform the world.”",
      "“Be the change you wish to see in the world.” – Mahatma Gandhi",
      "“The best way to find yourself is to lose yourself in the service of others.”",
      "“No one has ever become poor by giving.” – Anne Frank",
      "“We rise by lifting others.” – Robert Ingersoll"
    ];
  
    let index = 0;
    const quoteElement = document.getElementById("quote");
  
    setInterval(() => {
      index = (index + 1) % quotes.length;
      quoteElement.style.opacity = 0;
      setTimeout(() => {
        quoteElement.textContent = quotes[index];
        quoteElement.style.opacity = 1;
      }, 500);
    }, 5000);

    
  </script>
  <!-- end Hero Section -->

  


  <div class="last-donors-card">
  <h2 class="card-title">🌟 Our Achievements So Far 🌟</h2>

  <table class="donor-table">
    <tr>
      <!-- Donor IDs and their sum -->
      <td valign="top" class="donor-column">
        
        <?php
          // Database connection
          $conn = new mysqli("localhost", "root", "", "registration_db");
          if ($conn->connect_error) {
              die("<p class='error-msg'>Connection failed: " . $conn->connect_error . "</p>");
          }

          // Array of donor tables
          $donorTables = ["blood_donors", "donors", "cloth_donation"];
          

          // Variable to store the sum of the last 3 donor IDs
          $donorSum = 0;
          $donorIds = [];

          // Fetch last 3 donor IDs from donor tables
          foreach ($donorTables as $table) {
              $sql = "SELECT id FROM $table ORDER BY id DESC LIMIT 1";
              $result = $conn->query($sql);
              if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                      $donorIds[] = $row['id'];  // Add each donor ID to the array
                      $donorSum += $row['id'];   // Add the ID to the donor sum
                  }
              }
          }

          // Display the last 3 donor IDs and their sum
          echo "<table class='donor-table'>";
          
          echo "<tr><td style='color: #f3971b; text-align: right; vertical-align: middle;  font-size: 24px;' ><strong>Total Donations:  " . $donorSum . " </strong></td></tr>";
          echo "</table>";

          
        ?>
      </td>

      <!-- Receiver IDs and their sum -->
      <td valign="top" class="donor-column">
   
        <?php
          // Array of receiver tables
          $receiverTables = ["blood_reciever", "receivers", "cloth_receiver"];

          // Variable to store the sum of the last 3 receiver IDs
          $receiverSum = 0;
          $receiverIds = [];

          // Fetch last 3 receiver IDs from receiver tables
          foreach ($receiverTables as $table) {
              $sql = "SELECT id FROM $table ORDER BY id DESC LIMIT 1";
              $result = $conn->query($sql);
              if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                      $receiverIds[] = $row['id'];  // Add each receiver ID to the array
                      $receiverSum += $row['id'];   // Add the ID to the receiver sum
                  }
              }
          }

          // Display the last 3 receiver IDs and their sum
          echo "<table class='donor-table'>";
          
          echo "<tr><td style='color: #f3971b; text-align: right; vertical-align: middle; font-size: 24px;'><strong>People Benefitted: " . $receiverSum . "</strong></td></tr>";
          echo "</table>";
          // Close database connection
          $conn->close();
        ?>
      </td>
    </tr>
  </table>
</div>

  
  
  <!---start About section-->
  <table id="about" border="0" width="100%" cellpadding="0" cellspacing="0" bgcolor="transparent">
    <tbody><tr>
        <td>
            <table border="0" width="85%" cellpadding="15" cellspacing="0" align="center">
                <!--Heading start-->
                <tbody><tr>
                    <td height="180" align="right" valign="left" colspan="2">
                
                        <font face="arial" color="#f3971b" size="6">
                          About Us
                        </font>
                        <hr width="90" color="#f3971b">
                
                </td>
                </tr>
                <!--Heading end-->
                <tr>
                    <td width="40%">
                        <img src="./Html project(DevLine by Israt)_files/girlsdeveloper.jpg" width="90%">
                    </td>
                    <td width="20%" >
                        <font face="arial" color="#009688" size="4" >
                            
                            Kindness Exchange is a platform dedicated to spreading compassion through blood, clothing, and book donations. We connect generous donors with those in need—saving lives, sharing warmth, and empowering minds through education.
                        </font>
                        <br><br>

                    </td>
                </tr>
                <tr>
                    <td>
                        &nbsp;
                    </td>
                </tr>
            </tbody></table>
        </td>
    </tr>
</tbody></table>
   <!---End About section-->

   <!---start footer section-->
   <!---start footer section-->
   <section id="contact">

   <div>
                <center>


                    <h2>
                        <font color=" #f3971b">Contact Us</font><br><br>
                    </h2>
        </center>
        
        </div>
   <table id="header" border="1" width="100%" cellpadding="0" cellspacing="0" bgcolor="#353535">
    <tbody><tr>
        <td>
            <table border="0" width="85%" cellpadding="25" cellspacing="0" align="center">
                
                <tbody><tr>
                    
                        <td width="25%" valign="center" style="text-align: center;>
                
                            <font face="arial" color="#f3971b" size="5">
                                <a href="https://www.facebook.com" target="_blank">
                                <img src="facebook.png" width="25%" style="width: 90px; display: block; margin: 0 auto;">
                              
                                </a>
                                <font face="arial" color="#f3971b" size="5">Facebook</font>
                              
                            </font>
                            </td>
                            <td width="25%" valign="center" style="text-align: center;>
                
                                <font face="arial" color="#f3971b" size="5">
                                  <a href="contact.html" target="_blank">
                                  <img src="telephone.png" width="25%"style="width: 60px; display: block; margin: 0 auto;"></a><br>
                                  <font face="arial" color="#f3971b" size="5">Cell:019***</font>
       
                                </font> 
                                </td>
                                <td width="25%" valign="center" style="text-align: center;>
                
                                    <font face="arial" color="#f3971b" size="5">
                                      <a href="https://mail.google.com/mail/u/0/" target="_blank">
                                        <img src="email.png" width="25%"style="width: 60px; display: block; margin: 0 auto;"></a><br>
                                        <font face="arial" color="#f3971b" size="5">Mail Us</font>
                                      
                                    </font>
                                    </td>
                                    <td width="25%" valign="center" style="text-align: center;>
                
                                        <font face="arial" color="#f3971b" size="5">
                                        <a href="https://instagram.com" target="_blank">
                                            <img src="instagram.png" width="25%"style="width: 90px; display: block; margin: 0 auto;"></a>
                                            <font face="arial" color="#f3971b" size="5">Instagram</font>
                                         
                                        </font>
                                        </td>
                                        <td width="95%" valign="center" style="text-align: center;>
                
                                            <font face="arial" color="#f3971b" size="5">
                                            <a href="workongoing.html" target="_blank">
                                                <img src="app.png" width="25%"style="width: 60px; display: block; margin: 0 auto;">
                                                </a><br>
                                                
                                                <font face="arial" color="#f3971b" size="5"> App</font>
                                             
                                           
                                            </td>
                     
                </tr>
                <tr>
                  <td>
                      &nbsp;
                  </td>
              </tr>
              <tr>
                <td>
                    &nbsp;
                </td>
            </tr>
                <tr align="center"><center>
                    <td colspan="5"><font color="#ffffff">   &copy; 2025 Kindness Exchange. All rights reserved.
                </font></td></center></tr>
                <tr>
                    <td>
                        &nbsp;
                    </td>
                </tr>
            </tbody></table>
        </td>
    </tr>
</tbody></table>
</section>
<!---end footer section-->
</body>
 </html>
