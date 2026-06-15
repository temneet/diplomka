<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Робототехника | МБОУ СОШ с. Первомайский</title>
    <link rel="stylesheet" href="style.css">
    <style>
    
        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            margin: 2rem 0;
        }
        .gallery-item {
            flex: 0 1 280px;           
            cursor: pointer;
            border-radius: 1rem;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .gallery-item:hover {
            transform: scale(1.02);
        }
        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;          
            display: block;
        }
        .gallery-caption {
            padding: 0.75rem;
            text-align: center;
            font-size: 0.9rem;
            background: #f8f9fa;
            color: #333;
        }
    
        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            visibility: hidden;
            opacity: 0;
            transition: 0.25s;
            z-index: 1000;
        }
        .lightbox.active {
            visibility: visible;
            opacity: 1;
        }
        .lightbox-image {
            max-width: 90%;
            max-height: 90%;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 0.5rem;
            box-shadow: 0 0 30px rgba(0,0,0,0.3);
        }
        .lightbox-caption {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            background: rgba(0,0,0,0.6);
            padding: 0.5rem;
            font-size: 1rem;
        }
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 40px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: 0.2s;
        }
        .lightbox-close:hover {
            color: #ccc;
        }
        @media (max-width: 768px) {
            .gallery-item {
                flex-basis: calc(50% - 1rem);
                max-width: calc(50% - 1rem);
            }
            .gallery-item img {
                height: 160px;
            }
        }
        @media (max-width: 480px) {
            .gallery-item {
                flex-basis: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <input type="checkbox" id="burger-toggle" class="burger-checkbox">
            <label for="burger-toggle" class="burger">
                <span></span>
                <span></span>
                <span></span>
            </label>
            <div class="logo">
                <div class="logo-text">Робото<span>Клуб</span></div>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="#home" class="nav-link">Главная</a></li>
                    <li><a href="#about" class="nav-link">О кружке</a></li>
                    <li><a href="#gallery" class="nav-link">Фото</a></li>
                    <li><a href="#schedule" class="nav-link">Расписание</a></li>
                    <li><a href="#apply" class="nav-link">Записаться</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><span class="nav-user">👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></li>
                        <li><a href="logout.php" class="nav-link btn-logout">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="register.php" class="nav-link btn-outline">Регистрация</a></li>
                        <li><a href="login.php" class="nav-link btn-primary">Вход</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">Внеурочная деятельность <span class="gradient-text">Робототехника</span></h1>
                    <p class="hero-subtitle">Собирай, программируй, побеждай! Присоединяйся к самому технологичному кружку МБОУ СОШ с. Первомайский</p>
                    <div class="hero-buttons">
                        <a href="#apply" class="btn btn-primary btn-large">📝 Подать заявку</a>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="robot-animation"></div>
                </div>
            </div>
        </section>

        <section id="about" class="about">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Почему мы?</span>
                    <h2 class="section-title">Преимущества кружка робототехники</h2>
                    <p class="section-subtitle">Уникальная программа развития технологического мышления</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🧠</div>
                        <h3>Развитие логики</h3>
                        <p>Программирование и конструирование развивают аналитическое мышление и способность решать сложные задачи.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🤝</div>
                        <h3>Командная работа</h3>
                        <p>Учимся работать в команде, распределять роли и вместе достигать целей на соревнованиях.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🏆</div>
                        <h3>Соревнования</h3>
                        <p>Ежегодно участвуем в региональных и всероссийских соревнованиях по робототехнике.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">💡</div>
                        <h3>Инновации</h3>
                        <p>LEGO Mindstorms, Arduino, 3D-моделирование — всё это ждёт тебя на наших занятиях.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="gallery" class="gallery">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Фотогалерея</span>
                    <h2 class="section-title">Жизнь нашего кружка</h2>
                    <p class="section-subtitle">Моменты занятий, соревнований и достижений</p>
                </div>
                <div class="gallery-grid">
                    <div class="gallery-item" data-image="images/photo1.jpg">
                        <img src="images/photo1.jpg" alt="Сборка роботов">
                        <div class="gallery-caption">Сборка LEGO-роботов</div>
                    </div>
                    <div class="gallery-item" data-image="images/photo2.jpg">
                        <img src="images/photo2.jpg" alt="Программирование">
                        <div class="gallery-caption">Программирование Arduino</div>
                    </div>
                    <div class="gallery-item" data-image="images/photo3.jpg">
                        <img src="images/photo3.jpg" alt="Соревнования">
                        <div class="gallery-caption">Городские соревнования</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="schedule" class="schedule">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Расписание</span>
                    <h2 class="section-title">График занятий</h2>
                    <p class="section-subtitle">Выберите удобное время для посещения</p>
                </div>
                <div class="schedule-grid">
                    <div class="schedule-card">
                        <div class="day">Понедельник & Среда</div>
                        <div class="time">15:00 - 16:30</div>
                        <div class="level">Начинающие (7-10 лет)</div>
                    </div>
                    <div class="schedule-card">
                        <div class="day">Вторник & Четверг</div>
                        <div class="time">15:00 - 16:30</div>
                        <div class="level">Продвинутые (11-14 лет)</div>
                    </div>
                    <div class="schedule-card">
                        <div class="day">Пятница</div>
                        <div class="time">14:00 - 16:00</div>
                        <div class="level">Соревновательная группа</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="apply" class="apply">
            <div class="container">
                <div class="section-header">
                    <span class="section-tag">Запись</span>
                    <h2 class="section-title">Подать заявку на кружок</h2>
                    <p class="section-subtitle">Заполните форму и мы свяжемся с вами</p>
                </div>
                <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="alert success">Спасибо! Ваша заявка успешно отправлена. Мы свяжемся с вами в ближайшее время!</div>
                <?php elseif(isset($_GET['error'])): ?>
                    <div class="alert error">Ошибка при отправке заявки. Пожалуйста, попробуйте позже.</div>
                <?php endif; ?>
                <div class="apply-container">
                    <form action="submit_application.php" method="POST" class="apply-form">
                        <div class="form-group">
                            <label for="student_name">ФИО ученика <span class="required">*</span></label>
                            <input type="text" id="student_name" name="student_name" required placeholder="Иванов Иван Иванович">
                        </div>
                        <div class="form-group">
                            <label for="parent_phone">Телефон родителя <span class="required">*</span></label>
                            <input type="tel" id="parent_phone" name="parent_phone" required placeholder="+7 (999) 123-45-67">
                        </div>
                        <div class="form-group">
                            <label for="student_age">Возраст ученика <span class="required">*</span></label>
                            <input type="number" id="student_age" name="student_age" min="7" max="17" required placeholder="от 7 до 17 лет">
                        </div>
                        <div class="form-group">
                            <label for="experience">Опыт в робототехнике</label>
                            <select id="experience" name="experience">
                                <option value="no">Нет опыта</option>
                                <option value="beginner">Начальный уровень</option>
                                <option value="middle">Средний уровень</option>
                                <option value="advanced">Продвинутый уровень</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Дополнительная информация</label>
                            <textarea id="message" name="message" rows="4" placeholder="Расскажите о ваших увлечениях, достижениях или задайте вопрос..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">🚀 Отправить заявку</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <div class="footer-logo">
                        <span>🤖</span>
                        <span>Робототехника</span>
                    </div>
                    <p>МБОУ СОШ с. Первомайский<br>Внеурочная деятельность</p>
                </div>
                <div class="footer-contacts">
                    <h4>Контакты</h4>
                    <p>📞 +7 (XXX) XXX-XX-XX</p>
                    <p>✉ school@pervomaisky.ru</p>
                    <p>📍 с. Первомайский, ул. Школьная, 1</p>
                </div>
                <div class="footer-hours">
                    <h4>Часы работы</h4>
                    <p>Пн-Пт: 09:00 - 18:00</p>
                    <p>Сб: 09:00 - 14:00</p>
                    <p>Вс: выходной</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 МБОУ СОШ с. Первомайский. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox модальное окно для просмотра фото -->
    <div id="lightbox" class="lightbox">
        <span class="lightbox-close">&times;</span>
        <img class="lightbox-image" alt="Увеличенное фото">
        <div class="lightbox-caption"></div>
    </div>

    <script>
        const galleryItems = document.querySelectorAll('.gallery-item');
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = lightbox.querySelector('.lightbox-image');
        const lightboxCaption = lightbox.querySelector('.lightbox-caption');
        const closeBtn = lightbox.querySelector('.lightbox-close');

        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                const caption = item.querySelector('.gallery-caption').innerText;
                lightboxImg.src = img.src;
                lightboxCaption.innerText = caption;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        closeBtn.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightbox.classList.contains('active')) closeLightbox();
        });
    </script>
</body>
</html>