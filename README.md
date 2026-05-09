# Тестовое задание Fullstack Bitrix Developer

Тестовое задание для позиции **IT-разработчик Fullstack Bitrix (PHP + JS)**.

Проект имитирует работу с окружением 1С-Битрикс без подключения реального ядра. Вместо стандартных классов Битрикс используются мок-классы, которые повторяют необходимый для задания интерфейс:

- `CIBlockElement`
- `CCatalogProduct`
- `CDBResult`

Frontend реализован на Vue и взаимодействует с PHP backend через JSON endpoints.

---

## Демо

Frontend:

```text
https://cy68085.tw1.ru/bitrix-test/frontend/
```

JSON endpoint со списком товаров:

```text
https://cy68085.tw1.ru/bitrix-test/ajax/products.php
```

GitHub-репозиторий:

```text
https://github.com/keepkilay/Vue-frontend-fetches-products
```

---

## Что реализовано

- Мок-класс `CIBlockElement` с методом `GetList()`.
- Мок-класс `CCatalogProduct` с методом `GetByID()`.
- Мок-класс `CDBResult` с методом `Fetch()`.
- Тестовые данные для 6 товаров.
- PHP endpoint `ajax/products.php`, который возвращает список товаров в JSON.
- Получение товаров через `CIBlockElement::GetList()`.
- Получение остатка каждого товара через `CCatalogProduct::GetByID()`.
- Обработка ошибок в едином JSON-формате.
- Vue-интерфейс со списком товаров.
- Таблица товаров со столбцами:
    - артикул;
    - название;
    - цена;
    - остаток.
- Визуальное выделение товаров с остатком 3 штуки и менее.
- Отображение состояния загрузки.
- Отображение ошибки при неуспешном запросе.
- Форма заказа:
    - выбор товара из выпадающего списка;
    - ввод количества;
    - frontend-валидация количества;
    - проверка, что количество больше нуля;
    - проверка, что количество не превышает доступный остаток;
    - вывод сообщения об ошибке под полем;
    - подтверждение успешного заказа;
    - обновление остатка в таблице без перезагрузки страницы.

---

## Как запустить проект локально

### 1. Склонировать репозиторий

```bash
git clone https://github.com/keepkilay/Vue-frontend-fetches-products.git
cd Vue-frontend-fetches-products
```

Если проект передан архивом, нужно распаковать архив и перейти в корневую папку проекта.

---

### 2. Запустить PHP-сервер

Из корня проекта выполнить:

```bash
php -S localhost:8000
```

После запуска PHP endpoint будет доступен по адресу:

```text
http://localhost:8000/ajax/products.php
```

---

### 3. Запустить frontend

Перейти в папку `frontend`:

```bash
cd frontend
```

Установить зависимости:

```bash
npm install
```

Запустить dev-сервер:

```bash
npm run dev
```

Frontend будет доступен по адресу, который выведет Vite. Обычно это:

```text
http://localhost:5173
```

---

## Локальная работа frontend с backend

На тестовом сервере проект расположен в папке:

```text
/bitrix-test/
```

В текущей демо-версии путь к endpoint указан с учетом размещения проекта на сервере в папке `/bitrix-test/`.

Для локального запуска можно использовать один из вариантов:
- временно заменить путь на `/ajax/products.php`;
- или настроить proxy в `vite.config.js`;
- или разместить проект локально с аналогичным путем `/bitrix-test/`.

Поэтому в демо-версии Vue-приложение обращается к endpoint по адресу:

```js
fetch('/bitrix-test/ajax/products.php')
```

Если проект запускается локально из корня через:

```bash
php -S localhost:8000
```

то для локальной разработки путь к endpoint можно заменить на:

```js
fetch('/ajax/products.php')
```

Также можно настроить proxy в `frontend/vite.config.js`:

```js
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  server: {
    proxy: {
      '/ajax': 'http://localhost:8000'
    }
  }
})
```

В этом случае во Vue можно использовать:

```js
fetch('/ajax/products.php')
```

---

## Структура проекта

```text
/
├── BitrixMock/
│   ├── CDBResult.php
│   ├── CIBlockElement.php
│   ├── CCatalogProduct.php
│   └── data.php
│
├── ajax/
│   ├── products.php
│   └── order.php
│
├── frontend/
│   ├── index.html
│   ├── package.json
│   ├── vite.config.js
│   └── src/
│       ├── App.vue
│       └── main.js
│
└── README.md
```

---

## Описание папок и файлов

### `BitrixMock/`

Папка содержит мок-классы, которые имитируют необходимые для задания классы 1С-Битрикс.

#### `BitrixMock/CDBResult.php`

Мок класса `CDBResult`.

Реализует метод:

```php
Fetch()
```

Метод последовательно возвращает элементы массива, имитируя поведение результата выборки в Битрикс.

---

#### `BitrixMock/CIBlockElement.php`

Мок класса `CIBlockElement`.

Реализует метод:

```php
CIBlockElement::GetList()
```

Метод возвращает объект `CDBResult` со списком тестовых товаров.

В endpoint товары запрашиваются так же, как это делалось бы в реальном Битрикс-окружении:

```php
$result = CIBlockElement::GetList(
    ['SORT' => 'ASC'],
    ['ACTIVE' => 'Y'],
    false,
    false,
    ['ID', 'NAME', 'PROPERTY_ARTICLE']
);
```

---

#### `BitrixMock/CCatalogProduct.php`

Мок класса `CCatalogProduct`.

Реализует метод:

```php
CCatalogProduct::GetByID($id)
```

Метод возвращает данные по товару, включая остаток на складе.

В endpoint остаток каждого товара запрашивается отдельно:

```php
$catalogProduct = CCatalogProduct::GetByID((int)$item['ID']);
```

---

#### `BitrixMock/data.php`

Файл с тестовыми данными товаров.

Каждый товар содержит:

- `ID` — идентификатор;
- `NAME` — название;
- `PROPERTY_ARTICLE_VALUE` — артикул;
- `PRICE` — цена;
- `QUANTITY` — остаток на складе.

---

### `ajax/`

Папка содержит PHP endpoints, с которыми взаимодействует frontend.

#### `ajax/products.php`

Endpoint для получения списка товаров.

Логика работы:

1. Подключает мок-классы.
2. Получает список товаров через `CIBlockElement::GetList()`.
3. Для каждого товара отдельно получает остаток через `CCatalogProduct::GetByID()`.
4. Собирает итоговый массив.
5. Возвращает JSON-ответ.

Пример успешного ответа:

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "article": "CHOC-001",
      "name": "Шоколад молочный 100 г",
      "price": 350,
      "quantity": 12
    }
  ]
}
```

Пример ответа с ошибкой:

```json
{
  "success": false,
  "message": "Ошибка при получении списка товаров"
}
```

---

#### `ajax/order.php`

Endpoint для обработки формы заказа.

Логика работы:

1. Получает JSON из тела запроса.
2. Проверяет выбранный товар.
3. Проверяет количество.
4. Проверяет, что количество не превышает остаток.
5. Возвращает JSON-ответ об успешном оформлении заказа или ошибке.

После успешного ответа frontend обновляет остаток товара в таблице без перезагрузки страницы.

---

### `frontend/`

Папка содержит Vue-приложение.

Frontend выполняет следующие действия:

1. При загрузке страницы отправляет запрос к `ajax/products.php`.
2. Показывает состояние загрузки.
3. Если произошла ошибка, показывает сообщение об ошибке.
4. Если данные получены успешно, отображает товары в таблице.
5. Подсвечивает строки, где остаток товара меньше или равен 3.
6. Отображает форму заказа.
7. Проверяет количество перед отправкой.
8. После успешной отправки заказа обновляет остаток в таблице без перезагрузки страницы.

---

## Как работает получение товаров

При открытии страницы Vue-компонент отправляет запрос к endpoint:

```js
fetch('/bitrix-test/ajax/products.php')
```

PHP endpoint подключает мок-классы:

```php
require_once __DIR__ . '/../BitrixMock/CDBResult.php';
require_once __DIR__ . '/../BitrixMock/CIBlockElement.php';
require_once __DIR__ . '/../BitrixMock/CCatalogProduct.php';
```

Затем получает товары через Bitrix-подобный API:

```php
$result = CIBlockElement::GetList(
    ['SORT' => 'ASC'],
    ['ACTIVE' => 'Y'],
    false,
    false,
    ['ID', 'NAME', 'PROPERTY_ARTICLE']
);
```

После этого endpoint перебирает результат через `Fetch()`:

```php
while ($item = $result->Fetch()) {
    // обработка товара
}
```

Для каждого товара отдельно запрашивается остаток:

```php
$catalogProduct = CCatalogProduct::GetByID((int)$item['ID']);
```

Итоговый список товаров возвращается frontend в формате JSON.

---

## Как работает форма заказа

Форма заказа расположена рядом со списком товаров.

Пользователь выбирает товар из выпадающего списка и указывает количество.

Перед отправкой frontend проверяет:

- выбран ли товар;
- количество больше нуля;
- количество не превышает текущий остаток.

Если проверка не пройдена, под полем количества выводится сообщение об ошибке.

Если данные корректны, frontend отправляет запрос в:

```text
/ajax/order.php
```

После успешного ответа:

- показывается сообщение об успешном оформлении заказа;
- остаток выбранного товара уменьшается в таблице;
- страница не перезагружается.

---

## Обработка ошибок

Все PHP endpoints возвращают ответы в едином JSON-формате.

При успешном выполнении:

```json
{
  "success": true,
  "data": []
}
```

При ошибке:

```json
{
  "success": false,
  "message": "Описание ошибки"
}
```

Это позволяет frontend не зависеть от PHP-ошибок, пустых страниц или HTML-ответов.

---

## Перенос на реальный Битрикс

Проект написан так, чтобы при переносе на реальный сайт 1С-Битрикс потребовалось минимальное изменение backend-кода.

Сейчас в endpoint подключаются мок-классы:

```php
require_once __DIR__ . '/../BitrixMock/CDBResult.php';
require_once __DIR__ . '/../BitrixMock/CIBlockElement.php';
require_once __DIR__ . '/../BitrixMock/CCatalogProduct.php';
```

На реальном сайте эти подключения нужно заменить на стандартный пролог Битрикс:

```php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
```

Также нужно подключить модули `iblock` и `catalog`:

```php
\Bitrix\Main\Loader::includeModule('iblock');
\Bitrix\Main\Loader::includeModule('catalog');
```

После этого логика получения товаров может остаться практически такой же:

```php
$result = CIBlockElement::GetList(
    ['SORT' => 'ASC'],
    [
        'IBLOCK_ID' => $catalogIblockId,
        'ACTIVE' => 'Y'
    ],
    false,
    false,
    ['ID', 'NAME', 'PROPERTY_ARTICLE']
);
```

Остатки товаров также будут получаться через стандартный класс Битрикс:

```php
$catalogProduct = CCatalogProduct::GetByID((int)$item['ID']);
```

---

## Что нужно настроить на реальном сайте

При переносе на настоящий 1С-Битрикс потребуется:

1. Заменить подключение мок-классов на подключение пролога Битрикс.
2. Подключить модули `iblock` и `catalog`.
3. Указать реальный `IBLOCK_ID` каталога.
4. Указать реальные коды свойств, например код свойства артикула.
5. При необходимости заменить тестовую цену на получение цены через реальные Bitrix API.
6. Разместить PHP endpoints в подходящей директории сайта, например `/ajax/`.
7. Обновить путь к endpoint во Vue-приложении.

---

## Особенности реализации

В рамках тестового задания реализованы только те методы Bitrix API, которые нужны для выполнения описанного сценария:

- `CIBlockElement::GetList()`
- `CCatalogProduct::GetByID()`
- `CDBResult::Fetch()`

Архитектура сделана так, чтобы backend-код был максимально похож на код для настоящего Битрикс-окружения. При переносе на реальный сайт основное изменение заключается в замене мок-подключений на стандартное подключение ядра Битрикс.

---

## Требования

Для локального запуска нужны:

- PHP 8.0 или выше;
- Node.js 18 или выше;
- npm.
