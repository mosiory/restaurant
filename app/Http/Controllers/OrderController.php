<?php

namespace App\Http\Controllers;

use App\Http\Requests\validashon_order;
use App\Http\Resources\resource_order;
use App\Models\mojodiat;
use App\Models\order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(validashon_order $order)
    {
        $order = order::create($order->all());
        return response()->json(['message'=>'سفارش با موفقیت افزوده شد','data'=>$order]);
    }

    public function show(order $order)
    {
        return response()->json(['message'=>'سفارش با موفقیت نمایش داده شد','data'=>new resource_order($order)]);
    }

    public function update(validashon_order $order,request $request)
    {
        $order->update($request->all());
        $order = order::find($order->id);
        return response()->json(['message:تغییر شما در سفارش اعمال شد','data'=>$order]);
    }

    public function delete(order $order)
    {
        $order->delete();
        return response()->json(['message'=>'سفارش با موفقیت حذف شد','data'=>$order]);
    }
}
