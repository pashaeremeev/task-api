# Task API

RESTful API для управления задачами, построенное на **Yii2** с использованием **Docker**.

---

## Требования
- Docker  
- Docker Compose  

---

## 🚀 Быстрый старт

1. **Клонируйте репозиторий:**
   ```bash
   git clone <repository-url>
   cd task-api
   ```

2. **Настройте переменные окружения:**
   ```bash
   cp .env.example .env
   ```
   Отредактируйте файл `.env`, указав свои настройки БД.

3. **Запустите приложение:**
   ```bash
   docker compose up -d --build
   ```
   При старте контейнера автоматически выполняются запуском docker/php/start.sh:
   - установка зависимостей (`composer install`),
   - применение миграций (`php yii migrate`).

   ⚡ При необходимости эти шаги можно выполнить вручную:
   ```bash
   docker compose exec php composer install
   docker compose exec php php yii migrate
   ```

4. **Настройте подключение к базе данных (если требуется вручную):**
   ```bash
   cp common/config/db.php.example common/config/db.php
   ```
   Отредактируйте `common/config/db.php`, указав параметры подключения (хост, порт, имя базы, логин, пароль).

---

## 📌 API Endpoints

### 🔹 Получить все задачи
**GET** `/task`  
Пример запроса:
```bash
curl -X GET http://localhost/task
```

Пример ответа:
```json
[
    {
        "task_id": 1,
        "title": "Пример задачи",
        "desc": "Описание задачи",
        "completed": false,
        "created_at": "2023-01-01 12:00:00",
        "updated_at": "2023-01-01 12:00:00"
    }
]
```

---

### 🔹 Получить задачу по ID
**GET** `/task/{id}`  
Пример запроса:
```bash
curl -X GET http://localhost/task/1
```

Пример ответа:
```json
{
    "task_id": 1,
    "title": "Пример задачи",
    "desc": "Описание задачи",
    "completed": false,
    "created_at": "2023-01-01 12:00:00",
    "updated_at": "2023-01-01 12:00:00"
}
```

---

### 🔹 Создать новую задачу
**POST** `/task`  
Пример запроса:
```bash
curl -X POST http://localhost/task   -H "Content-Type: application/json"   -d '{
    "title": "Новая задача",
    "desc": "Описание новой задачи",
    "completed": false
  }'
```

Пример ответа:
```json
{
    "title": "Новая задача",
    "desc": "Описание новой задачи",
    "completed": false,
    "created_at": {
        "expression": "NOW()",
        "params": []
    },
    "updated_at": {
        "expression": "NOW()",
        "params": []
    },
    "id": 4
}
```

---

### 🔹 Обновить задачу
**PUT** `/task/{id}`  
Пример запроса:
```bash
curl -X PUT http://localhost/task/1   -H "Content-Type: application/json"   -d '{
    "title": "Обновлённый заголовок",
    "completed": true
  }'
```

Пример ответа:
```json
{
    "id": 4,
    "title": "Новая задача 4",
    "desc": "Описание новой задачи",
    "completed": false,
    "created_at": "2025-09-17 15:42:16",
    "updated_at": {
        "expression": "NOW()",
        "params": []
    }
}
```

---

### 🔹 Удалить задачу
**DELETE** `/task/{id}`  
Пример запроса:
```bash
curl -X DELETE http://localhost/task/1
```

Ответ: **HTTP 204 No Content**

---

## ⚠️ Обработка ошибок

При ошибках API возвращает соответствующие HTTP-статусы:

- **400 Bad Request** – неверные данные запроса  
- **404 Not Found** – задача не найдена  
- **405 Method Not Allowed** – метод недоступен (проверьте метод заголовка и эндпоинт)  
- **500 Internal Server Error** – серверная ошибка  

---

## 🛑 Остановка приложения

```bash
docker compose down
```

---

## ⚙️ Технические детали

- Фреймворк: **Yii2**  
- База данных: **PostgreSQL**  
- Контейнеризация: **Docker + Docker Compose**  
- Формат данных: **JSON**  
