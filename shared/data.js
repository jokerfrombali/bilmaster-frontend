/* BilMaster — общий демо-слой данных для трёх вариантов фронтенда.
   Структура категорий, ЧПУ и бренд-лендинги — по ТЗ (лист «02 Единое дерево категорий»).
   Товары — демонстрационные, без упоминаний доноров. На проде заменяется выдачей WooCommerce. */
(function () {
  const store = {
    name: 'BilMaster',
    phone: '+7 (495) 000-00-00',
    phoneHref: 'tel:+74950000000',
    hours: 'Ежедневно 9:00–21:00',
    address: 'Москва, шоурум (адрес уточняется)',
    email: 'info@bilmaster.ru',
  };

  const categories = [
    { slug: 'bilyardnye-stoly', name: 'Бильярдные столы', icon: 'table', count: 214,
      children: [
        { slug: 'russkaya-piramida', name: 'Русская пирамида' },
        { slug: 'pul', name: 'Пул' },
        { slug: 'snuker', name: 'Снукер' },
        { slug: 'transformery-i-mini', name: 'Трансформеры и мини' },
      ] },
    { slug: 'kii', name: 'Кии', icon: 'cue', count: 912,
      children: [
        { slug: 'russkaya-piramida', name: 'Для русской пирамиды' },
        { slug: 'pul', name: 'Для пула' },
        { slug: 'snuker-i-shafti', name: 'Снукер и шафты' },
      ] },
    { slug: 'sukno', name: 'Сукно', icon: 'cloth', count: 96 },
    { slug: 'shary', name: 'Шары', icon: 'balls', count: 148 },
    { slug: 'nakleyki-i-kolpachki', name: 'Наклейки и колпачки', icon: 'tip', count: 231 },
    { slug: 'mel-i-talk', name: 'Мел и тальк', icon: 'chalk', count: 64 },
    { slug: 'sredstva-po-uhodu-i-instrumenty', name: 'Уход и инструменты', icon: 'care', count: 118 },
    { slug: 'chehly-keisy-tubusy', name: 'Чехлы, кейсы, тубусы', icon: 'case', count: 302 },
    { slug: 'perchatki', name: 'Перчатки', icon: 'glove', count: 57 },
    { slug: 'svetilniki', name: 'Светильники', icon: 'lamp', count: 89 },
    { slug: 'kievnicy-i-mebel', name: 'Киевницы и мебель', icon: 'rack', count: 133 },
    { slug: 'komplektuyushchie-dlya-stolov', name: 'Комплектующие для столов', icon: 'parts', count: 176 },
    { slug: 'aksessuary-treugolniki-mashinki', name: 'Треугольники, машинки', icon: 'triangle', count: 92 },
    { slug: 'igroteka', name: 'Игротека', icon: 'game', count: 120,
      children: [
        { slug: 'aerohokkey', name: 'Аэрохоккей' },
        { slug: 'nastolnyy-futbol-kiker', name: 'Настольный футбол (кикер)' },
        { slug: 'poker-i-darts', name: 'Покер и дартс' },
      ] },
  ];

  const brands = [
    { slug: 'kamui', name: 'Kamui', note: 'Наклейки и мел, Япония' },
    { slug: 'aramith', name: 'Aramith', note: 'Шары, Бельгия' },
    { slug: 'iwan-simonis', name: 'Iwan Simonis', note: 'Сукно 760 / 860, Бельгия' },
    { slug: 'taom', name: 'Taom', note: 'Мел, Финляндия' },
    { slug: 'predator-cuetec-longoni-mezz', name: 'Predator · Cuetec · Longoni · Mezz', note: 'Кии и шафты' },
    { slug: 'hainsworth-eurosprint-gorina-strachan', name: 'Hainsworth · Eurosprint · Gorina · Strachan', note: 'Сукно' },
    { slug: 'tweeten-tiger-navigator-fortuna', name: 'Tweeten · Tiger · Navigator', note: 'Наклейки и аксессуары' },
  ];

  // SEO-фильтры (выборка из 126 посадочных, лист «03»)
  const seoFilters = {
    'bilyardnye-stoly': ['12 футов', '11 футов', '10 футов', '9 футов', '8 футов', '7 футов', 'С плитой 45 мм', 'Для дома', 'Для клуба'],
    'kii': ['Пирамида 160 см', 'Пул 147 см', 'Разборные 3/4', 'Карбоновые шафты', 'Ручной работы'],
    'sukno': ['Simonis 760', 'Simonis 860', 'Зелёное', 'Синее', 'Бордовое'],
    'shary': ['68 мм (пирамида)', '60 мм', '57,2 мм (пул)', '52,4 мм (снукер)'],
    'nakleyki-i-kolpachki': ['Жёсткость S', 'Жёсткость M', 'Жёсткость H', 'Многослойные', '13 мм', '14 мм'],
  };

  const P = (o) => Object.assign({ stock: 'В наличии', badge: null, old: null }, o);
  const products = [
    P({ slug: 'stol-russkaya-piramida-12-ft-dub-plita-45', name: 'Бильярдный стол «Император» 12 футов, массив дуба, плита 45 мм', cat: 'bilyardnye-stoly', sub: 'russkaya-piramida', kind: 'table', hue: 28, price: 689000, old: 745000, brand: 'BilMaster Pro', sku: 'BM-T12-001', ean: '4600000000017', badge: 'Хит',
      specs: { 'Игра': 'Русская пирамида', 'Размер': '12 футов', 'Игровое поле': '3600 × 1800 мм', 'Плита': 'Сланец 45 мм, 3 части', 'Материал': 'Массив дуба', 'Сукно': 'Iwan Simonis 760', 'Вес': '≈ 1350 кг' } }),
    P({ slug: 'stol-russkaya-piramida-10-ft-yasen', name: 'Бильярдный стол «Стандарт» 10 футов, ясень, плита 40 мм', cat: 'bilyardnye-stoly', sub: 'russkaya-piramida', kind: 'table', hue: 35, price: 398000, brand: 'BilMaster', sku: 'BM-T10-014', ean: '4600000000024',
      specs: { 'Игра': 'Русская пирамида', 'Размер': '10 футов', 'Игровое поле': '2900 × 1450 мм', 'Плита': 'Сланец 40 мм', 'Материал': 'Ясень', 'Сукно': 'Hainsworth Tournament', 'Вес': '≈ 980 кг' } }),
    P({ slug: 'stol-pul-9-ft-turnirnyy', name: 'Стол для пула 9 футов турнирный, плита 25 мм', cat: 'bilyardnye-stoly', sub: 'pul', kind: 'table', hue: 210, price: 312000, brand: 'BilMaster', sku: 'BM-P9-003', ean: '4600000000031', badge: 'Новинка',
      specs: { 'Игра': 'Американский пул', 'Размер': '9 футов', 'Игровое поле': '2540 × 1270 мм', 'Плита': 'Сланец 25 мм', 'Материал': 'ЛДСП + бук', 'Сукно': 'Iwan Simonis 860', 'Вес': '≈ 420 кг' } }),
    P({ slug: 'stol-transformer-7-ft-obedennyy', name: 'Стол-трансформер 7 футов с обеденной крышкой', cat: 'bilyardnye-stoly', sub: 'transformery-i-mini', kind: 'table', hue: 15, price: 164900, old: 179000, brand: 'BilMaster Home', sku: 'BM-TR7-021', ean: '4600000000048', badge: '−8%',
      specs: { 'Игра': 'Пирамида / пул', 'Размер': '7 футов', 'Игровое поле': '1980 × 990 мм', 'Плита': 'МДФ 22 мм', 'Материал': 'Массив сосны', 'Сукно': 'Eurosprint', 'Вес': '≈ 180 кг' } }),
    P({ slug: 'kiy-piramida-160-ebenovyy-3-4', name: 'Кий для пирамиды 160 см, эбен + клён, разборный 3/4', cat: 'kii', sub: 'russkaya-piramida', kind: 'cue', hue: 20, price: 38900, brand: 'BilMaster Cues', sku: 'BM-C160-208', ean: '4600000000055', badge: 'Хит',
      specs: { 'Игра': 'Русская пирамида', 'Длина': '160 см', 'Вес': '720 г', 'Наклейка': '12,5 мм, Kamui Black M', 'Соединение': 'Латунь, 3/4', 'Материал турняка': 'Эбен, клён', 'Страна': 'Россия' } }),
    P({ slug: 'kiy-pul-predator-p3-revo', name: 'Кий для пула Predator P3 с карбоновым шафтом REVO 12.4', cat: 'kii', sub: 'pul', kind: 'cue', hue: 0, price: 189000, brand: 'Predator', sku: 'PR-P3-REVO', ean: '4600000000062',
      specs: { 'Игра': 'Пул', 'Длина': '147 см', 'Вес': '19 oz', 'Наклейка': '12,4 мм, Victory Soft', 'Соединение': 'Uniloc', 'Шафт': 'Карбон REVO', 'Страна': 'США / Тайвань' } }),
    P({ slug: 'kiy-snuker-longoni-dragon', name: 'Кий для снукера Longoni, ясень, 3/4', cat: 'kii', sub: 'snuker-i-shafti', kind: 'cue', hue: 40, price: 52400, brand: 'Longoni', sku: 'LG-SN-DR', ean: '4600000000079',
      specs: { 'Игра': 'Снукер', 'Длина': '145 см', 'Вес': '540 г', 'Наклейка': '9,5 мм', 'Соединение': '3/4 латунь', 'Шафт': 'Ясень', 'Страна': 'Италия' } }),
    P({ slug: 'sukno-iwan-simonis-760-zelenoe', name: 'Сукно Iwan Simonis 760, 195 см, турнирно-зелёное', cat: 'sukno', kind: 'cloth', hue: 140, price: 9800, brand: 'Iwan Simonis', sku: 'IS-760-TG', ean: '4600000000086', badge: 'Хит',
      specs: { 'Серия': '760', 'Ширина': '195 см', 'Состав': '90% шерсть, 10% нейлон', 'Цвет': 'Турнирно-зелёный', 'Плотность': '400 г/м²', 'Для игры': 'Пирамида', 'Страна': 'Бельгия' } }),
    P({ slug: 'sukno-iwan-simonis-860-sinee', name: 'Сукно Iwan Simonis 860, 165 см, турнирно-синее', cat: 'sukno', kind: 'cloth', hue: 205, price: 8400, brand: 'Iwan Simonis', sku: 'IS-860-TB', ean: '4600000000093',
      specs: { 'Серия': '860', 'Ширина': '165 см', 'Состав': '90% шерсть, 10% нейлон', 'Цвет': 'Турнирно-синий', 'Плотность': '370 г/м²', 'Для игры': 'Пул', 'Страна': 'Бельгия' } }),
    P({ slug: 'shary-aramith-premier-68-mm', name: 'Шары Aramith Premier 68 мм для русской пирамиды', cat: 'shary', kind: 'balls', hue: 45, price: 21900, brand: 'Aramith', sku: 'AR-PR-68', ean: '4600000000109', badge: 'Хит',
      specs: { 'Диаметр': '68 мм', 'Игра': 'Русская пирамида', 'Количество': '16 шт.', 'Материал': 'Фенольная смола', 'Цвет': 'Слоновая кость', 'Комплект': 'Кейс', 'Страна': 'Бельгия' } }),
    P({ slug: 'shary-aramith-tournament-57-2', name: 'Шары Aramith Tournament 57,2 мм для пула', cat: 'shary', kind: 'balls', hue: 0, price: 32700, brand: 'Aramith', sku: 'AR-TR-572', ean: '4600000000116',
      specs: { 'Диаметр': '57,2 мм', 'Игра': 'Пул', 'Количество': '16 шт.', 'Материал': 'Фенольная смола', 'Цвет': 'Цветные', 'Комплект': 'Без кейса', 'Страна': 'Бельгия' } }),
    P({ slug: 'nakleyka-kamui-black-m-14', name: 'Наклейка Kamui Black M 14 мм, многослойная', cat: 'nakleyki-i-kolpachki', kind: 'tip', hue: 0, price: 2950, brand: 'Kamui', sku: 'KM-BL-M14', ean: '4600000000123',
      specs: { 'Жёсткость': 'M (Medium)', 'Диаметр': '14 мм', 'Слои': '10', 'Материал': 'Свиная кожа', 'Игра': 'Пирамида / пул', 'Упаковка': '1 шт.', 'Страна': 'Япония' } }),
    P({ slug: 'mel-taom-v10-2-sht', name: 'Мел Taom V10, синий, 2 шт.', cat: 'mel-i-talk', kind: 'chalk', hue: 210, price: 2100, brand: 'Taom', sku: 'TM-V10-B2', ean: '4600000000130',
      specs: { 'Цвет': 'Синий', 'Количество': '2 шт.', 'Тип': 'Премиум', 'Игра': 'Все виды', 'Упаковка': 'Блистер', 'Пыль': 'Минимальная', 'Страна': 'Финляндия' } }),
    P({ slug: 'svetilnik-6-plafonov-dub', name: 'Светильник для стола 12 футов, 6 плафонов, дуб', cat: 'svetilniki', kind: 'lamp', hue: 140, price: 46500, brand: 'BilMaster', sku: 'BM-L6-12', ean: '4600000000147',
      specs: { 'Плафонов': '6', 'Длина': '2600 мм', 'Под стол': '11–12 футов', 'Материал': 'Дуб, стекло', 'Цоколь': 'E27', 'Цвет плафонов': 'Зелёный', 'Гарантия': '12 мес.' } }),
    P({ slug: 'kievnica-napolnaya-10-kiev', name: 'Киевница напольная на 10 киев, массив дуба', cat: 'kievnicy-i-mebel', kind: 'rack', hue: 28, price: 27900, brand: 'BilMaster', sku: 'BM-R10-01', ean: '4600000000154',
      specs: { 'Мест для киев': '10', 'Мест для шаров': '16', 'Высота': '1700 мм', 'Материал': 'Массив дуба', 'Цвет': 'Орех', 'Тип': 'Напольная', 'Сборка': 'Требуется' } }),
    P({ slug: 'tubus-dlya-kiya-3-4-kozha', name: 'Тубус для кия 3/4, натуральная кожа, на 1 кий + 2 шафта', cat: 'chehly-keisy-tubusy', kind: 'case', hue: 20, price: 11400, brand: 'BilMaster', sku: 'BM-CS-12', ean: '4600000000161',
      specs: { 'Тип': 'Тубус', 'Вместимость': '1 турняк + 2 шафта', 'Материал': 'Натуральная кожа', 'Для киев': 'Разборные 3/4', 'Цвет': 'Коньяк', 'Ремень': 'Есть', 'Карманы': '2' } }),
    P({ slug: 'kiy-piramida-160-klen-dlya-nachinayushchih', name: 'Кий для пирамиды 160 см, клён, разборный 1/2 — для начинающих', cat: 'kii', sub: 'russkaya-piramida', kind: 'cue', hue: 38, price: 8900, brand: 'BilMaster Cues', sku: 'BM-C160-101', ean: '4600000000239',
      specs: { 'Игра': 'Русская пирамида', 'Длина': '160 см', 'Вес': '700 г', 'Наклейка': '13 мм, Tweeten', 'Соединение': '1/2, латунь', 'Материал турняка': 'Клён', 'Страна': 'Россия' } }),
    // --- дополнительные столы (приоритет №1 по SEO) ---
    P({ slug: 'stol-russkaya-piramida-11-ft-klubnyy', name: 'Бильярдный стол «Клубный» 11 футов, плита 40 мм, ясень', cat: 'bilyardnye-stoly', sub: 'russkaya-piramida', kind: 'table', hue: 22, price: 459000, brand: 'BilMaster Pro', sku: 'BM-T11-007', ean: '4600000000178', badge: 'Для клуба',
      specs: { 'Игра': 'Русская пирамида', 'Размер': '11 футов', 'Игровое поле': '3200 × 1600 мм', 'Плита': 'Сланец 40 мм, 3 части', 'Материал': 'Массив ясеня', 'Сукно': 'Iwan Simonis 760', 'Вес': '≈ 1100 кг' } }),
    P({ slug: 'stol-russkaya-piramida-9-ft-dlya-doma', name: 'Бильярдный стол «Домашний» 9 футов, плита 25 мм, сосна', cat: 'bilyardnye-stoly', sub: 'russkaya-piramida', kind: 'table', hue: 32, price: 219000, old: 239000, brand: 'BilMaster Home', sku: 'BM-T9-031', ean: '4600000000185', badge: '−8%',
      specs: { 'Игра': 'Русская пирамида', 'Размер': '9 футов', 'Игровое поле': '2540 × 1270 мм', 'Плита': 'Сланец 25 мм', 'Материал': 'Массив сосны', 'Сукно': 'Eurosprint 45', 'Вес': '≈ 520 кг' } }),
    P({ slug: 'stol-snuker-12-ft-turnirnyy', name: 'Стол для снукера 12 футов турнирный, плита 45 мм, подогрев', cat: 'bilyardnye-stoly', sub: 'snuker', kind: 'table', hue: 18, price: 745000, brand: 'BilMaster Pro', sku: 'BM-S12-002', ean: '4600000000192',
      specs: { 'Игра': 'Снукер', 'Размер': '12 футов', 'Игровое поле': '3569 × 1778 мм', 'Плита': 'Сланец 45 мм, 5 частей', 'Материал': 'Массив дуба', 'Сукно': 'Strachan 6811', 'Вес': '≈ 1400 кг' } }),
    P({ slug: 'stol-pul-8-ft-loft', name: 'Стол для пула 8 футов «Лофт», металл + дуб, плита 25 мм', cat: 'bilyardnye-stoly', sub: 'pul', kind: 'table', hue: 210, price: 268000, brand: 'BilMaster Home', sku: 'BM-P8-012', ean: '4600000000208', badge: 'Новинка',
      specs: { 'Игра': 'Американский пул', 'Размер': '8 футов', 'Игровое поле': '2240 × 1120 мм', 'Плита': 'Сланец 25 мм', 'Материал': 'Сталь, дуб', 'Сукно': 'Iwan Simonis 860', 'Вес': '≈ 390 кг' } }),
    P({ slug: 'stol-transformer-8-ft-obedennyy-dub', name: 'Стол-трансформер 8 футов, обеденная крышка, массив дуба', cat: 'bilyardnye-stoly', sub: 'transformery-i-mini', kind: 'table', hue: 26, price: 238000, brand: 'BilMaster Home', sku: 'BM-TR8-004', ean: '4600000000215',
      specs: { 'Игра': 'Пирамида / пул', 'Размер': '8 футов', 'Игровое поле': '2240 × 1120 мм', 'Плита': 'Сланец 25 мм', 'Материал': 'Массив дуба', 'Сукно': 'Hainsworth Elite', 'Вес': '≈ 430 кг' } }),
    P({ slug: 'stol-russkaya-piramida-12-ft-klubnyy-yasen', name: 'Бильярдный стол «Турнир» 12 футов, клубный, плита 45 мм', cat: 'bilyardnye-stoly', sub: 'russkaya-piramida', kind: 'table', hue: 40, price: 528000, brand: 'BilMaster Pro', sku: 'BM-T12-015', ean: '4600000000222', badge: 'Для клуба',
      specs: { 'Игра': 'Русская пирамида', 'Размер': '12 футов', 'Игровое поле': '3600 × 1800 мм', 'Плита': 'Сланец 45 мм, 3 части', 'Материал': 'Массив ясеня', 'Сукно': 'Iwan Simonis 760', 'Вес': '≈ 1300 кг' } }),
  ];

  const services = [
    { slug: 'peretyazhka-sukna', name: 'Перетяжка бильярдного стола', short: 'Перетяжка сукна', from: 'от 9 500 ₽', icon: 'cloth', time: '1 день', top: true,
      h1: 'Перетяжка бильярдного стола в Москве',
      title: 'Перетяжка бильярдного стола в Москве — цена от 9 500 ₽ за работу | BilMaster',
      desc: 'Перетяжка сукна бильярдного стола 7–12 футов за 1 день: Iwan Simonis, Hainsworth, Eurosprint. Выезд мастера по Москве и МО, гарантия на работы.',
      intro: 'Меняем сукно на столах от 7 до 12 футов на месте, за один выезд. Снимаем борта, проверяем плиту по уровню, натягиваем сукно на поле и борта, при необходимости меняем резину и лузы.',
      includes: ['Выезд мастера и снятие старого сукна', 'Проверка и выверка плиты по уровню', 'Натяжка сукна на поле и борта', 'Регулировка бортов и луз', 'Вывоз старого сукна'],
      steps: ['Заявка и фото стола', 'Смета и выбор сукна', 'Выезд мастера в удобный день', 'Перетяжка за 4–8 часов', 'Пробная партия и гарантия'],
      table: { head: ['Размер стола', 'Работа', 'Eurosprint', 'Hainsworth', 'Simonis 860', 'Simonis 760'],
        rows: [['7 футов', 9500, 19900, 24900, 27900, 31900], ['8 футов', 10500, 21900, 27400, 30500, 34900], ['9 футов', 11500, 23900, 29900, 33500, 38400], ['10 футов', 13500, 27900, 34900, 38900, 44500], ['11 футов', 15000, 30900, 38900, 43500, 49900], ['12 футов', 16500, 33900, 42900, 47900, 54900]],
        note: 'Цены «под ключ» = работа + сукно. Демонстрационные цены прототипа.' },
      faq: [['Как часто нужно перетягивать сукно?', 'Дома — раз в 3–5 лет, в клубе — раз в 6–12 месяцев в зависимости от загрузки стола.'], ['Сколько длится перетяжка?', 'Стол 7–9 футов — 4–5 часов, 10–12 футов — 6–8 часов. Играть можно в тот же день.'], ['Можно ли со своим сукном?', 'Да, стоимость работы не меняется. Проверим сукно перед натяжкой.'], ['Какое сукно выбрать?', 'Для русской пирамиды — Iwan Simonis 760 или Hainsworth, для пула — Simonis 860, для дома с умеренной нагрузкой — Eurosprint.']] },
    { slug: 'sborka-bilyardnyh-stolov', name: 'Сборка бильярдного стола', short: 'Сборка столов', from: 'от 12 000 ₽', icon: 'tools', time: '1 день',
      h1: 'Сборка бильярдного стола в Москве и МО',
      title: 'Сборка бильярдного стола в Москве — цена от 12 000 ₽ | BilMaster',
      desc: 'Сборка и установка бильярдных столов 7–12 футов: выверка плиты по уровню, натяжка сукна, регулировка бортов. Выезд по Москве и МО.',
      intro: 'Собираем столы любых производителей: выставляем раму, укладываем и выверяем плиту с точностью 0,1 мм, натягиваем сукно и регулируем борта.',
      includes: ['Подъём и расстановка частей', 'Сборка рамы и укладка плиты', 'Выверка уровня и заделка стыков', 'Натяжка сукна и установка бортов', 'Установка луз и проверка игры'],
      steps: ['Заявка', 'Согласование даты', 'Сборка 4–8 часов', 'Проверка уровня', 'Гарантия'],
      table: { head: ['Размер стола', 'Плита до 25 мм', 'Плита 40–45 мм'], rows: [['6–7 футов', 12000, 16000], ['8–9 футов', 14000, 19000], ['10 футов', 16000, 22000], ['11–12 футов', 18000, 26000]], note: 'Демонстрационные цены прототипа.' },
      faq: [['Собираете столы, купленные не у вас?', 'Да, собираем столы любых производителей.'], ['Нужна ли подготовка пола?', 'Пол должен выдерживать нагрузку до 1,5 т; мастер проверит основание на месте.']] },
    { slug: 'remont-stolov-luz-reziny', name: 'Ремонт столов, луз и резины', short: 'Ремонт столов', from: 'от 4 500 ₽', icon: 'parts', time: '1–2 дня',
      h1: 'Ремонт бильярдных столов, замена резины и луз',
      title: 'Ремонт бильярдного стола в Москве — замена резины и луз | BilMaster',
      desc: 'Ремонт бильярдных столов: замена резины бортов, луз, выверка плиты, реставрация корпуса. Выезд мастера по Москве и МО.',
      intro: 'Восстанавливаем отскок бортов, меняем резину и лузы, выверяем плиту и реставрируем корпус.',
      includes: ['Диагностика стола', 'Замена резины бортов', 'Замена луз и сеток', 'Выверка плиты', 'Реставрация корпуса'], steps: ['Заявка', 'Диагностика', 'Смета', 'Ремонт', 'Гарантия'],
      table: { head: ['Работа', 'Цена'], rows: [['Замена резины (комплект)', 14500], ['Замена луз (6 шт.)', 4500], ['Выверка плиты', 6500], ['Реставрация корпуса', 25000]], note: 'Демонстрационные цены прототипа.' },
      faq: [['Когда менять резину?', 'Если шар отскакивает от борта вяло или неравномерно — обычно раз в 7–10 лет.']] },
    { slug: 'razborka-i-perevozka', name: 'Разборка и перевозка столов', short: 'Перевозка столов', from: 'от 15 000 ₽', icon: 'truck', time: '1–2 дня',
      h1: 'Разборка и перевозка бильярдного стола', title: 'Перевозка бильярдного стола в Москве — разборка и сборка | BilMaster',
      desc: 'Разборка, упаковка, перевозка и сборка бильярдного стола на новом месте. Москва, МО и регионы.',
      intro: 'Разберём стол, упакуем плиту и борта, перевезём и соберём на новом месте с выверкой уровня.',
      includes: ['Разборка и упаковка', 'Погрузка и перевозка', 'Сборка и выверка', 'Натяжка сукна'], steps: ['Заявка', 'Смета', 'Разборка', 'Перевозка', 'Сборка'],
      table: { head: ['Размер стола', 'В пределах МКАД', 'МО до 50 км'], rows: [['7–9 футов', 15000, 19000], ['10–12 футов', 24000, 29000]], note: 'Демонстрационные цены прототипа.' },
      faq: [['Можно перевезти без перетяжки?', 'Да, если сукно в хорошем состоянии, натянем его повторно.']] },
    { slug: 'remont-kiev-zamena-nakleyki', name: 'Ремонт киев и замена наклейки', short: 'Ремонт киев', from: 'от 600 ₽', icon: 'cue', time: '30 минут',
      h1: 'Ремонт киев и замена наклейки', title: 'Замена наклейки на кий в Москве — от 600 ₽ | BilMaster',
      desc: 'Замена наклейки и колпачка, ремонт и выпрямление киев, замена резьбы. Мастерская в шоуруме.',
      intro: 'Меняем наклейки Kamui, Tiger, Navigator при вас за 30 минут, ремонтируем турняки и шафты.',
      includes: ['Замена наклейки', 'Замена колпачка', 'Шлифовка шафта', 'Ремонт соединения'], steps: ['Приносите кий', 'Подбор наклейки', 'Замена за 30 минут'],
      table: { head: ['Работа', 'Цена'], rows: [['Замена наклейки (без стоимости наклейки)', 600], ['Замена колпачка', 900], ['Шлифовка и полировка шафта', 1200], ['Замена соединения', 3500]], note: 'Демонстрационные цены прототипа.' },
      faq: [['Какую наклейку выбрать?', 'Для пирамиды чаще берут M или H, для пула — S или M.']] },
  ];

  const articles = [
    { slug: 'kak-vybrat-bilyardnyy-stol-dlya-doma', title: 'Как выбрать бильярдный стол для дома: размер комнаты, плита, сукно', hub: 'Столы', min: 12 },
    { slug: 'kakoy-kiy-vybrat-novichku', title: 'Какой кий выбрать новичку: длина, вес, наклейка', hub: 'Кии', min: 9 },
    { slug: 'simonis-760-ili-860', title: 'Simonis 760 или 860: какое сукно для пирамиды и пула', hub: 'Сукно', min: 7 },
    { slug: 'zhestkost-nakleyki-s-m-h', title: 'Жёсткость наклейки S, M, H: на что влияет и как выбрать', hub: 'Наклейки', min: 6 },
  ];

  /* ---------- SVG-иллюстрации товаров (заглушки вместо фото) ---------- */
  function svg(kind, hue, bg) {
    hue = hue || 0; bg = bg || '#f4f4f2';
    const wood = `hsl(${hue},45%,32%)`, wood2 = `hsl(${hue},40%,22%)`;
    const felt = '#1f7a4c', felt2 = '#17603b';
    let g = '';
    switch (kind) {
      case 'table':
        g = `<ellipse cx="200" cy="262" rx="160" ry="14" fill="#0002"/>
        <rect x="70" y="180" width="22" height="78" rx="4" fill="${wood2}"/><rect x="308" y="180" width="22" height="78" rx="4" fill="${wood2}"/>
        <rect x="185" y="185" width="30" height="72" rx="4" fill="${wood2}"/>
        <path d="M40 120 L360 120 L340 190 L60 190 Z" fill="${wood}"/>
        <path d="M62 126 L338 126 L322 178 L78 178 Z" fill="${felt}"/>
        <path d="M80 132 L320 132 L308 172 L92 172 Z" fill="${felt2}" opacity=".25"/>
        ${[[64,126],[200,124],[336,126],[78,178],[200,180],[322,178]].map(([x,y])=>`<circle cx="${x}" cy="${y}" r="6" fill="#111"/>`).join('')}
        <circle cx="160" cy="150" r="7" fill="#f5efdd"/><circle cx="176" cy="156" r="7" fill="#f5efdd"/><circle cx="240" cy="148" r="7" fill="#c23"/>`;
        break;
      case 'cue':
        g = `<g transform="rotate(-28 200 150)">
        <rect x="20" y="142" width="360" height="12" rx="6" fill="#e9dcc0"/>
        <rect x="20" y="140" width="160" height="16" rx="8" fill="${wood2}"/>
        <path d="M100 140 L180 146 L180 150 L100 156 Z" fill="#e8d6a8"/><path d="M60 140 L110 147 L60 156 Z" fill="#c9a54a" opacity=".7"/>
        <rect x="176" y="141" width="10" height="14" fill="#c9a54a"/>
        <rect x="370" y="143" width="12" height="10" rx="2" fill="#f7f7f7"/><rect x="380" y="144" width="6" height="8" rx="2" fill="#2b5ea8"/></g>`;
        break;
      case 'cloth':
        g = `<rect x="70" y="70" width="260" height="170" rx="10" fill="hsl(${hue},55%,32%)"/>
        <path d="M70 200 Q200 170 330 200 L330 240 L70 240 Z" fill="hsl(${hue},55%,26%)"/>
        <ellipse cx="330" cy="155" rx="24" ry="85" fill="hsl(${hue},50%,24%)"/><ellipse cx="330" cy="155" rx="12" ry="60" fill="hsl(${hue},50%,18%)"/>`;
        break;
      case 'balls': {
        const cols = hue === 45 ? ['#f3ead3','#f3ead3','#f3ead3','#f3ead3','#f3ead3','#c9302c'] : ['#f2c500','#1d4fa0','#c9302c','#5b2c83','#f07a12','#1a7d3c'];
        const pts = [[140,200],[200,200],[260,200],[170,150],[230,150],[200,100]];
        g = pts.map(([x,y],i)=>`<circle cx="${x}" cy="${y}" r="30" fill="${cols[i]}"/><circle cx="${x-10}" cy="${y-11}" r="8" fill="#fff8"/>`).join('');
        g = `<ellipse cx="200" cy="238" rx="110" ry="10" fill="#0002"/>` + g;
        break; }
      case 'tip':
        g = `<rect x="150" y="120" width="100" height="70" rx="6" fill="#222"/><rect x="150" y="105" width="100" height="22" rx="11" fill="#2a2a2a"/>
        ${[0,1,2,3,4,5,6,7].map(i=>`<rect x="150" y="${130+i*7}" width="100" height="2" fill="#444"/>`).join('')}
        <rect x="150" y="190" width="100" height="40" fill="#f2f2f0"/>`;
        break;
      case 'chalk':
        g = `<rect x="120" y="120" width="80" height="80" rx="6" fill="hsl(${hue},70%,45%)"/><rect x="210" y="120" width="80" height="80" rx="6" fill="hsl(${hue},70%,40%)"/>
        <rect x="132" y="112" width="56" height="12" rx="3" fill="hsl(${hue},60%,30%)"/><rect x="222" y="112" width="56" height="12" rx="3" fill="hsl(${hue},60%,28%)"/>`;
        break;
      case 'lamp':
        g = `<rect x="40" y="70" width="320" height="16" rx="6" fill="${wood}"/><rect x="198" y="20" width="4" height="50" fill="#333"/>
        ${[70,120,170,230,280,330].map(x=>`<path d="M${x-22} 120 Q${x} 82 ${x+22} 120 Z" fill="hsl(${hue},55%,30%)"/><rect x="${x-2}" y="86" width="4" height="12" fill="#333"/><ellipse cx="${x}" cy="124" rx="14" ry="5" fill="#ffe9a8"/>`).join('')}
        <path d="M50 130 L350 130 L380 250 L20 250 Z" fill="#ffe9a8" opacity=".15"/>`;
        break;
      case 'rack':
        g = `<rect x="120" y="40" width="160" height="210" rx="6" fill="${wood}"/><rect x="132" y="52" width="136" height="186" fill="${wood2}"/>
        ${[0,1,2,3,4,5].map(i=>`<rect x="${142+i*21}" y="58" width="6" height="150" rx="3" fill="#e5d3a6"/>`).join('')}
        <rect x="132" y="210" width="136" height="28" fill="${wood}"/>`;
        break;
      case 'case':
        g = `<g transform="rotate(-28 200 150)"><rect x="40" y="125" width="320" height="50" rx="25" fill="hsl(${hue},55%,32%)"/>
        <rect x="40" y="125" width="60" height="50" rx="25" fill="hsl(${hue},45%,22%)"/><rect x="160" y="132" width="90" height="36" rx="6" fill="hsl(${hue},45%,26%)"/>
        <path d="M120 125 Q200 70 280 125" stroke="#222" stroke-width="5" fill="none"/></g>`;
        break;
      default:
        g = `<circle cx="200" cy="150" r="60" fill="hsl(${hue},40%,40%)"/>`;
    }
    const s = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300"><rect width="400" height="300" fill="${bg}"/>${g}</svg>`;
    return 'data:image/svg+xml;utf8,' + encodeURIComponent(s);
  }

  /* Иконки категорий (линейные, 24×24) */
  const icons = {
    table: '<path d="M3 8h18v5H3z"/><path d="M5 13v6M19 13v6M12 13v6"/>',
    cue: '<path d="M4 20 20 4"/><path d="M17 4h3v3"/>',
    cloth: '<rect x="4" y="5" width="13" height="14" rx="1"/><path d="M17 7a2 5 0 0 1 0 10"/>',
    balls: '<circle cx="8" cy="15" r="4"/><circle cx="16" cy="15" r="4"/><circle cx="12" cy="8" r="4"/>',
    tip: '<rect x="8" y="4" width="8" height="10" rx="1"/><path d="M8 14h8v6H8z"/>',
    chalk: '<rect x="5" y="7" width="14" height="12" rx="2"/><path d="M8 7V5h8v2"/>',
    care: '<path d="M9 3h6v4l2 3v11H7V10l2-3z"/>',
    case: '<path d="M4 20 20 4"/><path d="m6 22 16-16"/><path d="M2 18 18 2"/>',
    glove: '<path d="M7 21V9a2 2 0 1 1 4 0V5a2 2 0 1 1 4 0v8l2-2a2 2 0 0 1 3 3l-5 7z"/>',
    lamp: '<path d="M2 6h20"/><path d="M6 6v3M12 6v3M18 6v3"/><path d="M3 13a3 3 0 0 1 6 0zM9 13a3 3 0 0 1 6 0zM15 13a3 3 0 0 1 6 0z"/>',
    rack: '<rect x="6" y="3" width="12" height="18" rx="1"/><path d="M9 6v10M12 6v10M15 6v10"/>',
    parts: '<circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M5 5l3 3M16 16l3 3M5 19l3-3M16 8l3-3"/>',
    triangle: '<path d="M12 3 21 20H3z"/>',
    game: '<rect x="3" y="7" width="18" height="11" rx="3"/><path d="M8 11v3M6.5 12.5h3"/><circle cx="16" cy="12" r="1"/>',
    tools: '<path d="M14 6a4 4 0 0 0 5 5l-9 9-3-3 9-9a4 4 0 0 0-2-2z"/>',
    truck: '<rect x="2" y="7" width="12" height="9"/><path d="M14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
  };
  const icon = (n, cls) => `<svg class="${cls || 'ico'}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">${icons[n] || icons.parts}</svg>`;

  const fmt = (n) => n.toLocaleString('ru-RU').replace(/,/g, ' ') + ' ₽';
  const cat = (slug) => categories.find((c) => c.slug === slug);
  const product = (slug) => products.find((p) => p.slug === slug);
  const byCat = (slug) => products.filter((p) => p.cat === slug);
  const img = (p, bg) => svg(p.kind, p.hue, bg);
  const tables = (sub) => products.filter((p) => p.cat === 'bilyardnye-stoly' && (!sub || p.sub === sub));
  const cues = () => products.filter((p) => p.cat === 'kii');
  const others = () => products.filter((p) => p.cat !== 'bilyardnye-stoly' && p.cat !== 'kii');
  const service = (slug) => services.find((x) => x.slug === slug);
  const price = (v) => typeof v === 'number' ? fmt(v) : v;
  function serviceLd(sv, base) {
    return [{ '@context': 'https://schema.org', '@type': 'Service', name: sv.h1, serviceType: sv.name, areaServed: ['Москва', 'Московская область'],
      provider: { '@type': 'LocalBusiness', name: store.name, telephone: store.phone, address: { '@type': 'PostalAddress', addressLocality: 'Москва' } },
      offers: { '@type': 'Offer', priceCurrency: 'RUB', price: String(sv.table.rows[0][1]).replace(/\D/g, ''), url: base + '/uslugi/' + sv.slug + '/' } },
      { '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: sv.faq.map(([q, a]) => ({ '@type': 'Question', name: q, acceptedAnswer: { '@type': 'Answer', text: a } })) }];
  }

  /* JSON-LD по ТЗ: Product + Offer + BreadcrumbList, без отзывов/рейтингов */
  function productLd(p, base) {
    return {
      '@context': 'https://schema.org', '@type': 'Product', name: p.name, sku: p.sku, gtin13: p.ean,
      brand: { '@type': 'Brand', name: p.brand },
      offers: { '@type': 'Offer', priceCurrency: 'RUB', price: p.price, availability: 'https://schema.org/InStock', url: base + '/product/' + p.slug + '/' },
    };
  }
  function crumbsLd(items, base) {
    return { '@context': 'https://schema.org', '@type': 'BreadcrumbList',
      itemListElement: items.map((it, i) => ({ '@type': 'ListItem', position: i + 1, name: it[0], item: base + it[1] })) };
  }
  function setLd(objs) {
    document.querySelectorAll('script[data-ld]').forEach((s) => s.remove());
    objs.forEach((o) => { const s = document.createElement('script'); s.type = 'application/ld+json'; s.dataset.ld = '1'; s.textContent = JSON.stringify(o); document.head.appendChild(s); });
  }
  function setMeta(title, desc) {
    document.title = title;
    let m = document.querySelector('meta[name=description]');
    if (!m) { m = document.createElement('meta'); m.name = 'description'; document.head.appendChild(m); }
    m.content = desc;
  }

  /* Простой hash-роутер: #/  #/catalog/<slug>[/<sub>]  #/product/<slug>  #/brands/<slug>  #/uslugi */
  function route() {
    const h = location.hash.replace(/^#\/?/, '').replace(/\/$/, '');
    const parts = h ? h.split('/') : [];
    return { name: parts[0] || 'home', a: parts[1], b: parts[2] };
  }

  window.BM = { store, categories, brands, seoFilters, products, services, articles, tables, cues, others, service, price, serviceLd, svg, icon, fmt, cat, product, byCat, img, productLd, crumbsLd, setLd, setMeta, route, BASE: 'https://bilmaster.ru' };
})();
