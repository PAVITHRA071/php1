<!DOCTYPE html>
<html>
<head>
    <title>Colorful PHP Website</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:linear-gradient(135deg,#ff6b6b,#feca57,#48dbfb,#1dd1a1);
            background-size:400% 400%;
            animation:bg 10s infinite alternate;
            text-align:center;
            color:white;
        }

        @keyframes bg{
            0%{background-position:left;}
            100%{background-position:right;}
        }

        header{
            background:rgba(0,0,0,0.25);
            padding:25px;
        }

        h1{
            font-size:42px;
        }

        .card{
            width:420px;
            margin:70px auto;
            background:white;
            color:#333;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,.3);
        }

        h2{
            color:#ff4757;
        }

        p{
            margin:20px 0;
            font-size:18px;
        }

        button{
            padding:12px 30px;
            background:#6c5ce7;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:17px;
        }

        button:hover{
            background:#341f97;
        }

        footer{
            margin-top:50px;
            padding:15px;
            background:rgba(0,0,0,0.25);
        }
    </style>
</head>

<body>

<header>
    <h1>🌈 Colorful PHP Website</h1>
</header>

<div class="card">

<h2>
<?php
echo "Welcome!";
?>
</h2>

<p>
<?php
echo "This webpage is created using PHP, HTML and CSS.";
?>
</p>

<p>
<?php
echo "Today's Date: " . date("d-m-Y");
?>
</p>

<button onclick="showMsg()">Click Me</button>

</div>

<footer>
<?php
echo "© " . date("Y") . " My PHP Website";
?>
</footer>

<script>
function showMsg(){
    alert("Hello! Welcome to my colorful PHP website.");
}
</script>

</body>
</html>