# Установка проекта

'''php artisan migrate'''

'''php artisan db:seed''' 

# Авторизация пользователя

http://appcars.test/api/user/login

ввести праметры email и password, результат ответа токен

# Получение доступных машин

http://appcars.test/api/cars

Заголовок авторизации: Autorization: Bear Token

Праметры: (опционально)

- model_id

- comfort_id
