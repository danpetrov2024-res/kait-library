# ПП.03. Итоговый указатель М01–М13

Петров Даниэль Дмитриевич, ИСПО332. Проект «Библиотека КАИТ».

| Модуль | Результат | Доказательство | PR к main |
| --- | --- | --- | --- |
| М01 | Подготовлены сценарии установки и сбора статистики | [Файлы](https://github.com/danpetrov2024-res/kait-library/tree/practice/m01/practice/m01) | PR отсутствует |
| М02 | DFD регистрации и бронирования, реестр входов | [Реестр](../m02/input-points.md), [трассировка](../m02/trace.md) | [№1](https://github.com/danpetrov2024-res/kait-library/pull/1), влит |
| М03 | Замеры до и после форматирования в IDE | [Метрики](https://github.com/danpetrov2024-res/kait-library/blob/practice/m03/practice/m03/metrics.md) | PR отсутствует |
| М04 | Стандарты кода и профили IDE | [Отчёт](https://github.com/danpetrov2024-res/kait-library/blob/practice/m04/practice/m04/README.md) | [№2](https://github.com/danpetrov2024-res/kait-library/pull/2), открыт |
| М05 | Сопоставлены офисные пакеты и экспорт | [Сравнение](https://github.com/danpetrov2024-res/kait-library/blob/practice/m05/practice/m05/comparison.md) | PR отсутствует |
| М06 | Сравнение браузеров, выявлено переполнение таблицы при 375 px | [Матрица](../m06/compat-matrix.md) | [№3](https://github.com/danpetrov2024-res/kait-library/pull/3), влит |
| М07 | Видео дефекта и стандарт видео-багрепорта | [Стандарт](../m07/video-standard.md), [видео](../m07/demo.mp4) | [№4](https://github.com/danpetrov2024-res/kait-library/pull/4), влит |
| М08 | Модель возврата книги и 5/5 характеризационных проверок | [Алгоритм](../m08/algorithm.md), [сценарии](../m08/characterization.md) | [№5](https://github.com/danpetrov2024-res/kait-library/pull/5), влит |
| М09 | Рефакторинг, самостоятельное ревью и регрессия возврата | [Ревью](https://github.com/danpetrov2024-res/kait-library/blob/practice/m09/practice/m09/review.md), [регрессия](https://github.com/danpetrov2024-res/kait-library/blob/practice/m09/practice/m09/regression.md) | [№7](https://github.com/danpetrov2024-res/kait-library/pull/7), открыт |
| М10 | Ставка штрафа 10 ₽, пакетные выборки, отключение debug | [Журнал](https://github.com/danpetrov2024-res/kait-library/blob/practice/m10/practice/m10/fix-log.md), [измерения](https://github.com/danpetrov2024-res/kait-library/blob/practice/m10/practice/m10/performance.md) | [№8](https://github.com/danpetrov2024-res/kait-library/pull/8), открыт |
| М11 | Контракт регистрации, положительные и отрицательные прогоны CI | [Контракт](https://github.com/danpetrov2024-res/kait-library/blob/practice/m11/practice/m11/ci.md) | [№10](https://github.com/danpetrov2024-res/kait-library/pull/10), открыт |
| М12 | Инспекция отчёта о должниках и регламент | [Журнал](https://github.com/danpetrov2024-res/kait-library/blob/practice/m12/practice/m12/defects.md), [регламент](https://github.com/danpetrov2024-res/kait-library/blob/practice/m12/practice/m12/procedure.md) | [№12](https://github.com/danpetrov2024-res/kait-library/pull/12), открыт |
| М13 | Проверка ФИО, 8/8 браузерных сценариев и проверка хука | [Форма](client-validation.md), [хук](hook-check.md) | [PR ветки](https://github.com/danpetrov2024-res/kait-library/pulls?q=is%3Apr+head%3Apractice%2Fm13+base%3Amain) |

## Демонстрация

1. М08. По диаграмме возврата показать сценарии с просрочкой и без, затем открыть протокол проверок.
2. М09. Показать выделение расчёта штрафа, результаты ревью и регрессии. CCN метода снизилась с 6 до 4, NLOC — с 30 до 24.
3. М10 и М12. Сравнить ставку отчёта на main и в PR №8, показать замену 15 ₽ на 10 ₽ и две пакетные выборки. Журнал М12 содержит статическую сверку, групповой отзыв пока не подтверждён.
4. М11 и М13. Сопоставить серверное правило с блокировкой ФИО из пробелов и допуском корректной формы. Показать отклонённый и исправленный коммиты, затем синтаксический этап и smoke-тест CI.
