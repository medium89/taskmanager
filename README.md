Разработка простого API для управления задачами

Требуется реализовать REST API для управления списком задач (To-Do List) на PHP с
использованием Laravel.

Требования к реализации:
1. Создать Laravel-проект (если нет опыта с Laravel, можно на чистом PHP).
2.  Реализовать API с CRUD-операциями для задач:
    Создание задачи: POST /tasks (поля: title, description, status).
    Просмотр списка задач: GET /tasks (возвращает все задачи).
    Просмотр одной задачи: GET /tasks/{id}.
    Обновление задачи: PUT /tasks/{id}.
    Удаление задачи: DELETE /tasks/{id}.
3. Валидация данных (например, title не должен быть пустым).
4. Использовать SQLite или MySQL в качестве базы данных.



## Запуск проекта

Для запуска контейнеров из корня проекта:
```bash
docker compose -f docker/docker-compose.yml up -d
```

Приложение будет доступно по адресу:
`http://localhost:8000`

phpMyAdmin будет доступен по адресу:
`http://localhost:8080`

## Миграции
```bash
docker exec docker-php-1 php artisan migrate
```

## Сидер тестовых данных

В проекте добавлен сидер, который создает 10 тестовых задач с реалистичными названиями и описаниями.

Запустить все сидеры:
```bash
docker exec docker-php-1 php artisan db:seed
```

Если нужно полностью пересоздать базу и заново заполнить тестовыми данными:
```bash
docker exec docker-php-1 php artisan migrate:fresh --seed
```

## Маршруты API

В текущей реализации маршруты доступны с префиксом `/api`:

- `GET /api/tasks`
- `POST /api/tasks`
- `GET /api/tasks/{id}`
- `PUT /api/tasks/{id}`
- `DELETE /api/tasks/{id}`

## Примеры запросов

Во всех примерах ниже используется `jq`, чтобы JSON-ответы красиво форматировались, а кириллица отображалась нормально.

Получить список задач:
```bash
curl -s http://localhost:8000/api/tasks | jq
```

Создать задачу:
```bash
curl -s -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Подготовить презентацию",
    "description": "Собрать материалы для встречи с заказчиком",
    "status": "new"
  }' | jq
```

Получить одну задачу:
```bash
curl -s http://localhost:8000/api/tasks/1 | jq
```

Обновить задачу:
```bash
curl -s -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Подготовить презентацию для клиента",
    "description": "Обновить слайды и проверить финальную версию",
    "status": "in_progress"
  }' | jq
```

Удалить задачу:
```bash
curl -s -X DELETE http://localhost:8000/api/tasks/1 | jq
```
