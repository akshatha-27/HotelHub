⚙️ Installation Steps

🗂️ 1. Extract the Project

Download and extract the HotelHub.zip file.

Move the extracted folder to your local server directory:

XAMPP: C:\xampp\htdocs\hotel_booking_system

WAMP: C:\wamp\www\hotel_booking_system

🧰 2. Install Vendor Folder

If the vendor folder is missing, install dependencies using Composer:

Open Command Prompt in your project folder.

Run the following command:

composer install

This will create the vendor directory with all required libraries (like PHPMailer, Google API Client, etc.).

⚠️ Make sure Composer(https://getcomposer.org/download/)
 is installed on your system before running the command.

💾 3. Database Setup

Open phpMyAdmin 

Click on Choose File → Choose the provided hotelhub.sql file. → Import


🔑 4. Google Sign-In Setup

📺 Reference Video:
(https://youtu.be/OpvcXKn20Os?si=oSUTXhXl1UJ1uYC2)

Copy your Client ID and Client Secret into the configuration file(signin-google.php)

📧 5. Email Setup (PHPMailer)

Open your email configuration file (send_reset_link.php)

Update Gmail SMTP settings:

$mail->Host = 'smtp.gmail.com';
$mail->Username = 'your_email@gmail.com';
$mail->Password = 'your_app_password';


Use a Gmail App Password (not your regular password).
Generate here

📺 Reference Video:
(https://youtu.be/MkLX85XU5rU?si=70lditxwfjbZv5jD)

💳 6. Razorpay Payment Integration

Create a test account on Razorpay

Go to Settings → API Keys → Generate new keys.

Add your Key ID and Key Secret to your Razorpay config file(create_order.php & order-summary.php & payment-success.php)

$keyId = "rzp_test_123456789";
$keySecret = "your_secret_key";

📺 Reference Video:
(https://youtu.be/qbS_AFSUze4?si=k7ZHLzEXrq8uOrDT)

🧭 7. Run the Project

Start Apache and MySQL in XAMPP/WAMP.

In your browser, go to:

http://localhost/HotelHub/homepage/home.php
