<?php

class ReportService
{
    /**
     * Список должников: читатели с просроченными книгами и суммой штрафа.
     * Два запроса независимо от количества читателей и выдач.
     */
    public static function debtors()
    {
        $today = date('Y-m-d');
        $users = Database::fetchAll("SELECT * FROM users WHERE role = 'reader' ORDER BY full_name");
        $loans = Database::fetchAll(
            'SELECT l.user_id, l.due_at, c.inventory_number, b.title
             FROM loans l
             JOIN copies c ON c.id = l.copy_id
             JOIN books b ON b.id = c.book_id
             WHERE l.returned_at IS NULL AND l.due_at < ?
             ORDER BY l.user_id, l.id',
            [$today]
        );

        $byUser = [];
        $todayTs = strtotime($today);
        foreach ($loans as $loan) {
            $byUser[$loan['user_id']][] = $loan;
        }

        $result = [];
        foreach ($users as $user) {
            $overdueBooks = [];
            $totalFine = 0;
            foreach ($byUser[$user['id']] ?? [] as $loan) {
                $daysLate = (int)floor(($todayTs - strtotime($loan['due_at'])) / 86400);
                $fine = $user['category'] === 'student' ? $daysLate * FINE_PER_DAY : 0;
                $totalFine += $fine;
                $overdueBooks[] = [
                    'title' => $loan['title'],
                    'inventory_number' => $loan['inventory_number'],
                    'due_at' => $loan['due_at'],
                    'days_late' => $daysLate,
                    'fine' => $fine,
                ];
            }
            if ($overdueBooks) {
                $result[] = [
                    'user' => $user,
                    'books' => $overdueBooks,
                    'total_fine' => $totalFine,
                ];
            }
        }
        return $result;
    }

    /**
     * Выгрузка должников в CSV (открывается в Excel).
     */
    public static function debtorsCsv()
    {
        $rows = self::debtors();
        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ФИО', 'Email', 'Группа', 'Книга', 'Инв. номер', 'Срок', 'Дней просрочки', 'Штраф'], ';');
        foreach ($rows as $row) {
            foreach ($row['books'] as $b) {
                fputcsv($out, [
                    $row['user']['full_name'],
                    $row['user']['email'],
                    $row['user']['group_name'],
                    $b['title'],
                    $b['inventory_number'],
                    format_date($b['due_at']),
                    $b['days_late'],
                    $b['fine'],
                ], ';');
            }
        }
        rewind($out);
        return stream_get_contents($out);
    }

    public static function stats()
    {
        return [
            'books' => Database::fetchOne('SELECT COUNT(*) AS cnt FROM books')['cnt'],
            'copies' => Database::fetchOne('SELECT COUNT(*) AS cnt FROM copies')['cnt'],
            'readers' => Database::fetchOne("SELECT COUNT(*) AS cnt FROM users WHERE role = 'reader'")['cnt'],
            'active_loans' => Database::fetchOne('SELECT COUNT(*) AS cnt FROM loans WHERE returned_at IS NULL')['cnt'],
        ];
    }
}
