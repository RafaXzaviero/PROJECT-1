<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - PPID Bappeda Jateng</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="login">
        <div class="panel">
            <h1>Masuk Admin</h1>
            <p class="sub">PPID Bappeda Provinsi Jawa Tengah</p>
            <form method="POST" action="{{ route('admin.login') }}" class="f">
                @csrf
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')<div class="err">{{ $message }}</div>@enderror

                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" required>

                <label class="chk"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

                <button class="btn" type="submit" style="width:100%;margin-top:18px">Masuk</button>
            </form>
        </div>
        <p class="muted" style="text-align:center"><a href="{{ route('home') }}">← Kembali ke situs</a></p>
    </div>
</body>
</html>
