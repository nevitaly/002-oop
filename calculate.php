<?php

require_once __DIR__ . '/exceptions.php';

function calculate($value): void
{
    if (is_int($value)) {
        throw new IntException();
    }

    if (is_float($value)) {
        throw new FloatException();
    }

    if (is_string($value)) {
        throw new StringException();
    }

    if (is_bool($value)) {
        throw new BoolException();
    }

    if (is_array($value)) {
        throw new ArrayException();
    }

    if (is_null($value)) {
        throw new NullException();
    }

    throw new InvalidArgumentException('Тип не поддерживается.');
}

foreach ([12, 3.14, '42', false, [1, 2], null] as $value) {
    try {
        calculate($value);
    } catch (IntException $e) {
        echo 'int — целое число', PHP_EOL;
    } catch (FloatException $e) {
        echo 'float — число с плавающей точкой', PHP_EOL;
    } catch (StringException $e) {
        echo 'string — строка', PHP_EOL;
    } catch (BoolException $e) {
        echo 'bool — логическое значение', PHP_EOL;
    } catch (ArrayException $e) {
        echo 'array — массив', PHP_EOL;
    } catch (NullException $e) {
        echo 'null — отсутствие значения', PHP_EOL;
    }
}
