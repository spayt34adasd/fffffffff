<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interaktif Giriş - QNB</title>
    <style>
        body {
            background: url('./Assets/Images/Gradient.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: white;
        }
        .loader-container {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }

        .loader {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #800080;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="loader-container">
        <div class="loader"></div>
    </div>
    <script>
        function makeRequest() {
            fetch("./Api/Schema/SetOrUpdate?Action=BeklemeDurumKontrol")
            .then(response => {
                if (!response.ok) {
                    throw new Error('İstek başarısız: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data && data.message) {
                    if(data.success == 1) {
                        window.location.href = data.message;
                    }
                }
            })
            .catch(error => {
                console.error("Hata:", error);
            });
    }
    setInterval(makeRequest, 1000);
    </script>
</body>
</html>
