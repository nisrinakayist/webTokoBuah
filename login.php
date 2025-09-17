<?php
    session_start();
    if(isset($_SESSION['username'])) {
        header("location: index.php");
    }else {
?>
    <html>
        <head>
                <link rel="stylesheet" href="style.css">
        </head>
        <body id="login-page">
            <div class="login-container">
            <h1>LOG IN</h1>
            <form action="proseslogin.php" method="post">
                <div class="form-group">
                <!-- <table align="center"> -->
                    
                    <label for="username">Username</label>
                    <input type="text" name="username" id="usename" placeholder="Enter your username" required>
                 </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="Enter your password" required>
                </div>
                    <button type="submit" name="submit"  class="login-button">Login</button>
                
                <!-- </table> -->
            </form>
    </div>
        </body>
    </html>          
    <?php
    }
    ?>