<?php

namespace App\Http\Controllers;

use App\Http\Requests\validashon_mojodiat;
use App\Http\Resources\resource_mojodiat;
use App\Models\customer;
use App\Models\mojodiat;
use Illuminate\Http\Request;

class MojodiatController extends Controller
{
    public function store(validashon_mojodiat $mojodiat)
    {
        $customer = mojodiat::create($mojodiat->all());
        return response()->json(['message'=>'غذا با موفقیت افزوده شد','data'=>$mojodiat]);
    }

    public function show(mojodiat $mojodiat)
    {
        return response()->json(['message'=>'غذا با موفقیت نمایش داده شد','data'=>new resource_mojodiat($mojodiat)]);
    }

    public function update(validashon_mojodiat $mojodiat,request $request)
    {
        $mojodiat->update($request->all());
        $mojodiat = mojodiat::find($mojodiat->id);
        return response()->json(['message:تغییر شما اعمال شد','data'=>$mojodiat]);
    }

    public function delete(mojodiat $mojodiat)
    {
        $mojodiat->delete();
        return response()->json(['message'=>'غذا با موفقیت حذف شد','data'=>$mojodiat]);
    }
}
