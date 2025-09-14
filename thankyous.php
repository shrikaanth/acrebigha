<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You!</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f36f21;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            text-align: center;
        }
        .thank-you-container {
            background-color: white;
            color: #333;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .thank-you-container h1 {
            margin-bottom: 20px;
        }
        .thank-you-container a {
            text-decoration: none;
            color: #f36f21;
            font-weight: bold;
        }
    </style>
    

</head>
<body>
    <div class="thank-you-container">
        <h1>Thank You!</h1>
        <p>Your submission has been received. We will get back to you soon.</p>
        <p><a href="index.php">Go back to Home</a></p>
    </div>
    <!-- Floating Icons -->
<style>
.floating-icons {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.floating-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 55px;
  height: 55px;
  border-radius: 50%;
  background-color: #25d366; /* WhatsApp Green - default */
  color: white;
  text-decoration: none;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
  transition: transform 0.3s ease;
}

.floating-icons a.call-icon {
  background: linear-gradient(135deg, #007bff, #0056b3) !important;
}

.floating-icons a.whatsapp-icon {
  background: linear-gradient(135deg, #25d366, #128c7e) !important;
  box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3) !important;
}

.floating-icons a.whatsapp-icon:hover {
  background: linear-gradient(135deg, #128c7e, #25d366) !important;
  box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4) !important;
}

.floating-icons a:hover {
  transform: scale(1.1);
}

.floating-icons i {
  font-size: 24px;
}
</style>

<!-- Icons from FontAwesome (add in <head> if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<div class="floating-icons">
  <a href="tel:+917799311111" class="call-icon" title="Call Us">
    <i class="fas fa-phone"></i>
  </a>
  <a href="https://wa.me/917799311111" target="_blank" class="whatsapp-icon" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
</div>

</body>
</html>
