<x-guest-layout>
    <style>
        :root {
            --main-color: #e11d48; /* merah elegan */
            --bg-color: #fff;
            --font-color: #111;
            --font-color-sub: #777;
            --input-focus: #fb7185;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .form {
            background: var(--bg-color);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            max-width: 380px;
            margin: 60px auto;
            text-align: center;
        }

        .title {
            font-size: 26px;
            font-weight: 700;
            color: var(--font-color);
            margin-bottom: 10px;
        }

        .title span {
            font-size: 14px;
            color: var(--font-color-sub);
            font-weight: 400;
        }

        .input {
            width: 100%;
            padding: 12px 14px;
            margin-top: 20px;
            border: 2px solid var(--main-color);
            border-radius: 8px;
            outline: none;
            color: var(--font-color);
            transition: all 0.3s ease;
        }

        .input::placeholder {
            color: var(--font-color-sub);
            opacity: 0.8;
        }

        .input:focus {
            border: 2px solid var(--input-focus);
        }

        .button-confirm {
            margin-top: 30px;
            width: 100%;
            height: 45px;
            border-radius: 8px;
            border: 2px solid var(--main-color);
            background-color: var(--bg-color);
            box-shadow: 4px 4px var(--main-color);
            font-size: 16px;
            font-weight: 600;
            color: var(--font-color);
            cursor: pointer;
            transition: all 0.3s;
        }

        .button-confirm:hover {
            background-color: var(--main-color);
            color: #fff;
        }

        .button-confirm:active {
            box-shadow: 0px 0px var(--main-color);
            transform: translate(3px, 3px);
        }

        .bottom-text {
            margin-top: 20px;
            font-size: 14px;
            color: var(--font-color-sub);
        }

        .bottom-text a {
            color: var(--main-color);
            font-weight: 600;
            text-decoration: none;
        }

        .bottom-text a:hover {
            text-decoration: underline;
        }
    </style>

    <form class="form" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="title">
            Daftar Akun Baru<br>
            <span>Isi data di bawah untuk melanjutkan</span>
        </div>

        <!-- Name -->
        <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus class="input">
        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />

        <!-- Email -->
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required class="input">
        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />

        <!-- Password -->
        <input type="password" name="password" placeholder="Password" required class="input">
        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />

        <!-- Confirm Password -->
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required class="input">
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />

        <!-- Submit -->
        <button type="submit" class="button-confirm">Daftar →</button>

        <!-- Sudah punya akun -->
        @if (Route::has('login'))
            <div class="bottom-text">
                Sudah punya akun? <a href="{{ route('login') }}">Login</a>
            </div>
        @endif
    </form>
</x-guest-layout>
