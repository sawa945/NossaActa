<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md bg-white p-8 rounded shadow">
            <h1 class="text-2xl font-bold mb-6">Alterar Senha</h1>
            @if (session('warning'))
                <div class="bg-yellow-100 text-yellow-700 p-3 rounded mb-4">
                    {{ session('warning') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Senha atual</label>
                    <input type="password" name="current_password" class="w-full border rounded p-2" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Nova senha</label>
                    <input type="password" name="password" class="w-full border rounded p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Confirmar nova senha</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Salvar</button>
            </form>
        </div>
    </div>
</body>
</html>

