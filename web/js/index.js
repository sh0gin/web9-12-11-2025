let input = document.getElementById('user-password');
let newdiv = document.createElement('div')
newdiv.classList.add('danger')
input.parentElement.appendChild(newdiv);


input.addEventListener('input', function (elem) {

    input.classList.remove('border-success', 'border-danger', 'border-warning');

    if (/(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!#$%])[a-zA-Z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'надёжный пароль'
    } else if (/(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])[a-zA-Z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'хороший пароль, чтобы улучшить добавьте спец. символы(!#$%)'
    } else if (/(?=.*[A-Z])(?=.*[a-z])[a-zA-Z0-9!@#$%^&*]/.test(input.value) && input.value.length >= 6) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'средний пароль, чтобы улучшить добавьте цифры и спец. символы(!#$%)'
    } else if (input.value.length <= 6 && input.value.length > 4) {
        newdiv.classList.remove('d-none');
        newdiv.textContent = 'слабый пароль, чтобы улучшить добавьте латиницу двух регистров, цифры и спец. символы(!#$%). Также хорошй пароль должен быть больше 6 символов'
    } else {
        newdiv.classList.add('d-none');
    }

})