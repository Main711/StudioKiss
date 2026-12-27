# StudioKiss — проверка работоспособности

Среда: WordPress Playground CLI 3.1.71, WordPress 6.8, PHP 8.3, SQLite, Node.js 24, Chromium (Playwright), Linux.

Результат: **74 проверочных утверждения пройдены**, код завершения 0. Создание заявки и изменение её статуса проверены через реальный HTTP-интерфейс и административную панель WordPress; наличие записи с приватным статусом и сохранённый статус подтверждены дополнительно чтением локальной базы.

Проверены:
- 7 основных страниц, главное меню, 3 карточки услуг и 3 зала на главной;
- переключение и пауза обеих каруселей;
- 12 доступных изображений галереи, просмотр и переключение фотографий;
- фильтр категорий и пагинация услуг, карточки услуг/залов, предвыбор мероприятия в форме;
- отсутствие горизонтального переполнения 7 страниц при 375, 768 и 1366 px, кнопка меню и закрытие клавишей Escape;
- серверное отклонение неверной даты и nonce, успешная отправка гостевой формы;
- недоступность заявок через стандартный публичный REST-маршрут;
- список заявок и детали, изменение статуса в админ-панели;
- отсутствие ошибок JavaScript и HTTP-ошибок загрузки CSS/JS/изображений во время прогона.

Превью темы screenshot.png (1200 × 900) создано из реально открытой страницы WordPress.

Не проверялись отдельно: Windows BAT, WordPress на MySQL/MariaDB, внешняя отправка email (не реализована), фактическая доставка обращений или доступность зала на выбранную дату. Проверки не являются полным аудитом безопасности. 

## Повторный запуск
Установите Python, Playwright и Chromium:
```bash
pip install playwright
python -m playwright install chromium
```

Запустите локальный WordPress (с отключённым автологином для проверки гостевой формы):
```bash
npx wp-playground-cli start --path ./studiokiss --wp 6.8 --php 8.3 --port 9400 --skip-browser --login=false
python tests/browser_smoke.py http://127.0.0.1:9400 --admin-password password
```

Для стандартного WordPress с другой конфигурацией смените URL и пароль; административный этап рассчитан на пользователя admin. При повторном запуске создаётся новая заявка с условными данными. Удалите её после проверки. Существующую рабочую базу для теста не используйте.

## Протокол

```text
PASS: HTTP 200 /
PASS: main heading /
PASS: seven navigation entries
PASS: three homepage services
PASS: three homepage studios
PASS: home gallery banner
PASS: [data-carousel][data-gallery] next slide
PASS: [data-carousel][data-gallery] previous slide
PASS: [data-carousel][data-gallery] pause
PASS: .room-carousel next slide
PASS: .room-carousel previous slide
PASS: .room-carousel pause
PASS: HTTP 200 /about/
PASS: main heading /about/
PASS: about description
PASS: HTTP 200 /gallery/
PASS: main heading /gallery/
PASS: 12 gallery photos
PASS: all gallery photographs loaded
PASS: lightbox opens
PASS: lightbox next
PASS: lightbox closes
PASS: HTTP 200 /services/
PASS: main heading /services/
PASS: services page 1
PASS: services page 2
PASS: category filter
PASS: service detail with price
PASS: service preselected in form
PASS: HTTP 200 /studios/
PASS: main heading /studios/
PASS: three studio rooms
PASS: room detail with price
PASS: studio preselected in form
PASS: HTTP 200 /contacts/
PASS: main heading /contacts/
PASS: contact details
PASS: no overflow 375px /
PASS: no overflow 375px /services/
PASS: no overflow 375px /gallery/
PASS: no overflow 375px /booking/
PASS: no overflow 375px /studios/
PASS: no overflow 375px /about/
PASS: no overflow 375px /contacts/
PASS: open navigation 375px
PASS: close navigation 375px
PASS: no overflow 768px /
PASS: no overflow 768px /services/
PASS: no overflow 768px /gallery/
PASS: no overflow 768px /booking/
PASS: no overflow 768px /studios/
PASS: no overflow 768px /about/
PASS: no overflow 768px /contacts/
PASS: open navigation 768px
PASS: close navigation 768px
PASS: no overflow 1366px /
PASS: no overflow 1366px /services/
PASS: no overflow 1366px /gallery/
PASS: no overflow 1366px /booking/
PASS: no overflow 1366px /studios/
PASS: no overflow 1366px /about/
PASS: no overflow 1366px /contacts/
PASS: HTTP 200 /booking/
PASS: main heading /booking/
PASS: all bookable events
PASS: server rejects past date
PASS: server rejects bad nonce
PASS: guest booking submitted
PASS: bookings not exposed in REST
PASS: admin booking list
PASS: booking saved and shown in admin
PASS: booking detail in admin
PASS: booking status persisted
PASS: no failed assets or JavaScript errors: []
```
