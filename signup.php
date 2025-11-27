<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <form action="insert.php" enctype="multipart/form-data" method="post" id="registrationForm">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="number">Mobile Number:</label>
                <input type="text" id="number" name="number" required>
            </div>

            <div class="form-group">
                <label for="countries">Country:</label>
                <select name="countries" id="countries" required>
                    <option value="">Select a country</option>
                    <?php
                        require("admin/connection.php");
                        $res = $con->query("SELECT * FROM countries");

                        if ($res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                ?>
                                <option value="<?php echo $row['cont_id']; ?>">
                                    <?php echo $row['name']; ?>
                                </option>
                                <?php
                            }
                        }
                    ?>

                </select>

            </div>
             <div class="form-group">
                <label for="states">States:</label>
                <select name="states" id="states" required>
                    <option>Select a States</option>

                </select>

            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>

            <button type="submit">Register</button>

            <div class="text">
                <h3>Already have an account? <a href="login.php">Login</a></h3>
            </div>
        </form>
    </div>

    <script src="script.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #f878c7;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        button:hover {
            background-color: #e86ef3;
        }

        .text {
            text-align: center;
            margin-top: 15px;
        }

        .text a {
            color: #f878c7;
            text-decoration: none;
        }

        .text a:hover {
            text-decoration: underline;
        }
    </style>
<script>
$(document).ready(function()
    {
        $("#countries").change(function()
        {
    var countries=$(this).val();


    	$.ajax({
		url: 'searchstate.php',
		type:'POST',
		data:{countries:countries},
		success:function(data){
			
			  $('#states').html(data);
			 
		 }

});

     } );
    
});
</script>
</body>
</html>
