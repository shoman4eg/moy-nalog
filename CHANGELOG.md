<!--- BEGIN HEADER -->
# Changelog

Все заметные изменения в этом проекте будут задокументированы в этом файле.
<!--- END HEADER -->

## [1.1.0](https://github.com/shoman4eg/moy-nalog/compare/1.0.4...1.1.0) (2026-12-08)


### Добавлено

* исключения 403/404/500/прочие содержат тело ответа сервера ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))


### Исправлено

* AuthenticationPlugin не накапливает счётчики повторов в долгоживущих процессах ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))
* ClientConfigurator::setVersion() и setEndpoint() применяются после создания HTTP-клиента ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))
* createPhoneChallenge() обращается к /api/v2/auth/challenge/sms/start (раньше setVersion('v2') игнорировался) ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))
* income()-&gt;list(limit: null) возвращает до 100 записей вместо 1 ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))
* tax()-&gt;get() и tax()-&gt;history() бросают доменное исключение вместо TypeError ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))


### Производительность

* receipt() запрашивает профиль не более одного раза ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))


### Разработка

* AuthenticationPlugin::RETRY_LIMIT помечена deprecated ([5822377](https://github.com/shoman4eg/moy-nalog/commit/5822377e278b1af70506e8d56176e2cee94c3e8e))
* automate releases with release-please ([#62](https://github.com/shoman4eg/moy-nalog/issues/62)) ([ba9aa43](https://github.com/shoman4eg/moy-nalog/commit/ba9aa438558d8e85dd6d0998234adddeeeb83ef9))
* collect test coverage and upload it to Codecov ([#61](https://github.com/shoman4eg/moy-nalog/issues/61)) ([b8907aa](https://github.com/shoman4eg/moy-nalog/commit/b8907aa644bb292980cccf37cb89adf25cf53072))
* raise minimal guzzle/psr7 versions and bump php-cs-fixer ([#59](https://github.com/shoman4eg/moy-nalog/issues/59)) ([a4f2085](https://github.com/shoman4eg/moy-nalog/commit/a4f2085b170715cd13bb40a5a6bdec9d709882bf))
* run workflows on master and replace Scrutinizer badge ([#60](https://github.com/shoman4eg/moy-nalog/issues/60)) ([4b72f7d](https://github.com/shoman4eg/moy-nalog/commit/4b72f7d565b37c77c771546e919427908d4a5a6f))

## [1.0.4](https://github.com/shoman4eg/moy-nalog/compare/1.0.3...1.0.4) (2026-10-14)

> Технический релиз: только изменение ограничения зависимости, публичный API и поведение не затронуты — обновление безопасно для всех пользователей.

### Изменено
- Ограничение `brick/math` расширено до `^0.14.2 || ^0.15 || ^0.16 || ^0.17 || ^0.18 || ^0.19 || ^0.20 || ^1.0` — добавлена поддержка первого стабильного релиза `brick/math` 1.0.

## [1.0.3](https://github.com/shoman4eg/moy-nalog/compare/1.0.2...1.0.3) (2026-07-20)

> Технический релиз: только изменение ограничения зависимости, публичный API и поведение не затронуты — обновление безопасно для всех пользователей.

### Изменено
- Ограничение `brick/math` расширено до `^0.14.2 || ^0.15 || ^0.16 || ^0.17 || ^0.18` — совместимость с диапазоном версий 0.14–0.18.

## [1.0.2](https://github.com/shoman4eg/moy-nalog/compare/1.0.1...1.0.2) (2026-07-20)

> Технический релиз: только изменение ограничения зависимости, публичный API и поведение не затронуты — обновление безопасно для всех пользователей.

### Изменено
- `brick/math` понижен с `^0.18` до `^0.14` для более широкой совместимости.

## [1.0.1](https://github.com/shoman4eg/moy-nalog/compare/1.0.0...1.0.1) (2026-07-19)

> Технический релиз: только внутренние изменения, публичный API и поведение не затронуты — обновление безопасно для всех пользователей.

### Разработка
- Тестовый набор переведён с PHPUnit на [Testo](https://php-testo.github.io) (`composer test` теперь запускает `testo`, CI обновлён).
- Удалены зависимости и конфигурация PHPUnit; убран Infection.

## [1.0.0](https://github.com/shoman4eg/moy-nalog/compare/v0.7.0...1.0.0) (2026-07-19)

> ⚠️ Мажорный релиз с ломающими изменениями. См. [UPGRADE-0-1.md](UPGRADE-0-1.md).

### Ломающие изменения
- Минимальная версия PHP — **8.2** (было `>=7.4`).
- Классы `Enum\*` стали нативными PHP-перечислениями; метод `::all()` удалён (используйте `cases()`).
- Модели ответов и DTO стали `final readonly` с публичными свойствами — геттеры (`getX()`, `isCancelled()`, `getContent()` и т.п.) удалены, обращайтесь к свойствам напрямую.
- `Income::list()` и `Income::cancel()` принимают enum вместо строк; `create()` принимает `quantity` только как `float|int`.

### Добавлено
- Метод `invoice()->create()` — выставление счёта на оплату.
- Методы `taxpayer()->debts()` и `taxpayer()->bonus()`.
- Логирование HTTP-запросов через PSR-3 (`ClientConfigurator::setLogger()`).

### Изменено
- Статический анализ PHPStan поднят до **level 9**; гидратор моделей стал типобезопасным (generic).
- `brick/math` обновлён до `^0.18`.
- Убран Psalm, применён Rector (PHP 8.2 ruleset); матрица CI — PHP 8.2–8.4.

### Исправлено
- Устранён deprecation `brick/math` (передача `float` — приведение к строке).
- Приведены в порядок зависимости в `composer.json` (shadow/unused), обновлены dev-зависимости (устранены security-уязвимости в `guzzle`).

### Документация
- README актуализирован (invoice, logger, taxpayer, примеры с enum); добавлен `UPGRADE-0-1.md`; удалён устаревший `README.en.md`.

### Тесты
- Добавлены тесты для генераторов DeviceId, `ErrorHandler`, логгера и `taxpayer()`.

## [0.7.0](https://github.com/shoman4eg/moy-nalog/compare/v0.6.0...v0.7.0) (2026-01-21)

### Добавлено
- Метод `income()->list()` для получения списка чеков (#52).

### Документация
- Добавлена секция «Известные проблемы» в README.
- Добавлен `CONTRIBUTING.md` и community-стандарты репозитория (#48).

## [0.6.0](https://github.com/shoman4eg/moy-nalog/compare/v0.5.1...v0.6.0) (2025-12-28)

### Добавлено
- Добавлена стратегия для deviceId с возможностью передать свой id.

### Изменено
- Обновлены зависимости и внутренняя реализация некоторых компонентов.

### Исправлено
- Исправлены найденные ошибки и улучшена устойчивость к изменению API сервиса «Мой Налог».

## [0.5.1](https://github.com/shoman4eg/moy-nalog/compare/v0.5.0...v0.5.1) (2025-05-21)

### Исправлено
- Убран лишний заголовок для запросов.

## [0.5.0](https://github.com/shoman4eg/moy-nalog/compare/v0.4.4...v0.5.0) (2024-07-24)

### Добавлено
- Добавлены новые методы для просмотра платежей и начисленных налогов.

## [0.4.4](https://github.com/shoman4eg/moy-nalog/compare/v0.4.3...v0.4.4) (2024-07-24)

### Изменено
- Удалено использование устаревших (deprecated) методов.
- Обновлён код-стайл.
- Повышен уровень psalm.

## [0.4.3](https://github.com/shoman4eg/moy-nalog/compare/v0.4.2...v0.4.3) (2024-07-22)

### Изменено
- Обновлена минимальная версия `http-client-discovery` для поддержки `symfony/http-client`.

## [0.4.2](https://github.com/shoman4eg/moy-nalog/compare/v0.4.1...v0.4.2) (2023-05-27)

### Изменено
* Исправлена ошибка при установке минимальных версий зависимостей #29
* Исправлены ошибки безопасности #29
* Обновлены версии зависимостей #29

## [0.4.1](https://github.com/shoman4eg/moy-nalog/compare/v0.4.0...v0.4.1) (2023-05-21)

### Изменено
* Улучшена поддержка PHP 8.2 #28
* Добавлен возвращаемый тип к `DateTime::jsonSerialize()` #28

## [0.4.0](https://github.com/shoman4eg/moy-nalog/compare/v0.3.1...v0.4.0) (2022-11-27)

### Добавлено
* Добавлена аутентификация по номеру телефона и СМС #23

### Изменено
* Добавлен `struct_types=1`
* Добавлен `final` к некоторым классам
* Исправлены ошибки psalm и phpstan
* Улучшен код-стайл

### Документация
* Документация переведена на русский язык #26
* Добавлена документация на английском

## [0.3.1](https://github.com/shoman4eg/moy-nalog/compare/v0.3.0...v0.3.1) (2022-05-29)

### Добавлено
* Добавлено выбрасывание `UnauthorizedException`, если сервер отвечает статусом 401 #19

### Документация
* Обновлён README с описанием исключения
* Добавлена ссылка на пожертвования

---

## [0.3.0](https://github.com/shoman4eg/moy-nalog/compare/v0.2.3...v0.3.0) (2022-05-15)

### Добавлено
* Добавлен новый метод для создания дохода с несколькими позициями #14

### Документация
* Обновлён README с описанием нового метода для дохода

---

## [0.2.3](https://github.com/shoman4eg/moy-nalog/compare/v0.2.2...v0.2.3) (2022-04-11)

### Изменено
* Изменены `use`-директивы для предотвращения конфликтов имён классов
* Обновлён README

---

## [0.2.2](https://github.com/shoman4eg/moy-nalog/compare/v0.2.1...v0.2.2) (2022-04-11)

### Изменено
* Удалены неиспользуемые файлы
* Исправлена версия в `composer.json`
* Обновлён `.gitattributes`

---

## [0.2.1](https://github.com/shoman4eg/moy-nalog/compare/v0.2.0...v0.2.1) (2022-04-11)

### Документация
* Исправлена документация для метода отмены дохода
* Исправлена ошибка в документации #9

### Изменено
* Тип `email` может быть `nullable` #10
* Исправлена ссылка для печати чека (`Receipt print url`) #11

---

## [0.2.0](https://github.com/shoman4eg/moy-nalog/compare/v0.1.0...v0.2.0) (2022-04-09)

### Добавлено
* Добавлены методы для работы с типами платежей (`Payment type`)
* Добавлен метод отмены дохода
* Добавлен кастомный клиент для создания дохода
* Добавлен кастомный клиент для создания дохода (дублирующая запись в оригинале — можно убрать)

### Тесты
* Добавлены тесты
* Добавлен тест для API-клиента с кастомным access token
* Добавлен тест для создания дохода
* Добавлен тест валидации дохода
* Добавлен
