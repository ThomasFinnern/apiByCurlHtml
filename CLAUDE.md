# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

PHP command line scripts that run HTTP calls against Joomla Web Services APIs (core, RSGallery2, JoomGallery, lang4dev). Each call is described in a `*.tsk` file. A `*.tsk` file can also be converted to a PhpStorm `*.http` file or to a curl `*.bat`. Work in progress; no Composer, no build step, no test framework.

## Commands

`php` is not in the PATH. The `.bat` files use `e:\wamp64\bin\php\php8.4.5\php.exe` and fall back to `php.exe` from the PATH. Needs the `curl` extension (and `fileinfo` for base64 data files).

```powershell
$php = "e:\wamp64\bin\php\php8.4.5\php.exe"

# Run a task file (sends a real request to the local Joomla site)
cd src\curl_tsk_files
& $php ..\curlApiTasksCmd.php -f .\rsg2_getGalleries.tsk
& $php ..\curlApiTasksCmd.php -f .\rsg2_getGalleries.tsk -a '/urlRouterParam=5'   # extra option

# Convert *.tsk -> *.http  (task:tsk2httpCmdLine with -e bat -> curl command line)
cd src\task_http_file
& $php tsk2httpFileCmd.php -t "task:tsk2httpFile" -s <file.tsk> -d <target folder> -e http

# Lint one file
& $php -l <file.php>

# Check parsing of a task file without sending anything
cd src\tasksLib
& $php tasksCmd.php -f ..\tasksLib_regressionTests\tasksMultiple\tasks_optionPerLine.tsk

# The only self-checking test script (prints "test n successful")
cd src\lib
& $php AutoSrcDstPathFileNames_tests.php
```

- **Working directory matters:** every script except `curlApiTasksCmd.php` does `require_once '../autoload/autoload.php'`, relative to the current directory. Start them from a folder directly below `src`.
- `curlApiTasksCmd.php` options: `-f` task file, `-o` options file, `-a` single extra option, `-t` task line, `-c` task file for collecting. `-f`, `-c` and `-t` can be combined, their tasks are executed in this order. The variables above the option loop (`$tasksFile`, `$tasksLine`, `$collectedTasks`, with many commented alternatives) are debug settings for fast switching: keep them. They are used only when none of `-f`, `-c`, `-t` is given, so **a call without these options executes the debug task**.
- `-o` and `-a` options are applied to the first task only. `/isCreateAutoResponseFile` works only for tasks from `-f`.
- The exit code does not tell whether a call failed: read the output, or the `*.err.json` file.
- Tasks other than GET change data on the target site.

## Architecture

Flow of a call:

1. `src/curlApiTasksCmd.php` parses the arguments and lets `tasksLib\tasks` read the `*.tsk` file into `task` objects (name + `options`). It also replaces `/isCreateAutoResponseFile=true` with a `responseFile` named like the task file (`x.tsk` -> `x.json`).
2. `src/curlApiTasks.php` maps the task name to a class in a `switch` (`get`, `put`, `post`, `patch`, `delete`) and calls `assignTask()` and `execute()`. File list tasks (`createFileNamesList` ...) are leftovers from the `buildExtension` project, where `tasksLib` and `fileNamesLib` originate.
3. `src/curl_tasks/*CurlTask.php` are thin: they set the verb. Nearly everything else is in `baseCurlTask.php`: options, token, URL, headers, JSON body, response handling.
4. `curlResponse` separates the JSON from text before or after it (PHP warnings of the server). `curlErrResponse` / `curlErrorObject` hold curl errors and Joomla `error` / `errors` answers.

Converters: `task_http_file\tsk2httpFile` handles all directions. `tskFileData`, `httpFileData` and `curlCmdLineData` all extend `baseCurlTask`, and data moves between them with `assignBaseCurlData()`.

- `*.http` -> `*.tsk` is unfinished: the body of `tskFileData::createFileLines()` is commented out, so the target file is empty. `http2tskFile.php` is not the implementation, its `execute()` only throws.
- `curl_tasks/curlApi_HttpCall*.php` is an older entry point, not used by `curlApiTasks`. The README still names it as the start; use `curlApiTasksCmd.php`.

Autoloading: `Finnern\apiByCurlHtml\src\<folder>\<class>` maps to `src/<folder>/<class>.php`. File name and class name must match.

### Adding things

- **New option:** add a `case` in `baseCurlTask::assignBaseOption()` **and** copy the property in `assignBaseCurlData()`, otherwise the converters lose it. Exchange options (`exchangeFile`, `keepParam`, ...) are in `tasksLib/exchangeData.php`; so far they are only parsed, fetching values from a response is a stub.
- **New task:** class extending `baseCurlTask` and implementing `executeTasksInterface`, plus a `case` in `curlApiTasks::execute()`.

## `*.tsk` files

```
task:patch
/baseUrl="http://127.0.0.1/joomla5x/api/index.php"
/apiPath="v1/config/application"
/joomlaTokenFile="d:\...\xTokenFiles\token_joomla5x.txt"
/isCreateAutoResponseFile=true
/param='"lifetime": 30'
// comment line
```

- No spaces around `=`. Option names are case-insensitive, except `isCreateAutoResponseFile`, which must be written exactly like this. A file may contain several `task:` blocks.
- URL = `baseUrl/apiPath` + `/urlRouterParam`... + `?urlQueryParam&`... (both options can be repeated).
- The request body is JSON built from `/param` (a JSON `"key": value` fragment, wrapped in single quotes), `/paramsFile` (JSON file) and `/dataFile` (sent base64 encoded as `content`).
- `/joomlaTokenAuto` derives the token file from `baseUrl` (`token_<site folder>.txt`). It must come after `baseUrl` and `apiPath`, as options are handled in order. `/baseUrlFile` reads the URL from a file and accepts only `http://`.
- Flags: `/isFlag`, `=true` and `=1` are true, `=false` and `=0` are false. Always consume a flag with `$option->toBool()`: PHP takes the text `false` as true.
- `/accept` and `/contentType` are not used for the real call (`setHeaders()` has fixed values). `/apiPathId` is parsed but not added to the URL.

## Tokens and generated files

- Joomla tokens live outside the repository in the sibling folder `xTokenFiles`. Use `/joomlaTokenFile`, not `/joomlaToken`, in tracked `*.tsk` files. A token line must have at least 100 characters, shorter lines are ignored.
- Console output, `*.http` and curl `*.bat` files contain the token in clear text. `src/curl_http_files/`, `src/curl_cmdLine/` and `src/results/` are ignored by git for that reason.
- Failing calls append to `xErrCollections/err_collection.*.txt`. These files are tracked, so running tasks makes the working tree dirty.
- Paths in `*.tsk` and `*.bat` files, and a few in the PHP code, are absolute (`d:\Entwickl\2026\_gitHub\...`; `baseCurlTask::getTokenFile()` still has a `2025` path).

## Task files in the projects: `.apiTests`

The task files in daily use are not in this repository but in the folder `.apiTests` of the sibling projects (`RSGallery2_J4_Dev`, `JoomGallery_fith_dev`, `J!_api_demo/code`, ...). Nearly each `*.tsk` has a `*.bat` with the same name that calls `curlApiTasksCmd.php -f`. A change of options or parsing here affects all of them.

Typical content, `RSGallery2_J4_Dev\.apiTests\rsg2_getGalleries.tsk` without the commented lines:

```
task:get
/apiPath="v1/rsgallery2/galleries"
/baseUrlFile="d:\Entwickl\2026\_gitHub\RSGallery2_J4_Dev\.apiTests\_baseUrls.txt"
/joomlaTokenAuto
/isCreateAutoResponseFile=true
```

`_baseUrls.txt` in the same folder selects the Joomla site for all task files with `/baseUrlFile`: the first line that is not commented is used. A few files, and all in `J!_api_demo/code`, set `/baseUrl` directly.

## Shared library `tasksLib` (roadmap)

`src/tasksLib` and `..\buildExtension\src\tasksLib` (sibling repository) must behave the same. They are being replaced by the shared library in the sibling repository `..\tasksLib` (`src/tasksLib` and `src/fileNamesLib`, namespace `Finnern\tasksLib\src`, see its README). maintainWebsite already uses it; apiByCurlHtml and then buildExtension follow. Until then:

- Make every change in the library `..\tasksLib` first and run its `src/tasksLib_regressionTests/tasksLib_tests.php`. Then make it in the copies of apiByCurlHtml and buildExtension, or tell the user that they still need it. Only the namespace may differ (`Finnern\tasksLib` / `Finnern\apiByCurlHtml` / `Finnern\BuildExtension`).
- Do not add project-specific code to `tasksLib`.
- `tasksLib` depends on `fileNamesLib` (through `baseExecuteTasks`), which is also duplicated and has to be extracted with it or decoupled.

State 2026-12-30: `task`, `tasks`, `option`, `options`, `commandLineLib` and the `*Cmd.php` files are identical apart from the namespace. Open differences:

| File | apiByCurlHtml | buildExtension |
|---|---|---|
| `baseExecuteTasks.php` | extends `task`, implements the interface, stubs for `execute()` / `text()` | stand-alone class, has `callerProjectId` (default `rsg2`) and an empty `assignBaseOption()` |
| `executeTasksInterface.php` | `assignFilesNames()` commented out | `assignFilesNames()` required |
| `exchangeData.php` | present (API specific) | missing |
| `fileNamesLib/fileDateTime.php` | test code at the end commented out | test code runs whenever the class is loaded |

In the library `baseExecuteTasks` does not extend `task` (private `$name` in classes of buildExtension would conflict) and `exchangeData.php` is not included: it moves to `curl_tasks`. `curlCmdLineData::extractTaskFromFile()` calls the inherited `extractTaskFromLines()`, which is then missing; the method is not used.

Known bugs in the library and both copies:

- `tasks::getTask()` returns a string instead of the `task`; `getTask()` and `options::getOption()` throw a `TypeError` when nothing is found.
- `baseExecuteTasks::assignFilesNames()` loops over its own list instead of the parameter, so no file names are taken over.
- `tasks::extractTasksFromString()` also splits at `task:` inside a quoted value.
- A task file with a UTF-8 BOM loses its first task.
