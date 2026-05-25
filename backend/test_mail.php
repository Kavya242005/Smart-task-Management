<?php
require_once "mail_config.php";

sendMail(
    "yourgmail@gmail.com",
    "Test Email ✅",
    "If you received this mail, email setup works!"
);

echo "Mail sent";
