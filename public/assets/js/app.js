// виконуємо код після повного завантаження сторінки (слухаємо коли стр завант)
document.addEventListener('DOMContentLoaded', function () {
    
    // знаходимо кнопку "Показати пароль" і поле з паролем
    var toggleButton = document.querySelector('[data-toggle-password]');
    var passwordValue = document.getElementById('savedPassword');

    // якщо обидва елементи існують на сторінці
    if (toggleButton && passwordValue) {
        var hiddenText = '••••••••••'; // текст коли пароль прихований
        var isVisible = false; // початковий стан - пароль прихований

        // при кліку на кнопку
        toggleButton.addEventListener('click', function () {
            isVisible = !isVisible; // змінюємо стан на протилежний
            
            // якщо видимий - показуємо пароль, якщо ні - показуємо крапки
            passwordValue.textContent = isVisible ? passwordValue.dataset.password : hiddenText;
            
            // змінюємо текст кнопки
            toggleButton.textContent = isVisible ? 'Сховати пароль' : 'Показати пароль';
        });
    }

    // знаходимо форму видалення
    var deleteForm = document.querySelector('[data-delete-form]');

    // якщо форма існує на сторінці
    if (deleteForm) {
        // при відправці форми
        deleteForm.addEventListener('submit', function (event) {
            // показуємо діалогове вікно підтвердження
            // якщо користувач натиснув "Скасувати" - скасовуємо відправку форми
            if (!confirm('Видалити цей запис назавжди?')) {
                event.preventDefault(); // запис не видаляється
            }
        });
    }
});