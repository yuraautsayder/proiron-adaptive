<?php /*
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Рассчитайте индекс массы тела онлайн. Узнайте, соответствует ли ваш вес норме с учётом роста, веса, пола и возраста.");
$APPLICATION->SetPageProperty("keywords", "индекс массы тела имт калькулятор имт расчет индекса массы тела норма имт имт онлайн индекс массы тела рассчитать");
$APPLICATION->SetTitle("Калькулятор индекса массы тела (ИМТ)");
*/?><?php/*
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Расчет индекса массы тела");
$APPLICATION->SetPageProperty("title", "Индекс массы тела — рассчитать ИМТ онлайн");
*/?>

<div class="bmi-page">
    <div class="container top_container">
        <div class="bmi-layout" id="bmi-results">
            <div class="bmi-left">
                <div class="bmi-hero">
                    <h1>Расчет Индекса массы тела (ИМТ)</h1>
                    <p>Узнайте свой индекс массы тела, чтобы определить, в норме ли ваш вес или требуется коррекция.</p>
                </div>

                <div class="bmi-form-card">
                    <form class="bmi-form" action="#" method="post">
                        <div class="bmi-form-grid">
                            <div class="bmi-field">
                                <span class="bmi-label">Вес</span>
                                <div class="bmi-input-pill">
                                    <input type="text" id="bmiWeight" placeholder="кг" inputmode="decimal">
                                </div>
                            </div>
                            <div class="bmi-field">
                                <span class="bmi-label bmi-label--height">Рост</span>
                                <div class="bmi-input-pill">
                                    <input type="text" id="bmiHeight" placeholder="см" inputmode="decimal">
                                </div>
                            </div>
                        </div>
                        <button class="bmi-btn" id="bmiCalcBtn" type="button">Рассчитать ИМТ</button>
                    </form>
                </div>
            </div>

            <div class="bmi-info-card">
                <h2>Что такое ИМТ?</h2>
                <ul class="bmi-info-list">
                    <li>Показатель соотношения веса и роста, рассчитываемый по стандартной формуле</li>
                    <li>Помогает определить, соответствует ли масса тела норме, недостатку или избытку</li>
                    <li>Используется как ориентир для первичной оценки состояния тела и здоровья</li>
                </ul>
            </div>
        </div>

        <section class="bmi-results">
            <div class="bmi-results-header">
                <h2 class="bmi-results-title">Ваши результаты</h2>
                <img class="bmi-brand-logo" src="https://proiron.ru/local/templates/pro-iron/img/logo.png" alt="PROIRON">
            </div>
            <div class="bmi-results-card">
                <div class="bmi-results-main">
                    <span class="bmi-results-label">ИМТ</span>
                    <div class="bmi-results-value">
                        <span id="bmiValue">-</span>
                        <span class="bmi-alert-icon" aria-hidden="true">
                            <img class="bmi-status-icon bmi-status-icon--hidden" src="" alt="">
                        </span>
                        <span class="bmi-status-text is-hidden" id="bmiStatus"></span>
                    </div>
                </div>

                <div class="bmi-results-table">
                    <div class="bmi-table-head">
                        <span>Индекс массы тела</span>
                        <span>Соответствие между массой человека и его ростом</span>
                    </div>
                    <div class="bmi-table-row bmi-row-blue">
                        <span>16 и менее</span>
                        <span>Выраженный дефицит массы тела</span>
                    </div>
                    <div class="bmi-table-row bmi-row-blue">
                        <span>16 - 18,5</span>
                        <span>Недостаточная (дефицит) масса тела</span>
                    </div>
                    <div class="bmi-table-row bmi-row-green">
                        <span>18,5 - 24,99</span>
                        <span>Норма</span>
                    </div>
                    <div class="bmi-table-row bmi-row-yellow">
                        <span>25 - 30</span>
                        <span>Избыточная масса тела (предожирение)</span>
                    </div>
                    <div class="bmi-table-row bmi-row-yellow">
                        <span>30 - 35</span>
                        <span>Ожирение первой степени</span>
                    </div>
                    <div class="bmi-table-row bmi-row-red">
                        <span>35 - 40</span>
                        <span>Ожирение второй степени</span>
                    </div>
                    <div class="bmi-table-row bmi-row-red">
                        <span>40 и более</span>
                        <span>Ожирение третьей степени (морбидное)</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="bmi-tools">
            <h3>Другие инструменты PROIRON</h3>
            <div class="bmi-tools-grid">
                <a class="bmi-tool-link" href="/fitness-tools/calorie-calculator/">
                    <span>Калькулятор калорий</span>
                    <span class="bmi-tool-arrow" aria-hidden="true">
                        <svg viewBox="0 0 48 48" width="48" height="48" fill="none">
                            <rect width="48" height="48" rx="22.9283" fill="#ED4B00"/>
                            <path d="M32.3997 18.9266C32.4793 18.4048 32.1208 17.9173 31.599 17.8378L23.0959 16.5416C22.5741 16.4621 22.0866 16.8206 22.0071 17.3424C21.9276 17.8642 22.2861 18.3517 22.8079 18.4312L30.3661 19.5833L29.214 27.1416C29.1345 27.6634 29.493 28.1509 30.0148 28.2304C30.5366 28.3099 31.0241 27.9514 31.1036 27.4296L32.3997 18.9266ZM16.6961 29.6371L17.2623 30.407L32.0212 19.5524L31.4549 18.7825L30.8887 18.0126L16.1299 28.8672L16.6961 29.6371Z" fill="#FFFFFF"/>
                        </svg>
                    </span>
                </a>
                <a class="bmi-tool-link" href="/fitness-tools/body-type-test/">
                    <span>Анализ пропорций тела</span>
                    <span class="bmi-tool-arrow" aria-hidden="true">
                        <svg viewBox="0 0 48 48" width="48" height="48" fill="none">
                            <rect width="48" height="48" rx="22.9283" fill="#ED4B00"/>
                            <path d="M32.3997 18.9266C32.4793 18.4048 32.1208 17.9173 31.599 17.8378L23.0959 16.5416C22.5741 16.4621 22.0866 16.8206 22.0071 17.3424C21.9276 17.8642 22.2861 18.3517 22.8079 18.4312L30.3661 19.5833L29.214 27.1416C29.1345 27.6634 29.493 28.1509 30.0148 28.2304C30.5366 28.3099 31.0241 27.9514 31.1036 27.4296L32.3997 18.9266ZM16.6961 29.6371L17.2623 30.407L32.0212 19.5524L31.4549 18.7825L30.8887 18.0126L16.1299 28.8672L16.6961 29.6371Z" fill="#FFFFFF"/>
                        </svg>
                    </span>
                </a>
            </div>
        </section>

        <section class="bmi-bottom">
            <div class="bmi-bottom-container">
                <h2 class="bmi-bottom-title">Онлайн-калькулятор индекса массы тела (ИМТ)</h2>
                <p class="bmi-bottom-text">
                    Индекс массы тела (ИМТ) — <span class="bmi-accent">это медицинский показатель</span>, который используется для оценки соответствия массы тела росту человека.<br>
                    Он позволяет определить, находится ли вес <span class="bmi-accent">в пределах физиологической нормы или имеются отклонения,</span> такие как дефицит массы тела, избыточный вес или ожирение. Расчет ИМТ широко применяется в клинической практике, диетологии и фитнесе <span class="bmi-accent">как базовый метод первичной оценки состояния организма.</span>
                    <br><br>
                    Онлайн-калькулятор ИМТ автоматически выполняет расчет по формуле, рекомендованной Всемирной организацией здравоохранения (ВОЗ).<br>
                    Для получения результата необходимо указать рост и вес, после чего система определит значение индекса массы тела и отобразит его интерпретацию.
                </p>
                <a class="bmi-bottom-button" href="#bmi-results">Расчитать  ИМТ</a>
            </div>
        </section>

        <section class="bmi-bottom-extra m-hidden">
            <div class="bmi-bottom-extra-container">
                <h2 class="bmi-bottom-extra-title">Как рассчитывается индекс массы тела</h2>
                <p class="bmi-bottom-extra-text"><span class="bmi-accent">Расчет ИМТ</span> выполняется по следующей формуле:</p>
                <div class="bmi-bottom-extra-box"></div>
                <span class="bmi-bottom-extra-formula">ИМТ=</span>
                <span class="bmi-bottom-extra-formula-text">вес (кг) / рост² (м²)</span>
                <p class="bmi-bottom-extra-note">
                    Полученное значение сравнивается с установленными медицинскими диапазонами, что позволяет <span class="bmi-accent">определить степень соответствия массы тела росту и выявить возможные риски для здоровья.</span>
                </p>
            </div>
        </section>

        <section class="bmi-bottom-large m-hidden">
            <div class="bmi-bottom-large-container">
                <h2 class="bmi-bottom-large-title">Для чего нужен расчет ИМТ</h2>
                <p class="bmi-bottom-large-text">Калькулятор индекса массы тела позволяет:</p>
                <img class="bmi-bottom-large-image" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic1.png" alt="BMI illustration">
                <h3 class="bmi-bottom-large-item-title">Определить норму веса для конкретного роста</h3>
                <img class="bmi-bottom-large-image bmi-bottom-large-image--second" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic2.png" alt="BMI illustration">
                <h3 class="bmi-bottom-large-item-title bmi-bottom-large-item-title--second">Оценить наличие дефицита или избытка массы тела</h3>
                <img class="bmi-bottom-large-image bmi-bottom-large-image--third" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic3.png" alt="BMI illustration">
                <h3 class="bmi-bottom-large-item-title bmi-bottom-large-item-title--third">Выявить риск развития заболеваний, связанных<br>с ожирением</h3>
                <img class="bmi-bottom-large-image bmi-bottom-large-image--fourth" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic4.png" alt="BMI illustration">
                <h3 class="bmi-bottom-large-item-title bmi-bottom-large-item-title--fourth">Контролировать динамику веса при похудении или наборе массы</h3>
                <img class="bmi-bottom-large-image bmi-bottom-large-image--fifth" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic5.png" alt="BMI illustration">
                <h3 class="bmi-bottom-large-item-title bmi-bottom-large-item-title--fifth">Оценить эффективность питания и тренировок</h3>
                <img class="bmi-bottom-large-image bmi-bottom-large-image--sixth" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic6.png" alt="BMI illustration">
                <h3 class="bmi-bottom-large-item-title bmi-bottom-large-item-title--sixth">Сформировать более осознанный подход к здоровому<br>образу жизни</h3>
                <div class="bmi-bottom-large-banner"></div>
                <img class="bmi-bottom-large-plus" src="https://proiron.ru/local/templates/pro-iron/img/bmi_plus.png" alt="">
                <a class="bmi-bottom-large-cta" href="#bmi-results">Расчитать  ИМТ</a>
                <h3 class="bmi-bottom-large-banner-text">ИМТ часто используется как отправная точка при составлении программ коррекции веса, планов тренировок и рекомендаций по питанию</h3>
            </div>
        </section>

        <section class="bmi-bottom-final m-hidden">
            <div class="bmi-bottom-final-container">
                <h2 class="bmi-bottom-final-title">Норма ИМТ для мужчин и женщин</h2>
                <p class="bmi-bottom-final-text">
                    Нормальные значения индекса массы тела для взрослых мужчин и женщин <span class="bmi-accent">не различаются,</span> так как расчет <span class="bmi-accent">основан на универсальной формуле.</span>
                </p>
                <div class="bmi-bottom-final-banner"></div>
                <img class="bmi-bottom-final-plus" src="https://proiron.ru/local/templates/pro-iron/img/bmi_plus.png" alt="">
                <h3 class="bmi-bottom-final-banner-text">Однако интерпретация результата должна учитывать физиологические особенности, уровень физической активности и состав тела</h3>
                <h3 class="bmi-bottom-final-subtitle">Согласно классификации ВОЗ, норма ИМТ для мужчин и женщин находится в диапазоне:</h3>
                <h3 class="bmi-bottom-final-range">18,5 – 24,9</h3>
                <div class="bmi-bottom-final-range-box"></div>
                <img class="bmi-bottom-final-ok" src="https://proiron.ru/local/templates/pro-iron/img/bmi_ok.png" alt="">
                <h4 class="bmi-bottom-final-range-label">Нормальный ИМТ</h4>
            </div>
        </section>

        <section class="bmi-bottom-last m-hidden">
            <div class="bmi-bottom-last-container">
                <h2 class="bmi-bottom-last-title">Таблица ИМТ и расшифровка значений</h2>
                <div class="bmi-bottom-last-box"></div>
                <div class="bmi-bottom-last-bar"></div>
                <span class="bmi-bottom-last-head">Индекс массы тела</span>
                <span class="bmi-bottom-last-head bmi-bottom-last-head--right">Соответствие между массой человека и его ростом</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--blue"></div>
                <span class="bmi-bottom-last-cell">16 и менее</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc">Выраженный дефицит массы тела</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--blue bmi-bottom-last-row--second"></div>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--second">16 — 18,5</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc bmi-bottom-last-cell--desc-second">Недостаточная (дефицит) масса тела</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--green bmi-bottom-last-row--third"></div>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc bmi-bottom-last-cell--desc-third">Норма</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--third">18,5 — 24,99</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--yellow bmi-bottom-last-row--fourth"></div>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc bmi-bottom-last-cell--desc-fourth">Избыточная масса тела (предожирение)</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--fourth">25 — 30</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--yellow bmi-bottom-last-row--fifth"></div>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc bmi-bottom-last-cell--desc-fifth">Ожирение первой степени</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--fifth">30 — 35</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--red bmi-bottom-last-row--sixth"></div>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc bmi-bottom-last-cell--desc-sixth">Ожирение второй степени</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--sixth">35 — 40</span>
                <div class="bmi-bottom-last-row bmi-bottom-last-row--red bmi-bottom-last-row--seventh"></div>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--desc bmi-bottom-last-cell--desc-seventh">Ожирение третьей степени (морбидное)</span>
                <span class="bmi-bottom-last-cell bmi-bottom-last-cell--seventh">40 и более</span>
            </div>
        </section>

        <section class="bmi-bottom-extra-large m-hidden">
            <div class="bmi-bottom-extra-large-container">
                <h2 class="bmi-bottom-extra-large-title">Особенности ИМТ у мужчин</h2>
                <p class="bmi-bottom-extra-large-text"><span class="bmi-accent">У мужчин,</span> как правило, <span class="bmi-accent">выше процент мышечной массы,</span> поэтому индекс массы тела может находиться на верхней границе нормы или слегка превышать её без признаков ожирения.</p>
                <h3 class="bmi-bottom-extra-large-subtitle">В таких случаях рекомендуется дополнительно учитывать:</h3>
                <div class="bmi-bottom-extra-large-card"></div>
                <div class="bmi-bottom-extra-large-card bmi-bottom-extra-large-card--second"></div>
                <div class="bmi-bottom-extra-large-card bmi-bottom-extra-large-card--third"></div>
                <img class="bmi-bottom-extra-large-icon" src="https://proiron.ru/local/templates/pro-iron/img/double_ok_bmi.png" alt="">
                <img class="bmi-bottom-extra-large-icon bmi-bottom-extra-large-icon--second" src="https://proiron.ru/local/templates/pro-iron/img/double_ok_bmi.png" alt="">
                <img class="bmi-bottom-extra-large-icon bmi-bottom-extra-large-icon--third" src="https://proiron.ru/local/templates/pro-iron/img/double_ok_bmi.png" alt="">
                <h3 class="bmi-bottom-extra-large-item-title">Объем талии</h3>
                <h3 class="bmi-bottom-extra-large-item-title bmi-bottom-extra-large-item-title--second">Уровень физической активности</h3>
                <h3 class="bmi-bottom-extra-large-item-title bmi-bottom-extra-large-item-title--third">Процент жировой массы</h3>
                <h2 class="bmi-bottom-extra-large-title bmi-bottom-extra-large-title--second">Особенности ИМТ у женщин</h2>
                <p class="bmi-bottom-extra-large-text bmi-bottom-extra-large-text--second"><span class="bmi-accent">У женщин физиологически выше процент жировой ткани,</span> что также влияет на интерпретацию ИМТ. Небольшие колебания индекса в пределах нормы <span class="bmi-accent">считаются допустимыми</span> и не всегда свидетельствуют о проблемах со здоровьем.</p>
                <div class="bmi-bottom-extra-large-banner"></div>
                <span class="bmi-bottom-extra-large-mark">!</span>
                <h3 class="bmi-bottom-extra-large-banner-text">Для более точной оценки рекомендуется учитывать возраст, гормональный фон и образ жизни</h3>
            </div>
        </section>

        <section class="bmi-bottom-short m-hidden">
            <div class="bmi-bottom-short-container">
                <h2 class="bmi-bottom-short-title">Насколько точен индекс массы тела?</h2>
                <p class="bmi-bottom-short-text">
                    Индекс массы тела является <span class="bmi-accent">ориентировочным показателем</span> и не отражает состав тела (соотношение мышц, жира и воды). Он <span class="bmi-accent">не учитывает индивидуальные особенности организма</span>, поэтому не может использоваться как единственный критерий оценки здоровья.
                    <br><br>
                    Тем не менее ИМТ остается одним из <span class="bmi-accent">самых доступных и информативных способов первичной диагностики</span> состояния массы тела.
                </p>
            </div>
        </section>

        <section class="bmi-bottom-tall m-hidden">
            <div class="bmi-bottom-tall-container">
                <h2 class="bmi-bottom-tall-title">Кому особенно полезен калькулятор ИМТ</h2>
                <h3 class="bmi-bottom-tall-subtitle">Расчет индекса массы тела будет полезен:</h3>
                <img class="bmi-bottom-tall-image" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic_bottom_1.png" alt="">
                <img class="bmi-bottom-tall-image bmi-bottom-tall-image--second" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic_bottom_2.png" alt="">
                <img class="bmi-bottom-tall-image bmi-bottom-tall-image--third" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic_bottom_3.png" alt="">
                <img class="bmi-bottom-tall-image bmi-bottom-tall-image--fourth" src="https://proiron.ru/local/templates/pro-iron/img/bmi_pic_bottom_4.png" alt="">

    <div class="bmi-bottom-tall-overlay"></div>
    <h3 class="bmi-bottom-tall-item-title bmi-bottom-tall-item-title--first">
      Спортсменам<br>и любителям фитнеса
    </h3>

    <div class="bmi-bottom-tall-overlay bmi-bottom-tall-overlay--third"></div>
    <h3 class="bmi-bottom-tall-item-title bmi-bottom-tall-item-title--second">
      Всем, кто стремится поддерживать здоровье и физическую форму
    </h3>

    <div class="bmi-bottom-tall-overlay bmi-bottom-tall-overlay--second"></div>
    <h3 class="bmi-bottom-tall-item-title bmi-bottom-tall-item-title--third">
      Людям, которые хотят похудеть и рассчитать дефицит калорий
    </h3>

    <div class="bmi-bottom-tall-overlay bmi-bottom-tall-overlay--fourth"></div>
    <h3 class="bmi-bottom-tall-item-title bmi-bottom-tall-item-title--fourth">
      Мужчинам и женщинам, контролирующим вес
    </h3>
                <p class="bmi-bottom-tall-note">Регулярное использование калькулятора ИМТ <span class="bmi-accent">помогает отслеживать изменения</span> веса и своевременно корректировать питание <br>и уровень физической активности.</p>
            </div>
        </section>

        <section class="calorie-faq">
            <div class="container">
                <div class="faq-head">
                    <h2 class="faq-title">Часто задаваемые вопросы</h2>
                </div>
                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-item-button" type="button" aria-expanded="false">
                            <span class="faq-item-title">Что такое индекс массы тела (ИМТ)?</span>
                            <span class="faq-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" width="20" height="20" fill="none">
                                    <path d="M2 2L18 18M18 18V6M18 18H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        <div class="faq-item-content" hidden>
                            <p>Индекс массы тела (ИМТ) — это показатель, который используется для оценки соответствия веса человека его росту. ИМТ помогает определить, есть ли дефицит массы тела, нормальный вес, избыточный вес или ожирение.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-item-button" type="button" aria-expanded="false">
                            <span class="faq-item-title">Как рассчитать индекс массы тела онлайн?</span>
                            <span class="faq-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" width="20" height="20" fill="none">
                                    <path d="M2 2L18 18M18 18V6M18 18H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        <div class="faq-item-content" hidden>
                            <p>Рассчитать ИМТ онлайн можно с помощью калькулятора ИМТ, введя рост в сантиметрах и вес в килограммах. Формула расчета ИМТ:
ИМТ = вес (кг) / рост² (м).
Онлайн-калькулятор автоматически выполнит расчет и покажет результат.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-item-button" type="button" aria-expanded="false">
                            <span class="faq-item-title">Какая норма ИМТ для мужчин и женщин?</span>
                            <span class="faq-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" width="20" height="20" fill="none">
                                    <path d="M2 2L18 18M18 18V6M18 18H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        <div class="faq-item-content" hidden>
                            <p>Норма ИМТ одинакова для мужчин и женщин и составляет:

18,5–24,9 — нормальный вес

25–29,9 — избыточный вес

30 и выше — ожирение
Однако интерпретация может отличаться в зависимости от возраста и уровня физической активности.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-item-button" type="button" aria-expanded="false">
                            <span class="faq-item-title">Что означает низкий ИМТ?</span>
                            <span class="faq-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" width="20" height="20" fill="none">
                                    <path d="M2 2L18 18M18 18V6M18 18H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        <div class="faq-item-content" hidden>
                            <p>ИМТ ниже 18,5 говорит о дефиците массы тела. Низкий ИМТ может быть связан с нехваткой питательных веществ, гормональными нарушениями или заболеваниями и требует консультации врача.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-item-button" type="button" aria-expanded="false">
                            <span class="faq-item-title">Как часто нужно рассчитывать ИМТ?</span>
                            <span class="faq-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" width="20" height="20" fill="none">
                                    <path d="M2 2L18 18M18 18V6M18 18H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        <div class="faq-item-content" hidden>
                            <p>Рекомендуется рассчитывать ИМТ раз в 1–3 месяца, особенно при снижении или наборе веса. Частый расчет помогает отслеживать динамику изменений массы тела.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-item-button" type="button" aria-expanded="false">
                            <span class="faq-item-title">Подходит ли ИМТ для спортсменов?</span>
                            <span class="faq-arrow" aria-hidden="true">
                                <svg viewBox="0 0 20 20" width="20" height="20" fill="none">
                                    <path d="M2 2L18 18M18 18V6M18 18H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </button>
                        <div class="faq-item-content" hidden>
                            <p>ИМТ не всегда корректен для спортсменов, так как не учитывает соотношение мышечной и жировой массы. У людей с развитой мускулатурой ИМТ может показывать «избыточный вес», хотя процент жира в норме.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
  const ranges = [
    { max: 16, label: "Выраженный дефицит массы тела" },
    { max: 18.5, label: "Недостаточная (дефицит) масса тела" },
    { max: 24.99, label: "Норма" },
    { max: 30, label: "Избыточная масса тела (предожирение)" },
    { max: 35, label: "Ожирение первой степени" },
    { max: 40, label: "Ожирение второй степени" },
    { max: Infinity, label: "Ожирение третьей степени (морбидное)" }
  ];

  const getCategory = (bmi) => {
    const match = ranges.find((range) => bmi <= range.max);
    return match ? match.label : "-";
  };

  const toNumber = (value) => {
    if (value === null || value === undefined) return NaN;
    const normalized = String(value).replace(",", ".").replace(/[^\d.]+/g, "").trim();
    if (!normalized) return NaN;
    return Number(normalized);
  };

  const setFieldError = (inputId, hasError) => {
    const input = document.getElementById(inputId);
    if (!input) return;
    const wrapper = input.closest(".bmi-input-pill");
    if (!wrapper) return;
    wrapper.classList.toggle("bmi-input-pill--error", hasError);
  };

  const renderResult = (bmi) => {
    const value = document.getElementById("bmiValue");
    const status = document.getElementById("bmiStatus");
    const icons = document.querySelectorAll(".bmi-status-icon");
    if (!value || !status) return;

    if (!Number.isFinite(bmi)) {
      value.textContent = "-";
      status.textContent = "";
      status.classList.add("is-hidden");
      icons.forEach((icon) => {
        icon.src = "";
        icon.classList.add("bmi-status-icon--hidden");
      });
      return;
    }

    value.textContent = bmi.toFixed(1).replace(".", ",");
    status.textContent = `*${getCategory(bmi)}`;
    status.classList.remove("is-hidden");

    let iconName = "attention";
    if (bmi < 18.5) {
      iconName = "not_enough";
    } else if (bmi < 25) {
      iconName = "good";
    } else if (bmi < 35) {
      iconName = "attention";
    } else {
      iconName = "danger";
    }

    icons.forEach((icon) => {
      icon.src = `https://proiron.ru/local/templates/pro-iron/img/${iconName}.svg`;
      icon.classList.remove("bmi-status-icon--hidden");
    });
  };

  const handleCalc = () => {
    const weight = toNumber(document.getElementById("bmiWeight")?.value);
    const height = toNumber(document.getElementById("bmiHeight")?.value);

    setFieldError("bmiWeight", !Number.isFinite(weight));
    setFieldError("bmiHeight", !Number.isFinite(height));

    if (!Number.isFinite(weight) || !Number.isFinite(height) || height <= 0) {
      renderResult(NaN);
      return;
    }

    const heightMeters = height / 100;
    const bmi = weight / (heightMeters * heightMeters);
    renderResult(bmi);
  };

  const button = document.getElementById("bmiCalcBtn");
  if (button) {
    button.addEventListener("click", handleCalc);
  }

  ["bmiWeight", "bmiHeight"].forEach((id) => {
    const input = document.getElementById(id);
    if (!input) return;
    const update = () => {
      const value = toNumber(input.value);
      setFieldError(id, !Number.isFinite(value));
    };
    input.addEventListener("input", update);
    input.addEventListener("blur", update);
  });

  const faqItems = Array.from(document.querySelectorAll(".faq-item"));
  if (faqItems.length) {
    const setOpen = (item, open) => {
      item.classList.toggle("is-open", open);
      const button = item.querySelector(".faq-item-button");
      if (button) {
        button.setAttribute("aria-expanded", open ? "true" : "false");
      }
      const content = item.querySelector(".faq-item-content");
      if (content) {
        content.hidden = !open;
      }
    };

    faqItems.forEach((item) => {
      setOpen(item, item.classList.contains("is-open"));
    });

    faqItems.forEach((item) => {
      const button = item.querySelector(".faq-item-button");
      if (!button) return;
      button.addEventListener("click", () => {
        const isOpen = item.classList.contains("is-open");
        faqItems.forEach((other) => {
          if (other !== item) setOpen(other, false);
        });
        setOpen(item, !isOpen);
      });
    });
  }
})();
</script>

<?php // require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
<?php // require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
