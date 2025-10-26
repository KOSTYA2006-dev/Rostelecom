# Исправление доступа к аналитике

## ✅ ЧТО ИСПРАВЛЕНО:

### 1. МЕТОД hasAccess() в модели User:

**ДО** (неправильно):
```php
public function hasAccess($role)
{
    if ($this->isPending()) return false;

    $hierarchy = [
        self::ROLE_USER => 1,
        self::ROLE_ANALYST => 2,
        self::ROLE_ADMIN => 3,
    ];

    return $hierarchy[$this->role] >= $hierarchy[$role]; // НЕПРАВИЛЬНО!
}
```

**ПОСЛЕ** (правильно):
```php
public function hasAccess($role)
{
    if ($this->isPending()) return false;
    
    if ($this->isAdmin()) {
        return true; // Админ имеет доступ ко всему
    }
    
    return $this->role === $role; // Строгое соответствие роли
}
```

### 2. MIDDLEWARE CheckRole.php:

**Добавлено**:
```php
if ($user->isPending()) {
    auth()->logout();
    return redirect()->route('login')->with('error', 'Аккаунт не активирован.');
}
```

### 3. СТРАНИЦА 403:

**Создано**: `resources/views/errors/403.blade.php`
- Красивая страница ошибки доступа
- Градиентный дизайн
- Кнопки "На главную" и "Назад"

### 4. ЗАЩИТА В HEADER:

**Уже реализовано** в `resources/views/components/header.blade.php`:
```php
@if(auth()->user()->role === 'analyst')
    <a href="{{ route('analyst.dashboard') }}">Аналитика</a>
@endif
```

---

## РЕЗУЛЬТАТ:

### Доступ к аналитике (`/analyst/dashboard`):

✅ **Может войти**:
- Аналитик (role = 'analyst')
- Админ (role = 'admin') - имеет доступ ко всему

❌ **НЕ может войти**:
- Пользователь (role = 'user') → 403 ошибка
- Неактивированный пользователь (role = null) → редирект на login
- Заблокированный пользователь → редирект на login
- Неавторизованный пользователь → редирект на login

---

## ТЕСТОВЫЕ УЧЕТКИ:

### Аналитик:
- Email: `analyst@rostel.ru`
- Password: `analyst123`
- Доступ: `/analyst/dashboard` ✅

### Админ:
- Email: `admin@rostel.ru`
- Password: `admin123`
- Доступ: `/analyst/dashboard` ✅ (как админ имеет доступ ко всему)

### Пользователь:
- Email: `user@rostel.ru`
- Password: `user123`
- Доступ: `/analyst/dashboard` ❌ → 403 ошибка

---

## ЛОГИКА ДОСТУПА:

```php
// В User модели
hasAccess('analyst') {
    if (role === null) → false // Не активирован
    if (role === 'admin') → true // Админ имеет доступ
    if (role === 'analyst') → true // Аналитик имеет доступ
    if (role === 'user') → false // Пользователь НЕ имеет доступ
}
```

```php
// В CheckRole middleware
1. Проверка авторизации → redirect на login
2. Проверка блокировки → logout + redirect
3. Проверка активации → logout + redirect
4. Проверка роли → 403 ошибка если нет прав
```

---

## ИТОГ:

✅ Middleware `CheckRole` работает  
✅ Метод `hasAccess` исправлен  
✅ Страница 403 создана  
✅ Header показывает аналитику только аналитикам  
✅ Админ имеет доступ ко всему  
✅ Пользователь НЕ имеет доступа к аналитике  

**Доступ к аналитике защищен!** 🔒

