# 🎓 Platforma Adaptive Learning

## 🇷🇴 Descriere

Platforma Adaptive Learning este o aplicație web educațională dezvoltată în cadrul proiectului de curs pentru specialitatea **Tehnologii Informaționale**.

Scopul platformei este de a crea un mediu de învățare adaptivă care analizează performanța utilizatorilor și personalizează procesul de studiu pe baza rezultatelor obținute.

Sistemul utilizează principii inspirate din teoria **IRT (Item Response Theory)** pentru evaluarea nivelului de cunoștințe și identificarea punctelor slabe ale studentului.

---

## 🇷🇺 Описание

Platforma Adaptive Learning — образовательная веб-платформа, разработанная в рамках курсового проекта по специальности **Информационные технологии**.

Основная цель платформы — предоставить адаптивную систему обучения, которая анализирует результаты пользователей, определяет слабые темы и предлагает персонализированные рекомендации для дальнейшего обучения.

Система использует принципы, основанные на **IRT (Item Response Theory)**, для оценки уровня знаний и адаптации образовательного процесса.

---

# 🚀 Funcționalități / Функциональность

## 👨‍🎓 Student / Студент

Studentul poate:

* Înregistrare și autentificare
* Confirmare email
* Recuperare parolă
* Acces la dashboard personal
* Susținerea testelor adaptive
* Mod Practice pentru exersare
* Vizualizarea progresului
* Analiza performanței
* Identificarea temelor slabe
* Recomandări personalizate
* Acces la baza de cunoștințe
* Obținerea certificatelor
* Vizualizarea istoricului testelor

---

Студент может:

* Регистрироваться и входить в систему
* Подтверждать электронную почту
* Восстанавливать пароль
* Работать в личном кабинете
* Проходить адаптивные тесты
* Использовать режим практики
* Отслеживать прогресс обучения
* Просматривать результаты тестов
* Получать рекомендации по обучению
* Изучать материалы из базы знаний
* Получать сертификаты
* Просматривать историю прохождения тестов

---

## 👨‍🏫 Teacher / Преподаватель

Profesorul poate:

* Gestiona grupuri de studenți
* Adăuga studenți în grupuri
* Crea și modifica teste
* Gestiona întrebări
* Crea și modifica discipline
* Gestiona module și submodule
* Atribui teste grupelor
* Analiza rezultatele studenților
* Vizualiza statistici
* Analiza calitatea întrebărilor
* Gestiona conținutul educațional

---

Преподаватель может:

* Создавать группы студентов
* Управлять участниками групп
* Создавать и изменять тесты
* Добавлять и редактировать вопросы
* Управлять предметами
* Управлять модулями и подмодулями
* Назначать тесты группам
* Анализировать результаты студентов
* Просматривать статистику
* Анализировать качество вопросов
* Управлять образовательным контентом

---

# 🛠️ Tehnologii utilizate / Используемые технологии

## Frontend

* HTML5
* CSS3
* JavaScript

## Backend

* PHP

## Database

* MySQL
* phpMyAdmin

## Alte tehnologii / Дополнительные технологии

* JSON Import System
* PDF Export
* Session Management
* Role-Based Access Control (RBAC)
* Email Verification
* Password Recovery System

---

# 📂 Structura proiectului / Структура проекта

```text
Adaptive Learning Platform
│
├── admin/                 # Панель преподавателя
├── api/                   # Backend логика и API
├── data/                  # База знаний
├── bdmaker/               # SQL-скрипты создания БД
├── reports/               # Отчёты и сертификаты
├── styles/                # CSS стили
│
├── index.php
├── login.php
├── register.php
├── teacher_panel.php
├── teacher.js
├── import_code.php
├── certificate.php
├── report.php
└── README.md
```

---

# 🗄️ Structura bazei de date / Структура базы данных

Platforma utilizează o bază de date relațională formată din 14 tabele principale:

* users
* subjects
* questions
* question_attempts
* results
* mistakes
* certificates
* assigned_tests
* class_groups
* group_students
* knowledge_modules
* knowledge_submodules
* email_verifications
* password_resets

---

# 📥 Import întrebări din JSON / Импорт вопросов из JSON

Platforma include un sistem de import automat al întrebărilor folosind fișiere JSON.

Funcționalități:

* citirea fișierelor JSON;
* validarea structurii datelor;
* inserarea automată în MySQL;
* actualizarea rapidă a bazei de întrebări.

---

Платформа включает систему автоматического импорта вопросов через JSON-файлы.

Система позволяет:

* загружать большое количество вопросов;
* проверять корректность структуры данных;
* автоматически сохранять вопросы в MySQL;
* ускорять наполнение образовательной базы.

---

# 📊 Analiză și adaptivitate / Аналитика и адаптивность

Platforma oferă:

* evaluarea performanței utilizatorilor;
* identificarea temelor slabe;
* recomandări personalizate;
* monitorizarea progresului;
* generarea certificatelor;
* statistici pentru profesori.

---

Платформа предоставляет:

* анализ результатов обучения;
* определение слабых тем;
* персонализированные рекомендации;
* отслеживание прогресса;
* генерацию сертификатов;
* статистику для преподавателей.

---

# 🔐 Securitate / Безопасность

Sistemul implementează:

* parole stocate sub formă hash;
* verificarea rolurilor utilizatorilor;
* protecția zonelor restricționate;
* confirmarea emailului;
* recuperarea parolei;
* gestionarea sesiunilor.

---

В системе реализованы:

* хранение паролей в виде хэшей;
* проверка ролей пользователей;
* защита закрытых разделов;
* подтверждение электронной почты;
* восстановление пароля;
* управление пользовательскими сессиями.

---

# ⚙️ Instalare / Установка

1. Instalați XAMPP sau alt server PHP/MySQL.
2. Importați baza de date utilizând scripturile SQL din folderul `bdmaker`.
3. Configurați conexiunea la baza de date.
4. Porniți Apache și MySQL.
5. Accesați aplicația prin browser.

---

1. Установите XAMPP или другой сервер с PHP и MySQL.
2. Импортируйте SQL-структуру из папки `bdmaker`.
3. Настройте подключение к базе данных.
4. Запустите Apache и MySQL.
5. Откройте проект через браузер.

---

# 🎯 Scopul proiectului / Цель проекта

Acest proiect a fost realizat ca proiect de curs pentru anul III la specialitatea **Tehnologii Informaționale**.

Obiectivul principal este dezvoltarea unei platforme educaționale moderne care combină:

* dezvoltarea web;
* administrarea bazelor de date;
* sisteme adaptive de învățare;
* gestionarea utilizatorilor;
* analiza performanței educaționale.

---

Данный проект был разработан как курсовая работа 3 курса по специальности **Информационные технологии**.

Основная цель проекта — создание современной образовательной платформы, объединяющей:

* веб-разработку;
* проектирование баз данных;
* адаптивное обучение;
* управление пользователями;
* анализ образовательных результатов.

---

# 👨‍💻 Autor / Автор

Student, anul III
Specialitatea: Tehnologii Informaționale

**Platforma Adaptive Learning**
