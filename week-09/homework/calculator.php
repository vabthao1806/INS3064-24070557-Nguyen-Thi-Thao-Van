<?php
/**
 * Student Name: Nguyen Thi Thao Van
 * Student ID:   24070557
 * Assignment:   Homework 09 - Robust Calculator with Error Handling & Logging
 * Date:         2026-12-07
 */

error_reporting(E_ALL);
session_start();

// ============================================================================
// 1. CUSTOM EXCEPTION CLASSES
// ============================================================================
class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

// ============================================================================
// 2. HELPER FUNCTION FOR ERROR LOGGING
// ============================================================================
function logCalculatorError(string $exceptionType, string $message, string $rawInput): void
{
    $logFile = __DIR__ . '/calculator_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

    // Format: [YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: user_ip
    $logEntry = sprintf(
        "[%s] %s: %s | Input: \"%s\" | IP: %s%s",
        $timestamp,
        $exceptionType,
        $message,
        $rawInput,
        $ip,
        PHP_EOL
    );

    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// ============================================================================
// 3. INITIALIZE STATE & SESSION HISTORY
// ============================================================================
if (!isset($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

$num1Input    = '';
$operator     = '+';
$num2Input    = '';
$resultBanner = null; // ['type' => 'success'|'error'|'warning', 'title' => ..., 'message' => ...]

$allowedOperators = ['+', '-', '*', '/', '%', '**'];

// ============================================================================
// 4. FORM SUBMISSION HANDLING
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Clear History action
    if (isset($_POST['clear_history'])) {
        $_SESSION['calc_history'] = [];
        $resultBanner = [
            'type'    => 'warning',
            'title'   => 'History Cleared',
            'message' => 'All previous calculation records have been removed from your session.'
        ];
    } elseif (isset($_POST['calculate'])) {
        // Retrieve raw inputs for sticky form & logging
        $num1Input = trim((string)($_POST['num1'] ?? ''));
        $operator  = trim((string)($_POST['operator'] ?? ''));
        $num2Input = trim((string)($_POST['num2'] ?? ''));
        $rawInputSummary = "{$num1Input} {$operator} {$num2Input}";

        try {
            // Step 1: Validate numeric inputs
            if ($num1Input === '' || $num2Input === '' || !is_numeric($num1Input) || !is_numeric($num2Input)) {
                throw new InvalidInputException(
                    "Both operands must be valid numbers. Please enter numeric values (e.g., 10 or 3.5)."
                );
            }

            // Step 2: Validate operator
            if (!in_array($operator, $allowedOperators, true)) {
                throw new InvalidOperatorException(
                    "Unsupported operator '{$operator}'. Please select one of: +, -, *, /, %, **."
                );
            }

            $a = (float)$num1Input;
            $b = (float)$num2Input;

            // Step 3: Check division / modulo by zero
            if (($operator === '/' || $operator === '%') && $b == 0.0) {
                $opName = ($operator === '/') ? 'Division' : 'Modulo';
                throw new DivisionByZeroException(
                    "{$opName} by zero is undefined. Please enter a non-zero second number."
                );
            }

            // Step 4: Perform arithmetic calculation
            $rawResult = match ($operator) {
                '+'  => $a + $b,
                '-'  => $a - $b,
                '*'  => $a * $b,
                '/'  => $a / $b,
                '%'  => fmod($a, $b),
                '**' => $a ** $b,
            };

            // Step 5: Check for numeric overflow (INF or NAN)
            if (is_infinite($rawResult) || is_nan($rawResult)) {
                throw new OverflowException(
                    "The calculation result exceeds PHP's maximum numeric limit (overflow). Please use smaller numbers."
                );
            }

            // Step 6: Format output (4 decimals for division; integer/clean format for others)
            if ($operator === '/') {
                $formattedResult = number_format($rawResult, 4, '.', '');
            } else {
                // Display as integer if whole number, otherwise clean decimal
                $formattedResult = (floor($rawResult) == $rawResult)
                    ? (string)(int)$rawResult
                    : rtrim(rtrim(number_format($rawResult, 4, '.', ''), '0'), '.');
            }

            $expression = "{$num1Input} {$operator} {$num2Input}";

            // Store in session history
            $_SESSION['calc_history'][] = [
                'expression' => $expression,
                'result'     => $formattedResult,
                'timestamp'  => date('Y-m-d H:i:s')
            ];

            $resultBanner = [
                'type'    => 'success',
                'title'   => 'Calculation Result',
                'message' => "{$expression} = <strong>{$formattedResult}</strong>"
            ];

        } catch (InvalidInputException $e) {
            logCalculatorError('InvalidInputException', $e->getMessage(), $rawInputSummary);
            $resultBanner = [
                'type'    => 'error',
                'title'   => 'Invalid Input Error',
                'message' => htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            ];
        } catch (InvalidOperatorException $e) {
            logCalculatorError('InvalidOperatorException', $e->getMessage(), $rawInputSummary);
            $resultBanner = [
                'type'    => 'error',
                'title'   => 'Invalid Operator Error',
                'message' => htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            ];
        } catch (DivisionByZeroException $e) {
            logCalculatorError('DivisionByZeroException', $e->getMessage(), $rawInputSummary);
            $resultBanner = [
                'type'    => 'error',
                'title'   => 'Division by Zero Error',
                'message' => htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            ];
        } catch (OverflowException $e) {
            logCalculatorError('OverflowException', $e->getMessage(), $rawInputSummary);
            $resultBanner = [
                'type'    => 'error',
                'title'   => 'Numeric Overflow Error',
                'message' => htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            ];
        } catch (Throwable $e) {
            // Generic catch-all block for any unexpected errors
            logCalculatorError(get_class($e), $e->getMessage(), $rawInputSummary);
            $resultBanner = [
                'type'    => 'error',
                'title'   => 'Unexpected Error',
                'message' => 'An unexpected error occurred while processing your calculation. Please try again.'
            ];
        }
    }
}

// Reverse history so most recent calculations appear first
$reversedHistory = array_reverse($_SESSION['calc_history']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robust PHP Calculator — Homework 09</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 30px 15px;
        }
        .container {
            max-width: 680px;
            margin: 0 auto;
            background: #fff;
            padding: 28px 32px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
            font-size: 24px;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 12px;
        }
        .calc-grid {
            display: grid;
            grid-template-columns: 1fr 140px 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }
        @media (max-width: 560px) {
            .calc-grid { grid-template-columns: 1fr; }
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
            color: #475569;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 16px;
        }
        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        button {
            padding: 10px 20px;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary { background-color: #2563eb; color: #fff; }
        .btn-primary:hover { background-color: #1d4ed8; }
        .btn-secondary { background-color: #e2e8f0; color: #334155; }
        .btn-secondary:hover { background-color: #cbd5e1; }

        /* Alert Boxes: Green = Success, Red = Error, Yellow = Warning */
        .alert {
            margin-top: 20px;
            padding: 14px 18px;
            border-radius: 6px;
            border-left: 5px solid;
            font-size: 15px;
        }
        .alert-title { font-weight: 700; margin-bottom: 4px; display: block; }
        .alert-success {
            background-color: #ecfdf5;
            border-color: #10b981;
            color: #065f46;
        }
        .alert-error {
            background-color: #fef2f2;
            border-color: #ef4444;
            color: #991b1b;
        }
        .alert-warning {
            background-color: #fffbeb;
            border-color: #f59e0b;
            color: #92400e;
        }

        /* History Table */
        h2 {
            margin-top: 30px;
            font-size: 18px;
            color: #1e293b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }
        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
        }
        .empty-history {
            color: #64748b;
            font-style: italic;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Robust PHP Calculator</h1>

    <form method="POST" action="">
        <div class="calc-grid">
            <div>
                <label for="num1">First Number</label>
                <input type="text" id="num1" name="num1" placeholder="e.g., 10"
                       value="<?= htmlspecialchars($num1Input, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div>
                <label for="operator">Operator</label>
                <select id="operator" name="operator">
                    <option value="+"  <?= $operator === '+'  ? 'selected' : '' ?>>+ (Add)</option>
                    <option value="-"  <?= $operator === '-'  ? 'selected' : '' ?>>- (Subtract)</option>
                    <option value="*"  <?= $operator === '*'  ? 'selected' : '' ?>>* (Multiply)</option>
                    <option value="/"  <?= $operator === '/'  ? 'selected' : '' ?>>/ (Divide)</option>
                    <option value="%"  <?= $operator === '%'  ? 'selected' : '' ?>>% (Modulo)</option>
                    <option value="**" <?= $operator === '**' ? 'selected' : '' ?>>** (Power)</option>
                </select>
            </div>

            <div>
                <label for="num2">Second Number</label>
                <input type="text" id="num2" name="num2" placeholder="e.g., 3"
                       value="<?= htmlspecialchars($num2Input, ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>

        <div class="btn-group">
            <button type="submit" name="calculate" class="btn-primary">Calculate</button>
            <button type="submit" name="clear_history" class="btn-secondary">Clear History</button>
        </div>
    </form>

    <?php if ($resultBanner !== null): ?>
        <div class="alert alert-<?= htmlspecialchars($resultBanner['type'], ENT_QUOTES, 'UTF-8') ?>">
            <span class="alert-title"><?= htmlspecialchars($resultBanner['title'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= $resultBanner['message'] ?></span>
        </div>
    <?php endif; ?>

    <h2>Calculation History (Session)</h2>
    <?php if (empty($reversedHistory)): ?>
        <p class="empty-history">No calculations recorded in this session yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Expression</th>
                    <th>Result</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reversedHistory as $index => $item): ?>
                    <tr>
                        <td><?= count($reversedHistory) - $index ?></td>
                        <td><?= htmlspecialchars($item['expression'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><strong><?= htmlspecialchars($item['result'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td><?= htmlspecialchars($item['timestamp'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>