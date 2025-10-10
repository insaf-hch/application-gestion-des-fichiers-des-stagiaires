<!DOCTYPE html>
<html>
<head>
    <title>Mot de passe oublié</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 300px;
        }

        input[type="email"],
        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        .error {
            color: red;
        }

        .status {
            color: green;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Réinitialiser le mot de passe</h2>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">{{ $errors->first('email') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label for="email">Adresse e-mail :</label>
            <input type="email" name="email" required placeholder="exemple@mail.com">
            <button type="submit">Envoyer le lien</button>
        </form>
    </div>
</body>
</html>
