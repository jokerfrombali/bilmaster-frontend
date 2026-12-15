# BilMaster — WordPress + WooCommerce (по ТЗ)

Локальный сайт: **http://localhost:8120** · админка: http://localhost:8120/wp-admin (логин и пароль — в `wordpress/.env`, файл не коммитится).

Приоритет сайта: **бильярдные столы → перетяжка и услуги → кии → всё остальное**. Дизайн — вариант D (фото, Oswald, лайм).

## Стек
Docker: MariaDB 11 + `wordpress:php8.3-apache` + WP-CLI. WooCommerce, Yoast SEO, Blocksy + Blocksy Companion, дочерняя тема `bilmaster`.

```bash
cd wordpress && docker compose up -d      # запуск
./wp.sh plugin list                        # любая команда WP-CLI
```

## Что внутри
| Что | Где |
|---|---|
| Дочерняя тема (шапка, главная, карточка товара в 3 колонки, мобильная нижняя панель) | `wp-content/themes/bilmaster/` |
| SEO: 125 SEO-посадочных фильтров, `/brands/`, noindex фасетов, robots.txt, Schema, 301 дублей, перелинковка | `wp-content/mu-plugins/bilmaster-seo.php` |
| FAQ в каждой статье (без FAQ статья не публикуется), FAQPage, speakable, `/llms.txt`, `/llms-full.txt` | `wp-content/mu-plugins/bilmaster-ai.php` |
| 7 710 фото read-only, без генерации миниатюр | `wp-content/mu-plugins/catalog-photos-optimize.php` |
| Калькулятор бильярдной с 3D-моделью: шорткод `[bm_room_calc]` (главная, категория столов, пустые ячейки сетки) | `themes/bilmaster/assets/room-calc.js` |
| SEO-сетка «игра × размер»: пирамида 7–12, пул 7–9, снукер 10–12 фт | `import/seo_grid.php` |
| Сборка пакета импорта из файлов проекта (SEO-xlsx, JSON, catalog.db доноров) | `import/build_bundle.py`, `import/build_services.py` |
| Импорт структуры и товаров | `import/import_structure.php`, `import/import_products.php`, `import/import_faq.php` |
| Приёмка по разделу 5 ТЗ | `import/acceptance.py`, `import/donor_sql_check.sql` |

## Полная пересборка данных
```bash
~/Documents/Скачивание\ сайтов/fortu.ru/.venv/bin/python -I import/build_bundle.py   # нужен venv с openpyxl+lxml
python3 -I import/build_services.py
./wp.sh eval-file /import/import_structure.php
for o in 0 500 1000 1500 2000 2500; do ./wp.sh eval-file /import/import_products.php $o 500; done
./wp.sh eval-file /import/import_products.php links
./wp.sh eval-file /import/import_faq.php
./wp.sh eval-file /import/seo_grid.php        # сетка «игра × размер» (после структуры)
./wp.sh yoast index --reindex --skip-confirmation
python3 -I import/acceptance.py http://localhost:8120
```

## Что требует решения владельца
- Телефон, адрес шоурума, реквизиты — сейчас заглушки (`+7 (495) 000-00-00`).
- Цены услуг (перетяжка от 9 500 ₽ и др.) — ориентиры, подтвердить.
- Курс UAH→RUB для товаров второго поставщика — 2,45 (из SEO-скрипта), подтвердить.
- 150 статей — черновики: есть «Коротко», план H2–H3 и FAQ (5 вопросов). Тексты разделов пишет автор, FAQ вычитывает мастер.
- 167 товаров без цены в источниках — показываются «Цена по запросу».
- HTTPS, 301 с `http`/`www` — настраиваются на боевом сервере (веб-сервер/CDN).
