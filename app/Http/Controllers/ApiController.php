<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PushNumberRequest;
use App\Services\NumberStack\NumberStackService;


class ApiController extends Controller
{

    public function __construct(
        private NumberStackService $service
        ) {

    }

    public function apiStatus(){
        return "OK";        
    }    


    public function numbers(PushNumberRequest $request){
        $data = $request->json()->all();

        $result = $this->service->push((int) $data["number"]);

        return response()->json([
            'status' => 'success',
            'message' => 'Number pushed to stack',
            'data' => $result,
        ]);
    }

    public function pop(Request $request)
    {
        $lang = $request->query('lang', 'en');
        if (! in_array($lang, ['en', 'lv'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unsupported language',
            ], 422);
        }

        $result = $this->service->pop($lang);

        if ($result['value'] === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stack is empty',
                'data' => ['channel_name' => $result['channel_name']],
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Number popped from stack',
            'data' => $result,
        ]);
    }

}
