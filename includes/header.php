<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TARIAN_Bus</title>
    <style>
        /* Basic Reset */
        body, h1, h2, p, ul, li {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: #f4f7f6; 
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #cccccc;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        header {
            background-color: #e6f2ff;
            padding: 15px 20px;
            border-bottom: 2px solid #b3d9ff;
        }

        header h1 {
            color: #004080; 
            font-size: 24px;
        }

        nav {
            background-color: #0059b3;
            display: flex;
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: bold;
        }

        nav a:hover {
            background-color: #0073e6; 
        }

        nav a.active {
            background-color: #003366; 
        }

        main {
            padding: 30px 20px;
            min-height: 300px;
        }
    </style>
</head>
<body>



<!--  -->
<!-- add: tag by selection add deeper blue color. rn its only "home" that is colored dark blue always -->
<!--  -->



<div class="container">
    <header>
        <h1>🚌 TARIAN_Bus</h1>
    </header>
    
    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="ticket_purchase.php">buy ticket (example ai)</a>
        <a href="tickets.php">buy ticket (WIP)</a>
        <a href="profile.php" style="margin-left: auto">Profile</a>

        <!-- replace logout with logo of a door? -->
        <a href="auth/logout.php" id="logout-btn" style="background-color: #cc0000;">Log Out</a> 
    </nav>

    <script>
        document.getElementById('logout-btn').onclick = function(e) {
            // use html popup
            const confirmed = confirm("Are you sure about that?");
            
            if (!confirmed) {
                //cancelled
                e.preventDefault();
            }
        };
    </script>
    
    <main>