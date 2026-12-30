<?php

namespace Finnern\apiByCurlHtml\src;

require_once 'autoload/autoload.php';

use Finnern\apiByCurlHtml\src\tasksLib\commandLineLib;
use Finnern\apiByCurlHtml\src\tasksLib\task;
use Finnern\apiByCurlHtml\src\tasksLib\tasks;

$HELP_MSG = <<<EOT
    >>>
    CurlApiTasksCmd module

    ToDo: option commands , example
    ToDo: \$tasks: ? type of input in swich 

    <<<
    EOT;

/*================================================================================
main (used from command line)
================================================================================*/

$optDefinition    = "t:c:f:o:a:h12345";
$isPrintArguments = false;

[$inArgs, $options] = commandLineLib::argsAndOptions($argv, $optDefinition, $isPrintArguments);

$LeaveOut_01 = true;
$LeaveOut_02 = true;
$LeaveOut_03 = true;
$LeaveOut_04 = true;
$LeaveOut_05 = true;

/*--------------------------------------------
variables
--------------------------------------------*/

$collectedTasks = new tasks;

//--- debug settings: fast replacement for command line options ---------------
// Used only when none of -t, -f, -c is given. Everything set here is executed

$tasksLine = '';
//$tasksLine = 'task:get /baseUrl="http://127.0.0.1/joomla5x/api/index.php" /apiPath="v1/rsgallery2/galleries" /joomlaTokenAuto';

$tasksFile = '';

//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_getGalleries.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_getGallery.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_putGallery.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_deleteGallery.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_getImages.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_getImage.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/rsg2_putImage.tsk';

//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/lang4dev_getProjects.tsk';

//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_getCategories.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_getCategory.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_putCategory.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_deleteCategory.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_getImages.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_getImage.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_putImage.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_getConfigs.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_getConfig.tsk';

//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/j!_getConfigAll.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/j!_getTest.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_patchCategory.tsk';
//$tasksFile = '../../apiByCurlHtml/src/curl_tsk_files/jg_patchCategory.tsk';

//$tasksFile = '../../JoomGallery_fith_dev/.apiTests/jg_patchConfig_jg_userspace_on.tsk';
// $tasksFile = '../../JoomGallery_fith_dev/.apiTests/jg_patchCategory_created_by.tsk';
// $tasksFile = '../../JoomGallery_fith_dev/.apiTests/jg_post_upload_02_img_file.tsk'; // single error
// $tasksFile = '../../JoomGallery_fith_dev/.apiTests/jg_post_upload_02_img_file.tsk';
// $tasksFile = '../../JoomGallery_fith_dev/.apiTests/jg_getImages_id.tsk';
// $tasksFile = '../../JoomGallery_fith_dev/.apiTests/j!_getConfigJG.tsk';
// $tasksFile = '../../JoomGallery_fith_dev/.apiTests/j!_getConfig_page_1_By30.tsk';

//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/j!_post_file.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/j!_patch_file_01_coffee.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/j!_patch_file_02_lovelock.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/j!_getConfig_page_1_By30.tsk';

//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_getGalleries.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_putGallery.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_putGallerySet_01.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_postGallery.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_getConfig.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_post_upload_image_id81.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_patch_image_id81_new_sizes.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_post_upload_00_LatestGallery.tsk'; // single error (<br /> error: use following to create)
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_post_upload_02_img_file.tsk'; // double error
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_getVersion.tsk'; // double error
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_getConfig_isDevelop.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/j!_getConfig_page_3_By30.tsk';
//$tasksFile = '../../RSGallery2_J4_Dev/.apiTests/rsg2_getVersion.tsk';

$tasksFile = '../../J!_api_demo/code/.apiTests/sec_getVersion.tsk';

// basepath needed when ???
//$basePath = "..\\..\\RSGallery2_J4_Dev";
//$basePath = "..\\..\\JoomGallery_fith_dev";

$optionFiles = [];
$additionalParams = [];
// $additionalParams[] = "/urlRouterParam=5";

// tasks given by command line replace the debug settings above
if (isset($options['t']) || isset($options['f']) || isset($options['c']))
{
    $tasksLine      = '';
    $tasksFile      = '';
    $collectedTasks = new tasks();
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
            $tasksFile = $option;
            break;

        // separate list of task files
        case 'c':
            $collectedTasks->extractTasksFromFile($option);
            break;

        case 'o':
            $optionFiles[] = $option;
            break;

        case 'a':
            $additionalParams[] = $option;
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

        default:
            print("Option not supported '" . $option . "'");
            break;
    }
}

$start = commandLineLib::print_header($options, $inArgs);

/*----------------------------------------------------------
   collect task
----------------------------------------------------------*/

//--- create class object ---------------------------------

$oCurlApiTask = new curlApiTasks(); // $basePath, $tasksLine
$tasks        = new tasks();

//--- extract tasks from string or file ------------------

// Each source which is set adds its tasks

// kept separate: the auto response file name is derived from this file
$fileTasks = new tasks();

if (!empty ($tasksFile))
{
    print ("Tasks from file: " . $tasksFile . PHP_EOL);
    $fileTasks->extractTasksFromFile($tasksFile);
    $tasks->assignTasks($fileTasks);
}

if ($collectedTasks->count() > 0)
{
    print ("Tasks collected: " . $collectedTasks->count() . PHP_EOL);
    $tasks->assignTasks($collectedTasks);
}

if (!empty ($tasksLine))
{
    print ("Tasks from line: " . $tasksLine . PHP_EOL);
    $tasks->extractTasksFromString($tasksLine);
}

// no source delivered a task
if ($tasks->count() == 0)
{
    print ("!!! Error: no task defined by task file (-f), collected files (-c) or task line (-t) !!!" . PHP_EOL);
    $hasError = 1;
}

//--- The first tasks may get additional options ------------------------------

if ($tasks->count() > 0)
{
    $task = $tasks->tasks[0];
}
else
{
    $task = new task();
}

//--- extract options from file(s) ------------------

if (!empty($optionFiles))
{
    print ("Loading option files: (" . count($optionFiles) . ')' . PHP_EOL);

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


function patchResourceOption(tasks $tasks, string $taskFile)
{
    // check all tasks
    foreach ($tasks->tasks as $task)
    {
        // Check in options
        $options = $task->options;

        // on request found
        if ($options->hasOption('isCreateAutoResponseFile', true))
        {
            //--- create and assign responseFile ------------------------------------------

            // Value set for 'auto response file required'
            $option = $options->getOption('isCreateAutoResponseFile');
            if (!empty($option->value))
            {
                // New name
                $responseFile = substr($taskFile, 0, -4) . '.json';
                // add option
                $options->addOptionByValue('responseFile', $responseFile);

                // delete flag
                $options->delOption('isCreateAutoResponseFile', true);
            }
        }

    }
}

if (!empty ($tasksFile))
{
    // create resource file option on  requested
    patchResourceOption($fileTasks, $tasksFile);

}

print ($tasks->text());

/*----------------------------------------------------------
   assign tasks to CurlApiTask class
----------------------------------------------------------*/

// //--- extract tasks from string or file ---------------------------------

// if ($tasksFile != "") {
// $hasError = $oCurlApiTask->extractTasksFromFile($tasksFile);
// if (!empty ($hasError)) {
// print ("!!! Error on function extractTasksFromFile:" . $hasError
// . ' path: ' . $basePath . PHP_EOL);
// }

// } else {
// if ($collectedTasks->count() > 0) {
// $testTasks = $oCurlApiTask->assignTasks($collectedTasks);
// } else {
// $testTasks = $oCurlApiTask->extractTasksFromString($tasksLine);
// //if (!empty ($hasError)) {
// //    print ("!!! Error on function extractTasksFromString:" . $hasError
// //        . ' path: ' . $basePath . PHP_EOL);
// //}
// }
// }

// print ($oCurlApiTask->tasksText());

/*--------------------------------------------------
   execute tasks
--------------------------------------------------*/

if (empty ($hasError))
{

    //--- assign tasks ---------------------------------

    $oCurlApiTask->assignTasks($tasks);

    // print ($oCurlApiTask->text() . PHP_EOL);

    //--- execute tasks ---------------------------------

    // create task classes, when task execute is issued the task does execute
    $hasError = $oCurlApiTask->execute();

    if ($hasError)
    {
        print ("%%% doFileTaskCmd Error: " . $hasError . " on execute task: " . $oCurlApiTask->actTaskName . PHP_EOL);
    }

    if (!$hasError)
    {
//        print ($oCurlApiTask->text() . PHP_EOL);
    }
}

commandLineLib::print_end($start);

print ("--- end  ---" . PHP_EOL);
