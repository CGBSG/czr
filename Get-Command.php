<?php

require_once 'config.php';

const LONG_POLL_TIMEOUT = 180;
const CHECK_INTERVAL_US = 500000; // 0.5 sec

$androidId = GetAndroidId();

$commandFile = GetCommandFile($androidId);

if (!file_exists($commandFile)) {
    http_response_code(404);
    exit("android Id not found");
}

WaitForCommand($commandFile);



function GetAndroidId(): string
{
    if (!isset($_GET['androidId'])) {
        http_response_code(400);
        exit('Missing androidId');
    }

    return trim($_GET['androidId']);
}


function GetCommandFile(string $androidId): string
{
    return DATA_DIR . $androidId . '/Command.txt';
}


function ReadCommand(string $commandFile): string
{
    if (!file_exists($commandFile)) {
        return '';
    }

    return trim(file_get_contents($commandFile));
}


function ClearCommand(string $commandFile): void
{
    file_put_contents($commandFile, '');
}


function SendCommand(string $command): void
{
    echo $command;
    exit;
}


function SendNoCommand(): void
{
    echo 'NO_COMMAND';
    exit;
}


function WaitForCommand(string $commandFile): void
{
    $startTime = time();

    while (true) {

        clearstatcache(true, $commandFile);

        $command = ReadCommand($commandFile);

        if ($command !== '') {

            ClearCommand($commandFile);

            SendCommand($command);
        }

        if ((time() - $startTime) >= LONG_POLL_TIMEOUT) {
            SendNoCommand();
        }

        usleep(CHECK_INTERVAL_US);
    }
}