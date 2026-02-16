<?php
session_start();
include "_dbconnect.php";
$email = $_SESSION['email'];
$queryfetch = "select * from task where email = '$email' and progress = 'undone' and cat = 'college'";
$rawdata = mysqli_query($conn,$queryfetch);
?>
<html>
    <head>
        <title>To Do List</title>
        <link rel = "stylesheet" href = "style.css">
        <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
        <style>
            .right{
                background-color: ivory;
                /* display: flex; */
                /* justify-content: center;
                justify-content: right; */
                width: 100%;
                background-image: linear-gradient(50deg ,#f5f5dc, lightgreen);
                background-repeat: no-repeat;
                background-size: cover;
            }
        </style>
    </head>
    </head>
    <body>
        <div class = "main">
            <div class = "left">
                <div class = "profile">
                    <div class = "profile-picture">
                        <img src = "images/profile.png" class = "profile-photo">
                    </div>
                    
                    <div class = "info">
                        <p id = "username"><?php
                        echo $_SESSION['username'];
                        ?></p>
                        <p id = "email"><?php
                        echo $_SESSION['email'];
                        ?></p>
                    </div>
                </div>
                <input type = "text" placeholder="Search" id = "Searchbox">
                <a href = "myday.php">
                    <div class = "myday">
                        <!-- <img src = "images/sun.png" class = "left-img"> -->
                        <p class = "left-text">My Day</p>
                    </div>
                </a>
                <a href="important.php">
                    <div class = "important">
                        <!-- <img src = "images/star.png" class = "left-img"> -->
                        <p class = "left-text">Important</p>
                    </div>
                </a>
                <a href = "college.php">
                    <div class = "planned">
                        <!-- <img src = "images/college.png" class = "left-img"> -->
                        <p class = "left-text">College</p>
                    </div>
                </a>
                <a href = "personal.php">
                    <div class = "all">
                        <!-- <img src = "images/infinity.png" class = "left-img"> -->
                        <p class = "left-text">Personal</p>
                    </div>
                </a>
                <a href = "all.php">
                    <div class = "tasks">
                        <!-- <img src = "images/home.png" class = "left-img"> -->
                        <p class = "left-text">All</p>
                    </div>
                </a>
                <div class = "empty">
                </div>
                <div class="catdiv">
                    <form action="cat.php" method="post">
                        <input type = "text" placeholder="Add Category" name = "cat" class = "cat">
                    </form>
                </div>
            </div>

            <div class = "right">
                <div class = "addtaskdiv">
                    <!-- <img src = "images/plus.png" class = "plus"> -->
                    <form action="collegeinput.php" method="post">
                        <input type = "text" placeholder="Add ToDo" class = "textbox" id = "inputBox" name = "task">
                        <input type = "submit" class = "addtaskbtn" id = "addBtn" value = "Add">
                    </form>
                </div>
                <div class = "date">
                    <p class = "date-main">College</p>
                    <input type = "text" class = "textdate" id = "textdate">
                 </div>
                 <div class="em"></div>

                 <div class = "smallbuttons">
                    <a href = "logout.php">
                    <button class = "logoutbtn">
                        <img src="images/logout.png" class = "opimg">
                        LogOut
                    </button>
                    </a>
                    <button class = "opbtn">
                        <img src="images/bulb.png" class = "opimg">
                    </button>
                    <button class = "opbtn">
                        <img src = "images/threedots.png" class = "opimg">
                    </button>
                 </div>
                 <div class = "task">
                    <?php
                    while($row = mysqli_fetch_array($rawdata)){
                    ?>
                    <ul id = "todolist"><li><p><?php
                    echo $row['todo'];
                    ?></p><a href = "complete.php?idc=<?php echo $row['srno'];?>"><button style ="background-color:lightgreen;">Complete</button></a>
                    <a href="delete.php?id=<?php echo $row['srno']; ?>"><button>Delete</button></a>
                    </li>
                    
                </ul>
                <?php
                }
                ?>
                <?php

                $queryvalue = "select * from task where progress = 'completed' and cat = 'college'";
                $value = mysqli_query($conn , $queryvalue);
                $rowdata = mysqli_fetch_assoc($value);
                if(mysqli_num_rows($value)>0){
                ?>
                <p class = "line">---------------------------------------------------- COMPLETED ----------------------------------------------------</p>

                <?php
                }
                ?>
                <?php
                    $querycom = "SELECT * FROM task WHERE email = '$email' and progress = 'completed' and cat = 'college'";
                    $rawdatacom = mysqli_query($conn , $querycom);
                    while($rowcom = mysqli_fetch_array($rawdatacom)){
                    ?>
                    <ul id = "todolist"><li><p class = "underline"><?php
                    echo $rowcom['todo'];
                    ?></p><a href="delete.php?id=<?php echo $rowcom['srno']; ?>"><button>Delete</button></a>
                </ul>
                <?php
                }
                ?>
            </div>
        </div>
        <script src = "script.js"></script>
    </body>
</html>