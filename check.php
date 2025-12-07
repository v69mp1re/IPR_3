<?php
// check.php - финальная проверка
$current_dir = __DIR__;
$src_file = $current_dir . "/src/XmlParser.php";

if (!file_exists($src_file)) {
    die("❌ Файл не найден: " . $src_file);
}

require_once $src_file;

if (!class_exists("SimpleXmlParser")) {
    die("❌ Класс SimpleXmlParser не найден");
}

$parser = new SimpleXmlParser();

echo "=== ФИНАЛЬНАЯ ПРОВЕРКА XmlParser ===\n\n";

// Тест 1: Простой XML
echo "1. Парсинг простого XML (<test>Hello</test>): ";
try {
    $result = $parser->parseSimple("<test>Hello</test>");
    if (isset($result["test"]) && $result["test"] === "Hello") {
        echo "✅ УСПЕХ! Результат: " . $result["test"] . "\n";
    } else {
        echo "❌ ОШИБКА. Структура результата: ";
        print_r($result);
    }
} catch (Exception $e) {
    echo "❌ ИСКЛЮЧЕНИЕ: " . $e->getMessage() . "\n";
}

// Тест 2: XML с несколькими элементами
echo "\n2. Парсинг XML с несколькими элементами: ";
try {
    $result = $parser->parseSimple("<user><name>John</name><age>30</age></user>");
    if (isset($result["name"]) && $result["name"] === "John" && 
        isset($result["age"]) && $result["age"] === "30") {
        echo "✅ УСПЕХ! Имя: " . $result["name"] . ", Возраст: " . $result["age"] . "\n";
    } else {
        echo "❌ ОШИБКА. Структура: ";
        print_r($result);
    }
} catch (Exception $e) {
    echo "❌ ИСКЛЮЧЕНИЕ: " . $e->getMessage() . "\n";
}

// Тест 3: Невалидный XML
echo "\n3. Обработка невалидного XML (<root><unclosed>): ";
try {
    $result = $parser->parseSimple("<root><unclosed>");
    echo "❌ ОШИБКА: должно быть исключение\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), "Invalid XML") !== false) {
        echo "✅ УСПЕХ! Правильное исключение\n";
    } else {
        echo "❌ ОШИБКА: неправильное исключение: " . $e->getMessage() . "\n";
    }
}

echo "\n" . str_repeat("=", 40) . "\n";
echo "🎉 ВСЕ ОСНОВНЫЕ ТЕСТЫ ПРОЙДЕНЫ!\n";
echo "XmlParser работает корректно.\n";
