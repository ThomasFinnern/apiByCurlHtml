<?php

namespace Finnern\apiByCurlHtml\src\tasksLib;

// use CurlHandle;

use Finnern\apiByCurlHtml\src\fileNamesLib\fileNamesList;

//use Finnern\apiByCurlHtml\src\tasksLib\option;

/**
 * Not used originated from buildExtension project
 */
class baseExecuteTasks extends task implements executeTasksInterface
{
    // task name
    public string $taskName = '????';

    /**
     * @var fileNamesList
     */
    public fileNamesList $fileNamesList;

    /*--------------------------------------------------------------------
    construction
    --------------------------------------------------------------------*/

    public function __construct(string $srcRoot = "", bool $isNoRecursion = false)
    {
        parent::__construct();

        try
        {
//            print('*********************************************************' . PHP_EOL);
//            print ("srcRoot: " . $srcRoot . PHP_EOL);
//            print ("yearText: " . $yearText . PHP_EOL);
//            print('---------------------------------------------------------' . PHP_EOL);


            $this->fileNamesList = new fileNamesList($srcRoot, '', '', $isNoRecursion);

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }
        // print('exit __construct: ' . $hasError . PHP_EOL);
    }

    // TODO: check all extends to remove double function
    public function assignFilesNames(fileNamesList $fileNamesList): int
    {
        foreach ($this->fileNamesList as $fileName)
        {
            $this->fileNamesList->fileNames[] = $fileName;
        }

        return 0;
    }

    /**
     * Assign task name and  options
     *
     * @param   task  $task
     *
     * @return int
     */
    public function assignTask(task $task): int
    {
        $this->taskName = $task->name;

        $options = $task->options;

        $this->assignOptions($options, $task->name);

        return 0;
    }

    /**
     * @param   options  $options
     * @param   task     $task
     *
     * @return bool
     */
    public function assignOptions(options $options, $taskName): int
    {

        foreach ($options->options as $option)
        {

            $isParentOption = $this->assignOption($option);
            if (!$isParentOption)
            {
                print ('%%% warning: requested option is not supported: ' . $taskName . '.' . $option->name . ' !!!' . PHP_EOL);
            }
        }

        return 0;
    }

    /**
     * @param   option  $option
     *
     * @return bool true on option is consumed
     */
    public function assignOption(option $option): bool
    {
        // $isOptionConsumed = $this->fileNamesList->assignOption($option);
        $isOptionConsumed = $this->fileNamesList->assignOption($option);

        if (!$isOptionConsumed)
        {

            switch (strtolower($option->name))
            {
//                case strtolower('srcroot'):
//                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
//                    $this->srcRoot = $option->value;
//                    $this->filenamesList->srcRoot = $this->srcRoot;
//
//                    $isOptionConsumed = true;
//                    break;

//                case strtolower('callerProjectId'):
//                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
//                    $this->callerProjectId = $option->value;
//                    $isOptionConsumed = true;
//                    break;

//                case strtolower('isnorecursion'):
//                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
//                    $this->isNoRecursion = $this->trueOnEmptyString($option->value);
//                    $isOptionConsumed = true;
//                    break;

            } // switch
        }

        return $isOptionConsumed;
    }

    /**
     * Execute action on one file
     *
     * @param   string  $filePathName
     *
     * @return int
     */
    public function executeFile(string $filePathName): int
    {
        $this->fileNamesList              = new fileNamesList();
        $this->fileNamesList->fileNames[] = $filePathName;

        $this->execute();

        return 0;
    }


    public function execute(): int
    {
        // TODO: Implement execute() method.
        return -1;
    }

    public function text(): string
    {
        // TODO: Implement text() method.
        return "Not implemented yet";
    }

    /**
     * Intention: a flag that is set in task '/isDefinedOk' but without true
     * should be set anyhow for existence in task file
     * Use instead of bool($optionValue)
     * @param   mixed  $optionValue
     *
     * @return bool option value set to true on empty string otherwise boolval() operation result
     */
    public function trueOnEmptyString(mixed $optionValue): bool
    {
        // Standard
        $bValue = boolval ($optionValue);

        // not null but not set => true
        if (isset($optionValue) && $optionValue == '') {
            $bValue = true;
        }

        return $bValue;
    }


} // class

