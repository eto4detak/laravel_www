<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class UpdateController extends BaseController
{
    public function __invoke($id, UpdateRequest $request)
    {
        $data = $request->validated();

        $this->service->update($id, $data);

        return redirect()->route('posts.one', $id);
    }
 
}
