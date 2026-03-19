<?php 
    include 'views/header.php'; 
        if(isset($_session['aid'])){
            header("location:profile.php");
        }    
?>        
      <div class="registration_form">
          <p class="title">LOGIN</p>
          
                <form action="models/login_account.php" method="POST">
                     <?php if(isset($_GET['err'])){
                              echo "<p class=\"alert\">";
                              echo "Invalid Email or Password";
                              echo "</p>";
                              }
                    ?>
                    <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Example@gmail.com">
                    <label for="password">Password</label>  
                        <input type="password" name="password" id="password" placeholder="Password">
                        <input type="submit" values="Signup">
                        
            <form>
        </div>
<?php include 'views/footer.php'; 


