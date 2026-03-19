<?php 
    include 'views/header.php';
        if(isset($_SESSION['aid'])){
            header("location:profile.php");
        }
?>
    <div class="registration_form">
        <p class="title">SIGNUP</p>
            <form action="models/register_account.php" method="POST">
                <label for="email">Email</label>
                     <input type="email" name="email" id="email" placeholder="Example@gmail.com">
                <label for="firstname">First name</label>
                     <input type="text" name="firstname" id="firstname" placeholder="Rhenzvy">
                <label for="lastname">Last name</label>
                     <input type="text" name="lastname" id="lastname" placeholder="Opada">    
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Password">    
                <label for="cpassword"> Confirm Password</label>
                <input type="password" name="cpassword" id="cpassword" placeholder="Confirm Password">
                     <input type="submit"value="Submit">
            </form>              
        </div>        
<?php include 'views/footer.php';