<?php
session_start();
require __DIR__ . '/config/db.php';
$mapConfig = require __DIR__ . '/config/maps.php';

function getSpbMapPresentationData(): array
{
    return [
        'Невский проспект' => [
            'place_type' => 'главная городская улица',
            'area' => 'Центральный район',
            'nearby' => 'Казанский собор, Дом книги и каналы центра',
        ],
        'Дворцовая площадь' => [
            'place_type' => 'историческая площадь',
            'area' => 'Адмиралтейский район',
            'nearby' => 'Зимний дворец, арка Главного штаба и Эрмитаж',
        ],
        'Исаакиевский собор' => [
            'place_type' => 'собор и панорамная точка',
            'area' => 'Адмиралтейский район',
            'nearby' => 'Исаакиевская площадь, гостиница Астория и набережные',
        ],
        'Казанский собор' => [
            'place_type' => 'собор на Невском',
            'area' => 'Центральный район',
            'nearby' => 'Канал Грибоедова, Дом книги и Невский проспект',
        ],
        'Петропавловская крепость' => [
            'place_type' => 'крепость и исторический комплекс',
            'area' => 'Петроградский район',
            'nearby' => 'Заячий остров, пляж и панорама Невы',
        ],
        'Стрелка Васильевского острова' => [
            'place_type' => 'видовая площадка',
            'area' => 'Василеостровский район',
            'nearby' => 'Ростральные колонны, Биржевая площадь и Нева',
        ],
        'Новая Голландия' => [
            'place_type' => 'современное общественное пространство',
            'area' => 'Адмиралтейский район',
            'nearby' => 'Адмиралтейский канал, кирпичные арки и зелёные дворы',
        ],
        'Летний сад' => [
            'place_type' => 'сад и прогулочная зона',
            'area' => 'Центральный район',
            'nearby' => 'Фонтанка, Летний дворец Петра I и Марсово поле',
        ],
    ];
}

$pageTitle = 'Карта Санкт-Петербурга';
$bodyClass = 'page-map';
$dgisApiKey = trim((string) ($mapConfig['dgis_api_key'] ?? ''));
$extraHead = '';
$extraScripts = $dgisApiKey !== ''
    ? '<script src="https://maps.api.2gis.ru/2.0/loader.js?pkg=full&amp;key=' . htmlspecialchars($dgisApiKey, ENT_QUOTES) . '"></script>' . PHP_EOL . '<script src="assets/map.js"></script>'
    : '<script src="assets/map.js"></script>';

$points = [];
$mapError = null;
$presentationData = getSpbMapPresentationData();

try {
    $points = $pdo
        ->query('SELECT `point_id`, `title`, `street`, `address_line`, `latitude`, `longitude`, `description`, `sort_order` FROM `spb_map_points` ORDER BY `sort_order` ASC, `point_id` ASC')
        ->fetchAll();

    foreach ($points as &$point) {
        $extra = $presentationData[$point['title']] ?? [
            'place_type' => 'городская точка',
            'area' => 'Санкт-Петербург',
            'nearby' => 'исторический центр города',
        ];

        $point['place_type'] = $extra['place_type'];
        $point['area'] = $extra['area'];
        $point['nearby'] = $extra['nearby'];
    }
    unset($point);
} catch (PDOException $exception) {
    $mapError = 'Не удалось загрузить точки карты из базы данных. Проверь подключение к MySQL и импорт таблицы.';
}

$spotlightPoint = $points[0] ?? null;
$pointCount = count($points);

require __DIR__ . '/includes/header.php';
?>
<main class="map-page">
    <section class="map-hero">
        <p class="map-kicker">интерактивная карта</p>
        <h1 class="map-heading">Карта Санкт-Петербурга</h1>
        <p class="map-intro">Здесь собраны основные городские точки, с которых удобно знакомиться с Петербургом. Нажми на метку или карточку справа, и страница покажет не сухие координаты, а само место, его район и что находится рядом.</p>
    </section>

    <?php if ($mapError !== null): ?>
        <section class="map-error-card">
            <h2>Карта пока недоступна</h2>
            <p><?= htmlspecialchars($mapError) ?></p>
        </section>
    <?php else: ?>
        <section class="map-highlights">
            <article class="map-mini-card">
                <div class="map-mini-value"><?= (int) $pointCount ?></div>
                <div class="map-mini-label">основных точек на карте</div>
            </article>
            <article class="map-mini-card">
                <div class="map-mini-value">центр</div>
                <div class="map-mini-label">главный акцент страницы на исторический Петербург</div>
            </article>
            <article class="map-mini-card">
                <div class="map-mini-value">маршрут</div>
                <div class="map-mini-label">карту можно использовать как основу для прогулки по городу</div>
            </article>
        </section>

        <section class="map-shell" data-map-root>
            <div class="map-main-column">
                <div class="map-stage">
                    <div class="map-canvas-wrap" data-map-canvas-wrap>
                    <div class="map-underlay" aria-hidden="true">
                        <div class="map-underlay-card">
                            <p class="map-underlay-kicker">городской обзор</p>
                            <h3 class="map-underlay-title">Санкт-Петербург</h3>
                            <p class="map-underlay-text">Даже если слой карты не подгрузился, этот блок всё равно показывает структуру страницы: главные места центра, акценты по районам и быстрый визуальный обзор точек.</p>
                        </div>
                        <div class="map-underlay-badges">
                            <?php foreach (array_slice($points, 0, 5) as $point): ?>
                                <span class="map-underlay-badge"><?= htmlspecialchars($point['title']) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="map-underlay-stats">
                            <span class="map-underlay-stat">исторический центр</span>
                            <span class="map-underlay-stat">набережные и площади</span>
                            <span class="map-underlay-stat">точки для прогулки</span>
                        </div>
                    </div>
                    <div class="map-canvas" id="spb-map" data-dgis-api-key="<?= htmlspecialchars($dgisApiKey) ?>" aria-label="Интерактивная карта Санкт-Петербурга"></div>
                    <div class="map-preview-layer" aria-hidden="true">
                        <div class="map-preview-card">
                            <p class="map-preview-kicker">быстрый обзор</p>
                            <h3 class="map-preview-title">Исторический центр Санкт-Петербурга</h3>
                            <p class="map-preview-text">Если живая карта не успела прогрузиться, этот блок всё равно показывает основные места, с которых удобно начать знакомство с городом. Карточки справа и кнопка открытия точки в карте продолжают работать.</p>
                        </div>
                        <div class="map-preview-pins">
                            <?php foreach (array_slice($points, 0, 6) as $point): ?>
                                <span class="map-preview-pin"><?= htmlspecialchars($point['title']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="map-status<?= $dgisApiKey === '' ? ' is-warning' : '' ?>" data-map-status aria-live="polite">
                        <?= htmlspecialchars($dgisApiKey === '' ? 'Для встроенной карты 2GIS осталось добавить API-ключ в config/maps.php или в переменную окружения DGIS_API_KEY.' : 'Карта 2GIS подключается прямо на странице.') ?>
                    </div>
                    </div>
                    <div class="map-hint">Нажми на метку, чтобы увидеть место, район, адрес и краткое описание выбранной точки.</div>
                    <section class="map-story-grid" aria-label="Подсказки по странице карты">
                        <article class="map-story-card">
                            <h2 class="map-story-title">Что показывает эта страница</h2>
                            <p class="map-story-text">Карта собрана не как технический список координат, а как понятная подборка реальных мест, с которых обычно начинают знакомство с Санкт-Петербургом. Здесь есть центральные улицы, площади, соборы, видовые точки и более спокойные прогулочные пространства.</p>
                        </article>
                        <article class="map-story-card">
                            <h2 class="map-story-title">Как ей пользоваться</h2>
                            <p class="map-story-text">Можно просто нажимать на метки и изучать город по районам, а можно использовать страницу как заготовку для прогулки: выбрать несколько соседних точек и пройтись по ним последовательно, открывая место в карте отдельной кнопкой.</p>
                        </article>
                    </section>
                </div>

                <section class="map-walk-card" aria-label="Ритм прогулки по карте">
                    <div class="map-routes-heading-wrap">
                        <p class="map-kicker">ритм прогулки</p>
                        <h2 class="map-routes-heading">Собери маршрут без спешки</h2>
                    </div>
                    <p class="map-route-copy">Выбери отправную точку, посмотри соседние места справа и двигайся от крупных площадей к набережным. Так карта работает не просто как справочник, а как спокойный план прогулки по центру.</p>
                    <div class="map-walk-step-grid">
                        <article class="map-route-card map-walk-step-card">
                            <span class="map-point-index">01</span>
                            <h3 class="map-route-title">Начало</h3>
                            <p class="map-route-copy">Выбери ближайшую точку и открой её на карте.</p>
                        </article>
                        <article class="map-route-card map-walk-step-card">
                            <span class="map-point-index">02</span>
                            <h3 class="map-route-title">Акцент</h3>
                            <p class="map-route-copy">Добавь собор, площадь или видовую точку рядом.</p>
                        </article>
                        <article class="map-route-card map-walk-step-card">
                            <span class="map-point-index">03</span>
                            <h3 class="map-route-title">Финиш</h3>
                            <p class="map-route-copy">Заверши прогулку у воды, сада или спокойного пространства.</p>
                        </article>
                    </div>
                    <div class="map-route-stop-list">
                        <span class="map-route-stop">лучше идти пешком</span>
                        <span class="map-route-stop">удобно на 1-2 часа</span>
                        <span class="map-route-stop">точки можно менять местами</span>
                    </div>
                </section>
            </div>

            <aside class="map-sidebar">
                <section class="map-spotlight">
                    <div class="map-spotlight-label">выбранная точка</div>
                    <p class="map-spotlight-type" data-map-type><?= htmlspecialchars($spotlightPoint['place_type'] ?? 'городская точка') ?></p>
                    <h2 class="map-spotlight-title" data-map-title><?= htmlspecialchars($spotlightPoint['title'] ?? 'Карта города') ?></h2>
                    <p class="map-spotlight-street" data-map-street><?= htmlspecialchars($spotlightPoint['street'] ?? 'Санкт-Петербург') ?></p>
                    <p class="map-spotlight-address" data-map-address><?= htmlspecialchars($spotlightPoint['address_line'] ?? 'Точки будут показаны после загрузки карты.') ?></p>
                    <p class="map-spotlight-desc" data-map-description><?= htmlspecialchars($spotlightPoint['description'] ?? 'Выбери любую точку на карте, чтобы увидеть детали.') ?></p>
                    <p class="map-spotlight-meta" data-map-area><?= htmlspecialchars($spotlightPoint !== null ? 'Район: ' . $spotlightPoint['area'] : 'Район появится после выбора точки.') ?></p>
                    <p class="map-spotlight-nearby" data-map-nearby><?= htmlspecialchars($spotlightPoint !== null ? 'Что рядом: ' . $spotlightPoint['nearby'] : 'Информация о месте появится после выбора точки.') ?></p>
                    <button
                        class="map-route-link"
                        type="button"
                        data-map-focus
                    >Показать точку на карте 2GIS</button>
                </section>

                <section class="map-points">
                    <div class="map-points-title">точки на карте</div>
                    <div class="map-point-list">
                        <?php foreach ($points as $index => $point): ?>
                            <button
                                class="map-point-card<?= $index === 0 ? ' is-active' : '' ?>"
                                type="button"
                                data-point-id="<?= (int) $point['point_id'] ?>"
                            >
                                <span class="map-point-index"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                <span class="map-point-copy">
                                    <span class="map-point-name"><?= htmlspecialchars($point['title']) ?></span>
                                    <span class="map-point-street"><?= htmlspecialchars($point['place_type']) ?></span>
                                    <span class="map-point-address"><?= htmlspecialchars($point['address_line']) ?></span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </section>
            </aside>
        </section>

        <section class="map-routes">
            <div class="map-routes-heading-wrap">
                <p class="map-kicker">готовые идеи</p>
                <h2 class="map-routes-heading">Небольшие маршруты по городу</h2>
            </div>
            <div class="map-route-grid">
                <article class="map-route-card">
                    <h3 class="map-route-title">Классический центр</h3>
                    <p class="map-route-copy">Подходит для первого знакомства с городом и даёт самый узнаваемый образ Петербурга.</p>
                    <div class="map-route-stop-list">
                        <span class="map-route-stop">Невский проспект</span>
                        <span class="map-route-stop">Казанский собор</span>
                        <span class="map-route-stop">Дворцовая площадь</span>
                        <span class="map-route-stop">Исаакиевский собор</span>
                    </div>
                </article>
                <article class="map-route-card">
                    <h3 class="map-route-title">Вода и панорамы</h3>
                    <p class="map-route-copy">Маршрут с хорошими видами на Неву, мосты и большие городские пространства.</p>
                    <div class="map-route-stop-list">
                        <span class="map-route-stop">Стрелка Васильевского острова</span>
                        <span class="map-route-stop">Петропавловская крепость</span>
                        <span class="map-route-stop">Дворцовая площадь</span>
                    </div>
                </article>
                <article class="map-route-card">
                    <h3 class="map-route-title">Спокойный Петербург</h3>
                    <p class="map-route-copy">Более мягкий маршрут без спешки, с зеленью, дворами и ощущением живого города.</p>
                    <div class="map-route-stop-list">
                        <span class="map-route-stop">Летний сад</span>
                        <span class="map-route-stop">Новая Голландия</span>
                        <span class="map-route-stop">Исаакиевский собор</span>
                    </div>
                </article>
            </div>
        </section>

        <script id="map-points-data" type="application/json"><?= json_encode($points, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
