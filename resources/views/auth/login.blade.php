<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - SCEE</title>
    <style>
        body { font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; }
        .login-card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; font-size: 0.9rem; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Acesso ao SCEE</h2>
    
    @if($errors->has('erro'))
        <div class="error">{{ $errors->first('erro') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <label>Login:</label>
        <input type="text" name="login" placeholder="Ex: admin ou prof" required>

        <label>Senha:</label>
        <input type="password" name="password" placeholder="Ex: 123 ou qwer" required>

        <button type="submit">ENTRAR</button>
    </form>
</div>

</body>
</html>