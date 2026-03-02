<?php
$listings = [
    [
        'id' => 1,
        'title' => 'Web Developer',
        'description' => 'Build and maintain modern websites',
        'salary' => 40000,
        'location' => 'Bahay ni Kuya',
        'tags' => []
    ],
    [
        'id' => 2,
        'title' => 'UI/UX Designer',
        'description' => 'Design clean and user-friendly interfaces',
        'salary' => 35000,
        'location' => 'Bahay ni Harold',
        'tags' => ['Figma', 'UX', 'UI']
    ],
    [
        'id' => 3,
        'title' => 'Data Analyst',
        'description' => 'Analyze and interpret complex data sets',
        'salary' => 45000,
        'location' => 'Bahay ni Nestor',
        'tags' => ['SQL', 'Python', 'Excel']
    ],
    [
        'id' => 4,
        'title' => 'DevOps Engineer',
        'description' => 'Manage and optimize deployment pipelines',
        'salary' => 50000,
        'location' => 'Bahay ni Joseph',
        'tags' => ['Docker', 'CI/CD', 'AWS']
    ],
    [
        'id' => 5,
        'title' => 'Backend Developer',
        'description' => 'Develop and maintain server-side logic',
        'salary' => 48000,
        'location' => 'Bahay ni Juko',
        'tags' => ['PHP', 'Node.js', 'MySQL']
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Job Listings (TERNARY OPERATOR)</title>
</head>

<body class="bg-slate-100">

<header class="bg-slate-800 text-slate-100 p-4 shadow">
    <h1 class="text-2xl font-semibold">Job Listings (TERNARY OPERATOR)</h1>
</header>

<div class="p-4">

    <!-- LOOP THROUGH ALL JOB LISTINGS -->
    <?php foreach ($listings as $index): ?>

        <div class="mb-4">
            <div
                class="
                <?=
                    $index['id'] % 2 === 0
                        ? 'bg-blue-50 border border-blue-200'
                        : 'bg-indigo-50 border border-indigo-200'
                ?>
                rounded-xl shadow-sm p-5 transition-all duration-300 hover:shadow-md hover:-translate-y-[2px]">

                <!-- JOB TITLE -->
                <h2 class="text-xl font-semibold text-slate-800">
                    <?= $index['title'] ?>
                </h2>

                <!-- JOB DESCRIPTION -->
                <p class="text-slate-600 mt-2">
                    <?= $index['description'] ?>
                </p>

                <ul class="mt-4 space-y-2 text-slate-700">

                    <!-- SALARY -->
                    <li>
                        <strong class="text-slate-900">Salary:</strong>
                        <?= '₱' . number_format($index['salary']) ?>

                        <?=
                            $index['salary'] >= 50000
                                ? '<span class="bg-red-600 text-white px-2 py-1 rounded-full text-xs ml-2">Senior Level</span>'
                                : ($index['salary'] >= 45000
                                    ? '<span class="bg-yellow-500 text-white px-2 py-1 rounded-full text-xs ml-2">Mid Level</span>'
                                    : '<span class="bg-gray-500 text-white px-2 py-1 rounded-full text-xs ml-2">Junior Level</span>'
                                )
                        ?>
                    </li>

                    <!-- LOCATION -->
                    <li>
                        <strong class="text-slate-900">Location:</strong>
                        <?= $index['location'] ?>

                        <?=
                            $index['location'] === 'Bahay ni Nestor'
                                ? '<span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-blue-500 text-white border border-blue-700 ml-2">Remote</span>'
                                : '<span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-green-500 text-white border border-green-700 ml-2">On-site</span>'
                        ?>
                    </li>

                    <!-- TAGS -->
                    <li>
                        <?=
                            !empty($index['tags'])
                                ? '<strong class="text-slate-900">Tags:</strong> 
                                   <span class="text-slate-600">' . implode(', ', $index['tags']) . '</span>'
                                : '<span class="text-slate-400 italic">No tags available</span>'
                        ?>
                    </li>

                </ul>

            </div>
        </div>

    <?php endforeach; ?>

</div>

</body>
</html>