<?php

$root = dirname(__DIR__);
$testDirectory = $root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Test' .
	DIRECTORY_SEPARATOR . 'Case';

if (!is_dir($testDirectory)) {
	fwrite(STDERR, "Test directory not found: " . $testDirectory . PHP_EOL);
	exit(1);
}

$iterator = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator($testDirectory, FilesystemIterator::SKIP_DOTS)
);
$testCases = array();
foreach ($iterator as $file) {
	if (!$file->isFile() || substr($file->getFilename(), -8) !== 'Test.php') {
		continue;
	}

	$relativePath = substr($file->getPathname(), strlen($testDirectory) + 1);
	$testCase = substr($relativePath, 0, -8);
	$testCases[] = str_replace(DIRECTORY_SEPARATOR, '/', $testCase);
}

sort($testCases, SORT_STRING);
if (empty($testCases)) {
	fwrite(STDERR, "No CakePHP test cases found in " . $testDirectory . PHP_EOL);
	exit(1);
}

$filter = isset($argv[1]) ? $argv[1] : null;
$cakeCli = $root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Console' .
	DIRECTORY_SEPARATOR . 'cake.php';
$runCount = 0;
$failures = 0;

foreach ($testCases as $testCase) {
	if ($filter !== null && strpos($testCase, $filter) === false) {
		continue;
	}

	$command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($cakeCli) .
		' testsuite app ' . escapeshellarg($testCase);
	passthru($command, $exitCode);
	$runCount++;
	if ($exitCode !== 0) {
		$failures++;
	}
}

if ($runCount === 0) {
	fwrite(STDERR, "No CakePHP test cases matched the requested filter." . PHP_EOL);
	exit(1);
}

printf("Ran %d test case file(s); %d failed." . PHP_EOL, $runCount, $failures);
exit($failures === 0 ? 0 : 1);
