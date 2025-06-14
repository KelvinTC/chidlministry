<?php

namespace App\Http\Controllers;


use App\Filters\ImageFilter;
use App\Models\Image;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ImageController extends Controller
{

    protected  $helper = [
        'user' => User::class,
    ];

    /**
     * @param ImageFilter $filter
     * @param $id
     * @param $type
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    public function index(ImageFilter $filter , $id , $type )  {

        $files = Image::filter($filter , [
            'image_type' => $this->helper[$type],
            'image_id' => $id,
        ])->with('user')->paginate(\request('size') ? \request('size') : 30);

        return api()
                ->data('images' , $files)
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
            // Create Image

            $file = $request->file('file');
            $path = '/storage/' . $file->store($type , 'public');

            /** @var Image $item */
            $item = Image::query()->create([
                'image_id' => $id,
                'image_type' => $this->helper[$type],
                'name' => $file->getClientOriginalName(),
                'ext' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'path' => $path,
                'user_id' => auth()->id(),
                'optimized' => false,
            ]);

            $item->load('user');

            return api()->success()->data('file' , $item)->message('Image was successfully uploaded')->build();
        }

        return api()->fail()->build();
    }

    public function download(Image $image)
    {
        return response()->download(public_path($image->path) , $image->name );
    }


    public function optimize(Image $image){

        $type = "";
        foreach ($this->helper as $key => $item)
        {
            if ($item === $image->image_type)
            {
                $type = $key;
            }
        }

        return api()->build('Image was successfully queued for optimisation');

    }

    /**
     * @param Image $image
     * @return JsonResponse
     * @throws \Exception
     */
    public function delete(Image $image)
    {

        $types = [
            'path',
            'small',
            'medium',
            'large'
        ];

        foreach ($types as $type)
        {
            $path = public_path($image->$type);
            if (file_exists($path))
            {
                File::delete($path);
            }
        }

        $image->delete();
        return api()->build('Image was successfully deleted');
    }

}
