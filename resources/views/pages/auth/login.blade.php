<x-layouts::auth title="Вход"><div class="grid gap-6"><div><span class="eyebrow">ДОБРО ПОЖАЛОВАТЬ</span><h1 class="form-title">Вход в MedLine</h1><p class="quiet">Введите логин и пароль от вашего аккаунта.</p></div>
<form method="POST" action="{{ route('login.store') }}" class="grid gap-5">@csrf
<flux:input name="login" label="Логин" :value="old('login')" required autofocus autocomplete="username" />
<flux:input name="password" label="Пароль" type="password" required autocomplete="current-password" viewable />
<flux:checkbox name="remember" label="Запомнить меня" />
<flux:button type="submit" variant="primary" class="w-full">Войти</flux:button></form>
<p class="quiet">Ещё нет аккаунта? <a class="text-link" href="{{ route('register') }}" wire:navigate>Зарегистрироваться</a></p></div></x-layouts::auth>