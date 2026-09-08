<?php

namespace Finnern\apiByCurlHtml\src\curl_tasks;

use AllowDynamicProperties;
use Finnern\apiByCurlHtml\src\lib\dirs;
use Finnern\apiByCurlHtml\src\tasksLib\baseExecuteTasks;
use Finnern\apiByCurlHtml\src\tasksLib\exchangeData;
use Finnern\apiByCurlHtml\src\tasksLib\option;
use Finnern\apiByCurlHtml\src\uri\uriHelper;

//use Finnern\apiByCurlHtml\src\tasksLib\option;

enum eDataFileType: string
{
    case json = 'json';
    case base64 = 'base64';
}


/**
 * Base class prepares for filename list
 */
#[AllowDynamicProperties]
class baseCurlTask extends baseExecuteTasks
{
    // task name
    public string $baseUrl = '';

    public string $apiPath = "";
    public string $apiPathId = "";
    public string $joomlaToken = "";
    public string $joomlaTokenFile = "";
    public string $accept = "application/vnd.api+json";
    public string $contentType = "application/json";
    public string $responseFile = "";


    public array $params = [];
    public string $paramsFile = "";

    // Appendixes before ? in route example .../galleries/<1>
    public array $urlRouterParams = [];

    // parameter after ? examples: page[offset]=30 page[limit]=30'
    public array $urlQueryParams = [];

    public string $dataFile = "";
    public eDataFileType $dataFileType = eDataFileType::json;

    protected string $httpFile = "";

    protected bool $isLoadResponseFile = true;

    protected bool $isKeepResponseJson = true;

    protected $oExchangeData = null;

//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";

    protected \curlHandle|false $oCurl;

    //  file lines
    protected array $lines = [];
    protected curlResponse $oCurlResponse;

    /*--------------------------------------------------------------------
    construction
    --------------------------------------------------------------------*/
    public function __construct()
    {
        parent::__construct();

        try
        {

            $this->oCurl = curl_init();

            $this->oExchangeData = new exchangeData();
        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }
        // print('exit __construct: ' . $hasError . PHP_EOL);
    }

    // Task name with options
    public function assignBaseOption(option $option): bool
    {
        // $isOptionConsumed = false;
        $isOptionConsumed = $this->oExchangeData->assignOption($option);

        if (!$isOptionConsumed)
        {
            switch (strtolower($option->name))
            {
                case strtolower('baseUrl'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->baseUrl    = $option->value;
                    $isOptionConsumed = true;
                    break;

                case strtolower('baseUrlFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $baseUrl       = $this->extractFile2BaseUrl($option->value);
                    $this->baseUrl = $baseUrl;
                    print ('     option baseUrl: "' . $baseUrl . '"' . PHP_EOL);
                    $isOptionConsumed = true;
                    break;

                case strtolower('apiPath'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->apiPath    = $option->value;
                    $isOptionConsumed = true;
                    break;

                case strtolower('apiPathId'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->apiPathId  = $option->value;
                    $isOptionConsumed = true;
                    break;

                case strtolower('httpFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);

                    // accept it as it is handled before
                    $isOptionConsumed = true;
                    break;

                // joomla token should not be in *.tsk file when using git published
                case strtolower('joomlaToken'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->joomlaToken = $option->value;
                    $isOptionConsumed  = true;
                    break;

                case strtolower('joomlaTokenFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->joomlaTokenFile = $option->value;
                    $this->joomlaToken     = $this->readTokenFromFile($option->value);
                    $isOptionConsumed      = true;
                    break;

                case strtolower('joomlaTokenAuto'):
                    // print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->joomlaTokenFile = $this->autoTokenFile();
                    $this->joomlaToken     = $this->readTokenFromFile($this->joomlaTokenFile);
                    print ('     option ' . 'joomlaTokenFile' . ': "' . $this->joomlaTokenFile . '"' . PHP_EOL);
                    $isOptionConsumed = true;
                    break;

                case strtolower('accept'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->accept     = $option->value;
                    $isOptionConsumed = true;
                    break;

                case strtolower('contentType'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->contentType = $option->value;
                    $isOptionConsumed  = true;
                    break;

                case strtolower('responseFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);

                    $this->responseFile = $option->value;
                    $isOptionConsumed   = true;
                    break;

                case strtolower('urlQueryParam'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->urlQueryParams[] = $option->value;
                    $isOptionConsumed       = true;
                    break;

                case strtolower('urlRouterParam'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->urlRouterParams[] = $option->value;
                    $isOptionConsumed        = true;
                    break;

                case strtolower('param'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);

                    $json_value = '{' . $option->value . '}';
                    $paramJson  = json_decode($json_value);
                    if (!empty($paramJson))
                    {
                        foreach ($paramJson as $key => $value)
                        {
                            $this->params[$key] = $value;
                        }
                    }
                    else
                    {
                        print('!!! error in baseCurlTast:assignBaseOption:param !!!' . PHP_EOL);
                        print('    json value could not be decoded "' . $json_value . '"' . PHP_EOL);
                        print('    ? Missing ".." around string ?' . PHP_EOL);
                        throw new \ErrorException("json value could not be decoded");
                    }
                    $isOptionConsumed = true;
                    break;

                case strtolower('paramsFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->paramsFile = $option->value;
                    $isOptionConsumed = true;
                    break;


                case strtolower('dataFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->dataFile   = $option->value;
                    $isOptionConsumed = true;
                    break;

                case strtolower('dataFileType'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
//                $this->dataFileType = $option->value;
                    $this->dataFileType = eDataFileType::tryFrom(strtolower($option->value)) ?? eDataFileType::json;
                    $isOptionConsumed   = true;
                    break;

                case strtolower('isCreateAutoResponseFile'):
                    // ignore but accept flag isCreateAutoResponseFile
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    // $this->dstExtension     = $option->value;
                    $isOptionConsumed = true;
                    break;

                case strtolower('isLoadResponseFile'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->isLoadResponseFile = boolval($option->value);
                    $isOptionConsumed         = true;
                    break;

                case strtolower('isKeepResponseJson'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->isKeepResponseJson = boolval($option->value);
                    $isOptionConsumed         = true;
                    break;

                case strtolower('is'):
                    print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                    $this->is         = boolval($option->value);
                    $isOptionConsumed = true;
                    break;

//            case strtolower(''):
//                print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
//                $this-> = $option->value;
//                $isOptionConsumed  = true;
//                break;


                //--- examples string int bool -----------------------------------------------------

//            case strtolower('testval'):
//                print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
////                $this->testval = $option->value;
//                $isOption = true;
//                break;
//
//            case strtolower('count'):
//                print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
////                $this->count = (int) $option->value;
//                $isOption = true;
//                break;
//
//            case strtolower('isDoNotUpdateCreationDate'):
//                print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
////                $this->isDoNotUpdateCreationDate = boolval($option->value);
//                $isOption = true;
//                break;

            } // switch
        }

        return $isOptionConsumed;
    }

    private function readTokenFromFile(string $fileName): string
    {
        $token = "";

        $lines = file($fileName);

        foreach ($lines as $line)
        {

            //--- comments and trim -------------------------------------------

            $line = trim($line);
            if (empty($line))
            {
                continue;
            }

            // ignore comments
            if (str_starts_with($line, '//'))
            {
                continue;
            }

            // expected to be 100
            if (strlen($line) >= 100)
            {
                $token = $line;
            }
        }

        return $token;
    }

    public function setStandardOptions()
    {

        if ($this->oCurl)
        {

            $options = [// CURLOPT_URL => sprintf('%s/content/articles/%d', $url, $articleId),
                CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => 'utf-8', CURLOPT_MAXREDIRS => 10, //                CURLOPT_TIMEOUT => 30,
                CURLOPT_TIMEOUT        => 360,  // 3 minutes
                CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2TLS, // CURLOPT_CUSTOMREQUEST => 'DELETE',
                // CURLOPT_HTTPHEADER => $headers,
            ];

            $isOk = curl_setopt_array($this->oCurl, $options);

            //--- print ----------------------------------------

            $OutTxt = "setStandardOptions finished: '" . ($isOk ? 'true' : 'false') . "'" . PHP_EOL;

            foreach ($options as $name => $value)
            {
                $OutTxt .= "   " . $name . ": '" . $value . "'" . PHP_EOL;
            }
            print ($OutTxt);

        }
    }

    public function setHeaders(string $line = '')
    {
        if ($this->oCurl)
        {

            // HTTP request headers
            $headers = ['Accept: application/vnd.api+json', 'Content-Type: application/json', sprintf('X-Joomla-Token: %s', trim($this->joomlaToken)),];

            if (!empty($name))
            {
                $headers [] = $line;
            }

            $isOk = curl_setopt($this->oCurl, CURLOPT_HTTPHEADER, $headers);

            //--- print ----------------------------------------

            $OutTxt = "setHeaders finished: '" . ($isOk ? 'true' : 'false') . "'" . PHP_EOL;
            // $OutTxt .=  "joomlaToken: '" . $this->joomlaToken . "'" . PHP_EOL;

            foreach ($headers as $name => $value)
            {
                $OutTxt .= "   " . $name . ": '" . $value . "'" . PHP_EOL;
            }
            print ($OutTxt);
        }
    }

    public function setRequest(string $name = '')
    {
        if ($this->oCurl)
        {

            $isOk = curl_setopt($this->oCurl, CURLOPT_CUSTOMREQUEST, $name);


            $OutTxt = "setRequest finished: '" . ($isOk ? 'true' : 'false') . "'" . PHP_EOL;
            // ToDo: show variables
            // $OutTxt .=  $ident . "baseUrl: '" . $this->baseUrl . "'" . PHP_EOL;
            print ($OutTxt);
        }
    }

    public function setDataString(string $dataString = '')
    {
        if ($this->oCurl)
        {
            //--- json output -----------------------------------------

//            if ($this->dataFileType == eDataFileType::json)
//            {
            $isOk   = curl_setopt($this->oCurl, CURLOPT_POSTFIELDS, $dataString);
            $OutTxt = "setDataString finished: '" . ($isOk ? 'true' : 'false') . "'" . PHP_EOL;

            // ToDo: show variables
            // $OutTxt .=  $ident . "baseUrl: '" . $this->baseUrl . "'" . PHP_EOL;
            $OutTxt .= "   DataString: '" . substr($dataString, 0, 240) . "'";
            if (strlen($OutTxt) > 240)
            {
                $OutTxt .= " ... ";
            }
            $OutTxt .= PHP_EOL;

            //  ToDo: count lines in DataString ('\n'?) : On only one beautify and print ...
            // $OutTxt .= "   DataString: '" . $dataString . "'" . PHP_EOL;
            print ($OutTxt);
//            }
//            else
//            {
//                //--- base64 output -----------------------------------------
//
//                if ($this->dataFileType == eDataFileType::base64)
//                {
//                    $isOk = curl_setopt($this->oCurl, CURLOPT_POSTFIELDS, $dataString);
//
//                    $OutTxt = "setDataString finished: '" . ($isOk ? 'true' : 'false') . "'" . PHP_EOL;
//                    $OutTxt .= "   DataString: '" . substr($dataString, 0, 40) . "'" . PHP_EOL;
//                    print ($OutTxt);
//                }
//                else
//                {
//
//                    $OutTxt = "!!! Error: Wrong dataFiletype " . $this->dataFileType->value . PHP_EOL;
//                    print ($OutTxt);
//
//
//                }
//            }
        }
    }

    public function urlPath(string $urlPath = '')
    {
        if (empty($urlPath))
        {
            $urlPath = sprintf('%s/%s', trim($this->baseUrl), trim($this->apiPath));
        }

        //--- additional parameters ----------------------------------------

        // page offset or other parameter
        if (!empty($this->urlRouterParams))
        {
            // from given parameters to parameter object
            // create query : ?page[offset]=90&page[limit]=30
            $urlAdd2Router = '/' . implode("/", $this->urlRouterParams);
            $urlPath       .= $urlAdd2Router;
        }

        //--- additional parameters ----------------------------------------

        // page offset or other parameter
        if (!empty($this->urlQueryParams))
        {
            // from given parameters to parameter object
            // create query : ?page[offset]=90&page[limit]=30
            $urlRawQuery = '?' . implode("&", $this->urlQueryParams);

            // Encode Square brackets. example ?page%5Boffset%5D=90&page%5Blimit%5D=30
            $urlQuery = uriHelper::queryEncode($urlRawQuery);

            // plain: $urlPath .= $urlRawQuery;
            // better:
            $urlPath .= $urlQuery;
        }


        return $urlPath;
    }


    public function setUrl(string $urlPath = '')
    {
        if ($this->oCurl)
        {
            //--- create url ------------------------------------------------------

            $urlPath = $this->urlPath($urlPath);

            //=== Assign URL ===============================================

            $isOk = curl_setopt($this->oCurl, CURLOPT_URL, $urlPath);

            $OutTxt = "setUrl finished: '" . ($isOk ? 'true' : 'false') . "'" . PHP_EOL;
            $OutTxt .= "baseUrl: '" . $urlPath . "'" . PHP_EOL;
            print ($OutTxt);
        }
    }

    public function text(): string
    {
        $ident = "   ";

        $OutTxt = $ident . "------------------------------------------" . PHP_EOL;
//        $OutTxt .= "--- baseCurlTask --------" . PHP_EOL;

        $OutTxt .= $ident . "baseUrl: '" . $this->baseUrl . "'" . PHP_EOL;
        $OutTxt .= $ident . "apiPath: '" . $this->apiPath . "'" . PHP_EOL;
        $OutTxt .= $ident . "httpFile: '" . $this->httpFile . "'" . PHP_EOL;
        $OutTxt .= $ident . "joomlaToken: '" . $this->joomlaToken . "'" . PHP_EOL;
        $OutTxt .= $ident . "accept: '" . $this->accept . "'" . PHP_EOL;
        $OutTxt .= $ident . "contentType: '" . $this->contentType . "'" . PHP_EOL;
        if (empty($this->oCurl))
        {
            $OutTxt .= $ident . "curlHandle: NO" . PHP_EOL;
        }
        else
        {
            $OutTxt .= $ident . "curlHandle: YES" . PHP_EOL;
        }

//        $OutTxt .=  $ident . "task: '" . $this->task . "'" . PHP_EOL;
//        $OutTxt .=  $ident . "task: '" . $this->task . "'" . PHP_EOL;

        return $OutTxt;
    }

    // $path = 'data/movies-10.json';
    //$jsonString = file_get_contents($path);
    //$jsonData = json_decode($jsonString, true);
    //var_dump($jsonData);

    /**
     * use given token file or find file from given token
     * @return string  '' if not found
     */
    public function getTokenFile(): string
    {
        $tokenFile = '';

        if (is_file($this->joomlaTokenFile))
        {
            $tokenFile = $this->joomlaTokenFile;
        }
        else
        {
            // token exists
            if (!empty ($this->joomlaToken))
            {
                // path given
                if (is_dir($this->joomlaTokenFile))
                {

                    // search given path
                    $tokenFile = $this->findTokenFile($this->joomlaTokenFile, $this->joomlaToken);

                }
                else
                {
                    // search standard path
                    $tokenFile = $this->findTokenFile("d:/Entwickl/2025/_gitHub/xTokenFiles", $this->joomlaToken);
                }
            }
        }

        return $tokenFile;
    }

    private function findTokenFile(string $tokenPath, string $joomlaToken)
    {
        $joomlaTokenFile = "";

        // search in path for file with token

        $files = scandir($tokenPath);

        if (!empty($files))
        {

            foreach ($files as $file)
            {
                $testFile = $tokenPath . "/" . $file;
                if (is_file($testFile))
                {
                    if (strpos(file_get_contents($testFile), $joomlaToken) !== false)
                    {
                        $joomlaTokenFile = $testFile;
                        break;
                    }
                }
            }
        }

        return $joomlaTokenFile;
    }

    public function getResponseFileName(string $filePathName)
    {
        $responseFile = "";

        if (empty ($this->responseFile))
        {
            $responseFile = substr($filePathName, 0, -4) . '.json';
        }
        else
        {
            if (is_dir($this->responseFile))
            {
                $srcFileInfo = pathinfo($filePathName);
                $newName     = $srcFileInfo['filename'] . '.json';

                $responseFile = dirs::joinDirPath($this->responseFile, $newName);
            }
            else
            {
                $responseFile = $this->responseFile;
            }
        }

        return $responseFile;
    }

    public function assignBaseCurlData(baseCurlTask $srcData)
    {
        $this->taskName = $srcData->taskName;

        $this->baseUrl = $srcData->baseUrl;

        $this->apiPath         = $srcData->apiPath;
        $this->apiPathId         = $srcData->apiPathId;
        $this->joomlaToken     = $srcData->joomlaToken;
        $this->joomlaTokenFile = $srcData->joomlaTokenFile;
        $this->accept          = $srcData->accept;
        $this->contentType     = $srcData->contentType;
        $this->responseFile    = $srcData->responseFile;

        $this->params     = $srcData->params;
        $this->paramsFile = $srcData->paramsFile;
        $this->urlRouterParams = $srcData->urlRouterParams;
        $this->urlQueryParams = $srcData->urlQueryParams;

        $this->dataFile     = $srcData->dataFile;
        $this->dataFileType = $srcData->dataFileType;
        $this->httpFile     = $srcData->httpFile;

        $this->isLoadResponseFile     = $srcData->isLoadResponseFile;
        $this->isKeepResponseJson     = $srcData->isKeepResponseJson;

//        $this->page_offset  = $srcData->page_offset;
//        $this->page_limit   = $srcData->page_limit;
// ToDo: Update and check all vars in class
        $this->oCurl = $srcData->oCurl;

    }

    // data for gallery
//        $data = [
//            'parent_id' => '0',
//            'access' => '1',
//            'name' => 'By API',
//            'note'=> "",
//            'published' => '1',
//        ];
//
//        $dataString = json_encode($data);

    public function writeFile(string $fileName = '', $lines = []): int
    {
        if (empty($fileName))
        {
            $fileName = $this->filePathName;
        }

        if (empty($lines))
        {
            $lines = $this->lines;
        }

        $content = implode(PHP_EOL, $lines);

        file_put_contents($fileName, $content);

        // ToDo: try catch , return $hasError
        return 0;
    }

    /**
     * Collect response in a class object ->
     * Collect errors and keep in usefu format -> curlErrResponse
     * Tell about results
     *
     * @param   string|null  $response
     *
     * @return void
     */
    public function handleJsonResult(string|null|bool $response)
    {
        print('---------------------------------------------------------' . PHP_EOL);
        print(">>> curl_exec handle response: " . PHP_EOL);


        print("    create response object" . PHP_EOL);

        // Extract data from response, sort to error, json data , pre/post data
        $oCurlResponse       = new curlResponse($this->oCurl, $response);
        $this->oCurlResponse = $oCurlResponse;

        print('---------------------------------------------------------' . PHP_EOL);
        print(">>> curl response results: " . PHP_EOL);

        //'--- tell json response found ------------------------------------------------------'

        print('---------------------------------------------------------' . PHP_EOL);

        $isHasError = $oCurlResponse->oCurlErrResponse->isHasError;

        if (!$isHasError)
        {
            print(">>> valid curl communication" . PHP_EOL);
        }
        else
        {
            print(">>> !!! curl communication has error with response data !!! " . PHP_EOL);
        }

        //--- create user response file ----------------------------------------------------

        // make pretty on no error
        $responseJsonBeautified = true;
//        if (!$oCurlResponse->isHasError)
//        {
//            $responseJsonBeautified = false;
//        }

        // write to file
        $oCurlResponse->createResponseFile($this->responseFile, $responseJsonBeautified);

        // No error: pretty to screen
        if (!$oCurlResponse->oCurlErrResponse->isHasError)
        {
            // pretty print to screen
            print ($oCurlResponse->beautifiedResponseJsonText(true) . PHP_EOL);
        }

        //--- tell surprising pre text -------------------------------------------

        if ($oCurlResponse->isHasOutsideData)
        {

            print('---------------------------------------------------------' . PHP_EOL);
            // print("!!! >>> Prepend text found (warning/error) !!!" . PHP_EOL);

            // collect special cases in one file
            $oCurlResponse->collectOutsideData2File();

            // pretty print to screen
            print(">>> curl_exec : " . PHP_EOL . $oCurlResponse->outResponseText());

            // create file parallel to user response file
            if (!empty($this->responseFile))
            {
                $oCurlResponse->createTestPretextFile($this->responseFile);
            }

            //===================================================================================
            // ToDo: After some time allowing for collection remove following
            print("" . PHP_EOL);
            print("°°°" . PHP_EOL);
            //print("°°°" . PHP_EOL);

            print("°°° ToDo: Use outside text example for demo file                  °°°" . PHP_EOL);

            //print("°°°" . PHP_EOL);
            print("°°°" . PHP_EOL);
            print("" . PHP_EOL);

        }

        //'--- tell error found ------------------------------------------------------'

        if ($oCurlResponse->oCurlErrResponse->isHasError)
        {
            print('---------------------------------------------------------' . PHP_EOL);
            print("!!! >>> Error text found (warning/error) !!!" . PHP_EOL);

            // collect special cases in one file
            $oCurlResponse->oCurlErrResponse->collectError2File();

            // pretty print to screen
            print ($oCurlResponse->oCurlErrResponse->allErrorsText(true) . PHP_EOL);

            // create user response file with error data
            if (!empty($this->responseFile))
            {
                $oCurlResponse->oCurlErrResponse->createTestErrorFile($this->responseFile);
            }

            //===================================================================================
            // ToDo: After some time allowing for collection remove following
            print("" . PHP_EOL);
            print("°°°" . PHP_EOL);
            //print("°°°" . PHP_EOL);

            print("°°° ToDo: Use error text example for demo file                  °°°" . PHP_EOL);

            //print("°°°" . PHP_EOL);
            print("°°°" . PHP_EOL);
            print("" . PHP_EOL);

        }

        print('--- Done ------------------------------------------------------' . PHP_EOL);
//        print('---  ------------------------------------------------------' . PHP_EOL);

        // PHP 8.5 deprecated, needs PHP 8.0
        // curl_close($this->oCurl);
    }

    // ToDo:separate class

    public function fetchExchangeData()
    {
        // fetch data exists ?

        // assign them

        // foreach ... []

//        -> $this->params[] = ....
//        $this->params[$key] = $value;
    }

    /**
     * updateKeepData from Response
     * fetch and write to exchange file
     * @return void
     */
    public function updateKeepData(curlResponse $oCurlResponse)
    {
        //
        //
        //
    }

    protected function readDataFile(): string
    {
        $fileData = "";

        if (is_file($this->dataFile))
        {
            $OutTxt = "   dataFile: '" . $this->dataFile . "'" . PHP_EOL;
            print ($OutTxt);


            if ($this->dataFileType == eDataFileType::json)
            {
                $jsonStringIn = file_get_contents($this->dataFile);

                // replace PHP_EOL
                $jsonData   = json_decode($jsonStringIn, true);
                $jsonString = json_encode($jsonData);

                $jsonStringPretty = json_encode($jsonData, JSON_PRETTY_PRINT);

                $fileData = $jsonStringPretty;
                // $fileData = $jsonString;
            }
            else
            {

                if ($this->dataFileType == eDataFileType::base64)
                {
                    // ToDo: use pathinfo ?
                    // $path = 'myfolder/myimage.png';
                    // $type = pathinfo($path, PATHINFO_EXTENSION);
                    // $data = file_get_contents($path);
                    // $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

                    $mimeType = mime_content_type($this->dataFile);
                    $OutTxt   = "   mimeType: '" . $mimeType . "'" . PHP_EOL;
                    print ($OutTxt);

                    $fileDataIn = file_get_contents($this->dataFile);

                    $base64Data = 'data:image/' . $mimeType . ';base64,' . base64_encode($fileDataIn);

                    $fileData = $base64Data;
                }
            }
        }

        return $fileData;
    }

    /**
     * Extract token from file and other *.tsk data
     * 
     * @return void
     */
    protected function extactDataFromTaskFile(): void
    {
        try
        {
            //--- prepare data from files ------------------------------------

            // X-token from file
            if (!empty ($this->joomlaTokenFile) && empty($this->joomlaToken))
            {
                // $this->getTokenFile();
                $this->joomlaToken = $this->readTokenFromFile($this->joomlaTokenFile);
            }

            // params from file
            if (!empty($this->paramsFile))
            {
                $this->assignParamsFromFile();
            }

            if (!empty($this->dataFile))
            {
                $this->assignContentFromFile();
            }

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }

    }

    /**
     * @return void
     */
    public function assignParamsFromFile(): void
    {
        try
        {
            if (is_file($this->paramsFile))
            {
                $OutTxt = "   paramsFile: '" . $this->paramsFile . "'" . PHP_EOL;
                print ($OutTxt);

                $jsonStringIn = file_get_contents($this->paramsFile);

                // replace PHP_EOL
                $jsonData = json_decode($jsonStringIn, true);

                foreach ($jsonData as $key => $value)
                {
                    $this->params[$key] = $value;
                }
            }
            else
            {
                echo '!!! Error: assignParamsFromFile file does not exist: "' . $this->paramsFile . '"' . PHP_EOL;
            }
        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }

    }

    /**
     *
     *
     *
     * @return void
     */
    public function assignContentFromFile(): void
    {

        try
        {
            if (is_file($this->dataFile))
            {
                $fileData   = file_get_contents($this->dataFile);
                $base64Data = base64_encode($fileData);

                $this->params['content'] = $base64Data;
            }
            else
            {
                echo '!!! Error: assignContentFromFile file does not exist: "' . $this->dataFile . '"' . PHP_EOL;
            }
        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }

    }

    protected function convertParams2Json(): string
    {
        $dataString = '';

        try
        {
            //--- prepare json data  ------------------------------------

            $dataString = json_encode($this->params, JSON_PRETTY_PRINT);
            //$dataString = json_encode($this->params);
        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }

        return $dataString;
    }

    /**
     * Extract first valid line with reference to basePath
     *
     * @param   string  $filePath
     *
     * @return string
     */
    private function extractFile2BaseUrl(string $filePath): string
    {
        $baseUrl = '';

        if (is_file($filePath))
        {
            $lines = file($filePath, FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line)
            {
                $trimmed = trim($line);

                if (empty($trimmed)) {
                    continue;
                }

                if (str_starts_with($trimmed, '//'))
                {
                    continue;
                }

                $baseUrl = $trimmed;

                break;
            }

        }
        else
        {
            throw new \Exception("extractFile2BaseUrl: File not found: '" . $filePath . "'");
        }

        if (!str_starts_with($baseUrl, 'http://'))
        {
            // No uncommented item line ?
            if ($baseUrl == '')
            {
                throw new \Exception("extractFile2BaseUrl: baseUrl not found in file: '" . $filePath . "'" . PHP_EOL
                    . "    ->Is there an uncommented line, or are there no lines at all ?");
            }
            else
            {
                // bad name
                throw new \Exception("extractFile2BaseUrl: baseUrl is bad: '" . $baseUrl . "'");
            }
        }

        return $baseUrl;
    }

//    private function autoTokenFromFile()
//    {
//        $token = "";
//
//        if (empty($this->apiPath)) {
//            throw new \Exception("apiPath must be set before joomlaTokenAuto in *.tsk file");
//        }
//
//        $baseUrl = $this->baseUrl;
//        // http://127.0.0.1/joomgallery5x_dev/api/index.php
//        $strip = "http://127.0.0.1/";
//        $webIdFront =substr ($this->baseUrl, strlen($strip));
//
//        $webId = strstr($webIdFront, '/', true);
//
//        // ToDo: use actual path and remove below 2026 and add year ...
//
//        // d:\Entwickl\2026\_gitHub\xTokenFiles\token_joomla4x.txt
//        $tokenFile = "d:\\Entwickl\\2026\\_gitHub\\xTokenFiles\\token_" . $webId . ".txt";
//
//        // d:\Entwickl\2026\_gitHub\xTokenFiles\token_joomgallery5x_dev.txt
//        // d:\Entwickl\2026\_gitHub\xTokenFiles\token_joomgallery5x_dev.txt
//
//        if ( ! is_file($tokenFile)) {
//            throw new \Exception("autoTokenFromFile: tokenFilename: '" . $tokenFile . "' not found: " . $tokenFile);
//        }
//
//        $token = $this->readTokenFromFile($tokenFile);
//
//        return $token;
//    }
//
    private function autoTokenFile()
    {
        $tokenFile = "";

        if (empty($this->apiPath))
        {
            throw new \Exception("apiPath must be set before joomlaTokenAuto in *.tsk file");
        }

        $baseUrl = $this->baseUrl;
        // http://127.0.0.1/joomgallery5x_dev/api/index.php
        $strip      = "http://127.0.0.1/";
        $webIdFront = substr($this->baseUrl, strlen($strip));

        $webId = strstr($webIdFront, '/', true);

        // ToDo: use actual path and remove below 2026 and add year ...

        // d:\Entwickl\2026\_gitHub\xTokenFiles\token_joomla4x.txt
        $tokenFile = "d:\\Entwickl\\2026\\_gitHub\\xTokenFiles\\token_" . $webId . ".txt";

        if (!is_file($tokenFile))
        {
            throw new \Exception("autoTokenFromFile: tokenFilename not found: " . $tokenFile);
        }

        return $tokenFile;
    }


} // class
