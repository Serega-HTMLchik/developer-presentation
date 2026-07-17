<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Сергей — IT-решения для вашего бизнеса</title>
    <meta name="description"
        content="Команда разработчиков и дизайнеров. Создаём веб-приложения, телеграм-ботов, парсеры, мобильные приложения, уникальный дизайн и брендинг." />
    <meta property="og:title" content="Сергей — IT-решения для вашего бизнеса" />
    <meta property="og:description"
        content="Команда разработчиков и дизайнеров. Создаём веб-приложения, телеграм-ботов, парсеры, мобильные приложения, уникальный дизайн и брендинг." />
    <meta property="og:type" content="website" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Space+Grotesk:wght@300..700&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FDF8F3',
                        ink: '#0B1B3B',
                        slate: '#3A4A6B',
                        mint: '#3ED6B4',
                        'mint-dark': '#2CB897',
                        sand: '#F3E9DD',
                    },
                    fontFamily: {
                        display: ['"Space Grotesk"', 'sans-serif'],
                        body: ['"DM Sans"', 'sans-serif'],
                    },
                    boxShadow: {
                        soft: '0 10px 40px -10px rgba(11, 27, 59, 0.08)',
                        glow: '0 0 0 4px rgba(62, 214, 180, 0.15)',
                    },
                },
            },
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-cream text-ink font-body antialiased">

    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-cream/80 backdrop-blur-md border-b border-ink/5">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#" class="font-display font-bold text-xl tracking-tight">Сергей<span
                    class="text-mint">.</span></a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate">
                <a href="#services" class="hover:text-ink transition-colors">Услуги</a>
                <a href="#skills" class="hover:text-ink transition-colors">Навыки</a>
                <a href="#stats" class="hover:text-ink transition-colors">Статистика</a>
                <a href="#contacts" class="hover:text-ink transition-colors">Контакты</a>
            </nav>
            <a href="#contacts"
                class="hidden md:inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-ink text-cream text-sm font-semibold hover:bg-ink/90 transition-colors">
                Обсудить проект
            </a>
            <button id="menu-btn" class="md:hidden p-2 text-ink" aria-label="Открыть меню">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-cream border-t border-ink/5 px-6 py-4 space-y-3">
            <a href="#services" class="block text-slate hover:text-ink">Услуги</a>
            <a href="#skills" class="block text-slate hover:text-ink">Навыки</a>
            <a href="#stats" class="block text-slate hover:text-ink">Статистика</a>
            <a href="#contacts" class="block text-slate hover:text-ink">Контакты</a>
        </div>
    </header>

    <!-- Hero -->
    <section class="pt-32 pb-20 md:pt-44 md:pb-32 px-6">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="reveal">
                <p class="text-mint font-semibold tracking-wide uppercase text-xs mb-4">Разработчик · Дизайнер · Команда
                </p>
                <h1 class="font-display font-bold text-4xl md:text-5xl lg:text-6xl leading-[1.1] mb-6">
                    IT-решения для вашего бизнеса
                </h1>
                <p class="text-slate text-lg md:text-xl leading-relaxed mb-8 max-w-xl">
                    Мы команда с высококвалифицированными разработчиками и дизайнерами, специализирующаяся на создании
                    инновационных решений для бизнеса. Реализуем проекты любой сложности и масштаба, соблюдая сроки и
                    высокие стандарты качества.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#contacts"
                        class="inline-flex items-center justify-center px-7 py-3.5 rounded-full bg-mint text-ink font-bold hover:bg-mint-dark transition-colors shadow-glow">
                        Начать проект
                    </a>
                    <a href="#services"
                        class="inline-flex items-center justify-center px-7 py-3.5 rounded-full border-2 border-ink/10 text-ink font-semibold hover:border-ink/30 transition-colors">
                        Услуги
                    </a>
                </div>
            </div>
            <div class="reveal delay-100 relative">
                <div class="absolute inset-0 bg-mint/20 rounded-3xl blur-3xl"></div>
                <div class="relative bg-white rounded-3xl p-8 shadow-soft border border-ink/5">
                    <div class="flex items-center gap-4 mb-6">
                        <div
                            class="w-16 h-16 rounded-2xl bg-ink text-cream flex items-center justify-center font-display font-bold text-2xl">
                            С
                        </div>
                        <div>
                            <p class="font-display font-bold text-xl">Сергей</p>
                            <p class="text-slate text-sm">Full-stack разработчик</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-2 h-2 rounded-full bg-mint"></span>
                            <span class="text-slate">5.0 рейтинг продавца</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-2 h-2 rounded-full bg-mint"></span>
                            <span class="text-slate">580+ выполненных заказов</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-2 h-2 rounded-full bg-mint"></span>
                            <span class="text-slate">100% успешно сданных проектов</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-20 md:py-28 px-6 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-16 reveal">
                <p class="text-mint font-semibold tracking-wide uppercase text-xs mb-3">Разработка</p>
                <h2 class="font-display font-bold text-3xl md:text-4xl mb-4">Что мы делаем</h2>
                <p class="text-slate text-lg">Полный цикл разработки — от идеи и дизайна до запуска и поддержки.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Service cards -->
                <div
                    class="reveal group p-6 rounded-2xl bg-cream border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                    <div
                        class="w-12 h-12 rounded-xl bg-mint/10 text-mint flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Web-приложения</h3>
                    <p class="text-slate text-sm leading-relaxed">Современные сайты и веб-сервисы на React, Laravel и
                        других стеках.</p>
                </div>

                <div
                    class="reveal group p-6 rounded-2xl bg-cream border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                    <div
                        class="w-12 h-12 rounded-xl bg-mint/10 text-mint flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Телеграм-боты</h3>
                    <p class="text-slate text-sm leading-relaxed">Автоматизация бизнес-процессов, уведомления, оплата и
                        интеграции.</p>
                </div>

                <div
                    class="reveal group p-6 rounded-2xl bg-cream border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                    <div
                        class="w-12 h-12 rounded-xl bg-mint/10 text-mint flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="16 18 22 12 16 6"></polyline>
                            <polyline points="8 6 2 12 8 18"></polyline>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Парсеры / боты для сайтов</h3>
                    <p class="text-slate text-sm leading-relaxed">Сбор данных, мониторинг цен, автоматизация действий
                        на сторонних ресурсах.</p>
                </div>

                <div
                    class="reveal group p-6 rounded-2xl bg-cream border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                    <div
                        class="w-12 h-12 rounded-xl bg-mint/10 text-mint flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                            <line x1="12" y1="18" x2="12.01" y2="18"></line>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Мобильные приложения</h3>
                    <p class="text-slate text-sm leading-relaxed">Кроссплатформенная разработка на React Native под iOS
                        и Android.</p>
                </div>

                <div
                    class="reveal group p-6 rounded-2xl bg-cream border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                    <div
                        class="w-12 h-12 rounded-xl bg-mint/10 text-mint flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 19l7-7 3 3-7 7-3-3z"></path>
                            <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path>
                            <path d="M2 2l7.586 7.586"></path>
                            <circle cx="11" cy="11" r="2"></circle>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Уникальный дизайн</h3>
                    <p class="text-slate text-sm leading-relaxed">Продуманный UI/UX, прототипы и макеты в Figma для
                        любых задач.</p>
                </div>

                <div
                    class="reveal group p-6 rounded-2xl bg-cream border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                    <div
                        class="w-12 h-12 rounded-xl bg-mint/10 text-mint flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path
                                d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-lg mb-2">Брендинг и айдентика</h3>
                    <p class="text-slate text-sm leading-relaxed">Логотипы, фирменные стили, гайдлайны и материалы для
                        бизнеса.</p>
                </div>

                <div
                    class="reveal sm:col-span-2 lg:col-span-3 group p-6 rounded-2xl bg-ink text-cream border border-ink/5 hover:shadow-soft transition-all">
                    <div class="flex flex-col md:flex-row md:items-center gap-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-mint/20 text-mint flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-lg mb-1">Составление ТЗ</h3>
                            <p class="text-cream/70 text-sm leading-relaxed">Помогаем формализовать требования, чтобы
                                проект получился точно таким, каким вы его задумали.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills -->
    <section id="skills" class="py-20 md:py-28 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-16 reveal">
                <p class="text-mint font-semibold tracking-wide uppercase text-xs mb-3">Стек</p>
                <h2 class="font-display font-bold text-3xl md:text-4xl mb-4">Навыки</h2>
                <p class="text-slate text-lg">Инструменты и технологии, которые мы используем в работе.</p>
            </div>
            <div class="flex flex-wrap justify-center gap-3 reveal">
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">Laravel</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">HTML
                    / CSS / JS</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">Figma</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">GitHub</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">MySQL</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">React</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">GraphQL</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">React
                    Native</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">REST
                    API</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">Web
                    Design</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">PHP</span>
                <span
                    class="px-5 py-2.5 rounded-full bg-white border border-ink/5 text-ink font-medium text-sm shadow-sm hover:border-mint/40 hover:text-mint-dark transition-colors cursor-default">Adobe
                    Illustrator</span>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section id="stats" class="py-20 md:py-28 px-6 bg-ink text-cream">
        <div class="max-w-6xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-16 reveal">
                <p class="text-mint font-semibold tracking-wide uppercase text-xs mb-3">Результаты</p>
                <h2 class="font-display font-bold text-3xl md:text-4xl mb-4">Статистика</h2>
                <p class="text-cream/70 text-lg">Цифры, которые говорят о надёжности и качестве работы.</p>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-6">
                <div class="reveal text-center p-6 rounded-2xl bg-cream/5 border border-cream/10">
                    <p class="font-display font-bold text-4xl md:text-5xl text-mint mb-2">5.0</p>
                    <p class="text-cream/80 text-sm">Рейтинг продавца</p>
                </div>
                <div class="reveal text-center p-6 rounded-2xl bg-cream/5 border border-cream/10">
                    <p class="font-display font-bold text-4xl md:text-5xl text-mint mb-2">580</p>
                    <p class="text-cream/80 text-sm">Заказов выполнено</p>
                </div>
                <div class="reveal text-center p-6 rounded-2xl bg-cream/5 border border-cream/10">
                    <p class="font-display font-bold text-4xl md:text-5xl text-mint mb-2">223</p>
                    <p class="text-cream/80 text-sm">Отзыва получено</p>
                </div>
                <div class="reveal text-center p-6 rounded-2xl bg-cream/5 border border-cream/10">
                    <p class="font-display font-bold text-4xl md:text-5xl text-mint mb-2">100%</p>
                    <p class="text-cream/80 text-sm">Успешно сдано</p>
                </div>
                <div
                    class="reveal text-center p-6 rounded-2xl bg-cream/5 border border-cream/10 col-span-2 lg:col-span-1">
                    <p class="font-display font-bold text-4xl md:text-5xl text-mint mb-2">98%</p>
                    <p class="text-cream/80 text-sm">Сдано вовремя</p>
                </div>
                <div
                    class="reveal text-center p-6 rounded-2xl bg-cream/5 border border-cream/10 col-span-2 lg:col-span-5">
                    <p class="font-display font-bold text-4xl md:text-5xl text-mint mb-2">61%</p>
                    <p class="text-cream/80 text-sm">Повторных заказов</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contacts" class="py-20 md:py-28 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-start">
                <div class="reveal">
                    <p class="text-mint font-semibold tracking-wide uppercase text-xs mb-3">Контакты</p>
                    <h2 class="font-display font-bold text-3xl md:text-4xl mb-4">Свяжитесь со мной</h2>
                    <p class="text-slate text-lg mb-8">Расскажите о задаче — я предложу решение, сроки и стоимость.
                        Обычно отвечаю в течение нескольких часов.</p>
                    <div class="space-y-4">
                        <a href="mailto:serggg.petrosov@yandex.ru"
                            class="flex items-center gap-4 p-4 rounded-2xl bg-white border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                            <div class="w-10 h-10 rounded-full bg-mint/10 text-mint flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate uppercase tracking-wide">Email</p>
                                <p>serggg.petrosov@yandex.ru</p>

                            </div>
                        </a>
                        <a href="https://t.me/SN_ickers" target="_blank" rel="noopener noreferrer"
                            class="flex items-center gap-4 p-4 rounded-2xl bg-white border border-ink/5 hover:border-mint/30 hover:shadow-soft transition-all">
                            <div class="w-10 h-10 rounded-full bg-mint/10 text-mint flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate uppercase tracking-wide">Telegram</p>
                                <p class="font-medium text-ink">@SN_ickers</p>
                            </div>
                        </a>
                    </div>
                </div>

                <form id="contact-form" class="reveal bg-white rounded-3xl p-8 shadow-soft border border-ink/5">
                    <div class="space-y-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-ink mb-1.5">Имя</label>
                            <input type="text" id="name" name="name" required
                                placeholder="Как к вам обращаться"
                                class="w-full px-4 py-3 rounded-xl bg-cream border border-ink/10 text-ink placeholder:text-slate/60 focus:outline-none focus:border-mint focus:ring-2 focus:ring-mint/20 transition-all" />
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-ink mb-1.5">Телефон</label>
                            <input type="tel" id="phone" name="phone" required
                                placeholder="+7 (777) 777 77 77"
                                class="w-full px-4 py-3 rounded-xl bg-cream border border-ink/10 text-ink placeholder:text-slate/60 focus:outline-none focus:border-mint focus:ring-2 focus:ring-mint/20 transition-all" />
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-ink mb-1.5">Email</label>
                            <input type="email" id="email" name="email" required
                                placeholder="Для связи с вами"
                                class="w-full px-4 py-3 rounded-xl bg-cream border border-ink/10 text-ink placeholder:text-slate/60 focus:outline-none focus:border-mint focus:ring-2 focus:ring-mint/20 transition-all" />
                        </div>
                        <div>
                            <label for="comment" class="block text-sm font-medium text-ink mb-1.5">О проекте</label>
                            <textarea id="comment" name="comment" rows="4" required placeholder="Кратко опишите задачу"
                                class="w-full px-4 py-3 rounded-xl bg-cream border border-ink/10 text-ink placeholder:text-slate/60 focus:outline-none focus:border-mint focus:ring-2 focus:ring-mint/20 transition-all resize-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-7 py-3.5 rounded-xl bg-ink text-cream font-bold hover:bg-ink/90 transition-colors">
                            Отправить сообщение
                        </button>
                        <p id="contact-form-status" class="hidden text-sm leading-6"></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-10 px-6 border-t border-ink/5">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <a href="#" class="font-display font-bold text-xl tracking-tight">Сергей<span
                    class="text-mint">.</span></a>
            <p class="text-slate text-sm">© 2026 Сергей. Все права защищены.</p>
            <div class="flex items-center gap-6 text-sm text-slate">
                <a href="#services" class="hover:text-ink transition-colors">Услуги</a>
                <a href="#skills" class="hover:text-ink transition-colors">Навыки</a>
                <a href="#contacts" class="hover:text-ink transition-colors">Контакты</a>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });

        // Scroll reveal animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        const contactForm = document.getElementById('contact-form');
        const contactFormStatus = document.getElementById('contact-form-status');

        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitButton = contactForm.querySelector('button[type="submit"]');
            const payload = Object.fromEntries(new FormData(contactForm).entries());

            submitButton.disabled = true;
            submitButton.textContent = 'Отправка...';
            contactFormStatus.className = 'text-sm leading-6 text-slate';
            contactFormStatus.textContent = 'Отправляем сообщение';

            try {
                const response = await fetch('/api/contact', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();

                if (!response.ok) {
                    const validationErrors = result.errors ? Object.values(result.errors).flat().join(' ') : null;
                    throw new Error(validationErrors || result.message || 'Не удалось отправить сообщение.');
                }

                contactForm.reset();
                contactFormStatus.className = 'text-sm leading-6 text-mint';
                contactFormStatus.textContent = result.data?.auto_reply || result.message;
            } catch (error) {
                contactFormStatus.className = 'text-sm leading-6 text-red-600';
                contactFormStatus.textContent = error.message;
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = 'Отправить сообщение';
            }
        });
    </script>
</body>

</html>
