<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\UploadStartupFilesRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StartupDocumentController extends Controller
{
    public function uploadStartupFiles(UploadStartupFilesRequest $request)
    {
        try
		{
            $startupFiles = array();
            $savedFilePath  = array();
            $allFilesData   = array();

            $validateValues = $request->validated();
           
            if (!empty($validateValues))
            {
                $files                              = Arr::get($validateValues,'attachment');
                $documentName                       = Arr::get($validateValues,'selected');

                $uploadFolderPath       = config('constants.files.temp'); //CHANGE
                $filetypesIconPath      = config('constants.files.filetypes');
                $fileExtensionForIcon   = config('constants.file_extension_for_icon');

                #get value from session
                if(\Session::get('startupFiles'))
                    $startupFiles = \Session::get('startupFiles');
                    if(!empty($files))
                    {
                        $counter =count($startupFiles)+1;
                        foreach ($files as $file) 
                        {
                            $savedFilePath = array();
                            $filename = $file->getClientOriginalName(); // Get original filename
                            $fileExtension = strtolower($file->guessExtension()?$file->guessExtension():$file->getClientOriginalExtension());
                            $uniqueName = uniqid().'-'.$counter;
                            // $tempFilename = $uniqueName. '.' . $fileExtension; // Generate unique name
                            $file->storeAs('temp', $filename); // Store in temp disk

                            //Store files name in array
                            
                            $savedFilePath['id']          = $uniqueName;
                            $savedFilePath['name']        = $filename;
                            // $savedFilePath['temp_name']   = $tempFilename;
                            $savedFilePath['file_path']   = asset($uploadFolderPath.$filename);
                            if(in_array($fileExtension,$fileExtensionForIcon))
                            {
                                $savedFilePath['display_image_path'] = asset($filetypesIconPath).'/'.$fileExtension.'.png';

                            }else{
                                
                                $savedFilePath['display_image_path'] = asset($filetypesIconPath).'/file.png';
                            }
                        
                            $startupFiles[$filename] =array('file'=>$filename,'original_file'=>$filename);

                            $allFilesData[] = $savedFilePath;

                            $counter++;
                        
                        }

                        //Store files name in session
                        \Session::put('startupFiles', $startupFiles);
                    }
              
                    return response()->json($allFilesData);
                //}
                
            }else{
                return response()->json($allFilesData);
            }

        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }
    }   
    
    public function removeStartupFiles(Request $request)
    {
        $fileToRemove = $request->segment(2);

        if(!empty($fileToRemove))
        {
            $uploadFolderPath       = config('constants.files.temp');
            
            //unset from session
            if(!empty(\Session::get('startupFiles')))
            {
                $startupFiles = \Session::get('startupFiles');   
                # get file index    
                
                if(array_key_exists($fileToRemove,$startupFiles)){
                    // Unset the file name at the found index
                    unset($startupFiles[$fileToRemove]);
                    
                    // Update the session with the modified array
                    session(['startupFiles' => $startupFiles]);
                }
            }

            //Remove file 
            $fileNameWithPath = "temp/".$fileToRemove;
            $this->removeTempFile($fileNameWithPath);

        }

        return true;
    }

    
}
