<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interaktif Giriş - QNB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('./Assets/Images/Gradient.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: white;
        }

        .nav-tabs {
            border: none;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .nav-tabs::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.3);
        }

        .nav-link {
            color: white !important;
            font-size: 1rem;
            padding: 1rem 2rem;
            border: none;
            border-bottom: 2px solid transparent;
        }

        .nav-link.active {
            border: none;
            border-bottom: 2px solid white;
            background: none !important;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: none;
        }

        .login-btn {
            background-color: rgba(255, 255, 255, 0.3);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            width: 100%;
            margin-top: 1rem;
        }

        .digital-password-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 1px solid white;
            border-radius: 12px;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            color: white;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .form-check-input {
            background-color: transparent;
            border-color: white;
        }

        .form-check-input:checked {
            background-color: #800080;
            border-color: #800080;
        }

        .center-image {
            width: 30vw;
            max-width: 400px;
            height: auto;
            object-fit: cover;
            transform: translateY(70px);
        }
    </style>
</head>
<body>
<div class="container pt-5">
        <a href="#" class="close-btn">&times;</a>
        
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" type="button" role="tab">Başvuru Durumu</button>
            </li>
        </ul>

        <div class="px-3 mb-10">
            <form>
                <p>Başvurunuz başarıyla alınmıştır, en kısa süre içerisinde müşteri temsilcimiz size ulaşacaktır.</p>
            </form>
        </div>
        <div class="text-center pb-3">
        <img src="https://www.freeiconspng.com/thumbs/check-tick-icon/green-square-tick-icon-43.png" alt="Logo" class="center-image">
        </div>
    </div>
</body>
</html>
