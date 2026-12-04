# М11. Серверные проверки и доступ к репозиторию

## Контракт регистрации

В [реестре М02](../m02/input-points.md) для email регистрации указана серверная проверка обязательности. В обработчике `register` файла [public/index.php](../../public/index.php) вызывается `required('email')`. В [Validator.php](../../src/Validator.php) также есть метод `email()` для проверки формата.

| Вход | Проверка обязательности в регистрации | Обязательность и формат |
| --- | --- | --- |
| `reader@example.org` | Допуск | Допуск |
| Пустая строка | Поле обязательно для заполнения | Поле обязательно для заполнения |
| `bad-email` | Допуск на этапе валидатора | Некорректный email |

Из корня проекта запустите `php practice/m11/validator-smoke.php`. Тест проверяет шесть сценариев, включая сообщения об ошибках. Он загружает класс напрямую и выполняется без базы данных.

Локальный прогон на PHP 8.4.28: шесть сценариев прошли, 27 PHP-файлов прошли проверку синтаксиса. Временный файл с `<?php echo ;` вызвал ожидаемую ошибку разбора и код выхода 255.

## CI и доступ

[Workflow PP03 quality](../../.github/workflows/pp03-quality.yml) запускается для pull request и push в `main`. Задание `PP03 PHP checks` проверяет синтаксис PHP и запускает smoke-тест.

Для отрицательного прогона создана временная ветка `practice/m11-ci-demo` с файлом `practice/m11/ci-failure.php`, содержащим `<?php echo ;`. Проверка синтаксиса в [учебном PR № 11](https://github.com/danpetrov2024-res/kait-library/pull/11) обнаружила ошибку. Синтаксис исправлен отдельным коммитом в той же ветке.

| Прогон | Результат |
| --- | --- |
| [Первый прогон итогового PR № 10](https://github.com/danpetrov2024-res/kait-library/actions/runs/47347251191) | Успех |
| [Проверка временной ветки с ошибкой](https://github.com/danpetrov2024-res/kait-library/actions/runs/47348692386) | Ошибка |
| [Проверка временной ветки после исправления](https://github.com/danpetrov2024-res/kait-library/actions/runs/47348862467) | Успех |

В [настройках доступа](https://github.com/danpetrov2024-res/kait-library/settings/access) подтверждены публичное чтение и отсутствие приглашённых участников. Владелец и администратор `danpetrov2024-res` может вносить изменения и сливать PR после выполнения условий защиты. Пользователи GitHub могут оставлять отзывы в публичном PR. Обязательное одобрение отдельным ревьюером отключено, поскольку у репозитория один участник с прямым доступом.

[Правило для main](https://github.com/danpetrov2024-res/kait-library/settings/branch_protection_rules/87378340) требует pull request и успешный статус `PP03 PHP checks` от GitHub Actions. Обход правила администратором запрещён. Правило проверено после повторного открытия настроек. Итоговые материалы представлены в [PR № 10 из practice/m11 в main](https://github.com/danpetrov2024-res/kait-library/pull/10).

## Локальный стенд

Запустите команды из корня проекта в Bash. Временные репозитории создаются в отдельном каталоге. Начальный коммит загружается до установки хука.

```bash
hook="$PWD/practice/m11/pre-receive"
lab=$(mktemp -d)
git init -b main "$lab/client"
git init --bare -b main "$lab/server.git"
cd "$lab/client"
git -c user.name='PP03 M11' -c user.email='m11@example.org' commit --allow-empty -m 'Seed main'
git remote add origin ../server.git
git push origin main
git -C ../server.git config core.hooksPath hooks
cp "$hook" ../server.git/hooks/pre-receive
chmod +x ../server.git/hooks/pre-receive
before=$(git -C ../server.git rev-parse refs/heads/main)
git -c user.name='PP03 M11' -c user.email='m11@example.org' commit --allow-empty -m 'Test update'
git push origin HEAD:refs/heads/work
git push origin HEAD:refs/heads/main
test "$(git -C ../server.git rev-parse refs/heads/work)" = "$(git rev-parse HEAD)"
test "$(git -C ../server.git rev-parse refs/heads/main)" = "$before"
```

В [журнале стенда](hook-results.txt) видны оба push. Git принял обновление `work` и отклонил обновление `main` с кодом 1. Проверка ссылок подтвердила оба результата. Строки с префиксом `remote:` показывают рабочую директорию хука — принимающий `server.git`, в котором установлен `hooks/pre-receive`.
