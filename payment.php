<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Payment Success - Zoo Segamat</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    
    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Quicksand:wght@600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Icon Font Stylesheet -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />

    <style>
        .success-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .success-card {
            background: white;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #28a745;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out 0.2s both;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        .success-icon i {
            font-size: 50px;
            color: white;
        }
        
        .checkmark {
            animation: checkmark 0.8s ease-out 0.4s both;
        }
        
        @keyframes checkmark {
            0% {
                transform: scale(0) rotate(-45deg);
            }
            50% {
                transform: scale(1.2) rotate(-45deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
            }
        }
        
        .countdown {
            font-size: 18px;
            color: #666;
            margin-top: 20px;
        }
        
        .countdown-number {
            font-weight: bold;
            color: #28a745;
            font-size: 24px;
        }
    </style>

 
</head>

<body>
    <div class="success-container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check checkmark"></i>
            </div>
            
            <h1 class="text-success mb-4">Booking Successful!</h1>
            
            <h3 class="mb-3">Thank You for Your Booking</h3>
            
            <p class="lead mb-4">
                Your ticket has been successfully booked at Zoo Segamat.
            </p>
            
            <div class="alert alert-success" role="alert">
                <i class="fas fa-envelope me-2"></i>
                A confirmation email has been sent to your email address.
            </div>
            
            <div class="mt-4">
                <i class="fas fa-ticket-alt text-primary me-2"></i>
                <span>Your booking reference will be sent shortly.</span>
            </div>
            
            
            <div class="mt-4">
                <a href="index.html" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-home me-2"></i>Go to Home Now
                </a>
                <a href="new_form_ticket.html" class="btn btn-success btn-lg">
                    <i class="fas fa-ticket-alt me-2"></i>Book Another Ticket
                </a>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>