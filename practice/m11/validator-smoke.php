<?php

require_once __DIR__ . '/../../src/Validator.php';

$cases = [
    ['registration: valid email', 'reader@example.org', false, null],
    ['registration: empty email', '', false, 'Поле обязательно для заполнения'],
    ['registration: malformed non-empty email', 'bad-email', false, null],
    ['email format: valid email', 'reader@example.org', true, null],
    ['email format: empty email', '', true, 'Поле обязательно для заполнения'],
    ['email format: malformed email', 'bad-email', true, 'Некорректный email'],
];

foreach ($cases as [$label, $value, $checkFormat, $expectedError]) {
    $validator = new Validator(['email' => $value]);
    $validator->required('email');
    if ($checkFormat) {
        $validator->email('email');
    }

    $expectedErrors = $expectedError === null ? [] : ['email' => $expectedError];
    if ($validator->fails() !== ($expectedError !== null) || $validator->errors() !== $expectedErrors) {
        fwrite(STDERR, "FAIL: $label\n");
        exit(1);
    }

    echo "PASS: $label\n";
}
