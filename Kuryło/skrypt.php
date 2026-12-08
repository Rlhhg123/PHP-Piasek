<?php
$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$lowerValue = isset($_POST['dolny_zakres']) && is_string($_POST['dolny_zakres']) ? trim($_POST['dolny_zakres']) : '';
$upperValue = isset($_POST['gorny_zakres']) && is_string($_POST['gorny_zakres']) ? trim($_POST['gorny_zakres']) : '';
$divisorValue = isset($_POST['dzielnik']) && is_string($_POST['dzielnik']) ? trim($_POST['dzielnik']) : '';
$lower = filter_var($lowerValue, FILTER_VALIDATE_INT);
$upper = filter_var($upperValue, FILTER_VALIDATE_INT);
$divisor = filter_var($divisorValue, FILTER_VALIDATE_INT);

if ($submitted) {
    if ($lowerValue === '' || $lower === false) {
        $errors[] = 'Podaj dolny zakres jako liczbę całkowitą.';
    }

    if ($upperValue === '' || $upper === false) {
        $errors[] = 'Podaj górny zakres jako liczbę całkowitą.';
    }

    if ($divisorValue === '' || $divisor === false || $divisor === 0) {
        $errors[] = 'Podaj dzielnik będący niezerową liczbą całkowitą.';
    }

    if ($lower !== false && $upper !== false && $lower > $upper) {
        $errors[] = 'Dolny zakres nie może być większy od górnego.';
    }
}

$matchingNumbers = [];
if ($submitted && count($errors) === 0) {
    if ($divisor === PHP_INT_MIN) {
        if ($lower <= PHP_INT_MIN && $upper >= PHP_INT_MIN) {
            $matchingNumbers[] = PHP_INT_MIN;
        }
        if ($lower <= 0 && $upper >= 0) {
            $matchingNumbers[] = 0;
        }
    } else {
        $step = abs($divisor);
        $remainder = $lower % $divisor;

        if ($remainder === 0) {
            $offset = 0;
        } elseif ($remainder < 0) {
            $offset = -$remainder;
        } elseif ($divisor > 0) {
            $offset = $divisor - $remainder;
        } else {
            $offset = -($divisor + $remainder);
        }

        if ($lower <= PHP_INT_MAX - $offset) {
            $number = $lower + $offset;

            while ($number <= $upper) {
                $matchingNumbers[] = $number;
                if ($number > PHP_INT_MAX - $step) {
                    break;
                }
                $number += $step;
            }
        }
    }
}

$hasValidSubmission = $submitted && count($errors) === 0;
$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liczby podzielne w zakresie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <header class="header">
            <div class="heading">Paweł Kuryło</div>
            <div class="school-mark" aria-label="Zespół Szkół">
                <img src="logo.png" alt="Logo szkoły">
            </div>
        </header>

        <section class="content">
            <form class="form-panel" method="post">
                <fieldset class="number-fields">
                    <legend>Liczby</legend>
                    <div class="field">
                        <label for="dolny_zakres">Dolny zakres</label>
                        <input id="dolny_zakres" name="dolny_zakres" type="number" step="1" value="<?= $escape($lowerValue) ?>" required>
                    </div>
                    <div class="field">
                        <label for="gorny_zakres">Górny zakres</label>
                        <input id="gorny_zakres" name="gorny_zakres" type="number" step="1" value="<?= $escape($upperValue) ?>" required>
                    </div>
                    <div class="field">
                        <label for="dzielnik">Dzielnik</label>
                        <input id="dzielnik" name="dzielnik" type="number" step="1" value="<?= $escape($divisorValue) ?>" required>
                    </div>
                </fieldset>
                <button class="submit-button" type="submit">Wyślij</button>
            </form>

            <section class="customer-panel" aria-live="polite">
                <h2>Wynik</h2>
                <?php if ($hasValidSubmission): ?>
                    <?php if (count($matchingNumbers) > 0): ?>
                        <p class="result-values"><?= $escape(implode(', ', $matchingNumbers)) ?></p>
                    <?php else: ?>
                        <p>Brak liczb podzielnych przez <?= $escape($divisor) ?> w podanym zakresie.</p>
                    <?php endif; ?>
                <?php elseif ($submitted): ?>
                    <ul class="errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $escape($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </section>

        <footer class="footer">Stopka</footer>
    </main>
</body>
</html>