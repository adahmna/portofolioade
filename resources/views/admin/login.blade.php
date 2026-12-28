<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    {{-- Favicon browser tetap pakai icon kecil --}}
    
    <title>Login admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- 1. LINK CDN FONT AWESOME --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- 2. LINK THEMIFY ICONS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">

    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">

    <style>
    .password-container {
        position: relative;
        width: 100%;
    }

    .password-container input {
        padding-right: 40px !important;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #a1a1a1;
        z-index: 10;
        font-size: 14px;
    }

    .back-to-beranda {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 20;
    }
    </style>
    
<link rel="stylesheet" href="{{ asset('css/login3d.css') }}"></head>
<body>
<a href="{{ route('beranda') }}" class="btn btn-outline-light btn-sm" style="position:fixed;top:20px;left:20px;z-index:10">&larr; Kembali ke beranda</a>
<div class="main-wrapper">
<div class="auth-wrapper d-flex no-block justify-content-center align-items-center bg-dark" style="min-height:100vh">
<div class="auth-box bg-dark border-top border-secondary">
  <div class="text-center p-t-20 p-b-20">
    <img src="{{ asset('favicon.svg') }}" alt="Logo A" width="110" height="110">
    <h3 class="text-white font-bold m-t-10">Ade Ahmad Maulana</h3>
    <span class="text-white">Masuk ke panel admin</span>
  </div>
  @if (session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
  @foreach ($errors->all() as $e)<div class="alert alert-danger">{{ $e }}</div>@endforeach
    @php $tahap = $tahap ?? 'login'; @endphp
  @if ($tahap === 'otp')
  <form class="m-t-20 p-b-20" method="post" action="{{ route('lupa.cek') }}">
    @csrf
    <p class="text-white text-center">Masukkan 6 angka kode OTP dari email Anda.</p>
    <div class="input-group mb-3">
      <div class="input-group-prepend"><span class="input-group-text bg-success text-white"><i class="ti-key"></i></span></div>
      <input class="form-control form-control-lg" type="text" name="otp" inputmode="numeric" maxlength="6" placeholder="Kode OTP" autocomplete="one-time-code" required>
    </div>
    <div class="d-flex justify-content-between">
      <a class="btn btn-info" href="{{ route('login') }}">Kembali / Kirim ulang</a>
      <button class="btn btn-success">Verifikasi</button>
    </div>
  </form>
  @elseif ($tahap === 'baru')
  <form class="m-t-20 p-b-20" method="post" action="{{ route('lupa.simpan') }}">
    @csrf
    <div class="input-group mb-3">
      <div class="input-group-prepend"><span class="input-group-text bg-warning text-white"><i class="ti-lock"></i></span></div>
      <input class="form-control form-control-lg" type="password" name="password" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}" title="Minimal 8 karakter, ada huruf besar, angka, dan tanda" minlength="8" placeholder="Password baru (min. 8 karakter)" required>
    </div>
    <div class="input-group mb-3">
      <div class="input-group-prepend"><span class="input-group-text bg-warning text-white"><i class="ti-lock"></i></span></div>
      <input class="form-control form-control-lg" type="password" name="password_confirmation" minlength="8" placeholder="Ulangi password baru" required>
    </div>
    <button class="btn btn-success btn-block btn-lg">Simpan Password</button>
  </form>
  @else
  <div id="loginform">
  <form class="form-horizontal m-t-20" method="post" action="{{ route('login') }}">
    @csrf
    <div class="input-group mb-3">
      <div class="input-group-prepend"><span class="input-group-text bg-success text-white"><i class="ti-user"></i></span></div>
      <input class="form-control form-control-lg" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    </div>
    <div class="input-group mb-3">
      <div class="input-group-prepend"><span class="input-group-text bg-warning text-white"><i class="ti-pencil"></i></span></div>
      <input class="form-control form-control-lg" type="password" id="sandi" name="password" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}" title="Minimal 8 karakter, ada huruf besar, angka, dan tanda" placeholder="Kata sandi" required>
      <div class="input-group-append"><button type="button" class="btn btn-secondary" aria-label="Lihat kata sandi" onclick="sandi.type = sandi.type === 'password' ? 'text' : 'password'"><i class="mdi mdi-eye"></i></button></div>
    </div>
    <div class="d-flex justify-content-between border-top border-secondary p-t-20 p-b-20">
      <button type="button" class="btn btn-info" onclick="ganti(true)"><i class="fa fa-lock m-r-5"></i> Lupa Password?</button>
      <button class="btn btn-success">Login</button>
    </div>
  </form>
  </div>
  <div id="recoverform" style="display:none">
    <p class="text-white text-center">Masukkan email admin, kami kirim kode OTP.</p>
    <form class="m-t-20 p-b-20" method="post" action="{{ route('lupa.kirim') }}">
      @csrf
      <div class="input-group mb-3">
      <div class="input-group-prepend"><span class="input-group-text bg-danger text-white"><i class="ti-email"></i></span></div>
      <input class="form-control form-control-lg" type="email" name="email" placeholder="Email" required>
    </div>
      <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-success" onclick="ganti(false)">Kembali ke Login</button>
        <button class="btn btn-info">Kirim Kode</button>
      </div>
    </form>
  </div>
  <script>
    function ganti(lupa) {
      document.getElementById('loginform').style.display = lupa ? 'none' : '';
      document.getElementById('recoverform').style.display = lupa ? 'block' : 'none';
    }
  </script>
  @endif
</div>
</div>
</div>
<script id="mata-baru">
document.querySelectorAll('input[name^="password"]:not(#sandi)').forEach(function (kotak) {
    var wadah = document.createElement('div');
    wadah.className = 'input-group-append';
    wadah.innerHTML = '<button type="button" class="btn btn-secondary" aria-label="Lihat kata sandi"><i class="mdi mdi-eye"></i></button>';
    wadah.firstChild.onclick = function () {
        var sembunyi = kotak.type === 'password';
        kotak.type = sembunyi ? 'text' : 'password';
        this.firstChild.className = sembunyi ? 'mdi mdi-eye-off' : 'mdi mdi-eye';
    };
    kotak.parentNode.appendChild(wadah);
});
</script>
<script id="pesan-indo">
document.querySelectorAll('input').forEach(function (kotak) {
    kotak.addEventListener('invalid', function () {
        kotak.setCustomValidity('');
        var v = kotak.validity, pesan = '';
        if (v.valueMissing) pesan = 'Kolom ini wajib diisi.';
        else if (v.typeMismatch) pesan = 'Format email belum benar.';
        else if (v.patternMismatch || v.tooShort) pesan = 'Password minimal 8 karakter, wajib ada huruf besar, angka, dan tanda.';
        kotak.setCustomValidity(pesan);
    });
    kotak.addEventListener('input', function () { kotak.setCustomValidity(''); });
});
</script>
@if (session('lupa'))
<script>
ganti(true);
document.querySelector('#recoverform input[type=email]').value = @json(session('lupa'));
</script>
@endif
<script src="{{ asset('js/login3d.js') }}"></script><script src="{{ asset('js/muncul.js') }}"></script>
</body>
</html>