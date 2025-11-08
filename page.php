<html>
<head>
  <link rel="stylesheet" href="style.css">

  <style>

    body{
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      background: grey;
      font-family: 'Dancing script', cursive;
    }

    .container{
      background: #fff;
      height: 80vh;
      width: 95%;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%,-50%);
    }

    .back{
      height: 100%;
      width: 35%;
      background: url("assets/images/1.png")no-repeat;
      background-size: cover;
      background-position: center; 
    }

    .text{
      width: 60%;
      padding: 10px 10px;
      text-align: center;
      position: absolute;
      top: 40%;
      left: 65%;
      transform: translate(-50%,-50%);
      font-size: 20px;
    }

    .btn{
      background: white;
      color: white;
      border: none;
      width: 25%;
      padding: 7px 15px;
      outline: none;
      border-radius: 15px;
      cursor: pointer;
      position: absolute;
      top: 85%;
      left: 65%;
      transform: translate(-50%,-50%);
      font-size: large;
      transition: 0.3s ease;
    }

    .btn:hover{
      background: rgb(0, 162, 232);
      color: white;
    }
  </style>

</head>

<body>
  <div class="container">
    <div class="text">
      <h1>About Us</h1>
      <p>WE ARE THE BIKE RENTAL MANAGER. The only 100% dedicated bike rental booking website. The first Bike Rental Manager (BRM) shop was our own bike shop.<br>&nbsp;</br>Ever Since it has been our aim to make bike rental easier for everyone, everywhere.We focus on making bike rentals easier for you.Your rental business has a unique set of challenges. We are the only dedicated bike rental site and will be able to offer you a solution to match your needs.<br>
      </br>Get in touch with us today! We provide affordable bike rates, we hae lost of Satiisfied customers feedback, you can have a look at our home page too!!<br><br></p>
    </div>

    <div class="back">
      
    </div>
    <button class="btn">
      <a href="contact-us.php">Contact Us</a>
    </button>

    
  </div>

</body>

</html>