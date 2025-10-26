<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление проектами - Проекты</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/project.css">
    <link rel="stylesheet" href="css/user.css">

</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">Ростелеком Бизнес</div>
            <div class="auth-links">
                <a href="login.html" class="auth-link">Роль</a>
                <a href="registration.html" class="auth-link active">Иван Петров</a>
            </div>
        </div>
    </header>

    <div class="user-container">
        <div class="nav-buttons">
            <a href="project.html" class="nav-button">
                <span class="button-text">Написание проектов</span>
            </a>
            <a href="user.blade.php" class="nav-button">
                <span class="button-text">Дашбоард</span>
            <a href="reports.blade.php" class="nav-button">
                <span class="button-text">Просмотр отчетов</span>
            </a>
        </div>

            <section class="projects-overview">
                <h2>Управление проектами</h2>
                <div class="projects-toolbar">
                    <div class="search-box">
                        <input type="text" placeholder="Поиск проектов..." class="form-control">
                    </div>
                    <div class="filters">
                        <select class="form-control">
                            <option>Все этапы</option>
                            <option>Инициация</option>
                            <option>Планирование</option>
                            <option>Реализация</option>
                            <option>Завершение</option>
                        </select>
                        <select class="form-control">
                            <option>Все менеджеры</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" id="add-project-btn">+ Новый проект</button>
                </div>
            </section>

            <section class="projects-section">
                <div class="projects-grid">
                    <div class="project-card">
                        <div class="project-header">
                            <h3>Проект "Цифровизация"</h3>
                            <span class="project-stage stage-implementation">В реализации</span>
                        </div>
                        <div class="project-info">
                            <div class="info-item">
                                <label>Менеджер:</label>
                                <span>Иван Петров</span>
                            </div>
                            <div class="info-item">
                                <label>ИНН:</label>
                                <span>1234567890</span>
                            </div>
                            <div class="info-item">
                                <label>Услуга:</label>
                                <span>Облачная инфраструктура</span>
                            </div>
                            <div class="info-item">
                                <label>Выручка:</label>
                                <span class="revenue">₽15,200,000</span>
                            </div>
                        </div>
                        <div class="project-actions">
                            <button class="btn">История</button>
                        </div>
                    </div>

                    <div class="project-card">
                        <div class="project-header">
                            <h3>Проект "Автоматизация"</h3>
                            <span class="project-stage stage-planning">Планирование</span>
                        </div>
                        <div class="project-info">
                            <div class="info-item">
                                <label>Менеджер:</label>
                                <span>Анна Смирнова</span>
                            </div>
                            <div class="info-item">
                                <label>ИНН:</label>
                                <span>0987654321</span>
                            </div>
                            <div class="info-item">
                                <label>Услуга:</label>
                                <span>Системы автоматизации</span>
                            </div>
                            <div class="info-item">
                                <label>Выручка:</label>
                                <span class="revenue">₽8,500,000</span>
                            </div>
                        </div>
                        <div class="project-actions">
                            <button class="btn">История</button>
                        </div>
                    </div>

                    <div class="project-card">
                        <div class="project-header">
                            <h3>Проект "Безопасность"</h3>
                            <span class="project-stage stage-initiation">Инициация</span>
                        </div>
                        <div class="project-info">
                            <div class="info-item">
                                <label>Менеджер:</label>
                                <span>Дмитрий Козлов</span>
                            </div>
                            <div class="info-item">
                                <label>ИНН:</label>
                                <span>1122334455</span>
                            </div>
                            <div class="info-item">
                                <label>Услуга:</label>
                                <span>Кибербезопасность</span>
                            </div>
                            <div class="info-item">
                                <label>Выручка:</label>
                                <span class="revenue">₽12,300,000</span>
                            </div>
                        </div>
                        <div class="project-actions">
                            <button class="btn">История</button>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <!-- Project Modal -->
    <div id="project-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Новый проект</h2>
                <span class="close">&times;</span>
            </div>
            <form id="project-form">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Название проекта</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ИНН клиента</label>
                        <input type="text" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Услуга</label>
                        <select class="form-control" required>
                            <option value="">Выберите услугу</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Менеджер</label>
                        <select class="form-control" required>
                            <option value="">Выберите менеджера</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Описание проекта</label>
                    <textarea class="form-control" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/main.js"></script>
    <script src="js/forms.js"></script>
</body>
</html>
