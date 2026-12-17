<?php
// 1. Dữ liệu sinh viên (Mảng kết hợp lồng mảng chỉ mục)
// Bao gồm các trường hợp bình thường và các trường hợp biên (Edge cases)
$students = [
    [
        'name' => 'Alice Nguyen',
        'scores' => [85, 92, 78, 90] // Trường hợp thông thường
    ],
    [
        'name' => 'Bob Tran',
        'scores' => [100, 100, 100, 100] // Edge case: Toàn điểm 100 hoàn hảo
    ],
    [
        'name' => 'Charlie Le',
        'scores' => [0, 0, 0, 0] // Edge case: Toàn điểm 0
    ],
    [
        'name' => 'Diana Pham',
        'scores' => [75, 75, 75, 75] // Edge case: Tất cả các điểm giống nhau
    ],
    [
        'name' => 'Evan Hoang',
        'scores' => [90, 90, 90, 90] // Edge case: Điểm trung bình chạm mốc 90.0 -> A
    ],
    [
        'name' => 'Fiona Vu',
        'scores' => [62, 58, 70, 65] // Trường hợp điểm trung bình mức D
    ]
];

// 2. Các hàm xử lý (Custom Functions)

/**
 * Tính điểm trung bình của mảng điểm (Sử dụng vòng lặp for theo yêu cầu)
 */
function calculateAverage(array $scores): float {
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }
    
    $sum = 0;
    for ($i = 0; $i < $count; $i++) {
        $sum += $scores[$i];
    }
    
    return round($sum / $count, 1);
}

/**
 * Xếp loại học lực dựa trên điểm trung bình (Sử dụng if/elseif/else)
 */
function assignGrade(float $average): string {
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// 3. Xử lý dữ liệu cho từng sinh viên (Sử dụng foreach)
$results = [];
foreach ($students as $student) {
    $scores = $student['scores'];
    $avg = calculateAverage($scores);
    $grade = assignGrade($avg);
    
    $results[] = [
        'name'    => $student['name'],
        'scores'  => implode(', ', $scores), // Chuyển mảng điểm thành chuỗi để hiển thị
        'average' => $avg,
        'highest' => max($scores),
        'lowest'  => min($scores),
        'grade'   => $grade
    ];
}

// 4. Sắp xếp kết quả theo điểm trung bình giảm dần (Descending)
usort($results, function ($a, $b) {
    return $b['average'] <=> $a['average'];
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f7f6;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 85%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 14px;
        }
        td.name-col {
            text-align: left;
            font-weight: bold;
        }
        /* Tô màu xen kẽ các hàng */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tbody tr:hover {
            background-color: #f1f1f1;
        }
        /* Định dạng màu sắc cho từng mức điểm (Grade) */
        .grade-badge {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 4px;
            display: inline-block;
            min-width: 24px;
        }
        .grade-a { background-color: #d4edda; color: #155724; } /* Xanh lá */
        .grade-b { background-color: #cce5ff; color: #004085; } /* Xanh dương */
        .grade-c { background-color: #fff3cd; color: #856404; } /* Vàng */
        .grade-d { background-color: #ffe8cc; color: #8a4b08; } /* Cam */
        .grade-f { background-color: #f8d7da; color: #721c24; } /* Đỏ */
    </style>
</head>
<body>

    <h2>Student Grade Calculator Results</h2>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Name</th>
                <th>Scores</th>
                <th>Average</th>
                <th>Highest</th>
                <th>Lowest</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $rank = 1;
            foreach ($results as $row): 
                // Gán class CSS tương ứng với xếp loại
                $gradeClass = match($row['grade']) {
                    'A' => 'grade-a',
                    'B' => 'grade-b',
                    'C' => 'grade-c',
                    'D' => 'grade-d',
                    default => 'grade-f',
                };
            ?>
                <tr>
                    <td><?= $rank++ ?></td>
                    <td class="name-col"><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['scores']) ?></td>
                    <td><strong><?= number_format($row['average'], 1) ?></strong></td>
                    <td><?= $row['highest'] ?></td>
                    <td><?= $row['lowest'] ?></td>
                    <td>
                        <span class="grade-badge <?= $gradeClass ?>">
                            <?= $row['grade'] ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>