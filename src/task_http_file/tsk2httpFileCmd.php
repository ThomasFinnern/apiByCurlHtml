<?php

namespace Finnern\apiByCurlHtml\src\task_http_file;

require_once '../autoload/autoload.php';

use Finnern\tasksLib\src\tasksLib\commandLineLib;
use Finnern\tasksLib\src\tasksLib\option;
use Finnern\tasksLib\src\tasksLib\task;

$HELP_MSG = <<<EOT
    >>>
    file: tsk2httpFileCmd.php


    <<<
    EOT;


/*---------------------------------------------------------------------------
functions
---------------------------------------------------------------------------*/

/*================================================================================
main (used from command line)
================================================================================*/

$optDefinition    = "t:f:o:s:d:j:r:e:y:a:h12345";
$isPrintArguments = false;
//$isPrintArguments = true;

[$inArgs, $options] = commandLineLib::argsAndOptions($argv, $optDefinition, $isPrintArguments);

$LeaveOut_01 = true;
$LeaveOut_02 = true;
$LeaveOut_03 = true;
$LeaveOut_04 = true;
$LeaveOut_05 = true;

// $additionalParams = [];

/*--------------------------------------------
variables
--------------------------------------------*/

// $tasksLine = ' task:tsk2httpFile';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_tsk_files'
//    . ' /srcFile="rsg2_getGallery.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_http_files'
//    . ' /dstFile="rsg2_getGallery.http"';


//// ToDo:
//$tasksLine = ' task:http2tskFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_tsk_files'
//    . ' /srcFile="./../../rsg2_getGallery2.http"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_http_files'
//    . ' /dstFile="./../../rsg2_getGallery2.tsk"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:\Entwickl\2026\_gitHub\JoomGallery_fith_dev\.apiTests'
//    . ' /srcFile="jg_patchImage_title.tsk"'
//    . ' /dstPath=d:\Entwickl\2026\_gitHub\JoomGallery_fith_dev\.apiTests\curl_http_files'
//    . ' /dstFile="jg_patchImage_title.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_tsk_files'
//    . ' /srcFile="j!_getApiOverview.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_http_files'
//    . ' /dstFile="j!_getApiOverview.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_tsk_files'
//    . ' /srcFile="rsg2_putGallery.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/apiByCurlHtml/src/curl_http_files'
//    . ' /dstFile="rsg2_putGallery.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="j!_post_image.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_http_files'
//    . ' /dstFile="j!_post_image.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="j!_post_folder.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_http_files'
//    . ' /dstFile="j!_post_folder.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_postGallery.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_http_files'
//    . ' /dstFile="rsg2_postGallery.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="j!_patch_file_01_coffee.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_http_files'
//    . ' /dstFile="j!_patch_file_01_coffee.http"';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/JoomGallery_fith_dev/.apiTests'
//    . ' /srcFile="jg_getCategory.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/JoomGallery_fith_dev/.apiTests/curl_http_files'
//    . ' /dstFile="jg_getCategory.http"';

//$taskFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_getGalleries.tsk';
//$taskFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_getGallery.tsk';
//$taskFile = '../../apiByCurlHtml/src/curl_tsk_files/j!_getConfigAll.tsk';
//$taskFile = '../../apiByCurlHtml/src/curl_tsk_files/j!_getTest.tsk';
//$taskFile = '../../apiByCurlHtml/src/curl_tsk_files/j!_getTest.tsk';

//$tasksLine = ' task:tsk2httpFile'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_getConfig_isDevelop.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_http_files'
//    . ' /dstFile="rsg2_getConfig_isDevelop.http"';

//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_getConfig_isDevelop.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_getConfig_isDevelop_curl.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_postGallery.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_postGallery.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_post_upload_image.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_post_upload_image.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_patchConfig_isDevelop_on.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_patchConfig_isDevelop_on.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_patchConfig_isDevelop_off.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_patchConfig_isDevelop_off.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_postConfig_add01.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_postConfig_add01.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_deleteConfig_01.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_deleteConfig_01.tsk.bat"';
//
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_deleteGallery.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_deleteGallery.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="rsg2_post_upload_02_img_file.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="rsg2_post_upload_02_img_file.tsk.bat"';
//
//$tasksLine = ' task:tsk2httpCmdLine'
//    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
//    . ' /srcFile="j!_getConfig_page_2_By30.tsk"'
//    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
//    . ' /dstFile="j!_getConfig_page_2_By30.tsk.bat"';

$tasksLine = ' task:tsk2httpCmdLine'
    . ' /srcPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests'
    . ' /srcFile="rsg2_getImage_id.tsk"'
    . ' /dstPath=d:/Entwickl/2026/_gitHub/RSGallery2_J4_Dev/.apiTests/curl_cmdLine'
    . ' /dstFile="rsg2_getImage_id.bat"';
// Test now inside *.tsk: $additionalParams[] = "/urlRouterParam=5";

$srcFile         = "";
$dstFile         = "";
$responseFile    = "";
$joomlaTokenFile = "";
$dstExtension    = '';

$additionalParams = [];

// tasks given on the command line replace the debug settings above
if (isset($options['t']) || isset($options['f']))
{
    $tasksLine = '';
    $taskFile  = '';
}

foreach ($options as $idx => $option)
{
    print ("idx: " . $idx . PHP_EOL);
    print ("option: " . $option . PHP_EOL);

    switch ($idx)
    {
        case 't':
            $tasksLine = $option;
            break;

        case 'f':
            $taskFile = $option;
            break;

        case 'r':
            $responseFile = $option;
            break;

        case 'j':
            $joomlaTokenFile = $option;
            break;

        case 'o':
            $optionFiles[] = $option;
            break;

        case 's':
            $srcFile = $option;
            break;

        case 'd':
            $dstPath = $option;
            break;

        case 'e':
            $dstExtension = $option;
            break;

        case 'y':
            $dstFile = $option;
            break;

        case "h":
            exit($HELP_MSG);

        case "1":
            $LeaveOut_01 = true;
            print("LeaveOut_01");
            break;
        case "2":
            $LeaveOut_02 = true;
            print("LeaveOut__02");
            break;
        case "3":
            $LeaveOut_03 = true;
            print("LeaveOut__03");
            break;
        case "4":
            $LeaveOut_04 = true;
            print("LeaveOut__04");
            break;
        case "5":
            $LeaveOut_05 = true;
            print("LeaveOut__05");
            break;

        case 'a':
            $additionalParams[] = $option;
            break;

        default:
            print("Option not supported '" . $option . "'");
            break;
    }
}

// for start / end diff
$start = commandLineLib::print_header($options, $inArgs);

/*----------------------------------------------------------
   collect task
----------------------------------------------------------*/

//--- create class object ---------------------------------

$task = new task();

//--- extract tasks from string or file ------------------

if (!empty ($taskFile))
{
    $task = $task->extractTaskFromFile($taskFile);
}
else
{
    $task = $task->extractTaskFromString($tasksLine);
}

//--- extract options from file(s) ------------------

if (!empty($optionFiles))
{
    foreach ($optionFiles as $optionFile)
    {
        $task->extractOptionsFromFile($optionFile);
    }
}

//--- extract task options from command line ------------------

if (!empty($additionalParams))
{
    print ("Loading additional parameter (*.bat command line): (" . count($additionalParams) . ')' . PHP_EOL);

    foreach ($additionalParams as $additionalParam)
    {
        print ("(ToDo: Remove ) Additional parameter: '" . $additionalParam . "'" . PHP_EOL);

        $task->extractOptionsFromLines([$additionalParam]);
    }
}

//--- add options from command line --------------------------------------

if (!empty($srcFile))
{
    $task->options->addOption(new option("srcFile", $srcFile));
}

if (!empty($dstFile))
{
    $task->options->addOption(new option("dstFile", $dstFile));
}

if (!empty($dstPath))
{
    $task->options->addOption(new option("dstPath", $dstPath));
}

if (!empty($responseFile))
{
    $task->options->addOption(new option("responseFile", $responseFile));
}

if (!empty($joomlaTokenFile))
{
    $task->options->addOption(new option("joomlaTokenFile", $joomlaTokenFile));
}

if (!empty($dstExtension))
{
    $task->options->addOption(new option("dstExtension", $dstExtension));
}


print ($task->text());

/*--------------------------------------------------
   execute task
--------------------------------------------------*/

if (empty ($hasError))
{

    $oTsk2HttpFile = new tsk2httpFile();
//    $oTsk2HttpFile->task = $task;

    //--- assign tasks ---------------------------------

    $hasError = $oTsk2HttpFile->assignTask($task);
    if ($hasError)
    {
        print ("%%% Error on function assignTask:" . $hasError) . "\n";
    }
    else
    {
        print ($oTsk2HttpFile->text() . PHP_EOL);
    }

    //--- execute tasks ---------------------------------

    if (!$hasError)
    {
        $hasError = $oTsk2HttpFile->execute();
        if ($hasError)
        {
            print ("%%% Error on function execute:" . $hasError) . "\n";
        }
    }

//    print (PHP_EOL . '-------------------------------------' . PHP_EOL);
    print ('... tsk2httpFile finished .......' . PHP_EOL);
//    print (PHP_EOL . '-------------------------------------' . PHP_EOL);
}

commandLineLib::print_end($start);

print ("--- end  ---" . "\n");

