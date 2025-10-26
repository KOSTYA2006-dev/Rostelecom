<div class="registration-container">
    <div class="registration-header">
        <h1>Регистрация</h1>
        <p class="description">Введите данные для регистрации в системе</p>
    </div>

<form id="registerForm" method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
        <label for="fullname"><strong>ФИО</strong><span>*</span></label>
        <input type="text" id="fio" name="fio">
    </div>

    <div class="form-group">
        <label for="email"><strong>Email</strong><span>*</span></label>
        <input type="email" id="email" name="email" >
    </div>

    <div class="checkbox-group">
        <input type="checkbox" id="agree">
        <label for="agree" class="checkbox-label">Согласен с правилами использования</label>
    </div>

    <button type="submit" class="btn-register">Создать аккаунт</button>
</form>

<div class="login-link">
    Уже есть аккаунт? <a methods="GET" href="{{route('login')}}">Войти</a>
</div>

<div class="admin-link">
    <a href="{{ route('admin.create.form') }}" style="color: #ff6b6b; font-weight: 600;">🔐 Создать администратора</a>
</div>

</div>
