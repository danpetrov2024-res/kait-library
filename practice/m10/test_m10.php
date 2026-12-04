<?php
/** Автономные регрессионные проверки без подключения к реальной БД. */
date_default_timezone_set('Europe/Moscow');
define('FINE_PER_DAY', 10);
class Database
{
    public static $queries = [];
    public static $users = [];
    public static $loans = [];
    public static function fetchAll($sql, $params = [])
    {
        self::$queries[] = [$sql, $params];
        if (strpos($sql, 'FROM users') !== false) {
            return self::$users;
        }
        if (strpos($sql, 'FROM loans') !== false) {
            return array_values(array_filter(self::$loans, static function ($row) use ($params) {
                return $row['due_at'] < $params[0];
            }));
        }
        throw new RuntimeException('Unexpected SQL: ' . $sql);
    }
}
function format_date($date) { return date('d.m.Y', strtotime($date)); }
require __DIR__ . '/../../src/ReportService.php';
function check($condition, $message)
{
    if (!$condition) { throw new RuntimeException('FAIL: ' . $message); }
    echo "PASS: $message\n";
}
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
Database::$users = [
    ['id' => 1, 'full_name' => 'Студент', 'category' => 'student', 'email' => 's@example.test', 'group_name' => 'Т1'],
    ['id' => 2, 'full_name' => 'Преподаватель', 'category' => 'teacher', 'email' => 't@example.test', 'group_name' => ''],
    ['id' => 3, 'full_name' => 'Без задолженности', 'category' => 'student', 'email' => 'n@example.test', 'group_name' => ''],
];
Database::$loans = [
    ['user_id' => 1, 'due_at' => $yesterday, 'inventory_number' => 'S-1', 'title' => 'PHP'],
    ['user_id' => 2, 'due_at' => $yesterday, 'inventory_number' => 'T-1', 'title' => 'SQL'],
    ['user_id' => 1, 'due_at' => $today, 'inventory_number' => 'S-2', 'title' => 'Not overdue'],
];
$rows = ReportService::debtors();
check(count($rows) === 2, 'no non-overdue readers');
check($rows[0]['total_fine'] === 10, 'student fine uses configured 10 RUB/day');
check($rows[1]['total_fine'] === 0, 'teacher fine equals zero');
check(count($rows[0]['books']) === 1 && $rows[0]['books'][0]['title'] === 'PHP', 'book details preserved');
check(count(Database::$queries) === 2, 'two SQL reads independent of reader count');
check(strpos(Database::$queries[1][0], 'JOIN copies') !== false, 'batch query fetches book details');
check(strpos(Database::$queries[1][0], 'l.due_at < ?') !== false, 'date is a SQL parameter');
Database::$queries = [];
$csv = ReportService::debtorsCsv();
check(strpos($csv, 'S-1') !== false && strpos($csv, 'T-1') !== false, 'CSV export preserved');
check(count(Database::$queries) === 2, 'CSV uses two SQL reads');
echo "ALL 9 CHECKS PASSED\n";
