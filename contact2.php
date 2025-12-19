<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- ✅ Inline CSS Inside <style> -->
    <style>
        *
        {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            background: url(cont.jpg);
            background-size: cover;
        }

        /* body::before {
            opacity: 75%;
        } */

        .contact{
            position: relative;
            min-height: 100vh;
            padding: 50px 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .contact .content{
            max-width: 800px;
            text-align: center;
            position: absolute;
            top: 50px;
        }

        .contact .content h1{
            font-size: 48px;
            font-weight: 800;
            color: rgb(252, 247, 247);
        }

        /* .contact .content p{
        font-weight: 300;
        color: rgb(17, 16, 16);
        } */

        .container{
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 30px;
        }

        .container .contactInfo{
            width: 450px;
            height: 380px;
            display: flex;
            flex-direction: column;
            position: absolute;
            right: 58%;
            background: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
            padding: 20px;
            border-radius: 15px; /* Optional: Rounds the corners */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Optional: Adds a shadow for better visibility */
        }

        .container .contactInfo .box{
            position: relative;
            padding: 20px 0;
            display: flex;
        }

        .container .contactInfo .box .icon,
        .social-icons .icons {
            display: flex; /* Ensures icons are centered */
            justify-content: center;
            align-items: center;
            width: 50px; /* Circle width */
            height: 50px; /* Circle height */
            background-color: white; /* Circle background color */
            border-radius: 50%; /* Makes the container circular */
            font-size: 24px; /* Icon size */
            color: #090909; /* Icon color */
            transition: all 0.3s ease; /* Smooth hover effect */                                    
        
        }

        /* Adding hover effect for the icons */
        .container .contactInfo .box .icon:hover,
        .social-icons .icons:hover {
            background-color: #83ced4; /* Change circle color on hover */
            color: white; /* Change icon color on hover */
            transform: scale(1.1); /* Slightly enlarge the icon on hover */
        }

        /* Spacing for social icons */
        .social-icons .icons {
            margin: 0 10px;
        }

        .social-icons {
            display: flex; 
            padding-top: 35px;
            padding-right: 50px;
        }


        .container .contactInfo .box .text{
            display: flex;
            margin-left: 20px;
            font-size: 18px;
            color: rgb(254, 253, 253);
            flex-direction: column;
            font-weight: 300px;
            font-weight: bold;
        }

        .container .contactInfo .box .text p:hover{
            font-size: 22px;
        }

        .container .contactInfo .box .text h3{
            font-weight: 800;
            color: rgb(130, 227, 234);
        }

        .contactForm{
            width: 26%;
            padding: 40px;
            background-color: white;
            border-radius: 1%;
            left: 60%;
            position: absolute;
        }

        .contactForm h2{
            font-size: 30px;
            color: black;
            font-weight: 500;
        }

        .contactForm .inputBox{
            position: relative;
            width: 100%;
            margin-top: 10px;
        }

        .contactForm .inputBox input,
        .contactForm .inputBox textarea
        {
            width: 100%;
            padding: 5px 0;
            font-size: 16px;
            margin: 10px 0;
            border: none;
            border-bottom: 2px solid black;
            outline: none;
        }

        .contactForm .inputBox span{
            position: absolute;
            left: 0; 
            padding: 5px 0;
            font-size: 16px;
            margin: 10px 0;
            pointer-events: none;
            transition: 0.5s;
            color:rgb(16, 16, 16);
        } 

        .contactForm .inputBox input:focus ~ span,
        .contactForm .inputBox input:valid ~ span,
        .contactForm .inputBox textarea:focus ~ span,
        .contactForm .inputBox textarea:valid ~ span
        {
            color: #9a4b4b;
            font-size: 12px;
            transform: translateY(-20px);
        }

        .contactForm .inputBox input[type="submit"]
        {
            width: 100px;
            background-color: rgb(89, 189, 189);
            color: white;
            border: none;
            cursor: pointer;
            padding: 10px;
            font-size: 18px;
            border-radius: 10px;
        }

        .contactForm .inputBox input[type="submit"]:hover{
            background-color: rgb(13, 158, 158);
            color: #060606;
            transform: scale(1.1);
        }

    </style>
</head>

<body>
    <section class="contact">
        <div class="content">
            <h1>Contact Us</h1>
        </div>

        <div class="container">
            <div class="contactInfo">
                <div class="box">
                    <div class="icon"><i class="fa-solid fa-phone-volume"></i></div>
                    <div class="text">
                        <h3>Phone</h3>
                        <p>07*******</p>
                    </div>
                </div>

                <div class="box">
                    <div class="icon"><i class="fa fa-envelope" aria-hidden="true"></i></div>
                    <div class="text">
                        <h3>Email</h3>
                        <p>pranapulse@gmail.com</p>
                    </div>
                </div>

                <!-- link this -->
                <div class="social-icons">
                    <div class="icons"><i class="fa-brands fa-square-whatsapp"></i></div>
                    <div class="icons"><i class="fa-brands fa-facebook"></i></div>
                    <div class="icons"><i class="fa-brands fa-telegram"></i></div>
                    <div class="icons"><i class="fa-brands fa-tiktok"></i></div>
                    <div class="icons"><i class="fa-brands fa-youtube"></i></div>
                
                
                
                
                </div>
            </div>

            <div class="contactForm">
                <form action="mailer.php" method="POST">
                    <h2>Send Message</h2>
                    <div class="inputBox">
                        <input type="text" name="fullname" required>
                        <span>Full Name</span>
                    </div>

                    <div class="inputBox">
                        <input type="email" name="email" required>
                        <span>Email</span>
                    </div>

                    <div class="inputBox">
                        <textarea name="message" required></textarea>
                        <span>Type Your Message...</span>
                    </div>

                    <div class="inputBox">
                        <input type="submit" name="submit" value="Send">
                    </div>
                </form>
            </div>
        </div>
    </section>
</body>
</html>