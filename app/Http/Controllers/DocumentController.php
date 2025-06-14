<?php

namespace App\Http\Controllers;

use App\Filters\DocumentFilter;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DocumentController extends Controller
{
    protected  $helper = [
        'user' => User::class,
    ];

    /**
     * @param DocumentFilter $filter
     * @param $id
     * @param $type
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    public function index(DocumentFilter $filter , $id , $type )  {

        $files = Document::filter($filter , [
            'document_type' => $this->helper[$type],
            'document_id' => $id,
        ])->paginate(\request('size') ? \request('size') :  30 );

        return api()
                ->data('documents' , $files)
            ->build();

    }

    /**
     * @param Request $request
     * @param $id
     * @param $type
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    public function upload(Request $request , $id , $type )  {

        $request->validate([
            'file' => ['required'],
        ]);


        if (isset($this->helper[$type]))
        {
            // Create Document
            $file = $request->file('file');
            $path = '/storage/' . $file->store($type , 'public');

            $load = [
                'doc'  => '/img/doc.png',
                'docx'  => '/img/doc.png',
                'csv'  => '/img/excel.png',
                'xls'  => '/img/excel.png',
                'xlsx'  => '/img/excel.png',
                'pdf'  => '/img/pdf.png',
            ];

            if (isset($load[$file->getClientOriginalExtension()])){
                $thumbnail  = $load[$file->getClientOriginalExtension()];
            } else {
                $thumbnail = "/img/unkown.png";
            }

            /** @var Document $item */
            $item = Document::query()->create([
                'document_id' => $id,
                'document_type' => $this->helper[$type],
                'f_name' => $file->getClientOriginalName(),
                'ext' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'path' => $path,
                'name' => $request->get('name'),
                'thumbnail' => $thumbnail,
                'user_id' => auth()->id(),
            ]);

            // Optimize Image

            return api()->success()->data('file' , $item)->message('Document was successfully uploaded')->build();
        }

        return api()->fail()->build();
    }

    public function download(Document $document)
    {
        return response()->download(public_path($document->path) , $document->name );
    }

    /**
     * @param Document $document
     * @return JsonResponse
     * @throws \Exception
     */
    public function delete(Document $document)
    {

        $types = [
            'path',
        ];

        foreach ($types as $type)
        {
            $path = public_path($document->$type);
            if (file_exists($path))
            {
                File::delete($path);
            }
        }

        $document->delete();
        return api()->build('Document was successfully deleted');
    }
}
