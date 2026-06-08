<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COGEMOR — @yield('title', 'Connexion')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://media.istockphoto.com/id/1165628260/photo/tropical-leaves-abstract-green-leaves-texture.jpg?s=170667a&w=0&k=20&c=sYXXT1KA9IgQnt5THnPJHFMRuNcvjwbWm0pj-89zhYQ=');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .auth-logo {
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        .form-label {
            color: #fff;
            font-weight: 600;
            text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #fff;
            border-radius: 8px;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.8);
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.2);
        }

        .form-check-label {
            color: #fff;
        }

        .form-check-input {
            background-color: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.5);
        }

        .btn-primary {
            background-color: #2d6a4f;
            border-color: #2d6a4f;
        }

        .btn-primary:hover {
            background-color: #1b4332;
            border-color: #1b4332;
        }

        .text-success {
            color: #a8f0c6 !important;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #fff;
            -webkit-box-shadow: 0 0 0px 1000px rgba(45,106,79,0.5) inset;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-logo">
                <i class="bi bi-leaf-fill"></i> COGEMOR
            </div>
            <p class="text-muted small mt-1">Gestion Commerciale & Stock</p>
        </div>
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>