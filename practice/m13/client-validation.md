# М13. Проверка ФИО при регистрации

[Реестр М02](../m02/input-points.md) описывает входы регистрации. Дополнительно проверено поле ФИО в [шаблоне](../../templates/register.php). При POST [обработчик](../../public/index.php#L38-L52) вызывает [Validator::required](../../src/Validator.php#L16-L22), который отклоняет пустую строку после PHP trim(). HTML required отклоняет пустой ввод, а pattern требует хотя бы один символ, который сохраняется после trim(). Одного значащего символа достаточно по серверному правилу. [Контракт М11](https://github.com/danpetrov2024-res/kait-library/blob/practice/m11/practice/m11/ci.md) описывает ту же проверку обязательности для email.

## Прогон 06.12.2026

Движки из [М06](../m06/compat-matrix.md) проверены в Chromium 156.0.8078.79 и Firefox ESR 153.5.1 (Linux, headless, PHP 8.4.27). Загружалась реальная форма. После нажатия кнопки фиксировались состояние поля, submit и HTTP POST. Тестовый POST-обработчик вызвал Validator и вернул POST OK без записи в MySQL. Остальные обязательные поля заполнены допустимыми тестовыми значениями.

| Случай | ФИО | Ожидание | Chromium | Firefox ESR |
| --- | --- | --- | --- | --- |
| CV-01 | Пусто | Поле обязательно, 0 POST | PASS, valueMissing, 0 POST | PASS, valueMissing, 0 POST |
| CV-02 | Три пробела | pattern отклоняет ввод, 0 POST | PASS, patternMismatch, 0 POST | PASS, patternMismatch, 0 POST |
| CV-03 | Я | Один значащий символ, 1 POST | PASS, POST OK | PASS, POST OK |
| CV-04 | Анна Петрова с пробелами по краям | 1 POST | PASS, POST OK | PASS, POST OK |

Кнопка доступна во всех строках. В первых двух случаях срабатывает invalid на поле ФИО. Для ручного повтора откройте регистрацию, заполните email и пароль тестовыми значениями и наблюдайте POST на вкладке Network. Запись читателя в MySQL в этот прогон не входила.
